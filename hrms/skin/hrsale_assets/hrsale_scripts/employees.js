$(document).ready(function () {
	var xin_table = $("#xin_table").DataTable({
		bDestroy: true,
		ajax: {
			url: base_url + "/employees_list/",
			type: "GET",
		},
		lengthMenu: [
			[10, 25, 50, 100, -1],
			[10, 25, 50, 100, "All"]
		],
		pageLength: 10,
		dom: 'lfrtip',
		fnDrawCallback: function (settings) {
			$('[data-toggle="tooltip"]').tooltip();
		}
	});
	$("#xin-form").validate({
		rules: {
			employee_id: {
				required: true,
				remote: {
					url: base_url + "/formCheckUnique",
					type: "post",
					data: {
						field: "employee_id",
						value: function () {
							return $("#employee_id").val();
						},
						table: "xin_employees",
					},
				},
			},
			first_name: {
				required: true,
				minlength: 3,
			},
			contact_no: {
				// required: true,
				digits: true,
				minlength: 10,
				maxlength: 13,
				remote: {
					url: base_url + "/formCheckUnique",
					type: "post",
					data: {
						field: "contact_no",
						value: function () {
							return $("#contact_no").val();
						},
						table: "xin_employees",
					},
				},
			},
			email: {
				// required: true,
				email: true,
				remote: {
					url: base_url + "/formCheckUnique",
					type: "post",
					data: {
						field: "email",
						value: function () {
							return $("#email").val();
						},
						table: "xin_employees",
					},
				},
			},
			gender: {
				required: true,
			},
			uaz: {
				// required: true,
				minlength: 12,
				maxlength: 12,
				digits: true,
				remote: {
					url: base_url + "/formCheckUnique",
					type: "post",
					data: {
						field: "uaz",
						value: function () {
							return $("#uaz").val();
						},
						table: "xin_employees",
					},
				},
			},
			esip: {
				// required: true,
				minlength: 10,
				maxlength: 10,
				digits: true,
				remote: {
					url: base_url + "/formCheckUnique",
					type: "post",
					data: {
						field: "esip",
						value: function () {
							return $("#esip").val();
						},
						table: "xin_employees",
					},
				},
			},
			username: {
				required: true,
				minlength: 3,
				remote: {
					url: base_url + "/formCheckUnique",
					type: "post",
					data: {
						field: "username",
						value: function () {
							return $("#username").val();
						},
						table: "xin_employees",
					},
				},
			},
			work_email: {
				// required: true,
				minlength: 3,
				remote: {
					url: base_url + "/formCheckUnique",
					type: "post",
					data: {
						field: "email",
						table: "users",
						value: function () {
							return $("#work_email").val();
						},
					},
				},
			},
			password: {
				required: true,
				minlength: 6,
			},
			confirm_password: {
				required: true,
				equalTo: "#password",
			},
			date_of_joining: {
				required: true,
			},
			company_id: {
				required: true,
			},
			department_id: {
				required: true,
			},
			designation_id: {
				required: true,
			},
			location_id: {
				required: true,
			},
			role_id: {
				required: true,
			},
			uidia: {
				required: true,
				digits: true,
				minlength: 12,
				maxlength: 12,
				remote: {
					url: base_url + "/formCheckUnique",
					type: "post",
					data: {
						field: "uidia",
						table: "xin_employees",
						value: function () {
							return $("#uidia").val();
						},
					},
				},
			},
			pan: {
				minlength: 10,
				maxlength: 10,
				remote: {
					url: base_url + "/formCheckUnique",
					type: "post",
					data: {
						field: "pan",
						table: "xin_employees",
						value: function () {
							return $("#pan").val();
						},
					},
				},
			},
			// mark_of_identification: {
			// 	required: true,
			// }
			// bank_name: {
			// 	required: true,
			// },
			// ac_number: {
			// 	required: true,
			// },
			// ifsc: {
			// 	required: true,
			// },
		},

		messages: {
			employee_id: {
				required: "Please enter employee ID",
				remote: "This Employee ID already exists",
			},
			first_name: {
				required: "Please enter Full Name",
				minlength: "Min. Length 3 Char.",
			},
			contact_no: {
				required: "Please enter mobile number",
				digits: "Only numbers allowed",
				minlength: "Must be 10 digits",
				maxlength: "Must be 13 digits",
				remote: "This mobile number already exists",
			},
			email: {
				// required: "Please enter email",
				email: "Enter valid email",
				remote: "This email already exists",
			},
			gender: {
				required: "Please Choose Gender ",
			},
			uaz: {
				// required: "Please enter UAN",
				minlength: "Must be 12 digits",
				maxlength: "Must be 12 digits",
				digits: "Only numbers allowed",
				remote: "This UAN already exists",
			},
			// esip: {
			// 	// required: "Please enter ESIC",
			// 	minlength: "Must be 12 Char.",
			// 	maxlength: "Must be 12 Char.",
			// 	digits: "Only numbers allowed",
			// 	remote: "This ESIC already exists",
			// },
			username: {
				// required: "Please enter Username",
				minlength: "Must be 3 Char.",
				remote: "This Username already exists",
			},
			work_email: {
				// required: "Please enter Work Email.",
				minlength: "Must be 3 Char.",
				remote: "This Work Email already exists",
			},
			password: {
				required: "Please enter password",
				minlength: "Password must be at least 6 characters",
			},
			confirm_password: {
				required: "Please confirm your password",
				equalTo: "Passwords do not match",
			},
			date_of_joining: {
				required: "Please select date of joining",
			},
			company_id: {
				required: "Please select company",
			},
			department_id: {
				required: "Please select department",
			},
			designation_id: {
				required: "Please select designation",
			},
			location_id: {
				required: "Please select location",
			},
			role_id: {
				required: "Please select role",
			},
			uidia: {
				required: "Please enter UIDIA",
				digits: "Only numbers allowed",
				minlength: "Must be 12 digits",
				maxlength: "Must be 12 digits",
				remote: "This UIDIA already exists",
			},
			pan: {
				minlength: "Must be 10 Char.",
				maxlength: "Must be 10 Char.",
				remote: "This PAN already exists",
			},
			// bank_name: {
			// 	required: "Please enter Bank Name",
			// },
			// ac_number: {
			// 	required: "Please enter A/C Number",
			// },
			// ifsc: {
			// 	required: "Please enter IFSC",
			// },
			// mark_of_identification: {
			// 	required: "Please enter Mark of Identification",
			// }
		},
		errorElement: "span",
		errorPlacement: function (error, element) {
			error.addClass("invalid-feedback");
			element.closest(".form-group").append(error);
		},
		highlight: function (element) {
			$(element).addClass("is-invalid");
		},
		unhighlight: function (element) {
			$(element).removeClass("is-invalid");
		},
		submitHandler: function (form) {
			var fd = new FormData(form);

			fd.append("is_ajax", 1);
			fd.append("add_type", "employee");
			fd.append("form", $(form).attr("name"));

			$(".icon-spinner3").show();
			$(".save").prop("disabled", true);

			$.ajax({
				url: form.action,
				type: "POST",
				data: fd,
				contentType: false,
				cache: false,
				processData: false,

				success: function (JSON) {
					if (JSON.error != "") {
						toastr.error(JSON.error);
						$(".icon-spinner3").hide();
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$(".save").prop("disabled", false);
					} else {
						// xin_table.api().ajax.reload(function () {
						// 	toastr.success(JSON.result);
						// 	$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						// }, true);
						xin_table.ajax.reload(function () {
							toastr.success(JSON.result);
						}, true);

						$(".icon-spinner3").hide();
						$("#xin-form")[0].reset();
						$(".save").prop("disabled", false);
						// $(".add-form").removeClass("in");
						// $(".select2-selection__rendered").html("--Select--");
					}
				},

				error: function (e) {
					toastr.error("Something went wrong");
					$(".icon-spinner3").hide();
					$(".save").prop("disabled", false);
				},
			});

			return false;
		},
	});

	$("#HRMS").addClass("active");

	var xin_my_team_table = $("#xin_my_team_table").DataTable({
		bDestroy: true,
		ajax: {
			url: base_url + "/myteam_employees_list/",
			type: "GET",
		},
		fnDrawCallback: function (settings) {
			$('[data-toggle="tooltip"]').tooltip();
		},
	});

	$('[data-plugin="select_hrm"]').select2($(this).attr("data-options"));
	$('[data-plugin="select_hrm"]').select2({ width: "100%" });

	// Date
	$(".date_of_birth").datepicker({
		changeMonth: true,
		changeYear: true,
		format: "dd-mm-yyyy",
		yearRange: "1940:" + new Date().getFullYear(),
	});
	// Date
	$(".date_of_joining").datepicker({
		changeMonth: true,
		changeYear: true,
		format: "dd-mm-yyyy",
		yearRange: "1940:" + ":" + new Date().getFullYear(),
	});

	/* Delete data */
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

	// edit
	$(".edit-modal-data").on("show.bs.modal", function (event) {
		var button = $(event.relatedTarget);
		var warning_id = button.data("warning_id");
		var modal = $(this);
		$.ajax({
			url: base_url + "/read/",
			type: "GET",
			data: "jd=1&is_ajax=1&mode=modal&data=warning&warning_id=" + warning_id,
			success: function (response) {
				if (response) {
					$("#ajax_modal").html(response);
				}
			},
		});
	});

	$("#ihr_report").submit(function (e) {
		/*Form Submit*/
		e.preventDefault();
		//$('#hrload-img').show();
		//toastr.info(processing_request);
		var xin_table2 = $("#xin_table").dataTable({
			bDestroy: true,
			ajax: {
				url:
					site_url +
					"employees/employees_list/?ihr=true&company_id=" +
					$("#filter_company").val() +
					"&location_id=" +
					$("#filter_location").val() +
					"&department_id=" +
					$("#filter_department").val() +
					"&designation_id=" +
					$("#filter_designation").val(),
				type: "GET",
			},
			fnDrawCallback: function (settings) {
				$('[data-toggle="tooltip"]').tooltip();
			},
		});
		xin_table2.api().ajax.reload(function () {
			//toastr.clear();
			//$('#hrload-img').hide();
			toastr.success(request_submitted);
		}, true);
	});

	jQuery("#aj_company").change(function () {
		jQuery.get(
			escapeHtmlSecure(
				base_url + "/get_company_elocations/" + jQuery(this).val()
			),
			function (data, status) {
				jQuery("#location_ajax").html(data);
			}
		);
		jQuery.get(
			escapeHtmlSecure(
				base_url + "/get_company_office_shifts/" + jQuery(this).val()
			),
			function (data, status) {
				jQuery("#ajax_office_shift").html(data);
			}
		);
		jQuery.get(base_url + "/get_location_departments/" + jQuery(this).val(), function (data, status) {
			jQuery('#department_ajax').html(data);
		});
	});
	jQuery("#filter_company").change(function () {
		if (jQuery(this).val() == 0) {
			jQuery("#filter_location").prop("selectedIndex", 0);
			jQuery("#filter_department").prop("selectedIndex", 0);
			jQuery("#filter_designation").prop("selectedIndex", 0);
		}
		jQuery.get(
			escapeHtmlSecure(
				site_url + "employees/filter_company_flocations/" + jQuery(this).val()
			),
			function (data, status) {
				jQuery("#location_ajaxflt").html(data);
			}
		);
	});
	$("#pr-form").hide();
	$("#immigrationstatus").on("change", function () {
		var ims = $(this).val();
		if (ims == 2) {
			$("#pr-form").show();
		} else {
			$("#pr-form").hide();
		}
	});

	$("#sameAsPresent").on("change", function () {
		if ($(this).is(":checked")) {
			$('[name="permanent_village"]').val($('[name="present_village"]').val());
			$('[name="permanent_post_office"]').val(
				$('[name="present_post_office"]').val()
			);
			$('[name="permanent_police_station"]').val(
				$('[name="present_police_station"]').val()
			);
			$('[name="permanent_district"]').val(
				$('[name="present_district"]').val()
			);
			$('[name="permanent_state"]').val($('[name="present_state"]').val());
			$('[name="permanent_pin_code"]').val(
				$('[name="present_pin_code"]').val()
			);
		} else {
			$('[name="permanent_village"]').val("");
			$('[name="permanent_post_office"]').val("");
			$('[name="permanent_police_station"]').val("");
			$('[name="permanent_district"]').val("");
			$('[name="permanent_state"]').val("");
			$('[name="permanent_pin_code"]').val("");
		}
	});
});
$(document).on("click", ".delete", function () {
	$("input[name=_token]").val($(this).data("record-id"));
	$("#delete_record").attr(
		"action",
		base_url + "/delete/" + $(this).data("record-id")
	);
});
