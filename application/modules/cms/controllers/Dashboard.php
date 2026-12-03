<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MX_Controller {
	public function __construct() {
		parent::__construct();

		$this->load->model('functions');
        $this->load->library('session');
	}

	public function index() {
		$this->verify_user();

		$this->db->where('status', 1);
		$usuarios = $this->db->get('cms_usuarios');

		$this->db->where('status', 1);
		$this->db->order_by('date_pub', 'desc');
		$entradas = $this->db->get('cms_entradas', 5);

		$data = array(
			'active' => 'dashboard',
			'usuarios' => $usuarios,
			'entradas' => $entradas,
			'main_content' => 'dashboard'
		);
		$this->load->view('layout', $data);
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
