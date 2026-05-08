<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Purchase_model extends CI_Model
{
	public function add($data)
	{
		$this->db->insert('purchase_requistion', $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}
	public function add_items($data)
	{
		$this->db->insert('purchase_requistion_item_mapping', $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}
	public function purchase_requistion_list()
	{
		return $this->db->select('pr.*,p.project_title,c.f_name,c.client_company_name,p.project_title')
			->join('projects p', 'p.project_id=pr.project_id')
			// ->join('xin_suppliers s','purchase_requistion_item_mapping.supplier_id=s.supplier_id')
			->join('clients c', 'pr.customer_id=c.client_id')
			->get('purchase_requistion pr');
	}

	////////////NEW 3.11.23///////
	public function purchase_requistion_pending_list()
	{
		$query = $this->db->select('pr.*,p.project_title,s.supplier_name,c.client_company_name')
			->join('projects p', 'p.project_id=pr.project_id')
			->join('xin_suppliers s', 'pr.supplier_id=s.supplier_id')
			->join('clients c', 'pr.customer_id=c.client_id')
			->where('pr.status', 'Waiting for Confirmation')
			->get('purchase_requistion pr');
		if ($query) {
			return $query->result_array();
		}
	}
	///////////END 3.11.23/////////

	public function read_purchase_requistion($id)
	{
		return $this->db->select('pr.*,pr.site_address as address1,xin_employees.first_name,xin_employees.last_name,p.project_title,pr.status as pstatus')
			->join('xin_employees', 'pr.customer_id=xin_employees.user_id', 'left')
			->join('projects p', 'p.project_id=pr.project_id', 'left')
			->where('pr.purchase_requistion_id', $id)
			->get('purchase_requistion pr')->result();
	}
	public function get_preq_inv_data($id)
	{
		$data = $this->db->select('purchase_requistion.*,
				purchase_requistion_item_mapping.description,
				projects.project_id,projects.project_title,projects.project_description,
				purchase_requistion_item_mapping.qty,
				xin_employees.first_name,
				xin_employees.last_name,
				xin_employees.email,
				xin_employees.signature,
				xin_companies.trading_name as c_name,
				xin_companies.logo as c_logo,
				xin_companies.address_1 as c_address1,
				xin_companies.address_2 as c_address2,
				xin_companies.city as c_city,
				xin_companies.state as c_state,
				xin_companies.zipcode as c_zipcode, 
				xin_companies.email as c_email,
				xin_companies.contact_number as c_number,
				xin_companies.company_id,
			')
			->from('purchase_requistion')
			->join('purchase_requistion_item_mapping', 'purchase_requistion.purchase_requistion_id =purchase_requistion_item_mapping.purchase_requistion_id', 'left')
			->join('product', 'purchase_requistion_item_mapping.product_id=product.product_id', 'left')
			->join('xin_employees', 'purchase_requistion.created_by=xin_employees.user_id', 'left')
			->join('projects', 'purchase_requistion.project_id=projects.project_id', 'left')
			->join('xin_companies', 'xin_employees.company_id = xin_companies.company_id', 'left')
			->where('purchase_requistion.purchase_requistion_id', $id)
			->get();
		return $data->result();
	}

	function read_get_po($id)
	{
		$query = $this->db->select('purchase_order.*,
									xin_employees.first_name,
									xin_employees.last_name,
									projects.project_title,
									xin_suppliers.supplier_name
									')
			->from('purchase_order')
			->join('purchase_order_item_mapping', 'purchase_order.purchase_order_id=purchase_order_item_mapping.porder_id', 'left')
			->join('xin_suppliers', 'purchase_order_item_mapping.supplier_id=xin_suppliers.supplier_id', 'left')
			->join('xin_employees', 'purchase_order.po_for=xin_employees.user_id', 'left')
			->join('projects', 'purchase_order.project_id=projects.project_id', 'left')
			->where('purchase_order.purchase_order_id', $id)
			->get();
		if ($query) {
			// return $this->db->last_query();
			return $query->result();
		} else {
			return FALSE;
		}

		// $query=	$this->db->select('purchase_requistion.*,users.first_name,users.last_name,conf_purchase_req.conf_sup_id,p.project_title,product.product_name,xin_suppliers.supplier_name')
		// 						->from('purchase_requistion')
		// 						->join('conf_purchase_req','purchase_requistion.purchase_requistion_id=conf_purchase_req.conf_pr_id')
		// 						->join('xin_suppliers','conf_purchase_req.conf_sup_id=xin_suppliers.supplier_id')
		// 						->join('projects p','p.project_id=purchase_requistion.project_id')
		// 						->join('product','conf_purchase_req.conf_item_id=product.product_id')
		// 						->join('users','purchase_requistion.customer_id=users.id')
		// 						->where('conf_purchase_req.conf_id',$id)
		// 						->get();
		// 						if($query){
		// 							// return $this->db->last_query();
		// 							return $query->result();	

		// 						}else{
		// 							return FALSE;
		// 						}
	}
	public function get_po_master($po_id)
	{
		return $this->db->select('
            po.*,
            sup.supplier_name,
            sup.address AS supplier_address,
            sup.phone AS supplier_phone,
            proj.project_title,
            emp.first_name,
            emp.last_name,
            emp.signature
        ')
			->from('purchase_order po')
			->join('xin_suppliers sup', 'po.supplier_id = sup.supplier_id', 'left')
			->join('projects proj', 'po.project_id = proj.project_id', 'left')
			->join('xin_employees emp', 'po.created_by = emp.user_id', 'left')
			->where('po.id', $po_id)
			->get()
			->row();
	}

	public function get_po_items($po_id)
	{
		return $this->db->select('
            poi.*,
            p.product_name
        ')
			->from('purchase_order_item_mapping poi')
			->join('product p', 'poi.product_id = p.product_id', 'left')
			->where('poi.po_id', $po_id)
			->get()
			->result();
	}


	function read_get_po1($id)
	{
		$query = $this->db->select('purchase_order.*,
					purchase_order.created_datetime as podate,
					xin_employees.first_name,
					xin_employees.last_name,
					xin_employees.contact_no as phone,
					projects.project_title,
					product.product_name,
					purchase_order_item_mapping.supplier_id,
					purchase_order_item_mapping.prd_price,
					purchase_order_item_mapping.prd_qtn,
					purchase_order_item_mapping.prd_total,
					purchase_order_item_mapping.sup_ref,
					purchase_order_item_mapping.terms,
					xin_suppliers.supplier_name,
					xin_suppliers.phone as supplier_phone,
					xin_suppliers.address as supplier_address,
					xin_suppliers.pincode as supplier_pincode,
					xin_employees.signature,
				')
			->from('purchase_order')
			->join('purchase_order_item_mapping', 'purchase_order.id=purchase_order_item_mapping.po_id', 'left')
			->join('product', 'purchase_order_item_mapping.product_id=product.product_id', 'left')
			->join('xin_suppliers', 'purchase_order_item_mapping.supplier_id=xin_suppliers.supplier_id', 'left')
			->join('projects', 'purchase_order.project_id=projects.project_id', 'left')
			->join('xin_employees', 'purchase_order.created_by=xin_employees.user_id', 'left')
			->where('purchase_order.id', $id)
			->get();

		if ($query) {
			return $query->result();
		} else {
			return FALSE;
		}
	}



	public function read_purchase_order($id)
	{
		$query = $this->db->select('po.*,
								  purchase_order_item_mapping.supplier_id,
								  purchase_order_item_mapping.porder_id,
								  p.project_title,
								  s.supplier_name,
								  s.address as supplier_address,
								  s.phone as supplier_phone,
								  s.pincode as supplier_pincode,

								  c.client_company_name,
								  c.client_phone,

								  u.first_name,u.last_name,u.contact_no as phone,
								
								')

			->join('projects p', 'p.project_id=po.project_id')
			// ->join('quotation q','p.quotation_no=q.quotation_no')
			->join('purchase_order_item_mapping', 'po.purchase_order_id=purchase_order_item_mapping.porder_id')
			->join('purchase_requistion', 'po.preq_id=purchase_requistion.purchase_requistion_id')
			->join('conf_purchase_req', 'purchase_requistion.purchase_requistion_id=conf_purchase_req.conf_pr_id')
			->join('xin_suppliers s', 'purchase_order_item_mapping.supplier_id=s.supplier_id')
			->join('clients c', 'purchase_requistion.customer_id=c.client_id')
			// ->join('xin_countries co','s.country_id=co.country_id')
			->join('xin_employees u', 'po.created_by=u.user_id')
			->where('conf_purchase_req.conf_id', $id)
			->get('purchase_order po');

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}

	function add_grn_data($data)
	{
		$this->db->insert('grn_tbl', $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}

	public function read_purchase_order1($id)
	{
		$query = $this->db->select('po.*,
																purchase_order_item_mapping.supplier_id,
																purchase_order_item_mapping.porder_id,
																SUM(purchase_order_item_mapping.prd_total) as total
																')

			// ->join('projects p','p.project_id=po.project_id')
			// ->join('quotation q','p.quotation_no=q.quotation_no')
			->join('purchase_order_item_mapping', 'po.purchase_order_id=purchase_order_item_mapping.porder_id')
			// ->join('xin_suppliers s','purchase_order_item_mapping.supplier_id=s.supplier_id')
			// ->join('clients c','po.customer_id=c.client_id')
			// ->join('xin_countries co','s.country_id=co.country_id')
			// ->join('users u','po.created_by=u.id')
			->where('po.purchase_order_id', $id)
			->get('purchase_order po');

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}

	public function get_purchase_order_items($id)
	{
		$query = $this->db->where('purchase_order_id', $id)->get('purchase_order_item_mapping');

		return $query->result();
	}
	public function get_purchase_requistion_items($id)
	{
		$query = $this->db->where('purchase_requistion_id', $id)->get('purchase_requistion_item_mapping');
		return $query->result();
	}
	public function update($data, $id)
	{
		$this->db->where('purchase_requistion_id', $id);
		if ($this->db->update('purchase_requistion', $data)) {
			return true;
		} else {
			return false;
		}
	}
	public function update_order($data, $id)
	{
		$this->db->where('purchase_order_id', $id);
		if ($this->db->update('purchase_order', $data)) {
			return true;
		} else {
			return false;
		}
	}
	public function delete_item_record($id)
	{

		$this->db->where('purchase_requistion_id', $id);
		$this->db->delete('purchase_requistion_item_mapping');
	}
	public function delete_order_item_record($id)
	{
		$this->db->where('po_id', $id);
		$this->db->delete('purchase_order_item_mapping');
	}
	public function delete_order_record($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('purchase_order');
	}
	public function delete_record($id)
	{
		$this->db->where('purchase_requistion_id', $id);
		$this->db->delete('purchase_requistion');
	}
	public function ajax_supplier_address_info($id)
	{
		$query = $this->db->where('supplier_id', $id)->get('xin_suppliers');
		return $query->result();
	}
	public function purchase_order_list()
	{
		// s.supplier_name,c.client_company_name,
		// purchase_order_item_mapping.supplier_id,purchase_order_item_mapping.purchase_order_id'
		// return $this->db->select('po.*,p.project_title,users.first_name,users.last_name,p.project_title')
		// 				->join('projects p','p.project_id=po.project_id')
		// 				// ->join('purchase_order_item_mapping','po.purchase_order_id=purchase_order_item_mapping.purchase_order_id')
		// 				// ->join('xin_suppliers s','purchase_order_item_mapping.supplier_id=s.supplier_id')
		// 				->join('users','po.customer_id=users.id')
		// 				->get('purchase_order po');

		return $this->db
			->group_by('conf_purchase_req.conf_sup_id,purchase_requistion.modified_datetime')
			->select('*,purchase_order.purchase_order_id,purchase_requistion.created_datetime as cdate')
			->from('conf_purchase_req')
			->join('purchase_requistion', 'conf_purchase_req.conf_pr_id=purchase_requistion.purchase_requistion_id')
			->join('purchase_order', 'conf_purchase_req.conf_pr_id=purchase_order.preq_id')
			// ->join('products','conf_purchase_reqconf_item_id=products.project_id')
			// ->order_by('conf_purchase_req.conf_sup_id')
			// ->join('users','purchase_requistion.customer_id=users.id')
			->get();
	}
	public function add_order($data)
	{
		$this->db->insert('purchase_order', $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}
	public function add_order_items($data)
	{
		$this->db->insert('purchase_order_item_mapping', $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}
	public function get_purchase_order_item($id)
	{
		$query = $this->db->select('po.*,p.product_name')
			->join('product p', 'po.product_id=p.product_id')
			->where('po.purchase_order_id', $id)
			->get('purchase_order_item_mapping po');
		return $query->result();
	}
	public function get_all_products()
	{
		$query = $this->db->get('product');
		return $query->result();
	}
	public function get_all_unFreeze_products()
	{
		$this->db->select("
			product.*,
			IFNULL(SUM(grn_items.accepted_qty), 0) AS total_grn_qty,
			(CAST(product.stock_qty AS DECIMAL(10,2)) + IFNULL(SUM(grn_items.accepted_qty), 0)) AS current_stock_qty
		");

		$this->db->from('product');
		$this->db->join('grn_items', 'product.product_id = grn_items.product_id', 'left');

		$this->db->group_by('product.product_id');

		// Only products where current stock > freeze_qty
		$this->db->having('current_stock_qty >= IFNULL(product.freeze_qty, 0)');

		$query = $this->db->get();
		return $query->result();
	}

	public function get_term_details($id)
	{
		$query = $this->db->select('q.term_condition_description')
			->join('quotation q', 'p.quotation_no=q.quotation_no')
			->where('p.project_id', $id)
			->get('projects p');
		return $query->result();
	}
	/*==========================================================================================
	 RFQ (Request For Quotation) Start
	==========================================================================================*/

	public function rfq_add($data)
	{
		$this->db->insert('rfq', $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}
	public function rfq_add_items($data)
	{
		$this->db->insert('rfq_item_mapping', $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}
	public function get_rfq()
	{
		$query = $this->db->select('rfq.*,xin_employees.first_name,p.project_title')
			->join('xin_employees', 'rfq.created_by=xin_employees.user_id')
			->join('projects p', 'p.project_id=rfq.project_id', 'left')
			->order_by('rfq.id', 'DESC')
			->get('rfq');
		return $query;
	}

	public function delete_rfq($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('rfq');
	}

	public function delete_rfq_item_record($id)
	{

		$this->db->where('id', $id);
		$this->db->delete('rfq_item_mapping');
	}
	public function get_rfq_data($id)
	{
		$data = $this->db->select('rfq.*,
				rfq_item_mapping.description,
				rfq_item_mapping.qty,
				projects.project_id,projects.project_title,projects.project_description,
				xin_employees.first_name,
				xin_employees.last_name,
				xin_employees.email,
				xin_employees.signature,
				xin_companies.trading_name as c_name,
				xin_companies.logo as c_logo,
				xin_companies.address_1 as c_address1,
				xin_companies.address_2 as c_address2,
				xin_companies.city as c_city,
				xin_companies.state as c_state,
				xin_companies.zipcode as c_zipcode, 
				xin_companies.email as c_email,
				xin_companies.contact_number as c_number,
				xin_companies.company_id,
			')
			->from('rfq')
			->join('rfq_item_mapping', 'rfq.id = rfq_item_mapping.rfq_id', 'left')
			->join('product', 'rfq_item_mapping.product_id=product.product_id', 'left')
			->join('xin_employees', 'rfq.created_by=xin_employees.user_id', 'left')
			->join('projects', 'rfq.project_id=projects.project_id', 'left')
			->join('xin_companies', 'xin_employees.company_id = xin_companies.company_id', 'left')
			->where('rfq.id', $id)
			->get();
		return $data->result();
	}
	public function read_rfq($id)
	{
		return $this->db->select('rfq.*,rfq.site_address as address1,xin_employees.first_name,xin_employees.last_name,p.project_title,rfq.status as pstatus')
			->join('xin_employees', 'rfq.customer_id=xin_employees.user_id', 'left')
			->join('projects p', 'p.project_id=rfq.project_id', 'left')
			->where('rfq.rfq_id', $id)
			->get('rfq')->result();
	}
	/*==========================================================================================
	 RFQ (Request For Quotation) End
	==========================================================================================*/
}
