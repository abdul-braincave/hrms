<?php

defined('BASEPATH') OR exit('No direct script access allowed');

// This can be removed if you use __autoload() in config.php OR use Modular Extensions
require APPPATH . '/libraries/RestController.php';

use chriskacerguis\RestServer\RestController;
use CodeIgniter\Format\Exceptions\FormatException;
require APPPATH . 'libraries/JWT.php';
require APPPATH . 'libraries/Key.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * This is an example of a few basic user interaction methods you could use
 * all done with a hardcoded array
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 * @author          Phil Sturgeon, Chris Kacerguis
 * @license         MIT
 * @link            https://github.com/chriskacerguis/codeigniter-restserver
 */
class Test extends RestController {

    function __construct()
    {
        // Construct the parent class
        parent::__construct();
        $ci =& get_instance();
        $ci->load->helper('language');
		$this->load->model("Users_model");
        $this->load->library('form_validation');

		// $this->load->model("login_model");
		// $this->load->model("Xin_model");
		// $this->load->model("Designation_model");
		// $this->load->model("Department_model");
		// $this->load->model("Roles_model");	

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        //$this->methods['user_get']['limit'] = 500; // 500 requests per hour per user/key
        //$this->methods['user_post']['limit'] = 100; // 100 requests per hour per user/key
        //$this->methods['user_delete']['limit'] = 50; // 50 requests per hour per user/key
    }

    public function user_get(){
	   $users = $this->Users_model->get_users();
	   $r = $users->result();
	   $this->response($r);
    // $this->response('Debasis', RestController::HTTP_OK); 
   }


   public function pass_change_post(){
    $header = $this->input->get_request_header('authorization');
    
    if (!empty($header)) {
    if (!empty($header)) {
        $splitToken = explode(' ',$header);
        $token = $splitToken[1];
        $key = "kreative_token";

            $user_id=$this->post('id');
            $old_password = $this->post('old_pass');
            $new_pass = $this->post('new_pass');
            $conf_pass = $this->post('conf_pass');
           
            try{
                $decoded = JWT::decode($token, new Key($key, 'HS256'));   

                $this->form_validation->set_rules('old_pass','Old Password','required');
                $this->form_validation->set_rules('new_pass','New Password','required');
                $this->form_validation->set_rules('conf_pass','Confirm new Password','required|matches[new_pass]');

                if($this->form_validation->run() == false)
                {
                    echo validation_errors();
                }
                else{
                $user_id=$this->post('id');
                $oldPassword = $this->input->post('old_pass');
                $newPassword = $this->input->post('new_pass');

                $resultPas = $this->Users_model->matchOldPassword($user_id, $oldPassword);
                // print_r($resultPas);exit();

                if(!$resultPas)
                {
                    $this->set_response("Current Password Don't Match", RestController::HTTP_BAD_REQUEST);
                }
                else
                {
                // print_r($resultPas);exit();
                    
               

                    $options = array('cost' => 12);
		            $changeData = password_hash($newPassword, PASSWORD_BCRYPT, $options);  
                    $key = "kreative_token";
                    $payload = array(
                        'id'       => $user_id,
                        'password'=>  $changeData                
                    );
                        $jwt = JWT::encode($payload,$key,'HS256');
                    

                    $result = $this->Users_model->changePassword($user_id, $changeData);
                    
                    if($result > 0) { 
                        $this->set_response([
                                        'status'=>True,
                                        'message' => 'password changed successfull.',
                                        'data' => $jwt,
                                       
                                        ], RestController::HTTP_OK); 
                                    }else{ 
                                        $this->set_response("enter password first.", RestController::HTTP_BAD_REQUEST); 
                                    }

                }
            }
                         
            }catch(FormatException $e){
                return $this->response([
                    'status'    => False,
                    'message'   => "Invalid Token!",
                ], RestController::HTTP_BAD_REQUEST);
            }
    }
    
    }else{
        return $this->response([
            'status'    => False,
            'message'   => "Invalid Token!",
        ], RestController::HTTP_BAD_REQUEST);
    }  
    
   }


    public function mcsub_post(){
        $header = $this->input->get_request_header('authorization');
    if (!empty($header)) {
        if (!empty($header)) {    
            $splitToken = explode(' ',$header);
            $token = $splitToken[1];
            $key = "kreative_token";                          
            try{
                $decoded = JWT::decode($token, new Key($key, 'HS256'));   
            

            }catch(FormatException $e){
                return $this->response([
                    'status'    => False,
                    'message'   => "Invalid Token!",
                ], RestController::HTTP_BAD_REQUEST);
            }
        }
    
    }else{
        return $this->response([
            'status'    => False,
            'message'   => "Invalid Token!",
        ], RestController::HTTP_BAD_REQUEST);
    } 
}
}