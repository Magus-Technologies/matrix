<?php include "fragments/head-app.php" ?>
</head>

<body data-topbar="dark" data-layout="horizontal" data-layout-size="boxed">
<div id="layout-wrapper">

    <!-- Header START -->
    <?php include "fragments/header.php"?>
    <!-- Header END -->

    <!-- Side Nav START -->
    <?php include "fragments/side-nav.php"?>
    <!-- Side Nav END -->
    <div class="main-content"  >

        <div id="conten-vue">
            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="page-title-box">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h6 class="page-title">Reporte Coyuntura</h6>
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="#">DashBoard</a></li>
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

                    <div v-if="isLimitado" class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <h3>Suscripción gratuita limitada  <strong>{{contador}}/1</strong> por mes</h3>
                                    <p>Se renueva cada mes</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-lg-6" v-for="(item,index) in listaRep">
                            <div class="card car-box">
                                <div class="card-body">

                                    <h3 class="card-title">{{item.titulo}}</h3>

                                    <!-- 16:9 aspect ratio -->
                                    <div class="ratio ratio-16x9">
                                        <iframe  :src="conversorYoutube(item.archivo)"></iframe>

                                        <video
                                               controlslist="nodownload"

                                               class=" videojs-bin "
                                               controls
                                               preload="auto"
                                               height="300"

                                               data-setup="{}"
                                        >
                                            <source :src="conversorYoutube(item.archivo)"  />


                                        </video>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="modal-reporte-sel">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Reporte</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <iframe style="width: 100%;height: 517px;" :src="urlReporte"></iframe>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cerrar</button>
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

<!-- Right bar overlay-->
<div class="rightbar-overlay"></div>

<?php include 'fragments/footer-app.php' ?>

<script>
    $(document).ready(function () {
        const app = new Vue({
            el: "#conten-vue",
            data: {
                isLimitado:false,
                contador:0,
                listaRep: [],
                urlReporte:''
            },
            mounted(){
                this.verificador()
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
                verificador(){
                    _ajax("/dashboard/lista/reporte/coyuntura/verificador",
                        "POST",{},
                        function (resp) {
                            console.log(resp);
                            app._data.isLimitado = resp.res
                            app._data.contador = resp.actual

                        }
                    )
                },
                viewReport(index,repor){
                    _ajax("/dashboard/lista/reporte/coyuntura/view",
                        "POST",{repor},
                        function (resp){
                            console.log(resp);
                            if(resp.res){
                                app._data.listaRep[index].rep_us_id=resp.data
                                app.verificador()
                            }
                        }
                    );
                },
                cargarLista() {
                    _ajax("/dashboard/lista/reporte/coyuntura",
                        "POST",{},
                        function (resp) {
                            console.log(resp);
                            app._data.listaRep = resp
                        }
                    )
                },
                mostrarReporte(index) {
                    var continuar=true;
                    if (this.isLimitado){
                        if (!(this.contador<1)){
                            continuar=false;
                        }
                    }
                    if (continuar){
                        this.urlReporte = _URL+"/file/reportecoyuntura/"+this.listaRep[index].archivo
                        $("#modal-reporte-sel").modal('show');
                        if (!(this.listaRep[index].rep_us_id>0)){
                            this.viewReport(index,this.listaRep[index].report_coyun_id)
                        }
                    }else{
                        alertAdvertencia("Ya sobrepaso su limite","Adquiera una suscripción de pago para no tener limites ")
                    }

                },
                selectIconosFile(type){
                    return iconosfile(type);
                }
            }
        })

        app.cargarLista()

        $("#conten-vue").on("contextmenu",".videojs-bin",function (evt) {
            evt.preventDefault();
        })
    })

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