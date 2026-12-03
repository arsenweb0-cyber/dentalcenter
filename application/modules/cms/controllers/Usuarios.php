<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Usuarios extends MX_Controller {
	public function __construct() {
		parent::__construct();
        $this->load->library('session');
		$this->load->model('functions');
		$this->load->model('users');
		$this->load->library('enviar_emails');
	}

	public function index() {
		if($this->session->userdata('log')) {
			if($this->session->userdata('perfil') == 1) {
				$this->db->where('perfil <', 3);
				$usuarios = $this->db->get('cms_usuarios');

				$data = array(
					'active' => 'usuarios',
					'usuarios' => $usuarios,
					'main_content' => 'usuarios/inicio'
				);
				$this->load->view('layout', $data);
			} else {
				redirect(base_url('cms/'));
			}
		} else {
			redirect(base_url('cms/login'));
		}
	}

	public function add() {
		if($this->session->userdata('log')) {
			if($this->session->userdata('perfil') == 1) {
				$data = $this->input->post();

				$correo = $this->input->post('correo');

				$this->db->where('correo', $correo);
				$comprobar = $this->db->get('cms_usuarios');

				if($comprobar->num_rows() == 0) {
					$id = $this->users->agregar($data);

					if($id) {
						date_default_timezone_set("America/Mexico_City");

						$this->db->where('id', $id);
						$usuario = $this->db->get('cms_usuarios', 1);
						$post = array(
							'correo' => $usuario->row('correo')
						);


						if($this->input->post('password') != '') {
							$post['password'] = $this->input->post('password');
						} else {
							$post['password'] = 'CMSHealteeth'.date("Y");
						}

						$mensaje = $this->load->view('usuarios/mail_usuario', $post, true);

						$asunto = 'Healteeth - CMS';
						$enviado = $this->enviar_emails->enviar_email_contacto($mensaje, $asunto, $usuario->row('correo'));

						if(!$enviado) {
							redirect(base_url('cms/usuarios#ERROR'));
						} else {
							redirect(base_url('cms/usuarios#SUCCESS'));
						}
					} else {
						redirect(base_url('cms/usuarios#ERROR'));
					}
				} else {
					redirect(base_url('cms/usuarios#USERISSET'));
				}
			} else {
				redirect(base_url('cms'));
			}
		} else {
			redirect(base_url('cms/login'));
		}
	}

	public function update() {
		if($this->session->userdata('log')) {
			if($this->session->userdata('perfil') ==1) {
				$this->db->where('id', $this->input->post('id'));
				$usuario = $this->db->get('cms_usuarios', 1);
				$perfil = $usuario->row('perfil');
				$correo = $usuario->row('correo');

				$data = $this->input->post();
				$bool = $this->users->editar($data);

				echo $bool;

				if($bool == 'user exits') {
					redirect(base_url('cms/usuarios#USERISSET'));
				} else {
					if($bool == 'true') {
						if($this->input->post('correo') != $correo) {
							$post = array(
								'acorreo' => $correo,
								'ncorreo' => $this->input->post('correo'),
							);
							$correo = $this->input->post('correo');


							$mensaje = $this->load->view('usuarios/mail_correo', $post, true);

							$asunto = 'Healteeth - CMS';
							$enviado = $this->enviar_emails->enviar_email_contacto($mensaje, $asunto, $correo);
						}
						if($perfil != $this->input->post('perfil')) {
							$post = array(
								'aperfil' => $perfil,
								'nperfil' => $this->input->post('perfil'),
							);


							$mensaje = $this->load->view('usuarios/mail_perfil', $post, true);

							$asunto = 'Healteeth - CMS';
							$enviado = $this->enviar_emails->enviar_email_contacto($mensaje, $asunto, $correo);
						}
						if($this->input->post('password') != '') {
							$post = array(
								'password' => $this->input->post('password'),
							);


							$mensaje = $this->load->view('usuarios/mail_password', $post, true);

							$asunto = 'Healteeth - CMS';
							$enviado = $this->enviar_emails->enviar_email_contacto($mensaje, $asunto, $correo);
						}

						redirect(base_url('cms/usuarios#SUCCESS'));
					} else {
						redirect(base_url('cms/usuarios#ERROR'));
					}
				}
			} else {
				redirect(base_url('cms'));
			}
		} else {
			redirect(base_url('cms/login'));
		}
	}

	public function delete() {
		if($this->session->userdata('log')) {
			if($this->session->userdata('perfil') == 1) {
				$data = $this->input->post();
				$bool = $this->users->eliminar($data);

				if($bool) {
					redirect(base_url('cms/usuarios#SUCCESS'));
				} else {
					redirect(base_url('cms/usuarios#ERROR'));
				}
			} else {
				redirect(base_url('cms/login'));
			}
		} else {
			redirect(base_url('cms/login'));
		}
	}
}
