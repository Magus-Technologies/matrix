<a <?=$empresa['whapp_show']==1?'':'hidden'?> href="<?=$empresa['whatsapp']?>" style=" padding-top: 15px;
            position:fixed;
            width:60px;
            height:60px;
            bottom:40px;
            right:114px;
            background-color:#25d366;
            color:#FFF;
            border-radius:50px;
            text-align:center;
            font-size:30px;
            box-shadow: 2px 2px 3px #999;
            z-index:100;" class="float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>
<script src="<?=URL::to('public/assets/vendors/jquery/jquery-3.5.1.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/jarallax/jarallax.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/jquery-appear/jquery.appear.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/jquery-circle-progress/jquery.circle-progress.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/jquery-magnific-popup/jquery.magnific-popup.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/jquery-validate/jquery.validate.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/nouislider/nouislider.min.js')?>"></script>
<script src="<?=URL::to('public/assets/vendors/odometer/odometer.min.js')?>"></script>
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

<!-- template js -->
<script src="<?=URL::to('public/assets/js/aivons.js')?>"></script>

<!-- color switcher language -->
<script src="<?=URL::to('public/assets/js/jQuery.style.switcher.min.js')?>"></script>
<script src="<?=URL::to('public/assets/js/color-switcher.js')?>"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.5.16/dist/vue.js"></script>
<script src="<?=URL::to('public/js/tools.js')?>"></script>
<script src="<?=URL::to('public/js/main.js?v=3')?>"></script>


<script>

    $(document).ready(function() {
        (function () {

            $.ajax({
                type: "POST",
                url: _URL+"ajs/verificado/session",
                data: {token:localStorage.getItem("_token")},
                success: function (resp) {
                    $("#loader-menor").hide()
                    if (isJson(resp)){
                        resp =JSON.parse(resp);
                        console.log(resp);
                        if(resp.show_mensaje){
                            if (resp.remove){
                                localStorage.removeItem("_token")
                            }
                            alertInfo(resp.msg)
                                .then(function () {
                                    if (resp.reload){
                                        location.reload()
                                    }
                                })
                        }else{
                            if (resp.remove){
                                localStorage.removeItem("_token")
                            }
                            if (resp.reload){
                                location.reload()
                            }
                        }
                    }else{
                        console.log(resp)

                    }

                }
            });
        })()

        $("#pais-454612346").change(function () {
            var element = $(this).find('option:selected');
            $("#basic-addon1-cod-pais").text("+ "+element.data('cod'))
            //console.log(element.data('cod'));
        })
        $("#form-dataperfil").submit(function (evt) {
            evt.preventDefault();
            _ajax("ajs/editdatperfil7532159","POST",$(this).serialize(),function (resp) {
                console.log(resp);
                if (resp.res){
                    alertExito("guardado")
                        .then(function () {
                            location.reload()
                        })
                }else{
                    alertAdvertencia("No se puedo Guardar")
                }
            })
        })
    })

</script>