<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
	.table thead th {
		background-color: #f8f9fa;
		font-weight: bold;
	}

	.account-row {
		cursor: pointer;
		background: #f1f1f1;
		font-weight: 600;
	}

	.sub-row td {
		padding-left: 40px;
	}

	.total-row {
		font-weight: bold;
		background: #e9ecef;
	}

	.negative {
		color: red;
	}

	.toggle-icon {
		margin-right: 8px;
		transition: transform 0.2s;
	}

	.rotate {
		transform: rotate(90deg);
	}
</style>

<div class="container">
	<h4 class="mb-4">Financial Report</h4>

	<table class="table table-bordered table-hover">
		<thead>
			<tr>
				<th>Account</th>
				<th>Debit</th>
				<th>Credit</th>
				<th>Balance</th>
			</tr>
		</thead>
		<tbody>
			<!-- Account Row -->
			<tr class="account-row" data-bs-toggle="collapse" data-bs-target="#taxPaid">
				<td>
					<i class="bi bi-caret-right-fill toggle-icon"></i>
					131000 Tax Paid
				</td>
				<td>₹12,435.00</td>
				<td>₹4.50</td>
				<td>₹12,430.50</td>
			</tr>

			<!-- Collapsible Details -->
			<tr class="collapse" id="taxPaid">
				<td colspan="4" class="p-0">
					<table class="table mb-0">
						<tbody>
							<tr class="sub-row">
								<td>Initial Balance</td>
								<td>₹12,000.00</td>
								<td>₹0.00</td>
								<td>₹12,000.00</td>
							</tr>
							<tr class="sub-row">
								<td>BILL/2025/08/0001 (Ready Mat)</td>
								<td>₹4.50</td>
								<td>₹0.00</td>
								<td>₹12,004.50</td>
							</tr>
							<tr class="sub-row">
								<td>BILL/2025/08/0003 (Wood Corner)</td>
								<td>₹430.50</td>
								<td>₹0.00</td>
								<td>₹12,435.00</td>
							</tr>
							<tr class="sub-row">
								<td>RBILL/2025/08/0001 (Ready Mat)</td>
								<td>₹0.00</td>
								<td>₹4.50</td>
								<td>₹12,430.50</td>
							</tr>
							<tr class="total-row">
								<td>Total 131000 Tax Paid</td>
								<td>₹12,435.00</td>
								<td>₹4.50</td>
								<td>₹12,430.50</td>
							</tr>
						</tbody>
					</table>
				</td>
			</tr>

			<!-- Another Main Account -->
			<tr>
				<td>211000 Account Payable</td>
				<td>₹656.77</td>
				<td>₹97,682.27</td>
				<td class="negative">-97,025.50</td>
			</tr>

			<tr>
				<td>212000 Deferred Revenue</td>
				<td>₹1,290.00</td>
				<td>₹3,720.00</td>
				<td class="negative">-2,430.00</td>
			</tr>

			<tr>
				<td>230000 Salary Payable</td>
				<td>₹0.00</td>
				<td>₹1,500.00</td>
				<td class="negative">-1,500.00</td>
			</tr>

		</tbody>
	</table>
</div>

<script>
	// Toggle arrow rotation
	$('.account-row').click(function() {
		$('.toggle-icon').css('transform', 'rotate(90deg)');
	});
</script>