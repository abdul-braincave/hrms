@extends('layout.wrapper')
@section('title', 'Edit Petty Cash Transaction')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('finance.petty-cash.update', $transaction['id']) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Transaction Type --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold">Transaction Type</label><i class="hrsale-asterisk">*</i>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="transaction_type" id="type_dr"
                                    value="dr"
                                    {{ $transaction['transaction_type'] == 'dr' || $transaction['transaction_type'] == 'disbursement' ? 'checked' : '' }}>
                                <label class="form-check-label" for="type_dr">
                                    <i class="bi bi-box-arrow-up-right"></i> Disbursement (Expense)
                                </label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="transaction_type" id="type_cr"
                                    value="cr"
                                    {{ $transaction['transaction_type'] == 'cr' || $transaction['transaction_type'] == 'replenishment' ? 'checked' : '' }}>
                                <label class="form-check-label" for="type_cr">
                                    <i class="bi bi-box-arrow-in-down-left"></i> Replenishment (Top-up)
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Row 1 --}}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date" class="form-label">Date</label><i class="hrsale-asterisk">*</i>
                                <input type="date" class="form-control" id="date" name="date"
                                    value="{{ $transaction['date']->format('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3 form-group">
                                <label for="category" class="form-label">Category</label><br>
                                <select class="form-select p-1 select2" name="category">
                                    <option value="" disabled>-- options --</option>

                                    @foreach ($category as $catName => $catId)
                                        <option value="{{ $catName }}"
                                            {{ $transaction['category'] == $catName ? 'selected' : '' }}>
                                            {{ $catName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3 form-group">
                                <label for="mode" class="form-label">Pay Mode</label><br>
                                <select class="form-select p-1 select2" id="mode" name="mode">
                                    <option value="" disabled>-- options --</option>

                                    @foreach ($pay_mode as $payId => $method_name)
                                        <option value="{{ $method_name }}"
                                            {{ $transaction['mode'] == $method_name ? 'selected' : '' }}>
                                            {{ $method_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Row 2 --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 form-group">
                                <label for="site" class="form-label">Site</label>
                                <select class="form-select p-1 select2" id="site" name="site">
                                    <option value="" disabled>-- options --</option>

                                    @foreach ($site as $siteName => $siteId)
                                        <option value="{{ $siteName }}"
                                            {{ $transaction['site'] == $siteName ? 'selected' : '' }}>
                                            {{ $siteName }}
                                        </option>
                                    @endforeach
                                </select>
                                {{-- <input type="text" name="site" id="site" class="form-control"
                                    value="{{ $transaction['site'] }}" placeholder="Enter Site Name"> --}}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3 form-group">
                                <label for="ac_type" class="form-label">Account Type</label>
                                <select class="form-select p-1 select2" id="ac_type" name="ac_type">
                                    <option value="" disabled>-- options --</option>

                                    @foreach ($account as $accountName => $accountId)
                                        <option value="{{ $accountName }}"
                                            {{ $transaction['ac_type'] == $accountName ? 'selected' : '' }}>
                                            {{ $accountName }}
                                        </option>
                                    @endforeach
                                </select>
                                {{--
                                <input type="text" name="ac_type" id="ac_type" class="form-control"
                                    value="{{ $transaction['ac_type'] }}" placeholder="Enter Account Type"> --}}

                            </div>
                        </div>
                    </div>

                    {{-- Row 3 --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="amount" class="form-label">Amount (₹)</label><i class="hrsale-asterisk">*</i>
                                <input type="number" step="0.01" class="form-control" id="amount" name="amount"
                                    value="{{ $transaction['amount'] }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="related_bill" class="form-label"> Related Bill </label>
                                <input type="file" class="form-control" id="related_bill" name="related_bill"
                                    accept="image/*, application/pdf, .pdf">
                                <small>Current file:<a href="{{ asset('storage/' . $transaction['related_bill']) }}"
                                        target="_blank"> {{ $transaction['related_bill'] }}</a></small>
                            </div>
                        </div>
                    </div>

                    {{-- Row 4 --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3">{{ $transaction['description'] }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="remark" class="form-label">Remark</label>
                                <textarea class="form-control" id="remark" name="remark" rows="3">{{ $transaction['remark'] }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('finance.petty-cash.index') }}"
                            class="btn btn-outline-secondary mr-2">Cancel</a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Transaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('<h3 class="h3 header-heading">Petty Cash</h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');
        });
    </script>
@endpush

@push('styles')
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }

        #category {
            border: none;
            border-bottom: 0.5px solid black;
        }

        .select2 {
            width: 100% !important;
        }
    </style>
@endpush
