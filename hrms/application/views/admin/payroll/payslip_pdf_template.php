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
<!-- <br><br> -->


<?php
$fmtText = function ($value, $default = '--') {
	if (!isset($value) || $value === '') {
		return $default;
	}
	return htmlspecialchars((string) $value);
};

$fmtMoney = function ($value) {
	if (!isset($value) || $value === '' || !is_numeric($value)) {
		return '-';
	}
	return number_format((float) $value, 2);
};

$monthTs = !empty($pay_summary_month) ? strtotime('01-' . $pay_summary_month) : false;
$salaryMonth = $monthTs ? date('M', $monthTs) : '--';
$salaryYear = $monthTs ? date('Y', $monthTs) : '--';

$monthlyWorkingDayVal = isset($monthly_working_day) && is_numeric($monthly_working_day) ? (float) $monthly_working_day : 0;
$workingDayAttendedVal = isset($working_day_attended) && is_numeric($working_day_attended) ? (float) $working_day_attended : 0;
$leavesTakenThisMonth = max($monthlyWorkingDayVal - $workingDayAttendedVal, 0);

$earnRows = [];
if (!empty($earnings) && is_array($earnings)) {
	foreach ($earnings as $title => $amount) {
		$earnRows[] = [(string) $title, (float) $amount];
	}
}

$dedRows = [];
if (!empty($deductions) && is_array($deductions)) {
	foreach ($deductions as $title => $amount) {
		$dedRows[] = [(string) $title, (float) $amount];
	}
}

$rowCount = max(count($earnRows), count($dedRows), 1);
?>

<br><br>

