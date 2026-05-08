<form id="commonModalForm" method="POST" action="{{ route('quo.billing.update') }}" data-url="{{ route('quo.billing.update') }}" data-ajax-type="POST" data-loading-target="commonModalBody" class="form-horizontal">
    @csrf

    <input type="hidden" name="billing_id" value="{{ $billing->billing_id }}">

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" value="{{ $billing->name }}" class="form-control">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ $billing->email }}" class="form-control">
    </div>

    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="{{ $billing->phone }}" class="form-control">
    </div>

    <div class="form-group">
        <label>Address</label>
        <textarea name="address" class="form-control">{{ $billing->address }}</textarea>
    </div>

    <div class="form-row">
        <div class="form-group col-md-4">
            <label>City</label>
            <input type="text" name="city" value="{{ $billing->city }}" class="form-control">
        </div>
        <div class="form-group col-md-4">
            <label>State</label>
            <input type="text" name="state" value="{{ $billing->state }}" class="form-control">
        </div>
        <div class="form-group col-md-4">
            <label>Pincode</label>
            <input type="text" name="pincode" value="{{ $billing->pincode }}" class="form-control">
        </div>
    </div>

    <div class="form-group">
        <label>Country</label>
        <input type="text" name="country" value="{{ $billing->country }}" class="form-control">
    </div>
</form>
