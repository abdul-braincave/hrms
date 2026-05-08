{{-- @extends('layout.wrapper') @section('content')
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
            <div class="col-12">
                <!--timesheets table-->
                @include('pages.timecard.components.table.wrapper')
                <!--timesheets table-->
            </div>
        </div>
        <!--page content -->

    </div>
    <!--main content -->
    <!--task modal-->
    @include('pages.task.modal')
@endsection --}}
@extends('layout.wrapper') @section('content')
    <!-- main content -->
    <div class="container-fluid mt-3">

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
            <div class="col-12">
                <!--notes table-->
                @include('pages.timecard.components.table.wrapper')
                <!--notes table-->
            </div>
        </div>
        <!--page content -->
    </div>
    <!--main content -->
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
