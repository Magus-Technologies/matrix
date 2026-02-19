<?php include('fragments/head-app.php') ?>

<?php

$conexion = (new Conexion())->getConexion();

$sql = "SELECT * from view_compra_cursos";
$listaC = $conexion->query($sql);
?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div style="display: none" id="loader-menor">
        <div class="loadingio-spinner-rolling-470f67c8yf3">
            <div class="ldio-5fswx0mgej3">
                <div></div>
            </div>
        </div>
    </div>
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
                            <h1 class="m-0">Compra De Cursos</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= URL::to('/admin/cursos') ?>">Cursos</a></li>
                                <li class="breadcrumb-item active">Compras</li>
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
                                            <h3 class="card-title">Lista de Compras</h3>
                                        </div>
                                        <div class="col-md-6 text-right">

                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="table-cursos-compras" class="text-center table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Nombres</th>
                                                <th>Curso</th>
                                                <th>Fecha</th>
                                                <th>Fecha V</th>
                                                <th>Precio</th>
                                                <th>Tipo</th>
                                                <th>estado</th>
                                                <th></th>
                                                <th></th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            foreach ($listaC as $comp) { ?>
                                                <tr>
                                                    <td><?= $comp['compra_id'] ?></td>
                                                    <td><?= $comp['nom_apell'] ?></td>
                                                    <td><?= $comp['curso_nombre'] ?></td>
                                                    <td><?= Tools::formatoFechaVisualAbr($comp['fecha_compra']) ?></td>
                                                    <td><?= Tools::formatoFechaVisualAbr(date("Y-m-d",strtotime($comp['fecha_compra']."+ 6 month"))) ?></td>
                                                    <td>S/ <?= $comp['precio'] ?></td>
                                                    <td><?= $comp['forma_pago'] ?></td>
                                                    <td><?= $comp['estado'] ?></td>
                                                    <td><?= $comp['compra_id'] ?></td>
                                                    <td><?= $comp['estado_curso'] ?></td>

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
    <!-- ./wrapper -->
    <?php include 'fragments/footer-app.php' ?>
    <script>
        $(document).ready(function() {
            $("#table-cursos-compras").DataTable({
                "order": [
                    [0, "desc"]
                ],
                columnDefs: [{
                        targets: 6,
                        render: function(data) {
                            return data + '' == '2' ? 'Transferencia' : 'Pago Tarjeta'
                        }
                    },
                    {
                        targets: 7,
                        render: function(data) {
                            return estadosT(data + "");
                        }
                    },
                    {
                        targets: 8,
                        render: function(data, type, row, meta) {
                            if (row[7] == '1') {
                                return '';
                            }
                            return "<button data-tipo='" + row[6] + "' data-estado='" + row[7] + "' data-comp='" + data + "' class='btn btn-sm btn-info btn-informacion'><i class='fa fa-align-justify'></i></button>"
                        }
                    },
                    {
                        targets:9,
                        render: function(data, type, row, meta) {
                            if (row[9] == '2') {
                                return '<div></div>';
                            } else if (row[9] == '1') {
                                return "<button data-id='" + row[0] + "'  class='btn btn-sm btn-danger btn-suspender'><i class='fa fa-times'></i></button>"
                            }else{
                                return '<div></div>';
                            }
                        }
                    }
                ]
            })
            $("#table-cursos-compras").on("click", ".btn-suspender", function(evt) {
                let temp = $(evt.currentTarget);
                let idCompra = temp.attr('data-id')

                Swal.fire({
                    title: '¿Que desea suspender al usuario de este curso?',
                    showDenyButton: true,
                    showCancelButton: true,
                    confirmButtonText: 'Confirmar',
                    denyButtonText: 'Rechazar',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $("#loader-menor").show()
                        _ajax("/ajs/suspender/admm",
                            "POST", {
                                id: idCompra
                            },
                            function(resp) {
                                if (resp.res) {
                                    alertExito("Eliminado Correctamente")
                                        .then(function() {
                                            location.reload();
                                        })
                                } else {
                                    alertaAdvertencia('No se pudo eliminado al usuario')
                                }
                            }
                        )
                    }
                })

            })
            $("#table-cursos-compras").on("click", ".btn-informacion", function(evt) {
                const temp = $(evt.currentTarget);
                _ajax("/ajs/informacion/compracurso/adm",
                    "POST", {
                        compra: temp.attr('data-comp')
                    },
                    function(resp) {
                        console.log(resp);
                        if (resp.res) {
                            const data = resp.data;
                            if (temp.attr('data-tipo') == '1') {
                                if (temp.attr('data-estado') == '3') {
                                    alertInfo(data.mensaje)
                                }
                            } else if (temp.attr('data-tipo') == '2') {
                                if (temp.attr('data-estado') == '2') {
                                    Swal.fire({
                                        title: '¿Que desea proceder con esta compra?',
                                        showDenyButton: true,
                                        showCancelButton: true,
                                        confirmButtonText: 'Confirmar',
                                        denyButtonText: 'Rechazar',
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            $("#loader-menor").show()
                                            _ajax("/ajs/stodes/compracurso/adm", "POST", {
                                                    std: 1,
                                                    compra: temp.attr('data-comp')
                                                },
                                                function(resp) {
                                                    location.reload()
                                                }
                                            )
                                        } else if (result.isDenied) {
                                            _ajax("/ajs/stodes/compracurso/adm", "POST", {
                                                    std: 3,
                                                    compra: temp.attr('data-comp')
                                                },
                                                function(resp) {
                                                    location.reload()
                                                }
                                            )
                                        }
                                    })
                                }
                            }
                        }
                    }
                )

            })

        })

        function estadosT(estado) {
            switch (estado) {
                case "0":
                    return '<span class="badge badge-danger">No procesado</span>';
                case "1":
                    return '<span class="badge badge-success">Completado</span>';
                case "2":
                    return '<span class="badge badge-info">Por Confirmar</span>';
                case "3":
                    return '<span class="badge badge-warning">Rechazado</span>';
            }
        }
    </script>
</body>

</html>