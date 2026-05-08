<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<div class="row m-b-1 <?php echo $get_animate; ?>">
	<div class="col-md-12">
		<div class="box mb-4">
			<?php if (has_access('401.1')): ?>
				<div class="box-header">
					<h3 class="box-title"><?php echo $this->lang->line('xin_overtime_request'); ?></h3>
					<div class="box-tools pull-right">
						<button type="button" class="btn btn-xs btn-primary" id="add_attendance_btn" data-toggle="modal"
							data-target=".add-modal-data">
							<span class="ion ion-md-add"></span>
							<?php echo $this->lang->line('xin_add_new'); ?>
						</button>
					</div>
				</div>
			<?php endif; ?>
			<div class="box-body">
				<div class="box-datatable table-responsive">
					<table class="datatables-demo table table-striped table-bordered" id="xin_table">
						<thead>
							<tr>
								<th><?php echo $this->lang->line('xin_action'); ?></th>
								<th><?php echo $this->lang->line('xin_employee'); ?></th>
								<th><?php echo $this->lang->line('xin_e_details_date'); ?></th>
								<th><?php echo $this->lang->line('xin_in_time'); ?></th>
								<th><?php echo $this->lang->line('xin_out_time'); ?></th>
								<th><?php echo $this->lang->line('xin_overtime_thours'); ?></th>
								<th><?php echo $this->lang->line('dashboard_xin_status'); ?></th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
