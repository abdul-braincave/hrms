@extends('layout.wrapper') @section('content')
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

        <!-- page content -->
        <div class="row">
            <div class="col-12" id="indv">
                <!--clients table-->
                @include('pages.clients.components.table.wrapper')
                <!--clients table-->
            </div>

            <div class="col-12" id="com" style="display:none;">
                <!--clients table-->
                @include('pages.clients.components.tables.wrapper')
                <!--clients table-->
            </div>
        </div>
        <!--page content -->


    </div>
    <!--main content -->
    <script>
        function abc(e) {
            // alert('hi');
            if (e == 1) {
                $('#indv').css('display', 'block');
                $('#com').css('display', 'none');
            } else {
                $('#com').css('display', 'block');
                $('#indv').css('display', 'none');
            }
        }
    </script>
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
    </script>
@endpush
