<?php $session = $this->session->userdata('username'); ?>
<?php $system = $this->Xin_model->read_setting_info(1); ?>
<?php
$user_info = $this->Xin_model->read_user_info($session['user_id']);
// check
$half_title = '';
if ($system[0]->is_half_monthly == 1) {
	$payment_check1 = $this->Payroll_model->read_make_payment_payslip_half_month_check_first($euser_id, $payment_date);
	$payment_check2 = $this->Payroll_model->read_make_payment_payslip_half_month_check_last($euser_id, $payment_date);
	$payment_check = $this->Payroll_model->read_make_payment_payslip_half_month_check($euser_id, $payment_date);
	if ($payment_check->num_rows() > 1) {
		if ($payment_check2[0]->payslip_key == $this->uri->segment(5)) {
			$half_title = '(' . $this->lang->line('xin_title_second_half') . ')';
		} else if ($payment_check1[0]->payslip_key == $this->uri->segment(5)) {
			$half_title = '(' . $this->lang->line('xin_title_first_half') . ')';
		} else {
			$half_title = '';
		}
	} else {
		$half_title = '(' . $this->lang->line('xin_title_first_half') . ')';
	}
} else {
	$half_title = '';
}
?>
<?php
if (has_access('404') || has_access('405')) {
	$cmdp_1st = 'col-md-9';
	$cmdp_2nd = 'col-md-3';
} else {
	$cmdp_1st = 'col-md-12';
	$cmdp_2nd = '';
}
// echo date('Y-m',strtotime('01-'.$payment_date));exit;
?>

