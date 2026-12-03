<!doctype html>
<html class="no-js" lang="es">
    <head>
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-5Q6TS9H');</script>
        <!-- End Google Tag Manager -->

        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title><?php if (isset($title)) { echo $title; }?></title>
        <meta name="description" content="<?php if (isset($descripcion)) { echo $descripcion; }?>">
        <meta name="keywords" content="<?php if (isset($keywords)) { echo $keywords; }?>">
        <meta name="author" content="Nodo5®">
        <meta content="index, follow" name="robots">
        <meta name="Googlebot" content="index,follow">
        <meta name="revisit-after" content="3 days">
        <meta name="rating" content="general">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- OPEN GRAPH -->
        <meta property="og:title" content="<?php if(isset($og_title)) { echo $og_title; } ?>" />
        <meta property="og:type" content="website"/>
        <meta property="og:url" content="<?php if(isset($og_url)) { echo $og_url; } ?>"/>
        <meta property="og:image" content="<?php if(isset($og_image)) { echo $og_image; } ?>"/>
        <meta property="og:description" content="<?php if(isset($og_description)) { echo $og_description; } ?>" />

        <link rel="apple-touch-icon" href="<?= base_url(); ?>theme/apple-touch-icon.png">
        <!-- Place favicon.ico in the root directory -->
        <link rel="shortcut icon" href="<?= base_url(); ?>theme/favicon.png" type="image/x-icon">
		    <link rel="icon" href="<?= base_url(); ?>theme/favicon.png" type="image/x-icon">

        <link rel="stylesheet" href="<?= base_url(); ?>theme/css/main.css?<?php echo date('Y-m-d H:i:s'); ?>">

        <link rel="stylesheet" href="<?= base_url(); ?>theme/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?= base_url();?>theme/plugin/bxslider/jquery.bxslider.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
    <body>
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5Q6TS9H"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->

        <!--[if lt IE 8]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->
        <!-- SCRIPT PARA SUBIR  -->
        <div class="fix-top" id="ir-top">
            <i class="fa fa-arrow-up"></i>
        </div>
        <!-- SCRIPT PARA SUBIR  -->
        <!-- <div class="whatsapp--widget">
            <a href="https://wa.me/527771888576" target="_blank">
                <i class="fa fa-whatsapp"></i>
            </a>
        </div> -->
        
        <a href="https://api.whatsapp.com/send?phone=527771888576&text=%C2%A1Hola,%20me%20gustar%C3%ADa%20recibir%20m%C3%A1s%20informaci%C3%B3n.%20Pueden%20atenderme%20por%20favor?" target="_blank" class="whatsapp_widget">
            <!-- <div id="whatsapp_widget_minimized"></div> -->
            <div class="fluid_container">
                <div class="header">
                    <img src="<?= base_url('theme/img/icono_whatss_color_1.png'); ?>" class="icon_1">
                    <!-- <div class="cl lf">
                        <img src="<?= base_url('theme/img/icono_whatss_color_1.png'); ?>" class="icon_1 display_whatsapp">
                        <img src="<?= base_url('theme/img/icono_whatss_color_1.png'); ?>" class="icon_2">
                        <img src="<?= base_url('theme/img/whatss_text.png'); ?>" class="logo_text">
                        <p class="ss2 avenir"><span>Nuevo mensaje </span>(1) <i class="fa fa-angle-up"></i></p>
                    </div> -->
                    <!-- <div class="cl rg">
                        <div class="action_whats hash" data-rel="minimized">
                            <div class="make_action_whats">
                                <div class="circle">
                                    <i class="fa fa-minus"></i>
                                </div>
                            </div>
                        </div>
                        <div class="action_whats" data-rel="close">
                            <div class="make_action_whats">
                                <div class="circle">
                                    <i class="fa fa-times"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="clear"></div> -->
                </div>
                <!-- <div class="body">
                    <p class="ss">Hola!</p>
                    <p class="ss1">Será un placer poder ayudarle a resolver todas sus consultas o dudas, pero antes necesitamos que nos indique lo siguiente:</p>
                    <div class="form">
                        <form method="GET" action="https://wa.me/527771888576" target="new" onsubmit="return submitFormWhatsApp(this)">
                            <label>¿Cuál es tu nombre?</label>
                            <input id="whatss_nombre" name="Field1" type="text" value="" class="inps" required>
                            <label>¿Cuál es tu correo?</label>
                            <input id="whatss_mail" name="Field2" type="email" value="" class="inps" required>
                            <input type="hidden" name="text" id="whatss_mssh" value="waiting...">
                            <input type="submit" class="inps-sb" value="INICIAR CHAT">
                        </form>
                    </div>
                </div> -->
            </div>
        </a>
        
        <header <?php //if(isset($fixedMenu) && $fixedMenu == 'activo'){ echo "style='background-color:transparent;position:fixed;'"; } ?> >
            <div class="center">
                <div class="logo">
                    <a href="<?= base_url(); ?>"><img src="<?= base_url(); ?>theme/img/logo_color.png" alt="Healteeth Dental Center"></a>
                </div>
                <nav>
                    <a class="<?php if($activo == 'inicio'){echo 'activo';} ?>" href="<?= base_url(); ?>">Inicio</a>
                    <a class="<?php if($activo == 'nosotros'){echo 'activo';} ?>" href="<?= base_url(); ?>nosotros">Nosotros</a>
                    <a class="<?php if($activo == 'radiologia'){echo 'activo';} ?>" href="<?= base_url(); ?>radiologia">Radiologia</a>
                    <a class="<?php if($activo == 'tratamientos'){echo 'activo';} ?>" href="<?= base_url(); ?>tratamientos">Tratamientos</a>
                    <!--<a class="<?php if($activo == 'cosmetica') {echo 'activo';}?>" href="<?= base_url();?>cosmetica-dental">Cosmética Dental</a>-->
                    <a class="<?php if($activo == 'promociones'){echo 'activo';} ?>" href="<?= base_url(); ?>promociones">Promociones</a>
                    <a class="<?php if($activo == 'blog'){echo 'activo';} ?>" href="<?= base_url(); ?>blog">Blog</a>
                    <a class="<?php if($activo == 'contacto'){echo 'activo';} ?>" href="<?= base_url(); ?>#CONTACTO">Contacto</a>

                </nav>
                <div class="search">
                    <a target="_blank" href="https://www.facebook.com/healteeth/" class="face"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                    <a target="_blank" href="https://www.instagram.com/dentalcentercuerna/" class="ig"><i class="fa fa-instagram" aria-hidden="true"></i></a>

                    <a href="#" class="buscar" data-rel="FORMBUSCAR"><i class="fa fa-search" aria-hidden="true"></i></a>
                </div>
                <form class="form" id="FORMBUSCAR"  method="GET" action="https://www.google.es/search" target="new">
                    <input type=hidden name=ie value=UTF-8 />
                    <input type=hidden name=oe value=UTF-8 />
                    <a href="#" class="close" data-rel="FORMBUSCAR"><i class="fa fa-times-circle" aria-hidden="true"></i></a>
                    <input id="s" name="q" type="text" class="inps" placeholder="Buscar..." required>
                    <input type=hidden name=domains value="http://google.com.mx" />
                    <input type=hidden name=sitesearch value="http://google.com.mx" />
                    <input type="submit" id="x" name="btnG" class="inps-sb" value="Buscar">
                </form>
                <div class="clear"></div>
                <div class="soloenmoviles menue">
                    <div class="btns">
                        <a href="<?= base_url(); ?>" title="Healteeth Dental Care"><img src="<?= base_url(); ?>theme/img/logo_color.png" alt="Logo" class="logotipo"></a>
                    </div>
                    <div class="raya">
                        <a target="_blank" href="https://www.facebook.com/healteeth/"><i class="fa fa-facebook-square" aria-hidden="true"></i></a>
                        <a target="_blank" href="https://www.instagram.com/dentalcentercuerna/"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                        <!-- <a href="javascript:;" class="abrir" data-rel="FORMBUSCAR"><i class="fa fa-search" aria-hidden="true"></i></a> -->
                        <a id="mostrar-menu" href="javascript:;"><i class="fa fa-bars"></i><i class="fa fa-times" aria-hidden="true"></i></a>
                    </div>
                    <div class="clear"></div>
                </div>
            </div>
        </header>

        <main>
