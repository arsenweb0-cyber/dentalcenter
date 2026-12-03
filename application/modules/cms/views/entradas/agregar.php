<section class="section">
	<div class="section-header">
		<h1>Publicaciones</h1>
	</div>

	<div class="section-body">
		<h2 class="section-title">Agregar entrada</h2>
		<form action="<?= base_url('cms/entradas/add'); ?>" method="post">
			<div class="row">
				<div class="col-sm-12 col-lg-7">
					<div class="card card-primary">
						<div class="card-body">
							<div class="form-group">
								<label class="label-control">Titulo</label>
								<input name="titulo" type="text" class="form-control" required>
							</div>
							<div class="form-group">
								<label class="label-control">Contenido</label>
								<textarea name="contenido" id="summernote_post"></textarea>
								<input type="hidden" id="fieldIMGEDITOR">
							</div>
						</div>
					</div>
					<div class="card card-primary">
						<div class="card-header">
							<h4>Imagen Destacada</h4>
							<small>(Tamaño recomendado de 1123px de ancho / Peso menor a 1MB)</small>
						</div>
						<div class="card-body">
							<div class="form-group">
								<div class="gallery gallery-fw" data-item-height="100">
								<div class="gallery-item fieldIMG" data-image="" href="" style="background-image: url();"></div>
								</div>
								<br>
								<input id="fieldIMG" type="hidden" class="form-control" value="" name="url_destacada" readonly>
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
								<input name="og_title" type="text" class="form-control" required>
							</div>
							<div class="form-group">
								<label class="label-control">Descripción</label>
								<textarea name="og_description" class="form-control"></textarea>
							</div>
							<div class="form-group">
							<label class="label-control">Imagen</label>
								<div class="gallery gallery-fw" data-item-height="100">
								<div class="gallery-item fieldIMG2" data-image="" href="" style="background-image: url();"></div>
								</div>
								<br>
								<input id="fieldIMG2" type="hidden" class="form-control" value="" name="og_image" readonly>
								<a href="<?= base_url(); ?>filemanager/dialog.php?akey=Ho57ixUz1&type=2&amp;field_id=fieldIMG2&amp;relative_url=1&amp;multiple=0" class="btn btn-primary iframe-btn">Seleccionar imagen</a>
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
										<input type="text" name="fec_pub" class="form-control datepicker" value="<?= date("Y-m-d"); ?>">
									</div>
								</div>
								<div class="col-xs-12 col-lg-6">
									<div class="form-group">
										<label class="label-control">Hora</label>
										<input type="text" name="hor_pub" id="timepicker" class="form-control" value="<?= date("H:i:s"); ?>">
									</div>
								</div>
							</div>
						</div>
						<div class="card-body">
							<div class="form-group">
								<label class="label-control">Guardar datos como:</label>
								<select class="form-control" name="status_select">
									<option value="1" selected>Publico</option>
									<option value="2">Draft</option>
								</select>
							</div>
							<div class="row">
								<div class="col col-xs-12 col-lg-6">
									<a href="<?= base_url('cms/entradas'); ?>" class="btn btn-outline-secondary">Cancelar</a>
								</div>
								<div class="col col-xs-12 col-lg-6 text-right">
									<input type="submit" class="btn btn-primary" value="Guaradar datos">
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
								 ?>
									<div class="custom-switches-stacked mt-2">
										<label class="custom-switch">
											<input type="checkbox" name="categoria[]" value="<?= $key->id; ?>" class="custom-switch-input">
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
								 ?>
									<div class="custom-switches-stacked mt-2">
	                  <label class="custom-switch">
	                    <input type="checkbox" name="etiqueta[]" value="<?= $key->id; ?>" class="custom-switch-input">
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
		</form>
	</div>
</section>
<?php $this->load->view('entradas/modals'); ?>
