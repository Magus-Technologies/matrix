<?php include('fragments/head-app.php')?>
<?php

$listaItems=$conexion->query("select * from eventos where estado=1")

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
                        <h1 class="m-0">Eventos</h1>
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
                                        <h3 class="">Lista de Eventos</h3>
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
                                                <td><?=$item['evento_id']?></td>
                                                <td><?=$item['titulo']?></td>
                                                <td><?=Tools::formatoFechaVisualAbr($item['fecha'])?></td>
                                                <td><button data-item="<?=$item['evento_id']?>" class="btn-edt btn btn-info btn-sm"><i class="fa fa-eye"></i></button></td>
                                                <td><button data-item="<?=$item['evento_id']?>" class="btn-del btn btn-danger btn-sm"><i class="fa fa-times"></i></button></td>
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
    <!-- /.content-wrapper -->
    <?php include 'fragments/footer.php'?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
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
                    <div class="col-md-8">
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
                    <div class="col-md-4">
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
                    <div class="col-md-8">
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
                    <div class="col-md-4">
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
                    contenido:'',
                    file:'',
                    fecha:'',
                    isfile:false
                },
                edt:{
                    evento:'',
                    titulo:'',
                    fecha:'',
                    contenido:'',
                    file:'',
                    isfile:false
                }
            },
            methods:{
                getInfo(id){
                    console.log(id);
                    _ajax("/ajs/info/evento/web",
                        "POST",{id},
                        function (resp) {
                            app._data.edt.isfile=false
                            app._data.edt.titulo=resp.titulo
                            app._data.edt.contenido=resp.contenido
                            app._data.edt.fecha=resp.fecha
                            app._data.edt.evento=resp.evento_id
                            app._data.imgpw2=_URL+"/file/eventos/"+resp.img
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
                    fd.append("titulo",this.edt.titulo)
                    fd.append("fecha",this.edt.fecha)
                    fd.append("contenido",this.edt.contenido)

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
                        url: _URL + '/ajs/edt/evento/web',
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
                        url: _URL + '/ajs/add/evento/web',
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
            }
        })


        $("#table-conte").on("click",".btn-edt",function (evt) {
            var iditem=$(evt.currentTarget).attr("data-item")
            app.getInfo(iditem)
        })
        $("#table-conte").on("click",".btn-del",function (evt) {
            var iditem=$(evt.currentTarget).attr("data-item")
            _ajax("/ajs/del/evento/web",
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
