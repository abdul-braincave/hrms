<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}" id="meta-csrf" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>LucentERP | {{ clean($page['meta_title'] ?? '') }}</title>

    <!--BASEURL-->
    <base href="{{ url('/') }}" target="_self">

    <!--JQUERY & OTHER HEADER JS-->
    <script src="/public/vendor/js/vendor.header.js?v={{ config('system.versioning') }}"></script>

    <!--BOOTSTRAP-->
    <link href="/public/vendor/css/bootstrap/bootstrap.min.css" rel="stylesheet">

    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> --}}

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="public/vendor/js/html5shiv/html5shiv.js"></script>
    <script src="public/vendor/js/respond/respond.min.js"></script>
    <![endif]-->


    <?php $theme = ['template_1', 'basic_form']; ?>

    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.css" />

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










    <!--GOOGLE FONTS-->
    <!-- <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700" rel="stylesheet"
        type="text/css"> -->


    <!--VENDORS CSS-->
    <link rel="stylesheet" href="/public/vendor/css/vendor.css?v={{ config('system.versioning') }}">

    <!--THEME STYLE-->
    <link href="/{{ config('theme.selected_theme_css') }} " rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="/hrms/skin/hrsale_assets/theme_assets/bower_components/font-awesome/css/font-awesome.min.css">

    <!--USERS CUSTON CSS FILE-->
    <link href="/public/css/custom.css?v={{ config('system.versioning') }}" rel="stylesheet">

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
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/public/images/favicon/144 X 144.png">
    <meta name="theme-color" content="#ffffff">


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
    {{-- @stack('scripts') --}}
    <!--boot js-->
    <script src="/public/js/core/head.js?v={{ config('system.versioning') }}"></script>
    {{-- <script src="public\js\core\app.js"></script> --}}

    <!--[note: no sanitizing required] for this trusted content, which is added by the admin-->
    {!! config('system.settings_theme_head') !!}
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
            box-sizing: border-box;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 200px;
            background-color: #ffffff;
            border-right: 1px solid #ddd;
            z-index: 999;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow: scroll;
            transition: all 0.3s ease;
        }

        .sidebar .logo {
            height: 50px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 20px;
            color: #561c24;
            border-bottom: 1px solid #ddd;
            transition: all 0.3s ease;
        }

        .sidebar nav {
            width: 100%;
            padding-top: 10px;
        }

        .sidebar nav a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            margin: 8px 10px;
            border-radius: 10px;
            color: #561c24;
            text-decoration: none;
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: background-color 0.3s, transform 0.2s, padding 0.3s ease;
            font-weight: 600;
        }

        .sidebar nav a:hover {
            background-color: #561c24;
            color: #ffffff;
            transform: translateX(5px);
        }

        .sidebar nav a i {
            margin-right: 10px;
        }

        /* Top bar */
        .top-bar {
            position: fixed;
            top: 0;
            left: 200px;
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
            color: #333;
            cursor: pointer;
        }

        .page-wrapper {
            margin-left: 200px;
            padding-top: 60px;
            padding: 80px 20px 20px;
            transition: margin-left 0.3s ease;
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

        @media screen and (max-width: 600px) {
            .sidebar {
                display: none;
            }

            .top-bar {
                left: 0px;
            }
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

            .header-heading {
                display: none;
            }
        }

        .fix-header .page-wrapper {
            padding-top: 20px;
        }

        .page-wrapper {
            padding: 80px 10px 20px;
        }
    </style>
</head>
