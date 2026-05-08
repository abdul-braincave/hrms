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


require_once(APPPATH . 'third_party/dompdf/autoload.inc.php');

use Dompdf\Dompdf;
use Dompdf\Options;

class Payroll extends MY_Controller
{


	public function __construct()
	{
		parent::__construct();
		$this->load->library('Pdf');
		//load the model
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
		$this->load->model("PaymentDeduction_Model");

		$this->load->helper('string');
	}

	public function output($Return = array())
	{
		header("Access-Control-Allow-Origin: *");
		header("Content-Type: application/json; charset=UTF-8");
		exit(json_encode($Return));
	}

	// generate payslips
	public function generate_payslip()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		if (!has_access('36')) {
			$Return = array('result' => '', 'error' => 'You do not have permission to access this page.', 'csrf_hash' => '');
			$this->output($Return);
			exit;
		}
		$data['title'] = $this->lang->line('left_generate_payslip') . ' | ' . $this->Xin_model->site_title();
		$data['all_employees'] = $this->Xin_model->all_employees();
		$data['all_companies'] = $this->Xin_model->get_companies();
		$data['breadcrumbs'] = $this->lang->line('left_generate_payslip');
		$data['path_url'] = 'generate_payslip';
		if (has_access('36')) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/payroll/generate_payslip", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	/* ==================================================================
	 * START Payslip list - generate_payslip view
	 * ================================================================== */
	private function build_list_payslip_data($employee, string $month_year): array
	{
		$periodInfo = $this->make_month_period($month_year);
		$monthStart = $periodInfo['start'];
		$monthEnd = $periodInfo['end'];

		$officeShift = $this->Timesheet_model->read_office_shift_information($employee->office_shift_id);
		if (!$officeShift) {
			return ['error' => 'no_shift_defined'];
		}
		$officeShiftData = $officeShift[0];

		// Holidays & leaves
		$holidays = $this->get_holidays_for_period($employee->company_id, $monthStart, $monthEnd);
		// Worked / shift info
		$workedInfo = $this->get_worked_and_overtime_seconds($employee, $month_year, $officeShiftData);
		$shiftInfo = $this->get_weekly_shift_minutes($officeShiftData);
		// days / working days
		$totalDaysInMonth = (int) $monthStart->format('t');
		$workingDaysInMonth = $this->count_working_days($monthStart, $monthEnd, $officeShiftData, $holidays);

		// salary info (basic + daily)
		$salaryInfo = $this->calculate_daily_and_basic_salary(
			$employee,
			$totalDaysInMonth,
			$workingDaysInMonth,
			$shiftInfo,
			$workedInfo
		);

		// presence / paid leaves / absence factor
		$presenceInfo = $this->count_presence($employee, $monthStart, $monthEnd, $officeShiftData);
		// Allowances 

		// compute_allowances returns totals and bases needed elsewhere
		$allowancesInfo = $this->compute_allowances(
			$employee,
			$month_year,
			$salaryInfo['basicSalary'],
			$presenceInfo['absenceFactor']
		);
		$presentSalary = round($salaryInfo['basicSalary'] * (1 - $presenceInfo['absenceFactor']), 2);

		// Statutory deductions 
		$statutoryInfo = $this->compute_statutory_deductions(
			$employee,
			$month_year,
			$salaryInfo['basicSalary'],
			$presenceInfo['absenceFactor']
		);

		// Loans / deductions 
		$loanDeductionAmount = $this->compute_loan_deductions($employee);

		// Commissions, overtime, other payments, share options 
		$otherPayments = $this->compute_commissions_shares_others(
			$employee,
			$month_year,
			$salaryInfo['basicSalary']
		);

		// Extra OT & paid leave amounts
		$extraOTAmount = $this->compute_extra_ot_amount($employee, $monthStart, $monthEnd, $officeShiftData, $salaryInfo, $presenceInfo);
		$paidLeaveAmount = $this->compute_paid_leave_amount($employee, $month_year, $officeShiftData, $salaryInfo);

		// compute unpaid/absent deduction
		// Find the grossAllowanceAmount as previously (id == 2 assignment approach)
		$salaryAllowances = $this->Employees_model->getEmployeeMonthlyAllowance($employee->user_id, $month_year);
		$grossAllowanceAmount = 0.0;
		if ($salaryAllowances) {
			foreach ($salaryAllowances as $sa) {
				if (isset($sa->id) && $sa->id == 2) {
					$cal = ($sa->is_fixed == 1) ? $sa->allowance_amount : (($salaryInfo['basicSalary'] * $sa->allowance_amount) / 100.0);
					$grossAllowanceAmount = $cal; // last-assigned (keeps parity with original code)
				}
			}
		}
		$unpaidLeaveAmount = $this->compute_absent_deduction(
			$salaryInfo['basicSalary'],
			$grossAllowanceAmount,
			$workingDaysInMonth,
			$presenceInfo['paidLeaveDays'] ?? 0,
			$presenceInfo['holidaysCount'] ?? 0,
			$presenceInfo['noOfWorkingDays'] ?? $workingDaysInMonth,
			$presenceInfo['absentDays'] ?? 0,
			$presenceInfo['presentDays'] ?? 0,
			isset($employee->breakDownTotal) ? (float) $employee->breakDownTotal : null
		);

		// Totals & gross
		$grossOrdinaryWage = $salaryInfo['basicSalary']
			+ $allowancesInfo['allowanceAmount']
			+ $otherPayments['overtimeAmount']
			+ $otherPayments['commissionsAmount']
			+ $otherPayments['otherPaymentsAmount']
			+ $otherPayments['shareOptionsAmount']
			+ $extraOTAmount
			+ $paidLeaveAmount;

		$totalEarnings = $salaryInfo['basicSalary']
			+ $allowancesInfo['allowanceAmount']
			+ $otherPayments['overtimeAmount']
			+ $otherPayments['commissionsAmount']
			+ $otherPayments['otherPaymentsAmount']
			+ $otherPayments['shareOptionsAmount']
			+ $extraOTAmount;
		//+ $paidLeaveAmount;

		$totalDeductions = $loanDeductionAmount + $statutoryInfo['statutoryDeductionsAmount'];

		// Final net salary (consistent with payslip_list)
		$netSalaryAmount = $totalEarnings - $totalDeductions - $unpaidLeaveAmount;
		$netSalaryAmount = round($netSalaryAmount, 2);
		// Build gov deductions items (PF, ESIC, TDS, PT etc)
		$sumGovDeductions = 0.0;

		if (!empty($statutoryInfo['govDeductions']) && is_array($statutoryInfo['govDeductions'])) {
			foreach ($statutoryInfo['govDeductions'] as $g) {
				$amt = isset($g['amount']) ? (float) $g['amount'] : 0.0;
				$sumGovDeductions += $amt;
			}
		}

		// Gov net salary as requested: basic salary + overtime - gov deductions (PF/ESIC/TDS/PT)
		$govNetSalaryCalculated = $presentSalary
			- $sumGovDeductions
			+ $extraOTAmount
			+ $otherPayments['overtimeAmount']
			+ $paidLeaveAmount;
		$govNetSalaryCalculated = round($govNetSalaryCalculated, 2);

		// Build summary payload used by the list view
		$summary = [
			'basicSalary' => round($salaryInfo['basicSalary'], 2),
			'dailySalary' => round($salaryInfo['dailySalary'], 2),
			'grossSalary' => round($grossOrdinaryWage, 2),
			'netSalary' => round($netSalaryAmount, 2),
			'totalAllowances' => round($allowancesInfo['allowanceAmount'], 2),
			'totalStatutory' => round($statutoryInfo['statutoryDeductionsAmount'], 2),
			'totalLoans' => round($loanDeductionAmount, 2),
			'totalOtherPayments' => round($otherPayments['otherPaymentsAmount'], 2),
			'totalCommissions' => round($otherPayments['commissionsAmount'], 2),
			'totalOvertime' => round($otherPayments['overtimeAmount'], 2),
			'unpaidLeaveAmount' => round($unpaidLeaveAmount, 2),
			'meta' => [
				'present_days' => $presenceInfo['presentDays'],
				'absent_days' => $presenceInfo['absentDays'],
				'paid_leave_days' => $presenceInfo['paidLeaveDays'] ?? 0,
				'holidays' => $presenceInfo['holidaysCount'],
				'working_days' => $presenceInfo['noOfWorkingDays'],
				'worked_hours' => round($workedInfo['workedSeconds'] / 3600, 2),
				'overtime_hours' => round($workedInfo['overtimeSeconds'] / 3600, 2),
			],
			'govNetSalary' => round($govNetSalaryCalculated, 2)
		];
		return ['summary' => $summary];
	}

	public function payslip_list()
	{
		$pageData['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (empty($session))
			redirect('admin/');

		if (!has_access('36')) {
			$Return = array('result' => '', 'error' => 'You do not have permission to access this page.', 'csrf_hash' => '');
			$this->output($Return);
			exit;
		}
		$this->load->view("admin/payroll/generate_payslip", $pageData);

		$drawNumber = intval($this->input->get("draw"));
		$selectedMonthYear = $this->input->get("month_year");
		$selectedEmployeeId = $this->input->get("employee_id");
		$selectedCompanyId = $this->input->get("company_id");

		$loggedInUser = $this->Xin_model->read_user_info($session['user_id']);

		if (has_access('36.3')) {
			if ($selectedEmployeeId == 0 && $selectedCompanyId == 0) {
				$payslipRecords = $this->Employees_model->get_employees_payslip($selectedMonthYear);
			} elseif ($selectedEmployeeId == 0 && $selectedCompanyId != 0) {
				$payslipRecords = $this->Payroll_model->get_comp_template($selectedCompanyId, 0, $selectedMonthYear);
			} elseif ($selectedEmployeeId != 0 && $selectedCompanyId != 0) {
				$payslipRecords = $this->Payroll_model->get_employee_comp_template($selectedCompanyId, $selectedEmployeeId, $selectedMonthYear);
			} else {
				$payslipRecords = $this->Employees_model->get_employees_payslip($selectedMonthYear);
			}
		} else {
			$payslipRecords = $this->Payroll_model->get_employee_comp_template(
				$loggedInUser[0]->company_id,
				$session['user_id']
			);
		}

		$tableData = [];

		foreach ($payslipRecords->result() as $employee) {

			// skip super admin
			if ($employee->user_id == 1)
				continue;

			// skip if payment already exists
			$paymentCheck = $this->Payroll_model
				->read_make_payment_payslip_check($employee->user_id, $selectedMonthYear)
				->num_rows();

			if ($paymentCheck > 0)
				continue;

			$company = $this->Xin_model->read_company_info($employee->company_id);
			$companyName = !is_null($company) ? $company[0]->name : '--';

			$nameColumn = strtoupper($employee->first_name) . '<br>'
				. '<small class="text-muted"> (' . $companyName . ')</small><br>'
				. '<small class="text-muted">ID: ' . $employee->employee_id . '</small>';


			$payslip = $this->build_list_payslip_data($employee, $selectedMonthYear);
			if (isset($payslip['error'])) {
				continue;
			}

			$summary = $payslip['summary'];
			$basicSalaryOut = number_format($summary['basicSalary'], 2);
			$netSalary = number_format($summary['netSalary'], 2);

			$status = '<span class="label label-danger">'
				. $this->lang->line('xin_payroll_unpaid')
				. '</span>';
			if (has_access('36.1')) {
				$actionButtons = '<button 
								class="btn icon-btn btn-xs btn-outline-secondary" 
								data-toggle="modal" data-target=".emo_monthly_pay" 
								data-employee_id="' . $employee->user_id . '">
									<span class="fa fas fa-money"></span>
								</button>';
			}
			$tableData[] = [
				$actionButtons,
				$nameColumn,
				$basicSalaryOut,
				$netSalary,
				// $summary['govNetSalary'],
			];
		}

		echo json_encode([
			"draw" => $drawNumber,
			"recordsTotal" => $payslipRecords->num_rows(),
			"recordsFiltered" => $payslipRecords->num_rows(),
			"data" => $tableData
		]);
		exit();
	}

	private function build_payslip_data($employee, string $month_year): array
	{
		$periodInfo = $this->make_month_period($month_year);
		$monthStart = $periodInfo['start'];
		$monthEnd = $periodInfo['end'];

		$officeShift = $this->Timesheet_model->read_office_shift_information($employee->office_shift_id);
		if (!$officeShift) {
			return ['error' => 'no_shift_defined'];
		}
		$officeShiftData = $officeShift[0];

		// Holidays & leaves
		$holidays = $this->get_holidays_for_period($employee->company_id, $monthStart, $monthEnd);

		// Worked / shift info
		$workedInfo = $this->get_worked_and_overtime_seconds($employee, $month_year, $officeShiftData);
		$shiftInfo = $this->get_weekly_shift_minutes($officeShiftData);

		// days / working days
		$totalDaysInMonth = (int) $monthStart->format('t');
		$workingDaysInMonth = $this->count_working_days($monthStart, $monthEnd, $officeShiftData, $holidays);

		// salary info (basic + daily)
		$salaryInfo = $this->calculate_daily_and_basic_salary(
			$employee,
			$totalDaysInMonth,
			$workingDaysInMonth,
			$shiftInfo,
			$workedInfo
		);

		// presence / paid leaves / absence factor
		$presenceInfo = $this->count_presence($employee, $monthStart, $monthEnd, $officeShiftData);
		$meta = [
			'present_days' => $presenceInfo['presentDays'],
			'absent_days' => $presenceInfo['absentDays'],
			'paid_leave_days' => $presenceInfo['paidLeaveDays'] ?? 0,
			'holidays' => $presenceInfo['holidaysCount'],
			'working_days' => $presenceInfo['noOfWorkingDays'],
			'worked_hours' => round($workedInfo['workedSeconds'] / 3600, 2),
			'overtime_hours' => round($workedInfo['overtimeSeconds'] / 3600, 2),
		];
		$presentSalary = round($salaryInfo['basicSalary'] * (1 - $presenceInfo['absenceFactor']), 2);
		// Allowances 
		$allowancesInfo = $this->compute_allowances(
			$employee,
			$month_year,
			$salaryInfo['basicSalary'],
			$presenceInfo['absenceFactor']
		);

		// Statutory deductions 
		$statutoryInfo = $this->compute_statutory_deductions(
			$employee,
			$month_year,
			$salaryInfo['basicSalary'],
			$presenceInfo['absenceFactor']
		);

		// Loans / deductions 
		$loanDeductionAmount = $this->compute_loan_deductions($employee);

		// Commissions, overtime, other payments, share options 
		$otherPayments = $this->compute_commissions_shares_others(
			$employee,
			$month_year,
			$salaryInfo['basicSalary']
		);

		// Extra OT & paid leave amounts
		$extraOTAmount = $this->compute_extra_ot_amount($employee, $monthStart, $monthEnd, $officeShiftData, $salaryInfo, $presenceInfo);
		$paidLeaveAmount = $this->compute_paid_leave_amount($employee, $month_year, $officeShiftData, $salaryInfo);
		// compute unpaid/absent deduction
		// Find the grossAllowanceAmount as previously (id == 2 assignment approach)
		$salaryAllowances = $this->Employees_model->getEmployeeMonthlyAllowance($employee->user_id, $month_year);
		$grossAllowanceAmount = 0.0;
		if ($salaryAllowances) {
			foreach ($salaryAllowances as $sa) {
				if (isset($sa->id) && $sa->id == 2) {
					$cal = ($sa->is_fixed == 1) ? $sa->allowance_amount : (($salaryInfo['basicSalary'] * $sa->allowance_amount) / 100.0);
					$grossAllowanceAmount = $cal;
				}
			}
		}

		$unpaidLeaveAmount = $this->compute_absent_deduction(
			$salaryInfo['basicSalary'],
			$grossAllowanceAmount,
			$workingDaysInMonth,
			$presenceInfo['paidLeaveDays'] ?? 0,
			$presenceInfo['holidaysCount'] ?? 0,
			$presenceInfo['noOfWorkingDays'] ?? $workingDaysInMonth,
			$presenceInfo['absentDays'] ?? 0,
			$presenceInfo['presentDays'] ?? 0,
			isset($employee->breakDownTotal) ? (float) $employee->breakDownTotal : null
		);

		$totalEarnings = $presentSalary
			+ $allowancesInfo['allowanceAmount']
			+ $otherPayments['overtimeAmount']
			+ $otherPayments['commissionsAmount']
			+ $otherPayments['otherPaymentsAmount']
			+ $otherPayments['shareOptionsAmount']
			+ $extraOTAmount
			+ $paidLeaveAmount;
		$totalDeductions = $loanDeductionAmount + $statutoryInfo['statutoryDeductionsAmount'];

		// Final net salary (consistent with payslip_list)
		$netSalaryAmount = $totalEarnings - $totalDeductions - $unpaidLeaveAmount;
		$netSalaryAmount = round($netSalaryAmount, 2);

		// Build gov deductions items (PF, ESIC, TDS, PT etc)
		$govDeductionItems = [];
		$sumGovDeductions = 0.0;

		if (!empty($statutoryInfo['govDeductions']) && is_array($statutoryInfo['govDeductions'])) {
			foreach ($statutoryInfo['govDeductions'] as $g) {
				$amt = isset($g['amount']) ? (float) $g['amount'] : 0.0;
				$govDeductionItems[] = [
					'id' => $g['id'] ?? 0,
					'type' => $g['type'] ?? null,
					'title' => $g['title'] ?? 'Gov Deduction',
					'amount' => round($amt, 2),
				];
				$sumGovDeductions += $amt;
			}
		}

		// Gov net salary as requested: basic salary + overtime - gov deductions (PF/ESIC/TDS/PT)
		$govNetSalaryCalculated =
			$presentSalary
			- $sumGovDeductions
			+ $extraOTAmount
			+ $otherPayments['overtimeAmount']
			+ $paidLeaveAmount;
		$govNetSalaryCalculated = round($govNetSalaryCalculated, 2);

		// Add government details to detailed payload (for dialog)
		$government = [
			'items' => $govDeductionItems,
			'presentSalary' => round($presentSalary, 2),
			'overtimeAmount' => round($otherPayments['overtimeAmount'], 2),
			'govNetSalary' => round($govNetSalaryCalculated, 2),
		];

		// Allowances per-item
		$allowances = [];
		$totalAllowances = 0.0;
		if ($salaryAllowances) {
			foreach ($salaryAllowances as $sa) {
				if ($sa->is_fixed == 1)
					$calAllowance = $sa->allowance_amount;
				else
					$calAllowance = ($salaryInfo['basicSalary'] * $sa->allowance_amount) / 100.0;

				$eAllowance = $calAllowance;

				if (isset($sa->deduct_allowance) && (int) $sa->deduct_allowance === 1 && $presenceInfo['absenceFactor'] > 0) {
					$eAllowance = $eAllowance * (1.0 - $presenceInfo['absenceFactor']);
				}

				$allowances[] = [
					'id' => $sa->allowance_id,
					'title' => $sa->allowance_title ?? $sa->title ?? 'Allowance',
					'is_fixed' => (int) $sa->is_fixed,
					'amount' => round($eAllowance, 2)
				];
				$totalAllowances += $eAllowance;
			}
		}

		// Statutory per-item
		$statutories = [];
		$statutoryRows = $this->Employees_model->set_employee_statutory_deductions($employee->user_id);
		$statutoryTotal = 0.0;
		if (!is_null($statutoryRows)) {
			foreach ($statutoryRows->result() as $sd) {
				// if ($sd->deduction_title != 'PT')
				// 	continue;

				if ($sd->is_fixed == 1)
					$stAmount = $sd->deduction_amount;
				else
					$stAmount = ($salaryInfo['basicSalary'] * $sd->deduction_amount) / 100.0;

				if (in_array($sd->statutory_options, [5, 6, 7, 8])) {

					if (!is_null($sd->range_from) || !is_null($sd->range_to)) {

						$from = is_null($sd->range_from) ? 0 : (float) $sd->range_from;
						$to = is_null($sd->range_to) ? PHP_INT_MAX : (float) $sd->range_to;

						$TotalSalaryForDeduction = $totalAllowances + $presentSalary + $otherPayments['commissionsAmount'] + $otherPayments['overtimeAmount'] + $otherPayments['otherPaymentsAmount'] + $otherPayments['shareOptionsAmount'];
						if (!($TotalSalaryForDeduction >= $from && $TotalSalaryForDeduction <= $to)) {
							continue;
						}
					}
				}
				if ($sd->statutory_options == 5 || $sd->statutory_options == 6) {
					$stAmount = ($salaryInfo['basicSalary'] * $sd->deduction_amount) / 100.0;
				} elseif ($sd->statutory_options == 8 || $sd->statutory_options == 7) {
					$stAmount = $sd->deduction_amount;
				}

				$singleSd = $stAmount;

				if (isset($sd->decrease_deduction) && (int) $sd->decrease_deduction === 1 && $presenceInfo['absenceFactor'] > 0) {
					$singleSd = $singleSd * (1.0 - $presenceInfo['absenceFactor']);
				}

				$statutories[] = [
					'id' => $sd->statutory_deductions_id,
					'title' => $sd->deduction_title ?? $sd->title ?? 'Statutory',
					'amount' => round($singleSd, 2)
				];
				$statutoryTotal += $singleSd;
			}
		}

		// Loans per-item
		$loans = [];
		$loanRows = $this->Employees_model->read_salary_loan_deductions($employee->user_id);
		$loanTotal = 0.0;
		if ($loanRows) {
			foreach ($loanRows as $lr) {
				$amount = $lr->loan_deduction_amount;

				$loans[] = [
					'id' => $lr->loan_deduction_id,
					'title' => $lr->loan_title ?? $lr->title ?? 'Loan',
					'amount' => round($amount, 2)
				];
				$loanTotal += $amount;
			}
		}

		// Commissions / overtime / other payments / share options (detailed)
		$commissions = [];
		$commissionsAmount = 0.0;
		$commissionRows = $this->Employees_model->getEmployeeMonthlyCommission($employee->user_id, $month_year);
		if ($commissionRows) {
			foreach ($commissionRows as $c) {
				$cal = ($c->is_fixed == 1) ? $c->commission_amount : ($salaryInfo['basicSalary'] * $c->commission_amount) / 100.0;
				$commissions[] = [
					'id' => $c->salary_commissions_id,
					'title' => $c->commission_title ?? $c->title ?? 'Commission',
					'amount' => round($cal, 2)
				];
				$commissionsAmount += $cal;
			}
		}

		// Overtime aggregated
		$overtimeList = [];
		$overtimeAmount = 0.0;
		$monthOvertime = $this->Overtime_request_model->getEmployeeMonthOvertime($employee->user_id, $month_year);
		if ($monthOvertime) {
			$otHrs = 0;
			$otMins = 0;
			foreach ($monthOvertime as $ot) {
				$parts = explode(':', $ot->total_hours);
				$otHrs += (int) $parts[0];
				$otMins += (int) $parts[1];
			}
			if ($otMins > 0)
				$otHrs += round($otMins / 60, 2);

			$overtimeRateRow = $this->Employees_model->getEmployeeOvertimeRate($employee->user_id);
			if ($overtimeRateRow)
				$rate = $overtimeRateRow->overtime_pay_rate;
			else {
				$weekHours = 44;
				$rate = round((12 * $employee->basic_salary) / (52 * $weekHours), 2);
				$rate *= 1.5;
			}
			if ($otHrs > 0)
				$overtimeAmount = round($otHrs * $rate, 2);

			if ($overtimeAmount > 0) {
				$overtimeList[] = [
					'id' => 0,
					'title' => 'Overtime (' . $otHrs . ' hrs)',
					'amount' => round($overtimeAmount, 2)
				];
			}
		}

		// Other payments
		$otherPayments = [];
		$otherPaymentsAmount = 0.0;
		$otherRows = $this->Employees_model->set_employee_other_payments($employee->user_id);
		if (!is_null($otherRows) && $otherRows->num_rows() > 0) {
			foreach ($otherRows->result() as $op) {
				$am = $op->payments_amount;

				$otherPayments[] = [
					'id' => $op->other_payments_id,
					'title' => $op->payments_title ?? 'Other Payment',
					'amount' => round($am, 2)
				];
				$otherPaymentsAmount += $am;
			}
		}

		// Share Options
		$shareOptions = [];
		$shareOptionsAmount = 0.0;
		$shareRows = $this->Employees_model->getEmployeeShareOptions($employee->user_id, $month_year);
		if ($shareRows) {
			$eebrAmount = 0;
			$erisAmount = 0;
			foreach ($shareRows as $s) {
				$scheme = $s->so_scheme;
				if ($scheme == 1) {
					$amount = ($s->price_date_of_excercise - $s->excercise_price) * $s->no_of_shares;
					$eebrAmount += $amount;
				} else {
					$taxExemptAmount = ($s->price_date_of_excercise - $s->price_date_of_grant) * $s->no_of_shares;
					$taxNoExemptAmount = ($s->price_date_of_grant - $s->excercise_price) * $s->no_of_shares;
					$erisAmount += ($taxExemptAmount + $taxNoExemptAmount);
				}
			}
			$shareOptionsAmount = round($eebrAmount + $erisAmount, 2);
			if ($shareOptionsAmount > 0) {
				$shareOptions[] = [
					'id' => 0,
					'title' => 'Share Options',
					'amount' => $shareOptionsAmount
				];
			}
		}

		// Contribution funds (detailed)
		$funds = [];
		$fundTotal = 0.0;
		$employeeContrib = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($employee->user_id);
		if ($employeeContrib) {
			$grossS = $salaryInfo['basicSalary'] + $totalAllowances + $commissionsAmount + $overtimeAmount + $otherPaymentsAmount + $shareOptionsAmount;
			$contributionId = $employeeContrib->contribution_id;
			$contributionAmount = $this->Contribution_fund_model->getContributionRate($grossS, $contributionId);
			$funds[] = [
				'id' => $contributionId,
				'title' => $employeeContrib->name ?? 'Self Help Contribution',
				'amount' => round($contributionAmount, 2)
			];
			$fundTotal += $contributionAmount;
		}
		$employeeAdditional = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($employee->user_id);
		if ($employeeAdditional) {
			$grossS = $salaryInfo['basicSalary'] + $totalAllowances + $commissionsAmount + $overtimeAmount + $otherPaymentsAmount + $shareOptionsAmount;
			$contributionId = $employeeAdditional->contribution_id;
			$contributionAmount = $this->Contribution_fund_model->getContributionRate($grossS, $contributionId);
			$funds[] = [
				'id' => $contributionId,
				'title' => $employeeAdditional->name ?? 'Add. Contribution',
				'amount' => round($contributionAmount, 2)
			];
			$fundTotal += $contributionAmount;
		}

		// Combined other payments for front-end (as previous code did)
		$combinedOtherPayments = array_merge($otherPayments, $shareOptions);

		// Meta + employee details (for dialog)
		$designation = $this->Designation_model->read_designation_information($employee->designation_id);
		$department = $this->Department_model->read_department_information($employee->department_id);

		$employee_details = [
			'name' => $employee->first_name . ' ' . $employee->last_name,
			'employee_id' => $employee->employee_id,
			'department' => $department ? $department[0]->department_name : '--',
			'designation' => $designation ? $designation[0]->designation_name : '--',
			'joining_date' => $this->Xin_model->set_date_format($employee->date_of_joining),
		];

		// Detailed return
		$detailed = [
			'employee_info' => $employee_details,
			'basicSalary' => round($presentSalary, 2),
			'netSalary' => round($netSalaryAmount, 2),
			'extraOTAmount' => round($extraOTAmount, 2),
			'allowances' => array_values($allowances),
			'statutories' => array_values($statutories),
			'loans' => array_values($loans),
			'commissions' => array_values($commissions),
			'overtime' => array_values($overtimeList),
			'otherPayments' => array_values($combinedOtherPayments),
			'funds' => array_values($funds),
			'government' => $government,
			'paidLeaveAmount' => round($paidLeaveAmount, 2),
			'meta' => $meta,
			'presence' => $presenceInfo,
		];
		return $detailed;
	}

	public function get_payslip_data()
	{
		$this->output->set_content_type('application/json');

		$session = $this->session->userdata('username');
		if (empty($session)) {
			echo json_encode(['error' => 'Session expired']);
			return;
		}

		$employee_id = $this->input->get('employee_id', true);
		$month_year = $this->input->get('month_year', true); // e.g. "02-2026"
		if (empty($employee_id) || empty($month_year)) {
			echo json_encode(['error' => 'Missing parameters']);
			return;
		}

		// load employee
		$empRows = $this->Xin_model->read_user_info($employee_id);
		if (!$empRows) {
			echo json_encode(['error' => 'Employee not found']);
			return;
		}
		$employee = $empRows[0];

		// Build detailed payload via helper
		$payslip = $this->build_payslip_data($employee, $month_year);

		if (isset($payslip['error'])) {
			echo json_encode(['error' => $payslip['error']]);
			return;
		}

		echo json_encode($payslip);
		return;
	}

	/**
	 * make_month_period
	 * @param string $monthYear e.g. "02-2026"
	 * @return array ['start' => DateTime, 'end' => DateTime, 'interval' => DateInterval]
	 */
	private function make_month_period(string $monthYear): array
	{
		$start = DateTime::createFromFormat('d-m-Y', '01-' . $monthYear);
		if (!$start)
			$start = new DateTime('first day of this month');
		$end = new DateTime($start->format('Y-m-t'));
		$interval = new DateInterval('P1D');
		return ['start' => $start, 'end' => $end, 'interval' => $interval];
	}

	/**
	 * get_holidays_for_period
	 * @param int $companyId
	 * @param DateTime $start
	 * @param DateTime $end
	 * @return array of 'Y-m-d' holiday dates
	 */
	private function get_holidays_for_period(int $companyId, DateTime $start, DateTime $end): array
	{
		$holidays = [];
		$interval = new DateInterval('P1D');
		$period = new DatePeriod(clone $start, $interval, (clone $end)->modify('+1 day'));
		foreach ($period as $d) {
			$dateIso = $d->format('d-m-Y');
			if ($this->Timesheet_model->is_holiday_on_date($companyId, $dateIso)) {
				$holidays[] = $d->format('Y-m-d');
			}
		}
		return $holidays;
	}

	/**
	 * get_leaves_for_period
	 * @param int $employeeId
	 * @param string $selectedMonthYear
	 * @param string $type 'paid'|'unpaid'
	 * @param object $officeShiftData
	 * @param array $holidays array of 'Y-m-d'
	 * @return array list of Y-m-d dates
	 */
	private function get_leaves_for_period(int $employeeId, string $selectedMonthYear, string $type, $officeShiftData, array $holidays = []): array
	{
		$result = [];
		if ($type === 'paid') {
			$rows = $this->Employees_model->getEmployeeMonthPaidLeaves($employeeId, $selectedMonthYear);
		} else {
			$rows = $this->Employees_model->getEmployeeMonthUnpaidLeaves($employeeId, $selectedMonthYear);
		}
		if (!$rows)
			return $result;

		foreach ($rows as $leave) {
			$start = new DateTime($leave->from_date);
			$end = new DateTime($leave->to_date);
			$period = new DatePeriod($start, new DateInterval('P1D'), (clone $end)->modify('+1 day'));
			foreach ($period as $d) {
				$dayName = strtolower($d->format('l'));
				// only count if day exists in shift
				if (!empty($officeShiftData->{$dayName . '_in_time'})) {
					if (in_array($d->format('Y-m-d'), $holidays))
						continue;
					$result[] = $d->format('Y-m-d');
				}
			}
		}
		return $result;
	}

	/**
	 * count_working_days
	 * returns int working days in month excluding holidays & off-days
	 */
	private function count_working_days(DateTime $start, DateTime $end, $officeShiftData, array $holidays = []): int
	{
		$count = 0;
		$interval = new DateInterval('P1D');
		$period = new DatePeriod(clone $start, $interval, (clone $end)->modify('+1 day'));
		foreach ($period as $d) {
			$dayKey = strtolower($d->format('l')) . '_in_time';
			if (empty($officeShiftData->{$dayKey}))
				continue;
			if (in_array($d->format('Y-m-d'), $holidays))
				continue;
			$count++;
		}
		return $count;
	}

	/**
	 * get_weekly_shift_minutes
	 * returns ['totalWeeklyShiftMinutes' => int, 'shiftWorkingDaysCount' => int]
	 */
	private function get_weekly_shift_minutes($officeShiftData): array
	{
		$weekDays = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
		$totalWeeklyShiftMinutes = 0;
		$shiftWorkingDaysCount = 0;
		foreach ($weekDays as $wd) {
			$inTime = $officeShiftData->{$wd . '_in_time'} ?? null;
			$outTime = $officeShiftData->{$wd . '_out_time'} ?? null;
			if (empty($inTime) || empty($outTime))
				continue;
			$shiftWorkingDaysCount++;
			$start = new DateTime($inTime);
			$end = new DateTime($outTime);
			if ($end <= $start)
				$end->modify('+1 day'); // night shift
			$intv = $start->diff($end);
			$dayMinutes = ($intv->h * 60) + $intv->i;
			$totalWeeklyShiftMinutes += $dayMinutes;
		}
		return ['totalWeeklyShiftMinutes' => $totalWeeklyShiftMinutes, 'shiftWorkingDaysCount' => $shiftWorkingDaysCount];
	}

	/**
	 * get_worked_and_overtime_seconds
	 * Returns ['workedSeconds' => int, 'overtimeSeconds' => int]
	 * preserves your original capping & logic
	 */
	private function get_worked_and_overtime_seconds($employee, string $selectedMonthYear, $officeShiftData): array
	{
		$totalWorkedSeconds = 0;
		$workedHoursResult = $this->Payroll_model->total_hours_worked($employee->user_id, DateTime::createFromFormat('m-Y', $selectedMonthYear)->format('Y-m'));
		if ($workedHoursResult) {
			foreach ($workedHoursResult->result() as $hw) {
				if (empty($hw->clock_in) || empty($hw->clock_out))
					continue;
				$in = new DateTime($hw->clock_in);
				$out = new DateTime($hw->clock_out);
				if ($out < $in)
					$out->modify('+1 day');
				$diff = $in->diff($out);
				$h = (int) $diff->format('%h');
				$m = (int) $diff->format('%i');
				$seconds = ($h * 3600) + ($m * 60);

				if ($employee->extra_hours_status != 1) {
					$officeShiftDay = strtolower(date('l', strtotime($hw->attendance_date)));
					$shiftIn = $officeShiftData->{$officeShiftDay . '_in_time'};
					$shiftOut = $officeShiftData->{$officeShiftDay . '_out_time'};
					if ($shiftIn != '' && $shiftOut != '') {
						$shiftInTime = new DateTime($hw->attendance_date . ' ' . $shiftIn);
						$shiftOutTime = new DateTime($hw->attendance_date . ' ' . $shiftOut);
						if ($shiftOutTime < $shiftInTime)
							$shiftOutTime->modify('+1 day');
						$shiftDiff = $shiftInTime->diff($shiftOutTime);
						$sh = (int) $shiftDiff->format('%h');
						$sm = (int) $shiftDiff->format('%i');
						$shiftSeconds = ($sh * 3600) + ($sm * 60);
						if ($seconds > $shiftSeconds)
							$seconds = $shiftSeconds;
					} else {
						$seconds = 0;
					}
				}
				$totalWorkedSeconds += $seconds;
			}
		}

		// overtime requests seconds
		$totalOvertimeSeconds = 0;
		$overtimeRequests = $this->Overtime_request_model->get_overtime_request_count($employee->user_id, $selectedMonthYear);
		if ($overtimeRequests) {
			foreach ($overtimeRequests as $otReq) {
				if (empty($otReq->request_clock_in) || empty($otReq->request_clock_out))
					continue;
				$reqIn = new DateTime($otReq->request_clock_in);
				$reqOut = new DateTime($otReq->request_clock_out);
				if ($reqOut < $reqIn)
					$reqOut->modify('+1 day');
				$diff = $reqIn->diff($reqOut);
				$h = (int) $diff->format('%h');
				$m = (int) $diff->format('%i');
				$seconds = ($h * 3600) + ($m * 60);
				$totalOvertimeSeconds += $seconds;
			}
		}

		return ['workedSeconds' => $totalWorkedSeconds, 'overtimeSeconds' => $totalOvertimeSeconds];
	}

	/**
	 * calculate_daily_and_basic_salary
	 * returns array with keys: basicSalary, dailySalary
	 */
	private function calculate_daily_and_basic_salary($employee, $totalDaysInMonth, $workingDaysInMonth, $shiftInfo, $workedInfo): array
	{

		$dailySalary = 0.0;
		$basicSalary = 0.0;
		// monthly employees
		if ($employee->wages_type == 1) {

			$basicSalary = $employee->basic_salary;

			if ($employee->calculation_type == 1) {
				$dailySalary = ($totalDaysInMonth > 0) ? ($basicSalary / 30) : 0;
			} else {
				$dailySalary = ($workingDaysInMonth > 0) ? ($basicSalary / $workingDaysInMonth) : 0;
			}
		}
		// hourly employees
		elseif ($employee->wages_type == 2) {
			$hourlyRate = $employee->basic_salary;
			$totalPaidHours = ($workedInfo['workedSeconds'] + $workedInfo['overtimeSeconds']) / 3600.0;
			$basicSalary = ($totalPaidHours > 0) ? round($totalPaidHours * $hourlyRate, 2) : 0;

			$totalWeekly = $shiftInfo['totalWeeklyShiftMinutes'] ?? 0;
			$shiftCount = $shiftInfo['shiftWorkingDaysCount'] ?? 0;
			if ($shiftCount > 0) {
				if ($employee->calculation_type == 1)
					$averageMinutesPerDay = $totalWeekly / 7.0;
				else
					$averageMinutesPerDay = $totalWeekly / max(1, $shiftCount);
				$averageHoursDecimal = $averageMinutesPerDay / 60.0;
				$dailySalary = $averageHoursDecimal * $hourlyRate;
			} else
				$dailySalary = 0;
		} else {
			$basicSalary = $employee->basic_salary;
			$dailySalary = ($totalDaysInMonth > 0) ? ($basicSalary / 30) : 0;
		}
		return ['basicSalary' => round($basicSalary, 2), 'dailySalary' => round($dailySalary, 2)];
	}

	/**
	 * count_presence
	 * returns array: noOfWorkingDays, holidaysCount, presentDays, absentDays, paidLeaveDays, etc.
	 */
	private function count_presence($employee, DateTime $monthStartDate, DateTime $monthEndDate, $officeShiftData): array
	{
		$interval = new DateInterval('P1D');
		$period = new DatePeriod(clone $monthStartDate, $interval, (clone $monthEndDate)->modify('+1 day'));
		$todayStamp = strtotime(date('Y-m-d'));
		$joiningStamp = !empty($employee->date_of_joining) ? strtotime($employee->date_of_joining) : null;

		$holidaysCount = 0;
		$noOfWorkingDays = 0;
		$presentDays = 0;
		$baseAbsentDays = 0;
		$days = [];

		foreach ($period as $d) {
			$dateIso = $d->format('d-m-Y');
			$dateStamp = $d->getTimestamp();
			$dayKey = strtolower($d->format('l')) . '_in_time';
			$isWorkingDay = !empty($officeShiftData->{$dayKey});
			$isHoliday = (bool) $this->Timesheet_model->is_holiday_on_date($employee->company_id, $dateIso);
			$leaveDateCheck = $this->Timesheet_model->leave_date_check($employee->user_id, $dateIso);
			$isLeave = $leaveDateCheck && $leaveDateCheck->num_rows() === 1;
			$checkIn = $this->Timesheet_model->attendance_first_in_check($employee->user_id, $dateIso);
			$hasClockIn = $checkIn->num_rows() > 0 && !empty($checkIn->row()->clock_in);

			if ($isHoliday) {
				$holidaysCount++;
			}

			if ($joiningStamp !== null && $dateStamp < $joiningStamp) {
				$days[] = ['type' => 'skip'];
				continue;
			}

			if ($dateStamp > $todayStamp) {
				$days[] = ['type' => 'skip'];
				continue;
			}

			if ($isWorkingDay && !$isHoliday) {
				$noOfWorkingDays++;
			}

			if ($hasClockIn) {
				$presentDays++;
				$days[] = ['type' => 'present'];
				continue;
			}

			if ($isLeave) {
				$days[] = ['type' => 'leave'];
				continue;
			}

			if ($isHoliday) {
				$days[] = ['type' => 'holiday'];
				continue;
			}

			if (!$isWorkingDay) {
				$days[] = ['type' => 'weekly_off'];
				continue;
			}

			$baseAbsentDays++;
			$days[] = ['type' => 'absent'];
		}

		// Sandwich rule: if holidays / weekly offs sit between two leave/absent anchors,
		// count those days as absent too.
		$sandwichDays = 0;
		$anchorIndexes = [];
		foreach ($days as $index => $dayInfo) {
			if (in_array($dayInfo['type'], ['leave', 'absent'], true)) {
				$anchorIndexes[] = $index;
			}
		}

		for ($i = 0; $i < count($anchorIndexes) - 1; $i++) {
			$startIndex = $anchorIndexes[$i];
			$endIndex = $anchorIndexes[$i + 1];

			$canApplySandwich = true;
			for ($j = $startIndex + 1; $j < $endIndex; $j++) {
				if (!in_array($days[$j]['type'], ['holiday', 'weekly_off'], true)) {
					$canApplySandwich = false;
					break;
				}
			}

			if (!$canApplySandwich) {
				continue;
			}

			for ($j = $startIndex + 1; $j < $endIndex; $j++) {
				$days[$j]['type'] = 'sandwich_absent';
				$sandwichDays++;
			}
		}
		// dd($days);
		$absentDays = $baseAbsentDays + $sandwichDays;

		// compute paidLeaveDays 
		$paidLeavesRows = $this->Employees_model->getEmployeeMonthPaidLeaves($employee->user_id, $monthStartDate->format('m-Y'));
		$paidLeaveDays = 0;
		if ($paidLeavesRows) {
			foreach ($paidLeavesRows as $leave) {
				$start = new DateTime($leave->from_date);
				$end = new DateTime($leave->to_date);
				$period = new DatePeriod($start, new DateInterval('P1D'), (clone $end)->modify('+1 day'));
				foreach ($period as $d) {
					$day = strtolower($d->format('l'));
					// if ($officeShiftData->{$day . '_in_time'} != '') {
					$paidLeaveDays += ($leave->is_half_day == 1 ? 0.5 : 1);
					// }
				}
			}
		}

		// compute unpaidLeaveDays (these count as unpaid absence)
		$unpaidLeavesRows = $this->Employees_model->getEmployeeMonthUnpaidLeaves($employee->user_id, $monthStartDate->format('m-Y'));
		$unpaidLeaveDays = 0;
		if ($unpaidLeavesRows) {
			foreach ($unpaidLeavesRows as $leave) {
				$start = new DateTime($leave->from_date);
				$end = new DateTime($leave->to_date);
				$period = new DatePeriod($start, new DateInterval('P1D'), (clone $end)->modify('+1 day'));
				foreach ($period as $d) {
					$unpaidLeaveDays += ($leave->is_half_day == 1 ? 0.5 : 1);
				}
			}
		}

		// Add unpaid leaves to absent count (they reduce salary)
		$absentDays += $unpaidLeaveDays;


		if ($employee->calculation_type == 1) {
			$noOfWorkingDays = date('t', $monthStartDate->getTimestamp());
		}

		// if ($presentDays == 0)	
		// 	$absenceFactor = 1;
		// else
		if ($presentDays == 0) {
			$absenceFactor = 1.0;
		} else
			$absenceFactor = ($noOfWorkingDays > 0) ? ($absentDays / $noOfWorkingDays) : 0.0;

		$absenceFactor = max(0.0, min(1.0, (float) $absenceFactor));

		// Add unpaidLeaveDays to returned payload
		return [
			'holidaysCount' => $holidaysCount,
			'noOfWorkingDays' => $noOfWorkingDays,
			'presentDays' => $presentDays,
			'absentDays' => $absentDays,
			'unpaidLeaveDays' => $unpaidLeaveDays ?? 0,
			'absenceFactor' => $absenceFactor,
			'paidLeaveDays' => $paidLeaveDays,
			'days' => $days,
		];
	}

	/**
	 * compute_allowances
	 * returns array: allowanceAmount, grossAllowanceAmount, grossOrdinaryWage, grossSdlBase, grossShgBase
	 */
	private function compute_allowances($employee, $selectedMonthYear, $basicSalary, $absenceFactor): array
	{
		$allowanceAmount = 0;
		$grossAllowanceAmount = 0;
		$grossOrdinaryWage = 0;
		$grossAdditionalWage = 0;
		$grossSdlBase = 0;
		$grossShgBase = 0;

		$grossOrdinaryWage += $basicSalary;
		$grossSdlBase += $basicSalary;
		$grossShgBase += $basicSalary;

		$salaryAllowances = $this->Employees_model->getEmployeeMonthlyAllowance($employee->user_id, $selectedMonthYear);
		if ($salaryAllowances) {
			foreach ($salaryAllowances as $sa) {
				if ($sa->is_fixed == 1) {
					$calAllowance = $sa->allowance_amount;
				} else {
					$calAllowance = ($basicSalary * $sa->allowance_amount) / 100.0;
				}


				$eAllowance = $calAllowance;


				if (isset($sa->deduct_allowance) && (int) $sa->deduct_allowance === 1 && $absenceFactor > 0) {
					$eAllowance = $eAllowance * (1.0 - $absenceFactor);
				}

				if (!empty($sa->salary_month)) {
					$grossAdditionalWage += $eAllowance;
				} else {
					$grossOrdinaryWage += $eAllowance;
					if (isset($sa->id) && $sa->id == 2)
						$grossAllowanceAmount = $eAllowance;
				}

				if (isset($sa->sdl) && $sa->sdl == 1)
					$grossSdlBase += $eAllowance;
				if (isset($sa->shg) && $sa->shg == 1)
					$grossShgBase += $eAllowance;

				$allowanceAmount += $eAllowance;
			}
		}

		return [
			'allowanceAmount' => $allowanceAmount,
			'grossAllowanceAmount' => $grossAllowanceAmount,
			'grossOrdinaryWage' => $grossOrdinaryWage,
			'grossAdditionalWage' => $grossAdditionalWage,
			'grossSdlBase' => $grossSdlBase,
			'grossShgBase' => $grossShgBase
		];
	}

	/**
	 * compute_statutory_deductions
	 * returns ['statutoryDeductionsAmount' => float]
	 */

	private function compute_statutory_deductions(
		$employee,
		$selectedMonthYear,
		$basicSalary,
		$absenceFactor
	): array {

		$total = 0;

		$rows = $this->Employees_model
			->set_employee_statutory_deductions($employee->user_id);


		if (!$rows) {
			return ['statutoryDeductionsAmount' => 0];
		}

		$presentSalary = $basicSalary;

		if ($absenceFactor > 0) {
			$presentSalary = $basicSalary * (1 - $absenceFactor);
		}
		$gov = [];
		foreach ($rows->result() as $sd) {
			// Base deduction amount
			if ($sd->is_fixed == 1) {
				$amount = $sd->deduction_amount;
			} else {
				$amount = ($basicSalary * $sd->deduction_amount) / 100;
			}


			if (in_array($sd->statutory_options, [5, 6, 7, 8])) {
				if (!is_null($sd->range_from) || !is_null($sd->range_to)) {


					$from = is_null($sd->range_from) ? 0 : (float) $sd->range_from;
					$to = is_null($sd->range_to) ? PHP_INT_MAX : (float) $sd->range_to;

					if (!($presentSalary >= $from && $presentSalary <= $to)) {
						continue;
					}
				}
			}

			if (
				isset($sd->decrease_deduction)
				&& (int) $sd->decrease_deduction === 1
				&& $absenceFactor > 0
			) {
				$amount = $amount * (1 - $absenceFactor);
			}

			if (in_array($sd->statutory_options, [5, 6, 7, 8])) {
				switch ($sd->statutory_options) {
					case 5: // esic
						$title = 'ESIC';
						break;
					case 6: // tds
						$title = 'TDS';
						break;
					case 7: // pf
						$title = 'PF';
						break;
					case 8: // pt
						$title = 'PT';
						break;
				}
				$gov[] = [
					'id' => $sd->statutory_deductions_id,
					'type' => $sd->statutory_options,
					'title' => $title,
					'amount' => round($amount, 2)
				];
			}

			$total += $amount;
		}
		return ['statutoryDeductionsAmount' => round($total, 2), 'govDeductions' => $gov];
	}


	/**
	 * compute_loan_deductions
	 */
	private function compute_loan_deductions($employee): float
	{
		$loanDeductionAmount = 0;
		$salaryLoanDeductions = $this->Employees_model->read_salary_loan_deductions($employee->user_id);
		$countLoanDeduction = $this->Employees_model->count_employee_deductions($employee->user_id);
		if ($countLoanDeduction > 0 && $salaryLoanDeductions) {
			foreach ($salaryLoanDeductions as $loanDed) {
				$erLoan = $loanDed->loan_deduction_amount;
				$loanDeductionAmount += $erLoan;
			}
		}
		return $loanDeductionAmount;
	}

	/**
	 * compute_commissions_shares_others
	 * returns array with commissionsAmount, shareOptionsAmount, otherPaymentsAmount, overtimeAmount
	 */
	private function compute_commissions_shares_others($employee, $selectedMonthYear, $basicSalary): array
	{
		$commissionsAmount = 0;
		$overtimeAmount = 0;
		$otherPaymentsAmount = 0;
		$shareOptionsAmount = 0;

		// commissions
		$commissions = $this->Employees_model->getEmployeeMonthlyCommission($employee->user_id, $selectedMonthYear);
		if ($commissions) {
			foreach ($commissions as $c) {
				if ($c->is_fixed == 1) {
					$calCommission = $c->commission_amount;
				} else {
					$calCommission = ($basicSalary * $c->commission_amount) / 100.0;
				}
				$eCommissions = $calCommission;
				if ($c->commission_type == 9)
					$commissionsAmount += $eCommissions;
				else
					$commissionsAmount += $eCommissions; // keep classification if needed elsewhere
			}
		}

		// overtime monthly
		$monthOvertime = $this->Overtime_request_model->getEmployeeMonthOvertime($employee->user_id, $selectedMonthYear);
		if ($monthOvertime) {
			$otHrs = 0;
			$otMins = 0;
			foreach ($monthOvertime as $ot) {
				$parts = explode(':', $ot->total_hours);
				$otHrs += (int) $parts[0];
				$otMins += (int) $parts[1];
			}
			if ($otMins > 0)
				$otHrs += round($otMins / 60, 2);

			$overtimeRateRow = $this->Employees_model->getEmployeeOvertimeRate($employee->user_id);
			if ($overtimeRateRow)
				$rate = $overtimeRateRow->overtime_pay_rate;
			else {
				$weekHours = 44;
				$rate = round((12 * $employee->basic_salary) / (52 * $weekHours), 2);
				$rate *= 1.5;
			}
			if ($otHrs > 0)
				$overtimeAmount = round($otHrs * $rate, 2);
		}

		// share options
		$shareOptions = $this->Employees_model->getEmployeeShareOptions($employee->user_id, $selectedMonthYear);
		if ($shareOptions) {
			$eebrAmount = 0;
			$erisAmount = 0;
			foreach ($shareOptions as $s) {
				$scheme = $s->so_scheme;
				if ($scheme == 1) {
					$priceDoe = $s->price_date_of_excercise;
					$priceEx = $s->excercise_price;
					$noShares = $s->no_of_shares;
					$amount = ($priceDoe - $priceEx) * $noShares;
					$eebrAmount += $amount;
				} else {
					$priceDoe = $s->price_date_of_excercise;
					$priceDog = $s->price_date_of_grant;
					$priceEx = $s->excercise_price;
					$noShares = $s->no_of_shares;
					$taxExemptAmount = ($priceDoe - $priceDog) * $noShares;
					$taxNoExemptAmount = ($priceDog - $priceEx) * $noShares;
					$erisAmount += $taxExemptAmount + $taxNoExemptAmount;
				}
			}
			$shareOptionsAmount = round($eebrAmount + $erisAmount, 2);
		}

		// other payments
		$countOtherPayments = $this->Employees_model->count_employee_other_payments($employee->user_id);
		$otherPayments = $this->Employees_model->set_employee_other_payments($employee->user_id);
		if ($countOtherPayments > 0 && $otherPayments) {
			foreach ($otherPayments->result() as $op) {
				$ePayments = $op->payments_amount;
				$otherPaymentsAmount += $ePayments;
			}
		}

		return [
			'commissionsAmount' => $commissionsAmount,
			'overtimeAmount' => $overtimeAmount,
			'otherPaymentsAmount' => $otherPaymentsAmount,
			'shareOptionsAmount' => $shareOptionsAmount
		];
	}

	/**
	 * compute_extra_ot_amount
	 * returns float
	 */
	private function compute_extra_ot_amount($employee, DateTime $monthStartDate, DateTime $monthEndDate, $officeShiftData, $salaryInfo, $presenceInfo): float
	{
		$totalExtraOtAmount = 0;

		if ($employee->extra_hours_status != 1)
			return 0;

		$interval = new DateInterval('P1D');
		$period = new DatePeriod(clone $monthStartDate, $interval, (clone $monthEndDate)->modify('+1 day'));
		foreach ($period as $d) {
			$attDate = $d->format('d-m-Y');
			$dayName = $d->format('l');
			$shiftIn = $officeShiftData->{strtolower($dayName) . '_in_time'};
			$shiftOut = $officeShiftData->{strtolower($dayName) . '_out_time'};
			if ($shiftOut == '')
				continue;
			$workingHourPerDay = $this->time_to_hours($shiftIn, $shiftOut);
			$dailyRate = ($presenceInfo['noOfWorkingDays'] > 0) ? (($salaryInfo['basicSalary'] + 0 /*grossAllowanceAmount not passed here*/) / $presenceInfo['noOfWorkingDays']) : 0;
			// NOTE: original code used $grossAllowanceAmount (you can extend the signature to pass it)
			$hourlySalaryRate = ($workingHourPerDay > 0) ? round($dailyRate / $workingHourPerDay, 2) : 0;
			$extraOt = $this->Timesheet_model->calculate_extra_ot($employee->user_id, $attDate, $shiftOut);
			$totalExtraOtAmount += round($extraOt * $hourlySalaryRate, 2);
		}

		return $totalExtraOtAmount;
	}

	/**
	 * compute_paid_leave_amount
	 */
	private function compute_paid_leave_amount($employee, $selectedMonthYear, $officeShiftData, $salaryInfo): float
	{
		// Monthly wages already include paid leave in basic salary.
		if (isset($employee->wages_type) && (int) $employee->wages_type === 1) {
			return 0.0;
		}

		$paidLeavesRows = $this->Employees_model->getEmployeeMonthPaidLeaves($employee->user_id, $selectedMonthYear);

		$paidLeaveDays = 0;
		if ($paidLeavesRows) {
			foreach ($paidLeavesRows as $leave) {
				$start = new DateTime($leave->from_date);
				$end = new DateTime($leave->to_date);
				$period = new DatePeriod($start, new DateInterval('P1D'), (clone $end)->modify('+1 day'));
				foreach ($period as $d) {
					$day = strtolower($d->format('l'));
					if ($officeShiftData->{$day . '_in_time'} != '') {
						$paidLeaveDays += ($leave->is_half_day == 1 ? 0.5 : 1);
					}
				}
			}
		}
		$dailyRate = isset($salaryInfo['dailySalary'])
			? (float) $salaryInfo['dailySalary']
			: 0;
		return round(($dailyRate * $paidLeaveDays), 2);
	}

	/**
	 * compute_absent_deduction
	 * preserve previous algorithm: compute grossPay and then absent deduction
	 */
	private function compute_absent_deduction(
		$basicSalary,
		$grossAllowanceAmount,
		$workingDaysInMonth,
		$paidLeaveDays,
		$holidaysCount,
		$noOfWorkingDays,
		$absentDays,
		$presentDays,
		$breakDownTotal = null
	): float {
		$salaryBase = 0.0;
		if ($breakDownTotal !== null && (float) $breakDownTotal > 0) {
			$salaryBase = (float) $breakDownTotal;
		} else {
			$salaryBase = (float) $basicSalary + (float) $grossAllowanceAmount;
		}

		$dailyDeduction = round($salaryBase / 30, 2);
		$effectiveAbsentDays = max(0, (float) $absentDays - (float) $paidLeaveDays);
		$absentDeduction = round($dailyDeduction * $effectiveAbsentDays, 2);

		if ((int) $presentDays === 0 && $effectiveAbsentDays > 0) {
			$absentDeduction = round($salaryBase, 2);
		}

		return $absentDeduction;
	}

	/**
	 * compute_cpf_shg_sdl
	 * Keep existing business logic (copied and slightly modularized).
	 * returns array with keys: cpfEmployee, shgTotal (deductions)
	 */
	private function compute_cpf_shg_sdl($employee, $basicSalary, $allowancesInfo, $grossOrdinaryWage, $otherPayments)
	{
		$result = ['cpfEmployee' => 0, 'shgTotal' => 0];

		// Age & CPF (same code as earlier)
		$empDob = date("Y-m-d", strtotime($employee->date_of_birth));
		$dob = new DateTime($empDob);
		$refDate = new DateTime('01-' . $this->input->get("month_year"));
		$age = $dob->diff($refDate);
		$ageYear = $age->y;
		$ageMonth = $age->m;

		$ageUptoRow = $this->Cpf_options_model->get_option_value('emp_upto_age');
		$ageAboveRow = $this->Cpf_options_model->get_option_value('emp_above_age');
		$ordinaryWageCapRow = $this->Cpf_options_model->get_option_value('ordinary_wage_cap');

		$ageUpto = $ageUptoRow ? $ageUptoRow->option_value : 0;
		$ageAbove = $ageAboveRow ? $ageAboveRow->option_value : 0;
		$ordinaryWageCap = $ordinaryWageCapRow ? $ordinaryWageCapRow->option_value : 0;

		if ($ageMonth > 0)
			$ageYear++;

		$ageFrom = $ageTo = null;
		if ($ageYear < $ageUpto) {
			$ageFrom = null;
			$ageTo = $ageYear;
		} elseif ($ageYear > $ageUpto && $ageYear <= $ageAbove) {
			$ageFrom = $ageYear;
			$ageTo = $ageYear;
		} elseif ($ageYear > $ageAbove) {
			$ageFrom = $ageYear;
			$ageTo = null;
		}

		$cpfEmployee = 0;
		$imStatus = $this->Employees_model->getEmployeeImmigrationStatus($employee->user_id);
		$cpfContribution = '';
		if ($imStatus) {
			$immigrationId = $imStatus->immigration_id;
			if ($immigrationId == 2) {
				$issueDate = $imStatus->issue_date;
				$iDate = new DateTime($issueDate);
				$now = new DateTime();
				$prAge = $iDate->diff($now);
				$prAgeYear = $prAge->y;
				$prAgeMonth = $prAge->m;
				if ($prAgeYear == 0 && $prAgeMonth > 0) {
					$cpfContribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($ageYear, 2, $ageFrom, $ageTo, 1);
				} elseif ($prAgeYear == 1 && $prAgeMonth > 0) {
					$cpfContribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($ageYear, 2, $ageFrom, $ageTo, 2);
				} elseif ($prAgeYear >= 2) {
					$cpfContribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($ageYear, 2, $ageFrom, $ageTo, 1);
				}
			} elseif ($immigrationId == 1) {
				$cpfContribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($ageYear, 1, $ageFrom, $ageTo);
			}

			if ($immigrationId == 1 || $immigrationId == 2) {
				if ($cpfContribution) {
					$totalCpfContribution = $cpfContribution->total_cpf;
					$employeeContributionRate = $cpfContribution->contribution_employee;
					$ordinaryWage = $grossOrdinaryWage;
					$ow = ($ordinaryWage > $ordinaryWageCap) ? $ordinaryWageCap : $ordinaryWage;
					$additionalWage = isset($allowancesInfo['grossAdditionalWage']) ? $allowancesInfo['grossAdditionalWage'] : 0;

					$cpfTotalOw = round(($totalCpfContribution * $ow) / 100);
					$cpfTotalAw = round(($totalCpfContribution * $additionalWage) / 100);

					$cpfEmployeeOw = floor(($employeeContributionRate * $ow) / 100);
					$cpfEmployeeAw = floor(($employeeContributionRate * $additionalWage) / 100);

					$totalCpf = $cpfTotalOw + $cpfTotalAw;
					$cpfEmployee = $cpfEmployeeOw + $cpfEmployeeAw;

					$result['cpfEmployee'] = number_format((float) $cpfEmployee, 2, '.', '');
				}
			}
		}

		// SHG contributions
		$employeeContributions = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($employee->user_id);
		$shgTotal = 0;
		if ($employeeContributions) {
			$grossS = isset($allowancesInfo['grossShgBase']) ? $allowancesInfo['grossShgBase'] : 0;
			$contributionId = $employeeContributions->contribution_id;
			$contributionAmount = $this->Contribution_fund_model->getContributionRate($grossS, $contributionId);
			$shgTotal += $contributionAmount;
		}

		$employeeAdditionalShg = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($employee->user_id);
		if ($employeeAdditionalShg) {
			$grossS = isset($allowancesInfo['grossShgBase']) ? $allowancesInfo['grossShgBase'] : 0;
			$contributionId = $employeeAdditionalShg->contribution_id;
			$contributionAmount = $this->Contribution_fund_model->getContributionRate($grossS, $contributionId);
			$shgTotal += $contributionAmount;
		}

		$result['shgTotal'] = $shgTotal;

		return $result;
	}

	/* ==================================================================
	 * END Payslip list - generate_payslip view
	 * ================================================================== */

	/* ==================================================================
	 * Start Payslip Add Model - generate_payslip view
	 * ================================================================== */
	public function dialog_make_payment()
	{
		$employee_id = $this->input->get('employee_id');
		$pay_date = $this->input->get('pay_date');

		if (!$employee_id || !$pay_date) {
			show_error('Missing parameters', 400);
		}

		// Fetch Payment Methods for the dropdown
		$data = [
			'employee_id' => $employee_id,
			'pay_date' => $pay_date,
			'payment_methods' => $this->Xin_model->get_payment_method()->result()
		];

		$this->load->view('admin/payroll/dialog_make_payment', $data);
	}
	/**
	 * AJAX POST: add_pay_monthly
	 * Accepts the dialog form payload, parses dynamic mp-field keys, saves a payslip entry.
	 */
	// Validate and add info in database > add monthly payment
	public function add_pay_monthly()
	{
		// 1. Basic Setup & Validation
		$session = $this->session->userdata('username');
		if (empty($session)) {
			return $this->output(['error' => 'Session expired. Please login again.']);
		}
		if (!has_access('314')) {
			$Return = array('result' => '', 'error' => 'You do not have permission to access this page.', 'csrf_hash' => '');
			$this->output($Return);
			exit;
		}
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => $this->security->get_csrf_hash());

		$employee_id = $this->input->post('employee_id');
		$month_year = $this->input->post('month_year'); // Format: 02-2026
		$payment_date = date('Y-m-d');

		if (!$employee_id || !$month_year) {
			$Return['error'] = $this->lang->line('xin_error_msg');
			$this->output($Return);
			exit;
		}

		// 2. Duplicate Entry Check
		// Check if payslip already exists for this employee and month
		$check_exist = $this->Payroll_model->read_make_payment_payslip_check($employee_id, $month_year);
		if ($check_exist->num_rows() > 0) {
			$Return['error'] = 'Payment for this month has already been generated.';
			$this->output($Return);
			exit;
		}

		// Fetch Employee Data for snapshots
		$user_info = $this->Xin_model->read_user_info($employee_id);
		if (!$user_info) {
			$Return['error'] = 'Employee not found.';
			$this->output($Return);
			exit;
		}
		$user_data = $user_info[0];

		// 3. Prepare Main Payslip Data
		$basic_salary = (float) $this->input->post('basic_salary');
		$gross_salary = (float) $this->input->post('gross_salary');
		$net_salary = (float) $this->input->post('net_salary');
		$payment_method = (int) $this->input->post('payment_method');
		$comments = $this->input->post('payment_note');

		// Calculate totals from the form inputs for the main table summary columns
		$total_allowance = 0;
		$total_commission = 0;
		$total_loan = 0;
		$total_overtime = 0;
		$total_statutory = 0;
		$total_other = 0;

		foreach ($this->input->post() as $key => $val) {
			$val = (float) $val;
			if (strpos($key, 'allowance_') === 0)
				$total_allowance += $val;
			if (strpos($key, 'overtime_') === 0)
				$total_overtime += $val;
			if (strpos($key, 'commission_') === 0)
				$total_commission += $val;
			if (strpos($key, 'loan_') === 0)
				$total_loan += $val;
			if (strpos($key, 'statutory_') === 0)
				$total_statutory += $val;
			if (strpos($key, 'other_') === 0)
				$total_other += $val;
			// if (strpos($key, 'extra_ot_') === 0) $total_overtime += $val; 
		}
		// Handle Manual Adjustments
		$manual_add = (float) $this->input->post('manual_additions') ?? 0.00;
		$manual_ded = (float) $this->input->post('manual_deductions') ?? 0.00;

		// Add manual additions to "Other Payments" total
		$total_other += $manual_add;
		// Add manual deductions to "Statutory" total
		$total_statutory += $manual_ded;

		$payslip_key = random_string('alnum', 40);

		// 4. Start Database Transaction
		$this->db->trans_begin();

		$main_data = array(
			'payslip_key' => $payslip_key,
			'employee_id' => $employee_id,
			'department_id' => $user_data->department_id,
			'company_id' => $user_data->company_id,
			'location_id' => $user_data->location_id,
			'designation_id' => $user_data->designation_id,
			'salary_month' => $month_year,
			'wages_type' => $user_data->wages_type,
			'payslip_type' => 'monthly',
			'basic_salary' => $basic_salary,
			'daily_wages' => 0,
			'is_half_monthly_payroll' => 0,
			'total_allowances' => $total_allowance,
			'total_commissions' => $total_commission,
			'total_statutory_deductions' => $total_statutory,
			'total_other_payments' => $total_other,
			'total_loan' => $total_loan,
			'total_overtime' => $total_overtime,
			'extra_hours_amount' => $this->input->post('extra_ot_0') ? (float) $this->input->post('extra_ot_0') : 0.00,
			'gross_salary' => $gross_salary,
			'net_salary' => $net_salary,
			'payment_method' => $payment_method,
			'present_days' => $this->input->post('present_days') ? (float) $this->input->post('present_days') : 0,
			'absent_days' => $this->input->post('absent_days') ? (float) $this->input->post('absent_days') : 0,
			'pay_comments' => $comments,
			'is_payment' => 1,
			'status' => 1,
			'year_to_date' => $payment_date,
			'created_at' => date('Y-m-d H:i:s'),
			'gov_overtime_amount' => $this->input->post('gov_overtime_0') ? (float) $this->input->post('gov_overtime_0') : 0.00,
			'gov_net_salary' => $this->input->post('mp_gov_net_salary') ? (float) $this->input->post('mp_gov_net_salary') : 0.00,
			'paid_leave_amount' => $this->input->post('paid_leave_0') ? (float) $this->input->post('paid_leave_0') : 0.00,
		);

		$payslip_id = $this->Payroll_model->add_salary_payslip($main_data);

		if (!$payslip_id) {
			$this->db->trans_rollback();
			$Return['error'] = 'Failed to create payslip record.';
			$this->output($Return);
			exit;
		}

		// 5. Process Child Tables (Dynamic Data)

		// A. Allowances
		foreach ($this->input->post() as $key => $val) {
			if (strpos($key, 'allowance_') === 0 && (float) $val > 0) {
				$id_part = str_replace('allowance_', '', $key);
				$allowance_info = $this->db->get_where('xin_salary_allowances', ['allowance_id' => $id_part])->row();
				$title = $allowance_info ? $allowance_info->allowance_title : 'Allowance';

				$this->Payroll_model->add_salary_payslip_allowances([
					'payslip_id' => $payslip_id,
					'employee_id' => $employee_id,
					'allowance_title' => $title,
					'allowance_amount' => (float) $val,
					'salary_month' => $month_year,
					'created_at' => date('Y-m-d H:i:s')
				]);
			}
		}

		// B. Commissions
		foreach ($this->input->post() as $key => $val) {
			if (strpos($key, 'commission_') === 0 && (float) $val > 0) {
				$id_part = str_replace('commission_', '', $key);
				// We need the type ID for the table
				$this->Payroll_model->add_salary_payslip_commissions([
					'payslip_id' => $payslip_id,
					'employee_id' => $employee_id,
					'commission_id' => $id_part, // Assuming ID is passed in key
					'commission_amount' => (float) $val,
					'salary_month' => $month_year,
					'created_at' => date('Y-m-d H:i:s')
				]);
			}
		}

		// C. Loans
		foreach ($this->input->post() as $key => $val) {
			if (strpos($key, 'loan_') === 0 && (float) $val > 0) {
				$id_part = str_replace('loan_', '', $key);
				$loan_info = $this->db->get_where('xin_salary_loan_deductions', ['loan_deduction_id' => $id_part])->row();
				$title = $loan_info ? $loan_info->loan_deduction_title : 'Loan';

				$this->Payroll_model->add_salary_payslip_loan([
					'payslip_id' => $payslip_id,
					'employee_id' => $employee_id,
					'loan_title' => $title,
					'loan_amount' => (float) $val,
					'salary_month' => $month_year,
					'created_at' => date('Y-m-d H:i:s')
				]);

				// Optional: Update Loan Paid Amount in master table if required
				// $this->Payroll_model->update_loan_paid_amount($id_part, $val);
			}
		}

		// D. Statutory Deductions
		foreach ($this->input->post() as $key => $val) {
			if (strpos($key, 'statutory_') === 0 && (float) $val > 0) {
				$id_part = str_replace('statutory_', '', $key);
				$stat_info = $this->db->get_where('xin_salary_statutory_deductions', ['statutory_deductions_id' => $id_part])->row();
				$title = $stat_info ? $stat_info->deduction_title : 'Statutory Deduction';

				$this->Payroll_model->add_salary_payslip_statutory_deductions([
					'payslip_id' => $payslip_id,
					'employee_id' => $employee_id,
					'deduction_title' => $title,
					'deduction_amount' => (float) $val,
					'salary_month' => $month_year,
					'created_at' => date('Y-m-d H:i:s'),
					'is_gov' => in_array($stat_info->statutory_options, [5, 6, 7, 8]) ? 1 : 0
				]);
			}
		}

		// E. Overtime (Aggregate)
		if ($total_overtime > 0) {
			$this->Payroll_model->add_salary_payslip_overtime([
				'payslip_id' => $payslip_id,
				'employee_id' => $employee_id,
				'overtime_salary_month' => $month_year,
				'overtime_no_of_days' => 0, // Calculate if needed
				'overtime_hours' => 0, // Calculate if needed
				'overtime_rate' => 0,
				'total_overtime' => $total_overtime,
				'created_at' => date('Y-m-d H:i:s')
			]);
		}

		// F. Contribution Funds (SDL, SINDA, etc)
		foreach ($this->input->post() as $key => $val) {
			if (strpos($key, 'fund_') === 0 && (float) $val > 0) {
				$id_part = str_replace('fund_', '', $key);
				$this->Contribution_fund_model->setContributionPayslip([
					'payslip_id' => $payslip_id,
					'contribution_id' => $id_part,
					'contribution_amount' => (float) $val
				]);
			}
		}

		// G. Other Payments
		foreach ($this->input->post() as $key => $val) {
			if (strpos($key, 'other_') === 0 && (float) $val > 0) {
				$id_part = str_replace('other_', '', $key);
				$other_info = $this->db->get_where('xin_salary_other_payments', ['other_payments_id' => $id_part])->row();
				$title = $other_info ? $other_info->payments_title : 'Other Payment';

				$this->Payroll_model->add_salary_payslip_other_payments([
					'payslip_id' => $payslip_id,
					'employee_id' => $employee_id,
					'payments_title' => $title,
					'payments_amount' => (float) $val,
					'salary_month' => $month_year,
					'created_at' => date('Y-m-d H:i:s')
				]);
			}
		}

		// if ($manual_add > 0) {
		// 	$this->Payroll_model->add_salary_payslip_other_payments([
		// 		'payslip_id' => $payslip_id,
		// 		'employee_id' => $employee_id,
		// 		'payments_title' => 'Manual Adjustment (Addition)',
		// 		'payments_amount' => $manual_add,
		// 		'salary_month' => $month_year,
		// 		'created_at' => date('Y-m-d H:i:s')
		// 	]);
		// }
		// if ($manual_ded > 0) {
		// 	$this->Payroll_model->add_salary_payslip_statutory_deductions([
		// 		'payslip_id' => $payslip_id,
		// 		'employee_id' => $employee_id,
		// 		'deduction_title' => 'Manual Adjustment (Deduction)',
		// 		'deduction_amount' => $manual_ded,
		// 		'salary_month' => $month_year,
		// 		'created_at' => date('Y-m-d H:i:s')
		// 	]);
		// }

		// 6. Final Commit
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$Return['error'] = 'Database error during transaction.';
		} else {
			$this->db->trans_commit();
			$Return['result'] = $this->lang->line('xin_success_payment_paid');
		}

		$this->output($Return);
		exit;
	}

	/* ==================================================================
	 * End Payslip Add Model - generate_payslip view
	 * ================================================================== */
	/* ==================================================================
	 * Start Payslip History
	 * ================================================================== */

	public function download_payment_history_pdf()
	{
		// Load view as HTML
		$html = $this->load->view('admin/payroll/payment_history_pdf', [], true);

		// Dompdf options
		$options = new \Dompdf\Options();
		$options->set('isHtml5ParserEnabled', true);
		$options->set('isRemoteEnabled', true);

		// Create Dompdf instance
		$dompdf = new \Dompdf\Dompdf($options);

		// Load HTML
		$dompdf->loadHtml($html);

		// Paper settings
		$dompdf->setPaper('A4', 'portrait');

		// Render PDF
		$dompdf->render();

		// Download / Preview
		$dompdf->stream(
			"payment_history.pdf",
			["Attachment" => false] // false = open in browser
		);
	}

	public function payment_history()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->lang->line('xin_payslip_history');
		$data['all_employees'] = $this->Xin_model->all_employees();
		$data['breadcrumbs'] = $this->lang->line('xin_payslip_history');
		$data['path_url'] = 'payment_history';
		$data['get_all_companies'] = $this->Xin_model->get_companies();
		if (has_access('37')) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/payroll/payment_history", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	public function payment_history_list()
	{
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/payroll/payment_history", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		if ($this->input->get("ihr") == 'true' && has_access('36.3')) {
			if ($this->input->get("company_id") == 0 && $this->input->get("location_id") == 0 && $this->input->get("department_id") == 0) {
				if ($this->input->get("salary_month") == '') {
					$history = $this->Payroll_model->all_employees_payment_history();
				} else {
					$history = $this->Payroll_model->all_employees_payment_history_month($this->input->get("salary_month"));
				}
			} else if ($this->input->get("company_id") != 0 && $this->input->get("location_id") == 0 && $this->input->get("department_id") == 0) {
				if ($this->input->get("salary_month") == '') {
					$history = $this->Payroll_model->get_company_payslip_history($this->input->get("company_id"));
				} else {
					$history = $this->Payroll_model->get_company_payslip_history_month($this->input->get("company_id"), $this->input->get("salary_month"));
				}
			} else if ($this->input->get("company_id") != 0 && $this->input->get("location_id") != 0 && $this->input->get("department_id") == 0) {
				if ($this->input->get("salary_month") == '') {
					$history = $this->Payroll_model->get_company_location_payslips($this->input->get("company_id"), $this->input->get("location_id"));
				} else {
					$history = $this->Payroll_model->get_company_location_payslips_month($this->input->get("company_id"), $this->input->get("location_id"), $this->input->get("salary_month"));
				}
			} else if ($this->input->get("company_id") != 0 && $this->input->get("location_id") != 0 && $this->input->get("department_id") != 0) {
				if ($this->input->get("salary_month") == '') {
					$history = $this->Payroll_model->get_company_location_department_payslips($this->input->get("company_id"), $this->input->get("location_id"), $this->input->get("department_id"));
				} else {
					$history = $this->Payroll_model->get_company_location_department_payslips_month($this->input->get("company_id"), $this->input->get("location_id"), $this->input->get("department_id"), $this->input->get("salary_month"));
				}
			}/*else if($this->input->get("company_id")!=0 && $this->input->get("location_id")!=0 && $this->input->get("department_id")!=0 && $this->input->get("designation_id")!=0){
$history = $this->Payroll_model->get_company_location_department_designation_payslips($this->input->get("company_id"),$this->input->get("location_id"),$this->input->get("department_id"),$this->input->get("designation_id"));
}*/
		} else {
			if (has_access('36.3')) {
				$history = $this->Payroll_model->employees_payment_history();
			} else {
				if (has_access('36.3')) {
					$history = $this->Payroll_model->get_company_payslips($user_info[0]->company_id);
				} else {
					$history = $this->Payroll_model->get_payroll_slip($session['user_id']);
				}
			}
		}
		$data = array();

		foreach ($history->result() as $r) {

			// get addd by > template
			$user = $this->Xin_model->read_user_info($r->employee_id);
			// user full name
			if (!is_null($user)) {
				$full_name = $user[0]->first_name . ' ' . $user[0]->last_name;
				$emp_link = $user[0]->employee_id;

				$dt = DateTime::createFromFormat('m-Y', $r->salary_month);
				$month_payment = $dt->format('F, Y');

				$p_amount = $this->Xin_model->currency_sign($r->net_salary);

				// get date > created at > and format
				$created_at = $this->Xin_model->set_date_format($r->created_at);
				// get designation
				$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
				if (!is_null($designation)) {
					$designation_name = $designation[0]->designation_name;
				} else {
					$designation_name = '--';
				}
				// department
				$department = $this->Department_model->read_department_information($user[0]->department_id);
				if (!is_null($department)) {
					$department_name = $department[0]->department_name;
				} else {
					$department_name = '--';
				}
				$department_designation = $designation_name . ' (' . $department_name . ')';
				// get company
				$company = $this->Xin_model->read_company_info($user[0]->company_id);
				if (!is_null($company)) {
					$comp_name = $company[0]->name;
				} else {
					$comp_name = '--';
				}
				// bank account
				$bank_account = $this->Employees_model->get_employee_bank_account_last($user[0]->user_id);
				if (!is_null($bank_account)) {
					$account_number = $bank_account[0]->account_number;
				} else {
					$account_number = '--';
				}
				$payslip = (has_access('36.1') ? '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '">
								<a href="' . site_url() . 'admin/payroll/payslip/id/' . $r->payslip_key . '">
									<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light">
										<span class="fa fa-arrow-circle-right"></span>
									</button>
								</a>
							</span>' : '') .
					(has_access('36.1') ? '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_download') . '">
								<a target="_blank" href="' . site_url() . 'admin/payroll/pdf_create/p/' . $r->payslip_key . '">
									<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light">
										<span class="fa fa-download"></span>
									</button>
								</a>
							</span>' : '') .
					(has_access('313') ? '<button class="btn icon-btn btn-xs btn-danger delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->payslip_id . '">
								<span class="fa fa-trash"></span>
							</button>' : '');

				$ifull_name = nl2br($full_name . "\r\n <small class='text-muted'><i>" . $this->lang->line('xin_employees_id') . ': ' . $emp_link . "<i></i></i></small>\r\n <small class='text-muted'><i>" . $department_designation . '<i></i></i></small>');
				$data[] = array(
					$payslip,
					strtoupper($full_name),
					$comp_name,
					$account_number,
					$p_amount,
					$month_payment,
					$created_at,
				);
			}
		} // if employee available

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $history->num_rows(),
			"recordsFiltered" => $history->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	public function payslip_delete()
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		if (!has_access('313')) {
			$Return = array('result' => '', 'error' => 'You do not have permission to access this page.', 'csrf_hash' => '');
			$this->output($Return);
			exit;
		}
		/* Define return | here result is used to return user data and error for error message */
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$id = $this->uri->segment(4);
		$Return['csrf_hash'] = $this->security->get_csrf_hash();
		$result = $this->Payroll_model->delete_record($id);
		if (isset($id)) {
			$this->Payroll_model->delete_payslip_allowances_items($id);
			$this->Payroll_model->delete_payslip_commissions_items($id);
			$this->Payroll_model->delete_payslip_other_payment_items($id);
			$this->Payroll_model->delete_payslip_statutory_deductions_items($id);
			$this->Payroll_model->delete_payslip_overtime_items($id);
			$this->Payroll_model->delete_payslip_loan_items($id);
			$this->Contribution_fund_model->delete_contribution_payslip($id);
			$this->Cpf_payslip_model->delete_cpf_payslip($id);
			$this->Payroll_model->delete_payslip_share_options($id);
			$this->Payroll_model->delete_payslip_leave_deduction($id);
			$Return['result'] = $this->lang->line('xin_hr_payslip_deleted');
		} else {
			$Return['error'] = $this->lang->line('xin_error_msg');
		}
		$this->output($Return);
	}
	public function pdf_create()
	{
		if (!has_access('36.1')) {
			$Return = array('result' => '', 'error' => 'You do not have permission to access this page.', 'csrf_hash' => '');
			$this->output($Return);
			exit;
		}
		$system = $this->Xin_model->read_setting_info(1);
		// create new PDF document
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

		$key = $this->uri->segment(5);
		$payment = $this->Payroll_model->read_salary_payslip_info_key($key);

		if (is_null($payment)) {
			redirect('admin/payroll/generate_payslip');
		}
		$user = $this->Xin_model->read_user_info($payment[0]->employee_id);
		if (!$user) {
			redirect('admin/payroll/generate_payslip');
		}

		// if password generate option enable
		if ($system[0]->is_payslip_password_generate == 1) {
			/**
			 * Protect PDF from being printed, copied or modified. In order to being viewed, the user needs
			 * to provide password as selected format in settings module.
			 */
			if ($system[0]->payslip_password_format == 'dateofbirth') {
				$password_val = date("dmY", strtotime($user[0]->date_of_birth));
			} else if ($system[0]->payslip_password_format == 'contact_no') {
				$password_val = $user[0]->contact_no;
			} else if ($system[0]->payslip_password_format == 'full_name') {
				$password_val = $user[0]->first_name . $user[0]->last_name;
			} else if ($system[0]->payslip_password_format == 'email') {
				$password_val = $user[0]->email;
			} else if ($system[0]->payslip_password_format == 'password') {
				$password_val = $user[0]->password;
			} else if ($system[0]->payslip_password_format == 'user_password') {
				$password_val = $user[0]->username . $user[0]->password;
			} else if ($system[0]->payslip_password_format == 'employee_id') {
				$password_val = $user[0]->employee_id;
			} else if ($system[0]->payslip_password_format == 'employee_id_password') {
				$password_val = $user[0]->employee_id . $user[0]->password;
			} else if ($system[0]->payslip_password_format == 'dateofbirth_name') {
				$dob = date("dmY", strtotime($user[0]->date_of_birth));
				$fname = $user[0]->first_name;
				$lname = $user[0]->last_name;
				$password_val = $dob . $fname[0] . $lname[0];
			}
			$pdf->SetProtection(array('print', 'copy', 'modify'), $password_val, $password_val, 0, null);
		}

		$companyContext = $this->get_pdf_company_context($user[0]->company_id);
		$company_name = $companyContext['company_name'];
		$c_info_address = $companyContext['company_address'];
		$c_info_email = $companyContext['company_email'];
		$c_info_phone = $companyContext['company_phone'];
		$company_logo = $companyContext['company_logo'];

		// Set up PDF header
		$header_string = "$c_info_address \n" . $this->lang->line('xin_phone') . " : $c_info_phone | " . $this->lang->line('dashboard_email') . " : $c_info_email \n";
		$pdf->SetCreator('HRSALE');
		$pdf->SetAuthor('HRSALE');
		$pdf->SetHeaderData($company_logo, 15, $company_name, $header_string);
		$pdf->setHeaderFont(array('helvetica', '', 11.5));
		$pdf->setFooterFont(array('helvetica', '', 9));
		$pdf->SetMargins(15, 40, 15);
		$pdf->SetHeaderMargin(10);
		$pdf->SetFooterMargin(10);
		$pdf->SetAutoPageBreak(TRUE, 25);
		$pdf->setImageScale(1.25);
		$pdf->SetTitle($company_name . ' - ' . $this->lang->line('xin_print_payslip'));
		$pdf->setFontSubsetting(true);
		$pdf->SetFont('dejavusans', '', 10, '', true);
		$pdf->AddPage();

		$data = $this->prepare_payslip_pdf_data($payment[0], $user[0], false);
		$data['company_name'] = $company_name;
		$data['company_address'] = $c_info_address;

		// Load the HTML from the view file

		$html = $this->load->view('admin/payroll/payslip_pdf_template', $data, TRUE);

		// Write HTML content to PDF
		$pdf->writeHTML($html, true, false, false, false, '');

		// ---------------------------------------------------------
		// Close and output PDF document
		$fname = strtolower($user[0]->first_name . '_' . $user[0]->last_name);
		$pay_month = strtolower(date("M_Y", strtotime('01-' . $payment[0]->salary_month)));

		ob_start();
		$pdf->Output('payslip_' . $fname . '_' . $pay_month . '.pdf', 'I');
		ob_end_flush();
	}
	public function payslip()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		if (!has_access('36.1')) {
			$Return = array('result' => '', 'error' => 'You do not have permission to access this page.', 'csrf_hash' => '');
			$this->output($Return);
			exit;

		}
		//$data['title'] = $this->Xin_model->site_title();
		$key = $this->uri->segment(5);

		$result = $this->Payroll_model->read_salary_payslip_info_key($key);
		// echo '<pre>'; print_r($result); exit;
		if (is_null($result)) {
			redirect('admin/payroll/generate_payslip');
		}
		$p_method = '';
		/*$payment_method = $this->Xin_model->read_payment_method($result[0]->payment_method);
		if(!is_null($payment_method)){
		  $p_method = $payment_method[0]->method_name;
		} else {
		  $p_method = '--';
		}*/
		// get addd by > template
		$user = $this->Xin_model->read_user_info($result[0]->employee_id);
		// user full name
		if (!is_null($user)) {
			$first_name = $user[0]->first_name;
			$last_name = $user[0]->last_name;
		} else {
			$first_name = '--';
			$last_name = '--';
		}
		// get designation
		$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
		if (!is_null($designation)) {
			$designation_name = $designation[0]->designation_name;
		} else {
			$designation_name = '--';
		}

		// department
		$department = $this->Department_model->read_department_information($user[0]->department_id);
		if (!is_null($department)) {
			$department_name = $department[0]->department_name;
		} else {
			$department_name = '--';
		}
		//$department_designation = $designation[0]->designation_name.'('.$department[0]->department_name.')';
		$data['all_employees'] = $this->Xin_model->all_employees();
		$data = array(
			'title' => $this->lang->line('xin_payroll_employee_payslip') . ' | ' . $this->Xin_model->site_title(),
			'first_name' => $first_name,
			'last_name' => $last_name,
			'employee_id' => $user[0]->employee_id,
			'euser_id' => $user[0]->user_id,
			'contact_no' => $user[0]->contact_no,
			'date_of_joining' => $user[0]->date_of_joining,
			'department_name' => $department_name,
			'designation_name' => $designation_name,
			'date_of_joining' => $user[0]->date_of_joining,
			'profile_picture' => $user[0]->profile_picture,
			'gender' => $user[0]->gender,
			'make_payment_id' => $result[0]->payslip_id,
			'wages_type' => $result[0]->wages_type,
			'payment_date' => $result[0]->salary_month,
			'year_to_date' => $result[0]->year_to_date,
			'basic_salary' => $result[0]->basic_salary,
			'daily_wages' => $result[0]->daily_wages,
			'payment_method' => $p_method,
			'total_allowances' => $result[0]->total_allowances,
			'total_loan' => $result[0]->total_loan,
			'total_overtime' => $result[0]->total_overtime,
			'total_commissions' => $result[0]->total_commissions,
			'total_statutory_deductions' => $result[0]->total_statutory_deductions,
			'total_other_payments' => $result[0]->total_other_payments,
			'net_salary' => $result[0]->net_salary,
			'other_payment' => $result[0]->other_payment,
			'payslip_key' => $result[0]->payslip_key,
			'payslip_type' => $result[0]->payslip_type,
			'hours_worked' => $result[0]->hours_worked,
			'pay_comments' => $result[0]->pay_comments,
			'is_payment' => $result[0]->is_payment,
			'approval_status' => $result[0]->status,
			'gross_salary' => $result[0]->gross_salary,
			'absent_deduction' => $result[0]->absent_deduction,
			'paid_leave_amount' => $result[0]->paid_leave_amount,
			'extra_hours' => $result[0]->extra_hours,
			'extra_hours_amount' => $result[0]->extra_hours_amount
		);
		$data['breadcrumbs'] = $this->lang->line('xin_payroll_employee_payslip');
		$data['path_url'] = 'payslip';

		//cpf
		$cpf_result = $this->Cpf_payslip_model->getCpfByPayslipId($result[0]->payslip_id);
		if ($cpf_result) {
			$data['cpf_employer'] = round($cpf_result->ow_cpf_employer + $cpf_result->aw_cpf_employer, 2);
			$data['cpf_employee'] = round($cpf_result->ow_cpf_employee + $cpf_result->aw_cpf_employee, 2);
		}

		//Contribution funds
		$contribution = $this->Contribution_fund_model->getContributionPayslip($result[0]->payslip_id);
		if ($contribution) {
			$contribution_fund = array();
			foreach ($contribution as $i => $c) {
				if ($c->contribution_id != 5) {
					$contribution_fund[$i]['contribution_id'] = $c->contribution_id;
					$contribution_fund[$i]['contribution'] = $c->contribution;
					$contribution_fund[$i]['contribution_amount'] = $c->contribution_amount;
				}
			}
			$data['contribution_fund'] = $contribution_fund;
		}

		//leave deduction
		$leave_deduction = $this->Payroll_model->getLeaveDeductionPayslip($result[0]->payslip_id);
		if ($leave_deduction) {
			$data['leave_deduction'] = round($leave_deduction[0]->total_leave_amount, 2);
		}
		// echo '<pre>'; print_r($data); exit;
		if (!empty($session)) {
			if ($result[0]->payslip_type == 'hourly') {
				$data['subview'] = $this->load->view("admin/payroll/hourly_payslip", $data, TRUE);
			} else {
				$data['subview'] = $this->load->view("admin/payroll/payslip", $data, TRUE);
			}
			$this->load->view('admin/layout/pms/layout_pms', $data); //page load
		} else {
			redirect('admin/');
		}
	}
	/* ==================================================================
	 * End Payslip History
	 * ================================================================== */
	/* ==================================================================
	 * Start Government Payslip  
	 * ================================================================== */
	public function gov_payment_history()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = 'Gov Payslip';
		$data['all_employees'] = $this->Xin_model->all_employees();
		$data['breadcrumbs'] = $this->lang->line('xin_payslip_history');
		$data['path_url'] = 'gov_payment_history';
		$data['get_all_companies'] = $this->Xin_model->get_companies();
		if (has_access('32.2')) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/payroll/gov_payment_history", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}
	public function gov_payment_history_list()
	{
		$data['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/payroll/gov_payment_history", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));

		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		if ($this->input->get("ihr") == 'true' && has_access('32.2.3')) {
			if ($this->input->get("company_id") == 0 && $this->input->get("location_id") == 0 && $this->input->get("department_id") == 0) {
				if ($this->input->get("salary_month") == '') {
					$history = $this->Payroll_model->all_employees_payment_history();
				} else {
					$history = $this->Payroll_model->all_employees_payment_history_month($this->input->get("salary_month"));
				}
			} else if ($this->input->get("company_id") != 0 && $this->input->get("location_id") == 0 && $this->input->get("department_id") == 0) {
				if ($this->input->get("salary_month") == '') {
					$history = $this->Payroll_model->get_company_payslip_history($this->input->get("company_id"));
				} else {
					$history = $this->Payroll_model->get_company_payslip_history_month($this->input->get("company_id"), $this->input->get("salary_month"));
				}
			} else if ($this->input->get("company_id") != 0 && $this->input->get("location_id") != 0 && $this->input->get("department_id") == 0) {
				if ($this->input->get("salary_month") == '') {
					$history = $this->Payroll_model->get_company_location_payslips($this->input->get("company_id"), $this->input->get("location_id"));
				} else {
					$history = $this->Payroll_model->get_company_location_payslips_month($this->input->get("company_id"), $this->input->get("location_id"), $this->input->get("salary_month"));
				}
			} else if ($this->input->get("company_id") != 0 && $this->input->get("location_id") != 0 && $this->input->get("department_id") != 0) {
				if ($this->input->get("salary_month") == '') {
					$history = $this->Payroll_model->get_company_location_department_payslips($this->input->get("company_id"), $this->input->get("location_id"), $this->input->get("department_id"));
				} else {
					$history = $this->Payroll_model->get_company_location_department_payslips_month($this->input->get("company_id"), $this->input->get("location_id"), $this->input->get("department_id"), $this->input->get("salary_month"));
				}
			}/*else if($this->input->get("company_id")!=0 && $this->input->get("location_id")!=0 && $this->input->get("department_id")!=0 && $this->input->get("designation_id")!=0){
$history = $this->Payroll_model->get_company_location_department_designation_payslips($this->input->get("company_id"),$this->input->get("location_id"),$this->input->get("department_id"),$this->input->get("designation_id"));
}*/
		} else {

			if (has_access('32.2.3')) {
				$history = $this->Payroll_model->employees_payment_history();
			} else {
				if (has_access('32.2.3')) {
					$history = $this->Payroll_model->get_company_payslips($user_info[0]->company_id);
				} else {
					$history = $this->Payroll_model->get_payroll_slip($session['user_id']);
				}
			}
		}
		$data = array();

		foreach ($history->result() as $r) {

			// get addd by > template
			$user = $this->Xin_model->read_user_info($r->employee_id);
			// user full name
			if (!is_null($user)) {
				$full_name = $user[0]->first_name . ' ' . $user[0]->last_name;
				$emp_link = $user[0]->employee_id;

				$dt = DateTime::createFromFormat('m-Y', $r->salary_month);
				$month_payment = $dt->format('F, Y');

				$p_amount = $this->Xin_model->currency_sign($r->gov_net_salary);

				// get date > created at > and format
				$created_at = $this->Xin_model->set_date_format($r->created_at);
				// get designation
				$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
				if (!is_null($designation)) {
					$designation_name = $designation[0]->designation_name;
				} else {
					$designation_name = '--';
				}
				// department
				$department = $this->Department_model->read_department_information($user[0]->department_id);
				if (!is_null($department)) {
					$department_name = $department[0]->department_name;
				} else {
					$department_name = '--';
				}
				$department_designation = $designation_name . ' (' . $department_name . ')';
				// get company
				$company = $this->Xin_model->read_company_info($user[0]->company_id);
				if (!is_null($company)) {
					$comp_name = $company[0]->name;
				} else {
					$comp_name = '--';
				}
				// bank account
				$bank_account = $this->Employees_model->get_employee_bank_account_last($user[0]->user_id);
				if (!is_null($bank_account)) {
					$account_number = $bank_account[0]->account_number;
				} else {
					$account_number = '--';
				}
				$payslip = has_access('32.2.1') ? '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_download') . '">
								<a target="_blank" href="' . site_url() . 'admin/payroll/gov_pdf_create/p/' . $r->payslip_key . '">
									<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light">
										<span class="fa fa-download"></span>
									</button>
								</a>
							</span>' : '';
				// <span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '">
				// 	<a href="' . site_url() . 'admin/payroll/gov_payslip/id/' . $r->payslip_key . '">
				// 		<button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light">
				// 			<span class="fa fa-arrow-circle-right"></span>
				// 		</button>
				// 	</a>
				// </span>
				// <button class="btn icon-btn btn-xs btn-danger delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->payslip_id . '">
				// 	<span class="fa fa-trash"></span>
				// </button>';

				$ifull_name = nl2br($full_name . "\r\n <small class='text-muted'><i>" . $this->lang->line('xin_employees_id') . ': ' . $emp_link . "<i></i></i></small>\r\n <small class='text-muted'><i>" . $department_designation . '<i></i></i></small>');
				$data[] = array(
					$payslip,
					strtoupper($full_name),
					$comp_name,
					$account_number,
					$p_amount,
					$month_payment,
					$created_at,
				);
			}
		} // if employee available

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $history->num_rows(),
			"recordsFiltered" => $history->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}
	public function gov_pdf_create()
	{
		$system = $this->Xin_model->read_setting_info(1);
		// create new PDF document
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

		$key = $this->uri->segment(5);
		$payment = $this->Payroll_model->read_salary_payslip_info_key($key);

		if (is_null($payment)) {
			redirect('admin/payroll/gov_payment_history');
		}
		$user = $this->Xin_model->read_user_info($payment[0]->employee_id);
		if (!$user) {
			redirect('admin/payroll/gov_payment_history');
		}

		// if password generate option enable
		if ($system[0]->is_payslip_password_generate == 1) {
			/**
			 * Protect PDF from being printed, copied or modified. In order to being viewed, the user needs
			 * to provide password as selected format in settings module.
			 */
			if ($system[0]->payslip_password_format == 'dateofbirth') {
				$password_val = date("dmY", strtotime($user[0]->date_of_birth));
			} else if ($system[0]->payslip_password_format == 'contact_no') {
				$password_val = $user[0]->contact_no;
			} else if ($system[0]->payslip_password_format == 'full_name') {
				$password_val = $user[0]->first_name . $user[0]->last_name;
			} else if ($system[0]->payslip_password_format == 'email') {
				$password_val = $user[0]->email;
			} else if ($system[0]->payslip_password_format == 'password') {
				$password_val = $user[0]->password;
			} else if ($system[0]->payslip_password_format == 'user_password') {
				$password_val = $user[0]->username . $user[0]->password;
			} else if ($system[0]->payslip_password_format == 'employee_id') {
				$password_val = $user[0]->employee_id;
			} else if ($system[0]->payslip_password_format == 'employee_id_password') {
				$password_val = $user[0]->employee_id . $user[0]->password;
			} else if ($system[0]->payslip_password_format == 'dateofbirth_name') {
				$dob = date("dmY", strtotime($user[0]->date_of_birth));
				$fname = $user[0]->first_name;
				$lname = $user[0]->last_name;
				$password_val = $dob . $fname[0] . $lname[0];
			}
			$pdf->SetProtection(array('print', 'copy', 'modify'), $password_val, $password_val, 0, null);
		}

		$companyContext = $this->get_pdf_company_context($user[0]->company_id);
		$company_name = $companyContext['company_name'];
		$c_info_address = $companyContext['company_address'];
		$c_info_email = $companyContext['company_email'];
		$c_info_phone = $companyContext['company_phone'];
		$company_logo = $companyContext['company_logo'];

		// Set up PDF header
		$header_string = "$c_info_address \n" . $this->lang->line('xin_phone') . " : $c_info_phone | " . $this->lang->line('dashboard_email') . " : $c_info_email \n";
		$pdf->SetCreator('HRSALE');
		$pdf->SetAuthor('HRSALE');
		$pdf->SetHeaderData($company_logo, 15, $company_name, $header_string);
		$pdf->setHeaderFont(array('helvetica', '', 11.5));
		$pdf->setFooterFont(array('helvetica', '', 9));
		$pdf->SetMargins(15, 40, 15);
		$pdf->SetHeaderMargin(10);
		$pdf->SetFooterMargin(10);
		$pdf->SetAutoPageBreak(TRUE, 25);
		$pdf->setImageScale(1.25);
		$pdf->SetTitle($company_name . ' - ' . $this->lang->line('xin_print_payslip'));
		$pdf->setFontSubsetting(true);
		$pdf->SetFont('dejavusans', '', 10, '', true);
		$pdf->AddPage();

		$data = $this->prepare_payslip_pdf_data($payment[0], $user[0], true);
		$data['company_name'] = $company_name;
		$data['company_address'] = $c_info_address;

		// Load the HTML from the view file

		$html = $this->load->view('admin/payroll/payslip_pdf_template', $data, TRUE);

		// Write HTML content to PDF
		$pdf->writeHTML($html, true, false, false, false, '');

		// ---------------------------------------------------------
		// Close and output PDF document
		$fname = strtolower($user[0]->first_name . '_' . $user[0]->last_name);
		$pay_month = strtolower(date("M_Y", strtotime('01-' . $payment[0]->salary_month)));

		ob_start();
		$pdf->Output('payslip_' . $fname . '_' . $pay_month . '.pdf', 'I');
		ob_end_flush();
	}

	private function get_pdf_company_context(int $companyId): array
	{
		$context = [
			'company_name' => '--',
			'company_address' => '--',
			'company_email' => '--',
			'company_phone' => '--',
			'company_logo' => ''
		];

		$company = $this->Xin_model->read_company_info($companyId);
		if (!$company || !isset($company[0])) {
			return $context;
		}

		$row = $company[0];
		$context['company_name'] = $row->name ?? '--';
		$context['company_address'] = trim(($row->address_1 ?? '') . ' ' . ($row->address_2 ?? '') . ', ' . ($row->city ?? '') . ' - ' . ($row->zipcode ?? ''));
		$context['company_email'] = $row->email ?? '--';
		$context['company_phone'] = $row->contact_number ?? '--';
		$context['company_logo'] = !empty($row->logo) ? '/../../../../../uploads/company/' . $row->logo : '';

		if ($context['company_address'] === ',  -') {
			$context['company_address'] = '--';
		}

		return $context;
	}

	private function calculate_leave_days_in_month($leaveRows, DateTime $monthStart, DateTime $monthEnd): float
	{
		if (!$leaveRows || !is_array($leaveRows)) {
			return 0.0;
		}

		$totalDays = 0.0;
		foreach ($leaveRows as $leave) {
			$from = DateTime::createFromFormat('d-m-Y', $leave->from_date ?? '') ?: null;
			$to = DateTime::createFromFormat('d-m-Y', $leave->to_date ?? '') ?: null;

			if (!$from || !$to) {
				continue;
			}

			if ($to < $monthStart || $from > $monthEnd) {
				continue;
			}

			$effectiveFrom = ($from < $monthStart) ? clone $monthStart : clone $from;
			$effectiveTo = ($to > $monthEnd) ? clone $monthEnd : clone $to;

			$days = (float) $effectiveFrom->diff($effectiveTo)->days + 1;
			if (!empty($leave->is_half_day) && (int) $leave->is_half_day === 1) {
				$days = 0.5;
			}

			$totalDays += $days;
		}

		return round($totalDays, 2);
	}

	private function prepare_payslip_pdf_data($payment, $user, bool $isGov = false): array
	{
		$data = [];
		$data['employee_name'] = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
		$data['employee_code'] = $user->employee_id ?? '--';
		$data['doj'] = !empty($user->date_of_joining) ? date('d-m-Y', strtotime($user->date_of_joining)) : '--';
		$data['dob'] = !empty($user->date_of_birth) ? date('d-m-Y', strtotime($user->date_of_birth)) : '--';
		$data['city'] = $user->city ?? '----';
		$data['pan'] = $user->pan ?? '----';
		$data['father_name'] = $user->father_name ?? '----';

		$designation = $this->Designation_model->read_designation_information($user->designation_id);
		$data['designation'] = (!is_null($designation) && isset($designation[0])) ? $designation[0]->designation_name : '--';

		$data['uan_number'] = !empty($user->uaz) ? $user->uaz : 'N/A';
		$data['esic_number'] = !empty($user->esip) ? $user->esip : 'N/A';

		$bank_account = $this->Employees_model->get_employee_bank_account_last($user->user_id);
		if (!is_null($bank_account) && isset($bank_account[0])) {
			$data['bank_name'] = $bank_account[0]->bank_name;
			$data['bank_account_no'] = $bank_account[0]->account_number;
			$data['bank_ifsc_code'] = $bank_account[0]->bank_code;
		} else {
			$data['bank_name'] = '--';
			$data['bank_account_no'] = '--';
			$data['bank_ifsc_code'] = '--';
		}

		$monthStart = DateTime::createFromFormat('d-m-Y', '01-' . $payment->salary_month);
		if (!$monthStart) {
			$monthStart = new DateTime('first day of this month');
		}
		$monthEnd = new DateTime($monthStart->format('Y-m-t'));

		$data['pay_summary_month'] = $monthStart->format('M-y');
		$data['payment_date'] = !empty($payment->created_at) ? date('d-m-Y', strtotime($payment->created_at)) : date('d-m-Y');
		$data['monthly_working_day'] = (float) ($payment->present_days + $payment->absent_days);
		$data['working_day_attended'] = (float) $payment->present_days;

		$paidLeaves = $this->Employees_model->getEmployeeMonthPaidLeaves((int) $payment->employee_id, $payment->salary_month);
		$unpaidLeaves = $this->Employees_model->getEmployeeMonthUnpaidLeaves((int) $payment->employee_id, $payment->salary_month);

		$paidLeaveDays = $this->calculate_leave_days_in_month($paidLeaves, $monthStart, $monthEnd);
		$unpaidLeaveDays = $this->calculate_leave_days_in_month($unpaidLeaves, $monthStart, $monthEnd);
		$data['total_leave_taken'] = number_format($paidLeaveDays + $unpaidLeaveDays, 2, '.', '');

		$earnedTaken = 0.0;
		$sickTaken = 0.0;
		if ($paidLeaves && is_array($paidLeaves)) {
			foreach ($paidLeaves as $leave) {
				$leaveDays = $this->calculate_leave_days_in_month([$leave], $monthStart, $monthEnd);
				if (stripos((string) ($leave->type_name ?? ''), 'sick') !== false) {
					$sickTaken += $leaveDays;
				} else {
					$earnedTaken += $leaveDays;
				}
			}
		}

		$earnedBalance = null;
		$sickBalance = null;
		$yearLeaves = $this->Employees_model->getEmployeeLeaves((int) $payment->employee_id);
		if ($yearLeaves && $yearLeaves->num_rows() > 0) {
			foreach ($yearLeaves->result() as $leaveType) {
				$typeName = strtolower((string) $leaveType->type_name);
				if (strpos($typeName, 'sick') !== false) {
					$sickBalance = (float) $leaveType->no_of_leaves;
				}
				if (strpos($typeName, 'earned') !== false) {
					$earnedBalance = (float) $leaveType->no_of_leaves;
				}
			}
		}

		$data['earned_leave_balance'] = $earnedBalance !== null ? number_format(max($earnedBalance - $earnedTaken, 0), 2, '.', '') : '-';
		$data['sick_leave_balance'] = $sickBalance !== null ? number_format(max($sickBalance - $sickTaken, 0), 2, '.', '') : '-';

		$joinDate = !empty($user->date_of_joining) ? DateTime::createFromFormat('Y-m-d', date('Y-m-d', strtotime($user->date_of_joining))) : null;
		if ($joinDate) {
			$days = $joinDate->diff($monthEnd)->days + 1;
			$data['total_working_days_since_joining'] = max((int) $days, 0);
		} else {
			$data['total_working_days_since_joining'] = '-';
		}

		$earnings = [];
		$basicAmount = (float) $payment->basic_salary;
		if (!$isGov) {
			$basicAmount -= (float) $payment->absent_deduction;
		}
		$earnings['Basic Salary'] = round($basicAmount, 2);

		if (!$isGov) {
			$allowances = $this->Employees_model->set_employee_allowances_payslip($payment->payslip_id);
			if ($allowances && $allowances->num_rows() > 0) {
				foreach ($allowances->result() as $sl_allowances) {
					$earnings[$sl_allowances->allowance_title] = (float) $sl_allowances->allowance_amount;
				}
			}
		}

		$overtime = $this->Employees_model->set_employee_overtime_payslip($payment->payslip_id);
		$overtime_total = 0.0;
		if ($overtime && $overtime->num_rows() > 0) {
			foreach ($overtime->result() as $ot) {
				$overtime_total += (float) $ot->total_overtime;
			}
		}
		if ($overtime_total > 0) {
			$earnings['Overtime'] = round($overtime_total, 2);
		}

		if ((float) $payment->extra_hours_amount > 0) {
			$earnings['Extra Hours'] = (float) $payment->extra_hours_amount;
		}

		if (!$isGov) {
			$commissions = $this->Employees_model->set_employee_commissions_payslip($payment->payslip_id);
			if ($commissions && $commissions->num_rows() > 0) {
				foreach ($commissions->result() as $sl_commissions) {
					$earnings[$sl_commissions->commission_title] = (float) $sl_commissions->commission_amount;
				}
			}

			$other_payments = $this->Employees_model->set_employee_other_payments_payslip($payment->payslip_id);
			if ($other_payments && $other_payments->num_rows() > 0) {
				foreach ($other_payments->result() as $op) {
					$earnings[$op->payments_title] = (float) $op->payments_amount;
				}
			}

			$share_option = $this->Payroll_model->getShareOptionPayslip($payment->payslip_id);
			if ($share_option && (float) $share_option->amount > 0) {
				$earnings['Share Options'] = (float) $share_option->amount;
			}
		}

		if ((float) $payment->paid_leave_amount > 0) {
			$earnings['Paid Leave'] = (float) $payment->paid_leave_amount;
		}

		$deductions = [];
		$stat_deduct = $this->Employees_model->set_employee_statutory_deductions_payslip($payment->payslip_id);
		if ($stat_deduct && $stat_deduct->num_rows() > 0) {
			foreach ($stat_deduct->result() as $sd) {
				if ($isGov && isset($sd->is_gov) && (int) $sd->is_gov === 0) {
					continue;
				}
				$deductions[$sd->deduction_title] = (float) $sd->deduction_amount;
			}
		}

		if (!$isGov) {
			$loan = $this->Employees_model->set_employee_deductions_payslip($payment->payslip_id);
			$loan_total = 0.0;
			if ($loan && $loan->num_rows() > 0) {
				foreach ($loan->result() as $ln) {
					$loan_total += (float) $ln->loan_amount;
				}
			}

			if ($loan_total > 0) {
				$deductions['Loan/Advance'] = round($loan_total, 2);
			}
		}

		$data['earnings'] = $earnings;
		$data['deductions'] = $deductions;
		$data['gross_earnings'] = round(array_sum($earnings), 2);
		$data['total_deductions'] = round(array_sum($deductions), 2);
		$data['net_payable'] = $isGov ? (float) $payment->gov_net_salary : (float) $payment->net_salary;

		return $data;
	}
	public function gov_payslip()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		//$data['title'] = $this->Xin_model->site_title();
		$key = $this->uri->segment(5);

		$result = $this->Payroll_model->read_salary_payslip_info_key($key);
		// echo '<pre>'; print_r($result); exit;
		if (is_null($result)) {
			redirect('admin/payroll/generate_payslip');
		}
		$p_method = '';
		/*$payment_method = $this->Xin_model->read_payment_method($result[0]->payment_method);
		if(!is_null($payment_method)){
		  $p_method = $payment_method[0]->method_name;
		} else {
		  $p_method = '--';
		}*/
		// get addd by > template
		$user = $this->Xin_model->read_user_info($result[0]->employee_id);
		// user full name
		if (!is_null($user)) {
			$first_name = $user[0]->first_name;
			$last_name = $user[0]->last_name;
		} else {
			$first_name = '--';
			$last_name = '--';
		}
		// get designation
		$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
		if (!is_null($designation)) {
			$designation_name = $designation[0]->designation_name;
		} else {
			$designation_name = '--';
		}

		// department
		$department = $this->Department_model->read_department_information($user[0]->department_id);
		if (!is_null($department)) {
			$department_name = $department[0]->department_name;
		} else {
			$department_name = '--';
		}
		//$department_designation = $designation[0]->designation_name.'('.$department[0]->department_name.')';
		$data['all_employees'] = $this->Xin_model->all_employees();
		$data = array(
			'title' => $this->lang->line('xin_payroll_employee_payslip') . ' | ' . $this->Xin_model->site_title(),
			'first_name' => $first_name,
			'last_name' => $last_name,
			'employee_id' => $user[0]->employee_id,
			'euser_id' => $user[0]->user_id,
			'contact_no' => $user[0]->contact_no,
			'date_of_joining' => $user[0]->date_of_joining,
			'department_name' => $department_name,
			'designation_name' => $designation_name,
			'date_of_joining' => $user[0]->date_of_joining,
			'profile_picture' => $user[0]->profile_picture,
			'gender' => $user[0]->gender,
			'make_payment_id' => $result[0]->payslip_id,
			'wages_type' => $result[0]->wages_type,
			'payment_date' => $result[0]->salary_month,
			'year_to_date' => $result[0]->year_to_date,
			'basic_salary' => $result[0]->basic_salary,
			'daily_wages' => $result[0]->daily_wages,
			'payment_method' => $p_method,
			'total_allowances' => $result[0]->total_allowances,
			'total_loan' => $result[0]->total_loan,
			'total_overtime' => $result[0]->total_overtime,
			'total_commissions' => $result[0]->total_commissions,
			'total_statutory_deductions' => $result[0]->total_statutory_deductions,
			'total_other_payments' => $result[0]->total_other_payments,
			'net_salary' => $result[0]->net_salary,
			'other_payment' => $result[0]->other_payment,
			'payslip_key' => $result[0]->payslip_key,
			'payslip_type' => $result[0]->payslip_type,
			'hours_worked' => $result[0]->hours_worked,
			'pay_comments' => $result[0]->pay_comments,
			'is_payment' => $result[0]->is_payment,
			'approval_status' => $result[0]->status,
			'gross_salary' => $result[0]->gross_salary,
			'absent_deduction' => $result[0]->absent_deduction,
			'paid_leave_amount' => $result[0]->paid_leave_amount,
			'extra_hours' => $result[0]->extra_hours,
			'extra_hours_amount' => $result[0]->extra_hours_amount
		);
		$data['breadcrumbs'] = $this->lang->line('xin_payroll_employee_payslip');
		$data['path_url'] = 'payslip';

		//cpf
		$cpf_result = $this->Cpf_payslip_model->getCpfByPayslipId($result[0]->payslip_id);
		if ($cpf_result) {
			$data['cpf_employer'] = round($cpf_result->ow_cpf_employer + $cpf_result->aw_cpf_employer, 2);
			$data['cpf_employee'] = round($cpf_result->ow_cpf_employee + $cpf_result->aw_cpf_employee, 2);
		}

		//Contribution funds
		$contribution = $this->Contribution_fund_model->getContributionPayslip($result[0]->payslip_id);
		if ($contribution) {
			$contribution_fund = array();
			foreach ($contribution as $i => $c) {
				if ($c->contribution_id != 5) {
					$contribution_fund[$i]['contribution_id'] = $c->contribution_id;
					$contribution_fund[$i]['contribution'] = $c->contribution;
					$contribution_fund[$i]['contribution_amount'] = $c->contribution_amount;
				}
			}
			$data['contribution_fund'] = $contribution_fund;
		}

		//leave deduction
		$leave_deduction = $this->Payroll_model->getLeaveDeductionPayslip($result[0]->payslip_id);
		if ($leave_deduction) {
			$data['leave_deduction'] = round($leave_deduction[0]->total_leave_amount, 2);
		}
		// echo '<pre>'; print_r($data); exit;
		if (!empty($session)) {
			if ($result[0]->payslip_type == 'hourly') {
				$data['subview'] = $this->load->view("admin/payroll/hourly_payslip", $data, TRUE);
			} else {
				$data['subview'] = $this->load->view("admin/payroll/payslip", $data, TRUE);
			}
			$this->load->view('admin/layout/pms/layout_pms', $data); //page load
		} else {
			redirect('admin/');
		}
	}
	/* ==================================================================
	 * End Government Payslip  
	 * ================================================================== */




























	// pay monthly > create payslip
	public function pay_salary()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('employee_id');
		// get addd by > template
		$user = $this->Xin_model->read_user_info($id);
		$result = $this->Payroll_model->read_template_information($user[0]->monthly_grade_id);
		//$department = $this->Department_model->read_department_information($user[0]->department_id);
		// get designation
		$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
		if (!is_null($designation)) {
			$designation_id = $designation[0]->designation_id;
		} else {
			$designation_id = 1;
		}
		// department
		$department = $this->Department_model->read_department_information($user[0]->department_id);
		if (!is_null($department)) {
			$department_id = $department[0]->department_id;
		} else {
			$department_id = 1;
		}
		//$location = $this->Location_model->read_location_information($department[0]->location_id);
		$data = array(
			'department_id' => $department_id,
			'designation_id' => $designation_id,
			'company_id' => $user[0]->company_id,
			'location_id' => $user[0]->location_id,
			'user_id' => $user[0]->user_id,
			'dob' => $user[0]->date_of_birth,
			'wages_type' => $user[0]->wages_type,
			'basic_salary' => $user[0]->basic_salary,
			'daily_wages' => $user[0]->daily_wages,
			'office_shift_id' => $user[0]->office_shift_id,
			'extra_hours' => 0,
			'extra_hours_amount' => 0,
			'extra_hours_status' => $user[0]->extra_hours_status,
		);
		if (!empty($session)) {
			$this->load->view('admin/payroll/dialog_make_payment', $data);
		} else {
			redirect('admin/');
		}
	}

	// payroll templates
	public function templates()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->lang->line('left_payroll_templates') . ' | ' . $this->Xin_model->site_title();
		$data['all_companies'] = $this->Xin_model->get_companies();
		$data['breadcrumbs'] = $this->lang->line('left_payroll_templates');
		$data['path_url'] = 'payroll_templates';
		if (has_access('34')) {
			if (!empty($session)) {
				$data['subview'] = $this->load->view("admin/payroll/templates", $data, TRUE);
				$this->load->view('admin/layout/pms/layout_pms', $data); //page load
			} else {
				redirect('admin/');
			}
		} else {
			redirect('admin/dashboard');
		}
	}

	function time_to_hours($start, $end)
	{
		if ($start == '' || $end == '')
			return 0;

		$start_ts = strtotime($start);
		$end_ts = strtotime($end);

		if ($end_ts <= $start_ts)
			return 0;

		$diff_seconds = $end_ts - $start_ts;

		return round($diff_seconds / 3600, 2);
	}

	// get payroll template info by id

	public function payroll_template_read()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('employee_id');
		// get addd by > template
		$user = $this->Xin_model->read_user_info($id);
		// user full name
		$full_name = $user[0]->first_name . ' ' . $user[0]->last_name;
		// get designation
		$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
		if (!is_null($designation)) {
			$designation_name = $designation[0]->designation_name;
		} else {
			$designation_name = '--';
		}
		// department
		$department = $this->Department_model->read_department_information($user[0]->department_id);
		if (!is_null($department)) {
			$department_name = $department[0]->department_name;
		} else {
			$department_name = '--';
		}
		$data = array(
			'first_name' => $user[0]->first_name,
			'last_name' => $user[0]->last_name,
			'employee_id' => $user[0]->employee_id,
			'user_id' => $user[0]->user_id,
			'department_name' => $department_name,
			'designation_name' => $designation_name,
			'date_of_joining' => $user[0]->date_of_joining,
			'profile_picture' => $user[0]->profile_picture,
			'gender' => $user[0]->gender,
			'wages_type' => $user[0]->wages_type,
			'basic_salary' => $user[0]->basic_salary,
			'daily_wages' => $user[0]->daily_wages,
			'extra_hours_status' => $user[0]->extra_hours_status
		);
		if (!empty($session)) {
			$this->load->view('admin/payroll/dialog_templates', $data);
		} else {
			redirect('admin/');
		}
	}
	// pay hourly read > payslip
	public function hourlywage_template_read()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('employee_id');
		// get addd by > template
		$user = $this->Xin_model->read_user_info($id);
		// user full name
		$full_name = $user[0]->first_name . ' ' . $user[0]->last_name;
		// get designation
		$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
		if (!is_null($designation)) {
			$designation_name = $designation[0]->designation_name;
		} else {
			$designation_name = '--';
		}
		// department
		$department = $this->Department_model->read_department_information($user[0]->department_id);
		if (!is_null($department)) {
			$department_name = $department[0]->department_name;
		} else {
			$department_name = '--';
		}
		$data = array(
			'first_name' => $user[0]->first_name,
			'last_name' => $user[0]->last_name,
			'employee_id' => $user[0]->employee_id,
			'user_id' => $user[0]->user_id,
			'euser_id' => $user[0]->user_id,
			'department_name' => $department_name,
			'designation_name' => $designation_name,
			'date_of_joining' => $user[0]->date_of_joining,
			'profile_picture' => $user[0]->profile_picture,
			'gender' => $user[0]->gender,
			'wages_type' => $user[0]->wages_type,
			'basic_salary' => $user[0]->basic_salary,
			'daily_wages' => $user[0]->daily_wages
		);
		if (!empty($session)) {
			$this->load->view('admin/payroll/dialog_templates', $data);
		} else {
			redirect('admin/');
		}
	}

	// pay hourly > create payslip
	public function pay_hourly()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('employee_id');
		// get addd by > template
		$user = $this->Xin_model->read_user_info($id);
		$result = $this->Payroll_model->read_template_information($user[0]->monthly_grade_id);
		//$department = $this->Department_model->read_department_information($user[0]->department_id);
		// get designation
		$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
		if (!is_null($designation)) {
			$designation_id = $designation[0]->designation_id;
		} else {
			$designation_id = 1;
		}
		// department
		$department = $this->Department_model->read_department_information($user[0]->department_id);
		if (!is_null($department)) {
			$department_id = $department[0]->department_id;
		} else {
			$department_id = 1;
		}
		//$location = $this->Location_model->read_location_information($department[0]->location_id);
		$data = array(
			'department_id' => $department_id,
			'designation_id' => $designation_id,
			'company_id' => $user[0]->company_id,
			'location_id' => $user[0]->location_id,
			'user_id' => $user[0]->user_id,
			'euser_id' => $user[0]->user_id,
			'wages_type' => $user[0]->wages_type,
			'basic_salary' => $user[0]->basic_salary,
			'daily_wages' => $user[0]->daily_wages,
			'office_shift_id' => $user[0]->office_shift_id,
			'date_of_birth' => $user[0]->date_of_birth,
		);
		if (!empty($session)) {
			$this->load->view('admin/payroll/dialog_make_payment', $data);
		} else {
			redirect('admin/');
		}
	}

	// Validate and add info in database > add monthly payment
	public function add_pay_monthly_old()
	{
		if ($this->input->post('add_type') == 'add_monthly_payment') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */

			if ($Return['error'] != '') {
				$this->output(
					$Return
				);
			}
			$basic_salary = $this->input->post('basic_salary');
			$system = $this->Xin_model->read_setting_info(1);
			$euser_info = $this->Xin_model->read_user_info($this->input->post('emp_id'));
			// office shift
			$office_shift = $this->Timesheet_model->read_office_shift_information($this->input->post('office_shift_id'));

			if ($system[0]->is_half_monthly == 1) {
				$is_half_monthly_payroll = 1;
			} else {
				$is_half_monthly_payroll = 0;
			}

			$jurl = random_string('alnum', 40);
			$data = array(
				'employee_id' => $this->input->post('emp_id'),
				'department_id' => $this->input->post('department_id'),
				'company_id' => $this->input->post('company_id'),
				'location_id' => $this->input->post('location_id'),
				'designation_id' => $this->input->post('designation_id'),
				'salary_month' => $this->input->post('pay_date'),
				'basic_salary' => $basic_salary,
				'gross_salary' => $this->input->post('gross_salary'),
				'net_salary' => $this->input->post('net_salary'),
				'wages_type' => $this->input->post('wages_type'),
				'is_half_monthly_payroll' => $is_half_monthly_payroll,
				'total_commissions' => $this->input->post('total_commissions'),
				'total_statutory_deductions' => $this->input->post('total_statutory_deductions'),
				'total_other_payments' => $this->input->post('total_other_payments'),
				'total_allowances' => $this->input->post('total_allowances'),
				'total_loan' => $this->input->post('total_loan'),
				'total_overtime' => $this->input->post('total_overtime'),
				'is_payment' => '1',
				'present_days' => $this->input->post('present_days'),
				'absent_days' => $this->input->post('absent_days'),
				'status' => '0',
				'absent_deduction' => $this->input->post('leave_deductions'),
				'paid_leave_amount' => $this->input->post('paid_leave_amount'),
				'extra_hours' => $this->input->post('total_extra_ot_hours'),
				'extra_hours_amount' => $this->input->post('total_extra_ot_amount'),
				'payslip_type' => 'full_monthly',
				'payslip_key' => $jurl,
				'year_to_date' => date('d-m-Y'),
				'created_at' => date('d-m-Y h:i:s')
			);

			$result = $this->Payroll_model->add_salary_payslip($data);

			$system_settings = system_settings_info(1);
			if ($system_settings->online_payment_account == '') {
				$online_payment_account = 0;
			} else {
				$online_payment_account = $system_settings->online_payment_account;
			}

			if ($result) {
				// $ivdata = array(
				// 	'amount' => $this->input->post('net_salary'),
				// 	'account_id' => $online_payment_account,
				// 	'transaction_type' => 'expense',
				// 	'dr_cr' => 'cr',
				// 	'transaction_date' => date('Y-m-d'),
				// 	'payer_payee_id' => $this->input->post('emp_id'),
				// 	'payment_method_id' => 3,
				// 	'description' => 'Payroll Payments',
				// 	'reference' => 'Payroll Payments',
				// 	'invoice_id' => $result,
				// 	'client_id' => $this->input->post('emp_id'),
				// 	'created_at' => date('Y-m-d H:i:s')
				// );
				// $this->Finance_model->add_transactions($ivdata);

				// update data in bank account
				// $account_id = $this->Finance_model->read_bankcash_information($online_payment_account);
				// $acc_balance = $account_id[0]->account_balance - $this->input->post('net_salary');

				// $data3 = array(
				// 'account_balance' => $acc_balance
				// );
				// $this->Finance_model->update_bankcash_record($data3,$online_payment_account);

				$g_ordinary_wage = 0;
				$g_additional_wage = 0;
				$g_shg = 0;
				$g_sdl = 0;

				$g_ordinary_wage += $basic_salary;
				$g_shg += $basic_salary;
				$g_sdl += $basic_salary;

				// set allowance
				$allowance_amount = 0;
				$gross_allowance_amount = 0;
				$salary_allowances = $this->Employees_model->getEmployeeMonthlyAllowance($this->input->post('emp_id'), $this->input->post('pay_date'));
				if ($salary_allowances) {
					foreach ($salary_allowances as $sl_allowances) {
						if ($sl_allowances->is_fixed == 1) {
							$cal_allowance_amount = $sl_allowances->allowance_amount;
						} else {
							$cal_allowance_amount = ($basic_salary * $sl_allowances->allowance_amount) / 100;
						}
						$esl_allowances = $cal_allowance_amount;
						if ($system[0]->is_half_monthly == 1) {
							if ($system[0]->half_deduct_month == 2) {
								$eallowance_amount = $cal_allowance_amount / 2;
							} else {
								$eallowance_amount = $cal_allowance_amount;
							}
						} else {
							$eallowance_amount = $cal_allowance_amount;
						}
						$allowance_data = array(
							'payslip_id' => $result,
							'employee_id' => $this->input->post('emp_id'),
							'salary_month' => $this->input->post('pay_date'),
							'allowance_title' => $sl_allowances->allowance_title,
							'allowance_amount' => $eallowance_amount,
							'created_at' => date('d-m-Y h:i:s')
						);
						$_allowance_data = $this->Payroll_model->add_salary_payslip_allowances($allowance_data);


						if (!empty($sl_allowances->salary_month)) {
							$g_additional_wage += $eallowance_amount;
						} else {
							$g_ordinary_wage += $eallowance_amount;
							if ($sl_allowances->id == 2) {
								$gross_allowance_amount = $eallowance_amount;
							}
						}

						if ($sl_allowances->sdl == 1) {
							$g_sdl += $eallowance_amount;
						}
						if ($sl_allowances->shg == 1) {
							$g_shg += $eallowance_amount;
						}

						$allowance_amount += $eallowance_amount;
					}
				}

				//3: Gross rate of pay (unpaid leave deduction)
				$holidays_count = 0;
				$no_of_working_days = 0;
				// $month_start_date = new DateTime($this->input->post('pay_date') . '-01');
				$month_start_date = new DateTime('01-' . $this->input->post('pay_date'));
				$month_end_date = new DateTime($month_start_date->format('Y-m-t'));
				$month_end_date->modify('+1 day');
				$interval = new DateInterval('P1D');
				$period = new DatePeriod($month_start_date, $interval, $month_end_date);
				foreach ($period as $p) {
					$p_day = $p->format('l');
					$p_date = $p->format('Y-m-d');

					//holidays in a month
					$is_holiday = $this->Timesheet_model->is_holiday_on_date($this->input->post('company_id'), $p_date);
					if ($is_holiday) {
						$holidays_count += 1;
					}

					//working days excluding holidays based on office shift
					if ($p_day == 'Monday') {
						if ($office_shift[0]->monday_in_time != '') {
							$no_of_working_days += 1;
						}
					} else if ($p_day == 'Tuesday') {
						if ($office_shift[0]->tuesday_in_time != '') {
							$no_of_working_days += 1;
						}
					} else if ($p_day == 'Wednesday') {
						if ($office_shift[0]->wednesday_in_time != '') {
							$no_of_working_days += 1;
						}
					} else if ($p_day == 'Thursday') {
						if ($office_shift[0]->thursday_in_time != '') {
							$no_of_working_days += 1;
						}
					} else if ($p_day == 'Friday') {
						if ($office_shift[0]->friday_in_time != '') {
							$no_of_working_days += 1;
						}
					} else if ($p_day == 'Saturday') {
						if ($office_shift[0]->saturday_in_time != '') {
							$no_of_working_days += 1;
						}
					} else if ($p_day == 'Sunday') {
						if ($office_shift[0]->sunday_in_time != '') {
							$no_of_working_days += 1;
						}
					}
				}

				//unpaid leave
				$unpaid_leave_amount = 0;
				$leaves_taken_count = 0;
				$leave_period = array();
				$unpaid_leaves = $this->Employees_model->getEmployeeMonthUnpaidLeaves($this->input->post('emp_id'), $this->input->post('pay_date'));

				if ($unpaid_leaves) {
					foreach ($unpaid_leaves as $k => $l) {
						// $pay_date_month = new DateTime($this->input->post('pay_date') . '-01');
						$pay_date_month = new DateTime('01-' . $this->input->post('pay_date'));
						$l_from_date = new DateTime($l->from_date);
						$l_to_date = new DateTime($l->to_date);

						if ($l_from_date->format('m') == $l_to_date->format('m')) {
							$start_date = $l_from_date;
							$end_date = $l_to_date;
						} elseif ($l_from_date->format('m') == $pay_date_month->format('m')) {
							$start_date = $l_from_date;
							$end_date = new DateTime($start_date->format('Y-m-t'));
						} elseif ($l_to_date->format('m') == $pay_date_month->format('m')) {
							$start_date = $pay_date_month;
							$end_date = $l_to_date;
						}
						$end_date->modify('+1 day');
						$interval = new DateInterval('P1D');
						$period = new DatePeriod($start_date, $interval, $end_date);
						foreach ($period as $d) {
							$p_day = $d->format('l');
							if ($p_day == 'Monday') {
								if ($office_shift[0]->monday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							} else if ($p_day == 'Tuesday') {
								if ($office_shift[0]->tuesday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							} else if ($p_day == 'Wednesday') {
								if ($office_shift[0]->wednesday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							} else if ($p_day == 'Thursday') {
								if ($office_shift[0]->thursday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							} else if ($p_day == 'Friday') {
								if ($office_shift[0]->friday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							} else if ($p_day == 'Saturday') {
								if ($office_shift[0]->saturday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							} else if ($p_day == 'Sunday') {
								if ($office_shift[0]->sunday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							}
						}
						$leave_period[$k]['is_half'] = $l->is_half_day;
						// if(count($leave_period) > 0) {
						// 	if($l->is_half_day == 0) {
						// 		$leaves_taken_count += count($leave_period);
						// 	}else {
						// 		$leaves_taken_count += count($leave_period)  / 2;
						// 	}
						// }
					}
				}

				$no_of_days_worked = ($no_of_working_days - ($leaves_taken_count + $holidays_count)) + $holidays_count;

				$gross_pay = round((($basic_salary + $gross_allowance_amount) / $no_of_working_days) * $no_of_days_worked, 2);
				$unpaid_leave_amount = ($basic_salary + $gross_allowance_amount) - $gross_pay;

				// Calculate unpaid leave deduction as before
				$unpaid_leave_amount = ($basic_salary + $gross_allowance_amount) - $gross_pay;



				//  Get present and absent days from POST
				$present_days = (float) $this->input->post('present_days');
				$absent_days = (float) $this->input->post('absent_days');

				//  Calculate absent deduction (daily rate × absent days)
				$absent_deduction = 0;
				if ($no_of_working_days > 0 && $absent_days > 0) {
					$daily_rate = ($basic_salary + $gross_allowance_amount) / $no_of_working_days;
					$absent_deduction = round($daily_rate * $absent_days, 2);
				}

				//  Merge absent deduction into unpaid leave amount
				$unpaid_leave_amount = $absent_deduction;

				$g_ordinary_wage -= $unpaid_leave_amount;

				if ($unpaid_leave_amount > 0) {
					foreach ($leave_period as $l) {
						$is_half = $l['is_half'];
						$leave_dates = $l['leave_date'];
						$leave_day_pay = round(($basic_salary + $gross_allowance_amount) / $no_of_working_days, 2);
						if ($is_half) {
							$leave_day_pay = $leave_day_pay / 2;
						}
						foreach ($leave_dates as $ld) {
							$unpaid_leave_data = array(
								'payslip_id' => $result,
								'employee_id' => $this->input->post('emp_id'),
								'salary_month' => $this->input->post('pay_date'),
								'leave_date' => $ld,
								'leave_amount' => $leave_day_pay,
								'is_half' => $is_half,
								'total_leave_amount' => $unpaid_leave_amount
							);
							$this->Payroll_model->add_salary_payslip_leave_deduction($unpaid_leave_data);
						}
					}
				}

				// commissions
				$commission_amount = 0;
				$commissions = $this->Employees_model->getEmployeeMonthlyCommission($this->input->post('emp_id'), $this->input->post('pay_date'));
				if ($commissions) {
					foreach ($commissions as $c) {
						if ($c->is_fixed == 1) {
							$ecommission_amount = $c->commission_amount;
						} else {
							$ecommission_amount = ($basic_salary * $c->commission_amount) / 100;
						}
						if ($system[0]->is_half_monthly == 1) {
							if ($system[0]->half_deduct_month == 2) {
								$ecommission_amount = $ecommission_amount / 2;
							} else {
								$ecommission_amount = $ecommission_amount;
							}
						} else {
							$ecommission_amount = $ecommission_amount;
						}

						if ($c->commission_type == 9) {
							$g_ordinary_wage += $ecommission_amount;
						} elseif ($c->commission_type == 10) {
							$g_additional_wage += $ecommission_amount;
						}

						if ($c->sdl == 1) {
							$g_sdl += $ecommission_amount;
						}
						if ($c->shg == 1) {
							$g_shg += $ecommission_amount;
						}

						$commissions_data = array(
							'payslip_id' => $result,
							'employee_id' => $this->input->post('emp_id'),
							'salary_month' => $this->input->post('pay_date'),
							'commission_id' => $c->commission_type,
							'commission_amount' => $ecommission_amount,
							'created_at' => date('d-m-Y h:i:s')
						);
						$this->Payroll_model->add_salary_payslip_commissions($commissions_data);

						$commission_amount += $ecommission_amount;
					}
				}

				//share options
				$share_options_amount = 0;
				$share_options = $this->Employees_model->getEmployeeShareOptions($this->input->post('emp_id'), $this->input->post('pay_date'));
				if ($share_options) {
					$eebr_amount = 0;
					$eris_amount = 0;
					foreach ($share_options as $s) {
						$scheme = $s->so_scheme;
						if ($scheme == 1) {
							$price_doe = $s->price_date_of_excercise;
							$price_ex = $s->excercise_price;
							$no_shares = $s->no_of_shares;
							$amount = ($price_doe - $price_ex) * $no_shares;
							$eebr_amount += $amount;
						} else {
							$price_doe = $s->price_date_of_excercise;
							$price_dog = $s->price_date_of_grant;
							$price_ex = $s->excercise_price;
							$no_shares = $s->no_of_shares;

							$tax_exempt_amount = ($price_doe - $price_dog) * $no_shares;
							$tax_no_exempt_amount = ($price_dog - $price_ex) * $no_shares;
							$eris_amount += $tax_exempt_amount + $tax_no_exempt_amount;
						}
					}
					$share_options_amount = round($eebr_amount + $eris_amount, 2);
					$g_additional_wage += $share_options_amount;
					$g_sdl += $share_options_amount;
					$g_shg += $share_options_amount;

					$share_options_data = array(
						'payslip_id' => $result,
						'employee_id' => $this->input->post('emp_id'),
						'salary_month' => $this->input->post('pay_date'),
						'amount' => round($share_options_amount, 2)
					);
					$this->Payroll_model->add_salary_payslip_share_options($share_options_data);
				}

				// set other payments
				$salary_other_payments = $this->Employees_model->read_salary_other_payments($this->input->post('emp_id'));
				$count_other_payment = $this->Employees_model->count_employee_other_payments($this->input->post('emp_id'));
				$other_payment_amount = 0;
				if ($count_other_payment > 0) {
					foreach ($salary_other_payments as $sl_other_payments) {
						$esl_other_payments = $sl_other_payments->payments_amount;
						if ($system[0]->is_half_monthly == 1) {
							if ($system[0]->half_deduct_month == 2) {
								$epayments_amount = $esl_other_payments / 2;
							} else {
								$epayments_amount = $esl_other_payments;
							}
						} else {
							$epayments_amount = $esl_other_payments;
						}
						$other_payments_data = array(
							'payslip_id' => $result,
							'employee_id' => $this->input->post('emp_id'),
							'salary_month' => $this->input->post('pay_date'),
							'payments_title' => $sl_other_payments->payments_title,
							'payments_amount' => $epayments_amount,
							'created_at' => date('d-m-Y h:i:s')
						);
						$this->Payroll_model->add_salary_payslip_other_payments($other_payments_data);
					}
				}

				// set statutory_deductions
				$salary_statutory_deductions = $this->Employees_model->read_salary_statutory_deductions($this->input->post('emp_id'));
				$count_statutory_deductions = $this->Employees_model->count_employee_statutory_deductions($this->input->post('emp_id'));
				$statutory_deductions_amount = 0;
				if ($count_statutory_deductions > 0) {
					foreach ($salary_statutory_deductions as $sl_statutory_deduction) {

						if ($sl_statutory_deduction->is_fixed == 1) {
							$esl_statutory_deduction = $sl_statutory_deduction->deduction_amount;
						} else {
							$esl_statutory_deduction = ($basic_salary * $sl_statutory_deduction->deduction_amount) / 100;
						}

						if ($sl_statutory_deduction->statutory_options == 5 || $sl_statutory_deduction->statutory_options == 6 || $sl_statutory_deduction->statutory_options == 7) {
							$esl_statutory_deduction = ($basic_salary * $sl_statutory_deduction->deduction_amount) / 100;
						} else if ($sl_statutory_deduction->statutory_options == 8) {
							$esl_statutory_deduction = $sl_statutory_deduction->deduction_amount;
						}

						if ($system[0]->is_half_monthly == 1) {
							if ($system[0]->half_deduct_month == 2) {
								$ededuction_amount = $esl_statutory_deduction / 2;
							} else {
								$ededuction_amount = $esl_statutory_deduction;
							}
						} else {
							$ededuction_amount = $esl_statutory_deduction;
						}
						$statutory_deduction_data = array(
							'payslip_id' => $result,
							'employee_id' => $this->input->post('emp_id'),
							'salary_month' => $this->input->post('pay_date'),
							'deduction_title' => $sl_statutory_deduction->deduction_title,
							'deduction_amount' => $ededuction_amount,
							'created_at' => date('d-m-Y h:i:s')
						);
						$this->Payroll_model->add_salary_payslip_statutory_deductions($statutory_deduction_data);
					}
				}

				// set loan
				$salary_loan_deduction = $this->Employees_model->read_salary_loan_deductions($this->input->post('emp_id'));
				$count_loan_deduction = $this->Employees_model->count_employee_deductions($this->input->post('emp_id'));
				$loan_de_amount = 0;
				if ($count_loan_deduction > 0) {
					foreach ($salary_loan_deduction as $sl_salary_loan_deduction) {
						$esl_salary_loan_deduction = $sl_salary_loan_deduction->loan_deduction_amount;
						if ($system[0]->is_half_monthly == 1) {
							if ($system[0]->half_deduct_month == 2) {
								$eloan_deduction_amount = $esl_salary_loan_deduction / 2;
							} else {
								$eloan_deduction_amount = $esl_salary_loan_deduction;
							}
						} else {
							$eloan_deduction_amount = $esl_salary_loan_deduction;
						}
						$loan_data = array(
							'payslip_id' => $result,
							'employee_id' => $this->input->post('emp_id'),
							'salary_month' => $this->input->post('pay_date'),
							'loan_title' => $sl_salary_loan_deduction->loan_deduction_title,
							'loan_amount' => $eloan_deduction_amount,
							'created_at' => date('d-m-Y h:i:s')
						);
						$_loan_data = $this->Payroll_model->add_salary_payslip_loan($loan_data);
					}
				}

				// set overtime
				// $salary_overtime = $this->Employees_model->read_salary_overtime($this->input->post('emp_id'));
				// $count_overtime = $this->Employees_model->count_employee_overtime($this->input->post('emp_id'));
				// $overtime_amount = 0;
				// if($count_overtime > 0) {
				// 	foreach($salary_overtime as $sl_overtime){
				// 		$eovertime_hours = $sl_overtime->overtime_hours;
				// 		$eovertime_rate = $sl_overtime->overtime_rate;
				// 		if($system[0]->is_half_monthly==1){
				// 			if($system[0]->half_deduct_month==2){
				// 				$esl_overtime_hr = $eovertime_hours/2;
				// 				$esl_overtime_rate = $eovertime_rate/2;
				// 			} else {
				// 				$esl_overtime_hr = $eovertime_hours;
				// 				$esl_overtime_rate = $eovertime_rate;
				// 			}
				// 		} else {
				// 			$esl_overtime_hr = $eovertime_hours;
				// 			$esl_overtime_rate = $eovertime_rate;
				// 		}
				// 		$overtime_data = array(
				// 		'payslip_id' => $result,
				// 		'employee_id' => $this->input->post('emp_id'),
				// 		'overtime_salary_month' => $this->input->post('pay_date'),
				// 		'overtime_title' => $sl_overtime->overtime_type,
				// 		'overtime_no_of_days' => $sl_overtime->no_of_days,
				// 		'overtime_hours' => $esl_overtime_hr,
				// 		'overtime_rate' => $esl_overtime_rate,
				// 		'created_at' => date('d-m-Y h:i:s')
				// 		);
				// 		$_overtime_data = $this->Payroll_model->add_salary_payslip_overtime($overtime_data);
				// 	}
				// }

				$overtime_amount = 0;
				$overtime = $this->Overtime_request_model->getEmployeeMonthOvertime($this->input->post('emp_id'), $this->input->post('pay_date'));
				if ($overtime) {
					$ot_days = 0;
					$ot_hrs = 0;
					$ot_mins = 0;
					foreach ($overtime as $ot) {
						$total_hours = explode(':', $ot->total_hours);
						$ot_hrs += $total_hours[0];
						$ot_mins += $total_hours[1];
						$ot_days += 1;
					}
					if ($ot_mins > 0) {
						$ot_hrs += round($ot_mins / 60, 2);
					}

					//overtime rate
					$overtime_rate = $this->Employees_model->getEmployeeOvertimeRate($this->input->post('emp_id'));
					if ($overtime_rate) {
						$rate = $overtime_rate->overtime_pay_rate;
					} else {
						$week_hours = 44;
						// if($this->input->post('office_shift_id')) {
						// 	$shift = $this->Employees_model->read_shift_information($this->input->post('office_shift_id'));
						// 	if($shift) {
						// 		if($shift[0]->monday_in_time != '' && $shift[0]->monday_out_time != '') {
						// 			$time1 = $shift[0]->monday_in_time;
						// 			$time2 = $shift[0]->monday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 		if($shift[0]->tuesday_in_time != '' && $shift[0]->tuesday_out_time != '') {
						// 			$time1 = $shift[0]->tuesday_in_time;
						// 			$time2 = $shift[0]->tuesday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 		if($shift[0]->wednesday_in_time != '' && $shift[0]->wednesday_out_time != '') {
						// 			$time1 = $shift[0]->wednesday_in_time;
						// 			$time2 = $shift[0]->wednesday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 		if($shift[0]->thursday_in_time != '' && $shift[0]->thursday_out_time != '') {
						// 			$time1 = $shift[0]->thursday_in_time;
						// 			$time2 = $shift[0]->thursday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 		if($shift[0]->friday_in_time != '' && $shift[0]->friday_out_time != '') {
						// 			$time1 = $shift[0]->friday_in_time;
						// 			$time2 = $shift[0]->friday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 		if($shift[0]->saturday_in_time != '' && $shift[0]->saturday_out_time != '') {
						// 			$time1 = $shift[0]->saturday_in_time;
						// 			$time2 = $shift[0]->saturday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 		if($shift[0]->sunday_in_time != '' && $shift[0]->sunday_out_time != '') {
						// 			$time1 = $shift[0]->sunday_in_time;
						// 			$time2 = $shift[0]->sunday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 	}	
						// }else {
						// 	$week_hours = 40;
						// }
						$rate = round((12 * $basic_salary) / (52 * $week_hours), 2);
						$rate = $rate * 1.5;
					}

					if ($ot_hrs > 0) {
						$overtime_amount = round($ot_hrs * $rate, 2);
					}
					if ($system[0]->is_half_monthly == 1) {
						if ($system[0]->half_deduct_month == 2) {
							$overtime_amount = $overtime_amount / 2;
						}
					}
					$g_ordinary_wage += $overtime_amount;
					$g_sdl += $overtime_amount;

					$overtime_data = array(
						'payslip_id' => $result,
						'employee_id' => $this->input->post('emp_id'),
						'overtime_salary_month' => $this->input->post('pay_date'),
						'overtime_no_of_days' => $ot_days,
						'overtime_hours' => $ot_hrs,
						'overtime_rate' => $rate,
						'total_overtime' => $overtime_amount,
						'created_at' => date('d-m-Y h:i:s')
					);
					$_overtime_data = $this->Payroll_model->add_salary_payslip_overtime($overtime_data);
				}

				//cpf
				$total_cpf = $this->input->post('total_cpf');

				if ($total_cpf && $total_cpf > 0) {
					$ow_paid = $this->input->post('ow_paid');

					$cpf_data = [
						'payslip_id' => $result,
						// 'month_year' => $this->input->post('pay_date'). '-01',
						'month_year' => '01-' . $this->input->post('pay_date'),
						'ow_paid' => $ow_paid,
						'ow_cpf' => $this->input->post('ow_cpf'),
						'ow_cpf_employer' => $this->input->post('ow_cpf_employer'),
						'ow_cpf_employee' => $this->input->post('ow_cpf_employee'),
						'aw_paid' => $this->input->post('aw_paid'),
						'aw_cpf' => $this->input->post('aw_cpf'),
						'aw_cpf_employer' => $this->input->post('aw_cpf_employer'),
						'aw_cpf_employee' => $this->input->post('aw_cpf_employee')
					];

					$cpf_payslip = $this->Cpf_payslip_model->add_cpf_payslip($cpf_data);
				}

				//Other Fund Contributions
				$employee_contributions = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($this->input->post('emp_id'));
				if ($employee_contributions) {
					$fund_deduction_amount = 0;
					$gross_s = $g_shg;
					$contribution_id = $employee_contributions->contribution_id;
					$contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);

					$fund_deduction_amount += $contribution_amount;
					$cdata = array(
						'payslip_id' => $result,
						'contribution_id' => $contribution_id,
						'contribution_amount' => $contribution_amount
					);
					$this->Contribution_fund_model->setContributionPayslip($cdata);
				}


				//ASHG Fund Contributions
				$employee_ashg_contributions = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($this->input->post('emp_id'));
				if ($employee_ashg_contributions) {
					$fund_deduction_amount = 0;
					$gross_s = $g_shg;
					$contribution_id = $employee_ashg_contributions->contribution_id;
					$contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);

					$fund_deduction_amount += $contribution_amount;
					$cdata = array(
						'payslip_id' => $result,
						'contribution_id' => $contribution_id,
						'contribution_amount' => $contribution_amount
					);
					$this->Contribution_fund_model->setContributionPayslip($cdata);
				}

				//sdl
				$sdl = 0;
				if ($g_sdl > 1 && $g_sdl <= 800) {
					$sdl = 2;
				} elseif ($g_sdl > 800 && $g_sdl <= 4500) {
					$sdl_amount = (0.25 * $g_sdl) / 100;
					$sdl = $sdl_amount;
				} elseif ($g_sdl > 4500) {
					$sdl = 11.25;
				}

				$cdata = array(
					'payslip_id' => $result,
					'contribution_id' => 5,
					'contribution_amount' => $sdl
				);
				$this->Contribution_fund_model->setContributionPayslip($cdata);

				$Return['result'] = $this->lang->line('xin_success_payment_paid');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database > add monthly payment
	public function add_pay_hourly_old()
	{

		if ($this->input->post('add_type') == 'add_pay_hourly') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */

			/*if($Return['error']!=''){
			   $this->output($Return);
		}*/
			$system = $this->Xin_model->read_setting_info(1);
			// office shift
			$office_shift = $this->Timesheet_model->read_office_shift_information($this->input->post('office_shift_id'));
			$basic_salary = $this->input->post('basic_salary');

			if ($system[0]->is_half_monthly == 1) {
				$is_half_monthly_payroll = 1;
			} else {
				$is_half_monthly_payroll = 0;
			}


			$jurl = random_string('alnum', 40);
			$data = array(
				'employee_id' => $this->input->post('emp_id'),
				'department_id' => $this->input->post('department_id'),
				'company_id' => $this->input->post('company_id'),
				'location_id' => $this->input->post('location_id'),
				'designation_id' => $this->input->post('designation_id'),
				'salary_month' => $this->input->post('pay_date'),
				'basic_salary' => $basic_salary,
				'gross_salary' => $this->input->post('gross_salary'),
				'net_salary' => $this->input->post('net_salary'),
				'wages_type' => $this->input->post('wages_type'),
				'is_half_monthly_payroll' => $is_half_monthly_payroll,
				'total_commissions' => $this->input->post('total_commissions'),
				'total_statutory_deductions' => $this->input->post('total_statutory_deductions'),
				'total_other_payments' => $this->input->post('total_other_payments'),
				'total_allowances' => $this->input->post('total_allowances'),
				'total_loan' => $this->input->post('total_loan'),
				'total_overtime' => $this->input->post('total_overtime'),
				'hours_worked' => $this->input->post('hours_worked'),
				'is_payment' => '1',
				'status' => '0',
				'payslip_type' => 'hourly',
				'payslip_key' => $jurl,
				'year_to_date' => date('d-m-Y'),
				'created_at' => date('d-m-Y h:i:s')
			);
			$result = $this->Payroll_model->add_salary_payslip($data);
			$system_settings = system_settings_info(1);
			if ($system_settings->online_payment_account == '') {
				$online_payment_account = 0;
			} else {
				$online_payment_account = $system_settings->online_payment_account;
			}
			if ($result) {
				// $ivdata = array(
				// 'amount' => $this->input->post('net_salary'),
				// 'account_id' => $online_payment_account,
				// 'transaction_type' => 'expense',
				// 'dr_cr' => 'cr',
				// 'transaction_date' => date('Y-m-d'),
				// 'payer_payee_id' => $this->input->post('emp_id'),
				// 'payment_method_id' => 3,
				// 'description' => 'Payroll Payments',
				// 'reference' => 'Payroll Payments',
				// 'invoice_id' => $result,
				// 'client_id' => $this->input->post('emp_id'),
				// 'created_at' => date('Y-m-d H:i:s')
				// );
				// $this->Finance_model->add_transactions($ivdata);
				// // update data in bank account
				// $account_id = $this->Finance_model->read_bankcash_information($online_payment_account);
				// $acc_balance = $account_id[0]->account_balance - $this->input->post('net_salary');

				// $data3 = array(
				// 'account_balance' => $acc_balance
				// );
				// $this->Finance_model->update_bankcash_record($data3,$online_payment_account);
				$result_total_work = $this->Payroll_model->total_hours_worked($this->input->post('emp_id'), $this->input->post('pay_date'));
				$hrs_old_int1 = 0;
				$pcount = 0;
				$Trest = 0;
				$total_time_rs = 0;
				$hrs_old_int_res1 = 0;
				foreach ($result_total_work->result() as $hour_work) {
					// total work			
					$clock_in = new DateTime($hour_work->clock_in);
					$clock_out = new DateTime($hour_work->clock_out);
					$interval_late = $clock_in->diff($clock_out);
					$hours_r = $interval_late->format('%h');
					$minutes_r = $interval_late->format('%i');
					$total_time = $hours_r . ":" . $minutes_r . ":" . '00';

					$str_time = $total_time;

					$str_time = preg_replace("/^([\d]{1,2})\:([\d]{2})$/", "00:$1:$2", $str_time);

					sscanf($str_time, "%d:%d:%d", $hours, $minutes, $seconds);

					$hrs_old_seconds = $hours * 3600 + $minutes * 60 + $seconds;

					$hrs_old_int1 += $hrs_old_seconds;

					$pcount = gmdate("H", $hrs_old_int1);
				}

				$basic_salary = $basic_salary * $pcount;



				$g_ordinary_wage = 0;
				$g_additional_wage = 0;
				$g_shg = 0;
				$g_sdl = 0;

				$g_ordinary_wage += $basic_salary;
				$g_shg += $basic_salary;
				$g_sdl += $basic_salary;

				// set allowance
				$allowance_amount = 0;
				$gross_allowance_amount = 0;
				$salary_allowances = $this->Employees_model->getEmployeeMonthlyAllowance($this->input->post('emp_id'), $this->input->post('pay_date'));
				if ($salary_allowances) {
					foreach ($salary_allowances as $sl_allowances) {
						$esl_allowances = $sl_allowances->allowance_amount;
						if ($system[0]->is_half_monthly == 1) {
							if ($system[0]->half_deduct_month == 2) {
								$eallowance_amount = $esl_allowances / 2;
							} else {
								$eallowance_amount = $esl_allowances;
							}
						} else {
							$eallowance_amount = $esl_allowances;
						}
						$allowance_data = array(
							'payslip_id' => $result,
							'employee_id' => $this->input->post('emp_id'),
							'salary_month' => $this->input->post('pay_date'),
							'allowance_title' => $sl_allowances->allowance_title,
							'allowance_amount' => $eallowance_amount,
							'created_at' => date('d-m-Y h:i:s')
						);
						$_allowance_data = $this->Payroll_model->add_salary_payslip_allowances($allowance_data);


						if (!empty($sl_allowances->salary_month)) {
							$g_additional_wage += $eallowance_amount;
						} else {
							$g_ordinary_wage += $eallowance_amount;
							if ($sl_allowances->id == 2) {
								$gross_allowance_amount = $eallowance_amount;
							}
						}

						if ($sl_allowances->sdl == 1) {
							$g_sdl += $eallowance_amount;
						}
						if ($sl_allowances->shg == 1) {
							$g_shg += $eallowance_amount;
						}

						$allowance_amount += $eallowance_amount;
					}
				}

				//3: Gross rate of pay (unpaid leave deduction)
				$holidays_count = 0;
				$no_of_working_days = 0;
				// $month_start_date = new DateTime($this->input->post('pay_date') . '-01');
				$month_start_date = new DateTime('01-' . $this->input->post('pay_date'));
				$month_end_date = new DateTime($month_start_date->format('Y-m-t'));
				$month_end_date->modify('+1 day');
				$interval = new DateInterval('P1D');
				$period = new DatePeriod($month_start_date, $interval, $month_end_date);
				foreach ($period as $p) {
					$p_day = $p->format('l');
					$p_date = $p->format('Y-m-d');

					//holidays in a month
					$is_holiday = $this->Timesheet_model->is_holiday_on_date($this->input->post('company_id'), $p_date);
					if ($is_holiday) {
						$holidays_count += 1;
					}

					//working days excluding holidays based on office shift
					if ($p_day == 'Monday') {
						if ($office_shift[0]->monday_in_time != '') {
							$no_of_working_days += 1;
						}
					} else if ($p_day == 'Tuesday') {
						if ($office_shift[0]->tuesday_in_time != '') {
							$no_of_working_days += 1;
						}
					} else if ($p_day == 'Wednesday') {
						if ($office_shift[0]->wednesday_in_time != '') {
							$no_of_working_days += 1;
						}
					} else if ($p_day == 'Thursday') {
						if ($office_shift[0]->thursday_in_time != '') {
							$no_of_working_days += 1;
						}
					} else if ($p_day == 'Friday') {
						if ($office_shift[0]->friday_in_time != '') {
							$no_of_working_days += 1;
						}
					} else if ($p_day == 'Saturday') {
						if ($office_shift[0]->saturday_in_time != '') {
							$no_of_working_days += 1;
						}
					} else if ($p_day == 'Sunday') {
						if ($office_shift[0]->sunday_in_time != '') {
							$no_of_working_days += 1;
						}
					}
				}

				//unpaid leave
				$unpaid_leave_amount = 0;
				$leaves_taken_count = 0;
				$leave_period = array();
				$unpaid_leaves = $this->Employees_model->getEmployeeMonthUnpaidLeaves($this->input->post('emp_id'), $this->input->post('pay_date'));
				if ($unpaid_leaves) {
					foreach ($unpaid_leaves as $k => $l) {
						// $pay_date_month = new DateTime($this->input->post('pay_date') . '-01');
						$pay_date_month = new DateTime('01-' . $this->input->post('pay_date'));
						$l_from_date = new DateTime($l->from_date);
						$l_to_date = new DateTime($l->to_date);

						if ($l_from_date->format('m') == $l_to_date->format('m')) {
							$start_date = $l_from_date;
							$end_date = $l_to_date;
						} elseif ($l_from_date->format('m') == $pay_date_month->format('m')) {
							$start_date = $l_from_date;
							$end_date = new DateTime($start_date->format('Y-m-t'));
						} elseif ($l_to_date->format('m') == $pay_date_month->format('m')) {
							$start_date = $pay_date_month;
							$end_date = $l_to_date;
						}
						$end_date->modify('+1 day');
						$interval = new DateInterval('P1D');
						$period = new DatePeriod($start_date, $interval, $end_date);
						foreach ($period as $d) {
							$p_day = $d->format('l');
							if ($p_day == 'Monday') {
								if ($office_shift[0]->monday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							} else if ($p_day == 'Tuesday') {
								if ($office_shift[0]->tuesday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							} else if ($p_day == 'Wednesday') {
								if ($office_shift[0]->wednesday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							} else if ($p_day == 'Thursday') {
								if ($office_shift[0]->thursday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							} else if ($p_day == 'Friday') {
								if ($office_shift[0]->friday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							} else if ($p_day == 'Saturday') {
								if ($office_shift[0]->saturday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							} else if ($p_day == 'Sunday') {
								if ($office_shift[0]->sunday_in_time != '') {
									$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
									if ($l->is_half_day == 0) {
										$leaves_taken_count += 1;
									} else {
										$leaves_taken_count += 0.5;
									}
								}
							}
						}
						$leave_period[$k]['is_half'] = $l->is_half_day;
						// if(count($leave_period) > 0) {
						// 	if($l->is_half_day == 0) {
						// 		$leaves_taken_count += count($leave_period);
						// 	}else {
						// 		$leaves_taken_count += count($leave_period)  / 2;
						// 	}
						// }
					}
				}

				$no_of_days_worked = ($no_of_working_days - ($leaves_taken_count + $holidays_count)) + $holidays_count;

				$gross_pay = round((($basic_salary + $gross_allowance_amount) / $no_of_working_days) * $no_of_days_worked, 2);
				$unpaid_leave_amount = ($basic_salary + $gross_allowance_amount) - $gross_pay;

				// echo 'Working days : '. $no_of_working_days . '<br>';
				// echo 'Holidays : '. $holidays_count . '<br>';
				// echo 'Leaves : '. $leaves_taken_count . '<br>';
				// echo 'Leave Days : ('. implode(", " , $leave_period)  . ')<br>';
				// echo 'Days Worked : '. $no_of_days_worked . '<br>';
				// echo 'Basic Pay : '. $g_ordinary_wage . '<br>';
				// echo 'Gross Pay : '. $gross_pay . '<br>';
				$g_ordinary_wage -= $unpaid_leave_amount;
				// echo 'Unpaid Leave : '. $unpaid_leave_amount . '<br>';
				// echo '<hr>';
				if ($unpaid_leave_amount > 0 && $leaves_taken_count > 0) {
					foreach ($leave_period as $l) {
						$is_half = $l['is_half'];
						$leave_dates = $l['leave_date'];
						$leave_day_pay = round(($basic_salary + $gross_allowance_amount) / $no_of_working_days, 2);
						if ($is_half) {
							$leave_day_pay = $leave_day_pay / 2;
						}
						foreach ($leave_dates as $ld) {
							$unpaid_leave_data = array(
								'payslip_id' => $result,
								'employee_id' => $this->input->post('emp_id'),
								'salary_month' => $this->input->post('pay_date'),
								'leave_date' => $ld,
								'leave_amount' => $leave_day_pay,
								'is_half' => $is_half,
								'total_leave_amount' => $unpaid_leave_amount
							);
							$this->Payroll_model->add_salary_payslip_leave_deduction($unpaid_leave_data);
						}
					}
				}

				// commissions
				$commission_amount = 0;
				$commissions = $this->Employees_model->getEmployeeMonthlyCommission($this->input->post('emp_id'), $this->input->post('pay_date'));
				if ($commissions) {
					foreach ($commissions as $c) {
						if ($system[0]->is_half_monthly == 1) {
							if ($system[0]->half_deduct_month == 2) {
								$ecommission_amount = $c->commission_amount / 2;
							} else {
								$ecommission_amount = $c->commission_amount;
							}
						} else {
							$ecommission_amount = $c->commission_amount;
						}

						if ($c->commission_type == 9) {
							$g_ordinary_wage += $ecommission_amount;
						} elseif ($c->commission_type == 10) {
							$g_additional_wage += $ecommission_amount;
						}

						if ($c->sdl == 1) {
							$g_sdl += $ecommission_amount;
						}
						if ($c->shg == 1) {
							$g_shg += $ecommission_amount;
						}

						$commissions_data = array(
							'payslip_id' => $result,
							'employee_id' => $this->input->post('emp_id'),
							'salary_month' => $this->input->post('pay_date'),
							'commission_id' => $c->commission_type,
							'commission_amount' => $ecommission_amount,
							'created_at' => date('d-m-Y h:i:s')
						);
						$this->Payroll_model->add_salary_payslip_commissions($commissions_data);

						$commission_amount += $ecommission_amount;
					}
				}

				//share options
				$share_options_amount = 0;
				$share_options = $this->Employees_model->getEmployeeShareOptions($this->input->post('emp_id'), $this->input->post('pay_date'));
				if ($share_options) {
					$eebr_amount = 0;
					$eris_amount = 0;
					foreach ($share_options as $s) {
						$scheme = $s->so_scheme;
						if ($scheme == 1) {
							$price_doe = $s->price_date_of_excercise;
							$price_ex = $s->excercise_price;
							$no_shares = $s->no_of_shares;
							$amount = ($price_doe - $price_ex) * $no_shares;
							$eebr_amount += $amount;
						} else {
							$price_doe = $s->price_date_of_excercise;
							$price_dog = $s->price_date_of_grant;
							$price_ex = $s->excercise_price;
							$no_shares = $s->no_of_shares;

							$tax_exempt_amount = ($price_doe - $price_dog) * $no_shares;
							$tax_no_exempt_amount = ($price_dog - $price_ex) * $no_shares;
							$eris_amount += $tax_exempt_amount + $tax_no_exempt_amount;
						}
					}
					$share_options_amount = round($eebr_amount + $eris_amount, 2);
					$g_additional_wage += $share_options_amount;
					$g_sdl += $share_options_amount;
					$g_shg += $share_options_amount;

					$share_options_data = array(
						'payslip_id' => $result,
						'employee_id' => $this->input->post('emp_id'),
						'salary_month' => $this->input->post('pay_date'),
						'amount' => round($share_options_amount, 2)
					);
					$this->Payroll_model->add_salary_payslip_share_options($share_options_data);
				}

				// set other payments
				$salary_other_payments = $this->Employees_model->read_salary_other_payments($this->input->post('emp_id'));
				$count_other_payment = $this->Employees_model->count_employee_other_payments($this->input->post('emp_id'));
				$other_payment_amount = 0;
				if ($count_other_payment > 0) {
					foreach ($salary_other_payments as $sl_other_payments) {
						$esl_other_payments = $sl_other_payments->payments_amount;
						if ($system[0]->is_half_monthly == 1) {
							if ($system[0]->half_deduct_month == 2) {
								$epayments_amount = $esl_other_payments / 2;
							} else {
								$epayments_amount = $esl_other_payments;
							}
						} else {
							$epayments_amount = $esl_other_payments;
						}
						$other_payments_data = array(
							'payslip_id' => $result,
							'employee_id' => $this->input->post('emp_id'),
							'salary_month' => $this->input->post('pay_date'),
							'payments_title' => $sl_other_payments->payments_title,
							'payments_amount' => $epayments_amount,
							'created_at' => date('d-m-Y h:i:s')
						);
						$this->Payroll_model->add_salary_payslip_other_payments($other_payments_data);
					}
				}

				// set statutory_deductions
				$salary_statutory_deductions = $this->Employees_model->read_salary_statutory_deductions($this->input->post('emp_id'));
				$count_statutory_deductions = $this->Employees_model->count_employee_statutory_deductions($this->input->post('emp_id'));
				$statutory_deductions_amount = 0;
				if ($count_statutory_deductions > 0) {
					foreach ($salary_statutory_deductions as $sl_statutory_deduction) {
						$esl_statutory_deduction = $sl_statutory_deduction->deduction_amount;
						if ($system[0]->is_half_monthly == 1) {
							if ($system[0]->half_deduct_month == 2) {
								$ededuction_amount = $esl_statutory_deduction / 2;
							} else {
								$ededuction_amount = $esl_statutory_deduction;
							}
						} else {
							$ededuction_amount = $esl_statutory_deduction;
						}
						$statutory_deduction_data = array(
							'payslip_id' => $result,
							'employee_id' => $this->input->post('emp_id'),
							'salary_month' => $this->input->post('pay_date'),
							'deduction_title' => $sl_statutory_deduction->deduction_title,
							'deduction_amount' => $ededuction_amount,
							'created_at' => date('d-m-Y h:i:s')
						);
						$this->Payroll_model->add_salary_payslip_statutory_deductions($statutory_deduction_data);
					}
				}

				// set loan
				$salary_loan_deduction = $this->Employees_model->read_salary_loan_deductions($this->input->post('emp_id'));
				$count_loan_deduction = $this->Employees_model->count_employee_deductions($this->input->post('emp_id'));
				$loan_de_amount = 0;
				if ($count_loan_deduction > 0) {
					foreach ($salary_loan_deduction as $sl_salary_loan_deduction) {
						$esl_salary_loan_deduction = $sl_salary_loan_deduction->loan_deduction_amount;
						if ($system[0]->is_half_monthly == 1) {
							if ($system[0]->half_deduct_month == 2) {
								$eloan_deduction_amount = $esl_salary_loan_deduction / 2;
							} else {
								$eloan_deduction_amount = $esl_salary_loan_deduction;
							}
						} else {
							$eloan_deduction_amount = $esl_salary_loan_deduction;
						}
						$loan_data = array(
							'payslip_id' => $result,
							'employee_id' => $this->input->post('emp_id'),
							'salary_month' => $this->input->post('pay_date'),
							'loan_title' => $sl_salary_loan_deduction->loan_deduction_title,
							'loan_amount' => $eloan_deduction_amount,
							'created_at' => date('d-m-Y h:i:s')
						);
						$_loan_data = $this->Payroll_model->add_salary_payslip_loan($loan_data);
					}
				}

				// set overtime
				// $salary_overtime = $this->Employees_model->read_salary_overtime($this->input->post('emp_id'));
				// $count_overtime = $this->Employees_model->count_employee_overtime($this->input->post('emp_id'));
				// $overtime_amount = 0;
				// if($count_overtime > 0) {
				// 	foreach($salary_overtime as $sl_overtime){
				// 		$eovertime_hours = $sl_overtime->overtime_hours;
				// 		$eovertime_rate = $sl_overtime->overtime_rate;
				// 		if($system[0]->is_half_monthly==1){
				// 			if($system[0]->half_deduct_month==2){
				// 				$esl_overtime_hr = $eovertime_hours/2;
				// 				$esl_overtime_rate = $eovertime_rate/2;
				// 			} else {
				// 				$esl_overtime_hr = $eovertime_hours;
				// 				$esl_overtime_rate = $eovertime_rate;
				// 			}
				// 		} else {
				// 			$esl_overtime_hr = $eovertime_hours;
				// 			$esl_overtime_rate = $eovertime_rate;
				// 		}
				// 		$overtime_data = array(
				// 		'payslip_id' => $result,
				// 		'employee_id' => $this->input->post('emp_id'),
				// 		'overtime_salary_month' => $this->input->post('pay_date'),
				// 		'overtime_title' => $sl_overtime->overtime_type,
				// 		'overtime_no_of_days' => $sl_overtime->no_of_days,
				// 		'overtime_hours' => $esl_overtime_hr,
				// 		'overtime_rate' => $esl_overtime_rate,
				// 		'created_at' => date('d-m-Y h:i:s')
				// 		);
				// 		$_overtime_data = $this->Payroll_model->add_salary_payslip_overtime($overtime_data);
				// 	}
				// }

				$overtime_amount = 0;
				$overtime = $this->Overtime_request_model->getEmployeeMonthOvertime($this->input->post('emp_id'), $this->input->post('pay_date'));
				if ($overtime) {
					$ot_days = 0;
					$ot_hrs = 0;
					$ot_mins = 0;
					foreach ($overtime as $ot) {
						$total_hours = explode(':', $ot->total_hours);
						$ot_hrs += $total_hours[0];
						$ot_mins += $total_hours[1];
						$ot_days += 1;
					}
					if ($ot_mins > 0) {
						$ot_hrs += round($ot_mins / 60, 2);
					}

					//overtime rate
					$overtime_rate = $this->Employees_model->getEmployeeOvertimeRate($this->input->post('emp_id'));
					if ($overtime_rate) {
						$rate = $overtime_rate->overtime_pay_rate;
					} else {
						$week_hours = 44;
						// if($this->input->post('office_shift_id')) {
						// 	$shift = $this->Employees_model->read_shift_information($this->input->post('office_shift_id'));
						// 	if($shift) {
						// 		if($shift[0]->monday_in_time != '' && $shift[0]->monday_out_time != '') {
						// 			$time1 = $shift[0]->monday_in_time;
						// 			$time2 = $shift[0]->monday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 		if($shift[0]->tuesday_in_time != '' && $shift[0]->tuesday_out_time != '') {
						// 			$time1 = $shift[0]->tuesday_in_time;
						// 			$time2 = $shift[0]->tuesday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 		if($shift[0]->wednesday_in_time != '' && $shift[0]->wednesday_out_time != '') {
						// 			$time1 = $shift[0]->wednesday_in_time;
						// 			$time2 = $shift[0]->wednesday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 		if($shift[0]->thursday_in_time != '' && $shift[0]->thursday_out_time != '') {
						// 			$time1 = $shift[0]->thursday_in_time;
						// 			$time2 = $shift[0]->thursday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 		if($shift[0]->friday_in_time != '' && $shift[0]->friday_out_time != '') {
						// 			$time1 = $shift[0]->friday_in_time;
						// 			$time2 = $shift[0]->friday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 		if($shift[0]->saturday_in_time != '' && $shift[0]->saturday_out_time != '') {
						// 			$time1 = $shift[0]->saturday_in_time;
						// 			$time2 = $shift[0]->saturday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 		if($shift[0]->sunday_in_time != '' && $shift[0]->sunday_out_time != '') {
						// 			$time1 = $shift[0]->sunday_in_time;
						// 			$time2 = $shift[0]->sunday_out_time;
						// 			$time1 = explode(':',$time1);
						// 			$time2 = explode(':',$time2);
						// 			$hours1 = $time1[0];
						// 			$hours2 = $time2[0];
						// 			$mins1 = $time1[1];
						// 			$mins2 = $time2[1];
						// 			$hours = $hours2 - $hours1;
						// 			$mins = 0;
						// 			if($hours < 0)
						// 			{
						// 				$hours = 24 + $hours;
						// 			}
						// 			if($mins2 >= $mins1) {
						// 				$mins = $mins2 - $mins1;
						// 			}
						// 			else {
						// 				$mins = ($mins2 + 60) - $mins1;
						// 				$hours--;
						// 			}
						// 			if($mins > 0) {
						// 				$hours += round($mins / 60, 2);
						// 			}
						// 			$week_hours += $hours;
						// 		}
						// 	}	
						// }else {
						// 	$week_hours = 40;
						// }
						$rate = round((12 * $basic_salary) / (52 * $week_hours), 2);
						$rate = $rate * 1.5;
					}

					if ($ot_hrs > 0) {
						$overtime_amount = round($ot_hrs * $rate, 2);
					}
					if ($system[0]->is_half_monthly == 1) {
						if ($system[0]->half_deduct_month == 2) {
							$overtime_amount = $overtime_amount / 2;
						}
					}
					$g_ordinary_wage += $overtime_amount;
					$g_sdl += $overtime_amount;

					$overtime_data = array(
						'payslip_id' => $result,
						'employee_id' => $this->input->post('emp_id'),
						'overtime_salary_month' => $this->input->post('pay_date'),
						'overtime_no_of_days' => $ot_days,
						'overtime_hours' => $ot_hrs,
						'overtime_rate' => $rate,
						'total_overtime' => $overtime_amount,
						'created_at' => date('d-m-Y h:i:s')
					);
					$_overtime_data = $this->Payroll_model->add_salary_payslip_overtime($overtime_data);
				}

				//cpf
				$total_cpf = $this->input->post('total_cpf');
				if ($total_cpf && $total_cpf > 0) {
					$ow_paid = $this->input->post('ow_paid');

					$cpf_data = [
						'payslip_id' => $result,
						// 'month_year' => $this->input->post('pay_date'). '-01',
						'month_year' => '01-' . $this->input->post('pay_date'),
						'ow_paid' => $ow_paid,
						'ow_cpf' => $this->input->post('ow_cpf'),
						'ow_cpf_employer' => $this->input->post('ow_cpf_employer'),
						'ow_cpf_employee' => $this->input->post('ow_cpf_employee'),
						'aw_paid' => $this->input->post('aw_paid'),
						'aw_cpf' => $this->input->post('aw_cpf'),
						'aw_cpf_employer' => $this->input->post('aw_cpf_employer'),
						'aw_cpf_employee' => $this->input->post('aw_cpf_employee')
					];

					$cpf_payslip = $this->Cpf_payslip_model->add_cpf_payslip($cpf_data);
				}

				//Other Fund Contributions
				$employee_contributions = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($this->input->post('emp_id'));
				if ($employee_contributions) {
					$fund_deduction_amount = 0;
					$gross_s = $g_shg;
					$contribution_id = $employee_contributions->contribution_id;
					$contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);

					$fund_deduction_amount += $contribution_amount;
					$cdata = array(
						'payslip_id' => $result,
						'contribution_id' => $contribution_id,
						'contribution_amount' => $contribution_amount
					);
					$this->Contribution_fund_model->setContributionPayslip($cdata);
				}

				//ASHG Fund Contributions
				$employee_ashg_contributions = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($this->input->post('emp_id'));
				if ($employee_ashg_contributions) {
					$fund_deduction_amount = 0;
					$gross_s = $g_shg;
					$contribution_id = $employee_ashg_contributions->contribution_id;
					$contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);

					$fund_deduction_amount += $contribution_amount;
					$cdata = array(
						'payslip_id' => $result,
						'contribution_id' => $contribution_id,
						'contribution_amount' => $contribution_amount
					);
					$this->Contribution_fund_model->setContributionPayslip($cdata);
				}

				//sdl
				$sdl = 0;
				if ($g_sdl > 1 && $g_sdl <= 800) {
					$sdl = 2;
				} elseif ($g_sdl > 800 && $g_sdl <= 4500) {
					$sdl_amount = (0.25 * $g_sdl) / 100;
					$sdl = $sdl_amount;
				} elseif ($g_sdl > 4500) {
					$sdl = 11.25;
				}

				$cdata = array(
					'payslip_id' => $result,
					'contribution_id' => 5,
					'contribution_amount' => $sdl
				);
				$this->Contribution_fund_model->setContributionPayslip($cdata);

				$Return['result'] = $this->lang->line('xin_success_payment_paid');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	// Validate and add info in database > add monthly payment
	public function add_half_pay_to_all()
	{

		/* Define return | here result is used to return user data and error for error message */
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		if ($this->input->post('add_type') == 'payroll') {
			if ($this->input->post('company_id') == 0 && $this->input->post('location_id') == 0 && $this->input->post('department_id') == 0) {
				$result = $this->Xin_model->all_employees();
			} else if ($this->input->post('company_id') != 0 && $this->input->post('location_id') == 0 && $this->input->post('department_id') == 0) {
				$eresult = $this->Payroll_model->get_company_payroll_employees($this->input->post('company_id'));
				$result = $eresult->result();
			} else if ($this->input->post('company_id') != 0 && $this->input->post('location_id') != 0 && $this->input->post('department_id') == 0) {
				$eresult = $this->Payroll_model->get_company_location_payroll_employees($this->input->post('company_id'), $this->input->post('location_id'));
				$result = $eresult->result();
			} else if ($this->input->post('company_id') != 0 && $this->input->post('location_id') != 0 && $this->input->post('department_id') != 0) {
				$eresult = $this->Payroll_model->get_company_location_dep_payroll_employees($this->input->post('company_id'), $this->input->post('location_id'), $this->input->post('department_id'));
				$result = $eresult->result();
			} else {
				$Return['error'] = $this->lang->line('xin_record_not_found');
			}
			$system = $this->Xin_model->read_setting_info(1);
			$system_settings = system_settings_info(1);
			if ($system_settings->online_payment_account == '') {
				$online_payment_account = 0;
			} else {
				$online_payment_account = $system_settings->online_payment_account;
			}
			foreach ($result as $empid) {
				$user_id = $empid->user_id;
				$user = $this->Xin_model->read_user_info($user_id);

				if ($system[0]->is_half_monthly == 1) {
					$is_half_monthly_payroll = 1;
				} else {
					$is_half_monthly_payroll = 0;
				}
				/* Server side PHP input validation */
				if ($empid->wages_type == 1) {
					if ($system[0]->is_half_monthly == 1) {
						$basic_salary = $empid->basic_salary / 2;
					} else {
						$basic_salary = $empid->basic_salary;
					}
				} else {
					$basic_salary = $empid->daily_wages;
				}
				if ($basic_salary > 0) {
					// get designation
					$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
					if (!is_null($designation)) {
						$designation_id = $designation[0]->designation_id;
					} else {
						$designation_id = 1;
					}
					// department
					$department = $this->Department_model->read_department_information($user[0]->department_id);
					if (!is_null($department)) {
						$department_id = $department[0]->department_id;
					} else {
						$department_id = 1;
					}

					$salary_allowances = $this->Employees_model->read_salary_allowances($user_id);
					$count_allowances = $this->Employees_model->count_employee_allowances($user_id);
					$allowance_amount = 0;
					if ($count_allowances > 0) {
						foreach ($salary_allowances as $sl_allowances) {
							if ($system[0]->is_half_monthly == 1) {
								if ($system[0]->half_deduct_month == 2) {
									$eallowance_amount = $sl_allowances->allowance_amount / 2;
								} else {
									$eallowance_amount = $sl_allowances->allowance_amount;
								}
							} else {
								$eallowance_amount = $sl_allowances->allowance_amount;
							}
							$allowance_amount += $eallowance_amount;
							//  $allowance_amount += $sl_allowances->allowance_amount;
						}
					} else {
						$allowance_amount = 0;
					}
					// 3: all loan/deductions
					$salary_loan_deduction = $this->Employees_model->read_salary_loan_deductions($user_id);
					$count_loan_deduction = $this->Employees_model->count_employee_deductions($user_id);
					$loan_de_amount = 0;
					if ($count_loan_deduction > 0) {
						foreach ($salary_loan_deduction as $sl_salary_loan_deduction) {
							if ($system[0]->is_half_monthly == 1) {
								if ($system[0]->half_deduct_month == 2) {
									$er_loan = $sl_salary_loan_deduction->loan_deduction_amount / 2;
								} else {
									$er_loan = $sl_salary_loan_deduction->loan_deduction_amount;
								}
							} else {
								$er_loan = $sl_salary_loan_deduction->loan_deduction_amount;
							}
							$loan_de_amount += $er_loan;
							// $loan_de_amount += $sl_salary_loan_deduction->loan_deduction_amount;
						}
					} else {
						$loan_de_amount = 0;
					}


					// 5: overtime
					$salary_overtime = $this->Employees_model->read_salary_overtime($user_id);
					$count_overtime = $this->Employees_model->count_employee_overtime($user_id);
					$overtime_amount = 0;
					if ($count_overtime > 0) {
						foreach ($salary_overtime as $sl_overtime) {
							//$overtime_total = $sl_overtime->overtime_hours * $sl_overtime->overtime_rate;
							//$overtime_amount += $overtime_total;
							if ($system[0]->is_half_monthly == 1) {
								if ($system[0]->half_deduct_month == 2) {
									$eovertime_hours = $sl_overtime->overtime_hours / 2;
									$eovertime_rate = $sl_overtime->overtime_rate / 2;
								} else {
									$eovertime_hours = $sl_overtime->overtime_hours;
									$eovertime_rate = $sl_overtime->overtime_rate;
								}
							} else {
								$eovertime_hours = $sl_overtime->overtime_hours;
								$eovertime_rate = $sl_overtime->overtime_rate;
							}
							$overtime_amount += $eovertime_hours * $eovertime_rate;
						}
					} else {
						$overtime_amount = 0;
					}



					// 6: statutory deductions
					// 4: other payment
					$other_payments = $this->Employees_model->set_employee_other_payments($user_id);
					$other_payments_amount = 0;
					if (!is_null($other_payments)):
						foreach ($other_payments->result() as $sl_other_payments) {
							//$other_payments_amount += $sl_other_payments->payments_amount;
							if ($system[0]->is_half_monthly == 1) {
								if ($system[0]->half_deduct_month == 2) {
									$epayments_amount = $sl_other_payments->payments_amount / 2;
								} else {
									$epayments_amount = $sl_other_payments->payments_amount;
								}
							} else {
								$epayments_amount = $sl_other_payments->payments_amount;
							}
							$other_payments_amount += $epayments_amount;
						}
					endif;
					// all other payment
					$all_other_payment = $other_payments_amount;
					// 5: commissions
					$commissions = $this->Employees_model->set_employee_commissions($user_id);
					if (!is_null($commissions)):
						$commissions_amount = 0;
						foreach ($commissions->result() as $sl_commissions) {
							if ($system[0]->is_half_monthly == 1) {
								if ($system[0]->half_deduct_month == 2) {
									$ecommissions_amount = $sl_commissions->commission_amount / 2;
								} else {
									$ecommissions_amount = $sl_commissions->commission_amount;
								}
							} else {
								$ecommissions_amount = $sl_commissions->commission_amount;
							}
							$commissions_amount += $ecommissions_amount;
							// $commissions_amount += $sl_commissions->commission_amount;
						}
					endif;
					// 6: statutory deductions
					$statutory_deductions = $this->Employees_model->set_employee_statutory_deductions($user_id);
					if (!is_null($statutory_deductions)):
						$statutory_deductions_amount = 0;
						foreach ($statutory_deductions->result() as $sl_statutory_deductions) {
							if ($system[0]->statutory_fixed != 'yes'):
								$sta_salary = $basic_salary;
								$st_amount = $sta_salary / 100 * $sl_statutory_deductions->deduction_amount;
								if ($system[0]->is_half_monthly == 1) {
									if ($system[0]->half_deduct_month == 2) {
										$single_sd = $st_amount / 2;
									} else {
										$single_sd = $st_amount;
									}
								} else {
									$single_sd = $st_amount;
								}
								$statutory_deductions_amount += $single_sd;
							else:
								if ($system[0]->is_half_monthly == 1) {
									if ($system[0]->half_deduct_month == 2) {
										$single_sd = $sl_statutory_deductions->deduction_amount / 2;
									} else {
										$single_sd = $sl_statutory_deductions->deduction_amount;
									}
								} else {
									$single_sd = $sl_statutory_deductions->deduction_amount;
								}
								$statutory_deductions_amount += $single_sd;
								//$statutory_deductions_amount += $sl_statutory_deductions->deduction_amount;
							endif;
						}
					endif;

					// add amount
					$add_salary = $allowance_amount + $basic_salary + $overtime_amount + $other_payments_amount + $commissions_amount;
					// add amount
					$net_salary_default = $add_salary - $loan_de_amount - $statutory_deductions_amount;
					$net_salary = $net_salary_default;
					$net_salary = number_format((float) $net_salary, 2, '.', '');
					$jurl = random_string('alnum', 40);
					$data = array(
						'employee_id' => $user_id,
						'department_id' => $department_id,
						'company_id' => $user[0]->company_id,
						'designation_id' => $designation_id,
						'salary_month' => $this->input->post('month_year'),
						'basic_salary' => $basic_salary,
						'net_salary' => $net_salary,
						'wages_type' => $empid->wages_type,
						'total_allowances' => $allowance_amount,
						'total_loan' => $loan_de_amount,
						'total_overtime' => $overtime_amount,
						'total_commissions' => $commissions_amount,
						'total_statutory_deductions' => $statutory_deductions_amount,
						'total_other_payments' => $other_payments_amount,
						'is_half_monthly_payroll' => $is_half_monthly_payroll,
						'is_payment' => '1',
						'payslip_type' => 'full_monthly',
						'payslip_key' => $jurl,
						'year_to_date' => date('d-m-Y'),
						'created_at' => date('d-m-Y h:i:s')
					);
					$result = $this->Payroll_model->add_salary_payslip($data);

					if ($result) {
						$ivdata = array(
							'amount' => $net_salary,
							'account_id' => $online_payment_account,
							'transaction_type' => 'expense',
							'dr_cr' => 'cr',
							'transaction_date' => date('Y-m-d'),
							'payer_payee_id' => $user_id,
							'payment_method_id' => 3,
							'description' => 'Payroll Payments',
							'reference' => 'Payroll Payments',
							'invoice_id' => $result,
							'client_id' => $user_id,
							'created_at' => date('Y-m-d H:i:s')
						);
						$this->Finance_model->add_transactions($ivdata);
						// update data in bank account
						$account_id = $this->Finance_model->read_bankcash_information($online_payment_account);
						$acc_balance = $account_id[0]->account_balance - $net_salary;

						$data3 = array(
							'account_balance' => $acc_balance
						);
						$this->Finance_model->update_bankcash_record($data3, $online_payment_account);

						$salary_allowances = $this->Employees_model->read_salary_allowances($user_id);
						$count_allowances = $this->Employees_model->count_employee_allowances($user_id);
						$allowance_amount = 0;
						if ($count_allowances > 0) {
							foreach ($salary_allowances as $sl_allowances) {
								$allowance_data = array(
									'payslip_id' => $result,
									'employee_id' => $user_id,
									'salary_month' => $this->input->post('month_year'),
									'allowance_title' => $sl_allowances->allowance_title,
									'allowance_amount' => $sl_allowances->allowance_amount,
									'created_at' => date('d-m-Y h:i:s')
								);
								$_allowance_data = $this->Payroll_model->add_salary_payslip_allowances($allowance_data);
							}
						}
						// set commissions
						$salary_commissions = $this->Employees_model->read_salary_commissions($user_id);
						$count_commission = $this->Employees_model->count_employee_commissions($user_id);
						$commission_amount = 0;
						if ($count_commission > 0) {
							foreach ($salary_commissions as $sl_commission) {
								$commissions_data = array(
									'payslip_id' => $result,
									'employee_id' => $user_id,
									'salary_month' => $this->input->post('month_year'),
									'commission_title' => $sl_commission->commission_title,
									'commission_amount' => $sl_commission->commission_amount,
									'created_at' => date('d-m-Y h:i:s')
								);
								$this->Payroll_model->add_salary_payslip_commissions($commissions_data);
							}
						}
						// set other payments
						$salary_other_payments = $this->Employees_model->read_salary_other_payments($user_id);
						$count_other_payment = $this->Employees_model->count_employee_other_payments($user_id);
						$other_payment_amount = 0;
						if ($count_other_payment > 0) {
							foreach ($salary_other_payments as $sl_other_payments) {
								$other_payments_data = array(
									'payslip_id' => $result,
									'employee_id' => $user_id,
									'salary_month' => $this->input->post('month_year'),
									'payments_title' => $sl_other_payments->payments_title,
									'payments_amount' => $sl_other_payments->payments_amount,
									'created_at' => date('d-m-Y h:i:s')
								);
								$this->Payroll_model->add_salary_payslip_other_payments($other_payments_data);
							}
						}
						// set statutory_deductions
						$salary_statutory_deductions = $this->Employees_model->read_salary_statutory_deductions($user_id);
						$count_statutory_deductions = $this->Employees_model->count_employee_statutory_deductions($user_id);
						$statutory_deductions_amount = 0;
						if ($count_statutory_deductions > 0) {
							foreach ($salary_statutory_deductions as $sl_statutory_deduction) {
								$statutory_deduction_data = array(
									'payslip_id' => $result,
									'employee_id' => $user_id,
									'salary_month' => $this->input->post('month_year'),
									'deduction_title' => $sl_statutory_deduction->deduction_title,
									'deduction_amount' => $sl_statutory_deduction->deduction_amount,
									'created_at' => date('d-m-Y h:i:s')
								);
								$this->Payroll_model->add_salary_payslip_statutory_deductions($statutory_deduction_data);
							}
						}
						$salary_loan_deduction = $this->Employees_model->read_salary_loan_deductions($user_id);
						$count_loan_deduction = $this->Employees_model->count_employee_deductions($user_id);
						$loan_de_amount = 0;
						if ($count_loan_deduction > 0) {
							foreach ($salary_loan_deduction as $sl_salary_loan_deduction) {
								$loan_data = array(
									'payslip_id' => $result,
									'employee_id' => $user_id,
									'salary_month' => $this->input->post('month_year'),
									'loan_title' => $sl_salary_loan_deduction->loan_deduction_title,
									'loan_amount' => $sl_salary_loan_deduction->loan_deduction_amount,
									'created_at' => date('d-m-Y h:i:s')
								);
								$_loan_data = $this->Payroll_model->add_salary_payslip_loan($loan_data);
							}
						}
						$salary_overtime = $this->Employees_model->read_salary_overtime($user_id);
						$count_overtime = $this->Employees_model->count_employee_overtime($user_id);
						$overtime_amount = 0;
						if ($count_overtime > 0) {
							foreach ($salary_overtime as $sl_overtime) {
								//$overtime_total = $sl_overtime->overtime_hours * $sl_overtime->overtime_rate;
								$overtime_data = array(
									'payslip_id' => $result,
									'employee_id' => $user_id,
									'overtime_salary_month' => $this->input->post('month_year'),
									'overtime_title' => $sl_overtime->overtime_type,
									'overtime_no_of_days' => $sl_overtime->no_of_days,
									'overtime_hours' => $sl_overtime->overtime_hours,
									'overtime_rate' => $sl_overtime->overtime_rate,
									'created_at' => date('d-m-Y h:i:s')
								);
								$_overtime_data = $this->Payroll_model->add_salary_payslip_overtime($overtime_data);
							}
						}

						$Return['result'] = $this->lang->line('xin_success_payment_paid');
					} else {
						$Return['error'] = $this->lang->line('xin_error_msg');
					}
				} // if basic salary
			}
			$Return['result'] = $this->lang->line('xin_success_payment_paid');
			$this->output($Return);
			exit;
		} // f
	}

	// Validate and add info in database > add monthly payment
	public function add_pay_to_all()
	{

		/* Define return | here result is used to return user data and error for error message */
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$Return['csrf_hash'] = $this->security->get_csrf_hash();

		if ($this->input->post('add_type') == 'payroll') {
			$p_date = $this->input->post('month_year');
			if ($this->input->post('company_id') == 0 && $this->input->post('location_id') == 0 && $this->input->post('department_id') == 0) {
				$eresult = $this->Payroll_model->get_all_employees($p_date);
				$result = $eresult->result();
			} else if ($this->input->post('company_id') != 0 && $this->input->post('location_id') == 0 && $this->input->post('department_id') == 0) {
				$eresult = $this->Payroll_model->get_company_payroll_employees($this->input->post('company_id'), $p_date);
				$result = $eresult->result();
			} else if ($this->input->post('company_id') != 0 && $this->input->post('location_id') != 0 && $this->input->post('department_id') == 0) {
				$eresult = $this->Payroll_model->get_company_location_payroll_employees($this->input->post('company_id'), $this->input->post('location_id'), $p_date);
				$result = $eresult->result();
			} else if ($this->input->post('company_id') != 0 && $this->input->post('location_id') != 0 && $this->input->post('department_id') != 0) {
				$eresult = $this->Payroll_model->get_company_location_dep_payroll_employees($this->input->post('company_id'), $this->input->post('location_id'), $this->input->post('department_id'), $p_date);
				$result = $eresult->result();
			} else {
				$Return['error'] = $this->lang->line('xin_record_not_found');
			}
			$system = $this->Xin_model->read_setting_info(1);
			$system_settings = system_settings_info(1);

			if ($system_settings->online_payment_account == '') {
				$online_payment_account = 0;
			} else {
				$online_payment_account = $system_settings->online_payment_account;
			}
			// print_r($result);exit;
			foreach ($result as $empid) {
				$user_id = $empid->user_id;
				$user = $this->Xin_model->read_user_info($user_id);

				// office shift
				$office_shift = $this->Timesheet_model->read_office_shift_information($user[0]->office_shift_id);

				/* Server side PHP input validation */
				if ($empid->wages_type == 1) {
					$basic_salary = $empid->basic_salary;
				} else {
					$basic_salary = $empid->daily_wages;
				}
				$pay_count = $this->Payroll_model->read_make_payment_payslip_check($user_id, $this->input->post('month_year'));
				if ($pay_count->num_rows() > 0) {
					$pay_val = $this->Payroll_model->read_make_payment_payslip($user_id, $this->input->post('month_year'));
					$this->payslip_delete_all($pay_val[0]->payslip_id);
				}

				if ($basic_salary > 0) {
					/**
					 * Local Variable
					 */
					$g_ordinary_wage = 0;
					$g_additional_wage = 0;
					$g_shg = 0;
					$g_sdl = 0;

					// get designation
					$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
					if (!is_null($designation)) {
						$designation_id = $designation[0]->designation_id;
					} else {
						$designation_id = 1;
					}
					// department
					$department = $this->Department_model->read_department_information($user[0]->department_id);
					if (!is_null($department)) {
						$department_id = $department[0]->department_id;
					} else {
						$department_id = 1;
					}

					$g_ordinary_wage += $basic_salary;
					$g_shg += $basic_salary;
					$g_sdl += $basic_salary;

					// 2: all allowances
					$allowance_amount = 0;
					$gross_allowance_amount = 0;
					$salary_allowances = $this->Employees_model->getEmployeeMonthlyAllowance($user_id, $p_date);
					if ($salary_allowances) {
						foreach ($salary_allowances as $sa) {
							if ($system[0]->is_half_monthly == 1) {
								if ($system[0]->half_deduct_month == 2) {
									$eallowance_amount = $sa->allowance_amount / 2;
								} else {
									$eallowance_amount = $sa->allowance_amount;
								}
							} else {
								$eallowance_amount = $sa->allowance_amount;
							}

							if (!empty($sa->salary_month)) {
								$g_additional_wage += $eallowance_amount;
							} else {
								$g_ordinary_wage += $eallowance_amount;
								if ($sa->id == 2) {
									$gross_allowance_amount = $eallowance_amount;
								}
							}

							if ($sa->sdl == 1) {
								$g_sdl += $eallowance_amount;
							}
							if ($sa->shg == 1) {
								$g_shg += $eallowance_amount;
							}

							$allowance_amount += $eallowance_amount;
						}
					}

					// $salary_allowances = $this->Employees_model->read_salary_allowances($user_id);
					// $count_allowances = $this->Employees_model->count_employee_allowances($user_id);
					// $allowance_amount = 0;
					// if($count_allowances > 0) {
					// 	foreach($salary_allowances as $sl_allowances){
					// 		$allowance_amount += $sl_allowances->allowance_amount;
					// 	}
					// } else {
					// 	$allowance_amount = 0;
					// }

					//3: Gross rate of pay (unpaid leave deduction)
					$holidays_count = 0;
					$no_of_working_days = 0;
					$month_start_date = new DateTime('01-' . $p_date);
					$month_end_date = new DateTime($month_start_date->format('Y-m-t'));
					$month_end_date->modify('+1 day');
					$interval = new DateInterval('P1D');
					$period = new DatePeriod($month_start_date, $interval, $month_end_date);
					foreach ($period as $p) {
						$period_day = $p->format('l');
						$period_date = $p->format('Y-m-d');

						//holidays in a month
						$is_holiday = $this->Timesheet_model->is_holiday_on_date($user[0]->company_id, $period_date);
						if ($is_holiday) {
							$holidays_count += 1;
						}

						//working days excluding holidays based on office shift
						if ($period_day == 'Monday') {
							if ($office_shift[0]->monday_in_time != '') {
								$no_of_working_days += 1;
							}
						} else if ($period_day == 'Tuesday') {
							if ($office_shift[0]->tuesday_in_time != '') {
								$no_of_working_days += 1;
							}
						} else if ($period_day == 'Wednesday') {
							if ($office_shift[0]->wednesday_in_time != '') {
								$no_of_working_days += 1;
							}
						} else if ($period_day == 'Thursday') {
							if ($office_shift[0]->thursday_in_time != '') {
								$no_of_working_days += 1;
							}
						} else if ($period_day == 'Friday') {
							if ($office_shift[0]->friday_in_time != '') {
								$no_of_working_days += 1;
							}
						} else if ($period_day == 'Saturday') {
							if ($office_shift[0]->saturday_in_time != '') {
								$no_of_working_days += 1;
							}
						} else if ($period_day == 'Sunday') {
							if ($office_shift[0]->sunday_in_time != '') {
								$no_of_working_days += 1;
							}
						}
					}

					//unpaid leave
					$unpaid_leave_amount = 0;
					$leaves_taken_count = 0;
					$leave_period = array();
					$unpaid_leaves = $this->Employees_model->getEmployeeMonthUnpaidLeaves($user_id, $p_date);
					if ($unpaid_leaves) {
						foreach ($unpaid_leaves as $k => $l) {
							$pay_date_month = new DateTime('01-' . $p_date);
							$l_from_date = new DateTime($l->from_date);
							$l_to_date = new DateTime($l->to_date);

							if ($l_from_date->format('m') == $l_to_date->format('m')) {
								$start_date = $l_from_date;
								$end_date = $l_to_date;
							} elseif ($l_from_date->format('m') == $pay_date_month->format('m')) {
								$start_date = $l_from_date;
								$end_date = new DateTime($start_date->format('Y-m-t'));
							} elseif ($l_to_date->format('m') == $pay_date_month->format('m')) {
								$start_date = $pay_date_month;
								$end_date = $l_to_date;
							}
							$end_date->modify('+1 day');
							$interval = new DateInterval('P1D');
							$period = new DatePeriod($start_date, $interval, $end_date);
							foreach ($period as $d) {
								$p_day = $d->format('l');
								if ($p_day == 'Monday') {
									if ($office_shift[0]->monday_in_time != '') {
										$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
										if ($l->is_half_day == 0) {
											$leaves_taken_count += 1;
										} else {
											$leaves_taken_count += 0.5;
										}
									}
								} else if ($p_day == 'Tuesday') {
									if ($office_shift[0]->tuesday_in_time != '') {
										$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
										if ($l->is_half_day == 0) {
											$leaves_taken_count += 1;
										} else {
											$leaves_taken_count += 0.5;
										}
									}
								} else if ($p_day == 'Wednesday') {
									if ($office_shift[0]->wednesday_in_time != '') {
										$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
										if ($l->is_half_day == 0) {
											$leaves_taken_count += 1;
										} else {
											$leaves_taken_count += 0.5;
										}
									}
								} else if ($p_day == 'Thursday') {
									if ($office_shift[0]->thursday_in_time != '') {
										$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
										if ($l->is_half_day == 0) {
											$leaves_taken_count += 1;
										} else {
											$leaves_taken_count += 0.5;
										}
									}
								} else if ($p_day == 'Friday') {
									if ($office_shift[0]->friday_in_time != '') {
										$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
										if ($l->is_half_day == 0) {
											$leaves_taken_count += 1;
										} else {
											$leaves_taken_count += 0.5;
										}
									}
								} else if ($p_day == 'Saturday') {
									if ($office_shift[0]->saturday_in_time != '') {
										$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
										if ($l->is_half_day == 0) {
											$leaves_taken_count += 1;
										} else {
											$leaves_taken_count += 0.5;
										}
									}
								} else if ($p_day == 'Sunday') {
									if ($office_shift[0]->sunday_in_time != '') {
										$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
										if ($l->is_half_day == 0) {
											$leaves_taken_count += 1;
										} else {
											$leaves_taken_count += 0.5;
										}
									}
								}
							}
							$leave_period[$k]['is_half'] = $l->is_half_day;
							// if(count($leave_period) > 0) {
							// 	if($l->is_half_day == 0) {
							// 		$leaves_taken_count += count($leave_period);
							// 	}else {
							// 		$leaves_taken_count += count($leave_period)  / 2;
							// 	}
							// }
						}
					}

					$no_of_days_worked = ($no_of_working_days - ($leaves_taken_count + $holidays_count)) + $holidays_count;
					$gross_pay = round((($basic_salary + $gross_allowance_amount) / $no_of_working_days) * $no_of_days_worked, 2);
					$unpaid_leave_amount = ($basic_salary + $gross_allowance_amount) - $gross_pay;

					// echo 'Working days : '. $no_of_working_days . '<br>';
					// echo 'Holidays : '. $holidays_count . '<br>';
					// echo 'Leaves : '. $leaves_taken_count . '<br>';
					// echo 'Leave Days : ('. implode(", " , $leave_period)  . ')<br>';
					// echo 'Days Worked : '. $no_of_days_worked . '<br>';
					// echo 'Basic Pay : '. $g_ordinary_wage . '<br>';
					// echo 'Gross Pay : '. $gross_pay . '<br>';
					$g_ordinary_wage -= $unpaid_leave_amount;
					// echo 'Unpaid Leave : '. $unpaid_leave_amount . '<br>';
					// echo '<hr>';

					// 3: all loan/deductions
					$salary_loan_deduction = $this->Employees_model->read_salary_loan_deductions($user_id);
					$count_loan_deduction = $this->Employees_model->count_employee_deductions($user_id);
					$loan_de_amount = 0;
					if ($count_loan_deduction > 0) {
						foreach ($salary_loan_deduction as $sl_salary_loan_deduction) {
							$loan_de_amount += $sl_salary_loan_deduction->loan_deduction_amount;
						}
					} else {
						$loan_de_amount = 0;
					}


					// 5: overtime
					// $salary_overtime = $this->Employees_model->read_salary_overtime($user_id);
					// $count_overtime = $this->Employees_model->count_employee_overtime($user_id);
					// $overtime_amount = 0;
					// if($count_overtime > 0) {
					// 	foreach($salary_overtime as $sl_overtime){
					// 		$overtime_total = $sl_overtime->overtime_hours * $sl_overtime->overtime_rate;
					// 		$overtime_amount += $overtime_total;
					// 	}
					// } else {
					// 	$overtime_amount = 0;
					// }



					// 4: other payment
					$other_payments = $this->Employees_model->set_employee_other_payments($user_id);
					$other_payments_amount = 0;
					if (!is_null($other_payments)):
						foreach ($other_payments->result() as $sl_other_payments) {
							$other_payments_amount += $sl_other_payments->payments_amount;
						}
					endif;

					// all other payment
					$all_other_payment = $other_payments_amount;

					// 5: commissions
					// $commissions = $this->Employees_model->set_employee_commissions($user_id);
					// if(!is_null($commissions)):
					// 	$commissions_amount = 0;
					// 	foreach($commissions->result() as $sl_commissions) {
					// 		$commissions_amount += $sl_commissions->commission_amount;
					// 	}
					// endif;
					// commissions
					$commissions_amount = 0;
					$commissions = $this->Employees_model->getEmployeeMonthlyCommission($user_id, $p_date);
					if ($commissions) {
						foreach ($commissions as $c) {
							if ($system[0]->is_half_monthly == 1) {
								if ($system[0]->half_deduct_month == 2) {
									$ecommissions_amount = $c->commission_amount / 2;
								} else {
									$ecommissions_amount = $c->commission_amount;
								}
							} else {
								$ecommissions_amount = $c->commission_amount;
							}

							if ($c->commission_type == 9) {
								$g_ordinary_wage += $ecommissions_amount;
							} elseif ($c->commission_type == 10) {
								$g_additional_wage += $ecommissions_amount;
							}

							if ($c->sdl == 1) {
								$g_sdl += $ecommissions_amount;
							}
							if ($c->shg == 1) {
								$g_shg += $ecommissions_amount;
							}

							$commissions_amount += $ecommissions_amount;
						}
					}

					//share options
					$share_options_amount = 0;
					$share_options = $this->Employees_model->getEmployeeShareOptions($user_id, $p_date);
					if ($share_options) {
						$eebr_amount = 0;
						$eris_amount = 0;
						foreach ($share_options as $s) {
							$scheme = $s->so_scheme;
							if ($scheme == 1) {
								$price_doe = $s->price_date_of_excercise;
								$price_ex = $s->excercise_price;
								$no_shares = $s->no_of_shares;
								$amount = ($price_doe - $price_ex) * $no_shares;
								$eebr_amount += $amount;
							} else {
								$price_doe = $s->price_date_of_excercise;
								$price_dog = $s->price_date_of_grant;
								$price_ex = $s->excercise_price;
								$no_shares = $s->no_of_shares;

								$tax_exempt_amount = ($price_doe - $price_dog) * $no_shares;
								$tax_no_exempt_amount = ($price_dog - $price_ex) * $no_shares;
								$eris_amount += $tax_exempt_amount + $tax_no_exempt_amount;
							}
						}
						$share_options_amount = round($eebr_amount + $eris_amount, 2);
						$g_additional_wage += $share_options_amount;
						$g_sdl += $share_options_amount;
						$g_shg += $share_options_amount;
					}

					// 6: statutory deductions
					$statutory_deductions = $this->Employees_model->set_employee_statutory_deductions($user_id);
					if (!is_null($statutory_deductions)):
						$statutory_deductions_amount = 0;
						foreach ($statutory_deductions->result() as $sl_statutory_deductions) {
							if ($system[0]->statutory_fixed != 'yes'):
								$sta_salary = $basic_salary;
								$st_amount = $sta_salary / 100 * $sl_statutory_deductions->deduction_amount;
								$statutory_deductions_amount += $st_amount;
							else:
								$statutory_deductions_amount += $sl_statutory_deductions->deduction_amount;
							endif;
						}
					endif;

					$overtime_amount = 0;
					$overtime = $this->Overtime_request_model->getEmployeeMonthOvertime($user_id, $p_date);
					if ($overtime) {
						$ot_hrs = 0;
						$ot_mins = 0;
						foreach ($overtime as $ot) {
							$total_hours = explode(':', $ot->total_hours);
							$ot_hrs += $total_hours[0];
							$ot_mins += $total_hours[1];
						}
						if ($ot_mins > 0) {
							$ot_hrs += round($ot_mins / 60, 2);
						}

						//overtime rate
						$overtime_rate = $this->Employees_model->getEmployeeOvertimeRate($user_id);
						if ($overtime_rate) {
							$rate = $overtime_rate->overtime_pay_rate;
						} else {
							$week_hours = 44;
							// if($empid->office_shift_id) {
							// 	$shift = $this->Employees_model->read_shift_information($empid->office_shift_id);
							// 	if($shift) {
							// 		if($shift[0]->monday_in_time != '' && $shift[0]->monday_out_time != '') {
							// 			$time1 = $shift[0]->monday_in_time;
							// 			$time2 = $shift[0]->monday_out_time;
							// 			$time1 = explode(':',$time1);
							// 			$time2 = explode(':',$time2);
							// 			$hours1 = $time1[0];
							// 			$hours2 = $time2[0];
							// 			$mins1 = $time1[1];
							// 			$mins2 = $time2[1];
							// 			$hours = $hours2 - $hours1;
							// 			$mins = 0;
							// 			if($hours < 0)
							// 			{
							// 				$hours = 24 + $hours;
							// 			}
							// 			if($mins2 >= $mins1) {
							// 				$mins = $mins2 - $mins1;
							// 			}
							// 			else {
							// 				$mins = ($mins2 + 60) - $mins1;
							// 				$hours--;
							// 			}
							// 			if($mins > 0) {
							// 				$hours += round($mins / 60, 2);
							// 			}
							// 			$week_hours += $hours;
							// 		}
							// 		if($shift[0]->tuesday_in_time != '' && $shift[0]->tuesday_out_time != '') {
							// 			$time1 = $shift[0]->tuesday_in_time;
							// 			$time2 = $shift[0]->tuesday_out_time;
							// 			$time1 = explode(':',$time1);
							// 			$time2 = explode(':',$time2);
							// 			$hours1 = $time1[0];
							// 			$hours2 = $time2[0];
							// 			$mins1 = $time1[1];
							// 			$mins2 = $time2[1];
							// 			$hours = $hours2 - $hours1;
							// 			$mins = 0;
							// 			if($hours < 0)
							// 			{
							// 				$hours = 24 + $hours;
							// 			}
							// 			if($mins2 >= $mins1) {
							// 				$mins = $mins2 - $mins1;
							// 			}
							// 			else {
							// 				$mins = ($mins2 + 60) - $mins1;
							// 				$hours--;
							// 			}
							// 			if($mins > 0) {
							// 				$hours += round($mins / 60, 2);
							// 			}
							// 			$week_hours += $hours;
							// 		}
							// 		if($shift[0]->wednesday_in_time != '' && $shift[0]->wednesday_out_time != '') {
							// 			$time1 = $shift[0]->wednesday_in_time;
							// 			$time2 = $shift[0]->wednesday_out_time;
							// 			$time1 = explode(':',$time1);
							// 			$time2 = explode(':',$time2);
							// 			$hours1 = $time1[0];
							// 			$hours2 = $time2[0];
							// 			$mins1 = $time1[1];
							// 			$mins2 = $time2[1];
							// 			$hours = $hours2 - $hours1;
							// 			$mins = 0;
							// 			if($hours < 0)
							// 			{
							// 				$hours = 24 + $hours;
							// 			}
							// 			if($mins2 >= $mins1) {
							// 				$mins = $mins2 - $mins1;
							// 			}
							// 			else {
							// 				$mins = ($mins2 + 60) - $mins1;
							// 				$hours--;
							// 			}
							// 			if($mins > 0) {
							// 				$hours += round($mins / 60, 2);
							// 			}
							// 			$week_hours += $hours;
							// 		}
							// 		if($shift[0]->thursday_in_time != '' && $shift[0]->thursday_out_time != '') {
							// 			$time1 = $shift[0]->thursday_in_time;
							// 			$time2 = $shift[0]->thursday_out_time;
							// 			$time1 = explode(':',$time1);
							// 			$time2 = explode(':',$time2);
							// 			$hours1 = $time1[0];
							// 			$hours2 = $time2[0];
							// 			$mins1 = $time1[1];
							// 			$mins2 = $time2[1];
							// 			$hours = $hours2 - $hours1;
							// 			$mins = 0;
							// 			if($hours < 0)
							// 			{
							// 				$hours = 24 + $hours;
							// 			}
							// 			if($mins2 >= $mins1) {
							// 				$mins = $mins2 - $mins1;
							// 			}
							// 			else {
							// 				$mins = ($mins2 + 60) - $mins1;
							// 				$hours--;
							// 			}
							// 			if($mins > 0) {
							// 				$hours += round($mins / 60, 2);
							// 			}
							// 			$week_hours += $hours;
							// 		}
							// 		if($shift[0]->friday_in_time != '' && $shift[0]->friday_out_time != '') {
							// 			$time1 = $shift[0]->friday_in_time;
							// 			$time2 = $shift[0]->friday_out_time;
							// 			$time1 = explode(':',$time1);
							// 			$time2 = explode(':',$time2);
							// 			$hours1 = $time1[0];
							// 			$hours2 = $time2[0];
							// 			$mins1 = $time1[1];
							// 			$mins2 = $time2[1];
							// 			$hours = $hours2 - $hours1;
							// 			$mins = 0;
							// 			if($hours < 0)
							// 			{
							// 				$hours = 24 + $hours;
							// 			}
							// 			if($mins2 >= $mins1) {
							// 				$mins = $mins2 - $mins1;
							// 			}
							// 			else {
							// 				$mins = ($mins2 + 60) - $mins1;
							// 				$hours--;
							// 			}
							// 			if($mins > 0) {
							// 				$hours += round($mins / 60, 2);
							// 			}
							// 			$week_hours += $hours;
							// 		}
							// 		if($shift[0]->saturday_in_time != '' && $shift[0]->saturday_out_time != '') {
							// 			$time1 = $shift[0]->saturday_in_time;
							// 			$time2 = $shift[0]->saturday_out_time;
							// 			$time1 = explode(':',$time1);
							// 			$time2 = explode(':',$time2);
							// 			$hours1 = $time1[0];
							// 			$hours2 = $time2[0];
							// 			$mins1 = $time1[1];
							// 			$mins2 = $time2[1];
							// 			$hours = $hours2 - $hours1;
							// 			$mins = 0;
							// 			if($hours < 0)
							// 			{
							// 				$hours = 24 + $hours;
							// 			}
							// 			if($mins2 >= $mins1) {
							// 				$mins = $mins2 - $mins1;
							// 			}
							// 			else {
							// 				$mins = ($mins2 + 60) - $mins1;
							// 				$hours--;
							// 			}
							// 			if($mins > 0) {
							// 				$hours += round($mins / 60, 2);
							// 			}
							// 			$week_hours += $hours;
							// 		}
							// 		if($shift[0]->sunday_in_time != '' && $shift[0]->sunday_out_time != '') {
							// 			$time1 = $shift[0]->sunday_in_time;
							// 			$time2 = $shift[0]->sunday_out_time;
							// 			$time1 = explode(':',$time1);
							// 			$time2 = explode(':',$time2);
							// 			$hours1 = $time1[0];
							// 			$hours2 = $time2[0];
							// 			$mins1 = $time1[1];
							// 			$mins2 = $time2[1];
							// 			$hours = $hours2 - $hours1;
							// 			$mins = 0;
							// 			if($hours < 0)
							// 			{
							// 				$hours = 24 + $hours;
							// 			}
							// 			if($mins2 >= $mins1) {
							// 				$mins = $mins2 - $mins1;
							// 			}
							// 			else {
							// 				$mins = ($mins2 + 60) - $mins1;
							// 				$hours--;
							// 			}
							// 			if($mins > 0) {
							// 				$hours += round($mins / 60, 2);
							// 			}
							// 			$week_hours += $hours;
							// 		}
							// 	}	
							// }else {
							// 	$week_hours = 40;
							// }
							$rate = round((12 * $basic_salary) / (52 * $week_hours), 2);
							$rate = $rate * 1.5;
						}

						if ($ot_hrs > 0) {
							$overtime_amount = round($ot_hrs * $rate, 2);
						}

						$g_ordinary_wage += $overtime_amount;
						$g_sdl += $overtime_amount;
					}


					// add amount
					$add_salary = $allowance_amount + $basic_salary + $overtime_amount + $other_payments_amount + $commissions_amount + $share_options_amount;
					// add amount
					$net_salary_default = $add_salary - $loan_de_amount - $statutory_deductions_amount;
					$net_salary = $net_salary_default;
					$net_salary = number_format((float) $net_salary, 2, '.', '');
					$jurl = random_string('alnum', 40);

					//unpaid leave deduction
					$net_salary = $net_salary - $unpaid_leave_amount;

					/**
					 * Author : Syed Anees
					 * Sub Functionality : CPF on Gross Salary
					 */
					$emp_dob = $empid->date_of_birth;
					$dob = new DateTime($emp_dob);
					$today = new DateTime('01-' . $p_date);
					$age = $dob->diff($today);
					$age_year = $age->y;
					$age_month = $age->m;

					$age_upto = $this->Cpf_options_model->get_option_value('emp_upto_age')->option_value;
					$age_above = $this->Cpf_options_model->get_option_value('emp_above_age')->option_value;
					$ordinary_wage_cap = $this->Cpf_options_model->get_option_value('ordinary_wage_cap')->option_value;

					if ($age_month > 0) {
						$age_year = $age_year + 1;
					}
					if ($age_year < $age_upto) {
						$age_from = null;
						$age_to = $age_year;
					} elseif ($age_year > $age_upto && $age_year <= $age_above) {
						$age_from = $age_year;
						$age_to = $age_year;
					} elseif ($age_year > $age_above) {
						$age_from = $age_year;
						$age_to = null;
					} else {
						$age_from = null;
						$age_to = null;
					}

					$im_status = $this->Employees_model->getEmployeeImmigrationStatus($user_id);
					if ($im_status) {
						$immigration_id = $im_status->immigration_id;
						if ($immigration_id == 2) {
							$issue_date = $im_status->issue_date;
							$i_date = new DateTime($issue_date);
							$today = new DateTime();
							$pr_age = $i_date->diff($today);
							$pr_age_year = $pr_age->y;
							$pr_age_month = $pr_age->m;

							if ($pr_age_year == 0 && $pr_age_month > 0) {
								// $cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, $age_from, $age_to, 2, 1);
								$cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, 2, $age_from, $age_to, 1);
							} elseif ($pr_age_year == 1 && $pr_age_month > 0) {
								// $cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, $age_from, $age_to, 2, 2);
								$cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, 2, $age_from, $age_to, 2);
							} elseif ($pr_age_year >= 2) {
								// $cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, $age_from, $age_to, 1);
								$cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, 2, $age_from, $age_to, 1);
							}
						} elseif ($immigration_id == 1) {
							// $cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, $age_from, $age_to, 1);
							$cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, 1, $age_from, $age_to);
						}
						if ($immigration_id == 1 || $immigration_id == 2) {
							if ($cpf_contribution) {
								$total_cpf_contribution = $cpf_contribution->total_cpf;
								$employee_contribution = $cpf_contribution->contribution_employee;
								// $ordinary_wage = $basic_salary - $total_deduction;
								$ordinary_wage = $g_ordinary_wage;
								if ($ordinary_wage > $ordinary_wage_cap) {
									$ow = $ordinary_wage_cap;
								} else {
									$ow = $ordinary_wage;
								}

								//additional wage
								$additional_wage = $g_additional_wage;

								//total contribution
								$cpf_total_ow = round(($total_cpf_contribution * $ow) / 100);
								$cpf_total_aw = round(($total_cpf_contribution * $additional_wage) / 100);

								//employee contribution
								$cpf_employee_ow = floor(($employee_contribution * $ow) / 100);
								$cpf_employee_aw = floor(($employee_contribution * $additional_wage) / 100);

								$total_cpf = $cpf_total_ow + $cpf_total_aw;
								$cpf_employee = $cpf_employee_ow + $cpf_employee_aw;
								$net_salary = $net_salary - $cpf_employee;
								$cpf_employee = number_format((float) $cpf_employee, 2, '.', '');
							}
						} else {
							$cpf_contribution = false;
						}
					}

					//SHG Contributions
					$employee_contributions = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($user_id);
					if ($employee_contributions) {
						$fund_deduction_amount = 0;
						$gross_s = $g_shg;

						$contribution_id = $employee_contributions->contribution_id;
						$contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);
						$fund_deduction_amount += $contribution_amount;
						$net_salary = $net_salary - $fund_deduction_amount;
					}

					//ASHG Contributions
					$employee_ashg_contributions = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($user_id);
					if ($employee_ashg_contributions) {
						$fund_deduction_amount = 0;
						$gross_s = $g_shg;

						$contribution_id = $employee_ashg_contributions->contribution_id;
						$contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);
						$fund_deduction_amount += $contribution_amount;
						$net_salary = $net_salary - $fund_deduction_amount;
					}

					//SDL
					$sdl_total_amount = 0;
					if ($g_sdl > 1 && $g_sdl <= 800) {
						$sdl_total_amount = 2;
					} elseif ($g_sdl > 800 && $g_sdl <= 4500) {
						$sdl_amount = (0.25 * $g_sdl) / 100;
						$sdl_total_amount = $sdl_amount;
					} elseif ($g_sdl > 4500) {
						$sdl_total_amount = 11.25;
					}
					// $net_salary = $net_salary - $sdl_total_amount;

					$data = array(
						'employee_id' => $user_id,
						'department_id' => $department_id,
						'company_id' => $user[0]->company_id,
						'designation_id' => $designation_id,
						'salary_month' => $this->input->post('month_year'),
						'basic_salary' => $basic_salary,
						'gross_salary' => $add_salary,
						'net_salary' => $net_salary,
						'wages_type' => $empid->wages_type,
						'total_allowances' => $allowance_amount,
						'total_loan' => $loan_de_amount,
						'total_overtime' => $overtime_amount,
						'total_commissions' => $commissions_amount,
						'total_statutory_deductions' => $statutory_deductions_amount,
						'total_other_payments' => $other_payments_amount,
						'is_payment' => '1',
						'payslip_type' => 'full_monthly',
						'payslip_key' => $jurl,
						'year_to_date' => date('d-m-Y'),
						'created_at' => date('d-m-Y h:i:s')
					);
					$result = $this->Payroll_model->add_salary_payslip($data);

					if ($result) {
						// $ivdata = array(
						// 	'amount' => $net_salary,
						// 	'account_id' => $online_payment_account,
						// 	'transaction_type' => 'expense',
						// 	'dr_cr' => 'cr',
						// 	'transaction_date' => date('Y-m-d'),
						// 	'payer_payee_id' => $user_id,
						// 	'payment_method_id' => 3,
						// 	'description' => 'Payroll Payments',
						// 	'reference' => 'Payroll Payments',
						// 	'invoice_id' => $result,
						// 	'client_id' => $user_id,
						// 	'created_at' => date('Y-m-d H:i:s')
						// );
						// $this->Finance_model->add_transactions($ivdata);
						// // update data in bank account
						// $account_id = $this->Finance_model->read_bankcash_information($online_payment_account);
						// $acc_balance = $account_id[0]->account_balance - $net_salary;

						// $data3 = array(
						// 	'account_balance' => $acc_balance
						// );
						// $this->Finance_model->update_bankcash_record($data3,$online_payment_account);

						$g_ordinary_wage = 0;
						$g_additional_wage = 0;
						$g_shg = 0;
						$g_sdl = 0;

						$g_ordinary_wage += $basic_salary;
						$g_shg += $basic_salary;
						$g_sdl += $basic_salary;

						// set allowance
						$allowance_amount = 0;
						$gross_allowance_amount = 0;
						$salary_allowances = $this->Employees_model->getEmployeeMonthlyAllowance($user_id, $this->input->post('month_year'));
						if ($salary_allowances) {
							foreach ($salary_allowances as $sl_allowances) {
								$esl_allowances = $sl_allowances->allowance_amount;
								if ($system[0]->is_half_monthly == 1) {
									if ($system[0]->half_deduct_month == 2) {
										$eallowance_amount = $esl_allowances / 2;
									} else {
										$eallowance_amount = $esl_allowances;
									}
								} else {
									$eallowance_amount = $esl_allowances;
								}
								$allowance_data = array(
									'payslip_id' => $result,
									'employee_id' => $user_id,
									'salary_month' => $this->input->post('month_year'),
									'allowance_title' => $sl_allowances->allowance_title,
									'allowance_amount' => $eallowance_amount,
									'created_at' => date('d-m-Y h:i:s')
								);
								$_allowance_data = $this->Payroll_model->add_salary_payslip_allowances($allowance_data);


								if (!empty($sl_allowances->salary_month)) {
									$g_additional_wage += $eallowance_amount;
								} else {
									$g_ordinary_wage += $eallowance_amount;
									if ($sl_allowances->id == 2) {
										$gross_allowance_amount = $eallowance_amount;
									}
								}

								if ($sl_allowances->sdl == 1) {
									$g_sdl += $eallowance_amount;
								}
								if ($sl_allowances->shg == 1) {
									$g_shg += $eallowance_amount;
								}

								$allowance_amount += $eallowance_amount;
							}
						}

						//3: Gross rate of pay (unpaid leave deduction)
						$holidays_count = 0;
						$no_of_working_days = 0;
						$month_start_date = new DateTime('01-' . $this->input->post('month_year'));
						$month_end_date = new DateTime($month_start_date->format('Y-m-t'));
						$month_end_date->modify('+1 day');
						$interval = new DateInterval('P1D');
						$period = new DatePeriod($month_start_date, $interval, $month_end_date);
						foreach ($period as $p) {
							$period_day = $p->format('l');
							$period_date = $p->format('Y-m-d');

							//holidays in a month
							$is_holiday = $this->Timesheet_model->is_holiday_on_date($user[0]->company_id, $period_date);
							if ($is_holiday) {
								$holidays_count += 1;
							}

							//working days excluding holidays based on office shift
							if ($period_day == 'Monday') {
								if ($office_shift[0]->monday_in_time != '') {
									$no_of_working_days += 1;
								}
							} else if ($period_day == 'Tuesday') {
								if ($office_shift[0]->tuesday_in_time != '') {
									$no_of_working_days += 1;
								}
							} else if ($period_day == 'Wednesday') {
								if ($office_shift[0]->wednesday_in_time != '') {
									$no_of_working_days += 1;
								}
							} else if ($period_day == 'Thursday') {
								if ($office_shift[0]->thursday_in_time != '') {
									$no_of_working_days += 1;
								}
							} else if ($period_day == 'Friday') {
								if ($office_shift[0]->friday_in_time != '') {
									$no_of_working_days += 1;
								}
							} else if ($period_day == 'Saturday') {
								if ($office_shift[0]->saturday_in_time != '') {
									$no_of_working_days += 1;
								}
							} else if ($period_day == 'Sunday') {
								if ($office_shift[0]->sunday_in_time != '') {
									$no_of_working_days += 1;
								}
							}
						}

						//unpaid leave
						$unpaid_leave_amount = 0;
						$leaves_taken_count = 0;
						$leave_period = array();
						$unpaid_leaves = $this->Employees_model->getEmployeeMonthUnpaidLeaves($user_id, $this->input->post('month_year'));
						if ($unpaid_leaves) {
							foreach ($unpaid_leaves as $k => $l) {
								$pay_date_month = new DateTime('01-' . $this->input->post('month_year'));
								$l_from_date = new DateTime($l->from_date);
								$l_to_date = new DateTime($l->to_date);

								if ($l_from_date->format('m') == $l_to_date->format('m')) {
									$start_date = $l_from_date;
									$end_date = $l_to_date;
								} elseif ($l_from_date->format('m') == $pay_date_month->format('m')) {
									$start_date = $l_from_date;
									$end_date = new DateTime($start_date->format('Y-m-t'));
								} elseif ($l_to_date->format('m') == $pay_date_month->format('m')) {
									$start_date = $pay_date_month;
									$end_date = $l_to_date;
								}
								$end_date->modify('+1 day');
								$interval = new DateInterval('P1D');
								$period = new DatePeriod($start_date, $interval, $end_date);
								foreach ($period as $d) {
									$p_day = $d->format('l');
									if ($p_day == 'Monday') {
										if ($office_shift[0]->monday_in_time != '') {
											$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
											if ($l->is_half_day == 0) {
												$leaves_taken_count += 1;
											} else {
												$leaves_taken_count += 0.5;
											}
										}
									} else if ($p_day == 'Tuesday') {
										if ($office_shift[0]->tuesday_in_time != '') {
											$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
											if ($l->is_half_day == 0) {
												$leaves_taken_count += 1;
											} else {
												$leaves_taken_count += 0.5;
											}
										}
									} else if ($p_day == 'Wednesday') {
										if ($office_shift[0]->wednesday_in_time != '') {
											$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
											if ($l->is_half_day == 0) {
												$leaves_taken_count += 1;
											} else {
												$leaves_taken_count += 0.5;
											}
										}
									} else if ($p_day == 'Thursday') {
										if ($office_shift[0]->thursday_in_time != '') {
											$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
											if ($l->is_half_day == 0) {
												$leaves_taken_count += 1;
											} else {
												$leaves_taken_count += 0.5;
											}
										}
									} else if ($p_day == 'Friday') {
										if ($office_shift[0]->friday_in_time != '') {
											$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
											if ($l->is_half_day == 0) {
												$leaves_taken_count += 1;
											} else {
												$leaves_taken_count += 0.5;
											}
										}
									} else if ($p_day == 'Saturday') {
										if ($office_shift[0]->saturday_in_time != '') {
											$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
											if ($l->is_half_day == 0) {
												$leaves_taken_count += 1;
											} else {
												$leaves_taken_count += 0.5;
											}
										}
									} else if ($p_day == 'Sunday') {
										if ($office_shift[0]->sunday_in_time != '') {
											$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
											if ($l->is_half_day == 0) {
												$leaves_taken_count += 1;
											} else {
												$leaves_taken_count += 0.5;
											}
										}
									}
								}
								$leave_period[$k]['is_half'] = $l->is_half_day;
								// if(count($leave_period) > 0) {
								// 	if($l->is_half_day == 0) {
								// 		$leaves_taken_count += count($leave_period);
								// 	}else {
								// 		$leaves_taken_count += count($leave_period)  / 2;
								// 	}
								// }
							}
						}

						$no_of_days_worked = ($no_of_working_days - ($leaves_taken_count + $holidays_count)) + $holidays_count;

						$gross_pay = round((($basic_salary + $gross_allowance_amount) / $no_of_working_days) * $no_of_days_worked, 2);
						$unpaid_leave_amount = ($basic_salary + $gross_allowance_amount) - $gross_pay;

						// echo 'Working days : '. $no_of_working_days . '<br>';
						// echo 'Holidays : '. $holidays_count . '<br>';
						// echo 'Leaves : '. $leaves_taken_count . '<br>';
						// echo 'Leave Days : ('. implode(", " , $leave_period)  . ')<br>';
						// echo 'Days Worked : '. $no_of_days_worked . '<br>';
						// echo 'Basic Pay : '. $g_ordinary_wage . '<br>';
						// echo 'Gross Pay : '. $gross_pay . '<br>';
						$g_ordinary_wage -= $unpaid_leave_amount;
						// echo 'Unpaid Leave : '. $unpaid_leave_amount . '<br>';
						// echo '<hr>';
						if ($unpaid_leave_amount > 0 && $leaves_taken_count > 0) {
							foreach ($leave_period as $l) {
								$is_half = $l['is_half'];
								$leave_dates = $l['leave_date'];
								$leave_day_pay = round(($basic_salary + $gross_allowance_amount) / $no_of_working_days, 2);
								if ($is_half) {
									$leave_day_pay = $leave_day_pay / 2;
								}
								foreach ($leave_dates as $ld) {
									$unpaid_leave_data = array(
										'payslip_id' => $result,
										'employee_id' => $user_id,
										'salary_month' => $this->input->post('month_year'),
										'leave_date' => $ld,
										'leave_amount' => $leave_day_pay,
										'is_half' => $is_half,
										'total_leave_amount' => $unpaid_leave_amount
									);
									$this->Payroll_model->add_salary_payslip_leave_deduction($unpaid_leave_data);
								}
							}
						}
						// commissions
						$commission_amount = 0;
						$commissions = $this->Employees_model->getEmployeeMonthlyCommission($user_id, $this->input->post('month_year'));
						if ($commissions) {
							foreach ($commissions as $c) {
								if ($system[0]->is_half_monthly == 1) {
									if ($system[0]->half_deduct_month == 2) {
										$ecommission_amount = $c->commission_amount / 2;
									} else {
										$ecommission_amount = $c->commission_amount;
									}
								} else {
									$ecommission_amount = $c->commission_amount;
								}

								if ($c->commission_type == 9) {
									$g_ordinary_wage += $ecommission_amount;
								} elseif ($c->commission_type == 10) {
									$g_additional_wage += $ecommission_amount;
								}

								if ($c->sdl == 1) {
									$g_sdl += $ecommission_amount;
								}
								if ($c->shg == 1) {
									$g_shg += $ecommission_amount;
								}

								$commissions_data = array(
									'payslip_id' => $result,
									'employee_id' => $user_id,
									'salary_month' => $this->input->post('month_year'),
									'commission_id' => $c->commission_type,
									'commission_amount' => $ecommission_amount,
									'created_at' => date('d-m-Y h:i:s')
								);
								$this->Payroll_model->add_salary_payslip_commissions($commissions_data);

								$commission_amount += $ecommission_amount;
							}
						}

						//share options
						$share_options_amount = 0;
						$share_options = $this->Employees_model->getEmployeeShareOptions($user_id, $this->input->post('month_year'));
						if ($share_options) {
							$eebr_amount = 0;
							$eris_amount = 0;
							foreach ($share_options as $s) {
								$scheme = $s->so_scheme;
								if ($scheme == 1) {
									$price_doe = $s->price_date_of_excercise;
									$price_ex = $s->excercise_price;
									$no_shares = $s->no_of_shares;
									$amount = ($price_doe - $price_ex) * $no_shares;
									$eebr_amount += $amount;
								} else {
									$price_doe = $s->price_date_of_excercise;
									$price_dog = $s->price_date_of_grant;
									$price_ex = $s->excercise_price;
									$no_shares = $s->no_of_shares;

									$tax_exempt_amount = ($price_doe - $price_dog) * $no_shares;
									$tax_no_exempt_amount = ($price_dog - $price_ex) * $no_shares;
									$eris_amount += $tax_exempt_amount + $tax_no_exempt_amount;
								}
							}
							$share_options_amount = round($eebr_amount + $eris_amount, 2);
							$g_additional_wage += $share_options_amount;
							$g_sdl += $share_options_amount;
							$g_shg += $share_options_amount;

							$share_options_data = array(
								'payslip_id' => $result,
								'employee_id' => $user_id,
								'salary_month' => $this->input->post('month_year'),
								'amount' => round($share_options_amount, 2)
							);
							$this->Payroll_model->add_salary_payslip_share_options($share_options_data);
						}


						// set other payments
						$salary_other_payments = $this->Employees_model->read_salary_other_payments($user_id);
						$count_other_payment = $this->Employees_model->count_employee_other_payments($user_id);
						$other_payment_amount = 0;
						if ($count_other_payment > 0) {
							foreach ($salary_other_payments as $sl_other_payments) {
								$other_payments_data = array(
									'payslip_id' => $result,
									'employee_id' => $user_id,
									'salary_month' => $this->input->post('month_year'),
									'payments_title' => $sl_other_payments->payments_title,
									'payments_amount' => $sl_other_payments->payments_amount,
									'created_at' => date('d-m-Y h:i:s')
								);
								$this->Payroll_model->add_salary_payslip_other_payments($other_payments_data);
							}
						}

						// set statutory_deductions
						$salary_statutory_deductions = $this->Employees_model->read_salary_statutory_deductions($user_id);
						$count_statutory_deductions = $this->Employees_model->count_employee_statutory_deductions($user_id);
						$statutory_deductions_amount = 0;
						if ($count_statutory_deductions > 0) {
							foreach ($salary_statutory_deductions as $sl_statutory_deduction) {
								$statutory_deduction_data = array(
									'payslip_id' => $result,
									'employee_id' => $user_id,
									'salary_month' => $this->input->post('month_year'),
									'deduction_title' => $sl_statutory_deduction->deduction_title,
									'deduction_amount' => $sl_statutory_deduction->deduction_amount,
									'created_at' => date('d-m-Y h:i:s')
								);
								$this->Payroll_model->add_salary_payslip_statutory_deductions($statutory_deduction_data);
							}
						}

						$salary_loan_deduction = $this->Employees_model->read_salary_loan_deductions($user_id);
						$count_loan_deduction = $this->Employees_model->count_employee_deductions($user_id);
						$loan_de_amount = 0;
						if ($count_loan_deduction > 0) {
							foreach ($salary_loan_deduction as $sl_salary_loan_deduction) {
								$loan_data = array(
									'payslip_id' => $result,
									'employee_id' => $user_id,
									'salary_month' => $this->input->post('month_year'),
									'loan_title' => $sl_salary_loan_deduction->loan_deduction_title,
									'loan_amount' => $sl_salary_loan_deduction->loan_deduction_amount,
									'created_at' => date('d-m-Y h:i:s')
								);
								$_loan_data = $this->Payroll_model->add_salary_payslip_loan($loan_data);
							}
						}

						// $salary_overtime = $this->Employees_model->read_salary_overtime($user_id);
						// $count_overtime = $this->Employees_model->count_employee_overtime($user_id);
						// $overtime_amount = 0;
						// if($count_overtime > 0) {
						// 	foreach($salary_overtime as $sl_overtime){
						// 		//$overtime_total = $sl_overtime->overtime_hours * $sl_overtime->overtime_rate;
						// 		$overtime_data = array(
						// 		'payslip_id' => $result,
						// 		'employee_id' => $user_id,
						// 		'overtime_salary_month' => $this->input->post('month_year'),
						// 		'overtime_title' => $sl_overtime->overtime_type,
						// 		'overtime_no_of_days' => $sl_overtime->no_of_days,
						// 		'overtime_hours' => $sl_overtime->overtime_hours,
						// 		'overtime_rate' => $sl_overtime->overtime_rate,
						// 		'created_at' => date('d-m-Y h:i:s')
						// 		);
						// 		$_overtime_data = $this->Payroll_model->add_salary_payslip_overtime($overtime_data);
						// 	}
						// }

						$overtime_amount = 0;
						$overtime = $this->Overtime_request_model->getEmployeeMonthOvertime($user_id, $this->input->post('month_year'));
						if ($overtime) {
							$ot_days = 0;
							$ot_hrs = 0;
							$ot_mins = 0;
							foreach ($overtime as $ot) {
								$total_hours = explode(':', $ot->total_hours);
								$ot_hrs += $total_hours[0];
								$ot_mins += $total_hours[1];
								$ot_days += 1;
							}
							if ($ot_mins > 0) {
								$ot_hrs += round($ot_mins / 60, 2);
							}

							//overtime rate
							$overtime_rate = $this->Employees_model->getEmployeeOvertimeRate($user_id);
							if ($overtime_rate) {
								$rate = $overtime_rate->overtime_pay_rate;
							} else {
								$week_hours = 44;
								// if($empid->office_shift_id) {
								// 	$shift = $this->Employees_model->read_shift_information($empid->office_shift_id);
								// 	if($shift) {
								// 		if($shift[0]->monday_in_time != '' && $shift[0]->monday_out_time != '') {
								// 			$time1 = $shift[0]->monday_in_time;
								// 			$time2 = $shift[0]->monday_out_time;
								// 			$time1 = explode(':',$time1);
								// 			$time2 = explode(':',$time2);
								// 			$hours1 = $time1[0];
								// 			$hours2 = $time2[0];
								// 			$mins1 = $time1[1];
								// 			$mins2 = $time2[1];
								// 			$hours = $hours2 - $hours1;
								// 			$mins = 0;
								// 			if($hours < 0)
								// 			{
								// 				$hours = 24 + $hours;
								// 			}
								// 			if($mins2 >= $mins1) {
								// 				$mins = $mins2 - $mins1;
								// 			}
								// 			else {
								// 				$mins = ($mins2 + 60) - $mins1;
								// 				$hours--;
								// 			}
								// 			if($mins > 0) {
								// 				$hours += round($mins / 60, 2);
								// 			}
								// 			$week_hours += $hours;
								// 		}
								// 		if($shift[0]->tuesday_in_time != '' && $shift[0]->tuesday_out_time != '') {
								// 			$time1 = $shift[0]->tuesday_in_time;
								// 			$time2 = $shift[0]->tuesday_out_time;
								// 			$time1 = explode(':',$time1);
								// 			$time2 = explode(':',$time2);
								// 			$hours1 = $time1[0];
								// 			$hours2 = $time2[0];
								// 			$mins1 = $time1[1];
								// 			$mins2 = $time2[1];
								// 			$hours = $hours2 - $hours1;
								// 			$mins = 0;
								// 			if($hours < 0)
								// 			{
								// 				$hours = 24 + $hours;
								// 			}
								// 			if($mins2 >= $mins1) {
								// 				$mins = $mins2 - $mins1;
								// 			}
								// 			else {
								// 				$mins = ($mins2 + 60) - $mins1;
								// 				$hours--;
								// 			}
								// 			if($mins > 0) {
								// 				$hours += round($mins / 60, 2);
								// 			}
								// 			$week_hours += $hours;
								// 		}
								// 		if($shift[0]->wednesday_in_time != '' && $shift[0]->wednesday_out_time != '') {
								// 			$time1 = $shift[0]->wednesday_in_time;
								// 			$time2 = $shift[0]->wednesday_out_time;
								// 			$time1 = explode(':',$time1);
								// 			$time2 = explode(':',$time2);
								// 			$hours1 = $time1[0];
								// 			$hours2 = $time2[0];
								// 			$mins1 = $time1[1];
								// 			$mins2 = $time2[1];
								// 			$hours = $hours2 - $hours1;
								// 			$mins = 0;
								// 			if($hours < 0)
								// 			{
								// 				$hours = 24 + $hours;
								// 			}
								// 			if($mins2 >= $mins1) {
								// 				$mins = $mins2 - $mins1;
								// 			}
								// 			else {
								// 				$mins = ($mins2 + 60) - $mins1;
								// 				$hours--;
								// 			}
								// 			if($mins > 0) {
								// 				$hours += round($mins / 60, 2);
								// 			}
								// 			$week_hours += $hours;
								// 		}
								// 		if($shift[0]->thursday_in_time != '' && $shift[0]->thursday_out_time != '') {
								// 			$time1 = $shift[0]->thursday_in_time;
								// 			$time2 = $shift[0]->thursday_out_time;
								// 			$time1 = explode(':',$time1);
								// 			$time2 = explode(':',$time2);
								// 			$hours1 = $time1[0];
								// 			$hours2 = $time2[0];
								// 			$mins1 = $time1[1];
								// 			$mins2 = $time2[1];
								// 			$hours = $hours2 - $hours1;
								// 			$mins = 0;
								// 			if($hours < 0)
								// 			{
								// 				$hours = 24 + $hours;
								// 			}
								// 			if($mins2 >= $mins1) {
								// 				$mins = $mins2 - $mins1;
								// 			}
								// 			else {
								// 				$mins = ($mins2 + 60) - $mins1;
								// 				$hours--;
								// 			}
								// 			if($mins > 0) {
								// 				$hours += round($mins / 60, 2);
								// 			}
								// 			$week_hours += $hours;
								// 		}
								// 		if($shift[0]->friday_in_time != '' && $shift[0]->friday_out_time != '') {
								// 			$time1 = $shift[0]->friday_in_time;
								// 			$time2 = $shift[0]->friday_out_time;
								// 			$time1 = explode(':',$time1);
								// 			$time2 = explode(':',$time2);
								// 			$hours1 = $time1[0];
								// 			$hours2 = $time2[0];
								// 			$mins1 = $time1[1];
								// 			$mins2 = $time2[1];
								// 			$hours = $hours2 - $hours1;
								// 			$mins = 0;
								// 			if($hours < 0)
								// 			{
								// 				$hours = 24 + $hours;
								// 			}
								// 			if($mins2 >= $mins1) {
								// 				$mins = $mins2 - $mins1;
								// 			}
								// 			else {
								// 				$mins = ($mins2 + 60) - $mins1;
								// 				$hours--;
								// 			}
								// 			if($mins > 0) {
								// 				$hours += round($mins / 60, 2);
								// 			}
								// 			$week_hours += $hours;
								// 		}
								// 		if($shift[0]->saturday_in_time != '' && $shift[0]->saturday_out_time != '') {
								// 			$time1 = $shift[0]->saturday_in_time;
								// 			$time2 = $shift[0]->saturday_out_time;
								// 			$time1 = explode(':',$time1);
								// 			$time2 = explode(':',$time2);
								// 			$hours1 = $time1[0];
								// 			$hours2 = $time2[0];
								// 			$mins1 = $time1[1];
								// 			$mins2 = $time2[1];
								// 			$hours = $hours2 - $hours1;
								// 			$mins = 0;
								// 			if($hours < 0)
								// 			{
								// 				$hours = 24 + $hours;
								// 			}
								// 			if($mins2 >= $mins1) {
								// 				$mins = $mins2 - $mins1;
								// 			}
								// 			else {
								// 				$mins = ($mins2 + 60) - $mins1;
								// 				$hours--;
								// 			}
								// 			if($mins > 0) {
								// 				$hours += round($mins / 60, 2);
								// 			}
								// 			$week_hours += $hours;
								// 		}
								// 		if($shift[0]->sunday_in_time != '' && $shift[0]->sunday_out_time != '') {
								// 			$time1 = $shift[0]->sunday_in_time;
								// 			$time2 = $shift[0]->sunday_out_time;
								// 			$time1 = explode(':',$time1);
								// 			$time2 = explode(':',$time2);
								// 			$hours1 = $time1[0];
								// 			$hours2 = $time2[0];
								// 			$mins1 = $time1[1];
								// 			$mins2 = $time2[1];
								// 			$hours = $hours2 - $hours1;
								// 			$mins = 0;
								// 			if($hours < 0)
								// 			{
								// 				$hours = 24 + $hours;
								// 			}
								// 			if($mins2 >= $mins1) {
								// 				$mins = $mins2 - $mins1;
								// 			}
								// 			else {
								// 				$mins = ($mins2 + 60) - $mins1;
								// 				$hours--;
								// 			}
								// 			if($mins > 0) {
								// 				$hours += round($mins / 60, 2);
								// 			}
								// 			$week_hours += $hours;
								// 		}
								// 	}	
								// }else {
								// 	$week_hours = 40;
								// }
								$rate = round((12 * $basic_salary) / (52 * $week_hours), 2);
								$rate = $rate * 1.5;
							}

							if ($ot_hrs > 0) {
								$overtime_amount = round($ot_hrs * $rate, 2);
							}
							$g_ordinary_wage += $overtime_amount;
							$g_sdl += $overtime_amount;

							$overtime_data = array(
								'payslip_id' => $result,
								'employee_id' => $user_id,
								'overtime_salary_month' => $this->input->post('month_year'),
								'overtime_no_of_days' => $ot_days,
								'overtime_hours' => $ot_hrs,
								'overtime_rate' => $rate,
								'total_overtime' => $overtime_amount,
								'created_at' => date('d-m-Y h:i:s')
							);
							$_overtime_data = $this->Payroll_model->add_salary_payslip_overtime($overtime_data);
						}

						//Other Fund Contributions
						$employee_contributions = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($user_id);
						if ($employee_contributions) {
							$fund_deduction_amount = 0;
							$gross_s = $g_shg;
							$contribution_id = $employee_contributions->contribution_id;
							$contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);

							$fund_deduction_amount += $contribution_amount;
							$cdata = array(
								'payslip_id' => $result,
								'contribution_id' => $contribution_id,
								'contribution_amount' => $contribution_amount
							);
							$this->Contribution_fund_model->setContributionPayslip($cdata);
						}

						//ASHG Fund Contributions
						$employee_ashg_contributions = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($user_id);
						if ($employee_ashg_contributions) {
							$fund_deduction_amount = 0;
							$gross_s = $g_shg;
							$contribution_id = $employee_ashg_contributions->contribution_id;
							$contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);

							$fund_deduction_amount += $contribution_amount;
							$cdata = array(
								'payslip_id' => $result,
								'contribution_id' => $contribution_id,
								'contribution_amount' => $contribution_amount
							);
							$this->Contribution_fund_model->setContributionPayslip($cdata);
						}

						//sdl
						$sdl = 0;
						if ($g_sdl > 1 && $g_sdl <= 800) {
							$sdl = 2;
						} elseif ($g_sdl > 800 && $g_sdl <= 4500) {
							$sdl_amount = (0.25 * $g_sdl) / 100;
							$sdl = $sdl_amount;
						} elseif ($g_sdl > 4500) {
							$sdl = 11.25;
						}

						$cdata = array(
							'payslip_id' => $result,
							'contribution_id' => 5,
							'contribution_amount' => $sdl
						);
						$this->Contribution_fund_model->setContributionPayslip($cdata);

						$cpf_total = 0;
						if ($cpf_contribution) {
							$employee_contribution = $cpf_contribution->contribution_employee;
							$employer_contribution = $cpf_contribution->contribution_employer;
							$total_cpf_contribution = $cpf_contribution->total_cpf;

							// $ordinary_wage = ($allowance_amount + $basic_salary + $overtime_amount + $all_other_payment + $commissions_amount ) - ($loan_de_amount + $statutory_deductions_amount);
							$ordinary_wage = $g_ordinary_wage;
							if ($ordinary_wage > $ordinary_wage_cap) {
								$ow = $ordinary_wage_cap;
							} else {
								$ow = $ordinary_wage;
							}

							$cpf_total_ow = round(($total_cpf_contribution * $ow) / 100);
							$ow_cpf_employee = floor(($employee_contribution * $ow) / 100);
							$ow_cpf_employer = $cpf_total_ow - $ow_cpf_employee;


							$aw = $g_additional_wage;
							$cpf_total_aw = round(($total_cpf_contribution * $aw) / 100);
							$aw_cpf_employee = floor(($employee_contribution * $aw) / 100);
							$aw_cpf_employer = $cpf_total_aw - $aw_cpf_employee;


							$cpf_employee = $ow_cpf_employee + $aw_cpf_employee;
							$cpf_employer = $ow_cpf_employer + $aw_cpf_employer;

							$cpf_employee = number_format((float) $cpf_employee, 2, '.', '');
							$cpf_employer = number_format((float) $cpf_employer, 2, '.', '');
							$net_salary = $net_salary - $cpf_employee;
							$cpf_total = $cpf_employee + $cpf_employer;
						}

						//cpf

						if ($cpf_total > 0) {

							$ow_paid = $g_ordinary_wage;
							$aw_paid = $g_additional_wage;

							$cpf_data = [
								'payslip_id' => $result,
								'month_year' => '01-' . $this->input->post('month_year'),
								'ow_paid' => $ow_paid,
								'ow_cpf' => $ow,
								'ow_cpf_employer' => $ow_cpf_employer,
								'ow_cpf_employee' => $ow_cpf_employee,
								'aw_paid' => $aw_paid,
								'aw_cpf' => $aw_paid,
								'aw_cpf_employer' => $aw_cpf_employer,
								'aw_cpf_employee' => $aw_cpf_employee
							];

							$cpf_payslip = $this->Cpf_payslip_model->add_cpf_payslip($cpf_data);
						}

						$Return['result'] = $this->lang->line('xin_success_payment_paid');
					} else {
						$Return['error'] = $this->lang->line('xin_error_msg');
					}
				} // if basic salary

			}
			$Return['result'] = $this->lang->line('xin_success_payment_paid');
			$this->output($Return);
			exit;
		} // f
	}

	// payment history


	// get company > employees
	public function get_employees()
	{

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->uri->segment(4);

		$data = array(
			'company_id' => $id
		);
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/payroll/get_employees", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}

	// make payment info by id
	public function make_payment_view()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('pay_id');
		// $data['all_countries'] = $this->xin_model->get_countries();
		$result = $this->Payroll_model->read_make_payment_information($id);
		// get addd by > template
		$user = $this->Xin_model->read_user_info($result[0]->employee_id);
		// get designation
		$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
		if (!is_null($designation)) {
			$designation_name = $designation[0]->designation_name;
		} else {
			$designation_name = '--';
		}
		// department
		$department = $this->Department_model->read_department_information($user[0]->department_id);
		if (!is_null($department)) {
			$department_name = $department[0]->department_name;
		} else {
			$department_name = '--';
		}

		$data = array(
			'first_name' => $user[0]->first_name,
			'last_name' => $user[0]->last_name,
			'employee_id' => $user[0]->employee_id,
			'department_name' => $department_name,
			'designation_name' => $designation_name,
			'date_of_joining' => $user[0]->date_of_joining,
			'profile_picture' => $user[0]->profile_picture,
			'gender' => $user[0]->gender,
			'monthly_grade_id' => $user[0]->monthly_grade_id,
			'hourly_grade_id' => $user[0]->hourly_grade_id,
			'basic_salary' => $result[0]->basic_salary,
			//'is_half_monthly' => $user[0]->is_half_monthly,
			//'half_deduct_month' => $user[0]->half_deduct_month,
			'payment_date' => $result[0]->payment_date,
			'payment_method' => $result[0]->payment_method,
			'overtime_rate' => $result[0]->overtime_rate,
			'hourly_rate' => $result[0]->hourly_rate,
			'total_hours_work' => $result[0]->total_hours_work,
			'is_payment' => $result[0]->is_payment,
			'is_advance_salary_deduct' => $result[0]->is_advance_salary_deduct,
			'advance_salary_amount' => $result[0]->advance_salary_amount,
			'house_rent_allowance' => $result[0]->house_rent_allowance,
			'medical_allowance' => $result[0]->medical_allowance,
			'travelling_allowance' => $result[0]->travelling_allowance,
			'dearness_allowance' => $result[0]->dearness_allowance,
			'provident_fund' => $result[0]->provident_fund,
			'security_deposit' => $result[0]->security_deposit,
			'tax_deduction' => $result[0]->tax_deduction,
			'gross_salary' => $result[0]->gross_salary,
			'total_allowances' => $result[0]->total_allowances,
			'total_deductions' => $result[0]->total_deductions,
			'net_salary' => $result[0]->net_salary,
			'payment_amount' => $result[0]->payment_amount,
			'comments' => $result[0]->comments,
		);
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view('admin/payroll/dialog_payslip', $data);
		} else {
			redirect('admin/');
		}
	}



	public function payslip_delete_all($id)
	{

		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		/* Define return | here result is used to return user data and error for error message */
		$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
		$id = $id;
		$Return['csrf_hash'] = $this->security->get_csrf_hash();
		$this->Payroll_model->delete_record($id);
		$this->Payroll_model->delete_payslip_allowances_items($id);
		$this->Payroll_model->delete_payslip_commissions_items($id);
		$this->Payroll_model->delete_payslip_other_payment_items($id);
		$this->Payroll_model->delete_payslip_statutory_deductions_items($id);
		$this->Payroll_model->delete_payslip_overtime_items($id);
		$this->Payroll_model->delete_payslip_loan_items($id);
	}

	// get company > locations
	public function get_company_plocations()
	{

		$data['title'] = $this->Xin_model->site_title();
		$keywords = preg_split("/[\s,]+/", $this->uri->segment(4));
		if (is_numeric($keywords[0])) {
			$id = $keywords[0];

			$data = array(
				'company_id' => $id
			);
			$session = $this->session->userdata('username');
			if (!empty($session)) {
				$data = $this->security->xss_clean($data);
				$this->load->view("admin/payroll/get_company_plocations", $data);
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
	public function get_location_pdepartments()
	{

		$data['title'] = $this->Xin_model->site_title();
		$keywords = preg_split("/[\s,]+/", $this->uri->segment(4));
		if (is_numeric($keywords[0])) {
			$id = $keywords[0];

			$data = array(
				'location_id' => $id
			);
			$session = $this->session->userdata('username');
			if (!empty($session)) {
				$data = $this->security->xss_clean($data);
				$this->load->view("admin/payroll/get_location_pdepartments", $data);
			} else {
				redirect('admin/');
			}
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}

	public function get_department_pdesignations()
	{

		$data['title'] = $this->Xin_model->site_title();
		$id = $this->uri->segment(4);

		$data = array(
			'department_id' => $id,
			'all_designations' => $this->Designation_model->all_designations(),
		);
		$session = $this->session->userdata('username');
		if (!empty($session)) {
			$this->load->view("admin/payroll/get_department_pdesignations", $data);
		} else {
			redirect('admin/');
		}
		// Datatables Variables
		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));
	}

	// Validate and update info in database // update_status
	public function update_payroll_status()
	{

		if ($this->input->post('type') == 'update_status') {
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			if ($this->input->post('status') === '') {
				$Return['error'] = $this->lang->line('xin_error_template_status');
			}
			if ($Return['error'] != '') {
				$this->output($Return);
			}
			$data = array(
				'status' => $this->input->post('status'),
			);
			$id = $this->input->post('payroll_id');
			$result = $this->Payroll_model->update_payroll_status($data, $id);
			if ($result == TRUE) {
				if ($this->input->post('status') == 1) {
					$Return['result'] = $this->lang->line('xin_role_first_level_approved');
				} else if ($this->input->post('status') == 2) {
					$Return['result'] = $this->lang->line('xin_approved_final_payroll_title');
				} else {
					$Return['result'] = $this->lang->line('xin_disabled_payroll_title');
				}
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	public function pdf_createv2()
	{

		//$this->load->library('Pdf');
		$system = $this->Xin_model->read_setting_info(1);
		// create new PDF document
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

		$id = $this->uri->segment(5);
		$payment = $this->Payroll_model->read_salary_payslip_info($id);
		$user = $this->Xin_model->read_user_info($payment[0]->employee_id);

		// if password generate option enable
		if ($system[0]->is_payslip_password_generate == 1) {
			/**
			 * Protect PDF from being printed, copied or modified. In order to being viewed, the user needs
			 * to provide password as selected format in settings module.
			 */
			if ($system[0]->payslip_password_format == 'dateofbirth') {
				$password_val = date("dmY", strtotime($user[0]->date_of_birth));
			} else if ($system[0]->payslip_password_format == 'contact_no') {
				$password_val = $user[0]->contact_no;
			} else if ($system[0]->payslip_password_format == 'full_name') {
				$password_val = $user[0]->first_name . $user[0]->last_name;
			} else if ($system[0]->payslip_password_format == 'email') {
				$password_val = $user[0]->email;
			} else if ($system[0]->payslip_password_format == 'password') {
				$password_val = $user[0]->password;
			} else if ($system[0]->payslip_password_format == 'user_password') {
				$password_val = $user[0]->username . $user[0]->password;
			} else if ($system[0]->payslip_password_format == 'employee_id') {
				$password_val = $user[0]->employee_id;
			} else if ($system[0]->payslip_password_format == 'employee_id_password') {
				$password_val = $user[0]->employee_id . $user[0]->password;
			} else if ($system[0]->payslip_password_format == 'dateofbirth_name') {
				$dob = date("dmY", strtotime($user[0]->date_of_birth));
				$fname = $user[0]->first_name;
				$lname = $user[0]->last_name;
				$password_val = $dob . $fname[0] . $lname[0];
			}
			$pdf->SetProtection(array('print', 'copy', 'modify'), $password_val, $password_val, 0, null);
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
		//$location = $this->Xin_model->read_location_info($department[0]->location_id);
		// company info
		$company = $this->Xin_model->read_company_info($user[0]->company_id);


		$p_method = '';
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
		//$pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);
		// set default header data
		$c_info_address = $address_1 . ' ' . $address_2 . ', ' . $city . ' - ' . $zipcode . ', ' . $country_name;
		$email_phone_address = "" . $this->lang->line('dashboard_email') . " : $c_info_email | " . $this->lang->line('xin_phone') . " : $c_info_phone \n" . $this->lang->line('xin_address') . ": $c_info_address";
		$header_string = $email_phone_address;
		// set document information
		$pdf->SetCreator('HRSALE');
		$pdf->SetAuthor('HRSALE');
		//$pdf->SetTitle('Workable-Zone - Payslip');
		//$pdf->SetSubject('TCPDF Tutorial');
		//$pdf->SetKeywords('TCPDF, PDF, example, test, guide');
		$pdf->SetHeaderData('../../../uploads/logo/payroll/' . $system[0]->payroll_logo, 40, $company_name, $header_string);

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
		$pdf->SetAutoPageBreak(TRUE, 25);

		// set image scale factor
		$pdf->setImageScale(1.25);
		$pdf->SetAuthor('HRSALE');
		$pdf->SetTitle($company_name . ' - ' . $this->lang->line('xin_print_payslip'));
		$pdf->SetSubject($this->lang->line('xin_payslip'));
		$pdf->SetKeywords($this->lang->line('xin_payslip'));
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
		$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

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
		// -----------------------------------------------------------------------------
		$fname = $user[0]->first_name . ' ' . $user[0]->last_name;
		$created_at = $this->Xin_model->set_date_format($payment[0]->created_at);
		$date_of_joining = $this->Xin_model->set_date_format($user[0]->date_of_joining);
		$salary_month = $this->Xin_model->set_date_format($payment[0]->salary_month);
		// basic salary
		$bs = 0;
		if ($payment[0]->basic_salary != '') {
			$bs = $payment[0]->basic_salary;
		} else {
			$bs = $payment[0]->daily_wages;
		}
		// allowances
		$count_allowances = $this->Employees_model->count_employee_allowances_payslip($payment[0]->payslip_id);
		$allowances = $this->Employees_model->set_employee_allowances_payslip($payment[0]->payslip_id);
		// commissions
		$count_commissions = $this->Employees_model->count_employee_commissions_payslip($payment[0]->payslip_id);
		$commissions = $this->Employees_model->set_employee_commissions_payslip($payment[0]->payslip_id);
		// otherpayments
		$count_other_payments = $this->Employees_model->count_employee_other_payments_payslip($payment[0]->payslip_id);
		$other_payments = $this->Employees_model->set_employee_other_payments_payslip($payment[0]->payslip_id);
		// statutory_deductions
		$count_statutory_deductions = $this->Employees_model->count_employee_statutory_deductions_payslip($payment[0]->payslip_id);
		$statutory_deductions = $this->Employees_model->set_employee_statutory_deductions_payslip($payment[0]->payslip_id);
		// overtime
		$count_overtime = $this->Employees_model->count_employee_overtime_payslip($payment[0]->payslip_id);
		$overtime = $this->Employees_model->set_employee_overtime_payslip($payment[0]->payslip_id);
		// loan
		$count_loan = $this->Employees_model->count_employee_deductions_payslip($payment[0]->payslip_id);
		$loan = $this->Employees_model->set_employee_deductions_payslip($payment[0]->payslip_id);
		//
		$statutory_deduction_amount = 0;
		$loan_de_amount = 0;
		$allowances_amount = 0;
		$commissions_amount = 0;
		$other_payments_amount = 0;
		$overtime_amount = 0;
		// laon
		if ($count_loan > 0):
			foreach ($loan->result() as $r_loan) {
				$loan_de_amount += $r_loan->loan_amount;
			}
			$loan_de_amount = $loan_de_amount;
		else:
			$loan_de_amount = 0;
		endif;
		// allowances
		$allowances_amount = 0;
		foreach ($allowances->result() as $sl_allowances) {
			$allowances_amount += $sl_allowances->allowance_amount;
		}
		// commission
		$commissions_amount = 0;
		foreach ($commissions->result() as $sl_commissions) {
			$commissions_amount += $sl_commissions->commission_amount;
		}
		// statutory deduction
		$statutory_deduction_amount = 0;
		foreach ($statutory_deductions->result() as $sl_statutory_deductions) {
			//$statutory_deduction_amount += $sl_statutory_deductions->deduction_amount;
			if ($system[0]->statutory_fixed != 'yes'):
				$sta_salary = $bs;
				$st_amount = $sta_salary / 100 * $sl_statutory_deductions->deduction_amount;
				$statutory_deduction_amount += $st_amount;
			else:
				$statutory_deduction_amount += $sl_statutory_deductions->deduction_amount;
			endif;
		}
		// other amount
		$other_payments_amount = 0;
		foreach ($other_payments->result() as $sl_other_payments) {
			$other_payments_amount += $sl_other_payments->payments_amount;
		}
		// overtime
		$overtime_amount = 0;
		foreach ($overtime->result() as $r_overtime) {
			$overtime_total = $r_overtime->overtime_hours * $r_overtime->overtime_rate;
			$overtime_amount += $overtime_total;
		}
		$tbl = '<br><br>
		<table cellpadding="1" cellspacing="1" border="0">
			<tr>
				<td align="center"><h1>' . $this->lang->line('xin_payslip') . '</h1></td>
			</tr>
			<tr>
				<td align="center"><strong>' . $this->lang->line('xin_payslip_number') . ':</strong> #' . $payment[0]->payslip_id . '</td>
			</tr>
			<tr>
				<td align="center"><strong>' . $this->lang->line('xin_salary_month') . ':</strong> ' . date("F Y", strtotime($payment[0]->year_to_date)) . '</td>
			</tr>
		</table>
		';
		$pdf->writeHTML($tbl, true, false, false, false, '');
		// -----------------------------------------------------------------------------
		// set cell padding
		$pdf->setCellPaddings(1, 1, 1, 1);

		// set cell margins
		$pdf->setCellMargins(0, 0, 0, 0);

		// set color for background
		$pdf->SetFillColor(255, 255, 127);
		// set some text for example
		$txt = 'Employee Details';
		// Multicell
		$pdf->MultiCell(180, 6, $txt, 0, 'L', 11, 0, '', '', true);
		$pdf->Ln(7);
		$tbl1 = '
		<table cellpadding="3" cellspacing="0" border="1">
			<tr>
				<td>' . $this->lang->line('xin_name') . '</td>
				<td>' . $fname . '</td>
				<td>' . $this->lang->line('dashboard_employee_id') . '</td>
				<td>' . $user[0]->employee_id . '</td>
			</tr>
			<tr>
				<td>' . $this->lang->line('left_department') . '</td>
				<td>' . $_department_name . '</td>
				<td>' . $this->lang->line('left_designation') . '</td>
				<td>' . $_designation_name . '</td>
			</tr>
			<tr>
				<td>' . $this->lang->line('xin_e_details_date') . '</td>
				<td>' . date("d F, Y") . '</td>
				<td>' . $this->lang->line('xin_payslip_number') . '</td>
				<td>' . $payment[0]->payslip_id . '</td>
			</tr>
		</table>
		';

		$pdf->writeHTML($tbl1, true, false, true, false, '');

		$total_earning = $bs + $allowances_amount + $commissions_amount + $other_payments_amount + $overtime_amount;
		$total_deductions = $loan_de_amount + $statutory_deduction_amount;
		$pdf->Ln(7);
		$tblc = '<table cellpadding="3" cellspacing="0" border="1"><tr>
				<td colspan="2">' . $this->lang->line('xin_payroll_total_earning') . '</td>
				<td colspan="2">' . $this->lang->line('xin_payroll_total_deductions') . '</td>				
			</tr>
			<tr>
				<td colspan="2">' . $this->Xin_model->currency_sign($total_earning) . '</td>
				<td colspan="2">' . $this->Xin_model->currency_sign($total_deductions) . '</td>				
			</tr>
			</table>';
		$pdf->writeHTML($tblc, true, false, true, false, '');

		if (null != $this->uri->segment(4) && $this->uri->segment(4) == 'p') {
			// -----------------------------------------------------------------------------		
			$tbl2 = '';
			// -----------------------------------------------------------------------------
			$txt = 'Payslip Details';

			// Multicell test
			$pdf->MultiCell(180, 6, $txt, 0, 'L', 11, 0, '', '', true);
			$pdf->Ln(7);
			$tbl2 .= '
		<table cellpadding="3" cellspacing="0" border="1">';
			if ($payment[0]->wages_type == 1) {
				$tbl2 .= ' <tr>
				<td colspan="2">&nbsp;</td>
				<td>' . $this->lang->line('xin_payroll_basic_salary') . '</td>
				<td align="right">' . $this->Xin_model->currency_sign($payment[0]->basic_salary) . '</td>
			</tr>';
			} else {
				$tbl2 .= ' <tr>
				<td colspan="2">&nbsp;</td>
				<td>' . $this->lang->line('xin_employee_daily_wages') . '</td>
				<td align="right">' . $this->Xin_model->currency_sign($payment[0]->daily_wages) . '</td>
			</tr>';
			}
			if ($payment[0]->total_allowances != 0 || $payment[0]->total_allowances != ''):
				$tbl2 .= '<tr>
				<td colspan="2">&nbsp;</td>
				<td>' . $this->lang->line('xin_payroll_total_allowance') . '</td>
				<td align="right">' . $this->Xin_model->currency_sign($payment[0]->total_allowances) . '</td>
			</tr>';
			endif;
			if ($payment[0]->total_commissions != 0 || $payment[0]->total_commissions != ''):
				$tbl2 .= '<tr>
				<td colspan="2">&nbsp;</td>
				<td>' . $this->lang->line('xin_hr_commissions') . '</td>
				<td align="right">' . $this->Xin_model->currency_sign($payment[0]->total_commissions) . '</td>
			</tr>';
			endif;
			if ($payment[0]->total_loan != 0 || $payment[0]->total_loan != ''):
				$tbl2 .= '<tr>
				<td colspan="2">&nbsp;</td>
				<td>' . $this->lang->line('xin_payroll_total_loan') . '</td>
				<td align="right">' . $this->Xin_model->currency_sign($payment[0]->total_loan) . '</td>
			</tr>';
			endif;
			if ($payment[0]->total_overtime != 0 || $payment[0]->total_overtime != ''):
				$tbl2 .= '<tr>
				<td colspan="2">&nbsp;</td>
				<td>' . $this->lang->line('xin_payroll_total_overtime') . '</td>
				<td align="right">' . $this->Xin_model->currency_sign($payment[0]->total_overtime) . '</td>
			</tr>';
			endif;
			if ($payment[0]->total_statutory_deductions != 0 || $payment[0]->total_statutory_deductions != ''):
				$tbl2 .= '<tr>
				<td colspan="2">&nbsp;</td>
				<td>' . $this->lang->line('xin_employee_set_statutory_deductions') . '</td>
				<td align="right">' . $this->Xin_model->currency_sign($payment[0]->total_statutory_deductions) . '</td>
			</tr>';
			endif;
			if ($payment[0]->total_other_payments != 0 || $payment[0]->total_other_payments != ''):
				$tbl2 .= '<tr>
				<td colspan="2">&nbsp;</td>
				<td>' . $this->lang->line('xin_employee_set_other_payment') . '</td>
				<td align="right">' . $this->Xin_model->currency_sign($payment[0]->total_other_payments) . '</td>
			</tr>';
			endif;
			/*if($payment[0]->wages_type == 1){
				$bs = $payment[0]->basic_salary;
			} else {
				$bs = $payment[0]->daily_wages;
			}*/
			$total_earning = $bs + $allowances_amount + $overtime_amount + $commissions_amount + $other_payments_amount;
			$total_deduction = $loan_de_amount + $statutory_deduction_amount;
			$total_net_salary = $total_earning - $total_deduction;
			$tbl2 .= '<tr>
				<td colspan="2">&nbsp;</td>
				<td>' . $this->lang->line('xin_payroll_net_salary') . '</td>
				<td align="right">' . $this->Xin_model->currency_sign(number_format($total_net_salary, 2, '.', ',')) . '</td>
			</tr>
		</table>
		';

			$pdf->writeHTML($tbl2, true, false, false, false, '');
		}
		$tbl = '
		<table cellpadding="5" cellspacing="0" border="0">
			<tr>
				<td align="right" colspan="1">This is a computer generated slip and does not require signature.</td>
			</tr>
		</table>';
		$pdf->writeHTML($tbl, true, false, false, false, '');

		// ---------------------------------------------------------

		// Close and output PDF document
		// This method has several options, check the source code documentation for more information.
		$fname = strtolower($fname);
		$pay_month = strtolower(date("F Y", strtotime($payment[0]->year_to_date)));
		//Close and output PDF document
		ob_start();
		$pdf->Output('payslip_' . $fname . '_' . $pay_month . '.pdf', 'I');
		ob_end_flush();
	}
	// OLD PAYSLIP FORMAT
	// public function pdf_create()
	// {

	// 	//$this->load->library('Pdf');
	// 	$system = $this->Xin_model->read_setting_info(1);
	// 	// create new PDF document
	// 	$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

	// 	$key = $this->uri->segment(5);
	// 	$payment = $this->Payroll_model->read_salary_payslip_info_key($key);
	// 	if (is_null($payment)) {
	// 		redirect('admin/payroll/generate_payslip');
	// 	}
	// 	$user = $this->Xin_model->read_user_info($payment[0]->employee_id);

	// 	// if password generate option enable
	// 	if ($system[0]->is_payslip_password_generate == 1) {
	// 		/**
	// 		 * Protect PDF from being printed, copied or modified. In order to being viewed, the user needs
	// 		 * to provide password as selected format in settings module.
	// 		 */
	// 		if ($system[0]->payslip_password_format == 'dateofbirth') {
	// 			$password_val = date("dmY", strtotime($user[0]->date_of_birth));
	// 		} else if ($system[0]->payslip_password_format == 'contact_no') {
	// 			$password_val = $user[0]->contact_no;
	// 		} else if ($system[0]->payslip_password_format == 'full_name') {
	// 			$password_val = $user[0]->first_name . $user[0]->last_name;
	// 		} else if ($system[0]->payslip_password_format == 'email') {
	// 			$password_val = $user[0]->email;
	// 		} else if ($system[0]->payslip_password_format == 'password') {
	// 			$password_val = $user[0]->password;
	// 		} else if ($system[0]->payslip_password_format == 'user_password') {
	// 			$password_val = $user[0]->username . $user[0]->password;
	// 		} else if ($system[0]->payslip_password_format == 'employee_id') {
	// 			$password_val = $user[0]->employee_id;
	// 		} else if ($system[0]->payslip_password_format == 'employee_id_password') {
	// 			$password_val = $user[0]->employee_id . $user[0]->password;
	// 		} else if ($system[0]->payslip_password_format == 'dateofbirth_name') {
	// 			$dob = date("dmY", strtotime($user[0]->date_of_birth));
	// 			$fname = $user[0]->first_name;
	// 			$lname = $user[0]->last_name;
	// 			$password_val = $dob . $fname[0] . $lname[0];
	// 		}
	// 		$pdf->SetProtection(array('print', 'copy', 'modify'), $password_val, $password_val, 0, null);
	// 	}


	// 	$_des_name = $this->Designation_model->read_designation_information($user[0]->designation_id);
	// 	if (!is_null($_des_name)) {
	// 		$_designation_name = $_des_name[0]->designation_name;
	// 	} else {
	// 		$_designation_name = '';
	// 	}
	// 	$department = $this->Department_model->read_department_information($user[0]->department_id);
	// 	if (!is_null($department)) {
	// 		$_department_name = $department[0]->department_name;
	// 	} else {
	// 		$_department_name = '';
	// 	}
	// 	//$location = $this->Xin_model->read_location_info($department[0]->location_id);
	// 	// company info
	// 	$company = $this->Xin_model->read_company_info($user[0]->company_id);


	// 	$p_method = '';
	// 	if (!is_null($company)) {
	// 		$company_name = $company[0]->name;
	// 		$address_1 = $company[0]->address_1;
	// 		$address_2 = $company[0]->address_2;
	// 		$city = $company[0]->city;
	// 		$state = $company[0]->state;
	// 		$zipcode = $company[0]->zipcode;
	// 		$country = $this->Xin_model->read_country_info($company[0]->country);
	// 		if (!is_null($country)) {
	// 			$country_name = $country[0]->country_name;
	// 		} else {
	// 			$country_name = '--';
	// 		}
	// 		$c_info_email = $company[0]->email;
	// 		$c_info_phone = $company[0]->contact_number;
	// 	} else {
	// 		$company_name = '--';
	// 		$address_1 = '--';
	// 		$address_2 = '--';
	// 		$city = '--';
	// 		$state = '--';
	// 		$zipcode = '--';
	// 		$country_name = '--';
	// 		$c_info_email = '--';
	// 		$c_info_phone = '--';
	// 	}
	// 	//$pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);
	// 	// set default header data
	// 	//$c_info_address = $address_1.' '.$address_2.', '.$city.' - '.$zipcode.', '.$country_name;
	// 	$c_info_address = $address_1 . ' ' . $address_2 . ', ' . $city . ' - ' . $zipcode;
	// 	//$email_phone_address = "$c_info_address \n".$this->lang->line('xin_phone')." : $c_info_phone | ".$this->lang->line('dashboard_email')." : $c_info_email ";

	// 	$email_phone_address = "$c_info_address \n" . $this->lang->line('xin_phone') . " : $c_info_phone | " . $this->lang->line('dashboard_email') . " : $c_info_email \n";

	// 	$header_string = $email_phone_address;
	// 	// set document information
	// 	$pdf->SetCreator('HRSALE');
	// 	$pdf->SetAuthor('HRSALE');
	// 	//$pdf->SetTitle('Workable-Zone - Payslip');
	// 	//$pdf->SetSubject('TCPDF Tutorial');
	// 	//$pdf->SetKeywords('TCPDF, PDF, example, test, guide');
	// 	$pdf->SetHeaderData('../../../uploads/logo/payroll/' . $system[0]->payroll_logo, 15, $company_name, $header_string);

	// 	$pdf->setFooterData(array(0, 64, 0), array(0, 64, 128));

	// 	// set header and footer fonts
	// 	$pdf->setHeaderFont(array('helvetica', '', 11.5));
	// 	$pdf->setFooterFont(array('helvetica', '', 9));

	// 	// set default monospaced font
	// 	$pdf->SetDefaultMonospacedFont('courier');

	// 	// set margins
	// 	$pdf->SetMargins(15, 27, 15);
	// 	$pdf->SetHeaderMargin(5);
	// 	$pdf->SetFooterMargin(10);

	// 	// set auto page breaks
	// 	$pdf->SetAutoPageBreak(TRUE, 25);

	// 	// set image scale factor
	// 	$pdf->setImageScale(1.25);
	// 	$pdf->SetAuthor('HRSALE');
	// 	$pdf->SetTitle($company_name . ' - ' . $this->lang->line('xin_print_payslip'));
	// 	$pdf->SetSubject($this->lang->line('xin_payslip'));
	// 	$pdf->SetKeywords($this->lang->line('xin_payslip'));
	// 	// set font
	// 	$pdf->SetFont('helvetica', 'B', 10);

	// 	// set header and footer fonts
	// 	$pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
	// 	$pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

	// 	// set default monospaced font
	// 	$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

	// 	// set margins
	// 	$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
	// 	$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
	// 	$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

	// 	// set auto page breaks
	// 	$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

	// 	// set image scale factor
	// 	$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

	// 	// ---------------------------------------------------------

	// 	// set default font subsetting mode
	// 	$pdf->setFontSubsetting(true);

	// 	// Set font
	// 	// dejavusans is a UTF-8 Unicode font, if you only need to
	// 	// print standard ASCII chars, you can use core fonts like
	// 	// helvetica or times to reduce file size.
	// 	$pdf->SetFont('dejavusans', '', 10, '', true);

	// 	// Add a page
	// 	// This method has several options, check the source code documentation for more information.
	// 	$pdf->AddPage();
	// 	// -----------------------------------------------------------------------------
	// 	$fname = $user[0]->first_name . ' ' . $user[0]->last_name;
	// 	$created_at = $this->Xin_model->set_date_format($payment[0]->created_at);
	// 	$date_of_joining = $this->Xin_model->set_date_format($user[0]->date_of_joining);
	// 	$salary_month = $this->Xin_model->set_date_format($payment[0]->salary_month);
	// 	// check
	// 	$half_title = '';
	// 	if ($system[0]->is_half_monthly == 1) {
	// 		$payment_check1 = $this->Payroll_model->read_make_payment_payslip_half_month_check_first($payment[0]->employee_id, $payment[0]->salary_month);
	// 		$payment_check2 = $this->Payroll_model->read_make_payment_payslip_half_month_check_last($payment[0]->employee_id, $payment[0]->salary_month);
	// 		$payment_check = $this->Payroll_model->read_make_payment_payslip_half_month_check($payment[0]->employee_id, $payment[0]->salary_month);
	// 		if ($payment_check->num_rows() > 1) {
	// 			if ($payment_check2[0]->payslip_key == $this->uri->segment(5)) {
	// 				$half_title = '(' . $this->lang->line('xin_title_second_half') . ')';
	// 			} else if ($payment_check1[0]->payslip_key == $this->uri->segment(5)) {
	// 				$half_title = '(' . $this->lang->line('xin_title_first_half') . ')';
	// 			} else {
	// 				$half_title = '';
	// 			}
	// 		} else {
	// 			$half_title = '(' . $this->lang->line('xin_title_first_half') . ')';
	// 		}
	// 		$half_title = $half_title;
	// 	} else {
	// 		$half_title = '';
	// 	}

	// 	// basic salary
	// 	$bs = 0;
	// 	$bs = $payment[0]->basic_salary;
	// 	// allowances
	// 	$count_allowances = $this->Employees_model->count_employee_allowances_payslip($payment[0]->payslip_id);
	// 	$allowances = $this->Employees_model->set_employee_allowances_payslip($payment[0]->payslip_id);
	// 	// commissions
	// 	$count_commissions = $this->Employees_model->count_employee_commissions_payslip($payment[0]->payslip_id);
	// 	$commissions = $this->Employees_model->set_employee_commissions_payslip($payment[0]->payslip_id);
	// 	// otherpayments
	// 	$count_other_payments = $this->Employees_model->count_employee_other_payments_payslip($payment[0]->payslip_id);
	// 	$other_payments = $this->Employees_model->set_employee_other_payments_payslip($payment[0]->payslip_id);
	// 	// statutory_deductions
	// 	$count_statutory_deductions = $this->Employees_model->count_employee_statutory_deductions_payslip($payment[0]->payslip_id);
	// 	$statutory_deductions = $this->Employees_model->set_employee_statutory_deductions_payslip($payment[0]->payslip_id);
	// 	// overtime
	// 	$count_overtime = $this->Employees_model->count_employee_overtime_payslip($payment[0]->payslip_id);
	// 	$overtime = $this->Employees_model->set_employee_overtime_payslip($payment[0]->payslip_id);
	// 	// loan
	// 	$count_loan = $this->Employees_model->count_employee_deductions_payslip($payment[0]->payslip_id);
	// 	$loan = $this->Employees_model->set_employee_deductions_payslip($payment[0]->payslip_id);
	// 	//
	// 	$statutory_deduction_amount = 0;
	// 	$loan_de_amount = 0;
	// 	$allowances_amount = 0;
	// 	$commissions_amount = 0;
	// 	$other_payments_amount = 0;
	// 	$overtime_amount = 0;
	// 	// laon
	// 	if ($count_loan > 0):
	// 		foreach ($loan->result() as $r_loan) {
	// 			$loan_de_amount += $r_loan->loan_amount;
	// 		}
	// 		$loan_de_amount = $loan_de_amount;
	// 	else:
	// 		$loan_de_amount = 0;
	// 	endif;
	// 	// allowances
	// 	$allowances_amount = 0;
	// 	foreach ($allowances->result() as $sl_allowances) {
	// 		$allowances_amount += $sl_allowances->allowance_amount;
	// 	}
	// 	// commission
	// 	$commissions_amount = 0;
	// 	foreach ($commissions->result() as $sl_commissions) {
	// 		$commissions_amount += $sl_commissions->commission_amount;
	// 	}
	// 	// statutory deduction
	// 	$statutory_deduction_amount = 0;
	// 	foreach ($statutory_deductions->result() as $sl_statutory_deductions) {
	// 		//$statutory_deduction_amount += $sl_statutory_deductions->deduction_amount;
	// 		if ($system[0]->statutory_fixed != 'yes'):
	// 			$sta_salary = $bs;
	// 			$st_amount = $sta_salary / 100 * $sl_statutory_deductions->deduction_amount;
	// 			$statutory_deduction_amount += $st_amount;
	// 		else:
	// 			$statutory_deduction_amount += $sl_statutory_deductions->deduction_amount;
	// 		endif;
	// 	}
	// 	// other amount
	// 	$other_payments_amount = 0;
	// 	foreach ($other_payments->result() as $sl_other_payments) {
	// 		$other_payments_amount += $sl_other_payments->payments_amount;
	// 	}
	// 	// overtime
	// 	$overtime_amount = 0;
	// 	foreach ($overtime->result() as $r_overtime) {
	// 		$overtime_total = $r_overtime->overtime_hours * $r_overtime->overtime_rate;
	// 		$overtime_amount += $overtime_total;
	// 	}

	// 	//cpf
	// 	$cpf_result = $this->Cpf_payslip_model->getCpfByPayslipId($payment[0]->payslip_id);
	// 	if ($cpf_result) {
	// 		$cpf_employer = round($cpf_result->ow_cpf_employer + $cpf_result->aw_cpf_employer, 2);
	// 		$cpf_employee = round($cpf_result->ow_cpf_employee + $cpf_result->aw_cpf_employee, 2);
	// 	} else {
	// 		$cpf_employer = 0;
	// 		$cpf_employee = 0;
	// 	}

	// 	//share options
	// 	$share_option_amount = 0;
	// 	$share_option = $this->Payroll_model->getShareOptionPayslip($payment[0]->payslip_id);
	// 	if ($share_option) {
	// 		$share_option_amount = round($share_option->amount, 2);
	// 	}

	// 	//Leave Deductions
	// 	$total_leave_deduction = 0;
	// 	$leave_deductions = $this->Payroll_model->getLeaveDeductionPayslip($payment[0]->payslip_id);
	// 	if ($leave_deductions) {
	// 		$total_leave_deduction = round($leave_deductions[0]->total_leave_amount, 2);
	// 	}

	// 	$tbl = '<br><br>
	// 	<table cellpadding="1" cellspacing="1" border="0">
	// 		<tr>
	// 			<td align="center"><h1>' . $this->lang->line('xin_payslip') . '</h1></td>
	// 		</tr>
	// 		<tr>
	// 			<td align="center">' . $this->lang->line('xin_payroll_year_date') . ': ' . $half_title . ' <strong> From ' . date("d M", strtotime('01-' . $payment[0]->salary_month)) . ' to ' . date("t M Y", strtotime('01-' . $payment[0]->salary_month)) . '</strong></td>
	// 		</tr>
	// 	</table>
	// 	';
	// 	$pdf->writeHTML($tbl, true, false, false, false, '');
	// 	// -----------------------------------------------------------------------------
	// 	// set cell padding
	// 	$pdf->setCellPaddings(1, 1, 1, 1);

	// 	// set cell margins
	// 	$pdf->setCellMargins(0, 0, 0, 0);

	// 	// set color for background
	// 	$pdf->SetFillColor(255, 255, 127);
	// 	// set some text for example
	// 	//$txt = 'Employee Details';
	// 	// Multicell
	// 	//$pdf->MultiCell(180, 6, $txt, 0, 'L', 11, 0, '', '', true);
	// 	//$pdf->Ln(7);
	// 	$tbl1 = '
	// 	<table cellpadding="3" cellspacing="0" border="1">
	// 		<tr bgcolor="#B2BEB5">
	// 		<td colspan="4"><strong>Employee Details</strong></td>
	// 		</tr>
	// 		<tr>
	// 			<td>WP No.</td>
	// 			<td></td>
	// 			<td>Date(日期)</td>
	// 			<td>' . date('d-m-Y', strtotime($payment[0]->created_at)) . '</td>
	// 		</tr>
	// 		<tr>
	// 			<td>' . $this->lang->line('xin_name') . '</td>
	// 			<td>' . $fname . '</td>
	// 			<td>Cash/Cheque(现金/支票)</td>
	// 			<td></td>
	// 		</tr>';
	// 	if ($payment[0]->payslip_type == 'hourly') {
	// 		$hcount = $payment[0]->hours_worked;
	// 		// 	$tbl1 .= '<tr>
	// 		// 	<td>'.$this->lang->line('xin_employee_doj').'</td>
	// 		// 	<td>'.$date_of_joining.'</td>
	// 		// 	<td>'.$this->lang->line('xin_payroll_hours_worked_total').'</td>
	// 		// 	<td>'.$hcount.'</td>
	// 		// </tr>';
	// 	} else {
	// 		$date = strtotime($payment[0]->year_to_date);
	// 		$day = date('d', $date);
	// 		$month = date('m', $date);
	// 		$year = date('Y', $date);
	// 		// total days in month
	// 		$daysInMonth = cal_days_in_month(0, $month, $year);
	// 		$imonth = date('F', $date);
	// 		$r = $this->Xin_model->read_user_info($user[0]->user_id);
	// 		$pcount = 0;
	// 		$acount = 0;
	// 		$lcount = 0;
	// 		for ($i = 1; $i <= $daysInMonth; $i++):
	// 			$i = str_pad($i, 2, 0, STR_PAD_LEFT);
	// 			// get date <
	// 			$attendance_date = $year . '-' . $month . '-' . $i;
	// 			$get_day = strtotime($attendance_date);
	// 			$day = date('l', $get_day);
	// 			$user_id = $r[0]->user_id;
	// 			$office_shift_id = $r[0]->office_shift_id;
	// 			$attendance_status = '';
	// 			// get holiday
	// 			$h_date_chck = $this->Timesheet_model->holiday_date_check($attendance_date);
	// 			$holiday_arr = array();
	// 			if ($h_date_chck->num_rows() == 1) {
	// 				$h_date = $this->Timesheet_model->holiday_date($attendance_date);
	// 				$begin = new DateTime($h_date[0]->start_date);
	// 				$end = new DateTime($h_date[0]->end_date);
	// 				$end = $end->modify('+1 day');

	// 				$interval = new DateInterval('P1D');
	// 				$daterange = new DatePeriod($begin, $interval, $end);

	// 				foreach ($daterange as $date) {
	// 					$holiday_arr[] =  $date->format("Y-m-d");
	// 				}
	// 			} else {
	// 				$holiday_arr[] = '99-99-99';
	// 			}
	// 			// get leave/employee
	// 			$leave_date_chck = $this->Timesheet_model->leave_date_check($user_id, $attendance_date);
	// 			$leave_arr = array();
	// 			if ($leave_date_chck->num_rows() == 1) {
	// 				$leave_date = $this->Timesheet_model->leave_date($user_id, $attendance_date);
	// 				$begin1 = new DateTime($leave_date[0]->from_date);
	// 				$end1 = new DateTime($leave_date[0]->to_date);
	// 				$end1 = $end1->modify('+1 day');

	// 				$interval1 = new DateInterval('P1D');
	// 				$daterange1 = new DatePeriod($begin1, $interval1, $end1);

	// 				foreach ($daterange1 as $date1) {
	// 					$leave_arr[] =  $date1->format("Y-m-d");
	// 				}
	// 			} else {
	// 				$leave_arr[] = '99-99-99';
	// 			}
	// 			$office_shift = $this->Timesheet_model->read_office_shift_information($office_shift_id);
	// 			$check = $this->Timesheet_model->attendance_first_in_check($user_id, $attendance_date);
	// 			// get holiday>events
	// 			if ($office_shift[0]->monday_in_time == '' && $day == 'Monday') {
	// 				$status = 'H';
	// 				$pcount += 0;
	// 				//$acount += 0;
	// 			} else if ($office_shift[0]->tuesday_in_time == '' && $day == 'Tuesday') {
	// 				$status = 'H';
	// 				$pcount += 0;
	// 				//$acount += 0;
	// 			} else if ($office_shift[0]->wednesday_in_time == '' && $day == 'Wednesday') {
	// 				$status = 'H';
	// 				$pcount += 0;
	// 				//$acount += 0;
	// 			} else if ($office_shift[0]->thursday_in_time == '' && $day == 'Thursday') {
	// 				$status = 'H';
	// 				$pcount += 0;
	// 				//$acount += 0;
	// 			} else if ($office_shift[0]->friday_in_time == '' && $day == 'Friday') {
	// 				$status = 'H';
	// 				$pcount += 0;
	// 				//$acount += 0;
	// 			} else if ($office_shift[0]->saturday_in_time == '' && $day == 'Saturday') {
	// 				$status = 'H';
	// 				$pcount += 0;
	// 				//$acount -= 1;
	// 			} else if ($office_shift[0]->sunday_in_time == '' && $day == 'Sunday') {
	// 				$status = 'H';
	// 				$pcount += 0;
	// 				//$acount -= 1;
	// 			} else if (in_array($attendance_date, $holiday_arr)) { // holiday
	// 				$status = 'H';
	// 				$pcount += 0;
	// 				//$acount += 0;
	// 			} else if (in_array($attendance_date, $leave_arr)) { // on leave
	// 				$status = 'L';
	// 				$pcount += 0;
	// 				$lcount += 1;
	// 				//	$acount += 0;
	// 			} else if ($check->num_rows() > 0) {
	// 				$pcount += 1;
	// 				//$acount -= 1;
	// 			} else {
	// 				$status = 'A';
	// 				//$acount += 1;
	// 				$pcount += 0;
	// 				// set to present date
	// 				$iattendance_date = strtotime($attendance_date);
	// 				$icurrent_date = strtotime(date('Y-m-d'));
	// 				if ($iattendance_date <= $icurrent_date) {
	// 					$acount += 1;
	// 				} else {
	// 					$acount += 0;
	// 				}
	// 			}
	// 		endfor;
	// 		// 	$tbl1 .= '<tr>
	// 		// 	<td>'.$this->lang->line('xin_employee_doj').'</td>
	// 		// 	<td>'.$date_of_joining.'</td>
	// 		// 	<td>'.$this->lang->line('xin_payroll_no_of_days_in_month').'</td>
	// 		// 	<td>'.$pcount.'</td>
	// 		// </tr>';
	// 	}
	// 	// $tbl1 .= '</table>';

	// 	//$pdf->writeHTML($tbl1, true, false, true, false, '');
	// 	if ($payment[0]->payslip_type == 'hourly') {
	// 		$total_earning = $allowances_amount + $commissions_amount + $other_payments_amount + $overtime_amount;
	// 		$total_deductions = $loan_de_amount + $statutory_deduction_amount;
	// 		$total_count = $hcount * $bs;
	// 	} else {
	// 		$total_earning = $bs + $allowances_amount + $commissions_amount + $other_payments_amount + $share_option_amount + $overtime_amount;
	// 		$total_deductions = $loan_de_amount + $statutory_deduction_amount;
	// 	}
	// 	/*<tr>
	// 			<td colspan="2">'.$this->lang->line('xin_payroll_hourly_rate').'</td>
	// 			<td align="center">'.$this->Xin_model->currency_sign($payment[0]->basic_salary).'</td>	
	// 			<td>&nbsp;</td>				
	// 		</tr>*/
	// 	//// break..
	// 	$pdf->Ln(7);
	// 	$tblbrk = '<table cellpadding="3" cellspacing="0" border="1">
	// 	<tr>
	// 			<td>WP No.</td>
	// 			<td></td>
	// 			<td>Date(日期)</td>
	// 			<td>' . date('d-m-Y', strtotime($payment[0]->created_at)) . '</td>
	// 		</tr>
	// 		<tr>
	// 			<td>' . $this->lang->line('xin_name') . '</td>
	// 			<td>' . $fname . '</td>
	// 			<td>Cash/Cheque(现金/支票)</td>
	// 			<td></td>
	// 		</tr></table><table cellpadding="3" cellspacing="0" border="1">
	// 	<tr bgcolor="#B2BEB5">
	// 			<td colspan="2" align="center"><strong>' . $this->lang->line('xin_description') . '/描述</strong></td>
	// 			<td align="center"><strong>' . $this->lang->line('xin_amount') . '/数量</strong></td>	
	// 			<td align="center"><strong>' . $this->lang->line('xin_overtime_request') . '/加班请求</strong></td>	
	// 			<td align="center"><strong>' . $this->lang->line('xin_amount') . '/数量</strong></td>	

	// 		</tr>';
	// 	if ($count_overtime > 0) {
	// 		foreach ($overtime->result() as $r_overtime) {
	// 			$overtime_total = $r_overtime->overtime_hours * $r_overtime->overtime_rate;
	// 			$overtime_hours = $r_overtime->overtime_hours;
	// 			// $tblbrk .= '<tr>
	// 			// 	<td colspan="2">Overtime ('.$r_overtime->overtime_hours.'hrs x '.$this->Xin_model->currency_sign($r_overtime->overtime_rate).')</td>
	// 			// 	<td align="center">'.$this->Xin_model->currency_sign($overtime_total).'</td>	
	// 			// 	<td>&nbsp;</td>				
	// 			// 	</tr>';
	// 		}
	// 	} else {
	// 		$overtime_total = '0.00';
	// 		$overtime_hours = '0 Hrs';
	// 	}
	// 	if ($payment[0]->payslip_type != 'hourly') {
	// 		$tblbrk .= '<tr>
	// 				<td colspan="2" bgcolor="#B2BEB5">' . $this->lang->line('xin_payroll_basic_pay') . '/基本工资 (A)</td>
	// 				<td align="center"  valign="bottom">' . $this->Xin_model->currency_sign($bs) . '</td>	
	// 				<td bgcolor="#B2BEB5">Total Overtime Pay/加班费总额 (D)</td>	
	// 				<td>' . $overtime_total . '</td>
	// 				</tr>';
	// 	} else {
	// 		$tblbrk .= '<tr>
	// 				<td colspan="2">' . $this->lang->line('xin_payroll_hourly_rate') . ' x ' . $this->lang->line('xin_payroll_hours_worked_total') . '<br> ' . $this->Xin_model->currency_sign($bs) . ' x ' . $hcount . '</td>
	// 				<td align="center"  valign="bottom">' . $this->Xin_model->currency_sign($total_count) . '</td>	
	// 				<td></td>	
	// 				<td>' . $overtime_total . '</td>
	// 			</tr>';
	// 	}
	// 	//allowances
	// 	if ($count_allowances > 0) {
	// 		foreach ($allowances->result() as $sl_allowances) {
	// 			$total_allowance += $sl_allowances->allowance_amount;
	// 		}
	// 	} else {
	// 		$total_allowance = '0.00';
	// 	}

	// 	$tblbrk .= '<tr>
	// 				<td colspan="2" bgcolor="#B2BEB5">Total Allowances/总津贴 (B)</td>
	// 				<td align="center">' . $this->Xin_model->currency_sign($total_allowance) . '</td>	
	// 				<td>Overtime Hour/加班时间 </td>
	// 				<td>' . $overtime_hours . '</td>				
	// 				</tr>';

	// 	if ($count_allowances > 0) {
	// 		foreach ($allowances->result() as $sl_allowances) {
	// 			$tblbrk .= '<tr>
	// 				<td colspan="2">' . $sl_allowances->allowance_title . '</td>
	// 				<td align="center">' . $this->Xin_model->currency_sign($sl_allowances->allowance_amount) . '</td>	
	// 				<td></td>	
	// 				<td></td>				
	// 				</tr>';
	// 		}
	// 	}


	// 	//overtime
	// 	// if($count_overtime > 0) {
	// 	// 	foreach($overtime->result() as $r_overtime) {
	// 	// 		$overtime_total = $r_overtime->overtime_hours * $r_overtime->overtime_rate;
	// 	// 	$tblbrk1 .= '<tr>
	// 	// 		<td colspan="2">Overtime ('.$r_overtime->overtime_hours.'hrs x '.$this->Xin_model->currency_sign($r_overtime->overtime_rate).')</td>
	// 	// 		<td align="center">'.$this->Xin_model->currency_sign($overtime_total).'</td>	
	// 	// 		<td>&nbsp;</td>				
	// 	// 		</tr>';
	// 	// 	}
	// 	// }

	// 	//statutory_deductions
	// 	if ($count_statutory_deductions > 0) {
	// 		foreach ($statutory_deductions->result() as $sl_statutory_deductions) {
	// 			if ($system[0]->statutory_fixed != 'yes'):
	// 				$sta_salary = $bs;
	// 				$st_amount = $sta_salary / 100 * $sl_statutory_deductions->deduction_amount;
	// 				$xstatutory_deduction_amount = $st_amount;
	// 			else:
	// 				$xstatutory_deduction_amount = $sl_statutory_deductions->deduction_amount;
	// 			endif;
	// 			$tblbrk2 .= '<tr>
	// 				<td colspan="2">' . $sl_statutory_deductions->deduction_title . '</td>
	// 				<td align="center">' . $this->Xin_model->currency_sign($xstatutory_deduction_amount) . '</td>
	// 				<td>&nbsp;</td>
	// 				<td>&nbsp;</td>

	// 				</tr>';
	// 			$total_deduct += $xstatutory_deduction_amount;
	// 		}
	// 	} else {
	// 		$total_deduct = '0.00';
	// 	}

	// 	//loan
	// 	if ($count_loan > 0) {
	// 		foreach ($loan->result() as $r_loan) {
	// 			$tblbrk2 .= '<tr>
	// 				<td colspan="2">' . $r_loan->loan_title . '</td>
	// 				<td align="center">' . $this->Xin_model->currency_sign($r_loan->loan_amount) . '</td>	
	// 				<td>&nbsp;</td>	
	// 				<td>&nbsp;</td>	

	// 				</tr>';
	// 			$total_deduct += $r_loan->loan_amount;
	// 		}
	// 	}

	// 	//Leave Deduction
	// 	if ($leave_deductions) {
	// 		// $total_leave_deduction = round($leave_deductions[0]->total_leave_amount, 2);
	// 		foreach ($leave_deductions as $ld) {
	// 			if ($ld->is_half == 0) {
	// 				$lday = "Full Day";
	// 			} else {
	// 				$lday = "Half Day";
	// 			}
	// 			$tblbrk2 .= '<tr>
	// 				<td colspan="2">No Pay (Unpaid Leave) (' . date('d M Y', strtotime($ld->leave_date)) . ') (' . $lday . ')</td>
	// 				<td align="center">' . $this->Xin_model->currency_sign($ld->leave_amount) . '</td>
	// 		<td>&nbsp;</td>				
	// 		<td>&nbsp;</td>				

	// 				</tr>';
	// 			$total_deduct += $ld->leave_amount;
	// 		}
	// 	}
	// 	//Contribution funds
	// 	$contribution = $this->Contribution_fund_model->getContributionPayslip($payment[0]->payslip_id);
	// 	if ($contribution) {
	// 		$contribution_fund = array();
	// 		foreach ($contribution as $i => $c) {
	// 			if ($c->contribution_id != 5) {
	// 				$tblbrk .= '<tr>
	// 					<td colspan="2">' . $c->contribution . '</td>
	// 					<td>&nbsp;</td>
	// 					<td align="center">' . $this->Xin_model->currency_sign($c->contribution_amount) . '</td>	
	// 					</tr>';
	// 				$total_deduct += $c->contribution_amount;
	// 			}
	// 		}
	// 		// $data['contribution_fund'] = $contribution_fund;
	// 	}
	// 	if ($cpf_employee > 0) {
	// 		$tblbrk2 .= '<tr>
	// 				<td colspan="2">CPF Employee</td>
	// 				<td align="center">' . $this->Xin_model->currency_sign($cpf_employee) . '</td>
	// 				<td>&nbsp;</td><td>&nbsp;</td>	
	// 				</tr>';
	// 		$total_deduct += $cpf_employee;
	// 	}
	// 	$tblbrk .= '<tr>
	// 		<td colspan="2" bgcolor="#B2BEB5">Total Deduction/总扣除额 (C)</td>
	// 		<td align="center">' . $this->Xin_model->currency_sign($total_deduct) . '</td>	
	// 		<td>&nbsp;</td>	
	// 		<td>&nbsp;</td>				
	// 		</tr>';
	// 	$tblbrk .= $tblbrk2;
	// 	//cpf
	// 	$tblbrk4 = "";
	// 	if ($cpf_employee > 0) {

	// 		$tblbrk4 .= '<tr>
	// 				<td colspan="2">CPF Employer</td>
	// 				<td align="center">' . $this->Xin_model->currency_sign($cpf_employer) . '</td>	
	// 				<td>&nbsp;</td>

	// 				</tr>';
	// 		$total_additional = $cpf_employer;
	// 	} else {
	// 		$total_additional = "0.00";
	// 	}
	// 	//commissions
	// 	if ($count_commissions > 0) {
	// 		foreach ($commissions->result() as $sl_commissions) {
	// 			$tblbrk4 .= '
	// 				<td colspan="2">' . $sl_commissions->commission_title . '</td>
	// 				<td align="center">' . $this->Xin_model->currency_sign($sl_commissions->commission_amount) . '</td>	
	// 				<td>&nbsp;</td>		
	// 				<td>&nbsp;</td>

	// 				</tr>';
	// 			$total_additional += $sl_commissions->commission_amount;
	// 		}
	// 	}
	// 	//share options
	// 	if ($share_option_amount > 0) {

	// 		$tblbrk4 .= '<tr>
	// 				<td colspan="2">Share Option Sale</td>
	// 				<td align="center">' . $this->Xin_model->currency_sign($share_option_amount) . '</td>	
	// 				<td>&nbsp;</td>	
	// 				<td>&nbsp;</td>

	// 				</tr>';
	// 		$total_additional += $share_option_amount;
	// 	}

	// 	//other_payments
	// 	if ($count_other_payments > 0) {
	// 		foreach ($other_payments->result() as $sl_other_payments) {
	// 			$tblbrk4 .= '<tr>
	// 				<td colspan="2">' . $sl_other_payments->payments_title . '</td>
	// 				<td align="center">' . $this->Xin_model->currency_sign($sl_other_payments->payments_amount) . '</td>	
	// 				<td>&nbsp;</td>	
	// 				<td>&nbsp;</td>

	// 				</tr>';
	// 			$total_additional += $sl_other_payments->payments_amount;
	// 		}
	// 	}
	// 	$tblbrk .= '<tr>
	// 		<td colspan="2" bgcolor="#B2BEB5">Other Additional/其他附加 (E)</td>
	// 		<td align="center">' . $this->Xin_model->currency_sign($total_additional) . '</td>	
	// 		<td>&nbsp;</td>	
	// 		<td>&nbsp;</td>				
	// 		</tr>';

	// 	$tblbrk .= $tblbrk4;

	// 	if ($payment[0]->payslip_type == 'hourly') {
	// 		$total_earning = $allowances_amount + $overtime_amount + $commissions_amount + $other_payments_amount;
	// 		$total_deduction = $loan_de_amount + $statutory_deduction_amount;
	// 		$total_net_salary = $total_earning - $total_deduction;
	// 		$etotal_count = $hcount * $bs;
	// 		$fsalary = $etotal_count + $total_net_salary;
	// 		$etotal_earning = $total_earning + $etotal_count;

	// 		$tblbrk .= '
	// 			<tr><td colspan="2" align="center"><strong>Total</strong></td>
	// 				<td align="center"><strong>' . $this->Xin_model->currency_sign($etotal_earning) . '</strong></td>
	// 				<td align="center"><strong>' . $this->Xin_model->currency_sign($total_deductions) . '</strong></td>	
	// 				</tr></table>
	// 				<table cellpadding="3" cellspacing="0" border="1">
	// 				<tr><td colspan="2" align="center">&nbsp;</td>
	// 				<td colspan="2" align="center" bgcolor="#B2BEB5"><strong>NET PAY/净付费</strong></td>
	// 				</tr><tr><td colspan="2" align="center">' . ucwords($this->Xin_model->convertNumberToWord($fsalary)) . '</td>
	// 				<td colspan="2" align="center"><strong>' . $this->Xin_model->currency_sign($fsalary) . '</strong></td>
	// 				</tr></table>';
	// 	} else {
	// 		$total_earning = ($bs + $allowances_amount + $overtime_amount + $commissions_amount + $other_payments_amount + $share_option_amount) - $total_leave_deduction;
	// 		$total_deduction = $loan_de_amount + $statutory_deduction_amount;
	// 		$total_net_salary = $total_earning - $total_deduction;
	// 		//cpf
	// 		$total_net_salary = $total_net_salary - $cpf_employee;
	// 		//contribution
	// 		if ($contribution) {
	// 			$contribution_amount = 0;
	// 			foreach ($contribution as $c) {
	// 				if ($c->contribution_id != 5) {
	// 					$contribution_amount += $c->contribution_amount;
	// 				}
	// 			}
	// 			$total_net_salary = $total_net_salary - $contribution_amount;
	// 		}

	// 		// $tblbrk .= '
	// 		// 	<tr>
	// 		// 	<td colspan="2" align="center"><strong>Gross Pay</strong></td>
	// 		// 	<td colspan="2" align="center"><strong>'.$this->Xin_model->currency_sign($total_earning).'</strong></td>
	// 		// 	</tr>';

	// 		if ($cpf_result) {
	// 			$ow_cpf = $cpf_result->ow_cpf;
	// 			$aw_cpf = $cpf_result->aw_cpf;
	// 			$cpf_wages = $ow_cpf + $aw_cpf;
	// 			// $tblbrk .= '
	// 			// <tr>
	// 			// <td colspan="2" align="center"></td>
	// 			// <td align="center"></td>
	// 			// <td align="center"><strong>CPF Wages</strong></td>
	// 			// <td align="center"><strong>'.$this->Xin_model->currency_sign($cpf_wages).'</strong></td>
	// 			// </tr>';

	// 			$cpf_employer = round($cpf_result->ow_cpf_employer + $cpf_result->aw_cpf_employer, 2);
	// 			$cpf_employee = round($cpf_result->ow_cpf_employee + $cpf_result->aw_cpf_employee, 2);
	// 			$total_cpf = $cpf_employer + $cpf_employee;
	// 			$tblbrk .= '
	// 				<tr>
	// 				<td colspan="2" align="center"></td><td align="center"></td>
	// 				<td  align="center" bgcolor="#B2BEB5"><strong>Total CPF/公积金总额</strong></td>
	// 				<td  align="center"><strong>' . $this->Xin_model->currency_sign($total_cpf) . '</strong></td>
	// 				</tr>';
	// 		}
	// 		$tblbrk .=	'
	// 			<tr>
	// 				<td colspan="2" align="center"></td><td align="center"></td>
	// 				<td  align="center" bgcolor="#B2BEB5"><strong>Net Pay/净付费 (A+B-C+D+E)</strong></td>
	// 				<td  align="center"><strong>' . $this->Xin_model->currency_sign($bs + $total_allowance - $total_deduct + $overtime_total + $total_additional) . '</strong></td>
	// 				</tr>
	// 			</table>';
	// 	}
	// 	$pdf->writeHTML($tblbrk, true, false, true, false, '');

	// 	////////////////// end break salary..
	// 	/*$pdf->Ln(7);
	// 	$tblc = '<table cellpadding="3" cellspacing="0" border="1"><tr>
	// 			<td colspan="2">'.$this->lang->line('xin_payroll_total_earning').'</td>
	// 			<td colspan="2">'.$this->lang->line('xin_payroll_total_deductions').'</td>				
	// 		</tr>
	// 		<tr>
	// 			<td colspan="2">'.$this->Xin_model->currency_sign($total_earning).'</td>
	// 			<td colspan="2">'.$this->Xin_model->currency_sign($total_deductions).'</td>				
	// 		</tr>
	// 		</table>';
	// 	$pdf->writeHTML($tblc, true, false, true, false, '');*/

	// 	/*if(null!=$this->uri->segment(4) && $this->uri->segment(4)=='p') {
	// 	// -----------------------------------------------------------------------------		
	// 	$tbl2 = '';
	// 	// -----------------------------------------------------------------------------
	// 	$txt = 'Payslip Details';

	// 	// Multicell test
	// 	$pdf->MultiCell(180, 6, $txt, 0, 'L', 11, 0, '', '', true);
	// 	$pdf->Ln(7);
	// 	$tbl2 .= '
	// 	<table cellpadding="3" cellspacing="0" border="1">';
	// 		 if($payment[0]->wages_type == 1){
	// 		$tbl2 .= ' <tr>
	// 			<td colspan="2">&nbsp;</td>
	// 			<td>'.$this->lang->line('xin_payroll_basic_salary').'</td>
	// 			<td align="right">'.$this->Xin_model->currency_sign($payment[0]->basic_salary).'</td>
	// 		</tr>';
	// 		} else {
	// 			$tbl2 .= ' <tr>
	// 			<td colspan="2">&nbsp;</td>
	// 			<td>'.$this->lang->line('xin_employee_daily_wages').'</td>
	// 			<td align="right">'.$this->Xin_model->currency_sign($payment[0]->daily_wages).'</td>
	// 		</tr>';
	// 		}
	// 		if($payment[0]->total_allowances!=0 || $payment[0]->total_allowances!=''):
	// 		$tbl2 .= '<tr>
	// 			<td colspan="2">&nbsp;</td>
	// 			<td>'.$this->lang->line('xin_payroll_total_allowance').'</td>
	// 			<td align="right">'.$this->Xin_model->currency_sign($payment[0]->total_allowances).'</td>
	// 		</tr>';
	// 		endif;
	// 		if($payment[0]->total_commissions!=0 || $payment[0]->total_commissions!=''):
	// 		$tbl2 .= '<tr>
	// 			<td colspan="2">&nbsp;</td>
	// 			<td>'.$this->lang->line('xin_hr_commissions').'</td>
	// 			<td align="right">'.$this->Xin_model->currency_sign($payment[0]->total_commissions).'</td>
	// 		</tr>';
	// 		endif;
	// 		if($payment[0]->total_loan!=0 || $payment[0]->total_loan!=''):
	// 		$tbl2 .= '<tr>
	// 			<td colspan="2">&nbsp;</td>
	// 			<td>'.$this->lang->line('xin_payroll_total_loan').'</td>
	// 			<td align="right">'.$this->Xin_model->currency_sign($payment[0]->total_loan).'</td>
	// 		</tr>';
	// 		endif;
	// 		if($payment[0]->total_overtime!=0 || $payment[0]->total_overtime!=''):
	// 		$tbl2 .= '<tr>
	// 			<td colspan="2">&nbsp;</td>
	// 			<td>'.$this->lang->line('xin_payroll_total_overtime').'</td>
	// 			<td align="right">'.$this->Xin_model->currency_sign($payment[0]->total_overtime).'</td>
	// 		</tr>';
	// 		endif;
	// 		if($payment[0]->total_statutory_deductions!=0 || $payment[0]->total_statutory_deductions!=''):
	// 		$tbl2 .= '<tr>
	// 			<td colspan="2">&nbsp;</td>
	// 			<td>'.$this->lang->line('xin_employee_set_statutory_deductions').'</td>
	// 			<td align="right">'.$this->Xin_model->currency_sign($payment[0]->total_statutory_deductions).'</td>
	// 		</tr>';
	// 		endif;
	// 		if($payment[0]->total_other_payments!=0 || $payment[0]->total_other_payments!=''):
	// 		$tbl2 .= '<tr>
	// 			<td colspan="2">&nbsp;</td>
	// 			<td>'.$this->lang->line('xin_employee_set_other_payment').'</td>
	// 			<td align="right">'.$this->Xin_model->currency_sign($payment[0]->total_other_payments).'</td>
	// 		</tr>';
	// 		endif;

	// 		$total_earning = $bs + $allowances_amount + $overtime_amount + $commissions_amount + $other_payments_amount;
	// 		$total_deduction = $loan_de_amount + $statutory_deduction_amount;
	// 		$total_net_salary = $total_earning - $total_deduction;
	// 		$tbl2 .= '<tr>
	// 			<td colspan="2">&nbsp;</td>
	// 			<td>'.$this->lang->line('xin_payroll_net_salary').'</td>
	// 			<td align="right">'.$this->Xin_model->currency_sign(number_format($total_net_salary, 2, '.', ',')).'</td>
	// 		</tr>
	// 	</table>
	// 	';

	// 	$pdf->writeHTML($tbl2, true, false, false, false, '');
	// 	}*/
	// 	$tbl = '
	// 	<table cellpadding="5" cellspacing="0" border="0">
	// 		<tr>
	// 			<td align="right" colspan="1">This is a computer generated slip and does not require signature.</td>
	// 		</tr>
	// 	</table>';
	// 	$pdf->writeHTML($tbl, true, false, false, false, '');

	// 	// ---------------------------------------------------------

	// 	// Close and output PDF document
	// 	// This method has several options, check the source code documentation for more information.
	// 	$fname = strtolower($fname);
	// 	$pay_month = strtolower(date("F Y", strtotime($payment[0]->year_to_date)));
	// 	//Close and output PDF document
	// 	ob_start();
	// 	$pdf->Output('payslip_' . $fname . '_' . $pay_month . '.pdf', 'I');
	// 	ob_end_flush();
	// }



	public function payroll_gov_template_read()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('employee_id');
		// get addd by > template
		$user = $this->Xin_model->read_user_info($id);
		// user full name
		$full_name = $user[0]->first_name . ' ' . $user[0]->last_name;
		// get designation
		$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
		if (!is_null($designation)) {
			$designation_name = $designation[0]->designation_name;
		} else {
			$designation_name = '--';
		}
		// department
		$department = $this->Department_model->read_department_information($user[0]->department_id);
		if (!is_null($department)) {
			$department_name = $department[0]->department_name;
		} else {
			$department_name = '--';
		}
		$data = array(
			'first_name' => $user[0]->first_name,
			'last_name' => $user[0]->last_name,
			'employee_id' => $user[0]->employee_id,
			'user_id' => $user[0]->user_id,
			'department_name' => $department_name,
			'designation_name' => $designation_name,
			'date_of_joining' => $user[0]->date_of_joining,
			'profile_picture' => $user[0]->profile_picture,
			'gender' => $user[0]->gender,
			'wages_type' => $user[0]->wages_type,
			'basic_salary' => $user[0]->basic_salary,
			'daily_wages' => $user[0]->daily_wages,
			'extra_hours_status' => $user[0]->extra_hours_status
		);
		if (!empty($session)) {
			$this->load->view('admin/payroll/dialog_templates', $data);
		} else {
			redirect('admin/');
		}
	}

	public function pay_gov_salary()
	{
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$data['title'] = $this->Xin_model->site_title();
		$id = $this->input->get('employee_id');
		// get addd by > template
		$user = $this->Xin_model->read_user_info($id);
		$result = $this->Payroll_model->read_template_information($user[0]->monthly_grade_id);
		//$department = $this->Department_model->read_department_information($user[0]->department_id);
		// get designation
		$designation = $this->Designation_model->read_designation_information($user[0]->designation_id);
		if (!is_null($designation)) {
			$designation_id = $designation[0]->designation_id;
		} else {
			$designation_id = 1;
		}
		// department
		$department = $this->Department_model->read_department_information($user[0]->department_id);
		if (!is_null($department)) {
			$department_id = $department[0]->department_id;
		} else {
			$department_id = 1;
		}
		//$location = $this->Location_model->read_location_information($department[0]->location_id);
		$data = array(
			'department_id' => $department_id,
			'designation_id' => $designation_id,
			'company_id' => $user[0]->company_id,
			'location_id' => $user[0]->location_id,
			'user_id' => $user[0]->user_id,
			'dob' => $user[0]->date_of_birth,
			'wages_type' => $user[0]->wages_type,
			'basic_salary' => $user[0]->basic_salary,
			'daily_wages' => $user[0]->daily_wages,
			'office_shift_id' => $user[0]->office_shift_id,
			'extra_hours' => 0,
			'extra_hours_amount' => 0,
			'extra_hours_status' => $user[0]->extra_hours_status,
		);
		if (!empty($session)) {
			$this->load->view('admin/payroll/dialog_make_payment', $data);
		} else {
			redirect('admin/');
		}
	}
	public function payslip_list1()
	{
		$pageData['title'] = $this->Xin_model->site_title();
		$session = $this->session->userdata('username');
		if (empty($session))
			redirect('admin/');
		$this->load->view("admin/payroll/generate_payslip", $pageData);

		$drawNumber = intval($this->input->get("draw"));
		$selectedMonthYear = $this->input->get("month_year");
		$selectedEmployeeId = $this->input->get("employee_id");
		$selectedCompanyId = $this->input->get("company_id");

		$loggedInUser = $this->Xin_model->read_user_info($session['user_id']);

		if ($loggedInUser[0]->user_role_id == 1 || has_access('314')) {
			if ($selectedEmployeeId == 0 && $selectedCompanyId == 0) {
				$payslipRecords = $this->Employees_model->get_employees_payslip($selectedMonthYear);
			} elseif ($selectedEmployeeId == 0 && $selectedCompanyId != 0) {
				$payslipRecords = $this->Payroll_model->get_comp_template($selectedCompanyId, 0, $selectedMonthYear);
			} elseif ($selectedEmployeeId != 0 && $selectedCompanyId != 0) {
				$payslipRecords = $this->Payroll_model->get_employee_comp_template($selectedCompanyId, $selectedEmployeeId, $selectedMonthYear);
			} else {
				$payslipRecords = $this->Employees_model->get_employees_payslip($selectedMonthYear);
			}
		} else {
			$payslipRecords = $this->Payroll_model->get_employee_comp_template(
				$loggedInUser[0]->company_id,
				$session['user_id']
			);
		}

		$tableData = [];

		foreach ($payslipRecords->result() as $employee) {

			// skip super admin
			if ($employee->user_id == 1)
				continue;

			// skip if payment already exists
			$paymentCheck = $this->Payroll_model
				->read_make_payment_payslip_check($employee->user_id, $selectedMonthYear)
				->num_rows();
			if ($paymentCheck > 0)
				continue;

			$company = $this->Xin_model->read_company_info($employee->company_id);
			$companyName = !is_null($company) ? $company[0]->name : '--';

			$nameColumn = strtoupper($employee->first_name) . '<br>'
				. '<small class="text-muted"> (' . $companyName . ')</small><br>'
				. '<small class="text-muted">ID: ' . $employee->employee_id . '</small>';

			// ===== SALARY CALCULATION FLOW (UNCHANGED) =====

			$periodInfo = $this->make_month_period($selectedMonthYear);
			$monthStartDate = $periodInfo['start'];
			$monthEndDate = $periodInfo['end'];

			$officeShift = $this->Timesheet_model
				->read_office_shift_information($employee->office_shift_id);
			if (!$officeShift)
				continue;
			$officeShiftData = $officeShift[0];

			$holidays = $this->get_holidays_for_period(
				$employee->company_id,
				$monthStartDate,
				$monthEndDate
			);

			$totalDaysInMonth = (int) $monthStartDate->format('t');
			$workingDaysInMonth = $this->count_working_days(
				$monthStartDate,
				$monthEndDate,
				$officeShiftData,
				$holidays
			);

			$shiftInfo = $this->get_weekly_shift_minutes($officeShiftData);
			$workedInfo = $this->get_worked_and_overtime_seconds(
				$employee,
				$selectedMonthYear,
				$officeShiftData
			);

			$salaryInfo = $this->calculate_daily_and_basic_salary(
				$employee,
				$totalDaysInMonth,
				$workingDaysInMonth,
				$shiftInfo,
				$workedInfo
			);

			$presenceInfo = $this->count_presence(
				$employee,
				$monthStartDate,
				$monthEndDate,
				$officeShiftData
			);

			$allowancesInfo = $this->compute_allowances(
				$employee,
				$selectedMonthYear,
				$salaryInfo['basicSalary'],
				$presenceInfo['absenceFactor']
			);

			$statutoryInfo = $this->compute_statutory_deductions(
				$employee,
				$selectedMonthYear,
				$salaryInfo['basicSalary'],

				$presenceInfo['absenceFactor']
			);

			$loanDeductionAmount = $this->compute_loan_deductions($employee);

			$otherPayments = $this->compute_commissions_shares_others(
				$employee,
				$selectedMonthYear,
				$salaryInfo['basicSalary']
			);

			$unpaidLeaveAmount = $this->compute_absent_deduction(
				$salaryInfo['basicSalary'],
				$allowancesInfo['grossAllowanceAmount'],
				$workingDaysInMonth,
				$presenceInfo['paidLeaveDays'],
				$presenceInfo['holidaysCount'],
				$presenceInfo['noOfWorkingDays'],
				$presenceInfo['absentDays'],
				$presenceInfo['presentDays'] ?? 0,
				isset($employee->breakDownTotal) ? (float) $employee->breakDownTotal : null
			);

			$totalEarnings =
				$salaryInfo['basicSalary']
				+ $allowancesInfo['allowanceAmount']
				+ $otherPayments['overtimeAmount']
				+ $otherPayments['commissionsAmount']
				+ $otherPayments['otherPaymentsAmount']
				+ $otherPayments['shareOptionsAmount'];

			$totalDeductions =
				$loanDeductionAmount
				+ $statutoryInfo['statutoryDeductionsAmount'];

			$netSalaryAmount =
				$totalEarnings
				- $totalDeductions
				- $unpaidLeaveAmount;

			$basicSalaryOut = number_format($salaryInfo['basicSalary'], 2);
			$netSalary = number_format($netSalaryAmount, 2);

			// ===== ACTION BUTTONS (NO LAST STATUS BUTTON) =====

			$status = '<span class="label label-danger">'
				. $this->lang->line('xin_payroll_unpaid')
				. '</span>';

			$actionButtons =
				'<button class="btn icon-btn btn-xs btn-outline-secondary"
                data-toggle="modal"
                data-target=".emo_monthly_pay"
                data-employee_id="' . $employee->user_id . '">
                <span class="fa fas fa-money"></span>
            </button>';

			$tableData[] = [
				$actionButtons,
				$nameColumn,
				$basicSalaryOut,
				$netSalary,
				$status
			];
		}

		echo json_encode([
			"draw" => $drawNumber,
			"recordsTotal" => $payslipRecords->num_rows(),
			"recordsFiltered" => $payslipRecords->num_rows(),
			"data" => $tableData
		]);
		exit();
	}
	private function build_action_buttons($employee, $selectedCompanyId, $selectedMonthYear, $userRoleResourceIds): array
	{
		$status = '';
		$paymentActionHtml = '';
		$deleteActionHtml = '';
		$viewActionHtml = '';

		$paymentModalClass = ($employee->wages_type == 1) ? 'emo_monthly_pay' : 'emo_hourly_pay';
		$viewModalClass = ($employee->wages_type == 1) ? 'payroll_template_modal' : 'hourlywages_template_modal';


		// non-half-monthly
		$paymentCheck = $this->Payroll_model->read_make_payment_payslip_check($employee->user_id, $this->input->get("month_year"));
		if ($paymentCheck->num_rows() > 0) {
			$makePayment = $this->Payroll_model->read_make_payment_payslip($employee->user_id, $this->input->get("month_year"));
			$viewUrl = site_url() . 'admin/payroll/payslip/id/' . $makePayment[0]->payslip_key;
			$status = '<span class="label label-success">' . $this->lang->line('xin_payroll_paid') . '</span>';
			$paymentActionHtml = '<a href="' . $viewUrl . '"><button class="btn icon-btn btn-xs btn-default"><span class="fa fa-arrow-circle-right"></span></button></a>'
				. '<a href="' . site_url() . 'admin/payroll/pdf_create/p/' . $makePayment[0]->payslip_key . '"><button class="btn icon-btn btn-xs btn-default"><span class="fa fa-download"></span></button></a>';
			if (has_access('314')) {
				$deleteActionHtml = '<button class="btn icon-btn btn-xs btn-danger delete" data-record-id="' . $makePayment[0]->payslip_id . '"><span class="fa fa-trash"></span></button>';
			}
		} else {
			$status = '<span class="label label-danger">' . $this->lang->line('xin_payroll_unpaid') . '</span>';
			$paymentActionHtml = '<button class="btn icon-btn btn-xs btn-outline-secondary" data-toggle="modal" data-target=".' . $paymentModalClass . '" data-employee_id="' . $employee->user_id . '"><span class="fa fas fa-money"></span></button>';
		}
		$viewActionHtml = '<button class="btn icon-btn btn-xs btn-outline-secondary" data-toggle="modal" data-target=".' . $viewModalClass . '" data-employee_id="' . $employee->user_id . '"><span class="fa fa-eye"></span></button>';


		$actionButtons = $paymentActionHtml . ' ' . $deleteActionHtml;
		return ['actionButtons' => $actionButtons, 'status' => $status];
	}
	public function get_payslip_data1()
	{
		$this->output->set_content_type('application/json');

		$session = $this->session->userdata('username');
		if (empty($session)) {
			echo json_encode(['error' => 'Session expired']);
			return;
		}

		$employee_id = $this->input->get('employee_id', true);
		$month_year = $this->input->get('month_year', true); // e.g. "02-2026"
		if (empty($employee_id) || empty($month_year)) {
			echo json_encode(['error' => 'Missing parameters']);
			return;
		}

		// load employee
		$empRows = $this->Xin_model->read_user_info($employee_id);
		if (!$empRows) {
			echo json_encode(['error' => 'Employee not found']);
			return;
		}
		$employee = $empRows[0];

		// system settings
		$systemSettings = $this->Xin_model->read_setting_info(1);

		// Month period / shift / holidays / leaves
		$period = $this->make_month_period($month_year);
		$monthStart = $period['start'];
		$monthEnd = $period['end'];

		$officeShift = $this->Timesheet_model->read_office_shift_information($employee->office_shift_id);
		if (!$officeShift) {
			echo json_encode(['error' => 'Office shift not defined for employee']);
			return;
		}
		$officeShiftData = $officeShift[0];

		$holidays = $this->get_holidays_for_period($employee->company_id, $monthStart, $monthEnd);
		$paidLeaves = $this->get_leaves_for_period($employee->user_id, $month_year, 'paid', $officeShiftData, $holidays);
		$unpaidLeaves = $this->get_leaves_for_period($employee->user_id, $month_year, 'unpaid', $officeShiftData, $holidays);

		// worked & overtime seconds and shift info
		$workedInfo = $this->get_worked_and_overtime_seconds($employee, $month_year, $officeShiftData);
		$shiftInfo = $this->get_weekly_shift_minutes($officeShiftData);

		// days / working days
		$totalDays = (int) $monthStart->format('t');
		$workingDays = $this->count_working_days($monthStart, $monthEnd, $officeShiftData, $holidays);

		// salary info 
		$salaryInfo = $this->calculate_daily_and_basic_salary(
			$employee,
			$systemSettings,
			$totalDays,
			$workingDays,
			$shiftInfo,
			$workedInfo
		);

		// presence info
		$presenceInfo = $this->count_presence($employee, $monthStart, $monthEnd, $officeShiftData);

		// --- Allowances (per-item list & total) - use same logic as compute_allowances to be consistent ---
		$allowances = [];
		$totalAllowances = 0.0;
		$salaryAllowances = $this->Employees_model->getEmployeeMonthlyAllowance($employee->user_id, $month_year);
		if ($salaryAllowances) {
			foreach ($salaryAllowances as $sa) {
				if ($sa->is_fixed == 1) {
					$calAllowance = $sa->allowance_amount;
				} else {
					$calAllowance = ($salaryInfo['basicSalary'] * $sa->allowance_amount) / 100.0;
				}

				// half-month logic kept consistent (even if you're removing half-months elsewhere, keep parity)
				if (isset($systemSettings[0]) && $systemSettings[0]->is_half_monthly == 1) {
					$eAllowance = ($systemSettings[0]->half_deduct_month == 2) ? ($calAllowance / 2.0) : $calAllowance;
				} else {
					$eAllowance = $calAllowance;
				}

				if (isset($sa->deduct_allowance) && (int) $sa->deduct_allowance === 1 && $presenceInfo['absenceFactor'] > 0) {
					$eAllowance = $eAllowance * (1.0 - $presenceInfo['absenceFactor']);
				}

				$allowances[] = [
					'id' => $sa->allowance_id,
					'title' => $sa->allowance_title ?? $sa->title ?? 'Allowance',
					'is_fixed' => (int) $sa->is_fixed,
					'amount' => round($eAllowance, 2),
				];
				$totalAllowances += $eAllowance;
			}
		}

		// --- Statutory deductions (per-item & total) ---
		$statutories = [];
		$statutoryTotal = 0.0;
		$statutoryRows = $this->Employees_model->set_employee_statutory_deductions($employee->user_id);
		if (!is_null($statutoryRows)) {
			foreach ($statutoryRows->result() as $sd) {
				if ($sd->is_fixed == 1) {
					$stAmount = $sd->deduction_amount;
				} else {
					$stAmount = ($salaryInfo['basicSalary'] * $sd->deduction_amount) / 100.0;
				}

				if ($sd->statutory_options == 5 || $sd->statutory_options == 6 || $sd->statutory_options == 7) {
					$stAmount = ($salaryInfo['basicSalary'] * $sd->deduction_amount) / 100.0;
				} elseif ($sd->statutory_options == 8) {
					$stAmount = $sd->deduction_amount;
				}

				if (isset($systemSettings[0]) && $systemSettings[0]->is_half_monthly == 1) {
					$singleSd = ($systemSettings[0]->half_deduct_month == 2) ? ($stAmount / 2.0) : $stAmount;
				} else {
					$singleSd = $stAmount;
				}

				if (isset($sd->decrease_deduction) && (int) $sd->decrease_deduction === 1 && $presenceInfo['absenceFactor'] > 0) {
					$singleSd = $singleSd * (1.0 - $presenceInfo['absenceFactor']);
				}

				$statutories[] = [
					'id' => $sd->statutory_deductions_id,
					'title' => $sd->deduction_title ?? $sd->title ?? 'Statutory',
					'amount' => round($singleSd, 2)
				];
				$statutoryTotal += $singleSd;
			}
		}

		// --- Loans (per-item & total) ---
		$loans = [];
		$loanRows = $this->Employees_model->read_salary_loan_deductions($employee->user_id);
		$loanTotal = 0.0;
		if ($loanRows) {
			foreach ($loanRows as $lr) {
				$amount = $lr->loan_deduction_amount;
				if (isset($systemSettings[0]) && $systemSettings[0]->is_half_monthly == 1 && $systemSettings[0]->half_deduct_month == 2) {
					$amount = $amount / 2.0;
				}
				$loans[] = [
					'id' => $lr->loan_deduction_id,
					'title' => $lr->loan_title ?? $lr->title ?? 'Loan',
					'amount' => round($amount, 2)
				];
				$loanTotal += $amount;
			}
		}

		// --- Commissions, Overtime, Other payments, Share options (use same helper for totals & per-item) ---
		$commissions = [];
		$commissionsAmount = 0.0;
		$commissionRows = $this->Employees_model->getEmployeeMonthlyCommission($employee->user_id, $month_year);
		if ($commissionRows) {
			foreach ($commissionRows as $c) {
				$cal = ($c->is_fixed == 1) ? $c->commission_amount : ($salaryInfo['basicSalary'] * $c->commission_amount) / 100.0;
				if (isset($systemSettings[0]) && $systemSettings[0]->is_half_monthly == 1 && $systemSettings[0]->half_deduct_month == 2) {
					$cal = $cal / 2.0;
				}
				$commissions[] = [
					'id' => $c->salary_commissions_id,
					'title' => $c->commission_title ?? $c->title ?? 'Commission',
					'amount' => round($cal, 2)
				];
				$commissionsAmount += $cal;
			}
		}

		// Overtime monthly summary (and individual aggregated row)
		$overtimeList = [];
		$overtimeAmount = 0.0;
		$monthOvertime = $this->Overtime_request_model->getEmployeeMonthOvertime($employee->user_id, $month_year);
		if ($monthOvertime) {
			$otHrs = 0;
			$otMins = 0;
			foreach ($monthOvertime as $ot) {
				$parts = explode(':', $ot->total_hours);
				$otHrs += (int) $parts[0];
				$otMins += (int) $parts[1];
			}
			if ($otMins > 0)
				$otHrs += round($otMins / 60, 2);

			$overtimeRateRow = $this->Employees_model->getEmployeeOvertimeRate($employee->user_id);

			if ($overtimeRateRow)
				$rate = $overtimeRateRow->overtime_pay_rate;
			else {
				$weekHours = 44;
				$rate = round((12 * $employee->basic_salary) / (52 * $weekHours), 2);
				$rate *= 1.5;
			}
			if ($otHrs > 0)
				$overtimeAmount = round($otHrs * $rate, 2);
			if (isset($systemSettings[0]) && $systemSettings[0]->is_half_monthly == 1 && $systemSettings[0]->half_deduct_month == 2)
				$overtimeAmount /= 2.0;

			if ($overtimeAmount > 0) {
				$overtimeList[] = [
					'id' => 0,
					'title' => 'Overtime (' . $otHrs . ' hrs)',
					'amount' => round($overtimeAmount, 2)
				];
			}
		}

		// Other payments
		$otherPayments = [];
		$otherPaymentsAmount = 0.0;
		$otherRows = $this->Employees_model->set_employee_other_payments($employee->user_id);
		if (!is_null($otherRows) && $otherRows->num_rows() > 0) {
			foreach ($otherRows->result() as $op) {
				$am = $op->payments_amount;
				if (isset($systemSettings[0]) && $systemSettings[0]->is_half_monthly == 1 && $systemSettings[0]->half_deduct_month == 2) {
					$am = $am / 2.0;
				}
				$otherPayments[] = [
					'id' => $op->other_payments_id,
					'title' => $op->payments_title ?? 'Other Payment',
					'amount' => round($am, 2)
				];
				$otherPaymentsAmount += $am;
			}
		}

		// Share options
		$shareOptions = [];
		$shareOptionsAmount = 0.0;
		$shareRows = $this->Employees_model->getEmployeeShareOptions($employee->user_id, $month_year);
		if ($shareRows) {
			$eebrAmount = 0;
			$erisAmount = 0;
			foreach ($shareRows as $s) {
				$scheme = $s->so_scheme;
				if ($scheme == 1) {
					$amount = ($s->price_date_of_excercise - $s->excercise_price) * $s->no_of_shares;
					$eebrAmount += $amount;
				} else {
					$taxExemptAmount = ($s->price_date_of_excercise - $s->price_date_of_grant) * $s->no_of_shares;
					$taxNoExemptAmount = ($s->price_date_of_grant - $s->excercise_price) * $s->no_of_shares;
					$erisAmount += ($taxExemptAmount + $taxNoExemptAmount);
				}
			}
			$shareOptionsAmount = round($eebrAmount + $erisAmount, 2);
			if ($shareOptionsAmount > 0) {
				$shareOptions[] = [
					'id' => 0,
					'title' => 'Share Options',
					'amount' => $shareOptionsAmount
				];
			}
		}

		// Contribution funds (MBMF, SINDA, CDAC, ECF)
		$funds = [];
		$fundTotal = 0.0;
		$employeeContrib = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($employee->user_id);
		if ($employeeContrib) {
			$grossS = $salaryInfo['basicSalary'] + $totalAllowances + $commissionsAmount + $overtimeAmount + $otherPaymentsAmount + $shareOptionsAmount;
			$contributionId = $employeeContrib->contribution_id;
			$contributionAmount = $this->Contribution_fund_model->getContributionRate($grossS, $contributionId);
			$funds[] = [
				'id' => $contributionId,
				'title' => $employeeContrib->name ?? 'Self Help Contribution',
				'amount' => round($contributionAmount, 2)
			];
			$fundTotal += $contributionAmount;
		}
		$employeeAdditional = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($employee->user_id);
		if ($employeeAdditional) {
			$grossS = $salaryInfo['basicSalary'] + $totalAllowances + $commissionsAmount + $overtimeAmount + $otherPaymentsAmount + $shareOptionsAmount;
			$contributionId = $employeeAdditional->contribution_id;
			$contributionAmount = $this->Contribution_fund_model->getContributionRate($grossS, $contributionId);
			$funds[] = [
				'id' => $contributionId,
				'title' => $employeeAdditional->name ?? 'Add. Contribution',
				'amount' => round($contributionAmount, 2)
			];
			$fundTotal += $contributionAmount;
		}

		// Extra OT & Paid Leave 
		$extraOTAmount = $this->compute_extra_ot_amount($employee, $monthStart, $monthEnd, $officeShiftData, $salaryInfo, $presenceInfo);
		$paidLeaveAmount = $this->compute_paid_leave_amount($employee, $month_year, $officeShiftData, $salaryInfo);

		// Absent deduction
		$unpaidLeaveAmount = $this->compute_absent_deduction(
			$salaryInfo['basicSalary'],
			// grossAllowanceAmount - find the gross allowance amount that was treated as 'grossAllowanceAmount' in compute_allowances
			// compute_allowances sets 'grossAllowanceAmount' only when sa->id == 2; to remain consistent we will compute it same way:
			(function () use ($salaryAllowances, $salaryInfo) {
				$g = 0.0;
				if ($salaryAllowances) {
					foreach ($salaryAllowances as $sa) {
						if (isset($sa->id) && $sa->id == 2) {
							if ($sa->is_fixed == 1)
								$cal = $sa->allowance_amount;
							else
								$cal = ($salaryInfo['basicSalary'] * $sa->allowance_amount) / 100.0;
							$g = $cal; // last assigned (original code only sets it)
						}
					}
				}
				return $g;
			})(),
			$workingDays,
			$presenceInfo['paidLeaveDays'] ?? 0,
			$presenceInfo['holidaysCount'] ?? 0,
			$presenceInfo['noOfWorkingDays'] ?? $workingDays,
			$presenceInfo['absentDays'] ?? 0,
			$presenceInfo['presentDays'] ?? 0,
			isset($employee->breakDownTotal) ? (float) $employee->breakDownTotal : null
		);

		// Gross & totals (same formula as payslip_list)
		$grossOrdinaryWage = $salaryInfo['basicSalary'] + $totalAllowances + $commissionsAmount + $overtimeAmount + $otherPaymentsAmount + $shareOptionsAmount + $extraOTAmount + $paidLeaveAmount;
		$totalEarnings = $salaryInfo['basicSalary'] + $totalAllowances + $commissionsAmount + $overtimeAmount + $otherPaymentsAmount + $shareOptionsAmount + $extraOTAmount + $paidLeaveAmount;
		$totalDeductions = $loanTotal + $statutoryTotal + $fundTotal;

		// CPF & SHG (reuse helper)
		$cpfAndContribs = $this->compute_cpf_shg_sdl($employee, $salaryInfo['basicSalary'], [
			'grossShgBase' => isset($salaryInfo['basicSalary']) ? ($salaryInfo['basicSalary'] + $totalAllowances) : 0,
			'grossAdditionalWage' => 0,
			'grossOrdinaryWage' => $grossOrdinaryWage
		], $grossOrdinaryWage, [
			'commissionsAmount' => $commissionsAmount,
			'overtimeAmount' => $overtimeAmount,
			'otherPaymentsAmount' => $otherPaymentsAmount,
			'shareOptionsAmount' => $shareOptionsAmount
		]);

		$cpfEmployee = isset($cpfAndContribs['cpfEmployee']) ? (float) $cpfAndContribs['cpfEmployee'] : 0.0;
		$cpfEmployer = isset($cpfAndContribs['cpfEmployer']) ? (float) $cpfAndContribs['cpfEmployer'] : 0.0;
		$shgTotal = isset($cpfAndContribs['shgTotal']) ? (float) $cpfAndContribs['shgTotal'] : 0.0;

		// Final net salary consistent with payslip_list
		$netSalaryAmount = $totalEarnings - $totalDeductions - $unpaidLeaveAmount;
		if ($cpfEmployee)
			$netSalaryAmount -= $cpfEmployee;
		if ($shgTotal)
			$netSalaryAmount -= $shgTotal;
		$netSalaryAmount = round($netSalaryAmount, 2);

		// prepare front-end arrays (combine otherPayments + shareOptions as earlier)
		$combinedOtherPayments = array_merge($otherPayments, $shareOptions);

		$designation = $this->Designation_model->read_designation_information($employee->designation_id);
		$department = $this->Department_model->read_department_information($employee->department_id);
		$bank_account = $this->Employees_model->get_employee_bank_account_last($employee->user_id);

		$employee_details = [
			'name' => $employee->first_name . ' ' . $employee->last_name,
			'employee_id' => $employee->employee_id,
			'department' => $department ? $department[0]->department_name : '--',
			'designation' => $designation ? $designation[0]->designation_name : '--',
			'joining_date' => $this->Xin_model->set_date_format($employee->date_of_joining),
			'bank_name' => $bank_account ? $bank_account[0]->bank_name : '',
			'account_number' => $bank_account ? $bank_account[0]->account_number : ''
		];

		$out = [
			'employee_info' => $employee_details,
			'basicSalary' => round($salaryInfo['basicSalary'], 2),
			'grossSalary' => round($grossOrdinaryWage, 2),
			'netSalary' => round($netSalaryAmount, 2),
			'allowances' => array_values($allowances),
			'statutories' => array_values($statutories),
			'loans' => array_values($loans),
			'commissions' => array_values($commissions),
			'overtime' => array_values($overtimeList),
			'otherPayments' => array_values($combinedOtherPayments),
			'cpf' => ['employee' => round($cpfEmployee, 2), 'employer' => round($cpfEmployer, 2)],
			'funds' => array_values($funds),
			'meta' => [
				'present_days' => $presenceInfo['presentDays'],
				'absent_days' => $presenceInfo['absentDays'],
				'paid_leave_days' => $presenceInfo['paidLeaveDays'],
				'holidays' => $presenceInfo['holidaysCount'],
				'working_days' => $presenceInfo['noOfWorkingDays'],
				'worked_hours' => round($workedInfo['workedSeconds'] / 3600, 2),
				'overtime_hours' => round($workedInfo['overtimeSeconds'] / 3600, 2),
				'unpaid_deduction' => $unpaidLeaveAmount
			]

		];

		echo json_encode($out);
	}
}
