<style>
	.header-table td {
		border: none;
		font-size: 5pt;
	}

	.main-table {
		width: 100%;
		border-collapse: collapse;
		font-family: Arial;
	}

	.main-table th,
	.main-table td {
		border: 1px solid black;
		padding: 5px;
		font-size: 10px;
		text-align: center;
	}

	.company-title {
		margin: 0;
	}

	.company-details {
		margin: 2px 0;
		font-size: 10px;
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

	<!-- <tr>
		<td colspan="11" style="text-align:center;">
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
		<td colspan="11" style="text-align:center;">
			<h2>PT REPORT</h2>
		</td>
	</tr>


	<tr>
		<th>S. No</th>
		<th>Employee Name</th>
		<th>Employee ID</th>
		<th>Month</th>
		<th>Year</th>
		<th>Batch</th>
		<th>Actual Gross (₹)</th>
		<th>Earned Gross (₹)</th>
		<th>Profession Tax (₹)</th>
		<th>State</th>
		<th>Department</th>
	</tr>


	<tr>
		<td>1</td>
		<td class="left">Abhrajit Saha</td>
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
		<td class="left">Animesh Manna</td>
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
		<td class="left">Anindya Lahiri</td>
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
		<td class="left">Anirban Choudhury</td>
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

	<tr class="total-row">
		<td colspan="6" class="left">Total</td>
		<td>165,030.00</td>
		<td>137,565.44</td>
		<td>630.00</td>
		<td></td>
		<td></td>
	</tr>

</table>