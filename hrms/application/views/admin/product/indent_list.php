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
<?php if (in_array('101.2.1', $role_resources_ids)) { ?>
	<div class="box mb-4 <?php echo $get_animate; ?>">
		<div id="accordion">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo $this->lang->line('xin_add_new'); ?>
					Indent</h3>
				<div class="box-tools pull-right">
					<a class="text-dark collapsed" data-toggle="collapse" href="#add_form" aria-expanded="false" id='add_form_btn'>
						<button type="button" class="btn btn-xs btn-primary">
							<span class="ion ion-md-add"></span>
							<?php echo $this->lang->line('xin_add_new'); ?>
						</button>
					</a>
				</div>
			</div>
			<div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion" style="">
				<div class="box-body">
					<?php $attributes = array('name' => 'add_purchase_indent', 'id' => 'xin-form', 'autocomplete' => 'on'); ?>
					<?php $hidden = array('user_id' => $session['user_id']); ?>
					<?php echo form_open_multipart('admin/product/add_purchase_indent', $attributes, $hidden); ?>
					<div class="form-body">
						<input type="hidden" name="form_mode" id="form_mode" value="add">
						<input type="hidden" name="indent_edit_id" id="indent_edit_id">

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="project_id">
										<?php echo $this->lang->line('xin_project'); ?>
									</label>
									<select name="project_id" id="project_id" class="form-control" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_project'); ?>">
										<option value="">Select Project</option>
										<?php foreach ($all_projects as $project) { ?>
											<option value="<?php echo $project->project_id; ?>">
												<?php echo $project->project_title; ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<label for="p_site">Project Site </label>
								<textarea class="form-control" name="site" id="p_site"></textarea>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Location:</label><br>
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="location" id="workshop" value="workshop" required>
										<label class="form-check-label" for="workshop">Workshop</label>
									</div>

									<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="location" id="site" value="site" required>
										<label class="form-check-label" for="site">Site</label>
									</div>

									<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="location" id="office" value="office" required>
										<label class="form-check-label" for="office">Office</label>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="p-20">
						<div class="table-responsive my-3 purchaseTable">
							<table class="table table-bordered" style="min-width:1500px">
								<thead>
									<tr>
										<th style="width:60px">Sl</th>
										<th style="width:220px">Item</th>
										<th style="width:180px">Category</th>
										<th style="width:180px">Item Type</th>
										<th style="width:180px">Brand</th>
										<th style="width:140px">Required Quantity</th>
										<th style="width:120px">UOM</th>
										<th style="width:280px">Description</th>
										<th style="width:220px">Remark</th>
										<th style="width:100px">Action</th>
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

					<div class="form-actions box-footer">
						<button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
							<?php echo $this->lang->line('xin_save'); ?> </button>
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
			Indent
		</h3>
	</div>
	<div class="box-body">
		<div class="box-datatable table-responsive">
			<table class="datatables-demo table table-striped table-bordered" id="xin_table">
				<thead>
					<tr>
						<th>Sl No</th>
						<th>Action</th>
						<th>Indent No</th>
						<th>Project Name</th>
						<th>Created By</th>
						<th>Created Date</th>
						<th>Status</th>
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
						<label>` + item + `<label>
					</td>
					<td style="min-width:200px">
						<select data-plugin="select_hrm" data-placeholder="Select product" class="packing_dropdown form-control select22 product_name" name="product_id[]" id="product_` + item + `" >
							<option value="">Select product</option>
							<?php foreach ($all_products as $product) {
								echo '<option value="' . $product->product_id . '">' . $product->product_name . '</option>';
							} ?>
						</select>
					</td>
					<td style="min-width:200px">
						<select data-plugin="select_hrm" data-placeholder="Select category" class="packing_dropdown form-control select22 category_name" name="category_id[]" id="category_` + item + `" >
							<option value="">Select product</option>
							<?php foreach ($all_categories as $category) {
								echo '<option value="' . $category->id . '">' . $category->name . '</option>';
							} ?>
						</select>
					</td>
					<td style="min-width:200px">
						<select data-plugin="select_hrm" data-placeholder="Select item type" class="packing_dropdown form-control select22 item_type_name" name="item_type_id[]" id="item_type_` + item + `" >
							<option value="">Select product</option>
							<?php foreach ($all_item_types as $item_type) {
								echo '<option value="' . $item_type->id . '">' . $item_type->name . '</option>';
							} ?>
						</select>
					</td>
					<td style="min-width:200px">
						<select data-plugin="select_hrm" data-placeholder="Select brand" class="packing_dropdown form-control select22 brand_name" name="brand_id[]" id="brand_` + item + `" >
							<option value="">Select product</option>
							<?php foreach ($all_brands as $brand) {
								echo '<option value="' . $brand->id . '">' . $brand->name . '</option>';
							} ?>
						</select>
					</td>
					<td style="min-width:75px">
						<input type="number" min="0" id="quantity` + item + `" value="0" class="form-control" name="qty[]" placeholder="Quantity">
					</td>
					<td style="min-width:75px">
						<input type="text" id="uom` + item + `" class="form-control" name="uom[]" placeholder="UOM">
					</td>
					<td style="min-width:200px">
						<textarea id="description` + item + `" class="form-control" name="desc[]" placeholder="Description"></textarea>
					</td>
					<td style="min-width:200px">
						<input type="text" id="remark` + item + `" class="form-control" name="remark[]" placeholder="Remark">
					</td>
					<td>
						<button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
					</td>
				</tr>
			`);
			$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
			$('[data-plugin="select_hrm"]').select2({
				width: '100%'
			});
		});

		$(document).on('change', '.product_name', function() {
			var id = $(this).val();
			var row_id = $(this).attr('id');
			var number = row_id.replace('product_', '');
			getProductDetail(id, number);
		});

		function getProductDetail(id, number) {
			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/get_product_details/'; ?>" + id,
				// url: base_url + "/../purchase/get_product_details/" + id,
				data: JSON,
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

					// Select dropdowns
					$("#category_" + number)
						.val(p.category_id)
						.trigger("change");

					$("#item_type_" + number)
						.val(p.product_type_id)
						.trigger("change");

					$("#brand_" + number)
						.val(p.brand_id)
						.trigger("change");
				},

				error: function() {
					toastr.error("Description & UOM Not Found");
				}
			});
		}

		$(document).on('click', '.remove-input-field', function() {
			$(this).parents('tr').remove();
		});

		$(document).on("click", ".editIndentBtn", function() {
			$("#add_form").collapse("hide");
			let indent_id = $(this).data("indent_id");

			$.ajax({
				url: base_url + "/get_indent_details",
				type: "POST",
				data: {
					indent_id: indent_id
				},
				success: function(e) {
					e = JSON.parse(e);

					if (e.error && e.error !== "") {
						toastr.error(e.error);
						return;
					}

					if (!e.result) {
						toastr.error("Invalid response");
						return;
					}

					let indent = e.result.indent;
					let items = e.result.items;

					// Open the form
					$("#add_form").collapse("hide");
					$("#add_form").collapse("show");

					// Fill master fields
					$("#project_id").val(indent.project_id).trigger("change");
					$("#p_site").val(indent.site);
					$("input[name='location'][value='" + indent.location + "']").prop("checked", true);

					// Remove old rows
					$(".AddItem").html("");

					// Fill item rows
					let row = 0;
					items.forEach(function(item) {
						row++;
						$(".AddItem").append(`
							<tr>
								<td style="min-width:75px">
									<label>${row}</label>
								</td>

								<td style="min-width:200px">
									<select data-plugin="select_hrm" data-placeholder="Select product"
										class="packing_dropdown form-control select22 product_name"
										name="product_id[]" id="product_${row}">
										<option value="">Select product</option>
										<?php foreach ($all_products as $product) { ?>
											<option value="<?= $product->product_id ?>"><?= $product->product_name ?></option>
										<?php } ?>
									</select>
								</td>

								<td style="min-width:200px">
									<select data-plugin="select_hrm" data-placeholder="Select category"
										class="packing_dropdown form-control select22 category_name"
										name="category_id[]" id="category_${row}">
										<option value="">Select category</option>
										<?php foreach ($all_categories as $category) { ?>
											<option value="<?= $category->id ?>"><?= $category->name ?></option>
										<?php } ?>
									</select>
								</td>

								<td style="min-width:200px">
									<select data-plugin="select_hrm" data-placeholder="Select item type"
										class="packing_dropdown form-control select22 item_type_name"
										name="item_type_id[]" id="item_type_${row}">
										<option value="">Select item type</option>
										<?php foreach ($all_item_types as $item_type) { ?>
											<option value="<?= $item_type->id ?>"><?= $item_type->name ?></option>
										<?php } ?>
									</select>
								</td>

								<td style="min-width:200px">
									<select data-plugin="select_hrm" data-placeholder="Select brand"
										class="packing_dropdown form-control select22 brand_name"
										name="brand_id[]" id="brand_${row}">
										<option value="">Select brand</option>
										<?php foreach ($all_brands as $brand) { ?>
											<option value="<?= $brand->id ?>"><?= $brand->name ?></option>
										<?php } ?>
									</select>
								</td>

								<td style="min-width:75px">
									<input type="number" min="0" id="quantity${row}"
										class="form-control" name="qty[]" placeholder="Quantity">
								</td>

								<td style="min-width:75px">
									<input type="text" id="uom${row}"
										class="form-control" name="uom[]" placeholder="UOM">
								</td>

								<td style="min-width:200px">
									<textarea id="description${row}"
										class="form-control" name="desc[]" placeholder="Description"></textarea>
								</td>

								<td style="min-width:200px">
									<input type="text" id="remark${row}"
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

						// Set values
						$("#product_" + row).val(item.product_id);
						$("#category_" + row).val(item.category_id);
						$("#item_type_" + row).val(item.item_type_id);
						$("#brand_" + row).val(item.brand_id);
						$("#description" + row).val(item.desc);
						$("#quantity" + row).val(item.qty);
						$("#uom" + row).val(item.uom);
						$("#remark" + row).val(item.remark);
					});
					$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
					$('[data-plugin="select_hrm"]').select2({
						width: '100%'
					});
					// Change form action mode
					$("#form_mode").val("edit");
					$("#indent_edit_id").val(indent_id);

					// Change submit URL from add to update
					$("#xin-form").attr("data-action", "update");
				}
			});
		});
	});
</script>
