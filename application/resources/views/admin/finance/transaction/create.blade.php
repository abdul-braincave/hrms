{{-- @extends('layout.wrapper')

@section('title', 'Create Transaction')

@section('content')
    <div class="container-fluid">
        <form action="{{ route('finance.transaction.store') }}" method="POST" id="transactionForm">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="transaction_date" class="font-weight-bold">Transaction Date</label>
                                <input type="date" id="transaction_date" name="transaction_date" class="form-control"
                                    value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="narration" class="font-weight-bold">Narration / Description</label>
                                <input type="text" id="narration" name="narration" class="form-control"
                                    placeholder="Enter a brief description of the transaction" required>
                            </div>
                        </div>
                    </div>

                    <hr>


                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 15%;">By / To</th>
                                    <th>Particulars</th>
                                    <th style="width: 20%;">Amount</th>
                                    <th style="width: 5%;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="transaction-body">

                            </tbody>
                        </table>
                    </div>

                    <button type="button" class="btn btn-outline-primary" id="addRowBtn">
                        <i class="fas fa-plus"></i> Add Row
                    </button>

                    <div class="row mt-4 justify-content-end">
                        <div class="col-md-4">
                            <div class="totals-display">
                                <div class="d-flex justify-content-between">
                                    <strong>Total Debit:</strong>
                                    <span id="totalDebit">0.00</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <strong>Total Credit:</strong>
                                    <span id="totalCredit">0.00</span>
                                </div>
                                <hr class="my-1">
                                <div id="difference" class="d-flex justify-content-between font-weight-bold">
                                    <span>Difference:</span>
                                    <span id="totalDifference">0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer text-right">
                    <a href="{{ route('finance.transaction.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-info" id="saveBtn" disabled>
                        <i class="fas fa-save"></i> Save Transaction
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .totals-display {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 0.5rem;
            border: 1px solid #dee2e6;
        }

        #difference.mismatch {
            color: #dc3545;
        }

        #difference.match {
            color: #28a745;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            $('<h3 class="h3 header-heading">Add Transaction</h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');
            // --- BANK ACCOUNTS (from Controller) ---
            // We pass this as a JSON string to make it accessible to JS
            const bankAccounts = @json($accounts->pluck('bank_name', 'id'));

            /**
             * Generates the HTML for a new transaction row.
             */
            function createRowHtml() {
                let options = `<option value="">-- Select Account --</option>`;
                // Create options from the bankAccounts object
                for (const [id, name] of Object.entries(bankAccounts)) {
                    options += `<option value="${id}">${name}</option>`;
                }

                return `
                    <tr class="transaction-row">
                        <td>
                            <select class="form-control transaction-type" name="details[][type]" required>
                                <option value="Dr">Dr (Debit)</option>
                                <option value="Cr">Cr (Credit)</option>
                            </select>
                        </td>
                        <td>
                            <select class="form-control particulars-account" name="details[][account_id]" required>
                                ${options}
                            </select>
                        </td>
                        <td>
                            <input type="number" class="form-control transaction-amount text-right" name="details[][amount]" placeholder="0.00" min="0.01" step="0.01" required>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm remove-row-btn"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                `;
            }

            /**
             * Adds a new row to the table.
             */
            function addRow() {
                $('#transaction-body').append(createRowHtml());
            }

            /**
             * Calculates and updates the debit/credit totals and validates the form.
             */
            function calculateTotals() {
                let totalDebit = 0;
                let totalCredit = 0;

                $('.transaction-row').each(function() {
                    const row = $(this);
                    const type = row.find('.transaction-type').val();
                    const amount = parseFloat(row.find('.transaction-amount').val()) || 0;

                    if (type === 'Dr') {
                        totalDebit += amount;
                    } else if (type === 'Cr') {
                        totalCredit += amount;
                    }
                });

                const formatter = new Intl.NumberFormat('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                $('#totalDebit').text(formatter.format(totalDebit));
                $('#totalCredit').text(formatter.format(totalCredit));

                const difference = totalDebit - totalCredit;
                $('#totalDifference').text(formatter.format(Math.abs(difference)));

                // Validate and enable/disable the save button
                if (difference === 0 && totalDebit > 0) {
                    $('#difference').removeClass('mismatch').addClass('match');
                    $('#saveBtn').prop('disabled', false);
                } else {
                    $('#difference').removeClass('match').addClass('mismatch');
                    $('#saveBtn').prop('disabled', true);
                }
            }

            // --- EVENT LISTENERS ---

            // Add a new row when the button is clicked
            $('#addRowBtn').on('click', addRow);

            // Use event delegation for dynamically added rows
            $('#transaction-body').on('click', '.remove-row-btn', function() {
                // Prevent removing the last two rows to maintain voucher structure
                if ($('.transaction-row').length > 2) {
                    $(this).closest('tr').remove();
                    calculateTotals();
                } else {
                    // Optionally, show an alert if you want
                    alert('A transaction must have at least one debit and one credit.');
                }
            });

            // Recalculate totals whenever an amount or type changes
            $('#transaction-body').on('input', '.transaction-amount, .transaction-type', calculateTotals);

            // --- INITIALIZATION ---
            // Add the first two default rows for a standard transaction
            addRow();
            addRow();
            // Set the second row to 'Cr' by default for a typical entry
            $('.transaction-row').last().find('.transaction-type').val('Cr');

            calculateTotals(); // Initial calculation
        });
    </script>
