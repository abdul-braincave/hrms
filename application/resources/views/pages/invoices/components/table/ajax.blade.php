{{-- @foreach ($invoices as $invoice)
    <!--each row-->
    <tr id="invoice_{{ $invoice->bill_invoiceid }}">
        @if (config('visibility.invoices_col_checkboxes'))
            <td class="invoices_col_checkbox checkitem" id="invoices_col_checkbox_{{ $invoice->bill_invoiceid }}">
                <!--list checkbox-->
                <span class="list-checkboxes display-inline-block w-px-20">
                    <input type="checkbox" id="listcheckbox-invoices-{{ $invoice->bill_invoiceid }}"
                        name="ids[{{ $invoice->bill_invoiceid }}]"
                        class="listcheckbox listcheckbox-invoices filled-in chk-col-light-blue"
                        data-actions-container-class="invoices-checkbox-actions-container">
                    <label for="listcheckbox-invoices-{{ $invoice->bill_invoiceid }}"></label>
                </span>
            </td>
        @endif
        <td class="invoices_col_id" id="invoices_col_id_{{ $invoice->bill_invoiceid }}">

            {{ $invoice->invoice_id }}
            <!--recurring-->
            <!-- @if (auth()->user()->is_team && $invoice->bill_recurring == 'yes')
<span class="sl-icon-refresh text-danger p-l-5" data-toggle="tooltip" title="Recurring Invoice"></span>
@endif -->
            <!--child invoice-->
            <!-- @if (auth()->user()->is_team && $invoice->bill_recurring_child == 'yes')
<a href="{{ url('invoices/' . $invoice->bill_recurring_parent_id) }}">
            <i class="ti-back-right text-success p-l-5" data-toggle="tooltip" data-html="true"
                title="{{ cleanLang(__('lang.invoice_automatically_created_from_recurring')) }} <br>(#{{ runtimeInvoiceIdFormat($invoice->bill_recurring_parent_id) }})"></i>
        </a>
@endif -->
        </td>
        <td class="invoices_col_date" id="invoices_col_date_{{ $invoice->invoice_id }}">
            {{ runtimeDate($invoice->invoice_date) }}
        </td>
        <!-- @if (config('visibility.invoices_col_client'))
<td class="invoices_col_company" id="invoices_col_company_{{ $invoice->bill_invoiceid }}">
        <a href="/clients/{{ $invoice->bill_clientid }}">{{ str_limit($invoice->client_company_name ?? '---', 12) }}</a>
    </td>
@endif -->
        @if (config('visibility.invoices_col_project'))
            <td class="invoices_col_project" id="invoices_col_project_{{ $invoice->bill_invoiceid }}">
                <a
                    href="/projects/{{ $invoice->bill_projectid }}">{{ str_limit($invoice->project_title ?? '---', 12) }}</a>
            </td>
        @endif

        <td class="invoices_col_amount" id="invoices_col_amount_{{ $invoice->invoice_id }}">
            {{ runtimeMoneyFormat($invoice->total) }}</td>
        @if (config('visibility.invoices_col_payments'))
            <td class="invoices_col_payments" id="invoices_col_payments_{{ $invoice->invoice_id }}">
                <a
                    href="{{ url('payments?filter_payment_invoiceid=' . $invoice->bill_invoiceid) }}">{{ runtimeMoneyFormat($invoice->total) }}</a>
            </td>
        @endif
        <!-- <td class="invoices_col_balance hidden" id="invoices_col_balance_{{ $invoice->bill_invoiceid }}">
        {{ runtimeMoneyFormat($invoice->invoice_balance) }}
    </td> -->
        <td class="invoices_col_status" id="invoices_col_status_{{ $invoice->bill_invoiceid }}">
            <span
                class="label {{ runtimeInvoiceStatusColors($invoice->bill_status, 'label') }}">{{ runtimeLang($invoice->bill_status) }}</span>
        </td>
        <td class="invoices_col_action actions_column" id="invoices_col_action_{{ $invoice->invoice_id }}">
            <!--action button-->

            <span class="list-table-action dropdown font-size-inherit">

                <!--client options-->
                @if (auth()->user()->is_client)
                    <a title="{{ cleanLang(__('lang.download')) }}" title="{{ cleanLang(__('lang.download')) }}"
                        class="data-toggle-tooltip data-toggle-tooltip hidden btn btn-outline-warning btn-circle btn-sm"
                        href="{{ url('/invoices/' . $invoice->invoice_id . '/pdf') }}" download>
                        <i class="ti-import"></i></a>
                @endif
                <!--delete-->
                @if (config('visibility.action_buttons_delete'))
                    <button type="button" title="{{ cleanLang(__('lang.delete')) }}"
                        class="data-toggle-action-tooltip hidden btn btn-outline-danger btn-circle btn-sm confirm-action-danger"
                        data-confirm-title="{{ cleanLang(__('lang.delete_invoice')) }}"
                        data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}" data-ajax-type="DELETE"
                        data-url="{{ url('/') }}/invoices/{{ $invoice->invoice_id }}/delete">
                        <i class="sl-icon-trash"></i>
                    </button>
                @endif
                <!--edit-->
                @if (config('visibility.action_buttons_edit'))
                    <!-- <a href="{{ url('/invoices/' . $invoice->invoice_id . '/edit-invoice') }}" title="{{ cleanLang(__('lang.edit')) }}"
                class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm">
                <i class="sl-icon-note"></i>
            </a> -->
                    <button type="button" title="{{ cleanLang(__('lang.edit')) }}"
                        class="data-toggle-action-tooltip hidden btn btn-outline-success btn-circle btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                        data-toggle="modal" data-target="#commonModal"
                        data-url="{{ urlResource('/invoices/' . $invoice->invoice_id . '/edit') }}"
                        data-loading-target="commonModalBody"
                        data-modal-title="{{ cleanLang(__('lang.edit_invoice')) }}"
                        data-action-url="{{ urlResource('/invoices/' . $invoice->invoice_id . '?ref=list') }}"
                        data-action-method="PUT" data-action-ajax-class=""
                        data-action-ajax-loading-target="commonModalBody">
                        <i class="sl-icon-note"></i>
                    </button>
                @endif
                <!-- <a href="{{ url('/invoices/' . $invoice->invoice_id) }}" title="{{ cleanLang(__('lang.view')) }}"
                class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm">
                <i class="ti-new-window"></i>
            </a> -->

                <!--more button (team)-->
                <!-- @if (auth()->user()->is_team)
<span class="list-table-action dropdown font-size-inherit">
                <button type="button" id="listTableAction" data-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false" title="{{ cleanLang(__('lang.more')) }}"
                    class="data-toggle-action-tooltip btn btn-outline-default-light btn-circle btn-sm">
                    <i class="ti-more"></i>
                </button>
                <div class="dropdown-menu" aria-labelledby="listTableAction">
                    @if (config('visibility.action_buttons_edit'))
-->
                <!--quick edit-->
                <!-- <a class="dropdown-item actions-modal-button js-ajax-ux-request reset-target-modal-form edit-add-modal-button"
                        data-toggle="modal" data-target="#commonModal"
                        data-url="{{ urlResource('/invoices/' . $invoice->bill_invoiceid . '/edit') }}"
                        data-loading-target="commonModalBody"
                        data-modal-title="{{ cleanLang(__('lang.edit_invoice')) }}"
                        data-action-url="{{ urlResource('/invoices/' . $invoice->bill_invoiceid . '?ref=list') }}"
                        data-action-method="PUT" data-action-ajax-class=""
                        data-action-ajax-loading-target="invoices-td-container">
                        {{ cleanLang(__('lang.quick_edit')) }}
                    </a> -->
                <!--email to client-->
                <!-- <a class="dropdown-item confirm-action-info" href="javascript:void(0)"
                        data-confirm-title="{{ cleanLang(__('lang.email_to_client')) }}"
                        data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}"
                        data-url="{{ url('/invoices') }}/{{ $invoice->bill_invoiceid }}/resend?ref=list">
                        {{ cleanLang(__('lang.email_to_client')) }}</a> -->
                <!--add payment-->
                <!-- @if (auth()->user()->role->role_invoices > 1)
