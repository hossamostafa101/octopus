@extends('admin.layout.admin_app')

@section('content')
<h4 class="mb-3">{{ $cat->exists ? 'تعديل تصنيف' : 'تصنيف جديد' }}</h4>

<form method="post" action="{{ $cat->exists ? route('admin.article-categories.update',$cat) : route('admin.article-categories.store') }}">
  @csrf
  @if($cat->exists) @method('PUT') @endif

  <div class="mb-3">
    <label class="form-label">الاسم</label>
    <input name="name" value="{{ old('name',$cat->name) }}" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Slug (اختياري)</label>
    <input name="slug" value="{{ old('slug',$cat->slug) }}" class="form-control">
    <div class="form-text">يُولد تلقائيًا من الاسم إذا تُرك فارغًا.</div>
  </div>

  <div class="mb-3">
    <label class="form-label">الوصف (اختياري)</label>
    <input name="description" value="{{ old('description',$cat->description) }}" class="form-control">
  </div>

  <div class="row g-2 mb-3">
    <div class="col-auto">
      <div class="form-check mt-2">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="cActive"
               {{ old('is_active',$cat->is_active ?? 1) ? 'checked' : '' }}>
        <label for="cActive" class="form-check-label">نشط</label>
      </div>
    </div>
    <div class="col">
      <label class="form-label">الترتيب</label>
      <input type="number" name="sort" value="{{ old('sort',$cat->sort) }}" class="form-control">
    </div>
  </div>

  <button class="btn btn-primary">حفظ</button>
  <a href="{{ route('admin.article-categories.index') }}" class="btn btn-light">رجوع</a>
</form>
@endsection
