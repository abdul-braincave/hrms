@extends('layout.wrapper')

@section('title', 'Propert List')

@section('content')
    <div class="container-fluid">
        <div class="card shadow">
            <div class="card-head">
                <div class='m-2 text-right'>
                    <a href="{{ route('property.rent.create') }}" class="btn btn-info btn-sm">Add New</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="text-dark">
                            <tr>
                                <th>Id</th>
                                <th scope="col">Property Type</th>
                                <th scope="col">Ownership Status</th>
                                <th scope="col">Usage</th>
                                <th scope="col">Address</th>
                                <th scope="col">Owner Name</th>
                                <th scope="col">Area</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>P001</td>
                                <td>Residential</td>
                                <td>Owned</td>
                                <td>Staff Quarters</td>
                                <td>123 Main St, Anytown</td>
                                <td>John Doe</td>
                                <td>2500 sq.ft.</td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('property.manage.show', 5) }}"
                                            class="btn btn-sm btn-outline-info m-1 viewProperty" data-id="103"><i
                                                class="bi bi-eye"></i></a>
                                        <a href="{{ route('property.manage.edit', 5) }}"
                                            class="btn btn-sm btn-outline-primary m-1 editProperty" data-id="103"><i
                                                class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-outline-danger m-1 deleteProperty"><i
                                                class="bi bi-trash" data-id="103"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>P002</td>
                                <td>Commercial</td>
                                <td>Leased</td>
                                <td>Corporate Office</td>
                                <td>456 Tech Ave, Tech City</td>
                                <td>Jane Smith</td>
                                <td>8000 sq.ft.</td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('property.manage.show', 5) }}"
                                            class="btn btn-sm btn-outline-info m-1 viewProperty" data-id="103"><i
                                                class="bi bi-eye"></i></a>
                                        <a href="{{ route('property.manage.edit', 5) }}"
                                            class="btn btn-sm btn-outline-primary m-1 editProperty" data-id="103"><i
                                                class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-outline-danger m-1 deleteProperty" data-id="103"><i
                                                class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>P003</td>
                                <td>Industrial</td>
                                <td>Owned</td>
                                <td>Warehouse</td>
                                <td>789 Industrial Rd, Industrio</td>
                                <td>Acme Corp</td>
                                <td>50000 sq.ft.</td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('property.manage.show', 5) }}"
                                            class="btn btn-sm btn-outline-info m-1 viewProperty" data-id="103"><i
                                                class="bi bi-eye"></i></a>
                                        <a href="{{ route('property.manage.edit', 5) }}"
                                            class="btn btn-sm btn-outline-primary m-1 editProperty" data-id="103"><i
                                                class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-outline-danger m-1 deleteProperty" data-id="103"><i
                                                class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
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
    </style>
@endpush
@push('scripts')
    <script>
        $(document).ready(function() {
            $('<h3 class="h3 header-heading">Rent Management</h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');
            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');

            // $(document).on('click', '.deleteProperty', function() {
            //     const propertyId = $(this).data('id');
            //     const row = $(this).closest('tr');
            //     row.fadeOut(500, function() {
            //         $(this).remove();
            //     });
            //     if (confirm(`Are you sure you want to delete ?`)) {
            //         $.ajax({
            //             url: `URL`,
            //             type: 'DELETE',
            //             success: function(response) {
            //                 row.fadeOut(500, function() {
            //                     $(this).remove();
            //                 });
            //                 alert(`Property deleted successfully!`);
            //             },
            //             error: function(xhr, status, error) {
            //                 alert(`Error deleting property ${propertyId}: ${error}`);
            //                 console.error('AJAX Error:', status, error);
            //             }
            //         });
            //     }
            // });
        });
    </script>
@endpush