<a class="dropdown-item actions-modal-button js-ajax-ux-request reset-target-modal-form edit-add-modal-button"
                        href="javascript:void(0)" data-toggle="modal" data-target="#commonModal"
                        data-modal-title="{{ cleanLang(__('lang.add_new_payment')) }}"
                        data-url="{{ url('/payments/create?bill_invoiceid=' . $invoice->bill_invoiceid) }}"
                        data-action-url="{{ urlResource('/payments?ref=invoice&source=list&bill_invoiceid=' . $invoice->bill_invoiceid) }}"
                        data-loading-target="actionsModalBody" data-action-method="POST">
                        {{ cleanLang(__('lang.add_new_payment')) }}</a>
@endif -->
                <!--clone invoice-->
                <!-- @if (auth()->user()->role->role_invoices > 1)
<a class="dropdown-item actions-modal-button js-ajax-ux-request reset-target-modal-form edit-add-modal-button"
                        href="javascript:void(0)" data-toggle="modal" data-target="#commonModal"
                        data-modal-title="{{ cleanLang(__('lang.clone_invoice')) }}"
                        data-url="{{ url('/invoices/' . $invoice->bill_invoiceid . '/clone') }}"
                        data-action-url="{{ url('/invoices/' . $invoice->bill_invoiceid . '/clone') }}"
                        data-loading-target="actionsModalBody" data-action-method="POST">
                        {{ cleanLang(__('lang.clone_invoice')) }}</a>
