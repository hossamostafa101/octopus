@extends('admin.layout.admin_app')

@section('title','الأخبار')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">الأخبار</h4>
<div>
  <a href="{{ route('admin.news.create') }}" class="btn btn-primary">خبر جديد</a>
  <a href="{{ route('admin.news-tags.index') }}" class="btn btn-primary">التاجات</a>
</div>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-4">
    <input name="q" value="{{ $q }}" class="form-control" placeholder="بحث في العنوان والملخص…">
  </div>
  <div class="col-md-2">
    <select name="status" class="form-select">
      <option value="">كل الحالات</option>
      <option value="draft" {{ request('status')==='draft'?'selected':'' }}>مسودة</option>
      <option value="published" {{ request('status')==='published'?'selected':'' }}>منشور</option>
      <option value="hidden" {{ request('status')==='hidden'?'selected':'' }}>مخفي</option>
    </select>
  </div>
  <div class="col-md-2">
    <input name="brand_id" value="{{ $brandId }}" class="form-control" placeholder="Brand ID">
  </div>
  <div class="col-md-2">
    <input name="device_id" value="{{ $deviceId }}" class="form-control" placeholder="Device ID">
  </div>
  <div class="col-md-2">
    <input name="tag" value="{{ $tag }}" class="form-control" placeholder="وسم">
  </div>
  <div class="col-12 text-end">
    <button class="btn btn-outline-secondary">تصفية</button>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>العنوان</th>
        <th>الحالة</th>
        <th>الجهاز/البراند</th>
        <th>وسوم</th>
        <th>النشر</th>
        <th style="width: 110px"></th>
      </tr>
    </thead>
    <tbody>
      @forelse($rows as $row)
        <tr>
          <td>{{ $row->id }}</td>
          <td class="fw-semibold">
            {{ $row->title }}
            @if($row->is_featured) <span class="badge text-bg-warning">مميز</span>@endif
            <div class="text-muted small">{{ $row->subtitle }}</div>
          </td>
          <td>
            @php $colors=['draft'=>'secondary','published'=>'success','hidden'=>'dark']; @endphp
            <span class="badge text-bg-{{ $colors[$row->status] ?? 'secondary' }}">{{ $row->status }}</span>
          </td>
          <td class="small">
            @if($row->device) {{ $row->device->name }} <span class="text-muted">({{ $row->brand?->name }})</span>
            @elseif($row->brand) {{ $row->brand->name }}
            @else — @endif
          </td>
          <td class="small">
            @foreach($row->tags as $t)
              <span class="badge text-bg-light">{{ $t->name }}</span>
            @endforeach
          </td>
            <td class="small text-muted">{{ $row->published_at?->format('Y-m-d H:i') ?? '—' }}</td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.news.edit',$row) }}">تعديل</a>
            <form class="d-inline" method="post" action="{{ route('admin.news.destroy',$row) }}"
                  onsubmit="return confirm('حذف هذا الخبر؟');">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">حذف</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="text-center text-muted">لا توجد بيانات.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{ $rows->links() }}
@endsection
