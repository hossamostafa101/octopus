@php
    /**
     * متوقع تمرير المتغيرات التالية:
     *
     * @var \Illuminate\Support\Collection|\Illuminate\Database\Eloquent\Collection $attachments
     * @var bool|null $showTitle    هل نعرض عنوان كارد "المرفقات"؟ (افتراضي: true)
     * @var bool|null $canDelete    هل نعرض زر حذف؟ (افتراضي: true)
     * @var bool|null $showCard     نلف الجدول بكارد؟ (افتراضي: true)
     */

    $showTitle = $showTitle ?? true;
    $canDelete = $canDelete ?? true;
    $showCard  = $showCard  ?? true;
@endphp

@if($attachments && $attachments->count())
    @if($showCard)
        <div class="card mt-3">
            @if($showTitle)
                <div class="card-header">المرفقات</div>
            @endif
            <div class="card-body p-0">
    @endif

                <div class="table-responsive">
                    <table class="table table-sm mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>الاسم الأصلي</th>
                                <th>النوع</th>
                                <th>الحجم (KB)</th>
                                <th>تاريخ الرفع</th>
                                <th>مرفوع بواسطة</th>
                                <th class="text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($attachments as $att)
                                <tr>
                                    <td>{{ $att->original_name ?? $att->file_name }}</td>
                                    <td>{{ $att->mime_type ?? '-' }}</td>
                                    <td>
                                        @if($att->size)
                                            {{ number_format($att->size / 1024, 2) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $att->created_at }}</td>
                                    <td>{{ $att->uploader->name ?? '-' }}</td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.attachments.download', $att) }}"
                                               class="btn btn-outline-primary">
                                                تحميل
                                            </a>
                                            @if($canDelete)
                                                <form action="{{ route('admin.attachments.destroy', $att) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('حذف هذا المرفق؟');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger" type="submit">
                                                        حذف
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

    @if($showCard)
            </div>
        </div>
    @endif
@else
    @if($showCard)
        <div class="card mt-3">
            @if($showTitle)
                <div class="card-header">المرفقات</div>
            @endif
            <div class="card-body">
                <p class="mb-0 text-muted">لا توجد مرفقات حتى الآن.</p>
            </div>
        </div>
    @endif
@endif
