



<?php

$conexion = (new Conexion())->getConexion();

$sql = "SELECT * FROM blogs where blog_id='$blog'";
$blogid=$blog;
$blog;

if ($temp=$conexion->query($sql)->fetch_assoc()){
    $blog= $temp;
}else{
    header("Location: ".URL::to("blog"));
    die();
}

$listaBlog= $conexion->query("select * from blogs where estado=1 and blog_id!='$blogid' order by blog_id desc limit 6");


$titleHTML="InValor || ".$blog['titulo'];
$tituloGraf=$blog['titulo'];
$imgGraf= URL::to('file/blogs/'.$blog['img_destacado']) ;
$decripGraf=strip_tags($blog['contenido']);

?>
<?php include('fragments/head-app.php') ?>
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
                    <li>Acticulos</li>
                </ul>
                <h2>Acticulos</h2>
            </div>
        </div>
    </section>

    <section class="news-details">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-7">
                    <div class="news-details__left">
                        <div class="news-details__img">
                            <img src="<?=URL::to('file/blogs/'.$blog['img_destacado'])?>" alt="<?=$blog['titulo']?>">
                            <div class="news-details__date-box">
                                <p>26 mar</p>
                            </div>
                        </div>
                        <div class="news-details__content">
                            <ul class="list-unstyled news-details__meta">
                                <li><a href="news-details.html"><i class="far fa-user-circle"></i> by Admin</a></li>
                                <li><span>/</span></li>
                                <li><a href="news-details.html"><i class="far fa-comments"></i>  </a>
                                </li>
                            </ul>
                            <h3 class="news-details__title"><?=$blog['titulo']?></h3>
                            <p class="news-details__text-one"><?=$blog['contenido']?></p>

                        </div>
                        <div class="news-details__bottom">
                            <p class="news-details__tags">

                            </p>
                            <div class="news-details__social-list">
                                <a target="_blank" href="https://twitter.com/intent/tweet?text=<?=urlencode(URL::getFull())?>"><i class="fab fa-twitter"></i></a>
                                <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?=urlencode(URL::getFull())?>" class="clr-fb"><i class="fab fa-facebook"></i></a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-xl-4 col-lg-5">
                    <div class="sidebar">
                        <div class="sidebar__single sidebar__search">
                            <div class="sidebar__search-form">
                                <input type="search" placeholder="Blog InValor">
                            </div>
                        </div>
                        <div class="sidebar__single sidebar__post">
                            <h3 class="sidebar__title">Ultimas publicaciones</h3>
                            <ul class="sidebar__post-list list-unstyled">

                                <?php
                                foreach($listaBlog as $lblog){ ?>
                                    <li>
                                        <div class="sidebar__post-image">
                                            <img src="<?=URL::to('file/blogs/'.$lblog['img_destacado'])?>" alt="">
                                        </div>
                                        <div class="sidebar__post-content">
                                            <h3>
                                                <a href="javascript:void(0)" class="sidebar__post-content_meta"><i
                                                            class="far fa-comments"></i> </a>
                                                <a href="<?=URL::to('blog/detalle/'.$lblog['blog_id'].'/'.$lblog['titulo'] )?>"><?=$lblog['titulo']?></a>
                                            </h3>
                                        </div>
                                    </li>

                                    <?php
                                }
                                ?>



                            </ul>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--Site Footer One Start-->
    <?php include 'fragments/footer.php';?>
    <!--Site Footer One End-->
</div>
</body>

<?php include "fragments/mobil-nav.php" ?>

<!-- /.mobile-nav__wrapper -->

<?php include "fragments/search-popup.php"?>
<!-- /.search-popup -->

<a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="fa fa-angle-up"></i></a>


<?php include "fragments/footer-app.php" ?>
</html>
