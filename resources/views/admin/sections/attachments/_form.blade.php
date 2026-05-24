@php
    /**
     * متوقع تمرير المتغيرات التالية من الصفحة اللي بتعمل include:
     *
     * @var string $attachableType  مثلاً: 'investor' / 'investment' / 'deal' / 'return'
     * @var int    $attachableId    رقم الكيان
     * @var string|null $uploadRouteName  اسم الرُوت لو حابب تغيّره (افتراضي: admin.attachments.store)
     * @var string|null $label      عنوان الحقل (افتراضي: "رفع مرفقات")
     */

    $uploadRouteName = $uploadRouteName ?? 'admin.attachments.store';
    $label = $label ?? 'رفع مرفقات';
@endphp

<form action="{{ route($uploadRouteName) }}" method="POST" enctype="multipart/form-data" class="mb-3">
    @csrf

    <input type="hidden" name="attachable_type" value="{{ $attachableType }}">
    <input type="hidden" name="attachable_id" value="{{ $attachableId }}">

    <div class="row g-2 align-items-end">
        <div class="col-md-8">
            <label class="form-label">{{ $label }}</label>
            <input type="file" name="files[]" class="form-control" multiple required>
            <small class="text-muted">
                يمكنك اختيار أكثر من ملف (PDF, صور, مستندات...). الحد الأقصى لحجم الملف الواحد 5 ميجا تقريبًا.
            </small>
            @error('files') <small class="text-danger d-block">{{ $message }}</small> @enderror
            @error('files.*') <small class="text-danger d-block">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-4 text-end">
            <button type="submit" class="btn btn-primary mt-3 mt-md-0">
                رفع الملفات
            </button>
        </div>
    </div>
</form>
