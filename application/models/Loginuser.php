<?php
class Loginuser extends CI_Model {
	public function __construct() {
		parent::__construct();
	    date_default_timezone_set("America/Mexico_City");
	}

	public function getUser($user = '') {
	    $result = $this->db->query("SELECT * FROM cms_usuarios WHERE status = '1' AND correo = '" . $user . "' LIMIT 1");
	    if($result->num_rows() > 0) {
	      return $result->row();
	    } else {
	      return null;
	    }
	}

	public function make_newpassword_request($token, $user = '') {
	    date_default_timezone_set("America/Mexico_City");

	    $this->db->where('id_user', $user);
	    $verify_requests = $this->db->get('cms_resetpassword_requests', 1);

	    if($verify_requests->num_rows() > 0) {
	      $this->db->where('id', $verify_requests->row('id'));
	      $this->db->delete('cms_resetpassword_requests');
	    }

	    $data = array(
	        'id_user' => $user,
	        'token' => $token,
	        'fec_reg' => date("Y-m-d H:i:s"),
	    );
	    $this->db->insert('cms_resetpassword_requests', $data);
	}

	public function reset_password($post = '') {
	    if($post != null) {
	      $data = array(
	        'password' => md5(sha1($post['password']))
	      );
	      $this->db->where('id', $post['id_user']);
	      $this->db->update('cms_usuarios', $data);

	      return true;
	    } else {
	      return false;
	    }
	}

	public function agregar_usuario($post = '') {
		if($post != null) {
	      $data = array(
	        'nombre' => $post['nombre'],
	        'apellidos' => $post['apellidos'],
	        'correo' => $post['email'],
	        'password' => md5(sha1($post['password'])),
	        'perfil' => 3,
	        'fec_reg' => date("Y-m-d"),
	        'status' => 1,
	      );
	      $this->db->insert('cms_usuarios', $data);
	      $id_user = $this->db->insert_id();

	      return $id_user;
	    } else {
	      return false;
	    }
	}
}