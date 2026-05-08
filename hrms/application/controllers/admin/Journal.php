<?php
class Journal extends My_Controller{
    public function __construct() {
        parent::__construct();
		$this->load->model("Xin_model");

    }
    public function output($Return=array()){
		/*Set response header*/
		header("Access-Control-Allow-Origin: *");
		header("Content-Type: application/json; charset=UTF-8");
		/*Final JSON response*/
		exit(json_encode($Return));
	}
    public function index(){
        $session = $this->session->userdata('username');
		$data['title'] = 'Journal Entries | '.$this->Xin_model->site_title();
		
        $data['breadcrumbs'] = 'Journal Entries';
		$data['path_url'] = 'journal';
		$role_resources_ids = $this->Xin_model->user_role_resource();
       
        if(in_array('3301',$role_resources_ids)) {
			if(!empty($session)){ 
				$data['subview'] = $this->load->view("admin/journal/journal_entries", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
    }
}