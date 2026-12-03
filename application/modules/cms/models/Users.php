<?php
class Users extends CI_Model {
	public function __construct() {
		parent::__construct();
		$this->load->model('mentradas');
		$this->load->model('crear_slug');
	}

	public function editar($post) {
		if($post != null) {
			$this->db->where('id', $post['id']);
			$user = $this->db->get('cms_usuarios', 1);

			if($post['added_alias'] == '') {
				$this->db->where('term_id', $user->row('id'));
				$this->db->where('meta_value', 'usuario_alias');
				$isset_term = $this->db->get('cms_termmeta', 1);

				$dataT = array(
					'meta_key' => $post['alias'],
				);
				$this->db->where('id', $isset_term->row('id'));
				$this->db->update('cms_termmeta', $dataT);
			} else {
				if($post['added_alias'] != '') {
					$slug = $this->crear_slug->slug($post['added_alias'], 'cms_usuarios_alias');

					$dataA = array(
						'alias' =>  $post['added_alias'],
						'slug' => $slug,
					);
					$this->db->insert('cms_usuarios_alias', $dataA);
					$id_alias = $this->db->insert_id();

					$this->db->where('term_id', $user->row('id'));
					$this->db->where('meta_value', 'usuario_alias');
					$isset_term = $this->db->get('cms_termmeta', 1);

					$dataT = array(
						'meta_key' => $id_alias,
						'meta_value' => 'usuario_alias'
					);
					$this->db->where('id', $isset_term->row('id'));
					$this->db->update('cms_termmeta', $dataT);
				}
			}

			$data = array(
				'perfil' => $post['perfil'],
				'status' => $post['status'],
			);
			if($post['password'] != '') {
				$data['password'] = md5(sha1($post['password']));
			}
			if($post['correo'] != $user->row('correo')) {
				$result = $this->db->query("SELECT * FROM cms_usuarios WHERE correo = '" . $post['correo'] . "' LIMIT 1");

				if($result->num_rows() > 0) {
					if($result->row('id') != $user->row('id')) {
						return 'user exits';
					}
				} else {
					$data['correo'] = $post['correo'];

					$this->db->where('id', $post['id']);
					$this->db->update('cms_usuarios', $data);

					return 'true';
				}
			} else {
				$data['correo'] = $post['correo'];

				$this->db->where('id', $post['id']);
				$this->db->update('cms_usuarios', $data);

				return 'true';
			}
		} else {
			return 'false';
		}
	}

	public function agregar($post) {
		if($post != null) {
			date_default_timezone_set("America/Mexico_City");

			$data = array(
				'nombre' => $post['nombre'],
				'apellidos' => $post['apellidos'],
				'correo' => $post['correo'],
				'perfil' => $post['perfil'],
				'status' => 1,
				'fec_reg' => date("Y-m-d"),
			);
			if($post['password'] != '') {
				$data['password'] = md5(sha1($post['password']));
			} else {
				$data['password'] = md5(sha1('CMSHealteeth'.date("Y")));
			}

			$this->db->insert('cms_usuarios', $data);
			$id = $this->db->insert_id();

			if($post['added_alias'] == '') {
				$dataT = array(
					'term_id' => $id,
					'meta_key' => $post['alias'],
					'meta_value' => 'usuario_alias'
				);
				$this->db->insert('cms_termmeta', $dataT);
			} else {
				if($post['added_alias'] != '') {
					$slug = $this->crear_slug->slug($post['added_alias'], 'cms_usuarios_alias');

					$dataA = array(
						'alias' =>  $post['added_alias'],
						'slug' => $slug,
					);
					$this->db->insert('cms_usuarios_alias', $dataA);
					$id_alias = $this->db->insert_id();

					$dataT = array(
						'term_id' => $id,
						'meta_key' => $id_alias,
						'meta_value' => 'usuario_alias'
					);
					$this->db->insert('cms_termmeta', $dataT);
				}
			}

			return $id;
		} else {
			return false;
		}
	}

	public function eliminar($post = '') {
		if($post != null) {
			$this->db->where('id', $post['id']);
			$this->db->delete('cms_usuarios');

			return true;
		} else {
			return false;
		}
	}

