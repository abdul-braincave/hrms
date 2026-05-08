<?php
$session = $this->session->userdata('username');
$get_animate = $this->Xin_model->get_content_animate();
$user_info = $this->Xin_model->read_user_info($session['user_id']);

$month_year = $this->input->post('month_year');
$date = strtotime(date('Y-m-d'));

$date = strtotime(date('Y-m-d'));
$month_year = $this->input->post('month_year') ?: date('Y-m');

[$year, $month] = explode('-', $month_year);
$day = date('d', $date);

$employee_id = (int) ($this->input->post('employee_id') ?? 0);
$company_id = (int) ($this->input->post('company_id') ?? 0);
$project_id = (int) ($this->input->post('project_id') ?? 0);


if (has_access('10.2')) {
	if ($employee_id === 0 && $project_id === 0) {
		$xin_employees = $this->Timesheet_model->get_xin_employees();
	} elseif ($employee_id !== 0 && $project_id === 0) {
		$xin_employees = $this->Xin_model->read_user_info($employee_id);
	} else {
		$xin_employees = $this->Timesheet_model
			->get_new_xin_employees($employee_id, $project_id);
	}
	// } elseif (has_access('10.1')) {

	// 	$employee_id = $employee_id ?: $session['user_id'];

	// 	$xin_employees = ($employee_id === 0)
	// 		? $this->Timesheet_model->get_xin_employees()
	// 		: $this->Xin_model->read_user_info($employee_id);
} else {
	$xin_employees = $this->Xin_model->read_user_info($session['user_id']);
}

// total days in month
$daysInMonth = cal_days_in_month(0, $month, $year);
$imonth = date('F', $date);

