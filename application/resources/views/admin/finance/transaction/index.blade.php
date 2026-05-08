@extends('layout.wrapper')

@section('title', 'Transactions Management')

@section('content')
    <div class="container-fluid">
        @can('permission', '105.5.3.1')
            <div class="d-flex justify-content-end align-items-center mb-4">
                <a href="{{ route('finance.transaction.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus mr-1"></i> Add Transaction
                </a>
            </div>
        @endcan
        {{-- @php
            if (!Gate::allows('permission', ['105.5.3.3'])) {
                Log::error('permission denied', [
                    'process' => '[permissions][tasks][index]',
                    'ref' => config('app.debug_ref'),
                    'function' => __FUNCTION__,
                    'file' => basename(__FILE__),
                    'line' => __LINE__,
                    'path' => __FILE__,
                ]);
                abort(403);
            }
        @endphp --}}
        <div class="card">
            <div class="card-body">
                <div class="row mb-4 pb-3 border-bottom">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="bankAccountSelect" class="font-weight-bold">Select Bank Account</label>
                            <select class="form-control form-control-lg" id="bankAccountSelect">
                                <option value="">-- Select an Account --</option>
                                @foreach ($accounts as $account)
                                    @if ($account->is_active)
                                        <option value="{{ $account->id }}">
                                            {{ $account->bank_name }} - {{ $account->account_holder_name }}
                                            ({{ $account->account_number }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="startDate" class="font-weight-bold">Date Range</label>
                            <div class="input-group">
                                <input type="date" class="form-control" id="startDate">
                                <div class="input-group-prepend input-group-append">
                                    <span class="input-group-text">to</span>
                                </div>
                                <input type="date" class="form-control" id="endDate">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-center">
                        <button class="btn btn-primary  btn-block" id="filterBtn">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                    </div>
                </div>

                <div id="transactionDisplay" style="display: none;">
                    <h3 class="mb-3">Statement for: <span id="selectedAccountName"
                            class="font-weight-bold text-dark"></span></h3>
                    <div class="table-responsive">
                        <table class="table transaction-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Particulars</th>
                                    <th class="text-right">Debit</th>
                                    <th class="text-right">Credit</th>
                                    <th class="text-right">Balance</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="transactionTableBody">
                            </tbody>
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
                <div id="messageArea" class="text-center p-5">
                    <i class="fas fa-hand-pointer fa-3x text-muted mb-3"></i>
                    <h4>Please select a bank account and click Filter.</h4>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        :root {
            --primary-color: #4A90E2;
            --header-bg: #F8F9FA;
            --border-color: #EAECEF;
            --text-dark: #333;
            --text-light: #777;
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
            color: #D0021B;
            font-weight: 500;
        }

        .text-credit {
            color: #008B5E;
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
    <style>
        :root {
            --primary-color: #4A90E2;
            --header-bg: #F8F9FA;
            --border-color: #EAECEF;
            --text-dark: #333;
            --text-light: #777;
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
            color: #D0021B;
            font-weight: 500;
        }

        .text-credit {
            color: #008B5E;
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
            $('<h3 class="h3 header-heading">Transactions</h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');

            function setDefaultDates() {
                const today = new Date(),
                    firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1),
                    toISODateString = e => {
                        const t = e => (e < 10 ? "0" + e : e);
                        return `${e.getFullYear()}-${t(e.getMonth()+1)}-${t(e.getDate())}`
                    };
                $("#startDate").val(toISODateString(firstDayOfMonth)), $("#endDate").val(toISODateString(today))
            }
            setDefaultDates(), $("#filterBtn").on("click", function() {
                const e = $("#bankAccountSelect").val(),
                    t = $("#startDate").val(),
                    o = $("#endDate").val();
                e ? ($("#transactionDisplay").show(), $("#messageArea").hide(), $("#transactionTableBody")
                    .html(
                        '<tr class="loading-row"><td colspan="6" class="text-center p-4"><i class="fas fa-spinner fa-spin fa-2x"></i><h5 class="mt-2 mb-0">Loading Transactions...</h5></td></tr>'
                    ), $.ajax({
                        url: "{{ route('finance.transaction.index') }}",
                        type: "GET",
                        dataType: "json",
                        data: {
                            bank_account_id: e,
                            start_date: t,
                            end_date: o
                        },
                        success: function(e) {
                            e && e.data ? renderTransactions(e.data) : displayError(
                                "Received an invalid response from the server.")
                        },
                        error: function(e) {
                            console.error("Error fetching transactions:", e);
                            let t = e.responseJSON && e.responseJSON.message ? e.responseJSON
                                .message : "An unexpected error occurred.";
                            displayError(t)
                        }
                    })) : ($("#transactionDisplay").hide(), $("#messageArea").show().html(
                    '<i class="fas fa-exclamation-circle fa-3x text-warning mb-3"></i><h4>Please select a bank account first.</h4>'
                ))
            });

            // function renderTransactions(e) {
            //     const t = $("#transactionTableBody");
            //     if (t.empty(), !e) return;
            //     $("#selectedAccountName").text(e.name);
            //     let o = e.openingBalance;
            //     if (t.append(
            //             `<tr style="background-color: #f0f8ff;">\n
        //                 <td></td>\n
        //                 <td class="font-weight-bold">Opening Balance</td>\n
        //                 <td></td> <td></td>\n
        //                 <td class="text-right font-weight-bold">${formatCurrency(o)}</td>\n
        //                 <td></td>\n
        //             </tr>`
            //         ), e.transactions && e.transactions.length > 0) e.transactions.forEach(e => {
            //         o += e.credit - e.debit;
            //         let n = e.debit > 0 ? `<span class="text-debit">${formatCurrency(e.debit)}</span>` :
            //             '<span class="text-muted">-</span>',
            //             a = e.credit > 0 ? `<span class="text-credit">${formatCurrency(e.credit)}</span>` :
            //             '<span class="text-muted">-</span>';
            //         t.append(
            //             `<tr>\n
        //                 <td>${e.date}</td>\n
        //                 <td>${e.particulars}</td>\n
        //                 <td class="text-right">${n}</td>\n
        //                 <td class="text-right">${a}</td>\n
        //                 <td class="text-right">${formatCurrency(o)}</td>\n
        //                 <td class="text-center d-flex">\n
        //                     <button class="btn btn-sm btn-outline-info edit-btn mr-2" data-id="${e.id}" title="Edit"><i class="fas fa-pencil-alt"></i></button>\n
        //                     <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${e.id}" title="Delete"><i class="fas fa-trash-alt"></i></button>\n
        //                 </td>\n
        //             </tr>`
            //         )
            //     });
            //     else t.append(
            //         '<tr class="message-row"><td colspan="6" class="text-center p-4"><i class="fas fa-info-circle fa-2x text-info"></i><h5 class="mt-2 mb-0">No transactions found for the selected period.</h5></td></tr>'
            //     );
            //     $("#closingBalance").text(formatCurrency(o))
            // }
            function renderTransactions(e) {
                const t = $("#transactionTableBody");
                t.empty();

                if (!e) return;

                $("#selectedAccountName").text(e.name);

                let balance = Number(e.openingBalance);

                // Opening balance row
                t.append(`
        <tr style="background-color:#f0f8ff;">
            <td></td>
            <td class="font-weight-bold">Opening Balance</td>
            <td></td>
            <td></td>
            <td class="text-right font-weight-bold">${formatCurrency(balance)}</td>
            <td></td>
        </tr>
    `);

                // If transactions exist
                if (e.transactions && e.transactions.length > 0) {
                    e.transactions.forEach(trx => {

                        // Update running balance
                        if (trx.type === 'Cr') {
                            balance += Number(trx.amount);
                        } else if (trx.type === 'Dr') {
                            balance -= Number(trx.amount);
                        }

                        // Debit / Credit Columns
                        let debit = trx.type === 'Dr' ?
                            `<span class="text-debit">${formatCurrency(trx.amount)}</span>` : '-';
                        let credit = trx.type === 'Cr' ?
                            `<span class="text-credit">${formatCurrency(trx.amount)}</span>` : '-';

                        t.append(`
                <tr>
                    <td>${trx.date}</td>
                    <td>${trx.particulars}</td>
                    <td class="text-right">${debit}</td>
                    <td class="text-right">${credit}</td>
                    <td class="text-right">${formatCurrency(balance)}</td>
                    <td class="text-center d-flex">
                        <button class="btn btn-sm btn-outline-info edit-btn mr-2" data-id="${trx.id}" title="Edit">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${trx.id}" title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            `);
                    });
                } else {
                    // No transactions
                    t.append(`
            <tr class="message-row">
                <td colspan="6" class="text-center p-4">
                    <i class="fas fa-info-circle fa-2x text-info"></i>
                    <h5 class="mt-2 mb-0">No transactions found for the selected period.</h5>
                </td>
            </tr>
        `);
                }

                // Final balance
                $("#closingBalance").text(formatCurrency(balance));
            }

            function displayError(e) {
                $("#transactionDisplay").hide(), $("#messageArea").show().html(
                    `<i class="fas fa-times-circle fa-3x text-danger mb-3"></i><h4>Failed to load data.</h4><p class="text-muted">${e}</p>`
                )
            }

            function formatCurrency(value) {
                value = Number(value);

                if (isNaN(value)) return "0.00";

                return value.toLocaleString("en-IN", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }


            // --- EDIT BUTTON LISTENER (No changes) ---
            $('#transactionTableBody').on('click', '.edit-btn', function() {
                const transactionId = $(this).data('id');
                let url = '{{ route('finance.transaction.edit', ':id') }}';
                window.location.href = url.replace(':id', transactionId);
            });

            // --- <<< STEP 2: UPDATE THE DELETE BUTTON LISTENER >>> ---
            $('#transactionTableBody').on('click', '.delete-btn', function() {
                const transactionId = $(this).data('id');
                const row = $(this).closest('tr');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {

                        let deleteUrl = '{{ route('finance.transaction.destroy', ':id') }}'.replace(
                            ':id', transactionId);

                        $.ajax({
                            url: deleteUrl,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function(response) {
                                Swal.fire('Deleted!', response.message, 'success');

                                // Remove row with animation
                                row.fadeOut(300, function() {
                                    $(this).remove();
                                });

                                // Refresh running balance
                                $('#filterBtn').click();
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error!',
                                    xhr.responseJSON?.message ??
                                    'Something went wrong.',
                                    'error'
                                );
                            }
                        });

                    }
                });
            });
        });
    </script>
@endpush
