<?php
  $posts_recientes = $this->functions->get_recent_posts();
  $categorias = $this->functions->get_categorias();
  $tags = $this->functions->get_tags();
 ?>

<section class="bg34">
	<div class="center">
		<div class="txt">
			<?php if(isset($sub_title)){?>
				<h1 class="ama"><?= $sub_title; ?></h1>
			<?php } else {?>
				<h1 class="ama">Dental Topics</h1>
			<?php } ?>
			<?php if(isset($sub_description)){?>
				<p class="ss sk_rg"><?= $sub_description; ?></p>
			<?php } ?>
		</div>
	</div>
</section>

<section class="bg36 bg36_1">
	<div class="center">
		<?php $this->load->view('blog/side_bar'); ?>
	</div>
</section>

<section class="bg35">
	<div class="center">
		<div class="row">
			<?php 
				$i = 1;
				foreach($posts_recientes->result() as $key) {
			?>
			<a href="<?= base_url('blog/'.$key->slug); ?>" class="col <?php if($i == 1) { echo 'lf'; } ?>">
				<div class="thumbnail" style="background-image: url(<?= base_url('source/'.$key->url_destacada); ?>);">
					<?php $this->functions->get_categoriaby_post($key->id); ?>
				</div>
				<div class="fluid_container">
					<p class="ss2 sk_sem"><?= $key->titulo; ?></p>
					<?php if($i == 1) { ?>
						<p class="ss4"><?= $key->contenido_striped; ?></p>
					<?php } ?>
					<div class="post_info">
						<p class="ss3 lato">
							<?= $this->functions->get_date($key->date_pub); ?>
						</p>
					</div>
				</div>
			</a>
			<?php $i++; } ?>
			<div class="clear"></div>
		</div>
	</div>
</section>

<section class="bg36" id="POSTS">
	<div class="center">
    	<div class="main_content">
			<!-- <a href="<?= base_url('blog/lorem-ipsum-dolor-sit-ametmagna'); ?>" class="col">
				<div class="thumbnail" style="background-image: url(<?= base_url('source/2021/07/15/beautiful-young-woman-with-teeth-braces.jpg'); ?>);"></div>
				<div class="txt">
					<p class="ss1 sk_sem">Lorem ipsum dolor sit amet, consectetur adipiscing elit</p>
					<div class="post_info">
						<p class="ss2 lato">06 de Julio del 2021</p>
					</div>
				</div>
			</a> -->
    		<div class="displayResults" id="list_posts">
				<p class="sk_sem">Buscando resultados...</p>
			</div>
    		<div id="pagination" class="pagination_posts"></div>
    		<input id="meta_key" type="hidden" value="<?= $meta_key; ?>" />
    		<input id="page_action" type="hidden" value="<?= $sub_activo; ?>">
    	</div>
		<?php $this->load->view('blog/side_bar'); ?>
    	<div class="clear"></div>
	</div>
</section>

<section class="bg10"><div id="map"></div></section>