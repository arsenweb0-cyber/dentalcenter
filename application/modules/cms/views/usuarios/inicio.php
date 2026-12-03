<section class="section">
	<div class="section-header">
		<h1>Usuarios</h1>
		<div class="section-header-breadcrumb">
			<button class="btn btn-primary" data-toggle="modal" data-target="#ADD">Agregar Usuario</button>
		</div>
	</div>

	<div class="section-body">
		<div class="alert alert-success alert-dismissible show fade" id="ms-success" style="display: none;">
			<div class="alert-body">
				<button class="close" data-dismiss="alert">
					<span>&times;</span>
				</button>
				Los datos han sido actualizados.
			</div>
		</div>
		<div class="alert alert-danger alert-dismissible show fade" id="ms-error" style="display: none;">
			<div class="alert-body">
				<button class="close" data-dismiss="alert">
					<span>&times;</span>
				</button>
				Hubo un error al guardar los datos.
			</div>
		</div>
		<div class="alert alert-warning alert-dismissible show fade" id="ms-erroruser" style="display: none;">
			<div class="alert-body">
				<button class="close" data-dismiss="alert">
					<span>&times;</span>
				</button>
				El correo que ingresaste ya esta registrado. Favor de ingresar uno diferente.
			</div>
		</div>

		<div class="row">
			<div class="col-12">
				<div class="card card-primary">
					<div class="card-header">
						<h4>Listado de Usuarios</h4>
					</div>
					<div class="card-body">
						<table class="table table-striped" id="table-2">
							<thead>
								<tr>
									<th width="50"></th>
									<th>Nombre</th>
									<th>Perfil</th>
									<th>Fecha de Registro</th>
									<th>Última conexión</th>
									<th>Status</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach($usuarios->result() as $key) {?>
									<tr>
										<td width="50">
											<?php if($key->url_perfil != ''){ ?>
												<img alt="image" class="mr-3 rounded-circle" width="50" src="<?= base_url('source/'.$key->url_perfil); ?>">
											<?php } else {?>
												<img alt="image" class="mr-3 rounded-circle" width="50" src="<?= base_url('theme/admin/dist/'); ?>assets/img/avatar/avatar-1.png">
											<?php } ?>
										</td>
										<td><?= $key->nombre; ?> <?= $key->apellidos; ?></td>
										<td>
											<div class="badge badge-info">
												<?php if($key->perfil == 1) { echo 'Administrador'; } else { echo 'Editor'; } ?>
											</div>
										</td>
										<td><?= $key->fec_reg; ?></td>
										<td><?= $key->last_acc; ?></td>
										<td>
											<?php if($key->status == 1) {?>
												<div class="badge badge-success">Activo</div>
											<?php } else { ?>
												<div class="badge badge-warning">Inactivo</div>
											<?php } ?>
										</td>
										<?php if($this->session->userdata('perfil') == 1) {?>
											<td>
												<button class="btn btn-primary" data-toggle="modal" data-target="#EDIT_<?= $key->id; ?>"><i class="fa fa-edit"></i></button>
												<button class="btn btn-danger" data-toggle="modal" data-target="#DEL_<?= $key->id; ?>"><i class="fa fa-times"></i></button>
											</td>
										<?php } ?>
									</tr>
								<?php } ?>
							</tbody>
						</table>
					</div>
					<div class="card-footer">
			        	<div class="row">
			        		<div class="col-sm-2" style="text-align: center;">
				        		<label class="h">Editar</label><br>
				        		<a href="#" class="btn btn-primary"><i class="fa fa-edit"></i></a>
				        	</div>
				        	<div class="col-sm-2" style="text-align: center;">
				        		<label class="h">Eliminar</label><br>
				        		<a href="#" class="btn btn-danger"><i class="fa fa-times"></i></a>
				        	</div>
			        	</div>
			        </div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php foreach($usuarios->result() as $key) {?>
	<div class="modal fade" tabindex="-1" role="dialog" id="EDIT_<?= $key->id; ?>">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<form action="<?= base_url('cms/usuarios/update'); ?>" method="post" enctype="multipart/form-data">
					<div class="modal-header">
						<h5 class="modal-title">Editar Usuario</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label class="label-control">Email</label><br>
							<label class="label-control">(Se le enviará un mail al usuario con el cambio de Email)</label>
							<input type="email" name="correo" class="form-control" value="<?= $key->correo; ?>">
						</div>
						<div class="form-group">
							<label class="label-control">Perfil</label>
							<select name="perfil" class="form-control">
								<option value="1" <?php if($key->perfil == '1') { echo 'selected'; } ?>>Administrador</option>
								<option value="2" <?php if($key->perfil == '2') { echo 'selected'; } ?>>Editor</option>
							</select>
						</div>
						<div class="form-group">
							<label class="label-control">Alias</label>
							<?php
								$alias = $this->db->get('cms_usuarios_alias');
							?>
							<select name="alias" class="form-control">
								<option style="display: none;">Elige un Alias</option>
								<?php foreach ($alias->result() as $value) {
									$is_alias = $this->functions->is_this_alias($key->id, $value->id);
								?>
									<option value="<?= $value->id; ?>" <?php if($is_alias) { echo 'selected'; } ?>><?= $value->alias; ?></option>
								<?php } ?>
							</select>
						</div>
						<div class="form-group">
							<label class="label-control">Agregar un Alias</label>
							<input type="text" name="added_alias" class="form-control" value="">
						</div>
						<div class="form-group">
							<label class="label-control">Status</label><br>
							<label class="label-control">(Si seleccionas inactivo, se le negará el acceso al usuario a este panel)</label>
							<select name="status" class="form-control">
								<option value="1" <?php if($key->status == '1') { echo 'selected'; } ?>>Activo</option>
								<option value="0" <?php if($key->status == '0') { echo 'selected'; } ?>>Inactivo</option>
							</select>
						</div>
						<div class="form-group">
							<label class="label-control">Contraseña nueva</label><br>
							<label class="label-control">(Se le enviará un mail al usuario con su nueva contraseña)</label>
							<input type="text" name="password" class="form-control">
						</div>
					</div>
					<div class="modal-footer bg-whitesmoke br">
						<input type="hidden" name="id" value="<?= $key->id; ?>">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
						<button type="submit" class="btn btn-primary">Guardar cambios</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="modal fade" tabindex="-1" role="dialog" id="DEL_<?= $key->id; ?>">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<form action="<?= base_url('cms/usuarios/delete'); ?>" method="post" enctype="multipart/form-data">
					<div class="modal-header">
						<h5 class="modal-title">Eliminar Usuario</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<h4>¡ATENCIÓN!</h4><br>
                        <p>Éstas a punto de eliminar un usuario, esta accion no se puede revertir. <br>¿Deseas Continuar?</p>
					</div>
					<div class="modal-footer bg-whitesmoke br">
						<input type="hidden" name="id" value="<?= $key->id; ?>">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
						<button type="submit" class="btn btn-danger">Eliminar datos</button>
					</div>
				</form>
			</div>
		</div>
	</div>
<?php } ?>

