<?php
  $posts_recientes = $this->functions->get_recent_posts();
  $categorias = $this->functions->get_categorias();
  $tags = $this->functions->get_tags();
 ?>
<div class="side_content text-left">
  <div class="widget--sidebar">
    <div class="form busqueda">
      <form action="<?= base_url('blog/busqueda'); ?>" method="post">
        <input type="text" name="buscar" class="inps" placeholder="Buscar" value="<?php if(isset($buscar)) { echo $buscar; } ?>">
        <button type="submit" class="inps-sb"><i class="fa fa-search"></i></button>
        <div class="clear"></div>
      </form>
    </div>
  </div>
  <div class="widget--sidebar filed">
    <p class="tt sk_sem">Categorías</p>
    <hr>
    <?php foreach($categorias->result() as $key) {
      $posts_category = $this->functions->get_postsin_termmeta($key->id, 'entrada_categoria');
    ?>
    <a href="<?= base_url('blog/categoria/'.$key->slug); ?>#POSTS" class="widget--link sk_sem">
      <i class="fa fa-chevron-right"></i> <?= $key->nombre; ?> <span>(<?= $posts_category->num_rows(); ?>)</span>
    </a>
    <div class="clear"></div>
    <?php } ?>
    <hr class="hr2">
    <p class="tt sk_sem">Filtrar por mes:</p>
    <hr>
    <div class="clear"></div>
    <?php $this->functions->get_archives_sidebar(); ?>
  </div>
</div>
