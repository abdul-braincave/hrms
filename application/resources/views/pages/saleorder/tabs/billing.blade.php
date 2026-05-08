<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive list-table-wrapper">
                    <table id="tasks-list-table" class="table m-t-0 m-b-0 table-hover no-wrap contact-list"
                        data-page-size="10" data-type="form">

                        <thead>
                            <tr>
                                <th></th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>Pincode</th>
                                <th>Country</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($billingList as $row)
                                <tr>

                                    <!-- Default Checkbox -->
                                    <td>
                                        <span class="list-checkboxes display-inline-block w-px-20">
                                            <input type="checkbox" class="billadd filled-in chk-col-light-blue"
                                                id="listcheckbox-row-{{ $row->billing_id }}"
                                                data-id="{{ $row->billing_id }}"
                                                data-saleorder-id="{{ $row->saleorder_id }}"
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

                                    <!-- Edit/Delete -->
                                    <td>
                                        <span class="list-table-action dropdown font-size-inherit">
                                            @can('permission', '3008')
                                                <button type="button" title="Edit"
                                                    class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm editBillingBtnsale"
                                                    data-modal-type="billing" data-billing-id="{{ $row->billing_id }}"
                                                    data-quotation-id="{{ $row->saleorder_id }}" data-source="sales">
                                                    <i class="sl-icon-note"></i>
                                                </button>
                                            @endcan
                                            @can('permission', '3009')
                                                <button type="button" title="Delete"
                                                    class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm billingDeleteBtnsale"
                                                    data-id="{{ $row->billing_id }}"
                                                    data-saleorder-id="{{ $row->saleorder_id }}">
                                                    <i class="sl-icon-trash"></i>
                                                </button>
                                            @endcan
                                        </span>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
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
</div>

<!-- JS for Default Billing Selection -->
<script>
    $("body").on("change", ".billadd", function() {

        let checkbox = $(this);
        let billingId = checkbox.data('id');
        let saleorderId = checkbox.data('saleorder-id');

        // Prevent unchecking existing default
        if (!checkbox.is(":checked")) {
            alert("Please select another address as default first.");
            checkbox.prop("checked", true);
            return;
        }

        if (!confirm("Do you want to set this address as default?")) {
            checkbox.prop("checked", false);
            return;
        }

        $.ajax({
            url: "{{ route('setDefaultAddressSB') }}",
            type: "POST",
            data: {
                billing_id: billingId,
                saleorder_id: saleorderId,
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {

                // Uncheck all others
                $(".billadd").each(function() {
                    if ($(this).data('saleorder-id') === saleorderId &&
                        $(this).data('id') !== billingId) {
                        $(this).prop("checked", false);
                    }
                });

                checkbox.prop("checked", true);
                toastr.success("Default billing address updated.");
            },
            error: function() {
                alert("Something went wrong");
                checkbox.prop("checked", false);
            }
        });

    });
</script>
