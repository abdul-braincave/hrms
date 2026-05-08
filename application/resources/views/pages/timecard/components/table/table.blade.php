{{-- <div class="card count-{{ @count($timesheets) }}" id="timesheets-table-wrapper">
    <div class="card-body">
        <div class="table-responsive list-table-wrapper">
            @if (@count($timesheets) > 0)
                <table id="timesheets-list-table" class="table m-t-0 m-b-0 table-hover no-wrap contact-list"
                    data-page-size="10">
                    <thead>
                        <tr>
                            <th class="timesheets_col_user"><a class="js-ajax-ux-request js-list-sorting" id="sort_user"
                                    href="javascript:void(0)"
                                    data-url="{{ urlResource('/timesheets?action=sort&orderby=user&sortorder=asc') }}">{{ 'SR No' }}<span
                                        class="sorting-icons"></span></a>
                            </th>
                            <th class="timesheets_col_user"><a class="js-ajax-ux-request js-list-sorting" id="sort_user"
                                    href="javascript:void(0)"
                                    data-url="{{ urlResource('/timesheets?action=sort&orderby=user&sortorder=asc') }}">{{ 'FIN NO' }}<span
                                        class="sorting-icons"></span></a>
                            </th>
                            <th class="timesheets_col_user"><a class="js-ajax-ux-request js-list-sorting" id="sort_user"
                                    href="javascript:void(0)"
                                    data-url="{{ urlResource('/timesheets?action=sort&orderby=user&sortorder=asc') }}">{{ 'Employee' }}<span
                                        class="sorting-icons"></span></a>
                            </th>
                            @foreach ($dayy as $key => $d)
                                <th class="timesheets_col_user"><a class="js-ajax-ux-request js-list-sorting"
                                        id="sort_user" href="javascript:void(0)"
                                        data-url="{{ urlResource('/timesheets?action=sort&orderby=user&sortorder=asc') }}">{{ $W[$key] }}<span>
                                        </span><span> </span>{{ $d }}<span class="sorting-icons"></span></a>
                                </th>
                            @endforeach

                            <th class="timesheets_col_user"><a class="js-ajax-ux-request js-list-sorting" id=""
                                    href="javascript:void(0)"
                                    data-url="{{ urlResource('/timesheets?action=sort&orderby=user&sortorder=asc') }}">{{ 'Total' }}<span
                                        class="sorting-icons"></span></a>
                            </th>
                            <th class="timesheets_col_user"><a class="js-ajax-ux-request js-list-sorting" id="sort_user"
                                    href="javascript:void(0)"
                                    data-url="{{ urlResource('/timesheets?action=sort&orderby=user&sortorder=asc') }}">{{ 'Action' }}<span
                                        class="sorting-icons"></span></a>
                            </th>


                        </tr>
                    </thead>
                    <tbody id="timesheets-td-container">
                        <!--ajax content here-->
                        @include('pages.timecard.components.table.ajax')
                        <!--ajax content here-->
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="20">
                                <!--load more button-->
                                @include('misc.load-more-button')
                                <!--load more button-->
                            </td>
                        </tr>
                    </tfoot>
                </table>
                @endif @if (@count($timesheets) == 0)
                    <!--nothing found-->
                    @include('notifications.no-results-found')
                    <!--nothing found-->
                @endif
        </div>
    </div>
</div> --}}
<div class="card count-{{ @count($timesheets) }}" id="timesheet-table-wrapper">
    <div class="card-body">
        <div class="table-responsive">

            @if (@count($timesheets) > 0)
                <table id="timesheet-table" class="table m-t-0 m-b-0 table-hover no-wrap contact-list">
                    <thead>
                        <tr>
                            {{-- <th>ID</th> --}}
                            <th>Code</th>
                            {{-- <th>Activity</th>
                            <th>Sub Activity</th> --}}
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Total Hours</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="timesheets-td-container">
                        @include('pages.timecard.components.table.ajax')
                    </tbody>
                    {{--
                    <tfoot>
                        <tr>
                            <td colspan="20">
                                @include('misc.load-more-button')
                            </td>
                        </tr>
                    </tfoot> --}}
                </table>
            @else
                @include('notifications.no-results-found')
            @endif

        </div>
    </div>
</div>
