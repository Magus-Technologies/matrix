<?php

$conexion = (new Conexion())->getConexion();

$cursoD = $conexion->query("select * from cursos where curso_id=" . $curso);
$dataCurso = null;



if ($row = $cursoD->fetch_assoc()) {
    $dataCurso = $row;
} else {
    header("Location: " . URL::to("cursos"));
    die();
}

$listaExtra = json_decode($dataCurso['extra'], true);

$escomrpado = false;
if (isset($_SESSION['usuario-inv'])) {
    $sql = "select * from compra_curso where id_curso='$curso' and id_usuario='{$_SESSION['usuario-inv']}' and (estado<>'0'  AND estado<>'3') ";
    if ($rr = $conexion->query($sql)->fetch_assoc()) {
        $escomrpado = true;
    }
}

$listaContenido = $conexion->query("select * from curso_contenido where id_curso='$curso'");


$titleHTML = "InValor | " . $dataCurso['nombre'];

$tituloGraf = $dataCurso['nombre'];
$imgGraf = URL::to('file/cursos/' . $dataCurso['img']);
$decripGraf = $dataCurso['descripcion'];

$isBrochure = (is_null($dataCurso['brochure'])?false:(strlen($dataCurso['brochure'])>0));

$listaCurRela= $conexion->query("select * from cursos where curso_id<>'$curso' and  estado='1' and id_categoria ='{$dataCurso['id_categoria']}' ORDER BY RAND() LIMIT 5");
?>


<?php include('fragments/head-app.php') ?>
<style>

    .imagen-curso{
        position:relative;
    }
    .imagen-curso .tex-v{
        background: #34343491;
        color: white;
        position: absolute;
        width: 98%;
        height: 96%;
        display: none;
        justify-content: center;
        align-items: center;
        cursor: pointer;
    }
    .imagen-curso:hover .tex-v{
        display: flex;
    }
    .content-broshure{
    
        border-radius: 12px;
        width: 100%;
        box-shadow: 2px 2px 14px 0px rgba(0,194,227,0.75);
        -webkit-box-shadow: 2px 2px 14px 0px rgba(0,194,227,0.75);
        -moz-box-shadow: 2px 2px 14px 0px rgba(0,194,227,0.75);
    }
    .box-tex-head{
        background-color: black;
        padding: 15px;
        color: white;
        overflow: hidden;
        border-radius: 10px;
        padding-top: 28px;

        box-shadow: 1px 9px 27px -16px rgba(0,194,227,0.75);
        -webkit-box-shadow: 1px 9px 27px -16px rgba(0,194,227,0.75);
        -moz-box-shadow: 1px 9px 27px -16px rgba(0,194,227,0.75);
    }
    .title-head{
        margin: 0;
        /* font-size: 34px; */
        text-transform: uppercase;
        font-weight: 800;
        color: white;
    }
    .start-a{
        color: #ffc617;
    }
    .more-data{
        overflow: hidden;
    }
    .conte-box-cursoss{
        padding-top: 30px;
    }
    .product-review__item__image {
        width: 94px;
        height: 94px;
    }
    .product-review__item__image img {
        max-width: 100%;
    }
    .conten-box-co{
        background-color: #fff;
        padding: 3px;
        border-bottom: 1px solid #bfbfbf;
        border-radius: 3px;
    }
    .conten-box-co img {
        padding: 3px;
        padding-top: 0px;
    }
    .conte-rela-curs:hover{
        cursor: pointer;
        box-shadow: 1px 3px 25px -7px rgba(0,0,0,0.75);
        -webkit-box-shadow: 1px 3px 25px -7px rgba(0,0,0,0.75);
        -moz-box-shadow: 1px 3px 25px -7px rgba(0,0,0,0.75);
    }
    .conte-rela-curs{
        margin: 24px;
        border-radius: 10px;
        overflow: hidden;
        position: relative;
    }
    .conte-rela-curs img{
        max-width: 100%;
    }
    .conte-rela-curs .data-cur{
        font-size: 12px;
        position: absolute;
        color: white;
        bottom: 0;
        left: 0;
        background-color: #0000004f;
        width: 100%;
        padding: 5px;
    }
    .precio-box {
        color: white;
        position: absolute;
        z-index: 2000;
        top: 0;
        right: 0;
        background: #00408c;
        padding: 7px;
        border-bottom-left-radius: 20px;
    }
    .conte-rela-curs .title-cd{
        font-size: 20px;
    }
    .progress-bar{
        background-color: #00c2e3;
    }
    .clr-wtsap{
        color: #0dc143;
    }
    .clr-telgr{
        color:#1c93e3;
    }
    .clr-fb{
        color:#0d8bf0;
    }
