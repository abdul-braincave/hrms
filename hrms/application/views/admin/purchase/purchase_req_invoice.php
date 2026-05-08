<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Purchase Requisition</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

	<style>
		body {
			font-family: Arial, sans-serif;
			font-size: 14px;
			margin: 0;
			padding: 0;
			background-color: #fff;
			/* White background for PDF */
		}

		.report-container {
			max-width: 800px;
			margin: 20px auto;
			padding: 30px;
		}

		/* --- START: HEADER CORRECTION --- */
		.report-header-table {
			width: 100%;
			border-bottom: 2px solid #000;
			padding-bottom: 15px;
		}

		.company-info,
		.pr-info {
			vertical-align: top;
		}

		.pr-info {
			text-align: right;
		}

		/* --- END: HEADER CORRECTION --- */

		.company-details {
			line-height: 1.4;
		}

		.company-details h4 {
			margin-top: 0;
			margin-bottom: 5px;
			font-weight: bold;
		}

		.pr-info h2 {
			margin: 0;
			font-size: 28px;
			font-weight: bold;
		}

		.pr-info p {
			margin: 2px 0;
		}

		.status-badge {
			font-weight: bold;
			padding: 5px 10px;
			border-radius: 4px;
			color: #fff;
		}

		.status-approved {
			background-color: #28a745;
		}

		.status-rejected {
			background-color: #dc3545;
		}

		.status-pending {
			background-color: #ffc107;
			color: #000;
		}

		.items-table {
			width: 100%;
			border-collapse: collapse;
			margin-top: 20px;
		}

		.items-table thead th {
			background-color: #f2f2f2;
			text-align: left;
			padding: 10px;
			border: 1px solid #ddd;
		}

		.items-table tbody td {
			padding: 10px;
			border: 1px solid #ddd;
		}

		.items-table tfoot td {
			padding: 10px;
			font-weight: bold;
			border: 1px solid #ddd;
		}

		.items-table .text-right {
			text-align: right;
		}

		/* --- START: SIGNATURE CORRECTION --- */
		.signature-section-table {
			width: 100%;
			margin-top: 60px;
			/* Increased margin for space */
		}

		.signature-block {
			text-align: center;
		}

		.signature-block strong {
			display: block;
			margin-top: 5px;
		}

		.signature-block p {
			margin: 2px 0;
		}

		.signature-line {
			border-bottom: 1px solid #000;
			margin: 0 auto 5px auto;
			width: 80%;
			height: 60px;
		}

		.signature-line img {
			max-width: 150px;
			/* Fixed width for signature */
			max-height: 50px;
		}

		/* --- END: SIGNATURE CORRECTION --- */
	</style>
</head>

<body>
	<div class="report-container">
		<table class="report-header-table">
			<tr>
				<td class="company-info">
					<img src="<?php echo base_url('/uploads/company/' . $c_logo) ?>" width="120px" alt="<?php echo $c_name ?> Logo">
					<div class="company-details mt-3">
						<h4><?php echo $c_name; ?></h4>
						<?php echo $c_address1; ?><br>
						<?php echo $c_address2; ?><br>
						<?php echo $c_city . ' ' . $c_state . ' -' . $c_zipcode;  ?><br>
						Phone: <?php echo $c_number; ?><br>
						Email: <?php echo $c_email ?>
					</div>
				</td>
				<td class="pr-info">
					<h2>PURCHASE REQUISITION</h2>
					<p><strong>Document No:</strong> <?php echo $invoice_no; ?></p>
					<p><strong>Date of Request:</strong> <?php echo $required_date; ?></p>
				</td>
			</tr>
		</table>

		<h5 class="mt-4">Requisition Items</h5>
		<table class="items-table">
			<thead>
				<tr>
					<th>SL No</th>
					<th>Material Name</th>
					<th>Remark</th>
					<th class="text-right">QTY</th>
					<th class="text-right">QTY Issue</th>
					<th>UOM</th>
					<th class="text-right">Unit Price</th>
					<th class="text-right">Total Price</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$sr = 0;
				$grand_total = 0;
				foreach ($product as $item) {
					$line_total = $item->cost_price * $item->qty;
					$grand_total += $line_total;
				?>
					<tr>
						<td><?php echo ++$sr; ?></td>
						<td><?php echo $item->product_name; ?></td>
						<td><?php echo $item->remark ?? '---'; ?></td>
						<td class="text-right"><?php echo $item->qty; ?></td>
						<td class="text-right"><?php echo $item->apr; ?></td>
						<td><?php echo $item->std_uom; ?></td>
						<td class="text-right"><?php echo number_format($item->cost_price, 2); ?></td>
						<td class="text-right"><?php echo number_format($line_total, 2); ?></td>
					</tr>
				<?php } ?>
			</tbody>
			<tfoot>
				<tr>
					<td colspan="7" class="text-right"><strong>Grand Total</strong></td>
					<td class="text-right"><strong><?php echo number_format($grand_total, 2); ?></strong></td>
				</tr>
			</tfoot>
		</table>

		<table class="signature-section-table">
			<tr>
				<td width="50%">
					<div class="signature-block">
						<div class="signature-line">
							<?php
							// 1. Define the full server path to the image
							$employee_sign_path = FCPATH . 'uploads/document/signature/' . $employee_sign;

							// 2. Check if the filename is not empty AND the file exists
							if (!empty($employee_sign) && file_exists($employee_sign_path)) {
								// 3. If it exists, create the img tag
								echo '<img src="' . base_url('/uploads/document/signature/' . $employee_sign) . '">';
							}
							?>
						</div>
						<strong>Requested By</strong>
						<p><?php echo $client_company_name; ?></p>
						<p>Date: <?php echo $required_date; ?></p>
					</div>
				</td>
				<td width="50%">
					<div class="signature-block">
						<div class="signature-line">
							<?php
							// 1. Define the full server path to the image
							$approved_by_sign_path = FCPATH . 'uploads/document/signature/' . $signature;

							// 2. Check if the filename is not empty AND the file exists
							if (!empty($app_by) && !empty($signature) && file_exists($approved_by_sign_path)) {
								// 3. If it exists, create the img tag
								echo '<img src="' . base_url('/uploads/document/signature/' . $signature) . '">';
							}
							?>
						</div>
						<strong>Approved By</strong>
						<p><?php echo !empty($app_by) ? $app_by : '________________'; ?></p>
						<p>Date: <?php echo !empty($app_by) ? $required_date : '________________'; ?></p>
					</div>
				</td>
			</tr>
		</table>
	</div>
</body>

</html>
