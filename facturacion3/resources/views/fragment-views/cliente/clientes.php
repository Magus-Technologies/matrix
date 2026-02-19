<?php

require_once "app/models/Cliente.php";

$c_cliente = new Cliente();
$c_cliente->setIdEmpresa($_SESSION['id_empresa']);

?>
<div class="page-title-box" style="padding: 12px 0;">
    <div class="row align-items-center">
        <div class="col-md-12">
            <h6 class="page-title text-center">DATOS DE CLIENTES</h6>

        </div>

    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <button type="button" data-bs-toggle="modal" data-bs-target="#agregarModal" class="btn btn-primary"><i class="fa fa-plus"></i> Agregar</button>
                        <!--   <button type="button" data-bs-toggle="modal" data-bs-target="#editarModal" class="btn btn-warning">Editar</button> -->
                    </div>

                    <div class="col-md-6 text-end">
                        <button type="button" data-bs-toggle="modal" data-bs-target="#importarModal" class="btn btn-success"><i class="fa fa-file-excel"></i> Importar</button>
                        <!-- <button class="btn btn-success"><i class="fa fa-file-excel"></i> Importar</button> -->
                    </div>
                </div>
            </div>
            <div class="card-body">


                <!-- MODAL DE IMPORTAR XLS -->
                <div class="modal fade" id="importarModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Importar Cliente con EXCEL</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form enctype='multipart/form-data'>
                                    <div class="mb-3">
                                        <p>Descargue el modelo en <span class="fw-bold">EXCEL</span> para importar, no
                                            modifique los campos en el archivo, <span class="fw-bold">click para
                                                descargar</span> <a href="#">template.xlsx</a></p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="col-form-label">Importar Excel:</label>

                                    </div>
                                    <input type="file">
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- MODAL DE AGREGAR CLIENTE -->
                <div class="modal fade" id="agregarModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Agregar</h5>
                            </div>
                            <div class="modal-body">
                                <form id="frmClientesAgregar">
                                    <div class="row">
                                        <div class="col-md-4 form-group">
                                            <label>DNI<span style="color: red;"> (*)</span> </label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" required id="documentoAgregar" name="documentoAgregar">
                                                <div class="input-group-prepend">
                                                    <button id="btnBuscarInfo" class="btn btn-primary"><i class="fa fa-search"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8 form-group">
                                            <label for="datosAgregar">Nombre/Razon Social <span style="color: red;"> (*)</span></label>
                                            <input type="text" class="form-control" id="datosAgregar" name="datosAgregar">
                                        </div>


                                        <div class="col-md-8 mt-3">
                                            <label for="direccionAgregar">Direccion</label>
                                            <input type="text" class="form-control" id="direccionAgregar" name="direccionAgregar">
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label for="telefonoAgregar">Telefono</label>
                                            <input type="number" class="form-control" id="telefonoAgregar" name="telefonoAgregar">
                                        </div>


                                        <div class="col-md-8 mt-3">
                                            <label for="direccion">Email</label>
                                            <input v-model="reg.email" required  type="text" class="form-control" id="direccion" name="direccion">
                                        </div>

                                    </div>

                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                                <button id="nuevoCliente" type="button" class="btn btn-primary">Guardar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- EDITAR MODAL -->
                <div class="modal fade" id="editarModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Editar</h5>

                            </div>
                            <div class="modal-body">
                                <form id="clientesEditar">
                                    <div class="row">
                                        <div class="col-md-4 form-group">
                                            <label>DNI<span style="color: red;"> (*)</span> </label>
                                            <div class="input-group">
                                                <input type="hidden" name="idCliente" id="idCliente" value="">
                                                <input type="hidden" name="trid" id="trid" value="">
                                                <input type="text" class="form-control" id="documentoEditar" name="documentoEditar">
                                                <div class="input-group-prepend">
                                                    <button id="btnBuscarInfoEditar" class="btn btn-primary"><i class="fa fa-search"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        <!--    <div class="col-md-4 mt-3">
                                            <input type="hidden" name="idCliente" id="idCliente" value="">
                                            <input type="hidden" name="trid" id="trid" value="">
                                            <label for="documentoEditar" class="col-form-label">Documento <span style="color: red;">(*)</span></label>
                                            <input type="text" class="form-control" id="documentoEditar" name="documentoEditar">
                                        </div> -->
                                        <div class="col-md-8 form-group">
                                        <label for="datosAgregar">Nombre/Razon Social <span style="color: red;"> (*)</span></label>
                                            <input type="text" class="form-control" id="datosEditar" name="datosEditar">
                                        </div>


                                        <div class="col-md-8 mt-3">
                                            <label for="direccionEditar" class="col-form-label">Direccion</label>
                                            <input type="text" class="form-control" id="direccionEditar" name="direccionEditar">
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label for="telefonoEditar" class="col-form-label">Telefono</label>
                                            <input type="number" class="form-control" id="telefonoEditar" name="telefonoEditar">
                                        </div>

                                        <div class="col-md-8 mt-3">
                                            <label for="emailEditar" class="col-form-label">Email</label>
                                            <input v-model="reg.email" required  type="text" class="form-control" id="emailEditar" name="emailEditar">
                                        </div>

                                    </div>

                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                                <button id="updateCliente" type="button" class="btn btn-primary">Guardar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-title-desc">
                    <div class="table-responsive">
                        <table id="tabla_clientes" class="table table-bordered dt-responsive nowrap text-center table-sm dataTable no-footer">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Documento</th>
                                    <th>Nombre/Razon Social</th>
                                    <th>Email</th>
                                    <th>Télefono</th>
                                    <th>S/ Venta</th>
                                    <th>Ultima Venta</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= URL::to('public/js/clientes.js') ?>">

</script>