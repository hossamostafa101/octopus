<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with('order', 'account')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.sections.payments.index', compact('payments'));
    }

    public function create()
    {
        $orders = Order::all();
        $accounts = Account::all();
        return view('admin.sections.payments.create', compact('orders', 'accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'    => 'required|exists:orders,id',
            'payment_date' => 'required|date',
            'amount'       => 'required|numeric|min:0',
            'method'       => 'required|in:cash,credit,bank',
            'notes'        => 'nullable|string',
        ]);

        $payment = Payment::create([
            'order_id'    => $request->order_id,
            'payment_date' => $request->payment_date,
            'amount'       => $request->amount,
            'method'       => $request->method,
            'notes'        => $request->notes,
            'created_by'   => Auth::id(),
        ]);

        return redirect()->route('admin.payments.index')
            ->with('success', 'تم إضافة الدفع بنجاح');
    }

    public function addPayment(Request $request, Order $order)
    {
        // نفس المنطق في store لكن مربوط بالـ order
        $request->validate([
            'payment_date' => 'required|date',
            'amount'       => 'required|numeric|min:0',
            'method'       => 'required|in:cash,credit,bank',
            'notes'        => 'nullable|string',
        ]);

        $payment = Payment::create([
            'order_id'    => $order->id,
            'payment_date' => $request->payment_date,
            'amount'       => $request->amount,
            'method'       => $request->method,
            'notes'        => $request->notes,
            'created_by'   => Auth::id(),
        ]);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'تم إضافة الدفع بنجاح');
    }

    public function show(Payment $payment)
    {
        return view('admin.sections.payments.show', compact('payment'));
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return back()->with('success', 'تم حذف الدفع بنجاح');
    }
}