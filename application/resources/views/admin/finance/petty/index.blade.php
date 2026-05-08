@extends('layout.wrapper')

@section('title', 'Petty Cash Management')

@section('content')



    {{-- Import Summary --}}
    {{-- @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }} <br>
            Inserted: {{ session('inserted') }} <br>



            Skipped: {{ session('skipped') }}
        </div>
    @endif --}}
    {{--
    @if (session('failed_rows'))
        <div class="alert alert-danger">
            <strong>Failed Rows:</strong>
            <ul>
                @foreach (session('failed_rows') as $fail)
                    <li>
                        Row {{ $fail['row'] }} :
                        {{ implode(', ', $fail['errors']) }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif --}}




    {{-- Import Errors
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Import Failed:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif --}}
    <!-- Summary Cards -->
    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="fs-2 text-danger me-3">
                        {{-- <i class="bi bi-cash-coin"></i> --}}
                    </div>
                    <div>
                        <h5 class="mb-0">Opening Balance</h5>
                        <p class="fs-4 fw-bold mb-0" id="opening-balance">
                            ₹0.00
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="fs-2 text-success me-3">
                        {{-- <i class="bi bi-cash-stack"></i> --}}
                    </div>
                    <div>
                        <h5 class="mb-0">Current Balance</h5>
                        <p class="fs-4 fw-bold mb-0">₹{{ number_format($currentBalance, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Success Message --}}
    @if (session('success'))
        <div id="success-message mt-5" class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if ($pendingTransactions->count() > 0)
        <div class="row mt-4">
            <div class="col-12">

                <div class="card border-warning shadow-sm">
                    <div class="card-header bg-warning text-dark fw-bold d-flex justify-content-between align-items-center">
                        <span>
                            <i class="fa-solid fa-clock me-2"></i>
                            Pending Petty Cash Approvals
                        </span>
                        <span class="badge " style="color: white;font-size:16px">
                            {{ $pendingTransactions->count() }} Pending
                        </span>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>S.No</th>
                                        <th>Date</th>
                                        <th>Category</th>
                                        <th>Site</th>
                                        <th>Account Type</th>
                                        <th>Mode</th>
                                        <th>Description</th>
                                        <th class="text-end text-danger">Debit</th>
                                        <th class="text-end text-success">Credit</th>
                                        <th>Remark</th>
                                        <th>Added By</th>
                                        <th class="text-center">Approval</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp

                                    @foreach ($pendingTransactions as $transaction)
                                        @php
                                            $isCredit = $transaction->transaction_type === 'cr';
                                            $debit = $isCredit ? '' : number_format($transaction->amount, 2);
                                            $credit = $isCredit ? number_format($transaction->amount, 2) : '';
                                        @endphp
                                        @php
                                            // Find the corresponding edited transaction using petty_id
                                            $editTransaction = $editpendingTransactions->firstWhere(
                                                'petty_id',
                                                $transaction->id,
                                            );
                                            if ($editTransaction) {
                                                $pisCredit = $editTransaction->transaction_type === 'cr';
                                                $pdebit = $pisCredit ? '' : number_format($editTransaction->amount, 2);
                                                $pcredit = $pisCredit ? number_format($editTransaction->amount, 2) : '';
                                            }
                                        @endphp
                                        <tr>
                                            <td>{{ $i++ }}</td>

                                            <td>{{ $transaction->date->format('d/m/Y') }}
                                                @if ($transaction->edited == 'yes' && $editTransaction)
                                                    <!-- Check if editTransaction is not null -->
                                                    <br>
                                                    <span style="font-size: 0.8em; color: gray;">
                                                        Previous:
                                                        {{ \Carbon\Carbon::parse($editTransaction->date)->format('d/m/Y') }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td>{{ $transaction->category }}
                                                @if ($transaction->edited == 'yes' && $editTransaction)
                                                    <!-- Check if editTransaction is not null -->
                                                    <br>
                                                    <span style="font-size: 0.8em; color: gray;">
                                                        Previous:
                                                        {{ $editTransaction->category }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td>{{ $transaction->site ?? '-' }}
                                                @if ($transaction->edited == 'yes' && $editTransaction)
                                                    <!-- Check if editTransaction is not null -->
                                                    <br>
                                                    <span style="font-size: 0.8em; color: gray;">
                                                        Previous:
                                                        {{ $editTransaction->site ?? '-' }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td>{{ $transaction->ac_type ?? '-' }}
                                                @if ($transaction->edited == 'yes' && $editTransaction)
                                                    <!-- Check if editTransaction is not null -->
                                                    <br>
                                                    <span style="font-size: 0.8em; color: gray;">
                                                        Previous:
                                                        {{ $editTransaction->ac_type ?? '-' }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td>{{ $transaction->mode ?? '-' }}
                                                @if ($transaction->edited == 'yes' && $editTransaction)
                                                    <!-- Check if editTransaction is not null -->
                                                    <br>
                                                    <span style="font-size: 0.8em; color: gray;">
                                                        Previous:
                                                        {{ $editTransaction->mode }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td>{{ $transaction->description }}
                                                @if ($transaction->edited == 'yes' && $editTransaction && $editTransaction->description !== null)
                                                    <!-- Check if editTransaction is not null -->
                                                    <br>
                                                    <span style="font-size: 0.8em; color: gray;">
                                                        Previous:
                                                        {{ $editTransaction->description }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-end text-danger fw-bold">{{ $debit }}
                                                @if ($transaction->edited == 'yes' && $editTransaction && $editTransaction->transaction_type === 'dr')
                                                    <!-- Check if editTransaction is not null -->
                                                    <br>
                                                    <span style="font-size: 0.8em; color: gray;">
                                                        Previous:
                                                        {{ $pdebit }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-end text-success fw-bold">{{ $credit }}
                                                @if ($transaction->edited == 'yes' && $editTransaction && $editTransaction->transaction_type === 'cr')
                                                    <!-- Check if editTransaction is not null -->
                                                    <br>
                                                    <span style="font-size: 0.8em; color: gray;">
                                                        Previous:
                                                        {{ $pcredit }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td>{{ $transaction->remark ?? '-' }}
                                                @if ($transaction->edited == 'yes' && $editTransaction)
                                                    <!-- Check if editTransaction is not null -->
                                                    <br>
                                                    <span style="font-size: 0.8em; color: gray;">
                                                        Previous:
                                                        {{ $editTransaction->remark ?? '-' }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                {{ optional($transaction->creator)->first_name ?? '-' }}
                                                <br>
                                                <small class="text-muted">
                                                    {{ $transaction->created_at->format('d-m-Y') }}
                                                </small>
                                            </td>

                                            <td class="text-center">

                                                {{-- Approve --}}
                                                <form action="{{ route('finance.petty-cash.approve', $transaction->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success"
                                                        onclick="return confirm('Approve this transaction?')">
                                                        <i class="fa-solid fa-check"></i>
                                                    </button>
                                                </form>

                                                {{-- Reject --}}
                                                <form action="{{ route('finance.petty-cash.reject', $transaction->id) }}"
                                                    method="POST" class="d-inline ms-1">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Reject this transaction?')">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </button>
                                                </form>
                                                @can('permission', '105.5.4.2')
                                                    <a href="{{ route('finance.petty-cash.edit', $transaction->id) }}"
                                                        class="btn btn-sm btn-outline-secondary mr-1">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    @endif

    <!-- Filter Form -->
    <div class="card filter-card p-3 mb-4">
        <form action="{{ route('finance.petty-cash.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="search" class="form-label">Search Description/Category</label>
                    <input type="text" class="form-control" id="search" name="search"
                        placeholder="e.g., Taxi, Stationery" value="{{ $search ?? '' }}">
                </div>
                {{-- @cannot('permission', '105.5.4.4')
                @else
                @endcannot --}}

                <div class="col-md-3">
                    <label class=" text-left control-label col-form-label  required">Location </label>
                    <div class="">
                        <!--select2 basic search-->
                        <select name="location" id="bill_clientid"
                            class=" form-control form-control-sm js-select2-basic-search-modal select2-hidden-accessible"
                            data-projects-dropdown="bill_projectid" data-feed-request-type=""
                            data-ajax--url="{{ url('/') }}/feed/location">
                            {{-- @dd($locationss); --}}
                            @if ($locationss)
                                <option value="{{ $locationss->location_id }}">{{ $locationss->location_name }}</option>
                            @endif
                        </select>
                        <!--select2 basic search-->
                        {{-- </select> --}}
                    </div>
                </div>
                @can('permission', '105.5.4.5')
                    <div class="col-md-3">
                        <label class=" text-left control-label col-form-label  required">Users </label>
                        <div class="">
                            <!--select2 basic search-->
                            <select name="user_id" id="bill_clientid"
                                class=" form-control form-control-sm js-select2-basic-search-modal select2-hidden-accessible"
                                data-projects-dropdown="bill_projectid" data-feed-request-type=""
                                data-ajax--url="{{ url('/') }}/feed/user">
                                {{-- @dd($locationss); --}}
                                @if ($userss)
                                    <option value="{{ $userss->user_id }}">{{ $userss->first_name }}</option>
                                @endif
                            </select>
                            <!--select2 basic search-->
                            {{-- </select> --}}
                        </div>
                    </div>
                @else
                    <div class="col-md-3">
                        <h4 class="text-center">Don't have permission for user filter</h4>
                    </div>
                @endcan

                <div class="col-md-1">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date"
                        value="{{ $startDate ?? '' }}">
                </div>
                <div class="col-md-1">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date"
                        value="{{ $endDate ?? '' }}">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-info w-100"><i class="fa-solid fa-search"></i></button>
                </div>
            </div>
        </form>
    </div>

    <!-- Transactions Table -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="per-page-wrapper">
                        <label for="per_page">Show</label>
                        <select id="per_page" class="form-select d-inline-block w-auto">
                            @foreach (['ALL', 25, 50, 100] as $size)
                                <option value="{{ $size }}"
                                    {{ request('per_page', 25) == $size ? 'selected' : '' }}>
                                    {{ $size }}
                                </option>
                            @endforeach
                        </select>
                        <span>entries</span>
                    </div>

                </div>
                @can('permission', '105.5.4.1')
                    <div>
                        <div class="row justify-content-end">
                            <div class="d-flex justify-content-end align-items-center mr-1">
                                <a href="{{ route('finance.petty-cash.create') }}" class="btn btn-xs btn-primary">
                                    Add
                                </a>
                            </div>
                            <form action="{{ route('finance.petty-cash.import') }}" method="POST"
                                enctype="multipart/form-data" id="importForm" class="mr-1">
                                @csrf

                                <input type="file" name="file" id="fileInput" hidden required>

                                <button type="button" class="btn btn-xs btn-primary" id="importBtn">
                                    Import Excel
                                </button>
                            </form>



                            <a href="{{ route('finance.petty-cash.export', [
                                'start_date' => request('start_date'),
                                'end_date' => request('end_date'),
                            ]) }}"
                                class="btn btn-xs btn-primary">
                                Export Excel
                            </a>

                        </div>
                        <div class="d-flex justify-content-end">
                            <small style="font-size: 65%;">
                                <a href="{{ asset('public/excel/pettycashimport.xlsx') }}" download>
                                    download sample file
                                </a>
                            </small>
                        </div>
                    </div>
                @endcan
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>S.No</th>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Site</th>
                            <th>Account Type</th>
                            <th>Mode</th>
                            <th>Description</th>
                            <th class="text-end text-danger">Debit</th>
                            <th class="text-end text-success">Credit</th>
                            <th class="text-end">Balance</th>
                            <th>Remark</th>
                            <th>Added By</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $i = ($transactions->currentPage() - 1) * $transactions->perPage() + 1;
                        @endphp

                        @forelse($transactions as $transaction)
                            @php
                                $isCredit = $transaction['amount'] > 0;
                                $debit = $isCredit ? '' : number_format(abs($transaction['amount']), 2);
                                $credit = $isCredit ? number_format($transaction['amount'], 2) : '';
                            @endphp

                            <tr>
                                <td>{{ $i++ }}</td>

                                <td>{{ \Carbon\Carbon::parse($transaction['date'])->format('d/m/Y') }}</td>

                                <td>{{ $transaction['category'] }}</td>

                                <td>{{ $transaction['site'] ?? '-' }}</td>

                                <td>{{ $transaction['ac_type'] ?? '-' }}</td>

                                <td>{{ $transaction['mode'] ?? '-' }}</td>

                                <td>{{ $transaction['description'] }}</td>

                                <td class="text-end text-danger fw-bold">{{ $debit }}</td>

                                <td class="text-end text-success fw-bold">{{ $credit }}</td>

                                <td class="text-end fw-bold">{{ number_format($transaction['balance'], 2) }}</td>

                                <td>{{ $transaction['remark'] ?? '-' }}</td>

                                <td>{{ $transaction['created_by_name'] ?? '-' }}
                                    <small>{{ $transaction['created_at'] ? date('Y-m-d', $transaction['created_at']) : '-' }}</small>
                                </td>

                                <td class="text-center d-flex justify-content-center">
                                    @can('permission', '105.5.4.2')
                                        <a href="{{ route('finance.petty-cash.edit', $transaction['id']) }}"
                                            class="btn btn-sm btn-outline-secondary mr-1">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endcan
                                    <a href="{{ route('finance.petty-cash.show', $transaction['id']) }}"
                                        class="btn btn-sm btn-outline-primary mr-1">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    @can('permission', '105.5.4.3')
                                        <form action="{{ route('finance.petty-cash.destroy', $transaction['id']) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this transaction?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="13" class="text-center py-4 text-muted">
                                    No transactions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
                <div class="d-flex justify-content-end mt-3">
                    {{ $transactions->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }

        .filter-card {
            background-color: #ffffff;
        }

        .alert-low-balance {
            background-color: #fff3cd;
            border-color: #ffeeba;
            color: #856404;
        }

        /* Pagination Container */
        .pagination {
            gap: 4px;
        }

        /* Normal Page */
        .page-item .page-link {
            color: #561c24;
            border: 1px solid #561c24;
            background-color: #fff;
            border-radius: 6px;
            padding: 6px 12px;
            transition: all 0.2s ease-in-out;
        }

        /* Hover */
        .page-item .page-link:hover {
            color: #fff;
            background-color: #561c24;
            border-color: #561c24;
        }

        /* Active Page */
        .page-item.active .page-link {
            background-color: #561c24;
            border-color: #561c24;
            color: #fff;
            font-weight: 600;
        }

        /* Disabled */
        .page-item.disabled .page-link {
            color: #999;
            border-color: #ddd;
            background-color: #f8f9fa;
            cursor: not-allowed;
        }

        /* Previous / Next buttons */
        .page-item:first-child .page-link,
        .page-item:last-child .page-link {
            font-weight: 600;
        }

        /* Focus (remove blue glow) */
        .page-link:focus {
            box-shadow: 0 0 0 0.15rem rgba(86, 28, 36, 0.25);
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, #561c24, #7a2a35);
        }

        /* Per Page Dropdown Container */
        .per-page-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Label text */
        .per-page-wrapper label,
        .per-page-wrapper span {
            font-weight: 500;
            color: #561c24;
        }

        /* Dropdown Styling */
        #per_page {
            border: 1px solid #561c24;
            border-radius: 6px;
            padding: 6px 12px;
            background-color: #fff;
            color: #561c24;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
            cursor: pointer;
        }

        /* Hover Effect */
        #per_page:hover {
            background-color: #561c24;
            color: #fff;
            border-color: #561c24;
        }

        /* Focus State */
        #per_page:focus {
            outline: none;
            box-shadow: 0 0 0 0.15rem rgba(86, 28, 36, 0.25);
        }

        /* Dropdown Arrow (Optional Styling Fix) */
        #per_page option {
            color: #561c24;
        }
    </style>
@endpush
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

            $('.delete-btn').click(function() {
                $(this).closest('tr').fadeOut(500, function() {
                    $(this).remove();
                });
            });

            //Import Excel Functionality
            $('#importBtn').on('click', function() {
                $('#fileInput').trigger('click');
            });

            $('#fileInput').on('change', function() {
                if (this.files.length > 0) {
                    $('#importForm').submit();
                }
            });

            $.ajax({
                url: "{{ route('finance.petty-cash.opening-balance') }}",
                type: "GET",
                success: function(response) {
                    $('#opening-balance').text('₹' + response.openingBalance);
                }
            });

            $('#per_page').on('change', function() {

                let perPage = $(this).val();

                let url = new URL(window.location.href);

                url.searchParams.set('per_page', perPage);
                url.searchParams.set('page', 1); // Reset to page 1

                window.location.href = url.toString();
            });
        });
    </script>
    {{-- <script>
        document.addEventListener("DOMContentLoaded", function() {
            const msg = document.getElementById('success-message');
            if (msg) {
                // Wait 3 seconds, then fade out
                setTimeout(function() {
                    msg.style.transition = 'opacity 0.5s ease';
                    msg.style.opacity = '0';
                    setTimeout(() => msg.remove(), 500); // remove from DOM after fade
                }, 3000);
            }
        });
    </script> --}}
@endpush
