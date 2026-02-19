<?php include('fragments/head-app.php')?>
<style>
    .body-box-card-banner{
        background-color: rgb(247 247 247 / 40%);
        position: absolute;
        overflow: hidden;
        width: 100%;
        height: 100%;
        padding: 10px
    }
</style>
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
                        <h1 class="m-0">Banners </h1>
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
            <div class="container-fluid" id="content-vue">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">

                                <div class="">
                                    <button class="btn btn-primary"  data-toggle="modal" data-target="#modal-baner-add">Agregar</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div v-for="(item,index) in listaBanners" class="col-md-4">
                                        <div class="body-box-card-banner">
                                            <button style="display: none" class="btn btn-info btn-sm"><i class="fa fa-edit"></i></button>
                                            <button @click="menosP(index)" class="btn btn-success btn-sm"><i class="fa fa-arrow-left"></i></button>
                                            <button @click="masP(index)" class="btn btn-success btn-sm"><i class="fa fa-arrow-right"></i></button>
                                            <button data-toggle="modal" data-target="#modal-baner-edt" @click="editadorElm(index)" class="btn btn-info btn-sm"><i class="fa fa-edit"></i></button>
                                            <button @click="deleteBanner(index)" class="btn btn-danger btn-sm"><i class="fa fa-times"></i></button>
                                            <div style="padding-top: 20px;" class="">
                                                <p>{{item.titulo1}}</p>
                                                <h2><strong>{{item.titulo2}}</strong></h2>
                                            </div>
                                        </div>
                                        <img style="max-width: 100%;" :src="getimgRuta(item.img)" alt="">
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="modal fade" id="modal-baner-add" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Nuevo  Banner</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form @submit.prevent="guardarBanner">
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label >Titulo Pequeño</label>
                                        <input id="titulo-1" type="text" class="form-control" >
                                    </div>
                                    <div class="form-group">
                                        <label >Titulo Grande</label>
                                        <input id="titulo-2" required type="text" class="form-control" >
                                    </div>
                                    <div class="form-group">
                                        <label >URL Redireccion</label>
                                        <input id="url-redir"  type="text" class="form-control" >
                                    </div>
                                    <div class="form-group">
                                        <label >Imagen: 1894 x 970 Pixeles "recomendado"</label>
                                        <input id="img-banner-add"  accept="image/*" required type="file" class="form-control" >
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
                <div class="modal fade" id="modal-baner-edt" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabe2l" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Nuevo  Banner</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form @submit.prevent="guardarEdtBanner">
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label >Titulo Pequeño</label>
                                        <input v-model="edt.titulo1" type="text" class="form-control" >
                                    </div>
                                    <div class="form-group">
                                        <label >Titulo Grande</label>
                                        <input v-model="edt.titulo2" required type="text" class="form-control" >
                                    </div>
                                    <div class="form-group">
                                        <label >URL Redireccion</label>
                                        <input v-model="edt.urld"  type="text" class="form-control" >
                                    </div>
                                    <div class="form-group">
                                        <label >Imagen: 1894 x 970 Pixeles "recomendado"</label>
                                        <input id="img-banner-edt"  accept="image/*" type="file" class="form-control" >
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
<!-- ./wrapper -->
<?php include 'fragments/footer-app.php'?>

