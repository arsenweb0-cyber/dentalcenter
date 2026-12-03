<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Nosotros extends CI_Controller {
	public function index(){
		$data = array(
			'title' => 'Nosotros | Healteeth Dental Center',
			'descripcion' => 'Tendrás una excelente atención con nuestro equipo certificado en tratamientos de vanguardia.',
			'keywords'	=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes',
			'og_title' => 'Healteeth Dental Center',
			'og_url' => base_url(),
			'og_title' => base_url('theme/HT-OPENGRAPH-NOSOTROS-202301-V0.jpg'),
			'og_description' => 'Especialistas certificados, dedicados a conseguir su mejor sonrisa.',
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
