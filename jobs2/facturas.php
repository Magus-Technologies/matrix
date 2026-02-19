<?php
date_default_timezone_set('America/Lima');

use Greenter\Ws\Services\SunatEndpoints;

require_once __DIR__ ."/../sunat/vendor/autoload.php";
require_once  __DIR__ ."/../utils/config.php";
require_once  __DIR__ ."/../config/Conexion.php";

$conexion=(new Conexion())->getConexion();

use Greenter\Model\Sale\Invoice;

use Greenter\Model\Company\Address;
use Greenter\Model\Company\Company;
use Greenter\Model\Summary\Summary;
use Greenter\Model\Summary\SummaryDetail;

$sql = "SELECT e.* FROM empresas e WHERE e.id_empresa='{$_GET['empresa']}'";

$result = $conexion->query($sql);
$emp = $result->fetch_assoc();

if($emp['modo']=='beta'){
    $endpoint=SunatEndpoints::FE_BETA;
}elseif($emp['modo']=='production'){
    $endpoint=SunatEndpoints::FE_PRODUCCION;
}


$util = Util::getInstance();
$util->setRuc($emp['ruc']);
$util->setClave($emp['clave_sol']);
$util->setUsuario($emp['user_sol']);

$sql = "SELECT vs.* FROM ventas v join ventas_sunat vs on v.id_venta = vs.id_venta where  v.id_empresa = '{$emp['id_empresa']}' and v.enviado_sunat = '0' and v.id_tido=2";
$tempListaFac = $conexion->query($sql);
$see = $util->getSee2($endpoint);
foreach ($tempListaFac as $fac) {
    $nombre_archivo = $fac['nombre_xml'];
    $xml_ruta = __DIR__ . "/../files/facturacion/xml/" . $emp["ruc"] . '/' . $nombre_archivo . ".xml";
    $contenido = file_get_contents($xml_ruta);
    echo $fac["nombre_xml"];

    $res = $see->sendXml(Invoice::class, $nombre_archivo, file_get_contents($xml_ruta));
    if ($res->isSuccess()) {
        $sql = "update ventas set enviado_sunat='1' where id_venta='{$fac['id_venta']}'";
        $conexion->query($sql);

        $nombreCDR = 'R-' . $nombre_archivo . '.zip';
        $cdr = $res->getCdrZip();

        $fileDir = __DIR__ . '/../files/facturacion/cdr/' . $emp['ruc'];
        if (!file_exists($fileDir)) {
            mkdir($fileDir, 0777, true);
        }
        file_put_contents($fileDir . DIRECTORY_SEPARATOR . $nombreCDR, $cdr);
        echo "Exito <br> {$fac['nombre_xml']}\n";


    } else {
        $mensaje = $util->getErrorResponse2($res->getError());
        echo "error {$fac['nombre_xml']}: " . $mensaje.'\n <br>';
    }


}