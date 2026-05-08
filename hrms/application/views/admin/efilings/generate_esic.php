<?php
	
	$total_employee_esic = 0;
	$total_employer_esic = 0;
	$salary_month = '';

	if (!empty($payslip_data)) {
		$salary_month = $payslip_data[0]->salary_month;
		foreach ($payslip_data as $payslip) {
			$total_employee_esic += ($payslip->gross_salary * $payslip->employee_rate) / 100;
			$total_employer_esic += ($payslip->gross_salary * $payslip->employer_rate) / 100;
		}
	}
?>
<div class="card">
	<div class="card-header">
		<h4 class="card-title">ESIC E-Filing Report Generate for <?php echo $salary_month; ?></h4>
	</div>
	<div class="card-body">

		<?php if (empty($payslip_data)): ?>
			<div class="alert alert-warning">
				No payslip data found for the selected period.
			</div>
		<?php else: ?>

			<form action="<?php echo site_url('admin/efilings/generate_esic_efiling'); ?>" method="post">

				<div class="row mb-4">
					<div class="col-md-4">
						<div class="card border rounded text-center py-3 shadow-sm">
							<h5> Employee Contribution</h5>
							<h3 id="summary_employee_total">₹ <?php echo number_format($total_employee_esic, 2); ?></h3>
						</div>
					</div>
					<div class="col-md-4">
						<div class="card border rounded text-center py-3 shadow-sm">
							<h5> Employer Contribution</h5>
							<h3 id="summary_employer_total">₹ <?php echo number_format($total_employer_esic, 2); ?></h3>
						</div>
					</div>
					<div class="col-md-4">
						<div class="card border rounded text-center py-3 shadow-sm">
							<h5>Grand Total ESIC Deposit</h5>
							<h3 id="summary_grand_total">₹ <?php echo number_format($total_employee_esic + $total_employer_esic, 2); ?></h3>
						</div>
					</div>
				</div>
				<hr>

				<input type="hidden" name="salary_month" value="<?php echo htmlspecialchars($salary_month); ?>">
				<input type="hidden" name="company_id" value="<?php echo $payslip->company_id; ?>">
				<input type="hidden" name="total_employee_esic" value="<?php echo $total_employee_esic; ?>">
				<input type="hidden" name="total_employer_esic" value="<?php echo $total_employer_esic; ?>">


				<h5 class="mb-3">Employee-wise ESIC Contribution Details</h5>
				<div class="table-responsive">
					<table class="table table-bordered">
						<thead class="thead-dark">
							<tr>
								<th>Employee Name</th>
								<th>Gross Salary (₹)</th>
								<th>Employee Share (%)</th>
								<th>Employer Share (%)</th>
								<th>Employee Amount (₹)</th>
								<th>Employer Amount (₹)</th>
								<th>Total (₹)</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($payslip_data as $payslip): ?>
								<?php
								$employee_amount = ($payslip->gross_salary * $payslip->employee_rate) / 100;
								$employer_amount = ($payslip->gross_salary * $payslip->employer_rate) / 100;
								$row_total = $employee_amount + $employer_amount;
								?>
								<tr class="calculation-row">
									<td><?php echo htmlspecialchars($payslip->first_name . ' ' . $payslip->last_name); ?></td>
									<td class="text-right">
										<?php echo number_format($payslip->gross_salary, 2); ?>
										<input type="hidden" name="employee_data[<?php echo $payslip->employee_id; ?>][gross_salary]" value="<?php echo $payslip->gross_salary; ?>">
									</td>
									<td class="text-right">
										<?php echo number_format($payslip->employee_rate, 2); ?>
										<input type="hidden" name="employee_data[<?php echo $payslip->employee_id; ?>][employee_rate]" value="<?php echo $payslip->employee_rate; ?>">
									</td>
									<td class="text-right">
										<?php echo number_format($payslip->employer_rate, 2); ?>
										<input type="hidden" name="employee_data[<?php echo $payslip->employee_id; ?>][employer_rate]" value="<?php echo $payslip->employer_rate; ?>">
									</td>
									<td class="text-right">
										<?php echo number_format($employee_amount, 2); ?>
										<input type="hidden" name="employee_data[<?php echo $payslip->employee_id; ?>][employee_amount]" value="<?php echo $employee_amount; ?>">
									</td>
									<td class="text-right">
										<?php echo number_format($employer_amount, 2); ?>
										<input type="hidden" name="employee_data[<?php echo $payslip->employee_id; ?>][employer_amount]" value="<?php echo $employer_amount; ?>">
									</td>
									<td class="text-right font-weight-bold">
										<?php echo number_format($row_total, 2); ?>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
						<tfoot class="bg-light">
							<tr>
								<td colspan="4" class="text-right font-weight-bold">Grand Total</td>
								<td class="text-right font-weight-bold">
									₹ <?php echo number_format($total_employee_esic, 2); ?>
								</td>
								<td class="text-right font-weight-bold">
									₹ <?php echo number_format($total_employer_esic, 2); ?>
								</td>
								<td class="text-right font-weight-bold">
									₹ <?php echo number_format($total_employee_esic + $total_employer_esic, 2); ?>
								</td>
							</tr>
						</tfoot>
					</table>
				</div>


				<div class="text-right mt-4">
					<button type="submit" class="btn btn-primary btn-lg">
						<i class="fa fa-cogs"></i> Generate E-Filing
					</button>
				</div>

			</form>
		<?php endif; ?>
	</div>
</div>

