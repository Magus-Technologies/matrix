<?php include('fragments/head-app.php') ?>

<?php
$conexion = (new Conexion())->getConexion();

$listaSus = $conexion->query("select * from suscripciones where estado =1")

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
                        <h1 class="m-0">Suscripciones</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li hidden class="breadcrumb-item"><a href="#">Usuarios</a></li>
                            <li class="breadcrumb-item active">Suscripciones</li>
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
                                        <h3 class="card-title">Lista de Suscripciones</h3>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <button data-toggle="modal" data-target="#modal-r-sus" type="button"
                                                class="btn btn-primary">
                                            <i class="fa fa-plus"></i> Agregar
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="table-suscrip" class="text-center table table-bordered table-hover table-sm">
                                    <thead>
                                    <tr>
                                        <th></th>
                                        <th>Nombre</th>
                                        <th>Sub Nom.</th>
                                        <th>Precio</th>
                                        <th>Periodo</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach ($listaSus as $sus) { ?>
                                        <tr>
                                            <td><?= $sus['suscripcion_id'] ?></td>
                                            <td><?= $sus['nombre'] ?></td>
                                            <td><?= $sus['sub_nombre'] ?></td>
                                            <td>S/ <?= $sus['precio'] ?></td>
                                            <td><?= Tools::periodoEscrito($sus['periodo']) ?></td>
                                            <td>
                                                <button data-item="<?= $sus['suscripcion_id'] ?>"
                                                        class="btn btn-info btn-sm btn-edt"><i class="fa fa-edit"></i>
                                                </button>
                                            </td>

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

<div id="cont-vue">
    <div class="modal fade" id="modal-r-sus" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nueva Suscripcion</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form @submit.prevent="registrar">


                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Nombre</label>
                            <input v-model="reg.nombre" required type="text" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Sub Nombre</label>
                            <input v-model="reg.subNombre" type="text" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Periodo</label>
                            <select v-model="reg.periodo" required class="form-control">
                                <option value="a">Anual</option>
                                <option value="m">Mensual</option>
                                <option value="d">Diario</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Precio</label>
                            <input v-model="reg.precio" required @keypress="onlyNumber" type="text" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label> </label>
                            <div>
                                <div class="card card-primary shadow">
                                    <div class="card-header">
                                        <h3 class="card-title">Contenido</h3>

                                        <div class="card-tools">
                                            <button @click="agregarItemR" type="button" class="btn btn-tool">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                        <!-- /.card-tools -->
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body" style="max-height: 230px;overflow: overlay;">

                                        <div v-for="(item,index) in reg.contenido">
                                            <div class="input-group mb-3">
                                                <input v-model="item.nombre" type="text" class="form-control" >
                                                <div class="input-group-prepend">
                                                    <button  type="button" @click="eliminarItemR(index)" class="btn btn-danger"><i class="fa fa-times" ></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.card-body -->
                                </div>
                            </div>
                        </div>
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
    <div class="modal fade" id="modal-e-sus" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Suscripcion</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form @submit.prevent="actualizar">


                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Nombre</label>
                            <input v-model="edt.nombre" required type="text" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Sub Nombre</label>
                            <input v-model="edt.subNombre" type="text" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Periodo</label>
                            <select v-model="edt.periodo" required class="form-control">
                                <option value="a">Anual</option>
                                <option value="m">Mensual</option>
                                <option value="d">Diario</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Precio</label>
                            <input v-model="edt.precio" required @keypress="onlyNumber" type="text" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label> </label>
                            <div>
                                <div class="card card-primary shadow">
                                    <div class="card-header">
                                        <h3 class="card-title">Contenido</h3>

                                        <div class="card-tools">
                                            <button @click="agregarItemE" type="button" class="btn btn-tool">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                        <!-- /.card-tools -->
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body" style="max-height: 230px;overflow: overlay;">

                                        <div v-for="(item,index) in edt.contenido">
                                            <div class="input-group mb-3">
                                                <input v-model="item.nombre" type="text" class="form-control" >
                                                <div class="input-group-prepend">
                                                    <button  type="button" @click="eliminarItemE(index)" class="btn btn-danger"><i class="fa fa-times" ></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.card-body -->
                                </div>
                            </div>
                        </div>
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

<!-- ./wrapper -->
<?php include 'fragments/footer-app.php' ?>
</body>
<script>
    $(document).ready(function () {
        $("#table-suscrip").dataTable();
        $("#table-suscrip").on("click",".btn-del", function(evt){
            var dato = $(evt.currentTarget).attr("data-item")
            _ajax("/ajs/suscripciones/del","POST",{dato},
                function (resp) {
                    console.log(resp);
                    if (resp.res){
                        alertExito("Eliminado")
                        .then(function(){
                            location.reload();
                        })
                    }else{
                        alertAdvertencia("alerta","No se pudo eliminar")
                    }
                }
            )
        })

        $("#table-suscrip").on("click",".btn-edt", function(evt){
            var dato = $(evt.currentTarget).attr("data-item")
            _ajax("/ajs/suscripciones/inf","POST",{dato},function (resp) {
                console.log(resp);
                if (resp.res){
                    $("#modal-e-sus").modal("show")
                    app.seterData(resp.data)
                }else{
                    alertAdvertencia("Alerta","No se encontro informacion")
                }
            })
        })

        const app = new Vue({
            el: "#cont-vue",
            data:{
                reg:{
                    nombre:"",
                    subNombre:"",
                    precio:"",
                    periodo:"",
                    contenido:[]
                },
                edt:{
                    susD:'',
                    nombre:"",
                    subNombre:"",
                    precio:"",
                    periodo:"",
                    contenido:[]
                }

            },
            methods:{
                actualizar(){
                    var data={...this.edt}
                    data.contenido = JSON.stringify(data.contenido);
                    _ajax("/ajs/suscripciones/edt","POST",data,function (resp) {
                        console.log(resp);
                        if (resp.res){
                            alertExito("Guardado")
                                .then(function () {
                                    location.reload();
                                })
                        }else{
                            alertAdvertencia("Alerta", "No se pudo guardar")
                        }
                    })
                },
                seterData(datos){
                    this.edt.susD=datos.suscripcion_id
                    this.edt.nombre=datos.nombre
                    this.edt.subNombre=datos.sub_nombre
                    this.edt.precio=datos.precio
                    this.edt.periodo=datos.periodo
                    this.edt.contenido=datos.detalles
                },
                registrar(){
                    var data={...this.reg}
                    data.contenido = JSON.stringify(data.contenido);
                    _ajax("/ajs/suscripciones/add","POST",data,function (resp) {
                        console.log(resp);
                        if (resp.res){
                            alertExito("Guardado")
                            .then(function () {
                                location.reload();
                            })
                        }else{
                            alertAdvertencia("Alerta", "No se pudo guardar")
                        }
                    })
                },
                agregarItemR(){
                    this.reg.contenido.push({nombre:''})
                },
                eliminarItemR(index){
                    this.reg.contenido.splice(index,1)
                },agregarItemE(){
                    this.edt.contenido.push({nombre:''})
                },
                eliminarItemE(index){
                    this.edt.contenido.splice(index,1)
                },
                onlyNumber ($event) {
                    //console.log($event.keyCode); //keyCodes value
                    let keyCode = ($event.keyCode ? $event.keyCode : $event.which);
                    if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) { // 46 is dot
                        $event.preventDefault();
                    }
                }
            }
        });
    })
</script>
</html>
