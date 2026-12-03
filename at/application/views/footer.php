
        </main>

        <footer>
            <div class="center">
                <div class="row">
                    <div class="col lf">
                        <img src="<?= base_url(); ?>theme/img/logo_footer.png" alt="Healteeth Dental Center">
                    </div>
                    <div class="col rg">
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

        <!-- HOME -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.touchswipe/1.6.4/jquery.touchSwipe.min.js"></script>
        <script src="<?= base_url(); ?>theme/js/jquery.liquid-slider.min.js"></script>
        <script src="<?= base_url(); ?>theme/js/jquery.simplyscroll.js"></script>
        <script>
            $('#main-slider').liquidSlider({
                autoSlide: true,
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
        <script src="<?= base_url();?>theme/plugin/fancybox-3.0/dist/jquery.fancybox.min.js"></script>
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
    </body>
</html>
