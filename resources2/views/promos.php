<?php include('fragments/head-app.php') ?>

<?php
$conexion = (new Conexion())->getConexion();
$listaCS= file_get_contents("utils/promos.json");

$listaProm =json_decode($listaCS,true);
?>
<style>
    @media (min-width: 1200px){
        .container {
            max-width: 1500px;
        }
    }

</style>
</head>

<body>

<!-- style switcher -->

<div style="display: none" id="loader-menor">
    <div class="loadingio-spinner-rolling-470f67c8yf3"><div class="ldio-5fswx0mgej3">
            <div></div>
        </div></div>
</div>

<div class="preloader">
    <div class="preloader__image"></div><!-- /.preloader__image -->
</div>

<div class="page-wrapper">
    <?php include "fragments/header.php"; ?>

    <div class="stricky-header stricked-menu main-menu">
        <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
    </div><!-- /.stricky-header -->

    <!--Page Header Start-->
    <section class="page-header">
        <div class="page-header__bg"></div><!-- /.page-header__bg -->
        <div class="page-header-shape-1"></div><!-- /.page-header-shape-1 -->
        <div class="page-header-shape-2"></div><!-- /.page-header-shape-2 -->
        <div class="page-header-shape-3"></div><!-- /.page-header-shape-3 -->

        <div class="container">
            <div class="page-header__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="<?= URL::to('/') ?>">inicio</a></li>
                    <li><span>/</span></li>
                    <li>promociones</li>
                </ul>
                <h2>Promociones</h2>
            </div>
        </div>
    </section>

<?php

$secter=true;
foreach ($listaProm as $prom){
    if ($prom["estado"]){
        ?>
            <a href="<?= strlen($prom['link'])>0?$prom['link']:'javascript:void(0)'?>" <?= strlen($prom['link'])>0?' target="_blank"':''?>  >
                <section class="<?=$secter?'cases-details':'services-two'?>">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="cases-details__img">
                                    <img style="mix-blend-mode: normal;" src="<?=URL::to("file/promos/".$prom["img"])?>" alt="">
                                </div>
                            </div>
                        </div>

                    </div>
                </section>
            </a>


        <?php
        $secter=!$secter;
    }

}

?>



    <!--Site Footer One Start-->
    <?php include 'fragments/footer.php'; ?>
    <!--Site Footer One End-->
</div>

<?php include "fragments/mobil-nav.php" ?>

<!-- /.mobile-nav__wrapper -->

<?php include "fragments/search-popup.php" ?>
<!-- /.search-popup -->

<a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="fa fa-angle-up"></i></a>


<?php include "fragments/footer-app.php" ?>

</body>
</html>