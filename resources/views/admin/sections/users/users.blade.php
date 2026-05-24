@extends('admin.layout.admin_app')
@section('title','المستخدمون')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="card-title mb-0">المستخدمون</h5>
      <a href="{{ route('admin.user.create') }}" class="btn btn-sm btn-info text-white">
        <i class="bi bi-plus-lg"></i> مستخدم جديد
      </a>
    </div>

    @if(session('ok'))  <div class="alert alert-success small">{{ session('ok') }}</div> @endif
    @if(session('err')) <div class="alert alert-danger  small">{{ session('err') }}</div> @endif

    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>الاسم</th>
            <th>البريد</th>
            <th>الهاتف</th>
            <th>الأدوار</th>
            <th class="text-end">تحكم</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $u)
            <tr>
              <td>{{ $u->id }}</td>
              <td class="fw-semibold">{{ $u->name }}</td>
              <td class="small">{{ $u->email }}</td>
              <td class="small">{{ $u->phone }}</td>
              <td>
                @forelse($u->roles as $r)
                  <span class="badge text-bg-light border">{{ $r->name }}</span>
                @empty
                  <span class="text-muted small">بدون دور</span>
                @endforelse
              </td>
              <td class="text-end">
                <a href="{{ route('admin.user.edit',$u) }}" class="btn btn-sm btn-outline-secondary">تعديل</a>
                <form method="post" action="{{ route('admin.user.destroy',$u) }}" class="d-inline"
                      onsubmit="return confirm('حذف المستخدم؟')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">حذف</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted small">لا يوجد مستخدمون.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-2">{{ $users->links() }}</div>
  </div>
</div>
@endsection
