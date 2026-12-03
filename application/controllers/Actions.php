<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Actions extends MX_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model('BlogActions');
		$this->load->model('functions');
		$this->load->library('enviar_emails');
	}

	public function index() {
		redirect(base_url());
	}

	public function make_comment() {
		$slug = $this->input->post('slug_post');

		if($this->input->post('saveuser') == null) {
			$saveuser = 'make_shadow_user';
		} else {
			$saveuser = $this->input->post('saveuser');
		}

		$this->db->where('correo', $this->input->post('email'));
		$verify_user = $this->db->get('cms_usuarios', 1);
		if($verify_user->num_rows() == 0) {
			// No esta registrado
			$is_user_registred = true;
		} else {
			// Esta registrado
			$is_user_registred = false;
		}

		$data = $this->input->post();
		$id_comment = $this->BlogActions->crear_comentario($data, $saveuser);

		if($this->input->post('saveuser') == null) {
			$this->db->where('id', $id_comment);
			$comment = $this->db->get('cms_entradas_comentarios', 1);

			$this->db->where('id', $comment->row('id'));
			$usuario = $this->db->get('cms_shadow_users', 1);
		} else {
			$this->db->where('id', $id_comment);
			$comment = $this->db->get('cms_entradas_comentarios', 1);

			$this->db->where('id', $comment->row('id_user'));
			$usuario = $this->db->get('cms_usuarios', 1);
		}

		if($this->input->post('saveuser') == 1) {
			date_default_timezone_set("America/Mexico_City");
			
			if($is_user_registred) {
				$password = $this->BlogActions->random_password();
				$encrypt_password = md5(sha1($password));

				$dataP = array(
					'password' => $encrypt_password
				);
				$this->db->where('id', $usuario->row('id'));
				$this->db->update('cms_usuarios', $dataP);

				$post = array(
					'correo' => $usuario->row('correo'),
					'password' => $password
				);

				$mensaje = $this->load->view('mail_usuario', $post, true);

				$asunto = 'Instituto Latino Americano Cuernavaca - Blog';
				$this->enviar_emails->enviar_email_contacto($mensaje, $asunto, $usuario->row('correo'));
			}

			$dataLog = array(
				'id' => $usuario->row('id'),
				'nombre' => $usuario->row('nombre'),
				'perfil' => $usuario->row('perfil'),
				'log' => true
			);
			$this->session->set_userdata($dataLog);

			$dat = array(
				'last_acc' => date("Y-m-d H:i:s")
			);
			$this->db->where('id', $this->session->userdata('id'));
			$this->db->update('cms_usuarios', $dat);

			switch($this->input->post('rel')) {
				case 'blog':
					redirect(base_url('blog/').$slug.'?comentario='.$id_comment);
					break;
			}
		} else {
			if($id_comment) {
				switch($this->input->post('rel')) {
					case 'blog':
						redirect(base_url('blog/').$slug.'?comentario='.$id_comment);
						break;
				}
			} else {
				switch($this->input->post('rel')) {
					case 'blog':
						redirect(base_url('blog/').$slug.'#COMMENTS');
						break;
				}
			}
		}
	}

	public function make_reply() {
		$data = $this->input->post();
		$id_respuesta = $this->BlogActions->crear_respuesta($data);

		$this->db->where('id', $this->input->post('id_entrada'));
		$entrada = $this->db->get('cms_entradas', 1);

		$this->db->where('id', $this->input->post('id_user'));
		$user = $this->db->get('cms_usuarios', 1);

		$author_type = $this->functions->get_autor_type_bycomment($this->input->post('id_comentario'));

		$author_comment = $this->functions->get_autor_bycomment($this->input->post('id_comentario'));

		if($author_type->row('type_user') == 1) {
			$is_user_registred = true;
		} else {
			$is_user_registred = false;
		}

		if($is_user_registred) {
			$post = array(
				'usuario' => $user,
				'autor' => $author_comment,
				'entrada' => $entrada,
			);

			$mensaje = $this->load->view('mail_reply', $post, true);

			$asunto = $user->row('nombre').' '.$user->row('apellidos').' ha respondido ha tu comentario | Instituto Latino Americano Cuernavaca - Blog';
			$this->enviar_emails->enviar_email_contacto($mensaje, $asunto, $author_comment->row('correo'));
		}

		if($id_respuesta) {
			redirect(base_url('blog/').$entrada->row('slug').'?respuesta='.$id_respuesta);
		}
	}
}