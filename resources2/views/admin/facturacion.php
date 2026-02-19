<?php

$conexion = (new Conexion())->getConexion();

$resultado = $conexion->query("select * from view_facturacion");

?>
<?php include('fragments/head-app.php')?>
<link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.1.1/css/all.css"/>
<!--<link rel="stylesheet" href="<?=URL::to('public/plugin/fontawesome/css/all.css')?>"/>-->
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
                        <h1 class="m-0">Facturacion</h1>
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
                                    <div class="col-md-6">
                                        <h3>Facturas y Boletas</h3>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button data-toggle="modal" data-target="#ventas-pdf-reporte" class="btn btn-info"><i class="fa fa-file-pdf-o"></i> Exportar a PDF</button>
                                        <button data-toggle="modal" data-target="#ventas-text-reporte" class="btn btn-info"><i class="fa fa-file-text"></i> Exportar a TXT</button>

                                        <button data-toggle="modal" data-target="#modal-reg-fact" class="ml-4 btn btn-primary">Agregar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div>
                                    <table id="table-facturas" class="text-center table table-bordered table-sm">
                                        <thead>
                                        <tr>
                                            <th>S-N</th>
                                            <th>Cliente</th>
                                            <th>Documento</th>
                                            <th>Fecha</th>
                                            <th>Monto</th>
                                            <th>Sunat</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        foreach ($resultado as $fac){  ?>
                                            <tr>
                                                <td><?=$fac['s_n']?></td>
                                                <td><?=$fac['nombre_rs']?></td>
                                                <td><?=$fac['documento']?></td>
                                                <td><?=$fac['fecha']?></td>
                                                <td><?=$fac['precio']?></td>
                                                <td><?=$fac['estado_sunat']?></td>
                                                <td><?=$fac['tipo_c']?></td>
                                                <td><?=$fac['id_c']?></td>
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
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

    <div class="modal fade" id="ventas-pdf-reporte" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Reporte de Ventas</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="pdf-generar-resporte-ventas">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Año</label>
                                <select name="anio"  class="form-control">
                                    <?php
                                    $anio = date("Y");
                                    for ($i=0;$i<10;$i++){
                                        echo "<option value='$anio'>$anio</option>";
                                        $anio--;
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mes</label>
                                <select name="mes" class="form-control">
                                    <?php
                                    $contador =1;
                                    $meses = array('ENERO','FEBRERO','MARZO','ABRIL','MAYO','JUNIO','JULIO','AGOSTO','SEPTIEMBRE' ,'OCTUBRE','NOVIEMBRE','DICIEMBRE');
                                    foreach($meses as $mes){
                                        echo "<option  ".($contador==date('m')?'selected':'')." value='".($contador<10?'0'.$contador:$contador)."'>$mes</option>";
                                        $contador++;
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3 text-center">
                                <button type="submit" class="btn btn-primary">Generar</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="ventas-text-reporte" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Txt Libro de Ventas</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="txt-generar-resporte-ventas">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Año</label>
                                <select name="anio"  class="form-control">
                                    <?php
                                    $anio = date("Y");
                                    for ($i=0;$i<10;$i++){
                                        echo "<option value='$anio'>$anio</option>";
                                        $anio--;
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mes</label>
                                <select name="mes" class="form-control">
                                    <?php
                                    $contador =1;
                                    $meses = array('ENERO','FEBRERO','MARZO','ABRIL','MAYO','JUNIO','JULIO','AGOSTO','SEPTIEMBRE' ,'OCTUBRE','NOVIEMBRE','DICIEMBRE');
                                    foreach($meses as $mes){
                                        echo "<option  ".($contador==date('m')?'selected':'')." value='".($contador<10?'0'.$contador:$contador)."'>$mes</option>";
                                        $contador++;
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3 text-center">
                                <button type="submit" class="btn btn-primary">Generar</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div id="content-vue">


        <div class="modal fade" id="modal-reg-fact" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Nuevo Registro</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group ">
                                    <div   style="width: 100%; height: 20px; border-bottom: 2px solid #869fba; text-align: left">
                                                  <span style="font-size: 16px; font-weight: bold ; background-color: #ffffff; padding: 0 5px;">
                                                    Datos de la Venta<!--Padding is optional-->
                                                  </span>

                                    </div>
                                </div>
                                <form @submit.prevent="registrarFac">
                                    <input ref="fromregven" type="submit" style="display: none">
                                    <div class="row">

                                        <div class="form-group col-md-6">
                                            <label>Tipo Doc.</label>
                                            <select @change="buscarSeriNumero" v-model="reg.tidoc" class="form-control" >
                                                <option value="1">Botela</option>
                                                <option value="2">Factura</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>Fecha</label>
                                            <input v-model="fecha" disabled type="date" value="<?=date('Y-m-d')?>" class="form-control" >
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label >Serie-Numero</label>
                                            <input v-model="s_n" disabled type="text" class="form-control" >
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Numero Documento</label>
                                            <div class="input-group">
                                                <input @keypress="onlyNumber" v-model="reg.documento" type="text" class="form-control">
                                                <div class="input-group-prepend">
                                                    <button type="button" @click="consultaRUC" class="btn btn-primary"><i class="fa fa-search"></i></button>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Nombre / Razon Social</label>
                                            <input v-model="reg.nombre" type="text" class="form-control" >
                                        </div>
                                        <div class="form-group col-md-12">
                                            <input v-model="reg.direcion" type="text" class="form-control" placeholder="Direccion">
                                        </div>
                                    </div>
                                </form>

                            </div>
                            <div class="col-md-12">
                                <div class="form-group ">
                                    <div   style="width: 100%; height: 20px; border-bottom: 2px solid #869fba; text-align: left">
                                                  <span style="font-size: 16px; font-weight: bold ; background-color: #ffffff; padding: 0 5px;">
                                                    Productos o Servicios<!--Padding is optional-->
                                                  </span>

                                    </div>
                                </div><form @submit.prevent="agregarProd">
                                <div class="row">

                                        <div class="form-group col-md-2">
                                            <label>cod. Sunat</label>
                                            <input v-model="prod.cod_sunat" type="text" class="form-control" >
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Nombre</label>
                                            <input v-model="prod.descrip" required type="text" class="form-control" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label>CNT</label>
                                            <input @keypress="onlyNumber" v-model="prod.cnt" required type="text" class="form-control" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label>Precio</label>
                                            <input @keypress="onlyNumber" v-model="prod.precio" required type="text" class="form-control" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label style="color: white">.</label>
                                            <button type="submit" class="btn btn-primary btn-sm form-control"><i class="fa fa-plus"></i> Agregar</button>
                                        </div>

                                </div></form>
                            </div>
                            <div class="col-md-12">
                                <table class="table table-sm table-bordered text-center">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Cod</th>
                                        <th>Descripcion</th>
                                        <th>CNT</th>
                                        <th>Precio</th>
                                        <th>Importe</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(item, index) in lista">
                                        <td>{{index+1}}</td>
                                        <td>{{item.cod_sunat}}</td>
                                        <td>{{item.descrip}}</td>
                                        <td>{{item.cnt}}</td>
                                        <td>{{item.precio}}</td>
                                        <td>{{calcular(item.precio,item.cnt)}}</td>
                                        <td><button @click="eliminarItem(index)" class="btn btn-danger btn-sm"><i class="fa fa-times"></i></button></td>
                                    </tr>
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th colspan="5" class="text-right">SUB. TOTAL</th>
                                        <th>{{subtotal}}</th>
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th colspan="5" class="text-right">IGV</th>
                                        <th>{{igv}}</th>
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th colspan="5" class="text-right">Total</th>
                                        <th>{{totalLista}}</th>
                                        <th></th>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button @click="$refs.fromregven.click()" type="button" class="btn btn-primary">Registrar</button>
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
<script>
    function downloadFile(filePath){
        var link=document.createElement('a');
        link.href = filePath;
        link.download = filePath.substr(filePath.lastIndexOf('/') + 1);
        link.click();
    }
    var temp

    $(document).ready(function() {

        $("#pdf-generar-resporte-ventas").submit(function(evt){
            evt.preventDefault();
            const anio = $("#pdf-generar-resporte-ventas").find("[name='anio']").val()
            var  mes = $("#pdf-generar-resporte-ventas").find("[name='mes']").val()
            mes = parseInt(mes+'')
            window.open(_URL+"/reporte/ventas/pdf/"+anio+(mes<10?'0'+mes:mes))
        })

        $("#txt-generar-resporte-ventas").submit(function(evt){
            evt.preventDefault();
            $("#loader-menor").show();
            _ajax("/ajs/generar/txt/ventareporte","POST",$(this).serialize(),
                function (resp) {
                    console.log(resp);
                    downloadFile(_URL+"/file/temp/"+resp.file)

                }
            )
        })

        $("#table-facturas").DataTable({
            "order": [[ 3, "desc" ]],
            columnDefs:[
                {
                    targets:5,
                    render:function (data, type, row, meta) {
                        var send = '';

                        if (data+''=='0'){
                            send = ' <i style="color: #007bff;"  class="btn-sendi btn fa-solid fa-paper-plane" data-fac="'+row[6]+'-'+row[7]+'"></i>';
                        }
                        return estadosT(data)+send
                    }
                },
                {
                    targets:7,
                    render:function (data, type, row, meta) {
                        return '<button data-fac="'+row[6]+'-'+row[7]+'" class="btn-file btn-sm btn btn-primary"><i class="fa fa-eye"></i></button>'
                    }
                },
                {
                    targets: 6,
                    render(data, type, row, meta){
                        if (row[5]==1){
                            return '<button data-fac="'+data+'-'+row[7]+'" class="btn-xml btn btn-sm btn-info"><i class="fas fa-file-code"></i></button> <button data-fac="'+data+'-'+row[7]+'" class="btn-zip btn btn-sm btn-warning"><i class="far fa-file-archive"></i></button>';
                        }else{
                            return '<button data-fac="'+data+'-'+row[7]+'" class="btn-xml btn btn-sm btn-info"><i class="fas fa-file-code"></i></button> '+'<i  class="btn-regen btn fa-solid fa-arrows-rotate" data-fac="'+row[6]+'-'+row[7]+'"></i>';
                        }

                    }
                }
            ]
        });

        $("#table-facturas").on("click",".btn-sendi", function(evt){
            console.log($(evt.currentTarget).data("fac"))
            $("#loader-menor").show()
            _ajax("/ajs/send/xml/facturacion/individual","POST",{fac:$(evt.currentTarget).data("fac")},
                function (resp) {
                    if(resp.res){
                        location.reload()
                    }else{
                        alertAdvertencia(resp.msg)
                    }
                }
            )
        })
        $("#table-facturas").on("click",".btn-regen", function(evt){
            console.log($(evt.currentTarget).data("fac"))
            $("#loader-menor").show()
            _ajax("/ajs/regenerar/xml/facturacion","POST",{fac:$(evt.currentTarget).data("fac")},
                function (resp) {
                    console.log(resp);
                }
            )
        })
        $("#table-facturas").on("click",".btn-file", function(evt){
            const fac = $(evt.currentTarget).attr("data-fac");
            console.log(fac);
            window.open(_URL+"/reporte/facturaboleta/"+fac)
        })

        $("#table-facturas").on("click",".btn-xml", function(evt){
            const fac = $(evt.currentTarget).attr("data-fac");
            console.log(fac);
            _ajax("/ajs/informacion/factura/files",
                "POST",{fac},
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        window.open(_URL+"/file/xml/"+resp.data.nombre_file+".xml");
                    }
                }
            );
        })
        $("#table-facturas").on("click",".btn-zip", function(evt){
            const fac = $(evt.currentTarget).attr("data-fac");
            console.log(fac);
            _ajax("/ajs/informacion/factura/files",
                "POST",{fac},
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        window.open(_URL+"/file/xml/R-"+resp.data.nombre_file+".zip");
                    }
                }
            );
        })

        const app =new Vue({
            el:'#content-vue',
            data:{
                fecha:"<?=date('Y-m-d')?>",
                s_n:'',
                igv:0,
                subtotal:0,
                total:0,
                reg:{
                    tidoc:'1',
                    documento:'',
                    nombre:'',
                    direcion:'',
                },
                lista:[],
                prod:{
                    cod_sunat:'',
                    descrip:'',
                    precio:'',
                    cnt:''
                },
            },
            mounted(){
                this.buscarSeriNumero();
            },
            computed:{
                totalLista(){
                    var total=0;
                    this.lista.forEach(function (elm) {
                        total+=elm.precio*elm.cnt;
                    })
                    this.igv=(total*0.18).toFixed(2)
                    this.subtotal=(total-this.igv).toFixed(2)
                    this.total=total;
                    return total.toFixed(2);
                }
            },
            methods: {
                registrarFac(){
                    var data={...this.reg}
                    data.documento=(data.documento+'').trim().length==0?'-':data.documento;
                    data.nombre=data.nombre.trim().length==0?'-':data.nombre;
                    data.direcion=data.direcion.trim().length==0?'-':data.direcion;
                    data.monto = this.total
                    data.lista=JSON.stringify(this.lista);
                    $("#loader-menor").show()
                    _ajax("/ajs/facturacion/register",
                        "POST",data,
                        function (resp) {
                            console.log(resp);
                            if (resp.res){
                                alertExito("Registrado")
                                    .then(function () {
                                        location.reload()
                                    })
                            }else{
                                alert("No se pudo Registrar")
                            }
                        }
                    )
                },
                consultaRUC(){

                    if (this.reg.documento.length==11){
                        $("#loader-menor").show()
                        _ajax("/ajs/consultas/ruc",
                            "POST",{doc:this.reg.documento},
                            function (resp) {
                                console.log(resp);
                                if(resp.res){
                                    app._data.reg.nombre=(resp.data.razon_social)
                                    app._data.reg.direcion=(resp.data.direccion)
                                }else{
                                    alertAdvertencia("Numero Documento no encontrado")
                                }
                            }
                        )
                    }else if (this.reg.documento.length==8){
                        $("#loader-menor").show()
                        _ajax("/ajs/consulta/doc/dni",
                            "POST",{doc:this.reg.documento},
                            function (resp) {
                                console.log(resp);
                                if(resp.res){
                                    app._data.reg.nombre=(resp.data.nombre)
                                    app._data.reg.direcion='';
                                }else{
                                    alertAdvertencia("Numero Documento no encontrado")
                                }
                            }
                        )
                    }

                },
                onlyNumber ($event) {
                    //console.log($event.keyCode); //keyCodes value
                    let keyCode = ($event.keyCode ? $event.keyCode : $event.which);
                    if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) { // 46 is dot
                        $event.preventDefault();
                    }
                },
                eliminarItem(index){
                    this.lista.splice(index,1)
                },
                calcular(prec,cnt){
                    return (prec*cnt).toFixed(2);
                },
                agregarProd(){

                    this.lista.push({...this.prod})
                    this.prod={
                        cod_sunat:'',
                        descrip:'',
                        precio:'',
                        cnt:''
                    }
                },
                buscarSeriNumero(){
                    var tido=this.reg.tidoc
                    _ajax("/ajs/facturacion/seriesnumeros",
                        "POST",{tido},
                        function (resp) {
                            console.log(resp);
                            app._data.s_n=resp.serie+"-"+resp.numero
                        }
                    )
                }
            }
        })

    })

    function estadosT(estado){
        switch (estado) {
            case "0":
                return '<span class="badge badge-warning">Espera</span>';
            case "1":
                return '<span class="badge badge-success">Enviado</span>';
            case "2":
                return '<span class="badge badge-info">Por Confirmar</span>';
            case "3":
                return '<span class="badge badge-warning">Rechazado</span>';
        }
    }

</script>
</body>
</html>
