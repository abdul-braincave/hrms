<?php
class Leave_model extends CI_Model
{
    public function get_leave_by_id($id)
    {
	
            $query = $this->db->select('xin_leave_applications.*,xin_leave_type.type_name')
                              ->join('xin_leave_type','xin_leave_applications.leave_type_id=xin_leave_type.leave_type_id')
                              ->where('employee_id',$id)
                              ->get("xin_leave_applications");
            
            return $query->result();
          
    }
    public function apply_leave($data)
    {
        $this->db->insert('xin_leave_applications', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
    }
    public function get_leave_type()
    {
        $query = $this->db->select('*')
                        ->get('xin_leave_type');
            
            return $query->result();
    }
}