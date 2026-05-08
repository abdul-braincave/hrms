$(document).ready(function () {
	$('#Procurement').addClass('active');

	var xin_table = $('#xin_table').dataTable({
		"bDestroy": true,
		"ajax": {
			url: base_url + "/purchase_order_list/",
			type: 'GET'
		},
	});

	$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
	$('[data-plugin="select_hrm"]').select2({ width: '100%' });

	/* Delete data */
	$("#delete_record").submit(function (e) {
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

	// edit
	$('.edit-modal-data').on('show.bs.modal', function (event) {
		var button = $(event.relatedTarget);
		var purchase_order_id = button.data('purchase_order_id');
		var modal = $(this);
		if (purchase_order_id != undefined) {
			$.ajax({
				url: base_url + "/read_order/",
				type: "GET",
				data: 'jd=1&is_ajax=1&edit_type=purchase_order&mode=modal&data=purchase_order&purchase_order_id=' + purchase_order_id,
				success: function (response) {
					if (response) {
						$("#ajax_modal").html(response);
					}
				}
			});
		}
	});

	// view
	$('.view-modal-data').on('show.bs.modal', function (event) {
		var button = $(event.relatedTarget);
		var purchase_order_id = button.data('purchase_order_id');
		var modal = $(this);
		if (purchase_order_id != undefined) {
			$.ajax({
				url: base_url + "/add_payable/",
				type: "GET",
				data: 'jd=1&is_ajax=1&mode=modal&data=add_payable&purchase_order_id=' + purchase_order_id,
				success: function (response) {
					if (response) {
						$("#ajax_modal_view").html(response);
					}
				}
			});
		}
	});

	/* Add data */
	$("#xin-form").submit(function (e) {
		e.preventDefault();
		var obj = $(this),
			action = obj.attr('name');
		$('.save').prop('disabled', true);
		$('.icon-spinner3').show();
		$.ajax({
			type: "POST",
			url: base_url + "/p_order_add",
			data: obj.serialize() + "&is_ajax=1&add_type=purchase_order&form=" + action,
			cache: false,
			success: function (JSON) {
				if (JSON.error != '') {
					toastr.error(JSON.error);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					$('.save').prop('disabled', false);
					$('.icon-spinner3').hide();
				} else {
					// var xin_table2 = $('#xin_table').dataTable({
					// 	"bDestroy": true,
					// 	"ajax": {
					// 		url: base_url + "/purchase_order_list/",
					// 		type: 'GET'
					// 	},
					// });

					xin_table.api().ajax.reload(function () {
						toastr.success(JSON.result);
					}, true);

					$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
					$('[data-plugin="select_hrm"]').select2({ width: '100%' });

					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					$('.add-form').removeClass('in');
					$('.select2-selection__rendered').html('--Select--');
					$('.icon-spinner3').hide();
					$('#xin-form')[0].reset();
					$('.save').prop('disabled', false);
				}
			}
		});
	});
});
$(document).on("click", ".delete", function () {
	$('input[name=_token]').val($(this).data('record-id'));
	$('#delete_record').attr('action', base_url + '/delete_order/' + $(this).data('record-id'));
});

$('.date').datepicker({
	changeMonth: true,
	changeYear: true,
	format: 'dd-mm-yyyy',
	yearRange: '1940:' + new Date().getFullYear()
});
