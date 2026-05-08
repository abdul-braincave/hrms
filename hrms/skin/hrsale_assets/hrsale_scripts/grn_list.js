$(document).ready(function () {
	// $('.select2').select2();
	$('#po_id').on('change', function () {
		let po_id = $(this).val();
		if (!po_id) return;

		$.ajax({
			url: base_url + '/get_po_items',
			type: 'POST',
			data: {
				po_id: po_id
			},
			success: function (res) {
				let data = JSON.parse(res);
				let html = '';
				let i = 1;

				data.forEach(item => {
					html += `
							<tr>
								<td>${i++}</td>
								<td>
									${item.product_name}
									<input type="hidden" name="product_id[]" value="${item.product_id}">
								</td>
								<td>${item.qty}<input type="hidden" name="ordered_qty[]" value="${item.qty}"></td>
								<td><input class="form-control received_qty" name="received_qty[]" required></td>
								<td><input class="form-control accepted_qty" name="accepted_qty[]" required></td>
								<td><input class="form-control rejected_qty" name="rejected_qty[]" value="0"></td>
								<td><input class="form-control" name="remark[]"></td>
							</tr>
						`;
				});
				$('#grn_items').html(html);
				$('#add_form').collapse('show');
			}
		});
	});
	var grnTable = $('#grn_table').DataTable({
		bDestroy: true,
		ajax: {
			url: base_url + '/grn_list',
			type: 'GET'
		},
	});
	$('.addFormTable').DataTable({
		bDestroy: true,
		searching: false,
		paging: false,
		info: false,
		ordering: false
	});
	$(document).on('change', '.received_qty', function () {
		let received = parseInt($(this).val());
		let row = $(this).closest('tr');
		let ordered = parseInt(row.find('td:nth-child(3)').text());

		if (received > ordered) {
			toastr.error('Received quantity cannot be more than ordered quantity.');
			$(this).val(ordered);
		}
	});
	$(document).on('change', '.accepted_qty', function () {
		let accepted = parseInt($(this).val());
		let row = $(this).closest('tr');
		let received = parseInt(row.find('.received_qty').val());

		if (accepted > received) {
			toastr.error('Accepted quantity cannot be more than received quantity.');
			$(this).val(received);
			row.find('.rejected_qty').val(received - accepted);
		}
	});
	$(document).on('change', '.rejected_qty', function () {
		let rejected = parseInt($(this).val());
		let row = $(this).closest('tr');
		let received = parseInt(row.find('.received_qty').val());

		if (rejected > received) {
			toastr.error('Rejected quantity cannot be more than received quantity.');
			$(this).val(received);
			row.find('.accepted_qty').val(0);
		} else {
			row.find('.accepted_qty').val(received - rejected);
		}
	});
	$('#add_grn').submit(function (e) {
		e.preventDefault();

		if (!$('#po_id').val()) {
			toastr.error('Please select Purchase Order.');
			return;
		}
		if (!$('#received_date').val()) {
			toastr.error('Please select Received Date.');
			return;
		}
		if (!$('#warehouse_id').val()) {
			toastr.error('Please select Warehouse.');
			return;
		}
		var obj = $(this),
			action = obj.attr('name');
		$('.save').prop('disabled', true);
		$('.icon-spinner3').show();
		$.ajax({
			url: base_url + '/grn_add',
			type: 'POST',
			// data: $(this).serialize(),
			data: obj.serialize() + "&is_ajax=1&add_type=add_grn&form=" + action,
			dataType: 'json',
			cache: false,
			success: function (data) {

				console.log('GRN RESPONSE OBJECT:', data);

				if (data.error) {
					toastr.error(data.error);
					$('.save').prop('disabled', false);
					$('.icon-spinner3').hide();
				} else {
					grnTable.ajax.reload(function () {
						toastr.success(data.result);
					}, true);

					$('#add_grn')[0].reset();
					$('#grn_items').html('');
					$('.icon-spinner3').hide();
					$('.save').prop('disabled', false);
					$('.select2-selection__rendered').html('--Select--');
				}
			},
			error: function (xhr, status, error) {
				console.error('AJAX ERROR:', xhr.responseText);
				console.error('STATUS:', status);
				console.error('ERROR:', error);
				toastr.error('GRN save failed. Check console.');
			}
		});
	});
	$(document).on("click", ".delete", function () {
		$('input[name=_token]').val($(this).data('record-id'));
		$('#delete_record').attr('action', base_url + '/grn_delete/' + $(this).data('record-id'));
	});
	$("#delete_record").submit(function (e) {
		/*Form Submit*/
		e.preventDefault();
		var obj = $(this),
			action = obj.attr('name');
		$.ajax({
			type: "POST",
			url: e.target.action,
			data: obj.serialize() + "&is_ajax=2&form=" + action,
			cache: false,
			success: function (JSON) {
				if (JSON.error != '') {
					toastr.error(JSON.error);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				} else {
					$('.delete-modal').modal('toggle');
					grnTable.ajax.reload(function () {
						toastr.success(JSON.result);
					}, true);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				}
			}
		});
	});
	$('.edit-modal-data').on('show.bs.modal', function (event) {
		var button = $(event.relatedTarget);
		var grn_id = button.data('grn_id');
		var modal = $(this);
		if (grn_id != undefined) {
			$.ajax({
				url: base_url + "/read_grn/",
				type: "GET",
				data: 'jd=1&is_ajax=1&edit_type=edit_grn&mode=modal&data=edit_grn&grn_id=' + grn_id,
				success: function (response) {
					if (response) {
						$("#ajax_modal").html(response);
					}
				}
			});
		}
	});
	$('[data-plugin="select_hrm"]').select2($(this).attr("data-options"));
	$('[data-plugin="select_hrm"]').select2({
		width: "100%"
	});
});
