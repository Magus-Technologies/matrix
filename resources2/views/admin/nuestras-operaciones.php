<?php include('fragments/head-app.php') ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div style="display: none" id="loader-menor">
    <div class="loadingio-spinner-rolling-470f67c8yf3">
        <div class="ldio-5fswx0mgej3">
            <div></div>
        </div>
    </div>
</div>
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
                        <h1 class="m-0">NUESTRAS OPERACIONES</h1>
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
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <h3 class="">Nuestras operaciones</h3>
                                    </div>
                                    <div class="col-lg-6 text-right">

                                        <a target="_blank" href="<?=URL::to('public/formato_portafolio.xlsx')?>" class="btn btn-info">Descargar Plantilla</a>

                                        <input id="fil-import" style="display: none" type="file" accept=".xlsx,.xls"/>
                                        <button onclick="$('#fil-import').click()" class="btn btn-success"><i
                                                    class="fa fa-file-excel"></i> Importar
                                        </button>
                                        <button hidden data-toggle="modal" data-target="#modal-nuestras-ope"
                                                class="btn btn-primary">Agregar
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="tablanuope" class="text-center table-sm table table-bordered">
                                    <thead>
                                    <tr>
                                        <th></th>
                                        <th>Fecha</th>
                                        <th>Protafolio</th>
                                        <th>operación</th>
                                        <th>Mercado</th>
                                        <th>Ticker</th>
                                        <th>Precio</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <h3 class="">Valores Para Graficar</h3>
                                    </div>
                                    <div class="col-lg-6 text-right">
                                        <button data-toggle="modal" data-target="#modal-comprventa"
                                                class="btn btn-primary">Agregar
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body" id="html-sdddd">
                                <table id="tablanucove" class="text-center table-sm table table-bordered">
                                    <thead>
                                    <tr>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <h3 class="">Archivos</h3>
                                    </div>
                                    <div class="col-lg-6 text-right">
                                        <button data-toggle="modal" data-target="#modal-add-file"
                                                class="btn btn-primary">Agregar
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="tablaarchivo" class="table-sm table table-bordered text-center">
                                    <thead>
                                    <tr>
                                        <th></th>
                                        <th>Fecha</th>
                                        <th>Titulo</th>
                                        <th>Archivo</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <div class="modal fade" id="modal-nuestras-ope" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo ingreso</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="nuestrasope">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Fecha</label>
                            <input required name="fecha" type="date" value="<?= date('Y-m-d') ?>" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>numero</label>
                            <input required name="numero" type="text" class="form-control input-number">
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
    <div class="modal fade" id="modal-comprventa" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo ingreso</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Descargue el siguiente ejemplo que debe tener el Excel para poder ingresar los datos los
                            gráficos, la columna con el nombre “Valor-1” y sus relativos puede agregar más y se
                            representaran en el grafico</label>
                        <a href="<?=URL::to('public/Formato para grafico.xlsx')?>">Formato para grafico.xlsx</a>
                    </div>
                    <div class="form-group">
                        <label>Elija el exel</label>
                        <input id="fil-adt-agdshg" accept=".xlsx,.xls" type="file" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="fil-cargar-graf-fil" type="button" class="btn btn-primary">Cargar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-rentabilidad" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo ingreso</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="rentabilidad">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Fecha</label>
                            <input required name="fecha" type="date" value="<?= date('Y-m-d') ?>" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>numero</label>
                            <input required name="numero" type="text" class="form-control input-number">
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
    <div class="modal fade" id="modal-add-file" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Mi archivo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="from-archivoadd">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Archivo</label>
                            <input required type="file" class="form-control" id="file-add-res">
                        </div>
                        <div class="form-group">
                            <label>Titulo</label>
                            <input id="titulo-fil-from" required type="text" class="form-control">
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
    <div class="modal fade" id="modal-imporExel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Importacion de datos</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div>
                        <table id="tabal-temp-import" class="table table-bordered table-sm">
                            <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Protafolio</th>
                                <th>operación</th>
                                <th>Mercado</th>
                                <th>Ticker</th>
                                <th>Precio</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="guardarListaImport" type="button" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

                </div>
            </div>
        </div>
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

