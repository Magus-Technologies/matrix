<?php

date_default_timezone_set('America/Lima');

require_once "sunat/vendor/autoload.php";
require_once "sunat/utils/NumerosaLetras.php";

use Greenter\Model\Client\Client;
use Greenter\Model\Sale\FormaPagos\FormaPagoContado;
use Greenter\Model\Company\Address;
use Greenter\Model\Company\Company;
use Greenter\Model\Sale\Invoice;
use Greenter\Model\Sale\Legend;
use Greenter\Model\Sale\SaleDetail;
use Greenter\Ws\Services\SunatEndpoints;
use Greenter\Model\Despatch\Despatch;
use Greenter\Model\Despatch\DespatchDetail;
use Greenter\Model\Despatch\Direction;
use Greenter\Model\Despatch\Shipment;
use Greenter\Model\Despatch\Transportist;
use Greenter\Model\Sale\Document;
use Greenter\Model\Sale\Note;


class SunatApi
{

    private $mensaje;

    public function __construct(){

    }

    public function envioIndividualGuiaRemi($nom_XML){
        $conexion=(new Conexion())->getConexion();

        $sql = "SELECT * FROM empresas where id_empresa = '{$_SESSION['id_empresa']}'";
        $empresa =  $conexion->query($sql)->fetch_assoc();

        $util = Util::getInstance();
        $util->setRuc($empresa['ruc']);
        $util->setClave($empresa['clave_sol']);
        $util->setUsuario($empresa['user_sol']);

        $fecha = date("Y-m-d");

        $endpoint='';

        if(ENDPOINT=='beta'){
            $endpoint=SunatEndpoints::GUIA_BETA;
        }elseif(ENDPOINT=='production'){
            $endpoint=SunatEndpoints::GUIA_PRODUCCION;
        }

        $see = $util->getSee2($endpoint);

        $nombre_archivo = $nom_XML;
        $xml_ruta = "files/facturacion/xml/".$empresa["ruc"].'/'.$nombre_archivo.".xml";
        $contenido =  file_get_contents($xml_ruta);


        $res = $see->sendXml(Invoice::class, $nombre_archivo,$contenido );
        if ($res->isSuccess()) {
            $nombreCDR='R-'.$nombre_archivo.'.zip';
            $cdr = $res->getCdrZip();
            $fileDir =  'files/facturacion/cdr/'.$empresa['ruc'];
            if (!file_exists($fileDir)) {
                mkdir($fileDir, 0777, true);
            }
            file_put_contents($fileDir.DIRECTORY_SEPARATOR.$nombreCDR,$cdr);
            return true;
        }else{
            $mensaje = $util->getErrorResponse2($res->getError());
            $this->mensaje = $mensaje;
            return false;
        }

    }

    public function envioIndividualDocumentoV($nom_XML){
        $conexion=(new Conexion())->getConexion();

        $sql = "SELECT * FROM empresas where id_empresa = '{$_SESSION['id_empresa']}'";
        $empresa =  $conexion->query($sql)->fetch_assoc();

        $util = Util::getInstance();
        $util->setRuc($empresa['ruc']);
        $util->setClave($empresa['clave_sol']);
        $util->setUsuario($empresa['user_sol']);

        $fecha = date("Y-m-d");

        $endpoint='';

        if(ENDPOINT=='beta'){
            $endpoint=SunatEndpoints::FE_BETA;
        }elseif(ENDPOINT=='production'){
            $endpoint=SunatEndpoints::FE_PRODUCCION;
        }

        $see = $util->getSee2($endpoint);

        $nombre_archivo = $nom_XML;
        $xml_ruta = "files/facturacion/xml/".$empresa["ruc"].'/'.$nombre_archivo.".xml";
        $contenido =  file_get_contents($xml_ruta);
        $res = $see->sendXml(Invoice::class, $nombre_archivo,$contenido );
        if ($res->isSuccess()) {
            $nombreCDR='R-'.$nombre_archivo.'.zip';
            $cdr = $res->getCdrZip();
            $fileDir =  'files/facturacion/cdr/'.$empresa['ruc'];
            if (!file_exists($fileDir)) {
                mkdir($fileDir, 0777, true);
            }
            file_put_contents($fileDir.DIRECTORY_SEPARATOR.$nombreCDR,$cdr);
           return true;
        }else{
            $mensaje = $util->getErrorResponse2($res->getError());
            $this->mensaje = $mensaje;
            return false;
        }

    }


