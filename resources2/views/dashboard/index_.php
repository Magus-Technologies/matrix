
<?php include "fragments/head-app.php"?>
<?php
$sql = "SELECT * FROM archivos_operaciones where estado='1'";
$listaArchi = $conexion->query($sql);
?>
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
                <div hidden class="row">
                    <div class="col-md-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="media align-items-center">
                                    <div class="avatar avatar-icon avatar-lg avatar-blue">
                                        <i class="anticon anticon-dollar"></i>
                                    </div>
                                    <div class="m-l-15">
                                        <h2 class="m-b-0">$23,523</h2>
                                        <p class="m-b-0 text-muted">Profit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="media align-items-center">
                                    <div class="avatar avatar-icon avatar-lg avatar-cyan">
                                        <i class="anticon anticon-line-chart"></i>
                                    </div>
                                    <div class="m-l-15">
                                        <h2 class="m-b-0">+ 17.21%</h2>
                                        <p class="m-b-0 text-muted">Growth</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="media align-items-center">
                                    <div class="avatar avatar-icon avatar-lg avatar-gold">
                                        <i class="anticon anticon-profile"></i>
                                    </div>
                                    <div class="m-l-15">
                                        <h2 class="m-b-0">3,685</h2>
                                        <p class="m-b-0 text-muted">Orders</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="media align-items-center">
                                    <div class="avatar avatar-icon avatar-lg avatar-purple">
                                        <i class="anticon anticon-user"></i>
                                    </div>
                                    <div class="m-l-15">
                                        <h2 class="m-b-0">1,832</h2>
                                        <p class="m-b-0 text-muted">Customers</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5>Nuestras operaciones</h5>
                                </div>
                                <div class="m-t-50" style="height: 420px">
                                    <canvas style="max-height: 420px" class="chart" id="revenue-chart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5>Nuestra rentabilidad </h5>
                                </div>
                                <div class="m-t-50" style="height: 400px">
                                    <canvas style="max-height: 400px" class="chart" id="revenue-chart2"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5>Operaciones de compra y venta</h5>
                                </div>
                                <div class="m-t-50" style="height: 400px">
                                    <canvas style="max-height: 400px" class="chart" id="revenue-chart3"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>


                <div class="row">
                    <div class="col-md-12 col-lg-4"></div>
                    <div class="col-md-12 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="m-b-0">Archivos</h5>
                                    <div>
                                        <a href="javascript:void(0);" class="btn btn-sm btn-default"> </a>
                                    </div>
                                </div>
                                <div class="m-t-30">
                                    <?php
                                    foreach ($listaArchi as $archi){ ?>

                                        <div class="m-b-25">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="media align-items-center">
                                                    <div class="font-size-35">
                                                        <i class="<?=Tools::tipofile($archi['tipo'])?>"></i>
                                                    </div>
                                                    <div class="m-l-15">
                                                        <h6 class="m-b-0">
                                                            <a class="text-dark" href="javascript:void(0);"><?=$archi['titulo']?></a>
                                                        </h6>
                                                        <p class="text-muted m-b-0"><?=$archi['fecha']?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    ?>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div hidden class="col-md-12 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="m-b-0">Latest Upload</h5>
                                    <div>
                                        <a href="javascript:void(0);" class="btn btn-sm btn-default">View All</a>
                                    </div>
                                </div>
                                <div class="m-t-30">
                                    <div class="overflow-y-auto scrollable relative" style="height: 437px">
                                        <ul class="timeline p-t-10 p-l-10">
                                            <li class="timeline-item">
                                                <div class="timeline-item-head">
                                                    <div class="avatar avatar-text avatar-sm bg-primary">
                                                        <span>V</span>
                                                    </div>
                                                </div>
                                                <div class="timeline-item-content">
                                                    <div class="m-l-10">
                                                        <h5 class="m-b-5">Virgil Gonzales</h5>
                                                        <p class="m-b-0">
                                                            <span class="font-weight-semibold">Complete task </span>
                                                            <span class="m-l-5"> Prototype Design</span>
                                                        </p>
                                                        <span class="text-muted font-size-13">
                                                                <i class="anticon anticon-clock-circle"></i>
                                                                <span class="m-l-5">10:44 PM</span>
                                                            </span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="timeline-item">
                                                <div class="timeline-item-head">
                                                    <div class="avatar avatar-text avatar-sm bg-success">
                                                        <span>L</span>
                                                    </div>
                                                </div>
                                                <div class="timeline-item-content">
                                                    <div class="m-l-10">
                                                        <h5 class="m-b-5">Lilian Stone</h5>
                                                        <p class="m-b-0">
                                                            <span class="font-weight-semibold">Attached file </span>
                                                            <span class="m-l-5"> Mockup Zip</span>
                                                        </p>
                                                        <span class="text-muted font-size-13">
                                                                <i class="anticon anticon-clock-circle"></i>
                                                                <span class="m-l-5">8:34 PM</span>
                                                            </span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="timeline-item">
                                                <div class="timeline-item-head">
                                                    <div class="avatar avatar-text avatar-sm bg-warning">
                                                        <span>E</span>
                                                    </div>
                                                </div>
                                                <div class="timeline-item-content">
                                                    <div class="m-l-10">
                                                        <h5 class="m-b-5">Erin Gonzales</h5>
                                                        <p class="m-b-0">
                                                            <span class="font-weight-semibold">Commented  </span>
                                                            <span class="m-l-5"> 'This is not our work!'</span>
                                                        </p>
                                                        <span class="text-muted font-size-13">
                                                                <i class="anticon anticon-clock-circle"></i>
                                                                <span class="m-l-5">8:34 PM</span>
                                                            </span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="timeline-item">
                                                <div class="timeline-item-head">
                                                    <div class="avatar avatar-text avatar-sm bg-primary">
                                                        <span>R</span>
                                                    </div>
                                                </div>
                                                <div class="timeline-item-content">
                                                    <div class="m-l-10">
                                                        <h5 class="m-b-5">Riley Newman</h5>
                                                        <p class="m-b-0">
                                                            <span class="font-weight-semibold">Commented  </span>
                                                            <span class="m-l-5"> 'Hi, please done this before tommorow'</span>
                                                        </p>
                                                        <span class="text-muted font-size-13">
                                                                <i class="anticon anticon-clock-circle"></i>
                                                                <span class="m-l-5">8:34 PM</span>
                                                            </span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="timeline-item">
                                                <div class="timeline-item-head">
                                                    <div class="avatar avatar-text avatar-sm bg-danger">
                                                        <span>P</span>
                                                    </div>
                                                </div>
                                                <div class="timeline-item-content">
                                                    <div class="m-l-10">
                                                        <h5 class="m-b-5">Pamela Wanda</h5>
                                                        <p class="m-b-0">
                                                            <span class="font-weight-semibold">Removed  </span>
                                                            <span class="m-l-5"> a file</span>
                                                        </p>
                                                        <span class="text-muted font-size-13">
                                                                <i class="anticon anticon-clock-circle"></i>
                                                                <span class="m-l-5">8:34 PM</span>
                                                            </span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="timeline-item">
                                                <div class="timeline-item-head">
                                                    <div class="avatar avatar-text avatar-sm bg-secondary">
                                                        <span>M</span>
                                                    </div>
                                                </div>
                                                <div class="timeline-item-content">
                                                    <div class="m-l-10">
                                                        <h5 class="m-b-5">Marshall Nichols</h5>
                                                        <p class="m-b-0">
                                                            <span class="font-weight-semibold">Create   </span>
                                                            <span class="m-l-5"> this project</span>
                                                        </p>
                                                        <span class="text-muted font-size-13">
                                                                <i class="anticon anticon-clock-circle"></i>
                                                                <span class="m-l-5">5:21 PM</span>
                                                            </span>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div hidden class="col-md-12 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="m-b-0">Task</h5>
                                    <div>
                                        <a href="javascript:void(0);" class="btn btn-sm btn-default">View All</a>
                                    </div>
                                </div>
                            </div>
                            <div class="m-t-10">
                                <ul class="nav nav-tabs">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#tab-today">Today</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#tab-week">Week</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#tab-month">Month</a>
                                    </li>
                                </ul>
                                <div class="tab-content m-t-15">
                                    <div class="tab-pane card-body fade show active" id="tab-today">
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-today-1" type="checkbox">
                                                    <label for="task-today-1" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Define users and workflow</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">A cheeseburger is more than sandwich</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-today-2" type="checkbox" checked="">
                                                    <label for="task-today-2" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Schedule jobs</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">I'm gonna build me an airport</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-today-3" type="checkbox" checked="">
                                                    <label for="task-today-3" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Extend the data model</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">Let us wax poetic about cheeseburger</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-today-4" type="checkbox">
                                                    <label for="task-today-4" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Change interface</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">Efficiently unleash cross-media information</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-today-5" type="checkbox">
                                                    <label for="task-today-5" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Create databases</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">Here's the story of a man named Brady</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane card-body fade" id="tab-week">
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-week-1" type="checkbox">
                                                    <label for="task-week-1" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Verify connectivity</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">Bugger bag egg's old boy willy jolly</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-week-2" type="checkbox">
                                                    <label for="task-week-2" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Order console machines</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">Value proposition alpha crowdsource</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-week-3" type="checkbox" checked="">
                                                    <label for="task-week-3" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Customize Template</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">Do you see any Teletubbies in here</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-week-4" type="checkbox" checked="">
                                                    <label for="task-week-4" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Batch schedule</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">Trillion a very small stage in a vast</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-week-5" type="checkbox" checked="">
                                                    <label for="task-week-5" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Prepare implementation</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">Drop in axle roll-in rail slide</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane card-body fade" id="tab-month">
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-month-1" type="checkbox">
                                                    <label for="task-month-1" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Create user groups</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">Nipperkin run a rig ballast chase</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-month-2" type="checkbox" checked="">
                                                    <label for="task-month-2" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Design Wireframe</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">Value proposition alpha crowdsource</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-month-3" type="checkbox">
                                                    <label for="task-month-3" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Customize Template</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">I'll be sure to note that</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-month-4" type="checkbox">
                                                    <label for="task-month-4" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Management meeting</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">Hand-crafted exclusive finest</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-b-15">
                                            <div class="d-flex align-items-center">
                                                <div class="checkbox">
                                                    <input id="task-month-5" type="checkbox" checked="">
                                                    <label for="task-month-5" class="d-flex align-items-center">
                                                            <span class="inline-block m-l-10">
                                                                <span class="text-dark font-weight-semi-bold font-size-16">Extend data model</span>
                                                                <span class="m-b-0 text-muted font-size-13 d-block">European minnow priapumfish mosshead</span>
                                                            </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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

<script src="<?=URL::to('public/dashboard/assets/vendors/chartjs/Chart.min.js')?>"></script>

<script>
    $(document).ready(function() {

        function listarRentabilidad(){
            _ajax("/ajs/lista/rentabilidad/dash","POST",{},
                function (resp) {
                    var label=[];
                    var data=[];
                    resp.forEach((e,index)=>{
                        label.push(e.fecha)
                        data.push(e.numero)
                    })
                    new Chart(document.getElementById("revenue-chart"), {
                        type: 'line',
                        data: {
                            labels: label,
                            datasets: [{
                                data: data,
                                label: "Nuestras operaciones",
                                borderColor: "#58c450",
                                fill: false
                            }
                            ]
                        },
                        options: {
                            title: {
                                display: true,
                                text: ''
                            }
                        }
                    });
                }
            )
        }
        function listarOperacionCompVenta(){
            _ajax("/ajs/lista/opeven/dash","POST",{},
                function (resp) {
                    var label=[];
                    var data=[];
                    resp.forEach((e,index)=>{
                        label.push(e.fecha)
                        data.push(e.numero)
                    })
                    new Chart(document.getElementById("revenue-chart2"), {
                        type: 'line',
                        data: {
                            labels: label,
                            datasets: [{
                                data: data,
                                label: "Nuestra rentabilidad ",
                                borderColor: "#c45850",
                                fill: false
                            }
                            ]
                        },
                        options: {
                            title: {
                                display: true,
                                text: ''
                            }
                        }
                    });
                }
            )
        }
        function listarOperacionNu(){
            _ajax("/ajs/lista/operanu/dash","POST",{},
                function (resp) {
                    var label=[];
                    var data=[];
                    resp.forEach((e,index)=>{
                        label.push(e.fecha)
                        data.push(e.numero)
                    })

                    new Chart(document.getElementById("revenue-chart3"), {
                        type: 'line',
                        data: {
                            labels: label,
                            datasets: [{
                                data: data,
                                label: "Operaciones de compra y venta",
                                borderColor: "#0f35b7",
                                fill: false
                            }
                            ]
                        },
                        options: {
                            title: {
                                display: true,
                                text: ''
                            }
                        }
                    });
                }
            )
        }
        listarRentabilidad()
        listarOperacionCompVenta()
        listarOperacionNu()/**/




    })
</script>
</body>
</html>