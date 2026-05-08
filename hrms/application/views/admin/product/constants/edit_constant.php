<?php if (
	isset($_GET['jd']) &&
	isset($_GET['field_id']) &&
	$_GET['data'] == 'ed_category' &&
	$_GET['type'] == 'ed_category'
) {
	$row = $this->product_model->read_category($_GET['field_id']);
?>

	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">×</span>
		</button>
		<h4 class="modal-title">Edit Category</h4>
	</div>

	<?php
	$attributes = array(
		'name' => 'ed_category_info',
		'id' => 'ed_category_info',
		'autocomplete' => 'off',
		'class' => 'm-b-1'
	);
	$hidden = array(
		'_method' => 'EDIT',
		'_token'  => $row[0]->id
	);
	echo form_open('admin/product/update_category/' . $row[0]->id, $attributes, $hidden);
	?>

	<div class="modal-body">
		<div class="form-group">
			<label>Category Name</label>
			<input type="text"
				class="form-control"
				name="category_name"
				value="<?php echo $row[0]->name; ?>"
				required>
		</div>
	</div>

	<div class="modal-footer">
		<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
		<button type="submit" class="btn btn-primary">Update</button>
	</div>

	<?php echo form_close(); ?>

	<script type="text/javascript">
		$(document).ready(function() {

			$("#ed_category_info").submit(function(e) {
				e.preventDefault();

				var obj = $(this),
					action = obj.attr("name");

				$('.save').prop('disabled', true);

				$.ajax({
					type: "POST",
					url: e.target.action,
					data: obj.serialize() + "&is_ajax=1&type=edit_record&data=ed_category_info&form=" + action,
					cache: false,
					success: function(JSON) {

						if (JSON.error != '') {
							toastr.error(JSON.error);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
						} else {
							$('.edit_setting_datail').find('[data-dismiss="modal"]').first().click();

							var category_table = $('#category_table').DataTable();
							category_table.ajax.reload(function() {
								toastr.success(JSON.result);
							}, true);

							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
						}
					}
				});
			});
		});
	</script>

<?php } ?>
<?php if (
	isset($_GET['jd']) &&
	isset($_GET['field_id']) &&
	$_GET['data'] == 'ed_brand' &&
	$_GET['type'] == 'ed_brand'
) {
	$row = $this->product_model->read_brand($_GET['field_id']);
?>

	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">×</span>
		</button>
		<h4 class="modal-title">Edit Brand</h4>
	</div>

	<?php
	$attributes = array(
		'name' => 'ed_brand_info',
		'id' => 'ed_brand_info',
		'autocomplete' => 'off',
		'class' => 'm-b-1'
	);
	$hidden = array(
		'_method' => 'EDIT',
		'_token'  => $row[0]->id
	);
	echo form_open('admin/product/update_brand/' . $row[0]->id, $attributes, $hidden);
	?>

	<div class="modal-body">
		<div class="form-group">
			<label>Brand Name</label>
			<input type="text"
				class="form-control"
				name="brand_name"
				value="<?php echo $row[0]->name; ?>"
				required>
		</div>
	</div>

	<div class="modal-footer">
		<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
		<button type="submit" class="btn btn-primary">Update</button>
	</div>

	<?php echo form_close(); ?>

	<script type="text/javascript">
		$(document).ready(function() {

			$("#ed_brand_info").submit(function(e) {
				e.preventDefault();

				var obj = $(this),
					action = obj.attr("name");

				$('.save').prop('disabled', true);

				$.ajax({
					type: "POST",
					url: e.target.action,
					data: obj.serialize() + "&is_ajax=1&type=edit_record&data=ed_brand_info&form=" + action,
					cache: false,
					success: function(JSON) {

						if (JSON.error != '') {
							toastr.error(JSON.error);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
						} else {
							$('.edit_setting_datail').find('[data-dismiss="modal"]').first().click();

							var brand_table = $('#brand_table').DataTable();
							brand_table.ajax.reload(function() {
								toastr.success(JSON.result);
							}, true);

							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
						}
					}
				});
			});
		});
	</script>

<?php } ?>
<?php if (
	isset($_GET['jd']) &&
	isset($_GET['field_id']) &&
	$_GET['data'] == 'ed_item_type' &&
	$_GET['type'] == 'ed_item_type'
) {
	$row = $this->product_model->read_item_type($_GET['field_id']);
?>

	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">×</span>
		</button>
		<h4 class="modal-title">Edit Item Type</h4>
	</div>

	<?php
	$attributes = array(
		'name' => 'ed_item_type_info',
		'id' => 'ed_item_type_info',
		'autocomplete' => 'off',
		'class' => 'm-b-1'
	);
	$hidden = array(
		'_method' => 'EDIT',
		'_token'  => $row[0]->id
	);
	echo form_open('admin/product/update_item_type/' . $row[0]->id, $attributes, $hidden);
	?>

	<div class="modal-body">
		<div class="form-group">
			<label>Item Type Name</label>
			<input type="text"
				class="form-control"
				name="item_type_name"
				value="<?php echo $row[0]->name; ?>"
				required>
		</div>
	</div>

	<div class="modal-footer">
		<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
		<button type="submit" class="btn btn-primary">Update</button>
	</div>

	<?php echo form_close(); ?>

	<script type="text/javascript">
		$(document).ready(function() {

			$("#ed_item_type_info").submit(function(e) {
				e.preventDefault();

				var obj = $(this),
					action = obj.attr("name");

				$('.save').prop('disabled', true);

				$.ajax({
					type: "POST",
					url: e.target.action,
					data: obj.serialize() + "&is_ajax=1&type=edit_record&data=ed_item_type_info&form=" + action,
					cache: false,
					success: function(JSON) {

						if (JSON.error != '') {
							toastr.error(JSON.error);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
						} else {
							$('.edit_setting_datail').find('[data-dismiss="modal"]').first().click();

							var item_type_table = $('#item_type_table').DataTable();
							item_type_table.ajax.reload(function() {
								toastr.success(JSON.result);
							}, true);

							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
						}
					}
				});
			});
		});
	</script>

<?php } ?>
