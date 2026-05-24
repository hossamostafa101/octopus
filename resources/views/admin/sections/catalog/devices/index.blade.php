@extends('admin.layout.admin_app')

@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">الأجهزة</h3>
    <a href="{{ route('admin.catalog.devices.create') }}" class="btn btn-primary">
      <i class="bi bi-plus-lg"></i> إضافة جهاز
    </a>
  </div>

  {{-- resources/views/admin/sections/catalog/devices/index.blade.php --}}

<form class="row g-2 mb-3" method="get">
  {{-- Search box --}}
  <div class="col-lg-4 col-md-6">
    <div class="input-group">
      <span class="input-group-text"><i class="bi bi-search"></i></span>
      <input
        type="text"
        name="search"
        class="form-control"
        value="{{ request('search') }}"
        placeholder="ابحث بالاسم / الشيبست / النظام / الكود / الاسم المستعار / العلامة"
      >
      <button class="btn btn-primary" type="submit">بحث</button>
      @if(request()->hasAny(['search','brand_id','os','size_from','size_to','refresh_min','battery_min','ram_min_gb','storage_min','has_5g','has_nfc','order']))
        <a href="{{ route('admin.catalog.devices.index') }}" class="btn btn-outline-secondary">تفريغ</a>
      @endif
    </div>
  </div>

  {{-- Brand filter (controller already loads $brands) --}}
  <div class="col-lg-3 col-md-6">
    <select name="brand_id" class="form-select" onchange="this.form.submit()">
      <option value="">— كل العلامات —</option>
      @foreach($brands as $b)
        <option value="{{ $b->id }}" @selected((string)request('brand_id')===(string)$b->id)>{{ $b->name }}</option>
      @endforeach
    </select>
  </div>

  {{-- keep your existing filters after this --}}
  <div class="col-md-2">
    <select name="os" class="form-select" onchange="this.form.submit()">
      <option value="">— كل الأنظمة —</option>
      <option value="Android" @selected(request('os')=='Android')>Android</option>
      <option value="iOS"     @selected(request('os')=='iOS')>iOS</option>
    </select>
  </div>

  {{-- ... the rest of your existing inputs unchanged ... --}}
</form>


  @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif

  <div class="card">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>الصورة</th><th>العلامة</th><th>الموديل</th><th>الشاشة</th><th>البطارية</th><th>الشيبست</th><th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($devices as $d)
          <tr>
            <td style="width:64px">
              @if($d->image_url)
                <img src="{{ $d->image_url }}" alt="" class="img-thumbnail" style="width:64px;height:64px;object-fit:cover">
              @endif
            </td>
            <td>{{ $d->brand->name }}</td>
            <td>{{ $d->name }}</td>
            <td>{{ $d->display_size_in ? $d->display_size_in.'"' : '-' }}</td>
            <td>{{ $d->battery_mah ? $d->battery_mah.' mAh' : '-' }}</td>
            <td>{{ $d->chipset ?? '-' }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.catalog.devices.edit',$d) }}">تعديل</a>
              <form class="d-inline" method="post" action="{{ route('admin.catalog.devices.destroy',$d) }}"
                    onsubmit="return confirm('حذف هذا الجهاز؟')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">حذف</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="card-body">
      {{-- Laravel pagination (Bootstrap 5) --}}
      {{ $devices->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
  </div>
</div>
@endsection
