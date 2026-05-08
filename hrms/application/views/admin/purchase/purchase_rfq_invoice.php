<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<style>
		body {
			font-family: DejaVu Sans, Arial, sans-serif;
			font-size: 11px;
			color: #000;
		}

		.header-table {
			width: 100%;
			border-bottom: 2px solid #000;
			margin-bottom: 10px;
		}

		.company-name {
			font-size: 16px;
			font-weight: bold;
			text-transform: uppercase;
		}

		.company-address {
			font-size: 10px;
			line-height: 1.4;
		}

		.title {
			text-align: center;
			font-size: 14px;
			font-weight: bold;
			margin: 8px 0;
			text-transform: uppercase;
		}
		.label {
			font-weight: bold;
			width: 25%;
		}

		.info-table,
		.table {
			width: 100%;
			border-collapse: collapse;
		}

		.info-table td,
		.table th,
		.table td {
			border: 1px solid #000;
			padding: 5px;
			font-size: 10px;
		}

		.table th {
			background: #f2f2f2;
		}

		.text-right {
			text-align: right;
		}

		.text-left {
			text-align: left;
		}
		.text-center {
			text-align: center;
		}

		.total-row th {
			background: #f2f2f2;
			font-size: 11px;
		}

		/* .signature-table {
			width: 100%;
			margin-top: 40px;
			font-size: 10px;
		}

		.signature-box {
			text-align: center;
		}

		.signature-box img {
			height: 45px;
		} */


			/* ===== SIGNATURE SECTION (BOTTOM FIXED) ===== */
		.signature-wrapper {
			margin-top: 50px;
			width: 100%;
			position: absolute;
			bottom: 0;
		}

		.signature-table {
			width: 100%;
			border-collapse: collapse;
			font-size: 10px;
		}

		.signature-table td {
			width: 25%;
			text-align: center;
			vertical-align: bottom;
			padding: 10px;
		}

		.signature-line {
			/* margin-top: 10px; */
			border-top: 1px solid #000;
			padding-top: 5px;
			font-weight: bold;
		}

		.signature-table img {
			height: 45px;
			margin-bottom: 5px;
		}


	</style>
</head>

