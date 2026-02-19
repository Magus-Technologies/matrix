<?php include('fragments/head-app.php') ?>
<?php
$conexion = (new Conexion())->getConexion();


$_SESSION['idGrupo_Usuario'] = $idGrupo;
$listarUsuarios = $conexion->query("SELECT u.*,CONCAT(p.nombres,' ' ,p.apellidos) AS persona
FROM usuarios AS u INNER JOIN personas AS p 
ON p.persona_id = u.id_persona  WHERE  u.estado>0");

/* 
var_dump($listarUsuarios);
die(); */

?>
</head>
<div style=" " id="loader-menor">
    <div class="loadingio-spinner-rolling-470f67c8yf3">
        <div class="ldio-5fswx0mgej3">
            <div></div>
        </div>
    </div>
</div>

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
                            <h1 class="m-0">Grupo N° <?php echo $idGrupo ?></h1>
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
                                            <h3 class="card-title">Lista de Usuarios</h3>
                                        </div>
                                        <div class="col-md-6 text-right">

                                            <button data-toggle="modal" data-target="#modal-add-usuario" type="button" class="btn btn-primary">
                                                <i class="fa fa-plus"></i> Agregar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="table-usuarios" class="text-center table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Usuario</th>
                                                <th>Nombres</th>
                                                <th></th>
                                            </tr>
                                        </thead>



                                    </table>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                            <!-- /.card -->
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.container-fluid -->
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

        <div class="modal fade" id="modal-add-usuario" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Nuevo Usuario</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="nuevo-usuario-modal">
                        <div class="modal-body">
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label>Persona</label>
                                    <select id="idUsuarioGrupo" name="idUsuarioGrupo" required class="form-control">
                                        <?php foreach ($listarUsuarios as $usuarios) : ?>
                                            <option value="<?php echo $usuarios['usuario_id']; ?>">
                                                <?php echo $usuarios['persona']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                </div>

                            </div>

                        </div>
                        <div class="modal-footer">

                            <button type="submit" class="btn btn-primary">Agregar</button>

                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="modal-usario-estado" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Usuario Estado</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Estado</label>
                            <input type="hidden" id="cod-user-estd">
                            <select id="select-estados-user" class="form-control">
                                <option value="1">Activo</option>
                                <option value="3">Suspendido</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button onclick="guardarEstadoUser()" type="button" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-usuario-inv-red" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="form-usuario-enviar-email-inv">
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Link</label>
                                <textarea rows="6" id="link-usuer-invi-sd" class="form-control"></textarea>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input required id="email-usuer-invi-sd" type="email" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Enviar Invitacion</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>


    </div>
    <!-- ./wrapper -->
    <?php include 'fragments/footer-app.php' ?>
</body>
<script>
    function estados(estado) {
        switch (estado + "") {
            case "1":
                return '<span class="badge badge-success">Activo</span>';
            case "2":
                return '<span class="badge badge-warning">Pendiente</span>';
            case "3":
                return '<span class="badge badge-danger">Suspendido</span>';
        }
    }

    function guardarEstadoUser() {
        const data = {
            cod: $("#cod-user-estd").val(),
            estado: $("#select-estados-user").val(),
        }
        _ajax("/ajs/save/estado/usario/adm", "POST", data,
            function(resp) {
                console.log(resp);
                location.reload()
            }
        )
    }

    var codSel;
    var tokensel;
    var tipoRo;

    $(document).ready(function() {

        $("#export-exel-user").click(function() {
            $("#loader-menor").show()
            _ajax("/ajs/generar/exel/usuario/reporte", "POST", {},
                function(resp) {
                    console.log(resp);
                    location.href = _URL + "/file/temp/" + resp.nombre
                }
            )
        })

        $("#form-usuario-enviar-email-inv").submit(function(evt) {
            evt.preventDefault();
            const data = {
                cod: codSel,
                tokensel,
                tipoRo,
                email: $("#email-usuer-invi-sd").val()
            }
            $("#loader-menor").show()
            _ajax("/ajs/usuario/info/invi/emailsel", "POST", data,
                function(resp) {
                    console.log(resp);
                    if (resp.res) {
                        alertExito("Mensaje enviado")
                    } else {
                        alertAdvertencia("No se pudo enviar")
                    }
                    $("#modal-usuario-inv-red").modal("hide");

                }
            )
        });

        $("#table-usuarios").DataTable({
            order: [
                [0, "asc"]
            ],
            paging: true,
            bFilter: true,
            ordering: true,
            searching: true,
            destroy: true,
            ajax: {
                url: _URL + "/ajs/grupos/especificos/render",
                method: "POST", //usamos el metodo POST
                dataSrc: "",
            },
            language: {
                url: "ServerSide/Spanish.json",
            },
            columns: [{
                    data: "id_grupo_usuario",
                    class: "text-center",
                },
                {
                    data: "user_name",
                    class: "text-center",
                },
                {
                    data: "persona",
                    class: "text-center",
                },

                {
                    data: null,
                    class: "text-center",
                    render: function(data, type, row) {

                        return `<div class="text-center">
            <div class="btn-group"><button class="btn btn-sm btn-danger btnBorrar" id="btnBorrar" data-id="${Number(
              row.id_grupo_usuario
            )}" ><i class="fa fa-trash"></i></button></div></div>`;

                    },
                },

            ],
        });
        $("#table-usuarios").on("click", ".btn-renvi", function(evt) {
            codSel = ($(evt.currentTarget).attr("data-user"))
            const data = {
                cod: codSel,
            }
            _ajax("/ajs/usuario/info/invi/idf", "POST", data,
                function(resp) {
                    console.log(resp);
                    tokensel = resp.data.token_invitacion
                    tipoRo = resp.data.id_rol
                    $("#modal-usuario-inv-red").modal("show");
                    $("#link-usuer-invi-sd").val(_URL + "/usuario/invitacion/registro/" + resp.data.token_invitacion)
                    $("#email-usuer-invi-sd").val(resp.data.email)
                }
            )

        });
        $("#table-usuarios").on("click", ".btn-del", function(evt) {
            const vardi = ($(evt.currentTarget).attr("data-user"))
            const data = {
                cod: vardi,
                estado: 0,
            }
            _ajax("/ajs/save/estado/usario/adm", "POST", data,
                function(resp) {
                    console.log(resp);
                    location.reload()
                }
            )

        });
        $("#table-usuarios").on("click", ".btnBorrar", function(evt) {
            /* var table = $("#tabla_clientes").DataTable(); */
            var trid = $(this).closest("tr").attr("id");
            var id = $(this).data("id");
            console.log(id);
            let data = {
                name: 'id',
                value: id
            }
           /*  console.log(data); */
            Swal.fire({
                title: '¿Desea remover al usuario con id N°? ' + id,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, borrar'
            }).then((result) => {
                if (result.isConfirmed) {
                    _ajax("/ajs/grupos/especificos/delete",
                        "POST", data,
                        function(resp) {
                            console.log(resp);
                            if (resp.res) {
                                alertExito("Borrado Exitoso")
                                    .then(function() {
                                        location.reload()
                                    })
                            } else {
                                alertAdvertencia("No se pudo remover")
                            }
                        }
                    )
                }
            })

        });
        $("#nuevo-usuario-modal").submit(function(evt) {
            evt.preventDefault();
            const data = $(this).serializeArray()
            console.log(data);
            $("#loader-menor").show()
            _ajax("/ajs/grupos/especificos/add",
                "POST", data,
                function(resp) {
                    console.log(resp);
                    if (resp.res) {
                        alertExito("Registro Ok")
                            .then(function() {
                                location.reload()
                            })
                    } else {
                        alertAdvertencia("No se pudo agregar")
                    }
                }
            )
        })
        $("#btn-gen-link").click(function() {
            const data = {
                tipo: $("#tipo-user-add").val(),
                email: $("#email-user-add").val()
            }
            _ajax("/ajs/admin/genlink/invitacion",
                "POST", data,
                function(resp) {
                    console.log(resp);
                    if (resp.res) {
                        $("#modal-add-usuario").modal('hide');
                        Swal.fire({
                            title: 'Generado',
                            icon: 'success',
                            html: "<p>" + resp.URL + "</p>",
                            showCancelButton: false,
                            focusConfirm: false,
                        }).then(function() {
                            location.reload()
                        })
                    } else {
                        alertError("No se pudo generar Link")
                    }
                }
            )
        })
    })
</script>

</html>