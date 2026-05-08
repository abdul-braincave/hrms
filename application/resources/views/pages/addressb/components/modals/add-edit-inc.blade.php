<div class="row">
    <div class="col-lg-12">


        @if (isset($page['section']) && $page['section'] == 'create')

            <input type="hidden" name="clientid" id="clientid" value="{{ $address->client_id ?? '' }}">


            {{-- <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ cleanLang(__('lang.first_name')) }}*</label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm" id="first_name" name="first_name"
                    value="{{ $user->first_name ?? '' }}">
            </div>
        </div> --}}

            <!--billing address section-->
            <div class="spacer row d-none">
                <div class="col-sm-12 col-lg-8">
                    <span class="title">{{ cleanLang(__('lang.billing_address')) }} </span class="title">

                </div>
                <div class="col-sm-12 col-lg-4">
                    <div class="switch  text-right">
                        <label class="required">
                            <input type="checkbox" name="add_client_option_bill_address"
                                id="add_client_option_bill_address" class="js-switch-toggle-hidden-content"
                                data-target="add_client_billing_address_section">
                            <span class="lever switch-col-light-blue"></span>
                        </label>
                    </div>
                </div>
            </div>
            <!--billing address section-->


            <!--billing address section-->
            {{-- <div id="add_client_billing_address_section" class="hiddenn">
                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Same Address as Billing {{ $billingAddress->street }}
                    </label>
                    <div class="col-sm-12 col-lg-9 mt-2">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="same_as_billing" name="same_as_billing"
                                data-street="{{ $billingAddress->street ?? '' }}"
                                data-unit="{{ $billingAddress->p_unit ?? '' }}"
                                data-city="{{ $billingAddress->city ?? '' }}"
                                data-state="{{ $billingAddress->state ?? '' }}"
                                data-country="{{ $billingAddress->country ?? '' }}"
                                data-zip="{{ $billingAddress->zipcode ?? '' }}"
                                data-p_i="{{ $billingAddress->p_i ?? '' }}"
                                data-p_email="{{ $billingAddress->p_email ?? '' }}"
                                data-p_contact="{{ $billingAddress->p_contact ?? '' }}">
                            <label class="form-check-label" for="same_as_billing">Yes</label>

                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ 'Person Incharge' }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="p_i" name="p_i"
                            value="{{ $client->p_i ?? '' }}">
                    </div>
                </div>
                <div class="form-group row d-none">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ 'Email' }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="p_email" name="p_email"
                            value="{{ $client->p_email ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ 'Contact number' }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="p_contact" name="p_contact"
                            value="{{ $client->p_contact ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ 'Address' }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="client_billing_street"
                            name="client_billing_street" value="{{ $client->client_billing_street ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ 'Unit Number' }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="p_contact" name="p_unit"
                            value="{{ $client->p_unit ?? '' }}">
                    </div>
                </div>

                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.city')) }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="client_billing_city"
                            name="client_billing_city" value="{{ $client->client_billing_city ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.state')) }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="client_billing_state"
                            name="client_billing_state" value="{{ $client->client_billing_state ?? '' }}">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="example-month-input"
                        class="col-sm-12 col-lg-3 col-form-label text-left">{{ cleanLang(__('lang.country')) }}</label>
                    <div class="col-sm-12 col-lg-9">
                        @php $selected_country = $client->client_billing_country ?? ''; @endphp
                        <select class="select2-basic form-control form-control-sm" id="client_billing_country"
                            name="client_billing_country">
                            <option></option>
                            @include('misc.country-list')
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ 'Postal Code' }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="client_billing_zip"
                            name="client_billing_zip" value="{{ $client->client_billing_zip ?? '' }}">
                    </div>
                </div>
                <div class="line d-none"></div>
            </div> --}}
            <div id="add_client_billing_address_section" class="hiddenn">

                <!-- Same as Billing Checkbox -->
                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                        Same Address as Billing {{ $billingAddress->street ?? '' }}
                    </label>
                    {{-- @dd($billingAddress) --}}
                    <div class="col-sm-12 col-lg-9 mt-2">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="same_as_billing" name="same_as_billing"
                                data-street="{{ $billingAddress->street ?? '' }}"
                                data-unit="{{ $billingAddress->p_unit ?? '' }}"
                                data-city="{{ $billingAddress->city ?? '' }}"
                                data-state="{{ $billingAddress->state ?? '' }}"
                                data-country="{{ $billingAddress->country ?? '' }}"
                                data-zip="{{ $billingAddress->zipcode ?? '' }}"
                                data-p_i="{{ $billingAddress->p_i ?? '' }}"
                                data-p_email="{{ $billingAddress->p_email ?? '' }}"
                                data-p_contact="{{ $billingAddress->p_contact ?? '' }}">
                            <label class="form-check-label" for="same_as_billing">Yes</label>
                        </div>
                    </div>
                </div>

                <!-- Delivery Fields -->
                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Person
                        Incharge</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="delivery_p_i" name="p_i"
                            value="{{ $client->p_i ?? '' }}">
                    </div>
                </div>

                <div class="form-group row d-none">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Email</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="delivery_p_email" name="p_email"
                            value="{{ $client->p_email ?? '' }}">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Contact
                        number</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="delivery_p_contact"
                            name="p_contact" value="{{ $client->p_contact ?? '' }}">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Address</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="delivery_client_street"
                            name="client_billing_street" value="{{ $client->client_billing_street ?? '' }}">
                    </div>
                </div>

                {{-- <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">Unit
                        Number</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="delivery_p_unit" name="p_unit"
                            value="{{ $client->p_unit ?? '' }}">
                    </div>
                </div> --}}

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">City</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="delivery_city"
                            name="client_billing_city" value="{{ $client->client_billing_city ?? '' }}">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">State</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="delivery_state"
                            name="client_billing_state" value="{{ $client->client_billing_state ?? '' }}">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Country</label>
                    <div class="col-sm-12 col-lg-9">
                        @php $selected_country = $client->client_billing_country ?? ''; @endphp
                        <select class="select2-basic form-control form-control-sm" id="delivery_country"
                            name="client_billing_country">
                            <option></option>
                            @include('misc.country-list')
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">Postal Code</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="delivery_zip"
                            name="client_billing_zip" value="{{ $client->client_billing_zip ?? '' }}">
                    </div>
                </div>

                <div class="line d-none"></div>
            </div>


            <!--billing address section-->

            {{-- this is ee --}}

            <!--shipping address section-->
            @if (config('system.settings_clients_shipping_address') == 'enabled')
                <div class="spacer row d-none">
                    <div class="col-sm-12 col-lg-8">
                        <span class="title">{{ cleanLang(__('lang.shipping_address')) }}</span class="title">
                    </div>
                    <div class="col-sm-12 col-lg-4">
                        <div class="switch  text-right">
                            <label>
                                <input type="checkbox" name="add_client_option_shipping_address"
                                    id="add_client_option_shipping_address" class="js-switch-toggle-hidden-content"
                                    data-target="add_client_shipping_address_section">
                                <span class="lever switch-col-light-blue"></span>
                            </label>
                        </div>
                    </div>
                </div>
            @endif
            <!--shipping address section-->


            <!--shipping address section-->
            @if (config('system.settings_clients_shipping_address') == 'enabled')
                <div id="add_client_shipping_address_section" class="hidden">
                    <div class="form-group row">
                        <label
                            class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.street')) }}</label>
                        <div class="col-sm-12 col-lg-9">
                            <input type="text" class="form-control form-control-sm" id="client_shipping_street"
                                name="client_shipping_street" value="{{ $client->client_shipping_street ?? '' }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label
                            class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.city')) }}</label>
                        <div class="col-sm-12 col-lg-9">
                            <input type="text" class="form-control form-control-sm" id="client_shipping_city"
                                name="client_shipping_city" value="{{ $client->client_shipping_city ?? '' }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label
                            class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.state')) }}</label>
                        <div class="col-sm-12 col-lg-9">
                            <input type="text" class="form-control form-control-sm" id="client_shipping_state"
                                name="client_shipping_state" value="{{ $client->client_shipping_state ?? '' }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label
                            class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ 'Postal Code' }}</label>
                        <div class="col-sm-12 col-lg-9">
                            <input type="text" class="form-control form-control-sm" id="client_shipping_zip"
                                name="client_shipping_zip" value="{{ $client->client_shipping_zip ?? '' }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-month-input"
                            class="col-sm-12 col-lg-3 col-form-label text-left">{{ cleanLang(__('lang.country')) }}</label>
                        <div class="col-sm-12 col-lg-9">
                            @php $selected_country = $client->client_shipping_country ?? ''; @endphp
                            <select class="select2-basic form-control form-control-sm" id="client_shipping_country"
                                name="client_shipping_country">
                                <option></option>
                                @include('misc.country-list')
                            </select>
                        </div>
                    </div>
                    <div class="form-group form-group-checkbox row" id="expense_billable_option">
                        <label
                            class="col-sm-12 col-lg-3 col-form-label text-left">{{ cleanLang(__('lang.same_as_billing')) }}</label>
                        <div class="col-6 text-left p-t-5">
                            <input type="checkbox" id="same_as_billing_address" name="same_as_billing_address"
                                class="filled-in chk-col-light-blue">
                            <label for="same_as_billing_address"></label>
                        </div>
                    </div>
                </div>
            @endif
            <!--shipping address section-->


        @endif
        @if (isset($page['section']) && $page['section'] == 'edit')
            <!--social profile-->
            <div class="spacer row d-none">
                <div class="col-sm-12 col-lg-8">
                    <span class="title">{{ cleanLang(__('lang.billing_address')) }}</span class="title">
                </div>
                <div class="col-sm-12 col-lg-4">
                    <div class="switch  text-right">
                        <label class="required">
                            <input type="checkbox" name="add_client_option_bill_address"
                                id="add_client_option_bill_address" class="js-switch-toggle-hidden-content"
                                data-target="add_client_billing_address_section">
                            <span class="lever switch-col-light-blue"></span>
                        </label>
                    </div>
                </div>
            </div>
            <!--billing address section-->
            <!--billing address section-->
            <div id="add_client_billing_address_section" class="hiddenn">
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ 'Person Incharge' }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="p_i" name="p_i"
                            value="{{ $address->p_i ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ 'Email' }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="p_email" name="p_email"
                            value="{{ $address->p_email ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ 'Contact number' }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="p_contact" name="p_contact"
                            value="{{ $address->p_contact ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ 'Unit Number' }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="p_contact" name="p_unit"
                            value="{{ $address->p_unit ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ cleanLang(__('lang.street')) }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="client_billing_street"
                            name="client_billing_street" value="{{ $address->street ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.city')) }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="client_billing_city"
                            name="client_billing_city" value="{{ $address->city ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.state')) }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="client_billing_state"
                            name="client_billing_state" value="{{ $address->state ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label
                        class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ 'Postal Code' }}</label>
                    <div class="col-sm-12 col-lg-9">
                        <input type="text" class="form-control form-control-sm" id="client_billing_zip"
                            name="client_billing_zip" value="{{ $address->zipcode ?? '' }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="example-month-input"
                        class="col-sm-12 col-lg-3 col-form-label text-left">{{ cleanLang(__('lang.country')) }}</label>
                    <div class="col-sm-12 col-lg-9">
                        @php $selected_country = $address->country ?? ''; @endphp
                        <select class="select2-basic form-control form-control-sm" id="client_billing_country"
                            name="client_billing_country">
                            <option></option>
                            @include('misc.country-list')
                        </select>
                    </div>
                </div>

                <div class="line d-none"></div>
            </div>
            <!--billing address section-->

            {{-- this is ee --}}

            <!--shipping address section-->
            @if (config('system.settings_clients_shipping_address') == 'enabled')
                <div class="spacer row d-none">
                    <div class="col-sm-12 col-lg-8">
                        <span class="title">{{ cleanLang(__('lang.shipping_address')) }}</span class="title">
                    </div>
                    <div class="col-sm-12 col-lg-4">
                        <div class="switch  text-right">
                            <label>
                                <input type="checkbox" name="add_client_option_shipping_address"
                                    id="add_client_option_shipping_address" class="js-switch-toggle-hidden-content"
                                    data-target="add_client_shipping_address_section">
                                <span class="lever switch-col-light-blue"></span>
                            </label>
                        </div>
                    </div>
                </div>
            @endif
            <!--shipping address section-->


            <!--shipping address section-->
            @if (config('system.settings_clients_shipping_address') == 'enabled')
                <div id="add_client_shipping_address_section" class="hidden">
                    <div class="form-group row">
                        <label
                            class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.street')) }}</label>
                        <div class="col-sm-12 col-lg-9">
                            <input type="text" class="form-control form-control-sm" id="client_shipping_street"
                                name="client_shipping_street" value="{{ $client->client_shipping_street ?? '' }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label
                            class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.city')) }}</label>
                        <div class="col-sm-12 col-lg-9">
                            <input type="text" class="form-control form-control-sm" id="client_shipping_city"
                                name="client_shipping_city" value="{{ $client->client_shipping_city ?? '' }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label
                            class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ cleanLang(__('lang.state')) }}</label>
                        <div class="col-sm-12 col-lg-9">
                            <input type="text" class="form-control form-control-sm" id="client_shipping_state"
                                name="client_shipping_state" value="{{ $client->client_shipping_state ?? '' }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label
                            class="col-sm-12 col-lg-3 text-left control-label col-form-label">{{ 'Postal Code' }}</label>
                        <div class="col-sm-12 col-lg-9">
                            <input type="text" class="form-control form-control-sm" id="client_shipping_zip"
                                name="client_shipping_zip" value="{{ $client->client_shipping_zip ?? '' }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="example-month-input"
                            class="col-sm-12 col-lg-3 col-form-label text-left">{{ cleanLang(__('lang.country')) }}</label>
                        <div class="col-sm-12 col-lg-9">
                            @php $selected_country = $client->client_shipping_country ?? ''; @endphp
                            <select class="select2-basic form-control form-control-sm" id="client_shipping_country"
                                name="client_shipping_country">
                                <option></option>
                                @include('misc.country-list')
                            </select>
                        </div>
                    </div>
                    <div class="form-group form-group-checkbox row" id="expense_billable_option">
                        <label
                            class="col-sm-12 col-lg-3 col-form-label text-left">{{ cleanLang(__('lang.same_as_billing')) }}</label>
                        <div class="col-6 text-left p-t-5">
                            <input type="checkbox" id="same_as_billing_address" name="same_as_billing_address"
                                class="filled-in chk-col-light-blue">
                            <label for="same_as_billing_address"></label>
                        </div>
                    </div>
                </div>
            @endif
            <!--shipping address section-->

            <!--social profile-->
        @endif

        <!--pass source-->
        <input type="hidden" name="source" value="{{ request('source') }}">

        <!--notes-->
        <div class="row">
            <div class="col-12">
                <div><small><strong>* {{ cleanLang(__('lang.required')) }}</strong></small></div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).on('change', '#same_as_billing', function() {

        console.log('Same as billing checkbox triggered');

        const isChecked = $(this).is(':checked');

        if (isChecked) {
            $('#delivery_p_i').val($(this).data('p_i') || '');
            $('#delivery_p_email').val($(this).data('p_email') || '');
            $('#delivery_p_contact').val($(this).data('p_contact') || '');
            $('#delivery_client_street').val($(this).data('street') || '');
            // $('#delivery_p_unit').val($(this).data('unit') || '');
            $('#delivery_city').val($(this).data('city') || '');
            $('#delivery_state').val($(this).data('state') || '');
            $('#delivery_country').val($(this).data('country')).trigger('change');
            $('#delivery_zip').val($(this).data('zip') || '');
        } else {

            $('#delivery_p_i, #delivery_p_email, #delivery_p_contact, #delivery_client_street,  #delivery_city, #delivery_state, #delivery_zip')
                .val('');
            $('#delivery_country').val('').trigger('change');
        }
    });
</script>
