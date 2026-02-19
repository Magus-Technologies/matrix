<?php

$conexion = (new Conexion())->getConexion();

$empresa = $conexion->query("select * from empresa  where empresa_id=1")->fetch_assoc();
$registroCorreo = $conexion->query("SELECT * FROM correos WHERE correo_id=4")->fetch_assoc();
$listaCuentas = $conexion->query("select * from cuentas_bancarias");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Demystifying Email Design</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <style type="">
        .btn.btn-green {
            background: #35db97;
            border-color: #35db97;
            color: #ffffff;
            margin: 0 28px;
            border-radius: 50px;
            font-size: 16px;
            padding: 8px 35px;
            line-height: 1.8em;
            cursor: pointer;
        }

        .btn.btn-green {
            background: #35db97;
            border-color: #35db97;
            color: #ffffff;
            margin: 0 28px;
        }

        .btn.btn-rounded {
            border-radius: 50px;
        }

        .btn.btn-large {
            font-size: 16px;
            padding: 8px 35px;
            line-height: 1.8em;
        }

        .btn {
            -webkit-appearance: initial;
            overflow: hidden;
            position: -webkit-sticky;
            position: sticky;
            z-index: 2;
            display: inline-block;
            font-size: 16px;
            border: 2px solid transparent;
            letter-spacing: .5px;
            line-height: inherit;
            border-radius: 0;
            text-transform: capitalize;
            width: auto;
            font-family: 'Roboto', sans-serif;
            font-weight: bold;
            -webkit-transition: all .5s ease;
            -o-transition: all .5s ease !important;
            transition: all .5s ease !important;
        }

        .btn {
            display: inline-block;
            font-weight: 400;
            color: #212529;
            text-align: center;
            vertical-align: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            background-color: transparent;
            border: 1px solid transparent;
            padding: .375rem .75rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: .25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

    </style>
</head>

<body>
    <div style="display: none;" id="loader-menor">
        <div class="loadingio-spinner-rolling-470f67c8yf3">
            <div class="ldio-5fswx0mgej3">
                <div></div>
            </div>
        </div>
    </div>
    <?php
    $replace = str_replace('${@codigo}',  isset($codigo)?$codigo:'00000', $registroCorreo['asunto']);
    echo  $replace; ?>
</body>

</html>