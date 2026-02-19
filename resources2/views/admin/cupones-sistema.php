<?php include('fragments/head-app.php')?>

<?php
$lista = $conexion->query("select cu.*,
       concat(pc.nombres,' ',pc.apellidos) creado_c,concat(pu.nombres,' ',pu.apellidos) creado_u from cupones cu
            left join usuarios uc on cu.id_creado = uc.usuario_id
            LEFT join personas pc on uc.id_persona = pc.persona_id
            left join usuarios uu on cu.id_usado = uu.usuario_id
            LEFT join personas pu on uu.id_persona = pu.persona_id
");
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
                        <h1 class="m-0">Cupones</h1>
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
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h3 class="">Lista de Cupones</h3>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button  data-toggle="modal" data-target="#modal-crear-cupon" class="btn btn-primary">Agregar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="tabla-cupones" class="text-center table-sm table table-bordered">
                                    <thead>
                                    <tr>
                                        <th></th>
                                        <th>Cupon</th>
                                        <th>Creado</th>
                                        <th>Por</th>
                                        <th>Modo</th>
                                        <th>Usado</th>
                                        <th>Monto</th>
                                        <th>estado</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach ($lista as $item){ ?>
                                        <tr>
                                            <td><?=$item['cupon_id']?></td>
                                            <td><?=$item['cupon']?></td>
                                            <td><?=$item['fecha_c']?></td>
                                            <td><?=$item['creado_c']?></td>
                                            <td><?=$item['tipo_uso']==1?'Un Solo Uso':'Multiples Usos' ?>   </td>
                                            <td></td>
                                            <td><?=$item['tipo']=='m'?'S/ '.$item['monto']:'% '.$item['monto']?></td>
                                            <td><?=$item['estado']?></td>
                                            <td><?=$item['cupon_id']?></td>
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

    <!-- Modal -->
    <div id="conten-vue">
        <div class="modal fade" id="modal-crear-cupon" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Nuevo Cupon</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form @submit.prevent="guardarCupon">
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Cupon</label>
                                <div class="input-group mb-3">
                                    <input required v-model="reg.cupon" type="text" class="form-control" >
                                    <div class="input-group-append">
                                        <button type="button" @click="generarCupon" class="btn btn-primary">Generar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Tipo Descuento</label>
                                <select required v-model="reg.tipo" class="form-control">
                                    <option value="p">Porcentual</option>
                                    <option value="m">Monto Fijo</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Monto</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-append">
                                        <span class="input-group-text">{{tipoM}} </span>
                                    </div>
                                    <input required @keypress="onlyNumber" v-model="reg.monto" type="text" class="form-control">

                                </div>
                            </div>
                            <div class="form-group">
                                <label>Modalidad</label>
                                <select v-model="reg.modo" class="form-control">
                                    <option value="1">Un Solo Uso</option>
                                    <option value="2">Multiples Usos</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </form>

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
    function estados(estado) {
        switch (estado+"") {
            case "1":
                return '<span class="badge badge-success">Activo</span>';
            case "2":
                return '<span class="badge badge-warning">Usado</span>';
            case "3":
                return '<span class="badge badge-danger">Suspendido</span>';
        }
    }
    function eliminarCupon(cupon){
        _ajax("/ajs/cupon/eliminar","POST",
            {cupon},
            function (resp) {
                location.reload()
            }
        )
    }
    $(document).ready(function() {
        $("#tabla-cupones").DataTable({
            order: [[0, 'desc']],
            columnDefs:[
                {
                    targets:7,
                    render(data){
                        return estados(data)
                    }
                },
                {
                    targets:8,
                    render(data,tipo,row){
                        if (row[7]=='1'){
                            return '<button onclick="eliminarCupon('+data+')" class="btn btn-danger btn-sm"><i class="fa fa-times"></i></button>';
                        }
                        return ''
                    }
                }
            ]
        })
        const app = new Vue({
            el:"#conten-vue",
            data:{
                reg:{
                    cupon:'',
                    tipo:'',
                    modo:"1",
                    monto:''
                }
            },
            methods:{
                guardarCupon(){
                    const data ={...this.reg}
                    _ajax("/ajs/cupon/Guardar","POST",
                        data,
                        function (resp) {
                            location.reload()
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
                generarCupon(){
                    _ajax("/ajs/cupon/generardor","POST",
                        {},
                        function (resp) {
                            //console.log(resp);
                            app._data.reg.cupon = resp.cupon
                        }
                    )
                }
            },
            computed:{
                tipoM(){
                    if (this.reg.tipo=='p'){
                        return  '%'
                    }else if (this.reg.tipo=='m'){
                        return  'S/. '
                    }else{return '';}
                }
            }
        })
    })
</script>
</body>
</html>
