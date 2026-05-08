<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<?php $system = $this->Xin_model->read_setting_info(1); ?>
<?php
$reports_to = get_reports_team_data($session['user_id']); ?>
<style>
	table.dataTable td .dropdown-menu {
		position: absolute !important;
		transform: translate3d(0, 30px, 0) !important;
	}

	.doc_dot {
		background: transparent;
		border: none;
		padding: 0;
		box-shadow: none !important;
	}

	.doc_dot:hover {
		box-shadow: none !important;
	}
</style>
<?php if (has_access('13.2')) { ?>
	<div class="row <?php echo $get_animate; ?>">
		<div class="col-sm-6 col-lg-3">
			<div class="card p-3">
				<div class="d-flex align-items-center">
					<span class="stamp-hrsale-4 stamp-hrsale-md bg-hrsale-success-4 mr-3">
						<i class="fa fa-user"></i>
					</span>
					<div>
						<h5 class="mb-1">
							<b>
								<?php echo active_employees(); ?>
								<small>
									<?php echo $this->lang->line('xin_employees_active'); ?>
								</small>
							</b>
						</h5>
					</div>
				</div>
			</div>
		</div>
		<div class="col-sm-6 col-lg-3">
			<div class="card p-3">
				<div class="d-flex align-items-center">
					<span class="stamp-hrsale-4 stamp-hrsale-md bg-hrsale-danger-4 mr-3">
						<i class="fa fa-user-times"></i>
					</span>
					<div>
						<h5 class="mb-1"><b><?php echo inactive_employees(); ?>
								<small><?php echo $this->lang->line('xin_employees_inactive'); ?></small></b></h5>
					</div>
				</div>
			</div>
		</div>
		<div class="col-sm-6 col-lg-3">
			<div class="card p-3">
				<div class="d-flex align-items-center">
					<span class="stamp-hrsale-4 stamp-hrsale-md bg-hrsale-secondary mr-3">
						<i class="fa fa-male"></i>
					</span>
					<div>
						<h5 class="mb-1"><b><?php echo $this->Xin_model->male_employees(); ?>%
								<small><?php echo $this->lang->line('xin_gender_male'); ?></small></b></h5>
					</div>
				</div>
			</div>
		</div>
		<div class="col-sm-6 col-lg-3">
			<div class="card p-3">
				<div class="d-flex align-items-center">
					<span class="stamp-hrsale-4 stamp-hrsale-md bg-hrsale-warning-4 mr-3">
						<i class="fa fa-female"></i>
					</span>
					<div>
						<h5 class="mb-1"><b><?php echo $this->Xin_model->female_employees(); ?>%
								<small><?php echo $this->lang->line('xin_gender_female'); ?></small></b></h5>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php } ?>

