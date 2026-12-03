<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Cosmetica extends CI_Controller {
	public function index(){
		$data = array(
			'title' => 'Cosmética | Healteeth Dental Center',
			'descripcion' => '',
			'keywords'	=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,implantes dentales,
			ortodoncia, limpieza dental, ortodoncia, endodoncia, protesis dental, periodoncia, odontopediatria, implantes dentales',
			'og_title' => 'Healteeth Dental Center',
			'og_url' => base_url(),
			'og_image' => base_url('theme/HT-OPENGRAPH-202301-V0.jpg'),
			'og_description' => 'Especialistas certificados, dedicados a conseguir su mejor sonrisa.',
			'activo' => 'cosmetica',
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('cosmetica');
		$this->load->view('footer');
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
