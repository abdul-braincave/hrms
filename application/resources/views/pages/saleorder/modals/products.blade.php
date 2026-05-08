{{-- modal body fragment for adding products --}}
<div id="modal_products_section" class="modal-section">
    <input type="hidden" id="modal_type" value="products">
    <input type="hidden" id="quotation_id_modal" value="{{ $quotation_id ?? 0 }}">
    <input type="hidden" id="products_json" name="products_json" value="[]">
    <input type="hidden" name="source" value="{{ $source ?? '' }}">

    <div class="form-group row">
        <label class="col-sm-12 col-lg-3 col-form-label">Products hhhh</label>
        <div class="col-sm-12 col-lg-9">
            <select id="product_select" class="form-control">
                <option value="">Select product</option>
                @foreach ($products as $p)
                    <option value="{{ $p->product_id }}" data-name="{{ e($p->product_name) }}"
                        data-desc="{{ e($p->description) }}" data-uom="{{ e($p->std_uom) }}"
                        data-price="{{ $p->sell_p }}">
                        {{ $p->product_name }} — {{ $p->std_uom }} — ₹{{ $p->sell_p }}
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
</div>
