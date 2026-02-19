<?php include('fragments/head-app.php') ?>

<?php
$conexion = (new Conexion())->getConexion();
$listaItems=$conexion->query("select * from eventos where estado=1 order by evento_id desc");
?>
<style>
    .about__right-text > a{
        color: #000095;
    }
    .about__right-text > a:hover{
        color: #0000ff;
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
                    <li>Eventos</li>
                </ul>
                <h2>Eventos</h2>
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
                        <div class="col-xl-6 col-lg-6">
                            <div class="about__img-box">
                                <div class="about-img">
                                    <img style="mix-blend-mode: inherit;" src="<?=URL::to('file/eventos/'.$item['img'])?>" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="about__right">
                                <h2 class="about__title"><?=$item['titulo']?></h2>
                                <h4><?=Tools::formatoFechaVisualAbr($item['fecha'])?></h4>
                                <div hidden="" class="about__icon-box">
                                    <div class="about__icon">
                                        <span class="icon-data-analytics"></span>
                                    </div>
                                    <div class="about__icon-text">
                                        <p> </p>
                                    </div>
                                </div>
                                <p class="about__right-text"><?=$item['contenido']?></p>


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

<script>
    function replaceURLWithHTMLLinks(e){return e.replace(/(\(.*?)?\b((?:https?|ftp|file):\/\/[-a-z0-9+&@#\/%?=~_()|!:,.;]*[-a-z0-9+&@#\/%=~_()|])/gi,function(e,r,n){var t="";r=r||"";for(var a=/\(/g;a.exec(r);){var l;(l=/(.*)(\.\).*)/.exec(n)||/(.*)(\).*)/.exec(n))&&(n=l[1],t=l[2]+t)}return r+"<a href='"+n+"' target='_blank' rel='nofollow noopener'>"+n+"</a>"+t})}

    $(document).ready(function () {
        var listaE= document.getElementsByClassName('about__right-text');
        for (var i=0;i<listaE.length;i++){
            listaE[i].innerHTML=replaceURLWithHTMLLinks(listaE[i].innerHTML);
        }
        //var elm=document.getElementById("text2url");elm.innerHTML=replaceURLWithHTMLLinks(elm.innerHTML);
    })
</script>
</body>
</html>