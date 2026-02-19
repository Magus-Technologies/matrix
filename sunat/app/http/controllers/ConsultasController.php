<?php
require_once "app/models/Consultas.php";
require_once "app/models/Ubigeo.php";
require_once "app/models/Venta.php";
require_once "app/models/Cliente.php";
require_once "app/models/ProductoVenta.php";
require_once "app/models/DocumentoEmpresa.php";
require_once "app/clases/SunatApi.php";

class ConsultasController extends Controller
{
    private $consulta;
    private $sunatApi;

    public function __construct()
    {
        $this->consulta=new Consultas();
        $this->sunatApi=new SunatApi();
    }

    public function enviarDocumentoSunatNE(){
        $sql = "select * from notas_electronicas_sunat where id_notas_electronicas = '{$_POST["cod"]}'";
        $resultado=["res"=>false];
        if ($row =$this->consulta->exeSQL($sql)->fetch_assoc()){
            if ($this->sunatApi->envioIndividualDocumentoV($row["nombre_xml"])){
                $sql="update notas_electronicas set  estado_sunat='1' where nota_id = '{$_POST["cod"]}'";
                $this->consulta->exeSQL($sql);
                $resultado['res']=true;
            }else{
                $resultado['msg']=$this->sunatApi->getMensaje();
            }
        }
        return json_encode($resultado);
    }

    public function guardarNotaElectronica(){
        $c_tido = new DocumentoEmpresa();

        $c_tido->setIdEmpresa($_SESSION['id_empresa']);
        $c_tido->setIdTido($_POST['tipo_docNE']);
        $c_tido->obtenerDatos();
        $serieE = $c_tido->getSerie();
        $numeroE = $c_tido->getNumero();

        $sql="insert into notas_electronicas set id_venta='{$_POST['ventacod']}',
  tido='{$_POST['tipo_docNE']}',
  fecha='{$_POST['fecha']}',
    id_empresa='{$_SESSION['id_empresa']}',
  serie='$serieE',
  numero='$numeroE',
  motivo='{$_POST['motivoNE']}',
  monto='{$_POST['total_NE']}',
  productos=?";
        $productos = $_POST['listaPro'];
        $stmt = $this->consulta->getConectar()->prepare($sql);
        $stmt->bind_param("s", $productos);
        $respuesta=["res"=>false];
        if ($stmt->execute()){

            $idNotaElectronica = $stmt->insert_id;

            $respuesta["res"]=true;

            $empresa = $this->consulta->exeSQL("select * from empresas where id_empresa='{$_SESSION['id_empresa']}'")->fetch_assoc();
            $dataSend=[];
            if($_POST['tipo_doc']=='1'){
                $dataSend['tip_doc_afectado']='03';
            }elseif($_POST['tipo_doc']=='2'){
                $dataSend['tip_doc_afectado']='01';
            }

            if ($_POST['tipo_docNE']=='3'){
                $dataSend['cod_notaE']='07';
            }else{
                $dataSend['cod_notaE']='08';
            }

            $sql = "SELECT * FROM motivo_documento where id_motivo = {$_POST['motivoNE']}";

            $motivoNEData = $this->consulta->exeSQL($sql)->fetch_assoc();


            $dataSend['productos']=[];
            $dataSend["certGlobal"]=false;
            $dataSend["endpoints"]=ENDPOINT;

            $listaProd = json_decode($productos,true);

            foreach($listaProd as $prodd){
                $dataSend['productos'][]=[
                    "precio"=>$prodd['precio'],
                    "cantidad"=>$prodd['cantidad'],
                    "cod_pro"=>$prodd['productoid'],
                    "cod_sunat"=>"",
                    "descripcion"=>$prodd['descripcion']
                ];
            }

            $dataSend['cliente']=json_encode([
                'doc_num'=>$_POST['num_doc'],
                'nom_RS'=>$_POST['nom_cli'],
                'direccion'=>$_POST['dir_cli'],
            ]);

            $dataSend['total']=$_POST['total_NE'];
            $dataSend['serie']=$serieE;

            $dataSend['sn_afectado']=$_POST['serie'].'-'.$_POST['numero'];
            $dataSend['cod_motivo']=$motivoNEData['codigo'];
            $dataSend['des_motivo']=$motivoNEData['nombre'];//$_POST['motivodes'];
            $dataSend['numero']=$numeroE;
            $dataSend['fecha']=$_POST['fecha'];
            $dataSend['moneda']="PEN";
            $dataSend['empresa']=json_encode([
                'ruc'=>$empresa['ruc'],
                'razon_social'=>$empresa['razon_social'],
                'direccion'=>$empresa['direccion'],
                'ubigeo'=>$empresa['ubigeo'],
                'distrito'=>$empresa['distrito'],
                'provincia'=>$empresa['provincia'],
                'departamento'=>$empresa['departamento'],
                'clave_sol'=>$empresa['clave_sol'],
                'usuario_sol'=>$empresa['user_sol']
            ]);

            /*$file = fopen("archivo.txt", "w");
            fwrite($file, json_encode($dataSend) );
            fclose($file);*/

            $dataSend['productos']=json_encode($dataSend['productos']);
            $dataResp = $this->sunatApi->genNotaElectronicaXML($dataSend);
            if ($dataResp["res"]){
                $sql="insert into notas_electronicas_sunat set 
id_notas_electronicas='$idNotaElectronica',
  hash='{$dataResp['data']['hash']}',
  nombre_xml='{$dataResp['data']['nombre_archivo']}',
  qr_data='{$dataResp['data']['qr']}'
";
                $this->consulta->exeSQL($sql);

                //$respuesta["err"]=$dataResp['data']["error"];
            }
        }
//echo" ccc";
        return json_encode($respuesta);
    }

