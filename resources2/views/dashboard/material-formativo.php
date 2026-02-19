<?php include "fragments/head-app.php"?>
<style>
    .car-box:hover{
        cursor: pointer;
        box-shadow: 0px 5px 18px -4px rgba(0,0,0,0.75);
        -webkit-box-shadow: 0px 5px 18px -4px rgba(0,0,0,0.75);
        -moz-box-shadow: 0px 5px 18px -4px rgba(0,0,0,0.75);
    }
</style>
</head>

<body data-topbar="dark" data-layout="horizontal" data-layout-size="boxed">
<div id="layout-wrapper">

    <?php include "fragments/header.php"?>
    <!-- Header END -->

    <!-- Side Nav START -->
    <?php include "fragments/side-nav.php"?>
    <!-- Side Nav END -->
    <div class="main-content" >


        <div class="page-content"  id="conten-vue">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="page-title-box">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="page-title">Material</h6>
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript:void(0)">DashBoard</a></li>
                                <li hidden class="breadcrumb-item"><a href="#">Horizontal</a></li>
                                <li hidden class="breadcrumb-item active" aria-current="page">Boxed Layout</li>
                            </ol>
                        </div>
                        <div class="col-md-4">
                            <div  class="float-end d-none d-md-block">

                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title">Material formativo</h4>
                                <p class="card-title-desc">Aquí encontraras video, libros y documentación necesaria proporcionada por InValor.</p>

                                <!-- Nav tabs -->

                                <ul class="nav nav-tabs nav-pills nav-justified" role="tablist">

                                    <li  @click="selectorPos(1)" class="nav-item waves-effect waves-light">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#home-1" role="tab" aria-selected="true">
                                            <span class="d-none d-md-block">Libros</span><span class="d-block d-md-none"><i class="mdi mdi-home-variant h5"></i></span>
                                        </a>
                                    </li>
                                    <li  @click="selectorPos(2)" class="nav-item waves-effect waves-light">
                                        <a class="nav-link" data-bs-toggle="tab" href="#profile-1" role="tab" aria-selected="false">
                                            <span class="d-none d-md-block">Glosario BVL</span><span class="d-block d-md-none"><i class="mdi mdi-account h5"></i></span>
                                        </a>
                                    </li>
                                    <li  @click="selectorPos(3)" class="nav-item waves-effect waves-light">
                                        <a class="nav-link" data-bs-toggle="tab" href="#messages-1" role="tab" aria-selected="false">
                                            <span class="d-none d-md-block">Videos</span><span class="d-block d-md-none"><i class="mdi mdi-email h5"></i></span>
                                        </a>
                                    </li>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content mt-3">
                                    <div class="tab-pane p-3 active" id="home-1" role="tabpanel">

                                        <div class="row">

                                            <div v-for="(item,index) in librosLista" @click="libroSeleccion(index)" class="col-lg-4">
                                                <div class="card card-body car-box">
                                                    <div class="row">
                                                        <div class="col-3">
                                                            <i style="font-size: 68px;"  :class="selectIconosFile(item.tipo)"></i>
                                                        </div>
                                                        <div class="col-9">
                                                            <h4 class="card-title">{{item.nombre}}</h4>
                                                            <p class="card-text">{{item.fecha}}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                        </div>

                                    </div>
                                    <div class="tab-pane p-3" id="profile-1" role="tabpanel">
                                        <div class="row">

                                            <div v-for="(item,index) in glosarioLista" @click="glosarioSeleccion(index)" class="col-lg-4">
                                                <div class="card card-body car-box">
                                                    <div class="row">
                                                        <div class="col-3">
                                                            <i style="font-size: 68px;"  :class="selectIconosFile(item.tipo)"></i>
                                                        </div>
                                                        <div class="col-9">
                                                            <h4 class="card-title">{{item.nombre}}</h4>
                                                            <p class="card-text">{{item.fecha}}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                        </div>
                                    </div>
                                    <div class="tab-pane p-3" id="messages-1" role="tabpanel">
                                        <div class="row">

                                            <div  v-for="(item,index) in videosLista" class="col-lg-6">
                                                <div class="card car-box">
                                                    <div class="card-body">

                                                        <h4 class="card-title">{{item.nombre}}</h4>

                                                        <!-- 16:9 aspect ratio -->
                                                        <div class="ratio ratio-16x9">
                                                            <iframe v-if="!item.isValor" :src="conversorYoutube(item.ruta)"></iframe>

                                                            <video v-if="item.isValor"
                                                                   controlslist="nodownload"

                                                                   class=" videojs-bin "
                                                                   controls
                                                                   preload="auto"
                                                                   height="300"

                                                                   data-setup="{}"
                                                            >
                                                                <source :src="conversorYoutube(item.ruta)"  />


                                                            </video>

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
        </div>

        <?php include 'fragments/footer.php'?>
    </div>
