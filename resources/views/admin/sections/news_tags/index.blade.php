@extends('admin.layout.admin_app')
@section('title','وسوم الأخبار')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">وسوم الأخبار</h4>
  <a href="{{ route('admin.news-tags.create') }}" class="btn btn-primary">وسم جديد</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-6">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="بحث بالاسم أو السلاق">
  </div>
  <div class="col-auto">
    <button class="btn btn-outline-secondary">بحث</button>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped">
    <thead class="table-light"><tr><th>#</th><th>الاسم</th><th>Slug</th><th style="width:120px"></th></tr></thead>
    <tbody>
      @forelse($rows as $t)
        <tr>
          <td>{{ $t->id }}</td>
          <td class="fw-semibold">{{ $t->name }}</td>
          <td class="text-muted">{{ $t->slug }}</td>
          <td class="text-end">
            <a href="{{ route('admin.news-tags.edit',$t) }}" class="btn btn-sm btn-outline-primary">تعديل</a>
            <form method="post" action="{{ route('admin.news-tags.destroy',$t) }}" class="d-inline"
                  onsubmit="return confirm('حذف الوسم؟')">@csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">حذف</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="4" class="text-center text-muted">لا يوجد</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{ $rows->links() }}
@endsection
