<style>
	#vendor_items_table1 th,
	#vendor_items_table1 td {
		vertical-align: middle;
		white-space: nowrap;
	}

	#vendor_items_table1 td:nth-child(2) {
		min-width: 220px;
	}

	/* Product */
	#vendor_items_table1 td:nth-child(3) {
		min-width: 180px;
	}

	/* Category */
	#vendor_items_table1 td:nth-child(4) {
		min-width: 180px;
	}

	/* Item Type */
	#vendor_items_table1 td:nth-child(5) {
		min-width: 160px;
	}

	/* Brand */
	#vendor_items_table1 td:nth-child(6) {
		min-width: 120px;
	}

	/* Qty */
	#vendor_items_table1 td:nth-child(7) {
		min-width: 120px;
	}

	/* Price */
	#vendor_items_table1 td:nth-child(8) {
		min-width: 120px;
	}

	/* UOM */
	#vendor_items_table1 td:nth-child(9) {
		min-width: 100px;
	}

	/* GST */
	#vendor_items_table1 td:nth-child(10) {
		min-width: 260px;
	}

	/* Description */
	#vendor_items_table1 td:nth-child(11) {
		min-width: 200px;
	}

	/* Remark */
	#vendor_items_table1 td:nth-child(12) {
		min-width: 140px;
	}

	/* GT */
	#vendor_items_table1 td:nth-child(13) {
		min-width: 80px;
	}

	/* Action */


	/* Action */
	#add_form {
		height: 100% !important;
	}
