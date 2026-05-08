{{-- <div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive list-table-wrapper">
                    <table id="tasks-list-table" class="table m-t-0 m-b-0 table-hover no-wrap contact-list" data-page-size="10"
                        data-url="" data-type="form" data-ajax-type="post"
                        data-form-id="tasks-list-table">
                        <thead>
                            <tr>
                                <th class="estimates_col_id"><a class="js-ajax-ux-request js-list-sorting" id="sort_bill_estimateid"
                                        href="javascript:void(0)"
                                        data-url="">
                                        Product Name
                                    </a>
                                </th>
                                <th class="estimates_col_date">
                                    <a class="js-ajax-ux-request js-list-sorting"
                                    id="sort_bill_date" href="javascript:void(0)"
                                    data-url="">
                                        Qty
                                    </a>
                                </th>
                                <th class="estimates_col_created_by"><a class="js-ajax-ux-request js-list-sorting"
                                        id="sort_created_by" href="javascript:void(0)"
                                        data-url="">
                                        Rate
                                    </a>
                                </th>
                                <th class="estimates_col_amount">
                                    <a class="js-ajax-ux-request js-list-sorting"
                                        id="sort_bill_final_amount" href="javascript:void(0)"
                                        data-url="">
                                        Total
                                    </a>
                                </th> --}}
{{-- <th class="estimates_col_action">
                                    <a href="javascript:void(0)">{{ cleanLang(__('lang.action')) }}</a>
                                </th> --}}
{{-- </tr>
                        </thead>
                        <tbody id="tasks-td-container">
                            @forelse($items as $item)
                                <tr id="item_{{ $item->id }}">
                                    <td>{{ $item->product_name }}</td>
                                    <td>
                                        <span class="qty-view">{{ $item->quantity }}</span>
                                        <input type="number" class="form-control qty-edit d-none" min="1" value="{{ $item->quantity }}">
                                    </td>
                                    <td>₹{{ number_format($item->unit_price, 2) }}</td>
                                    <td>₹{{ number_format($item->total_price, 2) }}</td> --}}

