<?php
date_default_timezone_set('America/Lima');

require_once  __DIR__ ."/../utils/config.php";
require_once  __DIR__ ."/../config/Conexion.php";

require_once __DIR__ ."/../utils/lib/gre_suant/vendor/autoload.php";
require_once __DIR__ ."/../sunat/vendor/autoload.php";

use Greenter\Zip\ZipFly;

$conexion=(new Conexion())->getConexion();

$sql = "SELECT e.* FROM empresas e WHERE e.id_empresa='{$_GET['empresa']}'";

$result = $conexion->query($sql);
$emp = $result->fetch_assoc();
if (!is_null($emp['client_id_sunat'])&&strlen($emp['client_id_sunat'])>4
    &&!is_null($emp['client_secret_sunat'])&&strlen($emp['client_secret_sunat'])>4){

    $apiInstance = new Greenter\Sunat\GRE\Api\AuthApi(
        new GuzzleHttp\Client()
    );

    $ruc=$emp['ruc'];
    $usuario_sol=$emp['user_sol'];
    $clave_sol=$emp['clave_sol'];

    $client_id = $emp['client_id_sunat']; // El client_id generado en menú sol
    $grant_type = 'password';
    $scope = 'https://api-cpe.sunat.gob.pe';
    $client_secret = $emp['client_secret_sunat']; // client_secret generado en menú sol
    $username =$ruc.$usuario_sol; // <Numero de RUC> + <Usuario SOL>
    $password = $clave_sol; // Contraseña SOL
    $token='';

    try {
        $result = $apiInstance->getToken($grant_type, $scope, $client_id, $client_secret, $username, $password);

        $token=$result->getAccessToken();
    } catch (Exception $e) {
        echo 'Excepcion cuando invocaba AuthApi->getToken: ', $e->getMessage(), PHP_EOL;
    }
    if ($token){
        echo $emp['razon_social'].": Token Generado.......\n";

        $sql="select gs.nombre_xml,gr.id_guia_remision from guia_remision gr join guia_sunat gs on gr.id_guia_remision = gs.id_guia where gr.enviado_sunat='0'";
        $resultado = $conexion->query($sql);

        foreach ($resultado as $rowGS){
            $nom_XML=$rowGS['nombre_xml'];
            $xml_ruta = "files/facturacion/xml/".$ruc.'/'.$nom_XML.".xml";


            $contenido =  file_get_contents($xml_ruta);

            $zipFly= new ZipFly();

            $zipContent = $zipFly->compress($nom_XML.".xml", $contenido);

            try{
                $url_cep="https://api-cpe.sunat.gob.pe/v1/contribuyente/gem/comprobantes/".$nom_XML;


                $fields = array('archivo' => [
                    "nomArchivo"=>$nom_XML.".zip",
                    "arcGreZip"=>base64_encode($zipContent),
                    "hashZip"=>hash('sha256', $zipContent)
                ]);

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url_cep);
                curl_setopt( $ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json',"Authorization:Bearer ".$token));
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields) );
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                $data = curl_exec($ch);
                curl_close($ch);
                $objeto = json_decode($data,true);
                if ($objeto){
                    if (isset($objeto['numTicket'])){
                        $sql="update guia_remision set enviado_sunat='1' where id_guia_remision='{$rowGS['id_guia_remision']}'";
                        $conexion->query($sql);
                        echo "Ticker Encontrado y Enviado: ".$objeto['numTicket'];
                    }else{
                        echo "No se Pudo enviar a la Sunat";
                    }
                }else{
                    echo "Error en la sunat";
                }

            }catch (Exception $e){
                echo $e->getMessage();
            }
        }


    }else{
        echo "Error al generar el token";
    }
//echo $token;



}else{
    echo $emp['razon_social'].": no tiene  configurado para enviar Guias de Remision\n";
}
