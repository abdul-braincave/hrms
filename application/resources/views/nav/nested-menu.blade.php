@if (auth()->user()->getUserRoleAttribute() != 'super admin')
    <script>
        window.location = "/hrms/admin/dashboard";
    </script>
@endif
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>Lucent ERP</title>
    <!-- Favicon icon -->
    <link rel="apple-touch-icon" sizes="57x57" href="/public/images/favicon/57 X 57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/public/images/favicon/60 X 60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/public/images/favicon/72 X 72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/public/images/favicon/76 X 76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/public/images/favicon/114 X 114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/public/images/favicon/120 X 120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/public/images/favicon/144 X 144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/public/images/favicon/152 X 152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/public/images/favicon/180 X 180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/public/images/favicon/192 X 192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/public/images/favicon/32 X 32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/public/images/favicon/96 X 96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/public/images/favicon/16 X 16.png">
    <meta name="msapplication-TileImage" content="/public/images/favicon/144 X 144.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    {{-- other start --}}
    <script src="/public/vendor/js/vendor.header.js?v={{ config('system.versioning') }}"></script>
    <?php $theme = ['template_1', 'basic_form']; ?>
    <link rel="stylesheet"
        href="/hrms/skin/hrsale_assets/theme_assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
    <!--VENDORS CSS-->
    <link rel="stylesheet" href="/public/vendor/css/vendor.css?v={{ config('system.versioning') }}">
    <!--THEME STYLE-->
    <link href="/{{ config('theme.selected_theme_css') }} " rel="stylesheet">

    <!--USERS CUSTON CSS FILE-->
    <link href="/public/css/custom.css?v={{ config('system.versioning') }}" rel="stylesheet">
    <!--SET DYNAMIC VARIABLE IN JAVASCRIPT-->
    <script type="text/javascript">
        //name space & settings
        NX = (typeof NX == 'undefined') ? {} : NX;
        NXJS = (typeof NXJS == 'undefined') ? {} : NXJS;
        NXLANG = (typeof NXLANG == 'undefined') ? {} : NXLANG;
        NXINVOICE = (typeof NXINVOICE == 'undefined') ? {} : NXINVOICE;
        NXGMAP = (typeof NXGMAP == 'undefined') ? {} : NXGMAP;
        NX.data = (typeof NX.data == 'undefined') ? {} : NX.data;

        NXINVOICE.DATA = {};
        NXINVOICE.DOM = {};
        NXINVOICE.CALC = {};

        //variables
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

        //javascript console debug modes
        NX.debug_javascript = "{{ config('app.debug_javascript') }}";

        //popover template
        NX.basic_popover_template = '<div class="popover card-popover" role="tooltip">' +
            '<span class="popover-close" onclick="$(this).closest(\'div.popover\').popover(\'hide\');" aria-hidden="true">' +
            '<i class="ti-close"></i></span>' +
            '<div class="popover-header"></div><div class="popover-body" id="popover-body"></div></div>';

        //lang - used in .js files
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

    <!--boot js-->
    <script src="/public/js/core/head.js?v={{ config('system.versioning') }}"></script>

    {!! config('system.settings_theme_head') !!}
    {{-- Other end --}}
    <style>
        html {
            background-color: #f1f5f9;
        }

        body {
            background-color: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding-bottom: 60px;
        }

        .top-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 50px;
            background-color: #ffffff;
            border-bottom: 1px solid #ddd;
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
            padding-top: 80px;
            max-width: 1000px;
            margin: auto;
        }

        .tile {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 30px 15px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s, background-color 0.2s;
            cursor: pointer;
            color: #561c24;
        }

        .tile:hover {
            background-color: #561c24;
            color: #ffffff;
            transform: translateY(-5px);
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
            max-height: 70px;
        }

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

        @media (max-width: 768px) {
            .header-heading {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="d-flex align-items-center">
            <button class="btn color me-2" onclick="history.go(-1);"><i class="fa-solid fa-arrow-left"></i> </button>
            <button class="btn color me-2" onclick="history.go(+1);"><i class="fa-solid fa-arrow-right"></i> </button>
            <div class="title"><a class="btn color mr-2" href="{{ url('grid-menu') }}" role="button"><i
                        class="fa-solid fa-house-chimney"></i></a></div>
        </div>

        <div class="actions d-flex align-items-center" id="header_action">
            <div class="search-container">
                <form action="" method="GET" class="search-form d-flex align-items-center">
                    <input type="text" class="search-input" placeholder="Search...">
                    <a href="javascript:void(0);" class="search-icon text-decoration-none text-dark">
                        <i class="sl-icon-magnifier"></i>
                    </a>
                </form>
            </div>
            <!-- event notifications -->
            <ul class="navbar-nav navbar-top-right my-lg-0">
                <li class="nav-item dropdown" id="topnav-notification-dropdown"
                    data-url="{{ url('events/topnav?eventtracking_status=unread') }}" data-progress-bar='hidden'
                    data-loading-target="topnav-events-container">
                    <a class="nav-link dropdown-toggle p-t-10 font-23 waves-dark" href="javascript:void(0)"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="sl-icon-bell"></i>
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
                                    data-url="{{ url('events/mark-allread-my-events') }}" data-progress-bar='hidden'>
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
                <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                    id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-circle fa-lg"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown"
                    style="width: 250px;">
                    <li class="px-3 py-2">
                        <strong>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</strong><br>
                        <small>{{ auth()->user()->email }}</small>
                        <a href="javascript:void(0)"
                            class="btn btn-rounded btn-danger btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form text-light"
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
                            class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form text-decoration-none text-dark"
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
                            <a href="{{ url('/timesheets/my') }}" class="text-decoration-none text-dark">
                                <i class="ti-timer p-r-4"></i>
                                {{ cleanLang(__('lang.my_time_sheets')) }}</a>
                        </li>
                    @endif

                    @if (auth()->user()->is_client_owner)
                        <!--edit company profile-->
                        <li>
                            <a href="javascript:void(0)"
                                class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form text-decoration-none text-dark"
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
                                class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form text-decoration-none text-dark"
                                data-toggle="modal" data-target="#commonModal" data-url="{{ url('/clients/logo') }}"
                                data-loading-target="commonModalBody" data-modal-size="modal-sm"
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
                            class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form text-decoration-none text-dark"
                            data-toggle="modal" data-target="#commonModal"
                            data-url="{{ url('user/updatenotifications') }}" data-loading-target="commonModalBody"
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
                            class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form text-decoration-none text-dark"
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

    <!-- Grid Menu -->
    <div class="container grid-container">
        <div class="row g-4">
            @if ($name == 'hrms')
                @can('permission', 'organization')
                    <div class="col-6 col-md-6 col-lg-3">
                        <a href="{{ url('/hrms/admin/company') }}" class="text-decoration-none text-dark">
                            <div class="tile">
                                <i class="fa fa-building"></i>
                                <span>Organization</span>
                            </div>
                        </a>
                    </div>
                @endcan
                @can('permission', 'hr_dashboard')
                    <div class="col-6 col-md-6 col-lg-3">
                        <a href="{{ url('/hrms/admin/dashboard') }}" class="text-decoration-none text-dark">
                            <div class="tile">
                                <i class="fa-solid fa-house-chimney"></i>
                                <span>HR Dashboard</span>
                            </div>
                        </a>
                    </div>
                @endcan
                @can('permission', '103')
                    <div class="col-6 col-md-6 col-lg-3">
                        <a href="{{ url('/hrms/admin/employees/staff_dashboard') }}"
                            class="text-decoration-none text-dark">
                            <div class="tile">
                                <i class="fas fa-user"></i>
                                <span>Staff</span>
                            </div>
                        </a>
                    </div>
                @endcan
                @can('permission', '12')
                    <div class="col-6 col-md-6 col-lg-3">
                        <a href="{{ url('/hrms/admin/awards') }}" class="text-decoration-none text-dark">
                            <div class="tile">
                                <i class="fa-solid fa-futbol"></i>
                                <span>Core HR</span>
                            </div>
                        </a>
                    </div>
                @endcan
                @can('permission', '27')
                    <div class="col-6 col-md-6 col-lg-3">
                        <a href="{{ url('/hrms/admin/timesheet/attendance_dashboard') }}"
                            class="text-decoration-none text-dark">
                            <div class="tile">
                                <i class="fa-solid fa-clock"></i>
                                <span>Timesheet</span>
                            </div>
                        </a>
                    </div>
                @endcan
                @can('permission', 'live_location')
                    <div class="col-6 col-md-6 col-lg-3">
                        <a href="{{ url('/map') }}" class="text-decoration-none text-dark">
                            <div class="tile">
                                <i class="fa-solid fa-map"></i>
                                <span>{{ cleanLang(__('lang.live_location')) }}</span>
                            </div>
                        </a>
                    </div>
                @endcan
                @can('permission', '32')
                    <div class="col-6 col-md-6 col-lg-3">
                        <a href="{{ url('/hrms/admin/payroll/generate_payslip') }}"
                            class="text-decoration-none text-dark">
                            <div class="tile">
                                <i class="fa fa-calculator"></i>
                                <span>Payroll</span>
                            </div>
                        </a>
                    </div>
                @endcan
                @can('permission', 't4')
                    <div class="col-6 col-md-6 col-lg-3">
                        <a href="{{ url('/hrms/admin/efilings/employerdetails') }}"
                            class="text-decoration-none text-dark">
                            <div class="tile">
                                <i class="fa fa-file"></i>
                                <span>E Filling</span>
                            </div>
                        </a>
                    </div>
                @endcan

                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/job_post') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa fa-newspaper"></i>
                            <span>Recruitment</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/reports') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa fa-bar-chart"></i>
                            <span>HR Reports</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/training') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa fa-graduation-cap"></i>
                            <span>Training</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/performance_indicator') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa fa-cube"></i>
                            <span>Performance</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/tickets') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa fa-ticket"></i>
                            <span>Tickets</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/files') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa fa-file-text"></i>
                            <span>Files Manager</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/events') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa fa-calendar-plus"></i>
                            <span>Events & Meetings</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/timecard') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa fa-calendar-plus"></i>
                            <span>Daily Activity</span>
                        </div>
                    </a>
                </div>
            @elseif($name == 'finance')
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="#" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-chart-line"></i>
                            <span>Dashboard</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/ledger') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-file-invoice"></i>
                            <span>Ledger Management</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/payable') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                            <span>Accounts Payable</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/receivable') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-satellite-dish"></i>
                            <span>Accounts Receivable</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/journal') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-book-journal-whills"></i>
                            <span>Journal Entries</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ route('finance.dashboard') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-sack-dollar"></i>
                            <span>Bank & Cash Management</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="#" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-layer-group"></i>
                            <span>Taxation & Compliance</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="#" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-building"></i>
                            <span>Budget & Forecasting</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/finance_reporting') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa fa-file-text"></i>
                            <span>Financial Reporting</span>
                        </div>
                    </a>
                </div>
                <!-- <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/admin/reports') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa fa-bar-chart"></i>
                            <span>HR Reports</span>
                        </div>
                    </a>
                </div> -->
                {{-- Vms Start Dashboard --}}
            @elseif($name == 'vehicle')
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('hrms/vms/dashboard') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-chart-line"></i>
                            <span>Dashboard</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('/hrms/vms/vehicle') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"
                                fill="currentColor" class="bi bi-bus-front-fill" viewBox="0 0 16 16">
                                <path
                                    d="M16 7a1 1 0 0 1-1 1v3.5c0 .818-.393 1.544-1 2v2a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5V14H5v1.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-2a2.5 2.5 0 0 1-1-2V8a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1V2.64C1 1.452 1.845.408 3.064.268A44 44 0 0 1 8 0c2.1 0 3.792.136 4.936.268C14.155.408 15 1.452 15 2.64V4a1 1 0 0 1 1 1zM3.552 3.22A43 43 0 0 1 8 3c1.837 0 3.353.107 4.448.22a.5.5 0 0 0 .104-.994A44 44 0 0 0 8 2c-1.876 0-3.426.109-4.552.226a.5.5 0 1 0 .104.994M8 4c-1.876 0-3.426.109-4.552.226A.5.5 0 0 0 3 4.723v3.554a.5.5 0 0 0 .448.497C4.574 8.891 6.124 9 8 9s3.426-.109 4.552-.226A.5.5 0 0 0 13 8.277V4.723a.5.5 0 0 0-.448-.497A44 44 0 0 0 8 4m-3 7a1 1 0 1 0-2 0 1 1 0 0 0 2 0m8 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0m-7 0a1 1 0 0 0 1 1h2a1 1 0 1 0 0-2H7a1 1 0 0 0-1 1" />
                            </svg>
                            <span>Vehicle Management</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('hrms/vms/trips') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-box"></i>
                            <span>Bookings</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('hrms/vms/fuel') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"
                                fill="currentColor" class="bi bi-droplet-half" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M7.21.8C7.69.295 8 0 8 0q.164.544.371 1.038c.812 1.946 2.073 3.35 3.197 4.6C12.878 7.096 14 8.345 14 10a6 6 0 0 1-12 0C2 6.668 5.58 2.517 7.21.8m.413 1.021A31 31 0 0 0 5.794 3.99c-.726.95-1.436 2.008-1.96 3.07C3.304 8.133 3 9.138 3 10c0 0 2.5 1.5 5 .5s5-.5 5-.5c0-1.201-.796-2.157-2.181-3.7l-.03-.032C9.75 5.11 8.5 3.72 7.623 1.82z" />
                                <path fill-rule="evenodd"
                                    d="M4.553 7.776c.82-1.641 1.717-2.753 2.093-3.13l.708.708c-.29.29-1.128 1.311-1.907 2.87z" />
                            </svg>
                            <span>Fuel</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('hrms/vms/reminder') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-bell"></i>
                            <span>Reminder</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('hrms/vms/incomexpense') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-money-bill"></i>
                            <span>Bank & Cash Management</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('hrms/vms/tracking') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-briefcase"></i>
                            <i class="fa-solid fa-calculator"></i>
                            <span>Taxation & Compliance</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('hrms/vms/geofence') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-location-crosshairs"></i>
                            <span>Geofence</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('hrms/vms/reports/booking') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa fa-file-text"></i>
                            <span>Reports</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <a href="{{ url('hrms/vms/settings/websitesetting') }}" class="text-decoration-none text-dark">
                        <div class="tile">
                            <i class="fa-solid fa-gear"></i>
                            <span>Settings</span>
                        </div>
                    </a>
                </div>
                {{-- Vms End Dashboard --}}
            @endif
        </div>
    </div>
    <footer class="bg-white border-top py-2 text-center" style="position: fixed; bottom: 0px; width : 100%;">
        <small>&copy; 2025 Lucent ERP Powered by Braincave Software Pvt. Ltd.</small>
    </footer>

    {{-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script> --}}
    @include('modals.common-modal-wrapper')
    {{-- @include('pages.authentication.modal.relogin') --}}
    @include('layout.footerjs')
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
            name = '';

            if ('{{ $name }}' == 'hrms') {
                name = 'HRM'
            } else {
                name = {{ ucfirst($name) }};
            }
            $('<h3 class="h3 header-heading">' + name + '</h3>')
                .css({
                    'white-space': 'nowrap',
                    'overflow': 'hidden',
                    'text-overflow': 'ellipsis',
                    'max-width': '100%'
                })
                .insertBefore('#header_action');
        });
    </script>
    {!! config('system.settings_theme_body') !!}
    <script>
        window.onload = function() {
            NProgress.done()
        }
    </script>
</body>

</html>
