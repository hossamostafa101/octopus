<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\Task;
use App\Models\TaskTimelineItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * كل التاسكات (للأدمن)
     */
    public function index(Request $request)
    {
        $q = trim((string)$request->get('q', ''));
        $status = $request->get('status');
        $type = $request->get('type');
        $workType = $request->get('work_type');
        $assignedTo = $request->get('assigned_to');

        $tasks = Task::with(['assignee', 'creator'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($q2) use ($q) {
                    $q2->where('title', 'like', "%{$q}%")
                       ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->when($status, fn($query) => $query->where('status', $status))
            ->when($type, fn($query) => $query->where('type', $type))
            ->when($workType, fn($query) => $query->where('work_type', $workType))
            ->when($assignedTo, fn($query) => $query->where('assigned_to', $assignedTo))
            ->orderByRaw("FIELD(status,'new','in_progress','done','cancelled')")
            ->orderByDesc('id')
            ->paginate(20);

        $users = User::select(['id', 'name'])->orderBy('name')->get();

        $statuses = $this->statusOptions();
        $types = $this->typeOptions();
        $workTypes = $this->workTypeOptions();

        return view('admin.sections.tasks.index', compact(
            'tasks',
            'users',
            'statuses',
            'types',
            'workTypes',
            'q',
            'status',
            'type',
            'workType',
            'assignedTo'
        ));
    }

    /**
     * إنشاء تاسك
     */
    public function create()
    {
        $users = User::select(['id', 'name'])->orderBy('name')->get();

        $types = $this->typeOptions();
        $workTypes = $this->workTypeOptions();

        $related_type = request('related_type');
        $related_id = request('related_id');

        return view('admin.sections.tasks.create', compact(
            'users',
            'types',
            'workTypes',
            'related_type',
            'related_id'
        ));
    }

    /**
     * حفظ تاسك
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'                => 'required|string|max:200',
            'description'          => 'nullable|string',
            'type'                 => 'required|in:buy,price_check,quotation,invoice,delivery,other',
            'work_type'            => 'nullable|in:quotation,deal,order,followup,revision,other',
            'assigned_to'          => 'nullable|exists:users,id',
            'due_date'             => 'nullable|date',
            'requires_attachment'  => 'nullable|boolean',

            'related_type'         => 'nullable|string|max:50',
            'related_id'           => 'nullable|numeric',
        ]);

        DB::transaction(function () use ($data) {
            $task = Task::create([
                'title'                => $data['title'],
                'description'          => $data['description'] ?? null,
                'type'                 => $data['type'],
                'work_type'            => $data['work_type'] ?? null,
                'status'               => 'new',
                'assigned_to'          => $data['assigned_to'] ?? null,
                'due_date'             => $data['due_date'] ?? null,
                'requires_attachment'  => (bool)($data['requires_attachment'] ?? false),
                'started_at'           => null,
                'completed_at'         => null,
                'created_by'           => Auth::id(),
                'related_type'         => $data['related_type'] ?? null,
                'related_id'           => $data['related_id'] ?? null,
            ]);

            // أول item في الـ timeline يمثل الطلب الأساسي من الأدمن
            $task->timelineItems()->create([
                'item_type'              => 'request',
                'body'                   => $data['description'] ?? 'تم إنشاء المهمة',
                'status'                 => 'open',
                'required_execution_at'  => $data['due_date'] ?? null,
                'created_by'             => Auth::id(),
            ]);
        });

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'تم إنشاء التاسك بنجاح');
    }

    /**
     * عرض تاسك
     */
    public function show(Task $task)
    {
        $task->load([
            'assignee',
            'creator',
            'attachments',
            'timelineItems.creator',
            'timelineItems.executor',
            'timelineItems.attachments',
        ]);

        $createTargetUrl = $this->buildCreateTargetUrl($task);
        $itemTypes = $this->timelineItemTypeOptions();

        return view('admin.sections.tasks.show', compact(
            'task',
            'createTargetUrl',
            'itemTypes'
        ));
    }

    /**
     * تعديل تاسك
     */
    public function edit(Task $task)
    {
        $users = User::select(['id', 'name'])->orderBy('name')->get();

        $statuses = $this->statusOptions();
        $types = $this->typeOptions();
        $workTypes = $this->workTypeOptions();

        return view('admin.sections.tasks.edit', compact(
            'task',
            'users',
            'statuses',
            'types',
            'workTypes'
        ));
    }

    /**
     * تحديث تاسك
     */
    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title'                => 'required|string|max:200',
            'description'          => 'nullable|string',
            'type'                 => 'required|in:buy,price_check,quotation,invoice,delivery,other',
            'work_type'            => 'nullable|in:quotation,deal,order,followup,revision,other',
            'status'               => 'required|in:new,in_progress,done,cancelled',
            'assigned_to'          => 'nullable|exists:users,id',
            'due_date'             => 'nullable|date',
            'requires_attachment'  => 'nullable|boolean',

            'related_type'         => 'nullable|string|max:50',
            'related_id'           => 'nullable|numeric',
        ]);

        $updateData = [
            'title'                => $data['title'],
            'description'          => $data['description'] ?? null,
            'type'                 => $data['type'],
            'work_type'            => $data['work_type'] ?? null,
            'status'               => $data['status'],
            'assigned_to'          => $data['assigned_to'] ?? null,
            'due_date'             => $data['due_date'] ?? null,
            'requires_attachment'  => (bool)($data['requires_attachment'] ?? false),
            'related_type'         => $data['related_type'] ?? null,
            'related_id'           => $data['related_id'] ?? null,
        ];

        if ($data['status'] === 'in_progress' && !$task->started_at) {
            $updateData['started_at'] = now();
            $updateData['completed_at'] = null;
        }

        if ($data['status'] === 'done') {
            $updateData['completed_at'] = now();
            $updateData['started_at'] = $task->started_at ?: now();
        }

        if (in_array($data['status'], ['new', 'cancelled'])) {
            if ($data['status'] === 'new') {
                $updateData['started_at'] = null;
                $updateData['completed_at'] = null;
            }
        }

        $task->update($updateData);

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'تم تحديث التاسك بنجاح');
    }

    /**
     * حذف تاسك
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'تم حذف التاسك');
    }

    /**
     * صفحة "تاسكاتي"
     */
    public function myTasks(Request $request)
    {
        $status = $request->get('status');
        $workType = $request->get('work_type');

        $tasks = Task::with(['creator'])
            ->where('assigned_to', Auth::id())
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($workType, fn($q) => $q->where('work_type', $workType))
            ->orderByRaw("FIELD(status,'new','in_progress','done','cancelled')")
            ->orderByDesc('id')
            ->paginate(20);

        $statuses = $this->statusOptions();
        $workTypes = $this->workTypeOptions();

        return view('admin.sections.tasks.my', compact(
            'tasks',
            'statuses',
            'status',
            'workTypes',
            'workType'
        ));
    }

    /**
     * إضافة item جديدة داخل timeline لنفس التاسك
     * تستخدمها:
     * - الأدمن: تعليق / طلب تعديل
     * - الموظف: رد / تنفيذ / رفع ملف
     */
    public function addTimelineItem(Request $request, Task $task)
    {
        $data = $request->validate([
            'item_type'              => 'required|in:comment,request,reply,status_change,file_upload,system',
            'body'                   => 'nullable|string',
            'required_execution_at'  => 'nullable|date',
            'files'                  => 'nullable|array',
            'files.*'                => 'file|max:10240',
        ]);

        // لو المهمة تتطلب attachment والموظف بيرد بدون ملفات
        if (
            $task->requires_attachment &&
            ($data['item_type'] ?? null) === 'reply' &&
            empty($request->file('files'))
        ) {
            return back()->withInput()->with('error', 'هذه المهمة تتطلب رفع ملف مع رد الموظف.');
        }

        DB::transaction(function () use ($request, $task, $data) {
            $timelineItem = $task->timelineItems()->create([
                'item_type'              => $data['item_type'],
                'body'                   => $data['body'] ?? null,
                'status'                 => in_array($data['item_type'], ['comment', 'reply', 'file_upload', 'system'])
                    ? 'done'
                    : 'open',
                'required_execution_at'  => $data['required_execution_at'] ?? null,
                'executed_at'            => in_array($data['item_type'], ['comment', 'reply', 'file_upload', 'system'])
                    ? now()
                    : null,
                'created_by'             => Auth::id(),
                'executed_by'            => in_array($data['item_type'], ['comment', 'reply', 'file_upload', 'system'])
                    ? Auth::id()
                    : null,
            ]);

            $this->storeAttachmentsForEntity($timelineItem, $request, 'files');

            // لو الموظف بدأ يشتغل
            if (!$task->started_at) {
                $task->started_at = now();
            }

            // لو الأدمن أضاف request جديدة على مهمة كانت done، افتحها من جديد
            if (($data['item_type'] ?? null) === 'request') {
                $task->status = 'in_progress';
                $task->completed_at = null;
            } elseif ($task->status === 'new') {
                $task->status = 'in_progress';
            }

            $task->save();

            $this->syncTaskStatus($task);
        });

        return back()->with('success', 'تمت إضافة عنصر جديد داخل متابعة المهمة.');
    }

    /**
     * إنهاء عنصر من الـ timeline
     */
    public function completeTimelineItem(Task $task, TaskTimelineItem $item)
    {
        if ((int)$item->task_id !== (int)$task->id) {
            return back()->with('error', 'هذا العنصر لا يتبع نفس المهمة.');
        }

        $item->update([
            'status'      => 'done',
            'executed_at' => now(),
            'executed_by' => Auth::id(),
        ]);

        if (!$task->started_at) {
            $task->started_at = now();
            $task->save();
        }

        $this->syncTaskStatus($task);

        return back()->with('success', 'تم إنهاء هذا العنصر بنجاح.');
    }

    /**
     * إعادة فتح عنصر داخل الـ timeline
     */
    public function reopenTimelineItem(Task $task, TaskTimelineItem $item)
    {
        if ((int)$item->task_id !== (int)$task->id) {
            return back()->with('error', 'هذا العنصر لا يتبع نفس المهمة.');
        }

        $item->update([
            'status'      => 'open',
            'executed_at' => null,
            'executed_by' => null,
        ]);

        $task->update([
            'status'       => 'in_progress',
            'completed_at' => null,
            'started_at'   => $task->started_at ?: now(),
        ]);

        return back()->with('success', 'تمت إعادة فتح هذا العنصر.');
    }

    // =====================================================
    // Helpers
    // =====================================================

    private function typeOptions(): array
    {
        return [
            'buy'         => 'شراء',
            'price_check' => 'استعلام سعر',
            'quotation'   => 'عرض سعر',
            'invoice'     => 'فاتورة',
            'delivery'    => 'تسليم',
            'other'       => 'أخرى',
        ];
    }

    private function workTypeOptions(): array
    {
        return [
            'quotation' => 'إنشاء عرض سعر',
            'deal'      => 'إنشاء صفقة',
            'order'     => 'إنشاء طلبية',
            'followup'  => 'متابعة',
            'revision'  => 'مراجعة / تعديل',
            'other'     => 'أخرى',
        ];
    }

    private function statusOptions(): array
    {
        return [
            'new'         => 'جديد',
            'in_progress' => 'قيد التنفيذ',
            'done'        => 'تم',
            'cancelled'   => 'ملغي',
        ];
    }

    private function timelineItemTypeOptions(): array
    {
        return [
            'comment'       => 'تعليق',
            'request'       => 'طلب / تعديل',
            'reply'         => 'رد',
            'status_change' => 'تغيير حالة',
            'file_upload'   => 'رفع ملف',
            'system'        => 'نظام',
        ];
    }

    private function buildCreateTargetUrl(Task $task): ?string
    {
        if (!$task->work_type) {
            return null;
        }

        return match ($task->work_type) {
            'quotation' => route('admin.quotations.create', ['task_id' => $task->id]),
            'deal'      => route('admin.deals.create', ['task_id' => $task->id]),
            'order'     => route('admin.orders.create', ['task_id' => $task->id]),
            default     => null,
        };
    }

    private function storeAttachmentsForEntity($entity, Request $request, string $inputName = 'files'): void
    {
        if (!$request->hasFile($inputName)) {
            return;
        }

        foreach ($request->file($inputName) as $file) {
            if (!$file) {
                continue;
            }

            $storedPath = $file->store('task_attachments', 'public');

            Attachment::create([
                'entity_type' => get_class($entity),
                'entity_id'   => $entity->id,
                'file_path'   => $storedPath,
                'file_name'   => $file->getClientOriginalName(),
                'mime_type'   => $file->getClientMimeType(),
                'notes'       => null,
                'uploaded_by' => Auth::id(),
            ]);
        }
    }

    private function syncTaskStatus(Task $task): void
    {
        if ($task->status === 'cancelled') {
            return;
        }

        $openItems = $task->timelineItems()->where('status', 'open')->count();

        if ($openItems === 0) {
            $task->update([
                'status'       => 'done',
                'completed_at' => now(),
                'started_at'   => $task->started_at ?: now(),
            ]);
        } else {
            $task->update([
                'status'       => 'in_progress',
                'completed_at' => null,
                'started_at'   => $task->started_at ?: now(),
            ]);
        }
    }
}