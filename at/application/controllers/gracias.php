<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Gracias extends CI_Controller {
	public function index(){
		$data = array(
			'title' => 'Healteeth Dental Center',
			'descripcion' => '',
			'keywords'	=> '',
			'activo' => 'gracias',
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('gracias');
		$this->load->view('footer');
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */