<?php
 
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

use chriskacerguis\RestServer\RestController;
require APPPATH.'libraries/JWT.php';
require APPPATH.'libraries/Key.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Login extends RestController 
{
    public function __construct()
    {    
        parent::__construct();
		
         $ci =& get_instance();
        $ci->load->helper('language');
        $this->load->library('session');
        $this->load->model('login_model');
        $this->load->library('form_validation');
        $this->load->helper('form');
        $this->load->model('Xin_model');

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

    }
    public function login_post()
    {
   
       $email = $this->post('email');
       $password = $this->post('password');

       if(empty($email)) {
            $Return['error'] = $this->lang->line('xin_employee_error_email');
        } elseif(empty($password)){
            $Return['error'] = $this->lang->line('xin_employee_error_password');
        }
        if(!empty($Return['error'])){
            return $this->response($Return,RestController::HTTP_BAD_REQUEST);
        }
	 
        $data = [
            'email'     => $email,
            'password'  => $password
        ];
        $result = $this->login_model->login_user($data);	
       
        if ($result == TRUE) {
           $result = $this->login_model->read_user_information($email);
          
            $key = "kreative_token";
            $payload = array(
                'user_id'       => $result[0]->user_id,
                'username'      => $result[0]->username,
                'email'         => $result[0]->email,
            );
            $jwt = JWT::encode($payload,$key,'HS256');
    
            $success = $this->lang->line('xin_success_logged_in');
            
            // update last login info
            $ipaddress = $this->input->ip_address();
            $last_data = array(
                'last_login_date'   => date('d-m-Y H:i:s'),
                'last_login_ip'     => $ipaddress,
                'is_logged_in'      => '1'
            ); 
            
            $id = $result[0]->user_id; // user id
            $this->Xin_model->login_update_record($last_data, $id);
            return $this->response([
                'status'    => True,
                'message'   => $success,
                'data'   => $result,
                'token'     => $jwt
            ], RestController::HTTP_OK);
            
        } else {
            $error = $this->lang->line('xin_error_invalid_credentials');
           return $this->response([
                'status'    => False,
                'message'   => $error,
            ], RestController::HTTP_BAD_REQUEST);
        }

      
    }
}
