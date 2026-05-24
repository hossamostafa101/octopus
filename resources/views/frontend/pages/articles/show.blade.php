@extends('frontend.layout.site')
@section('title', $article->title)
@section('content')
<div class="container my-3">
  <h1 class="h4">{{ $article->title }}</h1>
  <div class="text-muted small mb-2">{{ optional($article->published_at)->format('Y-m-d') }}</div>

  <img src="{{ $article->cover_url }}" class="rounded mb-3 w-100" style="max-height:360px;object-fit:cover" alt="">

  @if($article->subtitle)
    <p class="lead">{{ $article->subtitle }}</p>
  @endif

  <article class="content">{!! $article->body !!}</article>

  @if($related->isNotEmpty())
    <hr class="my-4">
    <h5 class="mb-2">مقالات ذات صلة</h5>
    <div class="row g-3">
      @foreach($related as $r)
        <div class="col-12 col-md-4">
          <a href="{{ route('articles.show',$r->slug) }}" class="text-decoration-none text-dark">
            <div class="border rounded p-2 h-100">
              <img src="{{ $r->cover_url }}" class="rounded mb-2 w-100" style="height:120px;object-fit:cover" alt="">
              <div class="small fw-semibold">{{ $r->title }}</div>
            </div>
          </a>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
