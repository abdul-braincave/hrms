@extends('layout.wrapper')

@section('content')
    @php
        $scoList = [
            [
                'id' => 'SCO-001',
                'vendor' => 'ABC Heat Treaters',
                'process' => 'Heat Treatment',
                'status' => 'Pending Issue',
                'expected_date' => '2025-08-15',
            ],
            [
                'id' => 'SCO-002',
                'vendor' => 'XYZ Assemblies',
                'process' => 'Assembly',
                'status' => 'In Process',
                'expected_date' => '2025-08-18',
            ],
            [
                'id' => 'SCO-003',
                'vendor' => 'LMN Coatings',
                'process' => 'Painting',
                'status' => 'Completed',
                'expected_date' => '2025-08-10',
            ],
        ];
    @endphp

    <div class="card shadow" id="tableCard">
        <div class="d-flex justify-content-end m-2">
            <button class="btn btn-info" id="ScoFormOpen">
                New
            </button>
        </div>
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead class="table-light text-dark">
                    <tr>
                        <th>SCO No.</th>
                        <th>Vendor</th>
                        <th>Process</th>
                        <th>Status</th>
                        <th>Expected Completion</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($scoList as $sco)
                        <tr class="status-{{ strtolower(str_replace(' ', '', $sco['status'])) }}">
                            <td>{{ $sco['id'] }}</td>
                            <td>{{ $sco['vendor'] }}</td>
                            <td>{{ $sco['process'] }}</td>
                            <td>{{ $sco['status'] }}</td>
                            <td>{{ $sco['expected_date'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- Add SCO Modal -->
    <div class="card shadow d-none" id="ScoForm">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row ">
                    <button class="btn btn-info mr-2" type="submit">Confirm</button>
                    <button class="btn btn-secondary" type="button" id="ScoFormClose">Cancel</button>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="d-flex my-2">
                            <label class="form-label">Reference MO/Sales Order</label>
                            <input type="text" name="reference" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex my-2">
                            <label class="form-label">Vendor Name</label>
                            <input type="text" name="vendor" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex my-2">
                            <label class="form-label">Subcontracting Process</label>
                            <input type="text" name="process" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="d-flex my-2">
                            <label class="form-label">Expected Completion Date</label>
                            <input type="date" name="expected_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex my-2">
                            <label class="form-label">Cost Per Unit</label>
                            <input type="number" step="0.01" name="cost_per_unit" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex my-2">
                            <label class="form-label">Instructions/Remarks</label>
                            <input type="text" name="remarks" class="form-control">
                        </div>
                    </div>

                    <div class="col-12 my-2">
                        <label class="form-label">Materials to Send</label>
                        <table class="table mb-0" id="materialsTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">Material</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-center">UOM</th>
                                    <th class="text-center"> <i class="bi bi-sliders"></i> </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><input type="text" name="material[]" class="form-control"
                                            placeholder="Enter Material"></td>
                                    <td><input type="number" name="qty[]" class="form-control" placeholder="Enter Qty">
                                    </td>
                                    <td><input type="text" name="uom[]" class="form-control" placeholder="Enter UOM">
                                    </td>
                                    <td class="text-center materialDel"><i class="bi bi-trash"></i></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-primary text-center fw-semibold" id="addMaterailBtn"
                                        style="cursor:pointer;">Add new line</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="col-md-3 my-2">
                        <label class="form-label d-block">Attach Instructions/Drawings</label>
                        <div class="border border-2 rounded p-4 text-center bg-light" id="dropFileBox"
                            style="cursor:pointer;">
                            <p class="text-center"><i class="bi bi-cloud-upload fs-1 text-primary"></i></p>
                            <p class="mb-2 text-center">Click to select file</p>
                            <small id="filePreview" class="text-success d-none mt-2"></small>
                        </div>
                        <input type="file" class="d-none" id="dropFile" name="attachment">
                    </div>

                </div>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        // Update the header text dynamically
        $('<h3 class="h3 header-heading">Subcontracting Dashboard</h3>')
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
            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');
            $('#ScoFormOpen').click(function() {
                $('#tableCard').addClass('d-none');
                $('#ScoForm').removeClass('d-none');
            });
            $('#ScoFormClose').click(function() {
                $('#tableCard').removeClass('d-none');
                $('#ScoForm').addClass('d-none');
            });
            $(document).on('click', '.materialDel', function() {
                $(this).closest('tr').fadeOut(500, function() {
                    $(this).remove();
                })
            })
            $('#addMaterailBtn').on('click', function() {
                const row = `
                    <tr>
                        <td><input type="text" name="material[]" class="form-control" placeholder="Enter Material"></td>
                        <td><input type="number" name="qty[]" class="form-control" placeholder="Enter Qty"></td>
                        <td><input type="text" name="uom[]" class="form-control" placeholder="Enter UOM"></td>
                        <td class="text-center materialDel"><i class="bi bi-trash"></i></td>
                    </tr>
                `;
                $('#materialsTable tbody').append(row);
            });

            $('#dropFileBox').on('click', function() {
                $('#dropFile').trigger('click');
            });

            $('#dropFile').on('change', function() {
                const file = this.files[0];
                if (file) {
                    $('#filePreview')
                        .removeClass('d-none text-danger')
                        .addClass('text-success')
                        .text('Selected: ' + file.name);
                } else {
                    $('#filePreview')
                        .removeClass('text-success')
                        .addClass('text-danger')
                        .text('No file selected');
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

        #addMaterailBtn {
            cursor: pointer;
        }

        /*
                                                                        .status-pending {
                                                                            background-color: #ffc107;
                                                                        }

                                                                        .status-inprocess {
                                                                            background-color: #0dcaf0;
                                                                        }

                                                                        .status-completed {
                                                                            background-color: #198754;
                                                                            color: white;
                                                                        }
                                                                        */
        /* input field */
        [type="text"] {
            border: none;
            border-bottom: 2px solid grey;
            background-color: transparent;
        }

        [type="number"] {
            border: none;
            border-bottom: 2px solid grey;
            background-color: transparent;
        }

        input[type="date"] {
            margin-left: 5px;
            background: transparent;
            border: none;
            border-bottom: 2px solid grey;
        }

        select[id="status"],
        select[id="component_status"] {
            background: transparent;
            border: none;
            border-bottom: 2px solid grey;
        }

        /* small table  */
        table th {
            font-size: 0.75;
            font-weight: bold !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100px;
        }

        .table th {
            padding: 0.2rem !important;
        }

        .table td {
            font-size: 0.75rem;
            padding: 0.2rem !important;
        }
    </style>
@endpush
