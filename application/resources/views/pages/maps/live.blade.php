@extends('layout.wrapper')
@section('content')
    <script>
        function dummy() {}
        window.dummy = dummy;
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB_Tb2yFfhKoOuPoViMsQFxELut8zPkKdM&callback=dummy">
    </script>
    {{-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCkUOdZ5y7hMm0yrcCQoCvLwzdM6M8s5qk&callback=dummy"> --}}
    </script>
    <script src="https://unpkg.com/@googlemaps/markerclustererplus/dist/index.min.js"></script>

    <!-- main content -->
    <div class="container-fluid">
        <!--page heading-->
        <div class="row page-titles">

            <!-- Page Title & Bread Crumbs -->
            @include('misc.heading-crumbs')
            <!--Page Title & Bread Crumbs -->


            <!-- action buttons -->
            @include('misc.list-pages-actions')
            <!-- action buttons -->

        </div>
        <!--page heading-->
        <div class="row">
            @can('permission', 'live_location.2')
                <div class="col-md-4">
                    <?php $ecompany_id = 1; ?>
                    <div class="form-group">
                        <label for="department">Company</label>
                        <select class="form-control" name="company" id="aj_company" data-plugin="select_hrm"
                            data-placeholder="Company" required>
                            <option value="">company
                            </option>
                            <?php foreach($all_companies as $company) {?>
                            <?php if($ecompany_id == $company->company_id):?>
                            <option value="<?php echo $company->company_id; ?>"> <?php echo $company->name; ?>
                            </option>
                            <?php endif;?>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group" id="employee_ajax">
                        <label for="department">Employees</label>
                        <select id="employee_id" name="employee_id" class="form-control" data-plugin="select_hrm"
                            data-placeholder="Select Employee">
                            <option value="0">All Employees</option>
                            <option value="1">Chanan Das</option>
                            <option value="2">Gurminder Singh</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="form-group">
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                    Search </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan
        </div>

        <!-- page content -->
        <div class="row">
            <div class="col-12">

                <div class="col-lg-8  col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <!--The div element for the map -->
                            <div id="map" style="height: 400px"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!--page content -->




    </div>
    <!--main content -->

    <!-- Async script executes immediately and must be after any DOM elements used in callback. -->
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
@endpush
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');
        });
        $(document).ready(function() {
            $('<h3 class="h3 header-heading">Map<h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');
            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');
        });
    </script>
@endpush
