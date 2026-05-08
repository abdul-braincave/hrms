<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['document_id']) && $_GET['data'] == 'document' && has_access('official_documents.edit')) {
?>
	<?php $session = $this->session->userdata('username'); ?>
	<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
		</button>
		<h4 class="modal-title" id="edit-modal-data"><i class="icon-pencil7"></i>
			<?php echo $this->lang->line('xin_edit_company'); ?></h4>
	</div>
	<?php $attributes = array('name' => 'edit_document', 'id' => 'edit_document', 'autocomplete' => 'off', 'class' => 'm-b-1'); ?>
	<?php $hidden = array('_method' => 'EDIT', '_token' => $_GET['document_id'], 'ext_name' => $license_name); ?>
	<?php echo form_open_multipart('admin/company/update_official_document/' . $document_id, $attributes, $hidden); ?>
	<div class="modal-body">
		<div class="form-body">
			<input type="hidden" name="edit_type" value="document">

			<div class="row">
				<!-- Document Name -->
				<div class="col-md-6">
					<div class="form-group">
						<label>
							<?php echo $this->lang->line('xin_hr_official_document_name'); ?>
							<i class="hrsale-asterisk">*</i>
						</label>
						<input class="form-control"
							name="license_name"
							value="<?php echo $license_name; ?>"
							type="text">
					</div>
				</div>

				<!-- Company -->
				<div class="col-md-6">
					<label>
						<?php echo $this->lang->line('left_company'); ?>
						<i class="hrsale-asterisk">*</i>
					</label>
					<select class="form-control"
						name="company_id"
						data-plugin="xin_select">
						<option value=""></option>
						<?php foreach ($get_all_companies as $company) { ?>
							<?php if ($user_info[0]->user_role_id == 1 || $company->company_id == $user_info[0]->company_id) { ?>
								<option value="<?php echo $company->company_id; ?>"
									<?php if ($company->company_id == $company_id): ?> selected <?php endif; ?>>
									<?php echo $company->name; ?>
								</option>
							<?php } ?>
						<?php } ?>
					</select>
				</div>

				<!-- Document Type -->
				<div class="col-md-6">
					<div class="form-group">
						<label>
							<?php echo $this->lang->line('xin_e_details_dtype'); ?>
							<i class="hrsale-asterisk">*</i>
						</label>
						<select name="document_type_id"
							class="form-control"
							data-plugin="xin_select">
							<option value=""></option>
							<?php foreach ($all_document_types as $document_type) { ?>
								<option value="<?php echo $document_type->document_type_id; ?>"
									<?php if ($document_type_id == $document_type->document_type_id): ?> selected <?php endif; ?>>
									<?php echo $document_type->document_type; ?>
								</option>
							<?php } ?>
						</select>
					</div>
				</div>

				<!-- Document Number -->
				<div class="col-md-6">
					<div class="form-group">
						<label>
							Document Number
							<i class="hrsale-asterisk">*</i>
						</label>
						<input class="form-control"
							name="license_number"
							value="<?php echo $license_number; ?>"
							type="text">
					</div>
				</div>

				<!-- Expiry Date -->
				<div class="col-md-6">
					<label><?php echo $this->lang->line('xin_expiry_date'); ?></label>
					<input class="form-control date"
						name="expiry_date"
						value="<?php echo $expiry_date; ?>"
						type="text">
				</div>

				<!-- Notification -->
				<div class="col-md-6">
					<div class="form-group">
						<label><?php echo $this->lang->line('xin_hr_official_license_alarm'); ?></label>
						<select class="form-control"
							name="license_notification"
							data-plugin="xin_select">
							<option value="0" <?php if ($license_notification == 0) echo 'selected'; ?>>
								<?php echo $this->lang->line('xin_hr_license_no_alarm'); ?>
							</option>
							<option value="1" <?php if ($license_notification == 1) echo 'selected'; ?>>
								<?php echo $this->lang->line('xin_hr_license_alarm_1'); ?>
							</option>
							<option value="3" <?php if ($license_notification == 3) echo 'selected'; ?>>
								<?php echo $this->lang->line('xin_hr_license_alarm_3'); ?>
							</option>
							<option value="6" <?php if ($license_notification == 6) echo 'selected'; ?>>
								<?php echo $this->lang->line('xin_hr_license_alarm_6'); ?>
							</option>
						</select>
					</div>
				</div>

				<!-- File -->
				<div class="col-md-6">
					<div class="form-group">
						<label>
							<?php echo $this->lang->line('xin_hr_official_license_scan'); ?>
						</label>
						<input type="file"
							class="form-control-file"
							name="scan_file"
							accept=".jpg,.jpeg,.png,.gif,.pdf">
						<small>Upload files only: gif, png, jpg, jpeg, pdf</small>

						<?php if (!empty($document)) { ?>
							<div class="mt-1">
								<a target="_blank"
									href="<?php echo site_url('admin/download?type=company/official_documents&filename=' . $document); ?>">
									<?php echo $this->lang->line('xin_view'); ?>
								</a>
							</div>
						<?php } ?>
					</div>
				</div>

			</div>
		</div>
	</div>

	<div class="modal-footer">
		<button type="button" class="btn btn-secondary"
			data-dismiss="modal"><?php echo $this->lang->line('xin_close'); ?></button>
		<button type="submit" class="btn btn-primary save"><?php echo $this->lang->line('xin_update'); ?></button>
	</div>
	<?php echo form_close(); ?>
	<script type="text/javascript">
		$(document).ready(function() {

			$('[data-plugin="xin_select"]').select2($(this).attr('data-options'));
			$('[data-plugin="xin_select"]').select2({
				width: '100%'
			});

			// Expiry Date
			$('.ddate').datepicker({
				changeMonth: true,
				changeYear: true,
				format: 'dd-mm-yyyy',
				yearRange: '1900:' + (new Date().getFullYear() + 15),
				beforeShow: function(input) {
					$(input).datepicker("widget").show();
				}
			});


			/* Edit data */
			$("#edit_document").submit(function(e) {
				var fd = new FormData(this);
				var obj = $(this),
					action = obj.attr('name');
				fd.append("is_ajax", 2);
				fd.append("edit_type", 'document');
				fd.append("form", action);
				e.preventDefault();
				$('.save').prop('disabled', true);
				$.ajax({
					url: e.target.action,
					type: "POST",
					data: fd,
					contentType: false,
					cache: false,
					processData: false,
					success: function(JSON) {
						if (JSON.error != '') {
							toastr.error(JSON.error);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
						} else {
							// On page load: datatable
							var xin_table = $('#xin_table').dataTable({
								"bDestroy": true,
								"ajax": {
									url: "<?php echo site_url("admin/company/document_list") ?>",
									type: 'GET'
								},
								dom: 'lBfrtip',
								"buttons": ['csv', 'excel', 'pdf',
									'print'
								], // colvis > if needed
								"fnDrawCallback": function(settings) {
									$('[data-toggle="tooltip"]').tooltip();
								}
							});
							xin_table.api().ajax.reload(function() {
								toastr.success(JSON.result);
							}, true);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.edit-modal-data').modal('toggle');
							$('.save').prop('disabled', false);
						}
					},
					error: function() {
						toastr.error(JSON.error);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.save').prop('disabled', false);
					}
				});
			});
		});
	</script>
<?php } else if (isset($_GET['jd']) && $_GET['data'] == 'view_document' && isset($_GET['document_id']) && has_access('official_documents.view')) {
?>
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
		</button>
		<h4 class="modal-title" id="edit-modal-data">
			<i class="icon-eye4"></i>
			<?php echo $this->lang->line('xin_hr_official_document_view'); ?>
		</h4>
	</div>
	<div class="modal-body">

		<div class="row">

			<!-- Document Info -->
			<div class="col-md-6 mb-3">
				<strong><?php echo $this->lang->line('xin_e_details_dtype'); ?></strong>
				<div class="text-muted">
					<?php foreach ($all_document_types as $document_type) {
						if ($document_type_id == $document_type->document_type_id) {
							echo $document_type->document_type;
						}
					} ?>
				</div>
			</div>

			<div class="col-md-6 mb-3">
				<strong><?php echo $this->lang->line('xin_hr_official_license_name'); ?></strong>
				<div class="text-muted"><?php echo $license_name; ?></div>
			</div>

			<div class="col-md-6 mb-3">
				<strong><?php echo $this->lang->line('left_company'); ?></strong>
				<div class="text-muted">
					<?php foreach ($get_all_companies as $company) {
						if ($company_id == $company->company_id) {
							echo $company->name;
						}
					} ?>
				</div>
			</div>

			<div class="col-md-6 mb-3">
				<strong>Document Number</strong>
				<div class="text-muted"><?php echo $license_number; ?></div>
			</div>

			<div class="col-md-6 mb-3">
				<strong><?php echo $this->lang->line('xin_expiry_date'); ?></strong>
				<div class="text-muted">
					<?php echo !empty($expiry_date) ? $expiry_date : '—'; ?>
				</div>
			</div>

			<div class="col-md-6 mb-3">
				<strong><?php echo $this->lang->line('xin_hr_official_license_alarm'); ?></strong>
				<div>
					<?php
					if ($license_notification == 0) {
						echo '<span class="badge badge-secondary">' . $this->lang->line('xin_hr_license_no_alarm') . '</span>';
					} elseif ($license_notification == 1) {
						echo '<span class="badge badge-info">' . $this->lang->line('xin_hr_license_alarm_1') . '</span>';
					} elseif ($license_notification == 3) {
						echo '<span class="badge badge-warning">' . $this->lang->line('xin_hr_license_alarm_3') . '</span>';
					} else {
						echo '<span class="badge badge-danger">' . $this->lang->line('xin_hr_license_alarm_6') . '</span>';
					}
					?>
				</div>
			</div>

			<!-- Document Preview -->
			<div class="col-md-12 mt-3">
				<strong><?php echo $this->lang->line('xin_hr_official_license_scan'); ?></strong>

				<?php if (!empty($document) && $document !== 'no-file') { ?>
					<div class="mt-2">
						<a class="btn btn-outline-primary btn-sm"
							target="_blank"
							href="<?php echo base_url('uploads/company/official_documents/' . $document); ?>">
							<i class="fa fa-eye"></i> <?php echo $this->lang->line('xin_view'); ?>
						</a>
					</div>
				<?php } else { ?>
					<div class="text-muted mt-1">No document uploaded</div>
				<?php } ?>
			</div>

		</div>
	</div>

	<div class="modal-footer">
		<button type="button" class="btn btn-secondary"
			data-dismiss="modal"><?php echo $this->lang->line('xin_close'); ?></button>
	</div>
<?php }
?>
