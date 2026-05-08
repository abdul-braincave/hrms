$(document).ready(function () {

    $('.month_year').datepicker({
        changeMonth: true,
        changeYear: true,
        showButtonPanel: true,
        format: 'mm-yyyy',
		defaultDate: new Date(),
        yearRange: '1970:' + new Date().getFullYear(),
        beforeShow: function (input) {
            $(input).datepicker("widget").addClass('hide-calendar');
        },
        onClose: function (dateText, inst) {
            var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
            var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
            $(this).datepicker('setDate', new Date(year, month, 1));
            $(this).datepicker('widget').removeClass('hide-calendar');
            $(this).datepicker('widget').hide();
        }
    });
	
    var cpf_table = $('#pf_table').dataTable({
        "bDestroy": true,
        "ajax": {
            url: base_url + "/pf_submission_list/?month_year=" + $('#month_year').val(),
            type: 'GET'
        },
        "fnDrawCallback": function (settings) {
            $('[data-toggle="tooltip"]').tooltip();
        }
    });

    $("#pf_submission_form").submit(function (e) {
        e.preventDefault();
        var obj = $(this),
            action = obj.attr('name');
        $('.save').prop('disabled', true);
        $('.icon-spinner3').show();
        console.log(obj);
        $('#hrload-img').show();
        toastr.info(processing_request);
        $.ajax({
            type: "POST",
            url: e.target.action,
            data: obj.serialize() + "&is_ajax=3&data=pf_submission&type=cpf_submission&form=" + action,
            cache: false,
            success: function (JSON) {
                console.log(JSON);
                if (JSON.error != '') {
                    //toastr.clear();
                    $('#hrload-img').hide();
                    toastr.error(JSON.error);
                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    $('.icon-spinner3').hide();
                    $('.save').prop('disabled', false);
                } else {
                    //toastr.clear();
                    $('#hrload-img').hide();
                    // toastr.success(JSON.result);
                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    $('.icon-spinner3').hide();
                    $('.save').prop('disabled', false);
                    cpf_table.api().ajax.reload(function () {
                        //toastr.clear();
                        //$('#hrload-img').hide();
                        toastr.success(JSON.result);
                        $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    }, true);
                    $('.add-form').removeClass('in');
                }
            },
            error: function (eData) {
                console.log(eData);
            }
        });
    });

	$(".generate_pf_report").click(function () {
		var month_year = $('#gen_month_year').val();
		var company_id = $('#company_selector').val();
		if (month_year == '') {
			toastr.error('Please select month & year');
			return false;
		}
		if (company_id == '') {
			toastr.error('Please select company');
			return false;
		}

		$('#hrload-img').show();
		$('.icon-spinner3').show();
		$('.generate_pf_report').prop('disabled', true);
		toastr.info(processing_request);
		// AJAX for generating report
		$.ajax({
			type: "GET",
			url: base_url + "/ispfGenerated?month_year=" + month_year + "&company_id=" + company_id,
			cache: false,
			success: function (e) {
				e = JSON.parse(e);
				console.log(e);
				if (e == true) {
					toastr.clear();
					$('#hrload-img').hide();
					toastr.error('PF E-Filing Already Generated');
					$('.icon-spinner3').hide();
					$('.generate_pf_report').prop('disabled', false);
					return false;
				}
				else {
					window.location = base_url + "/generate_pf_report?company_id=" + company_id + "&month_year=" + month_year;
				}
			},
			error: function (eData) {
				console.log(eData);
			}
		});
	});

	$(document).on('click', '.view-open', function(e) {
		e.preventDefault(); 

		var company_id = $(this).data('company_id');
		var month_year = $(this).data('month_year');
		if(company_id=='' || month_year==''){
			toastr.error('Invalid record');
			return false;
		}
		window.location = base_url + "/view_pf_report?company_id=" + company_id + "&month_year=" + month_year;
	});

});
