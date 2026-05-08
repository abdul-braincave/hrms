<?php $session = $this->session->userdata('username');
$moduleInfo = $this->Xin_model->read_setting_info(1);
$get_animate = $this->Xin_model->get_content_animate(); ?>
<div class="row match-heights">

	<!-- ================= LEFT NAV ================= -->
	<div class="col-lg-3 col-md-3 <?php echo $get_animate; ?>">
		<div class="box box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">List</h3>
			</div>
			<div class="box-body p-0">
				<div class="list-group list-group-flush">
					<a class="list-group-item list-group-item-action nav-tabs-link active"
						href="#category_block"
						data-constant="1"
						data-constant-block="category_block"
						data-toggle="tab"
						aria-expanded="true"
						id="s_category">
						<span class="ml-1">Category</span>
					</a>

					<a class="list-group-item list-group-item-action nav-tabs-link"
						href="#brand_block"
						data-constant="1"
						data-constant-block="brand_block"
						data-toggle="tab"
						aria-expanded="false"
						id="s_brand">
						<span class="ml-1">Brand</span>
					</a>

					<a class="list-group-item list-group-item-action nav-tabs-link"
						href="#item_type_block"
						data-constant="1"
						data-constant-block="item_type_block"
						data-toggle="tab"
						aria-expanded="false"
						id="s_item_type">
						<span class="ml-1">Item Type</span>
					</a>

				</div>
			</div>
		</div>
	</div>

	<!-- ================= RIGHT CONTENT ================= -->
	<div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="category_block">
		<div class="row">
			<div class="col-md-5">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">
							Add Category
						</h3>
					</div>
					<div class="box-body">
						<?php
						$attributes = array(
							'name' => 'category_form',
							'id' => 'category_form',
							'autocomplete' => 'off',
							'class' => 'm-b-1 add'
						);
						$hidden = array('set_category' => 'UPDATE');
						echo form_open('admin/product/category_add/', $attributes, $hidden);
						?>
						<div class="form-group">
							<label for="category_name">
								Category Name
								<span class="text-danger">*</span>
							</label>
							<input type="text"
								class="form-control"
								name="category_name"
								id="category_name"
								placeholder="Enter Category Name">
						</div>
						<div class="form-actions box-footer text-right">
							<button type="submit" class="btn btn-primary">
								<i class="fa fa-check-square-o"></i>
								<?php echo $this->lang->line('xin_save'); ?>
							</button>
						</div>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>

			<div class="col-md-7">
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title">
							Category List
						</h3>
					</div>

					<div class="box-body">

						<div class="box-datatable table-responsive">
							<table class="table table-striped table-bordered table-hover"
								id="category_table"
								style="width:100%">
								<thead>
									<tr>
										<th style="width:80px;">
											<?php echo $this->lang->line('xin_action'); ?>
										</th>
										<th>
											Category Name
										</th>
									</tr>
								</thead>
							</table>
						</div>

					</div>
				</div>
			</div>

		</div>
	</div>
	<div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="brand_block" style="display:none;">
		<div class="row">
			<div class="col-md-5">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">
							Add Brand
						</h3>
					</div>
					<div class="box-body">
						<?php
						$attributes = array(
							'name' => 'brand_form',
							'id' => 'brand_form',
							'autocomplete' => 'off',
							'class' => 'm-b-1 add'
						);
						$hidden = array('set_brand' => 'UPDATE');
						echo form_open('admin/product/brand_add/', $attributes, $hidden);
						?>
						<div class="form-group">
							<label for="brand_name">
								Brand Name
								<span class="text-danger">*</span>
							</label>
							<input type="text"
								class="form-control"
								name="brand_name"
								id="brand_name"
								placeholder="Enter Brand Name">
						</div>
						<div class="form-actions box-footer text-right">
							<button type="submit" class="btn btn-primary">
								<i class="fa fa-check-square-o"></i>
								<?php echo $this->lang->line('xin_save'); ?>
							</button>
						</div>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>

			<div class="col-md-7">
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title">
							Brand List
						</h3>
					</div>

					<div class="box-body">

						<div class="box-datatable table-responsive">
							<table class="table table-striped table-bordered table-hover"
								id="brand_table"
								style="width:100%">
								<thead>
									<tr>
										<th style="width:80px;">
											<?php echo $this->lang->line('xin_action'); ?>
										</th>
										<th>
											Brand Name
										</th>
									</tr>
								</thead>
							</table>
						</div>

					</div>
				</div>
			</div>

		</div>
	</div>
	<div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="item_type_block" style="display:none;">
		<div class="row">
			<div class="col-md-5">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">
							Add Item Type
						</h3>
					</div>
					<div class="box-body">
						<?php
						$attributes = array(
							'name' => 'item_type_form',
							'id' => 'item_type_form',
							'autocomplete' => 'off',
							'class' => 'm-b-1 add'
						);
						$hidden = array('set_item_type' => 'UPDATE');
						echo form_open('admin/product/item_type_add/', $attributes, $hidden);
						?>
						<div class="form-group">
							<label for="item_type_name">
								Item Type Name
								<span class="text-danger">*</span>
							</label>
							<input type="text"
								class="form-control"
								name="item_type_name"
								id="item_type_name"
								placeholder="Enter Item Type Name">
						</div>
						<div class="form-actions box-footer text-right">
							<button type="submit" class="btn btn-primary">
								<i class="fa fa-check-square-o"></i>
								<?php echo $this->lang->line('xin_save'); ?>
							</button>
						</div>
						<?php echo form_close(); ?>
					</div>
				</div>
			</div>

			<div class="col-md-7">
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title">
							Item Type List
						</h3>
					</div>

					<div class="box-body">

						<div class="box-datatable table-responsive">
							<table class="table table-striped table-bordered table-hover"
								id="item_type_table"
								style="width:100%">
								<thead>
									<tr>
										<th style="width:80px;">
											<?php echo $this->lang->line('xin_action'); ?>
										</th>
										<th>
											Item Type Name
										</th>
									</tr>
								</thead>
							</table>
						</div>

					</div>
				</div>
			</div>

		</div>
	</div>
</div>

<div class="modal  edit_setting_datail" id="edit_setting_datail" tabindex="-1" role="dialog"
	aria-labelledby="edit-modal-data" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content" id="ajax_setting_info">
		</div>
	</div>
</div>
<style type="text/css">
	.table-striped {
		width: 100% !important;
	}
</style>
