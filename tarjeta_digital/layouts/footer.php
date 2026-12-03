      </main>
      <footer>
        <div class="container">
        <?php if(isset($qr)) {?><a href="<?= $qr; ?>" data-fancybox class="sinkin_m">VER CÓDIGO QR DE ESTA TARJETA |</a><?php } ?> <a href="https://nodo5.com/" target="_blank" class="sinkin_m">NODO 5<sup>®</sup></a>
        </div>
      </footer>
      <!-- SCRIPT -->
      <script src='https://code.jquery.com/jquery-1.12.0.min.js'></script>
      <!-- PARALLAX -->
      <script src='js/scripts.js'></script>

      <script src='js/plugins.js'></script>
      <script src='js/main.js'></script>

      <script src='js/viewportchecker.js'></script>
      <script src='js/jquery.transit.js'></script>

      <script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js" defer></script>

      <!-- FUNCIÓN PARA CAMPO DE TELÉFONOS USAR onkeypress="return isNumberKey(event)" -->
      <script language="Javascript">
        function isNumberKey(evt){
          var charCode = (evt.which) ? evt.which : event.keyCode
          if (charCode > 31 && (charCode < 48 || charCode > 57))
          return false;
          return true;
        }
      </script>

      <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.min.js"></script>
      <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.plugins.min.js"></script>

      <script>
        $(window).on('load',function(){
          var device = (/android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini/i.test(navigator.userAgent.toLowerCase()));
          if(!device){$('.animate').viewportChecker();}
          
          $('.lazy').Lazy({
            combined: true,
            delay: 5000,
            effect: "fadeIn",
            effectTime: 1000,
            threshold: 0,
            afterLoad: function(element) {
            },
          });

          if($(window).width() < 1025) {
            $('.lazy_mobile').Lazy({
              combined: true,
              delay: 5000,
              effect: "fadeIn",
              effectTime: 1000,
              threshold: 0,
              afterLoad: function(element) {
              },
            });
          }
        });
      </script>
      <script>
        function submitForm(a) {
            $('.loader').fadeIn();
            return true;
        }
      </script>
    </body>
</html>