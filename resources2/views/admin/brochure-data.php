<?php

include('fragments/head-app.php');

$sql="select bc.*,c.nombre nom_broch from brochure_datas bc
join cursos c on c.curso_id = bc.id_curso
";

$lista_broch = $conexion->query($sql);

?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div style="display: none" id="loader-menor">
    <div class="loadingio-spinner-rolling-470f67c8yf3">
        <div class="ldio-5fswx0mgej3">
            <div></div>
        </div>
    </div>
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
                        <h1 class="m-0">Brochure Data</h1>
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
                                    <div class="col-md-6">
                                        <h3 class="">Brochure Base De Datos</h3>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button id="brochure-impor-exel" class="btn btn-primary"><i class="fa fa-file-excel"></i> Imprimir</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="tabla-brochure" class="table table-bordered table-sm text-center">
                                    <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Telefono</th>
                                        <th>Brochure</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach ($lista_broch as $broch){  ?>
                                        <tr>
                                            <td><?=Tools::formatoFechaVisualAbr($broch['fecha'])?></td>
                                            <td><?=$broch['nombres']?></td>
                                            <td><?=$broch['email']?></td>
                                            <td><?=$broch['telefono']?></td>
                                            <td><?=$broch['nom_broch']?></td>
                                            <td></td>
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
<!-- ./wrapper -->
<?php include 'fragments/footer-app.php'?>

<script>
    $(document).ready(function() {
        $("#tabla-brochure").DataTable({})
        $("#brochure-impor-exel").click(function () {
            $("#loader-menor").show()
            _ajax("/ajs/admin/generar/exel/data","POST",{},
                function (resp) {
                    console.log(resp);
                    window.open(_URL+"/file/temp/"+resp.nombre)
                }
            )
        })
    })
</script>

</body>
</html>
