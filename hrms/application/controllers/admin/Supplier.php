<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Supplier extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		//load the model
		$this->load->model("Awards_model");
		$this->load->model("Xin_model");
		$this->load->library('email');
		$this->load->model("Department_model");
		$this->load->model("Custom_fields_model");
		$this->load->model("Finance_model");
		$this->load->model("Supplier_model");
		$this->load->model("Company_model");
	}

	/*Function to set JSON output*/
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
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (empty(array_intersect(['101.1', '101.1.1', '101.1.2', '101.1.3'], $role_resources_ids))) {
			redirect('admin/dashboard');
		}
		$data['title'] = $this->lang->line('xin_suppliers') . ' | ' . $this->Xin_model->site_title();
		// $data['all_employees'] = $this->Xin_model->all_employees();
		// $data['all_award_types'] = $this->Awards_model->all_award_types();
		// $data['get_all_companies'] = $this->Xin_model->get_companies();
		$data['all_countries'] = $this->Xin_model->get_countries();
		$data['breadcrumbs'] = $this->lang->line('xin_suppliers');
		$data['all_products'] = $this->db->select('product_name,product_id')->from('product')->get()->result();
		$data['path_url'] = 'supplier';
		$data['subview'] = $this->load->view("admin/suppliers/supplier_list", $data, TRUE);
		$this->load->view('admin/layout/pms/layout_pms', $data); //page load
	}
	public function supplier_list()
	{

		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/suppliers/supplier_list", $data);
		} else {
			redirect('admin/');
		}
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (empty(array_intersect(['101.1', '101.1.1', '101.1.2', '101.1.3'], $role_resources_ids))) {
			redirect('admin/dashboard');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		$data = array();
		$supplier = $this->db->get('xin_suppliers');
		foreach ($supplier->result() as $r) {

			if (in_array('101.1.2', $role_resources_ids)) {
				$edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".edit-modal-data"  data-supplier_id="' . $r->supplier_id . '"><span class="fa fa-pencil"></span></button></span>';
			} else {
				$edit = '';
			}
			if (in_array('101.1.3', $role_resources_ids)) {
				$delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->supplier_id . '"><span class="fa fa-trash"></span></button></span>';
			} else {
				$delete = '';
			}
			$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light view-data" data-toggle="modal" data-target=".view-modal-data-bg" data-p_supplier_id="' . $r->supplier_id . '"><span class="fa fa-eye"></span></button></span>';

			$combhr = $edit . $view . $delete;

			if ($r->supplier_type == 1) {
				$type = "Supplier";
			} else if ($r->supplier_type == 2) {
				$type = "Subcon";
			} else if ($r->supplier_type == 3) {
				$type = "Vendor";
			}
			$data[] = array(
				$combhr,
				//$comp_name,			
				$type,
				$r->supplier_number,
				$r->supplier_name,
				$r->person_name ?? 'N/A',
				$r->phone
				// $designation_name,
				// $department_name,
				// $ap_date
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $supplier->num_rows(),
			"recordsFiltered" => $supplier->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	public function add_supplier()
	{
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (!in_array('101.1.1', $role_resources_ids)) {
			redirect('admin/dashboard');
			exit;
		}
		if ($this->input->post('add_type') == 'supplier') {

			$Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* ================= VALIDATION ================= */
			if ($this->input->post('supplier_type') == '') {
				$Return['error'] = 'Please Select Supplier Type';
			} elseif ($this->input->post('supplier_name') == '') {
				$Return['error'] = 'Supplier Name Required';
			} elseif ($this->input->post('contact_number') == '') {
				$Return['error'] = 'Contact Number Required';
			} elseif (!preg_match('/^[0-9]{10}$/', $this->input->post('contact_number'))) {
				$Return['error'] = 'Contact Number must be exactly 10 digits';
			}
$gst = trim($this->input->post('gst_number'));

if ($gst == '') {
    $Return['error'] = 'GST Number Required';
} elseif (!preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[A-Z0-9]{1}Z[A-Z0-9]{1}$/', strtoupper($gst))) {
    $Return['error'] = 'Invalid GST Number (Must be 15 characters)';
}

			if ($Return['error'] != '') {
				$this->output($Return);
				exit;
			}

			/* ================= SUPPLIER DATA ================= */
			$data = [
				'supplier_type'  => $this->input->post('supplier_type'),
				'supplier_name'  => $this->input->post('supplier_name'),
				'person_name'    => $this->input->post('person_name'),
				'email_id'       => $this->input->post('email_id'),
				'phone'          => $this->input->post('contact_number'),
				'gst_number'     => $this->input->post('gst_number'),
				'address'        => $this->input->post('address'),
				'pincode'        => $this->input->post('pocode'),
				'bank_name'      => $this->input->post('bank_name'),
				'bank_branch'    => $this->input->post('bank_branch'),
				'account_number' => $this->input->post('account_number'),
				'ifsc_code'      => $this->input->post('ifsc_code'),
			];

			$supplier_id = $this->Supplier_model->add($data);

			/* ================= SUPPLIER NUMBER ================= */
			if ($supplier_id) {
				// $prefix = ($data['supplier_type'] == 1) ? 'SUP' : (($data['supplier_type'] == 2) ? 'SUB' : 'VEN');
				$prefix = 'VND-KOL';

				$supplier_number = $prefix . '-' . str_pad($supplier_id, 4, '0', STR_PAD_LEFT);

				$this->db->update(
					'xin_suppliers',
					['supplier_number' => $supplier_number],
					['supplier_id' => $supplier_id]
				);
			}

			/* ================= ADDITIONAL DOCS ================= */
			if (!empty($_FILES['extra']['name']['value'])) {

				$allowed = ['png', 'jpg', 'jpeg', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
				$upload_path = FCPATH . 'uploads/supplier/';

				if (!is_dir($upload_path)) {
					mkdir($upload_path, 0777, true);
				}

				foreach ($_FILES['extra']['name']['value'] as $key => $name) {

					if ($name == '') continue;

					$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
					if (!in_array($ext, $allowed)) continue;

					$new_name = 'supplier_' . time() . '_' . $key . '.' . $ext;

					if (move_uploaded_file(
						$_FILES['extra']['tmp_name']['value'][$key],
						$upload_path . $new_name
					)) {

						$this->db->insert('xin_supplier_files', [
							'supplier_id' => $supplier_id,
							'doc_label'   => $this->input->post('extra')['label'][$key],
							'file_name'   => $new_name,
							'file_path'   => 'uploads/supplier/' . $new_name,
							'file_type'   => $ext,
							'file_size'   => $_FILES['extra']['size']['value'][$key],
						]);
					}
				}
			}

			/* ================= ITEM MAPPING ================= */
			if ($this->input->post('item')) {
				foreach ($this->input->post('item') as $i => $item_id) {
					$this->db->insert('xin_supplier_item_mapping', [
						'supplier_id' => $supplier_id,
						'supplier_item_name'        => $item_id,
						'supplier_item_description' => $this->input->post('description')[$i],
						'supplier_item_price'       => $this->input->post('price')[$i],
					]);
				}
			}

			/* ================= RESPONSE ================= */
			if ($supplier_id) {
				$Return['result'] = $this->lang->line('xin_supplier_success_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}

			$this->output($Return);
			exit;
		}
	}
	public function read()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$id = $this->input->get('supplier_id');
		$result = $this->Supplier_model->read_supplier_information($id);

		if (!$result) {
			show_404();
		}

		$data = [
			'all_products'   => $this->db->select('product_name,product_id')->from('product')->get()->result(),
			'all_items'      => $this->db->where('supplier_id', $id)->get('xin_supplier_item_mapping')->result(),

			'supplier_number' => $result[0]->supplier_number,
			'supplier_type'  => $result[0]->supplier_type,
			'supplier_name'  => $result[0]->supplier_name,
			'person_name'    => $result[0]->person_name,
			'phone'          => $result[0]->phone,
			'email_id'       => $result[0]->email_id,
			'gst_number'     => $result[0]->gst_number,
			'address'        => $result[0]->address,
			'zipcode'        => $result[0]->pincode,
			'bank_name'      => $result[0]->bank_name,
			'bank_branch'    => $result[0]->bank_branch,
			'account_number' => $result[0]->account_number,
			'ifsc_code'      => $result[0]->ifsc_code,
		];

		$this->load->view('admin/suppliers/dialog_suppliers', $data);
	}
	public function update()
	{
		if ($this->input->post('edit_type') !== 'supplier') {
			return;
		}

		$id = $this->input->post('supplier_id');

		$Return = ['result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash()];

		if ($this->input->post('supplier_name') == '') {
			$Return['error'] = 'Supplier Name Required';
		} elseif ($this->input->post('contact_number') == '') {
			$Return['error'] = 'Contact Number Required';
		} elseif ($this->input->post('s_type') == '') {
			$Return['error'] = 'Supplier Type Required';
		}

		if ($Return['error'] != '') {
			$this->output($Return);
			exit;
		}

		$data = [
			'supplier_type'  => $this->input->post('s_type'),
			'supplier_name'  => $this->input->post('supplier_name'),
			'person_name'    => $this->input->post('person_name'),
			'phone'          => $this->input->post('contact_number'),
			'email_id'       => $this->input->post('email_id'),
			'gst_number'     => $this->input->post('gst_number'),
			'address'        => $this->input->post('address'),
			'pincode'        => $this->input->post('pocode'),

			// ✅ BANK FIELDS
			'bank_name'      => $this->input->post('bank_name'),
			'bank_branch'    => $this->input->post('bank_branch'),
			'account_number' => $this->input->post('account_number'),
			'ifsc_code'      => $this->input->post('ifsc_code'),
		];

		$this->db->trans_start();

		$this->db->update('xin_suppliers', $data, ['supplier_id' => $id]);

		/* ===== ITEM UPDATE ===== */
		if ($this->input->post('u_item')) {
			$this->db->delete('xin_supplier_item_mapping', ['supplier_id' => $id]);

			foreach ($this->input->post('u_item') as $i => $item_id) {
				$this->db->insert('xin_supplier_item_mapping', [
					'supplier_id' => $id,
					'supplier_item_name' => $item_id,
					'supplier_item_description' => $this->input->post('u_description')[$i],
					'supplier_item_price' => $this->input->post('u_price')[$i],
				]);
			}
		}

		/* ===== ADDITIONAL DOCS ===== */
		if (!empty($_FILES['extra']['name']['value'])) {

			$allowed = ['png', 'jpg', 'jpeg', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
			$path = FCPATH . 'uploads/supplier/';

			if (!is_dir($path)) mkdir($path, 0777, true);

			foreach ($_FILES['extra']['name']['value'] as $k => $name) {

				if (!$name) continue;

				$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
				if (!in_array($ext, $allowed)) continue;

				$new = 'supplier_' . time() . '_' . $k . '.' . $ext;

				if (move_uploaded_file($_FILES['extra']['tmp_name']['value'][$k], $path . $new)) {
					$this->db->insert('xin_supplier_files', [
						'supplier_id' => $id,
						'doc_label'   => $this->input->post('extra')['label'][$k],
						'file_name'   => $new,
						'file_path'   => 'uploads/supplier/' . $new,
						'file_type'   => $ext,
						'file_size'   => $_FILES['extra']['size']['value'][$k],
					]);
				}
			}
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			$Return['error'] = $this->lang->line('xin_error_msg');
		} else {
			$Return['result'] = $this->lang->line('xin_supplier_success_updated');
		}

		$this->output($Return);
		exit;
	}

	public function add_supplier_old()
	{
		if ($this->input->post('add_type') == 'supplier') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('supplier_type') == '') {
				$Return['error'] = "Please Select Supplier Type";
			} else if ($this->input->post('supplier_name') == '') {
				$Return['error'] = "Supplier Name Required";
			} else if ($this->input->post('contact_number') == '') {
				$Return['error'] = "Contact Person Number Required";
			}

			if ($Return['error'] != '') {
				$this->output($Return);
				exit;
			}
			$uploaded_files = [];

			if (!empty($_FILES['files']['name'][0])) {

				$allowed = ['png', 'jpg', 'jpeg', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
				$upload_path = FCPATH . 'uploads/supplier/';

				if (!is_dir($upload_path)) {
					mkdir($upload_path, 0777, true);
				}

				foreach ($_FILES['files']['name'] as $key => $name) {

					$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

					if (!in_array($ext, $allowed)) {
						continue; // skip invalid file
					}

					$tmp_name = $_FILES['files']['tmp_name'][$key];
					$size = $_FILES['files']['size'][$key];

					$newfilename = 'supplier_' . time() . '_' . $key . '.' . $ext;

					if (move_uploaded_file($tmp_name, $upload_path . $newfilename)) {

						$uploaded_files[] = [
							'file_name' => $newfilename,
							'file_path' => 'uploads/supplier/' . $newfilename,
							'file_type' => $ext,
							'file_size' => $size
						];
					}
				}
			}

			$data = array(
				'supplier_type' 	=> $this->input->post('supplier_type'),
				'supplier_name' 	=> $this->input->post('supplier_name'),
				'person_name' 		=> $this->input->post('person_name') ?? null,
				'email_id' 			=> $this->input->post('email_id') ?? null,
				'phone' 			=> $this->input->post('contact_number'),
				'pincode' 			=> $this->input->post('pocode') ?? null,
				'gst_number' 		=> $this->input->post('gst_number') ?? null,
				'address' 			=> $this->input->post('address') ?? null,
				'file' 				=> null
			);

			$result = $this->Supplier_model->add($data);
			if ($result && !empty($uploaded_files)) {
				foreach ($uploaded_files as $file) {
					$this->db->insert('xin_supplier_files', [
						'supplier_id' => $result,
						'file_name'   => $file['file_name'],
						'file_path'   => $file['file_path'],
						'file_type'   => $file['file_type'],
						'file_size'   => $file['file_size']
					]);
				}
			}

			if ($this->input->post('supplier_type') == "1") {
				$format = "SUP-00" . $result;
			} else if ($this->input->post('supplier_type') == "2") {
				$format = "SUB-00" . $result;
			} else if (($this->input->post('supplier_type') == "3")) {
				$format = "VEN-00" . $result;
			}

			if ($result) {
				$this->db->update('xin_suppliers', ['supplier_number' => $format], ['supplier_id' => $result]);
				if (isset($_POST['item'])) {
					if (count($this->input->post('item')) > 0) {
						for ($i = 0; $i < count($this->input->post('item')); $i++) {
							$data_opt = array(
								'supplier_id' => $result,
								'supplier_item_name' =>  $this->input->post('item')[$i],
								'supplier_item_description' => $this->input->post('description')[$i],
								'supplier_item_price' => $this->input->post('price')[$i],
							);
							$this->db->insert('xin_supplier_item_mapping', $data_opt);
						}
					}
				}
			}

			if ($result == TRUE) {
				$Return['result'] = $this->lang->line('xin_supplier_success_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	public function read_old()
	{
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (empty(array_intersect(['101.1', '101.1.1', '101.1.2', '101.1.3'], $role_resources_ids))) {
			redirect('admin/dashboard');
		}

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();

		$id = $this->input->get('supplier_id');
		$result = $this->Supplier_model->read_supplier_information($id);

		$data = array(
			'all_products' => $this->db->select('product_name,product_id')->from('product')->get()->result(),
			'supplier_number' => $result[0]->supplier_number,
			'supplier_type' => $result[0]->supplier_type,
			// 'file' => $result[0]->file,
			'supplier_name' => $result[0]->supplier_name,
			'person_name' => $result[0]->person_name,
			'address' => $result[0]->address,
			'phone' => $result[0]->phone,
			'email' => $result[0]->email_id,
			'email_id' => $result[0]->email_id,
			// 'credit_terms' => $result[0]->credit_terms,
			// 'country_id' => $result[0]->country_id,
			'zipcode' => $result[0]->pincode,
			// 'payment_type' => $result[0]->payment_type,
			// 'account_no' => $result[0]->account_no,
			// 'bank_name' => $result[0]->bank_name,
			'gst_number' => $result[0]->gst_number, //swift code changed to unit number
			// 'notes'=> $result[0]->notes,
			// 'get_all_companies' => $this->Company_model->get_all_companies(),
			// 'all_countries'=>$this->Xin_model->get_countries()
			'all_items' => $this->db->where('supplier_id', $id)->get('xin_supplier_item_mapping')->result(),
		);
		// print_r($data);exit;
		if (!empty($session)) {
			$this->load->view('admin/suppliers/dialog_suppliers', $data);
		} else {
			redirect('admin/');
		}
	}
	public function update_old()
	{
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (!in_array('101.1.2', $role_resources_ids)) {
			redirect('admin/dashboard');
			exit;
		}
		if ($this->input->post('edit_type') == 'supplier') {

			// $id = $this->uri->segment(4);
			$id = $this->input->post('supplier_id');
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('supplier_name') == '') {
				$Return['error'] = "Supplier Name Required";
			} else if ($this->input->post('contact_number') == '') {
				$Return['error'] = "Contact Person Number Required";
			} else if ($this->input->post('s_type') == '') {
				$Return['error'] = "Please Select Supplier Type";
			}

			if ($Return['error'] != '') {
				$this->output($Return);
				exit;
			}

			$data = array(
				'supplier_type' 	=> $this->input->post('s_type'),
				'supplier_name' 	=> $this->input->post('supplier_name'),
				'person_name' 		=> $this->input->post('person_name'),
				'phone' 			=> $this->input->post('contact_number'),
				'pincode' 			=> $this->input->post('pocode'),
				'gst_number' 		=> $this->input->post('gst_number'),
				'email_id' 			=> $this->input->post('email_id'),
				'address' 			=> $this->input->post('address')
			);
			if (!empty($_FILES['files']['name'][0])) {

				$allowed = ['png', 'jpg', 'jpeg', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
				$upload_path = FCPATH . 'uploads/supplier/';

				if (!is_dir($upload_path)) {
					mkdir($upload_path, 0777, true);
				}

				foreach ($_FILES['files']['name'] as $key => $name) {

					$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
					if (!in_array($ext, $allowed)) {
						continue;
					}

					$tmp_name = $_FILES['files']['tmp_name'][$key];
					$size = $_FILES['files']['size'][$key];

					$newfilename = 'supplier_' . time() . '_' . $key . '.' . $ext;

					if (move_uploaded_file($tmp_name, $upload_path . $newfilename)) {

						$this->db->insert('xin_supplier_files', [
							'supplier_id' => $id,
							'file_name'   => $newfilename,
							'file_path'   => 'uploads/supplier/' . $newfilename,
							'file_type'   => $ext,
							'file_size'   => $size,
						]);
					}
				}
			}

			$result = $this->db->update('xin_suppliers', $data, ['supplier_id' => $id]);

			if ($result) {
				if (isset($_POST['u_item'])) {
					if (count($this->input->post('u_item')) > 0) {
						$iid = $this->input->post('supplier_id');
						$this->db->delete('xin_supplier_item_mapping', ['supplier_id' => $iid]);

						for ($i = 0; $i < count($this->input->post('u_item')); $i++) {
							$data_opt = array(
								'supplier_id' => $iid,
								'supplier_item_name' =>  $this->input->post('u_item')[$i],
								'supplier_item_description' => $this->input->post('u_description')[$i],
								'supplier_item_price' => $this->input->post('u_price')[$i],
							);
							$this->db->insert('xin_supplier_item_mapping', $data_opt);
						}
					}
				}

				$Return['result'] = $this->lang->line('xin_supplier_success_updated');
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
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (!in_array('101.1.3', $role_resources_ids)) {
			redirect('admin/dashboard');
			exit;
		}
		/* Define return | here result is used to return user data and error for error message */
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$id = $this->uri->segment(4);
		$Return['csrf_hash'] = $this->security->get_csrf_hash();
		$result = $this->Supplier_model->delete_record($id);
		// print_r($it);exit;
		if ($result) {
			$this->db->delete('xin_supplier_item_mapping', ['supplier_id' => $id]);
			$Return['result'] = $this->lang->line('xin_supplier_success_deleted');
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
		exit;
	}
}
