<?php
require_once "utils/lib/exel/vendor/autoload.php";
require_once "app/clases/SendURL.php";
include_once  'utils/lib/Requests/library/Requests.php';
Requests::register_autoloader();
require_once "utils/lib/culqi-php/lib/culqi.php";

class Consulta4Controller extends Controller
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->getConexion();
    }



    public function informacionUsuarioPago(){
        $sql = "select u.usuario_id,u.email,p.* from usuarios u 
                join personas p on p.persona_id = u.id_persona 
                where u.usuario_id='{$_SESSION["usuario-inv"]}'";
        $data_usr = $this->conexion->query($sql)->fetch_assoc();

        return json_encode([
          "dreccion"=>  $data_usr['direccion'],
          "ciudad"=>  $data_usr['ciudad'],
          "email"=>  $data_usr['email'],
          "nombres"=>  $data_usr['nombres'],
          "apellidos"=>  $data_usr['apellidos'],
          "celular"=>  $data_usr['celular'],
        ]);
    }

    public function listarTarjetas(){
        $respuesta =[];
        $sql="Select * from tarjetas where id_usuario='{$_SESSION['usuario-inv']}'";
        foreach ($this->conexion->query($sql) as $row){
            $tarjetaObj=json_decode($row['data'],true);
            $respuesta[]=[
                "cod"=>$row['tarjeta_id'],
                "number"=>$tarjetaObj['source']['card_number'],
                "brand"=>$tarjetaObj['source']['iin']['card_brand'],
                "type"=>$tarjetaObj['source']['iin']['card_type'],
            ];
        }
        return json_encode($respuesta);
    }
    public function agregarTarjetaUsuario(){
        $respuesta =["res"=>false,"msg"=>''];
        try{

            $idCustom='';
            $culqi = new Culqi\Culqi(array('api_key' => SECRET_KEY));

            $sql = "select u.custon_culqi,u.usuario_id,u.email,p.* from usuarios u 
                join personas p on p.persona_id = u.id_persona 
                where u.usuario_id='{$_SESSION["usuario-inv"]}'";
            $usuario = $this->conexion->query($sql)->fetch_assoc();
            if (is_null($usuario['custon_culqi'])||strlen($usuario['custon_culqi'])==0){
                $culqi_custom = $culqi->Customers->create(
                    array(
                        "address" => $usuario['direccion'],
                        "address_city" => $usuario['ciudad'],
                        "country_code" => "PE",
                        "email" => $usuario['email'],
                        "first_name" => $usuario['nombres'],
                        "last_name" => $usuario['apellidos'],
                        "phone_number" => $usuario['celular']
                    )
                );
                $idCustom=$culqi_custom->id;

                $sql="update usuarios set custon_culqi=? where usuario_id='{$_SESSION['usuario-inv']}'";
                $stmt = $this->conexion->prepare($sql);
                $culqi_custom=json_encode($culqi_custom);

                $stmt->bind_param("s",$culqi_custom);
                $stmt->execute();
            }else{
                $obj_usuario = json_decode($usuario['custon_culqi'], true);
                $idCustom=$obj_usuario['id'];
            }

            $cards_culqi  = $culqi->Cards->create(
                array(
                    "customer_id" => $idCustom,
                    "token_id" => $_POST['token']
                )
            );

            $sql="insert into tarjetas set data=?,id_usuario='{$_SESSION['usuario-inv']}'";
            $tarjeta_Data= json_encode($cards_culqi);
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("s",$tarjeta_Data);
            if ($stmt->execute()){
                $respuesta["res"] = true;
            }else{
                $respuesta["msg"] = 'No se pudo agregar';
            }

        }catch (Exception $e){
            $objerr = json_decode($e->getMessage(), true);
            $respuesta["msg"] = $objerr['merchant_message'];
        }
        return json_encode($respuesta);

    }

    public function guardarInformacionPromos(){
        $fptr = fopen('utils/promos.json','w');
        fwrite($fptr,$_POST['info']);
        fclose($fptr);
        return '{"std":true}';
    }

    public function guardarDataPerfil(){
        $sql = "update personas set nombres='{$_POST['nombres']}',
                         apellidos='{$_POST['apellidos']}',ciudad='{$_POST['ciudad']}',profesion='{$_POST['profecion']}',
                         id_pais='{$_POST['pais']}', celular='{$_POST['celular']}',direccion='{$_POST['direccion']}'
where persona_id='{$_POST['personcod']}'";
        $respuesta=["res"=>false];
        if ($this->conexion->query($sql)){
            $respuesta["res"]=true;
        }
        return json_encode($respuesta);
    }

    public function guardarVideoManual(){
        $respuesta=["res"=>false];
        $sql="UPDATE plataforma set video_manual='{$_POST['video']}',visual_video_manual='{$_POST['isvm']}' WHERE plataforma_id='1'";
        if ($this->conexion->query($sql)){
            $respuesta["res"]=true;
        }
        return json_encode($respuesta);
    }
    public function descargarBrochureUse(){
        $respuesta=["res"=>false];
        $sql = "select * from cursos where curso_id='{$_POST['cursocod']}'";
        if ($cur=$this->conexion->query($sql)->fetch_assoc()){
            $respuesta["nombre"]=$cur['nombre'];
            $respuesta["file"]=$cur['brochure'];
            $fecha=date("Y-m-d");
            $sql = "insert into brochure_datas set id_curso='{$_POST['cursocod']}',
                  nombres='{$_POST['nombres']}',
                  email='{$_POST['email']}',
                  telefono='{$_POST['telefono']}',
                  fecha='$fecha'";
            $this->conexion->query($sql);
            $respuesta["res"]=true;
        }
        return json_encode($respuesta);
    }

    public function elimarPreguntacursos(){

    }

    public function eliminarRespuPregu(){
        $respuesta=["res"=>false];
        $sql = "delete from preguntas_respuestas where id_pre_res='{$_POST['cod']}'";
        if ($this->conexion->query($sql)){
            $respuesta["res"]=true;
        }
        return json_encode($respuesta);
    }

    public function generarExelDataBrochure(){
        $sql="select bc.*,c.nombre nom_broch from brochure_datas bc
        join cursos c on c.curso_id = bc.id_curso order by bc.fecha desc
";
        $result = $this->conexion->query($sql);

        $rowDOM="";

        foreach ($result as $row){
            $fechaV = Tools::formatoFechaVisualAbr($row['fecha']);
            $rowDOM.="
            <tr>
            <td>$fechaV</td>
            <td>{$row['nombres']}</td>
            <td>{$row['email']}</td>
            <td>{$row['telefono']}</td>
            <td>{$row['nom_broch']}</td>
            <td></td>
             </tr>
            ";
        }

        $htmlDOM="
<table >
<tr>
    <th style='width: 15px;border: 1px solid black;font-weight: bold;text-align:center'>Fecha</th>
    <th  style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>Nombre</th>
    <th  style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>Email</th>
    <th  style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>Telefono</th>
    <th  style='width: 40px;border: 1px solid black;font-weight: bold;text-align:center'>Brochure</th>
    <th></th>
</tr>
$rowDOM
</table>
        ";

        $nombre_exel = date("Y").date("m").date("d")."reporte_brochure.xlsx";

        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Html();
        $spreadsheet = $reader->loadFromString($htmlDOM);
        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, "Xlsx");
        $writer->save("file/temp/".$nombre_exel);

        return json_encode(["nombre"=>$nombre_exel]);
    }

    public function fileUpdBrochureAdd(){
        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName =date("Y").date('m').Tools::getToken(80);
        /* Location */
        $location = "file/brochure/";
        if (!file_exists($location)){
            mkdir($location, 0777, true);
        }
        $location = "file/brochure/" . $newName .'.'. $path_parts;
        /* Upload file */
        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $arr['res']=true;
            $arr['file']=$newName .'.'. $path_parts;
            $arr['tipo']= $path_parts;
            $sql="update cursos set brochure='{$arr['file']}' where curso_id='{$_POST['cod_curso']}'";
            $this->conexion->query($sql);
        }
        echo json_encode($arr);
    }

    public function verificadorSessionAuth(){
        $respuesta=["reload"=>false,"remove"=>false,"show_mensaje"=>false,"msg"=>''];
        if (strlen($_POST["token"])>0){
            $token = json_decode(Tools::decryptText($_POST['token']),true);
            if ($token){
                $sql = "select * from usuarios where estado='1' and usuario_id='{$token['usuario-inv']}' and token_session='{$token['token-inv']}'";
                //echo $sql;
                if ($reRow = $this->conexion->query($sql)->fetch_assoc()){
                    if (!isset($_SESSION['usuario-inv'])){
                        $respuesta['reload']=true;
                        $_SESSION=$token;
                    }
                }else{
                    if (isset($_SESSION['usuario-inv'])){
                        session_destroy();
                    }
                    $respuesta['show_mensaje']=true;
                    $respuesta['msg']="Se inició sesión en otro dispositivo, su sesión actual se cerro";
                    $respuesta['reload']=true;
                    $respuesta['remove']=true;
                }

                //
            }else{
                if (isset($_SESSION['usuario-inv'])){
                    session_destroy();
                }
                $respuesta['reload']=true;
                $respuesta['remove']=true;
            }

        }else{
            if (isset($_SESSION['usuario-inv'])){
                session_destroy();
                $respuesta['reload']=true;
            }
        }
        return json_encode($respuesta);
    }

    public function consultaAniosReporteLocal(){
        $respuesta=[
            "anios"=>[],
            "semestres"=>[]
        ];
        $sql="SELECT * FROM reportes_empresas
WHERE  ubicacion='{$_POST['tipo']}' group by anio order by anio desc ";
        foreach ($this->conexion->query($sql)as $item){
            $respuesta["anios"][]=$item['anio'];
        }
        return json_encode($respuesta);
    }

    public function addReportecoyuntutra(){
        $respuesta=["res"=>false];
        $sql = "insert into reportes_coyuntura set titulo='{$_POST['titulo']}',
  descrip='{$_POST['descrip']}',
  archivo='{$_POST['file']}',
  tipo='v'";
        if ($this->conexion->query($sql)){
            $respuesta["res"]=true;
        }
        return json_encode($respuesta);
    }

    public function listarCursosAsignadosDocente(){
        $sql = "SELECT * FROM usuarios where usuario_id = '{$_POST['cod']}'";
        $result = $this->conexion->query($sql)->fetch_assoc();
        return $result['cursos'];
    }

    public function extenderFechaSusCaducidad(){
        $respuesta=["res"=>false];
        $sql = "update usuario_suscripcion set fecha_caducidad = '{$_POST['fecha-new']}'
        where user_sus_id='{$_POST['user-cod']}'";
        if ($this->conexion->query($sql)){
            $respuesta["res"]=true;
        }
        return json_encode($respuesta);
    }

    public function envioIndividual(){
        $info =explode("-", $_POST["fac"]);
        $idc = $info[1];

        $empresa = $this->conexion->query("select * from empresa where empresa_id=1")->fetch_assoc();
        $dataSend=[
            "endpoints"=>END_POINTD_SUNAT,//production
            "certGlobal"=>false,
            "lotes"=> true, // true, por lote maximo 20 entre facturas y boletas, false, solo una se aceptara
            "ruta_xml"=>DOMINIO."/file/xml/",//http://localhost/files/xml/ <- el "/" al final
            "ruc"=>$empresa['ruc'],
            "clave_sol"=>$empresa['clave_sol'],
            "usuario_sol"=>$empresa['user_sol'],
            "lote"=>[]
        ];
        $datoSunat=[];
        if ($info[0]=='cc'){
            $datoSunat=$this->conexion->query("select * from ventas_sunat where tipo_asig='1' and id_asig='$idc' ")->fetch_assoc();
        }elseif ($info[0]=='cf') {
            $datoSunat=$this->conexion->query("select * from ventas_sunat where tipo_asig='3' and id_asig='$idc' ")->fetch_assoc();
        }elseif ($info[0]=='cs'){
            $datoSunat=$this->conexion->query("select * from ventas_sunat where tipo_asig='2' and id_asig='$idc' ")->fetch_assoc();
        }
        $dataSend["lote"][] =[
            "metas"=>[
                "idv"=>$info[1],
                "tipo"=>$info[0]
            ],
            "nombre_XML"=>$datoSunat['nombre_file'],
            "contenido_XML"=>file_get_contents("file/xml/".$datoSunat['nombre_file'].".xml")
        ];
        $dataSend["lote"]=json_encode($dataSend["lote"]);

        $respuesta = json_decode(SendURL::SendDocumentosSunat($dataSend),true);
        $respuesta2=["res"=>false];
        if ($respuesta["res"]){
            $listaR = $respuesta["resultados"][0];
            if ($listaR["res"]){
                $respuesta2["res"]= true;
                $tipoV = $listaR["metas"]['tipo'];
                $idVen = $listaR["metas"]['idv'];
                $nomCDR=$listaR["nombre"];
                $fileDir =  'file/xml';
                if (!file_exists($fileDir)) {
                    mkdir($fileDir, 0777, true);
                }
                file_put_contents($fileDir.DIRECTORY_SEPARATOR.$nomCDR,utf8_decode($listaR['cdr']));
                if ($tipoV=='cc'){
                    $sql="UPDATE compra_curso SET msg_sunat='', estado_sunat = '1' WHERE compra_id = '$idVen';";
                    $this->conexion->query($sql);
                }elseif ($tipoV=='cf'){
                    $sql="UPDATE facturacion SET msg_sunat='', estado_sunat = '1' WHERE facturacion_id = '$idVen';";
                    $this->conexion->query($sql);
                }elseif ($tipoV=='cs'){
                    $sql="UPDATE usuario_suscrip_pagos SET  estado_sunat = '1' WHERE sus_pagos = '$idVen';";
                    $this->conexion->query($sql);
                }
            }else{
                $respuesta2["msg"]= $listaR['msg'];
            }
        }else{
            $respuesta2["msg"]= $respuesta['msg'];
        }
        echo json_encode($respuesta2);
        //var_dump($respuesta);
    }

    public function regenerarXmlFacturaion(){
        $info =explode("-", $_POST["fac"]);
        $idc = $info[1];
        $tipoDocumento='';

        $empresa = $this->conexion->query("select * from empresa where empresa_id=1")->fetch_assoc();
        $dataSend=[];
        $dataSend["certGlobal"]=false;
        $dataSend["endpoints"]=END_POINTD_SUNAT;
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
        if ($info[0]=='cc'){


            $compra= $this->conexion->query("select cc.*,date_format(cc.fecha_compra, '%Y-%m-%d') as fecha_format,c.nombre from compra_curso cc 
             join cursos c on c.curso_id = cc.id_curso
            where cc.compra_id='$idc'")->fetch_assoc();
            $dataSend['productos']=[
                [ "precio"=>$compra['precio'],
                    "cantidad"=>1,
                    "cod_pro"=>$compra['id_curso'],
                    "cod_sunat"=>"",
                    "descripcion"=>"{$compra['nombre']}"
                ]
            ];
            $dataSend['cliente']=json_encode([
                'doc_num'=>$compra['documento'],
                'nom_RS'=>$compra['nombre_rs'],
                'direccion'=>$compra['direccion'],
            ]);
            $dataSend['total']=$compra['precio'];
            $dataSend['serie']=$compra['serie'];
            $dataSend['numero']=$compra['numero'];
            $dataSend['fecha']=$compra['fecha_format'];
            $dataSend['moneda']="PEN";
            $dataSend['productos']=json_encode($dataSend['productos']);
            //var_dump($compra['tipo_compra']);
            $tipoDocumento = $compra['tipo_compra']==1?'BOLETA':'FACTURA';

        }elseif ($info[0]=='cs'){
            //$datoSunat=$this->conexion->query("select * from ventas_sunat where tipo_asig='2' and id_asig='$idc' ")->fetch_assoc();
            $compra= $this->conexion->query("select usp.*,date_format(usp.fecha, '%Y-%m-%d') as fecha_format,s.nombre  from usuario_suscrip_pagos usp 
            join suscripciones s on usp.id_suscripcion = s.suscripcion_id            
where usp.sus_pagos='$idc' ")->fetch_assoc();
            

            $dataSend['productos']=[
                [ "precio"=>$compra['precio'],
                    "cantidad"=>1,
                    "cod_pro"=>$compra['id_suscripcion'],
                    "cod_sunat"=>"",
                    "descripcion"=>"{$compra['nombre']}"
                ]
            ];
            $dataSend['cliente']=json_encode([
                'doc_num'=>$compra['documento'],
                'nom_RS'=>$compra['nombre_rs'],
                'direccion'=>$compra['direccion'],
            ]);
            $dataSend['total']=$compra['precio'];
            $dataSend['serie']=$compra['serie'];
            $dataSend['numero']=$compra['numero'];
            $dataSend['fecha']=$compra['fecha_format'];
            $dataSend['moneda']="PEN";
            $dataSend['productos']=json_encode($dataSend['productos']);
            $tipoDocumento = $compra['tipo_doc']==1?'BOLETA':'FACTURA';


        }elseif ($info[0]=='cf'){
            $factura = $this->conexion->query("select *,date_format(fecha, '%Y-%m-%d') as fecha_format from facturacion where facturacion_id='$idc'")->fetch_assoc();

            $dataSend['productos']=[];
            $dataSend['cliente']=json_encode([
                'doc_num'=>$factura['documento'],
                'nom_RS'=>$factura['nombre_rs'],
                'direccion'=>$factura['direccion'],
            ]);
            $dataSend['total']=$factura['monto'];
            $dataSend['serie']=$factura['serie'];
            $dataSend['numero']=$factura['numero'];
            $dataSend['fecha']=$factura['fecha_format'];
            $dataSend['moneda']="PEN";
            $resulFD=$this->conexion->query("select * from facturacion_detalle where id_factura='$idc'");

            foreach($resulFD as $deta){
                $dataSend['productos'][]= [
                    "precio"=>$deta['precio'],
                        "cantidad"=>$deta['cnt'],
                        "cod_pro"=>$deta['fac_detalle_id'],
                        "cod_sunat"=>"",
                        "descripcion"=>"{$deta['detalle']}"
                    ];
            }

            $dataSend['productos']=json_encode($dataSend['productos']);


            $tipoDocumento=$factura['id_tipo_doc']=='1'?'BOLETA':'FACTURA';
        }


        $respCURL =SendURL::SendComprobante($dataSend,$tipoDocumento);
        //$respCURL =SendURL::SendComprobante($dataSend,$tipoDocumento);
        $respCURL = json_decode($respCURL,true);
        $dataResp= $respCURL["data"];

        $rutaFileXML="file/xml/";
        if (!file_exists($rutaFileXML)){
            mkdir($rutaFileXML, 0777, true);
        }
        $myfile = fopen($rutaFileXML.'/'.$dataResp['nombre_archivo'].".xml", "w");
        fwrite($myfile,$dataResp['consten_XML']);
        fclose($myfile);
        //var_dump($dataSend);
        echo (json_encode($respCURL));
    }

    public function generarReporteExelSuscritos(){

        $sql ="SELECT u.usuario_id,u.email,u.serv_inv,p.nombres,p.apellidos,
       p.celular,p.profesion,p.fecha_n,p.ciudad,p2.nombre_es 'pais_nom' FROM usuarios u 
                    JOIN usuario_suscripcion us ON u.usuario_id = us.id_usuario 
                    join personas p on p.persona_id = u.id_persona
                    join pais p2 on p2.pais_id = p.id_pais
                GROUP BY u.usuario_id";
        $result = $this->conexion->query($sql);
        $lista = array();
        $rowHTML ="";
        foreach ($result as $row){

            $sql="select us.*,s.nombre 'nom_sus' from usuario_suscripcion us
join suscripciones s on s.suscripcion_id = us.id_suscripcion
where id_usuario ='{$row['usuario_id']}' order by us.user_sus_id desc limit 1";
            $resultadoUsc=$this->conexion->query($sql)->fetch_assoc();

            $fechaEdad =Tools::calculaedad($row['fecha_n']);
            $fechaNaci =Tools::formatoFechaVisualAbr($row['fecha_n']);
            $fechaSus =Tools::formatoFechaVisualAbr($resultadoUsc['fecha_compra']);


            $estado_sus='';
            switch ($resultadoUsc['estado']) {
                case "1":
                    $estado_sus= 'Activo';break;
                case "2":
                    $estado_sus= 'Por Confirmar';break;
                default:
                    $estado_sus= 'Inactivo';break;
            }

            $rowHTML .="<tr> 
                            <td style='text-align: center'>{$row["usuario_id"]}</td>
                            <td>{$row["nombres"]}</td>
                            <td>{$row["apellidos"]}</td>
                            <td>$fechaNaci</td>
                            <td>$fechaEdad</td>
                            <td>{$row["pais_nom"]}</td>
                            <td>{$row["ciudad"]}</td>
                            <td>{$row["profesion"]}</td>
                            <td>{$row["celular"]}</td>
                            <td>{$row["email"]}</td>
                            <td>{$resultadoUsc['nom_sus']}</td>
                            <td style='text-align: center'>$estado_sus</td>
                            <td style='text-align: center'>$fechaSus</td>
                        </tr>";

        }

        $html="
        <table>
            <tr>
                <th style='width: 8px;border: 1px solid black;font-weight: bold;text-align:center'>COD.</th>        
                <th style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>Nombres</th>        
                <th style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>Apellidos</th>        
                <th style='width: 15px;border: 1px solid black;font-weight: bold;text-align:center'>Nacimeinto</th>        
                <th style='width: 10px;border: 1px solid black;font-weight: bold;text-align:center'>Edad</th>        
                <th style='width: 15px;border: 1px solid black;font-weight: bold;text-align:center'>Pais</th>        
                <th style='width: 15px;border: 1px solid black;font-weight: bold;text-align:center'>Ciudad</th>        
                <th style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>Profecion</th>        
                <th style='width: 15px;border: 1px solid black;font-weight: bold;text-align:center'>Celular</th>        
                <th style='width: 32px;border: 1px solid black;font-weight: bold;text-align:center'>Email</th>        
                <th style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>Suscripción</th>
                <th style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>Estado</th>
                <th style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>F. Inscripción</th>
             </tr>
            $rowHTML    
        </table>
        ";

        $nombre_exel = date("Y").date("m").date("d")."reporte_suscritos.xlsx";

        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Html();
        $spreadsheet = $reader->loadFromString($html);
        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, "Xlsx");
        $writer->save("file/temp/".$nombre_exel);

        return json_encode(["nombre"=>$nombre_exel]);
    }

    public function generarReporteExel(){

        $sql = "SELECT * FROM perfil_invers order by perfil_id asc";
        $listaPreguntas=[];

        $columnHtmlTemp ="";
        foreach($this->conexion->query($sql) as $rowPreg){
            $listaPreguntas[]=$rowPreg;
            $columnHtmlTemp.="<th style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>{$rowPreg['detalle']}</th>";
        }

        $sql = "SELECT u.*,p.*,p2.nombre_es as 'pais_nom' FROM usuarios u 
                join personas p on p.persona_id = u.id_persona 
                join pais p2 on p.id_pais = p2.pais_id
                where u.estado=1 and u.id_rol=1";
        $result = $this->conexion->query($sql);
        $lista = array();
        $rowHTML ="";
        foreach ($result as $row){

            $sql="SELECT urp.*,pid.respuesta as respu_deta FROM usuario_respu_perfil urp
join perfil_invers_detalle pid on pid.detalle_id = urp.respuesta
                WHERE urp.id_usuario = {$row['usuario_id']} GROUP BY urp.id_pregunta order by urp.id_pregunta asc";
            $resultTemp = $this->conexion->query($sql);
            $listaResp=[];

            foreach($resultTemp as $rowRes){
                $listaResp[]=$rowRes;
            }
            $lista[]=$listaResp;

            $rowTempPreg ="";

            foreach($listaPreguntas as $RoTemp){
                $textoRes='';
                foreach($listaResp as $rowResTT){
                    if ($rowResTT["id_pregunta"]==$RoTemp["perfil_id"]){
                        $textoRes=$rowResTT["respu_deta"];
                        //break;
                    }
                }
                $rowTempPreg .="<td style='text-align:center;'>$textoRes</td>";

            }

            $fechaEdad =Tools::calculaedad($row['fecha_n']);
            $fechaNaci =Tools::formatoFechaVisualAbr($row['fecha_n']);
            $rowHTML .="<tr>
                            <td>{$row["nombres"]}</td>
                            <td>{$row["apellidos"]}</td>
                            <td>$fechaNaci</td>
                            <td>$fechaEdad</td>
                            <td>{$row["pais_nom"]}</td>
                            <td>{$row["ciudad"]}</td>
                            <td>{$row["profesion"]}</td>
                            <td>{$row["celular"]}</td>
                            <td>{$row["email"]}</td>
                            <td>{$row["serv_inv"]}</td>
                            $rowTempPreg
                        </tr>";

        }

        $html="
        <table>
            <tr>
                <th style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>Nombres</th>        
                <th style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>Apellidos</th>        
                <th style='width: 15px;border: 1px solid black;font-weight: bold;text-align:center'>Nacimeinto</th>        
                <th style='width: 10px;border: 1px solid black;font-weight: bold;text-align:center'>Edad</th>        
                <th style='width: 15px;border: 1px solid black;font-weight: bold;text-align:center'>Pais</th>        
                <th style='width: 15px;border: 1px solid black;font-weight: bold;text-align:center'>Ciudad</th>        
                <th style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>Profecion</th>        
                <th style='width: 15px;border: 1px solid black;font-weight: bold;text-align:center'>Celular</th>        
                <th style='width: 32px;border: 1px solid black;font-weight: bold;text-align:center'>Email</th>        
                <th style='width: 25px;border: 1px solid black;font-weight: bold;text-align:center'>Servicio Invalor</th>
                $columnHtmlTemp        
            </tr>
            $rowHTML    
        </table>
        ";

        $nombre_exel = date("Y").date("m").date("d")."reporte_clientes.xlsx";

        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Html();
        $spreadsheet = $reader->loadFromString($html);
        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, "Xlsx");
        $writer->save("file/temp/".$nombre_exel);

        return json_encode(["nombre"=>$nombre_exel]);
    }
}