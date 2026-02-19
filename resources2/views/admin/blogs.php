<?php include('fragments/head-app.php')?>

<?php

$conexion = (new Conexion())->getConexion();

$listaBlogs= $conexion->query("select b.*, concat(p.nombres,' ',p.apellidos) as publicador   from blogs b
join usuarios u on u.usuario_id = b.id_usuario
join personas p on p.persona_id = u.id_persona
order by b.blog_id desc");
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
                        <h1 class="m-0">Mis Articulos</h1>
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
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header row">
                                <div class="col-sm-6">
                                    <h3 class="">Lista de Articulos</h3>
                                </div>
                                <div class="col-sm-6 text-right">
                                    <a href="<?=URL::to('/admin/blogs/add')?>" type="button" class="btn btn-primary"><i class="fa fa-plus"></i> Agregar Post</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="table-blogs" class="table-sm text-center table table-striped table-bordered">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Titulo</th>
                                        <th>Por</th>
                                        <th>Fecha</th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach ($listaBlogs as $blog){  ?>

                                        <tr>
                                            <td><?=$blog['blog_id']?></td>
                                            <td><?=$blog['titulo']?></td>
                                            <td><?=$blog['publicador']?></td>
                                            <td><?=$blog['fecha']?></td>
                                            <td><a href="<?=URL::to('/admin/blogs/edt/'.$blog['blog_id'])?>" class="btn btn-info btn-sm" ><i class="fa fa-edit"></i></a></td>
                                            <td><button onclick="eliminarBlog(<?=$blog['blog_id']?>)" class="btn-del btn btn-danger btn-sm" ><i class="fa fa-times"></i></button></td>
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
    function eliminarBlog(blg){
        _ajax("/ajs/admin/blog/del/now","POST",
            {cod:blg},
            function (resp) {
                console.log(resp);
                location.reload()
            }
        )
    }
    $(document).ready(function(){
        $("#table-blogs").DataTable({
            "order": [[ 3, "desc" ]]
        })


    })

</script>
</body>
</html>