{{-- <td>
                                        <span class="list-table-action dropdown font-size-inherit">
                                            <!--[edit]-->
                                            <button type="button" title="edit"
                                                class="data-toggle-action-tooltip btn btn-outline-info btn-sm productEditBtn"
                                                data-id="{{ $item->id }}">
                                                <i class="ti-new-window"></i>
                                            </button>
                                            <!-- Save button -->
                                            <button type="button"
                                                class="btn btn-success btn-circle btn-sm productSaveBtn d-none"
                                                data-id="{{ $item->id }}">
                                                ✓
                                            </button>

                                            <!-- Cancel button -->
                                            <button type="button"
                                                class="btn btn-secondary btn-circle btn-sm productCancelBtn d-none"
                                                data-id="{{ $item->id }}">
                                                ✕
                                            </button>
                                            <!--[delete]-->
                                            <button type="button" title="{{ cleanLang(__('lang.delete')) }}"
                                                class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm productDeleteBtn"
                                                data-id="{{ $item->id }}">
                                                <i class="sl-icon-trash"></i>
                                            </button>
                                        </span>
                                    </td> --}}
{{-- </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div> --}}
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive list-table-wrapper">
                    <table id="tasks-list-table" class="table m-t-0 m-b-0 table-hover no-wrap contact-list"
                        data-page-size="10" data-url="" data-type="form" data-ajax-type="post"
                        data-form-id="tasks-list-table">
                        <thead>
                            <tr>
                                <th class="estimates_col_id"><a class="js-ajax-ux-request js-list-sorting"
                                        id="sort_bill_estimateid" href="javascript:void(0)" data-url="">
                                        Product Name
                                    </a>
                                </th>
                                <th class="estimates_col_id1"><a class="js-ajax-ux-request js-list-sorting"
                                        id="sort_bill_estimateid1" href="javascript:void(0)" data-url="">
                                        UOM
                                    </a>
                                </th>
                                <th class="estimates_col_date">
                                    <a class="js-ajax-ux-request js-list-sorting" id="sort_bill_date"
                                        href="javascript:void(0)" data-url="">
                                        Qty
                                    </a>
                                </th>
                                <th class="estimates_col_created_by"><a class="js-ajax-ux-request js-list-sorting"
                                        id="sort_created_by" href="javascript:void(0)" data-url="">
                                        Rate
                                    </a>
                                </th>

                                <th class="estimates_col_amount">
                                    <a class="js-ajax-ux-request js-list-sorting" id="sort_bill_final_amount"
                                        href="javascript:void(0)" data-url="">
                                        Total
                                    </a>
                                </th>
                                <th class="estimates_col_action">
                                    <a href="javascript:void(0)">{{ cleanLang(__('lang.action')) }}</a>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="tasks-td-container">
                            @forelse($items as $item)
                                <tr id="item_{{ $item->id }}">
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->uom }}</td>
                                    <td>
                                        <span class="qty-view">{{ $item->quantity }}</span>
                                        <input type="number" class="form-control qty-edit d-none" min="1"
                                            value="{{ $item->quantity }}">
                                    </td>
                                    <td>₹{{ number_format($item->unit_price, 2) }}</td>


                                    <td>₹{{ number_format($item->unit_price * $item->quantity, 2) }}</td>

                                    <td>
                                        <span class="list-table-action dropdown font-size-inherit">
                                            @can('permission', '3008')
                                                <!--[edit]-->
                                                <button type="button" title="edit"
                                                    class="data-toggle-action-tooltip btn btn-outline-info btn-sm productEditBtn"
                                                    data-id="{{ $item->id }}">
                                                    <i class="sl-icon-note"></i>
                                                </button>
                                            @endcan
                                            {{-- <button type="button" title="edit" id="globalAddButton"
                                                class="data-toggle-action-tooltip btn btn-outline-info btn-sm "
                                                data-modal-type="products"
                                                data-quotation-id="{{ $page['saleorder_id'] ?? $item->saleorder_id }}">
                                                <i class="sl-icon-note"></i>
                                            </button> --}}

                                            <!-- Save button -->
                                            <button type="button"
                                                class="btn btn-success btn-circle btn-sm productSaveBtn d-none"
                                                data-id="{{ $item->id }}">
                                                ✓
                                            </button>

                                            <!-- Cancel button -->
                                            <button type="button"
                                                class="btn btn-secondary btn-circle btn-sm productCancelBtn d-none"
                                                data-id="{{ $item->id }}">
                                                ✕
                                            </button>
                                            <!--[delete]-->
                                            @can('permission', '3009')
                                                <button type="button" title="{{ cleanLang(__('lang.delete')) }}"
                                                    class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm saleProductDeleteBtn"
                                                    data-id="{{ $item->id }}">
                                                    <i class="sl-icon-trash"></i>
                                                </button>
                                            @endcan
                                            {{-- <button type="button" title="delete" id="globalAddButton"
                                                class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm "
                                                data-modal-type="products"
                                                data-quotation-id="{{ $page['quotation_id'] ?? $item->quotation_id }}">
                                                <i class="sl-icon-trash"></i>

                                            </button> --}}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-right"><b>Sub Total</b></td>
                                <td colspan="3">₹{{ number_format($summary['subtotal'], 2) }}</td>
                            </tr>

                            @if ($summary['tax_type'] === 'CGST_SGST')
                                <tr>
                                    <td colspan="4" class="text-right"><b>CGST</b></td>
                                    <td colspan="3">₹{{ number_format($summary['cgst'], 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-right"><b>SGST</b></td>
                                    <td colspan="3">₹{{ number_format($summary['sgst'], 2) }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="4" class="text-right"><b>IGST</b></td>
                                    <td colspan="3">₹{{ number_format($summary['igst'], 2) }}</td>
                                </tr>
                            @endif

                            <tr>
                                <td colspan="4" class="text-right"><b>Grand Total</b></td>
                                <td colspan="3"><b>₹{{ number_format($summary['grand_total'], 2) }}</b></td>
                            </tr>
                        </tfoot>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- @if (session('quotation_revised'))
    <div class="alert alert-success">
        {{ session('quotation_revised')['message'] }}
    </div>

    <script type="text/javascript">
        var newQuotationUrl = "{{ session('quotation_revised')['url'] }}";

        setTimeout(function() {
            window.location.href = newQuotationUrl;
        }, 3000);
    </script>

    @php
        session()->forget('quotation_revised');
    @endphp
@endif --}}
