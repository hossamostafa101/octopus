<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\DailyEntry;
use App\Models\DailyEntryItem;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Account;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderLine;
use App\Services\DailyEntries\DailyEntryPostingService;
use App\Services\Inventory\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DailyEntryController extends Controller
{
    public function index(Request $request)
    {
        $query = DailyEntry::with(['supplier', 'customer', 'account'])
            ->orderByDesc('entry_date')
            ->orderByDesc('id');

        if ($from = $request->get('from')) {
            $query->whereDate('entry_date', '>=', $from);
        }

        if ($to = $request->get('to')) {
            $query->whereDate('entry_date', '<=', $to);
        }

        if ($kind = $request->get('kind')) {
            $query->where('kind', $kind);
        }

        if ($supplierId = $request->get('supplier_id')) {
            $query->where('supplier_id', $supplierId);
        }

        if ($customerId = $request->get('customer_id')) {
            $query->where('customer_id', $customerId);
        }

        if ($accountId = $request->get('account_id')) {
            $query->where('account_id', $accountId);
        }

        if ($search = $request->get('q')) {
            $query->where(function ($q2) use ($search) {
                $q2->where('internal_ref', 'like', "%{$search}%")
                    ->orWhere('internal_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('po_number', 'like', "%{$search}%");
            });
        }

        $entries = $query->paginate(30);

        $suppliers = Supplier::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        $accounts  = Account::orderBy('name')->get();

        return view('admin.sections.daily_entries.index', compact(
            'entries',
            'suppliers',
            'customers',
            'accounts'
        ));
    }

    public function create(Request $request)
    {
        $suppliers = Supplier::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        $accounts  = Account::where('status', 'active')->orderBy('name')->get();
        $items     = Item::orderBy('name')->get();
        
        $defaultAmount = $request->get('amount');


        $orders = Order::with('customer')
            ->latest()
            ->get(['id', 'order_no', 'customer_id', 'status']);

        $selectedOrder = null;

        if ($request->filled('order_id')) {
            $selectedOrder = Order::with('customer')->find($request->order_id);
        }

        $defaultKind = $request->get('kind');

        return view('admin.sections.daily_entries.create', compact(
            'suppliers',
            'customers',
            'accounts',
            'items',
            'orders',
            'selectedOrder',
            'defaultKind',
            'defaultAmount'
        ));
    }
    public function createX()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        $accounts  = Account::where('status', 'active')->orderBy('name')->get();
        $items     = Item::orderBy('name')->get();

        return view('admin.sections.daily_entries.create', compact(
            'suppliers',
            'customers',
            'accounts',
            'items'
        ));
    }


    public function store(Request $request)
{
    $data = $this->validateEntry($request);
    $data = $this->normalizePaymentData($data);

    [$amount, $taxAmount, $preparedItems] = $this->prepareItemsAndTotals($data);

    $totalAmount = $amount + $taxAmount;
    $dailyEntry = null;

    DB::transaction(function () use ($data, $amount, $taxAmount, $totalAmount, $preparedItems, &$dailyEntry) {
        $dailyEntry = DailyEntry::create([
            'order_id'          => $data['order_id'] ?? null,
            'entry_date'        => $data['entry_date'],
            'kind'              => $data['kind'],
            'reference'         => $data['reference'] ?? null,
            'supplier_id'       => $data['supplier_id'] ?? null,
            'customer_id'       => $data['customer_id'] ?? null,
            'account_id'        => $data['account_id'] ?? null,
            'description'       => $data['description'] ?? null,

            'amount'            => $amount,
            'tax_amount'        => $taxAmount,
            'vat_amount'        => $taxAmount,
            'total_amount'      => $totalAmount,

            'payment_method'    => $data['payment_method'],
            'is_credit'         => $data['is_credit'],
            'credit_days'       => $data['credit_days'],
            'due_date'          => $data['due_date'],
            'collection_status' => $data['collection_status'],
            'is_collected'      => $data['is_collected'],
            'collected_at'      => $data['collected_at'],

            'created_by'        => Auth::id(),
        ]);

        foreach ($preparedItems as $itemData) {
            $dailyEntry->items()->create($itemData);
        }

        app(DailyEntryPostingService::class)->post($dailyEntry->fresh());

        if (!empty($data['order_id'])) {
            $order = Order::find($data['order_id']);

            if ($order) {
                app(\App\Services\Orders\OrderLineProgressService::class)
                    ->recalculateOrder($order);
            }
        }
    });

    if (!empty($data['order_id'])) {
        return redirect()
            ->route('admin.orders.show', $data['order_id'])
            ->with('success', 'تم تسجيل الحركة وربطها بالطلبية بنجاح');
    }

    return redirect()
        ->route('admin.daily_entries.index')
        ->with('success', 'تم تسجيل الحركة في اليومية بنجاح');
}
    public function storeX(Request $request)
    {
        $data = $this->validateEntry($request);
        $data = $this->normalizePaymentData($data);

        DB::transaction(function () use ($data) {

            $itemsData  = $data['items'] ?? [];
            $amount     = 0;
            $taxAmount  = 0;

            foreach ($itemsData as $line) {
                if (!isset($line['item_id']) || !$line['item_id']) {
                    continue;
                }

                $qty       = (float)($line['quantity'] ?? 0);
                $unitPrice = (float)($line['unit_price'] ?? 0);

                if ($qty <= 0 || $unitPrice < 0) {
                    continue;
                }

                $itemModel = Item::find($line['item_id']);
                $defaultVat = (float)($itemModel->vat_percent ?? 14);
                $canEditVat = Auth::user()?->can('edit_vat_percentage');

                $taxPercent = $canEditVat
                    ? (float)($line['tax_percent'] ?? $defaultVat)
                    : $defaultVat;

                $lineBase = $qty * $unitPrice;
                $lineTax  = $taxPercent > 0 ? ($lineBase * $taxPercent / 100) : 0;

                $amount    += $lineBase;
                $taxAmount += $lineTax;
            }

            $totalAmount = $amount + $taxAmount;

            $dailyEntry = DailyEntry::create([
                'entry_date'         => $data['entry_date'],
                'kind'               => $data['kind'],
                'reference'          => $data['reference'] ?? null,
                'supplier_id'        => $data['supplier_id'] ?? null,
                'customer_id'        => $data['customer_id'] ?? null,
                'account_id'         => $data['account_id'] ?? null,
                'description'        => $data['description'] ?? null,
                'amount'             => $amount,
                'tax_amount'         => $taxAmount,
                'total_amount'       => $totalAmount,

                // الجديد
                'payment_method'     => $data['payment_method'],
                'is_credit'          => $data['is_credit'],
                'credit_days'        => $data['credit_days'],
                'due_date'           => $data['due_date'],
                'collection_status'  => $data['collection_status'],
                'is_collected'       => $data['is_collected'],
                'collected_at'       => $data['collected_at'],

                'created_by'         => Auth::id(),


                'order_id' => $data['order_id'] ?? null,
            ]);

            foreach ($itemsData as $line) {
                if (!isset($line['item_id']) || !$line['item_id']) {
                    continue;
                }

                $qty       = (float)($line['quantity'] ?? 0);
                $unitPrice = (float)($line['unit_price'] ?? 0);

                if ($qty <= 0 || $unitPrice < 0) {
                    continue;
                }

                $itemModel = Item::find($line['item_id']);
                $defaultVat = (float)($itemModel->vat_percent ?? 14);
                $canEditVat = Auth::user()?->can('edit_vat_percentage');

                $taxPercent = $canEditVat
                    ? (float)($line['tax_percent'] ?? $defaultVat)
                    : $defaultVat;

                $lineBase  = $qty * $unitPrice;
                $lineTax   = $taxPercent > 0 ? ($lineBase * $taxPercent / 100) : 0;
                $lineTotal = $lineBase + $lineTax;

                DailyEntryItem::create([
                    'daily_entry_id' => $dailyEntry->id,
                    'item_id'        => $line['item_id'],
                    'description'    => $line['description'] ?? null,
                    'quantity'            => $qty,
                    'unit_price'     => $unitPrice,
                    'tax_percent'    => $taxPercent,
                    'line_total'     => $lineTotal,
                ]);
            }

            // inventory
            app(DailyEntryPostingService::class)
                ->post($dailyEntry);

                if (!empty($data['order_id']) && $order = \App\Models\Order::find($data['order_id'])) {
    app(\App\Services\Orders\OrderLineProgressService::class)
        ->recalculateOrder($order);
}
            // ملاحظة:
            // لو payment_method = credit
            // لا تسجل حركة بنك/خزنة الآن
            // البنك أو الخزنة يتحركوا لاحقًا عند customer_payment أو supplier_payment
        });



        if (!empty($data['order_id'])) {
            return redirect()
                ->route('admin.orders.show', $data['order_id'])
                ->with('success', 'تم تسجيل الحركة وربطها بالطلبية بنجاح');
        }

        return redirect()
            ->route('admin.daily_entries.index')
            ->with('success', 'تم تسجيل الحركة في اليومية بنجاح');
        // return redirect()
        //     ->route('admin.daily_entries.index')
        //     ->with('success', 'تم تسجيل الحركة في اليومية بنجاح');
    }


    public function show(DailyEntry $dailyEntry)
    {
        $dailyEntry->load(['supplier', 'customer', 'account', 'items.item']);
        return view('admin.sections.daily_entries.show', compact('dailyEntry'));
    }

    public function edit(DailyEntry $dailyEntry)
    {
        $dailyEntry->load(['items.item', 'supplier', 'customer', 'account']);

        $suppliers = Supplier::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        $accounts  = Account::where('status', 'active')->orderBy('name')->get();
        $items     = Item::orderBy('name')->get();

        return view('admin.sections.daily_entries.edit', compact(
            'dailyEntry',
            'suppliers',
            'customers',
            'accounts',
            'items'
        ));
    }



    public function update(Request $request, DailyEntry $dailyEntry)
{
    $oldAccountId  = $dailyEntry->account_id;
    $oldCustomerId = $dailyEntry->customer_id;
    $oldSupplierId = $dailyEntry->supplier_id;
    $oldOrderId    = $dailyEntry->order_id;

    $data = $this->validateEntry($request);
    $data = $this->normalizePaymentData($data);

    [$amount, $taxAmount, $preparedItems] = $this->prepareItemsAndTotals($data);

    $totalAmount = $amount + $taxAmount;

    DB::transaction(function () use ($data, $dailyEntry, $amount, $taxAmount, $totalAmount, $preparedItems) {
        app(InventoryService::class)
            ->deleteDailyEntryMovements($dailyEntry->id);

        $dailyEntry->update([
            'order_id'          => $data['order_id'] ?? null,
            'entry_date'        => $data['entry_date'],
            'kind'              => $data['kind'],
            'reference'         => $data['reference'] ?? null,
            'supplier_id'       => $data['supplier_id'] ?? null,
            'customer_id'       => $data['customer_id'] ?? null,
            'account_id'        => $data['account_id'] ?? null,
            'description'       => $data['description'] ?? null,

            'amount'            => $amount,
            'tax_amount'        => $taxAmount,
            'vat_amount'        => $taxAmount,
            'total_amount'      => $totalAmount,

            'payment_method'    => $data['payment_method'],
            'is_credit'         => $data['is_credit'],
            'credit_days'       => $data['credit_days'],
            'due_date'          => $data['due_date'],
            'collection_status' => $data['collection_status'],
            'is_collected'      => $data['is_collected'],
            'collected_at'      => $data['collected_at'],
        ]);

        $dailyEntry->items()->delete();

        foreach ($preparedItems as $itemData) {
            $dailyEntry->items()->create($itemData);
        }

        app(DailyEntryPostingService::class)->post($dailyEntry->fresh());
    });

    $freshEntry = $dailyEntry->fresh();

    $newAccountId  = $freshEntry->account_id;
    $newCustomerId = $freshEntry->customer_id;
    $newSupplierId = $freshEntry->supplier_id;
    $newOrderId    = $freshEntry->order_id;

    foreach (array_filter(array_unique([$oldAccountId, $newAccountId])) as $accountId) {
        app(\App\Services\Accounting\AccountBalanceService::class)
            ->recalculateAccountBalance($accountId);
    }

    foreach (array_filter(array_unique([$oldCustomerId, $newCustomerId])) as $customerId) {
        app(\App\Services\Accounting\PartyBalanceService::class)
            ->recalculateCustomerBalance($customerId);
    }

    foreach (array_filter(array_unique([$oldSupplierId, $newSupplierId])) as $supplierId) {
        app(\App\Services\Accounting\PartyBalanceService::class)
            ->recalculateSupplierBalance($supplierId);
    }

    foreach (array_filter(array_unique([$oldOrderId, $newOrderId])) as $orderId) {
        $order = Order::find($orderId);

        if ($order) {
            app(\App\Services\Orders\OrderLineProgressService::class)
                ->recalculateOrder($order);
        }
    }

    if (!empty($newOrderId)) {
        return redirect()
            ->route('admin.orders.show', $newOrderId)
            ->with('success', 'تم تعديل الحركة المرتبطة بالطلبية بنجاح');
    }

    return redirect()
        ->route('admin.daily_entries.index')
        ->with('success', 'تم تعديل الحركة بنجاح');
}
    public function updateX(Request $request, DailyEntry $dailyEntry)
    {
        $data = $this->validateEntry($request);
        $data = $this->normalizePaymentData($data);


        $oldAccountId  = $dailyEntry->account_id;
        $oldCustomerId = $dailyEntry->customer_id;
        $oldSupplierId = $dailyEntry->supplier_id;
        DB::transaction(function () use ($data, $dailyEntry) {

            $itemsData  = $data['items'] ?? [];
            $amount     = 0;
            $taxAmount  = 0;

            foreach ($itemsData as $line) {
                if (!isset($line['item_id']) || !$line['item_id']) {
                    continue;
                }

                $qty       = (float)($line['quantity'] ?? 0);
                $unitPrice = (float)($line['unit_price'] ?? 0);

                if ($qty <= 0 || $unitPrice < 0) {
                    continue;
                }

                $itemModel = Item::find($line['item_id']);
                $defaultVat = (float)($itemModel->vat_percent ?? 14);
                $canEditVat = Auth::user()?->can('edit_vat_percentage');

                $taxPercent = $canEditVat
                    ? (float)($line['tax_percent'] ?? $defaultVat)
                    : $defaultVat;

                $lineBase = $qty * $unitPrice;
                $lineTax  = $taxPercent > 0 ? ($lineBase * $taxPercent / 100) : 0;

                $amount    += $lineBase;
                $taxAmount += $lineTax;
            }

            $dailyEntry->update([
                'entry_date'         => $data['entry_date'],
                'kind'               => $data['kind'],
                'reference'          => $data['reference'] ?? null,
                'supplier_id'        => $data['supplier_id'] ?? null,
                'customer_id'        => $data['customer_id'] ?? null,
                'account_id'         => $data['account_id'] ?? null,
                'description'        => $data['description'] ?? null,
                'amount'             => $amount,
                'tax_amount'         => $taxAmount,
                'total_amount'       => $amount + $taxAmount,

                'payment_method'     => $data['payment_method'],
                'is_credit'          => $data['is_credit'],
                'credit_days'        => $data['credit_days'],
                'due_date'           => $data['due_date'],
                'collection_status'  => $data['collection_status'],
                'is_collected'       => $data['is_collected'],
                'collected_at'       => $data['collected_at'],


                'order_id' => $data['order_id'] ?? null,
            ]);

            $dailyEntry->items()->delete();

            foreach ($itemsData as $line) {
                if (!isset($line['item_id']) || !$line['item_id']) {
                    continue;
                }

                $qty       = (float)($line['quantity'] ?? 0);
                $unitPrice = (float)($line['unit_price'] ?? 0);

                if ($qty <= 0 || $unitPrice < 0) {
                    continue;
                }

                $itemModel = Item::find($line['item_id']);
                $defaultVat = (float)($itemModel->vat_percent ?? 14);
                $canEditVat = Auth::user()?->can('edit_vat_percentage');

                $taxPercent = $canEditVat
                    ? (float)($line['tax_percent'] ?? $defaultVat)
                    : $defaultVat;

                $lineBase  = $qty * $unitPrice;
                $lineTax   = $taxPercent > 0 ? ($lineBase * $taxPercent / 100) : 0;
                $lineTotal = $lineBase + $lineTax;

                DailyEntryItem::create([
                    'daily_entry_id' => $dailyEntry->id,
                    'item_id'        => $line['item_id'],
                    'description'    => $line['description'] ?? null,
                    'quantity'            => $qty,
                    'unit_price'     => $unitPrice,
                    'tax_percent'    => $taxPercent,
                    'line_total'     => $lineTotal,
                ]);
            }

            app(DailyEntryPostingService::class)
                ->post($dailyEntry);

                if (!empty($data['order_id']) && $order = \App\Models\Order::find($data['order_id'])) {
    app(\App\Services\Orders\OrderLineProgressService::class)
        ->recalculateOrder($order);
}
        });



        $newAccountId  = $dailyEntry->fresh()->account_id;
        $newCustomerId = $dailyEntry->fresh()->customer_id;
        $newSupplierId = $dailyEntry->fresh()->supplier_id;

        foreach (array_filter(array_unique([$oldAccountId, $newAccountId])) as $accountId) {
            app(\App\Services\Accounting\AccountBalanceService::class)
                ->recalculateAccountBalance($accountId);
        }

        foreach (array_filter(array_unique([$oldCustomerId, $newCustomerId])) as $customerId) {
            app(\App\Services\Accounting\PartyBalanceService::class)
                ->recalculateCustomerBalance($customerId);
        }

        foreach (array_filter(array_unique([$oldSupplierId, $newSupplierId])) as $supplierId) {
            app(\App\Services\Accounting\PartyBalanceService::class)
                ->recalculateSupplierBalance($supplierId);
        }


        if (!empty($data['order_id'])) {
            return redirect()
                ->route('admin.orders.show', $data['order_id'])
                ->with('success', 'تم تعديل الحركة المرتبطة بالطلبية بنجاح');
        }

        return redirect()
            ->route('admin.daily_entries.index')
            ->with('success', 'تم تعديل الحركة بنجاح');

        // return redirect()
        //     ->route('admin.daily_entries.index')
        //     ->with('success', 'تم تعديل الحركة بنجاح');
    }



    protected function validateEntry(Request $request): array
{
    $itemsRequiredKinds = [
        'sale',
        'purchase',
        'sales_return',
        'purchase_return',
    ];

    $itemsRule = in_array($request->kind, $itemsRequiredKinds)
        ? ['required', 'array', 'min:1']
        : ['nullable', 'array'];

    return $request->validate([
        'order_id'    => ['nullable', 'integer', 'exists:orders,id'],
        'entry_date'  => ['required', 'date'],
        'kind'        => [
            'required',
            'string',
            'in:sale,purchase,expense,sale_collection,supplier_payment,sales_return,purchase_return,other'
        ],

        'reference'   => ['nullable', 'string', 'max:255'],
        'supplier_id' => ['nullable', 'exists:suppliers,id'],
        'customer_id' => ['nullable', 'exists:customers,id'],
        'account_id'  => ['nullable', 'exists:accounts,id'],
        'description' => ['nullable', 'string'],

        'payment_method' => ['required', 'string', 'in:cash,bank,credit'],
        'credit_days'    => ['nullable', 'integer', 'min:1'],
        'due_date'       => ['nullable', 'date'],

        'items'                 => $itemsRule,
        'items.*.order_line_id' => ['nullable', 'exists:order_lines,id'],
        'items.*.item_id'       => ['nullable', 'exists:items,id'],
        'items.*.description'   => ['nullable', 'string', 'max:255'],
        'items.*.quantity'      => ['nullable', 'numeric', 'min:0.001'],
        'items.*.unit_price'    => ['nullable', 'numeric', 'min:0'],
        'items.*.tax_percent'   => ['nullable', 'numeric', 'min:0', 'max:100'],

        'manual_amount' => ['nullable', 'numeric', 'min:0'],
    ]);
}
    protected function validateEntryXX(Request $request): array
    {
        $itemsRequiredKinds = [
            'sale',
            'purchase',
            'sales_return',
            'purchase_return',
        ];

        $itemsRule = in_array($request->kind, $itemsRequiredKinds)
            ? ['required', 'array', 'min:1']
            : ['nullable', 'array'];



        if (!empty($data['order_id']) && in_array($data['kind'], ['sale', 'purchase'])) {
            foreach ($data['items'] ?? [] as $row) {
                $orderLine = OrderLine::where('id', $row['order_line_id'] ?? null)
                    ->where('order_id', $data['order_id'])
                    ->first();

                if (!$orderLine) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'items' => 'يوجد صنف غير تابع لهذه الطلبية.',
                    ]);
                }
            }
        }


        return $request->validate([
            'order_id'    => ['nullable', 'integer', 'exists:orders,id'],

            'entry_date'  => ['required', 'date'],
            'kind'        => [
                'required',
                'string',
                'in:sale,purchase,expense,sale_collection,supplier_payment,sales_return,purchase_return,other'
            ],

            'reference'   => ['nullable', 'string', 'max:255'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'account_id'  => ['nullable', 'exists:accounts,id'],

            'description' => ['nullable', 'string'],

            'payment_method' => ['required', 'string', 'in:cash,bank,credit'],
            'credit_days'    => ['nullable', 'integer', 'min:1'],
            'due_date'       => ['nullable', 'date'],

            'items'               => $itemsRule,
            'items.*.item_id'     => ['nullable', 'exists:items,id'],
            'items.*.description' => ['nullable', 'string', 'max:255'],
            'items.*.quantity'    => ['nullable', 'numeric', 'min:0.001'],
            'items.*.unit_price'  => ['nullable', 'numeric', 'min:0'],
            'items.*.tax_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],


            'items.*.order_line_id' => ['nullable', 'exists:order_lines,id'],
            'items.*.item_id'       => ['nullable', 'exists:items,id'],
            'items.*.quantity'      => ['nullable', 'numeric', 'min:0.001'],
            'items.*.unit_price'    => ['nullable', 'numeric', 'min:0'],
        ]);
    }
    protected function validateEntryX(Request $request): array
    {
        return $request->validate([
            'entry_date'   => ['required', 'date'],
            'kind' => [
                'required',
                'string',
                'in:sale,purchase,expense,sale_collection,supplier_payment,sales_return,purchase_return,other'
            ],
            'reference'    => ['nullable', 'string', 'max:255'],
            'supplier_id'  => ['nullable', 'exists:suppliers,id'],
            'customer_id'  => ['nullable', 'exists:customers,id'],

            'description'  => ['nullable', 'string'],

            // الجديد
            'payment_method' => ['required', 'string', 'in:cash,bank,credit'],

            // الحساب مطلوب فقط في كاش/بنك
            'account_id' => ['nullable', 'exists:accounts,id'],

            // الأجل
            'credit_days' => ['nullable', 'integer', 'min:1'],
            'due_date'    => ['nullable', 'date'],

            'description' => ['nullable', 'string'],

            'items'                    => ['required', 'array', 'min:1'],
            'items.*.item_id'          => ['required', 'exists:items,id'],
            'items.*.description'      => ['nullable', 'string', 'max:255'],
            'items.*.quantity'              => ['required', 'numeric', 'min:0.001'],
            'items.*.unit_price'       => ['required', 'numeric', 'min:0'],
            'items.*.tax_percent'      => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);
    }

    protected function prepareItemsAndTotals(array $data): array
    {
        $itemsData  = $data['items'] ?? [];
        $amount     = 0;
        $taxAmount  = 0;
        $prepared   = [];
        $canEditVat = Auth::user()?->can('edit_vat_percentage');

        $kind = $data['kind'] ?? null;
        $orderId = $data['order_id'] ?? null;

        $itemKinds = [
            'sale',
            'purchase',
            'sales_return',
            'purchase_return',
        ];

        // لو الحركة لا تحتاج أصناف، نرجع بدون items
        // if (!in_array($kind, $itemKinds)) {
        //     return [0, 0, []];
        // }

        if (!in_array($kind, $itemKinds)) {
    $manualAmount = (float) ($data['manual_amount'] ?? 0);

    return [$manualAmount, 0, []];
}

        foreach ($itemsData as $index => $line) {
            $orderLine = null;

            if (!empty($line['order_line_id'])) {
                $orderLine = OrderLine::with('item')->find($line['order_line_id']);

                if (!$orderLine) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "items.$index.order_line_id" => 'بند الطلبية غير موجود.',
                    ]);
                }

                if ($orderId && (int) $orderLine->order_id !== (int) $orderId) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "items.$index.order_line_id" => 'هذا الصنف غير تابع لهذه الطلبية.',
                    ]);
                }
            }

            $itemId = $orderLine
                ? $orderLine->item_id
                : ($line['item_id'] ?? null);

            $item = $orderLine?->item ?: Item::find($itemId);

            if (!$item) {
                continue;
            }

            $qty = (float) ($line['quantity'] ?? 0);
            $unitPrice = (float) ($line['unit_price'] ?? 0);

            if ($qty <= 0 || $unitPrice < 0) {
                continue;
            }

            $defaultVat = isset($item->vat_percent)
                ? (float) $item->vat_percent
                : 14.00;

            $taxPercent = $canEditVat
                ? (float) ($line['tax_percent'] ?? $line['vat_percent'] ?? $defaultVat)
                : $defaultVat;

            $lineBase  = $qty * $unitPrice;
            $lineTax   = $lineBase * $taxPercent / 100;
            $lineTotal = $lineBase + $lineTax;

            $amount += $lineBase;
            $taxAmount += $lineTax;

           $prepared[] = [
    'order_line_id' => $orderLine?->id,
    'item_id'       => $item->id,
    'description'   => $line['description'] ?? null,
    'quantity'      => $qty,
    'unit_price'    => $unitPrice,
    'tax_percent'   => $taxPercent,
    'tax_amount'    => $lineTax,
    'line_total'    => $lineTotal,
];
        }

        return [$amount, $taxAmount, $prepared];
    }

    public function destroy(DailyEntry $dailyEntry)
    {
        $accountId  = $dailyEntry->account_id;
        $customerId = $dailyEntry->customer_id;
        $supplierId = $dailyEntry->supplier_id;

        $orderId = $dailyEntry->order_id;
        
        DB::transaction(function () use ($dailyEntry) {
            app(\App\Services\Inventory\InventoryService::class)
                ->deleteDailyEntryMovements($dailyEntry->id);

            $dailyEntry->items()->delete();
            $dailyEntry->delete();
        });


        if ($orderId && $order = \App\Models\Order::find($orderId)) {
    app(\App\Services\Orders\OrderLineProgressService::class)
        ->recalculateOrder($order);
}



        if ($accountId) {
            app(\App\Services\Accounting\AccountBalanceService::class)
                ->recalculateAccountBalance($accountId);
        }

        if ($customerId) {
            app(\App\Services\Accounting\PartyBalanceService::class)
                ->recalculateCustomerBalance($customerId);
        }

        if ($supplierId) {
            app(\App\Services\Accounting\PartyBalanceService::class)
                ->recalculateSupplierBalance($supplierId);
        }



        return redirect()
            ->route('admin.daily_entries.index')
            ->with('success', 'تم حذف الحركة من اليومية بنجاح');
    }

    public function report(Request $request)
    {
        $from = $request->get('from');
        $to   = $request->get('to');

        $baseQuery = DailyEntry::query();

        if ($from) {
            $baseQuery->whereDate('entry_date', '>=', $from);
        }

        if ($to) {
            $baseQuery->whereDate('entry_date', '<=', $to);
        }

        $summary = (clone $baseQuery)
            ->selectRaw('kind, SUM(total_amount) as total')
            ->groupBy('kind')
            ->get();

        $entries = (clone $baseQuery)
            ->orderBy('entry_date')
            ->orderBy('id')
            ->get();

        return view('admin.sections.daily_entries.report', [
            'summary' => $summary,
            'entries' => $entries,
            'from'    => $from,
            'to'      => $to,
        ]);
    }


    protected function normalizePaymentData(array $data): array
    {
        $paymentMethod = $data['payment_method'] ?? 'cash';
        $isCredit = $paymentMethod === 'credit';

        // لو العملية أجل
        if ($isCredit) {
            $data['is_credit'] = 1;
            $data['account_id'] = null;

            $creditDays = isset($data['credit_days']) ? (int) $data['credit_days'] : null;
            $data['credit_days'] = $creditDays;

            if (empty($data['due_date']) && $creditDays) {
                $data['due_date'] = \Carbon\Carbon::parse($data['entry_date'])
                    ->addDays($creditDays)
                    ->format('Y-m-d');
            }

            $data['collection_status'] = 'pending';
            $data['is_collected'] = 0;
            $data['collected_at'] = null;
        } else {
            $data['is_credit'] = 0;
            $data['credit_days'] = null;
            $data['due_date'] = null;

            // كاش أو بنك => الحساب لازم يكون موجود
            if (empty($data['account_id'])) {
                abort(422, 'يجب اختيار الحساب عند الدفع كاش أو بنك.');
            }

            // تقدر تخلي الحالة null أو paid حسب منطقك
            $data['collection_status'] = null;
            $data['is_collected'] = 0;
            $data['collected_at'] = null;
        }

        return $data;
    }
}