<script>
    $(document).ready(function(){
        const app= new Vue({
            el:"#content-vue",
            data:{
                listaBanners:[],
                edt:{
                    index:0,
                    img: "",
                    titulo2: "",
                    titulo1: "",
                    urld: ""
                }
            },
            mounted(){
                this.getDataLista()
            },
            methods:{
                guardarEdtBanner(){
                    if ($("#img-banner-edt").val().length > 0){
                        var vue=this;
                        var fd = new FormData();
                        fd.append('file',$("#img-banner-edt")[0].files[0]);
                        $.ajax({
                            xhr: function() {
                                var xhr = new window.XMLHttpRequest();
                                xhr.upload.addEventListener("progress", function(evt) {
                                    if (evt.lengthComputable) {
                                        var percentComplete = ((evt.loaded / evt.total) * 100);
                                        //$('.progress-bar').css('width', percentComplete+'%').attr('aria-valuenow', percentComplete);
                                        //APP._data.progreso=percentComplete;
                                    }
                                }, false);
                                return xhr;
                            },
                            type: 'POST',
                            url: _URL+"/ajs/banner/save/img",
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
                                console.log(resp);
                                resp =JSON.parse(resp);
                                if (resp.res){
                                    /*app._data.listaBanners.push({
                                        "img": resp.img,
                                        "titulo1": $("#titulo-2").val(),
                                        "titulo2": $("#titulo-1").val(),
                                        "urld": $("#url-redir").val(),
                                    });*/
                                    app._data.listaBanners[vue.edt.index].img = resp.img
                                    app._data.listaBanners[vue.edt.index].urld = vue.edt.urld
                                    app._data.listaBanners[vue.edt.index].titulo1 = vue.edt.titulo1
                                    app._data.listaBanners[vue.edt.index].titulo2 = vue.edt.titulo2

                                    $("#img-banner-edt").val("")
                                    $("#modal-baner-edt").modal('hide')
                                    app.setDataLista()
                                }else{
                                    alertAdvertencia("No se pudo guardar la Imagen")
                                }

                            }
                        });
                    }else{
                        this.listaBanners[this.edt.index].urld = this.edt.urld
                        this.listaBanners[this.edt.index].titulo1 = this.edt.titulo1
                        this.listaBanners[this.edt.index].titulo2 = this.edt.titulo2
                        app.setDataLista()
                        $("#modal-baner-edt").modal('hide')
                    }
                },
                editadorElm(ind){
                    $("#img-banner-edt").val("")
                   // $("#modal-baner-edt").show()
                    this.edt.index=ind
                    this.edt.urld = this.listaBanners[this.edt.index].urld
                    this.edt.titulo1=this.listaBanners[this.edt.index].titulo1
                    this.edt.titulo2=this.listaBanners[this.edt.index].titulo2
                },
                guardarBanner(){
                    var fd = new FormData();
                    fd.append('file',$("#img-banner-add")[0].files[0]);
                    $.ajax({
                        xhr: function() {
                            var xhr = new window.XMLHttpRequest();
                            xhr.upload.addEventListener("progress", function(evt) {
                                if (evt.lengthComputable) {
                                    var percentComplete = ((evt.loaded / evt.total) * 100);
                                    //$('.progress-bar').css('width', percentComplete+'%').attr('aria-valuenow', percentComplete);
                                    //APP._data.progreso=percentComplete;
                                }
                            }, false);
                            return xhr;
                        },
                        type: 'POST',
                        url: _URL+"/ajs/banner/save/img",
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
                            console.log(resp);
                            resp =JSON.parse(resp);
                            if (resp.res){
                                app._data.listaBanners.push({
                                    "img": resp.img,
                                    "titulo1": $("#titulo-2").val(),
                                    "titulo2": $("#titulo-1").val(),
                                    "urld": $("#url-redir").val(),
                                });
                                $("#titulo-1").val("")
                                $("#titulo-2").val("")
                                $("#img-banner-add").val("")
                                $("#modal-baner-add").modal('hide')
                                app.setDataLista()
                            }else{
                                alertAdvertencia("No se pudo guardar la Imagen")
                            }

                        }
                    });
                },
                deleteBanner(index){
                    if (index!=-1){
                        this.listaBanners.splice(index, 1);
                        this.setDataLista()
                    }

                },
                menosP(index){
                    if (index-1>=0){
                        var obj = this.listaBanners[index]
                        index--;
                        var obj2=this.listaBanners[index]
                        this.listaBanners.splice(index, 1, obj);
                        this.listaBanners.splice(index+1, 1, obj2);
                        this.setDataLista()
                    }

                },
                masP(index){
                    if (index+1<this.listaBanners.length){
                        var obj = this.listaBanners[index]
                        index++;
                        var obj2=this.listaBanners[index]
                        this.listaBanners.splice(index, 1, obj);
                        this.listaBanners.splice(index-1, 1, obj2);
                        this.setDataLista()
                    }

                },
                setDataLista(){
                    _ajax("/ajs/website/banner/save",
                        "POST",{data:JSON.stringify(this.listaBanners)},
                        function (resp) {
                            console.log(resp);
                        }
                    )
                },
                getDataLista(){
                    _ajax("/ajs/website/banner/lista",
                        "POST",{},
                        function (resp) {
                            app._data.listaBanners = resp
                        }
                    )
                },
                getimgRuta(img){
                    return _URL+"/public/assets/images/backgrounds/"+img
                }
            }
        })
    })
</script>
</body>
</html>
