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

        <!--stats panel-->
        @if (auth()->user()->is_team)
            <div class="stats-wrapper" id="invoices-stats-wrapper">
                @include('misc.list-pages-stats')
            </div>
        @endif
        <!--stats panel-->


        <!-- page content -->
        <div class="row">
            <div class="col-12">
                <!--invoices table-->
                @include('pages.invoices.components.table.wrapper')
                <!--invoices table-->
            </div>
        </div>
        <!--page content -->

    </div>
    <!--main content -->
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            // Getting the page heading dynamically
            var pageHeading = "{{ $page['heading'] }}"; // Ensure Blade data is injected here

            // Create the <h3> element with the heading content
            $('<h3 class="h3 header-heading">')
                .text(pageHeading) // Set the text to the value of the page heading
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action'); // Insert it before the element with id #header_action
        });
    </script>
@endpush
