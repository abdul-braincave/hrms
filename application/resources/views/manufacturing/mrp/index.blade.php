@extends('layout.wrapper')

@section('content')
    <div class="container-fluid px-4 py-3">

        <h3 class="mb-4">MRP – Create Order</h3>
        <form method="POST" action="">
            @csrf
            {{-- ===== Order Type ===== --}}
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Order Type</h5>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="order_type" id="new_order" value="new"
                            checked>
                        <label class="form-check-label" for="new_order">Create New Manufacturing Order</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="order_type" id="from_sales" value="sales">
                        <label class="form-check-label" for="from_sales">Create from Sales Order</label>
                    </div>
                </div>
            </div>

            {{-- ===== New Manufacturing Order ===== --}}
            <div id="new_form" class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3 h5 ">New Manufacturing Order</h5>
                    <div class="row g-3">
                        <div class="col-md-6 mb-2 d-flex">
                            <label class="form-label">Product Name/Code</label>
                            <input type="text" class="form-control" name="product_name" placeholder="Enter Product Name or Code">
                        </div>
                        <div class="col-md-6 mb-2 d-flex">
                            <label class="form-label">BOM</label>
                            <input type="text" class="form-control" name="bom" placeholder="Auto-fetched based on Product">
                        </div>
                        <div class="col-md-4 mb-2 d-flex">
                            <label class="form-label">Planned Quantity</label>
                            <input type="number" name="qty" class="form-control" min="1" step="any">
                        </div>
                        <div class="col-md-4 mb-2 d-flex">
                            <label class="form-label">UOM</label>
                            <input type="text" name="uom" class="form-control" placeholder="Unit of Measure">
                        </div>
                        <div class="col-md-4 mb-2 d-flex">
                            <label class="form-label mr-2">Production Priority</label>
                            <select class="form-select" name="priority">
                                <option>Low</option>
                                <option>Medium</option>
                                <option>High</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2 d-flex">
                            <label class="form-label">Planned Start Date</label>
                            <input type="date" name="start_date" class="form-control">
                        </div>
                        <div class="col-md-6 mb-2 d-flex">
                            <label class="form-label">Planned End Date</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Remarks / Notes</label>
                            <textarea class="form-control" name="note" rows="2"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== Create from Sales Order ===== --}}
            <div id="sales_form" class="card shadow mb-4 d-none">
                <div class="card-body">
                    <h5 class="card-title mb-3 h5">Create from Sales Order</h5>
                    <div class="row g-3">
                        <div class="col-md-6 mb-2 d-flex">
                            <label class="form-label mr-2">Sales Order Number</label>
                            <select class="form-select" name="order_no">
                                <option value="" disabled selected>Select Sales Order</option>
                                <option>SO-1001</option>
                                <option>SO-1002</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2 d-flex">
                            <label class="form-label">Customer Name</label>
                            <input type="text" name="customer_name" class="form-control" readonly placeholder="Auto-filled">
                        </div>
                        <div class="col-md-6 mb-2 d-flex">
                            <label class="form-label">Required Delivery Date</label>
                            <input type="date" name="delivery_date" class="form-control">
                        </div>
                        <div class="col-md-6 mb-2 d-flex">
                            <label class="form-label mr-2">Select Products</label>
                            <select class="form-select" name="product" aria-label="select Products">
                                <option value="1">Option 1</option>
                                <option value="2">Option 2</option>
                                <option value="3">Option 3</option>
                                <option value="4">Option 4</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-2 d-flex">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="product_name" class="form-control">
                        </div>
                        <div class="col-md-4 mb-2 d-flex">
                            <label class="form-label">Quantity Ordered</label>
                            <input type="number" name="qty" class="form-control">
                        </div>
                        <div class="col-md-4 mb-2 d-flex">
                            <label class="form-label">Available Stock</label>
                            <input type="number" name="stock" class="form-control" readonly>
                        </div>
                        <div class="col-md-4 mb-2 d-flex">
                            <label class="form-label">Required Quantity to Manufacture</label>
                            <input type="number" name="req_qty" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== Common Planning Fields ===== --}}
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title h5 mb-3">Common Planning Fields</h5>
                    <div class="row g-3">
                        <div class="col-md-4 mb-2 d-flex">
                            <label class="form-label">MRP Number</label>
                            <input type="text" name="mrp" class="form-control" placeholder="Auto-generated or enter manually">
                        </div>
                        <div class="col-md-4 mb-2 d-flex">
                            <label class="form-label">MRP Date</label>
                            <input type="date" name="mrp_date" class="form-control">
                        </div>
                        <div class="col-md-4 mb-2 d-flex">
                            <label class="form-label">Production Plant / Location</label>
                            <input type="text" name="location" class="form-control">
                        </div>
                        <div class="col-md-6 mb-2 d-flex">
                            <label class="form-label">Planning Period From</label>
                            <input type="date" name="plan_from" class="form-control">
                        </div>
                        <div class="col-md-6 mb-2 d-flex">
                            <label class="form-label">Planning Period To</label>
                            <input type="date" name="plan_to" class="form-control">
                        </div>
                        <div class="col-md-4  mb-2 d-flex">
                            <label class="form-label mr-2">Status</label>
                            <select class="form-select" name="status">
                                <option>Draft</option>
                                <option>Approved</option>
                                <option>In Progress</option>
                                <option>Completed</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== Buttons ===== --}}
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Generate Requirement Plan</button>
                <button class="btn btn-secondary">Save as Draft</button>
                <button class="btn btn-success">Submit for Approval</button>
                <button class="btn btn-danger">Cancel</button>
            </div>
        </form>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');
        });
        $('input[name="order_type"]').on('change', function() {
            const val = $(this).val();
            $('#new_form').toggleClass('d-none', val !== 'new');
            $('#sales_form').toggleClass('d-none', val !== 'sales');
        });
    </script>
@endpush
@push('styles')
    <style>
        .gap-2{
            gap: 0.5rem;
        }
        /* sidebar hide */
        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }

        [type="text"] {
            border: none;
            border-bottom: 2px solid black;
            background-color: transparent;
            height: 0.51rem;
        }

        [type="number"] {
            border: none;
            border-bottom: 2px solid black;
            background-color: transparent;
        }

        input[type="date"] {
            margin-left: 5px;
            background: transparent;
            border: none;
            border-bottom: 2px solid black;
        }

        select[name="status"],
        select[name="product"],
        select[name="priority"],
        select[name="order_no"] {
            background: transparent;
            border: none;
            border-bottom: 2px solid black;
        }
    </style>
@endpush
