<section class="section">
	<div class="section-header">
		<h1>Publicaciones</h1>
	</div>

	<div class="section-body">
		<h2 class="section-title">Editar Entrada</h2>
		<form action="<?= base_url('cms/entradas/edit'); ?>" method="post">
			<div class="row">
				<div class="col-sm-12 col-lg-7">
					<div class="card card-primary">
						<div class="card-body">
							<div class="form-group">
								<label class="label-control">Titulo</label>
								<input name="titulo" type="text" class="form-control" value="<?= $entrada->row('titulo'); ?>" required>
							</div>
							<div class="form-group">
								<label class="label-control">Contenido</label>
								<textarea name="contenido" id="summernote_post"><?= $entrada->row('contenido'); ?></textarea>
								<input type="hidden" id="fieldIMGEDITOR">
							</div>
						</div>
					</div>
					<div class="card card-primary">
						<div class="card-header">
							<h4>Imagen Destacada</h4>
						</div>
						<div class="card-body">
							<div class="form-group">
								<div class="gallery gallery-fw" data-item-height="100">
									<div class="gallery-item fieldIMG" data-image="<?= base_url('source/'.$entrada->row('url_destacada')); ?>" href="<?= base_url('source/'.$entrada->row('url_destacada')); ?>" style="background-image: url(<?= base_url('source/'.$entrada->row('url_destacada')); ?>);"></div>
								</div>
								<br>
								<input id="fieldIMG" type="hidden" class="form-control" name="url_destacada" value="<?= $entrada->row('url_destacada'); ?>" readonly>
								<a href="<?= base_url(); ?>filemanager/dialog.php?akey=Ho57ixUz1&type=2&amp;field_id=fieldIMG&amp;relative_url=1&amp;multiple=0" class="btn btn-primary iframe-btn">Seleccionar imagen</a>
							</div>
						</div>
					</div>
					<div class="card card-primary">
						<div class="card-header">
							<h4>SEO de la entrada</h4>
						</div>
						<div class="card-body">
							<div class="form-group">
								<label class="label-control">Titulo</label>
								<input name="og_title" type="text" class="form-control" value="<?= $open_graph->row('og_title'); ?>" required>
							</div>
							<div class="form-group">
								<label class="label-control">Descripción</label>
								<textarea name="og_description" class="form-control"><?= $open_graph->row('og_description'); ?></textarea>
							</div>
							<div class="form-group">
							<label class="label-control">Imagen</label>
								<div class="gallery gallery-fw" data-item-height="100">
								<div class="gallery-item fieldIMG2" data-image="<?= base_url('source/'.$open_graph->row('og_image')); ?>" href="" style="background-image: url();"></div>
								</div>
								<br>
								<input id="fieldIMG2" type="hidden" class="form-control" value="<?= $open_graph->row('og_image'); ?>" name="og_image" readonly>
								<a href="<?= base_url(); ?>filemanager/dialog.php?akey=Ho57ixUz1&type=2&amp;field_id=fieldIMG2&amp;relative_url=1&amp;multiple=0" class="btn btn-primary iframe-btn">Seleccionar imagen</a>
							</div>
						</div>
					</div>
					<div class="card card-primary" style="display: none;">
						<div class="card-header">
							<h4>Autor</h4>
						</div>
						<div class="card-body">
							<div class="form-group">
								<select name="author" class="form-control">
									<?php 
										$autores = $this->db->get('cms_usuarios_alias');
										$autor = $this->functions->get_post_autor($entrada->row('id'));

										foreach($autores->result() as $value) {
									?>
									<option value="<?= $value->id; ?>" <?php if($value->id == $autor->row('id')) { echo 'selected'; } ?>>
										<?= $value->alias; ?>
									</option>
									<?php } ?>
								</select>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-12 col-lg-5">
					<div class="card card-primary">
						<div class="card-header">
							<h4>Fecha de Publicación</h4>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-xs-12 col-lg-6">
									<div class="form-group">
										<label class="label-control">Fecha</label>
										<input type="text" name="fec_pub" class="form-control datepicker" value="<?= $entrada->row('fec_pub'); ?>">
									</div>
								</div>
								<div class="col-xs-12 col-lg-6">
									<div class="form-group">
										<label class="label-control">Hora</label>
										<input type="text" name="hor_pub" id="timepicker" class="form-control" value="<?= $entrada->row('hor_pub'); ?>">
									</div>
								</div>
							</div>
						</div>
						<div class="card-body">
							<div class="form-group">
								<label class="label-control">Guardar datos como:</label>
								<select class="form-control" name="status_select">
									<option style="display: none;"></option>
									<option value="1" <?php if($entrada->row('status') == '1') { echo 'selected';} ?>>Publico</option>
									<option value="0" <?php if($entrada->row('status') == '0') { echo 'selected';} ?>>Draft</option>
								</select>
							</div>
							<div class="row">
								<div class="col col-xs-12 col-lg-6">
									<a href="<?= base_url('cms/entradas'); ?>" class="btn btn-outline-secondary">Cancelar</a>
								</div>
								<div class="col col-xs-12 col-lg-6 text-right">
									<input type="submit" class="btn btn-primary" value="Actualizar">
								</div>
							</div>
						</div>
					</div>
					<div class="card card-primary">
						<div class="card-header">
							<h4>Categorías</h4>
						</div>
						<div class="card-body" style="height: 225px; overflow-y: scroll;">
							<div class="form-group" id="CAT-LIST">
								<?php
									$categorias = $this->db->get('cms_categorias');

									if($categorias->num_rows() > 0) {
										foreach ($categorias->result() as $key) {
                      $termmeta_bool = $this->functions->check_termmeta($entrada->row('id'), $key->id, 'entrada_categoria');
								 ?>
									<div class="custom-switches-stacked mt-2">
	                  <label class="custom-switch">
	                    <input type="checkbox" name="categoria[]" value="<?= $key->id; ?>" class="custom-switch-input" <?php if($termmeta_bool) { echo 'checked'; } ?>>
	                    <span class="custom-switch-indicator"></span>
	                    <span class="custom-switch-description"><?= $key->nombre; ?></span>
	                  </label>
	                </div>
								<?php } } else { echo 'No se han econtrado categorías...'; } ?>
							</div>
						</div>
						<div class="card-footer">
							<button type="button" data-toggle="modal" data-target="#ADD_CAT" class="btn btn-primary">Agregar categoría</button>
						</div>
					</div>
					<div class="card card-primary">
						<div class="card-header">
							<h4>Etiquetas</h4>
						</div>
						<div class="card-body" style="height: 225px; overflow-y: scroll;">
							<div class="form-group" id="TAG-LIST">
								<?php
									$etiquetas = $this->db->get('cms_etiquetas');

									if($etiquetas->num_rows() > 0) {
										foreach ($etiquetas->result() as $key) {
                      $termmeta_bool = $this->functions->check_termmeta($entrada->row('id'), $key->id, 'entrada_etiqueta');
								 ?>
									<div class="custom-switches-stacked mt-2">
	                  <label class="custom-switch">
	                    <input type="checkbox" name="etiqueta[]" value="<?= $key->id; ?>" class="custom-switch-input" <?php if($termmeta_bool) {  echo 'checked'; } ?>>
	                    <span class="custom-switch-indicator"></span>
	                    <span class="custom-switch-description"><?= $key->nombre; ?></span>
	                  </label>
	                </div>
								<?php } } else { echo 'No se han econtrado etiquetas...'; } ?>
							</div>
						</div>
						<div class="card-footer">
							<button type="button" data-toggle="modal" data-target="#ADD_TAG" class="btn btn-primary">Agregar etiqueta</button>
						</div>
					</div>
				</div>
			</div>
      		<input type="hidden" name="id" value="<?= $entrada->row('id'); ?>">
		</form>
		<div class="row">
			<div class="col-12">
				<div class="card card-primary">
					<div class="card-header">
						<h4>Revisiones</h4>
					</div>
					<div class="card-body" id="top-5-scroll" tabindex="2" style="height: 315px; overflow: hidden; outline: none;">
						<ul class="list-unstyled list-unstyled-border">
							<?php 
								$revisiones = $this->functions->get_revisitions($entrada->row('id'));

								foreach($revisiones->result() as $value) {
									$user_revision = $this->functions->get_user($value->id_user);
							?>
							<li class="media">
								<?php if($user_revision->row('url_perfil') != '') {?>
									<img alt="image" width="55" src="<?= base_url('source/').$user_revision->row('url_perfil'); ?>" class="mr-3 rounded-circle">
								<?php } else { ?>
									<img alt="image" width="55" src="<?= base_url('theme/admin/dist/assets/img/avatar/avatar-1.png'); ?>" class="mr-3 rounded-circle">
								<?php } ?>
								<div class="media-body">
									<div class="media-title"><?= $value->status; ?></div>
									<div class="mt-1">
										<div class="budget-price">
											<div class="budget-price-label">Fecha del registro: <?= $this->functions->get_date($value->date); ?></div>
										</div>
										<div class="budget-price">
											<div class="budget-price-label">
												Por: <?= $user_revision->row('nombre'); ?> <?= $user_revision->row('apellidos'); ?>
											</div>
										</div>
									</div>
								</div>
							</li>
							<?php } ?>
						</ul>
					</div>
					<div class="card-footer pt-3 d-flex justify-content-center">
						<div class="budget-price justify-content-center">
							<div class="budget-price-square bg-primary" data-width="20" style="width: 20px;"></div>
							<div class="budget-price-label"><?= $this->functions->get_last_revisition($entrada->row('id')); ?></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php $this->load->view('entradas/modals'); ?>
