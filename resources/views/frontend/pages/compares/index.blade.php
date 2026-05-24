@extends('frontend.layout.site')
@section('title','المزيد من المقارنات — قارنلي')

@section('content')
@php $ph = asset('public/frontend/assets/img/qarenly/placeholder-phone.png'); @endphp

<div class="section-card mb-3">
  <div class="section-head info">
    <div class="head-left">
      <div class="icon-pill"><i class="bi bi-sliders2-vertical"></i></div>
      <h5 class="section-title">المزيد من المقارنات</h5>
    </div>
    <div class="head-actions">
      <div class="btn-group btn-group-sm" role="group" aria-label="timeframe">
        <a class="btn btn-outline-info {{ $timeframe==='week'?'active':'' }}" href="{{ route('compares.index',['t'=>'week']) }}">الأسبوع</a>
        <a class="btn btn-outline-info {{ $timeframe==='month'?'active':'' }}" href="{{ route('compares.index',['t'=>'month']) }}">30 يوم</a>
        <a class="btn btn-outline-secondary" href="{{ url('/compare') }}">اذهب لصفحة المقارنة</a>
      </div>
    </div>
  </div>

  <div class="section-body">
    @if($pairs->isEmpty())
      <div class="text-muted small">لا توجد بيانات لعرضها الآن.</div>
    @else
      <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-lg-3">
        @foreach($pairs as $pair)
          <div class="col">
            <a href="{{ $pair['url'] }}" class="text-decoration-none text-dark">
              <div class="compare-tile gradient h-100">
                <div class="vs-stage mb-2">
                  <span class="vs-line"></span>
                  <img src="{{ $pair['a_img'] ?? $ph }}" alt="{{ $pair['a'] }}" class="rounded phone-img" loading="lazy">
                  <div class="vs-badge">VS</div>
                  <img src="{{ $pair['b_img'] ?? $ph }}" alt="{{ $pair['b'] }}" class="rounded phone-img" loading="lazy">
                </div>
                <div class="d-flex align-items-center justify-content-between flex-nowrap fw-semibold small" style="min-width:0">
                  <span class="grad-text text-truncate me-2" style="min-width:0">{{ $pair['a'] }}</span>
                  <span class="grad-text text-truncate ms-2" style="min-width:0">{{ $pair['b'] }}</span>
                </div>
              </div>
            </a>
          </div>
        @endforeach
      </div>

      {{-- ترقيم --}}
      @if($lastPage > 1)
        <nav class="mt-3">
          <ul class="pagination pagination-sm justify-content-center">
            @for($i=1;$i<=$lastPage;$i++)
              <li class="page-item {{ $i==$page ? 'active' : '' }}">
                <a class="page-link" href="{{ route('compares.index', ['t'=>$timeframe, 'page'=>$i]) }}">{{ $i }}</a>
              </li>
            @endfor
          </ul>
        </nav>
      @endif
    @endif
  </div>
</div>
@endsection
