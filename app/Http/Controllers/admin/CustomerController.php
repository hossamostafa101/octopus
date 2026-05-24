<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\DailyEntry;
use App\Models\DailyEntryItem;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class CustomerController extends Controller
{
    /**
     * عرض قائمة العملاء / الشركات
     */
    public function index(Request $request)
    {
        // $query = Customer::query()->orderByDesc('id');
        $query = Customer::with('assignedEmployee')->orderByDesc('id');

        // بحث بالاسم / الهاتف / الرقم الضريبي
        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('tax_id', 'like', "%{$search}%");
            });
        }

        $customers = $query->paginate(20);

        return view('admin.sections.customers.index', compact('customers'));
    }

    /**
     * فورم إضافة عميل جديد
     */
    public function create()
{
    $employees = Employee::query()
        ->where('status', 'active')
        ->orderBy('full_name')
        ->get(['id', 'full_name', 'employee_code']);

    return view('admin.sections.customers.create', compact('employees'));
}

    /**
     * حفظ عميل جديد
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'contact_person'  => ['nullable', 'string', 'max:255'],
            'phone'           => ['nullable', 'string', 'max:50'],
            'email'           => ['nullable', 'email', 'max:255'],
            'tax_id'          => ['nullable', 'string', 'max:100'],
            'address'         => ['nullable', 'string', 'max:255'],
            'notes'           => ['nullable', 'string'],
            'opening_balance' => ['nullable', 'numeric'],
            'status'          => ['nullable', 'in:active,inactive'],

            'assigned_employee_id' => ['nullable', 'integer', 'exists:employees,id'],
        ]);

        $data['opening_balance'] = $data['opening_balance'] ?? 0;
        $data['current_balance'] = $data['opening_balance'];
        $data['status']          = $data['status'] ?? 'active';
        $data['created_by']      = Auth::id();

        $customer = Customer::create($data);

        // حفظ الكونتاكتس
        if ($request->has('contacts')) {
            foreach ($request->contacts as $contact) {
                if (!empty($contact['name'])) {
                    $customer->contacts()->create($contact);
                }
            }
        }

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'تم إضافة العميل بنجاح');
    }

    /**
     * عرض عميل واحد (لو حابب تستخدمه)
     */
    public function show(Customer $customer)
    {
        $customer->load('contacts');

    $customer->load('assignedEmployee');
        return view('admin.sections.customers.show', compact('customer'));
    }

    /**
     * فورم تعديل عميل
     */
    public function edit(Customer $customer)
    {
        $customer->load('contacts');

          $employees = Employee::query()
        ->where('status', 'active')
        ->orderBy('full_name')
        ->get(['id', 'full_name', 'employee_code']);

        return view('admin.sections.customers.edit', compact('customer', 'employees'));
    }

    /**
     * تحديث بيانات عميل
     */
    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'contact_person'  => ['nullable', 'string', 'max:255'],
            'phone'           => ['nullable', 'string', 'max:50'],
            'email'           => ['nullable', 'email', 'max:255'],
            'tax_id'          => ['nullable', 'string', 'max:100'],
            'address'         => ['nullable', 'string', 'max:255'],
            'notes'           => ['nullable', 'string'],
            'opening_balance' => ['nullable', 'numeric'],
            'status'          => ['nullable', 'in:active,inactive'],

            'assigned_employee_id' => ['nullable', 'integer', 'exists:employees,id'],
        ]);

        $customer->update($data);

        // نحذف القديم ونضيف الجديد (أسهل وأضمن)
        $customer->contacts()->delete();

        if ($request->has('contacts')) {
            foreach ($request->contacts as $contact) {
                if (!empty($contact['name'])) {
                    $customer->contacts()->create($contact);
                }
            }
        }

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'تم تعديل بيانات العميل بنجاح');
    }

    /**
     * حذف عميل
     */
    public function destroy(Customer $customer)
    {
        $hasEntries = DailyEntry::where('customer_id', $customer->id)->exists();

        if ($hasEntries) {
            return redirect()
                ->route('admin.customers.index')
                ->with('error', 'لا يمكن حذف العميل لوجود حركات مرتبطة به في اليومية');
        }

        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'تم حذف العميل بنجاح');
    }

    /**
     * كشف حساب العميل
     * مبني على جدول اليومية (daily_entries)
     */
    public function statement(Request $request, Customer $customer)
    {
        $from = $request->get('from');
        $to   = $request->get('to');

        // Query الأساسية لحركات العميل
        $entriesQuery = DailyEntry::with(['account', 'supplier'])
            ->where('customer_id', $customer->id)
            ->orderBy('entry_date')
            ->orderBy('id');

        if ($from) {
            $entriesQuery->whereDate('entry_date', '>=', $from);
        }

        if ($to) {
            $entriesQuery->whereDate('entry_date', '<=', $to);
        }

        $entries = $entriesQuery->get();

        /**
         * تحديد عمود المبلغ اللي هنشتغل عليه
         * لو عندك total_amount نستخدمه
         * لو مش موجود نجرب amount
         * لو ولا واحد موجود → نرجّع أصفار في المجاميع
         */
        $amountColumn = null;
        if (Schema::hasColumn('daily_entries', 'total_amount')) {
            $amountColumn = 'total_amount';
        } elseif (Schema::hasColumn('daily_entries', 'amount')) {
            $amountColumn = 'amount';
        }

        if ($amountColumn) {
            // إجمالي المبيعات (بيع للعميل)
            $salesTotal = (clone $entriesQuery)
                ->where('kind', 'sale')
                ->sum($amountColumn);

            // إجمالي مرتجعات البيع
            $salesReturns = (clone $entriesQuery)
                ->where('kind', 'sale_return')
                ->sum($amountColumn);

            // إجمالي التحصيلات من العميل
            $customerPayments = (clone $entriesQuery)
                ->where('kind', 'customer_payment')
                ->sum($amountColumn);
        } else {
            // مفيش عمود مبلغ واضح → نخليها أصفار مؤقتًا
            $salesTotal       = 0.0;
            $salesReturns     = 0.0;
            $customerPayments = 0.0;
        }

        $netSales = $salesTotal - $salesReturns;

        // إجمالي الضريبة على فواتير العميل (لو فيه عمود tax_amount)
        $hasTaxColumn = Schema::hasColumn('daily_entries', 'tax_amount');

        $salesTax = $hasTaxColumn
            ? (clone $entriesQuery)
            ->where('kind', 'sale')
            ->sum('tax_amount')
            : 0.0;

        // رصيد العميل = صافي المبيعات - التحصيلات
        $balance = $netSales - $customerPayments;

        // تحليل الأصناف اللي تم بيعها للعميل (لو جدول وتكوين الأعمدة موجود)
        $itemsSummary = collect();

        if (
            Schema::hasTable('daily_entry_items')
            && Schema::hasColumn('daily_entry_items', 'qty')
            && Schema::hasColumn('daily_entry_items', 'line_total')
            && Schema::hasTable('items')
        ) {
            $itemsSummary = DailyEntryItem::selectRaw('
                items.id as item_id,
                items.name as item_name,
                SUM(daily_entry_items.qty) as total_qty,
                SUM(daily_entry_items.line_total) as total_value
            ')
                ->join('daily_entries', 'daily_entries.id', '=', 'daily_entry_items.daily_entry_id')
                ->join('items', 'items.id', '=', 'daily_entry_items.item_id')
                ->where('daily_entries.customer_id', $customer->id)
                ->when($from, function ($q) use ($from) {
                    $q->whereDate('daily_entries.entry_date', '>=', $from);
                })
                ->when($to, function ($q) use ($to) {
                    $q->whereDate('daily_entries.entry_date', '<=', $to);
                })
                ->where('daily_entries.kind', 'sale')
                ->groupBy('items.id', 'items.name')
                ->orderBy('items.name')
                ->get();
        }
        // لو الأعمدة مش موجودة → itemsSummary هتفضل collection فاضية
        // والـ Blade هتطلع رسالة "لا يوجد مبيعات مرتبطة بأصناف..." بدل ما تكسر

        return view('admin.sections.customers.statement', [
            'customer'         => $customer,
            'entries'          => $entries,
            'from'             => $from,
            'to'               => $to,
            'salesTotal'       => $salesTotal,
            'salesReturns'     => $salesReturns,
            'netSales'         => $netSales,
            'customerPayments' => $customerPayments,
            'salesTax'         => $salesTax,
            'balance'          => $balance,
            'itemsSummary'     => $itemsSummary,
        ]);
    }
}
