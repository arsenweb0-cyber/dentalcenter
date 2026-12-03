<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends CI_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model('functions');
	}

	public function index() {
		$posts_recientes = $this->functions->get_recent_posts();

		$data = array(
			'title' => 'Blog',
			'activo' => 'blog',
			'posts_recientes' => 'posts_recientes',
			'load_scripts' => 'layouts/funciones',
			'sub_activo' => 'listado_principal',
			'meta_key' => '',
			'og_title' => 'Healteeth Dental Center',
			'og_url' => base_url(),
			'og_title' => base_url('theme/HT-OPENGRAPH-BLOG-202301-V0.jpg'),
			'og_description' => 'Especialistas certificados, dedicados a conseguir su mejor sonrisa.',
		);
		$this->load->view('header', $data);
		$this->load->view('blog/inicio');
		$this->load->view('footer');
	}

	public function entrada($slug = '') {
		$this->db->where('slug', $slug);
		$this->db->where('status', 1);
		$entrada = $this->db->get('cms_entradas', 1);

		if($entrada->num_rows() > 0) {
			$tags = $this->functions->get_tagsby_post($entrada->row('id'), 'entrada_etiqueta');

			$this->db->where('id_entrada', $entrada->row('id'));
			$open_graph = $this->db->get('cms_entradas_opengraph', 1);

			$data = array(
				'title' => $entrada->row('titulo'),
				'descripcion' => $entrada->row('contenido_striped'),
				'activo' => 'blog',
				'og_title' => $open_graph->row('og_title'),
				'og_url' => base_url('blog/'.$entrada->row('slug')),
				'og_image' => base_url('source/'.$open_graph->row('og_image')),
				'og_description' => $open_graph->row('og_description'),
				'load_scripts' => 'layouts/funciones',
				'entrada' => $entrada,
				'sub_activo' => 'entrada',
			);
			$data['keywords'] = '';
			$t = 0;
			$len = $tags->num_rows();
			foreach($tags->result() as $key) {
				if ($t == $len - 1) {
					$data['keywords'] .= $key->nombre;
				} else {
					$data['keywords'] .= $key->nombre.', ';
				}
			}
			$this->load->view('header', $data);
			$this->load->view('blog/entrada');
			$this->load->view('footer');
		} else {
			redirect(base_url('blog'));
		}
	}

	public function categoria($slug = '') {
		$this->db->where('slug', $slug);
		$result = $this->db->get('cms_categorias', 1);

		if($result->num_rows() > 0) {
			$data = array(
				'title'  => $result->row('nombre'),
				'descripcion' => $result->row('descripcion'),
				'keywords'	=> '',
				'activo' => 'blog',
				'load_scripts' => 'layouts/funciones',
				'sub_activo' => 'listado_categoria',
				'sub_title' => 'Categoría: '.$result->row('nombre'),
				'sub_description' => $result->row('descripcion'),
				'meta_key' => $result->row('id'),
			);
			$this->load->view('header', $data);
			$this->load->view('blog/inicio');
			$this->load->view('footer');
		} else {
			redirect(base_url('blog'));
		}
	}

	public function etiqueta($slug = '') {
		$this->db->where('slug', $slug);
		$result = $this->db->get('cms_etiquetas', 1);

		if($result->num_rows() > 0) {
			$data = array(
				'title'  => $result->row('nombre').'',
				'descripcion' => $result->row('descripcion'),
				'keywords'	=> '',
				'activo' => 'blog',
				'load_scripts' => 'layouts/funciones',
				'sub_activo' => 'listado_etiqueta',
				'sub_title' => 'Tag: '.$result->row('nombre'),
				'sub_description' => $result->row('descripcion'),
				'meta_key' => $result->row('id'),
			);
			$this->load->view('header', $data);
			$this->load->view('blog/inicio');
			$this->load->view('footer');
		} else {
			redirect(base_url('blog'));
		}
	}

	public function autor($slug = '') {
		$this->db->where('slug', $slug);
		$alias = $this->db->get('cms_usuarios_alias', 1);

		if($alias->num_rows() > 0) {
			$data = array(
				'title'  => $alias->row('alias'),
				'descripcion' => '',
				'keywords'	=> '',
				'activo' => 'blog',
				'load_scripts' => 'layouts/funciones',
				'sub_activo' => 'listado_autor',
				'sub_title' => 'Autor :: '.$alias->row('alias'),
				'meta_key' => $alias->row('id')
			);
			$this->load->view('header', $data);
			$this->load->view('blog/inicio');
			$this->load->view('footer');
		} else {
			redirect(base_url('blog'));
		}
	}

	public function archivo($date = '') {
		$mes = $this->functions->get_date_mm_yy($date);

		$data = array(
			'title'  => $mes.'',
			'descripcion' => '',
			'keywords'	=> '',
			'activo' => 'blog',
			'load_scripts' => 'layouts/funciones',
			'sub_activo' => 'listado_archive',
			'sub_title' => $mes,
			'meta_key' => $date,
		);
		$this->load->view('header', $data);
		$this->load->view('blog/inicio');
		$this->load->view('footer');
	}

	public function busqueda() {
		$post = $this->input->post('buscar');
		
		$data = array(
			'title'  => 'Resultados',
			'descripcion' => '',
			'keywords'	=> '',
			'activo' => 'blog',
			'load_scripts' => 'layouts/funciones',
			'sub_activo' => 'listado_busqueda',
			'meta_key' => $post,
			'buscar' => $post,
		);
		$this->load->view('header', $data);
		$this->load->view('blog/inicio');
		$this->load->view('footer');
	}
}
