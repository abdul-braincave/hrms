@extends('layout.wrapper')

@section('title', 'Transaction Details')

@section('content')
    <div class="card p-4">
        <h3 class="mb-4">Petty Cash Transaction Details</h3>

        <table class="table table-bordered">
            <tr>
                <th>Date</th>
                <td>{{ $transaction->date ? $transaction->date->format('Y-m-d') : '--- ' }}</td>
            </tr>
            <tr>
                <th>Type</th>
                <td>{{ $transaction->transaction_type == 'cr' ? 'Credit' : 'Debit' }}</td>
            </tr>
            <tr>
                <th>Category</th>
                <td>{{ $transaction->category ?? '--- ' }}</td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{{ $transaction->description ?? '--- ' }}</td>
            </tr>
            <tr>
                <th>Amount</th>
                <td>₹{{ number_format($transaction->amount, 2) }}</td>
            </tr>
            <tr>
                <th>Site</th>
                <td>{{ $transaction->site ?? '--- ' }}</td>
            </tr>
            <tr>
                <th>Account Type</th>
                <td>{{ $transaction->ac_type ?? '--- ' }}</td>
            </tr>
            <tr>
                <th>Mode</th>
                <td>{{ $transaction->mode ?? '--- ' }}</td>
            </tr>
            <tr>
                <th>Remark</th>
                <td>{{ $transaction->remark ?? '--- ' }}</td>
            </tr>
            <tr>
                <th>Related Bill</th>
                <td>
                    @if ($transaction->related_bill)
                        <a href="{{ asset('storage/' . $transaction->related_bill) }}" target="_blank">View File</a>
                    @else
                        ---
                    @endif
                </td>
            </tr>
            <tr>
                <th>Created At</th>
                <td>{{ $transaction->created_at ? $transaction->created_at->format('Y-m-d H:i:s') : '--- ' }}</td>
                <th>Created By</th>
                <td>{{ $created_by ? $created_by->first_name : '--- ' }}</td>
            </tr>
            <tr>
                <th>Updated At</th>
                <td>{{ $transaction->updated_at ? $transaction->updated_at->format('Y-m-d H:i:s') : '--- ' }}</td>
                <th>Updated By</th>
                <td>{{ $updated_by ? $updated_by->first_name : '--- ' }}</td>
            </tr>
        </table>

        <div class="row">
            <a href="{{ route('finance.petty-cash.index') }}" class="btn btn-secondary mt-3">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
@endsection
