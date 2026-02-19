<?php include('fragments/head-app.php')?>
<?php

$listaAs = $conexion->query("select * from reuniones_exclusivas ")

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
                        <h1 class="m-0">Reuniones Exclusivas</h1>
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
                                        <h2>Reuniones Exclusivas</h2>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button data-toggle="modal" data-target="#modal-asesoAdd" id="cuardar-dom" class="btn btn-primary"> Agregar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div>
                                    <table id="table-asesoramientos-ftp" class="text-center table table-bordered table-sm">
                                        <thead>
                                        <tr>
                                            <th></th>
                                            <th>Bloque</th>
                                            <th>Titulo</th>
                                            <th>Fecha</th>
                                            <th>Contenido</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        foreach ($listaAs as $item){ ?>

                                            <tr>
                                                <td><?=$item['reunione_exclusiva_id']?></td>
                                                <td><?=$item['bloque']?></td>
                                                <td><?=$item['titulo']?></td>
                                                <td><?=$item['fecha']?></td>
                                                <td><a class="btn btn-success btn-sm" href="<?=URL::to('/admin/reuniones/exclusivas/detalle/'.$item['reunione_exclusiva_id'])?>"><i class="fa fa-align-justify"></i></a></td>
                                                <td><button class="btn-edt btn btn-info btn-sm" data-item="<?=$item['reunione_exclusiva_id']?>"><i class="fa fa-edit"></i></button></td>
                                                <td><button class="btn-del btn btn-danger btn-sm" data-item="<?=$item['reunione_exclusiva_id']?>"><i class="fa fa-times"></i></button></td>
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
<div class="modal fade" id="modal-asesoAdd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Nuevo Item</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="from-sve">
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label>Titulo</label>
                            <input name="titulo" required type="text" class="form-control">
                        </div>
                        <div class="form-group col-md-12">
                            <label>Bloque</label>
                            <select name="bloque" required class="form-control">
                                <option value="Trimestral">Trimestral</option>
                                <option value="Anual">Anual</option>
                                <option value="Mensual">Mensual</option>
                            </select>
                        </div>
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
<div class="modal fade" id="modal-asesoedt" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar Item</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="from-edt">
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" name="asesoramiento" id="aseso-adt">
                        <div class="form-group col-md-12">
                            <label>Titulo</label>
                            <input id="titulo-adt" name="titulo" required type="text" class="form-control">
                        </div>
                        <div class="form-group col-md-12">
                            <label>Bloque</label>
                            <select id="catego_adt" name="bloque" required class="form-control">
                                <option value="Trimestral">Trimestral</option>
                                <option value="Anual">Anual</option>
                                <option value="Mensual">Mensual</option>
                            </select>
                        </div>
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
    var temp
    $(document).ready(function() {
        $("#table-asesoramientos-ftp").on("click",".btn-del", function(e) {
            const child=$(e.currentTarget).attr('data-item')
            _ajax("/ajs/reunionExclusiva/del","POST",
                {asesoramiento:child},
                function (resp){
                    console.log(resp);
                    location.reload()
                }
            )
        })
        $("#table-asesoramientos-ftp").on("click",".btn-edt", function(e) {
            const child=$(e.currentTarget).closest('tr').children()
            $("#modal-asesoedt").modal("show")
            $("#aseso-adt").val(child.eq(0).text())
            $("#titulo-adt").val(child.eq(2).text())
            $("#catego_adt").val(child.eq(1).text())
        })

        $("#from-edt").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/reunionExclusiva/edt","POST",
                $(this).serialize(),
                function (resp) {
                    console.log(resp);
                    location.reload()
                }
            )
        })

        $("#from-sve").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/reunionExclusiva/add","POST",
                $(this).serialize(),
                function (resp) {
                    console.log(resp);
                    location.reload()
                }
            )
        })

        $("#table-asesoramientos-ftp").DataTable()
    })
</script>

</body>
</html>
