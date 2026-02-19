<?php include "fragments/head-app.php" ?>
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

<div class="layout-wrapper">

    <!-- Header START -->
    <?php include "fragments/header.php" ?>
    <!-- Header END -->

    <!-- Side Nav START -->
    <?php include "fragments/side-nav.php" ?>
    <!-- Side Nav END -->

    <div class="main-content">


        <div class="page-content">
            <div class="container-fluid" id="conten-vue">

                <!-- start page title -->
                <div class="page-title-box" >
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="page-title">Reporte Diario</h6>
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript:void(0)">DashBoard</a></li>
                                <li hidden class="breadcrumb-item"><a href="#">Horizontal</a></li>
                                <li hidden class="breadcrumb-item active" aria-current="page">Boxed Layout</li>
                            </ol>
                        </div>
                        <div class="col-md-4">
                            <div  class="float-end d-none d-md-block">
                                <div hidden class="dropdown">
                                    <button class="btn btn-primary  dropdown-toggle" type="button"
                                            id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="mdi mdi-cog me-2"></i> Settings
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="#">Action</a>
                                        <a class="dropdown-item" href="#">Another action</a>
                                        <a class="dropdown-item" href="#">Something else here</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#">Separated link</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">

                    <div class="col-md-3" v-for="(item,index) in listaRep">
                        <div class="card car-box">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div class="media">
                                        <div class="avatar avatar-image rounded">
                                            <i style="font-size: 24px;"
                                               :class="selectIconosFile(item.tipo)"></i>

                                        </div>
                                        <div class="m-l-10">
                                            <h5 class="m-b-0">{{item.titulo}}</h5>
                                            <span class="text-muted font-size-13">{{item.fecha}}</span>
                                        </div>
                                    </div>
                                    <div class="dropdown dropdown-animated scale-left">

                                    </div>
                                </div>
                                <p class="m-t-5">{{item.decrip}}</p>
                                <div class="text-center">
                                    <button @click="mostrarReporte(index)" class="btn btn-primary">Ver Reporte</button>
                                </div>
                                <div class="mt-1">
                                    <div class="d-flex justify-content-between">
                                        <span class="font-weight-semibold"> </span>
                                        <span class="font-weight-semibold"> </span>
                                    </div>
                                    <div  v-if="item.rep_us_id>0" class="progress progress-sm m-t-10">
                                        <div class="progress-bar bg-success" role="progressbar"
                                             style="width: 100%"></div>
                                    </div>
                                    <div v-else class="progress progress-sm m-t-10">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: 100%"></div>
                                    </div>

                                </div>
                                <div class="m-t-20">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div v-if="item.rep_us_id>0">
                                            <span class="badge  bg-success">Leido</span>
                                        </div>
                                        <div v-else>
                                            <span class="badge bg-info">Sin Leer</span>
                                        </div>

                                        <div>
                                            <a class="m-r-5" href="javascript:void(0);" data-toggle="tooltip"
                                               title="Pamela Wanda">
                                                <div class="avatar avatar-image avatar-sm">
                                                    <img style="max-width: 80%;" src="<?= URL::to('public/assets/images/favicons/favi1.png') ?>"
                                                         alt="">
                                                </div>
                                            </a>
                                        </div>
                                    </div>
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

        <?php include 'fragments/footer.php'?>
    </div>
</div>


<?php include 'fragments/footer-app.php' ?>

<script>
    $(document).ready(function () {
        const app = new Vue({
            el: "#conten-vue",
            data: {
                listaRep: [],
                urlReporte:''
            },
            methods: {
                viewReport(index,repor){
                    _ajax("/dashboard/lista/reporte/diario/view",
                        "POST",{repor},
                        function (resp){
                            if(resp.res){
                                app._data.listaRep[index].rep_us_id=resp.data
                            }
                        }
                    );
                },
                cargarLista() {
                    _ajax("/dashboard/lista/reporte/diario",
                        "POST",{},
                        function (resp) {
                            app._data.listaRep = resp
                        }
                    )
                },
                mostrarReporte(index) {
                    this.urlReporte = _URL+"/file/reportediario/"+this.listaRep[index].archivo
                    $("#modal-reporte-sel").modal('show');
                    if (!(this.listaRep[index].rep_us_id>0)){
                        this.viewReport(index,this.listaRep[index].reporte_d_idi)
                    }
                },
                selectIconosFile(type){
                    return iconosfile(type);
                }
            }
        })

        app.cargarLista()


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