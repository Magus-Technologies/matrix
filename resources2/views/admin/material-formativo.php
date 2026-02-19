<?php include('fragments/head-app.php')?>

<?php

$conexion = (new Conexion())->getConexion();

$listaLibros = $conexion->query("select * from material_libros");
$listaGlosarios = $conexion->query("select * from material_glosario");
$listaVideos = $conexion->query("select * from material_video");



?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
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
                        <h1 class="m-0">Material Formativo</h1>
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
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header row">
                                <div class="col-md-6">
                                    <h3>Libros</h3>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button  data-toggle="modal" data-target="#modal-add-libro" class="btn btn-primary">Agregar</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="table-libros" class="text-center table table-bordered table-sm">
                                    <thead>
                                    <tr>
                                        <td></td>
                                        <td>Nombre</td>
                                        <td>Archivo</td>
                                        <td>Fecha</td>
                                        <td></td>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach ($listaLibros as $item) {
                                        ?>
                                            <tr>


                                        <th><?=$item['libro_id']?></th>
                                        <th><?=$item['nombre']?></th>
                                        <th><a class="btn-sm btn btn-info" target="_blank" href="<?=URL::to("file/libros/".$item['archivo'])?>" ><i class="fa fa-file"></i></a></th>
                                        <th><?=$item['fecha']?></th>
                                        <th><button onclick="eliminarLibro(<?=$item['libro_id']?>)" class="btn-sm btn btn-danger" data-mate="<?=$item['libro_id']?>"><i class="fa fa-times"></i></button></th>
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
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header row">

                                <div class="col-md-6">
                                    <h3>Glosarios</h3>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button  data-toggle="modal" data-target="#modal-add-glosario" class="btn btn-primary">Agregar</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="table-glosario" class="text-center table table-bordered table-sm">
                                    <thead>
                                    <tr>
                                        <td></td>
                                        <td>Nombre</td>
                                        <td>Archivo</td>
                                        <td>Fecha</td>
                                        <td></td>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach ($listaGlosarios as $item) {
                                        ?>
                                            <tr>


                                        <th><?=$item['glosario_id']?></th>
                                        <th><?=$item['nombre']?></th>
                                        <th><a class="btn-sm btn btn-info" target="_blank" href="<?=URL::to("file/glosarios/".$item['archivo'])?>" ><i class="fa fa-file"></i></a></th>
                                        <th><?=$item['fecha']?></th>
                                        <th><button onclick="eliminarGlosario(<?=$item['glosario_id']?>)" class="btn-sm btn btn-danger" data-mate="<?=$item['libro_id']?>"><i class="fa fa-times"></i></button></th>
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
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header row">

                                <div class="col-md-6">
                                    <h3>Videos</h3>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button  data-toggle="modal" data-target="#modal-add-videos" class="btn btn-primary">Agregar</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="table-videos" class="text-center table table-bordered table-sm">
                                    <thead>
                                    <tr>
                                        <td></td>
                                        <td>Nombre</td>
                                        <td>Video</td>
                                        <td>Fecha</td>
                                        <td></td>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach ($listaVideos as $item) {

                                        $video_ruta ="";

                                        if (strpos($item['ruta'], 'youtube') !== false){
                                            $video_ruta =$item['ruta'];
                                        }elseif (strpos($item['ruta'], 'invalor') !== false) {
                                            $tempFil = explode("/-*-/", $item['ruta']);
                                            $video_ruta =  URL::to('file/multimedia/'.$tempFil[1]);
                                        }else{
                                            $objDivio = Tools::parseTag($item['ruta'],"iframe");
                                            $video_ruta =$objDivio["src"];
                                        }

                                            ?>
                                        <tr>


                                            <th><?=$item['video_id']?></th>
                                            <th><?=$item['nombre']?></th>
                                            <th><a class="btn-sm btn btn-info" target="_blank" href="<?=$video_ruta?>" ><i class="fa fa-file"></i></a></th>
                                            <th><?=$item['fecha']?></th>
                                            <th><button onclick="eliminarVideo(<?=$item['video_id']?>)" class="btn-sm btn btn-danger" data-mate="<?=$item['video_id']?>"><i class="fa fa-times"></i></button></th>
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
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <?php include 'fragments/footer.php'?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>
<div class="modal fade" id="modal-add-videos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Nuevo Video</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="from-add-video">
                <div class="modal-body">
                    <div class="form-group">
                        <label>URL Video</label>

                        <div class="input-group">
                            <input required id="url-video-add" type="text" class="form-control">
                            <div class="input-group-prepend">
                                <button type="button" onclick="abrirModalFiles()" class="btn btn-primary">Mis Archivos</button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Titulo</label>
                        <input required id="titulo-video-add" type="text" class="form-control">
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

<div class="modal fade" id="modal-add-glosario" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Nuevo Libro</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="from-add-glosario">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Archivo</label>
                        <input required id="file-glosario-add" type="file" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Titulo</label>
                        <input required id="titulo-glosario-add" type="text" class="form-control">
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
<div class="modal fade" id="modal-add-libro" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Nuevo Libro</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="from-add-libro">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Archivo</label>
                        <input required id="file-libro-add" type="file" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Titulo</label>
                        <input required id="titulo-libro-add" type="text" class="form-control">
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

<!-- ./wrapper -->
<?php include 'fragments/footer-app.php'?>

<script>
    function abrirModalFiles(){
        $("#modal-add-videos").modal("hide")
        $("#modal-mis-archivos").modal("show")
    }
    $(document).ready(function (){


        $('#modal-mis-archivos').on('hidden.bs.modal', function (e) {
            $("#modal-add-videos").modal("show")
        })

    })
    function seledfile(ind){
        $("#modal-mis-archivos").modal("hide")
        const urlVideo = (_URL+"/-*-/"+$("#"+ind+"-file-multi").text())
        $("#url-video-add").val(urlVideo)
    }

    function eliminarLibro(id) {
        _ajax("/ajs/material/libro/delete",
            "POST",
            {id},function (resp) {
                if (resp.res){
                    location.reload()
                }else{
                    alertAdvertencia("No se pudo Eliminar")
                }
            }
        )
    }
    function eliminarVideo(id) {
        _ajax("/ajs/material/video/delete",
            "POST",
            {id},function (resp) {
                if (resp.res){
                    location.reload()
                }else{
                    alertAdvertencia("No se pudo Eliminar")
                }
            }
        )
    }
    function eliminarGlosario(id) {
        _ajax("/ajs/material/glosario/delete",
            "POST",
            {id},function (resp) {
                if (resp.res){
                    location.reload()
                }else{
                    alertAdvertencia("No se pudo Eliminar")
                }
            }
        )
    }
    $(document).ready(function() {
        $("#table-libros").DataTable({"order": [[0, "desc"]],})
        $("#table-glosario").DataTable({"order": [[0, "desc"]],})
        $("#table-videos").DataTable({"order": [[0, "desc"]],})

        $("#file-libro-add").change(function (evt) {
            $("#titulo-libro-add").val($(this).val().replace(/C:\\fakepath\\/i, ''))
        })
        $("#file-glosario-add").change(function (evt) {
            $("#titulo-glosario-add").val($(this).val().replace(/C:\\fakepath\\/i, ''))
        })

        $("#from-add-video").submit(function (evt) {
            const data={
                url:$("#url-video-add").val(),
                titulo:$("#titulo-video-add").val(),
            }
            _ajax("/ajs/agregar/material/video",
                "POST",data,
                function (resp) {
                    if (resp.res){
                        location.reload()
                    }else{
                        alertAdvertencia("No se pudo Agregar")
                    }
                }
            )
        })


        $("#from-add-glosario").submit(function (evt) {
            evt.preventDefault();
            var frmData = new FormData();
            frmData.append('file', $("#file-glosario-add")[0].files[0]);
            frmData.append('titulo', $("#titulo-glosario-add").val());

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
                url: _URL+'/ajs/material/glosario/add/upload',
                data: frmData,
                contentType: false,
                cache: false,
                processData:false,
                beforeSend: function(){

                },
                error:function(err){
                    console.log(err.responseText)
                    alertAdvertencia('File upload failed, please try again.');
                },
                success: function(resp){
                    console.log(resp)
                    resp = JSON.parse(resp)
                    if (resp.res){
                        location.reload()
                    }else{
                        alertAdvertencia("No se pudo Agregar")
                    }
                }
            });
        })
        $("#from-add-libro").submit(function (evt) {
            evt.preventDefault();
            var frmData = new FormData();
            frmData.append('file', $("#file-libro-add")[0].files[0]);
            frmData.append('titulo', $("#titulo-libro-add").val());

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
                url: _URL+'/ajs/material/libro/add/upload',
                data: frmData,
                contentType: false,
                cache: false,
                processData:false,
                beforeSend: function(){

                },
                error:function(err){
                    console.log(err.responseText)
                    alertAdvertencia('File upload failed, please try again.');
                },
                success: function(resp){
                    console.log(resp)
                    resp = JSON.parse(resp)
                    if (resp.res){
                        location.reload()
                    }else{
                        alertAdvertencia("No se pudo Agregar")
                    }
                }
            });
        })

    })
</script>

</body>
</html>
