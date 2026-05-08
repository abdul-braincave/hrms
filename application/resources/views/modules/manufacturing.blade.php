<!DOCTYPE html>
<html lang="en" class="team">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}" id="meta-csrf" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LucentERP | Manufacturing</title>
    <base href="{{ url('/') }}" target="_self">
    <script src="/public/vendor/js/vendor.header.js?v={{ config('system.versioning') }}"></script>
    <link href="/public/vendor/css/bootstrap/bootstrap.min.css" rel="stylesheet">
    <?php $theme = ['template_1', 'basic_form']; ?>
    <link rel="stylesheet"
        href="/hrms/skin/hrsale_assets/theme_assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
    <?php if($theme[0] == 'template_1'):?>
    <link rel="stylesheet" href="/hrms/skin/hrsale_assets/theme_assets/dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" href="/hrms/skin/hrsale_assets/theme_assets/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="/public/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/public/js/jquery-3.7.1.min.js">
    <?php endif;?>
    <?php if($theme[0] == 'template_1' || $theme[0] == 'template_9'):?>
    <link rel="stylesheet" href="/hrms/skin/hrsale_assets/css/hrsale/xin_custom.css">
    <link rel="stylesheet" href="/hrms/skin/hrsale_assets/css/hrsale/xin_hrsale.css">
    <?php endif;?>
    <link rel="stylesheet" href="/public/vendor/css/vendor.css?v={{ config('system.versioning') }}">
    <link href="/{{ config('theme.selected_theme_css') }} " rel="stylesheet">
    <link rel="stylesheet"
        href="/hrms/skin/hrsale_assets/theme_assets/bower_components/font-awesome/css/font-awesome.min.css">
    <link href="/public/css/custom.css?v={{ config('system.versioning') }}" rel="stylesheet">
    <link rel="apple-touch-icon" sizes="57x57" href="/upasana-associate/public/images/favicon/57 X 57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/upasana-associate/public/images/favicon/60 X 60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/upasana-associate/public/images/favicon/72 X 72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/upasana-associate/public/images/favicon/76 X 76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/upasana-associate/public/images/favicon/114 X 114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/upasana-associate/public/images/favicon/120 X 120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/upasana-associate/public/images/favicon/144 X 144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/upasana-associate/public/images/favicon/152 X 152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/upasana-associate/public/images/favicon/180 X 180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/upasana-associate/public/images/favicon/192 X 192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/upasana-associate/public/images/favicon/32 X 32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/upasana-associate/public/images/favicon/96 X 96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/upasana-associate/public/images/favicon/16 X 16.png">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/upasana-associate/public/images/favicon/144 X 144.png">
    <meta name="theme-color" content="#ffffff">
    <script type="text/javascript">
        NX = (typeof NX == 'undefined') ? {} : NX;
        NXJS = (typeof NXJS == 'undefined') ? {} : NXJS;
        NXLANG = (typeof NXLANG == 'undefined') ? {} : NXLANG;
        NXINVOICE = (typeof NXINVOICE == 'undefined') ? {} : NXINVOICE;
        NXGMAP = (typeof NXGMAP == 'undefined') ? {} : NXGMAP;
        NX.data = (typeof NX.data == 'undefined') ? {} : NX.data;
        NXINVOICE.DATA = {};
        NXINVOICE.DOM = {};
        NXINVOICE.CALC = {};
        NX.site_url = "{{ url('/') }}";
        NX.csrf_token = "{{ csrf_token() }}";
        NX.system_language = "{{ request('system_language') }}";
        NX.date_format = "{{ config('system.settings_system_date_format') }}";
        NX.date_picker_format = "{{ config('system.settings_system_datepicker_format') }}";
        NX.date_moment_format = "{{ runtimeMomentFormat(config('system.settings_system_date_format')) }}";
        NX.upload_maximum_file_size = "{{ config('system.settings_files_max_size_mb') }}";
        NX.settings_system_currency_symbol = "{{ config('system.settings_system_currency_symbol') }}";
        NX.settings_system_decimal_separator =
            "{{ runtimeCurrrencySeperators(config('system.settings_system_decimal_separator')) }}";
        NX.settings_system_thousand_separator =
            "{{ runtimeCurrrencySeperators(config('system.settings_system_thousand_separator')) }}";
        NX.settings_system_currency_position = "{{ config('system.settings_system_currency_position') }}";
        NX.show_action_button_tooltips = "{{ config('settings.show_action_button_tooltips') }}";
        NX.notification_position = "{{ config('settings.notification_position') }}";
        NX.notification_error_duration = "{{ config('settings.notification_error_duration') }}";
        NX.notification_success_duration = "{{ config('settings.notification_success_duration') }}";
        NX.debug_javascript = "{{ config('app.debug_javascript') }}";
        NX.basic_popover_template = '<div class="popover card-popover" role="tooltip">' +
            '<span class="popover-close" onclick="$(this).closest(\'div.popover\').popover(\'hide\');" aria-hidden="true">' +
            '<i class="ti-close"></i></span>' +
            '<div class="popover-header"></div><div class="popover-body" id="popover-body"></div></div>';
        NXLANG.delete_confirmation = "{{ cleanLang(__('lang.delete_confirmation')) }}";
        NXLANG.are_you_sure_delete = "{{ cleanLang(__('lang.are_you_sure_delete')) }}";
        NXLANG.cancel = "{{ cleanLang(__('lang.cancel')) }}";
        NXLANG.continue = "{{ cleanLang(__('lang.continue')) }}";
        NXLANG.file_too_big = "{{ cleanLang(__('lang.file_too_big')) }}";
        NXLANG.maximum = "{{ cleanLang(__('lang.maximum')) }}";
        NXLANG.generic_error = "{{ cleanLang(__('lang.error_request_could_not_be_completed')) }}";
        NXLANG.drag_drop_not_supported = "{{ cleanLang(__('lang.drag_drop_not_supported')) }}";
        NXLANG.use_the_button_to_upload = "{{ cleanLang(__('lang.use_the_button_to_upload')) }}";
        NXLANG.file_type_not_allowed = "{{ cleanLang(__('lang.file_type_not_allowed')) }}";
        NXLANG.cancel_upload = "{{ cleanLang(__('lang.cancel_upload')) }}";
        NXLANG.remove_file = "{{ cleanLang(__('lang.remove_file')) }}";
        NXLANG.maximum_upload_files_reached = "{{ cleanLang(__('lang.maximum_upload_files_reached')) }}";
        NXLANG.upload_maximum_file_size = "{{ cleanLang(__('lang.upload_maximum_file_size')) }}";
        NXLANG.upload_canceled = "{{ cleanLang(__('lang.upload_canceled')) }}";
        NXLANG.are_you_sure = "{{ cleanLang(__('lang.are_you_sure')) }}";
        NXLANG.image_dimensions_not_allowed = "{{ cleanLang(__('lang.image_dimensions_not_allowed')) }}";
        NXLANG.ok = "{{ cleanLang(__('lang.ok')) }}";
        NXLANG.cancel = "{{ cleanLang(__('lang.cancel')) }}";
        NXLANG.close = "{{ cleanLang(__('lang.close')) }}";
        NXLANG.system_default_category_cannot_be_deleted =
            "{{ cleanLang(__('lang.system_default_category_cannot_be_deleted')) }}";
        NXLANG.default_category = "{{ cleanLang(__('lang.default_category')) }}";
        NXLANG.select_atleast_one_item = "{{ cleanLang(__('lang.select_atleast_one_item')) }}";
        NXLANG.invalid_discount = "{{ cleanLang(__('lang.invalid_discount')) }}";
        NXLANG.add_lineitem_items_first = "{{ cleanLang(__('lang.add_lineitem_items_first')) }}";
        NXLANG.fixed = "{{ cleanLang(__('lang.fixed')) }}";
        NXLANG.percentage = "{{ cleanLang(__('lang.percentage')) }}";
        NXLANG.action_not_completed_errors_found = "{{ cleanLang(__('lang.action_not_completed_errors_found')) }}";
        NXLANG.selected_expense_is_already_on_invoice =
            "{{ cleanLang(__('lang.selected_expense_is_already_on_invoice')) }}";
        NXLANG.please_wait = "{{ cleanLang(__('lang.please_wait')) }}";
        NXLANG.invoice_time_unit = "{{ cleanLang(__('lang.time')) }}";
    </script>
    <script src="/public/js/core/head.js?v={{ config('system.versioning') }}"></script>
    {!! config('system.settings_theme_head') !!}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
            box-sizing: border-box;
        }

        .color {
            background-color: #ffffff;
            border-color: #561c24;
            color: #561c24;
        }

        .color:hover {
            background-color: #561c24;
            color: #ffffff;
            border-color: #561c24;
        }

        .d-flex {
            display: flex !important;
        }

        .top-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1000;
        }

        .top-bar .title {
            font-weight: bold;
            font-size: 18px;
        }

        .top-bar .actions i {
            margin-left: 15px;
            font-size: 18px;
            cursor: pointer;
            color: #333;
        }

        .grid-container {
            padding-top: 50px;
            max-width: 1000px;
            margin: auto;
        }

        .tile {
            background-color:rgba(255, 255, 255, 0.25);
            border-radius: 12px;
            padding: 30px 15px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(86, 28, 36, 0.29);
            transition: transform 0.2s, background-color 0.2s;
            cursor: pointer;
            color: #561c24;
        }

        .tile:hover {
           transform: scale(1.1);

            /* transform: translateY(-5px); */
        }


        .tile i {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .tile span {
            display: block;
            margin-top: 5px;
            font-weight: 500;
        }

        .logo-small {
            display: block !important;
            max-height: 70px;
        }

        .page-wrapper {
            padding-top: 0px !important;
            margin-left: 0 !important;
        }

/*
        .preloader {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.4s ease;
        }

        .preloader.hide {
            opacity: 0;
            pointer-events: none;
        }

        .loader {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .loader-loading {
            width: 60px;
            height: 60px;
            border: 6px solid #ddd;
            border-top-color: #561c24;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
*/
        @media (max-width: 1023px) {
            .d-flex {
                display: flex !important;
            }
        }

        .search-container {
            position: relative;
        }

        .search-icon {
            color: #333;
            font-size: 20px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .search-input {
            width: 0;
            padding: 0;
            border: none;
            outline: none;
            transition: width 0.4s ease-in-out, padding 0.4s ease-in-out;
            visibility: hidden;
            background-color: transparent;
            border-bottom: 2px solid transparent;
            font-size: 16px;
            height: 35px;
        }

        .search-container.active .search-input {
            width: 200px;
            visibility: visible;
            padding: 0 10px;
            border-bottom: 2px solid #333;
        }

        @media (max-width: 768px) {
            .search-container.active .search-input {
                width: 120px;
            }
        }

        .page-wrapper {
            margin-left: 0 !important;
        }

        .top-bar {
            left: 0 !important;
        }

        @media (max-width: 768px) {
            .header-heading {
                display: none;
            }
        }
    </style>
</head>


<body id="main-body"
    class="loggedin fix-header card-no-border fix-sidebar {{ config('settings.css_kanban') }} {{ runtimePreferenceLeftmenuPosition(auth()->user()->left_menu_position) }} {{ $page['page'] ?? '' }}">
    <div class="preloader">
        <div class="loader">
            <div class="loader-loading"></div>
        </div>
    </div>
    <div id="main-wrapper">
        <div class="top-bar">
            <div class="d-flex align-items-center">
                <button class="btn mr-2" onclick="history.go(-1);">
                     <img src="{{url('public/images/menu-icon/back.svg')}}" alt="shape-img" style= "width: 32px; height: 32px;">
                </button>
                <button class="btn mr-2" onclick="history.go(+1);">
                     <img src="{{url('public/images/menu-icon/next.svg')}}" alt="shape-img" style= "width: 32px; height: 32px;">
                </button>
                <div class="title"><a class="btn mr-2" href="{{ url('grid-menu') }}" role="button">
                     <img src="{{url('public/images/menu-icon/home.svg')}}" alt="shape-img" style= "width: 32px; height: 32px;">
                </a></div>
            </div>
            <h3 class="h3 header-heading"
                style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%;">Manufacturing
            </h3>
            <div class="actions d-flex align-items-center">

                <!-- event notifications -->
                <ul class="navbar-nav navbar-top-right my-lg-0">
                    <li class="nav-item dropdown" id="topnav-notification-dropdown"
                        data-url="{{ url('events/topnav?eventtracking_status=unread') }}" data-progress-bar='hidden'
                        data-loading-target="topnav-events-container">
                        <a href="javascript:void(0)"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                             <img src="{{url('public/images/menu-icon/notification.svg')}}" alt="shape-img" style= "width: 32px; height: 32px;">
                            <div class="notify {{ runtimeVisibilityNotificationIcon(auth()->user()->count_unread_notifications) }}"
                                id="topnav-notification-icon">
                                <span class="heartbit"></span>
                                <span class="point"></span>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right mailbox animated top-nav-events">
                            <ul>
                                <li>
                                    <div class="drop-title">{{ cleanLang(__('lang.notifications')) }}</div>
                                </li>
                                <li>
                                    <!--events container-->
                                    <div class="message-center" id="topnav-events-container">
                                        <!--events added dynamically here-->
                                    </div>
                                </li>
                                <li class="hidden" id="topnav-events-container-footer">
                                    <a class="nav-link text-center " href="javascript:void(0);"
                                        id="topnav-notification-mark-all-read"
                                        data-url="{{ url('events/mark-allread-my-events') }}"
                                        data-progress-bar='hidden'>
                                        <strong>{{ cleanLang(__('lang.dismiss_notifications')) }}</strong>
                                        <i class="fa fa-angle-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
                <!--notifications -->

                <!-- User Dropdown -->
                <div class="dropdown">
                     <a href="#"
                        id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                       <img src="{{url('public/images/menu-icon/avatar.svg')}}" alt="shape-img" style= "width: 32px; height: 32px;">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown"
                        style="width: 250px;">
                        <li class="px-3 py-2">
                            <strong>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</strong><br>
                            <small>{{ auth()->user()->email }}</small>
                            <a href="javascript:void(0)"
                                class="btn btn-rounded btn-danger text-light btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal" data-target="#commonModal" data-url="{{ url('/user/avatar') }}"
                                data-loading-target="commonModalBody" data-modal-size="modal-sm"
                                data-modal-title="{{ cleanLang(__('lang.update_avatar')) }}"
                                data-header-visibility="hidden" data-header-extra-close-icon="visible"
                                data-action-url="{{ url('/user/avatar') }}"
                                data-action-method="PUT">{{ cleanLang(__('lang.update_avatar')) }}</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a href="javascript:void(0)"
                                class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal" data-target="#commonModal"
                                data-url="{{ url('/contacts/' . auth()->id() . '/edit?type=profile') }}"
                                data-loading-target="commonModalBody"
                                data-modal-title="{{ cleanLang(__('lang.update_my_profile')) }}"
                                data-action-url="{{ url('/contacts/' . auth()->id()) }}" data-action-method="PUT"
                                data-action-ajax-class="" data-modal-size="modal-lg"
                                data-action-ajax-loading-target="team-td-container">
                                <i class="ti-user p-r-4"></i>
                                {{ cleanLang(__('lang.update_my_profile')) }}</a>
                        </li>

                        <!--my timesheets-->
                        @if (auth()->user()->is_team && auth()->user()->role->role_timesheets >= 1)
                            <li>
                                <a href="{{ url('/timesheets/my') }}">
                                    <i class="ti-timer p-r-4"></i>
                                    {{ cleanLang(__('lang.my_time_sheets')) }}</a>
                            </li>
                        @endif

                        @if (auth()->user()->is_client_owner)
                            <!--edit company profile-->
                            <li>
                                <a href="javascript:void(0)"
                                    class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                    data-toggle="modal" data-target="#commonModal"
                                    data-url="{{ url('/clients/' . auth()->user()->clientid . '/edit') }}"
                                    data-loading-target="commonModalBody"
                                    data-modal-title="{{ cleanLang(__('lang.company_details')) }}"
                                    data-action-url="{{ url('/clients/' . auth()->user()->clientid) }}"
                                    data-action-method="PUT">
                                    <i class="ti-pencil-alt p-r-4"></i>
                                    {{ cleanLang(__('lang.company_details')) }}</a>
                            </li>
                            <li>
                                <a href="javascript:void(0)"
                                    class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                    data-toggle="modal" data-target="#commonModal"
                                    data-url="{{ url('/clients/logo') }}" data-loading-target="commonModalBody"
                                    data-modal-size="modal-sm"
                                    data-modal-title="{{ cleanLang(__('lang.update_avatar')) }}"
                                    data-header-visibility="hidden" data-header-extra-close-icon="visible"
                                    data-action-url="{{ url('/clients/logo') }}" data-action-method="PUT">
                                    <i class="ti-pencil-alt p-r-4"></i>
                                    {{ cleanLang(__('lang.company_logo')) }}</a>
                            </li>
                        @endif

                        <!--update notifcations-->
                        <li>
                            <a href="javascript:void(0)" id="topnavUpdateNotificationsButton"
                                class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal" data-target="#commonModal"
                                data-url="{{ url('user/updatenotifications') }}"
                                data-loading-target="commonModalBody"
                                data-modal-title="{{ cleanLang(__('lang.notification_settings')) }}"
                                data-action-url="{{ url('user/updatenotifications') }}" data-action-method="PUT"
                                data-modal-size="modal-lg" data-form-design="form-material"
                                data-header-visibility="hidden" data-header-extra-close-icon="visible"
                                data-action-ajax-class="js-ajax-ux-request"
                                data-action-ajax-loading-target="commonModalBody">
                                <i class="sl-icon-bell p-r-4"></i>
                                {{ cleanLang(__('lang.notification_settings')) }}</a>
                        </li>

                        <!--update password-->
                        <li>
                            <a href="javascript:void(0)" id="topnavUpdatePasswordButton"
                                class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal" data-target="#commonModal"
                                data-url="{{ url('user/updatepassword') }}" data-loading-target="commonModalBody"
                                data-modal-title="{{ cleanLang(__('lang.update_password')) }}"
                                data-action-url="{{ url('user/updatepassword') }}" data-action-method="PUT"
                                data-action-ajax-class="" data-modal-size="modal-sm" data-form-design="form-material"
                                data-header-visibility="hidden" data-header-extra-close-icon="visible"
                                data-action-ajax-loading-target="commonModalBody">
                                <i class="ti-lock p-r-4"></i>
                                {{ cleanLang(__('lang.update_password')) }}</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger" href="{{ url('/logout') }}">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div>
            <!-- add content -->
            @if (auth()->user()->is_team && auth()->user()->can_add_content)
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle waves-effect waves-dark" href="javascript:void(0)"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                        style="position: fixed;bottom: 60px;right: 30px;">
                       <img src="{{url('public/images/menu-icon/new.svg')}}" alt="shape-img" style= "width: 45px; height: 45px;">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <!-- project -->
                        @if (auth()->user()->role->role_projects >= 2)
                            <a href="javascript:void(0)"
                                class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal" data-target="#commonModal"
                                data-url="{{ url('projects/create') }}" data-loading-target="commonModalBody"
                                data-modal-title="{{ cleanLang(__('lang.add_project')) }}"
                                data-action-url="{{ url('/projects') }}" data-action-method="POST"
                                data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
                                data-project-progress="0">
                                <i class="ti-folder"></i> {{ cleanLang(__('lang.project')) }}</a>
                        @endif

                        <!-- task -->
                        @if (auth()->user()->role->role_tasks >= 2)
                            <a href="javascript:void(0)"
                                class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal" data-target="#commonModal"
                                data-url="{{ url('/tasks/create?ref=quickadd') }}"
                                data-loading-target="commonModalBody"
                                data-modal-title="{{ cleanLang(__('lang.add_task')) }}"
                                data-action-url="{{ url('/tasks?ref=quickadd') }}" data-action-method="POST"
                                data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
                                data-project-progress="0">
                                <i class="ti-menu-alt"></i> {{ cleanLang(__('lang.task')) }}</a>
                        @endif

                        <!-- lead -->
                        @if (auth()->user()->role->role_leads >= 2)
                            <a href="javascript:void(0)"
                                class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal" data-target="#commonModal"
                                data-url="{{ url('/leads/create?ref=quickadd') }}"
                                data-loading-target="commonModalBody"
                                data-modal-title="{{ cleanLang(__('lang.add_lead')) }}"
                                data-action-url="{{ url('/leads?ref=quickadd') }}" data-action-method="POST"
                                data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
                                data-project-progress="0">
                                <i class="sl-icon-call-in"></i> {{ cleanLang(__('lang.lead')) }}</a>
                        @endif

                        <!-- invoice -->
                        @if (auth()->user()->role->role_invoices >= 2)
                            <a href="javascript:void(0)"
                                class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal" data-target="#commonModal"
                                data-url="{{ url('/invoices/create?ref=quickadd') }}"
                                data-loading-target="commonModalBody"
                                data-modal-title="{{ cleanLang(__('lang.add_invoice')) }}"
                                data-action-url="{{ url('/invoices?ref=quickadd') }}" data-action-method="POST"
                                data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
                                data-project-progress="0">
                                <i class="sl-icon-doc"></i> {{ cleanLang(__('lang.invoice')) }}</a>
                        @endif


                        <!-- estimate -->
                        @if (auth()->user()->role->role_estimates >= 2)
                            <a href="javascript:void(0)"
                                class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal" data-target="#commonModal"
                                data-url="{{ url('/estimates/create?ref=quickadd') }}"
                                data-loading-target="commonModalBody"
                                data-modal-title="{{ cleanLang(__('lang.add_estimate')) }}"
                                data-action-url="{{ url('/estimates?ref=quickadd') }}" data-action-method="POST"
                                data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
                                data-project-progress="0">
                                <i class="sl-icon-calculator"></i> {{ cleanLang(__('lang.estimate')) }}</a>
                        @endif


                        <!-- expense -->
                        @if (auth()->user()->role->role_expenses >= 2)
                            <a href="javascript:void(0)"
                                class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal" data-target="#commonModal"
                                data-url="{{ url('/expenses/create?ref=quickadd') }}"
                                data-loading-target="commonModalBody"
                                data-modal-title="{{ cleanLang(__('lang.add_expense')) }}"
                                data-action-url="{{ url('/expenses?ref=quickadd') }}" data-action-method="POST"
                                data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
                                data-project-progress="0">
                                <i class="ti-receipt"></i> {{ cleanLang(__('lang.expense')) }}</a>
                        @endif

                        <!-- payment -->
                        @if (auth()->user()->role->role_invoices >= 2)
                            <a href="javascript:void(0)"
                                class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal" data-target="#commonModal"
                                data-url="{{ url('/payments/create?ref=quickadd') }}"
                                data-loading-target="commonModalBody"
                                data-modal-title="{{ cleanLang(__('lang.add_payment')) }}"
                                data-action-url="{{ url('/payments?ref=quickadd') }}" data-action-method="POST"
                                data-action-ajax-loading-target="commonModalBody" data-save-button-class=""
                                data-project-progress="0">
                                <i class="ti-credit-card"></i> {{ cleanLang(__('lang.payment')) }}</a>
                        @endif

                        <!-- knowledgebase article -->
                        @if (auth()->user()->role->role_knowledgebase >= 2)
                            <a href="javascript:void(0)"
                                class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal" data-target="#commonModal" data-url="{{ url('kb/create') }}"
                                data-loading-target="commonModalBody"
                                data-modal-title="{{ cleanLang(__('lang.add_article')) }}"
                                data-action-url="{{ url('kb') }}" data-action-method="POST"
                                data-action-ajax-loading-target="commonModalBody" data-save-button-class="">
                                <i class="sl-icon-docs"></i> {{ cleanLang(__('lang.article')) }}</a>
                        @endif

                    </div>
                </li>
            @endif
        </div>
        <div class="page-wrapper">
            <div class="page-wrapper-overlay js-toggle-side-panel hidden" data-target=""></div>
            <div class="container grid-container">
                <div class="row g-4">
                    @php
                        $subMenus = [
                            ['label' => 'Dashboard', 'icon' => 'fa-home'],
                            ['label' => 'BOM (Bill Of Material)', 'icon' => 'fa-box'],
                            ['label' => 'BOQ (Bill Of Quantity)', 'icon' => 'fa-file-invoice'],
                            ['label' => 'MO (Manufacturing Order)', 'icon' => 'fa-clipboard-list'],
                            ['label' => 'Material Requirement Planning', 'icon' => 'fa-layer-group'],
                            ['label' => 'PMR (Production Material Request)', 'icon' => 'fa-business-time'],
                            // ['label' => 'MI (Material Issue)', 'icon' => 'fa-screwdriver-wrench'],
                            ['label' => 'Operation', 'icon' => 'fa-cogs'],
                            ['label' => 'Routing & Work-Center Management', 'icon' => 'fa-route'],
                            ['label' => 'Work Order Management', 'icon' => 'fa-tasks'],
                            ['label' => 'Production Planning', 'icon' => 'fa-project-diagram'],
                            ['label' => 'Work Station Control', 'icon' => 'fa-desktop'],
                            ['label' => 'Quality Control', 'icon' => 'fa-check-circle'],
                            ['label' => 'Sub Contracting', 'icon' => 'fa-handshake'],
                            ['label' => 'Scrap', 'icon' => 'fa-recycle'],
                        ];
                    @endphp

                    @foreach ($subMenus as $menu)
                        @php
                            $href = '#';
                            if ($menu['label'] === 'Operation') {
                                $href = route('operation.index');
                            } elseif ($menu['label'] === 'Material Requirement Planning') {
                                $href = route('mrp.index');
                            } elseif ($menu['label'] === 'MO (Manufacturing Order)') {
                                $href = route('mo.index');
                            } elseif ($menu['label'] === 'BOM (Bill Of Material)') {
                                $href = route('bom.index');
                            } elseif ($menu['label'] === 'Production Planning') {
                                $href = route('productionplanning.index');
                            } elseif ($menu['label'] === 'Routing & Work-Center Management') {
                                $href = route('workcenters.index');
                            } elseif ($menu['label'] === 'Work Station Control') {
                                $href = route('workstation.index');
                            } elseif ($menu['label'] === 'Quality Control') {
                                $href = route('qualitycontrol.index');
                            } elseif ($menu['label'] === 'Sub Contracting') {
                                $href = route('subcontracting.index');
                            } elseif ($menu['label'] === 'Scrap') {
                                $href = route('manufacturing.scrab.index');
                            }
                        @endphp
                        <div class="col-6 col-md-4 col-lg-3 my-2">
                            <a href="{{ $href }}" class="text-decoration-none text-dark">
                                <div class="tile">
                                    <i class="fa-solid {{ $menu['icon'] }}"></i>
                                    <span>{{ $menu['label'] }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @include('modals.actions-modal-wrapper')
    @include('modals.common-modal-wrapper')
    @include('modals.plain-modal-wrapper')
    @include('pages.authentication.modal.relogin')
    @include('layout.footerjs')
    @include('layout.automationjs')
    {!! config('system.settings_theme_body') !!}
    <script>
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
</body>

</html>
