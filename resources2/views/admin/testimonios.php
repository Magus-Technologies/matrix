<?php include('fragments/head-app.php')?>
<?php

$listaTesti=$conexion->query("select t.*, concat(p.nombres,' ',p.apellidos) nombre from testimonios t 
join usuarios u on t.id_usuario = u.usuario_id
join personas p on p.persona_id = u.id_persona
where t.estado='1'");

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
                        <h1 class="m-0">Testimonios</h1>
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
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-lg-6">
                                <h3 class="">Testimonios</h3>
                            </div>
                            <div class="col-lg-6 text-right"></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="table-testimonio" class="text-center table table-bordered table-sm">
                            <thead>
                            <tr>
                                <th></th>
                                <th>Fecha</th>
                                <th>Usuario</th>
                                <th></th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            foreach($listaTesti as $test){ ?>
                                <tr>
                                    <td><?=$test['testimonio_id']?></td>
                                    <td><?=$test['fecha']?></td>
                                    <td><?=$test['nombre']?></td>
                                    <td><button data-tes="<?=$test['testimonio_id']?>" class="btn-inf btn btn-info"><i class="fa fa-eye"></i></button></td>
                                    <td><button data-tes="<?=$test['testimonio_id']?>" class="btn-del btn btn-danger"><i class="fa fa-times"></i></button></td>
                                </tr>
                                <?php
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- Modal -->
    <div class="modal fade" id="modal-info" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Testimonio</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label >Fecha</label>
                        <input id="fecha-test" type="text" class="form-control" >
                    </div>
                    <div class="form-group">
                        <label >Contenido</label>
                        <textarea rows="10" id="contenido-test" class="form-control" ></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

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
        $("#table-testimonio").DataTable()
        $("#table-testimonio").on("click",".btn-inf", function(evt){
            const test = $(evt.currentTarget).attr("data-tes");
            $("#modal-info").modal("show");
            _ajax("/ajs/info/testimonio","POST",
                {test},
                function (resp) {
                    //console.log(resp);
                    $("#fecha-test").val(resp.fecha)
                    $("#contenido-test").val(resp.contenido)
                }
            );

        })
        $("#table-testimonio").on("click",".btn-del", function(evt){
            const test = $(evt.currentTarget).attr("data-tes");
            _ajax("/ajs/del/testimonio","POST",
                {test},
                function (resp) {
                    console.log(resp);
                    location.reload()
                }
            );
        })


    })

</script>
</body>
</html>
