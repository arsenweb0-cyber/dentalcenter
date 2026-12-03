<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Paginacion extends CI_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->library('pagination');
		$this->load->model('paginaciones');
	}

	public function index() {
		redirect(base_url());
	}

	public function loadData($record, $page_action, $modulo, $meta_key = '') {
		$recordPerPage = 6;

		if($record != 0) {
			$record = ($record-1) * $recordPerPage;
		}

		$recordCount = $this->paginaciones->getRecordCount($page_action, $modulo, $meta_key);
		$empRecord = $this->paginaciones->getRecord($record, $recordPerPage, $page_action, $modulo, $meta_key);
		$config['base_url'] = base_url().'paginacion/loadData/';
		$config['use_page_numbers'] = TRUE;
		$config['first_link'] = '<i class="fa fa-angle-double-left"></i>';
		$config['last_link'] = '<i class="fa fa-angle-double-right"></i>';
		$config['next_link'] = '<i class="fa fa-chevron-right"></i>';
		$config['prev_link'] = '<i class="fa fa-chevron-left"></i>';
		$config['total_rows'] = $recordCount;
		$config['per_page'] = $recordPerPage;
		$config["uri_segment"] = 3;
		$config['num_links'] = 2;
		$this->pagination->initialize($config);
		$data['pagination'] = $this->pagination->create_links();
		$data['empData'] = $empRecord;
		$data['empPageAction'] = $page_action;
		echo json_encode($data);
	}
}
