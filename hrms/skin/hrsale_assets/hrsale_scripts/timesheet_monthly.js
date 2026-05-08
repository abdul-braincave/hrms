$(document).ready(function () {

	$("#HRMS").addClass("active");
	$('[data-plugin="select_hrm"]').select2($(this).attr("data-options"));
	$('[data-plugin="select_hrm"]').select2({ width: "100%" });

	var table = $("#xin_table").DataTable({
		scrollX: false,
		scrollCollapse: false,
		autoWidth: false,
		paging: true,
		bSort: false,
		columnDefs: [{ width: "240px", targets: [0] }],
		dom: "lBfrtip",
		buttons: [
			{
				extend: "csvHtml5",
				text: '<i class="fas fa-file-csv"></i> CSV Export',
				className: "btn btn-outline-secondary btn-sm",
			},
			{
				extend: "excelHtml5",
				text: '<i class="fas fa-file-excel"></i> Excel Export',
				className: "btn btn-outline-success btn-sm",
			},
			{
				extend: "pdfHtml5",
				text: '<i class="fas fa-file-pdf"></i> Download PDF',
				className: "btn btn-outline-danger btn-sm",
				title: "Employees Monthly Attendance Report",
				orientation: "landscape",
				pageSize: "A3", // Bigger for large columns
				exportOptions: {
					columns: ":visible", //  include all visible columns
				},
				customize: function (doc) {
					// 💡 Add Title
					doc.content.splice(0, 0, {
						text: "LucentERP - Monthly Attendance Report",
						fontSize: 16,
						bold: true,
						alignment: "center",
						margin: [0, 0, 0, 10],
						color: "#2e3d6c",
					});

					// 💡 Table Header Styling
					doc.styles.tableHeader = {
						fillColor: "#2e3d6c",
						color: "white",
						fontSize: 10,
						bold: true,
						alignment: "center",
					};

					// 💡 Body Styling
					doc.defaultStyle.fontSize = 8;
					doc.styles.tableBodyEven = { fillColor: "#f9f9f9" };
					doc.styles.tableBodyOdd = { fillColor: "#ffffff" };

					// 💡 Margins and Layout
					doc.pageMargins = [20, 40, 20, 30];
					let tableNode = doc.content.find(function (node) {
						return node.table !== undefined;
					});
					if (tableNode) {
						tableNode.layout = {
							hLineWidth: function () {
								return 0.3;
							},
							vLineWidth: function () {
								return 0.3;
							},
							hLineColor: function () {
								return "#cccccc";
							},
							vLineColor: function () {
								return "#cccccc";
							},
							paddingLeft: function () {
								return 4;
							},
							paddingRight: function () {
								return 4;
							},
							paddingTop: function () {
								return 2;
							},
							paddingBottom: function () {
								return 2;
							},
						};
					}

					// 💡 Footer with date and page count
					let now = new Date();
					let jsDate =
						now.getDate() +
						"/" +
						(now.getMonth() + 1) +
						"/" +
						now.getFullYear();
					doc["footer"] = function (currentPage, pageCount) {
						return {
							columns: [
								{
									text: "Generated on: " + jsDate,
									alignment: "left",
									fontSize: 8,
								},
								{
									text: "Page " + currentPage + " of " + pageCount,
									alignment: "right",
									fontSize: 8,
								},
							],
							margin: [20, 0],
						};
					};
				},
			},
		],
	});

	jQuery("#aj_company").change(function () {
		jQuery.get(
			base_url + "/get_timesheet_employees/" + jQuery(this).val(),
			function (data, status) {
				jQuery("#employee_ajax").html(data);
			}
		);
	});

	$(".d_month_year").datepicker({
		changeMonth: true,
		changeYear: true,
		showButtonPanel: true,
		format: "yyyy-mm",
		yearRange: "2019:" + new Date().getFullYear(),
		beforeShow: function (input) {
			$(input).datepicker("widget").addClass("hide-calendar");
		},
		onClose: function (dateText, inst) {
			var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
			var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
			$(this).datepicker("setDate", new Date(year, month, 1));
			$(this).datepicker("widget").removeClass("hide-calendar");
			$(this).datepicker("widget").hide();
		},
	});
});
