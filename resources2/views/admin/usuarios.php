<?php include('fragments/head-app.php')?>
<?php
$conexion =(new Conexion())->getConexion();

$listarUsuarios= $conexion->query("select u.*,p.nombres,p.apellidos, r.nombre as 'rol_nombre' from usuarios u left join personas p on p.persona_id = u.id_persona join roles r on r.rol_id = u.id_rol where  u.estado>0");
$listaCursos = $conexion->query("select cu.curso_id,cu.nombre,cp.nombre cate_nom from cursos cu 
join categorias_productos cp on cu.id_categoria = cp.categoria_id where cu.estado='1'");
?>
</head>
<div style=" " id="loader-menor">
    <div class="loadingio-spinner-rolling-470f67c8yf3"><div class="ldio-5fswx0mgej3">
            <div></div>
        </div></div>
</div>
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
                        <h1 class="m-0">Usuarios</h1>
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
                                        <button id="export-exel-user" type="button" class="btn btn-success"><i class="fa fa-file-excel"></i> Exportar</button>
                                        <button data-toggle="modal" data-target="#modal-add-usuario" type="button" class="btn btn-primary">
                                            <i class="fa fa-plus"></i> Agregar
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="table-usuarios" class="text-center table table-bordered table-hover table-sm">
                                        <thead>
                                        <tr>
                                            <th></th>
                                            <th>Usuario</th>
                                            <th>Nombres</th>
                                            <th>Email</th>
                                            <th>Rol</th>
                                            <th>Estado</th>
                                            <th hidden></th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        foreach ($listarUsuarios as $user){
                                            ?>
                                            <tr>
                                                <td><?=$user['usuario_id']?></td>
                                                <td><?=$user['user_name']?></td>
                                                <td><?=$user['nombres'].' '.$user['apellidos']?></td>
                                                <td><?=$user['email']?></td>
                                                <td><?=$user['rol_nombre']?></td>
                                                <td><?=$user['estado']?></td>
                                                <td hidden>
                                                    <button data-user="<?=$user['usuario_id']?>" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></button>
                                                </td>
                                                <td>
                                                    <?php
                                                    if ($user['estado']!=2){ ?>
                                                        <button data-user="<?=$user['usuario_id']?>-<?=$user['estado']?>" class="btn-stdr btn btn-warning btn-sm"><i class="fa fa-align-justify"></i></button>
                                                        <?php
                                                    }
                                                    if ($user['estado']==2){  ?>

                                                        <button  data-user="<?=$user['usuario_id']?>" class="btn-renvi btn btn-success btn-sm"><i class="fa fa-eye"></i></button>

                                                        <?php
                                                    }

                                                    if($user['id_rol']==6){
                                                        echo '<button data-user="'.$user['usuario_id'].'" class="btn-curs-usr btn btn-info btn-sm"><i class="fa fa-book"></i></button>';
                                                    }
                                                    ?>

                                                </td>
                                                <td>
                                                    <button data-user="<?=$user['usuario_id']?>" class="btn-del btn btn-danger btn-sm"><i class="fa fa-times"></i></button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>



                                    </table>
                                </div>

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
    <?php include 'fragments/footer.php'?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->

    <div class="modal fade" id="modal-add-usuario" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo Usuario</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="nuevo-usuario-modal">
                <div class="modal-body">
                    <div class="alert alert-warning" role="alert">
                        Para agregar a usuario se le enviara un correo electrónico para que complete su registro con los siguientes  parámetros
                    </div>

                        <div class="row">


                        <div class="form-group col-md-6">
                            <label>Tipo</label>
                            <select id="tipo-user-add" required class="form-control">
                                <option value="2">Administrador total</option>
                                <option value="3">Administrador parcial</option>
                                <option value="4">Administrador contenido</option>
                                <option value="5">Administrador contable</option>
                                <option value="6">Docente</option>
                            </select>
                            <small class="form-text text-muted">Estos usuarios tendrán acceso a esta plataforma con algunas restricciones </small>
                        </div>
                        <div class="form-group col-md-6">
                            <label >Email</label>
                            <input id="email-user-add" required type="email" class="form-control"  aria-describedby="emailHelp" placeholder="">
                        </div>

                            <div class="form-group col-md-12" id="add-show-datcursos">
                                <label >Aasignar Curso al Docente</label>
                                <table id="tabla-cursos-add" class="table text-center table-sm table-bordered">
                                    <thead>
                                    <tr>
                                        <th>Categoria</th>
                                        <th>Curso</th>
                                        <th>Asignar</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach ($listaCursos as $curso){ ?>
                                        <tr>
                                            <td><?=$curso['cate_nom']?></td>
                                            <td><?=$curso['nombre']?></td>
                                            <td><input data-cur="<?=$curso['curso_id']?>" type="checkbox"></td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                </div>
                <div class="modal-footer">
                    <button id="btn-gen-link" type="button" class="btn btn-info">Generar Solo Link</button>
                    <button type="submit" class="btn btn-primary">Enviar Invitacion</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

                </div></form>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modal-usario-cursosasigna" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Docente Curso</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input id="usuario-actual-selecttttt" type="hidden">
                    <div class="form-group col-md-12" id="add-show-datcursos">
                        <label >Aasignar Curso al Docente</label>
                        <table id="tabla-cursos-edt" class="table text-center table-sm table-bordered">
                            <thead>
                            <tr>
                                <th>Categoria</th>
                                <th>Curso</th>
                                <th>Asignar</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            foreach ($listaCursos as $curso){ ?>
                                <tr>
                                    <td><?=$curso['cate_nom']?></td>
                                    <td><?=$curso['nombre']?></td>
                                    <td><?=$curso['curso_id']?></td>
                                </tr>
                                <?php
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button onclick="guardarEstadoUser2()" type="button" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

                </div>
            </div>
        </div>
    </div>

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
                        <input type="hidden" id="cod-user-estd" >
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
<?php include 'fragments/footer-app.php'?>
</body>
<script>

    function estados(estado) {
        switch (estado+"") {
            case "1":
                return '<span class="badge badge-success">Activo</span>';
            case "2":
                return '<span class="badge badge-warning">Pendiente</span>';
            case "3":
                return '<span class="badge badge-danger">Suspendido</span>';
        }
    }

    function guardarEstadoUser(){
        const data = {
            cod:$("#cod-user-estd").val(),
            estado:$("#select-estados-user").val(),
        }
        _ajax("/ajs/save/estado/usario/adm","POST",data,
            function (resp) {
                console.log(resp);
                location.reload()
            }
        )
    }
    function guardarEstadoUser2(){
        const data = {
            listaCursos:JSON.stringify(listaEdtCusroiAsig),
            usuario:$("#usuario-actual-selecttttt").val(),
        }
        _ajax("/ajs/admin/lista/usercursop/edt","POST",data,
            function (resp) {
                console.log(resp);
                location.reload()
            }
        )
    }

    var codSel;
    var tokensel;
    var tipoRo;
    var listaCursoAsig=[];

    var listaEdtCusroiAsig=[];

    var tablaEdtCurso;
    $(document).ready(function(){
        $("#add-show-datcursos").hide()
        $("#tabla-cursos-add").DataTable({});

        $("#tabla-cursos-add").on("change","input[type='checkbox']",function (evt) {
            var elemt = $(evt.currentTarget);
            if(elemt.is(':checked')){
                listaCursoAsig.push(elemt.data("cur"))
            }else{
                listaCursoAsig.splice(listaCursoAsig.indexOf(elemt.data("cur")),1);
            }

        })
        $("#tipo-user-add").change(function (){
            $("#add-show-datcursos").hide()
            if ($("#tipo-user-add").val()=='6'){
                $("#add-show-datcursos").show()
            }
        })
        $("#export-exel-user").click(function () {
            $("#loader-menor").show()
            _ajax("/ajs/generar/exel/usuario/reporte","POST",{},
                function (resp) {
                    console.log(resp);
                    location.href=_URL+"/file/temp/"+resp.nombre
                }
            )
        })

        $("#form-usuario-enviar-email-inv").submit(function (evt) {
            evt.preventDefault();
            const data = {
                cod:codSel,
                tokensel,
                tipoRo,
                email:$("#email-usuer-invi-sd").val()
            }
            $("#loader-menor").show()
            _ajax("/ajs/usuario/info/invi/emailsel","POST",data,
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        alertExito("Mensaje enviado")
                    }else{
                        alertAdvertencia("No se pudo enviar")
                    }
                    $("#modal-usuario-inv-red").modal("hide");

                }
            )
        });

        tablaEdtCurso = $("#tabla-cursos-edt").dataTable({

            columnDefs:[
                {
                    targets:2,
                    render:function (data) {
                        //console.log(listaEdtCusroiAsig.indexOf(parseInt(data+"")));
                        if (listaEdtCusroiAsig.indexOf(parseInt(data+""))>-1){
                            return `<input checked data-cur='${data}' type="checkbox">`
                        }else{
                            return `<input data-cur='${data}' type="checkbox">`
                        }

                    }
                }
            ]
        })

        $("#tabla-cursos-edt").on("change","input[type='checkbox']",function (evt) {
            var elemt = $(evt.currentTarget);
            if(elemt.is(':checked')){
                listaEdtCusroiAsig.push(elemt.data("cur"))
            }else{
                listaEdtCusroiAsig.splice(listaEdtCusroiAsig.indexOf(elemt.data("cur")),1);
            }

        })
        $("#table-usuarios").dataTable({
            order: [[0, 'desc']],
            columnDefs:[
                {
                    targets:5,
                    render:function (data) {
                        return estados(data)
                    }
                }
            ]
        })
        $("#table-usuarios").on("click",".btn-renvi",function (evt) {
            codSel =($(evt.currentTarget).attr("data-user"))
            const data = {
                cod:codSel,
            }
            _ajax("/ajs/usuario/info/invi/idf","POST",data,
                function (resp) {
                    console.log(resp);
                    tokensel = resp.data.token_invitacion
                    tipoRo = resp.data.id_rol
                    $("#modal-usuario-inv-red").modal("show");
                    $("#link-usuer-invi-sd").val(_URL+"/usuario/invitacion/registro/"+resp.data.token_invitacion)
                    $("#email-usuer-invi-sd").val(resp.data.email)
                }
            )

        });
        $("#table-usuarios").on("click",".btn-curs-usr",function (evt) {
            const vardi =($(evt.currentTarget).attr("data-user"))
            $("#usuario-actual-selecttttt").val(vardi)
            console.log(vardi);
            _ajax("/ajs/admin/lista/usercursop","POST",
                {cod:vardi},
                function (resp) {
                    console.log(resp);
                    listaEdtCusroiAsig = resp
                    $("#modal-usario-cursosasigna").modal("show")
                    tablaEdtCurso.api().rows().invalidate('data')
                        .draw(false);
                }
            )
        })
        $("#table-usuarios").on("click",".btn-del",function (evt) {
            const vardi =($(evt.currentTarget).attr("data-user"))
            const data = {
                cod:vardi,
                estado:0,
            }
            _ajax("/ajs/save/estado/usario/adm","POST",data,
                function (resp) {
                    console.log(resp);
                    location.reload()
                }
            )

        });

        $("#table-usuarios").on("click",".btn-stdr",function (evt) {
            const vardi =($(evt.currentTarget).attr("data-user").split("-"))
            $("#modal-usario-estado").modal("show");
            $("#cod-user-estd").val(vardi[0])
            $("#select-estados-user").val(vardi[1])

        });
        $("#nuevo-usuario-modal").submit(function (evt) {
            evt.preventDefault();
            const data={
                tipo:$("#tipo-user-add").val(),
                email:$("#email-user-add").val(),
                listaCur:JSON.stringify(listaCursoAsig)
            }
            $("#loader-menor").show()
            _ajax("/ajs/admin/email/invitacion",
                "POST",data,
                function (resp) {
                    console.log(resp);
                    if(resp.res){
                        alertExito("Enviado")
                        .then(function(){
                            location.reload()
                        })
                    }else{
                        alertAdvertencia("No se pudo generar el link o enviarlo ese correo")
                    }
                }
            )
        })
        $("#btn-gen-link").click(function () {
            const data={
                tipo:$("#tipo-user-add").val(),
                email:$("#email-user-add").val(),
                listaCur:JSON.stringify(listaCursoAsig)
            }
            _ajax("/ajs/admin/genlink/invitacion",
                "POST",data,
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        $("#modal-add-usuario").modal('hide');
                        Swal.fire({
                            title: 'Generado',
                            icon: 'success',
                            html: "<p>"+resp.URL+"</p>",
                            showCancelButton: false,
                            focusConfirm: false,
                        }).then(function () {
                                location.reload()
                            })
                    }else{
                        alertError("No se pudo generar Link")
                    }
                }
            )
        })
    })
</script>
</html>
