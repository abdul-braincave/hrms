<div class="row">

    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-body p-t-0 p-b-0">
                <div class="row">
                    <div class="col-sm-6">
                        <div>
                            <div class="panel-label p-b-3">Quotation No</div>
                            <div>{{ $quotation->quotation_no }}</div>
                        </div>

                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Quotation Title</div>
                            <div>{{ $quotation->q_title }}</div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Quptation Date</div>
                            <div>{{ runtimeDate($quotation->q_date) }}</div>
                        </div>

                    </div>
                    <div class="col-sm-6">
                        <div>
                            <div class="panel-label p-b-3">{{ cleanLang(__('lang.due_date')) }}</div>
                            <div>{{ runtimeDate($quotation->q_expire_date) }}</div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">{{ cleanLang(__('lang.status')) }}</div>
                            <div><span
                                    class="label {{ runtimeProjectStatusColors($quotation->status, 'label') }}">{{ runtimeLang($quotation->status) }}</span>
                            </div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Quotation Amount</div>
                            <div>
                                ₹{{ !empty($quotation->quotation_amount) ? number_format($quotation->quotation_amount, 2) : '' }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="last-line">
                <hr>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-body p-t-0 p-b-0">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Customer Name</div>
                            <div>{{ $customer->f_name }}</div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Customer Email</div>
                            <div>{{ $customer->u_email }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Customer Phone</div>
                            <div>{{ $customer->client_phone }}</div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Customer Status</div>
                            <div>{{ $customer->client_status }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Customer GST</div>
                            <div>{{ $customer->gst }}</div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="last-line">
                <hr>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-body p-t-0 p-b-0">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Billing Name</div>
                            <div>{{ $billingAddress->name ?? 'N/A' }}</div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Billing Address</div>
                            <div>{{ $billingAddress->address ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Billing City</div>
                            <div>{{ $billingAddress->city ?? 'N/A' }}</div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Billing State</div>
                            <div>{{ $billingAddress->state ?? 'N/A' }}</div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Billing Country</div>
                            <div>{{ $billingAddress->country ?? 'N/A' }}</div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Billing Pincode</div>
                            <div>{{ $billingAddress->pincode ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="last-line">
                <hr>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-body p-t-0 p-b-0">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Shipping Name</div>
                            <div>{{ $shippingAddress->name ?? 'N/A' }}</div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Shipping Address</div>
                            <div>{{ $shippingAddress->address ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Shipping City</div>
                            <div>{{ $shippingAddress->city ?? 'N/A' }}</div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Shipping State</div>
                            <div>{{ $shippingAddress->state ?? 'N/A' }}</div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Shipping Country</div>
                            <div>{{ $shippingAddress->country ?? 'N/A' }}</div>
                        </div>
                        <div class="m-t-20">
                            <div class="panel-label p-b-3">Shipping Pincode</div>
                            <div>{{ $shippingAddress->pincode ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="last-line">
                <hr>
            </div>
        </div>
    </div>

</div>
