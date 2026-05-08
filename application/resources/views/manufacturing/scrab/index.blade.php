@extends('layout.wrapper')

@section('title', 'Scrap List')

@section('content')
    <div class="container-fluid my-5">
        <div class="card shadow rounded-3">
            <div class="card-header bg-white p-3 d-flex justify-content-end align-items-center">
                <a href="{{ route('manufacturing.scrab.create') }}" class="btn btn-info btn-sm">Add New</a>
            </div>
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="text-dark">
                            <tr>
                                <th>Scrap ID</th>
                                <th scope="col">Material</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Date</th>
                                <th scope="col">Reason for Scrap</th>
                                <th scope="col">Location</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>S001</td>
                                <td>Steel Beams</td>
                                <td>5 Tons</td>
                                <td>2025-09-15</td>
                                <td>Construction surplus</td>
                                <td>Yard A</td>
                                <td><span class="badge bg-success text-light">Available</span></td>
                                <td>
                                    <div class="d-flex">

                                        <a href="{{ route('manufacturing.scrab.edit', 5) }}"
                                            class="btn btn-sm btn-outline-primary m-1" data-bs-toggle="tooltip"
                                            title="Edit"><i class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-outline-danger m-1 deleteScrapItem" data-id="S001"
                                            data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>S002</td>
                                <td>Copper Wire</td>
                                <td>500 kg</td>
                                <td>2025-09-16</td>
                                <td>Damaged during installation</td>
                                <td>Warehouse B</td>
                                <td><span class="badge bg-warning text-light">Pending Disposal</span></td>
                                <td>
                                    <div class="d-flex">

                                        <a href="{{ route('manufacturing.scrab.edit', 5) }}"
                                            class="btn btn-sm btn-outline-primary m-1" data-bs-toggle="tooltip"
                                            title="Edit"><i class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-outline-danger m-1 deleteScrapItem" data-id="S002"
                                            data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>S003</td>
                                <td>Used Office Chairs</td>
                                <td>15 Units</td>
                                <td>2025-09-17</td>
                                <td>Office renovation</td>
                                <td>Building C</td>
                                <td><span class="badge bg-secondary text-light">Sold</span></td>
                                <td>
                                    <div class="d-flex">

                                        <a href="{{ route('manufacturing.scrab.edit', 5) }}"
                                            class="btn btn-sm btn-outline-primary m-1" data-bs-toggle="tooltip"
                                            title="Edit"><i class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-outline-danger m-1 deleteScrapItem" data-id="S003"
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

    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConfirmModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn btn-info btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <div class="modal-body text-dark">
                    Are you sure you want to delete this scrap item?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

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
        }

        .table th,
        .table td {
            padding: 0.75rem !important;
            vertical-align: middle;
        }

        .table td {
            font-size: 0.8rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .badge {
            font-size: 0.75rem;
            white-space: nowrap;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Update the header text dynamically
        $('<h3 class="h3 header-heading">Scrap Management</h3>')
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

            // Variables to store the row and ID to be deleted
            let rowToDelete = null;
            let scrapIdToDelete = null;

            // Delete button click handler
            $(document).on('click', '.deleteScrapItem', function() {
                rowToDelete = $(this).closest('tr');
                scrapIdToDelete = $(this).data('id');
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
                        showMessage(`Scrap Item ${scrapIdToDelete} deleted successfully!`);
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
