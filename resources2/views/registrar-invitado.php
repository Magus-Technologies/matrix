<?php include('fragments/head-app.php') ?>

<?php

$conexion = (new Conexion())->getConexion();

$isLegal=false;

$result = $conexion->query("select * from usuarios where token_invitacion='$token' and estado ");

$usuarioTemp="";
$usuarioRTemp="";

if ($row = $result->fetch_assoc()){
    $isLegal = true;
    $usuarioTemp=$row['usuario_id'];
    $usuarioRTemp=$row['id_rol'];
}

$listaPais =$conexion->query("select * from pais");


?>
<style>
    .reasons__icon2r {
        position: absolute;
        top: 58px;
        bottom: -50px;
        left: 29px;
        width: 1px;
        content: "";
        background-color: var(--thm-primary);
    }
    .reasons__icon2{
        float:left;
        margin-right:20px;
        height: 58px;
        width: 58px;
        background-color: var(--thm-primary);
        border-radius: 50%;
        color: var(--thm-base);
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        /* position: absolute; */
        top: 0;
        left: 0;
        transition: all 500ms ease;
    }
    .reasons__icon3{
        float: left;
        margin-right: 20px;
        height: 58px;
        width: 58px;
        background-color: #4e4e4e;
        border-radius: 50%;
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        /* position: absolute; */
        top: 0;
        left: 0;
        transition: all 500ms ease;
        color: #4e4e4e;
    }


    input[type="text"],input[type="email"], input[type="password"], input[type="date"], select {
        width: 100%;
        height: 45px !important;
        padding-left: 30px;
        padding-right: 50px;
        font-size: 14px;
        font-weight: 500;
        color: var(--thm-gray);
        border: none;
        outline: none;
        display: block;
        margin-bottom: 10px;
        background-color: var(--thm-base);
        box-shadow: 0px 0px 30px 0px rgb(0 0 0 / 5%);
    }
    .reasons__list-box li:before {
        display: none!important;
        position: absolute;
        bottom: 0;
         left: 0px;
        right: 0;
        content: "";
        height: 0px;
        background-color: rgba(var(--thm-black-rgb), .1);
    }
</style>
</head>

<body>

<!-- style switcher -->


<div class="preloader">
    <div class="preloader__image"></div><!-- /.preloader__image -->
</div>

