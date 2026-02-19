<?php
header("Content-Type: text/plain");
date_default_timezone_set('America/Lima');

require_once "../sunat/vendor/autoload.php";

require_once "../utils/config.php";
require_once "../config/Conexion.php";

use Greenter\Model\Sale\Invoice;
use Greenter\Ws\Services\SunatEndpoints;
use Greenter\Model\Company\Address;
use Greenter\Model\Company\Company;
use Greenter\Model\Summary\Summary;
use Greenter\Model\Summary\SummaryDetail;

$conexion=(new Conexion())->getConexion();

$sql = "SELECT e.* FROM usuarios u join empresas e on e.id_empresa = u.id_empresa group by e.id_empresa";

$result = $conexion->query($sql);
$fecha = date("Y-m-d");

$endpoint='';

if(ENDPOINT=='beta'){
    $endpoint=SunatEndpoints::FE_BETA;
}elseif(ENDPOINT=='production'){
    $endpoint=SunatEndpoints::FE_PRODUCCION;
}
foreach ($result as $emp){
    //echo $emp['id_empresa'] . " nombre " . $emp['razon_social'] . PHP_EOL;
    /*
    $util = Util::getInstance();
    $util->setRuc($emp['ruc']);
    $util->setClave($emp['clave_sol']);
    $util->setUsuario($emp['user_sol']);

    $id_empresa = $emp['id_empresa'];
    //envio facturas


    if ($emp["ruc"]!=''){
        $sql = "SELECT vs.* FROM ventas v join ventas_sunat vs on v.id_venta = vs.id_venta where v.id_empresa = '{$emp['id_empresa']}' and v.enviado_sunat = '0' and v.id_tido=2";
        $tempListaFac = $conexion->query($sql);
        $see = $util->getSee2($endpoint);
        foreach ($tempListaFac as $fac){
            $nombre_archivo = $fac['nombre_xml'];
            $xml_ruta = "../files/facturacion/xml/".$emp["ruc"].'/'.$nombre_archivo.".xml";
            $contenido =  file_get_contents($xml_ruta);

            $res = $see->sendXml(Invoice::class, $nombre_archivo,file_get_contents($xml_ruta) );
            if ($res->isSuccess()) {
                $nombreCDR='R-'.$nombre_archivo.'.zip';
                $cdr = $res->getCdrResponse();

                $fileDir =  '../files/facturacion/cdr/'.$emp['ruc'];
                if (!file_exists($fileDir)) {
                    mkdir($fileDir, 0777, true);
                }
                file_put_contents($fileDir.DIRECTORY_SEPARATOR.$nombreCDR,$cdr);
                echo "Exito <br>";
            }else{
                $mensaje = $util->getErrorResponse2($res->getError());
                echo "error: ".$mensaje;
            }
        }
    }*/

    //require_once 'resumen_diario.php';
    require_once 'comunicacion-baja.php';






}



