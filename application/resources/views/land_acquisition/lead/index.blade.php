@extends('layout.wrapper')

@section('title', 'Land Plots Management')

@section('content')
    <!-- Custom Styles -->
    <style>
        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }

        [type="checkbox"]:checked+label:before {
            display: none;
        }

        [type="checkbox"]:checked+label {
            padding-left: 12px;
        }

        [type="checkbox"].filled-in:checked.chk-col-light-blue+label:after {
            display: none;
        }

        table th,
        table td {
            font-size: 0.8rem;
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
            max-width: 120px;
        }
    </style>

    <!-- Box Layout for Add Land Plot -->
    <div class="box mb-4">

        <div class="box-header with-border">
            <h3 class="box-title">Add Lead Plot</h3>
            <div class="box-tools pull-right">
                <a class="text-dark" href="{{ route('land.plot.create') }}">
                    <button type="button" class="btn btn-xs btn-primary">
                        <span class="ion ion-md-add"></span> Add New
                    </button>
                </a>
            </div>
        </div>

    </div>

    <!-- Box Layout for Listing -->
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Lead List</h3>
        </div>
        <div class="box-body">
            <div class="box-datatable">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="lead_table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Number</th>
                                <th>Email</th>
                                <th>Location</th>
                                <th>By</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>L001</td>
                                <td>Plot-101</td>
                                <td>Green Valley</td>
                                <td>1500 sq.ft.</td>
                                <td>Ramesh Kumar</td>
                                <td>Available</td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('land.plot.show', 1) }}" class="btn btn-sm btn-outline-info m-1"
                                            data-bs-toggle="tooltip" title="View">
                                            <i class="bi bi-eye"></i></a>
                                        <a href="{{ route('land.plot.edit', 1) }}"
                                            class="btn btn-sm btn-outline-primary m-1" data-bs-toggle="tooltip"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-outline-danger m-1 deleteLand" data-id="L001"
                                            data-bs-toggle="tooltip" title="Delete">
                                            <i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>L002</td>
                                <td>Plot-202</td>
                                <td>Sunrise Enclave</td>
                                <td>2000 sq.ft.</td>
                                <td>Shyam Verma</td>
                                <td>Sold</td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('land.plot.show', 2) }}" class="btn btn-sm btn-outline-info m-1"
                                            data-bs-toggle="tooltip" title="View">
                                            <i class="bi bi-eye"></i></a>
                                        <a href="{{ route('land.plot.edit', 2) }}"
                                            class="btn btn-sm btn-outline-primary m-1" data-bs-toggle="tooltip"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-outline-danger m-1 deleteLand" data-id="L002"
                                            data-bs-toggle="tooltip" title="Delete">
                                            <i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteLandModal" tabindex="-1" aria-labelledby="deleteLandModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this land plot?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteLandBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Message Box -->
    <div id="messageBox" class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050; display: none;">
        <div class="alert alert-dark shadow-lg" id="messageText" role="alert"></div>
    </div>

    <!-- Scripts -->
    <script>
        $(document).ready(function() {
            $('<h3 class="h3 header-heading">Plot Management </h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');
            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');


            // Initialize DataTable
            $('#land_table').DataTable({
                lengthChange: true,
                ordering: true,
                searching: true,
                bDestroy: true
            });

            // Tooltip Init
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Message Function
            function showMessage(message, isError = false) {
                const alertClass = isError ? 'alert-danger' : 'alert-success';
                $('#messageText').removeClass('alert-danger alert-success').addClass(alertClass).text(message);
                $('#messageBox').fadeIn().delay(3000).fadeOut();
            }

            // Delete Land Plot
            let rowToDelete = null;
            let landIdToDelete = null;

            $(document).on('click', '.deleteLand', function() {
                rowToDelete = $(this).closest('tr');
                landIdToDelete = $(this).data('id');
                const modal = new bootstrap.Modal(document.getElementById('deleteLandModal'));
                modal.show();
            });

            $('#confirmDeleteLandBtn').on('click', function() {
                if (rowToDelete) {
                    rowToDelete.fadeOut(400, function() {
                        $(this).remove();
                        showMessage(`Land plot ${landIdToDelete} deleted successfully!`);
                    });
                }
                const modal = bootstrap.Modal.getInstance(document.getElementById('deleteLandModal'));
                modal.hide();
            });
        });
    </script>
@endsection
