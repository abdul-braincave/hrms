<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="modal-header">
	<button type="button" class="close" data-dismiss="modal">&times;</button>
	<h4 class="modal-title">
		Edit Purchase Order — <?= $po->po_no ?>
	</h4>
</div>

<?php echo form_open('admin/purchase/update_order', [
	'id' => 'edit-po-form',
	'autocomplete' => 'off'
]); ?>

<input type="hidden" name="po_id" value="<?= $po->id ?>">

<div class="modal-body">

	<!-- ===== HEADER FIELDS (SAME AS ADD) ===== -->
	<div class="row">
		<input type="hidden" name="rfq_id" value="<?= $po->rfq_id ?>">

		<div class="col-md-4">
			<label>Project</label>
			<select class="form-control" name="project_id">
				<?php foreach ($all_projects as $p): ?>
					<option value="<?= $p->project_id ?>"
						<?= $p->project_id == $po->project_id ? 'selected' : '' ?>>
						<?= $p->project_title ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="col-md-4">
			<label>Supplier</label>
			<select class="form-control" name="supplier_id" id="supplier_id_edit">
				<?php foreach ($all_suppliers as $s): ?>
					<option value="<?= $s->supplier_id ?>"
						<?= $s->supplier_id == $po->supplier_id ? 'selected' : '' ?>>
						<?= $s->supplier_name ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="col-md-4">
			<label>Discount</label>
			<input type="number" class="form-control"
				name="discount"
				value="<?= $po->discount ?>">
		</div>
	</div>

	<div class="row mt-2">
		<div class="col-md-4">
			<label>Payment Term</label>
			<select class="form-control" name="terms23">
				<option value="">Select</option>
				<?php foreach ($terms as $t): ?>
					<option value="<?= $t->payment_term ?>"
						<?= $t->payment_term == $po->terms ? 'selected' : '' ?>>
						<?= $t->payment_term ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="col-md-4">
			<label>Site Address</label>
			<textarea class="form-control"
				name="s_add"><?= $po->site_add ?></textarea>
		</div>
		<div class="col-md-4">
			<div class="form-group">
				<label for="condition">Term Condition</label>
				<select class="form-control" name="condition" id="condition">
					<option value="">Select</option>
					<?php foreach ($term_condition as $condition) { ?>
						<option value="<?php echo $condition->term_id ?>"
							<?= $condition->term_id == $po->condition_id ? 'selected' : '' ?>><?php echo $condition->term_title ?></option>
					<?php } ?>
				</select>
			</div>
		</div>
	</div>

	<div class="row mt-2">
		<div class="col-md-12">
			<label>Subject</label>
			<input type="text" class="form-control" name="subject" value="<?= $po->subject ?>">
		</div>
	</div>
	<!-- <div class="row mt-2">
		<div class="col-md-12">
			<label>Brief Description</label>
			<textarea name="brief_description" id="brief_description" class="form-control" placeholder="Brief Description" 
				value="<?= $po->brief_description ?>"></textarea>
		</div>
	</div> -->
	<!-- <div class="row mt-2">
		<div class="col-md-12" style="margin-bottom: 10px;">
			<label for="brief_description">Brief Description</label><i class="hrms-asterisk">*</i>
			<textarea name="brief_description" id="brief_description" class="form-control"><?= $po->brief_description ?></textarea>
		</div>
	</div>
	<div class="row mt-2">
		<div class="col-md-12" style="margin-bottom: 10px;">
			<label for="commercial_terms">Commercial Terms</label><i class="hrms-asterisk">*</i>
			<textarea name="commercial_terms" id="commercial_terms" class="form-control"><?= $po->commercial_terms ?></textarea>
		</div>

	</div>

	<div class="row mt-2">
		<div class="col-md-12" style="margin-bottom: 10px;">
			<label for="scope_of_work">Scope of Work</label><i class="hrms-asterisk">*</i>
			<textarea name="scope_of_work" id="scope_of_work" class="form-control"><?= $po->scope_of_work ?></textarea>
		</div>
	</div>
	<div class="row mt-2">
		<div class="col-md-12" style="margin-bottom: 10px;">
			<label for="payment_terms">Payment Terms</label><i class="hrms-asterisk">*</i>
			<textarea name="payment_terms" id="payment_terms" class="form-control"><?= $po->payment_terms ?></textarea>
		</div>
	</div> -->


	<div class="row mt-2">
		<div class="col-md-12">
			<label for="brif">Brief Description </label>
			<div class="form-group">
				<textarea id="bill_notes" name="brif" class="form-control po-editor"><?= isset($po->brif) ? $po->brif : '' ?></textarea>
			</div>
		</div>
	</div>

	<div class="row mt-2">
		<div class="col-md-12">
			<label for="cterms">Commercial Terms </label>
			<div class="form-group">
				<textarea id="bill_notes" name="cterms" class="form-control po-editor "><?= isset($po->cterms) ? $po->cterms : '' ?></textarea>
			</div>
		</div>
	</div>

	<div class="row mt-2">
		<div class="col-md-12">
			<label for="scoop">Scope of Work </label>
			<div class="form-group">
				<textarea id="bill_notes" name="scoop" class="form-control  po-editor"><?= isset($po->scoop) ? $po->scoop : '' ?></textarea>
			</div>
		</div>
	</div>
	<div class="row mt-2">
    <div class="col-md-12">
        <label for="pay_term">Payment Terms</label>
        <div class="form-group">
            <textarea id="bill_notes" name="pay_term" class="form-control  po-editor">
