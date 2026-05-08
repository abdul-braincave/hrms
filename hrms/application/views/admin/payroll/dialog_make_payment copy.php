<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['employee_id']) && $_GET['data'] == 'payment' && $_GET['type'] == 'monthly_payment') { ?>
	<?php
	function time_to_hours($start, $end)
	{
		if ($start == '' || $end == '') return 0;

		$start_ts = strtotime($start);
		$end_ts   = strtotime($end);

		if ($end_ts <= $start_ts) return 0;

		$diff_seconds = $end_ts - $start_ts;

		return round($diff_seconds / 3600, 2);
	}
	$system = $this->Xin_model->read_setting_info(1);
	$payment_month = strtotime('01-' . $this->input->get('pay_date'));
	// office shift
	$office_shift = $this->Timesheet_model->read_office_shift_information($office_shift_id);
	// echo $this->input->get('pay_date');
	$p_month = date('F Y', strtotime('01-' . $this->input->get('pay_date')));
	if ($wages_type == 1) {
		if ($system[0]->is_half_monthly == 1) {
			//if($half_deduct_month==2){
			$basic_salary = $basic_salary / 2;
			//} else {
			//$basic_salary = $basic_salary;
			//}
		} else {
			$basic_salary = $basic_salary;
		}
	} else {
		$basic_salary = $daily_wages;
	}
	?>
	<?php


	// new add
	$ordinary_wage = 0;
	$ow = 0;
	$ow_cpf_employer = 0;
	$ow_cpf_employee = 0;
	$aw = 0;
	$aw_cpf_employer = 0;
	$aw_cpf_employee = 0;
	// end new add




	$g_ordinary_wage = 0;
	$g_additional_wage = 0;
	$g_shg = 0;
	$g_sdl = 0;

	$g_ordinary_wage += $basic_salary;
	$g_shg += $basic_salary;
	$g_sdl += $basic_salary;

	$pay_date = $this->input->get('pay_date');
	//Allowance
	$allowance_amount = 0;
	$gross_allowance_amount = 0;
	$salary_allowances = $this->Employees_model->getEmployeeMonthlyAllowance($user_id, $pay_date);
	if ($salary_allowances) {
		foreach ($salary_allowances as $sa) {
			if ($sa->is_fixed == 1) {
				$cal_allowance_amount = $sa->allowance_amount;
			} else {
				$cal_allowance_amount = ($basic_salary * $sa->allowance_amount) / 100;
			}
			if ($system[0]->is_half_monthly == 1) {
				if ($system[0]->half_deduct_month == 2) {
					$eallowance_amount = $cal_allowance_amount / 2;
				} else {
					$eallowance_amount = $cal_allowance_amount;
				}
			} else {
				$eallowance_amount = $cal_allowance_amount;
			}

			if (!empty($sa->salary_month)) {
				$g_additional_wage += $eallowance_amount;
			} else {
				$g_ordinary_wage += $eallowance_amount;
				if ($sa->id == 2) {
					$gross_allowance_amount = $eallowance_amount;
				}
			}

			if ($sa->sdl == 1) {
				$g_sdl += $eallowance_amount;
			}
			if ($sa->shg == 1) {
				$g_shg += $eallowance_amount;
			}

			$allowance_amount += $eallowance_amount;
		}
	}



	//3: Gross rate of pay (unpaid leave deduction)
	$holidays_count = 0;
	$no_of_working_days = 0;
	// $month_start_date = new DateTime($pay_date . '-01');
	$month_start_date = new DateTime('01-' . $pay_date);
	$month_end_date = new DateTime($month_start_date->format('Y-m-t'));
	$month_end_date->modify('+1 day');
	$interval = new DateInterval('P1D');
	$period = new DatePeriod($month_start_date, $interval, $month_end_date);
	foreach ($period as $p) {
		$p_day = $p->format('l');
		$p_date = $p->format('Y-m-d');

		//holidays in a month
		$is_holiday = $this->Timesheet_model->is_holiday_on_date($company_id, $p_date);
		if ($is_holiday) {
			$holidays_count += 1;
		}

		//working days excluding holidays based on office shift
		if ($p_day == 'Monday') {
			if ($office_shift[0]->monday_in_time != '') {
				$no_of_working_days += 1;
			}
		} else if ($p_day == 'Tuesday') {
			if ($office_shift[0]->tuesday_in_time != '') {
				$no_of_working_days += 1;
			}
		} else if ($p_day == 'Wednesday') {
			if ($office_shift[0]->wednesday_in_time != '') {
				$no_of_working_days += 1;
			}
		} else if ($p_day == 'Thursday') {
			if ($office_shift[0]->thursday_in_time != '') {
				$no_of_working_days += 1;
			}
		} else if ($p_day == 'Friday') {
			if ($office_shift[0]->friday_in_time != '') {
				$no_of_working_days += 1;
			}
		} else if ($p_day == 'Saturday') {
			if ($office_shift[0]->saturday_in_time != '') {
				$no_of_working_days += 1;
			}
		} else if ($p_day == 'Sunday') {
			if ($office_shift[0]->sunday_in_time != '') {
				$no_of_working_days += 1;
			}
		}
	}

	//unpaid leave
	$unpaid_leave_amount = 0;
	$leaves_taken_count = 0;
	$leave_period = array();
	$unpaid_leaves = $this->Employees_model->getEmployeeMonthUnpaidLeaves($user_id, $pay_date);
	if ($unpaid_leaves) {
		foreach ($unpaid_leaves as $k => $l) {
			// $pay_date_month = new DateTime($pay_date . '-01');
			$pay_date_month = new DateTime('01-' . $pay_date);
			$l_from_date = new DateTime($l->from_date);
			$l_to_date = new DateTime($l->to_date);

			if ($l_from_date->format('m') == $l_to_date->format('m')) {
				$start_date = $l_from_date;
				$end_date = $l_to_date;
			} elseif ($l_from_date->format('m') == $pay_date_month->format('m')) {
				$start_date = $l_from_date;
				$end_date = new DateTime($start_date->format('Y-m-t'));
			} elseif ($l_to_date->format('m') == $pay_date_month->format('m')) {
				$start_date = $pay_date_month;
				$end_date = $l_to_date;
			}
			$end_date->modify('+1 day');
			$interval = new DateInterval('P1D');
			$period = new DatePeriod($start_date, $interval, $end_date);
			foreach ($period as $d) {
				$p_day = $d->format('l');
				if ($p_day == 'Monday') {
					if ($office_shift[0]->monday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				} else if ($p_day == 'Tuesday') {
					if ($office_shift[0]->tuesday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				} else if ($p_day == 'Wednesday') {
					if ($office_shift[0]->wednesday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				} else if ($p_day == 'Thursday') {
					if ($office_shift[0]->thursday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				} else if ($p_day == 'Friday') {
					if ($office_shift[0]->friday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				} else if ($p_day == 'Saturday') {
					if ($office_shift[0]->saturday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				} else if ($p_day == 'Sunday') {
					if ($office_shift[0]->sunday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				}
			}
			$leave_period[$k]['is_half'] = $l->is_half_day;
			// if(count($leave_period) > 0) {
			// 	if($l->is_half_day == 0) {
			// 		$leaves_taken_count += count($leave_period);
			// 	}else {
			// 		$leaves_taken_count += count($leave_period)  / 2;
			// 	}
			// }
		}
	}

	$no_of_days_worked = ($no_of_working_days - ($leaves_taken_count + $holidays_count)) + $holidays_count;
	$gross_pay = round((($basic_salary + $gross_allowance_amount) / $no_of_working_days) * $no_of_days_worked, 2);
	$unpaid_leave_amount = ($basic_salary + $gross_allowance_amount) - $gross_pay;
	$g_ordinary_wage -= $unpaid_leave_amount;
	// ======================
	// Daily Rate Calculation
	// ======================

	$daily_rate = 0;
	if ($no_of_working_days > 0) {
		$daily_rate = ($basic_salary + $gross_allowance_amount) / $no_of_working_days;
	}

	// ======================
	// PAID LEAVE CALCULATION
	// ======================

	$paid_leaves = $this->Employees_model->getEmployeeMonthPaidLeaves($user_id, $pay_date);
	$paid_leave_amount = 0;
	$paid_leave_days = 0;
	$paid_leave_dates = [];

	if ($paid_leaves) {
		foreach ($paid_leaves as $leave) {

			$start = new DateTime($leave->from_date);
			$end   = new DateTime($leave->to_date);
			$end->modify('+1 day');

			$period = new DatePeriod($start, new DateInterval('P1D'), $end);

			foreach ($period as $d) {
				$day = $d->format('l');

				// Is this a working day based on office shift?
				if (
					($day == 'Monday'    && $office_shift[0]->monday_in_time != '') ||
					($day == 'Tuesday'   && $office_shift[0]->tuesday_in_time != '') ||
					($day == 'Wednesday' && $office_shift[0]->wednesday_in_time != '') ||
					($day == 'Thursday'  && $office_shift[0]->thursday_in_time != '') ||
					($day == 'Friday'    && $office_shift[0]->friday_in_time != '') ||
					($day == 'Saturday'  && $office_shift[0]->saturday_in_time != '') ||
					($day == 'Sunday'    && $office_shift[0]->sunday_in_time != '')
				) {

					// Add date
					$paid_leave_dates[] = $d->format('Y-m-d');

					// Count properly
					if ($leave->is_half_day == 1) {
						$paid_leave_days += 0.5;
					} else {
						$paid_leave_days += 1;
					}
				}
			}
		}
	}

	$paid_leave_amount = round($daily_rate * $paid_leave_days, 2);
	$g_ordinary_wage += $paid_leave_amount;




	// Absent day Calculation
	$present_days = 0;
	$absent_days = 0;

	// Prepare date range for the month
	$month_start_date = new DateTime('01-' . $pay_date);
	$month_end_date   = new DateTime($month_start_date->format('Y-m-t'));
	$month_end_date->modify('+1 day');
	$interval = new DateInterval('P1D');
	$period   = new DatePeriod($month_start_date, $interval, $month_end_date);

	foreach ($period as $p) {
		$p_date = $p->format('d-m-Y');
		$p_day  = $p->format('l');

		// Skip weekends/holidays (since already excluded from $no_of_working_days)
		if ($p_day == 'Monday'   && $office_shift[0]->monday_in_time   == '') continue;
		if ($p_day == 'Tuesday'  && $office_shift[0]->tuesday_in_time  == '') continue;
		if ($p_day == 'Wednesday' && $office_shift[0]->wednesday_in_time == '') continue;
		if ($p_day == 'Thursday' && $office_shift[0]->thursday_in_time == '') continue;
		if ($p_day == 'Friday'   && $office_shift[0]->friday_in_time   == '') continue;
		if ($p_day == 'Saturday' && $office_shift[0]->saturday_in_time == '') continue;
		if ($p_day == 'Sunday'   && $office_shift[0]->sunday_in_time   == '') continue;

		// Skip holidays
		$is_holiday = $this->Timesheet_model->is_holiday_on_date($company_id, $p->format('Y-m-d'));
		if ($is_holiday) continue;

		// ✅ Check attendance
		$attendance = $this->Timesheet_model->get_total_work_for_month($user_id, $p_date);
		if (!empty($attendance)) {
			$present_days++;
		}
	}

	$absent_days = $no_of_working_days - $present_days;
	if ($absent_days < 0) {
		$absent_days = 0;
	}

	$absent_deduction = 0;
	if ($no_of_working_days > 0) {
		$absent_deduction = round((($basic_salary + $gross_allowance_amount) / $no_of_working_days) * $absent_days, 2);
	}

	$no_of_days_worked = $present_days;
	$gross_pay = round((($basic_salary + $gross_allowance_amount) / $no_of_working_days) * $present_days, 2);
	$unpaid_leave_amount = ($basic_salary + $gross_allowance_amount) - $gross_pay;

	// 3: all loan/deductions
	$salary_loan_deduction = $this->Employees_model->read_salary_loan_deductions($user_id);
	$count_loan_deduction = $this->Employees_model->count_employee_deductions($user_id);
	$loan_de_amount = 0;
	if ($count_loan_deduction > 0) {
		foreach ($salary_loan_deduction as $sl_salary_loan_deduction) {
			if ($system[0]->is_half_monthly == 1) {
				if ($system[0]->half_deduct_month == 2) {
					$er_loan = $sl_salary_loan_deduction->loan_deduction_amount / 2;
				} else {
					$er_loan = $sl_salary_loan_deduction->loan_deduction_amount;
				}
			} else {
				$er_loan = $sl_salary_loan_deduction->loan_deduction_amount;
			}
			$loan_de_amount += $er_loan;
		}
	} else {
		$loan_de_amount = 0;
	}

	// 4: other payment
	$other_payments = $this->Employees_model->set_employee_other_payments($user_id);
	$other_payments_amount = 0;
	if (!is_null($other_payments)):
		foreach ($other_payments->result() as $sl_other_payments) {
			if ($system[0]->is_half_monthly == 1) {
				if ($system[0]->half_deduct_month == 2) {
					$epayments_amount = $sl_other_payments->payments_amount / 2;
				} else {
					$epayments_amount = $sl_other_payments->payments_amount;
				}
			} else {
				$epayments_amount = $sl_other_payments->payments_amount;
			}
			$other_payments_amount += $epayments_amount;
		}
	endif;
	// 5: commissions

	$commissions_amount = 0;
	$commissions = $this->Employees_model->getEmployeeMonthlyCommission($user_id, $pay_date);
	if ($commissions) {
		foreach ($commissions as $c) {
			if ($c->is_fixed == 1) {
				$cal_ecommissions_amount = $c->commission_amount;
			} else {
				$cal_ecommissions_amount = ($basic_salary * $c->commission_amount) / 100;
			}
			if ($system[0]->is_half_monthly == 1) {
				if ($system[0]->half_deduct_month == 2) {
					$ecommissions_amount = $cal_ecommissions_amount / 2;
				} else {
					$ecommissions_amount = $cal_ecommissions_amount;
				}
			} else {
				$ecommissions_amount = $cal_ecommissions_amount;
			}
			if ($c->commission_type == 9) {
				$g_ordinary_wage += $ecommissions_amount;
			} elseif ($c->commission_type == 10) {
				$g_additional_wage += $ecommissions_amount;
			}

			if ($c->sdl == 1) {
				$g_sdl += $ecommissions_amount;
			}
			if ($c->shg == 1) {
				$g_shg += $ecommissions_amount;
			}

			$commissions_amount += $ecommissions_amount;
		}
	}

	//share options
	$share_options_amount = 0;
	$share_options = $this->Employees_model->getEmployeeShareOptions($user_id, $pay_date);
	if ($share_options) {
		$eebr_amount = 0;
		$eris_amount = 0;
		foreach ($share_options as $s) {
			$scheme = $s->so_scheme;
			if ($scheme == 1) {
				$price_doe = $s->price_date_of_excercise;
				$price_ex = $s->excercise_price;
				$no_shares = $s->no_of_shares;
				$amount = ($price_doe - $price_ex) * $no_shares;
				$eebr_amount += $amount;
			} else {
				$price_doe = $s->price_date_of_excercise;
				$price_dog = $s->price_date_of_grant;
				$price_ex = $s->excercise_price;
				$no_shares = $s->no_of_shares;

				$tax_exempt_amount = ($price_doe - $price_dog) * $no_shares;
				$tax_no_exempt_amount = ($price_dog - $price_ex) * $no_shares;
				$eris_amount += $tax_exempt_amount + $tax_no_exempt_amount;
			}
		}
		$share_options_amount = round($eebr_amount + $eris_amount, 2);
		$g_additional_wage += $share_options_amount;
		$g_sdl += $share_options_amount;
		$g_shg += $share_options_amount;
	}

	// 6: statutory deductions
	$statutory_deductions = $this->Employees_model->set_employee_statutory_deductions($user_id);

	if (!is_null($statutory_deductions)) {
		$statutory_deductions_amount = 0;

		foreach ($statutory_deductions->result() as $sl_statutory_deductions) {

			if ($sl_statutory_deductions->is_fixed == 1) {
				$single_sd = $sl_statutory_deductions->deduction_amount;
			} else {
				$single_sd = ($basic_salary * $sl_statutory_deductions->deduction_amount) / 100;
			}

			if ($sl_statutory_deductions->statutory_options == 5 || $sl_statutory_deductions->statutory_options == 6 || $sl_statutory_deductions->statutory_options == 7) {
				$single_sd = ($basic_salary * $sl_statutory_deductions->deduction_amount) / 100;
			} else if ($sl_statutory_deductions->statutory_options == 8) {
				$single_sd = $sl_statutory_deductions->deduction_amount;
			}

			if ($system[0]->is_half_monthly == 1 && $system[0]->half_deduct_month == 2) {
				$single_sd = $single_sd / 2;
			}

			// 3. Add the final amount to the total
			$statutory_deductions_amount += $single_sd;
		}
	}

	// 7: overtime
	// $salary_overtime = $this->Employees_model->read_salary_overtime($user_id);
	// $count_overtime = $this->Employees_model->count_employee_overtime($user_id);
	// $overtime_amount = 0;
	// if($count_overtime > 0) {
	// 	foreach($salary_overtime as $sl_overtime){
	// 		if($system[0]->is_half_monthly==1){
	// 			if($system[0]->half_deduct_month==2){
	// 				$eovertime_hours = $sl_overtime->overtime_hours/2;
	// 				$eovertime_rate = $sl_overtime->overtime_rate/2;
	// 			} else {
	// 				$eovertime_hours = $sl_overtime->overtime_hours;
	// 				$eovertime_rate = $sl_overtime->overtime_rate;
	// 			}
	// 		} else {
	// 			$eovertime_hours = $sl_overtime->overtime_hours;
	// 			$eovertime_rate = $sl_overtime->overtime_rate;
	// 		}
	// 		$overtime_amount += $eovertime_hours * $eovertime_rate;
	// 		//$overtime_total = $sl_overtime->overtime_hours * $sl_overtime->overtime_rate;
	// 		//$overtime_amount += $overtime_total;
	// 	}
	// } else {
	// 	$overtime_amount = 0;
	// }
	$overtime_amount = 0;
	$overtime = $this->Overtime_request_model->getEmployeeMonthOvertime($user_id, $pay_date);
	if ($overtime) {
		$ot_hrs = 0;
		$ot_mins = 0;
		foreach ($overtime as $ot) {
			$total_hours = explode(':', $ot->total_hours);
			$ot_hrs += $total_hours[0];
			$ot_mins += $total_hours[1];
		}
		if ($ot_mins > 0) {
			$ot_hrs += round($ot_mins / 60, 2);
		}

		//overtime rate
		$overtime_rate = $this->Employees_model->getEmployeeOvertimeRate($user_id);
		if ($overtime_rate) {
			$rate = $overtime_rate->overtime_pay_rate;
		} else {
			$week_hours = 0;
			if ($office_shift_id) {
				$shift = $this->Employees_model->read_shift_information($office_shift_id);
				if ($shift) {
					if ($shift[0]->monday_in_time != '' && $shift[0]->monday_out_time != '') {
						$time1 = $shift[0]->monday_in_time;
						$time2 = $shift[0]->monday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
					if ($shift[0]->tuesday_in_time != '' && $shift[0]->tuesday_out_time != '') {
						$time1 = $shift[0]->tuesday_in_time;
						$time2 = $shift[0]->tuesday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
					if ($shift[0]->wednesday_in_time != '' && $shift[0]->wednesday_out_time != '') {
						$time1 = $shift[0]->wednesday_in_time;
						$time2 = $shift[0]->wednesday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
					if ($shift[0]->thursday_in_time != '' && $shift[0]->thursday_out_time != '') {
						$time1 = $shift[0]->thursday_in_time;
						$time2 = $shift[0]->thursday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
					if ($shift[0]->friday_in_time != '' && $shift[0]->friday_out_time != '') {
						$time1 = $shift[0]->friday_in_time;
						$time2 = $shift[0]->friday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
					if ($shift[0]->saturday_in_time != '' && $shift[0]->saturday_out_time != '') {
						$time1 = $shift[0]->saturday_in_time;
						$time2 = $shift[0]->saturday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
					if ($shift[0]->sunday_in_time != '' && $shift[0]->sunday_out_time != '') {
						$time1 = $shift[0]->sunday_in_time;
						$time2 = $shift[0]->sunday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
				}
			} else {
				$week_hours = 40;
			}
			$rate = round((12 * $basic_salary) / (52 * $week_hours), 2);
		}
		if ($ot_hrs > 0) {
			$overtime_amount = round($ot_hrs * $rate, 2);
		}
		if ($system[0]->is_half_monthly == 1) {
			if ($system[0]->half_deduct_month == 2) {
				$overtime_amount = $overtime_amount / 2;
			}
		}
		$g_ordinary_wage += $overtime_amount;
	}


	// ==========================
	// Hour Overtime Calculation
	// ==========================
	$total_extra_ot_hours = 0;
	$total_extra_ot_amount = 0;
	if ($extra_hours_status == 1) {
		foreach ($period as $d) {
			$att_date = $d->format('d-m-Y');
			$day_name = $d->format('l');
			$shift_out = '';
			// find shift out time
			switch ($day_name) {
				case 'Monday':
					$shift_in  = $office_shift[0]->monday_in_time;
					$shift_out = $office_shift[0]->monday_out_time;
					break;

				case 'Tuesday':
					$shift_in  = $office_shift[0]->tuesday_in_time;
					$shift_out = $office_shift[0]->tuesday_out_time;
					break;

				case 'Wednesday':
					$shift_in  = $office_shift[0]->wednesday_in_time;
					$shift_out = $office_shift[0]->wednesday_out_time;
					break;

				case 'Thursday':
					$shift_in  = $office_shift[0]->thursday_in_time;
					$shift_out = $office_shift[0]->thursday_out_time;
					break;

				case 'Friday':
					$shift_in  = $office_shift[0]->friday_in_time;
					$shift_out = $office_shift[0]->friday_out_time;
					break;

				case 'Saturday':
					$shift_in  = $office_shift[0]->saturday_in_time;
					$shift_out = $office_shift[0]->saturday_out_time;
					break;

				case 'Sunday':
					$shift_in  = $office_shift[0]->sunday_in_time;
					$shift_out = $office_shift[0]->sunday_out_time;
					break;
			}
			if ($shift_out == '') continue;

			$working_hour_per_day = time_to_hours($shift_in, $shift_out);

			$hourly_salary_rate = round($daily_rate / $working_hour_per_day, 2);

			$extra_ot = $this->Timesheet_model->calculate_extra_ot($user_id, $att_date, $shift_out);

			$total_extra_ot_hours += $extra_ot;
			$total_extra_ot_amount += round($extra_ot * $hourly_salary_rate, 2);
		}
	}

	// dd($total_extra_ot_hours, $total_extra_ot_amount);

	$g_ordinary_wage += $total_extra_ot_amount;

	// all other payment
	$all_other_payment = $other_payments_amount + $share_options_amount;

	$gross_salary = $basic_salary + $allowance_amount + $commissions_amount + $overtime_amount + $all_other_payment;
	// add amount
	$add_salary = $allowance_amount + $basic_salary + $overtime_amount + $all_other_payment + $commissions_amount;
	// add amount
	// $net_salary_default = $add_salary - $loan_de_amount - $statutory_deductions_amount - $unpaid_leave_amount;
	$sta_salary = $allowance_amount + $basic_salary;

	$estatutory_deductions = $statutory_deductions_amount;
	// net salary + statutory deductions
	// $net_salary = $net_salary_default;




	$net_salary_default = $add_salary - $loan_de_amount - $statutory_deductions_amount - $unpaid_leave_amount + $paid_leave_amount + $total_extra_ot_amount;
	$net_salary = number_format((float)$net_salary_default, 2, '.', '');

	/**
	 * Author : Syed Anees
	 * Sub Functionality : CPF on Gross Salary
	 */
	$emp_dob = $dob;
	$dob = new DateTime($emp_dob);
	// $today = new DateTime($this->input->get('pay_date'));
	$today = new DateTime('01-' . $this->input->get('pay_date'));
	$age = $dob->diff($today);
	$age_year = $age->y;
	$age_month = $age->m;

	$age_upto = $this->Cpf_options_model->get_option_value('emp_upto_age');
	$age_above = $this->Cpf_options_model->get_option_value('emp_above_age');
	$ordinary_wage_cap = $this->Cpf_options_model->get_option_value('ordinary_wage_cap');

	$age_upto = $age_upto ? $age_upto->option_value : 0;
	$age_above = $age_above ? $age_above->option_value : 0;
	$ordinary_wage_cap = $ordinary_wage_cap ? $ordinary_wage_cap->option_value : 0;



	if ($age_month > 0) {
		$age_year = $age_year + 1;
	}
	if ($age_year < $age_upto) {
		$age_from = null;
		$age_to = $age_year;
	} elseif ($age_year > $age_above) {
		$age_from = $age_year;
		$age_to = null;
	} elseif ($age_year > $age_upto && $age_year <= $age_above) {
		$age_from = $age_year;
		$age_to = $age_year;
	} else {
		$age_from = null;
		$age_to = null;
	}

	$im_status = $this->Employees_model->getEmployeeImmigrationStatus($user_id);
	$cpf_contribution = '';
	if ($im_status) {
		$immigration_id = $im_status->immigration_id;
		if ($immigration_id == 2) {
			$issue_date = $im_status->issue_date;
			$i_date = new DateTime($issue_date);
			$today = new DateTime();
			$pr_age = $i_date->diff($today);
			$pr_age_year = $pr_age->y;
			$pr_age_month = $pr_age->m;
			if ($pr_age_year == 0 && $pr_age_month > 0) {
				// $cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, $age_from, $age_to, 2, 1);
				$cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, 2, $age_from, $age_to,  1);
			} elseif ($pr_age_year == 1 && $pr_age_month > 0) {
				// $cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, $age_from, $age_to, 2, 2);
				$cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, 2, $age_from, $age_to, 2);
				// print_r($pr_age_month);exit;
			} elseif ($pr_age_year >= 2) {
				// $cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year,2, $age_from, $age_to, 1);
				$cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, 2, $age_from, $age_to, 1);
			}
		} elseif ($immigration_id == 1) {
			// $cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, $age_from, $age_to, 1);
			$cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, 1, $age_from, $age_to);
		}
		if ($immigration_id == 1 || $immigration_id == 2) {
			if ($cpf_contribution) {
				$employee_contribution = $cpf_contribution->contribution_employee;
				$employer_contribution = $cpf_contribution->contribution_employer;
				$total_cpf_contribution = $cpf_contribution->total_cpf;

				// $ordinary_wage = ($allowance_amount + $basic_salary + $overtime_amount + $all_other_payment + $commissions_amount ) - ($loan_de_amount + $statutory_deductions_amount);
				$ordinary_wage = $g_ordinary_wage;

				if ($ordinary_wage > $ordinary_wage_cap) {
					$ow = $ordinary_wage_cap;
				} else {
					$ow = $ordinary_wage;
				}

				$cpf_total_ow = round(($total_cpf_contribution * $ow) / 100);
				$ow_cpf_employee = floor(($employee_contribution * $ow) / 100);
				$ow_cpf_employer = $cpf_total_ow - $ow_cpf_employee;


				$aw = $g_additional_wage;
				$cpf_total_aw = round(($total_cpf_contribution * $aw) / 100);
				$aw_cpf_employee = floor(($employee_contribution * $aw) / 100);
				$aw_cpf_employer = $cpf_total_aw - $aw_cpf_employee;


				$cpf_employee = $ow_cpf_employee + $aw_cpf_employee;
				$cpf_employer = $ow_cpf_employer + $aw_cpf_employer;



				$cpf_employee = number_format((float)$cpf_employee, 2, '.', '');
				$cpf_employer = number_format((float)$cpf_employer, 2, '.', '');
				$net_salary = $net_salary - $cpf_employee;
				$cpf_total = $cpf_employee + $cpf_employer;
			}
		} else {
			$ordinary_wage = $g_ordinary_wage;
			$ow = $ordinary_wage;
			$ow_cpf_employee = 0;
			$ow_cpf_employer = 0;

			$aw = $g_additional_wage;
			$aw_cpf_employee = 0;
			$aw_cpf_employer = 0;
		}
	}
	// echo $emp_dob. ' Date of Birth <br>';
	// echo $age_month . ' Age Month <br>';
	// echo $age_year . ' Age year <br>';
	// echo $age_upto . ' Age Upto <br>';
	// echo $age_above . ' Age Above <br>';
	// echo $age_from . ' Age from <br>';
	// echo $age_to . ' Age To <br>';
	// exit;


	//leave deduction
	// $net_salary = $net_salary - $ashg_fund_deduction_amount;

	$shg_fund_deduction_amount = 0;
	//Other Fund Contributions
	$employee_contributions = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($user_id);
	if ($employee_contributions) {
		$gross_s = $g_shg;
		$contribution_id = $employee_contributions->contribution_id;
		$contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);
		$shg_fund_deduction_amount += $contribution_amount;
		$net_salary = $net_salary - $shg_fund_deduction_amount;
	}

	$ashg_fund_deduction_amount = 0;

	$employee_ashg_contributions = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($user_id);
	if ($employee_ashg_contributions) {
		$gross_s = $g_shg;

		$contribution_id = $employee_ashg_contributions->contribution_id;
		$contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);
		$ashg_fund_deduction_amount += $contribution_amount;
		$net_salary = $net_salary - $ashg_fund_deduction_amount;
	}

	$sdl_total_amount = 0;
	if ($g_sdl > 1 && $g_sdl <= 800) {
		$sdl_total_amount += 2;
	} elseif ($g_sdl > 800 && $g_sdl <= 4500) {
		$sdl_amount = (0.25 * $g_sdl) / 100;
		$sdl_total_amount += $sdl_amount;
	} elseif ($g_sdl > 4500) {
		$sdl_total_amount += 11.25;
	}
	// $net_salary = $net_salary - $sdl_total_amount;

	$fund_deduction_amount = $shg_fund_deduction_amount + $ashg_fund_deduction_amount;
	$net_salary = number_format((float)$net_salary, 2, '.', '');

	// check
	$half_title = '1';
	if ($system[0]->is_half_monthly == 1) {
		$payment_check = $this->Payroll_model->read_make_payment_payslip_half_month_check($user_id, $this->input->get('pay_date'));
		if ($payment_check->num_rows() > 1) {
			$half_title = '';
		} else if ($payment_check->num_rows() > 0) {
			$half_title = '(' . $this->lang->line('xin_title_second_half') . ')';
		} else {
			$half_title = '(' . $this->lang->line('xin_title_first_half') . ')';
		}
		$half_title = $half_title;
	} else {
		$half_title = '';
	}
	?>
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
		</button>
		<h4 class="modal-title" id="edit-modal-data"><strong><?php echo $this->lang->line('xin_payment_for'); ?></strong>
			<?php echo $half_title; ?> <?php echo $p_month; ?></h4>
	</div>
	<div class="modal-body" style="overflow:auto; height:530px;">
		<?php $attributes = array('name' => 'pay_monthly', 'id' => 'pay_monthly', 'autocomplete' => 'off', 'class' => 'm-b-1'); ?>
		<?php $hidden = array('_method' => 'ADD'); ?>
		<?php echo form_open('admin/payroll/add_pay_monthly/', $attributes, $hidden); ?>
		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<input type="hidden" name="department_id" value="<?php echo $department_id; ?>" />
					<input type="hidden" name="designation_id" value="<?php echo $designation_id; ?>" />
					<input type="hidden" name="company_id" value="<?php echo $company_id; ?>" />
					<input type="hidden" name="location_id" value="<?php echo $location_id; ?>" />
					<label for="name"><?php echo $this->lang->line('xin_payroll_basic_salary'); ?></label>
					<input type="text" name="gross_salary" class="form-control" value="<?php echo $basic_salary; ?>">
					<input type="hidden" id="emp_id" value="<?php echo $user_id ?>" name="emp_id">
					<input type="hidden" value="<?php echo $user_id; ?>" name="u_id">
					<input type="hidden" value="<?php echo $basic_salary; ?>" name="basic_salary">
					<input type="hidden" value="<?php echo $gross_salary; ?>" name="gross_salary">
					<input type="hidden" value="<?php echo $wages_type; ?>" name="wages_type">
					<input type="hidden" value="<?php echo $office_shift_id; ?>" name="office_shift_id">
					<input type="hidden" value="<?php echo $this->input->get('pay_date'); ?>" name="pay_date" id="pay_date">
					<input type="hidden" value="<?php echo $ordinary_wage; ?>" name="ow_paid">
					<input type="hidden" value="<?php echo $ow; ?>" name="ow_cpf">
					<input type="hidden" value="<?php echo $ow_cpf_employer; ?>" name="ow_cpf_employer">
					<input type="hidden" value="<?php echo $ow_cpf_employee; ?>" name="ow_cpf_employee">
					<input type="hidden" value="<?php echo $aw; ?>" name="aw_paid">
					<input type="hidden" value="<?php echo $aw; ?>" name="aw_cpf">
					<input type="hidden" value="<?php echo $aw_cpf_employer; ?>" name="aw_cpf_employer">
					<input type="hidden" value="<?php echo $aw_cpf_employee; ?>" name="aw_cpf_employee">
					<input type="hidden" name="present_days" value="<?php echo $present_days; ?>">
					<input type="hidden" name="absent_days" value="<?php echo $absent_days; ?>">
					<!-- <input type="hidden" name="absent_deduction" value="<?php echo $absent_deduction; ?>"> -->

				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="leave_deductions">Leave Deductions</label>
					<input type="text" name="leave_deductions" class="form-control"
						value="<?php echo $unpaid_leave_amount; ?>" readonly>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4">
				<div class="form-group">
					<label for="present_days">Present Days</label>
					<input type="text" class="form-control" readonly
						value="<?php echo $present_days; ?>">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="absent_days">Absent Days</label>
					<input type="text" class="form-control" readonly
						value="<?php echo $absent_days; ?>">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="paid_leave_amount">Paid Leave Amount</label>
					<input type="text" name="paid_leave_amount" class="form-control" readonly
						value="<?php echo $paid_leave_amount; ?>">
				</div>
			</div>
		</div>

		<!-- <div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<label for="absent_deduction">Absent Day Deduction</label>
					<input type="text" class="form-control" readonly
						value="<?php echo $absent_deduction; ?>">
				</div>
			</div>
		</div> -->

		<div class="row">
			<div class="col-md-4">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_payroll_total_allowance'); ?></label>
					<input type="text" name="total_allowances" class="form-control" value="<?php echo $allowance_amount; ?>"
						readonly="readonly">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_hr_commissions'); ?></label>
					<input type="text" name="total_commissions" class="form-control"
						value="<?php echo $commissions_amount; ?>" readonly="readonly">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_payroll_total_loan'); ?></label>
					<input type="text" name="total_loan" class="form-control" value="<?php echo $loan_de_amount; ?>"
						readonly="readonly">
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_payroll_total_overtime'); ?></label>
					<input type="text" name="total_overtime" class="form-control" value="<?php echo $overtime_amount; ?>"
						readonly="readonly">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="total_extra_ot_hours">Extra Hours</label>
					<input type="number" step="0.01" class="form-control" name="total_extra_ot_hours"
						id="total_extra_ot_hours" value="<?php echo $total_extra_ot_hours; ?>">
				</div>
			</div>

			<div class="col-md-4">
				<div class="form-group">
					<label for="total_extra_ot_amount">Extra Hours Amount</label>
					<input type="number" step="0.01" class="form-control" name="total_extra_ot_amount"
						id="total_extra_ot_amount" value="<?php echo $total_extra_ot_amount; ?>">
				</div>
			</div>

		</div>
		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?></label>
					<input type="text" name="total_statutory_deductions" class="form-control"
						value="<?php echo $estatutory_deductions; ?>" readonly="readonly">
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_employee_set_other_payment'); ?></label>
					<input type="text" name="total_other_payments" class="form-control"
						value="<?php echo $all_other_payment; ?>" readonly="readonly">
				</div>
			</div>
		</div>
		<?php if (($immigration_id == 1 || $immigration_id == 2) && $cpf_contribution) { ?>
			<div class="row">
				<div class="col-md-4">
					<div class="form-group">
						<label for="total_cpf_employee">CPF Employee</label>
						<input type="text" name="total_cpf_employee" class="form-control" value="<?php echo $cpf_employee; ?>"
							readonly="readonly">
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label for="total_cpf_employer">CPF Employer</label>
						<input type="text" name="total_cpf_employer" class="form-control" value="<?php echo $cpf_employer; ?>"
							readonly="readonly">
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label for="total_cpf">Total CPF</label>
						<input type="text" name="total_cpf" class="form-control" value="<?php echo $cpf_total; ?>"
							readonly="readonly">
					</div>
				</div>
			</div>
		<?php } ?>

		<?php if ($employee_contributions || $fund_deduction_amount > 0) { ?>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<label for="total_fund_contribution">Contribution Funds <small>(MBMF, SINDA, CDAC, ECF)</small></label>
						<input type="text" name="total_fund_contribution" class="form-control"
							value="<?php echo $fund_deduction_amount; ?>" readonly="readonly">
					</div>
				</div>
			</div>
		<?php } ?>
		<?php if ($share_options_amount || $share_options_amount > 0) { ?>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<label for="total_fund_contribution">Share Options Amount</label>
						<input type="text" name="total_fund_contribution" class="form-control"
							value="<?php echo $share_options_amount; ?>" readonly="readonly">
					</div>
				</div>
			</div>
		<?php } ?>

		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_payroll_net_salary'); ?></label>
					<input type="text" id="net_salary" readonly="readonly" name="net_salary" class="form-control"
						value="<?php echo $net_salary; ?>">
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_payroll_payment_amount'); ?></label>
					<input type="text" id="payment_amount" readonly="readonly" name="payment_amount" class="form-control"
						value="<?php echo $net_salary; ?>">
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<span><strong>NOTE:</strong>
						<?php echo $this->lang->line('xin_payroll_total_allowance'); ?>,<?php echo $this->lang->line('xin_hr_commissions'); ?>,<?php echo $this->lang->line('xin_payroll_total_loan'); ?>,<?php echo $this->lang->line('xin_payroll_total_overtime'); ?>,<?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?>,<?php echo $this->lang->line('xin_employee_set_other_payment'); ?>
						are not editable.</span>
				</div>
			</div>
		</div>
		<div class="form-actions box-footer">
			<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_pay'))); ?>
		</div>
		<?php echo form_close(); ?>
	</div>
	</div>
	<script type="text/javascript">
		$(document).ready(function() {

			// ------------------------------
			// INIT VALUES
			// ------------------------------
			let net_salary = parseFloat($('#net_salary').val()) || 0;
			let initial_ot_hours = parseFloat($('#total_extra_ot_hours').val()) || 0;
			let initial_ot_amount = parseFloat($('#total_extra_ot_amount').val()) || 0;

			let base_net_salary = net_salary - initial_ot_amount;

			// If OT hours > 0, calculate hourly rate safely
			let ot_per_hours = 0;
			if (initial_ot_hours > 0) {
				ot_per_hours = initial_ot_amount / initial_ot_hours;
			}

			function updateNetSalary(extra_amount) {
				let new_salary = base_net_salary + extra_amount;
				$("#net_salary").val(new_salary.toFixed(2));
				$("#payment_amount").val(new_salary.toFixed(2));
			}

			// ------------------------------------
			// When HOURS change
			// ------------------------------------
			$(document).on("input", "#total_extra_ot_hours", function() {

				let hours = parseFloat($(this).val()) || 0;

				// Recalculate amount
				let new_ot_amount = hours * ot_per_hours;

				$("#total_extra_ot_amount").val(new_ot_amount.toFixed(2));

				updateNetSalary(new_ot_amount);
			});

			// ------------------------------------
			// When AMOUNT manually changes
			// ------------------------------------
			$(document).on("input", "#total_extra_ot_amount", function() {

				let hours = parseFloat($("#total_extra_ot_hours").val()) || 0;
				let new_amount = parseFloat($(this).val()) || 0;

				// Update hourly OT rate if hours exist
				// if (hours > 0) {
				// 	ot_per_hours = new_amount / hours;
				// }

				updateNetSalary(new_amount);
			});




			$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
			$('[data-plugin="select_hrm"]').select2({
				width: '100%'
			});

			// On page load: datatable					
			$("#pay_monthly").submit(function(e) {

				/*Form Submit*/
				e.preventDefault();
				var obj = $(this),
					action = obj.attr('name');
				//$('.save').prop('disabled', true);
				$.ajax({
					type: "POST",
					url: e.target.action,
					data: obj.serialize() +
						"&is_ajax=11&data=monthly&add_type=add_monthly_payment&form=" + action,
					cache: false,
					success: function(JSON) {
						console.log('here' + JSON);
						if (JSON.error != '') {
							toastr.error(JSON.error);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
						} else {
							$('.emo_monthly_pay').modal('toggle');
							var xin_table = $('#xin_table').dataTable({
								"bDestroy": true,
								"ajax": {
									url: "<?php echo site_url("admin/payroll/payslip_list") ?>?employee_id=<?php echo $this->input->get('employee_id'); ?>&company_id=<?php echo $company_id; ?>&month_year=<?php echo $this->input->get('pay_date'); ?>",
									type: 'GET'
								},
								"fnDrawCallback": function(settings) {
									$('[data-toggle="tooltip"]').tooltip();
								}
							});
							xin_table.api().ajax.reload(function() {
								toastr.success(JSON.result);
							}, true);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
						}
					},
					error: function(eData) {
						console.log("erooooo", eData);
					}
				});
			});
		});
	</script>
<?php
} else if (isset($_GET['jd']) && isset($_GET['employee_id']) && $_GET['data'] == 'hourly_payment' && $_GET['type'] == 'fhourly_payment') { ?>
	<?php
	$system = $this->Xin_model->read_setting_info(1);
	$payment_month = strtotime('01-' . $this->input->get('pay_date'));
	$p_month = date('F Y', $payment_month);
	$basic_salary = $basic_salary;
	$hourly_rate = $basic_salary;

	$pay_date = $this->input->get('pay_date');

	?>
	<?php




	// office shift
	$office_shift = $this->Timesheet_model->read_office_shift_information($office_shift_id);

	//overtime request
	$overtime_count = $this->Overtime_request_model->get_overtime_request_count($user_id, $this->input->get('month_year'));
	$re_hrs_old_int1 = 0;
	$re_hrs_old_seconds = 0;
	$re_pcount = 0;
	foreach ($overtime_count as $overtime_hr) {
		// total work			
		$request_clock_in =  new DateTime($overtime_hr->request_clock_in);
		$request_clock_out =  new DateTime($overtime_hr->request_clock_out);
		$re_interval_late = $request_clock_in->diff($request_clock_out);
		$re_hours_r  = $re_interval_late->format('%h');
		$re_minutes_r = $re_interval_late->format('%i');
		$re_total_time = $re_hours_r . ":" . $re_minutes_r . ":" . '00';

		$re_str_time = $re_total_time;

		$re_str_time = preg_replace("/^([\d]{1,2})\:([\d]{2})$/", "00:$1:$2", $re_str_time);

		sscanf($re_str_time, "%d:%d:%d", $hours, $minutes, $seconds);

		$re_hrs_old_seconds = $hours * 3600 + $minutes * 60 + $seconds;

		$re_hrs_old_int1 += $re_hrs_old_seconds;

		$re_pcount = gmdate("H", $re_hrs_old_int1);
	}
	$result = $this->Payroll_model->total_hours_worked($user_id, $pay_date);

	$hrs_old_int1 = 0;
	$pcount = 0;
	$Trest = 0;
	$total_time_rs = 0;
	$hrs_old_int_res1 = 0;
	foreach ($result->result() as $hour_work) {
		// total work			
		$clock_in =  new DateTime($hour_work->clock_in);
		$clock_out =  new DateTime($hour_work->clock_out);
		$interval_late = $clock_in->diff($clock_out);
		$hours_r  = $interval_late->format('%h');
		$minutes_r = $interval_late->format('%i');
		$total_time = $hours_r . ":" . $minutes_r . ":" . '00';

		$str_time = $total_time;

		$str_time = preg_replace("/^([\d]{1,2})\:([\d]{2})$/", "00:$1:$2", $str_time);

		sscanf($str_time, "%d:%d:%d", $hours, $minutes, $seconds);

		$hrs_old_seconds = $hours * 3600 + $minutes * 60 + $seconds;

		$hrs_old_int1 += $hrs_old_seconds;

		$pcount = gmdate("H", $hrs_old_int1);
	}
	$pcount = $pcount + $re_pcount;


	// 1: salary type
	if ($wages_type == 1) {
		// $wages_type = $this->lang->line('xin_payroll_basic_salary');
		if ($system[0]->is_half_monthly == 1) {
			$basic_salary = $basic_salary / 2;
		} else {
			$basic_salary = $basic_salary;
		}
		$p_class = 'emo_monthly_pay';
		$view_p_class = 'payroll_template_modal';
	} else if ($wages_type == 2) {
		// $wages_type = $this->lang->line('xin_employee_daily_wages');
		if ($pcount > 0) {
			$basic_salary = $pcount * $basic_salary;
		} else {
			$basic_salary = $pcount;
		}
		$p_class = 'emo_hourly_pay';
		$view_p_class = 'hourlywages_template_modal';
	} else {
		// $wages_type = $this->lang->line('xin_payroll_basic_salary');
		if ($system[0]->is_half_monthly == 1) {
			$basic_salary = $basic_salary / 2;
		} else {
			$basic_salary = $basic_salary;
		}
		$p_class = 'emo_monthly_pay';
		$view_p_class = 'payroll_template_modal';
	}

	// new add
	$ordinary_wage = 0;
	$ow = 0;
	$ow_cpf_employer = 0;
	$ow_cpf_employee = 0;
	$aw = 0;
	$aw_cpf_employer = 0;
	$aw_cpf_employee = 0;
	// end new add




	$g_ordinary_wage = 0;
	$g_additional_wage = 0;
	$g_shg = 0;
	$g_sdl = 0;

	$g_ordinary_wage += $basic_salary;
	$g_shg += $basic_salary;
	$g_sdl += $basic_salary;

	$pay_date = $this->input->get('pay_date');
	//Allowance
	$allowance_amount = 0;
	$gross_allowance_amount = 0;
	$salary_allowances = $this->Employees_model->getEmployeeMonthlyAllowance($user_id, $pay_date);
	if ($salary_allowances) {
		foreach ($salary_allowances as $sa) {
			if ($system[0]->is_half_monthly == 1) {
				if ($system[0]->half_deduct_month == 2) {
					$eallowance_amount = $sa->allowance_amount / 2;
				} else {
					$eallowance_amount = $sa->allowance_amount;
				}
			} else {
				$eallowance_amount = $sa->allowance_amount;
			}

			if (!empty($sa->salary_month)) {
				$g_additional_wage += $eallowance_amount;
			} else {
				$g_ordinary_wage += $eallowance_amount;
				if ($sa->id == 2) {
					$gross_allowance_amount = $eallowance_amount;
				}
			}

			if ($sa->sdl == 1) {
				$g_sdl += $eallowance_amount;
			}
			if ($sa->shg == 1) {
				$g_shg += $eallowance_amount;
			}

			$allowance_amount += $eallowance_amount;
		}
	}

	//3: Gross rate of pay (unpaid leave deduction)
	$holidays_count = 0;
	$no_of_working_days = 0;
	// $month_start_date = new DateTime($pay_date . '-01');
	$month_start_date = new DateTime('01-' . $pay_date);
	$month_end_date = new DateTime($month_start_date->format('Y-m-t'));
	$month_end_date->modify('+1 day');
	$interval = new DateInterval('P1D');
	$period = new DatePeriod($month_start_date, $interval, $month_end_date);
	foreach ($period as $p) {
		$p_day = $p->format('l');
		$p_date = $p->format('Y-m-d');

		//holidays in a month
		$is_holiday = $this->Timesheet_model->is_holiday_on_date($company_id, $p_date);
		if ($is_holiday) {
			$holidays_count += 1;
		}

		//working days excluding holidays based on office shift
		if ($p_day == 'Monday') {
			if ($office_shift[0]->monday_in_time != '') {
				$no_of_working_days += 1;
			}
		} else if ($p_day == 'Tuesday') {
			if ($office_shift[0]->tuesday_in_time != '') {
				$no_of_working_days += 1;
			}
		} else if ($p_day == 'Wednesday') {
			if ($office_shift[0]->wednesday_in_time != '') {
				$no_of_working_days += 1;
			}
		} else if ($p_day == 'Thursday') {
			if ($office_shift[0]->thursday_in_time != '') {
				$no_of_working_days += 1;
			}
		} else if ($p_day == 'Friday') {
			if ($office_shift[0]->friday_in_time != '') {
				$no_of_working_days += 1;
			}
		} else if ($p_day == 'Saturday') {
			if ($office_shift[0]->saturday_in_time != '') {
				$no_of_working_days += 1;
			}
		} else if ($p_day == 'Sunday') {
			if ($office_shift[0]->sunday_in_time != '') {
				$no_of_working_days += 1;
			}
		}
	}

	//unpaid leave
	$unpaid_leave_amount = 0;
	$leaves_taken_count = 0;
	$leave_period = array();
	$unpaid_leaves = $this->Employees_model->getEmployeeMonthUnpaidLeaves($user_id, $pay_date);
	if ($unpaid_leaves) {
		foreach ($unpaid_leaves as $k => $l) {
			// $pay_date_month = new DateTime($pay_date . '-01');
			$pay_date_month = new DateTime('01-' . $pay_date);
			$l_from_date = new DateTime($l->from_date);
			$l_to_date = new DateTime($l->to_date);

			if ($l_from_date->format('m') == $l_to_date->format('m')) {
				$start_date = $l_from_date;
				$end_date = $l_to_date;
			} elseif ($l_from_date->format('m') == $pay_date_month->format('m')) {
				$start_date = $l_from_date;
				$end_date = new DateTime($start_date->format('Y-m-t'));
			} elseif ($l_to_date->format('m') == $pay_date_month->format('m')) {
				$start_date = $pay_date_month;
				$end_date = $l_to_date;
			}
			$end_date->modify('+1 day');
			$interval = new DateInterval('P1D');
			$period = new DatePeriod($start_date, $interval, $end_date);
			foreach ($period as $d) {
				$p_day = $d->format('l');
				if ($p_day == 'Monday') {
					if ($office_shift[0]->monday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				} else if ($p_day == 'Tuesday') {
					if ($office_shift[0]->tuesday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				} else if ($p_day == 'Wednesday') {
					if ($office_shift[0]->wednesday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				} else if ($p_day == 'Thursday') {
					if ($office_shift[0]->thursday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				} else if ($p_day == 'Friday') {
					if ($office_shift[0]->friday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				} else if ($p_day == 'Saturday') {
					if ($office_shift[0]->saturday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				} else if ($p_day == 'Sunday') {
					if ($office_shift[0]->sunday_in_time != '') {
						$leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
						if ($l->is_half_day == 0) {
							$leaves_taken_count += 1;
						} else {
							$leaves_taken_count += 0.5;
						}
					}
				}
			}
			$leave_period[$k]['is_half'] = $l->is_half_day;
			// if(count($leave_period) > 0) {
			// 	if($l->is_half_day == 0) {
			// 		$leaves_taken_count += count($leave_period);
			// 	}else {
			// 		$leaves_taken_count += count($leave_period)  / 2;
			// 	}
			// }
		}
	}

	$no_of_days_worked = ($no_of_working_days - ($leaves_taken_count + $holidays_count)) + $holidays_count;
	$gross_pay = round((($basic_salary + $gross_allowance_amount) / $no_of_working_days) * $no_of_days_worked, 2);
	$unpaid_leave_amount = ($basic_salary + $gross_allowance_amount) - $gross_pay;

	// echo 'Working days : '. $no_of_working_days . '<br>';
	// echo 'Holidays : '. $holidays_count . '<br>';
	// echo 'Leaves : '. $leaves_taken_count . '<br>';
	// echo 'Leave Days : ('. implode(", " , $leave_period)  . ')<br>';
	// echo 'Days Worked : '. $no_of_days_worked . '<br>';
	// echo 'Basic Pay : '. $g_ordinary_wage . '<br>';
	// echo 'Gross Pay : '. $gross_pay . '<br>';
	$g_ordinary_wage -= $unpaid_leave_amount;
	// echo 'Unpaid Leave : '. $unpaid_leave_amount . '<br>';
	// echo '<hr>';

	// 3: all loan/deductions
	$salary_loan_deduction = $this->Employees_model->read_salary_loan_deductions($user_id);
	$count_loan_deduction = $this->Employees_model->count_employee_deductions($user_id);
	$loan_de_amount = 0;
	if ($count_loan_deduction > 0) {
		foreach ($salary_loan_deduction as $sl_salary_loan_deduction) {
			if ($system[0]->is_half_monthly == 1) {
				if ($system[0]->half_deduct_month == 2) {
					$er_loan = $sl_salary_loan_deduction->loan_deduction_amount / 2;
				} else {
					$er_loan = $sl_salary_loan_deduction->loan_deduction_amount;
				}
			} else {
				$er_loan = $sl_salary_loan_deduction->loan_deduction_amount;
			}
			$loan_de_amount += $er_loan;
		}
	} else {
		$loan_de_amount = 0;
	}

	// 4: other payment
	$other_payments = $this->Employees_model->set_employee_other_payments($user_id);
	$other_payments_amount = 0;
	if (!is_null($other_payments)):
		foreach ($other_payments->result() as $sl_other_payments) {
			if ($system[0]->is_half_monthly == 1) {
				if ($system[0]->half_deduct_month == 2) {
					$epayments_amount = $sl_other_payments->payments_amount / 2;
				} else {
					$epayments_amount = $sl_other_payments->payments_amount;
				}
			} else {
				$epayments_amount = $sl_other_payments->payments_amount;
			}
			$other_payments_amount += $epayments_amount;
		}
	endif;


	// 5: commissions
	$commissions_amount = 0;
	$commissions = $this->Employees_model->getEmployeeMonthlyCommission($user_id, $pay_date);
	if ($commissions) {
		foreach ($commissions as $c) {
			if ($system[0]->is_half_monthly == 1) {
				if ($system[0]->half_deduct_month == 2) {
					$ecommissions_amount = $c->commission_amount / 2;
				} else {
					$ecommissions_amount = $c->commission_amount;
				}
			} else {
				$ecommissions_amount = $c->commission_amount;
			}

			if ($c->commission_type == 9) {
				$g_ordinary_wage += $ecommissions_amount;
			} elseif ($c->commission_type == 10) {
				$g_additional_wage += $ecommissions_amount;
			}

			if ($c->sdl == 1) {
				$g_sdl += $ecommissions_amount;
			}
			if ($c->shg == 1) {
				$g_shg += $ecommissions_amount;
			}

			$commissions_amount += $ecommissions_amount;
		}
	}

	//share options
	$share_options_amount = 0;
	$share_options = $this->Employees_model->getEmployeeShareOptions($user_id, $pay_date);
	if ($share_options) {
		$eebr_amount = 0;
		$eris_amount = 0;
		foreach ($share_options as $s) {
			$scheme = $s->so_scheme;
			if ($scheme == 1) {
				$price_doe = $s->price_date_of_excercise;
				$price_ex = $s->excercise_price;
				$no_shares = $s->no_of_shares;
				$amount = ($price_doe - $price_ex) * $no_shares;
				$eebr_amount += $amount;
			} else {
				$price_doe = $s->price_date_of_excercise;
				$price_dog = $s->price_date_of_grant;
				$price_ex = $s->excercise_price;
				$no_shares = $s->no_of_shares;

				$tax_exempt_amount = ($price_doe - $price_dog) * $no_shares;
				$tax_no_exempt_amount = ($price_dog - $price_ex) * $no_shares;
				$eris_amount += $tax_exempt_amount + $tax_no_exempt_amount;
			}
		}
		$share_options_amount = round($eebr_amount + $eris_amount, 2);
		$g_additional_wage += $share_options_amount;
		$g_sdl += $share_options_amount;
		$g_shg += $share_options_amount;
	}

	// 6: statutory deductions
	$statutory_deductions = $this->Employees_model->set_employee_statutory_deductions($user_id);
	if (!is_null($statutory_deductions)):
		$statutory_deductions_amount = 0;
		foreach ($statutory_deductions->result() as $sl_statutory_deductions) {
			if ($system[0]->statutory_fixed != 'yes'):
				$sta_salary = $basic_salary;
				$st_amount = $sta_salary / 100 * $sl_statutory_deductions->deduction_amount;
				//$statutory_deductions_amount += $st_amount;
				// print_r($sta_salary);exit;
				if ($system[0]->is_half_monthly == 1) {
					if ($system[0]->half_deduct_month == 2) {
						$single_sd = $st_amount / 2;
					} else {
						$single_sd = $st_amount;
					}
				} else {
					$single_sd = $st_amount;
				}
				$statutory_deductions_amount += $single_sd;
			else:
				if ($system[0]->is_half_monthly == 1) {
					if ($system[0]->half_deduct_month == 2) {
						$single_sd = $sl_statutory_deductions->deduction_amount / 2;
					} else {
						$single_sd = $sl_statutory_deductions->deduction_amount;
					}
				} else {
					$single_sd = $sl_statutory_deductions->deduction_amount;
				}
				$statutory_deductions_amount += $single_sd;
			endif;
		}
	endif;

	// 7: overtime
	// $salary_overtime = $this->Employees_model->read_salary_overtime($user_id);
	// $count_overtime = $this->Employees_model->count_employee_overtime($user_id);
	// $overtime_amount = 0;
	// if($count_overtime > 0) {
	// 	foreach($salary_overtime as $sl_overtime){
	// 		if($system[0]->is_half_monthly==1){
	// 			if($system[0]->half_deduct_month==2){
	// 				$eovertime_hours = $sl_overtime->overtime_hours/2;
	// 				$eovertime_rate = $sl_overtime->overtime_rate/2;
	// 			} else {
	// 				$eovertime_hours = $sl_overtime->overtime_hours;
	// 				$eovertime_rate = $sl_overtime->overtime_rate;
	// 			}
	// 		} else {
	// 			$eovertime_hours = $sl_overtime->overtime_hours;
	// 			$eovertime_rate = $sl_overtime->overtime_rate;
	// 		}
	// 		$overtime_amount += $eovertime_hours * $eovertime_rate;
	// 		//$overtime_total = $sl_overtime->overtime_hours * $sl_overtime->overtime_rate;
	// 		//$overtime_amount += $overtime_total;
	// 	}
	// } else {
	// 	$overtime_amount = 0;
	// }
	$overtime_amount = 0;
	$overtime = $this->Overtime_request_model->getEmployeeMonthOvertime($user_id, $pay_date);
	if ($overtime) {
		$ot_hrs = 0;
		$ot_mins = 0;
		foreach ($overtime as $ot) {
			$total_hours = explode(':', $ot->total_hours);
			$ot_hrs += $total_hours[0];
			$ot_mins += $total_hours[1];
		}
		if ($ot_mins > 0) {
			$ot_hrs += round($ot_mins / 60, 2);
		}

		//overtime rate
		$overtime_rate = $this->Employees_model->getEmployeeOvertimeRate($user_id);
		if ($overtime_rate) {
			$rate = $overtime_rate->overtime_pay_rate;
		} else {
			$week_hours = 0;
			if ($office_shift_id) {
				$shift = $this->Employees_model->read_shift_information($office_shift_id);
				if ($shift) {
					if ($shift[0]->monday_in_time != '' && $shift[0]->monday_out_time != '') {
						$time1 = $shift[0]->monday_in_time;
						$time2 = $shift[0]->monday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
					if ($shift[0]->tuesday_in_time != '' && $shift[0]->tuesday_out_time != '') {
						$time1 = $shift[0]->tuesday_in_time;
						$time2 = $shift[0]->tuesday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
					if ($shift[0]->wednesday_in_time != '' && $shift[0]->wednesday_out_time != '') {
						$time1 = $shift[0]->wednesday_in_time;
						$time2 = $shift[0]->wednesday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
					if ($shift[0]->thursday_in_time != '' && $shift[0]->thursday_out_time != '') {
						$time1 = $shift[0]->thursday_in_time;
						$time2 = $shift[0]->thursday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
					if ($shift[0]->friday_in_time != '' && $shift[0]->friday_out_time != '') {
						$time1 = $shift[0]->friday_in_time;
						$time2 = $shift[0]->friday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
					if ($shift[0]->saturday_in_time != '' && $shift[0]->saturday_out_time != '') {
						$time1 = $shift[0]->saturday_in_time;
						$time2 = $shift[0]->saturday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
					if ($shift[0]->sunday_in_time != '' && $shift[0]->sunday_out_time != '') {
						$time1 = $shift[0]->sunday_in_time;
						$time2 = $shift[0]->sunday_out_time;
						$time1 = explode(':', $time1);
						$time2 = explode(':', $time2);
						$hours1 = $time1[0];
						$hours2 = $time2[0];
						$mins1 = $time1[1];
						$mins2 = $time2[1];
						$hours = $hours2 - $hours1;
						$mins = 0;
						if ($hours < 0) {
							$hours = 24 + $hours;
						}
						if ($mins2 >= $mins1) {
							$mins = $mins2 - $mins1;
						} else {
							$mins = ($mins2 + 60) - $mins1;
							$hours--;
						}
						if ($mins > 0) {
							$hours += round($mins / 60, 2);
						}
						$week_hours += $hours;
					}
				}
			} else {
				$week_hours = 40;
			}
			$rate = round((12 * $basic_salary) / (52 * $week_hours), 2);
		}

		if ($ot_hrs > 0) {
			$overtime_amount = round($ot_hrs * $rate, 2);
		}
		if ($system[0]->is_half_monthly == 1) {
			if ($system[0]->half_deduct_month == 2) {
				$overtime_amount = $overtime_amount / 2;
			}
		}
		$g_ordinary_wage += $overtime_amount;
	}
	// all other payment
	$all_other_payment = $other_payments_amount + $share_options_amount;

	$gross_salary = $basic_salary + $allowance_amount + $commissions_amount + $overtime_amount + $all_other_payment;
	// add amount
	$add_salary = $allowance_amount + $basic_salary + $overtime_amount + $all_other_payment + $commissions_amount;
	// add amount
	$net_salary_default = $add_salary - $loan_de_amount - $statutory_deductions_amount - $unpaid_leave_amount;
	$sta_salary = $allowance_amount + $basic_salary;

	$estatutory_deductions = $statutory_deductions_amount;
	// net salary + statutory deductions
	$net_salary = $net_salary_default;



	/**
	 * Author : Syed Anees
	 * Sub Functionality : CPF on Gross Salary
	 */
	$emp_dob = $date_of_birth;
	$dob = new DateTime($emp_dob);
	$today = new DateTime("01-" . $pay_date);
	$age = $dob->diff($today);
	$age_year = $age->y;
	$age_month = $age->m;

	$age_upto = $this->Cpf_options_model->get_option_value('emp_upto_age')->option_value;
	$age_above = $this->Cpf_options_model->get_option_value('emp_above_age')->option_value;
	$ordinary_wage_cap = $this->Cpf_options_model->get_option_value('ordinary_wage_cap')->option_value;

	if ($age_month > 0) {
		$age_year = $age_year + 1;
	}
	if ($age_year < $age_upto) {
		$age_from = null;
		$age_to = $age_year;
	} elseif ($age_year > $age_above) {
		$age_from = $age_year;
		$age_to = null;
	} elseif ($age_year > $age_upto && $age_year <= $age_above) {
		$age_from = $age_year;
		$age_to = $age_year;
	} else {
		$age_from = null;
		$age_to = null;
	}

	$im_status = $this->Employees_model->getEmployeeImmigrationStatus($user_id);
	$cpf_contribution = '';
	if ($im_status) {
		$immigration_id = $im_status->immigration_id;
		if ($immigration_id == 2) {
			$issue_date = $im_status->issue_date;
			$i_date = new DateTime($issue_date);
			$today = new DateTime();
			$pr_age = $i_date->diff($today);
			$pr_age_year = $pr_age->y;
			$pr_age_month = $pr_age->m;
			if ($pr_age_year == 0 && $pr_age_month > 0) {
				// $cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, $age_from, $age_to, 2, 1);
				$cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, 2, $age_from, $age_to,  1);
			} elseif ($pr_age_year == 1 && $pr_age_month > 0) {
				// $cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, $age_from, $age_to, 2, 2);
				$cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, 2, $age_from, $age_to, 2);
				// print_r($pr_age_month);exit;
			} elseif ($pr_age_year >= 2) {
				// $cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year,2, $age_from, $age_to, 1);
				$cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, 2, $age_from, $age_to, 1);
			}
		} elseif ($immigration_id == 1) {
			// $cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, $age_from, $age_to, 1);
			$cpf_contribution = $this->Cpf_percentage_model->get_cpf_contribution_by_age($age_year, 1, $age_from, $age_to);
		}
		if ($immigration_id == 1 || $immigration_id == 2) {
			if ($cpf_contribution) {
				$employee_contribution = $cpf_contribution->contribution_employee;
				$employer_contribution = $cpf_contribution->contribution_employer;
				$total_cpf_contribution = $cpf_contribution->total_cpf;

				// $ordinary_wage = ($allowance_amount + $basic_salary + $overtime_amount + $all_other_payment + $commissions_amount ) - ($loan_de_amount + $statutory_deductions_amount);
				$ordinary_wage = $g_ordinary_wage;

				if ($ordinary_wage > $ordinary_wage_cap) {
					$ow = $ordinary_wage_cap;
				} else {
					$ow = $ordinary_wage;
				}

				$cpf_total_ow = round(($total_cpf_contribution * $ow) / 100);
				$ow_cpf_employee = floor(($employee_contribution * $ow) / 100);
				$ow_cpf_employer = $cpf_total_ow - $ow_cpf_employee;


				$aw = $g_additional_wage;
				$cpf_total_aw = round(($total_cpf_contribution * $aw) / 100);
				$aw_cpf_employee = floor(($employee_contribution * $aw) / 100);
				$aw_cpf_employer = $cpf_total_aw - $aw_cpf_employee;


				$cpf_employee = $ow_cpf_employee + $aw_cpf_employee;
				$cpf_employer = $ow_cpf_employer + $aw_cpf_employer;



				$cpf_employee = number_format((float)$cpf_employee, 2, '.', '');
				$cpf_employer = number_format((float)$cpf_employer, 2, '.', '');
				$net_salary = $net_salary - $cpf_employee;
				$cpf_total = $cpf_employee + $cpf_employer;
			}
		} else {
			$ordinary_wage = $g_ordinary_wage;
			$ow = $ordinary_wage;
			$ow_cpf_employee = 0;
			$ow_cpf_employer = 0;

			$aw = $g_additional_wage;
			$aw_cpf_employee = 0;
			$aw_cpf_employer = 0;
		}
	}
	// echo $emp_dob. ' Date of Birth <br>';
	// echo $age_month . ' Age Month <br>';
	// echo $age_year . ' Age year <br>';
	// echo $age_upto . ' Age Upto <br>';
	// echo $age_above . ' Age Above <br>';
	// echo $age_from . ' Age from <br>';
	// echo $age_to . ' Age To <br>';
	// exit;

	//leave deduction
	// $net_salary = $net_salary - $ashg_fund_deduction_amount;

	$shg_fund_deduction_amount = 0;
	//Other Fund Contributions
	$employee_contributions = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($user_id);
	if ($employee_contributions) {
		$gross_s = $g_shg;
		$contribution_id = $employee_contributions->contribution_id;
		$contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);
		$shg_fund_deduction_amount += $contribution_amount;
		$net_salary = $net_salary - $shg_fund_deduction_amount;
	}

	$ashg_fund_deduction_amount = 0;

	$employee_ashg_contributions = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($user_id);
	if ($employee_ashg_contributions) {
		$gross_s = $g_shg;

		$contribution_id = $employee_ashg_contributions->contribution_id;
		$contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);
		$ashg_fund_deduction_amount += $contribution_amount;
		$net_salary = $net_salary - $ashg_fund_deduction_amount;
	}

	$sdl_total_amount = 0;
	if ($g_sdl > 1 && $g_sdl <= 800) {
		$sdl_total_amount += 2;
	} elseif ($g_sdl > 800 && $g_sdl <= 4500) {
		$sdl_amount = (0.25 * $g_sdl) / 100;
		$sdl_total_amount += $sdl_amount;
	} elseif ($g_sdl > 4500) {
		$sdl_total_amount += 11.25;
	}
	// $net_salary = $net_salary - $sdl_total_amount;

	$fund_deduction_amount = $shg_fund_deduction_amount + $ashg_fund_deduction_amount;
	$net_salary = number_format((float)$net_salary, 2, '.', '');

	// check
	$half_title = '1';
	if ($system[0]->is_half_monthly == 1) {
		$payment_check = $this->Payroll_model->read_make_payment_payslip_half_month_check($user_id, $this->input->get('pay_date'));
		if ($payment_check->num_rows() > 1) {
			$half_title = '';
		} else if ($payment_check->num_rows() > 0) {
			$half_title = '(' . $this->lang->line('xin_title_second_half') . ')';
		} else {
			$half_title = '(' . $this->lang->line('xin_title_first_half') . ')';
		}
		$half_title = $half_title;
	} else {
		$half_title = '';
	}

	// echo $gross_salary;exit;

	?>
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
		</button>
		<h4 class="modal-title" id="edit-modal-data"><strong><?php echo $this->lang->line('xin_payment_for'); ?></strong>
			<?php echo $p_month; ?></h4>
	</div>
	<div class="modal-body" style="overflow:auto; height:530px;">
		<?php $attributes = array('name' => 'pay_hourly', 'id' => 'pay_hourly', 'autocomplete' => 'off', 'class' => 'm-b-1'); ?>
		<?php $hidden = array('_method' => 'ADD'); ?>
		<?php echo form_open('admin/payroll/add_pay_hourly/', $attributes, $hidden); ?>
		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<input type="hidden" name="department_id" value="<?php echo $department_id; ?>" />
					<input type="hidden" name="designation_id" value="<?php echo $designation_id; ?>" />
					<input type="hidden" name="company_id" value="<?php echo $company_id; ?>" />
					<input type="hidden" name="location_id" value="<?php echo $location_id; ?>" />
					<label for="name"><?php echo $this->lang->line('xin_payroll_hourly_rate'); ?></label>
					<input type="text" name="gross_salary" class="form-control" value="<?php echo $hourly_rate; ?>">
					<input type="hidden" id="emp_id" value="<?php echo $user_id ?>" name="emp_id">
					<input type="hidden" value="<?php echo $user_id; ?>" name="u_id">
					<input type="hidden" value="<?php echo $hourly_rate; ?>" name="basic_salary">
					<input type="hidden" value="<?php echo $gross_salary; ?>" name="gross_salary">
					<input type="hidden" value="<?php echo $wages_type; ?>" name="wages_type">
					<input type="hidden" value="<?php echo $office_shift_id; ?>" name="office_shift_id">
					<input type="hidden" value="<?php echo $this->input->get('pay_date'); ?>" name="pay_date" id="pay_date">
					<input type="hidden" value="<?php echo $ordinary_wage; ?>" name="ow_paid">
					<input type="hidden" value="<?php echo $ow; ?>" name="ow_cpf">
					<input type="hidden" value="<?php echo $ow_cpf_employer; ?>" name="ow_cpf_employer">
					<input type="hidden" value="<?php echo $ow_cpf_employee; ?>" name="ow_cpf_employee">
					<input type="hidden" value="<?php echo $aw; ?>" name="aw_paid">
					<input type="hidden" value="<?php echo $aw; ?>" name="aw_cpf">
					<input type="hidden" value="<?php echo $aw_cpf_employer; ?>" name="aw_cpf_employer">
					<input type="hidden" value="<?php echo $aw_cpf_employee; ?>" name="aw_cpf_employee">
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_payroll_hours_worked_total'); ?></label>
					<input type="text" readonly="readonly" name="hours_worked" class="form-control"
						value="<?php echo $pcount; ?>">
				</div>
			</div>
		</div>
		<?php

		?>
		<div class="row">
			<div class="col-md-4">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_payroll_total_allowance'); ?></label>
					<input type="text" name="total_allowances" class="form-control" value="<?php echo $allowance_amount; ?>"
						readonly="readonly">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_hr_commissions'); ?></label>
					<input type="text" name="total_commissions" class="form-control"
						value="<?php echo $commissions_amount; ?>" readonly="readonly">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_payroll_total_loan'); ?></label>
					<input type="text" name="total_loan" class="form-control" value="<?php echo $loan_de_amount; ?>"
						readonly="readonly">
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_payroll_total_overtime'); ?></label>
					<input type="text" name="total_overtime" class="form-control" value="<?php echo $overtime_amount; ?>"
						readonly="readonly">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?></label>
					<input type="text" name="total_statutory_deductions" class="form-control"
						value="<?php echo $statutory_deductions_amount; ?>" readonly="readonly">
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_employee_set_other_payment'); ?></label>
					<input type="text" name="total_other_payments" class="form-control"
						value="<?php echo $all_other_payment; ?>" readonly="readonly">
				</div>
			</div>
		</div>
		<?php if (($immigration_id == 1 || $immigration_id == 2) && $cpf_contribution) { ?>
			<div class="row">
				<div class="col-md-4">
					<div class="form-group">
						<label for="total_cpf_employee">CPF Employee</label>
						<input type="text" name="total_cpf_employee" class="form-control" value="<?php echo $cpf_employee; ?>"
							readonly="readonly">
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label for="total_cpf_employer">CPF Employer</label>
						<input type="text" name="total_cpf_employer" class="form-control" value="<?php echo $cpf_employer; ?>"
							readonly="readonly">
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group">
						<label for="total_cpf">Total CPF</label>
						<input type="text" name="total_cpf" class="form-control" value="<?php echo $cpf_total; ?>"
							readonly="readonly">
					</div>
				</div>
			</div>
		<?php } ?>
		<?php if ($employee_contributions || $fund_deduction_amount > 0) { ?>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<label for="total_fund_contribution">Contribution Funds <small>(MBMF, SINDA, CDAC, ECF)</small></label>
						<input type="text" name="total_fund_contribution" class="form-control"
							value="<?php echo $fund_deduction_amount; ?>" readonly="readonly">
					</div>
				</div>
			</div>
		<?php } ?>
		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_payroll_net_salary'); ?></label>
					<input type="text" readonly="readonly" name="net_salary" class="form-control"
						value="<?php echo $net_salary; ?>">
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="name"><?php echo $this->lang->line('xin_payroll_payment_amount'); ?></label>
					<input type="text" readonly="readonly" name="payment_amount" class="form-control"
						value="<?php echo $net_salary; ?>">
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<span><strong>NOTE:</strong>
						<?php echo $this->lang->line('xin_payroll_total_allowance'); ?>,<?php echo $this->lang->line('xin_hr_commissions'); ?>,<?php echo $this->lang->line('xin_payroll_total_loan'); ?>,<?php echo $this->lang->line('xin_payroll_total_overtime'); ?>,<?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?>,<?php echo $this->lang->line('xin_employee_set_other_payment'); ?>
						are not editable.</span>
				</div>
			</div>
		</div>
		<div class="form-actions box-footer">
			<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_pay'))); ?>
		</div>
		<?php echo form_close(); ?>
	</div>
	</div>
	<script type="text/javascript">
		$(document).ready(function() {
			$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
			$('[data-plugin="select_hrm"]').select2({
				width: '100%'
			});

			// On page load: datatable					
			$("#pay_hourly").submit(function(e) {

				/*Form Submit*/
				e.preventDefault();
				var obj = $(this),
					action = obj.attr('name');
				//$('.save').prop('disabled', true);
				$.ajax({
					type: "POST",
					url: e.target.action,
					data: obj.serialize() + "&is_ajax=11&data=hourly&add_type=add_pay_hourly&form=" +
						action,
					cache: false,
					success: function(JSON) {
						// console.log(JSON);
						if (JSON.error != '') {
							toastr.error(JSON.error);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
						} else {
							$('.emo_hourly_pay').modal('toggle');
							var xin_table = $('#xin_table').dataTable({
								"bDestroy": true,
								"ajax": {
									url: "<?php echo site_url("admin/payroll/payslip_list") ?>?employee_id=0&company_id=<?php echo $company_id; ?>&month_year=<?php echo $this->input->get('pay_date'); ?>",
									type: 'GET'
								},
								"fnDrawCallback": function(settings) {
									$('[data-toggle="tooltip"]').tooltip();
								}
							});
							xin_table.api().ajax.reload(function() {
								toastr.success(JSON.result);
							}, true);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
							$('.save').prop('disabled', false);
						}
					}
				});
			});
		});
	</script>
<?php } ?>
