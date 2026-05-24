@extends('admin.layout.admin_app')

@section('content')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h5>تاسكاتي</h5>
        </div>

        <div class="card-body">

            <form method="GET" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <select name="status" class="form-control">
                            <option value="">كل الحالات</option>
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" {{ ($status ?? '') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="work_type" class="form-control">
                            <option value="">كل أنواع الشغل</option>
                            @foreach($workTypes as $key => $label)
                                <option value="{{ $key }}" {{ ($workType ?? '') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">فلترة</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>العنوان</th>
                            <th>نوع الشغل</th>
                            <th>الحالة</th>
                            <th>الاستحقاق</th>
                            <th>أنشأه</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td>{{ $task->title }}</td>
                                <td>{{ $workTypes[$task->work_type] ?? ($task->work_type ?: '-') }}</td>
                                <td>{{ $statuses[$task->status] ?? $task->status }}</td>
                                <td>{{ $task->due_date ? optional($task->due_date)->format('Y-m-d') : '-' }}</td>
                                <td>{{ $task->creator->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.tasks.show', $task->id) }}"
                                       class="btn btn-sm btn-info">فتح</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">لا توجد تاسكات</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $tasks->links() }}

        </div>
    </div>

</div>

@endsection