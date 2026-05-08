@extends('layout.wrapper')

@section('content')
    <div class="container-fluid my-5">
        <div class="card shadow mt-4">
            <div class="card-body">
                <form action="{{ url()->current() }}" method="GET">
                    <div class="row align-items-end g-3">
                        <div class="col-md-4">
                            <label for="from_date" class="form-label fw-semibold">From Date</label>
                            <input type="date" class="form-control" id="from_date" name="from_date"
                                value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="to_date" class="form-label fw-semibold">To Date</label>
                            <input type="date" class="form-control" id="to_date" name="to_date"
                                value="{{ request('to_date') }}">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-1"></i> Search
                            </button>
                            <a href="{{ url()->current() }}" class="btn btn-secondary ms-2">
                                <i class="bi bi-eraser me-1"></i> Clear
                            </a>
                        </div>
                    </div>
                </form>
                <div class="row align-items-end pt-3 ml-3">
                    <button class="btn btn-secondary mr-2">
                        <i class="bi bi-lightning-charge-fill "></i> Generate Plan
                    </button>
                    <button class="btn btn-secondary mr-2">
                        <i class="bi bi-sliders"></i> Adjust Plan
                    </button>
                    <button class="btn btn-secondary">
                        <i class="bi bi-file-earmark-excel"></i> Export to Excel
                    </button>
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="row g-4 my-3">
            <div class="col-md-3">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <i class="bi bi-clipboard-check display-5 mb-2"></i>
                        <h6 class="fw-semibold">Total Planned</h6>
                        <h3 class="fw-bold mb-0">12</h3>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-success w-100 h-px-3" role="progressbar" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <i class="bi bi-clock-history display-5 mb-2"></i>
                        <h6 class="fw-semibold">On-Time %</h6>
                        <h3 class="fw-bold mb-0">87%</h3>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-danger w-100 h-px-3" role="progressbar" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <i class="bi bi-exclamation-triangle display-5 mb-2"></i>
                        <h6 class="fw-semibold">Delayed Jobs</h6>
                        <h3 class="fw-bold mb-0">3</h3>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-primary w-100 h-px-3" role="progressbar" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <i class="bi bi-bar-chart-fill display-5 mb-2"></i>
                        <h6 class="fw-semibold">Capacity Utilization</h6>
                        <h3 class="fw-bold mb-0">72%</h3>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-info w-100 h-px-3" role="progressbar" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Weekly Calendar --}}
        <div class="card shadow"> {{-- Corrected typo from <dic> to <div> --}}
            <div class="card-body">
                <h5 class="fw-semibold mb-3">
                    <i class="bi bi-calendar-week me-2"></i> Weekly Calendar View
                </h5>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr class="fw-semibold">
                                <th>Workcenter</th>
                                <th>Monday</th>
                                <th>Tuesday</th>
                                <th>Wednesday</th>
                                <th>Thursday</th>
                                <th>Friday</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-medium">Assembly</td>
                                <td class="calendar-slot">
                                    <div class="fw-semibold">MO #1001</div>
                                    <span class="badge bg-primary">
                                        <i class="bi bi-calendar-check me-1"></i> Planned
                                    </span>
                                </td>
                                <td class="calendar-slot">
                                    <div class="fw-semibold">MO #1002</div>
                                    <span class="badge bg-success">
                                        <i class="bi bi-play-fill me-1"></i> In Progress
                                    </span>
                                </td>
                                <td class="calendar-slot"></td>
                                <td class="calendar-slot">
                                    <div class="fw-semibold">MO #1003</div>
                                    <span class="badge bg-danger">
                                        <i class="bi bi-exclamation-circle me-1"></i> Delayed
                                    </span>
                                </td>
                                <td class="calendar-slot"></td>
                            </tr>
                            <tr>
                                <td class="fw-medium">Packaging</td>
                                <td class="calendar-slot"></td>
                                <td class="calendar-slot"></td>
                                <td class="calendar-slot">
                                    <div class="fw-semibold">MO #1004</div>
                                    <span class="badge bg-primary">
                                        <i class="bi bi-calendar-check me-1"></i> Planned
                                    </span>
                                </td>
                                <td class="calendar-slot"></td>
                                <td class="calendar-slot">
                                    <div class="fw-semibold">MO #1005</div>
                                    <span class="badge bg-success">
                                        <i class="bi bi-play-fill me-1"></i> In Progress
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* sidebar hide */
        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }

        .calendar-slot {
            min-height: 90px;
            vertical-align: top;
            padding: 10px;
        }

        /* small table  */
        table th {
            font-size: 0.75rem;
            /* Corrected value */
            font-weight: bold !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100px;
        }

        .table th,
        .table td {
            font-size: 0.75rem;
            padding: 0.2rem !important;
        }

        .badge {
            font-size: 0.75rem;
            color: #fff;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Update the header text dynamically
        $('<h3 class="h3 header-heading">Production Planning</h3>')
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
