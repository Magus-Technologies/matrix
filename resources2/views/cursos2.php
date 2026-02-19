<?php include('fragments/head-app.php') ?>

<?php
$conexion = (new Conexion())->getConexion();


$cursos_lista = $conexion->query("SELECT c.*,cp.nombre catg_nom 
FROM cursos c
join categorias_productos cp 
    on cp.categoria_id = c.id_categoria
where c.estado='1' and c.id_categoria='$cate'");

$listaCatego=$conexion->query("SELECT  * FROM categorias_productos where estado='1'");


$cursos_lista_desta = $conexion->query("SELECT c.*,cp.nombre catg_nom 
FROM cursos c
join categorias_productos cp 
    on cp.categoria_id = c.id_categoria
where c.estado='1' ORDER BY RAND() limit 3");

$listaTesti = $conexion->query("select t.*,u.img, concat(p.nombres,' ',p.apellidos) nombre from testimonios t 
join usuarios u on t.id_usuario = u.usuario_id
join personas p on p.persona_id = u.id_persona
where t.estado='1'");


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
                <h2>Nuestros Cursos</h2>
            </div>
        </div>
    </section>


    <section class="cases-one cases-page">
        <div class="container">
            <div class="row">





                <div class="row" style="margin-top: 70px;margin-bottom: 20px;">
                    <div class="col-md-6">
                        <h4  class="shop-one__sidebar__item__title">Nuestros cursos </h4>
                    </div>
                    <div class="col-md-6 row  justify-content-md-end">
                        <div class=" col-md-6 ">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Buscar aqui" >
                                <button style="color: white; background-color: #00c1e2;" class="btn btn-info">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class=" col-md-5 ">
                            <div class="input-group">
                                <select class="form-control" name="" id="cate-sel-filtro">
                                    <option value="0">Todos</option>
                                    <?php
                                    foreach ($listaCatego as $cate){
                                        echo "<option value='{$cate['categoria_id']}'>{$cate['nombre']}</option>";
                                    }
                                    ?>

                                </select>
                                <span class="input-group-text" id="basic-addon1">Categorias</span>
                            </div>

                        </div>
                    </div>
                </div>

                <?php
                $segundos =0;
                foreach ($cursos_lista as $curso){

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


    <section class="shop-one">
        <div class="container">
            <div class="row">

                <div class="col-md-12 text-center">
                    <h2 style="color: #00408c;"><?=$empresa['titulo_video_curso']?></h2>
                </div>
                <input type="hidden" value="<?=$empresa['link_video_curso']?>" id="url-model-youtube">
                <iframe id="iframe-youtube" width="420" style="height: 537px;width: 71%;display: block;margin: auto;margin-top: 37px;"
                        src="">
                </iframe>
            </div>
        </div>
    </section>

    <section class="testimonials-one">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 " style="text-align: end;">
                    <?php
                    if (isset($_SESSION['usuario-inv'])){
                        echo '<button data-bs-toggle="modal" data-bs-target="#modal-tenimonio" class="btn btn-primary m-2">Agregar</button>';
                    }
                    ?>

                </div>
                <div class="col-xl-4">
                    <div class="testimonials-one__left">
                        <div class="section-title text-left">
                            <h2 class="section-title__title">Testimonio de nuestro Clientes</h2>
                            <span class="section-title__tagline">Clientes confiando en nosotros</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="testimonials-one__right">
                        <div class="testimonials-one__carousel owl-theme owl-carousel owl-loaded owl-drag">


                            <div class="owl-stage-outer">
                                <div class="owl-stage"
                                     style="transform: translate3d(-1600px, 0px, 0px); transition: all 0.5s ease 0s; width: 4800px;">

                                    <?php
                                    foreach ($listaTesti as $test){  ?>
                                        <div class="owl-item cloned" style="width: 370px; margin-right: 30px;">
                                            <div class="testimonials-one__single">
                                                <p class="testimonials-one__text"><?=$test['contenido']?></p>
                                                <div class="testimonials-one__client-info">
                                                    <h5 class="testimonials-one__client-name"><?=$test['nombre']?> </h5>
                                                    <p class="testimonials-one__client-title">Cliente</p>
                                                </div>
                                                <div class="testimonials-one__client-img">
                                                    <img hidden src="<?=URL::to('file/usuarios/'.$test['img'])?>" alt="">
                                                </div>
                                                <div hidden class="testimonials-one__quote"></div>
                                            </div>
                                        </div>

                                        <?php
                                    }
                                    ?>


                                </div>
                            </div>
                            <div class="owl-nav">
                                <button type="button" role="presentation" class="owl-prev"><span
                                            class="icon-right-arrow left"></span></button>
                                <button type="button" role="presentation" class="owl-next"><span
                                            class="icon-right-arrow"></span></button>
                            </div>
                            <div class="owl-dots disabled"></div>
                        </div>
                    </div>
                </div>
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
    function getParameterByNameURL(name, ruta) {
        name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]");
        var regex = new RegExp("[\\?&]" + name + "=([^&#]*)"),
            results = regex.exec(ruta);
        return results === null ? "" : decodeURIComponent(results[1].replace(/\+/g, " "));
    }

    $(document).ready(function() {
        $("#cate-sel-filtro").change(function(){
            if($(this).val()==0){
                $(".ctn-mdf").show();
            }else{
                $(".ctn-mdf").hide();
                $(".ctg-"+$(this).val()).show();
            }
        })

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
</body>
</html>