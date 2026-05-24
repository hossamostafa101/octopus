<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\DealFunding;
use App\Models\Investment;
use App\Models\Investor;
use App\Models\Transaction;
use App\Models\ReturnPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DealController extends Controller
{
    /**
     * GET /admin/deals
     * قائمة الصفقات مع فلاتر بسيطة
     */
    public function index(Request $request)
    {
        $q        = trim((string) $request->get('q', ''));
        $status   = trim((string) $request->get('status', ''));
        $from     = $request->get('from');
        $to       = $request->get('to');
        $company  = trim((string) $request->get('company', ''));

        $deals = Deal::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('name', 'like', "%{$q}%")
                       ->orWhere('id', (int)$q);
                });
            })
            ->when($company !== '', fn($q2) => $q2->where('company_name', 'like', "%{$company}%"))
            ->when($status !== '', fn($q2) => $q2->where('status', $status))
            ->when($from, fn($q2) => $q2->whereDate('start_date', '>=', $from))
            ->when($to, fn($q2) => $q2->whereDate('start_date', '<=', $to))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.sections.deals.index', compact(
            'deals',
            'q',
            'status',
            'from',
            'to',
            'company'
        ));
    }

    /**
     * GET /admin/deals/create
     */
    public function create()
    {
        return view('admin.sections.deals.create');
    }

    /**
     * POST /admin/deals
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'start_date'   => ['nullable', 'date'],
            'end_date'     => ['nullable', 'date'],
            'status'       => ['nullable', 'in:open,active,closed,cancelled'],
            'notes'        => ['nullable', 'string'],
        ]);

        $data['status']      = $data['status'] ?? 'open';
        $data['capital_used'] = 0;
        $data['profit_total'] = 0;
        $data['created_by']   = Auth::id();

        $deal = Deal::create($data);

        return redirect()
            ->route('admin.deals.show', $deal)
            ->with('success', 'تم إنشاء الصفقة بنجاح.');
    }

    /**
     * GET /admin/deals/{deal}
     * عرض تفاصيل الصفقة + إحصائيات
     */
    public function show(Deal $deal)
    {
        $deal->load(['fundings.investment.investor']);

        $stats = $this->buildDealStats($deal);

        // آخر الحركات على الصفقة
        $transactions = Transaction::where('deal_id', $deal->id)
            ->orderByDesc('trx_date')
            ->limit(30)
            ->get();

        return view('admin.sections.deals.show', compact(
            'deal',
            'stats',
            'transactions'
        ));
    }

    /**
     * GET /admin/deals/{deal}/edit
     */
    public function edit(Deal $deal)
    {
        return view('admin.sections.deals.edit', compact('deal'));
    }

    /**
     * PUT /admin/deals/{deal}
     */
    public function update(Request $request, Deal $deal)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'start_date'   => ['nullable', 'date'],
            'end_date'     => ['nullable', 'date'],
            'status'       => ['required', 'in:open,active,closed,cancelled'],
            'notes'        => ['nullable', 'string'],
        ]);

        $deal->update($data);

        return redirect()
            ->route('admin.deals.show', $deal)
            ->with('success', 'تم تحديث بيانات الصفقة بنجاح.');
    }

    /**
     * DELETE /admin/deals/{deal}
     * منع الحذف لو عليها تمويل أو حركات
     */
    public function destroy(Deal $deal)
    {
        $hasFundings     = DealFunding::where('deal_id', $deal->id)->exists();
        $hasTransactions = Transaction::where('deal_id', $deal->id)->exists();

        if ($hasFundings || $hasTransactions) {
            return back()->with('error', 'لا يمكن حذف الصفقة لأنها مرتبطة بتمويلات أو حركات مالية.');
        }

        $deal->delete();

        return redirect()
            ->route('admin.deals.index')
            ->with('success', 'تم حذف الصفقة بنجاح.');
    }

    /**
     * GET /admin/deals/{deal}/fundings
     * عرض التمويلات (الاستثمارات المرتبطة بالصفقة)
     */
    public function fundings(Deal $deal)
    {
        $deal->load(['fundings.investment.investor']);

        // نجيب كل الاستثمارات علشان فورم إضافة تمويل جديد
        $investments = Investment::with('investor')
            ->orderByDesc('id')
            ->get();

        $stats = $this->buildDealStats($deal);

        return view('admin.sections.deals.fundings', compact(
            'deal',
            'investments',
            'stats'
        ));
    }

    /**
     * POST /admin/deals/{deal}/allocate
     * ربط استثمار بالصفقة (deal_fundings)
     */
   public function allocateFunding(Request $request, Deal $deal) 
{
    $data = $request->validate([
        'investment_id'    => ['required', 'exists:investments,id'],
        'amount_allocated' => ['required', 'numeric', 'min:0.01'],
        'notes'            => ['nullable', 'string'],
    ]);

    $investment = Investment::with('investor')->findOrFail($data['investment_id']);

    // حساب المتاح من الاستثمار = المبلغ الأصلي - مجموع المخصص سابقاً
    $alreadyAllocated = (float) DealFunding::where('investment_id', $investment->id)
        ->sum('amount_allocated');

    $available = (float) $investment->amount_paid - $alreadyAllocated;

    if ($data['amount_allocated'] > $available + 0.00001) {
        return back()->withInput()->withErrors([
            'amount_allocated' => 'المبلغ المطلوب تخصيصه أكبر من المتاح في هذا الاستثمار.',
        ]);
    }

    DB::transaction(function () use ($deal, $investment, $data) {
        // 🔒 نقفل الصفوف دي للكتابة عشان التوازي (اختياري لكن أفضل)
        $funding = DealFunding::where('deal_id', $deal->id)
            ->where('investment_id', $investment->id)
            ->lockForUpdate()
            ->first();

        $allocatedPortion = (float) $data['amount_allocated'];

        if ($funding) {
            // لو فيه تمويل قديم لنفس (الصفقة، الاستثمار) → نزود عليه
            $funding->amount_allocated += $allocatedPortion;

            if (!empty($data['notes'])) {
                // نضيف الملاحظة الجديدة تحت القديمة
                $oldNotes      = trim($funding->notes ?? '');
                $newNote       = trim($data['notes']);
                $funding->notes = $oldNotes
                    ? ($oldNotes . "\n" . $newNote)
                    : $newNote;
            }

            $funding->save();
        } else {
            // أول مرة نربط الاستثمار بالصفقة → نعمل صف جديد
            $funding = DealFunding::create([
                'deal_id'          => $deal->id,
                'investment_id'    => $investment->id,
                'amount_allocated' => $allocatedPortion,
                'notes'            => $data['notes'] ?? null,
                'created_by'       => Auth::id(),
            ]);
        }

        // حركة داخلية توضح تخصيص "الجزء الجديد" بس
        Transaction::create([
            'type'          => 'deal_allocate',
            'investor_id'   => $investment->investor_id,
            'investment_id' => $investment->id,
            'deal_id'       => $deal->id,
            'amount'        => $allocatedPortion,
            'trx_date'      => now(),
            'reference'     => 'ALLOC-' . $deal->id . '-' . $funding->id,
            'notes'         => 'تخصيص مبلغ من الاستثمار للصفقة',
            'created_by'    => Auth::id(),
        ]);

        // إعادة حساب رأس المال المستخدم في الصفقة
        $this->recalcCapitalUsed($deal->fresh('fundings'));
    });

    return back()->with('success', 'تم تخصيص المبلغ للصفقة بنجاح.');
}


    /**
     * DELETE /admin/deals/{deal}/allocate/{funding}
     * إزالة تخصيص استثمار من الصفقة
     */
    public function removeFunding(Deal $deal, DealFunding $funding)
    {
        if ($funding->deal_id !== $deal->id) {
            abort(404);
        }

        // ممكن نمنع الحذف لو فيه حركات ربح مرتبطة بين نفس الصفقة والاستثمار
        $hasRelatedTransactions = Transaction::where('deal_id', $deal->id)
            ->where('investment_id', $funding->investment_id)
            ->exists();

        if ($hasRelatedTransactions) {
            return back()->with('error', 'لا يمكن حذف التمويل لأنه مرتبط بحركات مالية (أرباح/استردادات).');
        }

        DB::transaction(function () use ($deal, $funding) {
            $funding->delete();
            $this->recalcCapitalUsed($deal);
        });

        return back()->with('success', 'تم حذف التمويل من الصفقة.');
    }

    /**
     * POST /admin/deals/{deal}/profit
     * تسجيل ربح على مستوى الصفقة (قبل التوزيع)
     */
    public function addProfit(Request $request, Deal $deal)
    {
        $data = $request->validate([
            'amount'   => ['required', 'numeric', 'min:0.01'],
            'trx_date' => ['nullable', 'date'],
            'notes'    => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($deal, $data) {
            $amount   = (float)$data['amount'];
            $trxDate  = $data['trx_date'] ?? now();

            // حركة "ربح صفقة"
            Transaction::create([
                'type'          => 'deal_profit',
                'investor_id'   => null,
                'investment_id' => null,
                'deal_id'       => $deal->id,
                'amount'        => $amount,
                'trx_date'      => $trxDate,
                'reference'     => 'DEAL-PROFIT-' . $deal->id,
                'notes'         => $data['notes'] ?? 'تسجيل ربح للصفقة',
                'created_by'    => Auth::id(),
            ]);

            // تحديث إجمالي أرباح الصفقة
            $deal->profit_total = (float)($deal->profit_total ?? 0) + $amount;
            $deal->save();
        });

        return back()->with('success', 'تم تسجيل الربح للصفقة بنجاح.');
    }

    /**
     * POST /admin/deals/{deal}/distribute-profit
     * توزيع جزء من أرباح الصفقة على الاستثمارات الممولة لها
     */
    public function distributeProfit(Request $request, Deal $deal)
    {
        $data = $request->validate([
            'amount'            => ['required', 'numeric', 'min:0.01'],
            'distribution_date' => ['nullable', 'date'],
            'notes'             => ['nullable', 'string'],
        ]);

        $stats = $this->buildDealStats($deal);
        $amountToDistribute = (float)$data['amount'];

        if ($amountToDistribute > $stats['profit_remaining'] + 0.00001) {
            return back()->withInput()->withErrors([
                'amount' => 'المبلغ المطلوب توزيعه أكبر من الأرباح المتاحة (غير الموزعة).',
            ]);
        }

        $fundings = DealFunding::with('investment.investor')
            ->where('deal_id', $deal->id)
            ->get();

        if ($fundings->isEmpty()) {
            return back()->withErrors([
                'amount' => 'لا يمكن توزيع الأرباح لأنه لا توجد استثمارات ممولة لهذه الصفقة.',
            ]);
        }

        $totalAllocated = (float)$fundings->sum('amount_allocated');
        if ($totalAllocated <= 0) {
            return back()->withErrors([
                'amount' => 'إجمالي التمويل للصفقة يساوي صفر، لا يمكن حساب نسب التوزيع.',
            ]);
        }

        $distributionDate = $data['distribution_date'] ?? now();

        DB::transaction(function () use ($deal, $fundings, $totalAllocated, $amountToDistribute, $distributionDate, $data) {
            $remaining = $amountToDistribute;
            $count     = $fundings->count();
            $index     = 0;

            foreach ($fundings as $funding) {
                $index++;

                // آخر واحد ياخد الباقي لتفادي فروق التقريب
                if ($index === $count) {
                    $share = $remaining;
                } else {
                    $ratio = (float)$funding->amount_allocated / $totalAllocated;
                    $share = round($amountToDistribute * $ratio, 2);
                    $remaining -= $share;
                }

                if ($share <= 0) {
                    continue;
                }

                $investment = $funding->investment;
                if (!$investment || !$investment->investor) {
                    continue;
                }

                // إنشاء استرداد أرباح Approved مباشرة (توزيع)
                $return = ReturnPayment::create([
                    'investor_id'   => $investment->investor_id,
                    'investment_id' => $investment->id,
                    'capital_amount'=> 0,
                    'profit_amount' => $share,
                    'return_date'   => $distributionDate,
                    'status'        => 'approved',
                    'approved_by'   => Auth::id(),
                    'approved_at'   => now(),
                    'notes'         => $data['notes'] ?? 'توزيع أرباح من الصفقة #' . $deal->id,
                    'created_by'    => Auth::id(),
                ]);

                // حركة مالية للأرباح الموزعة
                Transaction::create([
                    'type'          => 'profit_return',
                    'investor_id'   => $investment->investor_id,
                    'investment_id' => $investment->id,
                    'deal_id'       => $deal->id,
                    'amount'        => $share,
                    'trx_date'      => $distributionDate,
                    'reference'     => 'DEAL-PRF-DIST-' . $deal->id . '-' . $return->id,
                    'notes'         => 'توزيع أرباح من الصفقة #' . $deal->id,
                    'created_by'    => Auth::id(),
                ]);
            }
        });

        return back()->with('success', 'تم توزيع الأرباح على الاستثمارات الممولة لهذه الصفقة.');
    }

    /**
     * GET /admin/deals/{deal}/transactions
     * عرض حركات الصفقة
     */
    public function transactions(Request $request, Deal $deal)
    {
        $type = trim((string) $request->get('type', ''));
        $from = $request->get('from');
        $to   = $request->get('to');

        $transactions = Transaction::query()
            ->where('deal_id', $deal->id)
            ->when($type !== '', fn($q) => $q->where('type', $type))
            ->when($from, fn($q) => $q->whereDate('trx_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('trx_date', '<=', $to))
            ->orderByDesc('trx_date')
            ->paginate(25)
            ->withQueryString();

        return view('admin.sections.deals.transactions', compact(
            'deal',
            'transactions',
            'type',
            'from',
            'to'
        ));
    }

    /**
     * =========================
     * Helpers
     * =========================
     */

    /**
     * إعادة حساب رأس المال المستخدم في الصفقة = مجموع التمويلات
     */
    private function recalcCapitalUsed(Deal $deal): void
    {
        $capital = (float) DealFunding::where('deal_id', $deal->id)->sum('amount_allocated');
        $deal->capital_used = $capital;
        $deal->save();
    }

    /**
     * بناء إحصائيات عامة للصفقة:
     * - إجمالي التمويل
     * - عدد الاستثمارات
     * - إجمالي الربح المسجل
     * - الأرباح الموزعة
     * - الأرباح المتبقية
     */
    private function buildDealStats(Deal $deal): array
    {
        $totalFunding = (float) DealFunding::where('deal_id', $deal->id)->sum('amount_allocated');
        $investmentsCount = (int) DealFunding::where('deal_id', $deal->id)->distinct('investment_id')->count('investment_id');

        // اعتماداً على حقل profit_total في جدول deals
        $profitRecorded = (float) ($deal->profit_total ?? 0);

        // الأرباح التي تم توزيعها: مجموع حركات profit_return على الصفقة
        $profitDistributed = (float) Transaction::where('deal_id', $deal->id)
            ->where('type', 'profit_return')
            ->sum('amount');

        $profitRemaining = max(0, $profitRecorded - $profitDistributed);

        return [
            'total_funding'     => $totalFunding,
            'investments_count' => $investmentsCount,
            'profit_recorded'   => $profitRecorded,
            'profit_distributed'=> $profitDistributed,
            'profit_remaining'  => $profitRemaining,
        ];
    }
}
