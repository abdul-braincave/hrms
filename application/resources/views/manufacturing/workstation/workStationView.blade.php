@extends('layout.wrapper')
@section('title', 'work Station')

@section('content')
    <!-- Station Detail card -->
    <div id="station_detail">
        <!-- Header -->
        <div class="page-header">
            <h4 class="h4"> <span id="sd_heading"> WH/MO/00011 - Manual Assembly </span> <i class="bi bi-gear-fill"></i>
            </h4>
            <div>
                <a href="{{ route('workstation.shopfloor') }}" class="btn btn-secondary btn-borderless">
                    <i class="bi bi-building"></i> Open Shop Floor
                </a>
                <button class="btn btn-secondary btn-borderless">
                    Mark as Done
                </button>
            </div>
        </div>

        <!-- Card -->
        <div class="card shadow">
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-8">
                        <p><strong>Work Order:</strong><span id="sd_order">Manual Assembly</span></p>
                        <p><strong>Work Center:</strong> <span id="sd_name">Assembly 1</span></p>
                        <p><strong>Assigned:</strong> <span id="sd_operator"><i class="bi bi-person-circle"></i>
                                Mitchell Admin</span></p>
                        <p><strong>Start Date:</strong> <span id="sd_date">08/27/2025 12:59 <strong>to</strong>
                                08/28/2025 12:30</span>
                        </p>
                        <p><strong>Expected Duration:</strong> <span id="sd_expected_duration">60:00 minutes</span></p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Product:</strong> <span id="sd_product">[FURN_8522] Table Top</span></p>
                        <p><strong>Quantity:</strong> <span id="sd_qty">1.00</span></p>
                        <p><strong>Lot/Serial Number:</strong> <span id="sd_lot_no">--</span></p>
                        <p><strong>Manufacturing Order:</strong> <span id="sd_mo">WH/MO/00011</span></p>
                    </div>
                </div>

                <!-- Tabs -->
                <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="time-tab" data-bs-toggle="tab" data-bs-target="#time"
                            type="button" role="tab">
                            Time Tracking
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="components-tab" data-bs-toggle="tab" data-bs-target="#components"
                            type="button" role="tab">
                            Components
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- Time Tracking -->
                    <div class="tab-pane fade show active" id="time" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless">
                                <thead class="table-light">
                                    <tr class="text-dark fw-bold">
                                        <th>Employee</th>
                                        <th>Duration</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Productivity</th>
                                        {{-- <th>
                                            <i class="bi bi-sliders"></i>
                                        </th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Mitchell Admin</td>
                                        <td>00:05</td>
                                        <td>08/27/2025 12:59</td>
                                        <td>08/27/2025 12:59</td>
                                        <td>Fully Productive Time</td>
                                        {{-- <td class="time_tra_del">
                                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i>
                                            </button>
                                        </td> --}}
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Components -->
                    <div class="tab-pane fade" id="components" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless">
                                <thead class="table-light">
                                    <tr class="text-dark fw-bold">
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        {{-- <th>
                                            <i class="bi bi-sliders"></i>
                                        </th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Chair</td>
                                        <td>25</td>
                                        <td>08/27/2025 12:59</td>
                                        <td>08/27/2025 12:59</td>
                                        {{-- <td class="time_tra_del">
                                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i>
                                            </button>
                                        </td> --}}
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');
            $('.time_tra_del').click(function() {
                if (confirm('Delete this Time Track?')) {
                    $(this).closest('tr').fadeOut(500, function() {
                        $(this).remove();
                    });
                }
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
    </style>
@endpush
