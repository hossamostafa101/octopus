@extends('admin.layout.admin_app')

@section('content')

@php
    $relatedUrl = null;
    $relatedLabel = null;

    if ($task->related_type === \App\Models\Quotation::class && $task->related_id && \Illuminate\Support\Facades\Route::has('admin.quotations.show')) {
        $relatedUrl = route('admin.quotations.show', $task->related_id);
        $relatedLabel = 'فتح عرض السعر';
    } elseif ($task->related_type === \App\Models\Order::class && $task->related_id && \Illuminate\Support\Facades\Route::has('admin.orders.show')) {
        $relatedUrl = route('admin.orders.show', $task->related_id);
        $relatedLabel = 'فتح الطلبية';
    } elseif ($task->related_type === \App\Models\Deal::class && $task->related_id && \Illuminate\Support\Facades\Route::has('admin.deals.show')) {
        $relatedUrl = route('admin.deals.show', $task->related_id);
        $relatedLabel = 'فتح الصفقة';
    }
@endphp

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">تفاصيل التاسك</h5>

            <div class="d-flex gap-2">
                @if($createTargetUrl)
                    <a href="{{ $createTargetUrl }}" class="btn btn-success">
                        إنشاء المطلوب
                    </a>
                @endif

                @if($relatedUrl)
                    <a href="{{ $relatedUrl }}" class="btn btn-outline-primary">
                        {{ $relatedLabel }}
                    </a>
                @endif

                <a href="{{ route('admin.tasks.edit',$task->id) }}"
                   class="btn btn-warning">تعديل</a>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <p><strong>العنوان:</strong> {{ $task->title }}</p>
                    <p><strong>الوصف:</strong> {{ $task->description ?? '-' }}</p>
                    <p><strong>النوع:</strong> {{ $task->type }}</p>
                    <p><strong>نوع الشغل:</strong> {{ $task->work_type ?: '-' }}</p>
                    <p><strong>الحالة:</strong> {{ $task->status }}</p>
                    <p><strong>الموظف:</strong> {{ $task->assignee->name ?? '-' }}</p>
                    <p><strong>الاستحقاق:</strong> {{ $task->due_date ? optional($task->due_date)->format('Y-m-d') : '-' }}</p>
                </div>

                <div class="col-md-6">
                    <p><strong>أنشأه:</strong> {{ $task->creator->name ?? '-' }}</p>
                    <p><strong>بدأ في:</strong> {{ $task->started_at ? optional($task->started_at)->format('Y-m-d H:i') : '-' }}</p>
                    <p><strong>اكتمل في:</strong> {{ $task->completed_at ? optional($task->completed_at)->format('Y-m-d H:i') : '-' }}</p>
                    <p><strong>هل يتطلب ملف؟</strong> {{ $task->requires_attachment ? 'نعم' : 'لا' }}</p>
                    <p><strong>related_type:</strong> {{ $task->related_type ?: '-' }}</p>
                    <p><strong>related_id:</strong> {{ $task->related_id ?: '-' }}</p>
                </div>
            </div>

            @if($task->attachments->count())
                <hr>
                <h6>ملفات مرتبطة بالمهمة</h6>
                <ul class="mb-0">
                    @foreach($task->attachments as $file)
                        <li>
                            <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">
                                {{ $file->file_name ?: basename($file->file_path) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">إضافة متابعة / تعليق / طلب جديد داخل نفس التاسك</h6>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.tasks.timeline.add', $task->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-3">
                        <label>نوع العنصر</label>
                        <select name="item_type" class="form-control" required>
                            @foreach($itemTypes as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>الوقت المطلوب للتنفيذ</label>
                        <input type="datetime-local" name="required_execution_at" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label>ملفات</label>
                        <input type="file" name="files[]" class="form-control" multiple>
                    </div>

                    <div class="col-md-12">
                        <label>النص</label>
                        <textarea name="body" class="form-control" rows="3"></textarea>
                    </div>
                </div>

                <button class="btn btn-primary mt-3">إضافة</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">Timeline / متابعة المهمة</h6>
        </div>

        <div class="card-body">
            @forelse($task->timelineItems as $item)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <div>
                            <strong>{{ $itemTypes[$item->item_type] ?? $item->item_type }}</strong>
                            <span class="mx-2">|</span>
                            <span>الحالة: {{ $item->status }}</span>
                        </div>

                        <div>
                            @if($item->status !== 'done')
                                <form action="{{ route('admin.tasks.timeline.complete', [$task->id, $item->id]) }}"
                                      method="POST" style="display:inline-block;">
                                    @csrf
                                    <button class="btn btn-sm btn-success">إنهاء</button>
                                </form>
                            @else
                                <form action="{{ route('admin.tasks.timeline.reopen', [$task->id, $item->id]) }}"
                                      method="POST" style="display:inline-block;">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-warning">إعادة فتح</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <p class="mb-2"><strong>النص:</strong> {{ $item->body ?: '-' }}</p>

                    <div class="row">
                        <div class="col-md-4">
                            <small><strong>تم الإنشاء:</strong> {{ optional($item->created_at)->format('Y-m-d H:i') }}</small>
                        </div>
                        <div class="col-md-4">
                            <small><strong>مطلوب التنفيذ قبل:</strong>
                                {{ $item->required_execution_at ? optional($item->required_execution_at)->format('Y-m-d H:i') : '-' }}
                            </small>
                        </div>
                        <div class="col-md-4">
                            <small><strong>تم التنفيذ في:</strong>
                                {{ $item->executed_at ? optional($item->executed_at)->format('Y-m-d H:i') : '-' }}
                            </small>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <small><strong>أضافه:</strong> {{ $item->creator->name ?? '-' }}</small>
                        </div>
                        <div class="col-md-6">
                            <small><strong>نفّذه:</strong> {{ $item->executor->name ?? '-' }}</small>
                        </div>
                    </div>

                    @if($item->attachments->count())
                        <div class="mt-3">
                            <strong>الملفات:</strong>
                            <ul class="mb-0">
                                @foreach($item->attachments as $file)
                                    <li>
                                        <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">
                                            {{ $file->file_name ?: basename($file->file_path) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-muted">لا توجد عناصر متابعة حتى الآن.</div>
            @endforelse
        </div>
    </div>

</div>

@endsection