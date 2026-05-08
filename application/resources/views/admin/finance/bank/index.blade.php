@php
    // $accounts = collect([
    //     (object) [
    //         'id' => 1,
    //         'bank_name' => 'State Bank of India',
    //         'holder_name' => 'Ravi Kumar',
    //         'account_number' => 'XXXXXX1234',
    //         'is_active' => true,
    //     ],
    //     (object) [
    //         'id' => 2,
    //         'bank_name' => 'HDFC Bank',
    //         'holder_name' => 'Priya Sharma',
    //         'account_number' => 'XXXXXX5678',
    //         'is_active' => false,
    //     ],
    //     (object) [
    //         'id' => 3,
    //         'bank_name' => 'ICICI Bank',
    //         'holder_name' => 'Amit Singh',
    //         'account_number' => 'XXXXXX9012',
    //         'is_active' => true,
    //     ],
    // ]);
@endphp

@extends('layout.wrapper')

@section('title', 'Bank Account Management')

@section('content')
    <div class="container-fluid">
        @can('permission', '105.5.2.1')
            <div class="d-flex justify-content-end align-items-center mb-4">
                <a href="{{ route('finance.bank.create') }}" class="btn btn-primary btn-lg" id="addAccountBtn">
                    <i class="fas fa-plus mr-1"></i> Add Account
                </a>
            </div>
        @endcan
        @if (session('success'))
            <div id="success-message mt-5" class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif


        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 5%;">S.No.</th>
                                <th>Bank Name</th>
                                <th>Holder Name</th>
                                <th>Account Number</th>
                                <th class="text-center" style="width: 10%;">Status</th>
                                <th class="text-center" style="width: 10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($accounts as $account)
                                <tr id="account-row-{{ $account->id }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $account->bank_name }}</td>
                                    <td>{{ $account->account_holder_name }}</td>
                                    <td>{{ $account->account_number }}</td>
                                    <td class="text-center">
                                        @can('permission', '105.5.2.3')
                                            <label class="toggle-switch">
                                                <input type="checkbox" class="status-toggle" data-id="{{ $account->id }}"
                                                    {{ $account->is_active ? 'checked' : '' }}>
                                                <span class="slider"></span>
                                            </label>
                                        @endcan
                                    </td>
                                    <td class="text-center">
                                        @can('permission', '105.5.2.2')
                                            <a href="{{ route('finance.bank.edit', $account->id) }}"
                                                class="btn btn-sm btn-outline-info action-btn edit-btn" title="Edit">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No bank accounts found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* Custom Toggle Switch CSS */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #561c24;
            /* Success color */
        }

        input:checked+.slider:before {
            transform: translateX(26px);
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            $('<h3 class="h3 header-heading"> Bank Accounts </h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');
            // Setup CSRF Token for all AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Event listener for the toggle switch
            $('.status-toggle').on('change', function() {
                let checkbox = $(this);
                let accountId = checkbox.data('id');
                let newStatus = checkbox.is(':checked');

                let url = "{{ route('finance.bank.toggle', ['bank_account' => ':id']) }}";
                url = url.replace(':id', accountId);

                $.ajax({
                    url: url,
                    type: 'PATCH',
                    data: {
                        is_active: newStatus
                    },
                    success: function(response) {
                        console.log('Status updated successfully!');
                        let row = $('#account-row-' + accountId);
                        row.css('background-color', '#d4edda').animate({
                            backgroundColor: '#fff'
                        }, 1500);
                    },
                    error: function(xhr) {
                        console.error('Failed to update status.');
                        checkbox.prop('checked', !newStatus);
                        alert('An error occurred. Please try again.');
                    }
                });
            });
        });
    </script>
@endpush
