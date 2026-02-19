<?php

use Greenter\Model\Company\Address;
use Greenter\Model\Company\Company;
use Greenter\Model\Client\Client;
use Greenter\Model\Sale\Legend;
use Greenter\Model\Sale\Note;
use Greenter\Model\Sale\SaleDetail;
use Greenter\Model\Sale\FormaPagos\FormaPagoContado;
use Greenter\Ws\Services\SunatEndpoints;

if(isset($_REQUEST['cliente'])&&is_string($_REQUEST['cliente'])){
    $_REQUEST['cliente']=json_decode($_REQUEST['cliente'],true);
}
if(isset($_REQUEST['empresa'])&&is_string($_REQUEST['empresa'])){
    $_REQUEST['empresa']=json_decode($_REQUEST['empresa'],true);
}
if(isset($_REQUEST['productos'])&&is_string($_REQUEST['productos'])){
    $_REQUEST['productos']=json_decode($_REQUEST['productos'],true);
}

date_default_timezone_set('America/Lima');

require __DIR__ . '/vendor/autoload.php';
require __DIR__."/utils/NumerosaLetras.php";


$data = $_REQUEST;

$endpoint='';
$continuar=false;
if(isset($data["endpoints"])){
    if($data['endpoints']=='beta'){
        $continuar=true;
        $endpoint=SunatEndpoints::FE_BETA;
    }elseif($data['endpoints']=='production'){
        $continuar=true;
        $endpoint=SunatEndpoints::FE_PRODUCCION;
    }
}


if($continuar){
    $util = Util::getInstance();

    $util->setCerGlobal($data['certGlobal']);
    $util->setRuc($data['empresa']["ruc"]);
    $util->setClave($data['empresa']["clave_sol"]);
    $util->setUsuario($data['empresa']["usuario_sol"]);

    $tipo_doc = "";
    $documente_num="";
    if (strlen($data['cliente']['doc_num']) == 8) {
        $tipo_doc = "1";
        $documente_num=$data['cliente']['doc_num'];
    } elseif (strlen($data['cliente']['doc_num']) == 11) {
        $tipo_doc = "6";
        $documente_num=$data['cliente']['doc_num'];
    }else {
        $tipo_doc = "0";
        $documente_num='00000000';
    }

    $nom_rs_c=$data['cliente']["nom_RS"];

    $client = new Client();
    $client->setTipoDoc($tipo_doc)
        ->setNumDoc($documente_num)
        ->setRznSocial($nom_rs_c=='-'?'cliente':utf8_decode($nom_rs_c))
        ->setAddress((new Address())
            ->setDireccion($data['cliente']["direccion"]));

    $empresa = new Company();
    $empresa->setRuc($data['empresa']["ruc"])
        ->setNombreComercial(utf8_decode($data['empresa']["razon_social"]))
        ->setRazonSocial(utf8_decode($data['empresa']["razon_social"]))
        ->setAddress((new Address())
            ->setUbigueo($data['empresa']["ubigeo"])
            ->setDistrito($data['empresa']["distrito"])
            ->setProvincia($data['empresa']["provincia"])
            ->setDepartamento($data['empresa']["departamento"])
            ->setUrbanizacion('-')
            ->setCodLocal('0000')
            ->setDireccion($data['empresa']["direccion"]));

    $subtotal = number_format($data['total'] / 1.18, 2, ".", "");
    $igv = number_format($data['total'] / 1.18 * 0.18, 2, ".", "");
    $total = number_format($data['total'], 2, ".", "");

    $note = new Note();

    $montoGravada=number_format($data['total'] / 1.18, 2, ".", "");
    $igv_v=number_format($data['total'] / 1.18 * 0.18, 2, ".", "");
    $total_imp=number_format($data['total'] / 1.18 * 0.18, 2, ".", "");
    $valor_venta=number_format($data['total'] / 1.18, 2, ".", "");
    $impVenta=number_format($data['total'], 2, ".", "");


    $note
        ->setUblVersion('2.1')
        ->setTipoDoc('07') // Tipo Doc: Nota de Credito
        ->setSerie($data['serie']) // Serie NCR
        ->setCorrelativo($data['numero']) // Correlativo NCR
        ->setFechaEmision(new DateTime())
        ->setTipDocAfectado($data['tip_doc_afectado']) // Tipo Doc: Boleta
        ->setNumDocfectado($data['sn_afectado']) // Boleta: Serie-Correlativo
        ->setCodMotivo($data['cod_motivo']) // Catalogo. 09
        ->setDesMotivo($data['des_motivo'])
        ->setTipoMoneda($data['moneda'])
        ->setCompany($empresa)
        ->setClient($client)
        ->setMtoOperGravadas($montoGravada)
        ->setMtoIGV($igv_v)
        ->setTotalImpuestos($total_imp)
        ->setMtoImpVenta($impVenta);
    $array_items = array();
    foreach ($data['productos'] as $value) {
        $subtotal_producto = $value['precio'] * $value['cantidad'] / 1.18;
        $igv_producto = $value['precio'] * $value['cantidad'] / 1.18 * 0.18;
        $total_producto = $value['precio'] * $value['cantidad'];

        $detail1 = new SaleDetail();
        $detail1
            ->setCodProducto($value['cod_pro'])
            ->setUnidad('NIU')
            ->setCantidad($value['cantidad'])
            ->setDescripcion($value['descripcion'])
            ->setMtoBaseIgv(number_format($subtotal_producto, 2, '.', ''))
            ->setPorcentajeIgv(18.00)
            ->setIgv(18)
            ->setTipAfeIgv('10')
            ->setTotalImpuestos(number_format($igv_producto, 2, '.', ''))
            ->setMtoValorVenta(number_format($subtotal_producto, 2, '.', ''))
            ->setMtoValorUnitario(number_format($value['precio'] / 1.18, 2, '.', ''))
            ->setMtoPrecioUnitario(number_format($value['precio'], 2, '.', ''));

        $array_items[]=$detail1;
    }
    $c_numeros = new NumerosaLetras();
    $numeros = utf8_decode($c_numeros->to_word(number_format($data['total'], 2, ".", ""), "PEN"));
    $note->setLegends([
        (new Legend())
            ->setCode('1000')
            ->setValue($numeros)
    ]);
    //fijar variables principales
    $nombre_archivo = $note->getName();
    $nombre_xml =   $note->getName() . ".xml";
    $hash = $util->getHash($note);

    $qr = $data['empresa']["ruc"] . "|" . "07" . "|"
        . $data['serie'] . "-" . $data['numero'] . "|"
        . $igv . "|" . $total . "|" . $data['fecha'] . "|"
        . $tipo_doc . "|" . $documente_num;

    $see = $util->getSee2($endpoint);
    $consten_XML= $see->getXmlSigned($note);

    echo json_encode([
        "res"=>true,
        "data"=>[
            "qr"=>$qr,
            "hash"=>$hash,
            "nombre_archivo"=>$nombre_archivo,
            "consten_XML"=>$consten_XML
        ]
    ]);
}else{
    echo json_encode(["res"=>false,"msg"=>"Endpoints no establecido"]);
}