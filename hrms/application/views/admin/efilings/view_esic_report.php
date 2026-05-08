<?php $session = $this->session->userdata('username'); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $companies = $this->Company_model->get_companies()->result(); ?>


<div class="row">
	<div class="col-md-12">
		<div class="box mb-4 <?php echo $get_animate; ?>">
			<div class="box-body">
				<div class="row g-4">

					<!-- LEFT: Company Details -->
					<div class="col-md-6">

						<div class="form-group mb-3">
							<label class="form-label fw-semibold ">Company Name</label>
							<input type="text" class="form-control" id="company_name" readonly>
						</div>

						<div class="form-group mb-3">
							<label class="form-label fw-semibold ">Company Email</label>
							<input type="text" class="form-control" id="company_email" readonly>
						</div>

						<div class="form-group mb-3">
							<label class="form-label ">Company ESIC No</label>
							<input type="text" class="form-control" id="company_esic_no" readonly>
						</div>
					</div>

					<!-- RIGHT: Share Details -->
					<div class="col-md-6">

						<div class="form-group mb-3">
							<label class="form-label fw-semibold ">Employee Share</label>
							<input type="text" class="form-control" id="employee" readonly>
						</div>

						<div class="form-group mb-3">
							<label class="form-label fw-semibold ">Employer Share</label>
							<input type="text" class="form-control" id="employer" readonly>
						</div>

						<div class="form-group mb-3">
							<label class="form-label fw-semibold ">Total</label>
							<input type="text" class="form-control" id="total" readonly>
						</div>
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
							<th>Employee Name</th>
							<th>UAN</th>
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

<style>
	.form-control:disabled,
	.form-control[readonly] {
		opacity: 1;
		background-color: #fff;
		border: none;
		border-bottom: 1px solid #000;
	}

</style>

<script>
	$(document).ready(function() {
		let year_a = <?php echo json_encode($year_a); ?>;
		let company_id = <?php echo json_encode($company_id); ?>;

		var esic_table = $('#esic_table').dataTable({
			"bDestroy": true,
			"ajax": {
				url: base_url + "/view_esic_report_data/?month_year=" + year_a + "&company_id=" + company_id,
				type: 'GET',
				dataSrc: function(json) {
					const d = json.companyData;
					$('#company_name').val(d.company_name);
					$('#company_email').val(d.company_email);
					$('#company_esic_no').val(d.company_esic_no);

					// Right side
					$('#employee').val(d.total_employee);
					$('#employer').val(d.total_employer);
					$('#total').val(d.total);

					return json.data;
				}
			},
			"fnDrawCallback": function(settings) {
				$('[data-toggle="tooltip"]').tooltip();
			}
		});

	});
</script>
