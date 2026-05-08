<style>
	.header-table td {
		border: none;
		font-size: 5pt;
	}

	.main-table,
	.main-table tr,
	.main-table td {
		border: 1px solid black;
		padding: 5px;
		font-size: 10px;
	}

	table>tr>.sign {
		height: 2cm;
	}
</style>

<!-- HEADER SECTION -->
<!-- <table class="header-table">
	<tr>
		<td style="text-align:left; width: 33%;">Employee pay summary for the month of <?= $pay_summary_month ?></td>
		<td style="text-align:center; width: 34%;"></td>
		<td style="text-align:right; width: 33%;">Date of Payment: <?= $payment_date ?></td>
	</tr>
</table> -->
<br><br>

<!-- MAIN TABLE -->
<table class="main-table">
	<tr>
		<td colspan="16" style="text-align: center;">
			<h2 class="company-title">AKRIVIS ENGINEERING & CONSTRUCTION PVT LTD</h2>

			<p class="company-details">
				Corporate Office: Mani Casadona,<br>
				East Tower, 3rd Floor, Office -3ES5,<br>
				Plot No – 11F/04 Action Area – II/F,<br>
				New Town, Kolkata – 700156, West Bengal, India<br>
				GSTIN NO 19AAVCA8476A1Z6
			</p>
		</td>
	</tr>
	<tr>
		<td colspan="16" style="text-align: center;">
			<h2>Amount Payable Details </h2>
		</td>
	</tr>


	<!-- <tr>
		<td style="text-align:center; width: 10%;">A</td>
		<td style="text-align:center; width: 10%;">SL NO</td>
		<td style="text-align:center; width: 40%;">PARTICULAR</td>
		<td style="text-align:center; width: 15%;">AMOUNT</td>
		<td style="text-align:center; width: 10%;">RATE OF TAX</td>
		<td style="text-align:center; width: 15%;">AMOUNT</td>
	</tr> -->
	<tr>
		<td><strong>NAME OF SUPPLIERS</strong></td>
		<td><strong>PO NO</strong></td>
		<td><strong>DATE</strong></td>
		<td><strong>TAX INVOICE NO</strong></td>
		<td><strong>DATE</strong></td>
		<td><strong>DESCRIPTION</strong></td>
		<td><strong>PERIOD</strong></td>
		<td><strong>BASE VALUE</strong></td>
		<td><strong>IGST</strong></td>
		<td><strong>CGST</strong></td>
		<td><strong>SGST</strong></td>
		<td><strong>GROSS VALUE</strong></td>
		<td><strong>TDS</strong></td>
		<td><strong>PAYABLE VALUE</strong></td>
		<td><strong>PAID</strong></td>
		<td><strong>BALANCE</strong></td>
	</tr>

	<tr>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
	</tr>












</table>