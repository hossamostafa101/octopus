<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Models\DailyEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    /**
     * عرض قائمة الموردين
     */
    public function index(Request $request)
    {
        $query = Supplier::query()->orderByDesc('id');

        // بحث بسيط بالاسم أو التليفون أو الرقم الضريبي
        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('tax_id', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->paginate(20);

        return view('admin.sections.suppliers.index', compact('suppliers'));
    }

    /**
     * فورم إضافة مورد جديد
     */
    public function create()
    {
        return view('admin.sections.suppliers.create');
    }

    /**
     * حفظ مورد جديد في الداتابيز
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'phone'           => ['nullable', 'string', 'max:50'],
            'email'           => ['nullable', 'email', 'max:255'],
            'tax_id'          => ['nullable', 'string', 'max:100'],
            'address'         => ['nullable', 'string', 'max:255'],
            'notes'           => ['nullable', 'string'],
            'opening_balance' => ['nullable', 'numeric'],
            'status'          => ['nullable', 'in:active,inactive'],
        ]);

        // قيم افتراضية
        $data['opening_balance'] = $data['opening_balance'] ?? 0;
        $data['current_balance'] = $data['opening_balance'];
        $data['status']          = $data['status'] ?? 'active';
        $data['created_by']      = Auth::id();

        Supplier::create($data);

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'تم إضافة المورد بنجاح');
    }

    /**
     * عرض بيانات مورد (لو محتاج show مستقل)
     */
    public function show(Supplier $supplier)
    {
        return view('admin.sections.suppliers.show', compact('supplier'));
    }

    /**
     * فورم تعديل مورد
     */
    public function edit(Supplier $supplier)
    {
        return view('admin.sections.suppliers.edit', compact('supplier'));
    }

    /**
     * تحديث بيانات مورد
     */
    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'phone'           => ['nullable', 'string', 'max:50'],
            'email'           => ['nullable', 'email', 'max:255'],
            'tax_id'          => ['nullable', 'string', 'max:100'],
            'address'         => ['nullable', 'string', 'max:255'],
            'notes'           => ['nullable', 'string'],
            'opening_balance' => ['nullable', 'numeric'],
            'status'          => ['nullable', 'in:active,inactive'],
        ]);

        // لو حابب تعدّل opening_balance لازم تنتبه لحساب current_balance
        if (isset($data['opening_balance']) && $data['opening_balance'] !== null) {
            // هنا سيب الحساب المحاسبي لحد ما نبني منطق أوضح
            // ممكن تخليه زي ما هو أو تعيد حسابه من اليومية بعدين
        }

        $supplier->update($data);

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'تم تعديل بيانات المورد بنجاح');
    }

    /**
     * حذف مورد
     */
    public function destroy(Supplier $supplier)
    {
        // يفضل تتأكد إنه مفيش حركات مرتبطة قبل الحذف
        $hasEntries = DailyEntry::where('supplier_id', $supplier->id)->exists();

        if ($hasEntries) {
            return redirect()
                ->route('admin.suppliers.index')
                ->with('error', 'لا يمكن حذف المورد لوجود حركات مرتبطة به في اليومية');
        }

        $supplier->delete();

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'تم حذف المورد بنجاح');
    }

    /**
     * كشف حساب المورد
     * يعتمد على جدول اليومية (daily_entries)
     */
    public function statement(Request $request, Supplier $supplier)
    {
        $from = $request->get('from'); // تاريخ من
        $to   = $request->get('to');   // تاريخ إلى

        $query = DailyEntry::where('supplier_id', $supplier->id)
            ->orderBy('entry_date')
            ->orderBy('id');

        if ($from) {
            $query->whereDate('entry_date', '>=', $from);
        }
        if ($to) {
            $query->whereDate('entry_date', '<=', $to);
        }

        $entries = $query->get();

        // رصيد افتتاحي - تقدر تطوره لاحقًا بحيث يتحسب ديناميك من قبل فترة "from"
        $openingBalance = $supplier->opening_balance;

        // لو حابب تحسب الرصيد حركة بحركة:
        $runningBalance = $openingBalance;

        foreach ($entries as $entry) {
            // هنا منطق بسيط مبدئي:
            // - لو kind = 'purchase' أو 'expense_from_supplier' => بنزيد الالتزام تجاه المورد
            // - لو kind = 'supplier_payment' => بنقلل الالتزام
            if (in_array($entry->kind, ['purchase', 'expense_from_supplier'])) {
                $runningBalance += $entry->total_amount;
            } elseif (in_array($entry->kind, ['supplier_payment'])) {
                $runningBalance -= $entry->total_amount;
            }

            // ممكن تخزن الرصيد الجاري في خاصية عشان تستخدمه في الجدول
            $entry->running_balance = $runningBalance;
        }

        $closingBalance = $runningBalance;

        return view('admin.sections.suppliers.statement', [
            'supplier'        => $supplier,
            'entries'         => $entries,
            'openingBalance'  => $openingBalance,
            'closingBalance'  => $closingBalance,
            'from'            => $from,
            'to'              => $to,
        ]);
    }
}
