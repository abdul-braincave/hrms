<?php
	
	$total_pt = 0;
	$salary_month = '';

	if (!empty($payslip_data)) {
		$salary_month = $payslip_data[0]->salary_month;
		foreach ($payslip_data as $payslip) {
			$total_pt += $payslip->employee_rate;
		}
	}
?>
<div class="card">
	<div class="card-header">
		<h4 class="card-title">Professional Tax (PT) E-Filing Report Generate for <?php echo $salary_month; ?></h4>
	</div>
	<div class="card-body">

		<?php if (empty($payslip_data)): ?>
			<div class="alert alert-warning">
				No payslip data found for the selected period.
			</div>
		<?php else: ?>

			<form action="<?php echo site_url('admin/efilings/generate_pt_efiling'); ?>" method="post">

				<input type="hidden" name="salary_month" value="<?php echo htmlspecialchars($salary_month); ?>">
				<input type="hidden" name="company_id" value="<?php echo $payslip->company_id; ?>">
				<input type="hidden" name="total_pt" value="<?php echo $total_pt; ?>">


				<h5 class="mb-3">Employee-wise pt Contribution Details</h5>
				<div class="table-responsive">
					<table class="table table-bordered">
						<thead class="thead-dark">
							<tr>
								<th>Employee Name</th>
								<th>Gross Salary (₹)</th>
								<th>Deduct Amount (₹)</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($payslip_data as $payslip): ?>
								<tr class="calculation-row">
									<td><?php echo htmlspecialchars($payslip->first_name . ' ' . $payslip->last_name); ?></td>
									<td class="text-right">
										<?php echo number_format($payslip->gross_salary, 2); ?>
										<input type="hidden" name="employee_data[<?php echo $payslip->employee_id; ?>][gross_salary]" value="<?php echo $payslip->gross_salary; ?>">
									</td>
									
									<td class="text-right">
										<?php echo number_format($payslip->employee_rate, 2); ?>
										<input type="hidden" name="employee_data[<?php echo $payslip->employee_id; ?>][deduct_amount]" value="<?php echo $payslip->employee_rate; ?>">
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
						<tfoot class="bg-light">
							<tr>
								<td colspan="2" class="text-right font-weight-bold">Grand Total</td>
								<td class="text-right font-weight-bold">
									₹ <?php echo number_format($total_pt, 2); ?>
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

