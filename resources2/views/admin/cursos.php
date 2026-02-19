<?php include('fragments/head-app.php')?>

<?php


$listarCursos= $conexion->query("select * from cursos where estado=1");

$listaCate= $conexion->query("select * from categorias_productos");

?>
<style>
    .cliked-b{
        color: #4c63c5;
    }
    .cliked-b:hover {
        cursor: pointer;
        color: #0f35b7;
    }
    .cliked-d{
        color: #bb4747;
    }
    .cliked-d:hover {
        cursor: pointer;
        color: #b70f0f;
    }
    .contenedor-cont{
        max-height: 182px;
        overflow: auto;
    }
</style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <div style="display: none" id="loader-menor">
        <div class="loadingio-spinner-rolling-470f67c8yf3"><div class="ldio-5fswx0mgej3">
                <div></div>
            </div></div>
    </div>
    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="<?=URL::to('public/img/'.$empresa['logo'])?>" alt="AdminLTELogo" height="38" width="130">
    </div>

    <!-- Navbar -->
    <?php include 'fragments/nav-bar.php'?>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <?php include 'fragments/aside.php'?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Cursos</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li hidden class="breadcrumb-item"><a href="#">Usuarios</a></li>
                            <li class="breadcrumb-item active">Cursos</li>
                        </ol>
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
                                        <h3 class="card-title">Lista de Cursos</h3>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button data-toggle="modal" data-target="#modal-reg-curso" type="button" class="btn btn-primary">
                                            <i class="fa fa-plus"></i> Agregar
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="table-cursos" class="text-center table table-bordered table-hover table-sm">
                                    <thead>
                                    <tr>
                                        <th></th>
                                        <th>Nombre</th>
                                        <th>Precio</th>
                                   
                                        <th>Duracion</th>
                                        <!--th>Brochure</th-->
                                        <th>Contenido</th>
                                        <!--th>Extra</th-->
                                        <th>Editar</th>
                                        <th></th>
                                        <th>Preguntas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach ($listarCursos as $curso){  ?>
                                        <tr>
                                            <td><?=$curso['curso_id']?></td>
                                            <td><?=$curso['nombre']?></td>
                                            <td>S/ <?=$curso['precio']?></td>                                        
                                            <td><?=$curso['duracion']?></td>
                                            <!--td><button data-brochure="<?=$curso['brochure']?>" data-clase="<?=$curso['curso_id']?>" class="btn-brochure btn btn-sm btn-primary"><i class="fa fa-file"></i></button></td-->
                                            <td><a href="<?=URL::to("/admin/cursos/detalle/".$curso['curso_id'])?>" data-clase="<?=$curso['curso_id']?>" class="btn btn-success btn-sm btn-lst"><i class="fa fa-align-justify"></i></a></td>
                                            <!--td><button data-clase="<?=$curso['curso_id']?>" class="btn btn-primary btn-sm btn-extra"><i class="fa fa-book"></i></button></td-->
                                            <td><button data-clase="<?=$curso['curso_id']?>" class="btn btn-info btn-sm btn-edt"><i class="fa fa-eye"></i></button></td>
                                            <td><button data-clase="<?=$curso['curso_id']?>" class="btn btn-danger btn-sm btn-del"><i class="fa fa-times"></i></button></td>
                                            <td><a href="<?=URL::to("/admin/cursos/preguntas/".$curso['curso_id'])?>" data-clase="<?=$curso['curso_id']?>" class="btn btn-info btn-sm btn-lst"><i class="fa fa-question"></i></a></td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    </tbody>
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
    <?php include 'fragments/footer.php'?>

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
                                <input  @change="onChangeimgR()" type="file" style="display: none" id="imgpwr"  accept="image/*">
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
                                <label>Última actualización </label>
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
                                    foreach ($listaCate as $cate){
                                        echo '<option value="'.$cate['categoria_id'].'">'.$cate['nombre'].'</option>';
                                    }
                                    ?>

                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Docente</label>
                                <input v-model="reg.docente" type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-12">
                                <label>Link Video de Presentación</label>
                                <input class="form-control" v-model="reg.link_video">
                            </div>

                        </div>
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Descriptcion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Lo que aprenderás</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="loqap-tab" data-toggle="tab" href="#loqapr" role="tab" aria-controls="profile" aria-selected="false">¿Para quién es este curso?</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="loqinclu-tab" data-toggle="tab" href="#loqinclu" role="tab" aria-controls="profile" aria-selected="false">Lo que incluye</a>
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
                            <span><b>Separe por párrafo o por línea la lista</b></span>
                            <textarea v-model="reg.descripcion_larga" placeholder="Escriba aqui..." class="form-control" rows="6"></textarea>
                        </div>
                        <div class="tab-pane fade" id="loqapr" role="tabpanel" aria-labelledby="profile-tab">
                            <br>
                            <span><b>Separe por párrafo o por línea la lista</b></span>
                            <textarea v-model="reg.incluye" placeholder="Escriba aqui..." class="form-control" rows="6"></textarea>
                        </div>
                        <div class="tab-pane fade" id="loqinclu" role="tabpanel" aria-labelledby="profile-tab">
                            <br>
                            <span><b>Separe por párrafo o por línea la lista</b></span>
                            <textarea v-model="reg.paraquienes" placeholder="Escriba aqui..." class="form-control" rows="6"></textarea>
                        </div>
                        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                            <br>
                            <div>
                                <h3>Contenido <i @click="addContePReg" class="fa fa-plus cliked-b"></i></h3>

                                <ol class="contenedor-cont">
                                    <li class="mt-2" v-for="(item,index) in reg.contenido">

                                        <input v-model="item.nombre"  class="col-md-9"> <i  @click="addConteDetaPReg(index)" class="fa fa-plus  cliked-b "></i> <i @click="delContePReg(index)" class="fas fa-minus cliked-d"></i>
                                        <ol>
                                            <li class="mt-1" v-for="(item2,index2) in item.detalles">
                                                <input v-model="item2.nombre"   class="col-md-8"> <i @click="delConteDetaPReg(index,index2)" class="fas fa-minus cliked-d"></i>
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
                                <input  @change="onChangeimgE()" type="file" style="display: none" id="imgpwe"  accept="image/*">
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
                                <label>Última actualización </label>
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
                                    foreach ($listaCate as $cate){
                                        echo '<option value="'.$cate['categoria_id'].'">'.$cate['nombre'].'</option>';
                                    }
                                    ?>

                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label>Link Video de Presentación</label>
                                <input class="form-control" v-model="edt.link_video">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Docente</label>
                                <input v-model="edt.docente" type="text" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <ul class="nav nav-tabs"  role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab2" data-toggle="tab" href="#home2" role="tab" aria-controls="home" aria-selected="true">Descriptcion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab2" data-toggle="tab" href="#profile2" role="tab" aria-controls="profile" aria-selected="false">Lo que aprenderás</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="loqap-tab2" data-toggle="tab" href="#loqapr2" role="tab" aria-controls="profile" aria-selected="false">¿Para quién es este curso?</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="loqiclu-tab2" data-toggle="tab" href="#loqiclu2" role="tab" aria-controls="profile" aria-selected="false">Lo que incluye</a>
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
                            <span><b>Separe por párrafo o por línea la lista</b></span>
                            <textarea v-model="edt.descripcion_larga" placeholder="Escriba aqui..." class="form-control" rows="6"></textarea>
                        </div>
                        <div class="tab-pane fade" id="loqapr2" role="tabpanel" aria-labelledby="profile-tab">
                            <br>
                            <span><b>Separe por párrafo o por línea la lista</b></span>
                            <textarea v-model="edt.paraquienes" placeholder="Escriba aqui..." class="form-control" rows="6"></textarea>
                        </div>
                        <div class="tab-pane fade" id="loqiclu2" role="tabpanel" aria-labelledby="profile-tab">
                            <br>
                            <span><b>Separe por párrafo o por línea la lista</b></span>
                            <textarea v-model="edt.incluye" placeholder="Escriba aqui..." class="form-control" rows="6"></textarea>
                        </div>
                        <div class="tab-pane fade" id="contact2" role="tabpanel" aria-labelledby="contact-tab">
                            <br>
                            <div>
                                <h3>Contenido <i @click="addContePEdt" class="fa fa-plus cliked-b"></i></h3>

                                <ol class="contenedor-cont">
                                    <li class="mt-2" v-for="(item,index) in edt.contenido">

                                        <input v-model="item.nombre"  class="col-md-9"> <i  @click="addConteDetaPEdt(index)" class="fa fa-plus  cliked-b "></i> <i @click="delContePEdt(index)" class="fas fa-minus cliked-d"></i>
                                        <ol>
                                            <li class="mt-1" v-for="(item2,index2) in item.detalles">
                                                <input v-model="item2.nombre"   class="col-md-8"> <i @click="delConteDetaPEdt(index,index2)" class="fas fa-minus cliked-d"></i>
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
    <div class="modal fade" id="modal-add-titulo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo Titulo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form @submit.prevent="agregarTituloExtraSEd">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Titulo</label>
                            <input id="texTituloExtraess" required type="text" class="form-control">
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
                            <button @click="agregItemExtra" type="button" class="btn btn-success"><i class="fa fa-plus"></i> Agegar</button>
                        </div>
                        <hr>
                        <div class="col-md-12">


                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item" v-for="(item,index) in tempExtra.extra">
                                        <a :class="index==0?'nav-link active':'nav-link'" :id="'v-tab'+index" data-toggle="tab" :href="'#v-pills-'+index" role="tab" :aria-controls="'v-pills-'+index" :aria-selected="index==0?'true':'false'">
                                            <i @click="eliminarItemExtraDERF(index)" class="btn btn-danger btn-sm">X</i> {{item.nombre}} <i  @click="editarSeltTituloSDS(index)" class="btn btn-info btn-sm fa fa-edit"></i></a>
                                    </li>
                                </ul>
                                <div  class="tab-content" id="myTabContent">
                                    <div  v-for="(item,index) in tempExtra.extra" :class="index==0?'tab-pane fade show active':'tab-pane fade'" :id="'v-pills-'+index" role="tabpanel" :aria-labelledby="'v-tab'+index">
                                        <textarea class="form-control" rows="5" v-model="item.contenido" ></textarea>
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
    
    <div class="modal fade" id="modal-brochure" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Brochure</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="form-group col-md-12">
                        <input type="hidden" id="cd-cud-m">
                        <label>Archivo Brochure</label>
                        <input id="file-brochure-add" type="file" class="form-control" >
                        <small class="form-text text-muted"><a target="_blank" id="img-file-brochure" href="#">Aquí para ver el BROCHURE.</a></small>
                    </div>
                    <div class="form-group col-md-12 text-center">
                        <button id="guardar-brochure" class="btn btn-primary">Guardar Archivo</button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
            </div>
        </div>
    </div>

</div>


<!-- ./wrapper -->
<?php include 'fragments/footer-app.php'?>

</body>
<script>
    var file
    $(document).ready(function(){
        $("#table-cursos").dataTable()



        $("#table-cursos").on("click",".btn-brochure", function(evt){
            
            const idC = $(this).data("clase");
            const urlBrochure = $(this).data("brochure");

            $("#cd-cud-m").val(idC)

            $("#img-file-brochure").attr("href", _URL+"/file/brochure/"+urlBrochure)

            $("#modal-brochure").modal("show");

        })
        $("#table-cursos").on("click",".btn-extra", function(evt){
            //console.log(evt.currentTarget)
            _ajax("/ajs/curso/extra/info","POST",{
                curso:$(evt.currentTarget).attr("data-clase")
                },
                function (resp) {
                    console.log(resp);
                    $("#modal-contenido-curso").modal("show");
                    app._data.tempExtra.cod=resp.data.curso_id
                    app._data.tempExtra.extra=JSON.parse(resp.data.extra)
                }
            )

        })
        $("#table-cursos").on("click",".btn-del", function(evt){
            var dato = ($(evt.currentTarget).attr('data-clase'))
            _ajax("/ajs/cursos/del","POST",{dato},function (resp) {
                if (resp.res){
                    location.reload();
                }else{
                    alertAdvertencia("Alerta","No se pudo eliminar")
                }
            })
        })
        $("#table-cursos").on("click",".btn-edt", function(evt){
            var dato = ($(evt.currentTarget).attr('data-clase'))
            _ajax("/ajs/cursos/inf","POST",{dato},function (resp) {
                if (resp.res){
                    $("#modal-edt-curso").modal("show");
                    app.seterEdt(resp.data)
                }else{
                    alertAdvertencia("Alerta","No se encontro el curso")
                }
            })
        })
        var app = new Vue({
            el:"#cont-vue",
            data:{
                rutaNoIng:'<?= URL::to('public/img/noimg.png') ?>',
                imgpw:'',
                imgpw2:'',
                indexTemp:0,
                tempExtra:{
                    cod:'',
                    extra:[]
                },
                reg:{
                    isfile:false,
                    file:null,
                    nombre:'',
                    precio:"",
                    inicio:"",
                    modalidad:"Online",
                    duracion:"",
                    horario:"",
                    descripcion_larga:"",
                    paraquienes:"",
                    descripcion_corta:"",
                    catego:'',
                    incluye:"",
                    docente:'',
                    link_video:'',
                    contenido:[]
                },
                edt:{
                    cursoD:'',
                    rutaRs:'',
                    isfile:false,
                    file:null,
                    incluye:"",
                    nombre:'',
                    precio:"",
                    inicio:"",
                    modalidad:"Online",
                    duracion:"",
                    horario:"",
                    catego:'',
                    descripcion_larga:"",
                    paraquienes:"",
                    descripcion_corta:"",
                    docente:'',
                    link_video:'',
                    contenido:[],
                    conteDel1:[],
                    conteDel2:[],
                }
            },
            methods:{
                guardarItemsExtrasAll(){
                    var temp = {...this.tempExtra}
                    temp.extra = JSON.stringify(temp.extra)
                    _ajax("/ajs/udt/curso/info/extra","POST",temp,
                        function (resp) {
                            console.log(resp);
                            alertExito("Guardado")
                            .then(function (){
                                $("#modal-contenido-curso").modal("hide")
                            })
                        }
                    )
                },
                eliminarItemExtraDERF(index){
                    this.tempExtra.extra.splice(index,1);
                },
                edtExtraTituloExtraSEd(){
                    this.tempExtra.extra[this.indexTemp].nombre=$("#texTituloExtraessEdt").val()
                    $("#modal-edt-titulo").modal("hide")
                },
                editarSeltTituloSDS(index){
                    console.log(index);
                    this.indexTemp=index;
                    $("#modal-contenido-curso").modal("hide")
                    $("#modal-edt-titulo").modal("show")
                    $("#texTituloExtraessEdt").val(this.tempExtra.extra[index].nombre)

                },
                agregarTituloExtraSEd(){
                    this.tempExtra.extra.push({
                        nombre:$("#texTituloExtraess").val(),
                        contenido:''
                    })
                    
                    $("#texTituloExtraess").val('')
                    $("#modal-add-titulo").modal("hide")
                },
                agregItemExtra(){
                    $("#modal-contenido-curso").modal("hide")
                    $("#modal-add-titulo").modal("show")
                },
                delContePReg(index){
                    this.reg.contenido.splice(index,1)
                },
                addContePReg(){
                    this.reg.contenido.push({nombre:'',detalles:[]})
                },
                delConteDetaPReg(index,index2){
                    this.reg.contenido[index].detalles.splice(index2,1)
                },
                addConteDetaPReg(index){
                    this.reg.contenido[index].detalles.push({nombre:''})
                },
                delContePEdt(index){
                    if (this.edt.contenido[index].id){
                        this.edt.conteDel1.push(this.edt.contenido[index].id)
                    }
                    this.edt.contenido.splice(index,1)
                },
                addContePEdt(){
                    this.edt.contenido.push({nombre:'',detalles:[]})
                },
                delConteDetaPEdt(index,index2){
                    if (this.edt.contenido[index].detalles[index2].id){
                        this.edt.conteDel2.push(this.edt.contenido[index].detalles[index2].id)
                    }
                    this.edt.contenido[index].detalles.splice(index2,1)
                },
                addConteDetaPEdt(index){
                    this.edt.contenido[index].detalles.push({nombre:''})
                },


                actualizar(){
                    const data={...this.edt}
                    data.contenido=JSON.stringify(data.contenido);
                    data.conteDel1=JSON.stringify(data.conteDel1);
                    data.conteDel2=JSON.stringify(data.conteDel2);
                    console.log(data);
                    if(data.isfile){
                        var fd = new FormData();
                        fd.append('file',data.file);
                        $.ajax({
                            xhr: function() {
                                var xhr = new window.XMLHttpRequest();
                                xhr.upload.addEventListener("progress", function(evt) {
                                    if (evt.lengthComputable) {
                                        //var percentComplete = ((evt.loaded / evt.total) * 100);
                                        //APP._data.progreso=percentComplete;
                                    }
                                }, false);
                                return xhr;
                            },
                            type: 'POST',
                            url: _URL + '/ajs/cursos/img',
                            data: fd,
                            contentType: false,
                            cache: false,
                            processData:false,
                            beforeSend: function(){
                                console.log('inicio');
                            },
                            error:function(err){
                                console.log(err);
                            },
                            success: function(resp){
                                $("#loader-menor").hide()
                                console.log(resp);
                                resp=JSON.parse(resp);
                                if (resp.res){
                                    data.file='';
                                    data.rutaRs=resp.datos;
                                    _ajax("/ajs/cursos/edt","POST",data,function (resp2) {
                                        if(resp2.res){
                                            alertExito("Exito","Se Actualizo")
                                                .then(function(){
                                                    location.reload();
                                                })
                                        }else{
                                            alertAdvertencia("Alerta","No se pudo actualizar el curso")
                                        }
                                    })
                                }else{
                                    alertError("Alerta","No se pudo Subir la imagen")
                                }
                            }
                        });
                    }else{
                        _ajax("/ajs/cursos/edt","POST",data,function (resp) {
                            if(resp.res){
                                alertExito("Exito","Se Actualizo")
                                    .then(function(){
                                        location.reload();
                                    })
                            }else{
                                alertAdvertencia("Alerta","No se pudo Agregar el curso")
                            }
                        })
                    }
                },
                seterEdt(datos){
                    if (datos.img.length>0){
                        this.imgpw2=_URL+'/file/cursos/'+datos.img
                    }else{
                        this.imgpw2=this.rutaNoIng;
                    }
                    this.edt = {
                        contenido:datos.contenido,
                        conteDel1:[],
                        conteDel2:[],
                        cursoD:datos.curso_id,
                        rutaRs:datos.img,
                        isfile:false,
                        link_video:datos.link_video,
                        paraquienes:datos.paquienes,
                        file:null,
                        nombre:datos.nombre,
                        precio:datos.precio,
                        incluye:datos.incluye,
                        docente:datos.docente,
                        inicio:datos.incio,
                        catego:datos.id_categoria,
                        modalidad:datos.modalidad,
                        duracion:datos.duracion,
                        horario:datos.horario,
                        descripcion_larga:datos.descripcion_larga,
                        descripcion_corta:datos.descripcion,
                    }
                },
                registrar(){
                    const data={...this.reg}
                    data.contenido=JSON.stringify(data.contenido);
                    data.rutaRs='';
                    if(data.isfile){
                        var fd = new FormData();
                        fd.append('file',data.file);
                        $.ajax({
                            xhr: function() {
                                var xhr = new window.XMLHttpRequest();
                                xhr.upload.addEventListener("progress", function(evt) {
                                    if (evt.lengthComputable) {
                                        //var percentComplete = ((evt.loaded / evt.total) * 100);
                                        //APP._data.progreso=percentComplete;
                                    }
                                }, false);
                                return xhr;
                            },
                            type: 'POST',
                            url: _URL + '/ajs/cursos/img',
                            data: fd,
                            contentType: false,
                            cache: false,
                            processData:false,
                            beforeSend: function(){
                                console.log('inicio');
                            },
                            error:function(err){
                                console.log(err);
                            },
                            success: function(resp){
                                $("#loader-menor").hide()
                                console.log(resp);
                                resp=JSON.parse(resp);
                                if (resp.res){
                                    data.file='';
                                    data.rutaRs=resp.datos;
                                    _ajax("/ajs/cursos/add","POST",data,function (resp2) {
                                        if(resp2.res){
                                            alertExito("Exito","Se Registro")
                                            .then(function(){
                                                location.reload();
                                            })
                                        }else{
                                            alertAdvertencia("Alerta","No se pudo Agregar el curso")
                                        }
                                    })
                                }else{
                                    alertError("Alerta","No se pudo Subir la imagen")
                                }
                            }
                        });
                    }else{
                        _ajax("/ajs/cursos/add","POST",data,function (resp) {
                            if(resp.res){
                                alertExito("Exito","Se Registro")
                                    .then(function(){
                                        location.reload();
                                    })
                            }else{
                                alertAdvertencia("Alerta","No se pudo Agregar el curso")
                            }
                        })
                    }

                },
                onChangeimgR(value) {
                     file = $("#imgpwr")[0]
                    if (file.files && file.files[0]){
                        this.imgpw=URL.createObjectURL(file.files[0])
                        this.reg.file=file.files[0];
                        this.reg.isfile=true
                    }

                },
                onChangeimgE(value) {
                    file = $("#imgpwe")[0]
                    if (file.files && file.files[0]){
                        this.imgpw2=URL.createObjectURL(file.files[0])
                        this.edt.file=file.files[0];
                        this.edt.isfile=true
                    }

                },
                onlyNumber ($event) {
                    //console.log($event.keyCode); //keyCodes value
                    let keyCode = ($event.keyCode ? $event.keyCode : $event.which);
                    if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) { // 46 is dot
                        $event.preventDefault();
                    }
                }
            },
            mounted() {
                this.imgpw=this.rutaNoIng;
                $('#modal-edt-titulo').on('hidden.bs.modal', function (e) {
                    $("#modal-contenido-curso").modal('show');
                })

                $('#modal-add-titulo').on('hidden.bs.modal', function (e) {
                    $("#modal-contenido-curso").modal('show');
                })
            }
        })

        $("#guardar-brochure").click(function () {
            if($("#file-brochure-add").val().length > 0) {
                $("#loader-menor").show()
                var fd = new FormData();
                fd.append('file',$("#file-brochure-add")[0].files[0]);
                fd.append('cod_curso',$("#cd-cud-m").val());
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                //var percentComplete = ((evt.loaded / evt.total) * 100);
                                //APP._data.progreso=percentComplete;
                            }
                        }, false);
                        return xhr;
                    },
                    type: 'POST',
                    url: _URL + '/ajs/admin/guardar/brochure',
                    data: fd,
                    contentType: false,
                    cache: false,
                    processData:false,
                    beforeSend: function(){
                        $("#loader-menor").show()
                        console.log('inicio');
                    },
                    error:function(err){
                        $("#loader-menor").show()
                        console.log(err);
                    },
                    success: function(resp){
                        $("#loader-menor").hide()
                        console.log(resp);
                        resp=JSON.parse(resp);
                        if(resp.res){
                            location.reload();
                        }else{
                            alertAdvertencia("No se pudo subir el archivo")
                        }
                    }
                });
            }else{
                alertAdvertencia("Primero Elija un archivo")
            }
        })
    })

</script>
</html>
