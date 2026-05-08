<div id="modal_shipping_section" class="modal-section">
    <input type="hidden" id="modal_type" value="shipping">
    <input type="hidden" id="shipping_id_modal" name="shipping_id" value="{{ $shipping->shipping_id ?? 0 }}">
    {{-- <input type="hidden" id="quotation_id" name ="quotation_id" value="{{ $shipping->quotation_id ?? 0 }}"> --}}
    <input type="hidden" id="quotation_id" name="quotation_id"
        value="{{ $shipping->quotation_id ?? ($shipping->saleorder_id ?? 0) }}">

    <input type="hidden" id="shipping_id_modal" name="shipping_id" value="{{ $shipping->shipping_id ?? 0 }}">
    <input type="hidden" id="source" value="{{ $source ?? '' }}">

    <div class="form-group">
        <label>Copy From Billing Address</label>
        <select id="copyBillingToShipping" class="form-control">
            <option value="">-- Select Billing Address --</option>

            @foreach ($billingList as $b)
                <option value="{{ $b->billing_id }}" data-name="{{ $b->name }}" data-email="{{ $b->email }}"
                    data-phone="{{ $b->phone }}" data-address="{{ $b->address }}" data-city="{{ $b->city }}"
                    data-state="{{ $b->state }}" data-pincode="{{ $b->pincode }}"
                    data-country="{{ $b->country }}">
                    {{ $b->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" id="shipping_name" class="form-control"
            value="{{ $shipping->name ?? '' }}">
    </div>
    <!-- same fields as billing -->
    <div class="form-group">
        <label>Address</label>
        <textarea name="address" id="shipping_address" class="form-control">{{ $shipping->address ?? '' }}</textarea>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" id="shipping_email" class="form-control"
            value="{{ $shipping->email ?? '' }}">
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" id="shipping_phone" class="form-control"
            value="{{ $shipping->phone ?? '' }}">
    </div>
    <div class="form-row">
        <div class="form-group col-md-4">
            <label>City</label>
            <input type="text" name="city" id="shipping_city" class="form-control"
                value="{{ $shipping->city ?? '' }}">
        </div>
        <div class="form-group col-md-4">
            <label>State</label>
            <input type="text" name="state" id="shipping_state" class="form-control"
                value="{{ $shipping->state ?? '' }}">
        </div>
        <div class="form-group col-md-4">
            <label>Pincode</label>
            <input type="text" name="pincode" id="shipping_pincode" class="form-control"
                value="{{ $shipping->pincode ?? '' }}">
        </div>
    </div>
    <div class="form-group">
        <label>Country</label>
        <input type="text" name="country" id="shipping_country" class="form-control"
            value="{{ $shipping->country ?? '' }}">
    </div>
</div>
