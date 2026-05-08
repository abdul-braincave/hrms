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
		<td colspan="6" style="text-align: center;">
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
		<td colspan="6" style="text-align: center;">
			<h2> PAYMENT ADVICE </h2>
		</td>
	</tr>
	<table style="padding: 5px 5px;">
		<tr>
			<td>NAME OF SUPPLIER/CONTRCTOR</td>
			<td>MECVITECH Engineering & Consultants Pvt Ltd</td>

		</tr>
		<tr>
			<td>GSTIN NO</td>
			<td>19AAECJ3310K1ZM</td>
		</tr>
		<tr>
			<td>AEC WORK ORDER NO</td>
			<td>AEC/SO/25-26/011</td>
		</tr>
		<tr>
			<td>BILL NO</td>
			<td>AKRVS/25108/25-26/RA-2</td>
		</tr>
		<tr>
			<td>BILL DATE</td>
			<td>9/21/2025</td>
		</tr>
	</table>

	<tr>
		<td style="text-align:center; width: 10%;">A</td>
		<td style="text-align:center; width: 10%;">SL NO</td>
		<td style="text-align:center; width: 40%;">PARTICULAR</td>
		<!-- <td><?= $monthly_working_day ?></td> -->
		<td style="text-align:center; width: 15%;">AMOUNT</td>
		<td style="text-align:center; width: 10%;">RATE OF TAX</td>
		<td style="text-align:center; width: 15%;">AMOUNT</td>
	</tr>
	<tr>
		<td></td>
		<td>1</td>
		<td>Design & Engineering services for Tank project at Jharsuguda 30% of 759868</td>
		<td>227,960.00</td>
		<td></td>

		<td></td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td><b>CGST</b></td>
		<td>0%</td>
		<td></td>
		<td>-</td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td><b>SGST</b></td>
		<td>0%</td>
		<td></td>
		<td>-</td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td><b>IGST</b></td>
		<td>18%</td>
		<td></td>
		<td>-</td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td><b>TOTAL AMOUT WITH TAX</b></td>
		<td></td>
		<td></td>
		<td>227,960.00</td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
	</tr>


	<tr>
		<td style="text-align:center;">B</td>
		<td></td>
		<td>LESS DEDUCTION & OTHER LEVIES</td>
		<td></td>
		<td></td>
		<td></td>
	</tr>

	<tr>
		<td></td>
		<td>1</td>
		<td>Income Tax</td>
		<td>10%</td>
		<td></td>
		<td>22,796.00</td>
	</tr>

	<tr>
		<td></td>
		<td>2</td>
		<td>Adjustment of mobilisation advance</td>
		<td></td>
		<td></td>
		<td></td>
	</tr>

	<tr>
		<td></td>
		<td>3</td>
		<td>Adjustment of Retention Money</td>
		<td></td>
		<td></td>
		<td></td>
	</tr>

	<tr>
		<td></td>
		<td colspan="4" style="text-align:right;"><b>TOTAL RECOVERY</b></td>
		<td><b>22,796.00</b></td>
	</tr>

	<!-- SECTION C -->
	<tr>
		<td style="text-align:center;">C</td>
		<td colspan="5"><b>OTHER DEDUCTION</b></td>
	</tr>

	<tr>
		<td></td>
		<td colspan="4" style="text-align:right;"><b>TOTAL OTHER RECOVERY</b></td>
		<td></td>
	</tr>

	<!-- SECTION D -->
	<tr>
		<td style="text-align:center;">D</td>
		<td colspan="4"><b>NET PAYABLE A - (B + C)</b></td>
		<td><b>205,164.00</b></td>
	</tr>

	<tr>
		<td></td>
		<td colspan="5">
			<b>Amount in Words:</b> (Two Lakhs Five Thousand One Hundred Sixty Four Only)
		</td>
	</tr>

	<!-- SIGNATURES -->
	<tr>
		<td colspan="6" style="height:30px;"></td>
	</tr>
	<table>
		<tr>
			<td width: 50%; style="font-weight:bold;height:30px; text-align:center;">Checked & Verified By</td>
			<td width: 50%; style="font-weight:bold;height:30px; text-align:center;">Approved By</td>
		</tr>
	</table>







</table>