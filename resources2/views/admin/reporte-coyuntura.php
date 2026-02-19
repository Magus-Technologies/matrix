<?php include('fragments/head-app.php') ?>

<?php
$conexion = (new Conexion())->getConexion();
$lista = $conexion->query("select * from reportes_coyuntura ");
?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="<?= URL::to('public/img/' . $empresa['logo']) ?>" alt="AdminLTELogo"
             height="38" width="130">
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
                        <h1 class="m-0">Reporte Coyuntura</h1>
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
                                        <h3 class="card-title">Lista de reporte de Coyuntura</h3>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button data-toggle="modal" data-target="#modal-add-reporte"
                                                class="btn btn-primary"><i class="fa fa-plus"></i> Agregar
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="table-reporte-diario"
                                       class="text-center table table-bordered table-hover table-sm">
                                    <thead>
                                    <tr>
                                        <th></th>
                                        <th>Titulo</th>
                                        <th>Descripcion</th>
                                        <th>Fecha</th>
                                        <th>archivo</th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach ($lista as $item) {
                                        //var_dump(explode("-*-", $item['archivo']));
                                        ?>

                                        <tr>
                                            <td><?= $item['report_coyun_id'] ?></td>
                                            <td><?= $item['titulo'] ?></td>
                                            <td><?= $item['descrip'] ?></td>
                                            <td><?= $item['fecha'] ?></td>
                                            <td><a target="_blank"
                                                   href="<?= URL::to('file/multimedia' . explode("-*-", $item['archivo'])[1]) ?>"
                                                   class="btn btn-info btn-sm"><i class="fa fa-file"></i></a></td>
                                            <td><?= $item['report_coyun_id'] ?></td>
                                            <td><?= $item['report_coyun_id'] ?></td>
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
<!-- Modal -->

<div class="modal fade" id="modal-lista-leidos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Usuarios que vieron este reporte</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <ul class="list-group" id="lista-goup-views">


                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-mis-archivos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Mis Archivos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="overflow-y: scroll;max-height: 60vh">
                <?php
                $listaMidFiles= Tools::dirToArray('file/multimedia/');
                ?>
                    <table id="tabla-mis-archivos" class="text-center table table-bordered table-sm">
                        <thead>
                        <tr>
                            <th>Archivo</th>
                            <th>file</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $contador=0;
                        foreach ($listaMidFiles as $file){

                            ?>
                            <tr>
                                <td id="<?=$contador?>-file-multi"><?=$file?></td>
                                <td><a href="<?=URL::to('file/multimedia/'.$file)?>" target="_blank" class="btn btn-info"><i class="fa fa-file"></i></a></td>
                                <td><button onclick="seledfile(<?=$contador?>)" class="btn btn-success"><i class="fa fa-check"></i></button></td>
                            </tr>
                            <?php
                            $contador++;
                        }
                        ?>
                        </tbody>
                    </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal-add-reporte" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Nuevo Reporte</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="from-add">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Archivo</label>
                        <div class="input-group mb-3">

                            <input required id="file-repor-add"  type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1">
                            <button id="bnt-add-archivo-files" type="button" class="btn btn-primary">Mis Archivos</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Titulo</label>
                        <input required id="titulo-repor-add" type="text" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Descripcion</label>
                        <input required id="descrip-repor-add" type="text" class="form-control">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Agregar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

                </div>
            </form>
        </div>
    </div>
</div>

<!-- ./wrapper -->
<?php include 'fragments/footer-app.php' ?>

<script>



    function  seledfile(ind){
        $("#modal-mis-archivos").modal("hide")
        const urlVideo = (_URL+"/-*-/"+$("#"+ind+"-file-multi").text())
        $("#file-repor-add").val(urlVideo)
        $("#modal-add-reporte").modal("show");
    }
    $(document).ready(function () {
        
        $("#bnt-add-archivo-files").click(function () {
            $("#modal-add-reporte").modal("hide");
            $("#modal-mis-archivos").modal("show");
        })

        var myModalEl = document.getElementById('modal-mis-archivos')
        myModalEl.addEventListener('hidden.bs.modal', function (event) {
            $("#modal-add-reporte").modal("show");
        })

        $("#from-add").submit(function (evt) {
            evt.preventDefault();
            var frmData = new FormData();
            frmData.append('file', $("#file-repor-add").val());
            frmData.append('titulo', $("#titulo-repor-add").val());
            frmData.append('descrip', $("#descrip-repor-add").val());
            _ajax("/ajs/admin/add/reportecoyuntura",
                "POST",
                {
                    file:$("#file-repor-add").val(),
                    titulo:$("#titulo-repor-add").val(),
                    descrip:$("#descrip-repor-add").val(),
                },
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        location.reload()
                    }else{
                        alertAdvertencia("No se pudo Agregar")
                    }
                }
            )
            /*$.ajax({
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = ((evt.loaded / evt.total) * 100);
                        }
                    }, false);
                    return xhr;
                },
                type: 'POST',
                url: _URL+'/ajs/reporte/coyuntura/add/upload',
                data: frmData,
                contentType: false,
                cache: false,
                processData:false,
                beforeSend: function(){

                },
                error:function(err){
                    console.log(err.responseText)
                    alertAdvertencia('File upload failed, please try again.');
                },
                success: function(resp){
                    console.log(resp)
                    resp = JSON.parse(resp)
                    if (resp.res){
                        location.reload()
                    }else{
                        alertAdvertencia("No se pudo Agregar")
                    }
                }
            });*/

        })

        $("#file-repor-add").change(function (evt) {
            $("#titulo-repor-add").val($(this).val().replace(/C:\\fakepath\\/i, ''))
        })

        $("#table-reporte-diario").DataTable({
            "order": [[0, "desc"]],
            columnDefs: [

                {
                    targets: 5,
                    render: function (data) {
                        return "<button data-repor='"+data+"' class='btn-views btn-sm btn btn-warning'><i class='fa fa-align-justify'></i></button>";
                    }
                },
                {
                    targets: 6,
                    render: function (data) {
                        return "<button data-repor='"+data+"' class='btn-del btn-sm btn btn-danger'><i class='fa fa-times'></i></button>";
                    }
                }
            ]
        })
        $("#table-reporte-diario").on("click",".btn-views",function (evt) {
            const reporte =$(evt.currentTarget).attr('data-repor');
            $("#modal-lista-leidos").modal("show");
            _ajax("/ajs/reporte/coyuntura/views",
                "POST",{reporte},
                function (resp) {
                    console.log(resp);
                    var domrow='';
                    resp.forEach(function (elm) {
                        domrow+='<li class="list-group-item">'+
                    '        <div class="d-flex align-items-center">'+
                    '        <div class="avatar avatar-image">'+
                    '        <img style="max-width: 57px;" src="'+_URL+'/public/img/usuarios/'+elm.img+'" alt="">'+
                    '        </div>'+
                    '    <div class="m-l-10">'+
                    '        <div class="m-b-0 text-dark font-weight-semibold">'+elm.user_name+'</div>'+
                    '        <div class="m-b-0 opacity-07 font-size-13">'+elm.fecha+'</div>'+
                    '    </div>'+
                    '</div>'+
                    ' </li>';
                    })
                    $("#lista-goup-views").html(domrow)
                }
            )


        })
        $("#table-reporte-diario").on("click",".btn-del",function (evt) {
            const reporte =$(evt.currentTarget).attr('data-repor');
            Swal.fire({
                title: '¿Quieres eliminarlo?',
                showCancelButton: true,
                confirmButtonText: 'Eliminar',
            }).then((result) => {
                if (result.isConfirmed) {
                    _ajax("/ajs/reporte/coyuntura/delete",
                        "POST",{reporte},
                        function (resp) {
                            console.log(resp);
                            if(resp.res){
                                location.reload();
                            }else{
                                alertAdvertencia("No se pudo eliminar")
                            }
                        }
                    )
                }
            })
        })
    })
</script>

</body>
</html>
