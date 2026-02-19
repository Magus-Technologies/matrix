<div style="display: none" id="loader-menor">
    <div class="loadingio-spinner-rolling-470f67c8yf3">
        <div class="ldio-5fswx0mgej3">
            <div></div>
        </div>
    </div>
</div>
<header style="background-color: #b9b9b95e;" class="main-header clearfix">
    <nav class="main-menu clearfix">
        <div class="main-menu-wrapper">
            <?php if (Tools::getInfoDeviceConect() == 'desktop') : ?>
                <div class="main-menu-wrapper__left">
                    <div class="main-menu-wrapper__logo" style="padding: 40.5px 0px;">
                        <a href="<?= URL::to('/') ?>">
                            <img style="max-width: 140px;" src="<?= URL::to('public/img/' . $empresa['logo']) ?>"
                                 alt="">
                        </a>
                    </div>
                    <div class="main-menu-wrapper__main-menu">
                        <a href="#" class="mobile-nav__toggler">
                            <span class="mobile-nav__toggler-bar"></span>
                            <span class="mobile-nav__toggler-bar"></span>
                            <span class="mobile-nav__toggler-bar"></span>
                        </a>
                        <ul class="main-menu__list">
                            <li class="dropdown  ">
                                <a href="<?= URL::to('/') ?>">Inicio</a>

                            </li>
                            <li class="dropdown">
                                <a href="<?= URL::to('/nosotos') ?>">Nosotros</a>

                            </li>
                            <li class="dropdown">
                                <a href="<?= URL::to('/cursos') ?>">Cursos</a>
                            </li>

                            <li class="dropdown">
                                <a href="<?= URL::to('/club') ?>">Club</a>
                            </li>
                            <li><a href="<?= URL::to('/promociones') ?>">Promociones</a></li>
                            <li class="dropdown">
                                <a href="javascript:void(0)">Entérate</a>
                                <ul>
                                    <li><a href="<?= URL::to('/eventos') ?>">Eventos</a></li>
                                    <li><a href="<?= URL::to('/notasprensa') ?>">Notas de Prensa</a></li>
                                    <li><a href="<?= URL::to('/blog') ?>">Artículos</a></li>
                                    <li><a href="<?= URL::to('/responsabilidadsocial') ?>">Responsabilidad Social</a>
                                    </li>
                                </ul>

                            </li>


                        </ul>
                    </div>
                </div>
                <div class="main-menu-wrapper__right">
                    <div hidden="" class="main-menu-wrapper__social-box">
                        <div class="main-menu-wrapper__social">
                            <a target="_blank"
                               href="https://api.whatsapp.com/send?phone=51965245573&amp;text=Hola%20In-valor."><i
                                        class="fab fa-whatsapp"></i></a>
                            <a target="_blank"
                               href="https://www.facebook.com/invirtiendoenvalor/?view_public_for=274243333125259"
                               class="clr-fb"><i class="fab fa-facebook"></i></a>
                            <a target="_blank" href="https://www.linkedin.com/company/invalor/?viewAsMember=true"
                               class="clr-dri"><i class="fab fa-linkedin"></i></a>
                            <a target="_blank" href="https://www.youtube.com/channel/UCBFVjkXySYOMJUhdP0bLV9Q/videos"
                               class="clr-ins"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    <div class="main-menu-wrapper__search-box" style="text-align: center;">
                        <a hidden href="#" class="main-menu-wrapper__search search-toggler icon-magnifying-glass1"></a>


                        <?php
                        if (isset($_SESSION['usuario-inv'])) {
                            if ($_SESSION['usuario_rol'] == 2 || $_SESSION['usuario_rol'] == 3 || $_SESSION['usuario_rol'] == 4 || $_SESSION['usuario_rol'] == 6) { ?>

                                <a href="<?= URL::to('admin') ?>">
                                    <span style="color: white;"><i class="fa fa-eye"></i></span>
                                    <span style="color: white;">Administrar</span>
                                </a><br>

                                <div class="dropdown">
                                    <a class="btn btn-secondary dropdown-toggle" href="#" role="button"
                                       id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                                        <?= $_SESSION['userName-inv'] ?>
                                    </a>

                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                        <li><a class="dropdown-item" href="<?= URL::to('/dashboard/preseleccion') ?>">Plataforma
                                                InValor</a></li>
                                        <li><a data-bs-toggle="modal" data-bs-target="#modal-perfil-web"
                                               class="dropdown-item" href="javascript:void(0)">Mi Perfil</a></li>
                                        <li><a onclick="localStorage.removeItem('_token')" class="dropdown-item"
                                               href="<?= URL::to('cerrar/session') ?>">Cerrar Session</a></li>
                                    </ul>
                                </div>

                                <?php
                            }
                            ?>

                            <?php
                            if ($_SESSION['usuario_rol'] == 1) { ?>

                                <a class="btn btn-primary" href="<?= URL::to('/dashboard/preseleccion') ?>"
                                   style="padding: 0.1rem 0.2rem;margin-bottom: 5px;">
                                    <span style="color: white;">Plataforma InValor</span>
                                </a><br>

                                <div class="dropdown">
                                    <a class="btn btn-secondary dropdown-toggle" href="#" role="button"
                                       id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                                        <?= $_SESSION['userName-inv'] ?>
                                    </a>

                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                        <li><a data-bs-toggle="modal" data-bs-target="#modal-perfil-web"
                                               class="dropdown-item" href="javascript:void(0)">Mi Perfil</a></li>
                                        <li><a onclick="localStorage.removeItem('_token')" class="dropdown-item"
                                               href="<?= URL::to('cerrar/session') ?>">Cerrar Session</a></li>
                                    </ul>
                                </div>

                                <?php
                            }
                            ?>

                            <?php
                        } else {
                            ?>
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal-login">
                                <span style="color: white;"><i class="fa fa-user"></i></span>
                                <span style="color: white;">Ingresar</span>
                            </a>
                            <?php
                        }
                        ?>

                    </div>
                    <div class="main-menu-wrapper__phone-contact">
                        <p>Necesitas Mayor Información ? Comunicate</p>
                        <a href="tel:<?= $empresa['num_princ'] ?>"><?= $empresa['num_princ'] ?></a>
                    </div>
                </div>
            <?php else : ?>
                <div class="main-menu-wrapper__left">
                    <div class="main-menu-wrapper__logo" style="padding: 40.5px 0px;">
                        <a href="<?= URL::to('/') ?>">
                            <img style="max-width: 140px;" src="<?= URL::to('public/img/' . $empresa['logo']) ?>"
                                 alt="">
                        </a>
                    </div>
                    <div class="main-menu-wrapper__main-menu">
                        <a href="#" class="mobile-nav__toggler">
                            <span class="mobile-nav__toggler-bar"></span>
                            <span class="mobile-nav__toggler-bar"></span>
                            <span class="mobile-nav__toggler-bar"></span>
                        </a>
                        <ul class="main-menu__list">
                            <li class="dropdown  ">
                                <a href="<?= URL::to('/') ?>">Inicio</a>

                            </li>
                            <li class="dropdown">
                                <a href="<?= URL::to('/nosotos') ?>">Nosotros</a>

                            </li>
                            <li class="dropdown">
                                <a href="<?= URL::to('/cursos') ?>">Cursos</a>
                            </li>

                            <li class="dropdown">
                                <a href="<?= URL::to('/club') ?>">Club</a>
                            </li>
                            <li><a href="<?= URL::to('/promociones') ?>">Promociones</a></li>
                            <li class="dropdown">
                                <a href="javascript:void(0)">Entérate</a>
                                <ul>
                                    <li><a href="<?= URL::to('/eventos') ?>">Eventos</a></li>
                                    <li><a href="<?= URL::to('/notasprensa') ?>">Notas de Prensa</a></li>
                                    <li><a href="<?= URL::to('/blog') ?>">Artículos</a></li>
                                    <li><a href="<?= URL::to('/responsabilidadsocial') ?>">Responsabilidad Social</a>
                                    </li>
                                </ul>

                            </li>


                            <?php
                            if (isset($_SESSION['usuario-inv'])) {
                                if ($_SESSION['usuario_rol'] == 2 || $_SESSION['usuario_rol'] == 3 || $_SESSION['usuario_rol'] == 4 || $_SESSION['usuario_rol'] == 6) { ?>

                                    <a href="<?= URL::to('admin') ?>">
                                        <span style="color: white;"><i class="fa fa-eye"></i></span>
                                        <span style="color: white;">Administrar</span>
                                    </a><br>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal-perfil-web">
                                        <span style="color: white;"><i class="fa fa-eye"></i></span>
                                        <span style="color: white;">Perfil</span>
                                    </a><br>
                                    <a href="<?= URL::to('/dashboard/preseleccion') ?>">
                                        <span style="color: white;"><i class="fa fa-eye"></i></span>
                                        <span style="color: white;">Plataforma InValor</span>
                                    </a><br>
                                    <a onclick="localStorage.removeItem('_token')"
                                       href="<?= URL::to('cerrar/session') ?>">
                                        <span style="color: white;"><i class="fa fa-eye"></i></span>
                                        <span style="color: white;">Cerrar Session</span>
                                    </a><br>


                                    <?php
                                }
                                ?>

                                <?php
                                if ($_SESSION['usuario_rol'] == 1) { ?>

                                    <a class="btn btn-primary" href="<?= URL::to('/dashboard/preseleccion') ?>"
                                       style="padding: 0.1rem 0.2rem;margin-bottom: 5px;">
                                        <span style="color: white;">Plataforma InValor</span>
                                    </a><br>

                                    <div class="dropdown">
                                        <a class="btn btn-secondary dropdown-toggle" href="#" role="button"
                                           id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                                            <?= $_SESSION['userName-inv'] ?>
                                        </a>

                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                            <li><a class="dropdown-item" href="javascript:void(0)">Mi Perfil</a></li>
                                            <li><a onclick="localStorage.removeItem('_token')" class="dropdown-item"
                                                   href="<?= URL::to('cerrar/session') ?>">Cerrar Session</a></li>
                                        </ul>
                                    </div>

                                    <?php
                                }
                                ?>

                                <?php
                            } else {
                                ?>
                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal-login">

                                    <span style="color: white;font-size: 14px;">Ingresar</span>
                                </a>
                                <?php
                            }
                            ?>
                        </ul>

                    </div>
                </div>
            <?php endif; ?>
        </div>
    </nav>