<body>

	<table class="header-table">
		<tr>
			<td width="18%">
				<img src="<?= base_url('uploads/logo/' . $c_logo) ?>" width="90">
			</td>
			<td width="42%" align="left">
				<div class="company-name"><?= $c_name ?></div>
				<div class="company-address">
					<?= $c_address1 ?> <?= $c_address2 ?><br>
					<?= $c_city ?>, <?= $c_state ?> - <?= $c_zipcode ?><br>
					<!-- Phone: <?= $c_number ?> | Email: <?= $c_email ?> -->
				</div>
			</td>
			<td width="40%" class="text-right" style="vertical-align: bottom; padding-bottom:5px;">
				<strong>Phone:</strong> <?= $c_number ?><br>
				<strong>Email:</strong> <?= $c_email ?><br>
				<!-- <strong>RFQ No:</strong> <?= $rfq->rfq_no ?><br> -->
				<!-- <strong>Date:</strong> <?= date('d-m-Y', strtotime($rfq->created_at)) ?><br> -->
				<!-- <strong>Status:</strong> <?= ucfirst($rfq->status) ?> -->
			</td>
		</tr>
	</table>

	<div class="title">Request For Quotation</div>

	<table class="info-table">
		<tr>
			<td class="label">PR No</td>
			<td><?= $pr->pr_id ?? '-' ?></td>
			<td class="label">Date:</td>
			<td><?= date('d-m-Y', strtotime($rfq->created_at)) ?></td>
		</tr>
		<tr>
			<td class="label">RFQ No:</td>
			<td><?= $rfq->rfq_no ?></td>
			<td class="label">Supplier</td>
			<td><?= $supplier->supplier_name ?? '-' ?></td>
			
		</tr>
		<tr>
			<td class="label">Location</td>
			<td><?= ucfirst($rfq->location) ?></td>
			<td class="label">Purpose</td>
			<td><?= $rfq->purpose ?? '-' ?></td>
		</tr>
	</table>

	<table class="table" style="margin-top:10px;">
		<thead>
			<tr>
				<th>Sl No</th>
				<th>Product</th>
				<th>Brand</th>
				<th>Description</th>
				<th>Qty</th>
				<th>UOM</th>
				<th>Rate</th>
				<th>Amount</th>
			</tr>
		</thead>
		<tbody>
			<?php
			$i = 1;
			$grand_total = 0;
			foreach ($products as $item):
				$amount = $item->qty * $item->price;
				$grand_total += $amount;
			?>
				<tr>
					<td class="text-center"><?= $i++ ?></td>
					<td class="text-center"><?= $item->product_name ?></td>
					<td class="text-center"><?= $item->brand_name ?></td>
					<td class="text-center"><?= $item->description ?></td>
					<td class="text-center"><?=  $item->qty ?></td>
					<td class="text-center"><?= $item->uom ?></td>
					<td class="text-center"><?= number_format($item->price, 2) ?></td>
					<td class="text-center"><?= number_format($amount, 2) ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
		<tfoot>
			<tr>
				<td colspan="7" class="text-right"><strong>Total</strong></td>
				<td class="text-center"><strong><?= number_format($grand_total, 2) ?></strong></td>
			</tr>
			<tr class="total-row">
				<th colspan="7" class="text-center">GRAND TOTAL</th>
				<th class="text-center"><?= number_format($grand_total, 2) ?></th>
			</tr>
		</tfoot>
	</table>

	<!-- <table class="signature-table">
		<tr>
			<td class="signature-box">
				<?php if ($created_signature): ?>
					<img src="<?= base_url('uploads/document/signature/' . $created_signature) ?>"><br>
				<?php endif; ?>
				<strong>Requested By</strong><br>
				<?= $created_by ?>
			</td>

			<td class="signature-box">
				<?php if ($approved_signature): ?>
					<img src="<?= base_url('uploads/document/signature/' . $approved_signature) ?>"><br>
				<?php endif; ?>
				<strong><?= $rfq->status === 'reject' ? 'Rejected By' : 'Approved By' ?></strong><br>
				<?= $approved_by_name ?? '__________' ?>
			</td>
		</tr>
	</table> -->

	<div class="signature-wrapper">
    <table class="signature-table">
        <tr>
            <td>
                <?php if ($created_signature): ?>
					<img src="<?= base_url('uploads/document/signature/' . $created_signature) ?>"><br>
				<?php endif; ?>
				<strong>Requested By</strong><br>
				<?= $created_by ?><br>
				Date: <?= date('d-m-Y', strtotime($rfq->created_at)) ?>
            </td>

            <td>
                <?php if ($verified_signature ?? false): ?>
                    <img src="<?= base_url('/uploads/document/signature/' . $verified_signature) ?>">
                <?php endif; ?>
                <div class="signature-line">Verified By</div>
                <?= $verified_name ?? '-' ?><br>
                Date: <?= $verified_date ?? '-' ?>
            </td>

            <td>
                <?php if ($level1_signature ?? false): ?>
                    <img src="<?= base_url('/uploads/document/signature/' . $level1_signature) ?>">
                <?php endif; ?>
                <div class="signature-line">Level-1 Approved</div>
                <?= $level1_name ?? '-' ?><br>
                Date: <?= $level1_date ?? '-' ?>
            </td>

            <td>
                <?php if ($final_signature ?? false): ?>
                    <img src="<?= base_url('/uploads/document/signature/' . $final_signature) ?>">
                <?php endif; ?>
                <div class="signature-line">Final Approved</div>
                <?= $final_name ?? '-' ?><br>
                Date: <?= $final_date ?? '-' ?>
            </td>
        </tr>
    </table>
</div>

</body>

</html>
