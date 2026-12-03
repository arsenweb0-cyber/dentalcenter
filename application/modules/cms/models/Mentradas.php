<?php
class Mentradas extends CI_Model {
  public function __construct() {
    parent::__construct();
    date_default_timezone_set("America/Mexico_City");
    $this->load->model('crear_slug');
    $this->load->model('functions');
  }

  function make_query($page_action = '') {
      $select_this = array(
        'cms_entradas.*',
        'cms_usuarios_alias.alias AS alias',
      );

      $this->db->select($select_this);
      $this->db->from('cms_entradas');
      $this->db->join('cms_termmeta', 'cms_termmeta.term_id = cms_entradas.id', 'left');
      $this->db->join('cms_usuarios_alias', 'cms_usuarios_alias.id = cms_termmeta.meta_key', 'left');
      $this->db->where('cms_termmeta.meta_value', 'entrada_autor');
      if(isset($_POST["search"]["value"]))  {   
        $this->db->where("(cms_entradas.titulo LIKE '%".$_POST["search"]["value"]."%'");
        $this->db->or_where("cms_entradas.date_pub LIKE '%".$_POST["search"]["value"]."%' ");
        $this->db->or_where("cms_usuarios_alias.alias LIKE '%".$_POST["search"]["value"]."%')");
      }
      if($page_action == 'entradas_principal') {
        $this->db->where('cms_entradas.status', 1);
      }
      if($page_action == 'entradas_drafts') {
        $this->db->where('cms_entradas.status', 0);
      }
      if($page_action == 'entradas_papelera') {
        $this->db->where('cms_entradas.status', 2);
      }
  }

  function make_datatables($page_action = '') {
      if($_POST["length"] != -1) {
        $this->db->limit($_POST["length"], $_POST["start"]);
      }
      $this->make_query($page_action);
      $query = $this->db->get();

      return $query->result();
  }

  function get_all_data($page_action = '') {
      $this->db->select('*');
      $this->db->from('cms_entradas');
      if($page_action == 'entradas_principal') {
        $this->db->where('cms_entradas.status <', 2);
      }
      if($page_action == 'entradas_drafts') {
        $this->db->where('cms_entradas.status', 0);
      }
      if($page_action == 'entradas_papelera') {
        $this->db->where('cms_entradas.status', 2);
      }

      return $this->db->count_all_results();
  }

    function get_filtered_data($page_action = '') {  
      $this->make_query($page_action);
      $query = $this->db->get();

      return $query->num_rows();
    }

    //////////////////////////////////////////////////////////

  public function agregar($post = '') {
    if($post != null) {
      $slug = $this->crear_slug->slug($post['titulo'], 'cms_entradas');

      $data = array(
        'titulo' => $post['titulo'],
        'url_destacada' => $post['url_destacada'],
        'contenido' => $post['contenido'],
        'contenido_striped' => $this->strip_expert($post['contenido']),
        'fec_pub' => $post['fec_pub'],
        'hor_pub' => $post['hor_pub'],
        'date_pub' => $post['fec_pub'].' '.$post['hor_pub'],
        'slug' => $slug,
        'fec_reg' => date("Y-m-d"),
      );
      if($post['status_select'] == 1) {
        $data['status'] = 1;
      }
      if($post['status_select'] == 2) {
        $data['status'] = 0;
      }
      $this->db->insert('cms_entradas', $data);
      $id_entrada = $this->db->insert_id();

      $dataR = array(
        'id_user' => $this->session->userdata('id'),
        'id_entrada' => $id_entrada,
        'status' => 'Entrada creada',
        'date' => date("Y-m-d H:i:s")
      );
      $this->db->insert('cms_entradas_revisiones', $dataR);

      // Agregamos el open graph
      if(isset($post['og_title'])) {
        $dataOP['og_title'] = $post['og_title'];
      }
      if(isset($post['og_description'])) {
        $dataOP['og_description'] = $post['og_description'];
      }
      if(isset($post['og_image'])) {
        $dataOP['og_image'] = $post['og_image'];
      }
      if(isset($post['og_title']) || isset($post['og_description']) || isset($post['og_image'])) {        
        $dataOP['id_entrada'] = $id_entrada;
        $this->db->insert('cms_entradas_opengraph', $dataOP);
      }

      // Obetenemos el alias del usuario que esta agregando el post
      $this->db->where('term_id', $this->session->userdata('id'));
      $this->db->where('meta_value', 'usuario_alias');
      $term_alias = $this->db->get('cms_termmeta', 1);

      $this->db->where('id', $term_alias->row('meta_key'));
      $alias = $this->db->get('cms_usuarios_alias', 1);

      $autor = array(
        'term_id' => $id_entrada,
        'meta_key' => $alias->row('id'),
        'meta_value' => 'entrada_autor'
      );
      $this->db->insert('cms_termmeta', $autor);

      if(isset($post['categoria'])) {
        foreach($post['categoria'] as $key) {
          $value = array(
            'term_id' => $id_entrada,
            'meta_key' => $key,
            'meta_value' => 'entrada_categoria'
          );
          $this->db->insert('cms_termmeta', $value);
        }
      }

      if(isset($post['etiqueta'])) {
        foreach($post['etiqueta'] as $key) {
          $value = array(
            'term_id' => $id_entrada,
            'meta_key' => $key,
            'meta_value' => 'entrada_etiqueta'
          );
          $this->db->insert('cms_termmeta', $value);
        }
      }

      return true;
    } else {
      return false;
    }
  }

