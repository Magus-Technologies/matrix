<?php include('fragments/head-app.php') ?>

<?php

$explodeUrl = explode('/', $_GET['uri']);
$idPregunta = $explodeUrl[3];
$_SESSION['idDetalleContent'] = $idPregunta;
 /* var_dump($_SESSION['cursoIdPregunta']);
die();  
/* $listarPreguntas = $conexion->query("SELECT * FROM preguntas_respuestas WHERE curso_id ='$idPregunta'"); */




$listaCate = $conexion->query("select * from categorias_productos");

?>
<style>
    .cliked-b {
        color: #4c63c5;
    }

    .cliked-b:hover {
        cursor: pointer;
        color: #0f35b7;
    }

    .cliked-d {
        color: #bb4747;
    }

    .cliked-d:hover {
        cursor: pointer;
        color: #b70f0f;
    }

    .contenedor-cont {
        max-height: 182px;
        overflow: auto;
    }
</style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="<?= URL::to('public/img/' . $empresa['logo']) ?>" alt="AdminLTELogo" height="38" width="130">
        </div>

        <!-- Navbar -->
        <?php include 'fragments/nav-bar.php' ?>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <?php include 'fragments/aside.php' ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Preguntas</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <!--  <ol class="breadcrumb float-sm-right">
                            <li hidden class="breadcrumb-item"><a href="#">Usuarios</a></li>
                            <li class="breadcrumb-item active">Preguntas</li>
                        </ol> -->
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h3 class="card-title">Lista de Preguntas</h3>
                                        </div>

                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="table-cursos" class="text-center table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Pregunta</th>
                                                <th>Respuesta</th>
                                                <th>Responder</th>
                                                <th></th>
                                            </tr>
                                        </thead>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">


                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <?php include 'fragments/footer.php' ?>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <div id="cont-vue">


        <div class="modal fade" id="modal-reg-curso" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Nuevo Curso</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form @submit.prevent="registrar">
                        <div class="modal-body">

                            <div class="form-group">
                                <label>Nombre</label>
                                <input v-model="reg.nombre" required type="text" class="form-control">

                            </div>
                            <div class="row pb-3">
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <span style="font-weight: bold">Imagen de 1037 x 644 pixeles</span>
                                        </div>
                                        <div class="col-md-12" style="margin-bottom: 5px;">
                                            <img style="max-width: 100%;" :src="imgpw" class="img-responsive">
                                        </div>
                                        <div class="col-md-12">
                                            <input @change="onChangeimgR()" type="file" style="display: none" id="imgpwr" accept="image/*">
                                            <button onclick="$('#imgpwr').click()" type="button" class="btn btn-success form-control">Cambiar</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Precio</label>
                                            <input v-model="reg.precio" required @keypress="onlyNumber" type="text" class="form-control">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Inicio</label>
                                            <input v-model="reg.inicio" required type="date" class="form-control">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Modalidad</label>
                                            <input v-model="reg.modalidad" required type="text" Value="Online" class="form-control">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Duracion</label>
                                            <input v-model="reg.duracion" type="text" class="form-control">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Horario</label>
                                            <input v-model="reg.horario" type="text" class="form-control">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Categoria</label>
                                            <select required v-model="reg.catego" class="form-control">
                                                <?php
                                                foreach ($listaCate as $cate) {
                                                    echo '<option value="' . $cate['categoria_id'] . '">' . $cate['nombre'] . '</option>';
                                                }
                                                ?>

                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Descriptcion Corta</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Descriptcion Larga</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Contenido</a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        <br>
                                        <textarea v-model="reg.descripcion_corta" placeholder="Escriba aqui" class="form-control" rows="4"></textarea>
                                    </div>
                                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                        <br>
                                        <textarea v-model="reg.descripcion_larga" placeholder="Escriba aqui..." class="form-control" rows="6"></textarea>
                                    </div>
                                    <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                                        <br>
                                        <div>
                                            <h3>Contenido <i @click="addContePReg" class="fa fa-plus cliked-b"></i></h3>

                                            <ol class="contenedor-cont">
                                                <li class="mt-2" v-for="(item,index) in reg.contenido">

                                                    <input v-model="item.nombre" class="col-md-9"> <i @click="addConteDetaPReg(index)" class="fa fa-plus  cliked-b "></i> <i @click="delContePReg(index)" class="fas fa-minus cliked-d"></i>
                                                    <ol>
                                                        <li class="mt-1" v-for="(item2,index2) in item.detalles">
                                                            <input v-model="item2.nombre" class="col-md-8"> <i @click="delConteDetaPReg(index,index2)" class="fas fa-minus cliked-d"></i>
                                                        </li>
                                                    </ol>
                                                </li>
                                            </ol>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal-edt-curso" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Nuevo Curso</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form @submit.prevent="actualizar">
                        <div class="modal-body">

                            <div class="form-group">
                                <label>Nombre</label>
                                <input v-model="edt.nombre" required type="text" class="form-control">

                            </div>
                            <div class="row pb-3">
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <span style="font-weight: bold">Imagen de 1037 x 644 pixeles</span>
                                        </div>
                                        <div class="col-md-12" style="margin-bottom: 5px;">
                                            <img style="max-width: 100%;" :src="imgpw2" class="img-responsive">
                                        </div>
                                        <div class="col-md-12">
                                            <input @change="onChangeimgE()" type="file" style="display: none" id="imgpwe" accept="image/*">
                                            <button onclick="$('#imgpwe').click()" type="button" class="btn btn-success form-control">Cambiar</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Precio</label>
                                            <input v-model="edt.precio" required @keypress="onlyNumber" type="text" class="form-control">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Inicio</label>
                                            <input v-model="edt.inicio" required type="date" class="form-control">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Modalidad</label>
                                            <input v-model="edt.modalidad" required type="text" Value="Online" class="form-control">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Duracion</label>
                                            <input v-model="edt.duracion" type="text" class="form-control">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Horario</label>
                                            <input v-model="edt.horario" type="text" class="form-control">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Categoria</label>
                                            <select required v-model="edt.catego" class="form-control">
                                                <?php
                                                foreach ($listaCate as $cate) {
                                                    echo '<option value="' . $cate['categoria_id'] . '">' . $cate['nombre'] . '</option>';
                                                }
                                                ?>

                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="home-tab2" data-toggle="tab" href="#home2" role="tab" aria-controls="home" aria-selected="true">Descriptcion Corta</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="profile-tab2" data-toggle="tab" href="#profile2" role="tab" aria-controls="profile" aria-selected="false">Descriptcion Larga</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="contact-tab2" data-toggle="tab" href="#contact2" role="tab" aria-controls="contact" aria-selected="false">Contenido</a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="myTabContent2">
                                    <div class="tab-pane fade show active" id="home2" role="tabpanel" aria-labelledby="home-tab">
                                        <br>
                                        <textarea v-model="edt.descripcion_corta" placeholder="Escriba aqui" class="form-control" rows="4"></textarea>
                                    </div>
                                    <div class="tab-pane fade" id="profile2" role="tabpanel" aria-labelledby="profile-tab">
                                        <br>
                                        <textarea v-model="edt.descripcion_larga" placeholder="Escriba aqui..." class="form-control" rows="6"></textarea>
                                    </div>
                                    <div class="tab-pane fade" id="contact2" role="tabpanel" aria-labelledby="contact-tab">
                                        <br>
                                        <div>
                                            <h3>Contenido <i @click="addContePEdt" class="fa fa-plus cliked-b"></i></h3>

                                            <ol class="contenedor-cont">
                                                <li class="mt-2" v-for="(item,index) in edt.contenido">

                                                    <input v-model="item.nombre" class="col-md-9"> <i @click="addConteDetaPEdt(index)" class="fa fa-plus  cliked-b "></i> <i @click="delContePEdt(index)" class="fas fa-minus cliked-d"></i>
                                                    <ol>
                                                        <li class="mt-1" v-for="(item2,index2) in item.detalles">
                                                            <input v-model="item2.nombre" class="col-md-8"> <i @click="delConteDetaPEdt(index,index2)" class="fas fa-minus cliked-d"></i>
                                                        </li>
                                                    </ol>
                                                </li>
                                            </ol>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modalListaPreguntas" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Respuesta</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="frmRespuesta">
                        <input type="hidden" name="idPreguntaRespuesta" id="idPreguntaRespuesta" value="">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Respuesta</label>
                                <textarea class="form-control" name="respuestaInput" id="respuestaInput" style="min-height: 250px;max-height: 250px;"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-edt-titulo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Titulo</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form @submit.prevent="edtExtraTituloExtraSEd">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Titulo</label>
                                <input id="texTituloExtraessEdt" required type="text" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-contenido-curso" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Contenido Extra</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 text-right p-2">
                                <button @click="agregItemExtra" type="button" class="btn btn-success"><i class="fa fa-plus"></i> Agregar</button>
                            </div>
                            <hr>
                            <div class="col-md-12">


                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item" v-for="(item,index) in tempExtra.extra">
                                        <a :class="index==0?'nav-link active':'nav-link'" :id="'v-tab'+index" data-toggle="tab" :href="'#v-pills-'+index" role="tab" :aria-controls="'v-pills-'+index" :aria-selected="index==0?'true':'false'">
                                            <i @click="eliminarItemExtraDERF(index)" class="btn btn-danger btn-sm">X</i> {{item.nombre}} <i @click="editarSeltTituloSDS(index)" class="btn btn-info btn-sm fa fa-edit"></i></a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="myTabContent">
                                    <div v-for="(item,index) in tempExtra.extra" :class="index==0?'tab-pane fade show active':'tab-pane fade'" :id="'v-pills-'+index" role="tabpanel" :aria-labelledby="'v-tab'+index">
                                        <textarea class="form-control" rows="5" v-model="item.contenido"></textarea>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button @click="guardarItemsExtrasAll" type="button" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- ./wrapper -->
    <?php include 'fragments/footer-app.php' ?>

