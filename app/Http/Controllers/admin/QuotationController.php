<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Models\QuotationLine;
use App\Models\PriceApproval;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Order;
use App\Models\StockMovement;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string)$request->get('q', ''));
        $status = $request->get('status');
        $customerId = $request->get('customer_id');

        $quotations = Quotation::with(['customer', 'quotedBy'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where('quote_no', 'like', "%{$q}%")
                      ->orWhere('notes', 'like', "%{$q}%");
            })
            ->when($status, fn($query) => $query->where('status', $status))
            ->when($customerId, fn($query) => $query->where('customer_id', $customerId))
            ->orderByDesc('quote_date')
            ->orderByDesc('id')
            ->paginate(20);

        $customers = Customer::select(['id','name'])->orderBy('name')->get();

        $statuses = [
            'draft'     => 'مسودة',
            'sent'      => 'مرسل',
            'approved'  => 'موافق عليه',
            'rejected'  => 'مرفوض',
            'converted' => 'محول لطلبية',
        ];

        return view('admin.sections.quotations.index', compact('quotations','customers','statuses','q','status','customerId'));
    }



public function create(Request $request)
{
    $customers = Customer::orderBy('name')->get();

    $items = Item::query()
        ->orderBy('name')
        ->get()
        ->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'avg_cost' => (float) ($item->avg_cost ?? 0),
                'min_sale_price' => (float) ($item->min_sale_price ?? 0),
                'default_sale_price' => (float) ($item->default_sale_price ?? 0),
                'vat_percent' => (float) ($item->vat_percent ?? 14),
            ];
        })
        ->values();

    $stockMap = []; // سيب الموجود عندك لو بتحسبه بالفعل

    $selectedOrder = null;

    if ($request->filled('order_id')) {
        $selectedOrder = Order::with(['customer', 'lines.item'])
            ->findOrFail($request->order_id);
    }

    return view('admin.sections.quotations.create', compact(
        'customers',
        'items',
        'stockMap',
        'selectedOrder'
    ));
}
    public function createXX(Request $request)
{
    $customers = Customer::select(['id','name'])->orderBy('name')->get();
    $items = Item::select(['id','name','avg_cost','min_sale_price','default_sale_price','minimum_qty'])->orderBy('name')->get();
    $users = User::select(['id','name'])->orderBy('name')->get();

    $stockMap = $this->stockBalancesForItemIds($items->pluck('id')->all());

    $task = null;
    $defaultQuotedBy = null;

    if ($request->filled('task_id')) {
        $task = Task::find($request->task_id);
        $defaultQuotedBy = $task?->assigned_to;
    }

    return view('admin.sections.quotations.create', compact(
        'customers',
        'items',
        'stockMap',
        'users',
        'task',
        'defaultQuotedBy'
    ));
}

    public function createX()
    {
        $customers = Customer::select(['id','name'])->orderBy('name')->get();
        $items = Item::select(['id','name','avg_cost','min_sale_price','default_sale_price','minimum_qty'])->orderBy('name')->get();

        // خريطة أرصدة المخزون لكل صنف (للعرض في Blade)
        $stockMap = $this->stockBalancesForItemIds($items->pluck('id')->all());

        return view('admin.sections.quotations.create', compact('customers','items','stockMap'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'quote_date'  => 'required|date',
            'valid_until' => 'nullable|date',
            'notes'       => 'nullable|string',

            // 'quoted_by_user_id' => 'nullable|exists:users,id',
'task_id'           => 'nullable|exists:tasks,id',


            'lines'               => 'required|array|min:1',
            'lines.*.item_id'     => 'required|exists:items,id',
            'lines.*.qty'         => 'required|numeric|min:0.001',
            'lines.*.unit_price'  => 'required|numeric|min:0',
            'lines.*.discount'    => 'nullable|numeric|min:0',
            'lines.*.direct_cost' => 'nullable|numeric|min:0',

            'order_id' => ['nullable', 'integer', 'exists:orders,id'],
'lines.*.order_line_id' => ['nullable', 'integer', 'exists:order_lines,id'],
        ]);

        // فلترة الصفوف الفاضية
        $lines = array_values(array_filter($request->lines ?? [], function ($row) {
            return !empty($row['item_id']) && isset($row['qty']) && isset($row['unit_price']);
        }));

        if (count($lines) === 0) {
            return back()->withInput()->with('error', 'لازم تضيف صنف واحد على الأقل');
        }

        DB::beginTransaction();

        try {
            $quoteNo = 'Q-' . time();

            $task = $request->filled('task_id') ? Task::find($request->task_id) : null;

$quotedByUserId = $request->quoted_by_user_id
    ?: $task?->assigned_to
    ?: null;
    
            $quotation = Quotation::create([

    'order_id' => $data['order_id'] ?? null,
                'quote_no'    => $quoteNo,
                'customer_id' => $request->customer_id,
                'quote_date'  => $request->quote_date,
                'valid_until' => $request->valid_until,
                'status'      => 'draft',
                'notes'       => $request->notes,
    // 'quoted_by_user_id'  => $quotedByUserId,
    'quoted_by_user_id' => Auth::id(),
                'created_by'  => Auth::id(),
            ]);

            if (!empty($data['order_id'])) {
    return redirect()
        ->route('admin.orders.show', $data['order_id'])
        ->with('success', 'تم إنشاء عرض السعر وربطه بالطلبية بنجاح');
}

            $items = Item::whereIn('id', collect($lines)->pluck('item_id')->all())
                ->get()
                ->keyBy('id');

            foreach ($lines as $row) {
                $item = $items[(int)$row['item_id']];

                $qty = (float)$row['qty'];
                $unitPrice = (float)$row['unit_price'];
                $discount = isset($row['discount']) ? (float)$row['discount'] : 0.0;
                $directCost = isset($row['direct_cost']) ? (float)$row['direct_cost'] : 0.0;

                $costSnapshot = (float)($item->avg_cost ?? 0);

                $lineTotal = ($qty * $unitPrice) - $discount;

                $line = QuotationLine::create([
                    'quotation_id'  => $quotation->id,
                    'item_id'       => $item->id,
                    'qty'           => $qty,
                    'unit_price'    => $unitPrice,
                    'discount'      => $discount,
                    'direct_cost'   => $directCost,
                    'cost_snapshot' => $costSnapshot,
                    'line_total'    => $lineTotal,
                ]);

                // ✅ قاعدة الحد الأدنى: لا ننزل تحت التكلفة/الحد الأدنى إلا بموافقة
                $minAllowed = $this->minAllowedPrice($line, $item);
                if ($unitPrice < $minAllowed) {
                    if (!$this->userCanBypassMinPrice()) {
                        // أنشئ طلب موافقة تلقائيًا
                        PriceApproval::create([
                            'quotation_id'       => $quotation->id,
                            'quotation_line_id'  => $line->id,
                            'requested_price'    => $unitPrice,
                            'min_allowed_price'  => $minAllowed,
                            'status'             => 'pending',
                            'requested_by'       => Auth::id(),
                            'note'               => 'تم إنشاء طلب موافقة تلقائي لأن السعر أقل من الحد الأدنى.',
                        ]);
                    }
                }
            }

            if ($task) {
    $task->update([
        'related_type' => Quotation::class,
        'related_id'   => $quotation->id,
        'status'       => 'done',
    ]);
}

            DB::commit();

            return redirect()
                ->route('admin.quotations.show', $quotation->id)
                ->with('success', 'تم إنشاء عرض السعر بنجاح');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Quotation $quotation)
    {
        $quotation->load(['customer','quotedBy','lines.item','approvals.line.item']);

        $itemIds = $quotation->lines->pluck('item_id')->unique()->values()->all();
        $stockMap = $this->stockBalancesForItemIds($itemIds);

        $pendingApprovals = $quotation->approvals()->where('status','pending')->count();

        return view('admin.sections.quotations.show', compact('quotation','stockMap','pendingApprovals'));
    }

    public function edit(Request $request, Quotation $quotation)
{
    $quotation->load(['lines.item','customer']);

    $customers = Customer::select(['id','name'])->orderBy('name')->get();
    $items = Item::select(['id','name','avg_cost','min_sale_price','default_sale_price','minimum_qty'])->orderBy('name')->get();
    $users = User::select(['id','name'])->orderBy('name')->get();

    $itemIds = $quotation->lines->pluck('item_id')->unique()->values()->all();
    $stockMap = $this->stockBalancesForItemIds($itemIds);

    $task = null;
    if ($request->filled('task_id')) {
        $task = Task::find($request->task_id);
    }

    return view('admin.sections.quotations.edit', compact(
        'quotation',
        'customers',
        'items',
        'stockMap',
        'users',
        'task'
    ));
}

    public function editX(Quotation $quotation)
    {
        $quotation->load(['lines.item','customer']);

        $customers = Customer::select(['id','name'])->orderBy('name')->get();
        $items = Item::select(['id','name','avg_cost','min_sale_price','default_sale_price','minimum_qty'])->orderBy('name')->get();

        $itemIds = $quotation->lines->pluck('item_id')->unique()->values()->all();
        $stockMap = $this->stockBalancesForItemIds($itemIds);

        return view('admin.sections.quotations.edit', compact('quotation','customers','items','stockMap'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'quote_date'  => 'required|date',
            'valid_until' => 'nullable|date',
            'status'      => 'required|in:draft,sent,approved,rejected,converted',
            'notes'       => 'nullable|string',

            // 'quoted_by_user_id' => 'nullable|exists:users,id',
'task_id'           => 'nullable|exists:tasks,id',

            'lines'               => 'required|array|min:1',
            'lines.*.id'          => 'nullable|numeric',
            'lines.*.item_id'     => 'required|exists:items,id',
            'lines.*.qty'         => 'required|numeric|min:0.001',
            'lines.*.unit_price'  => 'required|numeric|min:0',
            'lines.*.discount'    => 'nullable|numeric|min:0',
            'lines.*.direct_cost' => 'nullable|numeric|min:0',
        ]);

        $lines = array_values(array_filter($request->lines ?? [], function ($row) {
            return !empty($row['item_id']) && isset($row['qty']) && isset($row['unit_price']);
        }));

        if (count($lines) === 0) {
            return back()->withInput()->with('error', 'لازم تضيف صنف واحد على الأقل');
        }

        DB::beginTransaction();

        try {

        $task = $request->filled('task_id') ? Task::find($request->task_id) : null;

// $quotedByUserId = $request->quoted_by_user_id
//     ?: $task?->assigned_to
//     ?: $quotation->quoted_by_user_id;

    
            $quotation->update([
                'customer_id' => $request->customer_id,
                'quote_date'  => $request->quote_date,
                'valid_until' => $request->valid_until,
                'status'      => $request->status,
                'notes'       => $request->notes,
    // 'quoted_by_user_id'  => $quotedByUserId,
            ]);

            // حذف السطور القديمة وإعادة الإنشاء (أبسط)
            $quotation->lines()->delete();
            // حذف طلبات الموافقة القديمة (اختياري) — هنا بنمسح pending فقط
            $quotation->approvals()->where('status','pending')->delete();

            $items = Item::whereIn('id', collect($lines)->pluck('item_id')->all())
                ->get()
                ->keyBy('id');

            foreach ($lines as $row) {
                $item = $items[(int)$row['item_id']];

                $qty = (float)$row['qty'];
                $unitPrice = (float)$row['unit_price'];
                $discount = isset($row['discount']) ? (float)$row['discount'] : 0.0;
                $directCost = isset($row['direct_cost']) ? (float)$row['direct_cost'] : 0.0;

                $costSnapshot = (float)($item->avg_cost ?? 0);
                $lineTotal = ($qty * $unitPrice) - $discount;

                $line = QuotationLine::create([
                    'quotation_id'  => $quotation->id,
                    'item_id'       => $item->id,
                    'qty'           => $qty,
                    'unit_price'    => $unitPrice,
                    'discount'      => $discount,
                    'direct_cost'   => $directCost,
                    'cost_snapshot' => $costSnapshot,
                    'line_total'    => $lineTotal,
                ]);

                $minAllowed = $this->minAllowedPrice($line, $item);
                if ($unitPrice < $minAllowed && !$this->userCanBypassMinPrice()) {
                    PriceApproval::create([
                        'quotation_id'       => $quotation->id,
                        'quotation_line_id'  => $line->id,
                        'requested_price'    => $unitPrice,
                        'min_allowed_price'  => $minAllowed,
                        'status'             => 'pending',
                        'requested_by'       => Auth::id(),
                        'note'               => 'تم إنشاء طلب موافقة تلقائي لأن السعر أقل من الحد الأدنى.',
                    ]);
                }
            }

            if ($task) {
    $task->update([
        'related_type' => Quotation::class,
        'related_id'   => $quotation->id,
        'status'       => 'done',
    ]);
}

            DB::commit();

            return redirect()
                ->route('admin.quotations.show', $quotation->id)
                ->with('success', 'تم تحديث عرض السعر');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(Quotation $quotation)
    {
        // منع حذف لو اتحول لطلبية
        if ($quotation->status === 'converted') {
            return back()->with('error', 'لا يمكن حذف عرض سعر تم تحويله لطلبية');
        }

        $quotation->lines()->delete();
        $quotation->approvals()->delete();
        $quotation->delete();

        return redirect()->route('admin.quotations.index')->with('success', 'تم حذف عرض السعر');
    }

    /**
     * طلب موافقة يدوي لسطر معين
     */
    public function requestApproval(Quotation $quotation, QuotationLine $line, Request $request)
    {
        if ((int)$line->quotation_id !== (int)$quotation->id) {
            return back()->with('error', 'السطر لا يتبع هذا العرض');
        }

        $line->load('item');

        $minAllowed = $this->minAllowedPrice($line, $line->item);
        $requested = (float)$line->unit_price;

        // لو السعر أصلاً فوق الحد، مفيش داعي لموافقة
        if ($requested >= $minAllowed) {
            return back()->with('success', 'السعر أعلى من الحد الأدنى، لا تحتاج موافقة');
        }

        // لو فيه Pending already لنفس السطر
        $exists = PriceApproval::where('quotation_line_id', $line->id)
            ->where('status','pending')
            ->exists();

        if ($exists) {
            return back()->with('error', 'يوجد طلب موافقة معلّق بالفعل لهذا السطر');
        }

        PriceApproval::create([
            'quotation_id'       => $quotation->id,
            'quotation_line_id'  => $line->id,
            'requested_price'    => $requested,
            'min_allowed_price'  => $minAllowed,
            'status'             => 'pending',
            'requested_by'       => Auth::id(),
            'note'               => $request->get('note'),
        ]);

        return back()->with('success', 'تم إرسال طلب موافقة');
    }

    /**
     * تحويل عرض سعر إلى طلبية
     */
    public function convertToOrder(Quotation $quotation)
    {
        $quotation->load(['lines.item','customer']);

        if ($quotation->status === 'converted') {
            return back()->with('error', 'هذا العرض تم تحويله بالفعل');
        }

        // منع التحويل لو يوجد موافقات معلّقة
        $pending = $quotation->approvals()->where('status','pending')->count();
        if ($pending > 0) {
            return back()->with('error', 'لا يمكن التحويل: يوجد طلبات موافقة معلّقة');
        }

        DB::beginTransaction();

        try {
            // إنشاء Order
            $order = Order::create([
                'order_no'    => 'ORD-' . time(),
                'customer_id' => $quotation->customer_id,
                'order_date'  => $quotation->quote_date,
                'status'      => 'confirmed',
                'is_credit'   => 0,
                'due_date'    => null,
                'po_number'   => null,
                'notes'       => 'محول من عرض سعر: ' . $quotation->quote_no,
                'created_by'  => Auth::id(),
            ]);

            foreach ($quotation->lines as $l) {
                $order->lines()->create([
                    'item_id'       => $l->item_id,
                    'qty'           => $l->qty,
                    'unit_price'    => $l->unit_price,
                    'discount'      => $l->discount,
                    'cost_snapshot' => $l->cost_snapshot,
                    'line_total'    => $l->line_total,
                ]);
            }

            $quotation->status = 'converted';
            $quotation->save();

            DB::commit();

            return redirect()->route('admin.orders.show', $order->id)
                ->with('success', 'تم تحويل عرض السعر إلى طلبية');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // =========================
    // Helpers
    // =========================

    private function stockBalancesForItemIds(array $itemIds): array
    {
        if (count($itemIds) === 0) return [];

        $rows = DB::table('stock_movements')
            ->whereIn('item_id', $itemIds)
            ->selectRaw('item_id, COALESCE(SUM(qty_in),0) as in_sum, COALESCE(SUM(qty_out),0) as out_sum')
            ->groupBy('item_id')
            ->get();

        $map = [];
        foreach ($rows as $r) {
            $map[(int)$r->item_id] = (float)$r->in_sum - (float)$r->out_sum;
        }
        return $map;
    }

    private function minAllowedPrice(QuotationLine $line, Item $item): float
    {
        $qty = (float)$line->qty;
        $perUnitDirect = $qty > 0 ? ((float)$line->direct_cost / $qty) : 0.0;

        $costFloor = (float)$line->cost_snapshot + $perUnitDirect;
        $itemMin   = (float)($item->min_sale_price ?? 0);

        return max($costFloor, $itemMin);
    }

    private function userCanBypassMinPrice(): bool
    {
        $u = Auth::user();
        // لو عندك عمود is_admin في users
        if ($u && isset($u->is_admin)) {
            return (bool)$u->is_admin;
        }
        // لو ماعندكش، اعتبره false (يعني لازم موافقة)
        return false;
    }
}