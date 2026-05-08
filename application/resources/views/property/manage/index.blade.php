@extends('layout.wrapper')

@section('title', 'Propert List')

@section('content')
    <div class="container-fluid my-5">
        <div class="card shadow rounded-3">
            <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center">
                <h3 class="h3 mb-0">Property Management</h3>
                <a href="{{route('property.manage.create')}}" class="btn btn-info btn-sm">Add New</a>
            </div>
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="text-dark">
                            <tr>
                                <th>Id</th>
                                <th scope="col">Property Type</th>
                                <th scope="col">Ownership Status</th>
                                <th scope="col">Usage</th>
                                <th scope="col">Address</th>
                                <th scope="col">Owner Name</th>
                                <th scope="col">Area</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>P001</td>
                                <td>Residential</td>
                                <td>Owned</td>
                                <td>Staff Quarters</td>
                                <td>123 Main St, Anytown</td>
                                <td>John Doe</td>
                                <td>2500 sq.ft.</td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{route('property.manage.show',5)}}" class="btn btn-sm btn-outline-info m-1 viewProperty"
                                            data-id="P001" data-bs-toggle="tooltip" title="View"><i
                                                class="bi bi-eye"></i></a>
                                        <a href="{{ route('property.manage.edit', 5) }}"
                                            class="btn btn-sm btn-outline-primary m-1 editProperty" data-id="P001"
                                            data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-outline-danger m-1 deleteProperty" data-id="P001"
                                            data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>P002</td>
                                <td>Commercial</td>
                                <td>Leased</td>
                                <td>Corporate Office</td>
                                <td>456 Tech Ave, Tech City</td>
                                <td>Jane Smith</td>
                                <td>8000 sq.ft.</td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{route('property.manage.show',5)}}" class="btn btn-sm btn-outline-info m-1 viewProperty"
                                            data-id="P002" data-bs-toggle="tooltip" title="View"><i
                                                class="bi bi-eye"></i></a>
                                        <a href="{{ route('property.manage.edit', 5) }}"
                                            class="btn btn-sm btn-outline-primary m-1 editProperty" data-id="P002"
                                            data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-outline-danger m-1 deleteProperty" data-id="P002"
                                            data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>P003</td>
                                <td>Industrial</td>
                                <td>Owned</td>
                                <td>Warehouse</td>
                                <td>789 Industrial Rd, Industrio</td>
                                <td>Acme Corp</td>
                                <td>50000 sq.ft.</td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{route('property.manage.show',5)}}" class="btn btn-sm btn-outline-info m-1 viewProperty"
                                            data-id="P003" data-bs-toggle="tooltip" title="View"><i
                                                class="bi bi-eye"></i></a>
                                        <a href="{{ route('property.manage.edit', 5) }}"
                                            class="btn btn-sm btn-outline-primary m-1 editProperty" data-id="P003"
                                            data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-outline-danger m-1 deleteProperty" data-id="P003"
                                            data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConfirmModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this property?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Message Box -->
    <div id="messageBox" class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050; display: none;">
        <div class="alert alert-dark shadow-lg" id="messageText" role="alert"></div>
    </div>
@endsection

@push('styles')
    <style>
        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }

        table th {
            font-size: 0.75rem;
            font-weight: bold !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100px;
        }

        .table th {
            padding: 0.5rem !important;
        }

        .table td {
            font-size: 0.75rem;
            padding: 0.5rem !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100px;
        }
    </style>
@endpush
@push('scripts')
    <script>
        $('<h3 class="h3 header-heading">Property Management</h3>')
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
    <script>
        $(document).ready(function() {
            // Function to show a custom message
            function showMessage(message, isError = false) {
                const alertClass = isError ? 'alert-danger' : 'alert-success';
                $('#messageText').removeClass('alert-danger alert-success').addClass(alertClass).text(message);
                $('#messageBox').fadeIn().delay(3000).fadeOut();
            }

            // Variable to store the row to be deleted
            let rowToDelete = null;
            let propertyIdToDelete = null;

            // Delete button click handler
            $(document).on('click', '.deleteProperty', function() {
                rowToDelete = $(this).closest('tr');
                propertyIdToDelete = $(this).data('id');
                const deleteConfirmModal = new bootstrap.Modal(document.getElementById(
                    'deleteConfirmModal'));
                deleteConfirmModal.show();
            });

            // Confirmation button inside modal click handler
            $('#confirmDeleteBtn').on('click', function() {
                if (rowToDelete) {
                    // Simulate AJAX call success
                    rowToDelete.fadeOut(500, function() {
                        $(this).remove();
                        showMessage(`Property ${propertyIdToDelete} deleted successfully!`);
                    });
                }
                // Hide the modal
                const deleteConfirmModal = bootstrap.Modal.getInstance(document.getElementById(
                    'deleteConfirmModal'));
                deleteConfirmModal.hide();
            });

            // Initialize tooltips
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(
                tooltipTriggerEl));
        });
    </script>
@endpush
