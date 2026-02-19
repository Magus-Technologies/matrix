<!-- start page title -->

<div class="page-title-box">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h6 class="page-title">Ventas</h6>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="javascript: void(0);">Facturacion</a></li>
                <li class="breadcrumb-item active" aria-current="page">Ventas</li>
            </ol>
        </div>
        <div class="col-md-4">
            <div class="float-end d-none d-md-block">
                <div hidden class="dropdown">
                    <button class="btn btn-primary  dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="mdi mdi-cog me-2"></i> Settings
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <a class="dropdown-item" href="#">Something else here</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end page title -->



<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Lista de Ventas</h4>

                <div class="card-title-desc">
                    <a href="/ventas/productos" class="btn btn-primary button-link"><i class="fa fa-plus"></i> Facturar Productos</a>
                    <a href="/ventas/servicios" class="btn btn-primary button-link"><i class="fa fa-plus"></i> Facturar Servicios</a>
                    <a href="/nota/electronica" class="btn btn-success button-link"><i class="fa fa-plus"></i> Agregar Nota Electronica</a>
                    <a hidden href="" target="_blank" class="btn btn-warning"><i class="fa fa-file-pdf-o"></i> Exportar a PDF</a>
                    <a hidden href="" target="_blank" class="btn btn-warning"><i class="fa fa-file-text"></i> Exportar a TXT</a>

                </div>
                <table id="datatable" class="table table-bordered dt-responsive nowrap text-center table-sm" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

                    <thead>
                        <tr>
                            <th>Documento</th>
                            <th>Fecha V.</th>
                            <th>Cliente</th>
                            <th>Sub. Total</th>
                            <th>IGV</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>

            </div>
        </div>
    </div> <!-- end col -->
</div>
<div id="modal_ver_detalle" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <input type="hidden" name="idUsaVenta" id="idPresu" value="">
            <input type="hidden" name="trid" id="trid" value="">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Detalle Productos en venta
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal_detalle">

            </div>

            |
            <div class="modal-footer">
                <a class="btn btn-success w-auto" target="_blank" id="btnImprimirFactura"><i class="fa fa-print"></i> Imprimir</a>
                <button type="button" class="btn btn-danger waves-effect" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


