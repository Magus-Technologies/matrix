<?php include('fragments/head-app.php') ?>

<?php
$conexion = (new Conexion())->getConexion();
$listaItems=$conexion->query("select * from notas_prensa where estado=1 order by nota_prensa_id desc");
?>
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
                    <li>club</li>
                </ul>
                <h2>Notas de Prensa</h2>
            </div>
        </div>
    </section>
    <div id="conten-edt-firt">

        <?php
        $poed=false;
        foreach ($listaItems as $item){
            $poed=!$poed;

            ?>

            <section class="<?=$poed?'about':'testimonials-one'?>">
                <div class="container">
                    <div class="row">
                        <div hidden class="col-xl-6 col-lg-6">
                            <div class="about__img-box">
                                <div class="about-img">
                                    <img style="mix-blend-mode: inherit;" src="<?=URL::to('file/notasprensa/'.$item['img'])?>" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-12 col-lg-12">
                            <div class="about__right">
                                <h2 class="about__title"><?=$item['titulo']?></h2>
                                <h4 class="mb-3"><?=Tools::formatoFechaVisualAbr($item['fecha'])?></h4>
                                <div hidden="" class="about__icon-box">
                                    <div class="about__icon">
                                        <span class="icon-data-analytics"></span>
                                    </div>
                                    <div class="about__icon-text">
                                        <p> </p>
                                    </div>
                                </div>
                                <p class="about__right-text" style="font-size: 21px;"><?=$item['contenido']?></p>
                                <?php
                                $listJsn = json_decode($item['extra'],true);

                                foreach ($listJsn['links'] as $linkT){
                                    echo "<a style='font-size:21px' href='{$linkT['link']}'>{$linkT['link']}</a><br>";
                                }
                                foreach ($listJsn['archivos'] as $archT){
                                    echo "<a style='font-size:21px' href='".URL::to('/file/mifiles/'.$archT['file'])."'><i class='".Tools::tipofile($archT['tipo'])."'></i> {$archT['nombre']}</a><br>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <?php
        }

        ?>


    </div>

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