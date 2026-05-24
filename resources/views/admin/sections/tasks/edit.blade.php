@extends('admin.layout.admin_app')

@section('content')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h5>تعديل التاسك</h5>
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

            <form action="{{ route('admin.tasks.update',$task->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>العنوان</label>
                    <input type="text" name="title"
                           value="{{ old('title', $task->title) }}"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>الوصف</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $task->description) }}</textarea>
                </div>

                <div class="row mb-3">

                    <div class="col-md-2">
                        <label>النوع العام</label>
                        <select name="type" class="form-control">
                            @foreach($types as $key => $label)
                                <option value="{{ $key }}"
                                    {{ old('type', $task->type) == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>نوع الشغل المطلوب</label>
                        <select name="work_type" class="form-control">
                            <option value="">-- اختر --</option>
                            @foreach($workTypes as $key => $label)
                                <option value="{{ $key }}"
                                    {{ old('work_type', $task->work_type) == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>الحالة</label>
                        <select name="status" class="form-control">
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}"
                                    {{ old('status', $task->status) == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>الموظف</label>
                        <select name="assigned_to" class="form-control">
                            <option value="">-- بدون تعيين --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>الاستحقاق</label>
                        <input type="date" name="due_date"
                               value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}"
                               class="form-control">
                    </div>

                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="requires_attachment" value="0">
                    <input type="checkbox"
                           name="requires_attachment"
                           value="1"
                           class="form-check-input"
                           id="requires_attachment"
                           {{ old('requires_attachment', $task->requires_attachment) ? 'checked' : '' }}>
                    <label class="form-check-label" for="requires_attachment">
                        مطلوب رفع ملف عند التنفيذ
                    </label>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>related_type</label>
                        <input type="text"
                               name="related_type"
                               value="{{ old('related_type', $task->related_type) }}"
                               class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label>related_id</label>
                        <input type="number"
                               name="related_id"
                               value="{{ old('related_id', $task->related_id) }}"
                               class="form-control">
                    </div>
                </div>

                <button class="btn btn-primary">تحديث</button>
                <a href="{{ route('admin.tasks.index') }}" class="btn btn-secondary">رجوع</a>

            </form>

        </div>
    </div>

</div>

@endsection