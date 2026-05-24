{{-- resources/views/frontend/pages/reviews/show.blade.php --}}
@extends('frontend.layout.site')
@section('title', ($review->title ?? 'مراجعة').' — قارنلي')

@push('head')
<meta name="description" content="{{ $review->subtitle ?? str($review->excerpt)->limit(150) }}">
<link rel="canonical" href="{{ url('/reviews/'.$review->slug) }}">
<meta property="og:type" content="article">
<meta property="og:title" content="{{ $review->title }}">
<meta property="og:description" content="{{ $review->subtitle ?? str($review->excerpt)->limit(150) }}">
<meta property="og:image" content="{{ $review->cover_url }}">

<style>
  /* تكبير الخط ومسافات مريحة */
  .rv-content{ font-size:1.05rem; line-height:1.9 }
  .rv-content h2, .rv-content h3{ margin:1.25rem 0 .75rem; font-weight:700 }
  .rv-content p{ margin:.75rem 0 }
  .rv-content figure{ margin:0 0 1rem }
  .rv-content img{ max-width:100%; border-radius:.75rem; border:1px solid #e9ecef }
  .rv-content .yt{ position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:.75rem; border:1px solid #e9ecef }
  .rv-content .yt iframe{ position:absolute; inset:0; width:100%; height:100% }
  .rv-content table{ width:100%; border-collapse:collapse; border:1px solid #e9ecef; border-radius:.5rem; overflow:hidden }
  .rv-content th, .rv-content td{ padding:.55rem .7rem; border-bottom:1px solid #f1f3f5 }
  .rv-content th{ background:#f8f9fa; font-weight:600 }
  .rv-meta{ color:#6c757d; font-size:.92rem }
  .rv-pill{border:1px solid #dee2e6; background:#f8f9fa; border-radius:.5rem; padding:.2rem .45rem}
  .rv-rating{ font-weight:800 }

    .rv-table th,
  .rv-table td{
    padding:.55rem .7rem;
    vertical-align:middle;
  }
  .rv-table tbody tr:nth-child(odd){
    background:#fcfcfd;
  }
</style>
@endpush

@section('content')
<nav class="mb-3">
  <ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('reviews.index') }}">المراجعات</a></li>
    <li class="breadcrumb-item active">{{ $review->title }}</li>
  </ol>
</nav>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card mb-3">
      <img src="{{ $review->cover_url }}" alt="" style="width:100%;height:360px;object-fit:cover;border-top-left-radius:.5rem;border-top-right-radius:.5rem">
    </div>

    <h1 class="h3 mb-1">{{ $review->title }}</h1>
    @if($review->subtitle) <p class="text-muted">{{ $review->subtitle }}</p> @endif

    <div class="d-flex align-items-center gap-2 rv-meta mb-3">
      @if($review->device) <span class="rv-pill">{{ $review->device->name }}</span> @endif
      @if(!is_null($review->rating)) <span class="rv-pill rv-rating">تقييم {{ number_format($review->rating,1) }}/10</span> @endif
      <span>• {{ optional($review->published_at)->format('Y-m-d') }}</span>
      @if($review->source_url)
        <a class="rv-pill text-decoration-none" href="{{ $review->source_url }}" target="_blank" rel="noopener">المصدر</a>
      @endif
      @if($review->device_id)
        <a class="btn btn-sm btn-info text-white ms-auto" href="{{ url('/compare?d[]='.$review->device_id) }}">قارن هذا الجهاز</a>
      @endif
    </div>

    {{-- ====== المحتوى ====== --}}
    <div class="card mb-3">
      <div class="card-body rv-content">

        @if(($review->sections->count() ?? 0) > 0)
          @foreach($review->sections as $sec)
            @php $type = $sec->type; @endphp

            {{-- عنوان قسم --}}
            @if($type === 'heading')
              @if($sec->title) <h2>{{ $sec->title }}</h2> @endif
            @endif

            {{-- نص --}}
            @if($type === 'text')
              @if($sec->title) <h3>{{ $sec->title }}</h3> @endif
              @if($sec->content)
                <p>{!! nl2br(e($sec->content)) !!}</p>
              @endif
            @endif

            {{-- صورة --}}
            @if($type === 'image')
              @if($sec->title) <h3>{{ $sec->title }}</h3> @endif
              @if($sec->image_url)
                <figure>
                  <img src="{{ $sec->image_url }}" alt="{{ $sec->title }}">
                </figure>
              @endif
            @endif

            {{-- فيديو يوتيوب --}}
            @if($type === 'video' && $sec->youtube_id)
              @if($sec->title) <h3>{{ $sec->title }}</h3> @endif
              <div class="yt mb-3">
                <iframe src="https://www.youtube.com/embed/{{ $sec->youtube_id }}" frameborder="0" allowfullscreen loading="lazy"></iframe>
              </div>
            @endif

            {{-- جدول من JSON --}}
            {{-- جدول من JSON / i18n --}}
@if($type === 'table')
  @php $table = $sec->getTableForLocale(); @endphp
  @if(is_array($table))
    @if($sec->title) <h3>{{ $sec->title }}</h3> @endif
    @php
      $cols = $table['columns'] ?? [];
      $rows = $table['rows'] ?? [];
    @endphp
    @if(count($cols))
      <div class="table-responsive mb-3">
        <table class="table table-bordered mb-0 align-middle rv-table">
          <thead class="table-light">
            <tr>
              @foreach($cols as $c)
                <th class="fw-semibold small text-nowrap">{{ $c }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach($rows as $r)
              <tr>
                @foreach($r as $cell)
                  <td class="small">{{ $cell }}</td>
                @endforeach
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  @endif
@endif


          @endforeach

        @else
          {{-- fallback: body القديم لو ما في أقسام --}}
          {!! $review->body !!}
        @endif

      </div>
    </div>

    {{-- معرض الصور القديم (إن وُجد) --}}
    @if(($review->images->count() ?? 0) > 0)
      <div class="card mb-3">
        <div class="card-body">
          <h6 class="mb-2">صور من المراجعة</h6>
          <div class="row g-2">
            @foreach($review->images->sortBy('sort') as $img)
              @php
                $src = str_starts_with($img->url,'http') ? $img->url : asset(str_replace('\\','/',$img->url));
              @endphp
              <div class="col-6 col-md-4 col-lg-3">
                <img src="{{ $src }}" alt="{{ $img->caption }}" class="img-fluid rounded border">
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif
  </div>

  <div class="col-lg-4">
    {{-- المميزات/العيوب --}}
    @if($review->pros || $review->cons)
      <div class="card mb-3">
        <div class="card-body">
          @if($review->pros)
            <h6 class="mb-2">المميزات</h6>
            <ul class="list-unstyled mb-3">
              @foreach((array)$review->pros as $p)
                <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-1"></i>{{ $p }}</li>
              @endforeach
            </ul>
          @endif
          @if($review->cons)
            <h6 class="mb-2">العيوب</h6>
            <ul class="list-unstyled mb-0">
              @foreach((array)$review->cons as $c)
                <li class="mb-1"><i class="bi bi-x-circle-fill text-danger me-1"></i>{{ $c }}</li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    @endif

    {{-- كرت الجهاز --}}
    @if($review->device)
      <div class="card mb-3">
        <div class="card-body d-flex align-items-center gap-2">
          <img src="{{ $review->device->image_url ?: asset('public/frontend/assets/img/qarenly/placeholder-phone.png') }}"
               class="rounded" style="width:64px;height:64px;object-fit:cover" alt="">
          <div class="flex-grow-1">
            <div class="fw-semibold">{{ $review->device->name }}</div>
            <div class="text-muted small">{{ $review->device->brand?->name }}</div>
          </div>
          <a href="{{ url('/devices/'.$review->device->id) }}" class="btn btn-sm btn-outline-secondary">صفحة الجهاز</a>
        </div>
      </div>
    @endif
  </div>
</div>
@endsection
