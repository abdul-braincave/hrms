<style>
	[type="checkbox"]:checked+label:before {
		display: none;
	}

	[type="checkbox"]:checked+label {
		padding-left: 12px;

	}

	[type="checkbox"].filled-in:checked.chk-col-light-blue+label:after {
		display: none;
	}

	#add_form {
		height: 100% !important;
	}
</style>

<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>
<?php if (in_array('2902', $role_resources_ids) || in_array('8001', $role_resources_ids) || true) { ?>
	<div class="box mb-4 <?php echo $get_animate; ?>">
		<div id="accordion">
			<div class="box-header with-border">
				<h3 class="box-title">
					<?php echo $this->lang->line('xin_add_new'); ?>
					<?php echo $this->lang->line('xin_purchase_requistion'); ?>
				</h3>
				<div class="box-tools pull-right">
					<a class="text-dark collapsed" data-toggle="collapse" href="#add_form" aria-expanded="false">
						<button type="button" class="btn btn-xs btn-primary">
							<span class="ion ion-md-add"></span>
							<?php echo $this->lang->line('xin_add_new'); ?>
						</button>
					</a>
				</div>
			</div>
			<div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion" style="">
				<div class="box-body">
					<?php $attributes = array('name' => 'add_purchase_requistion', 'id' => 'xin-form', 'autocomplete' => 'off'); ?>
					<?php $hidden = array('user_id' => $session['user_id']); ?>
					<?php echo form_open_multipart('admin/purchase/add_purchase_requistion', $attributes, $hidden); ?>
					<div class="form-body">
						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label for="saleorder_id">Sale Order</label>
									<select name="saleorder_id" id="saleorder_id"
										class="form-control select_hrm"
										data-plugin="select_hrm">
										<option value="">Select Sale Order</option>
										<?php foreach ($all_saleorder as $saleorder) { ?>
											<option value="<?= $saleorder->saleorder_id ?>">
												<?= $saleorder->saleorder_no ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="indent_id">Indent</label>
									<select name="indent_id" id="indent_id"
										class="form-control select_hrm"
										data-plugin="select_hrm">
										<option value="">Select Indent</option>
										<?php foreach ($all_indent as $indent) { ?>
											<option value="<?= $indent->id ?>">
												<?= $indent->indent_no ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label>Purpose of Purchase</label>
									<input type="text" name="pp" id="pp" class="form-control"
										placeholder="Purpose of Purchase">
								</div>
							</div>
						</div>
						<div id="changeByIndent">
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label>Project</label>
										<select name="project_id" id="project_id"
											class="form-control select_hrm"
											data-plugin="select_hrm">
											<option value="">Select Project</option>
											<?php foreach ($all_projects as $project) { ?>
												<option value="<?= $project->project_id ?>">
													<?= $project->project_title ?>
												</option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label>Project Site Address</label>
										<textarea class="form-control" name="s_address" rows="2"></textarea>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label>Location</label>
										<div class="d-flex gap-3 mt-2">
											<div class="form-check">
												<input class="form-check-input" type="radio" name="location" id="workshop" value="workshop">
												<label class="form-check-label" for="workshop">Workshop</label>
											</div>
											<div class="form-check">
												<input class="form-check-input" type="radio" name="location" id="site" value="site">
												<label class="form-check-label" for="site">Site</label>
											</div>
											<div class="form-check">
												<input class="form-check-input" type="radio" name="location" id="office" value="office">
												<label class="form-check-label" for="office">Office</label>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="table-responsive my-3 purchaseTable">
								<table class="table table-bordered table-hover mb-0">
									<thead>
										<tr>
											<th>Sl</th>
											<th>Item</th>
											<th>Category</th>
											<th>Item Type</th>
											<th>Brand</th>
											<th>Required Quantity</th>
											<th>UOM</th>
											<th>Description</th>
											<th>Remark</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody class="AddItem" id="vendor_items_table1"></tbody>
									<tfoot>
										<tr>
											<th style="border: none !important;">
												<a href="javascript:void(0)" class="btn-sm btn-success" id="addButton1">Add</a>
											</th>
										</tr>
									</tfoot>
								</table>
							</div>
						</div>
					</div>
					<div class="form-actions box-footer">
						<button type="submit" class="btn btn-primary">
							<i class="fa fa-check-square-o"></i>
							<?php echo $this->lang->line('xin_save'); ?>
						</button>
					</div>
					<?php echo form_close(); ?>
				</div>
			</div>
		</div>
	</div>
<?php } ?>
<div class="box <?php echo $get_animate; ?>">
	<div class="box-header with-border">
		<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
			<?php echo $this->lang->line('xin_purchase_requistion'); ?> </h3>
	</div>
	<div class="box-body">

		<div class="box-datatable table-responsive">
			<table class="datatables-demo table table-striped table-bordered" id="xin_table">
				<thead>
					<tr>
						<th>Sl No</th>
						<th><?php echo $this->lang->line('xin_action'); ?></th>
						<th>PR No</th>
						<th>Project Name</th>
						<th>Purpose of Purchase</th>
						<th>Created By</th>
						<th><?php echo $this->lang->line('xin_created_date'); ?></th>
					</tr>
				</thead>
			</table>
		</div>

	</div>
</div>
<script>
	$(document).ready(function() {
		$('#addButton1').on('click', function() {
			var number = $('.AddItem tr').length;
			var item = number + 1;
			$('.AddItem').append(`
				<tr>
					<td style="min-width:75px">
						<label>` + item + `</label>
					</td>

					<td style="min-width:200px">
						<select data-plugin="select_hrm" data-placeholder="Select product"
							class="packing_dropdown form-control select22 product_name"
							name="product_id[]" id="product_` + item + `">
							<option value="">Select product</option>
							<?php foreach ($all_products as $product) {
								echo '<option value="' . $product->product_id . '">' . $product->product_name . '</option>';
							} ?>
						</select>
					</td>

					<td style="min-width:200px">
						<select data-plugin="select_hrm" data-placeholder="Select category"
							class="packing_dropdown form-control select22 category_name"
							name="category_id[]" id="category_` + item + `">
							<option value="">Select category</option>
							<?php foreach ($all_categories as $category) {
								echo '<option value="' . $category->id . '">' . $category->name . '</option>';
							} ?>
						</select>
					</td>

					<td style="min-width:200px">
						<select data-plugin="select_hrm" data-placeholder="Select item type"
							class="packing_dropdown form-control select22 item_type_name"
							name="item_type_id[]" id="item_type_` + item + `">
							<option value="">Select item type</option>
							<?php foreach ($all_item_types as $item_type) {
								echo '<option value="' . $item_type->id . '">' . $item_type->name . '</option>';
							} ?>
						</select>
					</td>

					<td style="min-width:200px">
						<select data-plugin="select_hrm" data-placeholder="Select brand"
							class="packing_dropdown form-control select22 brand_name"
							name="brand_id[]" id="brand_` + item + `">
							<option value="">Select brand</option>
							<?php foreach ($all_brands as $brand) {
								echo '<option value="' . $brand->id . '">' . $brand->name . '</option>';
							} ?>
						</select>
					</td>

					<td style="min-width:75px">
						<input type="number" min="0" id="quantity` + item + `"
							value="0" class="form-control" name="qty[]" placeholder="Quantity">
					</td>

					<td style="min-width:75px">
						<input type="text" id="uom` + item + `"
							class="form-control" name="uom[]" placeholder="UOM">
					</td>

					<td style="min-width:200px">
						<textarea id="description` + item + `"
							class="form-control" name="desc[]" placeholder="Description"></textarea>
					</td>

					<td style="min-width:200px">
						<input type="text" id="remark` + item + `"
							class="form-control" name="remark[]" placeholder="Remark">
					</td>

					<td>
						<button type="button"
							class="btn btn-danger remove-input-field">
							<i class="ti-trash"></i>
						</button>
					</td>
				</tr>
			`);
			$('.select22').select2();
		});

		$(document).on('click', '.remove-input-field', function() {
			$(this).parents('tr').remove();
		});

		$(document).on('change', '.product_name', function() {
			var id = $(this).val();
			var row_id = $(this).attr('id');
			var number = row_id.replace('product_', '');
			getProductDetail(id, number);
		});

		function getProductDetail(id, number) {
			if (!id) return;

			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/get_product_details/'; ?>" + id,
				success: function(data) {

					var product_data = jQuery.parseJSON(data);

					if (!product_data || !product_data.length) {
						toastr.error("Product details not found");
						return;
					}

					var p = product_data[0];

					// Text fields
					$("#description" + number).val(p.description);
					$("#uom" + number).val(p.base_uom);

					// Select dropdowns (same as Indent)
					$("#category_" + number).val(p.category_id).trigger("change");
					$("#item_type_" + number).val(p.product_type_id).trigger("change");
					$("#brand_" + number).val(p.brand_id).trigger("change");
				},
				error: function() {
					toastr.error("Detail not found.");
				}
			});
		}


		$('#saleorder_id').on('change', function() {

			let saleorder_id = $(this).val();
			if (!saleorder_id) return;

			// Reset items table
			$('#vendor_items_table1').html('');

			$.ajax({
				type: "GET",
				url: base_url + "/pr_by_saleorder/" + saleorder_id,
				dataType: "json",
				success: function(res) {

					console.log(res);

					/* ================= HEADER ================= */

					// Project
					$('#project_id')
						.val(res.saleorder.task_projectid)
						.trigger('change');

					// Site address
					$('textarea[name="s_address"]').val(res.saleorder.project_s_add);

					// Default location (you can change logic)
					$('input[name="location"][value="site"]').prop('checked', true);

					/* ================= ITEMS ================= */

					$.each(res.saleorder_items, function(index, item) {
						let rowNo = index + 1;

						let row = `
							<tr>
								<td style="min-width:75px">
									<label>${rowNo}</label>
								</td>

								<td style="min-width:200px">
									<select data-plugin="select_hrm" data-placeholder="Select product"
										class="packing_dropdown form-control select22 product_name"
										name="product_id[]" id="product_${rowNo}">
										<option value="">Select product</option>
										<?php foreach ($all_products as $product) { ?>
											<option value="<?= $product->product_id ?>">
												<?= $product->product_name ?>
											</option>
										<?php } ?>
									</select>
								</td>

								<td style="min-width:200px">
									<select data-plugin="select_hrm" data-placeholder="Select category"
										class="packing_dropdown form-control select22 category_name"
										name="category_id[]" id="category_${rowNo}">
										<option value="">Select category</option>
										<?php foreach ($all_categories as $category) { ?>
											<option value="<?= $category->id ?>">
												<?= $category->name ?>
											</option>
										<?php } ?>
									</select>
								</td>

								<td style="min-width:200px">
									<select data-plugin="select_hrm" data-placeholder="Select item type"
										class="packing_dropdown form-control select22 item_type_name"
										name="item_type_id[]" id="item_type_${rowNo}">
										<option value="">Select item type</option>
										<?php foreach ($all_item_types as $item_type) { ?>
											<option value="<?= $item_type->id ?>">
												<?= $item_type->name ?>
											</option>
										<?php } ?>
									</select>
								</td>

								<td style="min-width:200px">
									<select data-plugin="select_hrm" data-placeholder="Select brand"
										class="packing_dropdown form-control select22 brand_name"
										name="brand_id[]" id="brand_${rowNo}">
										<option value="">Select brand</option>
										<?php foreach ($all_brands as $brand) { ?>
											<option value="<?= $brand->id ?>">
												<?= $brand->name ?>
											</option>
										<?php } ?>
									</select>
								</td>

								<td style="min-width:75px">
									<input type="number" min="0"
										id="quantity${rowNo}"
										class="form-control"
										name="qty[]"
										placeholder="Quantity"
										value="${item.quantity ?? 0}">
								</td>

								<td style="min-width:75px">
									<input type="text"
										id="uom${rowNo}"
										class="form-control"
										name="uom[]"
										placeholder="UOM"
										value="${item.uom ?? ''}">
								</td>

								<td style="min-width:200px">
									<textarea id="description${rowNo}"
										class="form-control"
										name="desc[]"
										placeholder="Description">${item.description ?? item.product_description ?? ''}</textarea>
								</td>

								<td style="min-width:200px">
									<input type="text"
										id="remark${rowNo}"
										class="form-control"
										name="remark[]"
										placeholder="Remark"
										value="${item.remark ?? ''}">
								</td>

								<td>
									<button type="button"
										class="btn btn-danger remove-input-field">
										<i class="ti-trash"></i>
									</button>
								</td>
							</tr>
						`;

						$('#vendor_items_table1').append(row);
						$('.select22').select2();

						// Select product after append
						$('#vendor_items_table1 tr:last select')
							.val(item.product_id)
							.trigger('change');
					});
				},
				error: function() {
					toastr.error("Sale Order Not Found");
				}
			});
		});
	});
</script>
