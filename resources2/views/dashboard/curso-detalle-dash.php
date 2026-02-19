<?php

$conexion = (new Conexion())->getConexion();

$sql = "select * from cursos where curso_id='$cursoe'";
$contenidos = $conexion->query("select * from curso_contenido where id_curso='$cursoe' and estado=1");
$curso = $conexion->query($sql)->fetch_assoc();
/*  foreach ($contenidos as $cont) {
    echo "<pre>";
    var_dump($cont['curso_contenido_id']);
}
die(); */



//Tools::prettyPrint($curso);


?>
<?php include "fragments/head-app.php" ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@800&display=swap" rel="stylesheet">
<style>
    .file:hover {
        cursor: pointer;
        box-shadow: 2px 5px 14px -1px rgba(0, 0, 0, 0.75);
        -webkit-box-shadow: 2px 5px 14px -1px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: 2px 5px 14px -1px rgba(0, 0, 0, 0.75);
    }

    .car-box:hover {
        cursor: pointer;
        box-shadow: 0px 5px 18px -4px rgba(0, 0, 0, 0.75);
        -webkit-box-shadow: 0px 5px 18px -4px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: 0px 5px 18px -4px rgba(0, 0, 0, 0.75);
    }
</style>
<style>
    #textAreaPregunta {
        font-size: 14px;
        color: #726f84;
        height: 140px px;
        width: 100%;
        background: #f2f4f8;
        padding: 20px 30px 30px;
        border: none;
        border-radius: 0px;
        outline: none;
        margin-bottom: 20px;
        font-weight: 500;
    }

    #btnPreguntar {
        position: relative;
        display: inline-block;
        vertical-align: middle;
        -webkit-appearance: none;
        border: none;
        outline: none !important;
        background-color: #00c1e2;
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 18px 50px;
        transition: 500ms;
        letter-spacing: 0.1em;
    }
    .btn-del-preg{
        /*position: relative;*/
    }
</style>
</head>

<body data-topbar="dark" data-layout="horizontal" data-layout-size="boxed">
<div style="display: none" id="loader-menor">
    <div class="loadingio-spinner-rolling-470f67c8yf3">
        <div class="ldio-5fswx0mgej3">
            <div></div>
        </div>
    </div>
