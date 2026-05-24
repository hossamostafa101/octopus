<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\DailyEntry;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Quotation;
use App\Models\SupplyOperation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SupplyOperationController extends Controller
{
    public function index(Request $request)
    {
        $query = SupplyOperation::query()
            ->with(['customer', 'assignedEmployee'])
            ->withCount(['quotations', 'orders', 'dailyEntries', 'deals'])
            ->orderByDesc('id');

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('po_number', 'like', "%{$search}%");
            });
        }

        if ($customerId = $request->get('customer_id')) {
            $query->where('customer_id', $customerId);
        }

        if ($employeeId = $request->get('assigned_employee_id')) {
            $query->where('assigned_employee_id', $employeeId);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $operations = $query->paginate(20);

        $customers = Customer::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        $employees = Employee::query()
            ->where('status', 'active')
            ->orderBy('full_name')
            ->get(['id', 'full_name']);

        return view('admin.sections.supply_operations.index', compact(
            'operations',
            'customers',
            'employees'
        ));
    }

    public function create()
    {
        $customers = Customer::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        $employees = Employee::query()
            ->where('status', 'active')
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'employee_code']);

        return view('admin.sections.supply_operations.create', compact(
            'customers',
            'employees'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validateOperation($request);

        $data['created_by'] = Auth::id();

        if (empty($data['code'])) {
            $data['code'] = $this->generateCode();
        }

        SupplyOperation::create($data);

        return redirect()
            ->route('admin.supply_operations.index')
            ->with('success', 'تم إنشاء عملية التوريد بنجاح');
    }

    public function show(SupplyOperation $operation)
    {
        $operation->load([
            'customer',
            'assignedEmployee',
            'createdBy',
            'quotations',
            'orders',
            'dailyEntries.items.item',
            'dailyEntries.account',
            'dailyEntries.customer',
            'dailyEntries.supplier',
            'deals',
        ]);

        $summary = $this->buildFinancialSummary($operation);

        return view('admin.sections.supply_operations.show', compact(
            'operation',
            'summary'
        ));
    }

    public function edit(SupplyOperation $operation)
    {
        $customers = Customer::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        $employees = Employee::query()
            ->where('status', 'active')
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'employee_code']);

        return view('admin.sections.supply_operations.edit', compact(
            'operation',
            'customers',
            'employees'
        ));
    }

    public function update(Request $request, SupplyOperation $operation)
    {
        $data = $this->validateOperation($request, $operation->id);

        $operation->update($data);

        return redirect()
            ->route('admin.supply_operations.show', $operation)
            ->with('success', 'تم تعديل عملية التوريد بنجاح');
    }

    public function destroy(SupplyOperation $operation)
    {
        if (
            $operation->quotations()->exists() ||
            $operation->orders()->exists() ||
            $operation->dailyEntries()->exists() ||
            $operation->deals()->exists()
        ) {
            return redirect()
                ->route('admin.supply_operations.index')
                ->with('error', 'لا يمكن حذف العملية لوجود حركات أو مستندات مرتبطة بها');
        }

        $operation->delete();

        return redirect()
            ->route('admin.supply_operations.index')
            ->with('success', 'تم حذف عملية التوريد بنجاح');
    }

    public function timeline(SupplyOperation $operation)
    {
        $operation->load([
            'quotations',
            'orders',
            'dailyEntries',
            'deals',
        ]);

        $events = collect();

        foreach ($operation->quotations as $quotation) {
            $events->push([
                'date' => $quotation->created_at,
                'type' => 'quotation',
                'title' => 'عرض سعر',
                'description' => 'تم إنشاء عرض سعر مرتبط بالعملية',
                'model' => $quotation,
            ]);
        }

        foreach ($operation->orders as $order) {
            $events->push([
                'date' => $order->created_at,
                'type' => 'order',
                'title' => 'طلبية / أمر توريد',
                'description' => 'تم إنشاء طلبية مرتبطة بالعملية',
                'model' => $order,
            ]);
        }

        foreach ($operation->dailyEntries as $entry) {
            $events->push([
                'date' => $entry->entry_date ?? $entry->created_at,
                'type' => $entry->kind,
                'title' => $this->kindLabel($entry->kind),
                'description' => $entry->description,
                'model' => $entry,
            ]);
        }

        foreach ($operation->deals as $deal) {
            $events->push([
                'date' => $deal->created_at,
                'type' => 'deal',
                'title' => 'صفقة / تمويل',
                'description' => $deal->title ?? $deal->name ?? 'صفقة مرتبطة بالعملية',
                'model' => $deal,
            ]);
        }

        $events = $events
            ->sortBy('date')
            ->values();

        return view('admin.sections.supply_operations.timeline', compact(
            'operation',
            'events'
        ));
    }

    public function financialSummary(SupplyOperation $operation)
    {
        $summary = $this->buildFinancialSummary($operation);

        return view('admin.sections.supply_operations.financial_summary', compact(
            'operation',
            'summary'
        ));
    }

    public function close(SupplyOperation $operation)
    {
        $summary = $this->buildFinancialSummary($operation);

        if ($summary['remaining_to_collect'] > 0) {
            return redirect()
                ->route('admin.supply_operations.show', $operation)
                ->with('error', 'لا يمكن إغلاق العملية لوجود مبالغ لم يتم تحصيلها');
        }

        $operation->update([
            'status' => 'closed',
        ]);

        return redirect()
            ->route('admin.supply_operations.show', $operation)
            ->with('success', 'تم إغلاق العملية بنجاح');
    }

    public function reopen(SupplyOperation $operation)
    {
        $operation->update([
            'status' => 'reopened',
        ]);

        return redirect()
            ->route('admin.supply_operations.show', $operation)
            ->with('success', 'تم إعادة فتح العملية');
    }

    protected function validateOperation(Request $request, ?int $operationId = null): array
    {
        return $request->validate([
            'code' => [
                'nullable',
                'string',
                'max:50',
                'unique:supply_operations,code,' . ($operationId ?? 'NULL') . ',id',
            ],
            'title' => ['required', 'string', 'max:255'],
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'assigned_employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'status' => [
                'nullable',
                'string',
                'in:new,quotation_sent,negotiation,po_received,funding_needed,funded,purchasing,purchased,delivering,delivered,invoiced,partially_collected,collected,closed,cancelled,reopened',
            ],
            'expected_sale_amount' => ['nullable', 'numeric', 'min:0'],
            'expected_cost_amount' => ['nullable', 'numeric', 'min:0'],
            'po_number' => ['nullable', 'string', 'max:100'],
            'po_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    protected function generateCode(): string
    {
        $nextId = (int) SupplyOperation::query()->max('id') + 1;

        return 'OP-' . str_pad((string) $nextId, 5, '0', STR_PAD_LEFT);
    }

    protected function buildFinancialSummary(SupplyOperation $operation): array
    {
        $entries = DailyEntry::query()
            ->where('operation_id', $operation->id);

        $totalPurchases = (clone $entries)
            ->where('kind', 'purchase')
            ->sum('total_amount');

        $totalSales = (clone $entries)
            ->where('kind', 'sale')
            ->sum('total_amount');

        $totalExpenses = (clone $entries)
            ->where('kind', 'expense')
            ->sum('total_amount');

        $totalDirectExpenses = (clone $entries)
            ->where('kind', 'expense')
            ->where('expense_scope', 'direct_cost')
            ->sum('total_amount');

        $totalGeneralExpenses = (clone $entries)
            ->where('kind', 'expense')
            ->where(function ($q) {
                $q->whereNull('expense_scope')
                    ->orWhere('expense_scope', 'general');
            })
            ->sum('total_amount');

        $totalCollections = (clone $entries)
            ->whereIn('kind', ['sale_collection', 'customer_payment'])
            ->sum('total_amount');

        $supplierPayments = (clone $entries)
            ->where('kind', 'supplier_payment')
            ->sum('total_amount');

        $vatSales = (clone $entries)
            ->where('kind', 'sale')
            ->sum('vat_amount');

        $vatPurchases = (clone $entries)
            ->where('kind', 'purchase')
            ->sum('vat_amount');

        $withholding = (clone $entries)
            ->where('kind', 'sale')
            ->sum('withholding_amount');

        $estimatedProfit = $totalSales - $totalPurchases - $totalExpenses;

        return [
            'total_purchases' => (float) $totalPurchases,
            'total_sales' => (float) $totalSales,
            'total_expenses' => (float) $totalExpenses,
            'total_direct_expenses' => (float) $totalDirectExpenses,
            'total_general_expenses' => (float) $totalGeneralExpenses,
            'total_collections' => (float) $totalCollections,
            'supplier_payments' => (float) $supplierPayments,
            'remaining_to_collect' => (float) ($totalSales - $totalCollections),
            'vat_sales' => (float) $vatSales,
            'vat_purchases' => (float) $vatPurchases,
            'vat_due' => (float) ($vatSales - $vatPurchases),
            'withholding' => (float) $withholding,
            'estimated_profit' => (float) $estimatedProfit,
        ];
    }

    protected function kindLabel(?string $kind): string
    {
        return match ($kind) {
            'sale' => 'بيع',
            'purchase' => 'شراء',
            'expense' => 'مصروف',
            'sale_collection', 'customer_payment' => 'تحصيل من عميل',
            'supplier_payment' => 'سداد لمورد',
            'sales_return' => 'مرتجع بيع',
            'purchase_return' => 'مرتجع شراء',
            default => 'حركة',
        };
    }
}