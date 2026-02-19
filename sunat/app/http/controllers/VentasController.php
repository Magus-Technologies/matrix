<?php

require_once "app/models/Venta.php";
require_once "app/models/Cliente.php";
require_once "app/models/DocumentoEmpresa.php";
require_once "app/models/ProductoVenta.php";
require_once "app/models/VentaServicio.php";
require_once "app/models/Varios.php";
require_once "app/models/VentaSunat.php";
require_once "app/models/VentaAnulada.php";
require_once "app/clases/SendURL.php";
require_once "app/clases/SunatApi.php";

class VentasController extends Controller
{
    private $venta;
    private $sunatApi;

    public function __construct()
    {
        $this->venta = new Venta();
        $this->sunatApi=new SunatApi();
    }


    public function enviarDocumentoSunat(){
        $sql = "select * from ventas_sunat where id_venta = '{$_POST["cod"]}'";
        $resultado=["res"=>false];
        if ($row =$this->venta->exeSQL($sql)->fetch_assoc()){
            if ($this->sunatApi->envioIndividualDocumentoV($row["nombre_xml"])){
                $sql="update ventas set  enviado_sunat='1' where id_venta = '{$_POST["cod"]}'";
                $this->venta->exeSQL($sql);
                $resultado['res']=true;
            }else{
                $resultado['msg']=$this->sunatApi->getMensaje();
            }
        }
        return json_encode($resultado);
    }

    public function anularVenta(){
        $this->venta->setIdVenta($_POST['iventa']);
        $c_anulada = new VentaAnulada();
        $c_producto = new ProductoVenta();

        $c_producto->setIdVenta($this->venta->getIdVenta());
        $c_producto->eliminar();

        $c_anulada->setIdVenta($this->venta->getIdVenta());
        $c_anulada->setFecha(date("Y-m-d"));
        $c_anulada->setMotivo("-");
        $resultado=["res"=>false];
        if ($this->venta->anular()) {
            $resultado['res']=true;
            $c_anulada->insertar();
        }
        return json_encode($resultado);
    }

