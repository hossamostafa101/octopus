@extends('frontend.layout.site')
@section('title','الأخبار — قارنلي')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <h4 class="mb-0">الأخبار</h4>
  <form method="get" class="d-flex gap-2" style="max-width:420px">
    <input class="form-control form-control-sm" name="q" value="{{ $q ?? '' }}" placeholder="ابحث في الأخبار…">
    <button class="btn btn-info btn-sm text-white">بحث</button>
  </form>
</div>

@if($news->isEmpty())
  <div class="alert alert-light border">لا توجد أخبار حالياً.</div>
@else
  <div class="row g-3">
    @foreach($news as $n)
      @php
        $img = method_exists($n,'cover_url')
          ? $n->cover_url
          : ($n->cover_image
              ? (str_starts_with($n->cover_image,'http') ? $n->cover_image : asset(str_replace('\\','/',$n->cover_image)))
              : asset('public/frontend/assets/img/qarenly/news-placeholder.jpg'));
      @endphp
      <div class="col-12 col-md-6 col-lg-4">
        <a href="{{ route('news.show',$n->slug) }}" class="text-decoration-none text-dark">
          <div class="card h-100">
            <div class="ratio ratio-16x9">
              <img src="{{ $img }}" class="object-fit-cover rounded-top" alt="{{ $n->title }}">
            </div>
            <div class="card-body">
              <div class="small text-muted mb-1">
                {{ optional($n->published_at)->format('Y-m-d') }}
                @if($n->device) • {{ $n->device->name }} @endif
              </div>
              <h6 class="mb-1">{{ $n->title }}</h6>
              @if($n->excerpt)
                <p class="small text-muted mb-0">{{ Str::limit($n->excerpt, 110) }}</p>
              @endif
            </div>
          </div>
        </a>
      </div>
    @endforeach
  </div>

  <div class="mt-3">
    {{ $news->links() }}
  </div>
@endif
@endsection
