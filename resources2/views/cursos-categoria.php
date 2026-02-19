<?php include('fragments/head-app.php') ?>
<?php

$conexion = (new Conexion())->getConexion();

$listaCursos = $conexion->query("select * from cursos where estado=1");
$listaCatego = $conexion->query("select * from categorias_productos where estado=1 order by posicion asc");
$listaTesti = $conexion->query("select t.*,u.img, concat(p.nombres,' ',p.apellidos) nombre from testimonios t 
join usuarios u on t.id_usuario = u.usuario_id
join personas p on p.persona_id = u.id_persona
where t.estado='1'");
?>
<style>
    .precioC {
        position: absolute;
        background-color: #00408c;
        color: white;
        padding: 7px;
        width: 120px;
        text-align: center;
        border-bottom-right-radius: 20px;
    }

    .btnC {
        position: absolute;
        background-color: #1fb21f;
        color: white;
    }

    .box-box:hover {
        box-shadow: 0px 6px 23px -1px rgba(0, 0, 0, 0.75);
        -webkit-box-shadow: 0px 6px 23px -1px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: 0px 6px 23px -1px rgba(0, 0, 0, 0.75);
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
    <section class="shop-one" style="padding-top: 76px;padding-bottom: 8px;color: #00c1e2;">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h2 style="color: #00408c;">Nuestros Programas</h2>
                </div>
            </div>
        </div>
    </section>
    <section class="shop-one">
        <div class="container">
            <div class="row justify-content-center">
                <?php
                foreach ($listaCatego as $cat) { ?>

                    <div class="col-md-4">
                        <div class="box-box">
                            <a href="<?= URL::to('cursos/categoria/' . $cat['categoria_id'] . '/' . $cat['nombre']) ?>">
                                <div class="" style="text-align: center;">
                                    <h2><?= $cat['nombre'] ?></h2>
                                </div>
                                <img style="max-width: 100%;" alt=""
                                     src="<?= URL::to('file/categorias/' . $cat['img']) ?>">
                            </a>
                        </div>
                    </div>
                    <?php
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
                <iframe id="iframe-youtube" width="420" style="height: 540px;"
                        src="">
                </iframe>
            </div>
        </div>
    </section>


    <!--Site Footer One Start-->
    <?php include 'fragments/footer.php'; ?>
    <!--Site Footer One End-->
</div>
<div class="modal fade" id="modal-tenimonio" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Mi Testimonio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-testimonio">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tu Testimonio</label>
                        <textarea name="testimonio" rows="10" required class="form-control" ></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Agregar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </form>

        </div>
    </div>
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