    public function genFacturaXML($dataE){
        if(isset($dataE['cliente'])&&is_string($dataE['cliente'])){
            $dataE['cliente']=json_decode($dataE['cliente'],true);
        }
        if(isset($dataE['empresa'])&&is_string($dataE['empresa'])){
            $dataE['empresa']=json_decode($dataE['empresa'],true);
        }
        if(isset($dataE['productos'])&&is_string($dataE['productos'])){
            $dataE['productos']=json_decode($dataE['productos'],true);
        }

        $data = $dataE;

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

            $util->setCerGlobal(false);

            $client = new Client();
            $client->setTipoDoc('6')
                ->setNumDoc($data['cliente']['doc_num'])
                ->setRznSocial(utf8_decode($data['cliente']["nom_RS"]))
                ->setAddress((new Address())
                    ->setDireccion($data['cliente']["direccion"]));

            $util->setRuc($data['empresa']["ruc"]);
            $util->setClave($data['empresa']["clave_sol"]);
            $util->setUsuario($data['empresa']["usuario_sol"]);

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

// Venta
            $invoice = new Invoice();

            $montoGravada=number_format($data['total'] / 1.18, 2, ".", "");
            $igv_v=number_format($data['total'] / 1.18 * 0.18, 2, ".", "");
            $total_imp=number_format($data['total'] / 1.18 * 0.18, 2, ".", "");
            $valor_venta=number_format($data['total'] / 1.18, 2, ".", "");
            $impVenta=number_format($data['total'], 2, ".", "");


            $invoice
                ->setUblVersion('2.1')
                ->setFecVencimiento(new DateTime())
                ->setTipoOperacion('0101')
                ->setTipoDoc('01')
                ->setSerie($data['serie'])
                ->setFormaPago(new FormaPagoContado())
                ->setCorrelativo($data['numero'])
                ->setFechaEmision(\DateTime::createFromFormat('Y-m-d',$data['fecha']))
                ->setTipoMoneda($data['moneda'])
                ->setClient($client)
                ->setMtoOperGravadas($montoGravada)
                ->setMtoIGV($igv_v)
                ->setTotalImpuestos($total_imp)
                ->setValorVenta($valor_venta)
                ->setMtoImpVenta($impVenta)
                ->setSubTotal($impVenta)
                ->setCompany($empresa);

            $array_items = array();

            foreach ($data['productos'] as $value) {
                $subtotal_producto = $value['precio'] * $value['cantidad'] / 1.18;
                $igv_producto = $value['precio'] * $value['cantidad'] / 1.18 * 0.18;
                $total_producto = $value['precio'] * $value['cantidad'];
                $item = new SaleDetail();
                $item->setCodProducto($value['cod_pro'])
                    ->setCodProdSunat($value['cod_sunat'])
                    ->setUnidad('NIU')
                    ->setDescripcion($value['descripcion'])
                    ->setCantidad($value['cantidad'])
                    ->setMtoValorUnitario(number_format($value['precio'] / 1.18, 2, '.', ''))
                    ->setMtoValorVenta(number_format($subtotal_producto, 2, '.', ''))
                    ->setMtoBaseIgv(number_format($subtotal_producto, 2, '.', ''))
                    ->setPorcentajeIgv(18)
                    ->setIgv(number_format($igv_producto, 2, '.', ''))
                    ->setTipAfeIgv('10')
                    ->setTotalImpuestos(number_format($igv_producto, 2, '.', ''))
                    ->setMtoPrecioUnitario(number_format($value['precio'], 2, '.', ''));
                $array_items[] = $item;
            }

            $invoice->setDetails($array_items);
            $c_numeros = new NumerosaLetras();
            $numeros = utf8_decode($c_numeros->to_word(number_format($data['total'], 2, ".", ""), "PEN"));
            $invoice->setLegends([
                (new Legend())
                    ->setCode('1000')
                    ->setValue($numeros)
            ]);

//fijar variables principales
            $nombre_archivo = $invoice->getName();
            $nombre_xml =   $invoice->getName() . ".xml";
            $hash = $util->getHash2($invoice);

            $qr = $data['empresa']["ruc"] . "|" . "03" . "|"
                . $data['serie'] . "-" . $data['numero'] . "|"
                . $igv . "|" . $total . "|" . $data['fecha'] . "|"
                . '06' . "|" . $data['cliente']['doc_num'];


            $see = $util->getSee2($endpoint);
            $consten_XML= $see->getXmlSigned($invoice);

            $loc_ruta="files/facturacion/xml/".$data['empresa']["ruc"];
            if (!file_exists($loc_ruta)) {
                mkdir($loc_ruta, 0777, true);
            }

            file_put_contents($loc_ruta."/".$nombre_archivo.".xml", $consten_XML);


            return[
                "res"=>true,
                "data"=>[
                    "qr"=>$qr,
                    "hash"=>$hash,
                    "nombre_archivo"=>$nombre_archivo
                ]
            ];

        }else{
            return ["res"=>false,"msg"=>"Endpoints no establecido"];
        }
    }
    public function genBoletaXML($dataE){
        if(isset($dataE['cliente'])&&is_string($dataE['cliente'])){
            $dataE['cliente']=json_decode($dataE['cliente'],true);
        }
        if(isset($dataE['empresa'])&&is_string($dataE['empresa'])){
            $dataE['empresa']=json_decode($dataE['empresa'],true);
        }
        if(isset($dataE['productos'])&&is_string($dataE['productos'])){
            $dataE['productos']=json_decode($dataE['productos'],true);
        }

        $data = $dataE;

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

            $util->setCerGlobal(false);

            $tipo_doc = "";
            $documente_num="";
            if (strlen($data['cliente']['doc_num']) == 8) {
                $tipo_doc = "1";
                $documente_num=$data['cliente']['doc_num'];
            } else {
                $tipo_doc = "0";
                $documente_num='00000000';
            }

            $nom_rs_c=$data['cliente']["nom_RS"];

            $client = new Client();
            $client->setTipoDoc($tipo_doc)
                ->setNumDoc($documente_num)
                ->setRznSocial($nom_rs_c=='-'?'cliente':utf8_decode($nom_rs_c));

            $util->setRuc($data['empresa']["ruc"]);
            $util->setClave($data['empresa']["clave_sol"]);
            $util->setUsuario($data['empresa']["usuario_sol"]);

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

// Venta
            $invoice = new Invoice();

            $montoGravada=number_format($data['total'] / 1.18, 2, ".", "");
            $igv_v=number_format($data['total'] / 1.18 * 0.18, 2, ".", "");
            $total_imp=number_format($data['total'] / 1.18 * 0.18, 2, ".", "");
            $valor_venta=number_format($data['total'] / 1.18, 2, ".", "");
            $impVenta=number_format($data['total'], 2, ".", "");


            $invoice
                ->setUblVersion('2.1')
                ->setFecVencimiento(new DateTime())
                ->setTipoOperacion('0101')
                ->setTipoDoc('03')
                ->setSerie($data['serie'])
                ->setFormaPago(new FormaPagoContado())
                ->setCorrelativo($data['numero'])
                ->setFechaEmision(\DateTime::createFromFormat('Y-m-d',$data['fecha']))
                ->setTipoMoneda($data['moneda'])
                ->setClient($client)
                ->setMtoOperGravadas($montoGravada)
                ->setMtoIGV($igv_v)
                ->setTotalImpuestos($total_imp)
                ->setValorVenta($valor_venta)
                ->setMtoImpVenta($impVenta)
                ->setSubTotal($impVenta)
                ->setCompany($empresa);

            $array_items = array();

            foreach ($data['productos'] as $value) {
                $subtotal_producto = $value['precio'] * $value['cantidad'] / 1.18;
                $igv_producto = $value['precio'] * $value['cantidad'] / 1.18 * 0.18;
                $total_producto = $value['precio'] * $value['cantidad'];
                $item = new SaleDetail();
                $item->setCodProducto($value['cod_pro'])
                    ->setCodProdSunat($value['cod_sunat'])
                    ->setUnidad('NIU')
                    ->setDescripcion($value['descripcion'])
                    ->setCantidad($value['cantidad'])
                    ->setMtoValorUnitario(number_format($value['precio'] / 1.18, 2, '.', ''))
                    ->setMtoValorVenta(number_format($subtotal_producto, 2, '.', ''))
                    ->setMtoBaseIgv(number_format($subtotal_producto, 2, '.', ''))
                    ->setPorcentajeIgv(18)
                    ->setIgv(number_format($igv_producto, 2, '.', ''))
                    ->setTipAfeIgv('10')
                    ->setTotalImpuestos(number_format($igv_producto, 2, '.', ''))
                    ->setMtoPrecioUnitario(number_format($value['precio'], 2, '.', ''));
                $array_items[] = $item;
            }

            $invoice->setDetails($array_items);
            $c_numeros = new NumerosaLetras();
            $numeros = utf8_decode($c_numeros->to_word(number_format($data['total'], 2, ".", ""), "PEN"));
            $invoice->setLegends([
                (new Legend())
                    ->setCode('1000')
                    ->setValue($numeros)
            ]);

//fijar variables principales


            $nombre_archivo = $invoice->getName();
            $nombre_xml =   $invoice->getName() . ".xml";
            $hash = $util->getHash2($invoice);

            $qr = $data['empresa']["ruc"] . "|" . "03" . "|"
                . $data['serie'] . "-" . $data['numero'] . "|"
                . $igv . "|" . $total . "|" . $data['fecha'] . "|"
                . $tipo_doc . "|" . $documente_num;


            $see = $util->getSee2($endpoint);

            $consten_XML= $see->getXmlSigned($invoice);

            $loc_ruta="files/facturacion/xml/".$data['empresa']["ruc"];
            if (!file_exists($loc_ruta)) {
                mkdir($loc_ruta, 0777, true);
            }

            file_put_contents($loc_ruta."/".$nombre_archivo.".xml", $consten_XML);


            return [
                "res"=>true,
                "data"=>[
                    "qr"=>$qr,
                    "hash"=>$hash,
                    "nombre_archivo"=>$nombre_archivo,
                ]
            ];

        }else{
            return ["res"=>false,"msg"=>"Endpoints no establecido"];
        }

    }

    public function genGuiaRemision($dataE){

        if(isset($dataE['cliente'])&&is_string($dataE['cliente'])){
            $dataE['cliente']=json_decode($dataE['cliente'],true);
        }
        if(isset($dataE['empresa'])&&is_string($dataE['empresa'])){
            $dataE['empresa']=json_decode($dataE['empresa'],true);
        }
        if(isset($dataE['productos'])&&is_string($dataE['productos'])){
            $dataE['productos']=json_decode($dataE['productos'],true);
        }

        if(isset($dataE['venta'])&&is_string($dataE['venta'])){
            $dataE['venta']=json_decode($dataE['venta'],true);
        }
        if(isset($dataE['transporte'])&&is_string($dataE['transporte'])){
            $dataE['transporte']=json_decode($dataE['transporte'],true);
        }

        $endpoint='';
        $continuar=false;
        if(isset($dataE["endpoints"])){
            if($dataE['endpoints']=='beta'){
                $continuar=true;
                $endpoint=SunatEndpoints::GUIA_BETA;
            }elseif($dataE['endpoints']=='production'){
                $continuar=true;
                $endpoint=SunatEndpoints::GUIA_PRODUCCION;
            }
        }

        if($continuar){
            $util = Util::getInstance();
            $util->setCerGlobal($dataE['certGlobal']);

            $util->setRuc($dataE['empresa']["ruc"]);
            $util->setClave($dataE['empresa']["clave_sol"]);
            $util->setUsuario($dataE['empresa']["usuario_sol"]);


            $documento=$dataE['cliente']['doc_num'];
            $datosCli=$dataE['cliente']['nom_RS'];
            $tipo_doc = '';

            if (strlen($documento) == 8) {
                $tipo_doc = "1";
            } elseif (strlen($documento) == 11) {
                $tipo_doc = "6";
            }else {
                $tipo_doc = "0";
                $documento='00000000';
            }

            $client = new Client();
            $client->setTipoDoc($tipo_doc)
                ->setNumDoc($documento)
                ->setRznSocial($datosCli);

            $empresa = new Company();
            $empresa->setRuc($dataE['empresa']['ruc'])
                ->setNombreComercial($dataE['empresa']['razon_social'])
                ->setRazonSocial($dataE['empresa']['razon_social'])
                ->setAddress((new Address())
                    ->setUbigueo($dataE['empresa']["ubigeo"])
                    ->setDistrito($dataE['empresa']["distrito"])
                    ->setProvincia($dataE['empresa']["provincia"])
                    ->setDepartamento($dataE['empresa']["departamento"])
                    ->setUrbanizacion('-')
                    ->setCodLocal('0000')
                    ->setDireccion($dataE['empresa']["direccion"]));


            $array_items = array();
            $sumar_cantidades = 0;

            $items=$dataE['productos'];

            foreach ($items as $value) {
                $detail = new DespatchDetail();
                $detail->setCantidad($value['cantidad'])
                    ->setUnidad('NIU')
                    ->setDescripcion($value['descripcion'] )
                    ->setCodigo($value['cod_pro']);
                //->setCodProdSunat($value['id_producto']);

                $sumar_cantidades += $value['cantidad'];

                $array_items[] = $detail;
            }

            $transp = new Transportist();
            $transp->setTipoDoc('6')
                ->setNumDoc($dataE['transporte']['ruc'])
                ->setRznSocial($dataE['transporte']['razon_social'])
                ->setPlaca($dataE['transporte']['placa'])
                ->setChoferTipoDoc('1')
                ->setChoferDoc($dataE['transporte']['doc_chofer']);

            $envio = new Shipment();
            $envio->setModTraslado('01')
                ->setCodTraslado('01')
                ->setDesTraslado('VENTA')
                ->setFecTraslado(new \DateTime())
                ->setIndTransbordo(false)
                ->setPesoTotal($dataE['peso'])
                ->setUndPesoTotal('KGM')
                ->setNumBultos($sumar_cantidades)
                ->setLlegada(new Direction($dataE['ubigeo'], $dataE['direccion']))
                ->setPartida(new Direction($dataE['empresa']["ubigeo"],$dataE['empresa']["direccion"]))
                ->setTransportista($transp);

            $despatch = new Despatch();
            $despatch->setTipoDoc('09')
                ->setSerie($dataE['serie'])
                ->setCorrelativo($dataE['numero'])
                ->setFechaEmision(new \DateTime())
                ->setCompany($empresa)
                ->setDestinatario($client)
                //->setTercero($client)
                ->setObservacion('FT: ' . $dataE['venta']['serie'] . "-" . $dataE['venta']['numero'])
                ->setEnvio($envio);

            $despatch->setDetails($array_items);

            $nombre_archivo = $despatch->getName();
            // Envio a SUNAT.
            $see = $util->getSee2($endpoint);
            $consten_XML= $see->getXmlSigned($despatch);
            $hash = $util->getHash($despatch);


            $loc_ruta="files/facturacion/xml/".$dataE['empresa']["ruc"];
            if (!file_exists($loc_ruta)) {
                mkdir($loc_ruta, 0777, true);
            }

            file_put_contents($loc_ruta."/".$nombre_archivo.".xml", $consten_XML);


            $qr = $dataE['empresa']["ruc"] . "|" . "09" . "|" .
                $dataE['serie'] . "-" . $dataE['numero'] .
                "|0.00|0.00|" . $dataE['fecha'] . "|" . $tipo_doc . "|" .
                $dataE['cliente']['doc_num'];

            return[
                "res"=>true,
                "data"=>[
                    "qr"=>$qr,
                    "hash"=>$hash,
                    "nombre_archivo"=>$nombre_archivo
                ]
            ];

        }else{
            return ["res"=>false,"msg"=>"Endpoints no establecido"];
        }


    }

    public function genNotaElectronicaXML($dataE){


        if(isset($dataE['cliente'])&&is_string($dataE['cliente'])){
            $dataE['cliente']=json_decode($dataE['cliente'],true);
        }
        if(isset($dataE['empresa'])&&is_string($dataE['empresa'])){
            $dataE['empresa']=json_decode($dataE['empresa'],true);
        }
        if(isset($dataE['productos'])&&is_string($dataE['productos'])){
            $dataE['productos']=json_decode($dataE['productos'],true);
        }

        $data = $dataE;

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


            $montoGravada=number_format($data['total'] / 1.18, 2, ".", "");
            $igv_v=number_format($data['total'] / 1.18 * 0.18, 2, ".", "");
            $total_imp=number_format($data['total'] / 1.18 * 0.18, 2, ".", "");
            $valor_venta=number_format($data['total'] / 1.18, 2, ".", "");
            $impVenta=number_format($data['total'], 2, ".", "");

            $note = new Note();
            $note
                ->setUblVersion('2.1')
                ->setTipoDoc($data['cod_notaE']) // Tipo Doc: Nota de Credito y devito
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

                $preciounitario = $value['precio'];
                $cantidad = $value['cantidad'];
                $preciounitariosinigv = round($preciounitario/ 1.18,2);
                $valorventasinigv = round(($preciounitario * $cantidad) / 1.18,2);
                $igvtotal =  round(($preciounitario * $cantidad) / 1.18 * 0.18,2);

                $item = new SaleDetail();
                $item->setCodProducto($value['cod_pro'])
                    ->setCodProdSunat($value['cod_sunat'])
                    ->setUnidad('NIU')
                    ->setDescripcion($value['descripcion'])
                    ->setCantidad($value['cantidad'])
                    ->setMtoValorUnitario($preciounitariosinigv)
                    ->setMtoValorVenta($valorventasinigv)
                    ->setMtoBaseIgv($valorventasinigv)
                    ->setPorcentajeIgv(18)
                    ->setIgv($igvtotal)
                    ->setTipAfeIgv('10')
                    ->setTotalImpuestos($igvtotal)
                    ->setMtoPrecioUnitario(round($preciounitario,3));

                $array_items []=$item;
            }
            $note->setDetails($array_items);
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
                . $igv_v . "|" . $total_imp . "|" . $data['fecha'] . "|"
                . $tipo_doc . "|" . $documente_num;

            $see = $util->getSee2($endpoint);
            $consten_XML= $see->getXmlSigned($note);


            $loc_ruta="files/facturacion/xml/".$dataE['empresa']["ruc"];
            if (!file_exists($loc_ruta)) {
                mkdir($loc_ruta, 0777, true);
            }

            file_put_contents($loc_ruta."/".$nombre_archivo.".xml", $consten_XML);

            /*$res = $see->sendXml(Invoice::class, $nombre_archivo,$consten_XML );

            $error_mensaje='';
            if (!$res->isSuccess()) {
                $error_mensaje= "Error: ".$util->getErrorResponse($res->getError());
            }*/

            return[
                "res"=>true,
                "data"=>[
                    "qr"=>$qr,
                    "hash"=>$hash,
                    "nombre_archivo"=>$nombre_archivo,
                    //"error"=>$error_mensaje
                ]
            ];
        }else{
            return ["res"=>false,"msg"=>"Endpoints no establecido"] ;
        }

    }


    /**
     * @return mixed
     */
    public function getMensaje()
    {
        return $this->mensaje;
    }

    /**
     * @param mixed $mensaje
     */
    public function setMensaje($mensaje): void
    {
        $this->mensaje = $mensaje;
    }




}