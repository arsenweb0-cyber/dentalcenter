<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Liliana extends CI_Controller {

	public function index(){
		$data = array(
			'title' => 'C.D.E.E. Liliana López Maldonado | Healteeth Dental Center',
			'descripcion' => 'La prevención y enseñar al paciente es la mejor arma contra la enfermedad.',
			'keywords'	=> 'Healteeth, Healteeth Dental Center, clinica dental, clinicas dentales, consultorio dental, blanqueamiento de dientes,
			implantes dentales, ortodoncia, endodoncia, odontopediatria, protesis dental, odontologia, periodoncia, maxilofacial, implante dental,
			brackets esteticos, ortodoncia invisible, brackets transparentes, blanqueamiento dental, odontopediatria, corona dental, carillas dentales,
			extraccion de muela, resina',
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
