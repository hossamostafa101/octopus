<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <base href="./">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="description" content="لوحة تحكم اوكتوبوس">
    <meta name="author" content="Łukasz Holeczek">
    <meta name="keyword" content="Bootstrap,Admin,Template,Open,Source,jQuery,CSS,HTML,RWD,Dashboard">
    <title>اوكتوبوس</title>

    <link rel="apple-touch-icon" sizes="57x57" href={{ asset('/public/admin/assets/favicon/apple-icon-57x57.png') }}>
    <link rel="apple-touch-icon" sizes="60x60" href={{ asset('/public/admin/assets/favicon/apple-icon-60x60.png') }}>
    <link rel="apple-touch-icon" sizes="72x72" href={{ asset('/public/admin/assets/favicon/apple-icon-72x72.png') }}>
    <link rel="apple-touch-icon" sizes="76x76" href={{ asset('/public/admin/assets/favicon/apple-icon-76x76.png') }}>
    <link rel="apple-touch-icon" sizes="114x114"
        href={{ asset('/public/admin/assets/favicon/apple-icon-114x114.png') }}>
    <link rel="apple-touch-icon" sizes="120x120"
        href={{ asset('/public/admin/assets/favicon/apple-icon-120x120.png') }}>
    <link rel="apple-touch-icon" sizes="144x144"
        href={{ asset('/public/admin/assets/favicon/apple-icon-144x144.png') }}>
    <link rel="apple-touch-icon" sizes="152x152"
        href={{ asset('/public/admin/assets/favicon/apple-icon-152x152.png') }}>
    <link rel="apple-touch-icon" sizes="180x180"
        href={{ asset('/public/admin/assets/favicon/apple-icon-180x180.png') }}>
    <link rel="icon" type="image/png" sizes="192x192"
        href={{ asset('/public/admin/assets/favicon/android-icon-192x192.png') }}>
    <link rel="icon" type="image/png" sizes="32x32"
        href={{ asset('/public/admin/assets/favicon/favicon-32x32.png') }}>
    <link rel="icon" type="image/png" sizes="96x96"
        href={{ asset('/public/admin/assets/favicon/favicon-96x96.png') }}>
    <link rel="icon" type="image/png" sizes="16x16"
        href={{ asset('/public/admin/assets/favicon/favicon-16x16.png') }}>
    <link rel="manifest" href={{ asset('/public/admin/assets/favicon/manifest.json') }}>
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content={{ asset('/public/admin/assets/favicon/ms-icon-144x144.png') }}>
    <meta name="theme-color" content="#ffffff">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Vendors styles-->
    <link rel="stylesheet" href={{ asset('/public/admin/vendors/simplebar/css/simplebar.css') }}>
    <link rel="stylesheet" href={{ asset('/public/admin/css/vendors/simplebar.css') }}>

    <!-- CoreUI main styles -->
    <link href={{ asset('/public/admin/css/style.css') }} rel="stylesheet">

    <script src="{{ asset('/public/admin/js/config.js') }}"></script>
    <script src="{{ asset('/public/admin/js/color-modes.js') }}"></script>
    <link href="{{ url('/public/admin/vendors/@coreui/chartjs/css/coreui-chartjs.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

    {{-- Google Font: Cairo (Arabic) --}}
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap RTL (يجب أن يأتي بعد ملفات Bootstrap/CoreUI الافتراضية لكي يُطبق الانعكاس) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


    <!-- تحسينات RTL بسيطة إن لزم -->
    <style>
        body {
            direction: rtl;
            text-align: right;
        }

        .sidebar-nav .nav-link,
        .dropdown-menu {
            text-align: right;
        }

        /* لضبط مكان زر فتح القائمة في الاتجاه RTL باستخدام خصائص منطقية */
        .header .header-toggler {
            margin-inline-start: -14px;
        }

        /* عكس أي أسهم افتراضية إن ظهرت */
        .nav-group-toggle::after {
            transform: scaleX(-1);
        }

        <style>

        /* امنع أي pseudo-content أو خلفيات على Previous/Next الخاصة بالـ DataTables */
        .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
        .dataTables_wrapper .dataTables_paginate .paginate_button.next {
            position: static !important;
            width: auto !important;
            height: auto !important;
            background: none !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.previous::before,
        .dataTables_wrapper .dataTables_paginate .paginate_button.previous::after,
        .dataTables_wrapper .dataTables_paginate .paginate_button.next::before,
        .dataTables_wrapper .dataTables_paginate .paginate_button.next::after {
            content: none !important;
        }

        /* شكل أزرار الترقيم */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            display: inline-block;
            padding: .375rem .625rem;
            margin: 0 .125rem;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: .25rem;
            background: transparent;
            color: #9fb3ff;
            /* عدّل حسب ثيمك الداكن */
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: rgba(159, 179, 255, .15);
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            opacity: .5;
            cursor: not-allowed;
            background: transparent;
        }

        /* لو الـ RTL قلب ترتيب الأرقام أو خلّى الأسهم يمين/يسار بشكل غريب */
        html[dir="rtl"] .dataTables_wrapper .dataTables_paginate {
            direction: ltr;
            /* يخلي الأرقام بترتيبها الطبيعي */
            text-align: left;
            /* مكان الأزرار */
        }
    </style>

    <script src={{ asset('/public/admin/js/config.js') }}></script>
    <script src={{ asset('/public/admin/js/color-modes.js') }}></script>
    <link href={{ url('/public/admin/vendors/@coreui/chartjs/css/coreui-chartjs.css') }} rel="stylesheet">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    @yield('style')
    @stack('head')
