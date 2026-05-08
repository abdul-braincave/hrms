<style>
	.page-wrapper {
		margin-left: 0 !important;
	}

	.top-bar {
		left: 0 !important;
	}

	.report-container {
		max-width: 900px;
		margin: 20px auto;
		padding: 25px;
		background: #fff;
		border: 1px solid #ddd;
		font-family: Arial;
	}

	.header-section {
		display: flex;
		justify-content: space-between;
	}

	.company-info h3 {
		margin-bottom: 5px;
	}

	table td,
	table th {
		padding: 8px;
		border: 1px solid #ddd;
	}

	table {
		width: 100%;
		border-collapse: collapse;
		margin-top: 20px;
	}

	.text-right {
		text-align: right;
	}

	.title {
		font-size: 24px;
		font-weight: bold;
		text-align: right;
		/* margin-bottom: 10px; */
	}

	.status-box {
		padding: 2px 4px;
		border-radius: 4px;
		font-weight: bold;
		display: inline-block;
		margin-top: 10px;
	}

	.status-pending {
		background: #ffc107;
		color: black;
	}

	.status-approved {
		background: #28a745;
		color: white;
	}

	.status-rejected {
		background: #dc3545;
		color: white;
	}

	.signature-section {
		padding-top: 40px;
		margin-top: 20px;
		border-top: 1px solid #eee;
	}

	.signature-block {
		text-align: center;
	}

	.signature-line {
		border-bottom: 1px solid #000;
		margin: 50px auto 5px auto;
		width: 70%;
	}
</style>

<div class="report-container">
	<!-- Header -->
	<div class="header-section">
		<div>
			<img src="<?= base_url('/uploads/logo/' . $c_logo) ?>" width="120">
			<h3><?= $c_name ?></h3>
			<p><?= $c_address1 ?><br>
				<?= $c_city ?> <?= $c_state ?> - <?= $c_zipcode ?><br>
				Phone: <?= $c_number ?><br>
				Email: <?= $c_email ?></p>
		</div>

		<div>
			<div class="title">RFQ</div>
			<p>
				<?= ucfirst($supplier->supplier_name) ?> (<?= $supplier->supplier_number ?>)<br>
				<?= $supplier->address ?>,<br>
				Pincode: <?= $supplier->pincode ?><br>
				Phone: <?= $supplier->phone ?><br>
				Email: <?= $supplier->email_id ?>
			</p>
			<?php if ($rfq->status == 'approved') { ?>
				<div><strong>Approved By:</strong> <?= $status_changed_by_name ?></div>
				<div><strong>Approved Date:</strong> <?= date('d-M-Y', strtotime($rfq->status_changed_date)) ?></div>
			<?php } else if ($rfq->status == 'reject') { ?>
				<div><strong>Rejected By:</strong> <?= $status_changed_by_name ?></div>
				<div><strong>Rejected Date:</strong> <?= date('d-M-Y', strtotime($rfq->status_changed_date)) ?></div>
			<?php } ?>
			<br>
			<div><strong>Status:</strong>
				<?php if ($rfq->status == "approved") { ?>
					<span class="status-box status-approved">Approved</span>
				<?php } elseif ($rfq->status == "reject") { ?>
					<span class="status-box status-rejected">Rejected</span>
				<?php } else { ?>
					<span class="status-box status-pending">Pending</span>
				<?php } ?>
			</div>
			<?php if ($rfq->status == 'pending') { ?>

				<button type="button" class="btn btn-success waves-effect waves-light icon-btn btn-xs" onclick="approve(<?= $rfq->id ?>)">
					Approve
				</button>

				<button type="button" class="btn btn-danger waves-effect waves-light icon-btn btn-xs" onclick="reject(<?= $rfq->id ?>)">
					Reject
				</button>

			<?php } ?>


		</div>
	</div>

	<hr>

	<!-- ITEM TABLE -->
	<h4>PR Items</h4>

	<table>
		<thead>
			<tr>
				<th>Sl</th>
				<th>Product</th>
				<th>Brand</th>
				<th>Description</th>
				<th>Remark</th>
				<th>Qty</th>
				<th>Price</th>
				<th>UOM</th>
				<th>Total</th>
			</tr>
		</thead>
		<tbody>
			<?php $i = 0;
			$grand_total = 0;
			foreach ($products as $item) { ?>
				<tr>
					<td><?= ++$i ?></td>
					<td><?= $item->product_name ?></td>
					<td><?= $item->brand_name ?></td>
					<td><?= $item->description ?></td>
					<td><?= $item->remark ?></td>
					<td class="text-right"><?= $item->qty ?></td>
					<td class="text-right"><?= number_format((float)$item->price, 2, '.', '') ?></td>
					<td><?= $item->uom ?></td>
					<td class="text-right"><?= number_format((float)($item->price * $item->qty), 2, '.', '') ?></td>
				</tr>
				<?php $grand_total += $item->price * $item->qty; ?>
			<?php } ?>
			<tr>
				<td colspan="8" class="text-right"><strong>Grand Total</strong></td>
				<td class="text-right"><strong><?= number_format((float)$grand_total, 2, '.', '') ?></strong></td>
			</tr>
		</tbody>
	</table>
	<div class="signature-section">
		<div class="row align-items-end">
			<div class="col-6">
				<div class="signature-block">
					<div class="signature-line"><?php echo !empty($created_signature) ? '<img src="' . base_url('/uploads/document/signature/' . $created_signature) . '" style="max-width:50%">' : ''; ?></div>
					<strong>Requested By</strong>
					<p><?php echo $created_by; ?></p>
					<p>Date: <?php echo  date('d-M-Y', strtotime($rfq->created_at)) ?></p>
				</div>
			</div>
			<div class="col-6">
				<div class="signature-block">
					<div class="signature-line"><?php echo $rfq->status != 'pending' ? '<img src="' . base_url('/uploads/document/signature/' . $status_changed_signature) . '" style="max-width:50%">' : ''; ?></div>
					<strong> <?php echo $rfq->status == 'reject' ? 'Rejected By' : 'Approved By' ?></strong>
					<p><?php echo !empty($status_changed_by_name) ? $status_changed_by_name : '________________'; ?></p>
					<p>Date: <?php echo !empty($status_changed_by_name) ? date('d-M-Y', strtotime($rfq->status_changed_date)) : '________________'; ?></p>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
	$('#toggleSidebar').hide();
	$('.sidebar').hide().removeClass('sidebar');

	function approve(rfq_id) {
		$.ajax({
			url: "<?= site_url('admin/purchase/approve_rfq') ?>",
			type: "POST",
			data: {
				rfq_id: rfq_id,
				is_ajax: 1
			},
			success: function(response) {
				if (response.result) {
					toastr.success(response.result);
					setTimeout(() => {
						window.location.reload();
					}, 2000);
				} else if (response.error) {
					toastr.error(response.error);
				} else {
					toastr.error("Unknown error occurred.");
				}
			},
			error: function() {
				toastr.error("Server connection failed.");
			}
		});
	}

	function reject(rfq_id) {
		$.ajax({
			url: "<?= site_url('admin/purchase/reject_rfq') ?>",
			type: "POST",
			data: {
				rfq_id: rfq_id,
				is_ajax: 1
			},
			success: function(response) {
				if (response.result) {
					toastr.success(response.result);
					setTimeout(() => {
						window.location.reload();
					}, 2000);
				} else if (response.error) {
					toastr.error(response.error);
				} else {
					toastr.error("Unknown error occurred.");
				}
			},
			error: function() {
				toastr.error("Server connection failed.");
			}
		});
	}
</script>
