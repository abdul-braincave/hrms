@extends('layout.wrapper')

@section('title', 'BOM Management')

@section('content')
    <!-- Add/Edit Form -->
    <dic class="card shadow d-none" id="bomForm">
        <div class="card-body">
            <div class="mb-4 ">
                <form action="" id="submitBtn" enctype="multipart/form-data" method="POST">
                    @csrf
                    <!-- Header -->
                    <div class="p-2">
                        <button class="btn btn-info btn-sm" type="submit">Confirm</button>
                        <button class="btn btn-info bg-secondary btn-sm cancelForm" type="button"
                            id="closeBtn">Cancel</button>
                    </div>
                    <!-- Body -->
                    <div class="card-body">
                        <div class="row g-4 mb-4">
                            {{-- <div class="col-md-5 p-2 m-2">
                                <div class="input-group">
                                    <label class="form-label mr-2">BOM ID</label>
                                    <input id="bom_id" name="bom_id" type="text" class="form-control" placeholder="auto generated" readonly>
                                </div>
                            </div> --}}
                            <div class="col-md-6 col-lg-3 p-2 m-2">
                                <div class="input-group">
                                    <label class="form-label mr-2">Product Name / Code</label>
                                    <select name="name" id="" onchange="getuom(this,'add')" class="form-select w-50">
                                        <option value="" selected disabled></option>
                                        @foreach ($product as $prod)
                                            <option value="{{ $prod->product_name }}">{{ $prod->product_name }}</option>
                                        @endforeach
                                    </select>
                                    {{-- <input id="name" type="text" class="form-control"
                                        placeholder="Search product"> --}}
                                </div>
                            </div>
                            <div class="col-md-3 p-2 m-2">
                                <div class="input-group">
                                    <label class="form-label mr-2">Version</label>
                                    <input id="version" name="version" type="text" class="form-control" placeholder="e.g. 1.0">
                                </div>
                            </div>
                            <div class="col-md-3 p-2 m-2">
                                <div class="input-group">
                                    <label class="form-label mr-2">UOM</label>
                                    <input id="uom" name="uom" type="text" class="form-control bg-light"
                                        placeholder="Auto-filled" readonly>
                                </div>
                            </div>
                            <div class="col-md-3 p-2 m-2">
                                <div class="input-group">
                                    <label class="form-label mr-2">Quantity to Produce</label>
                                    <input id="qty" name="qty" type="number" class="form-control" value="1">
                                </div>
                            </div>
                            <div class="col-md-3 p-2 m-2">
                                <div class="input-group">
                                    <label class="form-label mr-2">Effective From</label>
                                    <input id="effective_from" name="effective_from" type="date" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3 p-2 m-2">
                                <div class="input-group">
                                    <label class="form-label mr-2">Effective To</label>
                                    <input id="effective_to" name="effective_to" type="date" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-5 p-2 m-2">
                                <div class="input-group">
                                    <label class="form-label mr-2">Status</label>
                                    <select id="status" name="status" class="form-select">
                                        <option value="" selected></option>
                                        <option value="draft">Draft</option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 p-2 m-2">
                                <div class="">
                                    <label class="form-label mr-2">Remarks</label>
                                    <textarea id="remarks" class="form-control" rows="2" name="remark"></textarea>
                                </div>
                            </div>
                        </div>

                        <ul class="nav nav-tabs mb-3">
                            <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab"
                                    href="#components">Components</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#workstation">Work
                                    Station</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#misc">Misc</a></li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="components">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Component</th>
                                            <th>Quantity</th>
                                            <th>Unit</th>
                                            {{-- <th><i class="bi bi-sliders"></i></th> --}}
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="formComponentList">
                                        <tr>
                                            <td style="color:aqua;cursor:pointer;" id="new_component">Add New line</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="tab-pane fade" id="workstation">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Workstation</th>
                                            <th>Duration</th>
                                            <th>Responsible</th>
                                            <th><i class="bi bi-sliders"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody id="workstationList">
                                        <tr>
                                            <td style="color:aqua;cursor:pointer;" id="form_new_workstation">Add New line
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="tab-pane fade" id="misc">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Description</th>
                                            <th>Value</th>
                                            <th><i class="bi bi-sliders"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody id="miscList">
                                        <tr>
                                            <td style="color:aqua;cursor:pointer;" id="form_new_misc">Add New line</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </dic>



    <!-- Entries List -->
    <div class="card shadow" id="list">
        <div class="d-flex justify-content-end m-2">
            <button id="addNewBtn" class="btn btn-info">New</button>
        </div>
        <div class="card-body">
            <div class="p-2">
                <h2 class="text-xl font-semibold mb-2">BOM Entries</h2>
                <div class="table-responsive">
                    <table id="bomTable" class="table table-striped table-hover table-sm">
                        <thead>
                            <tr>
                                <th>BOM ID</th>
                                <th>Product</th>
                                <th>Version</th>
                                <th>Status</th>
                                <th>Effective From</th>
                                <th>Effective To</th>
                                {{-- <th><i class="bi bi-sliders"></i></th> --}}
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="table_body">
                            {{-- @if($boms->isEmpty())
                                <tr>
                                    <td colspan="7" class="text-center p-4 fw-semibold" style="font-weight: bold; font-size:20px !important;">No BOM entries found.</td>
                                </tr>
                            @else --}}
                                @foreach ($boms as $bom)
                                <tr>
                                    <td>{{$bom->bom_id}}</td>
                                    <td>{{ucfirst($bom->name)}}</td>
                                    <td>{{$bom->version}}</td>
                                    <td>{{ucfirst($bom->status)}}</td>
                                    <td>{{$bom->effective_from}}</td>
                                    <td>{{$bom->effective_to}}</td>
                                    <td class="d-flex">
                                        <button class="btn-outline-primary m-1 editBtn" onclick="editdom(`{{$bom->id}}`)"> <i class="bi bi-pencil"></i></button>
                                        <button class="btn-outline-danger m-1" onclick="deletebom(`{{$bom->id}}`)"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                                @endforeach
                            {{-- @endif --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Bom Modal --}}
    <div class="modal fade" id="editBomModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Edit BOM</h5>
                    <button type="button" class="btn-close btn-danger" data-bs-dismiss="modal">Close</button>
                </div>

                <form id="editBomForm">
                    @csrf
                    @method('PUT')

                    <input type="hidden" id="edit_bom_id" value="">

                    <div class="modal-body">

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="edit_name">Product</label>
                                {{-- <input type="text" id="edit_name" class="form-control" readonly> --}}
                                <label class="form-label mr-2">Product Name / Code</label>
                                <select name="edit_name" id="edit_name" onchange="getuom(this,'edit')" class="form-select w-50">
                                    {{-- <option value="" selected disabled></option> --}}
                                    @foreach ($product as $prod)
                                        <option value="{{ $prod->product_name }}">{{ $prod->product_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <div class="input-group">
                                    <label class="form-label mr-2">UOM</label>
                                    <input id="edit_uom" name="edit_uom" type="text" class="form-control bg-light"
                                        placeholder="Auto-filled" readonly>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label>Version</label>
                                <input type="text" id="edit_version" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label>Status</label>
                                <select id="edit_status" class="form-select">
                                    <option value="draft">Draft</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label>Effective From</label>
                                <input type="date" id="edit_effective_from" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label>Effective To</label>
                                <input type="date" id="edit_effective_to" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label>Quantity</label>
                                <input type="number" id="edit_qty" class="form-control">
                            </div>
                        </div>

                        <hr>

                        <h6 style="font-weight: bold;">Components</h6>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Component</th>
                                    <th>Qty</th>
                                    <th>Unit</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="editComponentList">
                                    <tr>
                                        <td colspan="4" style="color:aqua;cursor:pointer;" id="edit_new_component">
                                            Add New line
                                        </td>
                                    </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update BOM</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    {{-- Edit BOM Modal Ends --}}

@endsection
@push('styles')
    <style>
        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }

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

        [type="text"] {
            border: none;
            border-bottom: 2px solid black;
            background-color: transparent;
            /* width: 10px !important; */
        }

        [type="number"] {
            border: none;
            border-bottom: 2px solid black;
            background-color: transparent;
            /* width: 10px !important; */
        }

        input[type="date"] {
            margin-left: 5px;
            background: transparent;
            border: none;
            border-bottom: 2px solid black;
        }

        select[id="status"] {
            background: transparent;
            border: none;
            border-bottom: 2px solid black;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        // Update the header text dynamically
        $('<h3 class="h3 header-heading">Bill of Materials (BOM)</h3>')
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

        const Toast = Swal.mixin({
            toast: true,
            position: 'top',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });


        $(document).ready(function () {
            $('#bomTable').DataTable({
                language: {
                    emptyTable: "No BOM entries found."
                }
            });
        });

        $(document).ready(function() {
            const form = $('#bomForm');

            $('#closeBtn').click(function() {
                $('#list').removeClass('d-none');
                form.addClass('d-none');
                clearForm();
            });
            // Add New BOM
            $('#addNewBtn').on('click', function() {
                $('#list').addClass('d-none');
                form.removeClass('d-none');
                $('#formTitle').text("Add New BOM");
                clearForm();
            });

            // Edit BOM
            // $('.editBtn').on('click', function() {
            //     $('#list').addClass('d-none');
            //     form.removeClass('d-none');
            //     $('#formTitle').text("Edit BOM");

            //     // Dummy example: pre-fill form with row data
            //     const $row = $(this).closest('tr').children();
            //     $('#bom_id').val($row.eq(0).text());
            //     $('#name').val($row.eq(1).text());
            //     $('#version').val($row.eq(2).text());
            //     $('#status').val($row.eq(3).text());
            //     $('#effFrom').val($row.eq(4).text());
            //     $('#effTo').val($row.eq(5).text());
            // });

            // Clear form
            // function clearForm() {
            //     $('#bomForm').find('input, textarea, select').val('');
            // }
            // $('').click(function() {
            //     $(this).closest('tr').fadeOut(500, function() {
            //         $(this).remove();
            //     })
            // });
            // add new line feature
            function addEditableRow(listId, columns, type) {
                let inputs = columns.map(c =>
                    `<td><input type="text" name="${c}" class="form-control" placeholder="${c}"></td>`).join('');
                let formRow = `
                    <tr>
                        ${inputs}
                        <td>
                            <button class="btn btn-primary m-1 ${type}_submit"><i class="bi bi-check-square"></i></button>
                            <button class="btn btn-danger m-1 ${type}_close"><i class="bi bi-x-square"></i></button>
                        </td>
                    </tr>`;
                $(`#${listId} tr:last`).before(formRow);
            }
            // component
            $('#new_component').on('click', function() {
                addEditableRow('formComponentList', ['component', 'qty', 'unit'],
                    'component');
            });

            $(document).on('click', '.component_close', function() {
                $(this).closest('tr').remove();
            });

            // $(document).on('click', '.component_submit', function() {
            //     const currentRow = $(this).closest('tr');
            //     const rowData = {};
            //     currentRow.find('input').each(function() {
            //         rowData[$(this).attr('name')] = $(this).val();
            //     });
            //     let row = `
            //         <tr>
            //             <td>${rowData['component']}
            //                 <input type="hidden" name="components[][component]" value="${rowData['component']}">
            //             </td>
            //             <td>${rowData['qty']}
            //                 <input type="hidden" name="components[][qty]" value="${rowData['qty']}">
            //             </td>
            //             <td>${rowData['unit']}
            //                 <input type="hidden" name="components[][unit]" value="${rowData['unit']}">
            //             </td>
            //             <td class="bom_delete"><i class="bi bi-trash" ></i></td>
            //         </tr>`;
            //     currentRow.replaceWith(row);
            // });

            let componentIndex = 1;

        $(document).on('click', '.component_submit', function (e) {
                e.preventDefault();

                const currentRow = $(this).closest('tr');

                const component = currentRow.find('input[name="component"]').val().trim();
                const qty       = currentRow.find('input[name="qty"]').val().trim();
                const unit      = currentRow.find('input[name="unit"]').val().trim();

                // Validation
                if (!component) {
                    Toast.fire({ icon: 'error', title: 'Component is required' });
                    currentRow.find('input[name="component"]').focus();
                    return;
                }

                if (!qty) {
                    Toast.fire({ icon: 'error', title: 'Quantity is required' });
                    currentRow.find('input[name="qty"]').focus();
                    return;
                }

                if (!unit) {
                    Toast.fire({ icon: 'error', title: 'Unit is required' });
                    currentRow.find('input[name="unit"]').focus();
                    return;
                }

                // Use fixed index per row
                const index = componentIndex++;

                let row = `
                    <tr data-index="${index}">
                        <td>
                            ${component}
                            <input type="hidden" name="components[${index}][component]" value="${component}">
                        </td>
                        <td>
                            ${qty}
                            <input type="hidden" name="components[${index}][qty]" value="${qty}">
                        </td>
                        <td>
                            ${unit}
                            <input type="hidden" name="components[${index}][unit]" value="${unit}">
                        </td>
                        <td class="bom_delete"><i class="bi bi-trash"></i></td>
                    </tr>`;

                currentRow.replaceWith(row);
            });

            // workstation
            $('#form_new_workstation').on('click', function() {
                addEditableRow('workstationList', ['workstation', 'duration', 'responsible'],
                    'workstation');
            });
            $(document).on('click', '.workstation_close', function() {
                $(this).closest('tr').remove();
            });
            $(document).on('click', '.workstation_submit', function() {
                const currentRow = $(this).closest('tr');
                const rowData = {};
                currentRow.find('input').each(function() {
                    rowData[$(this).attr('name')] = $(this).val();
                });
                let row = `
                <tr>
                    <td>${rowData['workstation']}</td>
                    <td>${rowData['duration']}</td>
                    <td>${rowData['responsible']}</td>
                    <td><span class="badge bg-success">Assigned</span></td>
                </tr>`;
                currentRow.replaceWith(row);
            });
            // misc
            $('#form_new_misc').on('click', function() {
                addEditableRow('miscList', ['description', 'value'], 'misc');
            });

            $(document).on('click', '.misc_close', function() {
                $(this).closest('tr').remove();
            });

            $(document).on('click', '.misc_submit', function() {
                const currentRow = $(this).closest('tr');
                const rowData = {};
                currentRow.find('input').each(function() {
                    rowData[$(this).attr('name')] = $(this).val();
                });
                let row = `
                <tr>
                    <td>${rowData['description']}</td>
                    <td>${rowData['value']}</td>
                    <td><span class="badge bg-info">Saved</span></td>
                </tr>`;
                currentRow.replaceWith(row);
            });

            $(document).on('click', '.bom_delete', function() {
                $(this).closest('tr').remove();
            });
        });

        function getuom(sel,action) {
            var product_id = sel.value;
            // AJAX request to fetch UOM based on product_id
            $.ajax({
                url: '/bom/get-uom/' + product_id, // Adjust URL as needed
                method: 'GET',
                success: function(response) {
                    // Assuming response contains the UOM
                    if(action === 'edit'){
                        $('#edit_uom').val(response.uom);
                    }
                    else
                    {
                        $('#uom').val(response.uom);
                    }
                },
                error: function() {
                    alert('Error fetching UOM');
                }
            });
        }

        $('#submitBtn').submit(function (e) {
            e.preventDefault();

            $.ajax({
                type: "post",
                url: "{{ route('bom.store') }}",
                data: $(this).serialize(),
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                dataType: "JSON",
                success: function (response) {
                    if(response.success)
                    {
                        Swal.fire({
                            toast: true,
                            icon: 'success',
                            title: 'BOM saved successfully',
                            position: 'top',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    }
                    // Optionally, you can reset the form or redirect
                    // $('#bomForm').addClass('d-none');
                    // $('#list').removeClass('d-none');
                },
                error: function(xhr) {
                    Swal.fire({
                        toast: true,
                        icon: 'error',
                        title: xhr.responseJSON.message,
                        position: 'top',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            });
        });

        // function generateBomId() {
        //     const timestamp = Date.now();
        //     const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
        //     return `BOM-${random}`;
        // }

        // $(document).ready(function() {
        //     $('#bom_id').val(generateBomId());
        // });

        // function editdom(id) {
        //     const form = $('#bomForm');

        //     $('#list').addClass('d-none');
        //     form.removeClass('d-none');
        //     $('#formTitle').text("Edit BOM");

        //     // AJAX request to fetch BOM data by ID
        //     $.ajax({
        //         url: '/bom/' + id + '/edit', // Adjust URL as needed
        //         method: 'GET',
        //         success: function(response) {
        //             console.log(response);

        //             // $('#bomForm').find('input, textarea, select').val('');
        //             // Assuming response contains the BOM data
        //             // $('#bom_id').val(response.bom_id);
        //             // $('#name').val(response.name);
        //             $('#version').val(response.version);
        //             $('#status').val(response.status);
        //             $('#effective_from').val(response.effective_from);
        //             $('#effective_to').val(response.effective_to);
        //             $('#qty').val(response.qty);
        //             // $('#remarks').val(response.remark);
        //             // Populate components, workstations, misc as needed
        //         },
        //         error: function() {
        //             alert('Error fetching BOM data');
        //         }
        //     });
        // }

        let editComponentIndex = 1;

        function loadEditComponents(components) {
            let rows = '';

            Object.keys(components).forEach(key => {
                const c = components[key];

                rows += `
                    <tr data-index="${editComponentIndex}">
                        <td>
                            <input type="text" class="form-control"
                                name="components[${editComponentIndex}][component]"
                                value="${c.components}" placeholder="Add Component">
                        </td>
                        <td>
                            <input type="number" class="form-control"
                                name="components[${editComponentIndex}][qty]"
                                value="${c.qty}" placeholder="Add Qty">
                        </td>
                        <td>
                            <input type="text" class="form-control"
                                name="components[${editComponentIndex}][unit]"
                                value="${c.unit}" placeholder="Add Unit">
                        </td>
                        <td>
                            <button class="btn btn-danger btn-sm edit_component_delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;

                editComponentIndex++;
            });

            rows += `
                <tr>
                    <td colspan="4" style="color:aqua;cursor:pointer;" id="edit_new_component">
                        Add New line
                    </td>
                </tr>
            `;

            $('#editComponentList').html(rows);
        }

        $(document).on('click', '#edit_new_component', function () {

            let row = `
                <tr data-index="${editComponentIndex}">
                    <td>
                        <input type="text" class="form-control"
                            name="components[${editComponentIndex}][component]" placeholder="Add Component">
                    </td>
                    <td>
                        <input type="number" class="form-control"
                            name="components[${editComponentIndex}][qty]" placeholder="Add Qty">
                    </td>
                    <td>
                        <input type="text" class="form-control"
                            name="components[${editComponentIndex}][unit]" placeholder="Add Unit">
                    </td>
                    <td>
                        <button class="btn btn-danger btn-sm edit_component_delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $('#editComponentList tr:last').before(row);
            editComponentIndex++;
        });

        $(document).on('click', '.edit_component_delete', function () {
            $(this).closest('tr').remove();
        });

        function editdom(id) {

            $.ajax({
                url: `/bom/${id}/edit`,
                type: 'GET',
                success: function (res) {
                    let bomData = res.data;

                    // basic fields
                    $('#edit_bom_id').val(bomData.id);
                    $('#edit_name').val(bomData.name);
                    $('#edit_version').val(bomData.version);
                    $('#edit_status').val(bomData.status);
                    $('#edit_effective_from').val(bomData.effective_from);
                    $('#edit_effective_to').val(bomData.effective_to);
                    $('#edit_qty').val(bomData.qty);
                    $('#edit_uom').val(bomData.uom);

                    loadEditComponents(res.components);

                    // components
                    // let rows = '';
                    // res.components.forEach(c => {
                    //     rows += `
                    //         <tr>
                    //             <td>${c.components}</td>
                    //             <td>${c.qty}</td>
                    //             <td>${c.unit}</td>
                    //         </tr>`;
                    // });

                    // $('#editComponentList').html(rows);

                    // show modal
                    new bootstrap.Modal(document.getElementById('editBomModal')).show();
                },
                error: function () {
                    Swal.fire({
                        toast: true,
                        icon: 'error',
                        title: 'Error fetching BOM data',
                        position: 'top',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            });
        }


        // $('#editBomForm').submit(function (e) {
        //     e.preventDefault();

        //     const id = $('#edit_bom_id').val();

        //     $.ajax({
        //         url: `/bom/${id}/update`,
        //         type: 'PUT',
        //         data: {
        //             _token: '{{ csrf_token() }}',
        //             name: $('#edit_name').val(),
        //             version: $('#edit_version').val(),
        //             status: $('#edit_status').val(),
        //             effective_from: $('#edit_effective_from').val(),
        //             effective_to: $('#edit_effective_to').val(),
        //             qty: $('#edit_qty').val(),
        //             uom: $('#edit_uom').val(),
        //         },
        //         success: function () {
        //             Swal.fire({
        //                     toast: true,
        //                     icon: 'success',
        //                     title: 'BOM updated successfully',
        //                     position: 'top',
        //                     showConfirmButton: false,
        //                     timer: 3000,
        //                     timerProgressBar: true
        //                 });
        //                 setTimeout(() => {
        //                     location.reload();
        //                 }, 1500);
        //         },
        //         error: function (xhr) {
        //             Swal.fire({
        //                 toast: true,
        //                 icon: 'error',
        //                 title: xhr.responseJSON.message,
        //                 position: 'top',
        //                 showConfirmButton: false,
        //                 timer: 3000,
        //                 timerProgressBar: true
        //             });
        //         }
        //     });
        // });

        $('#editBomForm').submit(function (e) {
            e.preventDefault();

            const id = $('#edit_bom_id').val();

            // Build components object from rows in the editComponentList
            const components = {};
            $('#editComponentList tr').each(function () {
                const $tr = $(this);
                const index = $tr.data('index');

                // skip rows without a data-index (like the "Add New line" row)
                if (typeof index === 'undefined' || index === null) return;

                // Try to read inputs by explicit name first, otherwise fallback to inputs order
                const compInput = $tr.find(`input[name="components[${index}][component]"]`);
                const qtyInput  = $tr.find(`input[name="components[${index}][qty]"]`);
                const unitInput = $tr.find(`input[name="components[${index}][unit]"]`);

                const component = compInput.length ? compInput.val().trim() : ($tr.find('input').eq(0).val() || '').trim();
                const qty       = qtyInput.length  ? qtyInput.val().trim()  : ($tr.find('input').eq(1).val() || '').trim();
                const unit      = unitInput.length ? unitInput.val().trim() : ($tr.find('input').eq(2).val() || '').trim();

                // Optionally you can skip empty rows; here we include only rows with at least component & qty & unit
                if (!component && !qty && !unit) {
                    return;
                }

                components[index] = {
                    component: component,
                    qty: qty,
                    unit: unit
                };
            });

            // Optional client-side validation: ensure at least one component exists
            if ($.isEmptyObject(components)) {
                Swal.fire({
                    toast: true,
                    icon: 'error',
                    title: 'Please add at least one component',
                    position: 'top',
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true
                });
                return;
            }

            // Build payload
            const payload = {
                _token: '{{ csrf_token() }}',
                name: $('#edit_name').val(),
                version: $('#edit_version').val(),
                status: $('#edit_status').val(),
                effective_from: $('#edit_effective_from').val(),
                effective_to: $('#edit_effective_to').val(),
                qty: $('#edit_qty').val(),
                uom: $('#edit_uom').val(),
                // attach components object
                components: components
            };

            $.ajax({
                url: `/bom/${id}/update`,
                type: 'PUT',
                data: payload,
                success: function () {
                    Swal.fire({
                        toast: true,
                        icon: 'success',
                        title: 'BOM updated successfully',
                        position: 'top',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                },
                error: function (xhr) {
                    Swal.fire({
                        toast: true,
                        icon: 'error',
                        title: xhr.responseJSON?.message || 'Update failed',
                        position: 'top',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            });
        });

        function deletebom(id) {
            Swal.fire({
                toast: true,
                icon: 'question',
                position:'top',
                title: "Are you sure you want to delete this BOM Entry?",
                showDenyButton: true,
                showCancelButton: false,
                confirmButtonText: "Yes",
                denyButtonText: `No`
                }).then((result) => {
                if (result.isConfirmed) {
                        $.ajax({
                        url: '/bom/'+id+'/delete', // Adjust URL as needed
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            Swal.fire({
                                toast: true,
                                icon: 'success',
                                title: 'BOM deleted successfully',
                                position: 'top',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true
                            });
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        },
                        error: function() {
                            Swal.fire({
                                toast: true,
                                icon: 'error',
                                title: 'Error deleting BOM',
                                position: 'top',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true
                            });
                        }
                    });
                }
                // else if (result.isDenied) {
                //     Swal.fire("Changes are not saved", "", "info");
                // }
            });
        }
    </script>
@endpush
