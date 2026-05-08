<div class="row">

	<div class="col-md-4">
		<div class="form-group">
			<label>Project</label>
			<select name="project_id" id="project_id" class="form-control select_hrm">
				<option value="">Select Project</option>
				<?php foreach ($all_projects as $project) { ?>
					<option value="<?= $project->project_id ?>"
						<?= ($project->project_id == $indent[0]->project_id) ? 'selected' : '' ?>>
						<?= $project->project_title ?>
					</option>
				<?php } ?>
			</select>
		</div>
	</div>

	<div class="col-md-4">
		<div class="form-group">
			<label>Project Site Address</label>
			<textarea class="form-control" name="s_address" rows="2"><?= $indent[0]->site ?></textarea>
		</div>
	</div>

	<div class="col-md-4">
		<div class="form-group">
			<label>Location</label>
			<div class="d-flex gap-3 mt-2">
				<div class="form-check">
					<input class="form-check-input" type="radio" name="location" id="workshop" value="workshop"
						<?= ($indent[0]->location === 'workshop') ? 'checked' : '' ?>>
					<label class="form-check-label" for="workshop">Workshop</label>
				</div>

				<div class="form-check">
					<input class="form-check-input" type="radio" name="location" id="site" value="site"
						<?= ($indent[0]->location === 'site') ? 'checked' : '' ?>>
					<label class="form-check-label" for="site">Site</label>
				</div>

				<div class="form-check">
					<input class="form-check-input" type="radio" name="location" id="office" value="office"
						<?= ($indent[0]->location === 'office') ? 'checked' : '' ?>>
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
		<tbody class="AddItem">

			<?php if (!empty($items)) {
				foreach ($items as $i => $item) { ?>
					<tr>
						<td style="min-width:75px">
							<label><?= $i + 1 ?></label>
						</td>

						<td style="min-width:200px">
							<select
								data-plugin="select_hrm"
								data-placeholder="Select product"
								class="packing_dropdown form-control select22 product_name"
								name="product_id[]"
								id="product_<?= $i + 1 ?>">
								<option value="">Select product</option>
								<?php foreach ($all_products as $product) { ?>
									<option value="<?= $product->product_id ?>"
										<?= ($product->product_id == $item->product_id) ? 'selected' : '' ?>>
										<?= $product->product_name ?>
									</option>
								<?php } ?>
							</select>
						</td>

						<td style="min-width:200px">
							<select
								data-plugin="select_hrm"
								data-placeholder="Select category"
								class="packing_dropdown form-control select22 category_name"
								name="category_id[]"
								id="category_<?= $i + 1 ?>">
								<option value="">Select category</option>
								<?php foreach ($all_categories as $category) { ?>
									<option value="<?= $category->id ?>"
										<?= ($category->id == $item->category_id) ? 'selected' : '' ?>>
										<?= $category->name ?>
									</option>
								<?php } ?>
							</select>
						</td>

						<td style="min-width:200px">
							<select
								data-plugin="select_hrm"
								data-placeholder="Select item type"
								class="packing_dropdown form-control select22 item_type_name"
								name="item_type_id[]"
								id="item_type_<?= $i + 1 ?>">
								<option value="">Select item type</option>
								<?php foreach ($all_item_types as $item_type) { ?>
									<option value="<?= $item_type->id ?>"
										<?= ($item_type->id == $item->item_type_id) ? 'selected' : '' ?>>
										<?= $item_type->name ?>
									</option>
								<?php } ?>
							</select>
						</td>

						<td style="min-width:200px">
							<select
								data-plugin="select_hrm"
								data-placeholder="Select brand"
								class="packing_dropdown form-control select22 brand_name"
								name="brand_id[]"
								id="brand_<?= $i + 1 ?>">
								<option value="">Select brand</option>
								<?php foreach ($all_brands as $brand) { ?>
									<option value="<?= $brand->id ?>"
										<?= ($brand->id == $item->brand_id) ? 'selected' : '' ?>>
										<?= $brand->name ?>
									</option>
								<?php } ?>
							</select>
						</td>

						<td style="min-width:75px">
							<input type="number"
								min="0"
								id="quantity<?= $i + 1 ?>"
								class="form-control"
								name="qty[]"
								placeholder="Quantity"
								value="<?= $item->qty ?>">
						</td>

						<td style="min-width:75px">
							<input type="text"
								id="uom<?= $i + 1 ?>"
								class="form-control"
								name="uom[]"
								placeholder="UOM"
								value="<?= $item->uom ?>">
						</td>

						<td style="min-width:200px">
							<textarea
								id="description<?= $i + 1 ?>"
								class="form-control"
								name="desc[]"
								placeholder="Description"><?= $item->desc ?></textarea>
						</td>

						<td style="min-width:200px">
							<input type="text"
								id="remark<?= $i + 1 ?>"
								class="form-control"
								name="remark[]"
								placeholder="Remark"
								value="<?= $item->remark ?>">
						</td>

						<td>
							<button type="button"
								class="btn btn-danger remove-input-field">
								<i class="ti-trash"></i>
							</button>
						</td>
					</tr>
			<?php }
			} ?>
		</tbody>
		<tfoot>
			<tr>
				<th colspan="8">
					<button type="button" class="btn btn-sm btn-success" id="addButton1">
						Add Item
					</button>
				</th>
			</tr>
		</tfoot>
	</table>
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
</script>
