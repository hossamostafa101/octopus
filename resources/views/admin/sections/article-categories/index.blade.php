@extends('admin.layout.admin_app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">تصنيفات المقالات</h4>
  <a href="{{ route('admin.article-categories.create') }}" class="btn btn-primary btn-sm">إضافة تصنيف</a>
</div>

<form class="mb-3" method="get">
  <div class="input-group">
    <input name="q" class="form-control" value="{{ $q }}" placeholder="ابحث بالاسم أو الـ slug">
    <button class="btn btn-outline-secondary">بحث</button>
  </div>
</form>

<div class="card">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr>
        <th>#</th><th>الاسم</th><th>Slug</th><th>الحالة</th><th>الترتيب</th><th></th>
      </tr></thead>
      <tbody>
        @forelse($cats as $c)
          <tr>
            <td>{{ $c->id }}</td>
            <td>{{ $c->name }}</td>
            <td class="text-muted">{{ $c->slug }}</td>
            <td>{!! $c->is_active ? '<span class="badge bg-success">نشط</span>' : '<span class="badge bg-secondary">مخفي</span>' !!}</td>
            <td>{{ $c->sort }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.article-categories.edit',$c) }}">تعديل</a>
              <form method="post" action="{{ route('admin.article-categories.destroy',$c) }}" class="d-inline"
                    onsubmit="return confirm('حذف التصنيف؟');">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">حذف</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted">لا توجد تصنيفات.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $cats->links() }}</div>
</div>
@endsection
