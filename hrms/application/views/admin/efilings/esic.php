<?php $session = $this->session->userdata('username'); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $companies = $this->Company_model->get_companies()->result(); ?>
<style>
	.row {
		margin-right: 0% !important;
		margin-left: 0px !important;
	}
</style>
<div class="row">
	<div class="col-md-4 mx-auto">
		<div class="card shadow-sm mb-4 border-0 <?php echo $get_animate; ?>">
			<div class="card-body">
				<h5 class="card-title mb-3">ESIC E-Filing Filter</h5>
				<form action="<?php echo base_url() . 'admin/efilings/esic' ?>" method="get">
					<div class="row g-3 align-items-end">
						<!-- Month Year Input -->
						<div class="col-md-12 col-lg-12 my-2">
							<label for="month_year" class="form-label">
								<?php echo $this->lang->line('xin_select_month'); ?>
							</label>
							<input
								class="form-control month_year"
								placeholder="<?php echo $this->lang->line('xin_select_month'); ?>"
								readonly
								id="month_year"
								name="month_year"
								type="text"
								value="<?php echo $year_a; ?>">
						</div>

						<!-- Submit Button -->
						<div class="col-md-12 col-lg-12 d-grid my-2">
							<button type="submit" class="btn btn-primary save_esic_submission">
								Search
							</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="col-md-8 mx-auto">
		<div class="card shadow-sm mb-4 border-0">
			<div class="card-body">
				<h5 class="card-title mb-3">ESIC Report Generator</h5>
				<div class="row g-3 align-items-end">
					<!-- Company Selector -->
					<div class="col-lg-5 my-2 col-md-12">
						<label for="company_selector" class="form-label">Select Company</label>
						<select class="form-control" id="company_selector" data-plugin="select_hrm" data-placeholder="Select Company">
							<?php foreach ($companies as $company) { ?>
								<option value="<?php echo $company->company_id; ?>">
									<?php echo $company->name; ?>
								</option>
							<?php } ?>
						</select>
					</div>

					<!-- Month & Year -->
					<div class="col-lg-4 my-2 col-md-6">
						<label for="gen_month_year" class="form-label">
							<?php echo $this->lang->line('xin_select_month'); ?>
						</label>
						<input
							class="form-control month_year"
							placeholder="<?php echo $this->lang->line('xin_select_month'); ?>"
							readonly
							id="gen_month_year"
							name="gen_month_year"
							type="text"
							value="<?php echo date('m-Y'); ?>">
					</div>

					<!-- Button -->
					<div class="col-lg-3 d-grid my-2 col-md-6">
						<button type="button" class="btn btn-primary generate_esic_report">
							<i class="fas fa-file-alt me-2"></i> Generate Report
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>



<div class="row">
	<div class="box <?php echo $get_animate; ?>">
		<div class="box-header with-border">
			<h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?> ESIC Submissions </h3>
		</div>
		<div class="box-body">
			<div class="box-datatable table-responsive">
				<table class="datatables-demo table table-striped table-bordered" id="esic_table">
					<thead>
						<tr>
							<th style="width:80px;"><?php echo $this->lang->line('xin_action'); ?></th>
							<th>Company Name</th>
							<th width="200">Month Year</th>
							<th>Employee Contribution</th>
							<th>Employer Contribution</th>
							<th>Total</th>
							<th>Date Created</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
</div>
