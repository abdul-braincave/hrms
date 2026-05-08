<div class="sidebar">
    <div class="logo">
        <a class="navbar-brand" href="{{ url('/hrms/admin/dashboard') }}">
            <img src="{{ runtimeLogoSmall() }}" alt="homepage" class="logo-small" style="max-width: 100px" />
            <img src="{{ runtimeLogoLarge() }}" alt="homepage" class="logo-large" style="max-width: 100px" />
        </a>
    </div>
    <nav>
        @if (in_array(request()->route()->getName(), ['home', 'projects.index', 'tasks.index']))
            <a href="{{ url('project/dashboard') }}"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="{{ url('/projects') }}"><i class="fa-solid fa-diagram-project"></i></i> Projects</a>
            <a href="{{ url('/tasks') }}"><i class="fa-solid fa-list-check"></i> Tasks</a>
        @elseif(in_array(request()->route()->getName(), ['quo.index', 'sale-order.index', 'invoice.index']))
            <a href="{{ url('/quo') }}"><i class="fa-solid fa-file-export"></i> Quotation</a>
            <a href="{{ url('/sale-order') }}"><i class="fa-solid fa-file-circle-check"></i> Sales Order</a>
            {{-- <a href="{{ url('hrms/admin/finance/invoice') }}"><i class="fa-solid fa-file-invoice"></i> Invoice</a> --}}
            <a href="{{ url('/invoice') }}"><i class="fa-solid fa-file-invoice"></i> Invoice</a>
        @elseif(request()->route()->uri == 'map')
            <a href="{{ url('/map') }}"><i class="fas fa-cogs"></i> Location</a>
        @elseif(request()->route()->getName() == 'expenses.index')
            <a href="{{ url('hrms/admin/supplier') }}"><i class="fas fa-cogs"></i> Supplier</a>
            <a href="<?php echo url('hrms/admin/product/indent?purchase'); ?>"><i class="fa-solid fa-clipboard-list"></i> <span>Indent</span></a>
            <a href="{{ url('hrms/admin/purchase/purchase_requistion') }}"><i class="fas fa-cogs"></i> Purchase
                Requisition</a>
            <a href="{{ url('hrms/admin/purchase/rfq') }}"><i class="fa-solid fa-file-lines"></i> RFQ</a>
            <a href="{{ url('hrms/admin/purchase') }}"><i class="fas fa-cogs"></i> Purchase Order</a>
            <a href="{{ url('hrms/admin/purchase/grn_view') }}"><i class="fas fa-cogs"></i> GRN</a>
            <a href="{{ url('/expenses') }}"><i class="fas fa-cogs"></i> Purchase Expense</a>
        @elseif(request()->route()->getName() == 'clients.index')
            <a href="{{ url('/clients') }}"><i class="fas fa-cogs"></i> CRM</a>
        @elseif(request()->route()->getName() == 'acquisitionapproval.index')
            <a href="{{ url('land-acquisition/acquisition-approval') }}"><i class="fas fa-cogs"></i> Acquisition
                Approval</a>
        @elseif(request()->route()->getName() == 'paymentregistration.payment')
            <a href="{{ url('land-acquisition/payment-registration') }}">
                <i class="fas fa-cogs"></i>
                Payment & Registration Management
            </a>
        @elseif(request()->route()->getName() == 'resourcetracking.resource_tracking')
            <a href="{{ url('land-acquisition/resource-tracking') }}">
                <i class="fas fa-cogs"></i>
                Cost & Resource Tracking
            </a>
        @elseif(request()->route()->getName() == 'legalchecklist.checklist')
            <a href="{{ url('land-acquisition/legal-checklist') }}">
                <i class="fas fa-cogs"></i> Compliance & Legal Checklist
            </a>
        @elseif(request()->route()->getName() == 'tickets.index')
            <a href="{{ url('/tickets') }}"><i class="fas fa-cogs"></i> Support</a>
        @elseif(request()->route()->getName() == 'knowledgebase.index')
            <a href="{{ url('/knowledgebase') }}"><i class="fas fa-cogs"></i> Knowledgebase</a>
        @elseif(request()->is('finance*'))
            @can('permission', '105.5.1')
                <a href="{{ route('finance.dashboard') }}"><i class="fa-regular fa-circle"></i> Dashboard</a>
            @endcan
            @can('permission', '105.5.2')
                <a href="{{ route('finance.bank.index') }}"><i class="fa-regular fa-circle"></i> Bank</a>
            @endcan
            @can('permission', '105.5.3')
                <a href="{{ route('finance.transaction.index') }}"><i class="fa-regular fa-circle"></i>Transactions</a>
            @endcan
            @can(['permission'], ['105.5.4', '105.5.4.1', '105.5.4.2', '105.5.4.3', '105.5.4.4'])
                {{-- <a href="{{ route('finance.cash-register.index') }}"><i class="fa-regular fa-circle"></i>Cash Register</a> --}}
                <a href="{{ route('finance.petty-cash.index') }}"><i class="fa-regular fa-circle"></i>Petty Cash</a>
            @endcan
        @endif
    </nav>
