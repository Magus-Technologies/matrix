<footer class="site-footer">
    <div class="site-footer-shape wow slideInRight" data-wow-delay="100ms" data-wow-duration="3500ms"
         style=" "></div>
    <div class="container">
        <div class="site-footer__top">
            <div class="row">
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                    <div class="footer-widget__column footer-widget__about">
                        <div class="footer-widget__about-logo">
                            <a href="<?=URL::to('/')?>"><img style="max-width: 65%;" src="<?=URL::to('public/assets/images/logo4.png')?>" alt=""></a>
                        </div>
                        <p class="footer-widget__text"><?=$empresa['descrip_empresa']?></p>
                        <ul class="list-unstyled footer-widget__contact-list">
                            <li>
                                <div class="icon">
                                    <i class="fas fa-phone-square-alt"></i>
                                </div>
                                <div class="text">
                                    <p><a href="tel:<?=$empresa['num_princ']?>"><?=$empresa['num_princ']?></a></p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="text">
                                    <p><a href="javascript:void(0)"><?=$empresa['email_princ']?></a></p>
                                </div>
                            </li>
                            <li hidden>
                                <div class="icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="text">
                                    <p>66 Broklyn Street New York, USA</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                    <div class="footer-widget__column footer-widget__explore clearfix">
                        <h3 class="footer-widget__title">Explorar</h3>
                        <ul class="footer-widget__explore-list list-unstyled">
                            <li><a href="<?=URL::to('/')?>">Inicio</a></li>
                            <li><a href="<?=URL::to('/cursos')?>">Cursos</a></li>
                            <li><a href="<?=URL::to('/nosotos')?>">Nosotros</a></li>
                            <li><a href="<?=URL::to('/notasprensa')?>">Notas de prensa</a></li>
                            <li><a href="<?=URL::to('/blog')?>">Artículos</a></li>
                        </ul>
                        <ul class="footer-widget__explore-list footer-widget__explore-list-two list-unstyled">
                            <li><a href="<?=URL::to('/club')?>">Club</a></li>
                            <li><a href="<?=URL::to('/eventos')?>">Eventos</a></li>
                            <li><a href="<?=URL::to('/contactanos')?>">Contáctenos</a></li>
                            <li><a href="<?=URL::to('/responsabilidadsocial')?>">Res. Social</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6 col-md-8 wow fadeInUp" data-wow-delay="400ms">
                    <div class="footer-widget__column footer-widget__newsletter">
                        <h3 class="footer-widget__title footer-widget__title-news">Únete </h3>
                        <form class="footer-widget__newsletter-form">
                            <p class="footer-widget__newsletter-text">Forma parte de nuestra comunidad.</p>
                            <div class="footer-widget__newsletter-input-box">
                                <button type="button" onclick="location.href='<?=URL::to('/registrar')?>'" style="width: 100%;"  class="footer-widget__newsletter-btn">Regístrate</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="site-footer-bottom">
            <div class="row">
                <div class="col-xl-12">
                    <div class="site-footer-bottom__inner">
                        <div class="site-footer-bottom__left">
                            <p>© Copyright <?=date("Y")?> por <strong><a target="_blank" href="http://invalor.pe/">INVALOR</a></strong></p>
                        </div>
                        <div class="site-footer__social">
                            <?php
                            if (strlen($empresa['tiktok'])>0){ ?>
                                <a style="font-size: 40px;" target="_blank" href="<?=$empresa['tiktok']?>"><i class="fab fa-tiktok"></i></a>
                                <?php
                            }
                            ?>
                            <?php
                            if (strlen($empresa['instagram'])>0){ ?>
                                <a style="font-size: 40px;" target="_blank" href="<?=$empresa['instagram']?>"><i class="fab fa-instagram"></i></a>
                                <?php
                            }
                            ?>


                            <a style="font-size: 40px;" target="_blank" href="<?=$empresa['whatsapp']?>"><i class="fab fa-whatsapp"></i></a>
                            <a style="font-size: 40px;" target="_blank" href="<?=$empresa['facebook']?>" class="clr-fb"><i class="fab fa-facebook"></i></a>
                            <a style="font-size: 40px;" target="_blank" href="<?=$empresa['linkedin']?>" class="clr-dri"><i class="fab fa-linkedin"></i></a>
                            <a style="font-size: 40px;" target="_blank" href="<?=$empresa['youtube']?>" class="clr-ins"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>