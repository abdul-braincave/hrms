$(document).ready(function () {
	$("#Inventory").addClass("active");

	$(".nav-tabs-link").click(function () {
		var profile_id = $(this).data("constant");
		var profile_block = $(this).data("constant-block");

		// remove active from all menu items
		$(".list-group-item").removeClass("active");

		// hide all blocks
		$(".current-tab").hide();

		// activate clicked menu
		$(this).addClass("active");

		// show related block
		$("#" + profile_block).show();
	});

	var xin_table_category = $("#category_table").dataTable({
		bDestroy: true,
		bFilter: false,
		iDisplayLength: 10,
		bLengthChange: false,
		aLengthMenu: [
			[10, 30, 50, 100, -1],
			[10, 30, 50, 100, "All"],
		],
		ajax: {
			url: site_url + "/product/category_list",
			type: "GET",
		},
		fnDrawCallback: function () {
			$('[data-toggle="tooltip"]').tooltip();
		},
	});

	$("#category_form").submit(function (e) {
		e.preventDefault();

		var obj = $(this);

		$(".save").prop("disabled", true);
		$(".icon-spinner3").show();

		$.ajax({
			type: "POST",
			url: e.target.action,
			data: obj.serialize(),
			cache: false,
			dataType: "json",
			success: function (JSON) {

				if (JSON.error && JSON.error !== "") {

					toastr.error(JSON.error);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);

				} else {

					// reload Category table
					$("#category_table").DataTable().ajax.reload(function () {
						toastr.success(JSON.result);
					}, true);

					// update csrf
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);

					// reset only category form
					$("#category_form")[0].reset();
				}

				$(".icon-spinner3").hide();
				$(".save").prop("disabled", false);
			},
			error: function () {
				$(".icon-spinner3").hide();
				$(".save").prop("disabled", false);
				toastr.error("Server error. Please try again.");
			}
		});
	});

	var xin_table_brand = $("#brand_table").dataTable({
		bDestroy: true,
		bFilter: false,
		iDisplayLength: 10,
		bLengthChange: false,
		aLengthMenu: [
			[10, 30, 50, 100, -1],
			[10, 30, 50, 100, "All"],
		],
		ajax: {
			url: site_url + "/product/brand_list",
			type: "GET",
		},
		fnDrawCallback: function () {
			$('[data-toggle="tooltip"]').tooltip();
		},
	});

	$("#brand_form").submit(function (e) {
		e.preventDefault();

		var obj = $(this);

		$(".save").prop("disabled", true);
		$(".icon-spinner3").show();

		$.ajax({
			type: "POST",
			url: e.target.action,
			data: obj.serialize(),
			cache: false,
			dataType: "json",
			success: function (JSON) {

				if (JSON.error && JSON.error !== "") {

					toastr.error(JSON.error);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);

				} else {

					// reload Category table
					$("#brand_table").DataTable().ajax.reload(function () {
						toastr.success(JSON.result);
					}, true);

					// update csrf
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);

					// reset only category form
					$("#brand_form")[0].reset();
				}

				$(".icon-spinner3").hide();
				$(".save").prop("disabled", false);
			},
			error: function () {
				$(".icon-spinner3").hide();
				$(".save").prop("disabled", false);
				toastr.error("Server error. Please try again.");
			}
		});
	});

	var xin_table_item_type = $("#item_type_table").dataTable({
		bDestroy: true,
		bFilter: false,
		iDisplayLength: 10,
		bLengthChange: false,
		aLengthMenu: [
			[10, 30, 50, 100, -1],
			[10, 30, 50, 100, "All"],
		],
		ajax: {
			url: site_url + "/product/item_type_list",
			type: "GET",
		},
		fnDrawCallback: function () {
			$('[data-toggle="tooltip"]').tooltip();
		},
	});

	$("#item_type_form").submit(function (e) {
		e.preventDefault();

		var obj = $(this);

		$(".save").prop("disabled", true);
		$(".icon-spinner3").show();

		$.ajax({
			type: "POST",
			url: e.target.action,
			data: obj.serialize(),
			cache: false,
			dataType: "json",
			success: function (JSON) {

				if (JSON.error && JSON.error !== "") {

					toastr.error(JSON.error);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);

				} else {

					// reload Category table
					$("#item_type_table").DataTable().ajax.reload(function () {
						toastr.success(JSON.result);
					}, true);

					// update csrf
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);

					// reset only category form
					$("#item_type_form")[0].reset();
				}

				$(".icon-spinner3").hide();
				$(".save").prop("disabled", false);
			},
			error: function () {
				$(".icon-spinner3").hide();
				$(".save").prop("disabled", false);
				toastr.error("Server error. Please try again.");
			}
		});
	});

	$("#edit_setting_datail").on("show.bs.modal", function (event) {
		var button = $(event.relatedTarget);
		var fieldId = button.data("field_id");
		var fieldType = button.data("field_type"); // contract_type, category, brand, safety_type

		if (!fieldId || !fieldType) {
			toastr.error("Invalid edit request.");
			return;
		}

		$(".icon-spinner3").show();

		// Map edit types to backend params
		var paramsMap = {
			"category": { data: "ed_category", type: "ed_category" },
			"brand": { data: "ed_brand", type: "ed_brand" },
			"item_type": { data: "ed_item_type", type: "ed_item_type" }

		};

		if (!paramsMap[fieldType]) {
			toastr.error("Unknown edit type.");
			$(".icon-spinner3").hide();
			return;
		}

		var params = paramsMap[fieldType];

		$.ajax({
			url: site_url + "product/edit_constant",
			type: "GET",
			data: {
				jd: 1,
				field_id: fieldId,
				data: params.data,
				type: params.type
			},
			cache: false,
			success: function (response) {
				$(".icon-spinner3").hide();
				if (response) {
					$("#ajax_setting_info").html(response);
				} else {
					toastr.error("No data received from server.");
				}
			},
			error: function () {
				$(".icon-spinner3").hide();
				toastr.error("Failed to load edit form.");
			}
		});
	});

	$(document).on("click", ".delete", function () {
		$("input[name=_token]").val($(this).data("record-id"));
		$("input[name=token_type]").val($(this).data("token_type"));
		$("#delete_record").attr(
			"action",
			site_url +
			"product/delete_" +
			$(this).data("token_type") +
			"/" +
			$(this).data("record-id")
		) + "/";
	});

	$("body").on("submit", "#delete_record", function (e) {
		e.preventDefault();

		var obj = $(this);
		var action = obj.attr("name");
		var tokenType = $("#token_type").val(); // e.g. category, brand, contract_type

		if (!tokenType) {
			toastr.error("Invalid delete request.");
			return;
		}

		$(".icon-spinner3").show();

		$.ajax({
			url: e.target.action,
			type: "POST",
			data: obj.serialize() + "&type=delete_record&form=" + action,
			dataType: "json",
			success: function (JSON) {

				$(".icon-spinner3").hide();

				if (JSON.error && JSON.error !== "") {
					toastr.error(JSON.error);
				} else {
					// Reload datatable safely
					if ($.fn.DataTable.isDataTable("#" + tokenType + "_table")) {
						$("#" + tokenType + "_table")
							.DataTable()
							.ajax.reload(function () {
								toastr.success(JSON.result);
							}, true);
					} else {
						toastr.success(JSON.result);
					}
				}

				// Update CSRF
				if (JSON.csrf_hash) {
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				}

				// Close modal
				$(".delete-modal").find('[data-dismiss="modal"]').first().click();
			},
			error: function (xhr, status, error) {
				$(".icon-spinner3").hide();
				console.error("Delete Error:", error);
				toastr.error("Server error. Please try again.");
			}
		});
	});
});

