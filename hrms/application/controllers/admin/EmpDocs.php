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

class EmpDocs extends MY_Controller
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
		$this->load->library("pagination");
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
		dd('hello');
	}
	public function bank_declaration_pdf()
	{
		// Load TCPDF
		$this->load->library('Pdf');

		// Example dynamic data — replace with real DB data
		$data = [
			'employee_name' => 'Avinash Kumar Singh',
			'father_name'   => 'Raj Karan Singh',
			'designation'   => 'Supervisor',
			'account_no'    => '37677301958',
			'ifsc'          => 'SBIN0002991',
			'bank_name'     => 'State Bank of India',
			'branch'        => 'Jharsuguda'
		];

		$html = $this->load->view('admin/employees/bank_declaration_template', $data, TRUE);

		// Create A4 Page PDF
		$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

		$pdf->SetCreator('HRMS');
		$pdf->SetAuthor('HRMS System');
		$pdf->SetTitle('Bank Declaration');
		$pdf->SetMargins(10, 10, 10);
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);
		$pdf->AddPage();

		// Clean buffer
		@ob_end_clean();

		// Write HTML to PDF
		$pdf->writeHTML($html, true, false, true, false, '');

		// Output
		$pdf->Output('bank_declaration.pdf', 'I');
	}


	public function download_id()
	{
		$role_resources_ids = $this->Xin_model->user_role_resource();
		$user_id = $this->uri->segment(4);

		if (!in_array('421', $role_resources_ids)) {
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

		if (ob_get_contents()) ob_end_clean();

		$file_name = strtolower(str_replace(' ', '_', ($user->first_name ?? 'emp') . '_' . ($user->last_name ?? 'id')) . '_id_card.pdf');
		$pdf->Output($file_name, 'I'); // 'I' for inline display, 'D' for download
		exit; // Stop script execution
	}
}