<div class="modal fade" tabindex="-1" role="dialog" id="ADD">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<form action="<?= base_url('cms/usuarios/add'); ?>" method="post" enctype="multipart/form-data">
				<div class="modal-header">
					<h5 class="modal-title">Añadir Usuario</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label class="label-control">Nombre</label><br>
						<input type="text" name="nombre" class="form-control" required>
					</div>
					<div class="form-group">
						<label class="label-control">Apellidos</label><br>
						<input type="text" name="apellidos" class="form-control">
					</div>
					<div class="form-group">
						<label class="label-control">Email</label><br>
						<input type="email" name="correo" class="form-control" required>
					</div>
					<div class="form-group">
						<label class="label-control">Perfil</label>
						<select name="perfil" class="form-control" required>
							<option style="display: none;">Seleccionar...</option>
							<option value="1">Administrador</option>
							<option value="2">Editor</option>
						</select>
					</div>
					<div class="form-group">
						<label class="label-control">Alias</label>
						<?php
							$alias = $this->db->get('cms_usuarios_alias');
						?>
						<select name="alias" class="form-control">
							<option style="display: none;">Elige un Alias</option>
							<?php foreach ($alias->result() as $key) {?>
								<option value="<?= $key->id; ?>" <?php if($key->alias == 'Healteeth') { echo 'selected'; } ?>><?= $key->alias; ?></option>
							<?php } ?>
						</select>
					</div>
					<div class="form-group">
						<label class="label-control">Agregar un Alias</label>
						<input type="text" name="added_alias" class="form-control" value="">
					</div>
					<div class="form-group">
						<label class="label-control">Contraseña</label><br>
						<label class="label-control">(Si se deja este campo vació, se generará una contraseña automática)</label>
						<input type="text" name="password" class="form-control">
					</div>
				</div>
				<div class="modal-footer bg-whitesmoke br">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
					<button type="submit" class="btn btn-primary">Guardar cambios</button>
				</div>
			</form>
		</div>
	</div>
</div>
