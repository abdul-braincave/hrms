<!--CRUMBS CONTAINER (RIGHT)-->
<div class="col-md-12  col-lg-6 align-self-center text-right parent-page-actions p-b-9" id="list-page-actions-container">
    <div id="list-page-actions">
        <!--edit (nb: the second condition is needed for timeline [right actions nav] replacement-->
        {{-- @if (auth()->user()->role->role_clients >= 2) --}}
        <span class="dropdown">

            {{-- ------------------------------------ testing new button--------------------------------------------------------------------- --}}
            @can('permission', '3006')
                <!-- Add to pages.quo.components.misc.actions (or wherever actions blade is) -->
                <button id="salePdfPreviewBtn" title="View Pdf"
                    class="data-toggle-tooltip list-actions-button btn btn-page-actions waves-effect waves-dark"
                    data-quotation-id="{{ $page['saleorder_id'] ?? 0 }}">
                    <i class="ti-receipt"></i>
                </button>
            @endcan
            @can('permission', '3006')
                {{-- <a id="salePdfDownloadBtn" title="Download Pdf"
                class="data-toggle-tooltip list-actions-button btn btn-page-actions waves-effect waves-dark"
                href="{{ route('sale_order.pdf.download', ['id' => $page['saleorder_id'] ?? 0]) }}" target="_blank">
                <i class="mdi mdi-download"></i>
            </a> --}}
                @if ($saleorder->status == 'accepted')
                    <a id="salePdfDownloadBtn" title="Download Pdf"
                        class="data-toggle-tooltip list-actions-button btn btn-page-actions waves-effect waves-dark"
                        href="{{ url('/sale-order/' . ($page['saleorder_id'] ?? 0) . '/pdf/download') }}" target="_blank">
                        <i class="mdi mdi-download"></i>
                    </a>
                @endif
            @endcan
            {{-- ------------------------------------ testing new button ends--------------------------------------------------------------------- --}}

        </span>


        {{-- <button id="globalAddButton" class="btn btn-danger btn-add-circle" data-modal-type="products"
            data-quotation-id="{{ $page['saleorder_id'] ?? 0 }}" title="Add" style="display:none;">
            <i class="ti-plus"></i>
        </button> --}}
        @can('permission', '3007')
            <button id="globalAddButton" class="btn btn-danger btn-add-circle" data-modal-type="products"
                data-source="sales" data-quotation-id="{{ $page['saleorder_id'] ?? 0 }}" title="Add"
                style="display:none;">
                <i class="ti-plus"></i>
            </button>
            <button type="button"
                class="btn btn-danger btn-add-circle  edit-add-modal-button js-ajax-ux-request reset-target-modal-form add-edit-project-button add-edit-project-button-sale"
                data-toggle="modal" data-target="#commonModal"
                data-url="https://upasana-associate.test/projects/create?projectresource_id=&amp;projectresource_type="
                data-loading-target="commonModalBody" data-modal-title="Create A New Project"
                data-action-url="https://upasana-associate.test/projects?projectresource_id=&amp;projectresource_type="
                data-action-method="POST" data-action-ajax-class="" data-action-ajax-loading-target="commonModalBody"
                data-save-button-class="" data-project-progress="0">
                <i class="ti-plus"></i>
            </button>
        @endcan

    </div>
</div>
<script>
    $("body").on("click", ".delete_logo_crm", function() {
        let client_id = $(this).data('id');

        $.ajax({
            url: "{{ route('client.delete_logo') }}",
            type: "get",
            data: {
                client_id
            },
            success: function(res) {
                location.reload();
            }
        })

    })
</script>
