<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attendance_model extends CI_Model {
 
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
 
	public function get_detail_by_month($id)
	{
        $sql = 'SELECT time_attendance_id,employee_id,MONTHNAME(`attendance_date`) as month,MIN(clock_in) as clock_in,MAX(clock_out) as clock_out,clock_in_out FROM xin_attendance_time WHERE employee_id = ? GROUP BY attendance_date';
                $binds = array($id);
                $query = $this->db->query($sql, $binds);
	
        return $query->result();
        
	}
	 
	
}
?>