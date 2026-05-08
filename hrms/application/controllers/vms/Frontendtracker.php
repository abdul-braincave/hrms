<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Frontendtracker extends CI_Controller {

	 function __construct()
     {
          parent::__construct();
          $this->load->database();
          $this->load->model('vms/drivers_model','drivers_model');
          $this->load->helper(array('form', 'url','string'));
          $this->load->library('form_validation');
          $this->load->library('session');
          $session = $this->session->userdata('username');
       
		if(empty($session)){ 
			redirect(str_replace('/hrms','',base_url().'login'));
		}
     }

	public function index()
	{
		$this->load->model('trips_model');
		$data['vechiclelist'] = $this->trips_model->getall_vechicle();
		$this->load->view('frontendtracker',$data);
	}
	
}
