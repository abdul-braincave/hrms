$(document).ready(function () {
	$("#Inventory").addClass("active");
	var xin_table = $('#xin_table').dataTable({
		"bDestroy": true,
		"ajax": {
			url: base_url + "/purchase_indent_list/",
			type: 'GET'
		},
	});

	$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
	$('[data-plugin="select_hrm"]').select2({ width: '100%' });

	// Delete record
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

	// Edit record
	$('.edit-modal-data').on('show.bs.modal', function (event) {
		var button = $(event.relatedTarget);
		var purchase_requistion_id = button.data('purchase_requistion_id');
		var modal = $(this);
		if (purchase_requistion_id != undefined) {
			$.ajax({
				url: base_url + "/read/",
				type: "GET",
				data: 'jd=1&is_ajax=1&edit_type=purchase_requistion&mode=modal&data=purchase_requistion&purchase_requistion_id=' + purchase_requistion_id,
				success: function (response) {
					if (response) {
						$("#ajax_modal").html(response);
					}
				}
			});
		}
	});

	// Add Record
	$("#xin-form").submit(function (e) {
		e.preventDefault();

		let formMode = $("#form_mode").val();
		let submitURL =
			formMode === "edit"
				? base_url + "/update_purchase_indent"
				: base_url + "/add_purchase_indent";

		$.ajax({
			type: "POST",
			url: submitURL,
			cache: false,
			data: $(this).serialize() + "&is_ajax=1&add_type=purchase_indent&form=",
			success: function (JSON) {
				if (JSON.error != '') {
					toastr.error(JSON.error);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					return;
				}

				xin_table.api().ajax.reload();
				toastr.success(JSON.result);

				// Reset for new entry
				$("#form_mode").val("add");
				$("#indent_edit_id").val("");
				$('#xin-form')[0].reset();

				$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				// location.reload();
			}
		});
	});


	$(document).on("click", ".delete", function () {
		$('input[name=_token]').val($(this).data('record-id'));
		$('#delete_record').attr('action', base_url + '/delete_indent/' + $(this).data('record-id'));
	});

	$('.date').datepicker({
		changeMonth: true,
		changeYear: true,
		format: 'dd-mm-yyyy',
		yearRange: '1940:' + new Date().getFullYear()
	});

	$('#add_form_btn').click(function () {
		$('#xin-form')[0].reset();
		$("#form_mode").val("add");
		$("#indent_edit_id").val("");
	});
});
