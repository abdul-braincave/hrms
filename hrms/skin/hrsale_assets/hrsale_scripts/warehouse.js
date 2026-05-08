$(document).ready(function () {
	function getUrlSegment(position) {
		var path = window.location.pathname.split('/').filter(Boolean);
		return path[position] ?? null;
	}

	var xin_table = $('#w_product').dataTable({
		"bDestroy": true,
		"ajax": {
			url: base_url + '/list/' + getUrlSegment(4),
			type: 'GET'
		},
	});

	$("#Inventory").addClass('active');
	$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
	$('[data-plugin="select_hrm"]').select2({ width: '100%' });

	var xin_table = $('#xin_table').dataTable({
		"bDestroy": true,
		"ajax": {
			url: base_url + '/warehouselist/',
			type: 'GET'
		},
		"fnDrawCallback": function (settings) {
			$('[data-toggle="tooltip"]').tooltip();
		}
	});
	$("#xin-form").submit(function (e) {
		e.preventDefault();
		var obj = $(this),
			action = obj.attr('name');
		$('.save').prop('disabled', true);
		$('.icon-spinner3').show();
		$.ajax({
			type: "POST",
			url: base_url + "/add_warehouse",
			data: obj.serialize() + "&is_ajax=1&add_type=warehouse&form=" + action,
			cache: false,
			success: function (JSON) {
				if (JSON.error != '') {
					toastr.error(JSON.error);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					$('.save').prop('disabled', false);
					$('.icon-spinner3').hide();
				} else {
					xin_table.api().ajax.reload(function () {
						toastr.success(JSON.result);
					}, true);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					$('.add-form').removeClass('in');
					$('.select2-selection__rendered').html('--Select--');
					$('.icon-spinner3').hide();
					$('#supplier_address').hide();
					$('#xin-form')[0].reset(); // To reset form fields
					$('.save').prop('disabled', false);
				}
			}
		});
	});

	$('.edit-modal-data').on('show.bs.modal', function (event) {
		var button = $(event.relatedTarget);
		var w_id = button.data('w_id');
		var modal = $(this);
		if (w_id != undefined) {
			$.ajax({
				url: base_url + "/read/",
				type: "GET",
				data: 'jd=1&is_ajax=1&edit_type=warehouse&mode=modal&data=warehouse&w_id=' + w_id,
				success: function (response) {
					if (response) {
						$("#ajax_modal").html(response);
					}
				}
			});
		}
	});

	$(document).on("click", ".delete", function () {
		$('input[name=_token]').val($(this).data('record-id'));
		$('#delete_record').attr('action', base_url + '/delete/' + $(this).data('record-id'));
	});

	/* Delete data */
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
					xin_table.api().ajax.reload(function () {
						toastr.success(JSON.result);
					}, true);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				}
			}
		});
	});
});