    public function listarVentas(){
        $this->venta->setIdEmpresa($_SESSION['id_empresa']);
        $lista = $this->venta->verFilas("202202");
        return json_encode($lista);
    }
    public function detalleVenta(){
        //echo $_POST['iventa'];
        $this->venta->setIdVenta($_POST['iventa']);
        return $this->venta->verDetalle();
    }
    public function detalleVenta2(){
        //echo $_POST['iventa'];
        $this->venta->setIdVenta($_POST['iventa']);
        return $this->venta->verDetalle2();
    }
    public function guardarVentas(){
        $dataSend=[];
        $dataSend["certGlobal"]=false;
        $dataSend["endpoints"]=ENDPOINT;

        $c_cliente = new Cliente();
        $c_venta = new Venta();
        $c_tido = new DocumentoEmpresa();
        $c_detalle = new ProductoVenta();
        $c_servicio = new VentaServicio();
       // $c_curl = new SendCurlVenta();
        $c_sunat = new VentaSunat();
        $c_varios = new Varios();




        $id_empresa = $_SESSION['id_empresa'];
        $c_cliente->setIdEmpresa($id_empresa);
        $c_cliente->setDocumento(filter_input(INPUT_POST, 'num_doc'));
        $c_cliente->setDatos(filter_input(INPUT_POST, 'nom_cli'));
        $c_cliente->setDireccion(filter_input(INPUT_POST, 'dir_cli'));
        $c_cliente->setDireccion2(filter_input(INPUT_POST, 'dir2_cli'));


        if ($c_cliente->getDocumento() == "") {
            $c_cliente->setDocumento("SD" . $c_varios->generarCodigo(5));
            $c_cliente->insertar();
        } else {
            if (!$c_cliente->verificarDocumento()) {
                $c_cliente->insertar();
            }
        }

        $direccionselk ='';
        if ($_POST['dir_pos']==1){
            $direccionselk =$_POST['dir_cli'];
        }elseif($_POST['dir_pos']==2){
            $direccionselk =$_POST['dir2_cli'];
        }

        if (trim($c_cliente->getDocumento()) == "") {
            $c_cliente->setDocumento('');
        }
        if (strlen(trim($direccionselk)) == "") {
            $direccionselk ='-';
        }
        if (trim($c_cliente->getDatos()) == "") {
            $c_cliente->setDatos('-');
        }

        $dataSend['cliente']=json_encode([
            'doc_num'=>$c_cliente->getDocumento(),
            'nom_RS'=>$c_cliente->getDatos(),
            'direccion'=>$direccionselk
        ]);
        $c_venta->setDireccion($direccionselk);
        $dataSend['productos']=[];
        $c_tido->setIdEmpresa($id_empresa);
        $c_tido->setIdTido(filter_input(INPUT_POST, 'tipo_doc'));
        $c_tido->obtenerDatos();
        $c_venta->setIdEmpresa($id_empresa);
        $c_venta->setFecha(date("Y-m-d"));
//$c_venta->setFecha(filter_input(INPUT_POST, 'input_fecha'));
        $c_venta->setIdTido($c_tido->getIdTido());
        $c_venta->setSerie($c_tido->getSerie());
        $c_venta->setNumero($c_tido->getNumero());
        $c_venta->setIdCliente($c_cliente->getIdCliente());
        $c_venta->setTotal(filter_input(INPUT_POST, 'total'));
        $tipoventa = filter_input(INPUT_POST, 'tipoventa');
        $resultado=["res"=>false];

        $dataSend['total']=$c_venta->getTotal();
        $dataSend['serie']=$c_tido->getSerie();
        $dataSend['numero']=$c_tido->getNumero();
        $dataSend['fecha']=$c_venta->getFecha();
        $dataSend['moneda']="PEN";

        if ($c_venta->insertar()) {
            $resultado["res"]=true;
            $array_detalle = json_decode($_POST['listaPro'], true);

            if ($tipoventa == 1) {
                $c_detalle->setIdVenta($c_venta->getIdVenta());
                foreach ($array_detalle as $fila) {
                    $c_detalle->setIdProducto($fila['productoid']);
                    $c_detalle->setCantidad($fila['cantidad']);
                    $c_detalle->setCosto($fila['costo']);
                    $c_detalle->setPrecio($fila['precio']);
                    $c_detalle->insertar();
                    $dataSend['productos'][]=[
                        "precio"=>$fila['precio'],
                        "cantidad"=>$fila['cantidad'],
                        "cod_pro"=>$fila['productoid'],
                        "cod_sunat"=>"",
                        "descripcion"=>$fila['nom_prod']
                    ];
                }
            }

            if ($tipoventa == 2) {
                $nroitem = 1;
                $c_servicio->setIdventa($c_venta->getIdVenta());
                foreach ($array_detalle as $fila) {
                    $c_servicio->setDescripcion($fila['descripcion']);
                    $c_servicio->setCantidad($fila['cantidad']);
                    $c_servicio->setMonto($fila['precio']);
                    $c_servicio->setCodsunat(isset($fila['codsunat'])?$fila['codsunat']:'');
                    $c_servicio->setIditem($nroitem);
                    $c_servicio->insertar();
                    $nroitem++;
                    $dataSend['productos'][]=[
                        "precio"=>$fila['precio'],
                        "cantidad"=>$fila['cantidad'],
                        "cod_pro"=>$nroitem,
                        "cod_sunat"=>isset($fila['codsunat'])?$fila['codsunat']:'',
                        "descripcion"=>$fila['descripcion']
                    ];
                }
            }


            //definir url segun el tipo de documento sunat
            if ($c_venta->getIdTido() == 1) {
                $archivo = "boleta";
            }
            if ($c_venta->getIdTido() == 2) {
                $archivo = "factura";
            }

            if ($c_venta->getIdTido() == 1 || $c_venta->getIdTido() == 2) {
                $sql = "SELECT * from empresas where id_empresa = ".$id_empresa;

                $respEmpre=$c_venta->exeSQL($sql)->fetch_assoc();
                $dataSend['empresa']=json_encode([
                    'ruc'=>$respEmpre['ruc'],
                    'razon_social'=>$respEmpre['razon_social'],
                    'direccion'=>$respEmpre['direccion'],
                    'ubigeo'=>$respEmpre['ubigeo'],
                    'distrito'=>$respEmpre['distrito'],
                    'provincia'=>$respEmpre['provincia'],
                    'departamento'=>$respEmpre['departamento'],
                    'clave_sol'=>$respEmpre['clave_sol'],
                    'usuario_sol'=>$respEmpre['user_sol']
                ]);

                /*$file = fopen("archivo.txt", "w");

                fwrite($file, json_encode($dataSend) );


                fclose($file);*/

                $dataSend['productos']=json_encode($dataSend['productos']);

                /*$resultado["data"] ="curl";
                $respCURL =SendURL::SendComprobante($dataSend);
                 json_decode($respCURL,true);
                = $respCURL["data"];

                $rutaFileXML="file/xml/".$respEmpre['ruc'];
                if (!file_exists($rutaFileXML)){
                    mkdir($rutaFileXML, 0777, true);
                }

                $myfile = fopen($rutaFileXML.'/'.$dataResp['nombre_archivo'].".xml", "w");
                fwrite($myfile,$dataResp['consten_XML']);
                fclose($myfile);

*/
                if ($c_venta->getIdTido() == 1){
                    $dataResp =$this->sunatApi->genBoletaXML($dataSend);
                }else{
                    $dataResp =$this->sunatApi->genFacturaXML($dataSend);
                }



                if ($dataResp["res"]){
                    $c_sunat->setIdVenta($c_venta->getIdVenta());
                    $c_sunat->setHash($dataResp['data']['hash']);
                    $c_sunat->setNombreXml($dataResp['data']['nombre_archivo']);
                    $c_sunat->setQrData($dataResp['data']['qr']);
                    $c_sunat->insertar();
                }else{

                }

            } else {
                $c_sunat->setIdVenta($c_venta->getIdVenta());
                $c_sunat->setHash("-");
                $c_sunat->setNombreXml("-");
                $c_sunat->setQrData('-');
                $c_sunat->insertar();

                $resultado["valor"] = $c_venta->getIdVenta();

            }
        }
        return json_encode($resultado);

    }

}