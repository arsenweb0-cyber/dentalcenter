<?php

class Functions extends CI_Model {
  public function __construct() {
    parent::__construct();
    date_default_timezone_set("America/Mexico_City");
  }

  public function get_userData($id = '') {
    if($id != null) {
      $this->db->where('id', $id);
      $result = $this->db->get('cms_usuarios', 1);

      return $result;
    } else {
      return false;
    }
  }

  // FUNCIONES PARA SECCIÓN DE PUBLICACIONES

  public function check_termmeta($termid, $meta_key, $meta_value = '') {
    $result =$this->db->select('*')->from('cms_termmeta')
      ->group_start()
        ->where('term_id', $termid)
        ->where('meta_key', $meta_key)
        ->where('meta_value', $meta_value)
        ->limit(1)
      ->group_end()
    ->get();

    if($result->num_rows() > 0) {
      return true;
    } else {
      return false;
    }
  }

  public function get_termmetaby_id_mv($termid, $meta_value = '') {
    $this->db->where('term_id', $termid);
    $this->db->where('meta_value', $meta_value);
    $result = $this->db->get('cms_termmeta');

    return $result;
  }

  public function get_post_autor($term_id) {
    $this->db->where('term_id', $term_id);
    $this->db->where('meta_value', 'entrada_autor');
    $termmeta = $this->db->get('cms_termmeta', 1);

    $this->db->where('id', $termmeta->row('meta_key'));
    $result = $this->db->get('cms_usuarios_alias', 1);

    return $result;
  }

  public function get_revisitions($id_entrada = '') {
    $result = $this->db->select('*')->from('cms_entradas_revisiones')
      ->where('id_entrada', $id_entrada)
      ->order_by('date', 'desc')
    ->get();

    return $result;
  }

  public function get_date($date = '') {
    setlocale(LC_ALL, 'es_ES');
    setlocale(LC_ALL, 'es_CO.UTF-8');
    // $date_format = strftime("%A, %d de %B, %G", strtotime($date));
    $date_format = strftime("%A %d %B %G - %I:%M:%S", strtotime($date));

    return $date_format;
  }

  public function get_user($id_user = '') {
    $this->db->where('id', $id_user);
    $result = $this->db->get('cms_usuarios', 1);

    return $result;
  }

  public function get_last_revisition($id_entrada = '') {
    $result = $this->db->select('*')->from('cms_entradas_revisiones')
      ->where('id_entrada', $id_entrada)
      ->order_by('date', 'des')
      ->limit(1)
    ->get();

    $this->db->where('id', $result->row('id_user'));
    $user = $this->db->get('cms_usuarios', 1);

    return 'Última edición por '.$user->row('nombre').' '.$user->row('apellidos').' - '.$result->row('date');
  }

  public function get_active_posts() {
    $result = $this->db->select('*')->from('cms_entradas')
     ->where('status', 1)
    ->get();

    return $result->num_rows();
  }

  public function get_draft_entries() {
    $result = $this->db->select('*')->from('cms_entradas')
     ->where('status', 0)
    ->get();

    return $result->num_rows();
  }

  public function get_on_recyclebin_entries() {
    $result = $this->db->select('*')->from('cms_entradas')
     ->where('status', 2)
    ->get();

    return $result->num_rows();
  }

  public function get_users() {
    $this->db->where('perfil <', 3);
    $result = $this->db->get('cms_usuarios');

    return $result;
  }

  public function get_users_excluding($id = '') {
    $this->db->where('id !=', $id);
    $result = $this->db->get('cms_usuarios');

    return $result;
  }

  public function get_post_comments($id_entrada = '') {
    $result = $this->db->select('*')->from('cms_entradas_comentarios')
      ->where('id_entrada', $id_entrada)
      ->where('status', 1)
      ->order_by('fec_reg', 'desc')
    ->get();

    return $result;
  }

  public function get_user_from_comment($id = '') {
    $this->db->where('id', $id);
    $comment = $this->db->get('cms_entradas_comentarios', 1);

    switch($comment->row('type_user')) {
      case 1:
        $this->db->where('id', $comment->row('id_user'));
        $user = $this->db->get('cms_usuarios', 1);
        break;

      case 2:
        $this->db->where('id', $comment->row('id_user'));
        $user = $this->db->get('cms_shadow_users', 1);
        break;
    }

    return $user;
  }

  public function type_user_from_comment($id = '') {
    $this->db->where('id', $id);
    $comment = $this->db->get('cms_entradas_comentarios', 1);

    return $comment->row('type_user');
  }

  public function get_comment_replies($id = '') {
    $colunms = 'cms_entradas_comentarios.*, cms_entradas_comentarios.id AS id_respuesta';
    $result = $this->db->select($colunms)->from('cms_entradas_comentarios')
      ->join('cms_termmeta', 'cms_termmeta.meta_key = cms_entradas_comentarios.id')
      ->where('cms_termmeta.term_id', $id)
      ->where('cms_termmeta.meta_value', 'comentario_respuesta')
      ->where('cms_entradas_comentarios.status >', 1)
      ->order_by('cms_entradas_comentarios.fec_reg', 'asc')
    ->get();

    return $result;
  }

  public function get_user_reply_for($id = '') {
    $this->db->where('meta_key', $id);
    $this->db->where('meta_value', 'respuesta_respuesta');
    $result = $this->db->get('cms_termmeta', 1);

    $this->db->where('id', $result->row('term_id'));
    // $this->db->where('status', 2);
    $respuesta = $this->db->get('cms_entradas_comentarios', 1);

    switch($respuesta->row('type_user')) {
      case 1:
        $this->db->where('id', $respuesta->row('id_user'));
        $usuario = $this->db->get('cms_usuarios', 1);
        break;

      case 2:
        $this->db->where('id', $respuesta->row('id_user'));
        $usuario = $this->db->get('cms_shadow_users', 1);
        break;
    }

    // return $usuario->row('nombre').' '.$usuario->row('apellidos');
    if(isset($usuario)) {
      return $usuario;
    } else {
      return false;
    }
  }

