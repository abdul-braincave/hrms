<?php
$session = $this->session->userdata('username');
$system = $this->Xin_model->read_setting_info(1);
//$default_currency = $this->Xin_model->read_currency_con_info($system[0]->default_currency_id);

$eid = $this->uri->segment(4);
$eresult = $this->Employees_model->read_employee_information($eid);

$ar_sc = explode('- ', $system[0]->default_currency_symbol);
$sc_show = $ar_sc[1];
$leave_user = $this->Xin_model->read_user_info($eid);
$get_animate = $this->Xin_model->get_content_animate();
$view_companies_ids = explode(',', $view_companies_id);
$user_info = $this->Xin_model->read_user_info($session['user_id']);
$role_resources_ids = $this->Xin_model->user_role_resource();
?>
<style>
	.switch {
		position: relative;
		display: inline-block;
		width: 50px;
		height: 24px;
	}

	.switch input {
		display: none;
	}

	.slider {
		position: absolute;
		cursor: pointer;
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
		background-color: #ccc;
		transition: .4s;
		border-radius: 34px;
	}

	.slider:before {
		position: absolute;
		content: "";
		height: 18px;
		width: 18px;
		left: 3px;
		bottom: 3px;
		background-color: white;
		transition: .4s;
		border-radius: 50%;
	}

	input:checked+.slider {
		background-color: #561c24;
	}

	input:checked+.slider:before {
		transform: translateX(26px);
	}

	.hide-calendar .ui-datepicker-calendar {
		display: none !important;
	}

	.hide-calendar .ui-priority-secondary {
		display: none !important;
	}
</style>

