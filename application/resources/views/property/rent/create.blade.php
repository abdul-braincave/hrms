@extends('layout.wrapper')

@section('title', 'BOM Management')

@section('content')
    <div class="container-fluid">
        <div class="card shadow">
            <div class="card-body">
                <form id="propertyForm">
                    <div class="row mb-5">
                        <div class="col-md-4">
                            <div class="d-flex my-2">
                                <label for="propertyType" class="form-label mr-2">Property Type <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="propertyType" name="propertyType" required>
                                    <option value="" selected disabled>Choose...</option>
                                    <option value="Residential">Residential</option>
                                    <option value="Commercial">Commercial</option>
                                    <option value="Land">Land</option>
                                    <option value="Industrial">Industrial</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex my-2">
                                <label for="ownershipStatus" class="form-label">Ownership Status <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="ownershipStatus" name="ownershipStatus" required>
                                    <option value="" selected disabled>Choose...</option>
                                    <option value="Owned">Owned</option>
                                    <option value="Leased">Leased</option>
                                    <option value="Rented">Rented</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex my-2">
                                <label for="usage" class="form-label">Usage<span class="text-danger">*</span></label>
                                <select class="form-select" id="usage" name="usage" required>
                                    <option value="" selected disabled>Choose...</option>
                                    <option value="corporate office">Corporate Office</option>
                                    <option value="staff quaters">Staff Quarters</option>
                                    <option value="ware house">Ware House</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div id="location-Container" class="row mb-5">
                        <div class="col-12">
                            <h4>Location Details</h4>
                            <hr>
                        </div>
                        <div class="col-md-8">
                            <div class="d-flex my-2">
                                <label for="addressStreet" class="form-label">Street Address <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="addressStreet" name="addressStreet" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex my-2">
                                <label for="city" class="from-label">City</label>
                                <input type="text" name="city" id="city" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex my-2">
                                <label for="state" class="from-label">State/Province</label>
                                <input type="text" name="state" id="state" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex my-2">
                                <label for="country" class="from-label">Country</label>
                                <input type="text" name="country" id="country" class="form-control">
                            </div>
                        </div>
                        {{-- <div class="col-12 my-2">
                            <div>
                                <label class="form-label">Geo-Tagging</label>
                                <div id="googleMap" style="height: 400px; width: 100%;"></div>
                                <div class="row mt-2">
                                    <div class="col-md-6 my-2">
                                        <label for="latitude" class="form-label">Latitude</label>
                                        <input type="text" class="form-control" id="latitude" name="latitude" readonly>
                                    </div>
                                    <div class="col-md-6 my-2">
                                        <label for="longitude" class="form-label">Longitude</label>
                                        <input type="text" class="form-control" id="longitude" name="longitude" readonly>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-12 my-2">
                            <div>
                                <label class="form-label">Geo-Tagging</label>
                                <div>
                                    <img src="{{asset('public\images\mapImage.png')}}" alt="googele map image" class="img-responsive">
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6 my-2">
                                        <label for="latitude" class="form-label">Latitude</label>
                                        <input type="text" class="form-control" id="latitude" name="latitude" readonly>
                                    </div>
                                    <div class="col-md-6 my-2">
                                        <label for="longitude" class="form-label">Longitude</label>
                                        <input type="text" class="form-control" id="longitude" name="longitude" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-5" id="ownership-detail">
                        <div class="col-12">
                            <h4>Ownership & Manager Information</h4>
                            <hr>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex my-2">
                                <label for="ownername" class="form-label">Owner name</label>
                                <input type="text" name="ownername" id="ownername" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex my-2">
                                <label for="manager">Manager/Assigned Person</label>
                                <input type="text" name="manager" id="manager" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex my-2">
                                <label for="resPerson">Responsible department person</label>
                                <input type="text" name="resPerson" id="resPerson" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex my-2">
                                <label for="ownerno" class="form-label">Contact No.</label>
                                <input type="number" name="ownerno" id="ownerno" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex my-2">
                                <label for="owneraddress" class="form-label">Street Address</label>
                                <input type="text" name="owneraddress" id="owneraddress" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex my-2">
                                <label for="ownercity" class="form-label">City</label>
                                <input type="text" name="ownercity" id="ownercity" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex my-2">
                                <label for="ownerstate" class="form-label">state</label>
                                <input type="text" name="ownerstate" id="ownerstate" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex my-2">
                                <label for="assignManager" class="form-label mr-2">Ownership Status </label>
                                <select class="form-select" id="assignManager" name="assignManager">
                                    <option value="" selected disabled>Choose...</option>
                                    <option value="Owned">Owned</option>
                                    <option value="Leased">Leased</option>
                                    <option value="Rented">Rented</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-5" id="deminsions-detail">
                        <div class="col-12">
                            <h4>Dimensions & Specifications</h4>
                            <hr>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex my-2">
                                <label for="area" class="form-label">Area</label>
                                <input type="number" name="area" id="area" class="form-control">
                                <select class="form-select" id="unit" name="unit" required>
                                    <option value="" selected disabled>Unit</option>
                                    <option value="sq">Sq</option>
                                    <option value="feet">feet</option>
                                    <option value="m">m</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex my-2">
                                <label for="fllorCount" class="form-label">Floor Count</label>
                                <input type="number" name="fllorCount" id="fllorCount" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex my-2">
                                <label for="zooning" class="form-label">Zoning Category</label>
                                <input type="text" name="zooning" id="zooning" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex my-2">
                                <label for="constructionYear" class="form-label">Construction Year</label>
                                <input type="number" name="constructionYear" id="constructionYear"
                                    class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-5" id="document-detail">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4>Linked Documents</h4>
                                <div class="btn btn-info" id="documentAddBtn">Add Document</div>
                            </div>
                            <small class="form-text text-muted">Allowed types: PDF, Word, Images.</small>
                        </div>
                        <hr>
                        <div id="documentContainer" class="p-3">
                            <div class="mb-3 d-flex" style="gap:2rem;">
                                <div>
                                    <input type="text" name="documentName[]" class="form-control"
                                        placeholder="Document Name" value="deeds" readonly>
                                </div>
                                <div>
                                    <input class="form-control" type="file" name="documents[]" multiple>
                                </div>
                                <div class="btn btn-danger documnetDel">
                                    <i class="bi bi-trash"></i>
                                </div>
                            </div>
                            <div class="mb-3 d-flex" style="gap:2rem;">
                                <div>
                                    <input type="text" name="documentName[]" class="form-control"
                                        placeholder="Document Name" value="Property Tax Receipts" readonly>
                                </div>
                                <div>
                                    <input class="form-control" type="file" name="documents[]" multiple>
                                </div>
                                <div class="btn btn-danger documnetDel">
                                    <i class="bi bi-trash"></i>
                                </div>
                            </div>
                            <div class="mb-3 d-flex" style="gap:2rem;">
                                <div>
                                    <input type="text" name="documentName[]" class="form-control"
                                        placeholder="Document Name" value="Compaince" readonly>
                                </div>
                                <div>
                                    <input class="form-control" type="file" name="documents[]" multiple>
                                </div>
                                <div class="btn btn-danger documnetDel">
                                    <i class="bi bi-trash"></i>
                                </div>
                            </div>
                            <div class="mb-3 d-flex" style="gap:2rem;">
                                <div>
                                    <input type="text" name="documentName[]" class="form-control"
                                        placeholder="Document Name" value="Permits" readonly>
                                </div>
                                <div>
                                    <input class="form-control" type="file" name="documents[]" multiple>
                                </div>
                                <div class="btn btn-danger documnetDel">
                                    <i class="bi bi-trash"></i>
                                </div>
                            </div>
                            <div class="mb-3 d-flex" style="gap:2rem;">
                                <div>
                                    <input type="text" name="documentName[]" class="form-control"
                                        placeholder="Document Name" value="Aggreements" readonly>
                                </div>
                                <div>
                                    <input class="form-control" type="file" name="documents[]" multiple>
                                </div>
                                <div class="btn btn-danger documnetDel">
                                    <i class="bi bi-trash"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-info">Save Property</button>
                        <button type="reset" class="btn btn-secondary">Clear Form</button>
                    </div>
                </form>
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

        select {
            width: 150px;
            background: transparent;
            border: none;
            border-bottom: 2px solid grey;
        }

        input[name="documents[]"] {
            border: none;
            border-bottom: 2px solid #561C24;
            padding: 5px;
        }

        input[name="documents[]"]::file-selector-button {
            border: 1px solid #999;
            background-color: #561C24;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
        }

        input[name="documents[]"]::file-selector-button:hover {
            background-color: #561c24b9;
            border-color: #666;
        }
    </style>
@endpush
@push('scripts')
    <script>
        $(document).ready(function() {
            $('<h3 class="h3 header-heading">New Contract </h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
            .insertBefore('#header_action');

            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');

            // $('#documentAddBtn').click(function() {
            //     row = `
            //         <div class="mb-3 d-flex" style="gap:2rem;">
            //             <div>
            //                 <input type="text" name="documentName[]" class="form-control"
            //                     placeholder="Document Name">
            //             </div>
            //             <div>
            //                 <input class="form-control" type="file" name="documents[]" multiple>
            //             </div>
            //             <div class="btn btn-danger documnetDel">
            //                         <i class="bi bi-trash"></i>
            //             </div>
            //         </div>
            //     `;
            //     $('#documentContainer').append(row);
            // });
            // $(document).on('click', '.documnetDel', function() {
            //     $(this).parent().remove();
            // });

        });
    </script>
@endpush
