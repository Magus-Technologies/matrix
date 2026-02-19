<?php include "fragments/head-app.php" ?>
</head>

<body data-topbar="dark" data-layout="horizontal" data-layout-size="boxed">
<div class="layout-wrapper">

    <!-- Header START -->
    <?php include "fragments/header.php"?>
    <!-- Header END -->

    <!-- Side Nav START -->
    <?php include "fragments/side-nav.php"?>
    <!-- Side Nav END -->
    <div class="main-content">


        <div class="page-content"  id="conten-vue">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="page-title-box">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="page-title">Reporte Empresas</h6>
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

                <div v-if="isLimitado" class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h3>Suscripción gratuita limitada  <strong>{{contador}}/3</strong> por mes</h3>
                                <p>Se renueva cada mes</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <button @click="selectEtiquetaE('all')" :class="'btn btn-sm '+(etiquetaA=='all'?' btn-warning':'btn-info') ">Todos</button>
                                <button @click="selectEtiquetaE(item.etiqueta)" style="margin-left: 4px;" v-for="(item,index) in listaEtiquetasDinamico"
                                        :class="'btn btn-sm '+(etiquetaA==item.etiqueta?' btn-warning':'btn-info') ">{{item.etiqueta}}</button>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-center">
                                        <select @change="cambioAnioSelcD" v-model="anio_select" class="form-control" style="width: 90px; display: inline-block;">
                                            <option v-for="(item,index) in listaAniosR" :value="item">{{item}}</option>
                                        </select>
                                    <button @click="selectTrimestrD('all')" :class="'btn btn-sm '+(semestreSel=='all'?' btn-warning':'btn-info') ">Todos</button>
                                    <button @click="selectTrimestrD('I')" style="margin-left: 4px;"  :class="'btn btn-sm '+(semestreSel=='I'?' btn-warning':'btn-info') ">I</button>
                                    <button @click="selectTrimestrD('II')" style="margin-left: 4px;"  :class="'btn btn-sm '+(semestreSel=='II'?' btn-warning':'btn-info') ">II</button>
                                    <button @click="selectTrimestrD('III')" style="margin-left: 4px;"  :class="'btn btn-sm '+(semestreSel=='III'?' btn-warning':'btn-info') ">III</button>
                                    <button @click="selectTrimestrD('IV')" style="margin-left: 4px;"  :class="'btn btn-sm '+(semestreSel=='IV'?' btn-warning':'btn-info') ">IV</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-3" v-for="(item,index) in listaReportes">
                        <div class="card">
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
                                <p class="m-t-5">{{item.descrip}}</p>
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
                                            <span class="badge bg-success">Leido</span>
                                        </div>
                                        <div v-else>
                                            <span class="badge bg-info">Sin Leer</span>
                                        </div>
                                        <div>
                                            <span class="badge " style="background-color: #b7b92b!important;">{{item.etiqueta}}</span>
                                        </div>
                                        <div>
                                            <a class="m-r-5" href="javascript:void(0);" data-toggle="tooltip"
                                               title="Pamela Wanda">
                                                <div class="avatar avatar-image avatar-sm">
                                                    <img style="max-width: 80%;"  src="<?= URL::to('public/assets/images/favicons/favi1.png') ?>"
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
                        <div class="modal-dialog modal-dialog-centered  modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Reporte</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <iframe style="width: 100%;height: 517px;" :src="urlReporte"></iframe>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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

<div class="rightbar-overlay"></div>

<?php include 'fragments/footer-app.php' ?>

