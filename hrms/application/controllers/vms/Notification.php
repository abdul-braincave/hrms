<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification extends CI_Controller {

	 function __construct()
     {
          parent::__construct();
          $this->load->database();
          $this->load->model('vms/customer_model','customer_model');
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
		$data['customerlist'] = $this->customer_model->getall_customer();
		$this->template->template_render('vms/customer_management',$data);
	}
}
