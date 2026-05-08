@extends('layout.wrapper') @section('content')
    <!-- main content -->
    <style>
        [type="checkbox"]:checked+label:before {
            display: none;
        }

        [type="checkbox"]:checked+label {
            padding-left: 12px;

        }

        [type="checkbox"].filled-in:checked.chk-col-light-blue+label:after {
            display: none;
        }
    </style>
    <style>
        #add_form {
            height: 100% !Important;
        }
    </style>

    <div class="box mb-4">
        <div id="accordion">
            <div class="box-header with-border">
                <h3 class="box-title">
                    Add Payment Schedule</h3>
                <div class="box-tools pull-right"> <a class="text-dark collapsed" data-toggle="collapse" href="#add_form"
                        aria-expanded="false">
                        <button type="button" class="btn btn-xs btn-primary"> <span class="ion ion-md-add"> Add New</span>
                        </button>
                    </a> </div>
            </div>
            <div id="add_form" class="collapse add-form " data-parent="#accordion" style="">
                <div class="box-body">

                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-3">
                                <label>Land Acquisition Record</label>
                                <select class="form-control" name="record" id="record">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Milestone</label>
                                <select class="form-control" name="milestone" id="milestone">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Amount</label>
                                <input type="number" name="amount" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="due_date">Due Date</label>
                                    <input class="form-control date" id="due_date" placeholder="Date" name="due_date"
                                        id="due_date" type="text">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label>Status</label>
                                <select class="form-control" name="status" id="status">
                                    <option value="">Select</option>
                                    <option value="1">Approved</option>
                                    <option value="2">Pending</option>
                                    <option value="3">Cancel</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                Save </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">
                Payment Schedules </h3>
        </div>
        <div class="box-body">
            <div class="box-datatable ">
                <table class="datatables-demo table table-striped table-bordered" id="invoice_table">
                    <div class="row d-flex justify-content-end">
                        <thead>
                            <tr>
                                <th>Record</th>
                                <th>Milestone</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#invoice_table').dataTable({
                "bDestroy": true,
            });
        });
    </script>
    <!--main content -->
@endsection
@push('styles')
    <style>
        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }
    </style>
@endpush
@push('scripts')
    <script>
        $('<h3 class="h3 header-heading">Payment Schedule</h3>')
            .css({
                'white-space': 'nowrap',
                'overflow': 'hidden',
                'text-overflow': 'ellipsis',
                'max-width': '100%'
            })
            .insertBefore('#header_action');
        $('#toggleSidebar').hide();
        $('.sidebar').hide().removeClass('sidebar');
    </script>
@endpush