</style>
</head>

<body>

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
                        <li>
                        <li><a href="<?= URL::to('/cursos') ?>">cursos</a></li>
                        </li>
                        <li><span>/</span></li>
                        <li>Detalle</li>
                    </ul>
                    <h2>Detalle</h2>
                </div>
            </div>
        </section>

        <section class="product-details">
            <div class="container">
                <div class="row mb-4" style="overflow: hidden;">
                    <div class="col-lg-8">
                        <div class="box-tex-head">
                            <h4 style=" " class="title-head mb-2"><?= $dataCurso['nombre'] ?></h4>
                            <p><?=$dataCurso['descripcion']?></p>
                            <div class="more-data">
                                <span style="float: left">
                                    <img style=" max-width: 28px;" src="<?=URL::to("public/assets/images/favicons/favi1.png")?>"> InValor</span>
                                <div style="float: right" class=" ">
                                    <i class="fa fa-star start-a"></i>
                                    <i class="fa fa-star start-a"></i>
                                    <i class="fa fa-star start-a"></i>
                                    <i class="fa fa-star start-a"></i>
                                    <i class="fa fa-star start-a"></i>
                                    5
                                </div>
                            </div>
                            <div class="more-data">
                                <span style="float: left">DOCENTE: <?=$dataCurso['docente']?></span>
                                <span style="float: right">IDIOMA: ESPAÑOL</span>
                            </div>
                            <div class="more-data" style="margin-top: 10px;">

                                <span style="float: left;"><i class="fa fa-calendar"></i>  <strong>Actualizado:</strong> <?= Tools::formatoFechaVisual($dataCurso['incio']) ?>  </span>
                                <span style="float: right;"><i class="fa fa-clock"></i>  <strong>Duración:</strong> <?= $dataCurso['duracion'] ?>  </span>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h2 class="shop-one__sidebar__item__title">Lo que aprenderás</h2><!-- /.product-content__title -->
                                <div class="row">
                                    <?php

                                    $contenidoLista = explode("\n",$dataCurso['descripcion_larga']);
                                    //Tools::prettyPrint($contenidoLista);

                                    foreach ($contenidoLista as $conten){
                                        if (strlen(trim($conten))>0){
                                            echo '<p class="col-md-12"><i  style="color: #003f8b" class="fa fa-check" aria-hidden="true"></i> '.$conten.'</p>';
                                        }

                                    }
                                    ?>
                                </div>


                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h2 class="shop-one__sidebar__item__title">¿Para quién es este curso?</h2><!-- /.product-content__title -->
                                <div class="row">
                                    <?php

                                    $contenidoLista = explode("\n",$dataCurso['paquienes']);
                                    //Tools::prettyPrint($contenidoLista);

                                    foreach ($contenidoLista as $conten){
                                        if (strlen(trim($conten))>0){
                                            echo '<p class="col-md-12"><i style="color: #003f8b" class="fa fa-circle" aria-hidden="true"></i> '.$conten.'</p>';
                                        }

                                    }
                                    ?>
                                </div>

                            </div>
                        </div>

                        <div class="conte-box-cursoss">

                            <h4 class="shop-one__sidebar__item__title">Temario del curso</h4>

                            <div class="accrodion-grp faq-one-accrodion" data-grp-name="faq-one-accrodion">
                                <?php
                                $primero=true;
                                foreach ($listaContenido as $cont) {  ?>
                                    <div class="accrodion <?=$primero?'active':''?>">
                                        <div class="accrodion-title">
                                            <h4><span>.</span> <?= $cont['nombre'] ?></h4>
                                        </div>
                                        <div class="accrodion-content" style="">
                                            <div class="inner">


                                                <?php
                                                $listaDetalle = $conexion->query("select * from curso_conte_detalle where id_contenido='{$cont['curso_contenido_id']}'");
                                                foreach ($listaDetalle as $deta) {  ?>

                                                    <p> * <?= $deta['detalle'] ?></p>

                                                    <?php
                                                }

                                                ?>
                                            </div><!-- /.inner -->
                                        </div>
                                    </div>
                                    <?php
                                    $primero=false;
                                }
                                ?>
                            </div>

                        </div>
                        <section class="product-review">
                            <div class="container">
                                <h2 class="product-content__title">Valoración</h2>
                                <div class="row">
                                    <div class="col-md-12 row">
                                        <div class="col-md-3 text-center">
                                            <div class="col-md-12">
                                                <h2 style="font-size: 60px;color: var(--thm-black);text-transform: uppercase;font-weight: 800;">
                                                    5
                                                </h2>
                                            </div>
                                            <div class="col-md-12">
                                                <div class=" ">
                                                    <i class="fa fa-star start-a"></i>
                                                    <i class="fa fa-star start-a"></i>
                                                    <i class="fa fa-star start-a"></i>
                                                    <i class="fa fa-star start-a"></i>
                                                    <i class="fa fa-star start-a"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="col-md-12 mt-2">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>


                                        </div>
                                        <div class="col-md-3" style="font-size: 13px; line-height: 16px;">
                                            <div class="col-md-12  mt-2">
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star start-a"></i>
                                                100%
                                            </div>
                                            <div class="col-md-12  mt-2">
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star "></i>
                                                0%
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star "></i>
                                                <i class="fa fa-star "></i>
                                                0%
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star "></i>
                                                <i class="fa fa-star "></i>
                                                <i class="fa fa-star "></i>
                                                0%
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <i class="fa fa-star start-a"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                0%
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="product-review">
                            <div class="container">
                                <h2 class="product-content__title">Comentarios</h2><!-- /.product-content__title -->
                                <div  class="product-review__item">
                                    <div class="product-review__item__image">
                                        <img src="<?=URL::to("public/assets/images/update-23-09-2021/shop/shop-review-1-1.png")?>" alt="">
                                    </div><!-- /.product-review__item__image -->
                                    <div class="product-review__item__content">
                                        <div class="product-review__item__star">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                        </div><!-- /.product-review__item__star -->
                                        <div class="product-review__item__top">
                                            <h3 class="product-review__item__title">Mike Hardson</h3>
                                            <div class="product-review__item__meta">
                                                <?=Tools::formatoFechaVisualAbr(date("Y-m-d"))?> <span>.</span> 4:00 pm
                                            </div><!-- /.product-review__item__meta -->
                                        </div><!-- /.product-review__item__top -->
                                        <p class="product-review__item__text">Excelente curso , muy completo y entendible</p>
                                        <!-- /.product-review__item__text -->
                                    </div><!-- /.product-review__item__content -->
                                </div><!-- /.product-review__item -->

                            </div><!-- /.container -->
                        </section>



                    </div>
                    <div class="col-lg-4">
                        <div class="pt-3" style="background-color: #f2f4f8;padding: 15px;">
                            <div class="imagen-curso" style="padding: 4px">
                                <?php

                                if (!is_null($dataCurso['link_video'])&& strlen(trim($dataCurso['link_video']))>0){ ?>
                                    <div class="tex-v" onclick="$('#modal-video-curso').modal('show');">
                                        Ver Video
                                    </div>
                                <?php
                                }
                                ?>

                                <img style="max-width: 100%" src="<?= URL::to('file/cursos/' . $dataCurso['img']) ?>" alt="">
                            </div>
                            <div class="mt-3 text-center">
                                <h2 style="color: #00408c;" class="product-content__title">S/ <?=$dataCurso['precio']?></h2>
                            </div>
                            <div class="mt-3 text-center">
                                <?php
                                if($dataCurso['precio']>0){

                                    if ($escomrpado) { ?>
                                        <button type="button" class="thm-btn wishlist-btn" disabled>Comprado</button>
                                    <?php  } else {  ?>
                                        <button id="btn-compra" class="thm-btn wishlist-btn">Comprar curso</button>
                                    <?php  }

                                }else{

                                    ?>
                                    <button onclick="location.href='<?=URL::to('/club')?>'" class="thm-btn wishlist-btn">Comprar curso</button>
                                    <?php
                                }
                                ?>
                            </div>
                            <div class="" style="margin-top:20px">
                                <strong style="color:#00408c;">Este Curso Incluye</strong>

                                <?php

                                $contenidoLista = explode("\n",$dataCurso['incluye']);
                                //Tools::prettyPrint($contenidoLista);

                                foreach ($contenidoLista as $conten){
                                    if (strlen(trim($conten))>0){

                                        echo '<div class="pl-2"><i style="color: #003f8b" class="fa fa-check"></i>  '.$conten.'</div>';
                                    }

                                }
                                ?>

                            </div>

                            <div class="text-center" style="margin-top:20px">
                                <strong>Compartir</strong>
                            </div>
                            <div class="text-center" style="">
                                <a style="font-size: 28px;" class="clr-wtsap" target="_blank" href="https://api.whatsapp.com/send?text=<?= urlencode(URL::getFull()) ?>"><i class="fab fa-whatsapp"></i></a>
                                <a style="margin-left: 14px;font-size: 28px;" class="clr-telgr" target="_blank" href="https://xn--r1a.link/share/url?url=<?= urlencode(URL::getFull()) ?>"><i class="fab fa-telegram"></i></a>
                                <a style="margin-left: 14px;font-size: 28px;" class="clr-fb" target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(URL::getFull()) ?>"><i class="fab fa-facebook"></i></a>
                            </div>
                        </div>

                        <div class="pt-3 mt-4">
                            <h4 class="shop-one__sidebar__item__title">CURSOS RELACIONADOS</h4>
                            <div class="row">
                                <div class="col-md-12">




                                    <?php
                                    foreach ($listaCurRela as $curl){  ?>

                                            <a href="<?=URL::to("/cursos/{$curl['curso_id']}/{$curl['nombre']}")?>">
                                                <div class="conte-rela-curs mb-2">
                                                    <div class="data-cur">
                                                        <p class="m-0 title-cd"><b><?=$curl['nombre']?></b></p>
                                                        <div>
                                                            <p style="float: left;" class="m-0" style=""><i class="fa fa-clock"></i>  <strong>Duración:</strong> <?=$curl['duracion']?>  </p>
                                                            <p style="float: right;" class="m-0" ><i class="fa fa-star start-a"></i> 5</p>
                                                        </div>
                                                    </div>
                                                    <div class="precio-box">
                                                        <span style="font-size: 14px;">S/ <?=$curl['precio']?></span>
                                                    </div>

                                                    <img src="<?=URL::to("/file/cursos/".$curl['img'])?>">
                                                </div>
                                                <!--div class="conten-box-co row mb-3">
                                                    <div class="col-md-3 p-0">
                                                        <img style="max-width: 100%" src="<?=URL::to("/file/cursos/".$curl['img'])?>">
                                                    </div>
                                                    <div class="col-md-6 p-0" style="line-height: 15px !important;">
                                                        <p style="font-size: 15px;" class="m-0"><b><?=$curl['nombre']?></b></p>
                                                        <p class="m-0" style="padding-top: 7px;font-size: 13px;"><i class="fa fa-clock"></i>  <strong>Duración:</strong> <?=$curl['duracion']?>  </p>
                                                    </div>
                                                    <div class="col-md-3 p-0 text-center" style="    line-height: 21px;">
                                                        <p class="m-0" ><i class="fa fa-star start-a"></i> 5</p>
                                                        <p style="color: #00408c;font-size: 17px;" class="product-content__title m-0">S/ <?=$curl['precio']?></p>
                                                    </div>
                                                </div-->
                                            </a>


                                        <?php
                                    }
                                    ?>



                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div><!-- /.container -->
        </section><!-- /.product-details -->



      

        <!--Site Footer One Start-->
        <?php include 'fragments/footer.php'; ?>
        <!--Site Footer One End-->
    </div>

    <div class="modal fade" id="modal-video-curso" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <?php
                    $link_endCurso="https://www.youtube.com/embed/";
                    if (!is_null($dataCurso['link_video'])&& strlen(trim($dataCurso['link_video']))>0){
                        $link_endCurso .= explode("v=",$dataCurso['link_video'])[1];
                    }
                    ?>
                    <iframe  style="width: 100%;height: 418px;"
                            src="<?=$link_endCurso?>">
                    </iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-brochure-descarga" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Formulario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <a id="a-lin-dow" style="display:none" ></a>
                <form id="formulario-descar">
                    <input type="hidden" name="cursocod" value="<?=$curso?>">
                    <div class="modal-body">
                        <span class="">Complete el siguiente formulario para descargar el Brochure</span>
                        <div class="mb-3">
                            <label  class="form-label">Nombres</label>
                            <input name="nombres" type="text" class="form-control"  required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input name="email" type="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Telefono</label>
                            <input name="telefono" type="number" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">

                            </label>
                            <input type="checkbox" required> <a onclick="$('#modal-terminos-condi').modal('show');" href="javascript:void(0)"> Términos y Condicion</a>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Continuar y descargar   </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-terminos-condi" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Términos y Condiciones</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div style="overflow: auto;max-height: 361px;">
                        <p>
                            <?=$empresa['terminos_condiciones']?>
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <?php include "fragments/mobil-nav.php" ?>

    <!-- /.mobile-nav__wrapper -->

    <?php include "fragments/search-popup.php" ?>
    <!-- /.search-popup -->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="fa fa-angle-up"></i></a>


    <?php include "fragments/footer-app.php" ?>