<script>
    function tes() {
        _ajax("/ajs/ventas", "POST", {}, function(resp) {
            //console.log(resp);
            tabla.rows().remove();
            resp.forEach(function(item) {
                tabla.row.add([
                    item.abreviatura + " | " + item.serie + " - " + item.numero,
                    item.fecha,
                    item.documento + " | " + item.datos,
                    (parseFloat(item.total) / 1.18).toFixed(2),
                    (parseFloat(item.total) / 1.18 * 0.18).toFixed(2),
                    (parseFloat(item.total)).toFixed(2),
                    item.estado,
                    item.id_venta
                ]).draw(false);
            })
        })
    }
    var tabla;
    $(document).ready(function() {
        
            $("#datatable").on("click", ".btn-detalle-vent", function(evt) {
                var trid = $(this).closest('tr').attr('id');
                var ventaIdForImprimir = $(this).data('venta')
                var valor = $('#idUsaVenta').val(ventaIdForImprimir);
                $('#btnImprimirFactura').attr("href" , _URL + '/venta/pdf/voucher/' + ventaIdForImprimir+ "/")
            })
        
       /*  usa(); */
        /* $("#btnImprimirFactura").click(function() {         
            let id = $('#idPresu').val();
            usa()
        }) */








        tabla = $("#datatable").DataTable({
            order: [[ 1, "desc" ]],
            columnDefs: [{
                    targets: 0,
                    render(data, type, row) {
                        return '<a target="_blank" href="' + _URL + '/venta/comprobante/pdf/' + row[7].split('--')[0] + '/' + row[7].split('--')[1] + '">' + data + '</a>';
                    }
                },
                {
                    "targets": 6,
                    "render": function(data, type, row, meta) {
                        //console.log(data, type, row, meta)
                        if (data == 1) {
                            return '<span class="badge bg-success">Normal</span>'
                        } else if (data == 2) {
                            return '<span class="badge bg-danger">Anulado</span>'
                        }
                        return data;
                    }
                },
                {
                    targets: 7,
                    render: function(data, type, row, meta) {
                        //console.log(data)
                        if (row[6] == 1) {
                            var desData = data.split('--');
                            return '<a href="' + _URL + '/file/xml/<?= $_SESSION['ruc_empr'] ?>/' + desData[1] + '.xml" target="_blank" class="btn btn-sm btn-info" alt="ver archivo XML" title="ver archivo XML"> <i class="fa fa-file"></i></a> ' +
                                '<button type="button" data-venta="' + desData[0] + '" class="btn btn-sm btn-primary btn-detalle-vent" id="detalleVentaA" alt="Ver Detalle" title="Ver Detalle"><i class="fa fa-bars"></i></button> ' +
                                '<button type="button" data-venta="' + desData[0] + '" class="btn-anular-vent btn btn-sm btn-danger" alt="Anular Venta" title="Anular Venta"><i class="fa fa-trash"></i></button>';
                        } else {
                            return '';
                        }

                    }
                }
            ]
        })
        tes()
        $("#datatable").on("click", ".btn-anular-vent", function(evt) {
            const iventa = $(evt.currentTarget).attr('data-venta');
            console.log(iventa);
            Swal.fire({
                title: 'Anular Venta',
                text: "¿Esta seguro de ANULAR este documento?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, Anular!'
            }).then((result) => {
                if (result.isConfirmed) {
                    _ajax("/ajs/venta/anular", "POST", {
                        iventa
                    }, function(resp) {
                        console.log(resp);
                        if (resp.res) {
                            tes();
                            alertExito("Venta Anulado!");
                        } else {
                            alertError("No se pudo Anular")
                        }
                    })

                }
            })
            //_ajax("/ajs/venta/anular","POST",{},function(){})
        })
        $("#datatable").on("click", ".btn-detalle-vent", function(evt) {
            const iventa = $(evt.currentTarget).attr('data-venta')
            _ajax("/ajs/venta/detalle", "POST", {
                iventa
            }, function(resp) {
                console.log(resp);
                if (resp.res) {
                    $("#modal_ver_detalle").modal("show")

                    var rowHTML = '';
                    resp.data.detalles.forEach(function(elm) {
                        console.log(elm);
                        rowHTML += '<tr>' +
                            '<td class="text-center">' + elm.cantidad + '</td>' +
                            '<td>' + elm.descripcion + '</td>' +
                            '<td class="text-right">' + elm.precio + '</td>' +
                            '<td class="text-right">' + (elm.precio * elm.cantidad) + '</td>' +
                            '<td class="text-right">' + (elm.precio * elm.cantidad) + '</td>' +
                            '</tr>';
                    })
                    $("#modal_detalle").html('' +
                        'Fecha : ' + resp.data.fecha + '<br>Documento : FT | ' + resp.data.serie + ' - ' + resp.data.numero + '<br>Cliente : ' + resp.data.documento + ' | ' + resp.data.datos + '<br>Total : ' + resp.data.montoTotal + '<br><hr>' +
                        '<table class="table table-striped">' +
                        '<thead>' +
                        '<tr>' +
                        '<th>Cant.</th>' +
                        '<th>Producto</th>' +
                        '<th>Precio</th>' +
                        '<th>Parcial</th>' +
                        '<th>Utilidad</th>' +
                        '</tr>' +
                        '</thead>' +
                        '<tbody>' +
                        rowHTML +
                        '<td class="text-center"></td>' +
                        '<td class="text-right text-capitalize">TOTAL</td>' +
                        '<td class="text-right"></td>' +
                        '<td class="text-right"> ' + resp.data.montoTotal + '</td>' +
                        '<td class="text-right"> ' + resp.data.montoTotal + '</td>' +
                        '</tr>' +
                        '</tfoot>' +
                        '</table>' +
                        '')
                }
            })
        });
    })
</script>