<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Warehouse extends MY_Controller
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
		/* =======================
		SESSION CHECK
		======================= */
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		/* =======================
		MODULE ENABLE CHECK
		======================= */
		$system = $this->Xin_model->read_setting_info(1);
		if (empty($system) || !isset($system[0]->module_awards) || $system[0]->module_awards !== 'true') {
			redirect('admin/dashboard');
		}

		/* =======================
		ROLE / PERMISSION CHECK
		======================= */
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (!in_array('14', $role_resources_ids)) {
			redirect('admin/dashboard');
		}

		/* =======================
		PAGE META DATA
		======================= */
		$data = [
			'title'       => $this->lang->line('xin_warehouse') . ' | ' . $this->Xin_model->site_title(),
			'breadcrumbs' => $this->lang->line('xin_warehouse'),
			'path_url'    => 'warehouse'
		];

		/* =======================
		LOAD PAGE DATA
		======================= */
		$data['get_org']       = $this->product_model->get_company();

		/* =======================
		RENDER VIEW
		======================= */
		$data['subview'] = $this->load->view(
			"admin/product/warehouse_list",
			$data,
			TRUE
		);

		$this->load->view('admin/layout/pms/layout_pms', $data);
	}
	public function get_product_detail()
	{
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->uri->segment(4);

		$result = $this->product_model->read_warehouse($id);
		//echo "<pre>";print_r($result);exit;
		echo json_encode($result);
	}
	public function warehouselist()
	{
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		$data['get_warehouse'] = $this->product_model->get_warehouse();

		if (!empty($session)) {
			$this->load->view("admin/product/warehouse_list", $data, TRUE);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		//get_company_awards
		$role_resources_ids = $this->Xin_model->user_role_resource();

		$get_warehouse = $this->product_model->get_warehouse();
		$data = array();

		foreach ($get_warehouse->result() as $r) {
			$default_badge = '';

if ($r->default_w == 1) {
    $default_badge = '<span class="badge badge-success" style="margin-left:5px;">
                        Default
                      </span>';
}
			//edit
			$edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".edit-modal-data"  data-w_id="' . $r->w_id . '"><span class="fa fa-pencil"></span></button></span>';
			$delete = '';

if ($r->default_w != 1) {
	$delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '">
		<button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete"
			data-toggle="modal" data-target=".delete-modal"
			data-record-id="' . $r->w_id . '">
			<span class="fa fa-trash"></span>
		</button>
	</span>';
}
			// $delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->w_id . '"><span class="fa fa-trash"></span></button></span>';
			$view = '<span data-toggle="tooltip" data-placement="top" title="View"><a href="' . site_url() . 'admin/warehouse/detail/' . $r->w_id  . '" class="btn icon-btn btn-xs btn-primary waves-effect waves-light"><span class="fa fa-eye"></span></a></span>';

			$combhr = $edit . $delete . $view . $default_badge;

			$data[] = array(
				$combhr,
				$r->w_name,
				$r->w_address,
				$r->organization,
				$r->w_postal_code,
				$r->w_unit_no

			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $get_warehouse->num_rows(),
			"recordsFiltered" => $get_warehouse->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	public function add_warehouse()
	{
		if ($this->input->post('add_type') == 'warehouse') {

			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('w_name') == '') {
				$Return['error'] = "Warehouse Name Required";
			} else if ($this->input->post('w_address') == '') {
				$Return['error'] = "Warehouse Address Required";
			} else if ($this->input->post('org_id') == '') {
				$Return['error'] = "Organization is Required";
			} else if ($this->input->post('w_postal_code') == '') {
				$Return['error'] = "Warehouse Postal Code Required";
			} else if ($this->input->post('w_uno') == '') {
				$Return['error'] = "Warehouse Unit No Required";
			}

			if ($Return['error'] != '') {
				$this->output($Return);
				exit;
			}
 if ($this->input->post('default_w') == 1) {

            // 🔥 Make all warehouses default_w = 0 first
            // $this->db->where('org_id', $this->input->post('org_id')); // optional but recommended
            $this->db->update('warehouse', ['default_w' => null]);
        }
			$data = array(
				'w_name' => $this->input->post('w_name'),
				'w_address' => $this->input->post('w_address'),
				'w_postal_code' => $this->input->post('w_postal_code'),
				'org_id' =>  $this->input->post('org_id'),
				'w_unit_no' => $this->input->post('w_uno'),
				'created_by' => $_SESSION['username']['user_id'],
				'created_at' => date('Y-m-d h:i:s'),
				'default_w'	=>	$this->input->post('default_w')
			);

			$result = $this->product_model->add_warehouse($data);
			if ($result) {
				$Return['result'] = "Warehouse Added Successful";
			} else {
				$Return['error'] = "Something Went Wrong";
			}
			$this->output($Return);
			exit;
		}
	}
	public function read()
	{
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('w_id');
		$data['get_org'] = $this->product_model->get_company();


		$result = $this->product_model->read_warehouse($id);
		$data = array(
			'org_id' => $result[0]->org_id,
			'w_id' => $result[0]->w_id,
			'w_name' => $result[0]->w_name,
			'w_address' => $result[0]->w_address,
			'w_postal_code' => $result[0]->w_postal_code,
			'w_unit_no' => $result[0]->w_unit_no,
			'get_org' => $this->product_model->get_company(),
			'default_w'	=> $result[0]->default_w
		);
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view('admin/product/dialog_warehouse', $data);
		} else {
			redirect('admin/');
		}
	}
	// public function update()
	// {
	// 	if ($this->input->post('edit_type') == 'warehouse') {
	// 		$id = $_POST['w_id'];

	// 		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
	// 		$Return['csrf_hash'] = $this->security->get_csrf_hash();

	// 		if ($this->input->post('w_name') == '') {
	// 			$Return['error'] = "Warehouse Name Require";
	// 		} else if ($this->input->post('w_address') == '') {
	// 			$Return['error'] = "Warehouse Address Require";
	// 		} else if ($this->input->post('w_postal_code') == '') {
	// 			$Return['error'] = "Warehouse Postal Code";
	// 		} else if ($this->input->post('w_unit_no') == '') {
	// 			$Return['error'] = "Warehouse Unit No";
	// 		}

	// 		if ($Return['error'] != '') {
	// 			$this->output($Return);
	// 			exit;
	// 		}

	// 		$data = array(
	// 			'w_name' => $this->input->post('w_name'),
	// 			'w_address' => $this->input->post('w_address'),
	// 			'w_postal_code' => $this->input->post('w_postal_code'),
	// 			'org_id' => $this->input->post('org_id'),
	// 			'w_unit_no' => $this->input->post('w_unit_no'),
	// 			'modified_by' => $_SESSION['username']['user_id'],
	// 			'modified_at' => date('Y-m-d h:i:s'),
	// 		);
	// 		$result = $this->product_model->update_warehouse($data, $id);

	// 		if ($result) {


	// 			$Return['result'] = "Warehouse Updated Successfully";
	// 		} else {
	// 			$Return['error'] = "Something Went Wrong";
	// 		}
	// 		$this->output($Return);
	// 		exit;
	// 	}
	// }
	public function update()
{
    if ($this->input->post('edit_type') == 'warehouse') {

        $id = $this->input->post('w_id');

        $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
        $Return['csrf_hash'] = $this->security->get_csrf_hash();

        if ($this->input->post('w_name') == '') {
            $Return['error'] = "Warehouse Name Required";
        } else if ($this->input->post('w_address') == '') {
            $Return['error'] = "Warehouse Address Required";
        } else if ($this->input->post('w_postal_code') == '') {
            $Return['error'] = "Warehouse Postal Code Required";
        } else if ($this->input->post('w_unit_no') == '') {
            $Return['error'] = "Warehouse Unit No Required";
        }

        if ($Return['error'] != '') {
            $this->output($Return);
            exit;
        }

        // ✅ CHECK IF DEFAULT IS SELECTED
        $default_w = $this->input->post('default_w') ? 1 : 0;

        if ($default_w == 1) {

            // 🔥 Remove default from all other warehouses
            $this->db->where('w_id !=', $id);
            $this->db->update('warehouse', array('default_w' => null));
        }

        $data = array(
            'w_name'        => $this->input->post('w_name'),
            'w_address'     => $this->input->post('w_address'),
            'w_postal_code' => $this->input->post('w_postal_code'),
            'org_id'        => $this->input->post('org_id'),
            'w_unit_no'     => $this->input->post('w_unit_no'),
            'default_w'     => $default_w,
            'modified_by'   => $_SESSION['username']['user_id'],
            'modified_at'   => date('Y-m-d H:i:s'),
        );

        $result = $this->product_model->update_warehouse($data, $id);

        if ($result) {
            $Return['result'] = "Warehouse Updated Successfully";
        } else {
            $Return['error'] = "Something Went Wrong";
        }

        $this->output($Return);
        exit;
    }
}
	// public function delete()
	// {
	// 	$session = $this->session->userdata('username');
	// 	if (empty($session)) {
	// 		redirect('admin/');
	// 	}
	// 	$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
	// 	$id = $this->uri->segment(4);
	// 	$Return['csrf_hash'] = $this->security->get_csrf_hash();

	// 	$result = $this->product_model->delete_warehouse($id);
	// 	if ($result) {
	// 		$Return['result'] = "Warehouse Deleted Successfully";
	// 	} else {
	// 		$Return['error'] = "Something Went Wrong";
	// 	}
	// 	$this->output($Return);
	// 	// exit;
	// }
public function delete()
{
    $session = $this->session->userdata('username');
    if (empty($session)) redirect('admin/');

    $Return = [
        'result' => '',
        'error' => '',
        'csrf_hash' => $this->security->get_csrf_hash()
    ];

    $warehouseId = $this->uri->segment(4);

    // 1️⃣ Get default warehouse
    $defaultWarehouse = $this->db
        ->select('w_id')
        ->from('warehouse')
        ->where('default_w', 1)
        ->get()
        ->row();

    if (!$defaultWarehouse) {
        $Return['error'] = "Default warehouse not found. Cannot shift inventory.";
        $this->output($Return);
        return;
    }

    $defaultWarehouseId = $defaultWarehouse->w_id;

    // 2️⃣ Get products & quantities to shift
    $shiftData = $this->list($warehouseId, true); // returns array of ['product_id', 'qty']

    // 3️⃣ Shift each product to default warehouse (programmatically)
    foreach ($shiftData as $row) {
        if ($row['qty'] <= 0) continue;

        $this->shift_inventory([
            'product_id' => $row['product_id'],
            'qty' => $row['qty'],
            'from_warehouse_id' => $warehouseId,
            'to_warehouse_id' => $defaultWarehouseId,
            'from_project_id' => null,
            'to_project_id' => null,
            'reference' => 'Warehouse deletion transfer',
            'remark' => 'Shifted before warehouse deletion'
        ]);
    }

    // 4️⃣ Now delete the warehouse (this will definitely run)
    $result = $this->product_model->delete_warehouse($warehouseId);

    if ($result) {
        $Return['result'] = "Warehouse deleted successfully and inventory shifted to default warehouse.";
    } else {
        $Return['error'] = "Something went wrong while deleting warehouse.";
    }

    $this->output($Return);
}
	public function shift_inventory($params = null)
{
    // Use $params if passed (programmatic), else fallback to POST
    $input = $params ?? $this->input->post();

    // Skip if not programmatic and not an AJAX POST inventory shift
    if ($params === null && ($this->input->post('add_type') !== 'inventory')) return;

    $product_id = $input['product_id'] ?? null;
    $qty        = $input['qty'] ?? null;
    $from_warehouse_id = $input['from_warehouse_id'] ?? null;
    $to_warehouse_id   = $input['to_warehouse_id'] ?? null;
    $from_project_id = $input['from_project_id'] ?? null;
    $to_project_id   = $input['to_project_id'] ?? null;
    $reference = $input['reference'] ?? null;
    $remark    = $input['remark'] ?? null;

    // Validation only for AJAX POST
    if ($params === null) {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('product_id', 'Product', 'required');
        $this->form_validation->set_rules('qty', 'Quantity', 'required|numeric|greater_than[0]');
        if ($this->form_validation->run() === FALSE) {
            $Return['error'] = strip_tags(validation_errors());
            return $this->output($Return);
        }
    }

    // Insert inventory movement
    $this->db->insert('inventory_movements', [
        'product_id' => $product_id,
        'from_warehouse_id' => $from_warehouse_id,
        'to_warehouse_id' => $to_warehouse_id,
        'from_project_id' => $from_project_id,
        'to_project_id' => $to_project_id,
        'qty' => $qty,
        'movement_type' => 'transfer',
        'reference' => $reference,
        'remark' => $remark,
        'created_by' => $this->session->userdata('username')['user_id'] ?? 0,
        'created_at' => date('Y-m-d H:i:s')
    ]);

    // Project logic (unchanged)
    if ($to_project_id && !$from_project_id) {
        $this->db->insert('project_inventory', [
            'project_id' => $to_project_id,
            'product_id' => $product_id,
            'stock' => $qty,
            'used' => 0,
            'not_used' => $qty,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    if ($from_project_id && !$to_project_id) {
        $project_item = $this->db->get_where('project_inventory', [
            'project_id' => $from_project_id,
            'product_id' => $product_id
        ])->row();

        if ($project_item) {
            $new_not_used = max($project_item->not_used - $qty, 0);
            $this->db->where('id', $project_item->id)->update([
                'not_used' => $new_not_used,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    if ($from_project_id && $to_project_id) {
        $from_item = $this->db->get_where('project_inventory', [
            'project_id' => $from_project_id,
            'product_id' => $product_id
        ])->row();

        if ($from_item) {
            $new_not_used = max($from_item->not_used - $qty, 0);
            $this->db->where('id', $from_item->id)->update([
                'not_used' => $new_not_used,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }

        $this->db->insert('project_inventory', [
            'project_id' => $to_project_id,
            'product_id' => $product_id,
            'stock' => $qty,
            'used' => 0,
            'not_used' => $qty,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    // Update warehouse stock
    $this->db->set('stock_qty', 'stock_qty - ' . $qty, false)
        ->where('product_id', $product_id)
        ->update('product');

    // ✅ Only return JSON if called via POST (AJAX)
    if ($params === null) {
        $Return['result'] = 'Inventory shifted successfully';
        return $this->output($Return);
    }

    // If called programmatically (from delete), return true silently
    return true;
}
	public function detail($whouse_id)
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$data['title'] = "Warehouse Product List";
		$data['breadcrumbs'] = "Warehouse Product List";
		$data['path_url'] = 'warehouse';

		if (!empty($session)) {

			$data['subview'] = $this->load->view("admin/product/wpreview", $data, TRUE);
			$this->load->view('admin/layout/pms/layout_pms', $data); //page load
		} else {
			redirect('admin/');
		}
	}
	function list_old($whouse_id)
	{
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$grns = $this->db->select('SUM(grn_items.accepted_qty) as total_accepted_qty,
									product.product_name,
									product.code')
			->from('grn_master')
			->where('warehouse_id', $whouse_id)
			->join('grn_items', 'grn_items.grn_id = grn_master.id', 'left')
			->join('product', 'product.product_id = grn_items.product_id', 'left')
			->get();
		$q = $this->db->select('SUM(im.qty) as qty,
									im.movement_type,
									p.product_name,
									p.code,')
			->from('inventory_movements im')
			->where('im.to_warehouse_id', $whouse_id)
			->join('product p', 'p.product_id = im.product_id', 'left')
			->get();

		$data = [];
		$i = 1;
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

		foreach ($q->result() as $r) {
			$data[] = [
				$i++,
				$r->product_name . ' (' . $r->code . ')',
				$r->movement_type,
				$r->from_wh ?: '--',
				$r->to_wh ?: '--',
				$r->qty,
				$r->reference,
				$r->first_name,
				date('d-m-Y H:i', strtotime($r->created_at))
			];
		}


		$list = $this->db->select('grn_tbl.*, product.product_name,  SUM(grn_item_mapping.qty_need) as qty_need1, SUM(grn_item_mapping.qty_rem) as qty_rem')
			->from('grn_tbl')
			// ->join('grn_log','grn_tbl.grn_id = grn_log.grn_id','left')
			->join('grn_item_mapping', 'grn_tbl.grn_id = grn_item_mapping.grn_id', 'left')
			->join('product', 'grn_item_mapping.prd_id = product.product_id', 'left')
			->where('grn_tbl.whouse', $whouse_id)
			->where_not_in('grn_tbl.whouse', 'p')
			->group_by('product.product_id') // Add this line to group by product
			->get();

		$data = array();
		$i = 0;
		foreach ($list->result() as $r) {
			$i++;
			$data[] = array(
				$i,
				$r->product_name,
				$r->qty_need1 - $r->qty_rem,
				$r->qty_rem,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $list->num_rows(),
			"recordsFiltered" => $list->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	// public function list($whouse_id)
	// {
	// 	$draw = (int) $this->input->get("draw");

	// 	/* ===============================
	// 	1. GRN STOCK (IN)
	// 	=============================== */
	// 	$grnStock = $this->db
	// 		->select('
	// 			gi.product_id,
	// 			p.product_name,
	// 			p.code,
	// 			p.sell_p,
	// 			po.price,
	// 			SUM(gi.accepted_qty) as grn_qty
	// 		')
	// 		->from('grn_master gm')
	// 		->join('grn_items gi', 'gi.grn_id = gm.id')
	// 		->join('product p', 'p.product_id = gi.product_id')
	// 		->join('purchase_order_item_mapping po', 'po.product_id = gi.product_id')
	// 		->where('gm.warehouse_id', $whouse_id)
	// 		->group_by('gi.product_id')
	// 		->get()
	// 		->result();

	// 	/* ===============================
	// 	2. INVENTORY MOVEMENTS
	// 	=============================== */
	// 	$movementStock = $this->db
	// 		->select('
	// 			im.product_id,
	// 			SUM(
	// 				CASE
	// 					WHEN im.movement_type = "in" THEN im.qty
	// 					WHEN im.movement_type = "transfer" THEN im.qty
	// 					WHEN im.movement_type = "out" THEN -im.qty
	// 					ELSE 0
	// 				END
	// 			) as movement_qty
	// 		')
	// 		->from('inventory_movements im')
	// 		->where('im.to_warehouse_id', $whouse_id)
	// 		->group_by('im.product_id')
	// 		->get()
	// 		->result();

	// 	/* ===============================
	// 	3. MERGE RESULTS
	// 	=============================== */
	// 	$movementMap = [];
	// 	foreach ($movementStock as $m) {
	// 		$movementMap[$m->product_id] = $m->movement_qty;
	// 	}

	// 	$data = [];
	// 	$i = 1;

	// 	foreach ($grnStock as $row) {
	// 		$movementQty = $movementMap[$row->product_id] ?? 0;

	// 		$totalQty = (float) $row->grn_qty + (float) $movementQty;

	// 		// Prevent negative stock
	// 		if ($totalQty < 0) {
	// 			$totalQty = 0;
	// 		}

	// 		$data[] = [
	// 			$i++,
	// 			$row->product_name,
	// 			$row->code,
	// 			number_format($row->grn_qty, 2),
	// 			number_format($movementQty, 2),
	// 			number_format($totalQty, 2),
	// 			$row->sell_p ? number_format($row->sell_p, 2) : 'N/A',
	// 			$row->price ? number_format($row->price, 2) : 'N/A',
	// 		];
	// 	}

	// 	echo json_encode([
	// 		"draw" => $draw,
	// 		"recordsTotal" => count($data),
	// 		"recordsFiltered" => count($data),
	// 		"data" => $data
	// 	]);
	// 	exit;
	// }
// 	public function list($whouse_id)
// {
//     $draw = intval($this->input->get("draw"));

//     /* ===============================
//        1. GRN STOCK
//     =============================== */
//     $grnStock = $this->db
//         ->select('
//             gi.product_id,
//             p.product_name,
//             p.code,
//             p.sell_p,
//             po.price,
//             SUM(gi.accepted_qty) as grn_qty
//         ')
//         ->from('grn_master gm')
//         ->join('grn_items gi', 'gi.grn_id = gm.id', 'left')
//         ->join('product p', 'p.product_id = gi.product_id', 'left')
//         ->join('purchase_order_item_mapping po', 'po.product_id = gi.product_id', 'left')
//         ->where('gm.warehouse_id', $whouse_id)
//         ->group_by('gi.product_id')
// 		->order_by('gi.product_id', 'DESC')
//         ->get()
//         ->result();

//     /* ===============================
//        2. INVENTORY MOVEMENTS
//     =============================== */
//     $movementStock = $this->db
//         ->select("
//             product_id,
//             SUM(
//                 CASE
//                     WHEN to_warehouse_id = $whouse_id THEN qty
//                     WHEN from_warehouse_id = $whouse_id THEN -qty
//                     ELSE 0
//                 END
//             ) as movement_qty
//         ")
//         ->from('inventory_movements')
//         ->where("(to_warehouse_id = $whouse_id OR from_warehouse_id = $whouse_id)")
//         ->group_by('product_id')
//         ->get()
//         ->result();

//     /* ===============================
//        3. MAP MOVEMENTS
//     =============================== */
//     $movementMap = [];
//     foreach ($movementStock as $m) {
//         $movementMap[$m->product_id] = $m->movement_qty;
//     }

//     /* ===============================
//        4. MERGE + FINAL STOCK
//     =============================== */
//     $data = [];
//     $i = 1;

//     foreach ($grnStock as $row) {

//         $movementQty = $movementMap[$row->product_id] ?? 0;

//         $totalQty = (float)$row->grn_qty + (float)$movementQty;

//         if ($totalQty < 0) {
//             $totalQty = 0;
//         }

//        $data[] = [
//     $i++,
//     $row->product_name ?? null,
//     $row->code ?? null,
//     number_format((float)($row->grn_qty ?? 0), 2),
//     number_format((float)($movementQty ?? 0), 2),
//     number_format((float)($totalQty ?? 0), 2),
//     isset($row->sell_p) ? number_format((float)$row->sell_p, 2) : null,
//     isset($row->price) ? number_format((float)$row->price, 2) : null,
// ];
//     }

//     /* ===============================
//        5. DATATABLE RESPONSE
//     =============================== */
//     echo json_encode([
//         "draw" => $draw,
//         "recordsTotal" => count($data),
//         "recordsFiltered" => count($data),
//         "data" => $data
//     ]);

//     exit; 
// }
// public function list($whouse_id)
// {
//     $draw = intval($this->input->get("draw"));

//     /* =====================================================
//        1️⃣ GRN STOCK
//     ===================================================== */
//     $grnStock = $this->db
//         ->select('
//             gi.product_id,
//             p.product_name,
//             p.code,
//             MAX(p.sell_p) as sell_p,
//             MAX(po.price) as price,
//             SUM(gi.accepted_qty) as grn_qty
//         ')
//         ->from('grn_master gm')
//         ->join('grn_items gi', 'gi.grn_id = gm.id', 'left')
//         ->join('product p', 'p.product_id = gi.product_id', 'left')
//         ->join('purchase_order_item_mapping po', 'po.product_id = gi.product_id', 'left')
//         ->where('gm.warehouse_id', $whouse_id)
//         ->group_by('gi.product_id')
// 		->order_by('gi.product_id', 'DESC')

//         ->get()
//         ->result();

//     /* =====================================================
//        2️⃣ INVENTORY MOVEMENTS (TRANSFER LOGIC CORRECT)
//     ===================================================== */
//     $movementStock = $this->db
//         ->select("
//             product_id,
//             SUM(
//                 CASE
//                     WHEN to_warehouse_id = $whouse_id THEN qty
//                     WHEN from_warehouse_id = $whouse_id THEN -qty
//                     ELSE 0
//                 END
//             ) as movement_qty
//         ")
//         ->from('inventory_movements')
//         ->where("(to_warehouse_id = $whouse_id OR from_warehouse_id = $whouse_id)")
//         ->group_by('product_id')
//         ->get()
//         ->result();

//     /* =====================================================
//        3️⃣ CREATE MOVEMENT MAP
//     ===================================================== */
//     $movementMap = [];
//     foreach ($movementStock as $m) {
//         $movementMap[$m->product_id] = (float)$m->movement_qty;
//     }

//     /* =====================================================
//        4️⃣ CREATE PRODUCT MAP (INCLUDE TRANSFER ONLY ITEMS)
//     ===================================================== */
//     $productMap = [];

//     // Add GRN products
//     foreach ($grnStock as $g) {
//         $productMap[$g->product_id] = [
//             'product_name' => $g->product_name,
//             'code' => $g->code,
//             'sell_p' => $g->sell_p ?? null,
//             'price' => $g->price ?? null,
//             'grn_qty' => (float)$g->grn_qty
//         ];
//     }

//     // Add movement-only products
//     foreach ($movementStock as $m) {

//         if (!isset($productMap[$m->product_id])) {

//             $product = $this->db
//                 ->select('product_name, code, sell_p')
//                 ->from('product')
//                 ->where('product_id', $m->product_id)
//                 ->get()
//                 ->row();

//             $productMap[$m->product_id] = [
//                 'product_name' => $product->product_name ?? null,
//                 'code' => $product->code ?? null,
//                 'sell_p' => $product->sell_p ?? null,
//                 'price' => null,
//                 'grn_qty' => 0
//             ];
//         }
//     }

//     /* =====================================================
//        5️⃣ CALCULATE FINAL STOCK
//     ===================================================== */
//     $data = [];
//     $i = 1;

//     foreach ($productMap as $product_id => $row) {

//         $movementQty = $movementMap[$product_id] ?? 0;

//         $finalStock = (float)$row['grn_qty'] + $movementQty;

//         if ($finalStock < 0) {
//             $finalStock = 0;
//         }

//         $data[] = [
//             $i++,
//             $row['product_name'],
//             $row['code'],
//             number_format((float)$row['grn_qty'], 2),
//             number_format($movementQty, 2),
//             number_format($finalStock, 2),
//             $row['sell_p'] !== null ? number_format((float)$row['sell_p'], 2) : null,
//             $row['price'] !== null ? number_format((float)$row['price'], 2) : null
//         ];
//     }

//     /* =====================================================
//        6️⃣ DATATABLE RESPONSE
//     ===================================================== */
//     echo json_encode([
//         "draw" => $draw,
//         "recordsTotal" => count($data),
//         "recordsFiltered" => count($data),
//         "data" => $data
//     ]);

//     exit;
// }
public function list($whouse_id, $forDelete = false)
{
    $draw = intval($this->input->get("draw"));

    /* =====================================================
       1️⃣ GRN STOCK
    ===================================================== */
    $grnStock = $this->db
        ->select('
            gi.product_id,
            p.product_name,
            p.code,
            MAX(p.sell_p) as sell_p,
            MAX(po.price) as price,
            SUM(gi.accepted_qty) as grn_qty
        ')
        ->from('grn_master gm')
        ->join('grn_items gi', 'gi.grn_id = gm.id', 'left')
        ->join('product p', 'p.product_id = gi.product_id', 'left')
        ->join('purchase_order_item_mapping po', 'po.product_id = gi.product_id', 'left')
        ->where('gm.warehouse_id', $whouse_id)
        ->group_by('gi.product_id')
        ->order_by('gi.product_id', 'DESC')
        ->get()
        ->result();

    /* =====================================================
       2️⃣ INVENTORY MOVEMENTS
    ===================================================== */
    $movementStock = $this->db
        ->select("
            product_id,
            SUM(
                CASE
                    WHEN to_warehouse_id = $whouse_id THEN qty
                    WHEN from_warehouse_id = $whouse_id THEN -qty
                    ELSE 0
                END
            ) as movement_qty
        ")
        ->from('inventory_movements')
        ->where("(to_warehouse_id = $whouse_id OR from_warehouse_id = $whouse_id)")
        ->group_by('product_id')
        ->get()
        ->result();

    /* =====================================================
       3️⃣ CREATE MOVEMENT MAP
    ===================================================== */
    $movementMap = [];
    foreach ($movementStock as $m) {
        $movementMap[$m->product_id] = (float)$m->movement_qty;
    }

    /* =====================================================
       4️⃣ CREATE PRODUCT MAP
    ===================================================== */
    $productMap = [];

    // Add GRN products
    foreach ($grnStock as $g) {
        $productMap[$g->product_id] = [
            'product_name' => $g->product_name,
            'code' => $g->code,
            'sell_p' => $g->sell_p ?? null,
            'price' => $g->price ?? null,
            'grn_qty' => (float)$g->grn_qty
        ];
    }

    // Add movement-only products
    foreach ($movementStock as $m) {

        if (!isset($productMap[$m->product_id])) {

            $product = $this->db
                ->select('product_name, code, sell_p')
                ->from('product')
                ->where('product_id', $m->product_id)
                ->get()
                ->row();

            $productMap[$m->product_id] = [
                'product_name' => $product->product_name ?? null,
                'code' => $product->code ?? null,
                'sell_p' => $product->sell_p ?? null,
                'price' => null,
                'grn_qty' => 0
            ];
        }
    }

    /* =====================================================
       5️⃣ ADD warehouse_stock PRODUCTS
       (for products added with stock but no GRN yet)
    ===================================================== */
    $warehouseStock = $this->db
        ->select('product_id, stock_qty')
        ->from('warehouse_stock')
        ->where('warehouse_id', $whouse_id)
        ->get()
        ->result();

    foreach ($warehouseStock as $ws) {

        if (!isset($productMap[$ws->product_id])) {

            $product = $this->db
                ->select('product_name, code, sell_p')
                ->from('product')
                ->where('product_id', $ws->product_id)
                ->get()
                ->row();

            $productMap[$ws->product_id] = [
                'product_name' => $product->product_name ?? null,
                'code' => $product->code ?? null,
                'sell_p' => $product->sell_p ?? null,
                'price' => null,
                'grn_qty' => (float)$ws->stock_qty
            ];
        }
    }
 $shiftData = [];
    foreach ($productMap as $product_id => $row) {
        $movementQty = $movementMap[$product_id] ?? 0;
        $finalStock = (float)$row['grn_qty'] + $movementQty;
        if ($finalStock < 0) $finalStock = 0;

        $shiftData[] = [
            'product_id' => $product_id,
            'qty' => $finalStock
        ];
    }

    if ($forDelete) {
        return $shiftData; // return for delete
    }
    /* =====================================================
       6️⃣ CALCULATE FINAL STOCK
    ===================================================== */
    $data = [];
    $i = 1;

    foreach ($productMap as $product_id => $row) {

        $movementQty = $movementMap[$product_id] ?? 0;

        $finalStock = (float)$row['grn_qty'] + $movementQty;

        if ($finalStock < 0) {
            $finalStock = 0;
        }

        $data[] = [
            $i++,
            $row['product_name'],
            $row['code'],
            number_format((float)$row['grn_qty'], 2),
            number_format($movementQty, 2),
            number_format($finalStock, 2),
            $row['sell_p'] !== null ? number_format((float)$row['sell_p'], 2) : null,
            $row['price'] !== null ? number_format((float)$row['price'], 2) : null
        ];
    }
// dd($date);
    /* =====================================================
       7️⃣ DATATABLE RESPONSE
    ===================================================== */
    echo json_encode([
        "draw" => $draw,
        "recordsTotal" => count($data),
        "recordsFiltered" => count($data),
        "data" => $data
    ]);

    exit;
}
}
