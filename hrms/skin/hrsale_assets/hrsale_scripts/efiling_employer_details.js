$(document).ready(function () {

	$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
	$('[data-plugin="select_hrm"]').select2({ width: '100%' });

	$("#efiling_details").submit(function (e) {
		/*Form Submit*/
		e.preventDefault();
		var obj = $(this),
			action = obj.attr('name');
		$('.save').prop('disabled', true);
		$('.icon-spinner3').show();
		$('#hrload-img').show();
		toastr.info(processing_request);
		$.ajax({
			type: "POST",
			url: e.target.action,
			data: obj.serialize() + "&is_ajax=3&data=efiling_details&type=efiling_details&form=" + action,
			cache: false,
			success: function (JSON) {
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
					toastr.success(JSON.result);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					$('.icon-spinner3').hide();
					$('.save').prop('disabled', false);
				}
			},
			error: function (eData) {
			}
		});
	});
	let defaultCompany = $('#company_selector').val();
	if (defaultCompany) {
		loadCompanyDetails(defaultCompany);
	}

	// when user changes company
	$('#company_selector').on('change', function () {
		let company_id = $(this).val();
		if (company_id) {
			loadCompanyDetails(company_id);
		} else {
			fillEfilingForm({}); // clear fields
		}
	});

	function loadCompanyDetails(company_id) {
		$('.icon-spinner3').show();
		$('#hrload-img').show();

		$.ajax({
			type: "GET",
			url: base_url + "/get_efiling_details?company_id=" + company_id,
			success: function (data) {
				data = JSON.parse(data);
				
				$('.icon-spinner3').hide();
				$('#hrload-img').hide();

				if (data && data !== false && data.id) {
					toastr.success('Company details loaded.');
					fillEfilingForm(data);
				} else {
					toastr.info('No details found. Please add new details.');
					fillEfilingForm({});
				}
			},
			error: function (eData) {
				$('.icon-spinner3').hide();
				$('#hrload-img').hide();
				toastr.error('Something went wrong.');
			}
		});
	}
	function fillEfilingForm(data) {
		$('input[name="csn"]').val(data?.csn || '');
		$('input[name="tan_no"]').val(data?.tan_no || '');
		$('input[name="pf_no"]').val(data?.pf_no || '');
		$('input[name="esic_no"]').val(data?.esic_no || '');
		$('input[name="pt_no"]').val(data?.pt_no || '');
		$('input[name="idno"]').val(data?.organisation_id_no || '');
		$('input[name="authorisedname"]').val(data?.authorised_name || '');
		$('input[name="authoriseddesignation"]').val(data?.authorised_designation || '');
		$('input[name="authorisedemail"]').val(data?.authorised_email || '');
		$('input[name="authorisedphone"]').val(data?.authorised_phone || '');
		$('input[name="authorisedidno"]').val(data?.authorised_id_no || '');

		$('#idtype').val(data?.organisation_id_type || '').trigger('change');
		$('#aurthorisedidtype').val(data?.authorised_id_type || '').trigger('change');
	}

});
