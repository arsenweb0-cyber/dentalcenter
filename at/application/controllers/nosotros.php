<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Nosotros extends CI_Controller {
	public function index(){
		$data = array(
			'title' => 'Nosotros | Healteeth Dental Center',
			'descripcion' => 'Contamos con un equipo certificado con años de experiencia y formación constante en las distintas especialidades de la odontología.',
			'keywords'	=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes',
			'activo' => 'nosotros',
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('nosotros');
		$this->load->view('footer');
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
