<?php include('fragments/head-app.php') ?>

<link rel="stylesheet" href="<?= URL::to('public/plugin/summernote/summernote.css') ?>" />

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
                            <h1 class="m-0">Nuevo Articulo</h1>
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
                        <div class="col-md-9">
                            <div class="card">
                                <div class="card-body">

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Titulo</label>
                                                <input id="titulo-blog" type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label>Contenido</label>
                                            <div id="contenido-blog" class="">

                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <button id="addblog" type="button" class="btn btn-primary">Guardar</button>
                                            <button id="preview" type="button" class="btn btn-info">Vista Previa</button>
                                            <a href="<?= URL::to('/admin/blogs') ?>" class="btn btn-warning"><i class="fa fa-arrow-circle-left"></i> Regresar</a>
                                        </div>
                                        <hr style="width: 100%;">
                                        <div class="col-md-12 mt-5">
                                            <div class="form-group">
                                                <label>Imagen Destacada</label>
                                                <input id="img-destacado" accept="image/*" type="file" class="form-control">
                                                <p><strong>Tamaño recomendable 1025 X 683 Pixeles</strong></p>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <img style="max-width: 100%;" id="img-pre-veiw">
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
        <?php include 'fragments/footer.php' ?>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->
    <?php include 'fragments/footer-app.php' ?>
    <script src="<?= URL::to('public/plugin/summernote/summernote.js') ?>"></script>

    <script>
        $(document).ready(function() {
            $("#contenido-blog").summernote({
                /*  toolbar: [
                     ['style', ['bold', 'italic', 'underline']],
                     ['fontsize', ['fontsize']],
                     ['color', ['color']],
                     ['para', ['ul', 'ol', 'paragraph']]
                 ], */
                callbacks: {
                    onPaste: function(e) {
                        var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('Text');
                        e.preventDefault();
                        document.execCommand('insertText', false, bufferText);
                    }
                },
                height: 500,

            });
            $('.note-editable').css('font-size', '18px');
            $("#img-destacado").change(function(evt) {
                const tempIMG = URL.createObjectURL(evt.target.files[0]);
                console.log(tempIMG)
                $("#img-pre-veiw").attr("src", tempIMG)
            })
            $("#addblog").click(function() {
                if ($("#img-destacado").val().length > 0) {
                    var frmData = new FormData();
                    frmData.append('file', $("#img-destacado")[0].files[0]);
                    frmData.append('titulo', $("#titulo-blog").val());
                    frmData.append('contenido', $("#contenido-blog").summernote('code'));
                    $.ajax({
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
                        url: _URL + '/ajs/admin/blog/add/upload',
                        data: frmData,
                        contentType: false,
                        cache: false,
                        processData: false,
                        beforeSend: function() {

                        },
                        error: function(err) {
                            console.log(err.responseText)
                            alertAdvertencia('File upload failed, please try again.');
                        },
                        success: function(resp) {
                            console.log(resp)
                            resp = JSON.parse(resp)
                            if (resp.res) {
                                location.href = _URL + '/admin/blogs'
                            } else {
                                alertAdvertencia("No se pudo Agregar")
                            }
                        }
                    });
                } else {
                    alertAdvertencia("Es necesario que elija una imagen  destacada para Guardar")
                }

            })
            $("#preview").click(function() {
                var url = _URL + '/blog/detalle/tes';
                var params = {
                    titulo: $("#titulo-blog").val(),
                    contenido: $("#contenido-blog").summernote('code'),
                    img: $("#img-pre-veiw").attr("src")
                };

                var f = $("<form target='_blank' method='POST' style='display:none;'></form>").attr({
                    action: url
                }).appendTo(document.body);

                for (var i in params) {
                    if (params.hasOwnProperty(i)) {
                        if ($.isArray(params[i])) {
                            for (var j in params[i]) {
                                $('<input type="hidden" />').attr({
                                    name: i + '[]',
                                    value: params[i][j]
                                }).appendTo(f);
                            }
                        } else {
                            $('<input type="hidden" />').attr({
                                name: i,
                                value: params[i]
                            }).appendTo(f);
                        }
                    }
                }

                f.submit();
                f.remove();
            })
        })
    </script>

</body>

</html>