<?php



$conexion = (new Conexion())->getConexion();

$empresa = $conexion->query("select * from empresa  where empresa_id=1")->fetch_assoc();
/* $compraCurso = $conexion->query("SELECT * FROM correos WHERE correo_id=2")->fetch_assoc(); */

$idComCurso = 1;

if (isset($compraCurso)) {
    $idComCurso = $compraCurso;
}

$sql = "select cc.*,c.nombre as 'curso_nombre' from compra_curso cc join cursos c on c.curso_id = cc.id_curso where cc.compra_id='$idComCurso'";

$compra = $conexion->query($sql)->fetch_assoc();

$sunatInfo = $conexion->query("select * from ventas_sunat
    where tipo_asig='1' and id_asig='$idComCurso' ")->fetch_assoc();

//Tools::prettyPrint(QRcode::png("ssds"));

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Demystifying Email Design</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <style type="">
        .btn.btn-green {
            background: #00408c;
            border-color: #00408c;
            color: #ffffff;
            margin: 0 28px;
            border-radius: 50px;
            font-size: 16px;
            padding: 8px 35px;
            line-height: 1.8em;
            cursor: pointer;
        }

        .btn.btn-green {
            background: #00408c;
            border-color: #00408c;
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
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="600">
        <tr>
            <td style="font-size: 0; line-height: 0;" height="10">&nbsp;</td>
        </tr>
        <td align="center" bgcolor="#00408c" style="padding: 40px 0 30px 0;">

            <img src="<?= URL::to('/public/assets/images/logo4.png') ?>" width="300" style="display: block; max-width: 166px;" />
        </td>
        <tr>
            <td bgcolor="#ffffff" style="padding: 40px 30px 40px 30px;">

                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td style="text-align: center; color: black">
                            <h2><strong>Te saluda InValor</strong></h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 0; line-height: 0;" height="10">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style=" color: black">
                            Gracias por tu compra del curso: <strong>${@usuarioCompra}</strong>
                        </td>
                    </tr>
                    <tr>

                    </tr>
                    <tr>

                        <td style="text-align: center;color: #ffffff">
                            ${@plataforma}
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;<br></td>
                    </tr>
                    <tr>
                        <td style="padding: 20px 0 30px 0; color: black">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td colspan="5" style="text-align: center;">
                                        ${@tipoCompra} - Electronica<br>
                                        <strong>${@numeroSerie}</strong>
                                        <br>
                                        <br>
                                    </td>
                                </tr>
                                <tr>
                                    <th>#</th>
                                    <th>Descripcion</th>
                                    <th>CNT</th>
                                    <th>Precio</th>
                                    <th>Impor.</th>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">1</td>
                                    <td style="text-align: center;">${@nombreCurso}</td>
                                    <td style="text-align: center;">1</td>
                                    <td style="text-align: center;">${@precioCurso}</td>
                                    <td style="text-align: center;">${@precioCurso}</td>

                                </tr>
                                <tr>

                                    <th colspan="4" style="text-align: right;">Total</th>
                                    <td style="text-align: center;">${@precioCurso}</td>
                                </tr>

                                <tr>
                                    <td colspan="5" style="text-align: center;">
                                        ${@generarQR}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 20px 0 0 0; color: black">

                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor="#00c1e2" style="padding: 30px 30px 30px 30px;">
                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td width="75%">

                            &reg; In Valor. <br />

                            Inscríbete y usa nuestros servicios

                        </td>
                        <td align="right">
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>