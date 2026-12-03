<?php

class Paginaciones extends CI_Model {
	public function __construct() {
		parent::__construct();
		date_default_timezone_set("America/Mexico_City");
	}

	public function getRecordCount($page_action, $modulo, $meta_key = '') {
	    switch($modulo) {
	    	case 'blog':
	    		switch($page_action) {
			      case 'listado_etiqueta':
			        $this->db->where('id', $meta_key);
			        $etiqueta = $this->db->get('cms_etiquetas', 1);
			        break;

			      case 'listado_categoria':
			        $this->db->where('id', $meta_key);
			        $categoria = $this->db->get('cms_categorias', 1);
			        break;

			      case 'listado_autor':
			        $this->db->where('id', $meta_key);
			        $alias = $this->db->get('cms_usuarios_alias', 1);
			        break;

			      case 'listado_archive':
			        $date_start = date($meta_key.'-01');
					$date_end = date($meta_key.'-31');
			        break;

			      case 'listado_busqueda':
			      	$meta_key = urldecode($meta_key);
			        break;

			      default:
			        break;
			    }

			    $this->db->select('count(*) as allcount')->from('cms_entradas');
			    $this->db->order_by('date_pub', 'desc');
			    switch($page_action) {
			      case 'listado_etiqueta':
			        $this->db->join('cms_termmeta', 'cms_termmeta.term_id = cms_entradas.id', 'left');
			        $this->db->where('cms_termmeta.meta_value', 'entrada_etiqueta');
			        $this->db->where('cms_termmeta.meta_key', $etiqueta->row('id'));
			        break;

			      case 'listado_categoria':
			        $this->db->join('cms_termmeta', 'cms_termmeta.term_id = cms_entradas.id', 'left');
			        $this->db->where('cms_termmeta.meta_value', 'entrada_categoria');
			        $this->db->where('cms_termmeta.meta_key', $categoria->row('id'));
			        break;

			      case 'listado_autor':
			        $this->db->join('cms_termmeta', 'cms_termmeta.term_id = cms_entradas.id', 'left');
			        $this->db->where('cms_termmeta.meta_value', 'entrada_autor');
			        $this->db->where('cms_termmeta.meta_key', $alias->row('id'));
			        break;

			      case 'listado_archive':
			      	$this->db->where('fec_pub >=', $date_start);
					$this->db->where('fec_pub <=', $date_end);
			        break;

			      case 'listado_busqueda':
			      	// $this->db->like('titulo', $meta_key);
					// $this->db->or_like('contenido', $meta_key);
					$this->db->where("cms_entradas.titulo LIKE '%".$meta_key."%'");
                	$this->db->or_where("cms_entradas.contenido LIKE '%".$meta_key."%'");
			        break;

			      default:
			        break;
			    }
			    $this->db->where('status', 1);
			    $this->db->where('date_pub <=', date("Y-m-d H:i:s"));

	    		break;
	    }
	    $query = $this->db->get();

	    $result = $query->result_array();

	    return $result[0]['allcount'];
	}