</body>
<script>
    /*   const _URL = '<?= URL::to('/') ?>'; */
    var file
    var id
    $(document).ready(function() {

        $('#table-cursos').DataTable({
            destroy: true,
            "ajax": {
                url: _URL + '/ajs/preguntas/render/admin/responder',
                method: "POST", //usamos el metodo POST
                "dataSrc": ""
            },
            language: {
                url: "ServerSide/Spanish.json",
            },
            "columns": [{
                    data: "id_pre_res",
                    class: 'text-center'
                },
                {
                    data: "pregunta",
                    class: 'text-center'
                },
                {
                    data: "respuesta",
                    class: 'text-center'
                },

                {
                    data: null,
                    class: "text-center",
                    render: function(data, type, row) {
                        return `<div class="text-center">
                        <div class="btn-group"><button data-id="${Number(
                        row.id_pre_res
                    )}"  class="btn btn-info btn-sm btnResponderPregunta"><i class="fa fa-reply"></i> </button></div></div>`;
                    },
                },
                {
                    data: null,
                    class: "text-center",
                    render: function(data, type, row) {
                        return `<button data-resp="${row.id_pre_res}" class="btn-del btn btn-danger btn-sm"><i class="fa fa-times"></i></button>`
                    }
                }

            ]
        });

        $("#table-cursos").on("click", ".btn-del ", function(evt) {
            const cod = $(evt.currentTarget).data("resp");
            console.log(cod);
            _ajax("/ajs/admin/respuesta/pre/del","POST",{cod},
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        location.reload()
                    }else{
                        alertAdvertencia("No se pudo eliminar")
                    }
                }
            )
        })
        $("#table-cursos").on("click", ".btnResponderPregunta ", function(event) {
            $("#loader-menor").show()
            var table = $("#tablaServicios").DataTable();
            var trid = $(this).closest("tr").attr("id");
            var id = $(this).data("id");
            $("#modalListaPreguntas").modal("show");
            $("#modalListaPreguntas")
                .find(".modal-title")
                .text("Responder la pregunta N° " + id);
            $.ajax({
                type: "post",
                url: _URL + '/ajs/getRespuesta',
                data: {
                    name: 'id',
                    value: id
                },
                success: function(resp) {
                    $("#loader-menor").hide()
                    let dataZero = JSON.parse(resp)
                    $('#respuestaInput').val(dataZero[0]['respuesta'])
                    $('#idPreguntaRespuesta').val(dataZero[0]['id_pre_res'])
                }
            });
        });

        $('#btnResponder').click(function() {
            id = $(this).attr("data-id")
            console.log(id);
            console.log('nice');
            $('#modalListaPreguntas').modal('show');
        })

        $('#frmRespuesta').submit(function(e) {
            e.preventDefault();
            let data = $(this).serializeArray()
            console.log(data);
            $.ajax({
                type: "post",
                url: _URL + '/ajs/responder/preguntas',
                data: data,
                success: function(resp) {
                    $("#loader-menor").hide()
                    if (resp) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Bien',
                            text: 'Respondiste Correctamente',
                        }).then(function() {
                            window.location.reload();
                        });
                    } else {
                        alertaError('Error', 'No se pudo responder la pregunta')
                    }
                }
            });
        })


    })
</script>

</html>