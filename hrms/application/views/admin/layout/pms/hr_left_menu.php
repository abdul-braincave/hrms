<?php
$session = $this->session->userdata('username');
$user_info = $this->Xin_model->read_user_info($session['user_id']);
if ($user_info[0]->is_active != 1) {
	redirect('admin/');
}
$role_user = $this->Xin_model->read_user_role_info($session['user_id']);
if (!is_null($role_user)) {
	$role_resources_ids = explode(',', $role_user[0]->role_resources);
} else {
	$role_resources_ids = explode(',', 0);
}

if (!is_null($role_user)) {
	$user_role_resources = $this->PmUserRole_model->get_user_role_resources($role_user[0]->role_id);
} else {
	$user_role_resources = false;
}

$base_url = str_replace('/hrms', '', base_url());
$system = $this->Xin_model->read_setting_info(1);
$arr_mod = $this->Xin_model->select_module_class($this->router->fetch_class(), $this->router->fetch_method());

$idocuments_expired = 0;
$iimg_documents = 0;
$icompany_license = 0;
$iwarranty_assets = 0;
if ($user_info[0]->user_role_id == 1) {
	$idocuments_expired = $this->Xin_model->count_get_documents_expired_all();
	$iimg_documents = $this->Xin_model->count_get_img_documents_expired_all();
	$icompany_license = $this->Xin_model->iicount_company_license_expired_all();
	$iwarranty_assets = $this->Xin_model->count_warranty_assets_expired_all();
} else {
	$idocuments_expired = $this->Xin_model->count_get_user_documents_expired_all($session['user_id']);
	$iimg_documents = $this->Xin_model->count_get_user_img_documents_expired_all($session['user_id']);
	$icompany_license = $this->Xin_model->count_get_company_license_expired($session['user_id']);
	if (has_access('265')) {
		$iwarranty_assets = $this->Xin_model->count_company_warranty_assets_expired_all($user_info[0]->company_id);
	} else {
		$iwarranty_assets = $this->Xin_model->count_user_warranty_assets_expired_all($session['user_id']);
	}
}
$exp_count = $idocuments_expired + $iimg_documents + $icompany_license + $iwarranty_assets;
// reports to
$reports_to = get_reports_team_data($session['user_id']);
?>

<!--Organization-->
<?php if (has_access('organization')) { ?>
	<li class="<?= $arr_mod['adm_open'] ?? '' ?> sidenav-menu-item">
		<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
			<i class="fa fa-building"></i>
			<span class="hide-menu1"><?php echo $this->lang->line('left_organization'); ?></span>
		</a>
		<ul aria-expanded="false" class="collapse">
			<?php if (has_access('company')) { ?>
				<li class="sidenav-link <?= $arr_mod['com_active'] ?? '' ?>">
					<a href="<?php echo site_url('admin/company') ?>">
						<?php echo $this->lang->line('left_company'); ?>
					</a>
				</li>
			<?php } ?>
			<?php if (has_access('official_documents')) { ?>
				<li class="sidenav-link <?= $arr_mod['official_documents_active'] ?? '' ?>">
					<a href="<?php echo site_url('admin/company/official_documents') ?>">
						<?php echo $this->lang->line('xin_hr_official_documents'); ?>
					</a>
				</li>
			<?php } ?>
			<?php if (has_access('location')) { ?>
				<li class="sidenav-link <?= $arr_mod['loc_active'] ?? '' ?>">
					<a href="<?php echo site_url('admin/location'); ?>">
						<?php echo $this->lang->line('left_location'); ?>
					</a>
				</li>
			<?php } ?>
			<?php if (has_access('department')) { ?>
				<li class="sidenav-link <?= $arr_mod['dep_active'] ?? '' ?>">
					<a href="<?php echo site_url('admin/department'); ?>">
						<?php echo $this->lang->line('left_department'); ?>
					</a>
				</li>
				<?php if ($system[0]->is_active_sub_departments == 'yes') { ?>
					<li class="sidenav-link <?= $arr_mod['sub_departments_active'] ?? '' ?>">
						<a href="<?php echo site_url('admin/department/sub_departments'); ?>">
							<?php echo $this->lang->line('xin_hr_sub_departments'); ?>
						</a>
					</li>
				<?php } ?>
			<?php } ?>
			<?php if (has_access('designation')) { ?>
				<li class="sidenav-link <?= $arr_mod['des_active'] ?? '' ?>">
					<a href="<?php echo site_url('admin/designation'); ?>">
						<?php echo $this->lang->line('left_designation'); ?>
					</a>
				</li>
			<?php } ?>
			<?php if (has_access('announcement')) { ?>
				<li class="sidenav-link <?= $arr_mod['ann_active'] ?? '' ?>">
					<a href="<?php echo site_url('admin/announcement'); ?>">
						<?php echo $this->lang->line('left_announcements'); ?>
					</a>
				</li>
			<?php } ?>
			<?php if (has_access('policy')) { ?>
				<li class="sidenav-link <?= $arr_mod['pol_active'] ?? '' ?>">
					<a href="<?php echo site_url('admin/policy'); ?>">
						<?php echo $this->lang->line('left_policies'); ?>
					</a>
				</li>
			<?php } ?>
			<?php if (has_access('org_chart')) { ?>
				<li class="sidenav-link <?= $arr_mod['org_chart_active'] ?? '' ?>">
					<a href="<?php echo site_url('admin/organization/chart'); ?>">
						<?php echo $this->lang->line('xin_org_chart_lnk'); ?>
					</a>
				</li>
			<?php } ?>
		</ul>
	</li>
<?php } ?>
<!--End Organization-->

