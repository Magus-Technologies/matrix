
<?php include('fragments/head-app.php')?>

<?php


$plataformaData = $conexion->query("select * from plataforma where plataforma_id='1'")->fetch_assoc();

$docEmpresaSunat = $conexion->query("select * from documentos_empresas");

$serieFac='';
$numFac='';
$serieBol='';
$numBol='';
$serieNoC='';
$numNoC='';

foreach ($docEmpresaSunat as $doce){
    if ($doce['id_tido']==1){
        $serieBol=$doce['serie'];
        $numBol=$doce['numero'];
    }elseif ($doce['id_tido']==2){
        $serieFac=$doce['serie'];
        $numFac=$doce['numero'];
    }elseif ($doce['id_tido']==3){
        $serieNoC=$doce['serie'];
        $numNoC=$doce['numero'];
    }
}

$listaCuentas = $conexion->query("select * from cuentas_bancarias");
?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div style=" " id="loader-menor">
    <div class="loadingio-spinner-rolling-470f67c8yf3"><div class="ldio-5fswx0mgej3">
            <div></div>
        </div></div>
</div>
<div class="wrapper">

    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="<?=URL::to('public/img/'.$empresa['logo'])?>" alt="AdminLTELogo" height="38" width="130">
    </div>

    <!-- Navbar -->
    <?php include 'fragments/nav-bar.php'?>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <?php include 'fragments/aside.php'?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Configuracion Principal</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li hidden class="breadcrumb-item"><a href="#">Usuarios</a></li>
                            <li class="breadcrumb-item active">Usuarios</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <form id="form-info-princ">
                            <div class="card-header row">
                                <div class="col-lg-6">
                                    <h3 class="">
                                        Informacion Principal
                                    </h3>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label >Numero Principal</label>
                                        <input name="num-cel" value="<?=$empresa['num_princ']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label >Email Principal</label>
                                        <input name="email" value="<?=$empresa['email_princ']?>" type="email" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label >Link linkedin</label>
                                        <input name="linkedin" value="<?=$empresa['linkedin']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label >Link facebook</label>
                                        <input name="linkface" value="<?=$empresa['facebook']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label >Link whatsapp</label>
                                        <input name="linkwhats" value="<?=$empresa['whatsapp']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label >Link youtube</label>
                                        <input name="linkyoutube" value="<?=$empresa['youtube']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label >Link TikTok</label>
                                        <input name="linktiktok" value="<?=$empresa['tiktok']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label >Link Instagran</label>
                                        <input name="linkinstagram" value="<?=$empresa['instagram']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label >Logo Web</label>
                                        <input  type="file" class="form-control"  >
                                        <small>Logo anterio de la web <b><a target="_blank" href="<?=URL::to("public/img/logo_3.png")?>">Ver logo</a></b></small>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label >Terminos Condiciones</label>
                                        <textarea name="terminosC"  rows="10" class="form-control"><?=$empresa['terminos_condiciones']?></textarea>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label >Proteccion de Datos</label>
                                        <textarea name="proteccion_datos" rows="10" class="form-control"> <?=$empresa['proteccion_datos']?></textarea>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3>Plataforma</h3>
                            </div>
                            <div class="card-body">
                                <div class="col-md-12">
                                    <div class="form-group col-md-4">
                                        <label >Video Manual | Habilitar <select id="is-abilitado-vm">

                                                <option value="1">SI</option>
                                                <option value="0">NO</option>
                                            </select></label>

                                        <div class="input-group">

                                            <input value="<?=$plataformaData['video_manual']?>" id="input-sel-video-videomanual" type="text" class="form-control">
                                            <div class="input-group-prepend">
                                                <button  data-toggle="modal" data-target="#modal-mis-archivos" type="button" class="btn btn-primary">Buscar Video</button>
                                            </div>
                                        </div>
                                        <?php
                                        if (strlen($plataformaData['video_manual'])>3){  ?>
                                            <small><a target="_blank" href="<?=URL::to("/file/multimedia/".$plataformaData['video_manual'])?>">Ver Video Actual</a></small>
                                        <?php
                                        }
                                        ?>
                                        <br><br>
                                        <button onclick="guardarVideoManual()" class="btn btn-primary form-control">Guardar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <form id="form-info-sunat">
                            <div class="card-header row">
                                <div class="col-lg-6">
                                    <h3 class="">
                                        Informacion para facturacion
                                    </h3>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label >Usuario Sol</label>
                                        <input name="user_sol" value="<?=$empresa['user_sol']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label >Clave Sol</label>
                                        <input name="clave_sol" value="<?=$empresa['clave_sol']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label >Numero RUC</label>

                                        <div class="input-group">

                                            <input id="ruc-empresa" name="ruc" value="<?=$empresa['ruc']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                            <div class="input-group-prepend">
                                                <button onclick="consulataRuc()" type="button" class="btn btn-primary"><i class="fa fa-search"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-5">
                                        <label >Razon Social</label>
                                        <input id="razon-social" name="razon_social" value="<?=$empresa['razon_social']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label >Direccion</label>
                                        <input id="direccion-e" name="direccion" value="<?=$empresa['direccion']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label >Distrito</label>
                                        <input id="distrito" name="distrito" value="<?=$empresa['distrito']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label >Provincia</label>
                                        <input id="prvincia" name="provincia" value="<?=$empresa['provincia']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label >Departamento</label>
                                        <input id="departamento" name="departamento" value="<?=$empresa['departamento']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label >Ubigeo</label>
                                        <input id="ubigeo" name="ubigeo" value="<?=$empresa['ubigeo']?>" type="text" class="form-control"  aria-describedby="emailHelp" >
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <form id="form-info-sunat-sunat">
                                <div class="card-header row">
                                    <div class="col-lg-6">
                                        <h3 class="">
                                            Serie y Numero Sunat: ultimos numeros asignados
                                        </h3>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button type="submit" class="btn btn-primary">Guardar</button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Serie - Numero: Factura</label>
                                                <input name="seriefac" value="<?=$serieFac?>" type="text" class="form-control" >
                                                <input name="numerofa" value="<?=$numFac?>" type="text" class="form-control mt-2" >
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Serie - Numero: Boleta</label>
                                                <input name="seriebol" value="<?=$serieBol?>" type="text" class="form-control" >
                                                <input name="numerobol" value="<?=$numBol?>" type="text" class="form-control mt-2" >
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Serie - Numero: Nota de Credito</label>
                                                <input name="serienoc" value="<?=$serieNoC?>" type="text" class="form-control" >
                                                <input name="numeronoc" value="<?=$numNoC?>" type="text" class="form-control mt-2" >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header row">
                                <div class="col-lg-6">
                                    <h3 class="">
                                        Cuentas Bancarias
                                    </h3>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button data-toggle="modal" data-target="#modal-agregar-cuentabancaria" type="button" class="btn btn-primary">Agregar</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                        <tr>
                                            <th></th>
                                            <th>Banco</th>
                                            <th>Numero</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php

                                        foreach ($listaCuentas as $cuenta){  ?>
                                            <tr>
                                                <td><?=$cuenta['cuentas_id']?></td>
                                                <td><?=$cuenta['banco']?></td>
                                                <td><?=$cuenta['numero']?></td>
                                                <td><button onclick="editarCuentaB(<?=$cuenta['cuentas_id']?>)" class="btn-sm btn btn-info"><i class="fa fa-edit"></i></button></td>
                                                <td><button onclick="eliminarCuentaB(<?=$cuenta['cuentas_id']?>)" class="btn-sm btn btn-danger"><i class="fa fa-times"></i></button></td>
                                            </tr>
                                            <?php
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
        </section>


    </div>

    <!-- Modal -->
    <div class="modal fade" id="modal-agregar-cuentabancaria" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Cuenta Bancaria</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="from-agregar-cuenta-banco">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Banco</label>
                            <input name="banco" required type="text" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Numero de cuenta</label>
                            <input name="numero" required type="text" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Agregar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

                    </div>
                </form>

            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-editar-cuentabancaria" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Cuenta Bancaria</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="from-actualizar-cuenta-banco">
                    <div class="modal-body">
                        <input type="hidden" name="cod" id="cuenta-cod">
                        <div class="form-group">
                            <label>Banco</label>
                            <input id="banco-edt" name="banco" required type="text" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Numero de cuenta</label>
                            <input id="cuenta-edt" name="numero" required type="text" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Agregar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

                    </div>
                </form>

            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-mis-archivos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Mis Archivos</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="overflow-y: scroll;max-height: 60vh">
                    <?php
                    $listaMidFiles= Tools::dirToArray('file/multimedia/');
                    ?>
                    <table id="tabla-mis-archivos" class="text-center table table-bordered table-sm">
                        <thead>
                        <tr>
                            <th>Archivo</th>
                            <th>file</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $contador=0;
                        foreach ($listaMidFiles as $file){  ?>
                            <tr>
                                <td id="<?=$contador?>-file-multi"><?=$file?></td>
                                <td><a href="<?=URL::to('file/multimedia/'.$file)?>" target="_blank" class="btn btn-info"><i class="fa fa-file"></i></a></td>
                                <td><button onclick="seledfile(<?=$contador?>)" class="btn btn-success"><i class="fa fa-check"></i></button></td>
                            </tr>
                            <?php
                            $contador++;
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>


    <!-- /.content-wrapper -->
    <?php include 'fragments/footer.php'?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
<?php include 'fragments/footer-app.php'?>

<script>
    function guardarVideoManual(){
        _ajax("/ajs/admin/videomanuel/edt","POST",
            {video:$("#input-sel-video-videomanual").val(),
                isvm:$("#is-abilitado-vm").val()
            },
            function (resp) {
                console.log(resp);
                if (resp.res){
                    alertExito("Guardado")
                }else{
                    alertAdvertencia("No se pudo Guardar")
                }
            }
        )
    }
    function seledfile(ind){
        $("#modal-mis-archivos").modal("hide")
        const urlVideo =  $("#"+ind+"-file-multi").text()
        console.log(urlVideo);
        $("#input-sel-video-videomanual").val(urlVideo)
    }
    function eliminarCuentaB(item){
        _ajax("/ajs/cuenta/bancaria/del","POST",{cod:item},
            function (resp) {
                console.log(resp);
                location.reload();
            }
        )
    }
    function editarCuentaB(item){
        _ajax("/ajs/cuenta/bancaria/info","POST",{cod:item},
            function (resp) {
                console.log(resp);
                $("#modal-editar-cuentabancaria").modal('show');
                $("#banco-edt").val(resp.data.banco)
                $("#cuenta-edt").val(resp.data.numero)
                $("#cuenta-cod").val(item)
            }
        )
    }
    
    function consulataRuc() {
        $("#loader-menor").show()
        _ajax("/ajs/consultas/ruc",
            "POST",{    doc:$("#ruc-empresa").val()},
            function (resp) {
                console.log(resp);
                if (resp.res){
                    $("#razon-social").val(resp.data.razon_social)
                    $("#direccion-e").val(resp.data.direccion)
                    $("#distrito").val(resp.data.distrito)
                    $("#prvincia").val(resp.data.provincia)
                    $("#departamento").val(resp.data.departamento)
                    $("#ubigeo").val(resp.data.ubigeo)
                }else {
                    alertAdvertencia("Ruc No Encontrado")
                }
            }
        )
    }
    
    $(document).ready(function() {
        $("#is-abilitado-vm").val(<?=$plataformaData['visual_video_manual']?>)
        $("#from-agregar-cuenta-banco").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/cuenta/bancaria/add","POST",$("#from-agregar-cuenta-banco").serialize(),
                function (resp) {
                    console.log(resp);
                    location.reload()
                }
            )
        })
        $("#from-actualizar-cuenta-banco").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/cuenta/bancaria/udt","POST",$("#from-actualizar-cuenta-banco").serialize(),
                function (resp) {
                    console.log(resp);
                    location.reload()
                }
            )
        })
        $("#file-img").change(function (evt) {
            $("#img-cmd").attr("src", URL.createObjectURL(evt.target.files[0]))
        })
        $("#form-info-sunat").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/admin/empresa/save/infosunat",
                "POST",$(this).serialize(),
                function (resp) {
                    if (resp.res){
                        alertExito("Guardado")
                    }else{
                        alertAdvertencia("No se pudo Guardar")
                    }
                }
            )
        })
        $("#form-info-princ").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/admin/empresa/save/info",
                "POST",$(this).serialize(),
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        alertExito("Guardado")
                    }else{
                        alertAdvertencia("No se pudo Guardar")
                    }
                }
            )
        })

        $("#form-info-sunat-sunat").submit(function (evt) {
            evt.preventDefault();

            _ajax("/ajs/facturacion/adt/seriesnumeros",
                "POST",$(this).serialize(),
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        alertExito("Guardado")
                    }else{
                        alertAdvertencia("No se pudo Guardar")
                    }
                }
            )

        })


    })
    
</script>

</body>
</html>
