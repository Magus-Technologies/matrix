<?php


require_once 'utils/lib/exel/vendor/autoload.php';

class GenerarReporte extends Controller
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->getConexion();
    }

    public function generarExcel($id)
    {




        /* return $tabla; */

        /*   $nombre_exel = date("Y") . date("m") . date("d") . "reporte_suscritos.xlsx";

        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Html();
        $spreadsheet = $reader->loadFromString($tabla);
        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, "Xlsx");


        $writer->save($nombre_exel); */

      /*   $explode = explode('/', $_GET['uri']); */
        $explodeFecha = explode('-', $id);
        $anio =  $explodeFecha[0];
        $mes =  $explodeFecha[1];
        $sql = 'SELECT *,CASE
        WHEN v1.cnt_pv > 0 THEN "VENTA DE MERCADERIA"
        ELSE "VENTA DE SERVICIO"
        END GLOSA
        FROM
        (SELECT v.id_venta,v.igv,v.estado,ds.abreviatura,CONCAT(v.serie , "-" ,LPAD(v.numero,8,0)) AS documento, 
            v.fecha_emision,v.fecha_vencimiento,
            IF(ISNULL(c.documento), "", c.documento) AS codigocliente,IF(ISNULL(c.datos), "", c.datos) AS datos,
            IF(v.enviado_sunat = 1, "Si", "No") AS enviado,v.total,
            IF(ISNULL(gr.serie) ,"",CONCAT(gr.serie , "-" ,LPAD(v.numero,8,0))) AS guia,
            (
        SELECT COUNT(*) FROM productos_ventas pv WHERE pv.id_venta= v.id_venta
        ) cnt_pv,
        (SELECT COUNT(*) FROM ventas_servicios vs WHERE vs.id_venta= v.id_venta) cnt_sv
            FROM ventas AS v 
            JOIN documentos_sunat AS ds
            ON ds.id_tido=v.id_tido
            LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
            LEFT JOIN guia_remision AS gr ON gr.id_venta=v.id_venta
            WHERE YEAR(v.fecha_emision) ='.$anio.' AND MONTH(v.fecha_emision) = '.$mes.' AND v.id_empresa='.$_SESSION['id_empresa'].')v1' ;

        $result = $this->conexion->query($sql);
        $tabla = '';
            $tbody = '';
            foreach ($result as $fila) {
                $igv = $fila['total'] / ($fila['igv'] + 1) * $fila['igv'];
                $totalOpgravado =  $fila['total'] - $igv;
                $igv = number_format($igv, 2, '.', ',');
                $totalOpgravado = number_format($totalOpgravado, 2, '.', ',');
                //Tools::prettyPrint($fila);
                //die();
                $estadoSunate='';
                if ($fila['estado']==1){
                    if ($fila['enviado']=='Si'){
                        $estadoSunate='Enviado';
                    }else{
                        $estadoSunate='Pendiente';
                    }
                }elseif ($fila['estado']==2){
                    $estadoSunate='Anulado';
                }

                $tbody .= '
            <tr>
                <td>' . $fila['id_venta'] . '</td>            
                <td>' . $fila['abreviatura'] . '</td>            
                <td>' . $fila['documento'] . '</td>            
                <td>' . $fila['fecha_emision'] . '</td>            
                <td>' . $fila['fecha_vencimiento'] . '</td>            
                <td style="text-align:center">' . $fila['codigocliente'] . '</td>            
                <td>' . $fila['datos'] . '</td>            
                <td>' . $fila['enviado'] . '</td>            
                <td>' . $estadoSunate. '</td>            
                <td>S</td>            
                <td>' .$totalOpgravado . '</td>            
                <td>' .$igv . '</td>            
                <td>' .number_format( $fila['total'],2,'.',',') . '</td>            
                <td>' . $fila['total'] . '</td>            
                <td>' . $fila['GLOSA'] . '</td>            
                      
                <td>' . $fila['total'] . '</td>             
                <td>E</td>             
                <td>' . $fila['guia'] . '</td>             
                <td>Oficina</td>             
                <td>' . $fila['fecha_emision'] . '</td>             
                <td>' . $fila['fecha_emision'] . '</td>             
                <td>admin</td>             
                <td></td>             
                <td></td>             
                <td></td>             
            </tr>';
            }

            $tabla .= "
        <table>
            <tr>
                    <th style='background-color: #90BFEB;width:10px'>Nº Registro</th>
                    <th style='background-color: #90BFEB;width:10px'>Tipo Doc.</th>
                    <th style='background-color: #90BFEB;width:15px'>Documento</th>
                    <th style='background-color: #90BFEB;width:15px'>Fecha Registro</th>
                    <th style='background-color: #90BFEB;width:15px'>F. Vencimiento</th>
                    <th style='background-color: #90BFEB;width:16px;text-align:center'>Codigo Cliente</th>
                    <th style='background-color: #90BFEB;width:85px'>Nombre Cliente</th>
                    <th style='background-color: #90BFEB;width:7px'>Sunat</th>
                    <th style='background-color: #90BFEB;width:7px'>Sunat Estado</th>
                    <th style='background-color: #90BFEB;width:7px'>Moneda</th>
                    <th style='background-color: #90BFEB;width:8px'>Sub Total</th>
                    <th style='background-color: #90BFEB;width:8px'>IGV</th>
                    <th style='background-color: #90BFEB;width:8px'>Total</th>
                    <th style='background-color: #90BFEB;width:8px'>Saldo</th>
                    <th style='background-color: #90BFEB;width:22px'>Glosa</th>
                    <th style='background-color: #90BFEB;width:8px'>Total Convertido</th>
                    <th style='background-color: #90BFEB;width:5px'>E</th>
                    <th style='background-color: #90BFEB;width:14px'>Con Guía</th>
                    <th style='background-color: #90BFEB;width:10px'>Vendedor</th>
                    <th style='background-color: #90BFEB;width:12px'>Orden Compra</th>
                    <th style='background-color: #90BFEB;width:12px'>Fecha Crea.</th>
                    <th style='background-color: #90BFEB;width:10px'>Usuario Crea.</th>
                    <th style='background-color: #90BFEB;width:10px'>Fecha Act.</th>
                    <th style='background-color: #90BFEB;width:10px'>Usuario Act.</th>
                    <th style='background-color: #90BFEB;width:10px'>Historial</th>
            </tr>
            <tbody>
                ".$tbody."
            </tbody>
        </table>";

           
        

        /*   return ($arrayRes);  */
        $nombre_exel = "Venta de " .$anio."-".$mes. ".xlsx";
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Html();
        $spreadsheet = $reader->loadFromString($tabla);
        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, "Xlsx");


        $writer->save($nombre_exel);
        header('Location: ' . URL::to($nombre_exel));
    }
}
