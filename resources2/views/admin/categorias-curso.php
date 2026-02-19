<?php
$conexion = (new Conexion())->getConexion();

$categorias = $conexion->query("select * from categorias_productos where estado='1'")
?>
<?php include('fragments/head-app.php')?>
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
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Categorias</h1>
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
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6 text-right">
                                        <button data-toggle="modal" data-target="#modal-reg-categorias" class="btn btn-primary">Agregar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="">
                                    <table id="table-categorias" class="table-sm text-center table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nombre</th>
                                            <th>Descripcion</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        foreach ($categorias as $cate){ ?>

                                            <tr>
                                                <td><?= $cate['categoria_id']?></td>
                                                <td><?= $cate['nombre']?></td>
                                                <td><?= $cate['descripcion']?></td>
                                                <td>
                                                    <button data-cat="<?= $cate['categoria_id']?>" class="btn-edt btn btn-info btn-sm">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                </td>
                                                <td>
                                                    <button data-cat="<?= $cate['categoria_id']?>" class="btn-del btn btn-danger btn-sm">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                </td>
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
    <!-- /.content-wrapper -->
    <?php include 'fragments/footer.php'?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>

<div class="modal fade" id="modal-udt-categorias" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Categorias</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form-udt-categoria">
                <input type="hidden" name="cate" id="cat-udt">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input id="nombre-udt" type="text" class="form-control" >
                    </div>
                    <div class="form-group">
                        <label>Descripcion</label>
                        <input id="descripcion-udt" type="text" class="form-control" >
                    </div>
                    <div class="form-group">
                        <label>Imagen</label>
                        <input accept="image/*" id="file-img-cate-udt" type="file" class="form-control" >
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
<div class="modal fade" id="modal-reg-categorias" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Registro de Categorias</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form-reg-categoria">
                <div class="modal-body">

                    <div class="form-group">
                        <label>Nombre</label>
                        <input required id="nombre-add" type="text" class="form-control" >
                    </div>
                    <div class="form-group">
                        <label>Descripcion</label>
                        <input id="descripcion-add" type="text" class="form-control" >
                    </div>
                    <div class="form-group">
                        <label>Imagen</label>
                        <input required accept="image/*" id="file-img-cate" type="file" class="form-control" >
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
<!-- ./wrapper -->
<?php include 'fragments/footer-app.php'?>

<script>
    $(document).ready(function(){
        $("#table-categorias").DataTable();
        $("#form-reg-categoria").submit(function (evt) {
            evt.preventDefault();
            var fd = new FormData();
            fd.append('file',$("#file-img-cate")[0].files[0]);
            fd.append('descrip',$("#descripcion-add").val());
            fd.append('nombre',$("#nombre-add").val());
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
                url: _URL+"/ajs/categorias/add",
                data: fd,
                contentType: false,
                cache: false,
                processData:false,
                beforeSend: function(){
                    console.log('inicio');
                },
                error:function(err){
                    $("#loader-menor").hide()
                    console.log(err);
                },
                success: function(resp){
                    $("#loader-menor").hide()
                    console.log(resp);
                    resp=JSON.parse(resp);
                    if(resp.res){
                        location.reload();
                    }else {
                        alertAdvertencia("No se pudo Guardar ")
                    }

                }
            });
        });
        $("#table-categorias").on("click",".btn-edt",function (evt) {
            $("#cat-udt").val($(evt.currentTarget).attr('data-cat'))
            $("#modal-udt-categorias").modal('show')
            _ajax("/ajs/categorias/info",
                "POST",{cat:$(evt.currentTarget).attr('data-cat')},
                function (resp) {
                    console.log(resp);
                    $("#nombre-udt").val(resp.nombre)
                    $("#descripcion-udt").val(resp.descripcion)
                }
            );
        })
        $("#table-categorias").on("click",".btn-del",function (evt) {
            console.log($(evt.currentTarget).attr('data-cat'))
            _ajax("/ajs/categorias/del",
                "POST",{cat:$(evt.currentTarget).attr('data-cat')},
                function (resp) {
                    console.log(resp);
                    location.reload()
                }
            )
        })
        $("#form-udt-categoria").submit(function (evt) {
            evt.preventDefault();
            var fd = new FormData();
            if ($("#file-img-cate").val().length > 0){
                fd.append('file',$("#file-img-cate")[0].files[0]);
            }

            fd.append('descrip',$("#descripcion-udt").val());
            fd.append('nombre',$("#nombre-udt").val());
            fd.append('cate',$("#cat-udt").val());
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
                url: _URL+"/ajs/categorias/udt",
                data: fd,
                contentType: false,
                cache: false,
                processData:false,
                beforeSend: function(){
                    console.log('inicio');
                },
                error:function(err){
                    $("#loader-menor").hide()
                    console.log(err);
                },
                success: function(resp){
                    $("#loader-menor").hide()
                    console.log(resp);
                    resp=JSON.parse(resp);
                    if(resp.res){
                        location.reload();
                    }else {
                        alertAdvertencia("No se pudo Guardar ")
                    }

                }
            });
        })
    })
</script>
</body>
</html>
