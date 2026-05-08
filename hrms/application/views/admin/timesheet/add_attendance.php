<?php
/* Update Attendance view
*/
?>
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<div class="row m-b-1 <?php echo $get_animate; ?>">
	<div class="col-md-4">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title"> Add Attendance </h3>
			</div>
			<div class="box-body">
				<div class="row">
					<div class="col-md-12">
						<?php $attributes = array('name' => 'add_attendance', 'id' => 'add_attendance', 'autocomplete' => 'off', 'class' => 'm-b-1'); ?>
						<?php $hidden = array('_method' => 'ADD'); ?>
						<?php echo form_open('admin/timesheet/add_attendance/', $attributes, $hidden); ?>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label for="date"><?php echo $this->lang->line('xin_e_details_date'); ?></label>
									<input class="form-control attendance_date"
										placeholder="<?php echo $this->lang->line('xin_e_details_date'); ?>" readonly
										id="attendance_date_m" name="attendance_date_m" type="text"
										value="<?php echo date('d-m-Y'); ?>">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<?php if ($user_info[0]->user_role_id == 1) { ?>
									<div class="form-group">
										<label for="first_name"><?php echo $this->lang->line('left_company'); ?></label>
										<select class="form-control" name="company_id" id="aj_company"
											data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('left_company'); ?>" required>
											<option value=""></option>
											<?php foreach ($get_all_companies as $company) { ?>
												<option value="<?php echo $company->company_id ?>">
													<?php echo $company->name ?>
												</option>
											<?php } ?>
										</select>
									</div>
								<?php } else if (has_access('27.3')) { ?>
									<?php $ecompany_id = $user_info[0]->company_id; ?>
									<div class="form-group">
										<label for="first_name"><?php echo $this->lang->line('left_company'); ?></label>
										<select class="form-control" name="company_id" id="aj_company"
											data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('left_company'); ?>" required>
											<option value=""></option>
											<?php foreach ($get_all_companies as $company) { ?>
												<?php if ($ecompany_id == $company->company_id): ?>
													<option value="<?php echo $company->company_id ?>"><?php echo $company->name ?>
													</option>
												<?php endif; ?>
											<?php } ?>
										</select>
									</div>
								<?php } else { ?>
									<?php $ecompany_id = $user_info[0]->company_id; ?>
									<input type="hidden" name="company_id" value="<?php echo $ecompany_id; ?>">
								<?php } ?>

								<?php if (has_access('27.3')) { ?>
									<div class="form-group" id="employee_ajax">
										<label for="employee"><?php echo $this->lang->line('xin_employee'); ?></label>
										<select disabled="disabled" name="employee_id_m" id="employee_id_m"
											class="form-control employee-data" data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('xin_choose_an_employee'); ?>"
											required>
										</select>
									</div>
								<?php } else { ?>
									<input type="hidden" name="employee_id_m" id="employee_id_m"
										value="<?php echo $session['user_id']; ?>" />
								<?php } ?>

								<div class="form-group">
									<label for="clock_in"><?php echo $this->lang->line('xin_office_in_time'); ?></label>
									<input class="form-control timepicker_m"
										placeholder="<?php echo $this->lang->line('xin_office_in_time'); ?>" readonly="true"
										id="clock_in_m" name="clock_in_m" type="text">
								</div>
								<div class="form-group">
									<label for="clock_out"><?php echo $this->lang->line('xin_office_out_time'); ?></label>
									<input class="form-control timepicker_m"
										placeholder="<?php echo $this->lang->line('xin_office_out_time'); ?>" readonly="true"
										id="clock_out_m" name="clock_out_m" type="text">
								</div>
								<div class="form-actions box-footer">
									<button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
										Save </button>
								</div>
							</div>
						</div>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-8 <?php echo $get_animate; ?>">
		<div class="box mb-4">
			<div class="box-header">
				<h3 class="box-title">Add Attendance</h3>
				<div class="box-tools pull-right">
					<?php if (has_access('277')) { ?>
						<button type="button" class="btn btn-xs btn-outline-primary" id="add_attendance_btn"
							data-toggle="modal" style="display:none;" data-target=".add-modal-data"> <span
								class="ion ion-md-add"></span> <?php echo $this->lang->line('xin_add_new'); ?></button>
					<?php } else { ?>
						<span id="add_attendance_btn" style="display:none;">&nbsp;</span>
					<?php } ?>
				</div>
			</div>
			<div class="box-body">
				<div class="box-datatable table-responsive">
					<table class="datatables-demo table table-striped table-bordered" id="xin_table">
						<thead>
							<tr>
								<th><?php echo $this->lang->line('xin_action'); ?></th>
								<th><?php echo $this->lang->line('xin_in_time'); ?></th>
								<th><?php echo $this->lang->line('xin_out_time'); ?></th>
								<th><?php echo $this->lang->line('dashboard_total_work'); ?></th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function() {
		var input = $('.timepicker_m').clockpicker({
			placement: 'bottom',
			align: 'left',
			autoclose: true,
			'default': 'now'
		});


		$("#add_attendance").submit(function(e) {

			/*Form Submit*/
			e.preventDefault();
			var obj = $(this),
				action = obj.attr('name');
			$('.save').prop('disabled', true);
			$.ajax({
				type: "POST",
				url: e.target.action,
				data: obj.serialize() + "&is_ajax=4&add_type=attendance&form=" + action,
				cache: false,
				success: function(JSON) {
					if (JSON.error != '') {
						toastr.error(JSON.error);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.save').prop('disabled', false);
					} else {
						// $('.add-modal-data').modal('toggle');
						xin_table.api().ajax.reload(function() {
							toastr.success(JSON.result);
						}, true);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.save').prop('disabled', false);
					}
				}
			});

			var attendance_date_m = $("#attendance_date_m").val();
			var emp_id = $("#employee_id").val();
			var clock_in_m = $("#clock_in_m").val();
			var clock_out_m = $("#clock_out_m").val();
			if (attendance_date_m != '' && emp_id != '' && clock_in_m != '' && clock_out_m != '') {
				var xin_table = $('#xin_table').dataTable({
					"bDestroy": true,
					"ajax": {
						url: "<?php echo site_url("admin/timesheet/update_attendance_list") ?>?employee_id=" +
							emp_id + "&attendance_date=" + attendance_date_m,
						type: 'GET'
					},
					dom: 'lBfrtip',
					"buttons": ['csv', 'excel', 'pdf', 'print'], // colvis > if needed
					"fnDrawCallback": function(settings) {
						$('[data-toggle="tooltip"]').tooltip();
					}
				});
			}
		});
	});
</script>
