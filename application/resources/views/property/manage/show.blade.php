@extends('layout.wrapper')

@section('title', 'Property Detail')

@section('content')
    <div class="container-fluid my-5">
        <div class="card shadow">
            <div class="card-body">

                <h1 class="h3 text-dark mb-3">{{ $property['basic']['propertyName'] }}</h1>

                <div class="row g-4 mb-3">
                    <div class="col-md-6">
                        <p><strong>Property ID:</strong> {{ $property['basic']['propertyId'] }}</p>
                        <p><strong>Total Area:</strong> {{ $property['basic']['totalArea'] }} sq. ft.</p>
                        <p><strong>Completion Date:</strong> {{ $property['basic']['completionDate'] }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Address:</strong> {{ $property['basic']['propertyAddress'] }}</p>
                        <p><strong>Head Contact:</strong> {{ $property['basic']['contactName'] }}
                            ({{ $property['basic']['contactPhone'] }})</p>
                        <p><strong>Latitude:</strong> {{ $property['basic']['latitude'] }}</p>
                        <p><strong>Longitude:</strong> {{ $property['basic']['longitude'] }}</p>
                    </div>
                </div>

                <ul class="nav nav-tabs mb-3" id="propertyTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="towers-tab" data-bs-toggle="tab" href="#towers" role="tab"
                            aria-controls="towers" aria-selected="true">
                            Towers & Flats
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="images-tab" data-bs-toggle="tab" href="#images" role="tab"
                            aria-controls="images" aria-selected="false">
                            Property Images
                        </a>
                    </li>
                </ul>

                <div class="tab-content" id="propertyTabContent">
                    <div class="tab-pane fade show active" id="towers" role="tabpanel" aria-labelledby="towers-tab">
                        @forelse ($property['towers'] as $towerIndex => $tower)
                            <div class="card shadow-sm mb-3">
                                <div class="card-header bg-secondary text-white fw-bold">
                                    Tower {{ $towerIndex + 1 }}: {{ $tower['name'] }}
                                </div>
                                <div class="card-body text-dark">
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-4"><strong>ID:</strong> {{ $tower['towerId'] }}</div>
                                        <div class="col-md-4"><strong>Incharge:</strong>
                                            {{ $tower['inchargeName'] }}</div>
                                        <div class="col-md-4"><strong>Floor Count:</strong>
                                            {{ $tower['floorCount'] }}</div>
                                    </div>
                                    @forelse ($tower['floors'] as $floorIndex => $floor)
                                        <div class="card bg-light p-2 mb-2 ">
                                            <h6 class="fw-bold mb-2">Floor {{ $floorIndex + 1 }}</h6>
                                            @forelse ($floor['flats'] as $flat)
                                                <div class="card card-body p-2 mb-1 bg-white border text-dark">
                                                    <div class="d-flex justify-content-around">
                                                        <div>
                                                            <strong>Flat Name:</strong> {{ $flat['name'] }} <br>
                                                            <strong>Area Type:</strong> {{ $flat['areaType'] }}
                                                        </div>
                                                        @if (!empty($flat['customFields']))
                                                            <div class="ml-5">
                                                                <h6 class="fw-bold mb-1">Custom Fields:</h6>
                                                                <ul class="list-unstyled ms-3">
                                                                    @foreach ($flat['customFields'] as $field)
                                                                        <li><strong>{{ $field['name'] }}:</strong>
                                                                            {{ $field['value'] }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @empty
                                                <p class="text-muted small">No flats found on this floor.</p>
                                            @endforelse
                                        </div>
                                    @empty
                                        <p class="text-muted">No floors found for this tower.</p>
                                    @endforelse
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-info">No towers found for this property.</div>
                        @endforelse
                    </div>

                    <div class="tab-pane fade" id="images" role="tabpanel" aria-labelledby="images-tab">
                        <div class="image-grid">
                            @forelse ($property['basic']['images'] as $image)
                                <img src="{{ asset($image['url']) }}" alt="{{ $image['name'] }}"
                                    class="img-fluid img-thumbnail img-responsive shadow-sm cursor-pointer" data-bs-toggle="modal"
                                    data-bs-target="#imagePreviewModal" onclick="$('#previewImage').attr('src', this.src);">
                            @empty
                                <div class="alert alert-info col-12">No images found for this property.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-header">
                    <h5 class="modal-title" id="imagePreviewModalLabel">Image Preview</h5>
                    <button type="button" class="btn btn-info btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <img id="previewImage" src="" alt="Image Preview" class="img-fluid rounded-3"
                        style="max-height: 80vh;">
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
            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');
            $('<h3 class="h3 header-heading">Property Detail</h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');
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

        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 10px;
        }

        .image-grid img {
            width: 100%;
            height: auto;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    </style>
@endpush