<?php if (has_access('13.2')) { ?>
	<div id="filter_hrsale" class="collapse add-formd <?php echo $get_animate; ?>" data-parent="#accordion" style="">
		<div class="box mb-4 <?php echo $get_animate; ?>">
			<div class="box-header  with-border">
				<h3 class="box-title"><?php echo $this->lang->line('xin_filter_employee'); ?></h3>
				<div class="box-tools pull-right"> <a class="text-dark collapsed" data-toggle="collapse"
						href="#filter_hrsale" aria-expanded="false">
						<button type="button" class="btn btn-xs btn-primary"> <span class="fa fa-minus"></span>
							<?php echo $this->lang->line('xin_hide'); ?></button>
					</a>
				</div>
			</div>
			<div class="box-body">
				<div class="row">
					<div class="col-md-12">
						<?php $attributes = array('name' => 'ihr_report', 'id' => 'ihr_report', 'autocomplete' => 'off', 'class' => 'add form-hrm'); ?>
						<?php $hidden = array('user_id' => $session['user_id']); ?>
						<?php echo form_open('admin/employees/employees_list', $attributes, $hidden); ?>
						<?php
						$data = array(
							'type' => 'hidden',
							'name' => 'date_format',
							'id' => 'date_format',
							'value' => $this->Xin_model->set_date_format(date('Y-m-d')),
							'class' => 'form-control',
						);
						echo form_input($data);
						?>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="first_name"><?php echo $this->lang->line('left_company'); ?></label>
									<select class="form-control" name="company_id" id="filter_company"
										data-plugin="select_hrm"
										data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
										<option value="0"><?php echo $this->lang->line('xin_acc_all'); ?></option>
										<?php foreach ($get_all_companies as $company) { ?>
											<option value="<?php echo $company->company_id ?>"><?php echo $company->name ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="col-md-3" id="location_ajaxflt">
								<div class="form-group">
									<label for="name"><?php echo $this->lang->line('left_location'); ?></label>
									<select name="location_id" id="filter_location" class="form-control"
										data-plugin="select_hrm"
										data-placeholder="<?php echo $this->lang->line('left_location'); ?>">
										<option value="0"><?php echo $this->lang->line('xin_acc_all'); ?></option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group" id="department_ajaxflt">
									<label for="department"><?php echo $this->lang->line('left_department'); ?></label>
									<select class="form-control" id="filter_department" name="department_id"
										data-plugin="select_hrm"
										data-placeholder="<?php echo $this->lang->line('left_department'); ?>">
										<option value="0"><?php echo $this->lang->line('xin_acc_all'); ?></option>
									</select>
								</div>
							</div>
							<div class="col-md-2" id="designation_ajaxflt">
								<div class="form-group">
									<label for="designation"><?php echo $this->lang->line('xin_designation'); ?></label>
									<select class="form-control" name="designation_id" data-plugin="select_hrm"
										id="filter_designation"
										data-placeholder="<?php echo $this->lang->line('xin_designation'); ?>">
										<option value="0"><?php echo $this->lang->line('xin_acc_all'); ?></option>
									</select>
								</div>
							</div>
							<div class="col-md-1"><label
									for="designation">&nbsp;</label><?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_get'))); ?>
							</div>
						</div>
						<!--<div class="form-actions box-footer"> <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_get'))); ?> </div>-->
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php } ?>

<?php if (has_access('201')) { ?>
	<div class="box mb-4 <?php echo $get_animate; ?>">
		<div id="accordion">
			<div class="box-header  with-border">
				<h3 class="box-title">
					<?php echo $this->lang->line('xin_add_new'); ?>
					<?php echo $this->lang->line('xin_employee'); ?>
				</h3>
				<div class="box-tools pull-right">
					<a href="<?php echo base_url(); ?>uploads/csv/sample-employee.xlsx" class="btn btn-xs btn-primary">
						<i class="fa fa-download"></i>
						<?php echo $this->lang->line('xin_employee_import_download_sample'); ?>
					</a>
					<label class="btn btn-xs btn-primary" style="margin-top:7px">
						Import
						<input type="file" id="excelUpload" style="display:none;" accept=".csv, .xlsx, .xls">
					</label>
					<a href="/../employees/export" class="btn btn-xs btn-primary"> Export </a>
					<small class="tag-line"><?php echo $this->lang->line('xin_employee_imp_allowed_size'); ?></small>
					<!-- <div class="form-group">
						<fieldset class="form-group">
							<input type="file" class="form-control-file" id="file" name="file">
							<small><?php echo $this->lang->line('xin_employee_imp_allowed_size'); ?></small>
						</fieldset>
					</div> -->
					<a class="text-dark collapsed" data-toggle="collapse" href="#add_form" aria-expanded="false">
						<button type="button" class="btn btn-xs btn-primary">
							<span class="ion ion-md-add"></span>
							<?php echo $this->lang->line('xin_add_new'); ?>
						</button>
					</a>
				</div>
			</div>
			<div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion"
				style="overflow-y:scroll;">
				<div class="box-body">
					<?php $attributes = array('name' => 'add_employee', 'id' => 'xin-form', 'autocomplete' => 'off'); ?>
					<?php $hidden = array('_user' => $session['user_id']); ?>
					<?php echo form_open_multipart('admin/employees/add_employee', $attributes, $hidden); ?>
					<div class="form-body">
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="id_type" class="control-label">
										Employee ID Type
										<i class="hrsale-asterisk">*</i>
									</label>
									<select class="form-control" name="id_type" data-plugin="select_hrm" id="id_type"
										data-placeholder="Select Employee ID Type">
										<option value="M">
											M
										</option>
										<option value="C">
											C
										</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="employee_id">Unique
										<?php echo $this->lang->line('dashboard_employee_id'); ?>
									</label>
									<i class="hrsale-asterisk">*</i>
									<input class="form-control" id="employee_id"
										placeholder="<?php echo $this->lang->line('dashboard_employee_id'); ?>"
										name="employee_id" type="text"
										value="<?php echo str_pad($last_employee_id, 4, '0', STR_PAD_LEFT); ?>">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="first_name">Full Name
										<i class="hrsale-asterisk">*</i></label>
									<input class="form-control" id="first_name" placeholder="<?php echo 'Full Name' ?>"
										name="first_name" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="uidia">UIDIA <i class="hrsale-asterisk">*</i></label>
									<input class="form-control" id="uidia" placeholder="UIDIA Number" name="uidia"
										type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="pan">PAN ID</label>
									<input class="form-control" id="pan" placeholder="Pan Number" name="pan" type="text"
										value="">
								</div>
							</div>

							<!-- <div class="col-md-6">
								<div class="form-group">
									<label for="last_name"
										class="control-label"><?php echo $this->lang->line('xin_employee_last_name'); ?><i
											class="hrsale-asterisk">*</i></label>
									<input class="form-control"
										placeholder="<?php echo $this->lang->line('xin_employee_last_name'); ?>"
										name="last_name" type="text" value="">
								</div>
							</div> -->
							<!-- father name -->
							<div class="col-md-3">
								<div class="form-group">
									<label for="father_name">Father Name</label>
									<input class="form-control" id="father_name" placeholder="Father Name"
										name="father_name" type="text">
								</div>
							</div>
							<!-- contact no -->
							<div class="col-md-3">
								<div class="form-group">
									<label for="contact_no"
										class="control-label"><?php echo $this->lang->line('xin_contact_number'); ?></label>
									<input class="form-control"
										placeholder="<?php echo $this->lang->line('xin_contact_number'); ?>"
										name="contact_no" type="text" value="" id="contact_no">
								</div>
							</div>
							<!-- email -->
							<div class="col-md-3">
								<div class="form-group">
									<label for="email" class="control-label">Personal
										<?php echo $this->lang->line('dashboard_email'); ?> ID
									</label>
									<input class="form-control"
										placeholder="<?php echo $this->lang->line('dashboard_email'); ?>" name="email"
										type="text" value="" id="email">
								</div>
							</div>
							<!-- Gender -->
							<div class="col-md-3">
								<div class="form-group">
									<label for="gender"
										class="control-label"><?php echo $this->lang->line('xin_employee_gender'); ?><i
											class="hrsale-asterisk">*</i></label>
									<select class="form-control" name="gender" data-plugin="select_hrm" id="gender"
										data-placeholder="<?php echo $this->lang->line('xin_employee_gender'); ?>">
										<option value="Male"><?php echo $this->lang->line('xin_gender_male'); ?>
										</option>
										<option value="Female"><?php echo $this->lang->line('xin_gender_female'); ?>
										</option>
									</select>
								</div>
							</div>
							<!-- date of birth  -->
							<div class="col-md-3">
								<div class="form-group">
									<label for="date_of_birth"><?php echo $this->lang->line('xin_employee_dob'); ?>
									</label>
									<input class="form-control date_of_birth" readonly id="date_of_birth"
										placeholder="<?php echo $this->lang->line('xin_employee_dob'); ?>"
										name="date_of_birth" type="text" value="">
								</div>
							</div>
							<!-- blood group -->
							<div class="col-md-3">
								<div class="form-group">
									<label for="blood_group"><?php echo $this->lang->line('xin_blood_group'); ?></label>
									<select class="form-control" name="blood_group" id="blood_group"
										data-plugin="select_hrm"
										data-placeholder="<?php echo $this->lang->line('xin_blood_group'); ?>">
										<option value=""></option>
										<option value="A+">A+</option>
										<option value="A-">A-</option>
										<option value="B+">B+</option>
										<option value="B-">B-</option>
										<option value="AB+">AB+</option>
										<option value="AB-">AB-</option>
										<option value="O+">O+</option>
										<option value="O-">O-</option>
									</select>
								</div>
							</div>
							<?php $all_education_level = $this->Employees_model->all_education_level(); ?>
							<?php $all_countries = $this->Xin_model->get_countries(); ?>

							<!-- nation id -->
							<div class="col-md-3">
								<div class="form-group">
									<label for="nationality_id"><?php echo $this->lang->line('xin_nationality'); ?></label>
									<select class="form-control" name="nationality_id" id="nationality_id"
										data-plugin="select_hrm"
										data-placeholder="<?php echo $this->lang->line('xin_nationality'); ?>">
										<option value="">
											<?php echo $this->lang->line('xin_select_one'); ?>
										</option>
										<?php foreach ($all_countries as $country) { ?>
											<option value="<?php echo $country->country_id; ?>">
												<?php echo $country->country_name; ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>
							<!-- education  -->
							<div class="col-md-3">
								<div class="form-group">
									<label for="education_level">Educational Qualification</label>
									<select class="form-control" name="education_level" id="education_level"
										data-plugin="select_hrm"
										data-placeholder="<?php echo $this->lang->line('xin_e_details_edu_level'); ?>">
										<?php foreach ($all_education_level as $education_level) { ?>
											<option value="<?php echo $education_level->education_level_id ?>">
												<?php echo $education_level->name ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>
							<!-- uan -->
							<div class="col-md-3">
								<div class="form-group">
									<label for="uaz">UAN</label>
									<input class="form-control" placeholder="UAN" id="uaz" name="uaz" type="text" value="">
								</div>
							</div>
							<!-- epic -->
							<!-- <div class="col-md-3">
								<div class="form-group">
									<label for="esip">ESIC</label>
									<input class="form-control" placeholder="ESIC" id="esip" name="esip" type="text"
										value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="lwf">LWF</label>
									<input class="form-control" placeholder="LWF" id="lwf" name="lwf" type="text" value="">
								</div>
							</div> -->

							<div class="col-md-3">
								<div class="form-group">
									<label for="idtype">Identification Type
									</label>
									<select class="form-control" name="idtype[]" id="idtype" data-plugin="select_hrm"
										data-placeholder="Select Identification Type" multiple="multiple">
										<option value=""></option>
										<?php if ($id_type) {
											foreach ($id_type as $i) { ?>
												<option value="<?php echo $i->id ?>" ?><?php echo $i->id_name ?></option>
											<?php }
										} ?>
									</select>
								</div>
							</div>
						</div>

						<div class="row" id="idFieldsContainer"></div>

						<hr class="mx-2">
						<h5>Bank Details</h5>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="bank_name">Bank Name</label>
									<select class="form-control" name="bank_name" id="bank_name">
										<option value="">Select Bank</option>
										<option value="State Bank of India">State Bank of India</option>
										<option value="HDFC Bank">HDFC Bank</option>
										<option value="ICICI Bank">ICICI Bank</option>
										<option value="Axis Bank">Axis Bank</option>
										<option value="Bank of Baroda">Bank of Baroda</option>
										<option value="Punjab National Bank">Punjab National Bank</option>
										<option value="Canara Bank">Canara Bank</option>
										<option value="Union Bank of India">Union Bank of India</option>
										<option value="IDBI Bank">IDBI Bank</option>
										<option value="Kotak Mahindra Bank">Kotak Mahindra Bank</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="bank_branch">Bank Branch</label>
									<input class="form-control" placeholder="Bank Branch" id="bank_branch"
										name="bank_branch" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="ac_number">A/C Number</label>
									<input class="form-control" placeholder="A/C Number" id="ac_number" name="ac_number"
										type="number" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="ifsc">IFSC</label>
									<input class="form-control" placeholder="IFSC" id="ifsc" name="ifsc" type="text"
										value="">
								</div>
							</div>
						</div>
						<h5>Present Address</h5>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="present_village">Village</label>
									<input class="form-control" placeholder="Village" name="present_village"
										id="present_village" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="present_post_office">Post Office</label>
									<input class="form-control" placeholder="Post Office" name="present_post_office"
										id="present_post_office" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="present_police_station">Police Station</label>
									<input class="form-control" placeholder="Police Station" name="present_police_station"
										id="present_police_station" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="present_district">District</label>
									<input class="form-control" placeholder="District" name="present_district"
										id="present_district" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="present_state">State</label>
									<input class="form-control" placeholder="State" name="present_state" id="present_state"
										type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="present_pin_code">Pin Code</label>
									<input class="form-control" placeholder="Pin Code" name="present_pin_code"
										id="present_pin_code" type="text" value="">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="form-group">
								<div class="form-check">
									<input class="form-check-input" type="checkbox" id="sameAsPresent">
									<label class="form-check-label" for="sameAsPresent">
										Permanent Address is the same as Present Address
									</label>
								</div>
							</div>
						</div>
						<h5>Permanent Address</h5>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="permanent_village">Village</label>
									<input class="form-control" placeholder="Village" name="permanent_village"
										id="permanent_village" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="permanent_post_office">Post Office</label>
									<input class="form-control" placeholder="Post Office" name="permanent_post_office"
										id="permanent_post_office" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="permanent_police_station">Police Station</label>
									<input class="form-control" placeholder="Police Station" name="permanent_police_station"
										id="permanent_police_station" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="permanent_district">District</label>
									<input class="form-control" placeholder="District" name="permanent_district"
										id="permanent_district" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="permanent_state">State</label>
									<input class="form-control" placeholder="State" name="permanent_state"
										id="permanent_state" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="permanent_pin_code">Pin Code</label>
									<input class="form-control" placeholder="Pin Code" name="permanent_pin_code"
										id="permanent_pin_code" type="text" value="">
								</div>
							</div>
						</div>
						<h5>Emergency Contact</h5>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="emergency_contact_number">Emergency Contact Number</label>
									<input class="form-control" placeholder="Emergency Contact Number"
										id="emergency_contact_number" name="emergency_contact_number" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="emergency_contact_email">Emergency Contact Email</label>
									<input class="form-control" placeholder="Emergency Contact Email"
										id="emergency_contact_email" name="emergency_contact_email" type="email" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="emergency_contact_name">Emergency Contact Name</label>
									<input class="form-control" placeholder="Emergency Contact Name"
										id="emergency_contact_name" name="emergency_contact_name" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="emergency_contact_relationship">Emergency Contact Relationship</label>
									<select class="form-control" name="emergency_contact_relationship"
										data-plugin="select_hrm" id="emergency_contact_relationship"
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
							<?php $ethnicity_type = $this->Xin_model->get_ethnicity_type(); ?>
							<div class="col-md-3">
								<div class="form-group">
									<label for="ethnicity_type"
										class="control-label"><?php echo $this->lang->line('xin_ethnicity_type_title'); ?></label>
									<select class="form-control" name="ethnicity_type" id="ethnicity_type"
										data-plugin="select_hrm"
										data-placeholder="<?php echo $this->lang->line('xin_ethnicity_type_title'); ?>">
										<option value=""></option>
										<?php foreach ($ethnicity_type->result() as $itype) { ?>
											<option value="<?php echo $itype->ethnicity_type_id ?>">
												<?php echo $itype->type ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>
						</div>
						<h4>Employment Details</h4><br>
						<div class="row">
							<?php if ($user_info[0]->user_role_id == 1) { ?>
								<div class="col-md-3">
									<div class="form-group">
										<label for="company_id"><?php echo $this->lang->line('left_company'); ?>
											<i class="hrsale-asterisk">*</i>
										</label>
										<select class="form-control" name="company_id" id="aj_company" data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
											<option value=""></option>
											<?php foreach ($get_all_companies as $company) { ?>
												<option value="<?php echo $company->company_id ?>">
													<?php echo $company->name ?>
												</option>
											<?php } ?>
										</select>
									</div>
								</div>
							<?php } else { ?>
								<?php $ecompany_id = $user_info[0]->company_id; ?>
								<div class="col-md-3">
									<div class="form-group">
										<label for="company_id"><?php echo $this->lang->line('left_company'); ?><i
												class="hrsale-asterisk">*</i></label>
										<select class="form-control" name="company_id" id="aj_company" data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
											<option value=""></option>
											<?php foreach ($get_all_companies as $company) { ?>
												<?php if ($ecompany_id == $company->company_id): ?>
													<option value="<?php echo $company->company_id ?>">
														<?php echo $company->name ?>
													</option>
												<?php endif; ?>
											<?php } ?>
										</select>
									</div>
								</div>
							<?php } ?>
							<div class="col-md-3" id="location_ajax">
								<div class="form-group">
									<label for="location_id">Location<i class="hrsale-asterisk">*</i></label>
									<select disabled="disabled" name="location_id" id="location_id" class="form-control"
										data-plugin="select_hrm" data-placeholder="Location">
										<option value=""></option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="date_of_joining"
										class="control-label"><?php echo $this->lang->line('xin_employee_doj'); ?><i
											class="hrsale-asterisk">*</i></label>
									<input class="form-control date_of_joining" readonly
										placeholder="<?php echo $this->lang->line('xin_employee_doj'); ?>"
										name="date_of_joining" type="text" value="" id="date_of_joining">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group" id="department_ajax">
									<label for="department"><?php echo $this->lang->line('xin_employee_department'); ?> <i
											class="hrsale-asterisk">*</i></label>
									<select class="form-control" name="department_id" data-plugin="select_hrm"
										data-placeholder="<?php echo $this->lang->line('xin_employee_department'); ?>"
										disabled="disabled" id="department_id">
										<option value=""></option>
									</select>
								</div>
							</div>

							<?php if ($system[0]->is_active_sub_departments == 'yes') { ?>
								<div class="col-md-4" id="subdepartment_ajax">
									<div class="form-group">
										<label for="designation"><?php echo $this->lang->line('xin_hr_sub_department'); ?><i
												class="hrsale-asterisk">*</i></label>
										<select class="form-control" name="subdepartment_id" data-plugin="select_hrm"
											disabled="disabled" id="subdepartment_ajax"
											data-placeholder="<?php echo $this->lang->line('xin_employee_department'); ?>">
											<option value=""></option>
										</select>
									</div>
								</div>
							<?php } else { ?>
								<input type="hidden" name="subdepartment_id" value="YES" />
							<?php } ?>

							<div class="col-md-3" id="designation_ajax">
								<div class="form-group">
									<label for="designation"><?php echo $this->lang->line('xin_designation'); ?><i
											class="hrsale-asterisk">*</i></label>
									<select class="form-control" name="designation_id" data-plugin="select_hrm"
										disabled="disabled" id="designation_id"
										data-placeholder="<?php echo $this->lang->line('xin_designation'); ?>">
										<option value=""></option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="skill_category">Skill Category</label>
									<!-- <input class="form-control"
										placeholder="Skill Category"
										name="skill_category" type="text" value="" id="skill_category"> -->

									<select class="form-control" name="skill_category" data-plugin="select_hrm"
										id="skill_category" data-placeholder="Skill Category">
										<option value="Up Skill">Up Skill</option>
										<option value="High Skill">High Skill</option>
										<option value="Semi Skill">Semi Skill</option>
										<option value="Unskill">Unskill</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="type_of_employment">Type of Employment</label>
									<select class="form-control" name="type_of_employment" id="type_of_employment">
										<option value="">Select Employment Type</option>
										<option value="Full Time">Full Time</option>
										<option value="Part Time">Part Time</option>
										<option value="Contract">Contract</option>
										<option value="Temporary">Temporary</option>
										<option value="Internship">Internship</option>
										<option value="Probation">Probation</option>
										<option value="Consultant">Consultant</option>
										<option value="Freelancer">Freelancer</option>
										<option value="Work From Home">Work From Home</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="role">
										<?php echo $this->lang->line('xin_employee_role'); ?>
										<i class="hrsale-asterisk">*</i>
									</label>
									<select class="form-control" name="role" data-plugin="select_hrm" id="role"
										data-placeholder="<?php echo $this->lang->line('xin_employee_role'); ?>">

										<?php foreach ($all_user_roles as $role) { ?>

											<?php if ($user_info[0]->user_role_id == 1) { ?>

												<option value="<?php echo $role->role_id ?>" <?php
												   if (!empty($assigned_roles) && in_array($role->role_id, $assigned_roles)) {
													   echo 'selected';
												   }
												   ?>>
													<?php echo $role->role_name ?>
												</option>

											<?php } else { ?>

												<?php if ($role->role_id != 1) { ?>
													<option value="<?php echo $role->role_id ?>" <?php
													   if (!empty($assigned_roles) && in_array($role->role_id, $assigned_roles)) {
														   echo 'selected';
													   }
													   ?>>
														<?php echo $role->role_name ?>
													</option>
												<?php } ?>

											<?php } ?>

										<?php } ?>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="username"><?php echo $this->lang->line('dashboard_username'); ?><i
											class="hrsale-asterisk">*</i></label>
									<input class="form-control"
										placeholder="<?php echo $this->lang->line('dashboard_username'); ?>" name="username"
										type="text" value="" id="username">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="work_email">Work Email</label>
									<input class="form-control" placeholder="Work Email" name="work_email" id="work_email"
										type="email" value="">
								</div>
							</div>
							<!-- <div class="col-md-3">
								<div class="form-group">
									<label
										for="xin_employee_password"><?php echo $this->lang->line('xin_employee_password'); ?>
										<i class="hrsale-asterisk">*</i></label>
									<input class="form-control"
										placeholder="<?php echo $this->lang->line('xin_employee_password'); ?>"
										name="password" id="password" type="password" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="confirm_password"
										class="control-label"><?php echo $this->lang->line('xin_employee_cpassword'); ?><i
											class="hrsale-asterisk">*</i></label>
									<input class="form-control"
										placeholder="<?php echo $this->lang->line('xin_employee_cpassword'); ?>"
										name="confirm_password" id="confirm_password" type="password" value="">
								</div>
							</div> -->
							<div class="col-md-3">
								<div class="form-group position-relative">
									<label for="xin_employee_password">
										<?php echo $this->lang->line('xin_employee_password'); ?>
										<i class="hrsale-asterisk">*</i>
									</label>
									<div class="input-group">
										<input class="form-control"
											placeholder="<?php echo $this->lang->line('xin_employee_password'); ?>"
											name="password" id="password" type="password" value="aec@123">
										<span class="input-group-text" id="togglePassword" style="cursor:pointer;">
											<i class="fa fa-eye"></i>
										</span>
									</div>
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group position-relative">
									<label for="confirm_password" class="control-label">
										<?php echo $this->lang->line('xin_employee_cpassword'); ?>
										<i class="hrsale-asterisk">*</i>
									</label>
									<div class="input-group">
										<input class="form-control"
											placeholder="<?php echo $this->lang->line('xin_employee_cpassword'); ?>"
											name="confirm_password" id="confirm_password" type="password" value="aec@123">
										<span class="input-group-text" id="toggleConfirmPassword" style="cursor:pointer;">
											<i class="fa fa-eye"></i>
										</span>
									</div>
								</div>
							</div>

							<div class="col-md-3">
								<div class="form-group position-relative">
									<label for="etime_empcode" class="control-label">
										Zkteco Empcode
									</label>
									<div class="input-group">
										<input class="form-control" placeholder="Zkteco Empcode" name="etime_empcode"
											id="etime_empcode" type="text" value="">
									</div>
								</div>
							</div>

							<?php if (!has_access('13')) { ?>
								<div class="col-md-3">
									<div class="form-group">
										<label for="reports_to">
											<?php echo $this->lang->line('xin_reports_to'); ?>
										</label>

										<select name="reports_to[]" id="reports_to" multiple class="form-control"
											data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('xin_reports_to'); ?>">

											<?php foreach (get_reports_to() as $reports_to) { ?>
												<?php if ($reports_to->user_id == $session['user_id']): ?>
													<option value="<?php echo $reports_to->user_id ?>" <?php
													   if (!empty($assigned_reports_to) && in_array($reports_to->user_id, $assigned_reports_to)) {
														   echo 'selected';
													   }
													   ?>>
														<?php echo $reports_to->first_name . ' ' . $reports_to->last_name; ?>
													</option>
												<?php endif; ?>
											<?php } ?>

										</select>
									</div>
								</div>

							<?php } else { ?>

								<div class="col-md-3">
									<div class="form-group">
										<label for="reports_to">
											<?php echo $this->lang->line('xin_reports_to'); ?>
										</label>

										<select name="reports_to[]" id="reports_to" multiple class="form-control"
											data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('xin_reports_to'); ?>">

											<?php foreach (get_reports_to() as $reports_to) { ?>
												<option value="<?php echo $reports_to->user_id ?>" <?php
												   if (!empty($assigned_reports_to) && in_array($reports_to->user_id, $assigned_reports_to)) {
													   echo 'selected';
												   }
												   ?>>
													<?php echo $reports_to->first_name . ' ' . $reports_to->last_name; ?>
												</option>
											<?php } ?>

										</select>
									</div>
								</div>

							<?php } ?>
							<div class="col-md-3">
								<div class="form-group" id="ajax_office_shift">
									<label for="office_shift_id"
										class="control-label"><?php echo $this->lang->line('xin_employee_office_shift'); ?>
									</label>
									<select class="form-control" name="office_shift_id" id="office_shift_id"
										data-plugin="select_hrm"
										data-placeholder="<?php echo $this->lang->line('xin_employee_office_shift'); ?>">
										<option value=""></option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="employment_status" class="control-label">Employment Status
									</label>
									<select class="form-control" name="employment_status" id="employment_status"
										data-plugin="select_hrm" data-placeholder="Employment Status">
										<option value="1">Active</option>
										<option value="2">On Leave</option>
										<option value="3">Resigned</option>
										<option value="4">Terminated</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="reason_of_exit" class="control-label">Reason of Exit</label>
									<input class="form-control" placeholder="Reason of Exit" name="reason_of_exit"
										id="reason_of_exit" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="date_of_exit" class="control-label">Date Of Exit</label>
									<input class="form-control date_of_joining" readonly placeholder="Date Of Exit"
										name="date_of_exit" id="date_of_exit" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="servicebook">Servicebook</label>
									<input class="form-control" placeholder="Servicebook" name="servicebook"
										id="servicebook" type="text" value="">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="mark_of_identification">Mark of Identification</label>
									<i class="hrsale-asterisk">*</i>
									<input class="form-control" placeholder="Mark of Identification"
										name="mark_of_identification" id="mark_of_identification" type="text" value=""
										required>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="profile_pic">Profile Photo Upload</label>
									<input type="file" class="form-control" id="profile_pic" name="profile_pic"
										id="profile_pic">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="sig">Signature
										<!-- <i class="hrsale-asterisk">*</i> -->
									</label>
									<input type="file" class="form-control" name="sig" id="sig" id="sig">
								</div>
							</div>
						</div>
						<div class="row">
							<!-- <div class="col-md-6">
								<div class="form-group">
									<label for="xin_hr_leave_cat"><?php echo $this->lang->line('xin_hr_leave_cat'); ?></label>
									<input type="hidden" name="leave_categories[]" value="0" />
									<select multiple="multiple" class="form-control" name="leave_categories[]" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_hr_leave_cat'); ?>">
									<?php foreach ($all_leave_types as $leave_type) { ?>
									<option value="<?php echo $leave_type->leave_type_id ?>"><?php echo $leave_type->type_name ?></option>
									<?php } ?>
									</select>
								</div>
								</div> -->
							<!-- <div class="col-md-6">
									<div class="form-group">
										<label for="address"><?php echo $this->lang->line('xin_employee_address'); ?></label>
										<input type="text" class="form-control"
											placeholder="<?php echo $this->lang->line('xin_employee_address'); ?>"
											name="address">
									</div>
								</div>

								<div class="col-md-3">
									<div class="form-group">
										<label for="immigrationstatus">Immigration Status
											<i class="hrsale-asterisk">*</i>
										</label>
										<select class="form-control" name="immigrationstatus" id="immigrationstatus"
											data-plugin="select_hrm" data-placeholder="Employee Immigration Status">
											<option value=""></option>
											<option value="1">Singapore Citizen</option>
											<option value="2">Singapore PR</option>
											<option value="3">Foreign Employee</option>
										</select>
									</div>
								</div>
								

								<div id="pr-form">
									<div class="col-md-3">
										<div class="form-group">
											<label for="prdate">PR Effective Date</label>
											<input type="text" class="form-control date"
												placeholder="Singapore PR Effective date" name="prdate">
										</div>
									</div>
								</div>
							</div> -->

						</div>
						<?php $count_module_attributes = $this->Custom_fields_model->count_module_attributes(); ?>
						<?php $module_attributes = $this->Custom_fields_model->all_hrsale_module_attributes(); ?>
						<!--<div class="row">
							<?php foreach ($module_attributes as $mattribute): ?>
							<div class="col-md-3">
							<div class="form-group">
								<label for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
								<input class="form-control" placeholder="<?php echo $mattribute->attribute_label; ?>" name="<?php echo $mattribute->attribute; ?>" type="text">
							</div>
							</div>
							<?php endforeach; ?>
						</div>-->
						<?php if ($count_module_attributes > 0): ?>
							<div class="row">
								<?php foreach ($module_attributes as $mattribute): ?>
									<?php if ($mattribute->attribute_type == 'date') { ?>
										<div class="col-md-4">
											<div class="form-group">
												<label
													for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
												<input class="form-control date"
													placeholder="<?php echo $mattribute->attribute_label; ?>"
													name="<?php echo $mattribute->attribute; ?>" type="text">
											</div>
										</div>
									<?php } else if ($mattribute->attribute_type == 'select') { ?>
											<div class="col-md-4">
											<?php $iselc_val = $this->Custom_fields_model->get_attribute_selection_values($mattribute->custom_field_id); ?>
												<div class="form-group">
													<label
														for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
													<select class="form-control" name="<?php echo $mattribute->attribute; ?>"
														data-plugin="select_hrm"
														data-placeholder="<?php echo $mattribute->attribute_label; ?>">
													<?php foreach ($iselc_val as $selc_val) { ?>
															<option value="<?php echo $selc_val->attributes_select_value_id ?>">
															<?php echo $selc_val->select_label ?>
															</option>
													<?php } ?>
													</select>
												</div>
											</div>
									<?php } else if ($mattribute->attribute_type == 'multiselect') { ?>
												<div class="col-md-4">
											<?php $imulti_selc_val = $this->Custom_fields_model->get_attribute_selection_values($mattribute->custom_field_id); ?>
													<div class="form-group">
														<label
															for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
														<select multiple="multiple" class="form-control"
															name="<?php echo $mattribute->attribute; ?>[]" data-plugin="select_hrm"
															data-placeholder="<?php echo $mattribute->attribute_label; ?>">
													<?php foreach ($imulti_selc_val as $multi_selc_val) { ?>
																<option value="<?php echo $multi_selc_val->attributes_select_value_id ?>">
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
															<input class="form-control" placeholder="<?php echo $mattribute->attribute_label; ?>"
																name="<?php echo $mattribute->attribute; ?>" type="text">
														</div>
													</div>
									<?php } else if ($mattribute->attribute_type == 'fileupload') { ?>
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
																<input class="form-control-file" name="<?php echo $mattribute->attribute; ?>"
																	type="file">
															</div>
														</div>
									<?php } else { ?>
														<div class="col-md-4">
															<div class="form-group">
																<label
																	for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
																<input class="form-control" placeholder="<?php echo $mattribute->attribute_label; ?>"
																	name="<?php echo $mattribute->attribute; ?>" type="text">
															</div>
														</div>
									<?php } ?>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
						<div class="form-actions box-footer">
							<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class() . ' save', 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
						</div>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php } ?>

<?php if ($user_info[0]->user_role_id == 1) { ?>
	<div class="box my-4 <?php echo $get_animate; ?>">
		<div class="box-header with-border">
			<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
				<?php echo $this->lang->line('xin_employees'); ?>
			</h3>
			<?php if ($user_info[0]->user_role_id == 1) { ?>
				<div class="box-tools pull-right">
					<a class="text-dark collapsed" data-toggle="collapse" href="#filter_hrsale" aria-expanded="false">
						<button type="button" class="btn btn-xs btn-primary">
							<span class="fa fa-filter"></span>
							<?php echo $this->lang->line('xin_filter'); ?>
						</button>
					</a>
					<button type="button" class="btn btn-xs btn-primary dropdown-toggle" data-toggle="dropdown"
						aria-expanded="false"><span class="fa fa-bar-chart"></span>
						<?php echo $this->lang->line('xin_report'); ?> <span class="fa fa-caret-down"></span></button>
					<ul class="dropdown-menu">
						<li><a href="<?php echo site_url('admin/reports/employees/'); ?>"
								target="_blank"><?php echo $this->lang->line('xin_filter_employement_report'); ?></a></li>
					</ul>
				</div>
			<?php } ?>
		</div>
		<div class="box-body">
			<div class="box-datatable table-responsive">
				<table class="datatables-demo table table-striped table-bordered" id="xin_table">
					<thead>
						<tr>
							<th style="width:80px;"><?php echo $this->lang->line('xin_action'); ?></th>
							<th width="200"><i class="fa fa-user"></i>
								<?php echo $this->lang->line('xin_employees_full_name'); ?></th>
							<th><?php echo $this->lang->line('left_company'); ?></th>
							<th><?php echo $this->lang->line('dashboard_contact'); ?></th>
							<th><?php echo $this->lang->line('xin_reports_to'); ?></th>
							<th><?php echo $this->lang->line('xin_employee_role'); ?></th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
<?php } else { ?>
	<div class="row">
		<div class="col-md-12">
			<!-- Custom Tabs (Pulled to the right) -->
			<div class="nav-tabs-custom">
				<ul class="nav nav-tabs">
					<?php if (has_access('13')) { ?>
						<li class="active">
							<a href="#tab_1-1" data-toggle="tab">
								<?php echo $this->lang->line('xin_list_all'); ?>
								<?php echo $this->lang->line('xin_employees'); ?>
							</a>
						</li>
					<?php } ?>
					<?php
					if (!has_access('13')) {
						$act_cls = 'active';
					} else {
						$act_cls = '';
					}
					?>
					<?php if (!has_access('13.3')) { ?>
						<li class="<?php echo $act_cls; ?>">
							<a href="#tab_2-2" data-toggle="tab">
								<?php echo $this->lang->line('xin_my_team'); ?>
							</a>
						</li>
					<?php } ?>
				</ul>
				<div class="tab-content">
					<?php if (has_access('13')) { ?>
						<div class="tab-pane active" id="tab_1-1">
							<div class="box <?php echo $get_animate; ?>">
								<div class="box-header with-border">
									<h3 class="box-title">
										<?php echo $this->lang->line('xin_list_all'); ?>
										<?php echo $this->lang->line('xin_employees'); ?>
									</h3>
									<?php if (has_access('13.2')) { ?>
										<div class="box-tools pull-right"> <a class="text-dark collapsed" data-toggle="collapse"
												href="#filter_hrsale" aria-expanded="false">
												<button type="button" class="btn btn-xs btn-primary"> <span
														class="fa fa-filter"></span>
													<?php echo $this->lang->line('xin_filter'); ?></button>
											</a> <button type="button" class="btn btn-xs btn-primary dropdown-toggle"
												data-toggle="dropdown" aria-expanded="false"><span class="fa fa-bar-chart"></span>
												<?php echo $this->lang->line('xin_report'); ?> <span
													class="fa fa-caret-down"></span></button>
											<ul class="dropdown-menu">
												<li><a href="<?php echo site_url('admin/reports/employees/'); ?>"
														target="_blank"><?php echo $this->lang->line('xin_filter_employement_report'); ?></a>
												</li>
											</ul>
										</div>
									<?php } ?>
								</div>
								<div class="box-body">
									<div class="box-datatable table-responsive">
										<table class="datatables-demo table table-striped table-bordered" id="xin_table">
											<thead>
												<tr>
													<th style="width:80px;"><?php echo $this->lang->line('xin_action'); ?></th>
													<th width="200">
														<i class="fa fa-user"></i>
														<?php echo $this->lang->line('xin_employees_full_name'); ?>
													</th>
													<th><?php echo $this->lang->line('left_company'); ?></th>
													<th><?php echo $this->lang->line('dashboard_contact'); ?></th>
													<th><?php echo $this->lang->line('xin_reports_to'); ?></th>
													<th><?php echo $this->lang->line('xin_employee_role'); ?></th>
												</tr>
											</thead>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php } ?>
					<!-- /.tab-pane -->
					<?php if (!has_access('13.3')) { ?>
						<div class="tab-pane <?php echo $act_cls; ?>" id="tab_2-2">
							<div class="box-header with-border">
								<h3 class="box-title"><?php echo $this->lang->line('xin_my_team'); ?></h3>
							</div>
							<div class="box-body">
								<div class="box-datatable table-responsive">
									<table class="datatables-demo table table-striped table-bordered" id="xin_my_team_table"
										style="width:100%;">
										<thead>
											<tr>
												<th style="width:80px;"><?php echo $this->lang->line('xin_action'); ?></th>
												<th width="200"><i class="fa fa-user"></i>
													<?php echo $this->lang->line('xin_employees_full_name'); ?></th>
												<th><?php echo $this->lang->line('left_company'); ?></th>
												<th><?php echo $this->lang->line('dashboard_contact'); ?></th>
												<th><?php echo $this->lang->line('xin_reports_to'); ?></th>
												<th><?php echo $this->lang->line('xin_employee_role'); ?></th>
											</tr>
										</thead>
									</table>
								</div>
							</div>
						</div>
					<?php } ?>
					<!-- /.tab-pane -->
				</div>
				<!-- /.tab-content -->
			</div>
			<!-- nav-tabs-custom -->
		</div>
		<!-- /.col -->
	</div>
<?php } ?>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script> -->
<script>
	$(document).ready(function () {
		// $("#excelUpload").on("change", function() {
		// 	var file_data = $("#excelUpload").prop("files")[0]; // Get file
		// 	if (!file_data) {
		// 		alert("Please select a file first!");
		// 		return;
		// 	}
		// 	var csrfName = "<?= $this->security->get_csrf_token_name(); ?>";
		// 	var csrfHash = "<?= $this->security->get_csrf_hash(); ?>";
		// 	var form_data = new FormData();
		// 	form_data.append("file", file_data);
		// 	form_data.append(csrfName, csrfHash);
		// 	$(".icon-spinner3").show();

		// 	$.ajax({
		// 		// url: "<?= base_url('admin/import/employees_import') ?>", // Controller path
		// 		url: "<?= base_url('/../employees/import') ?>", // Controller path
		// 		type: "POST",
		// 		data: form_data,
		// 		processData: false, // Important
		// 		contentType: false, // Important
		// 		dataType: "json",
		// 		success: function(response) {
		// 			$(".icon-spinner3").hide();
		// 			if (response.status == "success") {
		// 				$("#xin_table").dataTable({
		// 					bDestroy: true,
		// 					ajax: {
		// 						url: base_url + "/employees_list/",
		// 						type: "GET",
		// 					},
		// 					fnDrawCallback: function(settings) {
		// 						$('[data-toggle="tooltip"]').tooltip();
		// 					},
		// 				}).api().ajax.reload(function() {
		// 					toastr.success(response.result);
		// 				}, true);
		// 			} else {
		// 				toastr.error(response.error);
		// 			}
		// 		},
		// 		error: function(error) {
		// 				toastr.error("An unknown server error occurred.");
		// 		},
		// 	});
		// });
		$("#excelUpload").on("change", function () {
			var file_data = $("#excelUpload").prop("files")[0];
			if (!file_data) {
				toastr.error("Please select a file first!");
				return;
			}

			var form_data = new FormData();
			form_data.append("file", file_data);

			$.ajax({
				url: "<?= base_url('/../employees/import') ?>",
				type: "POST",
				data: form_data,
				processData: false,
				contentType: false,
				dataType: "json",
				success: function (response) {

					if (response.status === "success") {
						$("#xin_table").DataTable().ajax.reload();
						toastr.success(response.result);
					} else {
						toastr.error(response.error);
					}
				},
				error: function (xhr) {
					toastr.error("Server error: " + xhr.statusText);
				}
			});
		});


		const $container = $("#idFieldsContainer");

		// Hide container initially
		$container.empty();

		// When user selects ID types
		$("#idtype").change(function () {
			const selectedIds = $(this).val() || [];

			// Clear all previous fields
			$container.empty();

			// For each selected ID type, create input field dynamically
			selectedIds.forEach(function (id) {
				// Get the display name of the selected option
				const typeName = $("#idtype option[value='" + id + "']").text();

				// Create new field dynamically
				const fieldHtml = `
						<div class="col-md-3 id-field" id="id_field_${id}">
							<div class="form-group">
								<label for="id_input_${id}">${typeName} Number</label>
								<input type="text" class="form-control" name="id_no[${id}]"
									id="id_input_${id}" placeholder="Enter ${typeName} Number">
							</div>
						</div>
					`;

				$container.append(fieldHtml);
			});
		});

		$('#employee_id').change(function () {
			$('#username').val($(this).val());
		});

		// Toggle for main password
		$('#togglePassword').on('click', function () {
			const input = $('#password');
			const icon = $(this).find('i');
			const type = input.attr('type') === 'password' ? 'text' : 'password';
			input.attr('type', type);
			icon.toggleClass('fa-eye fa-eye-slash');
		});

		// Toggle for confirm password
		$('#toggleConfirmPassword').on('click', function () {
			const input = $('#confirm_password');
			const icon = $(this).find('i');
			const type = input.attr('type') === 'password' ? 'text' : 'password';
			input.attr('type', type);
			icon.toggleClass('fa-eye fa-eye-slash');
		});
	});
</script>
