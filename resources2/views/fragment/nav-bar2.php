<style>
    .icon-img{
        display: inline-block;
        min-width: 1rem;
        padding-bottom: 0.125em;
        line-height: 1.40625rem;
        vertical-align: middle;
        color: #464b50;
        -webkit-transition: all .4s;
        transition: all .4s;
        width: 18.7px;
    }
</style>

<div class="topnav" style="background-color: #0866c6;">
    <div class="container-fluid">
        <nav class="navbar navbar-light navbar-expand-lg topnav-menu">

            <div class="collapse navbar-collapse" id="topnav-menu-content">
                <ul class="navbar-nav"  >
                    <li class="nav-item">
                        <a href="/" class="nav-link menu-link">
                            <img class="icon-img" src="<?=URL::to("public/icons/home.svg")?>">
                            <span>DASHBOARD</span>
                        </a>
                    </li>
                    <li class="titlem nav-item dropdown">
                        <a class=" nav-link dropdown-toggle arrow-none" href="javascript: void(0);" id="topnav-facturacione" role="button">
                            <img class="icon-img" src="<?=URL::to("public/icons/facturacion.svg")?>">
                            <span style="color:white;">FACTURACIÓN</span>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-facturacione">
                            <a href="/ventas" class="dropdown-item menu-link">Ventas</a>
                            <a href="/guias/remision" class="dropdown-item menu-link">Guía de Remisión</a>
                            <a href="/nota/electronica/lista" class="dropdown-item menu-link">Notas Electrónicas</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="/cotizaciones" class="nav-link menu-link">
                            <i class="fa fa-align-justify"></i>
                            <span>COTIZACIONES</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/cobranzas" class="nav-link menu-link">
                            <i class="fa fa-money-bill"></i>
                            <span>CUENTAS POR COBRAR</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/pagos" class="nav-link menu-link">
                            <i class="fa fa-money-bill"></i>
                            <span>CUENTAS POR PAGAR</span>
                        </a>
                    </li>
                    <li class="titlem nav-item dropdown">
                        <a class="nav-link dropdown-toggle arrow-none" href="javascript: void(0);" id="topnav-caja" role="button">
                            <i class="ti-package"></i>
                            <span>CAJA</span>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-caja">
                            <a href="/cajaRegistros" class="dropdown-item menu-link">Registros</a>
                            <a href="/caja/flujo" class="dropdown-item menu-link">Caja Chica</a>
                        </div>

                    </li>
                    <li class="nav-item">
                        <a href="/compras" class="nav-link menu-link">
                            <i class="ti-calendar"></i>
                            <span>COMPRAS</span>
                        </a>
                    </li>
                    <li  class="titlem nav-item dropdown">
                        <a  class="nav-link dropdown-toggle arrow-none" href="javascript: void(0);" id="topnav-alma" role="button">
                            <i class="ti-view-grid"></i>
                            <span>ALMACEN</span>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-alma">
                            <a href="/almacen/productos" class="dropdown-item menu-link">Kardex</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="/clientes" class="nav-link menu-link">
                            <i class="ti-calendar"></i>
                            <span>CLIENTES</span>
                        </a>
                    </li>
                    <?php
                    if ($id_role==1){ ?>
                        <li class="nav-item">
                            <a href="/admin/clientes" class="nav-link menu-link">
                                <i class="ti-calendar"></i>
                                <span>Empresas</span>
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

<style>
    .dropdown-menu{
        background-color: white!important;
    }
    .nav-item i{
        font-size: 18px;
        color: #3ccfd4;
    }
    .nav-item span{
        color: white;
    }
</style>

<script>
    window.onload = (event) => {
        $(".titlem").on("click" , function(e){
            e.preventDefault()
            const tempEl=$(e.currentTarget)
            if (tempEl.hasClass("active")){
                tempEl.removeClass("active")
                tempEl.find(".dropdown-menu").removeClass("show")
            }else{
                tempEl.addClass("active")
                tempEl.find(".dropdown-menu").addClass("show")
            }
            console.log(tempEl.hasClass("active"))
        })
    };

</script>