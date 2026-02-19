<?php

require_once "app/models/Producto.php";

$c_producto = new Producto();
$c_producto->setIdEmpresa($_SESSION['id_empresa']);
$a_productos = $c_producto->verFilas();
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
    </div>
    <!--col-md-6-->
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
                        <button data-bs-toggle="modal" data-bs-target="#modal-add-prod" class="btn btn-primary"><i class="fa fa-plus"></i> Agregar Producto</button>
                        <button class="btn btn-danger btnBorrar"><i class="fa fa-times"></i> Borrar</button>
                    </div>
                </div>
            </div>
            <div class="card-body">

                <table id="datatable" class="table table-sm table-bordered text-center" cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th>Codigo</th>
                            <th width="60%">Descripcion</th>
                            <th width="12%">Cod SUNAT</th>
                            <th>unidad</th>
                            <th>stock</th>
                            <th>P. Venta</th>
                            <th>Costo</th>
                            <th>P. Mayor </th>
                            <th>P. Menor </th>
                            <th>Ultima Venta</th>
                            <th>Proveedor</th>
                            <th>Aumentar Stock</th>
                            <th>Editar</th>
                            <th>Eliminar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        foreach ($a_productos as $fila) {
                            if ($fila['ultima_salida'] == '1000-01-01' || $fila['ultima_salida'] == '0000-00-00') {
                                $label_estado = '<span class="label label-warning">Sin Movimiento</span>';
                            } else {
                                $label_estado = '<span class="label label-success">' . $fila['ultima_salida'] . '</span>';
                            }
                        ?>

                            <tr>

                                <td class="text-center"><?php echo $fila['id_producto'] ?></td>
                                <td><a href="javascript:abrirModalBarras(<?php echo $fila['id_producto'] ?>)"><?php echo $fila['descripcion'] ?></a></td>
                                <td><?php echo $fila['codsunat'] ?></td>
                                <td class="text-right"><?php echo $fila['unidad'] ?></td>
                                <td class="text-right"><?php echo $fila['cantidad'] ?></td>
                                <td class="text-right"><?php echo $fila['precio'] ?></td>
                                <td class="text-right"><?php echo $fila['costo'] ?></td>
                                <td class="text-right"><?php echo $fila['precio_mayor'] ?></td>
                                <td class="text-right"><?php echo $fila['precio_menor'] ?></td>

                                <td class="text-center"><?php echo $label_estado ?></td>
                                <td class="text-center"><?php echo $fila['razon_social'] ?></td>
                                <td class="text-center">
                                    <button data-item="<?= $fila['id_producto'] ?>" class="btn-re-stock btn btn-sm btn-warning"> <i class="fas fa-sync"></i></button>
                                </td>
                                <td class="text-center">
                                    <button data-item="<?= $fila['id_producto'] ?>" class="btn-edt btn btn-sm btn-info"> <i class="fa fa-edit"></i></button>
                                </td>
                                <td>
                                    <input type="checkbox" class='btnCheckEliminar' data-id="<?= $fila['id_producto'] ?>">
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
                            <div class="form-group col-md-9 mt-2">
                                <label>Descripción de producto</label>
                                <input v-model="reg.descripcicon" required type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-3 mt-2">
                                <label>Precio Venta</label>
                                <input v-model="reg.precio" @keypress="onlyNumber" required value="0" type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Costo</label>
                                <input v-model="reg.costo" @keypress="onlyNumber" required value="0" type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Cantidad</label>
                                <input v-model="reg.cantidad" @keypress="onlyNumber" required type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Cod. Sunat</label>
                                <input v-model="reg.codSunat" type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Afecto ICBP</label>
                                <select v-model="reg.afecto" class="form-control">
                                    <option value="0">No</option>
                                    <option value="1">Si</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Precio por Mayor</label>
                                <input v-model="reg.precioMayor" @keypress="onlyNumber" required value="0" type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Precio por Menor</label>
                                <input v-model="reg.precioMenor" @keypress="onlyNumber" required value="0" type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-4">
                                <label><span class="rojo"></span>RUC: </label>
                                <div class="input-group">
                                    <input @change="ChangeconsultarDocRUC" v-model="reg.ruc" required @keypress="onlyNumber" type="text" class="form-control" maxlength="11">
                                    <div class="input-group-prepend">
                                        <button type="button" @click="consultarDocRUC" class="btn btn-primary"><i class="fa fa-search"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-8">
                                <label>Razon Social: </label>
                                <input v-model="reg.razon" required type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-8 position-relative">
                                <label>Unidad de Medida: </label>
                                <input v-model="reg.unidad" @input="buscarUnidad" @focus="mostrarResultados = true" type="text" class="form-control">

                                <!-- Lista de sugerencias -->
                                <ul v-if="mostrarResultados && resultados.length" class="list-group position-absolute w-100" style="z-index: 1000;">
                                    <li class="list-group-item" v-for="unidad in resultados" :key="unidad.id" @click="seleccionarUnidad(unidad)">
                                        {{ unidad.nombre }}
                                    </li>
                                </ul>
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
                            <input v-model="edt.cod_prod" type="hidden" class="form-control">
                            <div class="form-group col-md-8 mt-2">
                                <label>Descripción de producto</label>
                                <input v-model="edt.descripcicon" required type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Precio Venta</label>
                                <input v-model="edt.precio" @keypress="onlyNumber" required value="0" type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Costo</label>
                                <input v-model="edt.costo" @keypress="onlyNumber" required value="0" type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Cod. Sunat</label>
                                <input v-model="edt.codSunat" type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Afecto ICBP</label>
                                <select v-model="edt.afecto" class="form-control">
                                    <option value="0">No</option>
                                    <option value="1">Si</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Usar Codigo Barra</label>

                                <div class="input-group mb-3">
                                    <select v-model="edt.usar_barra" class="form-control">
                                        <option value="0">No</option>
                                        <option value="1">Si</option>
                                    </select>
                                    <div v-if="edt.usar_barra=='1'" class="input-group-btn">
                                        <button @click="edtGenerarCodeBarra" type="button" class="btn btn-primary">Generar</button>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Precio por Mayor</label>
                                <input v-model="edt.precioMayor" @keypress="onlyNumber" required value="0" type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-4 mt-2">
                                <label>Precio por Menor</label>
                                <input v-model="edt.precioMenor" @keypress="onlyNumber" required value="0" type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-4">
                                <label><span class="rojo"></span>RUC: </label>
                                <div class="input-group">
                                    <input @change="ChangeconsultarDocRUC" v-model="edt.ruc" required @keypress="onlyNumber" type="text" class="form-control" maxlength="11">
                                    <div class="input-group-prepend">
                                        <button type="button" @click="consultarDocRUC" class="btn btn-primary"><i class="fa fa-search"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-8">
                                <label>Razon Social: </label>
                                <input v-model="edt.razon" required type="text" class="form-control">
                            </div>
                            <div class="form-group col-md-8 position-relative">
                                <label>Unidad de Medida: </label>
                                <input v-model="edt.unidad" @input="buscarUnidad" @focus="mostrarResultados = true" type="text" class="form-control">

                                <!-- Lista de sugerencias -->
                                <ul v-if="mostrarResultados && resultados.length" class="list-group position-absolute w-100" style="z-index: 1000;">
                                    <li class="list-group-item" v-for="unidad in resultados" :key="unidad.id" @click="seleccionarUnidad(unidad)">
                                        {{ unidad.nombre }}
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-12 mt-3 text-center">
                                <img id="barcode" />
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
                            <input v-model="restock.cantidad" required type="text" class="form-control">
                            <small class="form-text text-muted">La cantidad ingresada se sumara a la cantidad actual</small>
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
                                    descargar</span> <a href="<?= URL::to('public/plantillaproductos.xlsx') ?>">plantilla.xlsx</a></p>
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
                                <td> {{item.cantidad}}</td>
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

    <div class="modal fade" id="modalCodigoBarras" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Codigo de Barras</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="mb-3 text-center">
                        <img id="idCodigoBarras">
                    </div>
                    <div class="text-center">
                        <button class="btn btn-primary" id="btnImprimir" onclick="imprimir()">Imprimir</button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- <style>
    input[type=file].hidden {
        color: transparent;
    }
</style> -->
<script>
    function imprimir() {

        /*   let printA4 = $(this).attr('href') */

        let imgCodigo = $('#idCodigoBarras').attr('src')
        console.log(imgCodigo);
        /*   var myImage = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAABOkAAAKIC........."; */
        var myWindow = window.open("", "Image", "_blank");
        myWindow.document.write("<img src='" + imgCodigo + "''>");
        myWindow.focus();
        myWindow.print();
        myWindow.close();
        /* myWindow.close(); */
        /* var iframe = document.createElement('iframe');
        iframe.style.display = "none";
        iframe.src = $('#idCodigoBarras').attr('src');
        document.body.appendChild(iframe);
        iframe.contentWindow.focus();
        iframe.contentWindow.print(); */
        /* iframe.contentWindow.close(); */
        //investigar cuando pierda el focus en el iframe -  
        /*    iframe.contentWindow.addEventListener('afterprint', (evt) => {
               document.body.removeChild(iframe)
               console.log('asd');
           }); */
        /*        closePrintView() */
        /*  setTimeout(closePrintView(), 3000); */
        /*  setTimeout(redirect(), 3000); */
        /*    console.log(printA4); */

    }

    function abrirModalBarras(e) {
        console.log(e);
        /*  let  */
        let codigoCompleto = e.toString().padStart(10, '0');
        JsBarcode("#idCodigoBarras", codigoCompleto);
        $('#modalCodigoBarras').modal('show')

    }
    $(document).ready(function() {


        $("#datatable").DataTable({
            order: [
                [0, "desc"]
            ],
            scrollX: true,

        })


        $("#datatable").on("click", ".btn-re-stock", function(evt) {
            const cod = $(evt.currentTarget).attr("data-item");
            app._data.restock.cod = cod
            app._data.restock.cantidad = ''
            $("#modal-restock").modal("show");

        })
        $("#datatable").on("click", ".btn-edt", function(evt) {
            const cod = $(evt.currentTarget).attr("data-item");
            _ajax("/ajs/data/producto/info", "POST", {
                    cod
                },
                function(resp) {
                    console.log(resp);
                    if (resp.res) {
                        app.setInfo(resp.data)
                    } else {
                        alertAdvertencia("Informacion no encontrada")
                    }
                }
            )
        })
        $("#datatable").on("click", ".btn-edt", function(evt) {
            const cod = $(evt.currentTarget).attr("data-item");
            _ajax("/ajs/data/producto/info", "POST", {
                    cod
                },
                function(resp) {
                    console.log(resp);
                    if (resp.res) {
                        app.setInfo(resp.data)
                    } else {
                        alertAdvertencia("Informacion no encontrada")
                    }
                }
            )
        })
        $("#datatable").on("click", ".btnCheckEliminar", function(evt) {
            const cod = $(evt.currentTarget).attr("data-id");
            /*   console.log($('.btnCheckEliminar').checked); */
            let idCheckTrue = false
            /* console.log($(evt.currentTarget).is(":checked")); */
            /*  console.log(idCheckTrue); */
            let arrayCheck = []
            $("input:checkbox[class=btnCheckEliminar]:checked").each(function() {
                arrayCheck.unshift({
                    id: $(this).attr("data-id")
                });

            });
            localStorage.setItem('idChecks', JSON.stringify(arrayCheck));
            console.log(arrayCheck);
            /*  if ($(evt.currentTarget).is(":checked")) {
                 arrayCheck.push(cod)
                 console.log(arrayCheck);
             } else {
                 arrayCheck.splice(cod)
                 console.log(arrayCheck);
             } */
            /*  _ajax("/ajs/data/producto/info", "POST", {
                     cod
                 },
                 function(resp) {
                     console.log(resp);
                     if (resp.res) {
                         app.setInfo(resp.data)
                     } else {
                         alertAdvertencia("Informacion no encontrada")
                     }
                 }
             ) */
        })

        $('.btnBorrar').click(function() {

            console.log(localStorage.getItem('idChecks'));
            let ids = localStorage.getItem('idChecks')
            let arrayId = JSON.parse(ids)
            Swal.fire({
                title: 'Desea borrar estos productos?',
                showDenyButton: true,

                confirmButtonText: 'Si',
                denyButtonText: `No`,
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                    if (localStorage.getItem("idChecks") !== null) {
                        _ajax("/ajs/data/producto/delete", "POST", {
                                arrayId
                            },
                            function(resp) {
                                console.log(resp);
                                if (resp.res) {
                                    localStorage.removeItem('idChecks');
                                    Swal.fire('Buen trabajo',
                                        'Productos borrados exitosamente',
                                        'success', {}).then((result) => {

                                        location.reload();
                                    });
                                } else {
                                    alertAdvertencia("Ocurrio un error")
                                }
                            }
                        )
                    } else {
                        alertAdvertencia("Seleccione productos")
                    }
                    /*   */
                }
            })

        })

        const app = new Vue({
            el: "#conte-vue-modals",
            data: {
                listaProd: [],
                restock: {
                    cod: '',
                    cantidad: '',
                },
                reg: {
                    descripcicon: "",
                    precio: '0',
                    costo: '0',
                    cantidad: '0',
                    codSunat: '',
                    afecto: '0',
                    ruc: '',
                    razon: '',
                    precioMayor: '',
                    precioMenor: '',
                    unidad: '',
                },
                edt: {
                    cod_prod: '',
                    cod: '',
                    descripcicon: "",
                    precio: '0',
                    costo: '0',
                    codSunat: '',
                    afecto: '0',
                    usar_barra: '0',
                    ruc: '',
                    razon: '',
                    precioMayor: '',
                    precioMenor: '',
                    unidad: '',
                },
                resultados: [],
                mostrarResultados: false
            },
            methods: {
                edtGenerarCodeBarra() {
                    JsBarcode("#barcode", this.edt.cod_prod);
                },
                agregarListaImport() {

                    if (this.listaProd.length > 0) {
                        _ajax("/ajs/data/producto/add/lista", "POST", {
                                lista: JSON.stringify(this.listaProd)
                            },
                            function(resp) {
                                console.log(resp);
                                if (resp.res) {
                                    alertExito("Agregado")
                                        .then(function() {
                                            location.reload()
                                        })
                                } else {
                                    alertAdvertencia("No se pudo Agregar")
                                }
                            }
                        )
                    } else {
                        alertAdvertencia("La lista esta vacia")
                    }
                },
                ChangeconsultarDocRUC() {
                    if (this.reg.ruc.length == 11) {
                        this.getInfoDoc2();
                    } else {
                        this.reg.ruc = ''
                    }
                },
                consultarDocRUC() {
                    if (this.reg.ruc.length == 11) {

                        this.getInfoDoc2();
                    } else if (this.edt.ruc.length == 11) {
                        this.getInfoDoc3();
                    } else {
                        alertAdvertencia("El RUC es de 11 dígitos")
                    }
                },
                getInfoDoc2() {
                    $("#loader-menor").show();
                    _ajax("/ajs/consulta/doc/cliente", "POST", {
                            doc: this.reg.ruc
                        },
                        function(resp) {
                            console.log(resp);
                            if (resp.res) {
                                app._data.reg.razon = resp.data.razon_social;
                                app._data.reg.direccion = resp.data.direccion;
                                app._data.reg.distrito = resp.data.distrito;
                                app._data.reg.provincia = resp.data.provincia;
                                app._data.reg.departamento = resp.data.departamento;
                                app._data.reg.ubigeo = resp.data.ubigeo;
                            } else {
                                alertAdvertencia("Documento no encontrado")
                            }
                        }
                    )
                },
                getInfoDoc3() {
                    $("#loader-menor").show();
                    _ajax("/ajs/consulta/doc/cliente", "POST", {
                            doc: this.edt.ruc
                        },
                        function(resp) {
                            console.log(resp);
                            if (resp.res) {
                                app._data.edt.razon = resp.data.razon_social;
                                app._data.edt.direccion = resp.data.direccion;
                                app._data.edt.distrito = resp.data.distrito;
                                app._data.edt.provincia = resp.data.provincia;
                                app._data.edt.departamento = resp.data.departamento;
                                app._data.edt.ubigeo = resp.data.ubigeo;
                            } else {
                                alertAdvertencia("Documento no encontrado")
                            }
                        }
                    )
                },
                eliminarItemTablaPro(index) {
                    this.listaProd.splice(index, 1)
                },
                agregarStock() {
                    const data = {
                        ...this.restock
                    }
                    _ajax("/ajs/data/producto/restock", "POST", data,
                        function(resp) {
                            console.log(resp);
                            if (resp.res) {
                                alertExito("Actualizado")
                                    .then(function() {
                                        location.reload()
                                    })
                            } else {
                                alertAdvertencia("No se pudo actualizar")
                            }
                        }
                    )
                },
                actualizarProd() {
                    const data = {
                        ...this.edt
                    }
                    _ajax("/ajs/data/producto/edt", "POST", data,
                        function(resp) {
                            console.log(resp);
                            if (resp.res) {
                                alertExito("Actualizado")
                                    .then(function() {
                                        location.reload()
                                    })
                            } else {
                                alertAdvertencia("No se pudo actualizar")
                            }
                        }
                    )
                },
                agregarProd() {
                    const data = {
                        ...this.reg
                    }
                    _ajax("/ajs/data/producto/add", "POST", data,
                        function(resp) {
                            console.log(resp);
                            if (resp.res) {
                                alertExito("Agregado")
                                    .then(function() {
                                        location.reload()
                                    })
                            } else {
                                alertAdvertencia("No se pudo agregar")
                            }
                        }
                    )
                },
                setInfo(data) {
                    $("#modal-edt-prod").modal("show");

                    this.edt.cod_prod = data.cod_barra
                    this.edt.usar_barra = data.usar_barra
                    this.edt.cod = data.id_producto
                    this.edt.descripcicon = data.descripcion
                    this.edt.precio = data.precio
                    this.edt.costo = data.costo
                    this.edt.codSunat = data.codsunat
                    this.edt.afecto = data.iscbp
                    this.edt.precioMayor = data.precio_mayor
                    this.edt.precioMenor = data.precio_menor
                    this.edt.razon = data.razon_social
                    this.edt.ruc = data.ruc
                    this.edt.unidad = data.unidad

                },
                onlyNumber($event) {
                    //console.log($event.keyCode); //keyCodes value
                    let keyCode = ($event.keyCode ? $event.keyCode : $event.which);
                    if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) { // 46 is dot
                        $event.preventDefault();
                    }
                },
                buscarUnidad() {
                    const data = {
                        query: this.reg.unidad || this.edt.unidad
                    };
                    if (this.reg.unidad.length >= 2 || this.edt.unidad.length) {
                        _ajax("/ajs/buscar/unidad", "POST", data, (resp) => {
                            if (resp.res) {
                                this.resultados = resp.data; // Asegúrate de que `resp.data` contenga el array de unidades
                            } else {
                                this.resultados = [];
                            }
                        });
                    } else {
                        this.resultados = [];
                    }
                },
                seleccionarUnidad(unidad) {
                    this.reg.unidad = unidad.nombre;
                    this.edt.unidad = unidad.nombre;
                    this.mostrarResultados = false;
                }
            }
        })

        $("#file-import-exel").change(function() {
            console.log("aaaaaaaa")
            if ($("#file-import-exel").val().length > 0) {
                var fd = new FormData();
                fd.append('file', $("#file-import-exel")[0].files[0]);
                $.ajax({
                    type: 'POST',
                    url: _URL + '/ajs/data/producto/add/exel',
                    data: fd,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {
                        console.log('inicio');
                        $("#loader-menor").show();
                    },
                    error: function(err) {
                        $("#loader-menor").hide();
                        console.log(err);
                    },
                    success: function(resp) {
                        $("#loader-menor").hide();
                        console.log(resp);
                        resp = JSON.parse(resp)
                        if (resp.res) {
                            var bloc = true;
                            var listaTemp = [];
                            resp.data.forEach(function(el) {
                                if (!bloc) {
                                    listaTemp.push({
                                        descripcicon: el[0],
                                        precio: el[2],
                                        costo: el[3],
                                        cantidad: el[1],
                                        codSunat: el[4],
                                        afecto: false,
                                    })
                                }
                                bloc = false
                            })
                            app._data.listaProd = listaTemp
                            $("#importarModal").modal("hide")
                            $("#modal-lista-productos").modal("show")
                        } else {
                            alertAdvertencia("No se pudo subir el Archivo")
                        }
                        $("#file-import-exel").val("")

                    }
                })
            }
        })
    })
</script>