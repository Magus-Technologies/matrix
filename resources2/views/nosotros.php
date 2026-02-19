<?php include('fragments/head-app.php') ?>
<?php
$conexion = (new Conexion())->getConexion();
$listaNosotros = $conexion->query("select * from nosotros");
?>
</head>

<body>

<!-- style switcher -->


<div class="preloader">
    <div class="preloader__image"></div><!-- /.preloader__image -->
</div>
<!-- /.preloader -->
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
                    <li>Nosotros</li>
                </ul>
                <h2>Nosotros</h2>
            </div>
        </div>
    </section>
    <!--Page Header End-->

    <div id="conten-edt-firt">
        <?php
        $interval=true;
        foreach ($listaNosotros as $nosot){
            if ($interval){
                ?>

                <section class="about">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6">
                                <div class="about__img-box">
                                    <div class="about-img">
                                        <img style="mix-blend-mode: inherit;" src="<?=URL::to('/public/img/'.$nosot['img'])?>" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6">
                                <div class="about__right">
                                    <h2 class="about__title"><?=$nosot['titulo']?></h2>
                                    <div hidden="" class="about__icon-box">
                                        <div class="about__icon">
                                            <span class="icon-data-analytics"></span>
                                        </div>
                                        <div class="about__icon-text">
                                            <p>Dolor in reprehenderit in voluptate velit esse cillum dolore fugiat nulla
                                                pariatur sed eiusmod tempor incidi dunt.</p>
                                        </div>
                                    </div>
                                    <p class="about__right-text"><?=$nosot['contenido']?></p>


                                </div>
                            </div>
                        </div>
                    </div>
                </section>


                <?php
            }else{
                ?>

                <section class="testimonials-one">
                    <div class="container">
                        <div class="row">

                            <div class="col-xl-6 col-lg-6">
                                <div class="about__right">
                                    <h2 class="about__title"><?=$nosot['titulo']?></h2>
                                    <div hidden="" class="about__icon-box">
                                        <div class="about__icon">
                                            <span class="icon-data-analytics"></span>
                                        </div>
                                        <div class="about__icon-text">
                                            <p>Dolor in reprehenderit in voluptate velit esse cillum dolore fugiat nulla
                                                pariatur sed eiusmod tempor incidi dunt.</p>
                                        </div>
                                    </div>
                                    <p class="about__right-text"><?=$nosot['contenido']?></p>


                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6">
                                <div class="about__img-box">
                                    <div class="about-img">
                                        <img style="mix-blend-mode: inherit;" src="<?=URL::to('/public/img/'.$nosot['img'])?>" alt="">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>


                <?php
            }

            $interval=!$interval;
        }

        ?>

        <section class="testimonials-one">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h2 class="section-title__title"><?=$empresa['titulo_video_nosotros']?></h2>
                    </div>
                    <div class="col-xl-12 col-lg-12">
                        <input type="hidden" value="<?=$empresa['link_video_nosotros'] ?>" id="url-model-youtube">
                        <iframe id="iframe-youtube" src="" style="width: 100%;height: 602px;"></iframe>
                    </div>
                </div>
            </div>
        </section>
    </div>


    <!--Site Footer One Start-->
    <?php include 'fragments/footer.php';?>
    <!--Site Footer One End-->


</div><!-- /.page-wrapper -->

<?php include "fragments/mobil-nav.php" ?>

<!-- /.mobile-nav__wrapper -->

<?php include "fragments/search-popup.php"?>
<!-- /.search-popup -->

<a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="fa fa-angle-up"></i></a>


<?php include "fragments/footer-app.php" ?>

</body>
<script>

    function getParameterByNameURL(name, ruta) {
        name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]");
        var regex = new RegExp("[\\?&]" + name + "=([^&#]*)"),
            results = regex.exec(ruta);
        return results === null ? "" : decodeURIComponent(results[1].replace(/\+/g, " "));
    }

    $(document).ready(function() {

        $("#iframe-youtube").attr("src","https://www.youtube.com/embed/"+getParameterByNameURL("v",$("#url-model-youtube").val()))
        $("#form-testimonio").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/add/testimonio","POST",
                $(this).serialize(),
                function (resp) {
                    console.log(resp);
                    location.reload()
                }
            )
        })
    })
</script>

<!-- Mirrored from layerdrops.com/aivons/about.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 12 Nov 2021 15:26:45 GMT -->
</html>