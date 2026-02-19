<?php include('fragments/head-app.php') ?>

<?php
$conexion = (new Conexion())->getConexion();
$lista = $conexion->query("select * from reportes_empresas ");
$etiquetas = $conexion->query("SELECT etiqueta FROM reportes_empresas GROUP BY etiqueta");

?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.18/css/bootstrap-select.min.css" />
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
                            <h1 class="m-0">Reporte Diarios</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li hidden class="breadcrumb-item"><a href="#">Usuarios</a></li>
                                <li class="breadcrumb-item active">Usuarios</li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h3 class="card-title">Lista de reporte Diario</h3>
                                        </div>
                                        <div class="col-md-6 text-right">
                                            <button data-toggle="modal" data-target="#modal-add-reporte" class="btn btn-primary"><i class="fa fa-plus"></i> Agregar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="table-reporte-diario" class="text-center table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Titulo</th>
                                                <th>Descripcion</th>
                                                <th>Fecha</th>
                                                <th>archivo</th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            foreach ($lista as $item) { ?>

                                                <tr>
                                                    <td><?= $item['reporte_empr_id'] ?></td>
                                                    <td><?= $item['titulo'] ?></td>
                                                    <td><?= $item['descrip'] ?></td>
                                                    <td><?= $item['fecha'] ?></td>
                                                    <td><a target="_blank" href="<?= URL::to('file/reporteempresas/' . $item['archivo']) ?>" class="btn btn-info btn-sm"><i class="fa fa-file"></i></a></td>
                                                    <td><?= $item['reporte_empr_id'] ?></td>
                                                    <td><?= $item['reporte_empr_id'] ?></td>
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
                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <?php include 'fragments/footer.php' ?>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- Modal -->

    <div class="modal fade" id="modal-lista-leidos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Usuarios que vieron este reporte</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <ul class="list-group" id="lista-goup-views">


                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-add-reporte" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo Reporte</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="from-add">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Etiqueta</label>


                            <div class="input-group mb-3">

                                <select id="select-etiqueta-add" data-live-search="true" required class="select-etiqueta form-control">
                                    <option value=""></option>
                                    <?php
                                    foreach ($etiquetas as $eti) {
                                        if (strlen($eti['etiqueta']) > 0) {
                                            echo '<option value="' . $eti['etiqueta'] . '">' . $eti['etiqueta'] . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                                <div class="input-group-prepend">
                                    <button onclick="modalNuevoEtiqueta()" type="button" class="btn btn-primary"><i class="fa fa-plus"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Año</label>
                            <select name="anio" id="anio" class="form-control">
                                <option value="2019">2019</option>
                                <option value="2020">2020</option>
                                <option value="2021">2021</option>
                                <option value="2022">2022</option>
                                <option value="2023">2023</option>
                                <option value="2024">2024</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Semestre</label>
                            <select name="semestre" id="semestre" class="form-control">
                                <option value="I">I</option>
                                <option value="II">II</option>
                                <option value="III">III</option>
                                <option value="IV">IV</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Archivo</label>
                            <input required id="file-repor-add" type="file" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Titulo</label>
                            <input required id="titulo-repor-add" type="text" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Descripcion</label>
                            <input required id="descrip-repor-add" type="text" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Ubicacion</label>
                            <select name="select-ubi-add" id="select-ubi-add" class="form-control">
                                <option value="Local">Local</option>
                                <option value="Extranjera">Extranjera</option>
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Agregar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-reg-etiqueta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nueva Etiqueta</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="form-add-etiqueta">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Etiqueta</label>
                            <input id="etiqueta-addas" required type="text" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Agregar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- ./wrapper -->
    <?php include 'fragments/footer-app.php' ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.18/js/bootstrap-select.min.js"></script>
    <script>
        function modalNuevoEtiqueta() {
            $("#modal-add-reporte").modal("hide");
            $("#modal-reg-etiqueta").modal("show");
        }
        $(document).ready(function() {

            $("#form-add-etiqueta").submit(function(evt) {
                evt.preventDefault();
                $("#select-etiqueta-add").append('<option value="' + $("#etiqueta-addas").val() + '">' + $("#etiqueta-addas").val() + '</option>')
                $("#etiqueta-addas").val('')
                $("#modal-reg-etiqueta").modal("hide");
                $("#select-etiqueta-add").selectpicker('refresh');
            })

            $('#modal-reg-etiqueta').on('hidden.bs.modal', function(e) {
                $("#modal-add-reporte").modal("show");
            })
            $('.select-etiqueta').selectpicker();

            $("#from-add").submit(function(evt) {
                evt.preventDefault();
                var frmData = new FormData();
                frmData.append('file', $("#file-repor-add")[0].files[0]);
                frmData.append('titulo', $("#titulo-repor-add").val());
                frmData.append('descrip', $("#descrip-repor-add").val());
                frmData.append('etiqueta', $("#select-etiqueta-add").val());
                frmData.append('ubi', $("#select-ubi-add").val());
                frmData.append('anio', $("#anio").val());
                frmData.append('semestre', $("#semestre").val());

                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = ((evt.loaded / evt.total) * 100);
                            }
                        }, false);
                        return xhr;
                    },
                    type: 'POST',
                    url: _URL + '/ajs/reporte/empresa/add/upload',
                    data: frmData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function() {

                    },
                    error: function(err) {
                        console.log(err.responseText)
                        alertAdvertencia('File upload failed, please try again.');
                    },
                    success: function(resp) {
                        console.log(resp)
                        resp = JSON.parse(resp)
                        if (resp.res) {
                            location.reload()
                        } else {
                            alertAdvertencia("No se pudo Agregar")
                        }
                    }
                });

            })

            $("#file-repor-add").change(function(evt) {
                $("#titulo-repor-add").val($(this).val().replace(/C:\\fakepath\\/i, ''))
            })

            $("#table-reporte-diario").DataTable({
                "order": [
                    [0, "desc"]
                ],
                columnDefs: [

                    {
                        targets: 5,
                        render: function(data) {
                            return "<button data-repor='" + data + "' class='btn-views btn-sm btn btn-warning'><i class='fa fa-align-justify'></i></button>";
                        }
                    },
                    {
                        targets: 6,
                        render: function(data) {
                            return "<button data-repor='" + data + "' class='btn-del btn-sm btn btn-danger'><i class='fa fa-times'></i></button>";
                        }
                    }
                ]
            })
            $("#table-reporte-diario").on("click", ".btn-views", function(evt) {
                const reporte = $(evt.currentTarget).attr('data-repor');
                $("#modal-lista-leidos").modal("show");
                _ajax("/ajs/reporte/empresa/views",
                    "POST", {
                        reporte
                    },
                    function(resp) {
                        console.log(resp);
                        var domrow = '';
                        resp.forEach(function(elm) {
                            domrow += '<li class="list-group-item">' +
                                '        <div class="d-flex align-items-center">' +
                                '        <div class="avatar avatar-image">' +
                                '        <img style="max-width: 57px;" src="' + _URL + '/public/img/usuarios/' + elm.img + '" alt="">' +
                                '        </div>' +
                                '    <div class="m-l-10">' +
                                '        <div class="m-b-0 text-dark font-weight-semibold">' + elm.user_name + '</div>' +
                                '        <div class="m-b-0 opacity-07 font-size-13">' + elm.fecha + '</div>' +
                                '    </div>' +
                                '</div>' +
                                ' </li>';
                        })
                        $("#lista-goup-views").html(domrow)
                    }
                )


            })
            $("#table-reporte-diario").on("click", ".btn-del", function(evt) {
                const reporte = $(evt.currentTarget).attr('data-repor');
                Swal.fire({
                    title: '¿Quieres eliminarlo?',
                    showCancelButton: true,
                    confirmButtonText: 'Eliminar',
                }).then((result) => {
                    if (result.isConfirmed) {
                        _ajax("/ajs/reporte/empresa/delete",
                            "POST", {
                                reporte
                            },
                            function(resp) {
                                console.log(resp);
                                if (resp.res) {
                                    location.reload();
                                } else {
                                    alertAdvertencia("No se pudo eliminar")
                                }
                            }
                        )
                    }
                })
            })
        })
    </script>

</body>

</html>