</style>
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>
<?php if (in_array('2902', $role_resources_ids) || true) { ?>

	<div class="box mb-4 <?php echo $get_animate; ?>">
		<div id="accordion">
			<div class="box-header with-border">
				<h3 class="box-title">
					<?php echo $this->lang->line('xin_add_new'); ?>
					<?php echo $this->lang->line('xin_purchase_order'); ?>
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
			<div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion">
				<div class="box-body">
					<?php $attributes = array('name' => 'purchase_order', 'id' => 'xin-form', 'autocomplete' => 'off'); ?>
					<?php $hidden = array('user_id' => $session['user_id']); ?>
					<?php echo form_open_multipart('admin/purchase/p_order_add', $attributes, $hidden); ?>
					<div class="form-body">
						<div id="add_new">
							<input type="hidden" name="type" value="new">
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label for="rfq_id">RFQ</label>
										<select class="form-control" id="rfq_id" name="rfq_id" class="form-control" data-plugin="select_hrm" data-placeholder="Select RFQ">
											<option>Select</option>
											<?php foreach ($all_rfq as $rfq) { ?>
												<option value="<?php echo $rfq->id ?>"><?php echo $rfq->rfq_no; ?></option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="project_id">Project Name</label>
										<select class="form-control" id="project_id" name="project_id" class="form-control" data-plugin="select_hrm" data-placeholder="Select Project">
											<option>Select</option>
											<?php foreach ($all_projects as $project) { ?>
												<option value="<?php echo $project->project_id ?>"><?php echo $project->project_title ?></option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="supplier_id">Supplier Name</label> <i class="hrms-asterisk">*</i>
										<select class="form-control" id="supplier_id" name="supplier_id" class="form-control" data-plugin="select_hrm" data-placeholder="Select Supplier">
											<option>Select</option>
											<?php foreach ($all_suppliers as $suppliers) { ?>
												<option value="<?php echo $suppliers->supplier_id ?>"><?php echo $suppliers->supplier_name ?></option>
											<?php } ?>
										</select>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label for="discount">Discount</label>
										<input type="text" class="form-control" id="discount" name="discount">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="terms23">Payment Term</label>
										<select class="form-control" name="terms23" id="terms23">
											<option value="">Select</option>
											<?php $term = $this->db->get('xin_payment_term')->result();
											foreach ($term as $terms) { ?>
												<option value="<?php echo $terms->payment_term ?>"><?php echo $terms->payment_term ?></option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="s_add">Project Site Address</label>
										<textarea class="form-control" rows="5" cols="80" name="s_add" id="s_add"></textarea>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label for="condition">Term Condition</label>
										<select class="form-control" name="condition" id="condition">
											<option value="">Select</option>
											<?php foreach ($term_condition as $condition) { ?>
												<option value="<?php echo $condition->term_id ?>"><?php echo $condition->term_title ?></option>
											<?php } ?>
										</select>

									</div>
								</div>
								<div class="col-md-6">
									<label for="subject">Subject</label><i class="hrms-asterisk">*</i>
									<div class="form-group">
										<input type="text" name="subject" id="subject" class="form-control" placeholder="Subject" required>
									</div>
								</div>


							</div>
						</div>
						<div class="p-20">
							<div class="table-responsive my-3 purchaseTable">
								<table class="table">
									<thead>
										<tr>
											<th>Sl</th>
											<th>Product</th>
											<th>Category</th>
											<th>Item Type</th>
											<th>Brand</th>
											<th>Quantity</th>
											<th>Price</th>
											<th>UOM</th>
											<th>GST</th>
											<th>Description</th>
											<th>Remark</th>
											<th>Grand Total</th>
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
					<div class="col-md-12">
						<label for="cterms">Commercial Terms </label>
						<div class="form-group">
							<textarea id="bill_notes" name="cterms" class="tinymce-textarea"><?= isset($cterms) ? $cterms : '' ?></textarea>
						</div>
					</div>
					<div class="col-md-12">
						<label for="bill_notes">Brief of Company</label>
						<div class="form-group">
							<textarea id="bill_notes" name="bill_notes" class="tinymce-textarea"><?= isset($bill_notes) ? $bill_notes : '' ?></textarea>
						</div>
					</div>

					<div class="col-md-12">
						<label for="bill_notes_Scope">Company Scope</label>
						<div class="form-group">
							<textarea id="bill_notes_Scope" name="scope" class="tinymce-textarea"><?= isset($scope) ? $scope : '' ?></textarea>
						</div>
					</div>

					<div class="col-md-12">
						<label for="bill_terms">Terms & Conditions</label>
						<div class="form-group">
							<textarea id="bill_terms" name="bill_terms" class="tinymce-textarea">
								<?= isset($bill_terms) ? $bill_terms : $this->config->item('settings_estimates_default_terms_conditions') ?>
        					</textarea>
						</div>
					</div>

					<div class="col-md-12">
						<label for="para_container">
							Para
							<button type="button" id="add_para_btn" class="btn btn-sm btn-primary ml-3">Add Para</button>
						</label>
						<div class="form-group">
							<div id="para_container"><?= isset($para_merged) ? $para_merged : '' ?></div>
							<input type="hidden" id="para_merged" name="para_merged" value="<?= isset($para_merged) ? $para_merged : '' ?>">
						</div>
					</div>

					<div class="form-actions box-footer" id="sub_btn">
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
		<h3 class="box-title">
			<?php echo $this->lang->line('xin_list_all'); ?>
			<?php echo $this->lang->line('xin_purchase_order'); ?>
		</h3>
	</div>
	<div class="box-body">
		<div class="box-datatable table-responsive">
			<table class="datatables-demo table table-striped table-bordered" id="xin_table">
				<thead>
					<tr>
						<th><?php echo "Sl No."; ?></th>
						<th><?php echo $this->lang->line('xin_action'); ?></th>
						<th>Purchase Order No</th>
						<th>Extracted Order From</th>
						<th>Project Name</th>
						<th>Created By</th>
						<th>Status</th>
						<th>Created Date</th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>

<script>
// 	$(document).ready(function() {
// 		$('.select22').select2({
// 			width: '100%'
// 		});
		
// 		$('#rfq_id').on('change', function() {

// 			let rfq_id = $(this).val();

// 			if (!rfq_id || rfq_id === 'Select') return;

// 			$('#vendor_items_table1').html('');

// 			$.ajax({
// 				type: "POST",
// 				url: "<?= base_url('admin/purchase/get_rfq_po_details') ?>",
// 				data: {
// 					rfq_id: rfq_id,
// 					is_ajax: 1
// 				},
// 				dataType: "json",
// 				success: function(res) {

// 					if (res.error !== '') {
// 						toastr.error(res.error);
// 						return;
// 					}
// 					$('#customer').val(res.rfq.created_by).trigger('change');
// 					$('#project_id').val(res.rfq.project_id).trigger('change');
// 					$('#supplier_id').val(res.rfq.supplier_id).trigger('change');
// 					$('#s_add').val(res.rfq.site_address);
// // console.log(res.items);

					
// $.each(res.items, function(index, item) {
//     let gt = parseFloat(item.qty) * parseFloat(item.price);
//     let itemNo = index + 1;

//     let row = `
//         <tr>
//             <!-- SL -->
//             <td>${itemNo}</td>

//             <!-- PRODUCT -->
//             <td>
//                 <select class="form-control select22" name="product_id[]" id="product_${itemNo}">
                    
//                     <?php foreach ($all_products as $p) { ?>
//                         <option value="<?= $p->product_id ?>" ${item.product_id == <?= $p->product_id ?> ? 'selected' : ''}><?= $p->product_name ?></option>
//                     <?php } ?>
//                 </select>
//             </td>

//             <!-- CATEGORY -->
//             <td>
//                 <select class="form-control select22" name="category_id[]" id="category_${itemNo}">
                   
//                     <?php foreach ($all_categories as $c) { ?>
//                         <option value="<?= $c->id ?>" ${item.category_id == <?= $c->id ?> ? 'selected' : ''}><?= $c->name ?></option>
//                     <?php } ?>
//                 </select>
//             </td>

//             <!-- ITEM TYPE -->
//             <td>
//                 <select class="form-control select22" name="item_type_id[]" id="item_type_${itemNo}">
                   
//                     <?php foreach ($all_item_types as $t) { ?>
//                         <option value="<?= $t->id ?>" ${item.item_type_id == <?= $t->id ?> ? 'selected' : ''}><?= $t->name ?></option>
//                     <?php } ?>
//                 </select>
//             </td>

//             <!-- BRAND -->
            
// 			<td>
// 									<select class="form-control select22"
// 										data-placeholder="Select Brand"
// 										name="brand_id[]"
// 										id="brand_${item.brand_id}">
										
// 										<?php foreach ($all_brands as $b) { ?>
// 											<option value="<?= $b->id ?>" ${item.brand_id == <?= $b->id ?> ? 'selected' : ''}><?= $b->name ?></option>
// 										<?php } ?>
// 									</select>
// 								</td>



//             <!-- QTY -->
//             <td><input type="number" class="form-control" name="qty[]" value="${item.qty}" id="qty_${itemNo}" oninput="getTotal(this.value, ${itemNo})"></td>

//             <!-- PRICE -->
//             <td><input type="number" class="form-control" name="price[]" value="${item.price}" id="price_${itemNo}" oninput="getTotal(this.value, ${itemNo})"></td>

//             <!-- UOM -->
//             <td><input type="text" class="form-control" name="uom[]" value="${item.uom}" id="uom_${itemNo}"></td>

//             <!-- GST -->
//             <td>
//                 <select class="form-control select22" name="gst[]" id="gst_${itemNo}">
//                     <option value="" selected disabled>select</option>
//                     <?php foreach ($get_gst as $gst) { ?>
//                         <option value="<?= $gst->gst ?>"><?= $gst->gst ?> %</option>
//                     <?php } ?>
//                 </select>
//             </td>

//             <!-- DESCRIPTION -->
//             <td><textarea class="form-control" name="desc[]" id="desc_${itemNo}">${item.description}</textarea></td>

//             <!-- REMARK -->
//             <td><input type="text" class="form-control" name="remark[]" id="remark_${itemNo}" value="${item.remark}"></td>

//             <!-- GRAND TOTAL -->
//             <td><input type="text" class="form-control" name="gt[]" id="gt_${itemNo}" value="${gt.toFixed(2)}" readonly></td>

//             <!-- ACTION -->
//             <td>
//                 <button type="button" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
//             </td>
//         </tr>
//     `;

//     $('#vendor_items_table1').append(row);

//     // Re-init select2 for dynamically added selects
//     $('.select22').select2({ width: '100%' });
// }); 					

// 				},
// 				error: function() {
// 					toastr.error('Failed to load RFQ details');
// 				}
// 			});
// 		});

// 		$(document).on('click', '#addButton1', function() {

// 			let number = $('#vendor_items_table1 tr').length;
// 			let item = number + 1;
// 			$('#vendor_items_table1').append(`
// 				<tr>
// 					<!-- SL -->
					
// 					<td>${item}</td>

// 					<!-- PRODUCT -->
// 					<td>
// 						<select class="form-control select22"
// 							data-placeholder="Select Product"
// 							name="product_id[]"
// 							id="product_${item}">
// 							<option value="">Select Product</option>
// 							<?php foreach ($all_products as $p) { ?>
// 								<option value="<?= $p->product_id ?>">
// 									<?= $p->product_name ?>
// 								</option>
// 							<?php } ?>
// 						</select>
// 					</td>

// 					<!-- CATEGORY -->
// 					<td>
// 						<select class="form-control select22"
// 							data-placeholder="Select Category"
// 							name="category_id[]"
// 							id="category_${item}">
// 							<option value="">Select</option>
// 							<?php foreach ($all_categories as $c) { ?>
// 								<option value="<?= $c->id ?>"><?= $c->name ?></option>
// 							<?php } ?>
// 						</select>
// 					</td>

// 					<!-- ITEM TYPE -->
// 					<td>
// 						<select class="form-control select22"
// 							data-placeholder="Select Item Type"
// 							name="item_type_id[]"
// 							id="item_type_${item}">
// 							<option value="">Select</option>
// 							<?php foreach ($all_item_types as $t) { ?>
// 								<option value="<?= $t->id ?>"><?= $t->name ?></option>
// 							<?php } ?>
// 						</select>
// 					</td>

// 					<!-- BRAND -->
// 					<td>
// 						<select class="form-control select22"
// 							data-placeholder="Select Brand"
// 							name="brand_id[]"
// 							id="brand_${item}">
// 							<option value="">Select</option>
// 							<?php foreach ($all_brands as $b) { ?>
// 								<option value="<?= $b->id ?>"><?= $b->name ?></option>
// 							<?php } ?>
// 						</select>
// 					</td>

// 					<!-- QTY -->
// 					<td>
// 						<input type="number"
// 							placeholder="Quantity"
// 							class="form-control"
// 							name="qty[]"
// 							id="qty_${item}"
// 							oninput="getTotal(null, ${item})">
// 					</td>

// 					<!-- PRICE -->
// 					<td>
// 						<input type="number"
// 							placeholder="Price"
// 							class="form-control"
// 							name="price[]"
// 							id="price_${item}"
// 							oninput="getTotal(null, ${item})">
// 					</td>

// 					<!-- UOM -->
// 					<td>
// 						<input type="text"
// 							placeholder="UOM"
// 							class="form-control"
// 							name="uom[]"
// 							id="uom_${item}">
// 					</td>

// 					<!-- GST -->
// 					<td>
// 						<select class="form-control select22"
// 							data-placeholder="Select GST"
// 							name="gst[]"
// 							id="gst_${item}">
// 							<option value="" selected disabled>select</option>
// 							<?php foreach ($get_gst as $gst) { ?>
// 								<option value="<?= $gst->gst ?>">
// 									<?= $gst->gst ?> %
// 								</option>
// 							<?php } ?>
// 						</select>
// 					</td>

// 					<!-- DESCRIPTION -->
// 					<td>
// 						<textarea class="form-control"
// 							placeholder="Description"
// 							name="desc[]"
// 							id="desc_${item}"></textarea>
// 					</td>

// 					<!-- REMARK -->
// 					<td>
// 						<input type="text"
// 							placeholder="Remark"
// 							class="form-control"
// 							name="remark[]"
// 							id="remark_${item}">
// 					</td>

// 					<!-- GRAND TOTAL -->
// 					<td>
// 						<input type="text"
// 							placeholder="Grand Total"
// 							class="form-control"
// 							name="gt[]"
// 							id="gt_${item}"
// 							readonly>
// 					</td>

// 					<!-- ACTION -->
// 					<td>
// 						<button type="button"
// 							class="btn btn-danger remove-input-field">
// 							<i class="ti-trash"></i>
// 						</button>
// 					</td>
// 				</tr>
// 			`);

// 			// Re-init select2 for new elements
// 			$('.select22').select2({
// 				width: '100%'
// 			});
// 		});

// 		function getTotal(value, number) {

// 			let qty = parseFloat($('#qty_' + number).val()) || 0;
// 			let price = parseFloat($('#price_' + number).val()) || 0;
// 			let gstPer = parseFloat($('#gst_' + number).val()) || 0;

// 			let amount = qty * price;

// 			let gstAmount = (amount * gstPer) / 100;

// 			let grandTotal = amount + gstAmount;

// 			$('#gt_' + number).val(grandTotal.toFixed(2));
// 		}

// 		/* Auto calculate on price / qty change */
// 		$(document).on('input', '[id^="price_"], [id^="qty_"]', function() {
// 			let number = $(this).attr('id').split('_')[1];
// 			getTotal(null, number);
// 		});

// 		/* Auto calculate on GST change */
// 		$(document).on('change', '[id^="gst_"]', function() {
// 			let number = $(this).attr('id').split('_')[1];
// 			getTotal(null, number);
// 		});

// 		$(document).on('click', '.remove-input-field', function() {
// 			$(this).parents('tr').remove();
// 		});
// 	});
</script>
<script>
	$(document).ready(function() {
		$('.select22').select2({
			width: '100%'
		});

		$('#rfq_id').on('change', function() {

			let rfq_id = $(this).val();

			if (!rfq_id || rfq_id === 'Select') return;

			$('#vendor_items_table1').html('');

			$.ajax({
				type: "POST",
				url: "<?= base_url('admin/purchase/get_rfq_po_details') ?>",
				data: {
					rfq_id: rfq_id,
					is_ajax: 1
				},
				dataType: "json",
				success: function(res) {

					if (res.error !== '') {
						toastr.error(res.error);
						return;
					}
					$('#customer').val(res.rfq.created_by).trigger('change');
					$('#project_id').val(res.rfq.project_id).trigger('change');
					$('#supplier_id').val(res.rfq.supplier_id).trigger('change');
					$('#s_add').val(res.rfq.site_address);
					// console.log(res.items);


					$.each(res.items, function(index, item) {
						let gt = parseFloat(item.qty) * parseFloat(item.price);
						let itemNo = index + 1;

						let row = `
        <tr>
            <!-- SL -->
            <td>${itemNo}</td>

            <!-- PRODUCT -->
            <td>
                <select class="form-control select22" name="product_id[]" id="product_${itemNo}">
                    
                    <?php foreach ($all_products as $p) { ?>
                        <option value="<?= $p->product_id ?>" ${item.product_id == <?= $p->product_id ?> ? 'selected' : ''}><?= $p->product_name ?></option>
                    <?php } ?>
                </select>
            </td>

            <!-- CATEGORY -->
            <td>
                <select class="form-control select22" name="category_id[]" id="category_${itemNo}">
                   
                    <?php foreach ($all_categories as $c) { ?>
                        <option value="<?= $c->id ?>" ${item.category_id == <?= $c->id ?> ? 'selected' : ''}><?= $c->name ?></option>
                    <?php } ?>
                </select>
            </td>

            <!-- ITEM TYPE -->
            <td>
                <select class="form-control select22" name="item_type_id[]" id="item_type_${itemNo}">
                   
                    <?php foreach ($all_item_types as $t) { ?>
                        <option value="<?= $t->id ?>" ${item.item_type_id == <?= $t->id ?> ? 'selected' : ''}><?= $t->name ?></option>
                    <?php } ?>
                </select>
            </td>

            <!-- BRAND -->
            
			<td>
									<select class="form-control select22"
										data-placeholder="Select Brand"
										name="brand_id[]"
										id="brand_${item.brand_id}">
										
										<?php foreach ($all_brands as $b) { ?>
											<option value="<?= $b->id ?>" ${item.brand_id == <?= $b->id ?> ? 'selected' : ''}><?= $b->name ?></option>
										<?php } ?>
									</select>
								</td>



            <!-- QTY -->
            <td><input type="number" class="form-control" name="qty[]" value="${item.qty}" id="qty_${itemNo}" oninput="getTotal(this.value, ${itemNo})"></td>

            <!-- PRICE -->
            <td><input type="number" class="form-control" name="price[]" value="${item.price}" id="price_${itemNo}" oninput="getTotal(this.value, ${itemNo})"></td>

            <!-- UOM -->
            <td><input type="text" class="form-control" name="uom[]" value="${item.uom}" id="uom_${itemNo}"></td>

            <!-- GST -->
            <td>
                <select class="form-control select22" name="gst[]" id="gst_${itemNo}">
                    <option value="" selected disabled>select</option>
                    <?php foreach ($get_gst as $gst) { ?>
                        <option value="<?= $gst->gst ?>"><?= $gst->gst ?> %</option>
                    <?php } ?>
                </select>
            </td>

            <!-- DESCRIPTION -->
            <td><textarea class="form-control" name="desc[]" id="desc_${itemNo}">${item.description}</textarea></td>

            <!-- REMARK -->
            <td><input type="text" class="form-control" name="remark[]" id="remark_${itemNo}" value="${item.remark}"></td>

            <!-- GRAND TOTAL -->
            <td><input type="text" class="form-control" name="gt[]" id="gt_${itemNo}" value="${gt.toFixed(2)}" readonly></td>

            <!-- ACTION -->
            <td>
                <button type="button" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
            </td>
        </tr>
    `;

						$('#vendor_items_table1').append(row);

						// Re-init select2 for dynamically added selects
						$('.select22').select2({
							width: '100%'
						});
					});

				},
				error: function() {
					toastr.error('Failed to load RFQ details');
				}
			});
		});

		$(document).on('click', '#addButton1', function() {

			let number = $('#vendor_items_table1 tr').length;
			let item = number + 1;
			$('#vendor_items_table1').append(`
				<tr>
					<!-- SL -->
					
					<td>${item}</td>

					<!-- PRODUCT -->
					<td>
						<select class="form-control select22"
							data-placeholder="Select Product"
							name="product_id[]"
							id="product_${item}">
							<option value="">Select Product</option>
							<?php foreach ($all_products as $p) { ?>
								<option value="<?= $p->product_id ?>">
									<?= $p->product_name ?>
								</option>
							<?php } ?>
						</select>
					</td>

					<!-- CATEGORY -->
					<td>
						<select class="form-control select22"
							data-placeholder="Select Category"
							name="category_id[]"
							id="category_${item}">
							<option value="">Select</option>
							<?php foreach ($all_categories as $c) { ?>
								<option value="<?= $c->id ?>"><?= $c->name ?></option>
							<?php } ?>
						</select>
					</td>

					<!-- ITEM TYPE -->
					<td>
						<select class="form-control select22"
							data-placeholder="Select Item Type"
							name="item_type_id[]"
							id="item_type_${item}">
							<option value="">Select</option>
							<?php foreach ($all_item_types as $t) { ?>
								<option value="<?= $t->id ?>"><?= $t->name ?></option>
							<?php } ?>
						</select>
					</td>

					<!-- BRAND -->
					<td>
						<select class="form-control select22"
							data-placeholder="Select Brand"
							name="brand_id[]"
							id="brand_${item}">
							<option value="">Select</option>
							<?php foreach ($all_brands as $b) { ?>
								<option value="<?= $b->id ?>"><?= $b->name ?></option>
							<?php } ?>
						</select>
					</td>

					<!-- QTY -->
					<td>
						<input type="number"
							placeholder="Quantity"
							class="form-control"
							name="qty[]"
							id="qty_${item}"
							oninput="getTotal(null, ${item})">
					</td>

					<!-- PRICE -->
					<td>
						<input type="number"
							placeholder="Price"
							class="form-control"
							name="price[]"
							id="price_${item}"
							oninput="getTotal(null, ${item})">
					</td>

					<!-- UOM -->
					<td>
						<input type="text"
							placeholder="UOM"
							class="form-control"
							name="uom[]"
							id="uom_${item}">
					</td>

					<!-- GST -->
					<td>
						<select class="form-control select22"
							data-placeholder="Select GST"
							name="gst[]"
							id="gst_${item}">
							<option value="" selected disabled>select</option>
							<?php foreach ($get_gst as $gst) { ?>
								<option value="<?= $gst->gst ?>">
									<?= $gst->gst ?> %
								</option>
							<?php } ?>
						</select>
					</td>

					<!-- DESCRIPTION -->
					<td>
						<textarea class="form-control"
							placeholder="Description"
							name="desc[]"
							id="desc_${item}"></textarea>
					</td>

					<!-- REMARK -->
					<td>
						<input type="text"
							placeholder="Remark"
							class="form-control"
							name="remark[]"
							id="remark_${item}">
					</td>

					<!-- GRAND TOTAL -->
					<td>
						<input type="text"
							placeholder="Grand Total"
							class="form-control"
							name="gt[]"
							id="gt_${item}"
							readonly>
					</td>

					<!-- ACTION -->
					<td>
						<button type="button"
							class="btn btn-danger remove-input-field">
							<i class="ti-trash"></i>
						</button>
					</td>
				</tr>
			`);

			// Re-init select2 for new elements
			$('.select22').select2({
				width: '100%'
			});
		});

		function getTotal(value, number) {

			let qty = parseFloat($('#qty_' + number).val()) || 0;
			let price = parseFloat($('#price_' + number).val()) || 0;
			let gstPer = parseFloat($('#gst_' + number).val()) || 0;

			let amount = qty * price;

			let gstAmount = (amount * gstPer) / 100;

			let grandTotal = amount + gstAmount;

			$('#gt_' + number).val(grandTotal.toFixed(2));
		}

		/* Auto calculate on price / qty change */
		$(document).on('input', '[id^="price_"], [id^="qty_"]', function() {
			let number = $(this).attr('id').split('_')[1];
			getTotal(null, number);
		});

		/* Auto calculate on GST change */
		$(document).on('change', '[id^="gst_"]', function() {
			let number = $(this).attr('id').split('_')[1];
			getTotal(null, number);
		});

		$(document).on('click', '.remove-input-field', function() {
			$(this).parents('tr').remove();
		});
	});
</script>
<script>
	/*
		function getProductQtn2(id, number) {
			var supplier_id = $('#supplier_id').val();
			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/get_product_qtn/'; ?>" + supplier_id + "/" + id,
				data: JSON,
				success: function(data) {
					var product_data = jQuery.parseJSON(data);
					$('#desc_' + number).val(product_data[0].supplier_item_description);
					$("#price_" + number).val(product_data[0].supplier_item_price);
				},
				error: function() {
					toastr.error("Price Not Found");
				}
			});
		}
		function getProductbySup(supid, num) {
			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/get_sup_product/'; ?>" + supid,
				data: {
					supplier_id: supid
				},
				success: function(data) {
					var product_data = jQuery.parseJSON(data);
					var targetSelect = $("#product_" + num);

					targetSelect.empty();

					for (var i = 0; i < product_data.length; i++) {
						targetSelect.append(`<option value="${product_data[i].product_id}">${product_data[i].product_name}</option>`);
					}
				},
				error: function() {
					toastr.error("Supplier Not Found");
				}
			});
		}
		function getProductQtn(id, number) {
			var iid2 = $('#u_item_' + number).val();
			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/get_product_qtn/'; ?>" + id + "/" + iid2,
				data: JSON,
				success: function(data) {
					var product_data = jQuery.parseJSON(data);

					$("#u_price_" + number).val(product_data[0].supplier_item_price);
				},
				error: function() {
					toastr.error("Price Not Found");
				}
			});
		}

		function getProductDetail(id, number) {
			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/get_product_detail/'; ?>" + id,
				data: JSON,
				success: function(data) {
					var product_data = jQuery.parseJSON(data);
					var targetSelect = $("#u_supplier_" + number);
					$('#u_description_' + number).val(product_data[0].description);
					targetSelect.empty();
					for (var i = 0; i < product_data.length; i++) {
						targetSelect.append('<option value="' + product_data[i].supplier_id + '">' + product_data[i].supplier_name + '</option>');
					}
				},
				error: function() {
					toastr.error("Supplier Not Found");
				}
			});
		}

		function getDetails() {
			var pr_id = $('#pr_id').val();
			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/getPRDetails/'; ?>" + pr_id,
				data: JSON,
				success: function(data) {
					var product_data = jQuery.parseJSON(data);
					$("#p_name").text(product_data.pr_detail[0].project_title);
					$("#e_name").text(product_data.pr_detail[0].first_name + " " + product_data.pr_detail[0].last_name);
					$("#pr_no").text(product_data.pr_detail[0].porder_id);
					$("#status").text(product_data.pr_detail[0].status);

					let abc = product_data.con_pr_data.map((r, index) => {
						var confItemId = `${r.conf_item_id}`;
						return (`
								<tr>
									<td>${index+1}</td>
									<td>
										<select class="packing_dropdown form-control" name="u_item[]" id="u_item_${index}" onclick="getProductDetail(this.value,'${index}');">
											<option value="">Select product</option>
											${
												product_data.all_products.map((product) => 
													`<option value="${product.product_id}" ${product.product_id == confItemId ? 'selected' : ''}>${product.product_name}</option>`
												).join('')
											}
										</select>
									</td>
									<td>
										<select class="packing_dropdown form-control select22" name="u_supplier[]" id="u_supplier_${index}" onclick="getProductQtn(this.value,'${index}')">                    
										</select>                              
									</td>
									<td>
										<input type="text" name="u_price[]" id="u_price_${index}" value="${r.conf_price}" class="form-control">
									</td>
									<td>
										<textarea class="form-control" name="u_description[]" id="u_description_${index}">${r.conf_desc}</textarea>
									</td>
									<td>
										<input class="form-control" type="text" value="${r.conf_qty}" name="u_qty[]" id="u_qty_${index}">
									</td>
									<td>
										<input class="form-control" type="text" value="${r.conf_remark}" name="u_remark[]" id="u_remark_${index}">
									</td>
								</tr>
							`);

					});
					$('#conf_pr_data').html(abc.join(''));
				},
				error: function() {
					toastr.error("Price Not Found");
				}
			});
		}

		function getPrdDet(id, number) {
			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/get_product_details/'; ?>" + id,
				data: JSON,
				success: function(data) {
					var product_data = jQuery.parseJSON(data);
					$("#description" + number).text(product_data[0].description);
				},
				error: function() {
					toastr.error("Description Not Found");
				}
			});
		}
		$(document).on('click', '#addButton2', function() {
			var number = $('.AddItem2 tr').length;
			var item = number + 1;
			$('.AddItem2').append(`
				<tr>
					<td style="min-width:130px">
						<label>${item}</label>
					</td>
					<td>
						<select class="form-control" name="u_item[]" id="u_item_${item}" data-plugin="select_hrm" data-placeholder="Select Product" onclick="getProductDetail(this.value, ${item})">
							<?php foreach ($all_products as $product) { ?>
								<option value="<?php echo $product->product_id ?>"><?php echo $product->product_name ?></option>
							<?php } ?>
						</select>
					</td>
					<td>
						<select class="form-control"  name="u_supplier[]" id="u_supplier_${item}" data-plugin="select_hrm" data-placeholder="Select Supplier" onclick="getProductQtn(this.value,'${item}')">                    
						</select>                              
					</td>
					<td>
						<input type="text" name="u_price[]" id="u_price_${item}"  class="form-control">
					</td>
					<td>
						<textarea class="form-control" name="u_description[]" id="u_description_${item}"></textarea>
					</td>
					<td>
						<input class="form-control" type="text" name="u_qty[]" id="u_qty_${item}">
					</td>
					<td>
						<input class="form-control" type="text" name="u_remark[]" id="u_remark_${item}">
					</td>
					<td>
						<button type="button" name="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
					</td>
				</tr>
			`);
		});

		function getAddType() {
			var val = $('#type').val();
			// console.log(val);
			if (val == "pr") {
				$('#pr_div').show();
				$('#add_new').hide();
				$('#sub_btn').show();

			}

			if (val == "new") {
				$('#add_new').show();
				$('#pr_div').hide();
				$('#sub_btn').show();

			}
		}

		function getProductQtn2(id, number) {
			var supplier_id = $('#sup').val();
			console.log(supplier_id);

			$.ajax({
				type: "POST",
				url: "<?php //echo base_url() . 'admin/purchase/get_product_qtn/'; 
						?>" + supplier_id + "/" + id,
				data: JSON,
				success: function(data) {
					var product_data = jQuery.parseJSON(data);
					console.log(data);
					$("#u_price_" + number).val(product_data[0].supplier_item_price);
				},
				error: function() {
					toastr.error("Price Not Found");
				}
			});
		}

		function getProductbySup(supid) {

			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/get_sup_product/'; ?>" + supid,
				data: {
					supplier_id: supid
				}, // Include selected supplier ID in the request
				success: function(data) {
					var product_data = jQuery.parseJSON(data);
					console.log(data);
					var targetSelect = $(".pdrct");

					// Clear existing options
					targetSelect.empty();

					// Populate options based on the result
					for (var i = 0; i < product_data.length; i++) {
						targetSelect.append('<option value="' + product_data[i].product_id + '">' + product_data[i].product_name + '</option>');
					}
				},
				error: function() {
					toastr.error("Supplier Not Found");
				}
			});
		}

		function getProductDetail(id, number) {
			// var id=$("#u_item_"+number+" option:selected").val();
			$.ajax({
				type: "POST",
				url: "<?php //echo base_url().'admin/purchase/get_product_detail/';
						?>" + id,
				data: JSON,
				success: function(data) {
					var product_data = jQuery.parseJSON(data);
					//  $("#u_supplier_"+number).val(product_data[0].supplier_name);
					var targetSelect = $("#u_supplier_" + number);

					// Clear existing options
					targetSelect.empty();

					// Populate options based on the result
					for (var i = 0; i < product_data.length; i++) {
						targetSelect.append('<option value="' + product_data[i].supplier_id + '">' + product_data[i].supplier_name + '</option>');
					}
				},
				error: function() {
					toastr.error("Supplier Not Found");
				}
			});
		}
	*/
</script>

<!-- 
	<div class="row">
		<div class="col-md-4">
			<label>Add New Purchase Order from</label>
			<select class="form-control" id="type" name="type" onchange="getAddType()">
				<option value="">Select</option>
				<option value="pr">By Purchase Requistion Number</option>
				<option value="new">Manual Entry</option>
			</select>
		</div>
	</div> 
	<div id="pr_div">
		<div class="row">
			<div class="col-md-4">
				<label>Select Purchase Requistion Number</label>
				<?php $pr = $this->db->get('purchase_requistion')->result(); ?>
			
				<select name="preq_id" id="pr_id" class="form-control" data-plugin="select_hrm" data-placeholder="Select Purchase Requistion Number" onchange="getDetails()">
					<option value="">Select</option>
					<?php foreach ($pr as $val) { ?>
						<option value="<?php echo $val->purchase_requistion_id ?>"><?php echo $val->porder_id ?></option>
					<?php } ?>
				</select>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6">
				<table class="table table-striped table-bordered">
					<thead>
						<tr>
							<th>Project Name</th>
							<th>Employee Name</th>
							<th>Purchase Requistion Number</th>
							<th>Status</th>
						</tr>

					</thead>
					<tbody>
						<tr>
							<td><label id="p_name"></label></td>
							<td><label id="e_name"></label></td>
							<td><label id="pr_no"></label></td>
							<td><label id="status"></label></td>
						</tr>
					</tbody>
				</table>

			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table class="table table-striped table-responsive">
					<thead>
						<tr>
							<th>Sl</th>
							<th>Item</th>
							<th>Supplier</th>
							<th>Price</th>
							<th>Description</th>
							<th>Quantity</th>
							<th>Remark</th>
						</tr>
					</thead>
					<tbody class="AddItem2" id="conf_pr_data">

					</tbody>
					<tfoot>
						<tr>
							<th style="border: none !important;">
								<a href="javascript:void(0)" class="btn-sm btn-success" id="addButton2">Add</a>
							</th>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div> 
-->