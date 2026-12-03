<?php
class Mtags extends CI_Model {
  public function __construct() {
    parent::__construct();
    date_default_timezone_set("America/Mexico_City");
    $this->load->model('crear_slug');
  }

  public function agregar_tag($post = '') {
    if($post != null) {
      $slug = $this->crear_slug->slug($post['nombre'], 'cms_etiquetas');

      $data = array(
        'nombre' => $post['nombre'],
        'descripcion' => $post['descripcion'],
        'slug' => $slug,
        'fec_reg' => date("Y-m-d"),
      );
      $this->db->insert('cms_etiquetas', $data);
      $id_etiqueta = $this->db->insert_id();

      return $id_etiqueta;
    } else {
      return false;
    }
  }

  public function editar($post = '') {
    if($post != null) {
      $this->db->where('id', $post['id']);
      $ertiqueta = $this->db->get('cms_etiquetas', 1);

      if($post['nombre'] != $ertiqueta->row('nombre')) {
        $slug = $this->crear_slug->slug($post['nombre'], 'cms_etiquetas');

        $dataS = array(
          'nombre' => $post['nombre'],
          'slug' => $slug,
        );
        $this->db->where('id', $post['id']);
        $this->db->update('cms_etiquetas', $dataS);
      }

      $data = array(
        'descripcion' => $post['descripcion'],
      );
      $this->db->where('id', $post['id']);
      $this->db->update('cms_etiquetas', $data);

      return true;
    } else {
      return false;
    }
  }

  public function eliminar($post = '') {
    if($post != null) {
      $this->db->where('id', $post['id']);
      $this->db->delete('cms_etiquetas');

      $this->db->where('meta_value', 'entrada_etiqueta');
      $this->db->where('meta_key', $post['id']);
      $this->db->delete('cms_termmeta');

      return true;
    } else {
      return false;
    }
  }
}
