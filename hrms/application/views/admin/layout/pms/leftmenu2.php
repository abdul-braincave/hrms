<?php
$session = $this->session->userdata('username');
$user_info = $this->Xin_model->read_user_info($session['user_id']);
$base_url = str_replace('/hrms', '', base_url());
?>
<!-- Sidebar -->
<div class="sidebar">
	<!-- Logo section -->
	<div class="logo">
		<a class="navbar-brand" href="<?php echo base_url('/admin/dashboard') ?>">
			<img src="<?php echo $base_url; ?>storage/logos/app/logo-small.png?v=1" alt="homepage" class="logo-small" />
			<img src="<?php echo $base_url; ?>storage/logos/app/logo.png?v=1" alt="homepage" class="logo-large" />
			</span></a>
	</div>

	<!-- Menu -->
	<nav>
		<?php if ($this->uri->segment(2) == "dashboard") { ?>
			<a href="<?php echo site_url('admin/dashboard'); ?>"><i class="fa-solid fa-gauge"></i> <span>HR Dashboard</span></span></a>
		<?php } elseif (in_array($this->uri->segment(2), ['employees', 'employeebenefits', 'roles', 'employee_exit', 'employees_last_login'])) { ?>
			<?php if (has_access('422')): ?><a href="<?php echo site_url('admin/employees/staff_dashboard'); ?>"><i class="fa-solid fa-gauge"></i> <span>Staff Dashboard</span></a><?php endif; ?>
			<?php if (has_access('13')): ?><a href="<?php echo site_url('admin/employees'); ?>"><i class="fa-solid fa-user"></i> <span>Employees</span></a><?php endif; ?>
			<?php if (has_access('429')): ?><a href="<?php echo site_url('admin/employeebenefits'); ?>"><i class="fa-solid fa-user-tie"></i> <span>Employee Benefits</span></a><?php endif; ?>
			<?php if (has_access('430')): ?><a href="<?php echo site_url('admin/roles'); ?>"><i class="fa-solid fa-users-gear"></i><span>Roles & Privileges</span></a><?php endif; ?>
			<?php if (has_access('88')): ?><a href="<?php echo site_url('admin/employees/hr'); ?>"><i class="fa-solid fa-users"></i> <span>Staff Directory</span></a><?php endif; ?>
			<?php if (has_access('23')): ?><a href="<?php echo site_url('admin/employee_exit'); ?>"><i class="fa-solid fa-user-xmark"></i> <span>Employees Exit</span></a><?php endif; ?>
			<?php if (has_access('400')): ?><a href="<?php echo site_url('admin/employees/expired_documents'); ?>"><i class="fa-solid fa-file-excel"></i> <span>Expired Documents</span></a><?php endif; ?>
			<?php if (has_access('22')): ?><a href="<?php echo site_url('admin/employees_last_login'); ?>"><i class="fa-solid fa-right-to-bracket"></i> <span>Employees Last Login</span></a><?php endif; ?>
		<?php } elseif (in_array($this->uri->segment(2), ['awards', 'transfers', 'resignation', 'travel', 'promotion', 'complaints', 'warning', 'termination', 'calendar', 'import'])) { ?>
			<?php if (has_access('14')): ?><a href="<?php echo site_url('admin/awards'); ?>"><i class="fa-solid fa-trophy"></i> <span>Awards</span></a><?php endif; ?>
			<?php if (has_access('15')): ?><a href="<?php echo site_url('admin/transfers'); ?>"><i class="fa-solid fa-share"></i> <span>Transfers</span></a><?php endif; ?>
			<?php if (has_access('16')): ?><a href="<?php echo site_url('admin/resignation'); ?>"><i class="fa-solid fa-circle-xmark"></i> <span>Resignations</span></a><?php endif; ?>
			<?php if (has_access('17')): ?><a href="<?php echo site_url('admin/travel'); ?>"><i class="fa-solid fa-car"></i> <span>Travels</span></a><?php endif; ?>
			<?php if (has_access('18')): ?><a href="<?php echo site_url('admin/promotion'); ?>"><i class="fa-solid fa-award"></i> <span>Promotions</span></a><?php endif; ?>
			<?php if (has_access('19')): ?><a href="<?php echo site_url('admin/complaints'); ?>"><i class="fa-solid fa-exclamation"></i> <span>Complaints</span></a><?php endif; ?>
			<?php if (has_access('20')): ?><a href="<?php echo site_url('admin/warning'); ?>"><i class="fa-solid fa-triangle-exclamation"></i> <span>Warnings</span></a><?php endif; ?>
			<?php if (has_access('21')): ?><a href="<?php echo site_url('admin/termination'); ?>"><i class="fa-solid fa-person-walking-arrow-right"></i> <span>Terminations</span></a><?php endif; ?>
			<?php if (has_access('95')): ?><a href="<?php echo site_url('admin/calendar/hr'); ?>"><i class="fa-solid fa-calendar"></i> <span>HR Calendar</span></a><?php endif; ?>
			<?php if (has_access('92')): ?><a href="<?php echo site_url('admin/import'); ?>"><i class="fa-solid fa-upload"></i> <span>HR Imports</span></a><?php endif; ?>
		<?php } elseif (in_array($this->uri->segment(2), ['company', 'location', 'department', 'designation', 'announcement', 'policy', 'organization'])) { ?>
			<?php if (has_access('company')): ?><a href="<?php echo site_url('admin/company'); ?>"><i class="fa-solid fa-building"></i> <span>Company</span></a> <?php endif; ?>
			<?php if (has_access('official_documents')): ?><a href="<?php echo site_url('admin/company/official_documents'); ?>"><i class="fa-solid fa-file"></i> <span>Official Documents</span></a> <?php endif; ?>
			<?php if (has_access('location')): ?><a href="<?php echo site_url('admin/location'); ?>"><i class="fa-solid fa-location-dot"></i> <span>Location</span></a><?php endif; ?>
			<?php if (has_access('department')): ?><a href="<?php echo site_url('admin/department'); ?>"><i class="fa-solid fa-couch"></i> <span>Department</span></a><?php endif; ?>
			<?php if (has_access('designation')): ?><a href="<?php echo site_url('admin/designation'); ?>"><i class="fa-solid fa-chair"></i> <span>Designation</span></a><?php endif; ?>
			<?php if (has_access('announcement')): ?><a href="<?php echo site_url('admin/announcement'); ?>"><i class="fa-solid fa-bullhorn"></i> <span>Announcements</span></a><?php endif; ?>
			<?php if (has_access('policy')): ?><a href="<?php echo site_url('admin/policy'); ?>"><i class="fa-solid fa-building-shield"></i> <span>Company Policy</span></a><?php endif; ?>
			<?php if (has_access('org_chart')): ?><a href="<?php echo site_url('admin/organization/chart'); ?>"><i class="fa-solid fa-users-line"></i> <span>Organization Chart</span></a><?php endif; ?>
		<?php } elseif (in_array($this->uri->segment(2), ['timesheet', 'overtime_request']) || $this->uri->segment(3) == 'employee_leave') { ?>
			<?php if (has_access('423')): ?><a href="<?php echo site_url('admin/timesheet/attendance_dashboard'); ?>"><i class="fa-solid fa-gauge-high"></i> <span><?php echo $this->lang->line('hr_timesheet_dashboard_title'); ?></span></a><?php endif; ?>
			<?php if (has_access('27.1')): ?><a href="<?php echo site_url('admin/timesheet/attendance_add'); ?>"><i class="fa-solid fa-clock"></i> <span>Add Attendance</span></a><?php endif; ?>
			<?php if (has_access('28')): ?><a href="<?php echo site_url('admin/timesheet/attendance'); ?>"><i class="fa-solid fa-clipboard-user"></i> <span><?php echo $this->lang->line('left_attendance'); ?></span></a><?php endif; ?>
			<?php if (has_access('10')): ?><a href="<?php echo site_url('admin/timesheet/'); ?>"><i class="fa-solid fa-calendar"></i> <span><?php echo $this->lang->line('xin_month_timesheet_title'); ?></span></a><?php endif; ?>
			<?php if (has_access('261')): ?><a href="<?php echo site_url('admin/timesheet/timecalendar/'); ?>"><i class="fa-solid fa-calendar-week"></i> <span><?php echo $this->lang->line('xin_attendance_timecalendar'); ?> </span></a></span></a><?php endif; ?>
			<?php if (has_access('29')): ?><a href="<?php echo site_url('admin/timesheet/date_wise_attendance'); ?>"><i class="fa-solid fa-calendar-days"></i> <span><?php echo $this->lang->line('left_date_wise_attendance'); ?></span></a><?php endif; ?>
			<?php if (has_access('30')): ?><a href="<?php echo site_url('admin/timesheet/update_attendance'); ?>"><i class="fa-solid fa-pen"></i> <span><?php echo $this->lang->line('left_update_attendance'); ?></span></a><?php endif; ?>
			<!-- <?php if (has_access('401')): ?><a href="<?php echo site_url('admin/overtime_request'); ?>"><i class="fa-solid fa-hand"></i> <span><?php echo $this->lang->line('xin_overtime_request'); ?></span></a><?php endif; ?> -->
			<?php if (has_access('7')): ?><a href="<?php echo site_url('admin/timesheet/office_shift'); ?>"><i class="fa-solid fa-business-time"></i> <span><?php echo $this->lang->line('left_office_shifts'); ?></span></a><?php endif; ?>
			<?php if (has_access('8')): ?><a href="<?php echo site_url('admin/timesheet/holidays'); ?>"><i class="fa-solid fa-champagne-glasses"></i> <span><?php echo $this->lang->line('xin_manage_holidays'); ?></span></a><?php endif; ?>
			<?php if (has_access('46')): ?><a href="<?php echo site_url('admin/timesheet/leave'); ?>"><i class="fa-solid fa-person-walking-arrow-right"></i> <span><?php echo $this->lang->line('xin_manage_leaves'); ?></span></a><?php endif; ?>
			<?php if (has_access('31')): ?><a href="<?php echo site_url('admin/reports/employee_leave'); ?>"><i class="fa-solid fa-circle-question"></i> <span><?php echo $this->lang->line('xin_leave_status'); ?></span></a><?php endif; ?>
		<?php } elseif ($this->uri->segment(2) == 'payroll') { ?>
			<?php if (has_access('36')): ?><a href="<?php echo site_url('admin/payroll/generate_payslip'); ?>"><i class="fa-solid fa-file-invoice-dollar"></i> <span><?php echo $this->lang->line('left_payroll'); ?></span></a><?php endif; ?>
			<?php if (has_access('36.4')): ?><a href="<?php echo site_url('admin/payroll/payment_history'); ?>"><i class="fa-solid fa-file-invoice"></i> <span><?php echo $this->lang->line('xin_payslip_history'); ?></span></a><?php endif; ?>
			<!-- <?php if (has_access('32.2')): ?><a href="<?php echo site_url('admin/payroll/gov_payment_history'); ?>"><i class="fa-solid fa-receipt"></i> <span>Gov Payslip</span></a><?php endif; ?> -->
		<?php } elseif ($this->uri->segment(2) == 'efiling') { ?>
			<a href="<?php echo site_url('admin/efiling/employerdetails'); ?>"><i class="fa-solid fa-file-circle-exclamation"></i> <span>E Filling Details</span></a>
			<a href="<?php echo site_url('admin/efiling/cpf'); ?>"><i class="fa-solid fa-file-contract"></i> <span>CPF Submission</span></a>
			<a href="<?php echo site_url('admin/efiling/ir8a'); ?>"><i class="fa-regular fa-circle"></i> <span>IRA8 Form</span></a>
			<a href="<?php echo site_url('admin/efiling/appendix8a'); ?>"><i class="fa-regular fa-circle"></i> <span>Appendix 8A</span></a>
			<a href="<?php echo site_url('admin/efiling/appendix8b'); ?>"><i class="fa-regular fa-circle"></i> <span>Appendix 8B</span></a>
			<a href="#"><i class="fa-regular fa-circle"></i> <span>IR8S</span></a>
			<a href="<?php echo site_url('admin/efiling/irassubmission'); ?>"><i class="fa-regular fa-circle"></i> <span>IRAS Submission</span></a>
		<?php } elseif ($this->uri->segment(2) == 'efilings') { ?>
			<?php if (has_access('t4.1')): ?><a href="<?php echo site_url('admin/efilings/employerdetails'); ?>"><i class="fa-solid fa-file-circle-exclamation"></i> <span>E Filling</span></a><?php endif; ?>
			<!-- <a href="<?php echo site_url('admin/efilings/cpf'); ?>"><i class="fa-regular fa-circle"></i> <span>CPF Submission</span></a> -->
			<?php if (has_access('t4.2')): ?><a href="<?php echo site_url('admin/efilings/pf'); ?>"><i class="fa-solid fa-file-contract"></i> <span>Provident Fund</span></a><?php endif; ?>
			<?php if (has_access('t4.3')): ?><a href="<?php echo site_url('admin/efilings/esic'); ?>"><i class="fa-solid fa-file-shield"></i> <span>ESIC</span></a><?php endif; ?>
			<?php if (has_access('t4.4')): ?><a href="<?php echo site_url('admin/efilings/tds'); ?>"><i class="fa-solid fa-file-circle-check"></i> <span>TDS</span></a><?php endif; ?>
			<?php if (has_access('t4.5')): ?><a href="<?php echo site_url('admin/efilings/pt'); ?>"><i class="fa-solid fa-file-invoice-dollar"></i> <span>Profession Tax</span></a><?php endif; ?>

		<?php } elseif (in_array($this->uri->segment(2), ['job_post', 'job_candidates'])) { ?>
			<a href="<?php echo site_url('admin/job_post'); ?>"><i class="fa-solid fa-suitcase"></i> <span><?php echo $this->lang->line('left_job_posts'); ?></span></a>
			<a href="<?php echo site_url('admin/job_candidates'); ?>"><i class="fa-solid fa-user-tie"></i> <span><?php echo $this->lang->line('left_job_candidates'); ?></span></a>
			<a href="<?php echo site_url('admin/job_post/employer'); ?>"><i class="fa-solid fa-building"></i> <span><?php echo $this->lang->line('xin_jobs_employer'); ?></span></a>
			<a href="<?php echo site_url('admin/job_post/pages'); ?>"><i class="fa-solid fa-display"></i> <span><?php echo $this->lang->line('xin_jobs_cms_pages'); ?></span></a>
		<?php } elseif ($this->uri->segment(2) == 'reports') { ?>
			<a href="<?php echo site_url('admin/reports'); ?>"><i class="fa-regular fa-circle"></i> <span><?php echo $this->lang->line('xin_hr_report_title'); ?></span></a>
		<?php } elseif (in_array($this->uri->segment(2), ['training', 'training_type', 'trainers'])) { ?>
			<a href="<?php echo site_url('admin/training'); ?>"><i class="fa-solid fa-chalkboard-user"></i> <span><?php echo $this->lang->line('left_training_list'); ?></span></a>
			<a href="<?php echo site_url('admin/training_type'); ?>"><i class="fa-solid fa-chalkboard"></i> <span><?php echo $this->lang->line('left_training_type'); ?></span></a>
			<a href="<?php echo site_url('admin/trainers'); ?>"><i class="fa-solid fa-person-chalkboard"></i> <span><?php echo $this->lang->line('left_trainers_list'); ?></span></a>
		<?php } elseif (in_array($this->uri->segment(2), ['performance_indicator', 'performance_appraisal', 'goal_tracking'])) { ?>
			<a href="<?php echo site_url('admin/performance_indicator'); ?>"><i class="fa-solid fa-chart-pie"></i> <span><?php echo $this->lang->line('left_performance_xindicator'); ?></span></a>
			<a href="<?php echo site_url('admin/performance_appraisal'); ?>"><i class="fa-solid fa-chart-line"></i> <span><?php echo $this->lang->line('left_performance_xappraisal'); ?></span></a>
			<a href="<?php echo site_url('admin/goal_tracking'); ?>"><i class="fa-solid fa-chart-gantt"></i> <span><?php echo $this->lang->line('xin_hr_goal_tracking'); ?></span></a>
			<a href="<?php echo site_url('admin/goal_tracking/type'); ?>"><i class="fa-solid fa-chart-column"></i> <span><?php echo $this->lang->line('xin_hr_goal_tracking_type_se'); ?></span></a>
		<?php } elseif ($this->uri->segment(2) == 'tickets') { ?>
			<a href="<?php echo site_url('admin/tickets'); ?>"><i class="fa-regular fa-circle"></i> <span><?php echo $this->lang->line('left_tickets'); ?></span></a>
		<?php } elseif ($this->uri->segment(2) == 'files') { ?>
			<a href="<?php echo site_url('admin/files'); ?>"><i class="fa-regular fa-circle"></i> <span><?php echo $this->lang->line('xin_files_manager'); ?></span></a>
		<?php } elseif (in_array($this->uri->segment(2), ['events', 'meetings'])) { ?>
			<a href="<?php echo site_url('admin/events'); ?>"><i class="fa-solid fa-calendar-plus"></i> <span><?php echo $this->lang->line('xin_hr_events'); ?></span></a>
			<a href="<?php echo site_url('admin/meetings'); ?>"><i class="fa-solid fa-handshake"></i> <span><?php echo $this->lang->line('xin_hr_meetings'); ?></span></a>
		<?php } elseif (in_array($this->uri->segment(2), ['supplier', 'purchase']) || ($this->uri->segment(3) == 'indent' && ($this->input->get('purchase') !== null ? true : false))) { ?>

			<a href="<?php echo site_url('admin/supplier'); ?>"><i class="fa-solid fa-shop"></i> <span><?php echo $this->lang->line('xin_suppliers'); ?></span></a>
			<a href="<?php echo site_url('admin/product/indent?purchase'); ?>"><i class="fa-solid fa-clipboard-list"></i> <span>Indent</span></a>
			<a href="<?php echo site_url('admin/purchase/purchase_requistion'); ?>"><i class="fa-solid fa-hand-fist"></i> <span>Purchase Requisition</span></a>
			<a href="<?php echo site_url('admin/purchase/rfq'); ?>"><i class="fa-solid fa-file-lines"></i> <span>RFQ</span></a>
			<a href="<?php echo site_url('admin/purchase'); ?>"><i class="fa-solid fa-cart-shopping"></i> <span>Purchase Order</span></a>
			<a href="<?php echo site_url('admin/purchase/grn_view'); ?>"><i class="fa-solid fa-bag-shopping"></i> <span>GRN</span></a>
			<a href="<?php echo $base_url; ?>expenses"><i class="fa-solid fa-money-check"></i> <span>Purchase Expense</span></a>
		<?php } elseif ($this->uri->segment(2) == 'payable') { ?>
			<a href="<?php echo site_url('admin/payable'); ?>"><i class="fa-solid fa-money-bill"></i> <span>Payable</span></a>
			<a href="<?php echo site_url('admin/payable/invoices'); ?>"><i class="fa-solid fa-file-invoice"></i> <span>Purchase Invoices</span></a>
			<a href="<?php echo site_url('admin/payable/credit_notes'); ?>"><i class="fa-solid fa-file-lines"></i> <span>Credit Notes</span></a>
			<a href="<?php echo site_url('admin/payable/payment'); ?>"><i class="fa-solid fa-money-bills"></i> <span>Payments</span></a>
			<!-- <a href="<?php echo site_url('admin/payable/products'); ?>"><i class="fa-solid fa-box-open"></i> <span>Products</span></a> -->
			<!-- <a href="<?php echo site_url('admin/payable/customers'); ?>"><i class="fa-solid fa-shop"></i> <span>Vendor</span></a> -->
		<?php } elseif ($this->uri->segment(2) == 'receivable') { ?>
			<a href="<?php echo site_url('admin/receivable'); ?>"><i class="fa-solid fa-money-bill"></i> <span>Receivable</span></a>
			<a href="<?php echo site_url('admin/receivable/bills'); ?>"><i class="fa-solid fa-file-invoice"></i> <span>Bills</span></a>
			<a href="<?php echo site_url('admin/receivable/refunds'); ?>"><i class="fa-solid fa-money-bill-transfer"></i> <span>Refunds</span></a>
			<a href="<?php echo site_url('admin/receivable/payments'); ?>"><i class="fa-solid fa-money-bills"></i><span>Payments</span></a>
			<a href="<?php echo site_url('admin/receivable/batch_payments'); ?>"><i class="fa-solid fa-coins"></i> <span>Batch Payments</span></a>
			<!-- <a href="<?php echo site_url('admin/receivable/employee_expenses'); ?>"><i class="fa-solid fa-users"></i> <span>Employee Expenses</span></a> -->
			<!-- <a href="<?php echo site_url('admin/receivable/products'); ?>"><i class="fa-solid fa-box-open"></i> <span>Products</span></a> -->
			<!-- <a href="<?php echo site_url('admin/receivable/vendors'); ?>"><i class="fa-solid fa-shop"></i> <span>Vendors</span></a> -->
		<?php } elseif (in_array($this->uri->segment(2), ['product', 'warehouse', 'inventory']) || ($this->uri->segment(3) == 'indent' && ($this->input->get('inventory') !== null ? true : false))) { ?>
			<a href="<?php echo site_url('admin/product/constants'); ?>"><i class="fa-solid fa-cogs"></i> <span>Constants</span></a>
			<a href="<?php echo site_url('admin/product'); ?>"><i class="fa-solid fa-box-open"></i> <span>Product</span></a>
			<a href="<?php echo site_url('admin/product/services'); ?>"><i class="fa-solid fa-briefcase"></i> <span>Services</span></a>
			<a href="<?php echo site_url('admin/warehouse'); ?>"><i class="fa-solid fa-warehouse"></i> <span>Warehouse</span></a>
			<a href="<?php echo site_url('admin/inventory'); ?>"><i class="fa-solid fa-boxes-stacked"></i> <span>Inventory Tracking</span></a>
			<a href="<?php echo site_url('admin/product/indent?inventory'); ?>"><i class="fa-solid fa-clipboard-list"></i> <span>Indent</span></a>
		<?php } elseif ($this->uri->segment(2) == 'assets') { ?>
			<a href="<?php echo site_url('admin/assets'); ?>"><i class="fa-solid fa-toolbox"></i> <span><?php echo $this->lang->line('xin_assets'); ?></span></a>
			<a href="<?php echo site_url('admin/assets/category'); ?>"><i class="fa-solid fa-screwdriver-wrench"></i> <span><?php echo $this->lang->line('xin_acc_category'); ?></span></a>
		<?php } elseif (in_array($this->uri->segment(2), ['languages', 'settings', 'theme'])) { ?>
			<a href="<?php echo site_url('admin/languages'); ?>"><i class="fa-regular fa-circle"></i> <span><?php echo $this->lang->line('xin_multi_language'); ?></span></a>
			<a href="<?php echo site_url('admin/settings'); ?>"><i class="fa-regular fa-circle"></i> <span><?php echo $this->lang->line('left_settings'); ?></span></a>
			<a href="<?php echo site_url('admin/settings/modules'); ?>"><i class="fa-regular fa-circle"></i> <span><?php echo $this->lang->line('xin_setup_modules'); ?></span></a>
			<a href="<?php echo site_url('admin/theme'); ?>"><i class="fa-regular fa-circle"></i> <span><?php echo $this->lang->line('xin_theme_settings'); ?></span></a>
			<a href="<?php echo site_url('admin/settings/payment_gateway'); ?>"><i class="fa-regular fa-circle"></i> <span><?php echo $this->lang->line('xin_acc_payment_gateway'); ?></span></a>
			<a href="<?php echo site_url('admin/settings/constants'); ?>"><i class="fa-regular fa-circle"></i> <span><?php echo $this->lang->line('left_constants'); ?></span></a>
			<a href="<?php echo site_url('admin/settings/database_backup'); ?>"><i class="fa-regular fa-circle"></i> <span><?php echo $this->lang->line('left_db_backup'); ?></span></a>
			<a href="<?php echo site_url('admin/settings/email_template'); ?>"><i class="fa-regular fa-circle"></i> <span><?php echo $this->lang->line('left_email_templates'); ?></span></a>
			<a href="<?php echo site_url('admin/settings/api_setup'); ?>"><i class="fa-regular fa-circle"></i> <span>API Setup</span></a>
		<?php } elseif ($this->uri->segment(2) == 'ledger') { ?>
			<a href="<?php echo site_url('admin/ledger'); ?>"><i class="fa-regular fa-circle"></i> <span>General Ledger</span></a>
		<?php } elseif ($this->uri->segment(2) == 'journal') { ?>
			<a href="<?php echo site_url('admin/journal'); ?>"><i class="fa-regular fa-circle"></i> <span>Journal Entries</span></a>
		<?php } elseif (in_array($this->uri->segment(3), ['invoice_list'])) { ?>
			<a href="<?= site_url('/../quo') ?>"><i class="fas fa-users"></i> Quotation</a>
			<a href="<?= site_url('/../sale-order') ?>"><i class="fas fa-briefcase"></i> Sale Order</a>
			<!-- <a href="<?= site_url('admin/finance/invoice_list') ?>"><i class="fas fa-cogs"></i> Invoice</a> -->
			<a href="<?= site_url('/../invoice') ?>"><i class="fas fa-cogs"></i> Invoice</a>
		<?php } elseif ($this->uri->segment(2) == 'assets') { ?>

		<?php } elseif (in_array($this->uri->segment(2), ['vehicle'])) { ?>
			<a href="<?php echo site_url('vms/vehicle'); ?>"><i class="fa-regular fa-circle"></i> <span>VMS</span></a>
		<?php } ?>


		<!-- <a href="#"><i class="fas fa-bell"></i> Alerts</a>
    <a href="#"><i class="fas fa-sign-out-alt"></i> Logout</a> -->
	</nav>
