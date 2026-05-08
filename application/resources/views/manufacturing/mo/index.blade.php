@extends('layout.wrapper')

@section('title', 'Manufacturing Orders')

@section('content')

<div id="alertBox" style="display:none;">
    <div id="alertMessage"></div>
</div>

<div class="container-fluid py-3">
    <!-- MO Form (Add / Edit) -->
    <div class="card shadow d-none" id="moForm">
        <div class="card-body">
            <div class="card ">
                <div>
                    <button class="btn btn-info btn-sm " id="submitBtn">Confirm</button>
                    <button class="btn btn-info bg-secondary btn-sm cancelForm">Cancel</button>
                </div>
                <div class="card-body">
                    <div>
                        <form method="POST" id="moFormElement" action="{{route('mo.store')}}">
                            @csrf
                            <input type="hidden" name="mo_id" id="mo_id">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-3 p-2 m-2">
                                    <div class="input-group">
                                        <label class="form-label">MO Number</label>
                                        <input type="text" id="mo_number" name="mo_number" class="form-control"
                                            value="Auto-Generated" readonly>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-3 p-2 m-2">
                                    <div class="input-group">
                                        <label class="form-label">Product</label>
                                        <!-- <input type="text" id="name" name="name" class="form-control"
                                            placeholder="Product to build..."> -->
                                        <select id="name" name="name" class="form-control">
                                            <option value="" selected disabled>select </option>

                                            @foreach($product as $id => $name)
                                            <option value="{{ $name }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-5 col-lg-3 p-2 m-2">
                                    <div class="input-group">
                                        <label class="form-label">Quantity</label>
                                        <input type="number" id="quantity" name="quantity" class="form-control"
                                            min="1" placeholder="e.g., 10">
                                    </div>
                                </div>
                                <div class="col-md-5 col-lg-3 p-2 m-2">
                                    <div class="input-group">
                                        <label class="form-label">UOM</label>
                                        <input type="text" id="uom" name="uom" class="form-control"
                                            placeholder="e.g., Pcs, Kg">
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3 p-2 m-2">
                                    <div class="input-group">
                                        <label class="form-label">Company</label>
                                        <!-- <input type="text" id="company" name="company" class="form-control"> -->
                                        <select id="company" name="company" class="form-control">
                                            <option value="" disabled selected>Select Company</option>

                                            @foreach($companyList as $id => $companyName)
                                            <option value="{{ $id }}">{{ $companyName }}</option>
                                            @endforeach

                                        </select>

                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3 p-2 m-2">
                                    <div class="input-group">
                                        <label class="form-label">Start Date</label>
                                        <input type="date" id="start_date" name="start_date" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3 p-2 m-2">
                                    <div class="input-group">
                                        <label for="status" class="form-label fw-semibold">Status</label>
                                        <select id="status" name="status" class="form-control">
                                            <option value="" selected disabled>select </option>
                                            <option value="draft">Draft</option>
                                            <option value="confirmed">Confirmed</option>
                                            <option value="in-progress">In Progress</option>
                                            <option value="completed">Completed</option>
                                            <option value="cancelled">Cancelled</option>
                                        </select>
                                        <!-- <select id="status" name="status" class="form-select ml-2">
                                            <option value="" selected disabled>Select Status</option>

                                            @foreach($status as $value)
                                                <option value="{{ $value }}">{{ $value }}</option>
                                            @endforeach
                                        </select> -->
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3 p-2 m-2">
                                    <div class="input-group">
                                        <label class="form-label">Component Status</label>
                                        <select id="component_status" name="component_status" class="form-select ml-2">
                                            <option value="" selected disabled> select</option>
                                            <option value="available">Available</option>
                                            <option value="not_available">Not Available</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!-- Tabs inside Form -->
                        <ul class="nav nav-tabs mt-3" id="formTabs">
                            <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab"
                                    href="#form_components">Components</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab"
                                    href="#form_workstation">Workstation</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#form_misc">Misc</a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- Components -->
                            <div class="tab-pane fade show active" id="form_components">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>To Consume</th>
                                            <th>Consumed</th>
                                            <th>Unit</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="formComponentList">
                                        <tr>
                                            <td style="color:aqua;cursor:pointer;" id="form_new_component">Add New
                                                line</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Workstation -->
                            <div class="tab-pane fade" id="form_workstation">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Workstation</th>
                                            <th>Duration</th>
                                            <th>Responsible</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="formWorkstationList">
                                        <tr>
                                            <td style="color:aqua;cursor:pointer;" id="form_new_workstation">Add New
                                                line</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Misc -->
                            <div class="tab-pane fade" id="form_misc">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Description</th>
                                            <th>Value</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="formMiscList">
                                        <tr>
                                            <td style="color:aqua;cursor:pointer;" id="form_new_misc">Add New line
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail View -->
    <div class="card shadow d-none" id="moDetailView">
        <div class="card-body">
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <div class="btn-group header-btn mb-4">
                        <button type="button" class="btn btn-primary active produceAll">Produce All</button>
                        <button type="button" class="btn btn-secondary">Start</button>
                        <button type="button" class="btn btn-secondary">Check availability</button>
                        <a href="{{ URL::TO('bom') }}"><button type="button" class="btn btn-secondary">Reserve
                                Product</button></a>
                        <button type="button" class="btn btn-secondary closeDetail">Cancel</button>
                        <button type="button" class="btn btn-secondary">Replenishment</button>
                    </div>

                    <h1 class="h3 text-dark mb-3" id="detailRef">Manufacturing Order Details</h1>

                    <div class="row g-4 mb-3">
                        <div class="col-md-6">
                            <p><strong>Product:</strong> <span id="detailProduct"></span></p>
                            <p><strong>Quantity:</strong> <span id="detailQty"></span></p>
                            <p><strong>Bill of Material:</strong> <span id="detailBom"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Scheduled Date:</strong> <span id="detailDate"></span></p>
                            <p><strong>Component Status:</strong> <span id="detailCompStatus"></span></p>
                            <p><strong>Responsible:</strong> <span>Mitchell Admin</span></p>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-3">
                        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab"
                                href="#components">Components</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#workstation">Work
                                Station</a>
                        </li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#misc">Misc</a></li>
                    </ul>

                    <div class="tab-content">
                        <!-- ===== Components ===== -->
                        <div class="tab-pane fade show active" id="components">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>To Consume</th>
                                        <th>Consumed</th>
                                        <th>Unit</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="componentList">
                                    <tr>
                                        <td>[FURN_8900] Drawer Black</td>
                                        <td>1.00</td>
                                        <td>0.00</td>
                                        <td>Units</td>
                                        <td><span class="badge bg-danger text-light">Not Available</span></td>
                                    </tr>
                                    <tr>
                                        <td>[FURN_0269] Office Chair Black</td>
                                        <td>1.00</td>
                                        <td>1.00</td>
                                        <td>Units</td>
                                        <td><span class="badge bg-success text-light">Available</span></td>
                                    </tr>
                                    <tr>
                                        <td>[FURN_1118] Corner Desk Left Sit</td>
                                        <td>1.00</td>
                                        <td>1.00</td>
                                        <td>Units</td>
                                        <td><span class="badge bg-success text-light">Available</span></td>
                                    </tr>
                                    <!-- Add new line -->
                                    <tr>
                                        <td style="color:aqua;cursor:pointer;" id="new_component">Add New line</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- ===== Workstation ===== -->
                        <div class="tab-pane fade" id="workstation">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>Workstation</th>
                                        <th>Duration</th>
                                        <th>Responsible</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="detailWorkstationList">
                                    <!-- Example row -->
                                    <tr>
                                        <td>Cutting Machine</td>
                                        <td>2h</td>
                                        <td>John Doe</td>
                                        <td><span class="badge bg-success">Assigned</span></td>
                                    </tr>
                                    <!-- Add new line -->
                                    <tr>
                                        <td colspan="4" style="color:aqua;cursor:pointer;"
                                            id="detail_new_workstation">Add
                                            New line</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- ===== Misc ===== -->
                        <div class="tab-pane fade" id="misc">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th>Value</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="detailMiscList">
                                    <!-- Example row -->
                                    <tr>
                                        <td>Urgent Delivery</td>
                                        <td>Yes</td>
                                        <td><span class="badge bg-info">Saved</span></td>
                                    </tr>
                                    <!-- Add new line -->
                                    <tr>
                                        <td colspan="3" style="color:aqua;cursor:pointer;" id="detail_new_misc">
                                            Add New
                                            line</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>


                    <button class="btn btn-secondary mt-3 closeDetail"><i class="bi bi-arrow-left"></i> Back</button>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow" id="moListCard">
        <div class="d-flex justify-content-end m-2">
            <button id="toggleFormBtn" class="btn btn-info btn-sm ">Add New</button>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle" id="moTable">
                    <thead>
                        <tr>
                            <th scope="col" style="width:40px;"></th>
                            <th scope="col">Mo Nu</th>
                            <th scope="col">Date</th>
                            <th scope="col">Product</th>
                            <th scope="col">Next Activity</th>
                            <th scope="col">Component Status</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Unit</th>
                            <th scope="col">Company</th>
                            <!-- <th scope="col">Source</th> -->
                            <th scope="col">Action</th>


                        </tr>
                    </thead>
                    <!-- <tbody id="moTableBody">
                        <tr data-id="1"
                            data-mo='{"mo_number":"WH/MO/0001","start_date":"2025-08-28T09:30","product":"[FURN_7800] Desk Combination","quantity":1,"uom":"Units","company":"My US Company","status":"Confirmed","component_status":"Not Available","next_activity":"-","source":"-"}'>
                            <td class="checkbox_td"><input type="checkbox" class="form-check-input"></td>
                            <td>WH/MO/0001</td>
                            <td>Today</td>
                            <td>[FURN_7800] Desk Combination</td>
                            <td><i class="bi bi-clock"></i></td>
                            <td>-</td>
                            <td><span class="text-danger">Not Available</span></td>
                            <td>1.00</td>
                            <td>Units</td>
                            <td>My US Company</td>
                            <td><span class="badge rounded-pill text-light bg-dark px-2 ">Draft</span></td>
                            <td class="d-flex">
                                <button class="btn btn-sm btn-outline-info m-1 viewMO"><i
                                        class="bi bi-eye"></i></button>
                                <button class="btn btn-sm btn-outline-primary m-1 editMO"><i
                                        class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-outline-danger m-1 deleteMO"><i
                                        class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <tr data-id="1"
                            data-mo='{"mo_number":"WH/MO/0001","start_date":"2025-08-28T09:30","product":"[FURN_7800] Desk Combination","quantity":1,"uom":"Units","company":"My US Company","status":"Confirmed","component_status":"Not Available","next_activity":"-","source":"-"}'>
                            <td class="checkbox_td"><input type="checkbox" class="form-check-input"></td>
                            <td>WH/MO/0001</td>
                            <td>Today</td>
                            <td>[FURN_7800] Desk Combination</td>
                            <td><i class="bi bi-clock"></i></td>
                            <td>-</td>
                            <td><span class="text-danger">Not Available</span></td>
                            <td>1.00</td>
                            <td>Units</td>
                            <td>My US Company</td>
                            <td><span class="badge rounded-pill text-light bg-dark px-2 ">Draft</span></td>
                            <td class="d-flex">
                                <button class="btn btn-sm btn-outline-info m-1 viewMO"><i
                                        class="bi bi-eye"></i></button>
                                <button class="btn btn-sm btn-outline-primary m-1 editMO"><i
                                        class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-outline-danger m-1 deleteMO"><i
                                        class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody> -->
                    <tbody id="moTableBody">
                        {{--@foreach($orders as $order)
                            <tr data-mo='@json($order)'>
                                <td class="checkbox_td"><input type="checkbox" class="form-check-input"></td>
                                <td>{{ $order->mo_no }}</td>
                        <td>{{ $order->date ? \Carbon\Carbon::parse($order->date)->format('m/d/Y') : 'Today' }}</td>
                        <td>{{ $order->name }}</td>
                        <td><i class="bi bi-clock"></i></td>
                        <td>-</td>

                        <td>
                            <span class="{{ $order->com_status == 'available' ? 'text-success' : 'text-danger' }}">
                                {{ $order->com_status }}
                            </span>
                        </td>

                        <td>{{ $order->qty }}</td>
                        <td>{{ $order->uom }}</td>
                        <td>{{ $order->company_id }}</td>

                        <td>
                            <span class="badge rounded-pill px-2 {{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td class="d-flex">
                            <button class="btn btn-sm btn-outline-info m-1 viewMO"><i class="bi bi-eye"></i></button>
                            <button class="btn btn-sm btn-outline-primary m-1 editMO"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger m-1 deleteMO"><i class="bi bi-trash"></i></button>
                        </td>
                        </tr>
                        @endforeach--}}
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
<!-- MO Table -->

