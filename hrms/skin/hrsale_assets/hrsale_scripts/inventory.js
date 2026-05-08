$(document).ready(function () {
	$("#Inventory").addClass('active');

	$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
	$('[data-plugin="select_hrm"]').select2({ width: '100%' });

	var xin_table = $('#xin_table').dataTable({
		bDestroy: true,
		ajax: {
			url: base_url + '/list/',
			type: 'GET'
		},
		fnDrawCallback: function (settings) {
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
			url: base_url + "/shift_inventory",
			data: obj.serialize() + "&is_ajax=1&add_type=inventory&form=" + action,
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

	$("#filter_form").submit(function (e) {
		e.preventDefault();

		let params = {
			product_id: $("#filter_product").val(),
			warehouse_id: $("#filter_warehouse").val(),
			project_id: $("#project_id").val(),
		};

		let query = $.param(params);

		let xin_table = $("#xin_table").DataTable();
		xin_table.ajax.url(site_url + "inventory/list?" + query).load();

		toastr.success("Filter applied successfully");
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
});


$(document).ready(function () {

	// var xin_table = $('#xin_table').DataTable({
	// 	ajax: {
	// 		url: site_url + 'inventory/list',
	// 		type: 'GET'
	// 	}
	// });

	$('#shiftForm').submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: site_url + 'inventory/shift_inventory',
			type: 'POST',
			data: $(this).serialize(),
			success: function (JSON) {
				if (JSON.error) {
					toastr.error(JSON.error);
				} else {
					toastr.success(JSON.result);
					$('#shiftModal').modal('hide');
					$('#shiftForm')[0].reset();
					xin_table.ajax.reload(null, false);
				}

				if (JSON.csrf_hash) {
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				}
			}
		});
	});

});
