{{-- <form id="addQuotationItemForm"
      class="form-horizontal form-material js-ajax-ux-request"
      data-target="#cardModal"
      data-url="{{ url('/quo/products/store?quotation_id=' . $quotation_id) }}"
      data-ajax-type="POST"
      data-loading-target="commonModalBody">

    <input type="hidden" name="quotation_id" value="{{ $quotation_id }}">
    <input type="hidden" id="products_json" name="products_json" value="[]">

    <div class="form-group row">
        <label class="col-sm-12 col-lg-3 col-form-label">Products</label>

        <div class="col-sm-12 col-lg-9">
            <select id="product_select" class="form-control">
                <option value="">Select product</option>
                @foreach($products as $p)
                    <option value="{{ $p->product_id }}"
                            data-name="{{ e($p->product_name) }}"
                            data-desc="{{ e($p->description) }}"
                            data-uom="{{ e($p->std_uom) }}"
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
</form> --}}

<form id="commonModalForm" class="form-horizontal" method="POST" action="{{ route('quo.items.store') }}" data-url="{{ route('quo.items.store') }}" data-ajax-type="POST" data-loading-target="commonModalBody">
    @csrf

    <input type="hidden" name="quotation_id" value="{{ $quotation_id }}">
    <input type="hidden" id="products_json" name="products_json" value="[]">

    <div class="form-group row">
        <label class="col-sm-12 col-lg-3 col-form-label">Products</label>
        <div class="col-sm-12 col-lg-9">
            <select id="product_select" class="form-control">
                <option value="">Select product</option>
                @foreach($products as $p)
                    <option value="{{ $p->product_id }}"
                            data-name="{{ e($p->product_name) }}"
                            data-desc="{{ e($p->description) }}"
                            data-uom="{{ e($p->std_uom) }}"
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
</form>

