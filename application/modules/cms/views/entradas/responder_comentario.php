<?php 
  $user = $this->functions->get_user_from_comment($comentario->row('id'));
?>
<section class="section">
  <section class="section-header">
    <h1>Publicaciones</h1>
  </section>
  <div class="section-body">
    <h2 class="section-title">Responder comentario</h2>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="tickets">
              <div class="ticket-content">
                <div class="ticket-header">
                  <div class="ticket-detail">
                    <div class="ticket-title">
                      <h4><?= $user->row('nombre'); ?> <?= $user->row('apellidos'); ?></h4>
                    </div>
                    <div class="ticket-info">
                      <div class="font-weight-600">Fecha</div>
                      <div class="bullet"></div>
                      <?= $comentario->row('fec_reg'); ?>
                    </div>
                  </div>
                </div>
                <div class="ticket-description">
                  <p><?= $comentario->row('comentario'); ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <h4>Responder</h4>
          </div>
          <form action="<?= base_url('cms/entradas/make_reply'); ?>" method="post">
            <div class="card-body">
              <div class="form-group">
                <textarea name="comentario" placeholder="Responder" class="form-control"></textarea>
              </div>
              <input type="hidden" name="id_comentario" value="<?= $comentario->row('id'); ?>">
              <input type="hidden" name="id_user" value="<?= $this->session->userdata('id'); ?>">
              <input type="hidden" name="id_entrada" value="<?= $comentario->row('id_entrada'); ?>">
            </div>
            <div class="card-footer">
              <div class="row">
                <div class="col col-xs-12 col-lg-6">
                  <a href="<?= base_url('cms/entradas/comentarios/'.$comentario->row('id_entrada')); ?>" class="btn btn-outline-secondary">Cancelar</a>
                </div>
                <div class="col col-xs-12 col-lg-6 text-right">
                  <input type="submit" class="btn btn-primary" value="Responder">
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>