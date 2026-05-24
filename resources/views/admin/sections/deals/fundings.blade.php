@extends('admin.layout.admin_app')

@section('title', 'تمويلات الصفقة')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">
        تمويلات الصفقة: {{ $deal->name }} (#{{ $deal->id }})
    </h4>

    <div class="mb-2">
        <a href="{{ route('admin.deals.show', $deal) }}" class="btn btn-secondary btn-sm">
            رجوع لتفاصيل الصفقة
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>برجاء مراجعة الأخطاء.</strong>
        </div>
    @endif

    {{-- كروت بسيطة --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">إجمالي التمويل</div>
                    <h5>{{ number_format($stats['total_funding'] ?? 0, 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">عدد الاستثمارات المشاركة</div>
                    <h5>{{ $stats['investments_count'] ?? 0 }}</h5>
                </div>
            </div>
        </div>
    </div>

    {{-- فورم إضافة تمويل --}}
    <div class="card mb-3">
        <div class="card-header">إضافة تمويل من استثمار</div>
        <div class="card-body">
            <form action="{{ route('admin.deals.allocate', $deal) }}" method="POST">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">الاستثمار</label>
                        <select name="investment_id" class="form-select" required>
                            <option value="">اختر استثمار...</option>
                            @foreach($investments as $inv)
                                <option value="{{ $inv->id }}" {{ (int)old('investment_id') === $inv->id ? 'selected' : '' }}>
                                    #{{ $inv->id }} - {{ $inv->investor?->name }} - {{ number_format($inv->amount_paid, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('investment_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">المبلغ المخصص</label>
                        <input type="number" name="amount_allocated" step="0.01" min="0.01"
                               class="form-control" value="{{ old('amount_allocated') }}">
                        @error('amount_allocated') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">ملاحظات</label>
                        <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                        @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            إضافة تمويل للصفقة
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- جدول التمويلات --}}
    <div class="card">
        <div class="card-header">التمويلات الحالية</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>استثمار #</th>
                            <th>المستثمر</th>
                            <th>المبلغ الممول</th>
                            <th>تاريخ الربط</th>
                            <th>ملاحظات</th>
                            <th class="text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deal->fundings as $funding)
                            <tr>
                                <td>{{ $funding->id }}</td>
                                <td>
                                    <a href="{{ route('admin.investments.show', $funding->investment) }}">
                                        #{{ $funding->investment_id }}
                                    </a>
                                </td>
                                <td>{{ $funding->investment->investor->name ?? '-' }}</td>
                                <td>{{ number_format($funding->amount_allocated, 2) }}</td>
                                <td>{{ optional($funding->created_at)->format('Y-m-d H:i') }}</td>
                                <td>{{ $funding->notes ?? '-' }}</td>
                                <td class="text-center">
                                    <form action="{{ route('admin.deals.allocate.remove', [$deal, $funding]) }}" method="POST"
                                          onsubmit="return confirm('حذف هذا التمويل من الصفقة؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm" type="submit">
                                            حذف التمويل
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-3">لا توجد تمويلات لهذه الصفقة.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
