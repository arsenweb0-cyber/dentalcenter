<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Inicio extends CI_Controller {
	public function index(){
		$data = array(
			'title' => 'Healteeth Dental Center',
			'descripcion' => 'En Healteeth Dental Center, ofrecemos atención con especialistas certificados, dedicados a conseguir su mejor sonrisa, apoyados en tecnología de vanguardia.',
			'keywords'	=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,implantes dentales,
			ortodoncia, limpieza dental, ortodoncia, endodoncia, protesis dental, periodoncia, odontopediatria, implantes dentales',
			'activo' => 'inicio',
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('inicio');
		$this->load->view('footer');
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
