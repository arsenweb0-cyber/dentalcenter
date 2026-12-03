<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Entradas extends MX_Controller {
	public function __construct() {
		parent::__construct();
        $this->load->library('session');
		$this->load->model('functions');
		$this->load->model('mentradas');
		$this->load->model('mcategorias');
		$this->load->model('mtags');
		$this->load->library('Enviar_emails');
	}

  	public function index() {
  		$this->verify_user();

		$this->db->where('status', 1);
		$result = $this->db->get('cms_entradas');

		$data = array(
			'active' => 'blog',
			'sub_active' => 'inicio',
			'entradas' => $result,
			'main_content' => 'entradas/inicio'
		);
		$this->load->view('layout', $data);
	}

	public function props_page($page_action = '') {
		$entradas = $this->mentradas->make_datatables($page_action);

	  	$data = array();
	  	$acciones = '';
	  	$author = '';
	  	$status = '';
	  	$i = 1;

	  	foreach($entradas as $key) {
	  		$acciones = '<a href="'.base_url('cms/entradas/editar_post/'.$key->id).'" style="margin: 0 3px;" class="btn btn-primary"><i class="fa fa-edit"></i></a>';

	  		$acciones .= '<a href="'.base_url('cms/entradas/comentarios/'.$key->id).'" class="btn btn-dark"><i class="fas fa-comment-alt"></i></a>';

	  		if($key->status == 0 || $key->status == 2) {
	  			$acciones .= '<a href="#" data-toggle="modal" data-target="#PUB'.$key->id.'" style="margin: 0 3px;" class="btn btn-success"><i class="fa fa-check"></i></a>';
	  		}

	  		if($key->status == 1) {
	  			$acciones .= '<a href="#" data-toggle="modal" data-target="#DRAFT'.$key->id.'" style="margin: 0 3px;" class="btn btn-info"><i class="fa fa-file"></i></a>';
	  		}

	  		if($key->status < 2) {
	  			$acciones .= '<a href="#" data-toggle="modal" data-target="#PAPELERA'.$key->id.'" style="margin: 0 3px;" class="btn btn-warning"><i class="fas fa-trash-alt"></i></a>';
	  		}

	  		if($key->status == 2) {
	  			$acciones .= '<a href="#" data-toggle="modal" data-target="#DEL'.$key->id.'" style="margin: 0 3px;" class="btn btn-danger"><i class="fa fa-times"></i></a>';
	  		}

	  		switch($key->status) {
	  			case '1':
		  			$status = "<span class='badge badge-success'>Publico</span>";
		  			break;

		  		case '2':
			  		$status = "<span class='badge badge-warning'>En papelera</span>";
			  		break;

			  	default:
				  	$status = "<span class='badge badge-info'>Draft</span>";
				  	break;
			}

			$data[] = array(
				'<td>'.$i.'</td>',
				'<td>
					<img alt="image" src="'.base_url('source/').$key->url_destacada.'" class="rounded-circle" width="40"  height="40" data-toggle="tooltip">
				</td>',
				'<td>'.$key->titulo.'</td>',
				'<td>'.$key->date_pub.'</td>',
				'<td>'.$key->alias.'</td>',
				$status,
				$acciones,
			);

			$i++;
		}

		$output = array(
			'draw' => intval($_POST['draw']),
			'recordsTotal' => $this->mentradas->get_all_data($page_action),
			'recordsFiltered' => $this->mentradas->get_filtered_data($page_action),
			'data' => $data
		);
		echo json_encode($output);
	}

	public function draft() {
		$this->verify_user();

		$this->db->where('status', 0);
		$result = $this->db->get('cms_entradas');

		$data = array(
			'active' => 'blog',
			'sub_active' => 'draft',
			'entradas' => $result,
			'main_content' => 'entradas/inicio'
		);
		$this->load->view('layout', $data);
	}

	public function papelera() {
		$this->verify_user();

		$this->db->where('status', 2);
		$result = $this->db->get('cms_entradas');

		$data = array(
			'active' => 'blog',
			'sub_active' => 'papelera',
			'entradas' => $result,
			'main_content' => 'entradas/inicio'
		);
		$this->load->view('layout', $data);
	}

  	public function agregar() {
  		$this->verify_user();

		$data = array(
			'active' => 'blog',
			'main_content' => 'entradas/agregar'
		);
		$this->load->view('layout', $data);
	}

	public function add() {
		$this->verify_user();

		// echo 'Titulo :'.$this->input->post('titulo').'<br>';

		// $slug = $this->slug($this->input->post('titulo'), 'cms_entradas');
		// echo 'Nuevo Slug :'.$slug.'<br>';

		$data = $this->input->post();
		$bool = $this->mentradas->agregar($data);

		if($bool) {
			redirect(base_url('cms/entradas#SUCCESS'));
		} else {
			redirect(base_url('cms/entradas#ERROR'));
		}
	}

	public function editar_post($id = '') {
		$this->verify_user();

		$this->db->where('id', $id);
		$result = $this->db->get('cms_entradas', 1);

		$this->db->where('id_entrada', $result->row('id'));
		$open_graph = $this->db->get('cms_entradas_opengraph', 1);

		if($result->num_rows() > 0) {
			$data = array(
				'active' => 'blog',
				'entrada' => $result,
				'open_graph' => $open_graph,
				'main_content' => 'entradas/editar'
			);
			$this->load->view('layout', $data);
		} else {
			redirect(base_url('cms/entradas'));
		}
	}

	public function edit() {
		$this->verify_user();

		$id = $this->input->post('id');
		$post = $this->input->post();
		$bool = $this->mentradas->editar($post);

		if($bool) {
			redirect(base_url('cms/entradas/editar_post/'.$id.'#SUCCESS'));
		} else {
			redirect(base_url('cms/entradas/editar_post/'.$id.'#ERROR'));
		}
	}

	public function comentarios($id = '') {
		$this->verify_user();

		$this->db->where('id', $id);
		$result = $this->db->get('cms_entradas', 1);

		if($result->num_rows() > 0) {
			$data = array(
				'active' => 'blog',
				'entrada' => $result,
				'main_content' => 'entradas/comentarios'
			);
			$this->load->view('layout', $data);
		} else {
			redirect(base_url('cms/entradas'));
		}
	}

	public function responder($id = '') {
		$this->verify_user();

		$this->db->where('id', $id);
		$result = $this->db->get('cms_entradas_comentarios', 1);

		if($result->num_rows() > 0) {
			$data = array(
				'active' => 'blog',
				'comentario' => $result,
				'main_content' => 'entradas/responder_comentario'
			);
			$this->load->view('layout', $data);
		} else {
			redirect(base_url('cms/entradas'));
		}	
	}

	public function make_reply() {
		$this->verify_user();

		$data = $this->input->post();
		$bool = $this->mentradas->crear_respuesta($data);

		if($bool) {
			$comment_author = $this->functions->get_user_from_comment($this->input->post('id_comentario'));
			
			$comment_author_type = $this->functions->type_user_from_comment($this->input->post('id_comentario'));
			switch($comment_author_type) {
		      case 1:
		        $is_user_registred = true;
		        break;

		      case 2:
		        $is_user_registred = false;
		        break;
		    }

			$this->db->where('id', $this->input->post('id_entrada'));
			$entrada = $this->db->get('cms_entradas', 1);

			$post = array(
				'entrada' => $entrada,
			);

			if($is_user_registred) {
				$mensaje = $this->load->view('entradas/mail_reply', $post, true);

				$asunto = 'Un moderador ha respondido ha tu comentario | Healteeth - Blog';
				$sepudo = $this->enviar_emails->enviar_email_contacto($mensaje, $asunto, $comment_author->row('correo'));

				if($sepudo) {
					redirect(base_url('cms/entradas/comentarios/'.$this->input->post('id_entrada').'#SUCCESS'));
				} else {
					redirect(base_url('cms/entradas/comentarios/'.$this->input->post('id_entrada').'#ERROR_MAIL'));
				}
			} else {
				redirect(base_url('cms/entradas/comentarios/'.$this->input->post('id_entrada').'#SUCCESS'));
			}
		} else {
			redirect(base_url('cms/entradas/comentarios/'.$this->input->post('id_entrada').'#ERROR'));
		}
	}

	public function del() {
		$this->verify_user();

		$post = $this->input->post();
		$bool = $this->mentradas->eliminar($post);

		if($bool) {
			redirect(base_url('cms/entradas/#SUCCESS'));
		} else {
			redirect(base_url('cms/entradas/#ERROR'));
		}
	}

	public function del_comment() {
		$this->verify_user();

		$data = $this->input->post();
		$bool = $this->mentradas->eliminar_comentario($data);

		if($bool) {
			redirect(base_url('cms/entradas/comentarios/'.$this->input->post('id_entrada').'#SUCCESS'));
		} else {
			redirect(base_url('cms/entradas/comentarios/'.$this->input->post('id_entrada').'#ERROR'));
		}
	}

	public function trash() {
		$this->verify_user();

		$post = $this->input->post();
		$bool = $this->mentradas->mover_papelera($post);

		if($bool) {
			redirect(base_url('cms/entradas/#SUCCESS'));
		} else {
			redirect(base_url('cms/entradas/#ERROR'));
		}
	}

	public function categorias() {
		$this->verify_user();
		$result = $this->db->get('cms_categorias');

		$data = array(
			'active' => 'blog',
			'categorias' => $result,
			'main_content' => 'entradas/categorias'
		);
		$this->load->view('layout', $data);
	}

	public function editcategoria() {
		$this->verify_user();

		$post = $this->input->post();
		$bool = $this->mcategorias->editar($post);

		if($bool) {
			redirect(base_url('cms/entradas/categorias/#SUCCESS'));
		} else {
			redirect(base_url('cms/entradas/categorias/#ERROR'));
		}
	}

	public function delcategoria() {
		$this->verify_user();

		$post = $this->input->post();
		$bool = $this->mcategorias->eliminar($post);

		if($bool) {
			redirect(base_url('cms/entradas/categorias/#SUCCESS'));
		} else {
			redirect(base_url('cms/entradas/categorias/#ERROR'));
		}
	}

	public function addcategoria() {
		$this->verify_user();

		 $post = $this->input->post();
		 $bool = $this->mcategorias->agregar_categoria($post);

		 if($bool) {
		 	redirect(base_url('cms/entradas/categorias/#SUCCESS'));
		 } else {
		 	redirect(base_url('cms/entradas/categorias/#ERROR'));
		 }
	}

	public function add_cat_ajax() {
		$data = $this->input->post();
		$id = $this->mcategorias->agregar_categoria($data);

		if($id) {
			$this->db->where('id', $id);
			$categoria = $this->db->get('cms_categorias', 1);
		?>
			<div class="custom-switches-stacked mt-2">
				<label class="custom-switch">
					<input type="checkbox" name="categoria[]" value="<?= $categoria->row('id'); ?>" class="custom-switch-input">
					<span class="custom-switch-indicator"></span>
					<span class="custom-switch-description"><?= $categoria->row('nombre'); ?></span>
				</label>
			</div>
			<script type="text/javascript">
				iziToast.success({
					title: '¡Acción exitosa!',
					message: 'Los datos han sido actualizados.',
					position: 'topCenter'
				});
			</script>
		<?php
		}
	}

	public function etiquetas() {
		$this->verify_user();

		$result = $this->db->get('cms_etiquetas');

		$data = array(
			'active' => 'blog',
			'etiquetas' => $result,
			'main_content' => 'entradas/etiquetas'
		);
		$this->load->view('layout', $data);
	}

	public function editetiqueta() {
		$this->verify_user();

		$post = $this->input->post();
		$bool = $this->mtags->editar($post);

		if($bool) {
			redirect(base_url('cms/entradas/etiquetas/#SUCCESS'));
		} else {
			redirect(base_url('cms/entradas/etiquetas/#ERROR'));
		}
	}

	public function deletiqueta() {
		$this->verify_user();

		$post = $this->input->post();
		$bool = $this->mtags->eliminar($post);

		if($bool) {
			redirect(base_url('cms/entradas/etiquetas/#SUCCESS'));
		} else {
			redirect(base_url('cms/entradas/etiquetas/#ERROR'));
		}
	}

	public function addetiqueta() {
		$this->verify_user();

		$post = $this->input->post();
		$bool = $this->mtags->agregar_tag($post);

		if($bool) {
			redirect(base_url('cms/entradas/etiquetas/#SUCCESS'));
		} else {
			redirect(base_url('cms/entradas/etiquetas/#ERROR'));
		}
	}

	public function add_tag_ajax() {
		$data = $this->input->post();
		$id = $this->mtags->agregar_tag($data);

		if($id) {
			$this->db->where('id', $id);
			$tag = $this->db->get('cms_etiquetas', 1);
		?>
			<div class="custom-switches-stacked mt-2">
				<label class="custom-switch">
					<input type="checkbox" name="etiqueta[]" value="<?= $tag->row('id'); ?>" class="custom-switch-input">
					<span class="custom-switch-indicator"></span>
					<span class="custom-switch-description"><?= $tag->row('nombre'); ?></span>
				</label>
			</div>
			<script type="text/javascript">
				iziToast.success({
					title: '¡Acción exitosa!',
					message: 'Los datos han sido actualizados.',
					position: 'topCenter'
				});
			</script>
		<?php
		}
	}

	public function publish() {
		$this->verify_user();

		$data = $this->input->post();
		$bool = $this->mentradas->publicar($data);

		if($bool) {
			redirect(base_url('cms/entradas#SUCCESS'));
		} else {
			redirect(base_url('cms/entradas#ERROR'));
		}
	}

	public function make_draft() {
		$this->verify_user();
		
		$data = $this->input->post();
		$bool = $this->mentradas->pasar_draft($data);

		if($bool) {
			redirect(base_url('cms/entradas#SUCCESS'));
		} else {
			redirect(base_url('cms/entradas#ERROR'));
		}
	}

	function verify_user() {
		if($this->session->userdata('log')) {
			if($this->session->userdata('perfil') > 2) {
				redirect(base_url());
			}
		} else {
			redirect(base_url('cms/login'));
		}
	}
}
