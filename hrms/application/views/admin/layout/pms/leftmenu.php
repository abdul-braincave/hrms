<?php
$session = $this->session->userdata('username');
$user_info = $this->Xin_model->read_user_info($session['user_id']);
$role_user = $this->Xin_model->read_user_role_info($session['user_id']);

if (!is_null($role_user)) {
	$role_resources_ids = explode(',', $role_user[0]->role_resources);
} else {
	$role_resources_ids = explode(',', 0);
}
if (!is_null($role_user)) {
	$user_role_resources = $this->PmUserRole_model->get_user_role_resources($role_user[0]->role_id);
} else {
	$user_role_resources = false;
}
$base_url = str_replace('/hrms', '', base_url());
?>
<?php $system = $this->Xin_model->read_setting_info(1); ?>

<!-- ============================================================== -->
<!-- Left Sidebar - style you can find in sidebar.scss  -->
<!-- ============================================================== -->

<aside class="left-sidebar" id="js-trigger-nav-team">
	<div class="scroll-sidebar" id="main-scroll-sidebar">
		<nav class="sidebar-nav" id="main-sidenav">
			<ul id="sidebarnav">
				<?php $this->load->view('admin/layout/pms/hr_left_menu'); ?>

				<!--subscriptions-->
				<li class="sidenav-menu-item  menu-tooltip menu-with-tooltip hidden" title="Subscriptions">
					<a class="waves-effect waves-dark p-r-20" href="<?php echo $base_url; ?>subscriptions"
						aria-expanded="false" target="_self">
						<i class="sl-icon-docs"></i>
						<span class="hide-menu">
							Subscriptions
						</span>
					</a>
				</li>

				<!-- Assets -->
				<?php if ($system[0]->module_assets == 'true') { ?>
					<?php if (has_access('24') || has_access('25') || has_access('26')) { ?>
						<li class="<?= $arr_mod['asst_open'] ?? '' ?> sidenav-menu-item" id="assets">
							<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
								<i class="fa fa-flask"></i>
								<span class="hide-menu"><?php echo $this->lang->line('xin_assets'); ?></span>
							</a>
							<ul aria-expanded="false" class="collapse">
								<?php if (has_access('25')) { ?>
									<li class="sidenav-link <?= $arr_mod['asst_active'] ?? '' ?>">
										<a href="<?php echo site_url('admin/assets'); ?>">
											<?php echo $this->lang->line('xin_assets'); ?>
										</a>
									</li>
								<?php } ?>

								<?php if (has_access('26')) { ?>
									<li class="sidenav-link <?= $arr_mod['asst_cat_active'] ?? '' ?>">
										<a href="<?php echo site_url('admin/assets/category'); ?>">
											<?php echo $this->lang->line('xin_acc_category'); ?>
										</a>
									</li>
								<?php } ?>
							</ul>
						</li>
					<?php } ?>
				<?php } ?>
				<!-- End Assets -->
				<!-- Start Finance -->
				<?php
				$finance_per = [
					'105',
					'105.1',
					'105.1.1',
					'105.1.2',
					'105.1.3',
					'105.2',
					'105.2.1',
					'105.2.2',
					'105.2.3',
					'105.3',
					'105.3.1',
					'105.3.2',
					'105.3.3',
					'105.4',
					'105.4.1',
					'105.4.2',
					'105.4.3',
					'105.5',
					'105.5.1',
					'105.5.2',
					'105.5.3',
					'105.5.4',
					'105.5.4.1',
					'105.5.4.2',
					'105.5.4.3',
					'105.5.4.4',
					'105.5.4.5',
					'105.6',
					'105.6.1',
					'105.6.2',
					'105.6.3',
					'105.7',
					'105.7.1',
					'105.7.2',
					'105.7.3',
					'105.8',
					'105.8.1',
					'105.8.2',
					'105.8.3',
				];

				if (!empty(array_intersect($finance_per, $role_resources_ids))) {
					?>
					<li id="finance" class="sidenav-menu-item">
						<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
							<i class="fa-solid fa-credit-card"></i>
							<span class="hide-menu">Finance</span>
						</a>

						<ul aria-expanded="false" class="collapse">

							<?php if (!empty(array_intersect(['105.1', '105.1.1', '105.1.2', '105.1.3'], $role_resources_ids))) { ?>
								<li class="sidenav-link">
									<a href="<?= site_url('/admin/ledger') ?>">
										Ledger Management
									</a>
								</li>
							<?php } ?>

							<?php if (!empty(array_intersect(['105.2', '105.2.1', '105.2.2', '105.2.3'], $role_resources_ids))) { ?>
								<li class="sidenav-link">
									<a href="<?= site_url('/admin/payable') ?>">
										Accounts Payable
									</a>
								</li>
							<?php } ?>

							<?php if (!empty(array_intersect(['105.3', '105.3.1', '105.3.2', '105.3.3'], $role_resources_ids))) { ?>
								<li class="sidenav-link">
									<a href="<?= site_url('/admin/receivable') ?>">
										Accounts Receivable
									</a>
								</li>
							<?php } ?>

							<?php if (!empty(array_intersect(['105.4', '105.4.1', '105.4.2', '105.4.3'], $role_resources_ids))) { ?>
								<li class="sidenav-link">
									<a href="<?= site_url('/admin/journal') ?>">
										Journal Entries
									</a>
								</li>
							<?php } ?>

							<?php if (
								!empty(array_intersect([
									'105.5',
									'105.5.1',
									'105.5.2',
									'105.5.3',
									'105.5.4',
									'105.5.4.1',
									'105.5.4.2',
									'105.5.4.3',
									'105.5.4.4',
									'105.5.4.5'
								], $role_resources_ids))
							) { ?>

								<li class="sidenav-link">
									<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);"
										aria-expanded="false">
										Bank & Cash Management
									</a>

									<ul aria-expanded="false" class="collapse">

										<?php if (has_access('105.5.1')) { ?>
											<li class="sidenav-link">
												<a href="<?= site_url('/../finance/dashboard') ?>">
													Dashboard
												</a>
											</li>
										<?php } ?>

										<?php if (has_access('105.5.2')) { ?>
											<li class="sidenav-link">
												<a href="<?= site_url('/../finance/bank') ?>">
													Bank
												</a>
											</li>
										<?php } ?>

										<?php if (has_access('105.5.3')) { ?>
											<li class="sidenav-link">
												<a href="<?= site_url('/../finance/transactions') ?>">
													Transactions
												</a>
											</li>
										<?php } ?>

										<?php if (
											!empty(array_intersect([
												'105.5.4',
												'105.5.4.1',
												'105.5.4.2',
												'105.5.4.3',
												'105.5.4.4',
												'105.5.4.5'
											], $role_resources_ids))
										) { ?>
											<li class="sidenav-link">
												<a href="<?= site_url('/../finance/petty-cash') ?>">
													Petty Cash
												</a>
											</li>
										<?php } ?>

									</ul>
								</li>

							<?php } ?>

							<?php if (!empty(array_intersect(['105.6', '105.6.1', '105.6.2', '105.6.3'], $role_resources_ids))) { ?>
								<li class="sidenav-link">
									<a href="#">
										Taxation & Compliance
									</a>
								</li>
							<?php } ?>

							<?php if (!empty(array_intersect(['105.7', '105.7.1', '105.7.2', '105.7.3'], $role_resources_ids))) { ?>
								<li class="sidenav-link">
									<a href="#">
										Budget & Forecasting
									</a>
								</li>
							<?php } ?>

							<?php if (!empty(array_intersect(['105.8', '105.8.1', '105.8.2', '105.8.3'], $role_resources_ids))) { ?>
								<li class="sidenav-link">
									<a href="#">
										Financial Reporting
									</a>
								</li>
							<?php } ?>

						</ul>
					</li>
				<?php } ?>

				<!-- End Finance -->


				<!-- Settings -->
				<?php if (has_access('57') || has_access('60') || has_access('61') || has_access('62') || has_access('63') || has_access('89') || has_access('93')) { ?>
					<li class="<?php if (!empty($arr_mod['system_open'])) {
						echo $arr_mod['system_open'];
					} ?> sidenav-menu-item" id="settings">
						<a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
							<i class="fa fa-cog"></i>
							<span class="hide-menu"><?php echo $this->lang->line('xin_system'); ?></span>
						</a>
						<ul aria-expanded="false" class="collapse">
							<?php if ($system[0]->module_language == 'true') { ?>
								<?php if (has_access('89')) { ?>
									<li class="sidenav-link <?= $arr_mod['languages_active'] ?? '' ?>" id="submenu_multilang">
										<a href="<?php echo site_url('admin/languages'); ?>">
											<?php echo $this->lang->line('xin_multi_language'); ?>
										</a>
									</li>
								<?php } ?>
							<?php } ?>

							<?php if (has_access('60')) { ?>
								<li class="sidenav-link <?= $arr_mod['settings_active'] ?? '' ?>">
									<a href="<?php echo site_url('admin/settings'); ?>">
										<?php echo $this->lang->line('left_settings'); ?>
									</a>
								</li>
							<?php } ?>

							<?php if (has_access('93')) { ?>
								<li class="sidenav-link <?= $arr_mod['modules_active'] ?? '' ?>">
									<a href="<?php echo site_url('admin/settings/modules'); ?>">
										<?php echo $this->lang->line('xin_setup_modules'); ?>
									</a>
								</li>
							<?php } ?>

							<?php if (has_access('94')) { ?>
								<li class="sidenav-link <?= $arr_mod['theme_active'] ?? '' ?>">
									<a href="<?php echo site_url('admin/theme'); ?>">
										<?php echo $this->lang->line('xin_theme_settings'); ?>
									</a>
								</li>
							<?php } ?>

							<?php if (has_access('118')) { ?>
								<li class="sidenav-link <?= $arr_mod['payment_gateway_active'] ?? '' ?>">
									<a href="<?php echo site_url('admin/settings/payment_gateway'); ?>">
										<?php echo $this->lang->line('xin_acc_payment_gateway'); ?>
									</a>
								</li>
							<?php } ?>

							<?php if (has_access('61')) { ?>
								<li class="sidenav-link <?= $arr_mod['constants_active'] ?? '' ?>">
									<a href="<?php echo site_url('admin/settings/constants'); ?>">
										<?php echo $this->lang->line('left_constants'); ?>
									</a>
								</li>
							<?php } ?>

							<?php if (has_access('62')) { ?>
								<li class="sidenav-link <?= $arr_mod['db_active'] ?? '' ?>">
									<a href="<?php echo site_url('admin/settings/database_backup'); ?>">
										<?php echo $this->lang->line('left_db_backup'); ?>
									</a>
								</li>
							<?php } ?>

							<?php if (has_access('63')) { ?>
								<li class="sidenav-link <?= $arr_mod['email_template_active'] ?? '' ?>">
									<a href="<?php echo site_url('admin/settings/email_template'); ?>">
										<?php echo $this->lang->line('left_email_templates'); ?>
									</a>
								</li>
							<?php } ?>
						</ul>
					</li>
				<?php } ?>

				<!-- End Settings -->


				<!--tickets-->
				<?php if (is_object($user_role_resources) && ($user_role_resources->role_tickets >= 1)): ?>
					<li class="sidenav-menu-item  menu-tooltip menu-with-tooltip" title="Tickets">
						<a class="waves-effect waves-dark" href="<?php echo $base_url; ?>tickets" aria-expanded="false"
							target="_self">
							<i class="ti-comments"></i>
							<span class="hide-menu">Support
							</span>
						</a>
					</li>
				<?php endif; ?>
				<!--tickets-->


				<!--knowledgebase-->
				<?php if (is_object($user_role_resources) && ($user_role_resources->role_knowledgebase >= 1)): ?>
					<li class="sidenav-menu-item  menu-tooltip menu-with-tooltip" title="Knowledgebase">
						<a class="waves-effect waves-dark p-r-20" href="<?php echo $base_url; ?>knowledgebase"
							aria-expanded="false" target="_self">
							<i class="sl-icon-docs"></i>
							<span class="hide-menu">Knowledgebase
							</span>
						</a>
					</li>
				<?php endif; ?>
				<!--knowledgebase-->
			</ul>
		</nav>
		<!-- End Sidebar navigation -->
	</div>
	<!-- End Sidebar scroll-->