</header>


<div class="modal fade" id="modal-login" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered  modal-login">
        <div class="modal-content">
            <div class="modal-header">
                <div class="avatar">
                    <img src="<?= URL::to('public/img/avatar.png') ?>" alt="Avatar">
                </div>
                <div style="width: 100%;text-align: center;margin-top: 16px;">
                    <h4 class="modal-title login-modal">Iniciar Sesion</h4>
                    <h4 style="display: none" class="modal-title lost-pass-modal">Recurperar Contraseña</h4>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="login-modal" class="login-modal">
                    <div class="form-group">
                        <input type="text" class="form-control" name="username" placeholder="Usuario o Email"
                               required="required">
                    </div>
                    <div class="form-group pt-2">
                        <input type="password" class="form-control" name="password" placeholder="Contraseña"
                               required="required">
                    </div>
                    <div class="form-group pt-2 text-end">
                        <a style="font-size: 14px;" href="javascript:irLostPassM()">¿Has olvidado tu contraseña?</a>
                    </div>

                    <div class="form-group pt-2">
                        <button type="submit" class="btn btn-primary btn-lg btn-block login-btn form-control">Ingresar
                        </button>
                    </div>
                </form>
                <form style="display: none" id="lost-pass-modal" class="lost-pass-modal">
                    <div class="form-group">
                        <input type="text" class="form-control" name="email" placeholder="Email......"
                               required="required">
                    </div>

                    <div class="form-group pt-2">
                        <button type="submit" class="btn btn-primary btn-lg btn-block login-btn form-control">
                            Continuar
                        </button>
                    </div>
                </form>
                <form style="display: none" id="registro-modal" class="registro-modal">
                    <div class="form-group">
                        <input type="text" class="form-control" name="email" placeholder="Email......"
                               required="required">
                    </div>

                    <div class="form-group pt-2">
                        <button type="submit" class="btn btn-primary btn-lg btn-block login-btn form-control">
                            Continuar
                        </button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <a class="login-modal" style="font-size: 20px;" href="<?= URL::to('registrar') ?>">Registrate</a>
                <a class="btn btn-success lost-pass-modal" style="color:white;display: none"
                   href="javascript:irLoginM()"><i class="fa fa-arrow-circle-left"></i> Regresar</a>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_SESSION['usuario-inv'])){
    $sql="SELECT u.user_name,u.email, p.* FROM usuarios u 
    join personas p on u.id_persona = p.persona_id where u.usuario_id='{$_SESSION['usuario-inv']}'";

    $usuarioData = $conexion->query($sql)->fetch_assoc();

    $listaPaisss = $conexion->query("SELECT * from pais");

    ?>
    <div class="modal fade" id="modal-perfil-web" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="
    background: #00408c;
    color: white;
">
                    <h5 class="modal-title" id="exampleModalLabel" style="
    color: white;
">Mi Datos</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="form-dataperfil">
                    <input type="hidden" name="personcod" value="<?=$usuarioData['persona_id']?>">
                    <div class="modal-body">
                        <div class="row">
                            <div class="mb-3 col-md-4">
                                <label  class="form-label">Usuario</label>
                                <input value="<?=$usuarioData['user_name']?>" type="text" class="form-control" disabled>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label  class="form-label">Email</label>
                                <input value="<?=$usuarioData['email']?>" type="email" class="form-control" disabled>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label  class="form-label">Nombres</label>
                                <input required name="nombres" value="<?=$usuarioData['nombres']?>" type="text" class="form-control" >
                            </div>
                            <div class="mb-3 col-md-4">
                                <label  class="form-label">Apellidos</label>
                                <input required name="apellidos" value="<?=$usuarioData['apellidos']?>" type="text" class="form-control" >
                            </div>
                            <div class="mb-3 col-md-4">
                                <label  class="form-label">Ciudad</label>
                                <input required name="ciudad" value="<?=$usuarioData['ciudad']?>" type="text" class="form-control" >
                            </div>
                            <div class="mb-3 col-md-4">
                                <label  class="form-label">Profecion</label>
                                <input required name="profecion" value="<?=$usuarioData['profesion']?>" type="text" class="form-control" >
                            </div>
                            <div class="mb-3 col-md-4">
                                <label  class="form-label">Pais</label>
                                <select required name="pais" id="pais-454612346" class="form-control" >
                                    <?php
                                    $codigoPais ='';
                                    foreach ($listaPaisss as $paiss){
                                        if ($paiss["pais_id"]==$usuarioData['id_pais']){
                                            $codigoPais =$paiss['codigo'];
                                            echo "<option selected data-cod='{$paiss['codigo']}' value=\"{$paiss['pais_id']}\">{$paiss['nombre_es']}</option>";
                                        }else{
                                            echo "<option data-cod='{$paiss['codigo']}' value=\"{$paiss['pais_id']}\">{$paiss['nombre_es']}</option>";
                                        }

                                    }

                                    ?>
                                </select>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label  class="form-label">Celular</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="basic-addon1-cod-pais">+ <?=$codigoPais?></span>
                                    <input required name="celular" value="<?=$usuarioData['celular']?>" type="text" class="form-control" >
                                </div>

                            </div>
                            <div class="mb-3 col-md-4">
                                <label  class="form-label">Direccion</label>
                                <input required name="direccion" value="<?=$usuarioData['direccion']?>" type="text" class="form-control" >
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>

                    </div>
                </form>

            </div>
        </div>
    </div>


    <?php
}
?>
