<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Investor;
use App\Models\Investment;
use App\Models\Deal;
use App\Models\Transaction;
use App\Models\ReturnPayment;
use App\Models\DealFunding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvestmentController extends Controller
{
    /**
     * GET /admin/investments
     * قائمة الاستثمارات مع فلاتر بسيطة
     */
    public function index(Request $request)
    {
        $q          = trim((string) $request->get('q', ''));
        $status     = trim((string) $request->get('status', ''));
        $investorId = $request->get('investor_id');
        $from       = $request->get('from');
        $to         = $request->get('to');

        $investments = Investment::with('investor')
            ->when($status !== '', fn($q2) => $q2->where('status', $status))
            ->when($investorId, fn($q2) => $q2->where('investor_id', $investorId))
            ->when($from, fn($q2) => $q2->whereDate('entry_date', '>=', $from))
            ->when($to, fn($q2) => $q2->whereDate('entry_date', '<=', $to))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    if (is_numeric($q)) {
                        $qq->orWhere('id', (int)$q)
                           ->orWhere('amount_paid', $q);
                    }
                    $qq->orWhereHas('investor', function ($qi) use ($q) {
                        $qi->where('name', 'like', "%{$q}%");
                    });
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        // علشان Dropdown اختيار مستثمر
        $investors = Investor::orderBy('name')->get(['id', 'name']);

        return view('admin.sections.investments.index', compact(
            'investments',
            'investors',
            'q',
            'status',
            'investorId',
            'from',
            'to'
        ));
    }

    /**
     * GET /admin/investments/create
     * فورم إضافة استثمار جديد
     */
    public function create()
    {
        $investors = Investor::orderBy('name')->get(['id', 'name']);

        return view('admin.sections.investments.create', compact('investors'));
    }

    /**
     * POST /admin/investments
     * حفظ استثمار جديد + إنشاء Transaction تلقائيًا
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'investor_id' => ['required', 'exists:investors,id'],
            'amount_paid' => ['required', 'numeric', 'min:0.01'],
            'profit_mode' => ['required', 'in:fixed_amount,percent'],
            'profit_value' => ['required', 'numeric', 'min:0'],
            'expected_total_return' => ['nullable', 'numeric', 'min:0'],
            'entry_date' => ['nullable', 'date'],
            'status' => ['nullable', 'in:active,partially_returned,fully_returned,cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        // الحالة الافتراضية
        $data['status'] = $data['status'] ?? 'active';
        $data['created_by'] = Auth::id();

        // لو المستخدم ما كتبش expected_total_return نحسبها تلقائيًا
        if (empty($data['expected_total_return'])) {
            $amount = (float)$data['amount_paid'];
            $profitValue = (float)$data['profit_value'];

            if ($data['profit_mode'] === 'percent') {
                $profit = $amount * ($profitValue / 100);
                $data['expected_total_return'] = $amount + $profit;
            } else {
                // fixed_amount
                $data['expected_total_return'] = $amount + $profitValue;
            }
        }

        $investment = null;

        DB::transaction(function () use (&$investment, $data) {
            // إنشاء الاستثمار
            $investment = Investment::create($data);

            // إنشاء حركة مالية (إيداع استثمار)
            Transaction::create([
                'type'          => 'invest_in',
                'investor_id'   => $investment->investor_id,
                'investment_id' => $investment->id,
                'deal_id'       => null,
                'amount'        => $investment->amount_paid,
                'trx_date'      => now(),
                'reference'     => 'INV-' . $investment->id,
                'notes'         => 'إيداع استثمار جديد',
                'created_by'    => Auth::id(),
            ]);
        });

        return redirect()
            ->route('admin.investments.show', $investment)
            ->with('success', 'تم إنشاء الاستثمار بنجاح.');
    }

    /**
     * GET /admin/investments/{investment}
     * عرض تفاصيل استثمار معيّن
     */
    public function show(Investment $investment)
    {
        $investment->load(['investor', 'deals', 'fundings']);

        // حسابات بسيطة للاستثمار
        $returns = ReturnPayment::where('investment_id', $investment->id)
            ->where('status', 'approved')
            ->get();

        $totalCapitalReturned = (float) $returns->sum('capital_amount');
        $totalProfitReturned  = (float) $returns->sum('profit_amount');
        $capitalRemaining     = max(0, (float)$investment->amount_paid - $totalCapitalReturned);

        $stats = [
            'capital_paid'          => (float)$investment->amount_paid,
            'expected_total_return' => (float)($investment->expected_total_return ?? 0),
            'capital_returned'      => $totalCapitalReturned,
            'profit_returned'       => $totalProfitReturned,
            'capital_remaining'     => $capitalRemaining,
        ];

        // آخر الحركات على هذا الاستثمار
        $transactions = Transaction::where('investment_id', $investment->id)
            ->orderByDesc('trx_date')
            ->limit(20)
            ->get();

        // آخر الاستردادات
        $latestReturns = ReturnPayment::where('investment_id', $investment->id)
            ->orderByDesc('return_date')
            ->limit(20)
            ->get();

        return view('admin.sections.investments.show', compact(
            'investment',
            'stats',
            'transactions',
            'latestReturns'
        ));
    }

    /**
     * GET /admin/investments/{investment}/edit
     * تعديل بيانات الاستثمار (وليس الحركات)
     */
    public function edit(Investment $investment)
    {
        $investors = Investor::orderBy('name')->get(['id', 'name']);

        return view('admin.sections.investments.edit', compact('investment', 'investors'));
    }

    /**
     * PUT /admin/investments/{investment}
     * تحديث بيانات الاستثمار
     * (يفضل ما نلعبش في amount_paid بعد ما اتسجلت حركات إلا بحذر)
     */
    public function update(Request $request, Investment $investment)
    {
        $data = $request->validate([
            'investor_id' => ['required', 'exists:investors,id'],
            'amount_paid' => ['required', 'numeric', 'min:0.01'],
            'profit_mode' => ['required', 'in:fixed_amount,percent'],
            'profit_value' => ['required', 'numeric', 'min:0'],
            'expected_total_return' => ['nullable', 'numeric', 'min:0'],
            'entry_date' => ['nullable', 'date'],
            'status' => ['required', 'in:active,partially_returned,fully_returned,cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        // إعادة حساب expected_total_return لو فاضية
        if (empty($data['expected_total_return'])) {
            $amount = (float)$data['amount_paid'];
            $profitValue = (float)$data['profit_value'];

            if ($data['profit_mode'] === 'percent') {
                $profit = $amount * ($profitValue / 100);
                $data['expected_total_return'] = $amount + $profit;
            } else {
                $data['expected_total_return'] = $amount + $profitValue;
            }
        }

        $investment->update($data);

        return redirect()
            ->route('admin.investments.show', $investment)
            ->with('success', 'تم تحديث الاستثمار بنجاح.');
    }

    /**
     * DELETE /admin/investments/{investment}
     * منع الحذف لو عليه بيانات مالية
     */
    public function destroy(Investment $investment)
    {
        $hasReturns = ReturnPayment::where('investment_id', $investment->id)->exists();
        $hasTransactions = Transaction::where('investment_id', $investment->id)->exists();
        $hasFundings = DealFunding::where('investment_id', $investment->id)->exists();

        if ($hasReturns || $hasTransactions || $hasFundings) {
            return back()->with('error', 'لا يمكن حذف الاستثمار لأنه مرتبط بحركات أو استردادات أو صفقات.');
        }

        $investment->delete();

        return redirect()
            ->route('admin.investments.index')
            ->with('success', 'تم حذف الاستثمار بنجاح.');
    }

    /**
     * GET /admin/investments/{investment}/deals
     * الصفقات المرتبط بها الاستثمار (من خلال جدول deal_fundings)
     */
    public function deals(Investment $investment)
    {
        $investment->load(['investor', 'deals' => function ($q) {
            $q->withPivot(['amount_allocated', 'notes', 'created_at']);
        }]);

        return view('admin.sections.investments.deals', compact('investment'));
    }

    /**
     * GET /admin/investments/{investment}/transactions
     * حركات هذا الاستثمار فقط
     */
    public function transactions(Request $request, Investment $investment)
    {
        $type = trim((string) $request->get('type', ''));
        $from = $request->get('from');
        $to   = $request->get('to');

        $transactions = Transaction::query()
            ->where('investment_id', $investment->id)
            ->when($type !== '', fn($q) => $q->where('type', $type))
            ->when($from, fn($q) => $q->whereDate('trx_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('trx_date', '<=', $to))
            ->orderByDesc('trx_date')
            ->paginate(25)
            ->withQueryString();

        return view('admin.sections.investments.transactions', compact(
            'investment',
            'transactions',
            'type',
            'from',
            'to'
        ));
    }
}
