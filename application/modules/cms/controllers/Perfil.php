<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Perfil extends MX_Controller {
	public function __construct() {
		parent::__construct();
        $this->load->library('session');
		$this->load->model('functions');
		$this->load->model('users');
	}

	public function index() {
		$this->verify_user();

		$data = array(
			'active' => 'perfil',
			'main_content' => 'perfil',
		);
		$this->load->view('layout', $data);
	}

	public function checkpass() {
		$pass = $this->input->post();
		$bool = $this->functions->validatepass($pass);

		if($bool) {
			echo "true";
		} else {
			echo "false";
		}
	}

	public function editar() {
		$this->verify_user();

		$post = $this->input->post();
		$bool = $this->users->editar_perfil($post);

		if($bool) {
			redirect(base_url('cms/perfil#SUCCESS'));
		} else {
			redirect(base_url('cms/perfil#ERRORPASS'));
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
