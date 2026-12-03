<section class="section">
	<div class="section-header">
		<h1>Publicaciones</h1>
		<div class="section-header-button">
			<a href="<?= base_url('cms/entradas/agregar'); ?>" class="btn btn-primary">Añadir nueva</a>
		</div>
	</div>

	<div class="section-body">
		<h2 class="section-title">Entradas</h2>
		<div class="row">
			<div class="col-12">
				<div class="card mb-0">
					<div class="card-body">
						<ul class="nav nav-pills">
							<li class="nav-item">
							<a class="nav-link <?php if(isset($sub_active)) { if($sub_active == 'inicio') { echo 'active'; } } ?>" href="<?= base_url('cms/entradas'); ?>">Todas <span class="badge <?php if(isset($sub_active)) { if($sub_active == 'inicio') { echo 'badge-white'; } else { echo 'badge-primary'; } } ?>"><?= $this->functions->get_active_posts(); ?></span></a>
							</li>
							<li class="nav-item">
								<a class="nav-link <?php if(isset($sub_active)) { if($sub_active == 'draft') { echo 'active'; } } ?>" href="<?= base_url('cms/entradas/draft'); ?>">Draft <span class="badge <?php if(isset($sub_active)) { if($sub_active == 'draft') { echo 'badge-white'; } else { echo 'badge-primary'; } } ?>">
									<?= $this->functions->get_draft_entries(); ?></span>
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link <?php if(isset($sub_active)) { if($sub_active == 'papelera') { echo 'active'; } } ?>" href="<?= base_url('cms/entradas/papelera'); ?>">En papelera <span class="badge <?php if(isset($sub_active)) { if($sub_active == 'papelera') { echo 'badge-white'; } else { echo 'badge-primary'; } } ?>"><?= $this->functions->get_on_recyclebin_entries(); ?></span>
								</a>
							</li>
						</ul>
					</div>
				</div>
            </div>
        </div>
		<div class="row mt-4">
			<div class="col-12">
				<div class="card card-primary">
					<div class="card-header">
						<h4>Listado de entradas</h4>
					</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-striped" id="tableP">
								<thead>
									<tr>
										<th>#</th>
										<th>Imagen</th>
										<th>Titulo</th>
										<th>Fecha de Pulicación</th>
										<th>Author</th>
										<th>Status</th>
										<th>Acciones</th>
									</tr>
								</thead>
							</table>
						</div>
					</div>
					<div class="card-footer">
						<div class="row">
							<div class="col-sm-2" style="text-align: center;">
								<label class="h">Editar</label><br>
								<a href="#" class="btn btn-primary"><i class="fa fa-edit"></i></a>
							</div>
							<div class="col-sm-2" style="text-align: center;">
								<label class="h">Comentarios</label><br>
								<a href="#" class="btn btn-dark"><i class="fas fa-comment-alt"></i></a>
							</div>
							<div class="col-sm-2" style="text-align: center;">
								<label class="h">Mover a papelera</label><br>
								<a href="#" class="btn btn-warning"><i class="fas fa-trash-alt"></i></a>
							</div>
							<div class="col-sm-2" style="text-align: center;">
								<label class="h">Publicar</label><br>
								<a href="#" class="btn btn-success"><i class="fa fa-check"></i></a>
							</div>
							<div class="col-sm-2" style="text-align: center;">
								<label class="h">Pasar a Draft</label><br>
								<a href="#" class="btn btn-info"><i class="fa fa-file"></i></a>
							</div>
							<div class="col-sm-2" style="text-align: center;">
								<label class="h">Eliminar permanentemente</label><br>
								<a href="#" class="btn btn-danger"><i class="fa fa-times"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php if(isset($sub_active)) {
	switch($sub_active) {
		case 'inicio':
			echo '<input type="hidden" id="page_action" value="entradas_principal">';
			break;

		case 'draft':
			echo '<input type="hidden" id="page_action" value="entradas_drafts">';
			break;

		case 'papelera':
			echo '<input type="hidden" id="page_action" value="entradas_papelera">';
			break;
	}
} ?>
<?php foreach($entradas->result() as $key) {?>
	<div class="modal fade" tabindex="-1" role="dialog" id="PAPELERA<?= $key->id; ?>">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<form action="<?= base_url('cms/entradas/trash'); ?>" method="post">
					<div class="modal-header">
						<h5 class="modal-title">Mover entrada a la papelera</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<h4>¡ATENCIÓN!</h4><br>
						<p>
							Éstas a punto de mover a la papelera una entrada. <br>¿Deseas Continuar?
						</p>
					</div>
					<input type="hidden" name="id" value="<?= $key->id; ?>">
					<div class="modal-footer bg-whitesmoke br">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
						<button type="submit" class="btn btn-warning">Mover a la papelera</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<div class="modal fade" tabindex="-1" role="dialog" id="DEL<?= $key->id; ?>">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<form action="<?= base_url('cms/entradas/del'); ?>" method="post">
					<div class="modal-header">
						<h5 class="modal-title">Eliminar entrada</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
  					<h4>¡ATENCIÓN!</h4><br>
  					<p>
  						Éstas a punto de eliminar una entrada, esta acción no se puede revertir. <br>¿Deseas Continuar?
  					</p>
  				</div>
					<input type="hidden" name="id" value="<?= $key->id; ?>">
					<div class="modal-footer bg-whitesmoke br">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
						<button type="submit" class="btn btn-danger">Eliminar</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<div class="modal fade" tabindex="-1" role="dialog" id="PUB<?= $key->id; ?>">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<form action="<?= base_url('cms/entradas/publish'); ?>" method="post">
					<div class="modal-header">
						<h5 class="modal-title">Publicar entrada</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<h4>¡ATENCIÓN!</h4><br>
						<p>
							Éstas a punto de publicar una entrada. <br>¿Deseas Continuar?
						</p>
					</div>
					<input type="hidden" name="id" value="<?= $key->id; ?>">
					<div class="modal-footer bg-whitesmoke br">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
						<button type="submit" class="btn btn-success">Publicar</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<div class="modal fade" tabindex="-1" role="dialog" id="DRAFT<?= $key->id; ?>">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<form action="<?= base_url('cms/entradas/make_draft'); ?>" method="post">
					<div class="modal-header">
						<h5 class="modal-title">Pasar entrada a draft</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<h4>¡ATENCIÓN!</h4><br>
						<p>
							Éstas a punto de pasar una entrada a Draft. <br>¿Deseas Continuar?
						</p>
					</div>
					<input type="hidden" name="id" value="<?= $key->id; ?>">
					<div class="modal-footer bg-whitesmoke br">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
						<button type="submit" class="btn btn-info">Pasar a draft</button>
					</div>
				</form>
			</div>
		</div>
	</div>
<?php } ?>
