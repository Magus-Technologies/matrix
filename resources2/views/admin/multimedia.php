<?php include('fragments/head-app.php')?>
<?php

$listaMulti = $conexion->query("select * from multimedia")

?>
<link href="https://vjs.zencdn.net/7.17.0/video-js.css" rel="stylesheet" />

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
                        <h1 class="m-0">Multimedia</h1>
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
                            <div class="col-lg-6"></div>
                            <div class="col-lg-6 text-right">
                                <button  data-toggle="modal" data-target="#modal-add-file" class="btn btn-primary">Agregar</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">




                        <table hidden id="tabla-multimedia11" class="table table-bordered table-sm text-center">
                            <thead>
                            <tr>
                                <th></th>
                                <th>Fecha</th>
                                <th>Archivo</th>
                                <th>Tipo</th>
                                <th>File</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            foreach ($listaMulti as $file){ ?>
                                <tr>
                                    <td><?=$file['multimedia_id']?></td>
                                    <td><?=$file['fecha']?></td>
                                    <td><?=$file['nombre']?></td>
                                    <td><?=$file['tipo']?></td>
                                    <td><?=$file['archivo']?></td>
                                    <td><?=$file['multimedia_id']?></td>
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


        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-lg-6"></div>
                            <div class="col-lg-6 text-right">

                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <video
                                controlslist="nodownload"
                                id="my-video"
                                class="video-js videojs-bin"
                                controls
                                preload="auto"
                                width="640"
                                height="264"

                                data-setup="{}"
                        >
                            <source src="http://invalor2.des/file/multimedia/BatmanVSuperman%20_%20TeLoResumo-(1080p).mp4" type="video/mp4" />


                        </video>

                        <video
                                controlslist="nodownload"

                                class="video-js videojs-bin"
                                controls
                                preload="auto"
                                width="640"
                                height="264"

                                data-setup="{}"
                        >
                            <source src="http://invalor2.des/file/multimedia/BatmanVSuperman%20_%20TeLoResumo-(1080p).mp4" type="video/mp4" />


                        </video>

                        <video2 width=”480” controls></video2>

                    </div>
                </div>
            </div>
        </section>
            <!-- /.content -->
    </div>


    <div>

        <!-- Modal -->
        <div class="modal fade" id="modal-add-file" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Archivo</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div class="form-group">
                            <label >Archivo</label>
                            <input id="file-multimedia" type="file" class="form-control" >
                        </div>
                        <div class="form-group">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button id="btn-subir-archivo" type="button" class="btn btn-primary">Subir Archivo</button>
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
<script src="https://unpkg.com/video.js/dist/video.js"></script>
<script src="https://unpkg.com/@videojs/http-streaming/dist/videojs-http-streaming.js"></script>
<script>
    $(document).ready(function(){
        $("#tabla-multimedia").DataTable({
            columnDefs:[
                {
                    targets:4,
                    render(data){
                        return '<a target="_blank" href="'+_URL+'/file/multimedia/'+data+'" class="btn btn-info"><i class="fa fa-file"></i></a>'
                    }
                },
                {
                    targets:5,
                    render(data){
                        return '<button data-item="'+data+'" class="btn-del btn btn-danger"><i class="fa fa-times"></i></button>'
                    }
                }
            ]
        })
        $("#tabla-multimedia").on("click",".btn-del",function (evt) {
            const cod = $(evt.currentTarget).attr('data-item')
            _ajax("/ajs/multimedia/del/file","POST",{cod},
                function (resp) {
                    console.log(resp);
                    location.reload()
                }
            )
        })
        $("#btn-subir-archivo").click(function () {
            //$('.progress-bar').css('width', valeur+'%').attr('aria-valuenow', valeur).text(122);

            if ($("#file-multimedia").val().length > 0) {
                var frmData = new FormData();
                frmData.append('file', $("#file-multimedia")[0].files[0]);

                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = ((evt.loaded / evt.total) * 100);
                                percentComplete= parseInt(percentComplete+"");

                                $('.progress-bar').css('width', percentComplete+'%').attr('aria-valuenow', percentComplete).text(percentComplete+"%");
                            }
                        }, false);
                        return xhr;
                    },
                    type: 'POST',
                    url: _URL+'/ajs/multimedia/add/file',
                    data: frmData,
                    contentType: false,
                    cache: false,
                    processData:false,
                    beforeSend: function(){
                        $('.progress-bar').css('width', 0+'%').attr('aria-valuenow', 0).text("");
                    },
                    error:function(err){
                        console.log(err.responseText)
                        alertAdvertencia('File upload failed, please try again.');
                    },
                    success: function(resp){
                        console.log(resp)
                        if (isJson(resp)){
                            resp = JSON.parse(resp)
                            if (resp.res){
                                location.reload()
                            }else{
                                alertAdvertencia("No se pudo Agregar")
                            }
                        }else{
                            alertAdvertencia("No se pudo subir el archivo")
                        }

                    }
                });
            }
        })

        //var player = videojs('my_video');

        /*var xhr = new XMLHttpRequest();
        //xhr.open("GET",$("#video-ff").attr("src"))
        xhr.open("GET",_URL+'/multimendia/file')
        xhr.responseType ='arraybuffer'
        xhr.onload = function (e) {
            var blob = new Blob([xhr.response])
            var url = URL.createObjectURL(blob)
            $("#video-vv").attr("src",url)
        }
        xhr.send()*/


        /*let parent = document.getElementById('my-video');
        parent.addEventListener('mousedown', function(evt) {
            if (evt.buttons==2){
                evt.preventDefault();
            }
        })*/

        /*var table = document.getElementById('my-video');
        table.addEventListener("contextmenu",function(event){
            event.preventDefault();
        });*/
        $(".videojs-bin").on("contextmenu",function (evt) {
            evt.preventDefault();
        })


    })
</script>

</body>
</html>
