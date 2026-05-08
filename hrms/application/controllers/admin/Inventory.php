<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inventory extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		//load the model
		$this->load->model("product_model");
		$this->load->model("Xin_model");
		// $this->load->model("Custom_fields_model");
		// $this->load->model("Project_model");
		// $this->load->model("Payable_model");
		// $this->load->model("Receivable_model");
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
		if (empty($session)) redirect('admin/');

		$data['title'] = 'Inventory Tracking | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = 'Inventory';
		$data['path_url'] = 'inventory';

		$data['products']   = $this->product_model->get_products()->result();
		$data['warehouses'] = $this->product_model->get_warehouse()->result();
		$data['projects'] = $this->product_model->get_projects()->result();


		$data['subview'] = $this->load->view("admin/product/inventory_list", $data, TRUE);
		$this->load->view('admin/layout/pms/layout_pms', $data);
	}

	// public function list()
	// {
	// 	$filters = [
	// 		'product_id' => $this->input->get('product_id', true),
	// 		'warehouse_id'   => $this->input->get('warehouse_id', true),
	// 	];
	// 	$draw = (int)$this->input->get("draw");

	// 	$grns = $this->db->select('grn_master.grn_no,
	// 								grn_master.created_at,
	// 								grn_items.accepted_qty,
	// 								product.product_name,
	// 								product.code,
	// 								u.first_name,
	// 								w1.w_name as warehouse_name')
	// 		->from('grn_master')
	// 		->join('grn_items', 'grn_items.grn_id = grn_master.id', 'left')
	// 		->join('product', 'product.product_id = grn_items.product_id', 'left')
	// 		->join('xin_employees u', 'u.user_id = grn_master.created_by', 'left')
	// 		->join('warehouse w1', 'w1.w_id = grn_master.warehouse_id', 'left');
	// 	if (!empty($filters['product_id'])) {
	// 		$this->db->where('grn_items.product_id', $filters['product_id']);
	// 	}
	// 	if (!empty($filters['warehouse_id'])) {
	// 		$this->db->where('grn_master.warehouse_id', $filters['warehouse_id']);
	// 	}
	// 	$grns = $this->db->order_by('grn_master.id', 'DESC')
	// 		->get();


	// 	$data = [];
	// 	$i = 1;
	// 	foreach ($grns->result() as $grn) {
	// 		$data[] = [
	// 			$i++,
	// 			$grn->product_name . ' (' . $grn->code . ')',
	// 			"In",
	// 			'GRN ' . $grn->grn_no,
	// 			$grn->warehouse_name ?: '--',
	// 			$grn->accepted_qty,
	// 			'',
	// 			$grn->first_name,
	// 			date('d-m-Y H:i', strtotime($grn->created_at))
	// 		];
	// 	}

	// 	$q = $this->db->select('im.*, p.product_name, p.code, w1.w_name as from_wh, w2.w_name as to_wh, u.first_name')
	// 		->from('inventory_movements im')
	// 		->join('product p', 'p.product_id = im.product_id', 'left')
	// 		->join('warehouse w1', 'w1.w_id = im.from_warehouse_id', 'left')
	// 		->join('warehouse w2', 'w2.w_id = im.to_warehouse_id', 'left')
	// 		->join('xin_employees u', 'u.user_id = im.created_by', 'left');
	// 	if (!empty($filters['product_id'])) {
	// 		$this->db->where('im.product_id', $filters['product_id']);
	// 	}
	// 	if (!empty($filters['warehouse_id'])) {
	// 		$this->db->where('im.from_warehouse_id', $filters['warehouse_id']);
	// 		$this->db->where('im.to_warehouse_id', $filters['warehouse_id']);
	// 	}
	// 	$q =  $this->db->order_by('im.id', 'DESC')
	// 		->get();


	// 	foreach ($q->result() as $r) {
	// 		$data[] = [
	// 			$i++,
	// 			$r->product_name . ' (' . $r->code . ')',
	// 			$r->movement_type,
	// 			$r->from_wh ?: '--',
	// 			$r->to_wh ?: '--',
	// 			$r->qty,
	// 			$r->reference,
	// 			$r->first_name,
	// 			date('d-m-Y H:i', strtotime($r->created_at))
	// 		];
	// 	}

	// 	echo json_encode([
	// 		"draw" => $draw,
	// 		"recordsTotal" => $q->num_rows(),
	// 		"recordsFiltered" => $q->num_rows(),
	// 		"data" => $data
	// 	]);
	// 	exit;
	// }
// public function list()
// {
// 	$filters = [
// 		'product_id'   => $this->input->get('product_id', true),
// 		'warehouse_id' => $this->input->get('warehouse_id', true),
// 		'project_id'   => $this->input->get('project_id', true), // ✅ NEW
// 	];

