<?php
require_once "app/models/Suscripcion.php";
require_once "app/models/SuscripcionesDetalle.php";
require_once "app/models/UsuarioSuscripcion.php";
require_once "app/models/UsuarioCulqiSuscrip.php";
include_once  'utils/lib/Requests/library/Requests.php';
Requests::register_autoloader();
require_once "utils/lib/culqi-php/lib/culqi.php";
require_once "app/clases/EnvioEmail.php";
require_once "app/clases/SendMailApi.php";

class SuscripcionesController extends Controller
{
    private $suscripcion;
    private $suscripcionesDetalle;
    private $usuarioSuscripcion;
    private $usuarioCulqiSuscrip;

    public function __construct()
    {
        $this->suscripcion = new Suscripcion();
        $this->suscripcionesDetalle = new SuscripcionesDetalle();
        $this->usuarioSuscripcion = new UsuarioSuscripcion();
        $this->usuarioCulqiSuscrip = new UsuarioCulqiSuscrip();
        $this->conexion = (new Conexion())->getConexion();
    }

    public function nuevaSuscripcionCulqiPago(){

        $respuesta = ["res" => false];
        $sql = "update usuario_suscripcion set estado='3' where  id_usuario='{$_SESSION['usuario-inv']}' ";
        $this->suscripcion->exeSql($sql);
        $num_documento = strlen($_POST['numero_cli']) < 8 ? '-' : $_POST['numero_cli'];
        $nombre_cli = strlen(trim($_POST['nombre_cli'])) == 0 ? '-' : $_POST['nombre_cli'];
        $direccion_cli = strlen(trim($_POST['direccion_cli'])) == 0 ? '-' : $_POST['direccion_cli'];

        $sql = "select * from suscripciones where suscripcion_id='{$_POST['suscrip']}'";
        $resultSuscrip = $this->suscripcion->exeSql($sql)->fetch_assoc();

        $this->usuarioSuscripcion->setIdSuscripcion($_POST['suscrip']);
        $this->usuarioSuscripcion->setIdUsuario($_SESSION['usuario-inv']);
        $this->usuarioSuscripcion->setPrecio($resultSuscrip['precio']);
        $this->usuarioSuscripcion->setEstado('2');

        $this->usuarioSuscripcion->setTipoPago($_POST['tidoc']);
        $this->usuarioSuscripcion->setDocumento($num_documento);
        $this->usuarioSuscripcion->setNombreRs($nombre_cli);
        $this->usuarioSuscripcion->setDireccion($direccion_cli);
        $this->usuarioSuscripcion->setReferido('');
        if ($this->usuarioSuscripcion->registrar()) {
            $respuesta["res"] = true;
            $usuarioSusId = $this->usuarioSuscripcion->getUserSusId();

            if (isset($_POST['cupones'])) {
                $cupones = json_decode($_POST['cupones'], true);
                $fecha = date('Y-m-d');
                foreach ($cupones as $cupon) {
                    /*$this->conexion->query("UPDATE cupones set fecha_u='$fecha', estado='2' ,
referencia ='s-$usuarioSusId' WHERE cupon='$cupon' AND estado='1'");*/

                    try {
                        $sql="select * from cupones where cupon='$cupon' and estado='1'";
                        $rowq=$this->conexion->query($sql)->fetch_assoc();

                        $sql="insert into cupones_usado set id_cupon='{$rowq['cupon_id']}',
                              id_usuario'{$_SESSION['usuario-inv']}',fecha='$fecha',referencia='s-$usuarioSusId' ";
                        $this->conexion->query($sql);

                        if ($rowq['tipo_uso']==1) {
                            $sql = "update cupones set estado='2' where cupon_id='{$rowq['cupon_id']}' ";
                            $this->conexion->query($sql);
                        }
                    }catch (Exception $e){

                    }
                }
            }

            $sql="select * from usuarios where usuario_id='{$_SESSION['usuario-inv']}'";

            $usuarioData = $this->conexion->query($sql)->fetch_assoc();

            $tarjetasDta = json_decode($_POST['tarjetasDta'],true);

            $tarjetaDataInf = $this->conexion->query("select * from tarjetas where tarjeta_id='{$tarjetasDta['cod']}'
                         and id_usuario='{$_SESSION['usuario-inv']}'")->fetch_assoc();

            $objTarje = json_decode($tarjetaDataInf['data'],true);

            $dataInfoUs=json_decode($_POST['infoDstUsr'],true);

            $culqi = new Culqi\Culqi(array('api_key' => SECRET_KEY));

            try {
                $charge = $culqi->Charges->create(
                    array(
                        "amount" => str_replace(".","",$_POST['monto']),
                        "capture" => true,
                        "currency_code" => "PEN",
                        "description" => "Venta de Suscripcion",
                        "email" => $usuarioData["email"],
                        "installments" => $_POST['coutaSel']==1?0:$_POST['coutaSel'],
                        "antifraud_details" => array(
                            "address" => (is_null($dataInfoUs['dreccion']) || strlen($dataInfoUs['dreccion']) == 0) ? 'nn' : $dataInfoUs['dreccion'],
                            "address_city" => $dataInfoUs['ciudad'],
                            "country_code" => "PE",
                            "first_name" => $dataInfoUs['nombres'],
                            "last_name" => $dataInfoUs['apellidos'],
                            "phone_number" => $dataInfoUs['celular'],
                        ),
                        "metadata" => array(
                            "id_compra" => $usuarioSusId,
                            "tipoCompra" => "plan"
                        ),
                        "source_id" => $objTarje['id'],
                    )
                );

                $dataAntifraude= json_encode(array(
                    "address" => (is_null($dataInfoUs['dreccion']) || strlen($dataInfoUs['dreccion']) == 0) ? 'nn' : $dataInfoUs['dreccion'],
                    "address_city" => $dataInfoUs['ciudad'],
                    "country_code" => "PE",
                    "first_name" => $dataInfoUs['nombres'],
                    "last_name" => $dataInfoUs['apellidos'],
                    "phone_number" => $dataInfoUs['celular'],
                ));

                $sql="update usuario_suscripcion  set data_anti=?,primera_res_culq=? where user_sus_id='$usuarioSusId'";

                $respuestaPago =   json_encode($charge);
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param("ss", $dataAntifraude,$respuestaPago);
                $stmt->execute();
                $respuesta["res"]= true;
                $respuesta["pred"]= $charge;
            }catch (Exception $e){
                $objerr = json_decode($e->getMessage(), true);
                //var_dump($objerr);
                $respuesta["res"] = false;
                $respuesta["msg"] = $objerr['merchant_message'];
            }
        }else{
            $respuesta["msg"]='No se pudo registrar su suscripcion';
        }
        return json_encode($respuesta);
    }

    public function suscripcionGratuitar()
    {

        $respuesta = ["res" => false];
        $sql = "select * from usuario_suscripcion where  id_usuario='{$_SESSION['usuario-inv']}' and estado='1'";
        if ($row = $this->suscripcion->exeSql($sql)->fetch_assoc()) {
            $sql = "update usuario_suscripcion set estado='3' where user_sus_id='{$row['user_sus_id']}'";
            $this->suscripcion->exeSql($sql);

            $sql = "select * from usuario_culqi_suscrip where id_usuario='{$_SESSION['usuario-inv']}'";
            if ($cul_info = $this->suscripcion->exeSql($sql)->fetch_assoc()) {
                $suscripcion_culqi = json_decode($cul_info['subscriptions_culqi'], true);
                $card_culqi = json_decode($cul_info['cards_culqi'], true);
                $custom_culqi = json_decode($cul_info['customers_culqi'], true);
                try {
                    $culqi = new Culqi\Culqi(array('api_key' => SECRET_KEY));
                    $culqi->Subscriptions->delete($suscripcion_culqi['id']);
                    $culqi->Cards->delete($card_culqi['id']);
                    $culqi->Customers->delete($custom_culqi['id']);
                } catch (Exception $e) {
                }
                $sql = "DELETE FROM usuario_culqi_suscrip WHERE user_culqi_id = '{$cul_info['user_culqi_id']}';";
                $this->suscripcion->exeSql($sql);
            }

            $sql = "insert into usuario_suscripcion set id_usuario='{$_SESSION['usuario-inv']}',id_suscripcion='{$_POST['selSus']}',
  precio='0',fecha_confirmacion=NOW(),estado='1'";
            if ($this->suscripcion->exeSql($sql)) {
                $respuesta['res'] = true;
            }
        } else {
            $sql = "insert into usuario_suscripcion set id_usuario='{$_SESSION['usuario-inv']}',id_suscripcion='{$_POST['selSus']}',
  precio='0',fecha_confirmacion=NOW(),estado='1'";
            if ($this->suscripcion->exeSql($sql)) {
                $respuesta['res'] = true;
            }
        }
        $empresa = $this->suscripcion->exeSql("select * from empresa where empresa_id=1")->fetch_assoc();
        $compra['fecha_format'] = date("Y-m-d");
        $usuarioCompr =  $this->suscripcion->exeSql("select u.*,p.nombres from usuarios u
              join personas p on p.persona_id = u.id_persona  where u.usuario_id='{$_SESSION['usuario-inv']}' ")->fetch_assoc();

        $suscripcion = $this->suscripcion->exeSql("select * from suscripciones where suscripcion_id='{$_POST['selSus']}'")->fetch_assoc();



        /*   $logo = '<img src="https://ci5.googleusercontent.com/proxy/44CEK7Kl3pHOM8SIcmKG9UYzuDe0ObyfDXIl_SZZ4ObGu0_DbpDWPw7aJC95lzhhuxKYgAJttCTgbQ_hmgD0V371UNE=s0-d-e1-ft#https://invalor.pe/public/assets/images/logo4.png" width="300" class="CToWUd" style="display: block; max-width: 166px;">'; */
        $wapp = '<a href="https://api.whatsapp.com/send?phone=51967637859&amp;text=Hola%20In-valor." target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://api.whatsapp.com/send?phone%3D51967637859%26text%3DHola%2520In-valor.&amp;source=gmail&amp;ust=1651959918613000&amp;usg=AOvVaw3VEqUlY8g_UtYTr3fbbgxZ" style="color: rgb(17, 85, 204);">                       
        Whatsapp</a>';
        $club = '<a href="https://invalor.pe/dashboard/preseleccion" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://invalor.pe/dashboard/preseleccion&amp;source=gmail&amp;ust=1651959918613000&amp;usg=AOvVaw0Sxpgslv46LsF2qOzJClgU" style="color: rgb(17, 85, 204);">Ir a Club InValor</a>';
        $correo = '<a href="mailto:informes@invalor.pe" target="_blank" style="color: rgb(17, 85, 204);">informes@invalor.pe</a>';

        $invitacionBD = $this->conexion->query("SELECT * FROM correos WHERE correo_id=14")->fetch_assoc();
        $correoGlobal = $empresa['email_princ'];
        $whatsappGlobal = $empresa['whatsapp'];
        $linkWapp = '<a href="' . $whatsappGlobal . '"></a>';
        $cuerpoSuscripcion = $invitacionBD['asunto'];
        $cuerpoSuscripcion = str_replace('${@correo2}', $correo, $cuerpoSuscripcion);
        $cuerpoSuscripcion = str_replace('${@whatsapp}', $wapp, $cuerpoSuscripcion);

        $respMail =  SendMailApi::sendMensaje([
            ["mail"=>$usuarioCompr['email'],"nombre"=>""]
        ],"Confirmacion de Suscripcion",$cuerpoSuscripcion);

        return json_encode($respuesta);
    }

    public function concretarSuscripcionNewPg()
    {

        // $continuarPross=false;
        $sql = "update usuario_suscripcion set estado='3' where  id_usuario='{$_SESSION['usuario-inv']}' ";
        $this->suscripcion->exeSql($sql);

        $sql = "select * from suscripciones where suscripcion_id='{$_POST['suscrip']}'";
        $resultSuscrip = $this->suscripcion->exeSql($sql)->fetch_assoc();

        $this->usuarioSuscripcion->setIdSuscripcion($_POST['suscrip']);
        $this->usuarioSuscripcion->setIdUsuario($_SESSION['usuario-inv']);
        $this->usuarioSuscripcion->setPrecio($resultSuscrip['precio']);
        $this->usuarioSuscripcion->setEstado('2');

        $num_documento = strlen($_POST['numero_cli']) < 8 ? '-' : $_POST['numero_cli'];
        $nombre_cli = strlen(trim($_POST['nombre_cli'])) == 0 ? '-' : $_POST['nombre_cli'];
        $direccion_cli = strlen(trim($_POST['direccion_cli'])) == 0 ? '-' : $_POST['direccion_cli'];

        $this->usuarioSuscripcion->setTipoPago($_POST['tidoc']);
        $this->usuarioSuscripcion->setDocumento($num_documento);
        $this->usuarioSuscripcion->setNombreRs($nombre_cli);
        $this->usuarioSuscripcion->setDireccion($direccion_cli);
        $this->usuarioSuscripcion->setReferido('');

        $dataInfoUs=json_decode($_POST['tadaUseVal'],true);

        $respuesta = ["res" => false];
        $culqi_custom = [];
        $cards_culqi = [];
        $respuesta_culqi = [];
        if ($this->usuarioSuscripcion->registrar()) {
            $respuesta["res"] = true;
            $usuarioSusId = $this->usuarioSuscripcion->getUserSusId();

            if (isset($_POST['cupones'])) {
                $cupones = json_decode($_POST['cupones'], true);
                $fecha = date('Y-m-d');
                foreach ($cupones as $cupon) {
                    /*$this->conexion->query("UPDATE cupones set fecha_u='$fecha', estado='2' ,
                    referencia ='s-$usuarioSusId' WHERE cupon='$cupon' AND estado='1'");*/

                    try {
                        $sql="select * from cupones where cupon='$cupon' and estado='1'";
                        $rowq=$this->conexion->query($sql)->fetch_assoc();

                        $sql="insert into cupones_usado set id_cupon='{$rowq['cupon_id']}',
                              id_usuario'{$_SESSION['usuario-inv']}',fecha='$fecha',referencia='s-$usuarioSusId' ";
                        $this->conexion->query($sql);

                        if ($rowq['tipo_uso']==1) {
                            $sql = "update cupones set estado='2' where cupon_id='{$rowq['cupon_id']}' ";
                            $this->conexion->query($sql);
                        }
                    }catch (Exception $e){

                    }
                }
            }

            try {
                $culqi = new Culqi\Culqi(array('api_key' => SECRET_KEY));

                $sql = "select u.usuario_id,u.email,p.* from usuarios u 
                join personas p on p.persona_id = u.id_persona 
                where u.usuario_id='{$_SESSION["usuario-inv"]}'";
                $data_usr = $this->suscripcion->exeSql($sql)->fetch_assoc();

                $charge = $culqi->Charges->create(
                    array(
                        "amount" => str_replace(".","",$_POST['precio']),
                        "capture" => true,
                        "currency_code" => "PEN",
                        "description" => "Venta de Suscripcion",
                        "email" => $data_usr["email"],
                        "installments" =>  0,
                        "antifraud_details" => array(
                            "address" => (is_null($dataInfoUs['dreccion']) || strlen($dataInfoUs['dreccion']) == 0) ? 'nn' : $dataInfoUs['dreccion'],
                            "address_city" => $dataInfoUs['ciudad'],
                            "country_code" => "PE",
                            "first_name" => $dataInfoUs['nombres'],
                            "last_name" => $dataInfoUs['apellidos'],
                            "phone_number" => $dataInfoUs['celular'],
                        ),
                        "metadata" => array(
                            "id_compra" => $usuarioSusId,
                            "tipoCompra" => "plan"
                        ),
                        "source_id" => $_POST['token']
                    )
                );
                $dataAntifraude= json_encode(array(
                    "address" => (is_null($dataInfoUs['dreccion']) || strlen($dataInfoUs['dreccion']) == 0) ? 'nn' : $dataInfoUs['dreccion'],
                    "address_city" => $dataInfoUs['ciudad'],
                    "country_code" => "PE",
                    "first_name" => $dataInfoUs['nombres'],
                    "last_name" => $dataInfoUs['apellidos'],
                    "phone_number" => $dataInfoUs['celular'],
                ));

                $sql="update usuario_suscripcion  set data_anti=?,primera_res_culq=? where user_sus_id='$usuarioSusId'";

                $respuestaPago =   json_encode($charge);
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param("ss", $dataAntifraude,$respuestaPago);
                $stmt->execute();
                $respuesta["res"]= true;
                $respuesta["pred"]= $charge;

            } catch (Exception $e) {
                $objerr = json_decode($e->getMessage(), true);
                //var_dump($objerr);
                $respuesta["res"] = false;
                $respuesta["msg"] = $objerr['merchant_message'];

                $sql = "update usuario_suscripcion set estado='3',mensaje='{$respuesta["msg"]}' where user_sus_id='$usuarioSusId'";
                $this->suscripcion->exeSql($sql);
            }
            $this->usuarioCulqiSuscrip->setIdUsuario($_SESSION['usuario-inv']);
            $this->usuarioCulqiSuscrip->setCardsCulqi(json_encode($cards_culqi));
            $this->usuarioCulqiSuscrip->setCustomersCulqi(json_encode($culqi_custom));
            $this->usuarioCulqiSuscrip->setSubscriptionsCulqi(json_encode($respuesta_culqi));
            $this->usuarioCulqiSuscrip->registrar();
        }

        return json_encode($respuesta);
    }

    public function concretarSuscripcion()
    {

        // $continuarPross=false;
        $sql = "select * from usuario_suscripcion where  id_usuario='{$_SESSION['usuario-inv']}' and estado='1'";
        if ($row = $this->suscripcion->exeSql($sql)->fetch_assoc()) {
            $sql = "update usuario_suscripcion set estado='3' where user_sus_id='{$row['user_sus_id']}'";
            $this->suscripcion->exeSql($sql);
        }
        $sql = "select * from usuario_culqi_suscrip where id_usuario='{$_SESSION['usuario-inv']}'";
        if ($cul_info = $this->suscripcion->exeSql($sql)->fetch_assoc()) {
            $suscripcion_culqi = json_decode($cul_info['subscriptions_culqi'], true);
            $card_culqi = json_decode($cul_info['cards_culqi'], true);
            $custom_culqi = json_decode($cul_info['customers_culqi'], true);

            $culqi = new Culqi\Culqi(array('api_key' => SECRET_KEY));
            try {

                if (count($suscripcion_culqi) > 0) {
                    $culqi->Subscriptions->delete($suscripcion_culqi['id']);
                }
            } catch (Exception $e) {
            }
            try {
                if (count($card_culqi) > 0) {
                    $culqi->Cards->delete($card_culqi['id']);
                }
            } catch (Exception $e) {
            }
            try {
                if (count($custom_culqi) > 0) {
                    $culqi->Customers->delete($custom_culqi['id']);
                }
            } catch (Exception $e) {
            }
            $sql = "DELETE FROM usuario_culqi_suscrip WHERE user_culqi_id = '{$cul_info['user_culqi_id']}';";
            $this->suscripcion->exeSql($sql);
        }


        $sql = "select * from suscripciones where suscripcion_id='{$_POST['suscrip']}'";
        $resultSuscrip = $this->suscripcion->exeSql($sql)->fetch_assoc();
        $dataSusCulqi = json_decode($resultSuscrip['data_culqi'], true);


        $this->usuarioSuscripcion->setIdSuscripcion($_POST['suscrip']);
        $this->usuarioSuscripcion->setIdUsuario($_SESSION['usuario-inv']);
        $this->usuarioSuscripcion->setPrecio($resultSuscrip['precio']);
        $this->usuarioSuscripcion->setEstado('2');

        $num_documento = strlen($_POST['numero_cli']) < 8 ? '-' : $_POST['numero_cli'];
        $nombre_cli = strlen(trim($_POST['nombre_cli'])) == 0 ? '-' : $_POST['nombre_cli'];
        $direccion_cli = strlen(trim($_POST['direccion_cli'])) == 0 ? '-' : $_POST['direccion_cli'];

        $this->usuarioSuscripcion->setTipoPago($_POST['tidoc']);
        $this->usuarioSuscripcion->setDocumento($num_documento);
        $this->usuarioSuscripcion->setNombreRs($nombre_cli);
        $this->usuarioSuscripcion->setDireccion($direccion_cli);
        $this->usuarioSuscripcion->setReferido('');

        $respuesta = ["res" => false];
        $culqi_custom = [];
        $cards_culqi = [];
        $respuesta_culqi = [];
        if ($this->usuarioSuscripcion->registrar()) {
            $respuesta["res"] = true;
            $usuarioSusId = $this->usuarioSuscripcion->getUserSusId();

            try {
                $culqi = new Culqi\Culqi(array('api_key' => SECRET_KEY));

                $sql = "select u.usuario_id,u.email,p.* from usuarios u 
                join personas p on p.persona_id = u.id_persona 
                where u.usuario_id='{$_SESSION["usuario-inv"]}'";
                $data_usr = $this->suscripcion->exeSql($sql)->fetch_assoc();
                $culqi_custom = $culqi->Customers->create(
                    array(
                        "address" => $data_usr['direccion'],
                        "address_city" => $data_usr['ciudad'],
                        "country_code" => "PE",
                        "email" => $data_usr['email'],
                        "first_name" => $data_usr['nombres'],
                        "last_name" => $data_usr['apellidos'],
                        "phone_number" => $data_usr['celular']
                    )
                );
                $cards_culqi  = $culqi->Cards->create(
                    array(
                        "customer_id" => $culqi_custom->id,
                        "token_id" => $_POST['token']
                    )
                );
                $respuesta_culqi = $culqi->Subscriptions->create(
                    array(
                        "card_id" => "{$cards_culqi->id}",
                        "plan_id" => "{$dataSusCulqi['id']}",
                        "metadata" => array(
                            "id_compra" => $usuarioSusId,
                            "tipoCompra" => "plan"
                        )
                    )
                );
            } catch (Exception $e) {
                $objerr = json_decode($e->getMessage(), true);
                //var_dump($objerr);
                $respuesta["res"] = false;
                $respuesta["msg"] = $objerr['merchant_message'];

                $sql = "update usuario_suscripcion set estado='3',mensaje='{$respuesta["msg"]}' where user_sus_id='$usuarioSusId'";
                $this->suscripcion->exeSql($sql);
            }
            $this->usuarioCulqiSuscrip->setIdUsuario($_SESSION['usuario-inv']);
            $this->usuarioCulqiSuscrip->setCardsCulqi(json_encode($cards_culqi));
            $this->usuarioCulqiSuscrip->setCustomersCulqi(json_encode($culqi_custom));
            $this->usuarioCulqiSuscrip->setSubscriptionsCulqi(json_encode($respuesta_culqi));
            $this->usuarioCulqiSuscrip->registrar();
        }

        return json_encode($respuesta);
    }

    public function concretarPagoSuscripcion()
    {

        // $continuarPross=false;
        /*  var_dump($_POST);
        die(); */
        $sql = "select * from usuario_suscripcion where  id_usuario='{$_SESSION['usuario-inv']}' and estado='1'";
        if ($row = $this->suscripcion->exeSql($sql)->fetch_assoc()) {
            $sql = "update usuario_suscripcion set estado='3' where user_sus_id='{$row['user_sus_id']}'";
            $this->suscripcion->exeSql($sql);
        }
        $sql = "select * from usuario_culqi_suscrip where id_usuario='{$_SESSION['usuario-inv']}'";
        if ($cul_info = $this->suscripcion->exeSql($sql)->fetch_assoc()) {
            $suscripcion_culqi = json_decode($cul_info['subscriptions_culqi'], true);
            $card_culqi = json_decode($cul_info['cards_culqi'], true);
            $custom_culqi = json_decode($cul_info['customers_culqi'], true);

            $culqi = new Culqi\Culqi(array('api_key' => SECRET_KEY));
            try {

                if (count($suscripcion_culqi) > 0) {
                    $culqi->Subscriptions->delete($suscripcion_culqi['id']);
                }
            } catch (Exception $e) {
            }
            try {
                if (count($card_culqi) > 0) {
                    $culqi->Cards->delete($card_culqi['id']);
                }
            } catch (Exception $e) {
            }
            try {
                if (count($custom_culqi) > 0) {
                    $culqi->Customers->delete($custom_culqi['id']);
                }
            } catch (Exception $e) {
            }
            $sql = "DELETE FROM usuario_culqi_suscrip WHERE user_culqi_id = '{$cul_info['user_culqi_id']}';";
            $this->suscripcion->exeSql($sql);
        }

        $precioC = str_replace('.', '', $_POST['precio']);
        $sql = "select * from suscripciones where suscripcion_id='{$_POST['suscrip']}'";
        $resultSuscrip = $this->suscripcion->exeSql($sql)->fetch_assoc();
        $dataSusCulqi = json_decode($resultSuscrip['data_culqi'], true);


        $this->usuarioSuscripcion->setIdSuscripcion($_POST['suscrip']);
        $this->usuarioSuscripcion->setIdUsuario($_SESSION['usuario-inv']);
        $this->usuarioSuscripcion->setPrecio($resultSuscrip['precio']);
        $this->usuarioSuscripcion->setEstado('2');

        $num_documento = strlen($_POST['numero_cli']) < 8 ? '-' : $_POST['numero_cli'];
        $nombre_cli = strlen(trim($_POST['nombre_cli'])) == 0 ? '-' : $_POST['nombre_cli'];
        $direccion_cli = strlen(trim($_POST['direccion_cli'])) == 0 ? '-' : $_POST['direccion_cli'];

        $this->usuarioSuscripcion->setTipoPago($_POST['tidoc']);
        $this->usuarioSuscripcion->setDocumento($num_documento);
        $this->usuarioSuscripcion->setNombreRs($nombre_cli);
        $this->usuarioSuscripcion->setDireccion($direccion_cli);
        $this->usuarioSuscripcion->setReferido($_POST['referido']);

        $respuesta = ["res" => false];
        $culqi_custom = [];
        $cards_culqi = [];
        $respuesta_culqi = [];
        $charge = [];
        if ($this->usuarioSuscripcion->registrar()) {
            $usuarioSusId = $this->usuarioSuscripcion->getUserSusId();
            if (isset($_POST['cupones'])) {
                $cupones = json_decode($_POST['cupones'], true);
                $fecha = date('Y-m-d');
                foreach ($cupones as $cupon) {
                    /*$this->conexion->query("UPDATE cupones set fecha_u='$fecha', estado='2' ,
referencia ='s-$usuarioSusId' WHERE cupon='$cupon' AND estado='1'");*/

                    try {
                        $sql="select * from cupones where cupon='$cupon' and estado='1'";
                        $rowq=$this->conexion->query($sql)->fetch_assoc();

                        $sql="insert into cupones_usado set id_cupon='{$rowq['cupon_id']}',
                              id_usuario'{$_SESSION['usuario-inv']}',fecha='$fecha',referencia='s-$usuarioSusId' ";
                        $this->conexion->query($sql);

                        if ($rowq['tipo_uso']==1) {
                            $sql = "update cupones set estado='2' where cupon_id='{$rowq['cupon_id']}' ";
                            $this->conexion->query($sql);
                        }
                    }catch (Exception $e){

                    }
                }
            }



            $respuesta["res"] = true;

            /* var_dump($_POST['precio']);
            die(); */
            try {
                $culqi = new Culqi\Culqi(array('api_key' => SECRET_KEY));

                $sql = "select u.usuario_id,u.email,p.* from usuarios u 
                join personas p on p.persona_id = u.id_persona 
                where u.usuario_id='{$_SESSION["usuario-inv"]}'";
                $data_usr = $this->suscripcion->exeSql($sql)->fetch_assoc();


                $culqi->Charges->create(
                    array(
                        "amount" => $precioC,
                        "capture" => true,
                        "currency_code" => "PEN",
                        //usar la el nombre de la suscripcion de la consulta sql en la 299
                        "description" => $resultSuscrip['nombre'],
                        "email" => $data_usr['email'],
                        "installments" => 0,
                        "antifraud_details" => array(
                            "address" => (is_null($data_usr['direccion']) || strlen($data_usr['direccion']) == 0) ? 'nn' : $data_usr['direccion'],
                            "address_city" => $data_usr['ciudad'],
                            "country_code" => "PE",
                            "first_name" => $data_usr['nombres'],
                            "last_name" => $data_usr['apellidos'],
                            "phone_number" => $data_usr['celular'],
                        ),
                        "metadata" => array(
                            "id_compra" => $usuarioSusId,
                            "tipoCompra" => "plan"
                        ),
                        "source_id" => "{$_POST['token']}",
                    )
                );


                /* $culqi_custom = $culqi->Customers->create(
                    array(
                        "address" => $data_usr['direccion'],
                        "address_city" => $data_usr['ciudad'],
                        "country_code" => "PE",
                        "email" => $data_usr['email'],
                        "first_name" => $data_usr['nombres'],
                        "last_name" => $data_usr['apellidos'],
                        "phone_number" => $data_usr['celular']
                    )
                );
                $cards_culqi  = $culqi->Cards->create(
                    array(
                        "customer_id" => $culqi_custom->id,
                        "token_id" => $charge->source_id
                    )
                ); */
                /*  $respuesta_culqi = $culqi->Subscriptions->create(
                    array(
                        "card_id" => "{$cards_culqi->id}",
                        "plan_id" => "{$dataSusCulqi['id']}",
                        "metadata"=>array(
                            "id_compra"=>$usuarioSusId,
                            "tipoCompra"=>"plan"
                        )
                    )
                ); */
            } catch (Exception $e) {
                $objerr = json_decode($e->getMessage(), true);
                //var_dump($objerr);
                $respuesta["res"] = false;
                $respuesta["msg"] = $objerr['merchant_message'];

                $sql = "update usuario_suscripcion set estado='3',mensaje='{$respuesta["msg"]}' where user_sus_id='$usuarioSusId'";
                $this->suscripcion->exeSql($sql);
            }
            /*            $this->usuarioCulqiSuscrip->setIdUsuario($_SESSION['usuario-inv']);
            $this->usuarioCulqiSuscrip->setCardsCulqi(json_encode($cards_culqi));
            $this->usuarioCulqiSuscrip->setCustomersCulqi(json_encode($culqi_custom));
            $this->usuarioCulqiSuscrip->setSubscriptionsCulqi(json_encode($charge));
            $this->usuarioCulqiSuscrip->registrar(); */
        }

        return json_encode($respuesta);
    }

    public function informacion()
    {
        $this->suscripcion->setSuscripcionId($_POST['dato']);
        return json_encode($this->suscripcion->informacion());
    }
    public function eliminar()
    {
        $this->suscripcion->setSuscripcionId($_POST['dato']);
        return json_encode(["res" => $this->suscripcion->eliminar()]);
    }

    public function actualizar()
    {
        $_POST["contenido"] = json_decode($_POST["contenido"], true);
        $this->suscripcion->setSuscripcionId($_POST['susD']);
        $this->suscripcion->setPrecio($_POST['precio']);
        $this->suscripcion->setNombre($_POST['nombre']);
        $this->suscripcion->setPeriodo($_POST['periodo']);
        $this->suscripcion->setSubNombre($_POST['subNombre']);

        $result = $this->suscripcion->actualizar();
        if ($result) {
            $this->suscripcionesDetalle->setIdSuscripcion($this->suscripcion->getSuscripcionId());
            $this->suscripcionesDetalle->eleminarAll();
            foreach ($_POST['contenido'] as $deta) {
                $this->suscripcionesDetalle->setDetalle($deta['nombre']);
                $this->suscripcionesDetalle->insert();
            }
        }

        return json_encode(["res" => $result]);
    }

    public function agregar()
    {
        $_POST["contenido"] = json_decode($_POST["contenido"], true);
        $this->suscripcion->setPrecio($_POST['precio']);
        $this->suscripcion->setNombre($_POST['nombre']);
        $this->suscripcion->setPeriodo($_POST['periodo']);
        $this->suscripcion->setSubNombre($_POST['subNombre']);

        $result = $this->suscripcion->register();
        if ($result) {
            $this->suscripcionesDetalle->setIdSuscripcion($this->suscripcion->getSuscripcionId());
            foreach ($_POST['contenido'] as $deta) {
                $this->suscripcionesDetalle->setDetalle($deta['nombre']);
                $this->suscripcionesDetalle->insert();
            }
        }

        return json_encode(["res" => $result]);
    }
}
