<section class="bg17 bg23" style="background-image:url(<?= base_url(); ?>theme/img/portada-tratamientos.jpg);">
	<div class="fluid-container">
     <div class="center">
      <h1 class="tt1 ama">Nuestros Tratamientos</h1>
      <p class="tt sk_lg">La prevención y enseñar al paciente es la mejor arma<br> contra la enfermedad.</p>
    </div>
  </div>
</section>

<section class="bg24">
  <div class="center">
     <!-- BLANQUEAMIENTO -->
     <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s3_1.png" alt="">
        <h2 class="sk_sem">Blanqueamiento</h2>
        <p class="ss1 lato">Tienes dientes amarillentos por fumar o tomar café? ¿Simplemente quieres lucir mejor? ¡El blanquemiento es la opción!</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 16; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/cosmetica/blanqueamiento/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="blanqueamiento">
                <img src="<?= base_url();?>theme/img/cosmetica/blanqueamiento/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    <!-- CARILLAS -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s11.png" alt="">
        <h2 class="sk_sem">Carillas Dentales</h2>
        <p class="ss1 lato">El método más rápido para una sonrisa más atractiva... son unas pequeñas láminas que revisten sus dientes originales y por tanto dejan a la vista, una sonrisa mucho más atractiva. </p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 10; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/cosmetica/carillas/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="carillas">
                <img src="<?= base_url();?>theme/img/cosmetica/carillas/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    <!-- CIRUGIA -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s4_1.png" alt="">
	        <h2 class="sk_sem">Cirugía Bucal y Maxilofacial</h2>
        	<p class="ss1 lato">Procedimientos quirúrgicos para poder brindar bienestar y mejoramiento desde el punto de vista funcional y estético.</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 17; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/tratamientos/cirugia/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="cirugia">
                <img src="<?= base_url();?>theme/img/tratamientos/cirugia/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
     <!-- CORONAS -->
     <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s14.png" alt="">
        <h2 class="sk_sem">Coronas Dentales</h2>
        <p class="ss1 lato">¡Rehabilita tu sonrisa! Prótesis que se colocan de manera fija,  se puede utilizar para mejorar el aspecto,  forma o la alineación del diente. Una corona también se puede colocar sobre un implante para lograr la forma y la estructura funcional de un diente.</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 12; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/cosmetica/coronas/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="coronas">
                <img src="<?= base_url();?>theme/img/cosmetica/coronas/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    <!-- SONRISA DIGITAL -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s9_1.png" alt="">
        <h2 class="sk_sem">Diseño de Sonrisa Digital</h2>
        <p class="ss1 lato">¡Recupera tu sonrisa! El viaje de regreso a una hermosa sonrisa, la cual te permite diseñar y crear los dientes de forma natural y con personalidad.</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 17; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/cosmetica/digital/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="digital">
                <img src="<?= base_url();?>theme/img/cosmetica/digital/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    
    <!-- ENDODONCIA -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s17.png" alt="">
        <h2 class="sk_sem">Endodoncia</h2>
        <p class="ss1 lato">No pierdas tus dientes, contamos con el equipo más avanzado. A través de este tratamiento, el odontólogo elimina, de forma total o parcial, la pulpa del diente para posteriormente proceder a su sellado.</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 12; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/tratamientos/endodoncia/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="endodoncia">
                <img src="<?= base_url();?>theme/img/tratamientos/endodoncia/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    <!-- IMPLANTES -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s8_1.png" alt="">
        <h2 class="sk_sem">Implantes</h2>
        <p class="ss1 lato">Recupera tu sonrisa. Al reponer los dientes perdidos por medio de implantes se conserva mayor cantidad de hueso alveolar ya que este se reabsorbe al no recibir ningún tipo de estímulo.</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 19; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/tratamientos/implantes/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="implantes">
                <img src="<?= base_url();?>theme/img/tratamientos/implantes/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    <!-- MICROABRASION -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s2_1.png" alt="">
        <h2 class="sk_sem">Microabrasión</h2>
        <p class="ss1 lato">Otra alternativa para el blanqueamiento dental y remoción de manchas para eliminar pigmentaciones y decoloraciones del esmalte debido a fluorosis dental, por alteraciones de estructura del esmalte como la hipoplasia. Elimina mancha blanca ó  marrón por caries en superficies lisas con un espesor apropiado del esmalte.</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 8; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/cosmetica/microabrasion/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="microabrasion">
                <img src="<?= base_url();?>theme/img/cosmetica/microabrasion/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    
    <!-- ODONTOLOGIA -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s13.png" alt="">
        <h2 class="sk_sem">Odontología General</h2>
        <p class="ss1 lato">Vuelve a masticar con confianza y devuelve la funcionalidad a tu boca con la más alta calidad para rehabilitar la salud y estética.</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 12; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/tratamientos/odontologia/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="odontologia">
                <img src="<?= base_url();?>theme/img/tratamientos/odontologia/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    
		<!-- ORTOPEDIA -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s19.png" alt="">
        <h2 class="sk_sem">Odontopediatría y Ortopedia Maxilar</h2>
        <p class="ss1 lato">Tratamiento dental especializado en niños a partir de un año, hasta los 12 años de edad. Prevención, corrección y tratamiento.</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 24; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/tratamientos/ortopedia/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="ortopedia">
                <img src="<?= base_url();?>theme/img/tratamientos/ortopedia/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    
    <!-- ORTODONCIA -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s1_1.png" alt="">
        <h2 class="sk_sem">Ortodoncia</h2>
        <p class="ss1 lato">¡Para una sonrisa estética y funcional! Corrige tu mordida y disminuye la aparición de problemas bucales y faciales. ¡Mejorando tu sonrisa y realzando tu belleza!</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 24; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/cosmetica/ortodoncia/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="ortodoncia">
                <img src="<?= base_url();?>theme/img/cosmetica/ortodoncia/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    
    <!-- PERIODONCIA -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s16.png" alt="">
        <h2 class="sk_sem">Periodoncia</h2>
        <p class="ss1 lato">Tratamiento y solución a las llamadas enfermedades de las encias. Estas patologías afectan a más de la mitad de la población mayor de 35 años y es la principal causa de pérdida dental en adultos.</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 15; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/tratamientos/periodoncia/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="periodoncia">
                <img src="<?= base_url();?>theme/img/tratamientos/periodoncia/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    
    <!-- PREVENTIVA -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s18.png" alt="">
        <h2 class="sk_sem">Preventiva</h2>
        <p class="ss1 lato">Es mejor prevenir que curar las caries.  Las visitas al dentista son fundamentales si queremos mantener nuestra boca sana.</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 12; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/cosmetica/preventiva/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="preventiva">
                <img src="<?= base_url();?>theme/img/cosmetica/preventiva/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>

    <!-- PROTESIS FIJA -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s20.png" alt="">
        <h2 class="sk_sem">Prótesis Fija</h2>
        <p class="ss1 lato">¡Mejora tu masticación! La prótesis fija se encarga de la restauración por medio de “coronas” sobre dientes o implantes que una vez colocados en boca no se pueden retirar, ya que son cementados o atornillados (implantes).</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 12; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/tratamientos/protesis-fija/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="protesis-fija">
                <img src="<?= base_url();?>theme/img/tratamientos/protesis-fija/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    <!-- PROTESIS REMOVIBLE -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s15.png" alt="">
        <h2 class="sk_sem">Prótesis Removible</h2>
        <p class="ss1 lato">Mejoran la masticación, la estética y el habla. Estos aparatos removibles se sujetan a algunos dientes naturales , es un tratamiento dirigido a reemplazar dientes ausentes, mediante unos aparatos bucales, portadores de dientes artificiales, que se pueden y deben retirar para facilitar la higiene.</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 8; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/tratamientos/protesis-remove/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="protesis-remove">
                <img src="<?= base_url();?>theme/img/tratamientos/protesis-remove/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    <!-- PROTESIS TOTAL -->
    <div class="row">
      <div class="col lf">
        <img src="<?= base_url();?>theme/img/s20.png" alt="">
        <h2 class="sk_sem">Prótesis Total</h2>
        <p class="ss1 lato">Recupera la funcionalidad y estética en tu sonrisa.</p>
      </div>
      <div class="col rg">
        <div class="bxslider">
          <?php for ($i = 1; $i < 11; $i++) { ?>
            <div class="slide">
              <a href="<?= base_url()?>theme/img/tratamientos/protesis-total/lightbox/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>" data-fancybox="protesis-total">
                <img src="<?= base_url();?>theme/img/tratamientos/protesis-total/<?= $i;?>.jpg?<?php echo date('Y-m-d H:i:s'); ?>">
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="clear"></div>
    </div>
  </div>
  </section>

<section class="bg9 bg16">
    <div class="fluid-container">
      <div class="center">
      <p class="tel sk_med"><a href="tel:7773103654">Tel. 777 310 36 54</a></p>
      <p class="dir lato">Av. Morelos 178 Local D-3 Col. Centro, Plaza Esmeralda, Cuernavaca, Morelos.</p>
      <a href="https://goo.gl/FGxme4" class="icon" target="new">
                <img src="<?= base_url('theme/img/maps.png'); ?>">
            </a>
            <a href="https://waze.com/ul/h9g37tg9zk" class="icon" target="new">
                <img src="<?= base_url('theme/img/waze.png'); ?>">
            </a>
      <p class="whats lato">No tenemos sucursales.</p>
      <p class="whats lato"><span><img src="<?= base_url(); ?>theme/img/whatsapp2.png" alt="WhatsApp"></span>
        <a href="https://api.whatsapp.com/send?phone=527771888576">777 188 8576</a>
      </p>
      </div>
    </div>
</section>
