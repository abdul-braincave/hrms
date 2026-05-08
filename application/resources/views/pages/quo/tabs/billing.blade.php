<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive list-table-wrapper">
                    <table id="tasks-list-table" class="table m-t-0 m-b-0 table-hover no-wrap contact-list"
                        data-page-size="10" data-url="" data-type="form" data-ajax-type="post"
                        data-form-id="tasks-list-table">
                        <thead>
                            <tr>
                                <th class="estimates_col_id"><a class="js-ajax-ux-request js-list-sorting"
                                        id="sort_bill_estimateid" href="javascript:void(0)" data-url="">
                                        Choose
                                    </a>
                                </th>
                                <th class="estimates_col_id"><a class="js-ajax-ux-request js-list-sorting"
                                        id="sort_bill_estimateid" href="javascript:void(0)" data-url="">
                                        Name
                                    </a>
                                </th>
                                <th class="estimates_col_date">
                                    <a class="js-ajax-ux-request js-list-sorting" id="sort_bill_date"
                                        href="javascript:void(0)" data-url="">
                                        Email
                                    </a>
                                </th>
                                <th class="estimates_col_created_by"><a class="js-ajax-ux-request js-list-sorting"
                                        id="sort_created_by" href="javascript:void(0)" data-url="">
                                        Phone
                                    </a>
                                </th>
                                <th class="estimates_col_amount">
                                    <a class="js-ajax-ux-request js-list-sorting" id="sort_bill_final_amount"
                                        href="javascript:void(0)" data-url="">
                                        City
                                    </a>
                                </th>
                                <th class="estimates_col_amount">
                                    <a class="js-ajax-ux-request js-list-sorting" id="sort_bill_final_amount"
                                        href="javascript:void(0)" data-url="">
                                        Pincode
                                    </a>
                                </th>
                                <th class="estimates_col_amount">
                                    <a class="js-ajax-ux-request js-list-sorting" id="sort_bill_final_amount"
                                        href="javascript:void(0)" data-url="">
                                        Country
                                    </a>
                                </th>
                                <th class="estimates_col_action">
                                    <a href="javascript:void(0)">{{ cleanLang(__('lang.action')) }}</a>
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($billingList as $row)
                                <tr>

                                    <td>
                                        <span class="list-checkboxes display-inline-block w-px-20">
                                            <input type="checkbox" class="billadd filled-in chk-col-light-blue"
                                                id="listcheckbox-row-{{ $row->billing_id }}"
                                                data-id="{{ $row->billing_id }}"
                                                data-quotation-id="{{ $row->quotation_id }}"
                                                {{ $row->default_b ? 'checked' : '' }} />
                                            <label for="listcheckbox-row-{{ $row->billing_id }}"></label>
                                        </span>
                                    </td>


                                    <td>{{ $row->name }}</td>
                                    <td>{{ $row->email }}</td>
                                    <td>{{ $row->phone }}</td>
                                    <td>{{ $row->city }}</td>
                                    <td>{{ $row->pincode }}</td>
                                    <td>{{ $row->country }}</td>
                                    <td>

                                        <span class="list-table-action dropdown font-size-inherit">
                                            @can('permission', '3003')
                                                <!--[edit]-->
                                                <button type="button" title="edit"
                                                    class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm editBillingBtn"
                                                    data-modal-type="billing" data-billing-id="{{ $row->billing_id }}"
                                                    data-quotation-id="{{ $row->quotation_id }}">
                                                    <i class="sl-icon-note"></i>
                                                </button>
                                            @endcan
                                            @can('permission', '3004')
                                                <!--[delete]-->
                                                <button type="button" title="{{ cleanLang(__('lang.delete')) }}"
                                                    class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm billingDeleteBtn"
                                                    data-id="{{ $row->billing_id }}"
                                                    data-quotation-id="{{ $row->quotation_id }}">
                                                    <i class="sl-icon-trash"></i>
                                                </button>
                                            @endcan
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        No billing addresses found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        $("body").on("change", ".billadd", function() {
            let checkbox = $(this);
            let addressId = checkbox.data('id'); // Get the address ID from data-id
            let quotationId = checkbox.data('quotation-id'); // Get the quotation ID from data-quotation-id

            // If the user tries to uncheck the default address, show an alert
            if (!checkbox.is(":checked")) {
                alert("Please select another address as default first.");
                checkbox.prop("checked", true); // Keep the checkbox checked
                return;
            }

            // Confirm the user wants to set this address as default
            if (!confirm("Do you want to set this address as default?")) {
                checkbox.prop("checked", false); // Uncheck it if the user cancels
                return;
            }

            // Send AJAX request to set the selected address as default
            $.ajax({
                url: "{{ route('setDefaultAddressQ') }}", // Route to set default address
                type: "POST",
                data: {
                    billing_id: addressId, // Address ID
                    quotation_id: quotationId, // Quotation ID
                    _token: "{{ csrf_token() }}" // CSRF Token
                },
                success: function(response) {
                    // If successful, uncheck all other checkboxes for the same quotation_id
                    $(".billadd").each(function() {
                        if ($(this).data('quotation-id') === quotationId && $(this).data(
                                'id') !== addressId) {
                            $(this).prop("checked",
                                false); // Uncheck other checkboxes with the same quotation_id
                        }
                    });

                    // Force the current checkbox to be checked
                    checkbox.prop("checked", true);

                    // Show success message
                    toastr.success("Default address updated successfully");
                },
                error: function() {
                    alert("Something went wrong");
                    checkbox.prop("checked", false); // Revert the checkbox state on failure
                }
            });
        });
        $('.edit-add-modal-button').addClass('d-none');
    </script>
