<?php include('fragments/head-app.php') ?>

<?php

$conexion = (new Conexion())->getConexion();

$listaSus = $conexion->query("select * from suscripciones where estado=1");

$maxItemSus = 11;

$isSuscrito = false;

if (isset($_SESSION['usuario-inv'])) {
    $sql = "select * from usuario_suscripcion where id_usuario = '{$_SESSION['usuario-inv']}' and estado=1";
    if ($rowTemp = $conexion->query($sql)->fetch_assoc()) {
        $isSuscrito = true;
    }
}

$listaTesti = $conexion->query("select t.*,u.img, concat(p.nombres,' ',p.apellidos) nombre from testimonios t 
join usuarios u on t.id_usuario = u.usuario_id
join personas p on p.persona_id = u.id_persona
where t.estado='1'");

?>
<style>
    .table-suscript{
        font-size:15px;
    }
    .table-suscript>tbody{
        /*font-size:10px;*/
    }
    .table-suscript  td{
        font-size:14px;
    }
    thead{
        border-top: 1px solid white;
        border-left: 1px solid white;
        /*border-right: 1px solid white;*/
    }
    tbody{
        border-left: 1px solid white;
    }
    .plan-price{
        color: #3A4B5C;
        font-size: 24px;
        line-height: 26px;
        font-weight: 800;
    }
    .btn-plan{
        max-width: 184px;
        margin: 0 auto;
        padding: 10px;
        background: #00c2e3;
        border-radius: 40px;
        display: block;
        font-size: 18px;
        line-height: 1;
        color: #fff;
        font-weight: bold;
        margin-bottom: 9px;
    }

    .font-tbl{
        color: #00408c;
        font-size: 17px!important;
        font-weight: bold;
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
                        <li>club</li>
                    </ul>
                    <h2>club</h2>
                </div>
            </div>
        </section>

        <section class="services-one services-page">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6">
                        <div class="about__img-box">
                            <input type="hidden" value="<?= $empresa['link_video_club'] ?>" id="url-model-youtube">
                            <iframe id="iframe-youtube" style="height: 299px;width: 100%;" src="">
                            </iframe>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6">
                        <div class="about__right">
                            <h2 class="about__title">¿Qué es el Club InValor?</h2>
                            <h4></h4>
                            <div hidden="" class="about__icon-box">
                                <div class="about__icon">
                                    <span class="icon-data-analytics"></span>
                                </div>
                                <div class="about__icon-text">
                                    <p> </p>
                                </div>
                            </div>
                            <p class="about__right-text"><?= $empresa['contenido_club'] ?></p>


                        </div>
                    </div>
                </div>


            </div>
        </section>

        <?php
        if (isset($_SESSION['usuario-inv'])) {
        ?>
            <section class="testimonials-one services-page" style="padding: 80px 0 80px;">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h3 class="">Ingresa para ver tu suscripcion</h3><br>
                            <?php
                            if ($isSuscrito) { ?>
                                <a href="<?= URL::to('/dashboard') ?>" style="    font-size: 1.4em;" class="btn btn-primary">Ingresar</a>
                            <?php } else { ?>
                                <button onclick="alertAdvertencia('Usted No se ha suscrito aún','compre un curso o suscríbase a uno de nuestros servicios')" class="btn btn-primary">Ingresar
                                </button>
                            <?php }
                            ?>

                        </div>
                    </div>
                </div>
            </section>
        <?php
        } else {
        ?>
            <section class="testimonials-one services-page" style="padding: 80px 0 80px;">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h3 class="">¿Ya eres mienbro?</h3><br>
                            <button style="    font-size: 1.4em;" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-login">Ingresar
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        <?php
        }
        ?>


        <section class="services-one services-page">
            <div class="container" style="max-width: 1500px;">

                <?php
                if (Tools::getInfoDeviceConect()!="desktop"){
                ?>
                <div class="row">

                    <?php
                    foreach ($listaSus as $sus) {
                        $subItems = $conexion->query("select * from suscripcion_detalles where id_suscripcion=" . $sus['suscripcion_id']);
                    ?>
                        <style>
                            .cardSus {
                                display: grid;
                                gap: 1rem;
                                grid-auto-columns: 20rem;
                                grid-template-columns: repeat(auto-fill, minmax(15rem, 1fr));
                            }
                        </style>
                        <div class="col-lg-3 mb-6">
                            <div class="card"  >
                                <div class="card-header text-center pt-4 pb-3" style="background-color: #214187;color: white;">
                                    <span class=" " style=""><?= $sus['nombre'] ?></span>
                                    <h1 class="font-weight-bold mt-2" style="color: white;">
                                        <small>S/ </small><?= $sus['precio'] ?>
                                        <?php

                                        if ($sus['precio'] > 0) { ?>
                                            <small style="font-size: 22px;"> /<?php
                                                                                if ($sus['periodo'] == 'd') {
                                                                                    echo "Diario";
                                                                                } elseif ($sus['periodo'] == 'm') {
                                                                                    echo "Mensual";
                                                                                } elseif ($sus['periodo'] == 'a') {
                                                                                    echo "Anual";
                                                                                }
                                                                                ?></small>

                                        <?php }

                                        ?>

                                    </h1>
                                    <h5 class="mt-1" style="color: white;"><?= $sus['sub_nombre'] ?></h5>
                                </div>
                                <div class="card-body text-lg-start text-center pt-0" style="font-size: 14px;  padding-top: 19px!important;">
                                    <?php
                                    $contadorCel = 0;
                                    foreach ($subItems as $item) {
                                        $contadorCel++;
                                    ?>
                                        <div class="d-flex justify-content-lg-start justify-content-center " >
                                            <div class="icon icon-shapel icon-xs rounded-circle text-center" style="padding-top: 7px;">
                                                <i class="fas fa-check opacity-10" aria-hidden="true"></i>
                                            </div>
                                            <div>
                                                <span class="ps-3"><?= $item['detalle'] ?></span>
                                            </div>
                                        </div>
                                        <?php
                                    }

                                    for ($i = $contadorCel; $i < $maxItemSus; $i++) {
                                        echo '<div class="d-flex justify-content-lg-start justify-content-center " style="color: white;">
                                        <div class="icon icon-shapel icon-xs rounded-circle text-center" style="padding-top: 7px;">
                                        </div>
                                        <div>
                                            <span class="ps-3">MENORES COMISIONES SAB</span>
                                        </div>
                                    </div>';
                                    }


                                    if (isset($_SESSION['usuario-inv'])) {
                                        $sql = "select * from usuario_suscripcion
                                where id_suscripcion='{$sus['suscripcion_id']}' 
                                  and id_usuario='{$_SESSION['usuario-inv']}' and (estado=1 or estado=2 )";

                                        if ($temRow = $conexion->query($sql)->fetch_assoc()) {
                                        ?>
                                            <button style="font-size: 20px; width: 100%;" class="btn btn-icon btn-primary d-lg-block mt-3 mb-0" disabled>Suscrito
                                            </button>
                                        <?php
                                        } else {  ?>

                                            <a href="<?= URL::to('/checkout/suscripciones/' . $sus['suscripcion_id']) ?>" style="font-size: 20px;" class="btn btn-icon btn-primary d-lg-block mt-3 mb-0">
                                                Seleccionar
                                                <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i>
                                            </a>

                                        <?php

                                        }
                                    } else {
                                        ?>
                                        <a href="javascript:$('#modal-login').modal('show');" style="font-size: 20px;" class="btn btn-icon btn-primary d-lg-block mt-3 mb-0">
                                            Seleccionar
                                            <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i>
                                        </a>
                                    <?php
                                    }
                                    ?>


                                </div>
                            </div>
                        </div>

                    <?php
                    }
                    ?>


                </div>

                <?php
                }else{
                ?>
                    <table class="table table-sm table-bordered table-suscript">
                        <thead>

                        <tr style="border-bottom: 1px solid white;border-top: 1px solid white;border-left: 1px solid white;border-right: 1px solid white;">
                            <td  > </td>

                            <?php
                            foreach ($listaSus as $sus) {
                                $subItems = $conexion->query("select * from suscripcion_detalles where id_suscripcion=" . $sus['suscripcion_id']);

                                ?>
                                <td class="text-center">


                                    <?php

                                    if (isset($_SESSION['usuario-inv'])) {
                                        $sql = "select * from usuario_suscripcion
                                where id_suscripcion='{$sus['suscripcion_id']}' 
                                  and id_usuario='{$_SESSION['usuario-inv']}' and (estado=1 or estado=2 )";

                                        if ($temRow = $conexion->query($sql)->fetch_assoc()) {
                                            ?>
                                            <div>
                                                <h4 style="color:#008bab;font-weight: bold;" class=""><?php
                                                    $nomPlan = explode(" ",$sus['nombre']);
                                                    echo implode("<br>",$nomPlan)
                                                    ?></h4>
                                                <p class="plan-price">S/ <?=$sus['precio']?></p>
                                            </div>
                                            <?php
                                        } else {  ?>


                                            <div>
                                                <h4 style="color:#008bab;font-weight: bold;" class=""><?php
                                                    $nomPlan = explode(" ",$sus['nombre']);
                                                    echo implode("<br>",$nomPlan)
                                                    ?></h4>
                                                <p class="plan-price">S/ <?=$sus['precio']?></p>
                                            </div>

                                            <?php

                                        }
                                    } else {
                                        ?>
                                        <div>
                                            <h4 style="color:#008bab;font-weight: bold;" class=""><?php
                                                $nomPlan = explode(" ",$sus['nombre']);
                                                echo implode("<br>",$nomPlan)
                                                ?></h4>
                                            <p class="plan-price">S/ <?=$sus['precio']?></p>
                                        </div>
                                        <?php
                                    }
                                    ?>

                                </td>
                                <?php
                            }
                            ?>


                        </tr>

                        <tr>
                            <td style="font-size: 21px;text-align: center;background-color: #00408c;color: white;padding-bottom: 9px;border-radius: 42px;" >BENEFICIOS </td>

                            <?php
                            foreach ($listaSus as $sus) {
                                $subItems = $conexion->query("select * from suscripcion_detalles where id_suscripcion=" . $sus['suscripcion_id']);

                                ?>
                                <td class="text-center">


                                    <?php

                                    if (isset($_SESSION['usuario-inv'])) {
                                        $sql = "select * from usuario_suscripcion
                                where id_suscripcion='{$sus['suscripcion_id']}' 
                                  and id_usuario='{$_SESSION['usuario-inv']}' and (estado=1 or estado=2 )";

                                        if ($temRow = $conexion->query($sql)->fetch_assoc()) {
                                            ?>
                                            <button style="background-color: #001a1e;" class="btn btn-plan hvr-back-pulse-s" disabled>Estas Suscrito
                                            </button>
                                            <?php
                                        } else {  ?>
                                            <a href="<?= URL::to('/checkout/suscripciones/' . $sus['suscripcion_id']) ?>" class="btn btn-plan hvr-back-pulse-s">Elegir Plan</a>
                                            <?php

                                        }
                                    } else {
                                        ?>

                                        <a href="javascript:$('#modal-login').modal('show');" class="btn btn-plan hvr-back-pulse-s">Elegir Plan</a>
                                        <?php
                                    }
                                    ?>

                                </td>
                                <?php
                            }
                            ?>


                        </tr>

                        </thead>
                        <tbody>
                        <tr>
                            <td class="font-tbl">ASESORAMIENTO SAB</td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl">PROGRAMA BÁSICO DE INVERSIONES </td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl">REPORTE DIARIOS</td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl" >ANÁLISIS DE EMPRESAS</td>
                            <td class="text-center" style="color: #00408c; font-size: 19px;">Limitado</td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl">ANÁLISIS DE COYUNTURA</td>
                            <td class="text-center" style="color: #00408c; font-size: 19px;">Limitado</td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl">SEGUIMIENTO A NUESTROS PORTAFOLIOS</td>
                            <td class="text-center"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl">SEGUIMIENTO A NUESTRAS OPERACIONES</td>
                            <td class="text-center"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl">MATERIAL FORMATIVO</td>
                            <td class="text-center"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl" >GRUPO EXCLUSIVO DE INVERSIONISTAS </td>
                            <td class="text-center"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl">REUNIONES MENSUALES</td>
                            <td class="text-center"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl" >SEMINARIOS TRIMESTRALES</td>
                            <td class="text-center"></td>
                            <td class="text-center"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl" >REUNIÓN ANUAL (UNO A UNO)</td>
                            <td class="text-center"></td>
                            <td class="text-center"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl" >MENORES COMISIONES SAB</td>
                            <td class="text-center"></td>
                            <td class="text-center"></td>
                            <td class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl" >PROGRAMAS Y CURSOS</td>
                            <td class="text-center"></td>
                            <td class="text-center"></td>
                            <td class="text-center"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>
                        <tr>
                            <td class="font-tbl" >ASESORAMIENTO TRIBUTARIO</td>
                            <td class="text-center"></td>
                            <td class="text-center"></td>
                            <td class="text-center"></td>
                            <td style="border-right: 1px solid white;" class="text-center"><img style="max-width: 30px;" src="<?=URL::to('public/img/check.png')?>"></td>
                        </tr>




                        </tbody>
                    </table>
                <?php
                }
                ?>
            </div>
        </section>

        <section class="testimonials-one">
            <div class="container">
                <div class="row">
                    <div class="col-xl-4">
                        <div class="testimonials-one__left">
                            <div class="section-title text-left">
                                <h2 class="section-title__title">Testimonio de nuestro Clientes</h2>
                                <span class="section-title__tagline">Clientes confiando en nosotros</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-8">
                        <input type="hidden" value="<?= $empresa['link_video_testimonio'] ?>" id="url-model-youtube2">
                        <iframe id="iframe-youtube2" src="" style="width: 100%;height: 404px;"></iframe>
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
            $("#iframe-youtube").attr("src", "https://www.youtube.com/embed/" + getParameterByNameURL("v", $("#url-model-youtube").val()))
            $("#iframe-youtube2").attr("src", "https://www.youtube.com/embed/" + getParameterByNameURL("v", $("#url-model-youtube2").val()))
        })
    </script>

</body>

</html>