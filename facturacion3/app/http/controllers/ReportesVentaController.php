<?php

require_once 'utils/lib/mpdf/vendor/autoload.php';
require_once 'utils/lib/vendor/autoload.php';
require_once "app/models/Venta.php";
require_once "app/models/Cliente.php";
require_once "app/models/DocumentoEmpresa.php";
require_once "app/models/ProductoVenta.php";
require_once "app/models/VentaServicio.php";
require_once "app/models/Varios.php";
require_once "app/models/VentaSunat.php";
require_once "app/models/VentaAnulada.php";
require_once "app/clases/SendURL.php";


use Endroid\QrCode\QrCode;
use Luecano\NumeroALetras\NumeroALetras;

class ReportesVentaController extends Controller
{
  private $mpdf;
  private $conexion;

  public function __construct()
  {
    $this->mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'A4']);
    $this->conexion = (new Conexion())->getConexion();
    $this->venta = new Venta();
  }

  public function comprobanteNotaE($venta)
    {


        ///$ventaSunat = $this->conexion->query("SELECT * FROM ventas_sunat WHERE id_venta=" . $venta)->fetch_assoc();

        $sql = "SELECT ne.*,ds.nombre as 'nota_nombre',v.id_cliente FROM notas_electronicas ne
join documentos_sunat ds on ne.tido = ds.id_tido
join ventas v on ne.id_venta = v.id_venta
where ne.nota_id =" . $venta;
        $datoVenta = $this->conexion->query($sql)->fetch_assoc();
        $datoEmpresa = $this->conexion->query("select * from empresas where id_empresa=" . $_SESSION['id_empresa'])->fetch_assoc();

        $S_N = $datoVenta['serie'] . '-' . Tools::numeroParaDocumento($datoVenta['numero'], 6);
        $tipoDocNom = $datoVenta['nota_nombre'];
        $resultC = $this->conexion->query("select * from clientes where id_cliente = " . $datoVenta['id_cliente'])->fetch_assoc();
        $dataDocumento = strlen($resultC['documento']) == 8 ? "DNI" : strlen($resultC['documento'] == 11 ? 'RUC' : '');
        $fecha_emision = Tools::formatoFechaVisual($datoVenta['fecha']);

        $formatter = new NumeroALetras;

        //$dataContQR = $ventaSunat['qr_data'] ? $ventaSunat['qr_data'] : '';
        $dataContQR = '12454554545|12313|21|23|1|1|3|13|1|||3|123|1|';
        $qrCode = new QrCode($dataContQR);
        $qrCode->setSize(150);
        $image = $qrCode->writeString(); //Salida en formato de texto
        $imageData = base64_encode($image);
        $qrImage = '<img style="width: 130px;" src="data:image/png;base64,' . $imageData . '">';

        $htmlDOM = '';
        $totalLetras = 'SOLES';

        $totalOpGratuita = 0;
        $totalOpExonerada = 0;
        $totalOpinafec = 0;
        $totalOpgravado = 0;
        $totalDescuento = 0;
        $totalOpinafecta = 0;
        $SC = 0;
        $percepcion = 0;
        $total = 0;
        $contador = 1;
        $igv = 0;

        $rowHTML = '';
        $rowHTMLTERT = '';
        $listaProd1=json_decode($datoVenta['productos'],true);

        foreach ($listaProd1 as $prod) {

            $precio =  $prod['precio'];
            $importe = $precio * $prod['cantidad'];
            $subtotal = $subtotal + $importe;
            $total += $importe;
            $tempDescuento = 0;
            $importe -= $tempDescuento;
            $totalDescuento += $tempDescuento;

            $precio = number_format($precio, 2, '.', ',');
            $importe = number_format($importe, 2, '.', ',');
            $tempDescuento = number_format($tempDescuento, 2, '.', ',');

            $rowHTML = $rowHTML . "
              <tr>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>$contador</td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>{$prod['cantidad']}</td>
                <td class='' style=' font-size: 11px; text-align: left;border-left: 1px solid #363636;'>{$prod['descripcion']}</td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>$precio</td>
                 
                
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-right: 1px solid #363636;'>$importe</td>
              </tr>
            ";
            $contador++;
        }

        $cntRowEE = 37;
        $rowHTMLTERT = "";
        for ($tert = 0; $tert < $cntRowEE - $contador; $tert++) {
            $rowHTMLTERT = $rowHTMLTERT . " <tr>
        <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636; color: white'>.</td>
        <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636; '> </td>
        <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636; '> </td> 
        <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636; '> </td>
        
        
        <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-right: 1px solid #363636;'> </td>
      </tr>";
        }

        $totalLetras =   $formatter->toInvoice(number_format($total, 2, '.', ''), 2, 'SOLES');

        $htmlCuadroHead = "<div style=' width: 34%;text-align: center; background-color: #ffffff ; float: right;'>

            <div style='width: 100%; height: 100px; border: 2px solid #1e1e1e' class=''>
            <div style='margin-top:10px'></div>
            <span>RUC: {$datoEmpresa['ruc']}</span><br>
            <div style='margin-top: 10px'></div>
            <span><strong>$tipoDocNom ELECTRONICA</strong></span><br>
            <div style='margin-top: 10px'></div>
            <span>Nro. $S_N </span>
            </div>
            </div>
            </div>";

        $this->mpdf->WriteFixedPosHTML("<img style='max-width: 300px;max-height: 85px' src='" . URL::to('public/img/logo.png') . "'>", 15, 5, 150, 120);
        $this->mpdf->WriteFixedPosHTML($htmlCuadroHead, 0, 5, 195, 130);
        $this->mpdf->WriteFixedPosHTML("<span style=' font-size: 12px'><strong>Central Telefonico: </strong> 203-1300</span>", 15, 27, 210, 130);
        $this->mpdf->WriteFixedPosHTML("<span style=' font-size: 12px'><strong>Email: </strong> efacturacion@quokka.com</span>", 15, 32, 210, 130);
        $this->mpdf->WriteFixedPosHTML("<span style=' font-size: 12px'><strong>Direccion:</strong> <span style='font-size: 10px'>{$datoEmpresa['direccion']}</span></span>", 15, 37, 120, 130);



        $totalOpGratuita = number_format($totalOpGratuita, 2, '.', ',');
        $totalOpExonerada = number_format($totalOpExonerada, 2, '.', ',');
        $totalOpinafec = number_format($totalOpinafec, 2, '.', ',');
        $totalOpgravado = number_format($totalOpgravado, 2, '.', ',');
        $totalDescuento = number_format($totalDescuento, 2, '.', ',');
        $totalOpinafecta = number_format($totalOpinafecta, 2, '.', ',');
        $SC = number_format($SC, 2, '.', ',');
        $percepcion = number_format($percepcion, 2, '.', ',');
        $total = number_format($total, 2, '.', ',');


        $html = "<div style='width: 1000%;padding-top: 110px; overflow: hidden;clear: both;'>
        <div style='width: 100%;border: 1px solid black'>
        <div style='width: 55%; float: left; '>
        
        <table style='width:100%'>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>$dataDocumento:</strong></td>
            <td style=' font-size: 11px;'>{$resultC['documento']}</td>
          </tr>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>CLIENTE:</strong></td>
            <td style=' font-size: 11px;'>{$resultC['datos']}</td>
          </tr>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>DIRECCION:</strong></td>
            <td style=' font-size: 11px;'>{$resultC['direccion']}</td>
          </tr>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>NRO GUÍA:</strong></td>
            <td style=' font-size: 11px;'></td>
          </tr>
        </table>
        </div>
        <div style='width: 45%; float: left'>
        <table style='width:100%'>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>FECHA EMISIÓN:</strong></td>
            <td style=' font-size: 11px;'>$fecha_emision</td>
          </tr>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>TIPO DE PAGO:</strong></td>
            <td style=' font-size: 11px;'></td>
          </tr>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>VENDEDOR:</strong></td>
            <td style=' font-size: 11px;'></td>
          </tr>
           <tr>
            <td style=' font-size: 11px;text-align: left'><strong>MONEDA:</strong></td>
            <td style=' font-size: 11px;'>SOlES</td>
          </tr>
        </table>
        </div>
        </div>
        
        
        </div>
        
        <div style='width: 100%; padding-top: 20px;'>
        <table style='width:100%;border-bottom: 1px solid #363636;border-collapse: collapse;'>
            <tr style='border-bottom: 1px solid #363636;border-collapse: collapse;'>
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>ITEM</strong></td>
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>CANT</strong></td>
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>DESCRIPCION</strong></td>
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>PRECIO U.</strong></td> 
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>IMPORTE</strong></td>
            
          </tr>
          $rowHTML
          $rowHTMLTERT
              <tr>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-bottom: 1px solid #363636;color: white'>.</td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-bottom: 1px solid #363636;'> </td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-bottom: 1px solid #363636;'> </td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-bottom: 1px solid #363636;'> </td> 
                
                
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-right: 1px solid #363636;border-bottom: 1px solid #363636;'> </td>
              </tr>
         
        
        </table>
        </div>
        
        ";
        $this->mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
        $this->mpdf->SetHTMLFooter("
        
        <div style='height: 10px;width: 100%; padding-bottom: 0px;font-size: 10px;border: 1px solid black;'>. SON: | $totalLetras</div>
        
        
        <div style='width: 100%; height: 10px;margin-top: 3px;'>
        <div style='float: left; width: 20%;height: 10px '>
        $qrImage
        
        <div style='position: absolute; left: 80px; top: 90px;'></div>
        
        </div>
         <div style='width: 50%; padding-bottom: 5px;font-size: 12px; float: left; padding-top: 10px;'>
            
         </div>
         <div style='width: 30%;'>
         <table style='width: 100%;border-top: 1px solid #363636;border-bottom: 1px solid #363636;border-right: 1px solid #363636;border-collapse: collapse;'>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total Op. Gratuita</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$totalOpGratuita</td>
          </tr>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total Op. Exonerada:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$totalOpExonerada</td>
          </tr>
           <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total Op. Inafecta</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$totalOpinafec</td>
          </tr>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total Op. Gravado:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$subtotal</td>
          </tr>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total Descuento:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$totalDescuento</td>
          </tr>
          ¿
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total Op. Inafecta</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$totalOpinafecta</td>
          </tr>
          
          
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>SC:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$SC</td>
          </tr>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>IGV:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$igv</td>
          </tr>
           <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Importe Total:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$total</td>
          </tr>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Percepción:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$percepcion</td>
          </tr>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total a Pagar</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$total</td>
          </tr>
          
        </table>
            </div>
        </div> 
        ");
        /*$this->mpdf->WriteHTML($htmlDOM,\Mpdf\HTMLParserMode::HTML_BODY);*/
        $this->mpdf->Output();
    }

  public function guiaRemision($guia)
  {

    $sql = "select * from guia_remision where id_guia_remision=" . $guia;
    $datosGuia = $this->conexion->query($sql)->fetch_assoc();
    $datoEmpresa = $this->conexion->query("select * from empresas where id_empresa=" . $_SESSION['id_empresa'])->fetch_assoc();

    $sql = "select * from ventas where id_venta=" . $datosGuia['id_venta'];
    $datoVenta = $this->conexion->query($sql)->fetch_assoc();
    $resultC = $this->conexion->query("select * from clientes where id_cliente = " . $datoVenta['id_cliente'])->fetch_assoc();

    $listaProductos = $this->conexion->query("select * from guia_detalles where id_guia=" . $guia);


    $numDoc = strlen($resultC["documento"]) > 7 ? $resultC["documento"] : '';

    $fechaEmision = Tools::formatoFechaNumero($datosGuia['fecha_emision']);

    $S_N = $datosGuia['serie'] . '-' . Tools::numeroParaDocumento($datosGuia['numero'], 6);
    $tipoDocNom = 'GUÍA DE REMISIÓN REMITENTE';
    $htmlCuadroHead = "<div style=' width: 34%;text-align: center; background-color: #ffffff ; float: right;'>

            <div style='width: 100%; height: 100px; border: 2px solid #1e1e1e' class=''>
            <div style='margin-top:10px'></div>
            <span>RUC: {$datoEmpresa['ruc']}</span><br>
            <div style='margin-top: 10px'></div>
            <span><strong>$tipoDocNom ELECTRONICA</strong></span><br>
            <div style='margin-top: 10px'></div>
            <span>Nro. $S_N </span>
            </div>
            </div>
            </div>";

    $this->mpdf->WriteFixedPosHTML("<img style='max-width: 300px;max-height: 85px' src='" . URL::to('public/img/logo.png') . "'>", 15, 5, 150, 120);
    $this->mpdf->WriteFixedPosHTML($htmlCuadroHead, 0, 5, 195, 130);
    $this->mpdf->WriteFixedPosHTML("<span style=' font-size: 12px'><strong>Central Telefonico: </strong> 203-1300</span>", 15, 27, 210, 130);
    $this->mpdf->WriteFixedPosHTML("<span style=' font-size: 12px'><strong>Email: </strong> efacturacion@quokka.com</span>", 15, 32, 210, 130);
    $this->mpdf->WriteFixedPosHTML("<span style=' font-size: 12px'><strong>Direccion:</strong> <span style='font-size: 10px'>{$datoEmpresa['direccion']}</span></span>", 15, 37, 120, 130);

    $rowHTML = '';
    $rowHTMLTERT = '';
    $conradorRow = 1;
    foreach ($listaProductos as $itemProd) {
      $rowHTML = "
            <tr>
                <td  style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>$conradorRow</td>
                <td  style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>{$itemProd['id_producto']}</td>
                <td  style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>{$itemProd['detalles']}</td>
                <td  style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>{$itemProd['unidad']}</td>
                <td  style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-right: 1px solid #363636;'>{$itemProd['cantidad']}</td>
            </tr>
            ";
      $conradorRow++;
    }

    $html = "<div style='width: 1000%;padding-top: 110px; overflow: hidden;clear: both;'>
        <div style='width: 100%;border: 1px solid black'>
            <table style='width:100%'>
                <tr style='background-color: #cbcbcb'>
                    <td colspan='2' style='color: black; font-size: 14px; font-weight: bold'>DESTINATARIO</td>
                </tr>
              <tr>
                <td style=' font-size: 11px;text-align: left'><strong>Razón Social: </strong>{$resultC['datos']}</td>
                <td style=' font-size: 11px;'><strong>RUC: </strong>$numDoc</td>
              </tr>
              <tr>
                <td colspan='2' style=' font-size: 11px;text-align: left'><strong>Dirección: </strong> {$datosGuia['dir_llegada']}</td> 
              </tr>
            </table> 
        </div>
        <br>
        <div style='width: 100%;border: 1px solid black'>
            <table style='width:100%'>
                <tr style='background-color: #cbcbcb'>
                    <td colspan='2' style='color: black; font-size: 14px; font-weight: bold'>ENVIO</td>
                </tr>
              <tr>
                <td style=' font-size: 11px;text-align: left'><strong>Fecha Emisión: </strong>$fechaEmision</td>
                <td style=' font-size: 11px;'><strong>Fecha Inicio de Traslado: </strong>$fechaEmision</td>
              </tr>
              <tr>
                <td style=' font-size: 11px;text-align: left'><strong>Motivo Traslado: </strong>VENTAÚX</td>
                <td style=' font-size: 11px;'><strong>Modalidad de Transporte: </strong>{$datosGuia['tipo_transporte']}</td>
              </tr>
              <tr>
                <td style=' font-size: 11px;text-align: left'><strong>Peso Bruto Total (KGM): </strong>{$datosGuia['peso']}</td>
                <td style=' font-size: 11px;'><strong>Número de Bultos: </strong>{$datosGuia['nro_bultos']}</td>
              </tr>
              <tr>
                <td style=' font-size: 11px;text-align: left'><strong>P. Partida: </strong>{$datoEmpresa['direccion']}</td>
                <td style=' font-size: 11px;'><strong>P. Llegada: </strong>{$datosGuia['dir_llegada']}</td>
              </tr>
              
            </table> 
        </div>
        <br>
        <div style='width: 100%;border: 1px solid black'>
            <table style='width:100%'>
                <tr style='background-color: #cbcbcb'>
                    <td colspan='2' style='color: black; font-size: 14px; font-weight: bold'>TRANSPORTE</td>
                </tr>
              <tr>
                <td style=' font-size: 11px;text-align: left'><strong>Razón Social: </strong>{$datosGuia['razon_transporte']}</td>
                <td style=' font-size: 11px;'><strong>RUC: </strong>{$datosGuia['ruc_transporte']}</td>
              </tr>
              <tr>
                <td style=' font-size: 11px;text-align: left'><strong>Vehiculo: </strong>{$datosGuia['vehiculo']}</td>
                <td style=' font-size: 11px;'><strong>Conductor: </strong>{$datosGuia['chofer_brevete']}</td>
              </tr>
            </table> 
        </div>
        
        <div style='width: 100%; padding-top: 20px;'>
        <table style='width:100%;border-bottom: 1px solid #363636;border-collapse: collapse;'>
            <tr style='border-bottom: 1px solid #363636;border-collapse: collapse;'>
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>ITEM</strong></td>
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>CODIGO</strong></td>
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>DESCRIPCION</strong></td>
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>UNIDAD</strong></td> 
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>CANTIDAD</strong></td>
            
          </tr>
          $rowHTML
          $rowHTMLTERT
              <tr>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-bottom: 1px solid #363636;color: white'>.</td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-bottom: 1px solid #363636;'> </td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-bottom: 1px solid #363636;'> </td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-bottom: 1px solid #363636;'> </td> 
                
                
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-right: 1px solid #363636;border-bottom: 1px solid #363636;'> </td>
              </tr>
         
        
        </table>
        </div>
        
        ";
    $this->mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
    $this->mpdf->Output();
  }
  public function comprobanteVenta($venta)
  {

    $listaProd1 = $this->conexion->query("SELECT productos_ventas.*,p.descripcion FROM productos_ventas join productos p on p.id_producto = productos_ventas.id_producto WHERE id_venta=" . $venta);
    $listaProd2 = $this->conexion->query("SELECT * FROM ventas_servicios WHERE id_venta=" . $venta);
    $ventaSunat = $this->conexion->query("SELECT * FROM ventas_sunat WHERE id_venta=" . $venta)->fetch_assoc();

    $sql = "select * from ventas where id_venta=" . $venta;
    $datoVenta = $this->conexion->query($sql)->fetch_assoc();
    $datoEmpresa = $this->conexion->query("select * from empresas where id_empresa=" . $_SESSION['id_empresa'])->fetch_assoc();

    $S_N = $datoVenta['serie'] . '-' . Tools::numeroParaDocumento($datoVenta['numero'], 6);
    $tipoDocNom = $datoVenta['id_tido'] == 1 ? 'BOLETA' : 'FACTURA';
    $resultC = $this->conexion->query("select * from clientes where id_cliente = " . $datoVenta['id_cliente'])->fetch_assoc();
    $dataDocumento = strlen($resultC['documento']) == 8 ? "DNI" : strlen($resultC['documento'] == 11 ? 'RUC' : '');
    $fecha_emision = Tools::formatoFechaVisual($datoVenta['fecha']);

    $formatter = new NumeroALetras;

    $dataContQR = $ventaSunat['qr_data'] ? $ventaSunat['qr_data'] : '';
    $qrCode = new QrCode($dataContQR);
    $qrCode->setSize(150);
    $image = $qrCode->writeString(); //Salida en formato de texto
    $imageData = base64_encode($image);
    $qrImage = '<img style="width: 130px;" src="data:image/png;base64,' . $imageData . '">';

    $htmlDOM = '';
    $totalLetras = 'SOLES';

    $totalOpGratuita = 0;
    $totalOpExonerada = 0;
    $totalOpinafec = 0;
    $totalOpgravado = 0;
    $totalDescuento = 0;
    $totalOpinafecta = 0;
    $SC = 0;
    $percepcion = 0;
    $total = 0;
    $contador = 1;
    $igv = 0;

    $rowHTML = '';
    $rowHTMLTERT = '';

    foreach ($listaProd1 as $prod) {

      $precio =  $prod['precio'];
      $importe = $precio * $prod['cantidad'];
      $subtotal = $subtotal + $importe;
      $total += $importe;
      $tempDescuento = 0;
      $importe -= $tempDescuento;
      $totalDescuento += $tempDescuento;

      $precio = number_format($precio, 2, '.', ',');
      $importe = number_format($importe, 2, '.', ',');
      $tempDescuento = number_format($tempDescuento, 2, '.', ',');

      $rowHTML = $rowHTML . "
              <tr>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>$contador</td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>{$prod['cantidad']}</td>
                <td class='' style=' font-size: 11px; text-align: left;border-left: 1px solid #363636;'>{$prod['descripcion']}</td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>$precio</td>
                 
                
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-right: 1px solid #363636;'>$importe</td>
              </tr>
            ";
      $contador++;
    }
    foreach ($listaProd2 as $prod) {

      $precio =  $prod['monto'];
      $importe = $precio * $prod['cantidad'];
      $subtotal = $subtotal + $importe;
      $total += $importe;
      $tempDescuento = 0;
      $importe -= $tempDescuento;
      $totalDescuento += $tempDescuento;

      $precio = number_format($precio, 2, '.', ',');
      $importe = number_format($importe, 2, '.', ',');
      $tempDescuento = number_format($tempDescuento, 2, '.', ',');

      $rowHTML = $rowHTML . "
              <tr>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>$contador</td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>{$prod['cantidad']}</td>
                <td class='' style=' font-size: 11px; text-align: left;border-left: 1px solid #363636;'>{$prod['descripcion']}</td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;'>$precio</td>
                
                
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-right: 1px solid #363636;'>$importe</td>
              </tr>
            ";
      $contador++;
    }
    $cntRowEE = 37;
    $rowHTMLTERT = "";
    for ($tert = 0; $tert < $cntRowEE - $contador; $tert++) {
      $rowHTMLTERT = $rowHTMLTERT . " <tr>
        <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636; color: white'>.</td>
        <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636; '> </td>
        <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636; '> </td> 
        <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636; '> </td>
        
        
        <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-right: 1px solid #363636;'> </td>
      </tr>";
    }

    $totalLetras =   $formatter->toInvoice(number_format($total, 2, '.', ''), 2, 'SOLES');

    $htmlCuadroHead = "<div style=' width: 34%;text-align: center; background-color: #ffffff ; float: right;'>

            <div style='width: 100%; height: 100px; border: 2px solid #1e1e1e' class=''>
            <div style='margin-top:10px'></div>
            <span>RUC: {$datoEmpresa['ruc']}</span><br>
            <div style='margin-top: 10px'></div>
            <span><strong>$tipoDocNom ELECTRONICA</strong></span><br>
            <div style='margin-top: 10px'></div>
            <span>Nro. $S_N </span>
            </div>
            </div>
            </div>";

    $this->mpdf->WriteFixedPosHTML("<img style='max-width: 300px;max-height: 85px' src='" . URL::to('public/img/logo.png') . "'>", 15, 5, 150, 120);
    $this->mpdf->WriteFixedPosHTML($htmlCuadroHead, 0, 5, 195, 130);
    $this->mpdf->WriteFixedPosHTML("<span style=' font-size: 12px'><strong>Central Telefonico: </strong> 203-1300</span>", 15, 27, 210, 130);
    $this->mpdf->WriteFixedPosHTML("<span style=' font-size: 12px'><strong>Email: </strong> efacturacion@quokka.com</span>", 15, 32, 210, 130);
    $this->mpdf->WriteFixedPosHTML("<span style=' font-size: 12px'><strong>Direccion:</strong> <span style='font-size: 10px'>{$datoEmpresa['direccion']}</span></span>", 15, 37, 120, 130);



    $totalOpGratuita = number_format($totalOpGratuita, 2, '.', ',');
    $totalOpExonerada = number_format($totalOpExonerada, 2, '.', ',');
    $totalOpinafec = number_format($totalOpinafec, 2, '.', ',');
    $totalOpgravado = number_format($totalOpgravado, 2, '.', ',');
    $totalDescuento = number_format($totalDescuento, 2, '.', ',');
    $totalOpinafecta = number_format($totalOpinafecta, 2, '.', ',');
    $SC = number_format($SC, 2, '.', ',');
    $percepcion = number_format($percepcion, 2, '.', ',');
    $total = number_format($total, 2, '.', ',');


    $html = "<div style='width: 1000%;padding-top: 110px; overflow: hidden;clear: both;'>
        <div style='width: 100%;border: 1px solid black'>
        <div style='width: 55%; float: left; '>
        
        <table style='width:100%'>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>$dataDocumento:</strong></td>
            <td style=' font-size: 11px;'>{$resultC['documento']}</td>
          </tr>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>CLIENTE:</strong></td>
            <td style=' font-size: 11px;'>{$resultC['datos']}</td>
          </tr>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>DIRECCION:</strong></td>
            <td style=' font-size: 11px;'>{$resultC['direccion']}</td>
          </tr>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>NRO GUÍA:</strong></td>
            <td style=' font-size: 11px;'></td>
          </tr>
        </table>
        </div>
        <div style='width: 45%; float: left'>
        <table style='width:100%'>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>FECHA EMISIÓN:</strong></td>
            <td style=' font-size: 11px;'>$fecha_emision</td>
          </tr>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>TIPO DE PAGO:</strong></td>
            <td style=' font-size: 11px;'></td>
          </tr>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>VENDEDOR:</strong></td>
            <td style=' font-size: 11px;'></td>
          </tr>
           <tr>
            <td style=' font-size: 11px;text-align: left'><strong>MONEDA:</strong></td>
            <td style=' font-size: 11px;'>SOlES</td>
          </tr>
        </table>
        </div>
        </div>
        
        
        </div>
        
        <div style='width: 100%; padding-top: 20px;'>
        <table style='width:100%;border-bottom: 1px solid #363636;border-collapse: collapse;'>
            <tr style='border-bottom: 1px solid #363636;border-collapse: collapse;'>
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>ITEM</strong></td>
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>CANT</strong></td>
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>DESCRIPCION</strong></td>
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>PRECIO U.</strong></td> 
            <td style=' font-size: 12px;text-align: center; color: #000000;border: 1px solid #363636;border-collapse: collapse;'><strong>IMPORTE</strong></td>
            
          </tr>
          $rowHTML
          $rowHTMLTERT
              <tr>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-bottom: 1px solid #363636;color: white'>.</td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-bottom: 1px solid #363636;'> </td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-bottom: 1px solid #363636;'> </td>
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-bottom: 1px solid #363636;'> </td> 
                
                
                <td class='' style=' font-size: 11px; text-align: center;border-left: 1px solid #363636;border-right: 1px solid #363636;border-bottom: 1px solid #363636;'> </td>
              </tr>
         
        
        </table>
        </div>
        
        ";
    $this->mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
    $this->mpdf->SetHTMLFooter("
        
        <div style='height: 10px;width: 100%; padding-bottom: 0px;font-size: 10px;border: 1px solid black;'>. SON: | $totalLetras</div>
        
        
        <div style='width: 100%; height: 10px;margin-top: 3px;'>
        <div style='float: left; width: 20%;height: 10px '>
        $qrImage
        
        <div style='position: absolute; left: 80px; top: 90px;'></div>
        
        </div>
         <div style='width: 50%; padding-bottom: 5px;font-size: 12px; float: left; padding-top: 10px;'>
            <div style='width: 100%'>Observaciones:</div>
            <div style='width: 95%; border: 1px solid black; padding: 3px; font-size: 10px;height: 90px '></div>
         </div>
         <div style='width: 30%;'>
         <table style='width: 100%;border-top: 1px solid #363636;border-bottom: 1px solid #363636;border-right: 1px solid #363636;border-collapse: collapse;'>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total Op. Gratuita</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$totalOpGratuita</td>
          </tr>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total Op. Exonerada:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$totalOpExonerada</td>
          </tr>
           <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total Op. Inafecta</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$totalOpinafec</td>
          </tr>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total Op. Gravado:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$subtotal</td>
          </tr>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total Descuento:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$totalDescuento</td>
          </tr>
          ¿
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total Op. Inafecta</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$totalOpinafecta</td>
          </tr>
          
          
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>SC:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$SC</td>
          </tr>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>IGV:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$igv</td>
          </tr>
           <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Importe Total:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$total</td>
          </tr>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Percepción:</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$percepcion</td>
          </tr>
          <tr>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px; text-align: right'>Total a Pagar</td>
            <td style='border-left: 1px solid #363636;border-collapse: collapse; font-size: 12px;  text-align: right' >$total</td>
          </tr>
          
        </table>
            </div>
        </div> 
        ");
    /*$this->mpdf->WriteHTML($htmlDOM,\Mpdf\HTMLParserMode::HTML_BODY);*/
    $this->mpdf->Output();
  }
  public function imprimirvoucher($id)
  {
    $this->venta->setIdVenta($id);

    /* echo "<pre>"; */
    $this->mpdf = $mpdf = new \Mpdf\Mpdf([
      'margin_top' => 15,
      'margin_left' => 4,
      'margin_right' => 4,
      'mode' => 'c' , 'format' => [80,220]
    ]);
   /*  $this->$mpdf->setAutoTopMargin = 'stretch';
    $this->$mpdf->setAutoBottomMargin = 'stretch'; */
   /*  $this->mPDF->page   = 0;
    $this->mPDF->state  = 0;
    unset($this->mPDF->pages[0]); */
    
    // The $p needs to be passed by reference
  /*   $p = 'P';
    $this->mPDF->_setPageSize(array(56, $this->mPDF->y), $p); */

    $this->venta->setIdVenta($id);
    $save =  $this->venta->verDetalle2();
    $data = ($save['data']);
    $detalles = ($save['data']['detalles']);
    /*   echo "<pre>";
    var_dump($data['datos']);
    echo "</pre>"; */
    $datos = " <h4 style='text-align:center';>Detalle Productos en venta Nº " . $data['id_venta'] . "</h4>
    <hr>
    <h6 style='margin:6px'>Fecha:  <span style='font-weight:normal'>" . $data['fecha'] . "</h6>
    <h6 style='margin:6px'>Documento:  <span style='font-weight:normal'>" . $data['documento'] . "</h6>
    <h6 style='margin:6px'>Cliente:  <span style='font-weight:normal'>" . $data['datos'] . "</h6>
    <h6 style='margin:6px'>Total:  <span style='font-weight:normal'>" . $data['total'] . "</h6>
    <h5 style='margin-bottom:6px;text-align:center'><span style='font-weight:normal'>-------------------------Productos-------------------------</h5>
    ";
    $tabla .= $datos;
    $tabla .= "<table class='table' >
    <th>
      <tr>
        <td style='text-align:center;font-weight:bold;border-bottom: .5px solid black; padding: 5px;'>Cant.</td>
        <td style='text-align:center;font-weight:bold;border-bottom: .5px solid black; padding: 5px;'>Producto</td>
        <td style='text-align:center;font-weight:bold;border-bottom: .5px solid black; padding: 5px;'>Precio</td>
        <td style='text-align:center;font-weight:bold;border-bottom: .5px solid black; padding: 5px;'>Parcial</td>
        <td style='text-align:center;font-weight:bold;border-bottom: .5px solid black; padding: 5px;'>Utilidad</td>
      <tr>
    </th>";

    foreach ($detalles as $dataRecord) {
      $tabla .= "
      <div style='page-break-after: always;'>&nbsp;
              <h6>Fecha:  <span style='font-weight:normal'>=========Productos========= </h6>
                  <th style='text-align:center;margin-bottom:20px;'>
                     <tr style='text-align:center;margin-bottom:20px;'>
                       <td style='text-align:center;border-bottom: .5px solid black; padding: 5px;'>" . (float)$dataRecord['cantidad'] . "</td>
                       <td style='border-bottom: .5px solid black; padding: 5px;'>" . $dataRecord['descripcion'] . "</td>
                       <td style='text-align:center;border-bottom: .5px solid black; padding: 5px;'>" . number_format($dataRecord['precio'], 2, '.', ' ') . "</td>
                       <td style='text-align:center;border-bottom: .5px solid black; padding: 5px;'>" . $dataRecord['precio'] * $dataRecord['cantidad'] . "</td>
                       <td style='text-align:center;border-bottom: .5px solid black; padding: 5px;'>" . $dataRecord['precio'] * $dataRecord['cantidad'] . "</td>
                      </tr>               
                  </th>
    </div>";
    }
    /* while ($fila = $result2->fetch_assoc()){
      $tabla .="<tr>
                <td>".(float)$fila['cantidad']."</td>
                <td>".$fila['cantidad']."</td>
                <td>".number_format((float)$fila['precio'], 2, '.', '')."</td>
                <td>".$fila['cantidad']."</td>
                <td>".$fila['cantidad']."</td>
               
              </tr>";
    }  */
    $tfoot = "  
    <th  style=' margin-top: 25px;' >
      <tfooter style=' margin-top: 25px;'border-spacing: 10px;''>
          <tr style=' margin-top: 25px;'>
            <td></td>
            <td style=' margin-top: 25px;text-align:center;font-weight:bold;'>Total</td>
            <td style=' margin-top: 25px;'></td>
            <td style=' margin-top: 25px;'></td>
            <td style=' margin-top: 25px;text-align:center;'>" . $data['total'] . "</td>
          </tr>
      </tfooter>
   </th>";
    $tabla .= $tfoot;
    $tabla .= "</table>";
    $this->mpdf->WriteHTML($tabla);
    $this->mpdf->Output();
  }
}
