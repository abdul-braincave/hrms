$(document).ready(function () {
	$('#Procurement').addClass('active');

	var pathArray = window.location.pathname.split('/').filter(Boolean);
	var rfqId = pathArray[pathArray.length - 1];

	var xin_table = $('#xin_table').dataTable({
		"bDestroy": true,
		language: {
			emptyTable: "No RFQ added yet"
		},
		"ajax": {
			url: base_url + "/rfq_reference_list/" + rfqId,
			type: 'GET'
		},
	});

	/* Add data */
	$("#xin-form").on('submit', function (e) {
		e.preventDefault();

		var obj = $(this);
		var action = obj.attr('name');

		var formData = new FormData(this);

		// collect only checked products
		let productCount = 0;

		// $('#rfqModal tbody tr').each(function (index) {
		// 	if (!$(this).find('.rfq-item-checkbox').is(':checked')) {
		// 		$(this).find('input').prop('disabled', true);
		// 	} else {
		// 		productCount++;
		// 	}
		// });
		$('#rfqModal tbody tr').each(function () {
			if (!$(this).find('.rfq-item-checkbox').is(':checked')) {
				$(this).find('input, textarea').val('');
			}
		});

		if (productCount === 0) {
			toastr.error('Select at least one product');
			return;
		}

		formData.append('is_ajax', 1);
		formData.append('add_type', 'rfq_reference');
		formData.append('form', action);

		$.ajax({
			type: "POST",
			url: base_url + "/add_rfq_reference",
			data: formData,
			processData: false,
			contentType: false,
			cache: false,
			success: function (JSON) {

				// re-enable disabled inputs
				$('#rfqModal tbody input').prop('disabled', false);

				if (JSON.error !== '') {
					toastr.error(JSON.error);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				} else {
					xin_table.api().ajax.reload(function () {
						toastr.success(JSON.result);
					}, true);
					$('#rfqModal').modal('hide');
					$('#xin-form')[0].reset();
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				}
			}
		});
	});

	/* Edit data */
	$(document).on('click', '.edit-rfq', function () {

		var rfq_id = $(this).data('rfq-id');

		$.ajax({
			type: "GET",
			url: base_url + "/get_rfq_reference/" + rfq_id,
			dataType: "json",
			success: function (res) {

				if (res.error) {
					toastr.error(res.error);
					return;
				}

				// ===== HEADER =====
				$('#rfq_vendor').val(res.header.supplier_id).trigger('change');
				$('#rfq_purpose').val(res.header.purpose);
				$('#rfq_site_address').val(res.header.site_address);

				// ===== PRODUCTS =====
				$('#rfqModal tbody tr').each(function (i) {

					let pid = $(this).find('.rfq_product_id').val();
					let found = res.products.find(p => p.product_id == pid);

					if (found) {
						$(this).find('.rfq_desc').val(found.description);
						$(this).find('.rfq_qty').val(found.qty);
						$(this).find('.rfq_uom').val(found.uom);
						$(this).find('.rfq_brand').val(found.brand);
						$(this).find('.rfq_remark').val(found.remark);
						$(this).find('.rfq_price').val(found.price);
						$(this).find('.rfq-item-checkbox').prop('checked', true);
					} else {
						$(this).find('.rfq-item-checkbox').prop('checked', false);
					}
				});

				// store rfq id for update
				$('#xin-form').append('<input type="hidden" name="rfq_id" value="' + rfq_id + '">');

				$('#rfqModal').modal('show');
			}
		});
	});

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

	$("#pr-overview-form").on("submit", function (e) {
		e.preventDefault();

		let formData = new FormData(this);
		formData.append("is_ajax", 1);
		formData.append("edit_type", "edit_pr_overview");

		$.ajax({
			type: "POST",
			url: base_url + "/update",
			data: formData,
			processData: false,
			contentType: false,
			success: function (JSON) {
				if (JSON.error !== "") {
					toastr.error(JSON.error);
				} else {
					toastr.success(JSON.result);
				}
				$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
			}
		});
	});

	$("#pr-products-form").on("submit", function (e) {
		e.preventDefault();

		let formData = new FormData(this);
		formData.append("is_ajax", 1);
		formData.append("edit_type", "edit_pr_products");

		// Validate at least one product
		if ($("#pr-items-table tr").length === 0) {
			toastr.error("Add at least one product");
			return;
		}

		$.ajax({
			type: "POST",
			url: base_url + "/update",
			data: formData,
			processData: false,
			contentType: false,
			success: function (JSON) {
				if (JSON.error !== "") {
					toastr.error(JSON.error);
				} else {
					toastr.success(JSON.result);
				}
				$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
			}
		});
	});
	
	$('#rfqModal').on('hidden.bs.modal', function () {
		$(this).find('form')[0].reset();
		$(this).find('input[name="rfq_id"]').remove();
		$(this).find('.rfq-item-checkbox').prop('checked', true);
	});

	$(document).on('submit', '#rfq-form', function (e) {
		e.preventDefault();

		let form = $(this);
		let btn = form.find('button[type="submit"]');

		btn.prop('disabled', true).text('Saving...');

		$.ajax({
			url: form.attr('action'),
			type: "POST",
			data: form.serialize(),
			dataType: "json",
			success: function (res) {

				btn.prop('disabled', false).text('Save RFQ');

				if (res.error) {
					toastr.error(res.error);
					return;
				}

				$('#rfqModal').modal('hide');

				xin_table.api().ajax.reload(function () {
					toastr.success(res.result);
				}, true);

			},
			error: function () {
				btn.prop('disabled', false).text('Save RFQ');
				toastr.error("Something went wrong. Please try again.");
			}
		});
	});
});

$(document).on("click", ".delete", function () {
	$('input[name=_token]').val($(this).data('record-id'));
	$('#delete_record').attr('action', base_url + '/delete_rfq_reference/' + $(this).data('record-id'));
});


