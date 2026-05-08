<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH ."libraries/RestController.php";

use chriskacerguis\RestServer\RestController;
require APPPATH.'libraries/JWT.php';
require APPPATH.'libraries/Key.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
class Auth extends RestController{

    public function __construct()
    {
        parent::__construct();
//         header("Access-Control-Allow-Headers: content-type,Content-Type,X-Custom-Header, Upgrade-Insecure-Requests,Accept,x-requested-with");
// 		header('Content-Type: application/json');
//         header('Access-Control-Allow-Credentials: true');
// 		header('Access-Control-Max-Age: 60');
// 		header('Access-Control-Allow-Headers: AccountKey,x-requested-with, Content-Type, content-type, origin, authorization, accept, client-security-token, host, date, cookie, cookie2');
// 		header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        $ci =& get_instance();
        $ci->load->helper('language');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->model('Login_model');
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

    public function login_post(){

        $email      = $this->post('email');
        $password   = $this->post('password');
        if(empty($email)) {
            $Return['error'] = $this->lang->line('xin_employee_error_username');
        } elseif(empty($password)){
            $Return['error'] = $this->lang->line('xin_employee_error_password');
        }
        if(!empty($Return['error'])){
            return $this->response($Return,RestController::HTTP_BAD_REQUEST);
        }

        $data = [
            'email'     => $this->post('email'),
            'password'  => $this->post('password')
        ];
        $result = $this->Login_model->login_user($data);	
        if ($result == TRUE) {
            $result = $this->Login_model->read_user_information($email);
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

    public function index_get(){
        $header = $this->input->get_request_header('authorization');
        if(!empty($header)){
            $splitToken = explode(' ',$header);
            $token = $splitToken[1];
            print_r($token);exit();
            $key = "kreative_token";
            try{
                $decoded = JWT::decode($token, new Key($key, 'HS256'));
                $this->response($decoded);

            }catch(Exception $e){
                return $this->response([
                    'status'    => False,
                    'message'   => "Invalid Token!",
                ], RestController::HTTP_BAD_REQUEST);
            }
        }else{
            return $this->response([
                'status'    => False,
                'message'   => "Invalid Token!",
            ], RestController::HTTP_BAD_REQUEST);
        }
    }


}