    public function functionbuscarDocumentoVentasSN(){
        $respuesta=["res"=>false];
        $sql="select v.*,c.documento,c.datos from ventas v
                join clientes c on c.id_cliente = v.id_cliente
                        where v.serie='{$_POST['serie']}' 
                       and v.numero='{$_POST['numero']}' 
                       and v.id_tido='{$_POST['tidoc']}' and v.id_empresa='{$_SESSION['id_empresa']}' ";
        //echo $sql;
        $resul = $this->consulta->exeSQL($sql);
        if ($row = $resul->fetch_assoc()){
            $respuesta["res"]=true;
            $respuesta["data"]=$row;
        }

        return json_encode($respuesta);
    }

    public function buscarDataCliente(){

        $searchTerm = filter_input(INPUT_GET, 'term');

        $resultados = $this->consulta->buscarClientes($searchTerm,$_SESSION['id_empresa']);

        $array_resultado = array();
        foreach ($resultados as $value) {
            $fila = array();
            $fila['value'] = $value['documento'] . " | " . $value['datos'];
            $fila['codigo'] = $value['id_cliente'];
            $fila['documento'] = $value['documento'];
            $fila['direccion'] = $value['direccion'];
            $fila['datos'] = $value['datos'];
            array_push($array_resultado, $fila);
        }

        return json_encode($array_resultado);
    }

