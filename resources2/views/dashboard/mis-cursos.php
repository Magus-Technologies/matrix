
<?php

$conexion = (new Conexion())->getConexion();

$cursos = $conexion->query("select cc.estado as 'estado_c',  c.* from
compra_curso cc join cursos c on c.curso_id = cc.id_curso 
where cc.id_usuario='{$_SESSION['usuario-inv']}' and c.estado <> 2");

?>

<?php include "fragments/head-app.php"?>
<style>
    .box-curso-sel:hover{
        cursor: pointer;
        box-shadow: 2px 3px 17px 0px rgba(0,0,0,0.75);
        -webkit-box-shadow: 2px 3px 17px 0px rgba(0,0,0,0.75);
        -moz-box-shadow: 2px 3px 17px 0px rgba(0,0,0,0.75);
    }
</style>
</head>

<body>
<div class="app is-primary">
    <div class="layout">
        <!-- Header START -->
        <?php include "fragments/header.php"?>
        <!-- Header END -->

        <!-- Side Nav START -->
        <?php include "fragments/side-nav.php"?>
        <!-- Side Nav END -->

        <!-- Page Container START -->
        <div class="page-container">


            <!-- Content Wrapper START -->
            <div class="main-content">
                <div class="page-header no-gutters">
                    <div class="row align-items-md-center">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-5">
                                    <h3>Mis Cursos</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">

                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <div id="card-view">
                        <div class="row">
                            <?php
                            foreach ($cursos  as $curso){  ?>

                                <div class="col-md-3">
                                    <a href="javascript:miCursoSeleccion(<?=$curso['estado_c']?>,<?=$curso['curso_id']?>)">
                                        <div class="card box-curso-sel">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <div class="media">
                                                        <div class="avatar avatar-image rounded">
                                                            <img src="<?=URL::to('file/cursos/'.$curso['img'])?>" alt="">
                                                        </div>
                                                        <div class="m-l-10">
                                                            <h5 class="m-b-0"><?=$curso['nombre']?></h5>
                                                            <span class="text-muted font-size-13">31 Tasks</span>
                                                        </div>
                                                    </div>
                                                    <div class="dropdown dropdown-animated scale-left">

                                                    </div>
                                                </div>
                                                <p class="m-t-25" style="text-align: justify"><?=$curso['descripcion']?></p>
                                                <div class="m-t-30">
                                                    <div class="d-flex justify-content-between">
                                                        <span class="font-weight-semibold">Inicio: <?=Tools::formatoFechaVisualAbr($curso['incio'])?></span>
                                                    </div>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="font-weight-semibold">Modalidad: <?=$curso['modalidad']?></span>
                                                    </div>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="font-weight-semibold">Horario: <?=$curso['horario']?></span>
                                                    </div>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="font-weight-semibold">Duración: <?=$curso['duracion']?></span>
                                                    </div>
                                                </div>
                                                <div class="m-t-20">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <?php

                                                            if ($curso['estado_c']=='1'){
                                                                echo '<span class="badge badge-pill badge-cyan">Completo</span>';
                                                            }elseif ($curso['estado_c']=='2'){
                                                                echo '<span class="badge badge-pill badge-warning">Sin confirmar</span>';
                                                            }

                                                            ?>
                                                        </div>
                                                        <div>
                                                            <a class="m-r-5" href="javascript:void(0);" data-toggle="tooltip" title="Pamela Wanda">
                                                                <div class="avatar avatar-image avatar-sm">
                                                                    <img src="<?=URL::to('public/assets/images/favicons/favi1.png')?>" alt="">
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>

                                </div>
                                <?php
                            }
                            ?>


                        </div>
                    </div>
                </div>
            </div>
            <!-- Content Wrapper END -->

            <!-- Footer START -->
            <?php include 'fragments/footer.php'?>
            <!-- Footer END -->

        </div>
        <!-- Page Container END -->

        <!-- Search Start-->
        <div class="modal modal-left fade search" id="search-drawer">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header justify-content-between align-items-center">
                        <h5 class="modal-title">Search</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <i class="anticon anticon-close"></i>
                        </button>
                    </div>
                    <div class="modal-body scrollable">
                        <div class="input-affix">
                            <i class="prefix-icon anticon anticon-search"></i>
                            <input type="text" class="form-control" placeholder="Search">
                        </div>
                        <div class="m-t-30">
                            <h5 class="m-b-20">Files</h5>
                            <div class="d-flex m-b-30">
                                <div class="avatar avatar-cyan avatar-icon">
                                    <i class="anticon anticon-file-excel"></i>
                                </div>
                                <div class="m-l-15">
                                    <a href="javascript:void(0);" class="text-dark m-b-0 font-weight-semibold">Quater Report.exl</a>
                                    <p class="m-b-0 text-muted font-size-13">by Finance</p>
                                </div>
                            </div>
                            <div class="d-flex m-b-30">
                                <div class="avatar avatar-blue avatar-icon">
                                    <i class="anticon anticon-file-word"></i>
                                </div>
                                <div class="m-l-15">
                                    <a href="javascript:void(0);" class="text-dark m-b-0 font-weight-semibold">Documentaion.docx</a>
                                    <p class="m-b-0 text-muted font-size-13">by Developers</p>
                                </div>
                            </div>
                            <div class="d-flex m-b-30">
                                <div class="avatar avatar-purple avatar-icon">
                                    <i class="anticon anticon-file-text"></i>
                                </div>
                                <div class="m-l-15">
                                    <a href="javascript:void(0);" class="text-dark m-b-0 font-weight-semibold">Recipe.txt</a>
                                    <p class="m-b-0 text-muted font-size-13">by The Chef</p>
                                </div>
                            </div>
                            <div class="d-flex m-b-30">
                                <div class="avatar avatar-red avatar-icon">
                                    <i class="anticon anticon-file-pdf"></i>
                                </div>
                                <div class="m-l-15">
                                    <a href="javascript:void(0);" class="text-dark m-b-0 font-weight-semibold">Project Requirement.pdf</a>
                                    <p class="m-b-0 text-muted font-size-13">by Project Manager</p>
                                </div>
                            </div>
                        </div>
                        <div class="m-t-30">
                            <h5 class="m-b-20">Members</h5>
                            <div class="d-flex m-b-30">
                                <div class="avatar avatar-image">
                                    <img src="assets/images/avatars/thumb-1.jpg" alt="">
                                </div>
                                <div class="m-l-15">
                                    <a href="javascript:void(0);" class="text-dark m-b-0 font-weight-semibold">Erin Gonzales</a>
                                    <p class="m-b-0 text-muted font-size-13">UI/UX Designer</p>
                                </div>
                            </div>
                            <div class="d-flex m-b-30">
                                <div class="avatar avatar-image">
                                    <img src="assets/images/avatars/thumb-2.jpg" alt="">
                                </div>
                                <div class="m-l-15">
                                    <a href="javascript:void(0);" class="text-dark m-b-0 font-weight-semibold">Darryl Day</a>
                                    <p class="m-b-0 text-muted font-size-13">Software Engineer</p>
                                </div>
                            </div>
                            <div class="d-flex m-b-30">
                                <div class="avatar avatar-image">
                                    <img src="assets/images/avatars/thumb-3.jpg" alt="">
                                </div>
                                <div class="m-l-15">
                                    <a href="javascript:void(0);" class="text-dark m-b-0 font-weight-semibold">Marshall Nichols</a>
                                    <p class="m-b-0 text-muted font-size-13">Data Analyst</p>
                                </div>
                            </div>
                        </div>
                        <div class="m-t-30">
                            <h5 class="m-b-20">News</h5>
                            <div class="d-flex m-b-30">
                                <div class="avatar avatar-image">
                                    <img src="assets/images/others/img-1.jpg" alt="">
                                </div>
                                <div class="m-l-15">
                                    <a href="javascript:void(0);" class="text-dark m-b-0 font-weight-semibold">5 Best Handwriting Fonts</a>
                                    <p class="m-b-0 text-muted font-size-13">
                                        <i class="anticon anticon-clock-circle"></i>
                                        <span class="m-l-5">25 Nov 2018</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Search End-->

        <!-- Quick View START -->
        <div class="modal modal-right fade quick-view" id="quick-view">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header justify-content-between align-items-center">
                        <h5 class="modal-title">Theme Config</h5>
                    </div>
                    <div class="modal-body scrollable">
                        <div class="m-b-30">
                            <h5 class="m-b-0">Header Color</h5>
                            <p>Config header background color</p>
                            <div class="theme-configurator d-flex m-t-10">
                                <div class="radio">
                                    <input id="header-default" name="header-theme" type="radio" checked value="default">
                                    <label for="header-default"></label>
                                </div>
                                <div class="radio">
                                    <input id="header-primary" name="header-theme" type="radio" value="primary">
                                    <label for="header-primary"></label>
                                </div>
                                <div class="radio">
                                    <input id="header-success" name="header-theme" type="radio" value="success">
                                    <label for="header-success"></label>
                                </div>
                                <div class="radio">
                                    <input id="header-secondary" name="header-theme" type="radio" value="secondary">
                                    <label for="header-secondary"></label>
                                </div>
                                <div class="radio">
                                    <input id="header-danger" name="header-theme" type="radio" value="danger">
                                    <label for="header-danger"></label>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div>
                            <h5 class="m-b-0">Side Nav Dark</h5>
                            <p>Change Side Nav to dark</p>
                            <div class="switch d-inline">
                                <input type="checkbox" name="side-nav-theme-toogle" id="side-nav-theme-toogle">
                                <label for="side-nav-theme-toogle"></label>
                            </div>
                        </div>
                        <hr>
                        <div>
                            <h5 class="m-b-0">Folded Menu</h5>
                            <p>Toggle Folded Menu</p>
                            <div class="switch d-inline">
                                <input type="checkbox" name="side-nav-fold-toogle" id="side-nav-fold-toogle">
                                <label for="side-nav-fold-toogle"></label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Quick View END -->
    </div>
</div>


<?php include 'fragments/footer-app.php'?>
<script>
    function  miCursoSeleccion(std,curso){
        console.log(std);
        if (std==1){
            location.href = _URL+"/dashboard/curso/"+curso;
        }else{
            alertAdvertencia("Aun no se ha confirmado su compra ")
        }
    }
    $(document).ready(function() {

    })
</script>
</body>
</html>