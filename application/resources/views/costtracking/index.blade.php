@extends('layout.wrapper')

@section('content')
<div class="container py-4">

    <!-- Header with Add New -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Cost, Time & Resource Tracking</h2>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addEntryModal">
            <i class="fa fa-plus"></i> Add New
        </button>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">MO Reference</label>
                    <input type="text" class="form-control" placeholder="Enter MO #">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Product</label>
                    <input type="text" class="form-control" placeholder="Product Name">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Workcenter</label>
                    <select class="form-select">
                        <option selected>All</option>
                        <option>Cutting</option>
                        <option>Welding</option>
                        <option>Assembly</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date Range</label>
                    <input type="date" class="form-control">
                </div>
            </form>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="row text-center mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Planned Cost</h5>
                    <p class="fs-4 text-primary">₹ 1,20,000</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Actual Cost</h5>
                    <p class="fs-4 text-danger">₹ 1,35,500</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Planned Time</h5>
                    <p class="fs-4 text-primary">240 hrs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Actual Time</h5>
                    <p class="fs-4 text-danger">275 hrs</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Variance Table -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="mb-3">Planned vs Actual (By Operation)</h5>
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Operation</th>
                        <th>Planned Time</th>
                        <th>Actual Time</th>
                        <th>Planned Cost</th>
                        <th>Actual Cost</th>
                        <th>Variance %</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Cutting</td>
                        <td>40 hrs</td>
                        <td>48 hrs</td>
                        <td>₹ 20,000</td>
                        <td>₹ 24,000</td>
                        <td class="text-danger">+20%</td>
                    </tr>
                    <tr>
                        <td>Welding</td>
                        <td>60 hrs</td>
                        <td>55 hrs</td>
                        <td>₹ 30,000</td>
                        <td>₹ 28,500</td>
                        <td class="text-success">-8%</td>
                    </tr>
                    <tr>
                        <td>Assembly</td>
                        <td>140 hrs</td>
                        <td>172 hrs</td>
                        <td>₹ 70,000</td>
                        <td>₹ 83,000</td>
                        <td class="text-danger">+18%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Resource Utilization -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="mb-3">Resource Utilization</h5>
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Workcenter</th>
                        <th>Utilization %</th>
                        <th>Downtime (hrs)</th>
                        <th>Operator(s)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Cutting</td>
                        <td>92%</td>
                        <td>4</td>
                        <td>Ravi, Manoj</td>
                    </tr>
                    <tr>
                        <td>Welding</td>
                        <td>78%</td>
                        <td>12</td>
                        <td>Arjun, Suresh</td>
                    </tr>
                    <tr>
                        <td>Assembly</td>
                        <td>85%</td>
                        <td>8</td>
                        <td>Rohit, Deepak</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Actions -->
    <div class="d-flex gap-2">
        <button class="btn btn-primary">Download Report (PDF)</button>
        <button class="btn btn-success">Download Report (Excel)</button>
    </div>

</div>

<!-- Add New Entry Modal -->
<div class="modal fade" id="addEntryModal" tabindex="-1" aria-labelledby="addEntryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-4">
                        <label class="form-label">MO Reference</label>
                        <input type="text" name="mo_reference" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Product</label>
                        <input type="text" name="product" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Workcenter</label>
                        <input type="text" name="workcenter" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Planned Cost</label>
                        <input type="number" name="planned_cost" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Actual Cost</label>
                        <input type="number" name="actual_cost" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Planned Time (hrs)</label>
                        <input type="number" name="planned_time" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Actual Time (hrs)</label>
                        <input type="number" name="actual_time" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Operators</label>
                        <input type="text" name="operators" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Remarks</label>
                        <input type="text" name="remarks" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save Entry</button>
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
        $('<h3 class="h3 header-heading">Cost Tracking</h3>')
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