    public function buscarDocInfo(){
        //var_dump($_POST);
        if (strlen($_POST['doc'])==8){
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'http://magustechnologies.com:9091/consulta/dni/'.$_POST['doc']);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            $data = curl_exec($ch);
            curl_close($ch);
            echo $data;
        }else{
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'http://magustechnologies.com:9091/consulta/ruc2/'.$_POST['doc']);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            $data = curl_exec($ch);
            curl_close($ch);
            echo $data;
        }
    }

    public function  consultaRuc(){
        $ruc = $_POST['ruc'];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://magustechnologies.com/api/consulta/ruc/".$ruc);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'token: VK2BvcODHQtezAU3jZXkYLEifNVKpH8KDlbRn3VGzWqvP0YWfJtMQftu9QFKqcKPDB58WFMFNJT7NdN0UrB5NKTZU84TYKmsWHO1x0h4qZCQwlG53WS4lLrAnSn7I3NBPSfShjNXDfG8jFyY8fCU2kxj7jy4F31xrTboGAVZoWSskUphhKIA1oj8XsmetS7s5EkFo328'
        ));
        $datos = curl_exec($ch);
        curl_close($ch);
        var_dump($datos);
        return  '1111';
    }

    public function consultvfb(){
        $_SESSION['ventaproductos'] = array();

//obtener las variables
        $tido = filter_input(INPUT_POST, 'idtido');
        $serie = filter_input(INPUT_POST, 'serie');
        $numero = filter_input(INPUT_POST, 'numero');

//iniciar clases
        $c_venta = new Venta();
        $c_cliente = new Cliente();
        $c_detalle = new ProductoVenta();

//enviar datos para consultar detalle
        $c_venta->setIdTido($tido);
        $c_venta->setSerie($serie);
        $c_venta->setNumero($numero);
        $c_venta->validarVenta();

//iniciar array resultado
        $resultado = [];

//validar si existe venta
        if ($c_venta->getIdVenta() == null || $c_venta->getIdVenta() == "") {
            $resultado['res'] = false;
        } else {
            $c_venta->obtenerDatos();
            $c_cliente->setIdCliente($c_venta->getIdCliente());
            $c_cliente->obtenerDatos();

            $c_detalle->setIdVenta($c_venta->getIdVenta());
            $a_detalle = $c_detalle->verFilas();

            $resultado["productos"]=[];
            foreach ($a_detalle as $row) {
                $fila = array();
                $fila['idproducto'] = $row['id_producto'];
                $fila['descripcion'] = $row['descripcion'];
                $fila['cantidad'] = $row['cantidad'];
                $fila['precio'] = $row['precio'];
                $fila['costo'] = $row['costo'];
                $resultado["productos"][]=$fila;
            }

            //iniciar array resultado con valores reales
            $resultado['res'] = true;
            $resultado['idventa'] = $c_venta->getIdVenta();
            $resultado['total'] = $c_venta->getTotal();
            $resultado['doc_cliente'] = $c_cliente->getDocumento();
            $resultado['nom_cliente'] = $c_cliente->getDatos();
            $resultado['dir_cliente'] = $c_cliente->getDireccion();
        }

        echo json_encode($resultado);
    }

    public function listarDistri(){
        $c_ubigeo = new Ubigeo();

        $c_ubigeo->setDepartamento(filter_input(INPUT_POST, 'departamento'));
        $c_ubigeo->setProvincia(filter_input(INPUT_POST, 'provincia'));

        echo $c_ubigeo->verDistritos();
    }
    public function listarProvincias(){
        $c_ubigeo = new Ubigeo();

        $c_ubigeo->setDepartamento(filter_input(INPUT_POST, 'departamento'));
        echo $c_ubigeo->verProvincias();
    }

    function buscarSNdoc(){
        //return json_encode($_REQUEST);
        return json_encode($this->consulta->buscarSNdoc($_SESSION['id_empresa'],$_REQUEST['doc']));
    }

    function buscarProducto(){
        $searchTerm = filter_input(INPUT_GET, 'term');
        $resultados =$this->consulta->buscarProducto($_SESSION['id_empresa'],$searchTerm);
        $array_resultado = array();
        foreach ($resultados as $value) {
            $fila = array();
            $fila['value'] = $value['descripcion'] . " | P.Venta S/ : " . $value['precio'] . " | Cod: " . $value['id_producto'] ;
            $fila['codigo'] = $value['id_producto'];
            $fila['descripcion'] = $value['descripcion'];
            $fila['precio'] = $value['precio'];
            $fila['cnt'] = $value['cantidad'];
            $fila['costo'] = $value['costo'];
            array_push($array_resultado, $fila);
        }
        return json_encode($array_resultado);
    }

}