@php
    // $account = (object) [
    //     'id' => 1,
    //     'bank_name' => 'State Bank of India',
    //     'account_holder_name' => 'Ravi Kumar',
    //     'account_number' => '12345678901',
    //     'ifsc_code' => 'SBIN0001234',
    //     'branch_name' => 'Main Branch, Neemuch',
    //     'account_type' => 'Savings',
    //     'currency' => 'INR',
    //     'closing_balance' => 50000.75,
    //     'opening_date' => '2023-01-15',
    //     'nominee_name' => 'Priya Kumar',
    //     'contact_phone' => '9876543210',
    // ];
@endphp

@extends('layout.wrapper')

@section('title', 'Edit Bank Account')
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow-sm">
                    <form action="{{ route('finance.bank.update', $account->id) }}" method="POST" id="editAccountForm">
                        @csrf
                        @method('PATCH') {{-- Or PUT, essential for update operations --}}
                        <div class="card-body">
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <h5 class="mb-3 text-info">Account Details</h5>
                                    <div class="form-group">
                                        <label for="account_holder_name">Account Holder Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @error('account_holder_name') is-invalid @enderror"
                                            id="account_holder_name" name="account_holder_name"
                                            value="{{ old('account_holder_name', $account->account_holder_name) }}"
                                            required>
                                        @error('account_holder_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="bank_name">Bank Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('bank_name') is-invalid @enderror"
                                            id="bank_name" name="bank_name"
                                            value="{{ old('bank_name', $account->bank_name) }}" required>
                                        @error('bank_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="account_number">Account Number <span
                                                class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @error('account_number') is-invalid @enderror"
                                            id="account_number" name="account_number"
                                            value="{{ old('account_number', $account->account_number) }}" required>
                                        @error('account_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="ifsc_code">IFSC / SWIFT Code <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('ifsc_code') is-invalid @enderror"
                                            id="ifsc_code" name="ifsc_code"
                                            value="{{ old('ifsc_code', $account->ifsc_code) }}" required>
                                        @error('ifsc_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="branch_name">Branch Name <span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control @error('branch_name') is-invalid @enderror" id="branch_name"
                                            name="branch_name" value="{{ old('branch_name', $account->branch_name) }}"
                                            required>
                                        @error('branch_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <h5 class="mb-3 text-info">Financials & Other Info</h5>
                                    <div class="form-group">
                                        <label for="account_type">Account Type <span class="text-danger">*</span></label>
                                        <select class="form-control @error('account_type') is-invalid @enderror"
                                            id="account_type" name="account_type" required>
                                            <option value="Savings"
                                                {{ old('account_type', $account->account_type) == 'Savings' ? 'selected' : '' }}>
                                                Savings Account</option>
                                            <option value="Current"
                                                {{ old('account_type', $account->account_type) == 'Current' ? 'selected' : '' }}>
                                                Current Account</option>
                                            <option value="Salary"
                                                {{ old('account_type', $account->account_type) == 'Salary' ? 'selected' : '' }}>
                                                Salary Account</option>
                                            <option value="Fixed Deposit"
                                                {{ old('account_type', $account->account_type) == 'Fixed Deposit' ? 'selected' : '' }}>
                                                Fixed Deposit</option>
                                            <option value="Loan"
                                                {{ old('account_type', $account->account_type) == 'Loan' ? 'selected' : '' }}>
                                                Loan Account</option>
                                        </select>
                                        @error('account_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="currency">Currency <span class="text-danger">*</span></label>
                                                <select class="form-control @error('currency') is-invalid @enderror"
                                                    id="currency" name="currency" required>
                                                    <option value="INR"
                                                        {{ old('currency', $account->currency) == 'INR' ? 'selected' : '' }}>
                                                        Indian Rupee (INR)</option>
                                                    <option value="USD"
                                                        {{ old('currency', $account->currency) == 'USD' ? 'selected' : '' }}>
                                                        US Dollar (USD)</option>
                                                    <option value="EUR"
                                                        {{ old('currency', $account->currency) == 'EUR' ? 'selected' : '' }}>
                                                        Euro (EUR)</option>
                                                    <option value="GBP"
                                                        {{ old('currency', $account->currency) == 'GBP' ? 'selected' : '' }}>
                                                        British Pound (GBP)</option>
                                                </select>
                                                @error('currency')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="closing_balance">Current Balance <span
                                                        class="text-danger">*</span></label>
                                                <input type="number"
                                                    class="form-control @error('closing_balance') is-invalid @enderror"
                                                    id="closing_balance" name="closing_balance"
                                                    value="{{ old('closing_balance', $account->closing_balance) }}"
                                                    step="0.01" required>
                                                @error('closing_balance')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="opening_date">Opening Date <span class="text-danger">*</span></label>
                                        <input type="date"
                                            class="form-control @error('opening_date') is-invalid @enderror"
                                            id="opening_date" name="opening_date"
                                            value="{{ old('opening_date', $account->opening_date) }}" required>
                                        @error('opening_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="nominee_name">Nominee Name</label>
                                        <input type="text"
                                            class="form-control @error('nominee_name') is-invalid @enderror"
                                            id="nominee_name" name="nominee_name"
                                            value="{{ old('nominee_name', $account->nominee_name) }}">
                                        @error('nominee_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="contact_phone">Contact Phone</label>
                                        <input type="tel"
                                            class="form-control @error('contact_phone') is-invalid @enderror"
                                            id="contact_phone" name="contact_phone"
                                            value="{{ old('contact_phone', $account->contact_phone) }}">
                                        @error('contact_phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <a href="{{ route('finance.bank.index') }}" class="btn btn-secondary"><i
                                    class="fas fa-times mr-1"></i>Cancel</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i>Update
                                Account</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    {{-- Styles are the same as the create form --}}
    <style>
        body {
            background-color: #f4f7f6;
        }

        .card {
            border: none;
        }

        .card-header-custom {
            background-color: #343a40;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        label {
            font-weight: 600;
            color: #555;
        }

        .is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            display: block;
        }
    </style>
@endpush
@push('scripts')
    <script>
        $(document).ready(function() {
            $('<h3 class="h3 header-heading"> Edit Accounts </h3>')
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
