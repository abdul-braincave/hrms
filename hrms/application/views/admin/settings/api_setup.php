<?php
/* Payment Gateway Settings view
 */
?>
<?php $session = $this->session->userdata('username'); ?>
<?php $system = $this->Xin_model->read_setting_info(1); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<div class="row match-heights">
	<div class="col-lg-6 col-md-6 current-tab <?php echo $get_animate; ?>" id="general" aria-expanded="false">
		<?php $attributes = array('name' => 'etimeoffice', 'id' => 'etimeoffice', 'autocomplete' => 'off'); ?>
		<?php $hidden = array('u_company_info' => 'UPDATE'); ?>
		<?php echo form_open('admin/settings/etimeoffice', $attributes, $hidden); ?>
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title"> E-Time Office </h3>
			</div>
			<div class="box-body">
				<div class="card-block">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="etimeoffice_key">Corporate ID</label>
								<input class="form-control" placeholder="Enter E-Time Office Corporate ID"
									name="etimeoffice_key" type="text"
									value="<?php echo base64_decode($etimeoffice_key) ?>">
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group">
								<label for="etimeoffice_value">User Name</label>
								<input class="form-control" placeholder="Enter E-Time Office User Name"
									name="etimeoffice_value" type="text"
									value="<?php echo base64_decode($etimeoffice_value) ?>">
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group">
								<label for="etimeoffice_value">Password</label>
								<input class="form-control" placeholder="Enter E-Time Office Password"
									name="etimeoffice_password" type="text"
									value="<?php echo base64_decode($etimeoffice_password) ?>">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<div class="form-actions box-footer">
									<button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
										<?php echo $this->lang->line('xin_save'); ?> </button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php echo form_close(); ?>
	</div>
	<div class="col-lg-6 col-md-6 current-tab <?php echo $get_animate; ?>" id="general" aria-expanded="false">
		<?php $attributes = array('name' => 'zktech', 'id' => 'zktech', 'autocomplete' => 'off'); ?>
		<?php $hidden = array('u_company_info' => 'UPDATE'); ?>
		<?php echo form_open('admin/settings/zktech', $attributes, $hidden); ?>
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title"> Zktech </h3>
			</div>
			<div class="box-body">
				<div class="card-block">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="zktech_key">Key</label>
								<input class="form-control" placeholder="Enter Zktech Key" name="zktech_key" type="text"
									value="<?php echo $zktech_key ?>">
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group">
								<label for="zktech_value">Value</label>
								<input class="form-control" placeholder="Enter Zktech Value" name="zktech_value"
									type="text" value="<?php echo $zktech_value ?>">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<div class="form-actions box-footer">
									<button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
										<?php echo $this->lang->line('xin_save'); ?> </button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php echo form_close(); ?>
	</div>
	<div class="col-lg-6 col-md-6 current-tab <?php echo $get_animate; ?>" id="general" aria-expanded="false">
		<?php $attributes = array('name' => 'teamlogger', 'id' => 'teamlogger', 'autocomplete' => 'off'); ?>
		<?php $hidden = array('u_company_info' => 'UPDATE'); ?>
		<?php echo form_open('admin/settings/teamlogger', $attributes, $hidden); ?>
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title"> Teamlogger </h3>
			</div>
			<div class="box-body">
				<div class="card-block">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="teamlogger_key">Key</label>
								<input class="form-control" placeholder="Enter E-Time Office Key" name="teamlogger_key"
									type="text" value="<?php echo $teamlogger_key ?>">
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group">
								<label for="teamlogger_value">Value</label>
								<input class="form-control" placeholder="Enter E-Time Office Value"
									name="teamlogger_value" type="text" value="<?php echo $teamlogger_value ?>">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<div class="form-actions box-footer">
									<button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
										<?php echo $this->lang->line('xin_save'); ?> </button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php echo form_close(); ?>
	</div>
</div>
