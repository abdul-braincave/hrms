<?php
$role_resources_ids = $this->Xin_model->user_role_resource();
// if (!in_array('2902', $role_resources_ids) && !in_array('8001', $role_resources_ids)) {
// 	return;
// }

function numberToWords($number)
{
	$formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);
	return strtoupper($formatter->format($number)) . ' ONLY';
}
?>
<link href="https://fonts.googleapis.com/css2?family=Calibri&display=swap" rel="stylesheet">
<style>
	.top-bar {
		left: 0 !important;
	}

	@media (min-width: 1024px) {
		.page-wrapper {
			margin-left: 0px;
		}
	}

	.page-wrapper {
		margin-left: 0px;
	}

	.report-container {
		max-width: 8.5in;
		/* min-height: 11in; */
		margin: 20px auto;
		/* padding: 0.6in; */
		/* background: #fff; */
		/* border: 1px solid #ccc; */
		/* box-shadow: 0 5px 20px rgba(0, 0, 0, .08); */
		font-size: 11pt;
		color: #000;
	}

	/* HEADER */
	.po-header {
		display: flex;
		justify-content: space-between;
		border-bottom: 3px solid #002060;
		padding-bottom: 15px;
	}

	.company h1 {
		margin: 0;
		font-size: 24pt;
		color: #002060;
	}

	.company p {
		margin: 2px 0;
		font-size: 9.5pt;
	}

	.po-meta {
		text-align: right;
	}

	.po-meta h2 {
		margin: 0;
		font-size: 26pt;
		color: #002060;
	}

	.po-meta p {
		margin: 4px 0;
	}

	/* ADDRESS */
	.address-row {
		display: flex;
		gap: 15px;
		margin: 20px 0;
	}

	.address-box {
		width: 50%;
		border: 1px solid #000;
		padding: 10px;
	}

	.address-box h4 {
		margin: 0 0 8px;
		border-bottom: 1px solid #000;
		font-size: 11pt;
		font-weight: bold;
	}

	/* ITEMS */
	.items-table {
		width: 100%;
		border-collapse: collapse;
	}

	.items-table th,
	.items-table td {
		border: 1px solid #000;
		padding: 6px;
	}

	.items-table th {
		background: #002060;
		color: #fff;
		text-align: center;
	}

	.text-right {
		text-align: right;
	}

	.text-left {
		text-align: left;
	}

	/* TOTALS */
	.totals {
		display: flex;
		margin-top: 15px;
	}

	.total-words {
		width: 60%;
		border: 1px solid #000;
		padding: 8px;
		font-weight: bold;
	}

	.summary {
		width: 40%;
		border-collapse: collapse;
	}

	.summary td {
		border: 1px solid #000;
		padding: 6px;
		font-weight: bold;
	}

	.summary tr:last-child {
		background: #DDEBF7;
	}

	/* FOOTER */
	.footer_b {
		margin-top: 25px;
	}

	.signature-row {
		display: flex;
		margin-top: 40px;
	}

	.signature {
		width: 50%;
		text-align: center;
	}

	.signature-line {
		height: 50px;
		border-bottom: 1px solid #000;
	}
</style>

