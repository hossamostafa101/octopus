<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ReturnPayment;
use App\Models\Investment;
use App\Models\Investor;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    /**
     * GET /admin/returns
     * قائمة الاستردادات مع فلاتر
     */
    public function index(Request $request)
    {
        $status      = trim((string) $request->get('status', ''));
        $investorId  = $request->get('investor_id');
        $investmentId= $request->get('investment_id');
        $from        = $request->get('from');
        $to          = $request->get('to');

        $returns = ReturnPayment::with(['investor', 'investment'])
            ->when($status !== '', fn($q) => $q->where('status', $status))
            ->when($investorId, fn($q) => $q->where('investor_id', $investorId))
            ->when($investmentId, fn($q) => $q->where('investment_id', $investmentId))
            ->when($from, fn($q) => $q->whereDate('return_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('return_date', '<=', $to))
            ->orderByDesc('return_date')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $investors   = Investor::orderBy('name')->get(['id','name']);
        $investments = Investment::orderByDesc('id')->get(['id','investor_id','amount_paid']);

        return view('admin.sections.returns.index', compact(
            'returns',
            'investors',
            'investments',
            'status',
            'investorId',
            'investmentId',
            'from',
            'to'
        ));
    }

    /**
     * GET /admin/returns/create
     * إنشاء استرداد عام (اختيار الاستثمار من القائمة)
     */
    public function create()
    {
        $investments = Investment::with('investor')
            ->orderByDesc('id')
            ->get();

        return view('admin.sections.returns.create', compact('investments'));
    }

    /**
     * POST /admin/returns
     * حفظ استرداد جديد (اختيار الاستثمار من الفورم)
     */
    public function store(Request $request)
    {
        // نتحقق من الاستثمار أولاً
        $request->validate([
            'investment_id' => ['required', 'exists:investments,id'],
        ]);

        $investment = Investment::with('investor')->findOrFail($request->input('investment_id'));

        $data = $this->validateReturnData($request);

        // تأكد أن في رأس مال أو ربح
        if ($data['capital_amount'] <= 0 && $data['profit_amount'] <= 0) {
            return back()->withInput()->withErrors([
                'capital_amount' => 'يجب إدخال مبلغ لرأس المال أو الأرباح على الأقل.',
            ]);
        }

        // تحقق من عدم تجاوز رأس المال الأساسي عند الاسترداد
        if ($data['capital_amount'] > 0 && !$this->canReturnCapital($investment->id, $data['capital_amount'])) {
            return back()->withInput()->withErrors([
                'capital_amount' => 'مجموع رأس المال المسترد سيتجاوز مبلغ الاستثمار الأصلي.',
            ]);
        }

        DB::transaction(function () use ($investment, $data) {
            // إنشاء استرداد بحالة pending (قيد الاعتماد)
            ReturnPayment::create([
                'investor_id'   => $investment->investor_id,
                'investment_id' => $investment->id,
                'capital_amount'=> $data['capital_amount'],
                'profit_amount' => $data['profit_amount'],
                'return_date'   => $data['return_date'] ?? now(),
                'status'        => 'pending', // لن تُحتسب في الإحصائيات حتى يتم اعتمادها
                'approved_by'   => null,
                'approved_at'   => null,
                'notes'         => $data['notes'] ?? null,
                'created_by'    => Auth::id(),
            ]);
        });

        return redirect()
            ->route('admin.returns.index')
            ->with('success', 'تم تسجيل طلب الاسترداد بنجاح (قيد الاعتماد).');
    }

    /**
     * GET /admin/investments/{investment}/returns/create
     * فورم استرداد مخصص لاستثمار معيّن (Pre-selected)
     */
    public function createForInvestment(Investment $investment)
    {
        $investment->load('investor');

        return view('admin.sections.returns.create_for_investment', compact('investment'));
    }

    /**
     * POST /admin/investments/{investment}/returns
     * حفظ استرداد لاستثمار معيّن
     */
    public function storeForInvestment(Request $request, Investment $investment)
    {
        $investment->load('investor');

        $data = $this->validateReturnData($request);

        if ($data['capital_amount'] <= 0 && $data['profit_amount'] <= 0) {
            return back()->withInput()->withErrors([
                'capital_amount' => 'يجب إدخال مبلغ لرأس المال أو الأرباح على الأقل.',
            ]);
        }

        if ($data['capital_amount'] > 0 && !$this->canReturnCapital($investment->id, $data['capital_amount'])) {
            return back()->withInput()->withErrors([
                'capital_amount' => 'مجموع رأس المال المسترد سيتجاوز مبلغ الاستثمار الأصلي.',
            ]);
        }

        DB::transaction(function () use ($investment, $data) {
            ReturnPayment::create([
                'investor_id'   => $investment->investor_id,
                'investment_id' => $investment->id,
                'capital_amount'=> $data['capital_amount'],
                'profit_amount' => $data['profit_amount'],
                'return_date'   => $data['return_date'] ?? now(),
                'status'        => 'pending',
                'approved_by'   => null,
                'approved_at'   => null,
                'notes'         => $data['notes'] ?? null,
                'created_by'    => Auth::id(),
            ]);
        });

        return redirect()
            ->route('admin.investments.show', $investment)
            ->with('success', 'تم تسجيل طلب الاسترداد (قيد الاعتماد).');
    }

    /**
     * GET /admin/returns/{return}
     * عرض تفاصيل استرداد
     */
    public function show(ReturnPayment $return)
    {
        $return->load(['investor', 'investment']);

        // ممكن تجيب هنا آخر Transactions مرتبطة بالاستثمار لو حابب تعرضها في الصفحة
        $investmentTransactions = Transaction::where('investment_id', $return->investment_id)
            ->orderByDesc('trx_date')
            ->limit(10)
            ->get();

        return view('admin.sections.returns.show', compact('return', 'investmentTransactions'));
    }

    /**
     * POST /admin/returns/{return}/approve
     * اعتماد استرداد → إنشاء حركات مالية وتعديل حالة الاستثمار
     */
    public function approve(ReturnPayment $return)
    {
        if ($return->status === 'approved') {
            return back()->with('info', 'تم اعتماد هذا الاسترداد مسبقًا.');
        }

        if ($return->status === 'rejected') {
            return back()->with('error', 'لا يمكن اعتماد استرداد مرفوض.');
        }

        $investment = Investment::findOrFail($return->investment_id);

        // تحقق من حدود رأس المال قبل الاعتماد
        if ($return->capital_amount > 0 && !$this->canReturnCapital($investment->id, $return->capital_amount, $return->id)) {
            return back()->withErrors([
                'capital_amount' => 'مجموع رأس المال المسترد سيتجاوز مبلغ الاستثمار الأصلي.',
            ]);
        }

        DB::transaction(function () use ($return, $investment) {
            // تحديث حالة الاسترداد إلى approved
            $return->status      = 'approved';
            $return->approved_by = Auth::id();
            $return->approved_at = now();
            $return->save();

            // إنشاء حركة مالية لرأس المال إن وُجد
            if ($return->capital_amount > 0) {
                Transaction::create([
                    'type'          => 'capital_return',
                    'investor_id'   => $return->investor_id,
                    'investment_id' => $return->investment_id,
                    'deal_id'       => null,
                    'amount'        => $return->capital_amount,
                    'trx_date'      => $return->return_date ?? now(),
                    'reference'     => 'RET-CAP-' . $return->id,
                    'notes'         => 'استرداد رأس مال',
                    'created_by'    => Auth::id(),
                ]);
            }

            // إنشاء حركة مالية للأرباح إن وُجدت
            if ($return->profit_amount > 0) {
                Transaction::create([
                    'type'          => 'profit_return',
                    'investor_id'   => $return->investor_id,
                    'investment_id' => $return->investment_id,
                    'deal_id'       => null,
                    'amount'        => $return->profit_amount,
                    'trx_date'      => $return->return_date ?? now(),
                    'reference'     => 'RET-PRF-' . $return->id,
                    'notes'         => 'صرف أرباح',
                    'created_by'    => Auth::id(),
                ]);
            }

            // تحديث حالة الاستثمار (active / partially_returned / fully_returned)
            $this->updateInvestmentStatus($investment);
        });

        return back()->with('success', 'تم اعتماد الاسترداد وتسجيل الحركات المالية.');
    }

    /**
     * POST /admin/returns/{return}/reject
     * رفض استرداد (لن يتم إنشاء حركات مالية)
     */
    public function reject(ReturnPayment $return)
    {
        if ($return->status === 'approved') {
            return back()->with('error', 'لا يمكن رفض استرداد تم اعتماده بالفعل.');
        }

        if ($return->status === 'rejected') {
            return back()->with('info', 'هذا الاسترداد مرفوض مسبقًا.');
        }

        $return->status      = 'rejected';
        $return->approved_by = Auth::id();   // الشخص الذي اتخذ قرار الرفض
        $return->approved_at = now();
        $return->save();

        return back()->with('success', 'تم رفض الاسترداد.');
    }

    /**
     * =========================
     * Helpers
     * =========================
     */

    /**
     * Validate common return fields (حقل الاستثمار يتعامل معه كل أكشن لوحده)
     */
    private function validateReturnData(Request $request): array
    {
        $data = $request->validate([
            'capital_amount' => ['nullable', 'numeric', 'min:0'],
            'profit_amount'  => ['nullable', 'numeric', 'min:0'],
            'return_date'    => ['nullable', 'date'],
            'notes'          => ['nullable', 'string'],
        ]);

        // Normalize null → 0
        $data['capital_amount'] = isset($data['capital_amount']) ? (float)$data['capital_amount'] : 0.0;
        $data['profit_amount']  = isset($data['profit_amount']) ? (float)$data['profit_amount'] : 0.0;

        return $data;
    }

    /**
     * هل يمكن استرداد هذا القدر من رأس المال بدون تجاوز المبلغ الأساسي؟
     *
     * @param int $investmentId
     * @param float $newCapitalAmount
     * @param int|null $ignoreReturnId  استثناء استرداد معيّن من الحساب (في حالة التعديل أو الاعتماد)
     */
    private function canReturnCapital(int $investmentId, float $newCapitalAmount, ?int $ignoreReturnId = null): bool
    {
        $investment = Investment::findOrFail($investmentId);

        $query = ReturnPayment::where('investment_id', $investmentId)
            ->where('status', 'approved');

        if ($ignoreReturnId) {
            $query->where('id', '!=', $ignoreReturnId);
        }

        $alreadyReturned = (float) $query->sum('capital_amount');

        return ($alreadyReturned + $newCapitalAmount) <= (float)$investment->amount_paid;
    }

    /**
     * تحديث حالة الاستثمار بناءً على مجموع رأس المال المسترد المعتمد
     */
    private function updateInvestmentStatus(Investment $investment): void
    {
        $capitalApproved = (float) ReturnPayment::where('investment_id', $investment->id)
            ->where('status', 'approved')
            ->sum('capital_amount');

        $amountPaid = (float) $investment->amount_paid;

        if ($capitalApproved <= 0) {
            $newStatus = 'active';
        } elseif ($capitalApproved < $amountPaid) {
            $newStatus = 'partially_returned';
        } else {
            $newStatus = 'fully_returned';
        }

        if ($investment->status !== $newStatus) {
            $investment->status = $newStatus;
            $investment->save();
        }
    }
}
