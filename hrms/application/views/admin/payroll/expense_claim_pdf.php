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
		<td colspan="4" style="text-align: center;">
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
		<td colspan="4" style="text-align: center;">
			<h2>Expense Claim Form</h2>
		</td>
	</tr>






<tr>
    <td><strong>Employee Name</strong></td>
    <td></td>
    <td><strong>Employee ID</strong></td>
    <td></td>
</tr>

<tr>
    <td><strong>Department</strong></td>
    <td></td>
    <td><strong>Expense Period</strong></td>
    <td></td>
</tr>

<tr><td colspan="4"></td></tr>

<tr>
    <td><strong>Date</strong></td>
    <td colspan="2"><strong>Description</strong></td>
    <td><strong>Amount</strong></td>
</tr>

<!-- Blank Rows for Entries -->

<tr><td></td><td colspan="2"></td><td></td></tr>
<tr><td></td><td colspan="2"></td><td></td></tr>
<tr><td></td><td colspan="2"></td><td></td></tr>
<tr><td></td><td colspan="2"></td><td></td></tr>
<tr><td></td><td colspan="2"></td><td></td></tr>
<tr><td></td><td colspan="2"></td><td></td></tr>
<tr><td></td><td colspan="2"></td><td></td></tr>

<tr>
    <td colspan="3" style="text-align:right;"><strong>Total</strong></td>
    <td></td>
</tr>

<tr><td colspan="4"></td></tr>

<tr>
    <td><strong>Employee Signature</strong></td>
    <td></td>
    <td><strong>Date</strong></td>
    <td></td>
</tr>











</table>