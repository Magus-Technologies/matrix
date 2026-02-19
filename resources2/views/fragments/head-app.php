<?php
require_once "app/models/Empresa.php";

$titleHTMLString="";
$tituloGrafHTML="";
$imgGrafHTML="";
$decripGrafHTML="";
if (isset($tituloGraf)){
    $tituloGrafHTML=$tituloGraf;
}if (isset($imgGraf)){
    $imgGrafHTML=$imgGraf;
}if (isset($decripGraf)){
    $decripGrafHTML=$decripGraf;
}

if (isset($titleHTML)){
    $titleHTMLString=$titleHTML;
}

$empresa =( new Empresa())->empresaInformacion();

?>
<!DOCTYPE html>
<html lang="es" xmlns:og="http://opengraphprotocol.org/schema/" xmlns:fb="http://www.facebook.com/2008/fbml">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?=$titleHTMLString?></title>
    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?=URL::to('public/assets/images/favicons/favi3.png')?>" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?=URL::to('public/assets/images/favicons/favi2.png')?>" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?=URL::to('public/assets/images/favicons/favi1.png')?>" />
    <link rel="manifest" href="<?=URL::to('public/assets/images/favicons/site.webmanifest')?>" />
    <meta name="description" content="<?=$empresa['descrip_empresa']?>" />
    <meta name="author" content="<?=$empresa['nombre_empresa']?>">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="<?=$tituloGrafHTML?>" />
    <meta property="og:description" content="<?=$decripGrafHTML?>" />
    <meta property="og:image" content="<?=$imgGrafHTML?>" />
    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">


    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/bootstrap/css/bootstrap.min.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/animate/animate.min.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/fontawesome/css/all.min.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/jarallax/jarallax.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/jquery-magnific-popup/jquery.magnific-popup.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/nouislider/nouislider.min.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/nouislider/nouislider.pips.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/odometer/odometer.min.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/swiper/swiper.min.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/aivons-icons/style.css')?>">
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/tiny-slider/tiny-slider.min.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/reey-font/stylesheet.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/owl-carousel/owl.carousel.min.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/owl-carousel/owl.theme.default.min.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/twentytwenty/twentytwenty.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/vendors/bxslider/css/jquery.bxslider.css?v=0.2')?>" />

    <!-- template styles -->
    <link rel="stylesheet" href="<?=URL::to('public/assets/css/aivons.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/assets/css/aivons-responsive.css')?>" />
    <link rel="stylesheet" href="<?=URL::to('public/plugin/fontawesome/css/all.css')?>" />

    <!-- RTL Styles -->
    <link rel="stylesheet" href="<?=URL::to('public/assets/css/aivons-rtl.css')?>">

    <!-- color css -->
    <link rel="stylesheet" id="jssDefault" href="<?=URL::to('public/assets/css/colors/color-default.css')?>">
    <link rel="stylesheet" id="jssMode" href="<?=URL::to('public/assets/css/modes/aivons-normal.css')?>">

    <!-- toolbar css -->
    <link rel="stylesheet" href="<?=URL::to('public/assets/css/aivons-toolbar.css')?>">
    <link rel="stylesheet" href="<?=URL::to('public/plugin/sweetalert2/sweetalert2.min.css')?>">
    <script>
        const _URL='<?=URL::to('/')?>';
    </script>
    <style>
        .modal-login {
            color: #636363;
            width: 350px;
            margin: 80px auto 0;
        }
        .modal-login .modal-content {
            padding: 20px;
            border-radius: 5px;
            border: none;
        }
        .modal-login .modal-header {
            border-bottom: none;
            position: relative;
            justify-content: center;
        }
        .modal-login h4 {
            text-align: center;
            font-size: 26px;
            margin: 30px 0 -15px;
        }
        .modal-login .form-control:focus {
            border-color: #70c5c0;
        }
        .modal-login .form-control, .modal-login .btn {
            min-height: 40px;
            border-radius: 3px;
        }
        .modal-login .close {
            position: absolute;
            top: -5px;
            right: -5px;
        }
        .modal-login .modal-footer {
            background: #ecf0f1;
            border-color: #dee4e7;
            text-align: center;
            justify-content: center;
            margin: 0 -20px -20px;
            border-radius: 5px;
            font-size: 13px;
        }
        .modal-login .modal-footer a {
            color: #999;
        }
        .modal-login .avatar {
            position: absolute;
            margin: 0 auto;
            left: 0;
            right: 0;
            top: -70px;
            width: 95px;
            height: 95px;
            border-radius: 50%;
            z-index: 9;
            background: #00c1e2;
            padding: 15px;
            box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.1);
        }
        .modal-login .avatar img {
            width: 100%;
        }
        .modal-login .btn {
            color: #fff;
            border-radius: 4px;
            background: #00c1e2;
            text-decoration: none;
            transition: all 0.4s;
            line-height: normal;
            border: none;
        }
        .modal-login .btn:hover, .modal-login .btn:focus {
            background: #009cb6;
            outline: none;
        }
        .trigger-btn {
            display: inline-block;
            margin: 100px auto;
        }
    </style>
    <style>

        #loader-menor{
            position: fixed;
            top: 0;
            left: 0;
            z-index: 9999;
            width: 100%;
            height: 100%;
            display: none;
            background-color: #ffffff96;
            line-height: 100vh;
            text-align: center;
        }
    </style>
    <style type="text/css">
        @keyframes ldio-5fswx0mgej3 {
            0% { transform: translate(-50%,-50%) rotate(0deg); }
            100% { transform: translate(-50%,-50%) rotate(360deg); }
        }
        .ldio-5fswx0mgej3 div {
            position: absolute;
            width: 120px;
            height: 120px;
            border: 20px solid #00c1e2;
            border-top-color: transparent;
            border-radius: 50%;
        }
        .ldio-5fswx0mgej3 div {
            animation: ldio-5fswx0mgej3 1s linear infinite;
            top: 100px;
            left: 100px
        }
        .loadingio-spinner-rolling-470f67c8yf3 {
            width: 200px;
            height: 200px;
            display: inline-block;
            overflow: hidden;
            background: rgba(NaN, NaN, NaN, 0);
        }
        .ldio-5fswx0mgej3 {
            width: 100%;
            height: 100%;
            position: relative;
            transform: translateZ(0) scale(1);
            backface-visibility: hidden;
            transform-origin: 0 0; /* see note above */
        }
        .ldio-5fswx0mgej3 div { box-sizing: content-box; }
        /* generated by https://loading.io/ */
    </style>