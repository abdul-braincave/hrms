<style>
	#ajax_modal_view {
		width: 1200px !important;
		margin-left: -180px;
	}

	table.table-fit {
		width: auto !important;
		table-layout: auto !important;
	}

	table.table-fit thead th,
	table.table-fit tbody td,
	table.table-fit tfoot th,
	table.table-fit tfoot td {
		width: auto !important;
	}
</style>
<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['purchase_requistion_id']) && $_GET['data'] == 'view_purchase') {

?>
	<?php $system = $this->Xin_model->read_setting_info(1); ?>
	<?php $session = $this->session->userdata('username'); ?>
	<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>

	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
		</button>
		<h4 class="modal-title" id="view-modal-data">Confirm Purchase Requsition</h4>
	</div>
	<?php $attributes = array('name' => 'view_conf_purchase', 'id' => 'view_conf_purchase', 'autocomplete' => 'off', 'class' => 'm-b-1'); ?>
	<?php $hidden = array('_method' => 'EDIT', '_token' => $_GET['purchase_requistion_id'], 'ext_name' => $_GET['purchase_requistion_id']); ?>
	<?php echo form_open('admin/purchase/conf_req', $attributes, $hidden); ?>

	<!-- Modal body -->
	<div class="modal-body" style="max-height: 100vh; overflow-y: auto;">
		<div class="table-responsive">
			<table class="table table-striped">
				<thead>
					<tr>
						<th>Sl</th>
						<th>Item</th>
						<th>Supplier</th>
						<th>Price</th>
						<th>Description</th>
						<th>Quantity Requested</th>
						<th>Quantity Issue</th>
						<th>Balance Stock</th>
						<th>Supplier Reference</th>
						<th>Terms</th>
						<th>Remark</th>
					</tr>
				</thead>
				<tbody>
					<?php $i = 0;
					foreach ($all_items as $items) {
						$i++; ?>
						<tr>
							<td><?php echo $i; ?></td>
							<td>
								<select class="packing_dropdown form-control" name="u_item[]" id="u_item_<?php echo $i; ?>" oninput="getProductDetail(this.value,'<?php echo $i; ?>');">
									<option value="">Select product</option>
									<?php foreach ($all_products as $product) { ?>
										<option value="<?php echo $product->product_id ?>" <?php if ($product->product_id == $items->product_id) {
																								echo "selected";
																							} ?>><?php echo $product->product_name ?></option>
									<?php } ?>
								</select>
							</td>
							<td>
								<select class="packing_dropdown form-control select22" name="u_supplier[]" id="u_supplier_<?php echo $i; ?>" onclick="getProductQtn(this.value,'<?php echo $i; ?>')">
									<option value="">Select Supplier</option>
								</select>
							</td>
							<td>
								<input type="text" name="u_price[]" id="u_price_<?php echo $i; ?>" class="form-control">
							</td>
							<td>
								<textarea class="form-control" name="u_description[]" id="u_description_<?php echo $i; ?>" rows="5" cols="150"><?= $items->description ?></textarea>
							</td>
							<td>
								<input class="form-control" type="text" value="<?= $items->qty ?>" name="u_qty[]" id="u_qty_<?php echo $i; ?>">
							</td>
							<td>
								<!-- <input class="form-control" type="text" name="u_apr[]" id="u_apr_<?php echo $i; ?>" oninput="rem_prod($items->product_id,this.val)"> -->
								<input class="form-control" type="text" name="u_apr[]" id="u_apr_<?php echo $i; ?>">
							</td>
							<td>
								<input class="form-control" type="text" name="feed[]" id="feed_<?php echo $i; ?>">
							</td>
							<td><input type="text" class="form-control" name="sup_ref[]" id="sup_ref_<?php echo $i; ?>"></td>
							<td>
								<?php $term = $this->db->get('xin_payment_term')->result() ?>
								<select class="form-control" name="terms[]" id="terms_<?php echo $i; ?>">
									<option value="">Select</option>
									<?php foreach ($term as $terms) { ?>
										<option value="<?php echo $terms->payment_term ?>"><?php echo $terms->payment_term ?></option>
									<?php } ?>
								</select>
							</td>
							<td>
								<textarea class="form-control" name="u_remark[]" id="u_remark_<?php echo $i; ?>" rows="5"><?= $items->remark ?></textarea>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>

	</div>

	<!-- Modal footer -->
	<div class="modal-footer">
		<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
		<button type="submit" class="btn btn-primary">Update</button>
	</div>
	<?php echo form_close(); ?>

	<script>
		$(document).ready(function() {
			$('.modal-dialog').addClass('modal-xl');

			// Trigger getProductDetail and getProductQtn for each item select dropdown on document load
			$('select[name^="u_item"]').each(function() {
				var number = $(this).attr('id').split('_')[2];
				getProductDetail($(this).val(), number);
				getProductQtn($('#u_supplier_' + number).val(), number);
			});
		});

		function getProductQtn(id, number) {
			var iid2 = $('#u_item_' + number).val();
			// console.log(id, number)
			if (!id || !iid2) {
				console.warn("Missing supplier ID or product ID");
				return; // Stop AJAX call to prevent PHP error
			}
			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/get_product_qtn/'; ?>" + id + "/" + iid2,
				data: JSON,
				beforeSend: function() {
					// Show loading message using Toastr
					toastr.info("Loading...");
				},
				success: function(data) {
					var product_data = jQuery.parseJSON(data);
					console.log(iid2)
					console.log(product_data)
					$("#u_price_" + number).val(product_data[0].supplier_item_price);
					$('#feed_' + number).val(product_data.warehouse_qtn[0].item_qty);
				},
				// error: function() {
				//     toastr.warning("Loading....");
				// }
			});
		}

		// function rem_prod(prd_id,number){
		//     $.ajax({
		//         type: "POST",
		//         url: "<?php echo base_url() . 'admin/purchase/get_stock_qtn/'; ?>" + prd_id,
		//         data: JSON,
		//         success: function(data) {
		//             var product_data = jQuery.parseJSON(data);

		//             var targetSelect = $("#u_supplier_" + number);
		//             targetSelect.empty(); // Clear existing options
		//             for (var i = 0; i < product_data.length; i++) {
		//                 targetSelect.append('<option value="' + product_data[i].supplier_id + '">' + product_data[i].supplier_name + '</option>');
		//             }

		//             // Trigger getProductQtn after populating the supplier dropdown
		//             getProductQtn(product_data[0].supplier_id, number);
		//         },
		//         error: function() {
		//             toastr.error("Supplier Not Found");
		//         }
		//     });
		// }

		function getProductDetail(id, number) {
			$.ajax({
				type: "POST",
				url: "<?php echo base_url() . 'admin/purchase/get_product_detail/'; ?>" + id,
				data: JSON,
				success: function(data) {
					var product_data = jQuery.parseJSON(data);

					var targetSelect = $("#u_supplier_" + number);
					targetSelect.empty(); // Clear existing options
					for (var i = 0; i < product_data.length; i++) {
						targetSelect.append('<option value="' + product_data[i].supplier_id + '">' + product_data[i].supplier_name + '</option>');
					}

					// Trigger getProductQtn after populating the supplier dropdown
					getProductQtn(product_data[0].supplier_id, number);
				},
				error: function() {
					toastr.error("Supplier Not Found");
				}
			});
		}
	</script>
	<script>
		$("#view_conf_purchase").submit(function(e) {
			var fd = new FormData(this);

			var obj = $(this),
				action = obj.attr('name');
			fd.append("is_ajax", 1);
			fd.append("edit_type", 'conf_purchase_requistion');
			fd.append("form", action);
			e.preventDefault();
			$('.icon-spinner3').show();
			$('.save').prop('disabled', true);
			$.ajax({
				url: e.target.action,
				type: "POST",
				data: obj.serialize() + "&edit_type=conf_purchase_requistion",
				// contentType: false,
				cache: false,
				// processData: false,
				success: function(JSON) {
					if (JSON.error != '') {
						toastr.error(JSON.error);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.save').prop('disabled', false);
						$('.icon-spinner3').hide();
					} else {

						toastr.success(JSON.result);
						setTimeout(() => {
							window.location.reload();
						}, 3000);

						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.icon-spinner3').hide();
						$('.view-modal-data').modal('toggle');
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
	</script>
<?php } ?>
