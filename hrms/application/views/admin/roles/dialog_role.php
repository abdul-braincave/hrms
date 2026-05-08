<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['role_id']) && $_GET['data'] == 'role') {
	$role_resources_ids = explode(',', $role_resources);
?>
	<div class="modal-header">
		<?php echo form_button(array('aria-label' => 'Close', 'data-dismiss' => 'modal', 'type' => 'button', 'class' => 'close', 'content' => '<span aria-hidden="true">×</span>')); ?>
		<h4 class="modal-title" id="edit-modal-data"><?php echo $this->lang->line('xin_role_editrole'); ?></h4>
	</div>
	<?php $attributes = array('name' => 'edit_role', 'id' => 'edit_role', 'autocomplete' => 'off', 'class' => '"m-b-1'); ?>
	<?php $hidden = array('_method' => 'EDIT', 'ext_name' => $role_name, '_token' => $role_id); ?>
	<?php echo form_open('admin/roles/update/' . $role_id, $attributes, $hidden); ?>
	<div class="modal-body">
		<div class="row">
			<div class="col-md-3">
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="role_name"><?php echo $this->lang->line('xin_role_name'); ?><i class="hrsale-asterisk">*</i></label>
							<input class="form-control" placeholder="<?php echo $this->lang->line('xin_role_name'); ?>" name="role_name" type="text" value="<?php echo $role_name; ?>">
						</div>
					</div>
				</div>
				<div class="row">
					<input type="checkbox" name="role_resources[]" value="0" checked style="display:none;" />
					<div class="col-md-12">
						<div class="form-group">
							<label for="role_access"><?php echo $this->lang->line('xin_role_access'); ?><i class="hrsale-asterisk">*</i></label>
							<select class="form-control custom-select" id="role_access_modal" name="role_access" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_role_access'); ?>">
								<option value="">&nbsp;</option>
								<option value="1" <?php if ($role_access == 1): ?> selected="selected" <?php endif; ?>><?php echo $this->lang->line('xin_role_all_menu'); ?></option>
								<option value="2" <?php if ($role_access == 2): ?> selected="selected" <?php endif; ?>><?php echo $this->lang->line('xin_role_cmenu'); ?></option>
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
							<label for="resources"><?php echo $this->lang->line('xin_role_resource'); ?></label>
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
	</div>
	<div class="modal-footer">
		<?php echo form_button(array('data-dismiss' => 'modal', 'type' => 'button', 'class' => 'btn btn-secondary', 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_close'))); ?> <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_update'))); ?>
	</div>
	<?php echo form_close(); ?>
	<script type="text/javascript">
		$(document).ready(function() {

			$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
			$('[data-plugin="select_hrm"]').select2({
				width: '100%'
			});
			$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
				checkboxClass: 'icheckbox_minimal-blue',
				radioClass: 'iradio_minimal-blue'
			});

			/* Edit data */
			$("#edit_role").submit(function(e) {
				e.preventDefault();
				var obj = $(this),
					action = obj.attr('name');
				$('.save').prop('disabled', true);

				$.ajax({
					type: "POST",
					url: e.target.action,
					data: obj.serialize() + "&is_ajax=1&edit_type=role&form=" + action,
					cache: false,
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
									url: "<?php echo site_url("admin/roles/role_list") ?>",
									type: 'GET'
								},
								dom: 'lBfrtip',
								"buttons": ['csv', 'excel', 'pdf', 'print'], // colvis > if needed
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
					}
				});
			});
		});
	</script>

	<?php $this->load->view('admin/roles/role_values'); ?>
	<script>
		$(document).ready(function() {
			var role_resources_ids = <?= json_encode($role_resources_ids) ?>;

			initRoleTreeView({
				selector: "#treeview_m",
				roleResources: role_resources_ids,
				checkboxClass: "role-checkbox-modal"
			});

			$("#role_access_modal").change(function() {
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
		});
	</script>

<?php }
?>