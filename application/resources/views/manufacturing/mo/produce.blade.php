@extends('layout.wrapper')

@section('title', 'Move Stock')

@section('content')

    <div class="container-fluid py-3">
        <div class="card shadow">
            <div class="d-flex flex-wrap align-items-center m-3">
                {{-- Main Action Buttons --}}
                <button class="btn btn-success mr-2 mb-2" id="moveProductBtn">Move Product</button>
                <button class="btn btn-warning mr-2 mb-2" id="moveScrapBtn">Move Scrap</button>
                <button class="btn btn-secondary mr-2 mb-2" id="cancelBtn">Cancel</button>
            </div>
            <div class="card-body">

                {{-- Tab Navigation --}}
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="add-scrap-tab" data-bs-toggle="tab"
                            data-bs-target="#add-scrap-pane" type="button" role="tab" aria-controls="add-scrap-pane"
                            aria-selected="true"><strong>Add Scrap</strong></button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="move-stock-tab" data-bs-toggle="tab" data-bs-target="#move-stock-pane"
                            type="button" role="tab" aria-controls="move-stock-pane" aria-selected="false"><strong>Move
                                Stock</strong></button>
                    </li>
                </ul>

                {{-- Tab Content --}}
                <div class="tab-content" id="myTabContent">
                    {{-- TAB 1: ADD SCRAP FORM --}}
                    <div class="tab-pane fade show active" id="add-scrap-pane" role="tabpanel"
                        aria-labelledby="add-scrap-tab">
                        <form method="POST" action="{{ route('manufacturing.scrab.store') }}" id="scrabForm"
                            class="pt-3">
                            @csrf
                            <input type="hidden" name="scrab_id" id="scrab_id" value="">
                            <div class="row g-4">
                                {{-- Material Field --}}
                                <div class="col-md-6 my-2">
                                    <div class="d-flex">
                                        <label for="material" class="form-label">Material</label>
                                        <input type="text" id="material" name="material"
                                            class="form-control @error('material') is-invalid @enderror"
                                            value="{{ old('material') }}">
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
                                            value="{{ old('quantity') }}">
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
                                            value="{{ old('uom') }}">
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
                                            value="{{ old('location') }}">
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
                                            value="{{ old('date') }}">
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
                                            @php $currentStatus = old('status', ''); @endphp
                                            <option value="Available for Sale"
                                                @if ($currentStatus == 'Available for Sale') selected @endif>
                                                Available for Sale</option>
                                            <option value="Pending Disposal"
                                                @if ($currentStatus == 'Pending Disposal') selected @endif>
                                                Pending Disposal</option>
                                            <option value="Recycled" @if ($currentStatus == 'Recycled') selected @endif>
                                                Recycled
                                            </option>
                                            <option value="Sold" @if ($currentStatus == 'Sold') selected @endif>Sold
                                            </option>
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
                                        <textarea name="reason" id="reason" class="form-control @error('reason') is-invalid @enderror">{{ old('reason') }}</textarea>
                                    </div>
                                    @error('reason')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- TAB 2: MOVE STOCK FORM --}}
                    <div class="tab-pane fade" id="move-stock-pane" role="tabpanel" aria-labelledby="move-stock-tab">
                        <form method="POST" action="" id="moveStockForm" class="pt-3">
                            {{-- Add appropriate action route for movement --}}
                            @csrf
                            {{-- This hidden input will tell the controller what kind of move it is --}}
                            <input type="hidden" name="movement_type" id="movement_type" value="">
                            <div class="row g-4">
                                {{-- Warehouse Field --}}
                                <div class="col-md-6 my-2">
                                    <div class="d-flex">
                                        <label for="warehouse" class="form-label">Warehouse</label>
                                        <input type="text" id="warehouse" name="warehouse" class="form-control"
                                            placeholder="e.g. Main Warehouse">
                                    </div>
                                </div>

                                {{-- Serial No Field with Barcode functionality --}}
                                <div class="col-md-6 my-2">
                                    <label for="serial_no" class="form-label">Serial No</label>
                                    <div class="input-group">
                                        <input type="text" id="serial_no" name="serial_no" class="form-control"
                                            placeholder="e.g. SN-12345">
                                        <button class="btn btn-outline-secondary" type="button" id="printBarcodeBtn"
                                            title="Print Barcode">
                                            <i class="bi bi-printer-fill"></i>
                                        </button>
                                        <button class="btn btn-outline-secondary" type="button" id="downloadBarcodeBtn"
                                            title="Download Barcode">
                                            <i class="bi bi-download"></i>
                                        </button>
                                    </div>
                                    <div class="mt-2 text-center" id="barcode-display-container" style="display:none;">
                                        <svg id="barcode-svg"></svg>
                                    </div>
                                </div>

                                {{-- Expected Qty Field --}}
                                <div class="col-md-6 my-2">
                                    <div class="d-flex">
                                        <label for="expected_qty" class="form-label">Expected Qty</label>
                                        <input type="number" id="expected_qty" name="expected_qty" class="form-control"
                                            min="0">
                                    </div>
                                </div>

                                {{-- Actual Qty Field --}}
                                <div class="col-md-6 my-2">
                                    <div class="d-flex">
                                        <label for="actual_qty" class="form-label">Actual Qty</label>
                                        <input type="number" id="actual_qty" name="actual_qty" class="form-control"
                                            min="0">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    {{-- Barcode Generation Library --}}
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <script>
        // Set the header text
        $('<h3 class="h3 header-heading">Scrap & Movement</h3>')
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
            // --- General Button Handlers ---
            $('#cancelBtn').click(function() {
                window.history.back();
            });

            $('#scrab_id').val('SID' + Math.random().toString(36).substr(2, 9).toUpperCase());

            // --- Move Stock Form Handlers ---
            $('#moveProductBtn').click(function() {
                $('#movement_type').val('product');
                $('#moveStockForm').submit();
            });

            $('#moveScrapBtn').click(function() {
                $('#movement_type').val('scrap');
                $('#scrabForm').submit();
            });

            const serialNoInput = $('#serial_no');
            const barcodeDisplayContainer = $('#barcode-display-container');
            const barcodeSvg = $('#barcode-svg');

            function generateBarcode() {
                const barcodeValue = serialNoInput.val();
                if (barcodeValue) {
                    try {
                        JsBarcode(barcodeSvg.get(0), barcodeValue, {
                            format: "CODE128",
                            lineColor: "#000",
                            width: 2,
                            height: 60,
                            displayValue: true
                        });
                        barcodeDisplayContainer.show();
                        return true;
                    } catch (e) {
                        console.error("JsBarcode error: ", e);
                        alert('Error generating barcode. Please check the value and try again.');
                        barcodeDisplayContainer.hide();
                        return false;
                    }
                } else {
                    alert('Please enter a value in the serial no field first.');
                    barcodeDisplayContainer.hide();
                    return false;
                }
            }

            // Generate barcode when user stops typing in the serial number field
            let typingTimer;
            serialNoInput.on('keyup', function() {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(generateBarcode, 500);
            });
            serialNoInput.on('keydown', function() {
                clearTimeout(typingTimer);
            });

            // Print Barcode
            $('#printBarcodeBtn').click(function() {
                if (generateBarcode()) {
                    // This creates a clean print window, avoiding issues with external scripts like debug bars.
                    const printWindow = window.open('', 'PRINT', 'height=400,width=600');
                    printWindow.document.write('<html><head><title>Barcode</title></head><body>');
                    printWindow.document.write(barcodeDisplayContainer.html());
                    printWindow.document.write('</body></html>');
                    printWindow.document.close();
                    printWindow.focus();
                    printWindow.print();
                    printWindow.close();
                }
            });

            // Download Barcode
            $('#downloadBarcodeBtn').click(function() {
                if (generateBarcode()) {
                    const svgData = new XMLSerializer().serializeToString(barcodeSvg.get(0));
                    const canvas = document.createElement("canvas");
                    const svgSize = barcodeSvg.get(0).getBoundingClientRect();
                    canvas.width = svgSize.width;
                    canvas.height = svgSize.height;
                    const ctx = canvas.getContext("2d");
                    const img = new Image();
                    img.onload = function() {
                        ctx.drawImage(img, 0, 0);
                        const link = document.createElement("a");
                        link.download = serialNoInput.val() + '.png';
                        link.href = canvas.toDataURL("image/png");
                        link.click();
                    };
                    img.src = "data:image/svg+xml;base64," + btoa(svgData);
                }
            });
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

        /* Unified style for form inputs */
        [type="text"],
        [type="number"],
        input[type="date"],
        select,
        textarea {
            border: none;
            border-bottom: 2px solid grey;
            background-color: transparent;
            border-radius: 0;
            /* Remove default radius */
        }

        [type="text"]:focus,
        [type="number"]:focus,
        input[type="date"]:focus,
        select:focus,
        textarea:focus {
            box-shadow: none;
            border-color: #0dcaf0;
            /* Match info button color on focus */
        }

        /* Style for invalid fields */
        .is-invalid {
            border-bottom: 2px solid #dc3545 !important;
        }

        /* Tab styling */
        .nav-tabs .nav-link {
            border-width: 0 0 2px 0;
            color: #6c757d;
        }

        .nav-tabs .nav-link.active {
            border-color: #0dcaf0;
            color: #000;
        }
    </style>
@endpush
