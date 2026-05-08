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

class Roles extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		//load the model
		$this->load->model("Roles_model");
		$this->load->model("Xin_model");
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
		$data['title'] = $this->lang->line('xin_role_urole') . ' | ' . $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['breadcrumbs'] = $this->lang->line('xin_role_urole');
		$data['path_url'] = 'roles';
		$user = $this->Xin_model->read_employee_info($session['user_id']);
		if (has_access('430')) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/roles/role_list", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}

	public function role_list()
	{

		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/roles/role_list", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));


		$role = $this->Roles_model->get_user_roles();

		$data = array();

		foreach ($role->result() as $r) {

			/* get status*/
			if ($r->role_access == 1): $r_access = $this->lang->line('xin_role_all_menu');
			elseif ($r->role_access == 2): $r_access = $this->lang->line('xin_role_cmenu');
			endif;
			// 
			$created_at = $this->Xin_model->set_date_format($r->created_at);
			//edit

			$edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '">
						<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".edit-modal-data"  data-role_id="' . $r->role_id . '">
							<span class="fa fa-pencil"></span>
						</button>
					</span>';

			$delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '">
							<button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->role_id . '">
								<span class="fa fa-trash"></span>
							</button>
						</span>';

			if ($r->role_id == 1 || $r->role_id == 2 || $r->role_id == 4) {
				$roleAccess = has_access('430.2') ? $edit : '';
			} else {
				$roleAccess = has_access('430.2') ? $edit : '';
				$roleAccess .= has_access('430.3') ? $delete : '';
			}

			$data[] = array(
				$roleAccess,
				$r->role_id,
				$r->role_name,
				$r_access,
				$created_at
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $role->num_rows(),
			"recordsFiltered" => $role->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}

	public function read()
	{

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('role_id');
		$result = $this->Roles_model->read_role_information($id);
		$data = array(
			'role_id' => $result[0]->role_id,
			'role_name' => $result[0]->role_name,
			'role_access' => $result[0]->role_access,
			'role_resources' => $result[0]->role_resources,
			'get_all_companies' => $this->Xin_model->get_companies(),
		);
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view('admin/roles/dialog_role', $data);
		} else {
			redirect('admin/');
		}
	}

	// Validate and add info in database
	public function add_role()
	{
		if (!has_access('430.1')) {
			$Return['error'] = 'You do not have permission to perform this action.';
			$this->output($Return);
			exit;
		}

		if ($this->input->post('add_type') == 'role') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if ($this->input->post('role_name') === '') {
				$Return['error'] = $this->lang->line('xin_role_error_role_name');
			} else if ($this->input->post('role_access') === '') {
				$Return['error'] = $this->lang->line('xin_role_error_access');
			}

			$role_resources = implode(',', $this->input->post('role_resources'));

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'role_name' 		=> $this->input->post('role_name'),
				'role_access' 		=> $this->input->post('role_access'),
				'role_resources' 	=> $role_resources,
				'created_at' 		=> date('d-m-Y'),
			);

			$result = $this->Roles_model->add($data);

			$data_role = array(
				'role_id'				=> $result,
				'role_created'			=> date('Y-m-d h:i:s'),
				'role_updated'			=> date('Y-m-d h:i:s'),
				"role_name"				=> $this->input->post('role_name'),
				"role_clients"			=> 0,
				"role_contacts"			=> 0,
				"role_invoices"			=> 0,
				"role_estimates"		=> 0,
				"role_items"			=> 0,
				"role_tasks"			=> 0,
				"role_projects"			=> 0,
				"role_leads"			=> 0,
				"role_expenses"			=> 0,
				"role_timesheets"		=> 0,
				"role_tickets"			=> 0,
				"role_knowledgebase"	=> 0,
				"role_reports"			=> 0,
				"role_assign_projects"	=> 'no',
				"role_assign_leads"		=> 'no',
				"role_assign_tasks"		=> 'no',
				"role_tasks_scope"		=> 'own',
				"role_projects_scope"	=> 'own',
				"role_leads_scope"		=> 'own',
				"role_expenses_scope"	=> 'own',
				"role_timesheets_scope"	=> 'own',
				"role_type"				=> 'team',
			);
			$this->Roles_model->add_role_in_role_table($data_role);


			if ($result == TRUE) {
				$Return['result'] = $this->lang->line('xin_role_success_added');
				$Return['roles'] = $this->input->post('role_resources');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and update info in database
	public function update()
	{
		if (!has_access('430.2')) {
			$Return['error'] = 'You do not have permission to perform this action.';
			$this->output($Return);
			exit;
		}
		if ($this->input->post('edit_type') != 'role') {
			$this->output($Return['error'] = $this->lang->line('xin_error_msg'));
			exit;
		}

		$id = $this->uri->segment(4);

		/* Define return | here result is used to return user data and error for error message */
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		/* Server side PHP input validation */
		if ($this->input->post('role_name') === '') {
			$Return['error'] = $this->lang->line('xin_role_error_role_name');
		} else if ($this->input->post('role_access') === '') {
			$Return['error'] = $this->lang->line('xin_role_error_access');
		}

		$role_resources = implode(',', $this->input->post('role_resources'));

		if ($Return['error'] != '') {
			$this->output($Return);
		}

		$data = array(
			'role_name' => $this->input->post('role_name'),
			'role_access' => $this->input->post('role_access'),
			'role_resources' => $role_resources,
		);

		$result = $this->Roles_model->update_record($data, $id);
		$data_role = array(
			'role_name' 		=> $this->input->post('role_name'),
		);

		$this->Roles_model->update_record_role_table($data_role, $id);

		if ($result == TRUE) {
			$Return['result'] = $this->lang->line('xin_role_success_updated');
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
		exit;
	}

	public function delete()
	{
		if (!has_access('430.3')) {
			$Return['error'] = 'You do not have permission to perform this action.';
			$this->output($Return);
			exit;
		}

		if ($this->input->post('is_ajax') == 2) {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$id = $this->uri->segment(4);
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$result = $this->Roles_model->delete_record($id);
			if (isset($id)) {
				$Return['result'] = $this->lang->line('xin_role_success_deleted');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}
}
