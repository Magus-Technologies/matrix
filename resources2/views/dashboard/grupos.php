<?php include "fragments/head-app.php";
$conexion = (new Conexion())->getConexion();
$idUsuario = $_SESSION['usuario-inv'];
$sqlAllGrupos = "SELECT * FROM grupos";
$rowSus = $conexion->query($sqlAllGrupos);

/* echo "<pre>";
var_dump($rowSus);
die();   */
//
$sqlGurposMasivos = "SELECT * FROM grupos WHERE tipo_grupo ='M'";
$rowSusMasivos = $conexion->query($sqlGurposMasivos);
?>
<style>
    .file:hover {
        cursor: pointer;
        box-shadow: 2px 5px 14px -1px rgba(0, 0, 0, 0.75);
        -webkit-box-shadow: 2px 5px 14px -1px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: 2px 5px 14px -1px rgba(0, 0, 0, 0.75);
    }
</style>
</head>

<body data-topbar="dark" data-layout="horizontal" data-layout-size="boxed">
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
                                <h6 class="page-title">Grupos</h6>
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">DashBoard</a></li>
                                    <li hidden class="breadcrumb-item"><a href="#">Horizontal</a></li>
                                    <li hidden class="breadcrumb-item active" aria-current="page">Boxed Layout</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                    <!-- end page title -->

                    <style>
                        .abrirURL {
                            cursor: pointer;
                        }
                    </style>
                    <?php if ($suscripActual == '1') { ?>
                        <div class="row justify-content-md-center">
                            <?php
                            foreach ($rowSusMasivos as $row) : ?>
                                <a href="<?php echo $row['url'] ?>" target="_blank" style="color:white">
                                    <div class="col-md-4">
                                        <div class="card bg-info">
                                            <div class="text-center text-white py-4">
                                                <h2><?php echo $row['nombre'] ?></h2>
                                                <p class="font-size-14 pt-1"> </p>
                                                <p class="text-white-50 mb-0"> <a href="<?php echo $row['url'] ?>" class="text-white">Unirse</a></p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach ?>
                        </div>

                    <?php } else { ?>

                        <div class="row justify-content-md-center">
                            <?php
                            foreach ($rowSus as $row) : ?>
                                <div class="col-md-4">
                                    <div class="card bg-success abrirURL" href="<?php echo $row['url'] ?>">
                                        <div class="text-center text-white py-4">
                                            <h2><?php echo $row['nombre'] ?></h2>
                                            <p class="font-size-14 pt-1"> </p>
                                            <p class="text-white-50 mb-0"> <a href="<?php echo $row['url'] ?>" class="text-white">Unirse</a></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach ?>
                        </div>
                    <?php } ?>


                </div>
            </div>

            <?php include 'fragments/footer.php' ?>
        </div>
    </div>


    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>


    <?php include 'fragments/footer-app.php' ?>
    <script src="https://unpkg.com/video.js/dist/video.js"></script>
    <script src="https://unpkg.com/@videojs/http-streaming/dist/videojs-http-streaming.js"></script>

    <script>
        $(document).ready(function() {
            $('.abrirURL').click(function() {
                window.open($(this).attr('href'))
               /*  location.href = $(this).attr('href') */
            })
        })
    </script>
</body>

</html>