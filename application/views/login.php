<?php 
	if(isset($_GET['rel'])) {
		$rel = $_GET['rel'];
	} else {
		$rel = '';
	}
?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="UTF-8">
		<meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
			<title>Iniciar Sesión | Instituto Latino Americano Cuernavaca</title>

		<!-- General CSS Files -->
		<link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/fontawesome/css/all.min.css">

		<!-- CSS Libraries -->

		<!-- Template CSS -->
		<link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/css/style.css">
		<link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/css/components.css">
		<style>
			.card.card-primary {
				border-top: 2px solid #00355f;
			}
			.btn-primary, .btn-primary.disabled {
				box-shadow: 0 2px 6px #acb5f6;
				background-color: #00355f;
				border-color: #00355f;	
			}
			.btn:not(.btn-social):not(.btn-social-icon):active, .btn:not(.btn-social):not(.btn-social-icon):focus, .btn:not(.btn-social):not(.btn-social-icon):hover {
				background-color: #fff!important;
				border-color: #00355f!important;
				color: #00355f!important;
			}
			a {
				font-size: 16px;
				color: #006ad2!important;	
			}
		</style>
	</head>

	<body>
	<div id="app">
		<section class="section">
			<div class="container mt-5" style="margin-bottom: 3rem!important;">
				<div class="row">
					<div class="col-12 col-md-10 offset-md-1 col-lg-10 offset-lg-1">
						<div class="login-brand">
							<div class="login-brand">
				              <img src="<?= base_url('latino/img/'); ?>logo.png" alt="logo" width="100">
				            </div>
							Instituto Latino Americano Cuernavaca
						</div>

						<div class="card card-primary">
							<div class="row m-0">
								<div class="col-12 col-md-12 col-lg-5 p-0">
									<div class="card-header text-center"><h4>Iniciar Sesión</h4></div>
									<div class="card-body">
										<form action="<?= base_url('login/verify'); ?>" method="POST">
											<div class="form-group floating-addon">
												<label>Email</label>
												<div class="input-group">
													<div class="input-group-prepend">
														<div class="input-group-text">
															<i class="fas fa-envelope"></i>
														</div>
													</div>
													<input type="email" class="form-control" name="email" required>
												</div>
											</div>

											<div class="form-group floating-addon">
												<label>Contraseña</label>
												<div class="float-right">
													<a href="<?= base_url('login/resetpassword'); ?>" class="text-small">
														¿Olvidaste tu contraseña?
													</a>
							                    </div>
												<div class="input-group">
													<div class="input-group-prepend">
														<div class="input-group-text">
															<i class="fas fa-key"></i>
														</div>
													</div>
													<input type="password" class="form-control" name="password" required>
												</div>
											</div>
											<input type="hidden" name="rel" value="<?= $rel; ?>">

											<div class="form-group text-right">
												<button type="submit" class="btn btn-round btn-lg btn-primary">
													Iniciar Sesión
												</button>
											</div>
										</form>
										<?php if(isset($ms)) {?>
					                      <div class="invalid-feedback" style="display: inline-block;">
					                        <h6><?= $ms; ?></h6>
					                      </div>
					                    <?php } ?>
					                    <?php if(isset($mss)) {?>
					                      <div class="valid-feedback" style="display: inline-block;">
					                        <h6><?= $mss; ?></h6>
					                      </div>
					                    <?php } ?>
									</div>
								</div>
								<div class="col-12 col-md-12 col-lg-7 p-0" style="background-image: url(<?= base_url('source/learning-education-leisure-hobby-and-modern-technologies-cheerful-positive-teenage-girl-sitting-at-desk-in-her-room-making-notes-in-her-diary.jpg'); ?>); background-size: cover; background-position: center center;">
								</div>
							</div>
						</div>
						<?php if($rel != '') {?>
							<div class="mt-5 text-muted text-center">
								¿Aún no tienes una cuenta? <a href="<?= base_url('login/registrarse?rel='.$rel); ?>">Registrate aquí</a>
							</div>
						<?php } else {?>
							<div class="mt-5 text-muted text-center">
								¿Aún no tienes una cuenta? <a href="<?= base_url('login/registrarse'); ?>">Registrate aquí</a>
							</div>
						<?php } ?>
					</div>
				</div>
			</div>
		</section>
	</div>

	<!-- General JS Scripts -->
	<script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/jquery.min.js"></script>
	<script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/popper.js"></script>
	<script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/tooltip.js"></script>
	<script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/bootstrap/js/bootstrap.min.js"></script>
	<script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/nicescroll/jquery.nicescroll.min.js"></script>
	<script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/moment.min.js"></script>
	<script src="<?= base_url('theme/admin/dist/'); ?>assets/js/stisla.js"></script>

	<!-- Page Specific JS File -->
	<script src="<?= base_url('theme/admin/dist/'); ?>assets/js/page/utilities-contact.js"></script>

	<!-- Template JS File -->
	<script src="<?= base_url('theme/admin/dist/'); ?>assets/js/scripts.js"></script>
	<script src="<?= base_url('theme/admin/dist/'); ?>assets/js/custom.js"></script>
	</body>
</html>
