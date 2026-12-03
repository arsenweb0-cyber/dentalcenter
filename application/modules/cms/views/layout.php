<?php
  $this->load->model('functions');

  $user = $this->functions->get_userData($this->session->userdata('id'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>CMS - Healteeth</title>

  <!-- General CSS Files -->
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/fontawesome/css/all.min.css">

  <!-- CSS Libraries -->
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/jqvmap/dist/jqvmap.min.css">
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/summernote/summernote-bs4.css">
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/datatables/datatables.min.css">
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/prism/prism.css">
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/assets/modules/bootstrap-fileinput-master/css/fileinput.min.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/chocolat/dist/css/chocolat.css">
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/bootstrap-daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/bootstrap-timepicker/css/bootstrap-timepicker.min.css">
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/modules/izitoast/css/iziToast.min.css">

  <!-- Template CSS -->
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/css/style.css">
  <link rel="stylesheet" href="<?= base_url('theme/admin/dist/'); ?>assets/css/components.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.3.5/jquery.fancybox.min.css" />

  <style>
    .note-editor.note-frame.fullscreen {
      width: 87%!important;
      height: 93%!important;
      top: 69px;
      left: inherit;
      right: 0;
    }
    .note-editor.note-frame.fullscreen .card-block {
      height: 100%!important;
    }
    .fieldIMG, .fieldIMG2 {
      height: 330px!important;
    }
    .fieldIMGP {
      height: 70px!important;
    }
    .delete_s {
      width: 20px;
      height: 20px;
      text-align: center;
      position: absolute;
      top: 5px;
      right: 5px;
      background-color: red;
      color: #fff;
      -webkit-border-radius: 50%;
      -moz-border-radius: 50%;
      -ms-border-radius: 50%;
      -o-border-radius: 50%;
      border-radius: 50%;
      box-sizing: border-box;
    }
    .delete_s i {
      margin-left: 0 !important;
      position: relative;
      color: #fff;
    }
    .gallery-object {
      width: 78px;
      height: 78px;
      background-position: center center;
      background-repeat: no-repeat;
      -webkit-background-size: cover;
      background-size: cover;
      display: inline-block;
      position: relative;
    }
    .gallery-object:hover .delete_s {
      width: 100%;
      height: 100%;
      top: 0;
      right: 0;
      -webkit-border-radius: 0;
      -moz-border-radius: 0;
      -ms-border-radius: 0;
      -o-border-radius: 0;
      border-radius: 0;
    }
    .gallery-object:hover .delete_s i {
      font-size: 20px;
      top: 50%;
      -webkit-transform: translate(0%, -45%);
      -ms-transform: translate(0%, -45%);
      -o-transform: translate(0%, -45%);
      transform: translate(0%, -45%);
    }

    .delete_gal {
      width: 20px;
      height: 20px;
      text-align: center;
      position: absolute;
      top: 5px;
      right: 5px;
      background-color: red;
      color: #fff;
      -webkit-border-radius: 50%;
      -moz-border-radius: 50%;
      -ms-border-radius: 50%;
      -o-border-radius: 50%;
      border-radius: 50%;
      box-sizing: border-box;
    }
    .delete_gal i {
      margin-left: 0 !important;
      position: relative;
      color: #fff;
    }
    .gallery-object:hover .delete_gal {
      width: 100%;
      height: 100%;
      top: 0;
      right: 0;
      -webkit-border-radius: 0;
      -moz-border-radius: 0;
      -ms-border-radius: 0;
      -o-border-radius: 0;
      border-radius: 0;
    }
    .gallery-object:hover .delete_gal i {
      font-size: 20px;
      top: 50%;
      -webkit-transform: translate(0%, -45%);
      -ms-transform: translate(0%, -45%);
      -o-transform: translate(0%, -45%);
      transform: translate(0%, -45%);
    }
  </style>
</head>
<body>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar">
        <ul class="navbar-nav mr-auto">
          <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
        </ul>
        <ul class="navbar-nav navbar-right">
          <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
              <?php if($user->row('url_perfil') != '') {?>
                <img alt="image" src="<?= base_url('source/').$user->row('url_perfil'); ?>" class="rounded-circle mr-1">
              <?php } else { ?>
                <img alt="image" src="<?= base_url('theme/admin/dist/assets/img/avatar/avatar-1.png'); ?>" class="rounded-circle mr-1">
              <?php } ?>
              <div class="d-sm-none d-lg-inline-block">
                <?= $user->row('nombre'); ?> <?= $user->row('apellidos'); ?>
              </div>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
              <div class="dropdown-title">Sesión iniciada: <br><?= $user->row('last_acc'); ?></div>
              <a href="<?= base_url('cms/perfil'); ?>" class="dropdown-item has-icon">
                <i class="far fa-user"></i> Perfil
              </a>
              <div class="dropdown-divider"></div>
              <a href="<?= base_url('cms/login/logout'); ?>" class="dropdown-item has-icon text-danger">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
              </a>
            </div>
          </li>
        </ul>
      </nav>
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="<?= base_url('cms'); ?>">CMS</a>
          </div>
          <div class="sidebar-brand sidebar-brand-sm">
            <a href="<?= base_url('cms'); ?>">CMS</a>
          </div>
          <ul class="sidebar-menu">
            <li class="<?php if($active == 'dashboard') { echo 'active'; } ?>">
              <a href="<?= base_url('cms'); ?>" class="nav-link"><i class="fas fa-fire"></i><span>Escritorio</span></a>
            </li>
            <li>
              <a href="<?= base_url(); ?>" class="nav-link" target="_blank"><i class="fa fa-eye"></i><span>Ver Sitio</span></a>
            </li>
            <li class="<?php if($active == 'archivos') { echo 'active'; } ?>">
              <a href="<?= base_url('cms/archivos'); ?>" class="nav-link"><i class="fas fa-images"></i><span>Archivos</span></a>
            </li>
            <li class="menu-header">Acciones</li>
            <li class="dropdown <?php if($active == 'blog') { echo 'active'; } ?>">
              <a href="#" class="nav-link has-dropdown"><i class="fas fa-bullhorn"></i> <span>Publicaciones</span></a>
              <ul class="dropdown-menu">
                <li>
                  <a href="<?= base_url('cms/entradas'); ?>" class="nav-link"><span>Todas las entradas</span></a>
                  <a href="<?= base_url('cms/entradas/agregar'); ?>" class="nav-link"><span>Añadir nueva</span></a>
                </li>
                <li>
                  <a href="<?= base_url('cms/entradas/categorias'); ?>" class="nav-link"><span>Categorías</span></a>
                </li>
                <li>
                  <a href="<?= base_url('cms/entradas/etiquetas'); ?>" class="nav-link"><span>Etiquetas</span></a>
                </li>
              </ul>
            </li>
            <?php if($this->session->userdata('perfil') == 1) {?>
              <li class="<?php if($active == 'usuarios') { echo 'active'; } ?>">
                <a href="<?= base_url('cms/usuarios'); ?>" class="nav-link"><i class="fa fa-users"></i> <span>Usuarios</span></a>
              </li>
            <?php } ?>
          </ul>
        </aside>
      </div>

      <!-- Main Content -->
      <div class="main-content">
        <?php $this->load->view($main_content); ?>
      </div>
      <footer class="main-footer">
        <div class="footer-left">
          Desarrollo Web <a href="https://nodo5.com/" title="Nodo5® Marketing Online" target="new">Nodo5<sup>®</sup>.</a>
        </div>
        <div class="footer-right">

        </div>
      </footer>
    </div>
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
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/jquery.sparkline.min.js"></script>
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/summernote/summernote.js"></script>
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/summernote/summernote-bs4.js"></script>
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/chocolat/dist/js/jquery.chocolat.min.js"></script>
   <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/prism/prism.js"></script>

  <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/datatables/Select-1.2.4/js/dataTables.select.min.js"></script>
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/jquery-ui/jquery-ui.min.js"></script>
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/js/page/forms-advanced-forms.js"></script>

  <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/bootstrap-daterangepicker/daterangepicker.js"></script>
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js"></script>
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>

  <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/izitoast/js/iziToast.min.js"></script>

  <!-- Template JS File -->
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/js/scripts.js"></script>
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/js/custom.js"></script>

  <!-- Page Specific JS File -->
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/js/page/index.js"></script>
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/js/page/bootstrap-modal.js"></script>
  <script src="<?= base_url('theme/admin/dist/'); ?>assets/js/page/modules-datatables.js"></script>
  <script src="<?= base_url('theme/admin/dist/assets/modules/bootstrap-fileinput-master/js/fileinput.min.js'); ?>"></script>
  <script src="<?= base_url('theme/admin/dist/assets/modules/bootstrap-fileinput-master/js/locales/fr.js'); ?>" type="text/javascript"></script>
  <script src="<?= base_url('theme/admin/dist/assets/modules/bootstrap-fileinput-master/js/locales/es.js'); ?>" type="text/javascript"></script>
  <script src="<?= base_url('theme/admin/dist/assets/modules/bootstrap-fileinput-master/themes/fa/theme.js'); ?>" type="text/javascript"></script>

    <script language="Javascript">
        function isNumberKey(evt){
          var charCode = (evt.which) ? evt.which : event.keyCode
          if (charCode > 31 && (charCode < 48 || charCode > 57))
          return false;
          return true;
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.3.5/jquery.fancybox.min.js"></script>

    <?php $this->load->view('functions/funciones'); ?>

    <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/datatables/datatables.min.js"></script>
    <script src="<?= base_url('theme/admin/dist/'); ?>assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
    <?php $this->load->view('functions/tablas'); ?>
</body>
</html>
