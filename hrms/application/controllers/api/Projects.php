<?php
defined('BASEPATH') or exit('No direct script access allowed');


require APPPATH . 'libraries/RestController.php';

use chriskacerguis\RestServer\RestController;

require APPPATH . 'libraries/JWT.php';
require APPPATH . 'libraries/Key.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Projects extends RestController
{
	public function __construct()
	{
		parent::__construct();

		$ci = &get_instance();
		$ci->load->helper('language');
		$this->load->library('session');
		$this->load->model('Xin_model');
		$this->load->model('project_model');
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
		$this->load->model('project_model');
	}
	public function project_list_post()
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
				if (!empty($Return['error'])) {
					return $this->response($Return, RestController::HTTP_BAD_REQUEST);
				}
				$result = $this->project_model->get_project_list($user_id);
				//echo $this->db->last_query();exit;
				if (count($result) > 0) {
					return $this->response([
						'status'    => True,
						'message'   => $result
					], RestController::HTTP_OK);
				} else {
					$error = $this->lang->line('xin_no_project');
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
	public function project_add_post()
	{
		$header = $this->input->get_request_header('authorization');

		if (!empty($header)) {
			$splitToken = explode(' ', $header);
			$token = $splitToken[1];
			$key = "kreative_token";
			$user_id = $this->post('user_id');
			try {
				$decoded = JWT::decode($token, new Key($key, 'HS256'));

				if (empty($user_id) || $user_id < 0 || $user_id = 0) {
					$Return['error'] = $this->lang->line('xin_employee_error_userid');
				} else if (empty($this->post('project_title'))) {
					$Return['error'] = $this->lang->line('xin_error_title');
				} else if (empty($this->post('project_clientid'))) {
					$Return['error'] = $this->lang->line('xin_error_project_employees');
				}
				if (!empty($Return['error'])) {
					return $this->response($Return, RestController::HTTP_BAD_REQUEST);
				}

				$payload = array(
					'project_title' => $this->post('project_title'),
					'project_created' => date('Y-m-d h:i:s'),
					'project_date_start' => date('Y-m-d', strtotime($this->post('project_date_start'))),
					'project_date_due' => date('Y-m-d', strtotime($this->post('project_date_due'))),
					'project_clientid' => $this->post('project_clientid'),
					'project_billing_type' => $this->post('project_billing_type'),
					'project_billing_estimated_hours' => $this->post('project_billing_estimated_hours'),
					'project_billing_costs_estimate' => $this->post('project_billing_costs_estimate'),
					'project_description' => $this->post('project_description'),
					'project_creatorid' =>  $this->post('project_creatorid')
				);

				$result = $this->project_model->add_project($payload);
				if ($result && $result > 0) {
					$result_user = array(
						'projectsassigned_projectid ' => $result,
						'projectsassigned_userid ' => $user_id,
						'projectsassigned_created' => date('Y-m-d')
					);
					$this->project_model->add_project_user($result_user);
				}
				$success_msg = $this->lang->line('xin_success_add_project');
				if ($result > 0) {
					return $this->response([
						'status'    => True,
						// 'message'   => $result,
						'message'   => $success_msg,

					], RestController::HTTP_OK);
				} else {
					$error = $this->lang->line('xin_error_add_project');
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
	public function project_history_post()
	{

		$header = $this->input->get_request_header('authorization');
		if (!empty($header)) {
			$splitToken = explode(' ', $header);
			$token = $splitToken[1];
			$key = "kreative_token";

			try {
				$decoded = JWT::decode($token, new Key($key, 'HS256'));
				if (empty($_POST['user_id']) && $_POST['user_id'] > 0) {
					$Return['error'] = $this->lang->line('xin_employee_error_userid');
				}
				if (!empty($Return['error'])) {
					return $this->response($Return, RestController::HTTP_BAD_REQUEST);
				}



				$result = $this->project_model->get_all_project($this->post('user_id'));

				// $success = $this->lang->line('xin_success_logged_in');
				if (count($result) > 0) {
					return $this->response([
						'status'    => True,
						'message'   => $result

					], RestController::HTTP_OK);
				} else {
					$error = $this->lang->line('xin_no_project');
					return $this->response([
						'status'    => False,
						'message'   => $error,
					], RestController::HTTP_OK);
				}
			} catch (Exception $e) {
				return $this->response([
					'status'    => False,
					// 'message'   => "Invalid Token!",
					'message'   => $e,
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