// 	$draw = (int)$this->input->get("draw");

// 	// =========================
// 	// ✅ GRN (UNCHANGED)
// 	// =========================
// 	$grns = $this->db->select('grn_master.grn_no,
// 								grn_master.created_at,
// 								grn_items.accepted_qty,
// 								product.product_name,
// 								product.code,
// 								u.first_name,
// 								w1.w_name as warehouse_name')
// 		->from('grn_master')
// 		->join('grn_items', 'grn_items.grn_id = grn_master.id', 'left')
// 		->join('product', 'product.product_id = grn_items.product_id', 'left')
// 		->join('xin_employees u', 'u.user_id = grn_master.created_by', 'left')
// 		->join('warehouse w1', 'w1.w_id = grn_master.warehouse_id', 'left');

// 	if (!empty($filters['product_id'])) {
// 		$this->db->where('grn_items.product_id', $filters['product_id']);
// 	}

// 	if (!empty($filters['warehouse_id'])) {
// 		$this->db->where('grn_master.warehouse_id', $filters['warehouse_id']);
// 	}

// 	$grns = $this->db->order_by('grn_master.id', 'DESC')->get();

// 	$data = [];
// 	$i = 1;

// 	foreach ($grns->result() as $grn) {
// 		$data[] = [
// 			$i++,
// 			$grn->product_name . ' (' . $grn->code . ')',
// 			"In",
// 			'GRN ' . $grn->grn_no,
// 			$grn->warehouse_name ?: '--',
// 			$grn->accepted_qty,
// 			'',
// 			$grn->first_name,
// 			date('d-m-Y H:i', strtotime($grn->created_at))
// 		];
// 	}

// 	// =========================
// 	// ✅ MOVEMENTS (UPDATED)
// 	// =========================
// 	$q = $this->db->select('
// 			im.*,
// 			p.product_name,
// 			p.code,
// 			w1.w_name as from_wh,
// 			w2.w_name as to_wh,
// 			fp.project_title as from_project,
// 			tp.project_title as to_project,
// 			u.first_name
// 		')
// 		->from('inventory_movements im')
// 		->join('product p', 'p.product_id = im.product_id', 'left')
// 		->join('warehouse w1', 'w1.w_id = im.from_warehouse_id', 'left')
// 		->join('warehouse w2', 'w2.w_id = im.to_warehouse_id', 'left')

// 		// ✅ NEW PROJECT JOINS
// 		->join('projects fp', 'fp.project_id = im.from_project_id', 'left')
// 		->join('projects tp', 'tp.project_id = im.to_project_id', 'left')

// 		->join('xin_employees u', 'u.user_id = im.created_by', 'left');

// 	// ✅ FILTERS
// 	if (!empty($filters['product_id'])) {
// 		$this->db->where('im.product_id', $filters['product_id']);
// 	}

// 	// ✅ WAREHOUSE FILTER (same as old)
// if (!empty($filters['warehouse_id'])) {
//     $this->db->group_start()
//         ->where('im.from_warehouse_id', $filters['warehouse_id'])
//         ->or_where('im.to_warehouse_id', $filters['warehouse_id'])
//     ->group_end();
// }

// // ✅ PROJECT FILTER (same logic)
// if (!empty($filters['project_id'])) {
//     $this->db->group_start()
//         ->where('im.from_project_id', $filters['project_id'])
//         ->or_where('im.to_project_id', $filters['project_id'])
//     ->group_end();
// }

// 	$q = $this->db->order_by('im.id', 'DESC')->get();

// 	foreach ($q->result() as $r) {

// 		// ✅ DECIDE FROM (warehouse OR project)
// 		$from = $r->from_wh ?: ($r->from_project ?: '--');

// 		// ✅ DECIDE TO (warehouse OR project)
// 		$to = $r->to_wh ?: ($r->to_project ?: '--');

// 		$data[] = [
// 			$i++,
// 			$r->product_name . ' (' . $r->code . ')',
// 			$r->movement_type,
// 			$from,
// 			$to,
// 			$r->qty,
// 			$r->reference,
// 			$r->first_name,
// 			date('d-m-Y H:i', strtotime($r->created_at))
// 		];
// 	}

// 	echo json_encode([
// 		"draw" => $draw,
// 		"recordsTotal" => $q->num_rows(),
// 		"recordsFiltered" => $q->num_rows(),
// 		"data" => $data
// 	]);