</div>

<!-- Top Bar -->
<div class="top-bar">
	<div class="d-flex align-items-center">
		<!-- Sidebar Toggle Button -->
		<button id="toggleSidebar" class="btn color mr-2">
			<i class="fas fa-bars"></i>
		</button>
		<button class="btn color mr-2" onclick="history.go(-1);"><i class="fa-solid fa-arrow-left"></i> </button>
		<button class="btn color mr-2" onclick="history.go(+1);"><i class="fa-solid fa-arrow-right"></i> </button>
		<div class="title"><a class="btn color mr-2" href="grid-menu" role="button"><i class="fa-solid fa-house-chimney"></i></a></div>
		<!-- <a class="btn color" href="menu/hrms" role="button">HR</a> -->
	</div>
	<?php if ($this->uri->segment(2) != "dashboard") { ?>
		<h3 class="bread-crumbs"><?php echo $breadcrumbs; ?></h3>
	<?php } else { ?>
		<h3 class="bread-crumbs">Dashboard</h3>
	<?php } ?>
	<div class="actions d-flex align-items-center">
		<div class="search-container">
			<form action="" method="GET" class="search-form d-flex align-items-center">
				<input type="text" class="search-input" placeholder="Search...">
				<a href="javascript:void(0);" class="search-icon text-decoration-none text-dark">
					<i class="sl-icon-magnifier"></i>
				</a>
			</form>
		</div>
		<div class="navbar-collapse header-overlay" id="main-top-nav-bar">
			<ul class="navbar-nav navbar-top-right my-lg-0">
				<!-- event notifications -->
				<li class="nav-item dropdown" id="topnav-notification-dropdown"
					data-url="<?php echo $base_url; ?>events/topnav?eventtracking_status=unread" data-progress-bar='hidden'
					data-loading-target="topnav-events-container">
					<a class="nav-link dropdown-toggle p-t-10 font-23 waves-dark" href="javascript:void(0)"
						data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="sl-icon-bell"></i>
						<div class="notify hidden"
							id="topnav-notification-icon">
							<span class="heartbit"></span>
							<span class="point"></span>
						</div>
					</a>
					<div class="dropdown-menu dropdown-menu-right mailbox animated top-nav-events" style="top:50px !important; left: -300px !important;">
						<ul>
							<li>
								<div class="drop-title">Notifications</div>
							</li>
							<li>
								<!--events container-->
								<div class="message-center" id="topnav-events-container">
									<!--events added dynamically here-->
								</div>
							</li>
							<li class="hidden" id="topnav-events-container-footer">
								<a class="nav-link text-center " href="javascript:void(0);"
									id="topnav-notification-mark-all-read"
									data-url="<?php echo $base_url; ?>events/mark-allread-my-events" data-progress-bar='hidden'>
									<strong>Dismiss All Notifications</strong>
									<i class="fa fa-angle-right"></i>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<!--notifications -->
			</ul>
		</div>
		<!-- User Dropdown -->
		<div class="dropdown">
			<a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
				<i class="fas fa-user-circle fa-lg"></i>
			</a>
			<ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown" style="width: 250px;">
				<li class="px-3 py-2">
					<strong><?php echo $user_info[0]->first_name . ' ' . $user_info[0]->last_name; ?></strong><br>
					<small><?php echo $user_info[0]->email; ?></small>
					<a href="<?php echo $base_url; ?>hrms/admin/profile?profile_picture=true" class="btn btn-rounded btn-danger btn-sm">Update Avatar</a>
				</li>
				<li>
					<hr class="dropdown-divider">
				</li>
				<li><a href="<?php echo $base_url; ?>hrms/admin/profile"><i class="ti-user p-r-4"></i>Update My Profile</a></li>
				<li><a href="<?php echo $base_url; ?>timesheets/my"><i class="ti-timer p-r-4"></i>My Time Sheets</a></li>
				<li><a href="<?php echo $base_url; ?>hrms/admin/profile?change_password=true"><i class="ti-lock p-r-4"></i>Update Password</a></li>
				<li>
					<hr class="dropdown-divider">
				</li>
				<li><a class="dropdown-item text-danger" href="<?php echo $base_url; ?>logout">Logout</a></li>
			</ul>
		</div>
	</div>
