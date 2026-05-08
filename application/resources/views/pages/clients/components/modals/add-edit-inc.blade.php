<!--modal-->
<div class="row" id="js-trigger-clients-modal-add-edit" data-payload="{{ $page['section'] ?? '' }}">
    <div class="col-lg-12">

        @if (isset($page['section']) && $page['section'] == 'edit' && $client->cust_type == 1)
            <input type="hidden" name="cust_type" id="cust_type" value="{{ $client->cust_type }}">
            <div class="form-group row">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Customer Code</label>
                <div class="col-sm-12 col-lg-9">
                    <input type="number" class="form-control form-control-sm" id="cust_code" name="customer_code"
                        placeholder="" value="{{ $client->cust_code1 ?? ' ' }}">
                </div>
            </div>
            <div class="form-group row ">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Customer Name*</label>
                <div class="col-sm-12 col-lg-9">
                    <input type="text" class="form-control form-control-sm" id="first_name" name="first_name"
                        placeholder="" value="{{ $client->f_name ?? ' ' }}">
                </div>
            </div>
            <div class="form-group row">
                <label
                    class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.email_address')) }}</label>
                <div class="col-sm-12 col-lg-9">
                    <input type="text" class="form-control form-control-sm" id="email" name="cu_email"
                        placeholder="" value="{{ $client->u_email ?? ' ' }}">
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label ">Contact Number</label>
                <div class="col-sm-12 col-lg-9">
                    <input type="text" class="form-control form-control-sm" id="mobile_no" name="cu_mobile_no"
                        placeholder="" value="{{ $client->client_phone ?? ' ' }}">
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Credit Limit</label>
                <div class="col-sm-12 col-lg-9">
                    <input class="form-control form-control-sm" id="credit_term" name="cu_credit_term" placeholder=""
                        value="{{ $client->credit_term ?? ' ' }}">
                </div>
            </div>
            <div class="form-group row ">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Currency</label>
                <div class="col-sm-12 col-lg-9">
                    <?php $currency = DB::table('xin_currencies')->get();
                    ?>
                    <select class="form-control" name="cu_currency">
                        <option>Select</option>
                        <?php foreach($currency as $cur){?>
                        <option value="{{ $cur->currency_id }}"
                            {{ runtimePreselected($cur->currency_id, $client->currency ?? '') }}> {{ $cur->name }}
                            ({{ $cur->symbol }}) </option>
                        <?php }?>
                    </select>
                </div>
            </div>
        @endif

        @if (isset($page['section']) && $page['section'] == 'edit' && $client->cust_type == 0)
            <input type="hidden" name="cust_type" id="cust_type" value="{{ $client->cust_type }}">
            <div class="form-group row">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Customer Code</label>
                <div class="col-sm-12 col-lg-9">
                    <input type="number" class="form-control form-control-sm" id="cust_code" name="customer_code"
                        placeholder="" value="{{ $client->cust_code1 ?? ' ' }}">
                </div>
            </div>
            <div class="form-group row ">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Company Name*</label>
                <div class="col-sm-12 col-lg-9">
                    <input type="text" class="form-control form-control-sm" id="client_company_name"
                        name="client_company_name" placeholder="" value="{{ $client->client_company_name ?? ' ' }}">
                </div>
            </div>


            {{-- <div class="form-group row">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Company UEN </label>
                <div class="col-sm-12 col-lg-9">
                    <input type="text" class="form-control form-control-sm" id="com_uen" name="com_uen"
                        placeholder="" value="{{ $client->com_uen ?? '' }}">
                </div>
            </div> --}}
            <div class="form-group row">
                <label
                    class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.email_address')) }}</label>
                <div class="col-sm-12 col-lg-9">
                    <input type="text" class="form-control form-control-sm" id="email" name="c_email"
                        placeholder="" value="{{ $client->u_email ?? ' ' }}">
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label ">Contact Number</label>
                <div class="col-sm-12 col-lg-9">
                    <input type="text" class="form-control form-control-sm" id="c_mobile_no" name="mobile_no"
                        placeholder="" value="{{ $client->client_phone ?? ' ' }}">
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Credit Limit</label>
                <div class="col-sm-12 col-lg-9">
                    <input class="form-control form-control-sm" id="credit_term" name="c_credit_term" placeholder=""
                        value="{{ $client->credit_term ?? ' ' }}">
                </div>
            </div>
            <div class="form-group row ">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Currency</label>
                <div class="col-sm-12 col-lg-9">
                    <?php $currency = DB::table('xin_currencies')->get();
                    ?>
                    <select class="form-control" name="c_currency">
                        <option value="">Select</option>
                        <?php foreach($currency as $cur){?>
                        <option value="{{ $cur->currency_id }}"
                            {{ runtimePreselected($cur->currency_id, $client->currency ?? '') }}> {{ $cur->name }}
                            ({{ $cur->symbol }}) </option>
                        <?php }?>
                    </select>
                </div>
            </div>
        @endif

        <!--contact section-->
        @if (isset($page['section']) && $page['section'] == 'create')
            <div class="form-group row">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Customer Type</label>
                <div class="col-sm-12 col-lg-9">
                    <select class="form-control form-control-sm" name="cust_type" id="customer">

                        <option value="0">Company</option>
                        <option value="1" selected>Individual</option>
                    </select>
                </div>
            </div>
            {{-- <div class="form-group row">
                <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Customer Code</label>
                <div class="col-sm-12 col-lg-9">
                    <input type="number" class="form-control form-control-sm" id="cust_code" name="customer_code"
                        placeholder="">
                </div>
            </div> --}}

            <div name="Company" id="Company" style="display:none">
                <div class="form-group row ">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Company
                        Type</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="client_company_Type"
                            name="client_company_Type" placeholder="">
                    </div>
                </div>
                <div class="form-group row ">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Company
                        GST</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="client_company_gst"
                            name="client_company_gst" placeholder="">
                    </div>
                </div>
                <div class="form-group row ">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Company
                        Name*</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="client_company_name"
                            name="client_company_name" placeholder="">
                    </div>
                </div>


                {{-- <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Company UEN </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="com_uen" name="com_uen"
                            placeholder="" value="{{ $client->com_uen ?? '' }}">
                    </div>
                </div> --}}
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.email_address')) }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="email" name="c_email"
                            placeholder="">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label ">Contact Number*</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="c_mobile_no" name="mobile_no"
                            placeholder="">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Credit Limit</label>
                    <div class="col-sm-12 col-lg-9">
                        <input class="form-control form-control-sm" id="credit_term" name="c_credit_term"
                            placeholder="">
                    </div>
                </div>
                <div class="form-group row ">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Currency</label>
                    <div class="col-sm-12 col-lg-9">
                        <?php $currency = DB::table('xin_currencies')->get();
                        ?>
                        <select class="form-control" name="c_currency">
                            <option value="">Select</option>
                            <?php foreach($currency as $cur){?>
                            <option value="{{ $cur->currency_id }}"> {{ $cur->name }} ({{ $cur->symbol }})
                            </option>
                            <?php }?>
                        </select>
                    </div>
                </div>
                <!-- Billing Address (Optional) -->

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Address
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_street"
                            name="billing[street]" placeholder="Street Address">
                    </div>
                </div>

                {{-- <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Unit Number
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_unit"
                            name="billing[p_unit]" placeholder="Unit / Apartment">
                    </div>
                </div> --}}

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        City
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_city"
                            name="billing[city]" placeholder="City">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        State
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_state"
                            name="billing[state]" placeholder="State">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 col-form-label text-left">
                        Country
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <select class="select2-basic select2-selection form-control form-control-sm"
                            id="billing_country" name="billing[country]" data-placeholder="Country">
                            <option></option>
                            @include('misc.country-list')
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Postal Code
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_zipcode"
                            name="billing[zipcode]" placeholder="Postal Code">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Person Incharge
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_pi"
                            name="billing[p_i]" placeholder="Person Incharge Name">
                    </div>
                </div>

                {{-- <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Person Email
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="email" class="form-control form-control-sm" id="billing_p_email"
                            name="billing[p_email]" placeholder="Person Email">
                    </div>
                </div> --}}

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Person Contact
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_p_contact"
                            name="billing[p_contact]" placeholder="Person Contact Number">
                    </div>
                </div>

            </div>
            <div name="Customer" id="Customer">
                <div class="form-group row ">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Individual
                        Type</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="type"
                            name="Individual_type" placeholder="">
                    </div>
                </div>
                <div class="form-group row ">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Customer
                        Name*</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="first_name" name="first_name"
                            placeholder="">
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.email_address')) }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="email" name="cu_email"
                            placeholder="">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label ">Contact Number*</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="mobile_no"
                            name="cu_mobile_no" placeholder="">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Credit Limit</label>
                    <div class="col-sm-12 col-lg-9">
                        <input class="form-control form-control-sm" id="credit_term" name="cu_credit_term"
                            placeholder="">
                    </div>
                </div>
                <div class="form-group row ">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Currency</label>
                    <div class="col-sm-12 col-lg-9">
                        <?php $currency = DB::table('xin_currencies')->get();
                        ?>
                        <select class="form-control" name="cu_currency">
                            <option value="">Select</option>
                            <?php foreach($currency as $cur){?>
                            <option value="{{ $cur->currency_id }}"> {{ $cur->name }} ({{ $cur->symbol }})
                            </option>
                            <?php }?>
                        </select>
                    </div>
                </div>
                <!-- Billing Address (Optional) -->

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Address
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_street"
                            name="billing[street]" placeholder="Street Address">
                    </div>
                </div>

                {{-- <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Unit Number
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_unit"
                            name="billing[p_unit]" placeholder="Unit / Apartment">
                    </div>
                </div> --}}

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        City
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_city"
                            name="billing[city]" placeholder="City">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        State
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_state"
                            name="billing[state]" placeholder="State">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 col-form-label text-left">
                        Country
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <select class="select2-basic select2-selection form-control form-control-sm"
                            id="billing_country" name="billing[country]" data-placeholder="Country">
                            <option></option>
                            @include('misc.country-list')
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Postal Code
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_zipcode"
                            name="billing[zipcode]" placeholder="Postal Code">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Person Incharge
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_pi"
                            name="billing[p_i]" placeholder="Person Incharge Name">
                    </div>
                </div>

                {{-- <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Person Email
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="email" class="form-control form-control-sm" id="billing_p_email"
                            name="billing[p_email]" placeholder="Person Email">
                    </div>
                </div> --}}

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Person Contact
                    </label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="billing_p_contact"
                            name="billing[p_contact]" placeholder="Person Contact Number">
                    </div>
                </div>

            </div>




            <div class="line"></div>
        @endif
        <!--contact section-->



        <!--notes-->
        <div class="row">
            <div class="col-12">
                <div><small><strong>* {{ cleanLang(__('lang.required')) }}</strong></small></div>
            </div>
        </div>
    </div>
</div>


<script>
    $("#customer").on("change", function(e) {
        e.preventDefault();
        var a = $(this).val();
        if (a == 1) {
            $('#Company').css("display", "none")
            $('#Customer').css("display", "block")
            // $(".c_name").css("display","block")
        } else {
            $('#Company').css("display", "block")
            $('#Customer').css("display", "none")
            // $(".c_name").css("display","none")
        }
        // $("#" + $(this).val()).show();

    })
</script>
