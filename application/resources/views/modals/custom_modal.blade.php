{{-- resources/views/modals/custom_modal.blade.php --}}
<style>
/* Backdrop */
#customModalBackdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.66);
    z-index: 1050;
}

/* Modal Wrapper */
#customModal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 1060;
    pointer-events: none; /* enabled on show */
    overflow: hidden;
}

/* Dialog Box */
#customModal .custom-modal-dialog {
    max-width: 900px;
    margin: 5vh auto;
    max-height: 90vh; /* CONSTRAINS total modal height */
    display: flex;
    flex-direction: column;
    pointer-events: auto;
}

/* Modal Content */
#customModal .modal-content {
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow: hidden; /* prevent breaking */
    border-radius: 6px;
}

/* FIX: Scrollable Body */
#customModalBody {
    flex: 1;
    overflow-y: auto;      /* scrolling enabled */
    max-height: 65vh;      /* keeps footer visible */
    padding-right: 8px;    /* avoid scrollbar overlap */
}

/* Footer default hidden */
#customModalFooter {
    display: none;
}
</style>

<!-- Backdrop -->
<div id="customModalBackdrop" aria-hidden="true"></div>

<!-- Custom Modal -->
<div id="customModal" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="custom-modal-dialog">
        <form id="customModalForm" class="form-horizontal" autocomplete="off">
            <div class="modal-content card">

                <!-- HEADER -->
                <div class="modal-header card-header d-flex justify-content-between align-items-center">
                    <h5 id="customModalTitle" class="mb-0"></h5>
                    <button type="button" id="customModalClose" class="close btn btn-sm btn-light">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- SCROLLABLE BODY -->
                <div class="modal-body card-body" id="customModalBody">
                    <div class="text-center text-muted">Loading…</div>
                </div>

                <!-- FIXED FOOTER -->
                <div class="modal-footer card-footer d-flex justify-content-end" id="customModalFooter">
                    <button type="button" id="customModalCloseBtn" class="btn btn-secondary">Close</button>
                    <button type="button" id="customModalSubmit" class="btn btn-danger">Submit</button>
                </div>

            </div>
        </form>
    </div>
</div>
