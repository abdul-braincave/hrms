@extends('layout.wrapper')

@section('content')
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar bg-light p-3 shadow" id="sidebar">
        <!-- Logo section -->
        <div class="logo text-center mb-4">
            <a class="navbar-brand" href="{{ url('/hrms/admin/dashboard') }}">
                <img src="{{ runtimeLogoSmall() }}" alt="homepage" class="logo-small mb-2" />
                <img src="{{ runtimeLogoLarge() }}" alt="homepage" class="logo-large" />
            </a>
        </div>

        <!-- Menu -->
        <nav class="nav flex-column">
            <a href="javascript:void(0)" id="menu-workstation" class="nav-link active">
                <i class="bi bi-gear-fill me-2"></i> Work Center
           </a>
            <a href="javascript:void(0)" id="menu-operator" class="nav-link">
                <i class="bi bi-person-gear me-2"></i> Operation 
            </a>
        </nav>
    </div>

    <!-- Main content -->
    <div class="flex-grow-1 p-3" id="mainContent">
      
        <!-- Search + New button -->
        <div class="card shadow search">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="col-md-8 col-sm-12">
                        <form id="search-form" class="d-flex" method="GET">
                            <input type="text" name="search" class="form-control mr-1"
                                placeholder="Search operations...">
                            <select name="status" class="form-select mr-1">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Search</button>
                        </form>
                    </div>
                    <div class="col-md-4 d-flex justify-content-end">
                        <button class="btn btn-info" id="formOpenBtn">
                            New
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="card shadow" id="table_container">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>SL</th>
                                <th>Operation Name</th>
                                <th>Workcenter</th>
                                <th>Duration</th>
                                <th>Setup Time</th>
                                <th>Cost/hr</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="operationTableBody">
                            @forelse ($operations as $operation)
                                <tr data-obj='@json($operation)'>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $operation['name'] }}</td>
                                    <td>{{ $operation['default_workcenter'] }}</td>
                                    <td>{{ $operation['standard_duration'] ?? '-' }} mins</td>
                                    <td>{{ $operation['setup_time'] ?? 0 }} mins</td>
                                    <td>₹{{ number_format($operation['cost_per_hour'] ?? 0, 2) }}</td>
                                    <td>
                                        <label class="switch">
                                            <input type="checkbox" class="status-toggle" data-id="{{ $operation['id'] }}"
                                                {{ $operation['status'] === 'active' ? 'checked' : '' }}>
                                            <span class="slider"></span>
                                        </label>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning editBtn">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No operations found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="card shadow d-none" id="formContainer">
            <div class="card-body">
                <div class=" my-4">
                    <div class="card">
                        <form method="POST">
                            <div>
                                <div class="btn-group p-2">
                                    <button class="btn btn-info">Confirm</button>
                                    <div class="btn btn-secondary ml-2" id="formCloseBtn" type="button">cancel</div>
                                </div>
                            </div>
                            @csrf
                            <div class="card-body rounded">
                                <div class="row g-3">
                                    <div class="col-md-6 my-2 d-flex">
                                        <label class="form-label fw-semibold">Operation Name</label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="Enter operation name" required>
                                    </div>
                                    <div class="col-md-6 my-2 d-flex">
                                        <label class="form-label fw-semibold mr-2">Default Workcenter</label>
                                        <select name="default_workcenter" class="form-select" required>
                                            @foreach ($workcenters as $wc)
                                                <option value="{{ $wc['id'] }}">{{ $wc['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 my-2 d-flex">
                                        <label class="form-label fw-semibold">Standard Duration (min)</label>
                                        <input type="number" name="standard_duration" placeholder="min"
                                            class="form-control" min="1" required>
                                    </div>
                                    <div class="col-md-4 my-2 d-flex">
                                        <label class="form-label fw-semibold">Setup Time (min)</label>
                                        <input type="number" name="setup_time" placeholder="min" class="form-control"
                                            min="0">
                                    </div>
                                    <div class="col-md-4 my-2 d-flex">
                                        <label class="form-label fw-semibold">Transfer Time (min)</label>
                                        <input type="number" name="transfer_time" placeholder="min" class="form-control"
                                            min="0">
                                    </div>
                                    <div class="col-md-3 d-flex my-2">
                                        <label class="form-label fw-semibold">Cost per Hour (₹)</label>
                                        <input type="number" step="0.01" name="cost_per_hour" class="form-control"
                                            placeholder="0.00">
                                    </div>
                                    <div class="col-md-6 d-flex my-2">
                                        <label class="form-label fw-semibold">Required Skill</label>
                                        <input type="text" name="required_skill" class="form-control"
                                            placeholder="Enter required skill">
                                    </div>
                                    <div class="col-md-3 d-flex my-2 justify-content-center">
                                        <label class="form-label fw-semibold mr-2">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="active" selected>Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 my-2">
                                        <label class="form-label fw-semibold">Description</label>
                                        <textarea name="description" class="form-control" rows="4" placeholder="Write operation details..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- end main content -->
</div> <!-- end flex wrapper -->
@endsection

@push('styles')
<style>
    .sidebar {
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        width: 220px;
        background-color: #fff;
        transition: all 0.3s ease;
        z-index: 1000;
    }

    .sidebar.collapsed {
        margin-left: -220px;
    }

    #mainContent {
        /* margin-left: 220px;
        padding: 15px */
        transition: all 0.3s ease;
        width: calc(100% - 220px);
    }

    #mainContent.expanded {
        margin-left: 0;
        width: 100%;
    }

    .p-3 {
    padding: 1rem !important;
}
    /* .sidebar .nav-link {
        color: #333;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        margin-bottom: 4px;
    }

    .sidebar .nav-link.active,
    .sidebar .nav-link:hover {
        background-color: #0d6efd;
        color: #fff;
    } */

    .sidebar nav a {
    display: flex
;
    align-items: center;
    padding: 12px 20px;
    margin: 8px 10px;
    border-radius: 10px;
    color: #561c24;
    text-decoration: none;
    background-color: #ffffff;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    transition: background-color 0.3s, transform 0.2s, padding 0.3s 
ease;
    font-weight: 600;
}

       /* toggle btn  */
        /* Container */
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
        }

        /* Hide default checkbox */
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        /* Slider */
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 26px;
        }

        /* Circle */
        .slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: #fff;
            transition: .4s;
            border-radius: 50%;
        }

        /* Checked styles */
        .switch input:checked+.slider {
            background-color: #2196F3;
            /* blue background */
        }
        .switch input:checked + .slider:before {
    transform: translateX(24px);
}


