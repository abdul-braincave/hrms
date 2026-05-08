<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once(APPPATH . 'third_party/dompdf/autoload.inc.php');

use Dompdf\Dompdf;
use Dompdf\Options;

class Purchase extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model("Xin_model");
		$this->load->model("Custom_fields_model");
		$this->load->model("Project_model");
		$this->load->model("Purchase_model");
		$this->load->model("Product_model");
		$this->load->model("Indent_model");

		$this->load->library('Pdf');
		$this->load->helper('string');
	}
	public function output($Return = array())
	{
		/*Set response header*/
		header("Access-Control-Allow-Origin: *");
		header("Content-Type: application/json; charset=UTF-8");
		/*Final JSON response*/
		exit(json_encode($Return));
	}
	/*==========================================================================================
	 PO (Purchase Order) Start
	==========================================================================================*/
	public function index()
	{
		$session = $this->session->userdata('username');
		$data['title'] = 'Purchase Order | ' . $this->Xin_model->site_title();
		// $data['all_warehouse'] = $this->db->get('warehouse')->result();
		// $data['all_countries'] = $this->Xin_model->get_countries();
		// $data['all_packings'] = $this->Xin_model->get_packing_type();
		// $data['get_payment_methods'] = $this->Xin_model->payment_methods();
		// $data['all_customers'] = $this->db->get('xin_employees')->result();

		$data['all_projects'] = $this->Xin_model->get_all_project();
		$data['all_suppliers'] = $this->Xin_model->all_suppliers();
		$data['get_gst'] = $this->Xin_model->get_gst()->result();
		$data['term_condition'] = $this->db->get('xin_term_condition')->result();
		$data['all_products'] = $this->Purchase_model->get_all_products();
		$data['all_rfq'] = $this->db->where('status', 'approved')->get('rfq')->result();
		$data['all_brands'] = $this->Product_model->get_brands()->result();
		$data['all_categories'] = $this->Product_model->get_categories()->result();
		$data['all_item_types'] = $this->Product_model->get_item_types()->result();
		$data['breadcrumbs'] = 'Purchase Order';
		$data['path_url'] = 'purchase_order';
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('2901', $role_resources_ids) || in_array('101', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/purchase/purchase_order_list", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	public function p_order_add()
	{
		
		if ($this->input->post('add_type') !== 'purchase_order') {
			return;
		}
		

		$Return = [
			'result' => '',
			'error' => '',
			'csrf_hash' => $this->security->get_csrf_hash()
		];

		if (empty($this->input->post('supplier_id'))) {
			$Return['error'] = 'Supplier field is missing';
			return $this->output($Return);
		} else if (empty($this->input->post('product_id')[0])) {
			$Return['error'] = 'Product is required';
			return $this->output($Return);
		}
		$poData = [
			'rfq_id'      => $this->input->post('rfq_id'),
			// 'po_no'       => 'PO/' . date('YmdHis'),
			'site_add'    => $this->input->post('s_add'),
			'supplier_id' => $this->input->post('supplier_id'),
			'project_id' => $this->input->post('project_id'),
			'created_by' => $this->session->userdata('username')['user_id'],
			'terms'      => $this->input->post('terms23'),
			'discount'   => $this->input->post('discount'),
			'status'     => 'pending',
			'condition_id'  => $this->input->post('condition'),
			'pay_term' => $this->input->post('bill_terms'),
			'paras' => $this->input->post('para_merged'),
			'scoop' => $this->input->post('scope'),
			'brif' => $this->input->post('bill_notes'),
			'cterms' => $this->input->post('cterms'),
			'subject'  => $this->input->post('subject'),
			'created_at' => date('Y-m-d H:i:s')
		];

		$po_id = $this->Purchase_model->add_order($poData);

		$format = 'AEC/PO/' . date('Y/m/', strtotime(date('Y-m-d H:i:s'))) . $po_id;
		$this->db->where('id', $po_id)->update('purchase_order', ['po_no' => $format]);

		if (!$po_id) {
			$Return['error'] = 'Failed to create Purchase Order';
			return $this->output($Return);
		}

		$products = $this->input->post('product_id');
		$descs    = $this->input->post('desc');
		$remarks = $this->input->post('remark');
		$brand_id  = $this->input->post('brand_id');
		$category_id  = $this->input->post('category_id');
		$item_type_id  = $this->input->post('item_type_id');
		$uoms    = $this->input->post('uom');
		$prices  = $this->input->post('price');
		$qtys    = $this->input->post('qty');
		$gsts    = $this->input->post('gst');

		for ($i = 0; $i < count($products); $i++) {

			if (empty($products[$i])) {
				continue;
			}

			$itemData = [
				'po_id'       => $po_id,
				'product_id'  => $products[$i],
				'description' => $descs[$i] ?? '',
				'qty'         => $qtys[$i] ?? 0,
				'price'       => $prices[$i] ?? 0,
				'uom'         => $uoms[$i] ?? '',
				'brand_id'       => $brand_id[$i] ?? '',
				'item_type_id'   => $item_type_id[$i] ?? '',
				'category_id'    => $category_id[$i] ?? '',
				'remark'      => $remarks[$i] ?? '',
				'gst'         => $gsts[$i] ?? 0,
				'created_at'  => date('Y-m-d H:i:s')
			];
			$this->Purchase_model->add_order_items($itemData);
		}

		$Return['result'] = 'Purchase Order created successfully';
		return $this->output($Return);
	}
	public function get_rfq_po_details()
	{
		if ($this->input->post('is_ajax') != 1) {
			show_error('No direct access allowed');
		}

		$rfq_id = $this->input->post('rfq_id');

		$Return = ['error' => '', 'rfq' => [], 'items' => []];

		/* ================= RFQ MASTER ================= */
		$rfq = $this->db
			->from('rfq')
			->where('id', $rfq_id)
			->get()
			->row();

		if (!$rfq) {
			$Return['error'] = 'RFQ not found';
			$this->output($Return);
			return;
		}

		/* ================= RFQ ITEMS ================= */
		$items = $this->db
			->select('
				rim.product_id,
				rim.description,
				rim.remark,
				rim.qty,
				rim.brand,
				rim.uom,
				IFNULL(rim.price, p.cost_price) AS price
			')
			->from('rfq_item_mapping rim')
			->join('product p', 'p.product_id = rim.product_id', 'left')
			->where('rim.rfq_id', $rfq_id)
			->get()
			->result_array();

		$Return['rfq'] = $rfq;
		$Return['items'] = $items;

		$this->output($Return);
	}
	public function purchase_order_list()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));


		$purchase = $this->db
			->select('purchase_order.*,xin_employees.first_name,projects.project_title,rfq.id as rfq_id,rfq_no')
			->from('purchase_order')
			->join('xin_employees', 'purchase_order.created_by=xin_employees.user_id', 'left')
			->join('projects', 'purchase_order.project_id=projects.project_id', 'left')
			->join('rfq', 'rfq.id=purchase_order.rfq_id', 'left')
			->order_by('purchase_order.id')
			->get();
		$data = array();

		$i = 0;
		foreach ($purchase->result() as $r) {
			$i++;

			// $select = $this->db->select('pr_id as p')->where('purchase_requistion_id ', $r->id)->get('purchase_requistion')->result();
			$edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".edit-modal-data"  data-purchase_order_id="' . $r->id   . '"><span class="fa fa-pencil"></span></button></span>';
			$delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->id   . '"><span class="fa fa-trash"></span></button></span>';
			$download = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_download') . '"><a target="_blank" href="' . site_url() . 'admin/purchase/pdf_create/' . $r->id  . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-download"></span></button></a></span>';
			$view = '<span data-toggle="tooltip" data-placement="top" title="View"><a  href="' . site_url() . 'admin/purchase/view_po/' . $r->id  . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-eye"></span></button></a></span>';
			// $payable = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_payable') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".view-modal-data"  data-purchase_order_id="' . $r->id   . '"><span class="fa fa-arrow-circle-right"></span></button></span>';

			if ($r->status == 'pending') {
				$combhr = $edit . $view . $delete;
			} else if ($r->status == 'approved') {
				$combhr = $edit . $view . $download . $delete;
			}

			$data[] = array(
				$i,
				$combhr,
				$r->po_no,
				isset($r->rfq_no) ? '<a href="' . site_url() . 'admin/purchase/view_rfq/' . $r->rfq_id . '">' .  $r->rfq_no  . '</a>' : 'Unknown',
				$r->project_title,
				$r->first_name,
				$r->status,
				date('d-m-Y', strtotime($r->created_at))

			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $purchase->num_rows(),
			"recordsFiltered" => $purchase->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	public function view_po()
	{
		$session = $this->session->userdata('username');
		if (!$session) {
			redirect('admin/');
		}

		$po_id = (int) $this->uri->segment(4);

		$po = $this->Purchase_model->get_po_master($po_id);
		if (!$po) {
			show_404();
		}

		$items = $this->Purchase_model->get_po_items($po_id);

		// ===== Totals Calculation =====
		$sub_total = 0;
		$gst_total = 0;

		foreach ($items as $item) {
			$line_total = $item->qty * $item->price;
			$sub_total += $line_total;

			// GST per item
			$gst_total += ($line_total * $item->gst) / 100;
		}

		// Discount (percentage)
		$discount_amount = ($sub_total * $po->discount) / 100;

		// Taxable value after discount
		$taxable_amount = $sub_total - $discount_amount;

		// Grand Total
		$grand_total = $taxable_amount + $gst_total;

		$data = [
			'title'       => $this->Xin_model->site_title(),
			'breadcrumbs' => 'Purchase Order View',
			'path_url'    => 'purchase_order',

			'po'          => $po,
			'items'       => $items,

			'sub_total'        => $sub_total,
			'discount'         => $discount_amount,
			'taxable_amount'   => $taxable_amount,
			'gst_total'        => $gst_total,
			'grand_total'      => $grand_total,

			'condition'  => $this->db
				->where('term_id', $po->condition_id)
				->get('xin_term_condition')
				->row(),

			'settings'    => $this->Xin_model->read_company_setting_info(1),
		];

		$data['subview'] = $this->load->view(
			'admin/purchase/purchase_order_view',
			$data,
			TRUE
		);

		$this->load->view('admin/layout/pms/layout_pms', $data);
	}
	public function rej_po()
	{
		$session = $this->session->userdata('username');
		if (!$session) {
			redirect('admin/');
		}

		$id = $this->input->post('purchase_order_id');
		$check = $this->db->update('purchase_order', ['status' => 'rejected', 'status_changed_by' => $_SESSION['username']['user_id'], 'status_changed_date' => date('Y-m-d')], ['id' => $id]);
		if ($check) {
			$Return['result'] = "Purchase Order Rejected";
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
		exit;
	}
	public function con_po()
	{
		$session = $this->session->userdata('username');
		if (!$session) {
			redirect('admin/');
		}

		$id = $this->input->post('purchase_order_id');
		$check = $this->db->update('purchase_order', ['status' => 'approved', 'status_changed_by' => $_SESSION['username']['user_id'], 'status_changed_date' => date('Y-m-d')], ['id' => $id]);
		if ($check) {
			$Return['result'] = "Purchase Order Approved";
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
		exit;
	}
	public function read_order()
	{
		$session = $this->session->userdata('username');
		if (!$session) {
			redirect('admin/');
		}

		$po_id = (int) $this->input->get('purchase_order_id');

		$po = $this->Purchase_model->get_po_master($po_id);
		if (!$po) {
			show_404();
		}

		$items = $this->Purchase_model->get_po_items($po_id);

		$data = [
			'po'             => $po,
			'items'          => $items,
			'all_rfq'        => $this->db->get('rfq')->result(),
			'all_projects'   => $this->db->get('projects')->result(),
			'all_suppliers'  => $this->db->get('xin_suppliers')->result(),
			'get_gst'        => $this->db->get('xin_gst')->result(),
			'terms'          => $this->db->get('xin_payment_term')->result(),
			'term_condition' => $this->db->get('xin_term_condition')->result(),
			'all_products'   => $this->Purchase_model->get_all_products()
		];
		$data['all_brands'] = $this->Product_model->get_brands()->result();
		$data['all_categories'] = $this->Product_model->get_categories()->result();
		$data['all_item_types'] = $this->Product_model->get_item_types()->result();

		$this->load->view('admin/purchase/dialog_purchase_order', $data);
	}
	public function update_order()
	{

		if (!$this->input->is_ajax_request()) {
			show_404();
		}

		$Return = [
			'result' => '',
			'error'  => '',
			'csrf_hash' => $this->security->get_csrf_hash()
		];

		$po_id = $this->input->post('po_id');

		if (!$po_id) {
			$Return['error'] = 'Invalid Purchase Order';
			return $this->output($Return);
		}

		/* ===== UPDATE PO MASTER ===== */
		$poData = [
			'rfq_id'     => $this->input->post('rfq_id'),
			'project_id' => $this->input->post('project_id'),
			'supplier_id' => $this->input->post('supplier_id'),
			'site_add'   => $this->input->post('s_add'),
			'terms'      => $this->input->post('terms23'),
			'discount'   => $this->input->post('discount'),
			'condition_id' => $this->input->post('condition'),
			'brif'  => $this->input->post('brif') ?? null,
			'cterms'  => $this->input->post('terms') ?? null,
			'scoop'  => $this->input->post('scoop') ?? null,
			'pay_term'  => $this->input->post('pay_term') ?? null,
			'subject'  => $this->input->post('subject'),
			'updated_at' => date('Y-m-d H:i:s')
		];

		$this->db->where('id', $po_id)->update('purchase_order', $poData);

		/* ===== RESET ITEMS ===== */
		$this->db->where('po_id', $po_id)->delete('purchase_order_item_mapping');

		$products = $this->input->post('product_id');
		$descs    = $this->input->post('desc');
		$remarks = $this->input->post('remark');
		$brand_id  = $this->input->post('brand_id');
		$item_type_id  = $this->input->post('item_type_id');
		$category_id  = $this->input->post('category_id');
		$uoms    = $this->input->post('uom');
		$prices  = $this->input->post('price');
		$qtys    = $this->input->post('qty');
		$gsts    = $this->input->post('gst');

		for ($i = 0; $i < count($products); $i++) {

			if (empty($products[$i])) continue;

			$itemData = [
				'po_id'       => $po_id,
				'product_id'  => $products[$i],
				'description' => $descs[$i] ?? '',
				'qty'         => $qtys[$i] ?? 0,
				'price'       => $prices[$i] ?? 0,
				'uom'         => $uoms[$i] ?? '',
				'brand_id'       => $brand_id[$i] ?? '',
				'item_type_id'   => $item_type_id[$i] ?? '',
				'category_id'    => $category_id[$i] ?? '',
				'remark'      => $remarks[$i] ?? '',
				'gst'         => $gsts[$i] ?? 0,
				'updated_at'  => date('Y-m-d H:i:s')
			];

			$this->Purchase_model->add_order_items($itemData);
		}

		$Return['result'] = 'Purchase Order updated successfully';
		return $this->output($Return);
	}
	public function delete_order()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		/* Define return | here result is used to return user data and error for error message */
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$id = $this->uri->segment(4);
		$Return['csrf_hash'] = $this->security->get_csrf_hash();
		$result = $this->Purchase_model->delete_order_record($id);
		$this->Purchase_model->delete_order_item_record($id);

		if (isset($id)) {
			$Return['result'] = $this->lang->line('xin_success_purchase_order_deleted');
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
	}


	public function pdf_create()
	{
		$session = $this->session->userdata('username');
		if (!$session) {
			redirect('admin/');
		}

		$po_id = (int) $this->uri->segment(4);

		/* ===== MASTER ===== */
		$po = $this->Purchase_model->get_po_master($po_id);
		if (!$po) {
			show_404();
		}

		/* ===== ITEMS ===== */
		$items = $this->Purchase_model->get_po_items($po_id);

		/* ===== TOTALS ===== */
		$sub_total = 0;
		$gst_total = 0;

		foreach ($items as $item) {
			$line = $item->qty * $item->price;
			$sub_total += $line;
			$gst_total += ($line * $item->gst) / 100;
		}

		$discount_amount = ($sub_total * $po->discount) / 100;
		$taxable_amount  = $sub_total - $discount_amount;
		$grand_total     = $taxable_amount + $gst_total;

		/* ===== SIGNATURE ===== */
		$signature_base64 = '';
		if (!empty($po->signature)) {
			$path = FCPATH . 'uploads/document/signature/' . $po->signature;
			if (file_exists($path)) {
				$signature_base64 = base64_encode(file_get_contents($path));
			}
		}

		/* ===== TERMS ===== */
		$condition = null;
		if (!empty($po->condition_id)) {
			$condition = $this->db
				->where('term_id', $po->condition_id)
				->get('xin_term_condition')
				->row();
		}

		/* ===== DATA FOR VIEW ===== */
		$data = [
			'po'            => $po,
			'items'         => $items,
			'sub_total'     => $sub_total,
			'discount'      => $discount_amount,
			'gst_total'     => $gst_total,
			'grand_total'   => $grand_total,
			'condition'     => $condition,
			'signature'     => $signature_base64,
			'taxable_amount'  => $taxable_amount,
			'settings'      => $this->Xin_model->read_company_setting_info(1),
			'setting_info'      => $this->Xin_model->read_setting_info(1),
			'c_email' => $company->email ?? '',
		];
		/* ===== LOAD HTML ===== */
		$html = $this->load->view(
			'admin/purchase/get_purchase_receipt',
			$data,
			true
		);

		/* ===== DOMPDF ===== */
		$options = new Options();
		$options->set('isHtml5ParserEnabled', true);
		$options->set('isRemoteEnabled', true);

		$dompdf = new Dompdf($options);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();

		/* ===== INLINE VIEW (NO AUTO DOWNLOAD) ===== */
		$dompdf->stream(
			'Purchase_Order_' . $po->po_no . '.pdf',
			['Attachment' => false]
		);
	}
	/*==========================================================================================
	 PO (Purchase Order) End
	==========================================================================================*/
	/*==========================================================================================
	 GRN Start
	==========================================================================================*/
	public function get_po_items()
	{
		$po_id = $this->input->post('po_id');
		$data = $this->Purchase_model->get_po_items($po_id);
		echo json_encode($data);
	}
	public function grn_add()
	{
		if ($this->input->post('add_type') != 'add_grn') {
			return;
		}
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		$grnData = [
			'po_id' => $this->input->post('po_id'),
			'received_date' => $this->input->post('received_date'),
			'warehouse_id' => $this->input->post('warehouse_id'),
			'status' => 'completed',
			'created_by' => $this->session->userdata('username')['user_id']
		];

		$this->db->insert('grn_master', $grnData);
		$grn_id = $this->db->insert_id();
		$this->db->update('grn_master', ['grn_no' => "AEC/GRN/" . date('Y/m') . "/" . $grn_id], ['id' => $grn_id]);

		foreach ($this->input->post('product_id') as $i => $pid) {
			$this->db->insert('grn_items', [
				'grn_id' => $grn_id,
				'product_id' => $pid,
				'ordered_qty' => $this->input->post('ordered_qty')[$i],
				'received_qty' => $this->input->post('received_qty')[$i],
				'accepted_qty' => $this->input->post('accepted_qty')[$i],
				'rejected_qty' => $this->input->post('rejected_qty')[$i],
				'remark' => $this->input->post('remark')[$i]
			]);
		}

		$Return['result'] = 'GRN created successfully';
		return $this->output($Return);
	}
	public function grn_list()
	{
		$session = $this->session->userdata('username');

		$data['title'] = 'GRN | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = 'GRN';
		$data['path_url'] = 'grn_list';
		if (!empty($session)) {
			$this->load->view("admin/grn/grn_list", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));


		$grn = $this->db->select('grn_master.*,purchase_order.po_no,purchase_order.supplier_id,purchase_order.project_id,xin_suppliers.supplier_name,xin_suppliers.supplier_number,xin_projects.title')
			->from('grn_master')
			->join('purchase_order', 'grn_master.po_id=purchase_order.id', 'left')
			->join('xin_suppliers', 'purchase_order.supplier_id=xin_suppliers.supplier_id', 'left')
			->join('xin_projects', 'purchase_order.project_id=xin_projects.project_id', 'left')
			->get();

		$data = array();

		foreach ($grn->result() as $r) {
			$view = '<span data-toggle="tooltip" data-placement="top" title="View"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".edit-modal-data"  data-grn_id="' . $r->id  . '"><span class="fa fa-eye"></span></button></span>';
			$delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->id   . '"><span class="fa fa-trash"></span></button></span>';
			$edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".edit-modal-data"  data-grn_id="' . $r->id  . '"><span class="fa fa-pencil"></span></button></span>';
			$download = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_download') . '"><a href="' . site_url() . 'admin/purchase/grn_pdf/' . $r->id . '" target="_blank"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-download"></span></button></a></span>';

			$combhr = '<div class="btn-group">' . $view . $delete . $edit . $download . '</div>';

			$data[] = array(
				$combhr,
				$r->grn_no,
				$r->po_no ?? 'N/A',
				$r->supplier_name . ' (' . $r->supplier_number . ')' ?? 'N/A',
				$r->title ?? 'N/A',
				date('Y-m-d', strtotime($r->created_at)),
			);
		}
		$output = array(
			"draw" => $draw,
			"recordsTotal" => $grn->num_rows(),
			"recordsFiltered" => $grn->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	public function grn_delete()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		/* Define return | here result is used to return user data and error for error message */
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$id = $this->uri->segment(4);
		$Return['csrf_hash'] = $this->security->get_csrf_hash();
		$this->db->delete('grn_master', ['id' => $id]);
		$this->db->delete('grn_items', ['grn_id' => $id]);

		if (isset($id)) {
			$Return['result'] = "GRN Deleted Successfully";
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
	}
	public function grn_view()
	{
		$session = $this->session->userdata('username');
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = 'GRN | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = 'GRN';
		$data['path_url'] = 'grn_list';
		$data['po_list'] = $this->db->where('status', 'approved')->get('purchase_order')->result();
		$data['warehouse_list'] = $this->db->get('warehouse')->result();

		$data['subview'] = $this->load->view("admin/grn/grn_list", $data, TRUE);
		$this->load->view('admin/layout/pms/layout_pms', $data);
	}
	public function read_grn()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
		}

		$session = $this->session->userdata('username');
		if (!$session) {
			redirect('admin/');
		}

		$grn_id = (int) $this->input->get('grn_id');

		/* ===== GRN MASTER ===== */
		$grn = $this->db->select('gm.*, po.po_no, po.id as po_id, w.w_name')
			->from('grn_master gm')
			->join('purchase_order po', 'po.id = gm.po_id')
			->join('warehouse w', 'w.w_id = gm.warehouse_id', 'left')
			->where('gm.id', $grn_id)
			->get()
			->row();

		if (!$grn) {
			show_404();
		}

		/* ===== GRN ITEMS ===== */
		$items = $this->db->select('
            gi.*,
            p.product_name
        ')
			->from('grn_items gi')
			->join('product p', 'p.product_id = gi.product_id')
			->where('gi.grn_id', $grn_id)
			->get()
			->result();

		$data = [
			'grn'        => $grn,
			'items'      => $items,
			'warehouse'  => $this->db->get('warehouse')->result(),
		];

		$this->load->view('admin/grn/dialog_grn', $data);
	}
	public function grn_update()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
		}

		if ($this->input->post('edit_type') !== 'edit_grn') {
			show_404();
		}

		$Return = [
			'result' => '',
			'error'  => '',
			'csrf_hash' => $this->security->get_csrf_hash()
		];

		$grn_id = (int) $this->input->post('grn_id');

		if (!$grn_id) {
			$Return['error'] = 'Invalid GRN';
			return $this->output($Return);
		}

		/* ===============================
		UPDATE GRN MASTER
		=============================== */
		$this->db->where('id', $grn_id)->update('grn_master', [
			'received_date' => $this->input->post('received_date'),
			'warehouse_id'  => $this->input->post('warehouse_id'),
			'updated_at'    => date('Y-m-d H:i:s')
		]);

		/* ===============================
		UPDATE GRN ITEMS
		=============================== */
		$received  = $this->input->post('received_qty');
		$accepted  = $this->input->post('accepted_qty');
		$rejected  = $this->input->post('rejected_qty');
		$remarks   = $this->input->post('remark');

		$items = $this->db
			->where('grn_id', $grn_id)
			->get('grn_items')
			->result();

		foreach ($items as $i => $item) {

			$r_qty = (int) ($received[$i] ?? 0);
			$a_qty = (int) ($accepted[$i] ?? 0);
			$rej_qty = (int) ($rejected[$i] ?? 0);

			/* ===== VALIDATION ===== */
			if ($r_qty > $item->ordered_qty) {
				$Return['error'] = 'Received quantity cannot exceed ordered quantity';
				return $this->output($Return);
			}

			if ($a_qty > $r_qty) {
				$Return['error'] = 'Accepted quantity cannot exceed received quantity';
				return $this->output($Return);
			}

			if ($rej_qty > $r_qty) {
				$Return['error'] = 'Rejected quantity cannot exceed received quantity';
				return $this->output($Return);
			}

			$this->db->where('id', $item->id)->update('grn_items', [
				'received_qty' => $r_qty,
				'accepted_qty' => $a_qty,
				'rejected_qty' => $rej_qty,
				'remark'       => $remarks[$i] ?? '',
			]);
		}

		/* ===============================
		OPTIONAL: UPDATE GRN STATUS
		=============================== */
		$this->db->where('id', $grn_id)->update('grn_master', [
			'status' => 'completed'
		]);

		$Return['result'] = 'GRN updated successfully';
		return $this->output($Return);
	}
	public function grn_pdf($grn_id)
	{
		$session = $this->session->userdata('username');
		if (!$session) {
			redirect('admin/');
		}

		/* ===============================
		FETCH GRN MASTER
		=============================== */
		$grn = $this->db
			->select('gm.*, po.po_no, s.supplier_name, s.address as supplier_address, w.w_name')
			->from('grn_master gm')
			->join('purchase_order po', 'po.id = gm.po_id')
			->join('xin_suppliers s', 's.supplier_id = po.supplier_id')
			->join('warehouse w', 'w.w_id = gm.warehouse_id', 'left')
			->where('gm.id', $grn_id)
			->get()
			->row();

		if (!$grn) {
			show_404();
		}

		/* ===============================
		FETCH GRN ITEMS
		=============================== */
		$items = $this->db
			->select('gi.*, p.product_name, p.std_uom')
			->from('grn_items gi')
			->join('product p', 'p.product_id = gi.product_id')
			->where('gi.grn_id', $grn_id)
			->get()
			->result();

		/* ===============================
		COMPANY SETTINGS
		=============================== */
		$settings = $this->Xin_model->read_company_setting_info(1);

		$data = [
			'grn'      => $grn,
			'items'    => $items,
			'settings' => $settings
			
		];

		$data['created_by'] = $this->db
			->where('user_id', $grn->created_by)
			->get('xin_employees')
			->row();
		$html = $this->load->view('admin/grn/grn_pdf', $data, true);

		$options = new Options();
		$options->set('isHtml5ParserEnabled', true);
		$options->set('isRemoteEnabled', true);

		$dompdf = new Dompdf($options);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'landscape');
		$dompdf->render();

		// INLINE VIEW (not download)
		$dompdf->stream(
			'GRN_' . $grn->grn_no . '.pdf',
			['Attachment' => false]
		);
	}

	/*==========================================================================================
	 GRN END
	==========================================================================================*/
	/*==========================================================================================
	 PR (Purchase Requisition) Start
	==========================================================================================*/
	public function purchase_requistion()
	{
		$session = $this->session->userdata('username');
		$data['title'] = 'Purchase Requisition | ' . $this->Xin_model->site_title();
		$data['all_projects'] = $this->Xin_model->get_all_project();
		$data['all_indent'] =  $this->Indent_model->get_approved_indents();
		$data['all_products'] = $this->Purchase_model->get_all_products();
		$data['all_brands'] = $this->Product_model->get_brands()->result();
		$data['all_categories'] = $this->Product_model->get_categories()->result();
		$data['all_item_types'] = $this->Product_model->get_item_types()->result();
		$data['all_saleorder'] = $this->db->where('status', 'accepted')->get('saleorder')->result();
		$data['breadcrumbs'] = 'Purchase Requisition';
		$data['path_url'] = 'purchase_requistion';
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (in_array('2901', $role_resources_ids) || in_array('8001', $role_resources_ids) || in_array('101', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/purchase/purchase_requistion_list", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	public function purchase_requistion_list()
	{
		$session = $this->session->userdata('username');
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$data['all_projects'] = $this->Xin_model->get_all_project();
		// $data['all_customers'] = $this->db->get('xin_employees')->result();

		if (!empty($session)) {
			$this->load->view("admin/purchase/purchase_requistion_list", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));


		$purchase = $this->db->select('pr.*,xin_employees.first_name,xin_employees.last_name,p.project_title,pr.status as pstatus')
			->join('xin_employees', 'pr.created_by=xin_employees.user_id')
			->join('projects p', 'p.project_id=pr.project_id', 'left')
			->get('purchase_requistion pr');
		$data = array();


		$i = 0;
		foreach ($purchase->result() as $r) {
			$i++;
			// $invoice = '<span data-toggle="tooltip" data-placement="top" title="Download"><a href="' . site_url() . 'admin/purchase/preq_invoice_pdf/' . $r->purchase_requistion_id  . '" target="_blank"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-download"></span></button></a></span>';
			$view = '<div class="d-flex "><span data-toggle="tooltip" data-placement="top" title="View"><a href="' . site_url() . 'admin/purchase/view_pr/' . $r->purchase_requistion_id  . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-eye"></span></button></a></span>';
			// $edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".edit-modal-data"  data-purchase_requistion_id="' . $r->purchase_requistion_id  . '"><span class="fa fa-pencil"></span></button></span>';
			$delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->purchase_requistion_id  . '"><span class="fa fa-trash"></span></button></span></div>';
			// $conf = '<span data-toggle="tooltip" data-placement="top" title="Confirm"><button type="button" class="btn icon-btn btn-xs btn-primary waves-effect waves-light confirms1" data-toggle="modal" data-target=".view-modal-data" data-purchase_requistion_id="' . $r->purchase_requistion_id . '">Confirm</button></span>';
			$invoice = '
				<span data-toggle="tooltip" title="Download PR">
					<a href="' . site_url('admin/purchase/pr_invoice_pdf/' . $r->purchase_requistion_id) . '" target="_blank">
						<button class="btn btn-xs btn-default">
							<i class="fa fa-download"></i>
						</button>
					</a>
				</span>';


			$combhr = $view . $delete . $invoice;

			$data[] = array(
				$i,
				$combhr,
				$r->pr_id,
				$r->project_title,
				$r->purchase,
				$r->first_name . " " . $r->last_name,
				date('d-m-Y', strtotime($r->created_datetime)),
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $purchase->num_rows(),
			"recordsFiltered" => $purchase->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	public function add_purchase_requistion()
	{
		// dd($this->input->post());
		$session = $this->session->userdata('username');

		if ($this->input->post('add_type') == 'purchase_requistion') {
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if (count($this->input->post('product_id')) === 0) {
				$Return['error'] = "Add Items";
			}

			if ($Return['error'] != '') {
				$this->output($Return);
				exit;
			}

			$role_resources_ids = $this->Xin_model->user_role_resource();

			$data = array(
				'project_id' => $this->input->post('project_id') ?? null,
				'indent_id' => $this->input->post('indent_id') ?? null,
				'saleorder_id' => $this->input->post('saleorder_id') ?? null,
				'purchase' => $this->input->post('pp') ?? null,
				'site_address' => $this->input->post('s_address') ?? null,
				'location' => $this->input->post('location') ?? null,
				'created_by' => $_SESSION['username']['user_id'],
				'created_datetime' => date('Y-m-d h:i:s'),
				'status' => "Waiting for Confirmation"
			);
			$result = $this->Purchase_model->add($data);
			$format = "AEC/PR/" . date('Y/m') . '/' . $result;
			$this->db->update('purchase_requistion', ['pr_id' => $format], ['purchase_requistion_id' => $result]);

			if ($result) {
				if (count($this->input->post('product_id')) > 0) {
					$k = 1;
					for ($i = 0; $i < count($this->input->post('product_id')); $i++) {
						$data_opt = array(
							'purchase_requistion_id' => $result,
							'product_id' => $this->input->post('product_id')[$i] ?? null,
							'qty' => $this->input->post('qty')[$i] ?? null,
							'remark' => $this->input->post('remark')[$i] ?? null,
							'description' => $this->input->post('desc')[$i] ?? null,
							'brand_id' => $this->input->post('brand_id')[$i] ?? null,
							'category_id' => $this->input->post('category_id')[$i] ?? null,
							'item_type_id' => $this->input->post('item_type_id')[$i] ?? null,
							'uom' => $this->input->post('uom')[$i] ?? null,
						);
						$k++;
						$this->Purchase_model->add_items($data_opt);
					}
				}
				$Return['result'] = $this->lang->line('xin_success_purchase_requistion_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	public function view_pr($id)
	{
		$session = $this->session->userdata('username');

		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (empty($session)) {
			redirect('admin/');
		}
		$result = $this->Purchase_model->get_preq_inv_data($id);
		if (isset($result[0]->apr_by)) {
			$res = $this->db->select('first_name,last_name,signature')->from('xin_employees')->where('user_id', $result[0]->apr_by)->get()->result();
		}
		// dd($result);
		$data['title'] =  'PR | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] =  'Purchase Requsition View';
		$data['path_url'] =  'pr_view';
		$data['pr'] =  $this->db->select('*')
			->from('purchase_requistion')
			->where('purchase_requistion_id', $id)
			->get()
			->result();
		$data['pr_items'] =  $this->db->select('purchase_requistion_item_mapping.*, product.product_name, product.description, product.size, product.std_uom, product.cost_price')
			->from('purchase_requistion_item_mapping')
			->join('product', 'purchase_requistion_item_mapping.product_id=product.product_id')
			->where('purchase_requistion_item_mapping.purchase_requistion_id', $id)
			->get()
			->result();
		$data['all_projects'] = $this->Xin_model->get_all_project();
		$data['all_indent'] =  $this->Indent_model->get_indent();
		$data['all_products'] = $this->Purchase_model->get_all_products();
		$data['all_brands'] = $this->Product_model->get_brands()->result();
		$data['all_categories'] = $this->Product_model->get_categories()->result();
		$data['all_item_types'] = $this->Product_model->get_item_types()->result();
		$data['created_by'] = $this->Xin_model->read_user_info($result[0]->created_by);
		$data['all_suppliers'] = $this->db->get('xin_suppliers')->result();
		// dd($data);
		if (!empty($session)) {
			$data['subview'] = $this->load->view("admin/purchase/purchase_req_view", $data, TRUE);

			$this->load->view('admin/layout/pms/layout_pms', $data); //page load
		} else {
			redirect('admin/');
		}
	}
	public function pr_invoice_pdf($id)
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		/* ================= COMPANY INFO ================= */
		$company = $this->db
			->get_where('xin_company_info', ['company_info_id' => 1])
			->row();
		// dd($company);
		/* ================= PR HEADER ================= */
		$pr = $this->db
			->from('purchase_requistion pr')
			->join('projects p', 'p.project_id = pr.project_id', 'left')
			->join('xin_employees e', 'e.user_id = pr.created_by', 'left')
			->where('pr.purchase_requistion_id', $id)
			->get()
			->row();

		if (!$pr) {
			show_error('Purchase Requisition not found');
			return;
		}
		if ($pr->indent_id) {
			$indent = $this->db
				->select('indent_no,created_datetime')
				->from('indent')
				->where('id', $pr->indent_id)
				->get()
				->row();
			$pr->indent_no = $indent->indent_no ?? '';
		} else if ($pr->saleorder_id) {
			$saleorder = $this->db
				->select('saleorder_no,created_datetime')
				->from('saleorder')
				->where('saleorder_id', $pr->saleorder_id)
				->get()
				->row();
			$pr->saleorder_no = $saleorder->saleorder_no ?? '';
		}
		/* ================= PR ITEMS ================= */

		$rfqs = $this->db
			->select('rfq.*, xs.supplier_name')
			->from('rfq_reference rfq')
			->join('xin_suppliers xs', 'xs.supplier_id = rfq.supplier_id', 'left')
			->where('rfq.pr_id', $id)
			->where('rfq.status', 'approved')
			->get()
			->result();

		$rfqIds = array_column($rfqs, 'id');

		$products = !empty($rfqIds)
			? $this->db
			->select('rfq_reference_product.*, product.product_name')
			->from('rfq_reference_product')
			->join('product', 'product.product_id = rfq_reference_product.product_id', 'left')
			->where_in('rfq_id', $rfqIds)
			->get()
			->result()
			: [];

		$productMap = [];

		foreach ($products as $p) {
			$productMap[$p->rfq_id][] = $p;
		}

		foreach ($rfqs as $rfq) {
			$rfq->rfp = $productMap[$rfq->id] ?? [];
		}
		/* ================= SIGNATURE ================= */
		$created_signature = $this->db
			->select('signature')
			->get_where('xin_employees', ['user_id' => $pr->created_by])
			->row()->signature ?? null;


		// Verified By (Level-0 / Verification)
		$data['verified_by_name'] = null;
		$data['verified_signature'] = null;

		if (!empty($pr->verify_by)) {
			$verify_user = $this->db->get_where('users', ['id' => $pr->verify_by])->row();
			$data['verified_by_name'] = $verify_user->first_name ?? '-';

			$data['verified_signature'] = $this->db->select('signature')
				->get_where('xin_employees', ['user_id' => $pr->verify_by])
				->row()->signature ?? null;
		}

		// $verified_signature = $this->db
		// 	->select('signature')
		// 	->get_where('xin_employees', ['user_id' => $pr->verified_signature])
		// 	->row()->signature ?? null;
		// $level1_signature = $this->db
		// 	->select('signature')
		// 	->get_where('xin_employees', ['user_id' => $pr->level1_signature])
		// 	->row()->signature ?? null;
		// $final_signature = $this->db
		// 	->select('signature')
		// 	->get_where('xin_employees', ['user_id' => $pr->final_signature])
		// 	->row()->signature ?? null;
		/* ================= VIEW DATA ================= */
		$data = [
			'pr' => $pr,
			'rfqs' => $rfqs,
			// company
			'c_name' => $company->company_name ?? '',
			'c_logo' => $company->logo ?? '',
			'c_address1' => $company->address_1 ?? '',
			'c_address2' => $company->address_2 ?? '',
			'c_city' => $company->city ?? '',
			'c_state' => $company->state ?? '',
			'c_zipcode' => $company->zipcode ?? '',
			'c_email' => $company->email ?? '',
			'c_number' => $company->phone ?? '',

			'created_signature' => $created_signature,
			// 'verified_signature' => $verified_signature,
			// 'level1_signature' => $level1_signature,
			// 'final_signature' => $final_signature,
		];

		/* ================= LOAD HTML ================= */
		$html = $this->load->view(
			'admin/purchase/purchase_requistion_pdf',
			$data,
			true
		);

		/* ================= DOMPDF ================= */
		$options = new \Dompdf\Options();
		$options->set('isHtml5ParserEnabled', true);
		$options->set('isRemoteEnabled', true);

		$dompdf = new \Dompdf\Dompdf($options);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();

		$dompdf->stream(
			"PR_{$pr->pr_id}.pdf",
			["Attachment" => false]
		);
	}
	public function pr_by_indent($indent_id = null)
	{
		// Validate numeric
		if (!ctype_digit((string) $indent_id)) {
			show_error('Invalid Indent ID', 400);
			return;
		}
		$session = $this->session->userdata('username');

		if (empty($session)) {
			redirect('admin/');
			return;
		}
		$indent_id = (int) $indent_id;
		$data['all_products'] = $this->Purchase_model->get_all_products();
		$data['all_projects'] = $this->Xin_model->get_all_project();
		$data['indent'] = $this->Indent_model->get_indent_by_id($indent_id);
		$data['items']  = $this->Indent_model->get_indent_items($indent_id);
		$data['all_brands'] = $this->Product_model->get_brands()->result();
		$data['all_categories'] = $this->Product_model->get_categories()->result();
		$data['all_item_types'] = $this->Product_model->get_item_types()->result();
		if (!$data['indent']) {
			show_error('Indent not found', 404);
			return;
		}

		$this->load->view("admin/purchase/dialog_pr_by_indent", $data);
	}
	public function pr_by_saleorder($saleorder_id = null)
	{
		// Validate numeric
		if (!ctype_digit((string) $saleorder_id)) {
			show_error('Invalid Sale Order ID', 400);
			return;
		}
		$session = $this->session->userdata('username');

		if (empty($session)) {
			redirect('admin/');
			return;
		}
		$saleorder_id = (int) $saleorder_id;

		$data['saleorder'] = $this->db
			->select('saleorder.project_s_add, saleorders.task_projectid')
			->where('saleorder_id', $saleorder_id)
			->join('saleorders', 'saleorder.saleorder_no = saleorders.saleorder_number', 'left')
			->get('saleorder')
			->row();
		if (!$data['saleorder']) {
			show_error('Sale Order not found', 404);
			return;
		}
		$data['saleorder_items'] = $this->db
			->select('saleorder_items.*, product.product_name, product.description')
			->where('saleorder_id', $saleorder_id)
			->join('product', 'saleorder_items.product_id=product.product_id', 'left')
			->get('saleorder_items')
			->result();
		echo json_encode($data);
		return;


		$data['all_products'] = $this->Purchase_model->get_all_products();
		$data['all_projects'] = $this->Xin_model->get_all_project();
		$data['indent'] = $this->Indent_model->get_indent_by_id($saleorder_id);
		$data['items']  = $this->Indent_model->get_indent_items($saleorder_id);
		if (!$data['indent']) {
			show_error('Sale Order not found', 404);
			return;
		}

		$this->load->view("admin/purchase/dialog_pr_by_indent", $data);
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
		$result = $this->Purchase_model->delete_record($id);
		$this->Purchase_model->delete_item_record($id);

		if (isset($id)) {
			$Return['result'] = $this->lang->line('xin_success_purchase_requistion_deleted');
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
	}
	public function add_rfq_reference()
	{
		$post = $this->input->post();

		$Return = [
			'result' => '',
			'error' => '',
			'csrf_hash' => $this->security->get_csrf_hash()
		];

		/* ================= VALIDATION ================= */

		if (empty($post['rfq_vendor'])) {
			$Return['error'] = 'Vendor is required';
			return $this->output($Return);
		}

		if (empty($post['items']) || !is_array($post['items'])) {
			$Return['error'] = 'Select at least one product';
			return $this->output($Return);
		}

		/* ================= RFQ HEADER ================= */

		$header = [
			'supplier_id' => $post['rfq_vendor'],
			'pr_id'       => $post['rfq_pr_id'],
			'project_id'  => $post['rfq_project_id'],
			'location'    => $post['rfq_location'],
			'purpose'     => $post['rfq_purpose'],
			'site_address' => $post['rfq_site_address'],
			'created_by'  => $_SESSION['username']['user_id'],
			'status'      => 'pending'
		];

		$rfq_id = $post['rfq_id'] ?? null;

		if ($rfq_id) {
			// UPDATE
			$this->db->where('id', $rfq_id)->update('rfq_reference', $header);
			$this->db->where('rfq_id', $rfq_id)->delete('rfq_reference_product');
		} else {
			// INSERT
			$this->db->insert('rfq_reference', $header);
			$rfq_id = $this->db->insert_id();

			$format = "AEC/PR/RFQ" . date('Y/m') . '/' . $rfq_id;
			$this->db->update('rfq_reference', ['rfq_no' => $format], ['id' => $rfq_id]);
		}

		/* ================= RFQ PRODUCTS ================= */

		foreach ($post['items'] as $item) {

			// Skip unchecked rows
			if (!isset($item['include']) || $item['include'] != 1) {
				continue;
			}

			$this->db->insert('rfq_reference_product', [
				'rfq_id'        => $rfq_id,
				'product_id'    => $item['product_id'],
				'category_id'   => $item['category_id'] ?? null,
				'item_type_id'  => $item['item_type_id'] ?? null,
				'brand_id'      => $item['brand_id'] ?? null,
				'qty'           => $item['qty'] ?? 0,
				'uom'           => $item['uom'] ?? null,
				'price'         => $item['price'] ?? 0,
				'description'   => $item['description'] ?? null,
				'remark'        => $item['remark'] ?? null,
			]);
		}

		$Return['result'] = 'RFQ reference added successfully';
		return $this->output($Return);
	}
	public function rfq_reference_list($pr_id)
	{
		$draw   = intval($this->input->get("draw"));
		$start  = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$rfqs = $this->db
			->select('r.*, s.supplier_name')
			->join('xin_suppliers s', 's.supplier_id = r.supplier_id', 'left')
			->where('r.pr_id', $pr_id)
			->order_by('r.id', 'DESC')
			->get('rfq_reference r');

		$data = [];
		$i = 0;

		foreach ($rfqs->result() as $r) {
			$i++;
			$invoice = '<span data-toggle="tooltip" data-placement="top" title="Download"><a href="' . site_url() . 'admin/purchase/rfq_reference_invoice/' . $r->id  . '" target="_blank"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-download"></span></button></a></span>';
			$view = '
				<span data-toggle="tooltip" data-placement="top" title="View">
					<a href="' . site_url() . 'admin/purchase/view_rfq_reference/' . $r->id  . '">
						<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light">
							<span class="fa fa-eye"></span>
						</button>
					</a>
				</span>';

			$edit = '
				<span data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit">
					<button 
                   		type="button"
                   		class="btn icon-btn btn-xs btn-default waves-effect waves-light edit-rfq"
                    	data-rfq-id="' . $r->id . '">
                    	<span class="fa fa-pencil"></span>
                	</button>
				</span>';

			$delete = '
					<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '">
						<button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->id  . '">
							<span class="fa fa-trash"></span>
						</button>
					</span>';

			$combine = $edit . ' ' . $view . ' ' . $delete;
			if ($r->status === 'approved') {
				$combine = $view . ' ' . $invoice;
			} else if ($r->status === 'rejected') {
				$combine = $view . ' ' . $delete;
			} else {
				$combine = $edit . ' ' . $view . ' ' . $delete;
			}

			$data[] = array(
				$combine,
				$r->rfq_no,
				$r->supplier_name,
				date('d-m-Y', strtotime($r->created_at)),
				ucfirst($r->status),
			);
		}

		echo json_encode(array(
			"draw" => $draw,
			"recordsTotal" => $rfqs->num_rows(),
			"recordsFiltered" => $rfqs->num_rows(),
			"data" => $data
		));
		exit;
	}


	public function rfq_reference_invoice($id)
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		/* ================= COMPANY ================= */
		$company = $this->db
			->get_where('xin_company_info', ['company_info_id' => 1])
			->row();

		/* ================= RFQ ================= */
		$rfq = $this->db
			->from('rfq_reference rfq')
			->join('projects p', 'p.project_id = rfq.project_id', 'left')
			->where('rfq.id', $id)
			->get()
			->row();

		if (!$rfq) {
			show_error('RFQ reference not found');
			return;
		}

		/* ================= SUPPLIER ================= */
		$supplier = $this->db
			->get_where('xin_suppliers', ['supplier_id' => $rfq->supplier_id])
			->row();

		/* ================= CREATED BY ================= */
		$created_user = $this->db
			->select('first_name')
			->get_where('users', ['id' => $rfq->created_by])
			->row();

		/* ================= RFQ PRODUCTS ================= */
		$products = $this->db
			->select('rp.*, p.product_name,pc.name as category_name,pit.name as item_type_name,pb.name as brand_name')
			->from('rfq_reference_product rp')
			->join('product p', 'p.product_id = rp.product_id', 'left')
			->join('product_categories pc', 'pc.id = rp.product_id', 'left')
			->join('product_item_types pit', 'pit.id = rp.product_id', 'left')
			->join('product_brands pb', 'pb.id = rp.product_id', 'left')
			->where('rp.rfq_id', $rfq->id)
			->get()
			->result();

		/* ================= SIGNATURES ================= */

		$created_signature = $this->db
			->select('signature')
			->get_where('xin_employees', ['user_id' => $rfq->created_by])
			->row()->signature ?? null;

		$approved_signature = null;
		$approved_by_name = null;

		if ($rfq->status !== 'pending' && $rfq->status_changed_by) {
			$approved_user = $this->db
				->select('first_name')
				->get_where('users', ['id' => $rfq->status_changed_by])
				->row();

			$approved_signature = $this->db
				->select('signature')
				->get_where('xin_employees', ['user_id' => $rfq->status_changed_by])
				->row()->signature ?? null;

			$approved_by_name = $approved_user->first_name ?? null;
		}

		/* ================= VIEW DATA ================= */
		$data = [
			'rfq' => $rfq,
			'products' => $products,
			'supplier' => $supplier,
			'created_by' => $created_user->first_name ?? '-',
			'created_signature' => $created_signature,
			'approved_signature' => $approved_signature,
			'approved_by_name' => $approved_by_name,

			// company
			'c_name' => $company->company_name ?? '',
			'c_logo' => $company->logo ?? '',
			'c_address1' => $company->address_1 ?? '',
			'c_address2' => $company->address_2 ?? '',
			'c_city' => $company->city ?? '',
			'c_state' => $company->state ?? '',
			'c_zipcode' => $company->zipcode ?? '',
			'c_email' => $company->email ?? '',
			'c_number' => $company->phone ?? '',
		];

		/* ================= LOAD VIEW ================= */
		$html = $this->load->view(
			'admin/purchase/purchase_rfq_invoice',
			$data,
			true
		);

		/* ================= DOMPDF ================= */
		$options = new \Dompdf\Options();
		$options->set('isHtml5ParserEnabled', true);
		$options->set('isRemoteEnabled', true);

		$dompdf = new \Dompdf\Dompdf($options);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$title = "RFQ-{$rfq->rfq_no}-{$supplier->supplier_name}";
		$dompdf->render();
		$dompdf->stream($title . '.pdf', ['Attachment' => false]);
	}


	public function delete_rfq_reference()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		/* Define return | here result is used to return user data and error for error message */
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$id = (int) $this->uri->segment(4);
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		if (!$id) {
			$Return['error'] = 'Invalid RFQ';
			$this->output($Return);
			exit;
		}
		$rfq = $this->db->where('id', $id)->get('rfq_reference')->row();
		if (!$rfq) {
			$Return['error'] = 'RFQ not found';
			$this->output($Return);
			exit;
		}

		if ($rfq->status === 'approved') {
			$Return['error'] = 'Approved RFQ cannot be deleted';
			$this->output($Return);
			exit;
		}

		// delete child records first
		$this->db->where('rfq_id', $id)->delete('rfq_reference_product');

		// delete rfq
		$this->db->where('id', $id)->delete('rfq_reference');

		if (isset($id)) {
			$Return['result'] = 'RFQ deleted successfully';
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
	}
	public function get_rfq_reference($rfq_id)
	{
		$header = $this->db
			->where('id', $rfq_id)
			->get('rfq_reference')
			->row();

		if (!$header) {
			echo json_encode(['error' => 'RFQ not found']);
			exit;
		}

		$products = $this->db
			->where('rfq_id', $rfq_id)
			->get('rfq_reference_product')
			->result();

		echo json_encode([
			'header' => $header,
			'products' => $products
		]);
		exit;
	}
	public function view_rfq_reference($id)
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		/* ================= COMPANY INFO ================= */
		$company = $this->db
			->get_where('xin_company_info', ['company_info_id' => 1])
			->row();
		/* ================= RFQ MASTER ================= */
		$rfq = $this->db
			->from('rfq_reference r')
			->where('r.id', $id)
			->get()
			->row();

		if (!$rfq) {
			show_error('RFQ Reference not found');
			return;
		}

		$supplier = $this->db
			->get_where('xin_suppliers', ['supplier_id' => $rfq->supplier_id])
			->row();
		/* ================= PROJECT NAME ================= */
		$project = $this->db
			->select('project_title')
			->get_where('projects', ['project_id' => $rfq->project_id])
			->row();

		$project_name = $project ? $project->project_title : '-';

		/* ================= CREATED BY ================= */
		$created_user = $this->db
			->select('first_name')
			->get_where('users', ['id' => $rfq->created_by])
			->row();

		$created_by = $created_user ? $created_user->first_name : '-';
		/* ================= RFQ PRODUCTS ================= */
		$products = $this->db
			->select('
            rp.*,
            p.product_name,
            p.std_uom,
            p.cost_price,
			pc.name as category_name,
			pit.name as item_type_name,
			pb.name as brand_name
        ')
			->from('rfq_reference_product rp')
			->join('product p', 'p.product_id = rp.product_id', 'left')
			->join('product_categories pc', 'pc.id = rp.product_id', 'left')
			->join('product_item_types pit', 'pit.id = rp.product_id', 'left')
			->join('product_brands pb', 'pb.id = rp.product_id', 'left')
			->where('rp.rfq_id', $id)
			->get()
			->result();

		/* ================= SIGNATURES ================= */
		$created_signature = $this->db
			->select('signature')
			->get_where('xin_employees', ['user_id' => $rfq->created_by])
			->row()->signature ?? null;

		if ($rfq->status !== 'pending') {
			$status_user = $this->db
				->get_where('users', ['id' => $rfq->status_changed_by])
				->row();

			$status_signature = $this->db
				->select('signature')
				->get_where('xin_employees', ['user_id' => $rfq->status_changed_by])
				->row()->signature ?? null;

			$status_by_name = $status_user ? $status_user->first_name : '-';
		}
		// $items = $this->db
		// 	->select('
		// 		pri.*,
		// 		p.product_name,
		// 		p.std_uom,
		// 		rfp.price,
		// 		xs.supplier_name
		// 	')
		// 	->from('purchase_requistion_item_mapping pri')
		// 	->join('product p', 'p.product_id = pri.product_id', 'left')
		// 	->join('rfq_reference rfq', 'rfq.pr_id = pri.purchase_requistion_id AND rfq.status = "approved"', 'left')
		// 	->join('rfq_reference_product rfp', 'rfp.rfq_id = rfq.id AND rfp.product_id = pri.product_id', 'left')
		// 	->join('xin_suppliers xs', 'xs.supplier_id = rfq.supplier_id', 'left')
		// 	->where('pri.purchase_requistion_id', $id)
		// 	->get()
		// 	->result();

		/* ================= VIEW DATA ================= */
		$data = [
			'title' => $this->Xin_model->site_title() . ' | RFQ Reference View',
			'breadcrumbs' => 'RFQ Reference View',
			'rfq' => $rfq,
			'products' => $products,
			'project_name' => $project_name,
			'created_by' => $created_by,
			'created_signature' => $created_signature,
			'supplier' => $supplier,
			'project_name' => $project_name,
			// company info
			'c_name' => $company->company_name ?? '',
			'c_logo' => $company->logo ?? '',
			'c_address1' => $company->address_1 ?? '',
			'c_address2' => $company->address_2 ?? '',
			'c_city' => $company->city ?? '',
			'c_state' => $company->state ?? '',
			'c_zipcode' => $company->zipcode ?? '',
			'c_email' => $company->email ?? '',
			'c_number' => $company->phone ?? '',
			// 'items' => $items,
		];

		if ($rfq->status !== 'pending') {
			$data['status_changed_by_name'] = $status_by_name;
			$data['status_changed_signature'] = $status_signature;
		}

		$data['subview'] = $this->load->view(
			'admin/purchase/purchase_rfq_reference_view',
			$data,
			true
		);

		$this->load->view('admin/layout/pms/layout_pms', $data);
	}
	public function approve_rfq_reference()
	{
		$id = $this->input->post('rfq_id');

		$update = $this->db->update('rfq_reference', [
			'status' => 'approved',
			'status_changed_by' => $_SESSION['username']['user_id'],
			'status_changed_date' => date('Y-m-d')
		], ['id' => $id]);

		$Return = ['result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash()];

		if ($update) {
			$Return['result'] = "RFQ Reference Approved Successfully";
		} else {
			$Return['error'] = "Unable to approve RFQ Reference";
		}

		$this->output($Return);
		exit;
	}
	public function reject_rfq_reference()
	{
		$id = $this->input->post('rfq_id');

		$update = $this->db->update('rfq_reference', [
			'status' => 'reject',
			'status_changed_by' => $_SESSION['username']['user_id'],
			'status_changed_date' => date('Y-m-d')
		], ['id' => $id]);

		$Return = ['result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash()];

		if ($update) {
			$Return['result'] = "RFQ Reference Rejected Successfully";
		} else {
			$Return['error'] = "Unable to reject RFQ Reference";
		}

		$this->output($Return);
		exit;
	}

	public function update()
	{
		if ($this->input->post('is_ajax') != 1) {
			exit;
		}

		$Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		$type = $this->input->post('edit_type');
		$pr_id = $this->input->post('purchase_requistion_id');

		/* ================= OVERVIEW UPDATE ================= */
		if ($type === 'edit_pr_overview') {

			if ($this->input->post('project_id') == '') {
				$Return['error'] = 'Project is required';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
				exit;
			}

			$data = [
				'project_id'   => $this->input->post('project_id'),
				'location'     => $this->input->post('location'),
				'site_address' => $this->input->post('site_address'),
				'purchase'     => $this->input->post('purchase'),
			];

			$this->db->update(
				'purchase_requistion',
				$data,
				['purchase_requistion_id' => $pr_id]
			);

			$Return['result'] = 'Purchase Requisition overview updated';
			$this->output($Return);
			exit;
		}

		/* ================= PRODUCTS UPDATE ================= */
		if ($this->input->post('edit_type') === 'edit_pr_products') {

			$pr_id = $this->input->post('purchase_requistion_id');
			$items = $this->input->post('items');

			if (empty($items)) {
				$Return['error'] = 'No items found';
				$this->output($Return);
				exit;
			}

			// Remove old items
			$this->db->delete(
				'purchase_requistion_item_mapping',
				['purchase_requistion_id' => $pr_id]
			);

			foreach ($items as $item) {

				if (empty($item['product_id'])) {
					continue;
				}

				$this->db->insert('purchase_requistion_item_mapping', [
					'purchase_requistion_id' => $pr_id,
					'product_id'  => $item['product_id'],
					'brand_id'       => $item['brand_id'],
					'category_id'       => $item['category_id'],
					'item_type_id'       => $item['item_type_id'],
					'description' => $item['description'],
					'qty'         => $item['qty'],
					'uom'         => $item['uom'],
					'remark'      => $item['remark'],
				]);
			}

			$Return['result'] = 'Purchase requisition products updated';
			$this->output($Return);
			exit;
		}
	}
	public function get_rfq_references()
	{
		if ($this->input->post('is_ajax') != 1) {
			exit;
		}

		$Return = ['error' => '', 'data' => []];

		$pr_id = $this->input->post('purchase_requistion_id');

		if (empty($pr_id)) {
			$Return['error'] = 'Purchase Requisition ID missing';
			echo json_encode($Return);
			exit;
		}

		$query = $this->db
			->select('id, rfq_no')
			->from('rfq_reference')
			->where('pr_id', $pr_id)
			->where('status', 'approved')
			->order_by('id', 'DESC')
			->get();

		if ($query->num_rows() > 0) {
			$Return['data'] = $query->result();
		}

		echo json_encode($Return);
		exit;
	}
	public function get_rfq_details()
	{
		if ($this->input->post('is_ajax') != 1) {
			exit;
		}

		$Return = ['error' => '', 'rfq' => [], 'items' => []];

		$rfq_id = $this->input->post('rfq_id');

		if (empty($rfq_id)) {
			$Return['error'] = 'RFQ ID missing';
			echo json_encode($Return);
			exit;
		}

		/* ================= RFQ HEADER ================= */
		$rfq = $this->db
			->where('id', $rfq_id)
			->get('rfq_reference')
			->row();

		if (!$rfq) {
			$Return['error'] = 'RFQ not found';
			echo json_encode($Return);
			exit;
		}

		/* ================= RFQ ITEMS ================= */
		$items = $this->db
			->where('rfq_id', $rfq_id)
			->get('rfq_reference_product')
			->result();

		$Return['rfq']   = $rfq;
		$Return['items'] = $items;

		echo json_encode($Return);
		exit;
	}

	/*==========================================================================================
	 PR (Purchase Requisition) End
	==========================================================================================*/
	/*==========================================================================================
	 RFQ (Request For Quotation) Start
	==========================================================================================*/
	public function rfq()
	{
		$session = $this->session->userdata('username');
		$data['title'] = 'RFQ | ' . $this->Xin_model->site_title();
		$data['all_projects'] = $this->Xin_model->get_all_project();
		// $data['all_customers'] =  $this->db->get('xin_employees')->result();
		// $data['purchase_purpose'] = $this->db->get('purchase_purpose')->result();
		$data['all_products'] = $this->Purchase_model->get_all_products();
		$data['purchase_requistion'] = $this->db->get('purchase_requistion')->result();
		$data['all_suppliers'] = $this->db->get('xin_suppliers')->result();
		$data['all_saleorder'] = $this->db->where('status', 'accepted')->get('saleorder')->result();
		$data['all_brands'] = $this->Product_model->get_brands()->result();
		$data['all_categories'] = $this->Product_model->get_categories()->result();
		$data['all_item_types'] = $this->Product_model->get_item_types()->result();
		$data['breadcrumbs'] = 'RFQ';
		$data['path_url'] = 'rfq';

		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('2901', $role_resources_ids) || in_array('8001', $role_resources_ids) || in_array('101', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/purchase/rfq_list", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	public function rfq_list()
	{
		$session = $this->session->userdata('username');
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (empty($session)) {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));


		$purchase = $this->Purchase_model->get_rfq();
		$data = array();


		$i = 0;
		foreach ($purchase->result() as $r) {
			$i++;
			$invoice = '<span data-toggle="tooltip" data-placement="top" title="Download">
							<a href="' . site_url() . 'admin/purchase/rfq_invoice_pdf/' . $r->id  . '" target="_blank">
								<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light">
									<span class="fa fa-download"></span>
								</button>
							</a>
						</span>';
			$view = '<span data-toggle="tooltip" data-placement="top" title="View"><a href="' . site_url() . 'admin/purchase/view_rfq/' . $r->id  . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-eye"></span></button></a></span>';
			$edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '">
						<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light edit-rfq" data-id="' . $r->id . '">
							<span class="fa fa-pencil"></span>
						</button>
					</span>';
			$delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->id  . '"><span class="fa fa-trash"></span></button></span>';
			$conf = '<span data-toggle="tooltip" data-placement="top" title="Confirm"><button type="button" class="btn icon-btn btn-xs btn-primary waves-effect waves-light confirms1" data-toggle="modal" data-target=".view-modal-data" data-rfq_id="' . $r->id . '">Confirm</button></span>';
			if ($r->status == "approved") {
				$combhr = $view . $invoice . $delete;
			} else if ($r->status == "reject") {
				$combhr = $view . $delete;
			} else if ($r->status == "pending") {
				$combhr = $edit . $view . $delete;
			}

			$data[] = array(
				$i,
				$combhr,
				$r->rfq_no,
				$r->project_title,
				$r->first_name,
				$r->purpose,
				date('d-m-Y', strtotime($r->created_at)),
				$r->status
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $purchase->num_rows(),
			"recordsFiltered" => $purchase->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	public function add_rfq()
	{
		if ($this->input->post('add_type') != 'rfq') {
			return;
		}

		$Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		if ($this->input->post('location') == '') {
			$Return['error'] = 'Select Location';
		} elseif (empty($this->input->post('product_id'))) {
			$Return['error'] = 'Add Items';
		} elseif ($this->input->post('supplier_id') == '') {
			$Return['error'] = 'Select Supplier';
		}

		if ($Return['error'] != '') {
			$this->output($Return);
			exit;
		}

		$rfq_id = $this->input->post('rfq_id');

		$data = [
			'saleorder_id' => $this->input->post('saleorder_id') ?? null,
			'supplier_id' => $this->input->post('supplier_id') ?? null,
			'rfq_reference_id' => $this->input->post('rfq_reference_id') ?? null,
			'project_id' => $this->input->post('project_id') ?? null,
			'purpose' => $this->input->post('purpose') ?? null,
			'location' => $this->input->post('location'),
			'site_address' => $this->input->post('s_address') ?? null,
			'created_by' => $_SESSION['username']['user_id'],
		];

		/* ===== ADD ===== */
		if (empty($rfq_id)) {
			$rfq_id = $this->Purchase_model->rfq_add($data);
			$rfq_no = "AEC/RFQ/" . date('Y/m') . '/' . $rfq_id;
			$this->db->update('rfq', ['rfq_no' => $rfq_no], ['id' => $rfq_id]);
		} else {

			/* ===== UPDATE ===== */
			$this->db->where('id', $rfq_id)->update('rfq', $data);
			$this->db->where('rfq_id', $rfq_id)->delete('rfq_item_mapping');
		}

		/* ===== ITEMS ===== */
		foreach ($this->input->post('product_id') as $i => $pid) {
			if (!$pid) continue;

			$this->db->insert('rfq_item_mapping', [
				'rfq_id' => $rfq_id,
				'product_id' => $pid,
				'qty' => $this->input->post('qty')[$i],
				'price' => $this->input->post('price')[$i],
				'remark' => $this->input->post('remark')[$i] ?? null,
				'description' => $this->input->post('desc')[$i] ?? null,
				'brand_id' => $this->input->post('brand_id')[$i],
				'item_type_id' => $this->input->post('item_type_id')[$i],
				'category_id' => $this->input->post('category_id')[$i],
				'uom' => $this->input->post('uom')[$i],
			]);
		}

		$Return['result'] = empty($this->input->post('rfq_id'))
			? 'RFQ Added Successfully'
			: 'RFQ Updated Successfully';

		$this->output($Return);
		exit;
	}
	public function rfq_delete()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$id = $this->uri->segment(4);
		$Return['csrf_hash'] = $this->security->get_csrf_hash();
		$result = $this->Purchase_model->delete_rfq($id);
		$this->Purchase_model->delete_rfq_item_record($id);

		if (isset($id)) {
			$Return['result'] = 'RFQ Deleted Successfully.';
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
	}
	public function view_rfq($id)
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		/* ================= COMPANY INFO ================= */
		$company = $this->db
			->get_where('xin_company_info', ['company_info_id' => 1])
			->row();
		/* ================= RFQ MASTER ================= */
		$rfq = $this->db
			->from('rfq')
			->where('id', $id)
			->get()
			->row();

		if (!$rfq) {
			show_error('RFQ not found');
			return;
		}

		$supplier = $this->db
			->get_where('xin_suppliers', ['supplier_id' => $rfq->supplier_id])
			->row();
		/* ================= PROJECT NAME ================= */
		$project = $this->db
			->select('project_title')
			->get_where('projects', ['project_id' => $rfq->project_id])
			->row();

		$project_name = $project ? $project->project_title : '-';

		/* ================= CREATED BY ================= */
		$created_user = $this->db
			->select('first_name')
			->get_where('users', ['id' => $rfq->created_by])
			->row();

		$created_by = $created_user ? $created_user->first_name : '-';
		/* ================= RFQ PRODUCTS ================= */
		$products = $this->db
			->select('
            rp.*,
            p.product_name,
            p.std_uom,
            p.cost_price,
			pc.name as category_name,
			pit.name as item_type_name,
			pb.name as brand_name
        ')
			->from('rfq_item_mapping rp')
			->join('product p', 'p.product_id = rp.product_id', 'left')
			->join('product_categories pc', 'pc.id = rp.product_id', 'left')
			->join('product_item_types pit', 'pit.id = rp.product_id', 'left')
			->join('product_brands pb', 'pb.id = rp.product_id', 'left')
			->where('rp.rfq_id', $id)
			->get()
			->result();

		/* ================= SIGNATURES ================= */
		$created_signature = $this->db
			->select('signature')
			->get_where('xin_employees', ['user_id' => $rfq->created_by])
			->row()->signature ?? null;

		if ($rfq->status !== 'pending') {
			$status_user = $this->db
				->get_where('users', ['id' => $rfq->status_changed_by])
				->row();

			$status_signature = $this->db
				->select('signature')
				->get_where('xin_employees', ['user_id' => $rfq->status_changed_by])
				->row()->signature ?? null;

			$status_by_name = $status_user ? $status_user->first_name : '-';
		}

		/* ================= VIEW DATA ================= */
		$data = [
			'title' => $this->Xin_model->site_title() . ' | RFQ Reference View',
			'breadcrumbs' => 'RFQ View',
			'rfq' => $rfq,
			'path_url' => '',
			'products' => $products,
			'project_name' => $project_name,
			'created_by' => $created_by,
			'created_signature' => $created_signature,
			'supplier' => $supplier,
			'project_name' => $project_name,
			// company info
			'c_name' => $company->company_name ?? '',
			'c_logo' => $company->logo ?? '',
			'c_address1' => $company->address_1 ?? '',
			'c_address2' => $company->address_2 ?? '',
			'c_city' => $company->city ?? '',
			'c_state' => $company->state ?? '',
			'c_zipcode' => $company->zipcode ?? '',
			'c_email' => $company->email ?? '',
			'c_number' => $company->phone ?? '',
		];

		if ($rfq->status !== 'pending') {
			$data['status_changed_by_name'] = $status_by_name;
			$data['status_changed_signature'] = $status_signature;
		}

		$data['subview'] = $this->load->view(
			'admin/purchase/purchase_rfq_view',
			$data,
			true
		);

		$this->load->view('admin/layout/pms/layout_pms', $data);
	}
	public function approve_rfq()
	{
		$id = $this->input->post('rfq_id');

		$update = $this->db->update('rfq', [
			'status' => 'approved',
			'status_changed_by' => $_SESSION['username']['user_id'],
			'status_changed_date' => date('Y-m-d')
		], ['id' => $id]);

		$Return = ['result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash()];

		if ($update) {
			$Return['result'] = "RFQ Approved Successfully";
		} else {
			$Return['error'] = "Unable to approve RFQ";
		}

		$this->output($Return);
		exit;
	}
	public function reject_rfq()
	{
		$id = $this->input->post('rfq_id');

		$update = $this->db->update('rfq', [
			'status' => 'reject',
			'status_changed_by' => $_SESSION['username']['user_id'],
			'status_changed_date' => date('Y-m-d')
		], ['id' => $id]);

		$Return = ['result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash()];

		if ($update) {
			$Return['result'] = "RFQ Rejected Successfully";
		} else {
			$Return['error'] = "Unable to reject RFQ";
		}

		$this->output($Return);
		exit;
	}
	public function get_rfq_for_edit()
	{
		if ($this->input->post('is_ajax') != 1) {
			exit;
		}

		$rfq_id = $this->input->post('rfq_id');

		$rfq = $this->db->where('id', $rfq_id)->get('rfq')->row();
		if (!$rfq) {
			echo json_encode(['error' => 'RFQ not found']);
			exit;
		}

		$items = $this->db
			->where('rfq_id', $rfq_id)
			->get('rfq_item_mapping')
			->result();

		echo json_encode([
			'error' => '',
			'rfq'   => $rfq,
			'items' => $items
		]);
		exit;
	}
	public function rfq_read()
	{
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('rfq_id');
		$result = $this->Purchase_model->read_rfq($id);

		$data = array(
			'rfq_id ' => $result[0]->rfq_id,
			'project_id' => $result[0]->project_id,
			'customer_id' => $result[0]->customer_id,
			'site_address' => $result[0]->address1,
			'required_date' => $result[0]->required_date,
			'location' => $result[0]->location,
			'all_pp' => $this->db->get('purchase_purpose')->result(),
			'pp' => $result[0]->purchase,
			'status' => $result[0]->pstatus,
			'all_products' => $this->db->get('product')->result(),
			'all_items' => $this->db->where('rfq_id', $id)->get('rfq_item_mapping')->result(),
			'get_all_project' => $this->Xin_model->get_all_project(),
			'get_all_customer' =>  $this->db->get('xin_employees')->result(),
			'settings' => $this->Xin_model->read_company_setting_info(1),
			'invoice_settings' => $this->Xin_model->read_setting_info(1)
		);
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view('admin/purchase/dialog_rfq', $data);
		} else {
			redirect('admin/');
		}
	}
	public function rfq_update()
	{
		if ($this->input->post('edit_type') == 'edit_rfq') {
			$id = $this->uri->segment(4);

			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('u_customer_id') == '') {
				$Return['error'] = $this->lang->line('error_site_representative_required_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
				exit;
			}

			$data = [
				'project_id' => $this->input->post('u_project_id'),
				'customer_id' => $this->input->post('u_customer_id'),
				'required_date' => $this->input->post('u_date_required'),
				'purchase' => $this->input->post('pp'),
				'site_address' => $this->input->post('u_site_address1'),
				'location' => $this->input->post('location1'),
			];

			$iid = $this->input->post('rfq_id');

			$result = $this->db->update('rfq', $data, ['rfq_id' => $iid]);

			if ($result) {
				if (count($this->input->post('u_item')) > 0) {
					$this->db->delete('rfq_item_mapping', ['rfq_id' => $iid]);
					$k = 1;
					for ($i = 0; $i < count($this->input->post('u_item')); $i++) {

						$data_opt = array(
							'rfq_id' => $iid,
							'product_id' => $this->input->post('u_item')[$i],
							'qty' => $this->input->post('u_qty')[$i],
							'remark' => $this->input->post('u_remark')[$i],
							'description' => $this->input->post('u_description')[$i],
						);
						$k++;
						$this->Purchase_model->rfq_add_items($data_opt);
					}
				}
				$Return['result'] = $this->lang->line('xin_success_purchase_requistion_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	public function read_rfq()
	{
		$session = $this->session->userdata('username');
		$id = $_GET['rfq_id'];
		$data['all_items'] = $this->db->where('rfq_id', $id)->get('rfq_item_mapping')->result();
		$data['all_products'] = $this->db->get('product')->result();
		$data['all_supplier'] = $this->db->get('xin_suppliers')->result();
		if (!empty($session)) {
			$this->load->view('admin/purchase/dialog_confirm_rfq', $data);
		} else {
			redirect('admin/');
		}
	}
	public function rfq_invoice_pdf($id)
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		/* ================= COMPANY INFO ================= */
		$company = $this->db
			->get_where('xin_company_info', ['company_info_id' => 1])
			->row();

		/* ================= RFQ ================= */
		$rfq = $this->db
			->where('id', $id)
			->get('rfq')
			->row();

		if (!$rfq) {
			show_error('RFQ not found');
			return;
		}

		/* ================= SUPPLIER ================= */
		$supplier = $this->db
			->get_where('xin_suppliers', ['supplier_id' => $rfq->supplier_id])
			->row();

		/* ================= PROJECT ================= */
		$project = $this->db
			->select('project_title')
			->get_where('projects', ['project_id' => $rfq->project_id])
			->row();

		/* ================= CREATED BY ================= */
		$created_user = $this->db
			->select('first_name')
			->get_where('users', ['id' => $rfq->created_by])
			->row();

		/* ================= RFQ ITEMS ================= */
		$products = $this->db
			->select('
            rim.*,
            p.product_name,
			p.std_uom,
			p.cost_price,
			pc.name as category_name,
			pit.name as item_type_name,
			pb.name as brand_name
            
        ')
			->from('rfq_item_mapping rim')
			->join('product p', 'p.product_id = rim.product_id', 'left')
			->join('product_categories pc', 'pc.id = rim.product_id', 'left')
			->join('product_item_types pit', 'pit.id = rim.product_id', 'left')
			->join('product_brands pb', 'pb.id = rim.product_id', 'left')
			->where('rim.rfq_id', $id)
			->get()
			->result();

		/* ================= SIGNATURES ================= */
		$created_signature = $this->db
			->select('signature')
			->get_where('xin_employees', ['user_id' => $rfq->created_by])
			->row()->signature ?? null;

		$approved_signature = null;
		$approved_by_name  = null;

		if ($rfq->status !== 'pending') {
			$approved_user = $this->db
				->select('first_name')
				->get_where('users', ['id' => $rfq->status_changed_by])
				->row();

			$approved_signature = $this->db
				->select('signature')
				->get_where('xin_employees', ['user_id' => $rfq->status_changed_by])
				->row()->signature ?? null;

			$approved_by_name = $approved_user ? $approved_user->first_name : null;
		}

		/* ================= VIEW DATA ================= */
		$data = [
			'rfq' => $rfq,
			'products' => $products,
			'supplier' => $supplier,
			'project_name' => $project->project_title ?? '-',
			'created_by' => $created_user->first_name ?? '-',
			'created_signature' => $created_signature,
			'approved_signature' => $approved_signature,
			'approved_by_name' => $approved_by_name,

			// company
			'c_name' => $company->company_name ?? '',
			'c_logo' => $company->logo ?? '',
			'c_address1' => $company->address_1 ?? '',
			'c_address2' => $company->address_2 ?? '',
			'c_city' => $company->city ?? '',
			'c_state' => $company->state ?? '',
			'c_zipcode' => $company->zipcode ?? '',
			'c_email' => $company->email ?? '',
			'c_number' => $company->phone ?? '',
		];

		/* ================= LOAD PDF VIEW ================= */
		$html = $this->load->view(
			'admin/purchase/purchase_rfq_invoice',
			$data,
			true
		);

		/* ================= DOMPDF ================= */
		$options = new \Dompdf\Options();
		$options->set('isHtml5ParserEnabled', true);
		$options->set('isRemoteEnabled', true);

		$dompdf = new \Dompdf\Dompdf($options);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();

		$dompdf->stream(
			"RFQ_{$rfq->rfq_no}.pdf",
			["Attachment" => false]
		);
	}

	/*==========================================================================================
	 RFQ (Request For Quotation) End
	==========================================================================================*/
	/*==========================================================================================
	 Teamprary Start
	==========================================================================================*/
	public function viewpurchaserequest()
	{
		$session = $this->session->userdata('username');
		$data['title'] = 'Purchase Requistion Request | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = 'Pending Purchase Requistion Request';
		$data['path_url'] = 'purchase_request';
		$role_resources_ids = $this->Xin_model->user_role_resource();
		$data['all_list_pending'] = $this->Purchase_model->purchase_requistion_pending_list();

		if (in_array('2901', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/purchase/prequest", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	public function updatestatus($id)
	{
		$check = $this->db->update('purchase_requistion', ['status' => 'confirmed'], ['purchase_requistion_id' => $id]);

		if ($check) {
			$this->session->set_flashdata('success', "Purchase Request Updated");
			redirect('admin/purchase/viewpurchaserequest');
		}
	}
	function getPRDetails($id)
	{
		$res['pr_detail'] = $this->db->select('purchase_requistion.*,projects.project_title,xin_employees.first_name,xin_employees.last_name')
			->from('purchase_requistion')
			->join('purchase_requistion_item_mapping', 'purchase_requistion.purchase_requistion_id=purchase_requistion_item_mapping.purchase_requistion_id')
			->join('projects', 'purchase_requistion.project_id=projects.project_id')
			->join('xin_employees', 'purchase_requistion.customer_id=xin_employees.user_id')

			->where('purchase_requistion.purchase_requistion_id', $id)
			->get()->result();

		$res['con_pr_data'] = $this->db->select('conf_purchase_req.*,product.product_name,product.description,xin_suppliers.supplier_name')
			->from('conf_purchase_req')
			->join('purchase_requistion', 'conf_purchase_req.conf_pr_id=purchase_requistion.purchase_requistion_id')
			->join('product', 'conf_purchase_req.conf_item_id=product.product_id')
			->join('xin_suppliers', 'conf_purchase_req.conf_sup_id=xin_suppliers.supplier_id')
			->where('conf_purchase_req.conf_pr_id', $id)
			->get()->result();
		$res['all_products'] = $this->db->get('product')->result();
		//   print_r($res);exit;
		echo json_encode($res);
	}
	public function preq_invoice_pdf($id)
	{
		$session = $this->session->userdata('username');

		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (empty($session)) {
			redirect('admin/');
		}

		// ============================
		// 1. Get main requisition data
		// ============================
		$result = $this->Purchase_model->get_preq_inv_data($id);
		if (!$result || !isset($result[0])) {
			show_error('Invalid Purchase Requisition ID');
			return;
		}
		$res = $this->db->select('first_name,last_name,signature')->from('xin_employees')->where('user_id', $result[0]->apr_by)->get()->result();
		$data = [
			'title' => $this->Xin_model->site_title() . ' | PR',
			'breadcrumbs' => 'Purchase Requsition View',
			'path_url' => 'purchase_requistion',
			'invoice_no' => $result[0]->pr_id,
			'client_company_name' => $result[0]->first_name . " " . $result[0]->last_name,
			'email' => $result[0]->email,
			'status' => $result[0]->status,
			'required_date' => date('d-M-Y', strtotime($result[0]->required_date)),
			'project_name' => ($result[0]->project_title) ? $result[0]->project_title : '',
			// 'project_des' => $result[0]->project_description,
			'site_address' => $result[0]->site_address,
			'location' => $result[0]->location,
			'employee_sign' => $result[0]->signature,
			'app_by' => ($result[0]->apr_by) ? $res[0]->first_name . " " . $res[0]->last_name : " ",
			'signature' => ($result[0]->apr_by) ? $res[0]->signature : '',
			'c_name' => $result[0]->c_name,
			'c_logo' => $result[0]->c_logo,
			'c_address1' => $result[0]->c_address1,
			'c_address2' => $result[0]->c_address2,
			'c_city' => $result[0]->c_city,
			'c_state' => $result[0]->c_state,
			'c_zipcode' => $result[0]->c_zipcode,
			'c_email' => $result[0]->c_email,
			'c_number' => $result[0]->c_number,
			'product' => $this->db->select('
							purchase_requistion.*,
							purchase_requistion_item_mapping.feed,
							purchase_requistion_item_mapping.apr,
							product.product_name,
							product.description,
							product.size,
							product.std_uom,
							product.cost_price,
							purchase_requistion_item_mapping.qty,
							purchase_requistion_item_mapping.remark
						')
				->from('purchase_requistion')
				->join('purchase_requistion_item_mapping', 'purchase_requistion.purchase_requistion_id=purchase_requistion_item_mapping.purchase_requistion_id')
				->join('product', 'purchase_requistion_item_mapping.product_id=product.product_id')
				->where('purchase_requistion.purchase_requistion_id', $id)
				->get()->result(),
		];
		$html = $this->load->view('admin/purchase/purchase_req_invoice', $data, true);

		// ============================
		// 7. Generate PDF
		// ============================
		$options = new Options();
		$options->set('isHtml5ParserEnabled', true);
		$options->set('isRemoteEnabled', true);
		$dompdf = new Dompdf($options);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();
		$dompdf->stream("Purchase_Requisition_$id.pdf", ["Attachment" => false]);
	}
	public function rej_pr()
	{

		$id = $this->input->post('purchase_requistion_id');
		// print_r($id);exit;
		$check = $this->db->update('purchase_requistion', ['status' => 'Rejected'], ['purchase_requistion_id' => $id]);
		if ($check) {
			$Return['result'] = "Purchase Requistion Rejected";
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
		exit;

		// print_r($id);exit;

	}
	public function read_pr()
	{
		$session = $this->session->userdata('username');
		$id = $_GET['purchase_requistion_id'];
		// $id=$this->uri->segment(4);
		$data['all_items'] = $this->db->where('purchase_requistion_id', $id)->get('purchase_requistion_item_mapping')->result();
		$data['all_products'] = $this->db->get('product')->result();
		$data['all_supplier'] = $this->db->get('xin_suppliers')->result();
		if (!empty($session)) {
			$this->load->view('admin/purchase/dialog_confirm_pur_req', $data);
		} else {
			redirect('admin/');
		}
	}
	public function read()
	{
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('purchase_requistion_id');
		$result = $this->Purchase_model->read_purchase_requistion($id);

		// print_r($result);exit;

		$data = array(
			'purchase_requistion_id ' => $result[0]->purchase_requistion_id,
			// 'pr_id' => $result[0]->pr_id,
			// 'warehouse_id' => $result[0]->warehouse_id,
			'project_id' => $result[0]->project_id,
			// 'supplier_id' => explode(',', $result[0]->supplier_id),
			'customer_id' => $result[0]->customer_id,
			'site_address' => $result[0]->address1,
			'required_date' => $result[0]->required_date,
			'location' => $result[0]->location,
			'all_pp' => $this->db->get('purchase_purpose')->result(),
			'pp' => $result[0]->purchase,
			'status' => $result[0]->pstatus,
			'all_products' => $this->db->get('product')->result(),
			'all_items' => $this->db->where('purchase_requistion_id', $id)->get('purchase_requistion_item_mapping')->result(),
			// 'is_gst_inclusive' => $result[0]->is_gst_inclusive,
			// 'payment_term_id' => $result[0]->payment_term_id,
			// 'term_condition' => $result[0]->term_condition_description,
			'get_all_project' => $this->Xin_model->get_all_project(),
			'get_all_customer' =>  $this->db->get('xin_employees')->result(),
			'settings' => $this->Xin_model->read_company_setting_info(1),
			'invoice_settings' => $this->Xin_model->read_setting_info(1)
		);
		// print_r($data);exit;

		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view('admin/purchase/dialog_purchase_requistion', $data);
		} else {
			redirect('admin/');
		}
	}
	public function conf_req()
	{
		// echo "1";
		// exit;
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$id = $_POST['ext_name'];

		if (empty($this->input->post('u_supplier'))) {
			$Return['error'] = "Select Supplier";
			$this->output($Return);
			exit;
		}
		// else if(){

		// }
		$dataforpo1 = $this->db->where('purchase_requistion_id', $id)->get('purchase_requistion_item_mapping')->result();

		// print_r($dataforpo1);
		// exit;

		$dataforpo = $this->db->where('purchase_requistion_id', $id)->get('purchase_requistion')->result();

		$data1 = [];
		$v1 = 0;
		foreach ($this->input->post('u_supplier') as $index => $supplier) {

			if (in_array($this->input->post('u_supplier')[$index], $data1)) {
				$data_opt = [
					'porder_id' => $v1,
					'pur_req_id' => $id,
					'prd_id' => $this->input->post('u_item')[$index],
					'supplier_id' => $supplier,
					'terms' => $this->input->post('terms')[$index],
					'sup_ref' => $this->input->post('sup_ref')[$index],
					'prd_price' => $this->input->post('u_price')[$index],
					'prd_qtn' => $this->input->post('u_apr')[$index],
					'prd_total' => $this->input->post('u_price')[$index] * $this->input->post('u_apr')[$index],
					'remark' => $this->input->post('u_remark')[$index],
					'created_by' => $_SESSION['username']['user_id'],
					'created_datetime' => date('Y-m-d h:i:s'),
				];

				// Insert into purchase_order_item_mapping table
				$confins = $this->db->insert('purchase_order_item_mapping', $data_opt);
			} else {
				$podata = [
					'preq_id' => $id,
					'site_add' => $dataforpo[0]->site_address,
					'project_id' => $dataforpo[0]->project_id,
					'po_for' => $dataforpo[0]->customer_id,
					'gst' => 8,
					'discount' => 0,
					'po_terms' => '<ol><li>Supplier or Sub-contractor shall be liable for any default or delay in the performance of any, shall notify to AEC in writing within seven (7) days if any occurrence</li><li>AEC reserves the right to terminate any contract/ PO if there is any changes on Client side. However, if there is any work carried out on particular contract/ PO, mutually discussed and agreed by both parties.</li><li>Any additional scope of work(s) other than those stated in the PO shall be discussed and mutually agreed by both parties and shall be acknowledged</li><li>Warranty period of one (1) year from the date of supply and installation</li><li>Materials delivery to Singapore office / project site</li><li>Supplier or Sub-contractor shall be liable for any default or delay in the performance of any, shall notify to AEC in writing within seven (7) days if any occurrence</li><li>AEC reserves the right to terminate any contract/ PO if there is any changes on Client side. However, if there is any work carried out on particular contract/ PO, mutually discussed and agreed by both parties.</li><li>Any additional scope of work(s) other than those stated in the PO shall be discussed and mutually agreed by both parties and shall be acknowledged</li><li>Warranty period of one (1) year from the date of supply and installation</li><li>Materials delivery to Singapore office / project site</li></ol>',
					'status' => "Waiting for Confirmation",
					'created_by' => $_SESSION['username']['user_id'],
					'created_datetime' => date('Y-m-d h:i:s'),
				];

				// Insert into purchase_order table
				$ins_id = $this->Purchase_model->add_order($podata);
				$v1 = $ins_id;

				if ($ins_id) {
					$this->db->update('purchase_order', ['porder_id' => "AEC/PO/" . date('Y/m') . "/" . $ins_id], ['purchase_order_id' => $ins_id]);
					$id = $_POST['ext_name'];

					$price = (float) $this->input->post('u_price')[$index];
					$qty   = (float) $this->input->post('u_apr')[$index];

					$data_opt = [
						'porder_id' => $ins_id,
						'pur_req_id' => $id,

						'prd_id' => $this->input->post('u_item')[$index],
						'supplier_id' => $supplier,
						'prd_price' => $this->input->post('u_price')[$index],
						'prd_qtn' => $this->input->post('u_apr')[$index],
						'prd_total' => $price * $qty,
						'terms' => $this->input->post('terms')[$index],
						'sup_ref' => $this->input->post('sup_ref')[$index],
						'remark' => $this->input->post('u_remark')[$index],
						'created_by' => $_SESSION['username']['user_id'],
						'created_datetime' => date('Y-m-d h:i:s'),
					];

					// Insert into purchase_order_item_mapping table
					$confins = $this->db->insert('purchase_order_item_mapping', $data_opt);
				}
				array_push($data1, $this->input->post('u_supplier')[$index]);
			}
			// $this->input->post('u_supplier')[$index];
		}
		// print_r($data1);exit;

		if ($confins) {
			$job = $this->db->update('purchase_requistion', ['apr_by' => $_SESSION['username']['user_id'], 'status' => "Approved", 'modified_datetime' => date('Y-m-d')], ['purchase_requistion_id' => $id]);
			if (count($this->input->post('u_item')) > 0) {
				$this->db->delete('purchase_requistion_item_mapping', ['purchase_requistion_id' => $id]);
				$k = 1;
				for ($i = 0; $i < count($this->input->post('u_item')); $i++) {
					// $supplier = $this->input->post('supplier_id' . $k);

					$data_opt = array(
						'purchase_requistion_id' => $id,
						'product_id' => $this->input->post('u_item')[$i],
						'qty' => $this->input->post('u_qty')[$i],
						'remark' => $this->input->post('u_remark')[$i],
						'apr' => $this->input->post('u_apr')[$i],
						'feed' => $this->input->post('feed')[$i],
						'description' => $this->input->post('u_description')[$i],
						// 'status'=>$res
					);
					$k++;
					$this->Purchase_model->add_items($data_opt);
					// print_r($supplier);
				}
			}


			if ($job) {
				// $id = $this->uri->segment(4);
				// // print_r($_POST);exit();
				// $id = $_POST['ext_name'];
				// if (count($this->input->post('u_item')) > 0) {
				// 	for ($i = 0; $i < count($this->input->post('u_item')); $i++) {
				// 		$data_opt = array(
				// 			'conf_pr_id' => $id,
				// 			'conf_item_id' => $this->input->post('u_item')[$i],
				// 			'conf_sup_id' => $this->input->post('u_supplier')[$i],
				// 			'conf_price' => $this->input->post('u_price')[$i],
				// 			'conf_desc' => $this->input->post('u_description')[$i],
				// 			'conf_qty' => $this->input->post('u_qty')[$i],
				// 			'conf_remark' => $this->input->post('u_remark')[$i],
				// 			// 'status'=>$res
				// 		);
				// 		$confins = $this->db->insert('conf_purchase_req', $data_opt);
				// 		// print_r($supplier);
				// 	}
				// }
				$Return['result'] = "Purchase Requisition Confirmed";
			} else {
				$Return['error'] = "Bug Something Went Wrong";
			}
		}

		$this->output($Return);
		exit;
	}
	public function get_product_detail()
	{
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->uri->segment(4);

		$result = $this->db->select('product.*,xin_suppliers.supplier_name,xin_suppliers.supplier_id,xin_supplier_item_mapping.supplier_item_price')
			->from('product')
			->join('xin_supplier_item_mapping', 'product.product_id=xin_supplier_item_mapping.supplier_item_name')
			->join('xin_suppliers', 'xin_supplier_item_mapping.supplier_id=xin_suppliers.supplier_id')
			->where('product.product_id', $id)
			->get()->result();
		// echo "<pre>";print_r($result);exit;
		echo json_encode($result);
	}
	public function podetail($id)
	{
		$res = $this->db->where('product_id', $id)->get('product')->result();
		echo json_encode($res);
	}
	function getPODetails($id)
	{
		$res['po_detail'] = $this->db->select('purchase_order.*,projects.project_title,xin_employees.first_name,xin_employees.last_name,xin_suppliers.supplier_name')
			->from('purchase_order')
			->join('purchase_order_item_mapping', 'purchase_order.purchase_order_id=purchase_order_item_mapping.porder_id', 'left')
			->join('projects', 'purchase_order.project_id=projects.project_id', 'left')
			->join('xin_suppliers', 'purchase_order_item_mapping.supplier_id=xin_suppliers.supplier_id', 'left')
			->join('xin_employees', 'purchase_order.po_for=xin_employees.user_id', 'left')
			->where('purchase_order.purchase_order_id', $id)
			->get()->result();
		$res['grn_check'] = $this->db->where('pur_order_id', $id)->get('grn_item_mapping')->result();
		$res['grn_check1'] = $this->db->where('po_number', $id)->get('grn_tbl')->result();

		$res['grn_log'] = $this->db->select('grn_log.*, product.product_name, product.description')
			->from('grn_log')
			->join('product', 'grn_log.item = product.product_id', 'left')
			->where_not_in('grn_log.qtn', 0)
			->where('grn_log.po', $id)
			->get()
			->result();




		$res['po_items'] = $this->db->select('purchase_order_item_mapping.*,product.product_name,product.description')
			->from('purchase_order_item_mapping')
			->join('product', 'purchase_order_item_mapping.prd_id=product.product_id', 'left')
			->where('purchase_order_item_mapping.porder_id', $id)
			->get()->result();

		echo json_encode($res);
	}
	public function get_product_details($id)
	{
		$result = $this->db->where(['product_id' => $id])
			->get('product')->result();
		echo json_encode($result);
	}
	public function get_product_qtn($id, $id2)
	{

		// $data['title'] = $this->Xin_model->site_title();
		// $id = $this->uri->segment(4);
		// $iiid = $this->uri->segment(5);

		$result = $this->db->where(['supplier_id' => $id, 'supplier_item_name' => $id2])->get('xin_supplier_item_mapping')->result();
		$result['warehouse_qtn'] = $this->db->select('SUM(qtn) as item_qty')->from('grn_log')->where('item', $id2)->get()->result();
		// $result['prd_des']=$this->db->where(['product_id',$id2])->get('product')->result();
		// $this->db->select('xin_supplier_item_mapping.supplier_item_price')->from('xin_supplier_item_mapping')
		// ->join('xin_supplier_item_mapping','product.product_id=xin_supplier_item_mapping.supplier_item_name')
		// ->join('xin_supplier_item_mapping','xin_supplier_item_mapping.supplier_id=xin_suppliers.supplier_id')
		// ->join('product','xin_supplier_item_mapping.supplier_item_name=product.product_id')
		// ->where('xin_supplier_item_mapping.supplier_item_name',$id)
		// ->get()->result();
		// echo "<pre>";print_r($result);exit;
		// print_r($this->db->last_query());exit;
		echo json_encode($result);
	}
	public function get_sup_product($sid)
	{
		$data['title'] = $this->Xin_model->site_title();


		$result = $this->db->select('*,product_name,product_id,description')
			->from('xin_suppliers')
			->join('xin_supplier_item_mapping', 'xin_supplier_item_mapping.supplier_id=xin_suppliers.supplier_id')
			->join('product', 'xin_supplier_item_mapping.supplier_item_name=product.product_id')
			->where('xin_supplier_item_mapping.supplier_id', $sid)
			->get()->result();
		// echo "<pre>";print_r($result);exit;
		echo json_encode($result);
	}
	public function get_supplier_address()
	{

		$data['title'] = $this->Xin_model->site_title();
		$data['all_countries'] = $this->Xin_model->get_countries();
		$id = $this->uri->segment(4);

		$data = array(
			'supplier_id' => $id
		);
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/purchase/get_supplier_address", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}
	public function get_details()
	{
		$id = $this->uri->segment(4);
		$u_data = array(
			'modified_by' => $_SESSION['username']['user_id'],
			'modified_datetime' => date('Y-m-d'),
			'status' => 'Approved'
		);
		$rest = $this->Purchase_model->update($u_data, $id);

		if ($rest) {
			$Return['result'] = "Purchase Requsition Confirmed";
		} else {
			$Return['error'] = "Confirmation Failed";
		}
		$this->output($Return);
		exit;
	}
	public function add_payable()
	{

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('purchase_order_id');
		$this->load->model("Payable_model");
		$result = $this->Purchase_model->read_purchase_order1($id);
		$this->load->model('payable_model');
		// print_r($result);exit;
		$data = array(
			//'purchase_order_id ' => $result[0]->purchase_order_id,
			'project_id' => $result[0]->project_id,
			'total_amount' => $result[0]->total,
			'get_payment_methods' => $this->Xin_model->payment_methods(),
			'total_paid_amount' => $this->payable_model->payables_list($id),
			'get_gst' => $this->Xin_model->get_gst()->result()
		);
		// print_r($data);exit();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view('admin/purchase/dialog_payable', $data);
		} else {
			redirect('admin/');
		}
	}
	public function get_term_details()
	{

		$id = $this->uri->segment('4');

		$get_data = $this->db->where('term_id', $id)->get('xin_term_condition')->result();

		echo json_encode($get_data);
	}
	/*==========================================================================================
	 Teamprary End
	==========================================================================================*/
}
