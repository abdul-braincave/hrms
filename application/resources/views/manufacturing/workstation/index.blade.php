@extends('layout.wrapper')
@section('title', 'work Station')
@section('content')
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Logo section -->
            <div class="logo">
                <a class="navbar-brand" href="{{ url('/hrms/admin/dashboard') }}">
                    <img src="{{ runtimeLogoSmall() }}" alt="homepage" class="logo-small" />
                    <img src="{{ runtimeLogoLarge() }}" alt="homepage" class="logo-large" />
                </a>
            </div>

            <!-- Menu -->
            <nav>
                <a href="javascript:void(0)" id="menu-workstation" class="active">
                    <i class="bi bi-gear-fill"></i> Work Station
                </a>
                <a href="javascript:void(0)" id="menu-operator">
                    <i class="bi bi-person-gear"></i> Operator Control
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1 p-3" id="station_list">

            <!-- Work Station Section -->
            <div id="workstation-section">
                <div class="row justify-content-end p-4">
                    <button class="btn btn-info " data-bs-toggle="modal" data-bs-target="#addStationModal">
                        Add New
                    </button>
                </div>

                <div class="row mb-4">
                    <!-- Example Station Cards -->
                    <div class="col-md-3">
                        <div class="card station-card p-3 shadow"
                            data-station='{"id":1,"name":"Assembly 1","status":"Running","mo":"WH/MO/00011","operator":"Mitchell Admin","order" : "Manual Assemblly","assign_to" : "Mitchel Admin","expected_duration" : "60","product" : "[FURN_8522] Table TOp","qty" : "1","serial_no" : "12","date":"12/08/2025","lot":"5252"}'>
                            <h5>Assembly 1</h5>
                            <p>Status: <strong class="text-success">Running</strong></p>
                            <p>MO: WH/MO/00011</p>
                            <p>Operator: Mitchell Admin</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card station-card p-3 shadow"
                            data-station='{"id":2,"name":"Station #2","status":"Paused","mo":"WH/MO/00012","operator":"Ravi","order" : "Manual Assemblly","assign_to" : "Mitchel Admin","expected_duration" : "60","product" : "[FURN_8522] Table TOp","qty" : "1","serial_no" : "12","date":"12/08/2025","lot":"5252"}'>
                            <h5>Station #2</h5>
                            <p>Status: <strong class="text-warning">Paused</strong></p>
                            <p>MO: WH/MO/00012</p>
                            <p>Operator: Ravi</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card station-card p-3 shadow"
                            data-station='{"id":3,"name":"Station #3","status":"Breakdown","mo":"WH/MO/00013","operator":"Ali","order" : "Manual Assemblly","assign_to" : "Mitchel Admin","expected_duration" : "60","product" : "[FURN_8522] Table TOp","qty" : "1","serial_no" : "12","date":"12/08/2025","lot":"5252"}'>
                            <h5>Station #3</h5>
                            <p>Status: <strong class="text-danger">Breakdown</strong></p>
                            <p>MO: WH/MO/00013</p>
                            <p>Operator: Ali</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card station-card p-3 shadow"
                            data-station='{"id":1,"name":"Station #4","status":"Idle","mo":"WH/MO/00045","operator":"Rahul","order" : "Manual Assemblly","assign_to" : "Mitchel Admin","expected_duration" : "60","product" : "[FURN_8522] Table TOp","qty" : "1","serial_no" : "12","date":"12/08/2025","lot":"5252"}'>
                            <h5>Station #4</h5>
                            <p>Status: <strong class="text-dark">Idle</strong></p>
                            <p>MO: WH/MO/00045</p>
                            <p>Operator: rahul</p>
                        </div>
                    </div>
                </div>

                <!-- ========================= -->
                <!-- Work Orders List Section -->
                <!-- ========================= -->
                <div class="card shadow">
                    <div class="card-body">
                        <div class="work-orders">
                            <h4 class="h4">Work Orders</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Operation</th>
                                            <th>Work Center</th>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Expected Duration</th>
                                            <th>Real Duration</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="workOrdersTable">
                                        <tr>
                                            <td>Manual Assembly</td>
                                            <td>Assembly 1</td>
                                            <td>[FURN_8522] Table Top</td>
                                            <td>1.00</td>
                                            <td>60:00</td>
                                            <td>00:05</td>
                                            <td>
                                                <span class="badge text-light bg-info">In Progress</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Rework</td>
                                            <td>Assembly 1</td>
                                            <td>[FURN_8855] Drawer</td>
                                            <td>5.00</td>
                                            <td>00:05</td>
                                            <td>19:55</td>
                                            <td>
                                                <span class="badge text-light bg-info">In Progress</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Manual Assembly</td>
                                            <td>Assembly 1</td>
                                            <td>[FURN_7800] Desk Combination</td>
                                            <td>3.00</td>
                                            <td>180:00</td>
                                            <td>00:00</td>
                                            <td>
                                                <span class="badge text-light bg-secondary">To Do</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Total</strong></td>
                                            <td>240:05</td>
                                            <td></td>
                                            <td>00:05</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Work Orders -->

                <!-- ================================ -->
                <!-- Started & Assigned Work List -->
                <!-- ================================ -->
                <div class="card shadow">
                    <div class="card-body">
                        <div class="started-assigned-work">
                            <h3 class="h4">Started & Assigned Work</h3>
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead class="text-dark">
                                        <tr>
                                            <th>Work Order</th>
                                            <th>Operator</th>
                                            <th>Status</th>
                                            <th>Start Time</th>
                                            <th>Work Center</th>
                                        </tr>
                                    </thead>
                                    <tbody id="startedAssignedTable">
                                        <tr>
                                            <td>WH/MO/00011</td>
                                            <td>Mitchell Admin</td>
                                            <td><span class="badge bg-success text-dark fs-2 ">Started</span></td>
                                            <td>27-08-2025 12:59</td>
                                            <td>Assembly 1</td>
                                        </tr>
                                        <tr>
                                            <td>WH/MO/00012</td>
                                            <td>Ravi</td>
                                            <td><span class="badge bg-info text-light fs-2 ">Assigned</span></td>
                                            <td>27-08-2025 14:05</td>
                                            <td>Station #2</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Operator Control Section -->
            <div id="operator-section" class="d-none">
                <div class="card shadow">
                    <div class="card-body">
                        <form class="mt-3">
                            <div class="row gy-3">
                                <div class="col-md-4">
                                    <div class="d-flex my-2">
                                        <label class="form-label">MO/WO Number</label>
                                        <input type="text" class="form-control" placeholder="Enter MO/WO ID">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex my-2">
                                        <label class="form-label">Quantity Produced</label>
                                        <input type="number" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex my-2">
                                        <label class="form-label">Quantity Rejected</label>
                                        <input type="number" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex my-2">
                                        <label class="form-label mr-2">Select Station</label>
                                        <select class="form-select" name="station">
                                            <option value="" selected disabled></option>
                                            <option>Assembly 1</option>
                                            <option>Station #2</option>
                                            <option>Station #3</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex my-2">
                                        <label class="form-label mr-2">Downtime Reason</label>
                                        <select class="form-select" name="downtimeReason">
                                            <option>-- None --</option>
                                            <option>Maintenance</option>
                                            <option>Material Shortage</option>
                                            <option>Power Failure</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Remarks</label>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="col-12 d-flex gap-3">
                                    <button type="button" class="btn btn-secondary border-5">Start</button>
                                    <button type="button" class="btn btn-secondary border-5">Pause</button>
                                    <button type="button" class="btn btn-secondary border-5">Complete</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Add New Station Modal -->
    <div class="modal fade" id="addStationModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Work Station</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"> <i class="bi bi-x"></i>
                        </button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-6">
                            <div class="d-flex my-2">
                                <label class="form-label">Station Name / Number</label>
                                <input type="text" name="station_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex my-2">
                                <label class="form-label">Operator Name</label>
                                <input type="text" name="operator_name" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex my-2">
                                <label class="form-label">MO / WO Number</label>
                                <input type="text" name="mo_number" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex my-2">
                                <label class="form-label mr-2">Remarks</label>
                                <input type="text" name="remarks" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex my-2">
                                <label class="form-label mr-2">Status</label>
                                <select name="status" class="form-select">
                                    <option value="running" selected>Running</option>
                                    <option value="paused">Paused</option>
                                    <option value="breakdown">Breakdown</option>
                                    <option value="idle">Idle</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-info">Add Station</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#menu-workstation').on('click', function() {
                $(this).addClass('active');
                $('#operator-section').addClass('d-none');
                $('#workstation-section').removeClass('d-none');
                $('#menu-operator').removeClass('active');
                $('.header-heading').html('Work Station');
            });

            $('#menu-operator').on('click', function() {
                $(this).addClass('active');
                $('#operator-section').removeClass('d-none');
                $('#workstation-section').addClass('d-none');
                $('#menu-workstation').removeClass('active');
                $('.header-heading').html('Operator Control');
            });

            // Station card click handler
            $('.station-card').on('click', function() {
                window.location.href = "{{ route('workstation.stationcontroller') }}";
            });

            $('<h3 class="h3 header-heading">Work Station</h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');
        });
    </script>
@endsection
@push('styles')
    <style>
        .btn-borderless {
            border: none;
        }

        .btn-secondary {
            background-color: #dfe1e2;
            color: #000;
        }

        .btn-secondary:hover {
            background-color: #561c24;
        }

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

        select[name="status"] {
            background: transparent;
            border: none;
            border-bottom: 2px solid grey;
        }

        .gap-3 {
            gap: 1rem;
        }

        .border-5 {
            border-bottom: 0.2rem solid !important;
        }

        /* input field */
        [type="text"] {
            border: none;
            border-bottom: 2px solid grey;
            background-color: transparent;
        }

        [type="number"] {
            border: none;
            border-bottom: 2px solid grey;
            background-color: transparent;
        }

        select[name="downtimeReason"],
        select[name="station"] {
            background: transparent;
            border: none;
            border-bottom: 2px solid grey;
        }
    </style>
@endpush
