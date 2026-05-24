@extends('admin.layout.admin_app')

@section('content')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h5>إضافة تاسك جديد</h5>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.tasks.store') }}" method="POST">
                @csrf

                @if(!empty($related_type) && !empty($related_id))
                    <input type="hidden" name="related_type" value="{{ $related_type }}">
                    <input type="hidden" name="related_id" value="{{ $related_id }}">
                @endif

                <div class="mb-3">
                    <label>العنوان</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label>الوصف / الطلب الأساسي</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <label>النوع العام</label>
                        <select name="type" class="form-control" required>
                            @foreach($types as $key => $label)
                                <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>نوع الشغل المطلوب</label>
                        <select name="work_type" class="form-control">
                            <option value="">-- اختر --</option>
                            @foreach($workTypes as $key => $label)
                                <option value="{{ $key }}" {{ old('work_type') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>تعيين لموظف</label>
                        <select name="assigned_to" class="form-control">
                            <option value="">-- بدون تعيين --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>تاريخ الاستحقاق</label>
                        <input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}">
                    </div>
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="requires_attachment" value="0">
                    <input type="checkbox"
                           name="requires_attachment"
                           value="1"
                           class="form-check-input"
                           id="requires_attachment"
                           {{ old('requires_attachment') ? 'checked' : '' }}>
                    <label class="form-check-label" for="requires_attachment">
                        مطلوب من الموظف رفع ملف عند التنفيذ
                    </label>
                </div>

                <button class="btn btn-primary">حفظ</button>
                <a href="{{ route('admin.tasks.index') }}" class="btn btn-secondary">رجوع</a>

            </form>

        </div>
    </div>

</div>

@endsection