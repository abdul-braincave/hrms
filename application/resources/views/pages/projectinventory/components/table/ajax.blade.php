{{-- @foreach ($grn_data as $note)
<!--each row-->
<tr id="note_{{ $note->grn_id }}">
    @if (config('visibility.notes_col_checkboxes'))
    <td class="notes_col_checkbox checkitem" id="notes_col_checkbox_{{ $note->grn_id }}">
        <!--list checkbox-->
        <span class="list-checkboxes display-inline-block w-px-20">
            <input type="checkbox" id="listcheckbox-notes-{{ $note->grn_id }}" name="ids[{{ $note->grn_id }}]" class="listcheckbox listcheckbox-notes filled-in chk-col-light-blue" data-actions-container-class="notes-checkbox-actions-container">
            <label for="listcheckbox-notes-{{ $note->grn_id }}"></label>
        </span>
    </td>
    @endif

    <td class="notes_col_title">
        <a href="javascript:void(0)" class="show-modal-button js-ajax-ux-request" data-toggle="modal" data-url="{{ url('/') }}/notes/{{  $note->grn_id }}" data-target="#plainModal" data-loading-target="plainModalBody" data-modal-title=" ">
            {{ $note->product_name }}
        </a>
    </td>
    <td class="notes_col_tags">
        <a href="javascript:void(0)" class="show-modal-button js-ajax-ux-request" data-toggle="modal" data-url="{{ url('/') }}/notes/{{  $note->grn_id }}" data-target="#plainModal" data-loading-target="plainModalBody" data-modal-title=" ">
            {{ $note->qty_need }}
        </a>
    </td>
    <td class="notes_col_tags">
        <a href="javascript:void(0)" class="show-modal-button js-ajax-ux-request" data-toggle="modal" data-url="{{ url('/') }}/notes/{{  $note->grn_id }}" data-target="#plainModal" data-loading-target="plainModalBody" data-modal-title=" ">
            {{ $note->qty_rec }}
        </a>
    </td>
    <td class="notes_col_tags">
        <a href="javascript:void(0)" class="show-modal-button js-ajax-ux-request" data-toggle="modal" data-url="{{ url('/') }}/notes/{{  $note->grn_id }}" data-target="#plainModal" data-loading-target="plainModalBody" data-modal-title=" ">
            {{ $note->qty_rem }}
        </a>
    </td>
    <td class="notes_col_tags">
        <a href="javascript:void(0)" class="show-modal-button js-ajax-ux-request">
            {{ $note->prd_rec_date }}
        </a>
    </td>




</tr>
@endforeach
<!--each row--> --}}
@foreach ($inventories as $inv)
    <tr id="inv_{{ $inv->id }}">

        @if (config('visibility.notes_col_checkboxes'))
            <td class="notes_col_checkbox">
                <span class="list-checkboxes display-inline-block w-px-20">
                    <input type="checkbox" id="listcheckbox-inv-{{ $inv->id }}"
                        class="listcheckbox filled-in chk-col-light-blue">
                    <label for="listcheckbox-inv-{{ $inv->id }}"></label>
                </span>
            </td>
        @endif

        <!-- PRODUCT NAME -->
        <td>
            {{ $inv->product_name ?? '-' }}
        </td>

        <!-- TOTAL STOCK -->
        <td>
            {{ $inv->stock ?? 0 }}
        </td>

        <!-- USED -->
        <td>
            {{ $inv->used ?? 0 }}
        </td>

        <!-- REMAINING -->
        <td>
            {{ $inv->not_used ?? 0 }}
        </td>

        <!-- DATE -->
        <td>
            {{ $inv->updated_at ?? ($inv->created_at ?? '-') }}
        </td>
        {{-- <td>
            <a href={{ url('/projects/') }} title="{{ cleanLang(__('lang.view')) }}"
                class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm">
                <i class="ti-new-window"></i>
            </a>
            <button type="button" title="Delete"
                class="data-toggle-action-tooltip btn btn-outline-dange    r btn-circle btn-sm confirm-action-danger"
                data-confirm-title="are u sure ?" data-confirm-text="Are you sure?" data-ajax-type="DELETE"
                data-url="{{ url('/invoice/') }}">
                <i class="sl-icon-trash"></i>


            </button>
            <button type="button"
                class="btn btn-danger edit-add-modal-button js-ajax-ux-request reset-target-modal-form add-edit-invoice-button"
                data-toggle="modal" data-target="#commonModal"
                data-url="/invoices/create?invoiceresource_id={{ 1 }}&invoiceresource_type="
                data-loading-target="commonModalBody" data-modal-title="Create A New Invoice"
                data-action-url="/invoices?invoiceresource_id=&invoiceresource_type=" data-action-method="POST"
                data-action-ajax-class="" data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
                data-project-progress="0">
                <i class="sl-icon-pencil" style="color: black"></i>
            </button>
        </td> --}}
        <td class="ts_col_action actions_column">
            {{-- @if (config('visibility.timesheets_col_action')) --}}
            <span class="list-table-action dropdown font-size-inherit">

                {{-- DELETE --}}
                {{-- <button type="button" title="Delete"
                     class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm confirm-action-danger"
                     data-confirm-title="Delete Entry" data-confirm-text="Are you sure?" data-ajax-type="DELETE"
                     data-url="{{ url('/') }}/timecard/delete/{{ $sheet->id }}">
                     <i class="sl-icon-trash"></i>
                 </button> --}}
                <button type="button" title="{{ cleanLang(__('lang.delete')) }}"
                    class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm projectinv"
                    data-id="{{ $inv->id }}">
                    <i class="sl-icon-trash"></i>
                </button>
                {{-- EDIT --}}
                {{-- <button type="button" title="Edit"
                     class="data-toggle-action-tooltip btn btn-outline-success btn-circle btn-sm edit-add-modal-button
                js-ajax-ux-request reset-target-modal-form"
                     data-toggle="modal" data-target="#commonModal"
                     data-url="{{ url('/time_sheet/' . $sheet->id . '/edit') }}" data-loading-target="commonModalBody"
                     data-modal-title="Edit Timesheet"
                     data-action-url="{{ url('/time_sheet/' . $sheet->id . '?ref=list') }}" data-action-method="PUT"
                     data-action-ajax-loading-target="timesheets-td-container">
                     <i class="sl-icon-note"></i>
                 </button> --}}
                {{-- <button type="button"
                    class="data-toggle-action-tooltip btn btn-outline-success btn-circle btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                    data-toggle="modal" data-target="#commonModal"
                    data-url="{{ urlResource('/timesheets/create?' . request('resource_query') . '&time_id=' . $inv->id) }}"
                    data-loading-target="commonModalBody" data-modal-title="Add New Timeinv Entry"
                    data-action-url="{{ urlResource('/timeinvs?' . request('resource_query')) }}"
                    data-action-method="POST" data-action-ajax-class="js-ajax-ux-request"
                    data-action-ajax-loading-target="commonModalBody" data-save-button-class="js-ajax-request"
                    data-project-progress="0">
                    <i class="sl-icon-note"></i>
                </button> --}}
                <button type="button"
                    class="data-toggle-action-tooltip btn btn-outline-success btn-circle btn-sm edit-add-modal-button
    js-ajax-ux-request reset-target-modal-form"
                    data-toggle="modal" data-target="#commonModal"
                    data-url="{{ urlResource('/prq/create?projectinventory_id=' . $inv->id) }}"
                    data-loading-target="commonModalBody" data-modal-title="Edit Project Inventory"
                    data-action-url="{{ urlResource('/prq?') }}" data-action-method="POST"
                    data-action-ajax-loading-target="commonModalBody">
                    <i class="sl-icon-note"></i>
                </button>
                {{-- VIEW --}}
                {{-- <a href="javascript:void(0)" title="View"
                    class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm show-modal-button js-ajax-ux-request"
                    data-toggle="modal" data-url="{{ url('/') }}/timecard/show/{{ $inv->id }}"
                    data-target="#plainModal" data-loading-target="plainModalBody">
                    <i class="ti-new-window"></i>
                </a> --}}
                {{-- @endif --}}
            </span>
        </td>
    </tr>
@endforeach
