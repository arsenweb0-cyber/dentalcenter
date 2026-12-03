<?php
class Functions extends CI_Model {
  public function __construct() {
    parent::__construct();
    date_default_timezone_set("America/Mexico_City");
  }

  public function get_num_rows() {
    $result = $this->db->select('*')->from('cms_entradas')
      ->order_by('date_pub', 'desc')
      ->where('status', 1)
      ->where('date_pub <=', date("Y-m-d H:i:s"))
    ->get();

    return $result->num_rows();
  }

  public function get_termetaby_meta_value($term_id, $meta_value = '') {
    $this->db->where('meta_value', $meta_value);
    $this->db->where('term_id', $term_id);

    $result = $this->db->get('cms_termmeta');
    return $result;
  }

  public function get_postsin_termmeta($meta_key, $meta_value = '') {
    $colums_entradas = 'cms_entradas.id, cms_entradas.titulo, cms_entradas.url_destacada, cms_entradas.contenido, cms_entradas.status, cms_entradas.fec_pub, cms_entradas.hor_pub, cms_entradas.fec_reg, cms_entradas.slug';

    $result = $this->db->select($colums_entradas)->from('cms_entradas')
      ->group_start()
        ->join('cms_termmeta', 'cms_termmeta.term_id = cms_entradas.id')
        ->where('cms_termmeta.meta_value', $meta_value)
        ->where('cms_termmeta.meta_key', $meta_key)
        ->where('cms_entradas.status', 1)
        ->where('cms_entradas.date_pub <=', date("Y-m-d H:i:s"))
        ->order_by('cms_entradas.fec_pub', 'desc')
      ->group_end()
    ->get();

    return $result;
  }

  public function get_tagsby_post($term_id, $meta_value = '') {
    $colunms = 'cms_etiquetas.id, cms_etiquetas.nombre, cms_etiquetas.descripcion, cms_etiquetas.fec_reg, cms_etiquetas.slug';

    $result = $this->db->select($colunms)->from('cms_etiquetas')
      ->group_start()
        ->join('cms_termmeta', 'cms_termmeta.meta_key = cms_etiquetas.id')
        ->where('cms_termmeta.term_id', $term_id)
        ->where('cms_termmeta.meta_value', $meta_value)
      ->group_end()
    ->get();

    return $result;
  }

  public function get_tags_insdide_bypost($term_id = '') {
    $colunms = 'cms_etiquetas.id, cms_etiquetas.nombre, cms_etiquetas.fec_reg, cms_etiquetas.slug';

    $result = $this->db->select($colunms)->from('cms_etiquetas')
      ->group_start()
        ->join('cms_termmeta', 'cms_termmeta.meta_key = cms_etiquetas.id')
        ->where('cms_termmeta.term_id', $term_id)
        ->where('cms_termmeta.meta_value', 'entrada_etiqueta')
      ->group_end()
    ->get();
    
    foreach($result->result() as $key) {
      echo '<a href="'.base_url('blog/etiqueta/'.$key->slug).'">'.$key->nombre.'</a>';
    }
  }

  public function get_categoriasby_post($term_id = '') {
    $colums = 'cms_categorias.id, cms_categorias.nombre, cms_categorias.descripcion, cms_categorias.slug';

    $result = $this->db->select($colums)->from('cms_categorias')
      ->join('cms_termmeta', 'cms_termmeta.meta_key = cms_categorias.id')
      ->where('cms_termmeta.term_id', $term_id)
      ->where('cms_termmeta.meta_value', 'entrada_categoria')
    ->get();

    $i = 1;
    foreach($result->result() as $key) {
      if($result->num_rows() > 1) {
        if($i < $result->num_rows()) {
          echo '<a href="'.base_url('blog/categoria/'.$key->slug).'">'.$key->nombre.',</a> ';
        } else {
          echo '<a href="'.base_url('blog/categoria/'.$key->slug).'">'.$key->nombre.'</a>';
        }
      } else {
        echo '<a href="'.base_url('blog/categoria/'.$key->slug).'">'.$key->nombre.'</a>';
      }
      $i++;
    }
  }

