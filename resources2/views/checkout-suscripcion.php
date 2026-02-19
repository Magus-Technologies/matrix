<?php

$conexion = (new Conexion())->getConexion();

$sql = "SELECT * from suscripciones where suscripcion_id=$suscrip";

$titleHTML = "InValor | ";

$producto = $conexion->query($sql);


$formasPagos = $conexion->query("select * from formas_pagos where estado=1");


/* var_dump($suscrip);
die(); */
?>


<?php include('fragments/head-app.php') ?>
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


        <section class="checkout-page">
            <div class="container">
                <p hidden class="checkout-page__returning">Returning Customer? <a href="../../index.php">Click here to
                        Login</a></p>
                <div class="row">

                    <h3 class="checkout__title">Tu Orden</h3><!-- /.checkout__title -->
                    <div class="row">

                        <div class="col-lg-6" id="app">


                            <div class="modal fade" id="modal-pagar-trans" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Transferencia bancaria directa</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Se le enviara un mensaje de confirmación a su correo, con los números de
                                                cuenta a la cual podrá hacer la transferencia.</p>
                                        </div>
                                        <div class="modal-footer">

                                            <button @click="continuarTransb" id="continuar-transb" type="button" class="btn btn-primary">Continuar</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="modal fade" id="modal-codigo-referido" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">

                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Código referido</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form id="form-codigo-referido" @submit.prevent>
                                            <div class="modal-body mt-3">
                                                <input v-model="referido.usuario" type="text" id="idCodigoReferido" name="idCodigoReferido" class="form-control" placeholder="Código">
                                            </div>
                                            <div class="modal-footer mt-3">

                                                <button @click="continuarCodigo" id="continuar-codigo" type="button" class="btn btn-primary">Aceptar</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                            </div>
                                        </form>
                                    </div>

                                </div>
                            </div>


                            <form>
                                <input type="hidden" id="idSus" name="idSus" value="<?php echo $suscrip ?>">
                            </form>
                            <div class="table-responsive">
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

                                        $precioTotal = 0;
                                        foreach ($producto as $item) { ?>

                                            <tr>
                                                <td></td>
                                                <td><?= $item['nombre'] ?></td>
                                                <td>S/ <?= number_format($item['precio'], 2, '.', '') ?></td>
                                                <td></td>

                                            </tr>
                                        <?php
                                            $precioTotal = $precioTotal + $item['precio'];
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
                                            <td>S/ <?= $suscrip > 2 ? '{{precioSuscripcion}}' : number_format($item['precio'], 2, '.', '') ?> </td>
                                            <td></td>
                                        </tr>

                                    </tbody>


                                </table>
                            </div><!-- /.table-responsive -->
                            <?php if ($suscrip > 2) : ?>
                                <span v-if="precioSuscripcion == 200">Monto minimo S/ 200.00</span>
                            <?php endif; ?>
                            <div class="table-responsive mt-5" v-if="referido.length>0">
                                <table class="table-sm table">
                                    <thead>
                                        <tr>
                                            <th>Referido</th>
                                            <th>Descuento</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for=" (item,index) in referido">
                                            <td>{{item.usuario}}</td>
                                            <td>S/ {{item.monto}}</td>

                                            <td><button @click="deleteRowReferido(index)" type="button" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-times"></i>
                                                </button></td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>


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

                            <?php if ($suscrip > 2) : ?>


                                <div class="card mb-3" style="background-color:#F2F4F8;border: 0;">
                                    <div class="card-body">

                                        <div style="text-align: center;">
                                            <button class="btn btn-primary" @click="addCodigoReferido">Código
                                                Referido</button>
                                        </div>

                                    </div>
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

                            <?php endif; ?>
                        </div>
                        <!-- /.col-lg-6 -->

                        <?php
                        if ($precioTotal > 0) {
                        ?>
                            <div class="col-lg-6" id="app">
                                <div class="checkout__payment">
                                    <?php
                                    $checed = true;
                                    $constador = true;
                                    foreach ($formasPagos as $forp) {

                                        if ($constador) {
                                            if ($suscrip <= 2) {
                                                $constador = false;
                                            }
                                    ?>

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
                                    }
                                    ?>


                                </div>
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
                                        Suscribirse
                                    </a>
                                </div>
                            </div>
                        <?php
                        } else {
                        ?>
                            <div class="col-lg-6">
                                <div class="checkout__payment">
                                    <p>Suscripción Gratuita con opciones limitadas</p>
                                </div>
                                <div class="text-right d-flex justify-content-end">

                                    <a id="btn-processs-gratis" class="thm-btn checkout-page__btn" href="javascript:void(0)">
                                        Suscribirse
                                    </a>
                                </div>
                            </div>
                        <?php
                        }
                        ?>

                    </div><!-- /.row -->
                </div><!-- /.container -->
        </section><!-- /.checkout-page -->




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
                primerTotal: 0,
                referido: [],
                precioMinimo: 200

            },
            methods: {
                procesarCompra() {
                    console.log('procesando compra');
                },
                continuarTransb() {
                    console.log('continuar');
                },
                continuarCodigo() {
                    var self = this;
                    let formCodigoReferido = $('#form-codigo-referido').serializeArray()
                    if (self.referido.length === 0) {
                        if ($('#idCodigoReferido').val() !== '') {
                            _ajax("ajs/validar/codigo/referido",
                                "POST",
                                formCodigoReferido,
                                function(resp) {
                                    console.log(resp);
                                    if (resp.res) {
                                        alertExito("Bien",
                                                "Codigo Correcto")
                                            .then(function() {
                                                $('#modal-codigo-referido').modal('hide')
                                            })

                                        let data = {
                                            usuario: resp.msj,
                                            monto: 50
                                        }
                                        self.referido.push(data)
                                    } else {
                                        alertAdvertencia("Ingrese un código de referido válido")
                                    }
                                })
                        } else {
                            alertAdvertencia('Ingrese al menos 1 caracter')
                        }
                    } else {
                        self.referido = []
                        self.referido.splice(0, 1);
                        if ($('#idCodigoReferido').val() !== '') {
                            _ajax("ajs/validar/codigo/referido",
                                "POST",
                                formCodigoReferido,
                                function(resp) {
                                    console.log(resp);
                                    if (resp.res) {

                                        alertExito("Bien",
                                                "Codigo Correcto")
                                            .then(function() {
                                                $('#modal-codigo-referido').modal('hide')
                                            })

                                        let data = {
                                            usuario: resp.msj,
                                            monto: 50
                                        }
                                        self.referido.push(data)
                                    } else {
                                        alertAdvertencia("Ingrese un código de referido válido")
                                    }
                                })
                        } else {
                            alertAdvertencia('Ingrese al menos 1 caracter')
                        }
                    }


                    /*   console.log('nice'); */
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
                addCodigoReferido() {
                    $('#modal-codigo-referido').modal('show')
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
                                    let hasDuplicate = self.cupon.some((val, i) => self.cupon.indexOf(
                                        val) !== i);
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
                },
                deleteRowReferido(index) {
                    var self = this
                    self.referido.splice(index, 1);
                }
            },
            computed: {
                precioSuscripcion() {
                    var self = this
                    var nuevoPrecio = this.primerTotal
                    console.log(nuevoPrecio);
                    self.referido.forEach(element => {
                        nuevoPrecio = (nuevoPrecio - parseFloat(element.monto + '')).toFixed(2);
                    })
                    self.cupones.forEach(element => {
                        if (element.tipo === 'p') {
                            nuevoPrecio = (nuevoPrecio - ((nuevoPrecio * parseFloat(element.montoNumerico +
                                '')) / 100)).toFixed(2);
                        } else {
                            nuevoPrecio = (nuevoPrecio - parseFloat(element.montoNumerico + '')).toFixed(2);
                        }
                    });

                    if (parseFloat(nuevoPrecio + "") < 200) {
                        nuevoPrecio = this.precioMinimo
                        /* alertAdvertencia('El total no puede ser menor a S/ 200.00') */
                    }
                    /* else {
                                           nuevoPrecio = this.primerTotal
                                       } */

                    /*   console.log(nuevoPrecio.toFixed(2)); */
                    return nuevoPrecio;
                }
            },
            mounted() {
                var self = this;
                var idSus = $("#idSus").val();
                var total = 0
                var totalSuscripcion = 0
                let data = {
                    name: 'idSus',
                    value: idSus
                }
                _ajax("/ajs/sus/informacion", "POST", data,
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


            $(this).parents('.checkout__payment').find('.checkout__payment__item').removeClass(
                "checkout__payment__item--active");
            $(this).parents(".checkout__payment").find(".checkout__payment__content").slideUp();

            $(this).parent().addClass("checkout__payment__item--active");
            $(this).parent().find(".checkout__payment__content").slideDown();

        })
        $('#comprobanteVerify').hide()
        $(document).ready(function() {
            /*   console.log(app._data); */
            $('.comprobanteVerify').hide()
            $('.form-facturaDir').hide()

            $("#btn-processs-gratis").click(function() {
                $("#loader-menor").show()
                _ajax("ajs/suscripcion/grat/user",
                    "POST", {
                        selSus
                    },
                    function(resp) {
                        console.log(resp);
                        if (resp.res) {
                            alertExito("Suscrito")
                                .then(function() {
                                    location.href = _URL + "club"
                                })
                        } else {
                            alertAdvertencia("No se pudo Completar")
                        }
                    }
                )
            })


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
                        alertAdvertencia("El DNI  es de 8 dígitos")
                    }
                } else if (tido === '2') {
                    if (num.length == 11) {
                        if ($("#nombre-cli").val().length > 0) {
                            continuar = true;
                        } else {
                            alertAdvertencia(
                                "Se necesita el nombre de la empresa o use el botón para buscar la información necesaria"
                            )
                        }

                    } else {
                        alertAdvertencia("El RUC es de 11 dígitos")
                    }
                } else {
                    alertAdvertencia("Seleccione un tipo de comprobante")
                }
                return continuar;
            }


            $("#btn-processs").click(function() {
                formPago = $(".checkout__payment__item--active").attr('data-check')
                console.log(formPago);
                if (validarcion()) {
                    if (formPago == 2) {
                        $("#modal-pagar-trans").modal("show");
                    } else if (formPago == 1) {
                        const tido = $("#tidoDoc").val()
                        Culqi.suscrip = selSus
                        if (selSus == '3' || selSus == '4') {
                            _ajax("ajs/consulta/info/suscrip",
                                "POST", {
                                    dato: selSus,
                                    cupones: JSON.stringify(app._data.cupon),
                                    referido: JSON.stringify(app._data.referido)
                                },
                                function(resp) {
                                    console.log(resp);
                                    Culqi.precio = resp.precio_culqui
                                    Culqi.cupones = app._data.cupon

                                    Culqi.settings({
                                        title: 'In Valor',
                                        currency: 'PEN',
                                        description: resp.nombre,
                                        amount: (resp.precio_culqui + "").replace('.', '')
                                    });
                                    Culqi.open();
                                }
                            )
                        } else if (selSus == '2') {
                            _ajax("ajs/consulta/info/suscrip",
                                "POST", {
                                    dato: selSus,
                                    cupones: '[]',
                                    referido: '[]'
                                },
                                function(resp) {
                                    console.log(resp.precio);
                                    console.log(resp);
                                    Culqi.precio = resp.precio
                                    Culqi.settings({
                                        title: 'In Valor',
                                        currency: 'PEN',
                                        description: resp.nombre,
                                        amount: ""
                                    });
                                    Culqi.open();
                                }
                            )
                        }
                    }
                }

            })

            $("#continuar-transb").click(function() {
                $("#loader-menor").show()
                $("#modal-pagar-trans").modal("hide");

                var data = {
                    formPago,
                    suscripcion: selSus,
                    cupon: JSON.stringify(app._data.cupon),
                    referido: JSON.stringify(app._data.referido)

                }
                /* console.log(data); */
                data.tidoc = $("#tidoDoc").val()
                data.numero_cli = $("#numero-doc").val()
                data.nombre_cli = $("#nombre-cli").val()
                data.direccion_cli = $("#direccion-cli").val()
                data.cupon = app._data.cupon
                console.log(data);
                /* return */
                _ajax("ajs/confirmar/suscrip/transferencia",
                    "POST",
                    data,
                    function(resp) {
                        if (resp.res) {
                            console.log(resp.msj);
                            alertExito("Venta Procesada",
                                    "Revisa Tu bandeja de Correo por el mensaje de invalor")
                                .then(function() {
                                    location.href = _URL + "club"
                                })
                        } else {
                            alertAdvertencia("No se pudo procesar la solicitud",
                                "Comunicate con InValor")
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






        const selSus = '<?= $suscrip ?>'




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
            if (Culqi.token) { // ¡Objeto Token creado exitosamente!
                var token = Culqi.token.id;
                var email = Culqi.token.email;
                var referido = "";
                if (app._data.referido.length > 0) {
                    referido = app._data.referido[0].usuario
                }
                var data = {
                    token: token,
                    email,
                    suscrip: Culqi.suscrip,
                    precio: Culqi.precio,
                    referido: referido
                };
                data.tidoc = $("#tidoDoc").val()
                data.numero_cli = $("#numero-doc").val()
                data.nombre_cli = $("#nombre-cli").val()
                data.direccion_cli = $("#direccion-cli").val()
                console.log(data);
                /*  return; */

                $("#loader-menor").show()
                if (data.suscrip == '2') {
                    _ajax("ajs/suscripcion/usuario",
                        "POST", data,
                        function(resp) {
                            console.log(resp);
                            if (resp.res) {
                                alertExito("Felicidades estas suscrito", 'Se espera la confirmación del pago')
                                    .then(function() {
                                        location.href = _URL + "club"
                                    })
                            } else {
                                alertAdvertencia(resp.msg);
                            }
                        }
                    )
                } else if (data.suscrip == '3' || data.suscrip == '4') {
                    data.cupones = JSON.stringify(Culqi.cupones)
                    _ajax("ajs/suscripcion/usuario/pago",
                        "POST", data,
                        function(resp) {
                            console.log(resp);
                            if (resp.res) {
                                alertExito("Felicidades estas suscrito", 'Se espera la confirmación del pago')
                                    .then(function() {
                                        location.href = _URL + "club"
                                    })
                            } else {
                                alertAdvertencia(resp.msg);
                            }
                        }
                    )
                }


            } else {
                console.log(Culqi.error);
            }
        }
    </script>
</body>

</html>