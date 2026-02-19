<header id="page-topbar">
    <div class="navbar-header">
        <div class="d-flex">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <a href="<?= URL::to('/dashboard') ?>" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="<?= URL::to('public/img/LOGOTIPO_INVALOR-BLANCO.png') ?>" alt="" height="22">
                                </span>
                    <span class="logo-lg">
                                    <img src="<?= URL::to('public/img/LOGOTIPO_INVALOR-BLANCO.png') ?>" alt="" height="17">
                                </span>
                </a>

                <a href="<?= URL::to('/dashboard') ?>" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="<?= URL::to('public/img/LOGOTIPO_INVALOR-BLANCO.png') ?>" alt="" height="22">
                                </span>
                    <span class="logo-lg">
                                    <img src="<?= URL::to('public/img/LOGOTIPO_INVALOR-BLANCO.png') ?>" alt="" height="40">
                                </span>
                </a>
            </div>

            <button type="button"
                    class="btn btn-sm me-2 font-size-24 d-lg-none header-item waves-effect waves-light"
                    data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                <i class="mdi mdi-menu"></i>
            </button>

        </div>

        <div class="d-flex">





            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="rounded-circle header-profile-user" src="<?=URL::to('file/usuarios/'.$usuarios['img'])?>"
                         alt="Header Avatar">
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <!-- item-->
                    <a class="dropdown-item" href="<?=URL::to('/dashboard/perfil')?>"><i
                                class="mdi mdi-account-circle font-size-17 align-middle me-1"></i> Mi Perfil</a>
                    <a class="dropdown-item" href="<?=URL::to('/dashboard/preseleccion')?>"><i
                                class="mdi mdi-account-circle font-size-17 align-middle me-1"></i> Regresar</a>

                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="<?=URL::to('/cerrar/session')?>"><i
                                class="bx bx-power-off font-size-17 align-middle me-1 text-danger"></i> Cerrar Sesion</a>
                </div>
            </div>


        </div>
    </div>
</header>
<script>
    function irCursoDash() {
        _ajax("/ajs/seter/dash/sel","POST",
            {odp:'suscrip'},
            function (resp) {
                console.log(resp);
                location.reload()
            }
        )
    }
</script>
