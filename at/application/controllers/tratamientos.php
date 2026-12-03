<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Tratamientos extends CI_Controller {
	public function index(){
		$data = array(
			'title' => 'Tratamientos | Healteeth Dental Center',
			'descripcion' => 'La prevención y enseñar al paciente es la mejor arma contra la enfermedad.',
			'keywords'	=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			implantes dentales, ortodoncia, endodoncia, odontopediatria, protesis dental, odontologia, periodoncia, maxilofacial, implante dental,
			brackets esteticos, ortodoncia invisible, brackets transparentes, blanqueamiento dental, odontopediatria, corona dental, carillas dentales,
			extraccion de muela, resina',
			'activo' => 'tratamientos',
		);
		// header("Refresh:5");
		$this->load->view('header', $data);
		$this->load->view('tratamientos');
		$this->load->view('footer');
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
