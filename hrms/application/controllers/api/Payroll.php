<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//error_reporting(0);
require APPPATH . 'libraries/RestController.php';

use chriskacerguis\RestServer\RestController;
require APPPATH.'libraries/JWT.php';
require APPPATH.'libraries/Key.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Payroll extends RestController 
{
    public function __construct()
    {
        parent::__construct();  
        $ci =& get_instance();
        $ci->load->helper('language');
        $this->load->library('session');
        $this->load->model('Xin_model');
	    $this->load->model('Payroll_model');
	    $this->load->model('Timesheet_model');
	    $this->load->model('Employees_model');
        $this->load->model('Cpf_options_model');
        $this->load->model('Contribution_fund_model');
        $this->load->model('Company_model');


	    $this->load->model('Overtime_request_model');

        $this->load->model('users_model');
        $system = $this->Xin_model->read_setting_info(1);
        // set language
        $siteLang = $ci->session->userdata('site_lang');
		if($system[0]->default_language==''){
			$default_language = 'english';
		} else {
			$default_language = $system[0]->default_language;
		}
        if ($siteLang) {
            $ci->lang->load('hrsale',$siteLang);
        } else {
            $ci->lang->load('hrsale',$default_language);
        } 
        $this->load->model('project_model');
    }
    public function payroll_list_post()
    {
        $header = $this->input->get_request_header('authorization');

        if (!empty($header)) {
            if(!empty($header)){
                $splitToken = explode(' ',$header);
                $token = $splitToken[1];
                $key = "kreative_token";
                $user_id=$this->post('user_id');
               
                try{
                    $decoded = JWT::decode($token, new Key($key, 'HS256'));
                    if(empty($user_id) || $user_id < 0 || $user_id == 0) {
                        $Return['error'] = $this->lang->line('xin_employee_error_userid');
                    }
                    if(!empty($Return['error'])){
                        return $this->response($Return,RestController::HTTP_BAD_REQUEST);
                    }
                   
                    $payslip = $this->Payroll_model->get_payment_details($user_id);
                    //echo $this->db->last_query();exit;
                    
                    if (count( $payslip) > 0 ) {
                        return $this->response([
                            'status'    => True,
                            'message'   =>  $payslip
                        ], RestController::HTTP_OK);
                        
                    } else {
                        $error = $this->lang->line('xin_no_payroll');
                       return $this->response([
                            'status'    => False,
                            'message'   => $error,
                        ], RestController::HTTP_OK);
                    }
                }
                catch(Exception $e){
                    return $this->response([
                        'status'    => False,
                        'message'   => "Invalid Token!",
                    ], RestController::HTTP_BAD_REQUEST);
                }
              
        }
        else{
            return $this->response([
                'status'    => False,
                'message'   => "Invalid Token!",
            ], RestController::HTTP_BAD_REQUEST);
        }  

     
    }
    }
    public function payroll_detail_post()
    {
        $header = $this->input->get_request_header('authorization');
        
        if (!empty($header)) {
            if(!empty($header)){
                $splitToken = explode(' ',$header);
                $token = $splitToken[1];
                $key = "kreative_token";
                $payroll_id=$this->post('payroll_id');
                
                try{
                    $decoded = JWT::decode($token, new Key($key, 'HS256'));
                    if(empty($payroll_id) || $payroll_id < 0 || $payroll_id == 0) {
                        $Return['error'] = $this->lang->line('xin_error_payslipid');
                    }
                    if(!empty($Return['error'])){
                        return $this->response($Return,RestController::HTTP_BAD_REQUEST);
                    }
                  
                    $payslip = $this->Payroll_model->get_payroll_details($payroll_id);
                    
                  
                    if (count( $payslip) > 0 ) {
                        return $this->response([
                            'status'    => True,
                            'message'   =>  $payslip
                        ], RestController::HTTP_OK);
                        
                    } else {
                        $error = $this->lang->line('xin_no_payroll');
                       return $this->response([
                            'status'    => False,
                            'message'   => $error,
                        ], RestController::HTTP_OK);
                    }
                }
                catch(Exception $e){
                    return $this->response([
                        'status'    => False,
                        'message'   => "Invalid Token!",
                    ], RestController::HTTP_BAD_REQUEST);
                }
              
        }
        else{
            return $this->response([
                'status'    => False,
                'message'   => "Invalid Token!",
            ], RestController::HTTP_BAD_REQUEST);
        }  

     
    }
    }
}