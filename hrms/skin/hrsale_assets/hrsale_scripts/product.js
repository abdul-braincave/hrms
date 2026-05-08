$(document).ready(function () {
	$("#Inventory").addClass("active");

	var xin_table = $("#xin_table").dataTable({
		bDestroy: true,
		ajax: {
			url: base_url + "/product_list/",
			type: "GET",
		},
		fnDrawCallback: function (settings) {
			$('[data-toggle="tooltip"]').tooltip();
		},
	});

	$('[data-plugin="select_hrm"]').select2($(this).attr("data-options"));
	$('[data-plugin="select_hrm"]').select2({ width: "100%" });

	$("#xin-form").submit(function (e) {
		e.preventDefault();
		var obj = $(this),
			action = obj.attr("name");
		var abc = new FormData(this);
		abc.append("is_ajax", 1);
		abc.append("add_type", "product");
		abc.append("form", action);
		$(".save").prop("disabled", true);
		$(".icon-spinner3").show();
		$.ajax({
			type: "POST",
			url: base_url + "/add_product",
			data: abc,
			contentType: false,
			cache: false,
			processData: false,
			success: function (JSON) {
				if (JSON.error != "") {
					toastr.error(JSON.error);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					$(".save").prop("disabled", false);
					$(".icon-spinner3").hide();
				} else {
					xin_table.api().ajax.reload(function () {
						toastr.success(JSON.result);
					}, true);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					$(".add-form").removeClass("in");
					$(".select2-selection__rendered").html("--Select--");
					$(".icon-spinner3").hide();
					$("#supplier_address").hide();
					$("#xin-form")[0].reset(); // To reset form fields
					$(".save").prop("disabled", false);
				}
			},
		});
	});

	$("#filter_form").submit(function (e) {
		e.preventDefault();

		let params = {
			company_id: $("#filter_company").val(),
			category: $("#filter_category").val(),
			brand: $("#filter_brand").val(),
			item_type: $("#filter_item_type").val()
		};

		let query = $.param(params);

		let xin_table = $("#xin_table").DataTable();
		xin_table.ajax.url(site_url + "product/product_list?" + query).load();

		toastr.success("Filter applied successfully");
	});


	$(".edit-modal-data").on("show.bs.modal", function (event) {
		var button = $(event.relatedTarget);
		var product_id = button.data("product_id");
		var modal = $(this);
		if (product_id != undefined) {
			$.ajax({
				url: base_url + "/read/",
				type: "GET",
				data:
					"jd=1&is_ajax=1&edit_type=product&mode=modal&data=product&product_id=" +
					product_id,
				success: function (response) {
					if (response) {
						$("#ajax_modal").html(response);
					}
				},
			});
		}
	});

	$(".view-modal-data").on("show.bs.modal", function (event) {
		// console.log(1);
		// alert("ggg")
		var button = $(event.relatedTarget);
		var product_id = button.data("product_id");
		var modal = $(this);
		if (product_id != undefined) {
			$.ajax({
				url: base_url + "/product_suppliers/",
				type: "GET",
				data:
					"jd=1&is_ajax=1&edit_type=product&mode=modal&data=product&product_id=" +
					product_id,
				success: function (response) {
					if (response) {
						$("#ajax_modal_view").html(response);
					}
				},
			});
		}
	});

	$(document).on("click", ".delete", function () {
		$("input[name=_token]").val($(this).data("record-id"));
		$("#delete_record").attr(
			"action",
			base_url + "/delete/" + $(this).data("record-id")
		);
	});

	$("#delete_record").submit(function (e) {
		/*Form Submit*/
		e.preventDefault();
		var obj = $(this),
			action = obj.attr("name");
		$.ajax({
			type: "POST",
			url: e.target.action,
			data: obj.serialize() + "&is_ajax=2&form=" + action,
			cache: false,
			success: function (JSON) {
				if (JSON.error != "") {
					toastr.error(JSON.error);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				} else {
					$(".delete-modal").modal("toggle");
					xin_table.api().ajax.reload(function () {
						toastr.success(JSON.result);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					}, true);
				}
			},
		});
	});

	// Click button → open file dialog
	$('#btnImportExcel').on('click', function () {
		$('#excel_file').val('').trigger('click');
	});

	// On file select → auto submit via AJAX
	$('#excel_file').on('change', function () {

		if (!this.files.length) return;

		let formData = new FormData();
		formData.append('excel_file', this.files[0]);
		formData.append('is_ajax', 1);

		$('#excelLoader').show();
		$('#btnImportExcel').prop('disabled', true);

		$.ajax({
			url: base_url + "/importProductExcel",
			type: "POST",
			data: formData,
			contentType: false,
			processData: false,
			success: function (JSON) {

				$('#excelLoader').hide();
				$('#btnImportExcel').prop('disabled', false);

				if (JSON.error) {
					toastr.error(JSON.error);
				} else {
					toastr.success(JSON.result);

					// Reload DataTable if exists
					if ($.fn.DataTable.isDataTable('#xin_table')) {
						$('#xin_table').DataTable().ajax.reload(null, false);
					}
				}

				// Update CSRF token if you use it
				if (JSON.csrf_hash) {
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				}
			},
			error: function () {
				$('#excelLoader').hide();
				$('#btnImportExcel').prop('disabled', false);
				toastr.error('Something went wrong while importing Excel');
			}
		});
	});

});

