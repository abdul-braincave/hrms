<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
class Payable_model extends CI_Model{
    public function payable_list($search_supplier='',$start_date='',$end_date='',$search_status=''){
        $query= $this->db->select('p.*,po.porder_id as purchase_order_no,s.supplier_name, p.after_gst_po_gt as potal')
						//->join('projects p','p.project_id=po.project_id')
                        ->join('purchase_order po','p.purchase_order_id=po.purchase_order_id')
                        ->join('purchase_order_item_mapping','po.purchase_order_id=purchase_order_item_mapping.porder_id')
						->join('xin_suppliers s','purchase_order_item_mapping.supplier_id=s.supplier_id')
                        ->group_by('purchase_order_item_mapping.porder_id');
						//->join('customers c','po.customer_id=c.c_id')
                        if($start_date !=""){
                            $this->db->where('p.created_datetime >=', date('d-m-Y',strtotime($start_date)));
                         }
                         if($end_date !=""){
                            $this->db->where('p.created_datetime <=', date('d-m-Y',strtotime($end_date)));
                         }
                        //  if($search_status !=""){
                        //    $this->db->where('p.status', $search_status);
                        //  }	
                         if($search_supplier !=""){
                           $this->db->where('purchase_order_item_mapping.supplier_id', $search_supplier);

                         }
				$query=	$query->get('xin_payable p');
                return $query;

		
    }
    public function get_clients(){
        $query=$this->db->get('clients');
        return $query->result();
    }
    public function add($data){
        $this->db->insert('xin_payable', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
    }
    public function payables_list($id){
        $query = $this->db->select('total,SUM(total) as paid_amount')->where('purchase_order_id',$id)->from('xin_payable')->get();
        return $query->result();
    }
    
    public function get_payables_list($id){
        $query = $this->db->where('purchase_order_id',$id)->from('xin_payable')->get();
        return $query->result();
    }
    public function read_payable($id){
        $query = $this->db->select('p.*, SUM(p.total) as total_amount')
                         ->join('purchase_order po', 'p.purchase_order_id = po.purchase_order_id')
                         ->join('purchase_order_item_mapping', 'po.purchase_order_id = purchase_order_item_mapping.porder_id')
                         ->where('p.payable_id', $id)
                         ->group_by('p.payable_id') // Group by the payable ID to avoid aggregation issues
                         ->get('xin_payable p');
        return $query->result();
    }
    
    
    public function update($data,$id){
        $this->db->where('payable_id', $id);
		if( $this->db->update('xin_payable',$data)) {
			return true;
		} else {
			return false;
		}	
       
    }
    public function delete($id){
        $this->db->where('purchase_order_id', $id);
    $this->db->delete('xin_payable');
    }	
} 