<!-- MAIN TABLE -->
<table class="main-table">
	<tr>
		<td colspan="5" style="text-align: center;"><b> Monthly Salary Slip </b></td>
	</tr>

	<tr>
		<td style="text-align:center; width: 25%;">Employee Name</td>
		<td style="text-align:center; width: 25%;"><?= strtoupper($fmtText($employee_name ?? '')) ?></td>
		<td style="text-align:center; width: 25%;">Month & Year of Salary</td>
		<td style="text-align:center; width: 15%;"><?= $salaryMonth ?></td>
		<td style="text-align:center; width: 10%;"><?= $salaryYear ?></td>
	</tr>

	<tr>
		<td>Employee Code</td>
		<td><?= $fmtText($employee_code ?? '') ?></td>
		<td>Date of Joining</td>
		<td colspan="2" style="text-align:center;"><?= $fmtText($doj ?? '') ?></td>
	</tr>
	<tr>
		<td>Designation</td>
		<td><?= strtoupper($fmtText($designation ?? '')) ?></td>
		<td>Total Working Days in the Month </td>
		<td colspan="2" style="text-align:center;"><?= $fmtText($monthly_working_day ?? '') ?></td>
	</tr>
	<tr>
		<td>PAN</td>
		<td><?= strtoupper($fmtText($pan ?? '')) ?></td>
		<td>Number of Working Days Attended</td>
		<td colspan="2" style="text-align:center;"><?= $fmtText($working_day_attended ?? '') ?></td>
	</tr>

	<tr>
		<td>Bank Account Number</td>
		<td><?= $fmtText($bank_account_no ?? '') ?></td>
		<td>Leaves Summary</td>
		<td style="text-align:center;">Earned Leave</td>
		<td style="text-align:center;">Sick Leave</td>
	</tr>

	<tr>
		<td>Bank Name</td>
		<td><?= strtoupper($fmtText($bank_name ?? '')) ?></td>
		<td>Leaves Taken in This Month</td>
		<td style="text-align:center;"><?= number_format($leavesTakenThisMonth, 2) ?></td>
		<td style="text-align:center;">-</td>
	</tr>

	<tr>
		<td>Bank IFSC</td>
		<td><?= strtoupper($fmtText($bank_ifsc_code ?? '')) ?></td>
		<td>Total Leave Taken</td>
		<td style="text-align:center;"><?= $fmtText(isset($total_leave_taken) ? $total_leave_taken : '-') ?></td>
		<td style="text-align:center;">-</td>
	</tr>

	<tr>
		<td>PF No. / UAN</td>
		<td><?= $fmtText($uan_number ?? '') ?></td>
		<td>Balance Leave in Days</td>
		<td style="text-align:center;"><?= $fmtText(isset($earned_leave_balance) ? $earned_leave_balance : '-') ?></td>
		<td style="text-align:center;"><?= $fmtText(isset($sick_leave_balance) ? $sick_leave_balance : '-') ?></td>
	</tr>

	<tr>
		<td>ESIC No.</td>
		<td><?= $fmtText($esic_number ?? '') ?></td>
		<td>Total Days of Working Since Joining</td>
		<td colspan="2" style="text-align:center;">

			<?= $fmtText(isset($total_working_days_since_joining) ? $total_working_days_since_joining : '-') ?>
		</td>
	</tr>

	<tr>
		<td colspan="5"></td>

	</tr>

	<!-- Income & Deductions Section -->

	<tr>
		<td colspan="3" style="background:#d9d9d9; text-align:center; width: 50%;"><b>Income</b></td>
		<td colspan="2" style="background:#d9d9d9; text-align:center; width: 50%;"><b>Deductions</b></td>
	</tr>

	<tr>
		<td style="text-align:center;">Particulars</td>
		<td style="text-align:center;">Monthly Amount</td>
		<td style="text-align:center;">Earned Amount</td>
		<td style="text-align:center;">Particulars</td>
		<td style="text-align:center;">Amount</td>
	</tr>

	<?php for ($i = 0; $i < $rowCount; $i++): ?>
		<tr>
			<td><?= isset($earnRows[$i][0]) ? htmlspecialchars($earnRows[$i][0]) : '' ?></td>
			<td style="text-align:right;"><?= isset($earnRows[$i][1]) ? $fmtMoney($earnRows[$i][1]) : '' ?></td>
			<td style="text-align:right;"><?= isset($earnRows[$i][1]) ? $fmtMoney($earnRows[$i][1]) : '' ?></td>
			<td><?= isset($dedRows[$i][0]) ? htmlspecialchars($dedRows[$i][0]) : '' ?></td>
			<td style="text-align:right;"><?= isset($dedRows[$i][1]) ? $fmtMoney($dedRows[$i][1]) : '' ?></td>
		</tr>
	<?php endfor; ?>

	<tr>
		<td style="text-align:center;">Gross Total</td>
		<td style="text-align:right;"><?= $fmtMoney($gross_earnings ?? 0) ?></td>
		<td style="text-align:right;"><?= $fmtMoney($gross_earnings ?? 0) ?></td>
		<td style="text-align:center;">Total Deduction</td>
		<td style="text-align:right;"><?= $fmtMoney($total_deductions ?? 0) ?></td>
	</tr>

	<tr>
		<td colspan="5"></td>
	</tr>

	<tr>
		<td colspan="4" style="text-align:right;"><b>Net Received Salary</b></td>
		<td colspan="1" style="text-align:right;"><b><?= $fmtMoney($net_payable ?? 0) ?></b></td>
	</tr>

	<tr>
		<td colspan="5" style="text-align:center;">
			This document is private & confidential. This is a official document issued to the above mentioned employee of AKRIVIS.
		</td>
	</tr>

	<tr>
		<td colspan="5" style="text-align:center;">
			<b>
				It is a computer generated document, thus signature & stamp is not required
			</b> 
		</td>
	</tr>

</table>




