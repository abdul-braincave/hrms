@extends('layout.wrapper')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header with Add New -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3><i class="fa-solid fa-boxes-stacked me-2"></i> Material Tracking Dashboard</h3>
            <div>
                <button class="btn btn-sm btn-success"><i class="fa fa-file-csv"></i> Download CSV</button>
                <button class="btn btn-sm btn-danger"><i class="fa fa-file-pdf"></i> Download PDF</button>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addMaterialModal">
                    <i class="fa fa-plus"></i> Add New
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-box mb-4">
            <form class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option>All</option>
                        <option>Available</option>
                        <option>In Production</option>
                        <option>Reserved</option>
                        <option>Delivered</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Location</label>
                    <select class="form-select">
                        <option>All</option>
                        <option>Warehouse</option>
                        <option>Workstation</option>
                        <option>Vendor</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date Range</label>
                    <input type="date" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">MO/PO Reference</label>
                    <input type="text" class="form-control" placeholder="Enter reference">
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Apply</button>
                    <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Material Code</th>
                        <th>Description</th>
                        <th>Batch/Serial No</th>
                        <th>UOM</th>
                        <th>Qty on Hand</th>
                        <th>Qty Issued</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Linked Order</th>
                        <th>Last Movement Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Sample Rows -->
                    <tr>
                        <td>MAT-001</td>
                        <td>Steel Rod 12mm</td>
                        <td>Batch-45</td>
                        <td>Kg</td>
                        <td>500</td>
                        <td>120</td>
                        <td>Warehouse A</td>
                        <td><span class="badge bg-success">Available</span></td>
                        <td>MO-102</td>
                        <td>2025-08-18</td>
                        <td>
                            <button class="btn btn-sm btn-info"><i class="fa fa-eye"></i> Ledger</button>
                            <button class="btn btn-sm btn-warning"><i class="fa fa-random"></i> Transfer</button>
                        </td>
                    </tr>
                    <tr>
                        <td>MAT-002</td>
                        <td>Copper Wire</td>
                        <td>SN-789</td>
                        <td>Meter</td>
                        <td>2000</td>
                        <td>300</td>
                        <td>Workstation B</td>
                        <td><span class="badge bg-primary">In Production</span></td>
                        <td>MO-103</td>
                        <td>2025-08-17</td>
                        <td>
                            <button class="btn btn-sm btn-info"><i class="fa fa-eye"></i> Ledger</button>
                            <button class="btn btn-sm btn-warning"><i class="fa fa-random"></i> Transfer</button>
                        </td>
                    </tr>
                    <tr>
                        <td>MAT-003</td>
                        <td>Plastic Granules</td>
                        <td>-</td>
                        <td>Kg</td>
                        <td>750</td>
                        <td>100</td>
                        <td>Vendor</td>
                        <td><span class="badge bg-danger">Delivered</span></td>
                        <td>PO-555</td>
                        <td>2025-08-15</td>
                        <td>
                            <button class="btn btn-sm btn-info"><i class="fa fa-eye"></i> Ledger</button>
                            <button class="btn btn-sm btn-warning"><i class="fa fa-random"></i> Transfer</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add New Material Modal -->
    <div class="modal fade" id="addMaterialModal" tabindex="-1" aria-labelledby="addMaterialModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Material</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Material Code</label>
                            <input type="text" name="material_code" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Description</label>
                            <input type="text" name="description" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Batch/Serial No</label>
                            <input type="text" name="batch_no" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">UOM</label>
                            <input type="text" name="uom" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Qty on Hand</label>
                            <input type="number" name="qty_hand" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Qty Issued</label>
                            <input type="number" name="qty_issued" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="Available">Available</option>
                                <option value="In Production">In Production</option>
                                <option value="Reserved">Reserved</option>
                                <option value="Delivered">Delivered</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Linked Order</label>
                            <input type="text" name="linked_order" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Last Movement Date</label>
                            <input type="date" name="last_movement_date" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save Material</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
@push('scripts')
    <script>
        // $(document).ready(function() {
        $('<h3 class="h3 header-heading">Material Tracking</h3>')
            .css({
                'white-space': 'nowrap',
                'overflow': 'hidden',
                'text-overflow': 'ellipsis',
                'max-width': '100%'
            })
            .insertBefore('#header_action');
        $('#toggleSidebar').hide();
        $('.sidebar').hide().removeClass('sidebar');
        // });
    </script>
@endpush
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
