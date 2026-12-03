<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Process extends CI_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->library('email');
	}

	public function index() {
		if($this->input->post() == null) {
			redirect(base_url());
		} else {
			$verificar = $this->input->post('campo_verificar');
			$form_name = $this->input->post('form_name');

			if($verificar == '') {
				switch($form_name) {
					case 'contacto_general':
						$data = array(
							'nombre' => $this->input->post('Field1'),
							'telefono' => $this->input->post('Field2'),
							'email' => $this->input->post('Field3'),
							'comentarios' => $this->input->post('Field4'),
							'activo' => 'send_form',
		        		);

						$this->load->view('header', $data);
		        		$this->load->view('forms/contacto_general');
		        		$this->load->view('footer', $data);
					break;

					case 'tratamientos':
						$data = array(
							'nombre' => $this->input->post('nombre'),
							'telefono' => $this->input->post('telefono'),
							'email' => $this->input->post('email'),
							'fecha_tentativa' => $this->input->post('fecha_tentativa'),
							'tratamiento' => $this->input->post('tratamiento'),
							'activo' => 'send_form',
		        		);

						$this->load->view('header', $data);
		        		$this->load->view('forms/tratamientos');
		        		$this->load->view('footer', $data);
					break;

					default:
						// $this->spam();
						redirect(base_url('robot'));
					break;
				}
			} else {
				// $this->spam();
				redirect(base_url('robot'));
			}
		}
	}

	private function spam() {
		$config = array(
			'protocol'  => 'smtp',
			'smtp_host' => 'ssl://smtp.googlemail.com',
			'smtp_port' => 465,
			'smtp_user' => getenv('DENTAL_SMTP_USER') ?: '',
			'smtp_pass' => getenv('DENTAL_SMTP_PASSWORD') ?: '',
			'mailtype'  => 'html',
			'charset'   => 'utf-8',
			'wordwrap' => TRUE
		);
		$this->email->initialize($config);
		$this->email->set_mailtype("html");
		$this->email->set_newline("\r\n");
		$mensaje = '
		<h3 style="font-family:Tahoma,sans-serif;">Se ha detectado spam</h3>
		<table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
		<tbody>
		<tr style="background-color:#fff">
		<td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">
		Estos son los datos que envio el robot:<br>
		'.$this->input->post('campo_verificar').'<br>
		'.$this->input->post('form_name').'<br>
		</td>
		</tr>
		</tbody>
		</table>';

		$this->email->from('noreply@nodo5.com', 'Sistema Web Interno');
		$this->email->to('cesar@nodo5.com');
		$this->email->subject('Spam detectado');
		$this->email->message($mensaje);
		$this->email->send();

		redirect(base_url('robot'));
	}
}
