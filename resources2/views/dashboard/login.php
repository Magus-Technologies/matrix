<?php include "fragments/head-app.php"?>
</head>

<body>

<div class="home-btn d-none d-sm-block">

</div>
<div class="account-pages my-5 pt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-4">
                <div class="card overflow-hidden">
                    <div class="" style="background-color:#00408c">
                        <div class="text-primary text-center p-4">
                            <h5 class="text-white font-size-20">Iniciar sesión</h5>
                            <p class="text-white-50">Sign in to continue to Veltrix.</p>
                            <a href="index.html" class="logo logo-admin">
                                <img src="http://invalor.pe/public/assets/images/favicons/favi1.png" alt="logo" style="max-width: 70%;">
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="p-3">
                            <form  id="login-modal" class="mt-4" >

                                <div class="mb-3">
                                    <label class="form-label" >Usuario o Email:</label>
                                    <input name="username" type="text" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Contraseña:</label>
                                    <input name="password" type="password" class="form-control">
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-sm-6">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="customControlInline">
                                            <label class="form-check-label" for="customControlInline">Recuérdame</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 text-end">
                                        <button class="btn btn-primary w-md waves-effect waves-light" type="submit">Iniciar sesión</button>
                                    </div>
                                </div>

                                <div class="mt-2 mb-0 row">
                                    <div class="col-12 mt-4">
                                        <a href="javascript:irLostPassM()"><i class="mdi mdi-lock"></i> ¿Olvidaste tu contraseña?</a>
                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>

                <div class="mt-5 text-center">
                    <p>Don't have an account ? <a href="pages-register.html" class="fw-medium text-primary"> Signup now </a> </p>
                    <p class="mb-0">© <script>document.write(new Date().getFullYear())</script> InValor<span class="d-none d-sm-inline-block"> - desarrollado por   <a href="https://magustechnologies.com/" target="_blank">MagusTechnologies</a></span></p>
                </div>


            </div>
        </div>
    </div>
</div>

<div hidden class="app">
    <div class="container-fluid">
        <div class="d-flex full-height p-v-15 flex-column justify-content-between">
            <div class="d-none d-md-flex p-h-40">
                <img style="max-width: 68%;" src="<?=URL::to('public/img/'.$empresa['logo'])?>" alt="">
            </div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="m-t-20">Iniciar sesión</h2>
                                <p class="m-b-30">Ingrese su credencial para obtener acceso</p>
                                <form   id="login-modal" class="login-modal">
                                    <div class="form-group">
                                        <label class="font-weight-semibold" for="username">Usuario:</label>
                                        <div class="input-affix">
                                            <i class="prefix-icon anticon anticon-user"></i>
                                            <input name="username" type="text" class="form-control" id="username" placeholder="username">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="font-weight-semibold" for="password">Contraseña:</label>
                                        <a class="float-right font-size-13 text-muted" href="javascript:irLostPassM()">¿Contraseña olvidada?</a>
                                        <div class="input-affix m-b-10">
                                            <i class="prefix-icon anticon anticon-lock"></i>
                                            <input name="password" type="password" class="form-control" id="password" placeholder="Password">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="d-flex align-items-center justify-content-between">
                                                <span class="font-size-13 text-muted">
                                                    ¿No tienes una cuenta?
                                                    <a class="small" href="<?=URL::to('registrar')?>"> Regístrate</a>
                                                </span>
                                            <button type="submit" class="btn btn-primary">Ingresar</button>
                                        </div>
                                    </div>
                                </form>
                                <form style="display: none"  id="lost-pass-modal" class="lost-pass-modal">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="email" placeholder="Email......" required="required">
                                    </div>

                                    <div class="form-group pt-2">
                                        <button type="submit" class="btn btn-primary btn-lg btn-block login-btn form-control">Continuar</button>
                                        <a class="btn btn-success lost-pass-modal" style="color:white;display: none" href="javascript:irLoginM()"><i class="fa fa-arrow-circle-left"></i> Regresar</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="offset-md-1 col-md-6 d-none d-md-block">
                        <img class="img-fluid" src="<?=URL::to('public/dashboard/assets/images/others/login-2.png')?>" alt="">
                    </div>
                </div>
            </div>
            <div class="d-none d-md-flex  p-h-40 justify-content-between">
                <span class="">© <?=date('Y')?> <a target="_blank" href="https://magustechnologies.com/">MagusTechnologies</a></span>
                <ul class="list-inline">
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    _URL='<?=URL::to('/')?>';
</script>
<?php include 'fragments/footer-app.php'?>
<script src="<?=URL::to('public/js/main.js')?>"></script>
</body>
</html>