<!-- <div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Change Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="changeStatusForm">
                @csrf
                <input type="hidden" id="status_order_id">

                <div class="modal-body">
                    <label class="form-label">Status</label>
                    <select id="modal_status" name="status" class="form-select">
                        <option value="draft">Draft</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="in-progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>

        </div>
    </div>
</div> -->

<div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Change Status</h5>

                <!-- Custom cross icon -->
                <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close"
                    style="border:none; background:none; font-size:18px;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form id="changeStatusForm">
                @csrf
                <input type="hidden" id="status_order_id">

                <div class="modal-body">

                    <label class="form-label">Status</label>

                    <!-- Full width dropdown -->
                    <select id="modal_status" name="status" class="form-select w-100" style="padding:5px 2px">
                        <option value="draft">Draft</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="in-progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>

                </div>

                <div class="modal-footer" style="padding:5px 25px 20px">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>

            </form>

        </div>
    </div>
</div>



@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "3000"
    }
    // Update the header text dynamically
    $('<h3 class="h3 header-heading">Manufacturing Orders (MO)</h3>')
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
    var companyList = @json($companyList);

    $(document).ready(function() {
        var table = $('#moTable').DataTable({
            processing: false,
            serverSide: false,

            ajax: {
                url: "{{ route('mo.list') }}",
                type: "GET",
                dataSrc: 'data'
            },



            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1; // Serial number starts from 1
                    }
                },
                {
                    data: 'mo_no'
                },
                {
                    data: 'date'
                },
                {
                    data: 'name'
                },
                {
                    data: 'status'
                },

                {
                    data: 'com_status'
                },
                {
                    data: 'qty'
                },
                {
                    data: 'uom'
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {

                        let companyName = companyList[row.company_id] ?? "-";

                        return `${companyName}`;
                    }
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        return `
                            <div class="d-flex action-buttons" data-id="${row.id}">
                                <button class="btn btn-sm btn-outline-info m-1 viewMO"><i class="bi bi-eye"></i></button>
                                <button class="btn btn-sm btn-outline-primary m-1 editMO"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-outline-danger m-1 deleteMO"><i class="bi bi-trash"></i></button>

                                <!-- Three Dot Dropdown -->
                                <div class="dropdown m-1">
                                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item changeStatus" href="javascript:void(0)">
                                                <i class="bi bi-arrow-repeat"></i> Change Status
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        `;
                    }
                }




            ],
            createdRow: function(row, data) {
                $(row).data('mo', data);
            }



        });
        // CSRF token setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#moTable tbody').on('click', '.deleteMO', function() {

            let tr = $(this).closest('tr');
            let row = table.row(tr);
            let rowData = row.data();

            if (!confirm('Are you sure you want to delete this Manufacturing Order?')) return;

            $.ajax({
                url: `/mo/${rowData.id}/delete`,
                type: "DELETE",
                success: function(response) {
                    if (response.success) {

                        row.remove().draw(false);
                        toastr.success("Deleted successfully!");

                    } else {

                        toastr.error(response.message || "Delete failed");

                    }
                },
                error: function(xhr) {

                    // If you want to show server message (if available)
                    let msg = "Server error while deleting";

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }

                    toastr.error(msg);

                    console.log(xhr.responseText);
                }

            });

        });




        $('#toggleSidebar').hide();
        $('.sidebar').hide().removeClass('sidebar');

        const $moForm = $('#moForm');
        const $moFormElement = $('#moFormElement');
        const $moTableBody = $('#moTableBody');
        const $moDetailView = $('#moDetailView');
        const $moListCard = $('#moListCard');

        // Toggle form
        $('#toggleFormBtn').on('click', function() {
            $('#moFormElement').attr('action', `/mo/store`);
            $moForm.toggleClass('d-none');
            $('#formTitle').text("New Manufacturing Order");
            $moFormElement.trigger('reset');
            $moListCard.addClass('d-none');
            $('#mo_id').val('');
            $('#mo_number').val('Auto-Generated');
        });

        $('.cancelForm').on('click', function() {
            $moListCard.removeClass('d-none');
            $moForm.addClass('d-none');
        });

        // Badge helper
        function getBadgeClass(status) {
            return {
                'Draft': 'bg-info text-light',
                'Confirmed': 'bg-primary text-light',
                'In Progress': 'bg-warning text-dark',
                'Completed': 'bg-success text-light',
                'Cancelled': 'bg-danger text-light'
            } [status] || 'bg-secondary text-light';
        }

        // Save MO
        $moFormElement.on('submit', function(e) {
            e.preventDefault();
            let formData = Object.fromEntries(new FormData(this).entries());
            let url = $('#moFormElement').attr('action');


            $.ajax({
                url: url,
                data: formData,
                type: "POST",
                success: function(response) {
                    table.ajax.reload(null, false);
                    toastr.success("Order saved successfully!");



                    // showMessage("success", "Data saved successfully!");
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log(jqXHR);

                    // Laravel validation errors
                    if (jqXHR.status === 422) {
                        let errors = jqXHR.responseJSON.errors;

                        // Show each validation error
                        $.each(errors, function(key, messages) {
                            toastr.error(messages[0]); // Show first error message
                        });
                    } else {
                        toastr.error("Something went wrong!");
                    }
                }
            });




            // if (formData.mo_id) {
            //     // Update
            //     let $row = $moTableBody.find(`tr[data-id='${formData.mo_id}']`);
            //     updateRow($row, formData);
            // } else {
            //     // Create
            //     let newId = Date.now();
            //     formData.mo_id = newId;
            //     formData.mo_number = `WH/MO/${newId.toString().slice(-4)}`;
            //     let $row = $('<tr>').attr('data-id', newId);
            //     updateRow($row, formData);
            //     $moTableBody.append($row);
            // }
            $moListCard.removeClass('d-none');
            $moForm.addClass('d-none');
        });

        function updateRow($row, data) {
            $row.data('mo', data).html(`
                    <td class="checkbox_td"><input type="checkbox" class="form-check-input"></td>
                    <td>${data.mo_no}</td>
                    <td>${data.date ? new Date(data.date).toLocaleDateString('en-US') : 'Today'}</td>
                    <td>${data.name}</td>
                    <td><i class="bi bi-clock"></i></td>
                    <td>-</td>
                    <td><span class="${data.com_status === 'available' ? 'text-success' : 'text-danger'}">${data.com_status}</span></td>
                    <td>${data.qty}</td>
                    <td>${data.uom}</td>
                    <td>${data.company_id}</td>
                    <td><span class="badge rounded-pill px-2 ${getBadgeClass(data.status)}">${data.status}</span></td>
                    <td class="d-flex">
                        <button class="btn btn-sm btn-outline-info m-1 viewMO"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-outline-primary m-1 editMO"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-outline-danger m-1 deleteMO"><i class="bi bi-trash"></i></button>
                    </td>
                `);
        }



        // -------------------- EDIT --------------------


        $('#moTable tbody').on('click', '.editMO', function() {
            $('html, body').animate({ scrollTop: 0 }, 'slow');

            let rowData = table.row($(this).closest('tr')).data();
            $('#moFormElement')[0].reset();
            $('#moFormElement').attr('action', `/mo/${rowData.id}/update`);


            $('#mo_id').val(rowData.id);
            $('#mo_number').val(rowData.mo_no);
            $('#name').val(rowData.name);
            $('#quantity').val(rowData.qty);
            $('#uom').val(rowData.uom);
            $('#company').val(rowData.company_id);
            $('#start_date').val(rowData.date);
            $('#status').val(rowData.status);
            $('#component_status').val(rowData.com_status);

            $('#formTitle').text('Edit Manufacturing Order');
            $('#moForm').removeClass('d-none');
        });




        // -------------------- VIEW --------------------
        $moTableBody.on('click', '.viewMO', function() {
            $('html, body').animate({ scrollTop: 0 }, 'slow');
            let mo = $(this).closest('tr').data('mo');

            $('#detailRef').text(mo.mo_no);
            $('#detailProduct').text(mo.name);
            $('#detailQty').text(mo.qty + ' ' + mo.uom);
            $('#detailDate').text(mo.date);
            $('#detailCompStatus').text(mo.com_status);

            $('#moDetailView').removeClass('d-none');
            $('#moListCard').addClass('d-none');
        });

        $('.closeDetail').on('click', function() {
            $('#moDetailView').addClass('d-none');
            $('#moListCard').removeClass('d-none');
        });

        // -------------------- DELETE --------------------
        $('#submitBtn').on('click', function() {
            $moFormElement.submit();
        });



    });

    $(document).on('click', '.changeStatus', function() {

        let rowID = $(this).closest('.action-buttons').data('id');

        $("#status_order_id").val(rowID);
        $("#changeStatusForm").attr("action", `/mo/${rowID}/change-status`);

        $("#statusModal").modal("show");

    });

    var table;

    $(document).ready(function() {

        if (!$.fn.DataTable.isDataTable('#moTable')) {
            table = $('#moTable').DataTable({
                processing: true,
                ajax: "/manufacturing-orders/getOrders"
            });
        } else {
            table = $('#moTable').DataTable();
        }

        $("#changeStatusForm").submit(function(e) {
            e.preventDefault();

            $.post($(this).attr("action"), $(this).serialize(), function(res) {

                if (res.success) {

                    $("#statusModal").modal("hide");
                    table.ajax.reload(null, false);

                    toastr.success(res.message || "Status updated successfully!");

                } else {

                    toastr.error(res.message || "Failed to update status");

                }

            });
        });

    });








    // ======== Reusable Function =========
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


    // ======== Components (Form) ========
    $('#form_new_component').on('click', function() {
        addEditableRow('formComponentList', ['product', 'consume_to', 'consume', 'unit'], 'component');
    });

    $(document).on('click', '.component_close', function() {
        $(this).closest('tr').remove();
    });

    $(document).on('click', '.component_submit', function() {
        const currentRow = $(this).closest('tr');
        const rowData = {};
        currentRow.find('input').each(function() {
            rowData[$(this).attr('name')] = $(this).val();
        });
        let row = `
            <tr>
                <td>${rowData['product']}</td>
                <td>${rowData['consume_to']}</td>
                <td>${rowData['consume']}</td>
                <td>${rowData['unit']}</td>
                <td><span class="badge bg-success">Available</span></td>
            </tr>`;
        currentRow.replaceWith(row);
    });

    // ======== Workstation (Form) ========
    $('#form_new_workstation').on('click', function() {
        addEditableRow('formWorkstationList', ['workstation', 'duration', 'responsible'], 'workstation');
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

    // ======== Misc (Form) ========
    $('#form_new_misc').on('click', function() {
        addEditableRow('formMiscList', ['description', 'value'], 'misc');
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

    // ======== component (Detail View) ========
    $('#new_component').on('click', function() {
        addEditableRow('componentList', ['product', 'consume_to', 'consume', 'unit'],
            'component_detail');
    });

    $(document).on('click', '.component_detail_close', function() {
        $(this).closest('tr').remove();
    });

    $(document).on('click', '.component_detail_submit', function() {
        const currentRow = $(this).closest('tr');
        const rowData = {};
        currentRow.find('input').each(function() {
            rowData[$(this).attr('name')] = $(this).val();
        });
        let row = `
                <tr>
                    <td>${rowData['product']}</td>
                    <td>${rowData['consume_to']}</td>
                    <td>${rowData['consume']}</td>
                    <td>${rowData['unit']}</td>
                    <td><span class="badge bg-success">Available</span></td>
                </tr>`;
        currentRow.replaceWith(row);
    });
    // ======== Workstation (Detail View) ========
    $('#detail_new_workstation').on('click', function() {
        addEditableRow('detailWorkstationList', ['workstation', 'duration', 'responsible'],
            'workstation_detail');
    });

    $(document).on('click', '.workstation_detail_close', function() {
        $(this).closest('tr').remove();
    });

    $(document).on('click', '.workstation_detail_submit', function() {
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

    // ======== Misc (Detail View) ========
    $('#detail_new_misc').on('click', function() {
        addEditableRow('detailMiscList', ['description', 'value'], 'misc_detail');
    });

    $(document).on('click', '.misc_detail_close', function() {
        $(this).closest('tr').remove();
    });

    $(document).on('click', '.misc_detail_submit', function() {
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

    function showMessage(type, message) {
        $("#alertBox")
            .removeClass("success error")
            .addClass(type)
            .fadeIn();

        $("#alertMessage").text(message);

        setTimeout(() => {
            $("#alertBox").fadeOut();
        }, 3000);
    }
</script>
@endpush


@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<style>
    /* sidebar hide */
    .page-wrapper {
        margin-left: 0 !important;
    }

    .top-bar {
        left: 0 !important;
    }

    /* small table  */
    table th {
        font-size: 0.75;
        font-weight: bold !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 150px;
    }

    .table th {
        padding: 0.2rem !important;
    }

    .table td {
        font-size: 0.75rem;
        padding: 0.2rem !important;
    }

    .badge {
        font-size: 0.75rem;
    }

    /* btn group  */
    .header-btn .active {
        background-color: #561c24 !important;
    }

    .header-btn {
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-info {
        border-radius: 3px !important;
        margin-right: 2px;
        padding: 0px 0.8rem !important;
        height: 2rem;
    }

    /* check box position */
    .checkbox_td {
        position: absolute;
    }

    [type="checkbox"]:not(:checked),
    [type="checkbox"]:checked {
        position: absolute;
        left: 35px !important;
        top: 10px !important;
        opacity: 1 !important;
    }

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
    select[id="component_status"],
    select[id="status"],
    select[id="company"],
    select[id="name"] {
        background: transparent;
        border: none;
        border-bottom: 2px solid grey;
    }

    #alertBox {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 99999;
        padding: 15px 20px;
        border-radius: 5px;
        min-width: 250px;
        color: #fff;
        font-weight: 500;
        display: none;
    }

    #alertBox.success {
        background: #28a745;
    }

    #alertBox.error {
        background: #dc3545;
    }
</style>
@endpush
