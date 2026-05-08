 {{-- @php
     $totalh = 0.0;
 @endphp
 @foreach ($bigarray as $keyy => $value)
     <tr>
         <td>{{ $keyy + 1 }} </td>
         <td>{{ $value->id_no }}</td>
         <td>{{ $value->first_name }} <input type="hidden" class="user_id" value="{{ $value->user_id }}" /></td>

         @php
             $userDataFound = false;
             $totalh = '0.00';
         @endphp

         @foreach ($emph as $key => $val)
             @if ($val->user_id == $value->user_id)
                 @foreach ($dayyr as $key => $day)
                     @php

                         $totalh += (float) $val->$day;
                     @endphp


                     <td>
                         <input type="text" class="form-control edit_ppe" data-field_id="{{ $value->user_id }}"
                             value="{{ $val->$day }}" name="{{ $day }}" disabled style="width: 70px;" />
                     </td>
                 @endforeach
                 @php
                     $userDataFound = true;
                 @endphp
                 @break
             @endif
         @endforeach

         @if (!$userDataFound)
             @foreach ($dayyr as $key => $day)
                 <td>
                     <input type="text" class="form-control edit_ppe" data-field_id="{{ $value->user_id }}"
                         value="" name="{{ $day }}" disabled style="width: 70px;" />
                 </td>
             @endforeach
         @endif
         <td>{{ $totalh }}</td>
         <td>
             <span data-toggle="tooltip" data-placement="top" title="edit">
                 <button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light edit_ppe"
                     data-field_id="{{ $value->user_id }}">
                     <i class="fa fa-pencil"></i>
                 </button>
             </span>

             <span data-toggle="tooltip" data-placement="top" title="delete">
                 <button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete"
                     data-toggle="modal" data-target=".delete-modal" data-record-id="{{ $value->user_id }}"
                     data-token_type="delete_ppe">
                     <span class="fa fa-trash"></span>
                 </button>
             </span>
         </td>
     </tr>
 @endforeach --}}
 {{-- @dd($timeSheetsData); --}}
 @foreach ($timeSheetsData as $sheet)
     <tr id="task_{{ $sheet->id }}" class="task-accepted">

         {{-- Checkbox Column (optional) --}}
         @if (config('visibility.timesheet_col_checkboxes'))
             <td class="timesheet_col_checkbox checkitem" id="timesheet_col_checkbox_{{ $sheet->id }}">
                 <span class="list-checkboxes display-inline-block w-px-20">
                     <input type="checkbox" id="listcheckbox-ts-{{ $sheet->id }}" name="ids[{{ $sheet->id }}]"
                         class="listcheckbox listcheckbox-ts filled-in chk-col-light-blue"
                         data-actions-container-class="timesheet-checkbox-actions-container">
                     <label for="listcheckbox-ts-{{ $sheet->id }}"></label>
                 </span>
             </td>
         @endif

         {{-- Project ID --}}
         {{-- <td class="ts_col_project">
             {{ $sheet->id ?? '---' }}
         </td> --}}
         <td class="ts_col_code">
             {{ $sheet->code ?? '---' }}
         </td>
         {{-- Activity Name --}}
         {{-- <td class="ts_col_activity">
             {{ $sheet->activity_name ?? '---' }}
         </td> --}}

         {{-- Sub Activity --}}
         {{-- <td class="ts_col_subactivity">
             {{ $sheet->sub_activity_name ?? '---' }}
         </td> --}}

         {{-- Start Time --}}
         <td class="ts_col_start">
             {{ $sheet->start_time ? date('d M Y h:i A', strtotime($sheet->start_time)) : '---' }}
         </td>

         {{-- End Time --}}
         <td class="ts_col_end">
             {{ $sheet->end_time ? date('d M Y h:i A', strtotime($sheet->end_time)) : '---' }}
         </td>

         {{-- Total Hours --}}
         <td class="ts_col_hours">
             {{-- <span class="badge badge-info"> --}}
             {{ $sheet->total_hours ?? 0 }}
             {{-- </span> --}}
         </td>

         {{-- Status --}}
         <td class="ts_col_status">
             @if ($sheet->status == 'open')
                 <span class="badge badge-success">Open</span>
             @elseif($sheet->status == 'close')
                 <span class="badge badge-warning">Close</span>
             @else
                 <span class="badge badge-default">{{ $sheet->status ?? '---' }}</span>
             @endif
         </td>

         {{-- Actions --}}
         <td class="ts_col_action actions_column">
             @if (config('visibility.timesheets_col_action'))
                 <span class="list-table-action dropdown font-size-inherit">

                     {{-- DELETE --}}
                     {{-- <button type="button" title="Delete"
                     class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm confirm-action-danger"
                     data-confirm-title="Delete Entry" data-confirm-text="Are you sure?" data-ajax-type="DELETE"
                     data-url="{{ url('/') }}/timecard/delete/{{ $sheet->id }}">
                     <i class="sl-icon-trash"></i>
                 </button> --}}
                     <button type="button" title="{{ cleanLang(__('lang.delete')) }}"
                         class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm timeSheetDeleteBtn"
                         data-id="{{ $sheet->id }}">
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
                     <a target="_blank" href="{{ url('/timecard/' . $sheet->id . '/print-preview') }}"
                         class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm">
                         <i class="mdi mdi-download"></i>
                     </a>
                     <button type="button"
                         class="data-toggle-action-tooltip btn btn-outline-success btn-circle btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                         data-toggle="modal" data-target="#commonModal"
                         data-url="{{ urlResource('/timesheets/create?' . request('resource_query') . '&time_id=' . $sheet->id) }}"
                         data-loading-target="commonModalBody" data-modal-title="Add New Timesheet Entry"
                         data-action-url="{{ urlResource('/timesheets?' . request('resource_query')) }}"
                         data-action-method="POST" data-action-ajax-class="js-ajax-ux-request"
                         data-action-ajax-loading-target="commonModalBody" data-save-button-class="js-ajax-request"
                         data-project-progress="0">
                         <i class="sl-icon-note"></i>
                     </button>

                     {{-- VIEW --}}
                     <a href="javascript:void(0)" title="View"
                         class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm show-modal-button js-ajax-ux-request"
                         data-toggle="modal" data-url="{{ url('/') }}/timecard/show/{{ $sheet->id }}"
                         data-target="#plainModal" data-loading-target="plainModalBody">
                         <i class="ti-new-window"></i>
                     </a>
             @endif
             </span>
         </td>

     </tr>
 @endforeach
 {{-- @if (!empty($notification))
    <script>
        showNotification("{{ $notification['type'] }}", "{{ $notification['value'] }}");
    </script>
@endif --}}
