<?php

$conexion = (new Conexion())->getConexion();

$cursoD = $conexion->query("select * from cursos where curso_id=" . $curso);
$dataCurso = null;

/* $count = $conexion->query("SELECT COUNT(id_pre_res) AS cantidad  FROM preguntas_respuestas WHERE curso_id  ='$curso'")->fetch_assoc(); */
/* echo "<pre>";
var_dump($listarPreguntas);
die(); 
   */
/* $numeros = '1,9'; */
/* $idUsuario = []; 
die(); */
/* echo "<pre>";
var_dump($listarPreguntas);
die(); */
/* $idUsuario = [];
foreach ($listarPreguntas as $resp) {
    $idUsuario[] =  $resp[4];
    $getInfoUsuarioPersona = $conexion->query("SELECT * FROM usuarios AS usu INNER JOIN personas AS per ON per.persona_id=usu.id_persona WHERE  usuario_id in (" . implode(',', $idUsuario) . ")")->fetch_all();
} */
/* echo "<pre>";
var_dump($getInfoUsuarioPersona);
die(); */
/* echo "<pre>";
var_dump($getInfoUsuarioPersona); */
/* var_dump($sql);
die(); */
/* echo "<pre>";
var_dump($getInfoUsuarioPersona);
die(); */

/* echo "<pre>";
var_dump($idUsuario);
die(); */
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
?>


<?php include('fragments/head-app.php') ?>
<style>
    .content-broshure{
    
        border-radius: 12px;
        width: 100%;
        box-shadow: 2px 2px 14px 0px rgba(0,194,227,0.75);
        -webkit-box-shadow: 2px 2px 14px 0px rgba(0,194,227,0.75);
        -moz-box-shadow: 2px 2px 14px 0px rgba(0,194,227,0.75);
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
                <div class="row">
                    <div class="col-lg-6">
                        <div class="product-details__image">
                            <img src="<?= URL::to('file/cursos/' . $dataCurso['img']) ?>" alt="">
                        </div><!-- /.product-details__image -->
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="product-details__content">
                            <div class="product-details__content__top">
                                <h3 class="product-details__content__name"><?= $dataCurso['nombre'] ?></h3>
                                <div hidden class="product-details__content__price">S/<?= $dataCurso['precio'] ?></div>


                            </div>
                            <div class="news-details__social-list" style="margin-top:20px">
                                <a style="font-size: 28px;" target="_blank" href="<?= $empresa['whatsapp'] ?>, curso: <?= $dataCurso['nombre'] ?>"><i class="fab fa-whatsapp"></i></a>
                                <a style="margin-left: 14px;font-size: 28px;" class="clr-fb" target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(URL::getFull()) ?>"><i class="fab fa-facebook"></i></a>
                            </div>

                            <div class="product-details__content__text">

                            </div><!-- /.product-details__content__text -->
                            <div class=" ">

                                <div class=" "><strong>Modalidad:</strong> <?= $dataCurso['modalidad'] ?></div>
                                <div class=" "><strong>Duración:</strong> <?= $dataCurso['duracion'] ?></div>


                            </div><!-- /.product-details__content__quantity -->

                            <div class="product-details__content__buttons">
                                <?php
                                if($dataCurso['precio']>0){

                                if ($escomrpado) { ?>
                                    <button type="button" class="thm-btn wishlist-btn" disabled>Comprado</button>
                                <?php  } else {  ?>
                                    <button id="btn-compra" class="thm-btn wishlist-btn">Compar curso</button>
                                <?php  }

                                }else{

                                ?>
                                    <button onclick="location.href='<?=URL::to('/club')?>'" class="thm-btn wishlist-btn">Compar curso</button>
                                <?php
                                }
                                ?>

                                <!-- /.thm-btn wishlist-btn -->
                            </div><!-- /.product-details__content__buttons -->
                            <div hidden class="product-details__content__social">
                                <div class="product-details__content__social__text">Share with friends</div>
                                <!-- /.product-details__content__social__text -->
                                <a href="#" class="fab fa-facebook"></a>
                                <a href="#" class="fab fa-twitter"></a>
                                <a href="#" class="fab fa-instagram"></a>
                                <a href="#" class="fab fa-pinterest-p"></a>
                            </div><!-- /.product-details__content__social -->
                        </div><!-- /.product-details__content -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.product-details -->

        <section class="product-content">
            <div class="container">
               <div class="row">
                   <div class="<?=$isBrochure?'col-md-8':'col-md-12'?>">
                        <h2 class="product-content__title">DESCRIPCIÓN</h2><!-- /.product-content__title -->
                        <p><?= $dataCurso['descripcion_larga'] ?></p>
                   </div>
                   <?php
                   if ($isBrochure){  ?>
                       <div class="col-md-4">
                           <div class="content-broshure p-3">
                               <div class="col-md-12 text-center">
                                   <h3 style="color: #00408c;" class="product-content__title m-0">Brochure</h3>
                               </div>
                               <p>Para poder descargar haga clic en el siguiente botón </p>
                               <div class="col-md-12 text-center">
                                   <button  data-bs-toggle="modal" data-bs-target="#modal-brochure-descarga" class="btn btn-primary">Descargar</button>
                               </div>
                           </div>
                       </div>
                   <?php
                   }
                   ?>



               </div>
            </div><!-- /.container -->
        </section><!-- /.product-content -->

        

        <section class="product-content mt-5 mb-5">
            <div class="container">
                <h2 class="product-content__title">Contenido</h2><!-- /.product-content__title -->
                <div>
                    <ul class="list-unstyled reasons__list-box">
                        <?php

                        foreach ($listaContenido as $cont) {  ?>


                            <li>
                                <div class="reasons__icon">
                                    <span class="icon-tick"></span>
                                </div>
                                <div class="reasons__content">
                                    <h4 class="reasons__content-title"><?= $cont['nombre'] ?></h4>
                                    <?php
                                    $listaDetalle = $conexion->query("select * from curso_conte_detalle where id_contenido='{$cont['curso_contenido_id']}'");
                                    foreach ($listaDetalle as $deta) {  ?>

                                        <p style="margin-top: 2px;" class="reasons__content-text"> * <?= $deta['detalle'] ?></p>

                                    <?php
                                    }

                                    ?>
                                </div>
                            </li>


                        <?php
                        }

                        ?>


                    </ul>

                </div>
            </div><!-- /.container -->
        </section><!-- /.product-content -->
        <br>
        <br>
        <?php
        foreach ($listaExtra as $ext) { ?>
            <section class="product-content mt-5">
                <div class="container">
                    <h2 class="product-content__title"><?= $ext['nombre'] ?></h2><!-- /.product-content__title -->
                    <p><?= $ext['contenido'] ?></p>
                </div><!-- /.container -->
            </section>
        <?php
        }
        ?>
        <br>
        <br>

      

        <!--Site Footer One Start-->
        <?php include 'fragments/footer.php'; ?>
        <!--Site Footer One End-->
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