	public function getRecord($record, $recordPerPage, $page_action, $modulo, $meta_key = '') {
		switch($modulo) {
			case 'blog':
				switch($page_action) {
			      case 'listado_etiqueta':
			        $this->db->where('id', $meta_key);
			        $etiqueta = $this->db->get('cms_etiquetas', 1);
			        break;

			     case 'listado_categoria':
			        $this->db->where('id', $meta_key);
			        $categoria = $this->db->get('cms_categorias', 1);
			        break;

			      case 'listado_autor':
			        $this->db->where('id', $meta_key);
			        $alias = $this->db->get('cms_usuarios_alias', 1);
			        break;

			      case 'listado_archive':
			        $date_start = date($meta_key.'-01');
					$date_end = date($meta_key.'-31');
			        break;

			      case 'listado_busqueda':
			      	$meta_key = urldecode($meta_key);
			        break;

			      default:
			        break;
			    }
			    $this->db->query("SET lc_time_names = 'es_ES'");
			    switch($page_action) {
			      case 'listado_etiqueta':
			      	$this->db->select('DATE_FORMAT(cms_entradas.date_pub, "%d / %M / %Y") AS pubDate, cms_entradas.*, cms_categorias.nombre AS categoria_nombre, cms_categorias.slug AS categoria_slug')->from('cms_entradas');

			        // $this->db->join('cms_termmeta', 'cms_termmeta.term_id = cms_entradas.id', 'left');
			        $this->db->where('cms_termmeta.meta_value', 'entrada_etiqueta');
			        $this->db->where('cms_termmeta.meta_key', $etiqueta->row('id'));
			        break;

			      case 'listado_categoria':
			      	$this->db->select('DATE_FORMAT(cms_entradas.date_pub, "%d / %M / %Y") AS pubDate, cms_entradas.*, cms_categorias.nombre AS categoria_nombre, cms_categorias.slug AS categoria_slug')->from('cms_entradas');

			        // $this->db->join('cms_termmeta', 'cms_termmeta.term_id = cms_entradas.id', 'left');
			        // $this->db->where('cms_termmeta.meta_value', 'entrada_categoria');
			        $this->db->where('cms_termmeta.meta_key', $categoria->row('id'));
			        break;

			      case 'listado_autor':
			      	$this->db->select('DATE_FORMAT(cms_entradas.date_pub, "%d / %M / %Y") AS pubDate, cms_entradas.*, cms_categorias.nombre AS categoria_nombre, cms_categorias.slug AS categoria_slug')->from('cms_entradas');

			        // $this->db->join('cms_termmeta', 'cms_termmeta.term_id = cms_entradas.id', 'left');
			        $this->db->where('cms_termmeta.meta_value', 'entrada_autor');
			        $this->db->where('cms_termmeta.meta_key', $alias->row('id'));
			        break;

			      case 'listado_archive':
			      	$this->db->select('DATE_FORMAT(cms_entradas.date_pub, "%d / %M / %Y") AS pubDate, cms_entradas.*, cms_categorias.nombre AS categoria_nombre, cms_categorias.slug AS categoria_slug')->from('cms_entradas');
			      	$this->db->where('fec_pub >=', $date_start);
					$this->db->where('fec_pub <=', $date_end);
			        break;

			      case 'listado_busqueda':
			      	$this->db->select('DATE_FORMAT(cms_entradas.date_pub, "%d / %M / %Y") AS pubDate, cms_entradas.*, cms_categorias.nombre AS categoria_nombre, cms_categorias.slug AS categoria_slug')->from('cms_entradas');
					$this->db->where("cms_entradas.titulo LIKE '%".$meta_key."%'");
                	$this->db->or_where("cms_entradas.contenido LIKE '%".$meta_key."%'");
			        break; 

			      default:
			      	$this->db->select('DATE_FORMAT(cms_entradas.date_pub, "%d / %M / %Y") AS pubDate, cms_entradas.*, cms_categorias.nombre AS categoria_nombre, cms_categorias.slug AS categoria_slug')->from('cms_entradas');
			        break;
			    }
			    
			    $this->db->order_by('cms_entradas.date_pub', 'desc');
			    $this->db->where('cms_entradas.status', 1);
			    $this->db->where('cms_entradas.date_pub <=', date("Y-m-d H:i:s"));
				$this->db->group_by('cms_entradas.id');
				$this->db->join('cms_termmeta', 'cms_termmeta.term_id = cms_entradas.id', 'left');
				$this->db->join('cms_categorias', 'cms_categorias.id = cms_termmeta.meta_key', 'left');
				$this->db->where('cms_termmeta.meta_value', 'entrada_categoria');

				break;
		}
	    $this->db->limit($recordPerPage, $record);
	    $result = $this->db->get();

	    return $result->result_array();
	}
}