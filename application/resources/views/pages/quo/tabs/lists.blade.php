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
                                <th class="estimates_col_id">
                                    <a class="js-ajax-ux-request js-list-sorting" id="sort_quotation_id"
                                        href="javascript:void(0)">
                                        Quotation Number
                                    </a>
                                </th>
                                <th class="estimates_col_amount">
                                    <a class="js-ajax-ux-request js-list-sorting" id="sort_quotation_amount"
                                        href="javascript:void(0)">
                                        Quotation Amount
                                    </a>
                                </th>
                                <th class="estimates_col_action">
                                    <a href="javascript:void(0)">Action</a>
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($revisedQuotations as $row)
                                <tr>
                                    <td>{{ $row->quotation_no }}</td>
                                    <td>{{ number_format($row->quotation_amount, 2) }}</td>
                                    <td>
                                        <span class="list-table-action dropdown font-size-inherit">
                                            <!-- View Quotation Button -->
                                            <a href="{{ url('/quo/' . $row->quotation_id) }}"
                                                title="{{ cleanLang(__('lang.view')) }}"
                                                class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm">
                                                <i class="ti-new-window"></i>
                                            </a>
                                            <span class="list-table-action dropdown  font-size-inherit">

                                                <button type="button" id="listTableAction" data-toggle="dropdown"
                                                    aria-haspopup="true" aria-expanded="false"
                                                    title="{{ cleanLang(__('lang.more')) }}"
                                                    title="{{ cleanLang(__('lang.more')) }}"
                                                    class="data-toggle-tooltip data-toggle-tooltip btn btn-outline-default-light btn-circle btn-sm">
                                                    <i class="ti-more"></i>
                                                </button>

                                                <div class="dropdown-menu" aria-labelledby="listTableAction">
                                                    <a class="dropdown-item actions-modal-button  js-ajax-ux-request reset-target-modal-form"
                                                        href="javascript:void(0)" data-toggle="modal"
                                                        data-target="#actionsModal"
                                                        data-modal-title="{{ cleanLang(__('lang.change_status')) }}"
                                                        data-url="{{ urlResource('/quo/' . $row->task_id . '/change-status') }}"
                                                        data-action-url="{{ urlResource('/quo/' . $row->task_id . '/change-status') }}"
                                                        data-loading-target="actionsModalBody"
                                                        data-action-method="POST">
                                                        {{ cleanLang(__('lang.change_status')) }}</a>
                                                </div>
                                            </span>
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        No revised quotations found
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

{{-- <script>
    // Handle the view quotation button click
    $("body").on("click", ".data-toggle-action-tooltip", function() {
        var quotationId = $(this).data('quotation-id');

        // Redirect to the view page for the specific quotation
        window.location.href = "/quotation/view/" + quotationId;
    });
</script> --}}
<script>
    $('.edit-add-modal-button').removeClass('d-none');
</script>
