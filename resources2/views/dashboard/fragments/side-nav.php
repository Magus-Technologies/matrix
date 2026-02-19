<?php
$listaAseso = $conexion->query("select * from categoria_aseso");

?>
<div class="topnav">
    <div class="container-fluid">
        <nav class="navbar navbar-light navbar-expand-lg topnav-menu">

            <div class="collapse navbar-collapse" id="topnav-menu-content">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= URL::to('dashboard') ?>">
                            <i class="ti-home me-2"></i>Nuestras Operaciones
                        </a>
                    </li>
                    <li hidden class="nav-item">
                        <a class="nav-link" href="<?= URL::to('/dashboard/analisis/actualizado') ?>">
                            <i class="ti-home me-2"></i>Análisis Actualizado
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-asesoramientosab" role="button">
                            <i class="ti-bookmark-alt me-2"></i>Asesoramiento SAB
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-asesoramientosab">
                            <?php
                            foreach ($listaAseso as $aseso) {
                                $accesoss = json_decode($aseso['suslist']);
                                $isAcceso = false;
                                foreach ($accesoss as $assss) {
                                    if ($assss == $_SESSION['usuario-suscripcion']) {
                                        $isAcceso = true;
                                    }
                                }
                                if ($isAcceso) {
                                    echo '<a href="' . URL::to('dashboard/asesoramiento/' . $aseso['cat_id']) . '" class="dropdown-item">' . $aseso['categoria'] . '</a>';
                                } else {
                                    echo '<a href="' . URL::to('/dashboard/nosuscripcion') . '" class="dropdown-item">' . $aseso['categoria'] . '</a>';
                                }
                            }
                            ?>


                        </div>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-programassss" role="button">
                            <i class="ti-bookmark-alt me-2"></i>Programas
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-programassss">
                            <a href="<?= URL::to('dashboard/probasico') ?>" class="dropdown-item">Básico</a>
                            <a href="<?= URL::to('dashboard/prointermedio') ?>" class="dropdown-item">Intermedio</a>
                            <?php
                            if ($suscripActual == 4) { ?>
                                <a href="<?= URL::to('dashboard/proavanzado') ?>" class="dropdown-item">Avanzado</a>
                            <?php
                            } else { ?>
                                <a href="<?= URL::to('/dashboard/nosuscripcion') ?>" class="dropdown-item">Avanzado</a>
                            <?php
                            }
                            ?>

                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= URL::to('/dashboard/reuniones/exlusivas') ?>">
                            <i class="ti-home me-2"></i>Reuniones Exclusivas
                        </a>
                    </li>
                    <?php
                    if ($suscripActual == 4) { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= URL::to('/dashboard/asesoramientos/tributario') ?>">
                                <i class="ti-home me-2"></i>Asesoramiento Tributario
                            </a>
                        </li>
                    <?php
                    } else {   ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= URL::to('/dashboard/nosuscripcion') ?>">
                                <i class="ti-home me-2"></i>Asesoramiento Tributario
                            </a>
                        </li>
                    <?php
                    }
                    ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-analisisactualizado" role="button">
                            <i class="ti-bookmark-alt me-2"></i>Análisis actualizado
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-analisisactualizado">
                            <a href="<?= URL::to('dashboard/analisis/diaro') ?>" class="dropdown-item">Diarios</a>
                            <a href="<?= URL::to('dashboard/analisis/empresa') ?>" class="dropdown-item">Empresas</a>
                            <a href="<?= URL::to('dashboard/analisis/conyuntura') ?>" class="dropdown-item">Coyuntura</a>
                        </div>
                    </li>
                    <?php
                    if ($suscripActual > 1) { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= URL::to('/dashboard/material/formativo') ?>">
                                <i class="ti-home me-2"></i>Material Formativo
                            </a>
                        </li>
                    <?php
                    } else {  ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= URL::to('/dashboard/nosuscripcion') ?>">
                                <i class="ti-home me-2"></i>Material Formativo
                            </a>
                        </li>
                    <?php
                    }
                    if ($suscripActual > 1) { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= URL::to('/dashboard/grupos') ?>">
                                <i class="ti-home me-2"></i>Grupos
                            </a>
                        </li>
                    <?php
                    } else {  ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= URL::to('/dashboard/grupos') ?>">
                                <i class="ti-home me-2"></i>Comunidad
                            </a>
                        </li>
                    <?php
                    }
                    ?>
                    




                </ul>
            </div>
        </nav>
    </div>
</div>