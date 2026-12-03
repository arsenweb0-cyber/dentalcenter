<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Tratamientos extends CI_Controller {
	public function index(){
		$data = array(
			'title' => 'Tratamientos | Healteeth Dental Center',
			'descripcion' => 'Transforma tu sonrisa con nuestros tratamientos dentales especializados. ',
			'keywords'	=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			implantes dentales, ortodoncia, endodoncia, odontopediatria, protesis dental, odontologia, periodoncia, maxilofacial, implante dental,
			brackets esteticos, ortodoncia invisible, brackets transparentes, blanqueamiento dental, odontopediatria, corona dental, carillas dentales,
			extraccion de muela, resina',
			'og_title' => 'Healteeth Dental Center',
			'og_url' => base_url(),
			'og_image' => base_url('theme/HT-OPENGRAPH-TRATAMIENTOS-202301-V0.jpg'),
			'og_description' => 'Especialistas certificados, dedicados a conseguir su mejor sonrisa.',
			'activo' => 'tratamientos',
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('tratamientos');
		$this->load->view('footer');
	}

	##Funciones para tratamientos
	public function alineadores_dentales(){
		$data = array(
			'title' 			=> 'Alineadores Dentales | Healteeth Dental Center',
			'descripcion' 		=> 'Los alineadores u ortodoncia invisible son una alternativa moderna a los tradicionales brackets metálicos.',
			'keywords'			=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			implantes dentales, ortodoncia, endodoncia, odontopediatria, protesis dental, odontologia, periodoncia, maxilofacial, implante dental,
			brackets esteticos, ortodoncia invisible, brackets transparentes, blanqueamiento dental, odontopediatria, corona dental, carillas dentales,
			extraccion de muela, resina',
			'og_title' 			=> 'Alineadores Dentales | Healteeth Dental Center',
			'og_url' 			=> base_url('tratamientos/alineadores-dentales'),
			'og_image' 			=> base_url('theme/HT-OPENGRAPH-TRATAMIENTOS-202301-V0.jpg'),
			'og_description' 	=> '',
			'activo' 			=> 'tratamientos',
			'fixedMenu' 		=> 'activo'
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('tratamientos/alineadores_dentales');
		$this->load->view('footer');
	}
	public function alargamiento_corona(){
		$data = array(
			'title' 			=> 'Alargamiento de Corona | Healteeth Dental Center',
			'descripcion' 		=> 'El alargamiento de corona es un procedimiento odontológico que se realiza para corregir dientes cortos o desgastados',
			'keywords'			=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			implantes dentales, ortodoncia, endodoncia, odontopediatria, protesis dental, odontologia, periodoncia, maxilofacial, implante dental,
			brackets esteticos, ortodoncia invisible, brackets transparentes, blanqueamiento dental, odontopediatria, corona dental, carillas dentales,
			extraccion de muela, resina',
			'og_title' 			=> 'Alineadores Dentales | Healteeth Dental Center',
			'og_url' 			=> base_url('tratamientos/alineadores-dentales'),
			'og_image' 			=> base_url('theme/HT-OPENGRAPH-TRATAMIENTOS-202301-V0.jpg'),
			'og_description' 	=> '',
			'activo' 			=> 'tratamientos',
			'fixedMenu' 		=> 'activo'
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('tratamientos/alargamiento-de-corona');
		$this->load->view('footer');
	}
	public function apicectomia(){
		$data = array(
			'title' 			=> 'Apicectomía | Healteeth Dental Center',
			'descripcion' 		=> '¡No deje que el dolor arruine su día! En nuestra clínica, ofrecemos una solución efectiva y avanzada: la apicectomía',
			'keywords'			=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			implantes dentales, ortodoncia, endodoncia, odontopediatria, protesis dental, odontologia, periodoncia, maxilofacial, implante dental,
			brackets esteticos, ortodoncia invisible, brackets transparentes, blanqueamiento dental, odontopediatria, corona dental, carillas dentales,
			extraccion de muela, resina',
			'og_title' 			=> 'apicectomía | Healteeth Dental Center',
			'og_url' 			=> base_url('tratamientos/alineadores-dentales'),
			'og_image' 			=> base_url('theme/HT-OPENGRAPH-TRATAMIENTOS-202301-V0.jpg'),
			'og_description' 	=> '',
			'activo' 			=> 'tratamientos',
			'fixedMenu' 		=> 'activo'
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('tratamientos/apicectomia');
		$this->load->view('footer');
	}
	public function blanqueamientos(){
		$data = array(
			'title' 			=> 'Blanqueamientos | Healteeth Dental Center',
			'descripcion' 		=> '',
			'keywords'			=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			implantes dentales, ortodoncia, endodoncia, odontopediatria, protesis dental, odontologia, periodoncia, maxilofacial, implante dental,
			brackets esteticos, ortodoncia invisible, brackets transparentes, blanqueamiento dental, odontopediatria, corona dental, carillas dentales,
			extraccion de muela, resina',
			'og_title' 			=> 'Blanqueamientos | Healteeth Dental Center',
			'og_url' 			=> base_url('tratamientos/blanqueamientos'),
			'og_image' 			=> base_url('theme/HT-OPENGRAPH-TRATAMIENTOS-202301-V0.jpg'),
			'og_description' 	=> '',
			'activo' 			=> 'tratamientos',
			'fixedMenu' 		=> 'activo'
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('tratamientos/blanqueamientos');
		$this->load->view('footer');
	}
	public function bruxismo(){
		$data = array(
			'title' 			=> 'Bruxismo | Healteeth Dental Center',
			'descripcion' 		=> '',
			'keywords'			=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			implantes dentales, ortodoncia, endodoncia, odontopediatria, protesis dental, odontologia, periodoncia, maxilofacial, implante dental,
			brackets esteticos, ortodoncia invisible, brackets transparentes, blanqueamiento dental, odontopediatria, corona dental, carillas dentales,
			extraccion de muela, resina',
			'og_title' 			=> 'Bruxismo | Healteeth Dental Center',
			'og_url' 			=> base_url('tratamientos/bruxismo'),
			'og_image' 			=> base_url('theme/HT-OPENGRAPH-TRATAMIENTOS-202301-V0.jpg'),
			'og_description' 	=> '',
			'activo' 			=> 'tratamientos',
			'fixedMenu' 		=> 'activo'
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('tratamientos/bruxismo');
		$this->load->view('footer');
	}

	public function carillas(){
		$data = array(
			'title' 			=> 'Carillas | Healteeth Dental Center',
			'descripcion' 		=> '',
			'keywords'			=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			implantes dentales, ortodoncia, endodoncia, odontopediatria, protesis dental, odontologia, periodoncia, maxilofacial, implante dental,
			brackets esteticos, ortodoncia invisible, brackets transparentes, blanqueamiento dental, odontopediatria, corona dental, carillas dentales,
			extraccion de muela, resina',
			'og_title' 			=> 'Bruxismo | Healteeth Dental Center',
			'og_url' 			=> base_url('tratamientos/carillas'),
			'og_image' 			=> base_url('theme/HT-OPENGRAPH-TRATAMIENTOS-202301-V0.jpg'),
			'og_description' 	=> '',
			'activo' 			=> 'tratamientos',
			'fixedMenu' 		=> 'activo'
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('tratamientos/carillas');
		$this->load->view('footer');
	}
	
	public function incrustaciones_dentales(){
		$data = array(
			'title' 			=> 'Incrustaciones Dentales | Healteeth Dental Center',
			'descripcion' 		=> '',
			'keywords'			=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			implantes dentales, ortodoncia, endodoncia, odontopediatria, protesis dental, odontologia, periodoncia, maxilofacial, implante dental,
			brackets esteticos, ortodoncia invisible, brackets transparentes, blanqueamiento dental, odontopediatria, corona dental, carillas dentales,
			extraccion de muela, resina',
			'og_title' 			=> 'Incrustaciones Dentales | Healteeth Dental Center',
			'og_url' 			=> base_url('tratamientos/incrustaciones-dentales'),
			'og_image' 			=> base_url('theme/HT-OPENGRAPH-TRATAMIENTOS-202301-V0.jpg'),
			'og_description' 	=> '',
			'activo' 			=> 'tratamientos',
			'fixedMenu' 		=> 'activo'
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('tratamientos/incrustaciones-dentales');
		$this->load->view('footer');
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