<div class="report-container">
	<div class="text-right mb-2">
		<?php if ($po->status === 'pending'): ?>
			<button class="btn btn-primary btn-xs" onclick="confirmPO()">Confirm</button>
			<button class="btn btn-danger btn-xs" onclick="rejectPO()">Reject</button>
		<?php else: ?>
			<span class="label label-<?= $po->status === 'approved' ? 'success' : 'danger' ?>">
				<?= ucfirst($po->status) ?>
			</span>
		<?php endif; ?>
	</div>


	<div class="report-container">

		<div class="po-header">
			<div class="company">
				<h1><?= $settings[0]->company_name ?></h1>
				<p><?= $settings[0]->address_1 ?>, <?= $settings[0]->city ?></p>
			</div>

			<div class="po-meta">
				<h2>PURCHASE ORDER</h2>
				<p><strong>PO No:</strong> <?= $po->po_no ?></p>
				<p><strong>Date:</strong> <?= date('d-m-Y', strtotime($po->created_at)) ?></p>
				<p><strong>Project:</strong> <?= $po->project_title ?></p>
				<p><strong>Subject:</strong> <?= $po->subject ?></p>
			</div>
		</div>

	</div>

	<div class="address-row">
		<div class="address-box">
			<h4>TO</h4>
			<strong><?= $po->supplier_name ?></strong><br>
			<?= $po->supplier_address ? nl2br($po->supplier_address) : '' ?><br>
			Tel: <?= $po->supplier_phone ?>
		</div>

		<div class="address-box">
			<h4>DELIVER TO</h4>
			<?= nl2br($po->site_add) ?>
		</div>
	</div>


	<table class="items-table">
		<thead>
			<tr>
				<th>#</th>
				<th>Description</th>
				<th>UOM</th>
				<th>Qty</th>
				<th>Price</th>
				<th>GST %</th>
				<th>GST Amt</th>
				<th>Amount</th>
			</tr>
		</thead>
		<tbody>
			<?php $i = 1; ?>
			<?php foreach ($items as $item):
				$line_total = $item->qty * $item->price;
				$gst_amt = ($line_total * $item->gst) / 100;
			?>
				<tr>
					<td><?= $i++ ?></td>
					<td class="text-left"><?= $item->product_name ?></td>
					<td><?= $item->uom ?></td>
					<td><?= $item->qty ?></td>
					<td class="text-right"><?= number_format($item->price, 2) ?></td>
					<td class="text-right"><?= number_format($item->gst, 2) ?>%</td>
					<td class="text-right"><?= number_format($gst_amt, 2) ?></td>
					<td class="text-right"><?= number_format($line_total, 2) ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>



	<?php
	$discount_amt = ($sub_total * $po->discount) / 100;
	$gst_amt = (($sub_total - $discount_amt) * 0) / 100; // adjust GST if needed
	$grand_total = ($sub_total - $discount_amt) + $gst_amt;
	?>

	<div class="totals">
		<div class="total-words">
			TOTAL IN WORDS:<br>
			<?= numberToWords($grand_total) ?>
		</div>

		<table class="summary">
			<tr>
				<td>Sub Total</td>
				<td class="text-right"><?= number_format($sub_total, 2) ?></td>
			</tr>
			<tr>
				<td>Discount (<?= number_format($po->discount, 2) ?>%)</td>
				<td class="text-right"><?= number_format($discount, 2) ?></td>
			</tr>
			<tr>
				<td>Taxable Amount</td>
				<td class="text-right"><?= number_format($taxable_amount, 2) ?></td>
			</tr>
			<tr>
				<td>Total GST</td>
				<td class="text-right"><?= number_format($gst_total, 2) ?></td>
			</tr>
			<tr>
				<td><strong>Grand Total</strong></td>
				<td class="text-right"><strong><?= number_format($grand_total, 2) ?></strong></td>
			</tr>
		</table>
	</div>

	<div class="footer_b">
		<?php if ($condition): ?>
			<strong>Terms & Conditions</strong><br>
			<?= nl2br($condition->term_description) ?>
		<?php endif; ?>
		<?= isset($po->cterms) ? $po->cterms : '' ?>
			<?= isset($po->brif) ? $po->brif : '' ?>
			<?= isset($po->scoop) ? $po->scoop : '' ?>
			<?= isset($po->pay_term) ? $po->pay_term : '' ?>
			<?= isset($po->paras) ? $po->paras : '' ?>

		<div class="signature-row">
			<div class="signature">
				<div class="signature-line">
					<?php if ($po->signature): ?>
						<img src="<?= base_url('uploads/document/signature/' . $po->signature) ?>" height="50">
					<?php endif; ?>
				</div>
				For <?= $settings[0]->company_name ?>
			</div>

			<div class="signature">
				<div class="signature-line"></div>
				Supplier Signature
			</div>
		</div>
	</div>

</div>
<script>
	// Hiding sidebar for a clean report view
	$('#toggleSidebar').hide();
	$('.sidebar').hide().removeClass('sidebar');

	function confirmPO() {
		$.ajax({
			url: "<?php echo site_url('admin/purchase/con_po'); ?>",
			type: "POST",
			data: 'jd=1&is_ajax=1&purchase_order_id=' + <?php echo $this->uri->segment(4); ?>,
			success: function(response) {
				if (response.result) {
					toastr.success(response.result);
					setTimeout(() => {
						window.location.reload();
					}, 2000);
				} else {
					toastr.error(response.error || 'An unknown error occurred.');
				}
			},
			error: function() {
				toastr.error('Could not connect to the server.');
			}
		});
	}

	function rejectPO() {
		$.ajax({
			url: "<?php echo site_url('admin/purchase/rej_po'); ?>",
			type: "POST",
			data: 'jd=1&is_ajax=1&purchase_order_id=' + <?php echo $this->uri->segment(4); ?>,
			success: function(response) {
				if (response.result) {
					toastr.success(response.result);
					setTimeout(() => {
						window.location.reload();
					}, 2000);
				} else {
					toastr.error(response.error || 'An unknown error occurred.');
				}
			},
			error: function() {
				toastr.error('Could not connect to the server.');
			}
		});
	}
</script>