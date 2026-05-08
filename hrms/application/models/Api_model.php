<?php

class Api_model extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// get single location
	public function get_etimeoffice_key()
	{
		$sql = 'SELECT * FROM `api_data` where `name` = "etimeoffice"';
		$query = $this->db->query($sql);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	public function get_teamlogger_key()
	{
		$sql = 'SELECT * FROM `api_data` where `name` = "teamlogger"';
		$query = $this->db->query($sql);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}
	public function get_zktech_key()
	{
		$sql = 'SELECT * FROM `api_data` where `name` = "zktech"';
		$query = $this->db->query($sql);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return null;
		}
	}

	public function update_api_info_record($data, $name)
	{
		$this->db->where('name', $name);
		if ($this->db->update('api_data', $data)) {
			return true;
		} else {
			return false;
		}
	}
}
