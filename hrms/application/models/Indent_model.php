<?php

class Indent_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function create_indent_master($data)
	{
		$this->db->insert('indent', $data);
		return $this->db->insert_id();
	}
	public function insert_indent_item($data)
	{
		return $this->db->insert('indent_product', $data);
	}

	public function get_indent_list()
	{
		$this->db->select('indent.*, users.first_name as created_by_name');
		$this->db->from('indent');
		$this->db->join('users', 'users.id = indent.created_by', 'left');
		$this->db->order_by('indent.id', 'DESC');
		return $this->db->get()->result();
	}
	public function get_first_indent_item($indent_id)
	{
		return $this->db
			->where('indent_id', $indent_id)
			->order_by('id', 'ASC')
			->limit(1)
			->get('indent_product')
			->row();
	}
	// public function get_indent_by_id($id)
	// {
	// 	return $this->db->where('id', $id)->get('indent')->row();
	// }
	public function get_approved_indents()
	{
		$this->db->select('indent.*');
		$this->db->from('indent');
		$this->db->where('indent.status', 'approved');
		$this->db->order_by('indent.id', 'DESC');
		return $this->db->get()->result();
	}
	public function get_indent()
	{
		return $this->db->get('indent')->result();
	}

	public function get_indent_by_id($id)
	{
		$query = $this->db
			->select('indent.*, indent_product.*')
			->from('indent')
			->join('indent_product', 'indent_product.indent_id = indent.id', 'left')
			->where('indent.id', $id)
			->get();

		return $query->result();
	}

	public function get_indent_items($indent_id)
	{
		return $this->db->where('indent_id', $indent_id)->get('indent_product')->result();
	}
}
