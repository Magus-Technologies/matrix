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
                        <h1 class="m-0">Analisis Actualizado</h1>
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
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <button id="guardarContenido" class="btn btn-primary">Guardar</button>
                                <button data-toggle="modal" data-target="#modal-add-file" type="button" class="btn btn-success">Agregar Archivo</button>
                            </div>
                            <div class="col-md-6"></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="coten-editable"><?php include 'resources/views/includes/analisis-actua.php'?></div>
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
<!-- ./wrapper -->
<?php include 'fragments/footer-app.php'?>
<script>
    $(document).ready(function() {
        $("#guardarContenido").click(function () {
            _ajax("/ajs/include/analisisactual/html",
                "POST",{dom:$('#coten-editable').summernote('code')},
                function (resp) {
                    console.log(resp);
                    alertExito("Guardado")
                }
            )
        })
        $("#coten-editable").summernote()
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
                        var htmldom ='<a class="fil-open-mifl" href="'+resp.file+'">'+
                            '<div class="file vertical">'+
                            '<div class="font-size-40">'+
                            '<i class="'+iconosfile(resp.tipo)+'"></i>'+
                            '</div>'+
                            '<div class="m-t-10">'+
                            '<h6 class="mb-0">'+$("#titulo-fil-from").val()+'</h6>'+
                            '</div>'+
                            '</div>'+
                            '</a> <p><br></p><p><br></p><p><br></p><p></p>';
                        $('#coten-editable').summernote('code',$('#coten-editable').summernote('code')+htmldom)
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
