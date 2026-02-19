<?php include "fragments/head-app.php" ?>
<?php

$cursosCompras = $conexion->query("SELECT * FROM view_compra_cursos WHERE id_usuario='{$_SESSION['usuario-inv']}'");
/* $suscripcionCompras = $conexion->query("SELECT * FROM view_suscritos_usuarios WHERE id_usuario='{$_SESSION['usuario-inv']}' and id_suscripcion > 1 "); */
$suscripcionCompras = $conexion->query("SELECT usp.*, s.nombre sus_nom  FROM usuario_suscrip_pagos usp
join suscripciones s on usp.id_suscripcion = s.suscripcion_id
WHERE  usp.id_usuario='{$_SESSION['usuario-inv']}' and usp.id_suscripcion > 1  ");

$miSuscripcio = $conexion->query("select us.*,s.nombre,s.periodo from usuario_suscripcion us
join suscripciones s on s.suscripcion_id = us.id_suscripcion
where us.id_usuario='{$_SESSION['usuario-inv']}' 
 and us.estado=1 ")->fetch_assoc();

$sql = "select * from usuario_culqi_suscrip where id_usuario='{$_SESSION['usuario-inv']}'";
$tempTarjeta = null;
if ($cul_info = $conexion->query($sql)->fetch_assoc()) {
    $tempTarjeta = json_decode($cul_info['cards_culqi'], true);
}

$listaPerfilInvr = $conexion->query("select * from perfil_invers");
$listaReferidos = $conexion->query("SELECT personas.*,dr.* FROM descuentos_referidos AS dr 
INNER JOIN usuarios AS usu ON dr.id_usuario_referido=usu.usuario_id
INNER JOIN personas ON  usu.id_persona=personas.persona_id WHERE dr.id_usuario_referido='{$_SESSION['usuario-inv']}' ");

$codigoReferido = $conexion->query("SELECT * FROM usuarios WHERE usuario_id = '{$_SESSION['usuario-inv']}'")->fetch_assoc();
$user_name = $codigoReferido['user_name'];
$idUsuario = $codigoReferido['usuario_id'];
$codigo_user_id = $user_name . '_' . $idUsuario;
$cambiarSus = $conexion->query("SELECT * FROM usuario_culqi_suscrip WHERE id_usuario = '{$_SESSION['usuario-inv']}'")->fetch_assoc();
$wappEmpresa = $conexion->query("SELECT * FROM empresa WHERE empresa_id= '1'")->fetch_assoc();
/* var_dump($cambiarSus);
die(); */
/* var_dump($cambiarSus);
die(); */
/* var_dump($codigo_user_id);
die(); */
/* echo "<pre>";
var_dump($codigoReferido);
die(); */

$misCuponesGene= $conexion->query("SELECT * from cupones where id_usuario_codigo='{$_SESSION['usuario-inv']}'");


?>
</head>

<body data-topbar="dark" data-layout="horizontal" data-layout-size="boxed">

    <div style="display: none" id="loader-menor">
        <div class="loadingio-spinner-rolling-470f67c8yf3">
            <div class="ldio-5fswx0mgej3">
                <div></div>
            </div>
        </div>
    </div>

    <div id="layout-wrapper">
        <!-- Header START -->
        <?php include "fragments/header.php" ?>
        <!-- Header END -->

        <!-- Side Nav START -->
        <?php include "fragments/side-nav.php" ?>
        <!-- Side Nav END -->
        <div class="main-content">


            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="page-title-box">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h6 class="page-title">DashBoard</h6>
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">DashBoard</a></li>
                                    <li hidden class="breadcrumb-item"><a href="#">Horizontal</a></li>
                                    <li hidden class="breadcrumb-item active" aria-current="page">Boxed Layout</li>
                                </ol>
                            </div>
                            <div class="col-md-4">
                                <div class="float-end d-none d-md-block">
                                    <div hidden class="dropdown">
                                        <button class="btn btn-primary  dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="mdi mdi-cog me-2"></i> Settings
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a class="dropdown-item" href="#">Action</a>
                                            <a class="dropdown-item" href="#">Another action</a>
                                            <a class="dropdown-item" href="#">Something else here</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#">Separated link</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-md-4">
                            <div class="row">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="media text-center">
                                            <div class="avatar avatar-image  m-h-10 m-r-15" style="margin: auto;">
                                                <img class="rounded-circle avatar-xl" alt="200x200" src="<?= URL::to('file/usuarios/' . $usuarios['img']) ?>">
                                            </div>
                                            <div class="m-l-20 m-r-20">
                                                <h5 class="m-b-5 font-size-18">Cambiar Foto de Perfil</h5>
                                                <p class="opacity-07 font-size-13 m-b-0">
                                                    Tamaño recomendado: <br>
                                                    400x400 Max fil size: 5MB
                                                </p>
                                            </div>
                                            <div>
                                                <input accept="image/*" style="display: none" type="file" id="file-upload-felfil">
                                                <button onclick="$('#file-upload-felfil').click()" class="btn btn-tone btn-primary">Cambiar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">

                            <div class="card">
                                <div class="card-body">

                                    <ul class="nav  nav-tabs nav-pills nav-justified" role="tablist">
                                        <li class="nav-item waves-effect waves-light">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#home-1" role="tab">
                                                <span class="d-none d-md-block">Mi Informacion</span><span class="d-block d-md-none"><i class="mdi mdi-home-variant h5"></i></span>
                                            </a>
                                        </li>
                                        <li class="nav-item waves-effect waves-light">
                                            <a class="nav-link" data-bs-toggle="tab" href="#profile-1" role="tab">
                                                <span class="d-none d-md-block">Mis Pagos</span><span class="d-block d-md-none"><i class="mdi mdi-account h5"></i></span>
                                            </a>
                                        </li>
                                        <li class="nav-item waves-effect waves-light">
                                            <a class="nav-link" data-bs-toggle="tab" href="#messages-1" role="tab">
                                                <span class="d-none d-md-block">Mi suscripcion</span><span class="d-block d-md-none"><i class="mdi mdi-email h5"></i></span>
                                            </a>
                                        </li>
                                        <li class="nav-item waves-effect waves-light">
                                            <a class="nav-link" data-bs-toggle="tab" href="#settings-1" role="tab">
                                                <span class="d-none d-md-block">Perfil Inversionista</span><span class="d-block d-md-none"><i class="mdi mdi-account-circle h5"></i></span>
                                            </a>
                                        </li>
                                        <li class="nav-item waves-effect waves-light">
                                            <a class="nav-link" data-bs-toggle="tab" href="#cupones-1" role="tab">
                                                <span class="d-none d-md-block">Referenciar</span><span class="d-block d-md-none"><i class="mdi mdi-email h5"></i></span>
                                            </a>
                                        </li>

                                    </ul>

                                    <!-- Tab panes -->


                                </div>
                            </div>

                            <div class="tab-content">
                                <div class="tab-pane active p-3" id="home-1" role="tabpanel">

                                    <div class="">
                                        <div class="card">
                                            <div class="card-body">
                                                <form id="frmUpdateInfoUsuario">
                                                    <div class="row">
                                                        <div class="form-group col-md-6">
                                                            <label class="font-weight-semibold" for="userName">Usuario:</label>
                                                            <input readonly="readonly" style="background-color:#e2e2e2" type="text" class="form-control" id="userName" placeholder="User Name" value="<?= $usuarios['user_name'] ?>">
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label class="font-weight-semibold" for="email">Email:</label>
                                                            <input readonly="readonly" style="background-color:#e2e2e2" type="email" class="form-control" id="email" placeholder="email" value="<?= $usuarios['email'] ?>">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-md-4">
                                                            <label class="font-weight-semibold">Nombres:</label>
                                                            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $usuarios['nombres'] ?>">
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label class="font-weight-semibold">Apellidos:</label>
                                                            <input type="text" class="form-control" id="apellido" name="apellido" value="<?= $usuarios['apellidos'] ?>">
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label class="font-weight-semibold" for="phoneNumber">Celular:</label>
                                                            <input type="text" class="form-control" id="phoneNumberUser" name="phoneNumberUser" value="<?= $usuarios['celular'] ?>">
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label class="font-weight-semibold" for="dob">Fecha Nacimiento:</label>
                                                            <input type="date" class="form-control" id="dobUser" name="dobUser" value="<?= $usuarios['fecha_n'] ?>">
                                                        </div>

                                                        <div class="form-group col-md-4">
                                                            <label class="font-weight-semibold">Profesión:</label>
                                                            <input type="text" class="form-control" id="profesion" name="profesion" value="<?= $usuarios['profesion'] ?>">
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label class="font-weight-semibold">Dirección:</label>
                                                            <input type="text" class="form-control" id="direccionn" name="direccion" value="<?= $usuarios['direccion'] ?>">
                                                        </div>

                                                    </div>
                                                    <button type="button" id="btnUpdateInfo" class="btn btn-primary m-2">Guardar</button>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="card">
                                            <div class="card-body">
                                                <form id="from-pass-reset">



                                                    <div class="row">
                                                        <div class="form-group col-md-12">
                                                            <h4 class="card-title">Cambiar Contraseña</h4>
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label class="font-weight-semibold" for="oldPassword">Contraseña anterior:</label>
                                                            <input name="oldPassword" required type="password" class="form-control" id="oldPassword" placeholder="Contraseña anterior">
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label class="font-weight-semibold" for="newPassword">Nueva contraseña:</label>
                                                            <input name="newPassword" required type="password" class="form-control" id="newPassword" placeholder="Nueva contraseña">
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label class="font-weight-semibold" for="confirmPassword">Confirmar contraseña:</label>
                                                            <input name="confirmPassword" required type="password" class="form-control" id="confirmPassword" placeholder="Confirmar contraseña">
                                                        </div>
                                                        <div class="form-group col-md-3 pt-3">
                                                            <button type="submit" class="btn btn-primary m-2">Guardar</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="tab-pane p-3" id="profile-1" role="tabpanel">
                                    <div class="card">
                                        <div class="card-body">
                                            <table id="tabla-pagos" class=" table-sm table text-center table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Fecha</th>
                                                        <th>Detalle</th>
                                                        <th>Monto</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    foreach ($cursosCompras as $curso) {  ?>
                                                        <tr>
                                                            <td><?= $curso['fecha_compra'] ?></td>
                                                            <td><?= $curso['curso_nombre'] ?></td>
                                                            <td><?= $curso['precio'] ?></td>
                                                            <td><button data-fac="cc-<?= $curso['compra_id'] ?>" id="idDataFact" class="btn-sm btn btn-primary"><i class="fa fa-align-justify"></i></button></td>
                                                        </tr>
                                                    <?php
                                                    }
                                                    ?>
                                                    <?php
                                                    foreach ($suscripcionCompras as $sus) {  ?>
                                                        <tr>
                                                            <td><?= $sus['fecha'] ?></td>
                                                            <td><?= $sus['sus_nom'] ?></td>
                                                            <td><?= $sus['precio'] ?></td>
                                                            <td><button data-fac="cs-<?= $sus['sus_pagos'] ?>" id="idDataFact" class="btn-sm btn btn-primary"><i class="fa fa-align-justify"></i></button></td>
                                                        </tr>
                                                    <?php
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane p-3" id="messages-1" role="tabpanel">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <h4 class="card-title">Mi suscripcion</h4>
                                                </div>
                                                <div class="col-md-8 text-end">
                                                    <?php

                                                    if ($miSuscripcio['id_suscripcion'] != 1) {
                                                        echo ' <button id="cancel-suscrip" class="btn btn-danger">Canelar Suscripcion</button>';
                                                    }

                                                    ?>

                                                    <?php if ($cambiarSus == null) : ?>
                                                        <a href="<?php echo $wappEmpresa['whatsapp'] ?>" class="btn btn-primary">Cambiar Suscripcion</a>


                                                    <?php else : ?>

                                                        <a href="<?= URL::to("club") ?>" class="btn btn-primary">Cambiar Suscripcion</a>
                                                    <?php endif; ?>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">



                                                <table class="product-info-table m-t-20">
                                                    <tbody>
                                                        <tr>
                                                            <td>Precio:</td>
                                                            <td class="text-dark font-weight-semibold">S/ <?= $miSuscripcio['precio'] ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Suscripcion:</td>
                                                            <td> <?= $miSuscripcio['nombre'] ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Estado:</td>
                                                            <td>
                                                                <span class="badge bg-success">Activo</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Próximo día de pago:</td>
                                                            <td> <?php
                                                                    $perido = $miSuscripcio['periodo'];
                                                                    $dias = '';
                                                                    if ($perido == 's') {
                                                                        $dias = "+ 1 year";
                                                                    } else if ($perido == 'm') {
                                                                        $dias = "+ 1 month";
                                                                    } else {
                                                                        $dias = "+ 0 month";
                                                                    }
                                                                    $fechaNew =  date("Y-m-d", strtotime($miSuscripcio['fecha_compra'] . $dias));
                                                                    echo Tools::formatoFechaVisualAbr($fechaNew);
                                                                    ?></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>



                                    </div>

                                    <?php
                                    if (!is_null($tempTarjeta) && isset($tempTarjeta['source'])) { ?>
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <h4 class="card-title">Mi tarjetas</h4>
                                                    </div>
                                                    <div class="col-md-8 text-end">

                                                        <button id="btn-cambio-tarjeta" class="btn btn-success">Cambiar Tarjeta</button>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="">
                                                    <p>Esta tarjeta se usara para hacer cargo de su suscripcion</p>
                                                    <table class="product-info-table m-t-20">
                                                        <tbody>
                                                            <tr>
                                                                <td>Tarjeta:</td>
                                                                <td> <?= $tempTarjeta['source']['card_number'] ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Tipo:</td>
                                                                <td><?= $tempTarjeta['source']['iin']['card_brand'] ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Estado:</td>
                                                                <td>
                                                                    <span class="badge badge-pill badge-cyan">Activo</span>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                    }
                                    ?>

                                </div>
                                <div class="tab-pane p-3" id="settings-1" role="tabpanel">
                                    <div class="row">
                                        <?php
                                        foreach ($listaPerfilInvr as $item) {
                                            $sql = "SELECT * FROM perfil_invers_detalle where id_pregunta='{$item['perfil_id']}'";
                                            $listaTemp = $conexion->query($sql);
                                        ?>

                                            <div class="col-md-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-12 text-center">
                                                                <h3><?= $item['detalle'] ?></h3>
                                                            </div>
                                                            <div class="col-md-12 text-center">
                                                                <?php
                                                                foreach ($listaTemp as $itemRes) {
                                                                    $sql = "select * from usuario_respu_perfil
    where id_usuario='{$_SESSION['usuario-inv']}' and id_pregunta='{$item['perfil_id']}' and respuesta='{$itemRes['detalle_id']}'";
                                                                    //echo $sql;
                                                                    if ($rowTe = $conexion->query($sql)->fetch_assoc()) {
                                                                        echo "<label class='m-2'><input checked type='radio'> {$itemRes['respuesta']} </label>";
                                                                    } else {
                                                                        echo "<label class='m-2'><input type='radio'> {$itemRes['respuesta']} </label>";
                                                                    }
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php
                                        }
                                        ?>

                                    </div>
                                </div>

                                <div class="tab-pane p-3" id="cupones-1" role="tabpanel">
                                    <div class="card">
                                        <div class="card-header" style="background-color:white">
                                            <h3 class="card-title text-center mb-3" style="font-size: 18px;">Codigo de Referido</h3>
                                            <div class="mb-5"></div>
                                            <div class="row justify-content-center">
                                                <div class="col-md-6">

                                                    <div class="input-group mb-3">
                                                        <input type="text" readonly="readonly" id="codigoRef" name="codigoRef" disabled class="form-control" value="<?php echo $codigo_user_id ?>" style="background-color:gainsboro">
                                                        <div class="input-group-append">
                                                            <button class="btn btn-small btn-success" id="generarCupon"><i class="fa fa-clipboard" aria-hidden="true"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 text-center">
                                                    <span>Invita con este código de referido para que obtengan S/50 de descuento en las suscripciones anual básico y premiun, y si completa su suscripción tu obtendrás un cupón de S/ 50 </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-bordered table-sm text-center table-hover">
                                                <thead>
                                                <tr>
                                                    <td>#</td>
                                                    <td>Cupon</td>
                                                    <td>Monto</td>
                                                    <td>Estado</td>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                $contador=1;
                                                foreach ($misCuponesGene as $cuponT){  ?>
                                                    <tr>
                                                        <th><?=$contador?></th>
                                                        <th><?=$cuponT['cupon']?></th>
                                                        <th>S/ 50</th>
                                                        <th><?=($cuponT['estado']==1? 'Sin Usar' : 'Usado') ?></th>
                                                    </tr>
                                                    <?php
                                                    $contador++;
                                                }
                                                ?>

                                                </tbody>
                                            </table>
                                        </div>


                                    </div>



                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <?php include 'fragments/footer.php' ?>
        </div>
    </div>





    <?php include 'fragments/footer-app.php' ?>
    <script src="https://checkout.culqi.com/js/v3"></script>
    <script>
        $(document).ready(function() {

            $('#generarCupon').click(function() {
                $.ajax({
                    type: "post",
                    url: _URL + '/ajs/generar/cupon',
                    success: function(resp) {
                        $("#loader-menor").hide()
                        let data = JSON.parse(resp)
                        /*    let cupon = data.token; */
                        var textarea = document.createElement("textarea");
                        textarea.textContent = $('#codigoRef').val();
                        textarea.style.position = "fixed"; // Prevent scrolling to bottom of page in MS Edge.
                        document.body.appendChild(textarea);
                        textarea.select();
                        document.execCommand("copy");
                        document.body.removeChild(textarea);
                        alertExito('Bien', 'Codigo copiado')
                        console.log($('#codigoRef').val());

                    }
                });
            })
            Culqi.publicKey = '<?= PUBLIC_KEY ?>';
            // Configura tu Culqi Checkout
            Culqi.options({
                lang: 'auto',
                // modal: false,
                installments: true,
                // customButton: 'Pagar',
                style: {
                    logo: _URL + 'public/assets/images/favicons/favi2.png',
                    maincolor: '#ff0426',
                    buttontext: '#ffffff',
                    maintext: '#4A4A4A',
                    desctext: '#4A4A4A'
                }
            });
            $("#btn-cambio-tarjeta").click(function() {
                Culqi.settings({
                    title: 'In Valor',
                    currency: 'PEN',
                    description: "Cambio Tarjeta",
                    amount: ""
                });
                Culqi.open();
            })

            $('#btnUpdateInfo').click(function() {
                let data = $('#frmUpdateInfoUsuario').serializeArray();
                console.log(data);
                _ajax("/ajs/password/updateInfo/perfil/usuario",
                    "POST", data,
                    function(resp) {
                        console.log(resp);
                        if (resp.res) {
                            alertExito(resp.msg);
                        } else {
                            alertAdvertencia(resp.msg)
                        }
                    }
                )

            });





            $("#from-pass-reset").submit(function(evt) {
                evt.preventDefault();
                _ajax("/ajs/password/reset/perfil",
                    "POST", $(this).serialize(),
                    function(resp) {
                        console.log(resp);
                        if (resp.res) {
                            alertExito("Contraseña Cambiada")
                        } else {
                            alertAdvertencia(resp.msg)
                        }
                    }
                )
            })


            $('#file-upload-felfil').change(function() {
                if ($('#file-upload-felfil').val().length > 0) {
                    var frmData = new FormData();
                    frmData.append('file', $('#file-upload-felfil')[0].files[0]);

                    $("#loader-menor").show()
                    $.ajax({
                        xhr: function() {
                            var xhr = new window.XMLHttpRequest();
                            xhr.upload.addEventListener("progress", function(evt) {
                                if (evt.lengthComputable) {
                                    var percentComplete = ((evt.loaded / evt.total) * 100);
                                }
                            }, false);
                            return xhr;
                        },
                        type: 'POST',
                        url: _URL + '/ajs/files/upload/fotoperfil',
                        data: frmData,
                        contentType: false,
                        cache: false,
                        processData: false,
                        beforeSend: function() {

                        },
                        error: function(err) {
                            $("#loader-menor").hide()
                            console.log(err.responseText)
                            alertAdvertencia('File upload failed, please try again.');
                        },
                        success: function(resp) {
                            $("#loader-menor").hide()
                            console.log(resp)
                            resp = JSON.parse(resp)
                            if (resp.res) {
                                location.reload()
                            } else {
                                alertAdvertencia("No se pudo Agregar")
                            }
                        }
                    });
                }

            })


            $("#tabla-pagos").DataTable()

            $("#tabla-pagos").on("click", "#idDataFact", function(evt) {
                const fac = $(evt.currentTarget).attr("data-fac");
                console.log(fac);
                window.open(_URL + "/reporte/facturaboleta/" + fac)
            })

            $("#cancel-suscrip").click(function() {
                Swal.fire({
                    title: 'Do you want to save the changes?',
                    showDenyButton: true,
                    showCancelButton: true,
                    showConfirmButton: false,
                    denyButtonText: `Cancelar Suscripcion`,
                }).then((result) => {
                    /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed) {
                        Swal.fire('Saved!', '', 'success')
                    } else if (result.isDenied) {
                        _ajax("/ajs/cancelar/suscripcion/usuario",
                            "POST", {},
                            function(resp) {
                                console.log(resp);
                                if (resp.res) {
                                    location.href = _URL + "/club"
                                }
                            }
                        )
                    }
                })
            })

        })

        function culqi() {
            if (Culqi.token) { // ¡Objeto Token creado exitosamente!
                var token = Culqi.token.id;
                var email = Culqi.token.email;

                var data = {
                    token: token,
                    email
                };

                console.log(data);
                $("#loader-menor").show()
                _ajax("/ajs/cambiar/tarjeta/suscripcion/usuario",
                    "POST", data,
                    function(resp) {
                        console.log(resp);
                        if (resp.res) {
                            alertExito("Felicidades", 'Se cambio la tarjeta')
                                .then(function() {
                                    location.reload();
                                })
                        } else {
                            alertAdvertencia(resp.msg);
                        }
                    }
                )

            } else {
                console.log(Culqi.error);
            }
        }
    </script>
</body>

</html>