<div class="row">
	<div class="col-md-12">
		<div class="nav-tabs-custom mb-4">
			<ul class="nav nav-tabs">
				<li class="nav-item active"> <a class="nav-link active show" data-toggle="tab"
						href="#xin_general"><?php echo $this->lang->line('xin_general'); ?></a> </li>
				<li class="nav-item"> <a class="nav-link" data-toggle="tab"
						href="#xin_profile_picture"><?php echo $this->lang->line('xin_e_details_profile_picture'); ?></a>
				</li>
				<?php if (in_array('351', $role_resources_ids)) { ?>
					<li class="nav-item">
						<a class="nav-link" data-toggle="tab"
							href="#xin_employee_set_salary"><?php echo $this->lang->line('xin_employee_set_salary'); ?>
						</a>
					</li>
				<?php } ?>
				<li class="nav-item"> 
					<a class="nav-link" data-toggle="tab" href="#xin_leaves">
						<?php echo $this->lang->line('left_leaves'); ?>
					</a> 
				</li>
				<li class="nav-item"> <a class="nav-link" data-toggle="tab"
						href="#xin_core_hr"><?php echo $this->lang->line('xin_hr'); ?></a> </li>
				<li class="nav-item"> <a class="nav-link" data-toggle="tab"
						href="#xin_projects"><?php echo $this->lang->line('xin_hr_m_project_task'); ?></a> </li>
				<li class="nav-item"> <a class="nav-link" data-toggle="tab"
						href="#xin_payslips"><?php echo $this->lang->line('left_payslips'); ?></a> </li>
				<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#xin_claims">Claims</a> </li>
				<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#xin_attendance">Attendance</a> </li>
				<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#xin_role_access">Role Access</a>
				</li>
			</ul>
			<div class="tab-content">
				<div class="tab-pane <?php echo $get_animate; ?> active" id="xin_general">
					<div class="card-body">
						<div class="card overflow-hidden">
							<div class="row no-gutters row-bordered row-border-light">
								<div class="col-md-3 pt-0">
									<div class="list-group list-group-flush account-settings-links"> <a
											class="list-group-item list-group-item-action  nav-tabs-link active"
											data-toggle="list" href="javascript:void(0);" data-profile="1"
											data-profile-block="user_basic_info" aria-expanded="true"
											id="user_profile_1"><?php echo $this->lang->line('xin_e_details_basic'); ?></a>
										<a class="list-group-item list-group-item-action nav-tabs-link"
											data-toggle="list" href="javascript:void(0);" data-profile="2"
											data-profile-block="immigration" aria-expanded="true"
											id="user_profile_2"><?php echo $this->lang->line('xin_employee_immigration'); ?></a>
										<a class="list-group-item list-group-item-action nav-tabs-link"
											data-toggle="list" href="javascript:void(0);" data-profile="3"
											data-profile-block="contacts" aria-expanded="true"
											id="user_profile_3"><?php echo $this->lang->line('xin_employee_emergency_contacts'); ?></a>
										<a class="list-group-item list-group-item-action nav-tabs-link"
											data-toggle="list" href="javascript:void(0);" data-profile="4"
											data-profile-block="social-networking" aria-expanded="true"
											id="user_profile_4"><?php echo $this->lang->line('xin_e_details_social'); ?></a>
										<a class="list-group-item list-group-item-action nav-tabs-link"
											data-toggle="list" href="javascript:void(0);" data-profile="5"
											data-profile-block="documents" aria-expanded="true"
											id="user_profile_5"><?php echo $this->lang->line('xin_e_details_document'); ?></a>
										<a class="list-group-item list-group-item-action nav-tabs-link"
											data-toggle="list" href="javascript:void(0);" data-profile="6"
											data-profile-block="qualification" aria-expanded="true"
											id="user_profile_6"><?php echo $this->lang->line('xin_e_details_qualification'); ?></a>
										<a class="list-group-item list-group-item-action nav-tabs-link"
											data-toggle="list" href="javascript:void(0);" data-profile="7"
											data-profile-block="work-experience" aria-expanded="true"
											id="user_profile_7"><?php echo $this->lang->line('xin_e_details_w_experience'); ?></a>
										<a class="list-group-item list-group-item-action nav-tabs-link"
											data-toggle="list" href="javascript:void(0);" data-profile="8"
											data-profile-block="bank-account" aria-expanded="true"
											id="user_profile_8"><?php echo $this->lang->line('xin_e_details_baccount'); ?></a>
										<a class="list-group-item list-group-item-action nav-tabs-link"
											data-toggle="list" href="javascript:void(0);" data-profile="9"
											data-profile-block="change-password" aria-expanded="true"
											id="user_profile_9"><?php echo $this->lang->line('xin_e_details_cpassword'); ?></a>
										<a class="list-group-item list-group-item-action nav-tabs-link"
											data-toggle="list" href="javascript:void(0);" data-profile="12"
											data-profile-block="security_level" aria-expanded="true"
											id="user_profile_12"><?php echo $this->lang->line('xin_esecurity_level_title'); ?></a>
										<a class="list-group-item list-group-item-action nav-tabs-link"
											data-toggle="list" href="javascript:void(0);" data-profile="13"
											data-profile-block="contract" aria-expanded="true" id="user_profile_13">
											<?php echo $this->lang->line('xin_e_details_contract'); ?> </a>
									</div>
								</div>
								<div class="col-md-9">
									<div class="tab-content">
										<div class="tab-pane active current-tab <?php echo $get_animate; ?>"
											id="user_basic_info">
											<div class="box-header with-border">
												<h3 class="box-title">
													<?php echo $this->lang->line('xin_e_details_basic_info'); ?>
												</h3>
											</div>
											<?php
											$sql = 'SELECT * FROM xin_employees WHERE user_id = ?';
											$binds = array($user_id);
											$query = $this->db->query($sql, $binds);
											$rw_password = $query->result();
											$password = $rw_password[0]->password;
											//password_verify($old_password,$rw_password[0]->password);
											//	$options = array('cost' => 12);
											?>
											<div class="box-body">
												<?php $attributes = array('name' => 'basic_info', 'id' => 'basic_info', 'autocomplete' => 'off'); ?>
												<?php $hidden = array('user_id' => $user_id, 'u_basic_info' => 'UPDATE'); ?>
												<?php echo form_open_multipart('admin/employees/basic_info', $attributes, $hidden); ?>
												<div class="bg-white">
													<div class="row">
														<div class="col-md-4">
															<div class="form-group">
																<label for="employee_id">Unique
																	<?php echo $this->lang->line('dashboard_employee_id'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('dashboard_employee_id'); ?>"
																	name="employee_id" type="text"
																	value="<?php echo $employee_id; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="uidia">UIDIA</label>
																<i class="hrsale-asterisk">*</i>
																<input class="form-control" id="uidia"
																	placeholder="UIDIA Number" name="uidia" type="text"
																	value="<?php echo $uidia; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="pan">PAN ID</label>
																<input class="form-control" id="pan"
																	placeholder="Pan Number" name="pan" type="text"
																	value="<?php echo $pan; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="first_name">Full Name<i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_employee_first_name'); ?>"
																	name="first_name" type="text"
																	value="<?php echo $first_name; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="gender"
																	class="control-label"><?php echo $this->lang->line('xin_employee_gender'); ?></label>
																<select class="form-control" name="gender"
																	data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('xin_employee_gender'); ?>">
																	<option value="Male" <?php if ($gender == 'Male'): ?>
																			selected <?php endif; ?>>Male</option>
																	<option value="Female" <?php if ($gender == 'Female'): ?> selected <?php endif; ?>>Female</option>
																</select>
															</div>
														</div>
														<!-- <div class="col-md-6">
															<div class="form-group">
																<label for="last_name"
																	class="control-label"><?php echo $this->lang->line('xin_employee_last_name'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_employee_last_name'); ?>"
																	name="last_name" type="text"
																	value="<?php echo $last_name; ?>">
															</div>
														</div> -->
													</div>
													<div class="row">
														<div class="col-md-4">
															<div class="form-group">
																<label for="father_name">Father Name</label>
																<input class="form-control" placeholder="Father Name"
																	name="father_name" type="text"
																	value="<?php echo $fathername; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="date_of_birth"><?php echo $this->lang->line('xin_employee_dob'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control date" readonly
																	placeholder="<?php echo $this->lang->line('xin_employee_dob'); ?>"
																	name="date_of_birth" type="text"
																	value="<?php echo date('d-m-Y', strtotime($date_of_birth)); ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="blood_group"><?php echo $this->lang->line('xin_blood_group'); ?></label>
																<select class="form-control" name="blood_group"
																	data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('xin_blood_group'); ?>">
																	<option value=""></option>
																	<option value="A+" <?php if ($blood_group == 'A+'): ?>
																			selected="selected" <?php endif; ?>>A+</option>
																	<option value="A-" <?php if ($blood_group == 'A-'): ?>
																			selected="selected" <?php endif; ?>>A-</option>
																	<option value="B+" <?php if ($blood_group == 'B+'): ?>
																			selected="selected" <?php endif; ?>>B+</option>
																	<option value="B-" <?php if ($blood_group == 'B-'): ?>
																			selected="selected" <?php endif; ?>>B-</option>
																	<option value="AB+" <?php if ($blood_group == 'AB+'): ?> selected="selected" <?php endif; ?>>AB+
																	</option>
																	<option value="AB-" <?php if ($blood_group == 'AB-'): ?> selected="selected" <?php endif; ?>>AB-
																	</option>
																	<option value="O+" <?php if ($blood_group == 'O+'): ?>
																			selected="selected" <?php endif; ?>>O+</option>
																	<option value="O-" <?php if ($blood_group == 'O-'): ?>
																			selected="selected" <?php endif; ?>>O-</option>
																</select>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="nationality_id"><?php echo $this->lang->line('xin_nationality'); ?></label>
																<select class="form-control" name="nationality_id"
																	data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('xin_nationality'); ?>">
																	<option value="">
																		<?php echo $this->lang->line('xin_select_one'); ?>
																	</option>
																	<?php foreach ($all_countries as $country) { ?>
																		<option value="<?php echo $country->country_id; ?>"
																			<?php if ($country->country_id == $nationality_id): ?>
																				selected="selected" <?php endif; ?>>
																			<?php echo $country->country_name; ?>
																		</option>
																	<?php } ?>
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="contact_no"
																	class="control-label"><?php echo $this->lang->line('xin_contact_number'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_contact_number'); ?>"
																	name="contact_no" type="text"
																	value="<?php echo $contact_no; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="email" class="control-label">Personal
																	<?php echo $this->lang->line('dashboard_email'); ?>
																	ID<i class="hrsale-asterisk">*</i></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('dashboard_email'); ?>"
																	name="email" type="text"
																	value="<?php echo $email; ?>">
															</div>
														</div>
														<?php //$eall_departments = $this->Company_model->ajax_company_departments_info($company_id);
														?>
													</div>

													<div class="row">
														<div class="col-md-4">
															<div class="form-group">
																<label for="uaz">UAN</label>
																<input class="form-control" placeholder="UAN" name="uaz"
																	type="text" value="<?php echo $uaz; ?>">
															</div>
														</div>
														<!-- <div class="col-md-4">
															<div class="form-group">
																<label for="esip">ESIC</label>
																<input class="form-control"
																	placeholder="ESIC"
																	name="esip" type="text" value="<?php echo $esip; ?>">
															</div>
														</div> -->
														<!-- <div class="col-md-4">
															<div class="form-group">
																<label for="lwf">LWF</label>
																<input class="form-control"
																	placeholder="LWF"
																	name="lwf" type="text" value="<?php echo $lwf; ?>">
															</div>
														</div> -->
														<div class="col-md-6">
															<div class="form-group">
																<label for="idtype">Identification Type</label>
																<select class="form-control" name="idtype[]" id="idtype"
																	data-plugin="select_hrm"
																	data-placeholder="Select Identification Type"
																	multiple="multiple">
																	<option value=""></option>
																	<?php if (!empty($id_type)): ?>
																		<?php foreach ($id_type as $i): ?>
																			<option value="<?= $i->id ?>" <?php if (isset($employeeIdTypes) && in_array($i->id, $employeeIdTypes))
																				  echo 'selected'; ?>>
																				<?= htmlspecialchars($i->id_name) ?>
																			</option>
																		<?php endforeach; ?>
																	<?php endif; ?>
																</select>
															</div>
														</div>
													</div>



													<!-- Dynamic identification fields -->
													<div class="row" id="idFieldsContainer"></div>

													<!-- Store existing IDs as JSON (used by JS) -->
													<input type="hidden" id="existingIdsJson"
														value='<?= json_encode($employeeIdNumbers ?? []) ?>'>

													<!-- <div class="row">
														<div class="col-md-4">
															<div class="form-group">
																<label for="marital_status"
																	class="control-label"><?php echo $this->lang->line('xin_employee_mstatus'); ?></label>
																<select class="form-control" name="marital_status"
																	data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('xin_employee_mstatus'); ?>">
																	<option value="Single"
																		<?php if ($marital_status == 'Single'): ?> selected
																		<?php endif; ?>>
																		<?php echo $this->lang->line('xin_status_single'); ?>
																	</option>
																	<option value="Married"
																		<?php if ($marital_status == 'Married'): ?> selected
																		<?php endif; ?>>
																		<?php echo $this->lang->line('xin_status_married'); ?>
																	</option>
																	<option value="Widowed"
																		<?php if ($marital_status == 'Widowed'): ?> selected
																		<?php endif; ?>>
																		<?php echo $this->lang->line('xin_status_widowed'); ?>
																	</option>
																	<option value="Divorced or Separated"
																		<?php if ($marital_status == 'Divorced or Separated'): ?>
																		selected <?php endif; ?>>
																		<?php echo $this->lang->line('xin_status_divorced_separated'); ?>
																	</option>
																</select>
															</div>
														</div>
													</div> -->
													<h4>Present Address</h4><br>
													<div class="row">
														<div class="col-md-4">
															<div class="form-group">
																<label for="present_village">Village</label>
																<input class="form-control" placeholder="Village"
																	name="present_village" type="text"
																	value="<?php echo $pr_village; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="present_post_office">Post Office</label>
																<input class="form-control" placeholder="Post Office"
																	name="present_post_office" type="text"
																	value="<?php echo $pr_postoffice; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="present_police_station">Police
																	Station</label>
																<input class="form-control" placeholder="Police Station"
																	name="present_police_station" type="text"
																	value="<?php echo $pr_policestation; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="present_dictrict">District</label>
																<input class="form-control" placeholder="Dictrict"
																	name="present_dictrict" type="text"
																	value="<?php echo $pr_district; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="present_state">State</label>
																<input class="form-control" placeholder="State"
																	name="present_state" type="text"
																	value="<?php echo $pr_state; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="present_pin_code">Pin Code</label>
																<input class="form-control" placeholder="Pin Code"
																	name="present_pin_code" type="text"
																	value="<?php echo $pr_pincode; ?>">
															</div>
														</div>
													</div>
													<div class="form-group">
														<div class="form-check">
															<input class="form-check-input" type="checkbox"
																id="sameAsPresent">
															<label class="form-check-label" for="sameAsPresent">
																Permanent Address is the same as Present Address
															</label>
														</div>
													</div>
													<br>
													<h4>Permanent Address</h4><br>
													<div class="row">
														<div class="col-md-4">
															<div class="form-group">
																<label for="permanent_village">Village</label>
																<input class="form-control" placeholder="Village"
																	name="permanent_village" type="text"
																	value="<?php echo $pe_village; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="permanent_post_office">Post Office</label>
																<input class="form-control" placeholder="Post Office"
																	name="permanent_post_office" type="text"
																	value="<?php echo $pe_postoffice; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="permanent_police_station">Police
																	Station</label>
																<input class="form-control" placeholder="Police Station"
																	name="permanent_police_station" type="text"
																	value="<?php echo $pe_policestation; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="permanent_district">District</label>
																<input class="form-control" placeholder="District"
																	name="permanent_district" type="text"
																	value="<?php echo $pe_district; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="permanent_state">State</label>
																<input class="form-control" placeholder="State"
																	name="permanent_state" type="text"
																	value="<?php echo $pe_state; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="permanent_pin_code">Pin Code</label>
																<input class="form-control" placeholder="Pin Code"
																	name="permanent_pin_code" type="text"
																	value="<?php echo $pe_pincode; ?>">
															</div>
														</div>
													</div><br>
													<div class="row">
														<?php $ethnicity_type = $this->Xin_model->get_ethnicity_type(); ?>
														<div class="col-md-4">
															<div class="form-group">
																<label for="email"
																	class="control-label"><?php echo $this->lang->line('xin_ethnicity_type_title'); ?></label>
																<select class="form-control" name="ethnicity_type"
																	data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('xin_ethnicity_type_title'); ?>">
																	<option value=""></option>
																	<?php foreach ($ethnicity_type->result() as $itype) { ?>
																		<option
																			value="<?php echo $itype->ethnicity_type_id ?>"
																			<?php if ($itype->ethnicity_type_id == $iethnicity_type): ?> selected="selected" <?php endif; ?>>
																			<?php echo $itype->type ?>
																		</option>
																	<?php } ?>
																</select>
															</div>
														</div>

														<!-- <div class="col-md-8">
															<div class="form-group">
																<input type="hidden" value="0"
																	name="view_companies_id[]" />
																<label
																	for="first_name"><?php echo $this->lang->line('xin_view_companies_data'); ?></label>
																<select multiple="multiple" class="form-control"
																	name="view_companies_id[]" data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('xin_view_companies_data'); ?>">
																	<option value=""></option>
																	<?php foreach ($get_all_companies as $company) { ?>
																	
																	<?php } ?>
																</select>
															</div>
														</div> -->
													</div>
													<h4>Employment Details</h4>
													<div class="row">
														<?php if ($user_info[0]->user_role_id == 1) { ?>
															<div class="col-md-4">
																<div class="form-group">
																	<label
																		for="first_name"><?php echo $this->lang->line('left_company'); ?><i
																			class="hrsale-asterisk">*</i></label>
																	<select class="form-control" name="company_id"
																		id="aj_company" data-plugin="select_hrm"
																		data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
																		<option value=""></option>
																		<?php foreach ($get_all_companies as $company) { ?>
																			<option value="<?php echo $company->company_id ?>"
																				<?php if ($company_id == $company->company_id): ?>
																					selected="selected" <?php endif; ?>>
																				<?php echo $company->name ?>
																			</option>
																		<?php } ?>
																	</select>
																</div>
															</div>
														<?php } else { ?>
															<?php $ecompany_id = $user_info[0]->company_id; ?>
															<div class="col-md-4">
																<div class="form-group">
																	<label
																		for="first_name"><?php echo $this->lang->line('left_company'); ?><i
																			class="hrsale-asterisk">*</i></label>
																	<select class="form-control" name="company_id"
																		id="aj_company" data-plugin="select_hrm"
																		data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
																		<option value=""></option>
																		<?php foreach ($get_all_companies as $company) { ?>
																			<?php if ($ecompany_id == $company->company_id): ?>
																				<option value="<?php echo $company->company_id ?>"
																					<?php if ($company_id == $company->company_id): ?>
																						selected="selected" <?php endif; ?>>
																					<?php echo $company->name ?>
																				</option>
																			<?php endif; ?>
																		<?php } ?>
																	</select>
																</div>
															</div>
														<?php } ?>
														<?php $el_result = $this->Department_model->ajax_company_location_information($company_id); ?>
														<div class="col-md-4" id="location_ajax">
															<div class="form-group">
																<label for="name">Location<i
																		class="hrsale-asterisk">*</i></label>
																<select name="location_id" id="location_id"
																	class="form-control" data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('left_location'); ?>">
																	<?php foreach ($el_result as $location) { ?>
																		<option value="<?php echo $location->location_id ?>"
																			<?php if ($location_id == $location->location_id): ?> selected="selected" <?php endif; ?>>
																			<?php echo $location->location_name ?>
																		</option>
																	<?php } ?>
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="date_of_joining"
																	class="control-label"><?php echo $this->lang->line('xin_employee_doj'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control date" readonly
																	placeholder="<?php echo $this->lang->line('xin_employee_doj'); ?>"
																	name="date_of_joining" type="text"
																	value="<?php echo date('d-m-Y', strtotime($date_of_joining)); ?>">
															</div>
														</div>
														<?php
														if ($system[0]->is_active_sub_departments == 'yes') {
															$is_id = 'aj_subdepartments';
														} else {
															$is_id = 'is_aj_subdepartments';
														} ?>
														<?php $eall_departments = $this->Department_model->get_departments();
														$eall_departments = $eall_departments->result(); ?>

														<div class="col-md-4">
															<div class="form-group" id="department_ajax">
																<label
																	for="department"><?php echo $this->lang->line('xin_employee_department'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<select class="form-control" name="department_id"
																	id="<?php echo $is_id; ?>" data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('xin_employee_department'); ?>">
																	<option value=""></option>
																	<?php foreach ($eall_departments as $department) { ?>
																		<option
																			value="<?php echo $department->department_id ?>"
																			<?php if ($department_id == $department->department_id): ?>
																				selected <?php endif; ?>>
																			<?php echo $department->department_name ?>
																		</option>
																	<?php } ?>
																</select>
															</div>
														</div>

														<?php if ($system[0]->is_active_sub_departments == 'yes') { ?>
															<div class="col-md-4" id="subdepartment_ajax">
																<?php $depid = $eresult[0]->department_id; ?>
																<?php if (!isset($depid)):
																	$depid = 1;
																else:
																	$depid = $depid;
																endif; ?>
																<?php $subresult = get_sub_departments($depid); ?>
																<div class="form-group">
																	<label
																		for="designation"><?php echo $this->lang->line('xin_hr_sub_department'); ?><i
																			class="hrsale-asterisk">*</i></label>
																	<select class="form-control" name="subdepartment_id"
																		data-plugin="select_hrm"
																		data-placeholder="<?php echo $this->lang->line('xin_employee_department'); ?>"
																		id="aj_subdepartment">
																		<option value=""></option>
																		<?php foreach ($subresult as $sbdeparment) { ?>
																			<option
																				value="<?php echo $sbdeparment->sub_department_id; ?>"
																				<?php if ($sub_department_id == $sbdeparment->sub_department_id): ?> selected <?php endif; ?>>
																				<?php echo $sbdeparment->department_name; ?>
																			</option>
																		<?php } ?>
																	</select>
																</div>
															</div>
														<?php } else { ?>
															<input type="hidden" name="subdepartment_id" value="0" />
														<?php } ?>

														<?php if ($system[0]->is_active_sub_departments == 'yes') { ?>
															<?php $eall_designations = $this->Designation_model->ajax_designation_information($sub_department_id); ?>
														<?php } else { ?>
															<?php $eall_designations = $this->Designation_model->ajax_is_designation_information($department_id); ?>
														<?php } ?>
														<div class="col-md-4">
															<div class="form-group" id="designation_ajax">
																<label
																	for="designation"><?php echo $this->lang->line('xin_designation'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<select class="form-control" name="designation_id"
																	data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('xin_designation'); ?>">
																	<option value=""></option>
																	<?php foreach ($eall_designations as $designation) { ?>
																		<option
																			value="<?php echo $designation->designation_id ?>"
																			<?php if ($designation_id == $designation->designation_id): ?> selected <?php endif; ?>>
																			<?php echo $designation->designation_name ?>
																		</option>
																	<?php } ?>
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="skill_category">Skill Category</label>
																<!-- <input class="form-control"
																	placeholder="Skill Category"
																	name="skill_category" type="text"
																	value="<?php echo $skillcategory; ?>"> -->

																<select class="form-control" name="skill_category"
																	data-plugin="select_hrm" id="skill_category"
																	data-placeholder="Skill Category">
																	<option value="Up Skill" <?php if ($skillcategory == 'Up Skill'): ?>selected<?php endif; ?>>Up Skill</option>
																	<option value="High Skill" <?php if ($skillcategory == 'High Skill'): ?>selected<?php endif; ?>>High Skill</option>
																	<option value="Semi Skill" <?php if ($skillcategory == 'Semi Skill'): ?>selected<?php endif; ?>>Semi Skill</option>
																	<option value="Unskill" <?php if ($skillcategory == 'Unskill'): ?>selected<?php endif; ?>>Unskill</option>
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="type_of_employment">Type of
																	Employment</label>
																<input class="form-control"
																	placeholder="Type of Employment"
																	name="type_of_employment" type="text"
																	value="<?php echo $typeofemployment; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="role">
																	<?php echo $this->lang->line('xin_employee_role'); ?>
																	<i class="hrsale-asterisk">*</i>
																</label>
																<select class="form-control" name="role"
																	data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('xin_employee_role'); ?>">
																	<option value=""></option>
																	<?php foreach ($all_user_roles as $role) { ?>
																		<?php if ($user_info[0]->user_role_id == 1) { ?>
																			<option value="<?php echo $role->role_id ?>" <?php if ($user_role_id == $role->role_id): ?> selected
																				<?php endif; ?>>
																				<?php echo $role->role_name ?>
																			</option>
																		<?php } else { ?>
																			<?php if ($role->role_id != 1) { ?>
																				<option value="<?php echo $role->role_id ?>" <?php if ($user_role_id == $role->role_id): ?> selected
																					<?php endif; ?>>
																					<?php echo $role->role_name ?>
																				</option>
																			<?php } ?>
																		<?php } ?>
																	<?php } ?>
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="username"><?php echo $this->lang->line('dashboard_username'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('dashboard_username'); ?>"
																	name="username" type="text"
																	value="<?php echo $username; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<label for="work_email">
																Work <?php echo $this->lang->line('dashboard_email'); ?>
															</label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('dashboard_email'); ?>"
																name="work_email" type="text"
																value="<?php echo $work_email; ?>">
														</div>
														<div class="col-md-4">
															<div class="form-group position-relative">
																<label for="etime_empcode" class="control-label">
																	Zkteco Empcode
																</label>
																<div class="input-group">
																	<input class="form-control"
																		placeholder="Zkteco Empcode"
																		name="etime_empcode" id="etime_empcode"
																		type="text"
																		value="<?php echo $etime_empcode; ?>">
																</div>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="reports_to"><?php echo $this->lang->line('xin_reports_to'); ?></label>
																<select name="reports_to" class="form-control"
																	data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('xin_reports_to'); ?>">
																	<option value=""></option>
																	<?php foreach (get_reports_to() as $reports_to) { ?>
																		<option value="<?php echo $reports_to->user_id ?>"
																			<?php if ($reports_to->user_id == $ereports_to): ?> selected="selected" <?php endif; ?>>
																			<?php echo $reports_to->first_name . ' ' . $reports_to->last_name; ?>
																		</option>
																	<?php } ?>
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group" id="ajax_office_shift">
																<?php $e_office_shifts = $this->Employees_model->ajax_company_officeshift_information($company_id); ?>
																<label for="office_shift_id"
																	class="control-label"><?php echo $this->lang->line('xin_employee_office_shift'); ?></label>
																<select class="form-control" name="office_shift_id"
																	data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('xin_employee_office_shift'); ?>">
																	<?php foreach ($e_office_shifts as $shift) { ?>
																		<option
																			value="<?php echo $shift->office_shift_id ?>"
																			<?php if ($office_shift_id == $shift->office_shift_id): ?>
																				selected="selected" <?php endif; ?>>
																			<?php echo $shift->shift_name ?>
																		</option>
																	<?php } ?>
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="status"
																	class="control-label"><?php echo $this->lang->line('dashboard_xin_status'); ?></label>
																<select class="form-control" name="status"
																	data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('dashboard_xin_status'); ?>">
																	<option value="0" <?php if ($is_active == '0'): ?>
																			selected <?php endif; ?>>
																		<?php echo $this->lang->line('xin_employees_inactive'); ?>
																	</option>
																	<option value="1" <?php if ($is_active == '1'): ?>
																			selected <?php endif; ?>>
																		<?php echo $this->lang->line('xin_employees_active'); ?>
																	</option>
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="reason_of_exit" class="control-label">Reason
																	of Exit</label>
																<input class="form-control" placeholder="Reason of Exit"
																	name="reason_of_exit" type="text"
																	value="<?php echo $reason_of_exit; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="date_of_exit" class="control-label">Date of
																	Exit</label>
																<input class="form-control date" readonly
																	placeholder="Date of Exit" name="date_of_exit"
																	type="text"
																	value="<?php echo (($date_of_exit != "") ? date('d-m-Y', strtotime($date_of_exit)) : ''); ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="servicebook"
																	class="control-label">Servicebook</label>
																<input class="form-control" placeholder="Servicebook"
																	name="servicebook" type="text"
																	value="<?php echo $servicebook; ?>">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="mark_of_identification"
																	class="control-label">Mark of Identification</label>
																<i class="hrsale-asterisk">*</i>
																<input class="form-control"
																	placeholder="Mark of Identification"
																	name="mark_of_identification" type="text"
																	value="<?php echo $mark_of_identification; ?>"
																	required>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="sig1">Signature</label>
																<img src="<?php echo base_url('uploads/document/signature/' . $signature) ?>"
																	class="img-fluid" width="80px">
																<input type="file" class="form-control" name="sig1"
																	id="sig1" value="<?php echo $signature ?>">
															</div>
														</div>
													</div>
													<div class="row">

														<!-- <div class="col-md-8">
															<div class="form-group">
																<label
																	for="address"><?php echo $this->lang->line('xin_employee_address'); ?></label>
																<input type="text" class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_employee_address'); ?>"
																	name="address" value="<?php echo $address; ?>" />
															</div>
														</div> -->
													</div>
													<div class="row">


														<!-- <div class="col-md-4">
															<div class="form-group">
																<label for="citizenship_id"
																	class="control-label"><?php echo $this->lang->line('xin_citizenship'); ?></label>
																<select class="form-control" name="citizenship_id"
																	data-plugin="select_hrm"
																	data-placeholder="<?php echo $this->lang->line('xin_citizenship'); ?>">
																	<option value="">
																		<?php echo $this->lang->line('xin_select_one'); ?>
																	</option>
																	<?php foreach ($all_countries as $country) { ?>
																	<option value="<?php echo $country->country_id; ?>"
																		<?php if ($country->country_id == $citizenship_id): ?>
																		selected="selected" <?php endif; ?>>
																		<?php echo $country->country_name; ?></option>
																	<?php } ?>
																</select>
															</div>
														</div> -->
													</div>

													<div class="row">
														<!-- <div class="col-md-4">
															<div class="form-group">
																<label for="immigrationstatus">Immigration
																	Status</label>
																<select class="form-control" name="immigrationstatus"
																	id="immigrationstatus" data-plugin="select_hrm"
																	data-placeholder="Employee Immigration Status">
																	<option value=""></option>
																	<option value="1"
																		<?php if ($immigration_status)
																			echo ($immigration_status->immigration_id == 1) ? 'selected' : ''; ?>>
																		Indian Citizen</option>
																	<option value="2"
																		<?php if ($immigration_status)
																			echo ($immigration_status->immigration_id == 2) ? 'selected' : ''; ?>>
																		Indian PR</option>
																	<option value="3"
																		<?php if ($immigration_status)
																			echo ($immigration_status->immigration_id == 3) ? 'selected' : ''; ?>>
																		Foreign Employee</option>
																</select>
															</div>
														</div> -->

														<!-- <div id="pr-form"
															<?php if ($immigration_status) {
																echo ($immigration_status->immigration_id == 1 || $immigration_status->immigration_id == 3) ? 'style="display:none;"' : '';
															} else
																echo 'style="display:none;"' ?>>
															<div class="col-md-4">
																<div class="form-group">
																	<label for="prdate">PR Effective Date</label>
																	<input type="text" class="form-control date"
																		placeholder="Singapore PR Effective date"
																		name="prdate"
																		value="<?php if ($immigration_status)
																echo $immigration_status->issue_date ?>">
																</div>
															</div>
														</div> -->
														</div>
													</div>
												<?php $module_attributes = $this->Custom_fields_model->all_hrsale_module_attributes(); ?>
												<div class="row">
													<?php foreach ($module_attributes as $mattribute): ?>
														<?php $attribute_info = $this->Custom_fields_model->get_employee_custom_data($user_id, $mattribute->custom_field_id); ?>
														<?php
														if (!is_null($attribute_info)) {
															$attr_val = $attribute_info->attribute_value;
														} else {
															$attr_val = '';
														}
														?>
														<?php if ($mattribute->attribute_type == 'date') { ?>
															<div class="col-md-4">
																<div class="form-group">
																	<label
																		for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
																	<input class="form-control date"
																		placeholder="<?php echo $mattribute->attribute_label; ?>"
																		name="<?php echo $mattribute->attribute; ?>" type="text"
																		value="<?php echo $attr_val; ?>">
																</div>
															</div>
														<?php } else if ($mattribute->attribute_type == 'select') { ?>
																<div class="col-md-4">
																<?php $iselc_val = $this->Custom_fields_model->get_attribute_selection_values($mattribute->custom_field_id); ?>
																	<div class="form-group">
																		<label
																			for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
																		<select class="form-control"
																			name="<?php echo $mattribute->attribute; ?>"
																			data-plugin="select_hrm"
																			data-placeholder="<?php echo $mattribute->attribute_label; ?>">
																		<?php foreach ($iselc_val as $selc_val) { ?>
																				<option
																					value="<?php echo $selc_val->attributes_select_value_id ?>"
																				<?php if (isset($attribute_info->attribute_value)) {
																					if ($attribute_info->attribute_value == $selc_val->attributes_select_value_id): ?> selected="selected" <?php endif;
																				} ?>>
																				<?php echo $selc_val->select_label ?>
																				</option>
																		<?php } ?>
																		</select>
																	</div>
																</div>
														<?php } else if ($mattribute->attribute_type == 'multiselect') { ?>
															<?php $multiselect_values = explode(',', $attribute_info->attribute_value); ?>
																	<div class="col-md-4">
																<?php $imulti_selc_val = $this->Custom_fields_model->get_attribute_selection_values($mattribute->custom_field_id); ?>
																		<div class="form-group">
																			<label
																				for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
																			<select multiple="multiple" class="form-control"
																				name="<?php echo $mattribute->attribute; ?>[]"
																				data-plugin="select_hrm"
																				data-placeholder="<?php echo $mattribute->attribute_label; ?>">
																		<?php foreach ($imulti_selc_val as $multi_selc_val) { ?>
																					<option
																						value="<?php echo $multi_selc_val->attributes_select_value_id ?>"
																				<?php if (in_array($multi_selc_val->attributes_select_value_id, $multiselect_values)): ?> selected <?php endif; ?>>
																				<?php echo $multi_selc_val->select_label ?>
																					</option>
																		<?php } ?>
																			</select>
																		</div>
																	</div>
														<?php } else if ($mattribute->attribute_type == 'textarea') { ?>
																		<div class="col-md-8">
																			<div class="form-group">
																				<label
																					for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
																				<input class="form-control"
																					placeholder="<?php echo $mattribute->attribute_label; ?>"
																					name="<?php echo $mattribute->attribute; ?>" type="text"
																					value="<?php echo $attr_val; ?>">
																			</div>
																		</div>
														<?php } else if ($mattribute->attribute_type == 'fileupload') { ?>
																			<div class="col-md-4">
																				<div class="form-group">
																					<label
																						for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?>
																		<?php if ($attr_val != ''): ?><a
																								href="<?php echo site_url('admin/download'); ?>?type=custom_files&filename=<?php echo $attr_val; ?>"><?php echo $this->lang->line('xin_download'); ?></a>
																		<?php endif; ?>
																					</label>
																					<input class="form-control-file"
																						name="<?php echo $mattribute->attribute; ?>"
																						type="file">
																				</div>
																			</div>
														<?php } else { ?>
																			<div class="col-md-4">
																				<div class="form-group">
																					<label
																						for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
																					<input class="form-control"
																						placeholder="<?php echo $mattribute->attribute_label; ?>"
																						name="<?php echo $mattribute->attribute; ?>" type="text"
																						value="<?php echo $attr_val; ?>">
																				</div>
																			</div>
														<?php } ?>
													<?php endforeach; ?>
												</div>
												<div class="form-actions box-footer">
													<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
												</div>
											</div>
											<?php echo form_close(); ?>
										</div>
										<div class="tab-pane current-tab <?php echo $get_animate; ?>" id="immigration"
											style="display:none;">
											<div class="box">
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_assigned_immigration'); ?>
														<?php echo $this->lang->line('xin_records'); ?>
													</h3>
												</div>
												<div class="box-body">
													<div class="box-datatable table-responsive">
														<table class="table table-striped table-bordered dataTable"
															id="xin_table_imgdocument" style="width:100%;">
															<thead>
																<tr>
																	<th><?php echo $this->lang->line('xin_action'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_document'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_issue_date'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_expiry_date'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_issued_by'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_eligible_review_date'); ?>
																	</th>
																</tr>
															</thead>
														</table>
													</div>
												</div>
											</div>
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
													<?php echo $this->lang->line('xin_employee_immigration'); ?>
												</h3>
											</div>
											<div class="box-body pb-2">
												<?php $attributes = array('name' => 'immigration_info', 'id' => 'immigration_info', 'autocomplete' => 'off'); ?>
												<?php $hidden = array('user_id' => $user_id, 'u_document_info' => 'UPDATE'); ?>
												<?php echo form_open_multipart('admin/employees/immigration_info', $attributes, $hidden); ?>
												<div class="row">
													<div class="col-md-6">
														<div class="form-group">
															<label
																for="relation"><?php echo $this->lang->line('xin_e_details_document'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<select name="document_type_id" id="document_type_id"
																class="form-control" data-plugin="select_hrm"
																data-placeholder="<?php echo $this->lang->line('xin_e_details_choose_dtype'); ?>">
																<option value=""></option>
																<?php foreach ($all_document_types as $document_type) { ?>
																	<option
																		value="<?php echo $document_type->document_type_id; ?>">
																		<?php echo $document_type->document_type; ?>
																	</option>
																<?php } ?>
															</select>
														</div>
													</div>
													<div class="col-md-6">
														<div class="form-group">
															<label for="document_number"
																class="control-label"><?php echo $this->lang->line('xin_employee_document_number'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_employee_document_number'); ?>"
																name="document_number" type="text">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-3">
														<div class="form-group">
															<label for="issue_date"
																class="control-label"><?php echo $this->lang->line('xin_issue_date'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control issue_date" readonly="readonly"
																placeholder="Issue Date" name="issue_date" type="text">
														</div>
													</div>
													<div class="col-md-3">
														<div class="form-group">
															<label for="expiry_date"
																class="control-label"><?php echo $this->lang->line('xin_e_details_doe'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control expiry_date" readonly="readonly"
																placeholder="<?php echo $this->lang->line('xin_e_details_doe'); ?>"
																name="expiry_date" type="text">
														</div>
													</div>
													<div class="col-md-6">
														<div class="form-group">
															<fieldset class="form-group">
																<label
																	for="logo"><?php echo $this->lang->line('xin_e_details_document_file'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input type="file" class="form-control-file"
																	id="p_file2" name="document_file">
																<small><?php echo $this->lang->line('xin_e_details_d_type_file'); ?></small>
															</fieldset>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-6">
														<div class="form-group">
															<label for="eligible_review_date"
																class="control-label"><?php echo $this->lang->line('xin_eligible_review_date'); ?></label>
															<input class="form-control date" readonly="readonly"
																placeholder="<?php echo $this->lang->line('xin_eligible_review_date'); ?>"
																name="eligible_review_date" type="text">
														</div>
													</div>
													<div class="col-md-6">
														<div class="form-group">
															<label
																for="send_mail"><?php echo $this->lang->line('xin_country'); ?></label>
															<select class="form-control" name="country"
																data-plugin="select_hrm"
																data-placeholder="<?php echo $this->lang->line('xin_country'); ?>">
																<option value="">
																	<?php echo $this->lang->line('xin_select_one'); ?>
																</option>
																<?php foreach ($all_countries as $scountry) { ?>
																	<option value="<?php echo $scountry->country_id; ?>">
																		<?php echo $scountry->country_name; ?>
																	</option>
																<?php } ?>
															</select>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<div class="form-actions box-footer">
																<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
															</div>
														</div>
													</div>
												</div>
												<?php echo form_close(); ?>
											</div>

										</div>
										<div class="tab-pane current-tab <?php echo $get_animate; ?>" id="contacts"
											style="display:none;">
											<div class="box">
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_list_all'); ?>
														<?php echo $this->lang->line('xin_e_details_contacts'); ?>
													</h3>
												</div>
												<div class="box-body">
													<div class="box-datatable table-responsive">
														<table class="table table-striped table-bordered dataTable"
															id="xin_table_contact" style="width:100%;">
															<thead>
																<tr>
																	<th><?php echo $this->lang->line('xin_action'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_employees_full_name'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_relation'); ?>
																	</th>
																	<th><?php echo $this->lang->line('dashboard_email'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_mobile'); ?>
																	</th>
																</tr>
															</thead>
														</table>
													</div>
												</div>
											</div>
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
													<?php echo $this->lang->line('xin_e_details_contact'); ?>
												</h3>
											</div>
											<div class="box-body pb-2">
												<?php $attributes = array('name' => 'contact_info', 'id' => 'contact_info', 'autocomplete' => 'off'); ?>
												<?php $hidden = array('u_basic_info' => 'ADD'); ?>
												<?php echo form_open('admin/employees/contact_info', $attributes, $hidden); ?>
												<?php
												$data_usr1 = array(
													'type' => 'hidden',
													'name' => 'user_id',
													'id' => 'user_id',
													'value' => $user_id,
												);
												echo form_input($data_usr1);
												?>
												<div class="row">
													<div class="col-md-5">
														<div class="form-group">
															<label
																for="relation"><?php echo $this->lang->line('xin_e_details_relation'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<select class="form-control" name="relation"
																data-plugin="select_hrm"
																data-placeholder="<?php echo $this->lang->line('xin_select_one'); ?>">
																<option value="">
																	<?php echo $this->lang->line('xin_select_one'); ?>
																</option>
																<option value="Self">
																	<?php echo $this->lang->line('xin_self'); ?>
																</option>
																<option value="Parent">
																	<?php echo $this->lang->line('xin_parent'); ?>
																</option>
																<option value="Spouse">
																	<?php echo $this->lang->line('xin_spouse'); ?>
																</option>
																<option value="Child">
																	<?php echo $this->lang->line('xin_child'); ?>
																</option>
																<option value="Sibling">
																	<?php echo $this->lang->line('xin_sibling'); ?>
																</option>
																<option value="In Laws">
																	<?php echo $this->lang->line('xin_in_laws'); ?>
																</option>
															</select>
														</div>
													</div>
													<div class="col-md-7">
														<div class="form-group">
															<label for="work_email"
																class="control-label"><?php echo $this->lang->line('dashboard_email'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_work'); ?>"
																name="work_email" type="text">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-5">
														<div class="form-group">
															<label>
																<input type="checkbox" class="minimal" value="1"
																	id="is_primary" name="is_primary">
																<?php echo $this->lang->line('xin_e_details_pcontact'); ?></span>
															</label>
															&nbsp;
															<label>
																<input type="checkbox" class="minimal" value="1"
																	id="is_dependent" name="is_dependent">
																<?php echo $this->lang->line('xin_e_details_dependent'); ?></span>
															</label>
														</div>
													</div>
													<div class="col-md-7">
														<div class="form-group">
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_personal'); ?>"
																name="personal_email" type="text">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-5">
														<div class="form-group">
															<label for="name"
																class="control-label"><?php echo $this->lang->line('xin_name'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_name'); ?>"
																name="contact_name" type="text">
														</div>
													</div>
													<div class="col-md-7">
														<div class="form-group" id="designation_ajax">
															<label for="address_1"
																class="control-label"><?php echo $this->lang->line('xin_address'); ?></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_address_1'); ?>"
																name="address_1" type="text">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-5">
														<div class="form-group">
															<label
																for="work_phone"><?php echo $this->lang->line('xin_phone'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<div class="row">
																<div class="col-md-8">
																	<input class="form-control"
																		placeholder="<?php echo $this->lang->line('xin_e_details_work'); ?>"
																		name="work_phone" type="text">
																</div>
																<div class="col-md-4">
																	<input class="form-control"
																		placeholder="<?php echo $this->lang->line('xin_e_details_phone_ext'); ?>"
																		name="work_phone_extension" type="text">
																</div>
															</div>
														</div>
													</div>
													<div class="col-md-7">
														<div class="form-group">
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_address_2'); ?>"
																name="address_2" type="text">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-5">
														<div class="form-group">
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_mobile'); ?>"
																name="mobile_phone" type="text">
														</div>
													</div>
													<div class="col-md-7">
														<div class="form-group">
															<div class="row">
																<div class="col-md-5">
																	<input class="form-control"
																		placeholder="<?php echo $this->lang->line('xin_city'); ?>"
																		name="city" type="text">
																</div>
																<div class="col-md-4">
																	<input class="form-control"
																		placeholder="<?php echo $this->lang->line('xin_state'); ?>"
																		name="state" type="text">
																</div>
																<div class="col-md-3">
																	<input class="form-control"
																		placeholder="Postal Code" name="zipcode"
																		type="text">
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-5">
														<div class="form-group">
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_home'); ?>"
																name="home_phone" type="text">
														</div>
													</div>
													<div class="col-md-7">
														<div class="form-group">
															<select name="country" id="select2-demo-6"
																class="form-control" data-plugin="select_hrm"
																data-placeholder="<?php echo $this->lang->line('xin_country'); ?>">
																<option value=""></option>
																<?php foreach ($all_countries as $country) { ?>
																	<option value="<?php echo $country->country_id; ?>">
																		<?php echo $country->country_name; ?>
																	</option>
																<?php } ?>
															</select>
														</div>
													</div>
												</div>
												<div class="form-actions box-footer">
													<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
												</div>
												<?php echo form_close(); ?>
											</div>

										</div>
										<div class="tab-pane current-tab <?php echo $get_animate; ?>" id="documents"
											style="display:none;">
											<div class="box">
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_list_all'); ?>
														<?php echo $this->lang->line('xin_e_details_documents'); ?>
													</h3>
												</div>
												<div class="box-body">
													<div class="box-datatable table-responsive">
														<table class="table table-striped table-bordered dataTable"
															id="xin_table_document" style="width:100%;">
															<thead>
																<tr>
																	<th><?php echo $this->lang->line('xin_action'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_dtype'); ?>
																	</th>
																	<th><?php echo $this->lang->line('dashboard_xin_title'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_doe'); ?>
																	</th>
																</tr>
															</thead>
														</table>
													</div>
												</div>
											</div>
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
													<?php echo $this->lang->line('xin_e_details_document'); ?>
												</h3>
											</div>
											<div class="box-body pb-2">
												<?php $attributes = array('name' => 'document_info', 'id' => 'document_info', 'autocomplete' => 'off'); ?>
												<?php $hidden = array('u_document_info' => 'UPDATE'); ?>
												<?php echo form_open_multipart('admin/employees/document_info', $attributes, $hidden); ?>
												<?php
												$data_usr2 = array(
													'type' => 'hidden',
													'name' => 'user_id',
													'value' => $user_id,
												);
												echo form_input($data_usr2);
												?>
												<div class="row">
													<div class="col-md-4">
														<div class="form-group">
															<label
																for="relation"><?php echo $this->lang->line('xin_e_details_dtype'); ?>
																<i class="hrsale-asterisk">*</i></label>
															<select name="document_type_id" id="document_type_id"
																class="form-control" data-plugin="select_hrm"
																data-placeholder="<?php echo $this->lang->line('xin_e_details_choose_dtype'); ?>">
																<option value=""></option>
																<?php foreach ($all_document_types as $document_type) { ?>
																	<option
																		value="<?php echo $document_type->document_type_id; ?>">
																		<?php echo $document_type->document_type; ?>
																	</option>
																<?php } ?>
															</select>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-group">
															<label for="date_of_issue"
																class="control-label"><?php echo $this->lang->line('xin_issue_date'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control date_of_expiry" readonly
																placeholder="<?php echo $this->lang->line('xin_issue_date'); ?>"
																name="date_of_issue" type="text">
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-group">
															<label for="date_of_expiry"
																class="control-label"><?php echo $this->lang->line('xin_e_details_doe'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control date_of_expiry" readonly
																placeholder="<?php echo $this->lang->line('xin_e_details_doe'); ?>"
																name="date_of_expiry" type="text">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<label for="title"
																class="control-label"><?php echo $this->lang->line('xin_e_details_dtitle'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_dtitle'); ?>"
																name="title" type="text">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-6">
														<div class="form-group">
															<label for="description"
																class="control-label"><?php echo $this->lang->line('xin_description'); ?></label>
															<textarea class="form-control"
																placeholder="<?php echo $this->lang->line('xin_description'); ?>"
																data-show-counter="1" data-limit="300"
																name="description" cols="30" rows="3"
																id="d_description"></textarea>
														</div>
													</div>
													<div class="col-md-6">
														<div class="form-group">
															<fieldset class="form-group">
																<label
																	for="logo"><?php echo $this->lang->line('xin_e_details_document_file'); ?></label>
																<input type="file" class="form-control-file"
																	id="document_file" name="document_file">
																<small><?php echo $this->lang->line('xin_e_details_d_type_file'); ?></small>
															</fieldset>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<div class="form-actions">
																<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
															</div>
														</div>
													</div>
												</div>
												<?php echo form_close(); ?>
											</div>

										</div>
										<div class="tab-pane current-tab <?php echo $get_animate; ?>" id="qualification"
											style="display:none;">
											<div class="box">
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_list_all'); ?>
														<?php echo $this->lang->line('xin_e_details_qualification'); ?>
													</h3>
												</div>
												<div class="box-body">
													<div class="box-datatable table-responsive">
														<table class="table table-striped table-bordered dataTable"
															id="xin_table_qualification" style="width:100%;">
															<thead>
																<tr>
																	<th><?php echo $this->lang->line('xin_action'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_inst_name'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_timeperiod'); ?>
																	</th>
																	<th>Education
																	</th>
																</tr>
															</thead>
														</table>
													</div>
												</div>
											</div>
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
													<?php echo $this->lang->line('xin_e_details_qualification'); ?>
												</h3>
											</div>
											<div class="box-body pb-2">
												<?php
												$attributes = array('name' => 'qualification_info', 'id' => 'qualification_info', 'autocomplete' => 'off', 'enctype' => 'multipart/form-data');
												$hidden = array('u_basic_info' => 'UPDATE');
												echo form_open('admin/employees/qualification_info', $attributes, $hidden);
												?>
												<?php
												$data_usr3 = array(
													'type' => 'hidden',
													'name' => 'user_id',
													'value' => $user_id,
												);
												echo form_input($data_usr3);
												?>
												<div class="row">
													<div class="col-md-4">
														<div class="form-group">
															<label
																for="name"><?php echo $this->lang->line('xin_e_details_inst_name'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_inst_name'); ?>"
																name="name" type="text">
														</div>
													</div>
													<div class="col-md-6">
														<div class="form-group">
															<label for="education_level"
																class="control-label"><?php echo $this->lang->line('xin_e_details_edu_level'); ?></label>
															<select class="form-control" name="education_level"
																data-plugin="select_hrm"
																data-placeholder="<?php echo $this->lang->line('xin_e_details_edu_level'); ?>">
																<?php foreach ($all_education_level as $education_level) { ?>
																	<option
																		value="<?php echo $education_level->education_level_id ?>">
																		<?php echo $education_level->name ?>
																	</option>
																<?php } ?>
															</select>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<label for="from_year"
																class="control-label"><?php echo $this->lang->line('xin_e_details_timeperiod'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<div class="row">
																<div class="col-md-6">
																	<input class="form-control from_year"
																		readonly="readonly"
																		placeholder="<?php echo $this->lang->line('xin_e_details_from'); ?>"
																		name="from_year" type="text">
																</div>
																<div class="col-md-6">
																	<input class="form-control to_year"
																		readonly="readonly"
																		placeholder="<?php echo $this->lang->line('dashboard_to'); ?>"
																		name="to_year" type="text">
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-6">
														<div class="form-group">
															<label for="language" class="control-label">Language</label>
															<select class="form-control" name="language"
																data-plugin="select_hrm"
																data-placeholder="Select Language">
																<?php foreach ($all_qualification_language as $qualification_language) { ?>
																	<option
																		value="<?php echo $qualification_language->language_id ?>">
																		<?php echo $qualification_language->name ?>
																	</option>
																<?php } ?>
															</select>
														</div>
													</div>
													<div class="col-md-6">
														<div class="form-group">
															<label for="skill"
																class="control-label"><?php echo $this->lang->line('xin_e_details_skill'); ?></label>
															<select class="form-control" name="skill"
																data-plugin="select_hrm"
																data-placeholder="<?php echo $this->lang->line('xin_e_details_skill'); ?>">
																<option value=""></option>
																<?php foreach ($all_qualification_skill as $qualification_skill) { ?>
																	<option
																		value="<?php echo $qualification_skill->skill_id ?>">
																		<?php echo $qualification_skill->name ?>
																	</option>
																<?php } ?>
															</select>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<label for="to_year"
																class="control-label"><?php echo $this->lang->line('xin_description'); ?></label>
															<textarea class="form-control"
																placeholder="<?php echo $this->lang->line('xin_description'); ?>"
																data-show-counter="1" data-limit="300"
																name="description" cols="30" rows="3"
																id="d_description"></textarea>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<div class="form-actions box-footer">
																<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
															</div>
														</div>
													</div>
												</div>
												<?php echo form_close(); ?>
											</div>

										</div>
										<div class="tab-pane current-tab <?php echo $get_animate; ?>"
											id="work-experience" style="display:none;">
											<div class="box">
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_list_all'); ?>
														<?php echo $this->lang->line('xin_e_details_w_experience'); ?>
													</h3>
												</div>
												<div class="box-body">
													<div class="box-datatable table-responsive">
														<table class="table table-striped table-bordered dataTable"
															id="xin_table_work_experience" style="width:100%;">
															<thead>
																<tr>
																	<th><?php echo $this->lang->line('xin_action'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_company_name'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_frm_date'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_to_date'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_post'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_description'); ?>
																	</th>
																</tr>
															</thead>
														</table>
													</div>
												</div>
											</div>
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
													<?php echo $this->lang->line('xin_e_details_w_experience'); ?>
												</h3>
											</div>
											<div class="box-body pb-2">
												<?php $attributes = array('name' => 'work_experience_info', 'id' => 'work_experience_info', 'autocomplete' => 'off'); ?>
												<?php $hidden = array('u_basic_info' => 'UPDATE'); ?>
												<?php echo form_open('admin/employees/work_experience_info', $attributes, $hidden); ?>
												<?php
												$data_usr4 = array(
													'type' => 'hidden',
													'name' => 'user_id',
													'value' => $user_id,
												);
												echo form_input($data_usr4);
												?>
												<div class="row">
													<div class="col-md-6">
														<div class="form-group">
															<label
																for="company_name"><?php echo $this->lang->line('xin_company_name'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_company_name'); ?>"
																name="company_name" type="text" value=""
																id="company_name">
														</div>
													</div>
													<div class="col-md-6">
														<div class="form-group">
															<label
																for="post"><?php echo $this->lang->line('xin_e_details_post'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_post'); ?>"
																name="post" type="text" value="" id="post">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<label for="from_year"
																class="control-label"><?php echo $this->lang->line('xin_e_details_timeperiod'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<div class="row">
																<div class="col-md-6">
																	<input class="form-control date" readonly="readonly"
																		placeholder="<?php echo $this->lang->line('xin_e_details_from'); ?>"
																		name="from_date" type="text">
																</div>
																<div class="col-md-6">
																	<input class="form-control date" readonly="readonly"
																		placeholder="<?php echo $this->lang->line('dashboard_to'); ?>"
																		name="to_date" type="text">
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<label
																for="description"><?php echo $this->lang->line('xin_description'); ?></label>
															<textarea class="form-control"
																placeholder="<?php echo $this->lang->line('xin_description'); ?>"
																data-show-counter="1" data-limit="300"
																name="description" cols="30" rows="4"
																id="description"></textarea>
															<span class="countdown"></span>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<div class="form-actions box-footer">
																<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
															</div>
														</div>
													</div>
												</div>
												<?php echo form_close(); ?>
											</div>

										</div>
										<div class="tab-pane current-tab <?php echo $get_animate; ?>" id="bank-account"
											style="display:none;">
											<div class="box">
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_list_all'); ?>
														<?php echo $this->lang->line('xin_e_details_baccount'); ?>
													</h3>
												</div>
												<div class="box-body">
													<div class="box-datatable table-responsive">
														<table class="table table-striped table-bordered dataTable"
															id="xin_table_bank_account" style="width:100%;">
															<thead>
																<tr>
																	<th><?php echo $this->lang->line('xin_action'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_acc_title'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_acc_number'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_bank_name'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_bank_code'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_bank_branch'); ?>
																	</th>
																</tr>
															</thead>
														</table>
													</div>
												</div>
											</div>
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
													<?php echo $this->lang->line('xin_e_details_baccount'); ?>
												</h3>
											</div>
											<div class="box-body pb-2">
												<?php $attributes = array('name' => 'bank_account_info', 'id' => 'bank_account_info', 'autocomplete' => 'off'); ?>
												<?php $hidden = array('u_basic_info' => 'UPDATE'); ?>
												<?php echo form_open('admin/employees/bank_account_info', $attributes, $hidden); ?>
												<?php
												$data_usr4 = array(
													'type' => 'hidden',
													'name' => 'user_id',
													'value' => $user_id,
												);
												echo form_input($data_usr4);
												?>
												<div class="row">
													<div class="col-md-6">
														<div class="form-group">
															<label
																for="account_title"><?php echo $this->lang->line('xin_e_details_acc_title'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_acc_title'); ?>"
																name="account_title" type="text" value=""
																id="account_name">
														</div>
													</div>
													<div class="col-md-6">
														<div class="form-group">
															<label
																for="account_number"><?php echo $this->lang->line('xin_e_details_acc_number'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_acc_number'); ?>"
																name="account_number" type="text" value=""
																id="account_number">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-6">
														<div class="form-group">
															<label
																for="bank_name"><?php echo $this->lang->line('xin_e_details_bank_name'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_bank_name'); ?>"
																name="bank_name" type="text" value="" id="bank_name">
														</div>
													</div>
													<div class="col-md-6">
														<div class="form-group">
															<label
																for="bank_code"><?php echo $this->lang->line('xin_e_details_bank_code'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_bank_code'); ?>"
																name="bank_code" type="text" value="" id="bank_code">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<label
																for="bank_branch"><?php echo $this->lang->line('xin_e_details_bank_branch'); ?></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_bank_branch'); ?>"
																name="bank_branch" type="text" value=""
																id="bank_branch">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<div class="form-actions box-footer">
																<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
															</div>
														</div>
													</div>
												</div>
												<?php echo form_close(); ?>
											</div>

										</div>
										<div class="tab-pane current-tab <?php echo $get_animate; ?>"
											id="social-networking" style="display:none;">
											<div class="box-header with-border">
												<h3 class="box-title">
													<?php echo $this->lang->line('xin_e_details_social'); ?>
												</h3>
											</div>
											<div class="box-body pb-2">
												<?php $attributes = array('name' => 'social_networking', 'id' => 'f_social_networking', 'autocomplete' => 'off'); ?>
												<?php $hidden = array('user_id' => $user_id, 'u_basic_info' => 'UPDATE'); ?>
												<?php echo form_open('admin/employees/social_info', $attributes, $hidden); ?>
												<div class="bg-white">
													<div class="row">
														<div class="col-md-6">
															<div class="form-group">
																<label
																	for="facebook_profile"><?php echo $this->lang->line('xin_e_details_fb_profile'); ?></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_e_details_fb_profile'); ?>"
																	name="facebook_link" type="text"
																	value="<?php echo $facebook_link; ?>">
															</div>
														</div>
														<div class="col-md-6">
															<div class="form-group">
																<label
																	for="facebook_profile"><?php echo $this->lang->line('xin_e_details_twit_profile'); ?></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_e_details_twit_profile'); ?>"
																	name="twitter_link" type="text"
																	value="<?php echo $twitter_link; ?>">
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-12">
															<div class="form-group">
																<label
																	for="twitter_profile"><?php echo $this->lang->line('xin_e_details_blogr_profile'); ?></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_e_details_blogr_profile'); ?>"
																	name="blogger_link" type="text"
																	value="<?php echo $blogger_link; ?>">
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-6">
															<div class="form-group">
																<label
																	for="blogger_profile"><?php echo $this->lang->line('xin_e_details_linkd_profile'); ?></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_e_details_linkd_profile'); ?>"
																	name="linkdedin_link" type="text"
																	value="<?php echo $linkdedin_link; ?>">
															</div>
														</div>
														<div class="col-md-6">
															<div class="form-group">
																<label
																	for="blogger_profile"><?php echo $this->lang->line('xin_e_details_gplus_profile'); ?></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_e_details_gplus_profile'); ?>"
																	name="google_plus_link" type="text"
																	value="<?php echo $google_plus_link; ?>">
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-6">
															<div class="form-group">
																<label
																	for="linkdedin_profile"><?php echo $this->lang->line('xin_e_details_insta_profile'); ?></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_e_details_insta_profile'); ?>"
																	name="instagram_link" type="text"
																	value="<?php echo $instagram_link; ?>">
															</div>
														</div>
														<div class="col-md-6">
															<div class="form-group">
																<label
																	for="linkdedin_profile"><?php echo $this->lang->line('xin_e_details_pintrst_profile'); ?></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_e_details_pintrst_profile'); ?>"
																	name="pinterest_link" type="text"
																	value="<?php echo $pinterest_link; ?>">
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-12">
															<div class="form-group">
																<label
																	for="linkdedin_profile"><?php echo $this->lang->line('xin_e_details_utube_profile'); ?></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_e_details_utube_profile'); ?>"
																	name="youtube_link" type="text"
																	value="<?php echo $youtube_link; ?>">
															</div>
														</div>
													</div>
													<div class="form-actions box-footer">
														<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
													</div>
												</div>
												<?php echo form_close(); ?>
											</div>
										</div>
										<div class="tab-pane current-tab <?php echo $get_animate; ?>"
											id="change-password" style="display:none;">
											<div class="box-header with-border">
												<h3 class="box-title">
													<?php echo $this->lang->line('header_change_password'); ?>
												</h3>
											</div>
											<div class="box-body pb-2">
												<?php $attributes = array('name' => 'e_change_password', 'id' => 'e_change_password', 'autocomplete' => 'off'); ?>
												<?php $hidden = array('u_basic_info' => 'UPDATE'); ?>
												<?php echo form_open('admin/employees/change_password', $attributes, $hidden); ?>
												<?php
												$data_usr5 = array(
													'type' => 'hidden',
													'name' => 'user_id',
													'value' => $user_id,
												);
												echo form_input($data_usr5);
												?>
												<div class="row">
													<!-- <div class="col-md-4">
														<div class="form-group">
															<label
																for="old_password"><?php echo $this->lang->line('xin_old_password'); ?></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_old_password'); ?>"
																name="old_password" type="password">
														</div>
													</div> -->
													<div class="col-md-4">
														<div class="form-group">
															<label
																for="new_password"><?php echo $this->lang->line('xin_e_details_enpassword'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_enpassword'); ?>"
																name="new_password" type="password">
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-group">
															<label for="new_password_confirm"
																class="control-label"><?php echo $this->lang->line('xin_e_details_ecnpassword'); ?><i
																	class="hrsale-asterisk">*</i></label>
															<input class="form-control"
																placeholder="<?php echo $this->lang->line('xin_e_details_ecnpassword'); ?>"
																name="new_password_confirm" type="password">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<div class="form-actions">
																<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
															</div>
														</div>
													</div>
												</div>
												<?php echo form_close(); ?>
											</div>
										</div>

										<div class="tab-pane current-tab <?php echo $get_animate; ?>"
											id="security_level" style="display:none;">
											<div class="box">
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_list_all'); ?>
														<?php echo $this->lang->line('xin_esecurity_level_title'); ?>
													</h3>
												</div>
												<div class="box-body">
													<div class="box-datatable table-responsive">
														<table class="table table-striped table-bordered dataTable"
															id="xin_table_security_level" style="width:100%;">
															<thead>
																<tr>
																	<th><?php echo $this->lang->line('xin_action'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_esecurity_level_title'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_doe'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_do_clearance'); ?>
																	</th>
																</tr>
															</thead>
														</table>
													</div>
												</div>
											</div>
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
													<?php echo $this->lang->line('xin_esecurity_level_title'); ?>
												</h3>
											</div>
											<div class="box-body pb-2">
												<?php $attributes = array('name' => 'security_level_info', 'id' => 'security_level_info', 'autocomplete' => 'off'); ?>
												<?php $hidden = array('u_basic_info' => 'UPDATE'); ?>
												<?php echo form_open('admin/employees/add_security_level', $attributes, $hidden); ?>
												<?php
												$data_usr4 = array(
													'type' => 'hidden',
													'name' => 'user_id',
													'value' => $user_id,
												);
												echo form_input($data_usr4);
												?>
												<?php $security_level_list = $this->Xin_model->get_security_level_type(); ?>
												<div class="row">
													<div class="col-md-4">
														<div class="form-group">
															<label
																for="account_title"><?php echo $this->lang->line('xin_esecurity_level_title'); ?>
																<i class="hrsale-asterisk">*</i></label>
															<select class="form-control" name="security_level"
																data-plugin="select_hrm"
																data-placeholder="<?php echo $this->lang->line('xin_esecurity_level_title'); ?>">
																<option value="">
																	<?php echo $this->lang->line('xin_esecurity_level_title'); ?>
																</option>
																<?php foreach ($security_level_list->result() as $sc_level) { ?>
																	<option value="<?php echo $sc_level->type_id ?>">
																		<?php echo $sc_level->name ?>
																	</option>
																<?php } ?>
															</select>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-group">
															<label
																for="account_number"><?php echo $this->lang->line('xin_e_details_doe'); ?></label>
															<input class="form-control date"
																placeholder="<?php echo $this->lang->line('xin_e_details_doe'); ?>"
																name="expiry_date" type="text" value=""
																id="expiry_date">
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-group">
															<label
																for="account_number"><?php echo $this->lang->line('xin_e_details_do_clearance'); ?></label>
															<input class="form-control date"
																placeholder="<?php echo $this->lang->line('xin_e_details_do_clearance'); ?>"
																name="date_of_clearance" type="text" value=""
																id="date_of_clearance">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<div class="form-actions box-footer">
																<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
															</div>
														</div>
													</div>
												</div>
												<?php echo form_close(); ?>
											</div>

										</div>
										<div class="tab-pane current-tab <?php echo $get_animate; ?>" id="contract"
											style="display:none;">
											<div class="box">
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_list_all'); ?>
														<?php echo $this->lang->line('xin_e_details_contracts'); ?>
													</h3>
												</div>
												<div class="box-body">
													<div class="box-datatable table-responsive">
														<table class="table table-striped table-bordered dataTable"
															id="xin_table_contract" style="width:100%;">
															<thead>
																<tr>
																	<th><?php echo $this->lang->line('xin_action'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_duration'); ?>
																	</th>
																	<th><?php echo $this->lang->line('dashboard_designation'); ?>
																	</th>
																	<th><?php echo $this->lang->line('xin_e_details_contract_type'); ?>
																	</th>
																	<th><?php echo $this->lang->line('dashboard_xin_title'); ?>
																	</th>
																</tr>
															</thead>
														</table>
													</div>
												</div>
											</div>
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
													<?php echo $this->lang->line('xin_e_details_contract'); ?>
												</h3>
											</div>
											<div class="box-body pb-2">
												<?php $attributes = array('name' => 'contract_info', 'id' => 'contract_info', 'autocomplete' => 'off'); ?>
												<?php $hidden = array('u_basic_info' => 'UPDATE'); ?>
												<?php echo form_open('admin/employees/contract_info', $attributes, $hidden); ?>
												<?php
												$data_usr4 = array(
													'type' => 'hidden',
													'name' => 'user_id',
													'value' => $user_id,
												);
												echo form_input($data_usr4);
												?>
												<div class="col-md-6">
													<div class="form-group">
														<label for="contract_type_id"
															class=""><?php echo $this->lang->line('xin_e_details_contract_type'); ?>
															<i class="hrsale-asterisk">*</i>
														</label>
														<select class="form-control" name="contract_type_id"
															data-plugin="select_hrm"
															data-placeholder="<?php echo $this->lang->line('xin_select_one'); ?>">
															<option value="">
																<?php echo $this->lang->line('xin_select_one'); ?>
															</option>
															<?php foreach ($all_contract_types as $contract_type) { ?>
																<option
																	value="<?php echo $contract_type->contract_type_id; ?>">
																	<?php echo $contract_type->name; ?>
																</option>
															<?php } ?>
														</select>
													</div>
													<div class="form-group">
														<label class=""
															for="from_date"><?php echo $this->lang->line('xin_e_details_frm_date'); ?>
															<i class="hrsale-asterisk">*</i>
														</label>
														<input type="text" class="form-control sh_cont_date"
															name="from_date"
															placeholder="<?php echo $this->lang->line('xin_e_details_frm_date'); ?>"
															readonly value="">
													</div>
													<div class="form-group">
														<label for="designation_id"
															class=""><?php echo $this->lang->line('dashboard_designation'); ?></label>
														<select class="form-control" name="designation_id"
															data-plugin="select_hrm"
															data-placeholder="<?php echo $this->lang->line('xin_select_one'); ?>">
															<option value="">
																<?php echo $this->lang->line('xin_select_one'); ?>
															</option>
															<?php foreach ($all_designations as $designation) { ?>
																<?php if ($designation_id == $designation->designation_id): ?>
																	<option value="<?php echo $designation->designation_id ?>"
																		<?php if ($designation_id == $designation->designation_id): ?>
																			selected <?php endif; ?>>
																		<?php echo $designation->designation_name ?>
																	</option>
																<?php endif; ?>
															<?php } ?>
														</select>
													</div>
												</div>
												<div class="col-md-6">
													<div class="form-group">
														<label for="title"
															class=""><?php echo $this->lang->line('xin_e_details_contract_title'); ?>
															<i class="hrsale-asterisk">*</i>
														</label>
														<input class="form-control"
															placeholder="<?php echo $this->lang->line('xin_e_details_contract_title'); ?>"
															name="title" type="text" value="" id="title">
													</div>
													<div class="form-group">
														<label
															for="to_date"><?php echo $this->lang->line('xin_e_details_to_date'); ?>
															<i class="hrsale-asterisk">*</i>
														</label>
														<input type="text" class="form-control sh_cont_date"
															name="to_date"
															placeholder="<?php echo $this->lang->line('xin_e_details_to_date'); ?>"
															readonly value="">
													</div>
													<div class="form-group">
														<label
															for="description"><?php echo $this->lang->line('xin_description'); ?></label>
														<textarea class="form-control"
															placeholder="<?php echo $this->lang->line('xin_description'); ?>"
															data-show-counter="1" data-limit="300" name="description"
															cols="30" rows="3" id="description"></textarea>
														<span class="countdown"></span>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<div class="form-actions box-footer">
																<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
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
						</div>
					</div>
				</div>
				<div class="tab-pane" id="xin_profile_picture">
					<div class="box-body">
						<div class="row no-gutters row-bordered row-border-light">
							<div class="col-md-12">
								<div class="tab-content">
									<div class="tab-pane  <?php echo $get_animate; ?> active" id="profile-picture">
										<div class="box-body pb-2">
											<?php $attributes = array('name' => 'profile_picture', 'id' => 'f_profile_picture', 'autocomplete' => 'off'); ?>
											<?php $hidden = array('u_profile_picture' => 'UPDATE'); ?>
											<?php echo form_open_multipart('admin/employees/profile_picture', $attributes, $hidden); ?>
											<?php
											$data_usr = array(
												'type' => 'hidden',
												'name' => 'user_id',
												'id' => 'user_id',
												'value' => $user_id,
											);
											echo form_input($data_usr);
											?>
											<?php
											$data_usr = array(
												'type' => 'hidden',
												'name' => 'session_id',
												'id' => 'session_id',
												'value' => $session['user_id'],
											);
											echo form_input($data_usr);
											?>
											<div class="bg-white">
												<div class="row">
													<div class="col-md-12">
														<div class='form-group'>
															<fieldset class="form-group">
																<label
																	for="logo"><?php echo $this->lang->line('xin_browse'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input type="file" class="form-control-file" id="p_file"
																	name="p_file">
																<small><?php echo $this->lang->line('xin_e_details_picture_type'); ?></small>
															</fieldset>
															<?php if ($profile_picture != '' && $profile_picture != 'no file') { ?>
																<img src="<?php echo base_url() . 'uploads/profile/' . $profile_picture; ?>"
																	width="50px" style="margin-left:20px;" id="u_file">
															<?php } else { ?>
																<?php if ($gender == 'Male') { ?>
																	<?php $de_file = base_url() . 'uploads/profile/default_male.jpg'; ?>
																<?php } else { ?>
																	<?php $de_file = base_url() . 'uploads/profile/default_female.jpg'; ?>
																<?php } ?>
																<img src="<?php echo $de_file; ?>" width="50px"
																	style="margin-left:20px;" id="u_file">
															<?php } ?>
															<?php if ($profile_picture != '' && $profile_picture != 'no file') { ?>
																<br />
																<label>
																	<input type="checkbox" class="minimal" value="1"
																		id="remove_profile_picture"
																		name="remove_profile_picture">
																	<?php echo $this->lang->line('xin_e_details_remove_pic'); ?></span>
																</label>
															<?php } else { ?>
																<div id="remove_file" style="display:none;">
																	<label>
																		<input type="checkbox" class="minimal" value="1"
																			id="remove_profile_picture"
																			name="remove_profile_picture">
																		<?php echo $this->lang->line('xin_e_details_remove_pic'); ?></span>
																	</label>
																</div>
															<?php } ?>
														</div>
													</div>
												</div>
												<div class="form-action box-footer">
													<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
												</div>
											</div>
											<?php echo form_close(); ?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php if (in_array('351', $role_resources_ids)) { ?>
					<div class="tab-pane <?php echo $get_animate; ?>" id="xin_employee_set_salary">
						<div class="card-body">
							<div class="card overflow-hidden">
								<div class="row no-gutters row-bordered row-border-light">
									<div class="col-md-3 pt-0">
										<div class="list-group list-group-flush account-settings-links">
											<a class="salary-tab-list list-group-item list-group-item-action active salary-tab"
												data-toggle="list" href="javascript:void(0);" data-profile="1"
												data-profile-block="salary" aria-expanded="true" id="suser_profile_1">
												<?php echo $this->lang->line('xin_employee_update_salary'); ?>
											</a>
											<a class="salary-tab-list list-group-item list-group-item-action salary-tab"
												data-toggle="list" href="javascript:void(0);" data-profile="2"
												data-profile-block="set_allowances" aria-expanded="true"
												id="suser_profile_2">
												<?php echo $this->lang->line('xin_employee_set_allowances'); ?>
											</a>
											<a class="salary-tab-list list-group-item list-group-item-action salary-tab"
												data-toggle="list" href="javascript:void(0);" data-profile="3"
												data-profile-block="commissions" aria-expanded="true" id="suser_profile_3">
												<?php echo $this->lang->line('xin_hr_commissions'); ?>
											</a>
											<a class="salary-tab-list list-group-item list-group-item-action salary-tab"
												data-toggle="list" href="javascript:void(0);" data-profile="4"
												data-profile-block="loan_deductions" aria-expanded="true"
												id="suser_profile_4">
												<?php echo $this->lang->line('xin_employee_set_loan_deductions'); ?>
											</a>
											<a class="salary-tab-list list-group-item list-group-item-action salary-tab"
												data-toggle="list" href="javascript:void(0);" data-profile="5"
												data-profile-block="statutory_deductions" aria-expanded="true"
												id="suser_profile_5">
												<?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?>
											</a>
											<a class="salary-tab-list list-group-item list-group-item-action salary-tab"
												data-toggle="list" href="javascript:void(0);" data-profile="6"
												data-profile-block="other_payment" aria-expanded="true"
												id="suser_profile_6">
												<?php echo $this->lang->line('xin_employee_set_other_payment'); ?>
											</a>
											<!-- <a class="salary-tab-list list-group-item list-group-item-action salary-tab"
												data-toggle="list" href="javascript:void(0);" data-profile="7"
												data-profile-block="overtime" aria-expanded="true"
												id="suser_profile_7">
												<?php echo $this->lang->line('dashboard_overtime'); ?>
											</a> -->
											<a class="salary-tab-list list-group-item list-group-item-action salary-tab"
												data-toggle="list" href="javascript:void(0);" data-profile="8"
												data-profile-block="contribution" aria-expanded="true" id="suser_profile_8">
												Contributions
											</a>
											<a class="salary-tab-list list-group-item list-group-item-action salary-tab"
												data-toggle="list" href="javascript:void(0);" data-profile="8"
												data-profile-block="share_options" aria-expanded="true"
												id="suser_profile_9">
												Share Options
											</a>
										</div>
									</div>
									<div class="col-md-9">
										<div class="tab-content active">
											<div class="tab-pane <?php echo $get_animate; ?> salary-current-tab active"
												id="salary">
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_employee_update_salary'); ?>
													</h3>
												</div>
												<div class="box-body pb-2">
													<?php $attributes = array('name' => 'employee_update_salary', 'id' => 'employee_update_salary', 'autocomplete' => 'off'); ?>
													<?php $hidden = array('user_id' => $user_id, 'u_basic_info' => 'UPDATE'); ?>
													<?php echo form_open('admin/employees/update_salary_option', $attributes, $hidden); ?>
													<div class="bg-white">
														<div class="row">
															<div class="col-md-4">
																<div class="form-group">
																	<label for="basic_salary">
																		<?php echo $this->lang->line('xin_salary_title'); ?>
																		<i class="hrsale-asterisk">*</i>
																	</label>
																	<input class="form-control basic_salary"
																		placeholder="<?php echo $this->lang->line('xin_salary_title'); ?>"
																		name="basic_salary" type="text"
																		value="<?php echo $basic_salary; ?>">
																</div>
															</div>
															<div class="col-md-4">
																<div class="form-group">
																	<label for="wages_type">
																		<?php echo $this->lang->line('xin_employee_type_wages'); ?>
																		<i class="hrsale-asterisk">*</i>
																	</label>
																	<select name="wages_type" id="wages_type"
																		class="form-control">
																		<option value="" disabled selected>
																			<?php echo $this->lang->line('xin_select_one'); ?>
																		</option>
																		<option value="1" <?= ($wages_type == 1) ? 'selected' : '' ?>>
																			Monthly Rate
																		</option>
																		<option value="2" <?= ($wages_type == 2) ? 'selected' : '' ?>>
																			Hourly Rate
																		</option>
																	</select>
																</div>
															</div>
															<div class="col-md-4">
																<div class="form-group">
																	<label for="calculation_type">
																		Calculation Type
																	</label>
																	<i class="hrsale-asterisk">*</i>

																	<select name="calculation_type" id="calculation_type"
																		class="form-control">
																		<option value="" disabled selected>
																			<?php echo $this->lang->line('xin_select_one'); ?>
																		</option>
																		<option value="1" <?= ($calculation_type == 1) ? 'selected' : '' ?>>
																			Monthly Calculation
																		</option>
																		<option value="2" <?= ($calculation_type == 2) ? 'selected' : '' ?>>
																			Worked Days Calculation
																		</option>
																	</select>
																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="form-actions box-footer">
																		<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<?php echo form_close(); ?>
												</div>
												<div class="box-body pb-2 mt-1">
													<?php
													$attributes = array('name' => 'employee_salary_breakdown', 'id' => 'employee_salary_breakdown', 'autocomplete' => 'off');
													$hidden = array('user_id' => $user_id);
													echo form_open('admin/employees/update_salary_breakdown', $attributes, $hidden);
													?>

													<div class="bg-white p-3">

														<h4>Salary Breakdown</h4>

														<table class="table table-bordered" id="salary_breakdown_table">
															<thead>
																<tr>
																	<th>Title</th>
																	<th>Amount</th>
																	<th width="80">Action</th>
																</tr>
															</thead>
															<tbody>

																<?php if (!empty($salary_breakdown)) {
																	$breakDownTotal = 0; ?>

																	<?php foreach ($salary_breakdown as $row) { ?>
																		<tr>
																			<td>
																				<input type="hidden" name="row_id[]"
																					value="<?= $row->id ?>">
																				<input type="text" name="title[]"
																					class="form-control" value="<?= $row->title ?>"
																					placeholder="Title">
																			</td>
																			<td>
																				<input type="text" name="amount[]"
																					class="form-control amount"
																					value="<?= $row->amount ?>"
																					placeholder="Amount">
																			</td>
																			<td>
																				<button type="button"
																					class="btn btn-danger remove_row">
																					<i class="fa fa-trash"></i>
																				</button>
																			</td>
																		</tr>
																		<?php $breakDownTotal += $row->amount;
																	} ?>

																<?php } else { ?>

																	<tr>
																		<td>
																			<input type="hidden" name="row_id[]" value="">
																			<input type="text" name="title[]"
																				class="form-control" placeholder="Title">
																		</td>
																		<td>
																			<input type="text" name="amount[]"
																				class="form-control amount"
																				placeholder="Amount">
																		</td>
																		<td>
																			<button type="button"
																				class="btn btn-danger remove_row">
																				<i class="fa fa-trash"></i>
																			</button>

																		</td>
																	</tr>

																<?php } ?>
																<tr>
																	<td>
																		<input type="text" class="form-control"
																			value="Total" readonly>
																	</td>
																	<td colspan="2">
																		<input type="text" name="breakDownTotal"
																			class="form-control " placeholder="Amount"
																			value="<?= $breakDownTotal ?>"
																			id="breakDownTotal" readonly>
																	</td>
																</tr>
															</tbody>
														</table>

														<button type="submit" class="btn btn-primary">
															<i class="fa fa-save"></i> Save Breakdown
														</button>
														<button type="button" class="btn btn-success add_row">
															<i class="fa fa-plus"></i>
														</button>
													</div>

													<?php echo form_close(); ?>
												</div>
											</div>
											<div class="tab-pane <?php echo $get_animate; ?> salary-current-tab"
												id="set_allowances">
												<div class="box">
													<div class="box-header with-border">
														<h3 class="box-title">
															<?php echo $this->lang->line('xin_list_all'); ?>
															<?php echo $this->lang->line('xin_employee_set_allowances'); ?>
														</h3>
													</div>
													<div class="box-body">
														<div class="box-datatable table-responsive">
															<table class="table table-striped table-bordered dataTable"
																id="xin_table_all_allowances" style="width:100%;">
																<thead>
																	<tr>
																		<th>
																			<?php echo $this->lang->line('xin_action'); ?>
																		</th>
																		<th>
																			<?php echo $this->lang->line('dashboard_xin_title'); ?>
																		</th>
																		<th>
																			Month
																		</th>
																		<th>
																			Rate/Amount
																		</th>
																		<th>
																			Decrease on Absence
																			<i class="fa fa-info-circle"
																				title="If enabled, the allowance will be decreased from the salary if the employee is absent on any day of the month."
																				data-toggle="tooltip" data-placement="right"
																				aria-hidden="true" style="z-index: 999;">
																		</th>
																	</tr>
																</thead>
															</table>
														</div>
													</div>
												</div>

												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_employee_set_allowances'); ?>
													</h3>
												</div>
												<!--Recurring Allowance -->
												<div class="box-body pb-2 border-bottom">
													<?php $attributes = array('name' => 'employee_update_recurring_allowance', 'id' => 'employee_update_recurring_allowance', 'autocomplete' => 'off'); ?>
													<?php $hidden = array('u_basic_info' => 'UPDATE'); ?>
													<?php echo form_open('admin/employees/employee_recurring_allowance', $attributes, $hidden); ?>
													<?php
													$data_usr4 = array(
														'type' => 'hidden',
														'name' => 'user_id',
														'value' => $user_id,
													);
													echo form_input($data_usr4);
													?>
													<div class="row align-items-start">
														<div class="col-md-4">
															<div class="form-group">
																<label for="rec_allowance">
																	Recurring Allowance
																	<i class="hrsale-asterisk">*</i>
																</label>
																<select name="rec_allowance" id="rec_allowance"
																	class="form-control" data-plugin="select_hrm">
																	<?php if ($recurring_allowances):
																		foreach ($recurring_allowances as $r_allowance): ?>
																			<option
																				value="<?php echo $r_allowance->allowance_id ?>">
																				<?php echo $r_allowance->allowance_name ?>
																			</option>
																		<?php endforeach;
																	endif; ?>
																	<option value="other">Other</option>
																</select>
															</div>
														</div>
														<div class="col-md-4" id="recurring_other_allowance_field">
															<div class="form-group">
																<label for="recurring_other_allowance">
																	Other Allowance Title
																</label>
																<input class="form-control"
																	placeholder="Other Allowance Title"
																	name="recurring_other_allowance" type="text" value=""
																	id="recurring_other_allowance">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="recurring_allowance_amount">
																	Rate/Amount
																	<i class="hrsale-asterisk">*</i>
																</label>
																<input class="form-control" placeholder="Rate/Amount"
																	name="recurring_allowance_amount" type="text" value=""
																	id="recurring_allowance_amount">
															</div>
														</div>
														<div class="col-md-4 d-flex flex-column">
															<label for="is_fixed">
																₹ Is Fixed
																<i class="fa fa-info-circle"
																	title="If enabled, the allowance will be treated as a fixed amount and will not be calculated based on the employee's salary. If disabled, the allowance will be calculated as a percentage of the employee's basic salary."
																	data-toggle="tooltip" data-placement="right"
																	aria-hidden="true" style="z-index: 999;">
																</i>
															</label>
															<label class="switch">
																<input type="checkbox" id="is_fixed" name="is_fixed">
																<span class="slider"></span>
															</label>
														</div>
														<div class="col-md-4 d-flex flex-column">
															<div class="form-group">
																<label for="r_deduct_allowance">
																	Decrease Allowance on Absence
																	<i class="fa fa-info-circle"
																		title="If enabled, the allowance will be decreased from the salary if the employee is absent on any day of the month."
																		data-toggle="tooltip" data-placement="right"
																		aria-hidden="true" style="z-index: 999;">
																	</i>
																</label>

																<label class="switch">
																	<input type="checkbox" id="r_deduct_allowance"
																		name="deduct_allowance">
																	<span class="slider"></span>
																</label>
															</div>
														</div>
														<div class="col-md-12">
															<div class="form-group">
																<div class="box-footer hrsale-salary-button">
																	<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
																</div>
															</div>
														</div>
													</div>
													<?php echo form_close(); ?>
												</div>

												<!--Ad Hoc Allowance -->
												<div class="box-body pb-2">
													<?php $attributes = array('name' => 'employee_update_adhoc_allowance', 'id' => 'employee_update_adhoc_allowance', 'autocomplete' => 'off'); ?>
													<?php $hidden = array('u_basic_info' => 'UPDATE'); ?>
													<?php echo form_open('admin/employees/employee_adhoc_allowance', $attributes, $hidden); ?>
													<?php
													$data_usr4 = array(
														'type' => 'hidden',
														'name' => 'user_id',
														'value' => $user_id,
													);
													echo form_input($data_usr4);
													?>
													<div class="row align-items-start">
														<div class="col-md-4">
															<div class="form-group">
																<label for="adhoc_allowance">Ad Hoc Allowance</label>
																<select name="adhoc_allowance" id="adhoc_allowance"
																	class="form-control" data-plugin="select_hrm">
																	<?php if ($adhoc_allowances):
																		foreach ($adhoc_allowances as $ad_allowance): ?>
																			<option
																				value="<?php echo $ad_allowance->allowance_id ?>">
																				<?php echo $ad_allowance->allowance_name ?>
																			</option>
																		<?php endforeach;
																	endif; ?>
																	<option value="other">Other</option>
																</select>
															</div>
														</div>
														<div class="col-md-4" id="adhoc_other_allowance_field">
															<div class="form-group">
																<label for="adhoc_other_allowance">Other Allowance
																	Title</label>
																<input class="form-control"
																	placeholder="Other Allowance Title"
																	name="adhoc_other_allowance" type="text" value=""
																	id="adhoc_other_allowance">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="adhoc_allowance_amount">
																	Rate/Amount
																	<i class="hrsale-asterisk">*</i>
																</label>
																<input class="form-control" placeholder="Rate/Amount"
																	name="adhoc_allowance_amount" type="text" value=""
																	id="adhoc_allowance_amount">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="allowance_month">Month</label>
																<input class="form-control month_year" placeholder=""
																	name="allowance_month" type="text"
																	value="<?php echo date('m-Y') ?>" id="allowance_month"
																	readonly>
															</div>
														</div>
														<div class="col-md-4 d-flex flex-column">
															<label for="is_fixed">
																₹ Is Fixed
																<i class="fa fa-info-circle"
																	title="If enabled, the allowance will be treated as a fixed amount and will not be calculated based on the employee's salary. If disabled, the allowance will be calculated as a percentage of the employee's basic salary."
																	data-toggle="tooltip" data-placement="right"
																	aria-hidden="true" style="z-index: 999;">
																</i>
															</label>
															<label class="switch">
																<input type="checkbox" id="is_fixed" name="is_fixed">
																<span class="slider"></span>
															</label>
														</div>
														<div class="col-md-4 d-flex flex-column">
															<div class="form-group">
																<label for="r_deduct_allowance">
																	Decrease Allowance on Absence
																	<i class="fa fa-info-circle"
																		title="If enabled, the allowance will be decreased from the salary if the employee is absent on any day of the month."
																		data-toggle="tooltip" data-placement="right"
																		aria-hidden="true" style="z-index: 999;">
																	</i>
																</label>

																<label class="switch">
																	<input type="checkbox" id="a_deduct_allowance"
																		name="deduct_allowance">
																	<span class="slider"></span>
																</label>
															</div>
														</div>
														<div class="col-md-12">
															<div class="form-group">
																<div class="box-footer hrsale-salary-button">
																	<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-12">
															<div class="form-group">
																<div class="form-actions box-footer"> &nbsp;</div>
															</div>
														</div>
													</div>
													<?php echo form_close(); ?>
												</div>

											</div>
											<div class="tab-pane <?php echo $get_animate; ?> salary-current-tab"
												id="commissions" style="display:none;">
												<div class="box">
													<div class="box-header with-border">
														<h3 class="box-title">
															<?php echo $this->lang->line('xin_list_all'); ?>
															<?php echo $this->lang->line('xin_hr_commissions'); ?>
														</h3>
													</div>
													<div class="box-body">
														<div class="box-datatable table-responsive">
															<table class="table table-striped table-bordered dataTable"
																id="xin_table_all_commissions" style="width:100%;">
																<thead>
																	<tr>
																		<th><?php echo $this->lang->line('xin_action'); ?>
																		</th>
																		<th><?php echo $this->lang->line('dashboard_xin_title'); ?>
																		</th>
																		<th>Commission Date</th>
																		<th>Rate/Amount
																		</th>
																	</tr>
																</thead>
															</table>
														</div>
													</div>
												</div>
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_hr_commissions'); ?>
													</h3>
												</div>
												<div class="box-body pb-2">
													<?php $attributes = array('name' => 'employee_update_commissions', 'id' => 'employee_update_commissions', 'autocomplete' => 'off'); ?>
													<?php $hidden = array('u_basic_info' => 'UPDATE'); ?>
													<?php echo form_open('admin/employees/employee_commissions_option', $attributes, $hidden); ?>
													<?php
													$data_usr4 = array(
														'type' => 'hidden',
														'name' => 'user_id',
														'value' => $user_id,
													);
													echo form_input($data_usr4);
													?>
													<div class="row">
														<div class="col-md-3">
															<div class="form-group">
																<label for="commission_type">Commission Type<i
																		class="hrsale-asterisk">*</i></label>
																<select name="commission_type" id="commission_type"
																	class="form-control" data-plugin="select_hrm">
																	<?php if ($commission_types):
																		foreach ($commission_types as $comm): ?>
																			<option value="<?php echo $comm->commission_id ?>">
																				<?php echo $comm->commission_name ?>
																			</option>
																		<?php endforeach;
																	endif; ?>
																</select>
															</div>
														</div>
														<div class="col-md-3">
															<div class="form-group">
																<label for="commission_date">Date</label>
																<input class="form-control cont_date"
																	placeholder="Commission date" name="commission_date"
																	type="text" value="" id="commission_date" readonly>
															</div>
														</div>
														<div class="col-md-3">
															<div class="form-group">
																<label for="commission_amount">Rate/Amount<i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control" placeholder="Rate/Amount"
																	name="commission_amount" type="text" value=""
																	id="commission_amount">
															</div>
														</div>
														<div class="col-md-3">
															<label>
																<input type="checkbox" class="minimal" value="1"
																	name="is_fixed">
																<span>₹ Is Fixed</span>
															</label>
														</div>
														<div class="col-md-1">
															<div class="form-group">
																<div class="box-footer hrsale-salary-button">
																	<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-12">
															<div class="form-group">
																<div class="form-actions box-footer"> &nbsp;</div>
															</div>
														</div>
													</div>
													<?php echo form_close(); ?>
												</div>

											</div>
											<div class="tab-pane <?php echo $get_animate; ?> salary-current-tab"
												id="loan_deductions" style="display:none;">
												<div class="box">
													<div class="box-header with-border">
														<h3 class="box-title">
															<?php echo $this->lang->line('xin_list_all'); ?>
															<?php echo $this->lang->line('xin_employee_set_loan_deductions'); ?>
														</h3>
													</div>
													<div class="box-body">
														<div class="box-datatable table-responsive">
															<table class="table table-striped table-bordered dataTable"
																id="xin_table_all_deductions" style="width:100%;">
																<thead>
																	<tr>
																		<th><?php echo $this->lang->line('xin_action'); ?>
																		</th>
																		<th><?php echo $this->lang->line('xin_employee_set_loan_deductions'); ?>
																		</th>
																		<th><?php echo $this->lang->line('xin_employee_monthly_installment_title'); ?>
																		</th>
																		<th><?php echo $this->lang->line('xin_employee_loan_time'); ?>
																		</th>
																	</tr>
																</thead>
															</table>
														</div>
													</div>
												</div>
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_employee_set_loan_deductions'); ?>
													</h3>
												</div>
												<div class="box-body pb-2">
													<?php $attributes = array('name' => 'add_loan_info', 'id' => 'add_loan_info', 'autocomplete' => 'off'); ?>
													<?php $hidden = array('u_basic_info' => 'UPDATE'); ?>
													<?php echo form_open('admin/employees/employee_loan_info', $attributes, $hidden); ?>
													<?php
													$data_usr4 = array(
														'type' => 'hidden',
														'name' => 'user_id',
														'value' => $user_id,
													);
													echo form_input($data_usr4);
													?>
													<div class="row">
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="loan_options"><?php echo $this->lang->line('xin_salary_loan_options'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<select name="loan_options" id="loan_options"
																	class="form-control" data-plugin="select_hrm">
																	<option value="1">
																		<?php echo $this->lang->line('xin_loan_ssc_title'); ?>
																	</option>
																	<option value="2">
																		<?php echo $this->lang->line('xin_loan_hdmf_title'); ?>
																	</option>
																	<option value="0">
																		<?php echo $this->lang->line('xin_loan_other_sd_title'); ?>
																	</option>
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="month_year"><?php echo $this->lang->line('dashboard_xin_title'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('dashboard_xin_title'); ?>"
																	name="loan_deduction_title" type="text">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="edu_role"><?php echo $this->lang->line('xin_employee_monthly_installment_title'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_employee_monthly_installment_title'); ?>"
																	name="monthly_installment" type="text"
																	id="m_monthly_installment">
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-6">
															<div class="form-group">
																<label
																	for="month_year"><?php echo $this->lang->line('xin_start_date'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control loan_date"
																	placeholder="<?php echo $this->lang->line('xin_start_date'); ?>"
																	readonly="readonly" name="start_date" type="text">
															</div>
														</div>
														<div class="col-md-6">
															<div class="form-group">
																<label
																	for="end_date"><?php echo $this->lang->line('xin_end_date'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control loan_date" readonly="readonly"
																	placeholder="<?php echo $this->lang->line('xin_end_date'); ?>"
																	name="end_date" type="text">
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-12">
															<div class="form-group">
																<label
																	for="description"><?php echo $this->lang->line('xin_reason'); ?></label>
																<textarea class="form-control textarea"
																	placeholder="<?php echo $this->lang->line('xin_reason'); ?>"
																	name="reason" cols="30" rows="2"
																	id="reason2"></textarea>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-12">
															<div class="form-group">
																<div class="form-actions box-footer">
																	<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
																</div>
															</div>
														</div>
													</div>
													<?php echo form_close(); ?>
												</div>

											</div>
											<div class="tab-pane <?php echo $get_animate; ?> salary-current-tab"
												id="statutory_deductions" style="display:none;">
												<div class="box">
													<div class="box-header with-border">
														<h3 class="box-title">
															<?php echo $this->lang->line('xin_list_all'); ?>
															<?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?>
														</h3>
													</div>
													<div class="box-body">
														<div class="box-datatable table-responsive">
															<table class="table table-striped table-bordered dataTable"
																id="xin_table_all_statutory_deductions" style="width:100%;">
																<thead>
																	<tr>
																		<th><?php echo $this->lang->line('xin_action'); ?>
																		</th>
																		<th><?php echo $this->lang->line('xin_salary_sd_options'); ?>
																		</th>
																		<th><?php echo $this->lang->line('dashboard_xin_title'); ?>
																		</th>
																		<th><?php echo $this->lang->line('xin_amount'); ?>
																		</th>
																	</tr>
																</thead>
															</table>
														</div>
													</div>
												</div>
												<div class="box">
													<div class="box-header with-border">
														<h3 class="box-title">
															<?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?>
														</h3>
													</div>
													<div class="box-body">
														<?php $attributes = array('name' => 'statutory_deductions_info', 'id' => 'statutory_deductions_info', 'autocomplete' => 'off'); ?>
														<?php $hidden = array('u_basic_info' => 'UPDATE'); ?>
														<?php echo form_open('admin/employees/set_statutory_deductions', $attributes, $hidden); ?>
														<?php
														$data_usr4 = array(
															'type' => 'hidden',
															'name' => 'user_id',
															'value' => $user_id,
														);
														echo form_input($data_usr4);
														?>
														<div class="row">
															<div class="col-md-4">
																<div class="form-group">
																	<label for="statutory_options">
																		<?php echo $this->lang->line('xin_salary_sd_options'); ?>
																		<i class="hrsale-asterisk">*</i>
																	</label>
																	<select name="statutory_options" id="statutory_options"
																		class="form-control" data-plugin="select_hrm">
																		<option value="1">
																			<?php echo $this->lang->line('xin_sd_ssc_title'); ?>
																		</option>
																		<option value="2">
																			<?php echo $this->lang->line('xin_sd_phic_title'); ?>
																		</option>
																		<option value="3">
																			<?php echo $this->lang->line('xin_sd_hdmf_title'); ?>
																		</option>
																		<option value="4">
																			<?php echo $this->lang->line('xin_sd_wht_title'); ?>
																		</option>
																		<option value="5">
																			ESIC
																		</option>
																		<option value="6">
																			TDS
																		</option>
																		<option value="7">
																			PF
																		</option>
																		<option value="8">
																			PT
																		</option>
																		<option value="0">
																			<?php echo $this->lang->line('xin_sd_other_sd_title'); ?>
																		</option>
																	</select>
																</div>
															</div>
															<div class="col-md-4">
																<div class="form-group">
																	<label for="title">
																		<?php echo $this->lang->line('dashboard_xin_title'); ?>
																		<i class="hrsale-asterisk">*</i>
																	</label>
																	<input class="form-control"
																		placeholder="<?php echo $this->lang->line('dashboard_xin_title'); ?>"
																		name="title" type="text" value="" id="sd_title">
																</div>
															</div>
															<div class="col-md-4" id="amount_field_container">
																<div class="form-group">
																	<label for="amount">
																		<?php echo $this->lang->line('xin_amount'); ?>
																		<?php if ($system[0]->statutory_fixed != 'yes'): ?>
																			(%) <?php endif; ?>
																		<i class="hrsale-asterisk">*</i>
																	</label>
																	<input class="form-control"
																		placeholder="<?php echo $this->lang->line('xin_amount'); ?>"
																		name="amount" type="text" value="" id="amount">
																</div>
															</div>
															<div class="col-md-4" id="st_is_fixed_container">
																<label for="is_fixed">
																	₹ Is Fixed
																	<i class="fa fa-info-circle"
																		title="If enabled, the deduction will be treated as a fixed amount and will not be calculated based on the employee's salary. If disabled, the deduction will be calculated as a percentage of the employee's basic salary."
																		data-toggle="tooltip" data-placement="right"
																		aria-hidden="true" style="z-index: 999;">
																	</i>
																</label>
																<label class="switch">
																	<input type="checkbox" id="is_fixed" name="is_fixed">
																	<span class="slider"></span>
																</label>
															</div>
															<div class="col-md-4 d-flex flex-column">
																<div class="form-group">
																	<label for="decrease_deduction">
																		Decrease Deduction on Absence
																		<i class="fa fa-info-circle"
																			title="If enabled, the deduction will be applied if the employee is absent on any day of the month."
																			data-toggle="tooltip" data-placement="right"
																			aria-hidden="true" style="z-index: 999;">
																		</i>
																	</label>

																	<label class="switch">
																		<input type="checkbox" id="decrease_deduction"
																			name="decrease_deduction">
																		<span class="slider"></span>
																	</label>
																</div>
															</div>
															<div class="col-md-12">
																<div class="form-group">
																	<div class="box-footer hrsale-salary-button">
																		<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
																	</div>
																</div>
															</div>
														</div>
														<?php echo form_close(); ?>
													</div>
												</div>
											</div>
											<div class="tab-pane <?php echo $get_animate; ?> salary-current-tab"
												id="other_payment" style="display:none;">
												<div class="box">
													<div class="box-header with-border">
														<h3 class="box-title">
															<?php echo $this->lang->line('xin_list_all'); ?>
															<?php echo $this->lang->line('xin_employee_set_other_payment'); ?>
														</h3>
													</div>
													<div class="box-body">
														<div class="box-datatable table-responsive">
															<table class="table table-striped table-bordered dataTable"
																id="xin_table_all_other_payments" style="width:100%;">
																<thead>
																	<tr>
																		<th><?php echo $this->lang->line('xin_action'); ?>
																		</th>
																		<th><?php echo $this->lang->line('dashboard_xin_title'); ?>
																		</th>
																		<th><?php echo $this->lang->line('xin_amount'); ?>
																		</th>
																	</tr>
																</thead>
															</table>
														</div>
													</div>
												</div>
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_employee_set_other_payment'); ?>
													</h3>
												</div>
												<div class="box-body pb-2">
													<?php $attributes = array('name' => 'other_payments_info', 'id' => 'other_payments_info', 'autocomplete' => 'off'); ?>
													<?php $hidden = array('u_basic_info' => 'UPDATE'); ?>
													<?php echo form_open('admin/employees/set_other_payments', $attributes, $hidden); ?>
													<?php
													$data_usr4 = array(
														'type' => 'hidden',
														'name' => 'user_id',
														'value' => $user_id,
													);
													echo form_input($data_usr4);
													?>
													<div class="row">
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="title"><?php echo $this->lang->line('dashboard_xin_title'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('dashboard_xin_title'); ?>"
																	name="title" type="text" value="" id="title">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="amount"><?php echo $this->lang->line('xin_amount'); ?><i
																		class="hrsale-asterisk">*</i></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_amount'); ?>"
																	name="amount" type="text" value="" id="amount">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<div class="box-footer hrsale-salary-button">
																	<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-12">
															<div class="form-group">
																<div class="form-actions box-footer">&nbsp;</div>
															</div>
														</div>
													</div>
													<?php echo form_close(); ?>
												</div>

											</div>
											<!-- <div class="tab-pane <?php echo $get_animate; ?> salary-current-tab"
												id="overtime" style="display:none;">

												<div class="box-header with-border">
													<h3 class="box-title">
														Add Extra Hours in Overtime
													</h3>
												</div>
												<div class="box-body pb-2">
													<?php
													$attributes = array('name' => 'extra_hours_form', 'id' => 'extra_hours_form', 'autocomplete' => 'off');
													echo form_open('', $attributes);
													?>

													<?php
													echo form_hidden('user_id', $user_id);
													?>

													<div class="row">
														<div class="col-md-4">
															<div class="form-group">
																<label for="extra_hours">Extra Hours</label>
																<label class="switch">
																	<input type="checkbox" id="extra_hours" name="extra_hours"
																		<?php if (isset($extra_hours_status) && $extra_hours_status == 1)
																			echo "checked"; ?>>
																	<span class="slider"></span>
																</label>
															</div>
														</div>
													</div>

													<?php echo form_close(); ?>
												</div>
												<hr>
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('dashboard_overtime'); ?> </h3>
												</div>
												<div class="box-body pb-2">
													<?php $attributes = array('name' => 'overtime_info', 'id' => 'overtime_info', 'autocomplete' => 'off'); ?>
													<?php $hidden = array('u_basic_info' => 'UPDATE'); ?>
													<?php echo form_open('admin/employees/set_overtime', $attributes, $hidden); ?>
													<?php
													$data_usr4 = array(
														'type' => 'hidden',
														'name' => 'user_id',
														'value' => $user_id,
													);
													echo form_input($data_usr4);
													?>
													<div class="row">
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="overtime_rate_type"><?php echo $this->lang->line('xin_employee_overtime_rate'); ?>
																	Type </label>
																<select name="overtime_rate_type" id="overtime_rate_type"
																	class="form-control" data-plugin="select_hrm"
																	data-placeholder="Overtime Rate Type">
																	<option value="">Select Rate Type</option>
																	<option value="1"
																		<?php if ($overtime_rate)
																			echo ($overtime_rate->overtime_rate_type == 1) ? 'selected' : ''; ?>>
																		Percentage (x times basic pay)</option>
																	<option value="2"
																		<?php if ($overtime_rate)
																			echo ($overtime_rate->overtime_rate_type == 2) ? 'selected' : ''; ?>>
																		Amount</option>
																</select>

															</div>
														</div>

														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="overtime_rate"><?php echo $this->lang->line('xin_employee_overtime_rate'); ?>
																	<i class="fa fa-info-circle"
																		title="Hourly basic rate of pay for monthly-rated employees is calculated as - (12 x monthly basic rate of pay) / (52 x 44). By Default overtime rate is set as 1.5x(times) basic rate of pay."
																		data-toggle="tooltip" data-placement="right"
																		aria-hidden="true"
																		style="z-index: 999;"></i></label>
																<input class="form-control"
																	placeholder="<?php echo $this->lang->line('xin_employee_overtime_rate'); ?>"
																	name="overtime_rate" type="text" id="overtime_rate"
																	value="<?php if ($overtime_rate)
																		echo $overtime_rate->overtime_rate; ?>">
															</div>
														</div>

														<div class="col-md-4">
															<div class="form-group">
																<label for="overtime_rate_amount">Amount</label>
																<input class="form-control" placeholder="Rate of Pay"
																	name="overtime_rate_amount" type="text"
																	value="<?php if ($overtime_rate)
																		echo $overtime_rate->overtime_pay_rate; ?>"
																	id="overtime_rate_amount" readonly>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-12">
															<div class="form-group">
																<div class="form-actions box-footer">
																	<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
																</div>
															</div>
														</div>
													</div>
													<?php echo form_close(); ?>
												</div>

											</div> -->
											<div class="tab-pane <?php echo $get_animate; ?> salary-current-tab active"
												id="contribution" style="display:none;">
												<div class="box-header with-border">
													<h3 class="box-title"> Contributions </h3>
												</div>
												<div class="box-body pb-2">
													<?php $attributes = array('name' => 'employee_update_contribution', 'id' => 'employee_update_contribution', 'autocomplete' => 'off'); ?>
													<?php $hidden = array('user_id' => $user_id, 'u_basic_info' => 'UPDATE'); ?>
													<?php echo form_open('admin/employees/update_contribution', $attributes, $hidden); ?>
													<div class="bg-white">
														<div class="row">
															<div class="col-md-6">
																<div class="form-group">
																	<label for="shgcontribution">Self-Help Group
																		Contribution</label>
																	<select name="shgcontribution" id="shgcontribution"
																		class="form-control" data-plugin="select_hrm">
																		<option value="">N/A</option>
																		<?php foreach ($contributions as $c) { ?>
																			<option value="<?php echo $c->id ?>" <?php if ($eSHGContribution):
																				   echo ($eSHGContribution->contribution_id == $c->id) ? 'selected' : '';
																			   endif; ?>>
																				<?php echo $c->contribution ?>
																			</option>
																		<?php } ?>
																	</select>
																</div>
															</div>
															<div class="col-md-6">
																<div class="form-group">
																	<label for="ashgcontribution">Additional Self-Help Group
																		Contribution</label>
																	<select name="ashgcontribution" id="ashgcontribution"
																		class="form-control" data-plugin="select_hrm">
																		<option value="">N/A</option>
																		<?php foreach ($contributions as $c) { ?>
																			<option value="<?php echo $c->id ?>" <?php if ($eASHGContribution):
																				   echo ($eASHGContribution->contribution_id == $c->id) ? 'selected' : '';
																			   endif; ?>>
																				<?php echo $c->contribution ?>
																			</option>
																		<?php } ?>
																	</select>
																</div>
															</div>

														</div>
														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="form-actions box-footer">
																		<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<?php echo form_close(); ?>
												</div>
											</div>
											<div class="tab-pane <?php echo $get_animate; ?> salary-current-tab active"
												id="share_options" style="display:none;">
												<div class="box">
													<div class="box-header with-border">
														<h3 class="box-title">
															<?php echo $this->lang->line('xin_list_all'); ?> Share Options
														</h3>
													</div>
													<div class="box-body">
														<div class="box-datatable table-responsive">
															<table class="table table-striped table-bordered dataTable"
																id="xin_table_emp_shares" style="width:100%;">
																<thead>
																	<tr>
																		<th>Company</th>
																		<th>Scheme</th>
																		<th>Plan</th>
																		<th>Grant Date</th>
																		<th>Excercise Date</th>
																		<th>Price at Excercise Date</th>
																		<th>No. of Shares</th>
																	</tr>
																</thead>
															</table>
														</div>
													</div>
												</div>

												<div class="box-header with-border">
													<h3 class="box-title"> Share Options </h3>
												</div>
												<div class="box-body pb-2">
													<?php $attributes = array('name' => 'employee_share_options', 'id' => 'employee_share_options', 'autocomplete' => 'off'); ?>
													<?php $hidden = array('user_id' => $user_id, 'u_basic_info' => 'UPDATE'); ?>
													<?php echo form_open('admin/employees/share_options', $attributes, $hidden); ?>
													<div class="bg-white">
														<div class="row">
															<div class="col-md-4">
																<div class="form-group">
																	<label for="so_company">Company</label>
																	<select name="so_company" id="so_company"
																		class="form-control" data-plugin="select_hrm"
																		data-placeholder="<?php echo $this->lang->line('module_company_title'); ?>">
																		<option value="">Select Company</option>
																		<?php foreach ($get_all_companies as $company) { ?>
																			<option value="<?php echo $company->company_id; ?>">
																				<?php echo $company->name; ?>
																			</option>
																		<?php } ?>
																	</select>
																</div>
															</div>

															<div class="col-md-4">
																<div class="form-group">
																	<label for="so_scheme">Share Option Scheme</label>
																	<select name="so_scheme" id="so_scheme"
																		class="form-control" data-plugin="select_hrm"
																		data-placeholder="Share Option Scheme">
																		<option value="">Select Scheme</option>
																		<?php foreach ($share_option_schemes as $s) { ?>
																			<option value="<?php echo $s->id; ?>">
																				<?php echo $s->scheme_shortname; ?>
																			</option>
																		<?php } ?>
																	</select>
																</div>
															</div>
															<div class="col-md-4">
																<div class="form-group">
																	<label for="so_scheme_plan">Type of Plan</label>
																	<select name="so_scheme_plan" id="so_scheme_plan"
																		class="form-control" data-plugin="select_hrm"
																		data-placeholder="Share option plan">
																		<option value="">Select Plan</option>
																		<option value="1">ESOP</option>
																		<option value="2">ESOW</option>
																	</select>
																</div>
															</div>
														</div>

														<div class="row">

															<div class="col-md-4">
																<div class="form-group">
																	<label for="so_date_of_grant">Date of Grant</label>
																	<input class="form-control sh_cont_date"
																		placeholder="Date of Share Grant"
																		name="so_date_of_grant" type="text" value=""
																		id="so_date_of_grant" readonly>
																</div>
															</div>
															<div class="col-md-4">
																<div class="form-group">
																	<label for="so_date_of_excerise">Date of Excercise <i
																			class="fa fa-info-circle"
																			title="Date of exercise of ESOP or date of vesting of ESOW Plan (if applicable). If moratorium (i.e. selling restriction) is imposed, state the date the moratorium is lifted for the ESOP/ESOW Plans"
																			data-toggle="tooltip" data-placement="bottom"
																			aria-hidden="true"
																			style="z-index: 999;"></i></label>
																	<input class="form-control sh_cont_date"
																		placeholder="Date of excerise or vesting"
																		name="so_date_of_excerise" type="text" value=""
																		id="so_date_of_excerise" readonly>
																</div>
															</div>
															<div class="col-md-4">
																<div class="form-group">
																	<label for="so_ex_price">Excerise Price <i
																			class="fa fa-info-circle"
																			title="Exercise Price of ESOP / or Price Paid/ Payable per Share under ESOW Plan"
																			data-toggle="tooltip" data-placement="bottom"
																			aria-hidden="true"
																			style="z-index: 999;"></i></label>
																	<input class="form-control" placeholder="Price"
																		name="so_ex_price" type="text" value=""
																		id="so_ex_price">
																</div>
															</div>
														</div>

														<div class="row">

															<div class="col-md-4">
																<div class="form-group">
																	<label for="so_price_date_of_grant">Share Value at Date
																		of Grant <i class="fa fa-info-circle"
																			title="Open Market Value Per share as at the Date of Grant of ESOP/ ESOW Plan"
																			data-toggle="tooltip" data-placement="bottom"
																			aria-hidden="true"
																			style="z-index: 999;"></i></label>
																	<input class="form-control"
																		placeholder="Open Market Value at Date of Share Grant"
																		name="so_price_date_of_grant" type="text" value=""
																		id="so_price_date_of_grant">
																</div>
															</div>
															<div class="col-md-4">
																<div class="form-group">
																	<label for="so_price_date_of_excerise">Share Value at
																		Date of Excercise <i class="fa fa-info-circle"
																			title="Open Market Value Per Share as at the Date of Excercise"
																			data-toggle="tooltip" data-placement="bottom"
																			aria-hidden="true"
																			style="z-index: 999;"></i></label>
																	<input class="form-control"
																		placeholder="Market Value at Date of excerise or vesting"
																		name="so_price_date_of_excerise" type="text"
																		value="" id="so_price_date_of_excerise">
																</div>
															</div>
															<div class="col-md-4">
																<div class="form-group">
																	<label for="so_no_shares">No of Shares</label>
																	<input class="form-control"
																		placeholder="Number of Shares" name="so_no_shares"
																		type="text" value="" id="so_no_shares">
																</div>
															</div>
														</div>

														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="form-actions box-footer">
																		<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
																	</div>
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
							</div>
						</div>
					</div>
				<?php } ?>
				<div class="tab-pane <?php echo $get_animate; ?>" id="xin_leaves">
					<div class="box-body">
						<div class="row no-gutters row-bordered row-border-light">
							<div class="col-md-12">
								<div class="tab-content">
									<div class="box-header with-border">
										<h3 class="box-title"> <?php echo $this->lang->line('xin_e_details_leave'); ?>
										</h3>
									</div>
									<div class="box-body pb-2">
										<div class="row">
											<?php //$leave_categories_ids = explode(',',$leave_user[0]->leave_categories); 
											?>
											<?php if ($employee_leaves) {
												foreach ($employee_leaves as $eml) {

													// $edays_per_year = $type->days_per_year;
													$edays_per_year = $eml->no_of_leaves;
													$count_l = $eml->leaves_taken_count;
													$count_data = $count_l / $edays_per_year * 100;

													// progress
													if ($count_data <= 20) {
														$progress_class = 'progress-success';
													} else if ($count_data > 20 && $count_data <= 50) {
														$progress_class = 'progress-info';
													} else if ($count_data > 50 && $count_data <= 75) {
														$progress_class = 'progress-warning';
													} else {
														$progress_class = 'progress-danger';
													}

													?>
													<div class="col-md-3">
														<div class="box mb-4">
															<div class="box-body">
																<div class="d-flex align-items-center">
																	<div class="fa fa-calendar-check-o display-4 text-success">
																	</div>
																	<div class="ml-3">
																		<div class="text-muted small">
																			<?php echo $eml->type_name; ?>
																			(<?php echo $count_l; ?>/<?php echo $edays_per_year; ?>)
																		</div>
																		<div class="text-large">
																			<div class="progress" style="height: 6px;">
																				<div class="progress-bar <?php echo $progress_class ?>"
																					style="width: <?php echo $count_data; ?>%;">
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<?php
												}
											}
											?>
										</div>
									</div>

								</div>
							</div>
						</div>
					</div>
					<div class="card-body">
						<div class="card overflow-hidden">

							<div class="row no-gutters row-bordered row-border-light">
								<div class="col-md-3 pt-0">
									<div class="list-group list-group-flush account-settings-links">
										<a class="leave-tab-list list-group-item list-group-item-action leave-tab"
											data-toggle="list" href="javascript:void(0);" data-profile="1"
											data-profile-block="set_leave" aria-expanded="true" id="luser_profile_1">Set
											Leave</a>
										<a class="leave-tab-list list-group-item list-group-item-action leave-tab"
											data-toggle="list" href="javascript:void(0);" data-profile="2"
											data-profile-block="leave_application" aria-expanded="true"
											id="luser_profile_2">Leave Applications</a>
									</div>
								</div>
								<div class="col-md-9">
									<div class="tab-content active">
										<div class="tab-pane <?php echo $get_animate; ?> leave-current-tab active"
											id="set_leave">
											<div class="box">
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_list_all'); ?>
														Leaves
													</h3>
												</div>
												<div class="box-body">
													<div class="box-datatable table-responsive">
														<table class="table table-striped table-bordered dataTable"
															id="xin_table_emp_leaves" style="width:100%;">
															<thead>
																<tr>
																	<th><?php echo $this->lang->line('xin_action'); ?>
																	</th>
																	<th>Leave Type</th>
																	<th>Year</th>
																	<th>No. of Leaves</th>
																</tr>
															</thead>
														</table>
													</div>
												</div>
											</div>

											<div class="box-body pb-2">
												<?php $attributes = array('name' => 'employee_update_leave', 'id' => 'employee_update_leave', 'autocomplete' => 'off'); ?>
												<?php $hidden = array('user_id' => $user_id, 'u_basic_info' => 'UPDATE'); ?>
												<?php echo form_open('admin/employees/update_leave', $attributes, $hidden); ?>
												<div class="bg-white">
													<div class="row">
														<div class="col-md-4">
															<div class="form-group">
																<label for="leavetype">Leave Type
																	<i class="hrsale-asterisk">*</i>
																</label>
																<select name="leavetype" id="leavetype"
																	class="form-control" data-plugin="select_hrm"
																	data-placeholder="Leave Type">
																	<option value="">Select Leave Type</option>
																	<?php foreach ($leave_types as $l) { ?>
																		<option value="<?php echo $l->leave_type_id ?>">
																			<?php echo $l->type_name ?>
																		</option>
																	<?php } ?>
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="leaveyear">Year
																	<i class="hrsale-asterisk">*</i>
																</label>
																<select name="leaveyear" id="leaveyear"
																	class="form-control" data-plugin="select_hrm"
																	data-placeholder="Year">
																	<option value="<?php echo date('Y') ?>">
																		<?php echo date('Y') ?>
																	</option>
																	<option
																		value="<?php echo date('Y', strtotime('1 year')); ?>">
																		<?php echo date('Y', strtotime('1 year')); ?>
																	</option>
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="noofdays">No of Days
																	<i class="hrsale-asterisk">*</i>
																</label>
																<input type="text" class="form-control" name="noofdays"
																	id="noofdays" placeholder="No of Leaves in a year">
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="monthly_leave">Monthly Leave</label>
																<input type="text" class="form-control"
																	name="monthly_leave" id="monthly_leave"
																	placeholder="Auto or Manual">
															</div>
														</div>
														<div class="col-md-4 d-flex flex-column">
															<label for="is_carry_forward">
																Carry Forward Enabled
															</label>

															<input type="hidden" name="is_carry_forward" value="0">

															<label class="switch">
																<input type="checkbox" id="is_carry_forward"
																	name="is_carry_forward" value="1">
																<span class="slider"></span>
															</label>
														</div>
														<div class="col-md-4" id="max_carry_field"
															style="display:none;">
															<div class="form-group">
																<label for="max_carry_forward">Max Carry Forward
																	Days</label>
																<input type="number" class="form-control"
																	name="max_carry_forward" id="max_carry_forward"
																	placeholder="Max carry forward days">
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-12">
															<div class="form-group">
																<div class="form-actions box-footer">
																	<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
																</div>
															</div>
														</div>
													</div>
												</div>
												<?php echo form_close(); ?>
											</div>
										</div>
										<div class="tab-pane <?php echo $get_animate; ?> leave-current-tab active"
											id="leave_application" style="display:none;">

											<?php $leave = $this->Timesheet_model->get_employee_leaves($user_id); ?>
											<div class="box <?php echo $get_animate; ?>">
												<div class="box-header with-border">
													<h3 class="box-title">
														<?php echo $this->lang->line('xin_list_all'); ?>
														<?php echo $this->lang->line('left_leave'); ?>
													</h3>
												</div>
												<div class="box-body">
													<div class="box-datatable table-responsive">
														<table
															class="datatables-demo table table-striped table-bordered xin_hrsale_table"
															id="xin_hr_table">
															<thead>
																<tr>
																	<th><?php echo $this->lang->line('xin_view'); ?>
																	</th>
																	<th width="250">
																		<?php echo $this->lang->line('xin_leave_type'); ?>
																	</th>
																	<th><?php echo $this->lang->line('left_department'); ?>
																	</th>
																	<th><i class="fa fa-calendar"></i>
																		<?php echo $this->lang->line('xin_leave_duration'); ?>
																	</th>
																	<th><i class="fa fa-calendar"></i>
																		<?php echo $this->lang->line('xin_applied_on'); ?>
																	</th>
																</tr>
															</thead>
															<tbody>
																<?php foreach ($leave->result() as $r) { ?>
																	<?php
																	// get start date and end date
																	$user = $this->Xin_model->read_user_info($r->employee_id);
																	if (!is_null($user)) {
																		$full_name = $user[0]->first_name . ' ' . $user[0]->last_name;
																		// department
																		$department = $this->Department_model->read_department_information($user[0]->department_id);
																		if (!is_null($department)) {
																			$department_name = $department[0]->department_name;
																		} else {
																			$department_name = '--';
																		}
																	} else {
																		$full_name = '--';
																		$department_name = '--';
																	}

																	// get leave type
																	$leave_type = $this->Timesheet_model->read_leave_type_information($r->leave_type_id);
																	if (!is_null($leave_type)) {
																		$type_name = $leave_type[0]->type_name;
																	} else {
																		$type_name = '--';
																	}

																	// get company
																	$company = $this->Xin_model->read_company_info($r->company_id);
																	if (!is_null($company)) {
																		$comp_name = $company[0]->name;
																	} else {
																		$comp_name = '--';
																	}

																	$datetime1 = new DateTime($r->from_date);
																	$datetime2 = new DateTime($r->to_date);
																	$interval = $datetime1->diff($datetime2);
																	if (strtotime($r->from_date) == strtotime($r->to_date)) {
																		$no_of_days = 1;
																	} else {
																		$no_of_days = $interval->format('%a') + 1;
																	}
																	$applied_on = $this->Xin_model->set_date_format($r->applied_on);
																	if ($r->is_half_day == 1) {
																		$duration = $this->Xin_model->set_date_format($r->from_date) . ' ' . $this->lang->line('dashboard_to') . ' ' . $this->Xin_model->set_date_format($r->to_date) . '<br>' . $this->lang->line('xin_hrsale_total_days') . ': ' . $this->lang->line('xin_hr_leave_half_day');
																	} else {
																		$duration = $this->Xin_model->set_date_format($r->from_date) . ' ' . $this->lang->line('dashboard_to') . ' ' . $this->Xin_model->set_date_format($r->to_date) . '<br>' . $this->lang->line('xin_hrsale_total_days') . ': ' . $no_of_days;
																	}


																	if ($r->status == 1): $status = '<span class="badge bg-orange">' . $this->lang->line('xin_pending') . '</span>';
																	elseif ($r->status == 2): $status = '<span class="badge bg-green">' . $this->lang->line('xin_approved') . '</span>';
																	elseif ($r->status == 4):
																		$status = '<span class="badge bg-green">' . $this->lang->line('xin_role_first_level_approved') . '</span>';
																	else:
																		$status = '<span class="badge bg-red">' . $this->lang->line('xin_rejected') . '</span>';
																	endif;

																	if (in_array('290', $role_resources_ids)) { //view
																		$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view_details') . '"><a href="' . site_url() . 'admin/timesheet/leave_details/id/' . $r->leave_id . '/" target="_blank"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-arrow-circle-right"></span></button></a></span>';
																	} else {
																		$view = '';
																	}
																	$combhr = $view;
																	$itype_name = $type_name . '<br><small class="text-muted"><i>' . $this->lang->line('xin_reason') . ': ' . $r->reason . '<i></i></i></small><br><small class="text-muted"><i>' . $status . '<i></i></i></small><br><small class="text-muted"><i>' . $this->lang->line('left_company') . ': ' . $comp_name . '<i></i></i></small>';
																	?>
																	<tr>
																		<td><?php echo $combhr; ?></td>
																		<td><?php echo $itype_name; ?></td>
																		<td><?php echo $department_name; ?></td>
																		<td><i class="fa fa-calendar"></i>
																			<?php echo $duration; ?></td>
																		<td><i class="fa fa-calendar"></i>
																			<?php echo $applied_on; ?></td>
																	</tr>
																<?php } ?>
															</tbody>
														</table>
													</div>
												</div>
											</div>

										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="tab-pane <?php echo $get_animate; ?>" id="xin_core_hr">
					<div class="box-body">
						<div class="row no-gutters row-bordered row-border-light">
							<div class="col-md-2 pt-0">
								<div class="list-group list-group-flush account-settings-links"> <a
										class="list-group-item list-group-item-action xin-core-hr-opt  active xin-core-hr-tab"
										data-toggle="list" href="javascript:void(0);" data-core-hr-info="51"
										data-core-profile-block="left_awards" aria-expanded="true"
										id="core_hr_51"><?php echo $this->lang->line('left_awards'); ?></a> <a
										class="list-group-item list-group-item-action  xin-core-hr-opt xin-core-hr-tab"
										data-toggle="list" href="javascript:void(0);" data-core-hr-info="52"
										data-core-profile-block="left_travels" aria-expanded="true"
										id="core_hr_52"><?php echo $this->lang->line('left_travels'); ?></a> <a
										class="list-group-item list-group-item-action  xin-core-hr-opt xin-core-hr-tab"
										data-toggle="list" href="javascript:void(0);" data-core-hr-info="53"
										data-core-profile-block="left_training" aria-expanded="true"
										id="core_hr_53"><?php echo $this->lang->line('left_training'); ?></a> <a
										class="list-group-item list-group-item-action  xin-core-hr-opt xin-core-hr-tab"
										data-toggle="list" href="javascript:void(0);" data-core-hr-info="54"
										data-core-profile-block="left_tickets" aria-expanded="true"
										id="core_hr_54"><?php echo $this->lang->line('left_tickets'); ?></a> <a
										class="list-group-item list-group-item-action  xin-core-hr-opt xin-core-hr-tab"
										data-toggle="list" href="javascript:void(0);" data-core-hr-info="55"
										data-core-profile-block="left_transfers" aria-expanded="true"
										id="core_hr_55"><?php echo $this->lang->line('left_transfers'); ?></a> <a
										class="list-group-item list-group-item-action  xin-core-hr-opt xin-core-hr-tab"
										data-toggle="list" href="javascript:void(0);" data-core-hr-info="56"
										data-core-profile-block="left_promotions" aria-expanded="true"
										id="core_hr_56"><?php echo $this->lang->line('left_promotions'); ?></a> <a
										class="list-group-item list-group-item-action  xin-core-hr-opt xin-core-hr-tab"
										data-toggle="list" href="javascript:void(0);" data-core-hr-info="57"
										data-core-profile-block="left_complaints" aria-expanded="true"
										id="core_hr_57"><?php echo $this->lang->line('left_complaints'); ?></a> <a
										class="list-group-item list-group-item-action  xin-core-hr-opt xin-core-hr-tab"
										data-toggle="list" href="javascript:void(0);" data-core-hr-info="58"
										data-core-profile-block="left_warnings" aria-expanded="true"
										id="core_hr_58"><?php echo $this->lang->line('left_warnings'); ?></a> </div>
							</div>
							<!--style="display:none;"-->
							<div class="col-md-10">
								<div class="tab-content">
									<div class="tab-pane active core-current-tab <?php echo $get_animate; ?>"
										id="left_awards">
										<div class="box <?php echo $get_animate; ?>">
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
													<?php echo $this->lang->line('left_awards'); ?>
												</h3>
											</div>
											<?php $award = $this->Awards_model->get_employee_awards($user_id); ?>
											<div class="box-body">
												<div class="box-datatable table-responsive">
													<table
														class="datatables-demo table table-striped table-bordered xin_hrsale_table"
														id="xin_hr_table">
														<thead>
															<tr>
																<th style="width:100px;">
																	<?php echo $this->lang->line('xin_view'); ?>
																</th>
																<th width="300"><i class="fa fa-trophy"></i>
																	<?php echo $this->lang->line('xin_award_name'); ?>
																</th>
																<th><i class="fa fa-gift"></i>
																	<?php echo $this->lang->line('xin_gift'); ?></th>
																<th><i class="fa fa-calendar"></i>
																	<?php echo $this->lang->line('xin_award_month_year'); ?>
																</th>
															</tr>
														</thead>
														<tbody>
															<?php foreach ($award->result() as $r) { ?>
																<?php
																// get user > added by
																$user = $this->Xin_model->read_user_info($r->employee_id);
																// user full name
																if (!is_null($user)) {
																	$full_name = $user[0]->first_name . ' ' . $user[0]->last_name;
																} else {
																	$full_name = '--';
																}
																// get award type
																$award_type = $this->Awards_model->read_award_type_information($r->award_type_id);
																if (!is_null($award_type)) {
																	$award_type = $award_type[0]->award_type;
																} else {
																	$award_type = '--';
																}

																$d = explode('-', $r->award_month_year);
																$get_month = date('F', mktime(0, 0, 0, $d[1], 10));
																$award_date = $get_month . ', ' . $d[0];
																// get currency
																if ($r->cash_price == '') {
																	$currency = $this->Xin_model->currency_sign(0);
																} else {
																	$currency = $this->Xin_model->currency_sign($r->cash_price);
																}
																// get company
																$company = $this->Xin_model->read_company_info($r->company_id);
																if (!is_null($company)) {
																	$comp_name = $company[0]->name;
																} else {
																	$comp_name = '--';
																}

																if (in_array('232', $role_resources_ids)) { //view
																	$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".view-modal-data" data-xfield_id="' . $r->award_id . '" data-field_type="awards"><span class="fa fa-eye"></span></button></span>';
																} else {
																	$view = '';
																}
																$award_info = $award_type . '<br><small class="text-muted"><i>' . $r->description . '<i></i></i></small><br><small class="text-muted"><i>' . $this->lang->line('xin_cash_price') . ': ' . $currency . '<i></i></i></small>';
																$combhr = $view;
																?>
																<tr>
																	<td><?php echo $combhr; ?></td>
																	<td><?php echo $award_info; ?></td>
																	<td><?php echo $r->gift_item; ?></td>
																	<td><?php echo $award_date; ?></td>
																</tr>
															<?php } ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
									<div class="tab-pane active core-current-tab <?php echo $get_animate; ?>"
										id="left_travels" style="display:none;">
										<div class="box <?php echo $get_animate; ?>">
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
													<?php echo $this->lang->line('xin_travel'); ?>
												</h3>
											</div>
											<?php $travel = $this->Travel_model->get_employee_travel($user_id); ?>
											<div class="box-body">
												<div class="box-datatable table-responsive">
													<table
														class="datatables-demo table table-striped table-bordered xin_hrsale_table">
														<thead>
															<tr>
																<th><?php echo $this->lang->line('xin_view'); ?></th>
																<th><?php echo $this->lang->line('xin_summary'); ?></th>
																<th><?php echo $this->lang->line('xin_visit_place'); ?>
																</th>
																<th><i class="fa fa-calendar"></i>
																	<?php echo $this->lang->line('xin_start_date'); ?>
																</th>
																<th><i class="fa fa-calendar"></i>
																	<?php echo $this->lang->line('xin_end_date'); ?>
																</th>
															</tr>
														</thead>
														<tbody>
															<?php foreach ($travel->result() as $r) { ?>
																<?php
																// get start date
																$start_date = $this->Xin_model->set_date_format($r->start_date);
																// get end date
																$end_date = $this->Xin_model->set_date_format($r->end_date);
																// get company
																$company = $this->Xin_model->read_company_info($r->company_id);
																if (!is_null($company)) {
																	$comp_name = $company[0]->name;
																} else {
																	$comp_name = '--';
																}
																// status
																//if($r->status==0): $status = $this->lang->line('xin_pending');
																//elseif($r->status==1): $status = $this->lang->line('xin_accepted'); else: $status = $this->lang->line('xin_rejected'); endif;
																if ($r->status == 0): $status = '<span class="badge bg-orange">' . $this->lang->line('xin_pending') . '</span>';
																elseif ($r->status == 1):
																	$status = '<span class="badge bg-green">' . $this->lang->line('xin_accepted') . '</span>';
																else:
																	$status = '<span class="badge bg-red">' . $this->lang->line('xin_rejected');
																endif;

																if (in_array('235', $role_resources_ids)) { //view
																	$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".view-modal-data" data-xfield_id="' . $r->travel_id . '" data-field_type="travel"><span class="fa fa-eye"></span></button></span>';
																} else {
																	$view = '';
																}
																$combhr = $view;
																$expected_budget = $this->Xin_model->currency_sign($r->expected_budget);
																$actual_budget = $this->Xin_model->currency_sign($r->actual_budget);
																$iemployee_name = $r->visit_purpose . '<br><small class="text-muted"><i>' . $this->lang->line('xin_expected_travel_budget') . ': ' . $expected_budget . '<i></i></i></small><br><small class="text-muted"><i>' . $this->lang->line('xin_actual_travel_budget') . ': ' . $actual_budget . '<i></i></i></small><br><small class="text-muted"><i>' . $status . '<i></i></i></small>';
																?>
																<tr>
																	<td><?php echo $combhr; ?></td>
																	<td><?php echo $iemployee_name; ?></td>
																	<td><?php echo $r->visit_place; ?></td>
																	<td><?php echo $start_date; ?></td>
																	<td><?php echo $end_date; ?></td>
																</tr>
															<?php } ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
									<div class="tab-pane active core-current-tab <?php echo $get_animate; ?>"
										id="left_training" style="display:none;">
										<div class="box <?php echo $get_animate; ?>">
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
													<?php echo $this->lang->line('left_training'); ?>
												</h3>
											</div>
											<?php $training = $this->Training_model->get_employee_training($user_id); ?>
											<div class="box-body">
												<div class="box-datatable table-responsive">
													<table
														class="datatables-demo table table-striped table-bordered xin_hrsale_table">
														<thead>
															<tr>
																<th><?php echo $this->lang->line('xin_view'); ?></th>
																<th><?php echo $this->lang->line('left_training_type'); ?>
																</th>
																<th><?php echo $this->lang->line('xin_trainer'); ?></th>
																<th><i class="fa fa-calendar"></i>
																	<?php echo $this->lang->line('xin_training_duration'); ?>
																</th>
																<th><i class="fa fa-dollar"></i>
																	<?php echo $this->lang->line('xin_cost'); ?></th>
															</tr>
														</thead>
														<tbody>
															<?php foreach ($training->result() as $r) { ?>
																<?php
																$aim = explode(',', $r->employee_id);
																// get training type
																$type = $this->Training_model->read_training_type_information($r->training_type_id);
																if (!is_null($type)) {
																	$itype = $type[0]->type;
																} else {
																	$itype = '--';
																}
																// get trainer
																$trainer = $this->Trainers_model->read_trainer_information($r->trainer_id);
																// trainer full name
																if (!is_null($trainer)) {
																	$trainer_name = $trainer[0]->first_name . ' ' . $trainer[0]->last_name;
																} else {
																	$trainer_name = '--';
																}
																// get start date
																$start_date = $this->Xin_model->set_date_format($r->start_date);
																// get end date
																$finish_date = $this->Xin_model->set_date_format($r->finish_date);
																// training date
																$training_date = $start_date . ' ' . $this->lang->line('dashboard_to') . ' ' . $finish_date;
																// set currency
																$training_cost = $this->Xin_model->currency_sign($r->training_cost);
																/* get Employee info*/
																if ($r->employee_id == '') {
																	$ol = '--';
																} else {
																	$ol = '<ol class="nl">';
																	foreach (explode(',', $r->employee_id) as $uid) {
																		$user = $this->Xin_model->read_user_info($uid);
																		if (!is_null($user)) {
																			$ol .= '<li>' . $user[0]->first_name . ' ' . $user[0]->last_name . '</li>';
																		} else {
																			$ol .= '--';
																		}
																	}
																	$ol .= '</ol>';
																}
																// status
																//if($r->training_status==0): $status = $this->lang->line('xin_pending');
																//elseif($r->training_status==1): $status = $this->lang->line('xin_started'); elseif($r->training_status==2): $status = $this->lang->line('xin_completed');
																//else: $status = $this->lang->line('xin_terminated'); endif;
																if ($r->training_status == 0): $status = '<span class="badge bg-orange">' . $this->lang->line('xin_pending') . '</span>';
																elseif ($r->training_status == 1): $status = '<span class="badge bg-teal">' . $this->lang->line('xin_started') . '</span>';
																elseif ($r->training_status == 2):
																	$status = '<span class="badge bg-green">' . $this->lang->line('xin_completed') . '</span>';
																else:
																	$status = '<span class="badge bg-red">' . $this->lang->line('xin_terminated') . '</span>';
																endif;
																// get company
																$company = $this->Xin_model->read_company_info($r->company_id);
																if (!is_null($company)) {
																	$comp_name = $company[0]->name;
																} else {
																	$comp_name = '--';
																}
																if (in_array('344', $role_resources_ids)) { //view
																	$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view_details') . '"><a href="' . site_url() . 'admin/training/details/' . $r->training_id . '" target="_blank"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-arrow-circle-right"></span></button></a></span>';
																} else {
																	$view = '';
																}
																$combhr = $view;
																$iitype = $itype . '<br><small class="text-muted"><i>' . $status . '<i></i></i></small>';
																?>
																<tr>
																	<td><?php echo $combhr; ?></td>
																	<td><?php echo $iitype; ?></td>
																	<td><?php echo $trainer_name; ?></td>
																	<td><?php echo $training_date; ?></td>
																	<td><?php echo $training_cost; ?></td>
																</tr>
															<?php } ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
									<div class="tab-pane active core-current-tab <?php echo $get_animate; ?>"
										id="left_tickets" style="display:none;">
										<div class="box <?php echo $get_animate; ?>">
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
													<?php echo $this->lang->line('left_tickets'); ?>
												</h3>
											</div>
											<?php $ticket = $this->Tickets_model->get_employees_tickets($user_id); ?>
											<div class="box-body">
												<div class="box-datatable table-responsive">
													<table
														class="datatables-demo table table-striped table-bordered xin_hrsale_table">
														<thead>
															<tr class="xin-bg-dark">
																<th><?php echo $this->lang->line('xin_view'); ?></th>
																<th><?php echo $this->lang->line('xin_ticket_code'); ?>
																</th>
																<th><?php echo $this->lang->line('xin_subject'); ?></th>
																<th><?php echo $this->lang->line('xin_p_priority'); ?>
																</th>
																<th><i class="fa fa-calendar"></i>
																	<?php echo $this->lang->line('xin_e_details_date'); ?>
																</th>
															</tr>
														</thead>
														<tbody>
															<?php foreach ($ticket->result() as $r) { ?>
																<?php
																// priority
																if ($r->ticket_priority == 1): $priority = $this->lang->line('xin_low');
																elseif ($r->ticket_priority == 2): $priority = $this->lang->line('xin_medium');
																elseif ($r->ticket_priority == 3): $priority = $this->lang->line('xin_high');
																elseif ($r->ticket_priority == 4):
																	$priority = $this->lang->line('xin_critical');
																endif;

																// status
																//if($r->ticket_status==1): $status = $this->lang->line('xin_open'); elseif($r->ticket_status==2): $status = $this->lang->line('xin_closed'); endif;
																if ($r->ticket_status == 1):
																	$status = '<span class="badge bg-orange">' . $this->lang->line('xin_open') . '</span>';
																else:
																	$status = '<span class="badge bg-green">' . $this->lang->line('xin_closed') . '</span>';
																endif;
																// ticket date and time
																$created_at = date('h:i A', strtotime($r->created_at));
																$_date = explode(' ', $r->created_at);
																$edate = $this->Xin_model->set_date_format($_date[0]);
																$_created_at = $edate . ' ' . $created_at;


																$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view_details') . '"><a href="' . site_url() . 'admin/tickets/details/' . $r->ticket_id . '" target="_blank"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-arrow-circle-right"></span></button></a></span>';

																$combhr = $view;
																$iticket_code = $r->ticket_code . '<br><small class="text-muted"><i>' . $status . '<i></i></i></small>';
																?>
																<tr>
																	<td><?php echo $combhr; ?></td>
																	<td><?php echo $iticket_code; ?></td>
																	<td><?php echo $r->subject; ?></td>
																	<td><?php echo $priority; ?></td>
																	<td><?php echo $_created_at; ?></td>
																</tr>
															<?php } ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
									<div class="tab-pane active core-current-tab <?php echo $get_animate; ?>"
										id="left_transfers" style="display:none;">
										<div class="box <?php echo $get_animate; ?>">
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
													<?php echo $this->lang->line('left_transfers'); ?>
												</h3>
											</div>
											<?php $transfer = $this->Transfers_model->get_employee_transfers($user_id); ?>
											<div class="box-body">
												<div class="box-datatable table-responsive">
													<table
														class="datatables-demo table table-striped table-bordered xin_hrsale_table">
														<thead>
															<tr>
																<th><?php echo $this->lang->line('xin_view'); ?></th>
																<th><?php echo $this->lang->line('xin_summary'); ?></th>
																<th><?php echo $this->lang->line('left_company'); ?>
																</th>
																<th><i class="fa fa-calendar"></i>
																	<?php echo $this->lang->line('xin_transfer_date'); ?>
																</th>
																<th><?php echo $this->lang->line('dashboard_xin_status'); ?>
																</th>
															</tr>
														</thead>
														<tbody>
															<?php foreach ($transfer->result() as $r) { ?>
																<?php
																// get date
																$transfer_date = $this->Xin_model->set_date_format($r->transfer_date);
																// get department by id
																$department = $this->Department_model->read_department_information($r->transfer_department);
																if (!is_null($department)) {
																	$department_name = $department[0]->department_name;
																} else {
																	$department_name = '--';
																}
																// get location by id
																$location = $this->Location_model->read_location_information($r->transfer_location);
																if (!is_null($location)) {
																	$location_name = $location[0]->location_name;
																} else {
																	$location_name = '--';
																}
																// get status
																if ($r->status == 0): $status = '<span class="badge bg-orange">' . $this->lang->line('xin_pending') . '</span>';
																elseif ($r->status == 1):
																	$status = '<span class="badge bg-green">' . $this->lang->line('xin_accepted') . '</span>';
																else:
																	$status = '<span class="badge bg-red">' . $this->lang->line('xin_rejected') . '</span>';
																endif;

																// get company
																$company = $this->Xin_model->read_company_info($r->company_id);
																if (!is_null($company)) {
																	$comp_name = $company[0]->name;
																} else {
																	$comp_name = '--';
																}

																if (in_array('233', $role_resources_ids)) { //view
																	$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".view-modal-data" data-xfield_id="' . $r->transfer_id . '" data-field_type="transfers"><span class="fa fa-eye"></span></button></span>';
																} else {
																	$view = '';
																}
																$combhr = $view;
																$xinfo = $this->lang->line('xin_transfer_to_department') . ': ' . $department_name . '<i></i></i></small><br><small class="text-muted"><i>' . $this->lang->line('xin_transfer_to_location') . ': ' . $location_name . '<i></i></i></small>';
																?>
																<tr>
																	<td><?php echo $combhr; ?></td>
																	<td><?php echo $xinfo; ?></td>
																	<td><?php echo $comp_name; ?></td>
																	<td><?php echo $transfer_date; ?></td>
																	<td><?php echo $status; ?></td>
																</tr>
															<?php } ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
									<div class="tab-pane active core-current-tab <?php echo $get_animate; ?>"
										id="left_promotions" style="display:none;">
										<div class="box <?php echo $get_animate; ?>">
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
													<?php echo $this->lang->line('left_promotions'); ?>
												</h3>
											</div>
											<?php $promotion = $this->Promotion_model->get_employee_promotions($user_id); ?>
											<div class="box-body">
												<div class="box-datatable table-responsive">
													<table
														class="datatables-demo table table-striped table-bordered xin_hrsale_table">
														<thead>
															<tr>
																<th><?php echo $this->lang->line('xin_view'); ?></th>
																<th><?php echo $this->lang->line('xin_promotion_title'); ?>
																</th>
																<th><i class="fa fa-calendar"></i>
																	<?php echo $this->lang->line('xin_e_details_date'); ?>
																</th>
															</tr>
														</thead>
														<tbody>
															<?php foreach ($promotion->result() as $r) { ?>
																<?php
																// get company
																$company = $this->Xin_model->read_company_info($r->company_id);
																if (!is_null($company)) {
																	$comp_name = $company[0]->name;
																} else {
																	$comp_name = '--';
																}
																// get promotion date
																$promotion_date = $this->Xin_model->set_date_format($r->promotion_date);
																if (in_array('236', $role_resources_ids)) { //view
																	$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".view-modal-data" data-xfield_id="' . $r->promotion_id . '" data-field_type="promotion"><span class="fa fa-eye"></span></button></span>';
																} else {
																	$view = '';
																}
																$combhr = $view;
																$pro_desc = $r->title . '<br><small class="text-muted"><i>' . $this->lang->line('xin_description') . ': ' . $r->description . '<i></i></i></small>';
																?>
																<tr>
																	<td><?php echo $combhr; ?></td>
																	<td><?php echo $pro_desc; ?></td>
																	<td><?php echo $promotion_date; ?></td>
																</tr>
															<?php } ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
									<div class="tab-pane active core-current-tab <?php echo $get_animate; ?>"
										id="left_complaints" style="display:none;">
										<div class="box <?php echo $get_animate; ?>">
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
													<?php echo $this->lang->line('left_complaints'); ?>
												</h3>
											</div>
											<?php $complaint = $this->Complaints_model->get_employee_complaints($user_id); ?>
											<div class="box-body">
												<div class="box-datatable table-responsive">
													<table
														class="datatables-demo table table-striped table-bordered xin_hrsale_table">
														<thead>
															<tr>
																<th><?php echo $this->lang->line('xin_view'); ?></th>
																<th width="200"><i class="fa fa-user"></i>
																	<?php echo $this->lang->line('xin_complaint_from'); ?>
																</th>
																<th><i class="fa fa-users"></i>
																	<?php echo $this->lang->line('xin_complaint_against'); ?>
																</th>
																<th><?php echo $this->lang->line('xin_complaint_title'); ?>
																</th>
																<th><i class="fa fa-calendar"></i>
																	<?php echo $this->lang->line('xin_complaint_date'); ?>
																</th>
															</tr>
														</thead>
														<tbody>
															<?php foreach ($complaint->result() as $r) { ?>
																<?php
																// get user > added by
																$user = $this->Xin_model->read_user_info($r->complaint_from);
																// user full name
																if (!is_null($user)) {
																	$complaint_from = $user[0]->first_name . ' ' . $user[0]->last_name;
																} else {
																	$complaint_from = '--';
																}

																if ($r->complaint_against == '') {
																	$ol = '--';
																} else {
																	$ol = '<ol class="nl">';
																	foreach (explode(',', $r->complaint_against) as $desig_id) {
																		$_comp_name = $this->Xin_model->read_user_info($desig_id);
																		if (!is_null($_comp_name)) {
																			$ol .= '<li>' . $_comp_name[0]->first_name . ' ' . $_comp_name[0]->last_name . '</li>';
																		} else {
																			$ol .= '';
																		}
																	}
																	$ol .= '</ol>';
																}
																// get complaint date
																$complaint_date = $this->Xin_model->set_date_format($r->complaint_date);

																if (in_array('237', $role_resources_ids)) { //view
																	$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".view-modal-data" data-xfield_id="' . $r->complaint_id . '" data-field_type="complaints"><span class="fa fa-eye"></span></button></span>';
																} else {
																	$view = '';
																}
																// get company
																$company = $this->Xin_model->read_company_info($r->company_id);
																if (!is_null($company)) {
																	$comp_name = $company[0]->name;
																} else {
																	$comp_name = '--';
																}
																// get status
																if ($r->status == 0): $status = '<span class="badge bg-red">' . $this->lang->line('xin_pending') . '</span>';
																elseif ($r->status == 1):
																	$status = '<span class="badge bg-green">' . $this->lang->line('xin_accepted') . '</span>';
																else:
																	$status = '<span class="badge bg-red">' . $this->lang->line('xin_rejected') . '</span>';
																endif;
																// info
																$icomplaint_from = $complaint_from . '<br><small class="text-muted"><i>' . $this->lang->line('xin_description') . ': ' . $r->description . '<i></i></i></small><br><small class="text-muted"><i>' . $status . '<i></i></i></small>';
																$combhr = $view;
																?>
																<tr>
																	<td><?php echo $combhr; ?></td>
																	<td><?php echo $icomplaint_from; ?></td>
																	<td><?php echo $ol; ?></td>
																	<td><?php echo $r->title; ?></td>
																	<td><?php echo $complaint_date; ?></td>
																</tr>
															<?php } ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
									<div class="tab-pane active core-current-tab <?php echo $get_animate; ?>"
										id="left_warnings" style="display:none;">
										<div class="box <?php echo $get_animate; ?>">
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
													<?php echo $this->lang->line('left_warnings'); ?>
												</h3>
											</div>
											<?php $warning = $this->Warning_model->get_employee_warning($user_id); ?>
											<div class="box-body">
												<div class="box-datatable table-responsive">
													<table
														class="datatables-demo table table-striped table-bordered xin_hrsale_table">
														<thead>
															<tr>
																<th><?php echo $this->lang->line('xin_view'); ?></th>
																<th><?php echo $this->lang->line('xin_subject'); ?></th>
																<th><i class="fa fa-calendar"></i>
																	<?php echo $this->lang->line('xin_warning_date'); ?>
																</th>
																<th><i class="fa fa-user"></i>
																	<?php echo $this->lang->line('xin_warning_by'); ?>
																</th>
															</tr>
														</thead>
														<tbody>
															<?php foreach ($warning->result() as $r) { ?>
																<?php
																// get user > warning to
																$user = $this->Xin_model->read_user_info($r->warning_to);
																// user full name
																if (!is_null($user)) {
																	$warning_to = $user[0]->first_name . ' ' . $user[0]->last_name;
																} else {
																	$warning_to = '--';
																}
																// get user > warning by
																$user_by = $this->Xin_model->read_user_info($r->warning_by);
																// user full name
																if (!is_null($user_by)) {
																	$warning_by = $user_by[0]->first_name . ' ' . $user_by[0]->last_name;
																} else {
																	$warning_by = '--';
																}
																// get warning date
																$warning_date = $this->Xin_model->set_date_format($r->warning_date);

																// get status
																if ($r->status == 0): $status = $this->lang->line('xin_pending');
																elseif ($r->status == 1):
																	$status = $this->lang->line('xin_accepted');
																else:
																	$status = $this->lang->line('xin_rejected');
																endif;
																// get warning type
																$warning_type = $this->Warning_model->read_warning_type_information($r->warning_type_id);
																if (!is_null($warning_type)) {
																	$wtype = $warning_type[0]->type;
																} else {
																	$wtype = '--';
																}
																// get company
																$company = $this->Xin_model->read_company_info($r->company_id);
																if (!is_null($company)) {
																	$comp_name = $company[0]->name;
																} else {
																	$comp_name = '--';
																}

																if (in_array('238', $role_resources_ids)) { //view
																	$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".view-modal-data" data-xfield_id="' . $r->warning_id . '" data-field_type="warning"><span class="fa fa-eye"></span></button></span>';
																} else {
																	$view = '';
																}
																if ($r->status == 0): $status = '<span class="badge bg-orange">' . $this->lang->line('xin_pending') . '</span>';
																elseif ($r->status == 1):
																	$status = '<span class="badge bg-green">' . $this->lang->line('xin_accepted') . '</span>';
																else:
																	$status = '<span class="badge bg-red">' . $this->lang->line('xin_rejected') . '</span>';
																endif;

																$combhr = $view;

																$iwarning_to = $warning_to . '<br><small class="text-muted"><i>' . $wtype . '<i></i></i></small><br><small class="text-muted"><i>' . $status . '<i></i></i></small>';
																?>
																<tr>
																	<td><?php echo $combhr; ?></td>
																	<td><?php echo $r->subject; ?></td>
																	<td><?php echo $warning_date; ?></td>
																	<td><?php echo $warning_by; ?></td>
																</tr>
															<?php } ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>

								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="tab-pane <?php echo $get_animate; ?>" id="xin_projects">
					<div class="box-body">
						<div class="row no-gutters row-bordered row-border-light">
							<div class="col-md-2 pt-0">
								<div class="list-group list-group-flush account-settings-links"> <a
										class="list-group-item list-group-item-action core-projects  active core-projects-tab"
										data-toggle="list" href="javascript:void(0);" data-core-project-info="59"
										data-core-projects-block="left_projects" aria-expanded="true"
										id="core_projects_59"><?php echo $this->lang->line('left_projects'); ?></a> <a
										class="list-group-item list-group-item-action core-projects  core-projects-tab"
										data-toggle="list" href="javascript:void(0);" data-core-project-info="60"
										data-core-projects-block="left_tasks" aria-expanded="true"
										id="core_projects_60"><?php echo $this->lang->line('left_tasks'); ?></a> </div>
							</div>
							<div class="col-md-10">
								<div class="tab-content">
									<div class="tab-pane active project-current-tab <?php echo $get_animate; ?>"
										id="left_projects">
										<div class="box <?php echo $get_animate; ?>">
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
													<?php echo $this->lang->line('left_projects'); ?>
												</h3>
											</div>
											<!-- <? #php $project = $this->Project_model->get_employee_projects($user_id); 
											?> -->
											<?php $project = $this->Project_model->get_employee_projects_new_table($user_id); ?>
											<div class="box-body">
												<div class="box-datatable table-responsive">
													<table
														class="datatables-demo table table-striped table-bordered xin_hrsale_table"
														id="xin_hr_table">
														<thead>
															<tr>
																<th width="230">
																	<?php echo $this->lang->line('xin_project_summary'); ?>
																</th>
																<th><?php echo 'Start Date'; ?>
																</th>
																<th><i class="fa fa-user"></i>
																	<?php echo 'Status'; ?>
																</th>
																<th><i class="fa fa-calendar"></i>
																	<?php echo $this->lang->line('xin_p_enddate'); ?>
																</th>
																<th><?php echo $this->lang->line('dashboard_xin_progress'); ?>
																</th>
															</tr>
														</thead>
														<tbody>
															<?php foreach ($project->result() as $r): ?>
																<?php
																// $aim = explode(',',$r->projectsassigned_userid);
																// get user > added by
																// $user = $this->Xin_model->read_user_info($r->projectsassigned_userid);
																// user full name
																$user = null;
																if (!is_null($user)) {
																	$full_name = $user[0]->first_name . ' ' . $user[0]->last_name;
																} else {
																	$full_name = '--';
																}
																if (!empty($r->project_date_due)) {
																	// get date
																	$pdate = '<i class="fa fa-calendar position-left"></i> ' . $this->Xin_model->set_date_format($r->project_date_due);
																} else {
																	$pdate = '';
																	$r->project_progress = 0;
																}
																//project_progress
																if ($r->project_progress <= 20) {
																	$progress_class = 'progress-danger';
																} else if ($r->project_progress > 20 && $r->project_progress <= 50) {
																	$progress_class = 'progress-warning';
																} else if ($r->project_progress > 50 && $r->project_progress <= 75) {
																	$progress_class = 'progress-info';
																} else {
																	$progress_class = 'progress-success';
																}

																// progress
																$pbar = '<p class="m-b-0-5">' . $this->lang->line('xin_completed') . ' <span class="pull-xs-right">' . $r->project_progress . '%</span></p><progress class="progress ' . $progress_class . ' progress-sm" value="' . $r->project_progress . '" max="100">' . $r->project_progress . '%</progress>';

																//status
																if ($r->project_status == 'not_started') {
																	$status = 'Not Started';
																} else if ($r->project_status == 'in_progress') {
																	$status = $this->lang->line('xin_in_progress');
																} else if ($r->project_status == 'on_hold') {
																	$status = 'On Hold';
																} else if ($r->project_status == 'completed') {
																	$status = $this->lang->line('xin_completed');
																} else {
																	$status = 'Cancelled';
																}

																// // priority
																// if($r->priority == 1) {
																// 	$priority = '<span class="label label-danger">'.$this->lang->line('xin_highest').'</span>';
																// } else if($r->priority ==2){
																// 	$priority = '<span class="label label-danger">'.$this->lang->line('xin_high').'</span>';
																// } else if($r->priority ==3){
																// 	$priority = '<span class="label label-primary">'.$this->lang->line('xin_normal').'</span>';
																// } else {
																// 	$priority = '<span class="label label-success">'.$this->lang->line('xin_low').'</span>';
																// }
															
																// //assigned user
																// if($r->assigned_to == '') {
																// 	$ol = $this->lang->line('xin_not_assigned');
																// } else {
																// 	$ol = '';
																// 	foreach(explode(',',$r->assigned_to) as $desig_id) {
																// 		$assigned_to = $this->Xin_model->read_user_info($desig_id);
																// 		if(!is_null($assigned_to)){
															
																// 		  $assigned_name = $assigned_to[0]->first_name.' '.$assigned_to[0]->last_name;
																// 		 if($assigned_to[0]->profile_picture!='' && $assigned_to[0]->profile_picture!='no file') {
																// 			$ol .= '<a href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title="'.$assigned_name.'"><span class="avatar box-32"><img src="'.base_url().'uploads/profile/'.$assigned_to[0]->profile_picture.'" class="user-image-hr" alt=""></span></a>';
																// 			} else {
																// 			if($assigned_to[0]->gender=='Male') { 
																// 				$de_file = base_url().'uploads/profile/default_male.jpg';
																// 			 } else {
																// 				$de_file = base_url().'uploads/profile/default_female.jpg';
																// 			 }
																// 			$ol .= '<a href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title="'.$assigned_name.'"><span class="avatar box-32"><img src="'.$de_file.'" class="user-image-hr" alt=""></span></a>';
																// 			}
																// 		} ////
																// 		else {
																// 			$ol .= '';
																// 		}
																// 	 }
																// 	 $ol .= '';
																// }
															
																$project_summary = '<div class="text-semibold"><a href="#">' . $r->project_title . '</a></div><div class="text-muted">' . $r->project_description . '</div>';
																?>
																<tr>
																	<td><?php echo $project_summary; ?></td>
																	<td><?php echo $r->project_date_start; ?></td>
																	<td><?php echo $status; ?></td>
																	<td><?php echo $pdate; ?></td>
																	<td><?php echo $pbar; ?></td>
																</tr>
															<?php endforeach; ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
									<div class="tab-pane active project-current-tab <?php echo $get_animate; ?>"
										id="left_tasks" style="display:none;">
										<div class="box <?php echo $get_animate; ?>">
											<div class="box-header with-border">
												<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
													<?php echo $this->lang->line('left_tasks'); ?>
												</h3>
											</div>
											<?php $task = $this->Task_model->get_all_task_using_user_id($user_id); ?>
											<div class="box-body">
												<div class="box-datatable table-responsive">
													<table
														class="datatables-demo table table-striped table-bordered xin_hrsale_table">
														<thead>
															<tr>
																<!-- <th><?php echo $this->lang->line('xin_view'); ?></th> -->
																<th><?php echo $this->lang->line('dashboard_xin_title'); ?>
																</th>
																<th><?php echo $this->lang->line('xin_end_date'); ?>
																</th>
																<th><?php echo $this->lang->line('dashboard_xin_status'); ?>
																</th>
																<!-- <th><?php echo $this->lang->line('xin_assigned_to'); ?>
																</th>
																<th><?php echo $this->lang->line('dashboard_xin_progress'); ?>
																</th> -->
															</tr>
														</thead>
														<tbody>
															<?php foreach ($task->result() as $r) { ?>
																<?php
																// task project
																$prj_task = $this->Project_model->read_new_project_information($r->task_projectid);
																if (!is_null($prj_task)) {
																	$prj_name = $prj_task[0]->project_title;
																} else {
																	$prj_name = '--';
																}

																/// set task progress
																if ($r->task_status == '' || $r->task_status == 0):
																	$progress = 0;
																else:
																	$progress = $r->task_status;
																endif;
																// // task progress
																// if($r->task_status == 'task_status') {
																// $progress_class = 'progress-danger';
																// } else if($r->task_status > 20 && $r->task_status <= 50){
																// $progress_class = 'progress-warning';
																// } else if($r->task_status > 50 && $r->task_status <= 75){
																// $progress_class = 'progress-info';
																// } else {
																// $progress_class = 'progress-success';
																// }
															
																// $progress_bar = '<p class="m-b-0-5">'.$this->lang->line('xin_completed').' <span class="pull-xs-right">'.$r->task_progress.'%</span></p><progress class="progress '.$progress_class.' progress-sm" value="'.$r->task_progress.'" max="100">'.$r->task_progress.'%</progress>';
																// task end date
																$tdate = $this->Xin_model->set_date_format($r->task_date_due);
																// task status
																if ($r->task_status == 'new') {
																	$status = 'new';
																} else if ($r->task_status == 'in_progress') {
																	$status = $this->lang->line('xin_in_progress');
																} else if ($r->task_status == 'testing') {
																	$status = 'Testing';
																} else if ($r->task_status == 'awaiting_feedback') {
																	$status = 'Awaiting Feedback';
																} else {
																	$status = 'Completed';
																}
																// task end date
																if (in_array('322', $role_resources_ids)) { //view
																	$view = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view_details') . '"><a href="#"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-arrow-circle-right"></span></button></a></span>';
																} else {
																	$view = '';
																}
																$combhr = $view;
																$task_name = $r->task_title . '<br>' . $this->lang->line('xin_project') . ': <a href="javascript::void(0)">' . $prj_name . '</a>';
																?>

																<tr>
																	<!-- <td><?php echo $combhr ?? ''; ?></td> -->
																	<td><?php echo $task_name; ?></td>
																	<td><?php echo $tdate; ?></td>
																	<td><?php echo $status; ?></td>
																</tr>
															<?php } ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="tab-pane <?php echo $get_animate; ?>" id="xin_payslips">
					<div class="box-body">
						<div class="row no-gutters row-bordered row-border-light">
							<div class="col-md-12">
								<div class="box <?php echo $get_animate; ?>">
									<div class="box-header with-border">
										<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
											<?php echo $this->lang->line('left_payment_history'); ?>
										</h3>
									</div>
									<?php $history = $this->Payroll_model->get_payroll_slip($user_id); ?>
									<div class="box-body">
										<div class="box-datatable table-responsive">
											<table
												class="datatables-demo table table-striped table-bordered xin_hrsale_table"
												id="xin_hr_table">
												<thead>
													<tr>
														<th><?php echo $this->lang->line('xin_action'); ?></th>
														<th><?php echo $this->lang->line('xin_payroll_net_payable'); ?>
														</th>
														<th><?php echo $this->lang->line('xin_salary_month'); ?></th>
														<th><i class="fa fa-calendar"></i>
															<?php echo $this->lang->line('xin_payroll_date_title'); ?>
														</th>
														<th><?php echo $this->lang->line('dashboard_xin_status'); ?>
														</th>
													</tr>
												</thead>
												<tbody>
													<?php foreach ($history->result() as $r) { ?>
														<?php
														// get addd by > template
														$user = $this->Xin_model->read_user_info($r->employee_id);
														// user full name
														if (!is_null($user)) {
															$full_name = $user[0]->first_name . ' ' . $user[0]->last_name;
															$emp_link = $user[0]->employee_id;
															$month_payment = date("F, Y", strtotime($r->salary_month));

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
															$payslip = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_view') . '"><a href="' . site_url() . 'admin/payroll/payslip/id/' . $r->payslip_key . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-arrow-circle-right"></span></button></a></span><span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_download') . '"><a href="' . site_url() . 'admin/payroll/pdf_create/p/' . $r->payslip_key . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-download"></span></button></a></span>';

															$ifull_name = nl2br($full_name . "\r\n <small class='text-muted'><i>" . $this->lang->line('xin_employees_id') . ': ' . $emp_link . "<i></i></i></small>\r\n <small class='text-muted'><i>" . $department_designation . '<i></i></i></small>');
															?>
															<tr>
																<td><?php echo $payslip; ?></td>
																<td><?php echo $p_amount; ?></td>
																<td><?php echo $month_payment; ?></td>
																<td><?php echo $created_at; ?></td>
																<td><?php echo $this->lang->line('xin_payroll_paid'); ?></td>
															</tr>
														<?php }
													} ?>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="tab-pane <?php echo $get_animate; ?>" id="xin_claims">
					<div class="box-body">
						<div class="row no-gutters row-bordered row-border-light">
							<div class="col-md-12">
								<div class="box <?php echo $get_animate; ?>">
									<div class="box-header with-border">
										<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
											Claims </h3>
									</div>
									<div class="box-body">
										<div class="box-datatable table-responsive">
											<table class="table table-striped table-bordered dataTable"
												id="xin_table_claims" style="width:100%;">
												<thead>
													<tr>
														<th><?php echo $this->lang->line('xin_action'); ?></th>
														<th>Employee</th>
														<th><?php echo $this->lang->line('xin_amount'); ?></th>
														<th>Advance</th>
														<th>Total Amount</th>
														<th>Date</th>
														<th>Reason of Claim</th>
														<th><?php echo $this->lang->line('xin_description'); ?></th>
														<th><?php echo $this->lang->line('xin_e_details_document_file'); ?>
														</th>
														<!-- <th>approve</th> -->

													</tr>
												</thead>
												<!-- <tbody>
												</tbody> -->
											</table>
										</div>
									</div>

								</div>
							</div>
							<div class='col-md-12'>
								<div class="box-header with-border">
									<h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
										Claims </h3>
								</div>
								<div class="box-body pb-2">
									<?php
									$attributes = array('name' => 'claims_info', 'id' => 'claims_info', 'autocomplete' => 'off');
									$hidden = array('u_claims_info' => 'UPDATE');
									echo form_open_multipart('admin/employees/claims_info', $attributes, $hidden);
									?>

									<?php
									// Hidden employee ID
									echo form_hidden('employee_id', $user_id);
									?>

									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label for="amount"><?php echo $this->lang->line('xin_amount'); ?> <i
														class="hrsale-asterisk">*</i></label>
												<input class="form-control"
													placeholder="<?php echo $this->lang->line('xin_amount'); ?>"
													name="amount" type="number" step="0.01">
											</div>
										</div>

										<div class="col-md-6">
											<div class="form-group">
												<label for="date">Date of Claim <i class="hrsale-asterisk">*</i></label>
												<input class="form-control" name="date" type="date"
													placeholder="Select date">
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label for="reason_of_claim">Reason of Claim <i
														class="hrsale-asterisk">*</i></label>
												<textarea class="form-control" name="reason_of_claim"
													placeholder="Enter reason of claim" rows="3"></textarea>
											</div>
										</div>

										<div class="col-md-6">
											<div class="form-group">
												<label
													for="document_file"><?php echo $this->lang->line('xin_e_details_document_file'); ?></label>
												<input type="file" class="form-control-file" id="document_file"
													name="document_file[]" multiple>
												<small><?php echo $this->lang->line('xin_e_details_d_type_file'); ?>
												</small>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label for="advance">Advance</label>
												<input type="number" class="form-control" name="advance"
													placeholder="Enter advance amount" step="0.01">
											</div>
										</div>

										<div class="col-md-6">
											<div class="form-group">
												<label for="total_amount">Total Amount</label>
												<input type="number" class="form-control" name="total_amount"
													placeholder="Enter total amount" step="0.01">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label for="description">Description</label>
												<textarea class="form-control" id="description" name="description"
													placeholder="Enter Description" rows="4"></textarea>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<div class="form-actions">
													<?php echo form_button(array(
														'name' => 'hrsale_form',
														'type' => 'submit',
														'class' => $this->Xin_model->form_button_class(),
														'content' => '<i class="fa fa-check-square-o"></i> ' . $this->lang->line('xin_save')
													)); ?>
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
				<div class="tab-pane <?php echo $get_animate; ?>" id="xin_attendance">
					<div class="box-body">
						<div class="row no-gutters row-bordered row-border-light">
							<div class="col-md-12">
								<?php
								$month_year = date('Y-m');
								$date = strtotime(date("Y-m-d"));
								$day = date('d', $date);
								$month = date('m', $date);
								$year = date('Y', $date);
								$daysInMonth = cal_days_in_month(0, $month, $year);

								?>
								<div class="box <?php echo $get_animate; ?>">
									<div class="box-header with-border">
										<h5>
											<?php echo date('F Y', strtotime($month_year ?? date('Y-m'))); ?>
										</h5>
										<div class="box-tools pull-right"> A: Absent, P: Present, H: Holiday, L:
											Leave,WO: Weekly Off</div>
									</div>
									<div class="box-body">
										<div class="box-datatable table-responsive">
											<table class="datatables-demo table table-striped table-bordered"
												id="xin_table">
												<thead>
													<tr>
														<th><?php echo $this->lang->line('xin_employee'); ?></th>
														<?php

														for ($i = 1; $i <= $daysInMonth; $i++): ?>
															<?php $i = str_pad($i, 2, 0, STR_PAD_LEFT); ?>
															<?php
															$tdate = $year . '-' . $month . '-' . $i;
															//Convert the date string into a unix timestamp.
															$unixTimestamp = strtotime($tdate);
															//Get the day of the week
															$dayOfWeek = date("D", $unixTimestamp);
															?>
															<th><strong><?php echo '<div>' . $i . ' </div><span style="text-decoration:underline;">' . $dayOfWeek . '</span>'; ?></strong>
															</th>
														<?php endfor; ?>
														<th width="100px">
															<?php echo $this->lang->line('xin_timesheet_workdays'); ?>
														</th>
														<th width="100px"><?php echo 'Total Work'; ?></th>
													</tr>
												</thead>
												<tbody>
													<?php
													$xin_employees = $this->Xin_model->read_user_info($user_id);
													$j = 0;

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

															<td><?php echo "Total Worked: {$total_hours} Hours {$total_minutes} Minutes"; ?>
															</td>
														</tr>
													<?php endforeach; ?>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="tab-pane <?php echo $get_animate; ?>" id="xin_role_access">
					<?php $role_resources = $this->Roles_model->read_role_information($user_role_id)[0]; ?>
					<div class="box-body">

						<?php $attributes = array('name' => 'edit_role', 'id' => 'edit_role', 'autocomplete' => 'off', 'class' => '"m-b-1'); ?>
						<?php $hidden = array('_method' => 'EDIT', 'ext_name' => $role_resources->role_name, '_token' => $eid); ?>
						<?php echo form_open('admin/employees/update_role/' . $eid, $attributes, $hidden); ?>
						<div class="row">
							<div class="col-md-3">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group">
											<label for="role_name"><?php echo $this->lang->line('xin_role_name'); ?><i
													class="hrsale-asterisk">*</i></label>
											<input class="form-control"
												placeholder="<?php echo $this->lang->line('xin_role_name'); ?>"
												name="role_name" type="text"
												value="<?php echo $role_resources->role_name; ?>" readonly>
										</div>
									</div>
								</div>
								<div class="row">
									<input type="checkbox" name="role_resources[]" value="0" checked
										style="display:none;" />
									<div class="col-md-12">
										<div class="form-group">
											<label
												for="role_access"><?php echo $this->lang->line('xin_role_access'); ?><i
													class="hrsale-asterisk">*</i></label>
											<select class="form-control custom-select" id="role_access_modal"
												name="role_access" data-plugin="select_hrm"
												data-placeholder="<?php echo $this->lang->line('xin_role_access'); ?>">
												<option value="">&nbsp;</option>
												<option value="1" <?php if ($role_resources->role_access == 1): ?>
														selected="selected" <?php endif; ?>>
													<?php echo $this->lang->line('xin_role_all_menu'); ?>
												</option>
												<option value="2" <?php if ($role_resources->role_access == 2): ?>
														selected="selected" <?php endif; ?>>
													<?php echo $this->lang->line('xin_role_cmenu'); ?>
												</option>
											</select>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-12">
										<p><strong><?php echo $this->lang->line('xin_role_note_title'); ?></strong></p>
										<p><?php echo $this->lang->line('xin_role_note1'); ?></p>
										<p><?php echo $this->lang->line('xin_role_note2'); ?></p>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group">
											<label
												for="resources"><?php echo $this->lang->line('xin_role_resource'); ?></label>
											<div id="all_resources">
												<div class="demo-section k-content">
													<div>
														<div id="treeview_m1"></div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group">
											<div id="all_resources">
												<div class="demo-section k-content">
													<div>
														<div id="treeview_m2"></div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group">
											<div id="all_resources">
												<div class="demo-section k-content">
													<div>
														<div id="treeview_m3"></div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php echo form_button(array('data-dismiss' => 'modal', 'type' => 'button', 'class' => 'btn btn-secondary', 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_close'))); ?>
						<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_update'))); ?>

					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function () {

		if ($.fn.select2) {
			$('#idtype').select2({
				placeholder: 'Select Identification Type',
				width: '100%'
			});
		}

		const $container = $("#idFieldsContainer");
		const existingIds = JSON.parse($("#existingIdsJson").val() || "{}");

		// Function to create and show input fields dynamically
		function renderIdFields(selectedIds) {
			$container.empty(); // clear previous fields

			selectedIds.forEach(function (id) {
				const typeName = $("#idtype option[value='" + id + "']").text();
				const existingValue = existingIds[id] || '';

				const fieldHtml = `
				<div class="col-md-4 id-field" id="id_field_${id}">
					<div class="form-group">
						<label for="id_input_${id}">${typeName} Number</label>
						<input type="text"
							class="form-control"
							name="id_no[${id}]"
							id="id_input_${id}"
							placeholder="Enter ${typeName} Number"
							value="${existingValue}">
					</div>
				</div>
			`;
				$container.append(fieldHtml);
			});
		}

		// When the page loads (for edit form)
		const initiallySelected = $("#idtype").val() || [];
		renderIdFields(initiallySelected);

		// When user changes the ID type selection
		$("#idtype").on("change", function () {
			renderIdFields($(this).val() || []);
		});

		$('[name="employee_id"]').change(function () {
			$('[name="username"]').val($(this).val());
		});
		//  [name="permanent_village"]
	});
</script>
<?php
$role_resources_ids = $this->Roles_model->get_user_access_by_role($eid);
if ($role_resources_ids) {
	$role_resources_ids = $role_resources_ids[0]->role_resources;
	$role_resources_ids = explode(',', $role_resources_ids);
} else {
	$role_resources_ids = [];
}
?>
<script type="text/javascript"
	src="<?php echo base_url(); ?>skin/hrsale_assets/vendor/jquery/jquery-3.2.1.min.js"></script>
<script type="text/javascript">
	var jQuery_3_2_1 = $.noConflict(true);
</script>
<script type="text/javascript" src="<?php echo base_url(); ?>skin/hrsale_assets/vendor/kendo/kendo.all.min.js"></script>
<?php $this->load->view('admin/roles/role_values'); ?>
<script>

	$('.amount').on('input', function () {
		var amount = 0;
		$('.amount').each(function () {
			var val = parseFloat($(this).val()) || 0;
			amount += val;
		});	
		$('#breakDownTotal').val(amount);
	});
	var role_resources_ids = <?= json_encode($role_resources_ids) ?>;

	initRoleTreeView({
		selector: "#treeview_m",
		roleResources: role_resources_ids,
		checkboxClass: "role-checkbox-modal"
	});

	$("#role_access_modal").change(function () {
		var sel_val = $(this).val();
		if (sel_val == '1') {
			$('.role-checkbox-modal').prop('checked', true);
		} else {
			$('.role-checkbox-modal').prop("checked", false);
		}
	});


	function onCheck() {
		var checkedNodes = [],
			treeView = jQuery_3_2_1("#treeview").data("kendoTreeView"),
			message;
		//checkedNodeIds(treeView.dataSource.view(), checkedNodes);
		jQuery("#result").html(message);
	}
</script>
