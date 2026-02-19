<?php include('fragments/head-app.php')?>
<?php
$nosotros=[];
$result = $conexion->query("select * from nosotros");

foreach($result as $n){
    $nosotros[]=$n;
}

?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div style="display: none" id="loader-menor">
    <div class="loadingio-spinner-rolling-470f67c8yf3"><div class="ldio-5fswx0mgej3">
            <div></div>
        </div></div>
</div>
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
                        <h1 class="m-0">Nosotros</h1>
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
                    <div class="card col-md-12">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6"></div>
                                <div class="col-md-6 text-right" >
                                    <button onclick="guardar1()" class="btn btn-primary">Guradar</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="col-md-12 text-center m-2">
                                        <input id="nost-id1" type="hidden" value="<?=$nosotros[0]['nosotros_id']?>">
                                        <input type="file" style="display: none" id="img-fil-serd1"  accept="image/*">
                                        <button onclick="$('#img-fil-serd1').click()" class="btn btn-success">Cambiar</button>
                                        <p><strong>Tamaño: 1024 X 683 Pixeles</strong></p>
                                    </div>
                                    <img style="mix-blend-mode: inherit;max-width: 80%;margin: auto;display: block;" src="<?=URL::to('/public/img/'.$nosotros[0]['img'])?>" alt="">
                                </div>
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Titulo</label>
                                                <input id="titulo-1" value="<?=$nosotros[0]['titulo']?>" type="text" class="form-control" >
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Contenido</label>
                                                <textarea id="contenido-1" class="form-control" rows="5"><?=$nosotros[0]['contenido']?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card col-md-12">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6"></div>
                                <div class="col-md-6 text-right" >
                                    <button onclick="guardar2()" class="btn btn-primary">Guradar</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="col-md-12 text-center m-2">
                                        <input id="nost-id2" type="hidden" value="<?=$nosotros[1]['nosotros_id']?>">
                                        <input type="file" style="display: none" id="img-fil-serd2"  accept="image/*">
                                        <button onclick="$('#img-fil-serd2').click()" class="btn btn-success">Cambiar</button>
                                        <p><strong>Tamaño: 1024 X 683 Pixeles</strong></p>
                                    </div>
                                    <img style="mix-blend-mode: inherit;max-width: 80%;margin: auto;display: block;" src="<?=URL::to('/public/img/'.$nosotros[1]['img'])?>" alt="">
                                </div>
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Titulo</label>
                                                <input id="titulo-2" value="<?=$nosotros[1]['titulo']?>" type="text" class="form-control" >
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Contenido</label>
                                                <textarea id="contenido-2" class="form-control" rows="5"><?=$nosotros[1]['contenido']?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card col-md-12">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6"></div>
                                <div class="col-md-6 text-right" >
                                    <button onclick="guardar3()" class="btn btn-primary">Guradar</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="col-md-12 text-center m-2">
                                        <input id="nost-id3" type="hidden" value="<?=$nosotros[2]['nosotros_id']?>">
                                        <input type="file" style="display: none" id="img-fil-serd3"  accept="image/*">
                                        <button onclick="$('#img-fil-serd3').click()" class="btn btn-success">Cambiar</button>
                                        <p><strong>Tamaño: 1024 X 683 Pixeles</strong></p>
                                    </div>
                                    <img style="mix-blend-mode: inherit;max-width: 80%;margin: auto;display: block;" src="<?=URL::to('/public/img/'.$nosotros[2]['img'])?>" alt="">
                                </div>
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Titulo</label>
                                                <input id="titulo-3" value="<?=$nosotros[2]['titulo']?>" type="text" class="form-control" >
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Contenido</label>
                                                <textarea id="contenido-3" class="form-control" rows="5"><?=$nosotros[2]['contenido']?></textarea>
                                            </div>
                                        </div>
                                    </div>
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
    function guardar3() {
        $("#loader-menor").show()
        var fd = new FormData();
        if ($('#img-fil-serd3').val().length > 0) {
            fd.append('file',$('#img-fil-serd3')[0].files[0]);
        }
        fd.append("cod",$("#nost-id3").val())
        fd.append("titulo",$("#titulo-3").val())
        fd.append("contenido",$("#contenido-3").val())

        $.ajax({
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        //var percentComplete = ((evt.loaded / evt.total) * 100);
                        //APP._data.progreso=percentComplete;
                    }
                }, false);
                return xhr;
            },
            type: 'POST',
            url: _URL + '/ajs/files/data/nosotros/edrfg',
            data: fd,
            contentType: false,
            cache: false,
            processData:false,
            beforeSend: function(){
                console.log('inicio');
            },
            error:function(err){
                console.log(err);
            },
            success: function(resp){
                $("#loader-menor").hide()
                console.log(resp);
                resp=JSON.parse(resp);
                if (resp.res){
                    location.reload();
                }else{
                    alertError("Alerta","No se pudo Subir la imagen")
                }
            }
        });
    }
    function guardar2() {
        $("#loader-menor").show()
        var fd = new FormData();
        if ($('#img-fil-serd2').val().length > 0) {
            fd.append('file',$('#img-fil-serd2')[0].files[0]);
        }
        fd.append("cod",$("#nost-id2").val())
        fd.append("titulo",$("#titulo-2").val())
        fd.append("contenido",$("#contenido-2").val())

        $.ajax({
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        //var percentComplete = ((evt.loaded / evt.total) * 100);
                        //APP._data.progreso=percentComplete;
                    }
                }, false);
                return xhr;
            },
            type: 'POST',
            url: _URL + '/ajs/files/data/nosotros/edrfg',
            data: fd,
            contentType: false,
            cache: false,
            processData:false,
            beforeSend: function(){
                console.log('inicio');
            },
            error:function(err){
                console.log(err);
            },
            success: function(resp){
                $("#loader-menor").hide()
                console.log(resp);
                resp=JSON.parse(resp);
                if (resp.res){
                    location.reload();
                }else{
                    alertError("Alerta","No se pudo Subir la imagen")
                }
            }
        });
    }
    function guardar1() {
        $("#loader-menor").show()
        var fd = new FormData();
        if ($('#img-fil-serd1').val().length > 0) {
            fd.append('file',$('#img-fil-serd1')[0].files[0]);
        }
        fd.append("cod",$("#nost-id1").val())
        fd.append("titulo",$("#titulo-1").val())
        fd.append("contenido",$("#contenido-1").val())

        $.ajax({
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        //var percentComplete = ((evt.loaded / evt.total) * 100);
                        //APP._data.progreso=percentComplete;
                    }
                }, false);
                return xhr;
            },
            type: 'POST',
            url: _URL + '/ajs/files/data/nosotros/edrfg',
            data: fd,
            contentType: false,
            cache: false,
            processData:false,
            beforeSend: function(){
                console.log('inicio');
            },
            error:function(err){
                console.log(err);
            },
            success: function(resp){
                $("#loader-menor").hide()
                console.log(resp);
                resp=JSON.parse(resp);
                if (resp.res){
                    location.reload();
                }else{
                    alertError("Alerta","No se pudo Subir la imagen")
                }
            }
        });
    }
    $(document).ready(function() {

    })
</script>
</body>
</html>
