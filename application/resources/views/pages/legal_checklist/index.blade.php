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
                    Add Checklist Item</h3>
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
                                <label>Land Parcel</label>
                                <select class="form-control" name="category" id="category">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Type</label>
                                <select class="form-control" name="vendor" id="vendor">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Authority</label>
                                <input type="number" name="amount" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="due_date">Issue Date</label>
                                    <input class="form-control date" id="due_date" placeholder="Date" name="due_date"
                                        id="due_date" type="text">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="expiry_date">Expiry Date</label>
                                    <input class="form-control date" id="expiry_date" placeholder="Date" name="expiry_date"
                                        id="expiry_date" type="text">
                                </div>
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
                Checklist Items </h3>
        </div>
        <div class="box-body">
            <div class="box-datatable ">
                <table class="datatables-demo table table-striped table-bordered" id="checklist">
                    <div class="row d-flex justify-content-end">
                        <thead>
                            <tr>
                                <th>Land Parcel</th>
                                <th>Type</th>
                                <th>Authority</th>
                                <th>Issue Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                </table>
            </div>
        </div>
    </div>

    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">
                Dispute Cases </h3>
        </div>
        <div class="box-body">
            <div class="box-datatable ">
                <table class="datatables-demo table table-striped table-bordered" id="dispute">
                    <div class="row d-flex justify-content-end">
                        <thead>
                            <tr>
                                <th>Case Number</th>
                                <th>Court</th>
                                <th>Filling Date</th>
                                <th>Next Hearing</th>
                                <th>Case Status</th>
                            </tr>
                        </thead>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#checklist').dataTable({
                "bDestroy": true,
            });
            $('#dispute').dataTable({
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
        $('<h3 class="h3 header-heading">Checklist Item</h3>')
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
