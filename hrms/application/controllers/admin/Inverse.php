<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inverse extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		//load the model
		$this->load->model("product_model");
		$this->load->model("Xin_model");
	}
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
		$system = $this->Xin_model->read_setting_info(1);
		if ($system[0]->module_awards != 'true') {
			redirect('admin/dashboard');
		}

		$data['title'] = $this->lang->line('xin_products') . ' | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = $this->lang->line('xin_products');
		$data['path_url'] = 'product';
		$data['get_suppliers'] = $this->product_model->get_supplier_name();

		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('14', $role_resources_ids)) {
			if (!empty($session)) {

				$data['subview'] = $this->load->view("admin/product/inverse", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
}