<?php /*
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
<td colspan="5" style="text-align: center;"><b> Monthly Salary Slip </b></td>
</tr>

<tr>
<td style="text-align:center; width: 25%;">Employee Name</td>
<td style="text-align:center; width: 25%;"><?= strtoupper($employee_name) ?></td>
<td style="text-align:center; width: 25%;">Month & Year of Salary</td>
<!-- <td><?= $monthly_working_day ?></td> -->
<td style="text-align:center; width: 15%;">Jan</td>
<td style="text-align:center; width: 10%;">2026</td>
</tr>

<tr>
<td>Employee Code</td>
<td></td>
<!-- <td><?= $employee_code ?></td> -->
<td>Date of Joining</td>
<!-- <td><?= $working_day_attended ?></td> -->
<td colspan="2" style="text-align:center;"> 18-Aug-2025</td>
</tr>
<tr>
<td>Designation</td>
<td></td>
<td>Total Working Days in the Month </td>
<td colspan="2" style="text-align:center;"> </td>
</tr>
<tr>
<td>PAN</td>
<td></td>
<td>Number of Working Days Attended</td>
<td colspan="2" style="text-align:center;"> </td>
</tr>

<tr>
<td>Bank Account Number</td>
<td>5749747810</td>
<td>Leaves Summary</td>
<td style="text-align:center;">Earned Leave</td>
<td style="text-align:center;">Sick Leave</td>
</tr>

<tr>
<td>Bank Name</td>
<td>KOTAK MAHENDRA BANK</td>
<td>Leaves Taken in This Month</td>
<td style="text-align:center;">3.00</td>
<td style="text-align:center;">-</td>
</tr>

<tr>
<td>Bank IFSC</td>
<td>KKBK0006575</td>
<td>Total Leave Taken</td>
<td style="text-align:center;">12.00</td>
<td style="text-align:center;">-</td>
</tr>

<tr>
<td>PF No. / UAN</td>
<td>101472735587</td>
<td>Balance Leave in Days</td>
<td style="text-align:center;">5.0</td>
<td style="text-align:center;">4.00</td>
</tr>

<tr>
<td>ESIC No.</td>
<td>NA</td>
<td>Total Days of Working Since Joining</td>
<td colspan="2" style="text-align:center;">161</td>
</tr>

<tr >
<td colspan="5"></td>

</tr>

<!-- Income & Deductions Section -->

<tr>
<td colspan="3" style="background:#d9d9d9; text-align:center; width: 50%;"><b>Income</b></td>
<td colspan="2" style="background:#d9d9d9; text-align:center; width: 50%;"><b>Deductions</b></td>
</tr>

<tr>
<td style="text-align:center;">Particulars</td>
<td style="text-align:center;">Monthly Amount</td>
<td style="text-align:center;">Earned Amount</td>
<td style="text-align:center;">Particulars</td>
<td style="text-align:center;">Amount</td>
</tr>

<tr>
<td>Basic Consultancy Fees</td>
<td style="text-align:right;">6,000.00</td>
<td style="text-align:right;">6,000.00</td>
<td>Employee Providend Fund (EPF)</td>
<td style="text-align:right;">1,800.00</td>
</tr>

<tr>
<td>House Rent Allowance</td>
<td style="text-align:right;">3,000.00</td>
<td style="text-align:right;">3,000.00</td>
<td>Professional Tax</td>
<td style="text-align:right;">150.00</td>
</tr>

<tr>
<td>Medical Allowance</td>
<td style="text-align:right;">2,000.00</td>
<td style="text-align:right;">2,000.00</td>
<td>Income Tax</td>
<td style="text-align:right;"></td>
</tr>

<tr>
<td>Conveyance Allowance</td>
<td style="text-align:right;">4,500.00</td>
<td style="text-align:right;">4,500.00</td>
<td>ESIC</td>
<td style="text-align:right;">-</td>
</tr>

<tr>
<td>Children Education Allowance</td>
<td style="text-align:right;">2,000.00</td>
<td style="text-align:right;">2,000.00</td>
<td>Salary Advance</td>
<td style="text-align:right;">-</td>
</tr>

<tr>
<td>Site Allowance</td>
<td style="text-align:right;">-</td>
<td style="text-align:right;">-</td>
<td>Reimbursement / Tour Advance Adjustment</td>
<td style="text-align:right;">-</td>
</tr>

<tr>
<td>Bonus</td>
<td style="text-align:right;">2,000.00</td>
<td style="text-align:right;">2,000.00</td>
<td>Other Deduction</td>
<td style="text-align:right;">3,000.00</td>
</tr>

<tr>
<td>Incentive</td>
<td style="text-align:right;">2,000.00</td>
<td style="text-align:right;">2,000.00</td>
<td></td>
<td></td>
</tr>

<tr>
<td>Special Allowance</td>
<td style="text-align:right;">8,500.00</td>
<td style="text-align:right;">8,500.00</td>
<td></td>
<td></td>
</tr>

<tr>
<td style="text-align:center;">Gross Total</td>
<td style="text-align:right;">30,000.00</td>
<td style="text-align:right;">30,000.00</td>
<td style="text-align:center;">Total Deduction</td>
<td style="text-align:right;">4,950.00</td>
</tr>

<tr>
<td colspan="5"></td>
</tr>

<tr>
<td colspan="4" style="text-align:right;"><b>Net Received Salary</b></td>
<td colspan="1" style="text-align:right;"><b>25,050.00</b></td>
</tr>

<tr>
<td colspan="5" style="text-align:center;">This document is private & confidential. This is a official document issued to the above mentioned employee of AKRIVIS.</td>
</tr>

<tr>
<td colspan="5" style="text-align:center;"><b>It is a computer generated document, thus signature & stamp is not required</b> </td>
</tr>

<!-- <tr>
<td>Designation</td>
<td><?= ucwords($designation) ?></td>
<td colspan="2" style="text-align:center;"><b>Bank Details</b></td>
</tr>

<tr>
<td>EPF Number</td>
<td>0</td>
<td>Bank Name</td>
<td><?= strtoupper($bank_name) ?></td>
</tr>

<tr>
<td>UAN Number</td>
<td><?= $uan_number ?></td>
<td>Bank Account No.</td>
<td><?= $bank_account_no ?></td>
</tr>

<tr>
<td>ESIC Number</td>
<td><?= $esic_number ?></td>
<td>Bank IFSC Code</td>
<td><?= $bank_ifsc_code ?></td>
</tr>

<tr>
<td style="text-align:center;"><b>EARNING SALARY</b></td>
<td style="text-align:center;"><b>AMOUNT</b></td>
<td style="text-align:center;"><b>DEDUCTIONS</b></td>
<td style="text-align:center;"><b>AMOUNT</b></td>
</tr>


<?php
$earn_rows = [];
foreach ($earnings as $title => $amount) {
$earn_rows[] = [$title, $amount];
}

$ded_rows = [];
foreach ($deductions as $title => $amount) {
$ded_rows[] = [$title, $amount];
}

$max = max(count($earn_rows), count($ded_rows));
?>

<?php for ($i = 0; $i < $max; $i++): ?>
<tr>
<td><?= $earn_rows[$i][0] ?? '' ?></td>
<td><?= isset($earn_rows[$i]) ? "₹ " . number_format($earn_rows[$i][1], 2) : '' ?></td>

<td><?= $ded_rows[$i][0] ?? '' ?></td>
<td><?= isset($ded_rows[$i]) ? "₹ " . number_format($ded_rows[$i][1], 2) : '' ?></td>
</tr>
<?php endfor; ?>

<tr>
<td><b>Gross Earnings</b></td>
<td><b>₹ <?= number_format($gross_earnings, 2) ?></b></td>
<td><b>Total Deductions</b></td>
<td><b>₹ <?= number_format($total_deductions, 2) ?></b></td>
</tr>

<tr>
<td colspan="2"><b>Net Payable ==></b></td>
<td colspan="2" style="text-align:center;">
<b>₹ <?= number_format($net_payable, 2) ?></b>
</td>
</tr>

<tr>
<td colspan="2"></td>
<td colspan="2">
<small>This is a computer generated slip, hence sign not required.</small>
</td>
</tr>

<tr>
<td class="sign" colspan="2" style="text-align:center;"><b>Employee Signature</b></td>
<td class="sign" colspan="2" style="text-align:center;"><b>Employer Signature</b></td>
</tr> -->


</table>
*/ ?>
