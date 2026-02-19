<?php include('fragments/head-app.php') ?>
<?php
$conexion = (new Conexion())->getConexion();
$listaNosotros = $conexion->query("select * from nosotros");
?>
<link rel="stylesheet" href="<?=URL::to('public/plugin/summernote/summernote.css')?>">

</head>

<body>

<!-- style switcher -->


<div class="preloader">
    <div class="preloader__image"></div><!-- /.preloader__image -->
</div>
<!-- /.preloader -->
<div class="page-wrapper">
    <?php //include "fragments/header.php"; ?>

    <div class="stricky-header stricked-menu main-menu">
        <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
    </div><!-- /.stricky-header -->


    <section>
        <div class="container p-2">
            <a href="<?=URL::to('admin')?>" class="btn btn-warning"><i class="fa fa-arrow-left"></i> Regresar</a>
            <button id="btn-edt" class="btn btn-primary"><i class="fa fa-edit"></i> Editar</button>
            <button style="display:none" id="btn-save" class="btn btn-primary"><i class="fa fa-save"></i> Guardar</button>
        </div>
    </section>

    <div id="conten-edt-firt">
        <?php
        $interval=false;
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




                <?php
            }

            $interval=!$interval;
        }

        ?>
    </div>
    <!--Testimonials One End-->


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
<script src="<?=URL::to('public/plugin/summernote/summernote.js')?>"></script>

<script>
    $(document).ready(function () {
        $("#btn-edt").click(function () {
            $("#btn-save").show();
            $("#btn-edt").hide();
            $('#conten-edt-firt').summernote({focus: true});
        })
        $("#btn-save").click(function () {
            $("#btn-save").hide();
            $("#btn-edt").show();
            var markup = $('#conten-edt-firt').summernote('code');
            $('#conten-edt-firt').summernote('destroy');
            _ajax("ajs/include/nosotros/html",
                "POST",{data: markup},
                function () {

                }
            )
        })
    })
</script>
</body>


<!-- Mirrored from layerdrops.com/aivons/about.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 12 Nov 2021 15:26:45 GMT -->
</html>