<div class="card count-{{ @count($invoice) }}" id="invoice-table-wrapper">
    <div class="card-body">
        
        <div><h2>Project Cost Report</h2></div>
        <div class="table-responsive list-table-wrapper">
            @if (@count($invoice) > 0)

            <div style="text-align:right;margin-bottom:10px;">
            <a href="{{url('reports/exportCSV?project_id=')}}{{$invoice[0]->project_id}}" class="btn btn-xs btn-success" > <span class="ion ion-md-add"></span>
                        Export</a></div>
                       
            <table id="expenses-list-table" class="table m-t-0 m-b-0 table-hover no-wrap expense-list"
                data-page-size="10">
                <!-- <thead>
                    <tr>
                    <th class="expenses_col_date">Product
                        </th>
                        <th class="expenses_col_date">Cost
                        </th>
                      
                    </tr>
                </thead> -->
                <tbody id="expenses-td-container">
                    <!--ajax content here-->
                  
                    @include('pages.reports.expense.components.ajax')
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
            @endif @if (@count($invoice) == 0)
            <!--nothing found-->
            @include('notifications.no-results-found')
            <!--nothing found-->
            @endif
        </div>
    </div>
</div>