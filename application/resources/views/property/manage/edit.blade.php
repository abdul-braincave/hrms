@extends('layout.wrapper')

@section('title', 'Property Edit')

@section('content')
    <div class="container-fluid my-5">
        <div class="rounded-3">
            <div class="p-4 p-md-5">
                <ul class="nav nav-pills nav-fill mb-4 border-bottom pb-2 align-items-center justify-content-start"
                    id="formTabs" role="tablist">
                    <li class="nav-item">
                        <button class="btn nav-link tab-btn rounded-top-2 fw-bold active" id="tab1-tab" type="button"
                            role="tab" aria-selected="true">Basic Details</button>
                    </li>
                    <div class="nav-arrow mx-2"></div>
                    <li class="nav-item">
                        <button class="btn nav-link tab-btn rounded-top-2 fw-bold" id="tab2-tab" type="button"
                            role="tab" aria-selected="false" disabled>Tower Details</button>
                    </li>
                    <div class="nav-arrow mx-2"></div>
                    <li class="nav-item">
                        <button class="btn nav-link tab-btn rounded-top-2 fw-bold" id="tab3-tab" type="button"
                            role="tab" aria-selected="false" disabled>Floor Details</button>
                    </li>
                    <div class="nav-arrow mx-2"></div>
                    <li class="nav-item">
                        <button class="btn nav-link tab-btn rounded-top-2 fw-bold" id="tab4-tab" type="button"
                            role="tab" aria-selected="false" disabled>Summary</button>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane-custom" id="tab1-content" role="tabpanel" aria-labelledby="tab1-tab">
                        <form id="basicDetailForm">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="d-flex flex-column my-2">
                                        <label for="propertyName" class="form-label">Property Name</label>
                                        <input type="text" class="form-control" id="propertyName" name="propertyName"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column my-2">
                                        <label for="propertyId" class="form-label">Property ID</label>
                                        <input type="text" class="form-control" id="propertyId" name="propertyId"
                                            readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column my-2">
                                        <label for="completionDate" class="form-label">Completion Date</label>
                                        <input type="date" class="form-control" id="completionDate"
                                            name="completionDate">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column my-2">
                                        <label for="totalArea" class="form-label">Total Area (Sq. ft.)</label>
                                        <input type="number" class="form-control" id="totalArea" name="totalArea" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column my-2">
                                        <label for="contactName" class="form-label">Head Contact Name</label>
                                        <input type="text" class="form-control" id="contactName" name="contactName"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column my-2">
                                        <label for="contactPhone" class="form-label">Head Contact Number</label>
                                        <input type="number" class="form-control" id="contactPhone" name="contactPhone"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column my-2">
                                        <label for="totalTowers" class="form-label">Total Towers</label>
                                        <input type="number" class="form-control" id="totalTowers" name="totalTowers"
                                            min="1" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex flex-column my-2">
                                        <label for="propertyAddress" class="form-label">Property Address</label>
                                        <input type="text" class="form-control" id="propertyAddress"
                                            name="propertyAddress" placeholder="Full address" required>
                                    </div>
                                </div>
                                <div class="col-12 mt-4">
                                    <h3 class="h6 mb-2 text-gray-700">Geo-Tagging</h3>
                                    <div class="row g-3 mb-2">
                                        <div class="col-md-6">
                                            <div class="d-flex flex-column my-2">
                                                <label for="latitude" class="form-label">Latitude</label>
                                                <input type="text" class="form-control" id="latitude"
                                                    name="latitude">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex flex-column my-2">
                                                <label for="longitude" class="form-label">Longitude</label>
                                                <input type="text" class="form-control" id="longitude"
                                                    name="longitude">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-secondary my-2" id="map-modal-btn"
                                        data-bs-toggle="modal" data-bs-target="#mapModal">
                                        <i class="bi bi-geo-alt-fill me-2"></i> Pick Location from Map
                                    </button>
                                </div>
                                <div class="col-12 mt-4">
                                    <h3 class="h6 mb-2 text-gray-700">Property Images</h3>
                                    <input type="file" class="form-control" id="propertyImages" name="propertyImages"
                                        multiple>
                                    <div id="propertyImagesPreview" class="image-grid mt-2"></div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane-custom d-none" id="tab2-content" role="tabpanel" aria-labelledby="tab2-tab">
                        <ul class="nav nav-tabs mb-3" id="towerTabs" role="tablist"></ul>
                        <div class="tab-content" id="towerContent"></div>
                    </div>

                    <div class="tab-pane-custom d-none" id="tab3-content" role="tabpanel" aria-labelledby="tab3-tab">
                        <ul class="nav nav-tabs mb-3" id="floorTowerTabs" role="tablist"></ul>
                        <div class="tab-content" id="floorTowerContent"></div>
                    </div>

                    <div class="tab-pane-custom d-none" id="tab4-content" role="tabpanel" aria-labelledby="tab4-tab">
                        <div class="card card-body" id="summaryContainer"></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <button type="button" class="btn btn-secondary d-none" id="prevBtn">Previous</button>
                    <button type="button" class="btn btn-info" id="nextBtn">Next</button>
                    <button type="button" class="btn btn-info d-none" id="submitBtn">Submit</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-header">
                    <h5 class="modal-title" id="mapModalLabel">Select Location on Map</h5>
                    <button type="button" class=" btn btn-info btn-close" data-bs-dismiss="modal" aria-label="Close"><i
                            class="bi bi-x"></i></button>
                </div>
                <div class="modal-body">
                    <div id="googleMap" class="rounded-3 border border-secondary" style="height: 400px; width: 100%;">
                        <img src="{{ asset('public/images/mapImage.png') }}" alt="" class="img-responsive">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-info" id="saveMapLocation">Save Location</button>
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
                    <button type="button" class="btn btn-info btn-close" data-bs-dismiss="modal" aria-label="Close"><i
                            class="bi bi-x"></i></button>
                </div>
                <div class="modal-body text-center">
                    <img id="previewImage" src="" alt="Image Preview" class="img-fluid rounded-3"
                        style="max-height: 80vh;">
                </div>
            </div>
        </div>
    </div>

    <div id="messageBox" class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050; display: none;">
        <div class="alert alert-dark shadow-lg" id="messageText" role="alert"></div>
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
    </style>
    <style>
        /* General form control styling */
        .form-control,
        .form-select {
            border: none;
            border-bottom: 1px solid grey;
            background-color: transparent;
            border-radius: 0;
            transition: all 0.3s ease-in-out;
        }

        /* Specific input field styling from user request */
        [type="text"] {
            border: none;
            border-bottom: 1px solid grey;
            background-color: transparent;
        }

        [type="number"] {
            border: none;
            border-bottom: 1px solid grey;
            background-color: transparent;
        }

        input[type="date"] {
            margin-left: 5px;
            background: transparent;
            border: none;
            border-bottom: 1px solid grey;
        }

        select {
            width: 150px;
            background: transparent;
            border: none;
            border-bottom: 1px solid grey;
        }

        input[type="file"] {
            border: none;
            border-bottom: 1px solid #561C24;
            padding: 5px;
        }

        input[type="file"]::file-selector-button {
            border: 1px solid #999;
            background-color: #561C24;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button:hover {
            background-color: #561c24b9;
            border-color: #666;
        }

        .form-control:focus,
        .form-select:focus {
            border-bottom-color: #561C24;
            box-shadow: none;
        }

        .nav-pills .nav-link.active,
        .nav-pills .nav-link.active:focus,
        .nav-pills .nav-link.active:hover {
            background-color: #561C24 !important;
            color: #fff !important;
            border-bottom: 1px solid #561C24 !important;
        }

        .nav-pills .nav-link {
            border: 1px solid #561C24 !important;
            border-radius: 0.25rem 0.25rem 0 0;
            color: #000;
        }

        .nav-arrow {
            width: calc((100% - 450px) / 4);
            height: 1px;
            background-color: #561C24;
            position: relative;

        }

        .nav-arrow::after {
            content: "\F4F4";
            font-family: "bootstrap-icons";
            font-size: 1.50rem;
            color: #561C24;
            position: absolute;
            top: 50%;
            right: -0.8rem;
            transform: translateY(-50%);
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
@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/jquery.validate.min.js"></script>
    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAad4rz7_SMpSzlSBN-9M6ciWjfk2wStiE&callback=initMap&v=weekly&libraries=places">
    </script>
    <script>
        //heading set and sidebar remove
        $('<h3 class="h3 header-heading">Edit Property </h3>')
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
            // Embed initial data from Laravel blade into a JS variable
            var initialData = @json($property);
            let currentTab = 0;
            let formData = initialData;

            let map, marker, activeLatInput, activeLngInput;

            const generateId = (prefix) => `${prefix}-` + Math.random().toString(36).substr(2, 9).toUpperCase();

            function initMap() {
                const mapElement = document.getElementById('googleMap');
                if (window.google && window.google.maps && mapElement) {
                    map = new google.maps.Map(mapElement, {
                        center: {
                            lat: parseFloat(formData.basic.latitude) || 23.2599,
                            lng: parseFloat(formData.basic.longitude) || 77.4126
                        },
                        zoom: 8,
                        mapId: "MAP_ID",
                    });
                    marker = new google.maps.Marker({
                        position: {
                            lat: parseFloat(formData.basic.latitude) || 23.2599,
                            lng: parseFloat(formData.basic.longitude) || 77.4126
                        },
                        map: map,
                    });
                    google.maps.event.addListener(map, 'click', function(event) {
                        marker.setPosition(event.latLng);
                        if (activeLatInput && activeLngInput) {
                            activeLatInput.val(event.latLng.lat());
                            activeLngInput.val(event.latLng.lng());
                        }
                    });
                }
            }

            window.initMap = initMap;

            function showMessage(message, isError = false) {
                $('#messageText').removeClass('alert-danger alert-success').addClass(isError ? 'alert-danger' :
                    'alert-success').text(message);
                $('#messageBox').fadeIn().delay(3000).fadeOut();
            }

            function showTab(n) {
                $('.tab-pane-custom').addClass('d-none');
                $('.tab-btn').removeClass('active');

                $(`#tab${n + 1}-content`).removeClass('d-none');
                $(`#tab${n + 1}-tab`).addClass('active');

                for (let i = 0; i <= n; i++) {
                    $(`#tab${i + 1}-tab`).prop('disabled', false);
                }
                for (let i = n + 1; i < 4; i++) {
                    $(`#tab${i + 1}-tab`).prop('disabled', true);
                }

                $('#prevBtn').toggleClass('d-none', n === 0);
                $('#nextBtn').toggleClass('d-none', n === 3);
                $('#submitBtn').toggleClass('d-none', n !== 3);
            }

            function populateBasicDetails() {
                $('#propertyName').val(formData.basic.propertyName || '');
                $('#propertyId').val(formData.basic.propertyId || '');
                $('#completionDate').val(formData.basic.completionDate || '');
                $('#totalArea').val(formData.basic.totalArea || '');
                $('#contactName').val(formData.basic.contactName || '');
                $('#contactPhone').val(formData.basic.contactPhone || '');
                $('#totalTowers').val(formData.basic.totalTowers || '');
                $('#propertyAddress').val(formData.basic.propertyAddress || '');
                $('#latitude').val(formData.basic.latitude || '');
                $('#longitude').val(formData.basic.longitude || '');
            }

            function populateImagePreviews(files, containerId) {
                const container = $(`#${containerId}`);
                container.empty();
                files.forEach(file => {
                    const imgHtml =
                        `<img src="${file.url}" alt="${file.name}" class="img-fluid rounded-3 shadow-sm cursor-pointer" data-bs-toggle="modal" data-bs-target="#imagePreviewModal" onclick="$('#previewImage').attr('src', this.src);">`;
                    container.append(imgHtml);
                });
            }

            async function updateFormData() {
                formData.basic.propertyName = $('#propertyName').val();
                formData.basic.propertyAddress = $('#propertyAddress').val();
                formData.basic.completionDate = $('#completionDate').val();
                formData.basic.totalArea = $('#totalArea').val();
                formData.basic.contactName = $('#contactName').val();
                formData.basic.contactPhone = $('#contactPhone').val();
                formData.basic.totalTowers = $('#totalTowers').val();
                formData.basic.latitude = $('#latitude').val();
                formData.basic.longitude = $('#longitude').val();

                const basicImagesFiles = document.getElementById('propertyImages').files;
                const basicImagesData = [];
                for (const file of basicImagesFiles) {
                    basicImagesData.push({
                        name: file.name,
                        url: URL.createObjectURL(file)
                    });
                }
                formData.basic.images = basicImagesData;

                $('.tower-form-tab').each(function(towerIndex) {
                    const towerName = $(this).find('.tower-name').val();
                    const inchargeName = $(this).find('.tower-incharge').val();
                    const floorCount = parseInt($(this).find('.tower-floor-count').val()) || 0;
                    const lat = $(this).find('.tower-lat').val();
                    const lng = $(this).find('.tower-lng').val();

                    const towerImagesFiles = $(this).find('.tower-images')[0].files;
                    const towerImagesData = [];
                    for (const file of towerImagesFiles) {
                        towerImagesData.push({
                            name: file.name,
                            url: URL.createObjectURL(file)
                        });
                    }

                    if (!formData.towers[towerIndex]) {
                        formData.towers[towerIndex] = {
                            towerId: generateId('TID'),
                            floors: []
                        };
                    }
                    $.extend(formData.towers[towerIndex], {
                        name: towerName,
                        inchargeName,
                        floorCount,
                        latitude: lat,
                        longitude: lng,
                        images: towerImagesData
                    });
                });

                $('.floor-form-tab').each(function() {
                    const parts = $(this).attr('id').split('-');
                    const towerIndex = parseInt(parts[2]);
                    const floorIndex = parseInt(parts[3]);

                    const flats = [];
                    $(this).find('.flat-details-group').each(function() {
                        const flatData = {
                            flatId: $(this).data('flat-id'),
                            name: $(this).find('.flat-name').val(),
                            areaType: $(this).find('.flat-area-type').val(),
                            customFields: []
                        };
                        $(this).find('.custom-field-group').each(function() {
                            flatData.customFields.push({
                                name: $(this).find('.custom-field-name').val(),
                                value: $(this).find('.custom-field-value').val()
                            });
                        });
                        flats.push(flatData);
                    });

                    if (!formData.towers[towerIndex].floors[floorIndex]) {
                        formData.towers[towerIndex].floors[floorIndex] = {
                            flats: []
                        };
                    }
                    formData.towers[towerIndex].floors[floorIndex].flats = flats;
                });
            }

            function generateTowerTabs(count) {
                const towerTabs = $('#towerTabs');
                const towerContent = $('#towerContent');
                towerTabs.empty();
                towerContent.empty();

                while (formData.towers.length < count) {
                    formData.towers.push({
                        towerId: generateId('TID'),
                        name: '',
                        inchargeName: '',
                        floorCount: 1,
                        floors: [],
                        images: []
                    });
                }
                formData.towers = formData.towers.slice(0, count);

                for (let i = 0; i < count; i++) {
                    const tower = formData.towers[i];
                    const isActive = i === 0 ? 'active' : '';
                    const isHidden = i !== 0 ? 'd-none' : '';

                    const tabItem =
                        `<li class="nav-item"><button class="nav-link rounded-top-2 fw-bold tower-tab-btn ${isActive}" id="tower-tab-${i}" type="button" role="tab" aria-selected="${i === 0}">Tower ${i + 1}</button></li>`;
                    towerTabs.append(tabItem);

                    const contentItem = `
                        <div class="tab-pane-custom tower-form-tab ${isHidden}" id="tower-content-${i}" role="tabpanel" aria-labelledby="tower-tab-${i}">
                            <div class="d-flex justify-content-end mb-3">
                                <button type="button" class="btn btn-outline-primary btn-sm copy-prev-tower-btn" data-tower-index="${i}" ${i === 0 ? 'disabled' : ''}>
                                    <i class="bi bi-back me-2"></i>Copy from Previous Tower
                                </button>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="d-flex flex-column my-2">
                                        <label class="form-label">Tower Name</label>
                                        <input type="text" class="form-control tower-name" value="${tower.name || ''}" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column my-2">
                                        <label class="form-label">Tower ID</label>
                                        <input type="text" class="form-control tower-id" value="${tower.towerId}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column my-2">
                                        <label class="form-label">Incharge Name</label>
                                        <input type="text" class="form-control tower-incharge" value="${tower.inchargeName || ''}" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex flex-column my-2">
                                        <label class="form-label">Floor Count</label>
                                        <input type="number" class="form-control tower-floor-count" min="1" value="${tower.floorCount}" required>
                                    </div>
                                </div>
                                <div class="col-12 mt-4">
                                    <h3 class="h6 mb-2 text-gray-700">Geo-Tagging</h3>
                                    <div class="row g-3 mb-2">
                                        <div class="col-md-6">
                                            <div class="d-flex flex-column my-2">
                                                <label class="form-label">Latitude</label>
                                                <input type="text" class="form-control tower-lat" value="${tower.latitude || ''}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex flex-column my-2">
                                                <label class="form-label">Longitude</label>
                                                <input type="text" class="form-control tower-lng" value="${tower.longitude || ''}">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-secondary tower-map-btn my-2" data-bs-toggle="modal" data-bs-target="#mapModal">
                                        <i class="bi bi-geo-alt-fill me-2"></i> Pick Location from Map
                                    </button>
                                </div>
                                <div class="col-12 mt-4">
                                    <h3 class="h6 mb-2 text-gray-700">Tower Images</h3>
                                    <input type="file" class="form-control tower-images" multiple>
                                    <div id="towerImagesPreview-${i}" class="image-grid mt-2"></div>
                                </div>
                            </div>
                        </div>
                    `;
                    towerContent.append(contentItem);
                    if (tower.images) {
                        populateImagePreviews(tower.images, `towerImagesPreview-${i}`);
                    }
                }

                $('.tower-tab-btn').on('click', function() {
                    $('.tower-tab-btn').removeClass('active');
                    $(this).addClass('active');
                    $('.tower-form-tab').addClass('d-none');
                    const index = $(this).parent().index();
                    $(`#tower-content-${index}`).removeClass('d-none');
                });
            }

            function generateFloorTabs() {
                const floorTowerTabs = $('#floorTowerTabs');
                const floorTowerContent = $('#floorTowerContent');
                floorTowerTabs.empty();
                floorTowerContent.empty();

                formData.towers.forEach((tower, towerIndex) => {
                    const towerTabItem =
                        `<li class="nav-item"><button class="nav-link rounded-top-2 fw-bold floor-tower-tab-btn ${towerIndex === 0 ? 'active' : ''}" id="floor-tower-tab-${towerIndex}" type="button" role="tab" aria-selected="${towerIndex === 0}">Tower ${towerIndex + 1}</button></li>`;
                    floorTowerTabs.append(towerTabItem);

                    const towerContentItem =
                        `<div class="tab-pane-custom ${towerIndex === 0 ? '' : 'd-none'}" id="floor-tower-content-${towerIndex}" role="tabpanel" aria-labelledby="floor-tower-tab-${towerIndex}"><ul class="nav nav-tabs mb-3" role="tablist" id="floorTabs-${towerIndex}"></ul><div class="tab-content" id="floorContent-${towerIndex}"></div></div>`;
                    floorTowerContent.append(towerContentItem);

                    const floorTabs = $(`#floorTabs-${towerIndex}`);
                    const floorContent = $(`#floorContent-${towerIndex}`);

                    if (tower.floorCount > 0) {
                        while (tower.floors.length < tower.floorCount) {
                            tower.floors.push({
                                floors: []
                            });
                        }
                        tower.floors = tower.floors.slice(0, tower.floorCount);

                        for (let i = 0; i < tower.floorCount; i++) {
                            const floorTabItem =
                                `<li class="nav-item"><button class="nav-link rounded-top-2 floor-tab-btn ${i === 0 && towerIndex === 0 ? 'active' : ''}" id="floor-tab-${towerIndex}-${i}" type="button" role="tab" aria-selected="${i === 0}">Floor ${i + 1}</button></li>`;
                            floorTabs.append(floorTabItem);
                            const floorContentItem = `
                                <div class="tab-pane-custom floor-form-tab ${i === 0 && towerIndex === 0 ? '' : 'd-none'}" id="floor-content-${towerIndex}-${i}" role="tabpanel" aria-labelledby="floor-tab-${towerIndex}-${i}">
                                    <div class="d-flex justify-content-end mb-3">
                                        <button type="button" class="btn btn-outline-primary btn-sm copy-prev-floor-btn" data-tower-index="${towerIndex}" data-floor-index="${i}" ${i === 0 ? 'disabled' : ''}>
                                            <i class="bi bi-back me-2"></i>Copy from Previous Floor
                                        </button>
                                        <button type="button" class="btn btn-outline-primary btn-sm ms-2 copy-prev-tower-flats-btn" data-tower-index="${towerIndex}" data-floor-index="${i}" ${towerIndex === 0 ? 'disabled' : ''}>
                                            <i class="bi bi-buildings-fill me-2"></i>Copy from Previous Tower
                                        </button>
                                    </div>
                                    <div id="flatContainer-${towerIndex}-${i}" class="space-y-4"></div>
                                    <button type="button" class="btn btn-outline-primary btn-sm mt-3 add-flat-btn">
                                        <i class="bi bi-plus-circle me-2"></i>Add Flat
                                    </button>
                                </div>
                            `;
                            floorContent.append(floorContentItem);

                            const flatContainer = $(`#flatContainer-${towerIndex}-${i}`);
                            if (tower.floors[i] && tower.floors[i].flats) {
                                tower.floors[i].flats.forEach(flat => addFlatInputs(flat, flatContainer));
                            }
                        }
                    } else {
                        floorContent.html(
                            `<div class="alert alert-info">No floors specified for this tower.</div>`);
                    }
                });

                $('.floor-tower-tab-btn').on('click', function() {
                    $('.floor-tower-tab-btn').removeClass('active');
                    $(this).addClass('active');
                    $('#floorTowerContent > .tab-pane-custom').addClass('d-none');
                    const index = $(this).parent().index();
                    $(`#floor-tower-content-${index}`).removeClass('d-none');
                });

                $('.floor-tab-btn').on('click', function() {
                    const parentTowerTabId = $(this).closest('.tab-pane-custom').attr('id');
                    $(`#${parentTowerTabId} .floor-tab-btn`).removeClass('active');
                    $(this).addClass('active');
                    $(`#${parentTowerTabId} .floor-form-tab`).addClass('d-none');
                    const targetId = $(this).attr('id').replace('floor-tab-', 'floor-content-');
                    $(`#${targetId}`).removeClass('d-none');
                });
            }

            function addFlatInputs(flatData, container) {
                const flatId = flatData?.flatId || generateId('FID');
                const flatName = flatData?.name || '';
                const flatAreaType = flatData?.areaType || '2BHK';
                const flatHtml = `
                    <div class="card shadow-sm p-3 mb-3 flat-details-group" data-flat-id="${flatId}">
                        <div class="d-flex justify-content-end mb-2">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-flat-btn">
                                <i class="bi bi-x-circle"></i>
                            </button>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="d-flex flex-column my-2">
                                    <div class="d-flex">
                                        <label class="form-label">Flat Number/Name</label>
                                        <input type="text" class="form-control flat-name" value="${flatName}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex flex-column my-2">
                                    <div class="d-flex">
                                        <label class="form-label">Area Type</label>
                                        <select class="form-select flat-area-type" required>
                                            <option value="1BHK" ${flatAreaType === '1BHK' ? 'selected' : ''}>1BHK</option>
                                            <option value="2BHK" ${flatAreaType === '2BHK' ? 'selected' : ''}>2BHK</option>
                                            <option value="3BHK" ${flatAreaType === '3BHK' ? 'selected' : ''}>3BHK</option>
                                            <option value="4BHK" ${flatAreaType === '4BHK' ? 'selected' : ''}>4BHK</option>
                                            <option value="Studio" ${flatAreaType === 'Studio' ? 'selected' : ''}>Studio</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="text-gray-600">Custom Fields</h6>
                                <button type="button" class="btn btn-sm btn-outline-info add-custom-field-btn">
                                    <i class="bi bi-plus-circle"></i>
                                </button>
                            </div>
                            <div class="custom-fields-container"></div>
                        </div>
                    </div>
                `;
                const flatElement = $(flatHtml);
                container.append(flatElement);

                if (flatData?.customFields) {
                    flatData.customFields.forEach(field => addCustomFieldInputs(field.name, field.value, flatElement
                        .find('.custom-fields-container')));
                }

                flatElement.find('.add-custom-field-btn').on('click', function() {
                    addCustomFieldInputs('', '', flatElement.find('.custom-fields-container'));
                });

                flatElement.find('.remove-flat-btn').on('click', function() {
                    $(this).closest('.flat-details-group').remove();
                });
            }

            function addCustomFieldInputs(name, value, container) {
                const fieldHtml = `
                    <div class="row g-2 mb-2 custom-field-group">
                        <div class="col-5">
                            <input type="text" class="form-control form-control-sm custom-field-name" value="${name}" placeholder="Field Name">
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control form-control-sm custom-field-value" value="${value}" placeholder="Value">
                        </div>
                        <div class="col-2 d-flex align-items-center">
                            <button type="button" class="btn btn-sm btn-outline-danger w-100 remove-custom-field-btn">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
                const fieldElement = $(fieldHtml);
                container.append(fieldElement);
                fieldElement.find('.remove-custom-field-btn').on('click', function() {
                    $(this).closest('.custom-field-group').remove();
                });
            }

            // function updateSummary() {
            //     const summaryContainer = $('#summaryContainer');
            //     summaryContainer.empty();

            //     const basicHtml = `
        //         <div class="card shadow-sm mb-4">
        //             <div class="card-header fw-bold text-white" style="background-color: #561C24;"><i class="bi bi-info-circle-fill me-2"></i>Basic Details</div>
        //             <div class="card-body">
        //                 <div class="row g-3 small">
        //                     <div class="col-md-4"><strong>Property Name:</strong> ${formData.basic.propertyName}</div>
        //                     <div class="col-md-4"><strong>Property ID:</strong> ${formData.basic.propertyId}</div>
        //                     <div class="col-md-4"><strong>Address:</strong> ${formData.basic.propertyAddress}</div>
        //                     <div class="col-md-4"><strong>Completion Date:</strong> ${formData.basic.completionDate}</div>
        //                     <div class="col-md-4"><strong>Total Area:</strong> ${formData.basic.totalArea} sq. ft.</div>
        //                     <div class="col-md-4"><strong>Head Contact:</strong> ${formData.basic.contactName} (${formData.basic.contactPhone})</div>
        //                     <div class="col-md-4"><strong>Total Towers:</strong> ${formData.basic.totalTowers}</div>
        //                     <div class="col-md-8"><strong>Location:</strong> Lat ${formData.basic.latitude}, Lng ${formData.basic.longitude}</div>
        //                 </div>
        //                 <div class="mt-4">
        //                     <h6 class="fw-bold">Property Images</h6>
        //                     <div class="image-grid">
        //                         ${formData.basic.images.map(img => `<img src="${img.url}" alt="${img.name}" class="img-fluid rounded-3 shadow-sm cursor-pointer" data-bs-toggle="modal" data-bs-target="#imagePreviewModal" onclick="$('#previewImage').attr('src', this.src);">`).join('')}
        //                     </div>
        //                 </div>
        //             </div>
        //         </div>
        //     `;
            //     summaryContainer.append(basicHtml);

            //     formData.towers.forEach((tower, towerIndex) => {
            //         const towerCard = $(`
        //             <div class="card shadow-sm mb-4">
        //                 <div class="card-header fw-bold text-white" style="background-color: #561C24;"><i class="bi bi-building-fill me-2"></i>Tower ${towerIndex + 1}: ${tower.name}</div>
        //                 <div class="card-body">
        //                     <div class="row g-3 small mb-3">
        //                         <div class="col-md-4"><strong>Tower ID:</strong> ${tower.towerId}</div>
        //                         <div class="col-md-4"><strong>Incharge Name:</strong> ${tower.inchargeName}</div>
        //                         <div class="col-md-4"><strong>Floor Count:</strong> ${tower.floorCount}</div>
        //                         <div class="col-md-12"><strong>Location:</strong> Lat ${tower.latitude}, Lng ${tower.longitude}</div>
        //                     </div>
        //                     <div class="mb-3">
        //                         <h6 class="fw-bold">Tower Images</h6>
        //                         <div class="image-grid">
        //                             ${tower.images.map(img => `<img src="${img.url}" alt="${img.name}" class="img-fluid rounded-3 shadow-sm cursor-pointer" data-bs-toggle="modal" data-bs-target="#imagePreviewModal" onclick="$('#previewImage').attr('src', this.src);">`).join('')}
        //                         </div>
        //                     </div>
        //                     <div class="floor-summary-container"></div>
        //                 </div>
        //             </div>
        //         `);
            //         summaryContainer.append(towerCard);

            //         const floorSummaryContainer = towerCard.find('.floor-summary-container');
            //         if (tower.floors && tower.floors.length > 0) {
            //             tower.floors.forEach((floor, floorIndex) => {
            //                 const floorHtml = `
        //                     <div class="card card-body bg-light p-3 mt-3">
        //                         <h6 class="fw-bold">Floor ${floorIndex + 1}</h6>
        //                         <div class="flat-list"></div>
        //                     </div>
        //                 `;
            //                 floorSummaryContainer.append(floorHtml);
            //                 const flatList = floorSummaryContainer.find('.flat-list').last();
            //                 if (floor.flats.length === 0) {
            //                     flatList.append(
            //                         `<p class="small text-muted mb-0">No flats entered.</p>`);
            //                 } else {
            //                     floor.flats.forEach(flat => {
            //                         const customFieldsHtml = flat.customFields.length > 0 ? `
        //                             <div class="mt-2 small">
        //                                 <h6 class="fw-bold mb-1">Custom Fields:</h6>
        //                                 <ul class="list-unstyled ms-3 mb-0">
        //                                     ${flat.customFields.map(field => `<li><strong>${field.name}:</strong> ${field.value}</li>`).join('')}
        //                                 </ul>
        //                             </div>` : '';
            //                         const flatHtml = `
        //                             <div class="card card-body p-2 mb-2 bg-white border small">
        //                                 <strong>Flat Name:</strong> ${flat.name || 'N/A'}<br>
        //                                 <strong>Area Type:</strong> ${flat.areaType || 'N/A'}
        //                                 ${customFieldsHtml}
        //                             </div>
        //                         `;
            //                         flatList.append(flatHtml);
            //                     });
            //                 }
            //             });
            //         }
            //     });
            // }
            function updateSummary() {
                const summaryContainer = $('#summaryContainer');
                summaryContainer.empty();

                // Helper function to generate the list of flats for a floor
                const generateFlatsHtml = (flats) => {
                    if (!flats || flats.length === 0) {
                        return `<p class="text-muted small">No flats found on this floor.</p>`;
                    }
                    return flats.map(flat => {
                        const customFieldsHtml = (!flat.customFields || flat.customFields.length ===
                            0) ? '' : `
                                <div class="ml-5">
                                    <h6 class="fw-bold mb-1 small">Custom Fields:</h6>
                                    <ul class="list-unstyled ms-3 small mb-0">
                                        ${flat.customFields.map(field => `<li><strong>${field.name}:</strong> ${field.value}</li>`).join('')}
                                    </ul>
                                </div>
                            `;

                        return `
                                <div class="card card-body p-2 mb-1 bg-white border text-dark">
                                    <div class="d-flex justify-content-around align-items-center">
                                        <div class="small">
                                            <strong>Flat Name:</strong> ${flat.name || 'N/A'} <br>
                                            <strong>Area Type:</strong> ${flat.areaType || 'N/A'}
                                        </div>
                                        ${customFieldsHtml}
                                    </div>
                                </div>
                            `;
                    }).join('');
                };

                // Helper function to generate the list of floors for a tower
                const generateFloorsHtml = (floors) => {
                    if (!floors || floors.length === 0) {
                        return `<p class="text-muted">No floors found for this tower.</p>`;
                    }
                    return floors.map((floor, floorIndex) => `
                        <div class="card bg-light p-2 mb-2">
                            <h6 class="fw-bold mb-2">Floor ${floorIndex + 1}</h6>
                            ${generateFlatsHtml(floor.flats)}
                        </div>
                    `).join('');
                };

                // Generate HTML for the "Towers & Flats" tab content
                const towersHtml = (formData.towers && formData.towers.length > 0) ? formData.towers.map((tower,
                    towerIndex) => `
                            <div class="card shadow-sm mb-3">
                                <div class="card-header bg-secondary text-white fw-bold">
                                    Tower ${towerIndex + 1}: ${tower.name}
                                </div>
                                <div class="card-body text-dark">
                                    <div class="row g-2 mb-3 small">
                                        <div class="col-md-4"><strong>ID:</strong> ${tower.towerId || 'N/A'}</div>
                                        <div class="col-md-4"><strong>Incharge:</strong> ${tower.inchargeName || 'N/A'}</div>
                                        <div class="col-md-4"><strong>Floor Count:</strong> ${tower.floorCount || 0}</div>
                                    </div>
                                    ${generateFloorsHtml(tower.floors)}
                                </div>
                            </div>
                        `).join('') : '<div class="alert alert-info">No towers found for this property.</div>';

                // Generate HTML for the "Property Images" tab content
                const imagesHtml = (formData.basic.images && formData.basic.images.length > 0) ? formData.basic
                    .images.map(img => `
                        <img src="${img.url}" alt="${img.name}"
                            class="img-fluid img-thumbnail img-responsive shadow-sm cursor-pointer"
                            data-bs-toggle="modal" data-bs-target="#imagePreviewModal"
                            onclick="$('#previewImage').attr('src', this.src);">
                    `).join('') : '<div class="alert alert-info col-12">No images found for this property.</div>';


                // The main HTML structure
                const summaryHtml = `
                    <div class="card shadow">
                        <div class="card-body">
                            <h1 class="h3 text-dark mb-3">${formData.basic.propertyName}</h1>

                            <div class="row g-4 mb-3 small">
                                <div class="col-md-6">
                                    <p class="mb-2"><strong>Property ID:</strong> ${formData.basic.propertyId}</p>
                                    <p class="mb-2"><strong>Total Area:</strong> ${formData.basic.totalArea} sq. ft.</p>
                                    <p class="mb-0"><strong>Completion Date:</strong> ${formData.basic.completionDate}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-2"><strong>Address:</strong> ${formData.basic.propertyAddress}</p>
                                    <p class="mb-2"><strong>Head Contact:</strong> ${formData.basic.contactName} (${formData.basic.contactPhone})</p>
                                    <p class="mb-0"><strong>Location:</strong> Lat ${formData.basic.latitude}, Lng ${formData.basic.longitude}</p>
                                </div>
                            </div>

                            <ul class="nav nav-tabs mb-3" id="propertyTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="towers-tab" data-bs-toggle="tab" data-bs-target="#towers" type="button" role="tab" aria-controls="towers" aria-selected="true">Towers & Flats</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="images-tab" data-bs-toggle="tab" data-bs-target="#images" type="button" role="tab" aria-controls="images" aria-selected="false">Property Images</button>
                                </li>
                            </ul>

                            <div class="tab-content" id="propertyTabContent">
                                <div class="tab-pane fade show active" id="towers" role="tabpanel" aria-labelledby="towers-tab">
                                    ${towersHtml}
                                </div>
                                <div class="tab-pane fade" id="images" role="tabpanel" aria-labelledby="images-tab">
                                    <div class="image-grid">
                                        ${imagesHtml}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                summaryContainer.append(summaryHtml);
            }

            function validateForm(form) {
                let isValid = true;
                $(form).find('[required]').each(function() {
                    if ($(this).val().trim() === '') {
                        $(this).addClass('is-invalid');
                        isValid = false;
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });
                return isValid;
            }

            // Event Listeners
            $('#nextBtn').on('click', function() {
                updateFormData();
                if (currentTab === 0) {
                    if (validateForm('#basicDetailForm')) {
                        const totalTowers = parseInt($('#totalTowers').val());
                        generateTowerTabs(totalTowers);
                        currentTab++;
                        showTab(currentTab);
                    } else {
                        showMessage('Please fill all required fields.', true);
                    }
                } else if (currentTab === 1) {
                    const totalTowers = parseInt($('#totalTowers').val());
                    const currentTowerPane = $('.tower-form-tab:not(.d-none)');
                    const currentTowerIndex = $('.tower-form-tab').index(currentTowerPane);

                    if (validateForm(currentTowerPane)) {
                        if (currentTowerIndex < totalTowers - 1) {
                            $(`#tower-tab-${currentTowerIndex + 1}`).trigger('click');
                        } else {
                            generateFloorTabs();
                            currentTab++;
                            showTab(currentTab);
                        }
                    } else {
                        showMessage('Please fill all required fields.', true);
                    }
                } else if (currentTab === 2) {
                    const totalTowers = formData.towers.length;
                    const activeTowerTab = $('#floorTowerTabs .nav-link.active');
                    const activeTowerIndex = activeTowerTab.parent().index();

                    const activeFloorTab = $(`#floorTabs-${activeTowerIndex} .nav-link.active`);
                    const activeFloorIndex = activeFloorTab.parent().index();

                    const currentFloorPane = $(`#floor-content-${activeTowerIndex}-${activeFloorIndex}`);
                    const totalFloorsInCurrentTower = formData.towers[activeTowerIndex]?.floorCount;

                    if (validateForm(currentFloorPane)) {
                        if (activeFloorIndex < totalFloorsInCurrentTower - 1) {
                            $(`#floor-tab-${activeTowerIndex}-${activeFloorIndex + 1}`).trigger('click');
                        } else if (activeTowerIndex < totalTowers - 1) {
                            $(`#floor-tower-tab-${activeTowerIndex + 1}`).trigger('click');
                        } else {
                            updateSummary();
                            currentTab++;
                            showTab(currentTab);
                        }
                    } else {
                        showMessage('Please fill all required fields.', true);
                    }
                }
            });

            $('#prevBtn').on('click', function() {
                updateFormData();
                currentTab--;
                showTab(currentTab);
            });

            $('#submitBtn').on('click', function() {
                updateFormData();
                console.log("Final form data:", formData);
                showMessage("Form data updated in console!");
            });

            $('#mapModal').on('show.bs.modal', function(e) {
                const relatedBtn = $(e.relatedTarget);
                const parentTab = relatedBtn.closest('.tower-form-tab');
                if (parentTab.length) {
                    activeLatInput = parentTab.find('.tower-lat');
                    activeLngInput = parentTab.find('.tower-lng');
                } else {
                    activeLatInput = $('#latitude');
                    activeLngInput = $('#longitude');
                }
                const lat = parseFloat(activeLatInput.val());
                const lng = parseFloat(activeLngInput.val());
                if (!isNaN(lat) && !isNaN(lng) && window.google && map) {
                    const pos = {
                        lat,
                        lng
                    };
                    map.setCenter(pos);
                    marker.setPosition(pos);
                }
            });

            $('#saveMapLocation').on('click', function() {
                if (marker) {
                    const position = marker.getPosition();
                    if (activeLatInput) activeLatInput.val(position.lat());
                    if (activeLngInput) activeLngInput.val(position.lng());
                }
                $('#mapModal').modal('hide');
            });

            $(document).on('click', '.copy-prev-floor-btn', async function() {
                await updateFormData();
                const towerIndex = parseInt($(this).data('tower-index'));
                const floorIndex = parseInt($(this).data('floor-index'));

                if (floorIndex > 0) {
                    const prevFloorFlats = formData.towers[towerIndex].floors[floorIndex - 1]?.flats ||
                        [];
                    const currentFlatContainer = $(`#flatContainer-${towerIndex}-${floorIndex}`);
                    currentFlatContainer.empty();
                    prevFloorFlats.forEach(flat => {
                        addFlatInputs(flat, currentFlatContainer);
                    });
                    showMessage('Flats copied from previous floor!');
                } else {
                    showMessage('No previous floor to copy from.', true);
                }
            });

            $(document).on('click', '.copy-prev-tower-btn', async function() {
                await updateFormData();
                const towerIndex = parseInt($(this).data('tower-index'));

                if (towerIndex > 0) {
                    const prevTower = formData.towers[towerIndex - 1];
                    const currentTowerPane = $(`#tower-content-${towerIndex}`);

                    currentTowerPane.find('.tower-name').val(prevTower.name);
                    currentTowerPane.find('.tower-incharge').val(prevTower.inchargeName);
                    currentTowerPane.find('.tower-floor-count').val(prevTower.floorCount);
                    currentTowerPane.find('.tower-lat').val(prevTower.latitude);
                    currentTowerPane.find('.tower-lng').val(prevTower.longitude);

                    formData.towers[towerIndex].floors = JSON.parse(JSON.stringify(prevTower.floors));

                    showMessage('Details copied from previous tower!');
                } else {
                    showMessage('No previous tower to copy from.', true);
                }
            });

            $(document).on('click', '.copy-prev-tower-flats-btn', async function() {
                await updateFormData();
                const towerIndex = parseInt($(this).data('tower-index'));
                const floorIndex = parseInt($(this).data('floor-index'));

                if (towerIndex > 0 && formData.towers[towerIndex - 1]?.floors[floorIndex]) {
                    const prevTowerFlats = formData.towers[towerIndex - 1].floors[floorIndex].flats ||
                    [];
                    const currentFlatContainer = $(`#flatContainer-${towerIndex}-${floorIndex}`);
                    currentFlatContainer.empty();
                    prevTowerFlats.forEach(flat => {
                        addFlatInputs(flat, currentFlatContainer);
                    });
                    showMessage(`Flats copied from Floor ${floorIndex + 1} of the previous tower!`);
                } else {
                    showMessage('No flat data to copy from the previous tower.', true);
                }
            });

            $(document).on('click', '.add-flat-btn', function() {
                const container = $(this).prev();
                const lastFlatGroup = container.find('.flat-details-group').last();
                if (lastFlatGroup.length) {
                    const lastFlatData = {
                        flatId: generateId('FID'),
                        name: lastFlatGroup.find('.flat-name').val(),
                        areaType: lastFlatGroup.find('.flat-area-type').val(),
                        customFields: []
                    };
                    lastFlatGroup.find('.custom-field-group').each(function() {
                        lastFlatData.customFields.push({
                            name: $(this).find('.custom-field-name').val(),
                            value: $(this).find('.custom-field-value').val()
                        });
                    });
                    addFlatInputs(lastFlatData, container);
                } else {
                    addFlatInputs(null, container);
                }
            });

            // Initial form population
            function populateFormWithData() {
                populateBasicDetails();
                // We'll generate towers and floors only when the user navigates to those tabs.
                // This prevents loading all tabs at once and keeps the page fast.
            }

            populateFormWithData();
            showTab(currentTab);
        });
    </script>
@endpush
