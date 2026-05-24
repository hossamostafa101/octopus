@extends('admin.layout.admin_app')

@section('content')

<div class="container-fluid">

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5>كل التاسكات</h5>
            <a href="{{ route('admin.tasks.create') }}" class="btn btn-primary">
                + إضافة تاسك
            </a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="GET" class="mb-3">
                <div class="row g-2">

                    <div class="col-md-3">
                        <input type="text" name="q" value="{{ $q ?? '' }}"
                               class="form-control" placeholder="بحث...">
                    </div>

                    <div class="col-md-2">
                        <select name="status" class="form-control">
                            <option value="">كل الحالات</option>
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}"
                                    {{ request('status') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="type" class="form-control">
                            <option value="">كل الأنواع</option>
                            @foreach($types as $key => $label)
                                <option value="{{ $key }}"
                                    {{ request('type') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="work_type" class="form-control">
                            <option value="">كل أنواع الشغل</option>
                            @foreach($workTypes as $key => $label)
                                <option value="{{ $key }}"
                                    {{ request('work_type') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="assigned_to" class="form-control">
                            <option value="">كل الموظفين</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ request('assigned_to') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-1">
                        <button class="btn btn-primary w-100">فلترة</button>
                    </div>

                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>العنوان</th>
                            <th>النوع</th>
                            <th>نوع الشغل</th>
                            <th>الموظف</th>
                            <th>الحالة</th>
                            <th>مرفق مطلوب؟</th>
                            <th>الاستحقاق</th>
                            <th>بدأ</th>
                            <th>اكتمل</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td>{{ $task->title }}</td>
                                <td>{{ $types[$task->type] ?? $task->type }}</td>
                                <td>{{ $workTypes[$task->work_type] ?? ($task->work_type ?: '-') }}</td>
                                <td>{{ $task->assignee->name ?? '-' }}</td>
                                <td>{{ $statuses[$task->status] ?? $task->status }}</td>
                                <td>
                                    @if($task->requires_attachment)
                                        <span class="badge bg-warning text-dark">نعم</span>
                                    @else
                                        <span class="badge bg-secondary">لا</span>
                                    @endif
                                </td>
                                <td>{{ $task->due_date ? optional($task->due_date)->format('Y-m-d') : '-' }}</td>
                                <td>{{ $task->started_at ? optional($task->started_at)->format('Y-m-d H:i') : '-' }}</td>
                                <td>{{ $task->completed_at ? optional($task->completed_at)->format('Y-m-d H:i') : '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.tasks.show',$task->id) }}"
                                       class="btn btn-sm btn-info">عرض</a>

                                    <a href="{{ route('admin.tasks.edit',$task->id) }}"
                                       class="btn btn-sm btn-warning">تعديل</a>

                                    <form action="{{ route('admin.tasks.destroy',$task->id) }}"
                                          method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('حذف؟')">
                                            حذف
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">لا توجد بيانات</td>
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