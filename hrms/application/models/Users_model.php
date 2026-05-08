<?php
	defined('BASEPATH') OR exit('No direct script access allowed');
	class Users_model extends CI_Model
	{
 
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
 
	public function get_users() {
	  return $this->db->get("xin_users");
	}
		
	public function get_all_users() {
	  $query = $this->db->get("xin_users");
	  return $query->result();
	}
	 
	public function read_users_info($id) {
	
		$sql = 'SELECT * FROM xin_users WHERE user_id = ?';
		$binds = array($id);
		$query = $this->db->query($sql, $binds);
		
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}
	// check email address
	public function check_user_email($email) {
	
		$sql = 'SELECT * FROM xin_users WHERE email = ?';
		$binds = array($email);
		$query = $this->db->query($sql, $binds);
		
		return $query;
	}
	
	// Function to add record in table
	public function add($data){
		$this->db->insert('xin_users', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
		
	// Function to Delete selected record from table
	public function delete_record($id){
		$this->db->where('user_id', $id);
		$this->db->delete('xin_users');
		
	}
	
	// Function to update record in table
	public function update_record($data, $id){
		$this->db->where('user_id', $id);
		if( $this->db->update('xin_users',$data)) {
			return true;
		} else {
			return false;
		}		
	}
	
	// Function to update record without photo > in table
	public function update_record_no_photo($data, $id){
		$this->db->where('user_id', $id);
		if( $this->db->update('xin_users',$data)) {
			return true;
		} else {
			return false;
		}		
	}
	public function get_user_by_id($id) {
	
		$query = $this->db->select('user_id,first_name,last_name,username,email,password,date_of_birth,gender,profile_picture,contact_no')->where('user_id',$id)->get("xin_employees");
		
		return $query->result();
	  }
	  public function update_employee_by_id($data,$id)
	  {
			
			$this->db->where('user_id', $id);
			
			if($this->db->update('xin_employees',$data)) {
				return true;
			} else {
				return false;
			}		
	  }
	  public function update_user_by_id($data,$id)
	  {
			
			$this->db->where('id', $id);
			
			if($this->db->update('users',$data)) {
				return true;
			} else {
				return false;
			}		
	  }


	  /////////////for change password from test.php by sourish//////////////////////
	  function matchOldPassword($id, $oldPassword)
    {


		$options = array('cost' => 12);
		$text2hash = password_hash($oldPassword, PASSWORD_BCRYPT, $options);
		$enc=password_verify($oldPassword, $text2hash);

        $this->db->select('id, password');
		$this->db->from('users');
        $this->db->where('id', $id);
        // $this->db->where('password',$enc);
        $query = $this->db->get();
        $admin = $query->result();

		if(!empty($admin)){
			return true;
		}else{
			return false;
		}

        // if(!empty($admin) && ($changeData == $admin[0]->password) ){
        //     return false;
        // }

        // return true;        
    }

    function changePassword($id, $adminData)
    {
		// print_r($adminData);exit();
	
        $this->db->where('id', $id);
        $this->db->update('users', ['password'=>$adminData],['id'=>$id]);
		$query=$this->db->get('users');
		if($query){
			return True;
		}else{
			return False;
		}
	}
        
}
?>