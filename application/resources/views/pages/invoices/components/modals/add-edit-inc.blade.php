<div class="row" id="js-trigger-invoices-modal-add-edit" data-payload="{{ $page['section'] ?? '' }}">
    <div class="col-lg-12">

        <!--meta data - creatd by-->
        @if (isset($page['section']) && $page['section'] == 'edit')
            <div class="modal-meta-data">
                <small><strong>{{ cleanLang(__('lang.created_by')) }}:</strong> {{ $invoice->first_name }}
                    {{ $invoice->last_name }} |
                    {{ runtimeDate($invoice->bill_created) }}</small>
            </div>
        @endif
        <input type="hidden" name="invoice_id" value="{{ $invoiceresource_id ?? 0 }}">

        <!--invoice date-->
        {{-- <div class="form-group row">
            <label
                class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ cleanLang(__('lang.invoice_date')) }}*</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control  form-control-sm pickadate" id="invoice_date"
                    name="bill_date_add_edit" autocomplete="off"
                    value="{{ runtimeDatepickerDate($invoice->invoice_date ?? '') }}">
                <input class="mysql-date" type="hidden" name="bill_date" id="bill_date_add_edit"
                    value="{{ $invoice->bill_date ?? '' }}">
            </div>
        </div> --}}

        {{-- <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ cleanLang(__('lang.invoice_date')) }}*</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control  form-control-sm pickadate" id="invoice_date" name="bill_date_add_edit" autocomplete="off"
                    value="{{ now()->format('d-m-Y') }}" placeholder="Choose a Date.." readonly>
                <input class="mysql-date" type="hidden" name="bill_date" id="bill_date_add_edit"
                    value="{{ $invoice->bill_date ?? '' }}">
            </div>
        </div> --}}
        {{-- <input type="hidden" name="client_id" value="{{$client[0]->project_clientid}}"> --}}
        {{-- <input type="hidden" name="project_id" value="{{$client[0]->project_id}}"> --}}
        <input type="hidden" name="total_invoice_amount" value="{{ $total_invoice_amount }}">
        {{-- <input type="hidden" name="quotation_amount" value="{{$quotation[0]->bill_final_amount}}"> --}}
        <!-- container for dynamically generated hidden inputs -->
        <div id="itemsInputs"></div>


        {{-- saleorder id --}}
        {{-- <div class="form-group row">
            <label for="saleorder_id"
                class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ cleanLang(__('lang.sale-order')) }}
            </label>
            <div class="col-sm-12 col-lg-9">
                <select name="saleorder_id" class="form-control" id="saleorder_id" onchange="getpayschedule(this)">
                    <option value="">Select a Sale Order</option>
                    @foreach ($saleorders as $saleorder)
                        :
                        <option value="{{ $saleorder->saleorder_id }}">{{ $saleorder->saleorder_no }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label  required">Customer *</label>
            <div class="col-sm-12 col-lg-9">
                <!--select2 basic search-->
                <select name="bill_clientid" id="bill_clientid_quox"
                    class="clients_and_projects_toggle form-control form-control-sm js-select2-basic-search-modal select2-hidden-accessible"
                    data-projects-dropdown="bill_projectid" data-feed-request-type="clients_projects"
                    data-ajax--url="{{ url('/') }}/feed/company_names">
                </select>
            </div>
        </div>


        <div class="form-group row">
            <label for="project_id" class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Projects
            </label>
            <div class="col-sm-12 col-lg-9">
                <select name="project_id" class="form-control" id="project_id">
                    <option value="">Select a Project</option>
                    @foreach ($projects as $project)
                        :
                        <option value="{{ $project->project_id }}">{{ $project->project_title }}</option>
                    @endforeach
                </select>
            </div>
        </div> --}}



        {{-- <div class="form-group row">
            <label for="payment_schedule"
                class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ cleanLang(__('lang.payment-schedule')) }}
            </label>
            <div class="col-sm-12 col-lg-9">
                <select name="payment_schedule" class="form-control" placeholder="Payment Schedule" id="pay_schedule">
                    <option value="">Select Payment Schedule</option>
                </select>
            </div>
        </div> --}}

        <div class="form-group row">
            <label for="saleorder_id" class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                {{ cleanLang(__('lang.sale-order')) }}
            </label>

            <div class="col-sm-12 col-lg-9">
                <select name="saleorder_id" class="form-control" id="saleorder_id" onchange="getpayschedule(this)">
                    <option value="">Select a Sale Order</option>

                    @foreach ($saleorders as $saleorder)
                        <option value="{{ $saleorder->saleorder_id }}"
                            {{ isset($invoice) && $invoice->saleorder_id == $saleorder->saleorder_id ? 'selected' : '' }}>
                            {{ $saleorder->saleorder_no }}
                        </option>
                    @endforeach

                </select>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Customer *
            </label>

            <div class="col-sm-12 col-lg-9">
                <select name="bill_clientid" id="bill_clientid_quox"
                    class="clients_and_projects_toggle form-control form-control-sm js-select2-basic-search-modal"
                    data-projects-dropdown="bill_projectid" data-feed-request-type="clients_projects"
                    data-ajax--url="{{ url('/') }}/feed/company_names">

                    @if (isset($invoice) && isset($client[0]))
                        <option value="{{ $invoice->client_id }}" selected>
                            {{ $client[0]->company_name ?? 'Selected Customer' }}
                        </option>
                    @endif

                </select>
            </div>
        </div>
        <div class="form-group row">
            <label for="project_id" class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Projects
            </label>

            <div class="col-sm-12 col-lg-9">
                <select name="project_id" class="form-control" id="project_id">
                    <option value="">Select a Project</option>

                    @foreach ($projects as $project)
                        <option value="{{ $project->project_id }}"
                            {{ isset($invoice) && $invoice->project_id == $project->project_id ? 'selected' : '' }}>
                            {{ $project->project_title }}
                        </option>
                    @endforeach

                </select>
            </div>
        </div>

        <!-- Payment Terms -->
        {{-- <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Payment Terms
            </label>
            <div class="col-sm-12 col-lg-9">
                <select name="payment_terms" class="form-control" id="terms">
                    <option value="">Select Payment Term</option>
                    @foreach ($payment_terms as $terms)
                        <option value="{{ $terms->payment_term_id }}" data-days="{{ $terms->payment_term }}">
                            {{ $terms->payment_term }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Invoice Date -->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Invoice Date *
            </label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" id="invoice_date" class="form-control form-control-sm pickadate"
                    name="invoice_date_view" autocomplete="off" placeholder="Choose Invoice Date...">

                <input type="hidden" id="invoice_date_mysql" name="invoice_date">
            </div>
        </div>

        <!-- Due Date -->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Due Date *
            </label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" id="due_date" name="bill_due_date" class="form-control form-control-sm" readonly>

                <input type="hidden" name="bill_due_date" id="bill_due_date_add_edit">
            </div>
        </div>
 --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Payment Terms
            </label>

            <div class="col-sm-12 col-lg-9">
                <select name="payment_terms" class="form-control" id="terms">
                    <option value="">Select Payment Term</option>

                    @foreach ($payment_terms as $terms)
                        <option value="{{ $terms->payment_term_id }}" data-days="{{ $terms->payment_term }}"
                            {{ isset($invoice) && $invoice->terms == $terms->payment_term_id ? 'selected' : '' }}>
                            {{ $terms->payment_term }}
                        </option>
                    @endforeach

                </select>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Invoice Date *
            </label>

            <div class="col-sm-12 col-lg-9">

                <input type="text" id="invoice_date" class="form-control form-control-sm pickadate"
                    name="invoice_date_view" autocomplete="off" placeholder="Choose Invoice Date..."
                    value="{{ isset($invoice) && $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') : '' }}">

                <input type="hidden" id="invoice_date_mysql" name="invoice_date"
                    value="{{ $invoice->invoice_date ?? '' }}">

            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Due Date *
            </label>

            <div class="col-sm-12 col-lg-9">

                <input type="text" id="due_date" class="form-control form-control-sm" readonly
                    value="{{ isset($invoice) && $invoice->invoice_due_date ? \Carbon\Carbon::parse($invoice->invoice_due_date)->format('d-m-Y') : '' }}">

                <input type="hidden" name="bill_due_date" id="bill_due_date_add_edit"
                    value="{{ $invoice->invoice_due_date ?? '' }}">

            </div>
        </div>

        <!--notes-->
        <div class="row">
            <div class="col-12">
                <div><small><strong>* {{ cleanLang(__('lang.required')) }}</strong></small></div>
            </div>
        </div>
        <div class="col-12">



            <div class="form-group row">
                <label class="col-sm-12 col-lg-3 control-label">Products</label>

                <div class="col-sm-12 col-lg-12">

                    <table class="table table-sm" id="products_table_i">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>UOM</th>
                                <th>Unit Price</th>
                                <th>GST %</th>
                                <th width="80">Qty</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody id="products_tbody_i"></tbody>

                        <tfoot>
                            <tr id="cgst_row_i" style="display:none;">
                                <td colspan="5" class="text-right">
                                    <b>CGST <small id="cgst_percent_i"></small></b>
                                </td>
                                <td>
                                    <input type="text" id="cgst_amount_i" class="form-control form-control-sm"
                                        readonly>
                                </td>
                            </tr>

                            <tr id="sgst_row_i" style="display:none;">
                                <td colspan="5" class="text-right">
                                    <b>SGST <small id="sgst_percent_i"></small></b>
                                </td>
                                <td>
                                    <input type="text" id="sgst_amount_i" class="form-control form-control-sm"
                                        readonly>
                                </td>
                            </tr>

                            <tr id="igst_row_i" style="display:none;">
                                <td colspan="5" class="text-right">
                                    <b>IGST <small id="igst_percent_i"></small></b>
                                </td>
                                <td>
                                    <input type="text" id="igst_amount_i" class="form-control form-control-sm"
                                        readonly>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="5" class="text-right"><b>Grand Total</b></td>
                                <td>
                                    <input type="text" id="grand_total_i" class="form-control form-control-sm"
                                        readonly>
                                </td>
                            </tr>
                        </tfoot>
                    </table>

                    <input type="hidden" name="products_json" id="products_json_i">

                    <button type="button" id="addProductRow_i" class="btn btn-sm btn-danger mb-2">
                        + Add Product
                    </button>
                </div>
            </div>
            {{-- <div class="form-group row">
                <label class="col-12 text-left control-label col-form-label">{{ cleanLang(__('lang.terms')) }}</label>
                <div class="col-12">
                    <textarea id="bill_terms" name="bill_terms" class="tinymce-textarea">
                        @if (isset($page['section']) && $page['section'] == 'create')
{{ config('system.settings_estimates_default_terms_conditions') }}
@else
{{ $estimate->bill_terms ?? '' }}
@endif
                </textarea>
                </div>
            </div> --}}
            <div class="form-group row">
                <label class="col-12 text-left control-label col-form-label">
                    {{ cleanLang(__('lang.terms')) }}
                </label>

                <div class="col-12">
                    <textarea id="bill_terms" name="bill_terms" class="tinymce-textarea">

@if (isset($invoice) && !empty($invoice->cterm))
{!! $invoice->cterm !!}
@else
{{ config('system.settings_estimates_default_terms_conditions') }}
@endif

        </textarea>
                </div>
            </div>
            @if (isset($invoice) && !empty($invoice->paras))
                <div class="form-group row">
                    <label class="col-12 text-left control-label col-form-label">
                        Para
                    </label>

                    <div class="col-12">
                        <textarea id="bill_paras" name="bill_paras" class="tinymce-textarea">
            {!! $invoice->paras ?? '' !!}
        </textarea>
                    </div>
                </div>
            @endif
            <div class="form-group row">


                <div class="col-12" id="para_container"></div>
                <label class="col-12 text-left control-label col-form-label">
                    Para
                    <button type="button" id="add_para_btn" class="btn btn-sm btn-primary ml-3">Add
                        Para</button>
                </label>
                <input type="hidden" id="para_merged" name="para_merged">
            </div>
        </div>
        <!--recurring notes-->
        {{-- <div class="alert alert-info m-t-10"><i class="sl-icon-refresh text-warning"></i>
            {{ cleanLang(__('lang.recurring_invoice_options_info')) }}</div>
    </div> --}}
    </div>

    <script>
        // $(document).ready(function() {
        //     $("#is_gst").change(function() {
        //     if(this.checked) {
        //        $("#gst_div").hide();
        //     }
        //   else
        //     {
        //         $("#gst_div").show();


        //     }
        // });
        //     var counter = 0;
        //     $("#task_div").hide();

        //     $("#term").on("change",function(){
        //         var invoice_date = $("#invoice_date").val();

        //         var term_text=$("#terms option:selected").text();
        //         term_text = parseInt(term_text.replace("days",""));

        //         var date = new Date(invoice_date.split("-").reverse().join("-"));
        //         //alert(date);return false;
        //         date.setDate(date.getDate() + term_text);
        //        // alert(date);return false;
        //         var month = date.getMonth()+1;
        //         var day = date.getDate();

        //         var output = (day<10 ? '0' : '') + day+'-'+(month<10 ? '0' : '') + month + '-' + date.getFullYear();
        //                 $('#due_date').val(output);
        //                 $('#bill_due_date_add_edit').val(output);

        //     });
        //     $('#addButton1').on('click', function() {
        //         var number = $('.AddItem tr').length;
        //         var item = number + 1;
        //         $('.AddItem').append(`
    //                     <tr>
    //                     <td style="min-width:130px">
    //                             <label>` + item + `<label>
    //                         </td>
    //                         <td style="min-width:500px">
    //                             <textarea name="description[]" class="description" id="description${++$('.AddItem tr').length}" placeholder="Description" style="width:500px"></textarea>
    //                         </td>
    //                         <td style="min-width:200px">
    //                             <input type="number" min="0" id="cost${++$('.AddItem tr').length}"  class="form-control calculate cost" name="cost[]" id="cost_`+item+`" placeholder="Cost" onkeyup="calculation(${++$('.AddItem tr').length})">
    //                         </td>
    //                         <td style="min-width:200px">
    //                              <select class="packing_dropdown form-control select22" name="type_id[]" id="type_id_`+item+`" onchange="get_type('`+item+`');">
    //                                 <option value="">Select Type</option>
    //                                 <option value="add">Addition</option>
    //                                 <option value="subtraction">Subtraction</option>

    //                             </select>
    //                         </td>

    //                         <td style="min-width:200px">
    //                             <input type="text" name="amount[]" id="amount`+item+`"  placeholder="Total Amount" class="form-control calculate amount" onkeyup="calculation(${++$('.AddItem tr').length})">
    //                         </td>

    //                         <td>
    //                             <button type="button" name="clear" id="clear" class="btn btn-danger remove-input-field"><i class="ti-trash"></i></button>
    //                         </td>
    //                     </tr>
    //                 `);

        //     });

        // });

        // $("#commonModalSubmitButton").unbind().click(function(e){
        //     e.preventDefault();
        //         let project_product_details = [];
        //         $('#vendor_items_table1 > tr').each(function(e) {
        //             let description = $(this).find('.description').val();
        //             let cost = $(this).find('.cost').val();
        //             let amount = $(this).find('.amount').val();

        //             if (description != '' && cost != '' && amount != '') {

        //                 let arr = {
        //                     description: description,
        //                     cost: cost,
        //                     amount: amount,
        //              }

        //          project_product_details.push(arr);
        //      }else {
        //          noty({
        //              text: 'Please Enter At least one detail',
        //              layout: 'bottomLeft',
        //              type: 'warning',
        //              timeout: '3000',
        //              progressBar: false,
        //              closeWith: ['click', 'button', 'backdrop'],
        //          });
        //      }

        //         });

        //         let url = "{{ urlResource('/invoices/create') }}";

        //         let form = $('#commonModalForm')[0];
        //         let data = new FormData(form);
        //         data.append('project_product_details', JSON.stringify(project_product_details));
        //         data.append("_token", "{{ csrf_token() }}")
        //         $.ajax({
        //             type: 'post',
        //             url: url,
        //             dataType: 'json',
        //             data: data,
        //             processData: false,
        //             contentType: false,
        //             success: function(payload) {
        //                 console.log(payload);
        //                 //if (payload.notification.type == 'success') {
        //                     noty({
        //                         text: payload.notification.value,
        //                         layout: 'bottomLeft',
        //                         type: 'success',
        //                         timeout: '3000',
        //                         progressBar: false,
        //                         closeWith: ['click', 'button', 'backdrop'],
        //                     });

        //                     window.location.reload()
        //                // }

        //             },
        //             error: function(error) {
        //                 console.log(error)
        //                 if (error.responseJSON.notification.type == 'error') {
        //                     noty({
        //                         text: error.responseJSON.notification.value,
        //                         layout: 'bottomLeft',
        //                         type: 'warning',
        //                         timeout: '3000',
        //                         progressBar: false,
        //                         closeWith: ['click', 'button', 'backdrop'],
        //                     });
        //                 }
        //             }
        //         });
        //     });
        // $(document).on('click', '.remove-input-field', function() {
        //     $(this).parents('tr').remove();

        //     updateCalculationPQ();
        // });

        // function updateCalculationPQ() {

        //     var total = 0;
        //     var total_tax = 0;
        //     var untaxed = 0;
        //     var total_amount = 0;
        //     var tax = parseFloat($('#tax').val());

        //     $('#vendor_items_table1 > tr').each(function() {

        //         total_amount += parseFloat($(this).find('input[name="amount[]"]').val());

        //     });

        //     if ($('#tax_inclusive1').prop('checked') == true) {
        //         total_tax = (parseFloat(total_amount) * tax) / 100;
        //         total = total_amount + total_tax;
        //     } else {
        //         total = total_amount;
        //     }

        //     $('#sub_total').val(total_amount.toFixed(2));

        //     $('#total_gst1').val(total_tax.toFixed(2));

        //     $('#total_amount1').val(total.toFixed(2));

        // }

        // function calculation(id) {
        //     var total = 0;
        //     var total_tax = 0;
        //     var final_total = 0;
        //     var total_amount = 0;

        //     var unit_price = $("#cost" + id).val();
        //     var type = $("#type_id_"+id+" option:selected").text();
        //     var cost=$("#cost"+id).val();
        //     if(type == "Select Type" || type == "Addition"){
        //         $("#amount"+id).val("+" + cost)
        //     }else{
        //         $("#amount"+id).val("-" + cost)
        //     }

        //     // var total = parseFloat(unit_price) * parseFloat(quantity);
        //     // if (total > 0) {
        //     //     $("#amount" + id).val(total);
        //     // } else {
        //     //     $("#amount" + id).val('0');
        //     // }





        //     $('#vendor_items_table1 > tr').each(function() {

        //         total_amount += parseFloat($(this).find('input[name="amount[]"]').val());

        //     });

        //     // if($('#tax_inclusive1').prop('checked') == true){
        //     //     total_tax = (parseFloat(total_amount)*tax)/100;
        //     //     total = total_amount+total_tax;
        //     // }else{
        //     //     total = total_amount;
        //     // }
        //     //var tax = parseFloat($('#total_gst1').val());
        //     var tax = parseFloat($("#total_gst1 option:selected").text());
        //     if (tax > 0) {
        //         var final_total = total_amount + total_amount * (tax / 100);

        //     } else {
        //         var final_total = total_amount;
        //     }
        //     $('#sub_total').val(total_amount.toFixed(2));

        //     $('#total_gst1').val(total_tax.toFixed(2));

        //     $('#total_amount1').val(final_total.toFixed(2));
        // }

        // function totalGSTAmount() {
        //     var total_amount = parseFloat($('#sub_total').val());
        //     var tax = parseFloat($("#total_gst1 option:selected").text());
        //     var total = total_amount + total_amount * (tax / 100);
        //     $('#total_amount1').val(total);
        // }
        // jQuery("#project_id").change(function() {

        //     jQuery.get(base_url + "/get_customer_address/" + jQuery(this).val(), function(data, status) {
        //         jQuery('#customer_address').html(data);
        //     });
        // });
        // function get_type(id){
        //     var total = 0;
        //     var total_tax = 0;
        //     var final_total = 0;
        //     var total_amount = 0;

        //     var type = $("#type_id_"+id+" option:selected").text();
        //     var cost=$("#cost"+id).val();
        //     if(type == "Select Type" ||  type == "Addition"){
        //         $("#amount"+id).val("+" + cost)
        //     }else{
        //         $("#amount"+id).val("-" + cost)
        //     }

        //     $('#vendor_items_table1 > tr').each(function() {

        //         total_amount += parseFloat($(this).find('input[name="amount[]"]').val());

        //     });

        //     var tax = parseFloat($("#total_gst1 option:selected").text());
        //     if (tax > 0) {
        //         var final_total = total_amount + total_amount * (tax / 100);

        //     } else {
        //         var final_total = total_amount;
        //     }
        //     $('#sub_total').val(total_amount.toFixed(2));

        //     $('#total_gst1').val(total_tax.toFixed(2));

        //     $('#total_amount1').val(final_total.toFixed(2));
        // }

        function formatDate(d) {
            if (!d) return '';

            const dt = new Date(d);
            if (isNaN(dt.getTime())) return d;

            const day = String(dt.getDate()).padStart(2, '0');
            const month = String(dt.getMonth() + 1).padStart(2, '0');
            const year = dt.getFullYear();

            return `${day}/${month}/${year}`;
        }

        function getpayschedule(sel) {
            const saleorderId = $(sel).val();
            $('#itemsInputs').empty();

            // clear dropdown and show loading
            const $terms = $('#pay_schedule');
            $terms.html('<option value="">Loading...</option>');

            if (!saleorderId) {
                $terms.html('<option value="">Select Payment Schedule</option>');
                return;
            }

            // Use a URL helper if your app is not at site root:
            const url = `{{ url('invoice/saleorder') }}/${saleorderId}/payment-schedules`;

            $.get(url)
                .done(function(data) {
                    if (!Array.isArray(data) || data.length === 0) {
                        $terms.html('<option value="">No payment schedules found</option>');
                        return;
                    }

                    let options = '<option value="">Select Payment Schedule</option>';

                    data.forEach(function(item) {
                        // Build visible text: amount - percentage% - payment_date
                        const amt = (item.amount !== null && item.amount !== undefined) ?
                            Number(item.amount).toFixed(2) :
                            '-';
                        const pct = item.amount_percentage !== null && item.amount_percentage !== undefined ?
                            item.amount_percentage :
                            '-';
                        const date = formatDate(item.payment_date);

                        const text = `Amount ${amt} - ${pct}% - Date ${date}`;

                        // option value can be the schedule id (or the entire JSON string if you prefer)
                        options += `<option value="${item.id}">${text}</option>`;
                    });

                    $terms.html(options);
                })
                .fail(function(xhr) {
                    console.error(xhr);
                    $terms.html('<option value="">Error loading schedules</option>');
                })
                .always(function() {
                    // after schedules fetched (or failed), fetch items too
                    getSaleOrderItems(saleorderId);
                });
        }

        function getSaleOrderItems(saleorderId) {
            const $tbody = $('#saleorderItemsTableBody');
            const url = `{{ url('invoice/saleorder') }}/${saleorderId}/items`;

            // show loading row
            $tbody.html('<tr><td colspan="7" class="text-center">Loading items...</td></tr>');
            $('#saleorderGrandTotal').text('0.00');

            $.get(url)
                .done(function(res) {
                    // 👇 handle "no products found"
                    if (!res.items || res.items.length === 0) {
                        $tbody.html(`
                    <tr>
                        <td colspan="7" class="text-center text-danger text-muted fw-semibold">
                            ${res.message ?? 'No Products found for this sale order'}
                        </td>
                    </tr>
                `);
                        $('#saleorderGrandTotal').text('0.00');
                        return;
                    }

                    populateSaleOrderItems(res.items);
                })
                .fail(function() {
                    $tbody.html('<tr><td colspan="7" class="text-center text-danger">Error loading items</td></tr>');
                });
        }

        function escapeAttr(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function populateSaleOrderItems(items) {
            const $tbody = $('#saleorderItemsTableBody');
            const $inputsContainer = $('#itemsInputs');

            if (!Array.isArray(items) || items.length === 0) {
                $tbody.html('<tr><td colspan="7" class="text-center">No items found for this sale order.</td></tr>');
                $('#saleorderGrandTotal').text('0.00');
                return;
            }

            let rows = '';
            let grandTotal = 0;
            let hiddenInputs = '';

            items.forEach(function(item, idx) {
                const unitPrice = (item.unit_price !== null && item.unit_price !== undefined) ? Number(item
                    .unit_price).toFixed(2) : '0.00';
                const qty = (item.qty !== null && item.qty !== undefined) ? Number(item.qty) : 0;
                const total = (item.total_price !== null && item.total_price !== undefined) ?
                    Number(item.total_price) :
                    (Number(item.unit_price || 0) * qty);

                grandTotal += Number(total);

                rows += `<tr>
                <td>${idx + 1}</td>
                <td>${escapeHtml(item.product_name)}</td>
                <td>${escapeHtml(item.product_description || '')}</td>
                <td>${escapeHtml(item.uom || '')}</td>
                <td class="text-end">${Number(unitPrice).toFixed(2)}</td>
                <td class="text-end">${qty}</td>
                <td class="text-end">${Number(total).toFixed(2)}</td>
            </tr>`;

                // build structured hidden inputs so Laravel receives items[idx][field]
                // use idx as numeric index (0,1,2...) — you can switch to any key
                const i = idx;
                hiddenInputs +=
                    `<input type="hidden" name="items[${i}][product_name]" value="${escapeAttr(item.product_name)}">`;
                hiddenInputs +=
                    `<input type="hidden" name="items[${i}][product_description]" value="${escapeAttr(item.product_description || '')}">`;
                hiddenInputs +=
                    `<input type="hidden" name="items[${i}][uom]" value="${escapeAttr(item.uom || '')}">`;
                hiddenInputs +=
                    `<input type="hidden" name="items[${i}][unit_price]" value="${escapeAttr(Number(unitPrice).toFixed(2))}">`;
                hiddenInputs += `<input type="hidden" name="items[${i}][qty]" value="${escapeAttr(qty)}">`;
                hiddenInputs +=
                    `<input type="hidden" name="items[${i}][total_price]" value="${escapeAttr(Number(total).toFixed(2))}">`;
            });

            $tbody.html(rows);
            $('#saleorderGrandTotal').text(Number(grandTotal).toFixed(2));
            // inject hidden inputs into form
            $inputsContainer.html(hiddenInputs);
        }

        // small helper to prevent HTML injection (safe rendering)
        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
        $(document).ready(function() {

            // When invoice date is chosen
            $('#invoice_date').on('change', function() {
                let dateStr = $(this).val();
                if (!dateStr) return;

                dateStr = dateStr.replace(/\//g, "-");

                let parts = dateStr.split("-");
                if (parts.length !== 3) return;

                let formatted = `${parts[2]}-${parts[1]}-${parts[0]}`;
                let dateObj = new Date(formatted);

                if (isNaN(dateObj.getTime())) return;

                let mysql = dateObj.toISOString().slice(0, 10);
                $("#invoice_date_mysql").val(mysql);

                calculateDueDate();
            });

            // When payment term changes
            $('#terms').on('change', function() {
                calculateDueDate();
            });

            function calculateDueDate() {
                let invoiceDate = $("#invoice_date").val();
                let termText = $("#terms option:selected").text(); // e.g. "30 Days"

                if (!invoiceDate || !termText) return;

                // Extract only numbers → "30"
                let days = parseInt(termText.match(/\d+/));
                if (isNaN(days)) return;

                invoiceDate = invoiceDate.replace(/\//g, "-");

                let parts = invoiceDate.split("-");
                if (parts.length !== 3) return;

                let formatted = `${parts[2]}-${parts[1]}-${parts[0]}`;
                let date = new Date(formatted);

                if (isNaN(date.getTime())) return;

                date.setDate(date.getDate() + days);

                let dd = String(date.getDate()).padStart(2, '0');
                let mm = String(date.getMonth() + 1).padStart(2, '0');
                let yyyy = date.getFullYear();

                $("#due_date").val(`${dd}-${mm}-${yyyy}`);
                $("#bill_due_date_add_edit").val(`${dd}-${mm}-${yyyy}`);
            }

        });
    </script>
    <script>
        window.PRODUCTS = @json($products);
        window.GST = @json($gstList);
        window.invoice_items = @json($invoice_items);
    </script>
