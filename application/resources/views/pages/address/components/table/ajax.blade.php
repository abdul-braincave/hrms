@foreach ($address as $k => $address)
    <!--each row-->
    <tr id="contact_{{ $address->id }}">
        @if (config('visibility.address_col_checkboxes'))
            {{-- <td class="address_col_checkbox checkitem " id="address_col_checkbox_{{ $address->id }}">
                <!--list checkbox-->
                <span class="list-checkboxes display-inline-block w-px-20">
                    <input type="checkbox" id="listcheckbox-address-{{ $address->id }}" name="ids[{{ $address->id }}]"
                        class="listcheckbox billadd listcheckbox-address filled-in chk-col-light-blue"
                        data-id="{{ $address->id }}" data-actions-container-class="address-checkbox-actions-container">

                    <label for="listcheckbox-address-{{ $address->id }}"></label>
                </span>
            </td> --}}
            {{-- <td class="address_col_checkbox checkitem" id="address_col_checkbox_{{ $address->id }}">


                <span class="list-checkboxes display-inline-block w-px-20">
                    <input type="checkbox" class=" billadd filled-in chk-col-light-blue"
                        data-address-id="{{ $address->id }}" data-client-id="{{ $address->client_id }}"
                        data-default="{{ $address->d_address }}" {{ $address->d_address == 1 ? 'checked' : '' }}>
                    <label for="listcheckbox-address-{{ $address->id }}"></label>
                </span>
            </td> --}}
            <td class="address_col_checkbox checkitem" id="address_col_checkbox_{{ $address->id }}">
                <span class="list-checkboxes display-inline-block w-px-20">
                    <input type="checkbox" class="billadd filled-in chk-col-light-blue"
                        id="listcheckbox-address-{{ $address->id }}" data-address-id="{{ $address->id }}"
                        data-client-id="{{ $address->client_id }}" data-default="{{ $address->d_address }}"
                        {{ $address->d_address == 1 ? 'checked' : '' }}>
                    <label for="listcheckbox-address-{{ $address->id }}"></label>
                </span>
            </td>
        @endif

        <td class="address_col_first_name" id="address_col_first_name_{{ $address->id }}">
            <span>{{ $k + 1 }}</span>

        </td>
        <td class="address_col_first_name" id="address_col_first_name_{{ $address->id }}">
            <span>{{ $address->street }}</span>

        </td>

        {{-- <td class="address_col_company" id="address_col_company_{{ $address->id }}">
            <a href="{{ url('/clients') }}/{{ $address->clientid }}">{{ $address->p_unit }}</a>
        </td> --}}
        <td class="address_col_email" id="address_col_email_{{ $address->id }}">
            {{ $address->country }}
        </td>
        <td class="address_col_email" id="address_col_email_{{ $address->id }}">
            {{ $address->zipcode }}
        </td>
        {{-- <td class="address_col_phone" id="address_col_phone_{{ $address->id }}">{{ $address->country ?? '---'}}</td> --}}


        <td class="address_col_action actions_column" id="address_col_action_{{ $address->id }}">
            <!--action button-->
            <span class="list-table-action dropdown font-size-inherit">
                <!--delete-->
                <button type="button" title="{{ cleanLang(__('lang.delete')) }}"
                    class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm confirm-action-danger"
                    data-confirm-title="{{ cleanLang(__('lang.delete_user')) }}"
                    data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}" data-ajax-type="DELETE"
                    data-url="{{ url('/') }}/address/{{ $address->id }}">
                    <i class="sl-icon-trash"></i>
                </button>

                <!--edit-->
                @if (config('visibility.action_buttons_edit'))
                    <button type="button" title="{{ cleanLang(__('lang.edit')) }}"
                        class="data-toggle-action-tooltip btn btn-outline-success btn-circle btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                        data-toggle="modal" data-target="#commonModal"
                        data-url="{{ urlResource('/address/' . $address->id . '/edit') }}"
                        data-loading-target="commonModalBody" data-modal-title="Edit Address"
                        data-action-url="{{ urlResource('/address/' . $address->id . '?ref=list') }}"
                        data-action-method="PUT" data-action-ajax-class=""
                        data-action-ajax-loading-target="address-td-container">
                        <i class="sl-icon-note"></i>
                    </button>
                @endif
            </span>
            <!--action button-->
        </td>

    </tr>
@endforeach
<!--each row-->
<script>
    // $("body").on("click", ".billadd", function(e) {
    //     let id = $(this).data('id');
    //     let status = confirm("Dou You Want To Set Default Address");
    //     if (status == true) {
    //         $.ajax({
    //             url: "{{ route('setDefaultAddress') }}",
    //             type: "post",
    //             data: {
    //                 id: id
    //             },
    //             success: function(res) {
    //                 alert("Default Address Set Successfully");
    //                 window.location.reload(1);

    //             }

    //         })
    //     }


    // })
    $("body").on("change", ".billadd", function() {
        let checkbox = $(this);
        let addressId = checkbox.data('address-id');
        let clientId = checkbox.data('client-id');

        // If the user tries to uncheck the default address
        if (!checkbox.is(":checked")) {
            alert("Please select another address as default first.");
            checkbox.prop("checked", true); // Keep the checkbox checked
            return;
        }

        if (!confirm("Do you want to set this address as default?")) {
            checkbox.prop("checked", false); // Uncheck it if the user cancels
            return;
        }

        $.ajax({
            url: "{{ route('setDefaultAddress') }}",
            type: "POST",
            data: {
                id: addressId, // Address ID
                client_id: clientId,
                _token: "{{ csrf_token() }}" // CSRF Token
            },
            success: function() {
                // Uncheck all other checkboxes (UI fix)
                $(".billadd").not(checkbox).prop("checked", false);
                // Force the current checkbox to be checked
                checkbox.prop("checked", true);

                toastr.success("Default address updated successfully");
            },
            error: function() {
                alert("Something went wrong");
                checkbox.prop("checked", false); // Revert the checkbox state on failure
            }
        });
    });
</script>
