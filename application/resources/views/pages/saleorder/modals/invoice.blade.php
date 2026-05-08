
<input type="hidden" id="modal_type" value="invoice">
<input type="hidden" id="invoice_id_modal" value="{{ $invoice->bill_invoiceid }}">
<input type="hidden" id="quotation_id_modal" value="{{ $invoice->quotation_id }}">

{{-- EDIT DATA HOLDERS --}}
<input type="hidden" id="__invoice_is_edit" value="{{ $invoice->bill_invoiceid > 0 ? 1 : 0 }}">
<input type="hidden" id="__invoice_subtotal" value="{{ $invoice->bill_subtotal }}">
<input type="hidden" id="__invoice_gst_amount" value="{{ $invoice->bill_tax_total_amount }}">
<input type="hidden" id="__invoice_total" value="{{ $invoice->bill_final_amount }}">
<input type="hidden" id="__invoice_terms" value="{{ $invoice->bill_terms }}">
<input type="hidden" id="__invoice_status" value="{{ $invoice->bill_status }}">
<textarea id="__invoice_items_json" class="d-none">
{{ json_encode($invoiceItems->map(function ($i) {
    return [
        'product_id' => $i->product_id,
        'product_name' => $i->product_name,
        'description' => $i->product_description,
        'uom' => $i->uom,
        'unit_price' => (float)$i->unit_price,
        'qty' => (int)$i->quantity,
        'total' => (float)$i->total_price,
    ];
})) }}
</textarea>


{{-- INVOICE TITLE --}}
<div class="form-group">
    <label class="required">Invoice Title*</label>
    <input type="text" id="invoice_title" class="form-control form-control-sm"
           value="{{ $invoice->bill_notes ?? '' }}">
</div>

{{-- DATE --}}
<div class="form-group">
    <label class="required">Invoice Date*</label>
    <input type="text" class="form-control form-control-sm pickadate"
           id="bill_date_add_edit"
           value="{{ runtimeDatepickerDate($invoice->bill_date ?? '') }}">
    <input type="hidden" class="mysql-date" id="bill_date" value="{{ $invoice->bill_date ?? '' }}">
</div>

{{-- DUE DATE --}}
<div class="form-group">
    <label class="required">Due Date*</label>
    <input type="text" class="form-control form-control-sm pickadate"
           id="bill_expiry_date_add_edit"
           value="{{ runtimeDatepickerDate($invoice->bill_due_date ?? '') }}">
    <input type="hidden" class="mysql-date" id="bill_due_date" value="{{ $invoice->bill_due_date ?? '' }}">
</div>

{{-- PAYMENT TERMS --}}
<div class="form-group">
    <label>Payment Terms*</label>
    <select id="payment_term" class="form-control form-control-sm">
        <option value="">Select Payment Term</option>
        @foreach($paymentTerms as $term)
            <option value="{{ $term->payment_term }}">{{ $term->payment_term }}</option>
        @endforeach
    </select>
</div>

{{-- PRODUCTS (REUSE EXISTING PRODUCTS UI) --}}

{{-- QUOTATION PRODUCTS DATA --}}
<textarea id="__quotation_items_json" class="d-none">
{!! json_encode(
    $products->map(function ($p) {
        return [
            'product_id'   => $p->product_id,
            'product_name' => $p->product_name,
            'description'  => $p->product_description,
            'uom'          => $p->uom,
            'unit_price'   => (float) $p->unit_price,
            'qty'          => (int) $p->quantity,
        ];
    })->values()
) !!}
</textarea>

<input type="hidden" id="products_json" name="products_json" value="[]">

<div class="form-group row">
    <label class="col-sm-12 col-lg-3 col-form-label">Products*</label>
    <div class="col-sm-12 col-lg-9">
        <select id="product_select" class="form-control">
            <option value="">Select product</option>
            @foreach($products as $p)
                <option value="{{ $p->product_id }}"
                        data-name="{{ e($p->product_name) }}"
                        data-desc="{{ e($p->product_description) }}"
                        data-uom="{{ e($p->uom) }}"
                        data-price="{{ $p->unit_price }}">
                    {{ $p->product_name }} — {{ $p->uom }} — ₹{{ $p->unit_price }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<table class="table table-sm" id="products_table">
    <thead>
    <tr>
        <th>Product</th>
        <th>Desc</th>
        <th>UoM</th>
        <th>Rate</th>
        <th width="100">Qty</th>
        <th>Total</th>
        <th></th>
    </tr>
    </thead>

    <tbody>
    <tr>
        <td colspan="7" class="text-center">No products added</td>
    </tr>
    </tbody>

    <tfoot>
    <tr>
        <td colspan="5" class="text-right"><b>Grand Total</b></td>
        <td><input type="text" id="grand_total" class="form-control" readonly></td>
        <td></td>
    </tr>
    </tfoot>
</table>

<div class="form-group row">
    <label for="example-month-input" class="col-12 col-form-label text-left">{{ cleanLang(__('lang.status')) }}*</label>
    <div class="col-sm-12">
        <select class="form-control form-control-sm" id="bill_status" name="bill_status">
            <option value="draft" >{{ cleanLang(__('lang.draft')) }}</option>
            <option value="new">New</option>
            <option value="due">Due</option>
            <option value="pending" >Pending</option>
            <option value="paid" >{{ cleanLang(__('lang.declined')) }}</option>
        </select>
    </div>
  
</div>

{{-- GST --}}
<div class="form-group mt-2">
    <label>
        <input type="checkbox" id="gst_enabled">
        Apply GST
    </label>
</div>

<div class="form-group" id="gst_box" style="display:none;">
    <label>GST %</label>
    <input type="number" id="gst_percent" class="form-control form-control-sm" value="18">
</div>

{{-- TOTALS --}}
<div class="row">
    <div class="col-md-4">
        <label>Sub Total</label>
        <input type="text" id="invoice_subtotal" class="form-control" readonly>
    </div>
    <div class="col-md-4">
        <label>GST Amount</label>
        <input type="text" id="invoice_gst_amount" class="form-control" readonly>
    </div>
    <div class="col-md-4">
        <label>Total Amount</label>
        <input type="text" id="invoice_amount" class="form-control" readonly>
    </div>
</div>


