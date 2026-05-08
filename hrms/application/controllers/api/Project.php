<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH ."libraries/RestController.php";

use chriskacerguis\RestServer\RestController;
require APPPATH.'libraries/JWT.php';
require APPPATH.'libraries/Key.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
class Project extends RestController{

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
        $this->load->model('project_model');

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

    public function project_list_post(){
        $header = $this->input->get_request_header('authorization');
        if(!empty($header)){
            $splitToken = explode(' ',$header);
            $token = $splitToken[1];
            $key = "kreative_token";
            try{
                $decoded = JWT::decode($token, new Key($key, 'HS256'));
                
                if(empty($_POST['user_id']) && $_POST['user_id'] > 0) {
                    $Return['error'] = $this->lang->line('xin_employee_error_userid');
                }
                if(!empty($Return['error'])){
                    return $this->response($Return,RestController::HTTP_BAD_REQUEST);
                }
                $result=$this->project_model->get_project_list($_POST['user_id']);
                //echo $this->db->last_query();exit;
                if (count($result) > 0 ) {
                    return $this->response([
                        'status'    => True,
                        'message'   => $result
                    ], RestController::HTTP_OK);
                    
                } else {
                    $error = $this->lang->line('xin_no_project');
                   return $this->response([
                        'status'    => False,
                        'message'   => $error,
                    ], RestController::HTTP_BAD_REQUEST);
                }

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