<?php include "fragments/head-app.php"?>
<style>
    .car-box:hover{
        cursor: pointer;
        box-shadow: -1px 3px 27px 0px rgba(0,0,0,0.75);
        -webkit-box-shadow: -1px 3px 27px 0px rgba(0,0,0,0.75);
        -moz-box-shadow: -1px 3px 27px 0px rgba(0,0,0,0.75);
    }
</style>
</head>

<body data-topbar="dark" data-layout="horizontal" data-layout-size="boxed">
<div id="layout-wrapper">
    <!-- Header START -->
    <?php include "fragments/header2.php"?>
    <!-- Header END -->


    <div class="main-content">


        <div class="page-content">
            <div class="container-fluid">
                <div class="row">

                    <div class="col-12 text-center p-3 mb-5">
                        <h2>Bienvenido a la plataforma InValor</h2>
                        <p class="fs-5">Elija lo que deseas ver </p>
                    </div>



                    <div class="col-md-6">
                        <div class="card bg-primary car-box card-curso">
                            <div class="card-body">
                                <div class="text-center text-white py-4">
                                    <h5 class="mb-4 text-white-50 font-size-16">InValor</h5>
                                    <h1>Mis Cursos</h1>
                                    <p class="font-size-14 pt-1"></p>
                                    <p class="text-white-50 mb-0">Aquí encontraras los cursos que hayas comprado en Web de InValor</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-success car-box card-suscrip">
                            <div class="card-body">
                                <div class="text-center text-white py-4">
                                    <h5 class="mb-4 text-white-50 font-size-16">Club InValor</h5>
                                    <h1>Tu Suscripción</h1>
                                    <p class="font-size-14 pt-1"></p>
                                    <p class="text-white-50 mb-0">Aquí encontraras lo que te ofrecemos por tu suscripción  en Web de InValor.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>





            </div>
        </div>

        <?php include 'fragments/footer.php'?>
    </div>
</div>


<!-- Right bar overlay-->
<div class="rightbar-overlay"></div>


<?php include 'fragments/footer-app.php'?>

<script>

    $(document).ready(function() {

        $(".card-curso").click(function(){
            _ajax("/ajs/seter/dash/sel","POST",
                {odp:'curso'},
                function (resp) {
                    console.log(resp);
                    location.href=_URL+'/dashboard/miscursos'
                }
            )
        })
        $(".card-suscrip").click(function(){
            _ajax("/ajs/seter/dash/sel","POST",
                {odp:'suscrip'},
                function (resp) {
                    console.log(resp);
                    //location.href=_URL+'/dashboard'
                    if (resp.res){
                        location.href=_URL+'/dashboard'
                    }else{
                        alertAdvertencia(resp.msg)
                            .then(function () {
                                location.href=_URL+'/club'
                            })
                    }
                    //location.reload()
                }
            )
        })

    })

</script>

</body>
</html>