  public function get_categoriaby_post($term_id = '') {
    $colums = 'cms_categorias.id, cms_categorias.nombre, cms_categorias.descripcion, cms_categorias.slug';

    $result = $this->db->select($colums)->from('cms_categorias')
      ->join('cms_termmeta', 'cms_termmeta.meta_key = cms_categorias.id')
      ->where('cms_termmeta.term_id', $term_id)
      ->where('cms_termmeta.meta_value', 'entrada_categoria')
      ->limit(1)
    ->get();

    $i = 1;
    foreach($result->result() as $key) {
      if($result->num_rows() > 1) {
        if($i < $result->num_rows()) {
          echo '<span class="sk_med">'.$key->nombre.',</span> ';
        } else {
          echo '<span class="sk_med">'.$key->nombre.'</span>';
        }
      } else {
        echo '<span class="sk_med">'.$key->nombre.'</span>';
      }
      $i++;
    }
  }

  public function get_autorby_termmeta($meta_key = '') {
    $this->db->where('id', $meta_key);
    $result = $this->db->get('cms_usuarios_alias', 1);

    return $result;
  }

  public function get_alias_author($id_user = '') {
    $result = $this->db->select('*')->from('cms_usuarios_alias')
      ->join('cms_termmeta', 'cms_termmeta.meta_key = cms_usuarios_alias.id')
      ->where('cms_termmeta.term_id', $id_user)
      ->where('cms_termmeta.meta_value', 'usuario_alias')
      ->limit(1)
    ->get();

    if($result->num_rows() > 0) {
      return $result->row('alias');
    } else {
      return false;
    }
  }

  public function get_autor_bypost($meta_key = '') {
    $this->db->where('id', $meta_key);
    $this->db->where('status', 1);
    $result = $this->db->get('cms_usuarios', 1);

    return $result;
  }

  public function get_autor_type_bycomment($id_comentario = '') {
    $this->db->where('id', $id_comentario);
    $comentario = $this->db->get('cms_entradas_comentarios', 1);

    return $comentario;
  }

  public function get_autor_bycomment($id_comentario = '') {
    $this->db->where('id', $id_comentario);
    $comentario = $this->db->get('cms_entradas_comentarios', 1);

    $this->db->where('id', $comentario->row('id_user'));
    $this->db->where('status', 1);
    $autor = $this->db->get('cms_usuarios', 1);

    return $autor;
  }

  public function get_date($date = '') {
    setlocale(LC_TIME, 'es_ES');
    setlocale(LC_TIME, 'es_CO.UTF-8');
    setlocale(LC_TIME, 'spanish');
    // $date_format = strftime("%A, %d de %B, %G", strtotime($date));
    $date_format = strftime("%d / %B / %G", strtotime($date));

    return $date_format;
  }

  public function get_date_mm_yy($date = '') {
    setlocale(LC_TIME, 'es_ES');
    setlocale(LC_TIME, 'es_CO.UTF-8');
    setlocale(LC_TIME, 'spanish');
    // $date_format = strftime("%A, %d de %B, %G", strtotime($date));
    $date_format = strftime("%B :: %G", strtotime($date));
    $date_format = ucfirst($date_format);

    return $date_format;
  }

   public function get_time($date = '') {
    $newDate = date("h:i:s a",strtotime($date));

    return $newDate;
  }

  public function get_date_2($date = '') {
    setlocale(LC_TIME, 'es_ES');
    setlocale(LC_TIME, 'es_CO.UTF-8');
    // $date_format = strftime("%A, %d de %B, %G", strtotime($date));
    $date_format = strftime("%B %G", strtotime($date));

    return $date_format;
  }

  public function get_expert($contenido, $chars_limit = '') {
    if (strlen($contenido) > $chars_limit) {
      $text = strip_tags($contenido);
      $new_text = substr($text, 0, $chars_limit);

      $new_text = trim($new_text);

      return $new_text . "...";
    } else {
      return $contenido;
    }
  }

  public function get_recent_posts() {
    $result = $this->db->select('*')->from('cms_entradas')
      ->group_start()
        ->order_by('date_pub', 'desc')
        ->where('status', 1)
        ->where('date_pub <=', date("Y-m-d H:i:s"))
        ->limit(5)
      ->group_end()
    ->get();

    return $result;
  }

  public function get_categorias() {
    $result = $this->db->select('*, cms_categorias.id as the_id')->from('cms_categorias')
      ->order_by('cms_categorias.nombre', 'asc')
    ->get();

    return $result;
  }

