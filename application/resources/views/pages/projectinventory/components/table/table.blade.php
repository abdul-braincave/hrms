{{-- <div class="card count-{{ @count($notes) }}" id="notes-table-wrapper">
    <div class="card count-1" id="notes-table-wrapper">

        <div class="card-body">
            <div class="table-responsive">
                @if (0 > 0)
                    <table id="note-foo-addrow" class="table m-t-0 m-b-0 table-hover no-wrap contact-list"
                        data-page-size="10">
                        <thead>
                            <tr>
                                @if (config('visibility.notes_col_checkboxes'))
                                    <th class="list-checkbox-wrapper">
                                        <!--list checkbox-->
                                        <span class="list-checkboxes display-inline-block w-px-20">
                                            <input type="checkbox" id="listcheckbox-notes" name="listcheckbox-notes"
                                                class="listcheckbox-all filled-in chk-col-light-blue"
                                                data-actions-container-class="notes-checkbox-actions-container"
                                                data-children-checkbox-class="listcheckbox-notes">
                                            <label for="listcheckbox-notes"></label>
                                        </span>
                                    </th>
                                @endif

                                <th class="notes_col_added">Product Name</th>
                                <th class="notes_col_title">Product Total Qtn.</th>
                                <th class="notes_col_tags">Product Receive Qtn.</th>
                                <th class="notes_col_date">Product Remaining Qtn.</th>
                                <th class="notes_col_date">Product Receive Date</th>

                            </tr>
                        </thead>
                        <tbody id="notes-td-container">
                            <!--ajax content here-->
                            @include('pages.projectinventory.components.table.ajax')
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
                    @endif @if (@count($grn_data) == 0)
                        <!--nothing found-->
                        @include('notifications.no-results-found')
                        <!--nothing found-->
                    @endif
            </div>
        </div>
    </div> --}}
<div class="card count-{{ @count($inventories) }}" id="notes-table-wrapper">
    <div class="card">

        <div class="card-body">
            <div class="table-responsive">

                @if (@count($inventories) > 0)

                    <table class="table m-t-0 m-b-0 table-hover no-wrap contact-list">
                        <thead>
                            <tr>

                                @if (config('visibility.notes_col_checkboxes'))
                                    <th class="list-checkbox-wrapper">
                                        <span class="list-checkboxes display-inline-block w-px-20">
                                            <input type="checkbox" class="listcheckbox-all filled-in chk-col-light-blue"
                                                data-children-checkbox-class="listcheckbox-inv">
                                            <label></label>
                                        </span>
                                    </th>
                                @endif

                                <th>Product Name</th>
                                <th>Total Qty</th>
                                <th>Used Qty</th>
                                <th>Remaining Qty</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody id="notes-td-container">
                            <!-- ajax content -->
                            @include('pages.projectinventory.components.table.ajax')
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="20">
                                    @include('misc.load-more-button')
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                @else
                    <!-- nothing found -->
                    @include('notifications.no-results-found')

                @endif

            </div>
        </div>
    </div>
</div>
