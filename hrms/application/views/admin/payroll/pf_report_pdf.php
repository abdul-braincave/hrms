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
			<h2>PF REPORT </h2>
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
			<td><strong>Gender</strong></td>
			<td><strong>Month</strong></td>
			<td><strong>Year</strong></td>
			<td><strong>UAN</strong></td>
			<td><strong>LOP Days</strong></td>
			<td><strong>PF Number</strong></td>
			<td><strong>Gross (₹)</strong></td>
			<td><strong>Basic Pay (₹)</strong></td>
			<td><strong>Earned Basic (₹)</strong></td>
			<td><strong>Employee Contribution (EE) (₹)</strong></td>
			<td><strong>Employer Contribution (ER) (₹)</strong></td>
			<td><strong>EPF (₹)</strong></td>
			<td><strong>EPS (₹)</strong></td>
			<td><strong>EDLI @ 0.50% (₹)</strong></td>
			<td><strong>EPF Admin Charges @ 0.50% (₹)</strong></td>
			<td><strong>VPF (₹)</strong></td>
			<td><strong>Total Payable (₹)</strong></td>
			<td><strong>Department</strong></td>
		</tr>
        

		<tr>
			<td>1</td>
			<td>Abhrajit Saha</td>
			<td>EC059</td>
			<td>Male</td>
			<td>May</td>
			<td>2025</td>
			<td>1018 6426 8501</td>
			<td>0</td>
			<td>WB/CAL/2345018/000/0010248</td>
			<td>33,420.00</td>
			<td>6,685.00</td>
			<td>6,685.00</td>
			<td>802.20</td>
			<td>802.20</td>
			<td>245.34</td>
			<td>556.86</td>
			<td>0.00</td>
			<td>0.00</td>
			<td></td>
			<td>1,604.40</td>
			<td>Mechanical</td>
		</tr>

		<tr>
			<td>2</td>
			<td>Amit Chakraborty</td>
			<td>EC063</td>
			<td>Male</td>
			<td>May</td>
			<td>2025</td>
			<td>1002 4313 7045</td>
			<td>0</td>
			<td>WB/CAL/2345018/000/0010252</td>
			<td>97,745.00</td>
			<td>19,549.00</td>
			<td>19,549.00</td>
			<td>2,345.88</td>
			<td>2,345.88</td>
			<td>1,096.38</td>
			<td>1,249.50</td>
			<td>0.00</td>
			<td>0.00</td>
			<td></td>
			<td>4,691.76</td>
			<td>Process & Utility</td>
		</tr>

		<tr>
			<td>3</td>
			<td>Animesh Manna</td>
			<td>EC006</td>
			<td>Male</td>
			<td>May</td>
			<td>2025</td>
			<td>1000 8504 0994</td>
			<td>0</td>
			<td>WB/CAL/2345018/000/0010008</td>
			<td>43,300.00</td>
			<td>8,660.00</td>
			<td>8,660.00</td>
			<td>1,039.20</td>
			<td>1,039.20</td>
			<td>317.82</td>
			<td>721.38</td>
			<td>0.00</td>
			<td>0.00</td>
			<td></td>
			<td>2,078.40</td>
			<td>IT</td>
		</tr>
        <tr>
			<td colspan="9"><strong>Total</strong></td>
			<td><strong>165,030.00</strong></td>
			<td><strong>1,237.72</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong>5363.82</strong></td>
			<td><strong></strong></td>
		</tr>

		

	</table>












</table>