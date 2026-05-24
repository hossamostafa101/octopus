@extends('frontend.layout.site')
@section('title', $item->title.' — الأخبار')

@section('content')
<article class="card">
  @php
    $img = method_exists($item,'cover_url')
      ? $item->cover_url
      : ($item->cover_image
          ? (str_starts_with($item->cover_image,'http') ? $item->cover_image : asset(str_replace('\\','/',$item->cover_image)))
          : asset('public/frontend/assets/img/qarenly/news-placeholder.jpg'));
  @endphp

  <div class="ratio ratio-21x9">
    <img src="{{ $img }}" class="object-fit-cover rounded-top" alt="{{ $item->title }}">
  </div>

  <div class="card-body">
    <div class="d-flex flex-wrap gap-2 small text-muted mb-2">
      <span>{{ optional($item->published_at)->format('Y-m-d H:i') }}</span>
      @if($item->device) <span>• {{ $item->device->name }}</span>@endif
      @if($item->user)   <span>• بواسطة {{ $item->user->name }}</span>@endif
    </div>

    <h1 class="h4 mb-2">{{ $item->title }}</h1>
    @if($item->subtitle)<p class="text-muted">{{ $item->subtitle }}</p>@endif

    {{-- المحتوى (أدخلناه من لوحة التحكم) --}}
    <div class="mt-3">
      {!! $item->body !!}
    </div>

    {{-- جاليري صور إن وُجد --}}
    @if($item->images && $item->images->count())
      <hr>
      <div class="row g-2">
        @foreach($item->images as $im)
          <div class="col-6 col-md-3">
            <div class="ratio ratio-4x3">
              <img src="{{ str_starts_with($im->url,'http') ? $im->url : asset(str_replace('\\','/',$im->url)) }}"
                   class="object-fit-cover rounded" alt="{{ $im->caption }}">
            </div>
          </div>
        @endforeach
      </div>
    @endif

    {{-- روابط التالي/السابق --}}
    <div class="d-flex justify-content-between mt-4">
      <div>
        @if($prev)
          <a class="btn btn-outline-secondary btn-sm" href="{{ route('news.show',$prev->slug) }}">
            <i class="bi bi-arrow-right-short"></i> السابق
          </a>
        @endif
      </div>
      <div>
        @if($next)
          <a class="btn btn-outline-secondary btn-sm" href="{{ route('news.show',$next->slug) }}">
            التالي <i class="bi bi-arrow-left-short"></i>
          </a>
        @endif
      </div>
    </div>
  </div>
</article>

{{-- ذات صلة --}}
@if($related->count())
  <div class="mt-4">
    <h6 class="mb-2">ذات صلة</h6>
    <div class="row g-3">
      @foreach($related as $n)
        @php
          $rimg = $n->cover_image
            ? (str_starts_with($n->cover_image,'http') ? $n->cover_image : asset(str_replace('\\','/',$n->cover_image)))
            : asset('public/frontend/assets/img/qarenly/news-placeholder.jpg');
        @endphp
        <div class="col-12 col-md-6 col-lg-4">
          <a href="{{ route('news.show',$n->slug) }}" class="text-decoration-none text-dark">
            <div class="card h-100">
              <div class="ratio ratio-16x9">
                <img src="{{ $rimg }}" class="object-fit-cover rounded-top" alt="{{ $n->title }}">
              </div>
              <div class="card-body">
                <div class="small text-muted mb-1">{{ optional($n->published_at)->format('Y-m-d') }}</div>
                <div class="fw-semibold small">{{ Str::limit($n->title, 80) }}</div>
              </div>
            </div>
          </a>
        </div>
      @endforeach
    </div>
  </div>
@endif
@endsection
