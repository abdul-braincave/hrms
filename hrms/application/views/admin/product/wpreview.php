<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>

<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>

<div class="box <?php echo $get_animate; ?>">
	<div class="box-header with-border">
		<h3 class="box-title">Product List in Warehouse</h3>
	</div>
	<div class="box-body">
		<div class="box-datatable table-responsive">
			<table class="datatables-demo table table-striped table-bordered" id="w_product">
				<thead>
					<tr>
						<th>#</th>
						<th>Product</th>
						<th>Code</th>
						<th>GRN/Direct Qty</th>
						<th>Movement Qty</th>
						<th>Total Stock</th>
						<th>Starting Price</th>
						<th>End Price</th>
					</tr>
				</thead>

			</table>
		</div>
	</div>
</div>
