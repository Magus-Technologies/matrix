<?php include('fragments/head-app.php') ?>
<?php

$conexion = (new Conexion())->getConexion();

$listaCursos = $conexion->query("SELECT c.*,cp.nombre catg_nom 
FROM cursos c
join categorias_productos cp 
    on cp.categoria_id = c.id_categoria
where c.estado='1' and c.id_categoria='$cate'");
$listaCatego = $conexion->query("select * from categorias_productos where estado=1");

?>
<style>
    .cases-one__tilte {
        font-size: 20px;
    }
    @media (min-width: 1200px){
        .container {
            max-width: 1500px;
        }
    }


    .precio-box{
        color: white;
        position: absolute;
        z-index: 2000;
        top: 0;
        right: 0;
        background: #00408c;
        padding: 10px;
        border-bottom-left-radius: 20px;
    }


    .cases-one {
        background-color: #f7f7f7;
    }
    .box-curso-iv{
        background-color: white;
        /* padding: 10px; */
        border-radius: 10px;
        border: 1px solid #e7e7e7;
        overflow: hidden;
    }
    .box-shadow:hover {
        box-shadow: 0px 2px 11px -4px rgba(0,0,0,0.75);
        -webkit-box-shadow: 0px 2px 11px -4px rgba(0,0,0,0.75);
        -moz-box-shadow: 0px 2px 11px -4px rgba(0,0,0,0.75);
    }
    .more-data{
        padding: 10px;
        overflow: hidden;
    }
    .start-a{
        color: #ffc617;
    }
</style>
</head>

<body>

<!-- style switcher -->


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
                    <li>cursos</li>
                </ul>
                <h2>cursos</h2>
            </div>
        </div>
    </section>

    <section class="cases-one cases-page">
        <div class="container">
            <div class="row">

                <div class="col-md-12 text-center">
                    <h2 style="color: #00408c;">Nuestros Cursos: <?=$nombre?></h2>
                </div>
                <br>
                <br>
                <br>

                <?php
                $segundos =0;
                foreach ($listaCursos as $curso){

                    ?>


                    <div style="margin-bottom: 20px;" class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp ctn-mdf ctg-<?=$curso['id_categoria']?>" data-wow-delay="<?=$segundos?>ms"
                         data-wow-duration="1500ms">
                        <!--Cases One Single-->
                        <div class="box-curso-iv box-shadow">
                            <div class="cases-one__single" style="margin-bottom: 4px;">
                                <div class="cases-one__img-box">
                                    <div class="precio-box">
                                        <span>S/ <?=$curso['precio']?></span>
                                    </div>
                                    <div class="cases-one__img">
                                        <img style="mix-blend-mode: normal;" src="<?=URL::to("/file/cursos/".$curso['img'])?>" alt="">
                                    </div>
                                    <div class="cases-one__content">
                                        <div class="cases-one__icon">
                                            <span class="icon-mobile-analytics"></span>
                                        </div>
                                        <p class="cases-one__tagline"><?=$curso['catg_nom']?></p>
                                        <h2 class="cases-one__tilte"><a href="<?=URL::to("/cursos/{$curso['curso_id']}/".$curso['nombre'])?>"><?=$curso['nombre']?></a></h2>
                                    </div>
                                </div>
                            </div>

                            <div class="more-data">
                            <span style="float: left">
                                <img style=" max-width: 28px;" src="<?=URL::to('/public/assets/images/favicons/favi1.png')?>"> InValor</span>
                                <div style="float: right" class=" ">
                                    <i class="fa fa-star start-a"></i>
                                    <i class="fa fa-star start-a"></i>
                                    <i class="fa fa-star start-a"></i>
                                    <i class="fa fa-star start-a"></i>
                                    <i class="fa fa-star start-a"></i>
                                </div>
                            </div>

                        </div>



                    </div>
                    <?php
                    $segundos+=100;
                }
                ?>
            </div>
        </div>
    </section>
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

<script>
    $(document).ready(function() {

    })
</script>

</body>
</html>