<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Employees_model extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// get all employes
	public function get_employees()
	{
		// return $this->db->order_by('is_active', 'DESC')->order_by('user_id', 'ASC')->get("xin_employees");
		return $this->db
			->order_by('is_active', 'DESC')
			->order_by('CAST(SUBSTRING(employee_id, 2) AS UNSIGNED)', 'ASC', FALSE)
			->order_by('LEFT(employee_id, 1)', 'ASC', FALSE)
			->get('xin_employees');
	}
	public function insert_salary_breakdown($data)
	{
		return $this->db->insert('xin_employee_salary_breakdown', $data);
	}
	public function get_salary_breakdown($employee_id)
	{
		return $this->db->where('employee_id', $employee_id)->get('xin_employee_salary_breakdown');
	}
	// get all my team employes > not super admin
	public function get_employees_my_team($cid)
	{

		$sql = 'SELECT * FROM xin_employees WHERE user_id != ? and reports_to = ?';
		$binds = array(1, $cid);
		$query = $this->db->query($sql, $binds);
		return $query;
	}
	// get all employes > not super admin
	public function get_employees_for_other($cid)
	{

		$sql = 'SELECT * FROM xin_employees WHERE user_id != ? and company_id = ? ORDER BY is_active DESC,user_id ASC';
		$binds = array(1, $cid);
		$query = $this->db->query($sql, $binds);
		return $query;
	}
	// get all employes > not super admin
	public function get_employees_for_location($cid)
	{

		$sql = 'SELECT * FROM xin_employees WHERE user_id != ? and location_id = ? ORDER BY is_active DESC,user_id ASC';
		$binds = array(1, $cid);
		$query = $this->db->query($sql, $binds);
		return $query;
	}
	// get all employes|company>
	public function get_company_employees_flt($cid)
	{

		$sql = 'SELECT * FROM xin_employees WHERE company_id = ? ORDER BY is_active DESC,user_id ASC';
		$binds = array($cid);
		$query = $this->db->query($sql, $binds);
		return $query;
	}
	// get all employes|company>
	public function get_company_employee_flt($cid, $employee_id)
	{
		if ($cid == 0 && $employee_id == 0) {
			$sql = 'SELECT * FROM xin_employees ORDER BY is_active DESC,user_id ASC';
		} elseif ($cid != 0 && $employee_id == 0) {
			$sql = 'SELECT * FROM xin_employees WHERE company_id = ? ORDER BY is_active DESC,user_id ASC';
			$binds = array($cid);
		} else {
			$sql = 'SELECT * FROM xin_employees WHERE company_id = ? and user_id = ? ORDER BY is_active DESC,user_id ASC';
			$binds = array($cid, $employee_id);
		}
		$query = $this->db->query($sql, $binds);
		return $query;
	}
	// get all MY TEAM employes
	public function get_my_team_employees($reports_to)
	{

		$sql = 'SELECT * FROM xin_employees WHERE reports_to = ? ORDER BY is_active DESC,user_id ASC';
		$binds = array($reports_to);
		$query = $this->db->query($sql, $binds);
		return $query;
	}
	// get all employes>company|location >
	public function get_company_location_employees_flt($cid, $lid)
	{

		$sql = 'SELECT * FROM xin_employees WHERE company_id = ? and location_id = ? ORDER BY is_active DESC,user_id ASC';
		$binds = array($cid, $lid);
		$query = $this->db->query($sql, $binds);
		return $query;
	}
	// get all employes>company|location|department >
	public function get_company_location_department_employees_flt($cid, $lid, $dep_id)
	{

		$sql = 'SELECT * FROM xin_employees WHERE company_id = ? and location_id = ? and department_id = ? ORDER BY is_active DESC,user_id ASC';
		$binds = array($cid, $lid, $dep_id);
		$query = $this->db->query($sql, $binds);
		return $query;
	}
	// get all employes>company|location|department|designation >
	public function get_company_location_department_designation_employees_flt($cid, $lid, $dep_id, $des_id)
	{

		$sql = 'SELECT * FROM xin_employees WHERE company_id = ? and location_id = ? and department_id = ? and designation_id = ? ORDER BY is_active DESC,user_id ASC';
		$binds = array($cid, $lid, $dep_id, $des_id);
		$query = $this->db->query($sql, $binds);
		return $query;
	}

	// get all employes >
	public function get_employees_payslip($month_year)
	{
		$month_year = '01-' . $month_year;

		$this->db->select('*')
			->from('xin_employees')
			->where('user_role_id !=', 1)
			->where('date_of_joining <', "DATE_ADD(STR_TO_DATE('{$month_year}', '%d-%m-%Y'), INTERVAL 1 MONTH)", FALSE)
			->order_by('is_active', 'DESC')
			->order_by('CAST(SUBSTRING(employee_id, 2) AS UNSIGNED)', 'ASC', FALSE)
			->order_by('LEFT(employee_id, 1)', 'ASC', FALSE);
		$query = $this->db->get();
		return $query;
	}

	// get employes
	public function get_attendance_employees()
	{

		$sql = 'SELECT * FROM xin_employees WHERE is_active = ? ORDER BY is_active DESC,user_id ASC';
		$binds = array(1);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	// get employes with location
	public function get_attendance_location_employees($location_id)
	{

		$sql = 'SELECT * FROM xin_employees WHERE location_id = ? and is_active = ? ORDER BY is_active DESC,user_id ASC';
		$binds = array($location_id, 1);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	// get employes with location and projects
	public function get_attendance_location_projects_employees($location_id, $project_id)
	{
		$this->db->select('*');
		$this->db->join('projects_assigned', 'projects_assigned.projectsassigned_userid = xin_employees.user_id');
		if (!empty($location_id)) {
			$this->db->where('xin_employees.location_id', $location_id);
		}
		$this->db->where('projects_assigned.projectsassigned_projectid', $project_id);
		$query = $this->db->get('xin_employees');

		return $query;
	}

	// get total number of employees
	public function get_total_employees()
	{
		$query = $this->db->get("xin_employees");
		return $query->num_rows();
	}

	public function read_employee_information($id)
	{

		$sql = 'SELECT * FROM xin_employees WHERE user_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// check employeeID
	public function check_employee_id($id)
	{

		$sql = 'SELECT * FROM xin_employees WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);
		return $query->num_rows();
	}
	// check old password
	public function check_old_password($old_password, $user_id)
	{

		$sql = 'SELECT * FROM xin_employees WHERE user_id = ?';
		$binds = array($user_id);
		$query = $this->db->query($sql, $binds);
		//$rw_password = $query->result();
		$options = array('cost' => 12);
		$password_hash = password_hash($old_password, PASSWORD_BCRYPT, $options);
		if ($query->num_rows() > 0) {
			$rw_password = $query->result();
			if (password_verify($old_password, $rw_password[0]->password)) {
				return 1;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}
	// check username
	public function check_employee_username($id)
	{

		$sql = 'SELECT * FROM xin_employees WHERE username = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);
		return $query->num_rows();
	}
	// check email
	public function check_employee_email($id)
	{

		$sql = 'SELECT * FROM xin_employees WHERE email = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);
		return $query->num_rows();
	}

	// Function to add record in table
	public function add($data)
	{
		$this->db->insert('xin_employees', $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}
	public function formCheckUnique($field, $value, $table)
	{
		$this->db->where($field, $value);
		$query = $this->db->get($table);

		return $query->num_rows() > 0; // true if exists
	}

	// Function to Delete selected record from table
	public function delete_record($id)
	{
		$this->db->where('user_id', $id);
		$this->db->delete('xin_employees');

		$this->db->where('id', $id);
		$this->db->delete('users');
	}

	/*  Update Employee Record */

	// Function to update record in table
	public function update_record($data, $id)
	{
		$this->db->where('user_id', $id);
		if ($this->db->update('xin_employees', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to update record in table > basic_info
	public function basic_info($data, $id)
	{
		$this->db->where('user_id', $id);
		if ($this->db->update('xin_employees', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to update record in table > change_password
	public function change_password($data, $id)
	{
		$this->db->where('user_id', $id);
		if ($this->db->update('xin_employees', $data)) {
			return true;
		} else {
			return false;
		}
	}
	//ch
	public function update_extra_hours_status($data, $id)
	{
		$this->db->where('user_id', $id);
		if ($this->db->update('xin_employees', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to update record in table > social_info
	public function social_info($data, $id)
	{
		$this->db->where('user_id', $id);
		if ($this->db->update('xin_employees', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to update record in table > profile picture
	public function profile_picture($data, $id)
	{
		$this->db->where('user_id', $id);
		if ($this->db->update('xin_employees', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to add record in table > contact_info
	public function contact_info_add($data)
	{
		$this->db->insert('xin_employee_contacts', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	// Function to update record in table > contact_info
	public function contact_info_update($data, $id)
	{
		$this->db->where('contact_id', $id);
		if ($this->db->update('xin_employee_contacts', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to update record in table > document_info_update
	public function document_info_update($data, $id)
	{
		$this->db->where('document_id', $id);
		if ($this->db->update('xin_employee_documents', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to update record in table > document_info_update
	public function img_document_info_update($data, $id)
	{
		$this->db->where('immigration_id', $id);
		if ($this->db->update('xin_employee_immigration', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to add record in table > document info
	public function document_info_add($data)
	{
		$this->db->insert('xin_employee_documents', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	// Function to add record in table > immigration info
	public function immigration_info_add($data)
	{
		$this->db->insert('xin_employee_immigration', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}


	// Function to add record in table > qualification_info_add
	public function qualification_info_add($data)
	{
		$this->db->insert('xin_employee_qualification', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	// Function to update record in table > qualification_info_update
	public function qualification_info_update($data, $id)
	{
		$this->db->where('qualification_id', $id);
		if ($this->db->update('xin_employee_qualification', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to add record in table > work_experience_info_add
	public function work_experience_info_add($data)
	{
		$this->db->insert('xin_employee_work_experience', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	// Function to update record in table > work_experience_info_update
	public function work_experience_info_update($data, $id)
	{
		$this->db->where('work_experience_id', $id);
		if ($this->db->update('xin_employee_work_experience', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to add record in table > bank_account_info_add
	public function bank_account_info_add($data)
	{
		$this->db->insert('xin_employee_bankaccount', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
	// Function to add record in table > security level info_add
	public function security_level_info_add($data)
	{
		$this->db->insert('xin_employee_security_level', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	// Function to update record in table > bank_account_info_update
	public function bank_account_info_update($data, $id)
	{
		$this->db->where('bankaccount_id', $id);
		if ($this->db->update('xin_employee_bankaccount', $data)) {
			return true;
		} else {
			return false;
		}
	}
	// Function to update record in table > security_level_info_update
	public function security_level_info_update($data, $id)
	{
		$this->db->where('security_level_id', $id);
		if ($this->db->update('xin_employee_security_level', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to add record in table > contract_info_add
	public function contract_info_add($data)
	{
		$this->db->insert('xin_employee_contract', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	//for current contact > employee
	public function check_employee_contact_current($id)
	{

		$sql = 'SELECT * FROM xin_employee_contacts WHERE employee_id = ? and contact_type = ? limit 1';
		$binds = array($id, 'current');
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	//for permanent contact > employee
	public function check_employee_contact_permanent($id)
	{

		$sql = 'SELECT * FROM xin_employee_contacts WHERE employee_id = ? and contact_type = ? limit 1';
		$binds = array($id, 'permanent');
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// get current contacts by id
	public function read_contact_info_current($id)
	{

		$sql = 'SELECT * FROM xin_employee_contacts WHERE contact_id = ? and contact_type = ? limit 1';
		$binds = array($id, 'current');
		$query = $this->db->query($sql, $binds);

		$row = $query->row();
		return $row;
	}

	// get permanent contacts by id
	public function read_contact_info_permanent($id)
	{

		$sql = 'SELECT * FROM xin_employee_contacts WHERE contact_id = ? and contact_type = ? limit 1';
		$binds = array($id, 'permanent');
		$query = $this->db->query($sql, $binds);

		$row = $query->row();
		return $row;
	}

	// Function to update record in table > contract_info_update
	public function contract_info_update($data, $id)
	{
		$this->db->where('contract_id', $id);
		if ($this->db->update('xin_employee_contract', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to add record in table > leave_info_add
	public function leave_info_add($data)
	{
		$this->db->insert('xin_employee_leave', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
	// Function to update record in table > leave_info_update
	public function leave_info_update($data, $id)
	{
		$this->db->where('leave_id', $id);
		if ($this->db->update('xin_employee_leave', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to add record in table > shift_info_add
	public function shift_info_add($data)
	{
		$this->db->insert('xin_employee_shift', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	// Function to update record in table > shift_info_update
	public function shift_info_update($data, $id)
	{
		$this->db->where('emp_shift_id', $id);
		if ($this->db->update('xin_employee_shift', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// Function to add record in table > location_info_add
	public function location_info_add($data)
	{
		$this->db->insert('xin_employee_location', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	// Function to update record in table > location_info_update
	public function location_info_update($data, $id)
	{
		$this->db->where('office_location_id', $id);
		if ($this->db->update('xin_employee_location', $data)) {
			return true;
		} else {
			return false;
		}
	}

	// get all office shifts 
	public function all_office_shifts()
	{
		$query = $this->db->query("SELECT * from xin_office_shift");
		return $query->result();
	}

	// get contacts
	public function set_employee_contacts($id)
	{

		$sql = 'SELECT * FROM xin_employee_contacts WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// get documents
	public function set_employee_documents($id)
	{

		$sql = 'SELECT * FROM xin_employee_documents WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// get documents
	public function get_documents_expired_all()
	{

		$curr_date = date('Y-m-d');
		$query = $this->db->query("SELECT * from xin_employee_documents where date_of_expiry < '" . $curr_date . "' ORDER BY `date_of_expiry` asc");
		return $query;
	}
	// user/
	public function get_user_documents_expired_all($employee_id)
	{

		$curr_date = date('Y-m-d');
		$query = $this->db->query("SELECT * from xin_employee_documents where employee_id = '" . $employee_id . "' and date_of_expiry < '" . $curr_date . "' ORDER BY `date_of_expiry` asc");
		return $query;
	}
	// get immigration documents
	public function get_img_documents_expired_all()
	{

		$curr_date = date('Y-m-d');
		$query = $this->db->query("SELECT * from xin_employee_immigration where expiry_date < '" . $curr_date . "' ORDER BY `expiry_date` asc");
		return $query;
	}
	//user // get immigration documents
	public function get_user_img_documents_expired_all($employee_id)
	{

		$curr_date = date('Y-m-d');
		$query = $this->db->query("SELECT * from xin_employee_immigration where employee_id = '" . $employee_id . "' and expiry_date < '" . $curr_date . "' ORDER BY `expiry_date` asc");
		return $query;
	}
	public function company_license_expired_all()
	{
		$curr_date = date('Y-m-d');
		$query = $this->db->query("SELECT * from xin_company_documents where expiry_date < '" . $curr_date . "' ORDER BY `expiry_date` asc");
		return $query;
	}
	public function get_company_license_expired($company_id)
	{

		$curr_date = date('Y-m-d');
		$sql = "SELECT * FROM xin_company_documents WHERE expiry_date < '" . $curr_date . "' and company_id = ?";
		$binds = array($company_id);
		$query = $this->db->query($sql, $binds);
		return $query;
	}
	// assets warranty all
	public function warranty_assets_expired_all()
	{
		$curr_date = date('Y-m-d');
		$query = $this->db->query("SELECT * from xin_assets where warranty_end_date < '" . $curr_date . "' ORDER BY `warranty_end_date` asc");
		return $query;
	}
	// user assets warranty all
	public function user_warranty_assets_expired_all($employee_id)
	{
		$curr_date = date('Y-m-d');
		$query = $this->db->query("SELECT * from xin_assets where employee_id = '" . $employee_id . "' and warranty_end_date < '" . $curr_date . "' ORDER BY `warranty_end_date` asc");
		return $query;
	}
	// company assets warranty all
	public function company_warranty_assets_expired_all($company_id)
	{
		$curr_date = date('Y-m-d');
		$query = $this->db->query("SELECT * from xin_assets where company_id = '" . $company_id . "' and warranty_end_date < '" . $curr_date . "' ORDER BY `warranty_end_date` asc");
		return $query;
	}
	// get immigration
	public function set_employee_immigration($id)
	{

		$sql = 'SELECT * FROM xin_employee_immigration WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// get employee qualification
	public function set_employee_qualification($id)
	{

		$sql = 'SELECT * FROM xin_employee_qualification WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// get employee work experience
	public function set_employee_experience($id)
	{

		$sql = 'SELECT * FROM xin_employee_work_experience WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// get employee bank account
	public function set_employee_bank_account($id)
	{

		$sql = 'SELECT * FROM xin_employee_bankaccount WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	// get employee bank account
	public function set_employee_security_level($id)
	{

		$sql = 'SELECT * FROM xin_employee_security_level WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	// get employee bank account > Last
	public function get_employee_bank_account_last($id)
	{

		$sql = 'SELECT * FROM xin_employee_bankaccount WHERE employee_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// get employee contract
	public function set_employee_contract($id)
	{

		$sql = 'SELECT * FROM xin_employee_contract WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// get employee office shift
	public function set_employee_shift($id)
	{

		$sql = 'SELECT * FROM xin_employee_shift WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// get employee leave
	public function set_employee_leave($id)
	{

		$sql = 'SELECT * FROM xin_employee_leave WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// get employee location
	public function set_employee_location($id)
	{

		$sql = 'SELECT * FROM xin_employee_location WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// get document type by id
	public function read_document_type_information($id)
	{

		$sql = 'SELECT * FROM xin_document_type WHERE document_type_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// contract type
	public function read_contract_type_information($id)
	{

		$sql = 'SELECT * FROM xin_contract_type WHERE contract_type_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// contract employee
	public function read_contract_information($id)
	{

		$sql = 'SELECT * FROM xin_employee_contract WHERE contract_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// office shift
	public function read_shift_information($id)
	{

		$sql = 'SELECT * FROM xin_office_shift WHERE office_shift_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}



	// get all contract types
	public function all_contract_types()
	{
		$query = $this->db->query("SELECT * from xin_contract_type");
		return $query->result();
	}

	// get all contracts
	public function all_contracts()
	{
		$query = $this->db->query("SELECT * from xin_employee_contract");
		return $query->result();
	}

	// get all document types
	public function all_document_types()
	{
		$query = $this->db->query("SELECT * from xin_document_type");
		return $query->result();
	}

	// get all education level
	public function all_education_level()
	{
		$query = $this->db->query("SELECT * from xin_qualification_education_level");
		return $query->result();
	}

	// get education level by id
	public function read_education_information($id)
	{

		$sql = 'SELECT * FROM xin_qualification_education_level WHERE education_level_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// get all qualification languages
	public function all_qualification_language()
	{
		$query = $this->db->query("SELECT * from xin_qualification_language");
		return $query->result();
	}

	// get languages by id
	public function read_qualification_language_information($id)
	{

		$sql = 'SELECT * FROM xin_qualification_language WHERE language_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// get all qualification skills
	public function all_qualification_skill()
	{
		$query = $this->db->query("SELECT * from xin_qualification_skill");
		return $query->result();
	}

	// get qualification by id
	public function read_qualification_skill_information($id)
	{

		$sql = 'SELECT * FROM xin_qualification_skill WHERE skill_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// get contacts by id
	public function read_contact_information($id)
	{

		$sql = 'SELECT * FROM xin_employee_contacts WHERE contact_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// get documents by id
	public function read_document_information($id)
	{

		$sql = 'SELECT * FROM xin_employee_documents WHERE document_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// get documents by id
	public function read_imgdocument_information($id)
	{

		$sql = 'SELECT * FROM xin_employee_immigration WHERE immigration_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// get qualifications by id
	public function read_qualification_information($id)
	{

		$sql = 'SELECT * FROM xin_employee_qualification WHERE qualification_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// get qualifications by id
	public function read_work_experience_information($id)
	{

		$sql = 'SELECT * FROM xin_employee_work_experience WHERE work_experience_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// get bank account by id
	public function read_bank_account_information($id)
	{

		$sql = 'SELECT * FROM xin_employee_bankaccount WHERE bankaccount_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// get sc level by id
	public function read_security_level_information($id)
	{

		$sql = 'SELECT * FROM xin_employee_security_level WHERE security_level_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// get leave by id
	public function read_leave_information($id)
	{

		$sql = 'SELECT * FROM xin_employee_leave WHERE leave_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// get shift by id
	public function read_emp_shift_information($id)
	{

		$sql = 'SELECT * FROM xin_employee_shift WHERE emp_shift_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// Function to Delete selected record from table
	public function delete_contact_record($id)
	{
		$this->db->where('contact_id', $id);
		$this->db->delete('xin_employee_contacts');
	}

	// Function to Delete selected record from table
	public function delete_document_record($id)
	{
		$this->db->where('document_id', $id);
		$this->db->delete('xin_employee_documents');
	}

	// Function to Delete selected record from table
	public function delete_imgdocument_record($id)
	{
		$this->db->where('immigration_id', $id);
		$this->db->delete('xin_employee_immigration');
	}

	// Function to Delete selected record from table
	public function delete_qualification_record($id)
	{
		$this->db->where('qualification_id', $id);
		$this->db->delete('xin_employee_qualification');
	}

	// Function to Delete selected record from table
	public function delete_work_experience_record($id)
	{
		$this->db->where('work_experience_id', $id);
		$this->db->delete('xin_employee_work_experience');
	}

	// Function to Delete selected record from table
	public function delete_bank_account_record($id)
	{
		$this->db->where('bankaccount_id', $id);
		$this->db->delete('xin_employee_bankaccount');
	}
	// Function to Delete selected record from table
	public function delete_security_level_record($id)
	{
		$this->db->where('security_level_id', $id);
		$this->db->delete('xin_employee_security_level');
	}

	// Function to Delete selected record from table
	public function delete_contract_record($id)
	{
		$this->db->where('contract_id', $id);
		$this->db->delete('xin_employee_contract');
	}

	// Function to Delete selected record from table
	public function delete_leave_record($id)
	{
		$this->db->where('leave_id', $id);
		$this->db->delete('xin_employee_leave');
	}

	// Function to Delete selected record from table
	public function delete_shift_record($id)
	{
		$this->db->where('emp_shift_id', $id);
		$this->db->delete('xin_employee_shift');
	}

	// Function to Delete selected record from table
	public function delete_location_record($id)
	{
		$this->db->where('office_location_id', $id);
		$this->db->delete('xin_employee_location');
	}

	// get location by id
	public function read_location_information($id)
	{

		$sql = 'SELECT * FROM xin_employee_location WHERE office_location_id = ? limit 1';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	public function record_count()
	{
		$sql = 'SELECT * FROM xin_employees where user_role_id!=1';
		$query = $this->db->query($sql);
		return $query->num_rows();
	}
	public function record_count_myteam($reports_to)
	{
		$sql = 'SELECT * FROM xin_employees where user_role_id!=1 and reports_to = ' . $reports_to . '';
		$query = $this->db->query($sql);
		return $query->num_rows();
	}
	// read filter record
	public function get_employee_by_department($cid)
	{

		$sql = 'SELECT * FROM xin_employees WHERE department_id = ?';
		$binds = array($cid);
		$query = $this->db->query($sql, $binds);
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// read filter record
	public function record_count_company_employees($cid)
	{

		$sql = 'SELECT * FROM xin_employees WHERE company_id = ?';
		$binds = array($cid);
		$query = $this->db->query($sql, $binds);
		return $query->num_rows();
	}
	// read filter record
	public function record_count_company_location_employees($cid, $lid)
	{

		$sql = 'SELECT * FROM xin_employees WHERE company_id = ? and location_id= ?';
		$binds = array($cid, $lid);
		$query = $this->db->query($sql, $binds);
		return $query->num_rows();
	}
	// read filter record
	public function record_count_company_location_department_employees($cid, $lid, $dep_id)
	{

		$sql = 'SELECT * FROM xin_employees WHERE company_id = ? and location_id= ? and department_id= ?';
		$binds = array($cid, $lid, $dep_id);
		$query = $this->db->query($sql, $binds);
		return $query->num_rows();
	}
	// read filter record
	public function record_count_company_location_department_designation_employees($cid, $lid, $dep_id, $des_id)
	{

		$sql = 'SELECT * FROM xin_employees WHERE company_id = ? and location_id= ? and department_id= ? and designation_id= ?';
		$binds = array($cid, $lid, $dep_id, $des_id);
		$query = $this->db->query($sql, $binds);
		return $query->num_rows();
	}
	//reports_to -> my employees
	public function fetch_all_team_employees($limit, $start)
	{
		$session = $this->session->userdata('username');
		$this->db->limit($limit, $start);
		$this->db->order_by("designation_id asc");
		//$this->db->where("user_role_id!=",1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$this->db->where("reports_to", $session['user_id']);
		$this->db->where("user_role_id!=1");
		$query = $this->db->get("xin_employees");

		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$data[] = $row;
			}
			return $data;
		}
		return false;
	}
	public function fetch_all_employees($limit, $start)
	{
		$session = $this->session->userdata('username');
		$this->db->limit($limit, $start);
		$this->db->order_by("designation_id asc");
		//$this->db->where("user_role_id!=",1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		if ($user_info[0]->user_role_id != 1) {
			$this->db->where("company_id", $user_info[0]->company_id);
		}
		$this->db->where("user_role_id!=1");
		$query = $this->db->get("xin_employees");

		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$data[] = $row;
			}
			return $data;
		}
		return false;
	}
	// get company employees
	public function fetch_all_company_employees_flt($limit, $start, $cid)
	{
		$session = $this->session->userdata('username');
		$this->db->limit($limit, $start);
		$this->db->order_by("designation_id asc");
		$this->db->where("company_id", $cid);
		$query = $this->db->get("xin_employees");
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$data[] = $row;
			}
			return $data;
		}
		return false;
	}
	// get company|location employees
	public function fetch_all_company_location_employees_flt($limit, $start, $cid, $lid)
	{
		$session = $this->session->userdata('username');
		$this->db->limit($limit, $start);
		$this->db->order_by("designation_id asc");
		$this->db->where("company_id=", $cid);
		$this->db->where("location_id=", $lid);
		$query = $this->db->get("xin_employees");
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$data[] = $row;
			}
			return $data;
		}
		return false;
	}
	// get company|location|department employees
	public function fetch_all_company_location_department_employees_flt($limit, $start, $cid, $lid, $dep_id)
	{
		$session = $this->session->userdata('username');
		$this->db->limit($limit, $start);
		$this->db->order_by("designation_id asc");
		$this->db->where("company_id=", $cid);
		$this->db->where("location_id=", $lid);
		$this->db->where("department_id=", $dep_id);
		$query = $this->db->get("xin_employees");
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$data[] = $row;
			}
			return $data;
		}
		return false;
	}
	// get company|location|department|designation employees
	public function fetch_all_company_location_department_designation_employees_flt($limit, $start, $cid, $lid, $dep_id, $des_id)
	{
		$session = $this->session->userdata('username');
		$this->db->limit($limit, $start);
		$this->db->order_by("designation_id asc");
		$this->db->where("company_id=", $cid);
		$this->db->where("location_id=", $lid);
		$this->db->where("department_id=", $dep_id);
		$this->db->where("designation_id=", $des_id);
		$query = $this->db->get("xin_employees");
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$data[] = $row;
			}
			return $data;
		}
		return false;
	}

	public function des_fetch_all_employees($limit, $start)
	{
		// $this->db->limit($limit, $start);

		$sql = 'SELECT * FROM xin_employees order by designation_id asc limit ?, ?';
		$binds = array($limit, $start);
		$query = $this->db->query($sql, $binds);

		//  $query = $this->db->get("xin_employees");

		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$data[] = $row;
			}
			return $data;
		}
		return false;
	}
	// get employee allowances
	public function set_employee_allowances($id)
	{

		$sql = 'SELECT * FROM xin_salary_allowances WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	// get employee commissions
	public function set_employee_commissions($id)
	{

		$sql = 'SELECT sc.*,pd.payment_deduction_name FROM xin_salary_commissions sc LEFT JOIN xin_payment_deduction_types pd ON sc.commission_type=pd.id WHERE sc.employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	// get employee statutory deductions
	public function set_employee_statutory_deductions($id)
	{

		$sql = 'SELECT * FROM xin_salary_statutory_deductions WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	// get employee other payments
	public function set_employee_other_payments($id)
	{

		$sql = 'SELECT * FROM xin_salary_other_payments WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	// get employee overtime
	public function set_employee_overtime($id)
	{

		$sql = 'SELECT * FROM xin_salary_overtime WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// get employee allowances
	public function set_employee_deductions($id)
	{

		$sql = 'SELECT * FROM xin_salary_loan_deductions WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	//-- payslip data
	// get employee allowances
	public function set_employee_allowances_payslip($id)
	{

		$sql = 'SELECT * FROM xin_salary_payslip_allowances WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	// get employee commissions
	public function set_employee_commissions_payslip($id)
	{

		$sql = 'SELECT * FROM xin_salary_payslip_commissions WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	// get employee other payments
	public function set_employee_other_payments_payslip($id)
	{

		$sql = 'SELECT * FROM xin_salary_payslip_other_payments WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	// get employee statutory_deductions
	public function set_employee_statutory_deductions_payslip($id)
	{

		$sql = 'SELECT * FROM xin_salary_payslip_statutory_deductions WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	// get employee overtime
	public function set_employee_overtime_payslip($id)
	{

		$sql = 'SELECT * FROM xin_salary_payslip_overtime WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// get employee allowances
	public function set_employee_deductions_payslip($id)
	{

		$sql = 'SELECT * FROM xin_salary_payslip_loan WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query;
	}
	//------
	// get employee allowances
	public function count_employee_allowances_payslip($id)
	{

		$sql = 'SELECT * FROM xin_salary_payslip_allowances WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query->num_rows();
	}
	// get employee commissions
	public function count_employee_commissions_payslip($id)
	{

		$sql = 'SELECT * FROM xin_salary_payslip_commissions WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query->num_rows();
	}
	// get employee statutory_deductions
	public function count_employee_statutory_deductions_payslip($id)
	{
		$sql = 'SELECT * FROM xin_salary_payslip_statutory_deductions WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);
		return $query->num_rows();
	}
	// get employee other payments
	public function count_employee_other_payments_payslip($id)
	{

		$sql = 'SELECT * FROM xin_salary_payslip_other_payments WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query->num_rows();
	}
	// get employee overtime
	public function count_employee_overtime_payslip($id)
	{

		$sql = 'SELECT * FROM xin_salary_payslip_overtime WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query->num_rows();
	}

	// get employee allowances
	public function count_employee_deductions_payslip($id)
	{

		$sql = 'SELECT * FROM xin_salary_payslip_loan WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query->num_rows();
	}
	//////////////////////
	// get employee allowances
	public function count_employee_allowances($id)
	{

		$sql = 'SELECT * FROM xin_salary_allowances WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query->num_rows();
	}
	// get employee commissions
	public function count_employee_commissions($id)
	{

		$sql = 'SELECT * FROM xin_salary_commissions WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query->num_rows();
	}
	// get employee other payments
	public function count_employee_other_payments($id)
	{

		$sql = 'SELECT * FROM xin_salary_other_payments WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query->num_rows();
	}
	// get employee statutory deduction
	public function count_employee_statutory_deductions($id)
	{

		$sql = 'SELECT * FROM xin_salary_statutory_deductions WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query->num_rows();
	}
	// get employee overtime
	public function count_employee_overtime($id)
	{

		$sql = 'SELECT * FROM xin_salary_overtime WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query->num_rows();
	}

	// get employee allowances
	public function count_employee_deductions($id)
	{

		$sql = 'SELECT * FROM xin_salary_loan_deductions WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		return $query->num_rows();
	}

	// get employee salary allowances
	public function read_salary_allowances($id)
	{

		$sql = 'SELECT * FROM xin_salary_allowances WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// get employee salary commissions
	public function read_salary_commissions($id)
	{

		$sql = 'SELECT * FROM xin_salary_commissions WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// get employee salary other payments
	public function read_salary_other_payments($id)
	{

		$sql = 'SELECT * FROM xin_salary_other_payments WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// get employee statutory deductions
	public function read_salary_statutory_deductions($id)
	{

		$sql = 'SELECT * FROM xin_salary_statutory_deductions WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// get employee overtime
	public function read_salary_overtime($id)
	{

		$sql = 'SELECT * FROM xin_salary_overtime WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// get employee salary loan_deduction
	public function read_salary_loan_deductions($id)
	{

		$sql = 'SELECT * FROM xin_salary_loan_deductions WHERE employee_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// get employee salary loan_deduction
	public function read_single_loan_deductions($id)
	{

		$sql = 'SELECT * FROM xin_salary_loan_deductions WHERE loan_deduction_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	//Calculates how many months is past between two timestamps.
	public function get_month_diff($start, $end = FALSE)
	{
		$end or $end = time();
		$start = new DateTime($start);
		$end = new DateTime($end);
		$diff = $start->diff($end);
		return $diff->format('%y') * 12 + $diff->format('%m');
	}
	// get employee salary allowances
	public function read_single_salary_allowance($id)
	{

		$sql = 'SELECT * FROM xin_salary_allowances WHERE allowance_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// get employee commissions
	public function read_single_salary_commissions($id)
	{

		$sql = 'SELECT * FROM xin_salary_commissions WHERE salary_commissions_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// get
	public function read_single_salary_statutory_deduction($id)
	{

		$sql = 'SELECT * FROM xin_salary_statutory_deductions WHERE statutory_deductions_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	public function read_single_salary_other_payment($id)
	{

		$sql = 'SELECT * FROM xin_salary_other_payments WHERE other_payments_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	// get employee overtime record
	public function read_salary_overtime_record($id)
	{

		$sql = 'SELECT * FROM xin_salary_overtime WHERE salary_overtime_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	// Function to add record in table > allowance
	public function add_salary_allowances($data)
	{
		$this->db->insert('xin_salary_allowances', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
	// Function to add record in table > commissions
	public function add_salary_commissions($data)
	{
		$this->db->insert('xin_salary_commissions', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
	// Function to add record in table > statutory_deductions
	public function add_salary_statutory_deductions($data)
	{
		$this->db->insert('xin_salary_statutory_deductions', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
	// Function to add record in table > other payments
	public function add_salary_other_payments($data)
	{
		$this->db->insert('xin_salary_other_payments', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
	// Function to add record in table > loan
	public function add_salary_loan($data)
	{
		$this->db->insert('xin_salary_loan_deductions', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
	// Function to add record in table > overtime
	public function add_salary_overtime($data)
	{
		$this->db->insert('xin_salary_overtime', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
	// Function to Delete selected record from table
	public function delete_allowance_record($id)
	{
		$this->db->where('allowance_id', $id);
		$this->db->delete('xin_salary_allowances');
	}
	// Function to Delete selected record from table
	public function delete_commission_record($id)
	{
		$this->db->where('salary_commissions_id', $id);
		$this->db->delete('xin_salary_commissions');
	}
	// Function to Delete selected record from table
	public function delete_statutory_deductions_record($id)
	{
		$this->db->where('statutory_deductions_id', $id);
		$this->db->delete('xin_salary_statutory_deductions');
	}
	// Function to Delete selected record from table
	public function delete_other_payments_record($id)
	{
		$this->db->where('other_payments_id', $id);
		$this->db->delete('xin_salary_other_payments');
	}
	// Function to Delete selected record from table
	public function delete_loan_record($id)
	{
		$this->db->where('loan_deduction_id', $id);
		$this->db->delete('xin_salary_loan_deductions');
	}
	// Function to Delete selected record from table
	public function delete_overtime_record($id)
	{
		$this->db->where('salary_overtime_id', $id);
		$this->db->delete('xin_salary_overtime');
	}
	// Function to update record in table > update allowance record
	public function salary_allowance_update_record($data, $id)
	{
		$this->db->where('allowance_id', $id);
		if ($this->db->update('xin_salary_allowances', $data)) {
			return true;
		} else {
			return false;
		}
	}
	// Function to update record in table >
	public function salary_commissions_update_record($data, $id)
	{
		$this->db->where('salary_commissions_id', $id);
		if ($this->db->update('xin_salary_commissions', $data)) {
			return true;
		} else {
			return false;
		}
	}
	// Function to update record in table >
	public function salary_statutory_deduction_update_record($data, $id)
	{
		$this->db->where('statutory_deductions_id', $id);
		if ($this->db->update('xin_salary_statutory_deductions', $data)) {
			return true;
		} else {
			return false;
		}
	}
	// Function to update record in table >
	public function salary_other_payment_update_record($data, $id)
	{
		$this->db->where('other_payments_id', $id);
		if ($this->db->update('xin_salary_other_payments', $data)) {
			return true;
		} else {
			return false;
		}
	}
	// Function to update record in table > update allowance record
	public function salary_loan_update_record($data, $id)
	{
		$this->db->where('loan_deduction_id', $id);
		if ($this->db->update('xin_salary_loan_deductions', $data)) {
			return true;
		} else {
			return false;
		}
	}
	// Function to update record in table > update allowance record
	public function salary_overtime_update_record($data, $id)
	{
		$this->db->where('salary_overtime_id', $id);
		if ($this->db->update('xin_salary_overtime', $data)) {
			return true;
		} else {
			return false;
		}
	}
	// get single record > company | office shift
	public function ajax_company_officeshift_information($id)
	{

		$sql = 'SELECT * FROM xin_office_shift WHERE company_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	/**
	 * Author : Syed Anees
	 */
	public function getEmployeeMonthlyAllowance(int $id, string $month_year)
	{
		// Convert "02-2026" → "2026-02-01"
		$formattedMonth = DateTime::createFromFormat('m-Y', $month_year)
			->format('Y-m-01');

		$this->db->select('
			sa.allowance_id,
			sa.allowance_title,
			sa.is_fixed,
			sa.deduct_allowance,
			sa.allowance_amount,
			sa.salary_month,
		');

		$this->db->from('xin_salary_allowances as sa');
		$this->db->join('xin_payment_deduction_types as dt', 'sa.payment_type_id = dt.id');
		$this->db->where('sa.employee_id', $id);

		$this->db->group_start();
		$this->db->where('sa.salary_month', $formattedMonth);
		$this->db->or_where('sa.salary_month IS NULL', null, false);
		$this->db->group_end();

		$result = $this->db->get();

		return $result->num_rows() > 0 ? $result->result() : false;
	}


	public function getEmployeeMonthlyCommission(int $id, string $month_year)
	{
		$month_year = date('Y-m-d', strtotime('01-' . $month_year));
		$month = date('m', strtotime($month_year));
		$year = date('Y', strtotime($month_year));

		$this->db->select('sc.salary_commissions_id, sc.commission_date,sc.is_fixed as is_fixed, sc.commission_type, sc.commission_amount, dt.pd_type, dt.cpf, dt.tax, dt.sdl, dt.shg');
		$this->db->from('xin_salary_commissions as sc');
		$this->db->join('xin_payment_deduction_types as dt', 'sc.commission_type = dt.id');
		$this->db->where('sc.employee_id', $id);

		// Filter correctly using MONTH() and YEAR()
		$this->db->where('MONTH(sc.commission_date)', $month);
		$this->db->where('YEAR(sc.commission_date)', $year);

		$result = $this->db->get();

		return ($result->num_rows() > 0) ? $result->result() : false;



		// $month_year = date('Y-m-d', strtotime('01-' . $month_year));

		// $this->db->select('sc.salary_commissions_id, sc.commission_date, sc.commission_type, sc.commission_amount, dt.pd_type, dt.cpf, dt.tax, dt.sdl, dt.shg');
		// $this->db->from('xin_salary_commissions as sc');
		// $this->db->join('xin_payment_deduction_types as dt', 'sc.commission_type = dt.id');
		// $this->db->where('sc.employee_id', $id);
		// $this->db->where('(MONTH(STR_TO_DATE(sc.commission_date,"%d-%m-%Y")) = MONTH(STR_TO_DATE(\'' . $month_year . '\',"%d-%m-%Y")) AND YEAR(STR_TO_DATE(sc.commission_date,"%d-%m-%Y")) = YEAR(STR_TO_DATE(\'' . $month_year . '\',"%d-%m-%Y")))', NULL, FALSE);
		// $result = $this->db->get();
		// if ($result->num_rows() > 0) {
		// 	return $result->result();
		// } else {
		// 	return false;
		// }
	}

	public function getEmployeeNationality(int $id)
	{
		$this->db->select('e.user_id, e.nationality_id, c.country_name, c.iras_nationality_code');
		$this->db->from('xin_employees as e');
		$this->db->join('xin_countries as c', 'e.nationality_id = c.country_id');
		$this->db->where('e.user_id', $id);
		$result = $this->db->get();
		if ($result->num_rows() > 0) {
			return $result->row();
		} else {
			return false;
		}
	}

	public function getPersonIDType()
	{
		$this->db->select('id, id_name, iras_code');
		$this->db->from('xin_person_id_type');
		$result = $this->db->get();
		if ($result->num_rows() > 0) {
			return $result->result();
		} else {
			return false;
		}
	}

	public function getShareOptionSchemes()
	{
		$this->db->select('id, scheme_shortname, scheme_fullname');
		$this->db->from('xin_share_option_scheme');
		$result = $this->db->get();
		if ($result->num_rows() > 0) {
			return $result->result();
		} else {
			return false;
		}
	}

	public function saveEmployeeShareOptions(array $data)
	{
		$result = $this->db->insert('xin_employee_share_options', $data);
		if ($result) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}

	public function getShareOptionsByEmployee(int $id)
	{
		$this->db->select('so.id, so.employee_id, so.so_plan, so.date_of_grant, so.date_of_excercise, so.price_date_of_excercise, so.no_of_shares, c.name as company, s.scheme_shortname');
		$this->db->from('xin_employee_share_options as so');
		$this->db->join('xin_companies as c', 'so.company_id = c.company_id');
		$this->db->join('xin_share_option_scheme as s', 'so.so_scheme = s.id');
		$this->db->where('so.employee_id', $id);
		return $this->db->get();
	}

	public function getEmployeeShareOptions(int $id, string $month_year)
	{
		// $month_year = $month_year . '-01';
		$month_year = '01-' . $month_year;
		$this->db->select('s.id, s.so_scheme, s.so_plan, s.excercise_price, s.price_date_of_grant, s.price_date_of_excercise, s.no_of_shares');
		$this->db->from('xin_employee_share_options as s');
		$this->db->where('s.employee_id', $id);
		// $this->db->where('(MONTH(s.date_of_excercise) = MONTH(\''. $month_year .'\') AND YEAR(s.date_of_excercise) = YEAR(\''. $month_year .'\'))', NULL, FALSE);
		$this->db->where('(MONTH(STR_TO_DATE(s.date_of_excercise,"%d-%m-%Y")) = MONTH(STR_TO_DATE(\'' . $month_year . '\',"%d-%m-%Y")) AND YEAR(STR_TO_DATE(s.date_of_excercise,"%d-%m-%Y")) = YEAR(STR_TO_DATE(\'' . $month_year . '\',"%d-%m-%Y")))', NULL, FALSE);
		$result = $this->db->get();
		if ($result->num_rows() > 0) {
			return $result->result();
		} else {
			return false;
		}
	}

	public function getEmployeeLeaveByTypeYear(int $user_id, int $type, int $year)
	{
		$this->db->select('id, leave_type_id, employee_id, leave_year, no_of_leaves');
		$this->db->from('xin_employee_year_leave');
		$this->db->where('employee_id', $user_id);
		$this->db->where('leave_type_id', $type);
		$this->db->where('leave_year', $year);
		$result = $this->db->get();
		if ($result->num_rows() > 0) {
			return $result->row();
		} else {
			return false;
		}
	}

	public function setEmployeeLeave(array $data)
	{
		$result = $this->db->insert('xin_employee_year_leave', $data);
		if ($result) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}

	public function getEmployeeLeaves(int $emp_id)
	{
		$this->db->select('l.id, l.leave_type_id, l.employee_id, l.leave_year, l.no_of_leaves, t.type_name');
		$this->db->from('xin_employee_year_leave as l');
		$this->db->join('xin_leave_type as t', 'l.leave_type_id = t.leave_type_id');
		$this->db->where('l.employee_id', $emp_id);
		return $this->db->get();
	}

	public function getEmployeeLeaveById(int $id)
	{
		$this->db->select('l.id, l.leave_type_id, l.employee_id, l.leave_year, l.no_of_leaves, t.type_name');
		$this->db->from('xin_employee_year_leave as l');
		$this->db->join('xin_leave_type as t', 'l.leave_type_id = t.leave_type_id');
		$this->db->where('l.id', $id);
		$result = $this->db->get();
		if ($result->num_rows() > 0) {
			return $result->row();
		} else {
			return false;
		}
	}

	public function updateEmployeeLeave(array $data)
	{
		$this->db->where('employee_id', $data['employee_id']);
		$this->db->where('leave_type_id', $data['leave_type_id']);
		$this->db->where('leave_year', $data['leave_year']);
		$this->db->set('no_of_leaves', $data['no_of_leaves']);
		$result = $this->db->update('xin_employee_year_leave');
		return $result;
	}

	public function delete_employee_leave(int $id)
	{
		$this->db->where('id', $id);
		$this->db->delete('xin_employee_year_leave');
	}

	public function add_employee_overtime_rate($data)
	{
		$employee_id = $data['employee_id'];
		$this->db->select('id');
		$this->db->from('xin_employee_overtime_rate');
		$this->db->where('employee_id', $employee_id);
		$result = $this->db->get();
		if ($result->num_rows() > 0) {
			$this->db->where('employee_id', $employee_id);
			$update = $this->db->update('xin_employee_overtime_rate', $data);
			if ($update) {
				return true;
			} else {
				return false;
			}
		} else {
			$this->db->insert('xin_employee_overtime_rate', $data);
			if ($this->db->affected_rows() > 0) {
				return true;
			} else {
				return false;
			}
		}
	}

	public function getEmployeeOvertimeRate(int $id)
	{
		$this->db->select('id, overtime_rate_type, overtime_rate, overtime_pay_rate');
		$this->db->from('xin_employee_overtime_rate');
		$this->db->where('employee_id', $id);
		$result = $this->db->get();
		if ($result->num_rows() > 0) {
			return $result->row();
		} else {
			return false;
		}
	}

	public function saveEmployeeImmigrationStatus(array $data)
	{
		$this->db->insert('xin_employee_immigration_status', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	public function getEmployeeImmigrationStatus(int $id)
	{
		$this->db->select('id, employee_id, immigration_id, issue_date');
		$this->db->from('xin_employee_immigration_status');
		$this->db->where('employee_id', $id);
		$result = $this->db->get();
		if ($result->num_rows() > 0) {
			return $result->row();
		} else {
			return false;
		}
	}

	public function updateEmployeeImmigrationStatus(array $data, int $id)
	{
		$this->db->trans_begin();
		$ims_exists = $this->getEmployeeImmigrationStatus($id);
		if ($ims_exists) {
			$this->db->where('employee_id', $id);
			$this->db->set('immigration_id', $data['immigration_id']);
			if (isset($data['issue_date']) && $data['immigration_id'] == 2) {
				$this->db->set('issue_date', $data['issue_date']);
			} else {
				$this->db->set('issue_date', null);
			}
			$this->db->update('xin_employee_immigration_status');
		} else {
			$im_data = array(
				'employee_id' => $id,
				'immigration_id' => $data['immigration_id']
			);
			if (isset($data['issue_date'])) {
				$im_data['issue_date'] = $data['issue_date'];
			}
			$this->db->insert('xin_employee_immigration_status', $im_data);
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return false;
		} else {
			$this->db->trans_commit();
			return true;
		}
	}

	public function getEmployeeMonthUnpaidLeaves(int $emp_id, string $pay_date)
	{
		// $pay_date = $pay_date . '-01';
		$pay_date = '01-' . $pay_date;
		$this->db->select('la.leave_id, la.employee_id, la.from_date, la.to_date, la.status, la.is_half_day, t.type_name, t.is_paid');
		$this->db->from('xin_leave_applications as la');
		$this->db->join('xin_leave_type as t', 'la.leave_type_id = t.leave_type_id');
		$this->db->where('la.employee_id', $emp_id);
		$this->db->where('la.status', 2);
		$this->db->where('t.is_paid', 0);
		// $this->db->where('((MONTH(la.from_date) = MONTH(\''. $pay_date .'\') AND YEAR(la.from_date) = YEAR(\''. $pay_date .'\')) OR (MONTH(la.to_date) = MONTH(\''. $pay_date .'\') AND YEAR(la.to_date) = YEAR(\''. $pay_date .'\')))', NULL, FALSE);
		$this->db->where('((MONTH(STR_TO_DATE(la.from_date,"%d-%m-%Y")) = MONTH(STR_TO_DATE(\'' . $pay_date . '\',"%d-%m-%Y")) AND YEAR(STR_TO_DATE(la.from_date,"%d-%m-%Y")) = YEAR(STR_TO_DATE(\'' . $pay_date . '\',"%d-%m-%Y"))) OR (MONTH(STR_TO_DATE(la.to_date,"%d-%m-%Y")) = MONTH(STR_TO_DATE(\'' . $pay_date . '\',"%d-%m-%Y")) AND YEAR(STR_TO_DATE(la.to_date,"%d-%m-%Y")) = YEAR(STR_TO_DATE(\'' . $pay_date . '\',"%d-%m-%Y"))))', NULL, FALSE);
		$result = $this->db->get();
		if ($result->num_rows() > 0) {
			return $result->result();
		} else {
			return false;
		}
	}

	public function getEmployeeMonthPaidLeaves(int $emp_id, string $pay_date)
	{
		// $pay_date = $pay_date . '-01';
		$pay_date = '01-' . $pay_date;
		$this->db->select('la.leave_id, la.employee_id, la.from_date, la.to_date, la.status, la.is_half_day, t.type_name, t.is_paid');
		$this->db->from('xin_leave_applications as la');
		$this->db->join('xin_leave_type as t', 'la.leave_type_id = t.leave_type_id');
		$this->db->where('la.employee_id', $emp_id);
		$this->db->where('la.status', 2);
		$this->db->where('t.is_paid', 1);
		$this->db->where('((MONTH(STR_TO_DATE(la.from_date,"%d-%m-%Y")) = MONTH(STR_TO_DATE(\'' . $pay_date . '\',"%d-%m-%Y")) AND YEAR(STR_TO_DATE(la.from_date,"%d-%m-%Y")) = YEAR(STR_TO_DATE(\'' . $pay_date . '\',"%d-%m-%Y"))) OR (MONTH(STR_TO_DATE(la.to_date,"%d-%m-%Y")) = MONTH(STR_TO_DATE(\'' . $pay_date . '\',"%d-%m-%Y")) AND YEAR(STR_TO_DATE(la.to_date,"%d-%m-%Y")) = YEAR(STR_TO_DATE(\'' . $pay_date . '\',"%d-%m-%Y"))))', NULL, FALSE);
		$result = $this->db->get();
		if ($result->num_rows() > 0) {
			return $result->result();
		} else {
			return false;
		}
	}

	public function get_share_data($id)
	{
		$sql = 'SELECT * FROM xin_salary_payslip_share_options WHERE payslip_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);
		return $query;
	}
	public function get_options_by_type($type)
	{
		$table_name = '';

		switch ($type) {
			case 'esi':
				$table_name = 'xin_esi';
				$select = 'id as option_value, range_from, range_to, employee_contribution as option_text,employer_contribution';
				break;
			case 'tds':
				$table_name = 'xin_tds';
				$select = 'id as option_value, range_from, range_to, value as option_text';
				break;
			case 'pf':
				$table_name = 'xin_pf';
				$select = 'id as option_value, range_from, range_to, employee_contribution as option_text,employer_contribution';
				break;
			case 'pt':
				$table_name = 'xin_ptax';
				$select = 'id as option_value, range_from, range_to, value as option_text';
				break;
		}

		if (!empty($table_name)) {
			$this->db->select($select);
			$this->db->from($table_name);
			$query = $this->db->get();

			if ($query->num_rows() > 0) {
				return $query->result();
			}
		}

		return array();
	}

	public function claim_info_add($data)
	{
		return $this->db->insert('employee_claims', $data);
	}

	public function get_claims_by_employee($employee_id)
	{
		$this->db->select('employee_claims.*, employees.first_name as employee_name');
		$this->db->from('employee_claims');
		$this->db->join('xin_employees as employees', 'employees.user_id = employee_claims.employee_id', 'left');
		$this->db->where('employee_claims.employee_id', $employee_id);
		$this->db->order_by('employee_claims.id', 'DESC');
		return $this->db->get();
	}

	public function getClaimById($id)
	{
		$this->db->select('*');
		$this->db->from('employee_claims');
		$this->db->where('id', $id);
		$query = $this->db->get();

		$result = $query->row(); // Get a single record

		if (!$result) {
			return false;
		}

		return $result;
	}

	public function updateEmployeeClaim($id, $data)
	{
		$this->db->where('id', $id);
		$this->db->update('employee_claims', $data);

		// Return true if update affected at least one row, false otherwise
		return ($this->db->affected_rows() > 0);
	}
	public function delete_claim(int $id)
	{
		$this->db->where('id', $id);
		$this->db->delete('employee_claims');
	}
}
