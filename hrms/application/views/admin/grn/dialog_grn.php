<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['grn_id']) && $_GET['data'] == 'edit_grn' || true) {
?>
	<?php $system = $this->Xin_model->read_setting_info(1); ?>
	<?php $session = $this->session->userdata('username'); ?>
	<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">×</span>
		</button>
		<h4 class="modal-title" id="edit-modal-data">View GRN</h4>
	</div>
	<?php $attributes = array('name' => 'edit_grn', 'id' => 'edit_grn', 'autocomplete' => 'off', 'class' => 'edit_grn m-b-1 in'); ?>
	<?php $hidden = array('_method' => 'EDIT', '_token' => $_GET['grn_id'], 'ext_name' => $_GET['grn_id']); ?>
	<?php echo form_open('admin/purchase/grn_update', $attributes, $hidden); ?>
	<div class="modal-body">
		<div class="row">
			<input type="hidden" name="grn_id" value="<?php echo $_GET['grn_id']; ?>">
			<div class="col-md-6">
				<label>Purchase Order</label><i class="hrms-asterisk">*</i>
				<input type="text" name="po_id" id="po_id" class="form-control" value="<?= $grn->po_no ?>" readonly>
			</div>
			<div class="col-md-6">
				<label for="received_date">Received Date</label> <i class="hrms-asterisk">*</i>
				<input type="date" class="form-control" name="received_date" id="received_date" value="<?= $grn->received_date ?>">
			</div>
			<div class="col-md-6">
				<label for="warehouse_id">Warehouse</label> <i class="hrms-asterisk">*</i>
				<select class="form-control" name="warehouse_id" id="warehouse_id" required>
					<option value="">Select Warehouse</option>
					<?php foreach ($warehouse as $ware): ?>
						<option
							value="<?= $ware->w_id ?>"
							<?= $ware->w_id == $grn->warehouse_id ? 'selected' : '' ?> readonly>
							<?= $ware->w_name ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
		<hr>
		<div class="table-responsive my-3">
			<table class="table table-bordered addFormTable">
				<thead>
					<tr>
						<th>#</th>
						<th>Product</th>
						<th>Ordered</th>
						<th>Received</th>
						<th>Accepted</th>
						<th>Rejected</th>
						<th>Remark</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($items as $i => $item): ?>

						<tr>
							<td>
								<?= $i + 1 ?>
								<input type="hidden" name="item_id[]" value="<?= $item->id ?>">
							</td>
							<td><?= $item->product_name ?></td>
							<td><?= $item->ordered_qty ?></td>
							<td><input class="form-control received_qty" type="number" name="received_qty[]" id="received_qty_<?= $i ?>" value="<?= $item->received_qty ?>"></td>
							<td><input class="form-control accepted_qty" type="number" name="accepted_qty[]" id="accepted_qty_<?= $i ?>" value="<?= $item->accepted_qty ?>"></td>
							<td><input class="form-control rejected_qty" type="number" name="rejected_qty[]" id="rejected_qty_<?= $i ?>" value="<?= $item->rejected_qty ?>"></td>
							<td><input class="form-control" type="text" name="remark[]" id="remark_<?= $i ?>" value="<?= $item->remark ?>"></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<div class="modal-footer">
			<button
				type="button"
				class="btn btn-secondary"
				data-dismiss="modal">
				<?php echo $this->lang->line('xin_close'); ?>
			</button>
			<button
				type="submit"
				class="btn btn-primary">
				Update
			</button>
		</div>
		<?php echo form_close(); ?>
	</div>
	<script>
		var grnTable = $('#grn_table').DataTable({
			bDestroy: true,
			ajax: {
				url: base_url + '/grn_list',
				type: 'GET'
			},
		});
		$('.addFormTable').DataTable({
			bDestroy: true,
			searching: false,
			paging: false,
			info: false,
			ordering: false
		});
		$("#edit_grn").submit(function(e) {
			e.preventDefault();
			var obj = $(this),
				action = obj.attr('name');
			$('.save').prop('disabled', true);
			$('.icon-spinner3').show();
			$.ajax({
				type: "POST",
				url: base_url + "/grn_update",
				data: obj.serialize() + "&is_ajax=1&edit_type=edit_grn&form=" + action,
				cache: false,
				success: function(JSON) {
					if (JSON.error != '') {
						toastr.error(JSON.error);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.save').prop('disabled', false);
						$('.icon-spinner3').hide();
					} else {
						grnTable.ajax.reload(function() {
							toastr.success(JSON.result);
						}, true);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.edit_grn').removeClass('in');
						$('.save').prop('disabled', false);
					}
				}
			});
		});
		$(document).on('change', '.received_qty', function() {
			let received = parseInt($(this).val());
			let row = $(this).closest('tr');
			let ordered = parseInt(row.find('td:nth-child(3)').text());

			if (received > ordered) {
				toastr.error('Received quantity cannot be more than ordered quantity.');
				$(this).val(ordered);
			}
		});
		$(document).on('change', '.accepted_qty', function() {
			let accepted = parseInt($(this).val());
			let row = $(this).closest('tr');
			let received = parseInt(row.find('.received_qty').val());

			if (accepted > received) {
				toastr.error('Accepted quantity cannot be more than received quantity.');
				$(this).val(received);
				row.find('.rejected_qty').val(received - accepted);
			}
		});
		$(document).on('change', '.rejected_qty', function() {
			let rejected = parseInt($(this).val());
			let row = $(this).closest('tr');
			let received = parseInt(row.find('.received_qty').val());

			if (rejected > received) {
				toastr.error('Rejected quantity cannot be more than received quantity.');
				$(this).val(received);
				row.find('.accepted_qty').val(0);
			} else {
				row.find('.accepted_qty').val(received - rejected);
			}
		});
	</script>
<?php } ?>
