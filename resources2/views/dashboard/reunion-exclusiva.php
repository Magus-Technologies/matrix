<?php include "fragments/head-app.php"?>
<style>
    .file:hover{
        cursor: pointer;
        box-shadow: 2px 5px 14px -1px rgba(0,0,0,0.75);
        -webkit-box-shadow: 2px 5px 14px -1px rgba(0,0,0,0.75);
        -moz-box-shadow: 2px 5px 14px -1px rgba(0,0,0,0.75);
    }
</style>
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
                            <h6 class="page-title">Reuniones Exclusivas</h6>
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

                <div id="contenA" class="row">
                    <div class="col-md-12">
                            <div class="row justify-content-md-center">
                                <div class="col-md-6">
                                    <div onclick="reunionSelector('Anual')" class="card bg-info file">
                                        <div class="card-body">
                                            <div class="text-center text-white py-4">
                                                <h5 class="mb-4 text-white-50 font-size-16">Reunion Exclusiva</h5>
                                                <h1>Anual</h1>
                                                <p class="font-size-14 pt-1"> </p>
                                                <p class="text-white-50 mb-0"> <a href="javascript:void(0)" class="text-white">Ver</a></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php
                                if ($suscripActual>2){ ?>
                                    <div class="col-md-6">
                                        <div onclick="reunionSelector('Trimestral')" class="card bg-warning file">
                                            <div class="card-body">
                                                <div class="text-center text-white py-4">
                                                    <h5 class="mb-4 text-white-50 font-size-16">Reunion Exclusiva</h5>
                                                    <h1>Trimestral</h1>
                                                    <p class="font-size-14 pt-1"> </p>
                                                    <p class="text-white-50 mb-0"> <a href="javascript:void(0)" class="text-white">Ver</a></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <?php
                                }else{  ?>

                                    <div class="col-md-6">
                                        <div onclick="location.href='<?=URL::to('/dashboard/nosuscripcion')?>'" class="card bg-warning file">
                                            <div class="card-body">
                                                <div class="text-center text-white py-4">
                                                    <h5 class="mb-4 text-white-50 font-size-16">Reunion Exclusiva</h5>
                                                    <h1>Trimestral</h1>
                                                    <p class="font-size-14 pt-1"> </p>
                                                    <p class="text-white-50 mb-0"> <a href="javascript:void(0)" class="text-white">Ver</a></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <?php
                                }
                                ?>

                                <?php
                                if ($suscripActual>1){ ?>
                                    <div class="col-md-6">
                                        <div onclick="reunionSelector('Mensual')" class="card bg-success file">
                                            <div class="card-body">
                                                <div class="text-center text-white py-4">
                                                    <h5 class="mb-4 text-white-50 font-size-16">Reunion Exclusiva</h5>
                                                    <h1>Mensual</h1>
                                                    <p class="font-size-14 pt-1"> </p>
                                                    <p class="text-white-50 mb-0"> <a href="javascript:void(0)" class="text-white">Ver</a></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <?php
                                }else{  ?>

                                    <div class="col-md-6">
                                        <div onclick="location.href='<?=URL::to('/dashboard/nosuscripcion')?>'" class="card bg-success file">
                                            <div class="card-body">
                                                <div class="text-center text-white py-4">
                                                    <h5 class="mb-4 text-white-50 font-size-16">Reunion Exclusiva</h5>
                                                    <h1>Mensual</h1>
                                                    <p class="font-size-14 pt-1"> </p>
                                                    <p class="text-white-50 mb-0"> <a href="javascript:void(0)" class="text-white">Ver</a></p>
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
                <div id="contenC" class="row m-1">
                    <div class="col-md-12 text-end"><button onclick="resetPanel()" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left"></i> Regresar</button></div>
                </div>
                <div id="contenB"  class="row">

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
    function resetPanel() {
        $("#contenB").html('')
        $("#contenB").hide()
        $("#contenC").hide()
        $("#contenA").show("fade")

    }
    function reunionSelector(reu) {
        $("#contenA").hide()
        $("#contenB").show("fade")
        $("#contenB").show("fade")
        $("#contenC").show("fade")
        _ajaxDOM("/dashboard/reunion/exclu/deta/"+reu,"contenB")
    }
    $(document).ready(function (){
        $("#contenC").hide()
        $("#cardContrehtml").on("click",".fil-open-mifl", function(evt){
            evt.preventDefault();
            window.open("/file/mifiles/"+$(evt.currentTarget).attr("href"));
        })
        $("#contenB").on("contextmenu",".videojs-bin",function (evt) {
            evt.preventDefault();
        })
    })

</script>
</body>
</html>