<?php
require_once "utils/lib/phpqrcode/qrlib.php";
include_once  'utils/lib/Requests/library/Requests.php';
Requests::register_autoloader();
require_once "utils/lib/culqi-php/lib/culqi.php";
require_once "app/clases/EnvioEmail.php";
require_once "app/models/Correos.php";
require_once "app/models/Grupos.php";
require_once "app/clases/SendMailApi.php";

class Consulta2Controller extends Controller
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->getConexion();
    }

    public function renderCorreo()
    {
        $correo = new Correos;
        $getAll = $correo->getAll();
        echo json_encode($getAll);
    }
    public function editarCorreo()
    {
        $conexion = (new Conexion())->getConexion();
        $empresa = $conexion->query("select * from empresa  where empresa_id=1")->fetch_assoc();
        $urlLOGIN = '<a href="https://invalor.pe/dashboard/preseleccion" target="_blank" data-saferedirecturl="
        https://www.google.com/url?q=https://invalor.pe/dashboard/preseleccion&amp;source=gmail&amp;ust=1651959918613000&amp;usg=AOvVaw0Sxpgslv46LsF2qOzJClgU" 
        style="color: rgb(17, 85, 204);">Ir a Club InValor</a>';
        /*    $valoresEmpresa = array($empresa['whatsapp'], $empresa['email_princ'], $empresa['num_princ'],$urlLOGIN);
        $valoresEntrada = array('${@whatsapp}', '${@correo}', '${@numprincipal}','${@login}'); */
        /*  $replace = str_replace($valoresEntrada,  $valoresEmpresa, $_POST['cuerpo']); */
        $sql = "UPDATE correos set asunto=?  WHERE correo_id='{$_POST['idCorreo']}' ";

        $stmt = $this->conexion->prepare($sql);
        $correoConte=$_POST['cuerpo'];
        $stmt->bind_param("s", $correoConte);
        $respuesta = ["res" => false];
        if ($stmt->execute()) {
            $respuesta['res'] = true;
        }else{
            $respuesta["msg"] =$stmt->error;
        }
        return json_encode($respuesta);
    }
    public function detalleCorreo()
    {
        $correo = new Correos;
        $getAll = $correo->detalleCorreo($_POST['id']);
        echo json_encode($getAll);
    }
    public function infoUserInvitacion()
    {
        $sql = "select * from usuarios where usuario_id = '{$_POST['cod']}'";
        $respuesta = ["res" => true];
        if ($row = $this->conexion->query($sql)->fetch_assoc()) {
            $respuesta['res'] = true;
            $respuesta['data'] = $row;
        }
        return json_encode($respuesta);
    }

    public function actualizarCuentaBancaria()
    {
        $sql = "update cuentas_bancarias set banco='{$_POST['banco']}' ,numero='{$_POST['numero']}' where cuentas_id='{$_POST['cod']}' ";
        $respuesta = ["res" => true];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function agregarCuentaBancaria()
    {
        $sql = "insert into cuentas_bancarias set banco='{$_POST['banco']}' ,numero='{$_POST['numero']}', estado=1 ";
        $respuesta = ["res" => true];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function informacionCuentaBancaria()
    {
        $sql = "select * from cuentas_bancarias WHERE cuentas_id = '{$_POST['cod']}';";
        $respuesta = ["res" => true];
        if ($row = $this->conexion->query($sql)->fetch_assoc()) {
            $respuesta['res'] = true;
            $respuesta['data'] = $row;
        }
        return json_encode($respuesta);
    }

    public function eliminarCuentaBancaria()
    {
        $sql = "DELETE FROM cuentas_bancarias WHERE cuentas_id = '{$_POST['cod']}';";
        $respuesta = ["res" => true];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function guardarEsadoIngoUserestyd()
    {
        $sql = "update usuario_suscripcion set estado='{$_POST['est']}' where user_sus_id='{$_POST['cod']}' ";
        $respuesta = ["res" => true];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function guardarEstadoUser()
    {
        $respuesta = ["res" => true];
        $sql = "update usuarios set estado='{$_POST['estado']}' where usuario_id='{$_POST['cod']}'";
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function guardarInformacionExtraExtraSvd()
    {
        $respuesta = ["res" => false];
        $sql = "update cursos set extra=? where curso_id='{$_POST['cod']}'";
        $stmt = $this->conexion->prepare($sql);
        $contExtra = $_POST['extra'];
        $stmt->bind_param("s", $contExtra);

        if ($stmt->execute()) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function consultacursoExtraInfo()
    {
        $sql = "SELECT curso_id,extra FROM cursos where curso_id='{$_POST['curso']}'";
        $respuesta = ["res" => true];

        $respuesta["data"] = $this->conexion->query($sql)->fetch_assoc();

        return json_encode($respuesta);
    }

    public function gedhrisnadsdjhkasd()
    {
        $respuesta = ["res" => true];
        $porciones = explode("-", $_POST['lista-evl']);
        foreach ($porciones as $pro) {
            $temp = "[]";
            if (isset($_POST['lstd-' . $pro])) {
                $temp = json_encode($_POST['lstd-' . $pro]);
            }
            $sql = "update categoria_aseso set suslist='$temp' where cat_id='$pro' ";
            if (!$this->conexion->query($sql)) {
                $respuesta['res'] = false;
            }
        }
        return json_encode($respuesta);
    }

    public function agregarSubCaeSdjcmm()
    {
        $respuesta = ["res" => false];
        $sql = "insert into categoria_aseso set categoria='{$_POST['nombre']}',suslist='[]'";

        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function agregarSuscripClisuedAdm()
    {
        $respuesta = ["res" => false];
        $sql = "select * from suscripciones where suscripcion_id='{$_POST['tiposus']}'";
        $suscrip = $this->conexion->query($sql)->fetch_assoc();
        $dias = 0;
        if ($suscrip['suscripcion_id'] > 1) {
            if ($suscrip['periodo'] == 's') {
                $dias = "- 1 year";
            } else if ($suscrip['periodo'] == 'm') {
                $dias = "- 1 month";
            }

            $fechaReducido =  date("Y-m-d", strtotime($_POST['fechafin'] . $dias));
            $sql = "insert into usuario_suscripcion set id_usuario='{$_POST['usercod']}',
                  id_suscripcion='{$_POST['tiposus']}',
                  precio=0,
                  fecha_compra='$fechaReducido',
                  fecha_confirmacion='$fechaReducido',
                    fecha_caducidad='{$_POST['fechafin']}',
                                    tipo_estado='1',
                  estado=1,
                  tipo_pago=null,
                  documento='-',
                  nombre_rs='-',
                  direccion='-'";
            //echo $sql;
            if ($this->conexion->query($sql)) {
                $respuesta['res'] = true;
            }
        } else {
            $sql = "insert into usuario_suscripcion set id_usuario='{$_POST['usercod']}',
                  id_suscripcion=1,
                  precio=0,
                  fecha_compra=now(),
                  fecha_confirmacion=now(),
                  estado=1,
                  tipo_pago=null,
                  documento='-',
                  nombre_rs='-',
                  direccion='-'";
            if ($this->conexion->query($sql)) {
                $respuesta['res'] = true;
            }
        }

        return json_encode($respuesta);
    }

    public function registroConfirEmail()
    {
        $empresa = $this->conexion->query("select * from empresa where empresa_id=1")->fetch_assoc();
        $registroEmail = $this->conexion->query("SELECT * FROM correos WHERE correo_id=1")->fetch_assoc();
        $codigo = isset($_POST['valor']) ? $_POST['valor'] : '00000';
        $cuerpoRegistrarEmail = $registroEmail['asunto'];
        $cuerpoRegistrarEmail = str_replace('${@correo2}', $empresa['email_princ'], $cuerpoRegistrarEmail);
        $cuerpoRegistrarEmail = str_replace('${@numprincipal}', $empresa['num_princ'], $cuerpoRegistrarEmail);
        $cuerpoRegistrarEmail = str_replace('${@codigo}', $codigo, $cuerpoRegistrarEmail);

        $respuesta = ["res" => false];

        $respMail =  SendMailApi::sendMensaje([
            ["mail"=>$_POST['mail'],"nombre"=>""]
        ],"Codigo de Confirmacion",$cuerpoRegistrarEmail);
        $respMail = json_decode($respMail,true);

        if ($respMail["res"]) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function informacionCuponsistema()
    {
        /* $cupones = json_decode($_POST['cupon'], true); */

        $sql = "select * from cupones where cupon='{$_POST['cupon']}' and estado='1'";
        $respuesta = ["res" => false];
        if ($row = $this->conexion->query($sql)->fetch_assoc()) {
            $respuesta['res'] = true;
            $respuesta['datos'] = array('tipo' => $row['tipo'], 'monto' => $row['monto'], 'cupon' => $row['cupon']);
            /*          $respuesta['tipo'] = $row['tipo'];
            $respuesta['monto'] = $row['monto'];
            $respuesta['cupon'] = $row['cupon']; */
        }
        return json_encode($respuesta);
    }
    public function informacionSuscripcion()
    {
        $sql = "SELECT * FROM suscripciones where suscripcion_id='{$_POST['value']}'";
        $respuesta = ["res" => false];
        if ($row = $this->conexion->query($sql)->fetch_assoc()) {
            $respuesta['res'] = true;
            $respuesta['datos'] = $row;
        }
        return json_encode($respuesta);
    }
    public function informacionCurso()
    {
        /* var_dump($_POST);
        die(); */
        $sql = "SELECT * FROM cursos where curso_id='{$_POST['value']}'";
        $respuesta = ["res" => false];
        if ($row = $this->conexion->query($sql)->fetch_assoc()) {
            $respuesta['res'] = true;
            $respuesta['datos'] = $row;
        }
        return json_encode($respuesta);
    }
    public function eliminarCuponsistema()
    {
        $sql = "delete from cupones where cupon_id = '{$_POST['cupon']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function guardarCuponsistema()
    {
        $sql = "insert into cupones set id_creado='{$_SESSION['usuario-inv']}',tipo='{$_POST['tipo']}',
        cupon='{$_POST['cupon']}',monto='{$_POST['monto']}',fecha_c=NOW(),tipo_uso='{$_POST['modo']}' ";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function generarCuponsistema()
    {
        return json_encode(["cupon" => Tools::getToken(10)]);
    }

    public function guardarGaleriaRespoSocial()
    {
        $sql = "update responsabilidad_social set galeria=? where responsabilidad_id='{$_POST['item']}' ";
        $stmt = $this->conexion->prepare($sql);
        $descrip = $_POST['galeria'];
        $stmt->bind_param("s", $descrip);

        $respuesta = ["res" => false];
        if ($stmt->execute()) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function guardarIfoConfiNosotros()
    {
        $sql = "update empresa set titulo_video_nosotros='{$_POST['titulo']}', link_video_nosotros ='{$_POST['link']}'  where empresa_id='1'";
        //echo $sql;
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function guardarIfoConfiClub()
    {
        $sql = "update empresa set link_video_testimonio='{$_POST['testi']}' ,link_video_club ='{$_POST['link']}', contenido_club='{$_POST['conte']}'  where empresa_id='1'";
        //echo $sql;
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function guardarIfoConfiCurso()
    {
        $sql = "update empresa set titulo_video_curso='{$_POST['titulo']}',link_video_curso ='{$_POST['link']}' where empresa_id='1'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function asesoramientoTributaEdtItem()
    {
        $sql = "update asesoramiento_tributario set
        titulo='{$_POST['titulo']}'
        where tributario_id='{$_POST['asesoramiento']}';
";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function detalleReunionExcluUdt()
    {
        $sql = "update reuniones_exclusivas set video=?,descripcion=?,archivos=? 
where reunione_exclusiva_id='{$_POST['id']}'";
        $stmt = $this->conexion->prepare($sql);
        $descrip = $_POST['descripcion'];
        $video = $_POST['video'];
        $archivos = $_POST['files'];
        $stmt->bind_param("sss", $video, $descrip, $archivos);

        $respuesta = ["res" => false];
        if ($stmt->execute()) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function reunionExcludel()
    {
        $sql = "delete from reuniones_exclusivas where reunione_exclusiva_id='{$_POST['asesoramiento']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function reunionExcluEdt()
    {
        $sql = "update reuniones_exclusivas set titulo='{$_POST['titulo']}',bloque='{$_POST['bloque']}' 
                where reunione_exclusiva_id='{$_POST['asesoramiento']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function reunionExcluAdd()
    {
        $sql = "insert into reuniones_exclusivas set titulo='{$_POST['titulo']}',bloque='{$_POST['bloque']}',fecha=now()";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function listarEtiquetaReporEmpreLocal()
    {
        $sql = "SELECT etiqueta FROM reportes_empresas WHERE ubicacion ='Local' GROUP BY etiqueta";
        $result = $this->conexion->query($sql);
        $lista = [];
        foreach ($result as $row) {
            if (strlen($row['etiqueta']) > 0) {
                $lista[] = $row;
            }
        }
        return json_encode($lista);
    }
    public function listarEtiquetaReporEmpreExtranjera()
    {
        $sql = "SELECT etiqueta FROM reportes_empresas WHERE ubicacion ='Extranjera' GROUP BY etiqueta";
        $result = $this->conexion->query($sql);
        $lista = [];
        foreach ($result as $row) {
            if (strlen($row['etiqueta']) > 0) {
                $lista[] = $row;
            }
        }
        return json_encode($lista);
    }
    public function programaAvanzadoAdd()
    {
        $sql = "insert into programa_avansado set  estado='1',
        descripcion='{$_POST['descripcion']}',fecha=now(),titulo='{$_POST['titulo']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function functionprogramaAvanzadoDel()
    {
        $sql = "update programa_avansado set estado='0'  where programa_avansado_id='{$_POST['modulo']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function programaAvanzadoinfo()
    {
        $sql = "SELECT * FROM programa_avansado where programa_avansado_id='{$_POST['modulo']}'";

        return json_encode($this->conexion->query($sql)->fetch_assoc());
    }
    public function programaAvanzadoudt()
    {
        $sql = "update programa_avansado set titulo='{$_POST['titulo']}',descripcion='{$_POST['descripcion']}' where programa_avansado_id='{$_POST['modulo']}' ";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function programaAvanzadoLisa()
    {
        $sql = "SELECT * FROM programa_avanzado_detalle where id_programa_avanzado='{$_POST['modulo']}' ";
        $lista = [];
        foreach ($this->conexion->query($sql) as $res) {
            $lista[] = $res;
        }
        return json_encode($lista);
    }

    public function programaAvanzadoAdda()
    {
        $sql = "insert into programa_avanzado_detalle set id_programa_avanzado='{$_POST['modulo']}', titulo='{$_POST['titulo']}',fecha=now() ";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function itemEditarAvanzadoProgramaEE()
    {
        $sql = "update programa_avanzado_detalle set titulo='{$_POST['titulo']}' 
where programa_detalle_id='{$_POST['item']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function programaAvanzadoDetalleDel()
    {
        $sql = "delete from programa_avanzado_detalle where programa_detalle_id='{$_POST['item']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function indoDetalleItemProgAvanzado()
    {
        $sql = "SELECT * FROM programa_avanzado_detalle where programa_detalle_id='{$_POST['item']}'";
        return json_encode($this->conexion->query($sql)->fetch_assoc());
    }

    public function detalleprogramaAvanzadoUdt()
    {
        $sql = "update programa_avanzado_detalle set video=?,descripcion=?,archivos=? 
where programa_detalle_id='{$_POST['id']}'";
        //echo $sql;
        $stmt = $this->conexion->prepare($sql);
        $descrip = $_POST['descripcion'];
        $video = $_POST['video'];
        $archivos = $_POST['files'];
        $stmt->bind_param("sss", $video, $descrip, $archivos);

        $respuesta = ["res" => false];
        if ($stmt->execute()) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function itemEditarBasicoProgramaEE()
    {
        $sql = "update programa_basico_detalle set titulo='{$_POST['titulo']}' 
where programa_detalle_id='{$_POST['item']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function indoDetalleItemProgBasico()
    {
        $sql = "SELECT * FROM programa_basico_detalle where programa_detalle_id='{$_POST['item']}'";
        return json_encode($this->conexion->query($sql)->fetch_assoc());
    }

    public function detalleprogramaBasicoUdt()
    {
        $sql = "update programa_basico_detalle set video=?,descripcion=?,archivos=? 
where programa_detalle_id='{$_POST['id']}'";
        $stmt = $this->conexion->prepare($sql);
        $descrip = $_POST['descripcion'];
        $video = $_POST['video'];
        $archivos = $_POST['files'];
        $stmt->bind_param("sss", $video, $descrip, $archivos);

        $respuesta = ["res" => false];
        if ($stmt->execute()) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function programaBasicoDetalleDel()
    {
        $sql = "delete from programa_basico_detalle where programa_detalle_id='{$_POST['item']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function programaBasicoAdda()
    {
        $sql = "insert into programa_basico_detalle set id_programa_basico='{$_POST['modulo']}', titulo='{$_POST['titulo']}',fecha=now() ";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function programaBasicoLisa()
    {
        $sql = "SELECT * FROM programa_basico_detalle where id_programa_basico='{$_POST['modulo']}' ";
        $lista = [];
        foreach ($this->conexion->query($sql) as $res) {
            $lista[] = $res;
        }
        return json_encode($lista);
    }
    public function programabasicoudt()
    {
        $sql = "update programa_basico set titulo='{$_POST['titulo']}',descripcion='{$_POST['descripcion']}' where programa_basico_id='{$_POST['modulo']}' ";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function programaBasicoinfo()
    {
        $sql = "SELECT * FROM programa_basico where programa_basico_id='{$_POST['modulo']}'";

        return json_encode($this->conexion->query($sql)->fetch_assoc());
    }

    public function functionprogramaBasicoDel()
    {
        $sql = "update programa_basico set estado='0'  where programa_basico_id='{$_POST['modulo']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function programaBasicoAdd()
    {
        $sql = "insert into programa_basico set  estado='1',
        descripcion='{$_POST['descripcion']}',fecha=now(),titulo='{$_POST['titulo']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function detalleAsesoramientoTributarioUdt()
    {
        $sql = "update asesoramiento_tributario set video=?,descripcion=?,archivos=?,
 fecha=?,linkzoon=?
where tributario_id='{$_POST['id']}'";
        $stmt = $this->conexion->prepare($sql);
        $descrip = $_POST['descripcion'];
        $video = $_POST['video'];

        $fecha = $_POST['fecha'];
        $linkzoon = $_POST['linkZoon'];

        $archivos = $_POST['files'];
        $stmt->bind_param("sssss", $video, $descrip, $archivos, $fecha, $linkzoon);

        $respuesta = ["res" => false];
        if ($stmt->execute()) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function detalleAsesoramientoUdt()
    {
        $sql = "update asesoramiento_sab set video=?,descripcion=?,archivos=? 
where asesoramiento_id='{$_POST['id']}'";
        $stmt = $this->conexion->prepare($sql);
        $descrip = $_POST['descripcion'];
        $video = $_POST['video'];
        $archivos = $_POST['files'];
        $stmt->bind_param("sss", $video, $descrip, $archivos);

        $respuesta = ["res" => false];
        if ($stmt->execute()) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function asesoramientoTribuDelItem()
    {
        $sql = "delete from asesoramiento_tributario
        where tributario_id='{$_POST['asesoramiento']}';
";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function asesoramientoDelItem()
    {
        $sql = "delete from asesoramiento_sab 
        where asesoramiento_id='{$_POST['asesoramiento']}';
";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function asesoramientoEdtItem()
    {
        $sql = "update asesoramiento_sab set
        titulo='{$_POST['titulo']}', categoria='{$_POST['categoria']}'
        where asesoramiento_id='{$_POST['asesoramiento']}';
";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function asesoramientoTribuAddItem()
    {
        $sql = "insert into asesoramiento_tributario set titulo='{$_POST['titulo']}',fecha=now() ";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function asesoramientoAddItem()
    {
        $sql = "insert into asesoramiento_sab set titulo='{$_POST['titulo']}', categoria='{$_POST['categoria']}',fecha=now() ";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function gusrdadDataGrafEs()
    {
        $sql = "update grafico_datos set contenido=? where grafico_id=1";
        $stmt = $this->conexion->prepare($sql);
        $descrip = $_POST['dato'];
        $stmt->bind_param("s", $descrip);

        $respuesta = ["res" => false];
        if ($stmt->execute()) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function guardarImportacionExelFil()
    {
        $tempL = json_decode($_POST['lista'], true);
        //var_dump($tempL);
        $respuesta = ["res" => true];
        $sql2 = "DELETE FROM graf_nuestra_ope";
        if ($this->conexion->query($sql2)) {
            foreach ($tempL as $te) {
                $sql = "insert into graf_nuestra_ope set fecha='{$te[0]}',portafolio='{$te[1]}',
                        operacion='{$te[2]}',mercado='{$te[3]}',ticker='{$te[4]}',precio='{$te[5]}'";

                if ($this->conexion->query($sql)) {
                    $respuesta['res'] = true;
                }
            }
        }

        return json_encode($respuesta);
    }
    public function guardarCambiCursoDeta()
    {
        $sql = "update curso_contenido set descripcion=?,contenido=? where curso_contenido_id='{$_POST['curso']}'";
        $stmt = $this->conexion->prepare($sql);
        $descrip = $_POST['descripcion'];
        $conte = $_POST['contenido'];
        $stmt->bind_param("ss", $descrip, $conte);

        $respuesta = ["res" => false];
        if ($stmt->execute()) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function detalleSelCurso()
    {
        $detalle = $this->conexion->query("select * from curso_contenido where curso_contenido_id='{$_POST['item']}'");
        return json_encode($detalle->fetch_assoc());
    }
    public function seterEstadoSelDash()
    {

        if ($_POST['odp'] == 'suscrip') {
            $respuesta = ["res" => false, "msg" => 'No Tienes Una  Suscripción activa'];
            $sql = "SELECT * FROM usuario_suscripcion WHERE id_usuario = '{$_SESSION['usuario-inv']}' AND estado='1'";
            if ($rowww = $this->conexion->query($sql)->fetch_assoc()) {

                //echo $rowww['fecha_caducidad'] ."<>".date("Y-m-d");
                if ($rowww['id_suscripcion']==1){
                    $respuesta["res"] = true;
                    $_SESSION['dash'] = $_POST['odp'];
                }else{

                    if (is_null($rowww['fecha_caducidad'])){
                        $respuesta["res"] = true;
                        $_SESSION['dash'] = $_POST['odp'];
                    }elseif($rowww['fecha_caducidad']> date("Y-m-d",strtotime(date("Y-m-d")."- 2 days"))){
                        $respuesta["res"] = true;
                        $_SESSION['dash'] = $_POST['odp'];
                    }else{
                        $respuesta["msg"]="Su suscripción venció y no fue renovada";
                    }
                }

            }
            return json_encode($respuesta);
        } else {
            $_SESSION['dash'] = $_POST['odp'];
            return json_encode(["res" => true]);
        }
    }

    public function agregarTestimonio()
    {
        $sql = "insert into testimonios set contenido='{$_POST['testimonio']}', id_usuario='{$_SESSION['usuario-inv']}',fecha=now() ";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function delTestimonion()
    {
        $sql = "delete from testimonios where  testimonio_id='{$_POST['test']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function infoTesti()
    {
        $sql = "SELECT * FROM testimonios where testimonio_id='{$_POST['test']}'";
        return json_encode($this->conexion->query($sql)->fetch_assoc());
    }
    public function delRentaDato()
    {
        $sql = "delete from graf_rentabilidad where rentabilidad_id='{$_POST['item']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function delComprVenta()
    {
        $sql = "delete from graf_compventa where compventa_id='{$_POST['item']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function addRentabilidadDato()
    {
        $sql = "insert into graf_rentabilidad set fecha='{$_POST['fecha']}',numero='{$_POST['numero']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function delArchivoDash()
    {

        $sql = "delete from archivos_operaciones where archivo_ope_id='{$_POST['file']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function delNuestraOpDash()
    {

        $sql = "delete from graf_nuestra_ope where nueope_id='{$_POST['item']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function addArchivoDash()
    {

        $sql = "insert into archivos_operaciones set titulo='{$_POST['titulo']}',
  archivo='{$_POST['archivo']}',
  tipo='{$_POST['tipo']}',
  fecha=now()";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function addnuestraopeaDato()
    {
        $sql = "insert into graf_nuestra_ope set fecha='{$_POST['fecha']}',numero='{$_POST['numero']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function addcompventaDato()
    {
        $sql = "insert into graf_compventa set fecha='{$_POST['fecha']}',numero='{$_POST['numero']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function listaopeven()
    {
        $sql = "SELECT * FROM grafico_datos where grafico_id='1'";
        $result = $this->conexion->query($sql)->fetch_assoc();
        return $result['contenido'];
    }
    public function listaRentaDash()
    {
        $sql = "SELECT * FROM graf_rentabilidad where estado='1' ORDER BY fecha ASC";
        $result = $this->conexion->query($sql);
        $lista = [];
        foreach ($result as $resu) {
            $lista[] = $resu;
        }
        return json_encode($lista);
    }
    public function listaNuestraOpe()
    {
        $sql = "SELECT * FROM graf_nuestra_ope  ORDER BY fecha ASC";
        $result = $this->conexion->query($sql);
        $lista = [];
        foreach ($result as $resu) {
            $lista[] = $resu;
        }
        return json_encode($lista);
    }
    public function listaArchivoDash()
    {
        $sql = "SELECT * FROM archivos_operaciones where estado='1'";
        $result = $this->conexion->query($sql);
        $lista = [];
        foreach ($result as $resu) {
            $lista[] = $resu;
        }
        return json_encode($lista);
    }
    public function infoResponsabilidad()
    {
        $sql = "select * from responsabilidad_social where responsabilidad_id='{$_POST['id']}'";
        return json_encode($this->conexion->query($sql)->fetch_assoc());
    }

    public function infoNotaPrensa()
    {
        $sql = "select * from notas_prensa where nota_prensa_id='{$_POST['id']}'";
        return json_encode($this->conexion->query($sql)->fetch_assoc());
    }
    public function deelResponsabilidad()
    {
        $respuesta = ["res" => false];
        $sql = "delete from responsabilidad_social where responsabilidad_id='{$_POST['iditem']}'";
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function deelNotaPrensa()
    {
        $respuesta = ["res" => false];
        $sql = "delete from notas_prensa where nota_prensa_id='{$_POST['iditem']}'";
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function infoEveno()
    {
        $sql = "select * from eventos where evento_id='{$_POST['id']}'";
        return json_encode($this->conexion->query($sql)->fetch_assoc());
    }
    public function deelEvento()
    {
        $respuesta = ["res" => false];
        $sql = "delete from eventos where evento_id='{$_POST['iditem']}'";
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function consultaDocDNI()
    {

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, URL_CONSULTAS_SUNAT . '/consulta/dni/' . $_POST['doc']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $data = curl_exec($ch);
        curl_close($ch);
        //echo $data;
        echo $data;
    }
    public function actualizarSeriesNumeros()
    {
        //var_dump($_POST);
        $sql = "update documentos_empresas  set serie='{$_POST["seriebol"]}',numero='{$_POST["numerobol"]}' where id_tido=1";
        $this->conexion->query($sql);
        $sql = "update documentos_empresas  set serie='{$_POST["seriefac"]}',numero='{$_POST["numerofa"]}' where id_tido=2";
        $this->conexion->query($sql);
        $sql = "update documentos_empresas  set serie='{$_POST["serienoc"]}',numero='{$_POST["numeronoc"]}' where id_tido=3";
        //echo $sql;
        $this->conexion->query($sql);
        return json_encode(["res" => true]);
    }

    public function generarCupon()
    {
        $token = Tools::getToken(20);
        $sql = "select * from usuarios where usuario_id='{$_SESSION['usuario-inv']}'";
        $infoUser = $this->conexion->query($sql)->fetch_assoc();
        $link =  URL::to('/registrar/referido/' . $token  . '_' . $infoUser['usuario_id']);
        $respuesta = array('resz' => true, 'token' => $link);
        echo json_encode($respuesta);
    }

    public function cambiarTarjeta()
    {
        $respuesta = ["res" => false];
        $sql = "select * from usuario_culqi_suscrip where id_usuario='{$_SESSION['usuario-inv']}'";
        $cul_info = $this->conexion->query($sql)->fetch_assoc();
        $card_culqi = json_decode($cul_info['cards_culqi'], true);
        try {
            $culqi = new Culqi\Culqi(array('api_key' => SECRET_KEY));

            $cardRes = $culqi->Cards->update($card_culqi['id'], array(
                "token_id" => $_POST['token']
            ));

            $stmt = $this->conexion->prepare("update usuario_culqi_suscrip set cards_culqi=? where user_culqi_id='{$cul_info['user_culqi_id']}'");

            $culData = json_encode($cardRes);
            $stmt->bind_param("s", $culData);
            if ($stmt->execute()) {
                $respuesta["res"] = true;
            }
        } catch (Exception $e) {
            $objerr = json_decode($e->getMessage(), true);
            $respuesta["res"] = false;
            $respuesta["msg"] = $objerr['user_message'];
        }
        return json_encode($respuesta);
    }

    public function cancelarSuscripcionUsuario()
    {
        $resul  = $this->conexion->query("select us.*,s.nombre from usuario_suscripcion us
join suscripciones s on s.suscripcion_id = us.id_suscripcion
where us.id_usuario='{$_SESSION['usuario-inv']}' 
 and us.estado=1 ");
        $respuesta = ["res" => false];
        if ($miSuscripcion = $resul->fetch_assoc()) {
            $idUsa = $miSuscripcion['user_sus_id'];
            $sqlCancel = "UPDATE usuario_suscripcion SET estado = '0' WHERE user_sus_id='$idUsa'";
            $this->conexion->query($sqlCancel);
            $sqlUsuario = "SELECT * from usuarios where usuario_id='{$_SESSION['usuario-inv']}'";

            $sqlEjecutada = $this->conexion->query($sqlUsuario)->fetch_assoc();
            $empresa = $this->conexion->query("select * from empresa where empresa_id=1")->fetch_assoc();
            $notificarCurso = $this->conexion->query("SELECT * FROM correos WHERE correo_id=11")->fetch_assoc();
            $cuerpoNotificarCurso = $notificarCurso['asunto'];
            $cuerpoNotificarCurso = str_replace('${@cliente}', $sqlEjecutada['user_name'], $cuerpoNotificarCurso);
            if ($miSuscripcion['id_suscripcion'] > 1) {
                $sql = "select * from usuario_culqi_suscrip where id_usuario='{$_SESSION['usuario-inv']}'";

                if ($cul_info = $this->conexion->query($sql)->fetch_assoc()) {
                    $suscripcion_culqi = json_decode($cul_info['subscriptions_culqi'], true);
                    $card_culqi = json_decode($cul_info['cards_culqi'], true);
                    $custom_culqi = json_decode($cul_info['customers_culqi'], true);
                    $culqi = new Culqi\Culqi(array('api_key' => SECRET_KEY));
                    try {
                        $culqi->Subscriptions->delete($suscripcion_culqi['id']);
                    } catch (Exception $e) {
                    }
                    try {
                        $culqi->Cards->delete($card_culqi['id']);
                    } catch (Exception $e) {
                    }
                    try {
                        $culqi->Customers->delete($custom_culqi['id']);
                    } catch (Exception $e) {
                    }
                    $sql = "DELETE FROM usuario_culqi_suscrip WHERE user_culqi_id = '{$cul_info['user_culqi_id']}';";
                    $this->conexion->query($sql);
                }

                $sql = "insert into usuario_suscripcion set id_usuario='{$_SESSION['usuario-inv']}',id_suscripcion='1',
  precio='0',fecha_confirmacion=NOW(),estado='1'";
                if ($this->conexion->query($sql)) {
                    $respuesta['res'] = true;

                    $respMail =  SendMailApi::sendMensaje([
                        ["mail"=>'pagos@invalor.pe',"nombre"=>""]
                    ],"Cancelacion Suscripcion",$cuerpoNotificarCurso);
                }
            }
        }
        return json_encode($respuesta);
    }

    public function resetPassword()
    {
        $sql = "select * from usuarios where  usuario_id='{$_SESSION['usuario-inv']}'";
        $usuarios = $this->conexion->query($sql)->fetch_assoc();

        $respuesta = ["res" => false, "msg" => ''];

        if ($usuarios['user_clave'] == sha1($_POST['oldPassword'])) {
            if ($_POST['newPassword'] == $_POST['confirmPassword']) {
                $sql = "update usuarios set  user_clave=sha1('{$_POST['newPassword']}')  where  usuario_id='{$_SESSION['usuario-inv']}'";
                if ($this->conexion->query($sql)) {
                    $respuesta["res"] = true;
                } else {
                    $respuesta["msg"] = 'no se pudo cambiar la contraseña';
                }
            } else {
                $respuesta["msg"] = 'No coinciden la nueva contraseña con la confirmacion';
            }
        } else {
            $respuesta["msg"] = 'No coinciden la contraseña anterior';
        }


        return json_encode($respuesta);
    }


    public function updateInfoUsuario()
    {
        $sql = "select * from usuarios where  usuario_id='{$_SESSION['usuario-inv']}'";
        $usuarios = $this->conexion->query($sql)->fetch_assoc();

        $respuesta = ["res" => false, "msg" => ''];
        $sql = "SELECT * FROM usuarios where  usuario_id='{$_SESSION['usuario-inv']}'";
        $resp = $this->conexion->query($sql)->fetch_assoc();
        $sqlBuscarNombres = "SELECT * FROM personas where  persona_id='{$resp['id_persona']}'";
        $respPersona = $this->conexion->query($sqlBuscarNombres)->fetch_assoc();

        $sqlUpdateInfo = "UPDATE personas set  nombres='{$_POST["nombre"]}', apellidos='{$_POST["apellido"]}',  
        celular = '{$_POST["phoneNumberUser"]}',fecha_n ='{$_POST["dobUser"]}',profesion='{$_POST["profesion"]}',direccion='{$_POST['direccion']}'
        where  persona_id='{$respPersona['persona_id']}'";
        if ($this->conexion->query($sqlUpdateInfo)) {
            $respuesta["res"] = true;
            $respuesta["msg"] = 'Actualizacion correcta';
        } else {
            $respuesta["msg"] = 'No se pudo actualizar la info';
        }
        /* if ($usuarios['user_clave'] == sha1($_POST['oldPassword'])) {
            if ($_POST['newPassword'] == $_POST['confirmPassword']) {
                $sql = "update usuarios set  user_clave=sha1('{$_POST['newPassword']}')  where  usuario_id='{$_SESSION['usuario-inv']}'";
                if ($this->conexion->query($sql)) {
                    $respuesta["res"] = true;
                } else {
                    $respuesta["msg"] = 'no se pudo cambiar la contraseña';
                }
            } else {
                $respuesta["msg"] = 'No coinciden la nueva contraseña con la confirmacion';
            }
        } else {
            $respuesta["msg"] = 'No coinciden la contraseña anterior';
        } */


        return json_encode($respuesta);
    }
    public function guardarContenidoCurso()
    {
        $stmt = $this->conexion->prepare("update cursos set contenido=? where curso_id='{$_POST['curso']}' ");

        $contenido = $_POST['contenido'];
        $stmt->bind_param("s", $contenido);

        $respuesta = ["res" => false];
        if ($stmt->execute()) {
            $respuesta = ["res" => true];
        }
        return json_encode($respuesta);
    }
    public function genCodeQR()
    {
        $text = urldecode($_GET['t']);
        QRcode::png("" . $text);
    }











    public function detalleIntermedioUdt()
    {
        $sql = "update programa_intermedio_detalle set video=?,descripcion=?,archivos=? 
where programa_detalle_id='{$_POST['id']}'";
        $stmt = $this->conexion->prepare($sql);
        $descrip = $_POST['descripcion'];
        $video = $_POST['video'];
        $archivos = $_POST['files'];
        $stmt->bind_param("sss", $video, $descrip, $archivos);

        $respuesta = ["res" => false];
        if ($stmt->execute()) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function IntermedioDetalleDel()
    {
        $sql = "delete from programa_intermedio_detalle where programa_detalle_id='{$_POST['item']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function IntermedioAdda()
    {
        $sql = "insert into programa_intermedio_detalle set id_programa_intermedio='{$_POST['modulo']}', titulo='{$_POST['titulo']}',fecha=now() ";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function IntermedioLisa()
    {
        $sql = "SELECT * FROM programa_intermedio_detalle where id_programa_intermedio='{$_POST['modulo']}' ";
        $lista = [];
        foreach ($this->conexion->query($sql) as $res) {
            $lista[] = $res;
        }
        return json_encode($lista);
    }
    public function Intermedioudt()
    {
        $sql = "update programa_intermedio set titulo='{$_POST['titulo']}',descripcion='{$_POST['descripcion']}' where programa_intermedio_id='{$_POST['modulo']}' ";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function Intermedioinfo()
    {
        $sql = "SELECT * FROM programa_intermedio where programa_intermedio_id='{$_POST['modulo']}'";

        return json_encode($this->conexion->query($sql)->fetch_assoc());
    }

    public function functionIntermedioDel()
    {
        $sql = "update programa_intermedio set estado='0'  where programa_intermedio_id='{$_POST['modulo']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }

    public function programaIntermedioAdd()
    {
        $sql = "insert into programa_intermedio set  estado='1',
        descripcion='{$_POST['descripcion']}',fecha=now(),titulo='{$_POST['titulo']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function programaIntermedioLisa()
    {
        $sql = "SELECT * FROM programa_intermedio_detalle where id_programa_intermedio='{$_POST['modulo']}' ";
        $lista = [];
        foreach ($this->conexion->query($sql) as $res) {
            $lista[] = $res;
        }
        return json_encode($lista);
    }
    public function programaIntermedioAdda()
    {
        $sql = "insert into programa_intermedio_detalle set id_programa_intermedio='{$_POST['modulo']}', titulo='{$_POST['titulo']}',fecha=now() ";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function programaIntermedioinfo()
    {
        $sql = "SELECT * FROM programa_intermedio where programa_intermedio_id='{$_POST['modulo']}'";

        return json_encode($this->conexion->query($sql)->fetch_assoc());
    }
    public function programaIntermedioudt()
    {
        $sql = "update programa_intermedio set titulo='{$_POST['titulo']}',descripcion='{$_POST['descripcion']}' where programa_intermedio_id='{$_POST['modulo']}' ";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function indoDetalleItemProgIntermedio()
    {
        $sql = "SELECT * FROM programa_intermedio_detalle where programa_detalle_id='{$_POST['item']}'";
        return json_encode($this->conexion->query($sql)->fetch_assoc());
    }
    public function itemEditarIntermedioProgramaEE()
    {
        $sql = "update programa_intermedio_detalle set titulo='{$_POST['titulo']}' 
where programa_detalle_id='{$_POST['item']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function functionprogramaIntermedioDel()
    {
        $sql = "update programa_intermedio set estado='0'  where programa_intermedio_id='{$_POST['modulo']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function programaIntermedioDetalleDel()
    {
        $sql = "delete from programa_intermedio_detalle where programa_detalle_id='{$_POST['item']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function detalleprogramaIntermedioUdt()
    {
        $sql = "update programa_intermedio_detalle set video=?,descripcion=?,archivos=? 
where programa_detalle_id='{$_POST['id']}'";
        $stmt = $this->conexion->prepare($sql);
        $descrip = $_POST['descripcion'];
        $video = $_POST['video'];
        $archivos = $_POST['files'];
        $stmt->bind_param("sss", $video, $descrip, $archivos);

        $respuesta = ["res" => false];
        if ($stmt->execute()) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }




    public function renderGrupo()
    {
        $correo = new Grupos;
        $getAll = $correo->getAll();
        echo json_encode($getAll);
    }
    public function editarGrupo()
    {
        $sql = "UPDATE grupos set nombre='{$_POST['nombreGrupoEdit']}',url='{$_POST['urlGrupoEdit']}',tipo_grupo='{$_POST['tipoGrupoEdit']}' WHERE grupo_id='{$_POST['idGrupoEdit']}'";

        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    /* public function addGrupo()
    {
        $sql = "INSERT grupos set nombre='{$_POST['nombreGrupoAdd']}',url='{$_POST['urlGrupoAdd']}',tipo_grupo='{$_POST['tipoGrupoAdd']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    } */
    public function detalleGrupo()
    {
        $correo = new Grupos;
        $getAll = $correo->detalleGrupo($_POST['id']);
        echo json_encode($getAll);
    }


    public function renderGrupoEspecifico()
    {
        $correo = new Grupos;
        $getAll = $correo->getAllEspecificosById();
        echo json_encode($getAll);
    }


    public function addGrupoEspecifico()
    {
        $idGrupo = $_SESSION['idGrupo_Usuario'];
        $sql = "INSERT grupos_usuarios set grupo_id='$idGrupo',usuario_id='{$_POST['idUsuarioGrupo']}'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
    public function deleteGrupoEspecifico()
    {

        $id = $_POST['value'];
        $sql = "DELETE FROM  grupos_usuarios WHERE id_grupo_usuario = '$id'";
        $respuesta = ["res" => false];
        if ($this->conexion->query($sql)) {
            $respuesta['res'] = true;
        }
        return json_encode($respuesta);
    }
}
