<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>
<style>
	#add_form .box-body,
	#add_form .form-body {
		max-height: none !important;
	}

	#add_form .purchaseTable {
		overflow-x: auto;
	}

	#add_form {
		transition: all 0.3s ease;
	}
</style>
<div class="box <?php echo $get_animate; ?>">
	<div id="accordion">
		<div class="box-header with-border">
			<h3 class="box-title">Add New GRN</h3>
			<div class="box-tools pull-right">
				<a class="text-dark collapsed" data-toggle="collapse" href="#add_form" aria-expanded="false">
					<button type="button" class="btn btn-xs btn-primary"> <span class="ion ion-md-add"></span>
						<?php echo $this->lang->line('xin_add_new'); ?>
					</button>
				</a>
			</div>
		</div>
		<div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion" style="">
			<div class="box-body">
				<?php $attributes = array('name' => 'add_grn', 'id' => 'add_grn', 'autocomplete' => 'off'); ?>
				<?php $hidden = array('user_id' => $session['user_id']); ?>
				<?php echo form_open('admin/purchase/grn_add', $attributes, $hidden); ?>
				<div class="form-body">
					<div class="row">
						<div class="col-md-4">
							<label>Purchase Order</label><i class="hrms-asterisk">*</i>
							<select
								class="form-control"
								name="po_id"
								id="po_id"
								data-plugin="select_hrm"
								data-placeholder="Select"
								required>
								<option value="" disabled selected>Select</option>
								<?php foreach ($po_list as $po): ?>
									<option value="<?= $po->id ?>">
										<?= $po->po_no ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>

						<div class="col-md-4">
							<label for="received_date">Received Date</label> <i class="hrms-asterisk">*</i>
							<input type="date" class="form-control" name="received_date" id="received_date" required>
						</div>

						<div class="col-md-4">
							<label for="warehouse_id">Warehouse</label> <i class="hrms-asterisk">*</i>
							<select
								class="form-control select2"
								name="warehouse_id"
								id="warehouse_id"
								required>
								<option value="" disabled selected>Select</option>
								<?php foreach ($warehouse_list as $ware): ?>
									<option value="<?= $ware->w_id ?>">
										<?= $ware->w_name ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<hr>
					<div class="table-responsive my-3 ">
						<table class="table table-bordered addFormTable">
							<thead>
								<tr>
									<th>#</th>
									<th>Product</th>
									<th>Ordered</th>
									<th>Received</th>
									<th>Accepted</th>
									<th>Rejected</th>
									<th>Remark</th>
								</tr>
							</thead>
							<tbody id="grn_items"></tbody>
						</table>
					</div>
					<button type="submit" class="btn btn-primary">
						Save GRN
					</button>
				</div>
				<?php echo form_close(); ?>
			</div>
		</div>
	</div>
</div>
<div class="box <?php echo $get_animate; ?>">
	<div class="box-header with-border">
		<h3 class="box-title"> List All GRN </h3>
	</div>
	<div class="box-body">
		<div class="box-datatable table-responsive">
			<table id="grn_table" class="datatables-demo table table-striped table-bordered">
				<thead>
					<tr>
						<th>Action</th>
						<th>GRN No</th>
						<th>PO No</th>
						<th>Supplier</th>
						<th>Project</th>
						<th>Date</th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>
