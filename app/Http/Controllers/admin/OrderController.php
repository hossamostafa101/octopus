<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Customer;
use App\Models\DailyEntry;
use App\Models\Item;
use App\Models\Payment;
use App\Models\StockMovement;
use App\Models\Task;
use App\Services\DailyEntries\DailyEntryPostingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * عرض قائمة الطلبيات
     */
    public function index()
    {
        $orders = Order::with('customer')
            ->latest()
            ->paginate(20);

        return view('admin.sections.orders.index', compact('orders'));
    }

    /**
     * صفحة إنشاء طلبية
     */
    public function create()
    {
        $customers = Customer::all();
        $items = Item::all();

        return view('admin.sections.orders.create', compact('customers', 'items'));
    }

    /**
     * حفظ طلبية جديدة
     */
    
    public function store(Request $request)
{
    $data = $this->validateOrder($request);

    DB::transaction(function () use ($data, &$order) {
        $order = Order::create([
            'order_no'        => $data['order_no'] ?? $this->generateOrderNo(),
            'customer_id'     => $data['customer_id'],
            'status'          => $data['status'] ?? 'draft',
            'order_date'      => $data['order_date'],
            'is_credit'       => (bool) ($data['is_credit'] ?? 0),
            'credit_days'     => !empty($data['is_credit']) ? ($data['credit_days'] ?? null) : null,
            'due_date'        => !empty($data['is_credit']) ? ($data['due_date'] ?? null) : null,
            'po_number'       => $data['po_number'] ?? null,
            'notes'           => $data['notes'] ?? null,
            'created_by'      => Auth::id(),
            'sold_by_user_id' => $data['sold_by_user_id'] ?? Auth::id(),
        ]);

        foreach ($data['items'] as $line) {
            $payload = $this->prepareOrderLinePayload($line);
            $order->lines()->create($payload);
        }
    });

    return redirect()
        ->route('admin.orders.show', $order)
        ->with('success', 'تم إنشاء الطلبية بنجاح');
}

    public function storeX(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date'  => 'required|date',
            'items'               => 'required|array|min:1',
            'items.*.item_id'     => 'required|exists:items,id',
            'items.*.qty'         => 'required|numeric|min:0.001',
            'items.*.unit_price'  => 'required|numeric|min:0',
            'items.*.discount'    => 'nullable|numeric|min:0',
        ]);


        DB::beginTransaction();

        try {

            $order = Order::create([
                'order_no'    => 'ORD-' . time(),
                'customer_id' => $request->customer_id,
                'order_date'  => $request->order_date,
                'status'      => 'draft',
                'is_credit'   => $request->is_credit ?? 0,
                'credit_days' => $request->credit_days,
                'due_date'    => $request->due_date,
                'notes'       => $request->notes,
                'created_by'  => Auth::id(),
            ]);

            if ($request->has('items')) {
                $items = array_values(array_filter($request->items ?? [], function ($row) {
                    return !empty($row['item_id']) && isset($row['qty']) && isset($row['unit_price']);
                }));

                if (count($items) === 0) {
                    return back()->withInput()->with('error', 'لازم تضيف صنف واحد على الأقل');
                }

                foreach ($items as $line) {
                    $item = Item::findOrFail($line['item_id']);


                    $qty = (float) ($line['qty'] ?? 0);
                    $unitPrice = (float) ($line['unit_price'] ?? 0);
                    $discount = (float) ($line['discount'] ?? 0);
                    $vatPercent = (float) ($line['vat_percent'] ?? 14);

                    $subtotal = max(0, ($qty * $unitPrice) - $discount);
                    $vatAmount = $subtotal * ($vatPercent / 100);
                    $lineTotal = $subtotal + $vatAmount;


                    // $qty = (float) $line['qty'];
                    // $price = (float) $line['unit_price'];
                    // $discount = isset($line['discount']) ? (float) $line['discount'] : 0;

                    $lineTotal = ($qty * $unitPrice) - $discount;

                    // $order->lines()->create([
                    //     'item_id'       => $item->id,
                    //     'qty'           => $qty,
                    //     'unit_price'    => $price,
                    //     'discount'      => $discount,
                    //     'cost_snapshot' => (float)($item->avg_cost ?? 0),
                    //     'line_total'    => $lineTotal,
                    // ]);


                    $order->lines()->create([
                        'item_id' => $line['item_id'],
                        'qty' => $qty,
                        'unit_price' => $unitPrice,
                        'discount' => $discount,
                        'vat_percent' => $vatPercent,
                        'vat_amount' => $vatAmount,
                        'subtotal' => $subtotal,
                        'line_total' => $lineTotal,
                        'cost_snapshot' => $line['cost_snapshot'] ?? 0,

                        'expected_cost' => $line['expected_cost'] ?? null,
                        'expected_sell_price' => $line['expected_sell_price'] ?? null,
                        'approved_cost' => $line['approved_cost'] ?? null,
                        'approved_sell_price' => $line['approved_sell_price'] ?? null,
                    ]);
                }
            }
            $this->syncDailySaleEntry($order);

            DB::commit();

            return redirect()
                ->route('admin.orders.index')
                ->with('success', 'تم إنشاء الطلبية بنجاح');
        } catch (\Exception $e) {

            DB::rollback();

            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * عرض تفاصيل طلبية
     */



    public function show(Order $order)
    {
        $order->load([
            'customer',
            'lines.item',
            'expenses.item',
            'expenses.account',
            'dailyEntries.items.item',
            'dailyEntries.account',
            'dailyEntries.customer',
            'dailyEntries.supplier',
            'soldBy',
            'creator',
        ]);

        $tasks = Task::with(['assignee', 'creator'])
            ->where('related_type', 'order')
            ->where('related_id', $order->id)
            ->orderByRaw("FIELD(status,'new','in_progress','done','cancelled')")
            ->orderByDesc('id')
            ->get();

        $dailyEntries = $order->dailyEntries
            ->sortByDesc('entry_date')
            ->values();

        $dailyEntryIds = $dailyEntries->pluck('id')->all();

        $stockMovements = StockMovement::with('item')
            ->where(function ($q) use ($order, $dailyEntryIds) {
                $q->where(function ($q2) use ($order) {
                    $q2->where('source_type', 'order')
                        ->where('source_id', $order->id);
                });

                if (!empty($dailyEntryIds)) {
                    $q->orWhere(function ($q3) use ($dailyEntryIds) {
                        $q3->where('source_type', 'daily_entry')
                            ->whereIn('source_id', $dailyEntryIds);
                    });
                }
            })
            ->orderByDesc('movement_date')
            ->orderByDesc('id')
            ->get();

        $purchases = $dailyEntries->where('kind', 'purchase');
        $sales = $dailyEntries->where('kind', 'sale');
        $collections = $dailyEntries->whereIn('kind', ['sale_collection', 'customer_payment']);
        $supplierPayments = $dailyEntries->where('kind', 'supplier_payment');
        $dailyExpenses = $dailyEntries->where('kind', 'expense');

        $summary = [
            'order_sales_total' => (float) $order->lines->sum('line_total'),
            'daily_sales_total' => (float) $sales->sum('total_amount'),
            'purchases_total' => (float) $purchases->sum('total_amount'),
            'order_expenses_total' => (float) $order->expenses->sum('amount'),
            'daily_expenses_total' => (float) $dailyExpenses->sum('total_amount'),
            'collections_total' => (float) $collections->sum('total_amount'),
            'supplier_payments_total' => (float) $supplierPayments->sum('total_amount'),
            'remaining_to_collect' => max(
                0,
                (float) $sales->sum('total_amount') - (float) $collections->sum('total_amount')
            ),
            'estimated_profit' =>
            (float) $sales->sum('total_amount')
                - (float) $purchases->sum('total_amount')
                - (float) $order->expenses->sum('amount')
                - (float) $dailyExpenses->sum('total_amount'),
        ];


        $quotation = \App\Models\Quotation::where('order_id', $order->id)
    ->latest()
    ->first();

        return view('admin.sections.orders.show', compact(
            'order',
            'tasks',
            'dailyEntries',
            'stockMovements',
            'purchases',
            'sales',
            'collections',
            'supplierPayments',
            'dailyExpenses',
            'summary',
    'quotation'
        ));
    }
    public function showXX(Order $order)
    {
        $order->load([
            'customer',
            'lines.item',
            'expenses.item',
            'expenses.account',
            'dailyEntries.items.item',
            'dailyEntries.account',
            'dailyEntries.customer',
            'dailyEntries.supplier',
            'soldBy',
            'creator',
        ]);

        $tasks = \App\Models\Task::with('assignee')
            ->where('related_type', 'order')
            ->where('related_id', $order->id)
            ->orderByDesc('id')
            ->get();

        $stockMovements = \App\Models\StockMovement::query()
            ->where(function ($q) use ($order) {
                $q->where('source_type', 'order')
                    ->where('source_id', $order->id);
            })
            ->orWhereHas('dailyEntry', function ($q) use ($order) {
                $q->where('order_id', $order->id);
            })
            ->orderByDesc('movement_date')
            ->get();

        $dailyEntries = $order->dailyEntries()
            ->with(['account', 'customer', 'supplier'])
            ->orderByDesc('entry_date')
            ->get();

        $purchases = $dailyEntries->where('kind', 'purchase');
        $sales = $dailyEntries->where('kind', 'sale');
        $collections = $dailyEntries->whereIn('kind', ['sale_collection', 'customer_payment']);
        $supplierPayments = $dailyEntries->where('kind', 'supplier_payment');
        $dailyExpenses = $dailyEntries->where('kind', 'expense');

        $summary = [
            'order_sales_total' => (float) $order->lines->sum('line_total'),

            'daily_sales_total' => (float) $sales->sum('total_amount'),
            'purchases_total' => (float) $purchases->sum('total_amount'),
            'order_expenses_total' => (float) $order->expenses->sum('amount'),
            'daily_expenses_total' => (float) $dailyExpenses->sum('total_amount'),
            'collections_total' => (float) $collections->sum('total_amount'),
            'supplier_payments_total' => (float) $supplierPayments->sum('total_amount'),

            'remaining_to_collect' => max(
                0,
                (float) $sales->sum('total_amount') - (float) $collections->sum('total_amount')
            ),

            'estimated_profit' =>
            (float) $sales->sum('total_amount')
                - (float) $purchases->sum('total_amount')
                - (float) $order->expenses->sum('amount')
                - (float) $dailyExpenses->sum('total_amount'),
        ];

        return view('admin.sections.orders.show', compact(
            'order',
            'tasks',
            'stockMovements',
            'dailyEntries',
            'purchases',
            'sales',
            'collections',
            'supplierPayments',
            'dailyExpenses',
            'summary'
        ));
    }
    public function showX(Order $order)
    {
        $order->load('customer', 'lines.item',  'expenses.account', 'dailyEntries',);

        $tasks = Task::with(['assignee', 'creator'])
            ->where('related_type', 'order')
            ->where('related_id', $order->id)
            ->orderByRaw("FIELD(status,'new','in_progress','done','cancelled')")
            ->orderByDesc('id')
            ->get();

        $stockMovements = $order->stockMovements()->with('item')->orderByDesc('id')->get();


        $totalPayments = Payment::totalAmountForOrder($order->id);


        return view('admin.sections.orders.show', compact('order', 'tasks'));
    }

    /**
     * صفحة تعديل
     */
    public function edit(Order $order)
    {
        $customers = Customer::all();
        $items = Item::all();

        $order->load('lines');
        // $order->load('lines.item');

        return view('admin.sections.orders.edit', compact('order', 'customers', 'items'));
    }

    /**
     * تحديث طلبية
     */
    public function update(Request $request, Order $order)
{
    $data = $this->validateOrder($request, $order->id);

    DB::transaction(function () use ($data, $order) {
        $order->update([
            'customer_id'     => $data['customer_id'],
            'status'          => $data['status'] ?? $order->status,
            'order_date'      => $data['order_date'],
            'is_credit'       => (bool) ($data['is_credit'] ?? 0),
            'credit_days'     => !empty($data['is_credit']) ? ($data['credit_days'] ?? null) : null,
            'due_date'        => !empty($data['is_credit']) ? ($data['due_date'] ?? null) : null,
            'po_number'       => $data['po_number'] ?? null,
            'notes'           => $data['notes'] ?? null,
            'sold_by_user_id' => $data['sold_by_user_id'] ?? $order->sold_by_user_id,
        ]);

        $keptLineIds = [];

        foreach ($data['items'] as $line) {
            $payload = $this->prepareOrderLinePayload($line);

            if (!empty($line['id'])) {
                $orderLine = $order->lines()
                    ->where('id', $line['id'])
                    ->first();

                if (!$orderLine) {
                    throw ValidationException::withMessages([
                        'items' => 'يوجد بند غير تابع لهذه الطلبية.',
                    ]);
                }

                $orderLine->update($payload);
                $keptLineIds[] = $orderLine->id;
            } else {
                $newLine = $order->lines()->create($payload);
                $keptLineIds[] = $newLine->id;
            }
        }

        $linesToDelete = $order->lines()
            ->whereNotIn('id', $keptLineIds)
            ->get();

        foreach ($linesToDelete as $lineToDelete) {
            if ($lineToDelete->dailyEntryItems()->exists()) {
                throw ValidationException::withMessages([
                    'items' => 'لا يمكن حذف صنف من الطلبية لأنه مستخدم في حركات يومية بالفعل.',
                ]);
            }

            $lineToDelete->delete();
        }
    });

    return redirect()
        ->route('admin.orders.show', $order)
        ->with('success', 'تم تعديل الطلبية بنجاح');
}
    public function updateX(Request $request, Order $order)
    {
        $order->update([
            'customer_id' => $request->customer_id,
            'order_date'  => $request->order_date,
            'is_credit'   => $request->is_credit ?? 0,
            'credit_days' => $request->credit_days,
            'due_date'    => $request->due_date,
            'notes'       => $request->notes,
        ]);
        $this->syncDailySaleEntry($order);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'تم تحديث الطلبية');
    }



    protected function validateOrder(Request $request, ?int $orderId = null): array
{
    return $request->validate([
        'order_no' => [
            'nullable',
            'string',
            'max:100',
            'unique:orders,order_no,' . ($orderId ?? 'NULL') . ',id',
        ],

        'customer_id' => ['required', 'integer', 'exists:customers,id'],
        'status' => ['nullable', 'string', 'max:50'],
        'order_date' => ['required', 'date'],

        'is_credit' => ['nullable', 'boolean'],
        'credit_days' => ['nullable', 'integer', 'min:1'],
        'due_date' => ['nullable', 'date'],

        'po_number' => ['nullable', 'string', 'max:100'],
        'notes' => ['nullable', 'string'],
        'sold_by_user_id' => ['nullable', 'integer', 'exists:users,id'],

        'items' => ['required', 'array', 'min:1'],
        'items.*.id' => ['nullable', 'integer', 'exists:order_lines,id'],
        'items.*.item_id' => ['required', 'integer', 'exists:items,id'],
        'items.*.qty' => ['required', 'numeric', 'min:0.001'],
        'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        'items.*.discount' => ['nullable', 'numeric', 'min:0'],
        'items.*.vat_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],

        'items.*.expected_cost' => ['nullable', 'numeric', 'min:0'],
        'items.*.expected_sell_price' => ['nullable', 'numeric', 'min:0'],
        'items.*.approved_cost' => ['nullable', 'numeric', 'min:0'],
        'items.*.approved_sell_price' => ['nullable', 'numeric', 'min:0'],
    ]);
}