@endif -->
                <!--change category-->
                <!-- <a class="dropdown-item actions-modal-button js-ajax-ux-request reset-target-modal-form"
                        href="javascript:void(0)" data-toggle="modal" data-target="#actionsModal"
                        data-modal-title="{{ cleanLang(__('lang.change_category')) }}"
                        data-url="{{ url('/invoices/change-category') }}"
                        data-action-url="{{ urlResource('/invoices/change-category?id=' . $invoice->bill_invoiceid) }}"
                        data-loading-target="actionsModalBody" data-action-method="POST">
                        {{ cleanLang(__('lang.change_category')) }}</a> -->
                <!--attach project -->
                <!-- @if (!is_numeric($invoice->bill_projectid))
<a class="dropdown-item actions-modal-button js-ajax-ux-request reset-target-modal-form"
                        href="javascript:void(0)" data-toggle="modal" data-target="#actionsModal"
                        data-modal-title=" {{ cleanLang(__('lang.attach_to_project')) }}"
                        data-url="{{ urlResource('/invoices/' . $invoice->bill_invoiceid . '/attach-project?client_id=' . $invoice->bill_clientid) }}"
                        data-action-url="{{ urlResource('/invoices/' . $invoice->bill_invoiceid . '/attach-project') }}"
                        data-loading-target="actionsModalBody" data-action-method="POST">
                        {{ cleanLang(__('lang.attach_to_project')) }}</a>
@endif -->
                <!--dettach project -->
                <!-- @if (is_numeric($invoice->bill_projectid))
<a class="dropdown-item confirm-action-danger" href="javascript:void(0)"
                        data-confirm-title="{{ cleanLang(__('lang.detach_from_project')) }}"
                        data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}"
                        data-url="{{ urlResource('/invoices/' . $invoice->bill_invoiceid . '/detach-project') }}">
                        {{ cleanLang(__('lang.detach_from_project')) }}</a>
