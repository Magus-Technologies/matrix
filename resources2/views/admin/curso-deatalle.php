<?php

$conexion = (new Conexion())->getConexion();

$cursor = $conexion->query("select * from cursos where curso_id='$curso'")->fetch_assoc();
$contenidos=$conexion->query("select * from curso_contenido where id_curso='$curso' and estado=1");
?>
<?php include('fragments/head-app.php')?>
<style>
    .file:hover{
        cursor: pointer;
        box-shadow: 2px 5px 14px -1px rgba(0,0,0,0.75);
        -webkit-box-shadow: 2px 5px 14px -1px rgba(0,0,0,0.75);
        -moz-box-shadow: 2px 5px 14px -1px rgba(0,0,0,0.75);
    }
    .file {
        border: 1px solid #dadee8;
        border-radius: 4px;
        padding: 10px;
        margin-right: 15px;
        margin-bottom: 15px;
        display: inline-block;
    }
    .font-size-40 {
        font-size: 40px !important;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ant-design-icons@1.3.3/dist/anticons.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div style="display: none" id="loader-menor">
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
        <input type="hidden" value="<?=$curso?>" id="curso-sel">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Curso: <strong><?=$cursor['nombre']?></strong></h1>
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
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <button style="display:none" id="btn-editar" type="button" class="btn btn-info">Editar</button>
                                        <button id="btn-guardar" type="button" class="btn btn-primary">Guardar</button>

                                    </div>
                                    <div class="col-lg-6 text-right">
                                        <a hidden href="<?=URL::to('/admin/cursos')?>" class="btn btn-warning"><i class="fa fa-arrow-left"></i> Regresar</a>
                                        <a href="javascript:history.back()" class="btn btn-warning"><i class="fa fa-arrow-left"></i> Regresar</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div>
                                    <table id="table-detalle" class="table table-bordered table-sm text-center">
                                        <thead>
                                        <tr>
                                            <th></th>
                                            <th>Nombre</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $contador=0;
                                        foreach ($contenidos as $cont){
                                            $contador++;
                                            ?>
                                            <tr>
                                                <td><?=$contador?></td>
                                                <td><?=$cont['nombre']?></td>
                                                <td><button data-item="<?=$cont['curso_contenido_id']?>" class="btn-edt btn-sm btn btn-info"><i class="fa fa-edit"></i></button></td>
                                                <td><button data-item="<?=$cont['curso_contenido_id']?>" class="btn btn-sm btn btn-danger"><i class="fa fa-times"></i></button></td>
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
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

    <div class="modal fade" id="modal-add-file" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="from-archivoadd">
                <div class="modal-body">
                    <div class="form-group">
                        <label >Archivo</label>
                        <input required type="file" class="form-control" id="file-add-res" >
                    </div>
                    <div class="form-group">
                        <label >Titulo</label>
                        <input id="titulo-fil-from" required type="text" class="form-control" >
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
    <!-- /.content-wrapper -->
    <?php include 'fragments/footer.php'?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>

<div class="modal fade" id="modal-edt-cont" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Contenido Curso</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="from-save-curso-deta">
                <div class="modal-body">
                    <input id="curso-cur-modal" type="hidden" value="">
                    <div class="form-group">
                        <label >Nombre</label>
                        <input id="nom-cur-modal" type="text" class="form-control" disabled >
                    </div>
                    <div class="form-group">
                        <label >Descripcion</label>
                        <textarea id="des-cur-modal" rows="4" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label >Contenido <button type="button" onclick="agregarArchivo()" class="btn btn-primary">Agregar Archivo</button></label>
                        <label >Mis Videos <button type="button" onclick="agregarVideosS()" class="btn btn-info">Mis Videos</button></label>
                        <div id="contenidoEditable"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Guardar</button>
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

<!-- ./wrapper -->
<?php include 'fragments/footer-app.php'?>
<script>
    function seledfile(ind){
        $("#modal-mis-archivos").modal("hide")
        const urlVideo = (_URL+"/file/multimedia/"+$("#"+ind+"-file-multi").text())
        var htmldom ='<p><br></p><p><br></p><div>' +
            '<video style="margin: auto;display: block;" controlslist="nodownload" controls="controls" preload="auto" height="300" data-setup="{}" class=" "><source src="'+urlVideo+'"></video>' +
            '</div><p><br></p><p><br></p>';
        $('#contenidoEditable').summernote('code',$('#contenidoEditable').summernote('code')+htmldom)
    }
    function agregarVideosS() {
        $("#modal-edt-cont").modal("hide");
        $("#modal-mis-archivos").modal("show");
    }
    function agregarArchivo() {
        $("#modal-edt-cont").modal("hide");
        $("#modal-add-file").modal("show");
    }
    $(document).ready(function() {

        $('#modal-mis-archivos').on('hidden.bs.modal', function (e) {
            $("#modal-edt-cont").modal("show");
        })
        $("#modal-add-file").on('hidden.bs.modal', function (e) {
            $("#modal-edt-cont").modal("show");
        })
        $("#from-save-curso-deta").submit(function (evt) {
            evt.preventDefault();
            const data={
                curso:$("#curso-cur-modal").val(),
                descripcion:$("#des-cur-modal").val(),
                contenido:$("#contenidoEditable").summernote("code"),
            }
            _ajax("/ajs/curso/detalleSelc/edt","POST",
                data,
                function (resp) {
                    console.log(resp);
                    if(resp.res){
                        alertExito("Guardado")
                        $("#modal-edt-cont").modal("hide");
                    }else{
                        alertAdvertencia("No se pudo guardar")
                    }
                }
            )
        })
        $("#table-detalle").DataTable()
        $("#table-detalle").on("click", ".btn-edt",function (evt) {
            $("#curso-cur-modal").val($(evt.currentTarget).attr('data-item'));
            _ajax("/ajs/curso/detalleSelc","POST",
                {item:$(evt.currentTarget).attr('data-item')},
                function (resp) {

                    $("#nom-cur-modal").val(resp.nombre);
                    $("#des-cur-modal").val(resp.descripcion);
                    $('#contenidoEditable').summernote("code",resp.contenido);
                }
            )
            $("#modal-edt-cont").modal("show")
        })

        $("#from-archivoadd").submit(function (evt) {
            evt.preventDefault();
            var frmData = new FormData();
            frmData.append('file', $("#file-add-res")[0].files[0]);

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
                url: _URL+'/ajs/files/upload/mis/filesarchvos',
                data: frmData,
                contentType: false,
                cache: false,
                processData:false,
                beforeSend: function(){

                },
                error:function(err){
                    $("#loader-menor").hide()
                    console.log(err.responseText)
                    alertAdvertencia('File upload failed, please try again.');
                },
                success: function(resp){
                    $("#loader-menor").hide()
                    console.log(resp)
                    resp = JSON.parse(resp)
                    if (resp.res){
                        var htmldom ='<p><br></p><p><br></p><div class="col-lg-4"><div data-file="'+resp.file+'" class="card-file card card-body car-box"><div class="row"><div class="col-3"><i class="'+iconosfile(resp.tipo)+'" style="font-size: 68px;"></i></div> <div class="col-9"><h4 class="card-title">'+$("#titulo-fil-from").val()+'</h4> <p class="card-text">Haga Clik para ver el documento</p></div></div></div></div>'+
                    '</a> <p><br></p><p><br></p>';
                        $('#contenidoEditable').summernote('code',$('#contenidoEditable').summernote('code')+htmldom)
                        $("#titulo-fil-from").val('')
                        $("#file-add-res").val('')

                        $("#modal-add-file").modal('hide')

                    }else{
                        alertAdvertencia("No se pudo Agregar")
                    }
                }
            });
        })
        $("#file-add-res").change(function () {
            $("#titulo-fil-from").val($(this).val().replace(/C:\\fakepath\\/i, ''))
        })
        
        $('#contenidoEditable').summernote({
            height: 220,
            focus: true});
        const  curso = $("#curso-sel").val();
        /*$("#btn-editar").click(function () {
            $("#btn-editar").hide()
            $("#btn-guardar").show()

        })*/
        $("#btn-guardar").click(function () {
           /* $("#btn-editar").show()
            $("#btn-guardar").hide()*/
            var markup = $('#conten-hml-edt').summernote('code');
           // $('#conten-hml-edt').summernote('destroy');
            _ajax("/ajs/curso/contenido/edit",
                "POST",{curso,contenido:markup},
                function (resp) {
                    console.log(resp);
                }
            )
        })
    })

    function iconosfile(tipe) {
        switch (tipe) {
            case "pdf":
                return 'far fa-file-pdf text-danger';
            case "doc":
                return 'far fa-file-word  text-primary';
            case "docx":
                return 'far fa-file-word text-primary';
            case "xls":
                return 'far fa-file-excel text-success';
            case "xlsx":
                return 'far fa-file-excel text-success';
            case "ppt":
                return 'far fa-file-powerpoint text-secondary';
            default:
                return 'far fa-file text-secondary';
        }
    }
</script>


</body>
</html>
