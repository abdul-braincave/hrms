<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Vehicle extends CI_Controller
{
	function __construct()
	{
		
		parent::__construct();
		$this->load->database();
		$this->load->model('vms/vehicle_model', 'vehicle_model');
		$this->load->model('vms/incomexpense_model', 'incomexpense_model');
		$this->load->model('vms/geofence_model', 'geofence_model');
		$this->load->helper(array('form', 'url', 'string'));
		$this->load->library('form_validation');
		$this->load->library('session');
		
		$this->load->model("Roles_model");
		$this->load->model("Xin_model");

		// $session = $this->session->userdata('username');

		// if (empty($session)) {
		// 	redirect(str_replace('/hrms', '', base_url() . 'login'));
		// }
	}
	public function index()
	{
		$data['vehiclelist'] = $this->vehicle_model->getall_vehicle();
		// $this->template->template_render('vms/vehicle_management',$data);
		$data['title'] = $this->lang->line('xin_role_urole') . ' | ' . $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['breadcrumbs'] = $this->lang->line('xin_role_urole');
		$data['path_url'] = 'roles';
		$user = $this->Xin_model->read_employee_info($session['user_id']);
		if ($user[0]->user_role_id == 1) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("vms/vehicle_management", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	public function addvehicle()
	{
		$data['v_group'] = $this->vehicle_model->get_vehiclegroup();
		$this->template->template_render('vms/vehicle_add', $data);
	}
	public function insertvehicle()
	{

		$this->form_validation->set_rules('v_registration_no', 'Registration Number', 'required|trim|is_unique[vehicles.v_registration_no]');
		$this->form_validation->set_message('is_unique', '%s is already exist');
		$this->form_validation->set_rules('v_model', 'Model', 'required|trim');
		$this->form_validation->set_rules('v_chassis_no', 'Chassis No', 'required|trim');
		$this->form_validation->set_rules('v_engine_no', 'Engine No', 'required|trim');
		$this->form_validation->set_rules('v_manufactured_by', 'Manufactured By', 'required|trim');
		$this->form_validation->set_rules('v_type', 'Vehicle Type', 'required|trim');
		$this->form_validation->set_rules('v_color', 'Vehicle Color', 'required|trim');
		$testxss = xssclean($_POST);

		if ($this->form_validation->run() == TRUE && $testxss) {
			$response = $this->vehicle_model->add_vehicle($this->input->post());

			if ($response) {
				$this->session->set_flashdata('successmessage', 'New vehicle added successfully..');
				redirect('vms/vehicle');
			}
		} else {
			$errormsg = validation_errors();
			if (!$testxs) {
				$errormsg = 'Error! Your input are not allowed.Please try again';
			}
			$this->session->set_flashdata('warningmessage', $errormsg);
			redirect('vms/vehicle/addvehicle');
		}
	}
	public function editvehicle()
	{
		$v_id = $this->uri->segment(4);
		$data['v_group'] = $this->vehicle_model->get_vehiclegroup();
		$data['vehicledetails'] = $this->vehicle_model->get_vehicledetails($v_id);
		$this->template->template_render('vms/vehicle_add', $data);
	}

	public function updatevehicle()
	{
		$testxss = xssclean($_POST);
		if ($testxss) {
			$response = $this->vehicle_model->edit_vehicle($this->input->post());
			if ($response) {
				$this->session->set_flashdata('successmessage', 'Vehicle updated successfully..');
				redirect('vms/vehicle');
			} else {
				$this->session->set_flashdata('warningmessage', 'Something went wrong..Try again');
				redirect('vms/vehicle');
			}
		} else {
			$this->session->set_flashdata('warningmessage', 'Error! Your input are not allowed.Please try again');
			redirect('vms/vehicle');
		}
	}
	public function viewvehicle()
	{
		$v_id = $this->uri->segment(4);
		$vehicledetails = $this->vehicle_model->get_vehicledetails($v_id);
		$bookings = $this->vehicle_model->getall_bookings($v_id);
		$vgeofence = $this->geofence_model->getvechicle_geofence($v_id);
		$vincomexpense = $this->incomexpense_model->getvechicle_incomexpense($v_id);
		$geofence_events = $this->geofence_model->countvehiclengeofence_events($v_id);
		if (isset($vehicledetails[0]['v_id'])) {
			$data['vehicledetails'] = $vehicledetails[0];
			$data['bookings'] = $bookings;
			$data['vechicle_geofence'] = $vgeofence;
			$data['vechicle_incomexpense'] = $vincomexpense;
			$data['geofence_events'] = $geofence_events;
			$this->template->template_render('vms/vehicle_view', $data);
		} else {
			$this->template->template_render('vms/pagenotfound');
		}
	}
	public function vehiclegroup()
	{
		$data['vehiclegroup'] = $this->vehicle_model->get_vehiclegroup();
		$this->template->template_render('vms/vehicle_group', $data);
	}
	public function vehiclegroup_delete()
	{
		$gr_id = $this->uri->segment(4);
		$returndata = $this->vehicle_model->vehiclegroup_delete($gr_id);
		if ($returndata) {
			$this->session->set_flashdata('successmessage', 'Group deleted successfully..');
			redirect('vms/vehicle/vehiclegroup');
		} else {
			$this->session->set_flashdata('warningmessage', 'Error..! Some vechicle are mapped with this group. Please remove from vechicle management');
			redirect('vms/vehicle/vehiclegroup');
		}
	}
	public function addgroup()
	{
		$response = $this->db->insert('vehicle_group', $this->input->post());
		if ($response) {
			$this->session->set_flashdata('successmessage', 'Group added successfully..');
			redirect('vms/vehicle/vehiclegroup');
		} else {
			$this->session->set_flashdata('warningmessage', 'Something went wrong..Try again');
			redirect('vms/vehicle/vehiclegroup');
		}
	}
}
