<style>
	#add_form {
		height: 100% !important;
	}
</style>
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>
<?php if (in_array('101.1.1', $role_resources_ids)) { ?>
	<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
	<div class="box mb-4 <?php echo $get_animate; ?>">
		<div id="accordion">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo $this->lang->line('xin_add_new'); ?>
					<?php echo $this->lang->line('xin_suppliers'); ?></h3>
				<div class="box-tools pull-right">
					<a class="text-dark collapsed" data-toggle="collapse" href="#add_form"
						aria-expanded="false">
						<button type="button" class="btn btn-xs btn-primary">
							<span class="ion ion-md-add"></span>
							<?php echo $this->lang->line('xin_add_new'); ?>
						</button>
					</a>
				</div>
			</div>
			<div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion" style="">
				<div class="box-body">
					<?php $attributes = array('name' => 'add_supplier', 'id' => 'xin-form', 'autocomplete' => 'off'); ?>
					<?php $hidden = array('_user' => $session['user_id']); ?>
					<?php echo form_open('admin/supplier/add_supplier', $attributes, $hidden); ?>
					<div class="bg-white">
						<div class="box-block">
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label for="supplier_type"><?php echo $this->lang->line('left_sup'); ?>
											<i class="hrsale-asterisk"></i>
										</label>
										<select class="form-control" name="supplier_type" id="supplier_type" data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('left_sup'); ?>">
											<option value="">Select</option>
											<option value="1">Supplier</option>
											<option value="2">Subcon</option>
											<option value="3">Vendor</option>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="supplier_name"><?php echo $this->lang->line('xin_supplier_name'); ?>
											<i class="hrsale-asterisk">*</i>
										</label>
										<input class="form-control"
											id="supplier_name"
											placeholder="<?php echo $this->lang->line('xin_supplier_name'); ?>"
											name="supplier_name"
											type="text">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="person_name"><?php echo $this->lang->line('xin_clcontact_person'); ?>
										</label>
										<input class="form-control"
											id="person_name"
											placeholder="<?php echo $this->lang->line('xin_clcontact_person'); ?>"
											name="person_name" type="text" value="">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label for="email_id"><?php echo $this->lang->line('xin_email_id'); ?>
										</label>
										<input class="form-control"
											id="email_id"
											placeholder="<?php echo $this->lang->line('xin_email_id'); ?>"
											name="email_id" type="text" value="">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="contact_number"><?php echo $this->lang->line('xin_contact_number'); ?>
											<i class="hrsale-asterisk">*</i>
										</label>

										<input class="form-control"
											id="contact_number"
											placeholder="<?php echo $this->lang->line('xin_contact_number'); ?>"
											name="contact_number" type="text" value="">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="gst_number">GST Number </label>
										<input class="form-control"
											placeholder="GST Number"
											name="gst_number"
											id="gst_number"
											type="text">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label for="bank_name">Bank Name</label>
										<input class="form-control"
											placeholder="Bank Name"
											name="bank_name" id="bank_name" type="text">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="bank_branch">Bank Branch</label>
										<input class="form-control"
											placeholder="Bank Branch"
											name="bank_branch" id="bank_branch" type="text">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="account_number">Account Number</label>
										<input class="form-control"
											placeholder="Account Number"
											name="account_number" id="account_number" type="text">
									</div>
								</div>

							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label for="ifsc_code">IFSC Code</label>
										<input class="form-control"
											placeholder="IFSC Code"
											name="ifsc_code" id="ifsc_code" type="text">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label
											for="address"><?php echo $this->lang->line('xin_address'); ?></label>
										<textarea class="form-control textarea"
											placeholder="<?php echo $this->lang->line('xin_address'); ?>"
											name="address" cols="30" rows="1" id="address"></textarea>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="pocode">Postal Code</label>

										<input class="form-control"
											placeholder="Postal Code"
											name="pocode" id="pocode" type="text" value="">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									<label>Additional Docs</label>
									<div id="dynamicFields"></div>

									<button type="button" class="btn btn-sm btn-success mt-2" id="addFieldBtn">
										+ Add Doc
									</button>
								</div>
							</div>

							<div class="row mt-2">
								<div class="col-md-12">
									<label>Additinal Info</label>
									<div class="table-responsive">
										<table class="table">
											<thead>
												<tr>
													<th>Sl No.</th>
													<th>Item</th>
													<th>Description</th>
													<th>Price</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody class="AddItem2" id="vendor_items_table1"></tbody>
											<tfoot>
												<tr>
													<th>
														<a href="javascript:void(0)" class="btn btn-sm btn-success mt-2" id="addButton2">+ Add New</a>
													</th>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
							</div>

							<?php $count_module_attributes = $this->Custom_fields_model->count_awards_module_attributes(); ?>
							<?php if ($count_module_attributes > 0): ?>
								<div class="row">
									<?php $module_attributes = $this->Custom_fields_model->awards_hrsale_module_attributes(); ?>
									<?php foreach ($module_attributes as $mattribute): ?>
										<?php if ($mattribute->attribute_type == 'date') { ?>
											<div class="col-md-4">
												<div class="form-group">
													<label
														for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
													<input class="form-control date"
														placeholder="<?php echo $mattribute->attribute_label; ?>"
														name="<?php echo $mattribute->attribute; ?>" type="text">
												</div>
											</div>
										<?php } else if ($mattribute->attribute_type == 'select') { ?>
											<div class="col-md-4">
												<?php $iselc_val = $this->Custom_fields_model->get_attribute_selection_values($mattribute->custom_field_id); ?>
												<div class="form-group">
													<label
														for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
													<select class="form-control" name="<?php echo $mattribute->attribute; ?>"
														data-plugin="select_hrm"
														data-placeholder="<?php echo $mattribute->attribute_label; ?>">
														<?php foreach ($iselc_val as $selc_val) { ?>
															<option value="<?php echo $selc_val->attributes_select_value_id ?>">
																<?php echo $selc_val->select_label ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										<?php } else if ($mattribute->attribute_type == 'multiselect') { ?>
											<div class="col-md-4">
												<?php $imulti_selc_val = $this->Custom_fields_model->get_attribute_selection_values($mattribute->custom_field_id); ?>
												<div class="form-group">
													<label
														for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
													<select multiple="multiple" class="form-control"
														name="<?php echo $mattribute->attribute; ?>[]" data-plugin="select_hrm"
														data-placeholder="<?php echo $mattribute->attribute_label; ?>">
														<?php foreach ($imulti_selc_val as $multi_selc_val) { ?>
															<option value="<?php echo $multi_selc_val->attributes_select_value_id ?>">
																<?php echo $multi_selc_val->select_label ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
										<?php } else if ($mattribute->attribute_type == 'textarea') { ?>
											<div class="col-md-8">
												<div class="form-group">
													<label
														for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
													<input class="form-control" placeholder="<?php echo $mattribute->attribute_label; ?>"
														name="<?php echo $mattribute->attribute; ?>" type="text">
												</div>
											</div>
										<?php } else if ($mattribute->attribute_type == 'fileupload') { ?>
											<div class="col-md-4">
												<div class="form-group">
													<label
														for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
													<input class="form-control-file" name="<?php echo $mattribute->attribute; ?>"
														type="file">
												</div>
											</div>
										<?php } else { ?>
											<div class="col-md-4">
												<div class="form-group">
													<label
														for="<?php echo $mattribute->attribute; ?>"><?php echo $mattribute->attribute_label; ?></label>
													<input class="form-control" placeholder="<?php echo $mattribute->attribute_label; ?>"
														name="<?php echo $mattribute->attribute; ?>" type="text">
												</div>
											</div>
										<?php }	?>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<div class="form-actions box-footer">
								<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
							</div>
						</div>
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
			<?php echo $this->lang->line('xin_suppliers'); ?>
		</h3>
	</div>
	<div class="box-body">
		<div class="box-datatable table-responsive">
			<table class="datatables-demo table table-striped table-bordered" id="xin_table">
				<thead>
					<tr>
						<th style="width:120px;"><?php echo $this->lang->line('xin_action'); ?></th>
						<th><i class="fa fa-user"></i> Supplier Type</th>
						<th><i class="fa fa-user"></i> Supplier Number</th>
						<th width="350"><i class="fa fa-trophy"></i> <?php echo $this->lang->line('xin_supplier_name'); ?>
						</th>
						<th><i class="fa fa-user"></i> <?php echo $this->lang->line('xin_clcontact_person'); ?></th>
						<!-- <th><?php echo $this->lang->line('left_company'); ?></th> -->
						<th><i class="fa fa-gift"></i> <?php echo $this->lang->line('xin_contact_number'); ?></th>
						<!-- <th><i class="fa fa-calendar"></i> <?php echo $this->lang->line('xin_award_month_year'); ?></th> -->
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>
<style type="text/css">
	.hide-calendar .ui-datepicker-calendar {
		display: none !important;
	}

	.hide-calendar .ui-priority-secondary {
		display: none !important;
	}
</style>

<script>
	$(document).ready(function() {
		var fieldIndex = 0;

		$('#addFieldBtn').on('click', function() {

			fieldIndex++;

			var html = `
				<div class="row align-items-center mb-2 field-row">
					<div class="col-md-5">
						<input type="text"
							name="extra[label][]"
							class="form-control"
							placeholder="Doc Name">
					</div>

					<div class="col-md-5">
						<input type="file"
							name="extra[value][]"
							class="form-control">
					</div>

					<div class="col-md-2 text-center">
						<button type="button" class="btn btn-sm btn-danger removeField">
							Remove
						</button>
					</div>
				</div>`;

			$('#dynamicFields').append(html);
		});

		$(document).on('click', '.removeField', function() {
			$(this).closest('.field-row').remove();
		});

		$('#addButton2').on('click', function() {
			var item = $('.AddItem2 tr').length;
			// var item = $('.AddItem tr').length;
			var lst = $('#vendor_items_table1 tr:last td label').attr('id');

			var item = item + 1;
			if (item <= lst) {
				item = (Number(lst) + 1);
			}
			$('.AddItem2').append(`
				<tr>
					<td>
						<label id="` + item + `">` + item + `</label>
					</td>
					<td>
						<select class="packing_dropdown form-control select22" name="item[]" id="prd` + item + `"  data-placeholder="Select Products" data-item="` + item + `">
							<option value="">Select product</option>
							<?php foreach ($all_products as $product) {
								echo '<option value="' . $product->product_id . '">' . $product->product_name . '</option>';
							} ?>
						</select>
						
					</td>
					<td>
						<textarea placeholder="Desctiption" name="description[]" id="description` + item + `" class="form-control"></textarea>
					</td>
					<td>
						<input type="text" placeholder="Price" name="price[]" id="price` + item + `" class="form-control">
					</td>
					<td>
						<button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
					</td>
				</tr>
        	`);

		});

		$(document).on('click', '.remove-input-field', function() {
			$(this).parents('tr').remove();
		});

		$(document).on('change', '.packing_dropdown', function() {
			let number = $(this).data('item');
			let prd_id = $(this).val();

			if (!prd_id) return;

			$.ajax({
				type: "POST",
				url: "<?php echo base_url('admin/purchase/get_product_details'); ?>/" + prd_id,
				success: function(data) {
					let product_data = JSON.parse(data);
					$("#description" + number).val(product_data[0].description);
				},
				error: function() {
					toastr.error("Description Not Found");
				}
			});
		});
		$(document).on('change', 'input[type="file"]', function() {
			const allowed = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'xls', 'xlsx'];
			const ext = this.files[0].name.split('.').pop().toLowerCase();

			if (!allowed.includes(ext)) {
				toastr.error('Invalid file type');
				$(this).val('');
			}
		});

		function reindexRows() {
			$('.AddItem2 tr').each(function(index) {
				let i = index + 1;
				$(this).find('label').text(i);
				$(this).find('label').attr('id', i);
				$(this).find('.packing_dropdown').attr('data-item', i);
				$(this).find('.packing_dropdown').attr('id', 'prd' + i);
				$(this).find('textarea').attr('id', 'description' + i);
				$(this).find('input[name="price[]"]').attr('id', 'price' + i);
			});
		}

		$(document).on('click', '.remove-input-field', function() {
			$(this).closest('tr').remove();
			reindexRows();
		});
		$(document).on('change', '.packing_dropdown', function() {
			let selected = [];

			$('.packing_dropdown').each(function() {
				if ($(this).val()) selected.push($(this).val());
			});

			$('.packing_dropdown option').prop('disabled', false);

			$('.packing_dropdown').each(function() {
				let current = $(this).val();
				$('.packing_dropdown option').each(function() {
					if (selected.includes($(this).val()) && $(this).val() !== current) {
						$(this).prop('disabled', true);
					}
				});
			});
		});

	});
</script>