  public function get_tags() {
    $result = $this->db->get('cms_etiquetas');

    return $result;
  }

  public function get_archives_sidebar() {
    $this->db->group_by('fec_pub');
    $result = $this->db->get('cms_entradas');

    for($i=1; $i < 13; $i++) {
      $date_start = date('Y-m-d', mktime(0,0,0,$i, 1, date('Y')));
      $date_start_slug = date('Y-m', mktime(0,0,0,$i, 1, date('Y')));
      $date_end = date('Y-m-d', mktime(0,0,0,$i, 31, date('Y')));

      $posts = $this->db->select('*')->from('cms_entradas')
        ->group_start()
          ->where('status', 1)
          ->where('fec_pub >=', $date_start)
          ->where('fec_pub <=', $date_end)
          ->limit(12)
        ->group_end()
      ->get();

      if($posts->num_rows() > 0) {
      ?>
        <a href="<?= base_url('blog/archivo/'.$date_start_slug); ?>" class="widget--link sk_sem">
          <?= $this->get_date_2($date_start); ?>
        </a>
        <div class="clear"></div>
      <?php
      }
    }
  }

  public function get_post_comments($id = '') {
    $colunms = 'cms_entradas_comentarios.*, cms_entradas_comentarios.id AS id_comentario';
    $result = $this->db->select($colunms)->from('cms_entradas_comentarios')
      ->join('cms_termmeta', 'cms_termmeta.meta_key = cms_entradas_comentarios.id')
      ->where('cms_termmeta.term_id', $id)
      ->where('cms_termmeta.meta_value', 'entrada_comentario')
      ->where('cms_entradas_comentarios.status', 1)
      ->order_by('cms_entradas_comentarios.fec_reg', 'desc')
    ->get();

    return $result;
  }

  public function get_replies_comment($id = '') {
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

  public function get_reply_for($id = '') {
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

  public function get_user_fullname($id, $type_user = '') {
    switch ($type_user) {
      case 1:
        $this->db->where('id', $id);
        $result = $this->db->get('cms_usuarios', 1);
        break;

      case 2:
        $this->db->where('id', $id);
        $result = $this->db->get('cms_shadow_users', 1);
        break;
    }

    return $result->row('nombre').' '.$result->row('apellidos');
  }

  public function check_user_perfil_is_admin($id, $type_user = '') {
    switch($type_user) {
      case '1':
        $this->db->where('id', $id);
        $result = $this->db->get('cms_usuarios', 1);

        if($result->row('perfil') < 3) {
          return true;
        } else {
          return false;
        }
        break;

      case '2':
        return false;
        break;
    }
  }

  // Obtenemos posts relacionados con otro
  public function get_posts_interes($post) {
    // Obtenemos la categoria del post para relacionar con otros
    $this->db->where('term_id', $post);
    $this->db->where('meta_value', 'entrada_categoria');
    $term = $this->db->get('cms_termmeta', 1);

    // Obtenemos los posts relacionados usando el meta_key como el ID de la categria
    $this->db->select('cms_entradas.*, cms_termmeta.meta_key as meta_key');
    $this->db->from('cms_entradas');
    $this->db->join('cms_termmeta', 'cms_termmeta.term_id = cms_entradas.id', 'left');
    $this->db->where('cms_termmeta.meta_key', $term->row('meta_key'));
    $this->db->where('cms_termmeta.meta_value', 'entrada_categoria');
    $this->db->where('cms_entradas.id !=', $post);
    $this->db->where('cms_entradas.status', 1);
    $this->db->where('cms_entradas.date_pub <=', date("Y-m-d H:i:s"));
    $result = $this->db->get();

    return $result;
  }

  function crypto_rand_secure($min, $max) {
        $range = $max - $min;
        if ($range < 0) return $min; // not so random...
        $log = log($range, 2);
        $bytes = (int) ($log / 8) + 1; // length in bytes
        $bits = (int) $log + 1; // length in bits
        $filter = (int) (1 << $bits) - 1; // set all lower bits to 1
        do {
            $rnd = hexdec(bin2hex(openssl_random_pseudo_bytes($bytes)));
            $rnd = $rnd & $filter; // discard irrelevant bits
        } while ($rnd >= $range);
        return $min + $rnd;
  }
}
