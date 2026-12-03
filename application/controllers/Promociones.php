<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Promociones extends CI_Controller {
	public function index(){
		$data = array(
			'title' => 'Promociones | Healteeth Dental Center',
			'descripcion' => 'Aprovecha nuestras promociones para que luzcas una sonrisa saludable y radiante.',
			'keywords'	=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			limpieza dental, resina, brackets esteticos',
			'og_title' => 'Healteeth Dental Center',
			'og_url' => base_url(),
			'og_title' => base_url('theme/HT-OPENGRAPH-PROMOCIONES-202301-V0.jpg'),
			'og_description' => 'Especialistas certificados, dedicados a conseguir su mejor sonrisa.',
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