</head>

<body>
    <div class="sidebar sidebar-dark sidebar-fixed border-start" id="sidebar">
        <div class="sidebar-header border-bottom align-items-center justify-content-center">
            <div class="sidebar-brand">
                <img src={{ asset('/public/frontend/assets/img/qarenly/logo3.png') }} class="sidebar-brand-full"
                    width="auto" height="46" alt="سونيك">
            </div>
            <button class="btn-close d-lg-none" type="button" data-coreui-theme="dark" aria-label="إغلاق"
                onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"></button>
        </div>
        {{-- @php
        $u = auth()->user();

        // كتل الصلاحيات لكل مجموعة
        $canCatalog = $u?->canAny(['brands.view','devices.view']);
        $canUsers = $u?->can('users.view');
        $canContent = $u?->canAny(['reviews.view','news.view','articles.view']);
        $canRBAC = $u?->canAny(['roles.view','permissions.view','settings.thirdparty.view']);
        @endphp --}}

        <ul class="sidebar-nav" data-coreui="navigation" data-simplebar="">

            {{-- لوحة التحكم --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <svg class="nav-icon">
                        <use
                            xlink:href="{{ asset('/public/admin/vendors/@coreui/icons/svg/free.svg') }}#cil-speedometer">
                        </use>
                    </svg>
                    لوحة التحكم
                </a>
            </li>

            <li class="nav-title">الإدارة</li>

            {{-- @php
                $investorGroupActive = request()->routeIs('admin.investors.*');

                $financeGroupActive =
                    request()->routeIs('admin.investments.*') ||
                    request()->routeIs('admin.deals.*') ||
                    request()->routeIs('admin.transactions.*') ||
                    request()->routeIs('admin.returns.*');

                // 👇 موديول شغل التوريدات الأساسي (موردين / عملاء / أصناف / يومية)
                $tradingGroupActive =
                    request()->routeIs('admin.suppliers.*') ||
                    request()->routeIs('admin.customers.*') ||
                    request()->routeIs('admin.items.*') ||
                    request()->routeIs('admin.daily_entries.*');

                // 👇 موديول الحسابات والبنوك (بنك / خزنة / عهدة)
                $accountsGroupActive = request()->routeIs('admin.accounts.*');

                $settingsGroupActive =
                    request()->routeIs('admin.roles.*') ||
                    request()->routeIs('admin.permissions.*') ||
                    request()->routeIs('admin.push_notifications.*');

                $reportsGroupActive =
                    request()->routeIs('admin.orders.report') ||
                    request()->routeIs('admin.investors.statement') ||
                    // تقارير إضافية ممكن تعملها لاحقًا
                    request()->routeIs('admin.daily_entries.report') ||
                    request()->routeIs('admin.customers.statement') ||
                    request()->routeIs('admin.suppliers.statement');

                $investorGroupActive = request()->routeIs('admin.investors.*');

                $financeGroupActive =
                    request()->routeIs('admin.investments.*') ||
                    request()->routeIs('admin.deals.*') ||
                    request()->routeIs('admin.transactions.*') ||
                    request()->routeIs('admin.returns.*');

                // شغل التوريدات الأساسي
                $tradingGroupActive =
                    request()->routeIs('admin.suppliers.*') ||
                    request()->routeIs('admin.customers.*') ||
                    request()->routeIs('admin.items.*') ||
                    request()->routeIs('admin.daily_entries.*');

                // الحسابات
                $accountsGroupActive = request()->routeIs('admin.accounts.*');

                // ✅ الجديد: الطلبيات (توريدات) + أرباح الطلبيات
                $ordersGroupActive =
                    request()->routeIs('admin.orders.*') || request()->routeIs('admin.order_expenses.*'); // لو عملتها resource منفصلة

                // ✅ الجديد: المخزون
                $inventoryGroupActive =
                    request()->routeIs('admin.inventory.*') || request()->routeIs('admin.stock_movements.*'); // لو عملتها routes

                $hrGroupActive = request()->routeIs('admin.employees.*') || request()->routeIs('admin.employees');

                // ✅ الجديد: التاسكات
                $tasksGroupActive = request()->routeIs('admin.tasks.*') || request()->routeIs('admin.my-tasks'); // لو عملت route منفصلة

                $settingsGroupActive =
                    request()->routeIs('admin.roles.*') ||
                    request()->routeIs('admin.permissions.*') ||
                    request()->routeIs('admin.push_notifications.*');

                // التقارير
                $reportsGroupActive =
                    request()->routeIs('admin.daily_entries.report') ||
                    request()->routeIs('admin.customers.statement') ||
                    request()->routeIs('admin.suppliers.statement') ||
                    request()->routeIs('admin.investors.statement') ||
                    request()->routeIs('admin.reports.*') || // ✅ خليه عام للتقارير الجديدة
                    request()->routeIs('admin.orders.report'); // لو عندك

                $paymentsGroupActive = request()->routeIs('admin.payments.*');
            @endphp --}}


            @php
    $tradingGroupActive =
        request()->routeIs('admin.suppliers.*') ||
        request()->routeIs('admin.customers.*') ||
        request()->routeIs('admin.items.*') ||
        request()->routeIs('admin.daily_entries.*');

    $ordersGroupActive =
        request()->routeIs('admin.orders.*') ||
        request()->routeIs('admin.order_expenses.*');

    $inventoryGroupActive =
        request()->routeIs('admin.inventory.*') ||
        request()->routeIs('admin.stock_movements.*');

    $hrGroupActive =
        request()->routeIs('admin.employees.*');

    $tasksGroupActive =
        request()->routeIs('admin.tasks.*') ||
        request()->routeIs('admin.my-tasks');

    $paymentsGroupActive =
        request()->routeIs('admin.payments.*');

    $investorGroupActive =
        request()->routeIs('admin.investors.*');

    $financeGroupActive =
        request()->routeIs('admin.investments.*') ||
        request()->routeIs('admin.deals.*') ||
        request()->routeIs('admin.transactions.*') ||
        request()->routeIs('admin.returns.*');

    $accountsGroupActive =
        request()->routeIs('admin.accounts.*');

    $settingsGroupActive =
        request()->routeIs('admin.roles.*') ||
        request()->routeIs('admin.permissions.*') ||
        request()->routeIs('admin.push_notifications.*');

    $reportsGroupActive =
        request()->routeIs('admin.reports.*') ||
        request()->routeIs('admin.daily_entries.report') ||
        request()->routeIs('admin.customers.statement') ||
        request()->routeIs('admin.suppliers.statement') ||
        request()->routeIs('admin.investors.statement') ||
        request()->routeIs('admin.orders.report');
@endphp

            {{-- شغل التوريدات (الموردين / العملاء / الأصناف / اليومية) --}}
            <li class="nav-item nav-group {{ $tradingGroupActive ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle {{ $tradingGroupActive ? 'active' : '' }}" href="#">
                    <i class="bi bi-truck"></i> شغل التوريدات
                </a>
                <ul class="nav-group-items">

                    {{-- الموردين --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.suppliers.index') ? 'active' : '' }}"
                            href="{{ route('admin.suppliers.index') }}">
                            <i class="bi bi-list-ul"></i> قائمة الموردين
                        </a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.suppliers.create') ? 'active' : '' }}"
                            href="{{ route('admin.suppliers.create') }}">
                            <i class="bi bi-plus-circle"></i> + إضافة مورد
                        </a>
                    </li> --}}

                    {{-- العملاء / الشركات --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.customers.index') ? 'active' : '' }}"
                            href="{{ route('admin.customers.index') }}">
                            <i class="bi bi-people"></i> العملاء / الشركات
                        </a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.customers.create') ? 'active' : '' }}"
                            href="{{ route('admin.customers.create') }}">
                            <i class="bi bi-plus-circle"></i> + إضافة عميل
                        </a>
                    </li> --}}

                    {{-- الأصناف --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.items.index') ? 'active' : '' }}"
                            href="{{ route('admin.items.index') }}">
                            <i class="bi bi-box-seam"></i> الأصناف
                        </a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.items.create') ? 'active' : '' }}"
                            href="{{ route('admin.items.create') }}">
                            <i class="bi bi-plus-circle"></i> + إضافة صنف
                        </a>
                    </li> --}}

                    {{-- اليومية (بيع / شراء / مصروفات) --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.daily_entries.index') ? 'active' : '' }}"
                            href="{{ route('admin.daily_entries.index') }}">
                            <i class="bi bi-receipt-cutoff"></i> اليومية (بيع / شراء)
                        </a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.daily_entries.create') ? 'active' : '' }}"
                            href="{{ route('admin.daily_entries.create') }}">
                            <i class="bi bi-plus-circle"></i> + إضافة حركة يومية
                        </a>
                    </li> --}}

                </ul>
            </li>

            {{-- ✅ الطلبيات (توريدات) --}}
            <li class="nav-item nav-group {{ $ordersGroupActive ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle {{ $ordersGroupActive ? 'active' : '' }}" href="#">
                    <i class="bi bi-clipboard-check"></i> الطلبيات
                </a>

                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.orders.index') ? 'active' : '' }}"
                            href="{{ route('admin.orders.index') }}">
                            <i class="bi bi-list-ul"></i> قائمة الطلبيات
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.orders.create') ? 'active' : '' }}"
                            href="{{ route('admin.orders.create') }}">
                            <i class="bi bi-plus-circle"></i> + إنشاء طلبية
                        </a>
                    </li>

                    {{-- أرباح الطلبيات (لو هتعمل صفحة تقرير/فلتر) --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reports.orders_profit') ? 'active' : '' }}"
                            href="{{ route('admin.reports.orders_profit') }}">
                            <i class="bi bi-currency-dollar"></i> أرباح الطلبيات
                        </a>
                    </li>
                </ul>
            </li>


            {{-- ✅ المخزون --}}
            <li class="nav-item nav-group {{ $inventoryGroupActive ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle {{ $inventoryGroupActive ? 'active' : '' }}" href="#">
                    <i class="bi bi-boxes"></i> المخزون
                </a>

                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.inventory.index') ? 'active' : '' }}"
                            href="{{ route('admin.inventory.index') }}">
                            <i class="bi bi-grid-1x2"></i> رصيد المخزون
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.inventory.movements') ? 'active' : '' }}"
                            href="{{ route('admin.inventory.movements') }}">
                            <i class="bi bi-arrow-left-right"></i> حركات المخزون
                        </a>
                    </li>

                    {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.inventory.adjustments') ? 'active' : '' }}"
                            href="{{ route('admin.inventory.adjustments') }}">
                            <i class="bi bi-sliders"></i> تسوية / جرد
                        </a>
                    </li> --}}
                </ul>
            </li>


            <li class="nav-item nav-group {{ $hrGroupActive ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle {{ $hrGroupActive ? 'active' : '' }}" href="#">
                    <i class="bi bi-people"></i> الموارد البشرية
                </a>

                <ul class="nav-group-items">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.employees.index') ? 'active' : '' }}"
                            href="{{ route('admin.employees.index') }}">
                            <i class="bi bi-list-ul"></i> قائمة الموظفين
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.employees.create') ? 'active' : '' }}"
                            href="{{ route('admin.employees.create') }}">
                            <i class="bi bi-plus-circle"></i> + إضافة موظف
                        </a>
                    </li>

                </ul>
            </li>

            {{-- ✅ تاسكات الموظفين --}}
            <li class="nav-item nav-group {{ $tasksGroupActive ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle {{ $tasksGroupActive ? 'active' : '' }}" href="#">
                    <i class="bi bi-check2-square"></i> تاسكات الموظفين
                </a>

                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.tasks.index') ? 'active' : '' }}"
                            href="{{ route('admin.tasks.index') }}">
                            <i class="bi bi-list-ul"></i> كل التاسكات
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.tasks.create') ? 'active' : '' }}"
                            href="{{ route('admin.tasks.create') }}">
                            <i class="bi bi-plus-circle"></i> + إضافة تاسك
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.my-tasks') ? 'active' : '' }}"
                            href="{{ route('admin.my-tasks') }}">
                            <i class="bi bi-person-check"></i> تاسكاتي
                        </a>
                    </li>
                </ul>
            </li>


            {{-- ✅ المدفوعات --}}
            {{-- <li class="nav-item nav-group {{ $paymentsGroupActive ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle {{ $paymentsGroupActive ? 'active' : '' }}" href="#">
                    <i class="bi bi-credit-card"></i> المدفوعات
                </a>
                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.payments.index') ? 'active' : '' }}"
                            href="{{ route('admin.payments.index') }}">
                            <i class="bi bi-list-ul"></i> قائمة المدفوعات
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.payments.create') ? 'active' : '' }}"
                            href="{{ route('admin.payments.create') }}">
                            <i class="bi bi-plus-circle"></i> + إضافة دفعة
                        </a>
                    </li>
                </ul>
            </li> --}}


            {{-- إدارة المستثمرين --}}
            <li class="nav-item nav-group {{ $investorGroupActive ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle {{ $investorGroupActive ? 'active' : '' }}" href="#">
                    <i class="bi bi-person-lines-fill"></i> إدارة المستثمرين
                </a>
                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.investors.index') ? 'active' : '' }}"
                            href="{{ route('admin.investors.index') }}">
                            <i class="bi bi-list-ul"></i> قائمة المستثمرين
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.investors.create') ? 'active' : '' }}"
                            href="{{ route('admin.investors.create') }}">
                            <i class="bi bi-plus-circle"></i> + إضافة مستثمر
                        </a>
                    </li>
                </ul>
            </li>

            {{-- العمليات المالية (استثمارات / صفقات / استردادات) --}}
            <li class="nav-item nav-group {{ $financeGroupActive ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle {{ $financeGroupActive ? 'active' : '' }}" href="#">
                    <i class="bi bi-cash-coin"></i> العمليات المالية
                </a>
                <ul class="nav-group-items">
                    {{-- الاستثمارات --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.investments.index') ? 'active' : '' }}"
                            href="{{ route('admin.investments.index') }}">
                            <i class="bi bi-list-ul"></i> الاستثمارات
                        </a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.investments.create') ? 'active' : '' }}"
                            href="{{ route('admin.investments.create') }}">
                            <i class="bi bi-plus-circle"></i> + إضافة استثمار
                        </a>
                    </li> --}}

                    {{-- الصفقات / المشاريع --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.deals.index') ? 'active' : '' }}"
                            href="{{ route('admin.deals.index') }}">
                            <i class="bi bi-building"></i> الصفقات / المشاريع
                        </a>
                    </li>

                    {{-- الحركات المالية (استثمارية) --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.transactions.index') ? 'active' : '' }}"
                            href="{{ route('admin.transactions.index') }}">
                            <i class="bi bi-arrow-left-right"></i> الحركات المالية
                        </a>
                    </li>

                    {{-- الاستردادات --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.returns.index') ? 'active' : '' }}"
                            href="{{ route('admin.returns.index') }}">
                            <i class="bi bi-arrow-repeat"></i> الاستردادات
                        </a>
                    </li>
                </ul>
            </li>

            {{-- الحسابات والبنوك --}}
            <li class="nav-item nav-group {{ $accountsGroupActive ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle {{ $accountsGroupActive ? 'active' : '' }}" href="#">
                    <i class="bi bi-bank"></i> الحسابات والبنوك
                </a>
                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.accounts.index') ? 'active' : '' }}"
                            href="{{ route('admin.accounts.index') }}">
                            <i class="bi bi-list-ul"></i> قائمة الحسابات
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.accounts.create') ? 'active' : '' }}"
                            href="{{ route('admin.accounts.create') }}">
                            <i class="bi bi-plus-circle"></i> + إضافة حساب
                        </a>
                    </li>
                </ul>
            </li>

            {{-- الإعدادات --}}
            <li class="nav-item nav-group {{ $settingsGroupActive ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle {{ $settingsGroupActive ? 'active' : '' }}" href="#">
                    <i class="bi bi-gear"></i> الإعدادات
                </a>

                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"
                            href="{{ route('admin.roles.index') }}">
                            <i class="bi bi-shield-lock"></i> الأدوار
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}"
                            href="{{ route('admin.permissions.index') }}">
                            <i class="bi bi-key"></i> الصلاحيات
                        </a>
                    </li>
                </ul>
            </li>

            {{-- التقارير --}}
            <li class="nav-item nav-group {{ $reportsGroupActive ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle {{ $reportsGroupActive ? 'active' : '' }}" href="#">
                    <i class="bi bi-graph-up"></i> التقارير
                </a>

                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reports.analysis') ? 'active' : '' }}"
                            href="{{ route('admin.reports.analysis') }}">
                            <i class="bi bi-bar-chart"></i> تحليل المبيعات والأرباح
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reports.aging') ? 'active' : '' }}"
                            href="{{ route('admin.reports.aging') }}">
                            <i class="bi bi-calendar2-week"></i> الآجل والمتأخرات
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reports.overhead') ? 'active' : '' }}"
                            href="{{ route('admin.reports.overhead') }}">
                            <i class="bi bi-receipt"></i> تحميل المصروفات العامة
                        </a>
                    </li>

                    {{-- ✅ تقارير المدفوعات --}}
                    {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reports.payments') ? 'active' : '' }}"
                            href="{{ route('admin.reports.payments') }}">
                            <i class="bi bi-file-earmark-earphones"></i> تقرير المدفوعات
                        </a>
                    </li> --}}
                </ul>
            </li>

        </ul>





        <div class="sidebar-footer border-top d-none d-md-flex">
            <button class="sidebar-toggler" type="button" data-coreui-toggle="unfoldable"
                aria-label="تبديل التصغير"></button>
        </div>
    </div>

    <div class="wrapper d-flex flex-column min-vh-100">
        <header class="header header-sticky p-0 mb-4">
            <div class="container-fluid border-bottom px-4">
                <button class="header-toggler" type="button"
                    onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"
                    style="margin-inline-start: -14px;">
                    <svg class="icon icon-lg">
                        <use xlink:href="{{ asset('/public/admin/vendors/@coreui/icons/svg/free.svg') }}#cil-menu">
                        </use>
                    </svg>
                </button>

                <ul class="header-nav">
                    <li class="nav-item py-1">
                        <div class="vr h-100 mx-2 text-body text-opacity-75"></div>
                    </li>

                    <li class="nav-item dropdown">
                        <button class="btn btn-link nav-link py-2 px-2 d-flex align-items-center" type="button"
                            aria-expanded="false" data-coreui-toggle="dropdown" title="السِمة">
                            <svg class="icon icon-lg theme-icon-active">
                                <use
                                    xlink:href="{{ asset('/public/admin/vendors/@coreui/icons/svg/free.svg') }}#cil-contrast">
                                </use>
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="--cui-dropdown-min-width: 8rem;">
                            <li>
                                <button class="dropdown-item d-flex align-items-center" type="button"
                                    data-coreui-theme-value="light">
                                    <svg class="icon icon-lg me-3">
                                        <use
                                            xlink:href="{{ asset('/public/admin/vendors/@coreui/icons/svg/free.svg') }}#cil-sun">
                                        </use>
                                    </svg>فاتح
                                </button>
                            </li>
                            <li>
                                <button class="dropdown-item d-flex align-items-center" type="button"
                                    data-coreui-theme-value="dark">
                                    <svg class="icon icon-lg me-3">
                                        <use
                                            xlink:href="{{ asset('/public/admin/vendors/@coreui/icons/svg/free.svg') }}#cil-moon">
                                        </use>
                                    </svg>داكن
                                </button>
                            </li>
                            <li>
                                <button class="dropdown-item d-flex align-items-center active" type="button"
                                    data-coreui-theme-value="auto">
                                    <svg class="icon icon-lg me-3">
                                        <use
                                            xlink:href="{{ asset('/public/admin/vendors/@coreui/icons/svg/free.svg') }}#cil-contrast">
                                        </use>
                                    </svg>تلقائي
                                </button>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item py-1">
                        <div class="vr h-100 mx-2 text-body text-opacity-75"></div>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link py-0 pe-0" data-coreui-toggle="dropdown" href="#" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            <div class="avatar avatar-md">
                                <img class="avatar-img"
                                    src="{{ asset('/public/admin/assets/img/avatars/Female-Avatar.png') }}"
                                    alt="المستخدم">
                            </div>
                        </a>
                        {{-- يمكنك إضافة قائمة حساب المستخدم هنا --}}
                    </li>
                </ul>
            </div>

            <div class="container-fluid px-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb my-0">
                        <li class="breadcrumb-item"><a href="#">الرئيسية</a></li>
                        <li class="breadcrumb-item active"><span>لوحة التحكم</span></li>
                    </ol>
                </nav>
            </div>
        </header>

        <div class="body flex-grow-1">
            <div class="container-lg px-4">
                @yield('content')
            </div>
        </div>

        <footer class="footer px-4">
            {{-- <div>© 2025 سونيك</div> --}}
        </footer>
    </div>

    <!-- CoreUI and necessary plugins-->
    <script src={{ asset('/public/admin/vendors/@coreui/coreui/js/coreui.bundle.min.js') }}></script>
    <script src={{ asset('/public/admin/vendors/simplebar/js/simplebar.min.js') }}></script>

    <script>
        const header = document.querySelector('header.header');
        document.addEventListener('scroll', () => {
            if (header) {
                header.classList.toggle('shadow-sm', document.documentElement.scrollTop > 0);
            }
        });
    </script>

    <!-- Plugins and scripts required by this view-->
    <script src={{ asset('/public/admin/vendors/chart.js/js/chart.umd.js') }}></script>
    <script src={{ asset('/public/admin/vendors/@coreui/chartjs/js/coreui-chartjs.js') }}></script>
    <script src={{ asset('/public/admin/vendors/@coreui/utils/js/index.js') }}></script>
    <script src={{ asset('/public/admin/js/main.js') }}></script>

    <!-- jQuery + DataTables -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


    <!-- DataTables Buttons + تكامل Bootstrap 5 -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>

    <!-- التصدير إلى Excel/PDF والطباعة -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    @yield('scripts')
    @stack('scripts')
</body>

</html>
