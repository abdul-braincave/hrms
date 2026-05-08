<?php //dd($all_suppliers); 
?>
<?php $pr = $pr[0]; ?>
<?php $indent_no = $this->Indent_model->get_indent_by_id($pr->indent_id); ?>
<?php $saleorder_no = $this->db->select('saleorder_no')->where('saleorder_id', $pr->saleorder_id)->get('saleorder')->row(); ?>
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<style>
	[type="checkbox"]:not(:checked),
	[type="checkbox"]:checked {
		position: static;
		opacity: 1;
	}

	.rfq-table {
		table-layout: fixed;
		width: 100%;
	}

	.rfq-table td,
	.rfq-table th {
		vertical-align: middle;
	}

	.rfq-table input {
		width: 100%;
	}
</style>
<div class="row">
	<div class="col-md-12">
		<div class="d-flex justify-content-between align-items-center mb-3">
			<h4 class="mb-0">PR Details
				(<?= $pr->pr_id ?>)
			</h4>
			<a href="<?= site_url('admin/purchase/purchase_requisitions'); ?>" class="btn btn-secondary">
				Back to List
			</a>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-md-12">
		<div class="nav-tabs-custom mb-4">
			<ul class="nav nav-tabs">
				<li class="active p-1">
					<a href="#overview_tab" data-toggle="tab">Overview</a>
				</li>
				<li class="p-1">
					<a href="#products_tab" data-toggle="tab">Products</a>
				</li>
				<li class="p-1">
					<a href="#rfq_tab" data-toggle="tab">RFQ Reference</a>
				</li>
			</ul>

			<div class="tab-content">
				<!-- ================= OVERVIEW TAB ================= -->
				<div class="tab-pane active <?= $get_animate ?>" id="overview_tab">
					<form id="pr-overview-form" method="post">
						<input type="hidden" name="purchase_requistion_id" value="<?= $pr->purchase_requistion_id ?>">
						<div class="box-body">
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label>Saleorder ID</label>
										<input type="text" name="saleorder_id" id="saleorder_id" class="form-control"
											value="<?= $saleorder_no->saleorder_no ?? 'N/A' ?>" disabled>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label>Indent ID</label>
										<input type="text" name="indent_id" id="indent_id" class="form-control"
											value="<?= $indent_no[0]->indent_no ?? 'N/A' ?>" disabled>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label>Project</label>
										<select name="project_id" class="form-control select_hrm">
											<option value="">Select Project</option>
											<?php foreach ($all_projects as $project) { ?>
												<option value="<?= $project->project_id ?>"
													<?= ($project->project_id == $pr->project_id) ? 'selected' : '' ?>>
													<?= $project->project_title ?>
												</option>
											<?php } ?>
										</select>
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group">
										<label>Location</label>

										<div class="d-flex gap-3 mt-2">
											<div class="form-check">
												<input class="form-check-input"
													type="radio"
													id="loc_workshop"
													name="location"
													value="workshop"
													<?= ($pr->location == 'workshop') ? 'checked' : '' ?>>
												<label class="form-check-label" for="loc_workshop">Workshop</label>
											</div>

											<div class="form-check">
												<input class="form-check-input"
													type="radio"
													id="loc_site"
													name="location"
													value="site"
													<?= ($pr->location == 'site') ? 'checked' : '' ?>>
												<label class="form-check-label" for="loc_site">Site</label>
											</div>

											<div class="form-check">
												<input class="form-check-input"
													type="radio"
													id="loc_office"
													name="location"
													value="office"
													<?= ($pr->location == 'office') ? 'checked' : '' ?>>
												<label class="form-check-label" for="loc_office">Office</label>
											</div>
										</div>
									</div>
								</div>


								<div class="col-md-12">
									<div class="form-group">
										<label>Site Address</label>
										<textarea name="site_address" class="form-control" rows="2"><?= $pr->site_address ?></textarea>
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group">
										<label>Purpose of Purchase</label>
										<input name="purchase" type="text" class="form-control" value="<?= $pr->purchase ?>">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label>Date</label>
										<input type="date" class="form-control" value="<?= date('Y-m-d', strtotime($pr->created_datetime)) ?>" disabled>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label>Create By</label>
										<input type="text" class="form-control" value="<?= $created_by[0]->first_name ?>" disabled>
									</div>
								</div>

							</div>
						</div>
						<div class="box-footer text-right">
							<button type="submit" class="btn btn-primary">
								Update Purchase Requisition
							</button>
						</div>
					</form>
				</div>
				<!-- ================= PRODUCTS TAB ================= -->
				<div class="tab-pane <?= $get_animate ?>" id="products_tab">
					<form id="pr-products-form" method="post">
						<input type="hidden" name="purchase_requistion_id" value="<?= $pr->purchase_requistion_id ?>">
						<div class="box-body table-responsive">
							<table class="table table-bordered">
								<thead>
									<tr>
										<th>#</th>
										<th>Product</th>
										<th>Category</th>
										<th>Item Type</th>
										<th>Brand</th>
										<th>Qty</th>
										<th>UOM</th>
										<th>Description</th>
										<th>Remark</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody id="pr-items-table">
									<?php foreach ($pr_items as $i => $item) { ?>
										<tr>
											<td><?= $i + 1 ?></td>

											<td>
												<select name="items[<?= $i ?>][product_id]"
													class="packing_dropdown form-control select22 product_name"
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

											<td>
												<select name="items[<?= $i ?>][category_id]"
													class="packing_dropdown form-control select22 category_name"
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

											<td>
												<select name="items[<?= $i ?>][item_type_id]"
													class="packing_dropdown form-control select22 item_type_name"
													id="item_type_<?= $i + 1 ?>">
													<option value="">Select item type</option>
													<?php foreach ($all_item_types as $type) { ?>
														<option value="<?= $type->id ?>"
															<?= ($type->id == $item->item_type_id) ? 'selected' : '' ?>>
															<?= $type->name ?>
														</option>
													<?php } ?>
												</select>
											</td>

											<td>
												<select name="items[<?= $i ?>][brand_id]"
													class="packing_dropdown form-control select22 brand_name"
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

											<td>
												<input type="number"
													name="items[<?= $i ?>][qty]"
													id="qty_<?= $i + 1 ?>"
													class="form-control"
													value="<?= $item->qty ?>">
											</td>

											<td>
												<input
													type="text"
													id="uom_<?= $i + 1 ?>"
													name="items[<?= $i ?>][uom]"
													class="form-control"
													value="<?= $item->uom ?>">

											</td>

											<td>
												<textarea
													id="description_<?= $i + 1 ?>"
													name="items[<?= $i ?>][description]"
													class="form-control"><?= $item->description ?>
												</textarea>

											</td>

											<td>
												<input type="text"
													id="remark_<?= $i + 1 ?>"
													name="items[<?= $i ?>][remark]"
													class="form-control"
													value="<?= $item->remark ?>">
											</td>

											<td>
												<button type="button"
													class="btn btn-danger remove-input-field">
													<i class="ti-trash"></i>
												</button>
											</td>
										</tr>
									<?php } ?>
								</tbody>

							</table>

							<button type="button" class="btn btn-success btn-sm" id="addButton1">
								Add Item
							</button>
						</div>
						<div class="box-footer text-right">
							<button type="submit" class="btn btn-primary">
								Update Purchase Requisition
							</button>
						</div>
					</form>
				</div>
				<!-- ================= RFQ TAB ================= -->
				<div class="tab-pane <?= $get_animate ?>" id="rfq_tab">
					<div class="box-body">
						<div class="d-flex justify-content-between mb-3">
							<h5 class="mb-0">RFQ References</h5>

							<button type="button"
								class="btn btn-success btn-sm"
								id="addRfqBtn">
								<i class="fa fa-plus"></i> Add RFQ Reference
							</button>
						</div>

						<!-- RFQ LIST TABLE (empty for now) -->
						<div class="table-responsive">
							<table class="table table-bordered" id="xin_table" width="100%">
								<thead>
									<tr>
										<th>Action</th>
										<th>RFQ No</th>
										<th>Vendor</th>
										<th>Date</th>
										<th>Status</th>
									</tr>
								</thead>
								<tbody id="rfq-table-body">
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- RFQ MODAL -->
<div class="modal" id="rfqModal" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">

			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">
					<span>&times;</span>
				</button>
				<h4 class="modal-title">Add RFQ Reference</h4>
			</div>

			<?php
			$attributes = ['name' => 'add_rfq_reference', 'id' => 'rfq-form'];
			echo form_open('admin/purchase/add_rfq_reference', $attributes);
			?>

			<div class="modal-body">

				<!-- ================= META ================= -->
				<input type="hidden" name="rfq_pr_id" value="<?= $pr->purchase_requistion_id ?>">
				<input type="hidden" name="rfq_project_id" value="<?= $pr->project_id ?>">
				<input type="hidden" name="rfq_location" value="<?= $pr->location ?>">

				<div class="row mb-3">
					<div class="col-md-4">
						<label>Vendor</label>
						<select name="rfq_vendor" id="rfq_vendor" class="form-control select_hrm select22" select-placeholder="Select Vendor" required>
							<option value="">Select Vendor</option>
							<?php foreach ($all_suppliers as $vendor) { ?>
								<option value="<?= $vendor->supplier_id ?>">
									<?= $vendor->supplier_name ?>
								</option>
							<?php } ?>
						</select>
					</div>

					<div class="col-md-4">
						<label>Purpose</label>
						<input type="text"
							name="rfq_purpose"
							id="rfq_purpose"
							class="form-control"
							value="<?= $pr->purchase ?>">
					</div>

					<div class="col-md-4">
						<label>Site Address</label>
						<input type="text"
							name="rfq_site_address"
							id="rfq_site_address"
							class="form-control"
							value="<?= $pr->site_address ?>">
					</div>
				</div>

				<hr>

				<!-- ================= RFQ ITEMS ================= -->
				<div class="table-responsive">
					<table class="table table-bordered rfq-table" style="min-width:1600px">
						<thead>
							<tr>
								<th style="width:60px">#</th>
								<th style="width:190px">Product</th>
								<th style="width:180px">Category</th>
								<th style="width:180px">Item Type</th>
								<th style="width:180px">Brand</th>
								<th style="width:90px">Qty</th>
								<th style="width:110px">UOM</th>
								<th style="width:120px">Price</th>
								<th style="width:260px">Description</th>
								<th style="width:220px">Remark</th>
								<th style="width:90px">Include</th>
							</tr>
						</thead>

						<tbody>
							<?php foreach ($pr_items as $i => $item) {
								$rowNo = $i + 1;
							?>
								<tr>

									<td><?= $rowNo ?></td>

									<td>
										<?= $item->product_name ?>
										<input type="hidden"
											name="items[<?= $i ?>][product_id]"
											value="<?= $item->product_id ?>">
									</td>

									<td>
										<select name="items[<?= $i ?>][category_id]"
											id="rfq_category_<?= $rowNo ?>"
											class="form-control select22">
											<option value="">Select</option>
											<?php foreach ($all_categories as $cat) { ?>
												<option value="<?= $cat->id ?>"
													<?= ($cat->id == $item->category_id) ? 'selected' : '' ?>>
													<?= $cat->name ?>
												</option>
											<?php } ?>
										</select>
									</td>

									<td>
										<select name="items[<?= $i ?>][item_type_id]"
											id="rfq_item_type_<?= $rowNo ?>"
											class="form-control select22">
											<option value="">Select</option>
											<?php foreach ($all_item_types as $type) { ?>
												<option value="<?= $type->id ?>"
													<?= ($type->id == $item->item_type_id) ? 'selected' : '' ?>>
													<?= $type->name ?>
												</option>
											<?php } ?>
										</select>
									</td>

									<td>
										<select name="items[<?= $i ?>][brand_id]"
											id="rfq_brand_<?= $rowNo ?>"
											class="form-control select22">
											<option value="">Select</option>
											<?php foreach ($all_brands as $brand) { ?>
												<option value="<?= $brand->id ?>"
													<?= ($brand->id == $item->brand_id) ? 'selected' : '' ?>>
													<?= $brand->name ?>
												</option>
											<?php } ?>
										</select>
									</td>

									<td>
										<input type="number"
											class="form-control"
											name="items[<?= $i ?>][qty]"
											value="<?= $item->qty ?>">
									</td>

									<td>
										<input type="text"
											class="form-control"
											name="items[<?= $i ?>][uom]"
											value="<?= $item->uom ?>">
									</td>

									<td>
										<input type="number"
											class="form-control"
											name="items[<?= $i ?>][price]"
											step="0.01">
									</td>

									<td>
										<input type="text"
											class="form-control"
											name="items[<?= $i ?>][description]"
											value="<?= $item->description ?>">
									</td>

									<td>
										<input type="text"
											class="form-control"
											name="items[<?= $i ?>][remark]"
											value="<?= $item->remark ?? '' ?>">
									</td>

									<td class="text-center">
										<input type="checkbox"
											class="rfq-item-checkbox"
											name="items[<?= $i ?>][include]"
											value="1"
											checked>
									</td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">
					Cancel
				</button>
				<button type="submit" class="btn btn-primary">
					Save RFQ
				</button>
			</div>

			<?php echo form_close(); ?>
		</div>
	</div>
</div>

<script>
	$(document).ready(function() {
		$('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
			$('.nav-tabs li').removeClass('active');
			$(e.target).parent('li').addClass('active');
		});

		$('.select22').select2({
			width: '100%'
		});

		$('#addButton1').on('click', function() {

			let index = $('#pr-items-table tr').length;
			let rowNo = index + 1;

			$('#pr-items-table').append(`
				<tr>
					<td>${rowNo}</td>

					<td>
						<select name="items[${index}][product_id]"
							class="packing_dropdown form-control select22 product_name"
							id="product_${rowNo}">
							<option value="">Select product</option>
							<?php foreach ($all_products as $product) { ?>
								<option value="<?= $product->product_id ?>">
									<?= $product->product_name ?>
								</option>
							<?php } ?>
						</select>
					</td>

					<td>
						<select name="items[${index}][category_id]"
							class="packing_dropdown form-control select22 category_name"
							id="category_${rowNo}">
							<option value="">Select category</option>
							<?php foreach ($all_categories as $category) { ?>
								<option value="<?= $category->id ?>">
									<?= $category->name ?>
								</option>
							<?php } ?>
						</select>
					</td>

					<td>
						<select name="items[${index}][item_type_id]"
							class="packing_dropdown form-control select22 item_type_name"
							id="item_type_${rowNo}">
							<option value="">Select item type</option>
							<?php foreach ($all_item_types as $type) { ?>
								<option value="<?= $type->id ?>">
									<?= $type->name ?>
								</option>
							<?php } ?>
						</select>
					</td>

					<td>
						<select name="items[${index}][brand_id]"
							class="packing_dropdown form-control select22 brand_name"
							id="brand_${rowNo}">
							<option value="">Select brand</option>
							<?php foreach ($all_brands as $brand) { ?>
								<option value="<?= $brand->id ?>">
									<?= $brand->name ?>
								</option>
							<?php } ?>
						</select>
					</td>

					<td>
						<input type="number"
							id="qty_${rowNo}"
							name="items[${index}][qty]"
							class="form-control">
					</td>

					<td>
						<input type="text"
							id="uom_${rowNo}"
							name="items[${index}][uom]"
							class="form-control">
					</td>

					<td>
						<textarea
							id="description_${rowNo}"
							name="items[${index}][description]"
							class="form-control"></textarea>
					</td>

					<td>
						<input type="text"
							id="remark_${rowNo}"
							name="items[${index}][remark]"
							class="form-control">
					</td>

					<td>
						<button type="button"
							class="btn btn-danger remove-input-field">
							<i class="ti-trash"></i>
						</button>
					</td>
				</tr>
			`);

			// ✅ ONLY init select2 for new row
			let $newRow = $('#pr-items-table tr:last');
			$newRow.find('.select22').select2({
				width: '100%'
			});
		});

		$(document).on('click', '.remove-input-field', function() {
			$(this).parents('tr').remove();
		});

		function getProductDetail(id, number) {

			if (!id) return;

			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/get_product_details/'; ?>" + id,
				success: function(data) {

					let product_data = JSON.parse(data);

					if (!product_data || !product_data.length) {
						toastr.error("Product details not found");
						return;
					}

					let p = product_data[0];

					// TEXT FIELDS
					$("#description_" + number).val(p.description ?? '');
					$("#uom_" + number).val(p.base_uom ?? p.std_uom ?? '');

					// DROPDOWNS
					$("#category_" + number).val(p.category_id).trigger('change');
					$("#item_type_" + number).val(p.product_type_id).trigger('change');
					$("#brand_" + number).val(p.brand_id).trigger('change');
				},
				error: function() {
					toastr.error("Product details not found");
				}
			});
		}


		$(document).on('change', '.product_name', function() {
			let id = $(this).val();

			if (!id) return;

			let rowNo = $(this).attr('id').replace('product_', '');
			getProductDetail(id, rowNo);
		});
	});
	$(document).on('click', '#addRfqBtn', function() {
		$('#rfqModal').modal('show');
	});
	$(document).on('change', '.rfq-item-checkbox', function() {
		const row = $(this).closest('tr');
		row.find('input[type="text"], input[type="number"]').prop('disabled', !this.checked);
	});
</script>
