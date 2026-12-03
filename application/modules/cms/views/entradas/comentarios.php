<?php 
  $autor = $this->functions->get_post_autor($entrada->row('id'), 'entrada_autor');
?>
<section class="section">
  <section class="section-header">
    <h1>Publicaciones</h1>
  </section>
  <div class="section-body">
    <h2 class="section-title">Comentarios en <?= $entrada->row('titulo'); ?></h2>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="tickets">
              <div class="ticket-content">
                <div class="ticket-header">
                  <div class="ticket-detail">
                    <div class="ticket-title">
                      <h4>
                        <?php
                          switch($entrada->row('status')) {
                            case '1':
                              echo "<span class='badge badge-success'>Publico</span>";
                              break;

                            case '2':
                                echo "<span class='badge badge-warning'>En papelera</span>";
                                break;

                            default:
                              echo "<span class='badge badge-info'>Draft</span>";
                              break;
                          }
                        ?>
                      </h4>
                    </div>
                    <div class="ticket-info">
                      <div class="font-weight-600">Autor:</div>
                      <div class="bullet"></div>
                      <?= $autor->row('nombre'); ?> <?= $autor->row('apellidos'); ?>
                    </div>
                    <div class="ticket-info">
                      <div class="font-weight-600">Fecha</div>
                      <div class="bullet"></div>
                      <?= $entrada->row('fec_reg'); ?>
                    </div>
                  </div>
                </div>
                <div class="ticket-description">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="section">
  <div class="section-body">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4>Comentarios</h4>
          </div>
          <div class="card-body">
            <ul class="list-unstyled list-unstyled-border list-unstyled-noborder">
              <?php
                $comments = $this->functions->get_post_comments($entrada->row('id'));

                foreach($comments->result() as $key) {
                  $replies = $this->functions->get_comment_replies($key->id);
                  $usuario = $this->functions->get_user_from_comment($key->id);
              ?>
              <li class="media">
                <img alt="image" class="mr-3 rounded-circle" width="70" src="<?= base_url('theme/admin/dist/') ?>assets/img/avatar/avatar-1.png">
                <div class="media-body">
                  <div class="media-title mb-1"><?= $usuario->row('nombre'); ?> <?= $usuario->row('apellidos'); ?></div>
                  <div class="text-time"><?= $key->fec_reg; ?></div>
                  <div class="media-description text-muted">
                    <?= $key->comentario; ?>
                  </div>
                  <div class="media-links">
                    <a href="<?= base_url('cms/entradas/responder/'.$key->id); ?>">Responder</a>
                    <div class="bullet"></div>
                    <a href="#" data-toggle="modal" data-target="#DELC<?= $key->id; ?>" class="text-danger">Eliminar</a>
                  </div>
                  <?php if($replies->num_rows() > 0) {?>
                  <br>
                  <ul class="list-unstyled list-unstyled-border list-unstyled-noborder">
                  <?php foreach($replies->result() as $value) {
                    $usuario = $this->functions->get_user_from_comment($value->id);
                    $reply_for = $this->functions->get_user_reply_for($value->id);
                  ?>
                    <li class="media">
                      <?php if($usuario->row('perfil') < 3) {?>
                        <img alt="image" class="mr-3 rounded-circle" width="40" src="<?= base_url('source/'.$usuario->row('url_perfil')) ?>">
                      <?php } else { ?>
                        <img alt="image" class="mr-3 rounded-circle" width="40" src="<?= base_url('theme/admin/dist/') ?>assets/img/avatar/avatar-1.png" draggable="true" data-bukket-ext-bukket-draggable="true">
                      <?php } ?>
                      <div class="media-body">
                        <div class="media-title mb-1"><?= $usuario->row('nombre'); ?> <?= $usuario->row('apellidos'); ?></div>
                        <div class="text-time"><?= $value->fec_reg; ?></div>
                        <div class="media-description text-muted">
                          <?php if($value->status == 3) {?>
                            <p class="text-primary">@<?= $reply_for->row('nombre'); ?> <?= $reply_for->row('apellidos'); ?></p>
                          <?php } ?>
                          <?= $value->comentario; ?>
                        </div>
                        <div class="media-links">
                          <a href="<?= base_url('cms/entradas/responder/'.$value->id); ?>">Responder</a>
                          <div class="bullet"></div>
                          <a href="#" data-toggle="modal" data-target="#DELR<?= $value->id; ?>" class="text-danger">Eliminar</a>
                        </div>
                      </div>
                    </li>
                  <?php } ?>
                  </ul>
                <?php } ?>
                </div>
              </li>
              <?php } ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php
  foreach($comments->result() as $key) {
    $replies = $this->functions->get_comment_replies($key->id);
?>
  <div class="modal fade" tabindex="-1" role="dialog" id="DELC<?= $key->id; ?>">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form action="<?= base_url('cms/entradas/del_comment'); ?>" method="post">
          <div class="modal-header">
            <h5 class="modal-title">Eliminar Comentario</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <h4>¡ATENCIÓN!</h4><br>
            <p>
              Éstas a punto de eliminar un comentario, esta acción no se puede revertir. <br>¿Deseas Continuar?
            </p>
          </div>
          <input type="hidden" name="id" value="<?= $key->id; ?>">
          <input type="hidden" name="id_entrada" value="<?= $entrada->row('id'); ?>">
          <div class="modal-footer bg-whitesmoke br">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger">Eliminar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <?php foreach($replies->result() as $value) {?>
    <div class="modal fade" tabindex="-1" role="dialog" id="DELR<?= $value->id; ?>">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form action="<?= base_url('cms/entradas/del_comment'); ?>" method="post">
            <div class="modal-header">
              <h5 class="modal-title">Eliminar Comentario</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <h4>¡ATENCIÓN!</h4><br>
              <p>
                Éstas a punto de eliminar un comentario, esta acción no se puede revertir. <br>¿Deseas Continuar?
              </p>
            </div>
            <input type="hidden" name="id" value="<?= $value->id; ?>">
            <input type="hidden" name="id_entrada" value="<?= $entrada->row('id'); ?>">
            <div class="modal-footer bg-whitesmoke br">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-danger">Eliminar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php } ?>
<?php } ?>