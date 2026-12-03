<?php
  $user = $this->functions->get_userData($this->session->userdata('id'));
?>
<section class="section">
  <div class="row">
    <?php if($this->session->userdata('first_session')) {?>
      <div class="col-sm-12">
        <div class="hero bg-primary text-white">
          <div class="hero-inner">
            <h2>¡Bienvenido <?= $user->row('nombre'); ?>!</h2>
            <?php if($this->session->userdata('first_session')) {?>
              <p class="lead">Por seguridad te recordamos cambiar tu contraseña a una que sólo tu conozcas.</p>
              <div class="mt-4">
                <a href="<?= base_url('cms/perfil'); ?>" class="btn btn-outline-white btn-lg btn-icon icon-left"><i class="far fa-user"></i> Cambiar mi contraseña</a>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    <?php } ?>
    <div class="col-xs-12 col-lg-12">
      <div class="card card-primary">
        <div class="card-header">
          <h4>Entradas recientes</h4>
          <div class="card-header-action">
            <a href="<?= base_url('cms/entradas'); ?>" class="btn btn-primary">Ver entradas</a>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-striped mb-0">
              <thead>
                <tr>
                  <th>Imagen</th>
                  <th>Titulo</th>
                  <th>Fecha de publicación</th>
                  <th>Author</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($entradas->result() as $key) {
                  $autor = $this->functions->get_post_autor($key->id, 'entrada_autor');
                ?>
                  <tr>
                    <td>
                      <img alt="image" src="<?= base_url('source/').$key->url_destacada; ?>" class="rounded-circle" width="40"  height="40" data-toggle="tooltip">
                    </td>
                    <td><?= $key->titulo; ?></td>
                    <td><?= $key->date_pub; ?></td>
                    <td>
                      <?php if($autor->row('url_perfil') != '') {?>
                        <img src="<?= base_url('source/'.$autor->row('url_perfil')); ?>" alt="avatar" width="30" class="rounded-circle mr-1">
                      <?php } else {?>
                        <img src="<?= base_url('theme/admin/dist/assets/img/avatar/avatar-1.png'); ?>" alt="avatar" width="30" class="rounded-circle mr-1">
                      <?php } ?>
                      <?= $autor->row('nombre'); ?> <?= $autor->row('apellidos'); ?>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
