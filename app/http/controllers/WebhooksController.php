<?php
require_once "app/clases/SendURL.php";
require_once "app/clases/EnvioEmail.php";
require_once "app/clases/SendMailApi.php";

class WebhooksController extends Controller
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->getConexion();
    }
    public function tesSusCargos()
    {
        $datos = file_get_contents('php://input');
        $obj = json_decode($datos, true);

        $conexion = $this->conexion;

        $infor = json_decode($obj["data"], true);

        $montoCobrado = $infor['originalAmount'];

        $customerCod = $infor['source']["user"];
        //echo json_encode($customerCod);
        $sql = "select * from usuario_culqi_suscrip";
        $result  = $conexion->query($sql);
        $idUserCulqi = '';
        foreach ($result as $row) {
            $tempObjs = json_decode($row["customers_culqi"], true);
            if ($tempObjs['id'] == $customerCod) {
                $idUserCulqi = $row['id_usuario'];
                break;
            }
        }

        if (strlen($idUserCulqi) > 0) {
            $sql = "SELECT us.*,s.precio,s.periodo,s.nombre FROM usuario_suscripcion us
        join suscripciones s on s.suscripcion_id = us.id_suscripcion
        WHERE us.id_usuario='$idUserCulqi' AND us.estado > 0";
            $dataSuscript = $conexion->query($sql)->fetch_assoc();


            if ($dataSuscript['precio'] . '00' == $montoCobrado) {

                $empresa = $conexion->query("select * from empresa where empresa_id=1")->fetch_assoc();
                $usuarioCompr =  $conexion->query("select u.*,p.nombres from usuarios u
              join personas p on p.persona_id = u.id_persona  where u.usuario_id='$idUserCulqi' ")->fetch_assoc();

                if ($dataSuscript['estado'] == '2') {

                    $fechaConf = date("Y-m-d");
                    $sql = "update usuario_suscripcion set estado ='1', fecha_confirmacion='$fechaConf' where user_sus_id='{$dataSuscript['user_sus_id']}'";
                    $conexion->query($sql);
                    $wapp = '<a href="https://api.whatsapp.com/send?phone=51967637859&amp;text=Hola%20In-valor." target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://api.whatsapp.com/send?phone%3D51967637859%26text%3DHola%2520In-valor.&amp;source=gmail&amp;ust=1651959918613000&amp;usg=AOvVaw3VEqUlY8g_UtYTr3fbbgxZ" style="color: rgb(17, 85, 204);">                       
                    Whatsapp</a>';
                    $club = '<a href="https://invalor.pe/dashboard/preseleccion" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://invalor.pe/dashboard/preseleccion&amp;source=gmail&amp;ust=1651959918613000&amp;usg=AOvVaw0Sxpgslv46LsF2qOzJClgU" style="color: rgb(17, 85, 204);">Ir a Club InValor</a>';
                    $correo = '<a href="mailto:informes@invalor.pe" target="_blank" style="color: rgb(17, 85, 204);">informes@invalor.pe</a>';

                    $invitacionBD = $this->conexion->query("SELECT * FROM correos WHERE correo_id=3")->fetch_assoc();
                    $correoGlobal = $empresa['email_princ'];
                    $whatsappGlobal = $empresa['whatsapp'];
                    $linkWapp = '<a href="' . $whatsappGlobal . '"></a>';
                    $cuerpoSuscripcion = $invitacionBD['asunto'];
                    $cuerpoSuscripcion = str_replace('${@correo2}', $correo, $cuerpoSuscripcion);
                    $cuerpoSuscripcion = str_replace('${@whatsapp}', $wapp, $cuerpoSuscripcion);

                    $respMail =  SendMailApi::sendMensaje([
                        ["mail"=>$usuarioCompr['email'],"nombre"=>""]
                    ],"Confirmacion de Suscripcion",$cuerpoSuscripcion);

                } else {
                    $sumaPre = '+ 1 days';
                    if ($dataSuscript['periodo'] == 's') {
                        $sumaPre = '+ 1 year';
                    } elseif ($dataSuscript['periodo'] == 'm') {
                        $sumaPre = '+ 1 month';
                    }
                    $fechaASumar = '';

                    if (is_null($dataSuscript['fecha_caducidad'])) {
                        if ($dataSuscript['periodo'] == 's') {
                            $sumaPre = '+ 2 year';
                        } elseif ($dataSuscript['periodo'] == 'm') {
                            $sumaPre = '+ 2 month';
                        }
                        $fechaASumar = $dataSuscript['fecha_compra'];
                    } else {
                        $fechaASumar = $dataSuscript['fecha_caducidad'];
                    }
                    $nuevaFecha = date("Y-m-d", strtotime($fechaASumar . $sumaPre));

                    $sql = "update usuario_suscripcion set   fecha_caducidad='$nuevaFecha' where user_sus_id='{$dataSuscript['user_sus_id']}'";
                    $conexion->query($sql);
                }

                $sql = "SELECT * FROM documentos_empresas WHERE id_tido='{$dataSuscript['tipo_pago']}' AND id_empresa='1'";
                $doc_sunat = $conexion->query($sql)->fetch_assoc();
                $nuevo_numero = $doc_sunat['numero'] + 1;

                $sql = "insert into usuario_suscrip_pagos set id_usuario='{$dataSuscript['id_usuario']}',id_user_suscrip='{$dataSuscript['user_sus_id']}',
             id_suscripcion='{$dataSuscript['id_suscripcion']}',tipo_doc='{$dataSuscript['tipo_pago']}', nombre_rs='{$dataSuscript['nombre_rs']}',direccion='{$dataSuscript['direccion']}',
             serie='{$doc_sunat['serie']}',numero='$nuevo_numero',precio='{$dataSuscript['precio']}',documento='{$dataSuscript['documento']}'";
                $conexion->query($sql);
                $id_pagoSuscripcionUser = $conexion->insert_id;
                $sql = "update documentos_empresas set numero='$nuevo_numero' where doc_empr_id='{$doc_sunat['doc_empr_id']}' ";
                $conexion->query($sql);

                $dataSend = [];
                $dataSend["certGlobal"] = false;
                $dataSend["endpoints"] = END_POINTD_SUNAT;
                $dataSend['cliente'] = json_encode([
                    'doc_num' => $dataSuscript['documento'],
                    'nom_RS' => $dataSuscript['nombre_rs'],
                    'direccion' => $dataSuscript['direccion'],
                ]);
                $dataSend['productos'] = [
                    [
                        "precio" => $dataSuscript['precio'],
                        "cantidad" => 1,
                        "cod_pro" => $dataSuscript['id_suscripcion'],
                        "cod_sunat" => "",
                        "descripcion" => "{$dataSuscript['nombre']}"
                    ]
                ];
                $dataSend['total'] = $dataSuscript['precio'];
                $dataSend['serie'] = $doc_sunat['serie'];
                $dataSend['numero'] = $nuevo_numero;
                $dataSend['fecha'] = date("Y-m-d");
                $dataSend['moneda'] = "PEN";
                $dataSend['empresa'] = json_encode([
                    'ruc' => $empresa['ruc'],
                    'razon_social' => $empresa['razon_social'],
                    'direccion' => $empresa['direccion'],
                    'ubigeo' => $empresa['ubigeo'],
                    'distrito' => $empresa['distrito'],
                    'provincia' => $empresa['provincia'],
                    'departamento' => $empresa['departamento'],
                    'clave_sol' => $empresa['clave_sol'],
                    'usuario_sol' => $empresa['user_sol']
                ]);
                $dataSend['productos'] = json_encode($dataSend['productos']);
                $tipoDocumento = $dataSuscript['tipo_pago'] == 1 ? 'BOLETA' : 'FACTURA';
                $respCURL = SendURL::SendComprobante($dataSend, $tipoDocumento);
                echo  $respCURL;
                $respCURL = json_decode($respCURL, true);

                $dataResp = $respCURL["data"];

                $rutaFileXML = "file/xml/";
                if (!file_exists($rutaFileXML)) {
                    mkdir($rutaFileXML, 0777, true);
                }

                $myfile = fopen($rutaFileXML . '/' . $dataResp['nombre_archivo'] . ".xml", "w");
                fwrite($myfile, $dataResp['consten_XML']);
                fclose($myfile);

                $sql = "insert into ventas_sunat set id_asig='$id_pagoSuscripcionUser', tipo_asig='2',
                             hash_v='{$dataResp['hash']}',nombre_file='{$dataResp['nombre_archivo']}',qr_data='{$dataResp['qr']}'";
                $conexion->query($sql);

                ob_start();
                $resul = (new EnvioEmail())->de($empresa['email_princ'], "InValor")
                    ->addEmail($usuarioCompr['email'], " ")
                    ->setasunto("Pago por su Suscripcion")
                    ->cuerpo("<h1>Pago Por su suscripcion</h1><br>
                                    <h3><b>Monto: </b>S/ {$dataSuscript['precio']}</h3><br>
                                    
                                    <br><br>
                                    <h2><b>Su comprobante de pago</b></h2>
                            ")
                    ->addArchivo($rutaFileXML . '/' . $dataResp['nombre_archivo'] . ".xml", $dataResp['nombre_archivo'] . ".xml")
                    ->enviar();


                ob_end_clean();
            }


            //echo $idUserCulqi;
        }
    }
    public function cargoFallido()
    {
        $datos = file_get_contents('php://input');
        $obj = json_decode($datos, true);
        $infor = json_decode($obj["data"], true);

        $conexion = $this->conexion;

        $mensajeFallo = $infor['merchantMessage'];

        $culqi = new Culqi\Culqi(array('api_key' => SECRET_KEY));

        $cargoResul = $culqi->Charges->get($infor['chargeId']);
        $dataArr = json_decode(json_encode($cargoResul), true);

        $montoCargo = $dataArr['amount'];
        if (count($dataArr['metadata']) == 0) {
            if (isset($dataArr["source"]['customer_id'])) {
                $customerCod = $dataArr["source"]['customer_id'];
                //echo json_encode($customerCod);
                $sql = "select * from usuario_culqi_suscrip";
                $result  = $conexion->query($sql);
                $idUserCulqi = '';
                foreach ($result as $row) {
                    $tempObjs = json_decode($row["customers_culqi"], true);
                    if ($tempObjs['id'] == $customerCod) {
                        $idUserCulqi = $row['id_usuario'];
                        break;
                    }
                }
                if (strlen($idUserCulqi) > 0) {
                    $empresa = $conexion->query("select * from empresa where empresa_id=1")->fetch_assoc();

                    $sql = "update usuario_suscripcion set estado='3', mensaje='$mensajeFallo' where  id_usuario='$idUserCulqi' AND estado > 0";
                    $conexion->query($sql);
                    $usuarioCompr =  $conexion->query("select u.*,p.nombres from usuarios u
              join personas p on p.persona_id = u.id_persona  where u.usuario_id='$idUserCulqi' ")->fetch_assoc();


                    $respMail =  SendMailApi::sendMensaje([
                        ["mail"=>$usuarioCompr['email'],"nombre"=>""]
                    ],"Pago fallido por su Suscripcion","<h1>Pago fallido por su suscripcion</h1><br> 
                                    <br><br>
                                    <h2><b>Mensaje: </b></h2><br><br>$mensajeFallo
                            ");
                }
            }
        }
    }
    public function pagoExitosoExitosa()
    {
        $datos = file_get_contents('php://input');
        $obj = json_decode($datos, true);
        $infor = json_decode($obj["data"], true);

        echo json_encode($infor['metadata']);
        /*if ($infor['metadata']['tipoCompra'] == "plan") {

            $id_pagoSuscripcionUser = '';

            $sql = "select * from usuario_suscripcion where user_sus_id='{$infor['metadata']['id_compra']}'";
            $compra = $this->conexion->query($sql)->fetch_assoc();
            $compra['fecha_format'] = date("Y-m-d");
            $usuarioCompr =  $this->conexion->query("select u.*,p.nombres from usuarios u
              join personas p on p.persona_id = u.id_persona  where u.usuario_id='{$compra['id_usuario']}' ")->fetch_assoc();


            $sql = "SELECT * FROM documentos_empresas WHERE id_tido='{$compra['tipo_pago']}' AND id_empresa='1'";
            $doc_sunat = $this->conexion->query($sql)->fetch_assoc();
            $nuevo_numero = $doc_sunat['numero'] + 1;



            $sql = "insert into usuario_suscrip_pagos set id_usuario='{$compra['id_usuario']}',id_user_suscrip='{$compra['user_sus_id']}',
             id_suscripcion='{$compra['id_suscripcion']}',tipo_doc='{$compra['tipo_pago']}', nombre_rs='{$compra['nombre_rs']}',direccion='{$compra['direccion']}',
             serie='{$doc_sunat['serie']}',numero='$nuevo_numero',precio='{$compra['precio']}',documento='{$compra['documento']}'";
            $this->conexion->query($sql);
            $id_pagoSuscripcionUser = $this->conexion->insert_id;
            if ($compra['estado'] == 2) {


                $sql = "update usuario_suscripcion set estado='1',fecha_confirmacion=NOW()  where user_sus_id='{$infor['metadata']['id_compra']}' ";
                $this->conexion->query($sql);
            }
            $sql = "update documentos_empresas set numero='$nuevo_numero' where doc_empr_id='{$doc_sunat['doc_empr_id']}' ";
            $this->conexion->query($sql);

            $suscripcion = $this->conexion->query("select * from suscripciones where suscripcion_id='{$compra['id_suscripcion']}'")->fetch_assoc();
            $empresa = $this->conexion->query("select * from empresa where empresa_id=1")->fetch_assoc();

            $dataSend = [];
            $dataSend["certGlobal"] = false;
            $dataSend["endpoints"] = END_POINTD_SUNAT;
            $dataSend['cliente'] = json_encode([
                'doc_num' => $compra['documento'],
                'nom_RS' => $compra['nombre_rs'],
                'direccion' => $compra['direccion'],
            ]);
            $dataSend['productos'] = [
                [
                    "precio" => $compra['precio'],
                    "cantidad" => 1,
                    "cod_pro" => $compra['id_suscripcion'],
                    "cod_sunat" => "",
                    "descripcion" => "{$suscripcion['nombre']}"
                ]
            ];
            $dataSend['total'] = $compra['precio'];
            $dataSend['serie'] = $doc_sunat['serie'];
            $dataSend['numero'] = $nuevo_numero;
            $dataSend['fecha'] = $compra['fecha_format'];
            $dataSend['moneda'] = "PEN";
            $dataSend['empresa'] = json_encode([
                'ruc' => $empresa['ruc'],
                'razon_social' => $empresa['razon_social'],
                'direccion' => $empresa['direccion'],
                'ubigeo' => $empresa['ubigeo'],
                'distrito' => $empresa['distrito'],
                'provincia' => $empresa['provincia'],
                'departamento' => $empresa['departamento'],
                'clave_sol' => $empresa['clave_sol'],
                'usuario_sol' => $empresa['user_sol']
            ]);
            $dataSend['productos'] = json_encode($dataSend['productos']);
            $resultado["data"] = "curl";
            $tipoDocumento = $compra['tipo_pago'] == 1 ? 'BOLETA' : 'FACTURA';
            $respCURL = SendURL::SendComprobante($dataSend, $tipoDocumento);

            $respCURL = json_decode($respCURL, true);
            $dataResp = $respCURL["data"];

            $rutaFileXML = "file/xml/";
            if (!file_exists($rutaFileXML)) {
                mkdir($rutaFileXML, 0777, true);
            }

            $myfile = fopen($rutaFileXML . '/' . $dataResp['nombre_archivo'] . ".xml", "w");
            fwrite($myfile, $dataResp['consten_XML']);
            fclose($myfile);

            $sql = "insert into ventas_sunat set id_asig='$id_pagoSuscripcionUser', tipo_asig='2',
                             hash_v='{$dataResp['hash']}',nombre_file='{$dataResp['nombre_archivo']}',qr_data='{$dataResp['qr']}'";
            $this->conexion->query($sql);

            ob_start();
            $resul = (new EnvioEmail())->de($empresa['email_princ'], "InValor")
                ->addEmail($usuarioCompr['email'], " ")
                ->setasunto("Confirmacion de Suscripcion")
                ->cuerpo((new View())->render(
                    "template-mails/confirmacion-suscripcion",
                    ["nombres" => $suscripcion['nombre']]
                ))
                ->enviar();
            ob_end_clean();
        }*/
    }
    public function compraExitosa()
    {
        $datos = file_get_contents('php://input');
        $obj = json_decode($datos, true);
        $infor = json_decode($obj["data"], true);
        //echo $obj["data"];
        //echo json_encode($infor['metadata']);
      // die();

        $respMail =  SendMailApi::sendMensaje([
            ["mail"=>"1994.brunoalva@gmail.com","nombre"=>""]
        ],"Aviso de pago",$obj["data"]);

        if (count($infor['metadata']) > 0) {
            if ($infor['metadata']['tipoCompra'] == "curso") {
                $sql = "select *,date_format(fecha_compra, '%Y-%m-%d') as fecha_format from compra_curso where compra_id='{$infor['metadata']['id_compra']}'";
                $compra = $this->conexion->query($sql)->fetch_assoc();

                $usuarioCompr =  $this->conexion->query("select u.*,p.nombres from usuarios u
              join personas p on p.persona_id = u.id_persona  where u.usuario_id='{$compra['id_usuario']}' ")->fetch_assoc();

                $sql = "SELECT * FROM documentos_empresas WHERE id_tido='{$compra['tipo_compra']}' AND id_empresa='1'";
                $doc_sunat = $this->conexion->query($sql)->fetch_assoc();
                $nuevo_numero = $doc_sunat['numero'] + 1;

                $sql = "update compra_curso set estado='1', serie='{$doc_sunat['serie']}', numero='$nuevo_numero' where compra_id='{$infor['metadata']['id_compra']}'";
                $this->conexion->query($sql);

                $sql = "update documentos_empresas set numero='$nuevo_numero' where doc_empr_id='{$doc_sunat['doc_empr_id']}' ";
                $this->conexion->query($sql);


                $cliente = $this->conexion->query("select p.* from usuarios u join personas p on p.persona_id = u.id_persona where u.usuario_id={$compra['id_usuario']}")->fetch_assoc();
                $empresa = $this->conexion->query("select * from empresa where empresa_id=1")->fetch_assoc();
                $producto = $this->conexion->query("select * from cursos where curso_id='{$compra['id_curso']}'")->fetch_assoc();

                $dataSend = [];
                $dataSend["certGlobal"] = false;
                $dataSend["endpoints"] = END_POINTD_SUNAT;
                $dataSend['cliente'] = json_encode([
                    'doc_num' => $compra['documento'],
                    'nom_RS' => $compra['nombre_rs'],
                    'direccion' => $compra['direccion'],
                ]);
                $dataSend['productos'] = [
                    [
                        "precio" => $compra['precio'],
                        "cantidad" => 1,
                        "cod_pro" => $compra['id_curso'],
                        "cod_sunat" => "",
                        "descripcion" => "{$producto['nombre']}"
                    ]
                ];
                $dataSend['total'] = $compra['precio'];
                $dataSend['serie'] = $doc_sunat['serie'];
                $dataSend['numero'] = $nuevo_numero;
                $dataSend['fecha'] = $compra['fecha_format'];
                $dataSend['moneda'] = "PEN";
                $dataSend['empresa'] = json_encode([
                    'ruc' => $empresa['ruc'],
                    'razon_social' => $empresa['razon_social'],
                    'direccion' => $empresa['direccion'],
                    'ubigeo' => $empresa['ubigeo'],
                    'distrito' => $empresa['distrito'],
                    'provincia' => $empresa['provincia'],
                    'departamento' => $empresa['departamento'],
                    'clave_sol' => $empresa['clave_sol'],
                    'usuario_sol' => $empresa['user_sol']
                ]);
                $dataSend['productos'] = json_encode($dataSend['productos']);
                $resultado["data"] = "curl";
                $tipoDocumento = $compra['tipo_compra'] == 1 ? 'BOLETA' : 'FACTURA';
                $respCURL = SendURL::SendComprobante($dataSend, $tipoDocumento);

                $respCURL = json_decode($respCURL, true);
                $dataResp = $respCURL["data"];

                $rutaFileXML = "file/xml/";
                if (!file_exists($rutaFileXML)) {
                    mkdir($rutaFileXML, 0777, true);
                }

                $myfile = fopen($rutaFileXML . '/' . $dataResp['nombre_archivo'] . ".xml", "w");
                fwrite($myfile, $dataResp['consten_XML']);
                fclose($myfile);

                $sql = "insert into ventas_sunat set id_asig='{$infor['metadata']['id_compra']}', tipo_asig='1',
                             hash_v='{$dataResp['hash']}',nombre_file='{$dataResp['nombre_archivo']}',qr_data='{$dataResp['qr']}'";
                $this->conexion->query($sql);
                $usuarioCompra =  $usuarioCompr['nombres'];
                $precioCurso = $compra['precio'];
                $notificarCurso = $this->conexion->query("SELECT * FROM correos WHERE correo_id=9")->fetch_assoc();
                $cuerpoNotificarCurso = $notificarCurso['asunto'];
                $cuerpoNotificarCurso = str_replace('${@nombreCurso}', $producto['nombre'], $cuerpoNotificarCurso);
                $cuerpoNotificarCurso = str_replace('${@usuarioCompra}', $usuarioCompra, $cuerpoNotificarCurso);
                $cuerpoNotificarCurso = str_replace('${@precioCurso}', $precioCurso, $cuerpoNotificarCurso);


                $plataforma = '<a href="' . URL::to("/dashboard") . '" target="_blank" style="text-decoration: none;cursor: pointer;" class="btn btn-green">Ingresar a nuestra plataforma</a>';
                $invitacionBD = $this->conexion->query("SELECT * FROM correos WHERE correo_id=2")->fetch_assoc();
                $cuerpoConfirmacionCompra = $invitacionBD['asunto'];
                $cuerpoConfirmacionCompra = str_replace('${@usuarioCompra}', $usuarioCompra, $cuerpoConfirmacionCompra);
                $cuerpoConfirmacionCompra = str_replace('${@plataforma}', $plataforma, $cuerpoConfirmacionCompra);


                ob_start();
                /*$resul = (new EnvioEmail())->de($empresa['email_princ'], "InValor")
                    ->addEmail($usuarioCompr['email'], " ")
                    ->addArchivo($rutaFileXML . '/' . $dataResp['nombre_archivo'] . ".xml", $dataResp['nombre_archivo'] . ".xml")
                    ->setasunto("Confirmacion de compra")
                    ->cuerpo($cuerpoConfirmacionCompra)
                    ->enviar();*/

                $respMail =  SendMailApi::sendMensaje([
                    ["mail"=>$usuarioCompr['email'],"nombre"=>""]
                ],"Confirmacion de compra",$cuerpoConfirmacionCompra);

                $respMail =  SendMailApi::sendMensaje([
                    ["mail"=>'pagos@invalor.pe' ,"nombre"=>""]
                ],"Compra Curso",$cuerpoNotificarCurso);


                /*$resul2 = (new EnvioEmail())->de($empresa['email_princ'], "InValor")
                    ->addEmail('pagos@invalor.pe', " ")
                    ->setasunto("Compra Curso")
                    ->cuerpo($cuerpoNotificarCurso)
                    ->enviar();*/
                ob_end_clean();
            } else if ($infor['metadata']['tipoCompra'] == "plan") {

                $idUsuarioMetadata = $infor['metadata']['id_compra'];
                $conexion = $this->conexion;

                $sql = "SELECT us.*,s.precio,s.periodo,s.nombre FROM usuario_suscripcion us
                join suscripciones s on s.suscripcion_id = us.id_suscripcion
                WHERE us.user_sus_id='$idUsuarioMetadata' AND us.estado > 0";
                $dataSuscript = $conexion->query($sql)->fetch_assoc();
                $empresa = $conexion->query("select * from empresa where empresa_id=1")->fetch_assoc();
                $usuarioCompr =  $conexion->query("select u.*,p.nombres from usuarios u
                join personas p on p.persona_id = u.id_persona  where u.usuario_id='{$dataSuscript['id_usuario']}' ")->fetch_assoc();


                if ($dataSuscript['estado'] == '2') {
                    if (!is_null($dataSuscript['cod_referido'])&& strlen($dataSuscript['cod_referido'])>0){
                        $farg=explode("_",$dataSuscript['cod_referido']);
                        if (count($farg)==2){
                            $tokenCupo = Tools::getToken(10);
                            $rfechaC = date("Y-m-d");
                            $sql="insert into cupones set id_creado='{$dataSuscript['id_usuario']}',cupon='$tokenCupo',
                            monto='50',tipo='m',fecha_c='$rfechaC',estado='1',id_usuario_codigo='$farg[1]'";
                            $conexion->query($sql);
                        }
                    }
                    $fechaConf = date("Y-m-d");
                    $sql = "update usuario_suscripcion set estado ='1', fecha_confirmacion='$fechaConf' where user_sus_id='{$dataSuscript['user_sus_id']}'";
                    $conexion->query($sql);


                    $wapp = '<a href="https://api.whatsapp.com/send?phone=51967637859&amp;text=Hola%20In-valor." target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://api.whatsapp.com/send?phone%3D51967637859%26text%3DHola%2520In-valor.&amp;source=gmail&amp;ust=1651959918613000&amp;usg=AOvVaw3VEqUlY8g_UtYTr3fbbgxZ" style="color: rgb(17, 85, 204);">                       
                    Whatsapp</a>';
                    $club = '<a href="https://invalor.pe/dashboard/preseleccion" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://invalor.pe/dashboard/preseleccion&amp;source=gmail&amp;ust=1651959918613000&amp;usg=AOvVaw0Sxpgslv46LsF2qOzJClgU" style="color: rgb(17, 85, 204);">Ir a Club InValor</a>';
                    $correo = '<a href="mailto:informes@invalor.pe" target="_blank" style="color: rgb(17, 85, 204);">informes@invalor.pe</a>';

                    $correo_num_sel =1;

                    if ($dataSuscript['id_suscripcion']==1){
                        $correo_num_sel =14;
                    }elseif ($dataSuscript['id_suscripcion']==2){
                        $correo_num_sel =15;
                    }elseif ($dataSuscript['id_suscripcion']==3){
                    $correo_num_sel =16;
                    }elseif ($dataSuscript['id_suscripcion']==4){$correo_num_sel =17;}

                    $invitacionBD = $this->conexion->query("SELECT * FROM correos WHERE correo_id=".$correo_num_sel)->fetch_assoc();
                    $correoGlobal = $empresa['email_princ'];
                    $whatsappGlobal = $empresa['whatsapp'];
                    $linkWapp = '<a href="' . $whatsappGlobal . '"></a>';
                    $cuerpoSuscripcion = $invitacionBD['asunto'];
                    $cuerpoSuscripcion = str_replace('${@correo2}', $correo, $cuerpoSuscripcion);
                    $cuerpoSuscripcion = str_replace('${@whatsapp}', $wapp, $cuerpoSuscripcion);


                    /*ob_start();
                    $resul = (new EnvioEmail())->de($empresa['email_princ'], "InValor")
                        ->addEmail($usuarioCompr['email'], " ")
                        ->setasunto("Confirmacion de Suscripcion")
                        ->cuerpo($cuerpoSuscripcion)
                        ->enviar();
                    ob_end_clean();*/
                    $respMail =  SendMailApi::sendMensaje([
                        ["mail"=>$usuarioCompr['email'],"nombre"=>""]
                    ],"Confirmacion de Suscripcion",$cuerpoSuscripcion);
                } else {
                    $sumaPre = '+ 1 days';
                    if ($dataSuscript['periodo'] == 's') {
                        $sumaPre = '+ 1 year';
                    } elseif ($dataSuscript['periodo'] == 'm') {
                        $sumaPre = '+ 1 month';
                    }
                    $fechaASumar = '';

                    if (is_null($dataSuscript['fecha_caducidad'])) {
                        if ($dataSuscript['periodo'] == 's') {
                            $sumaPre = '+ 2 year';
                        } elseif ($dataSuscript['periodo'] == 'm') {
                            $sumaPre = '+ 2 month';
                        }
                        $fechaASumar = $dataSuscript['fecha_compra'];
                    } else {
                        $fechaASumar = $dataSuscript['fecha_caducidad'];
                    }
                    $nuevaFecha = date("Y-m-d", strtotime($fechaASumar . $sumaPre));

                    $sql = "update usuario_suscripcion set   fecha_caducidad='$nuevaFecha' where user_sus_id='{$dataSuscript['user_sus_id']}'";
                    $conexion->query($sql);
                }

                $sql = "SELECT * FROM documentos_empresas WHERE id_tido='{$dataSuscript['tipo_pago']}' AND id_empresa='1'";
                $doc_sunat = $conexion->query($sql)->fetch_assoc();
                $nuevo_numero = $doc_sunat['numero'] + 1;
                $precioSuscripcion = $infor['originalAmount'] / 100;
                $sql = "insert into usuario_suscrip_pagos set id_usuario='{$dataSuscript['id_usuario']}',id_user_suscrip='{$dataSuscript['user_sus_id']}',
             id_suscripcion='{$dataSuscript['id_suscripcion']}',tipo_doc='{$dataSuscript['tipo_pago']}', nombre_rs='{$dataSuscript['nombre_rs']}',direccion='{$dataSuscript['direccion']}',
             serie='{$doc_sunat['serie']}',numero='$nuevo_numero',precio='$precioSuscripcion',documento='{$dataSuscript['documento']}'";
                $conexion->query($sql);
                $id_pagoSuscripcionUser = $conexion->insert_id;
                $sql = "update documentos_empresas set numero='$nuevo_numero' where doc_empr_id='{$doc_sunat['doc_empr_id']}' ";
                $conexion->query($sql);


                /* $dataSend = []; */
                $dataSend["certGlobal"] = false;
                $dataSend["endpoints"] = END_POINTD_SUNAT;
                $dataSend['cliente'] = json_encode([
                    'doc_num' => $dataSuscript['documento'],
                    'nom_RS' => $dataSuscript['nombre_rs'],
                    'direccion' => $dataSuscript['direccion'],
                ]);
                $dataSend['productos'] = [
                    [
                        "precio" => $precioSuscripcion,
                        "cantidad" => 1,
                        "cod_pro" => $dataSuscript['id_suscripcion'],
                        "cod_sunat" => "",
                        "descripcion" => "{$dataSuscript['nombre']}"
                    ]
                ];
                $dataSend['total'] = $precioSuscripcion;
                $dataSend['serie'] = $doc_sunat['serie'];
                $dataSend['numero'] = $nuevo_numero;
                $dataSend['fecha'] = date("Y-m-d");
                $dataSend['moneda'] = "PEN";
                $dataSend['empresa'] = json_encode([
                    'ruc' => $empresa['ruc'],
                    'razon_social' => $empresa['razon_social'],
                    'direccion' => $empresa['direccion'],
                    'ubigeo' => $empresa['ubigeo'],
                    'distrito' => $empresa['distrito'],
                    'provincia' => $empresa['provincia'],
                    'departamento' => $empresa['departamento'],
                    'clave_sol' => $empresa['clave_sol'],
                    'usuario_sol' => $empresa['user_sol']
                ]);
                $dataSend['productos'] = json_encode($dataSend['productos']);
                $tipoDocumento = $dataSuscript['tipo_pago'] == 1 ? 'BOLETA' : 'FACTURA';
                $respCURL = SendURL::SendComprobante($dataSend, $tipoDocumento);
                //echo  $respCURL;
                $respCURL = json_decode($respCURL, true);

                $dataResp = $respCURL["data"];

                $rutaFileXML = "file/xml/";
                if (!file_exists($rutaFileXML)) {
                    mkdir($rutaFileXML, 0777, true);
                }

                $myfile = fopen($rutaFileXML . '/' . $dataResp['nombre_archivo'] . ".xml", "w");
                fwrite($myfile, $dataResp['consten_XML']);
                fclose($myfile);

                $sql = "insert into ventas_sunat set id_asig='$id_pagoSuscripcionUser', tipo_asig='2',
                             hash_v='{$dataResp['hash']}',nombre_file='{$dataResp['nombre_archivo']}',qr_data='{$dataResp['qr']}'";
                $conexion->query($sql);
                $hoy = Tools::formatoFechaVisual(date('Y-m-d'));


                ob_start();
                /*$resul = (new EnvioEmail())->de($empresa['email_princ'], "InValor")
                    ->addEmail($usuarioCompr['email'], " ")
                    ->setasunto("Pago por su Suscripcion")
                    ->cuerpo("<h1>Pago Por su suscripcion</h1><br>
                                    <h3><b>Monto: </b>S/ {$dataSuscript['precio']}</h3><br>
                                    
                                    <br><br>
                                    <h2><b>Su comprobante de pago</b></h2>
                            ")
                    ->addArchivo($rutaFileXML . '/' . $dataResp['nombre_archivo'] . ".xml", $dataResp['nombre_archivo'] . ".xml")
                    ->enviar();*/

                $respMail =  SendMailApi::sendMensaje([
                    ["mail"=>$usuarioCompr['email'],"nombre"=>""]
                ],"Pago por su Suscripcion","<h1>Pago Por su suscripcion</h1><br>
                                    <h3><b>Monto: </b>S/ {$dataSuscript['precio']}</h3><br>
                                    
                                    <br><br>
                                    <h2><b>Su comprobante de pago</b></h2>
                            ");


                $respMail =  SendMailApi::sendMensaje([
                    //["mail"=>'pagos@invalor.pe',"nombre"=>""]
                    ["mail"=>'1994.brunoalva@gmail.com',"nombre"=>""]
                ],"Notificacion de pago por suscripcion","<h1>Pago por suscripcion</h1><br>
                                    <h3><b>Monto: </b>S/ {$dataSuscript['precio']}</h3><br>
                                    <h3><b>Tipo de Suscripcion: </b>{$dataSuscript['nombre']}</h3><br>                                  
                                    <h3><b>Cliente: </b>{$usuarioCompr['nombres']}</h3><br>                                  
                                    <br>Fecha: $hoy<br>                                  
                            ");
                /*$resul = (new EnvioEmail())->de($empresa['email_princ'], "InValor")
                    ->addEmail('pagos@invalor.pe', " ")
                    //->addEmail('1994.brunoalva@gmail.com', " ")
                    ->setasunto("Notificacion de pago por suscripcion")
                    ->cuerpo("<h1>Pago por suscripcion</h1><br>
                                    <h3><b>Monto: </b>S/ {$dataSuscript['precio']}</h3><br>
                                    <h3><b>Tipo de Suscripcion: </b>{$dataSuscript['nombre']}</h3><br>                                  
                                    <h3><b>Cliente: </b>{$usuarioCompr['nombres']}</h3><br>                                  
                                    <br>Fecha: $hoy<br>                                  
                            ")
                    ->enviar();*/
                ob_end_clean();
            }
        }
        else {
            $conexion = $this->conexion;

            $montoCobrado = $infor['originalAmount'];

            $customerCod = $infor['source']["user"];
            //echo $customerCod .' '.$montoCobrado;

            $sql = "select * from usuario_culqi_suscrip";
            $result  = $conexion->query($sql);
            $idUserCulqi = '';
            foreach ($result as $row) {
                $tempObjs = json_decode($row["customers_culqi"], true);
                if ($tempObjs['id'] == $customerCod) {
                    $idUserCulqi = $row['id_usuario'];
                    break;
                }
            }

            if (strlen($idUserCulqi) > 0) {

                $sql = "SELECT us.*,s.precio,s.periodo,s.nombre FROM usuario_suscripcion us
        join suscripciones s on s.suscripcion_id = us.id_suscripcion
        WHERE us.id_usuario='$idUserCulqi' AND us.estado > 0  AND us.estado<3";

                $dataSuscript = $conexion->query($sql)->fetch_assoc();
                /*var_dump($dataSuscript);
                die();*/

                if ($dataSuscript['precio'] . '00' == $montoCobrado) {

                    $empresa = $conexion->query("select * from empresa where empresa_id=1")->fetch_assoc();
                    $usuarioCompr =  $conexion->query("select u.*,p.nombres from usuarios u
              join personas p on p.persona_id = u.id_persona  where u.usuario_id='$idUserCulqi' ")->fetch_assoc();

                    if ($dataSuscript['estado'] == '2') {

                        $fechaConf = date("Y-m-d");
                        $sql = "update usuario_suscripcion set estado ='1', fecha_confirmacion='$fechaConf' where user_sus_id='{$dataSuscript['user_sus_id']}'";
                        $conexion->query($sql);
                        $wapp = '<a href="https://api.whatsapp.com/send?phone=51967637859&amp;text=Hola%20In-valor." target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://api.whatsapp.com/send?phone%3D51967637859%26text%3DHola%2520In-valor.&amp;source=gmail&amp;ust=1651959918613000&amp;usg=AOvVaw3VEqUlY8g_UtYTr3fbbgxZ" style="color: rgb(17, 85, 204);">                       
                        Whatsapp</a>';
                        $club = '<a href="https://invalor.pe/dashboard/preseleccion" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://invalor.pe/dashboard/preseleccion&amp;source=gmail&amp;ust=1651959918613000&amp;usg=AOvVaw0Sxpgslv46LsF2qOzJClgU" style="color: rgb(17, 85, 204);">Ir a Club InValor</a>';
                        $correo = '<a href="mailto:informes@invalor.pe" target="_blank" style="color: rgb(17, 85, 204);">informes@invalor.pe</a>';

                        $correo_num_sel =1;

                        if ($dataSuscript['id_suscripcion']==1){
                            $correo_num_sel =14;
                        }elseif ($dataSuscript['id_suscripcion']==2){
                            $correo_num_sel =15;
                        }elseif ($dataSuscript['id_suscripcion']==3){
                            $correo_num_sel =16;
                        }elseif ($dataSuscript['id_suscripcion']==4){$correo_num_sel =17;}

                        $invitacionBD = $this->conexion->query("SELECT * FROM correos WHERE correo_id=".$correo_num_sel)->fetch_assoc();
                        $correoGlobal = $empresa['email_princ'];
                        $whatsappGlobal = $empresa['whatsapp'];
                        $linkWapp = '<a href="' . $whatsappGlobal . '"></a>';
                        $cuerpoSuscripcion = $invitacionBD['asunto'];
                        $cuerpoSuscripcion = str_replace('${@correo2}', $correo, $cuerpoSuscripcion);
                        $cuerpoSuscripcion = str_replace('${@whatsapp}', $wapp, $cuerpoSuscripcion);
                        /*ob_start();
                        $resul = (new EnvioEmail())->de($empresa['email_princ'], "InValor")
                            ->addEmail($usuarioCompr['email'], " ")
                            ->setasunto("Confirmacion de Suscripcion")
                            ->cuerpo($cuerpoSuscripcion)
                            ->enviar();
                        ob_end_clean();*/

                        $respMail =  SendMailApi::sendMensaje([
                            ["mail"=>$usuarioCompr['email'],"nombre"=>""]
                        ],"Confirmacion de Suscripcion",$cuerpoSuscripcion);

                    } else {
                        $sumaPre = '+ 1 days';
                        if ($dataSuscript['periodo'] == 's') {
                            $sumaPre = '+ 1 year';
                        } elseif ($dataSuscript['periodo'] == 'm') {
                            $sumaPre = '+ 1 month';
                        }
                        $fechaASumar = '';

                        if (is_null($dataSuscript['fecha_caducidad'])) {
                            if ($dataSuscript['periodo'] == 's') {
                                $sumaPre = '+ 2 year';
                            } elseif ($dataSuscript['periodo'] == 'm') {
                                $sumaPre = '+ 2 month';
                            }
                            $fechaASumar = $dataSuscript['fecha_compra'];
                        } else {
                            $fechaASumar = $dataSuscript['fecha_caducidad'];
                        }
                        $nuevaFecha = date("Y-m-d", strtotime($fechaASumar . $sumaPre));

                        $sql = "update usuario_suscripcion set   fecha_caducidad='$nuevaFecha' where user_sus_id='{$dataSuscript['user_sus_id']}'";
                        $conexion->query($sql);
                    }

                    $sql = "SELECT * FROM documentos_empresas WHERE id_tido='{$dataSuscript['tipo_pago']}' AND id_empresa='1'";
                    $doc_sunat = $conexion->query($sql)->fetch_assoc();
                    $nuevo_numero = $doc_sunat['numero'] + 1;

                    $sql = "insert into usuario_suscrip_pagos set id_usuario='{$dataSuscript['id_usuario']}',id_user_suscrip='{$dataSuscript['user_sus_id']}',
             id_suscripcion='{$dataSuscript['id_suscripcion']}',tipo_doc='{$dataSuscript['tipo_pago']}', nombre_rs='{$dataSuscript['nombre_rs']}',direccion='{$dataSuscript['direccion']}',
             serie='{$doc_sunat['serie']}',numero='$nuevo_numero',precio='{$dataSuscript['precio']}',documento='{$dataSuscript['documento']}'";
                    $conexion->query($sql);
                    $id_pagoSuscripcionUser = $conexion->insert_id;
                    $sql = "update documentos_empresas set numero='$nuevo_numero' where doc_empr_id='{$doc_sunat['doc_empr_id']}' ";
                    $conexion->query($sql);

                    $dataSend = [];
                    $dataSend["certGlobal"] = false;
                    $dataSend["endpoints"] = END_POINTD_SUNAT;
                    $dataSend['cliente'] = json_encode([
                        'doc_num' => $dataSuscript['documento'],
                        'nom_RS' => $dataSuscript['nombre_rs'],
                        'direccion' => $dataSuscript['direccion'],
                    ]);
                    $dataSend['productos'] = [
                        [
                            "precio" => $dataSuscript['precio'],
                            "cantidad" => 1,
                            "cod_pro" => $dataSuscript['id_suscripcion'],
                            "cod_sunat" => "",
                            "descripcion" => "{$dataSuscript['nombre']}"
                        ]
                    ];
                    $dataSend['total'] = $dataSuscript['precio'];
                    $dataSend['serie'] = $doc_sunat['serie'];
                    $dataSend['numero'] = $nuevo_numero;
                    $dataSend['fecha'] = date("Y-m-d");
                    $dataSend['moneda'] = "PEN";
                    $dataSend['empresa'] = json_encode([
                        'ruc' => $empresa['ruc'],
                        'razon_social' => $empresa['razon_social'],
                        'direccion' => $empresa['direccion'],
                        'ubigeo' => $empresa['ubigeo'],
                        'distrito' => $empresa['distrito'],
                        'provincia' => $empresa['provincia'],
                        'departamento' => $empresa['departamento'],
                        'clave_sol' => $empresa['clave_sol'],
                        'usuario_sol' => $empresa['user_sol']
                    ]);
                    $dataSend['productos'] = json_encode($dataSend['productos']);
                    $tipoDocumento = $dataSuscript['tipo_pago'] == 1 ? 'BOLETA' : 'FACTURA';
                    $respCURL = SendURL::SendComprobante($dataSend, $tipoDocumento);
                    //echo  $respCURL;
                    $respCURL = json_decode($respCURL, true);

                    $dataResp = $respCURL["data"];

                    $rutaFileXML = "file/xml/";
                    if (!file_exists($rutaFileXML)) {
                        mkdir($rutaFileXML, 0777, true);
                    }

                    $myfile = fopen($rutaFileXML . '/' . $dataResp['nombre_archivo'] . ".xml", "w");
                    fwrite($myfile, $dataResp['consten_XML']);
                    fclose($myfile);

                    $sql = "insert into ventas_sunat set id_asig='$id_pagoSuscripcionUser', tipo_asig='2',
                             hash_v='{$dataResp['hash']}',nombre_file='{$dataResp['nombre_archivo']}',qr_data='{$dataResp['qr']}'";
                    $conexion->query($sql);

                    /*ob_start();
                    $resul = (new EnvioEmail())->de($empresa['email_princ'], "InValor")
                        ->addEmail($usuarioCompr['email'], " ")
                        ->setasunto("Pago por su Suscripcion")
                        ->cuerpo("<h1>Pago Por su suscripcion</h1><br>
                                    <h3><b>Monto: </b>S/ {$dataSuscript['precio']}</h3><br>
                                    
                                    <br><br>
                                    <h2><b>Su comprobante de pago</b></h2>
                            ")
                        ->addArchivo($rutaFileXML . '/' . $dataResp['nombre_archivo'] . ".xml", $dataResp['nombre_archivo'] . ".xml")
                        ->enviar();
                    ob_end_clean();*/

                    $respMail =  SendMailApi::sendMensaje([
                        ["mail"=>$usuarioCompr['email'],"nombre"=>""]
                    ],"Pago por su Suscripcion","<h1>Pago Por su suscripcion</h1><br>
                                    <h3><b>Monto: </b>S/ {$dataSuscript['precio']}</h3><br>
                                    
                                    <br><br>
                                    <h2><b>Su comprobante de pago</b></h2>
                            ");
                }
            }
        }
    }
}