</div>


<div>

	<li class="nav-item dropdown">
		<a class="nav-link dropdown-toggle waves-effect waves-dark" href="javascript:void(0)"
			data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
			style="position: fixed;bottom: 60px;right: 30px;">
			<i class="fa-solid fa-circle-plus text-danger" style="font-size:28px;"></i>
		</a>
		<div class="dropdown-menu dropdown-menu-right">
			<!-- project -->
			<!-- @if(auth()->user()->role->role_projects >= 2) -->
			<a href="javascript:void(0)"
				class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
				data-toggle="modal" data-target="#commonModal" data-url="{{ url('projects/create') }}"
				data-loading-target="commonModalBody" data-modal-title="{{ cleanLang(__('lang.add_project')) }}"
				data-action-url="{{ url('/projects') }}" data-action-method="POST"
				data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
				data-project-progress="0">
				<i class="ti-folder"></i> Project </a>
			<!-- @endif -->

			<!-- task -->
			<!-- @if(auth()->user()->role->role_tasks >= 2) -->
			<a href="javascript:void(0)"
				class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
				data-toggle="modal" data-target="#commonModal"
				data-url="{{ url('/tasks/create?ref=quickadd') }}" data-loading-target="commonModalBody"
				data-modal-title="{{ cleanLang(__('lang.add_task')) }}" data-action-url="{{url('/tasks?ref=quickadd') }}"
				data-action-method="POST" data-action-ajax-loading-target="commonModalBody"
				data-save-button-class="" data-project-progress="0">
				<i class="ti-menu-alt"></i> Task </a>
			<!-- @endif -->

			<!-- lead -->
			<!-- @if(auth()->user()->role->role_leads >= 2) -->
			<a href="javascript:void(0)"
				class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
				data-toggle="modal" data-target="#commonModal"
				data-url="{{ url('/leads/create?ref=quickadd') }}" data-loading-target="commonModalBody"
				data-modal-title="{{ cleanLang(__('lang.add_lead')) }}" data-action-url="{{url('/leads?ref=quickadd') }}"
				data-action-method="POST" data-action-ajax-loading-target="commonModalBody"
				data-save-button-class="" data-project-progress="0">
				<i class="sl-icon-call-in"></i> Lead </a>
			<!-- @endif -->

			<!-- invoice -->
			<!-- @if(auth()->user()->role->role_invoices >= 2) -->
			<a href="javascript:void(0)"
				class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
				data-toggle="modal" data-target="#commonModal"
				data-url="{{ url('/invoices/create?ref=quickadd') }}" data-loading-target="commonModalBody"
				data-modal-title="{{ cleanLang(__('lang.add_invoice')) }}"
				data-action-url="{{url('/invoices?ref=quickadd') }}" data-action-method="POST"
				data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
				data-project-progress="0">
				<i class="sl-icon-doc"></i> Invoice </a>
			<!-- @endif -->


			<!-- estimate -->
			<!-- @if(auth()->user()->role->role_estimates >= 2) -->
			<a href="javascript:void(0)"
				class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
				data-toggle="modal" data-target="#commonModal"
				data-url="{{ url('/estimates/create?ref=quickadd') }}" data-loading-target="commonModalBody"
				data-modal-title="{{ cleanLang(__('lang.add_estimate')) }}"
				data-action-url="{{url('/estimates?ref=quickadd') }}" data-action-method="POST"
				data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
				data-project-progress="0">
				<i class="sl-icon-calculator"></i> Estimate </a>
			<!-- @endif -->


			<!-- expense -->
			<!-- @if(auth()->user()->role->role_expenses >= 2) -->
			<a href="javascript:void(0)"
				class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
				data-toggle="modal" data-target="#commonModal"
				data-url="{{ url('/expenses/create?ref=quickadd') }}" data-loading-target="commonModalBody"
				data-modal-title="{{ cleanLang(__('lang.add_expense')) }}"
				data-action-url="{{url('/expenses?ref=quickadd') }}" data-action-method="POST"
				data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
				data-project-progress="0">
				<i class="ti-receipt"></i> Expense </a>
			<!-- @endif -->

			<!-- payment -->
			<!-- @if(auth()->user()->role->role_invoices >= 2) -->
			<a href="javascript:void(0)"
				class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
				data-toggle="modal" data-target="#commonModal"
				data-url="{{ url('/payments/create?ref=quickadd') }}" data-loading-target="commonModalBody"
				data-modal-title="{{ cleanLang(__('lang.add_payment')) }}"
				data-action-url="{{url('/payments?ref=quickadd') }}" data-action-method="POST"
				data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
				data-project-progress="0">
				<i class="ti-credit-card"></i> Payment</a>
			<!-- @endif -->

			<!-- knowledgebase article -->
			<!-- @if(auth()->user()->role->role_knowledgebase >= 2) -->
			<a href="javascript:void(0)"
				class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
				data-toggle="modal" data-target="#commonModal" data-url="{{ url('kb/create') }}"
				data-loading-target="commonModalBody" data-modal-title="{{ cleanLang(__('lang.add_article')) }}"
				data-action-url="{{ url('kb') }}" data-action-method="POST"
				data-action-ajax-loading-target="commonModalBody" data-save-button-class="">
				<i class="sl-icon-docs"></i> Article </a>
			<!-- @endif -->

		</div>
	</li>

</div>
