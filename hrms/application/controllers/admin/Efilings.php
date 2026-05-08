<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Efilings extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->library('Pdf');
		$this->load->model("Payroll_model");
		$this->load->model("Xin_model");
		$this->load->model("Employees_model");
		$this->load->model("Designation_model");
		$this->load->model("Department_model");
		$this->load->model("Location_model");
		$this->load->model("Timesheet_model");
		$this->load->model("Overtime_request_model");
		$this->load->model("Company_model");
		$this->load->model("Finance_model");
		$this->load->model("Cpf_options_model");
		$this->load->model("Cpf_percentage_model");
		$this->load->model("Cpf_payslip_model");
		$this->load->model("Contribution_fund_model");
		$this->load->model("Efilings_model");
		$this->load->helper('string');
		$this->load->helper('file');
	}

	public function output($Return = array())
	{
		/*Set response header*/
		header("Access-Control-Allow-Origin: *");
		header("Content-Type: application/json; charset=UTF-8");
		/*Final JSON response*/
		exit(json_encode($Return));
	}

	// E-filing detail page open 
	public function employerdetails()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = ' E-filing Details';
		$data['breadcrumbs'] = 'E-filing Details';
		$data['path_url'] = 'efiling_employer_details';
		$data['efiling'] = $this->Efilings_model->getEFilingDetails();
		$data['id_type'] = $this->Efilings_model->getPersonIDType();
		$data['companies'] = $this->Company_model->get_companies()->result();
		$role_resources_ids = $this->Xin_model->user_role_resource();
		// dd($data);
		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/details", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	public function get_efiling_details()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$company_id = $this->input->get('company_id');
		$efiling = $this->Efilings_model->getEFilingDetailsByCompany($company_id);
		echo json_encode($efiling);
		exit();
	}
	// update e-filing details
	public function efiling_details()
	{
		// echo '<pre>'; print_r($this->input->post()); die;('');
		if ($this->input->post('type') == 'efiling_details') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('csn') === '') {
				$Return['error'] = 'CPF submission number is required';
			} elseif ($this->input->post('idtype') === '') {
				$Return['error'] = 'Organisation ID Type is required';
			} elseif ($this->input->post('idno') === '') {
				$Return['error'] = 'Organisation ID Number is required';
			} elseif ($this->input->post('authorisedname') === '') {
				$Return['error'] = 'Authorised Person Name is required';
			// } elseif ($this->input->post('authoriseddesignation') === '') {
				// $Return['error'] = 'Authorised Person Designation is required';
			// } elseif ($this->input->post('authorisedemail') === '') {
				// $Return['error'] = 'Authorised Person Email is required';
			// } elseif ($this->input->post('aurthorisedidtype') === '') {
				// $Return['error'] = 'Authorised Person ID Type is required';
			// } elseif ($this->input->post('authorisedidno') === '') {
				// $Return['error'] = 'Authorised Person ID Number is required';
			} elseif ($this->input->post('tan_no') === '') {
				$Return['error'] = 'TAN. number is required';
			} elseif ($this->input->post('pf_no') === '') {
				$Return['error'] = 'PF. number is required';
			} elseif ($this->input->post('esic_no') === '') {
				$Return['error'] = 'ESIC. number is required';
			} elseif ($this->input->post('pt_no') === '') {
				$Return['error'] = 'PT. number is required';
			} elseif ($this->input->post('company_id') === '') {
				$Return['error'] = 'select Company ';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$data = $this->input->post();
			$result = $this->Efilings_model->updateEFilingDetails($data);
			if ($result == TRUE) {
				$Return['result'] = 'Employer Filing Details updated successfully!';
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	/*
	======
	PF E-Filing Section
	======
	*/
	// pf veiw open 
	public function pf()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$year_a = '';
		if ($this->input->get('month_year')) {
			$year_a = $this->input->get('month_year');
		} else {
			$year_a = '';
		}
		$data['year_a'] = $year_a;
		$data['title'] = 'PF Submission';
		$data['breadcrumbs'] = 'PF Submission';
		$data['path_url'] = 'pf_submission';
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/pf", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	// return pf view data
	function pf_submission_list()
	{
		$session = $this->session->userdata('username');
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$role_resources_ids = $this->Xin_model->user_role_resource();
		$system = $this->Xin_model->read_setting_info(1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		$pf_submission = $this->Efilings_model->getPFSubmissions($this->input->get("month_year"));

		$data = array();

		foreach ($pf_submission->result() as $cs) {
			$file_url = base_url() . 'admin/efilings/download_pf_report?month_year=' . $cs->month_year . '&company_id=' . $cs->company_id;

			$action =
				'
					<span data-toggle="tooltip" data-placement="top" aria-label="View" data-bs-original-title="View">
						<button type="button" class="btn icon-btn btn-xs btn-outline-secondary waves-effect waves-light view-open" data-company_id="' . $cs->company_id . '" data-month_year="' . $cs->month_year . '" >
							<span class="fa fa-eye"></span>
						</button>
					</span>
				
					<span data-toggle="tooltip" data-placement="right" title="" data-original-title="Download">
							<a href="' . $file_url . '" download>
								<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light">
									<span class="fa fa-download"></span>
								</button>
							</a>		
					</span>
				';
			$data[] = array(
				$action,
				$cs->company_name,
				$cs->month_year,
				$cs->total_employee_contribution,
				$cs->total_employer_contribution,
				$cs->grand_total,
				Date('F j Y H:i:a', strtotime($cs->created_at))
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $pf_submission->num_rows(),
			"recordsFiltered" => $pf_submission->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	// generate pf report view open 
	public function generate_pf_report()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = 'PF Submission';
		$data['breadcrumbs'] = 'PF Submission';
		if ($this->Efilings_model->isPfGenerated($this->input->get('month_year'), $this->input->get('company_id'))) {
			return redirect('admin/efilings/pf');
		}
		$data['payslip_data'] = $this->Efilings_model->get_payslips_by_month_year($this->input->get('month_year'), $this->input->get('company_id'), 7)->result();
		// echo '<pre>';
		// print_r($data['payslip_data']);
		// die('');
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/generate_pf", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	// generate pf reort data store
	public function generate_pf_efiling()
	{
		// xin_pf_submission_employee 
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$postData = $this->input->post();

		if (isset($postData['company_id']) && isset($postData['salary_month']) && isset($postData['total_employee_pf']) && isset($postData['total_employer_pf'])) {

			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			// Main PF Submission Data
			$data = array(
				'company_id'              => $postData['company_id'],
				'month_year'              => $postData['salary_month'],
				'employee_contribution'   => $postData['total_employee_pf'],
				'employer_contribution'   => $postData['total_employer_pf'],
				'salary'                  => '0',
				'pf_file'                 => '',
			);

			// Employee-wise data
			$employeeData = $postData['employee_data'] ?? [];

			$result = $this->Efilings_model->generate_pf_efiling($data, $employeeData);

			if ($result) {
				$Return['result'] = 'PF E-Filing Generated Successfully.';
			} else {
				$Return['error'] = 'Error in PF E-Filing Generation.';
			}
		}

		return redirect('admin/efilings/pf');
	}
	// pf report detail view open
	public function view_pf_report()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		if ($this->input->get('month_year')) {
			$year_a = $this->input->get('month_year');
		} else {
			// return redirect('admin/efilings/pf');
		}
		if ($this->input->get('company_id')) {
			$company_id = $this->input->get('company_id');
		} else {
			// return redirect('admin/efilings/pf');
		}
		$data['year_a'] = $year_a;
		$data['company_id'] = $company_id;
		$data['title'] = 'PF Report';
		$data['breadcrumbs'] = 'PF Report';
		// $data['path_url'] = 'pf_submission';
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/view_pf_report", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	// pf report detail view data
	function view_pf_report_data()
	{
		$session = $this->session->userdata('username');
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$role_resources_ids = $this->Xin_model->user_role_resource();
		$system = $this->Xin_model->read_setting_info(1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		if (!$this->input->get("month_year")) {
			return false;
		}
		if (!$this->input->get("company_id")) {
			return false;
		}
		$pf_submission = $this->Efilings_model->getPFSubmissionsByEmployee($this->input->get("month_year"), $this->input->get("company_id"));
		$data = array();
		$total_employee = 0;
		$total_employer = 0;
		$total = 0;
		foreach ($pf_submission->result() as $cs) {

			$data[] = array(
				$cs->first_name . ' ' . $cs->last_name,
				$cs->uaz,
				$cs->employee_contribution . '(' . $cs->employee_rate . '%)',
				$cs->employer_contribution . '(' . $cs->employer_rate . '%)',
				$cs->employee_contribution + $cs->employer_contribution,
				Date('F j Y H:i:a', strtotime($cs->created_at))
			);
			$total_employee += $cs->employee_contribution;
			$total_employer += $cs->employer_contribution;
			$total += $cs->employee_contribution + $cs->employer_contribution;
		}


		$companyData = array();
		$companyData['company_name'] = $cs->company_name;
		$companyData['company_email'] = $cs->company_email;
		$companyData['company_pf_no'] = $cs->company_pf_no;
		$companyData['total_employee'] = $total_employee;
		$companyData['total_employer'] = $total_employer;
		$companyData['total'] = $total;

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $pf_submission->num_rows(),
			"recordsFiltered" => $pf_submission->num_rows(),
			"data" => $data,
			"companyData" => $companyData
		);
		echo json_encode($output);
		exit();
	}
	function ispfGenerated()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$company_id = $this->input->get('company_id');
		$month_year = $this->input->get('month_year');
		$efiling = $this->Efilings_model->isPfGenerated($month_year, $company_id);
		echo json_encode($efiling);
		exit();
	}
	// download pf report
	public function download_pf_report()
	{
		$month_year = $this->input->get('month_year');
		$company_id = $this->input->get('company_id');

		if (empty($month_year) || empty($company_id)) {
			die("Error: Month/Year and Company ID are required.");
		}

		$company = $this->Company_model->read_company_information($company_id);
		$pf_report_data = $this->Efilings_model->getPfReportData($month_year, $company_id)->result();
		// echo '<pre>'; print_r($pf_report_data); die;
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		$pdf->SetCreator('HRSALE');
		$pdf->SetAuthor('HRSALE');
		$pdf->SetTitle('PF Report - ' . ($company[0]->name ?? 'N/A') . ' - ' . $month_year);
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(true);
		$pdf->SetMargins(10, 0, 10);
		$pdf->SetAutoPageBreak(TRUE, 15);
		$pdf->AddPage();
		$pdf->SetFont('helvetica', '', 9);

		$total_employee_contribution = 0;
		$total_employer_contribution = 0;
		$grand_total = 0;

		$html = '
        <style>
            body {
                font-family: helvetica, sans-serif;
            }
            .report-header {
                text-align: center;
                margin-bottom: 20px;
            }
            .report-header h1 {
                font-size: 16px;
                font-weight: bold;
                margin: 0;
            }
            .report-header p {
                font-size: 11px;
                margin: 0;
                color: #333;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 9px;
            }
            th {
                background-color: #f2f2f2;
                font-weight: bold;
                text-align: center;
                border: 1px solid #ddd;
                padding: 6px;
            }
            td {
                border: 1px solid #ddd;
                padding: 6px;
                text-align: left;
            }
            .text-right {
                text-align: right;
            }
            .total-row td {
                font-weight: bold;
                background-color: #f2f2f2;
            }
        </style>

        <div class="report-header">
            <h1>Provident Fund (PF) Submission Report</h1>
            <p><strong>Company:</strong> ' . ($company[0]->name ?? 'N/A') . '</p>
            <p><strong>Month :</strong> ' . $month_year . ' <strong> Register PF No. :</strong> ' . $pf_report_data[0]->company_pf_no . '</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee Name</th>
                    <th>UAN No.</th>
                    <th>Employee Contribution</th>
                    <th>Employer Contribution</th>
                    <th>Total Contribution</th>
                </tr>
            </thead>
            <tbody>';

		$row_number = 1;
		foreach ($pf_report_data as $row) {
			$html .= '
                <tr>
                    <td style="text-align: center;">' . $row_number++ . '</td>
                    <td>' . $row->employee_name . '</td>
                    <td>' . $row->employee_pf_no . '</td>
                    <td class="text-right">' . number_format($row->employee_contribution, 2) . '</td>
                    <td class="text-right">' . number_format($row->employer_contribution, 2) . '</td>
                    <td class="text-right">' . number_format($row->total_contribution, 2) . '</td>
                </tr>';

			$total_employee_contribution += $row->employee_contribution;
			$total_employer_contribution += $row->employer_contribution;
			$grand_total += $row->total_contribution;
		}

		$html .= '
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                    <td class="text-right">' . number_format($total_employee_contribution, 2) . '</td>
                    <td class="text-right">' . number_format($total_employer_contribution, 2) . '</td>
                    <td class="text-right">' . number_format($grand_total, 2) . '</td>
                </tr>
            </tfoot>
        </table>';

		$pdf->writeHTML($html, true, false, true, false, '');

		$safe_company_name = preg_replace('/[^a-zA-Z0-9-]/', '_', $company[0]->name ?? 'Company');
		$file_name = 'PF_Report_' . $safe_company_name . '_' . $month_year . '.pdf';

		ob_start();
		$pdf->Output($file_name, 'I');
		ob_end_flush();
	}
	/*
	======
	ESIC E-Filing Section
	======
	*/
	public function esic()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$year_a = '';
		if ($this->input->get('month_year')) {
			$year_a = $this->input->get('month_year');
		} else {
			$year_a = '';
		}
		$data['year_a'] = $year_a;
		$data['title'] = 'ESIC Submission';
		$data['breadcrumbs'] = 'ESIC Submission';
		$data['path_url'] = 'esic_submission';
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/esic", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	// return esic view data
	function esic_submission_list()
	{
		$session = $this->session->userdata('username');
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$role_resources_ids = $this->Xin_model->user_role_resource();
		$system = $this->Xin_model->read_setting_info(1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		$esic_submission = $this->Efilings_model->getesicSubmissions($this->input->get("month_year"));

		$data = array();

		foreach ($esic_submission->result() as $cs) {
			$file_url = base_url() . 'admin/efilings/download_esic_report?month_year=' . $cs->month_year . '&company_id=' . $cs->company_id;

			$action =
				'
					<span data-toggle="tooltip" data-placement="top" aria-label="View" data-bs-original-title="View">
						<button type="button" class="btn icon-btn btn-xs btn-outline-secondary waves-effect waves-light view-open" data-company_id="' . $cs->company_id . '" data-month_year="' . $cs->month_year . '" >
							<span class="fa fa-eye"></span>
						</button>
					</span>
				
					<span data-toggle="tooltip" data-placement="right" title="" data-original-title="Download">
							<a href="' . $file_url . '" download>
								<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light">
									<span class="fa fa-download"></span>
								</button>
							</a>		
					</span>
				';
			$data[] = array(
				$action,
				$cs->company_name,
				$cs->month_year,
				$cs->total_employee_contribution,
				$cs->total_employer_contribution,
				$cs->grand_total,
				Date('F j Y H:i:a', strtotime($cs->created_at))
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $esic_submission->num_rows(),
			"recordsFiltered" => $esic_submission->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	// generate esic report view open 
	public function generate_esic_report()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = 'ESIC Submission';
		$data['breadcrumbs'] = 'ESIC Submission';
		if ($this->Efilings_model->isesicGenerated($this->input->get('month_year'), $this->input->get('company_id'))) {
			return redirect('admin/efilings/esic');
		}
		$data['payslip_data'] = $this->Efilings_model->get_payslips_by_month_year($this->input->get('month_year'), $this->input->get('company_id'), 5)->result();
		// echo '<pre>';
		// print_r($data['payslip_data']);
		// die('');
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/generate_esic", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	// generate esic reort data store
	public function generate_esic_efiling()
	{
		// xin_esic_submission_employee 
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$postData = $this->input->post();
		if (isset($postData['company_id']) && isset($postData['salary_month']) && isset($postData['total_employee_esic']) && isset($postData['total_employer_esic'])) {

			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			// Main esic Submission Data
			$data = array(
				'company_id'              => $postData['company_id'],
				'month_year'              => $postData['salary_month'],
				'employee_contribution'   => $postData['total_employee_esic'],
				'employer_contribution'   => $postData['total_employer_esic'],
				'salary'                  => '0',
				'esic_file'                 => '',
			);

			// Employee-wise data
			$employeeData = $postData['employee_data'] ?? [];

			$result = $this->Efilings_model->generate_esic_efiling($data, $employeeData);

			if ($result) {
				$Return['result'] = 'ESIC E-Filing Generated Successfully.';
			} else {
				$Return['error'] = 'Error in esic E-Filing Generation.';
			}
		}

		return redirect('admin/efilings/esic');
	}
	// esic report detail view open
	public function view_esic_report()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		if ($this->input->get('month_year')) {
			$year_a = $this->input->get('month_year');
		} else {
			// return redirect('admin/efilings/esic');
		}
		if ($this->input->get('company_id')) {
			$company_id = $this->input->get('company_id');
		} else {
			// return redirect('admin/efilings/esic');
		}
		$data['year_a'] = $year_a;
		$data['company_id'] = $company_id;
		$data['title'] = 'ESIC Report';
		$data['breadcrumbs'] = 'ESIC Report';
		// $data['path_url'] = 'esic_submission';
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/view_esic_report", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	// esic report detail view data
	function view_esic_report_data()
	{
		$session = $this->session->userdata('username');
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$role_resources_ids = $this->Xin_model->user_role_resource();
		$system = $this->Xin_model->read_setting_info(1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		if (!$this->input->get("month_year")) {
			return false;
		}
		if (!$this->input->get("company_id")) {
			return false;
		}
		$esic_submission = $this->Efilings_model->getesicSubmissionsByEmployee($this->input->get("month_year"), $this->input->get("company_id"));
		$data = array();
		$total_employee = 0;
		$total_employer = 0;
		$total = 0;
		foreach ($esic_submission->result() as $cs) {

			$data[] = array(
				$cs->first_name . ' ' . $cs->last_name,
				$cs->uaz,
				$cs->employee_contribution . '(' . $cs->employee_rate . '%)',
				$cs->employer_contribution . '(' . $cs->employer_rate . '%)',
				$cs->employee_contribution + $cs->employer_contribution,
				Date('F j Y H:i:a', strtotime($cs->created_at))
			);
			$total_employee += $cs->employee_contribution;
			$total_employer += $cs->employer_contribution;
			$total += $cs->employee_contribution + $cs->employer_contribution;
		}


		$companyData = array();
		$companyData['company_name'] = $cs->company_name;
		$companyData['company_email'] = $cs->company_email;
		$companyData['company_esic_no'] = $cs->company_esic_no;
		$companyData['total_employee'] = $total_employee;
		$companyData['total_employer'] = $total_employer;
		$companyData['total'] = $total;

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $esic_submission->num_rows(),
			"recordsFiltered" => $esic_submission->num_rows(),
			"data" => $data,
			"companyData" => $companyData
		);
		echo json_encode($output);
		exit();
	}
	function isesicGenerated()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$company_id = $this->input->get('company_id');
		$month_year = $this->input->get('month_year');
		$efiling = $this->Efilings_model->isesicGenerated($month_year, $company_id);
		echo json_encode($efiling);
		exit();
	}
	public function download_esic_report()
	{
		$month_year = $this->input->get('month_year');
		$company_id = $this->input->get('company_id');

		if (empty($month_year) || empty($company_id)) {
			die("Error: Month/Year and Company ID are required.");
		}

		$company = $this->Company_model->read_company_information($company_id);
		$esic_report_data = $this->Efilings_model->getEsicReportData($month_year, $company_id)->result();
		// echo '<pre>'; print_r($pf_report_data); die;
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		$pdf->SetCreator('HRSALE');
		$pdf->SetAuthor('HRSALE');
		$pdf->SetTitle('ESIC Report - ' . ($company[0]->name ?? 'N/A') . ' - ' . $month_year);
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(true);
		$pdf->SetMargins(10, 0, 10);
		$pdf->SetAutoPageBreak(TRUE, 15);
		$pdf->AddPage();
		$pdf->SetFont('helvetica', '', 9);

		$total_employee_contribution = 0;
		$total_employer_contribution = 0;
		$grand_total = 0;

		$html = '
        <style>
            body {
                font-family: helvetica, sans-serif;
            }
            .report-header {
                text-align: center;
                margin-bottom: 20px;
            }
            .report-header h1 {
                font-size: 16px;
                font-weight: bold;
                margin: 0;
            }
            .report-header p {
                font-size: 11px;
                margin: 0;
                color: #333;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 9px;
            }
            th {
                background-color: #f2f2f2;
                font-weight: bold;
                text-align: center;
                border: 1px solid #ddd;
                padding: 6px;
            }
            td {
                border: 1px solid #ddd;
                padding: 6px;
                text-align: left;
            }
            .text-right {
                text-align: right;
            }
            .total-row td {
                font-weight: bold;
                background-color: #f2f2f2;
            }
        </style>

        <div class="report-header">
            <h1>ESIC Submission Report</h1>
            <p><strong>Company:</strong> ' . ($company[0]->name ?? 'N/A') . '</p>
            <p><strong>Month :</strong> ' . $month_year . ' <strong> Register ESIC No. :</strong> ' . $esic_report_data[0]->company_esic_no . '</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee Name</th>
                    <th>UAN No.</th>
                    <th>Employee Contribution</th>
                    <th>Employer Contribution</th>
                    <th>Total Contribution</th>
                </tr>
            </thead>
            <tbody>';

		$row_number = 1;
		foreach ($esic_report_data as $row) {
			$html .= '
                <tr>
                    <td style="text-align: center;">' . $row_number++ . '</td>
                    <td>' . $row->employee_name . '</td>
                    <td>' . $row->employee_esic_no . '</td>
                    <td class="text-right">' . number_format($row->employee_contribution, 2) . '</td>
                    <td class="text-right">' . number_format($row->employer_contribution, 2) . '</td>
                    <td class="text-right">' . number_format($row->total_contribution, 2) . '</td>
                </tr>';

			$total_employee_contribution += $row->employee_contribution;
			$total_employer_contribution += $row->employer_contribution;
			$grand_total += $row->total_contribution;
		}

		$html .= '
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                    <td class="text-right">' . number_format($total_employee_contribution, 2) . '</td>
                    <td class="text-right">' . number_format($total_employer_contribution, 2) . '</td>
                    <td class="text-right">' . number_format($grand_total, 2) . '</td>
                </tr>
            </tfoot>
        </table>';

		$pdf->writeHTML($html, true, false, true, false, '');

		$safe_company_name = preg_replace('/[^a-zA-Z0-9-]/', '_', $company[0]->name ?? 'Company');
		$file_name = 'ESIC_Report_' . $safe_company_name . '_' . $month_year . '.pdf';

		ob_start();
		$pdf->Output($file_name, 'I');
		ob_end_flush();
	}
	/* 
	=========
	TDS E-filing Section 
	=========
	*/

	public function tds()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$year_a = '';
		if ($this->input->get('month_year')) {
			$year_a = $this->input->get('month_year');
		} else {
			$year_a = '';
		}
		$data['year_a'] = $year_a;
		$data['title'] = 'TDS Submission';
		$data['breadcrumbs'] = 'TDS Submission';
		$data['path_url'] = 'tds_submission';
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/tds", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	// return tds view data
	function tds_submission_list()
	{
		$session = $this->session->userdata('username');
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$role_resources_ids = $this->Xin_model->user_role_resource();
		$system = $this->Xin_model->read_setting_info(1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		$tds_submission = $this->Efilings_model->gettdsSubmissions($this->input->get("month_year"));

		$data = array();

		foreach ($tds_submission->result() as $cs) {
			$file_url = base_url() . 'admin/efilings/download_tds_report?month_year=' . $cs->month_year . '&company_id=' . $cs->company_id;

			$action =
				'
					<span data-toggle="tooltip" data-placement="top" aria-label="View" data-bs-original-title="View">
						<button type="button" class="btn icon-btn btn-xs btn-outline-secondary waves-effect waves-light view-open" data-company_id="' . $cs->company_id . '" data-month_year="' . $cs->month_year . '" >
							<span class="fa fa-eye"></span>
						</button>
					</span>
				
					<span data-toggle="tooltip" data-placement="right" title="" data-original-title="Download">
							<a href="' . $file_url . '" download>
								<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light">
									<span class="fa fa-download"></span>
								</button>
							</a>		
					</span>
				';
			$data[] = array(
				$action,
				$cs->company_name,
				$cs->month_year,
				$cs->deduction,
				Date('F j Y H:i:a', strtotime($cs->created_at))
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $tds_submission->num_rows(),
			"recordsFiltered" => $tds_submission->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	// generate tds report view open 
	public function generate_tds_report()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = 'TDS Submission';
		$data['breadcrumbs'] = 'TDS Submission';
		if ($this->Efilings_model->istdsGenerated($this->input->get('month_year'), $this->input->get('company_id'))) {
			return redirect('admin/efilings/tds');
		}
		$data['payslip_data'] = $this->Efilings_model->get_payslips_by_month_year($this->input->get('month_year'), $this->input->get('company_id'), 6)->result();
		// echo '<pre>';
		// print_r($data['payslip_data']);
		// die('');
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/generate_tds", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	// generate tds reort data store
	public function generate_tds_efiling()
	{
		// xin_tds_submission_employee 
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$postData = $this->input->post();
		if (isset($postData['company_id']) && isset($postData['salary_month']) && isset($postData['total_tds'])) {

			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			// Main tds Submission Data
			$data = array(
				'company_id'              => $postData['company_id'],
				'month_year'              => $postData['salary_month'],
				'deduction'               => $postData['total_tds'],
				'salary'                  => '0',
				'tds_file'                 => '',
			);

			// Employee-wise data
			$employeeData = $postData['employee_data'] ?? [];

			$result = $this->Efilings_model->generate_tds_efiling($data, $employeeData);

			if ($result) {
				$Return['result'] = 'TDS E-Filing Generated Successfully.';
			} else {
				$Return['error'] = 'Error in TDS E-Filing Generation.';
			}
		}

		return redirect('admin/efilings/tds');
	}
	// tds report detail view open
	public function view_tds_report()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		if ($this->input->get('month_year')) {
			$year_a = $this->input->get('month_year');
		} else {
			// return redirect('admin/efilings/tds');
		}
		if ($this->input->get('company_id')) {
			$company_id = $this->input->get('company_id');
		} else {
			// return redirect('admin/efilings/tds');
		}
		$data['year_a'] = $year_a;
		$data['company_id'] = $company_id;
		$data['title'] = 'TDS Report';
		$data['breadcrumbs'] = 'TDS Report';
		// $data['path_url'] = 'tds_submission';
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/view_tds_report", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	// tds report detail view data
	function view_tds_report_data()
	{
		$session = $this->session->userdata('username');
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$role_resources_ids = $this->Xin_model->user_role_resource();
		$system = $this->Xin_model->read_setting_info(1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		if (!$this->input->get("month_year")) {
			return false;
		}
		if (!$this->input->get("company_id")) {
			return false;
		}
		$tds_submission = $this->Efilings_model->gettdsSubmissionsByEmployee($this->input->get("month_year"), $this->input->get("company_id"));
		$data = array();

		$total = 0;
		foreach ($tds_submission->result() as $cs) {

			$data[] = array(
				$cs->first_name . ' ' . $cs->last_name,
				$cs->deduction_amount . '(' . $cs->deduction_rate . '%)',
				Date('F j Y H:i:a', strtotime($cs->created_at))
			);
			$total += $cs->deduction_amount;
		}


		$companyData = array();
		$companyData['company_name'] = $cs->company_name;
		$companyData['company_email'] = $cs->company_email;
		$companyData['company_tds_no'] = $cs->company_tds_no;
		$companyData['total'] = $total;

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $tds_submission->num_rows(),
			"recordsFiltered" => $tds_submission->num_rows(),
			"data" => $data,
			"companyData" => $companyData
		);
		echo json_encode($output);
		exit();
	}
	function istdsGenerated()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$company_id = $this->input->get('company_id');
		$month_year = $this->input->get('month_year');
		$efiling = $this->Efilings_model->istdsGenerated($month_year, $company_id);
		echo json_encode($efiling);
		exit();
	}
	public function download_tds_report()
	{
		$month_year = $this->input->get('month_year');
		$company_id = $this->input->get('company_id');

		if (empty($month_year) || empty($company_id)) {
			die("Error: Month/Year and Company ID are required.");
		}

		$company = $this->Company_model->read_company_information($company_id);
		$tds_report_data = $this->Efilings_model->getTdsReportData($month_year, $company_id)->result();
		// echo '<pre>'; print_r($pf_report_data); die;
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		$pdf->SetCreator('HRSALE');
		$pdf->SetAuthor('HRSALE');
		$pdf->SetTitle('TDS Report - ' . ($company[0]->name ?? 'N/A') . ' - ' . $month_year);
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(true);
		$pdf->SetMargins(10, 0, 10);
		$pdf->SetAutoPageBreak(TRUE, 15);
		$pdf->AddPage();
		$pdf->SetFont('helvetica', '', 9);

		$grand_total = 0;

		$html = '
        <style>
            body {
                font-family: helvetica, sans-serif;
            }
            .report-header {
                text-align: center;
                margin-bottom: 20px;
            }
            .report-header h1 {
                font-size: 16px;
                font-weight: bold;
                margin: 0;
            }
            .report-header p {
                font-size: 11px;
                margin: 0;
                color: #333;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 9px;
            }
            th {
                background-color: #f2f2f2;
                font-weight: bold;
                text-align: center;
                border: 1px solid #ddd;
                padding: 6px;
            }
            td {
                border: 1px solid #ddd;
                padding: 6px;
                text-align: left;
            }
            .text-right {
                text-align: right;
            }
            .total-row td {
                font-weight: bold;
                background-color: #f2f2f2;
            }
        </style>

        <div class="report-header">
            <h1>TDS Submission Report</h1>
            <p><strong>Company:</strong> ' . ($company[0]->name ?? 'N/A') . '</p>
            <p><strong>Month :</strong> ' . $month_year . ' <strong> Register TDS No. :</strong> ' . $tds_report_data[0]->company_tds_no . '</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:20mm;">#</th>
                    <th>Employee Name</th>
                    <th>Deduction Rate</th>
                    <th>Deduction Amount</th>
                </tr>
            </thead>
            <tbody>';

		$row_number = 1;
		foreach ($tds_report_data as $row) {
			$html .= '
                <tr>
                    <td style="text-align: center;width:20mm;">' . $row_number++ . '</td>
                    <td>' . $row->employee_name . '</td>
                    <td class="text-right">' . number_format($row->deduction_rate, 2) . '%</td>
                    <td class="text-right">' . number_format($row->deduction_amount, 2) . '</td>
                </tr>';

			$grand_total += $row->deduction_amount;
		}

		$html .= '
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                    <td class="text-right">' . number_format($grand_total, 2) . '</td>
                </tr>
            </tfoot>
        </table>';

		$pdf->writeHTML($html, true, false, true, false, '');

		$safe_company_name = preg_replace('/[^a-zA-Z0-9-]/', '_', $company[0]->name ?? 'Company');
		$file_name = 'TDS_Report_' . $safe_company_name . '_' . $month_year . '.pdf';

		ob_start();
		$pdf->Output($file_name, 'I');
		ob_end_flush();
	}
	/* 
	=========
	pt E-filing Section 
	=========
	*/

	public function pt()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$year_a = '';
		if ($this->input->get('month_year')) {
			$year_a = $this->input->get('month_year');
		} else {
			$year_a = '';
		}
		$data['year_a'] = $year_a;
		$data['title'] = 'PT Submission';
		$data['breadcrumbs'] = 'PT Submission';
		$data['path_url'] = 'pt_submission';
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/pt", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	// return pt view data
	function pt_submission_list()
	{
		$session = $this->session->userdata('username');
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$role_resources_ids = $this->Xin_model->user_role_resource();
		$system = $this->Xin_model->read_setting_info(1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		$pt_submission = $this->Efilings_model->getptSubmissions($this->input->get("month_year"));

		$data = array();

		foreach ($pt_submission->result() as $cs) {
			$file_url = base_url() . 'admin/efilings/download_pt_report?month_year=' . $cs->month_year . '&company_id=' . $cs->company_id;

			$action =
				'
					<span data-toggle="tooltip" data-placement="top" aria-label="View" data-bs-original-title="View">
						<button type="button" class="btn icon-btn btn-xs btn-outline-secondary waves-effect waves-light view-open" data-company_id="' . $cs->company_id . '" data-month_year="' . $cs->month_year . '" >
							<span class="fa fa-eye"></span>
						</button>
					</span>
				
					<span data-toggle="tooltip" data-placement="right" title="" data-original-title="Download">
							<a href="' . $file_url . '" download>
								<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light">
									<span class="fa fa-download"></span>
								</button>
							</a>		
					</span>
				';
			$data[] = array(
				$action,
				$cs->company_name,
				$cs->month_year,
				$cs->deduction,
				Date('F j Y H:i:a', strtotime($cs->created_at))
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $pt_submission->num_rows(),
			"recordsFiltered" => $pt_submission->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	// generate pt report view open 
	public function generate_pt_report()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = 'PT Submission';
		$data['breadcrumbs'] = 'PT Submission';
		if ($this->Efilings_model->isptGenerated($this->input->get('month_year'), $this->input->get('company_id'))) {
			return redirect('admin/efilings/pt');
		}
		$data['payslip_data'] = $this->Efilings_model->get_payslips_by_month_year($this->input->get('month_year'), $this->input->get('company_id'), 8)->result();
		// echo '<pre>';
		// print_r($data['payslip_data']);
		// die('');
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/generate_pt", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	// generate pt reort data store
	public function generate_pt_efiling()
	{
		// xin_pt_submission_employee 
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$postData = $this->input->post();
		// echo '<pre>';print_r($postData);die('');
		if (isset($postData['company_id']) && isset($postData['salary_month']) && isset($postData['total_pt'])) {

			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			// Main pt Submission Data
			$data = array(
				'company_id'              => $postData['company_id'],
				'month_year'              => $postData['salary_month'],
				'deduction'               => $postData['total_pt'],
				'salary'                  => '0',
				'pt_file'                 => '',
			);

			// Employee-wise data
			$employeeData = $postData['employee_data'] ?? [];

			$result = $this->Efilings_model->generate_pt_efiling($data, $employeeData);

			if ($result) {
				$Return['result'] = 'PT E-Filing Generated Successfully.';
			} else {
				$Return['error'] = 'Error in PT E-Filing Generation.';
			}
		}

		return redirect('admin/efilings/pt');
	}
	// pt report detail view open
	public function view_pt_report()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		if ($this->input->get('month_year')) {
			$year_a = $this->input->get('month_year');
		} else {
			// return redirect('admin/efilings/pt');
		}
		if ($this->input->get('company_id')) {
			$company_id = $this->input->get('company_id');
		} else {
			// return redirect('admin/efilings/pt');
		}
		$data['year_a'] = $year_a;
		$data['company_id'] = $company_id;
		$data['title'] = 'PT Report';
		$data['breadcrumbs'] = 'PT Report';
		// $data['path_url'] = 'pt_submission';
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/view_pt_report", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data);
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	// pt report detail view data
	function view_pt_report_data()
	{
		$session = $this->session->userdata('username');
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$role_resources_ids = $this->Xin_model->user_role_resource();
		$system = $this->Xin_model->read_setting_info(1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		if (!$this->input->get("month_year")) {
			return false;
		}
		if (!$this->input->get("company_id")) {
			return false;
		}
		$pt_submission = $this->Efilings_model->getptSubmissionsByEmployee($this->input->get("month_year"), $this->input->get("company_id"));
		$data = array();

		$total = 0;
		foreach ($pt_submission->result() as $cs) {

			$data[] = array(
				$cs->first_name . ' ' . $cs->last_name,
				$cs->deduction_amount,
				Date('F j Y H:i:a', strtotime($cs->created_at))
			);
			$total += $cs->deduction_amount;
		}


		$companyData = array();
		$companyData['company_name'] = $cs->company_name;
		$companyData['company_email'] = $cs->company_email;
		$companyData['company_pt_no'] = $cs->company_pt_no;
		$companyData['total'] = $total;

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $pt_submission->num_rows(),
			"recordsFiltered" => $pt_submission->num_rows(),
			"data" => $data,
			"companyData" => $companyData
		);
		echo json_encode($output);
		exit();
	}
	function isptGenerated()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$company_id = $this->input->get('company_id');
		$month_year = $this->input->get('month_year');
		$efiling = $this->Efilings_model->isptGenerated($month_year, $company_id);
		echo json_encode($efiling);
		exit();
	}
	public function download_pt_report()
	{
		$month_year = $this->input->get('month_year');
		$company_id = $this->input->get('company_id');

		if (empty($month_year) || empty($company_id)) {
			die("Error: Month/Year and Company ID are required.");
		}

		$company = $this->Company_model->read_company_information($company_id);
		$pt_report_data = $this->Efilings_model->getPTReportData($month_year, $company_id)->result();
		// echo '<pre>'; print_r($pt_report_data); die;
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		$pdf->SetCreator('HRSALE');
		$pdf->SetAuthor('HRSALE');
		$pdf->SetTitle('PT Report - ' . ($company[0]->name ?? 'N/A') . ' - ' . $month_year);
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(true);
		$pdf->SetMargins(10, 0, 10);
		$pdf->SetAutoPageBreak(TRUE, 15);
		$pdf->AddPage();
		$pdf->SetFont('helvetica', '', 9);

		$grand_total = 0;

		$html = '
        <style>
            body {
                font-family: helvetica, sans-serif;
            }
            .report-header {
                text-align: center;
                margin-bottom: 20px;
            }
            .report-header h1 {
                font-size: 16px;
                font-weight: bold;
                margin: 0;
            }
            .report-header p {
                font-size: 11px;
                margin: 0;
                color: #333;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 9px;
            }
            th {
                background-color: #f2f2f2;
                font-weight: bold;
                text-align: center;
                border: 1px solid #ddd;
                padding: 6px;
            }
            td {
                border: 1px solid #ddd;
                padding: 6px;
                text-align: left;
            }
            .text-right {
                text-align: right;
            }
            .total-row td {
                font-weight: bold;
                background-color: #f2f2f2;
            }
        </style>

        <div class="report-header">
            <h1>PT Submission Report</h1>
            <p><strong>Company:</strong> ' . ($company[0]->name ?? 'N/A') . '</p>
            <p><strong>Month :</strong> ' . $month_year . ' <strong> Register PT No. :</strong> ' . $pt_report_data[0]->company_pt_no . '</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:20mm;">#</th>
                    <th>Employee Name</th>
                    <th>Deduction Amount</th>
                </tr>
            </thead>
            <tbody>';

		$row_number = 1;
		foreach ($pt_report_data as $row) {
			$html .= '
                <tr>
                    <td style="text-align: center;width:20mm;">' . $row_number++ . '</td>
                    <td>' . $row->employee_name . '</td>
                    <td class="text-right">' . number_format($row->deduction_amount, 2) . '</td>
                </tr>';

			$grand_total += $row->deduction_amount;
		}

		$html .= '
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="2" class="text-right"><strong>Grand Total</strong></td>
                    <td class="text-right">' . number_format($grand_total, 2) . '</td>
                </tr>
            </tfoot>
        </table>';

		$pdf->writeHTML($html, true, false, true, false, '');

		$safe_company_name = preg_replace('/[^a-zA-Z0-9-]/', '_', $company[0]->name ?? 'Company');
		$file_name = 'PT_Report_' . $safe_company_name . '_' . $month_year . '.pdf';

		ob_start();
		$pdf->Output($file_name, 'I');
		ob_end_flush();
	}


	public function cpf()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = 'CPF Submission';
		$data['breadcrumbs'] = 'CPF Submission';
		$data['path_url'] = 'cpf_submission';
		$data['efiling'] = $this->Efilings_model->getEFilingDetails();
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if (in_array('428', $role_resources_ids)) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/efilings/cpf_submission", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}

	public function cpf_submission()
	{
		if ($this->input->post('type') == 'cpf_submission') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			if ($this->input->post('csn') === '') {
				$Return['error'] = 'CPF submission number is required';
			} elseif ($this->input->post('month_year') === '') {
				$Return['error'] = 'Month is required';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}
			// $data = $this->input->post();
			// $result = $this->Efilings_model->updateEFilingDetails($data);
			$payslips = $this->Cpf_payslip_model->getSalaryPayslipsByMonth($this->input->post('month_year'));
			if ($payslips) {
				$datetime = Date('YmdHis', time());

				/* Employer_header */
				$eh = 'F'; //submission mode
				$eh .= ' '; //Record Type
				$eh .= $this->input->post('csn'); //csn
				$eh .= ' '; //space
				$eh .= '01'; //AdiveCode
				$eh .= $datetime; //Date and Time
				$eh .= 'FTP.DTL'; //File ID

				$employer_header = $eh . "\n";
				/* End Employer header */

				/* Employer Contribution Summary Record */
				$summary_record = '';
				$total_cpf_contribution = 0;
				$total_mbmf_contribution = 0;
				$total_mbmf_donor = 0;
				$total_sinda_contribution = 0;
				$total_sinda_donor = 0;
				$total_cdac_contribution = 0;
				$total_cdac_donor = 0;
				$total_ecf_contribution = 0;
				$total_ecf_donor = 0;
				$total_rsfh_donor = 0;
				$total_cpfpn_donor = 0;
				$total_fwl_donor = 0;
				$total_fwlpi_donor = 0;
				$total_ccfh_donor = 0;
				$total_sdl_contribution = 0;

				foreach ($payslips as $p) {
					$cpf = $this->Cpf_payslip_model->getCpfByPayslipId($p->payslip_id);
					if ($cpf) {
						$total_cpf_contribution += round($cpf->ow_cpf_employer + $cpf->ow_cpf_employee + $cpf->aw_cpf_employer + $cpf->aw_cpf_employee, 2);
					}

					//mbmf
					$mbmf = $this->Contribution_fund_model->getContributionByPayslipId($p->payslip_id, 1);
					if ($mbmf) {
						$total_mbmf_contribution += $mbmf->contribution_amount;
						$total_mbmf_donor += 1;
					}

					//sinda
					$sinda = $this->Contribution_fund_model->getContributionByPayslipId($p->payslip_id, 2);
					if ($sinda) {
						$total_sinda_contribution += $sinda->contribution_amount;
						$total_sinda_donor += 1;
					}

					//cdac
					$cdac = $this->Contribution_fund_model->getContributionByPayslipId($p->payslip_id, 3);
					if ($cdac) {
						$total_cdac_contribution += $cdac->contribution_amount;
						$total_cdac_donor += 1;
					}

					//ecf
					$ecf = $this->Contribution_fund_model->getContributionByPayslipId($p->payslip_id, 4);
					if ($ecf) {
						$total_ecf_contribution += $ecf->contribution_amount;
						$total_ecf_donor += 1;
					}

					//sdl
					$sdl = $this->Contribution_fund_model->getContributionByPayslipId($p->payslip_id, 5);
					if ($sdl) {
						$total_sdl_contribution += $sdl->contribution_amount;
					}
				}

				//cpf
				if ($total_cpf_contribution > 0) {
					$contribution_month = str_replace('-', '', $this->input->post('month_year'));
					if (is_float($total_cpf_contribution)) {
						$str_l = strlen($total_cpf_contribution);
						$decimal_point_pos = strpos($total_cpf_contribution, '.');
						if ($decimal_point_pos) {
							if (($str_l - $decimal_point_pos) == 3) {
								$contribution_amount = str_replace('.', '', $total_cpf_contribution);
								$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
							} elseif (($str_l - $decimal_point_pos) == 2) {
								$contribution_amount = str_replace('.', '', $total_cpf_contribution);
								$contribution_amount .= '0';
								$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
							}
						} else {
							$contribution_amount = str_pad($total_cpf_contribution, 10, '0', STR_PAD_LEFT);
							$contribution_amount .= '00';
						}
					} else {
						$contribution_amount = str_pad($total_cpf_contribution, 10, '0', STR_PAD_LEFT);
						$contribution_amount .= '00';
					}

					$cpfh = 'F'; //submission mode
					$cpfh .= '0'; //Record Type
					$cpfh .= $this->input->post('csn'); //csn
					$cpfh .= ' '; //space
					$cpfh .= '01'; //AdiveCode
					$cpfh .= $contribution_month; //Month
					$cpfh .= '01'; //Payment Code
					$cpfh .= $contribution_amount; //contribution amount
					$cpfh .= str_pad('', 7, '0'); //Donor Count
					$summary_record .= $cpfh . "\n";
				}

				//mbmf
				if ($total_mbmf_contribution > 0) {
					$contribution_month = str_replace('-', '', $this->input->post('month_year'));
					if (is_float($total_mbmf_contribution)) {
						$str_l = strlen($total_mbmf_contribution);
						$decimal_point_pos = strpos($total_mbmf_contribution, '.');
						if ($decimal_point_pos) {
							if (($str_l - $decimal_point_pos) == 3) {
								$contribution_amount = str_replace('.', '', $total_mbmf_contribution);
								$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
							} elseif (($str_l - $decimal_point_pos) == 2) {
								$contribution_amount = str_replace('.', '', $total_mbmf_contribution);
								$contribution_amount .= '0';
								$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
							}
						} else {
							$contribution_amount = str_pad($total_mbmf_contribution, 10, '0', STR_PAD_LEFT);
							$contribution_amount .= '00';
						}
					} else {
						$contribution_amount = str_pad($total_mbmf_contribution, 10, '0', STR_PAD_LEFT);
						$contribution_amount .= '00';
					}

					$mbfh = 'F'; //submission mode
					$mbfh .= '0'; //Record Type
					$mbfh .= $this->input->post('csn'); //csn
					$mbfh .= ' '; //space
					$mbfh .= '01'; //AdiveCode
					$mbfh .= $contribution_month; //Month
					$mbfh .= '02'; //Payment Code
					$mbfh .= $contribution_amount; //contribution amount
					$mbfh .= str_pad($total_mbmf_donor, 7, '0', STR_PAD_LEFT); //Donor Count
					$summary_record .= $mbfh . "\n";
				} else {
					$contribution_month = str_replace('-', '', $this->input->post('month_year'));
					$contribution_amount = str_pad('', 12, '0', STR_PAD_LEFT);
					$mbfh = 'F'; //submission mode
					$mbfh .= '0'; //Record Type
					$mbfh .= $this->input->post('csn'); //csn
					$mbfh .= ' '; //space
					$mbfh .= '01'; //AdiveCode
					$mbfh .= $contribution_month; //Month
					$mbfh .= '02'; //Payment Code
					$mbfh .= $contribution_amount; //contribution amount
					$mbfh .= str_pad($total_mbmf_donor, 7, '0', STR_PAD_LEFT); //Donor Count
					$summary_record .= $mbfh . "\n";
				}

				//sinda
				if ($total_sinda_contribution > 0) {
					$contribution_month = str_replace('-', '', $this->input->post('month_year'));
					if (is_float($total_sinda_contribution)) {
						$str_l = strlen($total_sinda_contribution);
						$decimal_point_pos = strpos($total_sinda_contribution, '.');
						if ($decimal_point_pos) {
							if (($str_l - $decimal_point_pos) == 3) {
								$contribution_amount = str_replace('.', '', $total_sinda_contribution);
								$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
							} elseif (($str_l - $decimal_point_pos) == 2) {
								$contribution_amount = str_replace('.', '', $total_sinda_contribution);
								$contribution_amount .= '0';
								$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
							}
						} else {
							$contribution_amount = str_pad($total_sinda_contribution, 10, '0', STR_PAD_LEFT);
							$contribution_amount .= '00';
						}
					} else {
						$contribution_amount = str_pad($total_sinda_contribution, 10, '0', STR_PAD_LEFT);
						$contribution_amount .= '00';
					}

					$sindh = 'F'; //submission mode
					$sindh .= '0'; //Record Type
					$sindh .= $this->input->post('csn'); //csn
					$sindh .= ' '; //space
					$sindh .= '01'; //AdiveCode
					$sindh .= $contribution_month; //Month
					$sindh .= '03'; //Payment Code
					$sindh .= $contribution_amount; //contribution amount
					$sindh .= str_pad($total_sinda_donor, 7, '0', STR_PAD_LEFT); //Donor Count
					$summary_record .= $sindh . "\n";
				} else {
					$contribution_month = str_replace('-', '', $this->input->post('month_year'));
					$contribution_amount = str_pad('', 12, '0', STR_PAD_LEFT);
					$sindh = 'F'; //submission mode
					$sindh .= '0'; //Record Type
					$sindh .= $this->input->post('csn'); //csn
					$sindh .= ' '; //space
					$sindh .= '01'; //AdiveCode
					$sindh .= $contribution_month; //Month
					$sindh .= '03'; //Payment Code
					$sindh .= $contribution_amount; //contribution amount
					$sindh .= str_pad($total_sinda_donor, 7, '0', STR_PAD_LEFT); //Donor Count
					$summary_record .= $sindh . "\n";
				}

				//cdac
				if ($total_cdac_contribution > 0) {
					$contribution_month = str_replace('-', '', $this->input->post('month_year'));
					if (is_float($total_cdac_contribution)) {
						$str_l = strlen($total_cdac_contribution);
						$decimal_point_pos = strpos($total_cdac_contribution, '.');
						if ($decimal_point_pos) {
							if (($str_l - $decimal_point_pos) == 3) {
								$contribution_amount = str_replace('.', '', $total_cdac_contribution);
								$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
							} elseif (($str_l - $decimal_point_pos) == 2) {
								$contribution_amount = str_replace('.', '', $total_cdac_contribution);
								$contribution_amount .= '0';
								$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
							}
						} else {
							$contribution_amount = str_pad($total_cdac_contribution, 10, '0', STR_PAD_LEFT);
							$contribution_amount .= '00';
						}
					} else {
						$contribution_amount = str_pad($total_cdac_contribution, 10, '0', STR_PAD_LEFT);
						$contribution_amount .= '00';
					}

					$cdach = 'F'; //submission mode
					$cdach .= '0'; //Record Type
					$cdach .= $this->input->post('csn'); //csn
					$cdach .= ' '; //space
					$cdach .= '01'; //AdiveCode
					$cdach .= $contribution_month; //Month
					$cdach .= '04'; //Payment Code
					$cdach .= $contribution_amount; //contribution amount
					$cdach .= str_pad($total_cdac_donor, 7, '0', STR_PAD_LEFT); //Donor Count
					$summary_record .= $cdach . "\n";
				} else {
					$contribution_month = str_replace('-', '', $this->input->post('month_year'));
					$contribution_amount = str_pad('', 12, '0', STR_PAD_LEFT);
					$cdach = 'F'; //submission mode
					$cdach .= '0'; //Record Type
					$cdach .= $this->input->post('csn'); //csn
					$cdach .= ' '; //space
					$cdach .= '01'; //AdiveCode
					$cdach .= $contribution_month; //Month
					$cdach .= '04'; //Payment Code
					$cdach .= $contribution_amount; //contribution amount
					$cdach .= str_pad($total_cdac_donor, 7, '0', STR_PAD_LEFT); //Donor Count
					$summary_record .= $cdach . "\n";
				}

				//ecf
				if ($total_ecf_contribution > 0) {
					$contribution_month = str_replace('-', '', $this->input->post('month_year'));
					if (is_float($total_ecf_contribution)) {
						$str_l = strlen($total_ecf_contribution);
						$decimal_point_pos = strpos($total_ecf_contribution, '.');
						if ($decimal_point_pos) {
							if (($str_l - $decimal_point_pos) == 3) {
								$contribution_amount = str_replace('.', '', $total_ecf_contribution);
								$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
							} elseif (($str_l - $decimal_point_pos) == 2) {
								$contribution_amount = str_replace('.', '', $total_ecf_contribution);
								$contribution_amount .= '0';
								$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
							}
						} else {
							$contribution_amount = str_pad($total_ecf_contribution, 10, '0', STR_PAD_LEFT);
							$contribution_amount .= '00';
						}
					} else {
						$contribution_amount = str_pad($total_ecf_contribution, 10, '0', STR_PAD_LEFT);
						$contribution_amount .= '00';
					}

					$ecfh = 'F'; //submission mode
					$ecfh .= '0'; //Record Type
					$ecfh .= $this->input->post('csn'); //csn
					$ecfh .= ' '; //space
					$ecfh .= '01'; //AdiveCode
					$ecfh .= $contribution_month; //Month
					$ecfh .= '05'; //Payment Code
					$ecfh .= $contribution_amount; //contribution amount
					$ecfh .= str_pad($total_ecf_donor, 7, '0', STR_PAD_LEFT); //Donor Count
					$summary_record .= $ecfh . "\n";
				} else {
					$contribution_month = str_replace('-', '', $this->input->post('month_year'));
					$contribution_amount = str_pad('', 12, '0', STR_PAD_LEFT);
					$ecfh = 'F'; //submission mode
					$ecfh .= '0'; //Record Type
					$ecfh .= $this->input->post('csn'); //csn
					$ecfh .= ' '; //space
					$ecfh .= '01'; //AdiveCode
					$ecfh .= $contribution_month; //Month
					$ecfh .= '05'; //Payment Code
					$ecfh .= $contribution_amount; //contribution amount
					$ecfh .= str_pad($total_ecf_donor, 7, '0', STR_PAD_LEFT); //Donor Count
					$summary_record .= $ecfh . "\n";
				}

				//Reserved for future use
				$contribution_month = str_replace('-', '', $this->input->post('month_year'));
				$contribution_amount = str_pad('', 12, '0', STR_PAD_LEFT);
				$rsfh = 'F'; //submission mode
				$rsfh .= '0'; //Record Type
				$rsfh .= $this->input->post('csn'); //csn
				$rsfh .= ' '; //space
				$rsfh .= '01'; //AdiveCode
				$rsfh .= $contribution_month; //Month
				$rsfh .= '06'; //Payment Code
				$rsfh .= $contribution_amount; //contribution amount
				$rsfh .= str_pad($total_rsfh_donor, 7, '0', STR_PAD_LEFT); //Donor Count
				$summary_record .= $rsfh . "\n";

				//cpf penalty interest
				$contribution_month = str_replace('-', '', $this->input->post('month_year'));
				$contribution_amount = str_pad('', 12, '0', STR_PAD_LEFT);
				$cpfpn = 'F'; //submission mode
				$cpfpn .= '0'; //Record Type
				$cpfpn .= $this->input->post('csn'); //csn
				$cpfpn .= ' '; //space
				$cpfpn .= '01'; //AdiveCode
				$cpfpn .= $contribution_month; //Month
				$cpfpn .= '07'; //Payment Code
				$cpfpn .= $contribution_amount; //contribution amount
				$cpfpn .= str_pad($total_cpfpn_donor, 7, '0', STR_PAD_LEFT); //Donor Count
				$summary_record .= $cpfpn . "\n";

				//fwl
				$contribution_month = str_replace('-', '', $this->input->post('month_year'));
				$contribution_amount = str_pad('', 12, '0', STR_PAD_LEFT);
				$fwl = 'F'; //submission mode
				$fwl .= '0'; //Record Type
				$fwl .= $this->input->post('csn'); //csn
				$fwl .= ' '; //space
				$fwl .= '01'; //AdiveCode
				$fwl .= $contribution_month; //Month
				$fwl .= '08'; //Payment Code
				$fwl .= $contribution_amount; //contribution amount
				$fwl .= str_pad($total_fwl_donor, 7, '0', STR_PAD_LEFT); //Donor Count
				$summary_record .= $fwl . "\n";

				//fwl penalty interest
				$contribution_month = str_replace('-', '', $this->input->post('month_year'));
				$contribution_amount = str_pad('', 12, '0', STR_PAD_LEFT);
				$fwlpi = 'F'; //submission mode
				$fwlpi .= '0'; //Record Type
				$fwlpi .= $this->input->post('csn'); //csn
				$fwlpi .= ' '; //space
				$fwlpi .= '01'; //AdiveCode
				$fwlpi .= $contribution_month; //Month
				$fwlpi .= '09'; //Payment Code
				$fwlpi .= $contribution_amount; //contribution amount
				$fwlpi .= str_pad($total_fwlpi_donor, 7, '0', STR_PAD_LEFT); //Donor Count
				$summary_record .= $fwlpi . "\n";

				//community chest
				$contribution_month = str_replace('-', '', $this->input->post('month_year'));
				$contribution_amount = str_pad('', 12, '0', STR_PAD_LEFT);
				$ccfh = 'F'; //submission mode
				$ccfh .= '0'; //Record Type
				$ccfh .= $this->input->post('csn'); //csn
				$ccfh .= ' '; //space
				$ccfh .= '01'; //AdiveCode
				$ccfh .= $contribution_month; //Month
				$ccfh .= '10'; //Payment Code
				$ccfh .= $contribution_amount; //contribution amount
				$ccfh .= str_pad($total_ccfh_donor, 7, '0', STR_PAD_LEFT); //Donor Count
				$summary_record .= $ccfh . "\n";

				//sdl
				if ($total_sdl_contribution > 0) {
					$contribution_month = str_replace('-', '', $this->input->post('month_year'));
					if (is_float($total_sdl_contribution)) {
						$str_l = strlen($total_sdl_contribution);
						$decimal_point_pos = strpos($total_sdl_contribution, '.');
						if ($decimal_point_pos) {
							if (($str_l - $decimal_point_pos) == 3) {
								$contribution_amount = str_replace('.', '', $total_sdl_contribution);
								$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
							} elseif (($str_l - $decimal_point_pos) == 2) {
								$contribution_amount = str_replace('.', '', $total_sdl_contribution);
								$contribution_amount .= '0';
								$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
							}
						} else {
							$contribution_amount = str_pad($total_sdl_contribution, 10, '0', STR_PAD_LEFT);
							$contribution_amount .= '00';
						}
					} else {
						$contribution_amount = str_pad($total_sdl_contribution, 10, '0', STR_PAD_LEFT);
						$contribution_amount .= '00';
					}

					$sdlh = 'F'; //submission mode
					$sdlh .= '0'; //Record Type
					$sdlh .= $this->input->post('csn'); //csn
					$sdlh .= ' '; //space
					$sdlh .= '01'; //AdiveCode
					$sdlh .= $contribution_month; //Month
					$sdlh .= '11'; //Payment Code
					$sdlh .= $contribution_amount; //contribution amount
					$sdlh .= str_pad('', 7, '0', STR_PAD_LEFT); //Donor Count
					$summary_record .= $sdlh . "\n";
				} else {
					$contribution_month = str_replace('-', '', $this->input->post('month_year'));
					$contribution_amount = str_pad('', 12, '0', STR_PAD_LEFT);
					$sdlh = 'F'; //submission mode
					$sdlh .= '0'; //Record Type
					$sdlh .= $this->input->post('csn'); //csn
					$sdlh .= ' '; //space
					$sdlh .= '01'; //AdiveCode
					$sdlh .= $contribution_month; //Month
					$sdlh .= '11'; //Payment Code
					$sdlh .= $contribution_amount; //contribution amount
					$sdlh .= str_pad('', 7, '0', STR_PAD_LEFT); //Donor Count
					$summary_record .= $sdlh . "\n";
				}
				/*End Employer Contribution Summary Record */

				/* Employer Contribution Detail Record */
				$detail_records = '';
				foreach ($payslips as $p) {
					$cpf = $this->Cpf_payslip_model->getCpfByPayslipId($p->payslip_id);
					$cpf_contribution = 0;
					if ($cpf) {
						$cpf_contribution = round($cpf->ow_cpf_employer + $cpf->ow_cpf_employee + $cpf->aw_cpf_employer + $cpf->aw_cpf_employee, 2);

						//ordinary wages
						$ow = (float)$cpf->ow_paid;

						//additional wages
						$aw = (float)$cpf->aw_paid;
						if ($aw === '') {
							$aw = 0;
						}
					}

					//mbmf
					$mbmf = $this->Contribution_fund_model->getContributionByPayslipId($p->payslip_id, 1);
					$mbmf_contribution = 0;
					if ($mbmf) {
						$mbmf_contribution = (float)$mbmf->contribution_amount;
					}

					//sinda
					$sinda = $this->Contribution_fund_model->getContributionByPayslipId($p->payslip_id, 2);
					$sinda_contribution = 0;
					if ($sinda) {
						$sinda_contribution = (float)$sinda->contribution_amount;
					}

					//cdac
					$cdac = $this->Contribution_fund_model->getContributionByPayslipId($p->payslip_id, 3);
					$cdac_contribution = 0;
					if ($cdac) {
						$cdac_contribution = (float)$cdac->contribution_amount;
					}

					//ecf
					$ecf = $this->Contribution_fund_model->getContributionByPayslipId($p->payslip_id, 4);
					$ecf_contribution = 0;
					if ($ecf) {
						$ecf_contribution = (float)$ecf->contribution_amount;
					}



					//employee detail
					$employee = $this->Employees_model->read_employee_information($p->employee_id);
					if ($employee) {
						$emp_name = $employee[0]->first_name . ' ' . $employee[0]->last_name;
						$emp_id_no = $employee[0]->id_no;

						if (strlen($emp_name) > 22) {
							$emp_name = substr($emp_name, 0, 22);
						}
					}

					//cpf
					if ($cpf_contribution > 0) {
						$contribution_month = str_replace('-', '', $this->input->post('month_year'));
						if (is_float($cpf_contribution)) {
							$str_l = strlen($cpf_contribution);
							$decimal_point_pos = strpos($cpf_contribution, '.');
							if ($decimal_point_pos) {
								if (($str_l - $decimal_point_pos) == 3) {
									$contribution_amount = str_replace('.', '', $cpf_contribution);
									$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
								} elseif (($str_l - $decimal_point_pos) == 2) {
									$contribution_amount = str_replace('.', '', $cpf_contribution);
									$contribution_amount .= '0';
									$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
								}
							} else {
								$contribution_amount = str_pad($cpf_contribution, 10, '0', STR_PAD_LEFT);
								$contribution_amount .= '00';
							}
						} else {
							$contribution_amount = str_pad($cpf_contribution, 10, '0', STR_PAD_LEFT);
							$contribution_amount .= '00';
						}

						if (is_float($ow)) {
							$str_l = strlen($ow);
							$decimal_point_pos = strpos($ow, '.');
							if ($decimal_point_pos) {
								if (($str_l - $decimal_point_pos) == 3) {
									$ow_amount = str_replace('.', '', $ow);
									$ow_amount = str_pad($ow_amount, 10, '0', STR_PAD_LEFT);
								} elseif (($str_l - $decimal_point_pos) == 2) {
									$ow_amount = str_replace('.', '', $ow);
									$ow_amount .= '0';
									$ow_amount = str_pad($ow_amount, 10, '0', STR_PAD_LEFT);
								}
							} else {
								$ow_amount = str_pad($ow, 8, '0', STR_PAD_LEFT);
								$ow_amount .= '00';
							}
						} else {
							$ow_amount = str_pad($ow, 8, '0', STR_PAD_LEFT);
							$ow_amount .= '00';
						}

						if (is_float($aw)) {
							$str_l = strlen($aw);
							$decimal_point_pos = strpos($aw, '.');
							if ($decimal_point_pos) {
								if (($str_l - $decimal_point_pos) == 3) {
									$aw_amount = str_replace('.', '', $aw);
									$aw_amount = str_pad($aw_amount, 10, '0', STR_PAD_LEFT);
								} elseif (($str_l - $decimal_point_pos) == 2) {
									$aw_amount = str_replace('.', '', $aw);
									$aw_amount .= '0';
									$aw_amount = str_pad($aw_amount, 10, '0', STR_PAD_LEFT);
								}
							} else {
								$aw_amount = str_pad($aw, 8, '0', STR_PAD_LEFT);
								$aw_amount .= '00';
							}
						} else {
							$aw_amount = str_pad($aw, 8, '0', STR_PAD_LEFT);
							$aw_amount .= '00';
						}

						$cpfh = 'F'; //submission mode
						$cpfh .= '1'; //Record Type
						$cpfh .= $this->input->post('csn'); //csn
						$cpfh .= ' '; //space
						$cpfh .= '01'; //AdiveCode
						$cpfh .= $contribution_month; //Month
						$cpfh .= '01'; //Payment Code
						$cpfh .= $emp_id_no; //Employee ID No
						$cpfh .= $contribution_amount; //contribution amount
						$cpfh .= $ow_amount; //ow amount
						$cpfh .= $aw_amount; //aw amount
						$cpfh .= 'E'; //existing employee
						$cpfh .= $emp_name; //employee name
						$detail_records .= $cpfh . "\n";
					}

					//mbmf
					if ($mbmf_contribution > 0) {
						$contribution_month = str_replace('-', '', $this->input->post('month_year'));
						if (is_float($mbmf_contribution)) {
							$str_l = strlen($mbmf_contribution);
							$decimal_point_pos = strpos($mbmf_contribution, '.');
							if ($decimal_point_pos) {
								if (($str_l - $decimal_point_pos) == 3) {
									$contribution_amount = str_replace('.', '', $mbmf_contribution);
									$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
								} elseif (($str_l - $decimal_point_pos) == 2) {
									$contribution_amount = str_replace('.', '', $mbmf_contribution);
									$contribution_amount .= '0';
									$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
								}
							} else {
								$contribution_amount = str_pad($mbmf_contribution, 10, '0', STR_PAD_LEFT);
								$contribution_amount .= '00';
							}
						} else {
							$contribution_amount = str_pad($mbmf_contribution, 10, '0', STR_PAD_LEFT);
							$contribution_amount .= '00';
						}


						$mbmfh = 'F'; //submission mode
						$mbmfh .= '1'; //Record Type
						$mbmfh .= $this->input->post('csn'); //csn
						$mbmfh .= ' '; //space
						$mbmfh .= '01'; //AdiveCode
						$mbmfh .= $contribution_month; //Month
						$mbmfh .= '02'; //Payment Code
						$mbmfh .= $emp_id_no; //Employee ID No
						$mbmfh .= $contribution_amount; //contribution amount
						$mbmfh .= str_pad('', 10, '0'); //ow amount
						$mbmfh .= str_pad('', 10, '0'); //aw
						$mbmfh .= ' '; //existing employee
						$mbmfh .= $emp_name; //employee name
						$detail_records .= $mbmfh . "\n";
					}

					//sinda
					if ($sinda_contribution > 0) {
						$contribution_month = str_replace('-', '', $this->input->post('month_year'));
						if (is_float($sinda_contribution)) {
							$str_l = strlen($sinda_contribution);
							$decimal_point_pos = strpos($sinda_contribution, '.');
							if ($decimal_point_pos) {
								if (($str_l - $decimal_point_pos) == 3) {
									$contribution_amount = str_replace('.', '', $sinda_contribution);
									$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
								} elseif (($str_l - $decimal_point_pos) == 2) {
									$contribution_amount = str_replace('.', '', $sinda_contribution);
									$contribution_amount .= '0';
									$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
								}
							} else {
								$contribution_amount = str_pad($sinda_contribution, 10, '0', STR_PAD_LEFT);
								$contribution_amount .= '00';
							}
						} else {
							$contribution_amount = str_pad($sinda_contribution, 10, '0', STR_PAD_LEFT);
							$contribution_amount .= '00';
						}


						$sindah = 'F'; //submission mode
						$sindah .= '1'; //Record Type
						$sindah .= $this->input->post('csn'); //csn
						$sindah .= ' '; //space
						$sindah .= '01'; //AdiveCode
						$sindah .= $contribution_month; //Month
						$sindah .= '03'; //Payment Code
						$sindah .= $emp_id_no; //Employee ID No
						$sindah .= $contribution_amount; //contribution amount
						$sindah .= str_pad('', 10, '0'); //ow amount
						$sindah .= str_pad('', 10, '0'); //aw
						$sindah .= ' '; //existing employee
						$sindah .= $emp_name; //employee name
						$detail_records .= $sindah . "\n";
					}

					//cdac
					if ($cdac_contribution > 0) {
						$contribution_month = str_replace('-', '', $this->input->post('month_year'));
						if (is_float($cdac_contribution)) {
							$str_l = strlen($cdac_contribution);
							$decimal_point_pos = strpos($cdac_contribution, '.');
							if ($decimal_point_pos) {
								if (($str_l - $decimal_point_pos) == 3) {
									$contribution_amount = str_replace('.', '', $cdac_contribution);
									$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
								} elseif (($str_l - $decimal_point_pos) == 2) {
									$contribution_amount = str_replace('.', '', $cdac_contribution);
									$contribution_amount .= '0';
									$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
								}
							} else {
								$contribution_amount = str_pad($cdac_contribution, 10, '0', STR_PAD_LEFT);
								$contribution_amount .= '00';
							}
						} else {
							$contribution_amount = str_pad($cdac_contribution, 10, '0', STR_PAD_LEFT);
							$contribution_amount .= '00';
						}


						$cdach = 'F'; //submission mode
						$cdach .= '1'; //Record Type
						$cdach .= $this->input->post('csn'); //csn
						$cdach .= ' '; //space
						$cdach .= '01'; //AdiveCode
						$cdach .= $contribution_month; //Month
						$cdach .= '04'; //Payment Code
						$cdach .= $emp_id_no; //Employee ID No
						$cdach .= $contribution_amount; //contribution amount
						$cdach .= str_pad('', 10, '0'); //ow amount
						$cdach .= str_pad('', 10, '0'); //aw
						$cdach .= ' '; //existing employee
						$cdach .= $emp_name; //employee name
						$detail_records .= $cdach . "\n";
					}

					//ecf
					if ($ecf_contribution > 0) {
						$contribution_month = str_replace('-', '', $this->input->post('month_year'));
						if (is_float($ecf_contribution)) {
							$str_l = strlen($ecf_contribution);
							$decimal_point_pos = strpos($ecf_contribution, '.');
							if ($decimal_point_pos) {
								if (($str_l - $decimal_point_pos) == 3) {
									$contribution_amount = str_replace('.', '', $ecf_contribution);
									$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
								} elseif (($str_l - $decimal_point_pos) == 2) {
									$contribution_amount = str_replace('.', '', $ecf_contribution);
									$contribution_amount .= '0';
									$contribution_amount = str_pad($contribution_amount, 12, '0', STR_PAD_LEFT);
								}
							} else {
								$contribution_amount = str_pad($ecf_contribution, 10, '0', STR_PAD_LEFT);
								$contribution_amount .= '00';
							}
						} else {
							$contribution_amount = str_pad($ecf_contribution, 10, '0', STR_PAD_LEFT);
							$contribution_amount .= '00';
						}


						$ecfh = 'F'; //submission mode
						$ecfh .= '1'; //Record Type
						$ecfh .= $this->input->post('csn'); //csn
						$ecfh .= ' '; //space
						$ecfh .= '01'; //AdiveCode
						$ecfh .= $contribution_month; //Month
						$ecfh .= '05'; //Payment Code
						$ecfh .= $emp_id_no; //Employee ID No
						$ecfh .= $contribution_amount; //contribution amount
						$ecfh .= str_pad('', 10, '0'); //ow amount
						$ecfh .= str_pad('', 10, '0'); //aw
						$ecfh .= ' '; //existing employee
						$ecfh .= $emp_name; //employee name
						$detail_records .= $ecfh . "\n";
					}
				}
				/* End Employer Contribution Detail Record*/

				/* Employer Trailer Record */
				$records = $employer_header . $summary_record . $detail_records;
				$no_records = substr_count($records, "\n");
				$total_cpf_amount = ($total_cpf_contribution + $total_mbmf_contribution + $total_sinda_contribution + $total_cdac_contribution + $total_ecf_contribution + $total_sdl_contribution);

				if (is_float($total_cpf_amount)) {
					$str_l = strlen($total_cpf_amount);
					$decimal_point_pos = strpos($total_cpf_amount, '.');
					if ($decimal_point_pos) {
						if (($str_l - $decimal_point_pos) == 3) {
							$contribution_amount = str_replace('.', '', $total_cpf_amount);
							$contribution_amount = str_pad($contribution_amount, 15, '0', STR_PAD_LEFT);
						} elseif (($str_l - $decimal_point_pos) == 2) {
							$contribution_amount = str_replace('.', '', $total_cpf_amount);
							$contribution_amount .= '0';
							$contribution_amount = str_pad($contribution_amount, 15, '0', STR_PAD_LEFT);
						}
					} else {
						$contribution_amount = str_pad($total_cpf_amount, 13, '0', STR_PAD_LEFT);
						$contribution_amount .= '00';
					}
				} else {
					$contribution_amount = str_pad($total_cpf_amount, 13, '0', STR_PAD_LEFT);
					$contribution_amount .= '00';
				}

				$emtr = 'F'; //submission mode
				$emtr .= '9'; //Record Type
				$emtr .= $this->input->post('csn'); //csn
				$emtr .= ' '; //space
				$emtr .= '01'; //AdiveCode
				$emtr .= $no_records + 1; //No of records
				$emtr .= $contribution_amount; //contribution amount

				$employer_trailer = $emtr;

				/* End Employer Trailer Record */

				$content = $employer_header . $summary_record . $detail_records . $employer_trailer;
				$month = Date('MY', strtotime($this->input->post('month_year')));
				$filename = './uploads/efiling/cpf/' . strtoupper($this->input->post('csn') . $month . '01.txt');

				$save_file = file_put_contents($filename, $content);
				if ($save_file) {
					$cpf_data = array(
						'csn' => $this->input->post('csn'),
						// 'month_year' => $this->input->post('month_year') . '-01',
						'month_year' => '01-' . $this->input->post('month_year'),
						'no_employees' => count($payslips),
						'no_records' => $no_records + 1,
						'cpf_contribution_amount' => $total_cpf_contribution,
						'other_contribution' => $total_cpf_amount - $total_cpf_contribution,
						'total_contribution_amount' => $total_cpf_amount,
						'cpf_file' => $filename,
						'created_by' => $this->input->post('user_id')
					);
					$cpf_submit = $this->Efilings_model->saveCpfSubmission($cpf_data);
					if ($cpf_submit) {
						$Return['result'] = 'CPF Submission File created successfully';
					} else {
						$Return['error'] = 'Error! Could not create CPF Submission file';
					}
				} else {
					$Return['error'] = 'Error! Could not create CPF Submission file';
				}
			} else {
				$Return['error'] = 'Payslips for the selected is not generated';
			}
			// $result = true;
			// if ($result == TRUE) {
			// 	$Return['result'] = 'CPF Submission File is generated successfully!';
			// } else {
			// 	$Return['error'] = $this->lang->line('xin_error_msg');
			// }
			$this->output($Return);
			exit;
		}
	}

	public function cpf_submission_list()
	{

		$session = $this->session->userdata('username');
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$role_resources_ids = $this->Xin_model->user_role_resource();
		$system = $this->Xin_model->read_setting_info(1);
		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		$cpf_submission = $this->Efilings_model->getCpfSubmissionData();

		$data = array();

		foreach ($cpf_submission->result() as $cs) {
			$file_url = base_url() . str_replace('./', '', $cs->cpf_file);

			$action = '<span data-toggle="tooltip" data-placement="right" title="" data-original-title="Download"><a href="' . $file_url . '" download><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-download"></span></button></a></span>';
			$data[] = array(
				$action,
				Date('M Y', strtotime($cs->month_year)),
				$cs->csn,
				$cs->no_employees,
				$cs->no_records,
				$cs->total_contribution_amount,
				Date('F j Y H:i:a', strtotime($cs->created_at))
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $cpf_submission->num_rows(),
			"recordsFiltered" => $cpf_submission->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
}
