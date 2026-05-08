<?php
$session = $this->session->userdata('username');
$get_animate = $this->Xin_model->get_content_animate();
$role_resources_ids = $this->Xin_model->user_role_resource();
?>
<div class="box <?php echo $get_animate; ?>">
	<div class="box-body">
		<ul class="nav nav-tabs nav-justified" id="myTabs" role="tablist">
			<li class="nav-item">
				<a class="nav-link active" id="scrap-tab" data-toggle="tab"
					href="#scrap_products" role="tab"
					aria-controls="scrap_products" aria-selected="true">
					<i class="fas fa-recycle mr-2"></i>Scrap Products
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" id="all-products-tab" data-toggle="tab"
					href="#all_products" role="tab"
					aria-controls="all_products" aria-selected="false">
					<i class="fas fa-boxes mr-2"></i>All Products
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" id="raw-products-tab" data-toggle="tab"
					href="#raw_products" role="tab"
					aria-controls="raw_products" aria-selected="false">
					<i class="fas fa-dolly-flatbed mr-2"></i>Raw Materials
				</a>
			</li>
		</ul>

		<div class="tab-content" id="myTabsContent">
			<!-- Scrap Products -->
			<div class="tab-pane fade show active" id="scrap_products"
				role="tabpanel" aria-labelledby="scrap-tab">
				<div class="card mt-4">
					<h5 class="card-header"><i class="fas fa-list-alt mr-2"></i>Scrap Product List</h5>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-striped table-bordered table-hover">
								<thead class="thead-dark">
									<tr>
										<th>Product Name</th>
										<th>Material</th>
										<th>Qty</th>
										<th>Status</th>
										<th class="text-center">Action</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>Damaged Steel Beams</td>
										<td>Steel</td>
										<td>15 PCS</td>
										<td><span class="badge badge-warning">Pending Disposal</span></td>
										<td class="text-center">
											<a href="<?php echo base_url('../manufacturing/scrab/edit/5'); ?>" class="btn btn-sm btn-info" title="Edit">
												<i class="fas fa-edit"></i>
											</a>
											<button class="btn btn-sm btn-danger scrap_del" title="Delete">
												<i class="fas fa-trash-alt"></i>
											</button>
										</td>
									</tr>
									<tr>
										<td>Off-cut Wood Panels</td>
										<td>Wood</td>
										<td>50 KG</td>
										<td><span class="badge badge-success">Recycled</span></td>
										<td class="text-center"> <a href="<?php echo base_url('../manufacturing/scrab/edit/5'); ?>" class="btn btn-sm btn-info" title="Edit"><i
													class="fas fa-edit"></i></a> <button
												class="btn btn-sm btn-danger scrap_del" title="Delete"><i
													class="fas fa-trash-alt"></i></button> </td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>

			<!-- All Products -->
			<div class="tab-pane fade" id="all_products"
				role="tabpanel" aria-labelledby="all-products-tab">
				<div class="card mt-4">
					<h5 class="card-header"><i class="fas fa-list-alt mr-2"></i>All Product List</h5>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-striped table-bordered table-hover">
								<thead class="thead-dark">
									<tr>
										<th>Name</th>
										<th>Warehouse</th>
										<th>Serial No</th>
										<th>Expected Qty</th>
										<th>Actual Qty</th>
										<th class="text-center">Action</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>Industrial Motor GX-200</td>
										<td>Main Warehouse</td>
										<td>SN-84619</td>
										<td>20</td>
										<td>20</td>
										<td class="text-center"> <a href="#" class="btn btn-sm btn-primary"
												title="Edit"><i class="fas fa-edit"></i></a> <a href="#"
												class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></a>
										</td>
									</tr>
									<tr>
										<td>Conveyor Belt Roll</td>
										<td>Assembly Section</td>
										<td>SN-CB-0034</td>
										<td>5</td>
										<td>4</td>
										<td class="text-center"> <a href="#" class="btn btn-sm btn-primary"
												title="Edit"><i class="fas fa-edit"></i></a> <a href="#"
												class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></a>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>

			<!-- Raw Products -->
			<div class="tab-pane fade" id="raw_products"
				role="tabpanel" aria-labelledby="raw-products-tab">
				<div class="card mt-4">
					<h5 class="card-header"><i class="fas fa-list-alt mr-2"></i>Raw Product List</h5>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-striped table-bordered table-hover">
								<thead class="thead-dark">
									<tr>
										<th>Name</th>
										<th>Qty Product</th>
										<th>Date</th>
										<th class="text-center">Action</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>Aluminum Ingots</td>
										<td>500 KG</td>
										<td>2023-10-26</td>
										<td class="text-center"> <a href="#" class="btn btn-sm btn-primary"
												title="Edit"><i class="fas fa-edit"></i></a> <a href="#"
												class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></a>
										</td>
									</tr>
									<tr>
										<td>Plastic Pellets (HDPE)</td>
										<td>1200 KG</td>
										<td>2023-10-25</td>
										<td class="text-center"> <a href="#" class="btn btn-sm btn-primary"
												title="Edit"><i class="fas fa-edit"></i></a> <a href="#"
												class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></a>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
	$(document).ready(function() {
		$('.scrap_del').click(function() {
			$(this).fadeOut(500, function() {
				$(this).closest('tr').remove();
			});
		});
	});
</script>
