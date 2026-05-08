<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<?php if (in_array('102.1.1', $role_resources_ids)) { ?>

	<div class="box mb-4 <?php echo $get_animate; ?>">
		<div id="accordion">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo $this->lang->line('xin_add_new'); ?>
					<?php echo $this->lang->line('xin_product'); ?>
				</h3>
				<div class="box-tools pull-right">
					<a class="text-dark collapsed" data-toggle="collapse" href="#add_form" aria-expanded="false">
						<button type="button" class="btn btn-xs btn-primary">
							<span class="ion ion-md-add"></span>
							<?php echo $this->lang->line('xin_add_new'); ?>
						</button>
					</a>
				</div>
			</div>
			<div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion" style="">
				<div class="box-body">
					<?php $attributes = array('name' => 'add_product', 'id' => 'xin-form', 'autocomplete' => 'off', 'enctype' => 'multipart/form-data'); ?>
					<?php $hidden = array('_user' => $session['user_id']); ?>
					<?php echo form_open_multipart('admin/product/add_product', $attributes, $hidden); ?>
					<div class="bg-white">
						<div class="box-block">
							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label for="company_id"><?php echo $this->lang->line('left_company'); ?></label>
										<select class="form-control" name="company_id" id="company_id"
											data-plugin="select_hrm"
											data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
											<option value="" disabled selected>
												<?php echo $this->lang->line('xin_select_one'); ?>
											</option>
											<?php foreach ($get_all_companies as $company) { ?>
												<option value="<?php echo $company->company_id ?>" <?php echo ($company->company_id  == 1) ? 'selected' : ''; ?>><?php echo $company->name ?>
												</option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="product_name">
											<?php echo $this->lang->line('xin_product_name'); ?>
											<i class="hrsale-asterisk">*</i>
										</label>
										<input class="form-control" id="product_name"
											placeholder="<?php echo $this->lang->line('xin_product_name'); ?>"
											name="product_name" type="text" required>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="hsn_code">HSN Code
											<!-- <i class="hrsale-asterisk">*</i> -->
										</label>
										<input class="form-control" id="hsn_code" name="hsn_code" placeholder="HSN code" type="text">
									</div>
								</div>
								<div class="col-md-4 ">
									<div class="form-group">
										<label for="category_id">Category</label>
										<i class="hrsale-asterisk">*</i>
										<select class="form-control"
											name="category_id"
											id="category_id"
											data-plugin="select_hrm"
											data-placeholder="Category"
											required>
											<option value="" disabled selected> Select Category</option>
											<?php foreach ($categories as $category) {  ?>
												<option value="<?php echo $category->id; ?>"><?php echo $category->name; ?></option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="col-md-4 ">
									<div class="form-group">
										<label for="item_type_id">Item Type</label>
										<select class="form-control"
											name="item_type_id"
											id="item_type_id"
											data-plugin="select_hrm"
											data-placeholder="Item Type">
											<option value="" disabled selected> Select Item Type</option>
											<?php foreach ($item_types as $item_type) {  ?>
												<option value="<?php echo $item_type->id; ?>"><?php echo $item_type->name; ?></option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="col-md-4 ">
									<div class="form-group">
										<label for="brand_id">Brand</label>
										<select class="form-control"
											name="brand_id"
											id="brand_id"
											data-plugin="select_hrm"
											data-placeholder="Brand">
											<option value="" disabled selected> Select Brand</option>
											<?php foreach ($brands as $brand) {  ?>
												<option value="<?php echo $brand->id; ?>"><?php echo $brand->name; ?></option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="prd_img">Image</label>
										<input class="form-control" id="prd_img" name="prd_img" type="file">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="sell_p">Price</label>
										<input class="form-control" id="sell_p" name="sell_p" type="text" placeholder="Price">
									</div>
								</div>
								<div class="col-md-4 ">
									<div class="form-group">
										<label for="size">Size</label>
										<input class="form-control" id="size" name="size" type="text" placeholder="Size">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="std_uom">Standard UOM
											<i class="hrsale-asterisk">*</i>
										</label>
										<input class="form-control" id="std_uom" name="std_uom" placeholder="Standard UOM" type="text">
									</div>
								</div>
								
								<div class="col-md-4 ">
									<div class="form-group">
										<label for="base_uom">
											Base UOM
										</label>
										<input type="text" class="form-control" id="base_uom" placeholder="Base UOM" name="base_uom">
									</div>
								</div>
								
								<div class="col-md-4 ">
									<div class="form-group">
										<label for="stock_qty">
											Stock Qty
										</label>
										<input class="form-control" name="stock_qty" id="stock_qty" type="text" placeholder="Stock Qty">
									</div>
								</div>
								<div class="col-md-4 ">
									<div class="form-group">
										<label for="safety_limit">
											Safety Limit
										</label>
										<input class="form-control" id="safety_limit" name="safety_limit" type="text" placeholder="Safety Limit">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="description"><?php echo $this->lang->line('xin_product_description'); ?></label>
										<textarea class="form-control textarea"
											placeholder="<?php echo $this->lang->line('xin_product_description'); ?>"
											name="description" id="description">
										</textarea>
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
<?php } ?>
<?php if ($user_info[0]->user_role_id == 1) { ?>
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
						<?php echo form_open('admin/product/product_list', $attributes, $hidden); ?>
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
									<label>Company</label>
									<select class="form-control"
										name="company_id"
										id="filter_company"
										data-placeholder="Company"
										data-plugin="select_hrm">
										<option value="">All Companies</option>
										<?php foreach ($get_all_companies as $company) { ?>
											<option value="<?= $company->company_id ?>">
												<?= $company->name ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Category</label>
									<select class="form-control"
										name="category"
										data-placeholder="Category"
										id="filter_category"
										data-plugin="select_hrm">
										<option value="">All Categories</option>
										<?php foreach ($categories as $category) { ?>
											<option value="<?= $category->id ?>">
												<?= $category->name ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>

							<!-- Brand -->
							<div class="col-md-3">
								<div class="form-group">
									<label>Brand</label>
									<select class="form-control"
										name="brand"
										id="filter_brand"
										data-placeholder="Brand"
										data-plugin="select_hrm">
										<option value="">All Brands</option>
										<?php foreach ($brands as $brand) { ?>
											<option value="<?= $brand->id ?>">
												<?= $brand->name ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>

							<!-- Item Type -->
							<div class="col-md-3">
								<div class="form-group">
									<label>Item Type</label>
									<select class="form-control"
										name="item_type"
										id="filter_item_type"
										data-placeholder="Item Type"
										data-plugin="select_hrm">
										<option value="">All Item Types</option>
										<?php foreach ($item_types as $item_type) { ?>
											<option value="<?= $item_type->id ?>">
												<?= $item_type->name ?>
											</option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="col-md-1">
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
<?php } ?>
<div class="box <?php echo $get_animate; ?>">
	<div class="box-header with-border">
		<h3 class="box-title">
			<?php echo $this->lang->line('xin_list_all'); ?>
			<?php echo $this->lang->line('xin_products'); ?>
		</h3>
		<?php if ($user_info[0]->user_role_id == 1) { ?>
			<div class="box-tools pull-right d-flex">
				<div class="mr-2 d-flex flex-column align-items-end">
					<button type="button" id="btnImportExcel" class="btn btn-xs btn-primary">
						<i class="fa fa-upload"></i> Import Excel
					</button>
					<small style="font-size: 9px;">
						<a href="<?= site_url('uploads/csv/product.xlsx') ?>">Download Sample file</a>
					</small>

					<input type="file"
						id="excel_file"
						name="excel_file"
						accept=".xls,.xlsx"
						style="display:none;">

					<!-- Loader -->
					<div id="excelLoader" style="display:none;margin-top:10px;">
						<i class="fa fa-spinner fa-spin"></i> Importing, please wait...
					</div>
				</div>

				<a class="text-dark collapsed" data-toggle="collapse" href="#filter"
					aria-expanded="false">
					<button type="button" class="btn btn-xs btn-primary">
						<span class="fa fa-filter"></span>
						<?php echo $this->lang->line('xin_filter'); ?>
					</button>
				</a>
			</div>
		<?php } ?>
	</div>
	<div class="box-body">
		<div class="box-datatable table-responsive">
			<table class="table table-striped" id="xin_table">
				<thead>
					<tr>
						<!-- <th>Sl No.</th> -->
						<th>Action</th>
						<th>Item Code</th>
						<th>HSN code</th>	
						<th>Product Name</th>
						<th>Image</th>
						<th>Category</th>
						<th>Brand</th>
						<th>Price</th>
						<th>Stock Quantity</th>
						<th>Company</th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>
<style type="text/css">
	.hide-calendar .ui-datepicker-calendar {
		display: none !important;
	}

	.hide-calendar .ui-priority-secondary {
		display: none !important;
	}
</style>
