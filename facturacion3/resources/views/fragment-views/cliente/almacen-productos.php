<?php

require_once "app/models/Producto.php";

$c_producto = new Producto();
$c_producto->setIdEmpresa($_SESSION['id_empresa']);

?>
<div class="page-title-box">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h6 class="page-title">Productos</h6>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="javascript: void(0);">Almacen</a></li>
            </ol>
        </div>
        <div class="col-md-4">
            <div class="float-end d-none d-md-block">
                <div hidden class="dropdown">
                    <button class="btn btn-primary  dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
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

<div class="row">
    <div class="col-md-12">
        <div class="card card-default">
            <div class="card-body">
                <div class="alert alert-warning" role="alert">
                    <strong>ALERTA DE ACTUALIZACION!</strong> a partir del año 2021, sunat exige el codigo SUNAT (Código de productos y servicios estándar de las Naciones Unidas - UNSPSC v14_0801, a que hace referencia el catálogo N° 25 del Anexo V de la Resolución de Superintendencia N° 340-2017/SUNAT y modificatorias.). Modifique el valor en Productos
                </div>
            </div>
        </div>
    </div><!--col-md-6-->
</div>


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Lista de Ventas</h4>
                    </div>
                    <div class="col-md-6 text-end">
                        <button data-bs-toggle="modal" data-bs-target="#importarModal" class="btn btn-success"><i class="fa fa-file-excel"></i> Importar</button>
                        <button  data-bs-toggle="modal" data-bs-target="#modal-add-prod" class="btn btn-primary"><i class="fa fa-plus"></i> Agregar Producto</button>
                    </div>
                </div>
            </div>
            <div class="card-body">

                <table id="datatable" class="table table-bordered dt-responsive nowrap text-center table-sm" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

                    <thead>
                    <tr>
                        <th>Codigo</th>
                        <th width="60%">Descripcion</th>
                        <th width="12%">Cod SUNAT</th>
                        <th>stock</th>
                        <th>P. Venta</th>
                        <th>Costo</th>
                        <th>Ultima Venta</th>
                        <th>Re-Stock</th>
                        <th>Editar</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $a_productos = $c_producto->verFilas();
                    foreach ($a_productos as $fila) {
                        if ($fila['ultima_salida'] == '1000-01-01'||$fila['ultima_salida'] == '0000-00-00') {
                            $label_estado = '<span class="label label-warning">Sin Movimiento</span>';
                        } else {
                            $label_estado = '<span class="label label-success">' . $fila['ultima_salida'] . '</span>';
                        }
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $fila['id_producto'] ?></td>
                            <td><?php echo $fila['descripcion'] ?></td>
                            <td><?php echo $fila['codsunat'] ?></td>
                            <td class="text-right"><?php echo $fila['cantidad'] ?></td>
                            <td class="text-right"><?php echo $fila['precio'] ?></td>
                            <td class="text-right"><?php echo $fila['costo'] ?></td>
                            <td class="text-center"><?php echo $label_estado ?></td>
                            <td class="text-center">
                                <button data-item="<?=$fila['id_producto']?>" class="btn-re-stock btn btn-sm btn-warning"> <i class="fas fa-sync"></i></button>
                            </td>
                            <td class="text-center">
                                <button data-item="<?=$fila['id_producto']?>" class="btn-edt btn btn-sm btn-info"> <i class="fa fa-edit"></i></button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<div id="conte-vue-modals">

    <div class="modal fade" id="modal-add-prod" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form @submit.prevent="agregarProd">
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-md-6 mt-2">
                                <label>Descripción de producto</label>
                                <input v-model="reg.descripcicon" required type="text" class="form-control" >
                            </div>
                            <div class="form-group col-md-3 mt-2">
                                <label>Precio Venta</label>
                                <input v-model="reg.precio" @keypress="onlyNumber" required value="0" type="text" class="form-control" >
                            </div>
                            <div class="form-group col-md-3 mt-2">
                                <label>Costo</label>
                                <input v-model="reg.costo" @keypress="onlyNumber" required value="0" type="text" class="form-control" >
                            </div>
                            <div class="form-group col-md-3 mt-2">
                                <label>Cantidad</label>
                                <input v-model="reg.cantidad" @keypress="onlyNumber" required type="text" class="form-control" >
                            </div>
                            <div class="form-group col-md-3 mt-2">
                                <label>Cod. Sunat</label>
                                <input v-model="reg.codSunat" type="text" class="form-control" >
                            </div>
                            <div class="form-group col-md-3 mt-2">
                                <label>Afecto ICBP</label>
                                <select v-model="reg.afecto" class="form-control" >
                                    <option value="0">No</option>
                                    <option value="1">Si</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-edt-prod" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form @submit.prevent="actualizarProd">
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-md-6 mt-2">
                                <label>Descripción de producto</label>
                                <input v-model="edt.descripcicon" required type="text" class="form-control" >
                            </div>
                            <div class="form-group col-md-3 mt-2">
                                <label>Precio Venta</label>
                                <input v-model="edt.precio" @keypress="onlyNumber" required value="0" type="text" class="form-control" >
                            </div>
                            <div class="form-group col-md-3 mt-2">
                                <label>Costo</label>
                                <input v-model="edt.costo" @keypress="onlyNumber" required value="0" type="text" class="form-control" >
                            </div>
                            <div class="form-group col-md-3 mt-2">
                                <label>Cod. Sunat</label>
                                <input v-model="edt.codSunat" type="text" class="form-control" >
                            </div>
                            <div class="form-group col-md-3 mt-2">
                                <label>Afecto ICBP</label>
                                <select v-model="edt.afecto" class="form-control" >
                                    <option value="0">No</option>
                                    <option value="1">Si</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-restock" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form @submit.prevent="agregarStock">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Cantidad</label>
                            <input v-model="restock.cantidad" required type="text" class="form-control" >
                            <small  class="form-text text-muted">La cantidad ingresada se sumara a la cantidad actual</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <div class="modal fade" id="importarModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Importar Productos con EXCEL</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form enctype='multipart/form-data'>
                        <div class="mb-3">
                            <p>Descargue el modelo en <span class="fw-bold">EXCEL</span> para importar, no
                                modifique los campos en el archivo, <span class="fw-bold">click para
                                                descargar</span> <a href="<?=URL::to('public/plantillaproductos.xlsx')?>">plantilla.xlsx</a></p>
                        </div>
                        <div class="mb-3">
                            <label class="col-form-label">Importar Excel:</label>

                        </div>
                        <input id="file-import-exel" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" type="file">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-lista-productos" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-scrollable modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Lista de productos</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-sm table-bordered text-center">
                        <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cnt</th>
                            <th>Precio</th>
                            <th>Costo</th>
                            <th>Cod.Sunat</th>
                            <th>ICBP</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(item,index) in listaProd">
                            <td>{{item.descripcicon}}</td>
                            <td>{{item.cantidad}}</td>
                            <td>{{item.precio}}</td>
                            <td>{{item.costo}}</td>
                            <td>{{item.codSunat}}</td>
                            <td><input v-model="item.afecto" type="checkbox"></td>
                            <td><button @click="eliminarItemTablaPro(index)" class="btn-sm btn btn-danger"><i class="fa fa-times"></i></button></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button @click="agregarListaImport" type="button" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>

                </div>
            </div>
        </div>
    </div>

</div>

<script>
    $(document).ready(function(){
        $("#datatable").DataTable({
            order: [[ 0, "desc" ]]
        })
        $("#datatable").on("click",".btn-re-stock",function (evt) {
            const cod = $(evt.currentTarget).attr("data-item");
            app._data.restock.cod=cod
            app._data.restock.cantidad=''
            $("#modal-restock").modal("show");

        })
        $("#datatable").on("click",".btn-edt",function (evt) {
            const cod = $(evt.currentTarget).attr("data-item");
            _ajax("/ajs/data/producto/info","POST",{cod},
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        app.setInfo(resp.data)
                    }else{
                        alertAdvertencia("Informacion no encontrada")
                    }
                }
            )
        })



        const app= new Vue({
            el:"#conte-vue-modals",
            data: {
                listaProd:[],
                restock:{
                    cod:'',
                    cantidad:'',
                },
                reg:{
                    descripcicon: "",
                    precio:'0',
                    costo:'0',
                    cantidad:'0',
                    codSunat:'',
                    afecto:'0',
                },
                edt:{
                    cod:'',
                    descripcicon: "",
                    precio:'0',
                    costo:'0',
                    codSunat:'',
                    afecto:'0',
                }
            },
            methods:{
                agregarListaImport(){

                    if (this.listaProd.length > 0){
                        _ajax("/ajs/data/producto/add/lista","POST",{lista:JSON.stringify(this.listaProd)},
                            function (resp) {
                                console.log(resp);
                                if (resp.res){
                                    alertExito("Agregado")
                                        .then(function(){
                                            location.reload()
                                        })
                                }else{
                                    alertAdvertencia("No se pudo Agregar")
                                }
                            }
                        )
                    }else{
                        alertAdvertencia("La lista esta vacia")
                    }
                },
                eliminarItemTablaPro(index){
                    this.listaProd.splice(index,1)
                },
                agregarStock(){
                    const data={...this.restock}
                    _ajax("/ajs/data/producto/restock","POST",data,
                        function (resp) {
                            console.log(resp);
                            if (resp.res){
                                alertExito("Actualizado")
                                    .then(function(){
                                        location.reload()
                                    })
                            }else{
                                alertAdvertencia("No se pudo actualizar")
                            }
                        }
                    )
                },
                actualizarProd(){
                    const data={...this.edt}
                    _ajax("/ajs/data/producto/edt","POST",data,
                        function (resp) {
                            console.log(resp);
                            if (resp.res){
                                alertExito("Actualizado")
                                    .then(function(){
                                        location.reload()
                                    })
                            }else{
                                alertAdvertencia("No se pudo actualizar")
                            }
                        }
                    )
                },agregarProd(){
                    const data={...this.reg}
                    _ajax("/ajs/data/producto/add","POST",data,
                        function (resp) {
                            console.log(resp);
                            if (resp.res){
                                alertExito("Agregado")
                                    .then(function(){
                                        location.reload()
                                    })
                            }else{
                                alertAdvertencia("No se pudo agregar")
                            }
                        }
                    )
                },
                setInfo(data){
                    $("#modal-edt-prod").modal("show");

                    this.edt.cod=data.id_producto
                    this.edt.descripcicon=data.descripcion
                    this.edt.precio=data.precio
                    this.edt.costo=data.costo
                    this.edt.codSunat=data.codsunat
                    this.edt.afecto=data.iscbp
                },
                onlyNumber ($event) {
                    //console.log($event.keyCode); //keyCodes value
                    let keyCode = ($event.keyCode ? $event.keyCode : $event.which);
                    if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) { // 46 is dot
                        $event.preventDefault();
                    }
                }
            }
        })

        $("#file-import-exel").change(function(){
            console.log("aaaaaaaa")
            if ($("#file-import-exel").val().length >0){
                var fd = new FormData();
                fd.append('file',$("#file-import-exel")[0].files[0]);
                $.ajax({
                    type: 'POST',
                    url: _URL+'/ajs/data/producto/add/exel',
                    data: fd,
                    contentType: false,
                    cache: false,
                    processData:false,
                    beforeSend: function(){
                        console.log('inicio');
                        $("#loader-menor").show();
                    },
                    error:function(err){
                        $("#loader-menor").hide();
                        console.log(err);
                    },
                    success: function(resp){
                        $("#loader-menor").hide();
                        console.log(resp);
                        resp = JSON.parse(resp)
                        if (resp.res){
                            var bloc=true;
                            var listaTemp=[];
                            resp.data.forEach(function(el) {
                                if(!bloc){
                                    listaTemp.push({
                                        descripcicon: el[0],
                                        precio:el[2],
                                        costo:el[3],
                                        cantidad:el[1],
                                        codSunat:el[4],
                                        afecto:false,
                                    })
                                }
                                bloc=false
                            })
                            app._data.listaProd=listaTemp
                            $("#importarModal").modal("hide")
                            $("#modal-lista-productos").modal("show")
                        }else{
                            alertAdvertencia("No se pudo subir el Archivo")
                        }
                        $("#file-import-exel").val("")

                    }
                })
            }
        })
    })
</script>