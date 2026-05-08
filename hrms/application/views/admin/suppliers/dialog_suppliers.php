<?php

defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['supplier_id']) && $_GET['data'] == 'supplier') {

?>
	<?php $system = $this->Xin_model->read_setting_info(1); ?>
	<?php $session = $this->session->userdata('username'); ?>
	<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span> </button>
		<h4 class="modal-title" id="edit-modal-data">Edit <?php echo $this->lang->line('xin_suppliers'); ?></h4>
	</div>
	<?php $attributes = array('name' => 'edit_supplier', 'id' => 'edit_supplier', 'autocomplete' => 'off', 'class' => 'm-b-1'); ?>
	<?php $hidden = array('_method' => 'EDIT', '_token' => $_GET['supplier_id'], 'ext_name' => $supplier_name); ?>
	<?php echo form_open('admin/supplier/update/' . $_GET['supplier_id'], $attributes, $hidden); ?>
	<div class="modal-body">
		<div class="row">
			<input type="hidden" name="supplier_id" value="<?php echo $_GET['supplier_id']; ?>">
			<div class="col-md-4">
				<div class="form-group" id="supplier_type">
					<label for="s_type"><?php echo $this->lang->line('left_sup'); ?></label>
					<i class="hrsale-asterisk"></i>
					<select class="form-control" name="s_type">
						<option value="">Select</option>
						<option value="1" <?php if ($supplier_type == 1) {
												echo "selected";
											} ?>>Supplier</option>
						<option value="2" <?php if ($supplier_type == 2) {
												echo "selected";
											} ?>>Subcon</option>
						<option value="3" <?php if ($supplier_type == 3) {
												echo "selected";
											} ?>>Vendor</option>
					</select>
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group" id="supplier_name">
					<label for="supplier_name">
						<?php echo $this->lang->line('xin_supplier_name'); ?>
						<i class="hrsale-asterisk"></i>
					</label>
					<input type="text" class="form-control" name="supplier_name" value="<?php echo $supplier_name; ?>">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="person_name"><?php echo $this->lang->line('xin_clcontact_person'); ?></label>
					<input type="text" class="form-control" name="person_name" value="<?php echo $person_name; ?>">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="person_name">Email</label>
					<input type="text" class="form-control" name="email_id" value="<?php echo $email_id; ?>">
				</div>
			</div>

			<div class="col-md-4">
				<div class="form-group">
					<label for="designation">
						<?php echo $this->lang->line('xin_contact_number'); ?>
						<i class="hrsale-asterisk"></i>
					</label>
					<input type="text" class="form-control" name="contact_number" value="<?php echo $phone; ?>">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="gst_number">GST Number</label>
					<input type="text" class="form-control" name="gst_number" value="<?php echo $gst_number; ?>">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label>Bank Name</label>
					<input type="text" class="form-control" name="bank_name" value="<?php echo $bank_name; ?>">
				</div>
			</div>

			<div class="col-md-4">
				<div class="form-group">
					<label>Bank Branch</label>
					<input type="text" class="form-control" name="bank_branch" value="<?php echo $bank_branch; ?>">
				</div>
			</div>

			<div class="col-md-4">
				<div class="form-group">
					<label>Account Number</label>
					<input type="text" class="form-control" name="account_number" value="<?php echo $account_number; ?>">
				</div>
			</div>

			<div class="col-md-4">
				<div class="form-group">
					<label>IFSC Code</label>
					<input type="text" class="form-control" name="ifsc_code" value="<?php echo $ifsc_code; ?>">
				</div>
			</div>

			<div class="col-md-4">
				<div class="form-group">
					<label for="addres"><?php echo $this->lang->line('xin_address'); ?></label>
					<textarea class="form-control" name="address"><?php echo $address; ?></textarea>
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="zipcode">Postal Code</label>
					<input class="form-control" placeholder="Postal Code" name="pocode" type="text" value="<?php echo $zipcode; ?>">
				</div>
			</div>
			<div class="col-md-12">
				<label>Additional Documents</label>
				<div id="dynamicEditDocs"></div>

				<button type="button" class="btn btn-sm btn-success mt-2" id="addEditDoc">
					+ Add Doc
				</button>
			</div>


			<div class="col-md-12 mt-2">
				<label>Existing Documents</label>
				<ul>
					<?php
					$docs = $this->db->where('supplier_id', $_GET['supplier_id'])
						->get('xin_supplier_files')->result();
					foreach ($docs as $d) { ?>
						<li>
							<strong><?php echo $d->doc_label ?: 'Document'; ?>:</strong>
							<a href="<?php echo base_url($d->file_path); ?>" target="_blank">
								<?php echo $d->file_name; ?>
							</a>
						</li>
					<?php } ?>
				</ul>
			</div>



			<div>
				<table class="table">
					<thead>
						<tr>
							<th>Sl</th>
							<th>Item</th>
							<th>Description</th>
							<th>Price</th>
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
									<select class="packing_dropdown form-control select22" name="u_item[]" id="item<?php echo $i; ?>" onchange="getProductDetail(<?php echo $i; ?> )">
										<option value="">Select product</option>
										<?php foreach ($all_products as $product) { ?>
											<option value="<?php echo $product->product_id ?>"
												<?php echo $product->product_id == $items->supplier_item_name ? "selected" : ''; ?>>
												<?php echo $product->product_name ?>
											</option>
										<?php } ?>
									</select>
								</td>
								<td>
									<textarea class="form-control" name="u_description[]" id="u_description<?php echo $i; ?>"><?= $items->supplier_item_description ?></textarea>
								</td>
								<td>
									<input class="form-control" type="text" value="<?= $items->supplier_item_price ?>" name="u_price[]" id="u_price_<?php echo $i; ?>">
								</td>
								<td>
									<button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
								</td>
							</tr>
						<?php } ?>
					</tbody>
					<tfoot>
						<tr>
							<th style="border: none !important;">
								<a href="javascript:void(0)" class="btn-sm btn-success addButton" id="addButton2">Add</a>
							</th>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo $this->lang->line('xin_close'); ?></button>
		<button type="submit" class="btn btn-primary"><?php echo $this->lang->line('xin_update'); ?></button>
	</div>
	<?php echo form_close(); ?>
	<script type="text/javascript">
		$(document).ready(function() {

			$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
			$('[data-plugin="select_hrm"]').select2({
				width: '100%'
			});
			var xin_table = $('#xin_table').dataTable({
				"bDestroy": true,
				"ajax": {
					url: base_url + '/supplier_list/',
					type: 'GET'
				},
				/*dom: 'lBfrtip',
				"buttons": ['csv', 'excel', 'pdf', 'print'], // colvis > if needed*/
				"fnDrawCallback": function(settings) {
					$('[data-toggle="tooltip"]').tooltip();
				}
			});

			$('#addEditDoc').on('click', function() {
				$('#dynamicEditDocs').append(`
					<div class="row mb-2 doc-row">
						<div class="col-md-5">
							<input type="text" name="extra[label][]" class="form-control" placeholder="Doc Name">
						</div>
						<div class="col-md-5">
							<input type="file" name="extra[value][]" class="form-control">
						</div>
						<div class="col-md-2 text-center">
							<button type="button" class="btn btn-danger btn-sm removeDoc">Remove</button>
						</div>
					</div>`);
			});

			$(document).on('click', '.removeDoc', function() {
				$(this).closest('.doc-row').remove();
			});
			$("#edit_supplier").submit(function(e) {
				var fd = new FormData(this);
				var obj = $(this),
					action = obj.attr('name');
				fd.append("is_ajax", 1);
				fd.append("edit_type", 'supplier');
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
							xin_table.api().ajax.reload(function() {
								toastr.success(JSON.result);
							}, true);
							$('.icon-spinner3').hide();
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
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


			$(document).on('click', '.remove-input-field', function() {
				$(this).parents('tr').remove();
			});

			$(document).on("click", "#addButton2", function() {
				var number = $('.AddItem1 tr').length;
				var item = number + 1;
				// alert(item);
				$('.AddItem1').append(`
                <tr>
                	<td>
						<label>` + item + `</label>
					</td>
                	<td>
                		<select class="packing_dropdown form-control select22" name="u_item[]" id="u_item` + item + `" onchange="getProductDetail(` + item + `)">
                        	<option value="">Select product</option>
							<?php foreach ($all_products as $product) {
								echo '<option value="' . $product->product_id . '">' . $product->product_name . '</option>';
							} ?>
                    	</select>  
                	</td>
                    <td><textarea id="u_description` + item + `"  class="form-control" name="u_description[]"></textarea></td>
                    <td><input type="text" id="u_price` + item + `"  class="form-control" name="u_price[]" placeholder="Price"></td>
                    <td>
                        <button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
                    </td>
                </tr>`);
			});
		});

		function getProductDetail(number) {
			var prd_id = $('#item' + number).val();
			// console.log(supplier_id);

			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/get_product_details/'; ?>" + prd_id,
				data: JSON,
				success: function(data) {
					var product_data = jQuery.parseJSON(data);
					console.log(data);
					$("#u_description" + number).val(product_data[0].description);
				},
				error: function() {
					toastr.error("Description Not Found");
				}
			});
		}
	</script>
