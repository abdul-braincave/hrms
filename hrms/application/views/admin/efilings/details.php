<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>

<div class="box <?php echo $get_animate; ?>">
	<div class="box-header with-border">
		<h3 class="box-title"> E Filing Details </h3>
	</div>
	<div class="box-body">

		<?php $attributes = array('name' => 'efiling_details', 'id' => 'efiling_details', 'autocomplete' => 'off'); ?>
		<?php echo form_open('admin/efilings/efiling_details', $attributes); ?>
		<div class="bg-white">
			<div class="row">
				<div class="col-lg-5 my-2 col-md-12">
					<label for="company_selector" class="form-label">Select Company</label>
					<select class="form-control" id="company_selector" name='company_id' data-plugin="select_hrm" data-placeholder="Select Company">
						<?php foreach ($companies as $company) { ?>
							<option value="<?php echo $company->company_id; ?>">
								<?php echo $company->name; ?>
							</option>
						<?php } ?>
					</select>
				</div>
			</div>
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label for="csn">CPF Submission Number (CSN)</label>
						<input class="form-control" placeholder="CPF Submission Number" name="csn" type="text" value="<?php if (isset($efiling) && $efiling) echo $efiling->csn ?>">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>TAN NO:</label>
						<input type="text" name="tan_no" value="<?php if (isset($efiling) && $efiling) echo $efiling->tan_no ?>" class="form-control">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>ESIC Registration NO:</label>
						<input type="text" name="esic_no" value="<?php if (isset($efiling) && $efiling) echo $efiling->esic_no ?>" class="form-control">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>PF Registration NO:</label>
						<input type="text" name="pf_no" value="<?php if (isset($efiling) && $efiling) echo $efiling->pf_no ?>" class="form-control">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>PT Registration NO:</label>
						<input type="text" name="pt_no" value="<?php if (isset($efiling) && $efiling) echo $efiling->pt_no ?>" class="form-control">
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label for="idtype">Organization ID Type<i class="hrsale-asterisk">*</i></label>
						<?php $id_type = is_object($efiling) ? $efiling->organisation_id_type : ''; ?>
						<select class="form-control" name="idtype" id="idtype" data-plugin="select_hrm" data-placeholder="Organization ID Type">
							<option value=""></option>
							<option value="7" <?= ($id_type == '7') ? 'selected' : ''; ?>>UEN (Business Registration No issued by ACRA)</option>
							<option value="8" <?= ($id_type == '8') ? 'selected' : ''; ?>>UEN (Local Company Registration No issued by ACRA)</option>
							<option value="A" <?= ($id_type == 'A') ? 'selected' : ''; ?>>ASGD (Tax Reference number assigned by IRAS)</option>
							<option value="I" <?= ($id_type == 'I') ? 'selected' : ''; ?>>ITR (Income Tax Reference number assigned by IRAS)</option>
							<option value="U" <?= ($id_type == 'U') ? 'selected' : ''; ?>>UENO (Unique Entity Number Others e.g. Foreign Company Registration Number)</option>
						</select>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label for="idno" class="control-label">Organization ID No<i class="hrsale-asterisk">*</i></label>
						<input class="form-control" placeholder="Organization ID No" name="idno" type="text" value="<?php if (isset($efiling) && $efiling) echo $efiling->organisation_id_no ?>">
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label for="authorisedname">Authorised Person Name<i class="hrsale-asterisk">*</i></label>
						<input class="form-control" placeholder="Authorised Person Name" name="authorisedname" type="text" value="<?php if (isset($efiling) && $efiling) echo $efiling->authorised_name ?>">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label for="authoriseddesignation" class="control-label">Authorised Person Designation<i class="hrsale-asterisk">*</i></label>
						<input class="form-control" placeholder="Authorised Person Designation" name="authoriseddesignation" type="text" value="<?php if (isset($efiling) && $efiling) echo $efiling->authorised_designation ?>">
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label for="aurthorisedidtype">Authorised Person ID Type</label>
						<select class="form-control" name="aurthorisedidtype" id="aurthorisedidtype" data-plugin="select_hrm" data-placeholder="Authorised ID Type">
							<option value=""></option>
							<?php if (!empty($id_type) && is_array($id_type)) : ?>
								<?php foreach ($id_type as $i) : ?>
									<option value="<?= $i->id ?>" <?= isset($efiling) && isset($efiling->authorised_id_type) && $efiling->authorised_id_type == $i->id ? 'selected' : '' ?>>
										<?= $i->id_name ?>
									</option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label for="authorisedidno" class="control-label">Authorised Person ID No</label>
						<input class="form-control" placeholder="Authorised Person ID" name="authorisedidno" type="text" value="<?php if (isset($efiling) && $efiling) echo $efiling->authorised_id_no ?>">
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label for="authorisedemail">Authorised Person Email</label>
						<input class="form-control" placeholder="Authorised Person Email" name="authorisedemail" type="text" value="<?php if (isset($efiling) && $efiling) echo $efiling->authorised_email ?>">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label for="authorisedphone" class="control-label">Authorised Person Telephone Number</label>
						<input class="form-control" placeholder="Authorised Person Telephone Number" name="authorisedphone" type="text" value="<?php if (isset($efiling) && $efiling) echo $efiling->authorised_phone ?>">
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<div class="form-actions box-footer"> <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?> </div>
					</div>
				</div>
			</div>
			<?php echo form_close(); ?>
		</div>
	</div>
</div>
