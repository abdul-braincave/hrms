<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Supplier_model extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	public function get_supplier()
	{
		return $this->db->get("xin_suppliers");
	}
	public function get_company_supplier($id)
	{

		$sql = 'SELECT * FROM xin_suppliers WHERE company_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	public function add($data)
	{
		$this->db->insert('xin_suppliers', $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}
	public function read_supplier_information($id)
	{
		$sql = 'SELECT * FROM xin_suppliers  WHERE supplier_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);
		if ($query->num_rows() == 1) {
			return $query->result();
		} else {
			return null;
		}
	}
	public function update_record($data, $id)
	{
		$this->db->where('supplier_id', $id);
		if ($this->db->update('xin_suppliers', $data)) {
			return true;
		} else {
			return false;
		}
	}
	public function delete_record($id)
	{
		if (empty($id)) {
			return false;
		}

		$this->db->where('supplier_id', $id);
		$result = $this->db->delete('xin_suppliers');

		if ($result && $this->db->affected_rows() > 0) {
			return true;
		}

		return false;
	}
}
