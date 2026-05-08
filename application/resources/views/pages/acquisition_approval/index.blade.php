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
                    Add Acquisition Approval</h3>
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
                                <label>Requestor</label>
                                <input type="text" name="requestor" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>Land Details</label>
                                <input type="textarea" name="land_details" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>Requested Amount</label>
                                <input type="number" name="requested_amount" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>Priority</label>
                                <select class="form-control" name="priority" id="priority">
                                    <option value="">Select</option>
                                    <option value="1">High</option>
                                    <option value="2">Medium</option>
                                </select>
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
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">
                Acquisition Approvals
            </h3>
        </div>
        <div class="box-body">
            <div class="box-datatable ">
                <table class="datatables-demo table table-striped table-bordered" id="invoice_table">
                    <div class="row d-flex justify-content-end">
                        <thead>
                            <tr>
                                <th>Requestor</th>
                                <th>Land Details</th>
                                <th>Requested Amount</th>
                                <th>Priority</th>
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
