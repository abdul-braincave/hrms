<?php

/**
 * NOTICE OF LICENSE
 *
 * This source file is subject to the HRSALE License
 * that is bundled with this package in the file license.txt.
 * It is also available through the world-wide-web at this URL:
 * http://www.hrsale.com/license.txt
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to hrsalesoft@gmail.com so we can send you a copy immediately.
 *
 * @author   HRSALE
 * @author-email  hrsalesoft@gmail.com
 * @copyright  Copyright © hrsale.com. All Rights Reserved
 */
defined('BASEPATH') or exit('No direct script access allowed');

class Employees extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		//load the models
		$this->load->model("Employees_model");
		$this->load->model("Xin_model");
		$this->load->model("Department_model");
		$this->load->model("Designation_model");
		$this->load->model("Roles_model");
		$this->load->model("Location_model");
		$this->load->model("Company_model");
		$this->load->model("Timesheet_model");
		$this->load->model("Custom_fields_model");
		$this->load->model("Assets_model");
		$this->load->model("Training_model");
		$this->load->model("Trainers_model");
		$this->load->library("pagination");
		$this->load->model("Awards_model");
		$this->load->model("Travel_model");
		$this->load->model("Tickets_model");
		$this->load->model("Transfers_model");
		$this->load->model("Promotion_model");
		$this->load->model("Complaints_model");
		$this->load->model("Warning_model");
		$this->load->model("Project_model");
		$this->load->model("Payroll_model");
		$this->load->model("Events_model");
		$this->load->model("Meetings_model");
		$this->load->model('Exin_model');
		$this->load->model('Contribution_fund_model');
		$this->load->model('PaymentDeduction_Model');
		$this->load->model('PmUser_model');
		$this->load->model('Task_model');

		$this->load->library('Pdf');
		$this->load->helper('string');
	}

	/*Function to set JSON output*/
	public function output($Return = array())
	{
		/*Set response header*/
		header("Access-Control-Allow-Origin: *");
		header("Content-Type: application/json; charset=UTF-8");
		/*Final JSON response*/
		exit(json_encode($Return));
	}

	public function index()
	{
		$session = $this->session->userdata('username');

		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->lang->line('xin_employees') . ' | ' . $this->Xin_model->site_title();
		$data['all_departments'] = $this->Department_model->all_departments();
		$data['all_designations'] = $this->Designation_model->all_designations();
		$data['all_user_roles'] = $this->Roles_model->all_user_roles();
		$data['all_office_shifts'] = $this->Employees_model->all_office_shifts();
		$data['get_all_companies'] = $this->Xin_model->get_companies();
		$data['id_type'] = $this->Employees_model->getPersonIDType();
		$data['all_leave_types'] = $this->Timesheet_model->all_leave_types();
		$data['breadcrumbs'] = $this->lang->line('xin_employees');
		if (!has_access('13')) {
			$data['path_url'] = 'myteam_employees';
		} else {
			$data['path_url'] = 'employees';
		}

		$last_employee_id = substr($this->db
			->select('employee_id')
			->order_by('CAST(SUBSTRING(employee_id, 2) AS UNSIGNED)', 'DESC', FALSE)
			->limit(1)
			->get('xin_employees')
			->row()->employee_id, 1) + 1;
		$data['last_employee_id'] = $last_employee_id;
		// reports to
		$reports_to = get_reports_team_data($session['user_id']);
		$reports_to = $this->input->post('reports_to');
		if (has_access('13') || $reports_to > 0) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/employees/employees_list", $data, true);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}

	public function formCheckUnique()
	{
		// dd($this->input->post());
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		$field = $this->input->post('field');
		$value = $this->input->post('value');
		$table = $this->input->post('table');

		$exists = $this->Employees_model->formCheckUnique($field, $value, $table);

		if ($exists) {
			echo 'false';
		} else {
			echo 'true';
		}
		exit();
	}

	public function staff_dashboard()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		if (!has_access('422')) {
			$Return = array('result' => '', 'error' => 'You don\'t have permission to view staff dashboard', 'csrf_hash' => '');
			$this->output($Return);
			exit;
		}
		$data['title'] = $this->lang->line('hr_staff_dashboard_title') . ' | ' . $this->Xin_model->site_title();
		$data['all_departments'] = $this->Department_model->all_departments();
		$data['all_designations'] = $this->Designation_model->all_designations();
		$data['all_user_roles'] = $this->Roles_model->all_user_roles();
		$data['all_office_shifts'] = $this->Employees_model->all_office_shifts();
		$data['get_all_companies'] = $this->Xin_model->get_companies();
		$data['all_leave_types'] = $this->Timesheet_model->all_leave_types();
		$data['breadcrumbs'] = $this->lang->line('hr_staff_dashboard_title');
		$data['path_url'] = 'employees';
		if (has_access('422')) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/employees/staff_dashboard", $data, true);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}

	// employees directory/hr
	public function hr()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		if (!has_access('88')) {
			$Return = array('result' => '', 'error' => 'You don\'t have permission to view staff dashboard', 'csrf_hash' => '');
			$this->output($Return);
			exit;
		}
		$data['title'] = $this->lang->line('xin_employees_directory') . ' | ' . $this->Xin_model->site_title();
		$data['all_departments'] = $this->Department_model->all_departments();
		$data['all_designations'] = $this->Designation_model->all_designations();
		$data['all_user_roles'] = $this->Roles_model->all_user_roles();
		$data['all_employees'] = $this->Xin_model->all_employees();
		$data['get_all_companies'] = $this->Xin_model->get_companies();
		$data['breadcrumbs'] = $this->lang->line('xin_employees_directory');

		// if (has_access('88')) {
		// 	$data['breadcrumbs'] = $this->lang->line('xin_employees_directory');
		// } else {
		// 	$data['breadcrumbs'] = $this->lang->line('xin_employees_directory') . ' - ' . $this->lang->line('xin_my_team');
		// }
		$data['path_url'] = 'employees_directory';

		// init params
		$config = array();
		$limit_per_page = 40;
		$page = ($this->uri->segment(4)) ? ($this->uri->segment(4) - 1) : 0;
		if ($this->input->post("hrsale_directory") == 1 && has_access('88.4')) {
			if ($this->input->post("company_id") == 0 && $this->input->post("location_id") == 0 && $this->input->post("department_id") == 0 && $this->input->post("designation_id") == 0) {
				$total_records = $this->Employees_model->record_count();
				// get current page records
				$data["results"] = $this->Employees_model->fetch_all_employees($limit_per_page, $page * $limit_per_page);
			} else if ($this->input->post("company_id") != 0 && $this->input->post("location_id") == 0 && $this->input->post("department_id") == 0 && $this->input->post("designation_id") == 0) {
				$total_records = $this->Employees_model->record_count_company_employees($this->input->post("company_id"));
				// get current page records
				$data["results"] = $this->Employees_model->fetch_all_company_employees_flt($limit_per_page, $page * $limit_per_page, $this->input->post("company_id"));
			} else if ($this->input->post("company_id") != 0 && $this->input->post("location_id") != 0 && $this->input->post("department_id") == 0 && $this->input->post("designation_id") == 0) {
				$total_records = $this->Employees_model->record_count_company_location_employees($this->input->post("company_id"), $this->input->post("location_id"));
				// get current page records
				$data["results"] = $this->Employees_model->fetch_all_company_location_employees_flt($limit_per_page, $page * $limit_per_page, $this->input->post("company_id"), $this->input->post("location_id"));
			} else if ($this->input->post("company_id") != 0 && $this->input->post("location_id") != 0 && $this->input->post("department_id") != 0 && $this->input->post("designation_id") == 0) {
				$total_records = $this->Employees_model->record_count_company_location_department_employees($this->input->post("company_id"), $this->input->post("location_id"), $this->input->post("department_id"));
				// get current page records
				$data["results"] = $this->Employees_model->fetch_all_company_location_department_employees_flt($limit_per_page, $page * $limit_per_page, $this->input->post("company_id"), $this->input->post("location_id"), $this->input->post("department_id"));
			} else if ($this->input->post("company_id") != 0 && $this->input->post("location_id") != 0 && $this->input->post("department_id") != 0 && $this->input->post("designation_id") != 0) {
				$total_records = $this->Employees_model->record_count_company_location_department_designation_employees($this->input->post("company_id"), $this->input->post("location_id"), $this->input->post("department_id"), $this->input->post("designation_id"));
				// get current page records
				$data["results"] = $this->Employees_model->fetch_all_company_location_department_designation_employees_flt($limit_per_page, $page * $limit_per_page, $this->input->post("company_id"), $this->input->post("location_id"), $this->input->post("department_id"), $this->input->post("designation_id"));
			}
		} else {
			if (has_access('88.4')) {
				$total_records = $this->Employees_model->record_count();
				// get current page records
				$data["results"] = $this->Employees_model->fetch_all_employees($limit_per_page, $page * $limit_per_page);
			} else if (has_access('88.3')) {
				$total_records = $this->Employees_model->record_count_myteam($session['user_id']);
				// get current page records
				$data["results"] = $this->Employees_model->fetch_all_team_employees($limit_per_page, $page * $limit_per_page);
			} else {
				$total_records = 1;
				// get current page records
				$data["results"] = $this->Employees_model->read_employee_information($session['user_id']);
			}
		}
		$config['base_url'] = site_url() . "admin/employees/hr";
		$config['total_rows'] = $total_records;
		$config['per_page'] = $limit_per_page;
		$config["uri_segment"] = 4;

		// custom paging configuration
		// $config['num_links'] = 2;
		$config['use_page_numbers'] = true;
		$config['reuse_query_string'] = false;
		//$config['page_query_string'] = TRUE;

		//$config['use_page_numbers'] = TRUE;
		$config['num_links'] = $total_records;
		$config['cur_tag_open'] = '&nbsp;<a>';
		$config['cur_tag_close'] = '</a>';
		$config['next_link'] = '»';
		$config['prev_link'] = '«';

		$this->pagination->initialize($config);

		// build paging links
		//$data["links"] = $this->pagination->create_links();
		$str_links = $this->pagination->create_links();
		$data["links"] = explode('&nbsp;', $str_links);
		$data["total_record"] = $total_records;
		// View data according to array.

		// reports to
		$reports_to = get_reports_team_data($session['user_id']);
		if (has_access('88') || $reports_to > 0) {
			$data['subview'] = $this->load->view("admin/employees/directory", $data, true);
			$this->load->view('admin/layout/pms/layout_pms', $data); //page load
		} else {
			redirect('admin/dashboard');
		}
	}

	public function employees_list()
	{
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employees_list", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
		// $search = $this->input->post("search")['value'];
		$system = $this->Xin_model->read_setting_info(1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		if ($this->input->get("ihr") == 'true') {
			if ($this->input->get("company_id") == 0 && $this->input->get("location_id") == 0 && $this->input->get("department_id") == 0 && $this->input->get("designation_id") == 0) {
				$employee = $this->Employees_model->get_employees();
			} else if ($this->input->get("company_id") != 0 && $this->input->get("location_id") == 0 && $this->input->get("department_id") == 0 && $this->input->get("designation_id") == 0) {
				$employee = $this->Employees_model->get_company_employees_flt($this->input->get("company_id"));
			} else if ($this->input->get("company_id") != 0 && $this->input->get("location_id") != 0 && $this->input->get("department_id") == 0 && $this->input->get("designation_id") == 0) {
				$employee = $this->Employees_model->get_company_location_employees_flt($this->input->get("company_id"), $this->input->get("location_id"));
			} else if ($this->input->get("company_id") != 0 && $this->input->get("location_id") != 0 && $this->input->get("department_id") != 0 && $this->input->get("designation_id") == 0) {
				$employee = $this->Employees_model->get_company_location_department_employees_flt($this->input->get("company_id"), $this->input->get("location_id"), $this->input->get("department_id"));
			} else if ($this->input->get("company_id") != 0 && $this->input->get("location_id") != 0 && $this->input->get("department_id") != 0 && $this->input->get("designation_id") != 0) {
				$employee = $this->Employees_model->get_company_location_department_designation_employees_flt($this->input->get("company_id"), $this->input->get("location_id"), $this->input->get("department_id"), $this->input->get("designation_id"));
			}
		} else {
			if ($user_info[0]->user_role_id == 1) {
				$employee = $this->Employees_model->get_employees();
			} else {
				if (has_access('372')) {
					$employee = $this->Employees_model->get_employees_for_other($user_info[0]->company_id);
				} else if (has_access('373')) {
					$employee = $this->Employees_model->get_employees_for_location($user_info[0]->location_id);
				} else {
					$employee = $this->Employees_model->get_employees_for_location($user_info[0]->location_id);
				}
			}
		}

		$data = array();

		foreach ($employee->result() as $r) {

			// get company
			$company = $this->Xin_model->read_company_info($r->company_id);
			if (!is_null($company)) {
				$comp_name = $company[0]->name;
			} else {
				$comp_name = '--';
			}

			// user full name
			$full_name = $r->first_name . ' ' . $r->last_name;
			// user role
			$role = $this->Xin_model->read_user_role_info($r->user_id);
			if (!is_null($role)) {
				$role_name = $role[0]->role_name;
			} else {
				$role_name = '--';
			}
			// get report to
			$reports_to = $this->Xin_model->read_user_info($r->reports_to);
			// user full name
			if (!is_null($reports_to)) {
				$manager_name = $reports_to[0]->first_name . ' ' . $reports_to[0]->last_name;
			} else {
				$manager_name = '--';
			}
			// get designation
			$designation = $this->Designation_model->read_designation_information($r->designation_id);
			if (!is_null($designation)) {
				$designation_name = $designation[0]->designation_name;
			} else {
				$designation_name = '--';
			}
			// department
			$department = $this->Department_model->read_department_information($r->department_id);
			if (!is_null($department)) {
				$department_name = $department[0]->department_name;
			} else {
				$department_name = '--';
			}
			// location
			$location = $this->Location_model->read_location_information($r->location_id);
			if (!is_null($location)) {
				$location_name = $location[0]->location_name;
			} else {
				$location_name = '--';
			}

			$department_designation = $designation_name . ' (' . $department_name . ')';
			// get status
			if ($r->is_active == 0): $status = '<span class="badge bg-red">' . $this->lang->line('xin_employees_inactive') . '</span>';
			elseif ($r->is_active == 1):
				$status = '<span class="badge bg-green">' . $this->lang->line('xin_employees_active') . '</span>';
			endif;

			if ($r->user_id != '1') {
				if (has_access('203')) {
					$del_opt = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->user_id . '"><span class="fa fa-trash"></span></button></span>';
				} else {
					$del_opt = '';
				}
			} else {
				$del_opt = '';
			}
			if (has_access('202')) {
				$view_opt = ' <span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view_details') . '"><a href="' . site_url() . 'admin/employees/detail/' . $r->user_id . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-arrow-circle-right"></span></button></a></span>';
			} else {
				$view_opt = '';
			}
			$function = $view_opt . $del_opt . '';
			if ($r->wages_type == 1) {
				$bsalary = $this->Xin_model->currency_sign($r->basic_salary);
			} else {
				$bsalary = $this->Xin_model->currency_sign($r->daily_wages);
			}

			if ($r->profile_picture != '' && $r->profile_picture != 'no file') {
				$ol = '<a href="javascript:void(0);"><span class="avatar box-32"><img src="' . base_url() . 'uploads/profile/' . $r->profile_picture . '" class="user-image-hr" alt=""></span></a>';
			} else {
				if ($r->gender == 'Male') {
					$de_file = base_url() . 'uploads/profile/default_male.jpg';
				} else {
					$de_file = base_url() . 'uploads/profile/default_female.jpg';
				}
				$ol = '<a href="javascript:void(0);"><span class="avatar box-32"><img src="' . $de_file . '" class="user-image-hr" alt=""></span></a>';
			}
			//shift info
			$office_shift = $this->Timesheet_model->read_office_shift_information($r->office_shift_id);
			if (!is_null($office_shift)) {
				$shift = $office_shift[0]->shift_name;
			} else {
				$shift = '--';
			}
			$diff = abs(strtotime(date('d-m-Y'))) - (strtotime($r->date_of_joining));
			$total_year = floor($diff / (365 * 60 * 60 * 24));
			$total_month = floor($diff - $total_year * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24);
			$employee_name = $ol . $full_name . '<br><small class="text-muted hrsale-text-info-margin"><i>' . $this->lang->line('xin_employees_id') . ': ' . $r->employee_id . '<i></i></i></small><br><small class="text-muted hrsale-text-info-margin"><i>' . $this->lang->line('xin_e_details_shift') . ': ' . $shift . '<i></i></i></small><br><small class="text-muted hrsale-text-info-margin"><i>Service Years:' . round($total_year) . 'years ' . round($total_month) . 'months</i></small>';
			$employee_name .= '<br><small class="text-muted hrsale-text-info-margin">
										<a target="_blank" href="' . site_url('admin/employees/download_id/') . $r->user_id . '"> Download ID
											<i class="fa fa-arrow-circle-right">
											</i>
										</a>
									</small>';
			if (has_access('421')) {
				$employee_name .= '<br><small class="text-muted hrsale-text-info-margin"><i><a target="_blank" href="' . site_url('admin/employees/download_profile/') . $r->user_id . '">' . $this->lang->line('xin_download_profile_title') . ' <i class="fa fa-arrow-circle-right"></i></a><i></i></i></small>';
			}

			$comp_name = $comp_name . '<br><small class="text-muted"><i>' . $this->lang->line('xin_location') . ': ' . $location_name . '<i></i></i></small><br><small class="text-muted"><i>' . $this->lang->line('left_department') . ': ' . $department_name . '<i></i></i></small><br><small class="text-muted"><i>' . $this->lang->line('left_designation') . ': ' . $designation_name . '<i></i></i></small>';

			$contact_info = '<i class="fa fa-user" data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('dashboard_username') . '"></i> ' . $r->username . '<br><i class="fa fa-envelope" data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('dashboard_email') . '"></i> ' . $r->email . '<br><i class="fa fa-phone" data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_contact_number') . '"></i> ' . $r->contact_no;

			$role_status = $role_name . '<br>' . $status;

			// Doc column
			$docs_menu = '
				<div class="dropdown">
					<button class="btn dropdown-toggle doc_dot" type="button" data-toggle="dropdown">
						<i class="ti-more"></i>
					</button>
					<div class="dropdown-menu">
						<a class="dropdown-item" href="' . site_url('admin/empdocs/bank_declaration_pdf/') . $r->user_id . '">Bank Declaration</a>
						<a class="dropdown-item" href="' . site_url('admin/empdocs/index/') . $r->user_id . '">Doc 2</a>
						<a class="dropdown-item" href="' . site_url('admin/empdocs/index/') . $r->user_id . '">Doc 3</a>
						<a class="dropdown-item" href="' . site_url('admin/empdocs/index/') . $r->user_id . '">Doc 4</a>
						<a class="dropdown-item" href="' . site_url('admin/empdocs/index/') . $r->user_id . '">Doc 5</a>
						<a class="dropdown-item" href="' . site_url('admin/empdocs/index/') . $r->user_id . '">Doc 6</a>
						<a class="dropdown-item" href="' . site_url('admin/empdocs/index/') . $r->user_id . '">Doc 7</a>
						<a class="dropdown-item" href="' . site_url('admin/empdocs/index/') . $r->user_id . '">Doc 8</a>
						<a class="dropdown-item" href="' . site_url('admin/empdocs/index/') . $r->user_id . '">Doc 9</a>
						<a class="dropdown-item" href="' . site_url('admin/empdocs/index/') . $r->user_id . '">Doc 10</a>
						<a class="dropdown-item" href="' . site_url('admin/empdocs/index/') . $r->user_id . '">Doc 11</a>
						<a class="dropdown-item" href="' . site_url('admin/empdocs/index/') . $r->user_id . '">Doc 12</a>
					</div>
				</div>
			';

			$data[] = array(
				$function,
				// $r->user_id,
				$employee_name,
				$comp_name,
				$contact_info,
				$manager_name,
				$role_status,
				// $docs_menu,

			);
		}
		$output = array(
			"draw" => $draw,
			"recordsTotal" => $employee->num_rows(),
			"recordsFiltered" => $employee->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	public function myteam_employees_list()
	{

		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employees_list", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
		$system = $this->Xin_model->read_setting_info(1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$employee = $this->Employees_model->get_my_team_employees($session['user_id']);

		$data = array();

		foreach ($employee->result() as $r) {

			// get company
			$company = $this->Xin_model->read_company_info($r->company_id);
			if (!is_null($company)) {
				$comp_name = $company[0]->name;
			} else {
				$comp_name = '--';
			}

			// user full name
			$full_name = $r->first_name . ' ' . $r->last_name;
			// user role
			$role = $this->Xin_model->read_user_role_info($r->user_id);
			if (!is_null($role)) {
				$role_name = $role[0]->role_name;
			} else {
				$role_name = '--';
			}
			// get report to
			$reports_to = $this->Xin_model->read_user_info($r->reports_to);
			// user full name
			if (!is_null($reports_to)) {
				$manager_name = $reports_to[0]->first_name . ' ' . $reports_to[0]->last_name;
			} else {
				$manager_name = '--';
			}
			// get designation
			$designation = $this->Designation_model->read_designation_information($r->designation_id);
			if (!is_null($designation)) {
				$designation_name = $designation[0]->designation_name;
			} else {
				$designation_name = '--';
			}
			// department
			$department = $this->Department_model->read_department_information($r->department_id);
			if (!is_null($department)) {
				$department_name = $department[0]->department_name;
			} else {
				$department_name = '--';
			}
			// location
			$location = $this->Location_model->read_location_information($r->location_id);
			if (!is_null($location)) {
				$location_name = $location[0]->location_name;
			} else {
				$location_name = '--';
			}

			$department_designation = $designation_name . ' (' . $department_name . ')';
			// get status
			if ($r->is_active == 0): $status = '<span class="badge bg-red">' . $this->lang->line('xin_employees_inactive') . '</span>';
			elseif ($r->is_active == 1):
				$status = '<span class="badge bg-green">' . $this->lang->line('xin_employees_active') . '</span>';
			endif;

			if ($r->user_id != '1') {
				if (has_access('203')) {
					$del_opt = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->user_id . '"><span class="fa fa-trash"></span></button></span>';
				} else {
					$del_opt = '';
				}
			} else {
				$del_opt = '';
			}
			if (has_access('202')) {
				$view_opt = ' <span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view_details') . '"><a href="' . site_url() . 'admin/employees/detail/' . $r->user_id . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-arrow-circle-right"></span></button></a></span>';
			} else {
				$view_opt = '';
			}
			$function = $view_opt . $del_opt . '';
			if ($r->wages_type == 1) {
				$bsalary = $this->Xin_model->currency_sign($r->basic_salary);
			} else {
				$bsalary = $this->Xin_model->currency_sign($r->daily_wages);
			}

			if ($r->profile_picture != '' && $r->profile_picture != 'no file') {
				$ol = '<a href="javascript:void(0);"><span class="avatar box-32"><img src="' . base_url() . 'uploads/profile/' . $r->profile_picture . '" class="user-image-hr" alt=""></span></a>';
			} else {
				if ($r->gender == 'Male') {
					$de_file = base_url() . 'uploads/profile/default_male.jpg';
				} else {
					$de_file = base_url() . 'uploads/profile/default_female.jpg';
				}
				$ol = '<a href="javascript:void(0);"><span class="avatar box-32"><img src="' . $de_file . '" class="user-image-hr" alt=""></span></a>';
			}
			//shift info
			$office_shift = $this->Timesheet_model->read_office_shift_information($r->office_shift_id);
			if (!is_null($office_shift)) {
				$shift = $office_shift[0]->shift_name;
			} else {
				$shift = '--';
			}
			$employee_name = $ol . $full_name . '<br><small class="text-muted hrsale-text-info-margin"><i>' . $this->lang->line('xin_employees_id') . ': ' . $r->employee_id . '<i></i></i></small><br><small class="text-muted hrsale-text-info-margin"><i>' . $this->lang->line('xin_e_details_shift') . ': ' . $shift . '<i></i></i></small>';
			if (has_access('421')) {
				$employee_name .= '<br><small class="text-muted hrsale-text-info-margin"><i><a target="_blank" href="' . site_url('admin/employees/download_profile/') . $r->user_id . '">' . $this->lang->line('xin_download_profile_title') . ' <i class="fa fa-arrow-circle-right"></i></a><i></i></i></small>';
			}

			$comp_name = $comp_name . '<br><small class="text-muted"><i>' . $this->lang->line('xin_location') . ': ' . $location_name . '<i></i></i></small><br><small class="text-muted"><i>' . $this->lang->line('left_department') . ': ' . $department_name . '<i></i></i></small><br><small class="text-muted"><i>' . $this->lang->line('left_designation') . ': ' . $designation_name . '<i></i></i></small>';

			$contact_info = '<i class="fa fa-user" data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('dashboard_username') . '"></i> ' . $r->username . '<br><i class="fa fa-envelope" data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('dashboard_email') . '"></i> ' . $r->email . '<br><i class="fa fa-phone" data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_contact_number') . '"></i> ' . $r->contact_no;

			$role_status = $role_name . '<br>' . $status;
			$data[] = array(
				$function,
				$employee_name,
				$comp_name,
				$contact_info,
				$manager_name,
				$role_status,
			);
		}
		$output = array(
			"draw" => $draw,
			"recordsTotal" => $employee->num_rows(),
			"recordsFiltered" => $employee->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	public function download_profile_old()
	{
		$system = $this->Xin_model->read_setting_info(1);
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		$key = $this->uri->segment(4);
		$user = $this->Xin_model->read_user_info($key);
		if (is_null($user)) {
			redirect('admin/employees');
		}
		if (!has_access('421')) {
			redirect('admin/employees');
		}

		$_des_name = $this->Designation_model->read_designation_information($user[0]->designation_id);
		if (!is_null($_des_name)) {
			$_designation_name = $_des_name[0]->designation_name;
		} else {
			$_designation_name = '';
		}
		$department = $this->Department_model->read_department_information($user[0]->department_id);
		if (!is_null($department)) {
			$_department_name = $department[0]->department_name;
		} else {
			$_department_name = '';
		}
		$fname = $user[0]->first_name . ' ' . $user[0]->last_name;
		// company info
		$company = $this->Xin_model->read_company_info($user[0]->company_id);
		if (!is_null($company)) {
			$company_name = $company[0]->name;
			$address_1 = $company[0]->address_1;
			$address_2 = $company[0]->address_2;
			$city = $company[0]->city;
			$state = $company[0]->state;
			$zipcode = $company[0]->zipcode;
			$country = $this->Xin_model->read_country_info($company[0]->country);
			if (!is_null($country)) {
				$country_name = $country[0]->country_name;
			} else {
				$country_name = '--';
			}
			$c_info_email = $company[0]->email;
			$c_info_phone = $company[0]->contact_number;
		} else {
			$company_name = '--';
			$address_1 = '--';
			$address_2 = '--';
			$city = '--';
			$state = '--';
			$zipcode = '--';
			$country_name = '--';
			$c_info_email = '--';
			$c_info_phone = '--';
		}
		$location = $this->Location_model->read_location_information($user[0]->location_id);
		if (!is_null($location)) {
			$location_name = $location[0]->location_name;
		} else {
			$location_name = '--';
		}
		$user_role = $this->Roles_model->read_role_information($user[0]->user_role_id);
		if (!is_null($user_role)) {
			$iuser_role = $user_role[0]->role_name;
		} else {
			$iuser_role = '--';
		}
		// set default header data
		//$c_info_address = $address_1.' '.$address_2.', '.$city.' - '.$zipcode.', '.$country_name;
		$c_info_address = $address_1 . ' ' . $address_2 . ', ' . $city . ' - ' . $zipcode;
		//$email_phone_address = "$c_info_address \n".$this->lang->line('xin_phone')." : $c_info_phone | ".$this->lang->line('dashboard_email')." : $c_info_email ";

		$company_info = $this->lang->line('left_company') . ": $company_name | " . $this->lang->line('left_location') . ": $location_name \n";
		$designation_info = $this->lang->line('left_department') . ": $_department_name | " . $this->lang->line('left_designation') . ": $_designation_name \n";

		$header_string = "$company_info" . "$designation_info";
		// set document information
		$pdf->SetCreator('HRSALE');
		$pdf->SetAuthor('HRSALE');
		//$pdf->SetTitle('Workable-Zone - Payslip');
		//$pdf->SetSubject('TCPDF Tutorial');
		//$pdf->SetKeywords('TCPDF, PDF, example, test, guide');
		if ($user[0]->profile_picture != '' && $user[0]->profile_picture != 'no file') {
			$ol = 'uploads/profile/' . $user[0]->profile_picture;
		} else {
			if ($user[0]->gender == 'Male') {
				$de_file = 'uploads/profile/default_male.jpg';
			} else {
				$de_file = 'uploads/profile/default_female.jpg';
			}
			$ol = $de_file;
		}

		$header_namae = $fname . ' ' . $this->lang->line('xin_profile');
		$pdf->SetHeaderData('../../../' . $ol, 15, $header_namae, $header_string);

		$pdf->setFooterData(array(0, 64, 0), array(0, 64, 128));

		// set header and footer fonts
		$pdf->setHeaderFont(array('helvetica', '', 11.5));
		$pdf->setFooterFont(array('helvetica', '', 9));

		// set default monospaced font
		$pdf->SetDefaultMonospacedFont('courier');

		// set margins
		$pdf->SetMargins(15, 27, 15);
		$pdf->SetHeaderMargin(5);
		$pdf->SetFooterMargin(10);

		// set auto page breaks
		$pdf->SetAutoPageBreak(true, 25);

		// set image scale factor
		$pdf->setImageScale(1.25);
		$pdf->SetAuthor('HRSALE');
		$pdf->SetTitle($company_name . ' - ' . $this->lang->line('xin_download_profile_title'));
		$pdf->SetSubject($this->lang->line('xin_download_profile_title'));
		$pdf->SetKeywords($this->lang->line('xin_download_profile_title'));
		// set font
		$pdf->SetFont('helvetica', 'B', 10);

		// set header and footer fonts
		$pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
		$pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

		// set default monospaced font
		$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

		// set margins
		$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
		$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
		$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

		// set auto page breaks
		$pdf->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);

		// set image scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

		// ---------------------------------------------------------

		// set default font subsetting mode
		$pdf->setFontSubsetting(true);

		// Set font
		// dejavusans is a UTF-8 Unicode font, if you only need to
		// print standard ASCII chars, you can use core fonts like
		// helvetica or times to reduce file size.
		$pdf->SetFont('dejavusans', '', 10, '', true);

		// Add a page
		// This method has several options, check the source code documentation for more information.
		$pdf->AddPage();
		/*$tbl = '<br>
		<table cellpadding="1" cellspacing="1" border="0">
		<tr>
		<td align="center"><h1>'.$fname.'</h1></td>
		</tr>
		</table>
		';
		$pdf->writeHTML($tbl, true, false, false, false, '');*/
		// -----------------------------------------------------------------------------
		$date_of_joining = $this->Xin_model->set_date_format($user[0]->date_of_joining);

		// set cell padding
		$pdf->setCellPaddings(1, 1, 1, 1);

		// set cell margins
		$pdf->setCellMargins(0, 0, 0, 0);

		// set color for background
		$pdf->SetFillColor(255, 255, 127);
		/////////////////////////////////////////////////////////////////////////////////
		if ($user[0]->marital_status == 'Single') {
			$mstatus = $this->lang->line('xin_status_single');
		} else if ($user[0]->marital_status == 'Married') {
			$mstatus = $this->lang->line('xin_status_married');
		} else if ($user[0]->marital_status == 'Widowed') {
			$mstatus = $this->lang->line('xin_status_widowed');
		} else if ($user[0]->marital_status == 'Divorced or Separated') {
			$mstatus = $this->lang->line('xin_status_divorced_separated');
		} else {
			$mstatus = $this->lang->line('xin_status_single');
		}
		if ($user[0]->is_active == '0') {
			$isactive = $this->lang->line('xin_employees_inactive');
		} else if ($user[0]->is_active == '1') {
			$isactive = $this->lang->line('xin_employees_active');
		} else {
			$isactive = $this->lang->line('xin_employees_inactive');
		}
		$tbl_2 = '
		<table cellpadding="2" cellspacing="0" border="1">
			<tr bgcolor="#e0e0e0" >
			<td colspan="6"><strong>' . $this->lang->line('xin_e_details_basic') . '</strong></td>
			</tr>
			<tr>
				<td>' . $this->lang->line('dashboard_username') . '</td>
				<td colspan="2">' . $user[0]->username . '</td>
				<td>' . $this->lang->line('dashboard_email') . '</td>
				<td colspan="2">' . $user[0]->email . '</td>
			</tr>
			<tr>
				<td>' . $this->lang->line('dashboard_employee_id') . '</td>
				<td colspan="2">' . $user[0]->employee_id . '</td>
				<td>' . $this->lang->line('xin_employee_role') . '</td>
				<td colspan="2">' . $iuser_role . '</td>
			</tr>
			<tr>
				<td>' . $this->lang->line('dashboard_xin_status') . '</td>
				<td>' . $isactive . '</td>
				<td>' . $this->lang->line('xin_employee_gender') . '</td>
				<td>' . $user[0]->gender . '</td>
				<td>' . $this->lang->line('xin_employee_mstatus') . '</td>
				<td>' . $mstatus . '</td>
			</tr>
			<tr>
				<td>' . $this->lang->line('xin_employee_doj') . '</td>
				<td colspan="2">' . $date_of_joining . '</td>
				<td>' . $this->lang->line('dashboard_contact') . '#</td>
				<td colspan="2">' . $user[0]->contact_no . '</td>
			</tr>
			<tr>
				<td>' . $this->lang->line('xin_state') . '</td>
				<td>' . $user[0]->state . '</td>
				<td>' . $this->lang->line('xin_city') . '</td>
				<td>' . $user[0]->city . '</td>
				<td>' . $this->lang->line('xin_zipcode') . '</td>
				<td>' . $user[0]->zipcode . '</td>
			</tr>
			<tr>
				<td>' . $this->lang->line('xin_employee_address') . '</td>
				<td colspan="5">' . $user[0]->address . '</td>
			</tr>
		</table>';
		$pdf->writeHTML($tbl_2, true, false, false, false, '');
		//salary
		if ($user[0]->wages_type == 1) {
			$salary_opt = $this->lang->line('xin_payroll_basic_salary');
		} else {
			$salary_opt = $this->lang->line('xin_employee_daily_wages');
		}
		$tbl_3 = '
		<table cellpadding="2" cellspacing="0" border="1">
			<tr bgcolor="#e0e0e0">
			<td colspan="4"><strong>' . $this->lang->line('xin_salary_title') . '</strong></td>
			</tr>
			<tr>
				<td>' . $this->lang->line('xin_salary_title') . '</td>
				<td>' . $this->Xin_model->currency_sign($user[0]->basic_salary) . '</td>
				<td>' . $this->lang->line('xin_employee_type_wages') . '</td>
				<td>' . $salary_opt . '</td>
			</tr>
			</table>';
		$pdf->writeHTML($tbl_3, true, false, false, false, '');
		//CORE HR
		// awards
		$count_awards = $this->Xin_model->get_employee_awards_count($user[0]->user_id);
		if ($count_awards > 0) {
			$tbl_4 = '
		<table cellpadding="2" cellspacing="0" border="1">
			<tr bgcolor="#e0e0e0">
			<td colspan="3"><strong>' . $this->lang->line('left_awards') . '</strong></td>
			</tr>
			<tr>
				<td>' . $this->lang->line('xin_award_name') . '</td>
				<td>' . $this->lang->line('xin_gift') . '</td>
				<td>' . $this->lang->line('xin_award_month_year') . '</td>
			</tr>';
			$award = $this->Awards_model->get_employee_awards($user[0]->user_id);
			foreach ($award->result() as $r) {
				// get award type
				$award_type = $this->Awards_model->read_award_type_information($r->award_type_id);
				if (!is_null($award_type)) {
					$award_type = $award_type[0]->award_type;
				} else {
					$award_type = '--';
				}
				$d = explode('-', $r->award_month_year);
				$get_month = date('F', mktime(0, 0, 0, $d[1], 10));
				$award_date = $get_month . ', ' . $d[0];
				// get currency
				if ($r->cash_price == '') {
					$currency = $this->Xin_model->currency_sign(0);
				} else {
					$currency = $this->Xin_model->currency_sign($r->cash_price);
				}
				$tbl_4 .= '
			<tr>
				<td>' . $award_type . '</td>
				<td>' . $r->gift_item . '</td>
				<td>' . $award_date . '</td>
			</tr>';
			}
			$tbl_4 .= '</table>';
			$pdf->writeHTML($tbl_4, true, false, false, false, '');
		}
		// TRAINING
		$count_training = $this->Xin_model->get_employee_training_count($user[0]->user_id);
		if ($count_training > 0) {
			$tbl_5 = '
		<table cellpadding="2" cellspacing="0" border="1">
			<tr bgcolor="#e0e0e0">
			<td colspan="4"><strong>' . $this->lang->line('left_training') . '</strong></td>
			</tr>
			<tr>
				<td>' . $this->lang->line('left_training_type') . '</td>
				<td>' . $this->lang->line('xin_trainer') . '</td>
				<td>' . $this->lang->line('xin_training_duration') . '</td>
				<td>' . $this->lang->line('xin_cost') . '</td>
			</tr>';
			$training = $this->Training_model->get_employee_training($user[0]->user_id);
			foreach ($training->result() as $tr_in) {
				// get training type
				$type = $this->Training_model->read_training_type_information($tr_in->training_type_id);
				if (!is_null($type)) {
					$itype = $type[0]->type;
				} else {
					$itype = '--';
				}
				// get trainer
				$trainer = $this->Xin_model->read_user_info($tr_in->trainer_id);
				// employee full name
				if (!is_null($trainer)) {
					$trainer_name = $trainer[0]->first_name . ' ' . $trainer[0]->last_name;
				} else {
					$trainer_name = '--';
				}
				// get end date
				$finish_date = $this->Xin_model->set_date_format($tr_in->finish_date);
				if ($tr_in->training_status == 0):
					$training_status = $this->lang->line('xin_pending');
				elseif ($tr_in->training_status == 1):
					$training_status = $this->lang->line('xin_started');
				elseif ($tr_in->training_status == 2):
					$training_status = $this->lang->line('xin_completed');
				else:
					$training_status = $this->lang->line('xin_terminated');
				endif;
				$tbl_5 .= '
			<tr>
				<td>' . $itype . '</td>
				<td>' . $trainer_name . '</td>
				<td>' . $finish_date . '</td>
				<td>' . $training_status . '</td>
			</tr>';
			}
			$tbl_5 .= '</table>';
			$pdf->writeHTML($tbl_5, true, false, false, false, '');
		}
		// warning
		$count_warning = $this->Xin_model->get_employee_warning_count($user[0]->user_id);
		if ($count_warning > 0) {
			$tbl_5 = '
		<table cellpadding="2" cellspacing="0" border="1">
			<tr bgcolor="#e0e0e0">
			<td colspan="4"><strong>' . $this->lang->line('left_warnings') . '</strong></td>
			</tr>
			<tr>
				<td>' . $this->lang->line('xin_subject') . '</td>
				<td>' . $this->lang->line('xin_warning_type') . '</td>
				<td>' . $this->lang->line('xin_warning_date') . '</td>
				<td>' . $this->lang->line('xin_warning_by') . '</td>
			</tr>';
			$warning = $this->Warning_model->get_employee_warning($user[0]->user_id);
			foreach ($warning->result() as $wr) {
				// get warning date
				$warning_date = $this->Xin_model->set_date_format($wr->warning_date);
				// get warning type
				$warning_type = $this->Warning_model->read_warning_type_information($wr->warning_type_id);
				if (!is_null($warning_type)) {
					$wtype = $warning_type[0]->type;
				} else {
					$wtype = '--';
				}
				// get user > warning by
				$user_by = $this->Xin_model->read_user_info($wr->warning_by);
				// user full name
				if (!is_null($user_by)) {
					$warning_by = $user_by[0]->first_name . ' ' . $user_by[0]->last_name;
				} else {
					$warning_by = '--';
				}
				$tbl_5 .= '
			<tr>
				<td>' . $wr->subject . '</td>
				<td>' . $wtype . '</td>
				<td>' . $warning_date . '</td>
				<td>' . $warning_by . '</td>
			</tr>';
			}
			$tbl_5 .= '</table>';
			$pdf->writeHTML($tbl_5, true, false, false, false, '');
		}
		// travel
		$travel_count = $this->Xin_model->get_employee_travel_count($user[0]->user_id);
		if ($travel_count > 0) {
			$tbl_6 = '
		<table cellpadding="2" cellspacing="0" border="1">
			<tr bgcolor="#e0e0e0">
			<td colspan="5"><strong>' . $this->lang->line('xin_travel') . '</strong></td>
			</tr>
			<tr>
				<td>' . $this->lang->line('xin_visit_place') . '</td>
				<td colspan="2">' . $this->lang->line('xin_budget_title') . '</td>
				<td>' . $this->lang->line('dashboard_xin_status') . '</td>
				<td>' . $this->lang->line('xin_end_date') . '</td>
			</tr>';
			$travel = $this->Travel_model->get_employee_travel($user[0]->user_id);
			foreach ($travel->result() as $trv) {
				// get warning date
				//$warning_date = $this->Xin_model->set_date_format($trv->warning_date);
				if ($trv->status == 0):
					$status = $this->lang->line('xin_pending');
				elseif ($trv->status == 1):
					$status = $this->lang->line('xin_accepted');
				else:
					$status = $this->lang->line('xin_rejected');
				endif;
				$expected_budget = $this->Xin_model->currency_sign($trv->expected_budget);
				$actual_budget = $this->Xin_model->currency_sign($trv->actual_budget);
				$t_budget = $this->lang->line('xin_expected_travel_budget') . ': ' . $expected_budget . '<br>' . $this->lang->line('xin_actual_travel_budget') . ': ' . $expected_budget;
				// get end date
				$end_date = $this->Xin_model->set_date_format($trv->end_date);
				$tbl_6 .= '
			<tr>
				<td>' . $trv->visit_place . '</td>
				<td colspan="2">' . $t_budget . '</td>
				<td>' . $status . '</td>
				<td>' . $end_date . '</td>
			</tr>';
			}
			$tbl_6 .= '</table>';
			$pdf->writeHTML($tbl_6, true, false, false, false, '');
		}

		// tickets
		$tickets_count = $this->Xin_model->get_employee_tickets_count($user[0]->user_id);
		if ($tickets_count > 0) {
			$tbl_7 = '
		<table cellpadding="2" cellspacing="0" border="1">
			<tr bgcolor="#e0e0e0">
			<td colspan="5"><strong>' . $this->lang->line('left_tickets') . '</strong></td>
			</tr>
			<tr>
				<td>' . $this->lang->line('xin_ticket_code') . '</td>
				<td>' . $this->lang->line('xin_subject') . '</td>
				<td>' . $this->lang->line('xin_p_priority') . '</td>
				<td  colspan="2">' . $this->lang->line('xin_e_details_date') . '</td>
			</tr>';
			$ticket = $this->Tickets_model->get_employee_tickets($user[0]->user_id);
			foreach ($ticket->result() as $tkts) {

				if ($tkts->ticket_priority == 0):
					$ticket_priority = $this->lang->line('xin_low');
				elseif ($tkts->ticket_priority == 2):
					$ticket_priority = $this->lang->line('xin_medium');
				elseif ($tkts->ticket_priority == 3):
					$ticket_priority = $this->lang->line('xin_high');
				elseif ($tkts->ticket_priority == 4):
					$ticket_priority = $this->lang->line('xin_critical');
				else:
					$ticket_priority = $this->lang->line('xin_low');
				endif;
				if ($tkts->ticket_status == 1):
					$status = $this->lang->line('xin_open');
				else:
					$status = $this->lang->line('xin_closed');
				endif;

				// ticket_code
				$iticket_code = $tkts->ticket_code . '<br>' . $status;
				$created_at = date('h:i A', strtotime($tkts->created_at));
				$_date = explode(' ', $tkts->created_at);
				$edate = $this->Xin_model->set_date_format($_date[0]);
				$_created_at = $edate . ' ' . $created_at;

				$tbl_7 .= '
			<tr>
				<td>' . $iticket_code . '</td>
				<td>' . $tkts->subject . '</td>
				<td>' . $ticket_priority . '</td>
				<td colspan="2">' . $_created_at . '</td>
			</tr>';
			}
			$tbl_7 .= '</table>';
			$pdf->writeHTML($tbl_7, true, false, false, false, '');
		}

		// projects
		$projects_count = $this->Xin_model->get_employee_projects_count($user[0]->user_id);
		if ($projects_count > 0) {
			$tbl_8 = '
		<table cellpadding="2" cellspacing="0" border="1">
			<tr bgcolor="#e0e0e0">
			<td colspan="5"><strong>' . $this->lang->line('left_projects') . '</strong></td>
			</tr>
			<tr>
				<td>' . $this->lang->line('dashboard_xin_title') . '</td>
				<td>' . $this->lang->line('dashboard_xin_progress') . '</td>
				<td>' . $this->lang->line('xin_end_date') . '</td>
				<td  colspan="2">' . $this->lang->line('dashboard_xin_status') . '</td>
			</tr>';
			$project = $this->Project_model->get_employee_projects($user[0]->user_id);
			foreach ($project->result() as $prj) {

				if ($prj->status == 0) {
					$status = $this->lang->line('xin_not_started');
				} else if ($prj->status == 1) {
					$status = $this->lang->line('xin_in_progress');
				} else if ($prj->status == 2) {
					$status = $this->lang->line('xin_completed');
				} else {
					$status = $this->lang->line('xin_deffered');
				}

				$pdate = $this->Xin_model->set_date_format($prj->end_date);

				$tbl_8 .= '
				<tr>
					<td>' . $prj->title . '</td>
					<td>' . $prj->project_progress . '% ' . $this->lang->line('xin_completed') . '</td>
					<td>' . $pdate . '</td>
					<td colspan="2">' . $status . '</td>
				</tr>';
			}
			$tbl_8 .= '</table>';
			$pdf->writeHTML($tbl_8, true, false, false, false, '');
		}
		// tasks
		$tasks_count = $this->Xin_model->get_employee_tasks_count($user[0]->user_id);
		if ($tasks_count > 0) {
			$tbl_9 = '
		<table cellpadding="2" cellspacing="0" border="1">
			<tr bgcolor="#e0e0e0">
			<td colspan="5"><strong>' . $this->lang->line('left_tasks') . '</strong></td>
			</tr>
			<tr>
				<td>' . $this->lang->line('dashboard_xin_title') . '</td>
				<td>' . $this->lang->line('dashboard_xin_progress') . '</td>
				<td>' . $this->lang->line('xin_end_date') . '</td>
				<td  colspan="2">' . $this->lang->line('dashboard_xin_status') . '</td>
			</tr>';
			$task = $this->Timesheet_model->get_employee_tasks($user[0]->user_id);
			foreach ($task->result() as $tsk) {

				// task end date
				$tdate = $this->Xin_model->set_date_format($tsk->end_date);
				// task status
				if ($tsk->task_status == 0) {
					$status = $this->lang->line('xin_not_started');
				} else if ($tsk->task_status == 1) {
					$status = $this->lang->line('xin_in_progress');
				} else if ($tsk->task_status == 2) {
					$status = $this->lang->line('xin_completed');
				} else {
					$status = $this->lang->line('xin_deffered');
				}

				$tbl_9 .= '
				<tr>
					<td>' . $tsk->task_name . '</td>
					<td>' . $tsk->task_progress . '% ' . $this->lang->line('xin_completed') . '</td>
					<td>' . $tdate . '</td>
					<td colspan="2">' . $status . '</td>
				</tr>';
			}
			$tbl_9 .= '</table>';
			$pdf->writeHTML($tbl_9, true, false, false, false, '');
		}
		// assets
		$assets_count = $this->Xin_model->get_employee_assets_count($user[0]->user_id);
		if ($assets_count > 0) {
			$tbl_10 = '
		<table cellpadding="2" cellspacing="0" border="1">
			<tr bgcolor="#e0e0e0">
			<td colspan="5"><strong>' . $this->lang->line('xin_assets') . '</strong></td>
			</tr>
			<tr>
				<td>' . $this->lang->line('xin_asset_name') . '</td>
				<td>' . $this->lang->line('xin_acc_category') . '</td>
				<td colspan="2">' . $this->lang->line('xin_company_asset_code') . '</td>
				<td>' . $this->lang->line('xin_is_working') . '</td>
			</tr>';
			$assets = $this->Assets_model->get_employee_assets($user[0]->user_id);
			foreach ($assets->result() as $asts) {

				// get category
				$assets_category = $this->Assets_model->read_assets_category_info($asts->assets_category_id);
				if (!is_null($assets_category)) {
					$category = $assets_category[0]->category_name;
				} else {
					$category = '--';
				}
				//working?
				if ($asts->is_working == 1) {
					$working = $this->lang->line('xin_yes');
				} else {
					$working = $this->lang->line('xin_no');
				}

				$tbl_10 .= '
				<tr>
					<td>' . $asts->name . '</td>
					<td>' . $category . '</td>
					<td colspan="2">' . $asts->company_asset_code . '</td>
					<td>' . $working . '</td>
				</tr>';
			}
			$tbl_10 .= '</table>';
			$pdf->writeHTML($tbl_10, true, false, false, false, '');
		}
		// meetings
		$meetings_count = $this->Xin_model->get_employee_meetings_count($user[0]->user_id);
		if ($meetings_count > 0) {
			$tbl_11 = '
		<table cellpadding="2" cellspacing="0" border="1">
			<tr bgcolor="#e0e0e0">
			<td colspan="3"><strong>' . $this->lang->line('xin_hr_meetings') . '</strong></td>
			</tr>
			<tr>
				<td>' . $this->lang->line('xin_hr_meeting_title') . '</td>
				<td>' . $this->lang->line('xin_hr_meeting_date') . '</td>
				<td>' . $this->lang->line('xin_hr_meeting_time') . '</td>
			</tr>';
			$meetings = $this->Meetings_model->get_employee_meetings($user[0]->user_id);
			foreach ($meetings->result() as $meetings_hr) {

				// get start date and end date
				$meeting_date = $this->Xin_model->set_date_format($meetings_hr->meeting_date);
				$meeting_time = new DateTime($meetings_hr->meeting_time);
				$metime = $meeting_time->format('h:i a');

				$tbl_11 .= '
				<tr>
					<td>' . $meetings_hr->meeting_title . '</td>
					<td>' . $meeting_date . '</td>
					<td>' . $metime . '</td>
				</tr>';
			}
			$tbl_11 .= '</table>';
			$pdf->writeHTML($tbl_11, true, false, false, false, '');
		}
		// events
		$events_count = $this->Xin_model->get_employee_events_count($user[0]->user_id);
		if ($events_count > 0) {
			$tbl_12 = '
		<table cellpadding="2" cellspacing="0" border="1">
			<tr bgcolor="#e0e0e0">
			<td colspan="3"><strong>' . $this->lang->line('xin_hr_events') . '</strong></td>
			</tr>
			<tr>
				<td>' . $this->lang->line('xin_hr_event_title') . '</td>
				<td>' . $this->lang->line('xin_hr_event_date') . '</td>
				<td>' . $this->lang->line('xin_hr_event_time') . '</td>
			</tr>';
			$events = $this->Events_model->get_employee_events($user[0]->user_id);
			foreach ($events->result() as $events_hr) {

				// get start date and end date
				$sdate = $this->Xin_model->set_date_format($events_hr->event_date);
				// get time am/pm
				$event_time = new DateTime($events_hr->event_time);
				$etime = $event_time->format('h:i a');

				$tbl_12 .= '
				<tr>
					<td>' . $events_hr->event_title . '</td>
					<td>' . $sdate . '</td>
					<td>' . $etime . '</td>
				</tr>';
			}
			$tbl_12 .= '</table>';
			$pdf->writeHTML($tbl_12, true, false, false, false, '');
		}

		$fname = strtolower($fname);
		$pay_month = strtolower(date("F Y"));
		//Close and output PDF document
		ob_start();
		$pdf->Output('payslip_' . $fname . '_' . $pay_month . '.pdf', 'I');
		ob_end_flush();
	}
	public function download_profile()
	{
		$user_id = $this->uri->segment(4);

		if (!has_access('421')) {
			redirect('admin/employees');
		}

		$user_result = $this->Xin_model->read_user_info($user_id);
		if (is_null($user_result)) {
			redirect('admin/employees');
		}
		$user = $user_result[0];


		// --- 2. DATA GATHERING ---
		// Create a data array to pass to the view
		$data = [];

		// Basic Employee Info
		$data['user_data'] = $user;
		$data['first_name'] = $user->first_name;
		$data['last_name'] = $user->last_name;
		$data['user'] = $user;
		$data['date_of_joining'] = $this->Xin_model->set_date_format($user->date_of_joining);


		// Profile Picture Path
		if ($user->profile_picture != '' && $user->profile_picture != 'no file') {
			$data['profile_picture_path'] = 'uploads/profile/' . $user->profile_picture;
		} else {
			if ($user->gender == 'Male') {
				$data['profile_picture_path'] = 'uploads/profile/default_male.jpg';
			} else {
				$data['profile_picture_path'] = 'uploads/profile/default_female.jpg';
			}
		}

		// Designation
		$designation = $this->Designation_model->read_designation_information($user->designation_id);
		$data['designation_data'] = $designation;
		$data['designation_name'] = !is_null($designation) ? $designation[0]->designation_name : '--';

		// Department
		$department = $this->Department_model->read_department_information($user->department_id);
		$data['department_data'] = $department;
		$data['department_name'] = !is_null($department) ? $department[0]->department_name : '--';

		// Company
		$company = $this->Xin_model->read_company_info($user->company_id);
		$data['company_data'] = $company;
		$data['company_name'] = !is_null($company) ? $company[0]->name : '--';

		// User Role
		$user_role = $this->Roles_model->read_role_information($user->user_role_id);
		$data['user_role_name'] = !is_null($user_role) ? $user_role[0]->role_name : '--';

		// Salary Info
		$data['salary_amount'] = $this->Xin_model->currency_sign($user->basic_salary);
		$data['wages_type'] = ($user->wages_type == 1) ? $this->lang->line('xin_payroll_basic_salary') : $this->lang->line('xin_employee_daily_wages');
		// Other Statuses
		$marital_status_map = [
			'Single' => $this->lang->line('xin_status_single'),
			'Married' => $this->lang->line('xin_status_married'),
			'Widowed' => $this->lang->line('xin_status_widowed'),
			'Divorced or Separated' => $this->lang->line('xin_status_divorced_separated'),
		];
		$data['marital_status'] = $marital_status_map[$user->marital_status] ?? $this->lang->line('xin_status_single');
		$data['is_active'] = ($user->is_active == '1') ? $this->lang->line('xin_employees_active') : $this->lang->line('xin_employees_inactive');

		// Fetch related data sets
		$data['awards'] = $this->Awards_model->get_employee_awards($user_id)->result();
		$data['trainings'] = $this->Training_model->get_employee_training($user_id)->result();
		$data['warnings'] = $this->Warning_model->get_employee_warning($user_id)->result();
		$data['travels'] = $this->Travel_model->get_employee_travel($user_id)->result();
		$data['tickets'] = $this->Tickets_model->get_employee_tickets($user_id)->result();
		$data['projects'] = $this->Project_model->get_employee_projects($user_id)->result();
		$data['tasks'] = $this->Timesheet_model->get_employee_tasks($user_id)->result();
		$data['assets'] = $this->Assets_model->get_employee_assets($user_id)->result();
		$data['meetings'] = $this->Meetings_model->get_employee_meetings($user_id)->result();
		$data['events'] = $this->Events_model->get_employee_events($user_id)->result();

		// Models needed inside the view for lookups
		$data['Xin_model'] = $this->Xin_model;
		$data['Awards_model'] = $this->Awards_model;
		$data['Training_model'] = $this->Training_model;
		$data['Warning_model'] = $this->Warning_model;
		$data['Assets_model'] = $this->Assets_model;

		// echo '<pre>';print_r($data);die();
		// --- 3. PDF GENERATION ---

		// Load the view and get the HTML content
		// The third parameter `true` returns the view as a string
		$html_content = $this->load->view('admin/employees/employee_profile_pdf_template', $data, true);

		// Setup PDF
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		$pdf->SetCreator('HRSALE');
		$pdf->SetAuthor('HRSALE');
		$pdf->SetTitle($data['company_name'] . ' - Profile of ' . $user->first_name . ' ' . $user->last_name);
		$pdf->SetSubject('Employee Profile');

		// Remove default header/footer
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);

		$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
		$pdf->SetMargins(10, 10, 10);
		$pdf->SetAutoPageBreak(TRUE, 15);
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
		$pdf->setFontSubsetting(true);
		$pdf->SetFont('helvetica', '', 10, '', true);

		$pdf->AddPage();

		$pdf->writeHTML($html_content, true, false, true, false, '');

		// Clean output buffer
		ob_end_clean();

		$file_name = strtolower($user->first_name . '_' . $user->last_name . '_profile.pdf');
		$pdf->Output($file_name, 'I');
	}
	public function download_id()
	{
		$user_id = $this->uri->segment(4);

		if (!has_access('421')) {
			redirect('admin/employees');
		}

		$user_result = $this->Xin_model->read_user_info($user_id);
		if (is_null($user_result)) {
			redirect('admin/employees');
		}
		$user = $user_result[0];


		// --- 2. DATA GATHERING (Simplified for ID Card) ---
		$data = [];

		// Employee Info
		$data['full_name'] = strtoupper($user->first_name . ' ' . $user->last_name); // Combine and uppercase
		$data['employee_id'] = $user->employee_id ?? '--';
		$data['email'] = $user->email ?? '--';
		$data['contact_no'] = $user->contact_no ?? '--';
		// Format DOB to DD-MM-YYYY
		$data['date_of_birth'] = !empty($user->date_of_birth) ? date('d-m-Y', strtotime($user->date_of_birth)) : '--';
		$data['blood_group'] = $user->blood_group ?? '--';
		// Profile Picture Path (Absolute Path)
		if ($user->profile_picture != '' && $user->profile_picture != 'no file' && file_exists(FCPATH . 'uploads/profile/' . $user->profile_picture)) {
			// Use FCPATH to get the absolute server path needed by TCPDF
			$data['profile_picture_path'] = FCPATH . 'uploads/profile/' . $user->profile_picture;
		} else {
			// Provide absolute paths for defaults too
			if ($user->gender == 'Male' && file_exists(FCPATH . 'uploads/profile/default_male.jpg')) {
				$data['profile_picture_path'] = FCPATH . 'uploads/profile/default_male.jpg';
			} elseif ($user->gender == 'Female' && file_exists(FCPATH . 'uploads/profile/default_female.jpg')) {
				$data['profile_picture_path'] = FCPATH . 'uploads/profile/default_female.jpg';
			} else {
				$data['profile_picture_path'] = FCPATH . 'uploads/profile/default_male.jpg';
			}
		}


		// Designation
		$designation = $this->Designation_model->read_designation_information($user->designation_id);
		$data['designation_name'] = !is_null($designation) ? strtoupper($designation[0]->designation_name) : '--'; // Uppercase

		$company = $this->Xin_model->read_company_info($user->company_id);
		$data['company_name'] = $company[0]->trading_name;

		if (!is_null($company) && !empty($company[0]->logo) && file_exists(FCPATH . 'uploads/company/' . $company[0]->logo)) {
			$data['company_logo_path'] = FCPATH . 'uploads/company/' . $company[0]->logo;
		} else {
			$data['company_logo_path'] = '';
		}

		// $setting = $this->Xin_model->read_setting_info(1); 
		// $data['hr_contact_email'] = $setting[0]->email ?? 'hr@example.com'; 
		// $data['hr_contact_phone'] = $setting[0]->phone ?? '+91-1234567890'; 


		$html_content = $this->load->view('admin/employees/employee_id_pdf_template', $data, true);

		// Setup PDF
		// Define ID Card size in mm (e.g., CR80 standard size 85.6mm x 54mm)
		$card_width = 128.4;
		$card_height = 85.6;
		$pageLayout = array($card_width, $card_height); // Width, Height in mm

		$pdf = new TCPDF('P', 'mm', $pageLayout, true, 'UTF-8', false);

		$pdf->SetCreator('LucentERP');
		$pdf->SetAuthor('LucentERP');
		$pdf->SetTitle($data['company_name'] . ' - ID Card - ' . ($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
		$pdf->SetSubject('Employee ID Card');

		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);

		$pdf->SetMargins(3, 3, 3); // Left, Top, Right margins in mm

		$pdf->SetAutoPageBreak(FALSE, 0);

		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

		$pdf->setFontSubsetting(true);

		$pdf->SetFont('helvetica', '', 8); // Start with a small base font size

		$pdf->AddPage();

		$pdf->writeHTML($html_content, true, false, true, false, '');

		if (ob_get_contents())
			ob_end_clean();

		$file_name = strtolower(str_replace(' ', '_', ($user->first_name ?? 'emp') . '_' . ($user->last_name ?? 'id')) . '_id_card.pdf');
		$pdf->Output($file_name, 'I'); // 'I' for inline display, 'D' for download
		exit; // Stop script execution
	}
	public function employees_cards_list()
	{

		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employees_list", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$employee = $this->Employees_model->get_employees();
		$countries = $this->Xin_model->get_countries();

		$data = array();
		$function = '<table>';
		foreach (array_chunk($countries, 4) as $row) {
			$function .= '<tr>';
			foreach ($row as $value) {
				$function .= '<td>
        <div class="col-xl-12 col-md-12 col-xs-12">
                    <div class="card">
                        <div class="text-xs-center">
                            <div class="card-block">
                                <img src="' . base_url() . 'skin/app-assets/images/portrait/medium/avatar-m-4.png" class="rounded-circle  height-150" alt="Card image">
                            </div>
                            <div class="card-block">
                                <h4 class="card-title">asddd</h4>
                                <h6 class="card-subtitle text-muted">asddd</h6>
                            </div>
                            <div class="text-xs-center">
                                <a href="#" class="btn btn-social-icon mr-1 mb-1 btn-outline-facebook"><span class="fa fa-facebook"></span></a>
                                <a href="#" class="btn btn-social-icon mr-1 mb-1 btn-outline-twitter"><span class="fa fa-twitter"></span></a>
                                <a href="#" class="btn btn-social-icon mb-1 btn-outline-linkedin"><span class="fa fa-linkedin font-medium-4"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                </td>';
				$function .= '</tr>';
			}
			$data[] = array(
				$function,
			);
		}
		$output = array(
			"draw" => $draw,
			"recordsTotal" => $employee->num_rows(),
			"recordsFiltered" => $employee->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	public function detail()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$id = $this->uri->segment(4);
		$result = $this->Employees_model->read_employee_information($id);
		if (is_null($result)) {
			redirect('admin/employees');
		}
		$check_role = $this->Employees_model->read_employee_information($session['user_id']);
		if (!has_access('202')) {
			redirect('admin/employees');
		}
		/*if($check_role[0]->user_id!=$result[0]->user_id) {
		redirect('admin/employees');
		}*/

		//$data['breadcrumbs'] = $this->lang->line('xin_employee_details');
		$praddress = explode(',', $result[0]->address ?? '');
		$peaddress = explode(',', $result[0]->permanent_address ?? '');

		$empIdTypes = [];
		if (!empty($result[0]->id_type)) {
			$empIdTypes = explode(',', $result[0]->id_type);
		}

		$empIdNumbers = [];
		if (!empty($result[0]->id_no)) {
			$pairs = explode(',', $result[0]->id_no);
			foreach ($pairs as $p) {
				if (strpos($p, ':') !== false) {
					list($type, $number) = explode(':', $p);
					$empIdNumbers[$type] = $number;
				}
			}
		}
		$data = array(
			'breadcrumbs' => $this->lang->line('xin_employee_detail'),
			'path_url' => 'employees_detail',
			'signature' => $result[0]->signature,
			'first_name' => $result[0]->first_name,
			'last_name' => $result[0]->last_name,
			'user_id' => $result[0]->user_id,
			'employee_id' => $result[0]->employee_id,
			'company_id' => $result[0]->company_id,
			'location_id' => $result[0]->location_id,
			'office_shift_id' => $result[0]->office_shift_id,
			'ereports_to' => $result[0]->reports_to,
			'username' => $result[0]->username,
			'email' => $result[0]->email,
			'department_id' => $result[0]->department_id,
			'sub_department_id' => $result[0]->sub_department_id,
			'designation_id' => $result[0]->designation_id,
			'user_role_id' => $result[0]->user_role_id,
			'date_of_birth' => $result[0]->date_of_birth,
			'date_of_leaving' => $result[0]->date_of_leaving,
			'gender' => $result[0]->gender,
			'marital_status' => $result[0]->marital_status,
			'contact_no' => $result[0]->contact_no,
			// 'emp_id_type' => $result[0]->id_type,
			// 'id_no' => $result[0]->id_no,

			'employeeIdTypes' => $empIdTypes,
			'employeeIdNumbers' => $empIdNumbers,
			// 'state' => $result[0]->state,
			'city' => $result[0]->city,
			'zipcode' => $result[0]->zipcode,
			'blood_group' => $result[0]->blood_group,
			'citizenship_id' => $result[0]->citizenship_id,
			'nationality_id' => $result[0]->nationality_id,
			'iethnicity_type' => $result[0]->ethnicity_type,
			'address' => $result[0]->address,
			'wages_type' => $result[0]->wages_type,
			'calculation_type' => $result[0]->calculation_type,
			'basic_salary' => $result[0]->basic_salary,
			'is_active' => $result[0]->is_active,
			'date_of_joining' => $result[0]->date_of_joining,
			'all_departments' => $this->Department_model->all_departments(),
			'all_designations' => $this->Designation_model->all_designations(),
			'all_user_roles' => $this->Roles_model->all_user_roles(),
			'title' => $this->lang->line('xin_employee_detail') . ' | ' . $this->Xin_model->site_title(),
			'profile_picture' => $result[0]->profile_picture,
			'facebook_link' => $result[0]->facebook_link,
			'twitter_link' => $result[0]->twitter_link,
			'blogger_link' => $result[0]->blogger_link,
			'linkdedin_link' => $result[0]->linkdedin_link,
			'google_plus_link' => $result[0]->google_plus_link,
			'instagram_link' => $result[0]->instagram_link,
			'pinterest_link' => $result[0]->pinterest_link,
			'youtube_link' => $result[0]->youtube_link,
			'view_companies_id' => $result[0]->view_companies_id,
			'fathername' => $result[0]->father_name,
			'uaz' => $result[0]->uaz,
			'esip' => $result[0]->esip,
			'lwf' => $result[0]->lwf,
			'etime_empcode' => $result[0]->etime_empcode,
			'uidia' => $result[0]->uidia,
			'pan' => $result[0]->pan,
			'extra_hours_status' => $result[0]->extra_hours_status,
			'pr_village' => $praddress[0] ?? '',
			'pr_postoffice' => $praddress[1] ?? '',
			'pr_policestation' => $praddress[2] ?? '',
			'pr_district' => $praddress[3] ?? '',
			'pr_state' => $praddress[4] ?? '',
			'pr_pincode' => $praddress[5] ?? '',
			'pe_village' => $peaddress[0] ?? '',
			'pe_postoffice' => $peaddress[1] ?? '',
			'pe_policestation' => $peaddress[2] ?? '',
			'pe_district' => $peaddress[3] ?? '',
			'pe_state' => $peaddress[4] ?? '',
			'pe_pincode' => $peaddress[5] ?? '',
			'skillcategory' => $result[0]->skill_category,
			'typeofemployment' => $result[0]->type_of_employment,
			'reason_of_exit' => $result[0]->reason_of_exit,
			'date_of_exit' => $result[0]->date_of_exit,
			'servicebook' => $result[0]->servicebook,
			'mark_of_identification' => $result[0]->mark_of_identification,
			'all_countries' => $this->Xin_model->get_countries(),
			'all_document_types' => $this->Employees_model->all_document_types(),
			'all_education_level' => $this->Employees_model->all_education_level(),
			'all_qualification_language' => $this->Employees_model->all_qualification_language(),
			'all_qualification_skill' => $this->Employees_model->all_qualification_skill(),
			'all_contract_types' => $this->Employees_model->all_contract_types(),
			'all_contracts' => $this->Employees_model->all_contracts(),
			'all_office_shifts' => $this->Employees_model->all_office_shifts(),
			'get_all_companies' => $this->Xin_model->get_companies(),
			'all_office_locations' => $this->Location_model->all_office_locations(),
			'all_leave_types' => $this->Timesheet_model->all_leave_types(),
			'all_countries' => $this->Xin_model->get_countries(),
			'work_email' => $this->db->get_where('users', ['id' => $id])->row_array()['email'] ?? '',
			'salary_breakdown' => $this->Employees_model->get_salary_breakdown($id)->result()
		);
		//contribution funds
		$contributions = $this->Contribution_fund_model->getContributionFunds();
		if ($contributions) {
			$data['contributions'] = $contributions;
		}

		//employee shg contributions
		$employee_shg_contribution = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($id);
		$data['eSHGContribution'] = $employee_shg_contribution;

		//employee additional shg contributions
		$employee_ashg_contribution = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($id);
		$data['eASHGContribution'] = $employee_ashg_contribution;

		//allowance
		$recurring_allowances = $this->PaymentDeduction_Model->getAllRecurringAllowances();
		$adhoc_allowances = $this->PaymentDeduction_Model->getAllAdHocAllowances();

		$data['recurring_allowances'] = $recurring_allowances;
		$data['adhoc_allowances'] = $adhoc_allowances;

		//commission
		$commission_types = $this->PaymentDeduction_Model->getCommissionTypes();
		$data['commission_types'] = $commission_types;

		//share option
		$share_option_schemes = $this->Employees_model->getShareOptionSchemes();
		$data['share_option_schemes'] = $share_option_schemes;

		$data['id_type'] = $this->Employees_model->getPersonIDType();

		//leave
		$data['leave_types'] = $this->Timesheet_model->get_leave_types();

		// office shift
		$office_shift = $this->Timesheet_model->read_office_shift_information($data['office_shift_id']);

		//employee leave counts
		$employee_leaves = $this->Timesheet_model->getEmployeeLeave($id);
		if ($employee_leaves) {

			foreach ($employee_leaves as $v) {
				$remaining_leaves = $this->Timesheet_model->employeeYearLeaveCount($v->leave_type_id, $v->leave_year, $v->employee_id);
				$v->remaining_leaves = $remaining_leaves;
				$leaves_taken = $v->remaining_leaves;
				$leaves_taken_count = 0;
				if ($leaves_taken) {

					foreach ($leaves_taken as $l) {
						$start_date = new DateTime($l->from_date);
						$end_date = new DateTime($l->to_date);
						$end_date->modify('+1 day');
						// $diff = $end_date->diff($start_date)->format("%a");
						// $l->leave_count = $diff;
						$interval = new DateInterval('P1D');
						$period = new DatePeriod($start_date, $interval, $end_date);
						$leave_period = array();
						foreach ($period as $d) {
							$p_day = $d->format('l');
							if ($p_day == 'Monday') {
								if ($office_shift[0]->monday_in_time != '') {
									$leave_period[] = $d->format('Y-m-d');
								}
							} else if ($p_day == 'Tuesday') {
								if ($office_shift[0]->tuesday_in_time != '') {
									$leave_period[] = $d->format('Y-m-d');
								}
							} else if ($p_day == 'Wednesday') {
								if ($office_shift[0]->wednesday_in_time != '') {
									$leave_period[] = $d->format('Y-m-d');
								}
							} else if ($p_day == 'Thursday') {
								if ($office_shift[0]->thursday_in_time != '') {
									$leave_period[] = $d->format('Y-m-d');
								}
							} else if ($p_day == 'Friday') {
								if ($office_shift[0]->friday_in_time != '') {
									$leave_period[] = $d->format('Y-m-d');
								}
							} else if ($p_day == 'Saturday') {
								if ($office_shift[0]->saturday_in_time != '') {
									$leave_period[] = $d->format('Y-m-d');
								}
							} else if ($p_day == 'Sunday') {
								if ($office_shift[0]->sunday_in_time != '') {
									$leave_period[] = $d->format('Y-m-d');
								}
							}
						}
						if (count($leave_period) > 0) {
							if ($l->is_half_day == 0) {
								$leaves_taken_count += count($leave_period);
							} else {
								$leaves_taken_count += count($leave_period) / 2;
							}
						}

						$l->leave_period = $leave_period;
					}
				}
				$v->leaves_taken_count = $leaves_taken_count;
			}
		}
		$data['employee_leaves'] = $employee_leaves;
		// echo '<pre>'; print_r($employee_leaves); exit;

		//overtime rate
		$data['overtime_rate'] = $this->Employees_model->getEmployeeOvertimeRate($id);

		//immigration status
		$data['immigration_status'] = $this->Employees_model->getEmployeeImmigrationStatus($id);

		$data['subview'] = $this->load->view("admin/employees/employee_detail", $data, true);
		$this->load->view('admin/layout/pms/layout_pms', $data); //page load

		// // Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}

	// get company > departments
	public function get_departments()
	{

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->uri->segment(4);

		$data = array(
			'company_id' => $id,
		);
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/get_departments", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}
	/* // get location > departments
	public function get_company_elocations() {

	$data['title'] = $this->Xin_model->site_title();
	$id = $this->uri->segment(4);

	$data = array(
	'location_id' => $id
	);
	$session = $this->session->userdata('username');
	if(!empty($session)){
	$this->load->view("admin/employees/get_company_elocations", $data);
	} else {
	redirect('admin/');
	}
	// Datatables Variables
	$draw = intval($this->input->get("draw"));
	$start = intval($this->input->get("start"));
	$length = intval($this->input->get("length"));
	} */

	public function dialog_contact()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_contact_information($id);
		$data = array(
			'contact_id' => $result[0]->contact_id,
			'employee_id' => $result[0]->employee_id,
			'relation' => $result[0]->relation,
			'is_primary' => $result[0]->is_primary,
			'is_dependent' => $result[0]->is_dependent,
			'contact_name' => $result[0]->contact_name,
			'work_phone' => $result[0]->work_phone,
			'work_phone_extension' => $result[0]->work_phone_extension,
			'mobile_phone' => $result[0]->mobile_phone,
			'home_phone' => $result[0]->home_phone,
			'work_email' => $result[0]->work_email,
			'personal_email' => $result[0]->personal_email,
			'address_1' => $result[0]->address_1,
			'address_2' => $result[0]->address_2,
			'city' => $result[0]->city,
			'state' => $result[0]->state,
			'zipcode' => $result[0]->zipcode,
			'icountry' => $result[0]->country,
			'all_countries' => $this->Xin_model->get_countries(),
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}
	// get company > locations
	public function get_company_elocations()
	{
		$data['title'] = $this->Xin_model->site_title();
		if ($this->uri->segment(4) > 0) {
			$keywords = preg_split("/[\s,]+/", $this->uri->segment(4));
			// echo $this->uri->segment(3);exit;
			if (is_numeric($keywords[0])) {
				$id = $keywords[0];

				$data = array(
					'company_id' => $id,
				);
				$session = $this->session->userdata('username');
				if (!empty($session)) {
					$data = $this->security->xss_clean($data);
					$this->load->view("admin/employees/get_company_elocations", $data);
				} else {
					redirect('admin/');
				}
			}
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}
	// get company > office shifts
	public function get_company_office_shifts()
	{

		$data['title'] = $this->Xin_model->site_title();
		if ($this->uri->segment(4) > 0) {
			$keywords = preg_split("/[\s,]+/", $this->uri->segment(4));
			if (is_numeric($keywords[0])) {
				$id = $keywords[0];

				$data = array(
					'company_id' => $id,
				);
				$session = $this->session->userdata('username');
				if (!empty($session)) {
					$data = $this->security->xss_clean($data);
					$this->load->view("admin/employees/get_company_office_shifts", $data);
				} else {
					redirect('admin/');
				}
			}
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}
	// get location > departments
	public function get_location_departments()
	{
		$data['title'] = $this->Xin_model->site_title();
		$keywords = preg_split("/[\s,]+/", $this->uri->segment(4));
		if (is_numeric($keywords[0])) {
			$id = $keywords[0];

			$data = array(
				'company_id' => $id,
			);
			$session = $this->session->userdata('username');
			if (!empty($session)) {
				$data = $this->security->xss_clean($data);
				$this->load->view("admin/employees/get_location_departments", $data);
			} else {
				redirect('admin/');
			}
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}
	public function dialog_document()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$document = $this->Employees_model->read_document_information($id);
		$data = array(
			'document_id' => $document[0]->document_id,
			'document_type_id' => $document[0]->document_type_id,
			'd_employee_id' => $document[0]->employee_id,
			'all_document_types' => $this->Employees_model->all_document_types(),
			'date_of_expiry' => $document[0]->date_of_expiry,
			'date_of_issue' => $document[0]->date_of_issue,

			'title' => $document[0]->title,
			//'is_alert' => $document[0]->is_alert,
			'description' => $document[0]->description,
			//'notification_email' => $document[0]->notification_email,
			'document_file' => $document[0]->document_file,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}

	public function dialog_imgdocument()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$document = $this->Employees_model->read_imgdocument_information($id);
		$data = array(
			'immigration_id' => $document[0]->immigration_id,
			'document_type_id' => $document[0]->document_type_id,
			'd_employee_id' => $document[0]->employee_id,
			'all_document_types' => $this->Employees_model->all_document_types(),
			'all_countries' => $this->Xin_model->get_countries(),
			'document_number' => $document[0]->document_number,
			'document_file' => $document[0]->document_file,
			'issue_date' => $document[0]->issue_date,
			'expiry_date' => $document[0]->expiry_date,
			'country_id' => $document[0]->country_id,
			'eligible_review_date' => $document[0]->eligible_review_date,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}

	public function dialog_qualification()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_qualification_information($id);
		$data = array(
			'qualification_id' => $result[0]->qualification_id,
			'employee_id' => $result[0]->employee_id,
			'name' => $result[0]->name,
			'education_level_id' => $result[0]->education_level_id,
			'from_year' => $result[0]->from_year,
			'language_id' => $result[0]->language_id,
			'to_year' => $result[0]->to_year,
			'skill_id' => $result[0]->skill_id,
			// 'docs' => $result[0]->docs,
			'description' => $result[0]->description,
			'all_education_level' => $this->Employees_model->all_education_level(),
			'all_qualification_language' => $this->Employees_model->all_qualification_language(),
			'all_qualification_skill' => $this->Employees_model->all_qualification_skill(),
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}
	public function dialog_work_experience()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_work_experience_information($id);
		$data = array(
			'work_experience_id' => $result[0]->work_experience_id,
			'employee_id' => $result[0]->employee_id,
			'company_name' => $result[0]->company_name,
			'from_date' => $result[0]->from_date,
			'to_date' => $result[0]->to_date,
			'post' => $result[0]->post,
			'description' => $result[0]->description,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}

	public function dialog_bank_account()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_bank_account_information($id);
		$data = array(
			'bankaccount_id' => $result[0]->bankaccount_id,
			'employee_id' => $result[0]->employee_id,
			'is_primary' => $result[0]->is_primary,
			'account_title' => $result[0]->account_title,
			'account_number' => $result[0]->account_number,
			'bank_name' => $result[0]->bank_name,
			'bank_code' => $result[0]->bank_code,
			'bank_branch' => $result[0]->bank_branch,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}

	public function dialog_contract()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_contract_information($id);
		$data = array(
			'contract_id' => $result[0]->contract_id,
			'employee_id' => $result[0]->employee_id,
			'contract_type_id' => $result[0]->contract_type_id,
			'from_date' => $result[0]->from_date,
			'designation_id' => $result[0]->designation_id,
			'title' => $result[0]->title,
			'to_date' => $result[0]->to_date,
			'description' => $result[0]->description,
			'all_contract_types' => $this->Employees_model->all_contract_types(),
			'all_designations' => $this->Designation_model->all_designations(),
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}

	public function dialog_leave()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_leave_information($id);
		$data = array(
			'leave_id' => $result[0]->leave_id,
			'employee_id' => $result[0]->employee_id,
			'contract_id' => $result[0]->contract_id,
			'casual_leave' => $result[0]->casual_leave,
			'medical_leave' => $result[0]->medical_leave,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}

	public function dialog_shift()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_emp_shift_information($id);
		$data = array(
			'emp_shift_id' => $result[0]->emp_shift_id,
			'employee_id' => $result[0]->employee_id,
			'shift_id' => $result[0]->shift_id,
			'from_date' => $result[0]->from_date,
			'to_date' => $result[0]->to_date,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}

	public function dialog_location()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_location_information($id);
		$data = array(
			'office_location_id' => $result[0]->office_location_id,
			'employee_id' => $result[0]->employee_id,
			'location_id' => $result[0]->location_id,
			'from_date' => $result[0]->from_date,
			'to_date' => $result[0]->to_date,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}

	public function dialog_salary_allowance()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_single_salary_allowance($id);
		// echo $this->db->last_query();exit;
		// echo "<pre>";print_r($result);exit;
		$data = array(
			'allowance_id' => $result[0]->allowance_id,
			'employee_id' => $result[0]->employee_id,
			//'is_allowance_taxable' => $result[0]->is_allowance_taxable,
			'allowance_title' => $result[0]->allowance_title,
			'allowance_amount' => $result[0]->allowance_amount,
			'is_fixed' => $result[0]->is_fixed,
			'deduct_allowance' => $result[0]->deduct_allowance,
			'e_commission_date' => $result[0]->salary_month != null ? $result[0]->salary_month : '',
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}
	public function dialog_salary_commissions()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_single_salary_commissions($id);
		//echo $this->db->last_query();exit;
		$data = array(
			'salary_commissions_id' => $result[0]->salary_commissions_id,
			'employee_id' => $result[0]->employee_id,
			//'commission_title' => $result[0]->commission_title,
			'commission_amount' => $result[0]->commission_amount,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}
	public function dialog_salary_statutory_deductions_old()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_single_salary_statutory_deduction($id);
		$data = array(
			'statutory_deductions_id' => $result[0]->statutory_deductions_id,
			'employee_id' => $result[0]->employee_id,
			'deduction_title' => $result[0]->deduction_title,
			'deduction_amount' => $result[0]->deduction_amount,
			'statutory_options' => $result[0]->statutory_options,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}
	public function dialog_salary_statutory_deductions()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_single_salary_statutory_deduction($id);

		// This creates the initial data array
		$data = array(
			'statutory_deductions_id' => $result[0]->statutory_deductions_id,
			'employee_id' => $result[0]->employee_id,
			'deduction_title' => $result[0]->deduction_title,
			'deduction_amount' => $result[0]->deduction_amount,
			'statutory_options' => $result[0]->statutory_options,
		);

		// --- START: ADD THIS REQUIRED LOGIC ---

		// 1. Default the slabs variable to an empty array
		$data['amount_slabs'] = [];
		$slab_options_ids = [5, 6, 7, 8]; // IDs for ESI, TDS, PF, PT

		// 2. Check if the current record's option is a slab type
		if (in_array($result[0]->statutory_options, $slab_options_ids)) {


			$type = '';
			if ($result[0]->statutory_options == 5)
				$type = 'esi';
			if ($result[0]->statutory_options == 6)
				$type = 'tds';
			if ($result[0]->statutory_options == 7)
				$type = 'pf';
			if ($result[0]->statutory_options == 8)
				$type = 'pt';

			// 4. This adds the slab data to your $data array so the view can see it
			$data['amount_slabs'] = $this->Employees_model->get_options_by_type($type);
		}

		if (!empty($session)) {
			// The view will now receive the $data array, which includes 'amount_slabs'
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}
	public function dialog_salary_other_payments()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_single_salary_other_payment($id);
		$data = array(
			'other_payments_id' => $result[0]->other_payments_id,
			'employee_id' => $result[0]->employee_id,
			'payments_title' => $result[0]->payments_title,
			'payments_amount' => $result[0]->payments_amount,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}

	public function dialog_salary_loan()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_single_loan_deductions($id);
		$data = array(
			'loan_deduction_id' => $result[0]->loan_deduction_id,
			'employee_id' => $result[0]->employee_id,
			'loan_deduction_title' => $result[0]->loan_deduction_title,
			'start_date' => $result[0]->start_date,
			'end_date' => $result[0]->end_date,
			'loan_options' => $result[0]->loan_options,
			'monthly_installment' => $result[0]->monthly_installment,
			'reason' => $result[0]->reason,
			'created_at' => $result[0]->created_at,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}

	public function dialog_emp_overtime()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_salary_overtime_record($id);
		$data = array(
			'salary_overtime_id' => $result[0]->salary_overtime_id,
			'employee_id' => $result[0]->employee_id,
			'overtime_type' => $result[0]->overtime_type,
			'no_of_days' => $result[0]->no_of_days,
			'overtime_hours' => $result[0]->overtime_hours,
			'overtime_rate' => $result[0]->overtime_rate,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}

	// get departmens > designations
	public function designation()
	{

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->uri->segment(4);

		$data = array(
			'subdepartment_id' => $id,
			'all_designations' => $this->Designation_model->all_designations(),
		);
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/get_designations", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}

	public function is_designation()
	{

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->uri->segment(4);

		$data = array(
			'department_id' => $id,
			'all_designations' => $this->Designation_model->all_designations(),
		);
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/get_designations", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}
	// get main department > sub departments
	public function get_sub_departments()
	{

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->uri->segment(4);

		$data = array(
			'department_id' => $id,
		);
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/get_sub_departments", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}

	public function read()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('warning_id');
		$result = $this->Warning_model->read_warning_information($id);
		$data = array(
			'warning_id' => $result[0]->warning_id,
			'warning_to' => $result[0]->warning_to,
			'warning_by' => $result[0]->warning_by,
			'warning_date' => $result[0]->warning_date,
			'warning_type_id' => $result[0]->warning_type_id,
			'subject' => $result[0]->subject,
			'description' => $result[0]->description,
			'status' => $result[0]->status,
			'all_employees' => $this->Xin_model->all_employees(),
			'all_warning_types' => $this->Warning_model->all_warning_types(),
		);
		if (!empty($session)) {
			$this->load->view('admin/warning/dialog_warning', $data);
		} else {
			redirect('admin/');
		}
	}

	// Validate and add info in database
	public function add_employee()
	{
		if ($this->input->post('add_type') == 'employee') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			//$office_shift_id = $this->input->post('office_shift_id');
			$system = $this->Xin_model->read_setting_info(1);
			/* Server side PHP input validation */

			if ($this->input->post('first_name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_first_name');
			} else if ($this->input->post('employee_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_employee_id');
			} else if ($this->Employees_model->check_employee_id($this->input->post('employee_id')) > 0) {
				$Return['error'] = $this->lang->line('xin_employee_id_already_exist');
			} else if ($this->input->post('date_of_joining') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_joining_date');
			} else if ($this->Xin_model->validate_date($this->input->post('date_of_joining'), 'd-m-Y') == false) {
				$Return['error'] = $this->lang->line('xin_hr_date_format_error');
			} else if ($this->input->post('company_id') === '') {
				$Return['error'] = $this->lang->line('error_company_field');
			} else if ($this->input->post('department_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_department');
			} else if ($this->input->post('gender') === '') {
				$Return['error'] = 'Gender field is required';
			} else if ($this->input->post('designation_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_designation');
			} else if ($this->input->post('username') == '') {
				$Return['error'] = $this->lang->line('xin_employee_error_username');
			} else if ($this->Employees_model->check_employee_username($this->input->post('username')) > 0) {
				$Return['error'] = $this->lang->line('xin_employee_username_already_exist');
			} else if ($this->input->post('location_id') === '') {
				$Return['error'] = 'Location field is required';
			} else if ($this->input->post('uidia') === '') {
				$Return['error'] = 'UIDIA is required';
			} else if ($this->UniqueCheck('xin_employees', 'uidia', $this->input->post('uidia'))) {
				$Return['error'] = 'UIDIA already exist';
			} else if ($this->input->post('pan') !== '' && $this->UniqueCheck('xin_employees', 'pan', $this->input->post('pan'))) {
				$Return['error'] = 'PAN already exist';
			} else if ($this->input->post('work_email') !== '') {
				if (!filter_var($this->input->post('work_email'), FILTER_VALIDATE_EMAIL)) {
					$Return['error'] = $this->lang->line('xin_employee_error_invalid_email');
				} else if ($this->UniqueCheck('users', 'email', $this->input->post('work_email'))) {
					$Return['error'] = 'Work email already exist';
				}
			} else if ($this->input->post('contact_no') !== '') {
				if (!preg_match('/^([0-9]*)$/', $this->input->post('contact_no'))) {
					$Return['error'] = $this->lang->line('xin_hr_numeric_error');
				} else if ($this->UniqueCheck('xin_employees', 'contact_no', $this->input->post('contact_no'))) {
					$Return['error'] = 'Contact number already exist';
				}
			} else if ($this->input->post('email') !== '') {
				if (!filter_var($this->input->post('email'), FILTER_VALIDATE_EMAIL)) {
					$Return['error'] = $this->lang->line('xin_employee_error_invalid_email');
				} else if ($this->UniqueCheck('xin_employees', 'email', $this->input->post('email'))) {
					$Return['error'] = 'Email already exist';
				}
			} else if ($this->input->post('uaz') !== '') {
				if ($this->UniqueCheck('xin_employees', 'uaz', $this->input->post('uaz'))) {
					$Return['error'] = 'UAN already exist';
				}
			} else if ($this->input->post('esip') !== '') {
				if ($this->UniqueCheck('xin_employees', 'esip', $this->input->post('esip'))) {
					$Return['error'] = 'ESIC already exist';
				}
			} else if ($this->input->post('password') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_password');
			} else if (strlen($this->input->post('password')) < 6) {
				$Return['error'] = $this->lang->line('xin_employee_error_password_least');
			} else if ($this->input->post('password') !== $this->input->post('confirm_password')) {
				$Return['error'] = $this->lang->line('xin_employee_error_password_not_match');
			} else if ($this->input->post('role') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_user_role');
			}

			/*else if(preg_match("/^(\pL{1,}[ ]?)+$/u",$this->input->post('first_name'))!=1) {
				$Return['error'] = $this->lang->line('xin_hr_string_error');
			}else if ($this->input->post('last_name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_last_name');
				} else if(preg_match("/^(\pL{1,}[ ]?)+$/u",$this->input->post('last_name'))!=1) {
			$Return['error'] = $this->lang->line('xin_hr_string_error');
			}*/
			/*else if($this->input->post('subdepartment_id')==='') {
			$Return['error'] = $this->lang->line('xin_hr_sub_department_field_error');
			} else if ($this->input->post('email') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_email');
				} else if (!filter_var($this->input->post('email'), FILTER_VALIDATE_EMAIL)) {
					$Return['error'] = $this->lang->line('xin_employee_error_invalid_email');
					} else if ($this->Employees_model->check_employee_email($this->input->post('email')) > 0) {
				$Return['error'] = $this->lang->line('xin_employee_email_already_exist');
				} else if ($this->input->post('date_of_birth') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_date_of_birth');
			} else if ($this->Xin_model->validate_date($this->input->post('date_of_birth'), 'Y-m-d') == false) {
				$Return['error'] = $this->lang->line('xin_hr_date_format_error');
				}/* else if ($this->input->post('contact_no') === '') {
					$Return['error'] = $this->lang->line('xin_employee_error_contact_number');
					} else if (!preg_match('/^([0-9]*)$/', $this->input->post('contact_no'))) {
						$Return['error'] = $this->lang->line('xin_hr_numeric_error');
						}*/
			// else if ($this->input->post('idtype') === '') {
			//     $Return['error'] = 'Identification ID Type is required';
			// } 
			// else if ($this->input->post('idno') === '') {
			//     $Return['error'] = 'Aadhaar number is required';
			// } else if (!preg_match('/^\d{12}$/', $this->input->post('idno')) || strlen($this->input->post('idno')) != 12) {
			//     $Return['error'] = 'Aadhaar number is not valid';
			// } else if ($this->input->post('immigrationstatus') === '') {
			//     $Return['error'] = 'Select Employee Immigration status';
			// } else if ($this->input->post('immigrationstatus') == 2 && $this->input->post('prdate') === '') {
			//     $Return['error'] = 'Enter PR Effective date';
			// }
			/*if($system[0]->multi_shifts == '1'){
				if(empty($office_shift_id)) {
			$Return['error'] = $this->lang->line('xin_office_shift_field_error');
			}
			}*/
			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$module_attributes = $this->Custom_fields_model->all_hrsale_module_attributes();
			$count_module_attributes = $this->Custom_fields_model->count_module_attributes();
			$i = 1;
			if ($count_module_attributes > 0) {
				foreach ($module_attributes as $mattribute) {
					if ($mattribute->validation == 1) {
						if ($i != 1) {
						} else if ($this->input->post($mattribute->attribute) == '') {
							$Return['error'] = $this->lang->line('xin_hrsale_custom_field_the') . ' ' . $mattribute->attribute_label . ' ' . $this->lang->line('xin_hrsale_custom_field_is_required');
						}
					}
				}
				if ($Return['error'] != '') {
					$this->output($Return);
				}
			}

			$first_name = $this->Xin_model->clean_post($this->input->post('first_name'));
			// $last_name = $this->Xin_model->clean_post($this->input->post('last_name'));
			$employee_id = $this->input->post('id_type') . $this->Xin_model->clean_post($this->input->post('employee_id'));
			// $date_of_joining = $this->Xin_model->clean_date_post($this->input->post('date_of_joining'));
			$date_of_joining = $this->input->post('date_of_joining');
			$username = $this->Xin_model->clean_post($this->input->post('username'));
			// $date_of_birth = $this->Xin_model->clean_date_post($this->input->post('date_of_birth'));
			$date_of_birth = $this->input->post('date_of_birth');
			$contact_no = $this->Xin_model->clean_post($this->input->post('contact_no'));
			// $id_type = $this->Xin_model->clean_post($this->input->post('idtype'));
			// $id_no = $this->Xin_model->clean_post($this->input->post('idno'));
			$address = $this->input->post($this->input->post('address'));

			$options = array('cost' => 12);
			$password_hash = password_hash($this->input->post('password'), PASSWORD_BCRYPT, $options);
			// $leave_categories = array($this->input->post('leave_categories'));
			// $cat_ids = implode(',', $this->input->post('leave_categories'));

			//pm data
			$pm_data = [
				'created' => date('Y-m-d h:i:s'),
				'creatorid' => $this->session->userdata('username')['user_id'],
				'email' => $this->input->post('work_email'),
				'username' => $username,
				'password' => $password_hash,
				'first_name' => $first_name,
				// 'last_name' => $last_name,
				'phone' => $contact_no,
				'type' => 'team',
				'role_id' => $this->input->post('role')
			];
			$pm_result = $this->PmUser_model->savePmUser($pm_data);

			$idtypes = $this->input->post('idtype');
			$idnos = $this->input->post('id_no');

			$idtypes = is_array($idtypes) ? $idtypes : [];
			$idnos = is_array($idnos) ? $idnos : [];

			$combinedIds = [];
			if (!empty($idtypes)) {
				foreach ($idtypes as $tid) {
					$combinedIds[] = $tid . ':' . ($idnos[$tid] ?? '');
				}
			}

			if ($pm_result) {
				$data = array(
					'user_id' => $pm_result,
					'employee_id' => $employee_id,
					'office_shift_id' => $this->input->post('office_shift_id'),
					'reports_to' => $this->input->post('reports_to'),
					'first_name' => $first_name,
					'username' => $username,
					'company_id' => $this->input->post('company_id'),
					'location_id' => $this->input->post('location_id'),
					'email' => $this->input->post('email'),
					'password' => $password_hash,
					'date_of_birth' => $date_of_birth,
					'gender' => $this->input->post('gender'),
					'user_role_id' => $this->input->post('role'),
					'department_id' => $this->input->post('department_id'),
					'sub_department_id' => $this->input->post('subdepartment_id'),
					'designation_id' => $this->input->post('designation_id'),
					'date_of_joining' => $date_of_joining,
					'contact_no' => $contact_no,
					// 'id_type' => is_array($this->input->post('idtype')) ? implode(',', $this->input->post('idtype')) : $this->input->post('idtype'),
					// 'id_no' => $this->input->post('idtype'),
					// 'id_type' => implode(',', $idtypes),
					// 'id_no'   => implode(',', $combinedIds),
					'id_type' => !empty($idtypes) ? implode(',', $idtypes) : null,
					'id_no' => !empty($combinedIds) ? implode(',', $combinedIds) : null,
					'address' => $this->input->post('present_village') . ',' . $this->input->post('present_post_office') . ',' . $this->input->post('present_police_station') . ',' . $this->input->post('present_district') . ',' . $this->input->post('present_state') . ',' . $this->input->post('present_pin_code'),
					'city' => $this->input->post('present_district') ?? '',
					'state' => $this->input->post('state') ?? '',
					'zipcode' => $this->input->post('present_pin_code') ?? '',
					'nationality_id' => $this->input->post('nationality_id'),
					'blood_group' => $this->input->post('blood_group'),
					'ethnicity_type' => $this->input->post('ethnicity_type'),
					'father_name' => $this->input->post('father_name'),
					'uaz' => $this->input->post('uaz'),
					'esip' => $this->input->post('esip'),
					'lwf' => $this->input->post('lwf'),
					'etime_empcode' => $this->input->post('etime_empcode'),
					'permanent_address' => $this->input->post('permanent_village') . ',' . $this->input->post('permanent_post_office') . ',' . $this->input->post('permanent_police_station') . ',' . $this->input->post('permanent_district') . ',' . $this->input->post('permanent_state') . ',' . $this->input->post('permanent_pin_code'),
					'skill_category' => $this->input->post('skill_category'),
					'type_of_employment' => $this->input->post('type_of_employment'),
					'reason_of_exit' => $this->input->post('reason_of_exit'),
					'date_of_exit' => $this->input->post('date_of_exit'),
					'servicebook' => $this->input->post('servicebook'),
					'mark_of_identification' => $this->input->post('mark_of_identification'),
					'uidia' => $this->input->post('uidia'),
					'pan' => $this->input->post('pan'),
					'is_active' => $this->input->post('employment_status'),
					'created_at' => date('Y-m-d h:i:s'),
				);
				// print_r($data);
				$iresult = $this->Employees_model->add($data);


				// $document_name = '';

				// if (is_uploaded_file($_FILES['education_doc']['tmp_name'])) {

				// 	$allowed = array('pdf', 'png', 'jpg', 'jpeg');
				// 	$filename = $_FILES['education_doc']['name'];
				// 	$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

				// 	if (in_array($ext, $allowed)) {

				// 		$tmp_name = $_FILES["education_doc"]["tmp_name"];
				// 		$upload_path = "uploads/education_docs/";

				// 		// Create folder if not exists
				// 		if (!is_dir($upload_path)) {
				// 			mkdir($upload_path, 0777, true);
				// 		}

				// 		$newfilename = 'edu_' . round(microtime(true)) . '.' . $ext;
				// 		move_uploaded_file($tmp_name, $upload_path . $newfilename);

				// 		$document_name = $newfilename;
				// 	}
				// }

				if ($this->input->post('education_level') != '') {
					$edata = array(
						'education_level_id' => $this->input->post('education_level'),
						'employee_id' => $pm_result,
						'created_at' => date('d-m-Y'),
					);
					$eresult = $this->Employees_model->qualification_info_add($edata);
				}
				if ($this->input->post('role') != '') {
					$roles = $this->Roles_model->read_role_information($this->input->post('role'));

					$edata = array(
						'employee_id' => $pm_result,
						'role_id' => $this->input->post('role'),
						'role_access' => $roles[0]->role_access,
						'role_resources' => $roles[0]->role_resources,
						'role_name' => $roles[0]->role_name,
					);
					$eresult = $this->Roles_model->add_user_access($edata);
				}
				if ($this->input->post('ac_number') != '' || $this->input->post('bank_name') != '' || $this->input->post('ifsc') != '' || $this->input->post('bank_branch') != '') {
					$bankData = array(
						'account_number' => $this->input->post('ac_number'),
						'bank_name' => $this->input->post('bank_name'),
						'bank_code' => $this->input->post('ifsc'),
						'bank_branch' => $this->input->post('bank_branch'),
						'employee_id' => $pm_result,
						'created_at' => date('d-m-Y'),
					);
					$bankResult = $this->Employees_model->bank_account_info_add($bankData);
				}
				if ($this->input->post('emergency_contact_relationship') != '' || $this->input->post('emergency_contact_email') != '' || $this->input->post('emergency_contact_name') != '' || $this->input->post('emergency_contact_number') != '') {
					$contactData = array(
						'relation' => $this->input->post('emergency_contact_relationship'),
						'work_email' => $this->input->post('emergency_contact_email'),
						'contact_name' => $this->input->post('emergency_contact_name'),
						'work_phone' => $this->input->post('emergency_contact_number'),
						'employee_id' => $pm_result,
						'created_at' => date('d-m-Y'),
					);
					$contactResult = $this->Employees_model->contact_info_add($contactData);
				}

				if (is_uploaded_file($_FILES['profile_pic']['tmp_name'])) {
					//checking image type
					$pallowed = array('png', 'jpg', 'jpeg');
					$pfilename = $_FILES['profile_pic']['name'];
					$pext = pathinfo($pfilename, PATHINFO_EXTENSION);

					if (in_array($pext, $pallowed)) {
						$ptmp_name = $_FILES["profile_pic"]["tmp_name"];
						$pprofile = "uploads/profile/";
						$pset_img = base_url() . "uploads/profile/";
						// basename() may prevent filesystem traversal attacks;
						// further validation/sanitation of the filename may be appropriate
						$pname = basename($_FILES["profile_pic"]["name"]);
						$pnewfilename = 'profile_' . round(microtime(true)) . '.' . $pext;
						move_uploaded_file($ptmp_name, $pprofile . $pnewfilename);
						$pname = $pnewfilename;

						//UPDATE Employee info in DB
						$pdata = array('profile_picture' => $pname);
						$presult = $this->Employees_model->profile_picture($pdata, $pm_result);
					}
				}

				//Upload Function for Signature
				if (is_uploaded_file($_FILES['sig']['tmp_name'])) {
					//checking image type
					$allowed = array('png', 'jpg', 'jpeg');
					$filename = $_FILES['sig']['name'];
					$ext = pathinfo($filename, PATHINFO_EXTENSION);

					if (in_array($ext, $allowed)) {
						$tmp_name = $_FILES['sig']["tmp_name"];
						$profile = "uploads/document/signature/";
						$set_img = base_url() . "uploads/document/signature/";
						// basename() may prevent filesystem traversal attacks;
						// further validation/sanitation of the filename may be appropriate
						$name = basename($_FILES['sig']["name"]);
						$newfilename = 'signature_file_' . round(microtime(true)) . '.' . $ext;
						move_uploaded_file($tmp_name, $profile . $newfilename);
						$fname = $newfilename;
					}
					$s_data = array(
						'signature' => $fname,
					);
					$this->db->update('xin_employees', $s_data, ['user_id' => $pm_result]);
				}

				if ($iresult) {

					$id = $iresult;
					if ($count_module_attributes > 0) {
						foreach ($module_attributes as $mattribute) {
							/*$attr_data = array(
							'user_id' => $iresult,
							'module_attributes_id' => $mattribute->custom_field_id,
							'attribute_value' => $this->input->post($mattribute->attribute),
							'created_at' => date('Y-m-d h:i:s')
							);
							$this->Custom_fields_model->add_values($attr_data);*/
							if ($mattribute->attribute_type == 'fileupload') {
								if ($_FILES[$mattribute->attribute]['size'] != 0) {
									if (is_uploaded_file($_FILES[$mattribute->attribute]['tmp_name'])) {
										//checking image type
										$allowed = array('png', 'jpg', 'jpeg', 'pdf', 'gif', 'xls', 'doc', 'xlsx', 'docx');
										$filename = $_FILES[$mattribute->attribute]['name'];
										$ext = pathinfo($filename, PATHINFO_EXTENSION);

										if (in_array($ext, $allowed)) {
											$tmp_name = $_FILES[$mattribute->attribute]["tmp_name"];
											$profile = "uploads/custom_files/";
											$set_img = base_url() . "uploads/custom_files/";
											// basename() may prevent filesystem traversal attacks;
											// further validation/sanitation of the filename may be appropriate
											$name = basename($_FILES[$mattribute->attribute]["name"]);
											$newfilename = 'custom_file_' . round(microtime(true)) . '.' . $ext;
											move_uploaded_file($tmp_name, $profile . $newfilename);
											$fname = $newfilename;
										}
										$iattr_data = array(
											'user_id' => $id,
											'module_attributes_id' => $mattribute->custom_field_id,
											'attribute_value' => $fname,
											'created_at' => date('Y-m-d h:i:s'),
										);
										$this->Custom_fields_model->add_values($iattr_data);
									}
								} else {
									$iattr_data = array(
										'user_id' => $id,
										'module_attributes_id' => $mattribute->custom_field_id,
										'attribute_value' => '',
										'created_at' => date('Y-m-d h:i:s'),
									);
									$this->Custom_fields_model->add_values($iattr_data);
								}
							} else if ($mattribute->attribute_type == 'multiselect') {
								$multisel_val = $this->input->post($mattribute->attribute);
								if (!empty($multisel_val)) {
									$newdata = implode(',', $this->input->post($mattribute->attribute));
									$iattr_data = array(
										'user_id' => $id,
										'module_attributes_id' => $mattribute->custom_field_id,
										'attribute_value' => $newdata,
										'created_at' => date('Y-m-d h:i:s'),
									);
									$this->Custom_fields_model->add_values($iattr_data);
								}
							} else {
								if ($this->input->post($mattribute->attribute) == '') {
									$file_val = '';
								} else {
									$file_val = $this->input->post($mattribute->attribute);
								}
								$iattr_data = array(
									'user_id' => $id,
									'module_attributes_id' => $mattribute->custom_field_id,
									'attribute_value' => $file_val,
									'created_at' => date('Y-m-d h:i:s'),
								);
								$this->Custom_fields_model->add_values($iattr_data);
							}
							/*$attr_orig_value = $this->Custom_fields_model->read_hrsale_module_attributes_values($result,$mattribute->custom_field_id);
						if($attr_orig_value->module_attributes_id != $mattribute->custom_field_id) {
						$this->Custom_fields_model->add_values($attr_data);
						}*/
						}
					}
					//get setting info
					$setting = $this->Xin_model->read_setting_info(1);
					$company = $this->Xin_model->read_company_setting_info(1);
					if ($setting[0]->enable_email_notification == 'yes') {
						// load email library
						$this->load->library('email');
						$this->email->set_mailtype("html");

						//get company info
						$cinfo = $this->Xin_model->read_company_setting_info(1);
						//get email template
						$template = $this->Xin_model->read_email_template(8);

						$subject = $template[0]->subject . ' - ' . $cinfo[0]->company_name;
						$logo = base_url() . 'uploads/logo/signin/' . $company[0]->sign_in_logo;

						// get user full name
						$full_name = $this->input->post('first_name') . ' ' . $this->input->post('last_name');

						$message = '<div style="background:#f6f6f6;font-family:Verdana,Arial,Helvetica,sans-serif;font-size:12px;margin:0;padding:0;padding: 20px;"><img src="' . $logo . '" title="' . $cinfo[0]->company_name . '"><br>' . str_replace(array("{var site_name}", "{var site_url}", "{var username}", "{var employee_id}", "{var employee_name}", "{var email}", "{var password}"), array($cinfo[0]->company_name, site_url(), $this->input->post('username'), $this->input->post('employee_id'), $full_name, $this->input->post('email'), $this->input->post('password')), htmlspecialchars_decode(stripslashes($template[0]->message))) . '</div>';

						hrsale_mail($cinfo[0]->email, $cinfo[0]->company_name, $this->input->post('email'), $subject, $message);
					}

					//immigration status
					$im_data = array(
						'employee_id' => $id,
						'immigration_id' => $this->input->post('immigrationstatus') ?? 0
					);
					if ($this->input->post('prdate')) {
						$im_data['issue_date'] = date('d-m-Y', strtotime($this->input->post('prdate')));
					}
					$im_result = $this->Employees_model->saveEmployeeImmigrationStatus($im_data);



					$Return['result'] = $this->lang->line('xin_success_add_employee');
				} else {
					$Return['error'] = $this->lang->line('xin_error_msg');
				}
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}

			$this->output($Return);
			exit;
		}
	}

	/*  add and update employee details info */

	// Validate and update info in database // basic info
	public function basic_info()
	{

		if ($this->input->post('type') == 'basic_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			//$office_shift_id = $this->input->post('office_shift_id');
			$system = $this->Xin_model->read_setting_info(1);

			/* Server side PHP input validation */
			if ($this->input->post('first_name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_first_name');
			} /*else if(preg_match("/^(\pL{1,}[ ]?)+$/u",$this->input->post('first_name'))!=1) {
$Return['error'] = $this->lang->line('xin_hr_string_error');
}else if ($this->input->post('last_name') === '') {
$Return['error'] = $this->lang->line('xin_employee_error_last_name');
} *//*else if(preg_match("/^(\pL{1,}[ ]?)+$/u",$this->input->post('last_name'))!=1) {
$Return['error'] = $this->lang->line('xin_hr_string_error');
}*/ else if ($this->input->post('employee_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_employee_id');
			}
			// else if ($this->input->post('username') === '') {
			// 	$Return['error'] = $this->lang->line('xin_employee_error_username');
			// }
			// else if ($this->input->post('email') === '') {
			//     $Return['error'] = $this->lang->line('xin_employee_error_email');
			// } else if (!filter_var($this->input->post('email'), FILTER_VALIDATE_EMAIL)) {
			//     $Return['error'] = $this->lang->line('xin_employee_error_invalid_email');
			// } 
			else if ($this->input->post('company_id') === '') {
				$Return['error'] = $this->lang->line('error_company_field');
			} else if ($this->input->post('location_id') === '') {
				$Return['error'] = $this->lang->line('xin_location_field_error');
			} else if ($this->input->post('department_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_department');
			} else if ($this->input->post('subdepartment_id') === '') {
				$Return['error'] = $this->lang->line('xin_hr_sub_department_field_error');
			} else if ($this->input->post('designation_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_designation');
			}
			// else if ($this->input->post('date_of_birth') === '') {
			//     $Return['error'] = $this->lang->line('xin_employee_error_date_of_birth');
			// } else if ($this->Xin_model->validate_date($this->input->post('date_of_birth'), 'd-m-Y') == false) {
			//     $Return['error'] = $this->lang->line('xin_hr_date_format_error');
			// }
			else if ($this->input->post('date_of_joining') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_joining_date');
				// } else if ($this->Xin_model->validate_date($this->input->post('date_of_joining'), 'd-m-Y') == false) {
				// 	$Return['error'] = $this->lang->line('xin_hr_date_format_error');
			} else if ($this->input->post('role') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_user_role');
			}
			//  else if ($this->input->post('contact_no') === '') {
			//     $Return['error'] = $this->lang->line('xin_employee_error_contact_number');
			// } 
			// else if (!preg_match('/^([0-9]*)$/', $this->input->post('contact_no'))) {
			//     $Return['error'] = $this->lang->line('xin_hr_numeric_error');
			// } 
			// else if ($this->input->post('id_type') === '') {
			//     $Return['error'] = 'Select Identification ID Type';
			// } else if ($this->input->post('id_no') === '') {
			//     $Return['error'] = 'NRIC or FIN number is required';
			// } else if (!preg_match('/^[STFG]\d{7}[A-Z]$/', $this->input->post('id_no'))) {
			//     $Return['error'] = 'NRIC or FIN number is not valid';
			// } else if ($this->input->post('immigrationstatus') === '') {
			//     $Return['error'] = 'Select Employee Immigration status';
			// } else if ($this->input->post('immigrationstatus') == 2 && $this->input->post('prdate') === '') {
			//     $Return['error'] = 'Enter PR Effective date';
			// }

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			/*if($system[0]->multi_shifts == '1'){
			if(empty($office_shift_id)) {
			$Return['error'] = $this->lang->line('xin_office_shift_field_error');
			}
			$office_shift_ids = implode(',',$this->input->post('office_shift_id'));
			$column_shift = $office_shift_ids;
			} else {
			$column_shift = $this->input->post('office_shift_id');
			}*/

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$first_name = $this->Xin_model->clean_post($this->input->post('first_name'));
			// $last_name = $this->Xin_model->clean_post($this->input->post('last_name'));
			$employee_id = $this->input->post('employee_id');
			$date_of_joining = $this->Xin_model->clean_date_post(date('Y-m-d', strtotime($this->input->post('date_of_joining'))));
			//$username = $this->Xin_model->clean_post($this->input->post('username'));
			$username = $this->input->post('username');
			$date_of_birth = $this->Xin_model->clean_date_post(date('Y-m-d', strtotime($this->input->post('date_of_birth'))));
			$contact_no = $this->Xin_model->clean_post($this->input->post('contact_no'));
			// $id_type = $this->Xin_model->clean_post($this->input->post('id_type'));
			// $id_no = $this->Xin_model->clean_post($this->input->post('id_no'));
			$address = $this->input->post('address');
			// $leave_categories = array($this->input->post('leave_categories'));
			// $cat_ids = implode(',', $this->input->post('leave_categories'));
			// $view_companies_id = implode(',', $this->input->post('view_companies_id'));

			$module_attributes = $this->Custom_fields_model->all_hrsale_module_attributes();
			$count_module_attributes = $this->Custom_fields_model->count_module_attributes();
			$i = 1;
			if ($count_module_attributes > 0) {
				foreach ($module_attributes as $mattribute) {
					if ($mattribute->validation == 1) {
						if ($i != 1) {
						} else if ($this->input->post($mattribute->attribute) == '') {
							$Return['error'] = $this->lang->line('xin_hrsale_custom_field_the') . ' ' . $mattribute->attribute_label . ' ' . $this->lang->line('xin_hrsale_custom_field_is_required');
						}
					}
				}
				if ($Return['error'] != '') {
					$this->output($Return);
				}
			}

			//pm data
			$pm_data = [
				'username' => $username,
				'updated' => date('Y-m-d h:i:s'),
				'email' => $this->input->post('work_email'),
				'first_name' => $first_name,
				'last_name' => '',
				'phone' => $contact_no,
				'type' => 'team',
				'role_id' => $this->input->post('role')
			];
			$pm_result = $this->PmUser_model->basic_info_user($pm_data, $this->input->post('user_id'));

			//Upload Function for Signature
			if (is_uploaded_file($_FILES['sig1']['tmp_name'])) {
				//checking image type
				$allowed = array('png', 'jpg', 'jpeg');
				$filename = $_FILES['sig1']['name'];
				$ext = pathinfo($filename, PATHINFO_EXTENSION);

				if (in_array($ext, $allowed)) {
					$tmp_name = $_FILES['sig1']["tmp_name"];
					$profile = "uploads/document/signature/";
					$set_img = base_url() . "uploads/document/signature/";
					// basename() may prevent filesystem traversal attacks;
					// further validation/sanitation of the filename may be appropriate
					$name = basename($_FILES['sig1']["name"]);
					$newfilename = 'signature_file_' . round(microtime(true)) . '.' . $ext;
					move_uploaded_file($tmp_name, $profile . $newfilename);
					$fname = $newfilename;
				}
				$s_data = array(
					'signature' => $fname,
				);
				$id = $this->input->post('user_id');
				$this->db->update('xin_employees', $s_data, ['user_id' => $id]);
			}

			$idtypes = $this->input->post('idtype');  // array of selected IDs
			$idnos = $this->input->post('id_no');   // array of id numbers (keyed by idtype)

			$idtypes = is_array($idtypes) ? $idtypes : [];
			$idnos = is_array($idnos) ? $idnos : [];

			$combinedIds = [];
			if (!empty($idtypes)) {
				foreach ($idtypes as $tid) {
					$combinedIds[] = $tid . ':' . ($idnos[$tid] ?? '');
				}
			}

			$data = array(
				'employee_id' => $employee_id,
				'office_shift_id' => $this->input->post('office_shift_id'),
				'reports_to' => $this->input->post('reports_to'),
				'first_name' => $first_name,
				// 'last_name' => $last_name,
				'username' => $username,
				'company_id' => $this->input->post('company_id'),
				'location_id' => $this->input->post('location_id'),
				'email' => $this->input->post('email'),
				'date_of_birth' => $date_of_birth,
				'gender' => $this->input->post('gender'),
				'user_role_id' => $this->input->post('role'),
				'department_id' => $this->input->post('department_id'),
				'sub_department_id' => $this->input->post('subdepartment_id'),
				'designation_id' => $this->input->post('designation_id'),
				'date_of_joining' => $date_of_joining,
				'contact_no' => $contact_no,
				// 'id_type' => $id_type,
				// 'id_no' => $id_no,
				'id_type' => !empty($idtypes) ? implode(',', $idtypes) : null,
				'id_no' => !empty($combinedIds) ? implode(',', $combinedIds) : null,

				'address' => $this->input->post('present_village') . ',' . $this->input->post('present_post_office') . ',' . $this->input->post('present_police_station') . ',' . $this->input->post('present_district') . ',' . $this->input->post('present_state') . ',' . $this->input->post('present_pin_code'),
				'father_name' => $this->input->post('father_name'),
				'uaz' => $this->input->post('uaz'),
				'esip' => $this->input->post('esip'),
				'lwf' => $this->input->post('lwf'),
				'etime_empcode' => $this->input->post('etime_empcode'),
				'uidia' => $this->input->post('uidia'),
				'pan' => $this->input->post('pan'),
				'permanent_address' => $this->input->post('permanent_village') . ',' . $this->input->post('permanent_post_office') . ',' . $this->input->post('permanent_police_station') . ',' . $this->input->post('permanent_district') . ',' . $this->input->post('permanent_state') . ',' . $this->input->post('permanent_pin_code'),
				'skill_category' => $this->input->post('skill_category'),
				'type_of_employment' => $this->input->post('type_of_employment'),
				'reason_of_exit' => $this->input->post('reason_of_exit'),
				'date_of_exit' => $this->input->post('date_of_exit'),
				'servicebook' => $this->input->post('servicebook'),
				'mark_of_identification' => $this->input->post('mark_of_identification'),
				// 'state' => $this->input->post('estate'),
				// 'city' => $this->input->post('ecity'),
				// 'zipcode' => $this->input->post('ezipcode'),
				'ethnicity_type' => $this->input->post('ethnicity_type'),
				// 'leave_categories' => $cat_ids,
				// 'view_companies_id' => $view_companies_id,
				// 'date_of_leaving' => date('Y-m-d',strtotime($this->input->post('date_of_leaving'))),
				// 'marital_status' => $this->input->post('marital_status'),
				'blood_group' => $this->input->post('blood_group'),
				// 'citizenship_id' => $this->input->post('citizenship_id'),
				'nationality_id' => $this->input->post('nationality_id'),
				'is_active' => $this->input->post('status'),
			);
			$id = $this->input->post('user_id');
			$result = $this->Employees_model->basic_info($data, $id);

			// if ($this->input->post('role') != '') {
			$roles = $this->Roles_model->read_role_information($this->input->post('role'));

			$user_access = array(
				'role_id' => $this->input->post('role'),
				'role_access' => $roles[0]->role_access,
				'role_resources' => $roles[0]->role_resources,
				'role_name' => $roles[0]->role_name,
			);
			$user_access_result = $this->Roles_model->update_user_access($user_access, $id);
			// }
			// echo $this->db->last_query();exit;
			if ($count_module_attributes > 0) {
				foreach ($module_attributes as $mattribute) {

					$count_exist_values = $this->Custom_fields_model->count_module_attributes_values($id, $mattribute->custom_field_id);
					if ($count_exist_values > 0) {
						if ($mattribute->attribute_type == 'fileupload') {
							if ($_FILES[$mattribute->attribute]['size'] != 0) {
								if (is_uploaded_file($_FILES[$mattribute->attribute]['tmp_name'])) {
									//checking image type
									$allowed = array('png', 'jpg', 'jpeg', 'pdf', 'gif', 'xls', 'doc', 'xlsx', 'docx');
									$filename = $_FILES[$mattribute->attribute]['name'];
									$ext = pathinfo($filename, PATHINFO_EXTENSION);

									if (in_array($ext, $allowed)) {
										$tmp_name = $_FILES[$mattribute->attribute]["tmp_name"];
										$profile = "uploads/custom_files/";
										$set_img = base_url() . "uploads/custom_files/";
										// basename() may prevent filesystem traversal attacks;
										// further validation/sanitation of the filename may be appropriate
										$name = basename($_FILES[$mattribute->attribute]["name"]);
										$newfilename = 'custom_file_' . round(microtime(true)) . '.' . $ext;
										move_uploaded_file($tmp_name, $profile . $newfilename);
										$fname = $newfilename;
									}
									$iattr_data = array(
										'attribute_value' => $fname,
									);
									$this->Custom_fields_model->update_att_record($iattr_data, $id, $mattribute->custom_field_id);
								}
							} else {
							}
						} else if ($mattribute->attribute_type == 'multiselect') {
							$multisel_val = $this->input->post($mattribute->attribute);
							if (!empty($multisel_val)) {
								$newdata = implode(',', $this->input->post($mattribute->attribute));
								$iattr_data = array(
									'attribute_value' => $newdata,
								);
								$this->Custom_fields_model->update_att_record($iattr_data, $id, $mattribute->custom_field_id);
							}
						} else {
							$attr_data = array(
								'attribute_value' => $this->input->post($mattribute->attribute),
							);
							$this->Custom_fields_model->update_att_record($attr_data, $id, $mattribute->custom_field_id);
						}
					} else {
						if ($mattribute->attribute_type == 'fileupload') {
							if ($_FILES[$mattribute->attribute]['size'] != 0) {
								if (is_uploaded_file($_FILES[$mattribute->attribute]['tmp_name'])) {
									//checking image type
									$allowed = array('png', 'jpg', 'jpeg', 'pdf', 'gif', 'xls', 'doc', 'xlsx', 'docx');
									$filename = $_FILES[$mattribute->attribute]['name'];
									$ext = pathinfo($filename, PATHINFO_EXTENSION);

									if (in_array($ext, $allowed)) {
										$tmp_name = $_FILES[$mattribute->attribute]["tmp_name"];
										$profile = "uploads/custom_files/";
										$set_img = base_url() . "uploads/custom_files/";
										// basename() may prevent filesystem traversal attacks;
										// further validation/sanitation of the filename may be appropriate
										$name = basename($_FILES[$mattribute->attribute]["name"]);
										$newfilename = 'custom_file_' . round(microtime(true)) . '.' . $ext;
										move_uploaded_file($tmp_name, $profile . $newfilename);
										$fname = $newfilename;
									}
									$iattr_data = array(
										'user_id' => $id,
										'module_attributes_id' => $mattribute->custom_field_id,
										'attribute_value' => $fname,
										'created_at' => date('Y-m-d h:i:s'),
									);
									$this->Custom_fields_model->add_values($iattr_data);
								}
							} else {
								if ($this->input->post($mattribute->attribute) == '') {
									$file_val = '';
								} else {
									$file_val = $this->input->post($mattribute->attribute);
								}
								$iattr_data = array(
									'user_id' => $id,
									'module_attributes_id' => $mattribute->custom_field_id,
									'created_at' => date('Y-m-d h:i:s'),
								);
								$this->Custom_fields_model->add_values($iattr_data);
							}
						} else if ($mattribute->attribute_type == 'multiselect') {
							$multisel_val = $this->input->post($mattribute->attribute);
							if (!empty($multisel_val)) {
								$newdata = implode(',', $this->input->post($mattribute->attribute));
								$iattr_data = array(
									'user_id' => $id,
									'module_attributes_id' => $mattribute->custom_field_id,
									'attribute_value' => $newdata,
									'created_at' => date('Y-m-d h:i:s'),
								);
								$this->Custom_fields_model->add_values($iattr_data);
							}
						} else {
							if ($this->input->post($mattribute->attribute) == '') {
								$file_val = '';
							} else {
								$file_val = $this->input->post($mattribute->attribute);
							}
							$iattr_data = array(
								'user_id' => $id,
								'module_attributes_id' => $mattribute->custom_field_id,
								'attribute_value' => $file_val,
								'created_at' => date('Y-m-d h:i:s'),
							);
							$this->Custom_fields_model->add_values($iattr_data);
						}
					}
				}
			}

			$ims_data = array(
				'immigration_id' => $this->input->post('immigrationstatus') ?? 0
			);
			if ($this->input->post('prdate')) {
				$ims_data['issue_date'] = date('d-m-Y', strtotime($this->input->post('prdate')));
			}

			$update_ims = $this->Employees_model->updateEmployeeImmigrationStatus($ims_data, $id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_basic_info_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and update info in database // social info
	public function profile_picture()
	{

		if ($this->input->post('type') == 'profile_picture') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->input->post('user_id');

			/* Check if file uploaded..*/
			if ($_FILES['p_file']['size'] == 0 && null == $this->input->post('remove_profile_picture')) {
				$Return['error'] = $this->lang->line('xin_employee_select_picture');
			} else {
				if (is_uploaded_file($_FILES['p_file']['tmp_name'])) {
					//checking image type
					$allowed = array('png', 'jpg', 'jpeg', 'pdf', 'gif');
					$filename = $_FILES['p_file']['name'];
					$ext = pathinfo($filename, PATHINFO_EXTENSION);

					if (in_array($ext, $allowed)) {
						$tmp_name = $_FILES["p_file"]["tmp_name"];
						$profile = "uploads/profile/";
						$set_img = base_url() . "uploads/profile/";
						// basename() may prevent filesystem traversal attacks;
						// further validation/sanitation of the filename may be appropriate
						$name = basename($_FILES["p_file"]["name"]);
						$newfilename = 'profile_' . round(microtime(true)) . '.' . $ext;
						move_uploaded_file($tmp_name, $profile . $newfilename);
						$fname = $newfilename;

						//UPDATE Employee info in DB
						$data = array('profile_picture' => $fname);
						$result = $this->Employees_model->profile_picture($data, $id);
						if ($result == true) {
							$Return['result'] = $this->lang->line('xin_employee_picture_updated');
							$Return['img'] = $set_img . $fname;
						} else {
							$Return['error'] = $this->lang->line('xin_error_msg');
						}
						$this->output($Return);
						exit;
					} else {
						$Return['error'] = $this->lang->line('xin_employee_picture_type');
					}
				}
			}

			if (null != $this->input->post('remove_profile_picture')) {
				//UPDATE Employee info in DB
				$data = array('profile_picture' => 'no file');
				$row = $this->Employees_model->read_employee_information($id);
				$profile = base_url() . "uploads/profile/";
				if (!empty($row[0]->profile_picture))
					unlink('uploads/profile/' . $row[0]->profile_picture);
				$result = $this->Employees_model->profile_picture($data, $id);
				if ($result == true) {
					$Return['result'] = $this->lang->line('xin_employee_picture_updated');
					if ($row[0]->gender == 'Male') {
						$Return['img'] = $profile . 'default_male.jpg';
					} else {
						$Return['img'] = $profile . 'default_female.jpg';
					}
				} else {
					$Return['error'] = $this->lang->line('xin_error_msg');
				}
				$this->output($Return);
				exit;
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
		}
	}

	public function update_role()
	{
		if ($this->input->post('type') != 'edit_role') {
			$this->output($Return['error'] = $this->lang->line('xin_error_msg'));
			exit;
		}

		$id = $this->uri->segment(4);

		/* Define return | here result is used to return user data and error for error message */
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		/* Server side PHP input validation */
		// if ($this->input->post('role_name') === '') {
		// 	$Return['error'] = $this->lang->line('xin_role_error_role_name');
		// } else 
		if ($this->input->post('role_access') === '') {
			$Return['error'] = $this->lang->line('xin_role_error_access');
		}

		$role_resources = implode(',', $this->input->post('role_resources'));

		if ($Return['error'] != '') {
			$this->output($Return);
		}

		$data = array(
			// 'role_name' => $this->input->post('role_name'),
			'role_access' => $this->input->post('role_access'),
			'role_resources' => $role_resources,
		);

		$result = $this->Roles_model->update_user_access($data, $id);

		if ($result == TRUE) {
			$Return['result'] = $this->lang->line('xin_role_success_updated');
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
		exit;
	}

	// Validate and update info in database // basic info
	public function social_info()
	{

		if ($this->input->post('type') == 'social_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			if ($this->input->post('facebook_link') !== '' && !filter_var($this->input->post('facebook_link'), FILTER_VALIDATE_URL)) {
				$Return['error'] = $this->lang->line('xin_hr_fb_field_error');
			} else if ($this->input->post('twitter_link') !== '' && !filter_var($this->input->post('twitter_link'), FILTER_VALIDATE_URL)) {
				$Return['error'] = $this->lang->line('xin_hr_twitter_field_error');
			} else if ($this->input->post('blogger_link') !== '' && !filter_var($this->input->post('blogger_link'), FILTER_VALIDATE_URL)) {
				$Return['error'] = $this->lang->line('xin_hr_blogger_field_error');
			} else if ($this->input->post('linkdedin_link') !== '' && !filter_var($this->input->post('linkdedin_link'), FILTER_VALIDATE_URL)) {
				$Return['error'] = $this->lang->line('xin_hr_linkedin_field_error');
			} else if ($this->input->post('google_plus_link') !== '' && !filter_var($this->input->post('google_plus_link'), FILTER_VALIDATE_URL)) {
				$Return['error'] = $this->lang->line('xin_hr_gplus_field_error');
			} else if ($this->input->post('instagram_link') !== '' && !filter_var($this->input->post('instagram_link'), FILTER_VALIDATE_URL)) {
				$Return['error'] = $this->lang->line('xin_hr_instagram_field_error');
			} else if ($this->input->post('pinterest_link') !== '' && !filter_var($this->input->post('pinterest_link'), FILTER_VALIDATE_URL)) {
				$Return['error'] = $this->lang->line('xin_hr_pinterest_field_error');
			} else if ($this->input->post('youtube_link') !== '' && !filter_var($this->input->post('youtube_link'), FILTER_VALIDATE_URL)) {
				$Return['error'] = $this->lang->line('xin_hr_youtube_field_error');
			}
			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$data = array(
				'facebook_link' => $this->input->post('facebook_link'),
				'twitter_link' => $this->input->post('twitter_link'),
				'blogger_link' => $this->input->post('blogger_link'),
				'linkdedin_link' => $this->input->post('linkdedin_link'),
				'google_plus_link' => $this->input->post('google_plus_link'),
				'instagram_link' => $this->input->post('instagram_link'),
				'pinterest_link' => $this->input->post('pinterest_link'),
				'youtube_link' => $this->input->post('youtube_link'),
			);
			$id = $this->input->post('user_id');
			$result = $this->Employees_model->social_info($data, $id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_success_update_social_info');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and update info in database // contact info
	public function update_contacts_info()
	{

		if ($this->input->post('type') == 'contact_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			/* Server side PHP input validation */
			if ($this->input->post('salutation') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_salutation');
			} else if ($this->input->post('contact_name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_contact_name');
			} else if ($this->input->post('relation') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_grp');
			} else if ($this->input->post('primary_email') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_pemail');
			} else if ($this->input->post('mobile_phone') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_mobile');
			} else if ($this->input->post('city') === '') {
				$Return['error'] = $this->lang->line('xin_error_city_field');
			} else if ($this->input->post('country') === '') {
				$Return['error'] = $this->lang->line('xin_error_country_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'salutation' => $this->input->post('salutation'),
				'contact_name' => $this->input->post('contact_name'),
				'relation' => $this->input->post('relation'),
				'company' => $this->input->post('company'),
				'job_title' => $this->input->post('job_title'),
				'primary_email' => $this->input->post('primary_email'),
				'mobile_phone' => $this->input->post('mobile_phone'),
				'address' => $this->input->post('address'),
				'city' => $this->input->post('city'),
				'state' => $this->input->post('state'),
				'zipcode' => $this->input->post('zipcode'),
				'country' => $this->input->post('country'),
				'employee_id' => $this->input->post('user_id'),
				'contact_type' => 'permanent',
			);

			$query = $this->Employees_model->check_employee_contact_permanent($this->input->post('user_id'));
			if ($query->num_rows() > 0) {
				$res = $query->result();
				$e_field_id = $res[0]->contact_id;
				$result = $this->Employees_model->contact_info_update($data, $e_field_id);
			} else {
				$result = $this->Employees_model->contact_info_add($data);
			}

			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_contact_info_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and update info in database //  econtact info
	public function update_contact_info()
	{

		if ($this->input->post('type') == 'contact_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			/* Server side PHP input validation */
			if ($this->input->post('salutation') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_salutation');
			} else if ($this->input->post('contact_name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_contact_name');
			} else if ($this->input->post('relation') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_grp');
			} else if ($this->input->post('primary_email') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_pemail');
			} else if ($this->input->post('mobile_phone') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_mobile');
			} else if ($this->input->post('city') === '') {
				$Return['error'] = $this->lang->line('xin_error_city_field');
			} else if ($this->input->post('country') === '') {
				$Return['error'] = $this->lang->line('xin_error_country_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'salutation' => $this->input->post('salutation'),
				'contact_name' => $this->input->post('contact_name'),
				'relation' => $this->input->post('relation'),
				'company' => $this->input->post('company'),
				'job_title' => $this->input->post('job_title'),
				'primary_email' => $this->input->post('primary_email'),
				'mobile_phone' => $this->input->post('mobile_phone'),
				'address' => $this->input->post('address'),
				'city' => $this->input->post('city'),
				'state' => $this->input->post('state'),
				'zipcode' => $this->input->post('zipcode'),
				'country' => $this->input->post('country'),
				'employee_id' => $this->input->post('user_id'),
				'contact_type' => 'current',
			);

			$query = $this->Employees_model->check_employee_contact_current($this->input->post('user_id'));
			if ($query->num_rows() > 0) {
				$res = $query->result();
				$e_field_id = $res[0]->contact_id;
				$result = $this->Employees_model->contact_info_update($data, $e_field_id);
			} else {
				$result = $this->Employees_model->contact_info_add($data);
			}
			//$e_field_id = 1;

			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_contact_info_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and update info in database // contact info
	public function contact_info()
	{
		// dd($_POST); 
		if ($this->input->post('type') == 'contact_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('relation') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_relation');
			}
			// else if ($this->input->post('contact_no') !== '' && !preg_match('/^([0-9]*)$/', $this->input->post('contact_no'))) {
			//     $Return['error'] = $this->lang->line('xin_hr_numeric_error');
			// } 
			else if ($this->input->post('work_email') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_email');
			} else if (!filter_var($this->input->post('work_email'), FILTER_VALIDATE_EMAIL)) {
				$Return['error'] = $this->lang->line('xin_employee_error_invalid_email');
			} else if ($this->input->post('personal_email') !== '' && !filter_var($this->input->post('personal_email'), FILTER_VALIDATE_EMAIL)) {
				$Return['error'] = $this->lang->line('xin_employee_error_invalid_email');
			} else if ($this->input->post('contact_name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_contact_name');
			} else if (!preg_match("/^(\pL{1,}[ ]?)+$/u", $this->input->post('contact_name'))) {
				$Return['error'] = $this->lang->line('xin_hr_string_error');
			} else if ($this->input->post('work_phone') !== '' && !preg_match('/^([0-9]*)$/', $this->input->post('work_phone'))) {
				$Return['error'] = $this->lang->line('xin_hr_numeric_error');
			} else if ($this->input->post('work_phone_extension') !== '' && !preg_match('/^([0-9]*)$/', $this->input->post('work_phone_extension'))) {
				$Return['error'] = $this->lang->line('xin_hr_numeric_error');
			} else if ($this->input->post('mobile_phone') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_mobile');
			} else if (!preg_match('/^([0-9]*)$/', $this->input->post('mobile_phone'))) {
				$Return['error'] = $this->lang->line('xin_hr_numeric_error');
			} else if ($this->input->post('home_phone') !== '' && !preg_match('/^([0-9]*)$/', $this->input->post('home_phone'))) {
				$Return['error'] = $this->lang->line('xin_hr_numeric_error');
			} else if ($this->input->post('zipcode') !== '' && !preg_match('/^([0-9]*)$/', $this->input->post('zipcode'))) {
				$Return['error'] = $this->lang->line('xin_hr_numeric_error');
			}

			if (null != $this->input->post('is_primary')) {
				$is_primary = $this->input->post('is_primary');
			} else {
				$is_primary = '';
			}
			if (null != $this->input->post('is_dependent')) {
				$is_dependent = $this->input->post('is_dependent');
			} else {
				$is_dependent = '';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$contact_name = $this->Xin_model->clean_post($this->input->post('contact_name'));
			$address_1 = $this->Xin_model->clean_post($this->input->post('address_1'));
			$address_2 = $this->Xin_model->clean_post($this->input->post('address_2'));
			$city = $this->Xin_model->clean_post($this->input->post('city'));
			$state = $this->Xin_model->clean_post($this->input->post('state'));

			$data = array(
				'relation' => $this->input->post('relation'),
				'work_email' => $this->input->post('work_email'),
				'is_primary' => $is_primary,
				'is_dependent' => $is_dependent,
				'personal_email' => $this->input->post('personal_email'),
				'contact_name' => $contact_name,
				'address_1' => $address_1,
				'work_phone' => $this->input->post('work_phone'),
				'work_phone_extension' => $this->input->post('work_phone_extension'),
				'address_2' => $address_2,
				'mobile_phone' => $this->input->post('mobile_phone'),
				'city' => $city,
				'state' => $state,
				'zipcode' => $this->input->post('zipcode'),
				'home_phone' => $this->input->post('home_phone'),
				'country' => $this->input->post('country'),
				'employee_id' => $this->input->post('user_id'),
				'created_at' => date('d-m-Y'),
			);
			$result = $this->Employees_model->contact_info_add($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_contact_info_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and update info in database //  econtact info
	public function e_contact_info()
	{

		if ($this->input->post('type') == 'e_contact_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('relation') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_relation');
			} else if ($this->input->post('contact_name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_contact_name');
			} else if ($this->input->post('mobile_phone') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_mobile');
			}

			if (null != $this->input->post('is_primary')) {
				$is_primary = $this->input->post('is_primary');
			} else {
				$is_primary = '';
			}
			if (null != $this->input->post('is_dependent')) {
				$is_dependent = $this->input->post('is_dependent');
			} else {
				$is_dependent = '';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'relation' => $this->input->post('relation'),
				'work_email' => $this->input->post('work_email'),
				'is_primary' => $is_primary,
				'is_dependent' => $is_dependent,
				'personal_email' => $this->input->post('personal_email'),
				'contact_name' => $this->input->post('contact_name'),
				'address_1' => $this->input->post('address_1'),
				'work_phone' => $this->input->post('work_phone'),
				'work_phone_extension' => $this->input->post('work_phone_extension'),
				'address_2' => $this->input->post('address_2'),
				'mobile_phone' => $this->input->post('mobile_phone'),
				'city' => $this->input->post('city'),
				'state' => $this->input->post('state'),
				'zipcode' => $this->input->post('zipcode'),
				'home_phone' => $this->input->post('home_phone'),
				'country' => $this->input->post('country'),
			);

			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->contact_info_update($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_contact_info_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database // document info
	public function document_info()
	{

		if ($this->input->post('type') == 'document_info' && $this->input->post('data') == 'document_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('document_type_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_d_type');
			} /*else if ($this->input->post('date_of_expiry') === '') {
$Return['error'] = $this->lang->line('xin_employee_error_expiry_date');
} else if ($this->Xin_model->validate_date($this->input->post('date_of_expiry'), 'm-d-Y') == false) {
$Return['error'] = $this->lang->line('xin_hr_date_format_error');
} else if ($this->input->post('date_of_issue') === '') {
$Return['error'] = $this->lang->line('xin_employee_error_issue_date');
} else if ($this->Xin_model->validate_date($this->input->post('date_of_expiry'), 'm-d-Y') == false) {
$Return['error'] = $this->lang->line('xin_hr_date_format_error');
} else if ($this->input->post('title') === '') {
$Return['error'] = $this->lang->line('xin_employee_error_document_title');
}  */ /*else if(preg_match("/^(\pL{1,}[ ]?)+$/u",$this->input->post('title')) != 1) {
$Return['error'] = $this->lang->line('xin_hr_string_error');
} else if($this->input->post('email')==='') {
$Return['error'] = $this->lang->line('xin_error_notify_email_field');
} else if(!filter_var($this->input->post('email'), FILTER_VALIDATE_EMAIL)) {
$Return['error'] = $this->lang->line('xin_employee_error_invalid_email');
} */

			/* Check if file uploaded..*/ else if ($_FILES['document_file']['size'] == 0) {
				$fname = '';
			} else {
				if (is_uploaded_file($_FILES['document_file']['tmp_name'])) {
					//checking image type
					$allowed = array('png', 'jpg', 'jpeg', 'pdf', 'gif', 'txt', 'pdf', 'xls', 'xlsx', 'doc', 'docx');
					$filename = $_FILES['document_file']['name'];
					$ext = pathinfo($filename, PATHINFO_EXTENSION);

					if (in_array($ext, $allowed)) {
						$tmp_name = $_FILES["document_file"]["tmp_name"];
						$documentd = "uploads/document/";
						// basename() may prevent filesystem traversal attacks;
						// further validation/sanitation of the filename may be appropriate
						$name = basename($_FILES["document_file"]["name"]);
						$newfilename = 'document_' . round(microtime(true)) . '.' . $ext;
						move_uploaded_file($tmp_name, $documentd . $newfilename);
						$fname = $newfilename;
					} else {
						$Return['error'] = $this->lang->line('xin_employee_document_file_type');
					}
				}
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			//clean simple fields
			$title = $this->Xin_model->clean_post($this->input->post('title'));
			$description = $this->Xin_model->clean_post($this->input->post('description'));
			// clean date fields
			$date_of_expiry = date('d-m-Y', strtotime($this->input->post('date_of_expiry')));
			// $date_of_issue = date('d-m-Y', strtotime($this->input->post('date_of_issue')));
			$date_of_issue = null;



			$data = array(
				'document_type_id' => $this->input->post('document_type_id'),
				'date_of_issue' => $date_of_issue,
				'date_of_expiry' => $date_of_expiry,
				'document_file' => $fname,
				'title' => $title,
				//'notification_email' => $this->input->post('email'),
				//'is_alert' => $this->input->post('send_mail'),
				'description' => $description,
				'employee_id' => $this->input->post('user_id'),
				'created_at' => date('Y-m-d'),
			);
			$result = $this->Employees_model->document_info_add($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_d_info_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database // document info
	public function immigration_info()
	{

		if ($this->input->post('type') == 'immigration_info' && $this->input->post('data') == 'immigration_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			//preg_match("/^(\pL{1,}[ ]?)+$/u",
			/* Server side PHP input validation */
			if ($this->input->post('document_type_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_d_type');
			} else if ($this->input->post('document_number') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_d_number');
			} else if ($this->input->post('issue_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_d_issue');
			} else if ($this->Xin_model->validate_date($this->input->post('issue_date'), 'd-m-Y') == false) {
				$Return['error'] = $this->lang->line('xin_hr_date_format_error');
			} else if ($this->input->post('expiry_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_expiry_date');
			} else if ($this->Xin_model->validate_date($this->input->post('expiry_date'), 'd-m-Y') == false) {
				$Return['error'] = $this->lang->line('xin_hr_date_format_error');
			}

			/* Check if file uploaded..*/ else if ($_FILES['document_file']['size'] == 0) {
				$Return['error'] = $this->lang->line('xin_employee_select_d_file');
			} else {
				if (is_uploaded_file($_FILES['document_file']['tmp_name'])) {
					//checking image type
					$allowed = array('png', 'jpg', 'jpeg', 'pdf', 'gif', 'txt', 'pdf', 'xls', 'xlsx', 'doc', 'docx');
					$filename = $_FILES['document_file']['name'];
					$ext = pathinfo($filename, PATHINFO_EXTENSION);

					if (in_array($ext, $allowed)) {
						$tmp_name = $_FILES["document_file"]["tmp_name"];
						$documentd = "uploads/document/immigration/";
						// basename() may prevent filesystem traversal attacks;
						// further validation/sanitation of the filename may be appropriate
						$name = basename($_FILES["document_file"]["name"]);
						$newfilename = 'document_' . round(microtime(true)) . '.' . $ext;
						move_uploaded_file($tmp_name, $documentd . $newfilename);
						$fname = $newfilename;
					} else {
						$Return['error'] = $this->lang->line('xin_employee_document_file_type');
					}
				}
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$document_number = $this->Xin_model->clean_post($this->input->post('document_number'));
			// $issue_date = $this->Xin_model->clean_date_post($this->input->post('issue_date'));
			// $expiry_date = $this->Xin_model->clean_date_post($this->input->post('expiry_date'));
			// $eligible_review_date = $this->Xin_model->clean_date_post($this->input->post('eligible_review_date'));
			$issue_date = $this->input->post('issue_date');
			$expiry_date = $this->input->post('expiry_date');
			$eligible_review_date = $this->input->post('eligible_review_date');

			$data = array(
				'document_type_id' => $this->input->post('document_type_id'),
				'document_number' => $document_number,
				'document_file' => $fname,
				'issue_date' => $issue_date,
				'expiry_date' => $expiry_date,
				'country_id' => $this->input->post('country'),
				'eligible_review_date' => $eligible_review_date,
				'employee_id' => $this->input->post('user_id'),
				'created_at' => date('d-m-Y h:i:s'),
			);
			$result = $this->Employees_model->immigration_info_add($data);

			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_img_info_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database // document info
	public function e_immigration_info()
	{

		if ($this->input->post('type') == 'e_immigration_info' && $this->input->post('data') == 'e_immigration_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('document_type_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_d_type');
				$result = false;
			} else if ($this->input->post('document_number') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_d_number');
				$result = false;
			} else if ($this->input->post('issue_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_d_issue');
				$result = false;
			} else if ($this->input->post('expiry_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_expiry_date');
				$result = false;
			}

			/* Check if file uploaded..*/ else if ($_FILES['document_file']['size'] == 0) {
				$data = array(
					'document_type_id' => $this->input->post('document_type_id'),
					'document_number' => $this->input->post('document_number'),
					'issue_date' => date('Y-m-d', strtotime($this->input->post('issue_date'))),
					'expiry_date' => date('Y-m-d', strtotime($this->input->post('expiry_date'))),
					'country_id' => $this->input->post('country'),
					'eligible_review_date' => date('Y-m-d', strtotime($this->input->post('eligible_review_date'))),
				);
				$e_field_id = $this->input->post('e_field_id');
				$result = $this->Employees_model->img_document_info_update($data, $e_field_id);
				if ($result == true) {
					$Return['result'] = $this->lang->line('xin_employee_img_info_updated');
				} else {
					$Return['error'] = $this->lang->line('xin_error_msg');
				}
				$this->output($Return);
				exit;
			} else {
				if (is_uploaded_file($_FILES['document_file']['tmp_name'])) {
					//checking image type
					$allowed = array('png', 'jpg', 'jpeg', 'pdf', 'gif', 'txt', 'pdf', 'xls', 'xlsx', 'doc', 'docx');
					$filename = $_FILES['document_file']['name'];
					$ext = pathinfo($filename, PATHINFO_EXTENSION);

					if (in_array($ext, $allowed)) {
						$tmp_name = $_FILES["document_file"]["tmp_name"];
						$documentd = "uploads/document/immigration/";
						// basename() may prevent filesystem traversal attacks;
						// further validation/sanitation of the filename may be appropriate
						$name = basename($_FILES["document_file"]["name"]);
						$newfilename = 'document_' . round(microtime(true)) . '.' . $ext;
						move_uploaded_file($tmp_name, $documentd . $newfilename);
						$fname = $newfilename;
						$data = array(
							'document_type_id' => $this->input->post('document_type_id'),
							'document_number' => $this->input->post('document_number'),
							'document_file' => $fname,
							'issue_date' => $this->input->post('issue_date'),
							'expiry_date' => $this->input->post('expiry_date'),
							'country_id' => $this->input->post('country'),
							'eligible_review_date' => $this->input->post('eligible_review_date'),
						);
						$e_field_id = $this->input->post('e_field_id');
						$result = $this->Employees_model->img_document_info_update($data, $e_field_id);
						if ($result == true) {
							$Return['result'] = $this->lang->line('xin_employee_d_info_updated');
						} else {
							$Return['error'] = $this->lang->line('xin_error_msg');
						}
						$this->output($Return);
						exit;
					} else {
						$Return['error'] = $this->lang->line('xin_employee_document_file_type');
					}
				}
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_img_info_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database // e_document info
	public function e_document_info()
	{

		if ($this->input->post('type') == 'e_document_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('document_type_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_d_type');
			} else if ($this->input->post('title') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_document_title');
			}

			/* Check if file uploaded..*/ else if ($_FILES['document_file']['size'] == 0) {
				$data = array(
					'document_type_id' => $this->input->post('document_type_id'),
					'date_of_expiry' => $this->input->post('date_of_expiry'),
					'date_of_issue' => $this->input->post('date_of_issue'),

					'title' => $this->input->post('title'),
					//'notification_email' => $this->input->post('email'),
					//'is_alert' => $this->input->post('send_mail'),
					'description' => $this->input->post('description'),
				);
				$e_field_id = $this->input->post('e_field_id');
				$result = $this->Employees_model->document_info_update($data, $e_field_id);
				if ($result == true) {
					$Return['result'] = $this->lang->line('xin_employee_d_info_updated');
				} else {
					$Return['error'] = $this->lang->line('xin_error_msg');
				}
				$this->output($Return);
				exit;
			} else {
				if (is_uploaded_file($_FILES['document_file']['tmp_name'])) {
					//checking image type
					$allowed = array('png', 'jpg', 'jpeg', 'pdf', 'gif', 'txt', 'pdf', 'xls', 'xlsx', 'doc', 'docx');
					$filename = $_FILES['document_file']['name'];
					$ext = pathinfo($filename, PATHINFO_EXTENSION);

					if (in_array($ext, $allowed)) {
						$tmp_name = $_FILES["document_file"]["tmp_name"];
						$documentd = "uploads/document/";
						// basename() may prevent filesystem traversal attacks;
						// further validation/sanitation of the filename may be appropriate
						$name = basename($_FILES["document_file"]["name"]);
						$newfilename = 'document_' . round(microtime(true)) . '.' . $ext;
						move_uploaded_file($tmp_name, $documentd . $newfilename);
						$fname = $newfilename;
						$data = array(
							'document_type_id' => $this->input->post('document_type_id'),
							'date_of_expiry' => date('d-m-Y', strtotime($this->input->post('date_of_expiry'))),
							'date_of_issue' => date('d-m-Y', strtotime($this->input->post('date_of_issue'))),

							'document_file' => $fname,
							'title' => $this->input->post('title'),
							//'notification_email' => $this->input->post('email'),
							//'is_alert' => $this->input->post('send_mail'),
							'description' => $this->input->post('description'),
						);
						$e_field_id = $this->input->post('e_field_id');
						$result = $this->Employees_model->document_info_update($data, $e_field_id);
						if ($result == true) {
							$Return['result'] = $this->lang->line('xin_employee_d_info_updated');
						} else {
							$Return['error'] = $this->lang->line('xin_error_msg');
						}
						$this->output($Return);
						exit;
					} else {
						$Return['error'] = $this->lang->line('xin_employee_document_file_type');
					}
				}
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
		}
	}

	// Validate and add info in database // qualification info
	public function qualification_info()
	{

		if ($this->input->post('type') == 'qualification_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			$from_year = $this->input->post('from_year');
			$to_year = $this->input->post('to_year');
			$st_date = strtotime($from_year);
			$ed_date = strtotime($to_year);

			if ($this->input->post('name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_sch_uni');
			} else if (preg_match("/^(\pL{1,}[ ]?)+$/u", $this->input->post('name')) != 1) {
				$Return['error'] = $this->lang->line('xin_hr_string_error');
			} else if ($this->input->post('from_year') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_frm_date');
			} else if ($this->Xin_model->validate_date($this->input->post('from_year'), 'd-m-Y') == false) {
				$Return['error'] = $this->lang->line('xin_hr_date_format_error');
			} else if ($this->input->post('to_year') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_to_date');
			} else if ($this->Xin_model->validate_date($this->input->post('to_year'), 'd-m-Y') == false) {
				$Return['error'] = $this->lang->line('xin_hr_date_format_error');
			} else if ($st_date > $ed_date) {
				$Return['error'] = $this->lang->line('xin_employee_error_date_shouldbe');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			// $document_name = '';

			// if (is_uploaded_file($_FILES['education_doc']['tmp_name'])) {

			// 	$allowed = array('pdf', 'png', 'jpg', 'jpeg');
			// 	$filename = $_FILES['education_doc']['name'];
			// 	$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

			// 	if (in_array($ext, $allowed)) {

			// 		$tmp_name = $_FILES["education_doc"]["tmp_name"];
			// 		$upload_path = "uploads/education_docs/";

			// 		// Create folder if not exists
			// 		if (!is_dir($upload_path)) {
			// 			mkdir($upload_path, 0777, true);
			// 		}

			// 		$newfilename = 'edu_' . round(microtime(true)) . '.' . $ext;
			// 		move_uploaded_file($tmp_name, $upload_path . $newfilename);

			// 		$document_name = $newfilename;
			// 	}
			// }


			$name = $this->Xin_model->clean_post($this->input->post('name'));
			$from_year = date('d-m-Y', strtotime($this->input->post('from_year')));
			$to_year = date('d-m-Y', strtotime($this->input->post('to_year')));
			$description = $this->Xin_model->clean_post($this->input->post('description'));
			$data = array(
				'name' => $name,
				'education_level_id' => $this->input->post('education_level'),
				'from_year' => $from_year,
				'language_id' => $this->input->post('language'),
				'to_year' => $this->input->post('to_year'),
				'skill_id' => $this->input->post('skill'),
				'description' => $description,
				'employee_id' => $this->input->post('user_id'),
				'created_at' => date('d-m-Y'),
			);
			$result = $this->Employees_model->qualification_info_add($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_error_q_info_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database // qualification info
	public function e_qualification_info()
	{

		if ($this->input->post('type') == 'e_qualification_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			$from_year = $this->input->post('from_year');
			$to_year = $this->input->post('to_year');
			$st_date = strtotime($from_year);
			$ed_date = strtotime($to_year);

			if ($this->input->post('name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_sch_uni');
			} else if ($this->input->post('from_year') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_frm_date');
			} else if ($this->input->post('to_year') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_to_date');
			} else if ($st_date > $ed_date) {
				$Return['error'] = $this->lang->line('xin_employee_error_date_shouldbe');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			// $document_name = '';

			// if (is_uploaded_file($_FILES['education_doc']['tmp_name'])) {

			// 	$allowed = array('pdf', 'png', 'jpg', 'jpeg');
			// 	$filename = $_FILES['education_doc']['name'];
			// 	$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

			// 	if (in_array($ext, $allowed)) {

			// 		$tmp_name = $_FILES["education_doc"]["tmp_name"];
			// 		$upload_path = "uploads/education_docs/";

			// 		// Create folder if not exists
			// 		if (!is_dir($upload_path)) {
			// 			mkdir($upload_path, 0777, true);
			// 		}

			// 		$newfilename = 'edu_' . round(microtime(true)) . '.' . $ext;
			// 		move_uploaded_file($tmp_name, $upload_path . $newfilename);

			// 		$document_name = $newfilename;
			// 	}
			// }


			$data = array(
				'name' => $this->input->post('name'),
				'education_level_id' => $this->input->post('education_level'),
				'from_year' => date('d-m-Y', strtotime($this->input->post('from_year'))),
				'language_id' => $this->input->post('language'),
				'to_year' => date('d-m-Y', strtotime($this->input->post('to_year'))),
				'skill_id' => $this->input->post('skill'),
				// 'docs' => $document_name,
				'description' => $this->input->post('description'),
			);

			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->qualification_info_update($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_error_q_info_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database // work experience info
	public function work_experience_info()
	{

		if ($this->input->post('type') == 'work_experience_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			$frm_date = strtotime($this->input->post('from_date'));
			$to_date = strtotime($this->input->post('to_date'));
			/* Server side PHP input validation */
			if ($this->input->post('company_name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_company_name');
			} else if ($this->input->post('post') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_post');
			} else if ($this->input->post('from_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_frm_date');
			} else if ($this->input->post('to_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_to_date');
			} else if ($frm_date > $to_date) {
				$Return['error'] = $this->lang->line('xin_employee_error_date_shouldbe');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'company_name' => $this->input->post('company_name'),
				'from_date' => date('d-m-Y', strtotime($this->input->post('from_date'))),
				'to_date' => date('d-m-Y', strtotime($this->input->post('to_date'))),
				'post' => $this->input->post('post'),
				'description' => $this->input->post('description'),
				'employee_id' => $this->input->post('user_id'),
				'created_at' => date('Y-m-d'),
			);
			$result = $this->Employees_model->work_experience_info_add($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_error_w_exp_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	public function e_work_experience_info()
	{

		if ($this->input->post('type') == 'e_work_experience_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			$frm_date = strtotime($this->input->post('from_date'));
			$to_date = strtotime($this->input->post('to_date'));
			/* Server side PHP input validation */
			if ($this->input->post('company_name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_company_name');
			} else if ($this->input->post('from_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_frm_date');
			} else if ($this->input->post('to_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_to_date');
			} else if ($frm_date > $to_date) {
				$Return['error'] = $this->lang->line('xin_employee_error_date_shouldbe');
			} else if ($this->input->post('post') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_post');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'company_name' => $this->input->post('company_name'),
				'from_date' => date('d-m-Y', strtotime($this->input->post('from_date'))),
				'to_date' => date('d-m-Y', strtotime($this->input->post('to_date'))),
				'post' => $this->input->post('post'),
				'description' => $this->input->post('description'),
			);
			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->work_experience_info_update($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_error_w_exp_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database // bank account info
	public function bank_account_info()
	{

		if ($this->input->post('type') == 'bank_account_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			/* Server side PHP input validation */
			if ($this->input->post('account_title') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_acc_title');
			} else if (preg_match("/^(\pL{1,}[ ]?)+$/u", $this->input->post('account_title')) != 1) {
				$Return['error'] = $this->lang->line('xin_hr_string_error');
			} else if ($this->input->post('account_number') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_acc_number');
			} else if ($this->input->post('bank_name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_bank_name');
			} else if ($this->input->post('bank_code') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_bank_code');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'account_title' => $this->input->post('account_title'),
				'account_number' => $this->input->post('account_number'),
				'bank_name' => $this->input->post('bank_name'),
				'bank_code' => $this->input->post('bank_code'),
				'bank_branch' => $this->input->post('bank_branch'),
				'employee_id' => $this->input->post('user_id'),
				'created_at' => date('d-m-Y'),
			);
			$result = $this->Employees_model->bank_account_info_add($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_error_bank_info_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	// Validate and add info in database // bank account info
	public function add_security_level()
	{

		if ($this->input->post('type') == 'security_level_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			/* Server side PHP input validation */
			if ($this->input->post('security_level') === '') {
				$Return['error'] = $this->lang->line('xin_error_security_level_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'security_type' => $this->input->post('security_level'),
				'expiry_date' => $this->input->post('expiry_date'),
				'date_of_clearance' => $this->input->post('date_of_clearance'),
				'employee_id' => $this->input->post('user_id'),
				'created_at' => date('d-m-Y'),
			);
			$result = $this->Employees_model->security_level_info_add($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_security_level_emp_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	// Validate and add info in database // ebank account info
	public function e_security_level_info()
	{

		if ($this->input->post('type') == 'e_security_level_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			/* Server side PHP input validation */
			if ($this->input->post('security_level') === '') {
				$Return['error'] = $this->lang->line('xin_error_security_level_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'security_type' => $this->input->post('security_level'),
				'expiry_date' => $this->input->post('expiry_date'),
				'date_of_clearance' => $this->input->post('date_of_clearance'),
			);
			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->security_level_info_update($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_security_level_emp_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	// delete security level record
	public function delete_security_level()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_security_level_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_security_level_emp_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}
	// Validate and add info in database // ebank account info
	public function e_bank_account_info()
	{

		if ($this->input->post('type') == 'e_bank_account_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			/* Server side PHP input validation */
			if ($this->input->post('account_title') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_acc_title');
			} else if ($this->input->post('account_number') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_acc_number');
			} else if ($this->input->post('bank_name') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_bank_name');
			} else if ($this->input->post('bank_code') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_bank_code');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'account_title' => $this->input->post('account_title'),
				'account_number' => $this->input->post('account_number'),
				'bank_name' => $this->input->post('bank_name'),
				'bank_code' => $this->input->post('bank_code'),
				'bank_branch' => $this->input->post('bank_branch'),
			);
			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->bank_account_info_update($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_error_bank_info_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database //contract info
	public function contract_info()
	{

		if ($this->input->post('type') == 'contract_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			$frm_date = strtotime($this->input->post('from_date'));
			$to_date = strtotime($this->input->post('to_date'));
			/* Server side PHP input validation */
			if ($this->input->post('contract_type_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_contract_type');
			} else if ($this->input->post('title') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_contract_title');
			} else if ($this->input->post('from_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_frm_date');
			} else if ($this->input->post('to_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_to_date');
			} else if ($frm_date > $to_date) {
				$Return['error'] = $this->lang->line('xin_employee_error_frm_to_date');
			} else if ($this->input->post('designation_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_designation');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'contract_type_id' => $this->input->post('contract_type_id'),
				'title' => $this->input->post('title'),
				'from_date' => $this->input->post('from_date'),
				'to_date' => $this->input->post('to_date'),
				'designation_id' => $this->input->post('designation_id'),
				'description' => $this->input->post('description'),
				'employee_id' => $this->input->post('user_id'),
				'created_at' => date('d-m-Y'),
			);
			$result = $this->Employees_model->contract_info_add($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_contract_info_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database //e contract info
	public function e_contract_info()
	{

		if ($this->input->post('type') == 'e_contract_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			$frm_date = strtotime($this->input->post('from_date'));
			$to_date = strtotime($this->input->post('to_date'));
			/* Server side PHP input validation */
			if ($this->input->post('contract_type_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_contract_type');
			} else if ($this->input->post('title') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_contract_title');
			} else if ($this->input->post('from_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_frm_date');
			} else if ($this->input->post('to_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_to_date');
			} else if ($frm_date > $to_date) {
				$Return['error'] = $this->lang->line('xin_employee_error_frm_to_date');
			} else if ($this->input->post('designation_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_designation');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'contract_type_id' => $this->input->post('contract_type_id'),
				'title' => $this->input->post('title'),
				'from_date' => $this->input->post('from_date'),
				'to_date' => $this->input->post('to_date'),
				'designation_id' => $this->input->post('designation_id'),
				'description' => $this->input->post('description'),
			);
			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->contract_info_update($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_contract_info_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database //leave_info
	public function leave_info()
	{

		if ($this->input->post('type') == 'leave_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			/* Server side PHP input validation */
			if ($this->input->post('contract_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_contract_f');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'contract_id' => $this->input->post('contract_id'),
				'casual_leave' => $this->input->post('casual_leave'),
				'medical_leave' => $this->input->post('medical_leave'),
				'employee_id' => $this->input->post('user_id'),
				'created_at' => date('d-m-Y'),
			);
			$result = $this->Employees_model->leave_info_add($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_leave_info_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database //Eleave_info
	public function e_leave_info()
	{

		if ($this->input->post('type') == 'e_leave_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'casual_leave' => $this->input->post('casual_leave'),
				'medical_leave' => $this->input->post('medical_leave'),
			);
			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->leave_info_update($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_leave_info_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database // shift info
	public function shift_info()
	{

		if ($this->input->post('type') == 'shift_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('from_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_frm_date');
			} else if ($this->input->post('shift_id') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_shift_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'from_date' => $this->input->post('from_date'),
				'to_date' => $this->input->post('to_date'),
				'shift_id' => $this->input->post('shift_id'),
				'employee_id' => $this->input->post('user_id'),
				'created_at' => date('d-m-Y'),
			);
			$result = $this->Employees_model->shift_info_add($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_shift_info_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database // eshift info
	public function e_shift_info()
	{

		if ($this->input->post('type') == 'e_shift_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('from_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_frm_date');
			}

			$data = array(
				'from_date' => $this->input->post('from_date'),
				'to_date' => $this->input->post('to_date'),
			);
			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->shift_info_update($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_shift_info_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database // location info
	public function location_info()
	{

		if ($this->input->post('type') == 'location_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('from_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_frm_date');
			} else if ($this->input->post('location_id') === '') {
				$Return['error'] = $this->lang->line('error_location_dept_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'from_date' => $this->input->post('from_date'),
				'to_date' => $this->input->post('to_date'),
				'location_id' => $this->input->post('location_id'),
				'employee_id' => $this->input->post('user_id'),
				'created_at' => date('d-m-Y'),
			);
			$result = $this->Employees_model->location_info_add($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_location_info_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database // elocation info
	public function e_location_info()
	{

		if ($this->input->post('type') == 'e_location_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('from_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_frm_date');
			} else if ($this->input->post('location_id') === '') {
				$Return['error'] = $this->lang->line('error_location_dept_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'from_date' => $this->input->post('from_date'),
				'to_date' => $this->input->post('to_date'),
			);
			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->location_info_update($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_location_info_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database // update_allowance_info
	public function update_allowance_info()
	{
		if ($this->input->post('type') == 'e_allowance_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			// if ($this->input->post('allowance_title') === '') {
			//     $Return['error'] = $this->lang->line('xin_employee_set_allowance_title_error');
			// } else 
			if ($this->input->post('allowance_amount') === '') {
				$Return['error'] = $this->lang->line('xin_employee_set_allowance_amount_error');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				// 'allowance_title' => $this->input->post('allowance_title'),
				'allowance_amount' => $this->input->post('allowance_amount'),
				'is_fixed' => $this->input->post('is_fixed') ? 1 : 0,
				'deduct_allowance' => $this->input->post('deduct_allowance') ? 1 : 0,
				'salary_month' => $this->input->post('e_commission_date') != '' ? $this->input->post('e_commission_date') : null,
				//'is_allowance_taxable' => $this->input->post('is_allowance_taxable'),
			);
			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->salary_allowance_update_record($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_updated_allowance_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	// Validate and add info in database //
	public function update_commissions_info()
	{

		if ($this->input->post('type') == 'e_salary_commissions_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('title') === '') {
				$Return['error'] = $this->lang->line('xin_error_title');
			} else if ($this->input->post('amount') === '') {
				$Return['error'] = $this->lang->line('xin_error_amount_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				// 'commission_title' => $this->input->post('title'),
				'commission_amount' => $this->input->post('amount'),
			);
			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->salary_commissions_update_record($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_update_commission_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	// Validate and add info in database //
	public function update_statutory_deductions_info()
	{
		if ($this->input->post('type') == 'e_salary_statutory_deductions_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('title') === '') {
				$Return['error'] = $this->lang->line('xin_error_title');
			} else if ($this->input->post('amount') === '') {
				$Return['error'] = $this->lang->line('xin_error_amount_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$statutory_options = $this->input->post('statutory_options');

			$is_fixed = $this->input->post('is_fixed') ? 1 : 0;
			$decrease_deduction = $this->input->post('decrease_deduction') ? 1 : 0;

			if ($statutory_options == 5 || $statutory_options == 6 || $statutory_options == 7) {
				$is_fixed = 0;
			} else if ($statutory_options == 8) {
				$is_fixed = 1;
			}
			$amount = $this->input->post('amount');

			if (in_array($statutory_options, [5, 6, 7, 8])) {
				switch ($statutory_options) {
					case 5:
						$table_name = 'xin_esi';
						$amount_column = 'employee_contribution';
						break;
					case 6:
						$table_name = 'xin_tds';
						$amount_column = 'value';
						break;
					case 7:
						$table_name = 'xin_pf';
						$amount_column = 'employee_contribution';
						break;
					case 8:
						$table_name = 'xin_ptax';
						$amount_column = 'value';
						break;
				}
				// $this->db->select('*');
				$this->db->from($table_name);
				$this->db->where('id', $amount);
				$query = $this->db->get();
				$result = $query->result();
				if (!empty($result)) {
					$range_from = $result[0]->range_from;
					$range_to = $result[0]->range_to;
					$amount = $result[0]->$amount_column;
				} else {
					$range_from = null;
					$range_to = null;
				}
			}

			$data = array(
				'deduction_title' => $this->input->post('title'),
				'deduction_amount' => $this->input->post('amount'),
				'statutory_options' => $this->input->post('statutory_options'),
				'employer_rate' => $this->input->post('employer_contribution') ?? 0,
				'is_fixed' => $is_fixed,
				'decrease_deduction' => $decrease_deduction,
				'range_from' => $range_from ?? null,
				'range_to' => $range_to ?? null
			);
			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->salary_statutory_deduction_update_record($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_update_statutory_deduction_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	// Validate and add info in database //
	public function update_other_payment_info()
	{

		if ($this->input->post('type') == 'e_salary_other_payments_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('title') === '') {
				$Return['error'] = $this->lang->line('xin_error_title');
			} else if ($this->input->post('amount') === '') {
				$Return['error'] = $this->lang->line('xin_error_amount_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'payments_title' => $this->input->post('title'),
				'payments_amount' => $this->input->post('amount'),
			);
			$e_field_id = $this->input->post('e_field_id');
			$result = $this->Employees_model->salary_other_payment_update_record($data, $e_field_id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_update_otherpayments_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and update info in database // change password
	public function change_password()
	{
		if ($this->input->post('type') == 'change_password') {
			/* Define return | here result is used to return user data and error for error message */
			$session = $this->session->userdata('username');
			$user_info = $this->Xin_model->read_user_info($session['user_id']);

			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($user_info[0]->user_role_id != 1) {
				if (trim($this->input->post('old_password')) === '') {
					$Return['error'] = $this->lang->line('xin_old_password_error_field');
				} else if ($this->Employees_model->check_old_password($this->input->post('old_password'), $this->input->post('user_id')) != 1) {
					$Return['error'] = $this->lang->line('xin_old_password_does_not_match');
				}
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			if (trim($this->input->post('new_password')) === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_newpassword');
			} else if (strlen($this->input->post('new_password')) < 6) {
				$Return['error'] = $this->lang->line('xin_employee_error_password_least');
			} else if (trim($this->input->post('new_password_confirm')) === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_new_cpassword');
			} else if ($this->input->post('new_password') != $this->input->post('new_password_confirm')) {
				$Return['error'] = $this->lang->line('xin_employee_error_old_new_cpassword');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$options = array('cost' => 12);
			$password_hash = password_hash($this->input->post('new_password'), PASSWORD_BCRYPT, $options);

			$data = array(
				'password' => $password_hash,
			);
			$id = $this->input->post('user_id');

			//pms change password
			$pm_result = $this->PmUser_model->change_password($data, $id);

			if ($pm_result == true) {
				$result = $this->Employees_model->change_password($data, $id);
				$Return['result'] = $this->lang->line('xin_employee_password_update');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	/*  get all employee details lisitng */ /////////////////

	public function security_level_list()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$security_level = $this->Employees_model->set_employee_security_level($id);

		$data = array();

		foreach ($security_level->result() as $r) {
			$security_type = $this->Xin_model->read_security_level($r->security_type);
			if (!is_null($security_type)) {
				$sc_type = $security_type[0]->name;
			} else {
				$sc_type = '--';
			}
			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->security_level_id . '" data-field_type="security_level"><i class="fa fa-pencil-square-o"></i></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn btn-danger btn-sm m-b-0-0 waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->security_level_id . '" data-token_type="security_level"><i class="fa fa-trash-o"></i></button></span>',
				$sc_type,
				$r->expiry_date,
				$r->date_of_clearance,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $security_level->num_rows(),
			"recordsFiltered" => $security_level->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee contacts - listing
	public function contacts()
	{

		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$contacts = $this->Employees_model->set_employee_contacts($id);

		$data = array();

		foreach ($contacts->result() as $r) {

			if ($r->is_primary == 1) {
				$primary = '<span class="tag tag-success">' . $this->lang->line('xin_employee_primary') . '</span>';
			} else {
				$primary = '';
			}
			if ($r->is_dependent == 2) {
				$dependent = '<span class="tag tag-danger">' . $this->lang->line('xin_employee_dependent') . '</span>';
			} else {
				$dependent = '';
			}

			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->contact_id . '" data-field_type="contact"><i class="fa fa-pencil-square-o"></i></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn btn-danger btn-sm m-b-0-0 waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->contact_id . '" data-token_type="contact"><i class="fa fa-trash-o"></i></button></span>',
				$r->contact_name . ' ' . $primary . ' ' . $dependent,
				$r->relation,
				$r->work_email,
				$r->mobile_phone,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $contacts->num_rows(),
			"recordsFiltered" => $contacts->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee documents - listing
	public function documents()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$documents = $this->Employees_model->set_employee_documents($id);

		$data = array();

		foreach ($documents->result() as $r) {

			$d_type = $this->Employees_model->read_document_type_information($r->document_type_id);
			if (!is_null($d_type)) {
				$document_d = $d_type[0]->document_type;
			} else {
				$document_d = '--';
			}
			if ($r->date_of_expiry == '') {
				$date_of_expiry = '';
			} else {
				$date_of_expiry = $this->Xin_model->set_date_format($r->date_of_expiry);
			}
			if ($r->document_file != '' && $r->document_file != 'no file') {
				$functions = '<span data-toggle="tooltip" data-placement="top" title="Download"><a href="' . site_url() . 'admin/download?type=document&filename=' . $r->document_file . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" title="' . $this->lang->line('xin_download') . '"><i class="fa fa-download"></i></button></a></span>';
			} else {
				$functions = '';
			}

			/*if($r->is_alert==1){
			$alert = '<span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_e_details_alert_notifyemail').'"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light"><i class="fa fa-bell"></i></button></span>';
			} else {
			$alert = '';
			}*/

			$data[] = array(
				$functions . '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->document_id . '" data-field_type="document"><i class="fa fa-pencil-square-o"></i></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn btn-danger btn-sm m-b-0-0 waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->document_id . '" data-token_type="document"><i class="fa fa-trash-o"></i></button></span>',
				$document_d,
				$r->title,
				$date_of_expiry,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $documents->num_rows(),
			"recordsFiltered" => $documents->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee immigration - listing
	public function immigration()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$immigration = $this->Employees_model->set_employee_immigration($id);

		$data = array();

		foreach ($immigration->result() as $r) {

			$issue_date = $this->Xin_model->set_date_format($r->issue_date);
			$expiry_date = $this->Xin_model->set_date_format($r->expiry_date);
			if ($r->eligible_review_date != "" || $r->eligible_review_date != null) {
				$eligible_review_date = $this->Xin_model->set_date_format($r->eligible_review_date);
			} else {
				$eligible_review_date = '--';
			}

			$d_type = $this->Employees_model->read_document_type_information($r->document_type_id);
			if (!is_null($d_type)) {
				$document_d = $d_type[0]->document_type . '<br>' . $r->document_number;
			} else {
				$document_d = $r->document_number;
			}
			$country = $this->Xin_model->read_country_info($r->country_id);
			if (!is_null($country)) {
				$c_name = $country[0]->country_name;
			} else {
				$c_name = '--';
			}

			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->immigration_id . '" data-field_type="imgdocument"><i class="fa fa-pencil-square-o"></i></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn btn-danger btn-sm m-b-0-0 waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->immigration_id . '" data-token_type="imgdocument"><i class="fa fa-trash-o"></i></button></span>',
				$document_d,
				$issue_date,
				$expiry_date,
				$c_name,
				$eligible_review_date,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $immigration->num_rows(),
			"recordsFiltered" => $immigration->num_rows(),
			"data" => $data,
		);
		// dd('output');
		echo json_encode($output);
		exit();
	}

	// employee qualification - listing
	public function qualification()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$qualification = $this->Employees_model->set_employee_qualification($id);

		$data = array();

		foreach ($qualification->result() as $r) {

			$education = $this->Employees_model->read_education_information($r->education_level_id);
			if (!is_null($education)) {
				$edu_name = $education[0]->name;
			} else {
				$edu_name = '--';
			}
			//    $language = $this->Employees_model->read_qualification_language_information($r->language_id);

			/*if($r->skill_id == 'no course') {
			$ol = 'No Course';
			} else {
			$ol = '<ol class="nl">';
			foreach(explode(',',$r->skill_id) as $desig_id) {
			$skill = $this->Employees_model->read_qualification_skill_information($desig_id);
			$ol .= '<li>'.$skill[0]->name.'</li>';
			}
			$ol .= '</ol>';
			}*/

			$from = $r->from_year ? $r->from_year : null;
			$to = $r->to_year ? $r->to_year : null;

			$sdate = $from ? $this->Xin_model->set_date_format($from) : "";
			$edate = $to ? $this->Xin_model->set_date_format($to) : "";

			$time_period = $sdate . ' - ' . $edate;
			// get date
			$pdate = $time_period;
			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->qualification_id . '" data-field_type="qualification"><i class="fa fa-pencil-square-o"></i></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn btn-danger btn-sm m-b-0-0 waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->qualification_id . '" data-token_type="qualification"><i class="fa fa-trash-o"></i></button></span>',
				$r->name,
				$pdate,
				$edu_name,
				// '<img src="' . base_url() . 'uploads/education_docs/' . $r->docs . '" width="70px;">',
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $qualification->num_rows(),
			"recordsFiltered" => $qualification->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee work experience - listing
	public function experience()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$experience = $this->Employees_model->set_employee_experience($id);

		$data = array();

		foreach ($experience->result() as $r) {

			$from_date = $this->Xin_model->set_date_format($r->from_date);
			$to_date = $this->Xin_model->set_date_format($r->to_date);

			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->work_experience_id . '" data-field_type="work_experience"><i class="fa fa-pencil-square-o"></i></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn btn-danger btn-sm m-b-0-0 waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->work_experience_id . '" data-token_type="work_experience"><i class="fa fa-trash-o"></i></button></span>',
				$r->company_name,
				$from_date,
				$to_date,
				$r->post,
				$r->description,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $experience->num_rows(),
			"recordsFiltered" => $experience->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee bank account - listing
	public function bank_account()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$bank_account = $this->Employees_model->set_employee_bank_account($id);

		$data = array();

		foreach ($bank_account->result() as $r) {

			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->bankaccount_id . '" data-field_type="bank_account"><i class="fa fa-pencil-square-o"></i></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn btn-danger btn-sm m-b-0-0 waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->bankaccount_id . '" data-token_type="bank_account"><i class="fa fa-trash-o"></i></button></span>',
				$r->account_title,
				$r->account_number,
				$r->bank_name,
				$r->bank_code,
				$r->bank_branch,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $bank_account->num_rows(),
			"recordsFiltered" => $bank_account->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee contract - listing
	public function contract()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$contract = $this->Employees_model->set_employee_contract($id);

		$data = array();

		foreach ($contract->result() as $r) {
			// designation
			$designation = $this->Designation_model->read_designation_information($r->designation_id);
			if (!is_null($designation)) {
				$designation_name = $designation[0]->designation_name;
			} else {
				$designation_name = '--';
			}
			//contract type
			$contract_type = $this->Employees_model->read_contract_type_information($r->contract_type_id);
			if (!is_null($contract_type)) {
				$ctype = $contract_type[0]->name;
			} else {
				$ctype = '--';
			}
			// date
			$duration = $this->Xin_model->set_date_format($r->from_date) . ' ' . $this->lang->line('dashboard_to') . ' ' . $this->Xin_model->set_date_format($r->to_date);

			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->contract_id . '" data-field_type="contract"><i class="fa fa-pencil-square-o"></i></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn btn-danger btn-sm m-b-0-0 waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->contract_id . '" data-token_type="contract"><i class="fa fa-trash-o"></i></button></span>',
				$duration,
				$designation_name,
				$ctype,
				$r->title,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $contract->num_rows(),
			"recordsFiltered" => $contract->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee leave - listing
	public function leave()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$leave = $this->Employees_model->set_employee_leave($id);

		$data = array();

		foreach ($leave->result() as $r) {

			// contract
			$contract = $this->Employees_model->read_contract_information($r->contract_id);
			if (!is_null($contract)) {
				// contract duration
				$duration = $this->Xin_model->set_date_format($contract[0]->from_date) . ' ' . $this->lang->line('dashboard_to') . ' ' . $this->Xin_model->set_date_format($contract[0]->to_date);
				$ctitle = $contract[0]->title . ' ' . $duration;
			} else {
				$ctitle = '--';
			}

			$contracti = $ctitle;

			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->leave_id . '" data-field_type="leave"><i class="fa fa-pencil-square-o"></i></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn btn-danger btn-sm m-b-0-0 waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->leave_id . '" data-token_type="leave"><i class="fa fa-trash-o"></i></button></span>',
				$contracti,
				$r->casual_leave,
				$r->medical_leave,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $leave->num_rows(),
			"recordsFiltered" => $leave->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee office shift - listing
	public function shift()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$shift = $this->Employees_model->set_employee_shift($id);

		$data = array();

		foreach ($shift->result() as $r) {
			// contract
			$shift_info = $this->Employees_model->read_shift_information($r->shift_id);
			// contract duration
			$duration = $this->Xin_model->set_date_format($r->from_date) . ' ' . $this->lang->line('dashboard_to') . ' ' . $this->Xin_model->set_date_format($r->to_date);

			if (!is_null($shift_info)) {
				$shift_name = $shift_info[0]->shift_name;
			} else {
				$shift_name = '--';
			}

			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->emp_shift_id . '" data-field_type="shift"><i class="fa fa-pencil-square-o"></i></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn btn-danger btn-sm m-b-0-0 waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->emp_shift_id . '" data-token_type="shift"><i class="fa fa-trash-o"></i></button></span>',
				$duration,
				$shift_name,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $shift->num_rows(),
			"recordsFiltered" => $shift->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee location - listing
	public function location()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$location = $this->Employees_model->set_employee_location($id);

		$data = array();

		foreach ($location->result() as $r) {
			// contract
			$of_location = $this->Location_model->read_location_information($r->location_id);
			// contract duration
			$duration = $this->Xin_model->set_date_format($r->from_date) . ' ' . $this->lang->line('dashboard_to') . ' ' . $this->Xin_model->set_date_format($r->to_date);
			if (!is_null($of_location)) {
				$location_name = $of_location[0]->location_name;
			} else {
				$location_name = '--';
			}

			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->office_location_id . '" data-field_type="location"><i class="fa fa-pencil-square-o"></i></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn btn-danger btn-sm m-b-0-0 waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->office_location_id . '" data-token_type="location"><i class="fa fa-trash-o"></i></button></span>',
				$duration,
				$location_name,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $location->num_rows(),
			"recordsFiltered" => $location->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// Validate and update info in database
	public function update()
	{

		if ($this->input->post('edit_type') == 'warning') {

			$id = $this->uri->segment(4);

			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			$description = $this->input->post('description');
			$qt_description = htmlspecialchars(addslashes($description), ENT_QUOTES);

			if ($this->input->post('warning_to') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_warning');
			} else if ($this->input->post('type') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_warning_type');
			} else if ($this->input->post('subject') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_subject');
			} else if ($this->input->post('warning_by') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_warning_by');
			} else if ($this->input->post('warning_date') === '') {
				$Return['error'] = $this->lang->line('xin_employee_error_warning_date');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'warning_to' => $this->input->post('warning_to'),
				'warning_type_id' => $this->input->post('type'),
				'description' => $qt_description,
				'subject' => $this->input->post('subject'),
				'warning_by' => $this->input->post('warning_by'),
				'warning_date' => $this->input->post('warning_date'),
				'status' => $this->input->post('status'),
			);

			$result = $this->Warning_model->update_record($data, $id);

			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_warning_updated');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// import > employees
	public function import()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->lang->line('xin_import_employees') . ' | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = $this->lang->line('xin_import_employees');
		$data['path_url'] = 'import_employees';
		$data['all_employees'] = $this->Xin_model->all_employees();
		$data['all_departments'] = $this->Department_model->all_departments();
		$data['all_designations'] = $this->Designation_model->all_designations();
		$data['all_user_roles'] = $this->Roles_model->all_user_roles();
		$data['all_office_shifts'] = $this->Employees_model->all_office_shifts();
		$data['get_all_companies'] = $this->Xin_model->get_companies();
		if (has_access('92')) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/employees/employes_import", $data, true);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}

	// delete contact record
	public function delete_contact()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_contact_record($id);
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_contact_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// delete document record
	public function delete_document()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$id = $this->uri->segment(4);
			$document = $this->Employees_model->read_document_information($id);
			if (!empty($document[0]->document_file)) {
				unlink('uploads/document/' . $document[0]->document_file);
			}
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$result = $this->Employees_model->delete_document_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_document_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// delete document record
	public function delete_imgdocument()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');

			$id = $this->uri->segment(4);
			$document = $this->Employees_model->read_imgdocument_information($id);
			if (!empty($document[0]->document_file)) {
				unlink('uploads/document/immigration/' . $document[0]->document_file);
			}
			$result = $this->Employees_model->delete_imgdocument_record($id);
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_img_document_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// delete qualification record
	public function delete_qualification()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_qualification_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_qualification_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// delete work_experience record
	public function delete_work_experience()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_work_experience_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_work_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// delete bank_account record
	public function delete_bank_account()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_bank_account_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_bankaccount_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// delete contract record
	public function delete_contract()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_contract_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_contract_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// delete leave record
	public function delete_leave()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_leave_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_leave_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// delete shift record
	public function delete_shift()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_shift_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_shift_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// delete location record
	public function delete_location()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_location_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_location_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// delete employee record
	public function delete()
	{

		if ($this->input->post('is_ajax') == '2') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_current_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// Validate and update info in database // basic info
	public function update_salary_option()
	{

		if ($this->input->post('type') == 'employee_update_salary') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('basic_salary') === '') {
				$Return['error'] = $this->lang->line('xin_employee_salary_error_basic');
			} else if ($this->input->post('basic_salary') !== '' && !preg_match('/^[1-9][0-9]*+(?:\.[0-9]{0,2})?$/', $this->input->post('basic_salary'))) {
				$Return['error'] = 'Entered basic salary is not correct';
			} else if ($this->input->post('wages_type') === '') {
				$Return['error'] = 'Select wages type';
			} else if ($this->input->post('calculation_type') === '') {
				$Return['error'] = 'Select salary calculation type';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$data = array(
				'wages_type' => $this->input->post('wages_type'),
				'basic_salary' => $this->input->post('basic_salary'),
				'calculation_type' => $this->input->post('calculation_type'),
			);
			$id = $this->input->post('user_id');
			$result = $this->Employees_model->basic_info($data, $id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_updated_salary_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	public function update_salary_breakdown()
	{
		if ($this->input->post('type') != 'employee_salary_breakdown') {
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$Return['error'] = 'Invalid request';
			$this->output($Return);
			exit;
		}

		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		$titles = $this->input->post('title');
		$amounts = $this->input->post('amount');
		$row_ids = $this->input->post('row_id');
		$employee_id = (int) $this->input->post('user_id');

		if (empty($titles)) {
			$Return['error'] = 'Add at least one salary component';
			$this->output($Return);
			exit;
		}

		$existing_ids = array();

		foreach ($titles as $key => $title) {

			if ($title == '' || $amounts[$key] == '') {
				continue;
			}

			if (!preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $amounts[$key])) {
				$Return['error'] = 'Invalid amount format';
				$this->output($Return);
				exit;
			}

			$data = array(
				'employee_id' => $employee_id,
				'title' => $title,
				'amount' => $amounts[$key]
			);

			// 🔹 If row_id exists → UPDATE
			if (!empty($row_ids[$key])) {

				$this->db->where('id', $row_ids[$key]);
				$this->db->update('xin_employee_salary_breakdown', $data);

				$existing_ids[] = $row_ids[$key];
			} else {

				$this->db->insert('xin_employee_salary_breakdown', $data);
				$existing_ids[] = $this->db->insert_id();
			}
		}

		$employee_exists = $this->db->select('user_id')
			->from('xin_employees')
			->where('user_id', $employee_id)
			->limit(1)
			->get()
			->num_rows();

		if (!$employee_exists) {
			$Return['error'] = 'Employee record not found';
			$this->output($Return);
			exit;
		}

		$breakdown_total = 0;
		foreach ($amounts as $amount) {
			if ($amount === '' || $amount === null) {
				continue;
			}
			$breakdown_total += (float) $amount;
		}

		$this->db->where('user_id', $employee_id);
		$this->db->update('xin_employees', ['breakDownTotal' => $breakdown_total]);

		// 🔥 Delete removed rows
		if (!empty($existing_ids)) {
			$this->db->where('employee_id', $employee_id);
			$this->db->where_not_in('id', $existing_ids);
			$this->db->delete('xin_employee_salary_breakdown');
		}

		$Return['result'] = 'Salary breakdown updated successfully';
		$this->output($Return);
		exit;
	}
	// Validate and update info in database // basic info
	public function set_overtime()
	{

		if ($this->input->post('type') == 'emp_overtime') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('overtime_rate_type') === '') {
				$Return['error'] = 'Select overtime rate type';
			} elseif ($this->input->post('overtime_rate') === '') {
				$Return['error'] = $this->lang->line('xin_employee_set_overtime_rate_error');
			} elseif ($this->input->post('overtime_rate_amount') === '') {
				$Return['error'] = 'Overtime pay rate is required';
			} elseif ($this->input->post('overtime_rate') !== '' && !preg_match('/^[1-9][0-9]*+(?:\.[0-9]{0,2})?$/', $this->input->post('overtime_rate'))) {
				$Return['error'] = 'Entered overtime rate is not correct';
			} elseif ($this->input->post('overtime_rate_type') == 1 && $this->input->post('overtime_rate') > 2) {
				$Return['error'] = 'Overtime rate should not be more than 2 times basic pay';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$data = array(
				'employee_id' => $this->input->post('user_id'),
				'overtime_rate_type' => $this->input->post('overtime_rate_type'),
				'overtime_rate' => $this->input->post('overtime_rate'),
				'overtime_pay_rate' => $this->input->post('overtime_rate_amount')
			);

			$result = $this->Employees_model->add_employee_overtime_rate($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_added_overtime_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	public function extra_hours_status()
	{
		if ($this->input->post('type') == 'extra_hours_status') {

			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			$user_id = $this->input->post('user_id');
			$status = $this->input->post('status'); // 1 or 0

			if ($user_id == '') {
				$Return['error'] = 'User ID missing';
				$this->output($Return);
				exit;
			}

			$data = array(
				'extra_hours_status' => $status
			);

			// Update model
			$result = $this->Employees_model->update_extra_hours_status($data, $user_id);

			if ($result) {
				$Return['result'] = ($status == 1 ? "Extra Hours Enabled" : "Extra Hours Disabled");
			} else {
				$Return['error'] = "Something went wrong, please try again.";
			}

			$this->output($Return);
			exit;
		}
	}

	// Validate and update info in database // basic info
	public function update_overtime_info()
	{

		if ($this->input->post('type') == 'e_overtime_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			if ($this->input->post('overtime_type') === '') {
				$Return['error'] = $this->lang->line('xin_employee_set_overtime_title_error');
			} else if ($this->input->post('no_of_days') === '') {
				$Return['error'] = $this->lang->line('xin_employee_set_overtime_no_of_days_error');
			} else if ($this->input->post('overtime_hours') === '') {
				$Return['error'] = $this->lang->line('xin_employee_set_overtime_hours_error');
			} else if ($this->input->post('overtime_rate') === '') {
				$Return['error'] = $this->lang->line('xin_employee_set_overtime_rate_error');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$id = $this->input->post('e_field_id');
			$data = array(
				'overtime_type' => $this->input->post('overtime_type'),
				'no_of_days' => $this->input->post('no_of_days'),
				'overtime_hours' => $this->input->post('overtime_hours'),
				'overtime_rate' => $this->input->post('overtime_rate'),
			);
			//$id = $this->input->post('user_id');
			$result = $this->Employees_model->salary_overtime_update_record($data, $id);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_updated_overtime_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and update info in database // basic info
	public function employee_allowance_option()
	{

		if ($this->input->post('type') == 'employee_update_allowance') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			if ($this->input->post('allowance_title') === '') {
				$Return['error'] = $this->lang->line('xin_employee_set_allowance_title_error');
			} else if ($this->input->post('allowance_amount') === '') {
				$Return['error'] = $this->lang->line('xin_employee_set_allowance_amount_error');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$data = array(
				'allowance_title' => $this->input->post('allowance_title'),
				'allowance_amount' => $this->input->post('allowance_amount'),
				'employee_id' => $this->input->post('user_id'),
				'is_allowance_taxable' => $this->input->post('is_allowance_taxable'),
			);
			$result = $this->Employees_model->add_salary_allowances($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_set_allowance_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	// Validate and update info in database // basic info
	public function employee_commissions_option()
	{

		if ($this->input->post('type') == 'employee_update_commissions') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('commission_type') === '') {
				$Return['error'] = 'Select commission type';
			}
			if ($this->input->post('commission_date') === '') {
				$Return['error'] = 'Select commission date';
			}
			if ($this->input->post('commission_amount') === '') {
				$Return['error'] = $this->lang->line('xin_error_amount_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$data = array(
				'commission_type' => $this->input->post('commission_type'),
				'commission_date' => date('Y-m-d', strtotime('01-' . $this->input->post('commission_date'))),
				'commission_amount' => $this->input->post('commission_amount'),
				'employee_id' => $this->input->post('user_id'),
				'is_fixed' => $this->input->post('is_fixed') ?? 0,
			);

			$result = $this->Employees_model->add_salary_commissions($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_set_commission_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	// Validate and update info in database // basic info
	public function set_statutory_deductions()
	{
		if ($this->input->post('type') == 'statutory_deductions_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			if ($this->input->post('title') === '') {
				$Return['error'] = $this->lang->line('xin_error_title');
			} else if ($this->input->post('amount') === '') {
				$Return['error'] = $this->lang->line('xin_error_amount_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$statutory_options = $this->input->post('statutory_options');

			$is_fixed = $this->input->post('is_fixed') ? 1 : 0;
			$decrease_deduction = $this->input->post('decrease_deduction') ? 1 : 0;

			if ($statutory_options == 5 || $statutory_options == 6) {
				$is_fixed = 0;
			} else if ($statutory_options == 8 || $statutory_options == 7) {
				$is_fixed = 1;
			}
			$amount = $this->input->post('amount');

			if (in_array($statutory_options, [5, 6, 7, 8])) {
				switch ($statutory_options) {
					case 5:
						$table_name = 'xin_esi';
						$amount_column = 'employee_contribution';
						break;
					case 6:
						$table_name = 'xin_tds';
						$amount_column = 'value';
						break;
					case 7:
						$table_name = 'xin_pf';
						$amount_column = 'employee_contribution';
						break;
					case 8:
						$table_name = 'xin_ptax';
						$amount_column = 'value';
						break;
				}
				// $this->db->select('*');
				$this->db->from($table_name);
				$this->db->where('id', $amount);
				$query = $this->db->get();
				$result = $query->result();
				if (!empty($result)) {
					$range_from = $result[0]->range_from;
					$range_to = $result[0]->range_to;
					$amount = $result[0]->$amount_column;
				} else {
					$range_from = null;
					$range_to = null;
				}
			}
			$data = array(
				'employee_id' => $this->input->post('user_id'),
				'statutory_options' => $this->input->post('statutory_options'),
				'deduction_title' => $this->input->post('title') ?? null,
				'deduction_amount' => $amount,
				'employer_rate' => $this->input->post('employer_contribution') ?? 0,
				'is_fixed' => $is_fixed,
				'decrease_deduction' => $decrease_deduction,
				'range_from' => $range_from ?? null,
				'range_to' => $range_to ?? null
			);

			$result = $this->Employees_model->add_salary_statutory_deductions($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_set_statutory_deduction_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}
	// Validate and update info in database // basic info
	public function set_other_payments()
	{

		if ($this->input->post('type') == 'other_payments_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			if ($this->input->post('title') === '') {
				$Return['error'] = $this->lang->line('xin_error_title');
			} else if ($this->input->post('amount') === '') {
				$Return['error'] = $this->lang->line('xin_error_amount_field');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$data = array(
				'payments_title' => $this->input->post('title'),
				'payments_amount' => $this->input->post('amount'),
				'employee_id' => $this->input->post('user_id'),
			);
			$result = $this->Employees_model->add_salary_other_payments($data);
			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_set_otherpayments_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// delete allowances record
	public function delete_all_allowances()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_allowance_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_delete_allowance_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}
	// delete commissions record
	public function delete_all_commissions()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_commission_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_delete_commission_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}
	// delete statutory_deductions record
	public function delete_all_statutory_deductions()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_statutory_deductions_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_delete_statutory_deduction_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}
	// delete other payments record
	public function delete_all_other_payments()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_other_payments_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_delete_otherpayments_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// delete deductions record
	public function delete_all_deductions()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_loan_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_delete_loan_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}
	// delete overtime record
	public function delete_emp_overtime()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_overtime_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_employee_delete_overtime_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	// employee all_allowances
	public function salary_all_allowances()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$allowances = $this->Employees_model->set_employee_allowances($id);

		$data = array();
		/*$system = $this->Xin_model->read_setting_info(1);
		$default_currency = $this->Xin_model->read_currency_con_info($system[0]->default_currency_id);
		if(!is_null($default_currency)) {
		$current_rate = $default_currency[0]->to_currency_rate;
		$current_title = $default_currency[0]->to_currency_title;
		} else {
		$current_rate = 1;
		$current_title = 'USD';
		}*/
		foreach ($allowances->result() as $r) {
			//$current_amount = $r->allowance_amount * $current_rate;
			if ($r->salary_month == '') {
				$month = 'Recurring';
			} else {
				$month = date('M Y', strtotime($r->salary_month));
			}
			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '">
					<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->allowance_id . '" data-field_type="salary_allowance">
						<span class="fa fa-pencil"></span>
					</button>
				</span>
				<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '">
					<button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->allowance_id . '" data-token_type="all_allowances">
						<span class="fa fa-trash"></span>
					</button>
				</span>',
				$r->allowance_title,
				$month,
				($r->is_fixed ? '₹' : '') . $r->allowance_amount . ' ' . (!$r->is_fixed ? '%' : ''),
				$r->deduct_allowance == 1 ? 'Yes' : 'No',
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $allowances->num_rows(),
			"recordsFiltered" => $allowances->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee commissions
	public function salary_all_commissions()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$commissions = $this->Employees_model->set_employee_commissions($id);
		// echo "<pre>";print_r($commissions);exit;
		$data = array();

		foreach ($commissions->result() as $r) {

			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->salary_commissions_id . '" data-field_type="salary_commissions"><span class="fa fa-pencil"></span></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->salary_commissions_id . '" data-token_type="all_commissions"><span class="fa fa-trash"></span></button></span>',
				$r->payment_deduction_name,
				date('d M Y', strtotime($r->commission_date)),
				($r->is_fixed ? '₹' : '') . $r->commission_amount . ' ' . (!$r->is_fixed ? '%' : ''),
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $commissions->num_rows(),
			"recordsFiltered" => $commissions->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}
	// employee statutory_deductions
	public function salary_all_statutory_deductions()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$statutory_deductions = $this->Employees_model->set_employee_statutory_deductions($id);

		$data = array();

		foreach ($statutory_deductions->result() as $r) {
			if ($r->statutory_options == 1) {
				$sd_opt = $this->lang->line('xin_sd_ssc_title');
			} else if ($r->statutory_options == 2) {
				$sd_opt = $this->lang->line('xin_sd_phic_title');
			} else if ($r->statutory_options == 3) {
				$sd_opt = $this->lang->line('xin_sd_hdmf_title');
			} else if ($r->statutory_options == 4) {
				$sd_opt = $this->lang->line('xin_sd_wht_title');
			} else if ($r->statutory_options == 5) {
				$sd_opt = 'ESI';
			} else if ($r->statutory_options == 6) {
				$sd_opt = 'TDS';
			} else if ($r->statutory_options == 7) {
				$sd_opt = 'PF';
			} else if ($r->statutory_options == 8) {
				$sd_opt = 'Profession Tax';
			} else {
				$sd_opt = $this->lang->line('xin_sd_other_sd_title');
			}
			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '">
					<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->statutory_deductions_id . '" data-field_type="salary_statutory_deductions">
						<span class="fa fa-pencil"></span>
					</button>
				</span>
				<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '">
					<button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->statutory_deductions_id . '" data-token_type="all_statutory_deductions">
						<span class="fa fa-trash"></span>
					</button>
				</span>',
				$sd_opt,
				$r->deduction_title,
				($r->is_fixed ? '₹' : '') . $r->deduction_amount . ' ' . (!$r->is_fixed ? '%' : ''),
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $statutory_deductions->num_rows(),
			"recordsFiltered" => $statutory_deductions->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}
	// employee other payments
	public function salary_all_other_payments()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$other_payment = $this->Employees_model->set_employee_other_payments($id);

		$data = array();

		foreach ($other_payment->result() as $r) {

			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->other_payments_id . '" data-field_type="salary_other_payments"><span class="fa fa-pencil"></span></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->other_payments_id . '" data-token_type="all_other_payments"><span class="fa fa-trash"></span></button></span>',
				$r->payments_title,
				$r->payments_amount,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $other_payment->num_rows(),
			"recordsFiltered" => $other_payment->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee overtime
	public function salary_overtime()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$overtime = $this->Employees_model->set_employee_overtime($id);
		$system = $this->Xin_model->read_setting_info(1);
		$data = array();

		foreach ($overtime->result() as $r) {
			$current_amount = $r->overtime_rate;
			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->salary_overtime_id . '" data-field_type="emp_overtime"><span class="fa fa-pencil"></span></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->salary_overtime_id . '" data-token_type="emp_overtime"><span class="fa fa-trash"></span></button></span>',
				$r->overtime_type,
				$r->no_of_days,
				$r->overtime_hours,
				$current_amount,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $overtime->num_rows(),
			"recordsFiltered" => $overtime->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee salary_all_deductions
	public function salary_all_deductions()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$id = $this->uri->segment(4);
		$deductions = $this->Employees_model->set_employee_deductions($id);
		/*$system = $this->Xin_model->read_setting_info(1);
		$default_currency = $this->Xin_model->read_currency_con_info($system[0]->default_currency_id);
		if(!is_null($default_currency)) {
		$current_rate = $default_currency[0]->to_currency_rate;
		$current_title = $default_currency[0]->to_currency_title;
		} else {
		$current_rate = 1;
		$current_title = 'USD';
		}*/
		$data = array();

		foreach ($deductions->result() as $r) {

			$sdate = $this->Xin_model->set_date_format($r->start_date);
			$edate = $this->Xin_model->set_date_format($r->end_date);
			// loan time
			if ($r->loan_time < 2) {
				$loan_time = $r->loan_time . ' ' . $this->lang->line('xin_employee_loan_time_single_month');
			} else {
				$loan_time = $r->loan_time . ' ' . $this->lang->line('xin_employee_loan_time_more_months');
			}
			if ($r->loan_options == 1) {
				$loan_options = $this->lang->line('xin_loan_ssc_title');
			} else if ($r->loan_options == 2) {
				$loan_options = $this->lang->line('xin_loan_hdmf_title');
			} else {
				$loan_options = $this->lang->line('xin_loan_other_sd_title');
			}
			$loan_details = '<div class="text-semibold">' . $this->lang->line('dashboard_xin_title') . ': ' . $r->loan_deduction_title . '</div>
								<div class="text-muted">' . $this->lang->line('xin_salary_loan_options') . ': ' . $loan_options . '</div><div class="text-muted">' . $this->lang->line('xin_start_date') . ': ' . $sdate . '</div><div class="text-muted">' . $this->lang->line('xin_end_date') . ': ' . $edate . '</div><div class="text-muted">' . $this->lang->line('xin_reason') . ': ' . $r->reason . '</div>';
			//$eoption_removed = '<span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_edit').'"><button type="button" class="btn icon-btn btn-xs btn-outline-info waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="'. $r->loan_deduction_id . '" data-field_type="salary_loan"><span class="fas fa-pencil-alt"></span></button></span>';
			$data[] = array(
				'<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->loan_deduction_id . '" data-token_type="all_deductions"><span class="fa fa-trash"></span></button></span>',
				$loan_details,
				$r->monthly_installment,
				$loan_time,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $deductions->num_rows(),
			"recordsFiltered" => $deductions->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// Validate and add info in database
	public function update_loan_info()
	{

		if ($this->input->post('type') == 'loan_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$reason = $this->input->post('reason');
			$qt_reason = htmlspecialchars(addslashes($reason), ENT_QUOTES);
			$start_date = $this->input->post('start_date');
			$end_date = $this->input->post('end_date');
			$st_date = strtotime($start_date);
			$ed_date = strtotime($end_date);

			$id = $this->input->post('e_field_id');

			/* Server side PHP input validation */
			if ($this->input->post('loan_deduction_title') === '') {
				$Return['error'] = $this->lang->line('xin_employee_set_loan_title_error');
			} else if ($this->input->post('monthly_installment') === '') {
				$Return['error'] = $this->lang->line('xin_employee_set_mins_title_error');
			} else if ($this->input->post('start_date') === '') {
				$Return['error'] = $this->lang->line('xin_error_start_date');
			} else if ($this->input->post('end_date') === '') {
				$Return['error'] = $this->lang->line('xin_error_end_date');
			} else if ($st_date > $ed_date) {
				$Return['error'] = $this->lang->line('xin_error_start_end_date');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'loan_deduction_title' => $this->input->post('loan_deduction_title'),
				'reason' => $qt_reason,
				'monthly_installment' => $this->input->post('monthly_installment'),
				'start_date' => $this->input->post('start_date'),
				'end_date' => $this->input->post('end_date'),
				'loan_options' => $this->input->post('loan_options'),
			);

			$result = $this->Employees_model->salary_loan_update_record($data, $id);

			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_update_loan_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database
	public function employee_loan_info()
	{

		if ($this->input->post('type') == 'loan_info') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$reason = $this->input->post('reason');
			$qt_reason = htmlspecialchars(addslashes($reason), ENT_QUOTES);
			$start_date = $this->input->post('start_date');
			$end_date = $this->input->post('end_date');
			$st_date = strtotime($start_date);
			$ed_date = strtotime($end_date);

			$user_id = $this->input->post('user_id');

			/* Server side PHP input validation */
			if ($this->input->post('loan_deduction_title') === '') {
				$Return['error'] = $this->lang->line('xin_employee_set_loan_title_error');
			} else if ($this->input->post('monthly_installment') === '') {
				$Return['error'] = $this->lang->line('xin_employee_set_mins_title_error');
			} else if ($this->input->post('start_date') === '') {
				$Return['error'] = $this->lang->line('xin_error_start_date');
			} else if ($this->input->post('end_date') === '') {
				$Return['error'] = $this->lang->line('xin_error_end_date');
			} else if ($st_date > $ed_date) {
				$Return['error'] = $this->lang->line('xin_error_start_end_date');
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$tm = $this->Employees_model->get_month_diff($this->input->post('start_date'), $this->input->post('end_date'));
			if ($tm < 1) {
				$m_ins = $this->input->post('monthly_installment');
			} else {
				$m_ins = $this->input->post('monthly_installment') / $tm;
			}

			$data = array(
				'loan_deduction_title' => $this->input->post('loan_deduction_title'),
				'reason' => $qt_reason,
				'monthly_installment' => $this->input->post('monthly_installment'),
				'start_date' => $this->input->post('start_date'),
				'end_date' => $this->input->post('end_date'),
				'loan_options' => $this->input->post('loan_options'),
				'loan_time' => $tm,
				'loan_deduction_amount' => $m_ins,
				'employee_id' => $user_id,
			);

			$result = $this->Employees_model->add_salary_loan($data);

			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_employee_add_loan_success');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// get company > locations
	public function filter_company_flocations()
	{

		$data['title'] = $this->Xin_model->site_title();
		$keywords = preg_split("/[\s,]+/", $this->uri->segment(4));
		if (is_numeric($keywords[0])) {
			$id = $keywords[0];

			$data = array(
				'company_id' => $id,
			);
			$session = $this->session->userdata('username');
			if (!empty($session)) {
				$data = $this->security->xss_clean($data);
				$this->load->view("admin/filter/filter_company_flocations", $data);
			} else {
				redirect('admin/');
			}
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}
	// get location > departments
	public function filter_location_fdepartments()
	{

		$data['title'] = $this->Xin_model->site_title();
		$keywords = preg_split("/[\s,]+/", $this->uri->segment(4));
		if (is_numeric($keywords[0])) {
			$id = $keywords[0];

			$data = array(
				'location_id' => $id,
			);
			$session = $this->session->userdata('username');
			if (!empty($session)) {
				$data = $this->security->xss_clean($data);
				$this->load->view("admin/filter/filter_location_fdepartments", $data);
			} else {
				redirect('admin/');
			}
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}
	public function filter_location_fdesignation()
	{

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->uri->segment(4);

		$data = array(
			'department_id' => $id,
			'all_designations' => $this->Designation_model->all_designations(),
		);
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/filter/filter_location_fdesignation", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}

	public function expired_documents()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		if (!has_access('400')) {
			$Return = array('result' => '', 'error' => 'You don\'t have permission to view staff dashboard', 'csrf_hash' => '');
			$this->output($Return);
			exit;
		}
		$data['title'] = $this->lang->line('xin_e_details_exp_documents') . ' | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = $this->lang->line('xin_e_details_exp_documents');
		$data['path_url'] = 'employees_expired_documents';
		if (has_access('400')) {
			$data['subview'] = $this->load->view("admin/employees/expired_documents_list", $data, true);
			$this->load->view('admin/layout/pms/layout_pms', $data); //page load
		} else {
			redirect('admin/dashboard');
		}
	}

	// employee documents - listing
	public function expired_documents_list()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/expired_documents_list", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		if (has_access('400.2')) {
			$documents = $this->Employees_model->get_documents_expired_all();
		} else {
			$documents = $this->Employees_model->get_user_documents_expired_all($session['user_id']);
		}

		$data = array();

		foreach ($documents->result() as $r) {

			$d_type = $this->Employees_model->read_document_type_information($r->document_type_id);
			if (!is_null($d_type)) {
				$document_d = $d_type[0]->document_type;
			} else {
				$document_d = '--';
			}
			$date_of_expiry = $this->Xin_model->set_date_format($r->date_of_expiry);
			if ($r->document_file != '' && $r->document_file != 'no file' && has_access('400.4')) {
				$download = '<span data-toggle="tooltip" data-placement="top" title="Download">
								<a href="' . site_url() . 'admin/download?type=document&filename=' . $r->document_file . '">
									<button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" title="' . $this->lang->line('xin_download') . '">
										<i class="fa fa-download"></i>
									</button>
								</a>
							</span>';
			} else {
				$download = '';
			}
			//userinfo
			$xuser_info = $this->Xin_model->read_user_info($r->employee_id);
			if (!is_null($xuser_info)) {
				if ($user_info[0]->user_role_id == 1) {
					$fc_name = '<a target="_blank" href="' . site_url('admin/employees/detail/') . $r->employee_id . '">' . $xuser_info[0]->first_name . ' ' . $xuser_info[0]->last_name . '</a>';
				} else {
					$fc_name = $xuser_info[0]->first_name . ' ' . $xuser_info[0]->last_name;
				}
			} else {
				$fc_name = '--';
			}
			$edit = has_access('400.3') ? '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '">
						<button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->document_id . '" data-field_type="document">
							<i class="fa fa-pencil-square-o"></i>
						</button>
					</span>' : '';
			$data[] = array(
				$download . $edit,
				$fc_name,
				$document_d,
				$r->title,
				$date_of_expiry,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $documents->num_rows(),
			"recordsFiltered" => $documents->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	// employee immigration - listing
	public function expired_immigration_list()
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/expired_documents_list", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		//    $id = $this->uri->segment(4);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		if (has_access('400.2')) {
			$immigration = $this->Employees_model->get_img_documents_expired_all();
		} else {
			$immigration = $this->Employees_model->get_user_img_documents_expired_all($session['user_id']);
		}

		$data = array();

		foreach ($immigration->result() as $r) {

			$issue_date = $this->Xin_model->set_date_format($r->issue_date);
			$expiry_date = $this->Xin_model->set_date_format($r->expiry_date);
			$eligible_review_date = $this->Xin_model->set_date_format($r->eligible_review_date);
			$d_type = $this->Employees_model->read_document_type_information($r->document_type_id);
			if (!is_null($d_type)) {
				$document_d = $d_type[0]->document_type . '<br>' . $r->document_number;
			} else {
				$document_d = $r->document_number;
			}
			$country = $this->Xin_model->read_country_info($r->country_id);
			if (!is_null($country)) {
				$c_name = $country[0]->country_name;
			} else {
				$c_name = '--';
			}
			//userinfo
			$xuser_info = $this->Xin_model->read_user_info($r->employee_id);
			if (!is_null($xuser_info)) {
				if ($user_info[0]->user_role_id == 1) {
					$fc_name = '<a target="_blank" href="' . site_url('admin/employees/detail/') . $r->employee_id . '">' . $xuser_info[0]->first_name . ' ' . $xuser_info[0]->last_name . '</a>';
				} else {
					$fc_name = $xuser_info[0]->first_name . ' ' . $xuser_info[0]->last_name;
				}
			} else {
				$fc_name = '--';
			}
			if ($r->document_file != '' && $r->document_file != 'no file' && has_access('400.4')) {
				$download = '<span data-toggle="tooltip" data-placement="top" title="Download"><a href="' . site_url() . 'admin/download?type=document/immigration&filename=' . $r->document_file . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" title="' . $this->lang->line('xin_download') . '"><i class="fa fa-download"></i></button></a></span>';
			} else {
				$download = '';
			}
			if (has_access('400.3')) {
				$edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->immigration_id . '" data-field_type="imgdocument"><i class="fa fa-pencil-square-o"></i></button></span>';
			} else {
				$edit = '';
			}
			$data[] = array(
				$download . $edit,
				$fc_name,
				$document_d,
				$issue_date,
				$expiry_date,
				$c_name,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $immigration->num_rows(),
			"recordsFiltered" => $immigration->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}
	public function exp_company_license_list()
	{


		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/expired_documents_list", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		if (has_access('400.2')) {
			$company = $this->Employees_model->company_license_expired_all();
		} else {
			$company = $this->Employees_model->get_company_license_expired($user_info[0]->company_id);
		}
		$data = array();

		foreach ($company->result() as $r) {

			if (has_access('company.edit') && has_access('400.3')) { //edit
				$edit = '
						<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '">
							<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".edit-modal-data"  data-field_id="' . $r->document_id . '" data-field_type="company_license_expired">
								<i class="fa fa-pencil-square-o"></i>
							</button>
						</span>';
			} else {
				$edit = '';
			}
			$company_id = $this->Company_model->read_company_information($r->company_id);
			if (!is_null($company_id)) {
				$company_name = $company_id[0]->name;
			} else {
				$company_name = '--';
			}

			if ($r->document != '' && $r->document != 'no file' && has_access('400.4')) {
				$doc_view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_download') . '"><a href="' . base_url() . 'admin/download?type=company/official_documents&filename=' . $r->document . '"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" title="' . $this->lang->line('xin_download') . '"><i class="fa fa-download"></i></button></a></span>';
			} else {
				$doc_view = '';
			}
			$combhr = $doc_view . $edit;
			$ilicense_name = $r->license_name . '<br><small class="text-muted"><i>' . $this->lang->line('xin_hr_official_license_number') . ': ' . $r->license_number . '<i></i></i></small>';
			$data[] = array(
				$combhr,
				$ilicense_name,
				$company_name,
				$r->expiry_date,
			);
		}
		$output = array(
			"draw" => $draw,
			"recordsTotal" => $company->num_rows(),
			"recordsFiltered" => $company->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}
	// assets warranty list
	public function assets_warranty_list()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		if (!empty($session)) {
			$this->load->view("admin/employees/expired_documents_list", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		if (has_access('400.2')) {
			$assets = $this->Employees_model->warranty_assets_expired_all();
		} else {
			if (has_access('265')) {
				$assets = $this->Employees_model->company_warranty_assets_expired_all($user_info[0]->company_id);
			} else {
				$assets = $this->Employees_model->user_warranty_assets_expired_all($session['user_id']);
			}
		}
		$data = array();

		foreach ($assets->result() as $r) {

			// get category
			$assets_category = $this->Assets_model->read_assets_category_info($r->assets_category_id);
			if (!is_null($assets_category)) {
				$category = $assets_category[0]->category_name;
			} else {
				$category = '--';
			}
			//working?
			if ($r->is_working == 1) {
				$working = $this->lang->line('xin_yes');
			} else {
				$working = $this->lang->line('xin_no');
			}
			// get user > added by
			$user = $this->Xin_model->read_user_info($r->employee_id);
			// user full name
			if (!is_null($user)) {
				$full_name = $user[0]->first_name . ' ' . $user[0]->last_name;
			} else {
				$full_name = '--';
			}

			if (has_access('263') && has_access('400.3')) { //edit
				$edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->assets_id . '" data-field_type="assets_warranty_expired"><i class="fa fa-pencil-square-o"></i></button></span>';
			} else {
				$edit = '';
			}

			if (has_access('265') && has_access('400.4')) { //view
				$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".view-modal-data" data-asset_id="' . $r->assets_id . '"><span class="fa fa-eye"></span></button></span>';
			} else {
				$view = '';
			}
			$combhr = $edit;
			$created_at = $this->Xin_model->set_date_format($r->created_at);
			$iname = $r->name . '<br><small class="text-muted"><i>' . $this->lang->line('xin_created_at') . ': ' . $created_at . '<i></i></i></small>';
			$data[] = array(
				$combhr,
				$iname,
				$category,
				$r->company_asset_code,
				$working,
				$full_name,
			);
		}
		$output = array(
			"draw" => $draw,
			"recordsTotal" => $assets->num_rows(),
			"recordsFiltered" => $assets->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}
	public function dialog_exp_document()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$document = $this->Employees_model->read_document_information($id);
		$data = array(
			'document_id' => $document[0]->document_id,
			'document_type_id' => $document[0]->document_type_id,
			'd_employee_id' => $document[0]->employee_id,
			'all_document_types' => $this->Employees_model->all_document_types(),
			'date_of_expiry' => $document[0]->date_of_expiry,
			'title' => $document[0]->title,
			'is_alert' => $document[0]->is_alert,
			'description' => $document[0]->description,
			'notification_email' => $document[0]->notification_email,
			'document_file' => $document[0]->document_file,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_exp_details', $data);
		} else {
			redirect('admin/');
		}
	}

	public function dialog_exp_imgdocument()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$document = $this->Employees_model->read_imgdocument_information($id);
		$data = array(
			'immigration_id' => $document[0]->immigration_id,
			'document_type_id' => $document[0]->document_type_id,
			'd_employee_id' => $document[0]->employee_id,
			'all_document_types' => $this->Employees_model->all_document_types(),
			'all_countries' => $this->Xin_model->get_countries(),
			'document_number' => $document[0]->document_number,
			'document_file' => $document[0]->document_file,
			'issue_date' => $document[0]->issue_date,
			'expiry_date' => $document[0]->expiry_date,
			'country_id' => $document[0]->country_id,
			'eligible_review_date' => $document[0]->eligible_review_date,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_exp_details', $data);
		} else {
			redirect('admin/');
		}
	}

	public function dialog_exp_company_license_expired()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		// $data['all_countries'] = $this->xin_model->get_countries();
		$result = $this->Company_model->read_company_document_info($id);
		$data = array(
			'document_id' => $result[0]->document_id,
			'license_name' => $result[0]->license_name,
			'company_id' => $result[0]->company_id,
			'expiry_date' => $result[0]->expiry_date,
			'license_number' => $result[0]->license_number,
			'license_notification' => $result[0]->license_notification,
			'document' => $result[0]->document,
			'all_countries' => $this->Xin_model->get_countries(),
			'get_all_companies' => $this->Xin_model->get_companies(),
			'get_company_types' => $this->Company_model->get_company_types(),
		);
		$this->load->view('admin/employees/dialog_employee_exp_details', $data);
	}
	public function dialog_exp_assets_warranty_expired()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Assets_model->read_assets_info($id);
		$data = array(
			'assets_id' => $result[0]->assets_id,
			'assets_category_id' => $result[0]->assets_category_id,
			'company_id' => $result[0]->company_id,
			'employee_id' => $result[0]->employee_id,
			'company_asset_code' => $result[0]->company_asset_code,
			'name' => $result[0]->name,
			'purchase_date' => $result[0]->purchase_date,
			'invoice_number' => $result[0]->invoice_number,
			'manufacturer' => $result[0]->manufacturer,
			'serial_number' => $result[0]->serial_number,
			'warranty_end_date' => $result[0]->warranty_end_date,
			'asset_note' => $result[0]->asset_note,
			'asset_image' => $result[0]->asset_image,
			'is_working' => $result[0]->is_working,
			'created_at' => $result[0]->created_at,
			'all_employees' => $this->Xin_model->all_employees(),
			'all_assets_categories' => $this->Assets_model->get_all_assets_categories(),
			'all_companies' => $this->Xin_model->get_companies(),
		);
		$this->load->view('admin/employees/dialog_employee_exp_details', $data);
	}
	public function dialog_security_level()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->read_security_level_information($id);
		$data = array(
			'security_level_id' => $result[0]->security_level_id,
			'employee_id' => $result[0]->employee_id,
			'security_type' => $result[0]->security_type,
			'date_of_clearance' => $result[0]->date_of_clearance,
			'expiry_date' => $result[0]->expiry_date,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_details', $data);
		} else {
			redirect('admin/');
		}
	}

	/**
	 * Author : Syed Anees
	 */
	// Validate and update info in database // basic info
	public function update_contribution()
	{

		if ($this->input->post('type') == 'employee_update_contribution') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			// if($this->input->post('basic_salary')==='') {
			//     $Return['error'] = $this->lang->line('xin_employee_salary_error_basic');
			// }

			// if($Return['error']!=''){
			//     $this->output($Return);
			// }
			$data = array(
				'shgcontribution' => $this->input->post('shgcontribution'),
				'ashgcontribution' => $this->input->post('ashgcontribution'),
			);
			$id = $this->input->post('user_id');
			$result = $this->Contribution_fund_model->updateEmployeeContribution($data, $id);
			if ($result == true) {
				$Return['result'] = 'Employee contribution updated successfully!';
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	public function employee_recurring_allowance()
	{
		if ($this->input->post('type') == 'employee_update_recurring_allowance') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('rec_allowance') === '') {
				$Return['error'] = 'Please select allowance';
			}
			if ($this->input->post('rec_allowance') == 'other' && $this->input->post('recurring_other_allowance') === '') {
				$Return['error'] = 'Please enter other allowance title';
			}
			if ($this->input->post('recurring_allowance_amount') === '') {
				$Return['error'] = 'Please enter allowance amount';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$data = array(
				'allowance' => $this->input->post('rec_allowance'),
				'allowance_amount' => $this->input->post('recurring_allowance_amount'),
				'is_fixed' => $this->input->post('is_fixed') ? 1 : 0,
				'deduct_allowance' => $this->input->post('deduct_allowance') ? 1 : 0,
			);
			if ($this->input->post('recurring_other_allowance')) {
				$data['other_allowance'] = $this->input->post('recurring_other_allowance');
			}
			$id = $this->input->post('user_id');
			$result = $this->PaymentDeduction_Model->updateEmployeeAllowance($data, $id);
			if ($result == true) {
				$Return['result'] = 'Employee Allowance updated successfully!';
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	public function employee_adhoc_allowance()
	{
		if ($this->input->post('type') == 'employee_update_adhoc_allowance') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('adhoc_allowance') === '') {
				$Return['error'] = 'Please select allowance';
			}
			if ($this->input->post('adhoc_allowance') == 'other' && $this->input->post('adhoc_other_allowance') === '') {
				$Return['error'] = 'Please enter other allowance title';
			}
			if ($this->input->post('adhoc_allowance_amount') === '') {
				$Return['error'] = 'Please enter allowance amount';
			}
			if ($this->input->post('allowance_month') === '') {
				$Return['error'] = 'Please select allowance month';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$data = array(
				'allowance' => $this->input->post('adhoc_allowance'),
				'allowance_amount' => $this->input->post('adhoc_allowance_amount'),
				'allowance_month' => date('Y-m-d', strtotime('01-' . $this->input->post('allowance_month'))),
				'is_fixed' => $this->input->post('is_fixed') ? 1 : 0,
				'deduct_allowance' => $this->input->post('deduct_allowance') ? 1 : 0,
			);
			if ($this->input->post('adhoc_other_allowance')) {
				$data['other_allowance'] = $this->input->post('adhoc_other_allowance');
			}
			$id = $this->input->post('user_id');
			$result = $this->PaymentDeduction_Model->updateEmployeeAllowance($data, $id);
			//echo $this->db->last_query();exit;
			if ($result == true) {
				$Return['result'] = 'Employee Allowance updated successfully!';
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	public function share_options()
	{
		if ($this->input->post('type') == 'share_options_form') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			$scheme = $this->input->post('so_scheme');
			$scheme_plan = $this->input->post('so_scheme_plan');
			$date_grant = date('d-m-Y', strtotime($this->input->post('so_date_of_grant')));

			$eris_sm_esop_from = date('d-m-Y', strtotime('2000-06-01'));
			$eris_sm_esow_from = date('d-m-Y', strtotime('2002-01-01'));
			$eris_sm_to = date('d-m-Y', strtotime('2013-12-31'));

			$eris_all_esop_from = date('d-m-Y', strtotime('2001-04-01'));
			$eris_all_esow_from = date('d-m-Y', strtotime('2002-01-01'));
			$eris_all_to = date('d-m-Y', strtotime('2013-12-31'));

			$eris_startup_from = date('d-m-Y', strtotime('2008-02-16'));
			$eris_startup_to = date('d-m-Y', strtotime('2013-02-15'));

			if ($this->input->post('so_company') === '') {
				$Return['error'] = 'Select Company';
			} elseif ($this->input->post('so_scheme') === '') {
				$Return['error'] = 'Select Share Option Scheme';
			} elseif ($this->input->post('so_scheme_plan') === '') {
				$Return['error'] = 'Select type of plan';
			} elseif ($this->input->post('so_date_of_grant') === '') {
				$Return['error'] = 'Select Date of Grant';
			} elseif ($this->input->post('so_date_of_excerise') === '') {
				$Return['error'] = 'Select Date of Excercise';
			} elseif ($this->input->post('so_date_of_grant') > $this->input->post('so_date_of_excerise')) {
				$Return['error'] = 'Date of excercise should greater than or equal to date of grant';
			} elseif ($scheme == 2 && $scheme_plan == 1 && !($date_grant >= $eris_sm_esop_from && $date_grant <= $eris_sm_to)) {
				$Return['error'] = 'Date of grant should be between 1 June 2000 and 31 Dec 2013 for ERIS SME - ESOP';
			} elseif ($scheme == 2 && $scheme_plan == 2 && !($date_grant >= $eris_sm_esow_from && $date_grant <= $eris_sm_to)) {
				$Return['error'] = 'Date of grant should be between 1 Jan 2002 and 31 Dec 2013 for ERIS SME - ESOW';
			} elseif ($scheme == 3 && $scheme_plan == 1 && !($date_grant >= $eris_all_esop_from && $date_grant <= $eris_all_to)) {
				$Return['error'] = 'Date of grant should be between 1 April 2001 and 31 Dec 2013 for ERIS All Corporation - ESOP';
			} elseif ($scheme == 3 && $scheme_plan == 2 && !($date_grant >= $eris_all_esow_from && $date_grant <= $eris_all_to)) {
				$Return['error'] = 'Date of grant should be between 1 Jan 2002 and 31 Dec 2013 for ERIS All Corporation - ESOW';
			} elseif ($scheme == 4 && !($date_grant >= $eris_startup_from && $date_grant <= $eris_startup_to)) {
				$Return['error'] = 'Date of grant should be between 16 Feb 2008 and 15 Feb 2013 for ERIS Start-up - ESOW';
			} elseif ($this->input->post('so_ex_price') === '') {
				$Return['error'] = 'Enter share price';
			} elseif ($this->input->post('so_ex_price') !== '' && !preg_match('/^[0-9]+(?:\.[0-9]{0,5})?$/', $this->input->post('so_ex_price'))) {
				$Return['error'] = 'Entered Share Price is not correct';
			} elseif ($this->input->post('so_price_date_of_grant') === '' && ($scheme == 2 || $scheme == 3 || $scheme == 4)) {
				$Return['error'] = 'Share Price at date of grant is required for ERIS';
			} elseif ($this->input->post('so_price_date_of_grant') !== '' && !preg_match('/^[0-9]+(?:\.[0-9]{0,5})?$/', $this->input->post('so_price_date_of_grant'))) {
				$Return['error'] = 'Entered Share Value at date of grant is not correct';
			} elseif ($this->input->post('so_price_date_of_excerise') === '') {
				$Return['error'] = 'Enter share price at date of excercise';
			} elseif ($this->input->post('so_price_date_of_excerise') !== '' && !preg_match('/^[0-9]+(?:\.[0-9]{0,5})?$/', $this->input->post('so_price_date_of_excerise'))) {
				$Return['error'] = 'Entered Share Price at date of excercise is not correct';
			} elseif ($this->input->post('so_no_shares') === '') {
				$Return['error'] = 'Enter no of shares';
			} elseif ($this->input->post('so_no_shares') !== '' && !preg_match('/^[1-9][0-9]{0,6}$/', $this->input->post('so_no_shares'))) {
				$Return['error'] = 'Entered no of shares is not correct';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'company_id' => $this->input->post('so_company'),
				'employee_id' => $this->input->post('user_id'),
				'so_scheme' => $this->input->post('so_scheme'),
				'so_plan' => $this->input->post('so_scheme_plan'),
				'date_of_grant' => date('d-m-Y', strtotime($this->input->post('so_date_of_grant'))),
				'date_of_excercise' => date('d-m-Y', strtotime($this->input->post('so_date_of_excerise'))),
				'excercise_price' => $this->input->post('so_ex_price'),
				'price_date_of_excercise' => $this->input->post('so_price_date_of_excerise'),
				'no_of_shares' => $this->input->post('so_no_shares'),
			);

			if ($this->input->post('so_price_date_of_grant')) {
				$data['price_date_of_grant'] = $this->input->post('so_price_date_of_grant');
			}

			$result = $this->Employees_model->saveEmployeeShareOptions($data);
			if ($result) {
				$Return['result'] = 'Employee Share Options saved successfully';
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$this->output($Return);
			exit;
		}
	}

	public function getEmployeeShareOptions($emp_id)
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}

		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$share_options = $this->Employees_model->getShareOptionsByEmployee($emp_id);

		$data = array();

		foreach ($share_options->result() as $s) {

			// $action = '<span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_edit').'"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="'. $ac->id . '" data-field_type="salary_allowance"><span class="fa fa-pencil"></span></button></span><span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_delete').'"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="'. $ac->id . '" data-token_type="all_allowances"><span class="fa fa-trash"></span></button></span>';

			$data[] = array(
				// $action,
				$s->company,
				$s->scheme_shortname,
				($s->so_plan == 1) ? 'ESOP' : 'ESOW',
				date('d M Y', strtotime($s->date_of_grant)),
				date('d M Y', strtotime($s->date_of_excercise)),
				$this->Xin_model->currency_sign($s->price_date_of_excercise),
				$s->no_of_shares,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $share_options->num_rows(),
			"recordsFiltered" => $share_options->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	//leave
	public function update_leave()
	{
		if ($this->input->post('type') == 'employee_leave_form') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			$user_id = $this->input->post('user_id');
			$leave_type = $this->input->post('leavetype');
			$leave_year = $this->input->post('leaveyear');
			$leave_exists = $this->Employees_model->getEmployeeLeaveByTypeYear($user_id, $leave_type, $leave_year);

			if ($this->input->post('leavetype') === '') {
				$Return['error'] = 'Please select leave type';
			} elseif ($this->input->post('leaveyear') === '') {
				$Return['error'] = 'Please select year';
			} elseif ($this->input->post('noofdays') === '') {
				$Return['error'] = 'Please enter no of leave days';
			} elseif ($this->input->post('noofdays') !== '' && !preg_match('/^[1-9][0-9]*$/', $this->input->post('noofdays'))) {
				$Return['error'] = 'Entered no of days is not correct';
			} elseif ($leave_exists) {
				$Return['error'] = 'Select Leave type already exists';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'leave_type_id' => $leave_type,
				'employee_id' => $user_id,
				'leave_year' => $leave_year,
				'no_of_leaves' => $this->input->post('noofdays')
			);

			$result = $this->Employees_model->setEmployeeLeave($data);
			if ($result == true) {
				$Return['result'] = 'Employee Leave updated successfully!';
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}

			$this->output($Return);
			exit;
		}
	}

	public function getEmployeeLeaves($emp_id)
	{
		//set data
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/employees/employee_detail", $data);
		} else {
			redirect('admin/');
		}

		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$emp_leaves = $this->Employees_model->getEmployeeLeaves($emp_id);

		$data = array();

		foreach ($emp_leaves->result() as $el) {

			$action = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $el->id . '" data-field_type="employee_leave"><span class="fa fa-pencil"></span></button></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $el->id . '" data-token_type="employee_leave"><span class="fa fa-trash"></span></button></span>';

			$data[] = array(
				$action,
				$el->type_name,
				$el->leave_year,
				$el->no_of_leaves
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $emp_leaves->num_rows(),
			"recordsFiltered" => $emp_leaves->num_rows(),
			"data" => $data,
		);
		echo json_encode($output);
		exit();
	}

	public function dialog_employee_leave()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->getEmployeeLeaveById($id);
		$data = array(
			'employee_id' => $result->employee_id,
			'leave_type_id' => $result->leave_type_id,
			'type_name' => $result->type_name,
			'leave_year' => $result->leave_year,
			'no_of_leaves' => $result->no_of_leaves,
		);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_employee_leave', $data);
		} else {
			redirect('admin/');
		}
	}


	public function update_employee_leave()
	{
		if ($this->input->post('type') == 'update_employee_leave') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			$user_id = $this->input->post('user_id');
			$leave_type = $this->input->post('leavetype');
			$leave_year = $this->input->post('leaveyear');

			if ($this->input->post('leavetype') === '') {
				$Return['error'] = 'Please select leave type';
			} elseif ($this->input->post('leaveyear') === '') {
				$Return['error'] = 'Please select year';
			} elseif ($this->input->post('noofdays') === '') {
				$Return['error'] = 'Please enter no of leave days';
			} elseif ($this->input->post('noofdays') !== '' && !preg_match('/^[1-9][0-9]*$/', $this->input->post('noofdays'))) {
				$Return['error'] = 'Entered no of days is not correct';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'leave_type_id' => $leave_type,
				'employee_id' => $user_id,
				'leave_year' => $leave_year,
				'no_of_leaves' => $this->input->post('noofdays')
			);

			$result = $this->Employees_model->updateEmployeeLeave($data);
			if ($result) {
				$Return['result'] = 'Employee Leave updated successfully!';
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}

			$this->output($Return);
			exit;
		}
	}

	// delete qualification record
	public function delete_employee_leave()
	{

		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_employee_leave($id);
			if (isset($id)) {
				$Return['result'] = 'Employee leave deleted successfully';
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	public function get_overtime_rate($user_id, $rate_type, $rate)
	{
		$employee_info = $this->Employees_model->read_employee_information($user_id);
		if ($employee_info) {
			$basic_salary = $employee_info[0]->basic_salary;
			$office_shift = $employee_info[0]->office_shift_id;
			if ($basic_salary > 0) {
				$week_hours = 44;
				// if($office_shift) {
				//     $shift = $this->Employees_model->read_shift_information($office_shift);
				//     if($shift) {
				//         if($shift[0]->monday_in_time != '' && $shift[0]->monday_out_time != '') {
				//             $time1 = $shift[0]->monday_in_time;
				//             $time2 = $shift[0]->monday_out_time;
				//             $time1 = explode(':',$time1);
				//             $time2 = explode(':',$time2);
				//             $hours1 = $time1[0];
				//             $hours2 = $time2[0];
				//             $mins1 = $time1[1];
				//             $mins2 = $time2[1];
				//             $hours = $hours2 - $hours1;
				//             $mins = 0;
				//             if($hours < 0)
				//             {
				//                 $hours = 24 + $hours;
				//             }
				//             if($mins2 >= $mins1) {
				//                 $mins = $mins2 - $mins1;
				//             }
				//             else {
				//                 $mins = ($mins2 + 60) - $mins1;
				//                 $hours--;
				//             }
				//             if($mins > 0) {
				//                 $hours += round($mins / 60, 2);
				//             }
				//             $week_hours += $hours;
				//         }
				//         if($shift[0]->tuesday_in_time != '' && $shift[0]->tuesday_out_time != '') {
				//             $time1 = $shift[0]->tuesday_in_time;
				//             $time2 = $shift[0]->tuesday_out_time;
				//             $time1 = explode(':',$time1);
				//             $time2 = explode(':',$time2);
				//             $hours1 = $time1[0];
				//             $hours2 = $time2[0];
				//             $mins1 = $time1[1];
				//             $mins2 = $time2[1];
				//             $hours = $hours2 - $hours1;
				//             $mins = 0;
				//             if($hours < 0)
				//             {
				//                 $hours = 24 + $hours;
				//             }
				//             if($mins2 >= $mins1) {
				//                 $mins = $mins2 - $mins1;
				//             }
				//             else {
				//                 $mins = ($mins2 + 60) - $mins1;
				//                 $hours--;
				//             }
				//             if($mins > 0) {
				//                 $hours += round($mins / 60, 2);
				//             }
				//             $week_hours += $hours;
				//         }
				//         if($shift[0]->wednesday_in_time != '' && $shift[0]->wednesday_out_time != '') {
				//             $time1 = $shift[0]->wednesday_in_time;
				//             $time2 = $shift[0]->wednesday_out_time;
				//             $time1 = explode(':',$time1);
				//             $time2 = explode(':',$time2);
				//             $hours1 = $time1[0];
				//             $hours2 = $time2[0];
				//             $mins1 = $time1[1];
				//             $mins2 = $time2[1];
				//             $hours = $hours2 - $hours1;
				//             $mins = 0;
				//             if($hours < 0)
				//             {
				//                 $hours = 24 + $hours;
				//             }
				//             if($mins2 >= $mins1) {
				//                 $mins = $mins2 - $mins1;
				//             }
				//             else {
				//                 $mins = ($mins2 + 60) - $mins1;
				//                 $hours--;
				//             }
				//             if($mins > 0) {
				//                 $hours += round($mins / 60, 2);
				//             }
				//             $week_hours += $hours;
				//         }
				//         if($shift[0]->thursday_in_time != '' && $shift[0]->thursday_out_time != '') {
				//             $time1 = $shift[0]->thursday_in_time;
				//             $time2 = $shift[0]->thursday_out_time;
				//             $time1 = explode(':',$time1);
				//             $time2 = explode(':',$time2);
				//             $hours1 = $time1[0];
				//             $hours2 = $time2[0];
				//             $mins1 = $time1[1];
				//             $mins2 = $time2[1];
				//             $hours = $hours2 - $hours1;
				//             $mins = 0;
				//             if($hours < 0)
				//             {
				//                 $hours = 24 + $hours;
				//             }
				//             if($mins2 >= $mins1) {
				//                 $mins = $mins2 - $mins1;
				//             }
				//             else {
				//                 $mins = ($mins2 + 60) - $mins1;
				//                 $hours--;
				//             }
				//             if($mins > 0) {
				//                 $hours += round($mins / 60, 2);
				//             }
				//             $week_hours += $hours;
				//         }
				//         if($shift[0]->friday_in_time != '' && $shift[0]->friday_out_time != '') {
				//             $time1 = $shift[0]->friday_in_time;
				//             $time2 = $shift[0]->friday_out_time;
				//             $time1 = explode(':',$time1);
				//             $time2 = explode(':',$time2);
				//             $hours1 = $time1[0];
				//             $hours2 = $time2[0];
				//             $mins1 = $time1[1];
				//             $mins2 = $time2[1];
				//             $hours = $hours2 - $hours1;
				//             $mins = 0;
				//             if($hours < 0)
				//             {
				//                 $hours = 24 + $hours;
				//             }
				//             if($mins2 >= $mins1) {
				//                 $mins = $mins2 - $mins1;
				//             }
				//             else {
				//                 $mins = ($mins2 + 60) - $mins1;
				//                 $hours--;
				//             }
				//             if($mins > 0) {
				//                 $hours += round($mins / 60, 2);
				//             }
				//             $week_hours += $hours;
				//         }
				//         if($shift[0]->saturday_in_time != '' && $shift[0]->saturday_out_time != '') {
				//             $time1 = $shift[0]->saturday_in_time;
				//             $time2 = $shift[0]->saturday_out_time;
				//             $time1 = explode(':',$time1);
				//             $time2 = explode(':',$time2);
				//             $hours1 = $time1[0];
				//             $hours2 = $time2[0];
				//             $mins1 = $time1[1];
				//             $mins2 = $time2[1];
				//             $hours = $hours2 - $hours1;
				//             $mins = 0;
				//             if($hours < 0)
				//             {
				//                 $hours = 24 + $hours;
				//             }
				//             if($mins2 >= $mins1) {
				//                 $mins = $mins2 - $mins1;
				//             }
				//             else {
				//                 $mins = ($mins2 + 60) - $mins1;
				//                 $hours--;
				//             }
				//             if($mins > 0) {
				//                 $hours += round($mins / 60, 2);
				//             }
				//             $week_hours += $hours;
				//         }
				//         if($shift[0]->sunday_in_time != '' && $shift[0]->sunday_out_time != '') {
				//             $time1 = $shift[0]->sunday_in_time;
				//             $time2 = $shift[0]->sunday_out_time;
				//             $time1 = explode(':',$time1);
				//             $time2 = explode(':',$time2);
				//             $hours1 = $time1[0];
				//             $hours2 = $time2[0];
				//             $mins1 = $time1[1];
				//             $mins2 = $time2[1];
				//             $hours = $hours2 - $hours1;
				//             $mins = 0;
				//             if($hours < 0)
				//             {
				//                 $hours = 24 + $hours;
				//             }
				//             if($mins2 >= $mins1) {
				//                 $mins = $mins2 - $mins1;
				//             }
				//             else {
				//                 $mins = ($mins2 + 60) - $mins1;
				//                 $hours--;
				//             }
				//             if($mins > 0) {
				//                 $hours += round($mins / 60, 2);
				//             }
				//             $week_hours += $hours;
				//         }
				//     }

				// }else {
				//     $week_hours = 40;
				// }
				// $Return['result'] =  $week_hours;
				if ($rate_type == 1) {
					$hour_pay = round((12 * $basic_salary) / (52 * $week_hours), 2);
					$per_hour_rate = round($hour_pay * $rate, 2);
				} else {
					$per_hour_rate = $rate;
				}
				$Return['result'] = $per_hour_rate;
			}
		} else {
			$Return['error'] = 'No record found';
		}
		$this->output($Return);
		exit;
	}
	public function claims_info()
	{
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash());

		// Validate amount
		if ($this->input->post('amount') === '') {
			$Return['error'] = 'Amount field is required.';
			return $this->output($Return);
		}

		// Validate reason
		if ($this->input->post('reason_of_claim') === '') {
			$Return['error'] = 'Reason of claim is required.';
			return $this->output($Return);
		}

		$employee_id = $this->input->post('employee_id');
		$amount = $this->Xin_model->clean_post($this->input->post('amount'));
		$advance = $this->Xin_model->clean_post($this->input->post('advance'));
		$total_amount = $this->Xin_model->clean_post($this->input->post('total_amount'));
		$reason = $this->Xin_model->clean_post($this->input->post('reason_of_claim'));
		$description = $this->Xin_model->clean_post($this->input->post('description'));
		$date = $this->Xin_model->clean_post($this->input->post('date'));

		// File upload handling
		$uploaded_files = [];
		if (!empty($_FILES['document_file']['name'][0])) {
			$filesCount = count($_FILES['document_file']['name']);
			$uploadPath = FCPATH . 'uploads/claims/';

			if (!is_dir($uploadPath)) {
				mkdir($uploadPath, 0777, true);
			}

			$allowed = array('png', 'jpg', 'jpeg', 'pdf', 'gif', 'txt', 'xls', 'xlsx', 'doc', 'docx');

			for ($i = 0; $i < $filesCount; $i++) {
				$filename = $_FILES['document_file']['name'][$i];
				$ext = pathinfo($filename, PATHINFO_EXTENSION);

				if (in_array(strtolower($ext), $allowed)) {
					$newfilename = 'claim_' . time() . '_' . $i . '.' . $ext;
					$tmp_name = $_FILES['document_file']['tmp_name'][$i];
					if (move_uploaded_file($tmp_name, $uploadPath . $newfilename)) {
						$uploaded_files[] = $newfilename;
					}
				} else {
					$Return['error'] = 'Invalid file type: ' . $ext;
					return $this->output($Return);
				}
			}
		}

		$document_files = !empty($uploaded_files) ? json_encode($uploaded_files) : null;

		$data = array(
			'employee_id' => $employee_id,
			'amount' => $amount,
			'advance' => $advance,
			'total_amount' => $total_amount,
			'date' => $date,
			'reason_of_claim' => $reason,
			'description' => $description,
			'document_file' => $document_files,
			'created_at' => date('Y-m-d H:i:s'),
		);

		$result = $this->Employees_model->claim_info_add($data);

		if ($result) {
			$Return['result'] = 'Claim information added successfully.';
		} else {
			$Return['error'] = 'Error while adding claim information.';
		}

		return $this->output($Return);
	}

	// public function getClaim($employee_id)
	// {

	// 	$draw = intval($this->input->get("draw"));
	// 	$start = intval($this->input->get("start"));
	// 	$length = intval($this->input->get("length"));
	// 	$claims = $this->Employees_model->get_claims_by_employee($employee_id);
	// 	// dd($claims->result());
	// 	$data = [];

	// 	foreach ($claims->result() as $r) {
	// 		// Decode JSON files
	// 		$docs = '';
	// 		if (!empty($r->document_file)) {
	// 			$files = json_decode($r->document_file);
	// 			if (is_array($files)) {
	// 				foreach ($files as $file) {
	// 					$file_url = base_url('uploads/claims/' . $file);
	// 					$docs .= '<a href="' . $file_url . '" target="_blank">' . $file . '</a><br>';
	// 				}
	// 			}
	// 		}

	// 		// Action buttons (edit/delete)

	// 		$edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->id . '" data-field_type="claim"><span class="fa fa-pencil"></span></button></span>';
	// 		$delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->id  . '" data-token_type="claim"><span class="fa fa-trash"></span></button></span>';
	// 		$action = $edit . $delete;

	// 		$data[] = [
	// 			'action'          => $action,
	// 			'employee'        => $r->employee_name ?? 'N/A',
	// 			'amount'          => $r->amount,
	// 			'advance'         => $r->advance,
	// 			'total_amount'    => $r->total_amount,
	// 			'date'            => $r->date,
	// 			'reason_of_claim' => $r->reason_of_claim,
	// 			'description'     => $r->description,
	// 			'document_file'   => $docs,
	// 		];
	// 	}
	// 	// dd($data);
	// 	$output = [
	// 		"draw" => $draw,
	// 		"recordsTotal" => $claims->num_rows(),
	// 		"recordsFiltered" => $claims->num_rows(),
	// 		"data" => $data
	// 	];

	// 	echo json_encode($output);
	// 	exit();
	// }
	public function getClaim($employee_id)
	{
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
		$claims = $this->Employees_model->get_claims_by_employee($employee_id);

		$data = [];

		foreach ($claims->result() as $r) {
			// Decode JSON files
			$docs = '';
			if (!empty($r->document_file)) {
				$files = json_decode($r->document_file);
				if (is_array($files)) {
					foreach ($files as $file) {
						$file_url = base_url('uploads/claims/' . $file);
						$docs .= '<a href="' . $file_url . '" target="_blank">' . $file . '</a><br>';
					}
				}
			}

			// Action buttons (edit/delete)
			$edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="' . $r->id . '" data-field_type="claim"><span class="fa fa-pencil"></span></button></span>';
			$delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->id . '" data-token_type="claim"><span class="fa fa-trash"></span></button></span>';

			// Approve/Reject buttons
			$approve = '<span data-toggle="tooltip" data-placement="top" title="Approve"><button type="button" class="btn icon-btn btn-xs btn-success waves-effect waves-light approve" data-record-id="' . $r->id . '"><span class="fa fa-check"></span> Approve</button></span>';
			$reject = '<span data-toggle="tooltip" data-placement="top" title="Reject"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light reject" data-record-id="' . $r->id . '"><span class="fa fa-times"></span> Reject</button></span>';

			// Combine all buttons

			$action = $edit . $delete . $approve . $reject;

			// Add claim data to the response
			$data[] = [
				'action' => $action,
				'employee' => $r->employee_name ?? 'N/A',
				'amount' => $r->amount,
				'advance' => $r->advance,
				'total_amount' => $r->total_amount,
				'date' => $r->date,
				'reason_of_claim' => $r->reason_of_claim,
				'description' => $r->description,
				'document_file' => $docs,
			];
		}

		$output = [
			"draw" => $draw,
			"recordsTotal" => $claims->num_rows(),
			"recordsFiltered" => $claims->num_rows(),
			"data" => $data
		];

		echo json_encode($output);
		exit();
	}
	// Approve Claim
	public function approveClaim()
	{
		$claim_id = $this->input->post('claim_id');

		// Update the claim status to 'approved'
		$this->Employees_model->update_claim_status($claim_id, 'approved');

		// Return response
		echo json_encode(['success' => true]);
	}

	// Reject Claim
	public function rejectClaim()
	{
		$claim_id = $this->input->post('claim_id');

		// Update the claim status to 'rejected'
		$this->Employees_model->update_claim_status($claim_id, 'rejected');

		// Return response
		echo json_encode(['success' => true]);
	}
	public function dialog_claim()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('field_id');
		$result = $this->Employees_model->getClaimById($id);

		// dd($result);
		if (!empty($session)) {
			$this->load->view('admin/employees/dialog_claim', $result);
		} else {
			redirect('admin/');
		}
	}
	public function update_employee_claim()
	{
		if ($this->input->post('type') == 'update_employee_claim') {
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash());

			// Validation
			if ($this->input->post('amount') === '') {
				$Return['error'] = 'Amount field is required.';
				return $this->output($Return);
			}

			if ($this->input->post('reason_of_claim') === '') {
				$Return['error'] = 'Reason of claim is required.';
				return $this->output($Return);
			}

			// Clean and collect form inputs
			$id = $this->input->post('id');

			$amount = $this->Xin_model->clean_post($this->input->post('amount'));
			$advance = $this->Xin_model->clean_post($this->input->post('advance'));
			$total_amount = $this->Xin_model->clean_post($this->input->post('total_amount'));
			$reason = $this->Xin_model->clean_post($this->input->post('reason_of_claim'));
			$description = $this->Xin_model->clean_post($this->input->post('description'));
			$date = $this->Xin_model->clean_post($this->input->post('date'));
			$status = $this->Xin_model->clean_post($this->input->post('status'));



			// Prepare update data
			$data = array(
				'amount' => $amount,
				'advance' => $advance,
				'total_amount' => $total_amount,
				'date' => $date,
				'reason_of_claim' => $reason,
				'description' => $description,
				'status' => $status,
				// 'updated_at'      => date('Y-m-d H:i:s'),
			);

			// Call model method
			$result = $this->Employees_model->updateEmployeeClaim($id, $data);

			if ($result) {
				$Return['result'] = 'Claim information updated successfully.';
			} else {
				$Return['error'] = 'Error while updating claim information.';
			}

			return $this->output($Return);
		}
	}

	public function delete_claim()
	{
		if ($this->input->post('data') == 'delete_record') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$id = $this->uri->segment(4);
			$result = $this->Employees_model->delete_claim($id);
			if (isset($id)) {
				$Return['result'] = 'Employee Claim deleted successfully';
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}

	public function get_deduction_options()
	{
		// Get the type ID from the POST request
		$type_id = $this->input->post('type_id');
		$data_type = '';

		switch ($type_id) {
			case '5':
				$data_type = 'esi';
				$employer_contribution = true;
				break;
			case '6':
				$data_type = 'tds';
				$employer_contribution = false;
				break;
			case '7':
				$data_type = 'pf';
				$employer_contribution = true;
				break;
			case '8':
				$data_type = 'pt';
				$employer_contribution = false;
				break;
		}

		$options = $this->Employees_model->get_options_by_type($data_type);

		// Prepare and send the JSON response
		$json_data = array(
			'options' => $options,
			// Include a new CSRF hash for security
			'csrf_hash' => $this->security->get_csrf_hash(),
			'employer_contribution' => $employer_contribution,
		);

		header('Content-Type: application/json');
		echo json_encode($json_data);
		exit();
	}

	public function UniqueCheck($table, $field, $value)
	{

		$exists = $this->Employees_model->formCheckUnique($field, $value, $table);

		if ($exists) {
			return true;
		} else {
			return false;
		}
	}
}
