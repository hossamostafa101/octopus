<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\DailyEntry;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    /**
     * عرض قائمة الحسابات (بنك / خزنة / عهدة...)
     */
    public function index(Request $request)
    {
        $query = Account::query()->orderBy('name');

        // فلتر بالبحث
        if ($search = $request->get('q')) {
            $query->where(function ($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%")
                   ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // فلتر بالنوع
        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }

        // فلتر بالحالة
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $accounts = $query->paginate(20);

        return view('admin.sections.accounts.index', compact('accounts'));
    }

    /**
     * فورم إضافة حساب جديد
     */
    public function create()
    {
        // لو الحساب عهدة موظف، هنحتاج نختار الموظف من users
        $users = User::orderBy('name')->get();

        return view('admin.sections.accounts.create', compact('users'));
    }

    /**
     * حفظ حساب جديد
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'code'            => ['nullable', 'string', 'max:50'],
            'type'            => ['required', 'string', 'max:30'], // bank, cash, employee_advance, other...
            'related_user_id' => ['nullable', 'exists:users,id'],
            'opening_balance' => ['nullable', 'numeric'],
            'status'          => ['nullable', 'in:active,inactive'],
        ]);

        $data['opening_balance'] = $data['opening_balance'] ?? 0;
        $data['current_balance'] = $data['opening_balance'];
        $data['status']          = $data['status'] ?? 'active';
        $data['created_by']      = Auth::id();

        Account::create($data);

        return redirect()
            ->route('admin.accounts.index')
            ->with('success', 'تم إضافة الحساب بنجاح');
    }

    /**
     * عرض حساب واحد (لو حابب تستخدم show)
     */
    public function show(Account $account)
    {
        return view('admin.sections.accounts.show', compact('account'));
    }

    /**
     * فورم تعديل حساب
     */
    public function edit(Account $account)
    {
        $users = User::orderBy('name')->get();

        return view('admin.sections.accounts.edit', compact('account', 'users'));
    }

    /**
     * تحديث بيانات حساب
     */
    public function update(Request $request, Account $account)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'code'            => ['nullable', 'string', 'max:50'],
            'type'            => ['required', 'string', 'max:30'],
            'related_user_id' => ['nullable', 'exists:users,id'],
            'opening_balance' => ['nullable', 'numeric'],
            'status'          => ['nullable', 'in:active,inactive'],
        ]);

        // ممكن تضيف هنا منطق لإعادة حساب current_balance بناءً على opening_balance
        // لو العميل عايز يربط الرصيد بحركة فعلية من اليومية/الحركات، بنسيبه manual دلوقتي

        $account->update($data);

        return redirect()
            ->route('admin.accounts.index')
            ->with('success', 'تم تعديل بيانات الحساب بنجاح');
    }

    /**
     * حذف حساب
     */
    public function destroy(Account $account)
    {
        // ماينفعش نحذف حساب عليه حركات في اليومية أو في جدول transactions
        $hasDaily = DailyEntry::where('account_id', $account->id)->exists();
        $hasTrx   = Transaction::where('account_id', $account->id)->exists();

        if ($hasDaily || $hasTrx) {
            return redirect()
                ->route('admin.accounts.index')
                ->with('error', 'لا يمكن حذف الحساب لوجود حركات مالية مرتبطة به');
        }

        $account->delete();

        return redirect()
            ->route('admin.accounts.index')
            ->with('success', 'تم حذف الحساب بنجاح');
    }

    /**
     * كشف حساب للحساب (بنك / خزنة / عهدة...)
     * مبني على daily_entries المرتبطة بالحساب
     * ويمكن لاحقاً دمج transactions لو حابب
     */
    public function statement(Request $request, Account $account)
    {
        $from = $request->get('from');
        $to   = $request->get('to');

        $query = DailyEntry::where('account_id', $account->id)
            ->orderBy('entry_date')
            ->orderBy('id');

        if ($from) {
            $query->whereDate('entry_date', '>=', $from);
        }
        if ($to) {
            $query->whereDate('entry_date', '<=', $to);
        }

        $entries = $query->get();

        // رصيد افتتاحي مبدئي (ممكن لاحقاً يتحسب ديناميك من حركات ما قبل from)
        $openingBalance = $account->opening_balance;
        $runningBalance = $openingBalance;

        foreach ($entries as $entry) {

            /**
             * منطق مبدئي للديبت/الكريدت:
             *
             * - أنواع ممكن تستخدمها في daily_entries.kind:
             *   - 'sale'               → تحصيل من عميل (داخل للحساب)
             *   - 'customer_payment'   → تحصيل من عميل (داخل)
             *   - 'purchase'           → شراء من مورد (خارج من الحساب)
             *   - 'supplier_payment'   → سداد لمورد (خارج)
             *   - 'expense'            → مصروف (خارج)
             *
             * طبعاً تقدر تعدل الخريطة دي حسب اللي هتثبّته في النظام.
             */

            $debit  = 0; // داخل للحساب
            $credit = 0; // خارج من الحساب

            if (in_array($entry->kind, ['sale', 'customer_payment'])) {
                $debit = $entry->total_amount;
            } elseif (in_array($entry->kind, ['purchase', 'supplier_payment', 'expense'])) {
                $credit = $entry->total_amount;
            } else {
                // لو نوع مش معروف لسه، نقدر نخليه نيوترال أو نعامله كخارج
                // حالياً هنعتبره نيوترال
            }

            $runningBalance = $runningBalance + $debit - $credit;

            $entry->debit           = $debit;
            $entry->credit          = $credit;
            $entry->running_balance = $runningBalance;
        }

        $closingBalance = $runningBalance;

        return view('admin.sections.accounts.statement', [
            'account'        => $account,
            'entries'        => $entries,
            'openingBalance' => $openingBalance,
            'closingBalance' => $closingBalance,
            'from'           => $from,
            'to'             => $to,
        ]);
    }
}
