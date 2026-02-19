<?php include('fragments/head-app.php') ?>

<?php
$conexion = (new Conexion())->getConexion();
$listaItems = $conexion->query("select * from responsabilidad_social where estado=1 order by responsabilidad_id desc");
?>
<style>
    .box-lay-clic:hover {
        cursor: pointer;
        box-shadow: -1px -2px 11px -2px rgba(0, 0, 0, 0.75);
        -webkit-box-shadow: -1px -2px 11px -2px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: -1px -2px 11px -2px rgba(0, 0, 0, 0.75);
    }
</style>
</head>

<body>

    <!-- style switcher -->

    <div style="display: none" id="loader-menor">
        <div class="loadingio-spinner-rolling-470f67c8yf3">
            <div class="ldio-5fswx0mgej3">
                <div></div>
            </div>
        </div>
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
                        <li>responsabilidad social</li>
                    </ul>
                    <h2>responsabilidad social</h2>
                </div>
            </div>
        </section>


        <div id="conten-edt-firt">


            <section hidden class="">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6">
                            <div id="carouselExampleControlsNoTouching" class="slide-box" data-bs-touch="false" data-bs-interval="false">

                                <img class="slide" src="http://invalor2.des/file/responsabilidadsocial/fondo.jpeg">
                                <img class="slide" src="http://invalor2.des/file/responsabilidadsocial/fondo.jpeg">
                                <<div class="controls">
                                    <a href="#" class="close">Close</a>
                                    <a href="#" class="prev disabled">Previous</a>
                                    <a href="#" class="next">Next</a>
                            </div>
                        </div>

                    </div>
                </div>
        </div>
        </section>

        <?php
        $poed = false;
        $contador = 0;
        foreach ($listaItems as $item) {
            //Tools::prettyPrint($item);
            $poed = !$poed;
            $contador++;
        ?>

            <section class="<?= $poed ? 'about' : 'testimonials-one' ?>">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6">
                            <div onclick="setCarrusel(<?= $contador ?>)" class="about__img-box box-lay-clic">
                                <div class="about-img">
                                    <img style="mix-blend-mode: inherit;" src="<?= URL::to('file/responsabilidadsocial/' . $item['img']) ?>" alt="">
                                </div>
                            </div>
                            <div hidden id="conte-sfs-<?= $contador ?>">
                                <?php
                                $listImg = json_decode($item['galeria'], true);
                                foreach ($listImg as $img) { ?>

                                    <div style="background-position: center;background-repeat: no-repeat;background-size: cover;  display: block">
                                        <img src="<?= URL::to('/file/responsabilidadsocial/' . $img) ?>" alt="First slide">
                                    </div>



                                <?php
                                }
                                ?>


                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="about__right">
                                <h2 class="about__title"><?= $item['titulo'] ?></h2>
                                <h4><?= Tools::formatoFechaVisualAbr($item['fecha']) ?></h4>
                                <div hidden="" class="about__icon-box">
                                    <div class="about__icon">
                                        <span class="icon-data-analytics"></span>
                                    </div>
                                    <div class="about__icon-text">
                                        <p> </p>
                                    </div>
                                </div>
                                <p class="about__right-text"><?= $item['contenido'] ?></p>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

        <?php
        }

        ?>


    </div>


    <div class="modal fade" id="modal-carrusel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <div class="modal-body" id="conte-modal-casusel" style="padding-bottom: 0px;">
                    <div class="slider">

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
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
    <link rel="stylesheet" href="http://slidebox.vdmolen.xyz/dist/css/slidebox.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.min.js"></script>
    <script src="http://slidebox.vdmolen.xyz/dist/scripts/slidebox-min.js"></script>
    <script>
        function setCarrusel(idn) {

            $("#conte-modal-casusel").html('<div class="slider">' + $("#conte-sfs-" + idn).html() + '</div>')
            $("#modal-carrusel").modal("show");
            setTimeout(function() {
                $('.slider').bxSlider();
            }, 500)
        }
        $(document).ready(function() {
            //$('.slider').bxSlider();
            /* var myCarousel = document.querySelector('#carouselExampleControlsNoTouching')
             var carousel = new bootstrap.Carousel(myCarousel, {
                 interval: 2000,
                 wrap: false
             })*/
            //$('#carouselExampleControlsNoTouching').bxSlider();
        })
    </script>
</body>

</html>