@endif -->
                <!--recurring settings-->
                <!-- <a class="dropdown-item edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                        href="javascript:void(0)" data-toggle="modal" data-target="#commonModal"
                        data-url="{{ urlResource('/invoices/' . $invoice->bill_invoiceid . '/recurring-settings?source=page') }}"
                        data-loading-target="commonModalBody"
                        data-modal-title="{{ cleanLang(__('lang.recurring_settings')) }}"
                        data-action-url="{{ urlResource('/invoices/' . $invoice->bill_invoiceid . '/recurring-settings?source=page') }}"
                        data-action-method="POST"
                        data-action-ajax-loading-target="invoices-td-container">{{ cleanLang(__('lang.recurring_settings')) }}</a> -->
                <!--stop recurring -->
                <!-- @if ($invoice->bill_recurring == 'yes')
<a class="dropdown-item confirm-action-info" href="javascript:void(0)"
                        data-confirm-title="{{ cleanLang(__('lang.stop_recurring')) }}"
                        data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}"
                        data-url="{{ urlResource('/invoices/' . $invoice->bill_invoiceid . '/stop-recurring') }}">
                        {{ cleanLang(__('lang.stop_recurring')) }}</a>
@endif
@endif -->
                <!-- <a class="dropdown-item"
                        href="{{ url('payments?filter_payment_invoiceid=' . $invoice->bill_invoiceid) }}">
                        {{ cleanLang(__('lang.view_payments')) }}</a>
                    <a class="dropdown-item" href="{{ url('/invoices/' . $invoice->bill_invoiceid . '/pdf') }}" download>
                        {{ cleanLang(__('lang.download')) }}</a>
                </div>
            </span>
@endif -->
                <!--more button-->
            </span>
            <!--action button-->

        </td>
    </tr>
