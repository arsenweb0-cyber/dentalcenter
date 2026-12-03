<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends MX_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model('loggin');
        $this->load->library('session');
	}

	public function index() {
	    if ($this->session->userdata('log')) {
	      redirect(base_url('cms'));
	    } else {
	      $this->load->view('login');
	    }
	}

	public function verify() {
		$user = $this->input->post('email');
		$pass = md5(sha1($this->input->post('password')));
		$user = $this->loggin->getUser($user);

		if($user != null) {
			if($user->status == 1 && $user->perfil < 3) {
				if($user->password == $pass) {
					$data = array(
						'id' => $user->id,
						'nombre' => $user->nombre,
						'perfil' => $user->perfil,
						'log' => true
					);
					if($user->last_acc == '0000-00-00 00:00:00') {
						$data['first_session'] = true;
					} else {
						$data['first_session'] = false;
					}
					$this->session->set_userdata($data);

					date_default_timezone_set("America/Mexico_City");

					$dat = array(
						'last_acc' => date("Y-m-d H:i:s")
					);
					$this->db->where('id', $this->session->userdata('id'));
					$this->db->update('cms_usuarios', $dat);

					redirect(base_url('cms'));
				} else {
					$data['ms'] = 'Correo Electrónico / Contraseña incorrecto';
					$this->load->view('login', $data);
				}
			} else {
				$data['ms'] = 'No se encontró el usuario';
				$this->load->view('login', $data);
			}
		} else {
			$data['ms'] = 'No se encontró el usuario';
			$this->load->view('login', $data);
		}
	}

	public function logout() {
		$this->session->sess_destroy();
		redirect(base_url());
	}
}
