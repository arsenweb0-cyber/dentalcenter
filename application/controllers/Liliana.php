<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Liliana extends CI_Controller {

	public function index(){
		$data = array(
			'title' => 'C.D.E.E. Liliana López Maldonado | Healteeth Dental Center',
			'descripcion' => 'Mejora tu salud bucal con especialistas en endodoncia, prótesis e implantes.',
			'keywords'	=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			implantes dentales, ortodoncia, endodoncia, odontopediatria, protesis dental, odontologia, periodoncia, maxilofacial, implante dental,
			brackets esteticos, ortodoncia invisible, brackets transparentes, blanqueamiento dental, odontopediatria, corona dental, carillas dentales,
			extraccion de muela, resina',
			'og_title' => 'Healteeth Dental Center',
			'og_url' => base_url(),
			'og_image' => base_url('theme/HT-OPENGRAPH-202301-V0.jpg'),
			'og_description' => 'Especialistas certificados, dedicados a conseguir su mejor sonrisa.',
			'activo' => 'nosotros',
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('liliana');
		$this->load->view('footer');
	}

}

/* End of file liliana.php */
/* Location: ./application/controllers/liliana.php */