@endforeach
<!--each row--> --}}
@foreach ($invoices as $invoice)
    <tr id="invoice_{{ $invoice->invoice_id }}" class="task-{{ $invoice->invoice_status }}">

        <!-- Invoice No (same style as quo number) -->
        {{-- <td class="tasks_col_id td-edge">
            <span
                class="task_border td-edge-border {{ runtimeTaskStatusColors($invoice->invoice_status, 'background') }}"></span>
            {{ $invoice->invoice_id }}
        </td> --}}
        <td class="tasks_col_title ">


            {{-- <a href="#" data-loading-target="main-top-nav-bar"> --}}
            <span class="x-strike-through">
                {{ $invoice->invoice_no }}
            </span>
            {{-- </a> --}}
        </td>

        <!-- Invoice Date -->
        <td class="tasks_col_created">
            {{ runtimeDate($invoice->invoice_date) }}
        </td>

        <!-- Company Name -->
        <td class="tasks_col_deadline">
            {{ str_limit($invoice->client_company_name ?? ($invoice->f_name ?? '---'), 12) }}
        </td>

        <!-- Total Amount -->
        <td class="tasks_col_deadline">
            {{ runtimeMoneyFormat($invoice->total) }}
        </td>

        <!-- Status -->
        <td class="tasks_col_status">
            <span class="label {{ runtimeEstimateStatusColors($invoice->invoice_status, 'label') }}">
                {{ runtimeLang($invoice->invoice_status) }}
            </span>
        </td>

        <!-- Actions -->
        <td class="tasks_col_action actions_column">
            <span class="list-table-action dropdown font-size-inherit">
                @if (config('visibility.list_page_actions_add_button'))

                    @can('permission', '3104')
                        <!-- Delete -->
                        <button type="button" title="Delete"
                            class="data-toggle-action-tooltip btn btn-outline-dange    r btn-circle btn-sm confirm-action-danger"
                            data-confirm-title="Delete Invoice?" data-confirm-text="Are you sure?" data-ajax-type="DELETE"
                            data-url="{{ url('/invoice/' . $invoice->invoice_id) }}">
                            <i class="sl-icon-trash"></i>


                        </button>
                    @endcan
                    {{-- <a target="_blank" href="{{ url('/invoice/' . $invoice->invoice_id . '/print-preview') }}"
                    class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm">

                </a> --}}
                    @can('permission', '3103')
                        <button type="button"
                            class="btn btn-danger edit-add-modal-button js-ajax-ux-request reset-target-modal-form add-edit-invoice-button"
                            data-toggle="modal" data-target="#commonModal"
                            data-url="/invoices/create?invoiceresource_id={{ $invoice->invoice_id }}&invoiceresource_type="
                            data-loading-target="commonModalBody" data-modal-title="Create A New Invoice"
                            data-action-url="/invoices?invoiceresource_id=&invoiceresource_type=" data-action-method="POST"
                            data-action-ajax-class="" data-action-ajax-loading-target="commonModalBody"
                            data-save-button-class="" data-project-progress="0">
                            <i class="sl-icon-pencil" style="color: black"></i>
                        </button>
                    @endcan


                    <!-- View -->
                    {{-- <a href="{{ url('/invoice/' . $invoice->invoice_id) }}" title="View"
                    class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm">
                    <i class="ti-new-window"></i>
                </a> --}}
                    @can('permission', '3101')
                        <a target="_blank" href="{{ url('/invoice/' . $invoice->invoice_id . '/print-preview') }}"
                            class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm">
                            <i class="mdi mdi-download"></i>
                        </a>
                    @endcan
                    {{-- <a href="{{ url('/invoice/' . $invoice->invoice_id . '/receivable') }}"
                    class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm">
                    <i class="sl-icon-wallet"></i>

                </a> --}}
                    {{-- <button id="globalAddButton" class="btn btn-danger" data-modal-type="receivable"
                    data-quotation-id={{ $invoice->invoice_id }} title="Add" style="">
                    <i class="sl-icon-wallet"></i>
                </button> --}}
                    @can('permission', '3102')
                        <button type="button" class="data-toggle-action-tooltip btn btn-outline-success btn-circle btn-sm"
                            data-modal-type="receivable" data-quotation-id="{{ $invoice->invoice_id }}"
                            title="Add Receivable" id="globalAddButton">
                            <i class="sl-icon-wallet"></i>
                        </button>
                    @endcan
                @endcan
        </span>
        {{-- <span class="list-table-action dropdown font-size-inherit">

                <a class="dropdown-item" target="_blank"
                    href="{{ url('/invoice/' . $invoice->invoice_id . '/print-preview') }}">
                    <i class="mdi mdi-download"></i>
                </a>
            </span> --}}
        <!-- More Dropdown (same as Quo) -->
        {{-- <span class="list-table-action dropdown font-size-inherit">
                <button type="button" id="listTableAction" data-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false" class="data-toggle-tooltip btn btn-outline-default-light btn-circle btn-sm">
                    <i class="ti-more"></i>
                </button>

                <div class="dropdown-menu" aria-labelledby="listTableAction"> --}}

        <!-- Change Status -->
        {{-- <a class="dropdown-item actions-modal-button js-ajax-ux-request reset-target-modal-form"
                        href="javascript:void(0)" data-toggle="modal" data-target="#actionsModal"
                        data-modal-title="Change Status"
                        data-url="{{ url('/invoice/' . $invoice->invoice_id . '/change-status') }}"
                        data-action-url="{{ url('/invoice/' . $invoice->invoice_id . '/change-status') }}"
                        data-loading-target="actionsModalBody" data-action-method="POST">
                        Change Status
                    </a> --}}

        <!-- Download PDF -->
        {{-- <a class="dropdown-item" href="{{ url('/invoice/' . $invoice->invoice_id . '/pdf') }}">
                        Download PDF
                    </a>
                    <a class="dropdown-item" href="{{ url('/invoice/' . $invoice->invoice_id . '/preview') }}">
                        PDF Preview
                    </a> --}}
        {{-- <a class="dropdown-item" target="_blank"
                        href="{{ url('/invoice/' . $invoice->invoice_id . '/print-preview') }}">
                        Print / PDF Preview
                    </a>

                </div>
            </span> --}}

    </td>

</tr>
@endforeach
