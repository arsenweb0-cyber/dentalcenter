<?php 
	$comments = $this->functions->get_post_comments($entrada->row('id'));

	$this->db->where('term_id', $entrada->row('id'));
	$this->db->where('meta_value', 'entrada_autor');
	$autor_term = $this->db->get('cms_termmeta', 1);

	$autor = $this->functions->get_autor_bypost($autor_term->row('meta_key'));
	$autor_alias = $this->functions->get_alias_author($autor_term->row('meta_key'));
?>
<section class="bg34">
	<div class="center">
		<div class="txt">
			<h1 class="sk_bl">Dental Topics</h1>
		</div>
	</div>
</section>

<section class="bg36 bg36_1" id="POSTS">
	<div class="center">
		<?php $this->load->view('blog/side_bar'); ?>
	</div>
</section>

<section class="bg36">
	<div class="center">
	<div class="post_inside_thumbnail" style="background-image: url(<?= base_url('source/'.$entrada->row('url_destacada')); ?>);"></div>
		<div class="main_content post_inside">
			<div class="post_info">
				<span class="sk_med primary"><?php $this->functions->get_categoriasby_post($entrada->row('id')); ?></span>
				<span class="lato"><?= $this->functions->get_date($entrada->row('date_pub')); ?> / </span>
				<span class="lato">
					<?php 
						if($autor_alias) {
							echo $autor_alias;
						} else {
							echo $autor->row('nombre').' '.$autor->row('apellidos');
						}
					?>
				</span>
				<h1 class="post_title sk_sem"><?= $entrada->row('titulo'); ?></h1>
			</div>
			<div class="contenido">
				<?= $entrada->row('contenido'); ?>
			</div>
			<hr>
			<?php if($autor_alias) { ?>
				<div class="autor">
					<div class="cl">
						<div class="img_profile" style="background-image: url(<?= base_url('theme/img/Foto-Profesor.png'); ?>);"></div>
					</div>
					<div class="cl cl2">
						<span class="lato"><?= $autor_alias; ?></span>
					</div>
				</div>
			<?php } else {?>
				<div class="autor">
					<div class="cl">
						<div class="img_profile" style="background-image: url(<?= base_url('source/'.$autor->row('url_perfil')); ?>);"></div>
					</div>
					<div class="cl cl2">
						<span class="daxpro_m"><?= $autor->row('nombre').' '.$autor->row('apellidos'); ?></span>
					</div>
				</div>
			<?php } ?>
			<div class="share">
				<a href="https://www.facebook.com/sharer/sharer.php?u=<?= base_url('blog/'.$entrada->row('slug')); ?>&t=<?= $entrada->row('titulo'); ?>" class="lk_share" target="new">
					<i class="fa fa-facebook-f"></i>
				</a>
				<a href="https://twitter.com/?status=Me gusta esta página <?= base_url().$entrada->row('slug'); ?>" class="lk_share" target="new">
					<i class="fa fa-twitter"></i>
				</a>
				<div class="clear"></div>
			</div>
		</div>
		<?php $this->load->view('blog/side_bar'); ?>
    	<div class="clear"></div>
	</div>
</section>
<section class="bg10"><div id="map"></div></section>
