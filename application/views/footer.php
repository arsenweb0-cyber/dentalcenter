
        </main>

        <footer style="text-align:center;">
            <div class="center">
                <div class="row">
                    <div class="col lf" style="width:auto;vertical-align:middle;">
                        <img src="<?= base_url(); ?>theme/img/logo_footer.png" alt="Healteeth Dental Center">
                    </div>
                    <div class="col" style="width:auto;vertical-align:middle;">
                        <a href="<?= base_url(); ?>theme/aviso-de-privacidad.pdf" target="_blank" style="color:inherit;text-decoration:none;">Aviso de privacidad</a>
                    </div>
                    <div class="col rg" style="width:auto;vertical-align:middle;">
                        <a href="http://nodo5.com" target="new" data-title="Nodo5® Marketing Online">
                          <img src="<?= base_url(); ?>theme/img/nodo5.png" alt="Nodo5® Marketing Online">
                        </a>
                    </div>
                    <div class="clear"></div>
                </div>
            </div>
        </footer>

        <!-- Add your site or application content here -->

        <script src="<?= base_url();?>theme/js/jquery.min.js"></script>
        <script>window.jQuery || document.write('<script src="<?= base_url(); ?>theme/js/vendor/jquery-1.11.3.min.js"><\/script>')</script>
        <script src="<?= base_url(); ?>theme/js/vendor/modernizr-2.8.3.min.js"></script>

        <!-- SCROLL NICE -->
        <script src="<?= base_url(); ?>theme/js/jquery.nicescroll.min.js"></script>

        <!-- PARALLAX -->
        <script src="<?= base_url(); ?>theme/js/scripts.min.js"></script>


        <script src="<?= base_url(); ?>theme/js/plugins.js"></script>
        <script src="<?= base_url(); ?>theme/js/main.js"></script>

        <?php if($activo == 'send_form') {?>
          <script>
            $('#form').submit();
          </script>
        <?php } ?>
        
        <script src="https://cdn.botpress.cloud/webchat/v1/inject.js"></script>
        <script>
          window.botpressWebChat.init({
            "composerPlaceholder": "Atención a Clientes",
            "botConversationDescription": "Antes de escribir un mensaje, espere a ser atendido.",
            "botId": "3ffc8497-7f4c-4d1a-a53b-7aee19bb1681",
            "hostUrl": "https://cdn.botpress.cloud/webchat/v1",
            "messagingUrl": "https://messaging.botpress.cloud",
            "clientId": "3ffc8497-7f4c-4d1a-a53b-7aee19bb1681",
            "webhookId": "42da204d-0add-4859-bfff-237e3274ec93",
            "lazySocket": true,
            "themeName": "prism",
            "botName": "Atención a Clientes",
            "avatarUrl": "https://www.dentalcentercuernavaca.com/theme/img/15358806-0-favicon.png",
            "phoneNumber": "777 188 8576",
            "emailAddress": "contacto@dentalcentercuernavaca.com",
            "website": "https://www.dentalcentercuernavaca.com/",
            "frontendVersion": "v2",
            "useSessionStorage": true,
            "theme": "prism",
            "themeColor": "#2563eb"
          });
        </script>

        <!-- HOME -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.touchswipe/1.6.4/jquery.touchSwipe.min.js"></script>
        <script src="<?= base_url(); ?>theme/js/jquery.liquid-slider.min.js"></script>
        <script src="<?= base_url(); ?>theme/js/jquery.simplyscroll.js"></script>
        <script>
            function submitFormWhatsApp(thisForm) {
                var nombre = thisForm.Field1.value;
                var correo = thisForm.Field2.value;

                if($('#whatss_mssh').val() == 'waiting...') {
                    var mensaje = '¡Buen día! Solicito atención para informes sobre sus servicios. Mi nombre es '+nombre+'. Mi correo electrónico: '+correo+' Espero su respuesta. Gracias.';

                    $('#whatss_mssh').val(mensaje);

                    $(this).submit();
                } else {
                    return true;
                }
            }
            $('#main-slider').liquidSlider({
                autoSlide: true,
                slideEaseDuration: 1000,
                autoSlideInterval: 3000,
            });
            /* FUNCIÓN PARA LOS CARUSELES */
            $("#scroller").simplyScroll({
                pauseOnHover: false,
                speed: 3,
                customClass: 'simply-scroll2',
            });
        </script>
        <script src="<?= base_url();?>theme/plugin/bxslider/jquery.bxslider.js"></script>
        <script type="text/javascript">
          $('.bxslider').bxSlider({
            pager: false,
            maxSlides: 1,
            touchEnabled: false
          });
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
        <?php if($activo == '') {?>
          <script>
            $.fancybox.open([
            {
              src  : "<?= base_url('theme/img/HT-POPUP-HORARIOS-OCT2020-V3.png'); ?>",
            }
            ], {
              loop : false
            });
        </script>
        <?php } ?>
        <script language=Javascript>
            function isNumberKey(evt){
                var charCode = (evt.which) ? evt.which : event.keyCode
                if (charCode > 31 && (charCode < 48 || charCode > 57))
                    return false;
                return true;
            }
        </script>
        <!-- GOOGLE MAPS -->
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBgRhzxnEqr7R-X4rmNoiYwA6oODXy1QKE&callback=initMap" async defer></script>

        <script>
          var marker;
          function initMap() {
            var map = new google.maps.Map(document.getElementById('map'), {
              zoom: 18,
              scrollwheel: true,
              center: {lat: 18.916958894436426, lng: -99.23691630363464},
              mapTypeControl: true,
              mapTypeControlOptions: {
                style: google.maps.MapTypeControlStyle.HORIZONTAL_BAR,
                position: google.maps.ControlPosition.LEFT_TOP
              },
              zoomControl: false,
              zoomControlOptions: {
                position: google.maps.ControlPosition.LEFT_TOP
              },
              scaleControl: true,
              streetViewControl: true,
              streetViewControlOptions: {
                position: google.maps.ControlPosition.RIGHT_BOTTOM
              }
            });

            var contentString = '<div id="content">'+
            '<div id="siteNotice">'+
            '</div>'+
            '<h1 id="firstHeading" class="firstHeading">Healteeth Dental Center</h1>'+
            '<div id="bodyContent">'+
            '<div id="CMAP"><p><b>Tel. 777 310 36 54</b><br>' +
            'Dirección: Av. Morelos 178 Local D-3 Col. Centro,<br>Plaza Esmeralda, Cuernavaca, Morelos.<br>'+
            '<a href="https://goo.gl/jipoif" target="new">¿Cómo Llegar?</a></p></div>'+
            '</div>'+
            '</div>';
            var infowindow = new google.maps.InfoWindow({
              content: contentString
            });

            var image = '<?= base_url(); ?>theme/img/marker.png';
            marker = new google.maps.Marker({
              map: map,
              draggable: true,
              animation: google.maps.Animation.DROP,
              position: {lat: 18.916958894436426, lng: -99.23691630363464},
              icon: image,
              title: '',
            });
            marker.addListener('click', function() {
              infowindow.open(map, marker);
            });
          }
        </script>

        <?php if(isset($load_scripts)) { $this->load->view($load_scripts); } ?>

        <?php if(isset($activo) && $activo == 'tratamientos'){ ?>
          <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
          <script src="<?= base_url(); ?>theme/plugin/before-after-image-viewer/dist/beforeafter.jquery-1.0.0.min.js"></script>

          <script>
           	$('.beforeAfter').beforeAfter({
              // is draggable/swipeable
              movable:true,
              // click image to move the slider
              clickMove:true,
              // always show the slider
              alwaysShow:true,
              // intial position of the slider
              position: 50,
              // opacity between 0 and 1
              opacity: 0.4,
              activeOpacity: 1,
              hoverOpacity: 0.8,

              // slider colors
              separatorColor:'#ffffff',
              bulletColor:'#ffffff',
              arrowColor:'#333333',
            });


            $('.comparacion').owlCarousel({
                loop:true,
                margin:20,
                nav:true,
                dots:true,
                responsive:{
                    0:{
                        items:1,
                        nav:true,
                        dots:true,
                        navText: ["<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-prev.png'>", "<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-next.png'>"],
                    },
                    600:{
                        items:1,
                        nav:true,
                        dots:true,
                        navText: ["<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-prev.png'>", "<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-next.png'>"],
                    },
                    1000:{
                        items:2,
                        nav:true,
                        dots:true,
                        navText: ["<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-prev.png'>", "<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-next.png'>"],
                    }
                }
            })

            $('.carrusel-imagenes').owlCarousel({
                loop:false,
                rewind: true,
                margin:10,
                nav:true,
                dots:true,
                responsive:{
                    0:{
                        items:1,
                        nav:false,
                        dots:true,
                        navText: ["<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-prev-v.png'>", "<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-next-v.png'>"],
                    },
                    600:{
                        items:3,
                        nav:true,
                        dots:true,
                        navText: ["<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-prev-v.png'>", "<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-next-v.png'>"],
                    },
                    1000:{
                        items:3,
                        nav:true,
                        dots:true,
                        navText: ["<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-prev-v.png'>", "<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-next-v.png'>"],
                    },
                    1400:{
                        items:4,
                        nav:true,
                        dots:true,
                        navText: ["<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-prev-v.png'>", "<img src='<?= base_url(); ?>theme/img/tratamientosv2/arrow-next-v.png'>"],
                    }
                }
            })
          </script>

        <?php } ?>
    </body>
</html>
