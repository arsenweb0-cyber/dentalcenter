<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Nueva contraseña</title>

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
      <div class="container mt-5">
        <div class="row">
          <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
            <div class="login-brand">
              <img src="<?= base_url('latino/img/'); ?>logo.png" alt="logo" width="100" class="shadow-light rounded-circle">
            </div>

            <div class="card card-primary">
              <div class="card-header"><h4>Restaurar contraseña</h4></div>

              <div class="card-body">
                <p class="text-muted">Escribe tu nueva contraseña</p>
                <?php if(isset($usuario)) {?>
                  <form action="<?= base_url('login/upppassword') ?>" method="POST">
                    <div class="form-group">
                      <label for="password">Nueva contraseña</label>
                      <input id="password" type="password" class="form-control" name="password" tabindex="1" required autofocus>
                    </div>
                    <div class="form-group">
                      <label for="conf_password">Confirmar contraseña</label>
                      <input id="conf_password" type="password" class="form-control" name="conf_password" tabindex="1" required autofocus>
                    </div>
                    <input type="hidden" name="id_user" value="<?= $usuario->row('id'); ?>">
                    <div class="form-group">
                      <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                        Restaurar contraseña
                      </button>
                    </div>
                  </form>
                <?php } ?>
                <?php if(isset($ms)) {?>
                  <div class="invalid-feedback" style="display: inline-block;">
                    <h6><?= $ms; ?></h6>
                  </div>
                <?php } ?>
              </div>
            </div>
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
  
  <!-- JS Libraies -->

  <!-- Page Specific JS File -->
  
  <!-- Template JS File -->
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/js/scripts.js"></script>
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/js/custom.js"></script>
</body>
</html>