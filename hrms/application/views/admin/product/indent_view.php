<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$role_resources_ids = $this->Xin_model->user_role_resource();
//  (in_array('14', $role_resources_ids)) 
?>
<style>
	.page-wrapper {
		margin-left: 0 !important;
	}

	.top-bar {
		left: 0 !important;
	}

	.report-container {
		max-width: 900px;
		margin: 20px auto;
		padding: 25px;
		background: #fff;
		border: 1px solid #ddd;
		font-family: Arial;
	}

	.header-section {
		display: flex;
		justify-content: space-between;
	}

	.company-info h3 {
		margin-bottom: 5px;
	}

	table td,
	table th {
		padding: 8px;
		border: 1px solid #ddd;
	}

	table {
		width: 100%;
		border-collapse: collapse;
		margin-top: 20px;
	}

	.text-right {
		text-align: right;
	}

	.title {
		font-size: 24px;
		font-weight: bold;
		text-align: right;
		/* margin-bottom: 10px; */
	}

	.status-box {
		padding: 2px 4px;
		border-radius: 4px;
		font-weight: bold;
		display: inline-block;
		margin-top: 10px;
	}

	.status-pending {
		background: #ffc107;
		color: black;
	}

	.status-approved {
		background: #28a745;
		color: white;
	}

	.status-rejected {
		background: #dc3545;
		color: white;
	}

	.signature-section {
		padding-top: 40px;
		margin-top: 20px;
		border-top: 1px solid #eee;
	}

	.signature-block {
		text-align: center;
	}

	.signature-line {
		border-bottom: 1px solid #000;
		margin: 50px auto 5px auto;
		width: 70%;
	}
</style>

<div class="report-container">
	<!-- Header -->
	<div class="header-section">
		<div>
			<img src="<?= base_url('/uploads/logo/' . $c_logo) ?>" width="120">
			<h3><?= $c_name ?></h3>
			<p><?= $c_address1 ?><br>
				<?= $c_city ?> <?= $c_state ?> - <?= $c_zipcode ?><br>
				Phone: <?= $c_number ?><br>
				Email: <?= $c_email ?></p>
		</div>

		<div>
			<div class="title">INDENT</div>
			<div><strong>Indent No:</strong> <?= $indent->indent_no ?></div>
			<div><strong>Date:</strong> <?= date('d-M-Y', strtotime($indent->created_datetime)) ?></div>
			<div><strong>Created By:</strong> <?= $created_by ?></div>
			<div><strong>Project ID:</strong> <?= $project_name ?></div>
			<div><strong>Location:</strong> <?= ucfirst($indent->location) ?></div>
			<div><strong>Site:</strong> <?= $indent->site ?></div>
			<?php /*if ($indent->status == 'approved') { ?>
				<div><strong>Approved By:</strong> <?= $status_changed_by_name ?></div>
				<div><strong>Approved Date:</strong> <?= date('d-M-Y', strtotime($indent->status_changed_date)) ?></div>
			<?php } else if ($indent->status == 'rejected') { ?>
				<div><strong>Rejected By:</strong> <?= $status_changed_by_name ?></div>
				<div><strong>Rejected Date:</strong> <?= date('d-M-Y', strtotime($indent->status_changed_date)) ?></div>
			<?php } */ ?>
			<br>
			<div><strong>Status:</strong>

				<?php if ($indent->status_verify == 'pending') { ?>
					<span class="status-box status-pending">Pending Verification</span>

				<?php } elseif ($indent->status_verify == 'approved' && $indent->status_middle == 'pending') { ?>
					<span class="status-box status-pending">Pending Level-1 Approval</span>

				<?php } elseif ($indent->status == 'approved') { ?>
					<span class="status-box status-approved">Approved L-2</span>

				<?php } elseif (
					$indent->status == 'rejected' ||
					$indent->status_verify == 'rejected' ||
					$indent->status_middle == 'rejected'
				) { ?>
					<span class="status-box status-rejected">Rejected</span>

				<?php } ?>
			</div>
			<?php if (!isset($is_pdf)) { ?>
			<?php if ($indent->status_verify == 'pending' && in_array('102', $role_resources_ids)) { ?>
				<button class="btn btn-success btn-xs"
					onclick="verifyIndent(<?= $indent->id ?>)">
					Verify
				</button>

				<button class="btn btn-danger btn-xs"
					onclick="rejectVerifyIndent(<?= $indent->id ?>)">
					Reject
				</button>
			<?php } ?>
			<?php if (
				$indent->status_verify == 'approved' &&
				$indent->status_middle == 'pending' && in_array('1001', $role_resources_ids)
			) { ?>
				<button class="btn btn-success btn-xs"
					onclick="middleApproveIndent(<?= $indent->id ?>)">
					Approve L-1
				</button>

				<button class="btn btn-danger btn-xs"
					onclick="middleRejectIndent(<?= $indent->id ?>)">
					Reject L-1
				</button>
			<?php } ?>

			<?php if (
				$indent->status_verify == 'approved' &&
				$indent->status_middle == 'approved' &&
				$indent->status == 'pending' && $user_id == 1
			) { ?>
				<button class="btn btn-success btn-xs"
					onclick="approveIndent(<?= $indent->id ?>)">
					Approve L-2
				</button>

				<button class="btn btn-danger btn-xs"
					onclick="rejectIndent(<?= $indent->id ?>)">
					Reject L-2
				</button>
			<?php } }?>



		</div>
	</div>

	<hr>

	<!-- ITEM TABLE -->
	<h4>Indent Items</h4>

	<table>
		<thead>
			<tr>
				<th>Sl</th>
				<th>Product</th>
				<th>Brand</th>
				<th>Category</th>
				<th>Item Type</th>
				<th>Description</th>
				<th>Qty</th>
				<th>UOM</th>
				<th>Remark</th>
			</tr>
		</thead>
		<tbody>
			<?php $i = 0;
			foreach ($items as $item) { ?>
				<tr>
					<td><?= ++$i ?></td>
					<td><?= $item->product_name ?></td>
					<td><?= $item->brand_name ?? '--' ?></td>
					<td><?= $item->category_name ?? '--' ?></td>
					<td><?= $item->item_type_name ?? '--' ?></td>
					<td><?= $item->desc ?></td>
					<td class="text-right"><?= $item->qty ?></td>
					<td><?= $item->uom ?></td>
					<td><?= $item->remark ?></td>
				</tr>
			<?php } ?>
		</tbody>
	</table>
	<div class="signature-section">
		<div class="row text-center">

			<!-- Requested By -->
			<div class="col-3">
				<div class="signature-line">
					<?php if (!empty($requested_signature)) { ?>
						<img src="<?= base_url('/uploads/document/signature/' . $requested_signature) ?>" style="max-width:70%">
					<?php } ?>
				</div>
				<strong>Requested By</strong>
				<p><?= $requested_by_name ?></p>
				<p>Date: <?= date('d-M-Y', strtotime($indent->created_datetime)) ?></p>
			</div>

			<!-- Verified By -->
			<div class="col-3">
				<div class="signature-line">
					<?php if (!empty($verified_signature)) { ?>
						<img src="<?= base_url('/uploads/document/signature/' . $verified_signature) ?>" style="max-width:70%">
					<?php } ?>
				</div>
				<strong>Verified By</strong>
				<p><?= $verified_by_name ?? '______________' ?></p>
				<p>Date:
					<?= !empty($indent->verify_date)
						? date('d-M-Y', strtotime($indent->verify_date))
						: '______________' ?>
				</p>
			</div>

			<!-- Level-1 Approved By -->
			<div class="col-3">
				<div class="signature-line">
					<?php if (!empty($level1_signature)) { ?>
						<img src="<?= base_url('/uploads/document/signature/' . $level1_signature) ?>" style="max-width:70%">
					<?php } ?>
				</div>
				<strong>Level-1 Approved By</strong>
				<p><?= $level1_by_name ?? '______________' ?></p>
				<p>Date:
					<?= !empty($indent->middle_changed_date)
						? date('d-M-Y', strtotime($indent->middle_changed_date))
						: '______________' ?>
				</p>
			</div>

			<!-- Final Approved By -->
			<div class="col-3">
				<div class="signature-line">
					<?php if (!empty($final_signature)) { ?>
						<img src="<?= base_url('/uploads/document/signature/' . $final_signature) ?>" style="max-width:70%">
					<?php } ?>
				</div>
				<strong>Final Approved By</strong>
				<p><?= $final_by_name ?? '______________' ?></p>
				<p>Date:
					<?= !empty($indent->status_changed_date)
						? date('d-M-Y', strtotime($indent->status_changed_date))
						: '______________' ?>
				</p>
			</div>

		</div>
	</div>


