<style>
	body {
		font-family: Arial, Helvetica, sans-serif;
	}

	.main-table {
		width: 100%;
		border-collapse: collapse;
	}

	.main-table th,
	.main-table td {
		border: 1px solid #000;
		padding: 5px;
		font-size: 9px;
		text-align: center;
	}

	.company-title {
		margin: 0;
		font-size: 16px;
	}

	.company-details {
		margin: 3px 0;
		font-size: 10px;
		line-height: 1.4;
	}

	th {
		background: #d9d9d9;
		font-weight: bold;
	}

	.left {
		text-align: left;
	}

	.total-row td {
		font-weight: bold;
	}
</style>
<style>
	.header-container {
		width: 100%;
		border-bottom: 2px solid #000;
		padding-bottom: 8px;
		margin-bottom: 10px;
	}

	.header-table {
		width: 100%;
	}

	.logo {
		width: 80px;
	}

	.company-name {
		font-size: 16px;
		font-weight: bold;
	}

	.company-details {
		font-size: 11px;
		line-height: 1.5;
	}
</style>

<div class="header-container">
	<table class="header-table" cellpadding="0">
		<tr>
			<!-- Logo -->
			<td width="15%">
				<img src="<?php echo base_url('uploads/company/logo.png'); ?>" class="logo">
			</td>

			<!-- Company Details -->
			<td width="85%">
				<div class="company-name">
					AKRIVIS Engineering & Construction Private Limited.
				</div>

				<div class="company-details">
					Mani Casadona, East Tower, 3rd Floor, Office – 3E5S, Plot No. IIF/04, Action Area – IIF,<br>
					New Town, Kolkata - 700156<br>
					Phone : +6583157649 | Email : info@akrivisengineering.com
				</div>
			</td>
		</tr>
	</table>
</div>



<table class="main-table">

	<!-- COMPANY HEADER -->
	<!-- <tr>
		<td colspan="21" style="text-align:center;">
			<h2 class="company-title">AKRIVIS ENGINEERING & CONSTRUCTION PVT LTD</h2>

			<p class="company-details">
				Corporate Office: Mani Casadona,<br>
				East Tower, 3rd Floor, Office -3ES5,<br>
				Plot No – 11F/04 Action Area – II/F,<br>
				New Town, Kolkata – 700156, West Bengal, India<br>
				GSTIN NO 19AAVCA8476A1Z6
			</p>
		</td>
	</tr> -->

	<tr>
		<td colspan="21" style="text-align:center;">
			<h2>PF REPORT</h2>
		</td>
	</tr>


	<!-- HEADER -->
	<tr>
		<th>S. No</th>
		<th>Employee Name</th>
		<th>Employee ID</th>
		<th>Gender</th>
		<th>Month</th>
		<th>Year</th>
		<th>UAN</th>
		<th>LOP Days</th>
		<th>PF Number</th>
		<th>Gross (₹)</th>
		<th>Basic Pay (₹)</th>
		<th>Earned Basic (₹)</th>
		<th>Employee Contribution (EE) (₹)</th>
		<th>Employer Contribution (ER) (₹)</th>
		<th>EPF (₹)</th>
		<th>EPS (₹)</th>
		<th>EDLI (₹)</th>
		<th>EPF Admin Charges (₹)</th>
		<th>VPF (₹)</th>
		<th>Total Payable (₹)</th>
		<th>Department</th>
	</tr>


	<tr>
		<td>1</td>
		<td class="left">Abhrajit Saha</td>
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
		<td class="left">Amit Chakraborty</td>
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
		<td class="left">Animesh Manna</td>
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


	<tr class="total-row">
		<td colspan="9" class="left">Total</td>
		<td>174,465.00</td>
		<td>34,894.00</td>
		<td>34,894.00</td>
		<td>4,187.28</td>
		<td>4,187.28</td>
		<td>1,659.54</td>
		<td>2,527.74</td>
		<td>0.00</td>
		<td>0.00</td>
		<td></td>
		<td>8,374.56</td>
		<td></td>
	</tr>

</table>