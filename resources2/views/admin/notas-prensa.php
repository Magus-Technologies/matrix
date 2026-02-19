<?php include('fragments/head-app.php')?>
<?php

$listaItems=$conexion->query("select * from notas_prensa where estado=1")

?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div style="display: none" id="loader-menor">
    <div class="loadingio-spinner-rolling-470f67c8yf3"><div class="ldio-5fswx0mgej3">
            <div></div>
        </div></div>
</div>
<div class="wrapper">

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
                        <h1 class="m-0">Notas de Prensa</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li hidden class="breadcrumb-item"><a href="#">Usuarios</a></li>
                            <li class="breadcrumb-item active">Usuarios</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h3 class="">Lista de Notas de Prensa</h3>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button  data-toggle="modal" data-target="#modal-reg-conte" class="btn btn-primary"> Agregar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="">
                                    <table id="table-conte" class="text-center table-sm table table-bordered">
                                        <thead>
                                        <tr>
                                            <th></th>
                                            <th>Titulo</th>
                                            <th>Fecha</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        foreach ($listaItems as $item){  ?>
                                            <tr>
                                                <td><?=$item['nota_prensa_id']?></td>
                                                <td><?=$item['titulo']?></td>
                                                <td><?=Tools::formatoFechaVisualAbr($item['fecha'])?></td>
                                                <td><button data-item="<?=$item['nota_prensa_id']?>" class="btn-edt btn btn-info btn-sm"><i class="fa fa-eye"></i></button></td>
                                                <td><button data-item="<?=$item['nota_prensa_id']?>" class="btn-del btn btn-danger btn-sm"><i class="fa fa-times"></i></button></td>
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
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <div id="cont-vue" class="">


        <div class="modal fade" id="modal-reg-conte" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog  modal-dialog-centered  modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Nuevo</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form @submit.prevent="guardar">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Titulo</label>
                                        <input required v-model="reg.titulo" type="text" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label>Fecha</label>
                                        <input required v-model="reg.fecha" type="date" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label>Contenido</label>
                                        <textarea required v-model="reg.contenido" rows="5" class="form-control"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Links</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Archivos</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content" id="myTabContent">
                                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                            <div class="p-2">
                                                <button type="button" @click="agregarLinkReg" class="btn btn-primary m-2">Agregar Link</button>
                                                <table class="table table-bordered table-sm text-center">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Link</th>
                                                        <th></th>
                                                    </tr>
                                                    <tr v-for="(item,index) in reg.extra.links">
                                                        <td>{{index+1}}</td>
                                                        <td>{{item.link}}</td>
                                                        <td><button @click="eliminarLinkReg(index)" type="button" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button></td>
                                                    </tr>
                                                    <tr v-if="reglink.isreg">
                                                        <td></td>
                                                        <td><input class="form-control form-control-sm" v-model="reglink.link"></td>
                                                        <td><button @click="agregaragregarLinkReg" type="button" class="btn btn-sm btn-success"><i class="fa fa-save"></i></button></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                            <div class="p-2">
                                                <button onclick="$('#modal-add-file').modal('show')" type="button" class="btn btn-primary m-2">Agregar Archivo</button>
                                                <table class="table table-bordered table-sm text-center">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Archivo</th>
                                                        <th>Tipo</th>
                                                        <th>File</th>
                                                        <th></th>
                                                    </tr>
                                                    <tr v-for="(item,index) in reg.extra.archivos">
                                                        <td>{{index+1}}</td>
                                                        <td>{{item.nombre}}</td>
                                                        <td>{{item.tipo}}</td>
                                                        <td><a :href="getLinkURL('/file/mifiles/'+item.file)" class="btn btn-primary"><i class="fa fa-file"></i></a></td>
                                                        <td><button @click="eliminarArchiReg(index)" type="button" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div hidden class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <span style="font-weight: bold">Imagen de 1037 x 644 pixeles</span>
                                        </div>
                                        <div class="col-md-12" style="margin-bottom: 5px;">
                                            <img style="max-width: 100%;" :src="imgpw" class="img-responsive">
                                        </div>
                                        <div class="col-md-12">
                                            <input    @change="onChangeimgR()" type="file" style="display: none" id="imgpwr"  accept="image/*">
                                            <button onclick="$('#imgpwr').click()" type="button" class="btn btn-success form-control">Cambiar</button>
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

        <div class="modal fade" id="modal-add-file" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Archivo</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="from-archivoadd">
                        <div class="modal-body">
                            <div class="form-group">
                                <label >Archivo</label>
                                <input required type="file" class="form-control" id="file-add-res" >
                            </div>
                            <div class="form-group">
                                <label >Titulo</label>
                                <input id="titulo-fil-from" required type="text" class="form-control" >
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Agregar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal-edt-file" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Archivo</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="from-archivoedt">
                        <div class="modal-body">
                            <div class="form-group">
                                <label >Archivo</label>
                                <input required type="file" class="form-control" id="file-edt-res" >
                            </div>
                            <div class="form-group">
                                <label >Titulo</label>
                                <input id="titulo-fil-fromedt" required type="text" class="form-control" >
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Agregar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-edt-conte" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog  modal-dialog-centered  modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Nuevo</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form @submit.prevent="actualizar">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Titulo</label>
                                        <input required v-model="edt.titulo" type="text" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label>Fecha</label>
                                        <input required v-model="edt.fecha" type="date" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label>Contenido</label>
                                        <textarea required v-model="edt.contenido" rows="5" class="form-control"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <ul class="nav nav-tabs" id="myTab2" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="home-tab2" data-toggle="tab" href="#home2" role="tab" aria-controls="home" aria-selected="true">Links</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="profile-tab2" data-toggle="tab" href="#profile2" role="tab" aria-controls="profile" aria-selected="false">Archivos</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content" id="myTabContent2">
                                        <div class="tab-pane fade show active" id="home2" role="tabpanel" aria-labelledby="home-tab">
                                            <div class="p-2">
                                                <button type="button" @click="agregarLinkEdt" class="btn btn-primary m-2">Agregar Link</button>
                                                <table class="table table-bordered table-sm text-center">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Link</th>
                                                        <th></th>
                                                    </tr>
                                                    <tr v-for="(item,index) in edt.extra.links">
                                                        <td>{{index+1}}</td>
                                                        <td>{{item.link}}</td>
                                                        <td><button @click="eliminarLinkEdt(index)" type="button" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button></td>
                                                    </tr>
                                                    <tr v-if="edtlink.isreg">
                                                        <td></td>
                                                        <td><input class="form-control form-control-sm" v-model="edtlink.link"></td>
                                                        <td><button @click="agregaragregarLinkEdt" type="button" class="btn btn-sm btn-success"><i class="fa fa-save"></i></button></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="profile2" role="tabpanel" aria-labelledby="profile-tab">
                                            <div class="p-2">
                                                <button onclick="$('#modal-edt-file').modal('show')" type="button" class="btn btn-primary m-2">Agregar Archivo</button>
                                                <table class="table table-bordered table-sm text-center">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Archivo</th>
                                                        <th>Tipo</th>
                                                        <th>File</th>
                                                        <th></th>
                                                    </tr>
                                                    <tr v-for="(item,index) in edt.extra.archivos">
                                                        <td>{{index+1}}</td>
                                                        <td>{{item.nombre}}</td>
                                                        <td>{{item.tipo}}</td>
                                                        <td><a :href="getLinkURL('/file/mifiles/'+item.file)" class="btn btn-primary"><i class="fa fa-file"></i></a></td>
                                                        <td><button @click="eliminarArchiEdt(index)" type="button" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div hidden class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <span style="font-weight: bold">Imagen de 1037 x 644 pixeles</span>
                                        </div>
                                        <div class="col-md-12" style="margin-bottom: 5px;">
                                            <img style="max-width: 100%;" :src="imgpw2" class="img-responsive">
                                        </div>
                                        <div class="col-md-12">
                                            <input @change="onChangeimgE()" type="file" style="display: none" id="imgpwe"  accept="image/*">
                                            <button onclick="$('#imgpwe').click()" type="button" class="btn btn-success form-control">Cambiar</button>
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

    </div>
    <!-- /.content-wrapper -->
    <?php include 'fragments/footer.php'?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
<?php include 'fragments/footer-app.php'?>
<script>
    $(document).ready(function() {
        $("#table-conte").DataTable()

        var app = new Vue({
            el:"#cont-vue",
            data:{
                rutaNoIng:'<?= URL::to('public/img/noimg.png') ?>',
                imgpw:'',
                imgpw2:'',
                reg:{
                    titulo:'',
                    fecha:'',
                    contenido:'',
                    file:'',
                    isfile:false,
                    extra:{
                        links:[],
                        archivos:[]
                    }
                },
                reglink:{
                    link:'',
                    isreg:false
                },
                edtlink:{
                    link:'',
                    isreg:false
                },
                edt:{
                    evento:'',
                    titulo:'',
                    fecha:'',
                    contenido:'',
                    file:'',
                    isfile:false,
                    extra:{
                        links:[],
                        archivos:[]
                    }
                }
            },
            methods:{
                eliminarArchiEdt(index){
                    this.edt.extra.archivos.splice(index,1)
                },
                eliminarLinkEdt(index){
                    this.edt.extra.links.splice(index,1)
                },
                agregaragregarLinkEdt(){
                    this.edtlink.isreg=false;
                    this.edt.extra.links.push({link:this.edtlink.link})
                },
                agregarLinkEdt(){
                    this.edtlink.isreg=true;
                    this.edtlink.link='';
                },
                getLinkURL(ruta){
                    return _URL+ruta
                },
                eliminarArchiReg(index){
                    this.reg.extra.archivos.splice(index,1)
                },
                eliminarLinkReg(index){
                    this.reg.extra.links.splice(index,1)
                },
                agregaragregarLinkReg(){
                    this.reglink.isreg=false;
                    this.reg.extra.links.push({link:this.reglink.link})
                },
                agregarLinkReg(){
                    this.reglink.isreg=true;
                    this.reglink.link='';
                },
                getInfo(id){
                    console.log(id);
                    _ajax("/ajs/info/notaprensa/web",
                        "POST",{id},
                        function (resp) {
                            app._data.edt.isfile=false
                            app._data.edt.titulo=resp.titulo
                            app._data.edt.fecha=resp.fecha
                            app._data.edt.contenido=resp.contenido
                            app._data.edt.evento=resp.nota_prensa_id
                            app._data.edt.extra=JSON.parse(resp.extra)
                            //console.log(resp);
                            $("#modal-edt-conte").modal("show");
                        }
                    )
                },
                actualizar(){
                    $("#loader-menor").show()
                    var fd = new FormData();
                    if (this.edt.isfile){
                        fd.append('file',this.edt.file);
                    }
                    fd.append("evento",this.edt.evento)
                    fd.append("fecha",this.edt.fecha)
                    fd.append("titulo",this.edt.titulo)
                    fd.append("contenido",this.edt.contenido)
                    fd.append("extra",JSON.stringify(this.edt.extra))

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
                        url: _URL + '/ajs/edt/notaprensa/web',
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
                                location.reload();
                            }else{
                                alertError("Alerta","No se pudo Subir la imagen")
                            }
                        }
                    });
                },
                guardar(){
                    $("#loader-menor").show()
                    var fd = new FormData();
                    if (this.reg.isfile){
                        fd.append('file',this.reg.file);
                    }
                    fd.append("titulo",this.reg.titulo)
                    fd.append("fecha",this.reg.fecha)
                    fd.append("contenido",this.reg.contenido)
                    fd.append("extra",JSON.stringify(this.reg.extra))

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
                        url: _URL + '/ajs/add/notaprensa/web',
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
                                location.reload();
                            }else{
                                alertError("Alerta","No se pudo Subir la imagen")
                            }
                        }
                    });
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
            },
            mounted() {
                this.imgpw=this.rutaNoIng;
                $("#from-archivoadd").submit(function (evt) {
                    evt.preventDefault();
                    var frmData = new FormData();
                    frmData.append('file', $("#file-add-res")[0].files[0]);

                    $("#loader-menor").show()
                    $.ajax({
                        xhr: function() {
                            var xhr = new window.XMLHttpRequest();
                            xhr.upload.addEventListener("progress", function(evt) {
                                if (evt.lengthComputable) {
                                    var percentComplete = ((evt.loaded / evt.total) * 100);
                                }
                            }, false);
                            return xhr;
                        },
                        type: 'POST',
                        url: _URL+'/ajs/files/upload/mis/filesarchvos',
                        data: frmData,
                        contentType: false,
                        cache: false,
                        processData:false,
                        beforeSend: function(){

                        },
                        error:function(err){
                            $("#loader-menor").hide()
                            console.log(err.responseText)
                            alertAdvertencia('File upload failed, please try again.');
                        },
                        success: function(resp){
                            $("#loader-menor").hide()
                            console.log(resp)
                            resp = JSON.parse(resp)
                            if (resp.res){
                                app._data.reg.extra.archivos.push({
                                    file:resp.file,
                                    tipo:resp.tipo,
                                    nombre:$("#titulo-fil-from").val()
                                })
                                $("#modal-add-file").modal('hide')

                            }else{
                                alertAdvertencia("No se pudo Agregar")
                            }
                        }
                    });
                })
                $("#from-archivoedt").submit(function (evt) {
                    evt.preventDefault();
                    var frmData = new FormData();
                    frmData.append('file', $("#file-edt-res")[0].files[0]);

                    $("#loader-menor").show()
                    $.ajax({
                        xhr: function() {
                            var xhr = new window.XMLHttpRequest();
                            xhr.upload.addEventListener("progress", function(evt) {
                                if (evt.lengthComputable) {
                                    var percentComplete = ((evt.loaded / evt.total) * 100);
                                }
                            }, false);
                            return xhr;
                        },
                        type: 'POST',
                        url: _URL+'/ajs/files/upload/mis/filesarchvos',
                        data: frmData,
                        contentType: false,
                        cache: false,
                        processData:false,
                        beforeSend: function(){

                        },
                        error:function(err){
                            $("#loader-menor").hide()
                            console.log(err.responseText)
                            alertAdvertencia('File upload failed, please try again.');
                        },
                        success: function(resp){
                            $("#loader-menor").hide()
                            console.log(resp)
                            resp = JSON.parse(resp)
                            if (resp.res){
                                app._data.edt.extra.archivos.push({
                                    file:resp.file,
                                    tipo:resp.tipo,
                                    nombre:$("#titulo-fil-from").val()
                                })
                                $("#modal-edt-file").modal('hide')

                            }else{
                                alertAdvertencia("No se pudo Agregar")
                            }
                        }
                    });
                })
                $("#file-edt-res").change(function () {
                    $("#titulo-fil-fromedt").val($(this).val().replace(/C:\\fakepath\\/i, ''))
                })
            }
        })


        $("#table-conte").on("click",".btn-edt",function (evt) {
            var iditem=$(evt.currentTarget).attr("data-item")
            app.getInfo(iditem)
        })
        $("#table-conte").on("click",".btn-del",function (evt) {
            var iditem=$(evt.currentTarget).attr("data-item")
            _ajax("/ajs/del/notaprensa/web",
                "POST",{iditem},
                function (resp) {
                    console.log(resp);
                    if(resp.res){
                        location.reload()
                    }else{
                        alertAdvertencia("Mo se pudo eliminar")
                    }
                }
            )
        })
    })
</script>
</body>
</html>
