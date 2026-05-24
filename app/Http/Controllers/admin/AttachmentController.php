<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\Investor;
use App\Models\Investment;
use App\Models\Deal;
use App\Models\ReturnPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttachmentController extends Controller
{
    /**
     * موديلات مسموح تربط معاها مرفقات
     * key في الفورم / value اسم الموديل الفعلي
     */
    protected array $attachableMap = [
        'investor'   => Investor::class,
        'investment' => Investment::class,
        'deal'       => Deal::class,
        'return'     => ReturnPayment::class,
    ];

    /**
     * رفع مرفق/مرفقات وربطها بأي كيان
     *
     * POST /admin/attachments
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'attachable_type' => ['required', 'string'],
            'attachable_id'   => ['required', 'integer'],
            'files'           => ['required', 'array'],
            'files.*'         => ['file', 'max:5120'], // 5MB لكل ملف (عدّلها لو حابب)
        ], [
            'files.required' => 'يرجى اختيار ملف واحد على الأقل.',
            'files.*.max'    => 'حجم الملف لا يجب أن يتجاوز 5 ميجا.',
        ]);

        // نتأكد إن الـ type ضمن المسموح
        if (! array_key_exists($data['attachable_type'], $this->attachableMap)) {
            return back()->with('error', 'نوع الكيان للمرفق غير مسموح.')->withInput();
        }

        $modelClass = $this->attachableMap[$data['attachable_type']];

        // نتأكد إن الكيان موجود
        $attachable = $modelClass::find($data['attachable_id']);
        if (! $attachable) {
            return back()->with('error', 'العنصر المطلوب إرفاق الملفات له غير موجود.')->withInput();
        }

        $uploadedCount = 0;

        foreach ($request->file('files', []) as $uploadedFile) {

            $originalName = $uploadedFile->getClientOriginalName();
            $extension    = $uploadedFile->getClientOriginalExtension();
            $mimeType     = $uploadedFile->getClientMimeType();
            $size         = $uploadedFile->getSize();

            // مجلد الحفظ: attachments/{type}/{year}/{month}
            $folder  = 'attachments/' . $data['attachable_type'] . '/' . date('Y') . '/' . date('m');
            $fileName = Str::uuid()->toString() . ($extension ? '.' . $extension : '');

            $path = $uploadedFile->storeAs($folder, $fileName, 'public');

            Attachment::create([
                'attachable_type' => $modelClass,
                'attachable_id'   => $attachable->id,
                'file_name'       => $fileName,
                'file_path'       => $path,
                'original_name'   => $originalName,
                'mime_type'       => $mimeType,
                'size'            => $size,
                'uploaded_by'     => Auth::id(),
            ]);

            $uploadedCount++;
        }

        return back()->with('success', "تم رفع {$uploadedCount} ملف/ملفات بنجاح.");
    }

    /**
     * تحميل / تنزيل ملف
     *
     * GET /admin/attachments/{attachment}/download
     */
    public function download(Attachment $attachment)
    {
        if (! Storage::disk('public')->exists($attachment->file_path)) {
            return back()->with('error', 'الملف غير موجود على الخادم (ربما تم حذفه).');
        }

        return Storage::disk('public')->download(
            $attachment->file_path,
            $attachment->original_name ?? $attachment->file_name
        );
    }

    /**
     * حذف مرفق (سجل + ملف فعلي)
     *
     * DELETE /admin/attachments/{attachment}
     */
    public function destroy(Attachment $attachment)
    {
        // نحاول نحذف الملف الفعلي
        if ($attachment->file_path && Storage::disk('public')->exists($attachment->file_path)) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        $attachment->delete();

        return back()->with('success', 'تم حذف المرفق بنجاح.');
    }
}