// 	exit;
// }
public function list()
{
	$filters = [
		'product_id'   => $this->input->get('product_id', true),
		'warehouse_id' => $this->input->get('warehouse_id', true),
		'project_id'   => $this->input->get('project_id', true),
	];

	$draw = (int)$this->input->get("draw");

	$data = [];
	$i = 1;

	// =========================
	// ✅ GRN (SHOW ONLY IF WAREHOUSE FILTER EXISTS)
	// =========================
	if (!empty($filters['warehouse_id'])) {

		$grns = $this->db->select('grn_master.grn_no,
									grn_master.created_at,
									grn_items.accepted_qty,
									product.product_name,
									product.code,
									u.first_name,
									w1.w_name as warehouse_name')
			->from('grn_master')
			->join('grn_items', 'grn_items.grn_id = grn_master.id', 'left')
			->join('product', 'product.product_id = grn_items.product_id', 'left')
			->join('xin_employees u', 'u.user_id = grn_master.created_by', 'left')
			->join('warehouse w1', 'w1.w_id = grn_master.warehouse_id', 'left');

		if (!empty($filters['product_id'])) {
			$this->db->where('grn_items.product_id', $filters['product_id']);
		}

		$this->db->where('grn_master.warehouse_id', $filters['warehouse_id']);

		$grns = $this->db->order_by('grn_master.id', 'DESC')->get();

		foreach ($grns->result() as $grn) {
			$data[] = [
				$i++,
				$grn->product_name . ' (' . $grn->code . ')',
				"In",
				'GRN ' . $grn->grn_no,
				$grn->warehouse_name ?: '--',
				$grn->accepted_qty,
				'',
				$grn->first_name,
				date('d-m-Y H:i', strtotime($grn->created_at))
			];
		}
	}

	// =========================
	// ✅ MOVEMENTS
	// =========================
	$q = $this->db->select('
			im.*,
			p.product_name,
			p.code,
			w1.w_name as from_wh,
			w2.w_name as to_wh,
			fp.project_title as from_project,
			tp.project_title as to_project,
			u.first_name
		')
		->from('inventory_movements im')
		->join('product p', 'p.product_id = im.product_id', 'left')
		->join('warehouse w1', 'w1.w_id = im.from_warehouse_id', 'left')
		->join('warehouse w2', 'w2.w_id = im.to_warehouse_id', 'left')
		->join('projects fp', 'fp.project_id = im.from_project_id', 'left')
		->join('projects tp', 'tp.project_id = im.to_project_id', 'left')
		->join('xin_employees u', 'u.user_id = im.created_by', 'left');

	// PRODUCT FILTER
	if (!empty($filters['product_id'])) {
		$this->db->where('im.product_id', $filters['product_id']);
	}

	// WAREHOUSE FILTER
	if (!empty($filters['warehouse_id'])) {
		$this->db->group_start()
			->where('im.from_warehouse_id', $filters['warehouse_id'])
			->or_where('im.to_warehouse_id', $filters['warehouse_id'])
		->group_end();
	}

	// PROJECT FILTER
	if (!empty($filters['project_id'])) {
		$this->db->group_start()
			->where('im.from_project_id', $filters['project_id'])
			->or_where('im.to_project_id', $filters['project_id'])
		->group_end();
	}

	$q = $this->db->order_by('im.id', 'DESC')->get();

	foreach ($q->result() as $r) {

		$from = $r->from_wh ?: ($r->from_project ?: '--');
		$to   = $r->to_wh ?: ($r->to_project ?: '--');

		$data[] = [
			$i++,
			$r->product_name . ' (' . $r->code . ')',
			$r->movement_type,
			$from,
			$to,
			$r->qty,
			$r->reference,
			$r->first_name,
			date('d-m-Y H:i', strtotime($r->created_at))
		];
	}

	echo json_encode([
		"draw" => $draw,
		"recordsTotal" => count($data),
		"recordsFiltered" => count($data),
		"data" => $data
	]);

	exit;
}
	// public function shift_inventory()
	// {
	// 	if ($this->input->post('add_type') !== 'inventory') return;

	// 	$this->load->library('form_validation');

	// 	$Return = [
	// 		'result' => '',
	// 		'error' => '',
	// 		'csrf_hash' => $this->security->get_csrf_hash()
	// 	];

	// 	$this->form_validation->set_rules('product_id', 'Product', 'required');
	// 	$this->form_validation->set_rules('from_warehouse_id', 'From Warehouse', 'required');
	// 	$this->form_validation->set_rules('to_warehouse_id', 'To Warehouse', 'required');
	// 	$this->form_validation->set_rules('qty', 'Quantity', 'required|numeric|greater_than[0]');

	// 	if ($this->form_validation->run() === FALSE) {
	// 		$Return['error'] = strip_tags(validation_errors());
	// 		return $this->output($Return);
	// 	}

	// 	$data = [
	// 		'product_id'        => $this->input->post('product_id', true),
	// 		'from_warehouse_id' => $this->input->post('from_warehouse_id', true),
	// 		'to_warehouse_id'  => $this->input->post('to_warehouse_id', true),
	// 		'qty'              => $this->input->post('qty', true),
	// 		'movement_type'    => 'transfer',
	// 		'reference'        => $this->input->post('reference', true),
	// 		'remark'           => $this->input->post('remark', true),
	// 		'created_by'       => $this->session->userdata('username')['user_id'],
	// 		'created_at'       => date('Y-m-d H:i:s')
	// 	];

	// 	$this->db->insert('inventory_movements', $data);

	// 	// OPTIONAL: update product stock
	// 	$this->db->set('stock_qty', 'stock_qty - ' . $data['qty'], false)
	// 		->where('product_id', $data['product_id'])
	// 		->update('product');

	// 	$Return['result'] = 'Inventory shifted successfully';
	// 	return $this->output($Return);
	// }
	public function shift_inventory()
{
	if ($this->input->post('add_type') !== 'inventory') return;

	$this->load->library('form_validation');

	$Return = [
		'result' => '',
		'error' => '',
		'csrf_hash' => $this->security->get_csrf_hash()
	];

	$this->form_validation->set_rules('product_id', 'Product', 'required');
	$this->form_validation->set_rules('qty', 'Quantity', 'required|numeric|greater_than[0]');

	if ($this->form_validation->run() === FALSE) {
		$Return['error'] = strip_tags(validation_errors());
		return $this->output($Return);
	}

	$product_id = $this->input->post('product_id', true);
	$qty        = $this->input->post('qty', true);

	$from_warehouse_id = $this->input->post('from_warehouse_id', true);
	$to_warehouse_id   = $this->input->post('to_warehouse_id', true);

	$from_project_id = $this->input->post('from_project_id', true);
	$to_project_id   = $this->input->post('to_project_id', true);

	// ✅ INSERT MOVEMENT (NOW WITH PROJECT SUPPORT)
	$data = [
		'product_id'        => $product_id,
		'from_warehouse_id' => $from_warehouse_id,
		'to_warehouse_id'   => $to_warehouse_id,
		'from_project_id'   => $from_project_id,
		'to_project_id'     => $to_project_id,
		'qty'               => $qty,
		'movement_type'     => 'transfer',
		'reference'         => $this->input->post('reference', true),
		'remark'            => $this->input->post('remark', true),
		'created_by'        => $this->session->userdata('username')['user_id'],
		'created_at'        => date('Y-m-d H:i:s')
	];

	$this->db->insert('inventory_movements', $data);

	// =========================================================
	// ✅ PROJECT LOGIC START (THIS IS YOUR MAIN REQUIREMENT)
	// =========================================================

	// 👉 CASE 1: Warehouse → Project
	if ($to_project_id && !$from_project_id) {

		$this->db->insert('project_inventory', [
			'project_id' => $to_project_id,
			'product_id' => $product_id,
			'stock'      => $qty,
			'used'       => 0,
			'not_used'   => $qty,
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		]);
	}

	// 👉 CASE 2: Project → Warehouse
	if ($from_project_id && !$to_project_id) {

		// get existing project inventory
		$project_item = $this->db->get_where('project_inventory', [
			'project_id' => $from_project_id,
			'product_id' => $product_id
		])->row();

		if ($project_item) {

			$new_not_used = $project_item->not_used - $qty;
			if ($new_not_used < 0) $new_not_used = 0;

			$this->db->where('id', $project_item->id);
			$this->db->update('project_inventory', [
				'not_used'   => $new_not_used,
				'updated_at' => date('Y-m-d H:i:s')
			]);
		}
	}

	// 👉 CASE 3: Project → Project
	if ($from_project_id && $to_project_id) {

		// reduce from source project
		$from_item = $this->db->get_where('project_inventory', [
			'project_id' => $from_project_id,
			'product_id' => $product_id
		])->row();

		if ($from_item) {

			$new_not_used = $from_item->not_used - $qty;
			if ($new_not_used < 0) $new_not_used = 0;

			$this->db->where('id', $from_item->id);
			$this->db->update('project_inventory', [
				'not_used'   => $new_not_used,
				'updated_at' => date('Y-m-d H:i:s')
			]);
		}

		// add to destination project
		$this->db->insert('project_inventory', [
			'project_id' => $to_project_id,
			'product_id' => $product_id,
			'stock'      => $qty,
			'used'       => 0,
			'not_used'   => $qty,
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		]);
	}

	// =========================================================
	// ✅ KEEP YOUR EXISTING WAREHOUSE LOGIC (UNCHANGED)
	// =========================================================

	$this->db->set('stock_qty', 'stock_qty - ' . $qty, false)
		->where('product_id', $product_id)
		->update('product');

	$Return['result'] = 'Inventory shifted successfully';
	return $this->output($Return);
}
}
