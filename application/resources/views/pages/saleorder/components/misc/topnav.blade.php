<ul class="nav nav-tabs profile-tab" role="tablist">

    {{-- ✅ OVERVIEW --}}
    <li class="nav-item">
        <a class="nav-link tabs-menu-item {{ $page['tabmenu_overview'] ?? 'active' }}"
            href="{{ url('/sale-order/' . request()->segment(2)) }}" data-tab-key="overview" data-show-add="0"
            role="tab">
            Overview
        </a>
    </li>

    {{-- ✅ PRODUCTS --}}
    <li class="nav-item">
        <a class="nav-link js-dynamic-url js-ajax-ux-request {{ $page['tabmenu_products'] ?? '' }}" data-toggle="tab"
            data-tab-key="products" data-show-add="1" data-modal-type="products"
            data-loading-target="embed-content-container"
            data-url="{{ url('/sale-order/products?saleorder_id=' . $page['saleorder_id']) }}" href="#clients_ajaxtab">
            Products
        </a>
    </li>

    {{-- ✅ QUOTATION --}}
    <li class="nav-item">
        <a class="nav-link js-dynamic-url js-ajax-ux-request {{ $page['tabmenu_saleorder'] ?? '' }}" data-toggle="tab"
            data-tab-key="saleorder" data-show-add="0" data-loading-target="embed-content-container"
            data-url="{{ url('/sale-order/saleorder?saleorder_id=' . $page['saleorder_id']) }}" href="#clients_ajaxtab">
            Saleorder
        </a>
    </li>

    {{-- ✅ Billing Address --}}
    <li class="nav-item">
        <a class="nav-link js-dynamic-url js-ajax-ux-request {{ $page['tabmenu_billing'] ?? '' }}" data-toggle="tab"
            data-tab-key="billing" data-show-add="1" data-modal-type="billing"
            data-loading-target="embed-content-container"
            data-url="{{ url('/sale-order/billing?saleorder_id=' . $page['saleorder_id']) }}" href="#clients_ajaxtab">
            Billing Address
        </a>
    </li>


    {{-- ✅ Shipping Address --}}
    <li class="nav-item">
        <a class="nav-link js-dynamic-url js-ajax-ux-request {{ $page['tabmenu_quotation'] ?? '' }}" data-toggle="tab"
            data-tab-key="shipping" data-show-add="1" data-modal-type="shipping"
            data-loading-target="embed-content-container"
            data-url="{{ url('/sale-order/shipping?saleorder_id=' . $page['saleorder_id']) }}" href="#clients_ajaxtab">
            Shipping Address
        </a>
    </li>

    {{-- ✅ invoice --}}
    <li class="nav-item">
        <a class="nav-link js-dynamic-url js-ajax-ux-request {{ $page['tabmenu_invoice'] ?? '' }}" data-toggle="tab"
            data-tab-key="invoice" data-show-add="1" data-modal-type="invoice"
            data-loading-target="embed-content-container"
            data-url="{{ url('/sale-order/invoice?saleorder_id=' . $page['saleorder_id']) }}" href="#clients_ajaxtab">
            invoice
        </a>
    </li>

    {{-- ✅ files --}}
    <li class="nav-item">
        <a class="nav-link js-dynamic-url js-ajax-ux-request {{ $page['tabmenu_files'] ?? '' }}" data-toggle="tab"
            data-tab-key="files" data-show-add="1" data-modal-type="files" data-loading-target="embed-content-container"
            data-url="{{ url('/sale-order/files?saleorder_id=' . $page['saleorder_id']) }}" href="#clients_ajaxtab">
            Files
        </a>
    </li>

    {{-- ✅ PAYMENT SCHEDULE --}}
    <li class="nav-item">
        <a class="nav-link js-dynamic-url js-ajax-ux-request {{ $page['tabmenu_payment'] ?? '' }}" data-toggle="tab"
            data-tab-key="payment" data-show-add="0" data-loading-target="embed-content-container"
            data-url="{{ url('/sale-order/payment?saleorder_id=' . $page['saleorder_id']) }}" href="#clients_ajaxtab">
            Payment Schedule
        </a>
    </li>
    {{-- ✅ Projects --}}
    <li class="nav-item">
        <a class="nav-link js-dynamic-url js-ajax-ux-request {{ $page['tabmenu_projects'] ?? '' }}" data-toggle="tab"
            data-tab-key="projects" data-show-add="0" data-loading-target="embed-content-container"
            data-url="{{ url('/sale-order/projects?saleorder_id=' . $page['saleorder_id']) }}" href="#clients_ajaxtab">
            Projects
        </a>
    </li>

</ul>
