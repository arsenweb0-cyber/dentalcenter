<?php

class Loggin extends CI_Model {
	public function getUsers($user = '') {
		$result = $this->db->query("SELECT * FROM cms_usuarios WHERE status = '1' LIMIT 1");
		if ($result->num_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	public function getUser($user = '') {
		$result = $this->db->query("SELECT * FROM cms_usuarios WHERE status = '1' AND correo = '" . $user . "' LIMIT 1");
		if($result->num_rows() > 0) {
			return $result->row();
		} else {
			return null;
		}
	}
}
