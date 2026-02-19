<?php include('fragments/head-app.php') ?>
<?php

$asesoramiento = $conexion->query("select * from asesoramiento_tributario where tributario_id='$aseso' ")->fetch_assoc();

//Tools::prettyPrint($asesoramiento);

?>
<style>
    .ratio {
        position: relative;
        width: 100%;
    }

    .ratio-4x3 {
        --bs-aspect-ratio: calc(3 / 4 * 100%);
    }

    .ratio > * {
        /*position: absolute;*/
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
</style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="<?= URL::to('public/img/' . $empresa['logo']) ?>" alt="AdminLTELogo"
             height="38" width="130">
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
                        <h1 class="m-0">Asesoramiento: </h1>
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
                <div class="row" id="cont-vue">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <h3><strong><?= $asesoramiento['titulo'] ?></strong></h3>
                                    </div>
                                    <div class="col-sm-6 text-right">
                                        <button @click="guardarInformacion" class="btn btn-primary">Guardar</button>
                                        <a href="<?=URL::to('/admin/asesoramiento')?>" class="btn btn-warning"><i class="fa fa-arrow-left"></i> Regresar</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row mt-2">
                                    <div class="col-md-5">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group"><label>Link De Video Youtube</label>

                                                    <div class="input-group">
                                                        <input v-model="reg.videoo"
                                                               type="text" class="form-control">
                                                        <div class="input-group-prepend">
                                                            <button data-toggle="modal" data-target="#modal-mis-archivos" class="btn btn-primary">Mis Archivos</button>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group"><label>Descripcion</label> <textarea
                                                          rows="4"  v-model="reg.descripcion"     class="form-control"></textarea></div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Fecha</label>
                                                    <input v-model="reg.fecha" type="date" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Link Zoon</label>
                                                    <input v-model="reg.linkZoon" type="text" class="form-control" >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <h3>Archivos</h3>
                                                    </div>
                                                    <div class="col-md-4 text-right">
                                                        <button onclick="$('#modal-add-file').modal('show');" class="btn btn-primary">Agregar</button>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-md-12">
                                                <table class="table table-striped table-bordered table-sm text-center">
                                                    <thead>
                                                    <tr>
                                                        <th>Nombre</th>
                                                        <th>Tipo</th>
                                                        <th>Archivo</th>
                                                        <th></th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr v-for="(item,index) in reg.files">
                                                        <td>{{item.nombre}}</td>
                                                        <td>{{item.tipo}}</td>
                                                        <td><a :href="getLinkURL('/file/mifiles/'+item.file)" class="btn btn-primary"><i class="fa fa-file"></i></a></td>
                                                        <td><button @click="eliminarItem(index)" class="btn btn-danger"><i class="fa fa-times"></i></button></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="modal-add-file" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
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
                    <div hidden class="col-md-12">
                        <div class="row">
                            <div class="col-md-12">
                                <h2>Pre Visualización</h2>
                                <div class="card border-box-card" style="">

                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="ratio ratio-4x3">
                                                    <iframe style="height: 333px;" :src="linkVideo"></iframe>
                                                </div>
                                            </div>
                                            <div class="col-md-7">
                                                <h2 style="font-weight: bold;">{{reg.titulo}}</h2>
                                                <p>{{reg.descripcion}}</p>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="card card-body car-box">
                                                            <div class="row">
                                                                <div class="col-3"><i
                                                                            class="far fa-file-pdf text-danger"
                                                                            style="font-size: 68px;"></i></div>
                                                                <div class="col-9"><h4 class="card-title">Ya
                                                                        sobrepasosul ímite</h4>
                                                                    <p class="card-text">2021-12-28 22:01:42</p></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="card card-body car-box">
                                                            <div class="row">
                                                                <div class="col-3"><i
                                                                            class="far fa-file-pdf text-danger"
                                                                            style="font-size: 68px;"></i></div>
                                                                <div class="col-9"><h4 class="card-title">Ya
                                                                        sobrepasosul ímite</h4>
                                                                    <p class="card-text">2021-12-28 22:01:42</p></div>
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

    <div class="modal fade" id="modal-mis-archivos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Mis Archivos</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="overflow-y: scroll;max-height: 60vh">
                    <?php
                    $listaMidFiles= Tools::dirToArray('file/multimedia/');
                    ?>
                    <table id="tabla-mis-archivos" class="text-center table table-bordered table-sm">
                        <thead>
                        <tr>
                            <th>Archivo</th>
                            <th>file</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $contador=0;
                        foreach ($listaMidFiles as $file){  ?>
                            <tr>
                                <td id="<?=$contador?>-file-multi"><?=$file?></td>
                                <td><a href="<?=URL::to('file/multimedia/'.$file)?>" target="_blank" class="btn btn-info"><i class="fa fa-file"></i></a></td>
                                <td><button onclick="seledfile(<?=$contador?>)" class="btn btn-success"><i class="fa fa-check"></i></button></td>
                            </tr>
                            <?php
                            $contador++;
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

</div>
<textarea style="display: none" id="area-vue-data"><?= json_encode($asesoramiento) ?></textarea>
<!-- ./wrapper -->
<?php include 'fragments/footer-app.php' ?>
<script>
    function seledfile(ind){
        $("#modal-mis-archivos").modal("hide")
        const urlVideo = (_URL+"/-*-/"+$("#"+ind+"-file-multi").text())
        app._data.reg.videoo=urlVideo
    }
    var app
    $(document).ready(function () {
         app = new Vue({
            el: '#cont-vue',
            data: {
                reg: {
                    id: '',
                    videoo: '',
                    video: '',
                    titulo: '',
                    linkZoon:'',
                    fecha:'',
                    descripcion: '',
                    files: []
                }
            },
            methods: {
                guardarInformacion(){
                    const data = {...this.reg}
                    data.files=JSON.stringify(data.files);
                    _ajax("/ajs/asesoramientotrubu/detalle/add","POST",data,
                        function (resp) {
                            console.log(resp);
                            alertExito("Guardado")
                        }
                    )
                },
                getParameterByName(name, ruta) {
                    name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]");
                    var regex = new RegExp("[\\?&]" + name + "=([^&#]*)"),
                        results = regex.exec(ruta);
                    return results === null ? "" : decodeURIComponent(results[1].replace(/\+/g, " "));
                },
                getLinkURL(ruta){
                    return _URL+ruta
                },
                eliminarItem(index){
                    this.reg.files.splice(index, 1)
                }
            },
            computed: {
                linkVideo() {
                    if (this.reg.videoo.includes("youtube")){
                        this.reg.video = 'https://www.youtube.com/embed/' + this.getParameterByName("v", this.reg.videoo);
                    }else{
                        this.reg.video = this.reg.videoo
                    }

                    return this.reg.video;
                }
            },
            mounted() {
                const obj = JSON.parse($("#area-vue-data").val())
                console.log(obj);
                this.reg.id = obj.tributario_id;
                this.reg.titulo = obj.titulo;
                this.reg.fecha = obj.fecha;
                this.reg.linkZoon = obj.linkzoon;
                if (obj.video){
                    if (obj.video.length > 0) {
                        if (obj.video.includes("youtube")){
                            var str =obj.video.split('/');
                            if (str.length == 5) {
                                this.reg.videoo ='https://www.youtube.com/watch?v='+str[str.length-1]
                            }
                        }else{
                            this.reg.videoo =obj.video
                        }
                    }
                }


                this.reg.descripcion = obj.descripcion;
                if(obj.archivos){
                    this.reg.files = JSON.parse(obj.archivos);
                }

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
                                app._data.reg.files.push({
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
                $("#file-add-res").change(function () {
                    $("#titulo-fil-from").val($(this).val().replace(/C:\\fakepath\\/i, ''))
                })
            }

        })
    })

    function iconosfile(tipe) {
        switch (tipe) {
            case "pdf":
                return 'far fa-file-pdf text-danger';
            case "doc":
                return 'far fa-file-word  text-primary';
            case "docx":
                return 'far fa-file-word text-primary';
            case "xls":
                return 'far fa-file-excel text-success';
            case "xlsx":
                return 'far fa-file-excel text-success';
            case "ppt":
                return 'far fa-file-powerpoint text-secondary';
            default:
                return 'far fa-file text-secondary';
        }
    }
</script>
</body>
</html>
