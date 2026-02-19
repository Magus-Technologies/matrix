<?php include "fragments/head-app.php" ?>

<?php

//$conexion = (new Conexion())->getConexion();
$cursos = [];
if ($suscripActual == 4) {
    $cursos = $conexion->query("SELECT 1 AS 'estado_c',  c.* FROM cursos c where c.estado=1");
} else {
    $cursos = $conexion->query("SELECT cc.estado as 'estado_c',  c.* ,cc.fecha_compra as incio FROM
compra_curso cc join cursos c on c.curso_id = cc.id_curso 
where cc.id_usuario='{$_SESSION['usuario-inv']}' and c.estado <> 2 and  c.estado=1 AND cc.estado_curso = '1'");
}


?>


<style>
    .box-curso-sel:hover {
        cursor: pointer;
        box-shadow: 2px 3px 17px 0px rgba(0, 0, 0, 0.75);
        -webkit-box-shadow: 2px 3px 17px 0px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: 2px 3px 17px 0px rgba(0, 0, 0, 0.75);
    }
</style>


</head>

<body data-topbar="dark" data-layout="horizontal" data-layout-size="boxed">
    <div id="layout-wrapper">
        <!-- Header START -->
        <?php include "fragments/header3.php" ?>
        <!-- Header END -->

        <!-- Side Nav START -->
        <?php include "fragments/side-nav2.php" ?>
        <!-- Side Nav END -->
        <div class="main-content">


            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="page-title-box">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h6 class="page-title">Mis Cursos</h6>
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

                        <div class="card2">

                            <div class="card-body2">
                                <div class="row">
                                    <?php
                                    foreach ($cursos  as $curso) {  ?>

                                        <div class="col-md-4">
                                            <a href="javascript:miCursoSeleccion(<?= $curso['estado_c'] ?>,<?= $curso['curso_id'] ?>)">
                                                <div style="border: 1px solid #e9e9e9;" class="card box-curso-sel">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between">
                                                            <div class="media">
                                                                <div class="avatar avatar-image rounded">
                                                                    <img style="max-width: 100%;" src="<?= URL::to('file/cursos/' . $curso['img']) ?>" alt="">
                                                                </div>
                                                                <div class="m-l-10">
                                                                    <h5 class="m-b-0"><?= $curso['nombre'] ?></h5>
                                                                    <span class="text-muted font-size-13">31 Tasks</span>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown dropdown-animated scale-left">

                                                            </div>
                                                        </div>
                                                        <p class="m-t-25" style="text-align: justify"><?= $curso['descripcion'] ?></p>
                                                        <div class="m-t-30">

                                                            <div class="d-flex justify-content-between">
                                                                <span class="font-weight-semibold"><strong>Modalidad:</strong> <?= $curso['modalidad'] ?></span>
                                                            </div>
                                                           
                                                            <?php

                                                           /*  $proximoYear = date($curso['incio'], strtotime('+1 years')); */
                                                            $nuevafecha = strtotime('+1 year', strtotime($curso['incio'])); //Se añade un año mas
                                                            $nuevafecha = date('Y-m-d', $nuevafecha);
                                                         /*    var_dump($nuevafecha);
                                                            echo "<pre>";
                                                            var_dump($curso['incio']);
                                                            die(); */
                                                            ?>
                                                            <div class="d-flex justify-content-between">
                                                                <span class="font-weight-semibold"><strong>Vencimiento</strong> <?= $nuevafecha ?></span>
                                                            </div>

                                                        </div>
                                                        <div class="m-t-20">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <div>
                                                                    <?php

                                                                    if ($curso['estado_c'] == '1') {
                                                                        echo '<span class="badge badge-pill badge-cyan">Completo</span>';
                                                                    } elseif ($curso['estado_c'] == '2') {
                                                                        echo '<span class="badge badge-pill badge-warning">Sin confirmar</span>';
                                                                    }

                                                                    ?>
                                                                </div>
                                                                <div>
                                                                    <a class="m-r-5" href="javascript:void(0);" data-toggle="tooltip" title="Pamela Wanda">
                                                                        <div class="avatar avatar-image avatar-sm">
                                                                            <img style="max-width: 100%" src="<?= URL::to('public/assets/images/favicons/favi1.png') ?>" alt="">
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>

                                        </div>
                                    <?php
                                    }
                                    ?>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <?php include 'fragments/footer.php' ?>
        </div>
    </div>


    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>


    <?php include 'fragments/footer-app.php' ?>
    <script>
        function miCursoSeleccion(std, curso) {
            console.log(std);
            if (std == 1) {
                location.href = _URL + "/dashboard/curso/" + curso;
            } else {
                alertAdvertencia("Aun no se ha confirmado su compra ")
            }
        }
        $(document).ready(function() {

        })
    </script>
</body>

</html>