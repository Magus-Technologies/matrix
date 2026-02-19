<?php include "fragments/head-app.php" ?>
<?php
$sql = "SELECT * FROM archivos_operaciones where estado='1' order by fecha desc";
$listaArchi = $conexion->query($sql);

$listaOpera=$conexion->query("select * from graf_nuestra_ope");

$datoGraf= $conexion->query("select * from grafico_datos where grafico_id=1")->fetch_assoc()['contenido'];

$plataformaData = $conexion->query("select * from plataforma where plataforma_id='1'")->fetch_assoc();

?>
<style>
    .car-box:hover{
        cursor: pointer;
        box-shadow: 0px 5px 18px -4px rgba(0,0,0,0.75);
        -webkit-box-shadow: 0px 5px 18px -4px rgba(0,0,0,0.75);
        -moz-box-shadow: 0px 5px 18px -4px rgba(0,0,0,0.75);
    }
</style>
</head>


<body data-topbar="dark" data-layout="horizontal" data-layout-size="boxed">
<!-- Begin page -->
<div id="layout-wrapper">

    <?php include "fragments/header.php" ?>

    <?php include "fragments/side-nav.php" ?>

    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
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
                            <div class="float-end d-none d-md-block">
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

                <?php

                if ($_SESSION['usuario-suscripcion']>1){ ?>
                    <div class="row  justify-content-md-center">
                        <?php
                        $tempJson=json_decode($datoGraf,true);
                        $contador=0;
                        foreach ($tempJson['column'] as $item){
                            $datosT=$tempJson['valores'][$contador];
                            $porcentual=0;
                            $isMOvi=true;
                            if (count($datosT)>2){
                                $pLast=$datosT[0];
                                $Last=$datosT[count($datosT)-1];
                                if ($pLast<$Last){
                                    $porcentual=(($Last*100)/$pLast)-100;
                                }else{
                                    $porcentual=100-(($Last*100)/$pLast);
                                    $isMOvi=false;
                                }
                                $porcentual= number_format($porcentual,2,'.',',');
                            }
                            $numero_mostrar = number_format($datosT[count($datosT)-1],2,".",",");
                            ?>

                            <div  class="col-md">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-start mini-stat-img me-4">
                                                <img src="<?= URL::to('public/dashboard/assets/images/services-icon/03.png') ?>"
                                                     alt="">
                                            </div>
                                            <h5 class="font-size-16 text-uppercase text-white-50"><?=$item?></h5>
                                            <h4 class="fw-medium font-size-24"><?=$numero_mostrar?> <i
                                                        class="mdi <?=$isMOvi?'mdi-arrow-up text-success':'mdi-arrow-down text-danger'?>  ms-2"></i></h4>
                                            <div class="mini-stat-label  <?=$isMOvi?'bg-success':'bg-danger'?>">
                                                <p class="mb-0"> <?=$porcentual?>%</p>
                                            </div>
                                        </div>
                                        <div class="pt-2">
                                            <div class="float-end">
                                                <a href="#" class="text-white-50"><i class="mdi mdi-arrow-right h5"></i></a>
                                            </div>

                                            <p class="text-white-50 mb-0 mt-1"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                            $contador++;
                        }
                        ?>
                        <div hidden class="col-xl-3 col-md-6">
                            <div class="card mini-stat bg-primary text-white">
                                <div class="card-body">
                                    <div class="mb-4">
                                        <div class="float-start mini-stat-img me-4">
                                            <img src="<?= URL::to('public/dashboard/assets/images/services-icon/01.png') ?>"
                                                 alt="">
                                        </div>
                                        <h5 class="font-size-16 text-uppercase text-white-50">Orders</h5>
                                        <h4 class="fw-medium font-size-24">1,685 <i
                                                    class="mdi mdi-arrow-up text-success ms-2"></i></h4>
                                        <div class="mini-stat-label bg-success">
                                            <p class="mb-0">+ 12%</p>
                                        </div>
                                    </div>
                                    <div class="pt-2">
                                        <div class="float-end">
                                            <a href="#" class="text-white-50"><i class="mdi mdi-arrow-right h5"></i></a>
                                        </div>

                                        <p class="text-white-50 mb-0 mt-1">Since last month</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div hidden class="col-xl-3 col-md-6">
                            <div class="card mini-stat bg-primary text-white">
                                <div class="card-body">
                                    <div class="mb-4">
                                        <div class="float-start mini-stat-img me-4">
                                            <img src="<?= URL::to('public/dashboard/assets/images/services-icon/02.png') ?>"
                                                 alt="">
                                        </div>
                                        <h5 class="font-size-16 text-uppercase text-white-50">Revenue</h5>
                                        <h4 class="fw-medium font-size-24">52,368 <i
                                                    class="mdi mdi-arrow-down text-danger ms-2"></i></h4>
                                        <div class="mini-stat-label bg-danger">
                                            <p class="mb-0">- 28%</p>
                                        </div>
                                    </div>
                                    <div class="pt-2">
                                        <div class="float-end">
                                            <a href="#" class="text-white-50"><i class="mdi mdi-arrow-right h5"></i></a>
                                        </div>

                                        <p class="text-white-50 mb-0 mt-1">Since last month</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div hidden class="col-xl-3 col-md-6">
                            <div class="card mini-stat bg-primary text-white">
                                <div class="card-body">
                                    <div class="mb-4">
                                        <div class="float-start mini-stat-img me-4">
                                            <img src="<?= URL::to('public/dashboard/assets/images/services-icon/04.png') ?>"
                                                 alt="">
                                        </div>
                                        <h5 class="font-size-16 text-uppercase text-white-50">Product Sold</h5>
                                        <h4 class="fw-medium font-size-24">2436 <i
                                                    class="mdi mdi-arrow-up text-success ms-2"></i></h4>
                                        <div class="mini-stat-label bg-warning">
                                            <p class="mb-0">+ 84%</p>
                                        </div>
                                    </div>
                                    <div class="pt-2">
                                        <div class="float-end">
                                            <a href="#" class="text-white-50"><i class="mdi mdi-arrow-right h5"></i></a>
                                        </div>

                                        <p class="text-white-50 mb-0 mt-1">Since last month</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->

                    <div class="row">
                        <div class="col-xl-9">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title mb-4">Nuestras Operaciones</h4>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div>
                                                <canvas id="chart-with-area"></canvas>

                                            </div>
                                        </div>
                                    </div>
                                    <!-- end row -->
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title mb-4">Historial De Operaciones</h4>
                                    <div class="table-responsive">
                                        <table id="table-inds" class="text-center table table-hover table-bordered table-centered table-nowrap mb-0">
                                            <thead style="background-color: #00408c;color: white;">
                                            <tr>
                                                <th>Fecha</th>
                                                <th>Portafolio</th>
                                                <th>Operación</th>
                                                <th>Mercado</th>
                                                <th>Ticker</th>
                                                <th>Precio</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            foreach ($listaOpera as $op){ ?>
                                                <tr>
                                                    <th><?=$op['fecha']?></th>
                                                    <td><?=$op['portafolio']?></td>
                                                    <td><?=$op['operacion']?></td>
                                                    <td><?=$op['mercado']?></td>
                                                    <td><?=$op['ticker']?></td>
                                                    <th><?=$op['precio']?></th>
                                                </tr>

                                                <?php
                                            }

                                            ?>


                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- end card -->
                        </div>

                        <div class="col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div>
                                        <h4 class="card-title mb-4">DOCUMENTACIÓN</h4>
                                    </div>
                                    <div class="row" style="max-height: 625px;overflow: auto;">
                                        <?php
                                        foreach ($listaArchi as $archive) {  ?>

                                            <div class="col-md-12">
                                                <a target="_blank" href="<?=URL::to('/file/mifiles/'.$archive['archivo'])?>">
                                                    <div class="card card-body car-box">
                                                        <div class="row">
                                                            <div class="col-3"><i class="<?=Tools::tipofile($archive['tipo'])?>"
                                                                                  style="font-size: 68px;"></i></div>
                                                            <div class="col-9"><h4 class="card-title"><?=$archive['titulo']?></h4>
                                                                <p class="card-text"><?=$archive['fecha']?></p></div>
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

                    <?php
                }else{
                ?>
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4"> </h4>
                                <div class="row">
                                    <div class="col-lg-12 text-center">
                                         <h2>Debes de actualizar tu Suscripción para ver esta información</h2>
                                        <a href="<?=URL::to('/club')?>" class="btn btn-primary">Ver suscripciones</a>
                                    </div>
                                </div>
                                <!-- end row -->
                            </div>
                        </div>
                    </div>
                </div>

                    <?php
                }

                ?>


                <!-- end row -->


            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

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
    <!-- end main content-->

</div>
<!-- END layout-wrapper -->

<!-- Right Sidebar -->
<div class="right-bar">
    <div data-simplebar class="h-100">
        <div class="rightbar-title px-3 py-4">
            <a href="javascript:void(0);" class="right-bar-toggle float-end">
                <i class="mdi mdi-close noti-icon"></i>
            </a>
            <h5 class="m-0">Settings</h5>
        </div>

        <!-- Settings -->
        <hr class="mt-0"/>
        <h6 class="text-center">Choose Layouts</h6>

        <div class="p-4">
            <div class="mb-2">
                <img src="assets/images/layouts/layout-1.jpg" class="img-fluid img-thumbnail" alt="">
            </div>
            <div class="form-check form-switch mb-3">
                <input type="checkbox" class="form-check-input theme-choice" id="light-mode-switch" checked/>
                <label class="form-check-label" for="light-mode-switch">Light Mode</label>
            </div>

            <div class="mb-2">
                <img src="assets/images/layouts/layout-2.jpg" class="img-fluid img-thumbnail" alt="">
            </div>
            <div class="form-check form-switch mb-3">
                <input type="checkbox" class="form-check-input theme-choice" id="dark-mode-switch"
                       data-bsStyle="assets/css/bootstrap-dark.min.css"
                       data-appStyle="assets/css/app-dark.min.css"/>
                <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
            </div>

            <div class="mb-2">
                <img src="assets/images/layouts/layout-3.jpg" class="img-fluid img-thumbnail" alt="">
            </div>
            <div class="form-check form-switch mb-5">
                <input type="checkbox" class="form-check-input theme-choice" id="rtl-mode-switch"
                       data-appStyle="assets/css/app-rtl.min.css"/>
                <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
            </div>
            <div class="d-grid">
                <a href="https://1.envato.market/grNDB" class="btn btn-primary mt-3" target="_blank"><i
                            class="mdi mdi-cart me-1"></i> Purchase Now</a>
            </div>
        </div>

    </div> <!-- end slimscroll-menu-->
</div>
<!-- /Right-bar -->

<!-- Right bar overlay-->
<div class="rightbar-overlay"></div>

<?php
include "fragments/footer-app.php";
?>
<!--<script src="<?= URL::to('public/dashboard/assets/js/pages/dashboard.init.js?v2') ?>"></script>-->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/hammerjs@2.0.8"></script>

<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom"></script>
<script>
    var datosobj=JSON.parse('<?=$datoGraf?>');
    var grafico;
    $(document).ready(function (){
        <?php
        if(strlen($plataformaData['video_manual'])>3){
            if ($plataformaData['visual_video_manual']=='1'){
                echo '$("#modal-video-manual").modal("show");';
            }
        }
        ?>


        var myModalEl = document.getElementById('modal-video-manual')
        myModalEl.addEventListener('hidden.bs.modal', function (event) {
            console.log("*********")
            var video = document.getElementById("video-manual-v");
            video.pause();
            video.currentTime = 0;
        })

        $("#table-inds").DataTable({
            "searching": false,
            "order": [[ 0, "desc" ]]
        })

        /*new Chartist.Line("#chart-with-area", {
            labels: datosobj.labels,
            series: datosobj.valores
        }, {
            fullWidth: true,
            low: 0,
            showArea: !0,
            plugins: [
                Chartist.plugins.tooltip(),
                Chartist.plugins.legend({
                    legendNames: ['Blue pill', 'Red pill'],
                })

            ]
        });*/

        const colores=[
            "#626ed4",
            "#02a499",
            "#f8b425",
            "#ec4561",
        ];
        const colores2=[
            "rgba(98,110,212,0.36)",
            "rgba(2,164,153,0.36)",
            "rgba(248,180,37,0.36)",
            "rgba(236,69,97,0.36)",
        ];

        var datas = [];


        datosobj.column.forEach(function (el,index) {
            console.log(el,index)
            datas.push({
                label:el,
                data: datosobj.valores[index],
                backgroundColor: colores2[index],
                borderColor: colores[index],
                fill: true
            })
        })

       grafico = new Chart("chart-with-area", {
            type: "line",
            data: {
                labels: datosobj.labels,
                datasets: datas
            },
            options: {
                plugins: {
                    zoom: {
                        zoom: {
                            wheel: {
                                enabled: true,
                            },
                            pinch: {
                                enabled: true
                            },
                            mode: 'xy',
                        }
                    }
                }
            }
        });
    })
</script>
</body>
</html>
