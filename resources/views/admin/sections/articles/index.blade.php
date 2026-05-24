@extends('admin.layout.admin_app')
@section('title','إدارة المقالات')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">المقالات</h4>
  <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">+ مقال جديد</a>
  <a href="{{ route('admin.article-categories.index') }}" class="btn btn-primary">الأقسام</a>
</div>

@if(session('ok'))
  <div class="alert alert-success">{{ session('ok') }}</div>
@endif

<form method="get" class="row g-2 mb-3">
  <div class="col-12 col-md-6">
    <input name="q" class="form-control" value="{{ $q }}" placeholder="ابحث بالعنوان/الوصف…">
  </div>
  <div class="col-6 col-md-3">
    <select name="status" class="form-select">
      <option value="">كل الحالات</option>
      <option value="draft" {{ $status==='draft'?'selected':'' }}>مسودة</option>
      <option value="published" {{ $status==='published'?'selected':'' }}>منشور</option>
    </select>
  </div>
  <div class="col-6 col-md-3">
    <button class="btn btn-outline-secondary w-100">تصفية</button>
  </div>
</form>

<div class="table-responsive">
  <table class="table align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>الغلاف</th>
        <th>العنوان</th>
        <th>الحالة</th>
        <th>مميّز</th>
        <th>تاريخ النشر</th>
        <th class="text-end">إجراءات</th>
      </tr>
    </thead>
    <tbody>
      @forelse($rows as $r)
        <tr>
          <td>{{ $r->id }}</td>
          <td style="width:90px">
            @php
              $img = $r->cover_image ?: null;
              if(!$img && $r->device?->image_url) $img = $r->device->image_url;
              if(!$img && $r->device?->thumb)     $img = asset(str_replace('\\','/',$r->device->thumb));
              if(!$img) $img = asset('public/frontend/assets/img/qarenly/placeholder-phone.png');
            @endphp
            <img src="{{ $img }}" class="rounded" style="width:80px;height:50px;object-fit:cover">
          </td>
          <td>
            <div class="fw-semibold">{{ $r->title }}</div>
            <div class="text-muted small">{{ $r->subtitle }}</div>
          </td>
          <td>
            <span class="badge {{ strtolower($r->status)==='published'?'text-bg-success':'text-bg-secondary' }}">
              {{ $r->status ?? '—' }}
            </span>
          </td>
          <td>{!! $r->is_featured ? '<span class="badge text-bg-warning">Featured</span>' : '<span class="text-muted">—</span>' !!}</td>
          <td class="text-nowrap">{{ optional($r->published_at)->format('Y-m-d H:i') ?: '—' }}</td>
          <td class="text-end">
            <a href="{{ route('admin.articles.edit',$r->id) }}" class="btn btn-sm btn-outline-primary">تعديل</a>
            <form action="{{ route('admin.articles.destroy',$r->id) }}" method="post" class="d-inline"
                  onsubmit="return confirm('حذف المقال؟ لا يمكن التراجع.');">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">حذف</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="text-center text-muted">لا توجد مقالات</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{ $rows->links() }}
@endsection
