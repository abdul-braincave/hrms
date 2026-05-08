<!DOCTYPE html>
<html lang="en" class="team">

<!--html header-->
@include('layout.header')
@stack('styles')
<!--html header-->
<style>
    /* Reserve fixed space for action buttons so layout never collapses */
    .inline-edit-actions {
        min-width: 120px;
        display: flex !important;
        gap: 6px;
    }

    /* Force buttons to always stay visible during edit */
    .inline-edit-actions .btn {
        opacity: 1 !important;
        visibility: visible !important;
    }

    #novaToastContainer {
        position: fixed;
        bottom: 80px;
        /* 👈 moved up for better visibility */
        left: 20px;
        /* 👈 now bottom-left instead of bottom-right */
        z-index: 999999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        pointer-events: none;
        /* overlay safe */
    }

    .nova-toast {
        min-width: 260px;
        padding: 12px 18px;
        border-radius: 6px;
        color: #fff;
        font-weight: 500;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        opacity: 0;
        transform: translateX(-60px);
        /* slide from left */
        pointer-events: auto;
        animation: novaToastIn 0.4s forwards, novaToastOut 0.4s 3.5s forwards;
    }

    .nova-toast-success {
        background: #28a745;
    }

    .nova-toast-error {
        background: #dc3545;
    }

    .nova-toast-warning {
        background: #ffc107;
        color: #000;
    }

    .nova-toast-info {
        background: #17a2b8;
    }

    @keyframes novaToastIn {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes novaToastOut {
        to {
            opacity: 0;
            transform: translateX(-60px);
        }
    }
</style>

<body id="main-body"
    class="loggedin fix-header card-no-border fix-sidebar {{ config('settings.css_kanban') }} {{ runtimePreferenceLeftmenuPosition(auth()->user()->left_menu_position) }} {{ $page['page'] ?? '' }}">

    <!--main wrapper-->
    <div id="main-wrapper">


        <!---------------------------------------------------------------------------------------
            [NEXTLOOP}
             always collapse left menu for small devices
            (NB: this code is in the correct place. It must run before menu is added to DOM)
         --------------------------------------------------------------------------------------->

        <!--top nav-->
        @include('nav.sidebar')
        <!--top nav-->


        <!--page wrapper-->
        <div class="page-wrapper">

            <!--overlay-->
            <div class="page-wrapper-overlay js-toggle-side-panel hidden" data-target=""></div>
            <!--overlay-->

            <!--preloader-->
            <div class="preloader">
                <div class="loader">
                    <div class="loader-loading"></div>
                </div>
            </div>
            <!--preloader-->


            <!-- main content -->
            @yield('content')
            <!-- /#main content -->

        </div>
        <!--page wrapper-->
    </div>

    <!--common modals-->
    @include('modals.actions-modal-wrapper')
    @include('modals.common-modal-wrapper')
    @include('modals.plain-modal-wrapper')
    @include('modals.custom_modal')
    @include('modals.delete_modal')
    {{-- @include('pages.authentication.modal.relogin') --}}

    <!--js footer-->
    @include('layout.footerjs')
    <script>
        const toggleBtn = document.getElementById('toggleSidebar');

        toggleBtn.addEventListener('click', () => {
            $(".sidebar").toggle();
            if ($(".top-bar").css("left") == '0px') {
                $(".top-bar").css("left", "200px");
                $('.footer-erp').css('margin-left', '200px');
                $('.page-wrapper').css('margin-left', '200px');
            } else {
                $(".top-bar").css("left", '0');
                $('.footer-erp').css('margin-left', '0px');
                $('.page-wrapper').css('margin-left', '0px');
            }
        });
        jQuery(document).ready(function($) {
            var winWidth = $(window).width();
            var maxWidth = 767;
            if (winWidth < 500) {
                $(".sidebar").hide();
                $(".top-bar").css("left", "0");
                $('.footer-erp').css('margin-left', '0px');
                $(".page-wrapper").addClass("ml-0");
            }
            $(window).resize(function() {
                var winWidth = $(window).width();

                if (winWidth < 500) {
                    $(".sidebar").hide();
                    $(".top-bar").css("left", "0");
                    $(".page-wrapper").addClass("ml-0");
                    $('.footer-erp').css('margin-left', '0px');
                } else {
                    $(".sidebar").show();
                    $(".top-bar").css("left", "200px");
                    $(".page-wrapper").removeClass("ml-0");
                    $('.footer-erp').css('margin-left', '200px');
                }
            });
        });
        $(function() {
            $('.search-icon').on('click', function(e) {
                e.preventDefault();

                const $searchContainer = $('.search-container');
                $searchContainer.toggleClass('active');

                if ($searchContainer.hasClass('active')) {
                    $searchContainer.find('.search-input').focus();
                }
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('.search-container').length) {
                    $('.search-container').removeClass('active');
                }
            });
        });
    </script>

    <!--js automations-->
    @include('layout.automationjs')
    @stack('scripts')
    <!-- Toast container (add to layout wrapper, once) -->
    <!-- Custom Toast Container -->
    <div id="novaToastContainer"></div>


    <!--[note: no sanitizing required] for this trusted content, which is added by the admin-->
    {!! config('system.settings_theme_body') !!}
    <!-- Custom Toast Container -->


</body>

</html>