  public function is_this_alias($id_user, $id_alias = '') {
    $this->db->where('term_id', $id_user);
    $this->db->where('meta_key', $id_alias);
    $this->db->where('meta_value', 'usuario_alias');
    $result = $this->db->get('cms_termmeta', 1);

    if($result->num_rows() > 0) {
      return true;
    } else {
      return false;
    }
  }

  // FUNCIONES PARA SECCIÓN DE IMAGENES

  public function get_active_image_categories() {
    $result = $this->db->select('*')->from('cms_imagenes')
     ->where('status', 1)
    ->get();

    return $result->num_rows();
  }

  public function get_draft_image_categories() {
    $result = $this->db->select('*')->from('cms_imagenes')
     ->where('status', 0)
    ->get();

    return $result->num_rows();
  }

  public function get_on_recyclebin_image_categories() {
    $result = $this->db->select('*')->from('cms_imagenes')
     ->where('status', 2)
    ->get();

    return $result->num_rows();
  }

  public function get_revisitions_images($id_imagen = '') {
    $result = $this->db->select('*')->from('cms_imagenes_revisiones')
      ->where('id_imagen', $id_imagen)
      ->order_by('date', 'desc')
    ->get();

    return $result;
  }

  public function get_last_revisition_images($id_imagen = '') {
    $result = $this->db->select('*')->from('cms_imagenes_revisiones')
      ->order_by('date', 'des')
      ->limit(1)
    ->get();

    $this->db->where('id', $result->row('id_user'));
    $user = $this->db->get('cms_usuarios', 1);

    return 'Última edición por '.$user->row('nombre').' '.$user->row('apellidos').' - '.$result->row('date');
  }

  // FUNCIONES PARA SECCIÓN DE HISTORIAS
  public function get_active_stories() {
    $result = $this->db->select('*')->from('cms_historias')
     ->where('status', 1)
    ->get();

    return $result->num_rows();
  }

  public function get_draft_stories() {
    $result = $this->db->select('*')->from('cms_historias')
     ->where('status', 0)
    ->get();

    return $result->num_rows();
  }

  public function get_on_recyclebin_stories() {
    $result = $this->db->select('*')->from('cms_historias')
     ->where('status', 2)
    ->get();

    return $result->num_rows();
  }

  public function get_storie_revisitions($id_entrada = '') {
    $result = $this->db->select('*')->from('cms_historias_revisiones')
      ->where('id_entrada', $id_entrada)
      ->order_by('date', 'desc')
    ->get();

    return $result;
  }

  public function get_storie_last_revisition($id_imagen = '') {
    $result = $this->db->select('*')->from('cms_historias_revisiones')
      ->order_by('date', 'des')
      ->limit(1)
    ->get();

    $this->db->where('id', $result->row('id_user'));
    $user = $this->db->get('cms_usuarios', 1);

    return 'Última edición por '.$user->row('nombre').' '.$user->row('apellidos').' - '.$result->row('date');
  }

  public function get_storie_comments($id_entrada = '') {
    $result = $this->db->select('*')->from('cms_historias_comentarios')
      ->where('id_entrada', $id_entrada)
      ->where('status', 1)
      ->order_by('fec_reg', 'desc')
    ->get();

    return $result;
  }

  public function get_storie_comment_replies($id = '') {
    $colunms = 'cms_historias_comentarios.*, cms_historias_comentarios.id AS id_respuesta';
    $result = $this->db->select($colunms)->from('cms_historias_comentarios')
      ->join('cms_termmeta', 'cms_termmeta.meta_key = cms_historias_comentarios.id')
      ->where('cms_termmeta.term_id', $id)
      ->where('cms_termmeta.meta_value', 'historia_comentario_respuesta')
      ->where('cms_historias_comentarios.status >', 1)
      ->order_by('cms_historias_comentarios.fec_reg', 'asc')
    ->get();

    return $result;
  }

  public function get_user_from_storie_comment($id = '') {
    $this->db->where('id', $id);
    $comment = $this->db->get('cms_historias_comentarios', 1);

    switch($comment->row('type_user')) {
      case 1:
        $this->db->where('id', $comment->row('id_user'));
        $user = $this->db->get('cms_usuarios', 1);
        break;

      case 2:
        $this->db->where('id', $comment->row('id_user'));
        $user = $this->db->get('cms_shadow_users', 1);
        break;
    }

    return $user;
  }

  public function get_user_storie_reply_for($id = '') {
    $this->db->where('meta_key', $id);
    $this->db->where('meta_value', 'historia_respuesta_respuesta');
    $result = $this->db->get('cms_termmeta', 1);

    $this->db->where('id', $result->row('term_id'));
    // $this->db->where('status', 2);
    $respuesta = $this->db->get('cms_historias_comentarios', 1);

    switch($respuesta->row('type_user')) {
      case 1:
        $this->db->where('id', $respuesta->row('id_user'));
        $usuario = $this->db->get('cms_usuarios', 1);
        break;

      case 2:
        $this->db->where('id', $respuesta->row('id_user'));
        $usuario = $this->db->get('cms_shadow_users', 1);
        break;
    }

    // return $usuario->row('nombre').' '.$usuario->row('apellidos');
    if(isset($usuario)) {
      return $usuario;
    } else {
      return false;
    }
  }

  public function type_user_from_storie_comment($id = '') {
    $this->db->where('id', $id);
    $comment = $this->db->get('cms_historias_comentarios', 1);

    return $comment->row('type_user');
  }
}