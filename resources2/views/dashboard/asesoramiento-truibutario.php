<?php include "fragments/head-app.php"?>
<?php
$listaRenta4=$conexion->query("select * from asesoramiento_tributario  order by tributario_id desc ");
?>
<style>
    .border-box-card {
        border-radius: 12px;
        box-shadow: -1px 2px 15px -7px rgba(0, 0, 0, 0.75);
        -webkit-box-shadow: -1px 2px 15px -7px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: -1px 2px 15px -7px rgba(0, 0, 0, 0.75);
    }
    .car-box:hover{
        cursor: pointer;
        box-shadow: 0px 5px 18px -4px rgba(0,0,0,0.75);
        -webkit-box-shadow: 0px 5px 18px -4px rgba(0,0,0,0.75);
        -moz-box-shadow: 0px 5px 18px -4px rgba(0,0,0,0.75);
    }
</style>
</head>
</head>

<body data-topbar="dark" data-layout="horizontal" data-layout-size="boxed">
<div id="layout-wrapper">
    <!-- Header START -->
    <?php include "fragments/header.php"?>
    <!-- Header END -->

    <!-- Side Nav START -->
    <?php include "fragments/side-nav.php"?>
    <!-- Side Nav END -->
    <div class="main-content">


        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="page-title-box">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="page-title">Asesoramiento: Tributario</h6>
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript:void(0)">DashBoard</a></li>
                                <li hidden class="breadcrumb-item"><a href="#">Horizontal</a></li>
                                <li hidden class="breadcrumb-item active" aria-current="page">Boxed Layout</li>
                            </ol>
                        </div>
                        <div class="col-md-4">
                            <div  class="float-end d-none d-md-block">
                                <div hidden class="dropdown">
                                    <button class="btn btn-primary  dropdown-toggle" type="button"
                                            id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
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
                    <?php
                    foreach ($listaRenta4 as $item){  ?>

                        <div class="col-md-12">
                            <div class="card border-box-card" style="">

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="ratio ratio-4x3">
                                                <?php
                                                //Tools::prettyPrint($item['video']);
                                                if (strpos($item['video'], 'youtube') !== false){ ?>

                                                    <iframe src="<?=$item['video']?>"></iframe>
                                                    <?php
                                                }elseif (strpos($item['video'], 'invalor') !== false){
                                                    $tempFil = explode("/-*-/",$item['video']);
                                                    ?>

                                                    <video
                                                            controlslist="nodownload"

                                                            class="video-js videojs-bin col-md-12"
                                                            controls
                                                            preload="auto"
                                                            height="300"

                                                            data-setup="{}"
                                                    >
                                                        <source src="<?=URL::to("file/multimedia/".$tempFil[1])?>"  />


                                                    </video>

                                                    <?php
                                                }else{   ?>
                                                    <?=$item['video']?>
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            <h2  style="font-weight: bold;"><?=$item['titulo']?></h2>
                                            <p><?=$item['descripcion']?></p>
                                            <?php
                                            if (strlen($item['linkzoon'])>0){ ?>
                                                    <h4>Reunion</h4>
                                                <p>

                                                    <strong>Fecha: </strong><?=Tools::formatoFechaVisualAbr($item['fecha'])?><br>
                                                    <a href="<?=$item['linkzoon']?>"><?=$item['linkzoon']?></a>
                                                </p>
                                                <?php
                                            }
                                            ?>


                                            <div class="row">
                                                <?php
                                                if (is_string($item['archivos'])){
                                                    $archivos= json_decode($item['archivos'],true);
                                                    foreach($archivos as $archivo){

                                                        ?>
                                                        <div class="col-lg-6">
                                                            <a target="_blank" href="<?=URL::to('file/mifiles/'.$archivo['file'])?>">
                                                                <div class="card card-body car-box">
                                                                    <div class="row">
                                                                        <div class="col-3">
                                                                            <i class="<?=Tools::tipofile($archivo['tipo'])?>" style="font-size: 68px;"></i>
                                                                        </div> <div class="col-9">
                                                                            <h4 class="card-title"><?=$archivo['nombre']?></h4>
                                                                            <p class="card-text"></p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </a>

                                                        </div>
                                                        <?php
                                                    }

                                                }

                                                ?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>

            </div>
        </div>

        <?php include 'fragments/footer.php'?>
    </div>
</div>


<!-- Right bar overlay-->
<div class="rightbar-overlay"></div>


<?php include 'fragments/footer-app.php'?>
<script src="https://unpkg.com/video.js/dist/video.js"></script>
<script src="https://unpkg.com/@videojs/http-streaming/dist/videojs-http-streaming.js"></script>

<script>
    $(document).ready(function() {
        $(".videojs-bin").on("contextmenu",function (evt) {
            evt.preventDefault();
        })
    })
</script>
</body>
</html>