<?php
if ($isLegal){ ?>
<div class="page-wrapper">
    <div class="container" id="conten-vue">
        <div class="row" v-if="isredister">
            <div class="col-xl-12">
                <div class="two-section__right">
                    <div class="contact-expert">
                        <div class="contact-expert__top-title">
                            <h3 class="contact-expert__title">Registro por Invitacion</h3>
                            <span class="contact-expert__tagline">Complete su registro InValor</span>
                        </div>
                        <form class="contact-expert__form row" @submit.prevent="registrar">

                            <div class="col-md-6">
                                <div class="contact-expert__input">
                                    <label>Usuario</label>
                                    <input @keypress="noEspacio" v-model="dReg.usuario" required type="text" placeholder="" name="name">

                                </div>
                                <div class="contact-expert__input">
                                    <label>Nombres</label>
                                    <input v-model="dReg.nombre"  required type="text" placeholder=" " name="name">

                                </div>
                                <div class="contact-expert__input">
                                    <label>Apellidos</label>
                                    <input v-model="dReg.apellidos"  required type="text" placeholder=" " name="name">

                                </div>
                                <div class="contact-expert__input">
                                    <label>Email</label>
                                    <input v-model="dReg.email" required type="email" placeholder="" name="email">

                                </div>
                                <div class="contact-expert__input">
                                    <label>Numero Celular</label>
                                    <input @keypress="onlyNumber" v-model="dReg.cel" required type="text" placeholder="" name="phone">

                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="contact-expert__input">
                                    <label>Contraseña <i @click="showPass=!showPass" :class="showPass?'fa fa-eye-slash onclikEye':'fa fa-eye onclikEye'"></i></label>
                                    <input v-model="dReg.clave" required :type="showPass?'password':'text'" placeholder="" name="name">

                                </div>
                                <div class="contact-expert__input">
                                    <label>Confirmar Contraseña <i @click="showPass=!showPass" :class="showPass?'fa fa-eye-slash onclikEye':'fa fa-eye onclikEye'"></i></label>
                                    <input v-model="dReg.Cclave" required :type="showPass?'password':'text'" placeholder="" name="name">

                                </div>
                                <div class="contact-expert__input">
                                    <label>Fecha Nacimiento</label>
                                    <input v-model="dReg.naci" required type="date" placeholder="Fecha Nacimiento" name="fecha-n">

                                </div>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="contact-expert__input col-md-6">
                                            <label>País de residencia:</label>
                                            <select v-model="dReg.reciPa" required>
                                                <?php
                                                foreach ($listaPais as $pais){
                                                    echo "<option value='{$pais['pais_id']}'>{$pais['nombre_es']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="contact-expert__input col-md-6">
                                            <label>Ciudad de Residencia</label>
                                            <input v-model="dReg.reciCiu" required type="text" placeholder="" name="name">

                                        </div>
                                    </div>
                                </div>
                                <div class="contact-expert__input">
                                    <label>
                                        <input v-model="dReg.ter_con" required type="checkbox"> Acepto <a style="color:#2307bf" href="javascript:$('#modal-terminos-condi').modal('show')">términos y
                                            condiciones</a>
                                    </label>
                                    <label>
                                        <input v-model="dReg.prote" required type="checkbox"> Acepto <a style="color:#2307bf" href="javascript:$('#modal-proteccion-datos').modal('show')">Protección de
                                            Datos</a>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-12 text-center">
                                <button style="font-size: 28px;" class="btn btn-primary">Registrarse</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-terminos-condi" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Términos y Condiciones</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div style="overflow: auto;max-height: 361px;">
                    <p> <?=$empresa['terminos_condiciones']?>
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-proteccion-datos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Protección de Datos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div style="overflow: auto;max-height: 361px;">
                    <p>
                        <?=$empresa['proteccion_datos']?>
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<?php include "fragments/footer-app.php" ?>

<script>
    $(document).ready(function() {
        const app = new Vue({
            el:"#conten-vue",
            data: {
                showPass:true,
                isredister:true,
                dReg:{
                    usuarioR:'<?=$usuarioRTemp?>',
                    usuarioI:'<?=$usuarioTemp?>',
                    usuario:'',
                    cuen_serv:'',
                    nombre:'',
                    apellidos:'',
                    email:'',
                    cel:'',
                    clave:'',
                    Cclave:'',
                    naci:'',
                    reciPa:'179',
                    reciCiu:'',
                    profe:'',
                    ter_con:false,
                    prote:false,
                },
                listaPreg:[],
                position:0,
                rtespppp:''

            },
            methods: {

                noEspacio ($event) {
                    //console.log($event.keyCode); //keyCodes value
                    let keyCode = ($event.keyCode ? $event.keyCode : $event.which);
                    if (keyCode == 32) { // 46 is dot
                        $event.preventDefault();
                    }
                    //console.log(keyCode);
                },
                onlyNumber ($event) {
                    //console.log($event.keyCode); //keyCodes value
                    let keyCode = ($event.keyCode ? $event.keyCode : $event.which);
                    if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) { // 46 is dot
                        $event.preventDefault();
                    }
                },
                registrar(){
                    var tempRg={...this.dReg}
                    tempRg.ter_con=tempRg.ter_con?1:0;
                    tempRg.prote=tempRg.prote?1:0;
                    if (tempRg.clave==tempRg.Cclave){
                        _ajax("ajs/usuario/register/invitado",
                            "POST",
                            tempRg,
                            function (resp) {
                                console.log(resp);
                                if (resp.res){
                                    alertExito("Completado")
                                        .then(function () {
                                            location.href=_URL
                                        })
                                }else{
                                    alertAdvertencia("No se pudo registrarse")
                                }
                            }
                        )
                    }else{
                        alertAdvertencia("La contraseña no coincide con la confirmación")
                    }



                }
            },
            computed:{

            }
        })


    })
</script>
</body>
    </html>

    <?php
}else{ ?>

        <div class="page-wrapper">
            <div class="container"  >
                <div class="row"  >
                    <div class="col-xl-12">
                        <div class="two-section__right">
                            <div class="contact-expert">
                                <div class="contact-expert__top-title">
                                    <h3 class="contact-expert__title">Token No Valido</h3>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include "fragments/footer-app.php" ?>

        </body>
        </html>

    <?php
}
?>

