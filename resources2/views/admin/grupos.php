<?php include('fragments/head-app.php') ?>

<?php
$lista = $conexion->query("SELECT * from correos LIMIT 6");
?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="<?= URL::to('public/img/' . $empresa['logo']) ?>" alt="AdminLTELogo" height="38" width="130">
        </div>

        <!-- Navbar -->
        <?php include 'fragments/nav-bar.php' ?>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <?php include 'fragments/aside.php' ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Grupos</h1>
                            <button type="button" class="btn btn-info mt-2" data-toggle="modal" data-target="#modalGrupoAdd">
                                Agregar
                            </button>
                            <!--  <button type="button" class="btn btn-info" data-toggle=" modal" data-target="#exampleModal">
                                ¿Como llenar?
                            </button> -->



                        </div><!-- /.col -->

                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h3 class="">Lista de Grupos</h3>
                                        </div>
                                        <div class="col-md-6 text-right">

                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table id="datatable" class="text-center table-sm table table-bordered">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Nombre</th>
                                                <th>Url</th>
                                                <th>Tipo de Grupo</th>
                                                <th>Editar</th>
                                                <th>Ver Más</th>

                                            </tr>
                                        </thead>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>

        <!-- Modal -->
        <div id="conten-vue">
            <div class="modal fade" id="modalGrupoAdd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Nuevo Grupo</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form id="frmAddGrupo">
                            <input type="hidden" name="idGrupo" id="idGrupo" value="">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="nombreGrupoAdd">Nombre</label>
                                        <input type="text" class="form-control" name="nombreGrupoAdd" id="nombreGrupoAdd">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="urlGrupoAdd">Url</label>
                                        <input type="text" class="form-control" name="urlGrupoAdd" id="urlGrupoAdd">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="tipoGrupoAdd">Tipo Grupo</label>
                                        <select name="tipoGrupoAdd" id="tipoGrupoAdd" class="form-control">
                                            <option value="E">Exclusivo</option>
                                            <option value="M">Masivo</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" id="btnAddGrupo" class="btn btn-primary">Agregar</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalGrupoEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Nuevo Correo</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form id="frmGrupoEditar">

                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="hidden" name="idGrupoEdit" id="idGrupoEdit" value="">
                                        <label for="nombreGrupoEdit">Nombre</label>
                                        <input type="text" class="form-control" name="nombreGrupoEdit" id="nombreGrupoEdit">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="urlGrupoEdit">Url</label>
                                        <input type="text" class="form-control" name="urlGrupoEdit" id="urlGrupoEdit">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="tipoGrupoEdit">Tipo Grupo</label>
                                        <select name="tipoGrupoEdit" id="tipoGrupoEdit" class="form-control">
                                            <option value="E">Exclusivo</option>
                                            <option value="M">Masivo</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" id="btnUpdateGrupo" class="btn btn-primary">Editar</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

        <!-- /.content-wrapper -->
        <?php include 'fragments/footer.php' ?>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->
    <?php include 'fragments/footer-app.php' ?>
    <script src="<?= URL::to('public/plugin/summernote/summernote.js') ?>"></script>

    <script>
        $(document).ready(function() {

            datatable = $("#datatable").DataTable({
                order: [
                    [0, "asc"]
                ],
                paging: true,
                bFilter: true,
                ordering: true,
                searching: true,
                destroy: true,
                ajax: {
                    url: _URL + "/ajs/grupos/render",
                    method: "POST", //usamos el metodo POST
                    dataSrc: "",
                },
                language: {
                    url: "ServerSide/Spanish.json",
                },
                columns: [{
                        data: "grupo_id",
                        class: "text-center",
                    },
                    {
                        data: "nombre",
                        class: "text-center",
                    },
                    {
                        data: "url",
                        class: "text-center",
                    },
                    {
                        data: null,
                        class: "text-center",
                        render: function(data, type, row) {
                            if (row.tipo_grupo == 'M') {
                                return `<div class="text-center">
            <div class="btn-group">Masivo</div></div>`;
                            } else {
                                return `<div class="text-center">
            <div class="btn-group">Exclusivo</div></div>`;
                            }

                        },
                    },
                    {
                        data: null,
                        class: "text-center",
                        render: function(data, type, row) {

                            return `<div class="text-center">
            <div class="btn-group"><button class="btn btn-sm btn-warning btnEditarGrupo" id="btnEditarGrupo" data-id="${Number(
              row.grupo_id
            )}" ><i class="fa fa-edit"></i></button></div></div>`;

                        },
                    },
                    {
                        data: null,
                        class: "text-center",
                        render: function(data, type, row) {
                                return '';
                            if (row.tipo_grupo == 'M') {
                                return `<div class="text-center">
            <div class="btn-group"></div></div>`;
                            } else {
                                return `<div class="text-center">
            <div class="btn-group"><a href="${_URL}/admin/agregar/usuarios/grupos/especificos/${row.grupo_id}" class="btn btn-sm btn-info btnVerMas" id="btnVerMas" data-id="${Number(
              row.grupo_id
            )}" ><i class="fa fa-eye"></i></a></div></div>`;
                            }





                        },
                    },

                ],
            });
            /*     $('#btnInfoDetalleCorreo').click(function() {
                    $("#modalDetalleCorreo").modal("show");
                }) */
            $("#datatable").on("click", ".btnEditarGrupo ", function(event) {
                $("#loader-menor").show()
                var table = $("#tabla_clientes").DataTable();
                var trid = $(this).closest("tr").attr("id");
                var id = $(this).data("id");
                $("#modalGrupoEdit").modal("show");
                $("#modalGrupoEdit")
                    .find(".modal-title")
                    .text(`Editar`);
                /*   $(".summernote").remove(); */
                $.ajax({
                    type: 'POST',
                    url: _URL + '/ajs/grupos/detalle',
                    data: {
                        id: id
                    },
                    success: function(resp) {
                        let data = JSON.parse(resp)
                        let dataZero = data[0]
                        console.log(dataZero);

                        $('#nombreGrupoEdit').val(dataZero['nombre'])
                        $('#urlGrupoEdit').val(dataZero['url'])
                        $('#tipoGrupoEdit').val(dataZero['tipo_grupo'])
                        $('#idGrupoEdit').val(id)
                        /*  $('.summernote').summernote('code', dataZero.asunto);
                         $('#idCorreo').val(dataZero.correo_id);
                         $(".note-editable").attr('style', 'height:300px'); */

                    },
                })

            })

            $('#btnUpdateGrupo').click(function() {
                let data = $('#frmGrupoEditar').serializeArray()
                console.log(data);
                $.ajax({
                    type: 'POST',
                    url: _URL + '/ajs/grupos/editar',
                    data: data,
                    success: function(resp) {
                        let data = JSON.parse(resp)
                        console.log(data);
                        if (data.res) {
                            alertExito('Bien', 'Correo editado')
                        } else {
                            alertAdvertencia("Alerta", "No se pudo actualizar")
                        }
                    },
                })
            })
            $('#btnAddGrupo').click(function() {
                let data = $('#frmAddGrupo').serializeArray()
                console.log(data);
                $.ajax({
                    type: 'POST',
                    url: _URL + '/ajs/grupos/add',
                    data: data,
                    success: function(resp) {
                        let data = JSON.parse(resp)
                        console.log(data);
                        if (data.res) {
                            alertExito('Bien', 'Se agregó correctamente')
                        } else {
                            alertAdvertencia("Alerta", "No se pudo agregar")
                        }
                    },
                })
            })


            /*   const app = new Vue({
                  el: "#conten-vue",
                  data: {
                      reg: {
                          cupon: '',
                          tipo: '',
                          monto: ''
                      }
                  },
                  methods: {
                      guardarCupon() {
                          const data = {
                              ...this.reg
                          }
                          _ajax("/ajs/cupon/Guardar", "POST",
                              data,
                              function(resp) {
                                  location.reload()
                              }
                          )
                      },
                      onlyNumber($event) {
                          //console.log($event.keyCode); //keyCodes value
                          let keyCode = ($event.keyCode ? $event.keyCode : $event.which);
                          if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) { // 46 is dot
                              $event.preventDefault();
                          }
                      },
                      generarCupon() {
                          _ajax("/ajs/cupon/generardor", "POST", {},
                              function(resp) {
                                  //console.log(resp);
                                  app._data.reg.cupon = resp.cupon
                              }
                          )
                      }
                  },
                  computed: {
                      tipoM() {
                          if (this.reg.tipo == 'p') {
                              return '%'
                          } else if (this.reg.tipo == 'm') {
                              return 'S/. '
                          } else {
                              return '';
                          }
                      }
                  }
              }) */
        })
    </script>
</body>

</html>