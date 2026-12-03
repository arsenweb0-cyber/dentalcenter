<?php
class Mcategorias extends CI_Model {
  public function __construct() {
    parent::__construct();
    date_default_timezone_set("America/Mexico_City");
    $this->load->model('crear_slug');
  }

  public function agregar_categoria($post = '') {
    if($post != null) {
      $slug = $this->crear_slug->slug($post['nombre'], 'cms_categorias');

      $data = array(
        'nombre' => $post['nombre'],
        'descripcion' => $post['descripcion'],
        'slug' => $slug,
        'fec_reg' => date("Y-m-d"),
      );
      $this->db->insert('cms_categorias', $data);
      $id_categoria = $this->db->insert_id();

      return $id_categoria;
    } else {
      return false;
    }
  }

  public function editar($post = '') {
    if($post != null) {
      $this->db->where('id', $post['id']);
      $categoria = $this->db->get('cms_categorias', 1);

      if($post['nombre'] != $categoria->row('nombre')) {
        $slug = $this->crear_slug->slug($post['nombre'], 'cms_categorias');

        $dataS = array(
          'nombre' => $post['nombre'],
          'slug' => $slug,
        );
        $this->db->where('id', $post['id']);
        $this->db->update('cms_categorias', $dataS);
      }

      $data = array(
        'descripcion' => $post['descripcion'],
      );
      $this->db->where('id', $post['id']);
      $this->db->update('cms_categorias', $data);

      return true;
    } else {
      return false;
    }
  }

  public function eliminar($post = '') {
    if($post != null) {
      $this->db->where('id', $post['id']);
      $this->db->delete('cms_categorias');

      $this->db->where('meta_value', 'entrada_categoria');
      $this->db->where('meta_key', $post['id']);
      $this->db->delete('cms_termmeta');

      return true;
    } else {
      return false;
    }
  }
}
