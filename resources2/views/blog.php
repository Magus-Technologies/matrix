

<?php include('fragments/head-app.php') ?>
<?php

$conexion = (new Conexion())->getConexion();

$listaBlogs= $conexion->query("select b.*,date_format(b.fecha, '%Y-%m-%d') as fechaBlog,date_format(b.fecha, '%d') as fechaDiaBlog, concat(p.nombres,' ',p.apellidos) as publicador   from blogs b
join usuarios u on u.usuario_id = b.id_usuario
join personas p on p.persona_id = u.id_persona
order by b.blog_id desc");
?>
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

    <!--News One Start-->
    <section class="news-one news-one__page">
        <div class="container">
            <div class="row">
                <?php
                $contadortime=0;
                foreach ($listaBlogs as $blog){
                    ?>

                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="<?=$contadortime?>ms"
                         data-wow-duration="1500ms">
                        <!--News One Single-->
                        <div class="news-one__single">
                            <div class="news-one__img">
                                <img src="<?=URL::to('file/blogs/'.$blog['img_destacado'])?>" alt="">
                                <a href="<?=URL::to('blog/detalle/'.$blog['blog_id'].'/'.$blog['titulo'] )?>">
                                    <span class="news-one__plus"></span>
                                </a>
                            </div>
                            <div class="news-one__content">
                                <ul class="list-unstyled news-one__meta">
                                    <li><a href="#"><i class="far fa-user-circle"></i> Por InValor</a></li>
                                    <li><span>/</span></li>
                                    <li><a href="#"><i class="far fa-comments"></i>  </a>
                                    </li>
                                </ul>
                                <h3 class="news-one__title">
                                    <a href="<?=URL::to('blog/detalle/'.$blog['blog_id'].'/'.$blog['titulo'] )?>"><?=$blog['titulo']?></a>
                                </h3>
                                <p class="news-one__text"><?=substr(strip_tags($blog['contenido']), 0, 84); ?>....</p>
                                <a href="<?=URL::to('blog/detalle/'.$blog['blog_id'].'/'.$blog['titulo'] )?>" class="news-one__btn">Leer Completo</a>
                                <div class="news-one__date-box">
                                    <p><?=$blog['fechaDiaBlog']?> <?=Tools::formatoFechaAbrMes($blog['fechaBlog'])?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php

                    $contadortime+=100;
                }
                ?>

            </div>
            <div hidden class="news-one__more text-center">
                <a href="blog.html" class="thm-btn">Load More</a>
            </div><!-- /.news-one__more text-center -->
        </div>
    </section>
    <!--News One End-->


    <!--Site Footer One Start-->
    <?php include 'fragments/footer.php';?>
    <!--Site Footer One End-->
</div>

<?php include "fragments/mobil-nav.php" ?>

<!-- /.mobile-nav__wrapper -->

<?php include "fragments/search-popup.php"?>
<!-- /.search-popup -->

<a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="fa fa-angle-up"></i></a>


<?php include "fragments/footer-app.php" ?>

</body>
</html>