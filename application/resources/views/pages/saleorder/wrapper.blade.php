@extends('layout.wrapper') @section('content')
    <!-- main content -->
    <div class="container-fluid">

        <!--page heading-->
        <div class="row page-titles">

            @include('pages.saleorder.components.misc.crumbs')

            @include('pages.saleorder.components.misc.actions')

        </div>
        <!--page heading-->

        <!-- page content -->
        <div class="row">
            <!--left panel-->
            {{-- <div class="col-xl-3 d-none d-xl-block">
            @include('pages.saleorder.components.misc.leftpanel')
        </div> --}}
            <!--left panel-->
            <!-- Column -->
            <div class="col-xl-12 col-lg-12">
                <div class="card h-100 w-100">

                    <!--top nav-->
                    @include('pages.saleorder.components.misc.topnav')

                    <!-- main content -->
                    <div class="tab-content">
                        <div class="tab-pane active ext-ajax-container" id="clients_ajaxtab" role="tabpanel">
                            <div class="card-body tab-body tab-body-embedded p-t-40" id="embed-content-container">
                                <!--dynamic content here-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Column -->
        </div>
        <!--page content -->

    </div>
    <!--main content -->
    <span class="hidden" id="dynamic-client-content" class="js-ajax-ux-request" data-url="{{ $page['dynamic_url'] ?? '' }}"
        data-loading-target="embed-content-container">placeholder</span>
    <style>
        .datepicker table tr td.active,
        .datepicker table tr td.active:hover,
        .datepicker table tr td.active:focus {
            background-color: #007bff !important;
            /* Your highlight color */
            color: #fff !important;
            border-radius: 4px !important;
        }

        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }
    </style>
    <script>
        (function($) {
            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');
        })(jQuery);
    </script>
    <style>
        .datepicker table tr td.active,
        .datepicker table tr td.active:hover,
        .datepicker table tr td.active:focus {
            background-color: #007bff !important;
            /* Your highlight color */
            color: #fff !important;
            border-radius: 4px !important;
        }

        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }
    </style>
    <script>
        (function($) {
            $('#toggleSidebar').hide();
            $('.sidebar').hide().removeClass('sidebar');
        })(jQuery);
    </script>
@endsection
