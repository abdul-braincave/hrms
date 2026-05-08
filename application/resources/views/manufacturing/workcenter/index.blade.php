@extends('layout.wrapper')

@section('content')
    <!-- Sidebar Tabs -->
    <div class="card shadow" id="dataTable">
        <div class="d-flex justify-content-end m-2 ">
            <button class="btn btn-info" id="formOpenBtn">
                New
            </button>
        </div>
        <div class="card-body">
            <ul class="nav nav-tabs mb-4" id="routingTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="workcenter-tab" data-bs-toggle="tab" data-bs-target="#workcenter"
                        type="button">Workcenter Master</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="routing-tab" data-bs-toggle="tab" data-bs-target="#routing"
                        type="button">Routing
                        Master</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="operations-routing-tab" data-bs-toggle="tab"
                        data-bs-target="#operations-routing" type="button">Operations Routing</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="workcenter-routing-tab" data-bs-toggle="tab"
                        data-bs-target="#workcenter-routing" type="button">Work Center Routing</button>
                </li>
            </ul>

            <div class="tab-content" id="routingTabsContent">

                <!-- Workcenter Master -->
                <div class="tab-pane fade show active" id="workcenter" role="tabpanel">
                    <h4>Workcenter Master</h4>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Workcenter Code</th>
                                <th>Type</th>
                                <th>Department</th>
                                <th>Location</th>
                                <th>Capacity</th>
                                <th>Op. Time/Unit</th>
                                <th>Setup Time</th>
                                <th>Efficiency (%)</th>
                                <th>Cost/Hour</th>
                                <th>Max Hrs/Day</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>WC01</td>
                                <td>Machine</td>
                                <td>Fabrication</td>
                                <td>Plant A</td>
                                <td>100</td>
                                <td>3 min</td>
                                <td>10 min</td>
                                <td>90%</td>
                                <td>$50</td>
                                <td>8</td>
                                <td>Active</td>
                            </tr>
                            <tr>
                                <td>WC02</td>
                                <td>Manual</td>
                                <td>Assembly</td>
                                <td>Plant B</td>
                                <td>60</td>
                                <td>5 min</td>
                                <td>15 min</td>
                                <td>80%</td>
                                <td>$30</td>
                                <td>8</td>
                                <td>Active</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Routing Master -->
                <div class="tab-pane fade" id="routing" role="tabpanel">
                    <h4>Routing Master</h4>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Routing ID</th>
                                <th>Product Name</th>
                                <th>Version</th>
                                <th>Description</th>
                                <th>Effective From</th>
                                <th>Effective To</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>R001</td>
                                <td>Product A</td>
                                <td>1.0</td>
                                <td>Standard fabrication process</td>
                                <td>2024-01-01</td>
                                <td>2025-01-01</td>
                                <td>Active</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Routing Operations Table -->
                    <h4 class="mt-4">Routing Operations</h4>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Seq</th>
                                <th>Operation</th>
                                <th>Workcenter</th>
                                <th>Duration/Unit</th>
                                <th>Setup Time</th>
                                <th>Wait Time</th>
                                <th>Transfer Time</th>
                                <th>Manual Override</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Cutting</td>
                                <td>WC01</td>
                                <td>3 min</td>
                                <td>10 min</td>
                                <td>2 min</td>
                                <td>1 min</td>
                                <td>No</td>
                                <td>Use standard cutting blade</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Welding</td>
                                <td>WC01</td>
                                <td>5 min</td>
                                <td>5 min</td>
                                <td>1 min</td>
                                <td>1 min</td>
                                <td>Yes</td>
                                <td>Extra safety gear required</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Painting</td>
                                <td>WC02</td>
                                <td>4 min</td>
                                <td>2 min</td>
                                <td>1 min</td>
                                <td>2 min</td>
                                <td>No</td>
                                <td>Dry before packaging</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Operations Routing -->
                <div class="tab-pane fade" id="operations-routing" role="tabpanel">
                    <h4>Operations Routing</h4>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Operation</th>
                                <th>Status</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Cutting</td>
                                <td><span class="badge bg-success">In Progress</span></td>
                                <td>10:00 AM</td>
                                <td>—</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" style="width: 70%">70%</div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Welding</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>—</td>
                                <td>—</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar bg-secondary" style="width: 0%">0%</div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Painting</td>
                                <td><span class="badge bg-secondary">Not Started</span></td>
                                <td>—</td>
                                <td>—</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar bg-secondary" style="width: 0%">0%</div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Work Center Routing -->
                <div class="tab-pane fade" id="workcenter-routing" role="tabpanel">
                    <h4>Work Center Routing</h4>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Workcenter</th>
                                <th>Assigned Operation</th>
                                <th>Status</th>
                                <th>Operator</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>WC01</td>
                                <td>Cutting</td>
                                <td><span class="badge bg-success">Running</span></td>
                                <td>John Doe</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" style="width: 70%">70%</div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>WC01</td>
                                <td>Welding</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>—</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar bg-secondary" style="width: 0%">0%</div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>WC02</td>
                                <td>Painting</td>
                                <td><span class="badge bg-secondary">Not Started</span></td>
                                <td>—</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar bg-secondary" style="width: 0%">0%</div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Add Routing / Workcenter Modal -->
    <div class="card shadow d-none" id="addRoutingForm">
        <div class="card-body">
            <form method="POST">
                @csrf
                <div class="d-flex align-items-center">
                    <button class="btn btn-info" type="submit">Confirm</button>
                    <button class="btn btn-secondary" type="button" id="formCloseBtn">Cancel</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-6 my-2 d-flex">
                        <label class="form-label">Workcenter Code</label>
                        <input type="text" name="wc_code" class="form-control" required>
                    </div>
                    <div class="col-md-6 my-2 d-flex">
                        <label class="form-label mr-2">Type</label>
                        <select name="wc_type" class="form-select " required>
                            <option>Machine</option>
                            <option>Manual</option>
                        </select>
                    </div>
                    <div class="col-md-6 my-2 d-flex">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control">
                    </div>
                    <div class="col-md-6 my-2 d-flex">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control">
                    </div>
                    <div class="col-md-4 my-2 d-flex">
                        <label class="form-label">Capacity</label>
                        <input type="number" name="capacity" class="form-control">
                    </div>
                    <div class="col-md-4 my-2 d-flex">
                        <label class="form-label">Op. Time/Unit (min)</label>
                        <input type="number" name="op_time" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Setup Time (min)</label>
                        <input type="number" name="setup_time" class="form-control">
                    </div>
                    <div class="col-md-4 my-2 d-flex">
                        <label class="form-label">Efficiency (%)</label>
                        <input type="number" name="efficiency" class="form-control">
                    </div>
                    <div class="col-md-4 my-2 d-flex">
                        <label class="form-label">Cost/Hour</label>
                        <input type="number" name="cost_hour" step="0.01" class="form-control">
                    </div>
                    <div class="col-md-4 my-2 d-flex">
                        <label class="form-label">Max Hrs/Day</label>
                        <input type="number" name="max_hours" class="form-control">
                    </div>
                    <div class="col-md-4 my-2 d-flex">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select mr-2">
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-6 my-2 d-flex">
                        <label class="form-label">Routing ID</label>
                        <input type="text" name="routing_id" class="form-control">
                    </div>
                    <div class="col-md-6 my-2 d-flex">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="product_name" class="form-control">
                    </div>
                    <div class="col-md-4 my-2 d-flex">
                        <label class="form-label">Version</label>
                        <input type="text" name="version" class="form-control">
                    </div>
                    <div class="col-md-4 my-2 d-flex">
                        <label class="form-label">Effective From</label>
                        <input type="date" name="effective_from" class="form-control">
                    </div>
                    <div class="col-md-4 my-2 d-flex">
                        <label class="form-label">Effective To</label>
                        <input type="date" name="effective_to" class="form-control">
                    </div>
                    <div class="col-md-12 my-2 d-flex">
                        <label class="form-label">Description / Notes</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        // Update the header text dynamically
        $('<h3 class="h3 header-heading">Routing & Workcenter Management</h3>')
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
        $(function() {
            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');
            $('#formOpenBtn').click(function() {
                $('#addRoutingForm').removeClass('d-none');
                $('#dataTable').addClass('d-none');
            });
            $('#formCloseBtn').click(function() {
                $('#addRoutingForm').addClass('d-none');
                $('#dataTable').removeClass('d-none');
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        /* sidebar hide */
        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }

        /* small table  */
        table th {
            font-size: 0.75;
            font-weight: bold !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100px;
        }

        .table th {
            padding: 0.2rem !important;
        }

        .table td {
            font-size: 0.75rem;
            padding: 0.2rem !important;
        }

        .badge {
            font-size: 0.75rem;
        }

        /* btn group  */
        .header-btn .active {
            background-color: #704b66 !important;
        }

        .header-btn {
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-info {
            border-radius: 3px !important;
            margin-right: 2px;
            padding: 0px 0.8rem !important;
            height: 2rem;
        }

        /* check box position */
        .checkbox_td {
            position: absolute;
        }

        [type="checkbox"]:not(:checked),
        [type="checkbox"]:checked {
            position: absolute;
            left: 35px !important;
            top: 10px !important;
            opacity: 1 !important;
        }

        /* input field */
        [type="text"] {
            border: none;
            border-bottom: 2px solid black;
            background-color: transparent;
        }

        [type="number"] {
            border: none;
            border-bottom: 2px solid black;
            background-color: transparent;
        }

        input[type="date"] {
            margin-left: 5px;
            background: transparent;
            border: none;
            border-bottom: 2px solid black;
        }

        select[name="status"],
        select[name="wc_type"] {
            background: transparent;
            border: none;
            border-bottom: 2px solid black;
        }

        .badge {
            color: #fff;
        }
    </style>
@endpush
