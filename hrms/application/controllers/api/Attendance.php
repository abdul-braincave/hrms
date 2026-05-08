<?php
defined('BASEPATH') or exit('No direct script access allowed');
error_reporting(0);
require APPPATH . "libraries/RestController.php";

use chriskacerguis\RestServer\RestController;

require APPPATH . 'libraries/JWT.php';
require APPPATH . 'libraries/Key.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Attendance extends RestController
{

    public function __construct()
    {
        parent::__construct();
        //         header("Access-Control-Allow-Headers: content-type,Content-Type,X-Custom-Header, Upgrade-Insecure-Requests,Accept,x-requested-with");
        // 		header('Content-Type: application/json');
        //         header('Access-Control-Allow-Credentials: true');
        // 		header('Access-Control-Max-Age: 60');
        // 		header('Access-Control-Allow-Headers: AccountKey,x-requested-with, Content-Type, content-type, origin, authorization, accept, client-security-token, host, date, cookie, cookie2');
        // 		header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        $ci = &get_instance();
        $ci->load->helper('language');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->model('Login_model');
        $this->load->model('Xin_model');
        $this->load->model('attendance_model');
        $this->load->model('Timesheet_model');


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

    public function attendance_list_post()
    {
        $header = $this->input->get_request_header('authorization');
        if (!empty($header)) {
            $splitToken = explode(' ', $header);
            $token = $splitToken[1];
            $key = "kreative_token";
            $user_id = $_POST['user_id'];
            try {
                $decoded = JWT::decode($token, new Key($key, 'HS256'));

                if (empty($user_id) || $user_id < 0 || $user_id == 0) {
                    $Return['error'] = $this->lang->line('xin_employee_error_userid');
                }
                if (!empty($Return['error'])) {
                    return $this->response($Return, RestController::HTTP_BAD_REQUEST);
                }
                $temp_result = $this->attendance_model->get_detail_by_month($_POST['user_id']);

                $ArrFinal = array();

                $i = 0;

                $prev_month = "";
                //  for()

                
                foreach ($temp_result as $arr) {

                    if ($prev_month != $arr->month) {

                        $tempArray = array();
                        $tempArray['month'] = $arr->month;
                        $t = array();
                        foreach ($temp_result as $arr1) {
                          

                            if ($arr->month == $arr1->month) {


                                //$t['month'][] = $arr1->month; 
                                $t[] = $arr1;
                               
                            }
                            $tempArray['data'] = $t;
                        }


                        $i++;
                    }
                  //  $ArrFinal[$i] = array_filter($tempArray);
                  $ArrFinal[$i] = $tempArray;
                    $prev_month = $arr->month;
                }




                $result[] = $ArrFinal;
                // echo $this->db->last_query();
                //echo "<pre>";print_r($result);exit;
                if (count($result) > 0) {
                    return $this->response([
                        'status'    => True,
                        'message'   => $result
                    ], RestController::HTTP_OK);
                } else {
                    $error = $this->lang->line('xin_no_attendance');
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
    public function punch_in_post()
    {
        $header = $this->input->get_request_header('authorization');
        if (!empty($header)) {
            $splitToken = explode(' ', $header);
            $token = $splitToken[1];
            $key = "kreative_token";
            $user_id = $_POST['user_id'];
            try {
                $decoded = JWT::decode($token, new Key($key, 'HS256'));

                if (empty($user_id) || $user_id < 0 || $user_id == 0) {
                    $Return['error'] = $this->lang->line('xin_employee_error_userid');
                }
                if (!empty($Return['error'])) {
                    return $this->response($Return, RestController::HTTP_BAD_REQUEST);
                }
                $employee_id = $this->post('user_id');
                $nowtime = date("Y-m-d H:i:s");
                //$date = date('Y-m-d H:i:s', strtotime($nowtime . ' + 4 hours'));

                $date = date('Y-m-d H:i:s');
                $curtime = $date;
                $today_date = date('Y-m-d');

                // $query = $this->Timesheet_model->get_user_attendance($user_id);
                $query = $this->Timesheet_model->get_attendance_employee($user_id);
                $result = $query->result();
                if ($query->num_rows() < 1) {
                    $total_rest = '';
                } else {
                    $cout =  new DateTime($result[0]->clock_out);
                    $cin =  new DateTime($curtime);

                    $interval_cin = $cin->diff($cout);
                    $hours_in   = $interval_cin->format('%h');
                    $minutes_in = $interval_cin->format('%i');
                    $total_rest = $hours_in . ":" . $minutes_in;
                }

                $data = array(
                    'employee_id' => $employee_id,
                    'attendance_date' => $today_date,
                    'clock_in' => $curtime,
                    // 'clock_in_ip_address' => $this->input->ip_address(),
                    // 'clock_in_latitude' => $latitude,
                    // 'clock_in_longitude' => $longitude,
                    'time_late' => $curtime,
                    'early_leaving' => $curtime,
                    'overtime' => $curtime,
                    'total_rest' => $total_rest,
                    'attendance_status' => 'Present',
                    'clock_in_out' => '1'
                );
                $arr_result = array();
                // $arr_result['time_id'] = $this->Timesheet_model->add_attendance($data);
                $arr_result['time_id'] = $this->Timesheet_model->add_employee_attendance($data);
                $result =  $arr_result;
                if (count($result) > 0) {
                    return $this->response([
                        'status'    => True,
                        'message'   => $result
                    ], RestController::HTTP_OK);
                    //$Return['result'] = $this->lang->line('xin_success_clocked_in');
                } else {
                    $error = $this->lang->line('xin_error_msg');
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
    public function punch_out_post()
    {
        $header = $this->input->get_request_header('authorization');
        if (!empty($header)) {
            $splitToken = explode(' ', $header);
            $token = $splitToken[1];
            $key = "kreative_token";
            $user_id = $_POST['user_id'];
            $time_id = $_POST['time_id'];

            try {
                $decoded = JWT::decode($token, new Key($key, 'HS256'));

                if (empty($user_id) || $user_id < 0 || $user_id == 0) {
                    $Return['error'] = $this->lang->line('xin_employee_error_userid');
                }
                if (empty($time_id) || $time_id < 0 || $time_id == 0) {
                    $Return['error'] = $this->lang->line('xin_employee_error_timeid');
                }
                if (!empty($Return['error'])) {
                    return $this->response($Return, RestController::HTTP_BAD_REQUEST);
                }
                $employee_id = $this->post('user_id');
                $nowtime = date("Y-m-d H:i:s");
                //$date = date('Y-m-d H:i:s', strtotime($nowtime . ' + 4 hours'));
                $date = date('Y-m-d H:i:s');
                $curtime = $date;
                $today_date = date('Y-m-d');

                $query = $this->Timesheet_model->get_user_attendance_clockout($user_id);
                $clocked_out = $query->result();
                $total_work_cin =  new DateTime($clocked_out[0]->clock_in);
                $total_work_cout =  new DateTime($curtime);

                $interval_cin = $total_work_cout->diff($total_work_cin);
                $hours_in   = $interval_cin->format('%h');
                $minutes_in = $interval_cin->format('%i');
                $total_work = $hours_in . ":" . $minutes_in;

                $data = array(
                    'employee_id' => $user_id,
                    'clock_out' => $curtime,
                    'clock_in_out' => '0',
                    'early_leaving' => $curtime,
                    'overtime' => $curtime,
                    'total_work' => $total_work
                );


                $id = $this->input->post('time_id');

                $result2 = $this->Timesheet_model->update_attendance_clockedout($data, $id);

                if ($result2 == TRUE) {
                    return $this->response([
                        'status'    => True,
                        'message'   => $result2
                    ], RestController::HTTP_OK);
                } else {

                    return $this->response([
                        'status'    => False,
                        'message'   =>  $this->lang->line('xin_error_msg'),
                    ], RestController::HTTP_BAD_REQUEST);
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
    public function punch_in_status_post()
    {
        $header = $this->input->get_request_header('authorization');
        if (!empty($header)) {
            $splitToken = explode(' ', $header);
            $token = $splitToken[1];
            $key = "kreative_token";
            $user_id = $_POST['user_id'];
            try {
                $decoded = JWT::decode($token, new Key($key, 'HS256'));

                if (empty($user_id) || $user_id < 0 || $user_id == 0) {
                    $Return['error'] = $this->lang->line('xin_employee_error_userid');
                }
                if (!empty($Return['error'])) {
                    return $this->response($Return, RestController::HTTP_BAD_REQUEST);
                }
                $employee_id = $this->post('user_id');

                $attendances = $this->Timesheet_model->attendance_time_checks($user_id);
               // echo $this->db->last_query();exit;
                if ($attendances->num_rows() < 1) {
                    $employee_id = $this->post('user_id');
                $nowtime = date("Y-m-d H:i:s");
                //$date = date('Y-m-d H:i:s', strtotime($nowtime . ' + 4 hours'));
                $date = date('Y-m-d H:i:s');
                $curtime = $date;
                $today_date = date('Y-m-d');

                // $query = $this->Timesheet_model->get_user_attendance($user_id);
                // $result = $query->result();
                // if ($query->num_rows() < 1) {
                //     $total_rest = '';
                // } else {
                //     $cout =  new DateTime($result[0]->clock_out);
                //     $cin =  new DateTime($curtime);

                //     $interval_cin = $cin->diff($cout);
                //     $hours_in   = $interval_cin->format('%h');
                //     $minutes_in = $interval_cin->format('%i');
                //     $total_rest = $hours_in . ":" . $minutes_in;
                // }

                $data = array(
                    'employee_id' => $employee_id,
                    'attendance_date' => $today_date,
                    'clock_in' => $curtime,
                    // 'clock_in_ip_address' => $this->input->ip_address(),
                    // 'clock_in_latitude' => $latitude,
                    // 'clock_in_longitude' => $longitude,
                    'time_late' => $curtime,
                    // 'early_leaving' => $curtime,
                    // 'overtime' => $curtime,
                    // 'total_rest' => $total_rest,
                    'attendance_status' => 'Present',
                    'clock_in_out' => '1'
                );
                $arr_result = array();
                $arr_result = $this->Timesheet_model->add_new_attendance($data);

              //  $arr_result['time_id'] = $this->Timesheet_model->add_attendance($data);
                $result['time_id'] =  $arr_result->id;

                    return $this->response([
                        'status'    => True,
                        'message'   => FALSE,
                        'data'      => $result
                    ], RestController::HTTP_OK);
                } else {
                    $query_result=$attendances->result();
                    $arr_result['time_id'] = $query_result[0]->time_attendance_id;
                    $result =  $arr_result;
                    return $this->response([
                        'status'    => True,
                        'message'   =>  TRUE,
                        'data'      => $result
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
    public function punch_out_status_post()
    {
        $header = $this->input->get_request_header('authorization');
        if (!empty($header)) {
            $splitToken = explode(' ', $header);
            $token = $splitToken[1];
            $key = "kreative_token";
            $user_id = $_POST['user_id'];
            try {
                $decoded = JWT::decode($token, new Key($key, 'HS256'));

                if (empty($user_id) || $user_id < 0 || $user_id == 0) {
                    $Return['error'] = $this->lang->line('xin_employee_error_userid');
                }
                if (!empty($Return['error'])) {
                    return $this->response($Return, RestController::HTTP_BAD_REQUEST);
                }
                $employee_id = $this->post('user_id');

                $attendances = $this->Timesheet_model->attendance_time_checks($user_id);;
                
                if ($attendances->num_rows() >= 0) {
                    return $this->response([
                        'status'    => True,
                        'message'   => TRUE
                    ], RestController::HTTP_OK);
                } else {

                    return $this->response([
                        'status'    => False,
                        'message'   =>  $this->lang->line('xin_error_msg'),
                    ], RestController::HTTP_BAD_REQUEST);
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
