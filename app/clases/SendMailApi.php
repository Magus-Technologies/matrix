<?php

class SendMailApi
{

    public static function sendMensaje($emails,$asunto,$mensaje){
        $fields = array(
            'emails' => json_encode($emails),
            'mensaje' => $mensaje,
            'asunto' => $asunto,
            'host'=>HOST_SMTP,
            'port'=>PUERTO_SMTP,
            'secure'=>'tls',
            'debug'=>false,
            'user'=>USER_SMTP,
            'clave'=>CLAVE_SMTP,
            "nom_empr"=>"InValor"
            );
        $fields_string = http_build_query($fields);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, URL_SEND_EMAIL);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string );
        $data = curl_exec($ch);
        curl_close($ch);
        return $data;
    }

}