<?php } else if (isset($_GET['jd']) && isset($_GET['supplier_id']) && $_GET['data'] == 'view_supplier') {
?>
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
		</button>
		<h4 class="modal-title" id="edit-modal-data">View <?php echo $this->lang->line('xin_suppliers'); ?></h4>
	</div>
	<form class="m-b-1">
		<div class="modal-body">
			<h3>Supplier</h3>
			<table class="footable-details table table-hover toggle-circle">
				<tbody>

					<tr>
						<th><?php echo $this->lang->line('xin_supplier_name'); ?></th>
						<td style="display: table-cell;">
							<?php echo $supplier_name; ?>
						</td>
					</tr>
					<tr>
						<th><?php echo $this->lang->line('xin_clcontact_person'); ?></th>
						<td style="display: table-cell;">
							<?php echo $person_name ?? 'N/A'; ?>
						</td>
					</tr>
					<tr>
						<th><?php echo $this->lang->line('xin_contact_number'); ?></th>
						<td style="display: table-cell;">
							<?php echo $phone; ?>
						</td>
					</tr>
					<tr>
						<th>Email</th>
						<td style="display: table-cell;">
							<?php echo $email ?? 'N/A'; ?>
						</td>
					</tr>

					<tr>
						<th>GST Number</th>
						<td style="display: table-cell;"><?php echo $gst_number ?? 'N/A'; ?></td>
					</tr>
					<tr>
						<th><?php echo $this->lang->line('xin_address'); ?></th>
						<td style="display: table-cell;"><?php echo $address ?? 'N/A'; ?></td>
					</tr>
					<tr>
						<th>Files</th>
						<td>
							<ul>
								<?php
								$files = $this->db
									->where('supplier_id', $_GET['supplier_id'])
									->get('xin_supplier_files')
									->result();

								foreach ($files as $f) { ?>
									<li>
										<a href="<?php echo base_url($f->file_path); ?>" target="_blank">
											<?php echo $f->file_name; ?>
										</a>
									</li>
								<?php } ?>
							</ul>
						</td>
					</tr>



				</tbody>
			</table>
			<h3>Products</h3>
			<table class="footable-details table table-hover ">
				<thead class="table-primary">
					<tr>
						<th>Item</th>
						<th>Description</th>
						<th>Product Size [Std UOM]</th>
						<th>Cost Price</th>
					</tr>
				</thead>
				<tbody class="table-warning">
					<?php $supplier_item = $this->db->select('xin_supplier_item_mapping.*, product.product_name,product.size,product.std_uom')->from('xin_supplier_item_mapping')->join('product', 'xin_supplier_item_mapping.supplier_item_name=product.product_id')->where('supplier_id', $_GET['supplier_id'])->get()->result();
					foreach ($supplier_item as $item) { ?>
						<tr>
							<td><?php echo $item->product_name; ?></td>
							<td><?php echo $item->supplier_item_description; ?></td>
							<td><?php echo $item->size . " " . $item->std_uom; ?></td>
							<td><?php echo $item->supplier_item_price; ?></td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
			<?php /* 
			<h3>Purchase Orders</h3>
			<table class="footable-details table table-hover ">
				<thead class="table-primary">
					<tr>
						<th>PO Number</th>
						<th></th>
					</tr>
				</thead>
				<tbody class="table-warning">
					<?php $po = $this->db->select('purchase_order.porder_id as pid,purchase_order.purchase_order_id,purchase_order_item_mapping.porder_id,purchase_order_item_mapping.supplier_id')->from('purchase_order_item_mapping')->join('purchase_order', 'purchase_order_item_mapping.porder_id=purchase_order.purchase_order_id')->where('purchase_order_item_mapping.supplier_id', $_GET['supplier_id'])->group_by('purchase_order_item_mapping.supplier_id', $_GET['supplier_id'])->get()->result();
					foreach ($po as $item) { ?>
						<tr>
							<td><?php echo $item->pid; ?></td>
							<td><a href="<?php echo base_url('admin/purchase/view_po/' . $item->purchase_order_id) ?>" target="_blank">Click here to View PO</a></td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
			*/ ?>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-secondary"
				data-dismiss="modal"><?php echo $this->lang->line('xin_close'); ?></button>
		</div>
		<?php echo form_close(); ?>
	<?php }
	?>
