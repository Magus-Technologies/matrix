<?php


require_once "app/clases/EnvioEmail.php";
require_once "app/clases/SendMailApi.php";

class ConsultaController extends Controller
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->getConexion();
    }
    public function categoriaInfo()
    {
        $sql = "select * from categorias_productos where categoria_id='{$_POST['cat']}'";
        return json_encode($this->conexion->query($sql)->fetch_assoc());
    }
    public function eliminarCategoria()
    {
        $sql = "update categorias_productos set estado='0' where categoria_id='{$_POST['cat']}'";

        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function mensajeConsultas()
    {
        /*$stmt = $this->conexion->prepare("INSERT INTO mensaje_recividos set
nombre=?,
  email=?,
  mensaje=?
");*/
        $nombre = $_POST['name'];
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        $mensaje = $_POST['message'];
        //$stmt->bind_param("sss", $nombre, $email, $mensaje);
        //$respuesta = ["res" => false];
        /*if ($email) {
            if ($stmt->execute()) {
                $respuesta['res'] = true;
                ob_start();
                $empresa = $this->conexion->query("select * from empresa where empresa_id=1")->fetch_assoc();
                $resul2 = (new EnvioEmail())->de($empresa['email_princ'], "InValor")
                    // ->addEmail($empresa['email_princ'], " ")
                    ->addEmail('informes@invalor.pe', "")
                    ->setasunto("Mensaje de Contactenos")
                    ->cuerpo('De: ' . $nombre . '<br> Email: ' . $email . '<br> Mensaje: <br>' . $mensaje)
                    ->enviar();
                ob_end_clean();
            }
        }*/
        return SendMailApi::sendMensaje([
            ["mail"=>MAIL_INFORME,"nombre"=>""]
        ],"Mensaje de Contactenos",'De: ' . $nombre . '<br> Email: ' . $email . '<br> Mensaje: <br>' . $mensaje);

    }
    public function setImgBanners()
    {
        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName = Tools::getToken(120);

        $location = "public/assets/images/backgrounds/";

        if (!file_exists($location)) {
            mkdir($location, 0777, true);
        }

        $location = "public/assets/images/backgrounds/" . $newName . '.' . $path_parts;
        $completeFileName = $newName . '.' . $path_parts;

        $arr = array('res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $arr['res'] = true;
            $arr['img'] = $completeFileName;
        }
        return json_encode($arr);
    }
    public function setJsonBanners()
    {
        $file = fopen("utils/banners.json", "w");

        fwrite($file, $_POST['data']);

        fclose($file);
        return json_encode(["status" => true]);
    }
    public function getJsonBanners()
    {
        return file_get_contents("utils/banners.json");
    }
    public function buscarSerieNumeroRelacion()
    {
        $sql = "select * from view_facturacion where s_n='{$_POST['serie']}-{$_POST['numero']}'";
        $respuesta = ["res" => false];
        if ($row = $this->conexion->query($sql)->fetch_assoc()) {
            $lisProd = [];
            if ($row['tipo_c'] == 'cf') {
                $sql = "select * from facturacion_detalle where id_factura='{$row['id_c']}'";
                foreach ($this->conexion->query($sql) as $item) {
                    $lisProd[] = [
                        "und" => 'NIU',
                        "descrip" => $item['detalle'],
                        "precio" => $item['precio'],
                        "cnt" => $item['cnt']
                    ];
                }
            } elseif ($row['tipo_c'] == 'cc') {
                $sql = "select cc.precio, c.nombre from compra_curso cc 
                    join cursos c on c.curso_id = cc.id_curso where  cc.compra_id='{$row['id_c']}'";
                $curcur = $this->conexion->query($sql)->fetch_assoc();
                $lisProd[] = [
                    "und" => 'NIU',
                    "descrip" => $curcur['nombre'],
                    "precio" => $curcur['precio'],
                    "cnt" => 1
                ];
            } elseif ($row['tipo_c'] == 'cp') {
            }
            $row["lista"] = $lisProd;

            $respuesta["res"] = true;
            $respuesta["data"] = $row;
        }
        return json_encode($respuesta);
    }
    public function serieNumerosFactura()
    {
        $sql = "select * from documentos_empresas where id_tido='{$_POST['tido']}' and id_empresa='1'";

        $respuesta = [];
        if ($row = $this->conexion->query($sql)->fetch_assoc()) {
            $row['numero'] = Tools::numeroParaDocumento($row['numero'] + 1, 5);
            $respuesta = $row;
        }
        return json_encode($respuesta);
    }

    public function inforFacturaFile()
    {

        $respuesta = ["res" => false];
        $artr = explode("-", $_POST['fac']);
        $tipo_asig = '';
        if ($artr[0] == 'cc') {
            $tipo_asig = '1';
        } elseif ($artr[0] == 'cs') {
            $tipo_asig = '2';
        } elseif ($artr[0] == 'cf') {
            $tipo_asig = '3';
        }
        $sql = "SELECT * FROM ventas_sunat WHERE tipo_asig='$tipo_asig' AND id_asig ='{$artr[1]}'";
        if ($row = $this->conexion->query($sql)->fetch_assoc()) {
            $respuesta['res'] = true;
            $respuesta['data'] = $row;
        }
        return json_encode($respuesta);
    }

    public function consultaRuc()
    {
        //$url ="http://magustechnologies.com:9091/consulta/ruc/".$_POST['doc'];
        $url = URL_CONSULTAS_SUNAT . "/consulta/ruc2/" . $_POST['doc'];
        //echo $url;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $data = curl_exec($ch);
        curl_close($ch);
        return $data;
    }
    public function consultaDNI()
    {
        $url ="http://magustechnologies.com:9091/consulta/dni2/".$_POST['doc'];
        //$url = URL_CONSULTAS_SUNAT . "/consulta/dni2/" . $_POST['doc'];
        //echo $url;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $data = curl_exec($ch);
        curl_close($ch);
        return $data;
    }
    public function verificarReportCoyuntuLimit()
    {

        $sql = "SELECT usus.* FROM usuario_suscripcion usus 
            WHERE usus.estado=1 and usus.id_usuario='{$_SESSION['usuario-inv']}' ORDER BY usus.user_sus_id DESC ";
        $respuesta = ["res" => false];
        if ($rowS = $this->conexion->query($sql)->fetch_assoc()) {
            if ($rowS['id_suscripcion'] == 1) {
                $sql = "SELECT COUNT(*) view_mes FROM reporte_coyun_user WHERE id_usuario='{$_SESSION['usuario-inv']}' AND ( MONTH(fecha)=MONTH(NOW()) AND YEAR(fecha)=YEAR(NOW()));";
                $respuesta["res"] = true;
                $result = $this->conexion->query($sql)->fetch_assoc();
                $respuesta["actual"] = $result['view_mes'];
            }
        }

        return json_encode($respuesta);
    }
    public function listarReportesCoyuntura()
    {
        $sql = "SELECT 
  rd.*,
  rdu.rep_us_id 
FROM
  reportes_coyuntura rd 
  LEFT JOIN reporte_coyun_user AS rdu 
    ON rd.report_coyun_id = rdu.id_reporte_coyun
    AND rdu.id_usuario='{$_SESSION['usuario-inv']}'
ORDER BY rd.report_coyun_id DESC";
        $resul = $this->conexion->query($sql);
        $respuesta = [];
        foreach ($resul as $row) {
            $respuesta[] = $row;
        }
        return json_encode($respuesta);
    }
    public function verificarReportEmpresaLimit()
    {

        $sql = "SELECT usus.* FROM usuario_suscripcion usus 
            WHERE usus.estado=1 and usus.id_usuario='{$_SESSION['usuario-inv']}' ORDER BY usus.user_sus_id DESC ";
        $respuesta = ["res" => false];
        if ($rowS = $this->conexion->query($sql)->fetch_assoc()) {
            if ($rowS['id_suscripcion'] == 1) {
                $sql = "SELECT COUNT(*) view_mes FROM reporte_empr_user WHERE id_usuario='{$_SESSION['usuario-inv']}' AND ( MONTH(fecha)=MONTH(NOW()) AND YEAR(fecha)=YEAR(NOW()));";
                $respuesta["res"] = true;
                $result = $this->conexion->query($sql)->fetch_assoc();
                $respuesta["actual"] = $result['view_mes'];
            }
        }

        return json_encode($respuesta);
    }
    public function viewReporteCoyun()
    {
        $sql = "insert into reporte_coyun_user set id_reporte_coyun='{$_POST['repor']}',
                id_usuario='{$_SESSION['usuario-inv']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['data'] = $this->conexion->insert_id;
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function viewReporteEmpre()
    {
        $sql = "insert into reporte_empr_user set id_reporte_empre='{$_POST['repor']}',
                id_usuario='{$_SESSION['usuario-inv']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['data'] = $this->conexion->insert_id;
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function listarReportesEmpresas()
    {
        $sql = "SELECT 
  rd.*,
  rdu.rep_us_id 
FROM
  reportes_empresas rd 
  LEFT JOIN reporte_empr_user AS rdu 
    ON rd.reporte_empr_id = rdu.id_reporte_empre
    AND rdu.id_usuario='{$_SESSION['usuario-inv']}'
    WHERE ubicacion ='Local'
ORDER BY rd.reporte_empr_id DESC ";
        $resul = $this->conexion->query($sql);
        $respuesta = [];
        foreach ($resul as $row) {
            $respuesta[] = $row;
        }
        return json_encode($respuesta);
    }
    public function listarReportesEmpresasExntrajera()
    {
        $sql = "SELECT 
  rd.*,
  rdu.rep_us_id 
FROM
  reportes_empresas rd 
  LEFT JOIN reporte_empr_user AS rdu 
    ON rd.reporte_empr_id = rdu.id_reporte_empre
    AND rdu.id_usuario='{$_SESSION['usuario-inv']}'
    WHERE ubicacion ='Extranjera'
ORDER BY rd.reporte_empr_id DESC ";
        $resul = $this->conexion->query($sql);
        $respuesta = [];
        foreach ($resul as $row) {
            $respuesta[] = $row;
        }
        return json_encode($respuesta);
    }

    public function viewReporteDiario()
    {
        $sql = "insert into reporte_diario_usuario set id_reporte_diario='{$_POST['repor']}',
                id_usuario='{$_SESSION['usuario-inv']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['data'] = $this->conexion->insert_id;
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function listarReportesDiarios()
    {
        $sql = "SELECT 
  rd.*,
  rdu.rep_us_id 
FROM
  reportes_diarios rd 
  LEFT JOIN reporte_diario_usuario AS rdu 
    ON rd.reporte_d_idi = rdu.id_reporte_diario 
    AND rdu.id_usuario='{$_SESSION['usuario-inv']}'
ORDER BY rd.reporte_d_idi DESC ";
        $resul = $this->conexion->query($sql);
        $respuesta = [];
        foreach ($resul as $row) {
            $respuesta[] = $row;
        }
        return json_encode($respuesta);
    }

    public function infosuscripcion()
    {
        $sql = "select * from suscripciones where suscripcion_id='{$_POST['dato']}'";
        $result = $this->conexion->query($sql)->fetch_assoc();
        $precioMinimo = 200;
        $cupones = json_decode($_POST['cupones'], true);
        $usuarioReferido = json_decode($_POST['referido'], true);
        if (!empty($usuarioReferido)) {
            $explodeDatos = explode("_", $usuarioReferido[0]['usuario']);
            $userName = 'user_name';
            $codigoReferido = $this->conexion->query("SELECT * FROM usuarios WHERE usuario_id = '{$explodeDatos[1]}' AND $userName ='{$explodeDatos[0]}'")->fetch_assoc();
            if ($codigoReferido) {
                $result['precio'] -= 50;
            }
        }
        foreach ($cupones as $cupon) {
            if ($result2 = $this->conexion->query("SELECT * FROM cupones WHERE cupon='$cupon' AND  estado = '1'")->fetch_assoc()) {
                if ($result2['tipo'] == 'm') {
                    $result['precio'] -= $result2['monto'];
                } else if ($result2['tipo'] == 'p') {
                    $result['precio'] -=   ($result['precio'] * $result2['monto']) / 100;
                }
            }
        }
        if ($result['precio'] < 200) {
            $result['precio'] = $precioMinimo;
        }
        $precio_tem =  number_format($result['precio'], 2, '.', '');
        $comision__Precio =  $result['precio'] * 0.06;
        $comision__Precio = number_format($comision__Precio, 2, '.', '');
        $preciocomision = $result['precio'] + ($result['precio'] * 0.06);
        $redondear = number_format($preciocomision, 2, '.', '');
        $precioculqi = str_replace('.', '', $redondear);
        $respuesta = [
            "nombre" => $result['nombre'],
            "precio" => $result['precio'],
            "precio_culqui" => $precio_tem,
            "comicion" => $comision__Precio,
            "precio_comi_culqui" => $precioculqi,
            "precio_comi" => $redondear,
        ];

        return json_encode($respuesta);
    }

    public function guardarPregSU()
    {
        $sql = "insert into usuario_respu_perfil set 
                id_usuario='{$_SESSION['usuario-inv']}',id_pregunta='{$_POST['pregunta']}', respuesta='{$_POST['respuesta']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta["res"] = true;
        }
        return json_encode($respuesta);
    }
    public function listarPreguntaslog()
    {
        $sql = "select * from perfil_invers where estado=1";
        $listar = $this->conexion->query($sql);
        $preguntas = [];
        foreach ($listar as $pr) {

            $listaResp = $this->conexion->query("select * from perfil_invers_detalle where id_pregunta='{$pr['perfil_id']}'");
            $respLis = [];
            foreach ($listaResp as $respu) {
                $respLis[] = ["respid" => $respu['detalle_id'], "detalle" => $respu['respuesta']];
            }

            $preguntas[] = ["pend" => true, "pregid" => $pr['perfil_id'], "pregunta" => $pr['detalle'], "respuestas" => $respLis];
        }
        $respuestas = ["res" => false];
        if (isset($_SESSION['usuario-inv'])) {
            $respuestas['res'] = true;
            $respuestas['preguntas'] = $preguntas;
        }

        return json_encode($respuestas);
    }
    public function listarPreguntas()
    {
        $sql = "select * from perfil_invers where estado=1";
        $listar = $this->conexion->query($sql);
        $preguntas = [];
        foreach ($listar as $pr) {

            $listaResp = $this->conexion->query("select * from perfil_invers_detalle where id_pregunta='{$pr['perfil_id']}'");
            $respLis = [];
            foreach ($listaResp as $respu) {
                $respLis[] = ["respid" => $respu['detalle_id'], "detalle" => $respu['respuesta']];
            }

            $preguntas[] = ["pend" => true, "pregid" => $pr['perfil_id'], "pregunta" => $pr['detalle'], "respuestas" => $respLis];
        }
        return json_encode($preguntas);
    }

    public function consultaDocSunat()
    {
        $sql = "SELECT * FROM documentos_empresas where id_empresa=1 and id_tido='{$_POST['tido']}'";
        $resp = $this->conexion->query($sql)->fetch_assoc();
        $resp["numero"] = Tools::numeroParaDocumento($resp["numero"], 4);
        return json_encode($resp);
    }
    public function responderPreguntas()
    {
        $respuesta = $_POST['respuestaInput'];
        $idRespuesta = $_POST["idPreguntaRespuesta"];
        $sql = "UPDATE preguntas_respuestas set respuesta ='$respuesta' WHERE id_pre_res = '$idRespuesta'";
        $update = $this->conexion->query($sql);
        $resp = true;
        if ($update) {
            echo json_encode($resp);
        }
    }
    public function getRespuesta()
    {
        $idRespuesta = $_POST['value'];
        $sql = "SELECT * FROM preguntas_respuestas WHERE id_pre_res = '$idRespuesta'";
        $update = $this->conexion->query($sql);
        $arry =[];
        foreach ($update as $rr){
            $arry[]=$rr;
        }
        echo json_encode($arry);
    }
    public function doPregunta()
    {
        $mensaje = $_POST['message'];
        $idContenidoCurso = $_POST["idCursoContenidoID"];
        $idUsuario = $_POST['idUsuario'];
        $sql = "INSERT INTO preguntas_respuestas set pregunta ='$mensaje' , curso_contenido_id='$idContenidoCurso', usuario_id='$idUsuario'";
        $insert = $this->conexion->query($sql);
        $resp = false;
        if ($insert) {
            $resp = true;
        }
        echo json_encode($resp);
    }
    public function getAllPreguntas()
    {
        $sql = "SELECT pr.id_pre_res,pr.pregunta,pr.respuesta,CONCAT(per.nombres , ' ' , per.apellidos) as pregunton,u.* FROM preguntas_respuestas  AS pr INNER JOIN usuarios  AS u ON pr.usuario_id=u.usuario_id INNER JOIN personas AS per ON per.persona_id=u.id_persona WHERE curso_contenido_id = '{$_POST['value']}'";
        $update = $this->conexion->query($sql);
        $lista = [];
        foreach ($update as $row) {
            $lista[] = $row;
        }
        echo json_encode($lista);
    }
    public function getAllPreguntasAdmin()
    {
        $idCurso = $_SESSION['cursoIdPregunta'];
        $sql = "SELECT * from curso_contenido WHERE id_curso = '$idCurso'";
        $update = $this->conexion->query($sql);
        $lista = [];
        foreach ($update as $row) {
            $lista[] = $row;
        }
        echo json_encode($lista);
    }
    public function getAllPreguntasXSesion()
    {
        $idCurso = $_SESSION['idDetalleContent'];
        $sql = "SELECT * from preguntas_respuestas WHERE curso_contenido_id = '$idCurso'";
        $update = $this->conexion->query($sql);
        $lista = [];
        foreach ($update as $row) {
            $lista[] = $row;
        }
        echo json_encode($lista);
    }
    public function infoCodigoReferido()
    {
        $respuesta['res'] = false;
        $explodeDatos = explode("_", $_POST['idCodigoReferido']);
        $userName = 'user_name';
        if (isset($explodeDatos[0]) && isset($explodeDatos[1])) {
            $idUsuario = is_numeric($explodeDatos[1]);
            if ($idUsuario) {
                $codigoReferido = $this->conexion->query("SELECT * FROM usuarios WHERE usuario_id = '{$explodeDatos[1]}' AND $userName ='{$explodeDatos[0]}'")->fetch_assoc();
                if (is_null($codigoReferido)) {
                    $respuesta['msj'] = 'Código de referido no valido';
                } else {
                    $respuesta['res'] = true;
                    $respuesta['msj'] = $_POST['idCodigoReferido'];
                }
            } else {
                $respuesta['msj'] = 'Código de referido no valido';
            }
        } else {
            $respuesta['msj'] = 'Código de referido no valido';
        }
        echo json_encode($respuesta);
    }
}
