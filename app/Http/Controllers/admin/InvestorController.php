<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Investor;
use App\Models\Investment;
use App\Models\Transaction;
use App\Models\ReturnPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvestorController extends Controller
{
   private function buildInvestorQuery(Request $request)
    {
        $q      = trim((string) $request->get('q', ''));
        $status = trim((string) $request->get('status', ''));

        $query = Investor::query();

        if ($q !== '') {
            $query->where(function ($qq) use ($q) {
                $qq->where('name', 'like', "%{$q}%")
                   ->orWhere('phone', 'like', "%{$q}%")
                   ->orWhere('email', 'like', "%{$q}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $q      = $request->get('q');
        $status = $request->get('status');

        $investors = $this->buildInvestorQuery($request)
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.sections.investors.index', compact(
            'investors',
            'q',
            'status'
        ));
    }

    /**
     * GET /admin/investors/create
     */
    public function create()
    {
        return view('admin.sections.investors.create');
    }

    /**
     * POST /admin/investors
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'phone'       => ['nullable', 'string', 'max:255'],
            'email'       => ['nullable', 'email', 'max:255'],
            'national_id' => ['nullable', 'string', 'max:255'],
            'address'     => ['nullable', 'string', 'max:255'],
            'notes'       => ['nullable', 'string'],
            'status'      => ['nullable', 'in:active,inactive,closed'],
        ]);

        $data['status'] = $data['status'] ?? 'active';
        $data['created_by'] = Auth::id();

        $investor = Investor::create($data);

        return redirect()
            ->route('admin.investors.show', $investor)
            ->with('success', 'تم إنشاء المستثمر بنجاح.');
    }

    /**
     * GET /admin/investors/{investor}
     */
    public function show(Investor $investor)
    {
        // Quick KPIs (حاسبات سريعة)
        $stats = $this->buildInvestorStats($investor->id);

        // Latest activity (آخر حركة)
        $latestInvestments = Investment::where('investor_id', $investor->id)
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $latestReturns = ReturnPayment::where('investor_id', $investor->id)
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('admin.sections.investors.show', compact('investor', 'stats', 'latestInvestments', 'latestReturns'));
    }

    /**
     * GET /admin/investors/{investor}/edit
     */
    public function edit(Investor $investor)
    {
        return view('admin.sections.investors.edit', compact('investor'));
    }

    /**
     * PUT/PATCH /admin/investors/{investor}
     */
    public function update(Request $request, Investor $investor)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'phone'       => ['nullable', 'string', 'max:255'],
            'email'       => ['nullable', 'email', 'max:255'],
            'national_id' => ['nullable', 'string', 'max:255'],
            'address'     => ['nullable', 'string', 'max:255'],
            'notes'       => ['nullable', 'string'],
            'status'      => ['required', 'in:active,inactive,closed'],
        ]);

        $investor->update($data);

        return redirect()
            ->route('admin.investors.show', $investor)
            ->with('success', 'تم تحديث المستثمر بنجاح.');
    }

    /**
     * DELETE /admin/investors/{investor}
     * ملاحظة: الأفضل "Soft delete" بس طالما مفيش soft deletes في SQL،
     * خلّينا نمنع الحذف لو عليه بيانات مالية.
     */
    public function destroy(Investor $investor)
    {
        $hasInvestments = Investment::where('investor_id', $investor->id)->exists();
        $hasTransactions = Transaction::where('investor_id', $investor->id)->exists();
        $hasReturns = ReturnPayment::where('investor_id', $investor->id)->exists();

        if ($hasInvestments || $hasTransactions || $hasReturns) {
            return back()->with('error', 'لا يمكن حذف المستثمر لأنه مرتبط ببيانات مالية. يمكنك تغييره إلى Closed.');
        }

        $investor->delete();

        return redirect()
            ->route('admin.investors.index')
            ->with('success', 'تم حذف المستثمر بنجاح.');
    }

    /**
     * GET /admin/investors/{investor}/investments
     */
    public function investments(Request $request, Investor $investor)
    {
        $status = trim((string) $request->get('status', ''));

        $investments = Investment::query()
            ->where('investor_id', $investor->id)
            ->when($status !== '', fn($q) => $q->where('status', $status))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $stats = $this->buildInvestorStats($investor->id);

        return view('admin.sections.investors.investments', compact('investor', 'investments', 'status', 'stats'));
    }

    /**
     * GET /admin/investors/{investor}/transactions
     */
    public function transactions(Request $request, Investor $investor)
    {
        $type = trim((string) $request->get('type', ''));
        $from = $request->get('from'); // yyyy-mm-dd
        $to   = $request->get('to');   // yyyy-mm-dd

        $transactions = Transaction::query()
            ->where('investor_id', $investor->id)
            ->when($type !== '', fn($q) => $q->where('type', $type))
            ->when($from, fn($q) => $q->whereDate('trx_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('trx_date', '<=', $to))
            ->orderByDesc('trx_date')
            ->paginate(25)
            ->withQueryString();

        $stats = $this->buildInvestorStats($investor->id);

        return view('admin.sections.investors.transactions', compact('investor', 'transactions', 'type', 'from', 'to', 'stats'));
    }

    /**
     * GET /admin/investors/{investor}/returns
     */
    public function returns(Request $request, Investor $investor)
    {
        $status = trim((string) $request->get('status', ''));

        $returns = ReturnPayment::query()
            ->where('investor_id', $investor->id)
            ->when($status !== '', fn($q) => $q->where('status', $status))
            ->orderByDesc('return_date')
            ->paginate(25)
            ->withQueryString();

        $stats = $this->buildInvestorStats($investor->id);

        return view('admin.sections.investors.returns', compact('investor', 'returns', 'status', 'stats'));
    }

    /**
     * GET /admin/investors/{investor}/statement
     * كشف حساب: تلخيص + جدول حركة
     */
    public function statement(Request $request, Investor $investor)
    {
        $from = $request->get('from'); // yyyy-mm-dd
        $to   = $request->get('to');   // yyyy-mm-dd

        $stats = $this->buildInvestorStats($investor->id, $from, $to);

        // حركة مبسطة من جدول transactions
        $trx = Transaction::query()
            ->where('investor_id', $investor->id)
            ->when($from, fn($q) => $q->whereDate('trx_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('trx_date', '<=', $to))
            ->orderBy('trx_date')
            ->get();

        // حركة الاستردادات (رأس مال + أرباح)
        $returns = ReturnPayment::query()
            ->where('investor_id', $investor->id)
            ->whereIn('status', ['approved']) // لو عندك Pending/Rejected
            ->when($from, fn($q) => $q->whereDate('return_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('return_date', '<=', $to))
            ->orderBy('return_date')
            ->get();

        /**
         * لو عايز كشف حساب "موحد" Timeline واحد:
         * - تقدر تدمج $trx و $returns في Collection واحدة وتعمل sort by date في الـ view.
         */

        return view('admin.sections.investors.statement', compact('investor', 'stats', 'trx', 'returns', 'from', 'to'));
    }

    /**
     * =========================
     * Helpers
     * =========================
     */

    /**
     * تجميع أرقام المستثمر (إجمالي مدفوع / أرباح مستردة / رأس مال مسترد / المتبقي)
     *
     * NOTE:
     * - هنا اعتمدت على جدول investments + returns لأنه أوضح كـ "حقيقة مالية"
     * - لو انت هتعتمد على transactions كمصدر وحيد، نقدر نغيّر الحسابات accordingly.
     */
    private function buildInvestorStats(int $investorId, ?string $from = null, ?string $to = null): array
    {
        // Total capital paid (from investments)
        $paidQuery = Investment::query()->where('investor_id', $investorId);
        if ($from) $paidQuery->whereDate('created_at', '>=', $from);
        if ($to)   $paidQuery->whereDate('created_at', '<=', $to);
        $totalPaid = (float) $paidQuery->sum('amount_paid');

        // Returns approved only
        $returnsQuery = ReturnPayment::query()
            ->where('investor_id', $investorId)
            ->whereIn('status', ['approved']);

        if ($from) $returnsQuery->whereDate('return_date', '>=', $from);
        if ($to)   $returnsQuery->whereDate('return_date', '<=', $to);

        $totalCapitalReturned = (float) (clone $returnsQuery)->sum('capital_amount');
        $totalProfitReturned  = (float) (clone $returnsQuery)->sum('profit_amount');

        // Remaining capital (simple)
        $capitalRemaining = max(0, $totalPaid - $totalCapitalReturned);

        return [
            'total_paid'            => $totalPaid,
            'total_capital_returned'=> $totalCapitalReturned,
            'total_profit_returned' => $totalProfitReturned,
            'capital_remaining'     => $capitalRemaining,
        ];
    }



        public function exportCsv(Request $request)
    {
        $investors = $this->buildInvestorQuery($request)
            ->orderBy('id')
            ->get(['id', 'name', 'phone', 'email', 'status', 'created_at']);

        $fileName = 'investors_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function () use ($investors) {
            $handle = fopen('php://output', 'w');

            // BOM علشان Excel يقرأ UTF-8 عربي صح
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // العناوين
            fputcsv($handle, ['ID', 'الاسم', 'الهاتف', 'البريد', 'الحالة', 'تاريخ الإنشاء']);

            foreach ($investors as $inv) {
                if ($inv->status === 'active') {
                    $statusText = 'نشط';
                } elseif ($inv->status === 'inactive') {
                    $statusText = 'متوقف';
                } else {
                    $statusText = 'مغلق';
                }

                fputcsv($handle, [
                    $inv->id,
                    $inv->name,
                    $inv->phone,
                    $inv->email,
                    $statusText,
                    optional($inv->created_at)->format('Y-m-d'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }


        public function print(Request $request)
    {
        $investors = $this->buildInvestorQuery($request)
            ->orderBy('id')
            ->get();

        return view('admin.sections.investors.print', compact('investors'));
    }

}
