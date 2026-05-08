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
				<h3 class="box-title"><?php echo $this->lang->line('xin_add_new'); ?>
					RFQ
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
					<?php $attributes = array('name' => 'add_rfq', 'id' => 'xin-form', 'autocomplete' => 'off'); ?>
					<?php $hidden = array('user_id' => $session['user_id']); ?>
					<?php echo form_open_multipart('admin/purchase/add_rfq', $attributes, $hidden); ?>
					<div class="form-body">
						<div class="row">
							<div class="col-md-6">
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
							<div class="col-md-6">
								<div class="form-group">
									<label for="purchase_requistion_id">
										Purchase Requisition
									</label>
									<select name="purchase_requistion_id" id="purchase_requistion_id" class="form-control" data-plugin="select_hrm" data-placeholder="Purchase Requisition">
										<option>Select</option>
										<?php foreach ($purchase_requistion as $pr) { ?>
											<option value="<?php echo $pr->purchase_requistion_id; ?>">
												<?php echo $pr->pr_id; ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="rfq_reference_id">
										RFQ Reference
									</label>
									<select
										name="rfq_reference_id"
										id="rfq_reference_id"
										class="form-control"
										data-plugin="select_hrm"
										data-placeholder="RFQ Reference"
										disabled>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="supplier_id">
										Supplier
									</label><i class="hrsale-asterisk">*</i>
									<select name="supplier_id" id="supplier_id" class="form-control" data-plugin="select_hrm" data-placeholder="Select Supplier">
										<option value="">Select Supplier</option>
										<?php foreach ($all_suppliers as $supplier) { ?>
											<option value="<?php echo $supplier->supplier_id; ?>">
												<?php echo $supplier->supplier_name; ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
							<!-- <input type="hidden" name="supplier_id" id="supplier_id" value=""> -->

							<input type="hidden" name="rfq_id" id="rfq_id" value="">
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
								<div class="form-group">
									<label for="purpose">Purpose of Purchase</label>
									<input type="text" id="purpose" class="form-control" name="purpose" placeholder="Purpose of Purchase">
								</div>
							</div>


							<div class="col-md-6">
								<div class="form-group">
									<label for="s_address">Project Site Address</label>
									<textarea class="form-control" name="s_address" id="s_address"></textarea>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Location</label><i class="hrsale-asterisk">*</i>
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
										<th>Quantity</th>
										<th>UOM</th>
										<th>Price</th>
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

						<div class="form-actions box-footer">
							<button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
								<?php echo $this->lang->line('xin_save'); ?> </button>
						</div>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php } ?>
<div class="box <?php echo $get_animate; ?>">
	<div class="box-header with-border">
		<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
			RFQ
		</h3>
	</div>
	<div class="box-body">

		<div class="box-datatable table-responsive">
			<table class="datatables-demo table table-striped table-bordered" id="xin_table">
				<thead>
					<tr>
						<th><?php echo "Sl No"; ?></th>
						<th><?php echo $this->lang->line('xin_action'); ?></th>
						<th><?php echo "RFQ No"; ?></th>
						<th><?php echo "Project Name"; ?></th>
						<th>Employee</th>
						<th>Purpose of Purchase</th>

						<th><?php echo $this->lang->line('xin_created_date'); ?></th>
						<th><?php echo $this->lang->line('xin_status'); ?></th>
					</tr>
				</thead>
			</table>
		</div>

	</div>
</div>

<script>
	$(document).ready(function() {
		let isEditMode = false;

		$('#add_form').on('change', '#saleorder_id', function() {

			if (isEditMode) return;

			let saleorder_id = $(this).val();
			if (!saleorder_id) return;

			// Reset RFQ items table
			$('#vendor_items_table1').html('');

			// Reset header fields (optional but safe)
			$('#project_id').val('').trigger('change');
			$('#purpose').val('');
			$('#s_address').val('');
			$('input[name="location"]').prop('checked', false);

			$.ajax({
				type: "GET",
				url: base_url + "/pr_by_saleorder/" + saleorder_id,
				dataType: "json",
				success: function(res) {
					$('#project_id').val(res.saleorder.task_projectid).trigger('change');
					$('#s_address').val(res.saleorder.project_s_add);
					$('input[name="location"][value="site"]').prop('checked', true);

					$.each(res.saleorder_items, function(index, item) {

						let row = `
							<tr>
								<td>${index + 1}</td>

								<td>
									<select class="form-control select22 product_name"
										data-placeholder="Select product"
										name="product_id[]"
										id="product_${index + 1}">
										<option value="">Select product</option>
										<?php foreach ($all_products as $p) { ?>
											<option value="<?= $p->product_id ?>">
												<?= $p->product_name ?>
											</option>
										<?php } ?>
									</select>
								</td>

								<td>
									<select class="form-control select22"
										data-placeholder="Select category"
										name="category_id[]"
										id="category_${index + 1}">
										<option value="">Select category</option>
										<?php foreach ($all_categories as $c) { ?>
											<option value="<?= $c->id ?>">
												<?= $c->name ?>
											</option>
										<?php } ?>
									</select>
								</td>

								<td>
									<select class="form-control select22"
										data-placeholder="Select item type"
										name="item_type_id[]"
										id="item_type_${index + 1}">
										<option value="">Select item type</option>
										<?php foreach ($all_item_types as $t) { ?>
											<option value="<?= $t->id ?>">
												<?= $t->name ?>
											</option>
										<?php } ?>
									</select>
								</td>

								<td>
									<select class="form-control select22"
										data-placeholder="Select brand"
										name="brand_id[]"
										id="brand_${index + 1}">
										<option value="">Select brand</option>
										<?php foreach ($all_brands as $b) { ?>
											<option value="<?= $b->id ?>">
												<?= $b->name ?>
											</option>
										<?php } ?>
									</select>
								</td>

								<td>
									<input type="number"
										placeholder="Quantity"
										name="qty[]"
										class="form-control"
										value="${item.quantity}">
								</td>
								<td>
									<input type="text"
										placeholder="Unit of Measure"
										name="uom[]"
										id="uom_${index + 1}"
										class="form-control"
										value="${item.uom ?? ''}">
								</td>
								<td>
									<input type="number"
										placeholder="Price"
										name="price[]"
										class="form-control"
										value="${item.unit_price ?? ''}">
								</td>
								<td>
									<textarea
										name="desc[]"
										placeholder="Description"
										id="description_${index + 1}"
										class="form-control">${item.description ?? item.product_description ?? ''}</textarea>
								</td>

								<td>
									<input type="text"
										placeholder="Remark"
										name="remark[]"
										class="form-control">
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

						// 	.trigger('change');
						$('#vendor_items_table1 tr:last select').val(item.product_id);
					});
				},
				error: function() {
					toastr.error("Sale Order Not Found");
				}
			});
		});

		$('#addButton1').on('click', function() {

			let index = $('#vendor_items_table1 tr').length;
			let rowNo = index + 1;

			$('#vendor_items_table1').append(`
				<tr>
					<td>${rowNo}</td>

					<td>
						<select class="form-control select22 product_name"
							data-placeholder="Select product"
							name="product_id[]"
							id="product_${rowNo}">
							<option value="">Select product</option>
							<?php foreach ($all_products as $p) { ?>
								<option value="<?= $p->product_id ?>">
									<?= $p->product_name ?>
								</option>
							<?php } ?>
						</select>
					</td>

					<td>
						<select class="form-control select22"
							data-placeholder="Select category"
							name="category_id[]"
							id="category_${rowNo}">
							<option value="">Select category</option>
							<?php foreach ($all_categories as $c) { ?>
								<option value="<?= $c->id ?>"><?= $c->name ?></option>
							<?php } ?>
						</select>
					</td>

					<td>
						<select class="form-control select22"
							data-placeholder="Select item type"
							name="item_type_id[]"
							id="item_type_${rowNo}">
							<option value="">Select item type</option>
							<?php foreach ($all_item_types as $t) { ?>
								<option value="<?= $t->id ?>"><?= $t->name ?></option>
							<?php } ?>
						</select>
					</td>

					<td>
						<select class="form-control select22"
							data-placeholder="Select brand"
							name="brand_id[]"
							id="brand_${rowNo}">
							<option value="">Select brand</option>
							<?php foreach ($all_brands as $b) { ?>
								<option value="<?= $b->id ?>"><?= $b->name ?></option>
							<?php } ?>
						</select>
					</td>

					<td><input type="number" class="form-control" placeholder="Quantity" name="qty[]" id="qty_${rowNo}"></td>
					<td><input type="text" class="form-control" placeholder="Unit of Measure" name="uom[]" id="uom_${rowNo}"></td>
					<td><input type="number" class="form-control" placeholder="Price" name="price[]" id="price_${rowNo}"></td>
					<td><textarea class="form-control" placeholder="Description" name="desc[]" id="description_${rowNo}"></textarea></td>
					<td><input type="text" class="form-control" placeholder="Remark" name="remark[]" id="remark_${rowNo}"></td>

					<td>
						<button type="button" class="btn btn-danger remove-input-field">
							<i class="ti-trash"></i>
						</button>
					</td>
				</tr>
			`);

			$('.select22').select2({
				width: '100%'
			});
		});

		$('#purchase_requistion_id').on('change', function() {

			let pr_id = $(this).val();

			// Reset reference dropdown
			$('#rfq_reference_id')
				.prop('disabled', true)
				.html('<option value="">Select RFQ Reference</option>');

			if (pr_id === '') {
				return;
			}

			$.ajax({
				type: "POST",
				url: base_url + "/get_rfq_references",
				data: {
					purchase_requistion_id: pr_id,
					is_ajax: 1
				},
				dataType: "json",
				success: function(response) {

					if (response.error !== '') {
						toastr.error(response.error);
						return;
					}

					if (response.data.length > 0) {
						$.each(response.data, function(index, row) {
							$('#rfq_reference_id').append(
								`<option value="${row.id}">${row.rfq_no}</option>`
							);
						});

						$('#rfq_reference_id').prop('disabled', false);
					} else {
						toastr.warning('No PR reference found');
					}
				},
				error: function() {
					toastr.error('Failed to load PR references');
				}
			});
		});

		$('#rfq_reference_id').on('change', function() {

			if (isEditMode) {
				isEditMode = false;
				return;
			}
			$('#vendor_items_table1').html('');
			let rfq_id = $(this).val();
			if (!rfq_id) return;

			// Clear items table
			$('#vendor_items_table1').html('');

			$.ajax({
				type: "POST",
				url: base_url + "/get_rfq_details",
				data: {
					rfq_id: rfq_id,
					is_ajax: 1
				},
				dataType: "json",
				success: function(response) {
					console.log(response);


					if (response.error !== '') {
						toastr.error(response.error);
						return;
					}

					/* ================= HEADER FILL ================= */
					$('#project_id').val(response.rfq.project_id).trigger('change');
					$('#purpose').val(response.rfq.purpose);
					$('#s_address').val(response.rfq.site_address);
					// $('#supplier_id').val(response.rfq.supplier_id);
					$('#supplier_id').val(response.rfq.supplier_id).trigger('change');
					$('input[name="location"][value="' + response.rfq.location + '"]')
						.prop('checked', true);

					/* ================= PRODUCTS ================= */
					$.each(response.items, function(index, item) {

						let row = `
							<tr>
								<td>${index + 1}</td>

								<!-- PRODUCT -->
								<td>
									<select class="form-control select22 product_name"
										data-placeholder="Select product"
										id="product_${index + 1}"
										name="product_id[]">
										<option value="">Select product</option>
										<?php foreach ($all_products as $product) { ?>
											<option value="<?= $product->product_id ?>"
												${item.product_id == <?= $product->product_id ?> ? 'selected' : ''}>
												<?= $product->product_name ?>
											</option>
										<?php } ?>
									</select>
								</td>

								<!-- CATEGORY -->
								<td>
									<select class="form-control select22"
										data-placeholder="Select category"
										id="category_${index + 1}"
										name="category_id[]">
										<option value="">Select category</option>
										<?php foreach ($all_categories as $cat) { ?>
											<option value="<?= $cat->id ?>"
												${item.category_id == <?= $cat->id ?> ? 'selected' : ''}>
												<?= $cat->name ?>
											</option>
										<?php } ?>
									</select>
								</td>

								<!-- ITEM TYPE -->
								<td>
									<select class="form-control select22"
										data-placeholder="Select item type"
										id="item_type_${index + 1}"
										name="item_type_id[]">
										<option value="">Select item type</option>
										<?php foreach ($all_item_types as $type) { ?>
											<option value="<?= $type->id ?>"
												${item.item_type_id == <?= $type->id ?> ? 'selected' : ''}>
												<?= $type->name ?>
											</option>
										<?php } ?>
									</select>
								</td>

								<!-- BRAND -->
								<td>
									<select class="form-control select22"
										data-placeholder="Select brand"
										id="brand_${index + 1}"
										name="brand_id[]">
										<option value="">Select brand</option>
										<?php foreach ($all_brands as $brand) { ?>
											<option value="<?= $brand->id ?>"
												${item.brand_id == <?= $brand->id ?> ? 'selected' : ''}>
												<?= $brand->name ?>
											</option>
										<?php } ?>
									</select>
								</td>

								<!-- QTY -->
								<td>
									<input type="number"
										placeholder="Quantity"
										id="qty_${index + 1}"
										class="form-control"
										name="qty[]"
										value="${item.qty}">
								</td>
								<!-- UOM -->
								<td>
									<input type="text"
										placeholder="Unit of Measure"
										id="uom_${index + 1}"
										class="form-control"
										name="uom[]"
										value="${item.uom ?? ''}">
								</td>
								<!-- PRICE -->
								<td>
									<input type="number"
										placeholder="Price"
										id="price_${index + 1}"
										class="form-control"
										name="price[]"
										value="${item.price ?? ''}">
								</td>

								

								<!-- DESCRIPTION -->
								<td>
									<textarea class="form-control"
										placeholder="Description"
										id="description_${index + 1}"
										name="desc[]">${item.description ?? ''}</textarea>
								</td>

								<!-- REMARK -->
								<td>
									<input type="text"
										placeholder="Remark"
										id="remark_${index + 1}"
										class="form-control"
										name="remark[]"
										value="${item.remark ?? ''}">
								</td>

								<!-- ACTION -->
								<td>
									<button type="button"
										class="btn btn-danger remove-input-field">
										<i class="ti-trash"></i>
									</button>
								</td>
							</tr>
						`;

						$('#vendor_items_table1').append(row);

						// select product
						$('#vendor_items_table1 tr:last select')
							.val(item.product_id)
							.trigger('change');
					});

				},
				error: function() {
					toastr.error('Failed to load RFQ details');
				}
			});
		});

		$(document).on('click', '.edit-rfq', function() {

			isEditMode = true;
			let rfq_id = $(this).data('id');

			$('#add_form').collapse('show');
			$('#xin-form')[0].reset();
			$('#rfq_id').val(rfq_id);
			$('#vendor_items_table1').html('');

			$.ajax({
				type: "POST",
				url: base_url + "/get_rfq_for_edit",
				data: {
					rfq_id,
					is_ajax: 1
				},
				dataType: "json",
				success: function(response) {

					if (response.error) {
						toastr.error(response.error);
						return;
					}

					/* ========= HEADER ========= */
					$('#saleorder_id').val(response.rfq.saleorder_id).trigger('change');
					$('#project_id').val(response.rfq.project_id).trigger('change');
					$('#purpose').val(response.rfq.purpose);
					$('#s_address').val(response.rfq.site_address);
					$('#supplier_id').val(response.rfq.supplier_id).trigger('change');

					$('input[name="location"][value="' + response.rfq.location + '"]').prop('checked', true);

					$('#rfq_reference_id')
						.prop('disabled', false)
						.val(response.rfq.rfq_reference_id);

					/* ========= ITEMS ========= */
					$('#vendor_items_table1').html('');

					$.each(response.items, function(index, item) {

						let rowNo = index + 1;

						let row = `
							<tr>
								<td>${rowNo}</td>

								<td>
									<select class="form-control select22 product_name"
										id="product_${rowNo}"
										name="product_id[]">
										<option value="">Select product</option>
										<?php foreach ($all_products as $p) { ?>
											<option value="<?= $p->product_id ?>"><?= $p->product_name ?></option>
										<?php } ?>
									</select>
								</td>

								<td>
									<select class="form-control select22"
										id="category_${rowNo}"
										name="category_id[]">
										<option value="">Select category</option>
										<?php foreach ($all_categories as $c) { ?>
											<option value="<?= $c->id ?>"><?= $c->name ?></option>
										<?php } ?>
									</select>
								</td>

								<td>
									<select class="form-control select22"
										id="item_type_${rowNo}"
										name="item_type_id[]">
										<option value="">Select item type</option>
										<?php foreach ($all_item_types as $t) { ?>
											<option value="<?= $t->id ?>"><?= $t->name ?></option>
										<?php } ?>
									</select>
								</td>

								<td>
									<select class="form-control select22"
										id="brand_${rowNo}"
										name="brand_id[]">
										<option value="">Select brand</option>
										<?php foreach ($all_brands as $b) { ?>
											<option value="<?= $b->id ?>"><?= $b->name ?></option>
										<?php } ?>
									</select>
								</td>

								<td><input type="number" class="form-control" name="qty[]" value="${item.qty}"></td>
								<td><input type="text" class="form-control" name="uom[]" value="${item.uom}"></td>
								<td><input type="number" class="form-control" name="price[]" value="${item.price}"></td>
								<td><textarea class="form-control" name="desc[]">${item.description}</textarea></td>
								<td><input type="text" class="form-control" name="remark[]" value="${item.remark}"></td>

								<td>
									<button type="button" class="btn btn-danger remove-input-field">
										<i class="ti-trash"></i>
									</button>
								</td>
							</tr>`;

						$('#vendor_items_table1').append(row);
					});

					/* ========= INIT SELECT2 ========= */
					$('.select22').select2({
						width: '100%'
					});

					/* ========= SET VALUES AFTER INIT ========= */
					$.each(response.items, function(index, item) {
						let rowNo = index + 1;

						$('#product_' + rowNo).val(item.product_id).trigger('change');
						$('#category_' + rowNo).val(item.category_id).trigger('change');
						$('#item_type_' + rowNo).val(item.item_type_id).trigger('change');
						$('#brand_' + rowNo).val(item.brand_id).trigger('change');
					});

					isEditMode = false;
				}
			});
		});

	});

	function getProductDetail(id, rowNo) {
		if (!id || !rowNo) return;

		$.ajax({
			type: "POST",
			url: base_url + "/get_product_details/" + id,
			dataType: "json",
			success: function(data) {

				if (!data || !data.length) return;

				let p = data[0];

				$('#description_' + rowNo).val(p.description || '');
				$('#uom_' + rowNo).val(p.base_uom || p.std_uom || '');

				$('#category_' + rowNo).val(p.category_id).trigger('change');
				$('#item_type_' + rowNo).val(p.product_type_id).trigger('change');
				$('#brand_' + rowNo).val(p.brand_id).trigger('change');
			}
		});
	}

	$(document).on('change', '.product_name', function() {
		let id = $(this).val();
		let rowNo = $(this).attr('id').replace('product_', '');
		getProductDetail(id, rowNo);
	});

	$(document).on('click', '.remove-input-field', function() {
		$(this).parents('tr').remove();
	});
</script>
