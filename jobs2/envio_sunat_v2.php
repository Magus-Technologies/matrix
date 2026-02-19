<?php
date_default_timezone_set('America/Lima');

require_once  __DIR__ ."/../utils/config.php";
require_once  __DIR__ ."/../config/Conexion.php";

$conexion=(new Conexion())->getConexion();

$sql = "SELECT e.* FROM usuarios u join empresas e on e.id_empresa = u.id_empresa group by e.id_empresa";
$result = $conexion->query($sql);

foreach ($result as $emp){
    if (file_exists(__DIR__ ."/../files/facturacion/certificados/".$emp['ruc']."-cert.pem")) {
        $id_empresa = $emp['id_empresa'];
        /**
         * facturas Enviar
         */
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, DOMINIO.'/jobs2/facturas.php?empresa='.$id_empresa);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $data = curl_exec($ch);
        curl_close($ch);
        echo $data;


        sleep(3);

        /**
         * boletas y natoas Enviar
         */
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, DOMINIO.'/jobs2/resumen_diario.php?empresa='.$id_empresa);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $data = curl_exec($ch);
        curl_close($ch);
        echo $data;

        sleep(3);

        /**
         * boletas y natoas eliminados Enviar
         */
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, DOMINIO.'/jobs2/resumen_diario_baja.php?empresa='.$id_empresa);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $data = curl_exec($ch);
        curl_close($ch);
        echo $data;

        sleep(3);

        /**
         *  natos eliminada fac  Enviar
         */
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, DOMINIO.'/jobs2/comunicacion-baja.php?empresa='.$id_empresa);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $data = curl_exec($ch);
        curl_close($ch);
        echo $data;

        sleep(3);

        /**
         *  Guias Remision  Enviar
         */
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, DOMINIO.'/jobs2/guia_remision_v2.php?empresa='.$id_empresa);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $data = curl_exec($ch);
        curl_close($ch);
        echo $data;

        sleep(3);

    }else{
        echo "\n<br>Alerta el ".$emp['ruc']." no cuenta con su sertificado digital";
    }
}