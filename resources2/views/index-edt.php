<?php

$titleHTML = "Invalor || ";

include('fragments/head-app.php');

$banners = json_decode(file_get_contents("utils/banners.json"),true);

?>
<link rel="stylesheet" href="<?=URL::to('public/plugin/summernote/summernote.css')?>">
<style>
.odometer{
    display: none;
}
</style>
</head>

<body>

<div class="preloader">
    <div class="preloader__image"></div><!-- /.preloader__image -->
</div>
<!-- /.preloader -->
<div class="page-wrapper">
    <?php //include "fragments/header.php"; ?>

    <div class="stricky-header stricked-menu main-menu">
        <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
    </div><!-- /.stricky-header -->

    <section>
        <div class="container p-2">
            <a href="<?=URL::to('admin')?>" class="btn btn-warning"><i class="fa fa-arrow-left"></i> Regresar</a>
            <button id="btn-edt" class="btn btn-primary"><i class="fa fa-edit"></i> Editar</button>
            <button style="display:none" id="btn-save" class="btn btn-primary"><i class="fa fa-save"></i> Guardar</button>
        </div>
    </section>


    <div id="conten-edt-firt">
        <?php include 'resources/views/fragments/inicio-inc.php' ?>
    </div>






    <!--Site Footer One Start-->
    <?php include 'fragments/footer.php'; ?>
    <!--Site Footer One End-->


</div><!-- /.page-wrapper -->


<?php include "fragments/mobil-nav.php" ?>

<!-- /.mobile-nav__wrapper -->

<?php include "fragments/search-popup.php" ?>
<!-- /.search-popup -->

<a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="fa fa-angle-up"></i></a>


<script src="<?=URL::to('public/assets/vendors/jquery/jquery-3.5.1.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/jarallax/jarallax.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/jquery-appear/jquery.appear.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/jquery-circle-progress/jquery.circle-progress.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/jquery-magnific-popup/jquery.magnific-popup.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/jquery-validate/jquery.validate.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/nouislider/nouislider.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/swiper/swiper.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/tiny-slider/tiny-slider.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/wnumb/wNumb.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/wow/wow.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/isotope/isotope.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/countdown/countdown.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/owl-carousel/owl.carousel.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/twentytwenty/twentytwenty.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/twentytwenty/jquery.event.move.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/bxslider/js/jquery.bxslider.min.js')?>"></script>

<!-- template js
<script src="<?=URL::to('public/assets/js/aivons.js')?>"></script> -->

<!-- color switcher language -->
<script src="<?=URL::to('public/assets/js/jQuery.style.switcher.min.js')?>"></script>
<script src="<?=URL::to('public/assets/js/color-switcher.js')?>"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.5.16/dist/vue.js"></script>
<script src="<?=URL::to('public/js/tools.js')?>"></script>
<script src="<?=URL::to('public/js/main.js')?>"></script>
<script src="<?=URL::to('public/plugin/summernote/summernote.js')?>"></script>

<script>
    $(document).ready(function () {
        $('.preloader').hide()
        $("#btn-edt").click(function () {
            $("#btn-save").show();
            $("#btn-edt").hide();
            $('#conten-edt-firt').summernote({focus: true});
        })
        $("#btn-save").click(function () {
            $("#btn-save").hide();
            $("#btn-edt").show();
            var markup = $('#conten-edt-firt').summernote('code');
            $('#conten-edt-firt').summernote('destroy');
            _ajax("ajs/include/index/html",
                "POST",{data: markup},
                function (resp) {
                    console.log(resp);
                }
            )
        })
    })
</script>

</body>


<!-- Mirrored from layerdrops.com/aivons/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 12 Nov 2021 15:22:00 GMT -->