<?= isset($po->pay_term) ? $po->pay_term : '' ?>
            </textarea>
        </div>
    </div>
</div>

	<div class="row mt-2">
		<div class="col-md-12">
			<label for="para_merged">Para</label>
			<div class="form-group">
				<textarea id="bill_notes" name="para_merged" class="form-control  po-editor"><?= isset($po->paras) ? $po->paras : '' ?></textarea>
			</div>
		</div>
	</div>


<!-- 
	<div class="row mt-2">
		<div class="col-md-12">
			<label for="scoop">Scope of Work </label>
			<div class="form-group">
				<textarea id="bill_notes" name="scoop" class="form-control"><?= isset($po->scoop) ? $po->scoop : '' ?></textarea>
			</div>
		</div>
	</div>
	<div class="row mt-2">
		<div class="col-md-12">
			<label for="pay_term">Payment Terms</label>
			<div class="form-group">
				<textarea id="bill_notes" name="pay_term" class="form-control"><?= isset($po->pay_term) ? $po->pay_term : '' ?></textarea>
			</div>
		</div>
	</div>
	<div class="row mt-2">
		<div class="col-md-12">
			<label for="para_merged">Para</label>
			<div class="form-group">
				<textarea id="bill_notes" name="para_merged" class="form-control"><?= isset($po->para_merged) ? $po->para_merged : '' ?></textarea>
			</div>
		</div>
	</div> -->



	<!-- ===== ITEMS TABLE ===== -->
	<hr>
	<div class="table-responsive">
		<table class="table table-bordered">
			<thead>
				<tr>
					<th>#</th>
					<th>Product</th>
					<th>Category</th>
					<th>Item Type</th>
					<th>Brand</th>
					<th>Qty</th>
					<th>Price</th>
					<th>UOM</th>
					<th>GST</th>
					<th>Description</th>
					<th>Remark</th>
					<th>Grand Total</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody id="vendor_items_table1" class="AddItemEdit">
				<?php foreach ($items as $i => $item):
					$row = $i + 1;
					$base = $item->price * $item->qty;
					$gstAmt = ($base * $item->gst) / 100;
					$total = $base + $gstAmt;
				?>
					<tr>
						<td><?= $row ?></td>

						<td>
							<select class="form-control select22" name="product_id[]">
								<?php foreach ($all_products as $p): ?>
									<option value="<?= $p->product_id ?>"
										<?= $p->product_id == $item->product_id ? 'selected' : '' ?>>
										<?= $p->product_name ?>
									</option>
								<?php endforeach; ?>
							</select>
						</td>

						<td>
							<select class="form-control select22" name="category_id[]">
								<?php foreach ($all_categories as $c): ?>
									<option value="<?= $c->id ?>"
										<?= $c->id == $item->category_id ? 'selected' : '' ?>>
										<?= $c->name ?>
									</option>
								<?php endforeach; ?>
							</select>
						</td>

						<td>
							<select class="form-control select22" name="item_type_id[]">
								<?php foreach ($all_item_types as $t): ?>
									<option value="<?= $t->id ?>"
										<?= $t->id == $item->item_type_id ? 'selected' : '' ?>>
										<?= $t->name ?>
									</option>
								<?php endforeach; ?>
							</select>
						</td>

						<td>
							<select class="form-control select22" name="brand_id[]">
								<?php foreach ($all_brands as $b): ?>
									<option value="<?= $b->id ?>"
										<?= $b->id == $item->brand_id ? 'selected' : '' ?>>
										<?= $b->name ?>
									</option>
								<?php endforeach; ?>
							</select>
						</td>

						<td><input class="form-control qty" name="qty[]" value="<?= $item->qty ?>"></td>
						<td><input class="form-control price" name="price[]" value="<?= $item->price ?>"></td>
						<td><input class="form-control" name="uom[]" value="<?= $item->uom ?>"></td>

						<td>
							<select class="form-control gst" name="gst[]">
								<?php foreach ($get_gst as $g): ?>
									<option value="<?= $g->gst ?>"
										<?= $g->gst == $item->gst ? 'selected' : '' ?>>
										<?= $g->gst ?>%
									</option>
								<?php endforeach; ?>
							</select>
						</td>

						<td><textarea class="form-control" name="desc[]"><?= $item->description ?></textarea></td>
						<td><input class="form-control" name="remark[]" value="<?= $item->remark ?>"></td>

						<td><input class="form-control total" value="<?= number_format($total, 2) ?>" readonly></td>

						<td>
							<button type="button" class="btn btn-danger remove-input-field">
								<i class="ti-trash"></i>
							</button>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>

		</table>

		<button type="button" class="btn btn-success btn-sm" id="addButtonEdit">
			Add Item
		</button>
	</div>

