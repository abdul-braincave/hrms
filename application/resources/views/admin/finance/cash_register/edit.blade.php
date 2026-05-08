@extends('layout.wrapper')

@section('title', 'Edit Transaction')

@section('content')
    <div class="container-fluid">
        {{-- The form now points to the update route and uses the PUT method --}}
        <form action="{{ route('finance.transaction.update', $transaction->id) }}" method="POST" id="transactionForm">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="transaction_date" class="font-weight-bold">Transaction Date</label>
                                <input type="date" id="transaction_date" name="transaction_date" class="form-control"
                                    value="{{ $transaction->transaction_date }}" required>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="narration" class="font-weight-bold">Narration / Description</label>
                                <input type="text" id="narration" name="narration" class="form-control"
                                    value="{{ $transaction->narration }}"
                                    placeholder="Enter a brief description of the transaction" required>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Dynamic Transaction Rows --}}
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
                                {{-- Use a Blade loop to render existing transaction details --}}
                                @foreach ($details as $detail)
                                    <tr class="transaction-row">
                                        <td>
                                            <select class="form-control transaction-type" name="details[][type]" required>
                                                <option value="Dr" {{ $detail->type == 'Dr' ? 'selected' : '' }}>Dr
                                                    (Debit)</option>
                                                <option value="Cr" {{ $detail->type == 'Cr' ? 'selected' : '' }}>Cr
                                                    (Credit)</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select class="form-control particulars-account" name="details[][account_id]"
                                                required>
                                                <option value="">-- Select Account --</option>
                                                @foreach ($ledgers as $ledger)
                                                    <option value="{{ $ledger->id }}"
                                                        {{ $detail->account_id == $ledger->id ? 'selected' : '' }}>
                                                        {{ $ledger->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control transaction-amount text-right"
                                                name="details[][amount]" value="{{ $detail->amount }}" placeholder="0.00"
                                                min="0.01" step="0.01" required>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-danger btn-sm remove-row-btn"><i
                                                    class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <button type="button" class="btn btn-outline-primary" id="addRowBtn">
                        <i class="fas fa-plus"></i> Add Row
                    </button>

                    {{-- Totals and Validation --}}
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
                    <a href="{{ route('finance.cash-register.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-info" id="saveBtn">
                        <i class="fas fa-save"></i> Update voucher
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    {{-- Styles are identical to the create page --}}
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
    {{-- The script is nearly identical, only the initialization is different --}}
    <script>
        $(document).ready(function() {
            $('<h3 class="h3 header-heading">Edit Voucher</h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');
            // This is passed from the controller
            const ledgersData = @json($ledgers);
            const ledgers = {};
            // Re-structure for easier lookup
            ledgersData.forEach(led => {
                ledgers[led.id] = led.name;
            });


            /**
             * Generates the HTML for a new transaction row.
             */
            function createRowHtml() {
                let options = `<option value="">-- Select Account --</option>`;
                for (const [id, name] of Object.entries(ledgers)) {
                    options += `<option value="${id}">${name}</option>`;
                }

                return `
                    <tr class="transaction-row">
                        <td><select class="form-control transaction-type" name="details[][type]" required><option value="Dr">Dr (Debit)</option><option value="Cr">Cr (Credit)</option></select></td>
                        <td><select class="form-control particulars-account" name="details[][account_id]" required>${options}</select></td>
                        <td><input type="number" class="form-control transaction-amount text-right" name="details[][amount]" placeholder="0.00" min="0.01" step="0.01" required></td>
                        <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row-btn"><i class="fas fa-trash"></i></button></td>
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

                if (difference === 0 && totalDebit > 0) {
                    $('#difference').removeClass('mismatch').addClass('match');
                    $('#saveBtn').prop('disabled', false);
                } else {
                    $('#difference').removeClass('match').addClass('mismatch');
                    $('#saveBtn').prop('disabled', true);
                }
            }

            // --- EVENT LISTENERS ---
            $('#addRowBtn').on('click', addRow);

            $('#transaction-body').on('click', '.remove-row-btn', function() {
                // Keep at least two rows
                if ($('.transaction-row').length > 2) {
                    $(this).closest('tr').remove();
                    calculateTotals();
                } else {
                    alert('A transaction must have at least one debit and one credit.');
                }
            });

            $('#transaction-body').on('input', '.transaction-amount, .transaction-type', calculateTotals);

            // --- INITIALIZATION ---
            // Calculate totals for the pre-filled data on page load
            calculateTotals();
        });
    </script>
@endpush
