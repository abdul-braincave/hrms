<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Vms extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();

		//load the model
		$this->load->model("product_model");
		$this->load->model("Xin_model");
	}
	public function output($Return = array())
	{
		/*Set response header*/
		header("Access-Control-Allow-Origin: *");
		header("Content-Type: application/json; charset=UTF-8");
		/*Final JSON response*/
		exit(json_encode($Return));
	}
	public function index()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$system = $this->Xin_model->read_setting_info(1);
		if ($system[0]->module_awards != 'true') {
			redirect('admin/dashboard');
		}
		$data['title'] = $this->lang->line('xin_products') . ' | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = $this->lang->line('xin_products');
		$data['path_url'] = 'product';
		$data['get_suppliers'] = $this->product_model->get_supplier_name();
		$data['get_all_companies'] = $this->Xin_model->get_companies();
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (in_array('14', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/vms/vem", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	public function product_list()
	{

		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		$data['get_suppliers'] = $this->product_model->get_supplier_name();

		if (!empty($session)) {
			$this->load->view("admin/product/product_list", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
		if ($this->input->get('pro') == 'true') {
			if ($this->input->get('company_id') == 0) {
				$get_products = $this->product_model->get_products();
			} else {
				$get_products = $this->product_model->get_company_product_flt($this->input->get('company_id'));
			}
		} else {
			$get_products = $this->product_model->get_products();
		}
		//get_company_awards
		$role_resources_ids = $this->Xin_model->user_role_resource();

		$data = array();

		$i = 0;
		foreach ($get_products->result() as $r) {
			$i++;


			$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".view-modal-data"  data-product_id="' . $r->product_id . '"><span class="fa fa-eye"></span></button></span>';
			$edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data"  data-product_id="' . $r->product_id . '"><span class="fa fa-pencil"></span></button></span>';
			$delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->product_id . '"><span class="fa fa-trash"></span></button></span>';



			$combhr = $view . $edit . $delete;
			$company_name = $this->Xin_model->read_company_info($r->company_id)[0]->trading_name;
			if ($r->product_type == 'service') {
				$stockQty = 0;
			} else {
				$stockQty = $r->stock_qtn;
			}
			$data[] = array(
				$i,
				$combhr,
				$company_name,
				'<img class="rounded-circle"  width="50px" src="' . site_url('uploads/product/') . $r->prd_img . '">',
				'<a href="" data-toggle="modal" data-target=".view-modal-data"  data-product_id="' . $r->product_id . '">' . $r->product_name . '</a>',
				$r->sell_p,
				$stockQty

			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $get_products->num_rows(),
			"recordsFiltered" => $get_products->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}

	public function product_suppliers()
	{
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('product_id');

		$result = $this->db->select('product.*, xin_companies.trading_name as company_name')
			->from('product')
			->join('xin_companies', 'product.company_id = xin_companies.company_id', 'left')
			->where('product.product_id', $id)
			->get()->result();
		$data = array(
			'product_id' => $result[0]->product_id,
			'product_name' => $result[0]->product_name,
			'product_img' => $result[0]->prd_img,
			'product_des' => $result[0]->description,
			'cost_price' => $result[0]->cost_price,
			'sell_p' => $result[0]->sell_p,
			'size' => $result[0]->size,
			'std_uom' => $result[0]->std_uom,
			'base_uom' => $result[0]->base_uom,
			'stock_qtn' => $result[0]->stock_qtn,
			'safety_limit' => $result[0]->safety_limit,
			"company_name" => $result[0]->company_name,
			"product_type" => $result[0]->product_type,
			'suplier_with_price' => $this->db->select('s.*,xin_suppliers.supplier_name,xin_suppliers.supplier_number,xin_suppliers.phone,product.product_name')
				->from('xin_supplier_item_mapping as s')
				->join('product', 's.supplier_item_name=product.product_id')
				->join('xin_suppliers', 's.supplier_id=xin_suppliers.supplier_id')
				->where('product.product_id', $id)
				->get()->result(),
		);
		// echo '<pre>';print_r($data);die();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view('admin/product/suppliers_of_product', $data);
		} else {
			redirect('admin/');
		}
	}
	public function add_product()
	{

		if ($this->input->post('add_type') == 'product') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('product_name') == '') {
				$Return['error'] = $this->lang->line('error_product_name_required_field');
			} else if ($this->input->post('cost_price') == '') {
				$Return['error'] = $this->lang->line('error_cost_price_required_field');
			} else if ($this->input->post('safety_limit') == '') {
				$Return['error'] = "Safety Limit Required";
			}

			if ($Return['error'] != '') {
				$this->output($Return);
				exit;
			}
			// print_r($_SESSION);die;    
			$data = array(
				// 'supplier_id' =>$this->input->post('supplier_name'),
				'product_type' => $this->input->post('product_type'),
				'product_name' => $this->input->post('product_name'),
				// 'grn_qtn' => $this->input->post('grn_qtn'),
				'cost_price' => '',
				'sell_p' => $this->input->post('sell_p'),
				'std_uom' => $this->input->post('std_uom') ?? 0,
				'size' => $this->input->post('size') ?? 0,
				'base_uom' => $this->input->post('base_uom') ?? 0,
				'stock_qtn' => $this->input->post('stock_qtn') ?? 0,
				'safety_limit' => $this->input->post('safety_limit') ?? 0,
				'description' => $this->input->post('description'),
				'company_id' => $this->input->post('company_id'),
				'created_by' => $_SESSION['username']['user_id'],
				'created_datetime' => date('Y-m-d h:i:s'),
			);

			if (!empty($_FILES['prd_img']['name'])) {
				$config['upload_path']   = './uploads/product/';
				$config['allowed_types'] = 'gif|jpg|png';
				// $config['max_size']      = 555;
				// $config['max_width']     = 555;
				//$config['max_height']    = 555;
				$this->load->library('upload');
				$this->upload->initialize($config);

				if (!$this->upload->do_upload('prd_img')) {
					$Return['error'] = $this->upload->display_errors();
					$this->output($Return);
					exit;
				} else {
					//unlink('uploads/' . $delete_logo);
					$post_image        = $this->upload->data();
					$data['prd_img'] = $post_image['file_name'];
				}
			}


			$result = $this->product_model->add_product($data);
			if ($result) {
				$Return['result'] = $this->lang->line('xin_success_product_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	public function read()
	{

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('product_id');

		$result = $this->product_model->read_product($id);

		$data = array(
			'product_id' => $result[0]->product_id,
			'product_name' => $result[0]->product_name,
			'cost_price' => ($result[0]->cost_price) ?? '',
			'sell_p' => $result[0]->sell_p,
			'std_uom' => $result[0]->std_uom,
			'prd_img' => $result[0]->prd_img,
			'size' => $result[0]->size,
			'base_uom' => $result[0]->base_uom,
			'stock_qtn' => $result[0]->stock_qtn,
			'description' => $result[0]->description,
			'safety_limit' => $result[0]->safety_limit,
			'company_name' => $result[0]->company_name,
			'product_type' => $result[0]->product_type,
		);

		$data['get_all_companies'] = $this->Xin_model->get_companies();

		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view('admin/product/dialog_product', $data);
		} else {
			redirect('admin/');
		}
	}
	public function update()
	{
		// echo '<pre>';print_r($this->input->post());die();
		if ($this->input->post('edit_type') == 'product') {
			$id = $_POST['product_id'];

			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('product_name') == '') {
				$Return['error'] = $this->lang->line('error_product_name_required_field');
			} else if ($this->input->post('cost_price') == '') {
				$Return['error'] = $this->lang->line('error_cost_price_required_field');
			} else if ($this->input->post('company_id') == '') {
				$Return['error'] = "Select Company";
			} else if ($this->input->post('product_type') == '') {
				$Return['error'] = "Select product type";
			}

			if ($Return['error'] != '') {
				$this->output($Return);
				exit;
			}

			$data = array(
				// 'supplier_id' =>$this->input->post('supplier_name'),
				'product_name' => $this->input->post('product_name'),
				// 'grn_qtn' => $this->input->post('grn_qtn'),
				'cost_price' => ($this->input->post('cost_price')) ?? '',
				'sell_p' => $this->input->post('sell_p'),
				'std_uom' => $this->input->post('std_uom'),
				'size' => $this->input->post('size'),
				'base_uom' => $this->input->post('base_uom'),
				'stock_qtn' => $this->input->post('stock_qtn'),
				'description' => $this->input->post('description'),
				'safety_limit' => $this->input->post('safety_limit'),
				'modified_by' => $_SESSION['username']['user_id'],
				'modified_datetime' => date('Y-m-d h:i:s'),
				'company_id' => $this->input->post('company_id'),
				'product_type' => $this->input->post('product_type'),

			);

			if (!empty($_FILES['prd_img']['name'])) {
				$config['upload_path']   = './uploads/product/';
				$config['allowed_types'] = 'gif|jpg|png';
				$this->load->library('upload');
				$this->upload->initialize($config);

				if (!$this->upload->do_upload('prd_img')) {
					$Return['error'] = $this->upload->display_errors();
					$this->output($Return);
					exit;
				} else {
					//unlink('uploads/' . $delete_logo);
					$post_image        = $this->upload->data();
					$data['prd_img'] = $post_image['file_name'];
				}
			}
			//  $this->product_model->update($data,$id);
			$result = $this->db->update('product', $data, ['product_id' => $id]);

			if ($result) {
				$Return['result'] = $this->lang->line('xin_success_product_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	public function delete()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		/* Define return | here result is used to return user data and error for error message */
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$id = $this->uri->segment(4);
		$Return['csrf_hash'] = $this->security->get_csrf_hash();
		$result = $this->product_model->delete_record($id);
		if ($result) {
			$Return['result'] = $this->lang->line('xin_success_product_deleted');
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
		exit;
	}
	public function get_product_detail()
	{

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->uri->segment(4);

		$result = $this->product_model->read_product($id);
		//echo "<pre>";print_r($result);exit;
		echo json_encode($result);
	}
}
