<?php
defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="modal-header text-white">
	<h5 class="modal-title font-weight-bold">
		<span class="text-warning" id="p_month_label"></span>
	</h5>
	<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body" style="max-height: 80vh; overflow-y: auto; padding: 0;">
	<?php echo form_open('', ['id' => 'dialog_make_payment_form', 'autocomplete' => 'off']); ?>
	<input type="hidden" name="employee_id" id="mp_employee_id" value="<?php echo (int) $employee_id; ?>">
	<input type="hidden" name="month_year" id="mp_month_year" value="<?php echo $pay_date; ?>">

	<!-- Main Salary Hidden Fields -->
	<input type="hidden" name="working_days" id="mp_working_days">
	<input type="hidden" name="present_days" id="mp_present_days">
	<input type="hidden" name="absent_days" id="mp_absent_days">
	<input type="hidden" name="paid_leave_days" id="mp_paid_leave_days">
	<input type="hidden" name="holidays_count" id="mp_holidays_count">

	<!-- Government Calculation Hidden Field -->
	<input type="hidden" id="mp_gov_fixed_base" value="0">

	<div class="p-3 border-bottom" style="background:#f8f5f6;">
		<div class="row">
			<div class="col-md-6">
				<h5 class="mb-1 font-weight-bold text-dark" id="disp_emp_name">Loading...</h5>
				<p class="mb-0 text-muted">
					<span id="disp_designation"></span>
					<span class="mx-1">•</span>
					<span id="disp_department"></span>
				</p>
				<small class="text-muted">
					ID: <span id="disp_emp_id"></span> |
					DOJ: <span id="disp_doj"></span>
				</small>
			</div>
		</div>
	</div>

	<div class="p-3 border-bottom bg-white" id="section_summary" style="display:none;">
		<div class="row text-center" id="mp_summary_container">
		</div>
	</div>

	<div class="p-4">
		<div class="row">
			<!-- EARNINGS COLUMN -->
			<div class="col-md-6 border-right">
				<h6 class="mb-3 font-weight-bold text-uppercase"
					style="color:#561c24; border-bottom:2px solid #561c24; padding-bottom:6px;">
					<i class="fa fa-arrow-up mr-1"></i> Earnings
				</h6>

				<div class="form-group row mb-2">
					<label class="col-sm-7 col-form-label">Basic Salary</label>
					<div class="col-sm-5">
						<input type="number" step="0.01" class="form-control text-right font-weight-bold"
							id="mp_basic_salary" name="basic_salary" readonly>
					</div>
				</div>

				<div id="mp_allowances_container"></div>
				<div id="mp_commissions_container"></div>
				<div id="mp_overtime_container"></div>
				<div id="mp_extra_ot_container"></div>
				<div id="mp_paid_leave_container"></div>
				<div id="mp_otherpayments_container"></div>

				<div class="form-group row mb-0 mt-4 pt-3 border-top">
					<label class="col-sm-7 col-form-label font-weight-bold text-dark">
						Total Earnings (Gross)
					</label>
					<div class="col-sm-5">
						<input type="text" class="form-control-plaintext text-right font-weight-bold"
							style="font-size:18px; color:#561c24;" id="mp_gross_salary" name="gross_salary" readonly>
					</div>
				</div>
			</div>

			<!-- DEDUCTIONS COLUMN -->
			<div class="col-md-6">
				<h6 class="mb-3 font-weight-bold text-uppercase"
					style="color:#561c24; border-bottom:2px solid #561c24; padding-bottom:6px;">
					<i class="fa fa-arrow-down mr-1"></i> Deductions
				</h6>

				<div id="mp_deductions_container"></div>
				<div id="mp_funds_container"></div>
				<div id="mp_loans_container"></div>
			</div>

			<!-- GOVERNMENT SALARY COLUMN -->
			<!-- <div class="col-md-12 mt-4">
				<h6 class="mb-3 font-weight-bold text-uppercase"
					style="color:#561c24; border-bottom:2px solid #561c24; padding-bottom:6px;">
					Government Salary
				</h6>

				<div id="mp_gov_overtime_container"></div>

				<div class="form-group row mb-2">
					<label class="col-sm-7 col-form-label">Net Salary (Gov)</label>
					<div class="col-sm-5">
						<input type="number" step="0.01" class="form-control text-right font-weight-bold"
							id="mp_gov_net_salary" name="mp_gov_net_salary" readonly>
					</div>
				</div>
			</div> -->
		</div>
	</div>

	<div class="modal-footer bg-light d-block">
		<div class="row align-items-center">
			<div class="col-md-4">
				<label>Payment Method</label>
				<select name="payment_method" class="form-control form-control-sm">
					<?php if (isset($payment_methods) && !empty($payment_methods)): ?>
						<?php foreach ($payment_methods as $pm): ?>
							<option value="<?php echo $pm->method_name; ?>"><?php echo $pm->method_name; ?></option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>
			<div class="col-md-4">
				<label>Comments</label>
				<input type="text" name="payment_note" class="form-control form-control-sm"
					placeholder="Optional remarks...">
			</div>
			<div class="col-md-4 text-right">
				<div>
					<small class="text-uppercase d-block">Net Payable</small>
					<h3 class="font-weight-bold m-0" id="disp_net_salary">0.00</h3>
				</div>

				<input type="hidden" id="mp_net_salary" name="net_salary">
				<input type="hidden" id="mp_payment_amount" name="payment_amount">
			</div>
		</div>
		<div class="row mt-3">
			<div class="col-12 text-right">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<?php if (has_access('314')) { ?>
					<button type="submit" class="btn text-white shadow" style="background:#561c24; border:none;"
						id="mp_submit_btn">
						Pay
					</button>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php echo form_close(); ?>
</div>

<style>
	.mp-row {
		font-size: 0.9rem;
	}

	.mp-row input {
		font-size: 0.9rem;
		padding: 4px 8px;
		height: calc(1.8rem + 2px);
	}

	.mp-desc {
		font-size: 0.8rem;
	}

	.editable-sum {
		background-color: #fffdf0;
		border-color: #e6e0b0;
	}
</style>

<script>
	$(function ($) {
		// Formatter
		function formatMoney(v) {
			return parseFloat(v || 0).toFixed(2);
		}

		// Row Generator
		function rowHtml(key, label, value, readonly) {
			readonly = readonly ? 'readonly' : '';
			return `
				<div class="form-group row mb-1 mp-row align-items-center" data-key="${key}">
					<label class="col-sm-7 col-form-label text-truncate" title="${label}">${label}</label>
					<div class="col-sm-5">
						<div class="input-group input-group-sm">
							<input type="number" step="0.01" class="form-control text-right mp-edit mp-field" name="${key}" value="${formatMoney(value)}" ${readonly}>
						</div>
					</div>
				</div>`;
		}

		// Data Loader
		function loadPayslipData(employee_id, month_year) {
			$('#mp_allowances_container, #mp_deductions_container').html('<div class="spinner-border spinner-border-sm text-primary" role="status"></div>');

			$.getJSON('<?php echo site_url("admin/payroll/get_payslip_data") ?>', {
				employee_id: employee_id,
				month_year: month_year
			}).done(function (res) {
				console.log(res);
				if (res.error) {

					toastr.error(res.error);
					return;
				}
				renderPayslipUI(res);
			}).fail(function () {
				toastr.error('Failed to connect to server.');
			});

			$('#p_month_label').text(month_year);
		}

		// UI Renderer
		function renderPayslipUI(data) {
			// 1. Employee Info
			if (data.employee_info) {
				$('#disp_emp_name').text((data.employee_info.name || '').toUpperCase());
				$('#disp_designation').text(data.employee_info.designation || '');
				$('#disp_department').text(data.employee_info.department || '');
				$('#disp_emp_id').text(data.employee_info.employee_id || '');
				$('#disp_doj').text(data.employee_info.joining_date || '');
			}

			// 2. Attendance Summary
			if (data.meta) {
				// <div class="col border-right"><strong>${data.meta.working_days}</strong><br><small class="text-muted">Working Days</small></div>
				let summaryHtml = `
                    <div class="col border-right"><strong><?php echo date('t', strtotime('01-' . $pay_date)); ?></strong><br><small class="text-muted">Months Days</small></div>
                    <div class="col border-right"><strong class="text-success">${data.meta.present_days}</strong><br><small class="text-muted">Present</small></div>
                    <div class="col border-right"><strong class="text-danger">${data.meta.absent_days}</strong><br><small class="text-muted">Absent</small></div>
                    <div class="col border-right"><strong>${data.meta.paid_leave_days}</strong><br><small class="text-muted">Paid Leave</small></div>
                `;
				$('#mp_working_days').val(data.meta.working_days || 0);
				$('#mp_present_days').val(data.meta.present_days || 0);
				$('#mp_absent_days').val(data.meta.absent_days || 0);
				$('#mp_paid_leave_days').val(data.meta.paid_leave_days || 0);
				$('#mp_holidays_count').val(data.meta.holidays || 0);

				$('#mp_summary_container').html(summaryHtml);
				$('#section_summary').slideDown();
			}

			// 3. Earnings
			$('#mp_basic_salary').val(formatMoney(data.basicSalary));

			let html = '';

			// Allowances
			html = '';
			if (data.allowances && data.allowances.length) {
				data.allowances.forEach((a, i) => {
					html += rowHtml('allowance_' + (a.id || i), a.title, a.amount, false);
				});
			}
			$('#mp_allowances_container').html(html);

			// Commissions
			html = '';
			if (data.commissions && data.commissions.length) {
				data.commissions.forEach((c, i) => html += rowHtml('commission_' + (c.id || i), c.title, c.amount, true));
			}
			$('#mp_commissions_container').html(html);

			// Overtime
			html = '';
			if (data.overtime && data.overtime.length) {
				data.overtime.forEach((o, i) => html += rowHtml('overtime_' + (o.id || i), o.title, o.amount, false));
			}
			$('#mp_overtime_container').html(html);

			// Extra OT
			html = '';
			if (data.extraOTAmount && data.extraOTAmount > 0) {
				html = rowHtml('extra_ot_0', 'Extra hours OT', data.extraOTAmount, false);
			}
			$('#mp_extra_ot_container').html(html);

			// Paid Leave Amount
			html = '';
			if (data.paidLeaveAmount && data.paidLeaveAmount > 0) {
				html = rowHtml('paid_leave_0', 'Paid Leave Amount', data.paidLeaveAmount, false);
			}
			$('#mp_paid_leave_container').html(html);

			// Other Payments
			html = '';
			if (data.otherPayments && data.otherPayments.length) {
				data.otherPayments.forEach((op, i) => html += rowHtml('other_' + (op.id || i), op.title, op.amount, true));
			}
			$('#mp_otherpayments_container').html(html);

			// 4. Deductions
			// Statutory
			html = '';
			if (data.statutories && data.statutories.length) {
				data.statutories.forEach((d, i) => html += rowHtml('statutory_' + (d.id || i), d.title, d.amount, true));
			}
			$('#mp_deductions_container').html(html);

			// Funds
			html = '';
			if (data.funds && data.funds.length) {
				data.funds.forEach((f, i) => html += rowHtml('fund_' + (f.id || i), f.title, f.amount, true));
			}
			$('#mp_funds_container').html(html);

			// Loans
			html = '';
			if (data.loans && data.loans.length) {
				data.loans.forEach((l, i) => html += rowHtml('loan_' + (l.id || i), l.title, l.amount, true));
			}
			$('#mp_loans_container').html(html);

			// 5. Government Salary Setup
			if (data.government) {
				// Initialize Fields
				$('#mp_gov_net_salary').val(formatMoney(data.government.govNetSalary));

				// Calculate Fixed Base (Net Salary - Original Overtime)
				// We do this so that if we edit OT, we just add it to this base
				let initialGovOT = parseFloat(data.government.overtimeAmount || 0);
				let currentGovNet = parseFloat(data.government.govNetSalary || 0);
				let govFixedBase = currentGovNet - initialGovOT;

				$('#mp_gov_fixed_base').val(govFixedBase);

				// Populate Gov Overtime inputs
				html = '';
				if (data.overtime && data.overtime.length) {
					data.overtime.forEach((o, i) => html += rowHtml('gov_overtime_' + (o.id || i), o.title, o.amount, false));
				}
				$('#mp_gov_overtime_container').html(html);
			} else {
				$('#mp_gov_net_salary').val('0.00');
				$('#mp_gov_fixed_base').val('0');
				$('#mp_gov_overtime_container').empty();
			}

			// Perform initial calculations
			recalcAll();
			recalcGov();
		}

		// Logic: Main Calculation
		function recalcAll() {
			let addSum = 0;
			let dedSum = 0;

			// Additions
			const selectors = [
				'#mp_allowances_container .mp-field',
				'#mp_commissions_container .mp-field',
				'#mp_overtime_container .mp-field',
				'#mp_extra_ot_container .mp-field',
				'#mp_paid_leave_container .mp-field',
				'#mp_otherpayments_container .mp-field'
			];

			selectors.forEach(sel => {
				$(sel).each(function () {
					addSum += parseFloat($(this).val() || 0);
				});
			});

			const basic = parseFloat($('#mp_basic_salary').val() || 0);

			const gross = basic + addSum;
			$('#mp_gross_salary').val(formatMoney(gross));

			// Deductions
			const dedSelectors = [
				'#mp_deductions_container .mp-field',
				'#mp_funds_container .mp-field',
				'#mp_loans_container .mp-field'
			];

			dedSelectors.forEach(sel => {
				$(sel).each(function () {
					dedSum += parseFloat($(this).val() || 0);
				});
			});

			const totalDed = dedSum;
			const net = gross - totalDed;

			$('#mp_net_salary').val(formatMoney(net));
			$('#mp_payment_amount').val(formatMoney(net));
			$('#disp_net_salary').text(formatMoney(net));
		}

		// Logic: Government Calculation
		function recalcGov() {
			// 1. Get the Fixed Base (Net - Original OT)
			let fixedBase = parseFloat($('#mp_gov_fixed_base').val() || 0);

			// 2. Sum current Government OT inputs
			let currentOT = 0;
			$('#mp_gov_overtime_container .mp-field').each(function () {
				currentOT += parseFloat($(this).val() || 0);
			});

			// 3. New Net = FixedBase + NewOT
			let newGovNet = fixedBase + currentOT;

			$('#mp_gov_net_salary').val(formatMoney(newGovNet));
		}

		// Bind Events to Inputs
		$(document).on('input', '.mp-field, .editable-sum', function () {
			recalcAll();
			recalcGov();
		});

		// Submit Logic
		$('#dialog_make_payment_form').on('submit', function (e) {
			e.preventDefault();
			$('#mp_submit_btn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

			$.ajax({
				url: '<?php echo site_url("admin/payroll/add_pay_monthly") ?>',
				method: 'POST',
				data: $(this).serializeArray(),
				dataType: 'json'
			}).done(function (res) {
				if (res.error) {
					toastr.error(res.error);
				} else {

					toastr.success(res.result);
					if ($.fn.DataTable.isDataTable("#xin_table")) {
						$('#xin_table').DataTable().ajax.reload();
					}
					$('#dialog_make_payment_form').closest('.modal').modal('hide');
				}
			}).fail(function () {
				toastr.error('Server error.');
			}).always(function () {
				$('#mp_submit_btn').prop('disabled', false).html('<i class="fa fa-check"></i> Pay');
			});
		});

		// Init
		<?php if (isset($employee_id) && isset($pay_date)): ?>
			loadPayslipData(<?php echo (int) $employee_id; ?>, '<?php echo $pay_date; ?>');
		<?php endif; ?>
	});
</script>
<?php /* 
<div class="modal-header text-white">
<h5 class="modal-title font-weight-bold">
<span class="text-warning" id="p_month_label"></span>
</h5>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body" style="max-height: 80vh; overflow-y: auto; padding: 0;">
<?php echo form_open('', ['id' => 'dialog_make_payment_form', 'autocomplete' => 'off']); ?>
<input type="hidden" name="employee_id" id="mp_employee_id" value="<?php echo (int)$employee_id; ?>">
<input type="hidden" name="month_year" id="mp_month_year" value="<?php echo $pay_date; ?>">

<input type="hidden" name="working_days" id="mp_working_days">
<input type="hidden" name="present_days" id="mp_present_days">
<input type="hidden" name="absent_days" id="mp_absent_days">
<input type="hidden" name="paid_leave_days" id="mp_paid_leave_days">
<input type="hidden" name="holidays_count" id="mp_holidays_count">
<div class="p-3 border-bottom" style="background:#f8f5f6;">

<div class="row">
  <div class="col-md-6">
	  <h5 class="mb-1 font-weight-bold text-dark" id="disp_emp_name">Loading...</h5>
	  <p class="mb-0 text-muted">
		  <span id="disp_designation"></span>
		  <span class="mx-1">•</span>
		  <span id="disp_department"></span>
	  </p>
	  <small class="text-muted">
		  ID: <span id="disp_emp_id"></span> |
		  DOJ: <span id="disp_doj"></span>
	  </small>
  </div>
</div>
</div>

<div class="p-3 border-bottom bg-white" id="section_summary" style="display:none;">
<div class="row text-center" id="mp_summary_container">
</div>
</div>

<div class="p-4">
<div class="row">
  <div class="col-md-6 border-right">
	  <h6 class="mb-3 font-weight-bold text-uppercase"
		  style="color:#561c24; border-bottom:2px solid #561c24; padding-bottom:6px;">
		  <i class="fa fa-arrow-up mr-1"></i> Earnings
	  </h6>

	  <div class="form-group row mb-2">
		  <label class="col-sm-7 col-form-label">Basic Salary</label>
		  <div class="col-sm-5">
			  <input type="number" step="0.01" class="form-control text-right font-weight-bold" id="mp_basic_salary" name="basic_salary" readonly>
		  </div>
	  </div>

	  <div id="mp_allowances_container"></div>

	  <div id="mp_commissions_container"></div>

	  <div id="mp_overtime_container"></div>

	  <div id="mp_extra_ot_container"></div>
	  <div id="mp_paid_leave_container"></div>

	  <div id="mp_otherpayments_container"></div>

	  <div class="form-group row mb-0 mt-4 pt-3 border-top">
		  <label class="col-sm-7 col-form-label font-weight-bold text-dark">
			  Total Earnings (Gross)
		  </label>
		  <div class="col-sm-5">
			  <input type="text"
				  class="form-control-plaintext text-right font-weight-bold"
				  style="font-size:18px; color:#561c24;"
				  id="mp_gross_salary"
				  name="gross_salary"
				  readonly>
		  </div>
	  </div>

  </div>

  <div class="col-md-6">
	  <h6 class="mb-3 font-weight-bold text-uppercase"
		  style="color:#561c24; border-bottom:2px solid #561c24; padding-bottom:6px;">
		  <i class="fa fa-arrow-down mr-1"></i> Deductions
	  </h6>

	  <div id="mp_deductions_container"></div>

	  <div id="mp_funds_container"></div>

	  <div id="mp_loans_container"></div>
  </div>

  <div class="col-md-12">
	  <h6
		  class="mb-3 font-weight-bold text-uppercase"
		  style="color:#561c24; border-bottom:2px solid #561c24; padding-bottom:6px;">
		  Government Salary
	  </h6>

	  <div id="mp_gov_overtime_container"></div>

	  <div class="form-group row mb-2">
		  <label class="col-sm-7 col-form-label">Net Salary</label>
		  <div class="col-sm-5">
			  <input type="number" step="0.01" class="form-control text-right font-weight-bold" id="mp_gov_net_salary" name="mp_gov_net_salary" readonly>
		  </div>
	  </div>
  </div>
</div>
</div>

<div class="modal-footer bg-light d-block">
<div class="row align-items-center">
  <div class="col-md-4">
	  <label>Payment Method</label>
	  <select name="payment_method" class="form-control form-control-sm">
		  <?php if (isset($payment_methods) && !empty($payment_methods)): ?>
			  <?php foreach ($payment_methods as $pm): ?>
				  <option value="<?php echo $pm->method_name; ?>"><?php echo $pm->method_name; ?></option>
			  <?php endforeach; ?>
		  <?php endif; ?>
	  </select>
  </div>
  <div class="col-md-4">
	  <label>Comments</label>
	  <input type="text" name="payment_note" class="form-control form-control-sm" placeholder="Optional remarks...">
  </div>
  <div class="col-md-4 text-right">
	  <div>
		  <small class="text-uppercase d-block">Net Payable</small>
		  <h3 class="font-weight-bold m-0" id="disp_net_salary">0.00</h3>
	  </div>

	  <input type="hidden" id="mp_net_salary" name="net_salary">
	  <input type="hidden" id="mp_payment_amount" name="payment_amount">
  </div>
</div>
<div class="row mt-3">
  <div class="col-12 text-right">
	  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
	  <button type="submit"
		  class="btn text-white shadow"
		  style="background:#561c24; border:none;"
		  id="mp_submit_btn">
		  Pay
	  </button>
  </div>
</div>
</div>
<?php echo form_close(); ?>
</div>

<style>
.mp-row {
font-size: 0.9rem;
}

.mp-row input {
font-size: 0.9rem;
padding: 4px 8px;
height: calc(1.8rem + 2px);
}

.mp-desc {
font-size: 0.8rem;
}

.editable-sum {
background-color: #fffdf0;
border-color: #e6e0b0;
}
</style>

<script>
$(function($) {
// Formatter
function formatMoney(v) {
  return parseFloat(v || 0).toFixed(2);
}

// Row Generator
function rowHtml(key, label, value, readonly) {
  readonly = readonly ? 'readonly' : '';
  return `
	  <div class="form-group row mb-1 mp-row align-items-center" data-key="${key}">
		  <label class="col-sm-7 col-form-label text-truncate" title="${label}">${label}</label>
		  <div class="col-sm-5">
			  <div class="input-group input-group-sm">
				  <input type="number" step="0.01" class="form-control text-right mp-edit mp-field" name="${key}" value="${parseFloat(value||0).toFixed(2)}" ${readonly}>
			  </div>
		  </div>
	  </div>`;
}

// Data Loader
function loadPayslipData(employee_id, month_year) {
  // Show loaders
  $('#mp_allowances_container, #mp_deductions_container').html('<div class="spinner-border spinner-border-sm text-primary" role="status"></div>');

  $.getJSON('<?php echo site_url("admin/payroll/get_payslip_data") ?>', {
	  employee_id: employee_id,
	  month_year: month_year
  }).done(function(res) {
	  console.log(res);

	  if (res.error) {
		  toastr.error(res.error);
		  return;
	  }
	  renderPayslipUI(res);
  }).fail(function() {
	  toastr.error('Failed to connect to server.');
  });

  $('#p_month_label').text(month_year);
}

// UI Renderer
function renderPayslipUI(data) {
  // 1. Employee Info
  if (data.employee_info) {
	  $('#disp_emp_name').text((data.employee_info.name).toUpperCase());
	  $('#disp_designation').text(data.employee_info.designation);
	  $('#disp_department').text(data.employee_info.department);
	  $('#disp_emp_id').text(data.employee_info.employee_id);
	  $('#disp_doj').text(data.employee_info.joining_date);
  }

  // 2. Attendance Summary
  if (data.meta) {
	  let summaryHtml = `
		  <div class="col border-right"><strong>${data.meta.working_days}</strong><br><small class="text-muted">Working Days</small></div>
		  <div class="col border-right"><strong class="text-success">${data.meta.present_days}</strong><br><small class="text-muted">Present</small></div>
		  <div class="col border-right"><strong class="text-danger">${data.meta.absent_days}</strong><br><small class="text-muted">Absent</small></div>
		  <div class="col border-right"><strong>${data.meta.paid_leave_days}</strong><br><small class="text-muted">Paid Leave</small></div>
	  `;
	  $('#mp_working_days').val(data.meta.working_days || 0);
	  $('#mp_present_days').val(data.meta.present_days || 0);
	  $('#mp_absent_days').val(data.meta.absent_days || 0);
	  $('#mp_paid_leave_days').val(data.meta.paid_leave_days || 0);
	  $('#mp_holidays_count').val(data.meta.holidays || 0);

	  $('#mp_summary_container').html(summaryHtml);
	  $('#section_summary').slideDown();
  }

  // 3. Earnings
  $('#mp_basic_salary').val(formatMoney(data.basicSalary));

  let html = '';

  // Allowances
  if (data.allowances && data.allowances.length) {
	  data.allowances.forEach((a, i) => {
		  html += rowHtml('allowance_' + (a.id || i), a.title, a.amount, false);
	  });
	  $('#mp_allowances_container').html(html);
  } else {
	  $('#mp_allowances_container').empty();
  }

  // Commissions
  html = '';
  if (data.commissions && data.commissions.length) {
	  data.commissions.forEach((c, i) => html += rowHtml('commission_' + (c.id || i), c.title, c.amount, true));
	  $('#mp_commissions_container').html(html);
  } else {
	  $('#mp_commissions_container').empty();
  }

  // Overtime
  html = '';
  if (data.overtime && data.overtime.length) {
	  data.overtime.forEach((o, i) => html += rowHtml('overtime_' + (o.id || i), o.title, o.amount, false));
	  $('#mp_overtime_container').html(html);
  } else {
	  $('#mp_overtime_container').empty();
  }
  // Extra OT 
  html = '';
  if (data.extraOTAmount && data.extraOTAmount > 0) {
	  html =
		  `<div class="form-group row mb-1 mp-row align-items-center" data-key="extra_ot_0">
			  <label class="col-sm-7 col-form-label text-truncate" title="Extra hours OT">Extra hours OT</label>
			  <div class="col-sm-5">
				  <div class="input-group input-group-sm">
					  <input type="number" step="0.01" class="form-control text-right mp-edit mp-field" name="extra_ot_0" value="${parseFloat(data.extraOTAmount||0).toFixed(2)}" >
				  </div>
			  </div>
		  </div>`;
	  $('#mp_extra_ot_container').html(html);
  } else {
	  $('#mp_extra_ot_container').empty();
  }

  //Paid Leave Amount
  html = '';
  if (data.paidLeaveAmount && data.paidLeaveAmount > 0) {
	  html =
		  `<div class="form-group row mb-1 mp-row align-items-center" data-key="paid_leave_0">
			  <label class="col-sm-7 col-form-label text-truncate" title="Paid Leave Amount">Paid Leave Amount</label>
			  <div class="col-sm-5">
				  <div class="input-group input-group-sm">
					  <input type="number" step="0.01" class="form-control text-right mp-edit mp-field" name="paid_leave_0" value="${parseFloat(data.paidLeaveAmount||0).toFixed(2)}" readonly>
				  </div>
			  </div>
		  </div>`;
	  $('#mp_paid_leave_container').html(html);
  } else {
	  $('#mp_paid_leave_container').empty();
  }

  // Other Payments
  html = '';
  if (data.otherPayments && data.otherPayments.length) {
	  data.otherPayments.forEach((op, i) => html += rowHtml('other_' + (op.id || i), op.title, op.amount, true));
	  $('#mp_otherpayments_container').html(html);
  } else {
	  $('#mp_otherpayments_container').empty();
  }

  // 4. Deductions
  // Statutory
  html = '';
  if (data.statutories && data.statutories.length) {
	  data.statutories.forEach((d, i) => html += rowHtml('statutory_' + (d.id || i), d.title, d.amount, true));
	  $('#mp_deductions_container').html(html);
  } else {
	  $('#mp_deductions_container').empty();
  }

  // pf / Funds
  html = '';
  if (data.funds && data.funds.length) {
	  data.funds.forEach((f, i) => html += rowHtml('fund_' + (f.id || i), f.title, f.amount, true));
	  $('#mp_funds_container').html(html);
  } else {
	  $('#mp_funds_container').empty();
  }

  // Loans
  html = '';
  if (data.loans && data.loans.length) {
	  data.loans.forEach((l, i) => html += rowHtml('loan_' + (l.id || i), l.title, l.amount, true));
	  $('#mp_loans_container').html(html);
  } else {
	  $('#mp_loans_container').empty();
  }

  // 5. Governement Salary
  if (data.government.govNetSalary) {
	  $('#mp_gov_net_salary').val(formatMoney(data.government.govNetSalary));
  } else {
	  $('#mp_gov_net_salary').val();
  }

  html = '';
  if (data.overtime && data.overtime.length) {
	  data.overtime.forEach((o, i) => html += rowHtml('gov_overtime_' + (o.id || i), o.title, o.amount, false));
	  $('#mp_gov_overtime_container').html(html);
  } else {
	  $('#mp_gov_overtime_container').empty();
  }

  recalcAll();
}

// Logic: Calculation
function recalcAll() {
  let addSum = 0;
  let dedSum = 0;

  // Additions
  $('#mp_allowances_container .mp-field').each(function() {
	  addSum += parseFloat($(this).val() || 0);
  });
  $('#mp_commissions_container .mp-field').each(function() {
	  addSum += parseFloat($(this).val() || 0);
  });
  $('#mp_overtime_container .mp-field').each(function() {
	  addSum += parseFloat($(this).val() || 0);
  });
  $('#mp_extra_ot_container .mp-field').each(function() {
	  addSum += parseFloat($(this).val() || 0);
  });
  $('#mp_paid_leave_container .mp-field').each(function() {
	  addSum += parseFloat($(this).val() || 0);
  });
  $('#mp_otherpayments_container .mp-field').each(function() {
	  addSum += parseFloat($(this).val() || 0);
  });

  const manualAdd = parseFloat($('#manual_additions').val() || 0);
  const basic = parseFloat($('#mp_basic_salary').val() || 0);

  const gross = basic + addSum + manualAdd;
  $('#mp_gross_salary').val(formatMoney(gross));

  // Deductions
  $('#mp_deductions_container .mp-field').each(function() {
	  dedSum += parseFloat($(this).val() || 0);
  });
  $('#mp_funds_container .mp-field').each(function() {
	  dedSum += parseFloat($(this).val() || 0);
  });
  $('#mp_loans_container .mp-field').each(function() {
	  dedSum += parseFloat($(this).val() || 0);
  });

  const pfEmp = parseFloat($('input[name="pf_employee"]').val() || 0);
  const manualDed = parseFloat($('#manual_deductions').val() || 0);

  const totalDed = dedSum + pfEmp + manualDed;

  const net = gross - totalDed;

  $('#mp_net_salary').val(formatMoney(net));
  $('#mp_payment_amount').val(formatMoney(net));
  $('#disp_net_salary').text(formatMoney(net));
}

$(document).on('input', '.mp-field, .editable-sum', recalcAll);

// Submit Logic

$('#dialog_make_payment_form').on('submit', function(e) {
  e.preventDefault();
  $('#mp_submit_btn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

  $.ajax({
	  url: '<?php echo site_url("admin/payroll/add_pay_monthly") ?>',
	  method: 'POST',
	  data: $(this).serializeArray(),
	  dataType: 'json'
  }).done(function(res) {
	  if (res.error) {
		  toastr.error(res.error);
	  } else {
		  toastr.success(res.result);
		  var xin_table = $("#xin_table").dataTable({
			  bDestroy: true,
			  ajax: {
				  url: site_url +
					  "payroll/payslip_list/",
				  type: "GET",
			  },
			  fnDrawCallback: function(settings) {
				  $('[data-toggle="tooltip"]').tooltip();
			  },
		  });
	  }
	  $('#mp_submit_btn').prop('disabled', false).html('<i class="fa fa-check"></i> Pay');
  }).fail(function() {
	  toastr.error('Server error.');
	  $('#mp_submit_btn').prop('disabled', false).html('<i class="fa fa-check"></i> Pay');
  });
});

// Init
<?php if (isset($employee_id) && isset($pay_date)): ?>
  loadPayslipData(<?php echo (int)$employee_id; ?>, '<?php echo $pay_date; ?>');
<?php endif; ?>
});
</script>
*/ ?>
