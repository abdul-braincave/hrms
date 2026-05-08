<style>
    .input-wrapper {
        position: relative;
    }

    .input-wrapper label {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        font-size: 12px;
        color: #292929;
        pointer-events: none;
    }

    .input-wrapper input {
        padding-left: 60px;
    }
</style>
<div class="row" id="ajaxSaleorderLoader" data-url="" data-ajax-type="GET" data-skip-dom="yes">
    <div class="col-lg-12" id="saleorder_form_wrapper">
        <!--client-->
        {{-- @if (config('visibility.task_modal_project_option')) --}}
        <div class="form-group row">
            {{-- <button id="ajaxSaleorderLoader" data-url="" data-ajax-type="GET" data-progress-bar="hidden" style="display:none"></button> --}}
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Quotations
            </label>

            <div class="col-sm-12 col-lg-9">
                <select name="quotation_id" id="quox_id" class="form-control form-control-sm">
                    <option value="">Select Quotation</option>
                    @foreach ($quotation_list as $quo)
                        <option value="{{ $quo->quotation_id }}">
                            {{ $quo->quotation_no }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group row">
            {{-- <button id="ajaxSaleorderLoader" data-url="" data-ajax-type="GET" data-progress-bar="hidden" style="display:none"></button> --}}
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Purchase Order
            </label>

            <div class="col-sm-12 col-lg-9">
                <select name="purchase_id" id="pox_id" class="form-control form-control-sm">
                    <option value="">Select purchase</option>
                    @foreach ($purchase_list as $quo)
                        <option value="{{ $quo->id }}">
                            {{ $quo->po_no }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Sale Order For *
            </label>
            <div class="col-sm-12 col-lg-9">
                <select name="company_id" id="company_id_quox" class="form-control form-control-sm ">
                    <option value="">Select Company</option>
                    @foreach ($company_list as $company)
                        <option value="{{ $company->company_id }}">
                            {{ $company->trading_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div id="company_address_box" class="mt-2 mb-2 text-muted small card" style="display:none;"></div>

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
        <div id="customer_address_box" class="mt-2 mb-2 text-muted small card" style="display:none;"></div>
        <!--projects-->
        <!-- <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.project')) }}</label>
            <div class="col-sm-12 col-lg-9">
                <select class="select2-basic form-control form-control-sm" id="bill_projectid" name="bill_projectid"
                    disabled>
                </select>
            </div>
        </div> -->
        {{-- @endif --}}
        <!--Quotation Subject Title-->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label"> Sale Order Subject Title</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm" autocomplete="off" id="quox_title"
                    name="q_title" value="" autocomplete="off">
                {{-- {{ $estimate->q_title ?? '' }} --}}
                <!-- <input class="mysql-date" type="hidden" id="bill_expiry_date_add_edit" name="bill_expiry_date" -->
                {{-- <!-- value="{{ $estimate->bill_expiry_date ?? '' }}"> --> --}}
            </div>
        </div>
        <!--estimate date-->


        <!--estimate date-->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Sale order Date*</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control  form-control-sm pickadate" autocomplete="off"
                    name="bill_date_add_edit" value="{{ runtimeDatepickerDate($estimate->bill_date ?? '') }}"
                    autocomplete="off">
                <input class="mysql-date" type="hidden" name="bill_date" id="bill_date_add_edit"
                    value="{{ $estimate->bill_date ?? '' }}">
            </div>
        </div>

        <!--expirey date-->
        <div class="form-group row">
            <label
                class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.expiry_date')) }}
                *</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm pickadate" autocomplete="off"
                    name="bill_expiry_date_add_edit"
                    value="{{ runtimeDatepickerDate($estimate->bill_expiry_date ?? '') }}" autocomplete="off">
                <input class="mysql-date" type="hidden" id="bill_expiry_date_add_edit" name="bill_expiry_date"
                    value="{{ $estimate->bill_expiry_date ?? '' }}">
            </div>
        </div>
        {{-- <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Product Name</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm" autocomplete="off" name="product_name"
                    id="product_name" value="" autocomplete="off">
                pickadate
            </div>
        </div> --}}
        {{-- //--------------------------------------- Testing ---------------------------------------------// --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 control-label">Products *</label>

            <div class="col-sm-12 col-lg-12">

                <table class="table table-sm" id="products_table">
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

                    <tbody></tbody>

                    <tfoot>
                        <tr id="cgst_row">
                            <td colspan="5" class="text-right">
                                <b>CGST <small id="cgst_percent"></small></b>
                            </td>
                            <td>
                                <div class="input-wrapper">
                                    <label>SGST %</label>
                                    <input type="text" id="cgst_amount" class="form-control form-control-sm"
                                        readonly>
                                </div>
                            </td>
                        </tr>

                        <tr id="sgst_row">
                            <td colspan="5" class="text-right">
                                <b>SGST <small id="sgst_percent"></small></b>
                            </td>
                            <td>
                                <div class="input-wrapper">
                                    <label>SGST %</label>
                                    <input type="text" id="sgst_amount" class="form-control form-control-sm"
                                        readonly>
                                </div>
                            </td>
                        </tr>

                        <tr id="igst_row" style="display:none;">
                            <td colspan="5" class="text-right">
                                <b>IGST <small id="igst_percent"></small></b>
                            </td>
                            <td>
                                <div class="input-wrapper">
                                    <label>IGST %</label>
                                    <input type="text" id="igst_amount" class="form-control form-control-sm"
                                        readonly>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="5" class="text-right"><b>Grand Total</b></td>
                            <td>
                                <input type="text" id="grand_total" class="form-control form-control-sm" readonly>
                            </td>
                        </tr>
                    </tfoot>

                </table>

                <input type="hidden" name="products_json" id="products_json">

                <button type="button" id="addProductRow" class="btn btn-sm btn-danger mb-2">
                    + Add Product
                </button>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Sale Order
                Amount </label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" id="saleOrderAmountQuox" class="form-control form-control-sm"
                    autocomplete="off" name="sale_order_amount" value="" autocomplete="off">
                {{-- <input class="mysql-date" type="hidden" name="bill_date" id="bill_date_add_edit"
                    value=""> --}}
                {{-- {{ $estimate->bill_date ?? '' }} pickadate --}}
                {{-- {{ runtimeDatepickerDate($estimate->bill_date ?? '') }} --}}
            </div>
        </div>

        {{-- PAYMENT SCHEDULE --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 control-label col-form-label">
                Payment Schedule *
            </label>
            <div class="col-sm-12 col-lg-9">
                <table class="table table-sm" id="payment_schedule_table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Amount %</th>
                            <th>Amount</th>
                            {{-- <th>Date</th> --}}
                            <th>Discription</th>
                            <th>Milestone</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="text-danger text-right">
                                <small id="ps_warning" style="display:none;"></small>
                            </td>
                            <td class="text-right"><strong>Grand Total</strong></td>
                            <td>
                                <input type="text" id="ps_grand_total" class="form-control form-control-sm"
                                    readonly>
                            </td>
                            <td colspan="1"></td>
                        </tr>
                    </tfoot>

                </table>

                <button type="button" id="add_payment_row" class="btn btn-sm btn-danger">
                    + Add
                </button>

                <input type="hidden" name="payment_schedule_json" id="payment_schedule_json">
            </div>
        </div>

        {{-- //--------------------------------------- Testing ---------------------------------------------// --}}
        <!--Project Site Address-->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">PIC Address</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm " autocomplete="off" id="p_id_add_quox"
                    name="site_address" value="" autocomplete="off">
                <!-- <input class="mysql-date" type="hidden" id="bill_expiry_date_add_edit" name="bill_expiry_date" -->
                {{-- <!-- value="{{ $estimate->bill_expiry_date ?? '' }}"> {{ $estimate->site_address ?? '' }} --> --}}
            </div>
        </div>

        <!--PIC Name-->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">PIC Name</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm" autocomplete="off" id="p_id_name_quox"
                    name="pic_name" value="" autocomplete="off">
                <!-- <input class="mysql-date" type="hidden" id="bill_expiry_date_add_edit" name="bill_expiry_date" -->
                {{-- <!-- value="{{ $estimate->bill_expiry_date ?? '' }}{{ $estimate->pic_name ?? '' }}"> --> --}}
            </div>
        </div>

        <!--PIC Contact-->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">PIC Contact</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm " autocomplete="off"
                    id="p_id_contact_quox" name="pic_contact" value="" autocomplete="off">
                <!-- <input class="mysql-date" type="hidden" id="bill_expiry_date_add_edit" name="bill_expiry_date" -->
                {{-- <!-- value="{{ $estimate->bill_expiry_date ?? '' }}{{ $estimate->pic_contact ?? '' }}"> --> --}}
            </div>
        </div>

        <!--PIC Email-->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">PIC Email</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm " autocomplete="off" id="p_id_email_quox"
                    name="pic_email" value="" autocomplete="off">
                <!-- <input class="mysql-date" type="hidden" id="bill_expiry_date_add_edit" name="bill_expiry_date" -->
                {{-- <!-- value="{{ $estimate->bill_expiry_date ?? '' }}{{ $estimate->pic_email ?? '' }}"> --> --}}
            </div>
        </div>
        <input type="hidden" id="task_client_visibility" name="task_client_visibility" value="on" />
        <!--estimate category-->
        <div class="form-group row align-items-center">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Status</label>
            <div class="col-sm-12 col-lg-9 ms-2">
                <select class="select2-basic form-control form-control-sm" id="bill_categoryid"
                    name="bill_categoryid">
                    @foreach (config('settings.quo_statuses') as $key => $value)
                        <option value="{{ $key }}">{{ runtimeLang($key) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="line"></div>

        <!--other details-->
        <div class="spacer row m-2">
            <div class="col-sm-12 col-lg-8">
                <span class="title ">{{ cleanLang(__('lang.additional_information')) }}</span class="title">
            </div>
            <div class="col-sm-12 col-lg-4">
                <div class="switch  text-right">
                    <label>
                        <input type="checkbox" class="js-switch-toggle-hidden-content"
                            data-target="edit_bill_options_toggle">
                        <span class="lever switch-col-light-blue"></span>
                    </label>
                </div>
            </div>
        </div>
        <div class="hidden" id="edit_bill_options_toggle">

            <!--tags-->
            <div class="form-group row">
                <label class="col-12 text-left control-label col-form-label">{{ cleanLang(__('lang.tags')) }}</label>
                <div class="col-12">
                    <select name="tags" id="tags"
                        class="form-control form-control-sm select2-multiple {{ runtimeAllowUserTags() }} select2-hidden-accessible"
                        multiple="multiple" tabindex="-1" aria-hidden="true">
                        <!--array of selected tags-->
                        @if (isset($page['section']) && $page['section'] == 'edit')
                            @foreach ($estimate->tags as $tag)
                                @php $selected_tags[] = $tag->tag_title ; @endphp
                            @endforeach
                        @endif
                        <!--/#array of selected tags-->
                        @foreach ($tags as $tag)
                            <option value="{{ $tag->tag_title }}"
                                {{ runtimePreselectedInArray($tag->tag_title ?? '', $selected_tags ?? []) }}>
                                {{ $tag->tag_title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-12 text-left control-label col-form-label">Exclution</label>
                <div class="col-12">
                    <textarea id="bill_notes_Exclution" name="bill_exclution" class="tinymce-textarea">
                        1) site storage and office are<br><br>
                        2) PE and Authority submissions<br><br>
                        3) BMS, card acess,LSS and smoke detector by client<br><br>
                        4) Any modification and additional works not mentioned in this office</textarea>
                </div>
            </div>
            <!--notes-->
            <div class="form-group row">
                <label class="col-12 text-left control-label col-form-label">Brief of Company</label>
                <div class="col-12">
                    <textarea id="bill_notes" name="bill_notes" class="tinymce-textarea">
                      </textarea>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-12 text-left control-label col-form-label"> Company Scope</label>
                <div class="col-12">
                    <textarea id="bill_notes_Scope" name="scope" class="tinymce-textarea">


                              </textarea>
                </div>
            </div>
            <!--terms-->
            <div class="form-group row">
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
            </div>
            <div class="form-group row">


                <div class="col-12" id="para_container"></div>
                <label class="col-12 text-left control-label col-form-label">
                    Para
                    <button type="button" id="add_para_btn" class="btn btn-sm btn-primary ml-3">Add Para</button>
                </label>
                <input type="hidden" id="para_merged" name="para_merged">
            </div>

        </div>

        <!--source-->
        <input type="hidden" name="source" value="{{ request('source') }}">

        <!--notes-->
        <div class="row">
            <div class="col-12">
                <div><small><strong>* {{ cleanLang(__('lang.required')) }}</strong></small></div>
            </div>
        </div>
    </div>
    <script>
        window.PRODUCTS = @json($products);
        window.GST = @json($gstList);
    </script>
</div>
@push('scripts')
    <script>
        $(document).ready(function() {
            $("#bill_clientid").on("change", function(e) {
                let id = $(this).val();
                $.ajax({
                    url: "{{ route('getDefaultAddress') }}",
                    type: "get",
                    dataType: "json",
                    data: {
                        id: id
                    },
                    success: function(res) {
                        $("#p_id_name").val(res.p_i);
                        $("#p_id_add").val(res.street);

                        $("#p_id_contact").val(res.p_contact);
                        $("#p_id_email").val(res.p_email);
                    }
                })
            });

            // $("#quotation_id").on("change", function(){
            //     alert('selection changed');
            // });
        });

        // $(document).on("change", "#quotation_id", function () {
        //     alert('selection changed');
        // });
    </script>
    {{-- @if ($quotation_details)
    <script>
        // function fillObjects(){
        //     document.getElementById('p_id_name').value = "{{ $quotation_details->pic_name ?? '' }}";
        //     document.getElementById('p_id_email').value = "{{ $quotation_details->pic_email ?? '' }}";
        //     document.getElementById('p_id_contact').value = "{{ $quotation_details->pic_contact ?? '' }}";
        //     document.getElementById('p_id_add').value = "{{ $quotation_details->site_address ?? '' }}";
        //     document.getElementsByName('q_title')[0].value = "{{ $quotation_details->q_title ?? '' }}";
        //     document.getElementsByName('bill_date_add_edit')[0].value = "{{ $quotation_details->amount ?? '' }}";
        // }
    </script>
    @endif --}}
    <script>
        $("form").on("submit", function() {
            tinymce.triggerSave();
        });
        initParaDynamicSystem();
    </script>
@endpush