@endpush --}}
@extends('layout.wrapper')

@section('title', 'Create Transaction')

@section('content')
    <div class="container-fluid">
        <form action="{{ route('finance.transaction.store') }}" method="POST" id="transactionForm">
            @csrf

            <div class="card">
                <div class="card-body">

                    {{-- TOP SECTION --}}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="transaction_date" class="font-weight-bold">Transaction Date</label>
                                <input type="date" id="transaction_date" name="transaction_date" class="form-control"
                                    value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="description" class="font-weight-bold">Narration / Description</label>
                                {{-- IMPORTANT: must be "description" not "narration" --}}
                                <input type="text" id="description" name="description" class="form-control"
                                    placeholder="Enter a brief description of the transaction" required>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- DYNAMIC TABLE --}}
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 15%;">By / To</th>
                                    <th>Account</th>
                                    <th style="width: 20%;">Amount</th>
                                    <th style="width: 5%;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="transaction-body">
                                {{-- Rows injected by JS --}}
                            </tbody>
                        </table>
                    </div>

                    <button type="button" class="btn btn-outline-primary" id="addRowBtn">
                        <i class="fas fa-plus"></i> Add Row
                    </button>

                    {{-- TOTALS --}}
                    <div class="row mt-4 justify-content-end">
                        <div class="col-md-4">
                            <div class="totals-display">
                                <div class="d-flex justify-content-between">
                                    <strong>Total Debit:</strong>
                                    <span id="totalDebit">0.00</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <strong>Total Credit:</strong>
                                    <span id="totalCredit">0.00</span>
                                </div>
                                <hr class="my-1">
                                <div id="difference" class="d-flex justify-content-between font-weight-bold mismatch">
                                    <span>Difference:</span>
                                    <span id="totalDifference">0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- FOOTER BUTTONS --}}
                <div class="card-footer text-right">
                    <a href="{{ route('finance.transaction.index') }}" class="btn btn-secondary">Cancel</a>

                    {{-- Save button MUST be inside the form --}}
                    <button type="submit" class="btn btn-info" id="saveBtn" disabled>
                        <i class="fas fa-save"></i> Save Transaction
                    </button>
                </div>
            </div>

        </form>
    </div>
@endsection

@push('styles')
    <style>
        .totals-display {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 0.5rem;
            border: 1px solid #dee2e6;
        }

        #difference.mismatch {
            color: #dc3545;
        }

        #difference.match {
            color: #28a745;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {

            $('<h3 class="h3 header-heading">Add Transaction</h3>').css({
                'white-space': 'nowrap',
                'overflow': 'hidden',
                'text-overflow': 'ellipsis',
                'max-width': '100%'
            }).insertBefore('#header_action');

            const bankAccounts = @json($accounts->pluck('bank_name', 'id'));

            function createRowHtml() {
                let options = `<option value="">-- Select Account --</option>`;
                for (const [id, name] of Object.entries(bankAccounts)) {
                    options += `<option value="${id}">${name}</option>`;
                }

                return `
            <tr class="transaction-row">
                <td>
                    <select class="form-control transaction-type" name="details[][type]" required>
                        <option value="Dr">Dr (Debit)</option>
                        <option value="Cr">Cr (Credit)</option>
                    </select>
                </td>
                <td>
                    <select class="form-control particulars-account" name="details[][account_id]" required>
                        ${options}
                    </select>
                </td>
                <td>
                    <input type="number" class="form-control transaction-amount text-right"
                           name="details[][amount]" placeholder="0.00"
                           min="0.01" step="0.01" required>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm remove-row-btn">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
            }

            function addRow() {
                $('#transaction-body').append(createRowHtml());
            }

            function calculateTotals() {
                let totalDebit = 0;
                let totalCredit = 0;

                $('.transaction-row').each(function() {
                    const row = $(this);
                    const type = row.find('.transaction-type').val();
                    const amount = parseFloat(row.find('.transaction-amount').val()) || 0;

                    if (type === 'Dr') totalDebit += amount;
                    else totalCredit += amount;
                });

                const fmt = new Intl.NumberFormat('en-IN', {
                    minimumFractionDigits: 2
                });
                $('#totalDebit').text(fmt.format(totalDebit));
                $('#totalCredit').text(fmt.format(totalCredit));

                const diff = totalDebit - totalCredit;
                $('#totalDifference').text(fmt.format(Math.abs(diff)));

                // if (diff === 0 && totalDebit > 0) {
                //     $('#difference').removeClass('mismatch').addClass('match');
                //     $('#saveBtn').prop('disabled', false);
                // } else {
                //     $('#difference').removeClass('match').addClass('mismatch');
                //     $('#saveBtn').prop('disabled', true);
                // }
            }

            // EVENTS
            $('#addRowBtn').on('click', addRow);

            $('#transaction-body').on('click', '.remove-row-btn', function() {
                if ($('.transaction-row').length > 2) {
                    $(this).closest('tr').remove();
                    calculateTotals();
                } else {
                    alert('A transaction must have at least one debit and one credit.');
                }
            });

            $('#transaction-body').on('input change', '.transaction-amount, .transaction-type', calculateTotals);

            // INITIAL ROWS
            addRow();
            addRow();
            $('.transaction-row').last().find('.transaction-type').val('Cr');

            calculateTotals();
            console.log("Button enable triggered");
            $('#saveBtn').prop('disabled', false);
        });
    </script>
@endpush
