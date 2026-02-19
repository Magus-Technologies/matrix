<?php

$conexion = (new Conexion())->getConexion();

$empresa = $conexion->query("select * from empresa  where empresa_id=1")->fetch_assoc();

$isValidToken=false;

$sql = "select * from usuarios where token_reset_pass='$token'";

if ($row =$conexion->query($sql)->fetch_assoc()){
    $isValidToken=true;
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>Demystifying Email Design</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/bootstrap/css/bootstrap.min.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/plugin/sweetalert2/sweetalert2.min.css')?>">
    <script src="<?=URL::to('public/assets/vendors/jquery/jquery-3.5.1.min.js')?>"></script>

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="<?=URL::to('public/js/tools.js')?>"></script>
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

        <img src="<?= URL::to('/public/assets/images/logo4.png') ?>"
             width="300" style="display: block; max-width: 166px;"/>
    </td>
    <tr>
        <td bgcolor="#ffffff" style="padding: 40px 30px 40px 30px;">
            <?php
            if ($isValidToken){ ?>
                <form id="senReser">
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
                                Restablesca su contraseña
                            </td>
                        </tr>



                        <tr>
                            <td style="padding: 20px 0 30px 0; color: black">
                                <div class="form-group">
                                    <label >Nueva Contraseña</label>
                                    <input required type="password" name="password" class="form-control" />
                                    <input type="hidden" name="token" value="<?=$token ?>"/>

                                </div>
                            </td>
                        </tr>
                        <tr>

                            <td style="text-align: center;color: #ffffff">
                                <button  style="text-decoration: none;cursor: pointer;"
                                         class="btn btn-green">Restablecer contraseña</button>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding: 20px 0 30px 0; color: black">
                                <br><br><br>
                            </td>
                        </tr>
                    </table>
                </form>
                <script>
                    $(document).ready(function(){
                        $("#senReser").submit(function (evt) {
                            evt.preventDefault();
                            $.ajax({
                                type: "POST",
                                url: '<?=URL::to('restablecer/usuario/password')?>',
                                data: $("#senReser").serialize(),
                                success: function (rest) {
                                    console.log(rest);
                                    rest = JSON.parse(rest);
                                    if (rest.res){
                                        alertExito("Contraseña Actualizada")
                                            .then(function(){
                                                location.href='<?=URL::base()?>'
                                            })
                                    }else{
                                        alertAdvertencia("No se puedo completar el procedimiento")
                                    }
                                }
                            });
                        })
                    })
                </script>
            <?php  }else{ ?>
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
                            Token no valido
                        </td>
                    </tr>





                    <tr>
                        <td style="padding: 20px 0 30px 0; color: black">
                            <br><br><br>
                        </td>
                    </tr>
                </table>
            <?php  }
            ?>

        </td>
    </tr>
    <tr>
    </tr>
</table>
</body>
</html>