  public function editar($post = '') {
    if($post != null) {
      $this->db->where('id', $post['id']);
      $entrada = $this->db->get('cms_entradas', 1);

      if($post['titulo'] != $entrada->row('titulo')) {
        $slug = $this->crear_slug->slug($post['titulo'], 'cms_entradas');

        $dataS = array(
          'titulo' => $post['titulo'],
          'slug' => $slug,
        );
        $this->db->where('id', $post['id']);
        $this->db->update('cms_entradas', $dataS);
      }

      $data = array(
        'url_destacada' => $post['url_destacada'],
        'contenido' => $post['contenido'],
        'contenido_striped' => $this->strip_expert($post['contenido']),
        'fec_pub' => $post['fec_pub'],
        'hor_pub' => $post['hor_pub'],
        'date_pub' => $post['fec_pub'].' '.$post['hor_pub'],
      );
      if($post['status_select'] != '') {
        $data['status'] = $post['status_select'];
      }
      $this->db->where('id', $post['id']);
      $this->db->update('cms_entradas', $data);

      $dataR = array(
        'id_user' => $this->session->userdata('id'),
        'id_entrada' => $post['id'],
        'status' => 'Modificación en los datos de la entrada',
        'date' => date("Y-m-d H:i:s")
      );
      $this->db->insert('cms_entradas_revisiones', $dataR);
      
      // Obtenemos el open graph
      $this->db->where('id_entrada', $post['id']);
		  $open_graph = $this->db->get('cms_entradas_opengraph', 1);

      // Agregamos el open graph
      if(isset($post['og_title'])) {
        $dataOP['og_title'] = $post['og_title'];
      }
      if(isset($post['og_description'])) {
        $dataOP['og_description'] = $post['og_description'];
      }
      if(isset($post['og_image'])) {
        $dataOP['og_image'] = $post['og_image'];
      }

      if($open_graph->num_rows() > 0) {
        if(isset($post['og_title']) || isset($post['og_description']) || isset($post['og_image'])) {        
          $dataOP['id_entrada'] = $post['id'];
          $this->db->where('id', $open_graph->row('id'));
          $this->db->update('cms_entradas_opengraph', $dataOP);
        }
      } else {
        if(isset($post['og_title']) || isset($post['og_description']) || isset($post['og_image'])) {        
          $dataOP['id_entrada'] = $post['id'];
          $this->db->insert('cms_entradas_opengraph', $dataOP);
        }
      }

      $author = $this->functions->get_post_autor($post['id'], 'entrada_autor');
      if($post['author'] != $author->row('id')) {
        $dataA = array(
          'meta_key' => $post['author']
        );
        $this->db->where('meta_value', 'entrada_autor');
        $this->db->where('term_id', $post['id']);
        $this->db->update('cms_termmeta', $dataA);
      }

      $termmeta_categoria = $this->functions->get_termmetaby_id_mv($post['id'], 'entrada_categoria');

      foreach($termmeta_categoria->result() as $value) {
				if(!in_array($value->meta_key, $post['categoria'])) {
          $this->db->where('id', $value->id);
          $this->db->delete('cms_termmeta');
				}
      }

      $termmeta_etiqeuta = $this->functions->get_termmetaby_id_mv($post['id'], 'entrada_etiqueta');

      foreach($termmeta_etiqeuta->result() as $value) {
				if(!in_array($value->meta_key, $post['etiqueta'])) {
          $this->db->where('id', $value->id);
          $this->db->delete('cms_termmeta');
				}
      }

      if(isset($post['categoria'])) {
        foreach($post['categoria'] as $key) {
          if(!$this->functions->check_termmeta($post['id'], $key, 'entrada_categoria')) {
            $value = array(
              'term_id' => $post['id'],
              'meta_key' => $key,
              'meta_value' => 'entrada_categoria'
            );
            $this->db->insert('cms_termmeta', $value);
          }
        }
      }

      if(isset($post['etiqueta'])) {
        foreach($post['etiqueta'] as $key) {
          if(!$this->functions->check_termmeta($post['id'], $key, 'entrada_etiqueta')) {
            $value = array(
              'term_id' => $post['id'],
              'meta_key' => $key,
              'meta_value' => 'entrada_etiqueta'
            );
            $this->db->insert('cms_termmeta', $value);
          }
        }
      }

      return true;
    } else {
      return false;
    }
  }