<li class="sidenav-menu-item" id="HRMS">
	<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
		<i class="fa fa-home" aria-hidden="true"></i>
		<span class="hide-menu">HRMS</span>
	</a>
	<ul aria-expanded="false" class="collapse">
		<li class="sidenav-menu-item menu-tooltip menu-with-tooltip <?php if (!empty($arr_mod['active'])) {
			echo $arr_mod['active'];
		} ?>">
			<a href="<?php echo site_url('../timecard'); ?>" class="waves-effect waves-dark" aria-expanded="false"
				target="_self">
				<i class="fa fa-calendar" aria-hidden="true"></i>
				<span class="hide-menu1"><?php echo 'Daily Activity'; ?></span>
			</a>
		</li>
		<!--Dashboard-->
		<?php if (has_access('hr_dashboard')) { ?>
			<li class="sidenav-menu-item menu-tooltip menu-with-tooltip <?= $arr_mod['active'] ?? '' ?>">
				<a href="<?php echo site_url('admin/dashboard'); ?>" class="waves-effect waves-dark" aria-expanded="false"
					target="_self">
					<i class="fa fa-home" aria-hidden="true"></i>
					<span class="hide-menu1"><?php echo $this->lang->line('hr_dashboard_title'); ?></span>
				</a>
			</li>
		<?php } ?>

		<!--Staff-->
		<?php if (has_access('103') || has_access('13') || has_access('88') || has_access('92') || has_access('22') || has_access('23') || has_access('422') || has_access('400') || has_access('429')) { ?>
			<li class="<?= $arr_mod['stff_open'] ?? '' ?> sidenav-menu-item">
				<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
					<i class="fa fa-user"></i>
					<span class="hide-menu1"><?php echo $this->lang->line('let_staff'); ?></span>
					<span class="pull-right-container">
						<?php if ($exp_count > 0): ?>
							<span class="label label-danger pull-right"><?php echo $exp_count; ?></span>
						<?php endif; ?>
					</span>
				</a>
				<ul aria-expanded="false" class="collapse">
					<?php if (has_access('422')) { ?>
						<li class="<?= $arr_mod['emp_dashboard_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/employees/staff_dashboard'); ?>">
								<?php echo $this->lang->line('hr_staff_dashboard_title'); ?>
							</a>
						</li>
					<?php } ?>
					<?php if (has_access('13')) { ?>
						<li class="<?= $arr_mod['emp_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/employees'); ?>">
								<?php echo $this->lang->line('dashboard_employees'); ?>
							</a>
						</li>
					<?php } ?>
					<?php if (has_access('429')) { ?>
						<li class="<?= $arr_mod['emp_benefits_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/employeebenefits'); ?>"> Employee Benefits</a>
						</li>
					<?php } ?>
					<?php if (has_access('430')) { ?>
						<li class="<?= $arr_mod['roles_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/roles'); ?>">
								<?php echo $this->lang->line('xin_role_urole'); ?>
							</a>
						</li>
					<?php } ?>
					<?php if (has_access('88')) { ?>
						<li class="<?= $arr_mod['hremp_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/employees/hr'); ?>">
								<?php echo $this->lang->line('left_employees_directory'); ?>
							</a>
						</li>
					<?php } ?>
					<?php if (has_access('23')) { ?>
						<li class="<?= $arr_mod['emp_ex_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/employee_exit'); ?>">
								<?php echo $this->lang->line('left_employees_exit'); ?>
							</a>
						</li>
					<?php } ?>
					<?php if (has_access('400')) { ?>
						<li class="<?= $arr_mod['exp_doc_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/employees/expired_documents'); ?>">
								<?php echo $this->lang->line('xin_e_details_exp_documents'); ?>
								<?php if ($exp_count > 0): ?>
									<span class="label label-danger pull-right"><?php echo $exp_count; ?></span>
								<?php endif; ?>
							</a>
						</li>
					<?php } ?>
					<?php if (has_access('22')) { ?>
						<li class="<?= $arr_mod['emp_ll_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/employees_last_login'); ?>">
								<?php echo $this->lang->line('left_employees_last_login'); ?>
							</a>
						</li>
					<?php } ?>
				</ul>
			</li>
		<?php } ?>
		<!--End Staff-->

		<!--Core HR-->
		<?php if (has_access('12')) { ?>

			<li class="<?= $arr_mod['emp_open'] ?? '' ?> sidenav-menu-item">
				<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
					<i class="fa fa-futbol-o"></i>
					<span class="hide-menu1"><?php echo $this->lang->line('xin_hr'); ?></span>
				</a>
				<ul aria-expanded="false" class="collapse">
					<?php if ($system[0]->module_awards == 'true') { ?>
						<?php if (has_access('14')) { ?>
							<li class="sidenav-link <?= $arr_mod['awar_active'] ?? '' ?>">
								<a href="<?php echo site_url('admin/awards'); ?>">
									<?php echo $this->lang->line('left_awards'); ?>
								</a>
							</li>
						<?php } ?>
					<?php } ?>

					<?php if (has_access('15')) { ?>
						<li class="sidenav-link <?= $arr_mod['tra_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/transfers'); ?>">
								<?php echo $this->lang->line('left_transfers'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if (has_access('16')) { ?>
						<li class="sidenav-link <?= $arr_mod['res_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/resignation'); ?>">
								<?php echo $this->lang->line('left_resignations'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if ($system[0]->module_travel == 'true') { ?>
						<?php if (has_access('17')) { ?>
							<li class="sidenav-link <?= $arr_mod['trav_active'] ?? '' ?>">
								<a href="<?php echo site_url('admin/travel'); ?>">
									<?php echo $this->lang->line('left_travels'); ?>
								</a>
							</li>
						<?php } ?>
					<?php } ?>

					<?php if (has_access('18')) { ?>
						<li class="sidenav-link <?= $arr_mod['pro_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/promotion'); ?>">
								<?php echo $this->lang->line('left_promotions'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if (has_access('19')) { ?>
						<li class="sidenav-link <?= $arr_mod['compl_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/complaints'); ?>">
								<?php echo $this->lang->line('left_complaints'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if (has_access('20')) { ?>
						<li class="sidenav-link <?= $arr_mod['warn_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/warning'); ?>">
								<?php echo $this->lang->line('left_warnings'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if (has_access('21')) { ?>
						<li class="sidenav-link <?= $arr_mod['term_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/termination'); ?>">
								<?php echo $this->lang->line('left_terminations'); ?>
							</a>
						</li>
					<?php } ?>

					<!--HR Calendar-->
					<?php if (has_access('95')) { ?>
						<li class="sidenav-link <?= $arr_mod['calendar_hr_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/calendar/hr'); ?>">
								<span class="hide-menu1"><?php echo $this->lang->line('xin_hr_calendar_title'); ?></span>
							</a>
						</li>
					<?php } ?>

					<!--HR Imports-->
					<?php if (has_access('92')) { ?>
						<li class="sidenav-link <?= $arr_mod['import_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/import'); ?>">
								<span class="hide-menu1"><?php echo $this->lang->line('xin_hr_imports'); ?></span>
							</a>
						</li>
					<?php } ?>
				</ul>
			</li>
		<?php } ?>
		<!--End Core HR-->

		<!--Timesheet-->
		<?php if (has_access('27')) { ?>
			<li class="<?= $arr_mod['attnd_open'] ?? '' ?> sidenav-menu-item">
				<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
					<i class="fa fa-clock-o"></i>
					<span class="hide-menu1"><?php echo $this->lang->line('left_timesheet'); ?></span>
				</a>
				<ul aria-expanded="false" class="collapse">
					<?php if (has_access('423')) { ?>
						<li class="sidenav-link <?= $arr_mod['attendance_dashboard_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/timesheet/attendance_dashboard'); ?>">
								<?php echo $this->lang->line('hr_timesheet_dashboard_title'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if (has_access('27.1')) { ?>
						<li class="sidenav-link <?= $arr_mod['attnd_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/timesheet/attendance_add'); ?>">
								Add Attendance
							</a>
						</li>
					<?php } ?>
					<?php if (has_access('28')) { ?>
						<li class="sidenav-link <?= $arr_mod['attnd_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/timesheet/attendance'); ?>">
								<?php echo $this->lang->line('left_attendance'); ?>
							</a>
						</li>
					<?php } ?>
					<?php if (has_access('10')) { ?>
						<li class="sidenav-link <?= $arr_mod['timesheet_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/timesheet/'); ?>">
								<?php echo $this->lang->line('xin_month_timesheet_title'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if (has_access('261')) { ?>
						<li class="sidenav-link <?= $arr_mod['timecalendar_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/timesheet/timecalendar/'); ?>">
								<?php echo $this->lang->line('xin_attendance_timecalendar'); ?> </a>
						</li>
					<?php } ?>

					<?php if (has_access('29')) { ?>
						<li class="sidenav-link <?= $arr_mod['dtwise_attnd_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/timesheet/date_wise_attendance'); ?>">
								<?php echo $this->lang->line('left_date_wise_attendance'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if (has_access('30')) { ?>
						<li class="sidenav-link <?= $arr_mod['upd_attnd_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/timesheet/update_attendance'); ?>">
								<?php echo $this->lang->line('left_update_attendance'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if (has_access('401')) { ?>
						<li class="<?= $arr_mod['overtime_request_act'] ?? '' ?>">
							<a href="<?php echo site_url('admin/overtime_request'); ?>">
								<?php echo $this->lang->line('xin_overtime_request'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if (has_access('7')) { ?>
						<li class="sidenav-link <?= $arr_mod['offsh_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/timesheet/office_shift'); ?>">
								<?php echo $this->lang->line('left_office_shifts'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if (has_access('8')) { ?>
						<li class="sidenav-link <?= $arr_mod['hol_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/timesheet/holidays'); ?>">
								<?php echo $this->lang->line('xin_manage_holidays'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if (has_access('46') || $reports_to > 0) { ?>
						<li class="sidenav-link <?= $arr_mod['leave_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/timesheet/leave'); ?>">
								<?php echo $this->lang->line('xin_manage_leaves'); ?>
							</a>
						</li>
					<?php } ?>

					<?php if (has_access('31')) { ?>
						<li class="sidenav-link <?= $arr_mod['leave_status_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/reports/employee_leave'); ?>">
								<?php echo $this->lang->line('xin_leave_status'); ?>
							</a>
						</li>
					<?php } ?>
				</ul>
			</li>
		<?php } ?>
		<!--End Timesheet-->

		<!-- Live Location -->
		<?php if (has_access('live_location')) { ?>
			<li class="sidenav-menu-item menu-tooltip menu-with-tooltip">
				<a href="<?php echo $base_url; ?>map" class="waves-effect waves-dark" aria-expanded="false" target="_self">
					<i class="ti-map"></i>
					<span class="hide-menu1">Live Location</span>
				</a>
			</li>
		<?php } ?>
		<!-- End Live Location -->

		<!--Payroll-->
		<?php if (has_access('36') || has_access('37')) { ?>
			<li class="<?= $arr_mod['attnd_open'] ?? '' ?> sidenav-menu-item">
				<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
					<i class="fa fa-calculator"></i>
					<span class="hide-menu1"><?php echo $this->lang->line('left_payroll'); ?></span>
				</a>
				<ul aria-expanded="false" class="collapse">
					<?php if (has_access('36')) { ?>
						<li class="sidenav-link <?= $arr_mod['pay_generate_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/payroll/generate_payslip'); ?>">
								<span class="hide-menu1"><?php echo $this->lang->line('left_payroll'); ?></span>
							</a>
						</li>
					<?php } ?>
					<?php if (has_access('37') || has_access('36.4')) { ?>
						<li class="sidenav-link <?= $arr_mod['pay_his_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/payroll/payment_history'); ?>">
								<?php echo $this->lang->line('xin_payslip_history'); ?>
							</a>
						</li>
					<?php } ?>
					<?php if (has_access('32.2')) { ?>
						<li class="sidenav-link <?= $arr_mod['pay_his_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/payroll/payment_history'); ?>">
								<?php echo $this->lang->line('xin_payslip_history'); ?>
							</a>
						</li>
					<?php } ?>
				</ul>
			</li>

		<?php } ?>
		<!--End Payroll-->

		<!-- E Fillings -->
		<?php if (has_access('t4')) { ?>
			<li class="<?= $arr_mod['efiling_open'] ?? '' ?> sidenav-menu-item">
				<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
					<i class="fa fa-file"></i>
					<span class="hide-menu1">E Filling</span>
				</a>
				<ul aria-expanded="false" class="collapse">
					<li class="<?= $arr_mod['employerdetails_active'] ?? '' ?>">
						<a href="<?php echo site_url('admin/efilings/employerdetails'); ?>">
							E Filling Details
						</a>
					</li>

					<li class="<?= $arr_mod['efiling_pf_active'] ?? '' ?>">
						<a href="<?php echo site_url('admin/efilings/pf'); ?>"> Provident Fund</a>
					</li>
					<li class="<?= $arr_mod['efiling_esic_active'] ?? '' ?>">
						<a href="<?php echo site_url('admin/efilings/esic'); ?>"> ESIC</a>
					</li>
					<li class="<?= $arr_mod['efiling_tds_active'] ?? '' ?>">
						<a href="<?php echo site_url('admin/efilings/tds'); ?>">TDS</a>
					</li>
					<li class="<?= $arr_mod['efiling_pt_active'] ?? '' ?>">
						<a href="<?php echo site_url('admin/efilings/pt'); ?>">Profession Tax</a>
					</li>
					<!-- <li class="">
						<a href="#"> IR8S</a>
					</li>
					<li class="<?= $arr_mod['efiling_iras_submission_active'] ?? '' ?>">
						<a href="<?php echo site_url('admin/efiling/irassubmission'); ?>"> IRAS Submission</a>
					</li> -->
				</ul>
			</li>
		<?php } ?>
		<!-- End E Fillings -->
		<!-- Recruitment -->
		<?php if ($system[0]->module_recruitment == 'true') { ?>
			<?php if (has_access('48') || has_access('49') || has_access('51') || has_access('52')) { ?>
				<li class="<?= $arr_mod['recruit_open'] ?? '' ?> sidenav-menu-item">
					<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
						<i class="fa fa-newspaper-o"></i>
						<span class="hide-menu1"><?php echo $this->lang->line('left_recruitment'); ?></span>
					</a>
					<ul aria-expanded="false" class="collapse">
						<?php if (has_access('49')) { ?>
							<li class="sidenav-link <?= $arr_mod['jb_post_active'] ?? '' ?>">
								<a href="<?php echo site_url('admin/job_post'); ?>">
									<?php echo $this->lang->line('left_job_posts'); ?>
								</a>
							</li>
						<?php } ?>

						<?php if (has_access('51')) { ?>
							<li class="sidenav-link <?= $arr_mod['jb_cand_active'] ?? '' ?>">
								<a href="<?php echo site_url('admin/job_candidates'); ?>">
									<?php echo $this->lang->line('left_job_candidates'); ?>
								</a>
							</li>
						<?php } ?>

						<li class="sidenav-link <?= $arr_mod['jb_emp_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/job_post/employer'); ?>">
								<?php echo $this->lang->line('xin_jobs_employer'); ?>
							</a>
						</li>

						<li class="sidenav-link <?= $arr_mod['jb_pages_active'] ?? '' ?>">
							<a href="<?php echo site_url('admin/job_post/pages'); ?>">
								<?php echo $this->lang->line('xin_jobs_cms_pages'); ?>
							</a>
						</li>
					</ul>
				</li>
			<?php } ?>
		<?php } ?>
		<!-- End Recruitment -->
		<!-- Reports -->
		<?php if (has_access('110') || has_access('111') || has_access('112') || has_access('113') || has_access('114') || has_access('115') || has_access('116') || has_access('117') || has_access('409') || has_access('83') || has_access('84') || has_access('85') || has_access('86')) { ?>
			<li class="sidenav-menu-item menu-tooltip menu-with-tooltip <?= $arr_mod['reports_active'] ?? '' ?>">
				<a href="<?php echo site_url('admin/reports'); ?>" class="waves-effect waves-dark" aria-expanded="false"
					target="_self">
					<i class="fa fa-bar-chart"></i>
					<span class="hide-menu1"><?php echo $this->lang->line('xin_hr_report_title'); ?></span>
				</a>
			</li>
		<?php } ?>
		<!-- End Reports -->

		<!-- Training -->
		<?php if ($system[0]->module_training == 'true') { ?>
			<?php if (has_access('53') || has_access('54') || has_access('55') || has_access('56')) { ?>
				<li class="<?= $arr_mod['training_open'] ?? '' ?> sidenav-menu-item">
					<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
						<i class="fa fa-graduation-cap"></i>
						<span class="hide-menu1"><?php echo $this->lang->line('left_training'); ?></span>
					</a>
					<ul aria-expanded="false" class="collapse">
						<?php if (has_access('54')) { ?>
							<li class="sidenav-link <?= $arr_mod['training_active'] ?? '' ?>">
								<a href="<?php echo site_url('admin/training'); ?>">
									<?php echo $this->lang->line('left_training_list'); ?>
								</a>
							</li>
						<?php } ?>

						<?php if (has_access('55')) { ?>
							<li class="sidenav-link <?= $arr_mod['tr_type_active'] ?? '' ?>">
								<a href="<?php echo site_url('admin/training_type'); ?>">
									<?php echo $this->lang->line('left_training_type'); ?>
								</a>
							</li>
						<?php } ?>

						<?php if (has_access('56')) { ?>
							<li class="sidenav-link <?= $arr_mod['trainers_active'] ?? '' ?>">
								<a href="<?php echo site_url('admin/trainers'); ?>">
									<?php echo $this->lang->line('left_trainers_list'); ?>
								</a>
							</li>
						<?php } ?>
					</ul>
				</li>
			<?php } ?>
		<?php } ?>
		<!-- End Training -->

		<!-- Performance -->
		<?php if ($system[0]->module_performance == 'yes') { ?>
			<?php if (has_access('40') || has_access('41') || has_access('42') || has_access('107') || has_access('108') || has_access('372') || has_access('373')) { ?>
				<li class="<?= $arr_mod['performance_open'] ?? '' ?> sidenav-menu-item">
					<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
						<i class="fa fa-cube"></i>
						<span class="hide-menu1"><?php echo $this->lang->line('left_performance'); ?></span>
					</a>
					<ul aria-expanded="false" class="collapse">
						<?php if (has_access('41')) { ?>
							<li class="sidenav-link <?= $arr_mod['per_indi_active'] ?? '' ?>">
								<a href="<?php echo site_url('admin/performance_indicator'); ?>">
									<?php echo $this->lang->line('left_performance_xindicator'); ?>
								</a>
							</li>
						<?php } ?>

						<?php if (has_access('42')) { ?>
							<li class="sidenav-link <?= $arr_mod['per_app_active'] ?? '' ?>">
								<a href="<?php echo site_url('admin/performance_appraisal'); ?>">
									<?php echo $this->lang->line('left_performance_xappraisal'); ?>
								</a>
							</li>
						<?php } ?>

						<?php if ($system[0]->module_goal_tracking == 'true') { ?>
							<?php if (has_access('107')) { ?>
								<li class="sidenav-link <?= $arr_mod['goal_tracking_active'] ?? '' ?>">
									<a href="<?php echo site_url('admin/goal_tracking'); ?>">
										<?php echo $this->lang->line('xin_hr_goal_tracking'); ?>
									</a>
								</li>
							<?php } ?>

							<?php if (has_access('108')) { ?>
								<li class="sidenav-link <?= $arr_mod['goal_tracking_type_active'] ?? '' ?>">
									<a href="<?php echo site_url('admin/goal_tracking/type'); ?>">
										<?php echo $this->lang->line('xin_hr_goal_tracking_type_se'); ?>
									</a>
								</li>
							<?php } ?>
						<?php } ?>
					</ul>
				</li>
			<?php } ?>
		<?php } ?>
		<!-- End Performance -->

		<!-- Tickets -->
		<?php if ($system[0]->module_inquiry == 'true') { ?>
			<?php if (has_access('43')) { ?>
				<li class="sidenav-menu-item menu-tooltip menu-with-tooltip <?= $arr_mod['ticket_active'] ?? '' ?>">
					<a href="<?php echo site_url('admin/tickets'); ?>" class="waves-effect waves-dark" aria-expanded="false"
						target="_self">
						<i class="fa fa-ticket"></i>
						<span class="hide-menu1"><?php echo $this->lang->line('left_tickets'); ?></span>
					</a>
				</li>
			<?php } ?>
		<?php } ?>
		<!-- End Tickets -->

		<!-- Files -->
		<?php if ($system[0]->module_files == 'true') { ?>
			<?php if (has_access('47')) { ?>
				<li class="sidenav-menu-item menu-tooltip menu-with-tooltip <?= $arr_mod['file_active'] ?? '' ?>">
					<a href="<?php echo site_url('admin/files'); ?>" class="waves-effect waves-dark" aria-expanded="false"
						target="_self">
						<i class="fa fa-file-text-o"></i>
						<span class="hide-menu1"><?php echo $this->lang->line('xin_files_manager'); ?></span>
					</a>
				</li>
			<?php } ?>
		<?php } ?>
		<!-- End Files -->



		<!-- Events -->
		<?php if ($system[0]->module_events == 'true') { ?>
			<?php if (has_access('97') || has_access('98') || has_access('99')) { ?>
				<li class="<?= $arr_mod['hr_events_open'] ?? '' ?> sidenav-menu-item">
					<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
						<i class="fa fa-calendar-plus-o"></i>
						<span class="hide-menu1"><?php echo $this->lang->line('xin_hr_events_meetings'); ?></span>
					</a>
					<ul aria-expanded="false" class="collapse">
						<?php if (has_access('98')) { ?>
							<li class="sidenav-link <?= $arr_mod['hr_events_active'] ?? '' ?>">
								<a href="<?php echo site_url('admin/events'); ?>">
									<?php echo $this->lang->line('xin_hr_events'); ?>
								</a>
							</li>
						<?php } ?>

						<?php if (has_access('99')) { ?>
							<li class="sidenav-link <?= $arr_mod['hr_meetings_active'] ?? '' ?>">
								<a href="<?php echo site_url('admin/meetings'); ?>">
									<?php echo $this->lang->line('xin_hr_meetings'); ?>
								</a>
							</li>
						<?php } ?>
					</ul>
				</li>
			<?php } ?>
		<?php } ?>
		<!-- End Events -->


	</ul>
</li>
<!--projects-->

<li class="sidenav-menu-item ">
	<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
		<i class="fa fa-book" aria-hidden="true"></i>
		<span class="hide-menu">Projects
		</span>
	</a>
	<ul aria-expanded="false" class="collapse">
		<!--home-->
		<li class="sidenav-submenu" id="submenu_home">
			<a class="" href="<?php echo $base_url; ?>project/dashboard">Dashboard
			</a>
		</li>
		<!--home-->
		<?php if (is_object($user_role_resources) && ($user_role_resources->role_projects >= 1)): ?>
			<li class="sidenav-submenu" id="submenu_projects">
				<a class="" href="<?php echo $base_url; ?>projects">
					Projects
				</a>
			</li>
		<?php endif; ?>

		<!--tasks-->
		<?php if (is_object($user_role_resources) && ($user_role_resources->role_tasks >= 1)): ?>
			<li class="sidenav-submenu" id="submenu_tasks">
				<a class="" href="<?php echo $base_url; ?>tasks">Tasks
				</a>
			</li>
		<?php endif; ?>
		<!--tasks-->

	</ul>
</li>
<!--projects-->

<!-- Start Finance-->

<?php if (($system[0]->module_sales == 'yes') && (has_access('3001') || has_access('3101'))) { ?>
	<li class="sidenav-menu-item " id="Sales">
		<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
			<i class="fa fa-usd" aria-hidden="true"></i>
			<span class="hide-menu">Sales
			</span>
		</a>
		<ul aria-expanded="false" class="collapse">
			<!--users-->
			<!-- @if(auth()->user()->role->role_clients >= 1 || auth()->user()->role->role_contacts >= 1) -->
			<?php //if($user_role_resources):
				?>
			<?php //if($user_role_resources->role_clients >= 1 || $user_role_resources->role_contacts >= 1) :
				?>
			<!-- <li class="sidenav-menu-item ">
					<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
				 
						<span class="hide-menu">Customers
						</span>
					</a>
					<ul aria-expanded="false" class="collapse">
						<?php //if($user_role_resources->role_clients >= 1): 
							?>
						<li class="sidenav-submenu " id="submenu_clients">
							<a href="<?php echo $base_url; ?>clients" class="">Clients</a>
						</li>
						<?php //endif; 
							?>
						<?php //if($user_role_resources->role_contacts >= 1): 
							?>
					
						<?php //endif; 
							?>
					</ul>
				</li> -->
			<?php //endif;
				?>
			<?php //endif; 
				?>
			<!--customers-->


			<!--home-->
			<?php if ($system[0]->module_quotation == 'yes') { ?>
				<!-- <li class="sidenav-submenu" id="submenu_quote">
			<a class="" href="<?php echo $base_url; ?>estimates">Quotation
			</a>
		</li> -->
				<li class="sidenav-submenu" id="">
					<a class="" href="<?php echo $base_url; ?>quo">Quotation
					</a>
				</li>
			<?php } ?>
			<!-- <li class="sidenav-submenu">
				<a href="<?php echo $base_url; ?>hrms/admin/Delivery" class=" ">Delivery Order</a>
			</li> -->

			<?php if ($system[0]->module_invoice == 'yes') { ?>
				<li class="sidenav-submenu" id="submenu_Sinvoice">
					<a class="" href="<?php echo $base_url; ?>sale-order">Sale Order

					</a>
				</li>
				<!-- <li class="sidenav-submenu" id="submenu_crdnote">
			<a class="" href="<?php //echo $base_url;
					?>hrms/admin/finance/credit_list">Credit Notes
			</a>
		</li> -->
			<?php } ?>
			<!--home-->
			<?php if ($system[0]->module_invoice == 'yes') { ?>
				<li class="sidenav-submenu" id="submenu_Sinvoice">
					<!-- <a class="" href="<?php echo $base_url; ?>hrms/admin/finance/invoice_list">Invoice -->
					<a class="" href="<?php echo $base_url; ?>invoice">Invoice

					</a>
				</li>
				<!-- <li class="sidenav-submenu" id="submenu_crdnote">
			<a class="" href="<?php //echo $base_url;
					?>hrms/admin/finance/credit_list">Credit Notes
			</a>
		</li> -->
			<?php } ?>



		</ul>
	</li>
<?php } ?>
<!-- End Purchase-->
<!-- Start Purchase-->

<?php if (($system[0]->module_purchase_requistion_request == 'yes') && has_access('8001')) { ?>
	<li class="sidenav-menu-item ">
		<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
			<i class="fa fa-cart-plus" aria-hidden="true"></i>
			<span class="hide-menu">Procurement
			</span>
		</a>
		<ul aria-expanded="false" class="collapse">

			<li class="sidenav-submenu" id="submenu_home">
				<a class="" href="<?php echo $base_url; ?>hrms/admin/purchase/purchase_requistion">Request Purchase
					Requistion
				</a>
			</li>
		</ul>
	</li>
<?php } ?>

<?php $procurement_per = [
	'101',
	'101.1',
	'101.2',
	'101.3',
	'101.4',
	'101.5',
	'101.6',
	'101.7',
	'101.1.1',
	'101.2.1',
	'101.3.1',
	'101.4.1',
	'101.5.1',
	'101.6.1',
	'101.7.1',
	'101.1.2',
	'101.2.2',
	'101.3.2',
	'101.4.2',
	'101.5.2',
	'101.6.2',
	'101.7.2',
	'101.1.3',
	'101.2.3',
	'101.3.3',
	'101.4.3',
	'101.5.3',
	'101.6.3',
	'101.7.3',
];
if (!empty(array_intersect($procurement_per, $role_resources_ids))) {
	?>
	<li class="sidenav-menu-item " id="Procurement">
		<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
			<i class="fa fa-cart-plus" aria-hidden="true"></i>
			<span class="hide-menu">Procurement
			</span>
		</a>
		<ul aria-expanded="false" class="collapse">
			<?php if (!empty(array_intersect(['101.1', '101.1.1', '101.1.2', '101.1.3'], $role_resources_ids))) { ?>
				<li class="sidenav-submenu" id="submenu_supplier">
					<a href="<?php echo base_url('admin/supplier'); ?>">
						<span class="hide-menu">
							<?php echo $this->lang->line('xin_suppliers'); ?>
						</span>
					</a>
				</li>
			<?php }
			if (!empty(array_intersect(['101.2', '101.2.1', '101.2.2', '101.2.3'], $role_resources_ids))) { ?>
				<li class="sidenav-submenu" id="submenu_indent">
					<a href="<?php echo base_url('admin/product/indent?purchase'); ?>">
						<span class="hide-menu">
							Indent
						</span>
					</a>
				</li>
			<?php }
			if (!empty(array_intersect(['101.3', '101.3.1', '101.3.2', '101.3.3'], $role_resources_ids))) { ?>
				<li class="sidenav-submenu" id="submenu_pr">
					<a class="" href="<?php echo $base_url; ?>hrms/admin/purchase/purchase_requistion">
						Purchase Requistion
					</a>
				</li>
			<?php }
			if (!empty(array_intersect(['101.4', '101.4.1', '101.4.2', '101.4.3'], $role_resources_ids))) { ?>
				<li class="sidenav-submenu" id="submenu_rfq">
					<a class="" href="<?php echo $base_url; ?>hrms/admin/purchase/rfq">
						RFQ
					</a>
				</li>
			<?php }
			if (!empty(array_intersect(['101.5', '101.5.1', '101.5.2', '101.5.3'], $role_resources_ids))) { ?>
				<li class="sidenav-submenu" id="submenu_po">
					<a class="" href="<?php echo $base_url; ?>hrms/admin/purchase">
						Purchase Order
					</a>
				</li>
			<?php }
			if (!empty(array_intersect(['101', '101.6', '101.6.1', '101.6.2', '101.6.3'], $role_resources_ids))) { ?>
				<li class="sidenav-submenu" id="submenu_po">
					<a class="" href="<?php echo $base_url; ?>hrms/admin/purchase/grn_view">
						GRN
					</a>
				</li>
			<?php }
			if (!empty(array_intersect(['101.7', '101.7.1', '101.7.2', '101.7.3'], $role_resources_ids))) { ?>
				<li class="sidenav-submenu" id="submenu_po">
					<a class="" href="<?php echo $base_url; ?>expenses">
						Purchase Expense
					</a>
				</li>
			<?php } ?>
		</ul>
	</li>
<?php } ?>
<!-- End Purchase-->
<!--billing-->
<?php if (
	is_object($user_role_resources) &&
	($user_role_resources->role_invoices >= 1 || $user_role_resources->role_payments >= 1 ||
		$user_role_resources->role_estimates >= 1 || $user_role_resources->role_items >= 1 ||
		$user_role_resources->role_expenses >= 1)
): ?>
	<li class="sidenav-menu-item " id="finance">
		<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
			<i class="fa fa-credit-card-alt" aria-hidden="true"></i>
			<span class="hide-menu">Finance
			</span>
		</a>
		<ul aria-expanded="false" class="collapse">
			<?php if (is_object($user_role_resources) && ($user_role_resources->role_invoices >= 1)): ?>
				<li class="sidenav-submenu " id="submenu_invoices">
					<a href="<?php echo $base_url; ?>hrms/admin/payable" class=" ">Payable</a>
				</li>
			<?php endif; ?>


			<?php if (is_object($user_role_resources) && ($user_role_resources->role_payments >= 1)): ?>
				<li class="sidenav-submenu " id="submenu_payments">
					<a href="<?php echo $base_url; ?>hrms/admin/receivable" class=" ">Receivable</a>
				</li>
			<?php endif; ?>

			<!-- <?php //if($user_role_resources->role_estimates >= 1) :
				?>
						<li class="sidenav-submenu " id="submenu_estimates">
							<a href="<?php //echo $base_url;
								?>hrms/admin/claim" class=" ">Claims</a>
						</li>
						<?php //endif;
							?> -->

			<!-- <?php //if($user_role_resources->role_items >= 1) :
				?>
						<li class="sidenav-submenu " id="submenu_products">
							<a href="<?php //echo $base_url;
								?>hrms/admin/ClaimReport" class=" ">GST Report</a>
						</li>
						<?php //endif;
							?> -->


		</ul>
	</li>
<?php endif; ?>
<!--billing-->



<!--Inventory Module-->

<li class="sidenav-menu-item" id="Inventory">
	<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
		<i class="fa fa-archive" aria-hidden="true"></i>
		<span class="hide-menu">Inventory
		</span>
	</a>

	<ul aria-expanded="false" class="collapse">
		<li class="sidenav-submenu" id="prd">
			<a class="waves-effect waves-dark p-r-20" href="<?php echo $base_url; ?>hrms/admin/product"
				aria-expanded="false">Product
			</a>
		</li>
		<li class="sidenav-submenu" id="ware">
			<a class="waves-effect waves-dark p-r-20" href="<?php echo $base_url; ?>hrms/admin/warehouse"
				aria-expanded="false">Warehouse
			</a>
		</li>
		<li class="sidenav-submenu" id="track">
			<a class="waves-effect waves-dark p-r-20" href="<?php echo $base_url; ?>hrms/admin/inventory"
				aria-expanded="false">Inventory Tracking
			</a>
		</li>

	</ul>

</li>
<!-- CRM Module -->
<li class="sidenav-menu-item  menu-tooltip menu-with-tooltip" title="CRM" id="CRM">
	<a class="waves-effect waves-dark p-r-20" href="<?php echo $base_url; ?>clients" aria-expanded="false">
		<i class="fa fa-briefcase" aria-hidden="true"></i>
		<span class="hide-menu">CRM
		</span>
	</a>
</li>
















<?php /*

<!-- CRM Module -->
<li class="sidenav-menu-item  menu-tooltip menu-with-tooltip" title="CRM" id="CRM">
<a class="waves-effect waves-dark p-r-20" href="<?php echo $base_url; ?>hrms/admin/crm" aria-expanded="false">
<i class="fa fa-briefcase" aria-hidden="true"></i>
<span class="hide-menu">
CRM
</span>
</a>
</li>
*/ ?>
<?php /* if (($system[0]->module_purchase == 'yes') && in_array('2801', $role_resources_ids) || in_array('2901', $role_resources_ids)) { ?>
<li class="sidenav-menu-item " id="Procurement">
<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
<i class="fa fa-cart-plus" aria-hidden="true"></i>
<span class="hide-menu">Procurement
</span>
</a>
<ul aria-expanded="false" class="collapse">

<?php if ($system[0]->module_supplier == 'yes') { ?>
<li class="sidenav-submenu" id="submenu_supplier">
<a href="<?php echo base_url('admin/supplier'); ?>">
<span class="hide-menu"><?php echo $this->lang->line('xin_suppliers'); ?></span>
</a>
</li>
<?php } ?>

<!--home-->
<?php if ($system[0]->module_purchase_requistion == 'yes') { ?>
<li class="sidenav-submenu" id="submenu_pr">
<a class="" href="<?php echo $base_url; ?>hrms/admin/purchase/purchase_requistion">Purchase Requistion
</a>
</li>
<?php } ?>

<?php if ($system[0]->module_purchase_requistion_request == 'yes') {
?>
<li class="sidenav-submenu" id="submenu_home">
<a class="" href="<?php echo $base_url; ?>hrms/admin/purchase/viewpurchaserequest">Request Purchase Requistion
</a>
</li>
<?php }
?>

<!--home-->
<?php if ($system[0]->module_purchase_order == 'yes') { ?>
<li class="sidenav-submenu" id="submenu_po">
<a class="" href="<?php echo $base_url; ?>hrms/admin/purchase">Purchase Order
</a>
</li>

<!--GRN Module-->
<li class="sidenav-submenu" id="submenu_po">
<a class="" href="<?php echo $base_url; ?>hrms/admin/purchase/grn_view">GRN
</a>
</li>
<!--GRN Module-->
<!-- Purchase Expense Module-->
<li class="sidenav-submenu" id="submenu_po">
<a class="" href="<?php echo $base_url; ?>expenses"> Purchase Expense
</a>
</li>
<!--Purchase Expense Module-->
<?php } ?>
</ul>
</li>
<?php } */ ?>
