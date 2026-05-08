<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (isset($_GET['jd']) && isset($_GET['product_id']) && $_GET['data'] === 'product') :
?>
	<div class="modal-header text-white">
		<button type="button" class="close text-white" data-dismiss="modal">
			<span>&times;</span>
		</button>
		<h4 class="modal-title">
			<?php echo ucfirst($product_type) . ' ' . $code; ?>
		</h4>
	</div>
	<div>
		<?php
		echo form_open_multipart(
			site_url('admin/product/update'),
			['id' => 'edit_product', 'autocomplete' => 'off']
		);
		?>

		<input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
		<input type="hidden" name="edit_type" value="<?php echo $product_type; ?>">

		<div class="modal-body">
			<div class="box-block">
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label for="company_id"><?php echo $this->lang->line('left_company'); ?></label>
							<select class="form-control" name="company_id" id="company_id"
								data-plugin="select_hrm"
								data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
								<option value="" disabled selected>
									<?php echo $this->lang->line('xin_select_one'); ?>
								</option>
								<?php foreach ($get_all_companies as $company) { ?>
									<option
										value="<?php echo $company->company_id ?>"
										<?php echo ($company_id == $company->company_id) ? 'selected' : ''; ?>><?php echo $company->name ?>
									</option>
								<?php } ?>
							</select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="product_name">
								<?php echo ucfirst($product_type) . ' Name'; ?>
								<i class="hrsale-asterisk">*</i>
							</label>
							<input class="form-control" id="product_name"
								placeholder="<?php echo ucfirst($product_type) . ' Name'; ?>"
								name="product_name" type="text" value="<?php echo $product_name; ?>" required>
						</div>
					</div>
					<div class="col-md-4">
									<div class="form-group">
										<label for="hsn_code">HSN Code
											<i class="hrsale-asterisk">*</i>
										</label>
										<input class="form-control" id="hsn_code" name="hsn_code" placeholder="HSN code" type="text" value="<?php echo $hsn; ?>" required>
									</div>
								</div>
					<div class=" col-md-4 ">
						<div class=" form-group">
							<label for="category_id">Category</label>
							<i class="hrsale-asterisk">*</i>
							<select class="form-control"
								name="category_id"
								id="category_id"
								data-plugin="select_hrm"
								data-placeholder="Category"
								required>
								<option value="" disabled selected> Select Category</option>
								<?php foreach ($categories as $category) {  ?>
									<option
										value="<?php echo $category->id; ?>" <?php echo ($category_id == $category->id) ? 'selected' : ''; ?>><?php echo $category->name; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>
					<div class="col-md-4 ">
						<div class="form-group">
							<label for="item_type_id">Item Type</label>
							<select class="form-control"
								name="item_type_id"
								id="item_type_id"
								data-plugin="select_hrm"
								data-placeholder="Item Type">
								<option value="" disabled selected> Select Item Type</option>
								<?php foreach ($item_types as $item_type) {  ?>
									<option value="<?php echo $item_type->id; ?>" <?php echo ($item_type_id == $item_type->id) ? 'selected' : ''; ?>><?php echo $item_type->name; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>
					<div class="col-md-4 ">
						<div class="form-group">
							<label for="brand_id">Brand</label>
							<select class="form-control"
								name="brand_id"
								id="brand_id"
								data-plugin="select_hrm"
								data-placeholder="Brand">
								<option value="" disabled selected> Select Brand</option>
								<?php foreach ($brands as $brand) {  ?>
									<option value="<?php echo $brand->id; ?>" <?php echo ($brand_id == $brand->id) ? 'selected' : ''; ?>><?php echo $brand->name; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="prd_img">Image</label>
							<input class="form-control" id="prd_img" name="prd_img" type="file">
							<?php if (!empty($prd_img)): ?>
								<img src="<?php echo site_url('uploads/product/' . $prd_img); ?>"
									class="img-thumbnail mt-2" width="60">
							<?php endif; ?>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="sell_p">Price</label>
							<input class="form-control" id="sell_p" name="sell_p" type="text" value="<?php echo $sell_p; ?>" placeholder="Price">
						</div>
					</div>
					<div class="col-md-4 ">
						<div class="form-group">
							<label for="size">Size</label>
							<input class="form-control" id="size" name="size" type="text" value="<?php echo $size; ?>" placeholder="Size">
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="std_uom">Standard UOM
								<i class="hrsale-asterisk">*</i>
							</label>
							<input class="form-control" id="std_uom" name="std_uom" placeholder="Standard UOM" value="<?php echo $std_uom; ?>" type="text">
						</div>
					</div>
					<div class="col-md-4 ">
						<div class="form-group">
							<label for="base_uom">
								Base UOM
							</label>
							<input type="text" class="form-control" id="base_uom" placeholder="Base UOM" name="base_uom" value="<?php echo $base_uom; ?>">
						</div>
					</div>
					<div class="col-md-4 ">
						<div class="form-group">
							<label for="stock_qty">
								Stock Qty
							</label>
							<input class="form-control" name="stock_qty" id="stock_qty" type="text" value="<?php echo $stock_qty; ?>" placeholder="Stock Qty">
						</div>
					</div>
					<div class="col-md-4 ">
						<div class="form-group">
							<label for="safety_limit">
								Safety Limit
							</label>
							<input class="form-control" id="safety_limit" name="safety_limit" type="text" value="<?php echo $safety_limit; ?>" placeholder="Safety Limit">
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="description"><?php echo $this->lang->line('xin_product_description'); ?></label>
							<textarea class="form-control textarea"
								placeholder="<?php echo $this->lang->line('xin_product_description'); ?>"
								name="description" id="description">
							<?php echo $description; ?>
										</textarea>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="modal-footer">
			<button type="button" class="btn btn-secondary" data-dismiss="modal">
				<?php echo $this->lang->line('xin_close'); ?>
			</button>
			<button type="submit" class="btn btn-primary">
				<i class="fa fa-check"></i> <?php echo $this->lang->line('xin_update'); ?>
			</button>
		</div>

		<?php echo form_close(); ?>
	</div>
	<div style="width: 100%;border: 1px solid black;"></div>
	<?php if ($product_type == 'product') { ?>
		<div>
			<?php
			echo form_open_multipart(
				site_url('admin/product/freeze_stock'),
				['id' => 'freeze_stock', 'autocomplete' => 'off']
			);
			?>

			<input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

			<div class="modal-body">
				<div class="box-block">
					<div class="row">
						<div class="col-md-8">
							<div class="form-group d-flex">
								<label for="freeze_qty">Freeze Quantity</label>
								<input class="form-control" value="<?php echo $freeze_qty; ?>" type="number" name="freeze_qty" id="freeze_qty" placeholder="Freeze Quantity">
							</div>
						</div>
						<div class="col-md-4">
							<button type="submit" class="btn btn-primary">
								Freeze Stock
							</button>
						</div>
					</div>
				</div>
			</div>

			<?php echo form_close(); ?>
		</div>
	<?php } ?>
	<script type="text/javascript">
		$(document).ready(function() {

			$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
			$('[data-plugin="select_hrm"]').select2({
				width: '100%'
			});
			$("#edit_product").submit(function(e) {
				e.preventDefault();
				var obj = $(this),
					action = obj.attr('name');
				var abc = new FormData(this);
				abc.append('is_ajax', 1);
				abc.append('edit_type', '<?php echo $product_type; ?>');
				abc.append('form', action);
				$('.save').prop('disabled', true);
				$('.icon-spinner3').show();
				$.ajax({
					type: "POST",
					url: base_url + "/update",
					// data: obj.serialize() + "&is_ajax=1&add_type=product&form=" + action,
					data: abc,
					contentType: false,
					cache: false,
					processData: false,
					success: function(JSON) {
						if (JSON.error != '') {
							toastr.error(JSON.error);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
							$('.icon-spinner3').hide();
						} else {
							var xin_table = $('#xin_table').dataTable({
								"bDestroy": true,
								"ajax": {
									url: "<?php echo site_url("admin/product/product_list") ?>",
									type: 'GET'
								},
								"fnDrawCallback": function(settings) {
									$('[data-toggle="tooltip"]').tooltip();
								}
							});
							xin_table.api().ajax.reload(function() {
								toastr.success(JSON.result);
							}, true);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.icon-spinner3').hide();
							$('.edit-modal-data').modal('toggle');
							$('.save').prop('disabled', false);
						}
					}
				});
			});
			$("#freeze_stock").submit(function(e) {
				e.preventDefault();
				var obj = $(this),
					action = obj.attr('name');
				var abc = new FormData(this);
				abc.append('is_ajax', 1);
				abc.append('edit_type', '<?php echo $product_type; ?>');
				$('.save').prop('disabled', true);
				$('.icon-spinner3').show();
				$.ajax({
					type: "POST",
					url: base_url + "/freeze_stock",
					// data: obj.serialize() + "&is_ajax=1&add_type=product&form=" + action,
					data: abc,
					contentType: false,
					cache: false,
					processData: false,
					success: function(JSON) {

						if (JSON.error != '') {
							toastr.error(JSON.error);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
							$('.icon-spinner3').hide();
						} else {
							toastr.success(JSON.result);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.icon-spinner3').hide();
							$('.edit-modal-data').modal('toggle');
							$('.save').prop('disabled', false);
						}
					}
				});
			});
		});
	</script>

<?php endif; ?>
