<?php $session = $this->session->userdata('username'); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<div class="row <?php echo $get_animate; ?>">
	<div class="col-md-5">
		<div class="box mb-4">
			<div class="box-header with-border">
				<h3 class="box-title">
					<?php echo $this->lang->line('left_generate_payslip'); ?>
				</h3>
			</div>
			<div class="box-body">
				<div class="row">
					<div class="col-md-12">
						<?php $attributes = array('name' => 'set_salary_details', 'id' => 'set_salary_details', 'class' => 'm-b-1 add form-hrm'); ?>
						<?php $hidden = array('user_id' => $session['user_id']); ?>
						<?php echo form_open('admin/payroll/set_salary_details', $attributes, $hidden); ?>
						<div class="row">
							<?php if (has_access('36.3')) { ?>
								<div class="col-md-4">
									<div class="form-group">
										<label
											for="department"><?php echo $this->lang->line('module_company_title'); ?></label>
										<select class="form-control" name="company" id="aj_company" data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('module_company_title'); ?>"
											required>
											<option value="0"><?php echo $this->lang->line('xin_all_companies'); ?></option>
											<?php foreach ($all_companies as $company) { ?>
												<option value="<?php echo $company->company_id; ?>">
													<?php echo $company->name; ?>
												</option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group" id="employee_ajax">
										<label
											for="department"><?php echo $this->lang->line('dashboard_single_employee'); ?></label>
										<select id="employee_id" name="employee_id" class="form-control"
											data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('xin_choose_an_employee'); ?>">
											<option value="0"><?php echo $this->lang->line('xin_all_employees'); ?></option>
										</select>
									</div>
								</div>
							<?php } else { ?>
								<input type="hidden" name="employee_id" id="employee_id"
									value="<?php echo $session['user_id']; ?>" />
							<?php } ?>
							<div class="col-md-4">
								<div class="form-group">
									<label for="month_year"><?php echo $this->lang->line('xin_select_month'); ?></label>
									<input class="form-control month_year"
										placeholder="<?php echo $this->lang->line('xin_select_month'); ?>" readonly
										id="month_year" name="month_year" type="text"
										value="<?php echo date('m-Y'); ?>">
								</div>
							</div>
						</div>
						<?php
						if (!has_access('36.3')) {
							$colmd = '12';
						} else {
							$colmd = '4';
						}
						?>
						<div class="row">
							<div class="col-md-<?php echo $colmd; ?>">
								<div class="form-group">
									<div class="form-actions">
										<button type="submit" class="btn btn-primary"> <i
												class="fa fa-check-square-o"></i>
											<?php echo $this->lang->line('xin_search'); ?> </button>
									</div>
								</div>
							</div>
						</div>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php if (has_access('314') || has_access('36.3')) { ?>
		<div class="col-md-7">
			<div class="box mb-4">
				<div class="box-header with-border">
					<h3 class="box-title"> <?php echo $this->lang->line('xin_payroll_bulk_payment'); ?> </h3>
				</div>
				<div class="box-body">
					<div class="row">
						<div class="col-md-12">
							<?php $attributes = array('name' => 'bulk_payment', 'id' => 'bulk_payment', 'class' => 'm-b-1 add form-hrm'); ?>
							<?php $hidden = array('user_id' => $session['user_id']); ?>
							<?php echo form_open('admin/payroll/add_pay_to_all', $attributes, $hidden); ?>
							<div class="row">
								<div class="col-md-3">
									<div class="form-group">
										<label for="first_name"><?php echo $this->lang->line('left_company'); ?></label>
										<select class="form-control" name="company_id" id="aj_companyx"
											data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
											<option value="0"><?php echo $this->lang->line('xin_acc_all'); ?></option>
											<?php foreach ($all_companies as $company) { ?>
												<option value="<?php echo $company->company_id; ?>">
													<?php echo $company->name; ?>
												</option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="col-md-3" id="location_ajax">
									<div class="form-group">
										<label for="name"><?php echo $this->lang->line('left_location'); ?></label>
										<select name="location_id" id="aj_location_id" class="form-control"
											data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('left_location'); ?>">
											<option value="0"><?php echo $this->lang->line('xin_acc_all'); ?></option>
										</select>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group" id="department_ajax">
										<label for="department"><?php echo $this->lang->line('left_department'); ?></label>
										<select class="form-control" id="aj_subdepartments" name="department_id"
											data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('left_department'); ?>">
											<option value="0"><?php echo $this->lang->line('xin_acc_all'); ?></option>
										</select>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<label for="month_year"><?php echo $this->lang->line('xin_select_month'); ?></label>
										<input class="form-control month_year"
											placeholder="<?php echo $this->lang->line('xin_select_month'); ?>" readonly
											name="month_year" type="text" value="<?php echo date('m-Y'); ?>"
											id="bmonth_year">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<div class="form-actions">
											<button type="submit" class="btn btn-primary"> <i
													class="fa fa-check-square-o"></i>
												<?php echo $this->lang->line('xin_payroll_bulk_payment'); ?> </button>
										</div>
									</div>
								</div>
							</div>
							<?php echo form_close(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	<?php } ?>
</div>
<div class="box <?php echo $get_animate; ?>">
	<div class="box-header with-border">
		<h3 class="box-title">
			<?php echo $this->lang->line('xin_payment_info_for'); ?>
			<span class="text-danger" id="p_month">
				<?php echo date('Y-m'); ?>
			</span>
		</h3>
		<?php if (has_access('37') || has_access('36.4')) { ?>
			<div class="box-tools pull-right">
				<a href="<?php echo site_url('admin/payroll/payment_history'); ?>">
					<button type="button" class="btn btn-xs btn-primary">
						<span class="fa fa-money"></span>
						<?php echo $this->lang->line('xin_payslip_history'); ?>
					</button>
				</a>
			</div>
		<?php } ?>
	</div>
	<div class="box-body">
		<div class="box-datatable table-responsive">
			<table class="datatables-demo table table-striped table-bordered" id="xin_table">
				<thead>
					<tr>
						<th width="160"><?php echo $this->lang->line('xin_action'); ?></th>
						<th><?php echo $this->lang->line('xin_name'); ?></th>
						<th><?php echo $this->lang->line('xin_salary_title'); ?></th>
						<th><?php echo $this->lang->line('xin_payroll_net_salary'); ?></th>
						<!-- <th>Gov Net Salary</th> -->
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>
<style type="text/css">
	.hide-calendar .ui-datepicker-calendar {
		display: none !important;
	}

	.hide-calendar .ui-priority-secondary {
		display: none !important;
	}
</style>
