<?php
$conexion = (new Conexion())->getConexion();

$listaNotas = $conexion->query("select * from nota_electronica");
$listaTipoNotas = $conexion->query("select * from tipos_notas");

?>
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
                        <h1 class="m-0">Nota Creditos</h1>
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
                                        <h3>Notas de Creditos</h3>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button  data-toggle="modal" data-target="#modal-reg-nc" class="btn btn-primary">Agregar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div>
                                    <table id="tabala-notas-cred" class="text-center table table-bordered table-sm">
                                        <thead>
                                        <tr>
                                            <th>Serie Numero</th>
                                            <th>Cliente</th>
                                            <th>Relacionado</th>
                                            <th>Fecha</th>
                                            <th>Total</th>
                                            <th>Estado</th>
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        foreach ($listaNotas as $nota){ ?>
                                            <tr>
                                                <td><?=$nota['serie']?>-<?=$nota['numero']?></td>
                                                <td><?=$nota['nombre_rs']?></td>
                                                <td><?=$nota['sm_relacionado']?></td>
                                                <td><?=$nota['fecha']?></td>
                                                <td><?=$nota['monto']?></td>
                                                <td><?=$nota['estado_sunat']?></td>
                                                <td><?=$nota['nota_id']?></td>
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
    <!-- /.content-wrapper -->
    <?php include 'fragments/footer.php'?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>

<div id="content-vue">
    <div class="modal fade" id="modal-reg-nc" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo Nota De Credito</h5>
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
                                                    Datos de la Nota<!--Padding is optional-->
                                                  </span>

                                </div>
                            </div>
                            <form @submit.prevent="registrarFac">
                                <input ref="fromregven" type="submit" style="display: none">
                                <div class="row">

                                    <div class="form-group col-md-6">
                                        <label>Documento</label>
                                        <select @change="buscarSeriNumero" v-model="reg.tidoc" class="form-control" >
                                            <option value="3">NOTA DE CREDITO</option>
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
                                    <div class="form-group col-md-3">
                                        <label >Tipo Doc</label>
                                        <select @change="cambioTipoDocRela" v-model="reg.tidocR" class="form-control">
                                            <option value="1">Boleta</option>
                                            <option value="2">Factura</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label >Serie</label>
                                        <input v-model="serieR" disabled type="text" class="form-control" >
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label>Numero</label>
                                        <div class="input-group">
                                            <input @keypress="onlyNumber" v-model="numeroR" type="text" class="form-control">
                                            <div class="input-group-prepend">
                                                <button type="button" @click="buscarSerieNumeroRelacion" class="btn btn-primary"><i class="fa fa-search"></i></button>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="form-group col-md-5">
                                        <label>Motivo</label>
                                        <select v-model="reg.motivo" class="form-control">
                                            <?php
                                            foreach ($listaTipoNotas as $tiNo){
                                                echo "<option value='{$tiNo['codigo']}'>{$tiNo['nombre_motivo']}</option>";
                                                break;
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label >Numero Doc</label>
                                        <input v-model="reg.documento" disabled type="text" class="form-control" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label >Nombre / Razon social</label>
                                        <input v-model="reg.nombre" disabled type="text" class="form-control" >
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label >Direccion</label>
                                        <input v-model="reg.direcion" disabled type="text" class="form-control" >
                                    </div>
                                </div>
                            </form>

                        </div>
                        <div class="col-md-12">
                            <div class="form-group ">
                                <div   style="width: 100%; height: 20px; border-bottom: 2px solid #869fba; text-align: left">
                                                  <span style="font-size: 16px; font-weight: bold ; background-color: #ffffff; padding: 0 5px;">
                                                    Items<!--Padding is optional-->
                                                  </span>

                                </div>
                            </div><form @submit.prevent="agregarProd">
                                <div class="row">
                                    <div class="form-group col-md-6">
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
                                    <th>UND</th>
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
                                    <td>{{item.und}}</td>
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
<!-- ./wrapper -->
<?php include 'fragments/footer-app.php'?>

<script>
    $(document).ready(function () {

        $("#tabala-notas-cred").DataTable({
            "order": [[ 3, "desc" ]],
            columnDefs:[
                {
                    targets:5,
                    render:function (data) {
                        return estadosT(data)
                    }
                },
                {
                    targets: 6,
                    render(data, type, row, meta){
                        if (row[5]==1){
                            return '<button data-fac="'+data+'" class="btn-xml btn btn-sm btn-info"><i class="fas fa-file-code"></i></button> <button data-fac="'+data+'" class="btn-zip btn btn-sm btn-warning"><i class="far fa-file-archive"></i></button>';
                        }else{
                            return '<button data-fac="'+data+'" class="btn-xml btn btn-sm btn-info"><i class="fas fa-file-code"></i></button>';
                        }

                    }
                }
            ]
        })

        const app =new Vue({
            el:'#content-vue',
            data:{
                fecha:"<?=date('Y-m-d')?>",
                s_n:'',
                igv:0,
                subtotal:0,
                total:0,
                serieR:'',
                numeroR:'',
                reg:{
                    tidoc:'3',
                    tidocR:'',
                    documento:'',
                    nombre:'',
                    direcion:'',
                    motivo:'01',
                    tipo_c:'',
                    id_c:''
                },
                lista:[],
                prod:{
                    und:'NIU',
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
                buscarSerieNumeroRelacion(){
                    _ajax("/ajs/facturacion/consuta/relacionada",
                        "POST",{serie:this.serieR,numero:parseInt(this.numeroR+"")},
                        function (resp) {
                            console.log(resp);
                            if (resp.res){
                                app._data.reg.tipo=resp.data.tipo_c
                                app._data.reg.id_c=resp.data.id_c
                                app._data.reg.documento=resp.data.documento
                                app._data.reg.nombre=resp.data.nombre_rs
                                app._data.reg.direcion=resp.data.direccion
                                app._data.lista=resp.data.lista
                            }else{
                                alertAdvertencia("Documento no encontrado")
                            }
                        }
                    )
                },
                cambioTipoDocRela(){
                    if (this.reg.tidocR==1){
                        this.serieR='B001'
                    }else if (this.reg.tidocR==2){
                        this.serieR='F001'
                    }else{this.serieR=''}
                },
                registrarFac(){
                    var data={...this.reg}
                    data.monto = this.total
                    data.motivodes = 'Anulacion de la operacion'
                    data.sn_re = this.serieR+'-'+parseInt(this.numeroR)
                    data.lista=JSON.stringify(this.lista);
                    $("#loader-menor").show()
                    _ajax("/ajs/facturacion/register/nota/credito",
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
                        und:'NUI',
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
