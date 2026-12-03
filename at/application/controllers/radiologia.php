<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Radiologia extends CI_Controller {
	public function index(){
		$data = array(
			'title' => 'Radiologia | Healteeth Dental Center',
			'descripcion' => 'Conoce nuestros Planes Dentales.',
			'keywords'	=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			limpieza dental, resina, brackets esteticos',
			'activo' => 'radiologia',
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('radiologia');
		$this->load->view('footer');
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
