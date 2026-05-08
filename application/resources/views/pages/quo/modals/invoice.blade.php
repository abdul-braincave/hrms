<input type="hidden" id="modal_type" value="invoice">
{{-- <input type="hidden" id="invoice_id_modal" value="{{ $invoice->bill_invoiceid }}"> --}}
{{-- <input type="hidden" id="saleorder_id" value="{{ $saleorder->saleorder_id }}"> --}}
<input type="hidden" id="client_id" value="{{ $saleorder->customer_id }}">
<input type="hidden" id="quotation_id_modal" value="{{ $saleorder->saleorder_id }}">
<div class="form-group row">
    <label for="saleorder_id"
        class="col-sm-12 col-lg-3 text-left control-label col-form-label required">{{ cleanLang(__('lang.sale-order')) }}
    </label>
    <div class="col-sm-12 col-lg-9">
        <select name="saleorder_id" class="form-control" id="saleorder_id">
            <option value="">Select a Sale Order</option>
            @foreach ($saleorders as $saleorder)
                :
                <option value="{{ $saleorder->saleorder_id }}">{{ $saleorder->saleorder_no }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-group row">
    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
        Payment Terms
    </label>
    <div class="col-sm-12 col-lg-9">
        <select name="payment_terms" class="form-control" id="terms">
            <option value="">Select Payment Term</option>
            @foreach ($payment_terms as $terms)
                <option value="{{ $terms->payment_term_id }}" data-days="{{ $terms->payment_term }}">
                    {{ $terms->payment_term }}
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-group row">
    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
        Invoice Date *
    </label>
    <div class="col-sm-12 col-lg-9">
        <input type="text" id="invoice_date" class="form-control form-control-sm pickadate" name="invoice_date_view"
            autocomplete="off" placeholder="Choose Invoice Date...">

        <input type="hidden" id="invoice_date_mysql" name="invoice_date">
    </div>
</div>

<!-- Due Date -->
<div class="form-group row">
    <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
        Due Date *
    </label>
    <div class="col-sm-12 col-lg-9">
        <input type="text" id="due_date" name="bill_due_date" class="form-control form-control-sm" readonly>

        <input type="hidden" name="bill_due_date" id="bill_due_date_add_edit">
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div><small><strong>* {{ cleanLang(__('lang.required')) }}</strong></small></div>
    </div>
</div>
<div class="col-12">



    <div class="form-group row">
        <label class="col-sm-12 col-lg-3 control-label">Products</label>

        <div class="col-sm-12 col-lg-12">

            <table class="table table-sm" id="products_table_i">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>UOM</th>
                        <th>Unit Price</th>
                        <th>GST %</th>
                        <th width="80">Qty</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="products_tbody_i"></tbody>

                <tfoot>
                    <tr id="cgst_row_i" style="display:none;">
                        <td colspan="5" class="text-right">
                            <b>CGST <small id="cgst_percent_i"></small></b>
                        </td>
                        <td>
                            <input type="text" id="cgst_amount_i" class="form-control form-control-sm" readonly>
                        </td>
                    </tr>

                    <tr id="sgst_row_i" style="display:none;">
                        <td colspan="5" class="text-right">
                            <b>SGST <small id="sgst_percent_i"></small></b>
                        </td>
                        <td>
                            <input type="text" id="sgst_amount_i" class="form-control form-control-sm" readonly>
                        </td>
                    </tr>

                    <tr id="igst_row_i" style="display:none;">
                        <td colspan="5" class="text-right">
                            <b>IGST <small id="igst_percent_i"></small></b>
                        </td>
                        <td>
                            <input type="text" id="igst_amount_i" class="form-control form-control-sm" readonly>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="5" class="text-right"><b>Grand Total</b></td>
                        <td>
                            <input type="text" id="grand_total_i" class="form-control form-control-sm" readonly>
                        </td>
                    </tr>
                </tfoot>
            </table>

            <input type="hidden" name="products_json" id="products_json_i">

            <button type="button" id="addProductRow_i" class="btn btn-sm btn-danger mb-2">
                + Add Product
            </button>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-12 text-left control-label col-form-label">{{ cleanLang(__('lang.terms')) }}</label>
        <div class="col-12">
            <textarea id="bill_terms" name="bill_terms" class="tinymce-textarea">
                       {{ $saleorder->term_condition }}
                </textarea>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-12 text-left control-label col-form-label">
            Para
            <button type="button" id="add_para_btn" class="btn btn-sm btn-primary ml-3">Add Para</button>
        </label>

        <div class="col-12" id="para_container"></div>

        <input type="hidden" id="para_merged" name="para_merged">
    </div>
</div>
{{-- <input type="hidden" id="modal_type" value="invoice">
<input type="hidden" id="invoice_id_modal" value="{{ $invoice->bill_invoiceid }}">
<input type="hidden" id="quotation_id_modal" value="{{ $invoice->quotation_id }}">
<input type="hidden" id="source" value="{{ $source ?? '' }}">


<input type="hidden" id="__invoice_is_edit" value="{{ $invoice->bill_invoiceid > 0 ? 1 : 0 }}">
<input type="hidden" id="__invoice_subtotal" value="{{ $invoice->bill_subtotal }}">
<input type="hidden" id="__invoice_gst_amount" value="{{ $invoice->bill_tax_total_amount }}">
<input type="hidden" id="__invoice_total" value="{{ $invoice->bill_final_amount }}">
<input type="hidden" id="__invoice_terms" value="{{ $invoice->bill_terms }}">
<input type="hidden" id="__invoice_status" value="{{ $invoice->bill_status }}">
<textarea id="__invoice_items_json" class="d-none">
{{ json_encode(
    $invoiceItems->map(function ($i) {
        return [
            'product_id' => $i->product_id,
            'product_name' => $i->product_name,
            'description' => $i->product_description,
            'uom' => $i->uom,
            'unit_price' => (float) $i->unit_price,
            'qty' => (int) $i->quantity,
            'total' => (float) $i->total_price,
        ];
    }),
) }}
</textarea>


<div class="form-group">
    <label class="required">Invoice Title*</label>
    <input type="text" id="invoice_title" class="form-control form-control-sm"
        value="{{ $invoice->bill_notes ?? '' }}">
</div>


<div class="form-group">
    <label class="required">Invoice Date*</label>
    <input type="text" class="form-control form-control-sm pickadate" id="bill_date_add_edit"
        value="{{ runtimeDatepickerDate($invoice->bill_date ?? '') }}">
    <input type="hidden" class="mysql-date" id="bill_date" value="{{ $invoice->bill_date ?? '' }}">
</div>


<div class="form-group">
    <label class="required">Due Date*</label>
    <input type="text" class="form-control form-control-sm pickadate" id="bill_expiry_date_add_edit"
        value="{{ runtimeDatepickerDate($invoice->bill_due_date ?? '') }}">
    <input type="hidden" class="mysql-date" id="bill_due_date" value="{{ $invoice->bill_due_date ?? '' }}">
</div>


<div class="form-group">
    <label>Payment Terms*</label>
    <select id="payment_term" class="form-control form-control-sm">
        <option value="">Select Payment Term</option>
        @foreach ($paymentTerms as $term)
            <option value="{{ $term->payment_term }}">{{ $term->payment_term }}</option>
        @endforeach
    </select>
</div>


<textarea id="__quotation_items_json" class="d-none">
{!! json_encode(
    $products->map(function ($p) {
            return [
                'product_id' => $p->product_id,
                'product_name' => $p->product_name,
                'description' => $p->product_description,
                'uom' => $p->uom,
                'unit_price' => (float) $p->unit_price,
                'qty' => (int) $p->quantity,
            ];
        })->values(),
) !!}
</textarea>

<input type="hidden" id="products_json" name="products_json" value="[]">

<div class="form-group row">
    <label class="col-sm-12 col-lg-3 col-form-label">Products*</label>
    <div class="col-sm-12 col-lg-9">
        <select id="product_select" class="form-control">
            <option value="">Select product</option>
            @foreach ($products as $p)
                <option value="{{ $p->product_id }}" data-name="{{ e($p->product_name) }}"
                    data-desc="{{ e($p->product_description) }}" data-uom="{{ e($p->uom) }}"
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
    <label for="example-month-input"
        class="col-12 col-form-label text-left">{{ cleanLang(__('lang.status')) }}*</label>
    <div class="col-sm-12">
        <select class="form-control form-control-sm" id="bill_status" name="bill_status">
            <option value="draft">{{ cleanLang(__('lang.draft')) }}</option>
            <option value="new">New</option>
            <option value="due">Due</option>
            <option value="pending">Pending</option>
            <option value="paid">{{ cleanLang(__('lang.declined')) }}</option>
        </select>
    </div>

</div>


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
</div> --}}
<script>
    $(document).ready(function() {

        // When invoice date is chosen
        $('#invoice_date').on('change', function() {
            let dateStr = $(this).val();
            if (!dateStr) return;

            dateStr = dateStr.replace(/\//g, "-");

            let parts = dateStr.split("-");
            if (parts.length !== 3) return;

            let formatted = `${parts[2]}-${parts[1]}-${parts[0]}`;
            let dateObj = new Date(formatted);

            if (isNaN(dateObj.getTime())) return;

            let mysql = dateObj.toISOString().slice(0, 10);
            $("#invoice_date_mysql").val(mysql);

            calculateDueDate();
        });

        // When payment term changes
        $('#terms').on('change', function() {
            calculateDueDate();
        });

        function calculateDueDate() {
            let invoiceDate = $("#invoice_date").val();
            let termText = $("#terms option:selected").text(); // e.g. "30 Days"

            if (!invoiceDate || !termText) return;

            // Extract only numbers → "30"
            let days = parseInt(termText.match(/\d+/));
            if (isNaN(days)) return;

            invoiceDate = invoiceDate.replace(/\//g, "-");

            let parts = invoiceDate.split("-");
            if (parts.length !== 3) return;

            let formatted = `${parts[2]}-${parts[1]}-${parts[0]}`;
            let date = new Date(formatted);

            if (isNaN(date.getTime())) return;

            date.setDate(date.getDate() + days);

            let dd = String(date.getDate()).padStart(2, '0');
            let mm = String(date.getMonth() + 1).padStart(2, '0');
            let yyyy = date.getFullYear();

            $("#due_date").val(`${dd}-${mm}-${yyyy}`);
            $("#bill_due_date_add_edit").val(`${dd}-${mm}-${yyyy}`);
        }

    });

    function NXInvoiceCreate() {
        initParaDynamicSystem();
        // INIT validation
        $("#commonModalForm").validate().destroy();
        $("#commonModalForm").validate({
            rules: {
                bill_due_date_add_edit: "required",
                bill_categoryid: "required",
                bill_date_add_edit: "required",
            },
            submitHandler: function() {
                nxAjaxUxRequest($("#commonModalSubmitButton"));
            }
        });

        /** LOAD PRODUCT LISTS (FROM BACKEND JSON IN VIEW) **/
        window.PRODUCTS = window.PRODUCTS || [];
        window.GST = window.GST || [];

        /** INIT PRODUCT MANAGER **/
        window.rows_invoice = [];
        window.NXInvoiceProductManage();

        /** SALEORDER CHANGE EVENT **/
        $(document).off('change', '#saleorder_id').on('change', '#saleorder_id', function() {
            const saleorderId = $(this).val();
            if (!saleorderId) return;

            let url = `/invoice/saleorder/${saleorderId}/items`;

            $.get(url).done(function(res) {
                window.invoice_gst_type = res.gst_type || "cgst_sgst";
                window.rows_invoice = (res.items || []).map(p => ({
                    product_id: p.product_id,
                    product_name: p.product_name,
                    uom: p.uom,
                    price: parseFloat(p.unit_price) || 0,
                    qty: parseFloat(p.quantity) || 1,
                    gst: parseFloat(p.gst_percent) || 0,

                    unit_gst: 0,
                    unit_total: 0,
                    row_total: 0
                }));

                window.NXInvoiceProductManage();

            });
        });
    }
    NXInvoiceCreate();
</script>
<script>
    window.PRODUCTS = @json($products);
    window.GST = @json($gstList);
    tinymce.init({
        selector: '.tinymce-textarea',
        height: 300,
    });
</script>
