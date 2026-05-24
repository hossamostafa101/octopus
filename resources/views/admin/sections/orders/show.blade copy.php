@extends('admin.layout.admin_app')

@section('content')

    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h5>تفاصيل الطلبية - {{ $order->order_no }}</h5>
            </div>

            <div class="card-body">

                <p><strong>العميل:</strong> {{ $order->customer->name }}</p>
                <p><strong>التاريخ:</strong> {{ $order->order_date }}</p>
                <p><strong>الحالة:</strong> {{ $order->status }}</p>

                <hr>

                <h6>الأصناف</h6>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>الصنف</th>
                            <th>الكمية</th>
                            <th>السعر</th>
                            <th>الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->lines as $line)
                            <tr>
                                <td>{{ $line->item->name }}</td>
                                <td>{{ $line->qty }}</td>
                                <td>{{ $line->unit_price }}</td>
                                <td>{{ $line->line_total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>




                <hr>
                <h6>مصاريف الطلبية</h6>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                <form action="{{ route('admin.orders.expenses.store', $order->id) }}" method="POST" class="row g-2 mb-3">
                    @csrf

                    <div class="col-md-3">
                        <input type="text" name="title" class="form-control" placeholder="مثال: نقل / بقشيش / تحميل"
                            value="{{ old('title') }}" required>
                    </div>

                    <div class="col-md-2">
                        <select name="item_id" class="form-control">
                            <option value="">-- الصنف (اختياري) --</option>
                            @foreach ($order->lines as $line)
                                <option value="{{ $line->item_id }}"
                                    {{ old('item_id') == $line->item_id ? 'selected' : '' }}>
                                    {{ $line->item->name ?? '#' . $line->item_id }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <input type="text" name="payee_name" class="form-control" placeholder="المدفوع له"
                            value="{{ old('payee_name') }}">
                    </div>

                    <div class="col-md-2">
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="المبلغ"
                            value="{{ old('amount') }}" required>
                    </div>

                    <div class="col-md-3">
                        <input type="date" name="expense_date" class="form-control"
                            value="{{ old('expense_date', date('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-3">
                        <select name="payment_method" id="expense_payment_method" class="form-control" required>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>كاش</option>
                            <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>بنك</option>
                            <option value="credit" {{ old('payment_method') == 'credit' ? 'selected' : '' }}>أجل</option>
                        </select>
                    </div>

                    <div class="col-md-3" id="expense_account_wrap">
                        <select name="account_id" id="expense_account_id" class="form-control">
                            <option value="">-- اختر الحساب --</option>
                            @foreach (\App\Models\Account::where('status', 'active')->orderBy('name')->get() as $acc)
                                <option value="{{ $acc->id }}" {{ old('account_id') == $acc->id ? 'selected' : '' }}>
                                    {{ $acc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2" id="expense_credit_days_wrap" style="display:none;">
                        <input type="number" min="1" step="1" name="credit_days" id="expense_credit_days"
                            class="form-control" placeholder="أيام الأجل" value="{{ old('credit_days') }}">
                    </div>

                    <div class="col-md-2" id="expense_due_date_wrap" style="display:none;">
                        <input type="date" name="due_date" id="expense_due_date" class="form-control"
                            value="{{ old('due_date') }}">
                    </div>

                    <div class="col-12">
                        <textarea name="notes" class="form-control" placeholder="ملاحظات (اختياري)">{{ old('notes') }}</textarea>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">إضافة</button>
                    </div>
                </form>



                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>الوصف</th>
                            <th>الصنف</th>
                            <th>المدفوع له</th>
                            <th>المبلغ</th>
                            <th>طريقة الدفع</th>
                            <th>الاستحقاق</th>
                            <th>الحساب</th>
                            <th>التاريخ</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->expenses as $exp)
                            <tr>
                                <td>{{ $exp->title }}</td>
                                <td>{{ $exp->item->name ?? '-' }}</td>
                                <td>{{ $exp->payee_name ?? '-' }}</td>
                                <td>{{ number_format($exp->amount, 2) }}</td>
                                <td>
                                    @if ($exp->payment_method === 'cash')
                                        كاش
                                    @elseif($exp->payment_method === 'bank')
                                        بنك
                                    @elseif($exp->payment_method === 'credit')
                                        أجل
                                    @else
                                        {{ $exp->payment_method }}
                                    @endif
                                </td>
                                <td>
                                    @if ($exp->is_credit)
                                        {{ $exp->due_date ? optional($exp->due_date)->format('Y-m-d') : '-' }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $exp->account->name ?? '-' }}</td>
                                <td>{{ $exp->expense_date ? optional($exp->expense_date)->format('Y-m-d') : '-' }}</td>
                                <td>
                                    <form action="{{ route('admin.orders.expenses.destroy', [$order->id, $exp->id]) }}"
                                        method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('حذف المصروف؟')">
                                            حذف
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">لا يوجد مصاريف بعد</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <hr>
                <div class="card mt-3">
                    <div class="card-header d-flex justify-content-between">
                        <h6 class="mb-0">تاسكات الطلبية</h6>
                        <a href="{{ route('admin.tasks.create', ['related_type' => 'order', 'related_id' => $order->id]) }}"
                            class="btn btn-sm btn-primary">
                            + إضافة تاسك
                        </a>
                    </div>

                    <div class="card-body">

                        {{-- فورم سريع لإضافة تاسك من داخل الطلبية --}}
                        <form action="{{ route('admin.tasks.store') }}" method="POST" class="row g-2 mb-3">
                            @csrf

                            <input type="hidden" name="related_type" value="order">
                            <input type="hidden" name="related_id" value="{{ $order->id }}">

                            <div class="col-md-3">
                                <input type="text" name="title" class="form-control" placeholder="عنوان التاسك"
                                    required>
                            </div>

                            <div class="col-md-2">
                                <select name="type" class="form-control" required>
                                    <option value="buy">شراء</option>
                                    <option value="price_check">استعلام سعر</option>
                                    <option value="quotation">عرض سعر</option>
                                    <option value="invoice">فاتورة</option>
                                    <option value="delivery">تسليم</option>
                                    <option value="other">أخرى</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <select name="assigned_to" class="form-control">
                                    <option value="">-- تعيين لموظف --</option>
                                    @foreach (\App\Models\User::orderBy('name')->get() as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <input type="date" name="due_date" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <button class="btn btn-success w-100">إرسال</button>
                            </div>

                            <div class="col-12">
                                <textarea name="description" class="form-control" placeholder="تفاصيل (اختياري)"></textarea>
                            </div>
                        </form>

                        {{-- جدول التاسكات --}}
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>العنوان</th>
                                    <th>النوع</th>
                                    <th>الموظف</th>
                                    <th>الحالة</th>
                                    <th>الاستحقاق</th>
                                    <th>إجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tasks as $t)
                                    <tr>
                                        <td>{{ $t->title }}</td>
                                        <td>{{ $t->type }}</td>
                                        <td>{{ $t->assignee->name ?? '-' }}</td>
                                        <td>{{ $t->status }}</td>
                                        <td>{{ $t->due_date ?? '-' }}</td>
                                        <td>
                                            <a class="btn btn-sm btn-info"
                                                href="{{ route('admin.tasks.show', $t->id) }}">عرض</a>
                                            <a class="btn btn-sm btn-warning"
                                                href="{{ route('admin.tasks.edit', $t->id) }}">تعديل</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">لا توجد تاسكات لهذه الطلبية</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>
                </div>





                <a href="{{ route('admin.orders.profit', $order->id) }}" class="btn btn-success">
                    عرض الربح
                </a>
                <a href="{{ route('admin.daily_entries.index', ['order_id' => $order->id]) }}" class="btn btn-secondary">
                    قيود اليومية لهذه الطلبية
                </a>

                <form action="{{ route('admin.orders.deliver', $order->id) }}" method="POST"
                    style="display:inline-block;">
                    @csrf
                    <button class="btn btn-success" onclick="return confirm('تأكيد تسليم الطلبية وخصم المخزون؟')">
                        تسليم وخصم المخزون
                    </button>
                </form>





                <div class="d-flex flex-wrap gap-2 mb-3 mt-3">
                    <a class="btn btn-outline-primary btn-sm"
                        href="{{ route('admin.daily_entries.index', ['order_id' => $order->id]) }}">
                        قيود اليومية
                    </a>

                    <a class="btn btn-outline-success btn-sm"
                        href="{{ route('admin.payments.index', ['order_id' => $order->id]) }}">
                        التحصيلات
                    </a>

                    <a class="btn btn-outline-warning btn-sm"
                        href="{{ route('admin.inventory.movements', ['source_type' => 'order', 'source_id' => $order->id]) }}">
                        حركات المخزون
                    </a>

                    <a class="btn btn-outline-info btn-sm"
                        href="{{ route('admin.tasks.index', ['related_type' => 'order', 'related_id' => $order->id]) }}">
                        تاسكات الطلبية
                    </a>
                </div>

            </div>
        </div>

    </div>

@endsection

@section('scripts')
    <script>
        (function() {
            const methodEl = document.getElementById('expense_payment_method');
            const accountWrap = document.getElementById('expense_account_wrap');
            const accountEl = document.getElementById('expense_account_id');
            const creditDaysWrap = document.getElementById('expense_credit_days_wrap');
            const dueDateWrap = document.getElementById('expense_due_date_wrap');

            function toggleExpensePaymentFields() {
                const method = methodEl.value;

                if (method === 'credit') {
                    accountWrap.style.display = 'none';
                    creditDaysWrap.style.display = '';
                    dueDateWrap.style.display = '';

                    if (accountEl) accountEl.value = '';
                } else {
                    accountWrap.style.display = '';
                    creditDaysWrap.style.display = 'none';
                    dueDateWrap.style.display = 'none';
                }
            }

            methodEl.addEventListener('change', toggleExpensePaymentFields);
            toggleExpensePaymentFields();
        })();
    </script>
@endsection
