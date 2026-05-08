<!--CRUMBS CONTAINER (RIGHT)-->
<div class="col-md-12  col-lg-6 align-self-center text-right parent-page-actions p-b-9" id="list-page-actions-container">
    <div id="list-page-actions">
        <!--edit (nb: the second condition is needed for timeline [right actions nav] replacement-->
        {{-- @if (auth()->user()->role->role_clients >= 2) --}}
        <span class="dropdown">

            {{-- ------------------------------------ testing new button--------------------------------------------------------------------- --}}

            <!-- Add to pages.quo.components.misc.actions (or wherever actions blade is) -->
            <button id="quoPdfPreviewBtn" title="View Pdf"
                class="data-toggle-tooltip list-actions-button btn btn-page-actions waves-effect waves-dark"
                data-quotation-id="{{ $quotation->quotation_id }}">
                <i class="ti-receipt"></i>
            </button>
            @if ($quotation->status == 'accepted')
                <a id="quoPdfDownloadBtn" title="Download Pdf"
                    class="data-toggle-tooltip list-actions-button btn btn-page-actions waves-effect waves-dark"
                    href="{{ route('quo.pdf.download', ['id' => $quotation->quotation_id ?? 0]) }}" target="_blank">
                    <i class="mdi mdi-download"></i>
                </a>
            @endif
            {{-- ------------------------------------ testing new button ends--------------------------------------------------------------------- --}}

        </span>

        {{--
            <button id="globalAddButton"
                class="btn btn-danger btn-add-circle"
                data-modal-type="products"
                data-quotation-id="{{ $page['quotation_id'] ?? 0 }}"
                title="Add"
                style="display:none;">
                <i class="ti-plus"></i>
            </button> --}}
        @can('permission', '3002')
            <button id="globalAddButton" class="btn btn-danger btn-add-circle" data-modal-type="products"
                data-source="quotation" data-quotation-id="{{ $page['quotation_id'] ?? 0 }}" title="Add"
                style="display:none;">
                <i class="ti-plus"></i>
            </button>


            <button type="button"
                class="btn btn-danger btn-add-circle edit-add-modal-button js-ajax-ux-request reset-target-modal-form d-none"
                data-toggle="modal" data-target="#commonModal"
                data-url="{{ url('quo/create?taskresource_id=' . ($page['quotation_id'] ?? 0) . '&taskresource_type=') }}"
                data-loading-target="commonModalBody" data-modal-title="Quotation"
                data-action-url="{{ url('quo?taskresource_id=' . ($page['quotation_id'] ?? 0) . '&taskresource_type=&count=10') }}"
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
