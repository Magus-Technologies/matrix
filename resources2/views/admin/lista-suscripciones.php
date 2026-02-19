<?php include('fragments/head-app.php') ?>
<?php

$conexion = (new Conexion())->getConexion();

$listaSuscrip = $conexion->query("
SELECT
  `us`.`user_sus_id`        AS `user_sus_id`,
  `us`.`id_usuario`         AS `id_usuario`,
  `us`.`id_suscripcion`     AS `id_suscripcion`,
  `us`.`precio`             AS `precio`,
  DATE_FORMAT(`us`.`fecha_compra`,'%d-%m-%Y %H:%i:%s') AS `fecha_compra`,
  `us`.`fecha_confirmacion` AS `fecha_confirmacion`,
  `us`.`fecha_caducidad`    AS `fecha_caducidad`,
  `us`.`estado`             AS `estado`,
  CONCAT(`p`.`nombres`,' ',`p`.`apellidos`) AS `nombre_ap`,
  `s`.`nombre`              AS `sus_nom`,
  `s`.`periodo`             AS `periodo`,
  `us`.`tipo_pago`        AS `tipo_pago`
FROM (((`usuario_suscripcion` `us`
     JOIN `usuarios` `u`
       ON (`u`.`usuario_id` = `us`.`id_usuario`))
    JOIN `personas` `p`
      ON (`p`.`persona_id` = `u`.`id_persona`))
   JOIN `suscripciones` `s`
     ON (`s`.`suscripcion_id` = `us`.`id_suscripcion`))
     WHERE us.estado =1
");

$listaU = $conexion->query("SELECT u.usuario_id,u.user_name, CONCAT(p.nombres,' ',p.apellidos) AS nom_ape FROM usuarios u JOIN personas p ON u.id_persona = p.persona_id where u.estado=1 ");

$listaTipoSus = $conexion->query("select * from suscripciones")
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
                            <h1 class="m-0">Suscritos</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= URL::to('/admin/suscripciones') ?>">Suscripciones</a></li>
                                <li class="breadcrumb-item active">Lista</li>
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
                                            <h3 class="card-title">Lista de Suscriptos</h3>
                                        </div>
                                        <div class="col-md-6 text-right">
                                            <button data-toggle="modal" data-target="#modal-sel-user-sus" class="btn btn-primary"> Asignar</button>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="table-suscript-listar" class="text-center table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Nombres</th>
                                                <th>Suscripcion</th>
                                                <th>Fecha</th>
                                                <th>Fecha V.</th>
                                                <th>Precio</th>
                                                <th>Periodo</th>
                                                <th>estado</th>
                                                <th></th>
                                                <th>Confirmar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            foreach ($listaSuscrip as $suscripcion) {

                                                $isCulqi = false;
                                                $sql = "SELECT * FROM usuario_culqi_suscrip WHERE   id_usuario='{$suscripcion['id_usuario']}'";

                                                if ($roTem = $conexion->query($sql)->fetch_assoc()) {
                                                    $isCulqi = true;
                                                }

                                                $sumaPre = '+ 1 days';
                                                if ($suscripcion['periodo'] == 's') {
                                                    $sumaPre = '+ 1 year';
                                                } elseif ($suscripcion['periodo'] == 'm') {
                                                    $sumaPre = '+ 1 month';
                                                }

                                                $isFechaSobre = false;

                                                $fecha_entrada = strtotime(date("Y-m-d"));

                                                $fecha_fin = '';
                                                if (is_null($suscripcion['fecha_caducidad'])) {
                                                    $fecha_fin  = is_null($suscripcion['fecha_caducidad']) ? date("Y-m-d", strtotime($suscripcion['fecha_compra'] . $sumaPre)) : $suscripcion['fecha_caducidad'];
                                                    $fecha_actual = strtotime($fecha_fin);
                                                    if ($fecha_actual <= $fecha_entrada) {
                                                        $isFechaSobre = true;
                                                    }
                                                    $fecha_fin  = Tools::formatoFechaVisualAbr($fecha_fin);
                                                } else {
                                                    $fecha_actual = strtotime(date($suscripcion['fecha_caducidad']));
                                                    if ($fecha_actual <= $fecha_entrada) {
                                                        $isFechaSobre = true;
                                                    }
                                                    $fecha_fin  = Tools::formatoFechaVisualAbr($suscripcion['fecha_caducidad']);
                                                }
                                                if ($suscripcion['periodo'] == 'a') {
                                                    $isFechaSobre = false;
                                                    $fecha_fin = "-";
                                                }

                                            ?>

                                                <tr>
                                                    <td><?= $suscripcion['user_sus_id'] ?></td>
                                                    <td><?= $suscripcion['nombre_ap'] ?></td>
                                                    <td><?= $suscripcion['sus_nom'] ?></td>
                                                    <td><?= Tools::formatoFechaVisualAbr($suscripcion['fecha_compra']) ?></td>
                                                    <td><span class=" badge <?= $isFechaSobre ? 'badge-danger' : 'badge-success' ?>"><?= $fecha_fin ?></span><?= $isCulqi ? ' - <i class="fa-solid fa-money-bill-transfer"></i>' : '' ?></td>
                                                    <td>S/ <?= $suscripcion['precio'] ?></td>
                                                    <td><?= $suscripcion['periodo'] ?></td>
                                                    <td><?= $suscripcion['estado'] ?></td>
                                                    <td><?= $isCulqi ? '1' : '0' ?>-<?= $suscripcion['user_sus_id'] ?></td>
                                                    <td><?= $suscripcion['tipo_pago'] ?></td>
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
        <div class="modal fade" id="modal-sel-user-sus" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12"></div>
                            <div class="col-md-12">
                                <table id="lista-usuarios-esel" class="table table-bordered table-sm text-center">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Usuario</th>
                                            <th>Nombres y Apellidos</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($listaU as $ure) {

                                            $sql = "select * from usuario_suscripcion where id_usuario='{$ure['usuario_id']}' and estado='1'";
                                            //echo $sql."<br>";
                                            if ($rowww = $conexion->query($sql)->fetch_assoc()) {
                                            } else {


                                        ?>
                                                <tr>
                                                    <td><?= $ure['usuario_id'] ?></td>
                                                    <td><?= $ure['user_name'] ?></td>
                                                    <td><?= $ure['nom_ape'] ?></td>
                                                    <td><button data-user="<?= $ure['usuario_id'] ?>" class="btn-sel btn btn-success btn-sm"><i class="fa fa-check"></i></button></td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-sel-suscrip" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tipo Suscripcion</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="form-savSuscdr">
                        <div class="modal-body">
                            <input name="usercod" type="hidden" value="" id="user-cod">
                            <div class="form-group">
                                <label>Tipo Suscripción</label>
                                <select required name="tiposus" class="form-control">
                                    <?php
                                    foreach ($listaTipoSus as $sus) {
                                        echo '<option value="' . $sus['suscripcion_id'] . '">' . $sus['nombre'] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Fecha de Finalizado</label>
                                <input name="fechafin" required type="date" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Agregar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="modalestadosuscrip" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Suscripciones</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <form id="form-modal-usersusceero">
                            <div class="form-group">
                                <label>Cambiar</label>
                                <input type="hidden" id="estado-user-cod">
                                <div class="input-group mb-2">
                                    <select required id="selEstado_suserl" class="form-control">
                                        <option value="3">Inactivo</option>
                                        <option value="0">Eliminar</option>
                                    </select>
                                    <div class="input-group-prepend">
                                        <button type="submit" class="btn btn-primary">Guardar</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <form id="form-modal-extender-venci">
                            <div class="form-group">
                                <label>Extender Fecha Vencimiento</label>
                                <input name="user-cod" type="hidden" id="estado-user-cod2">
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">Proxima Fecha:</div>
                                    </div>
                                    <input name="fecha-new" required type="date" class="form-control">
                                    <div class="input-group-prepend">
                                        <button type="submit" class="btn btn-primary">Guardar</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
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
    <script>
        function seterEstadosDD(et) {
            if (et == 1) {
                $("#form-modal-extender-venci").hide();
            } else {
                $("#form-modal-extender-venci").show();
            }
        }
        $(document).ready(function() {
            $("#form-savSuscdr").submit(function(evt) {
                evt.preventDefault();
                _ajax("/ajs/add/sus/sudnfgr", "POST",
                    $("#form-savSuscdr").serialize(),
                    function(resp) {
                        console.log(resp);
                        if (resp.res) {
                            alertExito("Agregado", "Se agregó e internamente se manejara la caducidad")
                                .then(function() {
                                    location.reload()
                                })
                        } else {
                            alertAdvertencia("No se Pudo Registrar")
                        }
                    }
                )
            })
            $("#lista-usuarios-esel").DataTable({})
            $("#lista-usuarios-esel").on("click", ".btn-sel", function(evt) {
                var cod = ($(evt.currentTarget).attr("data-user"))
                $("#user-cod").val(cod)
                $("#modal-sel-user-sus").modal("hide");
                $("#modal-sel-suscrip").modal("show");

            })
            $("#table-suscript-listar").DataTable({
                order: [
                    [0, "desc"]
                ],
                columnDefs: [{
                        targets: 7,
                        render: function(data) {
                            return estadosT(data + "");
                        }
                    },
                    {
                        targets: 6,
                        render: function(data) {
                            return periodosT(data + "");
                        }
                    },
                    {
                        targets: 8,
                        render: function(data, type, row, meta) {

                            data = data.split('-');
                            //console.log(data)
                            return "<button onclick='seterEstadosDD(" + data[0] + ")' data-comp='" + data[1] + '-' + row[7] + "' class='btn-seld btn btn-sm btn-info'><i class='fa fa-align-justify'></i></button>"
                        }
                    },
                    {
                        targets: 9,
                        render: function(data, type, row, meta) {

                            /* data = data.split('-'); */
                            //console.log(data)
                            if (row[7] == '2' && row[9] == '2') {
                                return "<button onclick='seterEstadosDD(" + data[0] + ")' data-comp='" + row[0] + "' class='btn-informacion btn btn-sm btn-primary'><i class='fa fa-check'></i></button>"
                            } else {
                                return "<div></div>"
                            }

                        }
                    }
                ]
            })

            $("#table-suscript-listar").on("click", ".btn-informacion", function(evt) {
                const temp = $(evt.currentTarget);
                console.log(temp.attr('data-comp'));
                _ajax("/ajs/informacion/transfcurso/adm",
                    "POST", {
                        compra: temp.attr('data-comp')
                    },
                    function(resp) {
                        if (resp.res) {
                            Swal.fire({
                                title: '¿Que desea proceder con esta compra?',
                                showDenyButton: true,
                                showCancelButton: true,
                                confirmButtonText: 'Confirmar',
                                denyButtonText: 'Rechazar',
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    $("#loader-menor").show()
                                    _ajax("/ajs/stodes/transferenciasus/adm", "POST", {
                                            std: 1,
                                            compra: temp.attr('data-comp')
                                        },
                                        function(resp) {
                                            if (resp.res) {
                                                alertExito("Confirmacion ok")
                                                    .then(function() {
                                                        location.reload();
                                                    })
                                            }
                                        }
                                    )
                                }
                            })
                        }
                    }
                )
            })





            $("#table-suscript-listar").on("click", ".btn-seld", function(evt) {
                const tempC = ($(evt.currentTarget).attr('data-comp').split("-"));
                $("#modalestadosuscrip").modal("show");
                $("#estado-user-cod").val(tempC[0])
                $("#estado-user-cod2").val(tempC[0])
                $("#selEstado_suserl").val(tempC[1])
            })

            $("#form-modal-extender-venci").submit(function(evt) {
                evt.preventDefault();
                $("#loader-menor").show()
                _ajax("/ajs/admin/extender/fecha/caduuser", "POST", $(this).serialize(),
                    function(resp) {
                        if (resp.res) {
                            alertExito("Fecha Extendida")
                                .then(function() {
                                    location.reload();
                                })
                        } else {
                            alertAdvertencia("No se pudo Establecer la fecha")
                        }
                    }
                )
            })
            $("#form-modal-usersusceero").submit(function(evt) {
                evt.preventDefault();
                const data = {
                    cod: $("#estado-user-cod").val(),
                    est: $("#selEstado_suserl").val()
                }
                _ajax("/ajs/save/sucripuse/edts/daj", "POST", data,
                    function(resp) {
                        console.log(resp);

                        location.reload()
                    }
                )
            })

        })

        function guardarEstaUserSuscrip() {

        }

        function periodosT(estado) {
            switch (estado) {
                case "d":
                    return 'Diario';
                case "m":
                    return 'Mensual';
                case "s":
                    return 'Anual';
                case "a":
                    return 'Gratis';
                default:
                    return '';
            }
        }

        function estadosT(estado) {
            switch (estado) {
                case "1":
                    return '<span class="badge badge-success">Activo</span>';
                case "2":
                    return '<span class="badge badge-warning">Por Confirmar</span>';
                default:
                    return '<span class="badge badge-danger">Inactivo</span>';
            }
        }
    </script>
</body>

</html>