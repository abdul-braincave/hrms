@extends('layout.wrapper')

@section('title', 'Land Plot Details')

@section('content')
    <style>
        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }

        .detail-card {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 0.95rem;
            padding-bottom: 10px;
            border-bottom: 1px solid #f0f0f0;
        }

        .detail-item strong {
            color: #343a40;
            white-space: nowrap;
            margin-right: 15px;
        }

        .detail-item span {
            color: #6c757d;
            text-align: right;
            word-break: break-word;
        }

        .image-gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 15px;
        }

        .img-thumbnail-sm {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 3px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .img-thumbnail-sm:hover {
            transform: scale(1.05);
        }

        /* --- Updated Plot Grid Styles --- */
        .plot-grid-container {
            display: grid;
            /* Changed to grid */
            gap: 10px;
            /* Slightly reduced gap */
            padding: 10px 0;
            /* Uses column count from inline style */
        }

        .plot-grid-item {
            background-color: #28a745;
            /* Bootstrap success green */
            color: #fff;
            padding: 1rem;
            /* Adjusted padding */
            border-radius: 6px;
            /* Slightly smaller radius */
            text-align: center;
            font-weight: 600;
            font-size: 0.9rem;
            /* Added font size */
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            /* Removed flex and min-width */
        }

        .plot-grid-item:hover {
            background-color: #218838;
            /* Darker green on hover */
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        /* --- End Plot Grid Styles --- */

        .modal-body .detail-item {
            font-size: 0.9rem;
        }

        .modal-body .image-gallery .img-thumbnail-sm {
            width: 100px;
            height: 100px;
        }
    </style>

    <div class="card shadow rounded-3 mt-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="m-2">
                Land Details: <span class="text-primary">{{ $land['basic']['land_name'] ?? 'N/A' }}</span>
            </h4>
            <div class="m-2">
                <a href="{{ route('land.plot.edit', $land['basic']['land_id']) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>
                <a href="{{ route('land.plot.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        <div class="card-body">
            <!-- Basic Information Card -->
            <div class="detail-card">
                <h5 class="mb-3">Basic Information</h5>
                <div class="row">
                    <div class="col-md-4">
                        <div class="detail-item">
                            <strong>Land Name:</strong>
                            <span>{{ $land['basic']['land_name'] ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <strong>Land ID:</strong>
                            <span>{{ $land['basic']['land_id'] ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <strong>Total Area:</strong>
                            <span>{{ $land['basic']['land_area'] ?? '-' }} sq.ft.</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <strong>Completion Date:</strong>
                            <span>{{ $land['basic']['completion_date'] ? \Carbon\Carbon::parse($land['basic']['completion_date'])->format('d M, Y') : '-' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <strong>Height:</strong>
                            <span>{{ $land['basic']['height'] ?? '-' }} ft.</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <strong>Width:</strong>
                            <span>{{ $land['basic']['width'] ?? '-' }} ft.</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <strong>Rows:</strong>
                            <span>{{ $land['basic']['land_row'] ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <strong>Columns:</strong>
                            <span>{{ $land['basic']['land_column'] ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <strong>Total Plots:</strong>
                            <span>{{ $land['basic']['plots_count'] ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="detail-item">
                            <strong>Assigned To:</strong>
                            <span>{{ $land['basic']['assigned_to'] ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <strong>Contact:</strong>
                            <span>{{ $land['basic']['contact_number'] ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <strong>Coordinates:</strong>
                            <span>{{ $land['basic']['latitude'] ?? '-' }}, {{ $land['basic']['longitude'] ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="detail-item">
                            <strong>Address:</strong>
                            <span>{{ $land['basic']['address'] ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="detail-item">
                            <strong>Description:</strong>
                            <span>{{ $land['basic']['description'] ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                @if (!empty($land['basic']['images']))
                    <h6 class="mt-4">Main Images</h6>
                    <div class="image-gallery">
                        @foreach ($land['basic']['images'] as $image)
                            <img src="{{ asset($image['url']) }}" alt="{{ $image['name'] }}" class="img-thumbnail-sm"
                                onerror="this.src='https.placehold.co/120x120?text=Image+Not+Found'">
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Plots Grid Card -->
            <div class="detail-card">
                <h5 class="mb-3">Plots Overview</h5>
                @if (!empty($land['plots']) && !empty($land['basic']['land_column']))
                    <div class="plot-grid-container"
                        style="grid-template-columns: repeat({{ $land['basic']['land_column'] ?? 5 }}, 1fr);">
                        @foreach ($land['plots'] as $index => $plot)
                            <div class="plot-grid-item" data-bs-toggle="modal"
                                data-bs-target="#plotModal-{{ $index }}">
                                {{ $plot['plot_name'] ?? 'Unnamed Plot' }}
                            </div>
                        @endforeach
                    </div>
                @else
                    <p>No plots have been added or column count is not set.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Modals for Each Plot -->
    @if (!empty($land['plots']))
        @foreach ($land['plots'] as $index => $plot)
            <div class="modal fade" id="plotModal-{{ $index }}" tabindex="-1"
                aria-labelledby="plotModalLabel-{{ $index }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="plotModalLabel-{{ $index }}">
                                Plot Details: <span class="text-primary">{{ $plot['plot_name'] ?? '-' }}</span>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa fa-close"></i>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <strong>Plot ID:</strong>
                                        <span>{{ $plot['plot_id'] ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <strong>Size:</strong>
                                        <span>{{ $plot['size'] ?? '-' }} sq.ft.</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <strong>Height:</strong>
                                        <span>{{ $plot['height'] ?? '-' }} ft.</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <strong>Width:</strong>
                                        <span>{{ $plot['width'] ?? '-' }} ft.</span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="detail-item">
                                        <strong>Location / In-charge:</strong>
                                        <span>{{ $plot['location'] ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="detail-item">
                                        <strong>Description:</strong>
                                        <span>{{ $plot['description'] ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>

                            @if (!empty($plot['images']))
                                <h6 class="mt-4">Plot Images</h6>
                                <div class="image-gallery">
                                    @foreach ($plot['images'] as $image)
                                        <img src="{{ asset($image['url']) }}" alt="{{ $image['name'] }}"
                                            class="img-thumbnail-sm"
                                            onerror="this.src='https.placehold.co/100x100?text=Image+Not+Found'">
                                    @endforeach
                                </div>
                            @else
                                <p class="mt-3">No images for this plot.</p>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif


    <script>
        $(function() {
            $('<h3 class="h3 header-heading">Land Plot Details</h3>').css({
                'white-space': 'nowrap',
                'overflow': 'hidden',
                'text-overflow': 'ellipsis',
                'max-width': '100%'
            }).insertBefore('#header_action');

            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');
        });
    </script>
@endsection
