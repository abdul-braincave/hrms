<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">

                <div class="table-responsive list-table-wrapper">
                    <table class="table table-hover no-wrap">
                        <thead>
                            <tr>
                                <th>Invoice No</th>
                                <th>Invoice Date</th>
                                <th>Due Date</th>
                                <th>Amount</th>
                                {{-- <th>Status</th> --}}
                                {{-- <th>Action</th> --}}
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($invoices as $row)
                                <tr>
                                    <td>{{ $row->invoice_no }}</td>
                                    <td>{{ runtimeDate($row->invoice_date) }}</td>
                                    <td>{{ runtimeDate($row->invoice_due_date) }}</td>
                                    <td>₹{{ number_format($row->total, 2) }}</td>
                                    {{-- <td>{{ ucfirst($row->bill_status) }}</td> --}}

                                    <td>
                                        {{-- <span class="list-table-action dropdown font-size-inherit">
                                            <button type="button"
                                                class="data-toggle-action-tooltip btn btn-outline-info btn-circle btn-sm invoiceEditBtn"
                                                title="edit" data-invoice-id="{{ $row->invoice_id }}"
                                                data-quotation-id="{{ $row->saleorder_id }}">
                                                <i class="sl-icon-note"></i>

                                                <a href="{{ route('quo.invoice.pdf.view', $row->invoice_id) }}"
                                                    target="_blank" class="btn btn-outline-primary btn-circle btn-sm"
                                                    title="View Invoice">
                                                    <i class="sl-icon-eye"></i>
                                                </a>


                                                <a href="{{ route('quo.invoice.pdf.download', $row->invoice_id) }}"
                                                    class="btn btn-outline-success btn-circle btn-sm"
                                                    title="Download Invoice">
                                                    <i class="sl-icon-cloud-download"></i>
                                                </a>
                                                <button type="button"
                                                    class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm invoiceDeleteBtn"
                                                    title="{{ cleanLang(__('lang.delete')) }}"
                                                    data-id="{{ $row->invoice_id }}"
                                                    data-quotation-id="{{ $row->saleorder_id }}">
                                                    <i class="sl-icon-trash"></i>
                                                </button>
                                        </span> --}}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No invoices found</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
