<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= URL::to('admin') ?>" class="brand-link">
        <img src="<?= URL::to('public/assets/images/favicons/favi1.png') ?>" alt="AdminLTE Logo" class="brand-image  " style="opacity: .8">
        <span class="brand-text font-weight-light">In Valor</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= URL::to('file/usuarios/' . $usuarios['img']) ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="javascript:void(0)" class="d-block"><?= $_SESSION['userName-inv'] ?></a>
            </div>
        </div>


        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <?php
            if ($_SESSION['usuario_rol'] == 2) {  ?>
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <!-- Add icons to the links using the .nav-icon class
                         with font-awesome or any other icon font library -->
                    <li class="nav-item">
                        <a href="<?= URL::to('admin') ?>" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>
                                Dashboard
                            </p>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Usuarios
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/usuarios') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Lista Usuarios</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/perfil/invercion/cliente') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Perfil Inversionista</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li hidden class="nav-item">
                        <a href="<?= URL::to('/admin/multimedia') ?>" class="nav-link">
                            <i class="nav-icon fas fa-file"></i>
                            <p>
                                Multimedia
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/asesoramiento') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Asesoramiento
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/nuestrasoperaciones') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Nuestras operaciones
                            </p>
                        </a>
                    </li>
                    <li hidden class="nav-item">
                        <a href="<?= URL::to('/admin/analisisactualizado') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Analisis Actualizado
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/promos') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Promociones
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-copy"></i>
                            <p>
                                Programas
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/programabasico') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Programa Basico</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/programaintermedio') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Programa Intermedio</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/programaavanzado') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Programa Avanzado</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-copy"></i>
                            <p>
                                Cursos
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/cursos/categorias') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Categorias</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('admin/cursos') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Listas Cursos</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/cursos/compras') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Compras</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/cursos/brochure') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Brochure B.D.</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-gift"></i>
                            <p>
                                Suscripciones
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= URL::to('admin/suscripciones') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Listas Suscripciones</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/suscripciones/suscrito') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Suscritos</p>
                                </a>
                            </li>
                        </ul>
                    </li>



                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-copy"></i>
                            <p>
                                Analisis Actualizados
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/reporte/diario') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Reportes Diarios</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/reporte/empresa') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Reportes Empresas</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/reporte/coyunturas') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Reportes Coyuntura</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/material/formativo') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Material Formativo
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/reuniones/exclusivas') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Reuniones exclusivas
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/cupones') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Cupones
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-copy"></i>
                            <p>
                                Sitio Web
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/testimonios') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Testimonios</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/blogs') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Articulos</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/eventos') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Eventos</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/notasprensa') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Notas de Presa</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/resmponsabilidad') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Responsabilidad Social</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/website/banner') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Banner o Slider</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/configuracion/masweb') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Videos o mas</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/edt/inicio') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Editar Inicio</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/nosotro/edt') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Editar Nosotros</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file"></i>
                            <p>
                                Facturacion
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= URL::to('admin/facturacion') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Facturas Boletas</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/nota/credito') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Nota Credito</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/correos') ?>" class="nav-link">
                            <i class="nav-icon fa fa-envelope"></i>
                            <p>
                                Correos
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/grupos') ?>" class="nav-link">
                            <i class="nav-icon fa fa-users"></i>
                            <p>
                                Grupos
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/configuracion') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Configuracion Principal
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/perfil') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Mi perfil
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a onclick="localStorage.removeItem('_token')" href="<?= URL::to('/cerrar/session') ?>" class="nav-link">
                            <i class="nav-icon fa fa-arrow-circle-left"></i>
                            <p>
                                Cerrar Session
                            </p>
                        </a>
                    </li>


                </ul>

            <?php
            }
            ?>

            <?php
            if ($_SESSION['usuario_rol'] == 3) {  ?>
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <!-- Add icons to the links using the .nav-icon class
                         with font-awesome or any other icon font library -->
                    <li class="nav-item">
                        <a href="<?= URL::to('admin') ?>" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>
                                Dashboard
                            </p>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a href="<?= URL::to('admin/usuarios') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Usuarios
                            </p>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-copy"></i>
                            <p>
                                Cursos
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/cursos/compras') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Compras</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-gift"></i>
                            <p>
                                Suscripciones
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/suscripciones/suscrito') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Suscritos</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/cupones') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Cupones
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/promos') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Promociones
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-copy"></i>
                            <p>
                                Sitio Web
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/blogs') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Articulos</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/eventos') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Eventos</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/notasprensa') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Notas de Presa</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/resmponsabilidad') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Responsabilidad Social</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file"></i>
                            <p>
                                Facturacion
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= URL::to('admin/facturacion') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Facturas Boletas</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/nota/credito') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Nota Credito</p>
                                </a>
                            </li>
                        </ul>
                    </li>



                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/perfil') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Mi perfil
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a onclick="localStorage.removeItem('_token')" href="<?= URL::to('/cerrar/session') ?>" class="nav-link">
                            <i class="nav-icon fa fa-arrow-circle-left"></i>
                            <p>
                                Cerrar Session
                            </p>
                        </a>
                    </li>


                </ul>

            <?php
            }
            ?>

            <?php
            if ($_SESSION['usuario_rol'] == 4) {  ?>
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <!-- Add icons to the links using the .nav-icon class
                         with font-awesome or any other icon font library -->
                    <li class="nav-item">
                        <a href="<?= URL::to('admin') ?>" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>
                                Dashboard
                            </p>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/nuestrasoperaciones') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Nuestras operaciones
                            </p>
                        </a>
                    </li>
                    <li hidden class="nav-item">
                        <a href="<?= URL::to('/admin/analisisactualizado') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Analisis Actualizado
                            </p>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/material/formativo') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Material Formativo
                            </p>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/perfil') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Mi perfil
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a onclick="localStorage.removeItem('_token')" href="<?= URL::to('/cerrar/session') ?>" class="nav-link">
                            <i class="nav-icon fa fa-arrow-circle-left"></i>
                            <p>
                                Cerrar Session
                            </p>
                        </a>
                    </li>


                </ul>

            <?php
            }
            ?>

            <?php
            if ($_SESSION['usuario_rol'] == 5) {  ?>
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <!-- Add icons to the links using the .nav-icon class
                         with font-awesome or any other icon font library -->
                    <li class="nav-item">
                        <a href="<?= URL::to('admin') ?>" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>
                                Dashboard
                            </p>
                        </a>
                    </li>





                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file"></i>
                            <p>
                                Facturacion
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= URL::to('admin/facturacion') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Facturas Boletas</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= URL::to('/admin/nota/credito') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Nota Credito</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/configuracion') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Configuracion Principal
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= URL::to('/admin/perfil') ?>" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Mi perfil
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a onclick="localStorage.removeItem('_token')" href="<?= URL::to('/cerrar/session') ?>" class="nav-link">
                            <i class="nav-icon fa fa-arrow-circle-left"></i>
                            <p>
                                Cerrar Session
                            </p>
                        </a>
                    </li>


                </ul>

            <?php
            }

            if ($_SESSION['usuario_rol'] == 6){  ?>

            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                     with font-awesome or any other icon font library -->
                <li class="nav-item">
                    <a href="<?= URL::to('admin') ?>" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= URL::to('/admin/perfil') ?>" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>
                            Mi perfil
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a onclick="localStorage.removeItem('_token')" href="<?= URL::to('/cerrar/session') ?>" class="nav-link">
                        <i class="nav-icon fa fa-arrow-circle-left"></i>
                        <p>
                            Cerrar Session
                        </p>
                    </a>
                </li>


            </ul>
                <?php
            }
            ?>


        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>