<?php
$total_columns = (int) $days_in_month + 1;
?>

<style>
	body {
		font-family: Arial, sans-serif;
		font-size: 10px;
	}

	.main-table {
		width: 100%;
		border-collapse: collapse;
		margin-bottom: 14px;
	}

	.main-table td,
	.main-table th {
		border: 1px solid #000;
		padding: 4px;
		font-size: 8px;
		text-align: center;
	}

	.main-table .left {
		text-align: left;
	}

	.company-title {
		margin: 0;
		font-size: 13px;
		font-weight: bold;
	}

	.company-details {
		margin: 2px 0;
		font-size: 9px;
	}

	.report-title {
		font-size: 12px;
		font-weight: bold;
		text-align: center;
	}

	.page-break {
		page-break-after: always;
	}
</style>

<?php if (empty($employees_report)): ?>
	<table class="main-table">
		<tr>
			<td class="left">No attendance data found for selected filters.</td>
		</tr>
	</table>
<?php else: ?>
	<?php foreach ($employees_report as $idx => $employee): ?>
		<table class="main-table">
			<tr>
				<td colspan="<?php echo $total_columns; ?>" class="left">
					<h2 class="company-title">AKRIVIS ENGINEERING & CONSTRUCTION PVT LTD</h2>
					<p class="company-details">Monthly Attendance Export</p>
					<p class="company-details">Company Filter: <?php echo $selected_company_name; ?></p>
					<p class="company-details">Month: <?php echo date('F Y', strtotime($month_year . '-01')); ?></p>
					<p class="company-details" style="text-align:right;">Generated On: <?php echo $generated_on; ?></p>
				</td>
			</tr>

			<tr>
				<td colspan="<?php echo $total_columns; ?>" class="report-title">Monthly Detailed Attendance Report</td>
			</tr>

			<tr>
				<td colspan="<?php echo $total_columns; ?>" class="left"><strong>Department:</strong>
					<?php echo $employee['department']; ?> | <strong>Company:</strong> <?php echo $employee['company']; ?></td>
			</tr>

			<tr>
				<td colspan="<?php echo $total_columns; ?>" class="left">
					<strong>Employee Code:</strong> <?php echo $employee['employee_code']; ?> |
					<strong>Employee Name:</strong> <?php echo $employee['employee_name']; ?> |
					<strong>Designation:</strong> <?php echo $employee['designation']; ?>
				</td>
			</tr>

			<tr>
				<td colspan="<?php echo $total_columns; ?>" class="left">
					Total Present - <?php echo $employee['total_present']; ?> |
					Total Absent - <?php echo $employee['total_absent']; ?> |
					Total Leave Taken - <?php echo $employee['total_leave']; ?> |
					Total Weekly Off - <?php echo $employee['total_weekly_off']; ?> |
					Total Holiday - <?php echo $employee['total_holiday']; ?> |
					Total Duration - <?php echo $employee['total_duration']; ?>
				</td>
			</tr>

			<tr>
				<th>Day</th>
				<?php foreach ($day_numbers as $day_no): ?>
					<th><?php echo $day_no; ?></th>
				<?php endforeach; ?>
			</tr>

			<tr>
				<th>Status</th>
				<?php foreach ($employee['status_row'] as $status_cell): ?>
					<td><?php echo $status_cell; ?></td>
				<?php endforeach; ?>
			</tr>

			<tr>
				<th>Shift</th>
				<?php foreach ($employee['shift_row'] as $shift_cell): ?>
					<td><?php echo $shift_cell; ?></td>
				<?php endforeach; ?>
			</tr>

			<tr>
				<th>In Time</th>
				<?php foreach ($employee['in_time_row'] as $in_cell): ?>
					<td><?php echo $in_cell; ?></td>
				<?php endforeach; ?>
			</tr>

			<tr>
				<th>Out Time</th>
				<?php foreach ($employee['out_time_row'] as $out_cell): ?>
					<td><?php echo $out_cell; ?></td>
				<?php endforeach; ?>
			</tr>
		</table>

		<?php if ($idx < count($employees_report) - 1): ?>
			<div class="page-break"></div>
		<?php endif; ?>
	<?php endforeach; ?>
