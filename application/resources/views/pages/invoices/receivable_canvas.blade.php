{{-- <div id="modal_billing_section" class="modal-section">

    <h5 class="mb-4">Add Receivable</h5>
    <div class="table-responsive mb-4">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th>Sl</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th>Rate</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @php $sl = 1; @endphp
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $sl++ }}</td>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->uom }}</td>
                        <td>{{ number_format((float) $item->unit_price, 2) }}</td>
                        <td>{{ number_format((float) $item->row_total, 2) }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="5">
                        Order Total :
                    </td>
                    <td>
                        {{ number_format((float) $invoice->sub_total, 2) }}
                    </td>
                </tr>
                <tr>
                    <td colspan="5">
                        GST (₹) {{ $invoice->gst_type }} :
                    </td>
                    <td>
                        {{ number_format((float) $invoice->gst_value, 2) }}
                    </td>
                </tr>
                <tr>
                    <td colspan="5">
                        Grand Total :
                    </td>
                    <td>
                        {{ number_format((float) $invoice->total, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>


    <input type="hidden" name="invoice_id" value="{{ $invoice->invoice_id }}">

    <div class="row">

        <!-- Amount -->
        <div class="col-md-6 mb-3">
            <label>Amount</label>
            <input type="number" name="amount" class="form-control" required>
        </div>

        <!-- Remaining Amount (Auto) -->
        <div class="col-md-6 mb-3">
            <label>Remaining Amount</label>
            <input type="text" class="form-control" value="">
        </div>

        <!-- Due Date -->
        <div class="col-md-4 mb-3">
            <label>Due Date</label>
            <input type="date" name="due_date" class="form-control">
        </div>

        <!-- Payment Type -->
        <div class="col-md-4 mb-3">
            <label>Payment Type</label>
            <select name="payment_type" class="form-control">
                <option value="">Select Payment Method</option>
                @foreach ($pays as $pay)
                    <option value="{{ $pay->payment_method_id }}">{{ $pay->method_name }}</option>
                @endforeach
            </select>
        </div>


        <!-- Payment Date -->
        <div class="col-md-4 mb-3">
            <label>Date</label>
            <input type="date" name="payment_date" class="form-control">
        </div>

    </div>
</div> --}}
<div id="modal_billing_section" class="modal-section">

    <h5 class="mb-4">Add Receivable</h5>

    <div class="table-responsive mb-4">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th>Sl</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th>Rate</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @php $sl = 1; @endphp
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $sl++ }}</td>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->uom }}</td>
                        <td>{{ number_format((float) $item->unit_price, 2) }}</td>
                        <td>{{ number_format((float) $item->row_total, 2) }}</td>

                        <!-- Hidden fields for each item -->
                        <input type="hidden" name="item_id[]" value="{{ $item->id ?? '' }}">
                        <input type="hidden" name="product_name[]" value="{{ $item->product_name }}">
                        <input type="hidden" name="quantity[]" value="{{ $item->quantity }}">
                        <input type="hidden" name="uom[]" value="{{ $item->uom }}">
                        <input type="hidden" name="unit_price[]" value="{{ $item->unit_price }}">
                        <input type="hidden" name="row_total[]" value="{{ $item->row_total }}">
                    </tr>
                @endforeach
                <tr>
                    <td colspan="5">Order Total :</td>
                    <td>{{ number_format((float) $invoice->sub_total, 2) }}</td>
                    <input type="hidden" id="invoice_subtotal" name="subtotal" value="{{ $invoice->sub_total }}">
                </tr>
                <tr>
                    <td colspan="5">GST (₹) {{ $invoice->gst_type }} :</td>
                    <td>{{ number_format((float) $invoice->gst_value, 2) }}</td>
                    <input type="hidden" id="invoice_gst_amount" name="gst_amount" value="{{ $invoice->gst_value }}">
                    <input type="hidden" name="gst_type" value="{{ $invoice->gst_type }}">
                </tr>
                <tr>
                    <td colspan="5">Grand Total :</td>
                    <td>{{ number_format((float) $invoice->total, 2) }}</td>
                    <input type="hidden" id="invoice_amount" name="payable_total_amount"
                        value="{{ $invoice->total }}">
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Main hidden fields -->
    <input type="hidden" id="invoice_id_modal" name="invoice_id" value="{{ $invoice->invoice_id }}">
    <input type="hidden" id="quotation_id_modal" name="quotation_id" value="{{ $invoice->saleorder_id }}">
    <input type="hidden" name="is_gst_inclusive" value="0">
    <input type="hidden" name="payable_gst" value="{{ $invoice->gst }}">
    <input type="hidden" name="modal_type" id="modal_type" value="receivable">



    <div class="row">
        <!-- Amount -->
        <div class="col-md-6 mb-3">
            <label>Amount</label>
            <input type="number" id="receivable_amount" name="amount" class="form-control" required>
        </div>

        <!-- Remaining Amount (Auto) -->
        <div class="col-md-6 mb-3">
            <label>Remaining Amount</label>
            <input type="text" id="receivable_remaining_amount" name="remaining_amount" class="form-control"
                value="">
        </div>

        <!-- Due Date -->
        <div class="col-md-4 mb-3">
            <label>Due Date</label>
            <input type="date" id="receivable_due_date" name="due_date" class="form-control">
        </div>

        <!-- Payment Type -->
        <div class="col-md-4 mb-3">
            <label>Payment Type</label>
            <select id="receivable_payment_type" name="payment_type" class="form-control">
                <option value="">Select Payment Method</option>
                @foreach ($pays as $pay)
                    <option value="{{ $pay->payment_method_id }}">{{ $pay->method_name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Payment Date -->
        <div class="col-md-4 mb-3">
            <label>Date</label>
            <input type="date" id="receivable_payment_date" name="payment_date" class="form-control">
        </div>
    </div>
</div>
