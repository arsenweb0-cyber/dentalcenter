<section class="section">
  <div class="section-header">
    <h1>Publicaciones</h1>
    <div class="section-header-button">
			<a href="#" data-toggle="modal" data-target="#ADD" class="btn btn-primary">Agregar nueva</a>
		</div>
  </div>

  <div class="section-body">
    <h2 class="section-title">Categorías</h2>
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
    <div class="row">
      <div class="col-12">
        <div class="card card-primary">
          <div class="card-header">
            <h4>Listado de Categorías</h4>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped" id="table-2">
								<thead>
									<tr>
										<th>#</th>
										<th>Nombre</th>
                    <th>Fecha de Registro</th>
                    <th>Acciones</th>
									</tr>
								</thead>
								<tbody>
									<?php
										$i = 1;
										foreach($categorias->result() as $key) {?>
										<tr>
											<td><?= $i; ?></td>
                      <td><?= $key->nombre; ?></td>
                      <td><?= $key->fec_reg; ?></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#EDIT<?= $key->id; ?>" class="btn btn-primary"><i class="fa fa-edit"></i></a>
                        <a href="#" data-toggle="modal" data-target="#DEL<?= $key->id; ?>" class="btn btn-danger"><i class="fa fa-times"></i></a>
                      </td>
                    </tr>
                  <?php $i++; } ?>
                </tbody>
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
<?php foreach($categorias->result() as $key) {?>
  <div class="modal fade" tabindex="-1" role="dialog" id="EDIT<?= $key->id; ?>">
  	<div class="modal-dialog" role="document">
  		<div class="modal-content">
  			<form action="<?= base_url('cms/entradas/editcategoria'); ?>" method="post">
  				<div class="modal-header">
  					<h5 class="modal-title">Editar Categoría</h5>
  					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
  						<span aria-hidden="true">&times;</span>
  					</button>
  				</div>
  				<div class="modal-body">
            <div class="form-group">
              <label class="label-control">Nombre</label>
              <input type="text" name="nombre" class="form-control" value="<?= $key->nombre; ?>">
            </div>
            <div class="form-group">
              <label class="label-control">Descripción</label>
              <input type="text" name="descripcion" class="form-control" value="<?= $key->descripcion; ?>">
            </div>
  				</div>
  				<input type="hidden" name="id" value="<?= $key->id; ?>">
  				<div class="modal-footer bg-whitesmoke br">
  					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
  					<button type="submit" class="btn btn-primary">Editar</button>
  				</div>
  			</form>
  		</div>
  	</div>
  </div>
	<div class="modal fade" tabindex="-1" role="dialog" id="DEL<?= $key->id; ?>">
  	<div class="modal-dialog" role="document">
  		<div class="modal-content">
  			<form action="<?= base_url('cms/entradas/delcategoria'); ?>" method="post">
  				<div class="modal-header">
  					<h5 class="modal-title">Eliminar Categoría</h5>
  					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
  						<span aria-hidden="true">&times;</span>
  					</button>
  				</div>
  				<div class="modal-body">
  					<h4>¡ATENCIÓN!</h4><br>
  					<p>
  						Éstas a punto de eliminar una categoría, esta acción no se puede revertir. <br>¿Deseas Continuar?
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
<?php } ?>
<div class="modal fade" tabindex="-1" role="dialog" id="ADD">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form action="<?= base_url('cms/entradas/addcategoria'); ?>" method="post">
        <div class="modal-header">
          <h5 class="modal-title">Agregar Categoría</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label class="label-control">Nombre</label>
            <input type="text" name="nombre" class="form-control">
          </div>
          <div class="form-group">
            <label class="label-control">Descripción</label>
            <input type="text" name="descripcion" class="form-control">
          </div>
        </div>
        <div class="modal-footer bg-whitesmoke br">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Agregar</button>
        </div>
      </form>
    </div>
  </div>
</div>
