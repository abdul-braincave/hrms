<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//error_reporting(0);
require APPPATH . 'libraries/RestController.php';

use chriskacerguis\RestServer\RestController;
require APPPATH.'libraries/JWT.php';
require APPPATH.'libraries/Key.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Profile extends RestController 
{
    public function __construct()
    {
        parent::__construct();
       
        
        
        
        $ci =& get_instance();
        $ci->load->helper('language');
        $this->load->library('session');
        $this->load->model('Xin_model');
	    $this->load->model('project_model');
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
    public function user_profile_post()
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
                   
                    $result=$this->users_model->get_user_by_id($user_id);
                    // echo "<pre>";print_r($result);exit;
                    foreach($result[0] as $key=>$value)
                    {
                       
                        if($key == "profile_picture")
                        {
                           $result_profile[$key] = base_url().'uploads/profile/'.$value;
                        }
                        else 
                        {
                            $result_profile[$key] = $value;
                        }
                    }
                    
                    if (count($result_profile) > 0 ) {
                        return $this->response([
                            'status'    => True,
                            'message'   => $result_profile
                        ], RestController::HTTP_OK);
                        
                    } else {
                        $error = $this->lang->line('xin_no_user');
                       return $this->response([
                            'status'    => False,
                            'message'   => $error,
                        ], RestController::HTTP_BAD_REQUEST);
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
public function edit_profile_post()
{
    $header = $this->input->get_request_header('authorization');
    if (!empty($header)) {
        if(!empty($header)){
            $splitToken = explode(' ',$header);
            $token = $splitToken[1];
            $key = "kreative_token";
           
            $user_id=$this->post('user_id');
            $first_name=$this->post('first_name');
            $last_name=$this->post('last_name');
            $email=$this->post('email');
            $phone=$this->post('phone');
            $gender=$this->post('gender');
            $dob=$this->post('dob');

            try{
                $decoded = JWT::decode($token, new Key($key, 'HS256'));
                if(empty($user_id) || $user_id < 0 || $user_id == 0) {
                    $Return['error'] = $this->lang->line('xin_employee_error_userid');
                }
                if(empty($first_name)) {
                    $Return['error'] = $this->lang->line('xin_employee_error_first_name');
                }
                else if(empty($last_name)) {
                    $Return['error'] = $this->lang->line('xin_employee_error_last_name');
                }
                else if(empty($email)) {
                    $Return['error'] = $this->lang->line('xin_employee_error_email');
                }
                else if(empty($phone)) {
                    $Return['error'] = $this->lang->line('xin_employee_error_contact_number');
                }
                $newfilename="";
                if(is_uploaded_file($_FILES['profile_picture']['tmp_name'])) {
                    //checking image type
                    $allowed =  array('png','jpg','gif','jpeg');
                    $filename = $_FILES['profile_picture']['name'];
                    $ext = pathinfo($filename, PATHINFO_EXTENSION);
                    
                    if(in_array($ext,$allowed)){
                        $tmp_name = $_FILES["profile_picture"]["tmp_name"];
                        $attachment_file = "uploads/profile/";
                        // basename() may prevent filesystem traversal attacks;
                        // further validation/sanitation of the filename may be appropriate
                        $name = basename($_FILES["profile_picture"]["name"]);
                        $newfilename = 'profile_'.round(microtime(true)).'.'.$ext;
                        move_uploaded_file($tmp_name, $attachment_file.$newfilename);
                        $fname = $newfilename;
                    } else {
                        $Return['error'] = $this->lang->line('xin_error_project_file');
                    }
                }
                if(!empty($Return['error'])){
                    return $this->response($Return,RestController::HTTP_BAD_REQUEST);
                }
               
                $payload = array(
                    'first_name' => $this->post('first_name'),
                    'last_name'=>$this->post('last_name'),
                    'contact_no' => $this->post('phone'),
                    'email' => $this->post('email'),
                    'profile_picture'=>$newfilename,
                    'gender'=> $gender,
                    'date_of_birth'=>$dob
                );
               
                $payload_user = array(
                    'first_name' => $this->post('first_name'),
                    'last_name'=>$this->post('last_name'),
                    'phone' => $this->post('phone'),
                    'email' => $this->post('email'),
                    'avatar_filename'=>$newfilename
                );
                $result=$this->users_model->update_employee_by_id($payload,$user_id);
               
                if ($result) {
                    $this->users_model->update_user_by_id($payload_user,$user_id);
                    return $this->response([
                        'status'    => True,
                        'message'   => $this->lang->line('xin_success_user_updated')
                    ], RestController::HTTP_OK);
                    
                } else {
                    $error = $this->lang->line('xin_no_user');
                   return $this->response([
                        'status'    => False,
                        'message'   => $error,
                    ], RestController::HTTP_BAD_REQUEST);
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