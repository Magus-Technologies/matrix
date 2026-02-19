<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <title>Facturacion | Multi Empresa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description">
    <meta content="Themesbrand" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?=URL::to('public/assets/images/favicon.ico')?>">

    <!-- Bootstrap Css -->
    <link href="<?=URL::to('public/assets/css/bootstrap.min.css')?>" id="bootstrap-style" rel="stylesheet" type="text/css">
    <!-- Icons Css -->
    <link href="<?=URL::to('public/assets/css/icons.min.css')?>" rel="stylesheet" type="text/css">
    <!-- App Css-->
    <link href="<?=URL::to('public/assets/css/app.min.css')?>" id="app-style" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="<?=URL::to('public/plugin/sweetalert2/sweetalert2.min.css')?>">
    <script>
        const _URL='<?=URL::base()?>';
    </script>
    <style>
        a{
            color:#02a499
        }
    </style>

</head>

<body class="account-pages">
<!-- Begin page -->
<div class="accountbg" style="background: url('<?=URL::to('public/assets/images/lbt.jpg')?>');background-size: cover;background-position: center;"></div>

<div class="wrapper-page account-page-full"  style="background: black">

    <div class="card shadow-none" style="background: black">
        <div class="card-block">

            <div class="account-box">

                <div class="card-box shadow-none p-4">
                    <div class="p-2" style="color: white">
                        <div class="text-center mt-4">
                            <a href="javascript:void(0)"><img style="max-width: 100%;" src="<?=URL::to('public/img/logo.png')?>" alt="logo"></a>
                        </div>

                        <h4 class="font-size-18 mt-5 text-center">Bienvenido de nuevo !</h4>
                        <p class="text-muted text-center">Inicie sesión para continuar </p>
                        <h4 class="font-size-18  text-center">Facturacion Electronica</h4>
                        <form class="mt-4">

                            <div class="mb-3">
                                <label class="form-label" for="username">Usuario, Email</label>
                                <input required name="user" type="text" class="form-control" id="username" placeholder="">
                            </div>


                            <div class="mb-3">
                                <label class="form-label" for="userpassword">Contraseña</label>
                                <input required name="clave" type="password" class="form-control" id="userpassword" placeholder="">
                            </div>

                            <div class="mb-3 row">
                                <div class="col-sm-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="customControlInline">
                                        <label class="form-check-label" for="customControlInline">Recordarme</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 text-end">
                                    <button class="btn btn-success w-md waves-effect waves-light" type="submit">Ingresar</button>
                                </div>
                            </div>

                            <div class="mb-3 mt-2 mb-0 row">
                                <div class="col-12 mt-3">
                                    <a href="pages-recoverpw-2.html"><i class="mdi mdi-lock"></i> ¿Olvidastes tu contraseña?</a>
                                </div>
                            </div>

                        </form>

                        <div class="mt-5 pt-4 text-center">
                            <p hidden>Regístrate ? <a href="pages-register-2.html" class="fw-medium text-primary"> Signup now </a> </p>
                            <p>© <script>document.write(new Date().getFullYear())</script> <b> <br> <a href="" target="_blank"></a></b></p><p></p>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

</div>



<!-- JAVASCRIPT -->
<script src="<?=URL::to('public/assets/libs/jquery/jquery.min.js')?>"></script>
<script src="<?=URL::to('public/assets/libs/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
<script src="<?=URL::to('public/assets/libs/metismenu/metisMenu.min.js')?>"></script>
<script src="<?=URL::to('public/assets/libs/simplebar/simplebar.min.js')?>"></script>
<script src="<?=URL::to('public/assets/libs/node-waves/waves.min.js')?>"></script>
<script src="<?=URL::to('public/assets/js/app.js')?>"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>

</body>
<script>
    $(document).ready(function(){
        $("form").submit(function (evt){
            evt.preventDefault();
            $.ajax({
                type: "POST",
                url: _URL+"/login",
                data:  $("form").serialize(),
                success: function (resp) {
                    console.log(resp);
                    resp=JSON.parse(resp);
                    if (resp.res){
                        location.href=_URL
                    }else{
                        Swal.fire({icon: 'warning',
                            title: resp.msg})
                    }
                }
            });
        });
    })
</script>

</html>
