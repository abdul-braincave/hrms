@extends('layout.wrapper')

@section('title', 'Land List')

@section('content')
    <div class="container-fluid my-5">
        <div class="card shadow rounded-3">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h3 class="h3 mb-0">Land Records</h3>
                <a href="{{ route('landdata.create') }}" class="btn btn-light btn-sm"><i class="bi bi-plus-circle me-2"></i>Add New Land</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Area</th>
                                <th>Contact</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Assuming $lands is passed from the controller as an array of land data --}}
                            @forelse ($lands ?? [] as $land)
                                <tr>
                                    <td>{{ $land['id'] }}</td>
                                    <td>{{ $land['name'] }}</td>
                                    <td>{{ $land['address'] }}</td>
                                    <td>{{ $land['totalArea'] }} {{ $land['unit'] }}</td>
                                    <td>{{ $land['contactName'] }} ({{ $land['contactPhone'] }})</td>
                                    <td>
                                        <a href="{{ route('land.detail', $land['id']) }}" class="btn btn-sm btn-outline-info">View</a>
                                        <a href="{{ route('land.edit', $land['id']) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No land records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('<h3 class="h3 header-heading">Land List</h3>').css({'white-space': 'nowrap', 'overflow': 'hidden', 'text-overflow': 'ellipsis', 'max-width': '100%'}).insertBefore('#header_action');
            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');
        });
    </script>
@endpush
@push('styles')
    <style>
        .page-wrapper { margin-left: 0 !important; }
        .top-bar { left: 0 !important; }
    </style>
@endpush
