<?php include('fragments/head-app.php');
$conexion = (new Conexion())->getConexion();
?>
</head>

<body>

    <!-- style switcher -->


    <div class="preloader">
        <div class="preloader__image"></div><!-- /.preloader__image -->
    </div>

    <div class="page-wrapper">
        <?php include "fragments/header.php"; ?>

        <div class="stricky-header stricked-menu main-menu">
            <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->

        <!--Page Header Start-->
        <section class="page-header">
            <div class="page-header__bg"></div><!-- /.page-header__bg -->
            <div class="page-header-shape-1"></div><!-- /.page-header-shape-1 -->
            <div class="page-header-shape-2"></div><!-- /.page-header-shape-2 -->
            <div class="page-header-shape-3"></div><!-- /.page-header-shape-3 -->

            <div class="container">
                <div class="page-header__inner">
                    <ul class="thm-breadcrumb list-unstyled">
                        <li><a href="<?= URL::to('/') ?>">inicio</a></li>
                        <li><span>/</span></li>
                        <li>Contactanos</li>
                    </ul>
                    <h2>Contactanos</h2>
                </div>
            </div>
        </section>

        <!--Message Box Start-->
        <section class="message-box">
            <div class="container">
                <div class="row">
                    <div class="col-xl-4 col-lg-5">
                        <div class="message-box__left">
                            <div class="section-title text-left">
                                <h2 class="section-title__title">PONTE EN CONTACTO CON NUESTRO EQUIPO</h2>
                                <span class="section-title__tagline">Te responderemos rápidamente</span>
                            </div>
                            <div hidden class="message-box__social">
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="clr-fb"><i class="fab fa-facebook"></i></a>
                                <a href="#" class="clr-dri"><i class="fab fa-dribbble"></i></a>
                                <a href="#" class="clr-ins"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-8 col-lg-7">
                        <div class="message-box__right">
                            <form id="form-msg-user" class="comment-one__form contact-form-validated" novalidate="novalidate">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="comment-form__input-box">
                                            <input required type="text" placeholder="Tu nombre" name="name">
                                            <div class="comment-form__icon">
                                                <i class="far fa-user-circle"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="comment-form__input-box">
                                            <input required type="email" placeholder="Tu correo electronico" name="email">
                                            <div class="comment-form__icon">
                                                <i class="far fa-envelope"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="comment-form__input-box">
                                            <textarea required name="message" placeholder="Tu mensaje"></textarea>
                                            <div class="comment-form__icon contact-expert__icon-comment">
                                                <i class="far fa-comment"></i>
                                            </div>
                                        </div>
                                        <button type="submit" class="thm-btn comment-form__btn">Enviar mensaje</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Message Box End-->

        <!--Locations Start-->
        <section hidden class="locations">
            <div class="container">
                <div class="location__inner">
                    <div class="section-title text-center">
                        <h2 class="section-title__title">offices near you</h2>
                        <span class="section-title__tagline">Come and visit our office to find solutions</span>
                    </div>
                    <div class="row">
                        <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                            <!--Locations Single-->
                            <div class="locations__single">
                                <h3 class="locations__title">austin</h3>
                                <p class="locations__text">22 Texas West Hills</p>
                                <h4 class="locations__mail-phone-box">
                                    <a href="../index.php" class="locations__mail">needhelp@aivons.com</a>
                                    <a href="tel:888-999-0000" class="locations__phone">888 999 0000</a>
                                </h4>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                            <!--Locations Single-->
                            <div class="locations__single">
                                <h3 class="locations__title">boston</h3>
                                <p class="locations__text">5 Federal Street Boston</p>
                                <h4 class="locations__mail-phone-box">
                                    <a href="../index.php" class="locations__mail">needhelp@aivons.com</a>
                                    <a href="tel:888-999-0000" class="locations__phone">888 999 0000</a>
                                </h4>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="600ms" data-wow-duration="1500ms">
                            <!--Locations Single-->
                            <div class="locations__single">
                                <h3 class="locations__title">new york</h3>
                                <p class="locations__text">8th Broklyn New York</p>
                                <h4 class="locations__mail-phone-box">
                                    <a href="../index.php" class="locations__mail">needhelp@aivons.com</a>
                                    <a href="tel:888-999-0000" class="locations__phone">888 999 0000</a>
                                </h4>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="900ms" data-wow-duration="1500ms">
                            <!--Locations Single-->
                            <div class="locations__single">
                                <h3 class="locations__title">baltimore</h3>
                                <p class="locations__text">3 Lombabr 50 baltimore</p>
                                <h4 class="locations__mail-phone-box">
                                    <a href="../index.php" class="locations__mail">needhelp@aivons.com</a>
                                    <a href="tel:888-999-0000" class="locations__phone">888 999 0000</a>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Locations End-->


        <!--Site Footer One Start-->
        <?php include 'fragments/footer.php'; ?>
        <!--Site Footer One End-->
    </div>

    <?php include "fragments/mobil-nav.php" ?>

    <!-- /.mobile-nav__wrapper -->

    <?php include "fragments/search-popup.php" ?>
    <!-- /.search-popup -->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="fa fa-angle-up"></i></a>


    <?php include "fragments/footer-app.php" ?>

    <script>
        $(document).ready(function() {
            $("#form-msg-user").submit(function(evt) {
                evt.preventDefault();
                console.log($(this).serializeArray())
                $('#loader-menor').show();
                _ajax("ajs/mensaje/consulta",
                    "POST", $(this).serialize(),
                    function(resp) {
                        if (resp.res) {
                          
                            alertExito("Mensaje registrado", "se te respondera prontamente")
                        } else {
                            alertError('Error', 'Hubo un error')
                        }
                    }
                )
            })
        })
    </script>

</body>

</html>