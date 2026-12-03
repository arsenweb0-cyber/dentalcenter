<?php
	$user = $this->functions->get_userData($this->session->userdata('id'));
?>
<div class="section">
	<div class="section-header">
		<h1>Perfil</h1>
	</div>
	<div class="section-body">
		<h2 class="section-title">Hola, <?= $user->row('nombre'); ?>!</h2>
		<p class="section-lead">Cambia tu información de usuario.</p>
		<form action="<?= base_url('cms/perfil/editar'); ?>" method="post" autocomplete="off">
			<div class="row">
				<div class="col-sm-12 col-lg-6">
					<div class="card card-primary">
						<div class="card-header">
							<h4>Imagen de Perfil</h4>
						</div>
						<div class="card-body">
							<div class="form-group">
                    			<div class="gallery gallery-md" data-item-height="30">
			                      <?php if($user->row('url_perfil') != '') {?>
			                      	<div class="gallery-item fieldIMGP" data-image="<?= base_url('source/'.$user->row('url_perfil')); ?>" href="<?= base_url('source/'.$user->row('url_perfil')); ?>" style="background-image: url(<?= base_url('source/'.$user->row('url_perfil')); ?>);"></div>
			                      <?php } else {?>
			                      	<div class="gallery-item fieldIMGP" data-image="" href="" style="background-image: url();"></div>
			                      <?php } ?>
			                    </div>
                    			<br>
								<input id="fieldIMGP" type="hidden" class="form-control"  name="url_perfil" readonly value="<?php if($user->row('url_perfil') != '') { echo $user->row('url_perfil'); } ?>">
								<a href="<?= base_url(); ?>filemanager/dialog.php?akey=Ho57ixUz1&type=2&amp;field_id=fieldIMGP&amp;relative_url=1&amp;multiple=0" class="btn btn-primary iframe-btn">Seleccionar imagen</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-12 col-lg-6">
					<div class="card card-primary">
	                    <div class="card-header">
	                      <h4>Editar Datos</h4>
	                    </div>
	                    <div class="card-body">
	                        <div class="row">
	                          <div class="form-group col-md-6 col-12">
	                            <label>Nombre</label>
	                            <input name="nombre" type="text" class="form-control" value="<?= $user->row('nombre'); ?>" required>
	                            <div class="invalid-feedback">
	                              Por favor llena esta campo
	                            </div>
	                          </div>
	                          <div class="form-group col-md-6 col-12">
	                            <label>Apellidos</label>
	                            <input name="apellidos" type="text" class="form-control" value="<?= $user->row('apellidos'); ?>">
	                          </div>
	                        </div>
	                        <div class="row">
	                        	<div class="form-group col-md-6 col-12">
		                        	<label class="label-control">Alias</label>
		                        	<?php
		                        		$alias = $this->db->get('cms_usuarios_alias');
		                        	?>
		                        	<select name="alias" class="form-control">
		                        		<option style="display: none;">Elige un Alias</option>
		                        		<?php foreach ($alias->result() as $key) {
		                        			$is_alias = $this->functions->is_this_alias($user->row('id'), $key->id);
		                        		?>
		                        			<option value="<?= $key->id; ?>" <?php if($is_alias) { echo 'selected'; } ?>><?= $key->alias; ?></option>
		                        		<?php } ?>
		                        	</select>
		                        </div>
		                        <div class="form-group col-md-6 col-12">
		                        	<label class="label-control">Agregar Alias</label>
		                        	<input type="text" name="added_alias" class="form-control">
		                        </div>
								<div class="form-group col-12">
		                        	<label class="label-control">Descripción corta</label>
		                        	<textarea name="descripcion_corta" class="form-control"><?= $user->row('descripcion_corta'); ?></textarea>
		                        </div>
	                        </div>
	                        <div class="row">
	                          <div class="form-group col-md-6 col-12">
	                            <label>Contraseña actual:</label>
	                            <input id="accpassword" data-rel="feed1" name="accpassword" type="password" class="form-control">
	                            <div id="feed1" class="invalid-feedback">
	                              La contraseña es incorrecta
	                            </div>
	                          </div>
	                          <div class="form-group col-md-6 col-12">
	                            <label>Contraseña nueva:</label>
	                            <input name="password" type="password" class="form-control">
	                          </div>
	                        </div>
	                        <input id="ID" type="hidden" name="id" value="<?= $user->row('id'); ?>">
	                    </div>
					</div>
				</div>
				<div class="col-sm-12">
					<div class="card card-primary">
						<div class="card-footer text-right">
	                    	<input type="submit" class="btn btn-primary" value="Guardar cambios">
	                    </div>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>
