{{-- billing form --}}
<div id="modal_billing_section" class="modal-section">
    <input type="hidden" id="modal_type" value="billing">
    {{-- <input type="hidden" id="quotation_id" name="quotation_id" value="{{ $billing->quotation_id }}"> --}}
    <input type="hidden" id="quotation_id" name="quotation_id"
        value="{{ $billing->quotation_id ?? $billing->saleorder_id }}">

    <input type="hidden" id="billing_id_modal" name="billing_id" value="{{ $billing->billing_id ?? 0 }}">
    <input type="hidden" id="source" value="{{ $source ?? '' }}">

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" id="billing_name" class="form-control" value="{{ $billing->name ?? '' }}">
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" id="billing_email" class="form-control"
            value="{{ $billing->email ?? '' }}">
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" id="billing_phone" class="form-control"
            value="{{ $billing->phone ?? '' }}">
    </div>
    <div class="form-group">
        <label>Address</label>
        <textarea name="address" id="billing_address" class="form-control">{{ $billing->address ?? '' }}</textarea>
    </div>
    <div class="form-row">
        <div class="form-group col-md-4">
            <label>City</label>
            <input type="text" name="city" id="billing_city" class="form-control"
                value="{{ $billing->city ?? '' }}">
        </div>
        <div class="form-group col-md-4">
            <label>State</label>
            <input type="text" name="state" id="billing_state" class="form-control"
                value="{{ $billing->state ?? '' }}">
        </div>
        <div class="form-group col-md-4">
            <label>Pincode</label>
            <input type="text" name="pincode" id="billing_pincode" class="form-control"
                value="{{ $billing->pincode ?? '' }}">
        </div>
    </div>
    <div class="form-group">
        <label>Country</label>
        <input type="text" name="country" id="billing_country" class="form-control"
            value="{{ $billing->country ?? '' }}">
    </div>
</div>
