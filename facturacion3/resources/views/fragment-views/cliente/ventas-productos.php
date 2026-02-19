<div class="page-title-box">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h6 class="page-title">Ventas</h6>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="javascript: void(0);">Facturacion</a></li>
                <li class="breadcrumb-item"><a href="/ventas" class="button-link">Ventas</a></li>
                <li class="breadcrumb-item active" aria-current="page">Productos</li>
            </ol>
        </div>
        <div class="col-md-4">
            <div class="float-end d-none d-md-block">
                <button id="backbuttonvp" href="/ventas" type="button" class="btn btn-warning button-link"><i class="fa fa-arrow-left"></i> Regresar</button>
            </div>
        </div>
    </div>
</div>
<input type="hidden" id="fecha-app" value="<?=date("Y-m-d")?>">
<div class="row" id="container-vue">
    <div class="col-12 row">
        <div class="col-md-8">
            <div class="card ">
                <div class="card-body">

                    <h4 class="card-title">Venta de Productos</h4>

                    <div class="card-title-desc">

                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <form v-on:submit.prevent="addProduct" class="form-horizontal">
                                <div class="form-group row mb-3">
                                    <label class="col-lg-2 control-label">Buscar</label>
                                    <div class="col-lg-10">
                                        <input type="text" placeholder="Consultar Productos" class="form-control ui-autocomplete-input" id="input_buscar_productos" autocomplete="off">
                                    </div>
                                </div>
                                <div class="form-group row mb-3">
                                    <label class="col-lg-2 control-label">Descripcion</label>
                                    <div class="col-lg-10">
                                        <input required v-model="producto.descripcion" type="text" placeholder="Descripcion"  class="form-control" readonly="true">
                                    </div>
                                </div>
                                <div class="form-group " >
                                    <div class="row">
                                        <div class="row  col-lg-4">
                                            <label for="example-text-input" class="col-sm-4 col-form-label">Stock Actual</label>
                                            <div class="col-sm-8">
                                                <input disabled v-model="producto.stock" class="form-control text-center" type="text" placeholder="0">
                                            </div>
                                        </div>
                                        <div class="row  col-lg-4">
                                            <label for="example-text-input" class="col-sm-4 col-form-label">Cantidad</label>
                                            <div class="col-sm-8">
                                                <input required v-model="producto.cantidad" class="form-control text-center" type="text" placeholder="0" id="example-text-input">
                                            </div>
                                        </div>
                                        <div class="row  col-lg-3">
                                            <label for="example-text-input" class="col-sm-4 col-form-label">Precio</label>
                                            <div class="col-sm-8">
                                                <input required v-model="producto.precio" class="form-control text-end" type="text" placeholder="0.00" id="example-text-input">
                                            </div>
                                        </div>
                                        <div class="col">
                                            <button type="submit" class="btn btn-success"  ><i class="fa fa-check"></i> Agregar
                                        </div>
                                    </div>

                                </div>


                            </form>
                        </div>

                        <div class="col-md-12 mt-5">
                            <h4>Detalle Venta</h4>
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>P. Unit.</th>
                                    <th>Parcial</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(item,index) in productos">
                                    <td>{{index+1}}</td>
                                    <td>{{item.descripcion}}</td>
                                    <td>{{item.cantidad}}</td>
                                    <td>{{item.precio}}</td>
                                    <td>{{item.precio*item.cantidad}}</td>
                                    <td><button @click="eliminarItemPro(index)" type="button" class="btn btn-danger btn-xs">
                                            <i class="fa fa-times"></i>
                                        </button></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
            </div>

        </div>
        <div class="col-md-4">
            <div class="card ">
                <div class="card-body">
                    <div class="col-md-12">
                        <div class="widget padding-0 white-bg">
                            <div class="padding-20 text-center">
                                <form v-on:submit.prevent role="form" class="form-horizontal">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">Doc.</label>
                                        <div class="col-md-12">
                                            <select @change="onChangeTiDoc($event)" v-model="venta.tipo_doc" class="form-control" >
                                                <option value="1">BOLETA DE VENTA</option>
                                                <option value="2">FACTURA</option>
                                                <option value="6">NOTA DE VENTA</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-lg-4 control-label">Ser | Num</label>
                                        <div class="col-lg-12 row">
                                            <div class="col-lg-6">
                                                <input v-model="venta.serie" type="text" class="form-control text-center" readonly="">
                                            </div>
                                            <div class="col-lg-6">
                                                <input v-model="venta.numero" type="text" class="form-control text-center" readonly="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group  mb-3">
                                        <label class="col-lg-4 control-label">Fecha</label>
                                        <div class="col-lg-12">
                                            <input v-model="venta.fecha" type="date" placeholder="dd/mm/aaaa" name="input_fecha" id="input_fecha" class="form-control text-center" value="2021-10-16">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-lg-4 control-label">Cliente</label>
                                    </div>

                                    <div class="form-group mb-3">
                                        <div class="col-lg-12">
                                            <div class="input-group">

                                                <input id="input_datos_cliente" v-model="venta.num_doc" type="text" placeholder="Ingrese Documento" class="form-control"  maxlength="11"  >
                                                <div class="input-group-prepend">
                                                    <button @click="buscarDocumentSS" class="btn btn-primary" type="button"><i class="fa fa-search"></i></button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="form-group  mb-3">
                                        <div class="col-lg-12">
                                            <input v-model="venta.nom_cli" type="text" placeholder="Nombre del cliente" class="form-control ui-autocomplete-input" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="form-group  mb-3">
                                        <div class="col-lg-12">
                                            <input v-model="venta.dir_cli" type="text" placeholder="Direccion" class="form-control ui-autocomplete-input" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="form-group  mb-3">
                                        <div class="col-lg-12">
                                            <button @click="guardarVenta" type="button" class="btn btn-lg btn-primary" id="btn_finalizar_pedido" >
                                                <i class="fa fa-save"></i> Guardar
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="bg-primary pv-15 text-center  p-3" style="height: 90px; color: white">
                                <h1 class="mv-0 font-400" id="lbl_suma_pedido">S/ {{totalProdustos}}</h1>
                                <div class="text-uppercase">Suma Pedido</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>



