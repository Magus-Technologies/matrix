<?php
require_once 'utils/lib/mpdf/vendor/autoload.php';
require_once 'utils/lib/vendor/autoload.php';

require 'vendor/autoload.php';
use Luecano\NumeroALetras\NumeroALetras;

require_once "utils/lib/mpdf/vendor/autoload.php";

function fecha_tabla($date)
{
    $fecha = new DateTime("$date");
    $to_format = 'd/m/Y';
    return $fecha->format($to_format);
}
function zerofill($valor, $longitud)
{
    $res = str_pad($valor, $longitud, '0', STR_PAD_LEFT);
    return $res;
}
class ReporteController extends Controller
{
  private $mpdf;
  private $conexion;

  public function __construct()
  {
    $this->mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'A4']);
    $this->conexion = (new Conexion())->getConexion();
  }

    public function generarTextLibroVentas(){
        $anio = $_POST["anio"];
        $mes = $_POST["mes"];


        $periodo=$anio.$mes;

        $empresa = $this->conexion->query("select * from empresa where empresa_id='1'")->fetch_assoc();

        $sql = "select *
        from view_facturacion 
        where  concat(year(fecha), LPAD(month(fecha), 2, 0)) = '$periodo' 
        order by fecha asc,  numero asc";


        $a_ventas = $this->conexion->query($sql);

        $contar = 0;

        $file_txt = "LE" . $empresa["ruc"] . $periodo . "00140100001111.txt";

        $contenido='';

        foreach ($a_ventas as $value) {
            $contar++;

            $fecha_doc = $value['fecha'];
            $date = new DateTime($fecha_doc);
            $formato_fecha_doc = $date->format('Ymd');
            // echo "<br>" . $formato_fecha_doc;
            $fecha_periodo = $periodo . "00";
            //echo "<br>" . $fecha_periodo;
            if ($formato_fecha_doc < $fecha_periodo) {
                $estado = 6;
            } else {
                $estado = 1;
            }

            $documento_proveedor = $value['documento'];
            if (strlen($documento_proveedor) == 11) {
                $tipo_doc_proveedor = 6;
            }
            if (strlen($documento_proveedor) == 8) {
                $tipo_doc_proveedor = 1;
            }
            if (strlen($documento_proveedor) < 8) {
                $tipo_doc_proveedor = 0;
            }

            $fecha_amarre = "";
            $doc_amarre = "";
            $serie_amarre = "";
            $numero_amarre = "";


            $moneda = "PEN";
            $sql = "select * 
        from documentos_sunat 
        where doc_sunat_id = '{$value['id_tido']}'";
            $fila = $this->conexion->query($sql)->fetch_assoc();



            $serie_doc = $value['serie'];
            $cod_sunat = $fila['cod_sunat'];
            $serie_doc =str_pad($value['serie'], 4, '0', STR_PAD_LEFT);

            $monto_total_soles = $value['precio'] * 1;
            $base = $monto_total_soles / 1.18;
            $igv = $base * 0.18;

            $contenido .= $periodo . "00|" .
                str_pad($value['id_c'], 4, '0', STR_PAD_LEFT) . "|" .
                "M" .str_pad($contar, 3, '0', STR_PAD_LEFT) ."|" .
                fecha_tabla($value['fecha']) . "|" .
                "|" .
                zerofill($cod_sunat, 2) . "|" .
                strtoupper($serie_doc) . "|" .
                zerofill($value['numero'], 4) . "|" .
                "|" .
                $tipo_doc_proveedor . "|" .
                $documento_proveedor . "|" .
                utf8_decode($value['nombre_rs']) . "|" .
                "|" .
                number_format($base, 2, ".", "") . "|" .
                "0.00|" .
                number_format($igv, 2, ".", "") . "|" .
                "0.00|" .
                "0.00|" .
                "0.00|" .
                "0.00|" .
                "0.00|" .
                "0.00|" .
                "0.00|" .
                "0.00|" .
                number_format($monto_total_soles, 2, ".", "") . "|" .
                $moneda . "|" .
                "1.000" .
                "|" . $fecha_amarre .
                "|" . $doc_amarre .
                "|" . $serie_amarre .
                "|" . $numero_amarre .
                "|" .
                "|" .
                "|" .
                "|" .
                $estado . "|".PHP_EOL;

        }



        $file = fopen("file/temp/".$file_txt, "w");

        fwrite($file, $contenido);

        fclose($file);

        return json_encode(["file"=>$file_txt]);

    }

  public function reporteVentas($periodo){
      $empresa = $this->conexion->query("select * from empresa
        where empresa_id = '1'")->fetch_assoc();

      $sql = "select *
        from view_facturacion 
        where  concat(year(fecha), LPAD(month(fecha), 2, 0)) = '$periodo' 
        order by fecha asc,  numero asc";


      $a_ventas = $this->conexion->query($sql);
      $item = 1;
      $suma_total = 0;
      $rowHmtl ="";
      foreach ($a_ventas  as $fila){
          $total= 0;
          $cliente = "          **** DOCUMENTO ANULADO **** ";
          if ($fila['estado'] == 1) {
              $total = $fila['precio'];
              $cliente = $fila['documento'] . " | " . utf8_decode($fila['nombre_rs']);
          }
          $suma_total+= $total;
          $codigo = $periodo .str_pad($item, 3, '0', STR_PAD_LEFT);

          $documento_venta = /*$fila['abreviatura'] . " | " .*/ $fila['serie'] . " - " .str_pad($fila['numero'], 3, '0', STR_PAD_LEFT);

          $subtotal =  number_format($total / 1.18, 2);
          $igv = number_format($total / 1.18 * 0.18, 2);
          $total = number_format($total, 2);
          $cliente = utf8_encode($cliente);
          $rowHmtl .="<tr>
                        <td style='font-size: 9px'>$codigo</td>
                        <td style='font-size: 9px'>{$fila['fecha']}</td>
                        <td style='font-size: 9px'>$documento_venta</td>
                        <td style='font-size: 9px'>$cliente</td>
                        <td style='font-size: 9px'>$subtotal</td>
                        <td style='font-size: 9px'>$igv</td>
                        <td style='font-size: 9px'>$total</td>
                    </tr>";
      }


      $this->mpdf->WriteHTML("
        table, th, td {
          border: 1px solid black;
          border-collapse: collapse;
        }
        ",\Mpdf\HTMLParserMode::HEADER_CSS);

      $html="
         
        <div style='width: 100%; '>
            <div style='width: 100%; text-align: center;'>
                    <h2 style=''>REPORTE DE VENTAS DEL PERIODO: $periodo</h2>
            </div>
            <div style='width: 100%;'>
                <table style='width: 100%;'>
                    <tr>
                        <td>EMPRESA:</td>
                        <td>{$empresa["ruc"]} | {$empresa['razon_social']}</td>
                    </tr>
                </table>
            </div>
            
            <div style='width: 100%; margin-top:40px;'>
                <table style='width: 100%; text-align: center;' >
                    <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Fecha</th>
                        <th>Documento</th>
                        <th>Cliente</th>
                        <th>SubTotal</th>
                        <th>IGV</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                   <tbody>
                    $rowHmtl
                    </tbody>
                </table>
            </div>
            
        </div>
        ";
      $this->mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
      $this->mpdf->Output();
  }

  public function comprobanteElectronico($venta)
  {
  
    $ventemp = explode('-', $venta);
    //Tools::prettyPrint($ventemp);
    $tipoV = $ventemp[0];
    $idV = $ventemp[1];
   /*  var_dump($idV);
    die(); */
    $empresa = $this->conexion->query("select * from empresa where empresa_id='1'")->fetch_assoc();
    $datoSunat = null;
    $tipoDocNom = '';
    $S_N = '';

    $dataDocumento = '';
    $documentoCli = '';
    $nombreCli = '';
    $direccionCli = '';
    $fecha_emision = '';

    $listaProd1 = [];
    if ($tipoV == 'cc') {
      $datoSunat = $this->conexion->query("select * from ventas_sunat where tipo_asig='1' and id_asig='$idV' ")->fetch_assoc();
      $compra = $this->conexion->query("select cc.*,c.nombre from compra_curso cc 
             join cursos c on c.curso_id = cc.id_curso
            where cc.compra_id='$idV'")->fetch_assoc();

      $tipoDocNom = $compra['tipo_compra'] == '1' ? 'BOLETA' : 'FACTURA';
      $S_N = $compra['serie'] . "-" . Tools::numeroParaDocumento($compra['numero'], 5);
      if (strlen($compra['documento']) == 11) {
        $dataDocumento = 'RUC';
        $documentoCli = $compra['documento'];
      }
      $dataDocumento = 'DNI';
      $documentoCli = $compra['documento'];
      
      $nombreCli = $compra['nombre_rs'];
      $direccionCli = $compra['direccion'];
      $fecha_emision = $compra['fecha_compra'];

    /*   echo "<pre>";
      var_dump($compra);
      die(); */
      $listaProd1[] = [
        'precio' => $compra['precio'],
        'cantidad' => 1,
        'descripcion' => $compra['nombre']
      ];
    } elseif ($tipoV == 'cf') {
      $datoSunat = $this->conexion->query("select * from ventas_sunat where tipo_asig='3' and id_asig='$idV' ")->fetch_assoc();
      $factura = $this->conexion->query("select * from facturacion where facturacion_id='$idV'")->fetch_assoc();
      $tipoDocNom = $factura['id_tipo_doc'] == '1' ? 'BOLETA' : 'FACTURA';
      $S_N = $factura['serie'] . "-" . Tools::numeroParaDocumento($factura['numero'], 5);
      if (strlen($factura['documento']) == 11) {
        $dataDocumento = 'RUC';
        $documentoCli = $factura['documento'];
      }
      $dataDocumento = 'DNI';
      $documentoCli = $factura['documento'];
      

      $nombreCli = $factura['nombre_rs'];
      $direccionCli = $factura['direccion'];
      $fecha_emision = $factura['fecha'];

      $resulFD = $this->conexion->query("select * from facturacion_detalle where id_factura='$idV'");

      foreach ($resulFD as $deta) {
        $listaProd1[] = [
          'precio' => $deta['precio'],
          'cantidad' => $deta['cnt'],
          'descripcion' => $deta['detalle']
        ];
      }
    } elseif ($tipoV == 'cs') {
      $datoSunat = $this->conexion->query("select * from ventas_sunat where tipo_asig='2' and id_asig='$idV' ")->fetch_assoc();
      $compra = $this->conexion->query("select usp.*,s.nombre  from usuario_suscrip_pagos usp 
            join suscripciones s on usp.id_suscripcion = s.suscripcion_id            
where usp.sus_pagos='$idV' ")->fetch_assoc();

     /*  Tools::prettyPrint($compra);
      die(); */

       $tipoDocNom = $compra['tipo_doc'] == '1' ? 'BOLETA' : 'FACTURA';
      $S_N = $compra['serie'] . "-" . Tools::numeroParaDocumento($compra['numero'], 5);
      if (strlen($compra['documento']) == 11) {
        $dataDocumento = 'RUC';
        $documentoCli = $compra['documento'];
      }
      $dataDocumento = 'DNI';
      $documentoCli = $compra['documento'];

      $nombreCli = $compra['nombre_rs'];
      $direccionCli = $compra['direccion'];
      $fecha_emision = $compra['fecha'];

      $listaProd1[] = [
        'precio' => $compra['precio'],
        'cantidad' => 1,
        'descripcion' => $compra['nombre']
      ]; 
    }


    $formatter = new NumeroALetras;

    //$dataContQR=$ventaSunat['qr_data'];
    $dataContQR = $datoSunat['qr_data'];
    $datoVenta = $this->conexion->query("select * from ventas where id_venta = $idV")->fetch_assoc();
    $sucursal = $this->conexion->query("SELECT * FROM sucursales WHERE cod_sucursal = '{$datoVenta['sucursal']}' AND empresa_id = {$datoVenta['id_empresa']}")->fetch_assoc();
    /* $qrCode = new QrCode($dataContQR);
        $qrCode->setSize(150);
        $image= $qrCode->writeString(); */
    /*   $imageData = base64_encode($image);
        $qrImage='<img style="width: 130px;" src="data:image/png;base64,'.$imageData.'">'; */

    $htmlDOM = '';
    $totalLetras = 'SOLES';
    $subtotal = 0;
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
            <span>RUC: {$empresa['ruc']}</span><br>
            <div style='margin-top: 10px'></div>
            <span><strong>$tipoDocNom ELECTRONICA</strong></span><br>
            <div style='margin-top: 10px'></div>
            <span>Nro. $S_N </span>
            </div>
            </div>
            </div>";

    $this->mpdf->WriteFixedPosHTML("<img style='max-width: 300px;max-height: 85px' src='" . URL::to('public/img/' . (strlen($sucursal['logo']) > 0 ? $sucursal['logo'] : $empresa['logo'])) . "'>", 15, 5, 150, 120);
    $this->mpdf->WriteFixedPosHTML($htmlCuadroHead, 0, 5, 195, 130);
    $this->mpdf->WriteFixedPosHTML("<span style=' font-size: 12px'><strong>Central Telefonico: </strong> 203-1300</span>", 15, 27, 210, 130);
    $this->mpdf->WriteFixedPosHTML("<span style=' font-size: 12px'><strong>Email: </strong> efacturacion@magustechnologies.com</span>", 15, 32, 210, 130);
    $this->mpdf->WriteFixedPosHTML("<span style=' font-size: 12px'><strong>Direccion:</strong> <span style='font-size: 10px'>{$empresa['direccion']}</span></span>", 15, 37, 120, 130);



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
            <td style=' font-size: 11px;'><strong>$dataDocumento:</strong></td>
            <td style=' font-size: 11px;'>$documentoCli</td>
          </tr>
          <tr>
            <td style=' font-size: 11px;'><strong>CLIENTE:</strong></td>
            <td style=' font-size: 11px;text-align: left'>$nombreCli</td>
          </tr>
          <tr>
            <td style=' font-size: 11px;text-align: left'><strong>DIRECCION:</strong></td>
            <td style=' font-size: 11px;'>$direccionCli</td>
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
            <td style=' font-size: 11px;text-align: left'><strong>MONEDA:</strong></td>
            <td style=' font-size: 11px;'>SOLES</td>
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
        
        
        <div style='position: absolute; left: 80px; top: 90px;'></div>
        
        </div>
         <div style='width: 50%; padding-bottom: 5px;font-size: 12px; float: left; padding-top: 10px;'>
            <div style='color: #ffffff;width: 100%'>Observaciones:</div>
            <div style='width: 95%; border: 1px solid #ffffff; padding: 3px; font-size: 10px;height: 90px '></div>
         </div>
         <div style='width: 30%;'>
         <table style='width: 100%;border-top: 1px solid #363636;border-bottom: 1px solid #363636;border-right: 1px solid #363636;border-collapse: collapse;'>
       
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
}
