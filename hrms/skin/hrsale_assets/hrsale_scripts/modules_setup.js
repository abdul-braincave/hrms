$(document).ready(function() {
	$('#settings').addClass('active');

    jQuery(".switch").change(function() {
        if ($('#m-recruitment').is(':checked')) {
            var mrecruitment = $("#m-recruitment").val();
        } else {
            var mrecruitment = '';
        }
        if ($('#m-travel').is(':checked')) {
            var mtravel = $("#m-travel").val();
        } else {
            var mtravel = '';
        }
        if ($('#m-files').is(':checked')) {
            var mfiles = $("#m-files").val();
        } else {
            var mfiles = '';
        }
        if ($('#m-language').is(':checked')) {
            var mlanguage = $("#m-language").val();
        } else {
            var mlanguage = '';
        }
        if ($('#m-orgchart').is(':checked')) {
            var morgchart = $("#m-orgchart").val();
        } else {
            var morgchart = '';
        }
        if ($('#m-events').is(':checked')) {
            var mevents = $("#m-events").val();
        } else {
            var mevents = '';
        }
        if ($('#m-chatbox').is(':checked')) {
            var chatbox = $("#m-chatbox").val();
        } else {
            var chatbox = '';
        }
        if ($('#m-sub_departments').is(':checked')) {
            var is_sub_departments = $("#m-sub_departments").val();
        } else {
            var is_sub_departments = '';
        }
        if ($('#m-payroll').is(':checked')) {
            var module_payroll = $("#m-payroll").val();
        } else {
            var module_payroll = '';
        }
        if ($('#m-performance').is(':checked')) {
            var module_performance = $("#m-performance").val();
        } else {
            var module_performance = '';
        }
        if ($('#m-sales').is(':checked')) {
            var module_sales = $("#m-sales").val();
        } else {
            var module_sales = '';
        }
        if ($('#m-purchase').is(':checked')) {
            var module_purchase = $("#m-purchase").val();
        } else {
            var module_purchase = '';
        }
        if ($('#m-purchase_requistion').is(':checked')) {
            var module_purchase_requistion = $("#m-purchase_requistion").val();
        } else {
            var module_purchase_requistion = '';
        }
        if ($('#m-purchase_order').is(':checked')) {
            var module_purchase_order = $("#m-purchase_order").val();
        } else {
            var module_purchase_order = '';
        }
        if ($('#m-invoice').is(':checked')) {
            var module_invoice = $("#m-invoice").val();
        } else {
            var module_invoice = '';
        }
        if ($('#m-quotation').is(':checked')) {
            var module_quotation = $("#m-quotation").val();
        } else {
            var module_quotation = '';
        }
        if ($('#m-suppliers').is(':checked')) {
            var module_supplier = $("#m-suppliers").val();
        } else {
            var module_supplier = '';
        }
        if ($('#m-vms').is(':checked')) {
            var module_vms = $("#m-vms").val();
        } else {
            var module_vms = '';
        }
        if ($('#m-overtime_request').is(':checked')) {
            var module_overtime_request = $("#m-overtime_request").val();
        } else {
            var module_overtime_request = '';
        }
        $.ajax({
            type: "GET",
            url: site_url + "settings/modules_info/?is_ajax=2&type=modules_info&form=2&mrecruitment=" + mrecruitment + "&mtravel=" + mtravel + "&mfiles=" + mfiles + "&mlanguage=" + mlanguage + "&morgchart=" + morgchart + "&mevents=" + mevents + "&chatbox=" + chatbox + '&is_sub_departments=' + is_sub_departments + '&module_payroll=' + module_payroll + '&module_performance=' + module_performance + '&module_sales=' + module_sales + '&module_purchase=' + module_purchase + '&module_purchase_requistion=' + module_purchase_requistion + '&module_purchase_order=' + module_purchase_order + '&module_invoice=' + module_invoice + '&module_quotation=' + module_quotation + '&module_vms=' + module_vms + '&module_supplier=' + module_supplier + '&module_overtime_request=' + module_overtime_request,
            //data: order,
            success: function(response) {
                if (response.error != '') {
                    toastr.error(response.error);
                    $('.save').prop('disabled', false);
                } else {
                    toastr.success(response.result);
                    $('.save').prop('disabled', false);
                }
            }
        });
    });
}); //jquery