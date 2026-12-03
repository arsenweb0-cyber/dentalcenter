<?php 
  $activo = 'sandra-paola';
  $qr = 'img/perfiles/sandra-paola/qr_img.png';
  include 'layouts/header.php';
?>
	<section class="bg1">
		<div class="fluid_container">
			<div class="logo">
				<img src="img/logo.png">
			</div>
		</div>
	</section>

	<section class="bg2">
		<div class="container">
			<div class="fluid_container">
				<div class="circle">
					<img src="img/perfiles/sandra-paola/foto-perfil.png">
				</div>
				<h1 class="sinkin_b">C.D.E.O. SANDRA PAOLA CARREON</h1>
				<h2 class="sinkin_m">Cirujano Dentista, Especialista en Odontopediatría</h2>
				<br>
				<p class="btn">
					<a href="https://wa.me/527771888576" target="_blank"> <i class="fab fa-whatsapp"></i> ENVIARME UN WHATSAPP</a>
				</p>
				<p class="btn">
					<a href="tel:7773103654"> <i class="fa fa-phone-alt"></i> LLAMAR A LA CLÍNICA</a>
				</p>
				<br>
				<p class="btn">
					<a href="mailto:contacto@dentalcentercuernavaca.com"> <i class="fa fa-envelope"></i> ENVIARME UN CORREO</a>
				</p>
				<p class="btn">
					<a href="https://www.dentalcentercuernavaca.com/" target="_blank"> <i class="fas fa-globe"></i> VISITAR PÁGINA WEB</a>
				</p>
				<p class="btn">
                    <a href="#" data-fancybox data-src="#FICHA"> <i class="fa fa-user"></i> SOBRE MÍ</a>
				</p>
				<p class="btn">
					<a href="vcards?vcard=sandra-paola"> <i class="fas fa-id-card"></i> GUARDAR MI CONTACTO</a>
				</p>
				<div class="social">
					<a href="https://www.facebook.com/healteeth/" target="_blank" class="fb icon">
						<i class="fab fa-facebook-f"></i>
					</a>
					<a href="https://www.instagram.com/dentalcentercuerna/" target="_blank" class="ig icon">
						<i class="fab fa-instagram"></i>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!--<section class="bg2 templ2">
		<div class="container">
			<div class="fluid_container">
				<div class="circle">
					<img src="img/perfiles/monserrath-rodriguez/foto-perfil.png">
				</div>
				<h1 class="sinkin_b">C.D. Monserrath Rodríguez Leines</h1>
				<h2 class="sinkin_m">Cirujano Dentista.</h2>
				<br>
				<p class="btn">
					<a href="https://wa.me/527771888576" target="_blank"> ENVIARME UN WHATSAPP</a>
					<!--<a href="https://wa.me/527772168338" target="_blank"> ENVIARME UN WHATSAPP</a>--
				</p>
				<p class="btn">
					<a href="tel:7773103654">LLAMAR A LA CLÍNICA</a>
				</p>
				<br>
				<p class="btn">
					<a href="mailto:contacto@dentalcentercuernavaca.com"> ENVIARME UN CORREO</a>
				</p>
				<p class="btn">
					<a href="https://www.dentalcentercuernavaca.com/" target="_blank"> VISITAR PÁGINA WEB</a>
				</p>
				<!--<p class="btn">
					<a href="https://www.dentalcentercuernavaca.com/liliana-lopez-maldonado" target="_blank"> <i class="fa fa-user"></i> SOBRE MÍ</a>
				</p>
				<p class="btn">
					<a href="vcards?vcard=liliana-lopez-maldonado"> <i class="fas fa-id-card"></i> GUARDAR MI CONTACTO</a>
				</p>--
				<div class="social">
					<a href="https://www.facebook.com/healteeth/" target="_blank" class="fb icon">
						<i class="fab fa-facebook-f"></i>
					</a>
					<a href="https://www.instagram.com/dentalcentercuerna/" target="_blank" class="ig icon">
						<i class="fab fa-instagram"></i>
					</a>
				</div>
				<p class="btn btn1">
					<a href="vcards?vcard=monserrath-rodriguez" class="btn-solid">GUARDAR MI CONTACTO</a>
				</p> 
			</div>
		</div>
	</section>-->

	<section class="bg3" data-type="background" data-speed="10">
		<div class="container">
			<div class="fluid_container">
				<p class="ss sinkin_b">SOBRE MÍ</p>
				<hr>
				<p class="ss1 sinkin_m">Cédula 12463900 Cirujano Dentista</p>
				<p class="ss1 sinkin_m">Cédula 13525972 Especialista en Odontopediatría</p>

				<ul> 
					<li class="ss1 lato">Cinco años de experiencia en sector privado</li> 
					<li class="ss1 lato">Dos años de experiencia como especialidad en Odontopediatría</li> 
					<li class="ss1 lato">Acreditada en Reacciones Anafilácticas y RCP en Odontopediatría</li> 
				</ul>
			</div>
			<div class="txt">
				<p class="ss2 sinkin_sb">
					<a href="https://wa.me/527771888576" target="_blank">
						<span class="icon">
							<i class="fab fa-whatsapp"></i>
						</span>
						777 188 8576
					</a> 
				</p>
				<p class="ss2 sinkin_sb">
					<a href="tel:7773103654">
						<span class="icon">
							<i class="fa fa-phone-volume"></i>
						</span>
						777 310 3654
					</a>
				</p>
				<p class="ss2 sinkin_sb">
					<a href="mailto:contacto@dentalcentercuernavaca.com">
						<span class="icon">
							<i class="far fa-envelope"></i>
						</span>
						contacto@dentalcentercuernavaca.com
					</a>
				</p>
			</div>
		</div>
	</section>

	<?php include 'layouts/servicios-template2.php'; ?>

	<section class="bg6 tmpl-2">
		<div class="container">
			<div class="fluid_container">
				<div class="form">
					<p class="ss2 sinkin_b">CONTACTO</p>
					<hr>
					<form action="process/" method="post">
						<div class="form_group">
							<input name="Field1" type="text" class="inps" placeholder="Nombre">
						</div>
						<div class="form_group">
							<input name="Field2" type="text" class="inps" placeholder="Apellido">
						</div>
						<br>
						<div class="form_group">
							<input name="Field3" type="text" class="inps" placeholder="Teléfono">
						</div>
						<div class="form_group">
							<input name="Field4" type="text" class="inps" placeholder="Email">
						</div>
						<textarea name="Field5" class="inps-txt" placeholder="Mensaje"></textarea>
						<div class="oculto">
							<input type="text" name="campo_verificar" value="">
							<input type="text" name="form_name" value="sandra-paola">
						</div>
						<input type="submit" class="inps-sb" value="ENVIAR">
					</form>
				</div>
			</div>
		</div>
	</section>
	<?php include 'layouts/mapa.php'; ?>

	<div class="ficha" id="FICHA">
        <div class="fluid-container">
            <div class="center">

				<div class="tt">
					<p class="ss sinkin_b">C.D.E.O. SANDRA PAOLA CARREON</p> 

					<hr>
					<br>

					<p class="ss1 lato">Cédula 12463900 Cirujano Dentista</p> <br>
					<p class="ss1 lato">Cédula 13525972 Especialista en Odontopediatría</p> <br>

					<hr class="hr1">

						<ul> 
							<li>Cinco años de experiencia en sector privado</li> 
							<li><i class="fa fa-circle"></i></li>
							<li>Dos años de experiencia como especialidad en Odontopediatría</li> 
							<li><i class="fa fa-circle"></i></li>
							<li>Acreditada en Reacciones Anafilácticas y RCP en Odontopediatría</li>
						</ul>

					<hr class="hr1">

				</div>

            </div>
        </div>
    </div>

<?php include 'layouts/footer.php'; ?>