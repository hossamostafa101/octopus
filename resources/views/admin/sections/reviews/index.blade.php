@extends('admin.layout.admin_app')

@section('title','إدارة المراجعات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">المراجعات</h4>
  <a href="{{ route('admin.reviews.create') }}" class="btn btn-primary">مراجعة جديدة</a>
</div>

<form method="get" class="row g-2 mb-3">
  <div class="col-12 col-md-4">
    <input name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="ابحث بالعنوان أو باسم الجهاز">
  </div>
  <div class="col-6 col-md-3">
    <select name="status" class="form-select">
      <option value="">كل الحالات</option>
      @foreach(['draft'=>'مسودّة','published'=>'منشور','hidden'=>'مخفي'] as $k=>$v)
        <option value="{{ $k }}" @selected(($status ?? '')===$k)>{{ $v }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-6 col-md-3">
    <input name="device_id" value="{{ $device ?? '' }}" class="form-control" placeholder="ID الجهاز (اختياري)">
  </div>
  <div class="col-12 col-md-2 d-grid">
    <button class="btn btn-outline-secondary">تصفية</button>
  </div>
</form>

<div class="card">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>العنوان</th>
          <th>الجهاز</th>
          <th>الحالة</th>
          <th>التقييم</th>
          <th>تاريخ النشر</th>
          <th style="width:160px"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($rows as $r)
          <tr>
            <td class="text-muted">{{ $r->id }}</td>
            <td>
              <div class="fw-semibold">{{ $r->title }}</div>
              <div class="small text-muted">{{ $r->subtitle }}</div>
            </td>
            <td class="small">{{ $r->device?->name ?? '—' }}</td>
            <td>
              @php $map=['draft'=>'secondary','published'=>'success','hidden'=>'dark']; @endphp
              <span class="badge text-bg-{{ $map[$r->status] ?? 'secondary' }}">{{ $r->status }}</span>
            </td>
            <td>{{ $r->rating !== null ? number_format($r->rating,1) : '—' }}</td>
            <td class="small text-muted">{{ $r->published_at?->format('Y-m-d') ?? '—' }}</td>
            <td class="text-end">
              <div class="btn-group">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.reviews.edit',$r) }}">تعديل</a>
                <form method="post" action="{{ route('admin.reviews.destroy',$r) }}" onsubmit="return confirm('حذف نهائي؟')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">حذف</button>
                </form>
                @if($r->status!=='published')
                  <form method="post" action="{{ route('admin.reviews.publish',$r) }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-success">نشر</button>
                  </form>
                @else
                  <form method="post" action="{{ route('admin.reviews.unpublish',$r) }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary">مسودة</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-4">لا توجد بيانات</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if(method_exists($rows,'links'))
    <div class="card-footer">{{ $rows->links() }}</div>
  @endif
</div>
@endsection
