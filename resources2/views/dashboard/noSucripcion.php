<?php include "fragments/head-app.php"?>


<?php

$plataformaData = $conexion->query("select * from plataforma where plataforma_id='1'")->fetch_assoc();



?>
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
                            <h6 class="page-title">DashBoard</h6>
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
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4"> </h4>
                                <div class="row">
                                    <div class="col-lg-12 text-center">
                                        <h2>Para ver esta información debes mejorar tu suscripción</h2>
                                        <a href="<?=URL::to('/club')?>" class="btn btn-primary">Ver suscripciones</a>
                                    </div>
                                </div>
                                <!-- end row -->
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>

        <div class="modal fade" id="modal-video-manual" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">Video Manual</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <video id="video-manual-v" style="max-width: 100%;" controls>
                            <source src="<?=URL::to("/file/multimedia/".$plataformaData['video_manual'])?>"  >
                        </video>
                    </div>
                </div>
            </div>
        </div>

        <?php include 'fragments/footer.php'?>
    </div>
</div>


<!-- Right bar overlay-->
<div class="rightbar-overlay"></div>


<?php include 'fragments/footer-app.php'?>
<script>
    $(document).ready(function () {
        <?php

        if (URL::getFull()=='https://invalor.pe/dashboard'){
            if(strlen($plataformaData['video_manual'])>3){
                if ($plataformaData['visual_video_manual']=='1'){
                    echo '$("#modal-video-manual").modal("show");';
                }
            }
        }

        ?>
    })
</script>
</body>
</html>