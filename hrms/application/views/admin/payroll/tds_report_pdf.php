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
			<h2>TDS REPORT </h2>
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
			<td><strong>PAN</strong></td>
			<td><strong>Month</strong></td>
			<td><strong>Year</strong></td>
			<td><strong>Income Tax (₹)</strong></td>
			<td><strong>Surcharge (₹)</strong></td>
			<td><strong>CESS (₹)</strong></td>
			<td><strong>TDS (₹)</strong></td>
			<td><strong>Batch</strong></td>
			<td><strong>Department</strong></td>
		</tr>





		<tr>
			<td>1</td>
			<td>Anindya Lahiri</td>
			<td>CC010</td>
			<td>AGSPL4092R</td>
			<td>May</td>
			<td>2025</td>
			<td>3,872.00</td>
			<td>0.00</td>
			<td>0.00</td>
			<td>3,872.00</td>
			<td>Full Time Batch</td>
			<td>Civil</td>
		</tr>

		<tr>
			<td>2</td>
			<td>Ranjan Das Gupta</td>
			<td>CC020</td>
			<td>ACSPD1142Q</td>
			<td>May</td>
			<td>2025</td>
			<td>3,185.00</td>
			<td>0.00</td>
			<td>0.00</td>
			<td>3,185.00</td>
			<td>Full Time Batch</td>
			<td>Mechanical</td>
		</tr>

		<tr>
			<td>3</td>
			<td>Samrat Roy Chowdhury</td>
			<td>EC002</td>
			<td>AJLPR3580Q</td>
			<td>May</td>
			<td>2025</td>
			<td>63,585.00</td>
			<td>0.00</td>
			<td>2,543.40</td>
			<td>66,128.40</td>
			<td>Full Time Batch</td>
			<td>Managment</td>
		</tr>

		<tr>
			<td>4</td>
			<td>Sandipan Daw</td>
			<td>EC001</td>
			<td>AELPD3705Q</td>
			<td>May</td>
			<td>2025</td>
			<td>63,585.00</td>
			<td>0.00</td>
			<td>2,543.40</td>
			<td>66,128.40</td>
			<td>Full Time Batch</td>
			<td>Managment</td>
		</tr>

		<tr>
			<td>5</td>
			<td>Saumendra Gupta</td>
			<td>CC016</td>
			<td>ADQPG6245G</td>
			<td>May</td>
			<td>2025</td>
			<td>12,480.00</td>
			<td>0.00</td>
			<td>0.00</td>
			<td>12,480.00</td>
			<td>Full Time Batch</td>
			<td>Electrical & Instrumentation</td>
		</tr>

		<tr>
			<td>6</td>
			<td>Saurav Mazumdar</td>
			<td>EC051</td>
			<td>AFDPM9656E</td>
			<td>May</td>
			<td>2025</td>
			<td>45,694.38</td>
			<td>0.00</td>
			<td>1,827.78</td>
			<td>47,522.16</td>
			<td>Full Time Batch</td>
			<td>Process & Utility</td>
		</tr>

		<tr>
			<td>7</td>
			<td>Sujit Kumar Sasmal</td>
			<td>EC003</td>
			<td>CGYPS3022C</td>
			<td>May</td>
			<td>2025</td>
			<td>7,962.50</td>
			<td>0.00</td>
			<td>318.50</td>
			<td>8,281.00</td>
			<td>Full Time Batch</td>
			<td>Electrical</td>
		</tr>

		<tr>
			<td colspan="6"><strong>Total</strong></td>
			<td><strong>200,363.88</strong></td>
			<td><strong>0.00</strong></td>
			<td><strong>7,233.08</strong></td>
			<td><strong>207,596.96</strong></td>
			<td></td>
			<td></td>
		</tr>



	</table>












</table>