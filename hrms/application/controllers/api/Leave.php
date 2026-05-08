<?php
defined('BASEPATH') or exit('No direct script access allowed');

error_reporting(0);
require APPPATH . 'libraries/RestController.php';

use chriskacerguis\RestServer\RestController;

require APPPATH . 'libraries/JWT.php';
require APPPATH . 'libraries/Key.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Leave extends RestController
{
	public function __construct()
	{
		parent::__construct();

		$ci = &get_instance();
		$ci->load->helper('language');
		$this->load->library('session');
		$this->load->model('Xin_model');
		$this->load->model('leave_model');
		$this->load->model('users_model');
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
	public function leave_list_post()
	{
		$header = $this->input->get_request_header('Authorization');
		if (!empty($header)) {
			$splitToken = explode(' ', $header);
			$token = $splitToken[1];
			$key = "kreative_token";
			$user_id = $this->post('user_id');
			try {
				$decoded = JWT::decode($token, new Key($key, 'HS256'));

				if (empty($user_id) && $user_id > 0) {
					$Return['error'] = $this->lang->line('xin_employee_error_userid');
				}
				if (empty($leave_type_id) && $leave_type_id > 0) {
					$Return['error'] = $this->lang->line('xin_error_leave_type_field');
				}
				if (!empty($Return['error'])) {
					return $this->response($Return, RestController::HTTP_BAD_REQUEST);
				}
				$result = $this->leave_model->get_leave_by_id($user_id);
				$result_leaves = array();
				for ($i = 0; $i < count($result); $i++) {
					foreach ($result[$i] as $key => $value) {

						if ($key == "status") {
							if ($value == 1)
								$result_leave[$key] = 'Pending';
							else if ($value == 2)
								$result_leave[$key] = 'Approved';
							else if ($value == 3)
								$result_leave[$key] = 'Cancelled';
						} else if ($key == "leave_attachment") {
							if ($value != "")
								$result_leave[$key] = base_url() . 'uploads/leave/' . $value;
							else
								$result_leave[$key] = '';
						} else {
							$result_leave[$key] = $value;
						}
					}
					$result_leaves[] = $result_leave;
				}
				//echo $this->db->last_query();exit;
				if (count($result_leaves) > 0) {
					return $this->response([
						'status'    => True,
						'message'   => $result_leaves
					], RestController::HTTP_OK);
				} else {
					$error = $this->lang->line('xin_no_leave');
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
	public function apply_leave_post()
	{
		$header = $this->input->get_request_header('Authorization');
		if (!empty($header)) {
			$splitToken = explode(' ', $header);
			$token = $splitToken[1];
			$key = "kreative_token";

			$user_id = $this->post('user_id');
			$leave_type = $this->post('leave_type_id');
			$leave_reason = $this->post('leave_reason');
			$half_day_leave = $this->post('half_day_leave');
			$start_date = $this->post('start_date');
			$end_date = $this->post('end_date');
			$remark = $this->post('remark');



			try {
				$decoded = JWT::decode($token, new Key($key, 'HS256'));

				if (empty($user_id) && $user_id > 0) {
					$Return['error'] = $this->lang->line('xin_employee_error_userid');
				}
				if (empty($leave_type)) {
					$Return['error'] = $this->lang->line('xin_error_leave_type_field');
				} else if (empty($leave_reason)) {
					$Return['error'] = $this->lang->line('xin_error_leave_type_reason');
				} else if (empty($start_date)) {
					$Return['error'] = $this->lang->line('xin_error_start_date');
				} else if (empty($end_date)) {
					$Return['error'] = $this->lang->line('xin_error_end_date');
				}

				if (is_uploaded_file($_FILES['leave_attachment']['tmp_name'])) {
					//checking image type
					$allowed =  array('png', 'jpg', 'gif', 'jpeg');
					$filename = $_FILES['leave_attachment']['name'];
					$ext = pathinfo($filename, PATHINFO_EXTENSION);
					$newfilename = "";
					if (in_array($ext, $allowed)) {
						$tmp_name = $_FILES["leave_attachment"]["tmp_name"];
						$attachment_file = "uploads/leave/";
						// basename() may prevent filesystem traversal attacks;
						// further validation/sanitation of the filename may be appropriate
						$name = basename($_FILES["leave_attachment"]["name"]);
						$newfilename = 'leave_' . round(microtime(true)) . '.' . $ext;
						move_uploaded_file($tmp_name, $attachment_file . $newfilename);
						$fname = $newfilename;
					} else {
						$Return['error'] = $this->lang->line('xin_error_project_file');
					}
				}

				if (!empty($Return['error'])) {
					return $this->response($Return, RestController::HTTP_BAD_REQUEST);
				}
				$data = array(
					'employee_id' => $user_id,
					'leave_type_id' => $leave_type,
					'reason' => $leave_reason,
					'applied_on' => date('d-m-Y h:i:s'),
					'from_date' => $start_date,
					'to_date' => $end_date,
					'remarks' => $remark,
					'status' => 1,
					'is_half_day' => $half_day_leave,
					'leave_attachment' => $newfilename,
					'created_at' => date('d-m-Y h:i:s')

				);
				$result = $this->leave_model->apply_leave($data);

				//echo $this->db->last_query();exit;
				if ($result) {
					return $this->response([
						'status'    => True,
						'message'   => $this->lang->line('xin_apply_leave')
					], RestController::HTTP_OK);
				} else {
					$error = $this->lang->line('xin_error_apply_leave');
					return $this->response([
						'status'    => False,
						'message'   => $error,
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
	public function leave_type_get()
	{
		$header = $this->input->get_request_header('Authorization');
		if (!empty($header)) {
			$splitToken = explode(' ', $header);
			$token = $splitToken[1];
			$key = "kreative_token";
			// $user_id=$this->post('user_id');
			try {
				$decoded = JWT::decode($token, new Key($key, 'HS256'));

				// if(empty($user_id) && $user_id > 0) {
				//     $Return['error'] = $this->lang->line('xin_employee_error_userid');
				// }
				// if(empty($leave_type_id) && $leave_type_id > 0) {
				//     $Return['error'] = $this->lang->line('xin_error_leave_type_field');
				// }
				// if(!empty($Return['error'])){
				//     return $this->response($Return,RestController::HTTP_BAD_REQUEST);
				// }
				$result = $this->leave_model->get_leave_type();
				//echo $this->db->last_query();exit;
				if (count($result) > 0) {
					return $this->response([
						'status'    => True,
						'message'   => $result
					], RestController::HTTP_OK);
				} else {
					$error = $this->lang->line('xin_no_leave_type');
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