</div>

<div class="modal-footer">
	<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	<button type="submit" class="btn btn-primary">Update</button>
</div>

<?php echo form_close(); ?>

<script>
	$(document).ready(function() {
		$(document).on('click', '#addButtonEdit', function() {

			// CKEDITOR.replace('brief_description');
			// CKEDITOR.replace('commercial_terms');
			// CKEDITOR.replace('scope_of_work');
			// CKEDITOR.replace('payment_terms');

			let number = $('.AddItemEdit tr').length;
			let row = number + 1;

			$('.AddItemEdit').append(`
			<tr>
				<td>${row}</td>

				<td>
					<select class="form-control select22" name="product_id[]">
						<option value="">Select</option>
						<?php foreach ($all_products as $p) { ?>
							<option value="<?= $p->product_id ?>"><?= $p->product_name ?></option>
						<?php } ?>
					</select>
				</td>

				<td>
					<select class="form-control select22" name="category_id[]">
						<option value="">Select</option>
						<?php foreach ($all_categories as $c) { ?>
							<option value="<?= $c->id ?>"><?= $c->name ?></option>
						<?php } ?>
					</select>
				</td>

				<td>
					<select class="form-control select22" name="item_type_id[]">
						<option value="">Select</option>
						<?php foreach ($all_item_types as $t) { ?>
							<option value="<?= $t->id ?>"><?= $t->name ?></option>
						<?php } ?>
					</select>
				</td>

				<td>
					<select class="form-control select22" name="brand_id[]">
						<option value="">Select</option>
						<?php foreach ($all_brands as $b) { ?>
							<option value="<?= $b->id ?>"><?= $b->name ?></option>
						<?php } ?>
					</select>
				</td>

				<td><input class="form-control qty" name="qty[]"></td>
				<td><input class="form-control price" name="price[]"></td>
				<td><input class="form-control" name="uom[]"></td>

				<td>
					<select class="form-control gst" name="gst[]">
						<option value="0">0%</option>
						<?php foreach ($get_gst as $g) { ?>
							<option value="<?= $g->gst ?>"><?= $g->gst ?>%</option>
						<?php } ?>
					</select>
				</td>

				<td><textarea class="form-control" name="desc[]"></textarea></td>
				<td><input class="form-control" name="remark[]"></td>

				<td><input class="form-control total" readonly></td>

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

		function calculateRow(row) {
			let qty = parseFloat(row.find('.qty').val()) || 0;
			let price = parseFloat(row.find('.price').val()) || 0;
			let gst = parseFloat(row.find('.gst').val()) || 0;

			let base = qty * price;
			let total = base + (base * gst / 100);

			row.find('.total').val(total.toFixed(2));
		}

		$(document).on('input change', '.qty, .price, .gst', function() {
			calculateRow($(this).closest('tr'));
		});

		$("#edit-po-form").submit(function(e) {
			e.preventDefault();
			var obj = $(this),
				action = obj.attr('name');
			$('.save').prop('disabled', true);
			$('.icon-spinner3').show();
			$.ajax({
				type: "POST",
				url: base_url + "/update_order",
				data: obj.serialize() + "&is_ajax=1&edit_type=edit_purchase_order&form=" + action,
				cache: false,
				success: function(JSON) {
					if (JSON.error != '') {
						toastr.error(JSON.error);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.save').prop('disabled', false);
						$('.icon-spinner3').hide();
					} else {
						// Close the modal after successful form submission
						$('#closee').click();

						var xin_table = $('#xin_table').dataTable({
							"bDestroy": true,
							"ajax": {
								url: "<?php echo site_url("admin/purchase/purchase_order_list") ?>",
								type: 'GET'
							},
						});
						xin_table.api().ajax.reload(function() {
							toastr.success(JSON.result);
						}, true);

						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.add-form').removeClass('in');
						$('.select2-selection__rendered').html('--Select--');
						$('.icon-spinner3').hide();
						$('#xin-form')[0].reset(); // To reset form fields
						$('.save').prop('disabled', false);
					}
				}
			});
		});
	});
	
</script>
<script>
$(document).ready(function() {
    // Remove old editors if reloading the page via AJAX
    tinymce.remove('.po-editor');

    // Initialize TinyMCE on page-specific textareas
    tinymce.init({
        selector: '.po-editor',
        height: 250,
        menubar: false,
        plugins: [
            'advlist autolink lists link charmap print preview anchor',
            'searchreplace visualblocks code fullscreen',
            'insertdatetime media table paste code help wordcount'
        ],
        toolbar: 'undo redo | formatselect | bold italic backcolor | \
                  alignleft aligncenter alignright alignjustify | \
                  bullist numlist outdent indent | removeformat | help'
    });
});
</script>