<script>

    var tempData={}
    var tablanucove
    $(document).ready(function () {
        var tablanuope = $("#tablanuope").dataTable({
            order: [[1, "desc"]],
            columnDefs: [

                {
                    targets: 7,
                    render(data) {
                        return '<button data-item="' + data + '" class="btn-del btn-sm btn btn-danger"><i class="fa fa-times"></i></button>';
                    }
                }
            ]
        });
        var tablanuore = $("#tablanuore").dataTable({
            order: [[1, "desc"]],
            columnDefs: [

                {
                    targets: 3,
                    render(data) {
                        return '<button data-item="' + data + '" class="btn-del btn-sm btn btn-danger"><i class="fa fa-times"></i></button>';
                    }
                }
            ]
        });
          tablanucove = $("#tablanucove").dataTable();
        var tablaarchivo = $("#tablaarchivo").dataTable({
            order: [[1, "desc"]],
            columnDefs: [
                {
                    targets: 3,
                    render(data) {
                        return '<a target="_blank" href="' + _URL + '/file/mifiles/' + data + '" class="btn-sm btn btn-info"><i class="fa fa-file"></i></a>'
                    }
                },
                {
                    targets: 4,
                    render(data) {
                        return '<button data-file="' + data + '" class="btn-del btn-sm btn btn-danger"><i class="fa fa-times"></i></button>';
                    }
                }
            ]
        });
        var tablaImport = $("#tabal-temp-import").dataTable({})


        $("#tablanuore").on("click", ".btn-del", function (evt) {
            _ajax("/ajs/del/rentabilidad/dash",
                "POST", {item: $(evt.currentTarget).attr("data-item")},
                function (resp) {
                    listarRentabilidad()
                    console.log(resp);
                }
            )
        })
        $("#tablaarchivo").on("click", ".btn-del", function (evt) {
            _ajax("/ajs/del/archivos/dash",
                "POST", {file: $(evt.currentTarget).attr("data-file")},
                function (resp) {
                    listarArchivos()
                    console.log(resp);
                }
            )
        })
        $("#tablanuope").on("click", ".btn-del", function (evt) {
            _ajax("/ajs/del/operanu/dash",
                "POST", {item: $(evt.currentTarget).attr("data-item")},
                function (resp) {
                    listarOperacionNu()
                    console.log(resp);
                }
            )
        })
        $("#tablanucove").on("click", ".btn-del", function (evt) {
            _ajax("/ajs/del/opeven/dash",
                "POST", {item: $(evt.currentTarget).attr("data-item")},
                function (resp) {
                    listarOperacionCompVenta()
                    console.log(resp);
                }
            )
        })

        $("#fil-cargar-graf-fil").click(function () {
            if ($("#fil-adt-agdshg").val().length > 0){
                var frmData = new FormData();
                frmData.append('file', $("#fil-adt-agdshg")[0].files[0]);

                $("#loader-menor").show()
                $.ajax({
                    xhr: function () {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function (evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = ((evt.loaded / evt.total) * 100);
                            }
                        }, false);
                        return xhr;
                    },
                    type: 'POST',
                    url: _URL + '/ajs/files/upload/exel/import',
                    data: frmData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function () {

                    },
                    error: function (err) {
                        $("#loader-menor").hide()
                        console.log(err.responseText)
                        alertAdvertencia('File upload failed, please try again.');
                    },
                    success: function (resp) {
                        $("#loader-menor").hide()
                        resp = JSON.parse(resp)
                        console.log(resp)

                        if (resp.res) {

                            var secuencia = false;
                            listaItem = [];
                            tempData={
                                column:[],
                                labels:[],
                                valores:[],
                                rows:[]
                            }
                            resp.data.forEach(function (e) {
                                if (secuencia) {
                                    e[0]=isDate(e[0])?dateToYMD(new Date(e[0])):e[0]
                                    tempData.rows.push(e)
                                    var secuenta2=false
                                    e.forEach(function (e2,index) {
                                        if(secuenta2){
                                            if(!tempData.valores[index-1]){
                                                tempData.valores.push([])
                                            }
                                            tempData.valores[index-1].push(e2)
                                        }else{
                                            secuenta2=true
                                            tempData.labels.push(isDate(e2)?dateToYMD(new Date(e2)):e2)
                                        }
                                    })
                                } else {
                                    var secuenta2=false
                                    console.log(e)
                                    e.forEach(function (e2) {
                                        if(secuenta2){
                                            tempData.column.push(e2)
                                        }else{secuenta2=true}
                                    })
                                    secuencia = true;
                                }


                            })
                            $("#modal-comprventa").modal('hide')
                            $("#fil-adt-agdshg").val('')
                            _ajax("/ajs/save/deetagras/import","POST",
                                {dato:JSON.stringify(tempData)},
                                function (resp) {
                                    console.log(resp);
                                    listarOperacionCompVenta()
                                }
                            )

                        } else {
                            alertAdvertencia("No se pudo Agregar")
                        }
                    }
                });
            }else{
                alertAdvertencia("Elija primero un archivo")
            }

        })

        $('#fil-import').change(function () {
            var frmData = new FormData();
            frmData.append('file', $("#fil-import")[0].files[0]);

            $("#loader-menor").show()
            $.ajax({
                xhr: function () {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function (evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = ((evt.loaded / evt.total) * 100);
                        }
                    }, false);
                    return xhr;
                },
                type: 'POST',
                url: _URL + '/ajs/files/upload/exel/import',
                data: frmData,
                contentType: false,
                cache: false,
                processData: false,
                beforeSend: function () {

                },
                error: function (err) {
                    $("#loader-menor").hide()
                    console.log(err.responseText)
                    alertAdvertencia('File upload failed, please try again.');
                },
                success: function (resp) {
                    $("#loader-menor").hide()
                    resp = JSON.parse(resp)
                    console.log(resp)

                    if (resp.res) {
                        tablaImport.api().rows().remove().draw(false)
                        $("#modal-imporExel").modal('show')
                        var secuencia = false;
                        listaItem = [];
                        resp.data.forEach(function (e) {
                            if (secuencia) {
                                listaItem.push(e)
                                //console.log(new Date(e[0]))
                                tablaImport.api().row.add([
                                    dateToYMD(new Date(e[0])),
                                    e[1],
                                    e[2],
                                    e[3],
                                    e[4],
                                    e[5],
                                ]).draw(false)
                            } else {
                                secuencia = true;
                            }


                        })
                    } else {
                        alertAdvertencia("No se pudo Agregar")
                    }
                }
            });
        })

        var listaItem = [];

        $("#guardarListaImport").click(function () {
            _ajax("/ajs/save/detalles/import", "POST",
                {lista: JSON.stringify(listaItem)},
                function (resp) {
                    console.log(resp)
                    location.reload()
                }
            )
        })

        $("#from-archivoadd").submit(function (evt) {
            evt.preventDefault();
            var frmData = new FormData();
            frmData.append('file', $("#file-add-res")[0].files[0]);

            $("#loader-menor").show()
            $.ajax({
                xhr: function () {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function (evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = ((evt.loaded / evt.total) * 100);
                        }
                    }, false);
                    return xhr;
                },
                type: 'POST',
                url: _URL + '/ajs/files/upload/mis/filesarchvos',
                data: frmData,
                contentType: false,
                cache: false,
                processData: false,
                beforeSend: function () {

                },
                error: function (err) {
                    $("#loader-menor").hide()
                    console.log(err.responseText)
                    alertAdvertencia('File upload failed, please try again.');
                },
                success: function (resp) {
                    $("#loader-menor").hide()
                    console.log(resp)
                    resp = JSON.parse(resp)
                    if (resp.res) {

                        _ajax("/ajs/add/archivos/dash",
                            "POST", {
                                tipo: resp.tipo, titulo: $("#titulo-fil-from").val(),
                                archivo: resp.file
                            },
                            function (resp) {
                                console.log(resp);
                            }
                        )
                        listarArchivos()
                        $("#titulo-fil-from").val('')
                        $("#file-add-res").val('')

                        $("#modal-add-file").modal('hide')

                    } else {
                        alertAdvertencia("No se pudo Agregar")
                    }
                }
            });
        })
        $("#file-add-res").change(function () {
            $("#titulo-fil-from").val($(this).val().replace(/C:\\fakepath\\/i, ''))
        })

        function listarArchivos() {
            _ajax("/ajs/lista/archivos/dash", "POST", {},
                function (resp) {
                    tablaarchivo.api().rows().remove().draw(false)
                    console.log(resp);
                    resp.forEach((e, index) => {
                        tablaarchivo.api().row.add([
                            index + 1,
                            e.fecha,
                            e.titulo,
                            e.archivo,
                            e.archivo_ope_id,
                        ]).draw(false)
                    })
                }
            )
        }

        function listarRentabilidad() {
            _ajax("/ajs/lista/rentabilidad/dash", "POST", {},
                function (resp) {
                    tablanuore.api().rows().remove().draw(false)
                    console.log(resp);
                    resp.forEach((e, index) => {
                        tablanuore.api().row.add([
                            index + 1,
                            e.fecha,
                            e.numero,
                            e.rentabilidad_id,
                        ]).draw(false)
                    })
                }
            )
        }

        function listarOperacionCompVenta() {
            _ajax("/ajs/lista/opeven/dash", "POST", {},
                function (resp) {
                    console.log(resp);
                    //tablanucove.api().column().draw(false)

                    var rowTableHTML='<th>Etiqueta</th>';
                    resp.column.forEach(function (el) {
                        rowTableHTML+='<th>'+el+'</th>';
                    })
                    $("#html-sdddd").html('<table id="tablanucove" class="text-center table-sm table table-bordered"><thead><tr>'+rowTableHTML+'</tr></thead></thead>')

                    tablanucove=$("#tablanucove").DataTable({
                        data:resp.rows
                    });
                }
            )
        }

        function listarOperacionNu() {

            var OprD = {
                tabla: [
                    {
                        fecha: '2020-01-01',
                        portafolio: '',
                        operacion: '',
                        mercado: '',
                        ticker: '',
                        precio: ''
                    }
                ]
            }

            _ajax("/ajs/lista/operanu/dash", "POST", {},
                function (resp) {
                    tablanuope.api().rows().remove().draw(false)
                    console.log(resp);
                    resp.forEach((e, index) => {
                        tablanuope.api().row.add([
                            index + 1,
                            e.fecha,
                            e.portafolio,
                            e.operacion,
                            e.mercado,
                            e.ticker,
                            e.precio,
                            e.nueope_id,
                        ]).draw(false)
                    })
                }
            )
        }

        //listarRentabilidad()
        listarArchivos()
        listarOperacionCompVenta()
        listarOperacionNu()

        $('.input-number').on('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        $("#nuestrasope").submit(function (evt) {
            evt.preventDefault();
            const form = this;
            _ajax("/ajs/add/operanu/dash", "POST",
                $(this).serialize(),
                function (resp) {
                    console.log(resp);
                    listarOperacionNu()
                    $("#nuestrasope[input]").val('')
                    $("#modal-nuestras-ope").modal('hide');
                }
            )
        })
        $("#rentabilidad").submit(function (evt) {
            evt.preventDefault();
            const form = this;
            _ajax("/ajs/add/rentabilidad/dash", "POST",
                $(this).serialize(),
                function (resp) {
                    console.log(resp);
                    listarRentabilidad()
                    $("#rentabilidad[input]").val('')
                    $("#modal-rentabilidad").modal('hide');
                }
            )
        })
        $("#compraventa").submit(function (evt) {
            evt.preventDefault();
            const form = this;
            _ajax("/ajs/add/opeven/dash", "POST",
                $(this).serialize(),
                function (resp) {
                    console.log(resp);
                    listarOperacionCompVenta()
                    $("#compraventa[input]").val('')
                    $("#modal-comprventa").modal('hide');
                }
            )
        })


    })

    function dateToYMD(date) {
        var strArray = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var d = date.getDate();
        var m = date.getMonth() + 1;
        var y = date.getFullYear();
        return y + '-' + (m <= 9 ? '0' + m : m) + "-" + (d <= 9 ? '0' + d : d);
    }
    const isDate = (date) => {
        return (new Date(date) !== "Invalid Date") && !isNaN(new Date(date));
    }
</script>

</body>
</html>