<?php endif; ?>


<?php /* 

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

.main-table td {
   border: 1px solid black;
   padding: 4px;
   font-size: 9px;
   text-align: center;
}

.main-table .left {
   text-align: left;
}

.company-title {
   margin: 0;
   font-size: 14px;
   font-weight: bold;
}

.company-details {
   margin: 0;
   font-size: 10px;
}
</style>

<br><br>

<table class="main-table">

<tr>
   <td colspan="32">
	   <h2 class="company-title">AKRIVIS ENGINEERING & CONSTRUCTION PVT LTD</h2>
	   <p class="company-details">
		   Corporate Office: Mani Casadona,<br>
		   East Tower, 3rd Floor, Office -3ES5,<br>
		   Plot No – 11F/04 Action Area – II/F,<br>
		   New Town, Kolkata – 700156, West Bengal, India<br>
		   GSTIN NO 19AAVCA8476A1Z6
	   </p>

	   <p style="text-align:right;">
		   Generated On : 02-Jun-2025 10:05AM
	   </p>
   </td>
</tr>

<tr>
   <td colspan="32">
	   <h3>Monthly Detailed Attendance Report</h3>
   </td>
</tr>

<tr>
   <td class="left" colspan="32"><b>Department:</b> DefaultDepartment</td>
</tr>

<tr>
   <td class="left" colspan="10"><b>Employee Code:</b> 1</td>
   <td class="left" colspan="12"><b>Employee Name:</b> Sandipan Daw</td>
   <td class="left" colspan="10"><b>Designation:</b> None</td>
</tr>

<tr>
   <td class="left" colspan="32">
	   Total Present - 0 |
	   Total Absent - 12 |
	   Total Leave Taken - 0 |
	   Total Weekly Off Present - 0 |
	   Total Duration - 00:00 |
	   Total Over Time - 00:00 |
	   Total LateBy - 00:00 |
	   Total EarlyBy - 00:00
   </td>
</tr>

<tr>
   <td>Day</td>
   <td>1</td>
   <td>2</td>
   <td>3</td>
   <td>4</td>
   <td>5</td>
   <td>6</td>
   <td>7</td>
   <td>8</td>
   <td>9</td>
   <td>10</td>
   <td>11</td>
   <td>12</td>
   <td>13</td>
   <td>14</td>
   <td>15</td>
   <td>16</td>
   <td>17</td>
   <td>18</td>
   <td>19</td>
   <td>20</td>
   <td>21</td>
   <td>22</td>
   <td>23</td>
   <td>24</td>
   <td>25</td>
   <td>26</td>
   <td>27</td>
   <td>28</td>
   <td>29</td>
   <td>30</td>
   <td>31</td>
</tr>

<tr>
   <td>Status</td>
   <td>A</td>
   <td>A</td>
   <td>A</td>
   <td>WO</td>
   <td>A</td>
   <td>A</td>
   <td>A</td>
   <td>A</td>
   <td>A</td>
   <td>WO</td>
   <td>WO</td>
   <td>A</td>
   <td>A</td>
   <td>A</td>
   <td>A</td>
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

<tr>
   <td>Shift</td>
   <td>NA</td>
   <td>NA</td>
   <td>NA</td>
   <td>WO</td>
   <td>NA</td>
   <td>NA</td>
   <td>NA</td>
   <td>NA</td>
   <td>NA</td>
   <td>WO</td>
   <td>WO</td>
   <td>NA</td>
   <td>NA</td>
   <td>NA</td>
   <td>NA</td>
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

<tr>
   <td>In Time</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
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

<tr>
   <td>Out Time</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
   <td>00:00</td>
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



*/ ?>
