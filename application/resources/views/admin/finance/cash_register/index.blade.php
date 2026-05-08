@extends('layout.wrapper')

@section('title', 'Cash Register')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-end align-items-center mb-4">
            <a href="{{ route('finance.cash-register.create') }}" class="btn btn-info btn-lg">
                <i class="fas fa-plus mr-1"></i> New Entry
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row mb-4 pb-3 border-bottom">
                    <div class="col-md-10">
                        <div class="form-group">
                            <label for="startDate" class="font-weight-bold">Date Range</label>
                            <div class="input-group">
                                <input type="date" class="form-control" id="startDate">
                                <div class="input-group-prepend input-group-append"><span class="input-group-text">to</span>
                                </div>
                                <input type="date" class="form-control" id="endDate">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary btn-block" id="filterBtn">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                    </div>
                </div>

                <div id="transactionDisplay">
                    <h3 class="mb-3">Cash Ledger Statement</h3>
                    <div class="table-responsive">
                        <table class="table transaction-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Particulars</th>
                                    <th class="text-right">Receipt (Dr)</th>
                                    <th class="text-right">Payment (Cr)</th>
                                    <th class="text-right">Balance</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="transactionTableBody"></tbody>
                            <tfoot class="font-weight-bold">
                                <tr>
                                    <td colspan="4" class="text-right">Closing Balance</td>
                                    <td id="closingBalance" class="text-right"></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        :root {
            --header-bg: #F8F9FA;
            --border-color: #EAECEF;
            --text-dark: #333;
            --font-monospace: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, Courier, monospace;
        }

        .card {
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .transaction-table {
            font-size: 0.95rem;
        }

        .transaction-table thead {
            background-color: var(--header-bg);
        }

        .transaction-table th {
            font-weight: 600;
            color: var(--text-dark);
            border-bottom: 2px solid var(--border-color);
            padding: 1rem 0.75rem;
        }

        .transaction-table td {
            vertical-align: middle !important;
            padding: 1rem 0.75rem;
            border-top: 1px solid var(--border-color);
        }

        .transaction-table tbody tr:hover {
            background-color: #f5f5f5;
        }

        .transaction-table .text-right {
            font-family: var(--font-monospace);
        }

        .text-debit {
            color: #008B5E;
            font-weight: 500;
        }

        .text-credit {
            color: #D0021B;
            font-weight: 500;
        }

        .transaction-table tfoot {
            background-color: var(--header-bg);
            border-top: 2px solid var(--border-color);
        }

        .transaction-table tfoot td {
            font-size: 1.1rem;
            color: var(--text-dark);
        }

        .loading-row td,
        .message-row td {
            background-color: #f8f9fa;
            color: #6c757d;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('<h3 class="h3 header-heading">Cash Register</h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');
            // --- Helper Functions ---
            function setDefaultDates() {
                const today = new Date();
                const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
                const toISODateString = (date) => date.toISOString().split('T')[0];

                $('#startDate').val(toISODateString(firstDayOfMonth));
                $('#endDate').val(toISODateString(today));
            }

            function formatCurrency(number) {
                return new Intl.NumberFormat('en-IN', {
                    style: 'decimal',
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(number);
            }

            function renderTransactions(data) {
                const tableBody = $("#transactionTableBody");
                tableBody.empty();

                if (!data) {
                    tableBody.html(
                        `<tr class="message-row"><td colspan="6" class="text-center p-4">Error loading data.</td></tr>`
                    );
                    return;
                }

                let runningBalance = data.openingBalance;

                tableBody.append(
                    `<tr style="background-color: #f0f8ff;">
                        <td></td>
                        <td >Opening Balance</td>
                        <td></td><td></td>
                        <td class="text-right">${formatCurrency(runningBalance)}</td>
                        <td></td>
                    </tr>`
                );

                if (data.transactions && data.transactions.length > 0) {
                    data.transactions.forEach(entry => {
                        // For a cash register: Debit is money IN (receipt), Credit is money OUT (payment)
                        runningBalance += entry.debit - entry.credit;

                        let receiptAmount = entry.debit > 0 ?
                            `<span class="text-debit">${formatCurrency(entry.debit)}</span>` :
                            '<span class="text-muted">-</span>';
                        let paymentAmount = entry.credit > 0 ?
                            `<span class="text-credit">${formatCurrency(entry.credit)}</span>` :
                            '<span class="text-muted">-</span>';

                        tableBody.append(
                            `<tr>
                                <td>${entry.date}</td>
                                <td>${entry.particulars}</td>
                                <td class="text-right">${receiptAmount}</td>
                                <td class="text-right">${paymentAmount}</td>
                                <td class="text-right">${formatCurrency(runningBalance)}</td>
                                <td class="text-center d-flex">
                                    <button class="btn btn-sm btn-outline-info edit-btn mr-2" data-id="${entry.id}" title="Edit"><i class="fas fa-pencil-alt"></i></button>
                                    <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${entry.id}" title="Delete"><i class="fas fa-trash-alt"></i></button>
                                </td>
                            </tr>`
                        );
                    });
                } else {
                    tableBody.append(
                        `<tr class="message-row"><td colspan="6" class="text-center p-4">No transactions found for this period.</td></tr>`
                    );
                }
                $("#closingBalance").text(formatCurrency(runningBalance));
            }

            // --- Event Handlers ---
            $('#filterBtn').on('click', function() {
                $('#transactionTableBody').html(
                    `<tr class="loading-row"><td colspan="6" class="text-center p-4"><i class="fas fa-spinner fa-spin fa-2x"></i><h5 class="mt-2 mb-0">Loading...</h5></td></tr>`
                );
                $.ajax({
                    url: '{{ route('finance.cash-register.index') }}',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        start_date: $('#startDate').val(),
                        end_date: $('#endDate').val()
                    },
                    success: (response) => renderTransactions(response.data),
                    error: (xhr) => {
                        console.error("Error:", xhr);
                        $('#transactionTableBody').html(
                            `<tr class="message-row"><td colspan="6" class="text-center p-4 text-danger">Failed to load data.</td></tr>`
                        );
                    }
                });
            });

            $('#transactionTableBody').on('click', '.edit-btn', function() {
                const id = $(this).data('id');
                let url = '{{ route('finance.cash-register.edit', ':id') }}';
                window.location.href = url.replace(':id', id);
            });

            $('#transactionTableBody').on('click', '.delete-btn', function() {
                const transactionId = $(this).data('id');
                const row = $(this).closest('tr');
                let deleteUrl = '{{ route('finance.cash-register.destroy', ':id') }}'.replace(':id',
                    transactionId);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // --- AJAX call for REAL database deletion ---
                        $.ajax({
                            url: deleteUrl,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function(response) {
                                Swal.fire('Deleted!', 'The entry has been deleted.',
                                    'success');
                                // $('#filterBtn').click(); // Refresh the table
                                row.remove();
                            },
                            error: function(xhr) {
                                Swal.fire('Error!', 'Could not delete the entry.',
                                    'error');
                            }
                        });
                    }
                });
            });

            // --- Initialization ---
            setDefaultDates();
            $('#filterBtn').click(); // Automatically load data on page entry

        });
    </script>
@endpush
