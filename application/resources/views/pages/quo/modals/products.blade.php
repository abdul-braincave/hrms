{{-- <style>
    .input-wrapper {
        position: relative;
    }

    .input-wrapper label {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        font-size: 12px;
        color: #292929;
        pointer-events: none;
    }

    .input-wrapper input {
        padding-left: 60px;
    }

</style>
<input type="hidden" id="quotation_id_modal" value="{{ $quotation_id }}">
<input type="hidden" id="modal_company_state" value="{{ $companyState }}">
<input type="hidden" id="modal_client_state" value="{{ $clientState }}">
<input type="hidden" id="modal_base_amount" value="{{ $quotation->quotation_amount ?? 0 }}">

<div class="form-group row">
    <label class="col-sm-12 col-lg-3 control-label">Products</label>

    <div class="col-sm-12 col-lg-12">

        <table class="table table-sm" id="products_table">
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

            <tbody></tbody>

            <tfoot>
                <tr id="cgst_row">
                    <td colspan="5" class="text-right">
                        <b>CGST <small id="cgst_percent"></small></b>
                    </td>
                    <td>
                        <div class="input-wrapper">
                            <label>SGST %</label>
                            <input type="text" id="cgst_amount" class="form-control form-control-sm" readonly>
                        </div>
                    </td>
                </tr>

                <tr id="sgst_row">
                    <td colspan="5" class="text-right">
                        <b>SGST <small id="sgst_percent"></small></b>
                    </td>
                    <td>
                        <div class="input-wrapper">
                            <label>SGST %</label>
                            <input type="text" id="sgst_amount" class="form-control form-control-sm" readonly>
                        </div>
                    </td>
                </tr>

                <tr id="igst_row" style="display:none;">
                    <td colspan="5" class="text-right">
                        <b>IGST <small id="igst_percent"></small></b>
                    </td>
                    <td>
                        <div class="input-wrapper">
                            <label>IGST %</label>
                            <input type="text" id="igst_amount" class="form-control form-control-sm" readonly>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="5" class="text-right"><b>Grand Total</b></td>
                    <td>
                        <input type="text" id="grand_total" class="form-control form-control-sm" readonly>
                    </td>
                </tr>
            </tfoot>

        </table>

        <input type="hidden" name="products_json" id="products_json">

        <button type="button" id="addProductRow"
                class="btn btn-sm btn-danger mb-2">
            + Add Product
        </button>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-12 col-lg-3 control-label required">
        Quotation Amount*
    </label>
    <div class="col-sm-12 col-lg-9">
        <input type="text" id="quotationAmountQuox"
            name="quotation_amount"
            class="form-control form-control-sm" readonly>
    </div>
</div>
<script>
    window.PRODUCTS = @json($products);
    window.GST = @json($gstList);
</script> --}}
<!-- Modal HTML -->
<input type="hidden" id="quotation_id_modal" value="{{ $quotation_id }}">
<input type="hidden" id="modal_company_state" value="{{ $companyState }}">
<input type="hidden" id="modal_client_state" value="{{ $clientState }}">
<input type="hidden" id="modal_base_amount" value="{{ $quotation->quotation_amount ?? 0 }}">
<input type="hidden" id="source" value="{{ $source ?? '' }}">

<div class="form-group row">
    <label class="col-sm-12 col-lg-3 control-label">Products </label>

    <div class="col-sm-12 col-lg-12">

        <table class="table table-sm" id="products_table">
            <thead>
                <tr>
                    <th>Product </th>
                    <th>UOM</th>
                    <th>Unit Price</th>
                    <th>GST %</th>
                    <th width="80">Qty</th>
                    <th>Total</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                {{-- @dd($quotationItems); --}}
                <!-- Loop through existing products (quotation items) -->
                @foreach ($quotationItems as $index => $item)
                    <tr>
                        <td>
                            <select class="form-control form-control-sm product-select"
                                data-index="{{ $index }}">
                                <option value="">Select</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->product_id }}" data-name="{{ $product->product_name }}"
                                        data-uom="{{ $product->std_uom }}" data-price="{{ $product->sell_p }}"
                                        {{ $product->product_id == $item->product_id ? 'selected' : '' }}>
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm uom-input"
                                data-index="{{ $index }}" value="{{ $item->uom }}">
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm price"
                                data-index="{{ $index }}" value="{{ $item->unit_price }}">
                        </td>
                        <td>
                            <select class="form-control form-control-sm gst" data-index="{{ $index }}">
                                <option value="0">0%</option>
                                @foreach ($gstList as $gst)
                                    <option value="{{ $gst->gst }}"
                                        {{ $gst->gst == $item->gst_percent ? 'selected' : '' }}>
                                        {{ $gst->gst }}%
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm qty"
                                data-index="{{ $index }}" value="{{ $item->quantity }}">
                        </td>
                        <td>{{ $item->total_price }}</td>
                        <td>
                            <button class="btn btn-sm btn-danger del" data-index="{{ $index }}">✖</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>

            <tfoot>
                <tr id="cgst_row">
                    <td colspan="5" class="text-right"><b>CGST</b></td>
                    <td><input type="text" id="cgst_amount" class="form-control form-control-sm" readonly></td>
                </tr>

                <tr id="sgst_row">
                    <td colspan="5" class="text-right"><b>SGST</b></td>
                    <td><input type="text" id="sgst_amount" class="form-control form-control-sm" readonly></td>
                </tr>

                <tr id="igst_row" style="display:none;">
                    <td colspan="5" class="text-right"><b>IGST</b></td>
                    <td><input type="text" id="igst_amount" class="form-control form-control-sm" readonly></td>
                </tr>

                <tr>
                    <td colspan="5" class="text-right"><b>Grand Total</b></td>
                    <td><input type="text" id="grand_total" class="form-control form-control-sm" readonly></td>
                </tr>
            </tfoot>

        </table>

        <input type="hidden" name="products_json" id="products_json">

        <button type="button" id="addProductRow" class="btn btn-sm btn-danger mb-2">+ Add Product</button>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-12 col-lg-3 control-label required">Quotation Amount*</label>
    <div class="col-sm-12 col-lg-9">
        <input type="text" id="quotationAmountQuox" name="quotation_amount" class="form-control form-control-sm"
            readonly>
    </div>
</div>

<script>
    window.QUOTATION_ITEMS = @json($quotationItems);
    window.PRODUCTS = @json($products);
    window.GST = @json($gstList);
</script>
