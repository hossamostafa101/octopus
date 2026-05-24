<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Investor;
use App\Models\Investment;
use App\Models\Deal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * GET /admin/transactions
     * دفتر الحركات المالية مع فلاتر
     */
    public function index(Request $request)
    {
        $type         = trim((string) $request->get('type', ''));
        $investorId   = $request->get('investor_id');
        $investmentId = $request->get('investment_id');
        $dealId       = $request->get('deal_id');
        $from         = $request->get('from');
        $to           = $request->get('to');
        $q            = trim((string) $request->get('q', ''));

        $transactions = Transaction::with(['investor', 'investment', 'deal'])
            ->when($type !== '', fn($q2) => $q2->where('type', $type))
            ->when($investorId, fn($q2) => $q2->where('investor_id', $investorId))
            ->when($investmentId, fn($q2) => $q2->where('investment_id', $investmentId))
            ->when($dealId, fn($q2) => $q2->where('deal_id', $dealId))
            ->when($from, fn($q2) => $q2->whereDate('trx_date', '>=', $from))
            ->when($to, fn($q2) => $q2->whereDate('trx_date', '<=', $to))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->orWhere('reference', 'like', "%{$q}%")
                       ->orWhere('notes', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('trx_date')
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();

        // بيانات للفلاتر (Dropdowns)
        $investors = Investor::orderBy('name')->get(['id', 'name']);
        $investments = Investment::orderByDesc('id')->get(['id', 'investor_id']);
        $deals = Deal::orderByDesc('id')->get(['id', 'name']);

        return view('admin.sections.transactions.index', compact(
            'transactions',
            'type',
            'investorId',
            'investmentId',
            'dealId',
            'from',
            'to',
            'q',
            'investors',
            'investments',
            'deals'
        ));
    }

    /**
     * GET /admin/transactions/{transaction}
     * عرض تفاصيل حركة واحدة
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['investor', 'investment', 'deal']);

        return view('admin.sections.transactions.show', compact('transaction'));
    }

    /**
     * GET /admin/transactions/adjustments/create
     * فورم إنشاء تسوية يدوية (Adjustment)
     */
    public function createAdjustment()
    {
        $investors = Investor::orderBy('name')->get(['id', 'name']);
        $investments = Investment::orderByDesc('id')->get(['id', 'investor_id']);
        $deals = Deal::orderByDesc('id')->get(['id', 'name']);

        return view('admin.sections.transactions.create_adjustment', compact(
            'investors',
            'investments',
            'deals'
        ));
    }

    /**
     * POST /admin/transactions/adjustments
     * حفظ تسوية يدوية جديدة
     */
    public function storeAdjustment(Request $request)
    {
        $data = $request->validate([
            // نحصر الـ type على adjustment فقط علشان ماحدش يعمل invest_in أو غيره يدوي
            'type'          => ['required', 'in:adjustment'],
            'investor_id'   => ['nullable', 'exists:investors,id'],
            'investment_id' => ['nullable', 'exists:investments,id'],
            'deal_id'       => ['nullable', 'exists:deals,id'],
            'amount'        => ['required', 'numeric', 'not_in:0'],
            'trx_date'      => ['nullable', 'date'],
            'reference'     => ['nullable', 'string', 'max:255'],
            'notes'         => ['nullable', 'string'],
        ]);

        // لو مفيش تاريخ، نستخدم تاريخ اليوم
        if (empty($data['trx_date'])) {
            $data['trx_date'] = now();
        }

        // ممكن هنا لو investment_id موجود ومافيش investor_id نجيبه من الاستثمار
        if (empty($data['investor_id']) && !empty($data['investment_id'])) {
            $investment = Investment::find($data['investment_id']);
            if ($investment) {
                $data['investor_id'] = $investment->investor_id;
            }
        }

        $data['created_by'] = Auth::id();

        $transaction = Transaction::create($data);

        return redirect()
            ->route('admin.transactions.show', $transaction)
            ->with('success', 'تم تسجيل التسوية المالية بنجاح.');
    }

    /**
     * DELETE /admin/transactions/{transaction}
     * لا نسمح بحذف أي حركة إلا لو نوعها adjustment
     */
    public function destroy(Transaction $transaction)
    {
        if ($transaction->type !== 'adjustment') {
            return back()->with('error', 'لا يمكن حذف الحركات الناتجة عن العمليات الآلية، يمكن حذف التسويات اليدوية فقط.');
        }

        $transaction->delete();

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'تم حذف التسوية بنجاح.');
    }
}
