<?php

$conexion = (new Conexion())->getConexion();

$sql = "SELECT * from cursos where curso_id='$cursoid' ";

$titleHTML = "InValor | ";

$producto = $conexion->query($sql);


$formasPagos = $conexion->query("select * from formas_pagos where estado=1");

/* var_dump($cursoid);
die(); */

?>


<?php include('fragments/head-app.php') ?>
<style>
    #ultarjetas{
        list-style-type: none;
    }
    #ultarjetas .tarje-ico{
        max-width: 40px;
    }
    .conte-tarje{
        padding:2px;
        border-bottom: 1px solid #7e7e7e;
    }
    .boton-add-tarj{
        background-color: #00408c;
        border-radius: 3px;
        padding: 1px 7px 1px 7px;
        color: white;
        font-size: 12px;
    }
    .boton-add-tarj:hover{
        cursor: pointer;
        background-color: #0156b6;
    }
</style>
</head>

<body>

    <div class="preloader">
        <div class="preloader__image"></div><!-- /.preloader__image -->
    </div>

    <div class="page-wrapper">
        <?php include "fragments/header.php"; ?>

        <div class="stricky-header stricked-menu main-menu">
            <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->

        <!--Page Header Start-->
        <section class="page-header">
            <div class="page-header__bg"></div><!-- /.page-header__bg -->
            <div class="page-header-shape-1"></div><!-- /.page-header-shape-1 -->
            <div class="page-header-shape-2"></div><!-- /.page-header-shape-2 -->
            <div class="page-header-shape-3"></div><!-- /.page-header-shape-3 -->

            <div class="container">
                <div class="page-header__inner">
                    <ul class="thm-breadcrumb list-unstyled">
                        <li><a href="<?= URL::to('/') ?>">inicio</a></li>
                        <li><span>/</span></li>
                        <li>
                        <li><a href="<?= URL::to('/cursos') ?>">cursos</a></li>
                        </li>
                        <li><span>/</span></li>
                        <li>Pagos</li>
                    </ul>
                    <h2>Pasar a Pagar</h2>
                </div>
            </div>
        </section>


        <input type="hidden" id="curso-actual" name="idSus" value="<?php echo $cursoid ?>">
        <section class="checkout-page">
            <div class="container">
                <p hidden class="checkout-page__returning">Returning Customer? <a href="login.html">Click here to Login</a></p>
                <div class="row">
                </div><!-- /.row -->
                <h3 class="checkout__title">Tu Orden</h3><!-- /.checkout__title -->
                <div class="row">
                    <div class="col-lg-6" id="app">
                        <div class=" table-responsive">
                            <table class="table checkout__table">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Producto</th>
                                        <th>Precio</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    foreach ($producto as $item) { ?>

                                        <tr>
                                            <td></td>
                                            <td><?= $item['nombre'] ?></td>
                                            <td>S/ <?= number_format($item['precio'], 2, '.', '') ?></td>
                                            <td></td>

                                        </tr>
                                    <?php
                                    }

                                    ?>
                                    <tr>
                                        <td></td>
                                        <td><strong>Subtotal</strong></td>
                                        <td>S/ <?= number_format($item['precio'], 2, '.', '') ?></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td><strong>Total</strong></td>
                                        <td>S/ {{precioSuscripcion}}</td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div><!-- /.table-responsive -->

                        <div class="table-responsive mt-5" v-if="cupones.length>0">
                            <table class="table-sm table">
                                <thead>
                                    <tr>

                                        <th>Cupon</th>
                                        <th>Descuento</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for=" (item,index) in cupones">

                                        <td>{{item.cupon}}</td>
                                        <td>{{item.monto}}</td>

                                        <td><button @click="deleteRow(index)" type="button" class="btn btn-danger btn-sm">
                                                <i class="fa fa-times"></i>
                                            </button></td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        
                        <div class="checkout__payment">
                            <form id="form-cupon-aplicacion" @submit.prevent>
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Cupon</span>
                                        </div>
                                        <input required type="text" v-model="datoCupon.cupon" class="form-control" id="cuponNombre">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-primary" @click="addRow">Aplicar</button>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>


                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="checkout__payment">
                            <?php
                            $checed = true;
                            foreach ($formasPagos as $forp) {  ?>

                                <div data-check="<?= $forp['forma_pago_id'] ?>" class="checkout__payment__item <?php
                                                                                                                if ($checed) {
                                                                                                                    echo " checkout__payment__item--active";
                                                                                                                    $checed = false;
                                                                                                                }
                                                                                                                ?>">
                                    <h3 class="checkout__payment__title"><?= $forp['nombre'] ?></h3>
                                    <div class="checkout__payment__content">
                                        <?= $forp['descripcion'] ?>
                                    </div><!-- /.checkout__payment__content -->
                                </div><!-- /.checkout__payment__item -->
                            <?php
                            }
                            ?>


                        </div><!-- /.checkout__payment -->
                        <div class="checkout__payment row">
                            <div class="form-group col-md-12">
                                <label>Tipo Comprobante</label>
                                <select id="tidoDoc" class="form-control">
                                    <option value="0">Seleccione</option>
                                    <option value="1">Boleta</option>
                                    <option value="2">Factura</option>
                                </select>
                            </div>
                            <div class="comprobanteVerify">
                                <div class="form-group col-md-12">
                                    <div class="form-group">
                                        <label id="numDoc"></label>
                                        <div class="input-group">
                                            <input id="numero-doc" type="text" class="form-control">
                                            <div class="input-group-prepend">
                                                <button onclick="consultarInfo()" type="button" class=" form-factura btn btn-primary"><i class="fa fa-search"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-md-12">
                                    <div class="form-group">
                                        <label id="cliente"><span class="form-factura"></span></label>
                                        <input id="nombre-cli" type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group col-md-12 form-facturaDir">
                                    <div class="form-group">
                                        <label>Direccion</label>
                                        <input id="direccion-cli" type="text" class="form-control">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="text-right d-flex justify-content-end">

                            <a id="btn-processs" class="thm-btn checkout-page__btn" href="javascript:void(0)">
                                Pagar su pedido
                            </a>
                        </div><!-- /.text-right -->

                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.checkout-page -->


        <div class="modal fade" id="modal-pagar-trans" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Transferencia bancaria directa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Se le enviara un mensaje de confirmación a su correo, con los números de cuenta a la cual podrá hacer la transferencia.</p>
                    </div>
                    <div class="modal-footer">

                        <button id="continuar-transb" type="button" class="btn btn-primary">Continuar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="mdl-app">
        <div class="modal fade" id="modal-pago-tarj" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="background-color: #f2f4f8">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Pago</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div v-if="panel=='b'">
                            <form @submit.prevent="procesarPagotrj">
                                <div class="row">
                                    <div class="col-lg-12  mb-3">
                                        <div class="conte-tarje">
                                            <label style="width: 100%;">
                                                <img style="width: 53px;" class="tarje-ico" :src="formarrIconTarjeta(tarjtSel.brand)">
                                                <span> {{tarjtSel.number}}</span>
                                                <br>
                                                <span >{{tarjtSel.brand}} - {{tarjtSel.type}}</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Monto De Cargo</label>
                                            <input :value="'S/ '+pagoData.monto" type="text" disabled class="form-control  form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Cuotas</label>
                                            <select :disabled="tarjtSel.type!='credito'" v-model="pagoData.coutaSel" class="form-control form-control-sm">
                                                <option v-for="(item,index) in listaCcuotas" :value="item.value">{{item.name}}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <label style="font-weight: bold">Verifique su informacion</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Nombres</label>
                                            <input required v-model="dataInfoUs.nombres" type="text" class="form-control  form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Apellidos</label>
                                            <input required v-model="dataInfoUs.apellidos" type="text" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label>Direccion</label>
                                            <input required v-model="dataInfoUs.dreccion" type="text" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label>Ciudad</label>
                                            <input required v-model="dataInfoUs.ciudad" type="text" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Celular</label>
                                            <input required v-model="dataInfoUs.celular" type="text" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                </div>
                                <input type="submit" style="display:none" id="btn-send-123gf2">
                            </form>

                        </div>
                        <div v-if="panel=='a'"   style="padding: 0px;">

                            <h3 class="checkout__payment__title">Usar mis tarjetas Guardadas</h3>
                            <div class="checkout__payment__content" style="">
                                <form @submit.prevent="continuarPago">
                                    <ul id="ultarjetas">
                                        <li style="padding-bottom: 10px;">
                                            <span @click="agregarTarg" class="boton-add-tarj"><i class="fa fa-plus"></i> Agregar Tarjeta</span>
                                            <br>
                                        </li>
                                        <li v-for="(tarjea, index) in tarjetas">
                                            <div class="conte-tarje">
                                                <label style="width: 100%;">
                                                    <img class="tarje-ico" :src="formarrIconTarjeta(tarjea.brand)">
                                                    <span> {{tarjea.number}}</span>
                                                    <div style="width: 20px;float: right;">
                                                        <input v-model="selctTarjeta" name="tarjea" :value="index" required type="radio">
                                                    </div><br>
                                                    <span >{{tarjea.brand}} - {{tarjea.type}}</span>
                                                </label>
                                            </div>
                                        </li>
                                        <li v-if="tarjetas.length == 0">
                                            <div style="width: 100%; " class="text-center">
                                                <span style="color: #00408c;font-size: 25px;"> No tiene tarjetas guardadas</span>
                                            </div>
                                        </li>
                                        <li ><span style="font-size: 12px;color: #00408c;">Puede administrar sus tarjetas en su perfil</span></li>
                                    </ul>
                                    <div style="width: 100%;" class="text-center pt-2">
                                        <button type="submit" class="btn btn-sm btn-primary">Continuar</button>
                                    </div>

                                    <br>
                                    <br style="border-bottom: 1px solid black;">
                                    <div class="col-md-12 text-center">
                                        <button type="button" @click="pagoSinGuardarTarjeta" class="btn btn-success">Pagar sin Guardar Tarjeta</button>
                                    </div>
                                </form>


                            </div><!-- /.checkout__payment__item -->


                        </div>

                        <div v-if="panel=='c'" >
                            <form @submit.prevent="pagarSinGuardar">
                                <div class="row">
                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <label style="font-weight: bold">Verifique su informacion</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Nombres</label>
                                            <input required v-model="dataInfoUs.nombres" type="text" class="form-control  form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Apellidos</label>
                                            <input required v-model="dataInfoUs.apellidos" type="text" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label>Direccion</label>
                                            <input required v-model="dataInfoUs.dreccion" type="text" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label>Ciudad</label>
                                            <input required v-model="dataInfoUs.ciudad" type="text" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Celular</label>
                                            <input required v-model="dataInfoUs.celular" type="text" class="form-control form-control-sm">
                                        </div>
                                    </div>

                                    <div class="col-md-12 text-center mt-3">
                                        <button type="submit" class="btn btn-success">Continuar y Pagar</button>
                                    </div>
                                </div>
                            </form>

                        </div>


                    </div>
                    <div class="modal-footer">
                        <button v-if="panel=='b'" @click="panel='a'" type="button" class="btn btn-warning" ><i class="fa fa-arrow-left"></i> Regresar</button>
                        <button v-if="panel=='b'" onclick="$('#btn-send-123gf2').click()" type="button" class="btn btn-success" >Continuar y Pagar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>



                    </div>
                </div>
            </div>
        </div>
        </div>
        <!--Site Footer One Start-->
        <?php include 'fragments/footer.php'; ?>
        <!--Site Footer One End-->
    </div>

    <?php include "fragments/mobil-nav.php" ?>

    <!-- /.mobile-nav__wrapper -->

    <?php include "fragments/search-popup.php" ?>
    <!-- /.search-popup -->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="fa fa-angle-up"></i></a>


    <?php include "fragments/footer-app.php" ?>
    <script src="https://checkout.culqi.com/js/v3"></script>
    <script>
        /*    function consultaCupont() {

        }

        function procesarCompra() {


            return false;
        }


 */

        function abrirModarPt(){
            $("#modal-pago-tarj").modal("show");
            $("#loader-menor").show()
            ndl_app.listarTarjetas();
            ndl_app._data.panel='a'
        }

        var ndl_app=new Vue({
            el:"#mdl-app",
            data: {
                selctTarjeta:'',
                tarjetas:[],
                panel:"a",
                tarjtSel:{},
                listaCcuotas:[
                    {name:"Sin Cuotas",value:1},
                    {name:"2 Cuotas",value:2},
                    {name:"3 Cuotas",value:3},
                    {name:"4 Cuotas",value:4},
                    {name:"5 Cuotas",value:5},
                    {name:"6 Cuotas",value:6},
                    {name:"7 Cuotas",value:7},
                    {name:"8 Cuotas",value:8},
                    {name:"9 Cuotas",value:9},
                    {name:"10 Cuotas",value:10},
                    {name:"12 Cuotas",value:12},
                    {name:"24 Cuotas",value:24},
                    {name:"48 Cuotas",value:48},
                ],
                pagoData:{
                    monto:200,
                    coutaSel:1,
                },
                dataInfoUs:{
                    apellidos: "",
                    celular: "",
                    ciudad: "",
                    dreccion: "",
                    email: "",
                    nombres: ""
                }

            },
            methods: {
                pagoSinGuardarTarjeta(){
                    this.panel='c'
                    this.cargaDataInfo()
                },
                pagarSinGuardar(){
                    Culqi.settings({
                        title: 'In Valor',
                        currency: 'PEN',
                        description: "Pago por curso",
                        amount: parseFloat(this.pagoData.monto).toFixed(2).replace('.', '')
                    });

                    Culqi.tipo='pey'
                    Culqi.open();
                },
                procesarPagotrj(){
                    var dataS = {
                        ...this.pagoData,
                        ...this.dataInfoUs,
                        prod: $('#curso-actual').val(),
                        tarjetasDta:JSON.stringify(this.tarjtSel)
                    }
                    dataS.tidoc = $("#tidoDoc").val()
                    dataS.numero_cli = $("#numero-doc").val()
                    dataS.nombre_cli = $("#nombre-cli").val()
                    dataS.direccion_cli = $("#direccion-cli").val()

                    $("#loader-menor").show()
                    _ajax("/ajs/reg/crpt/culq/us","POST",dataS,function (resp) {
                        console.log(resp)
                        if (resp.res){
                            alertExito("Se procesó la compra con éxito")
                            .then(function () {
                                $("#modal-pago-tarj").modal("hide");
                                alertExito("comprado", "Se le enviara un mensaje de confirmacion")
                                    .then(function() {
                                        location.href = _URL + '/cursos'
                                    })
                            })
                        }else{
                            alertAdvertencia(resp.msg)
                        }
                    })
                },
                cargaDataInfo(){
                    const vue = this;
                    _ajax("/ajs/info/user/culq/us","POST",{},
                        function(data){
                            console.log(data);
                            vue.dataInfoUs=data;
                        }
                    )
                },
                continuarPago(){
                    this.panel="b"
                    this.tarjtSel=this.tarjetas[this.selctTarjeta];
                    this.cargaDataInfo()
                    this.pagoData.coutaSel=1
                },
                formarrIconTarjeta(tipo){
                    tipo= (tipo||"").toUpperCase();
                    const iconT = tipo=='VISA'?'visa':(tipo=='MASTERCARD'?'master':'otros');
                    return _URL+`public/tarjetas/${iconT}.png`
                },
                listarTarjetas() {
                    const vue = this;
                    _ajax("/ajs/lista/card/culq/us","POST",{},
                        function (resp) {
                            console.log(resp);
                            vue.tarjetas=resp;
                            vue.tarjtSel=resp[0];

                        }
                    )
                },
                agregarTarg(){

                    Culqi.settings({
                        title: 'In Valor',
                        currency: 'PEN',
                        description: "Agregar Tarjeta",
                        amount: ""
                    });

                    Culqi.options({
                        lang: 'auto',
                        installments: false,

                    });
                    Culqi.tipo='add'
                    Culqi.open();
                    console.log("<<<<<<<<<<<<<<<<<<<<<<<")
                }
            },
        });


        var app = new Vue({
            el: '#app',
            data: {
                cupones: [],
                cupon: [],
                datoCupon: {
                    cupon: '',
                    monto: '',
                    tipo: '',
                    montoNumerico: 0
                },
                venta: {
                    total: 0
                },
                primerTotal: 0

            },
            methods: {
                procesarCompra() {
                    console.log('procesando compra');
                },
                continuarTransb() {
                    console.log('continuar');
                },
                avoidSubmit: function(e) {
                    e.preventDefault();
                },
                limpiarDatos() {
                    this.datoCupon = {
                        cupon: '',
                        monto: '',
                        tipo: '',
                        montoNumerico: 0
                    }
                },
                addRow: function() {
                    var self = this;
                    if (self.datoCupon.cupon.length > 0) {
                        _ajax("/ajs/cupon/informacion", "POST", {
                                cupon: self.datoCupon.cupon
                            },
                            function(resp) {
                                if (resp.res) {
                                    self.cupon.push(resp.datos.cupon)
                                    let hasDuplicate = self.cupon.some((val, i) => self.cupon.indexOf(val) !== i);
                                    if (hasDuplicate === false) {
                                        self.datoCupon = resp.datos
                                        if (resp.datos.tipo == 'p') {
                                            self.datoCupon = {
                                                monto: resp.datos.monto + '%',
                                                montoNumerico: resp.datos.monto,
                                                cupon: resp.datos.cupon,
                                                tipo: resp.datos.tipo
                                            }
                                        } else {
                                            self.datoCupon = {
                                                monto: 'S/ ' + resp.datos.monto,
                                                montoNumerico: resp.datos.monto,
                                                cupon: resp.datos.cupon,
                                                tipo: resp.datos.tipo
                                            }
                                        }
                                        self.cupones.push(self.datoCupon)
                                    } else {
                                        self.cupon = [...new Set(self.cupon)];
                                        alertAdvertencia('Cupon aplicado a la cuenta actual')
                                    }
                                    self.limpiarDatos()
                                } else {
                                    alertAdvertencia('Cupon no Valido')
                                }
                            }
                        )
                    } else {
                        alertAdvertencia('Cupon no Valido')
                    }
                },
                deleteRow(index) {
                    var self = this
                    self.cupon.splice(index, 1);
                    self.cupones.splice(index, 1);
                }
            },
            computed: {
                precioSuscripcion() {
                    var self = this
                    var nuevoPrecio = self.primerTotal
                    self.cupones.forEach(element => {
                        if (element.tipo === 'p') {
                            nuevoPrecio = nuevoPrecio - ((nuevoPrecio * parseFloat(element.montoNumerico + '')) / 100);
                        } else {
                            nuevoPrecio = nuevoPrecio - parseFloat(element.montoNumerico + '');
                        }
                    });
                    return nuevoPrecio;
                }
            },
            created() {
                var self = this;
                var idSus = $("#curso-actual").val();
                var total = 0
                var totalSuscripcion = 0
                let data = {
                    name: 'idSus',
                    value: idSus
                }
                console.log(data);
                _ajax("/ajs/curso/informacion", "POST", data,
                    function(resp) {
                        if (resp.res) {
                            let precio = parseInt(resp.datos.precio)
                            self.venta.total = precio.toFixed(2)
                            self.primerTotal = precio.toFixed(2)

                        }

                    }
                )
                return self.venta.total
            },
            /*   computed: {
                  totalProdustos() {

                      var self = this;

                      self.venta.total = parseFloat(self.venta.total + "")
                      self.cupones.map(function(prod) {
                          self.venta.total += parseFloat(prod.monto + "")
                          console.log(self.venta.total);
                      })


                      return self.venta.total;
                  }
              } */
        })


        $(".checkout__payment__item").find('.checkout__payment__content').hide();
        $(".checkout__payment__item--active").find('.checkout__payment__content').show();

        $(".checkout__payment__title").on("click", function(e) {
            e.preventDefault();


            $(this).parents('.checkout__payment').find('.checkout__payment__item').removeClass("checkout__payment__item--active");
            $(this).parents(".checkout__payment").find(".checkout__payment__content").slideUp();

            $(this).parent().addClass("checkout__payment__item--active");
            $(this).parent().find(".checkout__payment__content").slideDown();

        })

        $('#comprobanteVerify').hide()
        $(document).ready(function() {
            console.log('ola');
            $('.comprobanteVerify').hide()
            $('.form-facturaDir').hide()
            $('#tidoDoc').change(function() {
                let tipoDoc = $('#tidoDoc').val()
                if (tipoDoc === '1') {
                    /*   console.log('boleta'); */
                    $('.comprobanteVerify').show()
                    $('.form-facturaDir').hide()
                    $('#numDoc').text('DNI')
                    $('#cliente').text('Cliente')
                } else if (tipoDoc === '2') {
                    /* console.log('factur'); */
                    $('.comprobanteVerify').show()
                    $('.form-facturaDir').show()
                    $('#numDoc').text('RUC')
                    $('#cliente').text('Razon Social')
                } else {
                    $('.comprobanteVerify').hide()

                }
            })


            console.log(app._data);
            /*   return false; */
            var cursoSel = $("#curso-actual").val();
            var formPago = 0;

            function validarcion() {
                var tido = $("#tidoDoc").val();
                var continuar = false;
                const num = $("#numero-doc").val()
                if (tido === '1') {
                    if (num.length == 8) {
                        if ($("#nombre-cli").val().length > 0) {
                            continuar = true;
                        } else {
                            alertAdvertencia("Se necesita el nombre del cliente")
                        }
                    } else {
                        alertAdvertencia("el DNI  es de 8 dígitos")
                    }
                } else if (tido === '2') {
                    if (num.length == 11) {
                        if ($("#nombre-cli").val().length > 0) {
                            continuar = true;
                        } else {
                            alertAdvertencia("Se necesita el nombre de la empresa o use el botón para buscar la información necesaria")
                        }

                    } else {
                        alertAdvertencia("el RUC es de 11 dígitos")
                    }
                } else {
                    alertAdvertencia("Seleccione un tipo de comprobante")
                }
                return continuar;
            }



            $("#btn-processs").click(function() {
                formPago = $(".checkout__payment__item--active").attr('data-check')
                /*  console.log(formPago);
                 return false; */
                console.log(formPago);
                if (validarcion()) {
                    if (formPago == 2) {
                        $("#modal-pagar-trans").modal("show");
                    } else if (formPago == 1) {
                        const tido = $("#tidoDoc").val()
                        Culqi.suscrip = cursoSel

                        _ajax("ajs/cursos/inf",
                            "POST", {
                                dato: cursoSel,
                                cupones: JSON.stringify(app._data.cupon)
                            },
                            function(resp) {

                               console.log(app._computedWatchers.precioSuscripcion.value);
                                Culqi.precio = parseFloat(app._computedWatchers.precioSuscripcion.value).toFixed(2)
                                Culqi.cupones = app._data.cupon
                                console.log(Culqi.precio);

                                ndl_app._data.pagoData.monto=Culqi.precio
                                abrirModarPt()
                                /* Culqi.settings({
                                    title: 'In Valor',
                                    currency: 'PEN',
                                    description: resp.nombre,
                                    amount: (Culqi.precio + "").replace('.', '')
                                });
                                Culqi.open();*/
                            }
                        )
                    }
                }

            })

            $("#continuar-transb").click(function() {
                $("#loader-menor").show()
                $("#modal-pagar-trans").modal("hide");

                var data = {
                    formPago,
                    curso: $("#curso-actual").val(),
                    cupon: JSON.stringify(app._data.cupon)
                }
                /* console.log(data); */
                data.tidoc = $("#tidoDoc").val()
                data.numero_cli = $("#numero-doc").val()
                data.nombre_cli = $("#nombre-cli").val()
                data.direccion_cli = $("#direccion-cli").val()
                data.cupon = app._data.cupon
                console.log(data.cupon);
                _ajax("ajs/confirmar/curso/transferencia",
                    "POST",
                    data,
                    function(resp) {
                        if (resp.res) {
                            console.log(resp.msj);
                            alertExito("Venta Procesada", "Revisa Tu bandeja de Correo por el mensaje de invalor")
                                .then(function() {
                                    location.href = _URL + "club"
                                })
                        } else {
                            alertAdvertencia("No se pudo procesar la solicitud", "Comunicate con InValor")
                        }
                    })
            })

            Culqi.publicKey = '<?= PUBLIC_KEY ?>';
            // Configura tu Culqi Checkout
            Culqi.options({
                lang: 'auto',
                // modal: false,
                installments: true,
                // customButton: 'Pagar',
                style: {
                    logo: _URL + 'public/assets/images/favicons/favi2.png',
                    maincolor: '#ff0426',
                    buttontext: '#ffffff',
                    maintext: '#4A4A4A',
                    desctext: '#4A4A4A'
                }
            });

        })

        function consultarInfo() {
            let tipoDoc = $('#tidoDoc').val()
            if (tipoDoc === '1') {
                this.consultaDNI()
            } else if (tipoDoc === '2') {
                this.consultaRuc()
                console.log('FACTURA 589');
            } else {}
        }

        function consultaDNI() {
            if ($("#numero-doc").val().length == 8) {
                $("#loader-menor").show()
                _ajax("ajs/consultas/dni",
                    "POST", {
                        doc: $("#numero-doc").val()
                    },
                    function(resp) {
                        console.log('asd');
                        if (resp.res) {
                            $("#nombre-cli").val(resp.data.nombre)
                            $("#direccion-cli").val(resp.data.direccion)
                        } else {
                            $("#nombre-cli").val('')

                            alertAdvertencia("Numero Documento no encontrado")
                        }
                    }
                )
            } else {
                alertAdvertencia("El DNI Debe tener 8 dígitos")
            }

        }

        function consultaRuc() {
            if ($("#numero-doc").val().length == 11) {
                $("#loader-menor").show()
                _ajax("ajs/consultas/ruc",
                    "POST", {
                        doc: $("#numero-doc").val()
                    },
                    function(resp) {
                        console.log(resp);
                        if (resp.res) {
                            $('.form-facturaDir').show()
                            $("#nombre-cli").val(resp.data.razon_social)
                            $("#direccion-cli").val(resp.data.direccion)
                        } else {
                            $("#nombre-cli").val('')

                            alertAdvertencia("Numero Documento no encontrado")
                        }
                    }
                )
            } else {
                alertAdvertencia("El Ruc Debe tener 11 dígitos")
            }

        }

        function culqi() {
            console.log(Culqi.tipo)

            if (Culqi.tipo=='add'){
                $("#loader-menor").show()
                var token = Culqi.token.id;
                var email = Culqi.token.email;
                _ajax("/ajs/add/card/culq/us","POST",{
                    token,email, prod: $('#curso-actual').val()},function (resp) {
                    if (resp.res){
                        //alertExito("Agregado")
                        $("#loader-menor").show()
                        ndl_app.listarTarjetas();

                    }else{
                        alertAdvertencia(resp.msg)
                    }
                })
            }else if(Culqi.tipo=='pey'){
                if (Culqi.token) { // ¡Objeto Token creado exitosamente!
                    var token = Culqi.token.id;
                    var email = Culqi.token.email;
                    var formPago = Culqi.formPago;
                    var data = {
                        formPago,
                        token: token,
                        email: email,
                        isCupon: Culqi.isCupon,
                        cupon: Culqi.cupon,
                        prod: Culqi.producto,
                        precio: Culqi.precio,
                        prod: $('#curso-actual').val(),
                        tadaUseVal:JSON.stringify(ndl_app._data.dataInfoUs)
                    };
                    data.tidoc = $("#tidoDoc").val()
                    data.numero_cli = $("#numero-doc").val()
                    data.nombre_cli = $("#nombre-cli").val()
                    data.direccion_cli = $("#direccion-cli").val()
                    console.log(data);
                    $("#loader-menor").show()
                    _ajax("/ajs/curso/tarjeta/compra", "POST",
                        data,
                        function(resp) {
                            if (resp.res) {
                                alertExito("comprado", "Se le enviara un mensaje de confirmacion")
                                    .then(function() {
                                        location.href = _URL + '/cursos'
                                    })
                            } else {
                                alertAdvertencia(resp.msg)
                            }
                        }
                    )

                } else {
                    console.log(Culqi.error);
                }
            }


        }
    </script>
</body>

</html>