  public function eliminar($post = '') {
    if($post != null) {
      $data = array(
        'status' => 3
      );
      $this->db->where('id', $post['id']);
      $this->db->update('cms_entradas', $data);

      $dataR = array(
        'id_user' => $this->session->userdata('id'),
        'id_entrada' => $post['id'],
        'status' => 'El usuario elimino entrada',
        'date' => date("Y-m-d H:i:s")
      );
      $this->db->insert('cms_entradas_revisiones', $dataR);

      return true;
    } else {
      return false;
    }
  }

  public function mover_papelera($post = '') {
    if($post != null) {
      $data = array(
        'status' => 2
      );
      $this->db->where('id', $post['id']);
      $this->db->update('cms_entradas', $data);

      return true;
    } else {
      return false;
    }
  }

  public function publicar($post = '') {
    if($post != null) {
      $data = array(
        'status' => 1
      );
      $this->db->where('id', $post['id']);
      $this->db->update('cms_entradas', $data);

      return true;
    } else {
      return false;
    }
  }

  public function pasar_draft($post = '') {
    if($post != null) {
      $data = array(
        'status' => 0
      );
      $this->db->where('id', $post['id']);
      $this->db->update('cms_entradas', $data);

      return true;
    } else {
      return false;
    }
  }

  public function crear_respuesta($post = '') {
    if($post != null) {
      $this->db->where('id', $post['id_comentario']);
      $reply_for = $this->db->get('cms_entradas_comentarios', 1);

       $data = array(
        'id_user' => $post['id_user'],
        'type_user' => 1,
        'id_entrada' => $post['id_entrada'],
        'comentario' => $post['comentario'],
        'fec_reg' => date("Y-m-d H:i:s")
       );
       switch($reply_for->row('status')) {
         case 1:
           $data['status'] = 2;
           break;

          default:
           $data['status'] = 3;
           break;
       }
       $this->db->insert('cms_entradas_comentarios', $data);
       $id_respuesta = $this->db->insert_id();

       switch($reply_for->row('status')) {
         case 1:
          $dataT = array(
            'term_id' => $reply_for->row('id'),
            'meta_key' => $id_respuesta,
            'meta_value' => 'comentario_respuesta',
          );
          $this->db->insert('cms_termmeta', $dataT);
          break;

          default:
            $this->db->where('meta_key', $reply_for->row('id'));
            $this->db->where('meta_value', 'comentario_respuesta');
            $primary_comment = $this->db->get('cms_termmeta', 1);

            $dataT = array(
              'term_id' => $primary_comment->row('term_id'),
              'meta_key' => $id_respuesta,
              'meta_value' => 'comentario_respuesta',
            );
            $this->db->insert('cms_termmeta', $dataT);

            $dataR = array(
              'term_id' => $reply_for->row('id'),
              'meta_key' => $id_respuesta,
              'meta_value' => 'respuesta_respuesta',
            );
            $this->db->insert('cms_termmeta', $dataR);
           break;
       }

      return true;
    } else {
      return false;
    }
  }

  public function eliminar_comentario($post = '') {
    if($post != null) {
      $this->db->where('id', $post['id']);
      $comentario = $this->db->get('cms_entradas_comentarios', 1);

      switch($comentario->row('status')) {
        case 1:
          $this->db->where('term_id', $post['id_entrada']);
          $this->db->where('meta_key', $post['id']);
          $this->db->where('meta_value', 'entrada_comentario');
          $this->db->delete('cms_termmeta');
          break;
        
        case 2:
          $this->db->where('meta_key', $post['id']);
          $this->db->where('meta_value', 'comentario_respuesta');
          $this->db->delete('cms_termmeta');
          break;

        case 3:
          $this->db->where('meta_key', $post['id']);
          $this->db->where('meta_value', 'comentario_respuesta');
          $this->db->delete('cms_termmeta');

          $this->db->where('meta_key', $post['id']);
          $this->db->where('meta_value', 'respuesta_respuesta');
          $this->db->delete('cms_termmeta');
          break;
      }

      $this->db->where('id', $post['id']);
      $this->db->delete('cms_entradas_comentarios');

      return true;
    } else {
      return false;
    }
  }

  function strip_expert($contenido) {
    $text = strip_tags($contenido);

    $new_text = trim($text);
    // Take the existing content and return a subset of it
    $new_text = substr($new_text, 0, 195);

    return $new_text . "...";
  }
}
