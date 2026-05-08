<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Customer_model extends CI_Model{
	
	public function add_customer($data) {
		$customerins = $data;
		
		return	$this->db->insert('clients',$customerins);
	} 
    public function getall_customer() { 
		return $this->db->select('*')->from('clients')->order_by('client_id','desc')->get()->result_array();
	} 
	public function get_customerdetails($c_id) { 
		return $this->db->select('*')->from('clients')->where('client_id',$c_id)->get()->result_array();
	} 
	public function update_customer() { 
		$this->db->where('client_id',$this->input->post('c_id'));
		return $this->db->update('clients',$this->input->post());
	}
} 