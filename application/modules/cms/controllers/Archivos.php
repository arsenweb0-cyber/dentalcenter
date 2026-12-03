<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Archivos extends MX_Controller {
	public function __construct() {
		parent::__construct();
        $this->load->library('session');
		$this->load->model('functions');
	}

  public function index() {
  		$this->verify_user();

		$data = array(
			'active' => 'archivos',
			'main_content' => 'archivos'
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
