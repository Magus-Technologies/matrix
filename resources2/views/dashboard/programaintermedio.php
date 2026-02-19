<?php

$conexion = (new Conexion())->getConexion();

$contenidos=$conexion->query("select * from programa_intermedio  where  estado=1");

//Tools::prettyPrint($curso);

?>
<?php include "fragments/head-app.php"?>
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
                            <h6 class="page-title">Programa Intermedio</h6>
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
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header ">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h3>Programa Intermedio</h3>
                                    </div>
                                    <div class="col-md-6 text-right">
                                    </div>
                                </div>

                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 text-center">
                                        <h3>Modulos</h3>
                                    </div>
                                    <div class="col-md-12">
                                        <ul class="timeline list-unstyled">
                                            <?php
                                            $secuencia=true;
                                            $contador=0;
                                            foreach ($contenidos as $cont){
                                                //Tools::prettyPrint($cont);
                                                $secuencia=!$secuencia;
                                                $contador++;

                                                $isConte=false;


                                                ?>
                                                <li class="timeline-list <?=$secuencia?'right clearfix':''?>">
                                                    <div <?=$isConte?' onclick="selConteDCurso('.$contador.')" ':''?>  class="cd-timeline-content p-4 <?=$isConte?'file':''?>">
                                                        <h5 id="titulom-<?=$contador?>" class="mb-3"><?=$cont['titulo']?></h5>
                                                        <p class="mb-2 "><?=$cont['descripcion']?></p>
                                                        <p class="mb-0 text-center">
                                                            <a href="<?=URL::to('/dashboard/prointermedio/'.$cont['programa_intermedio_id'])?>" class="btn btn-primary btn-rounded waves-effect waves-light m-t-5">Ver Modulo</a>

                                                        </p>
                                                        <div class="date bg-primary">
                                                            <h4><?=$contador?></h4>
                                                            <p class="mb-0 text-white-50"></p>
                                                        </div>
                                                        <div id="itendeta-<?=$contador?>" style="display: none"><?=$cont['contenido']?></div>
                                                    </div>
                                                </li>
                                                <?php
                                            }
                                            ?>

                                        </ul>

                                    </div>
                                </div>
                            </div>
                        </div>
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

</body>
</html>