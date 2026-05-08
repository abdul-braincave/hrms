@extends('layout.wrapper')

@section('title', 'Edit Land Plot')

@section('content')
    <style>
        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }

        /* --- Wizard/Stepper Tab Styles (Specific to #plotTabs) --- */
        #plotTabs.nav-tabs {
            border-bottom: none;
            display: flex;
            /* gap: 20px; */
            /* Removed gap to let arrows connect */
        }

        #plotTabs.nav-tabs .nav-item {
            /* flex-grow: 1; */
            /* Removed flex-grow to keep tabs at natural width */
            margin-right: 20px;
            /* Space for the arrow */
        }

        #plotTabs.nav-tabs .nav-item:last-child {
            margin-right: 0;
        }


        #plotTabs.nav-tabs .nav-link {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            color: #495057;
            padding: 0.6rem 1.5rem;
            /* Adjusted padding to match arrow height */
            text-align: center;
            position: relative;
            border-radius: 0;
            margin: 0;
            transition: all 0.3s ease;
            font-weight: 600;
            white-space: nowrap;
        }

        #plotTabs.nav-tabs .nav-link:not(.active) {
            background-color: #e9ecef;
            color: #6c757d;
        }

        #plotTabs.nav-tabs .nav-link.active {
            background-color: #0d6efd !important;
            color: #fff !important;
            border-color: #0d6efd;
        }

        #plotTabs.nav-tabs .nav-link.disabled {
            background-color: #f8f9fa;
            color: #adb5bd;
        }

        /* Arrow Shape */
        #plotTabs.nav-tabs .nav-link:not(:last-child)::after {
            content: "";
            position: absolute;
            right: -20px;
            /* Width of the arrow */
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-top: 22px solid transparent;
            /* Half-height, matches padding */
            border-bottom: 22px solid transparent;
            /* Half-height, matches padding */
            border-left: 20px solid;
            /* This creates the arrow */
            z-index: 10;
        }

        /* Set arrow color based on state */
        #plotTabs.nav-tabs .nav-link:not(:last-child)::after {
            border-left-color: #e9ecef;
            /* Default for non-active */
        }

        #plotTabs.nav-tabs .nav-link.active:not(:last-child)::after {
            border-left-color: #0d6efd;
            /* Active tab arrow color */
        }

        #plotTabs.nav-tabs .nav-link.disabled:not(:last-child)::after {
            border-left-color: #f8f9fa;
        }

        /* --- End Wizard Styles --- */


        .tab-content {
            margin-top: 20px;
        }

        .form-label {
            font-weight: 600;
        }

        .preview-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
        }

        .plot-card {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-bottom: 15px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .plot-card h6 {
            font-weight: 700;
        }

        /* Styles for image previews in finish tab */
        .image-preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }

        .img-thumbnail-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 2px;
            position: relative;
        }

        /* Finish Tab Preview Improvements */
        .summary-card {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            height: 100%;
        }

        .summary-card h5 {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }

        .summary-item strong {
            color: #343a40;
            white-space: nowrap;
            margin-right: 15px;
        }

        .summary-item span {
            color: #6c757d;
            text-align: right;
        }

        #previewPlotsContent {
            max-height: 600px;
            overflow-y: auto;
            padding-right: 10px;
        }

        /* Existing Image Styling */
        .existing-image-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px;
            background: #fdfdfd;
            border: 1px solid #eee;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .existing-image-wrapper {
            position: relative;
        }

        .existing-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
        }

        .remove-image-btn {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 20px;
            height: 20px;
            background: red;
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            z-index: 10;
        }

        /* jQuery Validation Error Styles */
        .is-invalid {
            border-color: #dc3545 !important;
        }

        .invalid-feedback {
            color: #dc3545;
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: .875em;
        }
    </style>

    <div class="card shadow rounded-3 mt-4">
        <div class="card-header bg-white d-flex justify-content-end align-items-center">
            {{-- <h4 class="mb-0">Edit Land Plot</h4> --}}
            <a href="{{ route('land.plot.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
        </div>

        <div class="card-body">
            <!-- Pass $land object from controller to JS -->
            <script>
                // This view expects the variable $land from the controller
                // e.g., return view('...', compact('land'));
                const landData = @json($land ?? null);
            </script>

            <ul class="nav nav-tabs d-flex justify-content-around" id="plotTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic"
                        type="button" role="tab">1. Basic Info</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="plots-tab" data-bs-toggle="tab" data-bs-target="#plots" type="button"
                        role="tab" disabled>2. Plots</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="finish-tab" data-bs-toggle="tab" data-bs-target="#finish" type="button"
                        role="tab" disabled>3. Finish</button>
                </li>
            </ul>

            <div class="tab-content" id="plotTabsContent">
                {{-- BASIC INFO TAB --}}
                <div class="tab-pane fade show active" id="basic" role="tabpanel">
                    <form id="basicForm">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Land Name</label>
                                <input type="text" class="form-control" name="land_name" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Land ID</label>
                                <input type="text" class="form-control" id="landId" name="land_id" readonly>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Completion Date</label>
                                <input type="date" class="form-control" name="completion_date">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Total Area (sq.ft.)</label>
                                <input type="text" class="form-control" name="land_area" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Height (ft)</label>
                                <input type="text" class="form-control" id="landHeight" name="land_height"
                                    value="">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Width (ft)</label>
                                <input type="text" class="form-control" id="landwidth" name="land_width"
                                    value="">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Row</label>
                                <input type="text" class="form-control" id="landRow" name="land_row" value="">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Column</label>
                                <input type="text" class="form-control" id="landColumn" name="land_column"
                                    value="">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Assign To Person</label>
                                <input type="text" class="form-control" name="assigned_to">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Contact Number</label>
                                <input type="text" class="form-control" name="contact_number">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Plots Count</label>
                                <input type="number" id="plotCount" class="form-control" name="plots_count" min="1"
                                    required readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="2"></textarea>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Latitude</label>
                                <input type="text" class="form-control" id="latitude" name="latitude"
                                    placeholder="Lat">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Longitude</label>
                                <input type="text" class="form-control" id="longitude" name="longitude"
                                    placeholder="Lng">
                            </div>
                            <div class="col-md-12 mb-3 text-end">
                                <button type="button" class="btn btn-outline-primary btn-sm" id="pickLocationBtn">
                                    <i class="bi bi-geo-alt"></i> Pick from Map
                                </button>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3"></textarea>
                            </div>

                            <!-- Existing Main Images -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Current Images</label>
                                <div class="existing-image-container" id="mainExistingImages">
                                    <!-- Existing images will be loaded here by JS -->
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Add More Images</label>
                                <input type="file" class="form-control" id="mainImagesInput" name="main_images[]" multiple
                                    accept="image/*">
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="button" class="btn btn-primary" id="nextToPlots">Next</button>
                        </div>
                    </form>
                </div>

                {{-- PLOTS TAB --}}
                <div class="tab-pane fade" id="plots" role="tabpanel">
                    <ul class="nav nav-tabs mb-3" id="plotInnerTabs" role="tablist"></ul>
                    <div class="tab-content plot-tab-content" id="plotInnerTabsContent"></div>

                    <div class="text-end mt-3">
                        <button class="btn btn-secondary" id="backToBasic">Back</button>
                        <button class="btn btn-primary" id="nextToFinish">Next to Finish</button>
                    </div>
                </div>

                {{-- FINISH TAB --}}
                <div class="tab-pane fade" id="finish" role="tabpanel">
                    <div class="preview-section">
                        <h5 class="mb-3">Overview</h5>
                        <div class="row">
                            <!-- Basic Info Column -->
                            <div class="col-lg-5">
                                <div class="summary-card">
                                    <h5 class="mb-3">Basic Information</h5>
                                    <div id="previewBasicInfo">
                                        <!-- Basic info will be injected here -->
                                    </div>

                                    <h5 class="mt-4 mb-3">Main Images</h5>
                                    <div id="previewMainImages">
                                        <!-- Main images will be injected here -->
                                    </div>
                                </div>
                            </div>

                            <!-- Plots Column -->
                            <div class="col-lg-7">
                                <div class="summary-card">
                                    <h5 class="mb-3">Plots Overview</h5>
                                    <div id="previewPlotsContent">
                                        <!-- Plot cards will be injected here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button class="btn btn-secondary" id="backToPlots">Back</button>
                        <button class="btn btn-success" id="saveAll">Update</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Picker Modal -->
    <div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mapModalLabel">Pick Location from Map</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa fa-close"></i>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <p>Click on the map to select coordinates. (This is a placeholder)</p>
                    <img src="https://placehold.co/800x600?text=Map+Placeholder" alt="Map Placeholder"
                        style="max-width: 100%; height: auto; border: 1px solid #ccc;">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Select Location</button>
                </div>
            </div>
        </div>
    </div>


    <!-- jQuery Validation Plugin -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <script>
        $(function() {
            $('<h3 class="h3 header-heading">Edit Land Plot</h3>').css({
                'white-space': 'nowrap',
                'overflow': 'hidden',
                'text-overflow': 'ellipsis',
                'max-width': '100%'
            }).insertBefore('#header_action');

            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');

            let plotsData = [];
            let mainImagesData = []; // To store data:URLs for main images
            let existingMainImages = []; // To store URLs of existing images
            let existingPlotImages = {}; // To store URLs of existing plot images, keyed by plot ID

            // --- Initialize jQuery Validation for Basic Form ---
            const basicFormValidator = $("#basicForm").validate({
                rules: {
                    land_name: "required",
                    land_area: {
                        required: true,
                        number: true
                    },
                    plots_count: {
                        required: true,
                        number: true,
                        min: 1
                    }
                },
                messages: {
                    land_name: "Please enter the land name",
                    land_area: {
                        required: "Please enter the total area",
                        number: "Please enter a valid number"
                    },
                    plots_count: {
                        required: "Please enter the number of plots",
                        number: "Please enter a valid number",
                        min: "There must be at least 1 plot"
                    }
                },
                errorElement: 'div',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.mb-3').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                }
            });

            /**
             * Utility function to read a file and return a Promise with its data:URL
             */
            function readImageFile(file) {
                return new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.onload = () => resolve(reader.result);
                    reader.onerror = (error) => reject(error);
                    reader.readAsDataURL(file);
                });
            }

            /**
             * Generates HTML for existing images
             */
            function createExistingImageHTML(imageUrl, imageId) {
                // We'll use the URL as the ID for removal if no better ID is available
                const id = imageId || imageUrl;
                return `
                    <div class="existing-image-wrapper" data-image-id="${id}">
                        <img src="${imageUrl}" alt="Existing Image" class="existing-image">
                        <button type="button" class="remove-image-btn" data-id="${id}">&times;</button>
                    </div>
                `;
            }

            /**
             * Populates the Basic Info form
             */
            function populateBasicForm(basicData) {
                if (!basicData) return;

                const form = $('#basicForm');
                form.find('input[name="land_name"]').val(basicData.land_name || '');
                form.find('input[name="land_id"]').val(basicData.land_id || '');
                form.find('input[name="completion_date"]').val(basicData.completion_date || '');
                form.find('input[name="land_area"]').val(basicData.land_area || '');
                form.find('input[name="land_height"]').val(basicData.height || '');
                form.find('input[name="land_width"]').val(basicData.width || '');
                form.find('input[name="land_row"]').val(basicData.land_row || ''); // Added
                form.find('input[name="land_column"]').val(basicData.land_column || ''); // Added
                form.find('input[name="assigned_to"]').val(basicData.assigned_to || '');
                form.find('input[name="contact_number"]').val(basicData.contact_number || '');
                form.find('input[name="plots_count"]').val(basicData.plots_count || 0);
                form.find('textarea[name="address"]').val(basicData.address || '');
                form.find('input[name="latitude"]').val(basicData.latitude || '');
                form.find('input[name="longitude"]').val(basicData.longitude || '');
                form.find('textarea[name="description"]').val(basicData.description || '');

                // Populate existing images
                if (basicData.images && basicData.images.length > 0) {
                    let imagesHtml = '';
                    basicData.images.forEach(img => {
                        imagesHtml += createExistingImageHTML(img.url, img.name); // Assuming 'name' can be an ID
                        existingMainImages.push(img.url); // Store for preview
                    });
                    $('#mainExistingImages').html(imagesHtml);
                }
            }

            /**
             * Populates the Plot tabs from data
             */
            function populatePlotsTabs(plotsData) { // Changed from towersData
                if (!plotsData || plotsData.length === 0) {
                    $('#plots-tab').prop('disabled', true);
                    return;
                }

                let navTabs = '';
                let tabContent = '';

                plotsData.forEach((plot, i) => {
                    const plotId = plot.plot_id || `plot-${i}`;
                    const plotName = plot.plot_name || `Plot ${i+1}`;
                    const tabId = plotName.replace(/\s+/g, '-') + `-${i}`; // Create a unique tab ID

                    navTabs += `
                        <li class="nav-item" role="presentation">
                            <button class="nav-link ${i == 0 ? 'active' : ''}" id="tab-${tabId}" data-bs-toggle="tab" data-bs-target="#plot-${tabId}" type="button" role="tab">${plotName}</button>
                        </li>`;

                    let nextButtonHtml = '';
                    if (i < plotsData.length - 1) {
                        const nextTabId = (plotsData[i+1].plot_name || `Plot ${i+2}`).replace(/\s+/g, '-') + `-${i+1}`;
                        nextButtonHtml = `<button type="button" class="btn btn-info btn-sm next-plot-tab" data-next-tab="#tab-${nextTabId}">Next Plot</button>`;
                    }

                    // Populate existing plot images
                    let plotImagesHtml = '';
                    existingPlotImages[plotId] = [];
                    if (plot.images && plot.images.length > 0) {
                        plot.images.forEach(img => {
                            plotImagesHtml += createExistingImageHTML(img.url, img.name);
                            existingPlotImages[plotId].push(img.url); // Store for preview
                        });
                    }

                    tabContent += `
                        <div class="tab-pane fade ${i == 0 ? 'show active' : ''}" id="plot-${tabId}" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Plot ${plotName}</h6>
                                ${i > 0 ? `<button type="button" class="btn btn-sm btn-outline-primary copy-prev" data-prev-id="#plot-${(plotsData[i-1].plot_name || `Plot ${i}`).replace(/\s+/g, '-') + `-${i-1}`}">Copy from ${plotsData[i-1].plot_name || `Plot ${i}`}</button>` : ''}
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Plot Name</label>
                                    <input type="text" class="form-control plot-name" value="${plotName}" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Plot ID</label>
                                    <input type="text" class="form-control plot-id" value="${plotId}" readonly>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Size (sq.ft.)</label>
                                    <input type="number" class="form-control plot-size" value="${plot.size || ''}" required min="1">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Height (ft)</label>
                                    <input type="number" class="form-control plot-height" value="${plot.height || ''}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Width (ft)</label>
                                    <input type="number" class="form-control plot-width" value="${plot.width || ''}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Location</label>
                                    <input type="text" class="form-control plot-location" value="${plot.location || ''}">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control plot-description" rows="2">${plot.description || ''}</textarea>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Current Images</label>
                                    <div class="existing-image-container plot-existing-images" data-plot-id="${plotId}">
                                        ${plotImagesHtml}
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Add More Images</label>
                                    <input type="file" class="form-control plot-images" multiple accept="image/*">
                                </div>
                                <div class="col-md-12 text-end">
                                    ${nextButtonHtml}
                                </div>
                            </div>
                        </div>`;
                });

                $('#plotInnerTabs').html(navTabs);
                $('#plotInnerTabsContent').html(tabContent);
                $('#plots-tab').prop('disabled', false); // Enable plots tab
            }

            // ---- INITIALIZATION ----
            if (landData && landData.basic) {
                populateBasicForm(landData.basic);
                populatePlotsTabs(landData.plots); // Changed from landData.towers
                // Enable tabs since we are in edit mode
                $('#plots-tab, #finish-tab').prop('disabled', false);
            } else {
                // No data, maybe redirect or show error
                console.error('No land data provided for edit page.');
                $('.card-body').html('<div class="alert alert-danger">Error: Land data could not be loaded.</div>');
            }

            // "Pick from Map" button listener
            $('#pickLocationBtn').on('click', function() {
                $('#mapModal').modal('show');
            });

            // "Next Plot" button listener
            $(document).on('click', '.next-plot-tab', function() {
                const nextTabSelector = $(this).data('next-tab');
                if (nextTabSelector) {
                    $(nextTabSelector).tab('show');
                }
            });

            // Copy previous plot data
            $(document).on('click', '.copy-prev', function() {
                const prevTabSelector = $(this).data('prev-id');
                const currentTab = $(this).closest('.tab-pane');
                const prevTab = $(prevTabSelector);

                prevTab.find('input, textarea').each(function() {
                    if ($(this).attr('type') === 'file' || $(this).prop('readonly')) {
                        return;
                    }
                    const cls = $(this).attr('class').split(' ').find(c => c.startsWith('plot-'));
                    if (cls) {
                        const val = $(this).val();
                        currentTab.find('.' + cls).val(val);
                    }
                });
            });

            // Handle image removal
            let removedImageIds = []; // Array to store IDs of removed images
            $(document).on('click', '.remove-image-btn', function() {
                const wrapper = $(this).closest('.existing-image-wrapper');
                const id = $(this).data('id');
                const plotId = $(this).closest('.plot-existing-images').data('plot-id');

                if (plotId) {
                    // It's a plot image
                    existingPlotImages[plotId] = existingPlotImages[plotId].filter(url => !url.includes(id));
                } else {
                    // It's a main image
                    existingMainImages = existingMainImages.filter(url => !url.includes(id));
                }

                wrapper.remove();
                removedImageIds.push(id); // Add image ID to removal list
                console.log('Removed image:', id);
                // Add to a hidden input if you want to submit this list
                $('#basicForm').append(`<input type="hidden" name="removed_images[]" value="${id}">`);
            });

            // Tab navigation
            $('#nextToPlots').on('click', function() {
                if (!$("#basicForm").valid()) {
                    return; // Stop if form is invalid
                }
                $('#plots-tab').tab('show');
            });

            $('#backToBasic').on('click', () => $('#basic-tab').tab('show'));
            $('#backToPlots').on('click', () => $('#plots-tab').tab('show'));


            // Finish → Preview (Modified for existing + new images)
            $('#nextToFinish').on('click', async function() {

                // --- Manual Validation for Plots Tab ---
                let plotsValid = true;
                $('#plotInnerTabsContent .tab-pane').each(function() {
                    const pane = $(this);
                    pane.find('.is-invalid').removeClass('is-invalid'); // Clear old errors
                    pane.find('.invalid-feedback').remove(); // Clear old messages

                    const plotName = pane.find('.plot-name');
                    const plotSize = pane.find('.plot-size');

                    if (!plotName.val()) {
                        plotsValid = false;
                        plotName.addClass('is-invalid');
                        plotName.closest('.mb-3').append('<div class="invalid-feedback">Plot name is required.</div>');
                    }

                    if (!plotSize.val()) {
                        plotsValid = false;
                        plotSize.addClass('is-invalid');
                        plotSize.closest('.mb-3').append('<div class="invalid-feedback">Plot size is required.</div>');
                    } else if (isNaN(Number(plotSize.val())) || Number(plotSize.val()) <= 0) {
                        plotsValid = false;
                        plotSize.addClass('is-invalid');
                        plotSize.closest('.mb-3').append('<div class="invalid-feedback">Please enter a valid positive number for size.</div>');
                    }
                });

                if (!plotsValid) {
                    // Find the first invalid tab and show it
                    const firstInvalidTabId = $('#plotInnerTabsContent .is-invalid').first().closest('.tab-pane').attr('id');
                    if (firstInvalidTabId) {
                        $(`button[data-bs-target="#${firstInvalidTabId}"]`).tab('show');
                    }
                    console.error("Please fill all required plot fields.");
                    return; // Stop execution
                }
                // --- End Validation ---

                $(this).prop('disabled', true).text('Processing...');

                plotsData = [];
                mainImagesData = [...existingMainImages]; // Start with existing images
                let allImagePromises = [];

                // 1. Read NEW Main Images
                const mainImageFiles = $('#mainImagesInput')[0].files;
                for (const file of mainImageFiles) {
                    allImagePromises.push(
                        readImageFile(file).then(dataUrl => {
                            mainImagesData.push(dataUrl); // Add new image data
                        })
                    );
                }

                // 2. Read Plot Data and NEW Images
                $('#plotInnerTabsContent .tab-pane').each(function() {
                    const plotId = $(this).find('.plot-id').val();
                    let plotObj = {
                        id: plotId,
                        name: $(this).find('.plot-name').val(),
                        size: $(this).find('.plot-size').val(),
                        height: $(this).find('.plot-height').val(),
                        width: $(this).find('.plot-width').val(),
                        location: $(this).find('.plot-location').val(),
                        description: $(this).find('.plot-description').val(),
                        images: [...(existingPlotImages[plotId] || [])] // Start with existing plot images
                    };
                    plotsData.push(plotObj);

                    const plotImageFiles = $(this).find('.plot-images')[0].files;
                    for (const file of plotImageFiles) {
                        allImagePromises.push(
                            readImageFile(file).then(dataUrl => {
                                plotObj.images.push(dataUrl); // Add new plot image data
                            })
                        );
                    }
                });

                // 3. Wait for all NEW images to be read
                try {
                    await Promise.all(allImagePromises);
                } catch (error) {
                    console.error("Error reading new images:", error);
                }

                // 4. Build Preview HTML

                // --- 4a. Build Basic Info HTML ---
                let basicInfoHtml = '';
                const basicForm = $('#basicForm');
                basicInfoHtml += `
                    <div class="summary-item">
                        <strong>Land Name:</strong>
                        <span>${basicForm.find('input[name="land_name"]').val() || '-'}</span>
                    </div>
                    <div class="summary-item">
                        <strong>Land ID:</strong>
                        <span>${basicForm.find('input[name="land_id"]').val() || '-'}</span>
                    </div>
                    <div class="summary-item">
                        <strong>Total Area:</strong>
                        <span>${basicForm.find('input[name="land_area"]').val() || '-'} sq.ft.</span>
                    </div>
                    <div class="summary-item">
                        <strong>Area (H x W):</strong>
                        <span>${basicForm.find('input[name="land_height"]').val() || '-'} ft x ${basicForm.find('input[name="land_width"]').val() || '-'} ft</span>
                    </div>
                    <div class="summary-item">
                        <strong>Grid (Row x Col):</strong>
                        <span>${basicForm.find('input[name="land_row"]').val() || '-'} x ${basicForm.find('input[name="land_column"]').val() || '-'}</span>
                    </div>
                    <div class="summary-item">
                        <strong>Plots Count:</strong>
                        <span>${basicForm.find('input[name="plots_count"]').val() || '-'}</span>
                    </div>
                    <div class="summary-item">
                        <strong>Assigned To:</strong>
                        <span>${basicForm.find('input[name="assigned_to"]').val() || '-'}</span>
                    </div>
                    <div class="summary-item">
                        <strong>Address:</strong>
                        <span style="max-width: 70%;">${basicForm.find('textarea[name="address"]').val() || '-'}</span>
                    </div>
                `;
                $('#previewBasicInfo').html(basicInfoHtml);

                // --- 4b. Build Main Images HTML ---
                let mainImagesHtml = '';
                if (mainImagesData.length > 0) {
                    mainImagesHtml += '<div class="image-preview-container">';
                    mainImagesData.forEach(imgSrc => {
                        mainImagesHtml += `<img src="${imgSrc}" alt="Main Image Preview" class="img-thumbnail-preview">`;
                    });
                    mainImagesHtml += '</div>';
                } else {
                    mainImagesHtml += '<p>No main images.</p>';
                }
                $('#previewMainImages').html(mainImagesHtml);

                // --- 4c. Build Plots HTML ---
                let plotsHtml = '';
                if (plotsData.length > 0) {
                    plotsData.forEach(p => {
                        plotsHtml += `
                            <div class="plot-card">
                                <h6>${p.id} - ${p.name}</h6>
                                <p><strong>Size:</strong> ${p.size || '-'} sq.ft. | <strong>Height:</strong> ${p.height || '-'} ft | <strong>Width:</strong> ${p.width || '-'} ft</p>
                                <p><strong>Location:</strong> ${p.location || '-'} </p>
                                <p><strong>Description:</strong> ${p.description || '-'}</p>`;

                        if (p.images.length > 0) {
                            plotsHtml += `<h6>Plot ${p.id} Images</h6><div class="image-preview-container">`;
                            p.images.forEach(imgSrc => {
                                plotsHtml += `<img src="${imgSrc}" alt="Plot ${p.id} Image Preview" class="img-thumbnail-preview">`;
                            });
                            plotsHtml += '</div>';
                        } else {
                            plotsHtml += '<p>No images for this plot.</p>';
                        }
                        plotsHtml += `</div>`;
                    });
                } else {
                    plotsHtml += '<p>No plot data entered.</p>';
                }
                $('#previewPlotsContent').html(plotsHtml);

                // --- 4d. Show Tab ---
                $('#finish-tab').tab('show');
                $(this).prop('disabled', false).text('Next to Finish');
            });


            $('#saveAll').on('click', function() {
                console.log("Updating...");

                // 1. Get basic form data (this will now include removed_images[] inputs)
                const formData = new FormData($('#basicForm')[0]);

                // 2. We need to gather all plot data manually
                let plotsFinalData = [];
                $('#plotInnerTabsContent .tab-pane').each(function() {
                    const plotId = $(this).find('.plot-id').val();
                    let plotObj = {
                        id: plotId,
                        name: $(this).find('.plot-name').val(),
                        size: $(this).find('.plot-size').val(),
                        height: $(this).find('.plot-height').val(),
                        width: $(this).find('.plot-width').val(),
                        location: $(this).find('.plot-location').val(),
                        description: $(this).find('.plot-description').val(),
                        existing_images: existingPlotImages[plotId] || []
                    };
                    plotsFinalData.push(plotObj);

                    // 3. Add NEW plot images as actual files
                    const plotImageFiles = $(this).find('.plot-images')[0].files;
                    for (let i = 0; i < plotImageFiles.length; i++) {
                        formData.append(`plot_images[${plotId}][]`, plotImageFiles[i]);
                    }
                });

                // Add plots text data as JSON
                formData.append('plots_data', JSON.stringify(plotsFinalData));

                console.log("Form data ready to be sent (see 'formData' in console):");
                for (let [key, value] of formData.entries()) {
                    if (value instanceof File) {
                        console.log(`- ${key} = ${value.name} (File)`);
                    } else {
                        console.log(`- ${key} = ${value}`);
                    }
                }

                // Show a non-blocking confirmation for the demo
                $(this).closest('.text-end').prepend('<div class="text-success me-3">Data ready for submission. See console for details.</div>');
                setTimeout(() => $('.text-success').remove(), 4000);

                // Example AJAX submission
                /*
                fetch('/your-update-url/{{ $land['basic']['land_id'] ?? '' }}', {
                    method: 'POST', // Use POST with _method="PUT" for Laravel
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => console.log('Success:', data))
                .catch(error => console.error('Error:', error));
                */
            });
        });
    </script>
@endsection
