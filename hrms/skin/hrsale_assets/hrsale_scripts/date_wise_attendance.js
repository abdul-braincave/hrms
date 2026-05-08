$(document).ready(function () {
	$("#HRMS").addClass('active');

	var table = $("#xin_table").DataTable({
		ajax: {
			url: site_url + "timesheet/dtwise_attendance_list/",
			type: 'GET'
		},
		scrollX: false,
		scrollCollapse: false,
		autoWidth: false,
		paging: true,
		bSort: false,
		// columnDefs: [{ width: "240px", targets: [0] }],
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
					columns: ":visible", // ✅ include all visible columns
				},
				customize: function (doc) {

					// Increase font size globally
					doc.defaultStyle.fontSize = 9;

					// Increase title size and reduce bottom margin
					doc.content.splice(0, 0, {
						text: "LucentERP - Monthly Attendance Report",
						fontSize: 18,
						bold: true,
						alignment: "center",
						margin: [0, 0, 0, 6],
						color: "#2e3d6c",
					});

					// Give maximum width area for table (very important)
					doc.pageMargins = [15, 10, 15, 10];
					// LEFT, TOP, RIGHT, BOTTOM
					// Reduced → table expands more

					// Increase table width by adjusting layout
					let tableNode = doc.content.find(node => node.table);
					if (tableNode) {
						tableNode.layout = {
							hLineWidth: function () { return 0.3; },
							vLineWidth: function () { return 0.3; },
							hLineColor: function () { return "#bbbbbb"; },
							vLineColor: function () { return "#bbbbbb"; },

							// Bigger padding for readable cell spacing
							paddingLeft: function () { return 6; },
							paddingRight: function () { return 6; },
							paddingTop: function () { return 4; },
							paddingBottom: function () { return 4; }
						};
					}

					// Header styling
					doc.styles.tableHeader = {
						fillColor: "#2e3d6c",
						color: "white",
						fontSize: 11,
						bold: true,
						alignment: "center",
						margin: [0, 5, 0, 5]
					};

					// Force the table to stretch to full width of the page
					if (tableNode && tableNode.table.widths) {
						let widths = tableNode.table.widths;
						for (let i = 0; i < widths.length; i++) {
							widths[i] = '*'; // auto-expand columns
						}
					}

					// Footer with page number + date
					let now = new Date();
					let jsDate = now.getDate() + "/" + (now.getMonth() + 1) + "/" + now.getFullYear();
					doc.footer = function (currentPage, pageCount) {
						return {
							columns: [
								{ text: "Generated on: " + jsDate, alignment: "left", fontSize: 8 },
								{ text: "Page " + currentPage + " of " + pageCount, alignment: "right", fontSize: 8 }
							],
							margin: [15, 0]
						};
					};
				}

			},
		],
	});
	$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
	$('[data-plugin="select_hrm"]').select2({ width: '100%' });
	jQuery("#aj_company").change(function () {
		jQuery.get(base_url + "/get_employees/" + jQuery(this).val(), function (data, status) {
			jQuery('#employee_ajax').html(data);
		});
	});
	// Month & Year
	$('.attendance_date').datepicker({
		changeMonth: true,
		changeYear: true,
		maxDate: '0',
		format: 'dd-mm-yyyy',
		altField: "#date_format",
		altFormat: js_date_format,
		yearRange: '1970:' + new Date().getFullYear(),
		beforeShow: function (input) {
			$(input).datepicker("widget").show();
		}
	});
	$('.view-modal-data').on('show.bs.modal', function (event) {
		var button = $(event.relatedTarget);
		var ipaddress = button.data('ipaddress');
		var uid = button.data('uid');
		var start_date = button.data('start_date');
		var att_type = button.data('att_type');
		var modal = $(this);
		$.ajax({
			url: site_url + "timesheet/read_map_info/",
			type: "GET",
			data: 'jd=1&is_ajax=1&mode=modal&data=view_map&type=view_map&ipaddress=' + ipaddress + '&uid=' + uid + '&start_date=' + start_date + '&att_type=' + att_type,
			success: function (response) {
				if (response) {
					$("#ajax_modal_view").html(response);
				}
			}
		});
	});

	/* attendance datewise report */
	$("#attendance_datewise_report").submit(function (e) {
		/*Form Submit*/
		e.preventDefault();
		var start_date = $('#start_date').val();
		var end_date = $('#end_date').val();
		var user_id = $('#employee_id').val();

		var new_url =
			site_url + "timesheet/date_wise_list/?start_date=" + start_date +
			"&end_date=" + end_date +
			"&user_id=" + user_id;

		table.ajax.url(new_url).load();
		toastr.success('Request Submit.');
	});
});