<script>

    $(document).ready(function(){
        const app=new Vue({
            el:"#container-vue",
            data:{
                producto:{
                    productoid:"",
                    descripcion:"",
                    cantidad:"",
                    stock:"",
                    precio:"",
                    codigo:"",
                    costo:"",
                    codsunat:"",
                },
                productos:[],
                venta:{
                    tipo_doc:'1',
                    serie:'',
                    numero:'',
                    fecha:$("#fecha-app").val(),
                    sendwp:false,
                    numwp:"",
                    num_doc:"",
                    nom_cli:"",
                    dir_cli:"",
                    tipoventa:1,
                    total:0

                }
            },
            methods:{
                eliminarItemPro(index){
                    this.productos.splice(index,1)
                },
                buscarDocumentSS(){
                    if(this.venta.num_doc.length==8||this.venta.num_doc.length==11){
                        $("#loader-menor").show()
                        _ajax("/ajs/consulta/doc/cliente","POST",
                            {doc:this.venta.num_doc},
                            function (resp) {
                                $("#loader-menor").hide()
                                console.log(resp);
                                if (resp.res){
                                    app._data.venta.nom_cli=(resp.data.nombre?resp.data.nombre:'')+(resp.data.razon_social?resp.data.razon_social:'')
                                    app._data.venta.dir_cli=resp.data.direccion
                                }else{
                                    alertAdvertencia("Documento no enocntrado")
                                }
                            }
                        )
                    }else{
                        alertAdvertencia("Documento, DNI es 8 digitos y RUC 11 digitos")
                    }
                },
                guardarVenta(){
                    const data={
                        ...this.venta,
                        listaPro:JSON.stringify(this.productos)
                    }
                    $("#loader-menor").show();
                    _ajax("/ajs/ventas/add","POST",
                        data,
                        function (resp) {
                            console.log(resp);
                            if (resp.res){
                                alertExito("Exito","Venta Guardada")
                                .then(function (){
                                    $("#backbuttonvp").click();
                                })
                            }else{
                                alertAdvertencia("No se pudo Guardar la Venta")
                            }
                        }
                    )
                },
                buscarSNdoc(){
                    _ajax("/ajs/consulta/sn","POST",
                        {doc:this.venta.tipo_doc},
                        function(resp){
                            app.venta.serie=resp.serie
                            app.venta.numero=resp.numero
                        }
                    )
                },
                onChangeTiDoc(event) {
                    this.buscarSNdoc();
                },
                limpiasDatos(){
                    this.producto={
                        productoid:"",
                        descripcion:"",
                        cantidad:"",
                        precio:"",
                        codigo:"",
                        costo:"",
                    }
                },
                addProduct(){
                    const prod={...this.producto}
                    this.productos.push(prod)
                    this.limpiasDatos();
                }
            },
            computed:{
                totalProdustos(){
                    var total=0;
                    this.productos.forEach(function(prod){
                        total += prod.precio*prod.cantidad
                    })
                    this.venta.total=total;
                    return total.toFixed(2);
                }
            }
        });
        app.buscarSNdoc();
        $("#input_datos_cliente").autocomplete({
            source: _URL+"/ajs/buscar/cliente/datos",
            minLength: 2,
            select: function (event, ui) {
                event.preventDefault();
                console.log(ui.item);
                app._data.venta.nom_cli=ui.item.datos
                app._data.venta.num_doc=ui.item.documento
                app._data.venta.dir_cli=ui.item.direccion
                /*$('#input_datos_cliente').val(ui.item.datos);
                $('#input_documento_cliente').val(ui.item.documento);
                $('#input_datos_cliente').focus();*/
            }
        });
        $("#input_buscar_productos").autocomplete({
            source: _URL+"/ajs/cargar/productos",
            minLength: 1,
            select: function (event, ui) {
                event.preventDefault();
                console.log(ui.item);
                app.producto.productoid=ui.item.codigo
                app.producto.descripcion=ui.item.codigo + " | " + ui.item.descripcion
                app.producto.cantidad=''
                app.producto.stock=ui.item.cnt
                app.producto.precio=ui.item.precio
                app.producto.codigo=ui.item.codigo
                app.producto.costo=ui.item.costo
                $('#input_buscar_productos').val("");
            }
        });
    })
</script>