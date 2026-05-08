<?php
defined('BASEPATH') or exit('No direct script access allowed');
require_once(APPPATH . 'third_party/dompdf/autoload.inc.php');
use PhpOffice\PhpSpreadsheet\IOFactory;

use Dompdf\Dompdf;
use Dompdf\Options;
class Product extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		//load the model
		$this->load->model("Product_model");
		$this->load->model("Xin_model");
		$this->load->model("Purchase_model");
		$this->load->model("Indent_model");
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
		$data['get_suppliers'] = $this->Product_model->get_supplier_name();
		$data['get_all_companies'] = $this->Xin_model->get_companies();
		$data['categories'] = $this->Product_model->get_categories()->result();
		$data['brands'] = $this->Product_model->get_brands()->result();
		$data['item_types'] = $this->Product_model->get_item_types()->result();
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (in_array('102.1.1', $role_resources_ids) || in_array('102.1.2', $role_resources_ids)  || in_array('102.1.3', $role_resources_ids)) {
			if (!empty($session)) {

				$data['subview'] = $this->load->view("admin/product/product_list", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	public function product_list()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$draw   = (int) $this->input->get("draw");
		$start  = (int) $this->input->get("start");
		$length = (int) $this->input->get("length");

		// ---------------- FILTER INPUTS ----------------
		$filters = [
			'company_id' => $this->input->get('company_id', true),
			'category'   => $this->input->get('category', true),
			'brand'      => $this->input->get('brand', true),
			'item_type'  => $this->input->get('item_type', true),
		];

		// ---------------- GET FILTERED DATA ----------------
		if ($this->input->get('type') == 'service') {
			$filters['product_type'] = 'service';
		} else {
			$filters['product_type'] = 'product';
		}
		$get_products = $this->Product_model->get_products_filtered($filters);
		$role_resources_ids = $this->Xin_model->user_role_resource();

		$products = $get_products->result();
		$data = [];
		$i = $start + 1;

		foreach ($products as $r) {

			$view = '<button class="btn btn-xs btn-default"
						data-toggle="modal"
						data-target=".view-modal-data"
						data-product_id="' . $r->product_id . '">
						<i class="fa fa-eye"></i>
					</button>';
		if(in_array('102.1.2',$role_resources_ids)) { //edit
				$edit = '<button class="btn btn-xs btn-default"
						data-toggle="modal"
						data-target=".edit-modal-data"
						data-product_id="' . $r->product_id . '">
						<i class="fa fa-pencil"></i>
					</button>';
			} else {
				$edit = '';
			}

			
	if(in_array('102.1.3',$role_resources_ids)) { //edit
				$delete = '<button class="btn btn-xs btn-danger delete"
						data-toggle="modal"
						data-target=".delete-modal"
						data-record-id="' . $r->product_id . '">
						<i class="fa fa-trash"></i>
					</button>';
			} else {
				$delete = '';
			}
			

			// $company = $this->Xin_model->read_company_info($r->company_id);
			// $company_name = !empty($company) ? $company[0]->trading_name : '--';

			$img = !empty($r->prd_img)
				? site_url('uploads/product/' . $r->prd_img)
				: site_url('uploads/product/no-image.png');

			$data[] = [
				// $i++,
				$view . ' ' . $edit . ' ' . $delete,
				$r->code,
				$r->hsn,
				'<a href="javascript:void(0)"
                data-toggle="modal"
                data-target=".view-modal-data"
                data-product_id="' . $r->product_id . '">' . $r->product_name . '</a>',
				'<img src="' . $img . '" class="img-circle" width="40">',
				$r->category ?? '--',
				$r->brand ?? '--',
				$r->sell_p ? number_format($r->sell_p, 2) : '--',
				$r->current_stock_qty,
				$r->company_name ?? '--',
			];
		}

		echo json_encode([
			"draw" => $draw,
			"recordsTotal" => $get_products->num_rows(),
			"recordsFiltered" => $get_products->num_rows(),
			"data" => $data
		]);
		exit;
	}
	public function product_suppliers()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$data['title'] = $this->Xin_model->site_title();

		$product_id = (int) $this->input->get('product_id');
		if (!$product_id) {
			show_error('Invalid product ID', 400);
		}

		/* ---------------- PRODUCT DATA ---------------- */
		$product = $this->db->select('p.*, c.trading_name AS company_name, pc.name AS category, pb.name AS brand,
			pit.name AS item_type')
			->from('product AS p')
			->join('xin_companies AS c', 'p.company_id = c.company_id', 'left')
			->join('product_categories AS pc', 'p.category_id = pc.id', 'left')
			->join('product_brands AS pb', 'p.brand_id = pb.id', 'left')
			->join('product_item_types AS pit', 'p.product_type_id = pit.id', 'left')
			->where('p.product_id', $product_id)
			->get()
			->row();

		if (!$product) {
			show_error('Product not found', 404);
		}

		/* ---------------- SUPPLIER MAPPING ---------------- */
		$suppliers = $this->db->select('
            s.*,
            sup.supplier_name,
            sup.supplier_number,
            sup.phone
        ')
			->from('xin_supplier_item_mapping AS s')
			->join('xin_suppliers AS sup', 's.supplier_id = sup.supplier_id')
			->where('s.supplier_item_name', $product_id)
			->get()
			->result();

		/* ---------------- VIEW DATA ---------------- */
		$data['product'] = [
			'product_id'     => $product->product_id,
			'company_name'   => $product->company_name,
			'product_type'   => $product->product_type,
			'product_name'   => $product->product_name,
			'sell_p'         => $product->sell_p,
			'std_uom'        => $product->std_uom,
			'base_uom'       => $product->base_uom,
			'stock_qty'      => $product->stock_qty,
			'category'     	 => $product->category,
			'brand'       	 => $product->brand,
			'item_type'   	 => $product->item_type,
			'code'   	 	 => $product->code,
			'product_des'    => $product->description,
			'safety_limit'   => $product->safety_limit,
			'product_img'    => $product->prd_img,
			'size'           => $product->size,
		];

		$data['supplier_with_price'] = $suppliers;

		$this->load->view('admin/product/suppliers_of_product', $data);
	}
	public function add_product()
	{
		if ($this->input->post('add_type') !== 'product' && $this->input->post('add_type') !== 'service') {
			return;
		}

		$this->load->library('form_validation');

		$Return = [
			'result'    => '',
			'error'     => '',
			'csrf_hash' => $this->security->get_csrf_hash()
		];

		/* =======================
		VALIDATION RULES
		======================= */
		$this->form_validation->set_rules('product_name', ucfirst($this->input->post('add_type')) . ' Name', 'required|trim');
		$this->form_validation->set_rules('category_id', 'Category', 'required|trim');
		$this->form_validation->set_rules('std_uom', 'Standard UOM', 'required|trim');

		$this->form_validation->set_rules('sell_p', 'Price', 'numeric');
		$this->form_validation->set_rules('stock_qty', 'Stock Quantity', 'numeric');
		$this->form_validation->set_rules('safety_limit', 'Safety Limit', 'numeric');

		$this->form_validation->set_message('required', '{field} is required');
		$this->form_validation->set_message('numeric', '{field} must be a number');

		if ($this->form_validation->run() === FALSE) {
			$Return['error'] = strip_tags(validation_errors());
			return $this->output($Return);
		}

		/* =======================
		NORMALIZE INPUT
		======================= */

		$category_id = $this->input->post('category_id', true);
		$brand_id    = $this->input->post('brand_id', true);
		$item_type   = $this->input->post('item_type_id', true);

		$stock_qty    = $this->input->post('stock_qty', true);
		$safety_limit = $this->input->post('safety_limit', true);

		$stock_qty    = is_numeric($stock_qty) ? $stock_qty : 0;
		$safety_limit = is_numeric($safety_limit) ? $safety_limit : 0;

		/* =======================
		FETCH CATEGORY (SAFE)
		======================= */
		$category = null;
		if (!empty($category_id)) {
			$category = $this->db
				->select('name')
				->from('product_categories')
				->where('id', $category_id)
				->get()
				->row();
		}

		/* =======================
		BUILD INSERT DATA
		======================= */
		$data = [
			'product_type'    => ($this->input->post('type') == 'service') ? 'service' : 'product',
			'company_id'      => $this->input->post('company_id', true),
			'product_name'    => $this->input->post('product_name', true),

			'category_id'     => $category_id ?: null,
			'brand_id'        => $brand_id ?: null,
			'product_type_id' => $item_type ?: null,

			'sell_p'          => $this->input->post('sell_p', true),
			'std_uom'         => $this->input->post('std_uom', true),
			'size'            => $this->input->post('size', true),
			'base_uom'        => $this->input->post('base_uom', true),
			'stock_qty'       => $stock_qty,
			'safety_limit'    => $safety_limit,
			'description'     => $this->input->post('description', true),
			'hsn'			  => $this->input->post('hsn_code',true),
			'created_by'      => $this->session->userdata('username')['user_id'],
			'created_datetime' => date('Y-m-d H:i:s')
		];

		/* =======================
		IMAGE UPLOAD
		======================= */
		if (!empty($_FILES['prd_img']['name'])) {

			$upload_path = './uploads/product/';
			if (!is_dir($upload_path)) {
				mkdir($upload_path, 0755, true);
			}

			$config = [
				'upload_path'   => $upload_path,
				'allowed_types' => 'jpg|jpeg|png|gif',
				'encrypt_name'  => true,
				'max_size'      => 2048
			];

			$this->load->library('upload', $config);

			if (!$this->upload->do_upload('prd_img')) {
				$Return['error'] = strip_tags($this->upload->display_errors());
				return $this->output($Return);
			}

			$upload_data       = $this->upload->data();
			$data['prd_img']   = $upload_data['file_name'];
		}

		/* =======================
		INSERT PRODUCT
		======================= */
		$insert_id = $this->Product_model->add_product($data);
/* =======================
ADD STOCK TO DEFAULT WAREHOUSE
======================= */

// get default warehouse
$defaultWarehouse = $this->db
    ->select('w_id')
    ->from('warehouse')
    ->where('default_w', 1)
    ->limit(1)
    ->get()
    ->row();

if ($defaultWarehouse) {

    $warehouseStock = [
        'warehouse_id' => $defaultWarehouse->w_id,
        'product_id'   => $insert_id,
        'stock_qty'    => $stock_qty,
        'created_at'   => date('Y-m-d H:i:s'),
        'updated_at'   => date('Y-m-d H:i:s')
    ];

    $this->db->insert('warehouse_stock', $warehouseStock);
}
		if (!$insert_id) {
			$Return['error'] = $this->lang->line('xin_error_msg');
			return $this->output($Return);
		}

		/* =======================
		GENERATE ITEM CODE
		======================= */
		// $category_slug = $category ? strtoupper(preg_replace('/\s+/', '', $category->name)) : 'GEN';

		// $code = 'ITM-' . $category_slug . '-' . str_pad($insert_id, 6, '0', STR_PAD_LEFT);

		// $this->db->where('product_id', $insert_id)
		// 	->update('product', ['code' => $code]);
		$category_slug = $category
		? strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $category->name), 0, 3))
		: 'GEN';

		$code = 'ITM-' . $category_slug . '-' . str_pad($insert_id, 6, '0', STR_PAD_LEFT);

		$this->db->where('product_id', $insert_id)
   		 ->update('product', ['code' => $code]);

		$Return['result'] = ucfirst($this->input->post('add_type')) . ' added successfully';

		return $this->output($Return);
	}
	public function read()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$id = (int) $this->input->get('product_id');
		if (!$id) {
			exit('Invalid product');
		}

		$result = $this->Product_model->read_product($id);
		if (empty($result)) {
			exit('Product not found');
		}

		$product = $result[0];

		$data = [
			'product_id'   => $product->product_id,
			'company_id'   => $product->company_id,
			'product_type' => $product->product_type,
			'product_name' => $product->product_name,
			'sell_p'       => $product->sell_p,
			'std_uom'      => $product->std_uom,
			'base_uom'     => $product->base_uom,
			'stock_qty'    => $product->stock_qty ?? 0,
			'category_id'  => $product->category_id,
			'brand_id'     => $product->brand_id,
			'item_type_id' => $product->product_type_id,
			'code'         => $product->code,
			'description'  => $product->description,
			'safety_limit' => $product->safety_limit,
			'prd_img'      => $product->prd_img,
			'size'         => $product->size,
			'cost_price'   => $product->cost_price ?? '',
			'freeze_qty'   => $product->freeze_qty ?? 0,
			'hsn'		  => $product->hsn ?? 0,
		];

		$data['get_all_companies'] = $this->Xin_model->get_companies();
		$data['categories'] = $this->Product_model->get_categories()->result();
		$data['brands'] = $this->Product_model->get_brands()->result();
		$data['item_types'] = $this->Product_model->get_item_types()->result();

		$this->load->view('admin/product/dialog_product', $data);
	}
	public function update()
	{
		if ($this->input->post('edit_type') !== 'product' && $this->input->post('edit_type') !== 'service') {
			return;
		}

		$this->load->library('form_validation');

		$id = (int) $this->input->post('product_id');

		$Return = [
			'result'    => '',
			'error'     => '',
			'csrf_hash' => $this->security->get_csrf_hash()
		];

		/* =======================
		VALIDATION RULES
		======================= */
		$this->form_validation->set_rules('product_name', ucfirst($this->input->post('edit_type')) . ' Name', 'required|trim');
		$this->form_validation->set_rules('category_id', 'Category', 'required');
		$this->form_validation->set_rules('std_uom', 'Standard UOM', 'required|trim');

		$this->form_validation->set_rules('sell_p', 'Price', 'numeric');
		$this->form_validation->set_rules('stock_qty', 'Stock Quantity', 'numeric');
		$this->form_validation->set_rules('safety_limit', 'Safety Limit', 'numeric');

		$this->form_validation->set_message('required', '{field} is required');
		$this->form_validation->set_message('numeric', '{field} must be a number');

		if ($this->form_validation->run() === FALSE) {
			$Return['error'] = strip_tags(validation_errors());
			return $this->output($Return);
		}

		/* =======================
		NORMALIZE INPUT
		======================= */
		$category_id = $this->input->post('category_id', true);
		$brand_id    = $this->input->post('brand_id', true);
		$item_type   = $this->input->post('item_type_id', true);

		$stock_qty    = $this->input->post('stock_qty', true);
		$safety_limit = $this->input->post('safety_limit', true);

		$stock_qty    = is_numeric($stock_qty) ? $stock_qty : 0;
		$safety_limit = is_numeric($safety_limit) ? $safety_limit : 0;

		/* =======================
		BUILD UPDATE DATA
		======================= */
		$data = [
			'company_id'      => $this->input->post('company_id', true),
			'product_name'    => $this->input->post('product_name', true),

			'category_id'     => $category_id ?: null,
			'brand_id'        => $brand_id ?: null,
			'product_type_id' => $item_type ?: null,

			'sell_p'          => $this->input->post('sell_p', true),
			'std_uom'         => $this->input->post('std_uom', true),
			'size'            => $this->input->post('size', true),
			'base_uom'        => $this->input->post('base_uom', true),
			'stock_qty'       => $stock_qty,
			'safety_limit'    => $safety_limit,
			'description'     => $this->input->post('description', true),
			'hsn'     => $this->input->post('hsn_code', true),

			'modified_by'     => $this->session->userdata('username')['user_id'],
			'modified_datetime' => date('Y-m-d H:i:s')
		];

		/* =======================
		IMAGE UPLOAD
		======================= */
		if (!empty($_FILES['prd_img']['name'])) {

			$upload_path = './uploads/product/';
			if (!is_dir($upload_path)) {
				mkdir($upload_path, 0755, true);
			}

			$config = [
				'upload_path'   => $upload_path,
				'allowed_types' => 'jpg|jpeg|png|gif',
				'encrypt_name'  => true,
				'max_size'      => 2048
			];

			$this->load->library('upload', $config);

			if (!$this->upload->do_upload('prd_img')) {
				$Return['error'] = strip_tags($this->upload->display_errors());
				return $this->output($Return);
			}

			/* Delete old image safely */
			$old = $this->Product_model->read_product($id);
			if (!empty($old[0]->prd_img) && file_exists($upload_path . $old[0]->prd_img)) {
				@unlink($upload_path . $old[0]->prd_img);
			}

			$upload_data     = $this->upload->data();
			$data['prd_img'] = $upload_data['file_name'];
		}

		/* =======================
		UPDATE PRODUCT
		======================= */
		$this->db->where('product_id', $id);
		$updated = $this->db->update('product', $data);

		if (!$updated) {
			$Return['error'] = $this->lang->line('xin_error_msg');
			return $this->output($Return);
		}

		/* =======================
		REGENERATE CODE IF CATEGORY CHANGED
		======================= */

		$Return['result'] = ucfirst($this->input->post('edit_type')) . ' updated successfully';

		return $this->output($Return);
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
		$result = $this->Product_model->delete_record($id);
		if ($result) {
			$Return['result'] = $this->lang->line('xin_success_product_deleted');
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
		exit;
	}
	public function importProductExcel_old()
	{
		$Return = [
			'result' => '',
			'error' => '',
			'csrf_hash' => $this->security->get_csrf_hash()
		];

		if (empty($_FILES['excel_file']['name'])) {
			$Return['error'] = 'No file selected';
			return $this->output($Return);
		}

		if ($_FILES['excel_file']['size'] > 5 * 1024 * 1024) {
			$Return['error'] = 'File size exceeds 5MB';
			return $this->output($Return);
		}

		$session = $this->session->userdata('username');
		if (empty($session)) {
			$Return['error'] = 'Session expired';
			return $this->output($Return);
		}

		$fileTmp = $_FILES['excel_file']['tmp_name'];

		try {
			$spreadsheet = IOFactory::load($fileTmp);
		} catch (Exception $e) {
			$Return['error'] = 'Error loading file: ' . $e->getMessage();
			return $this->output($Return);
		}

		$sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

		if (count($sheetData) < 2) {
			$Return['error'] = 'Excel file is empty';
			return $this->output($Return);
		}

		/* -------- HEADER ROW -------- */
		$header = array_map(
			fn($h) => strtolower(trim($h)),
			array_values($sheetData[1])
		);

		$insertData = [];
		$userId = $session['user_id'];

		for ($i = 2; $i <= count($sheetData); $i++) {

			$rowValues = array_values($sheetData[$i]);
			$row = [];

			foreach ($header as $index => $column) {
				if ($column !== '') {
					$row[$column] = trim($rowValues[$index] ?? '');
				}
			}

			/* Skip empty rows */
			if (empty(array_filter($row))) {
				continue;
			}

			/* REQUIRED FIELDS CHECK */
			if (
				empty($row['product_type']) ||
				empty($row['company_id']) ||
				empty($row['product_name']) ||
				empty($row['standard_uom'])
			) {
				continue;
			}

			$productType = strtolower($row['product_type']);

			$insertData[] = [
				'product_type' => $productType,
				'product_name' => $row['product_name'],
				'company_id'   => (int) $row['company_id'],
				'category'     => $row['category'] ?? null,
				'brand'        => $row['brand'] ?? null,
				'code'         => $row['code'] ?? null,

				/* PRICE */
				'sell_p'       => is_numeric($row['selling_price'] ?? null)
					? $row['selling_price']
					: 0,

				/* UOM */
				'std_uom'      => $row['standard_uom'],

				/* CONDITIONAL FIELDS (NOT FOR SERVICE) */
				'size'         => ($productType !== 'service') ? ($row['size'] ?? null) : null,
				'base_uom'     => ($productType !== 'service') ? ($row['base_uom'] ?? null) : null,
				'stock_qty'    => ($productType !== 'service' && is_numeric($row['stock_qnt'] ?? null))
					? $row['stock_qnt']
					: 0,
				'safety_limit' => ($productType !== 'service' && is_numeric($row['safety_limit'] ?? null))
					? $row['safety_limit']
					: 0,

				'description'  => $row['description'] ?? null,
				'created_by'   => $userId,
				'created_datetime' => date('Y-m-d H:i:s')
			];
		}

		if (!empty($insertData)) {
			$this->db->insert_batch('product', $insertData);
			$Return['result'] = 'Products imported successfully';
		} else {
			$Return['error'] = 'No valid data to import';
		}
		return $this->output($Return);
	}
	public function importProductExcel()
	{
		$Return = [
			'result' => '',
			'error'  => '',
			'csrf_hash' => $this->security->get_csrf_hash()
		];

		/* ---------- FILE + SESSION CHECK ---------- */
		if (empty($_FILES['excel_file']['name'])) {
			$Return['error'] = 'No file selected';
			return $this->output($Return);
		}

		if ($_FILES['excel_file']['size'] > 5 * 1024 * 1024) {
			$Return['error'] = 'File size exceeds 5MB';
			return $this->output($Return);
		}

		$session = $this->session->userdata('username');
		if (empty($session)) {
			$Return['error'] = 'Session expired';
			return $this->output($Return);
		}

		/* ---------- LOAD EXCEL ---------- */
		try {
			$spreadsheet = IOFactory::load($_FILES['excel_file']['tmp_name']);
		} catch (Exception $e) {
			$Return['error'] = 'Invalid Excel file';
			return $this->output($Return);
		}

		$sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
		if (count($sheetData) < 2) {
			$Return['error'] = 'Excel file is empty';
			return $this->output($Return);
		}

		$header = array_map(fn($h) => strtolower(trim($h)), array_values($sheetData[1]));

		$userId = (int) $session['user_id'];
		$now    = date('Y-m-d H:i:s');

		$this->db->trans_start();

		for ($i = 2; $i <= count($sheetData); $i++) {

			$rowValues = array_values($sheetData[$i]);
			$row = [];

			foreach ($header as $index => $column) {
				if ($column !== '') {
					$row[$column] = trim($rowValues[$index] ?? '');
				}
			}

			if (empty(array_filter($row))) {
				continue;
			}

			if (empty($row['product_name']) || empty($row['std_uom'])) {
				continue;
			}

			/* ---------- FETCH CATEGORY NAME ---------- */
			$category = null;
			if (!empty($row['category_id'])) {
				$category = $this->db
					->select('name')
					->from('product_categories')
					->where('id', $row['category_id'])
					->get()
					->row();
			}

			$data = [
				'company_id'        => (int) $row['company_id'],
				'product_type'     => 'product',
				'product_name'     => $row['product_name'],

				'category_id'      => $row['category_id'] ?? null,
				'brand_id'         => $row['brand_id'] ?? null,
				'product_type_id'  => $row['item_type_id'] ?? null,

				'sell_p'           => is_numeric($row['price'] ?? null) ? $row['price'] : 0,
				'std_uom'          => $row['std_uom'],
				'base_uom'         => $row['base_uom'] ?? null,
				'size'             => $row['size'] ?? null,

				'stock_qty'        => is_numeric($row['stock_qty'] ?? null) ? $row['stock_qty'] : 0,
				'safety_limit'     => is_numeric($row['safety_limit'] ?? null) ? $row['safety_limit'] : 0,
				'freeze_qty'       => is_numeric($row['freeze_qty'] ?? null) ? $row['freeze_qty'] : 0,

				'description'      => $row['description'] ?? null,

				'created_by'       => $userId,
				'modified_by'      => $userId,
				'created_datetime' => $now,
				'modified_datetime' => $now
			];

			/* ---------- INSERT PRODUCT ---------- */
			$this->db->insert('product', $data);
			$insert_id = $this->db->insert_id();

			if (!$insert_id) {
				continue;
			}

			/* ---------- AUTO-GENERATE CODE (SAME AS add_product) ---------- */
			$category_slug = $category
				? strtoupper(preg_replace('/\s+/', '', $category->name))
				: 'GEN';

			$code = 'ITM-' . $category_slug . '-' . str_pad($insert_id, 6, '0', STR_PAD_LEFT);

			$this->db->where('product_id', $insert_id)
				->update('product', ['code' => $code]);
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			$Return['error'] = 'Import failed';
		} else {
			$Return['result'] = 'Products imported successfully';
		}

		return $this->output($Return);
	}

	public function get_product_detail()
	{

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->uri->segment(4);

		$result = $this->Product_model->read_product($id);
		//echo "<pre>";print_r($result);exit;
		echo json_encode($result);
	}
	public function services()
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
		$data['path_url'] = 'service';
		$data['get_suppliers'] = $this->Product_model->get_supplier_name();
		$data['get_all_companies'] = $this->Xin_model->get_companies();
		$data['categories'] = $this->Product_model->get_categories()->result();
		$data['brands'] = $this->Product_model->get_brands()->result();
		$data['item_types'] = $this->Product_model->get_item_types()->result();
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (in_array('14', $role_resources_ids)) {
			if (!empty($session)) {

				$data['subview'] = $this->load->view("admin/product/service_list", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	public function freeze_stock()
	{
		$Return = [
			'result'    => '',
			'error'     => '',
			'csrf_hash' => $this->security->get_csrf_hash()
		];
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$product_id = (int) $this->input->post('product_id');
		if (!$product_id) {
			show_error('Invalid product ID', 400);
		}

		$product = $this->db->select('product_name')
			->from('product')
			->where('product_id', $product_id)
			->get()
			->row();

		if (!$product) {
			show_error('Product not found', 404);
		}
		$freeze_qty = (int) $this->input->post('freeze_qty');

		$this->db->update('product', ['freeze_qty' => $freeze_qty], ['product_id' => $product_id]);

		$Return['result'] = 'Stock frozen successfully for ' . $product->product_name;

		return $this->output($Return);
	}
	/* ===================================================================
	Indent Start
	=================================================================== */
	public function indent()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (empty(array_intersect(['101.2', '101.2.1', '101.2.2', '101.2.3'], $role_resources_ids))) {
			redirect('admin/dashboard');
		}
		$data['title'] = 'Indent' . ' | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = 'Indent';
		$data['path_url'] = 'purchase_indent';

		$data['all_projects'] = $this->Xin_model->get_all_project();
		$data['all_products'] = $this->Purchase_model->get_all_products();
		$data['all_brands'] = $this->Product_model->get_brands()->result();
		$data['all_categories'] = $this->Product_model->get_categories()->result();
		$data['all_item_types'] = $this->Product_model->get_item_types()->result();
		$data['subview'] = $this->load->view("admin/product/indent_list", $data, TRUE);
		$this->load->view('admin/layout/pms/layout_pms', $data);
	}
	public function add_purchase_indent()
	{
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (!in_array('101.2.1', $role_resources_ids)) {
			redirect('admin/dashboard');
			exit;
		} else if ($this->input->post('add_type') !== 'purchase_indent') {
			return;
		}

		/* Return structure */
		$Return = [
			'result' => '',
			'error'  => '',
			'csrf_hash' => $this->security->get_csrf_hash()
		];

		// Basic validation
		if ($this->input->post('product_id')[0] == '') {
			$Return['error'] = 'Add at least one item';
			return $this->output($Return);
		}

		// MASTER DATA (purchase_indent table)
		$data_master = [
			'project_id'        => $this->input->post('project_id'),
			'site'     			=> $this->input->post('site'),
			'location'          => $this->input->post('location'),
			'created_by'        => $_SESSION['username']['user_id'],
			'created_datetime'  => date('Y-m-d H:i:s'),
			// 'company_id'        => $this->input->post('company_id') ?? 1
		];

		// Insert master record
		$indent_id = $this->Indent_model->create_indent_master($data_master);

		$indent_no = "AEC/IN/" . date('Y/m') . "/" . $indent_id;

		$this->db->update('indent', ['indent_no' => $indent_no], ['id' => $indent_id]);


		if (!$indent_id) {
			$Return['error'] = "Failed to create indent.";
			return $this->output($Return);
		}

		// ITEM DETAILS ===============================
		$product_ids = $this->input->post('product_id');
		$brand_id    = $this->input->post('brand_id');
		$category_id      = $this->input->post('category_id');
		$item_type_id     = $this->input->post('item_type_id');
		$descs       = $this->input->post('desc');
		$qtys        = $this->input->post('qty');
		$uoms        = $this->input->post('uom');
		$remarks     = $this->input->post('remark');

		for ($i = 0; $i < count($product_ids); $i++) {

			if ($product_ids[$i] == '') continue;

			$item_data = [
				'indent_id'   => $indent_id,
				'product_id'  => $product_ids[$i],
				'brand_id'       => $brand_id[$i],
				'category_id'    => $category_id[$i],
				'item_type_id'   => $item_type_id[$i],
				'desc'		  => $descs[$i],
				'qty'         => $qtys[$i],
				'uom'         => $uoms[$i],
				'remark'      => $remarks[$i],
			];

			$this->Indent_model->insert_indent_item($item_data);
		}

		// SUCCESS MESSAGE
		$Return['result'] = "Purchase Indent Added Successfully";
		return $this->output($Return);
	}
	public function purchase_indent_list()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (empty(array_intersect(['101.2', '101.2.1', '101.2.2', '101.2.3'], $role_resources_ids))) {
			redirect('admin/dashboard');
		}
		$indent_list = $this->Indent_model->get_indent_list();


		$data = array();
		$i = 1;

		foreach ($indent_list as $r) {

			// Fetch project name
			$project_query = 'SELECT project_title FROM projects WHERE project_id = ?';
			$project = $this->db->query($project_query, array($r->project_id))->result();
			$project_name = $project ? $project[0]->project_title : '-';

			//created by 
			$user_query = 'SELECT first_name FROM users WHERE id = ?';
			$user = $this->db->query($user_query, array($r->created_by))->result();
			$created_by = $user ? $user[0]->first_name : '-';

			//status
			$status = strtolower($r->status); // ensure lowercase

			if ($status == 'pending') {
				$status_html = '<span class="badge badge-warning">Pending</span>';
			} else if ($status == 'approved') {
				$status_html = '<span class="badge badge-success">Approved</span>';
			} else if ($status == 'rejected') {
				$status_html = '<span class="badge badge-danger">Rejected</span>';
			} else {
				$status_html = '<span class="badge badge-secondary">Unknown</span>';
			}
$download = '';
// if (strtolower($r->status) == 'approved') {
    $download = '<span data-toggle="tooltip" title="Download">
        <a target="_blank" href="' . site_url() . 'admin/product/pdf_indent/' . $r->id . '">
        <button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light">
            <span class="fa fa-download"></span>
        </button></a></span>';
// }
			// $view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".view-modal-data"  data-indent_id="' . $r->id . '"><span class="fa fa-eye"></span></button></span>';
			$view = '<span data-toggle="tooltip" data-placement="top" title="View"><a href="' . site_url() . 'admin/product/view_indent/' . $r->id  . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-eye"></span></button></a></span>';
			$delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->id . '"><span class="fa fa-trash"></span></button></span>';
			// $edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data"  data-indent_id="' . $r->id . '"><span class="fa fa-pencil"></span></button></span>';
			$edit = '<span data-toggle="tooltip" data-placement="top" title="Edit">
						<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light editIndentBtn" 
							data-indent_id="' . $r->id . '">
							<span class="fa fa-pencil"></span>
						</button>
					</span>';
		$combhr = '<div class="d-flex">' 
    . $view
    . $download
    . ($status != 'approved' ?
        (
            (in_array('101.2.2', $role_resources_ids) ? $edit : '') .
            (in_array('101.2.3', $role_resources_ids) ? $delete : '')
        )
        : '')
    . '</div>';
					($status != 'approved' ?
					(
						(in_array('101.2.2', $role_resources_ids) ? $edit : '') .
						(in_array('101.2.3', $role_resources_ids) ? $delete : '')
					)
					: '') .
				'</div>';


			$data[] = array(
				$i,
				$combhr,
				$r->indent_no, // Indent No
				$project_name,
				$created_by,
				date("d-m-Y", strtotime($r->created_datetime)),
				$status_html
			);

			$i++;
		}

		echo json_encode(array("data" => $data));
	}
public function pdf_indent($id)
{
    // Check session
    $session = $this->session->userdata('username');
    if (empty($session)) {
        redirect('admin/');
    }

    // Get indent
    $indent = $this->db->get_where('indent', ['id' => $id])->row();
    if (!$indent) {
        show_error("Indent not found");
        return;
    }

    // Only allow PDF download if approved
    // if ($indent->status != 'approved') {
    //     show_error("Only approved indents can be downloaded as PDF");
    //     return;
    // }

    // Load project name
    $project = $this->db->select('project_title')->get_where('projects', ['project_id' => $indent->project_id])->row();
    $project_name = $project ? $project->project_title : '-';

    // Created by
    $user = $this->db->select('first_name')->get_where('users', ['id' => $indent->created_by])->row();
    $created_by = $user ? $user->first_name : '-';

    // Indent items
    $items = $this->db->select('indent_product.*, product.product_name, product_brands.name as brand_name, product_categories.name as category_name, product_item_types.name as item_type_name')
        ->from('indent_product')
        ->join('product', 'product.product_id = indent_product.product_id', 'left')
        ->join('product_brands', 'product_brands.id = indent_product.brand_id', 'left')
        ->join('product_categories', 'product_categories.id = indent_product.category_id', 'left')
        ->join('product_item_types', 'product_item_types.id = indent_product.item_type_id', 'left')
        ->where('indent_id', $id)
        ->get()
        ->result();

    // Company info
    $company = $this->db->get_where('xin_company_info', ['company_info_id' => 1])->row();

    // Signatures
    $requested_signature = $this->db->select('signature')->get_where('xin_employees', ['user_id' => $indent->created_by])->row()->signature ?? null;

    $verified_by_name = null;
    $verified_signature = null;
    if (!empty($indent->verify_by)) {
        $verify_user = $this->db->get_where('users', ['id' => $indent->verify_by])->row();
        $verified_by_name = $verify_user->first_name ?? '-';
        $verified_signature = $this->db->select('signature')->get_where('xin_employees', ['user_id' => $indent->verify_by])->row()->signature ?? null;
    }

    $level1_by_name = null;
    $level1_signature = null;
    if (!empty($indent->middle_changed_by)) {
        $level1_user = $this->db->get_where('users', ['id' => $indent->middle_changed_by])->row();
        $level1_by_name = $level1_user->first_name ?? '-';
        $level1_signature = $this->db->select('signature')->get_where('xin_employees', ['user_id' => $indent->middle_changed_by])->row()->signature ?? null;
    }

    $final_by_name = null;
    $final_signature = null;
    if (!empty($indent->status_changed_by)) {
        $final_user = $this->db->get_where('users', ['id' => $indent->status_changed_by])->row();
        $final_by_name = $final_user->first_name ?? '-';
        $final_signature = $this->db->select('signature')->get_where('xin_employees', ['user_id' => $indent->status_changed_by])->row()->signature ?? null;
    }

    // Prepare data for view
    $data = [
        'indent' => $indent,
        'items' => $items,
        'project_name' => $project_name,
        'created_by' => $created_by,

        // Company info
        'c_name' => $company->company_name ?? '',
        'c_logo' => $company->logo ?? '',
        'c_address1' => $company->address_1 ?? '',
        'c_address2' => $company->address_2 ?? '',
        'c_city' => $company->city ?? '',
        'c_state' => $company->state ?? '',
        'c_zipcode' => $company->zipcode ?? '',
        'c_email' => $company->email ?? '',
        'c_number' => $company->phone ?? '',

        // Signatures
        'requested_by_name' => $created_by,
        'requested_signature' => $requested_signature,
        'verified_by_name' => $verified_by_name,
        'verified_signature' => $verified_signature,
        'level1_by_name' => $level1_by_name,
        'level1_signature' => $level1_signature,
        'final_by_name' => $final_by_name,
        'final_signature' => $final_signature,
    ];

    // Load view as HTML
    $html = $this->load->view('admin/product/indent_pdf', $data, true);

  

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Stream PDF
    $dompdf->stream('Indent_' . $indent->indent_no . '.pdf', ['Attachment' => false]);
}

private function get_indent_full_data($id)
{
    $session = $this->session->userdata('username');

    $company = $this->db->get_where('xin_company_info', ['company_info_id' => 1])->row();
    $indent = $this->db->get_where('indent', ['id' => $id])->row();

    $items = $this->db->select('indent_product.*, product.product_name, 
        product_brands.name as brand_name, 
        product_categories.name as category_name, 
        product_item_types.name as item_type_name')
        ->from('indent_product')
        ->join('product', 'product.product_id = indent_product.product_id', 'left')
        ->join('product_brands', 'product_brands.id = indent_product.brand_id', 'left')
        ->join('product_categories', 'product_categories.id = indent_product.category_id', 'left')
        ->join('product_item_types', 'product_item_types.id = indent_product.item_type_id', 'left')
        ->where('indent_id', $id)
        ->get()
        ->result();

    return [
        'indent' => $indent,
        'items' => $items,
        'c_name' => $company->company_name ?? '',
        'c_logo' => $company->logo ?? '',
        'user_id' => $session['user_id'],
    ];
}
	public function delete_indent()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (!in_array('101.2.3', $role_resources_ids)) {
			redirect('admin/dashboard');
			exit;
		}
		/* Define return | here result is used to return user data and error for error message */
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$id = $this->uri->segment(4);
		$Return['csrf_hash'] = $this->security->get_csrf_hash();
		$result = $this->db->delete('indent', array('id' => $id));
		$this->db->delete('indent_product', array('indent_id' => $id));
		if ($result) {
			$Return['result'] = 'Indent deleted successfully.';
		} else {
			$Return['error'] = 'Error in deletion.';
		}
		$this->output($Return);
		exit;
	}
	public function view_indent($id)
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (empty(array_intersect(['101.2', '101.2.1', '101.2.2', '101.2.3'], $role_resources_ids))) {
			redirect('admin/dashboard');
			exit;
		}
		// Get company details (same as PR view)
		$company = $this->db->get_where('xin_company_info', ['company_info_id' => 1])->row();

		// Get master indent
		$indent = $this->db->get_where('indent', ['id' => $id])->row();

		if (!$indent) {
			show_error("Indent not found");
			return;
		}

		// Fetch project name
		$project_query = 'SELECT project_title FROM projects WHERE project_id = ?';
		$project = $this->db->query($project_query, array($indent->project_id))->result();
		$project_name = $project ? $project[0]->project_title : '-';

		//created by 
		$user_query = 'SELECT first_name FROM users WHERE id = ?';
		$user = $this->db->query($user_query, array($indent->created_by))->result();
		$created_by = $user ? $user[0]->first_name : '-';

		// Get indent items
		$items = $this->db->select('indent_product.*, product.product_name, product_brands.name as brand_name, product_categories.name as category_name, product_item_types.name as item_type_name')
			->from('indent_product')
			->join('product', 'product.product_id = indent_product.product_id', 'left')
			->join('product_brands', 'product_brands.id = indent_product.brand_id', 'left')
			->join('product_categories', 'product_categories.id = indent_product.category_id', 'left')
			->join('product_item_types', 'product_item_types.id = indent_product.item_type_id', 'left')
			->where('indent_id', $id)
			->get()
			->result();



		$data = [
			'title' => $this->Xin_model->site_title() . ' | Indent View',
			'breadcrumbs' => 'Indent View',
			'indent' => $indent,
			'items'  => $items,
			'project_name' => $project_name,
			'created_by'   => $created_by,
			'created_signature' => $this->db->select('signature')->get_where('xin_employees', ['user_id' => $indent->created_by])->row()->signature ?? null,
			// Company Info
			'c_name'    => $company->company_name ?? '',
			'c_logo'    => $company->logo ?? '',
			'c_address1' => $company->address_1 ?? '',
			'c_address2' => $company->address_2 ?? '',
			'c_city'    => $company->city ?? '',
			'c_state'   => $company->state ?? '',
			'c_zipcode' => $company->zipcode ?? '',
			'c_email'   => $company->email ?? '',
			'c_number'  => $company->phone ?? '',
			'path_url' => '',
			'user_id' => $session['user_id'],
		];
		/* ===================== SIGNATURE DATA ===================== */

		// Requested By
		$data['requested_by_name'] = $created_by;
		$data['requested_signature'] = $this->db->select('signature')
			->get_where('xin_employees', ['user_id' => $indent->created_by])
			->row()->signature ?? null;


		// Verified By (Level-0 / Verification)
		$data['verified_by_name'] = null;
		$data['verified_signature'] = null;

		if (!empty($indent->verify_by)) {
			$verify_user = $this->db->get_where('users', ['id' => $indent->verify_by])->row();
			$data['verified_by_name'] = $verify_user->first_name ?? '-';

			$data['verified_signature'] = $this->db->select('signature')
				->get_where('xin_employees', ['user_id' => $indent->verify_by])
				->row()->signature ?? null;
		}


		// Level-1 Approval (Middle Approval)
		$data['level1_by_name'] = null;
		$data['level1_signature'] = null;

		if (!empty($indent->middle_changed_by)) {
			$level1_user = $this->db->get_where('users', ['id' => $indent->middle_changed_by])->row();
			$data['level1_by_name'] = $level1_user->first_name ?? '-';

			$data['level1_signature'] = $this->db->select('signature')
				->get_where('xin_employees', ['user_id' => $indent->middle_changed_by])
				->row()->signature ?? null;
		}


		// Final Approval
		$data['final_by_name'] = null;
		$data['final_signature'] = null;

		if (!empty($indent->status_changed_by)) {
			$final_user = $this->db->get_where('users', ['id' => $indent->status_changed_by])->row();
			$data['final_by_name'] = $final_user->first_name ?? '-';

			$data['final_signature'] = $this->db->select('signature')
				->get_where('xin_employees', ['user_id' => $indent->status_changed_by])
				->row()->signature ?? null;
		}

		$data['subview'] = $this->load->view('admin/product/indent_view', $data, true);
		$this->load->view('admin/layout/pms/layout_pms', $data);
	}
	public function verify_indent()
	{
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (!in_array('102', $role_resources_ids)) {
			redirect('admin/dashboard');
			exit;
		}
		$id = $this->input->post('indent_id');

		$update = $this->db->update('indent', [
			'status_verify' => 'approved',
			'verify_by'     => $_SESSION['username']['user_id'],
			'verify_date'   => date('Y-m-d')
		], ['id' => $id]);

		$this->output([
			'result' => $update ? 'Indent Verified Successfully' : '',
			'error'  => $update ? '' : 'Verification failed',
			'csrf_hash' => $this->security->get_csrf_hash()
		]);
	}
	public function reject_verify_indent()
	{
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (!in_array('102', $role_resources_ids)) {
			redirect('admin/dashboard');
			exit;
		}
		$id = $this->input->post('indent_id');

		$update = $this->db->update('indent', [
			'status_verify' => 'rejected',
			'verify_by'     => $_SESSION['username']['user_id'],
			'verify_date'   => date('Y-m-d'),
			'status'        => 'rejected'
		], ['id' => $id]);

		$this->output([
			'result' => $update ? 'Indent Rejected (Verification)' : '',
			'error'  => $update ? '' : 'Rejection failed',
			'csrf_hash' => $this->security->get_csrf_hash()
		]);
	}
	public function middle_approve_indent()
	{
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (!in_array('1001', $role_resources_ids)) {
			redirect('admin/dashboard');
			exit;
		}
		$id = $this->input->post('indent_id');

		$update = $this->db->update('indent', [
			'status_middle'        => 'approved',
			'middle_changed_by'   => $_SESSION['username']['user_id'],
			'middle_changed_date' => date('Y-m-d')
		], ['id' => $id]);

		$this->output([
			'result' => $update ? 'Level-2 Approved Successfully' : '',
			'error'  => $update ? '' : 'Approval failed',
			'csrf_hash' => $this->security->get_csrf_hash()
		]);
	}
	public function middle_reject_indent()
	{
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (!in_array('1001', $role_resources_ids)) {
			redirect('admin/dashboard');
			exit;
		}
		$id = $this->input->post('indent_id');

		$update = $this->db->update('indent', [
			'status_middle'        => 'rejected',
			'middle_changed_by'   => $_SESSION['username']['user_id'],
			'middle_changed_date' => date('Y-m-d'),
			'status'              => 'rejected'
		], ['id' => $id]);

		$this->output([
			'result' => $update ? 'Indent Rejected (Level-2)' : '',
			'error'  => $update ? '' : 'Rejection failed',
			'csrf_hash' => $this->security->get_csrf_hash()
		]);
	}
	public function approve_indent()
	{
		$session = $this->session->userdata('username');
		if (empty($session) && $session['user_id'] == 1) {
			redirect('admin/');
			exit;
		}
		$id = $this->input->post('indent_id');

		$update = $this->db->update('indent', [
			'status' => 'approved',
			'status_changed_by' => $_SESSION['username']['user_id'],
			'status_changed_date' => date('Y-m-d')
		], ['id' => $id]);

		$Return = ['result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash()];

		if ($update) {
			$Return['result'] = "Indent Approved Successfully";
		} else {
			$Return['error'] = "Unable to approve indent";
		}

		$this->output($Return);
		exit;
	}
	public function reject_indent()
	{
		$session = $this->session->userdata('username');
		if (empty($session) && $session['user_id'] == 1) {
			redirect('admin/');
			exit;
		}
		$id = $this->input->post('indent_id');

		$update = $this->db->update('indent', [
			'status' => 'rejected',
			'status_changed_by' => $_SESSION['username']['user_id'],
			'status_changed_date' => date('Y-m-d')
		], ['id' => $id]);

		$Return = ['result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash()];

		if ($update) {
			$Return['result'] = "Indent Rejected Successfully";
		} else {
			$Return['error'] = "Unable to reject indent";
		}

		$this->output($Return);
		exit;
	}
	public function get_indent_details()
	{
		$id = $this->input->post('indent_id');

		$indent = $this->db->where('id', $id)->get('indent')->row();
		$items  = $this->db->where('indent_id', $id)->get('indent_product')->result();

		$Return = [
			'result' => [
				'indent' => $indent,
				'items'  => $items
			],
			'error' => '',
			'csrf_hash' => $this->security->get_csrf_hash()
		];

		echo json_encode($Return);
		exit;
	}
	public function update_purchase_indent()
	{
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (in_array('101.2.2', $role_resources_ids)) {
			redirect('admin/dashboard');
			exit;
		}
		$indent_id = $this->input->post('indent_edit_id');

		$data_master = [
			'project_id' => $this->input->post('project_id'),
			'site'       => $this->input->post('site'),
			'location'   => $this->input->post('location'),
			// 'updated_by' => $_SESSION['username']['user_id'],
			// 'updated_datetime' => date('Y-m-d H:i:s')
		];

		$this->db->update('indent', $data_master, ['id' => $indent_id]);

		// Remove old items
		$this->db->delete('indent_product', ['indent_id' => $indent_id]);

		// Insert new updated items
		$items = $this->input->post('product_id');

		for ($i = 0; $i < count($items); $i++) {
			if ($items[$i] == "") continue;

			$item = [
				'indent_id'  => $indent_id,
				'product_id' => $items[$i],
				'brand_id'      => $this->input->post('brand_id')[$i],
				'category_id'   => $this->input->post('category_id')[$i],
				'item_type_id'  => $this->input->post('item_type_id')[$i],
				'desc'       => $this->input->post('desc')[$i],
				'qty'        => $this->input->post('qty')[$i],
				'uom'        => $this->input->post('uom')[$i],
				'remark'     => $this->input->post('remark')[$i],
			];

			$this->db->insert('indent_product', $item);
		}

		$Return['result'] = "Indent Updated Successfully";
		$Return['error']  = "";
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		$this->output($Return);
	}
	/* ===================================================================
	Indent End
	=================================================================== */
	/* ===================================================================
	Category Start
	=================================================================== */
	public function constants()
	{
		// 1. Check login session
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
			return;
		}

		// 2. Check system module permission
		$system = $this->Xin_model->read_setting_info(1);
		if (empty($system) || $system[0]->module_awards !== 'true') {
			redirect('admin/dashboard');
			return;
		}

		// 3. Check user role permission
		// $role_resources_ids = $this->Xin_model->user_role_resource();
		// if (!in_array('14', $role_resources_ids)) {
		// 	redirect('admin/dashboard');
		// 	return;
		// }

		// 4. Prepare view data
		$data = [];
		$data['title']       = 'Inventory Constants | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = 'Inventory Constants';
		$data['path_url']   = 'product_constants';

		// 5. Load views
		$data['subview'] = $this->load->view('admin/product/constants/index', $data, true);
		$this->load->view('admin/layout/pms/layout_pms', $data);
	}
	public function edit_constant()
	{
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');

		if (empty($session)) {
			redirect('admin/');
		}

		$this->load->view('admin/product/constants/edit_constant', $data);
	}
	public function category_list()
	{
		$draw = intval($this->input->get("draw"));

		$cats = $this->Product_model->get_categories();

		$data = array();

		foreach ($cats->result() as $r) {

			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '">
					<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" 
						data-toggle="modal" 
						data-target=".edit_setting_datail" 
						data-field_id="' . $r->id . '" 
						data-field_type="category">
						<span class="fa fa-pencil"></span>
					</button>
				</span>
				<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '">
					<button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" 
						data-toggle="modal" 
						data-target=".delete-modal" 
						data-record-id="' . $r->id . '" 
						data-token_type="category">
						<span class="fa fa-trash"></span>
					</button>
				</span>',
				$r->name,
			);
		}

		echo json_encode(array(
			"draw" => $draw,
			"recordsTotal" => $cats->num_rows(),
			"recordsFiltered" => $cats->num_rows(),
			"data" => $data
		));
		exit();
	}
	public function category_add()
	{
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		// -------------------------------------------------
		// Load Form Validation Library
		// -------------------------------------------------
		$this->load->library('form_validation');

		// -------------------------------------------------
		// Set Validation Rules
		// -------------------------------------------------
		$this->form_validation->set_rules(
			'category_name',
			'Category Name',
			'required|trim',
			array(
				'required' => 'Category name is required'
			)
		);

		// -------------------------------------------------
		// Run Validation
		// -------------------------------------------------
		if ($this->form_validation->run() == FALSE) {

			$Return['error'] = strip_tags(validation_errors());
			return $this->output($Return);
		}

		// -------------------------------------------------
		// Prepare Data
		// -------------------------------------------------
		$data = array(
			'name'       => $this->input->post('category_name', true),
			'created_at' => date('Y-m-d H:i:s')
		);

		// -------------------------------------------------
		// Insert Using Product_model
		// -------------------------------------------------
		$result = $this->Product_model->add_category($data);

		if ($result === TRUE) {
			$Return['result'] = 'Category added successfully';
		} else {
			$Return['error'] = 'Database error. Please try again.';
		}

		return $this->output($Return);
	}
	public function update_category($id)
	{
		if ($this->input->post('type') == 'edit_record') {

			$Return = ['result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash()];

			$this->form_validation->set_rules('category_name', 'Category Name', 'required|trim');

			if ($this->form_validation->run() == FALSE) {
				$Return['error'] = validation_errors();
				return $this->output($Return);
			}

			$data = [
				'name' => $this->input->post('category_name'),
				'updated_at' => date('Y-m-d H:i:s')
			];

			$result = $this->Product_model->update_category_record($data, $id);

			if ($result) {
				$Return['result'] = 'Category updated successfully';
			} else {
				$Return['error'] = 'Update failed';
			}

			return $this->output($Return);
		}
	}
	public function delete_category()
	{
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		// -------------------------------------------------
		// Check Request Type
		// -------------------------------------------------
		if ($this->input->post('type') != 'delete_record') {
			$Return['error'] = 'Invalid request type';
			return $this->output($Return);
		}

		// -------------------------------------------------
		// Get & Validate ID
		// -------------------------------------------------
		$id = (int) $this->uri->segment(4);

		if ($id <= 0) {
			$Return['error'] = 'Invalid category ID';
			return $this->output($Return);
		}

		// -------------------------------------------------
		// Check If Record Exists
		// -------------------------------------------------
		$category = $this->Product_model->read_category($id);

		if (!$category) {
			$Return['error'] = 'Category not found';
			return $this->output($Return);
		}

		// -------------------------------------------------
		// Delete Record
		// -------------------------------------------------
		$result = $this->Product_model->delete_category_record($id);

		if ($result === TRUE) {
			$Return['result'] = 'Category deleted successfully';
		} else {
			$Return['error'] = 'Delete failed. Please try again.';
		}

		return $this->output($Return);
	}
	public function brand_list()
	{
		$draw   = intval($this->input->get("draw"));
		$start  = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$brands = $this->Product_model->get_brands(); // create this model method

		$data = array();

		foreach ($brands->result() as $r) {

			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '">
					<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" 
						data-toggle="modal" 
						data-target=".edit_setting_datail" 
						data-field_id="' . $r->id . '" 
						data-field_type="brand">
						<span class="fa fa-pencil"></span>
					</button>
				</span>
				<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '">
					<button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" 
						data-toggle="modal" 
						data-target=".delete-modal" 
						data-record-id="' . $r->id . '" 
						data-token_type="brand">
						<span class="fa fa-trash"></span>
					</button>
				</span>',
				$r->name,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $brands->num_rows(),
			"recordsFiltered" => $brands->num_rows(),
			"data" => $data
		);

		echo json_encode($output);
		exit();
	}
	public function brand_add()
	{
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		// -------------------------------------------------
		// Load Form Validation Library
		// -------------------------------------------------
		$this->load->library('form_validation');

		// -------------------------------------------------
		// Set Validation Rules
		// -------------------------------------------------
		$this->form_validation->set_rules(
			'brand_name',
			'Brand Name',
			'required|trim',
			array(
				'required' => 'Brand name is required'
			)
		);

		// -------------------------------------------------
		// Run Validation
		// -------------------------------------------------
		if ($this->form_validation->run() == FALSE) {

			$Return['error'] = strip_tags(validation_errors());
			return $this->output($Return);
		}

		// -------------------------------------------------
		// Prepare Data
		// -------------------------------------------------
		$data = array(
			'name'       => $this->input->post('brand_name', true),
			'created_at' => date('Y-m-d H:i:s')
		);

		// -------------------------------------------------
		// Insert Using Product_model
		// -------------------------------------------------
		$result = $this->Product_model->add_brand($data);

		if ($result === TRUE) {
			$Return['result'] = 'Brand added successfully';
		} else {
			$Return['error'] = 'Database error. Please try again.';
		}

		return $this->output($Return);
	}
	public function update_brand($id)
	{
		if ($this->input->post('type') == 'edit_record') {

			$Return = ['result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash()];

			$this->form_validation->set_rules('brand_name', 'Brand Name', 'required|trim');

			if ($this->form_validation->run() == FALSE) {
				$Return['error'] = validation_errors();
				return $this->output($Return);
			}

			$data = [
				'name' => $this->input->post('brand_name'),
				'updated_at' => date('Y-m-d H:i:s')
			];

			$result = $this->Product_model->update_brand_record($data, $id);

			if ($result) {
				$Return['result'] = 'Brand updated successfully';
			} else {
				$Return['error'] = 'Update failed';
			}

			return $this->output($Return);
		}
	}
	public function delete_brand()
	{
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		// -------------------------------------------------
		// Check Request Type
		// -------------------------------------------------
		if ($this->input->post('type') != 'delete_record') {
			$Return['error'] = 'Invalid request type';
			return $this->output($Return);
		}

		// -------------------------------------------------
		// Get & Validate ID
		// -------------------------------------------------
		$id = (int) $this->uri->segment(4);

		if ($id <= 0) {
			$Return['error'] = 'Invalid brand ID';
			return $this->output($Return);
		}

		// -------------------------------------------------
		// Check If Record Exists
		// -------------------------------------------------
		$brand = $this->Product_model->read_brand($id);

		if (!$brand) {
			$Return['error'] = 'Brand not found';
			return $this->output($Return);
		}

		// -------------------------------------------------
		// Delete Record
		// -------------------------------------------------
		$result = $this->Product_model->delete_brand_record($id);

		if ($result === TRUE) {
			$Return['result'] = 'Brand deleted successfully';
		} else {
			$Return['error'] = 'Delete failed. Please try again.';
		}

		return $this->output($Return);
	}
	public function item_type_list()
	{
		$draw   = intval($this->input->get("draw"));
		$start  = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$item_types = $this->Product_model->get_item_types(); // create this model method

		$data = array();

		foreach ($item_types->result() as $r) {
			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '">
					<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" 
						data-toggle="modal" 
						data-target=".edit_setting_datail" 
						data-field_id="' . $r->id . '" 
						data-field_type="item_type">
						<span class="fa fa-pencil"></span>
					</button>
				</span>
				<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '">
					<button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" 
						data-toggle="modal" 
						data-target=".delete-modal" 
						data-record-id="' . $r->id . '" 
						data-token_type="item_type">
						<span class="fa fa-trash"></span>
					</button>
				</span>',
				$r->name,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $item_types->num_rows(),
			"recordsFiltered" => $item_types->num_rows(),
			"data" => $data
		);

		echo json_encode($output);
		exit();
	}
	public function item_type_add()
	{
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		// -------------------------------------------------
		// Load Form Validation Library
		// -------------------------------------------------
		$this->load->library('form_validation');

		// -------------------------------------------------
		// Set Validation Rules
		// -------------------------------------------------
		$this->form_validation->set_rules(
			'item_type_name',
			'Item Type Name',
			'required|trim',
			array(
				'required' => 'Item type name is required'
			)
		);

		// -------------------------------------------------
		// Run Validation
		// -------------------------------------------------
		if ($this->form_validation->run() == FALSE) {

			$Return['error'] = strip_tags(validation_errors());
			return $this->output($Return);
		}

		// -------------------------------------------------
		// Prepare Data
		// -------------------------------------------------
		$data = array(
			'name'       => $this->input->post('item_type_name', true),
			'created_at' => date('Y-m-d H:i:s')
		);

		// -------------------------------------------------
		// Insert Using Product_model
		// -------------------------------------------------
		$result = $this->Product_model->add_item_type($data);

		if ($result === TRUE) {
			$Return['result'] = 'Item type added successfully';
		} else {
			$Return['error'] = 'Database error. Please try again.';
		}

		return $this->output($Return);
	}
	public function update_item_type($id)
	{
		if ($this->input->post('type') == 'edit_record') {

			$Return = ['result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash()];

			$this->form_validation->set_rules('item_type_name', 'Item Type Name', 'required|trim');

			if ($this->form_validation->run() == FALSE) {
				$Return['error'] = validation_errors();
				return $this->output($Return);
			}

			$data = [
				'name' => $this->input->post('item_type_name'),
				'updated_at' => date('Y-m-d H:i:s')
			];

			$result = $this->Product_model->update_item_type_record($data, $id);

			if ($result) {
				$Return['result'] = 'Item type updated successfully';
			} else {
				$Return['error'] = 'Update failed';
			}

			return $this->output($Return);
		}
	}
	public function delete_item_type()
	{
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		// -------------------------------------------------
		// Check Request Type
		// -------------------------------------------------
		if ($this->input->post('type') != 'delete_record') {
			$Return['error'] = 'Invalid request type';
			return $this->output($Return);
		}

		// -------------------------------------------------
		// Get & Validate ID
		// -------------------------------------------------
		$id = (int) $this->uri->segment(4);

		if ($id <= 0) {
			$Return['error'] = 'Invalid brand ID';
			return $this->output($Return);
		}

		// -------------------------------------------------
		// Check If Record Exists
		// -------------------------------------------------
		$item_type = $this->Product_model->read_item_type($id);

		if (!$item_type) {
			$Return['error'] = 'Item type not found';
			return $this->output($Return);
		}

		// -------------------------------------------------
		// Delete Record
		// -------------------------------------------------
		$result = $this->Product_model->delete_item_type_record($id);

		if ($result === TRUE) {
			$Return['result'] = 'Item type deleted successfully';
		} else {
			$Return['error'] = 'Delete failed. Please try again.';
		}

		return $this->output($Return);
	}
	/* ===================================================================
	Category END
	=================================================================== */
}
