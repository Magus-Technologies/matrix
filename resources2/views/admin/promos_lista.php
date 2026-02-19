<?php include('fragments/head-app.php')?>

<?php

$listaCS= file_get_contents("utils/promos.json");


?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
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
                        <h1 class="m-0">Promociones</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li hidden class="breadcrumb-item"><a href="#">Usuarios</a></li>
                            <li class="breadcrumb-item active">Promociones</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <textarea style="display: none" id="conten-promos"><?=$listaCS?></textarea>
        <section id="conten-vue" class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="card col-md-12">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6"></div>
                                <div class="col-md-6 text-right" >
                                    <button data-toggle="modal" data-target="#agregar-banner" class="btn btn-primary">Agregar</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered text-center table-sm">
                                <thead>
                                <tr>
                                    <td>#</td>
                                    <td>Nombre</td>
                                    <td>Imagen</td>
                                    <td>Activo</td>
                                    <td></td>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(item,index) in lista">
                                    <th>{{index+1}}</th>
                                    <th>{{item.nombre}}</th>
                                    <th><a target="_blank" :href="urlData(item.img)" class="btn btn-info btn-sm"><i class="fa fa-file"></i></a></th>
                                    <th><input @change="cambiarEstado" type="checkbox" v-model="item.estado"></th>
                                    <th><button @click="eliminarItem(index)" class="btn btn-danger btn-sm"><i class="fa fa-times"></i></button></th>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div><!-- /.container-fluid -->

            <div class="modal fade" id="agregar-banner" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form @submit.prevent="agregar">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label >Nombre</label>
                                    <input id="nombre-input" required type="text" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label >Link vinculada</label>
                                    <input id="link-input"  type="text" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label >Imagen: Tamaño recomendado 1470 x 671 Pixeles</label>
                                    <input id="file-banner" required accept="image/*" type="file" class="form-control">
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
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
<!-- ./wrapper -->
<?php include 'fragments/footer-app.php'?>
<script>
    $(document).ready(function() {
        const app = new Vue({
            el: "#conten-vue",
            data:{
                lista:JSON.parse($("#conten-promos").val())
            },
            methods: {
                urlData(file){
                    return _URL+"/file/promos/"+file
                },
                eliminarItem(index){
                    this.lista.splice(index,1)
                    this.guardarInfo();
                },
                cambiarEstado(){
                    console.log("sssssssssssssssss")
                    this.guardarInfo();
                },
                guardarInfo(){
                    _ajax("/ajs/admin/guardarinfopromo","POST",{
                        info:JSON.stringify(this.lista),
                    },function(resp){
                        console.log(resp);
                    })
                },
                agregar(){
                    const vue=this;
                    var frmData = new FormData();
                    frmData.append('file', $("#file-banner")[0].files[0]);

                    $.ajax({
                        xhr: function() {
                            var xhr = new window.XMLHttpRequest();
                            xhr.upload.addEventListener("progress", function(evt) {
                                if (evt.lengthComputable) {
                                    var percentComplete = ((evt.loaded / evt.total) * 100);
                                    percentComplete= parseInt(percentComplete+"");

                                    $('.progress-bar').css('width', percentComplete+'%').attr('aria-valuenow', percentComplete).text(percentComplete+"%");
                                }
                            }, false);
                            return xhr;
                        },
                        type: 'POST',
                        url: _URL+'/ajs/subir/imagen/promos',
                        data: frmData,
                        contentType: false,
                        cache: false,
                        processData:false,
                        beforeSend: function(){
                            $('.progress-bar').css('width', 0+'%').attr('aria-valuenow', 0).text("");
                        },
                        error:function(err){
                            console.log(err.responseText)
                            alertAdvertencia('File upload failed, please try again.');
                        },
                        success: function(resp){
                            console.log(resp)
                            resp=JSON.parse(resp)
                            if (resp.res){
                                vue.lista.push({
                                    nombre:$("#nombre-input").val(),
                                    img:resp.data,
                                    link:$("#link-input").val(),
                                    estado:true
                                })
                                $("#nombre-input").val("")
                                $("#file-banner").val("")
                                vue.guardarInfo()
                                $("#agregar-banner").modal("hide")
                            }else{
                                alertAdvertencia("No se pudo subir la imagen")
                            }

                        }
                    });
                }
            }
        })
    })
</script>
</body>
</html>
