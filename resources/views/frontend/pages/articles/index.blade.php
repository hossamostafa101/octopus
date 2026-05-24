@extends('frontend.layout.site')
@section('title','المقالات')
@section('content')
<div class="container my-3">
  <form class="mb-3">
    <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="ابحث في المقالات…">
  </form>

  <div class="row g-3">
    @forelse($articles as $a)
      <div class="col-12 col-md-6 col-lg-4">
        <a href="{{ route('articles.show',$a->slug) }}" class="text-decoration-none text-dark">
          <div class="border rounded p-3 h-100">
            <img src="{{ $a->cover_url }}" class="rounded mb-2 w-100" style="height:160px;object-fit:cover" alt="">
            <div class="fw-semibold">{{ $a->title }}</div>
            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($a->excerpt, 120) }}</div>
          </div>
        </a>
      </div>
    @empty
      <div class="col-12 text-muted">لا توجد نتائج.</div>
    @endforelse
  </div>

  <div class="mt-3">{{ $articles->links() }}</div>
</div>
@endsection
