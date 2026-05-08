@php
   $page['meta_title'] = __('lang.error_404');
@endphp
@extends(Auth::user() ? 'layout.wrapper' : 'layout.wrapperplain')
@section('content')
<!-- main content -->
<div class="container-fluid">
    <!-- page content -->
    <div class="row">
        <div class="col-12">
            <div class="permision-denied">
                <img src="{{ url('/') }}/public/images/404.png" alt="404 - Not found" />
                <div class="x-message"><h2>{{ cleanLang(__('lang.error_not_found')) }}</h2></div>
            </div>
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