</style>
@endpush

@push('scripts')
<script>
    // Update the header text dynamically (same as old file)
    $('<h3 class="h3 header-heading">Work Center & Operation</h3>')
        .css({
            'white-space': 'nowrap',
            'overflow': 'hidden',
            'text-overflow': 'ellipsis',
            'max-width': '100%'
        })
        .insertBefore('#header_action');

    $(document).ready(function () {
        // Sidebar toggle (keep this from new file)
        $('#toggleSidebar').click(function () {
            $('#sidebar').toggleClass('collapsed');
            $('#mainContent').toggleClass('expanded');
        });

        let editingRow = null; // keeps track of which row is being edited

        // ---- open/close form ----
        function toggleForm(show) {
            $('#formContainer').toggleClass('d-none', !show);
            $('#table_container').toggleClass('d-none', show);
            $('.search').toggleClass('d-none', show);
        }

        $('#formOpenBtn').click(function () {
            editingRow = null;
            $('#formContainer form')[0].reset();
            toggleForm(true);
        });

        $('#formCloseBtn').click(function () {
            toggleForm(false);
        });

        // ---- Edit button click ----
        $(document).on('click', '.editBtn', function () {
            editingRow = $(this).closest('tr');
            const obj = editingRow.data('obj');

            // Fill form fields
            const f = $('#formContainer form')[0];
            f.reset();
            for (const key in obj) {
                if (f.elements[key]) {
                    f.elements[key].value = obj[key] ?? '';
                }
            }
            toggleForm(true);
        });

        // ---- Submit form (add OR update) ----
        $('#formContainer form').on('submit', function (e) {
            e.preventDefault();
            const formData = Object.fromEntries(new FormData(this).entries());

            // format display values
            const cost = parseFloat(formData.cost_per_hour || 0).toFixed(2);
            const stdDur = (formData.standard_duration || '-') + ' mins';
            const setup = (formData.setup_time || 0) + ' mins';

            if (editingRow) {
                // UPDATE EXISTING ROW
                editingRow.data('obj', formData);
                editingRow.find('td:eq(1)').text(formData.name);
                editingRow.find('td:eq(2)').text(formData.default_workcenter);
                editingRow.find('td:eq(3)').text(stdDur);
                editingRow.find('td:eq(4)').text(setup);
                editingRow.find('td:eq(5)').text('₹' + cost);
                editingRow.find('.status-toggle')
                    .prop('checked', formData.status === 'active');
            } else {
                // ADD NEW ROW
                const nextIndex = $('#operationTableBody tr').length + 1;
                const newRow = `
                    <tr data-obj='${JSON.stringify(formData)}'>
                        <td>${nextIndex}</td>
                        <td>${formData.name}</td>
                        <td>${formData.default_workcenter}</td>
                        <td>${stdDur}</td>
                        <td>${setup}</td>
                        <td>₹${cost}</td>
                        <td>
                            <label class="switch">
                                <input type="checkbox" class="status-toggle"
                                    data-id="0"
                                    ${formData.status === 'active' ? 'checked' : ''}>
                                <span class="slider"></span>
                            </label>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning editBtn">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </td>
                    </tr>`;
                $('#operationTableBody').append(newRow);
            }

            this.reset();
            editingRow = null;
            toggleForm(false);
        });

        // ---- Toggle status ----
        $(document).on('change', '.status-toggle', function () {
            const checkbox = $(this);
            const id = checkbox.data('id');
            const status = checkbox.is(':checked') ? 'active' : 'inactive';
            // Ajax call can go here if needed
                $.ajax({
                    url: `/operations/${id}/toggle-status`, // adjust route
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: newStatus
                    },
                    success: function(resp) {
                        console.log('Status updated to', resp.status);
                    },
                    error: function() {
                        alert('Update failed.');
                        // rollback if error
                        $cb.prop('checked', !$cb.is(':checked'));
                    }
                });
        });
    });
</script>
@endpush

