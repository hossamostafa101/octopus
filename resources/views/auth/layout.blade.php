@extends('frontend.layout.site') 
@section('title', 'تسجيل الدخول')

@push('styles')
<style>
  .auth-wrap{min-height:calc(100vh - 140px)} /* حسب ارتفاع هيدر/فوتر */
  .auth-card{max-width: 460px; margin-inline:auto}
  .brand-badge{font-weight:700; letter-spacing:.5px}
</style>
@endpush

@section('content')
<div class="container py-4 auth-wrap d-flex align-items-center">
  <div class="auth-card w-100">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        {{-- الهيدر: لوجو/اسم الموقع --}}
        <div class="d-flex align-items-center justify-content-between mb-3">
          <a href="{{ url('/') }}" class="text-decoration-none">
            <span class="brand-badge h5 mb-0 text-info">سونيك</span>
          </a>
          <small class="text-muted">مرحبًا بك 👋</small>
        </div>

        {{-- هنا يتصبّب المحتوى الفرعي --}}
        @yield('auth-body')
      </div>
    </div>

    {{-- فوتر صغير اختياري --}}
    <div class="text-center mt-3 small text-muted">
      لديك مشكلة؟ <a href="{{ url('/contact') }}" class="text-decoration-none">اتصل بنا</a>
    </div>
  </div>
</div>
@endsection