<script>
    $(document).ready(function () {
        const app = new Vue({
            el: "#conten-vue",
            data: {
                etiquetaA:'all',
                isLimitado:false,
                contador:0,
                listaRep: [],
                urlReporte:'',
                listaEtiquetas:[],
                anio_select:'',
                listaTrimes:{},
                listaAniosR:[],
                semestreSel:'all'
            },
            mounted(){
                this.verificador()
                this.listarEtiquetas()
                this.bucarAniosSemestr()
            },
            computed:{
                listaEtiquetasDinamico(){
                    var lista=[];
                    const vue=this;
                    this.listaRep.forEach(function (el) {
                        if (vue.anio_select == el.anio) {
                            if(vue.semestreSel!='all'){
                                if (app._data.semestreSel==el.semestre){
                                    if (lista.indexOf(el.etiqueta) == -1) {
                                        lista.push(el.etiqueta)
                                    }
                                }
                            }else{
                                if (lista.indexOf(el.etiqueta) == -1) {
                                    lista.push(el.etiqueta)
                                }
                            }

                        }
                    })
                    return lista.map((elmm)=>{
                        return {
                            etiqueta:elmm
                        }
                    });
                },
                listaAnios(){
                    var anios=[];
                    this.listaTrimes={}
                    const vue = this
                    anios = this.listaReportes.map(function(elm){
                        if ((vue.listaTrimes[elm.anio+""])){
                            //vue.listaTrimes[elm.anio+""]=[elm.semestre]
                            if (vue.listaTrimes[elm.anio+""].indexOf(elm.semestre)==-1){
                                vue.listaTrimes[elm.anio+""].push(elm.semestre)
                            }
                        }else{
                            vue.listaTrimes[elm.anio+""]=[elm.semestre]
                        }
                        return elm.anio
                    })
                    anios =anios.filter((item,index)=>{return anios.indexOf(item) === index})
                    console.log(anios)
                    if (anios.length>0){
                        this.anio_select =anios[0]
                    }
                    return anios;
                },
                listaReportes(){
                    var lista=[]
                    this.listaRep.forEach(function (el) {
                        if (app._data.anio_select==el.anio){
                            if(app._data.semestreSel!='all'){
                                if (app._data.semestreSel!=el.semestre){
                                    return;
                                }
                            }
                        }else{
                            return;
                        }
                        if (app._data.etiquetaA=='all'){
                            lista.push(el)
                        }else{
                            if (app._data.etiquetaA==el.etiqueta){
                                lista.push(el)
                            }
                        }
                    })
                    return lista;
                }
            },
            methods: {
                cambioAnioSelcD(){
                    this.selectTrimestrD('all')
                    this.selectEtiquetaE('all')
                },
                selectTrimestrD(trm){
                    this.semestreSel=trm
                    this.selectEtiquetaE('all')
                },
                bucarAniosSemestr(){
                    const vue = this
                    _ajax("/ajs/admin/datos/reporteempresa","POST",{tipo:"Local"},
                        function (resp) {
                            console.log(resp);
                            vue.listaAniosR= resp.anios
                            if(resp.anios.length>0){
                                vue.anio_select = resp.anios[0]
                            }
                        }
                    )
                },
                selectEtiquetaE(etq){
                    this.etiquetaA=etq
                },
                listarEtiquetas(){
                    _ajax("/ajs/dash/lista/etiqueta/reporempre/local","POST",
                        {},function (resp) {
                            console.log(resp);
                            app._data.listaEtiquetas= resp
                        }
                    )
                },
                verificador(){
                    _ajax("/dashboard/lista/reporte/empresas/verificador",
                        "POST",{},
                        function (resp) {
                            console.log(resp);
                            app._data.isLimitado = resp.res
                            app._data.contador = resp.actual

                        }
                    )
                },
                viewReport(index,repor){
                    _ajax("/dashboard/lista/reporte/empresas/view",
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
                    _ajax("/dashboard/lista/reporte/empresas",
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
                        if (!(this.contador<3)){
                            continuar=false;
                        }
                    }
                    if (continuar){
                        this.urlReporte = _URL+"/file/reporteempresas/"+this.listaRep[index].archivo
                        $("#modal-reporte-sel").modal('show');
                        if (!(this.listaRep[index].rep_us_id>0)){
                            this.viewReport(index,this.listaRep[index].reporte_empr_id)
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