</div>
<?php if (!isset($is_pdf)) { ?>
<script>
	$('#toggleSidebar').hide();
	$('.sidebar').hide().removeClass('sidebar');

	function verifyIndent(id) {
		ajaxCall('verify_indent', id);
	}

	function rejectVerifyIndent(id) {
		ajaxCall('reject_verify_indent', id);
	}

	function middleApproveIndent(id) {
		ajaxCall('middle_approve_indent', id);
	}

	function middleRejectIndent(id) {
		ajaxCall('middle_reject_indent', id);
	}

	function ajaxCall(url, id) {
		$.post("<?= site_url('admin/product/') ?>" + url, {
			indent_id: id,
			is_ajax: 1
		}, function(res) {
			if (res.result) {
				toastr.success(res.result);
				setTimeout(() => location.reload(), 1500);
			} else {
				toastr.error(res.error || 'Action failed');
			}
		}, 'json');
	}


	function approveIndent(indentId) {
		$.ajax({
			url: "<?= site_url('admin/product/approve_indent') ?>",
			type: "POST",
			data: {
				indent_id: indentId,
				is_ajax: 1
			},
			success: function(response) {
				if (response.result) {
					toastr.success(response.result);
					setTimeout(() => {
						window.location.reload();
					}, 2000);
				} else if (response.error) {
					toastr.error(response.error);
				} else {
					toastr.error("Unknown error occurred.");
				}
			},
			error: function() {
				toastr.error("Server connection failed.");
			}
		});
	}

	function rejectIndent(indentId) {
		$.ajax({
			url: "<?= site_url('admin/product/reject_indent') ?>",
			type: "POST",
			data: {
				indent_id: indentId,
				is_ajax: 1
			},
			success: function(response) {
				if (response.result) {
					toastr.success(response.result);
					setTimeout(() => {
						window.location.reload();
					}, 2000);
				} else if (response.error) {
					toastr.error(response.error);
				} else {
					toastr.error("Unknown error occurred.");
				}
			},
			error: function() {
				toastr.error("Server connection failed.");
			}
		});
	}
</script>
<?php }?>
