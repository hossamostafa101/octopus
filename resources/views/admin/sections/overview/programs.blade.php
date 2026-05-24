{{-- resources/views/admin/sections/overview/programs.blade.php --}}
@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid" dir="rtl">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="m-0">الرحلات — نظرة شاملة سريعة</h4>
    <a href="{{ route('admin.programs.index') }}" class="btn btn-outline-secondary btn-sm">إدارة الرحلات (الكلاسيكي)</a>
  </div>

  {{-- Filters --}}
  <form method="get" class="card shadow-sm mb-3">
    <div class="card-body row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label mb-1">بحث</label>
        <input type="text" name="q" value="{{ $qText ?? '' }}" class="form-control form-control-sm" placeholder="اسم / كود البرنامج">
      </div>
      <div class="col-md-3">
        <label class="form-label mb-1">الموسم</label>
        <select name="season_id" class="form-select form-select-sm">
          <option value="">الكل</option>
          @foreach($seasons as $s)
            <option value="{{ $s->id }}" @selected(($season ?? null)==$s->id)>{{ $s->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label mb-1">الحالة</label>
        <select name="is_active" class="form-select form-select-sm">
          <option value="">الكل</option>
          <option value="1" @selected(($active ?? '')==='1')>نشط</option>
          <option value="0" @selected(($active ?? '')==='0')>غير نشط</option>
        </select>
      </div>
      <div class="col-md-2 d-grid">
        <button class="btn btn-primary btn-sm">تطبيق</button>
      </div>
    </div>
  </form>

  {{-- Programs grid --}}
  @if($programs->count())
  <div class="row g-3">
    @foreach($programs as $p)
      <div class="col-12">
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap gap-2">
              <div>
                <div class="h6 m-0">{{ $p->name }}</div>
                <div class="small text-muted">
                  كود: <strong>{{ $p->code ?? $p->id }}</strong>
                  • الموسم: <strong>{{ $p->season->name ?? '—' }}</strong>
                  • من: {{ optional($p->date_from)->format('Y-m-d') ?: '—' }}
                  • إلى: {{ optional($p->date_to)->format('Y-m-d') ?: '—' }}
                </div>
              </div>
              <div class="d-flex align-items-center gap-2">
                <span class="badge {{ $p->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $p->is_active?'نشط':'غير نشط' }}</span>
                <a href="{{ route('admin.programs.allot.index', $p->id) }}" class="btn btn-outline-secondary btn-sm">إدارة الدفعات</a>
              </div>
            </div>

            {{-- Allotments table --}}
            @if($p->allotments->count())
            <div class="table-responsive mt-3">
              <table class="table table-sm table-bordered align-middle">
                <thead class="table-light">
                  <tr class="text-center">
                    <th style="min-width:160px">الكود/النوع</th>
                    <th>الفنادق</th>
                    <th>الأسِرّة</th>
                    <th>الغرف</th>
                    <th>الحالة</th>
                    <th style="min-width:180px">إجراءات</th>
                  </tr>
                </thead>
                <tbody>
                @foreach($p->allotments as $a)
                  @php
                    $m = $a->meta ?? ['totalBeds'=>0,'usedBeds'=>0,'freeBeds'=>0,'rooms'=>['roomsTotal'=>0,'roomsFull'=>0,'roomsPartial'=>0,'roomsEmpty'=>0],'status'=>'—'];
                    $statusBadge = match($m['status']){
                      'full'    => 'badge text-bg-danger',
                      'partial' => 'badge text-bg-warning text-dark',
                      'empty'   => 'badge text-bg-secondary',
                      default   => 'badge text-bg-light'
                    };
                  @endphp
                  <tr>
                    <td>
                      <div class="fw-semibold">
                        {{ $a->display_code ?? ($a->programType->code ?? '#'.$a->id) }}
                      </div>
                      <div class="small text-muted">{{ $a->programType->name_ar ?? '' }}</div>
                    </td>
                    <td>
                      <div class="small">{{ $a->madinahHotel->name ?? '—' }} + {{ $a->makkahHotel->name ?? '—' }}</div>
                    </td>
                    <td class="text-center">
                      <div class="fw-semibold">{{ number_format($m['freeBeds']) }} / {{ number_format($m['totalBeds']) }}</div>
                      <div class="progress" style="height:8px">
                        @php $pct = $m['totalBeds'] ? round($m['usedBeds']*100/$m['totalBeds']) : 0; @endphp
                        <div class="progress-bar" role="progressbar" style="width: {{ $pct }}%" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                      </div>
                    </td>
                    <td class="text-center small">
                      الكل: {{ $m['rooms']['roomsTotal'] ?? 0 }}<br>
                      ممتلئة: {{ $m['rooms']['roomsFull'] ?? 0 }} / مفتوحة: {{ $m['rooms']['roomsPartial'] ?? 0 }} / فارغة: {{ $m['rooms']['roomsEmpty'] ?? 0 }}
                    </td>
                    <td class="text-center"><span class="{{ $statusBadge }}">
                      {{ $m['status']==='full'?'ممتلئ':($m['status']==='partial'?'مفتوح':($m['status']==='empty'?'فارغ':'—')) }}
                    </span></td>
                    <td class="text-center">
                      <div class="d-inline-flex gap-1">
                        {{-- go to pairs (current detailed page you built) --}}
                        <a href="{{ route('admin.allot.pairs.index', $a->id) }}" class="btn btn-outline-primary btn-sm">الغرف/الوحدات</a>
                        {{-- quick booking into this allotment --}}
                        <a href="{{ route('admin.sales.program', ['program'=>$p->id, 'allotment'=>$a->id]) }}" class="btn btn-primary btn-sm">حجز سريع</a>
                      </div>
                    </td>
                  </tr>
                @endforeach
                </tbody>
              </table>
            </div>
            @else
              <div class="text-muted small mt-2">لا توجد دفعات لهذا البرنامج.</div>
            @endif
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-3">{{ $programs->links() }}</div>
  @else
    <div class="alert alert-info">لا توجد رحلات مطابقة حالياً.</div>
  @endif
</div>
@endsection