</aside>

<!-- ============================================================== -->
<!-- End Left Sidebar - style you can find in sidebar.scss  -->
<!-- ============================================================== -->









<!--billing-->
<?php /* if (
$user_role_resources->role_invoices >= 1 || $user_role_resources->role_payments >= 1 ||
$user_role_resources->role_estimates >= 1 || $user_role_resources->role_items >= 1 ||
$user_role_resources->role_expenses >= 1
) :
?>
<li class="sidenav-menu-item ">
   <a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
	   <i class="ti-wallet"></i>
	   <span class="hide-menu">Finance
	   </span>
   </a>
   <ul aria-expanded="false" class="collapse">
	   <?php if (is_object($user_role_resources) && ($user_role_resources->role_invoices >= 1)) : ?>
		   <li class="sidenav-submenu " id="submenu_invoices">
			   <a href="<?php echo $base_url; ?>invoices" class=" ">Invoices</a>
		   </li>
	   <?php endif; ?>

	   <?php if (is_object($user_role_resources) && ($user_role_resources->role_payments >= 1)) : ?>
		   <li class="sidenav-submenu " id="submenu_payments">
			   <a href="<?php echo $base_url; ?>payments" class=" ">Payments</a>
		   </li>
	   <?php endif; ?>

	   <?php if (is_object($user_role_resources) && ($user_role_resources->role_estimates >= 1)) : ?>
		   <li class="sidenav-submenu " id="submenu_estimates">
			   <a href="<?php echo $base_url; ?>estimates" class=" ">Estimates</a>
		   </li>
	   <?php endif; ?>

	   <?php if (is_object($user_role_resources) && ($user_role_resources->role_items >= 1)) : ?>
		   <li class="sidenav-submenu " id="submenu_products">
			   <a href="<?php echo $base_url; ?>products" class=" ">Products</a>
		   </li>
	   <?php endif; ?>

	   <?php if (is_object($user_role_resources) && ($user_role_resources->role_expenses >= 1)) : ?>
		   <li class="sidenav-submenu " id="submenu_expenses">
			   <a href="<?php echo $base_url; ?>expenses" class=" ">Expenses</a>
		   </li>
	   <?php endif; ?>
   </ul>
</li>
<?php endif;
?>
<!--billing-->

<!--mail chimp-->
<?php if ($role_user[0]->role_id == 1) :
?>
<li class="sidenav-menu-item  menu-tooltip menu-with-tooltip" title="Mailchimp">
   <a class="waves-effect waves-dark p-r-20" href="https://login.mailchimp.com/" aria-expanded="false"
	   target="_blank">
	   <i class="ti-email"></i>
	   <span class="hide-menu">Mailchimp
	   </span>
   </a>
</li>
<?php endif;
?>
<!--team-->
<?php if ($role_user[0]->role_id == 1) {
?>
<li class="sidenav-menu-item ">
   <a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
	   <i class="ti-archive"></i>
	   <span class="hide-menu">Other
	   </span>
   </a>
   <ul aria-expanded="false" class="position-top collapse">
	   <li class="sidenav-submenu mainmenu_team " id="submenu_team">
		   <a href="<?php echo $base_url; ?>team" class="">Team Members</a>
	   </li>
	   <li class="sidenav-submenu mainmenu_timesheets " id="submenu_timesheets">
		   <a href="<?php echo $base_url; ?>timesheets" class="">Time Sheets</a>
	   </li>
	   <!--[UPCOMING]-->
	   <li class="sidenav-submenu mainmenu_reports  hidden" id="submenu_reports">
		   <a href="<?php echo $base_url; ?>reports" class="">Reports</a>
	   </li>
   </ul>
</li>
<?php  } elseif ($user_role_resources->role_timesheets >= 1) {
?>
<li class="sidenav-menu-item  menu-tooltip menu-with-tooltip" title="Time Sheet">
   <a class="waves-effect waves-dark p-r-20" href="<?php echo $base_url; ?>timesheets" aria-expanded="false"
	   target="_self">
	   <i class="ti-timer"></i>
	   <span class="hide-menu">Time Sheets
	   </span>
   </a>
</li>
<?php  }
?>
<!--leads-->
<?php if (is_object($user_role_resources) && ($user_role_resources->role_leads >= 1)) : ?>
<li class="sidenav-menu-item  menu-tooltip menu-with-tooltip" title="Leads">
   <a class="waves-effect waves-dark" href="<?php echo $base_url; ?>leads" aria-expanded="false" target="_self">
	   <i class="sl-icon-call-in"></i>
	   <span class="hide-menu">Leads
	   </span>
   </a>
</li>
<?php endif; */ ?>
