<!DOCTYPE html>
<html lang="en" class="logged-out">

<!--html header-->
@include('layout.header')
@stack('styles')
<!--html header-->

<body class="{{ $page['page'] ?? '' }}">
    <!--preloader-->
    <div class="preloader">
        <div class="loader">
            <div class="loader-loading"></div>
        </div>
    </div>
    <!--preloader-->

    <!--main content-->
    <div id="main-wrapper">
        @yield('content')
    </div>
    <script>
        $(window).on('load', function() {
            $('.preloader').addClass('hide'); // fade-out
            setTimeout(function() {
                $('.preloader').remove(); // remove from DOM after fade
            }, 400); // match transition duration
        });
    </script>
@include('layout.footerjs')
@include('layout.automationjs')
@stack('scripts')
</body>

<!--js automations-->
<!--[note: no sanitizing required] for this trusted content, which is added by the admin-->
{!! config('system.settings_theme_body') !!}

</html>