</body>
<script>
    $(document).ready(function() {
        $("#formulario-descar").submit(function (evt) {
            evt.preventDefault();
            $("#loader-menor").show()
            _ajax("/ajs/descargar/brochure/ind/cursop","POST",$(this).serialize(),
                function (resp) {
                    /*$("#a-lin-dow").attr("href",_URL+"/file/temp/"+resp.file)
                    $("#a-lin-dow").attr("download",resp.nombre+"."+resp.file.split('.').pop())
                    $("#a-lin-dow").click()*/

                    var a = document.createElement('a');
                    var url = _URL+"/file/brochure/"+resp.file;
                    console.log(url);
                    a.href = url;
                    a.download = "B_"+resp.nombre+"."+resp.file.split('.').pop();
                    a.click();
                    window.URL.revokeObjectURL(url);
                    $("#formulario-descar").trigger("reset");

                    $("#modal-brochure-descarga").modal("hide");
                    console.log(resp);
                }
            )
        })
        $("#btn-compra").click(function () {
            if(<?=isset($_SESSION['usuario-inv'])?'true':'false' ?>){
                location.href='<?=URL::to('/checkout/'.$dataCurso['curso_id'])?>';
            }else{
                $("#modal-login").modal('show');
            }
        })
        $("#formPreguntar").submit(function(e) {
            e.preventDefault();
            if ($('#textAreaPregunta').val() == '') {
                alertAdvertencia('Advertencia', 'Ingrese su pregunta')
            } else {
                console.log($(this).serializeArray());
                let data = $(this).serializeArray();
                let idCurso = {
                    name: 'idCurso',
                    value: $('#idCurso').val()
                }
                let idUsuario = {
                    name: 'idUsuario',
                    value: $('#idUsuario').val()
                }
                data.push(idCurso);
                data.push(idUsuario)
                $.ajax({
                    type: "post",
                    url: _URL + '/ajs/hacerPregunta',
                    data: data,
                    success: function(resp) {
                        let data = JSON.parse(resp)
                        if (data) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Bien',
                                text: 'Enviaste tu pregunta correctamente',
                            }).then(function() {
                                window.location.reload();
                            });
                        }else{
                            alertError('Error','Ocurrio un error')
                        }
                    }
                });
            }
        })
    })
</script>

</html>