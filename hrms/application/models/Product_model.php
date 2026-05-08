<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product_model extends CI_Model
{
	public function get_products()
	{
		return $this->db->get('product');
	}

	public function get_company_product_flt($cid)
	{

		$sql = 'SELECT * FROM product WHERE company_id = ?';
		$binds = array($cid);
		$query = $this->db->query($sql, $binds);
		return $query;
	}
	public function get_products_filtered($filters = [])
	{
		$this->db->select("
			product.*,
			xin_companies.trading_name AS company_name,
			product_categories.name AS category,
			product_brands.name AS brand,
			product_item_types.name AS item_type,

			IFNULL(SUM(grn_items.accepted_qty), 0) AS total_grn_qty,

			(product.stock_qty + IFNULL(SUM(grn_items.accepted_qty), 0)) AS current_stock_qty
		");

		$this->db->from('product');

		$this->db->join('xin_companies', 'product.company_id = xin_companies.company_id', 'left');
		$this->db->join('product_categories', 'product.category_id = product_categories.id', 'left');
		$this->db->join('product_brands', 'product.brand_id = product_brands.id', 'left');
		$this->db->join('product_item_types', 'product.product_type_id = product_item_types.id', 'left');
		$this->db->join('grn_items', 'product.product_id = grn_items.product_id', 'left');

		if (!empty($filters['product_type'])) {
			$this->db->where('product.product_type', $filters['product_type']);
		}

		if (!empty($filters['company_id'])) {
			$this->db->where('product.company_id', $filters['company_id']);
		}

		if (!empty($filters['category'])) {
			$this->db->where('product.category_id', $filters['category']);
		}

		if (!empty($filters['brand'])) {
			$this->db->where('product.brand_id', $filters['brand']);
		}

		if (!empty($filters['item_type'])) {
			$this->db->where('product.product_type_id', $filters['item_type']);
		}

		$this->db->group_by('product.product_id');

		return $this->db->get();
	}


	public function add_product($data)
	{
		$this->db->insert('product', $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}
	public function read_product($id)
	{
		$q = $this->db->select('product.*, xin_companies.trading_name as company_name')
			->from('product')
			->join('xin_companies', 'product.company_id = xin_companies.company_id', 'left')
			->where('product.product_id', $id)
			->get();
		return $q->result();
	}
	public function update($data, $id)
	{
		$this->db->where('product_id', $id);
		if ($this->db->update('product', $data)) {
			return true;
		} else {
			return false;
		}
	}
	public function delete_record($id)
	{
		$this->db->where('product_id', $id);
		$this->db->delete('product');
		return true;
	}
	public function get_supplier_name()
	{
		$q = $this->db->get('xin_suppliers');
		return $q->result();
	}

	public function get_company()
	{
		$q = $this->db->get('xin_companies');
		if ($q) {
			return $q->result_array();
		}
	}



	public function inventory_list()
	{
		$query = $this->db
			->select('grn_master.*, warehouse.w_name, purchase_order.po_no,xin_employees.first_name')
			->from('grn_master')
			->join('warehouse', 'grn_master.warehouse_id = warehouse.w_id', 'left')
			->join('purchase_order', 'grn_master.po_id = purchase_order.id', 'left')
			->join('xin_employees', 'grn_master.created_by = xin_employees.user_id', 'left')
			->get();

		return $query;
	}
	/*===============================================================
					Constants Start
	===============================================================*/
	// BRAND
	public function get_brands()
	{
		return $this->db->get('product_brands');
	}

	public function add_brand($data)
	{
		return $this->db->insert('product_brands', $data);
	}

	public function read_brand($id)
	{
		return $this->db->get_where('product_brands', ['id' => $id])->result();
	}

	public function update_brand_record($data, $id)
	{
		return $this->db->where('id', $id)->update('product_brands', $data);
	}

	public function delete_brand_record($id)
	{
		return $this->db->where('id', $id)->delete('product_brands');
	}

	// CATEGORY
	public function get_categories()
	{
		return $this->db->get('product_categories');
	}

	public function add_category($data)
	{
		return $this->db->insert('product_categories', $data);
	}

	public function read_category($id)
	{
		return $this->db->get_where('product_categories', ['id' => $id])->result();
	}

	public function update_category_record($data, $id)
	{
		return $this->db->where('id', $id)->update('product_categories', $data);
	}

	public function delete_category_record($id)
	{
		return $this->db->where('id', $id)->delete('product_categories');
	}
	// ITEM TYPE
	public function get_item_types()
	{
		return $this->db->get('product_item_types');
	}

	public function add_item_type($data)
	{
		return $this->db->insert('product_item_types', $data);
	}

	public function read_item_type($id)
	{
		return $this->db->get_where('product_item_types', ['id' => $id])->result();
	}

	public function update_item_type_record($data, $id)
	{
		return $this->db->where('id', $id)->update('product_item_types', $data);
	}

	public function delete_item_type_record($id)
	{
		return $this->db->where('id', $id)->delete('product_item_types');
	}
	/*===============================================================
					Constants End
	===============================================================*/
	/*===============================================================
					Warehouse Module Start
	===============================================================*/
	public function add_warehouse($data)
	{
		$this->db->insert('warehouse', $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}

	public function get_warehouse()
	{
		return $this->db->select('warehouse.*,xin_companies.trading_name as organization,xin_companies.company_id')
			->from('warehouse')
			->join('xin_companies', 'warehouse.org_id=xin_companies.company_id')
			->get();
	}

	public function read_warehouse($id)
	{
		$q = $this->db->where('w_id', $id)->get('warehouse');
		return $q->result();
	}

	public function update_warehouse($data, $id)
	{
		$this->db->where('w_id', $id);
		if ($this->db->update('warehouse', $data)) {
			return true;
		} else {
			return false;
		}
	}

	public function delete_warehouse($id)
	{
		$this->db->where('w_id', $id);
		$this->db->delete('warehouse');
		return true;
	}

	// Get all projects
	public function get_projects()
	{
		return $this->db->get('projects');
	}

	// Read single project
	public function read_project($id)
	{
		return $this->db->where('project_id', $id)
			->get('projects')
			->result();
	}

	// Add project
	public function add_project($data)
	{
		return $this->db->insert('projects', $data);
	}

	// Update project
	public function update_project($data, $id)
	{
		$this->db->where('project_id', $id);
		return $this->db->update('projects', $data);
	}

	// Delete project
	public function delete_project($id)
	{
		$this->db->where('project_id', $id);
		return $this->db->delete('projects');
	}



	/*===============================================================
					Warehouse Module End
	===============================================================*/
	/*public function inventory_list(){
		$this->db->select('purchase_order.*,
							purchase_requistion_item_mapping.supplier_id,
							purchase_requistion_item_mapping.purchase_requistion_id,
							purchase_requistion_item_mapping.qty,
							purchase_requistion_item_mapping.unit_price,
							purchase_requistion_item_mapping.total_amount,
							product.product_id,
							product.product_name,
							users.id,users.first_name,users.last_name,
							projects.project_title,projects.project_id,
							clients.client_id,clients.client_company_name,
							xin_suppliers.supplier_id,xin_suppliers.supplier_name,
							purchase_requistion.purchase_requistion_id,
							purchase_requistion.project_id,
							purchase_requistion.status,
							purchase_requistion.created_by,
						    purchase_requistion.warehouse_id,
							warehouse.w_id,
							warehouse.w_name')
				//  ->distinct()
				 ->join('projects','purchase_order.project_id=projects.project_id')
				 ->join('clients','purchase_order.customer_id=clients.client_id')
				 ->join('xin_suppliers','purchase_requistion_item_mapping.supplier_id=xin_suppliers.supplier_id')
				 ->join('purchase_requistion','purchase_order.project_id=purchase_requistion.project_id')
				 ->join('users','purchase_requistion.created_by=users.id')
				 ->join('purchase_requistion_item_mapping','purchase_requistion.purchase_requistion_id=purchase_requistion_item_mapping.purchase_requistion_id')
				 ->join('product','purchase_requistion_item_mapping.product_id=product.product_id')
				 ->join('warehouse','purchase_requistion.warehouse_id=warehouse.w_id');

		$this->db->select('purchase_order.*,
						   users.id,users.first_name,users.last_name,
						   product.product_id,product.product_name
						')
				 ->join('purchase_order_item_mapping','purchase_order.purchase_order_id =purchase_order_item_mapping.purchase_order_id')
				 ->join('product','product.product_id =purchase_order_item_mapping.product_id')
				 ->join('users','purchase_order.created_by=users.id');
		 ->join('warehouse','purchase_requistion.warehouse_id=warehouse.w_id');

		$query=$this->db->get('purchase_order');
		$this->db->select('
							pr.*,
							product.product_id,
							product.product_name, 
							projects.project_title,
							projects.project_id,
							users.id as user_id,
							users.first_name,
							users.last_name,
							purchase_requistion_item_mapping.purchase_requistion_id,
							warehouse.w_id,
							warehouse.w_name,
							clients.client_id,
							clients.client_company_name,
							purchase_order.project_id,
							purchase_order_item_mapping.purchase_order_id,
							purchase_order_item_mapping.qty,
							purchase_order_item_mapping.unit_price,
							purchase_order_item_mapping.total_amount,
							xin_suppliers.supplier_id,
							xin_suppliers.supplier_name'
						)
						->join('purchase_requistion_item_mapping', 'pr.purchase_requistion_id = purchase_requistion_item_mapping.purchase_requistion_id')
						->join('projects', 'pr.project_id = projects.project_id')
						->join('warehouse', 'pr.warehouse_id = warehouse.w_id')
						->join('clients', 'pr.customer_id = clients.client_id')
						->join('purchase_order', 'pr.project_id = purchase_order.project_id')
						->join('users', 'pr.created_by = users.id')
						->join('purchase_order_item_mapping', 'purchase_order.purchase_order_id = purchase_order_item_mapping.purchase_order_id')
						->join('product', 'purchase_requistion_item_mapping.product_id = product.product_id')
						->join('xin_suppliers', 'purchase_requistion_item_mapping.supplier_id = xin_suppliers.supplier_id');

						$query = $this->db->get('purchase_requistion pr');

		$this->db->select('DISTINCT(purchase_order_item_mapping.purchase_order_id),
							product.product_id,
							product.product_name, 
							projects.project_title,
							projects.project_id,
							projects.project_sn,
							users.id as user_id,
							users.first_name,
							users.last_name,
							warehouse.w_id,
							warehouse.w_name,
							clients.client_id,
							clients.client_company_name,
							clients.f_name,
							purchase_order.*,
							purchase_order_item_mapping.purchase_order_id,
							purchase_order_item_mapping.qty,
							purchase_order_item_mapping.unit_price,
							purchase_order_item_mapping.total_amount,
							xin_suppliers.supplier_id,
							xin_suppliers.supplier_name')
							->join('projects', 'po.project_id = projects.project_id')
						->join('warehouse', 'po.warehouse_id = warehouse.w_id')
						->join('clients', 'po.customer_id = clients.client_id')
						->join('purchase_order', 'po.project_id = purchase_order.project_id')
						->join('users', 'po.created_by = users.id')
						->join('purchase_order_item_mapping', 'purchase_order.purchase_order_id = purchase_order_item_mapping.purchase_order_id')
						->join('product', 'purchase_order_item_mapping.product_id = product.product_id')
						->join('xin_suppliers', 'purchase_order_item_mapping.supplier_id = xin_suppliers.supplier_id');
						$query = $this->db->get('purchase_order po');

		return $query; 

		$query=$this->db->select('*,purchase_order.porder_id as purchase_id,
															warehouse.w_name,
															purchase_order_item_mapping.prd_qtn,
															purchase_order_item_mapping.recive_qtn,
															xin_suppliers.supplier_name')
							->from('purchase_order')
							->join('purchase_order_item_mapping','purchase_order.purchase_order_id=purchase_order_item_mapping.porder_id')
							->join('warehouse','purchase_order_item_mapping.warehouse=warehouse.w_id')
							->join('xin_suppliers','purchase_order_item_mapping.supplier_id=xin_suppliers.supplier_id')
							->get();
							// ->join('conf_purchase_req','')
							return $query;

		$query = $this->db
			->select('grn_tbl.*, 
						  IF(grn_tbl.whouse = "p", CONCAT("PROJECT/", projects.project_title), CONCAT("WH/", warehouse.w_name)) AS warehouse_name,
						  projects.project_id,
						  purchase_order.purchase_order_id,
						  product.product_name, 
						  CONCAT("Supplier/", xin_suppliers.supplier_name) AS supplier_name, 
						  SUM(grn_item_mapping.qty_rec) as total_qty_rec, 
						  SUM(grn_item_mapping.qty_need) as total_qty_need, 
						  SUM(grn_item_mapping.qty_rem) as total_qty_rem,
						  grn_item_mapping.prd_rec_date,
						  CONCAT(xin_employees.first_name, " ", xin_employees.last_name) as emp_name') // Concatenate first and last names
			->from('grn_tbl')
			->join('grn_item_mapping', 'grn_tbl.grn_id = grn_item_mapping.grn_id', 'left')
			->join('purchase_order', 'grn_tbl.po_number = purchase_order.purchase_order_id', 'left')
			->join('xin_employees', 'purchase_order.po_for = xin_employees.user_id')
			->join('projects', 'purchase_order.project_id = projects.project_id', 'left')
			->join('warehouse', 'grn_tbl.whouse = warehouse.w_id', 'left')
			->join('product', 'grn_item_mapping.prd_id = product.product_id', 'left')
			->join('xin_suppliers', 'grn_item_mapping.sup_id = xin_suppliers.supplier_id', 'left')
			->group_by('grn_item_mapping.prd_id, warehouse.w_id') // Assuming grn_id is the primary key of grn_tbl
			->get();
	}*/
}
