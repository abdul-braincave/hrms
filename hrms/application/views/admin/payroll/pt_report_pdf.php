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
		<td colspan="27" style="text-align: center;">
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
		<td colspan="27" style="text-align: center;">
			<h2>PT REPORT </h2>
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


	<table border="1" cellspacing_SOCIAL="0" cellpadding="6" style="border-collapse:collapse; width:100%; font-family:Arial; font-size:13px;">

		<tr style="background:#d9d9d9; font-weight:bold; text-align:center;">
			<td><strong>S. No</strong></td>
			<td><strong>Employee Name</strong></td>
			<td><strong>Employee ID</strong></td>
			<td><strong>Month</strong></td>
			<td><strong>Year</strong></td>
			<td><strong>Batch</strong></td>
			<td><strong>Actual Gross (₹)</strong></td>
			<td><strong>Earned Gross (₹)</strong></td>
			<td><strong>Profession Tax (₹)</strong></td>
			<td><strong>State</strong></td>
			<td><strong>Department</strong></td>
		</tr>



		<tr>
			<td>1</td>
			<td>Abhrajit Saha</td>
			<td>EC059</td>
			<td>May</td>
			<td>2025</td>
			<td>Full Time Batch</td>
			<td>33,420.00</td>
			<td>33,420.00</td>
			<td>150.00</td>
			<td>West Bengal</td>
			<td>Mechanical</td>
		</tr>

		<tr>
			<td>2</td>
			<td>Animesh Manna</td>
			<td>EC006</td>
			<td>May</td>
			<td>2025</td>
			<td>Full Time Batch</td>
			<td>43,300.00</td>
			<td>43,300.00</td>
			<td>200.00</td>
			<td>West Bengal</td>
			<td>IT</td>
		</tr>

		<tr>
			<td>3</td>
			<td>Anindya Lahiri</td>
			<td>CC010</td>
			<td>May</td>
			<td>2025</td>
			<td>Full Time Batch</td>
			<td>38,870.00</td>
			<td>38,870.00</td>
			<td>150.00</td>
			<td>West Bengal</td>
			<td>Civil</td>
		</tr>

		<tr>
			<td>4</td>
			<td>Anirban Choudhury</td>
			<td>EC073</td>
			<td>May</td>
			<td>2025</td>
			<td>Full Time Batch</td>
			<td>22,580.00</td>
			<td>21,975.44</td>
			<td>130.00</td>
			<td>West Bengal</td>
			<td>Electrical</td>
		</tr>
		<tr>
			<td colspan="6"><strong>Total</strong></td>
			<td><strong>165,030.00</strong></td>
			<td><strong>1,237.72</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong></strong></td>
			<td><strong></strong></td>
		</tr>



	</table>












</table>