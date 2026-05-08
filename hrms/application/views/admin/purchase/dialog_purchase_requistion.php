<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['purchase_requistion_id']) && $_GET['data'] == 'purchase_requistion') {
?>
	<?php $system = $this->Xin_model->read_setting_info(1); ?>
	<?php $session = $this->session->userdata('username'); ?>
	<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
		</button>

		<h4 class="modal-title" id="edit-modal-data"><?php echo $this->lang->line('xin_purchase_requistion_edit'); ?></h4>
		<!-- <?php //if($status != "confirmed"){ 
				?>
				<button type="button" id="btn_confirm" class="btn btn-xs btn-primary" style="margin-top:25px;" data-purchase_requistion_id="<?php //echo $_GET["purchase_requistion_id"];
																																			?>"> <span class="ion ion-md-add"></span>
                        <?php //echo $this->lang->line('xin_confirm_del');
						?></button>
        <?php //} 
		?> -->
	</div>
	<?php $attributes = array('name' => 'edit_purchase_requistion', 'id' => 'edit_purchase_requistion', 'autocomplete' => 'off', 'class' => 'm-b-1'); ?>
	<?php $hidden = array('_method' => 'EDIT', '_token' => $_GET['purchase_requistion_id'], 'ext_name' => $_GET['purchase_requistion_id']); ?>
	<?php echo form_open('admin/purchase/update/' . $_GET["purchase_requistion_id"], $attributes, $hidden); ?>
	<div class="modal-body">

		<div class="row">
			<input type="hidden" name="purchase_requistion_id" value="<?php echo $_GET["purchase_requistion_id"] ?>">

			<div class="text-center mb-4 border-bottom pb-3">

				<img src="<?php echo site_url('uploads/logo/picotech_logo.png') ?>" class="img-fluid mb-2 rounded" alt="Company Logo" style="max-width: 180px;">

				<?php if (isset($settings[0]->company_name)) : ?>
					<h5 class="mb-1 fw-bold"><?php echo $settings[0]->company_name; ?></h5>
				<?php endif; ?>

				<p class="text-muted mb-2" style="font-size: 0.85rem; line-height: 1.4;">
					<?php echo $settings[0]->address_1; ?>, <?php echo $settings[0]->address_2; ?><br>
					<?php echo $settings[0]->city; ?>, <?php echo $settings[0]->state; ?> - <?php echo $settings[0]->zipcode; ?><br>
					<strong>Phone:</strong> <?php echo $settings[0]->phone; ?>
				</p>

				<div class="d-flex justify-content-center">
					<p class="mb-0 me-3" style="font-size: 0.8rem;">
						<strong>REG.NO:</strong> <?php echo $invoice_settings[0]->invoice_reg_no; ?>
					</p>
					<p class="ml-2 mb-0 fw-bold" style="font-size: 0.8rem;">
						GSTIN: <?php echo $invoice_settings[0]->invoice_gst_no; ?>
					</p>
				</div>

			</div>
			<div class="col-md-4">
				<?php if ($user_info[0]->user_role_id == 1) { ?>
					<div class="form-group">
						<label for="first_name"><?php echo $this->lang->line('xin_project'); ?></label>
						<select class="form-control" name="u_project_id" id="u_project_id" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_project'); ?>">
							<option value="">Select Project</option>
							<?php foreach ($get_all_project as $projects) { ?>
								<option value="<?php echo $projects->project_id ?>" <?php if ($projects->project_id == $project_id) { ?> selected="selected" <?php } ?>><?php echo $projects->project_title; ?></option>
							<?php } ?>
						</select>
					</div>
				<?php } else { ?>
					<?php $ecompany_id = $user_info[0]->company_id; ?>
					<div class="form-group">
						<label for="project_id"><?php echo $this->lang->line('xin_project'); ?></label>
						<select class="form-control" name="u_project_id" id="u_project_id" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_project'); ?>">
							<option value="">Select Project</option>
							<?php foreach ($get_all_project as $projects) { ?>
								<?php if ($projects->project_id == $project_id) : ?>
									<option value="<?php echo $projects->project_id ?>" <?php if ($projects->project_id == $project_id) { ?> selected="selected" <?php } ?>><?php echo $projects->project_title; ?></option>
								<?php endif; ?>
							<?php } ?>
						</select>
					</div>
				<?php } ?>

			</div>
			<div class="col-md-4">
				<div class="form-group" id="customer_id">
					<label for="customer_id">Employee Name</label>
					<?php //$result = $this->Company_model->ajax_company_departments_info($company_id);
					?>
					<select name="u_customer_id" id="u_customer_id" class="form-control" data-plugin="select_hrm" data-placeholder="Employee Name">
						<option value="">Select Employee</option>

						<?php foreach ($get_all_customer as $customer) { ?>
							<option value="<?php echo $customer->user_id ?>" <?php if ($customer->user_id == $customer_id) { ?> selected="selected" <?php } ?>><?php echo $customer->first_name . " " . $customer->last_name; ?></option>
						<?php } ?>
					</select>
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="u_date_required">Date Required</label>
					<input class="form-control" placeholder="Select Required date" name="u_date_required" id="u_date_required" type="date" value="<?php echo $required_date; ?>" <?php echo (($status == "confirmed") ? 'readonly' : ''); ?>>
				</div>
			</div>
		</div>
		<div class="row">

			<div class="col-md-6">
				<label>Site Address</label>
				<textarea class="form-control" name="u_site_address1" id="u_site_address1"><?php echo $site_address ?></textarea>
			</div>


			<div class="col-md-6">
				<div class="form-group">
					<label>Purpose of Purchase</label>
					<select class="form-control" name="pp" data-plugin="select_hrm">
						<option>Select</option>
						<?php foreach ($all_pp as $purpose) { ?>
							<option value="<?php echo $purpose->purpose_title ?>" <?php if ($purpose->purpose_title == $pp) {
																						echo "selected";
																					} ?>><?php echo $purpose->purpose_title ?></option>
						<?php } ?>
					</select>
				</div>
			</div>
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label>Location:</label>
						<div class="form-check">
							<input class="form-control" type="radio" name="location1" id="workshop_radio" value="workshop" <?php if ($location == 'workshop') { ?>checked<?php } ?>>
							<label class="form-check-label" for="workshop_radio">Workshop</label>
						</div>
						<div class="form-check">
							<input class="form-control" type="radio" name="location1" id="site_radio" value="site" <?php if ($location == 'site') { ?>checked<?php } ?>>
							<label class="form-check-label" for="site_radio">Site</label>
						</div>
						<div class="form-check">
							<input class="form-control" type="radio" name="location1" id="office_radio" value="office" <?php if ($location == 'office') { ?>checked<?php } ?>>
							<label class="form-check-label" for="office_radio">Office</label>
						</div>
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
							<th>Item</th>
							<th>Description</th>
							<th>Quantity</th>
							<th>Remark</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody class="AddItem1" id="vendor_items_table1">
						<?php $i = 0;
						foreach ($all_items as $items) {
							$i++; ?>
							<tr>
								<td><?php echo $i; ?></td>
								<td>
									<select class="packing_dropdown form-control select22" name="u_item[]" id="u_item_<?php echo $i; ?>">
										<option value="">Select product</option>
										<?php foreach ($all_products as $product) { ?>
											<option value="<?php echo $product->product_id ?>" <?php if ($product->product_id == $items->product_id) {
																									echo "selected";
																								} ?>><?php echo $product->product_name ?></option>
										<?php } ?>
									</select>
								</td>
								<td>
									<textarea class="form-control" name="u_description[]" id="u_description_<?php echo $i; ?>"><?= $items->description ?></textarea>
								</td>
								<td>
									<input class="form-control" type="text" value="<?= $items->qty ?>" name="u_qty[]" id="u_qty_<?php echo $i; ?>">
								</td>
								<td>
									<input class="form-control" type="text" value="<?= $items->remark ?>" name="u_remark[]" id="u_remark_<?php echo $i; ?>">
								</td>

								<td>
									<button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
								</td>
							</tr>
						<?php } ?>
					</tbody>
					<tfoot>
						<tr>
						<tr>
							<th style="border: none !important;">
								<a href="javascript:void(0)" class="btn-sm btn-success addButton" id="addButton2">Add</a>
							</th>
						</tr>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>


		<div class="modal-footer">
			<button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo $this->lang->line('xin_close'); ?></button>

			<?php if ($status != "confirmed") { ?>
				<button type="submit" class="btn btn-primary"><?php echo $this->lang->line('xin_update'); ?></button>
			<?php } ?>
		</div>

		<?php echo form_close(); ?>
	<?php } ?>
	<script>
		$(document).ready(function() {
			$(document).on('click', '.remove-input-field', function() {
				$(this).parents('tr').remove();
			});
			$('#addButton2').on('click', function() {
				var number = $('.AddItem1 tr').length;
				var item = number + 1;
				$('.AddItem1').append(`
                <tr>
                    <td>
                            <label>` + item + `<label>
                        </td>
                        <td>
                             <select class="packing_dropdown form-control select22" name="u_item[]" id="u_item_"` + item + `>
                                <option value="">Select product</option>
                                <?php foreach ($all_products as $product) {
									echo '<option value="' . $product->product_id . '">' . $product->product_name . '</option>';
								} ?>
                              
                            </select>
                        </td>
                       
                        
                        <td>
                        <textarea class="form-control" name="u_description[]" id="u_description_` + item + `"></textarea>
                        </td>
                        <td>
                            <input type="text" name="u_qty[]" id="u_qty_` + item + `"  placeholder="Quantity" class="form-control">
                        </td>
                      
                        <td>
                            <input type="text" name="u_remark[]" id="u_remark_` + item + `"  placeholder="Remark" class="form-control">
                        </td>
                        <td>
                            <button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
                        </td>
                    </tr>
                `);

			});
			$("#edit_purchase_requistion").submit(function(e) {
				var fd = new FormData(this);
				var obj = $(this),
					action = obj.attr('name');
				fd.append("is_ajax", 1);
				fd.append("edit_type", 'edit_purchase_requistion');
				fd.append("form", action);
				e.preventDefault();
				$('.icon-spinner3').show();
				$('.save').prop('disabled', true);
				$.ajax({
					url: e.target.action,
					type: "POST",
					data: fd,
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
							// On page load: datatable
							var xin_table = $('#xin_table').dataTable({
								"bDestroy": true,
								"ajax": {
									url: "<?php echo site_url("admin/purchase/purchase_requistion_list") ?>",
									type: 'GET'
								},
								// dom: 'lBfrtip',
								// "buttons": ['csv', 'excel', 'pdf',
								// 'print'], // colvis > if needed
								// "fnDrawCallback": function(settings) {
								//     $('[data-toggle="tooltip"]').tooltip();
								// }
							});
							xin_table.api().ajax.reload(function() {
								toastr.success(JSON.result);
							}, true);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.icon-spinner3').hide();
							$('.edit-modal-data').modal('toggle');
							$('.save').prop('disabled', false);
						}
					},
					error: function() {
						toastr.error(JSON.error);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.icon-spinner3').hide();
						$('.save').prop('disabled', false);
					}
				});
			});

		});
	</script>
