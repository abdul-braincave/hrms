<div class="modal-header">
	<?php echo form_button([
		'aria-label' => 'Close',
		'data-dismiss' => 'modal',
		'type' => 'button',
		'class' => 'close',
		'content' => '<span aria-hidden="true">×</span>'
	]); ?>
	<h4 class="modal-title" id="edit-modal-data">Edit Employee Claim</h4>
</div>

<?php
$attributes = ['name' => 'update_employee_claim', 'id' => 'update_employee_claim', 'autocomplete' => 'off'];
$hidden = ['u_claims_info' => 'UPDATE'];
echo form_open('admin/employees/update_employee_claim', $attributes, $hidden);

echo form_hidden('id', $id);
echo form_hidden('update_employee_id', $employee_id);
?>

<div class="modal-body">
	<div class="row">
		<!-- Status Dropdown -->
		<?php if ($this->session->userdata('username')['user_id'] == 1) { ?>
			<div class="col-md-6">
				<div class="form-group text-center">
					<label for="status"><strong>Status</strong></label>
					<select name="status" id="status" class="form-control w-50 mx-auto" data-plugin="select_hrm">
						<option value="pending" <?php echo ($status == 'pending') ? 'selected' : ''; ?>>Pending</option>
						<option value="approved" <?php echo ($status == 'approved') ? 'selected' : ''; ?>>Approved</option>
						<option value="cancel" <?php echo ($status == 'cancel') ? 'selected' : ''; ?>>Cancel</option>
					</select>
				</div>
			</div>
		<?php }  ?>
		<!-- Document Link -->
		<div class="col-md-6">
			<?php
			$files = json_decode($document_file, true);
			if (!empty($files) && is_array($files)) {
			?>
				<div>
					<?php foreach ($files as $key => $file): ?>
						<a href="<?php echo base_url('uploads/claims/' . $file); ?>" target="_blank" class="text-primary">
							view Document <?= $key + 1  ?>
						</a> <br>
					<?php endforeach; ?>
				</div>
			<?php } ?>
		</div>
	</div>
	<!-- Claim Details -->
	<div class="row">
		<div class="col-md-6">
			<div class="form-group">
				<label for="amount">Amount</label>
				<input type="text" class="form-control" name="amount" id="amount" value="<?php echo $amount; ?>">
			</div>
		</div>

		<div class="col-md-6">
			<div class="form-group">
				<label for="advance">Advance</label>
				<input type="text" class="form-control" name="advance" id="advance" value="<?php echo $advance; ?>">
			</div>
		</div>

		<div class="col-md-6">
			<div class="form-group">
				<label for="total_amount">Total Amount</label>
				<input type="text" class="form-control" name="total_amount" id="total_amount" value="<?php echo $total_amount; ?>">
			</div>
		</div>

		<div class="col-md-6">
			<div class="form-group">
				<label for="date">Date</label>
				<input type="date" class="form-control" name="date" id="date" value="<?php echo $date; ?>">
			</div>
		</div>

		<div class="col-md-12">
			<div class="form-group">
				<label for="reason_of_claim">Reason of Claim</label>
				<input type="text" class="form-control" name="reason_of_claim" id="reason_of_claim"
					value="<?php echo $reason_of_claim; ?>">
			</div>
		</div>

		<div class="col-md-12">
			<div class="form-group">
				<label for="description">Description</label>
				<textarea class="form-control" name="description" id="description" rows="3"><?php echo $description; ?></textarea>
			</div>
		</div>
	</div>
</div>

<div class="modal-footer">
	<?php echo form_button([
		'data-dismiss' => 'modal',
		'type' => 'button',
		'class' => 'btn btn-secondary',
		'content' => '<i class="fa fa-times"></i> ' . $this->lang->line('xin_close')
	]); ?>
	<?php echo form_button([
		'name' => 'hrsale_form',
		'type' => 'submit',
		'class' => $this->Xin_model->form_button_class(),
		'content' => '<i class="fa fa-check-square-o"></i> ' . $this->lang->line('xin_update')
	]); ?>
</div>
<?php echo form_close(); ?>

<script type="text/javascript">
	$(document).ready(function() {

		$('[data-plugin="select_hrm"]').select2({
			width: '100%'
		});

		$("#update_employee_claim").submit(function(e) {
			e.preventDefault();
			var obj = $(this),
				action = obj.attr('name');
			$('.save').prop('disabled', true);
			$.ajax({
				type: "POST",
				url: e.target.action,
				data: obj.serialize() + "&is_ajax=11&data=update_employee_claim&type=update_employee_claim&form=" + action,
				cache: false,
				success: function(JSON) {
					if (JSON.error != '') {
						toastr.error(JSON.error);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.save').prop('disabled', false);
					} else {
						$('.edit-modal-data').modal('toggle');
						var xin_table_claims = $("#xin_table_claims").DataTable({
							bDestroy: true,
							ajax: {
								url: site_url + "employees/getClaim/" + $("#user_id").val(),
								type: "GET",
							},
							columns: [{
									data: "action"
								},
								{
									data: "employee"
								},
								{
									data: "amount"
								},
								{
									data: "advance"
								},
								{
									data: "total_amount"
								},
								{
									data: "date"
								},
								{
									data: "reason_of_claim"
								},
								{
									data: "description"
								},
								{
									data: "document_file"
								},
							],
							fnDrawCallback: function(settings) {
								$('[data-toggle="tooltip"]').tooltip();
							},
						});
						xin_table_claims.api().ajax.reload(function() {
							toastr.success(JSON.result);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						}, true);
						$('.save').prop('disabled', false);
					}
				}
			});
		});
	});
</script>