?>
<?php if (has_access('10.2')) { ?>
	<div class="box mb-4 <?php echo $get_animate; ?>">
		<div class="box-body">
			<?php $attributes = array('name' => 'xin-form', 'id' => 'xin-form', 'autocomplete' => 'off'); ?>
			<?php $hidden = array('_user' => $session['user_id']); ?>
			<?php echo form_open('admin/timesheet/', $attributes, $hidden); ?>
			<div class="row">
				<div class="col-md-3">
					<div class="form-group">
						<label for="month_year">
							<?php echo $this->lang->line('xin_e_details_date'); ?>
						</label>
						<input class="form-control d_month_year" value="<?php echo $month_year ?? date('Y-m'); ?>"
							id="month_year" name="month_year" type="text">
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<label for="aj_company">
							<?php echo $this->lang->line('left_company'); ?>
						</label>
						<select class="form-control" name="company_id" id="aj_company" data-plugin="select_hrm"
							data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
							<option value=""></option>
							<?php foreach ($get_all_companies as $company): ?>
								<option value="<?php echo $company->company_id; ?>" <?php echo (!empty($company_id) && $company->company_id == $company_id) ? 'selected' : ''; ?>>
									<?php echo $company->name; ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group" id="employee_ajax">
						<label for="employee_id"><?php echo $this->lang->line('xin_employee'); ?></label>
						<select name="employee_id" id="employee_id" class="form-control employee-data"
							data-plugin="select_hrm"
							data-placeholder="<?php echo $this->lang->line('xin_choose_an_employee'); ?>">
							<?php if (isset($employee_id)): ?>
								<?php $result = $this->Department_model->ajax_company_employee_info($company_id); ?>
								<option value="0">All</option>
								<?php foreach ($employees as $employee): ?>
									<option value="<?php echo $employee->user_id; ?>" <?php echo (!empty($employee_id) && $employee->user_id == $employee_id) ? 'selected' : ''; ?>>
										<?php echo $employee->first_name . ' ' . $employee->last_name; ?>
									</option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<label for="project_id"><?php echo $this->lang->line('xin_projects'); ?></label>
						<select name="project_id" id="project_id" class="form-control employee-data"
							data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_projects'); ?>">
							<option value="0">All</option>
							<?php foreach ($employees as $employee): ?>
								<option value="<?php echo $employee->user_id; ?>" <?php echo ($employee->user_id == $selected_employee_id) ? 'selected' : ''; ?>>
									<?php echo $employee->first_name . ' ' . $employee->last_name; ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						<label>&nbsp;</label>
						<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => 'btn btn-primary', 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_get'))); ?>
					</div>
				</div>
			</div>
			<?php echo form_close(); ?>
		</div>
	</div>
<?php } ?>
<div class="box <?php echo $get_animate; ?>">
	<div class="box-header with-border">
		<h5>
			<?php echo date('F Y', strtotime($month_year ?? date('Y-m'))); ?>
		</h5>
		<div class="box-tools pull-right"> A: Absent, P: Present, H: Holiday, L: Leave,WO: Weekly Off</div>
	</div>
	<form>
		<button type="submit" class="btn btn-sm btn-primary"
			formaction="<?php echo site_url('admin/timesheet/attendance_pdf'); ?>" formtarget="_blank">
			<i class="fa fa-file-pdf-o"></i> Attendance PDF
		</button>
	</form>
	<div class="box-body">
		<div class="box-datatable table-responsive">
			<table class="datatables-demo table table-striped table-bordered" id="xin_table">
				<thead>
					<tr>
						<th>Employee Name</th>
						<th>Employee Code</th>
						<th>Designation</th>
						<th>Company</th>

						<?php for ($i = 1; $i <= $daysInMonth; $i++): ?>
							<?php $i = str_pad($i, 2, 0, STR_PAD_LEFT);

							$tdate = $year . '-' . $month . '-' . $i;
							//Convert the date string into a unix timestamp.
							$unixTimestamp = strtotime($tdate);
							//Get the day of the week
							$dayOfWeek = date("D", $unixTimestamp);
							?>
							<th>
								<strong>
									<?php echo '<div>' . $i . ' </div><span style="text-decoration:underline;">' . $dayOfWeek . '</span>'; ?>
								</strong>
							</th>
						<?php endfor; ?>
						<th width="100px"><?php echo $this->lang->line('xin_timesheet_workdays'); ?></th>
						<th width="100px"><?php echo 'Total Work'; ?></th>
					</tr>
				</thead>
				<tbody>
					<?php $j = 0;
					foreach ($xin_employees as $r):
						// user full name 
						$full_name = $r->first_name;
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
						$department_designation = $designation_name . ' (' . $department_name . ')';
						$pcount = 0;
						?>
						<tr>
							<td><?php echo $full_name; ?></td>
							<td><?php echo $r->employee_id; ?></td>
							<td><?php echo $department_designation; ?></td>
							<td>
								<?php
								$comp = $this->Company_model->read_company_information($r->company_id);
								echo !empty($comp) ? $comp[0]->name : '--';
								?>
							</td>
							<?php
							$hrs_old_int1 = 0;
							// loop for month work
							for ($i = 1; $i <= $daysInMonth; $i++):

								$i = str_pad($i, 2, 0, STR_PAD_LEFT);
								$attendance_date = $i . '-' . $month . '-' . $year;
								$get_day = strtotime($attendance_date);
								$day = date('l', $get_day);

								$user_id = $r->user_id;

								// office shift
								$office_shift = $this->Timesheet_model->read_office_shift_information($r->office_shift_id);

								// get holiday
								$h_date_chck = $this->Timesheet_model->holiday_date_check($attendance_date);
								$holiday_arr = array();
								$holiday_title = null;
								if ($h_date_chck->num_rows() == 1) {
									$h_date = $this->Timesheet_model->holiday_date($attendance_date);
									$begin = new DateTime($h_date[0]->start_date);
									$end = new DateTime($h_date[0]->end_date);
									$end = $end->modify('+1 day');

									$interval = new DateInterval('P1D');
									$daterange = new DatePeriod($begin, $interval, $end);

									$holiday_title = $h_date[0]->event_name;
									foreach ($daterange as $date) {
										$holiday_arr[] = $date->format("d-m-Y");
									}
								} else {
									$holiday_arr[] = '99-99-99';
								}

								// get leave/employee
								$leave_date_chck = $this->Timesheet_model->leave_date_check($r->user_id, $attendance_date);
								$leave_arr = array();
								$leave_status = null;
								if ($leave_date_chck->num_rows() == 1) {
									$leave_date = $this->Timesheet_model->leave_date($r->user_id, $attendance_date);
									$begin1 = new DateTime($leave_date[0]->from_date);
									$end1 = new DateTime($leave_date[0]->to_date);
									$end1 = $end1->modify('+1 day');

									$interval1 = new DateInterval('P1D');
									$daterange1 = new DatePeriod($begin1, $interval1, $end1);

									$leave_status = true;
									foreach ($daterange1 as $date1) {
										$leave_arr[] = $date1->format("d-m-Y");
									}
								} else {
									$leave_arr[] = '99-99-99';
								}

								// check attendance
								$attendance_status = '';
								$check_in = $this->Timesheet_model->attendance_first_in_check($r->user_id, $attendance_date);
								$check_out = $this->Timesheet_model->attendance_first_out_check($r->user_id, $attendance_date);

								$status = 'A'; // default Absent
								if ($check_in->num_rows() > 0) {

									if ($check_out->num_rows() > 0 && $check_out->row()->clock_in_out == 1) {
										$status = 'SP';
									} else {
										$status = 'P';
									}
								} elseif (in_array($attendance_date, $holiday_arr)) {
									$status = 'Holiday (' . ($holiday_title ?? '') . ')';
								} elseif (in_array($attendance_date, $leave_arr)) {
									$status = 'L';
								} elseif (
									($day === 'Monday' && empty($office_shift[0]->monday_in_time)) ||
									($day === 'Tuesday' && empty($office_shift[0]->tuesday_in_time)) ||
									($day === 'Wednesday' && empty($office_shift[0]->wednesday_in_time)) ||
									($day === 'Thursday' && empty($office_shift[0]->thursday_in_time)) ||
									($day === 'Friday' && empty($office_shift[0]->friday_in_time)) ||
									($day === 'Saturday' && empty($office_shift[0]->saturday_in_time)) ||
									($day === 'Sunday' && empty($office_shift[0]->sunday_in_time))
								) {
									$status = 'WO';
								}

								if ($status === 'P') {
									$pcount++;
								}

								// set to present date
								$iattendance_date = strtotime($attendance_date);
								$icurrent_date = strtotime(date('Y-m-d'));

								if ($iattendance_date > $icurrent_date && !in_array($status, ['Holiday (' . ($holiday_title ?? '') . ')', 'WO', 'SP', 'L', 'P'])) {
									$status = '';
								}

								$idate_of_joining = strtotime($r->date_of_joining);
								if ($idate_of_joining < $iattendance_date) {
									$status = $status;
								} else {
									$status = '';
								}

								//Single Day Total Work
								$total_work = $this->Timesheet_model->get_total_work_for_month($r->user_id, $attendance_date);
								$today_work = 0;
								if (!empty($total_work)) {
									$isPunchAtLast = true;
									foreach ($total_work as $t_work) {
										if (!empty($t_work->total_work)) {
											[$h, $m] = explode(':', $t_work->total_work);
											if ($status == 'P' || $status == 'SP') {
												$today_work = ((int) $h * 3600) + ((int) $m * 60);
											}
										}
									}
								}

								if (($status == 'SP' || $status == 'P') && $today_work == 0 && $iattendance_date != $icurrent_date) { // dd(strtolower($day));
									$office_in = $office_shift[0]->{strtolower($day) . '_in_time'};   // "09:00"
									$office_out = $office_shift[0]->{strtolower($day) . '_out_time'};  // "18:00"
						
									$in_time = strtotime($office_in);
									$out_time = strtotime($office_out);

									$diff_seconds = $out_time - $in_time;
									$hrs_old_int1 += $diff_seconds;
								} else {
									$hrs_old_int1 += $today_work;
								}
								// dd(floor($hrs_old_int1 / 3600));
								?>
								<td><?php echo $status; ?></td>
							<?php endfor; ?>
							<td><?php echo $pcount; ?></td>
							<?php
							$total_hours = floor($hrs_old_int1 / 3600); // 1 hour = 3600 seconds
							$total_minutes = floor(($hrs_old_int1 % 3600) / 60); // remaining minutes
							?>

							<td><?php echo "Total Worked: {$total_hours} Hours {$total_minutes} Minutes"; ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>


<style type="text/css">
	.box-tools {
		margin-right: -5px !important;
	}

	.col-md-8 {
		padding-left: 0px !important;
		padding-right: 0px !important;
	}

	.dataTables_length {
		float: left;
	}

	.dt-buttons {
		position: absolute;
		float: right;
		top: 50px;
		right: 10px;
	}

	.hide-calendar .ui-datepicker-calendar {
		display: none !important;
	}

	.hide-calendar .ui-priority-secondary {
		display: none !important;
	}

	.page-wrapper {
		transition: margin-left 0.3s ease, width 0.3s ease;
	}

	/* .top-bar {
		left: 0 !important;
	}

	@media (max-width: 767px) {
		.page-wrapper {
			width: 100%;
			margin-left: 0px;
		}
	} */
</style>
