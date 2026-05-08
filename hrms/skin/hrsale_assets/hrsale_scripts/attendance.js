$(document).ready(function () {
	$("#HRMS").addClass("active");
	$('[data-plugin="select_hrm"]').select2($(this).attr("data-options"));
	$('[data-plugin="select_hrm"]').select2({ width: "100%" });


	var table = $("#xin_table").DataTable({
		ajax: {
			url:
				site_url +
				"timesheet/attendance_list/?attendance_date=" +
				$("#attendance_date").val(),
			type: "GET",
		},
		scrollX: false,
		scrollCollapse: false,
		autoWidth: true,
		paging: true,
		bSort: false,
		// columnDefs: [{ width: "240px", targets: [0] }],
		dom: "lBfrtip",
		buttons: [
			{
				extend: "csvHtml5",
				text: '<i class="fas fa-file-csv"></i> CSV Export',
				className: "btn btn-outline-secondary btn-sm",
				exportOptions: {
					columns: ":visible:not(:first-child)"
				}
			},
			{
				extend: "excelHtml5",
				text: '<i class="fas fa-file-excel"></i> Excel Export',
				className: "btn btn-outline-success btn-sm",
				exportOptions: {
					columns: ":visible:not(:first-child)"
				}
			},
			// {
			// 	extend: "pdfHtml5",
			// 	text: '<i class="fas fa-file-pdf"></i> Download PDF',
			// 	className: "btn btn-outline-danger btn-sm",
			// 	title: "Employees Attendance Report",
			// 	orientation: "landscape",
			// 	pageSize: "A3", // Bigger for large columns
			// 	exportOptions: {
			// 		columns: ":visible:not(:first-child)", // ✅ include all visible columns
			// 	},
			// 	customize: function (doc) {

			// 		// Title
			// 		doc.content.splice(0, 0, {
			// 			text: "LucentERP - Attendance Report",
			// 			fontSize: 16,
			// 			bold: true,
			// 			alignment: "center",
			// 			margin: [0, 0, 0, 10],
			// 			color: "#2e3d6c",
			// 		});

			// 		// Set margins: LEFT, TOP, RIGHT, BOTTOM
			// 		doc.pageMargins = [20, 20, 20, 20];

			// 		// Table header styling
			// 		doc.styles.tableHeader = {
			// 			fillColor: "#2e3d6c",
			// 			color: "white",
			// 			fontSize: 12,
			// 			bold: true,
			// 			alignment: "center"
			// 		};

			// 		// Table layout
			// 		let tableNode = doc.content.find(node => node.table !== undefined);
			// 		if (tableNode) {
			// 			tableNode.layout = {
			// 				hLineWidth: function () { return 0.3; },
			// 				vLineWidth: function () { return 0.3; },
			// 				hLineColor: function () { return "#cccccc"; },
			// 				vLineColor: function () { return "#cccccc"; },
			// 				paddingLeft: function () { return 6; },
			// 				paddingRight: function () { return 6; },
			// 				paddingTop: function () { return 2; },
			// 				paddingBottom: function () { return 2; }
			// 			};
			// 		}

			// 		// Footer
			// 		let now = new Date();
			// 		let jsDate = now.getDate() + "/" + (now.getMonth() + 1) + "/" + now.getFullYear();
			// 		doc.footer = function (currentPage, pageCount) {
			// 			return {
			// 				columns: [
			// 					{ text: "Generated on: " + jsDate, alignment: "left", fontSize: 8 },
			// 					{ text: "Page " + currentPage + " of " + pageCount, alignment: "right", fontSize: 8 }
			// 				],
			// 				margin: [20, 0]
			// 			};
			// 		};
			// 	}

			// },
			{
				text: '<i class="fas fa-file-pdf"></i> Download PDF',
				className: "btn btn-outline-danger btn-sm",
				// action: function () {
				title: "Employees Attendance Report",
				orientation: "landscape",
				pageSize: "A3", 
				exportOptions: {
					columns: ":visible:not(:first-child)", 
				},
				customize: function (doc) {

					window.open(site_url + "timesheet/attendance_pdf", "_blank");

				}
			}
		],
	});



	$(".view-modal-data").on("show.bs.modal", function (event) {
		var button = $(event.relatedTarget);
		var ipaddress = button.data("ipaddress");
		var uid = button.data("uid");
		var start_date = button.data("start_date");
		var att_type = button.data("att_type");
		var modal = $(this);
		$.ajax({
			url: site_url + "timesheet/read_map_info/",
			type: "GET",
			data:
				"jd=1&is_ajax=1&mode=modal&data=view_map&type=view_map&ipaddress=" +
				ipaddress +
				"&uid=" +
				uid +
				"&start_date=" +
				start_date +
				"&att_type=" +
				att_type,
			success: function (response) {
				if (response) {
					$("#ajax_modal_view").html(response);
				}
			},
		});
	});
	$(".edit-modal-data").on("show.bs.modal", function (event) {
		var button = $(event.relatedTarget);
		var user_id = button.data("user_id");
		var attendance_date = button.data("attendance_date");
		var modal = $(this);
		if (user_id != undefined) {
			$.ajax({
				url: site_url + "timesheet/read_attendance/",
				type: "GET",
				data:
					"jd=1&is_ajax=1&mode=modal&data=attendance&type=attendance&user_id=" +
					user_id +
					"&attendance_date=" +
					attendance_date,
				success: function (response) {
					if (response) {
						$("#ajax_modal").html(response);
					}
				},
			});
		}
	});

	// Month & Year
	$(".attendance_date").datepicker({
		changeMonth: true,
		changeYear: true,
		maxDate: "0",
		format: "dd-mm-yyyy",
		altField: "#date_format",
		altFormat: js_date_format,
		yearRange: "1970:" + new Date().getFullYear(),
		beforeShow: function (input) {
			$(input).datepicker("widget").show();
		},
	});

	/* attendance daily report */
	$("#attendance_daily_report").submit(function (e) {
		e.preventDefault();
		var attendance_date = $("#attendance_date").val();
		var date_format = $("#date_format").val();

		if (attendance_date == "") {
			toastr.error("Please select date.");
		} else {
			$("#att_date").html(date_format);

			var new_url =
				site_url +
				"timesheet/attendance_list/?attendance_date=" +
				$("#attendance_date").val() +
				"&location_id=" +
				$("#location_id").val() +
				"&project_id=" +
				$("#project_id").val();

			// Only reload the ajax URL — DO NOT recreate datatable
			table.ajax.url(new_url).load();
		}
	});

});