	public function editar_perfil($post) {
		if($post != null) {
			if($post['password'] != '') {
				$this->db->where('id', $post['id']);
				$user = $this->db->get('cms_usuarios', 1);

				if($user->row('password') == md5(sha1($post['accpassword']))) {
					$data = array(
						'nombre' => $post['nombre'],
						'url_perfil' => $post['url_perfil'],
						'apellidos' => $post['apellidos'],
						'descripcion_corta' => $post['descripcion_corta'],
						'password' => md5(sha1($post['password'])),
					);
					$this->db->where('id', $post['id']);
					$this->db->update('cms_usuarios', $data);

					if($post['added_alias'] == '') {
						$this->db->where('term_id', $user->row('id'));
						$this->db->where('meta_value', 'usuario_alias');
						$isset_term = $this->db->get('cms_termmeta', 1);

						if($isset_term->row() > 0) {
							$dataT = array(
								'meta_key' => $post['alias'],
							);
							$this->db->where('id', $isset_term->row('id'));
							$this->db->update('cms_termmeta', $dataT);
						} else {
							$dataT = array(
								'term_id' => $post['id'],
								'meta_key' => $post['alias'],
								'meta_value' => 'usuario_alias'
							);
							$this->db->insert('cms_termmeta', $dataT);
						}
					} else {
						if($post['added_alias'] != '') {
							$slug = $this->crear_slug->slug($post['added_alias'], 'cms_usuarios_alias');

							$dataA = array(
								'alias' =>  $post['added_alias'],
								'slug' => $slug,
							);
							$this->db->insert('cms_usuarios_alias', $dataA);
							$id_alias = $this->db->insert_id();

							$this->db->where('term_id', $user->row('id'));
							$this->db->where('meta_value', 'usuario_alias');
							$isset_term = $this->db->get('cms_termmeta', 1);

							if($isset_term->row() > 0) {
								$dataT = array(
									'meta_key' => $id_alias,
									'meta_value' => 'usuario_alias'
								);
								$this->db->where('id', $isset_term->row('id'));
								$this->db->update('cms_termmeta', $dataT);
							} else {
								$dataT = array(
									'term_id' => $post['id'],
									'meta_key' => $id_alias,
									'meta_value' => 'usuario_alias'
								);
								$this->db->insert('cms_termmeta', $dataT);
							}
						}
					}

					return true;
				} else {
					return false;
				}
			} else {
				$this->db->where('id', $post['id']);
				$user = $this->db->get('cms_usuarios', 1);
				
				$data = array(
					'nombre' => $post['nombre'],
					'url_perfil' => $post['url_perfil'],
					'apellidos' => $post['apellidos'],
					'descripcion_corta' => $post['descripcion_corta'],
				);
				$this->db->where('id', $post['id']);
				$this->db->update('cms_usuarios', $data);

				if($post['added_alias'] == '') {
					$this->db->where('term_id', $user->row('id'));
					$this->db->where('meta_value', 'usuario_alias');
					$isset_term = $this->db->get('cms_termmeta', 1);

					if($isset_term->row() > 0) {
						$dataT = array(
							'meta_key' => $post['alias'],
						);
						$this->db->where('id', $isset_term->row('id'));
						$this->db->update('cms_termmeta', $dataT);
					} else {
						$dataT = array(
							'term_id' => $post['id'],
							'meta_key' => $post['alias'],
							'meta_value' => 'usuario_alias'
						);
						$this->db->insert('cms_termmeta', $dataT);
					}
				} else {
					if($post['added_alias'] != '') {
						$slug = $this->crear_slug->slug($post['added_alias'], 'cms_usuarios_alias');

						$dataA = array(
							'alias' =>  $post['added_alias'],
							'slug' => $slug,
						);
						$this->db->insert('cms_usuarios_alias', $dataA);
						$id_alias = $this->db->insert_id();

						$this->db->where('term_id', $user->row('id'));
						$this->db->where('meta_value', 'usuario_alias');
						$isset_term = $this->db->get('cms_termmeta', 1);

						if($isset_term->row() > 0) {
							$dataT = array(
								'term_id' => $post['id'],
								'meta_key' => $id_alias,
								'meta_value' => 'usuario_alias'
							);
							$this->db->where('id', $isset_term->row('id'));
							$this->db->update('cms_termmeta', $dataT);
						} else {
							$dataT = array(
								'term_id' => $post['id'],
								'meta_key' => $id_alias,
								'meta_value' => 'usuario_alias'
							);
							$this->db->insert('cms_termmeta', $dataT);
						}
					}
				}

				return true;
			}
		} else {
			return false;
		}
	}
}
