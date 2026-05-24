@extends('admin.layout.admin_app')

@section('style')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h3 class="mb-0">العلامات التجارية</h3>
        <a class="btn btn-primary" href="{{ route('admin.catalog.brands.create') }}">
            <i class="bi bi-plus-lg"></i> إضافة علامة
        </a>
    </div>

    @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table id="brandsTable" class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>العلامة</th>
                        <th>عدد الأجهزة</th>
                        <th>آخر تحديث</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($brands as $b)
                    <tr>
                        <td>{{ $b->id }}</td>
                        <td>{{ $b->name }}</td>
                        <td>{{ $b->devices_count }}</td>
                        <td>{{ $b->updated_at?->format('Y-m-d H:i') }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.catalog.brands.edit',$b) }}">
                                تعديل
                            </a>
                            <form class="d-inline" method="post" action="{{ route('admin.catalog.brands.destroy',$b) }}"
                                  onsubmit="return confirm('حذف هذه العلامة؟')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">حذف</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="mt-3">
                {{-- {{ $brands->links() }} --}}
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(function(){
  $('#brandsTable').DataTable({
  pagingType: 'full_numbers',
  language: {
    paginate: { previous: 'السابق', next: 'التالي' }
  },
  // (اختياري) لو عندك سكربت يضيف ستايلات بناءً على الكلاس، تقدر تمسح الكلاسات:
  drawCallback: function() {
    const p = $('.dataTables_paginate');
    p.find('.paginate_button.previous, .paginate_button.next')
     .removeClass('previous next');
  }
});

});
</script>
@endsection
