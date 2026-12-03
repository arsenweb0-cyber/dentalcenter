<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Promociones extends CI_Controller {
	public function index(){
		$data = array(
			'title' => 'Promociones | Healteeth Dental Center',
			'descripcion' => 'Conoce nuestros Planes Dentales.',
			'keywords'	=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			limpieza dental, resina, brackets esteticos',
			'activo' => 'promociones',
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('promociones');
		$this->load->view('footer');
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
