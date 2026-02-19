<?php include "fragments/head-app.php" ?>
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
                            <h6 class="page-title">Analisis Actualizado</h6>
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?= URL::to('/dashboard') ?>">DashBoard</a></li>
                                <li class="breadcrumb-item"><a href="<?= URL::to('/dashboard/analisis/actualizado') ?>">Analisis
                                        Actualizado</a></li>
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

                <div class="row">

                    <div class="col-md-12">
                        <div class="card border-box-card" style="">

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="ratio ratio-4x3">
                                            <iframe src="https://www.youtube.com/embed/1y_kfWUCFDQ"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <h2  style="font-weight: bold;">Titulo contenido Analisis</h2>
                                        <p>Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de
                                            texto. Lorem Ipsum ha sido el texto de relleno estándar de las industrias
                                            desde el año 1500, cuando un impresor (N. del T. persona que se dedica a la
                                            imprenta) desconocido usó una galería de textos y los mezcló de tal manera
                                            que logró hacer un libro de textos especimen.</p>
                                        <div class="row">
                                            <div class="col-lg-6"><div class="card card-body car-box"><div class="row"><div class="col-3"><i class="far fa-file-pdf text-danger" style="font-size: 68px;"></i></div> <div class="col-9"><h4 class="card-title">Ya sobrepasosul ímite</h4> <p class="card-text">2021-12-28 22:01:42</p></div></div></div></div>
                                            <div class="col-lg-6"><div class="card card-body car-box"><div class="row"><div class="col-3"><i class="far fa-file-pdf text-danger" style="font-size: 68px;"></i></div> <div class="col-9"><h4 class="card-title">Ya sobrepasosul ímite</h4> <p class="card-text">2021-12-28 22:01:42</p></div></div></div></div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="card border-box-card" style="">

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="ratio ratio-4x3">
                                            <iframe src="https://www.youtube.com/embed/1y_kfWUCFDQ"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <h2 style="font-weight: bold;">Titulo2 contenido Analisis </h2>
                                        <p>Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de
                                            texto. Lorem Ipsum ha sido el texto de relleno estándar de las industrias
                                            desde el año 1500, cuando un impresor (N. del T. persona que se dedica a la
                                            imprenta) desconocido usó una galería de textos y los mezcló de tal manera
                                            que logró hacer un libro de textos especimen.</p>
                                        <div class="row">
                                            <div class="col-lg-6"><div class="card card-body car-box"><div class="row"><div class="col-3"><i class="far fa-file-pdf text-danger" style="font-size: 68px;"></i></div> <div class="col-9"><h4 class="card-title">Ya sobrepasosul ímite</h4> <p class="card-text">2021-12-28 22:01:42</p></div></div></div></div>
                                            <div class="col-lg-6"><div class="card card-body car-box"><div class="row"><div class="col-3"><i class="far fa-file-pdf text-danger" style="font-size: 68px;"></i></div> <div class="col-9"><h4 class="card-title">Ya sobrepasosul ímite</h4> <p class="card-text">2021-12-28 22:01:42</p></div></div></div></div>
                                        </div>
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

<?php include 'fragments/footer-app.php' ?>

</body>
</html>