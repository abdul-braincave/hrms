<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<div class="box mb-4 <?php echo $get_animate; ?>">
	<div id="accordion">
		<div class="box-header with-border">
			<h3 class="box-title">
				Shift Inventory
			</h3>
			<div class="box-tools pull-right">
				<a class="text-dark collapsed" data-toggle="collapse" href="#add_form" aria-expanded="false">
					<button type="button" class="btn btn-xs btn-primary">
						<span class="ion ion-md-add"></span>
						Add Inventory Shift
					</button>
				</a>
			</div>
		</div>
			<div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion" style="">
				<div class="box-body">
					<?php $attributes = array('name' => 'shift_inventory', 'id' => 'xin-form', 'autocomplete' => 'off'); ?>
					<?php $hidden = array('_user' => $session['user_id']); ?>
					<?php echo form_open('admin/inventory/shift_inventory', $attributes, $hidden); ?>
					<div class="bg-white">
						<div class="box-block">
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label for="product_id">Product</label>
										<select name="product_id" id="product_id" class="form-control" data-plugin="select_hrm" data-placeholder="Select Product" required>
											<option value="" disabled selected>Select Product</option>
											<?php foreach ($products as $p): ?>
												<option value="<?= $p->product_id ?>"><?= $p->product_name ?></option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="from_warehouse_id">From Warehouse</label>
										<select name="from_warehouse_id" id="from_warehouse_id" class="form-control" data-plugin="select_hrm" data-placeholder="Select From Warehouse" required>
											<option value="" disabled selected> Select From Warehouse</option>
											<?php foreach ($warehouses as $w): ?>
												<option value="<?= $w->w_id ?>"><?= $w->w_name ?></option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="to_warehouse_id">To Warehouse</label>
										<select name="to_warehouse_id" id="to_warehouse_id" class="form-control" data-plugin="select_hrm" data-placeholder="Select To Warehouse" required>
											<option value="" disabled selected>Select To Warehouse</option>
											<?php foreach ($warehouses as $w): ?>
												<option value="<?= $w->w_id ?>"><?= $w->w_name ?></option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="from_warehouse_id">From Project</label>
										<select name="from_project_id" id="from_project_id" class="form-control" data-plugin="select_hrm" data-placeholder="Select From Project" required>

											<option value="" disabled selected>Select From Project</option>

											<?php foreach ($projects as $p): ?>
												<option value="<?= $p->project_id ?>">
													<?= $p->project_title ?>
												</option>
											<?php endforeach; ?>

										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="to_warehouse_id">To Project</label>
										<select name="to_project_id" id="to_project_id" class="form-control" data-plugin="select_hrm" data-placeholder="Select From Project" required>

											<option value="" disabled selected>Select From Project</option>

											<?php foreach ($projects as $p): ?>
												<option value="<?= $p->project_id ?>">
													<?= $p->project_title ?>
												</option>
											<?php endforeach; ?>

										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="qty">Quantity</label>
										<input type="number" name="qty" id="qty" class="form-control" placeholder="Quantity" required>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="reference">Reference</label>
										<input type="text" name="reference" id="reference" placeholder="Reference" class="form-control">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="remark">Remark</label>
										<textarea name="remark" id="remark" placeholder="Remark" class="form-control"></textarea>
									</div>
								</div>
							</div>
							<div class="form-actions box-footer">
								<?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_save'))); ?>
							</div>
						</div>
					</div>
					<?php echo form_close(); ?>
				</div>
			</div>
		</div>
	</div>
<div id="filter" class="collapse add-formd <?php echo $get_animate; ?>" data-parent="#accordion" style="">
	<div class="box mb-4 <?php echo $get_animate; ?>">
		<div class="box-header  with-border">
			<h3 class="box-title">Filter Product</h3>
			<div class="box-tools pull-right">
				<button type="button"
					class="btn btn-xs btn-primary"
					data-toggle="collapse"
					data-target="#filter"
					aria-expanded="true"
					aria-controls="filter">
					<span class="fa fa-minus"></span>
					<?php echo $this->lang->line('xin_hide'); ?>
				</button>
			</div>

		</div>
		<div class="box-body">
			<div class="row">
				<div class="col-md-12">
					<?php $attributes = array('name' => 'filter_form', 'id' => 'filter_form', 'autocomplete' => 'off', 'class' => 'add form-hrm'); ?>
					<?php $hidden = array('user_id' => $session['user_id']); ?>
					<?php echo form_open('admin/inventory/list', $attributes, $hidden); ?>
					<?php
					$data = array(
						'type'        => 'hidden',
						'name'        => 'date_format',
						'id'          => 'date_format',
						'value'       => $this->Xin_model->set_date_format(date('Y-m-d')),
						'class'       => 'form-control',
					);
					echo form_input($data);
					?>
					<div class="row">
						<div class="col-md-3">
							<div class="form-group">
								<label for="filter_product">Product</label>
								<select class="form-control"
									name="product_id"
									id="filter_product"
									data-placeholder="Product"
									data-plugin="select_hrm">
									<option value="">All Products</option>
									<?php foreach ($products as $product) { ?>
										<option value="<?= $product->product_id ?>">
											<?= $product->product_name ?>
										</option>
									<?php } ?>
								</select>
							</div>
						</div>
						<div class="col-md-3">
							<div class="form-group">
								<label for="filter_warehouse">Warehouse</label>
								<select class="form-control"
									name="warehouse_id"
									data-placeholder="Warehouse"
									id="filter_warehouse"
									data-plugin="select_hrm">
									<option value="">All Warehouses</option>
									<?php foreach ($warehouses as $warehouse) { ?>
										<option value="<?= $warehouse->w_id ?>">
											<?= $warehouse->w_name ?>
										</option>
									<?php } ?>
								</select>
							</div>
						</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="project_id">
										<?php echo $this->lang->line('xin_project'); ?>
									</label>
									<select name="project_id" id="project_id" class="form-control" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_project'); ?>">
										<option value="">Select Project</option>
										<?php foreach ($projects as $project) { ?>
											<option value="<?php echo $project->project_id; ?>">
												<?php echo $project->project_title; ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
						<div class="col-md-1 " style="margin-top:24px">
							<label>&nbsp;</label>
							<?php echo form_button(array('name' => 'filter_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> ' . $this->lang->line('xin_get'))); ?>
						</div>
					</div>

					<?php echo form_close(); ?>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="box <?php echo $get_animate; ?>">
	<div class="box-header with-border">
		<h3 class="box-title">Inventory Tracking</h3>
		<div class="box-tools pull-right d-flex">
			<a class="text-dark collapsed" data-toggle="collapse" href="#filter"
				aria-expanded="false">
				<button type="button" class="btn btn-xs btn-primary">
					<span class="fa fa-filter"></span>
					<?php echo $this->lang->line('xin_filter'); ?>
				</button>
			</a>
		</div>
	</div>

	<div class="box-body">
		<div class="box-datatable table-responsive">
			<table class="datatables-demo table table-striped table-bordered" id="xin_table">
				<thead>
					<tr>
						<th>#</th>
						<th>Product</th>
						<th>Type</th>
						<th>From</th>
						<th>To</th>
						<th>Qty</th>
						<th>Reference</th>
						<th>By</th>
						<th>Date</th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>
