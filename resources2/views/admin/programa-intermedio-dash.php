<?php include('fragments/head-app.php')?>
<?php

$listaModulos=$conexion->query("select * from programa_intermedio where estado=1")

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
                        <h1 class="m-0">Programa</h1>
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
                                    <div class="col-md-6">
                                        <h3>Programa Intermedio</h3>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button  data-toggle="modal" data-target="#registro-modulo" id="cuardar-dom" class="btn btn-primary"> Agregar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="condent-don-html">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <table id="tabala-modulo" class="table table-bordered table-sm text-center">
                                                <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>Modulo</th>
                                                    <th>Fecha</th>
                                                    <th>Contenido</th>
                                                    <th></th>
                                                    <th></th>

                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                foreach ($listaModulos as $modulo) {   ?>
                                                    <tr>
                                                        <td><?= $modulo['programa_intermedio_id']?></td>
                                                        <td><?= $modulo['titulo']?></td>
                                                        <td><?= $modulo['fecha']?></td>
                                                        <td><button onclick="listaDetalleModulo(<?= $modulo['programa_intermedio_id']?>)" class="btn-sm btn btn-success"><i class="fa fa-align-justify"></i></button></td>
                                                        <td><button onclick="infoModulo(<?= $modulo['programa_intermedio_id']?>)" class="btn btn-info btn-sm"><i class="fa fa-edit"></i></button></td>
                                                        <td><button onclick="EliminarModulo(<?= $modulo['programa_intermedio_id']?>)" class="btn btn-danger btn-sm"><i class="fa fa-times"></i></button></td>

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

<!-- Modal -->
<div class="modal fade" id="modal-udt-item" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Item</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form-editar-item">
                <input type="hidden" name="item" id="item-tem-add">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Titulo</label>
                        <input id="item-titulo-ad" required type="text" name="titulo" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </form>

        </div>
    </div>
</div>
<div class="modal fade" id="modal-add-item" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Item</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form-nuevo-item">
                <input type="hidden" name="modulo" id="modulo-tem-add">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Titulo</label>
                        <input required type="text" name="titulo" class="form-control">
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
<div class="modal fade" id="registro-modulo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Modulo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="from-modulo">
                <div class="modal-body">

                    <div class="form-group">
                        <label >Modulo</label>
                        <input name="titulo" required type="text" class="form-control" >
                    </div>
                    <div class="form-group">
                        <label >Descripcion</label>
                        <textarea name="descripcion" class="form-control" ></textarea>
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
<div class="modal fade" id="modal-detalle-modulo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Detalle Modulo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12 text-right p-2">
                        <button onclick="agregarItem()" class="btn btn-primary">Agregar</button>
                    </div>
                    <div class="col-md-12">
                        <table id="table-deta-modules" class=" text-center table table-bordered table-sm">
                            <thead>
                            <tr>
                                <th></th>
                                <th>Titulo</th>
                                <th>Contenido</th>
                                <th></th>
                                <th></th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
    </div>
<div class="modal fade" id="udt-modulo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Modulo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="from-modulo-adt">
                <div class="modal-body">
                    <input id="moduloeid" type="hidden" name="modulo" >
                    <div class="form-group">
                        <label >Modulo</label>
                        <input id="titulo-modulo" name="titulo" required type="text" class="form-control" >
                    </div>
                    <div class="form-group">
                        <label >Descripcion</label>
                        <textarea id="descripcion-modulo" name="descripcion" class="form-control" ></textarea>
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
    var moduloE
    function agregarItem( ) {
        $("#modal-detalle-modulo").modal("hide");
        $("#modal-add-item").modal("show");
    }

    function listaDetalleModulo(modulo){
        $("#modulo-tem-add").val(modulo)
        moduloE=modulo
        _ajax("/ajs/programa/intermedio/detalle/list","POST",
            {modulo},
            function (resp) {
                tableDeta.rows().remove().draw(false)
                $("#modal-detalle-modulo").modal("show");
                console.log(resp);
                resp.forEach(function (elm) {
                    tableDeta.row.add([
                        elm.programa_detalle_id,
                        elm.titulo,
                        elm.programa_detalle_id,
                        elm.programa_detalle_id,
                        elm.programa_detalle_id
                    ]).draw(false)
                })
            }
        )
    }
    function EliminarModulo(modulo){
        _ajax("/ajs/programa/intermedio/del","POST",
            {modulo},
            function (resp) {
                console.log(resp);
                location.reload()
            }
        )
    }
    function infoModulo(modulo){
        _ajax("/ajs/programa/intermedio/info","POST",
            {modulo},
            function (resp) {
                $("#udt-modulo").modal("show")
                console.log(resp);
                $("#moduloeid").val(resp.programa_intermedio_id)
                $("#titulo-modulo").val(resp.titulo)
                $("#descripcion-modulo").val(resp.descripcion)
            }
        )
    }
    function eliminarItemDetalle(item){
        _ajax("/ajs/programa/intermedio/detalle/del","POST",
            {item},
            function (resp) {
                console.log(resp);
                listaDetalleModulo(moduloE)
            }
        )
    }
    function infoitemModulo(item) {
        _ajax("/ajs/programa/intermedio/detalle/info","POST",
            {item},
            function (resp) {
                console.log(resp);
                $("#modal-detalle-modulo").modal("hide")
                $("#modal-udt-item").modal("show")
                $("#item-tem-add").val(resp.programa_detalle_id)
                $("#item-titulo-ad").val(resp.titulo)
                $("#item-tem-add").form()
            }
        )
    }
    var tableDeta
    $(document).ready(function() {

        $("#form-editar-item").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/programa/intermedio/detalle/udt2","POST",
                $(this).serialize(),
                function (resp) {
                    console.log(resp);
                    listaDetalleModulo(moduloE)
                    $("#modal-udt-item").modal("hide");
                }
            )
        })

        $("#form-nuevo-item").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/programa/intermedio/detalle/add","POST",
                $(this).serialize(),
                function (resp) {
                    console.log(resp);
                    listaDetalleModulo(moduloE)
                    $("#modal-add-item").modal("hide");
                }
            )
        })

        $('#modal-add-item').on('hidden.bs.modal', function (e) {
            $("#modal-detalle-modulo").modal("show");
        })
        $('#modal-udt-item').on('hidden.bs.modal', function (e) {
            $("#modal-detalle-modulo").modal("show");
        })

        $("#tabala-modulo").DataTable()
        tableDeta=$("#table-deta-modules").DataTable({
            columnDefs:[
                {
                    targets:2,
                    render(data){
                        return '<a href="'+_URL+'/admin/programa/intermedio/detalle/'+data+'" class="btn btn-success"><i class="fa fa-align-justify"></i></a>';
                    }
                },
                {
                    targets:3,
                    render(data){
                        return '<button onclick="infoitemModulo('+data+')" class="btn btn-info"><i class="fa fa-edit"></i></button>';
                    }
                },
                {
                    targets:4,
                    render(data){
                        return '<button onclick="eliminarItemDetalle('+data+')" class="btn btn-danger"><i class="fa fa-times"></i></button>';
                    }
                }
            ]
        })
        $("#from-modulo").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/programa/intermedio/add","POST",
                $(this).serialize(),
                function (resp) {
                    console.log(resp);
                    location.reload()
                }
            )
        })
        $("#from-modulo-adt").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/programa/intermedio/udt","POST",
                $(this).serialize(),
                function (resp) {
                    console.log(resp);
                    location.reload()
                }
            )
        })
    })
</script>
</body>
</html>