<div class="row">
	<div class="<?php echo $cmdp_1st; ?>">
		<div class="box mb-4">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo $half_title . ' - ' . $this->lang->line('xin_payslip'); ?> -
					</strong><?php echo date("F, Y", strtotime(date('Y-m', strtotime('01-' . $payment_date)))); ?></h3>
				<div class="box-tools pull-right"> <a
						href="<?php echo site_url(); ?>admin/payroll/pdf_create/p/<?php echo $payslip_key; ?>/"
						class="btn btn-social-icon mb-1 btn-outline-github" data-toggle="tooltip" data-placement="top"
						title="" data-original-title="<?php echo $this->lang->line('xin_payroll_download_payslip'); ?>">
						<svg width="32px" height="32px" viewBox="-4 0 40 40" fill="none"
							xmlns="http://www.w3.org/2000/svg">
							<path
								d="M25.6686 26.0962C25.1812 26.2401 24.4656 26.2563 23.6984 26.145C22.875 26.0256 22.0351 25.7739 21.2096 25.403C22.6817 25.1888 23.8237 25.2548 24.8005 25.6009C25.0319 25.6829 25.412 25.9021 25.6686 26.0962ZM17.4552 24.7459C17.3953 24.7622 17.3363 24.7776 17.2776 24.7939C16.8815 24.9017 16.4961 25.0069 16.1247 25.1005L15.6239 25.2275C14.6165 25.4824 13.5865 25.7428 12.5692 26.0529C12.9558 25.1206 13.315 24.178 13.6667 23.2564C13.9271 22.5742 14.193 21.8773 14.468 21.1894C14.6075 21.4198 14.7531 21.6503 14.9046 21.8814C15.5948 22.9326 16.4624 23.9045 17.4552 24.7459ZM14.8927 14.2326C14.958 15.383 14.7098 16.4897 14.3457 17.5514C13.8972 16.2386 13.6882 14.7889 14.2489 13.6185C14.3927 13.3185 14.5105 13.1581 14.5869 13.0744C14.7049 13.2566 14.8601 13.6642 14.8927 14.2326ZM9.63347 28.8054C9.38148 29.2562 9.12426 29.6782 8.86063 30.0767C8.22442 31.0355 7.18393 32.0621 6.64941 32.0621C6.59681 32.0621 6.53316 32.0536 6.44015 31.9554C6.38028 31.8926 6.37069 31.8476 6.37359 31.7862C6.39161 31.4337 6.85867 30.8059 7.53527 30.2238C8.14939 29.6957 8.84352 29.2262 9.63347 28.8054ZM27.3706 26.1461C27.2889 24.9719 25.3123 24.2186 25.2928 24.2116C24.5287 23.9407 23.6986 23.8091 22.7552 23.8091C21.7453 23.8091 20.6565 23.9552 19.2582 24.2819C18.014 23.3999 16.9392 22.2957 16.1362 21.0733C15.7816 20.5332 15.4628 19.9941 15.1849 19.4675C15.8633 17.8454 16.4742 16.1013 16.3632 14.1479C16.2737 12.5816 15.5674 11.5295 14.6069 11.5295C13.948 11.5295 13.3807 12.0175 12.9194 12.9813C12.0965 14.6987 12.3128 16.8962 13.562 19.5184C13.1121 20.5751 12.6941 21.6706 12.2895 22.7311C11.7861 24.0498 11.2674 25.4103 10.6828 26.7045C9.04334 27.3532 7.69648 28.1399 6.57402 29.1057C5.8387 29.7373 4.95223 30.7028 4.90163 31.7107C4.87693 32.1854 5.03969 32.6207 5.37044 32.9695C5.72183 33.3398 6.16329 33.5348 6.6487 33.5354C8.25189 33.5354 9.79489 31.3327 10.0876 30.8909C10.6767 30.0029 11.2281 29.0124 11.7684 27.8699C13.1292 27.3781 14.5794 27.011 15.985 26.6562L16.4884 26.5283C16.8668 26.4321 17.2601 26.3257 17.6635 26.2153C18.0904 26.0999 18.5296 25.9802 18.976 25.8665C20.4193 26.7844 21.9714 27.3831 23.4851 27.6028C24.7601 27.7883 25.8924 27.6807 26.6589 27.2811C27.3486 26.9219 27.3866 26.3676 27.3706 26.1461ZM30.4755 36.2428C30.4755 38.3932 28.5802 38.5258 28.1978 38.5301H3.74486C1.60224 38.5301 1.47322 36.6218 1.46913 36.2428L1.46884 3.75642C1.46884 1.6039 3.36763 1.4734 3.74457 1.46908H20.263L20.2718 1.4778V7.92396C20.2718 9.21763 21.0539 11.6669 24.0158 11.6669H30.4203L30.4753 11.7218L30.4755 36.2428ZM28.9572 10.1976H24.0169C21.8749 10.1976 21.7453 8.29969 21.7424 7.92417V2.95307L28.9572 10.1976ZM31.9447 36.2428V11.1157L21.7424 0.871022V0.823357H21.6936L20.8742 0H3.74491C2.44954 0 0 0.785336 0 3.75711V36.2435C0 37.5427 0.782956 40 3.74491 40H28.2001C29.4952 39.9997 31.9447 39.2143 31.9447 36.2428Z"
								fill="#000000ff" />
						</svg>
					</a>
				</div>
			</div>
			<div class="box-body">
				<div class="table-responsive" data-pattern="priority-columns">
					<table class="datatables-demo table table-striped table-bordered dataTable no-footer">
						<tbody>
							<tr>
								<td><strong
										class="help-split"><?php echo $this->lang->line('dashboard_employee_id'); ?>:
									</strong>#<?php echo $employee_id; ?></td>
								<td><strong class="help-split"><?php echo $this->lang->line('xin_employee_name'); ?>:
									</strong><?php echo $first_name . ' ' . $last_name; ?></td>
								<td><strong class="help-split"><?php echo $this->lang->line('xin_payslip_number'); ?>:
									</strong><?php echo $make_payment_id; ?></td>
							</tr>
							<tr>
								<td><strong class="help-split"><?php echo $this->lang->line('xin_phone'); ?>:
									</strong><?php echo $contact_no; ?></td>
								<td><strong class="help-split"><?php echo $this->lang->line('xin_joining_date'); ?>:
									</strong><?php echo $this->Xin_model->set_date_format($date_of_joining); ?></td>
							</tr>
							<tr>
								<td><strong class="help-split"><?php echo $this->lang->line('left_department'); ?>:
									</strong><?php echo $department_name; ?></td>
								<td><strong class="help-split"><?php echo $this->lang->line('left_designation'); ?>:
									</strong><?php echo $designation_name; ?></td>
								<td><strong class="help-split">&nbsp;</strong></td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<?php if (has_access('404') || has_access('405')) { ?>
		<div class="<?php echo $cmdp_2nd; ?>">
			<div class="box">
				<div class="box-body">
					<div class="form-group">

						<?php $attributes2 = array('name' => 'update_status', 'id' => 'update_status', 'autocomplete' => 'off'); ?>
						<?php $hidden2 = array('user_id' => $session['user_id']); ?>
						<?php echo form_open('admin/payroll/update_payroll_status', $attributes2, $hidden2); ?>
						<?php
						$data2 = array(
							'name' => 'payroll_id',
							'id' => 'payroll_id',
							'type' => 'hidden',
							'value' => $this->uri->segment(5),
							'class' => 'form-control',
						);

						echo form_input($data2);
						?>

						<label for="status"><?php echo $this->lang->line('dashboard_xin_status'); ?></label>
						<?php if ($user_info[0]->user_role_id == 1) { ?>
							<select class="form-control" name="status" data-plugin="select_hrm"
								data-placeholder="<?php echo $this->lang->line('dashboard_xin_status'); ?>">

								<option value=""><?php echo $this->lang->line('dashboard_xin_status'); ?></option>
								<option value="0" <?php if ($approval_status == '0'): ?> selected <?php endif; ?>>
									<?php echo $this->lang->line('xin_not_approve_payroll_title'); ?>
								</option>
								<option value="1" <?php if ($approval_status == '1'): ?> selected <?php endif; ?>>
									<?php echo $this->lang->line('xin_role_first_level_approval'); ?>
								</option>
								<option value="2" <?php if ($approval_status == '2'): ?> selected <?php endif; ?>>
									<?php echo $this->lang->line('xin_second_level_payroll_approver_title'); ?>
								</option>

							</select>
						<?php } else if (has_access('404')) { ?>

								<select class="form-control" name="status" data-plugin="select_hrm"
									data-placeholder="<?php echo $this->lang->line('dashboard_xin_status'); ?>">
									<option value=""><?php echo $this->lang->line('dashboard_xin_status'); ?></option>
									<option value="1" <?php if ($approval_status == '1'): ?> selected <?php endif; ?>>
									<?php echo $this->lang->line('xin_role_first_level_approval'); ?>
									</option>
								</select>
						<?php } else if (has_access(('405'))) { ?>

									<select class="form-control" name="status" data-plugin="select_hrm"
										data-placeholder="<?php echo $this->lang->line('dashboard_xin_status'); ?>">
										<option value=""><?php echo $this->lang->line('dashboard_xin_status'); ?></option>
										<option value="2" <?php if ($approval_status == '2'): ?> selected <?php endif; ?>>
									<?php echo $this->lang->line('xin_second_level_payroll_approver_title'); ?>
										</option>
									</select>
						<?php } ?>
					</div>
					<div class="form-actions box-footer">
						<button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
							<?php echo $this->lang->line('xin_save'); ?> </button>
					</div>
					<?php echo form_close(); ?>
				</div>
			</div>
		</div>
	<?php }
	?>
