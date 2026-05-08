{{-- ------------------------------------------------------------------------------------------
| Assuming you pass a `$scrab` variable to the view when editing.
| For a create form, the `$scrab` variable will not be set.
|
| Example in your Controller:
|
| // For CREATE
| public function create() {
|     return view('your-view-path.scrab-form');
| }
|
| // For EDIT
| public function edit(Scrab $scrab) {
|     return view('your-view-path.scrab-form', compact('scrab'));
| }
|
------------------------------------------------------------------------------------------- --}}

@extends('layout.wrapper')

@section('title', isset($scrab) ? 'Edit Scrap' : 'Add Scrap')

@section('content')
    <div class="container-fluid py-3">
        <div class="card shadow">
            <div class="d-flex m-3">
                {{-- The button text is now dynamic --}}
                <button class="btn btn-info mr-2" id="submitBtn">{{ isset($scrab) ? 'Update' : 'Submit' }}</button>
                <button class="btn btn-secondary" id="cancelBtn">Cancel</button>
            </div>
            <div class="card-body">
                {{-- The form action and method are now dynamic to handle both store and update --}}
                <form method="POST"
                    action="{{ isset($scrab) ? route('manufacturing.scrab.update', $scrab->id) : route('manufacturing.scrab.store') }}"
                    id="scrabForm">
                    @csrf
                    {{-- Add the @method directive for spoofing PUT request on edit --}}
                    @if (isset($scrab))
                        @method('PUT')
                    @endif

                    {{-- Set scrab_id from the existing model or leave it empty for JS to fill --}}
                    <input type="hidden" name="scrab_id" id="scrab_id" value="{{ $scrab->scrab_id ?? '' }}">

                    <div class="row g-4">
                        {{-- Product Field --}}
                        <div class="col-md-6 my-2">
                            <div class="d-flex">
                                <label for="product" class="form-label">Product</label>
                                <input type="text" id="product" name="product"
                                    class="form-control @error('product') is-invalid @enderror"
                                    value="{{ old('product', $scrab->product ?? '') }}">
                            </div>
                            @error('product')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Material Field --}}
                        <div class="col-md-6 my-2">
                            <div class="d-flex">
                                <label for="material" class="form-label">Material</label>
                                <input type="text" id="material" name="material"
                                    class="form-control @error('material') is-invalid @enderror"
                                    value="{{ old('material', $scrab->material ?? '') }}">
                            </div>
                            @error('material')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Quantity Field --}}
                        <div class="col-md-3 my-2">
                            <div class="d-flex">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" id="quantity" name="quantity"
                                    class="form-control @error('quantity') is-invalid @enderror" min="1"
                                    value="{{ old('quantity', $scrab->quantity ?? '') }}">
                            </div>
                            @error('quantity')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- UOM Field --}}
                        <div class="col-md-3 my-2">
                            <div class="d-flex">
                                <label for="uom" class="form-label">UOM</label>
                                <input type="text" id="uom" name="uom"
                                    class="form-control @error('uom') is-invalid @enderror"
                                    value="{{ old('uom', $scrab->uom ?? '') }}">
                            </div>
                            @error('uom')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Location Field --}}
                        <div class="col-md-6 my-2">
                            <div class="d-flex">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" id="location" name="location"
                                    class="form-control @error('location') is-invalid @enderror"
                                    value="{{ old('location', $scrab->location ?? '') }}">
                            </div>
                            @error('location')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Date Field --}}
                        <div class="col-md-3 my-2">
                            <div class="d-flex">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" id="date" name="date"
                                    class="form-control @error('date') is-invalid @enderror"
                                    value="{{ old('date', isset($scrab) ? \Carbon\Carbon::parse($scrab->date)->format('Y-m-d') : '') }}">
                            </div>
                            @error('date')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status Field --}}
                        <div class="col-md-6 col-lg-3 my-2">
                            <div class="d-flex">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select id="status" name="status"
                                    class="form-select ml-2 @error('status') is-invalid @enderror">
                                    <option value="" disabled selected>-- Select a Status --</option>
                                    @php
                                        $currentStatus = old('status', $scrab->status ?? '');
                                    @endphp
                                    <option value="Available for Sale" @if ($currentStatus == 'Available for Sale') selected @endif>
                                        Available for Sale</option>
                                    <option value="Pending Disposal" @if ($currentStatus == 'Pending Disposal') selected @endif>
                                        Pending Disposal</option>
                                    <option value="Recycled" @if ($currentStatus == 'Recycled') selected @endif>Recycled
                                    </option>
                                    <option value="Sold" @if ($currentStatus == 'Sold') selected @endif>Sold</option>
                                </select>
                            </div>
                            @error('status')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Reason Field --}}
                        <div class="col-md-12 my-2">
                            <div class="my-2">
                                <label for="reason" class="form-label mr-2">Reason</label>
                                <textarea name="reason" id="reason" class="form-control @error('reason') is-invalid @enderror">{{ old('reason', $scrab->reason ?? '') }}</textarea>
                            </div>
                            @error('reason')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Dynamically set the header text based on the context (add/edit)
        $('<h3 class="h3 header-heading">{{ isset($scrab) ? 'Edit Scrap' : 'Add Scrap' }}</h3>')
            .css({
                'white-space': 'nowrap',
                'overflow': 'hidden',
                'text-overflow': 'ellipsis',
                'max-width': '100%'
            })
            .insertBefore('#header_action');

        $('#toggleSidebar').hide();
        $('.sidebar').hide().removeClass('sidebar');
    </script>
    <script>
        $(document).ready(function() {
            $('#cancelBtn').click(function() {
                window.history.back();
            });

            $('#submitBtn').click(function() {
                $('#scrabForm').submit();
            });

            // Only generate a new random ID if we are on the CREATE form
            @if (!isset($scrab))
                $('#scrab_id').val('SID' + Math.random().toString(36).substr(2, 9).toUpperCase());
            @endif
        });
    </script>
@endpush

@push('styles')
    <style>
        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }

        /* Your existing styles */
        [type="text"],
        [type="number"],
        input[type="date"],
        select[id="status"] {
            border: none;
            border-bottom: 2px solid grey;
            background-color: transparent;
        }

        input[type="date"] {
            margin-left: 5px;
        }

        /* Style for invalid fields */
        .is-invalid {
            border-bottom: 2px solid #dc3545 !important;
            /* Red color for errors */
        }
    </style>
@endpush
