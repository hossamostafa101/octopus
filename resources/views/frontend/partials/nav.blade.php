{{-- resources/views/partials/nav.blade.php --}}
<header id="header" class="header d-flex align-items-center fixed-top">
  <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

    <a href="{{ url('/') }}" class="logo d-flex align-items-center me-auto me-xl-0">
      <img src="{{ asset('public/frontend/assets/img/ss/sss_logo.png') }}" alt="Logo">
      {{-- <h1 class="sitename">Tour</h1> --}}
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">الرئيسية</a></li>
        <li><a href="{{ url('/about') }}"class="{{ request()->is('/about') ? 'active' : '' }}">من نحن</a></li>
        <li><a href="{{ url('/umrah_programs') }}"class="{{ request()->is('/umrah_programs') ? 'active' : '' }}">برامج العمرة</a></li>
        <li><a href="{{ url('/hajj') }}"class="{{ request()->is('/hajj') ? 'active' : '' }}">رحلات الحج</a></li>
        {{-- <li><a href="{{ url('/hotels') }}"class="{{ request()->is('/hotels') ? 'active' : '' }}">الفنادق</a></li> --}}
        {{-- <li><a href="{{ url('/offers') }}"class="{{ request()->is('/offers') ? 'active' : '' }}">العروض الخاصة</a></li> --}}
        {{-- <li><a href="{{ url('/gallery') }}"class="{{ request()->is('/gallery') ? 'active' : '' }}">معرض الصور</a></li> --}}
        {{-- <li><a href="{{ url('/blog') }}"class="{{ request()->is('/blog') ? 'active' : '' }}">مقالات ونصائح</a></li> --}}
        <li class="dropdown">
          <a href="#"><span>المزيد</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            {{-- <li><a href="{{ url('/booking') }}">الحجز</a></li> --}}
            <li><a href="{{ url('/faq') }}">الأسئلة الشائعة</a></li>
            <li><a href="{{ url('/terms') }}">الشروط والأحكام</a></li>
            <li><a href="{{ url('/privacy') }}">سياسة الخصوصية</a></li>
            <li><a href="{{ url('/contact') }}">تواصل معنا</a></li>
          </ul>
        </li>
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

    <a class="btn-getstarted" href="{{ url('/destinations') }}">إبدء</a>
  </div>
</header>
