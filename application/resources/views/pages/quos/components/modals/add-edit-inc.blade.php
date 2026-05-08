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

    /* remove this if no need slider */
    .horizontal-scroll-wrapper {
        overflow-x: auto;
        white-space: nowrap;
        padding-bottom: 10px;
    }

    #products_table {
        min-width: 1200px;
        /* Increase width if you want more spacing */
    }

    #products_table input,
    #products_table select,
    #products_table span {
        min-width: 200px;
        /* Make all fields large */
    }

    body .select2-container--bootstrap .select2-selection--single .select2-selection__arrow b {
        right: 0 !important;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <!--client-->
        {{-- @if (config('visibility.task_modal_project_option')) --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Company *
            </label>
            <div class="col-sm-12 col-lg-9">
                <select name="company_id" id="company_id" class="form-control form-control-sm ">
                    {{-- @if ($quotation) --}}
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
                <select name="bill_clientid" id="bill_clientid"
                    class="clients_and_projects_toggle form-control form-control-sm js-select2-basic-search-modal select2-hidden-accessible"
                    data-projects-dropdown="bill_projectid" data-feed-request-type="clients_projects"
                    data-ajax--url="{{ url('/') }}/feed/company_names">
                </select>
                <!--select2 basic search-->
                {{-- </select> --}}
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
        {{-- @dd($estimate); --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label"> Quotation Subject Title*</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm" autocomplete="off" name="q_title"
                    value="{{ $estimate->q_title ?? '' }}" autocomplete="off">
                <!-- <input class="mysql-date" type="hidden" id="bill_expiry_date_add_edit" name="bill_expiry_date" -->
                <!-- value="{{ $estimate->bill_expiry_date ?? '' }}"> -->
            </div>
        </div>

        <!--estimate date-->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Quotation Date*</label>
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
                class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.expiry_date')) }}*</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm pickadate" autocomplete="off"
                    name="bill_expiry_date_add_edit"
                    value="{{ runtimeDatepickerDate($estimate->bill_expiry_date ?? '') }}" autocomplete="off">
                <input class="mysql-date" type="hidden" id="bill_expiry_date_add_edit" name="bill_expiry_date"
                    value="{{ $estimate->bill_expiry_date ?? '' }}">
            </div>
        </div>
        @if (isset($quotation))
            <input type="hidden" value="{{ $quotation->quotation_id }}" name='rev'>
        @endif
        {{-- //--------------------------------------- Testing ---------------------------------------------// --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 control-label">Products</label>

            <div class="col-sm-12 col-lg-12">
                <div class="horizontal-scroll-wrapper">
                    <table class="table table-sm" id="products_table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>UOM</th>
                                <th>HSCN code</th>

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
                                <td colspan="6" class="text-right">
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
                                <td colspan="6" class="text-right">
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
                                <td colspan="6" class="text-right">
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
                                <td colspan="6" class="text-right"><b>Grand Total</b></td>
                                <td>
                                    <input type="text" id="grand_total" class="form-control form-control-sm"
                                        readonly>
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
        </div>

        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 control-label required">
                Quotation Amount*
            </label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" id="quotationAmountQuox" name="quotation_amount"
                    class="form-control form-control-sm" readonly>
            </div>
        </div>


        {{-- PAYMENT SCHEDULE --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 control-label col-form-label">
                Payment Schedule
            </label>
            <div class="col-sm-12 col-lg-9">
                <table class="table table-sm" id="payment_schedule_table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Amount %</th>
                            <th>Amount</th>
                            <th>Discription</th>
                            <th>Milestone</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- rows added dynamically --}}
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
                <input type="text" class="form-control form-control-sm " autocomplete="off" id="p_id_add"
                    name="site_address" value="{{ $estimate->site_address ?? '' }}" autocomplete="off">
                <!-- <input class="mysql-date" type="hidden" id="bill_expiry_date_add_edit" name="bill_expiry_date" -->
                <!-- value="{{ $estimate->bill_expiry_date ?? '' }}"> -->
            </div>
        </div>

        <!--PIC Name-->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">PIC Name</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm " autocomplete="off" id="p_id_name"
                    name="pic_name" value="{{ $estimate->pic_name ?? '' }}" autocomplete="off">
                <!-- <input class="mysql-date" type="hidden" id="bill_expiry_date_add_edit" name="bill_expiry_date" -->
                <!-- value="{{ $estimate->bill_expiry_date ?? '' }}"> -->
            </div>
        </div>

        <!--PIC Contact-->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">PIC Contact</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm " autocomplete="off" id="p_id_contact"
                    name="pic_contact" value="{{ $estimate->pic_contact ?? '' }}" autocomplete="off">
                <!-- <input class="mysql-date" type="hidden" id="bill_expiry_date_add_edit" name="bill_expiry_date" -->
                <!-- value="{{ $estimate->bill_expiry_date ?? '' }}"> -->
            </div>
        </div>

        <!--PIC Email-->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">PIC Email</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm " autocomplete="off" id="p_id_email"
                    name="pic_email" value="{{ $estimate->pic_email ?? '' }}" autocomplete="off">
                <!-- <input class="mysql-date" type="hidden" id="bill_expiry_date_add_edit" name="bill_expiry_date" -->
                <!-- value="{{ $estimate->bill_expiry_date ?? '' }}"> -->
            </div>
        </div>
        <input type="hidden" id="task_client_visibility" name="task_client_visibility" value="on" />
        <!--estimate category-->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Status</label>
            <div class="col-sm-12 col-lg-9">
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
        <div class="spacer row">
            <div class="col-sm-12 col-lg-8">
                <span class="title">{{ cleanLang(__('lang.additional_information')) }}</span class="title">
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
                    <textarea id="bill_notes" name="bill_exclution" class="tinymce-textarea">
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
                   <p><strong>1.0 Brief description of the company:</strong></p>
                   @if (isset($quotation->q_notes))
{!! $quotation->q_notes !!}
@else
<p>Welcome to <strong>Upasana Associates</strong>, a leading provider of value-added industrial Fabrication, Erection, and Mechanical and Electrical Maintenance services. With a strong commitment to creating successful partnerships with our customers, we strive to exceed their expectations and build lasting relationships based on trust and exceptional performance.</p>

<p>Our journey began in <strong>December 2014</strong> with a humble team of 100+ skilled workmen. Since then, we have proudly undertaken and successfully completed projects for renowned clients like <strong>Aditya Birla Aluminum Company</strong> and <strong>South Eastern Coal Limited</strong>. Our expertise extends to various big-scale industries, including <strong>Aluminium</strong>, <strong>Steel</strong>, <strong>Refinery</strong>, <strong>Cement</strong>, <strong>Gas</strong>, <strong>Oil</strong>, and <strong>Coal Mines</strong>.</p>

<p>In a dynamic business environment marked by rising prices, labor shortages, tough competition, and stringent regulations, we embrace challenges with confidence. Our dedicated team’s devotion and hard work drive us to achieve industry-leading <strong>‘process excellence’</strong> that ensures timely project delivery without compromising on quality.</p>

<p>It’s our ability to execute projects successfully not just at any time but every time, that makes our organization stand out. We believe in long-term association with a proactive approach with our internal and external customers.</p>

<p><strong>UPASANA ASSOCIATE</strong> has scaled to new heights with the combined force of innovation, adaptation of new technology, and the collective skills of its committed workforce. In a short period, <strong>UPASANA ASSOCIATE</strong> has proved its mettle by getting associated with the big and renowned organizations, bagged contracts, and successfully accomplished the tasks.</p>

<p>At <strong>UPASANA ASSOCIATE</strong>, we are not just about completing projects; we are committed to providing unparalleled service and creating value for our clients. With a focus on innovation, quality, and customer satisfaction, we are poised to redefine the standards in the <strong>Engineering Procurement and Construction</strong> industry.</p>
@endif
                      </textarea>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-12 text-left control-label col-form-label"> Company Scope</label>
                <div class="col-12">
                    <textarea id="bill_notes" name="scope" class="tinymce-textarea">
@if (isset($quotation->scoop))
{!! $quotation->scoop !!}
@else
<p><strong>1. Our Scope of work & services (by Upasana Associate):</strong></p>
                            <ul>
                                <li>a. All risk insurance for our workmen and equipment only.</li>
                                <li>b. General tools and equipment such as spanners, hammers, ropes, etc. are necessary for maintenance.</li>
                                <li>c. Removal of all waste, scrap, remaining material resulting from delivery.</li>
                                <li>d. Works execution as per <strong>HINDALCO</strong>’s rules & regulations for a satisfactory, safe, and efficient work.</li>
                                <li>e. Provide qualified experienced manpower and supervisor for mentioned work.</li>
                                <li>f. Safety appliances for satisfactory, safe & efficient installation work.</li>
                                <li>g. Work will be done in <strong>HIL supervision</strong> and certified by them only.</li>
                            </ul>

                            <p><strong>2. Scope of work / Supply & Services by HINDALCO:</strong></p>
                            <ul>
                                <li>A. Final job certification is within the client's scope.</li>
                                <li>B. Required hydra crane and truck trailer will be in the client's scope.</li>
                                <li>C. Required consumable will be in client's scope.</li>
                            </ul>
@endif
                              </textarea>
                </div>
            </div>

            <!--terms-->
            <div class="form-group row">
                <label class="col-12 text-left control-label col-form-label">{{ cleanLang(__('lang.terms')) }}</label>
                <div class="col-12">
                    <textarea id="bill_terms" name="bill_terms" class="tinymce-textarea">
@if (isset($quotation->term_condition))
{!! $quotation->term_condition !!}
@else
@if (isset($page['section']) && $page['section'] == 'create')
{{ config('system.settings_estimates_default_terms_conditions') }}
@else
{{ $estimate->bill_terms ?? '' }}
@endif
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
        window.items = @json($items);
        window.payment_schedule = @json($payment_schedule);
        // window.NXSaleorderPaymentScheduleLoad(payment_schedule);
    </script>
    <script></script>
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
        });
        recalc();
    </script>
    <script>
        setTimeout(function() {

            let $company = $('#company_id');

            if ($company.length && !$company.val()) {

                $company.val(1).trigger('change'); // trigger change event
                loadAddressDetails(); // force address load

            }

        }, 300);
    </script>
@endpush
