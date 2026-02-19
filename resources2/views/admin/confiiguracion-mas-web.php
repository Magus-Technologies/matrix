<?php include('fragments/head-app.php')?>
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
                        <h1 class="m-0">Configuracion extra</h1>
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
                            <div class="col-md-6">
                                <h3>Configuracion Curso</h3>
                            </div>
                            <div class="col-md-6 text-right">
                                <button onclick="guardarInfoCurso()" class="btn btn-primary">Guardar</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-md-center">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Titulo Video</label>
                                    <input id="titulo-video-curso" value="<?=$empresa['titulo_video_curso']?>"  class="form-control"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Link video</label>
                                    <input id="link-video-curso" value="<?=$empresa['link_video_curso']?>" type="text" class="form-control" >
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h3>Configuracion Club</h3>
                            </div>
                            <div class="col-md-6 text-right">
                                <button onclick="guardarInfoClub()" class="btn btn-primary">Guardar</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-md-center">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Link video</label>
                                    <input id="link-video-club" value="<?=$empresa['link_video_club']?>" type="text" class="form-control" >
                                </div>
                                <div class="form-group">
                                    <label>Link video</label>
                                    <input id="link-video-club-testi" value="<?=$empresa['link_video_testimonio']?>" type="text" class="form-control" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Texto Contenido</label>
                                    <textarea  id="contenido-club" rows="4" class="form-control" ><?=$empresa['contenido_club']?></textarea>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h3>Configuracion Nosotros</h3>
                            </div>
                            <div class="col-md-6 text-right">
                                <button onclick="guardarInfoNosotros()" class="btn btn-primary">Guardar</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-md-center">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Titulo Video</label>
                                    <input id="titulo-video-nosotros" value="<?=$empresa['titulo_video_nosotros']?>"  class="form-control"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Link video</label>
                                    <input id="link-video-nosotros" value="<?=$empresa['link_video_nosotros']?>" type="text" class="form-control" >
                                </div>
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
    function guardarInfoClub() {
        _ajax("/ajs/guardar/info/club/config","POST",
            {link:$("#link-video-club").val(),
                conte:$("#contenido-club").val(),
                testi:$("#link-video-club-testi").val()
            },
            function (resp){
                console.log(resp);
                alertExito("Guardado")
            }
        )
    }
    function guardarInfoCurso() {
        _ajax("/ajs/guardar/info/curso/config","POST",
            {link:$("#link-video-curso").val(),titulo:$("#titulo-video-curso").val()},
            function (resp){
                console.log(resp);
                alertExito("Guardado")
            }
        )
    }
    function guardarInfoNosotros() {
        _ajax("/ajs/guardar/info/nosotros/config","POST",
            {link:$("#link-video-nosotros").val(),titulo:$("#titulo-video-nosotros").val()},
            function (resp){
                console.log(resp);
                alertExito("Guardado")
            }
        )
    }
    $(document).ready(function(){

    })
</script>
</body>
</html>
