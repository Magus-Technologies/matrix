<?php include "fragments/head-app.php" ?>
<style>
    .file:hover {

        cursor: pointer;
        box-shadow: 2px 5px 14px -1px rgba(0, 0, 0, 0.75);
        -webkit-box-shadow: 2px 5px 14px -1px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: 2px 5px 14px -1px rgba(0, 0, 0, 0.75);
    }
    .click-card:hover {
        cursor: pointer;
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
                                <h6 class="page-title">Analisis Empresas</h6>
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
                        <div class="col-md-6">
                            <a href="<?= URL::to('/dashboard/analisis/empresa/local') ?>" style="color:white">
                                <div class="card bg-info click-card" href="<?= URL::to('/dashboard/analisis/empresa/local') ?>">
                                    <div class="text-center text-white py-4">
                                        <h5 class="mb-4 text-white-50 font-size-16">Ubicacion</h5>
                                        <h1>Local</h1>
                                        <p class="font-size-14 pt-1"> </p>
                                        <p class="text-white-50 mb-0"> <a href="javascript:void(0)" class="text-white">Ver</a></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="<?= URL::to('/dashboard/analisis/empresa/extranjera') ?>" style="color:white">
                               
                                    <div class="card bg-success click-card" href="<?= URL::to('/dashboard/analisis/empresa/extranjera') ?>" >
                                        <div class="text-center text-white py-4">
                                            <h5 class="mb-4 text-white-50 font-size-16">Ubicacion</h5>
                                            <h1>Extranjera</h1>
                                            <p class="font-size-14 pt-1"> </p>
                                            <p class="text-white-50 mb-0"> <a href="javascript:void(0)" class="text-white">Ver</a></p>
                                        </div>
                                    </div>
                               
                            </a>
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
                    _ajaxDOM("/dashboard/reunion/exclu/deta/" + reu, "contenB")
                }
                $(document).ready(function() {
                    $(".click-card").click(function () {
                        location.href = $(this).attr("href")
                    })
                    $("#contenC").hide()
                    $("#cardContrehtml").on("click", ".fil-open-mifl", function(evt) {
                        evt.preventDefault();
                        window.open("/file/mifiles/" + $(evt.currentTarget).attr("href"));
                    })
                    $("#contenB").on("contextmenu", ".videojs-bin", function(evt) {
                        evt.preventDefault();
                    })
                })
            </script>
</body>

</html>