</div>

<div class="top-bar">
    <div class="d-flex align-items-center">
        <button id="toggleSidebar" class="btn color mr-2">
            <i class="fas fa-bars"></i>
        </button>
        <button class="btn color mr-2" onclick="history.go(-1);"><i class="fa-solid fa-arrow-left"></i> </button>
        <button class="btn color mr-2" onclick="history.go(+1);"><i class="fa-solid fa-arrow-right"></i> </button>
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
            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown" style="width: 250px;">
                <li class="px-3 py-2">
                    <strong>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</strong><br>
                    <small>{{ auth()->user()->email }}</small>
                    <a href="javascript:void(0)"
                        class="btn btn-rounded btn-danger text-light btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                        data-toggle="modal" data-target="#commonModal" data-url="{{ url('/user/avatar') }}"
                        data-loading-target="commonModalBody" data-modal-size="modal-sm"
                        data-modal-title="{{ cleanLang(__('lang.update_avatar')) }}" data-header-visibility="hidden"
                        data-header-extra-close-icon="visible" data-action-url="{{ url('/user/avatar') }}"
                        data-action-method="PUT">{{ cleanLang(__('lang.update_avatar')) }}</a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <a href="javascript:void(0)"
                        class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form" data-toggle="modal"
                        data-target="#commonModal"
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
                        class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form" data-toggle="modal"
                        data-target="#commonModal" data-url="{{ url('user/updatenotifications') }}"
                        data-loading-target="commonModalBody"
                        data-modal-title="{{ cleanLang(__('lang.notification_settings')) }}"
                        data-action-url="{{ url('user/updatenotifications') }}" data-action-method="PUT"
                        data-modal-size="modal-lg" data-form-design="form-material" data-header-visibility="hidden"
                        data-header-extra-close-icon="visible" data-action-ajax-class="js-ajax-ux-request"
                        data-action-ajax-loading-target="commonModalBody">
                        <i class="sl-icon-bell p-r-4"></i>
                        {{ cleanLang(__('lang.notification_settings')) }}</a>
                </li>

                <!--update password-->
                <li>
                    <a href="javascript:void(0)" id="topnavUpdatePasswordButton"
                        class="edit-add-modal-button js-ajax-ux-request reset-target-modal-form" data-toggle="modal"
                        data-target="#commonModal" data-url="{{ url('user/updatepassword') }}"
                        data-loading-target="commonModalBody"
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
                {{-- <i class="mdi mdi-plus-circle-multiple-outline text-danger font-28"></i> --}}
                <i class="fa-solid fa-circle-plus text-danger" style="font-size:28px;"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <!-- project -->
                @if (auth()->user()->role->role_projects >= 2)
                    <a href="javascript:void(0)"
                        class="dropdown-item dropdown-item-iconed edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                        data-toggle="modal" data-target="#commonModal" data-url="{{ url('projects/create') }}"
                        data-loading-target="commonModalBody"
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
                        data-url="{{ url('/tasks/create?ref=quickadd') }}" data-loading-target="commonModalBody"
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
                        data-url="{{ url('/leads/create?ref=quickadd') }}" data-loading-target="commonModalBody"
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
                        data-url="{{ url('/invoices/create?ref=quickadd') }}" data-loading-target="commonModalBody"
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
                        data-url="{{ url('/estimates/create?ref=quickadd') }}" data-loading-target="commonModalBody"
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
                        data-url="{{ url('/expenses/create?ref=quickadd') }}" data-loading-target="commonModalBody"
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
                        data-url="{{ url('/payments/create?ref=quickadd') }}" data-loading-target="commonModalBody"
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
