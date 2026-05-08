<?php
defined('BASEPATH') or exit('No direct script access allowed');
class roles_model extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_user_roles()
	{
		return $this->db->get("xin_user_roles");
	}

	public function read_role_information($id)
	{

		$sql = 'SELECT * FROM xin_user_roles WHERE role_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}


	// Function to add record in table
	public function add($data)
	{
		$this->db->insert('xin_user_roles', $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}

	public function add_role_in_role_table($data)
	{
		$this->db->insert('roles', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	// Function to Delete selected record from table
	public function delete_record($id)
	{
		$this->db->where('role_id', $id);
		$this->db->delete('xin_user_roles');

		$this->db->where('role_id', $id);
		$this->db->delete('roles');
	}

	// Function to update record in table
	public function update_record($data, $id)
	{

		$this->db->where('role_id', $id);
		if ($this->db->update('xin_user_roles', $data)) {
			return true;
		} else {
			return false;
		}
	}

	public function update_record_role_table($data, $id)
	{
		$this->db->where('role_id', $id);
		if ($this->db->update('roles', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// get all user roles
	public function all_user_roles()
	{
		$query = $this->db->query("SELECT * from xin_user_roles");
		return $query->result();
	}

	/* ====================================================
	User aceess Table
	 ==================================================== */
	public function get_user_access()
	{
		return $this->db->get("user_access");
	}
	public function get_user_access_by_role($id)
	{
		$sql = 'SELECT * FROM user_access WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}
	public function add_user_access($data)
	{
		$this->db->insert('user_access', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
	public function delete_user_access($id)
	{
		$this->db->where('employee_id', $id);
		$this->db->delete('user_access');
	}
	// public function update_user_access($data, $id)
	// {
	// 	$this->db->where('employee_id', $id);
	// 	if ($this->db->update('user_access', $data)) {
	// 		return true;
	// 	} else {
	// 		return false;
	// 	}
	// }
	public function update_user_access($data, $id)
	{
		// Check if record exists
		$this->db->where('employee_id', $id);
		$query = $this->db->get('user_access');

		if ($query->num_rows() > 0) {

			$this->db->where('employee_id', $id);
			return $this->db->update('user_access', $data);
		} else {

			$data['employee_id'] = $id;
			return $this->db->insert('user_access', $data);
		}
	}
}
