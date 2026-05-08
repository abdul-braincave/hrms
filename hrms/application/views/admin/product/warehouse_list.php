<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>
<?php if (in_array('207', $role_resources_ids)) { ?>
	<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>

	<div class="box mb-4 <?php echo $get_animate; ?>">
		<div id="accordion">
			<div class="box-header with-border">
				<h3 class="box-title">
					<?php echo $this->lang->line('xin_add_new_warehouse'); ?>
					<?php echo $this->lang->line('xin_warehouse'); ?>
				</h3>
				<div class="box-tools pull-right">
					<a class="text-dark collapsed" data-toggle="collapse" href="#add_form" aria-expanded="false">
						<button type="button" class="btn btn-xs btn-primary">
							<span class="ion ion-md-add"></span>
							<?php echo $this->lang->line('xin_add_new_warehouse'); ?>
						</button>
					</a>
				</div>
			</div>
			<div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion" style="">
				<div class="box-body">
					<?php $attributes = array('name' => 'add_warehouse', 'id' => 'xin-form', 'autocomplete' => 'off'); ?>
					<?php $hidden = array('_user' => $session['user_id']); ?>
					<?php echo form_open('admin/warehouse/add_warehouse', $attributes, $hidden); ?>
					<div class="bg-white">
						<div class="box-block">
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label for="org_id">
											<?php echo "Company"; ?>
											<i class="hrsale-asterisk">*</i></label>
										</label>
										<select class="form-control" name="org_id" id="org_id" type="text">
											<option>Select Company</option>
											<?php foreach ($get_org as $org) { ?>
												<option value="<?php echo $org['company_id'] ?>"  <?php echo ($org['company_id'] == 1) ? 'selected' : ''; ?>><?php echo $org['trading_name'] ?></option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="w_name">
											<?php echo $this->lang->line('xin_warehouse_name'); ?>
											<i class="hrsale-asterisk">*</i>
										</label>
										<input class="form-control" id="w_name"
											placeholder="<?php echo $this->lang->line('xin_warehouse_name'); ?>"
											name="w_name" type="text">
									</div>
								</div>


								<div class="col-md-4">
									<div class="form-group">
										<label for="w_postal_code">
											<?php echo $this->lang->line('xin_warehouse_pcode'); ?>
											<i class="hrsale-asterisk">*</i>
										</label>
										<input class="form-control" id="w_postal_code"
											placeholder="<?php echo $this->lang->line('xin_warehouse_pcode'); ?>"
											name="w_postal_code" type="text">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="w_uno">
											<?php echo $this->lang->line('xin_warehouse_uno'); ?>
											<i class="hrsale-asterisk">*</i>
										</label>
										<input class="form-control" id="w_uno"
											placeholder="<?php echo $this->lang->line('xin_warehouse_uno'); ?>"
											name="w_uno" type="text">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="w_address">
											<?php echo $this->lang->line('xin_warehouse_address'); ?>
											<i class="hrsale-asterisk">*</i>
										</label>
										<textarea class="form-control textarea" id="w_address"
											placeholder="<?php echo $this->lang->line('xin_warehouse_address'); ?>"
											name="w_address"></textarea>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label>
											Default Warehouse
											<!-- <i class="hrsale-asterisk">*</i> -->
										</label>
								<br>
										<div class="form-control" style="height:auto;">
											<label style="margin-right:20px;">
												<input type="checkbox" name="default_w" value="1">
												Set as Default
											</label>
										</div>
								<br>
										<small class="text-muted">
											If selected, previous default warehouse will be removed automatically.
										</small>
									</div>
								</div>
							</div>
							<div class="form-actions box-footer">
								<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
							</div>
						</div>
					</div>
					<?php echo form_close(); ?>
				</div>
			</div>
		</div>
	</div>
<?php } ?>
<div class="box <?php echo $get_animate; ?>">
	<div class="box-header with-border">
		<h3 class="box-title"><?php echo $this->lang->line('xin_list_warehouse'); ?>
			<?php echo $this->lang->line('xin_warehouse'); ?></h3>
	</div>
	<div class="box-body">
		<div class="box-datatable table-responsive">
			<table class="datatables-demo table table-striped table-bordered" id="xin_table">
				<thead>
					<tr>
						<!-- <th>Warehouse Name</th> -->

						<th><?php echo $this->lang->line('xin_action'); ?></th>
						<th>Warehouse Name</th>
						<th>Address</th>
						<th>Company</th>
						<th>Postal Code</th>
						<th>Unit Number</th>
						<!-- <th></th> -->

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
