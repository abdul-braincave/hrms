<!-- Delete Confirmation Modal -->
<!-- Custom Delete Confirmation Modal (jConfirm Style) -->
<div id="deleteBillingModal" class="jc-modal jconfirm-hilight-shake jconfirm-type-red" style="display:none;">
    <div class="jc-backdrop"></div>

    <div class="jc-wrapper">
        <div class="jc-container">
            <div class="jc-box" role="dialog" tabindex="-1">

                <!-- Title -->
                <div class="jc-title">
                    <span class="jc-title-text" id="deleteModalTitle">Delete Item</span>
                    <button type="button" id="deleteBillingClose" class="close text-white">&times;</button>
                </div>

                <!-- Content -->
                <div class="jc-content">
                    <div class="jc-message" id="deleteModalMessage">
                        Are you sure?
                    </div>
                </div>

                <!-- Buttons -->
                <div class="jc-buttons">
                    <button id="deleteBillingCancel" type="button"
                        class="btn btn-sm btn-outline-secondary">
                        Cancel
                    </button>

                    <button id="deleteBillingConfirm" type="button"
                        class="btn btn-sm btn-outline-danger">
                        Continue
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
{{-- <div id="deleteBillingModal" class="modal" style="display:none;">
    <div class="modal-dialog" style="max-width:400px; margin:15vh auto;">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalTitle">Delete Item</h5>
                <button type="button" id="deleteBillingClose" class="close text-white">&times;</button>
            </div>

            <div class="modal-body">
                <p id="deleteModalMessage">Are you sure?</p>
            </div>

            <div class="modal-footer">
                <button id="deleteBillingCancel" class="btn btn-secondary btn-sm">Cancel</button>
                <button id="deleteBillingConfirm" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </div>
    </div>
</div> --}}

<style>
/* #deleteBillingModal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    z-index: 99999999;
} */

/* Wrapper */
.jc-modal {
    position: fixed;
    inset: 0;
    z-index: 99999999;
    font-family: inherit;
}

/* Backdrop */
.jc-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.45);
    animation: jcFadeIn 0.3s ease;
}

/* Centering */
.jc-wrapper {
    position: relative;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Container */
.jc-container {
    width: 100%;
    max-width: 400px;
    padding: 15px;
}

/* Modal box */
.jc-box {
    background: #fff;
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    animation: jcZoomIn 0.3s ease;
}

/* Danger type */
.jc-box-danger .jc-title {
    border-bottom: 1px solid #eee;
}

/* Title */
.jc-title {
    padding: 15px 20px;
    font-size: 16px;
    font-weight: 600;
    color: #dc3545;
}

/* Content */
.jc-content {
    padding: 20px;
    text-align: center;
}

.jc-message {
    font-size: 14px;
    color: #555;
}

/* Buttons */
.jc-buttons {
    padding: 15px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    border-top: 1px solid #eee;
}

/* Animations */
@keyframes jcFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes jcZoomIn {
    from {
        transform: scale(0.95);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

</style>
