@extends('layout.wrapper')

@section('title', 'Financial Dashboard')

@section('content')
    <div class="container-fluid p-4">
        <!-- Header -->
        <div class="d-flex justify-content-end align-items-center mb-4">
            <div class="filter-btn-group btn-group bg-light p-1 rounded-pill" role="group">
                <button type="button" class="btn btn-light active" data-period="daily">Daily</button>
                <button type="button" class="btn btn-light" data-period="weekly">Weekly</button>
                <button type="button" class="btn btn-light" data-period="monthly">Monthly</button>
                <button type="button" class="btn btn-light" data-period="yearly">Yearly</button>
            </div>
        </div>

        <!-- KPI Cards -->
        <div class="row row-cols-1 row-cols-md-3 row-cols-xl-5 g-4 mb-4">
            <div class="col">
                <div class="card kpi-card">
                    <div class="card-body">
                        <div class="kpi-icon bg-primary-light text-primary-light me-3">
                            <i class="fas fa-university"></i>
                        </div>
                        <div>
                            <h6 class="card-subtitle text-muted">Bank Balance</h6>
                            <h4 class="card-title fw-bold" id="bankBalance">₹0.00</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card kpi-card">
                    <div class="card-body">
                        <div class="kpi-icon bg-success-light text-success-light me-3">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div>
                            <h6 class="card-subtitle text-muted">Cash Balance</h6>
                            <h4 class="card-title fw-bold" id="cashBalance">₹0.00</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card kpi-card">
                    <div class="card-body">
                        <div class="kpi-icon bg-success-light text-success-light me-3">
                            <i class="fas fa-arrow-circle-down"></i>
                        </div>
                        <div>
                            <h6 class="card-subtitle text-muted">Total Inflows</h6>
                            <h4 class="card-title fw-bold" id="totalInflows">₹0.00</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card kpi-card">
                    <div class="card-body">
                        <div class="kpi-icon bg-danger-light text-danger-light me-3">
                            <i class="fas fa-arrow-circle-up"></i>
                        </div>
                        <div>
                            <h6 class="card-subtitle text-muted">Total Outflows</h6>
                            <h4 class="card-title fw-bold" id="totalOutflows">₹0.00</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card kpi-card">
                    <div class="card-body">
                        <div class="kpi-icon bg-warning-light text-warning-light me-3">
                            <i class="fas fa-coins"></i>
                        </div>
                        <div>
                            <h6 class="card-subtitle text-muted" id="pettyCashTitle">Daily Petty Cash</h6>
                            <h4 class="card-title fw-bold" id="pettyCashValue">₹0.00</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Inflows vs. Outflows</h5>
                        <canvas id="inflowOutflowChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Cash Flow Trend</h5>
                        <canvas id="cashFlowTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-bell text-warning"></i> Alerts & Notifications</h5>
                    </div>
                    <div class="card-body" id="alertsContainer">
                        <!-- Alerts will be dynamically inserted here -->
                        <p class="text-muted text-center">No alerts at this time.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('styles')
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Inter', sans-serif;
        }

        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.15);
        }

        .kpi-card .card-body {
            display: flex;
            align-items: center;
        }

        .kpi-icon {
            font-size: 2.5rem;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .text-success-light {
            color: #198754;
        }

        .bg-success-light {
            background-color: #d1e7dd;
        }

        .text-primary-light {
            color: #0d6efd;
        }

        .bg-primary-light {
            background-color: #cfe2ff;
        }

        .text-warning-light {
            color: #ffc107;
        }

        .bg-warning-light {
            background-color: #fff3cd;
        }

        .text-danger-light {
            color: #dc3545;
        }

        .bg-danger-light {
            background-color: #f8d7da;
        }

        .filter-btn-group .btn {
            border-radius: 1.5rem;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(function() {
            $('<h3 class="h3 header-heading">Financial Dashboard</h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');
            const MOCK_DATA = {
                daily: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    inflows: [1200, 1900, 1500, 2500, 2100, 3200, 2800],
                    outflows: [800, 1200, 2000, 1800, 2400, 2000, 1900],
                    petty_cash: [50, 75, 60, 80, 120, 90, 40]
                },
                weekly: {
                    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                    inflows: [15000, 18000, 12000, 22000],
                    outflows: [11000, 19500, 14000, 17000],
                    petty_cash: [450, 550, 400, 600]
                },
                monthly: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov',
                        'Dec'
                    ],
                    inflows: [60000, 75000, 80000, 72000, 95000, 88000, 110000, 98000, 85000, 105000, 120000,
                        130000
                    ],
                    outflows: [55000, 78000, 70000, 75000, 85000, 92000, 95000, 102000, 80000, 90000, 100000,
                        115000
                    ],
                    petty_cash: [2100, 2400, 2200, 2500, 2800, 3000, 3200, 2900, 2600, 3100, 3500, 3800]
                },
                yearly: {
                    labels: ['2021', '2022', '2023', '2024'],
                    inflows: [980000, 1150000, 1300000, 1500000],
                    outflows: [890000, 1200000, 1250000, 1350000],
                    petty_cash: [36500, 41000, 45000, 50000]
                }
            };

            const initialBankBalance = 250000;
            const initialCashBalance = 50000;
            let inflowOutflowChart, cashFlowTrendChart;

            // --- HELPER FUNCTIONS ---
            const formatCurrency = (value) => new Intl.NumberFormat('en-IN', {
                style: 'currency',
                currency: 'INR'
            }).format(value);

            const generateAlerts = (data) => {
                const $alertsContainer = $('#alertsContainer').empty();
                let alertsFound = false;
                const netFlows = data.inflows.map((inflow, i) => inflow - data.outflows[i]);

                netFlows.forEach((flow, i) => {
                    if (flow < 0) {
                        alertsFound = true;
                        $alertsContainer.append(`
                            <div class="alert alert-warning d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Negative Cash Flow:</strong> A net outflow of ${formatCurrency(Math.abs(flow))} was recorded for ${data.labels[i]}.
                            </div>`);
                    }
                });

                data.outflows.forEach((outflow, i) => {
                    if (data.inflows[i] > 0 && (outflow / data.inflows[i]) > 0.95) {
                        alertsFound = true;
                        $alertsContainer.append(`
                             <div class="alert alert-danger d-flex align-items-center">
                                 <i class="fas fa-exclamation-triangle me-2"></i>
                                 <strong>Unusual Outflow:</strong> A high outflow of ${formatCurrency(outflow)} was detected for ${data.labels[i]}. Please review.
                             </div>`);
                    }
                });

                if (!alertsFound) {
                    $alertsContainer.html('<p class="text-muted text-center">No alerts at this time.</p>');
                }
            };

            // --- MAIN UPDATE FUNCTION ---
            const updateDashboard = (period) => {
                const data = MOCK_DATA[period];

                // 1. Update KPI Cards
                const totalInflows = data.inflows.reduce((sum, val) => sum + val, 0);
                const totalOutflows = data.outflows.reduce((sum, val) => sum + val, 0);
                const netFlow = totalInflows - totalOutflows;
                const totalPettyCash = data.petty_cash.reduce((sum, val) => sum + val, 0);

                $('#totalInflows').text(formatCurrency(totalInflows));
                $('#totalOutflows').text(formatCurrency(totalOutflows));
                $('#bankBalance').text(formatCurrency(initialBankBalance + netFlow));
                $('#cashBalance').text(formatCurrency(initialCashBalance));

                // Update Petty Cash card
                if (period === 'daily') {
                    $('#pettyCashTitle').text('Total Petty Cash');
                    $('#pettyCashValue').text(formatCurrency(totalPettyCash));
                } else {
                    let divisor = data.petty_cash.length * 7; // weeks
                    if (period === 'monthly') divisor = data.petty_cash.length * 30;
                    if (period === 'yearly') divisor = data.petty_cash.length * 365;
                    const avgPettyCash = totalPettyCash / (divisor || 1);
                    $('#pettyCashTitle').text('Avg. Daily Petty Cash');
                    $('#pettyCashValue').text(formatCurrency(avgPettyCash));
                }

                // 2. Update Charts
                const netFlows = data.inflows.map((inflow, i) => inflow - data.outflows[i]);
                if (inflowOutflowChart) inflowOutflowChart.destroy();
                if (cashFlowTrendChart) cashFlowTrendChart.destroy();

                inflowOutflowChart = new Chart($('#inflowOutflowChart'), {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                                label: 'Inflows',
                                data: data.inflows,
                                backgroundColor: 'rgba(25, 135, 84, 0.6)'
                            },
                            {
                                label: 'Outflows',
                                data: data.outflows,
                                backgroundColor: 'rgba(220, 53, 69, 0.6)'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });

                cashFlowTrendChart = new Chart($('#cashFlowTrendChart'), {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Net Cash Flow',
                            data: netFlows,
                            fill: true,
                            backgroundColor: 'rgba(13, 110, 253, 0.1)',
                            borderColor: 'rgba(13, 110, 253, 1)',
                            pointBackgroundColor: netFlows.map(v => v < 0 ?
                                'rgba(220, 53, 69, 1)' : 'rgba(13, 110, 253, 1)'),
                            pointBorderColor: '#fff',
                            pointHoverRadius: 7,
                            pointRadius: 5,
                            tension: 0.3
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });

                generateAlerts(data);
            };

            // --- EVENT LISTENERS ---
            $('.filter-btn-group .btn').on('click', function() {
                $('.filter-btn-group .btn').removeClass('active');
                $(this).addClass('active');
                updateDashboard($(this).data('period'));
            });

            // --- INITIAL LOAD ---
            updateDashboard('monthly');
        });
    </script>
@endpush
