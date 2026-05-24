<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * تحليل عام (مبيعات / تكلفة / مصاريف طلبية / صافي)
     * المصدر: Orders + OrderLines + OrderExpenses
     */
    public function analysis(Request $request)
    {
        $from = $request->get('from') ?: date('Y-m-01');
        $to   = $request->get('to')   ?: date('Y-m-d');

        // إجمالي المبيعات من الطلبيات (sum line_total)
        $salesTotal = (float) DB::table('orders')
            ->join('order_lines', 'order_lines.order_id', '=', 'orders.id')
            ->whereBetween('orders.order_date', [$from, $to])
            ->selectRaw('COALESCE(SUM(order_lines.line_total),0) as total')
            ->value('total');

        // تكلفة البضاعة (COGS) من snapshot
        $cogsTotal = (float) DB::table('orders')
            ->join('order_lines', 'order_lines.order_id', '=', 'orders.id')
            ->whereBetween('orders.order_date', [$from, $to])
            ->selectRaw('COALESCE(SUM(order_lines.qty * order_lines.cost_snapshot),0) as total')
            ->value('total');

        // مصاريف الطلبية المباشرة
        $directExpenses = (float) DB::table('orders')
            ->join('order_expenses', 'order_expenses.order_id', '=', 'orders.id')
            ->whereBetween('orders.order_date', [$from, $to])
            ->selectRaw('COALESCE(SUM(order_expenses.amount),0) as total')
            ->value('total');

        $profit = $salesTotal - $cogsTotal - $directExpenses;

        return view('admin.sections.reports.analysis', compact(
            'from', 'to', 'salesTotal', 'cogsTotal', 'directExpenses', 'profit'
        ));
    }

    /**
     * الآجل والمتأخرات (من Orders)
     */
    public function aging(Request $request)
    {
        $asOf = $request->get('as_of') ?: date('Y-m-d');

        // طلبيات آجلة لم تُغلق (حسب status) و لها due_date
        $query = Order::with('customer')
            ->where('is_credit', 1)
            ->whereNotNull('due_date')
            ->whereIn('status', ['confirmed','delivered','invoiced']) // غير محصلة/غير مقفولة
            ->orderBy('due_date');

        // فلتر: متأخر فقط
        if ($request->get('only_overdue') === '1') {
            $query->where('due_date', '<', $asOf);
        }

        // فلتر: مستحق خلال X أيام
        if ($days = $request->get('due_in_days')) {
            $days = (int)$days;
            if ($days > 0) {
                $query->whereBetween('due_date', [$asOf, date('Y-m-d', strtotime("+$days days", strtotime($asOf)))]);
            }
        }

        $orders = $query->paginate(25);

        return view('admin.sections.reports.aging', compact('orders', 'asOf'));
    }

    /**
     * تحميل المصروفات العامة على المبيعات
     * ملاحظة: بدون جدول مصروفات عامة (daily_entries) هنعتبر "مصاريف الطلبية المباشرة" كـ expenses
     * لو عندك مصروفات عامة في daily_entries هنبدلها بعدين.
     */
    public function overheadX(Request $request)
    {
        $from = $request->get('from') ?: date('Y-m-01');
        $to   = $request->get('to')   ?: date('Y-m-d');

        $salesTotal = (float) DB::table('orders')
            ->join('order_lines', 'order_lines.order_id', '=', 'orders.id')
            ->whereBetween('orders.order_date', [$from, $to])
            ->selectRaw('COALESCE(SUM(order_lines.line_total),0) as total')
            ->value('total');

        $expensesTotal = (float) DB::table('orders')
            ->join('order_expenses', 'order_expenses.order_id', '=', 'orders.id')
            ->whereBetween('orders.order_date', [$from, $to])
            ->selectRaw('COALESCE(SUM(order_expenses.amount),0) as total')
            ->value('total');

        $rate = $salesTotal > 0 ? ($expensesTotal / $salesTotal) : 0;
        $per1000 = $rate * 1000;

        return view('admin.sections.reports.overhead', compact(
            'from', 'to', 'salesTotal', 'expensesTotal', 'rate', 'per1000'
        ));
    }

    public function overhead(Request $request)
{
    $from = $request->get('from') ?: date('Y-m-01');
    $to   = $request->get('to')   ?: date('Y-m-d');

    // 1) إجمالي المبيعات (من Orders)
    $salesTotal = (float) DB::table('orders')
        ->join('order_lines', 'order_lines.order_id', '=', 'orders.id')
        ->whereBetween('orders.order_date', [$from, $to])
        ->selectRaw('COALESCE(SUM(order_lines.line_total),0) as total')
        ->value('total');

    // 2) إجمالي المصروفات العامة (من daily_entries)
    // شرط: kind = expense و order_id IS NULL
    $overheadTotal = (float) DB::table('daily_entries')
        ->whereBetween('entry_date', [$from, $to])
        ->whereNull('order_id')
        ->where('kind', 'expense')
        ->selectRaw('COALESCE(SUM(amount),0) as total')
        ->value('total');

    $rate = $salesTotal > 0 ? ($overheadTotal / $salesTotal) : 0;
    $per1000 = $rate * 1000;

    return view('admin.sections.reports.overhead', compact(
        'from', 'to', 'salesTotal', 'overheadTotal', 'rate', 'per1000'
    ));
}

    /**
     * تقرير أرباح الطلبيات (قائمة)
     */
    public function ordersProfit(Request $request)
    {
        $from = $request->get('from') ?: date('Y-m-01');
        $to   = $request->get('to')   ?: date('Y-m-d');

        $orders = Order::with('customer')
            ->whereBetween('order_date', [$from, $to])
            ->latest('order_date')
            ->paginate(25);

        return view('admin.sections.reports.orders_profit', compact('orders', 'from', 'to'));
    }
}