<?php include('fragments/head-app.php')?>

<?php

$listaPreg = $conexion->query("select * from perfil_invers where  estado=1");

?>

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="<?=URL::to('public/img/'.$empresa['logo'])?>" alt="AdminLTELogo" height="38" width="130">
    </div>

    <!-- Navbar -->
    <?php include 'fragments/nav-bar.php'?>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <?php include 'fragments/aside.php'?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Perfil del Inversionista </h1>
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
                                        <h3 class="">Preguntas para el perfil Inversionista  </h3>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button data-toggle="modal" data-target="#modal-add-pregunta" class="btn btn-primary">Agregar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="tabla-inversion" class="table table-bordered table-sm text-center">
                                    <thead>
                                    <tr>
                                        <th></th>
                                        <th>Pregunta</th>
                                        <th>Alternativas</th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach ($listaPreg as $pre){   ?>
                                        <tr>
                                            <td><?=$pre['perfil_id']?></td>
                                            <td id="<?=$pre['perfil_id']?>-dtl"><?=$pre['detalle']?></td>
                                            <td><button data-item="<?=$pre['perfil_id']?>" class="btn-resp btn-sm btn btn-success"><i class="fa fa-align-justify"></i></button></td>
                                            <td><button data-item="<?=$pre['perfil_id']?>" class="btn-edt btn-sm btn btn-info"><i class="fa fa-edit"></i></button></td>
                                            <td><button data-item="<?=$pre['perfil_id']?>" class="btn-del btn-sm btn btn-danger"><i class="fa fa-times"></i></button></td>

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
            </div>
        </section>
        <!-- /.content -->
    </div>

    <div>

        <div class="modal fade" id="modal-add-respuesta-pregunta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Nueva Respuesta</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="form-add-respuesta-pregunta">
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Respuesta</label>
                                <input id="resp-preg-add" required name="respuesta" type="text" class="form-control" >
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal-edt-respuesta-pregunta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Respuesta</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="form-edt-respuesta-pregunta">
                        <div class="modal-body">
                            <input type="hidden" name="cod" id="cod-resp-esp-pre">
                            <div class="form-group">
                                <label>Respuesta</label>
                                <input id="resp-preg-edt" required name="respuesta" type="text" class="form-control" >
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal-add-pregunta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Nueva Pregunta</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="form-add-pregunta">
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Pregunta</label>
                                <input required name="pregunta" type="text" class="form-control" >
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal-edt-pregunta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Pregunta</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="form-edt-pregunta">
                        <div class="modal-body">
                            <input type="hidden" name="cod" id="cod-perfil">
                            <div class="form-group">
                                <label>Pregunta</label>
                                <input id="detalle-edt" required name="pregunta" type="text" class="form-control" >
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal-resp-pregunta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Respuestas</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="p-2 col-md-12 text-right">
                            <button id="agregar-respuesta-pre" type="button" class="btn btn-primary">Agregar</button>
                        </div>
                        <input type="hidden" id="pregunta-cod">
                        <table id="table-resp-pre" class="table table-bordered table-sm text-center">
                            <thead>
                            <tr>
                                <th></th>
                                <th>Respuesta</th>
                                <th></th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- /.content-wrapper -->
    <?php include 'fragments/footer.php'?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
<?php include 'fragments/footer-app.php'?>

<script>

    $(document).ready(function(){
        $("#tabla-inversion").DataTable({
            order: [[ 0, "desc" ]]
        })
         const tablaRespPre =$("#table-resp-pre").DataTable({
             order: [[ 0, "desc" ]],
             columnDefs:[
                 {
                     targets:1,
                     render(data, type, row, meta){
                         return '<span id="'+row[0]+'-respp">'+data+'</span>';
                     }
                 },
                 {
                     targets:2,
                     render(data){
                         return '<button data-item="'+data+'" class="btn-edt btn btn-info btn-sm"><i class="fa fa-edit"></i></button>';
                     }
                 },
                 {
                     targets:3,
                     render(data){
                         return '<button data-item="'+data+'" class="btn-del btn btn-danger btn-sm"><i class="fa fa-times"></i></button>';
                     }
                 }
             ]
        })
        $("#table-resp-pre").on("click",".btn-edt",function (evt) {
            const cod = ($(evt.currentTarget).attr('data-item'))
            $("#modal-resp-pregunta").modal("hide")
            $("#modal-edt-respuesta-pregunta").modal("show")
             $("#resp-preg-edt").val($("#"+cod+"-respp").text())
            $("#cod-resp-esp-pre").val(cod)
        })
        $("#table-resp-pre").on("click",".btn-del",function (evt) {
            const cod = ($(evt.currentTarget).attr('data-item'))
            _ajax("/ajs/admin/preguntainversion/respuesta/del","POST",{cod},
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        listaRespuestas($("#pregunta-cod").val())
                    }else{
                        alertAdvertencia("No se pudo eliminar")
                    }
                }
            )
        })


        $('#modal-edt-respuesta-pregunta').on('hidden.bs.modal', function (e) {
            $("#modal-resp-pregunta").modal("show");
        })
        $('#modal-add-respuesta-pregunta').on('hidden.bs.modal', function (e) {
            $("#modal-resp-pregunta").modal("show");
        })

        $("#agregar-respuesta-pre").click(function () {
            $("#modal-resp-pregunta").modal("hide");
            $("#modal-add-respuesta-pregunta").modal("show");
        })

        $("#form-edt-respuesta-pregunta").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/admin/preguntainversion/respuesta/edt","POST",$("#form-edt-respuesta-pregunta").serialize(),
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        $("#modal-edt-respuesta-pregunta").modal("hide");
                        listaRespuestas($("#pregunta-cod").val())
                    }else{
                        alertAdvertencia("No se pudo Actualizar")
                    }
                }
            )
        })

        $("#form-add-respuesta-pregunta").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/admin/preguntainversion/respuesta/add","POST",{
                respuesta:$("#resp-preg-add").val(),
                cod:$("#pregunta-cod").val()
            },
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        $("#modal-add-respuesta-pregunta").modal("hide");
                        listaRespuestas($("#pregunta-cod").val())
                    }else{
                        alertAdvertencia("No se pudo Agregar")
                    }
                }
            )
        })


        $("#tabla-inversion").on("click",".btn-resp", function(evt) {
            const cod =$(evt.currentTarget).attr("data-item");
            $("#modal-resp-pregunta").modal("show");
            $("#pregunta-cod").val(cod)
            listaRespuestas(cod)
        })

        function listaRespuestas(cod){
            tablaRespPre.rows().remove().draw(false)
            _ajax("/ajs/admin/preguntainversion/respuesta","POST",{cod},
                function (resp) {
                    //console.log(resp);
                    resp.forEach(function (el) {
                        tablaRespPre.row.add([
                            el.detalle_id,
                            el.respuesta,
                            el.detalle_id,
                            el.detalle_id,
                        ]).draw(false)
                    })
                }
            )
        }

        $("#tabla-inversion").on("click",".btn-edt", function(evt) {
            const cod =$(evt.currentTarget).attr("data-item");
            const detalle =$("#"+cod+"-dtl").text()
            $("#modal-edt-pregunta").modal("show");
            $("#cod-perfil").val(cod)
            $("#detalle-edt").val(detalle)

        })

        $("#tabla-inversion").on("click",".btn-del", function(evt) {
            const cod =$(evt.currentTarget).attr("data-item");

            Swal.fire({
                icon: 'question',
                title: '¿Quieres eliminar?',
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: 'Eliminar',
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                    _ajax("/ajs/admin/del/preguntainversion","POST",{cod},
                        function (resp) {
                            console.log(resp);
                            if (resp.res){
                                location.reload()
                            }else{
                                alertAdvertencia("No se pudo eliminar")
                            }
                        }
                    )
                }
            })


        })

        $("#form-edt-pregunta").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/admin/edt/preguntainversion","POST", $("#form-edt-pregunta").serialize(),
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        location.reload()
                    }else{
                        alertAdvertencia("No se pudo Actualizar")
                    }
                }
            )
        })

        $("#form-add-pregunta").submit(function (evt) {
            evt.preventDefault();
            _ajax("/ajs/admin/add/preguntainversion","POST", $("#form-add-pregunta").serialize(),
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        location.reload()
                    }else{
                        alertAdvertencia("No se pudo agregar")
                    }
                }
            )
        })
    })

</script>

</body>
</html>
