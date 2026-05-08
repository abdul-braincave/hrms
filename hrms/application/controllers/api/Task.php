<?php
defined('BASEPATH') or exit('No direct script access allowed');

// This can be removed if you use __autoload() in config.php OR use Modular Extensions

require APPPATH . '/libraries/RestController.php';

use chriskacerguis\RestServer\RestController;

require APPPATH . 'libraries/JWT.php';
require APPPATH . 'libraries/Key.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Task extends RestController
{
    public function __construct()
    {
        parent::__construct();
        // header("Access-Control-Allow-Headers: content-type,Content-Type,X-Custom-Header, Upgrade-Insecure-Requests,Accept,x-requested-with");
        // header('Content-Type: application/json');
        // header('Access-Control-Allow-Credentials: true');
        // header('Access-Control-Max-Age: 60');
        // header('Access-Control-Allow-Headers: AccountKey,x-requested-with, Content-Type, content-type, origin, authorization, accept, client-security-token, host, date, cookie, cookie2');
        // header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        // header("Access-Control-Allow-Origin: *");

        $this->load->model('task_model');
        $ci = &get_instance();
        $ci->load->helper('language');
        $this->load->library('session');
        $this->load->model('Xin_model');
        $system = $this->Xin_model->read_setting_info(1);
        // set language
        $siteLang = $ci->session->userdata('site_lang');
        if ($system[0]->default_language == '') {
            $default_language = 'english';
        } else {
            $default_language = $system[0]->default_language;
        }
        if ($siteLang) {
            $ci->lang->load('hrsale', $siteLang);
        } else {
            $ci->lang->load('hrsale', $default_language);
        }
    }
    public function task_list_post()
    {

        $header = $this->input->get_request_header('Authorization');

        if (!empty($header)) {
            $splitToken = explode(' ', $header);
            $token = $splitToken[1];
            $key = "kreative_token";
            try {
                $decoded = JWT::decode($token, new Key($key, 'HS256'));
                if (empty($_POST['project_id'])) {
                    $Return['error'] = $this->lang->line('xin_project_id_required');
                }
                if (!empty($Return['error'])) {
                    return $this->response($Return, RestController::HTTP_BAD_REQUEST);
                }

                $result = $this->task_model->get_task_list($_POST['project_id']);
                // $success = $this->lang->line('xin_success_logged_in');
                if (count($result) > 0) {
                    return $this->response([
                        'status'    => True,
                        'message'   => $result

                    ], RestController::HTTP_OK);
                } else {
                    $error = $this->lang->line('xin_no_task');
                    return $this->response([
                        'status'    => False,
                        'message'   => $error,
                    ], RestController::HTTP_OK);
                }
            } catch (Exception $e) {
                return $this->response([
                    'status'    => False,
                    'message'   => "Invalid Token!",
                ], RestController::HTTP_BAD_REQUEST);
            }
        } else {
            return $this->response([
                'status'    => False,
                'message'   => "Invalid Token!",
            ], RestController::HTTP_BAD_REQUEST);
        }
    }
    public function task_detail_post()
    {

        $header = $this->input->get_request_header('authorization');

        if (!empty($header)) {
            $splitToken = explode(' ', $header);
            $token = $splitToken[1];
            $key = "kreative_token";
            try {
                $decoded = JWT::decode($token, new Key($key, 'HS256'));
                if (empty($_POST['task_id'])) {
                    $Return['error'] = $this->lang->line('xin_task_id_required');
                }
                if (!empty($Return['error'])) {
                    return $this->response($Return, RestController::HTTP_BAD_REQUEST);
                }
              
                $result = $this->task_model->get_task_detail($_POST['task_id']);
                // $success = $this->lang->line('xin_success_logged_in');
                if (count($result) > 0) {
                    return $this->response([
                        'status'    => True,
                        'message'   => $result
                    ], RestController::HTTP_OK);
                } else {
                    $error = $this->lang->line('xin_no_task');
                    return $this->response([
                        'status'    => False,
                        'message'   => $error,
                    ], RestController::HTTP_OK);
                }
            } catch (Exception $e) {
                return $this->response([
                    'status'    => False,
                    'message'   => "Invalid Token!",
                ], RestController::HTTP_BAD_REQUEST);
            }
        } else {
            return $this->response([
                'status'    => False,
                'message'   => "Invalid Token!",
            ], RestController::HTTP_BAD_REQUEST);
        }
    }
}