</div>
    <div id="layout-wrapper">
        <?php include "fragments/header3.php" ?>
        <!-- Header END -->

        <!-- Side Nav START -->
        <?php include "fragments/side-nav2.php" ?>

        <!-- Side Nav END -->
        <div class="main-content">


            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="page-title-box">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h6 class="page-title">DashBoard</h6>
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">DashBoard</a></li>
                                    <li hidden class="breadcrumb-item"><a href="#">Horizontal</a></li>
                                    <li hidden class="breadcrumb-item active" aria-current="page">Boxed Layout</li>
                                </ol>
                            </div>
                            <div class="col-md-4">
                                <div class="float-end d-none d-md-block">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    <div class="row">
                        <div class="">
                            <div id="card-lista" class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-10 text-center">
                                            <h2><?= $curso['nombre'] ?></h2>
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <a href="<?= URL::to('/dashboard/miscursos') ?>" class="btn btn-warning"><i class="fa fa-arrow-circle-left"></i> Regresar</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div id="cd-timeline">
                                        <ul class="timeline list-unstyled">
                                            <?php
                                            $secuencia = true;
                                            $contador = 0;
                                            foreach ($contenidos as $cont) {

                                                $secuencia = !$secuencia;
                                                $contador++;

                                                $isConte = false;
                                                if (strlen(trim(strip_tags($cont['contenido']))) > 0) {
                                                    $isConte = true;
                                                }

                                            ?>
                                                <li class="timeline-list <?= $secuencia ? 'right clearfix' : '' ?>">

                                                    <div <?= $isConte ? ' onclick="selConteDCurso(' . $contador . ',' . $cont['curso_contenido_id'] . ')" ' : '' ?> class="cd-timeline-content p-4 <?= $isConte ? 'file' : '' ?>">
                                                        <h5 id="titulom-<?= $contador ?>" class="mb-3"><?= $cont['nombre'] ?></h5>
                                                        <p class="mb-0 text-center">
                                                            <?= $isConte ? '<button class="btn btn-info">Ver</button>' : '' ?>

                                                        </p>
                                                        <div class="date bg-primary">
                                                            <h4><?= $contador ?></h4>
                                                            <p class="mb-0 text-white-50"></p>
                                                        </div>
                                                        <div id="itendeta-<?= $contador ?>" style="display: none"><?= $cont['contenido'] ?></div>
                                                    </div>
                                                </li>
                                            <?php
                                            }
                                            ?>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div id="card-contenido" class="card" style="display: none">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h2 id="titulo-card"></h2>
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <button onclick="regresarConteDCurso()" class="btn btn-warning"><i class="fa fa-arrow-left"></i> Regresar</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body" id="contenido-dom">
                                </div>
                                <div class="container">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="card-title">
                                                <h2 class="mb-3">Seccion de preguntas y respuestas</h2>
                                                <div class="card-body">
                                                    <div id="seccionPreguntas">
                                                    </div>
                                                    <div id="divParaPreguntar">
                                                        <div class="comment-form mt-5">
                                                            <h3 class="comment-form__title" style="text-transform: uppercase;color: black;font-family: 'Jost', sans-serif;font-size: 30px;">Escribe tu pregunta </h3>
                                                            <form id="formPreguntar">
                                                                <input type="hidden" name="idUsuario" id="idUsuario" value="<?php echo $_SESSION['usuario-inv'] ?>">

                                                                <div class="row">
                                                                    <div class="col-xl-12">
                                                                        <div class="comment-form__input-box">

                                                                            <textarea name="message" id="textAreaPregunta"></textarea>
                                                                        </div>
                                                                        <button type="submit" class="thm-btn comment-form__btn" id="btnPreguntar">Preguntar</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php include 'fragments/footer.php' ?>
        </div>
    </div>


    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

    <?php include 'fragments/footer-app.php' ?>


    <script>
        const usuarioC ='<?=$_SESSION['usuario-inv']?>'
        function regresarConteDCurso() {

            $("#card-contenido").hide()
            $("#card-lista").show("fade")
        }

        function eliminarPregunta(preg) {
            console.log(preg);
            $("#loader-menor").show()
            _ajax("/ajs/admin/respuesta/pre/del","POST",{cod:preg},
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        selConteDCurso(ind_temp,cursoContenId_temp)
                    }else{
                        alertAdvertencia("no se pudo eliminar")
                    }
                }
            )
        }

        var idParaUsar = ''

        var ind_temp='';
        var cursoContenId_temp='';

        function selConteDCurso(ind, cursoContenId) {
            ind_temp=ind
            cursoContenId_temp=cursoContenId
            $("#card-lista").hide()
            $("#card-contenido").show("fade")
            $("#contenido-dom").html($("#itendeta-" + ind).html())


            $.ajax({
                type: "post",
                url: _URL + '/ajs/preguntas/render',
                data: {
                    name: 'idCursoContenido',
                    value: cursoContenId
                },
                success: function(resp) {
                    $("#loader-menor").hide()
                    let dataZero = JSON.parse(resp)
                    console.log(dataZero);
                    let html = '';
                    dataZero.forEach(element => {
                        if(element.respuesta == null){
                            element.respuesta =''
                        }
                        var boton_del="";
                        if(usuarioC==element.usuario_id){
                            boton_del =`<button onclick="eliminarPregunta(${element.id_pre_res})" class="btn-del-preg btn-sm btn btn-danger"><i class="fa fa-times"></i></button>`;
                        }
                        html += `
                        <div class="d-flex mb-4 mt-5">
                        <div class="flex-shrink-0 me-3 imgPregunta">
                        <img class="rounded-circle avatar-sm fotoPregunton" src="${_URL + '/file/usuarios/' + element.img}"  alt="">
                        </div>
                        <div class="flex-grow-1 respuestaPreguntas">
                        <h3 class="m-0"><span style="font-weight:bold">Usuario:</span> ${element.pregunton}  ${boton_del}</h3>
                        <p class="text-muted"><span style="font-weight:bold">Pregunta:</span> ${element.pregunta}</p>
                        <p class="text-muted"><span style="font-weight:bold">Respuesta:</span> ${element.respuesta}</p>

                        </div>
                        </div>
                        `;

                    });
                    $('#seccionPreguntas').html(html)
                }
            });
            idParaUsar = cursoContenId

            /*   console.log($('#idCurso').val()); */
        }
        $(document).ready(function() {

            $("#card-contenido").on("click", ".card-file", function(evt) {
                window.open(_URL + "/file/mifiles/" + $(evt.currentTarget).attr('data-file'))
                console.log(evt.currentTarget);

            })
            $("#cardContrehtml").on("click", ".fil-open-mifl", function(evt) {
                evt.preventDefault();
                /*  console.log(evt);
                 return false; */
                console.log($('#idCurso').attr('data-idcurso'));
                window.open("/file/mifiles/" + $(evt.currentTarget).attr("href"));
            })
        })
        $(document).ready(function() {
            $("body").on("contextmenu", function(evt) {
                evt.preventDefault();
            })
            $("#formPreguntar").submit(function(e) {
                e.preventDefault();
                if ($('#textAreaPregunta').val() == '') {
                    alertAdvertencia('Advertencia', 'Ingrese su pregunta')
                } else {
                    /*  console.log($(this).serializeArray()); */
                    let data = $(this).serializeArray();
                    let idCursoContenidoId = {
                        name: 'idCursoContenidoID',
                        value: idParaUsar
                    }
                    $("#loader-menor").show()

                    data.push(idCursoContenidoId)
                    console.log(data);
                    $.ajax({
                        type: "post",
                        url: _URL + '/ajs/hacerPregunta',
                        data: data,
                        success: function(resp) {
                            $("#loader-menor").hide()
                            let data = JSON.parse(resp)
                            if (data) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Bien',
                                    text: 'Enviaste tu pregunta correctamente',
                                }).then(function() {
                                    selConteDCurso(ind_temp,cursoContenId_temp)
                                    //window.location.reload();
                                });
                            } else {
                                alertError('Error', 'Ocurrio un error')
                            }
                        }
                    });
                }
            })
        })
    </script>

</body>

</html>