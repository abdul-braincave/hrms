<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['product_id']) && $_GET['data'] === 'product') :
?>

	<?php
	$session = $this->session->userdata('username');
	$user_info = $this->Xin_model->read_user_info($session['user_id']);
	$product_img = !empty($product['product_img'])
		? site_url('uploads/product/' . $product['product_img'])
		: site_url('uploads/product/no-image.png');
	?>

	<!-- MODAL HEADER -->
	<div class="modal-header text-white">
		<button type="button" class="close text-white" data-dismiss="modal">
			<span>&times;</span>
		</button>
		<h4 class="modal-title">
			<?php echo ucfirst($product['product_type']) . ' Details - ' . $product['code']; ?>
		</h4>
	</div>

	<!-- MODAL BODY -->
	<div class="modal-body">

		<div class="row mb-4">

			<!-- PRODUCT IMAGE -->
			<div class="col-md-4 text-center">
				<img src="<?php echo $product_img; ?>"
					class="img-thumbnail shadow"
					style="max-height:200px;"
					alt="Product Image">
			</div>

			<!-- PRODUCT DETAILS -->
			<div class="col-md-8">
				<h4 class="font-weight-bold mb-1">
					<?php echo $product['product_name']; ?>
				</h4>
				<p class="text-muted mb-2">
					<?php echo !empty($product['product_des']) ? $product['product_des'] : '—'; ?>
				</p>
				<hr>

				<div class="row">
					<div class="col-sm-6">
						<p><strong>Company:</strong> <?php echo $product['company_name'] ?? 'N/A'; ?></p>
						<p><strong>Brand:</strong> <?php echo $product['brand'] ?? 'N/A'; ?></p>
						<p><strong>Category:</strong> <?php echo $product['category'] ?? 'N/A'; ?></p>
						<p><strong>Item Type:</strong> <?php echo $product['item_type'] ?? 'N/A'; ?></p>
						<p><strong>Price:</strong> ₹<?php echo $product['sell_p'] ?? 'N/A'; ?></p>
					</div>
					<div class="col-sm-6">
						<p><strong>STD UOM:</strong> <?php echo $product['std_uom'] ?? 'N/A'; ?></p>
						<p><strong>Base UOM:</strong> <?php echo $product['base_uom'] ?? 'N/A'; ?></p>
						<p><strong>Stock Qty:</strong> <?php echo $product['stock_qty'] ?? 'N/A'; ?></p>
						<p><strong>Safety Limit:</strong> <?php echo $product['safety_limit'] ?? 'N/A'; ?></p>
						<p><strong>Size:</strong> <?php echo $product['size'] ?? 'N/A'; ?></p>
					</div>
				</div>
			</div>
		</div>

		<!-- SUPPLIER LIST -->
		<h5 class="mb-2">
			<i class="fa fa-truck"></i> Supplier List
		</h5>

		<div class="table-responsive">
			<table class="table table-bordered table-striped table-hover">
				<thead class="thead-light">
					<tr>
						<th>#</th>
						<th>Supplier Number</th>
						<th>Supplier Name</th>
						<th>Phone</th>
						<th>Price</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($supplier_with_price)) : ?>
						<?php $i = 1;
						foreach ($supplier_with_price as $sp) : ?>
							<tr>
								<td><?php echo $i++; ?></td>
								<td><?php echo $sp->supplier_number; ?></td>
								<td><?php echo $sp->supplier_name; ?></td>
								<td><?php echo $sp->phone; ?></td>
								<td>₹<?php echo $sp->supplier_item_price; ?></td>
							</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr>
							<td colspan="5" class="text-center text-muted">
								No supplier data found
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

	</div>

	<!-- MODAL FOOTER -->
	<div class="modal-footer">
		<button type="button" class="btn btn-secondary" data-dismiss="modal">
			<i class="fa fa-times"></i> Close
		</button>
	</div>

<?php endif; ?>