protected function prepareOrderLinePayload(array $line): array
{
    $qty = (float) ($line['qty'] ?? 0);
    $unitPrice = (float) ($line['unit_price'] ?? 0);
    $discount = (float) ($line['discount'] ?? 0);
    $vatPercent = (float) ($line['vat_percent'] ?? 14);

    $subtotal = max(0, ($qty * $unitPrice) - $discount);
    $vatAmount = $subtotal * ($vatPercent / 100);
    $lineTotal = $subtotal + $vatAmount;

    return [
        'item_id' => $line['item_id'],
        'qty' => $qty,
        'unit_price' => $unitPrice,
        'discount' => $discount,

        'subtotal' => $subtotal,
        'vat_percent' => $vatPercent,
        'vat_amount' => $vatAmount,
        'line_total' => $lineTotal,

        'cost_snapshot' => (float) ($line['approved_cost'] ?? $line['expected_cost'] ?? 0),

        'expected_cost' => $line['expected_cost'] ?? null,
        'expected_sell_price' => $line['expected_sell_price'] ?? $unitPrice,
        'approved_cost' => $line['approved_cost'] ?? null,
        'approved_sell_price' => $line['approved_sell_price'] ?? $unitPrice,
    ];
}
protected function generateOrderNo(): string
{
    $nextId = ((int) Order::max('id')) + 1;

    return 'ORD-' . str_pad((string) $nextId, 5, '0', STR_PAD_LEFT);
}
    /**
     * حذف طلبية
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'تم حذف الطلبية');
    }

    /**
     * صفحة ربح الطلبية
     */
    public function profit(Order $order)
    {
        $order->load('lines', 'expenses');

        // فترة الشهر الخاص بالطلبية
        $from = date('Y-m-01', strtotime($order->order_date));
        $to   = date('Y-m-t', strtotime($order->order_date));

        // إجمالي مبيعات الشهر
        $salesTotal = (float) DB::table('orders')
            ->join('order_lines', 'order_lines.order_id', '=', 'orders.id')
            ->whereBetween('orders.order_date', [$from, $to])
            ->selectRaw('COALESCE(SUM(order_lines.line_total),0) as total')
            ->value('total');

        // إجمالي مصروفات عامة الشهر
        $overheadTotal = (float) DB::table('daily_entries')
            ->whereBetween('entry_date', [$from, $to])
            ->whereNull('order_id')
            ->where('kind', 'expense')
            ->selectRaw('COALESCE(SUM(amount),0) as total')
            ->value('total');

        $overheadRate = $salesTotal > 0 ? ($overheadTotal / $salesTotal) : 0;

        // نصيب الطلبية من المصروفات العامة = نسبة * مبيعات الطلبية
        $overheadAllocated = $overheadRate * (float) $order->sales_total;

        // صافي الربح بعد تحميل المصروفات العامة
        $profitAfterOverhead = (float) $order->profit - $overheadAllocated;

        return view('admin.sections.orders.profit', compact(
            'order',
            'from',
            'to',
            'overheadTotal',
            'overheadRate',
            'overheadAllocated',
            'profitAfterOverhead'
        ));
    }





    private function syncDailySaleEntry(Order $order): void
    {
        $order->loadMissing('customer', 'lines');

        $salesTotal = (float) $order->lines->sum('line_total');

        if ($salesTotal <= 0) {
            return;
        }

        $entry = DailyEntry::where('order_id', $order->id)
            ->where('kind', 'sale')
            ->first();

        $payload = [
            'order_id'          => $order->id,
            'customer_id'       => $order->customer_id,
            'entry_date'        => $order->order_date,
            'kind'              => 'sale',
            'description'       => 'بيع - ' . ($order->order_no ?? ''),
            'amount'            => $salesTotal,
            'vat_amount'        => 0,
            'total_amount'      => $salesTotal,
            'payment_method'    => $order->is_credit ? 'credit' : 'cash',
            'is_credit'         => (int) $order->is_credit,
            'credit_days'       => $order->credit_days,
            'due_date'          => $order->due_date,
            'po_number'         => $order->po_number,
            'invoice_status'    => empty($order->po_number) ? 'pending_invoice' : 'invoiced',
            'collection_status' => $order->is_credit ? 'pending' : 'collected',
            'is_collected'      => $order->is_credit ? 0 : 1,
            'collected_at'      => $order->is_credit ? null : $order->order_date,
            'notes'             => $order->notes,
            'created_by'        => $order->created_by,
        ];

        if ($entry) {
            $entry->update($payload);
        } else {
            $entry = DailyEntry::create($payload);
        }

        app(\App\Services\DailyEntries\DailyEntryPostingService::class)
            ->post($entry->fresh());
    }
    private function syncDailySaleEntryX(Order $order): void
    {
        // احسب إجمالي البيع من سطور الطلبية
        $order->loadMissing('customer', 'lines');

        $salesTotal = (float) $order->lines->sum('line_total');

        // لو مفيش بنود، مفيش قيد
        if ($salesTotal <= 0) return;

        // ✅ منع التكرار: سطر واحد بيع لكل طلبية
        $entry = DailyEntry::where('order_id', $order->id)
            ->where('kind', 'sale')
            ->first();

        $payload = [
            'order_id'     => $order->id,
            'entry_date'   => $order->order_date,              // ✅ الإلزامي
            'description'  => 'بيع - ' . ($order->order_no ?? ''),
            'amount'       => $salesTotal,
            'vat_amount'   => 0,
            'kind'           => 'sale', // ✅ لازم

            'payment_method' => $order->is_credit ? 'credit' : 'cash',
            'is_credit'    => (int)$order->is_credit,
            'due_date'     => $order->due_date,
            'notes'        => $order->notes,
        ];

        if ($entry) {
            $entry->update($payload);
        } else {
            DailyEntry::create($payload);
        }
    }


    /**
     * تسليم الطلبية = خصم مخزون مرة واحدة
     */
    public function deliver(Order $order)
    {
        $order->loadMissing('lines');

        try {
            DB::beginTransaction();

            // 1) خصم مخزون مرة واحدة فقط
            $this->syncStockForOrder($order);

            // 2) تحديث الحالة (اختياري لكن مفيد)
            $order->status = 'delivered';
            $order->save();

            DB::commit();

            return redirect()
                ->route('admin.orders.show', $order->id)
                ->with('success', 'تم تسليم الطلبية وخصم المخزون بنجاح');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()
                ->route('admin.orders.show', $order->id)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * خصم المخزون للطلبية (منع التكرار + منع البيع لو غير متوفر)
     */
    private function syncStockForOrder(Order $order): void
    {
        // منع تكرار الخصم لنفس الطلبية
        $already = StockMovement::where('source_type', 'order')
            ->where('source_id', $order->id)
            ->where('type', 'sale_out')
            ->exists();

        if ($already) {
            throw new \Exception('تم خصم المخزون لهذه الطلبية من قبل');
        }

        // احسب الرصيد الحالي لكل صنف مرة واحدة
        $itemIds = $order->lines->pluck('item_id')->unique()->values()->all();

        $balances = StockMovement::query()
            ->whereIn('item_id', $itemIds)
            ->selectRaw('item_id, COALESCE(SUM(qty_in),0) as in_sum, COALESCE(SUM(qty_out),0) as out_sum')
            ->groupBy('item_id')
            ->get()
            ->keyBy('item_id');

        // تحقق من توفر الكمية لكل بند
        foreach ($order->lines as $line) {
            $b = $balances[$line->item_id] ?? null;
            $in = (float)($b->in_sum ?? 0);
            $out = (float)($b->out_sum ?? 0);
            $available = $in - $out;

            if ($available < (float)$line->qty) {
                throw new \Exception("المخزون غير كافٍ للصنف ID={$line->item_id} (المتاح: {$available}, المطلوب: {$line->qty})");
            }
        }

        // خصم المخزون (sale_out)
        foreach ($order->lines as $line) {
            StockMovement::create([
                'item_id'       => $line->item_id,
                'movement_date' => $order->order_date,     // أو تاريخ التسليم لو عندك
                'type'          => 'sale_out',
                'qty_in'        => 0,
                'qty_out'       => (float)$line->qty,
                'unit_cost'     => (float)($line->cost_snapshot ?? 0),
                'source_type'   => 'order',
                'source_id'     => $order->id,
                'notes'         => 'خروج مخزون - ' . ($order->order_no ?? ''),
                'created_by'    => Auth::id(),
            ]);
        }
    }



    public function createSaleEntry(Order $order)
{
    $order->load(['customer', 'lines.item']);

    if ($order->lines->isEmpty()) {
        return redirect()
            ->route('admin.orders.show', $order)
            ->with('error', 'لا يمكن إنشاء فاتورة بيع لأن الطلبية لا تحتوي على أصناف.');
    }

    $existingSale = DailyEntry::where('order_id', $order->id)
        ->where('kind', 'sale')
        ->first();

    if ($existingSale) {
        return redirect()
            ->route('admin.orders.show', $order)
            ->with('error', 'يوجد بالفعل فاتورة بيع مرتبطة بهذه الطلبية.');
    }

    $amount = (float) $order->lines->sum('subtotal');
    $vatAmount = (float) $order->lines->sum('vat_amount');
    $totalAmount = (float) $order->lines->sum('line_total');

    DB::transaction(function () use ($order, $amount, $vatAmount, $totalAmount, &$dailyEntry) {
        $dailyEntry = DailyEntry::create([
            'order_id'          => $order->id,
            'entry_date'        => now()->toDateString(),
            'kind'              => 'sale',
            'reference'         => $order->po_number,
            'customer_id'       => $order->customer_id,
            'supplier_id'       => null,
            'account_id'        => null,

            'description'       => 'فاتورة بيع للطلبية ' . $order->order_no,

            'amount'            => $amount,
            'tax_amount'        => $vatAmount,
            'tax_amount'        => $vatAmount,
            'total_amount'      => $totalAmount,

            'payment_method'    => $order->is_credit ? 'credit' : 'cash',
            'is_credit'         => (int) $order->is_credit,
            'credit_days'       => $order->is_credit ? $order->credit_days : null,
            'due_date'          => $order->is_credit ? $order->due_date : null,

            'collection_status' => $order->is_credit ? 'pending' : 'collected',
            'is_collected'      => $order->is_credit ? 0 : 1,
            'collected_at'      => $order->is_credit ? null : now()->toDateString(),

            'invoice_status'    => 'invoiced',
            'po_number'         => $order->po_number,

            'created_by'        => Auth::id(),
        ]);

        foreach ($order->lines as $line) {
            $dailyEntry->items()->create([
                'order_line_id' => $line->id,
                'item_id'       => $line->item_id,
                'description'   => $line->item->name ?? null,
                'quantity'      => $line->qty,
                'unit_price'    => $line->unit_price,
                'tax_percent'   => $line->vat_percent ?? 0,
                'tax_amount'    => $line->vat_amount ?? 0,
                'line_total'    => $line->line_total,
            ]);
        }

        app(DailyEntryPostingService::class)
            ->post($dailyEntry->fresh());

        $order->update([
            'status' => 'invoiced',
        ]);
    });

    return redirect()
        ->route('admin.orders.show', $order)
        ->with('success', 'تم إنشاء فاتورة البيع من الطلبية بنجاح.');
}



public function createCollectionEntry(Order $order)
{
    $saleEntry = DailyEntry::where('order_id', $order->id)
        ->where('kind', 'sale')
        ->first();

    if (!$saleEntry) {
        return redirect()
            ->route('admin.orders.show', $order)
            ->with('error', 'لا يمكن التحصيل قبل إنشاء فاتورة بيع للطلبية.');
    }

    $alreadyCollected = DailyEntry::where('order_id', $order->id)
        ->where('kind', 'sale_collection')
        ->sum('total_amount');

    $remaining = (float) $saleEntry->total_amount - (float) $alreadyCollected;

    if ($remaining <= 0) {
        return redirect()
            ->route('admin.orders.show', $order)
            ->with('error', 'تم تحصيل قيمة الطلبية بالكامل بالفعل.');
    }

    return redirect()->route('admin.daily_entries.create', [
        'order_id' => $order->id,
        'kind' => 'sale_collection',
        'amount' => $remaining,
    ]);
}



}