</div>
<?php $user_id = $employee_id; ?>
<div class="row m-b-1">
	<div class="col-md-6">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title"> <?php echo $this->lang->line('xin_payment_details'); ?> </h3>
			</div>
			<div class="box-body">
				<div id="accordion">
					<div class="card hrsale-payslip mb-2">
						<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse"
								href="#basic_salary" aria-expanded="false">
								<strong><?php echo $this->lang->line('xin_payroll_basic_salary'); ?></strong> </a>
						</div>
						<div id="basic_salary" class="collapse" data-parent="#accordion">
							<div class="box-body">
								<div class="table-responsive" data-pattern="priority-columns">
									<table
										class="datatables-demo table table-striped table-bordered dataTable no-footer">
										<tbody>
											<tr>
												<td><strong><?php echo $this->lang->line('xin_payroll_basic_salary'); ?>:</strong>
													<span
														class="pull-right"><?php echo $this->Xin_model->currency_sign($basic_salary); ?></span>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
					<?php $count_allowances = $this->Employees_model->count_employee_allowances_payslip($make_payment_id); ?>
					<?php $allowances = $this->Employees_model->set_employee_allowances_payslip($make_payment_id); ?>
					<?php if ($count_allowances > 0): ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse"
									href="#set_allowances" aria-expanded="false">
									<strong><?php echo $this->lang->line('xin_employee_set_allowances'); ?></strong> </a>
							</div>
							<div id="set_allowances" class="collapse" data-parent="#accordion">
								<div class="box-body">
									<div class="table-responsive" data-pattern="priority-columns">
										<table
											class="datatables-demo table table-striped table-bordered dataTable no-footer">
											<tbody>
												<?php $allowance_amount = 0;
												foreach ($allowances->result() as $sl_allowances) { ?>
													<?php $allowance_amount += $sl_allowances->allowance_amount; ?>
													<tr>
														<td><strong><?php echo $sl_allowances->allowance_title; ?>:</strong>
															<span
																class="pull-right"><?php echo $this->Xin_model->currency_sign($sl_allowances->allowance_amount); ?></span>
														</td>
													</tr>
												<?php } ?>
												<tr>
													<td><strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
														<span
															class="pull-right"><?php echo $this->Xin_model->currency_sign($allowance_amount); ?></span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php endif; ?>
					<?php $count_commissions = $this->Employees_model->count_employee_commissions_payslip($make_payment_id); ?>
					<?php $commissions = $this->Employees_model->set_employee_commissions_payslip($make_payment_id); ?>
					<?php if ($count_commissions > 0): ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse"
									href="#set_commissions" aria-expanded="false">
									<strong><?php echo $this->lang->line('xin_hr_commissions'); ?></strong> </a> </div>
							<div id="set_commissions" class="collapse" data-parent="#accordion">
								<div class="box-body">
									<div class="table-responsive" data-pattern="priority-columns">
										<table
											class="datatables-demo table table-striped table-bordered dataTable no-footer">
											<tbody>
												<?php $commissions_amount = 0;
												foreach ($commissions->result() as $sl_commissions) { ?>
													<?php $commissions_amount += $sl_commissions->commission_amount; ?>
													<?php
													$commissions_title = $this->PaymentDeduction_Model->get_commissions_title($sl_commissions->commission_id);
													?>
													<td>
														<!-- <strong><?php echo $sl_commissions->commission_title; ?>:</strong> -->
														<?php echo $commissions_title[0]->payment_deduction_name; ?>
														<span
															class="pull-right"><?php echo $this->Xin_model->currency_sign($sl_commissions->commission_amount); ?></span>
													</td>
													</tr>
												<?php } ?>
												<tr>
													<td><strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
														<span
															class="pull-right"><?php echo $this->Xin_model->currency_sign($commissions_amount); ?></span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php else: ?>
						<?php $commissions_amount = 0; ?>
					<?php endif; ?>
					<?php $count_loan = $this->Employees_model->count_employee_deductions_payslip($make_payment_id); ?>
					<?php $loan = $this->Employees_model->set_employee_deductions_payslip($make_payment_id); ?>
					<?php if ($count_loan > 0): ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse"
									href="#set_loan_deductions" aria-expanded="false">
									<strong><?php echo $this->lang->line('xin_employee_set_loan_deductions'); ?></strong>
								</a> </div>
							<div id="set_loan_deductions" class="collapse" data-parent="#accordion">
								<div class="box-body">
									<div class="table-responsive" data-pattern="priority-columns">
										<table
											class="datatables-demo table table-striped table-bordered dataTable no-footer">
											<tbody>
												<?php $loan_de_amount = 0;
												foreach ($loan->result() as $r_loan) { ?>
													<?php $loan_de_amount += $r_loan->loan_amount; ?>
													<tr>
														<td><strong><?php echo $r_loan->loan_title; ?>:</strong> <span
																class="pull-right"><?php echo $this->Xin_model->currency_sign($r_loan->loan_amount); ?></span>
														</td>
													</tr>
												<?php } ?>
												<tr>
													<td><strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
														<span
															class="pull-right"><?php echo $this->Xin_model->currency_sign($loan_de_amount); ?></span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php else: ?>
						<?php $loan_de_amount = 0; ?>
					<?php endif; ?>
					<?php $count_statutory_deductions = $this->Employees_model->count_employee_statutory_deductions_payslip($make_payment_id); ?>
					<?php $statutory_deductions = $this->Employees_model->set_employee_statutory_deductions_payslip($make_payment_id); ?>
					<?php if ($count_statutory_deductions > 0): ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse"
									href="#set_statutory_deductions" aria-expanded="false">
									<strong><?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?></strong>
								</a> </div>
							<div id="set_statutory_deductions" class="collapse" data-parent="#accordion">
								<div class="box-body">
									<div class="table-responsive" data-pattern="priority-columns">
										<table
											class="datatables-demo table table-striped table-bordered dataTable no-footer">
											<tbody>
												<?php $statutory_deductions_amount = 0;
												foreach ($statutory_deductions->result() as $sl_statutory_deductions) { ?>
													<?php
													// if ($system[0]->statutory_fixed != 'yes'):
													// 	$sta_salary = $basic_salary;
													// 	$st_amount = $sta_salary / 100 * $sl_statutory_deductions->deduction_amount;
													// 	$statutory_deductions_amount += $st_amount;
													// 	$single_sd = $st_amount;
													// else:
													$statutory_deductions_amount += $sl_statutory_deductions->deduction_amount;
													$single_sd = $sl_statutory_deductions->deduction_amount;
													// endif;
													?>
													<tr>
														<td><strong><?php echo $sl_statutory_deductions->deduction_title; ?>
																:</strong> <span
																class="pull-right"><?php echo $this->Xin_model->currency_sign($single_sd); ?></span>
														</td>
													</tr>
												<?php } ?>
												<tr>
													<td><strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
														<span
															class="pull-right"><?php echo $this->Xin_model->currency_sign($statutory_deductions_amount); ?></span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php else: ?>
						<?php $statutory_deductions_amount = 0; ?>
					<?php endif; ?>
					<?php $count_other_payments = $this->Employees_model->count_employee_other_payments_payslip($make_payment_id); ?>
					<?php $other_payments = $this->Employees_model->set_employee_other_payments_payslip($make_payment_id); ?>
					<?php if ($count_other_payments > 0): ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse"
									href="#set_other_payments" aria-expanded="false">
									<strong><?php echo $this->lang->line('xin_employee_set_other_payment'); ?></strong> </a>
							</div>
							<div id="set_other_payments" class="collapse" data-parent="#accordion">
								<div class="box-body">
									<div class="table-responsive" data-pattern="priority-columns">
										<table
											class="datatables-demo table table-striped table-bordered dataTable no-footer">
											<tbody>
												<?php $other_payments_amount = 0;
												foreach ($other_payments->result() as $sl_other_payments) { ?>
													<?php $other_payments_amount += $sl_other_payments->payments_amount; ?>
													<tr>
														<td><strong><?php echo $sl_other_payments->payments_title; ?>:</strong>
															<span
																class="pull-right"><?php echo $this->Xin_model->currency_sign($sl_other_payments->payments_amount); ?></span>
														</td>
													</tr>
												<?php } ?>
												<tr>
													<td><strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
														<span
															class="pull-right"><?php echo $this->Xin_model->currency_sign($other_payments_amount); ?></span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php else: ?>
						<?php $other_payments_amount = 0; ?>
					<?php endif; ?>
					<?php $count_overtime = $this->Employees_model->count_employee_overtime_payslip($make_payment_id); ?>
					<?php $overtime = $this->Employees_model->set_employee_overtime_payslip($make_payment_id); ?>
					<?php if ($count_overtime > 0): ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse" href="#overtime"
									aria-expanded="false">
									<strong><?php echo $this->lang->line('dashboard_overtime'); ?></strong> </a> </div>
							<div id="overtime" class="collapse" data-parent="#accordion">
								<div class="box-body">
									<div class="table-responsive">
										<table class="table table-bordered mb-0">
											<thead>
												<tr>
													<th>#</th>
													<!-- <th><?php echo $this->lang->line('xin_employee_overtime_title'); ?></th> -->
													<th><?php echo $this->lang->line('xin_employee_overtime_no_of_days'); ?>
													</th>
													<th><?php echo $this->lang->line('xin_employee_overtime_hour'); ?></th>
													<th><?php echo $this->lang->line('xin_employee_overtime_rate'); ?></th>
												</tr>
											</thead>
											<tbody>
												<?php $i = 1;
												$overtime_amount = 0;
												foreach ($overtime->result() as $r_overtime) { ?>
													<?php
													$overtime_total = $r_overtime->overtime_hours * $r_overtime->overtime_rate;
													$overtime_amount += $overtime_total;
													?>
													<tr>
														<th scope="row"><?php echo $i; ?></th>
														<!-- <td><?php echo $r_overtime->overtime_title; ?></td> -->
														<td><?php echo $r_overtime->overtime_no_of_days; ?></td>
														<td><?php echo $r_overtime->overtime_hours; ?></td>
														<td><?php echo $r_overtime->overtime_rate; ?></td>
													</tr>
													<?php $i++;
												} ?>
											</tbody>
											<tfoot>
												<tr>
													<td colspan="3" align="right">
														<strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
													</td>
													<td><?php echo $this->Xin_model->currency_sign($overtime_amount); ?>
													</td>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php else: ?>
						<?php $overtime_amount = 0; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<?php
	$final_share_price = 0;
	$share_price = $this->Employees_model->get_share_data($make_payment_id);
	foreach ($share_price->result() as $share) {
		$final_share_price += $share->amount;
	}
	?>


	<div class="col-md-6">
		<div class="row">
			<div class="col-md-12">
				<div class="box">
					<div class="box-header with-border">
						<h3 class="box-title"> <?php echo $this->lang->line('xin_payslip_earning'); ?> </h3>
					</div>
					<div class="box-body">
						<div class="table-responsive" data-pattern="priority-columns">
							<table class="datatables-demo table table-striped table-bordered dataTable no-footer">
								<tbody>
									<?php if ($wages_type == 1) { ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_payroll_basic_salary'); ?>:</strong>
												<span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($basic_salary); ?></span>
											</td>
										</tr>
									<?php } else { ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_employee_daily_wages'); ?>:</strong>
												<span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($daily_wages); ?></span>
											</td>
										</tr>
									<?php } ?>
									<?php if ($total_allowances != 0 || $total_allowances != ''): ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_payroll_total_allowance'); ?>:</strong>
												<span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($total_allowances); ?></span>
											</td>
										</tr>
									<?php endif; ?>
									<?php if ($commissions_amount != 0 || $commissions_amount != ''): ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_hr_commissions'); ?>:</strong>
												<span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($commissions_amount); ?></span>
											</td>
										</tr>
									<?php endif; ?>
									<?php if ($total_loan != 0 || $total_loan != ''): ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_payroll_total_loan'); ?>:</strong>
												<span
													class="pull-right"><?php echo $this->Xin_model->currency_sign(number_format($total_loan, 2, '.', ',')); ?></span>
											</td>
										</tr>
									<?php endif; ?>
									<?php if ($total_overtime != 0 || $total_overtime != ''): ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_payroll_total_overtime'); ?>:</strong>
												<span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($total_overtime); ?></span>
											</td>
										</tr>
									<?php endif; ?>
									<?php if ($statutory_deductions_amount != 0 || $statutory_deductions_amount != ''): ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?>:</strong>
												<span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($statutory_deductions_amount); ?></span>
											</td>
										</tr>
									<?php endif; ?>
									<?php if (!empty($final_share_price)): ?>
										<tr>
											<td><strong><?php echo 'Share Option'; ?>:</strong>
												<span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($final_share_price); ?></span>
											</td>
										</tr>
									<?php endif; ?>
									<?php if ($other_payments_amount != 0 || $other_payments_amount != ''): ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_employee_set_other_payment'); ?>:</strong>
												<span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($other_payments_amount); ?></span>
											</td>
										</tr>
										<?php
										$other_payments_amount = $other_payments_amount + $final_share_price;
										?>
									<?php endif; ?>

									<!-- cpf -->
									<?php if (isset($cpf_employee) && isset($cpf_employer)): ?>
										<tr>
											<td><strong>CPF Employer:</strong> <span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($cpf_employer); ?></span>
											</td>
										</tr>
										<tr>
											<td><strong>CPF Employee:</strong> <span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($cpf_employee); ?></span>
											</td>
										</tr>
									<?php endif; ?>

									<!-- Contribution Funds -->
									<?php if (isset($contribution_fund)):
										foreach ($contribution_fund as $cf): ?>
											<tr>
												<td><strong><?php echo $cf['contribution'] ?>:</strong> <span
														class="pull-right"><?php echo $this->Xin_model->currency_sign($cf['contribution_amount']); ?></span>
												</td>
											</tr>
										<?php endforeach;
									endif; ?>

									<!-- Leave Deduction -->
									<?php if (isset($absent_deduction)): ?>
										<tr>
											<td><strong>Leave Deductions:</strong> <span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($absent_deduction); ?></span>
											</td>
										</tr>
									<?php endif; ?>
									<?php if (isset($paid_leave_amount)): ?>
										<tr>
											<td><strong>Paid Leave:</strong> <span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($paid_leave_amount); ?></span>
											</td>
										</tr>
									<?php endif; ?>
									<?php if (isset($extra_hours_amount)): ?>
										<tr>
											<td><strong>Extra Hours:</strong> <span
													class="pull-right"><?php echo $this->Xin_model->currency_sign($extra_hours_amount); ?></span>
											</td>
										</tr>
									<?php endif; ?>
									<?php if ($net_salary != 0 || $net_salary != ''): ?>
										<?php
										if ($wages_type == 1) {
											$bs = $basic_salary;
										} else {
											$bs = $daily_wages;
										}
										// $total_earning = $bs + $total_allowances + $overtime_amount + $commissions_amount + $other_payments_amount;
										$total_earning = $bs + $total_allowances + $total_overtime + $commissions_amount + $other_payments_amount;
										$total_deduction = $loan_de_amount + $statutory_deductions_amount;
										$total_net_salary = $total_earning - $total_deduction;
										// echo $total_overtime;
										//cpf
										if (isset($cpf_employee)) {
											$total_net_salary = $total_net_salary - $cpf_employee;
										}


										//contributions
										if (isset($contribution_fund)) {
											$total_contribution = 0;
											foreach ($contribution_fund as $cf) {
												$total_contribution += $cf['contribution_amount'];
											}
											$total_net_salary = $total_net_salary - $total_contribution;
										}

										//Leave Deduction
										if (isset($absent_deduction)) {
											$total_net_salary = $total_net_salary - $absent_deduction;
										}

										if (isset($paid_leave_amount)) {
											$total_net_salary = $total_net_salary + $paid_leave_amount;
										}
										if (isset($extra_hours_amount)) {
											$total_net_salary = $total_net_salary + $extra_hours_amount;
										}
										?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_paid_amount'); ?>:</strong> <span
													class="pull-right">
													<?php echo $this->Xin_model->currency_sign($total_net_salary); ?></span>
											</td>
										</tr>
									<?php endif; ?>
									<?php /*?><?php if($payment_method):?>
					 <tr>
						 <td><strong><?php echo $this->lang->line('xin_payment_method');?>:</strong>
							 <span class="pull-right"><?php echo $payment_method;?></span>
						 </td>
					 </tr>
					 <?php endif;?>
					 <?php if($net_salary!=0 || $net_salary!=''):?>
					 <tr>
						 <td><strong><?php echo $this->lang->line('xin_payment_comment');?>:</strong>
							 <span class="pull-right"><?php echo $pay_comments;?></span>
						 </td>
					 </tr>
					 <?php endif;?><?php */ ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
	$(document).on('click', '[data-toggle="collapse"]', function (e) {
		e.preventDefault();

		var target = $(this).attr('href');
		var parent = $(this).closest('[id^="accordion"], #accordion');

		// Collapse all inside this accordion
		parent.find('.collapse.show').not(target).slideUp().removeClass('show');

		// Toggle the current one
		$(target).slideToggle().toggleClass('show');
	});
</script>
