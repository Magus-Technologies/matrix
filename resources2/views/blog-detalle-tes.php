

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
                    <li>blog</li>
                </ul>
                <h2>blog</h2>
            </div>
        </div>
    </section>

    <section class="news-details">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-7">
                    <div class="news-details__left">
                        <div class="news-details__img">
                            <img src="<?=$_POST['img']?>" alt="">
                            <div class="news-details__date-box">
                                <p>26 mar</p>
                            </div>
                        </div>
                        <div class="news-details__content">
                            <ul class="list-unstyled news-details__meta">
                                <li><a href="news-details.html"><i class="far fa-user-circle"></i> by Admin</a></li>
                                <li><span>/</span></li>
                                <li><a href="news-details.html"><i class="far fa-comments"></i> </a>
                                </li>
                            </ul>
                            <h3 class="news-details__title"><?=$_POST['titulo']?></h3>
                            <p class="news-details__text-one">
                                <?=$_POST['contenido']?>
                            </p>
                        </div>

                    </div>
                </div>
                <div class="col-xl-4 col-lg-5">
                    <div class="sidebar">
                        <div class="sidebar__single sidebar__search">
                            <form action="#" class="sidebar__search-form">
                                <input type="search" placeholder="Search here">
                                <button type="submit"><i class="icon-magnifying-glass"></i></button>
                            </form>
                        </div>
                        <div class="sidebar__single sidebar__post">
                            <h3 class="sidebar__title">Latest Posts</h3>
                            <ul class="sidebar__post-list list-unstyled">
                                <li>
                                    <div class="sidebar__post-image">
                                        <img src="assets/images/blog/lp-1-1.jpg" alt="">
                                    </div>
                                    <div class="sidebar__post-content">
                                        <h3>
                                            <a href="#" class="sidebar__post-content_meta"><i
                                                    class="far fa-comments"></i>2 Comments</a>
                                            <a href="news-details.html">experiences that connect us</a>
                                        </h3>
                                    </div>
                                </li>
                                <li>
                                    <div class="sidebar__post-image">
                                        <img src="assets/images/blog/lp-1-2.jpg" alt="">
                                    </div>
                                    <div class="sidebar__post-content">
                                        <h3>
                                            <a href="#" class="sidebar__post-content_meta"><i
                                                    class="far fa-comments"></i>2 Comments</a>
                                            <a href="news-details.html">business advice for growth</a>
                                        </h3>
                                    </div>
                                </li>
                                <li>
                                    <div class="sidebar__post-image">
                                        <img src="assets/images/blog/lp-1-3.jpg" alt="">
                                    </div>
                                    <div class="sidebar__post-content">
                                        <h3>
                                            <a href="#" class="sidebar__post-content_meta"><i
                                                    class="far fa-comments"></i>2 Comments</a>
                                            <a href="news-details.html">understanding of our customers</a>
                                        </h3>
                                    </div>
                                </li>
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
