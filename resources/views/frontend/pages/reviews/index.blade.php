@extends('frontend.layout.site')
@section('title','المراجعات — قارنلي')

@section('content')
  <h1 class="h4 mb-3">المراجعات</h1>

  @if($reviews->count() === 0)
    <div class="alert alert-light">لا توجد مراجعات منشورة بعد.</div>
  @else
    <div class="row g-3">
      @foreach($reviews as $r)
        <div class="col-12 col-sm-6 col-lg-4">
          <a href="{{ url('/reviews/'.$r->slug) }}" class="text-decoration-none text-dark">
            <div class="card h-100">
              <img src="{{ $r->cover_image ?: asset('public/frontend/assets/img/qarenly/placeholder-phone.png') }}"
                   class="card-img-top"
                   style="height:170px;object-fit:cover" alt="">

              <div class="card-body">
                <div class="fw-semibold mb-1">{{ $r->title }}</div>
                <div class="text-muted small mb-2">
                  {{ $r->subtitle ?: ($r->device_name ?? '') }}
                </div>

                @if(!is_null($r->rating))
                  <span class="badge text-bg-light">
                    تقييم {{ number_format((float)$r->rating,1) }}/10
                  </span>
                @endif
              </div>
            </div>
          </a>
        </div>
      @endforeach
    </div>

    <div class="mt-3">
      {{ $reviews->links() }}
    </div>
  @endif
@endsection