</div>


<?php include 'fragments/footer-app.php'?>

<script>

    $(document).ready(function(){
        const app = new Vue({
            el: "#conten-vue",
            data: {
                position:1,
                librosLista:[],
                glosarioLista:[],
                videosLista:[],
                isValor:false,
            },
            mounted(){
                this.cargarLibros()
            },
            methods: {
                conversorYoutube(url){
                    this.isValor=false;
                    if (url.includes("youtube")){
                        return 'https://www.youtube.com/embed/'+this.getParameterByName("v",url);
                    }else if (url.includes("invalor")){
                        return _URL+"/file/multimedia/"+ url.split("/-*-/")[1];
                    }else{
                       return  $(url).attr('src');
                    }
                },
                getParameterByName(name,ruta) {
                    name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]");
                    var regex = new RegExp("[\\?&]" + name + "=([^&#]*)"),
                        results = regex.exec(ruta);
                    return results === null ? "" : decodeURIComponent(results[1].replace(/\+/g, " "));
                },
                selectorPos(num){
                    this.position=num
                    this.librosLista=[];
                    this.glosarioLista=[];
                    this.videosLista=[];

                    if (num==1){
                        this.cargarLibros();
                    }else if ((num==2)){
                        this.cargarGlosarios();
                    }else if ((num==3)){
                        this.cargarVideos();
                    }
                },
                cargarVideos(){
                    _ajax("/dashboard/videos/lista",
                        "POST",{},
                        function (resp) {
                            app._data.videosLista=[]
                            resp.forEach(function (el) {
                                el.isValor=false;
                                if (el.ruta.includes("invalor")){
                                    el.isValor=true;
                                }
                                app._data.videosLista.push(el);
                            })
                            //app._data.videosLista=resp
                        }
                    )
                },
                videoSeleccion(index){
                    console.log(index);
                    const libro = this.videosLista[index]
                    window.open(libro.ruta);
                },
                glosarioSeleccion(index){
                    console.log(index);
                    const libro = this.glosarioLista[index]
                    window.open(_URL+"/file/glosarios/"+libro.archivo);
                },
                libroSeleccion(index){
                    console.log(index);
                    const libro = this.librosLista[index]
                    window.open(_URL+"/file/libros/"+libro.archivo);
                },
                cargarGlosarios(){
                    _ajax("/dashboard/glosarios/lista",
                        "POST",{},
                        function (resp) {
                            app._data.glosarioLista=resp
                        }
                    )
                },
                cargarLibros(){
                    _ajax("/dashboard/libros/lista",
                        "POST",{},
                        function (resp) {
                            app._data.librosLista=resp
                        }
                    )
                },
                selectIconosFile(type){
                    return iconosfile(type);
                }
            }
        })

        $("#conten-vue").on("contextmenu",".videojs-bin",function (evt) {
            evt.preventDefault();
        })
    })
    //<i class="far fa-file"></i>
    function iconosfile(tipe) {
        switch (tipe) {
            case "pdf":
                return 'far fa-file-pdf text-danger';
            case "doc":
                return 'far fa-file-word text-primary';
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