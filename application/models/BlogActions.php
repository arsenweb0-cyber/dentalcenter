<?php
class BlogActions extends CI_Model {
  public function __construct() {
    parent::__construct();
    date_default_timezone_set("America/Mexico_City");
  }

  public function crear_comentario($post, $saveuser = '') {
    if($post != null) {
      date_default_timezone_set("America/Mexico_City");

      switch($saveuser) {
        case 1:
            $this->db->where('correo', $post['email']);
            $verify_user = $this->db->get('cms_usuarios', 1);

            if($verify_user->num_rows() == 0) {
              $dataU = array(
                'nombre' => $post['nombre'],
                'apellidos' => $post['apellidos'],
                'correo' => $post['email'],
                'perfil' => 3,
                'status' => 1,
                'fec_reg' => date("Y-m-d"),
              );
              $this->db->insert('cms_usuarios', $dataU);
              $id_user = $this->db->insert_id();
            } else {
              $id_user = $verify_user->row('id');
            }

            $data = array(
              'id_user' => $id_user,
              'type_user' => 1,
              'id_entrada' => $post['id_entrada'],
              'comentario' => $post['comentario'],
              'fec_reg' => date("Y-m-d H:i:s"),
              'status' => 1
            );
            $this->db->insert('cms_entradas_comentarios', $data);
            $id = $this->db->insert_id();

            $dataT = array(
              'term_id' => $post['id_entrada'],
              'meta_key' => $id,
              'meta_value' => 'entrada_comentario'
            );
            $this->db->insert('cms_termmeta', $dataT);

            return $id;
          break;

        case 2:
            $data = array(
              'id_user' => $post['id_user'],
              'type_user' => 1,
              'id_entrada' => $post['id_entrada'],
              'comentario' => $post['comentario'],
              'fec_reg' => date("Y-m-d H:i:s"),
              'status' => 1
            );
            $this->db->insert('cms_entradas_comentarios', $data);
            $id = $this->db->insert_id();

            $dataT = array(
              'term_id' => $post['id_entrada'],
              'meta_key' => $id,
              'meta_value' => 'entrada_comentario'
            );
            $this->db->insert('cms_termmeta', $dataT);

            return $id;
          break;
        
        case 'make_shadow_user':
            $this->db->where('correo', $post['email']);
            $verify_shadow_user = $this->db->get('cms_shadow_users', 1);

            if($verify_shadow_user->num_rows() > 0) {
              $id_user = $verify_shadow_user->row('id');
            } else {
              $dataU = array(
                'nombre' => $post['nombre'],
                'apellidos' => $post['apellidos'],
                'correo' => $post['email'],
                'fec_reg' => date("Y-m-d H:i:s"),
              );
              $this->db->insert('cms_shadow_users', $dataU);
              $id_user = $this->db->insert_id();
            }

            $data = array(
              'id_user' => $id_user,
              'type_user' => 2,
              'id_entrada' => $post['id_entrada'],
              'comentario' => $post['comentario'],
              'fec_reg' => date("Y-m-d H:i:s"),
              'status' => 1
            );
            $this->db->insert('cms_entradas_comentarios', $data);
            $id = $this->db->insert_id();

            $dataT = array(
              'term_id' => $post['id_entrada'],
              'meta_key' => $id,
              'meta_value' => 'entrada_comentario'
            );
            $this->db->insert('cms_termmeta', $dataT);

            return $id;
          break;
      }
    } else {
       return false;
    }
  }

  public function crear_respuesta($post = '') {
    if($post != null) {
      $this->db->where('id', $post['id_comentario']);
      $reply_for = $this->db->get('cms_entradas_comentarios', 1);

      if($reply_for->row('status') == 1) {
        $data = array(
          'id_user' => $post['id_user'],
          'type_user' => 1,
          'id_entrada' => $post['id_entrada'],
          'comentario' => $post['comentario'],
          'fec_reg' => date("Y-m-d H:i:s"),
          'status' => 2,
        );
        $this->db->insert('cms_entradas_comentarios', $data);
        $id_respuesta = $this->db->insert_id();

        $dataT = array(
          'term_id' => $post['id_comentario'],
          'meta_key' => $id_respuesta,
          'meta_value' => 'comentario_respuesta',
        );
        $this->db->insert('cms_termmeta', $dataT);
      } else {
        if($reply_for->row('status') > 1) {
          $this->db->where('meta_key', $reply_for->row('id'));
          $this->db->where('meta_value', 'comentario_respuesta');
          $primary_comment = $this->db->get('cms_termmeta', 1);

          $data = array(
            'id_user' => $post['id_user'],
            'type_user' => 1,
            'id_entrada' => $post['id_entrada'],
            'comentario' => $post['comentario'],
            'fec_reg' => date("Y-m-d H:i:s"),
            'status' => 3,
          );
          $this->db->insert('cms_entradas_comentarios', $data);
          $id_respuesta = $this->db->insert_id();

          $dataT = array(
            'term_id' => $primary_comment->row('term_id'),
            'meta_key' => $id_respuesta,
            'meta_value' => 'comentario_respuesta',
          );
          $this->db->insert('cms_termmeta', $dataT);

          $dataR = array(
            'term_id' => $post['id_comentario'],
            'meta_key' => $id_respuesta,
            'meta_value' => 'respuesta_respuesta',
          );
          $this->db->insert('cms_termmeta', $dataR);
        }
      }

      return $id_respuesta;
    } else {
      return false;
    }
  }

  function random_password()  {
    $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
    $password = array(); 
    $alpha_length = strlen($alphabet) - 1; 
    for ($i = 0; $i < 8; $i++) 
    {
        $n = rand(0, $alpha_length);
        $password[] = $alphabet[$n];
    }
    return implode($password);
  }
}