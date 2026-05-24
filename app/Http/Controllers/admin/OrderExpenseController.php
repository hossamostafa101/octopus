<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderExpense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class OrderExpenseController extends Controller
{
    /**
     * إضافة مصروف على طلبية
     */
    public function store(Request $request, Order $order)
    {
        $data = $this->validateExpense($request);

        $data = $this->normalizeExpenseData($data);

        OrderExpense::create([
            'order_id'        => $order->id,
            'item_id'         => $data['item_id'] ?? null,
            'account_id'      => $data['account_id'] ?? null,
            'title'           => $data['title'],
            'payee_name'      => $data['payee_name'] ?? null,
            'amount'          => $data['amount'],
            'payment_method'  => $data['payment_method'],
            'is_credit'       => $data['is_credit'],
            'credit_days'     => $data['credit_days'] ?? null,
            'due_date'        => $data['due_date'] ?? null,
            'expense_date'    => $data['expense_date'],
            'notes'           => $data['notes'] ?? null,
            'created_by'      => Auth::id(),
        ]);

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'تم إضافة مصروف للطلبية بنجاح');
    }

    /**
     * حذف مصروف من طلبية
     */
    public function destroy(Order $order, OrderExpense $expense)
    {
        if ((int)$expense->order_id !== (int)$order->id) {
            return redirect()
                ->route('admin.orders.show', $order->id)
                ->with('error', 'المصروف غير تابع لهذه الطلبية');
        }

        $expense->delete();

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'تم حذف المصروف بنجاح');
    }

    protected function validateExpense(Request $request): array
    {
        return $request->validate([
            'item_id'         => ['nullable', 'exists:items,id'],
            'title'           => ['required', 'string', 'max:150'],
            'payee_name'      => ['nullable', 'string', 'max:150'],
            'amount'          => ['required', 'numeric', 'min:0.01'],
            'payment_method'  => ['required', 'in:cash,bank,credit'],
            'account_id'      => ['nullable', 'exists:accounts,id'],
            'credit_days'     => ['nullable', 'integer', 'min:1'],
            'due_date'        => ['nullable', 'date', 'after_or_equal:expense_date'],
            'expense_date'    => ['required', 'date'],
            'notes'           => ['nullable', 'string'],
        ]);
    }

    protected function normalizeExpenseData(array $data): array
    {
        $method = $data['payment_method'] ?? 'cash';
        $isCredit = $method === 'credit';

        if (in_array($method, ['cash', 'bank'], true) && empty($data['account_id'])) {
            throw ValidationException::withMessages([
                'account_id' => 'يجب اختيار الحساب عند المصروف كاش أو بنك.',
            ]);
        }

        if ($isCredit && empty($data['credit_days']) && empty($data['due_date'])) {
            throw ValidationException::withMessages([
                'credit_days' => 'في حالة الأجل يجب إدخال عدد الأيام أو تاريخ الاستحقاق.',
            ]);
        }

        $data['is_credit'] = $isCredit ? 1 : 0;

        if ($isCredit) {
            $data['account_id'] = null;

            if (empty($data['due_date']) && !empty($data['credit_days'])) {
                $data['due_date'] = Carbon::parse($data['expense_date'])
                    ->addDays((int)$data['credit_days'])
                    ->format('Y-m-d');
            }
        } else {
            $data['credit_days'] = null;
            $data['due_date'] = null;
        }

        return $data;
    }
}