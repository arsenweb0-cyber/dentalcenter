<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Medios extends MX_Controller {
	public function __construct() {
		parent::__construct();
        $this->load->library('session');
		$this->load->model('functions');
	}

  public function index() {
		if($this->session->userdata('log')) {
			$data = array(
				'active' => 'medios',
				'main_content' => 'medios'
			);
			$this->load->view('layout', $data);
		} else {
			redirect(base_url('cms/login'));
		}
	}
}
