@extends('admin.layout.admin_app')

@section('content')

    @php
        $canEditVat = auth()->user()?->can('edit_vat_percentage');
        $oldItems = old('items', [[]]);
    @endphp

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">إضافة حركة جديدة في اليومية</h4>

            <a href="{{ route('admin.daily_entries.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-right"></i> رجوع لليومية
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>تنبيه!</strong> من فضلك راجع الأخطاء التالية:
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <form action="{{ route('admin.daily_entries.store') }}" method="POST">
                    @csrf


                    @if(!empty($selectedOrder))
    <input type="hidden" name="order_id" value="{{ $selectedOrder->id }}">

    <div class="alert alert-info">
        هذه الحركة مرتبطة بالطلبية:
        <strong>{{ $selectedOrder->order_no }}</strong>
        -
        {{ $selectedOrder->customer->name ?? '-' }}
    </div>
@else
    <div class="mb-3">
        <label class="form-label">ربط الحركة بطلبية</label>
        <select name="order_id" class="form-select">
            <option value="">بدون طلبية</option>
            @foreach($orders as $orderOption)
                <option value="{{ $orderOption->id }}" {{ old('order_id') == $orderOption->id ? 'selected' : '' }}>
                    {{ $orderOption->order_no }}
                    -
                    {{ $orderOption->customer->name ?? '-' }}
                </option>
            @endforeach
        </select>
    </div>
@endif

                    <div class="row g-3">

                        <div class="col-md-3">
                            <label class="form-label">تاريخ الحركة <span class="text-danger">*</span></label>
                            <input type="date" id="entry_date" name="entry_date" class="form-control"
                                value="{{ old('entry_date', now()->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">نوع الحركة <span class="text-danger">*</span></label>
                            <select name="kind" id="kind" class="form-select" required>
    <option value="">اختر النوع...</option>

    <option value="sale" {{ old('kind', $defaultKind ?? '') === 'sale' ? 'selected' : '' }}>
        بيع / فاتورة
    </option>

    <option value="purchase" {{ old('kind', $defaultKind ?? '') === 'purchase' ? 'selected' : '' }}>
        شراء
    </option>

    <option value="expense" {{ old('kind', $defaultKind ?? '') === 'expense' ? 'selected' : '' }}>
        مصروف
    </option>

    <option value="sale_collection" {{ old('kind', $defaultKind ?? '') === 'sale_collection' ? 'selected' : '' }}>
        تحصيل من عميل
    </option>

    <option value="supplier_payment" {{ old('kind', $defaultKind ?? '') === 'supplier_payment' ? 'selected' : '' }}>
        سداد لمورد
    </option>

    <option value="sales_return" {{ old('kind', $defaultKind ?? '') === 'sales_return' ? 'selected' : '' }}>
        مرتجع بيع
    </option>

    <option value="purchase_return" {{ old('kind', $defaultKind ?? '') === 'purchase_return' ? 'selected' : '' }}>
        مرتجع شراء
    </option>

    <option value="other" {{ old('kind', $defaultKind ?? '') === 'other' ? 'selected' : '' }}>
        أخرى
    </option>
</select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">المورد (إن وجد)</label>
                            <select name="supplier_id" class="form-select">
                                <option value="">لا يوجد</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}"
                                        {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">العميل (إن وجد)</label>
                            <select name="customer_id" class="form-select">
    <option value="">لا يوجد</option>
    @foreach ($customers as $customer)
        <option value="{{ $customer->id }}"
            {{ old('customer_id', $selectedOrder->customer_id ?? '') == $customer->id ? 'selected' : '' }}>
            {{ $customer->name }}
        </option>
    @endforeach
</select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">طريقة السداد / التحصيل <span class="text-danger">*</span></label>
                            <select name="payment_method" id="payment_method" class="form-select" required>
                                <option value="">اختر الطريقة...</option>
                                <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>كاش
                                </option>
                                <option value="bank" {{ old('payment_method') === 'bank' ? 'selected' : '' }}>بنك
                                </option>
                                <option value="credit" {{ old('payment_method') === 'credit' ? 'selected' : '' }}>أجل
                                </option>
                            </select>
                        </div>

                        <div class="col-md-4" id="account-wrapper" style="display:none;">
                            <label class="form-label">الحساب (بنك / خزنة) <span class="text-danger">*</span></label>
                            <select name="account_id" id="account_id" class="form-select">
                                <option value="">اختر الحساب...</option>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}"
                                        {{ old('account_id') == $account->id ? 'selected' : '' }}>
                                        {{ $account->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2" id="credit-days-wrapper" style="display:none;">
                            <label class="form-label">عدد أيام الأجل <span class="text-danger">*</span></label>
                            <input type="number" min="1" step="1" name="credit_days" id="credit_days"
                                class="form-control" value="{{ old('credit_days') }}">
                        </div>

                        <div class="col-md-2" id="due-date-wrapper" style="display:none;">
                            <label class="form-label">تاريخ الاستحقاق <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" id="due_date" class="form-control"
                                value="{{ old('due_date') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">مرجع / رقم مستند</label>
                            <input type="text" name="reference" class="form-control" value="{{ old('reference') }}"
                                placeholder="فاتورة / إيصال / رقم مرجع">
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">وصف مختصر</label>
                            <input type="text" name="description" class="form-control" value="{{ old('description') }}"
                                placeholder="مثال: بيع كراسي لشركة عمر">
                        </div>



                    </div>

                    <hr class="my-4">

@php
    $hasSelectedOrder = !empty($selectedOrder);
    $orderLines = $hasSelectedOrder ? $selectedOrder->lines : collect();
@endphp

<div id="items-section">
    <h5 class="mb-3">تفاصيل الأصناف</h5>

    @if($hasSelectedOrder)
        <div class="alert alert-light border">
            الأصناف هنا مقيدة بأصناف الطلبية فقط:
            <strong>{{ $selectedOrder->order_no }}</strong>
        </div>
    @else
        <div class="alert alert-warning">
            هذه الحركة غير مرتبطة بطلبية، لذلك يمكن اختيار الأصناف من القائمة العامة.
            الأفضل تنفيذ حركات الشراء/البيع من داخل الطلبية.
        </div>
    @endif

    <div class="col-md-4" id="manual-amount-wrapper" style="display:none;">
    <label class="form-label">المبلغ</label>
    <input type="number"
           step="0.01"
           min="0"
           name="manual_amount"
           id="manual_amount"
           class="form-control"
           value="{{ old('manual_amount', $defaultAmount ?? '') }}">
</div>

    <div class="table-responsive mb-3">
        <table class="table table-bordered align-middle" id="items-table">
            <thead class="table-light">
                <tr>
                    <th style="width: 25%">الصنف</th>
                    <th style="width: 20%">وصف / ملاحظة</th>
                    <th style="width: 10%">الكمية</th>
                    <th style="width: 15%">سعر الوحدة</th>
                    <th style="width: 10%">% ضريبة</th>
                    <th style="width: 15%">إجمالي السطر</th>
                    <th style="width: 5%"></th>
                </tr>
            </thead>

            <tbody>
                @foreach($oldItems as $index => $oldItem)
                    <tr>
                        <td>
                            @if($hasSelectedOrder)
                                <select name="items[{{ $index }}][order_line_id]"
                                        class="form-select order-line-select">
                                    <option value="">اختر صنف من الطلبية...</option>

                                    @foreach($orderLines as $line)
                                        <option value="{{ $line->id }}"
                                            data-item-id="{{ $line->item_id }}"
                                            data-vat="{{ isset($line->item->vat_percent) ? (float) $line->item->vat_percent : 14 }}"
                                            data-approved-cost="{{ $line->approved_cost }}"
                                            data-approved-sell-price="{{ $line->approved_sell_price }}"
                                            data-unit-price="{{ $line->unit_price }}"
                                            {{ ($oldItem['order_line_id'] ?? null) == $line->id ? 'selected' : '' }}>
                                            {{ $line->item->name ?? '-' }}
                                            - المطلوب: {{ $line->qty }}
                                            - متبقي شراء: {{ $line->remaining_to_purchase }}
                                            - متبقي تسليم: {{ $line->remaining_to_deliver }}
                                        </option>
                                    @endforeach
                                </select>

                                <input type="hidden"
                                       name="items[{{ $index }}][item_id]"
                                       class="item-id-input"
                                       value="{{ $oldItem['item_id'] ?? '' }}">
                            @else
                                <select name="items[{{ $index }}][item_id]"
                                        class="form-select item-select">
                                    <option value="">اختر الصنف...</option>

                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}"
                                            data-vat="{{ isset($item->vat_percent) ? (float) $item->vat_percent : 14 }}"
                                            {{ ($oldItem['item_id'] ?? null) == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                        </td>

                        <td>
                            <input type="text"
                                   name="items[{{ $index }}][description]"
                                   class="form-control"
                                   value="{{ $oldItem['description'] ?? '' }}">
                        </td>

                        <td>
                            <input type="number"
                                   step="0.001"
                                   min="0"
                                   name="items[{{ $index }}][quantity]"
                                   class="form-control item-qty"
                                   value="{{ $oldItem['quantity'] ?? '' }}">
                        </td>

                        <td>
                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   name="items[{{ $index }}][unit_price]"
                                   class="form-control item-price"
                                   value="{{ $oldItem['unit_price'] ?? '' }}">
                        </td>

                        <td>
                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   name="items[{{ $index }}][tax_percent]"
                                   class="form-control item-tax"
                                   value="{{ $oldItem['tax_percent'] ?? 14 }}"
                                   data-old-value="{{ $oldItem['tax_percent'] ?? 14 }}"
                                   {{ $canEditVat ? '' : 'readonly' }}>
                        </td>

                        <td class="text-end">
                            <span class="item-line-total">0.00</span>
                        </td>

                        <td class="text-center">
                            <button type="button"
                                    class="btn btn-sm btn-outline-danger btn-remove-row">
                                <i class="bi bi-x"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <button type="button" class="btn btn-outline-primary mb-3" id="btn-add-row">
        <i class="bi bi-plus-circle"></i> إضافة سطر صنف
    </button>
</div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2-circle"></i> حفظ الحركة
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection

@section('scripts')
<script>
(function() {
    let rowIndex = {{ count($oldItems) }};
    const canEditVat = @json((bool) $canEditVat);
    const hasSelectedOrder = @json(!empty($selectedOrder));

    const itemsTableBody = document.querySelector('#items-table tbody');
    const addRowBtn = document.getElementById('btn-add-row');

    const paymentMethodEl = document.getElementById('payment_method');
    const accountWrapper = document.getElementById('account-wrapper');
    const accountEl = document.getElementById('account_id');
    const creditDaysWrap = document.getElementById('credit-days-wrapper');
    const creditDaysEl = document.getElementById('credit_days');
    const dueDateWrap = document.getElementById('due-date-wrapper');
    const dueDateEl = document.getElementById('due_date');
    const entryDateEl = document.getElementById('entry_date');


    const kindEl = document.querySelector('[name="kind"]');
const itemsSection = document.getElementById('items-section');
const manualAmountWrapper = document.getElementById('manual-amount-wrapper');



    function togglePaymentFields() {
        const method = paymentMethodEl ? paymentMethodEl.value : '';

        if (method === 'cash' || method === 'bank') {
            accountWrapper.style.display = '';
            creditDaysWrap.style.display = 'none';
            dueDateWrap.style.display = 'none';

            accountEl.required = true;
            creditDaysEl.required = false;
            dueDateEl.required = false;
        } else if (method === 'credit') {
            accountWrapper.style.display = 'none';
            creditDaysWrap.style.display = '';
            dueDateWrap.style.display = '';

            accountEl.required = false;
            accountEl.value = '';

            creditDaysEl.required = true;
            dueDateEl.required = true;

            autoFillDueDate();
        } else {
            accountWrapper.style.display = 'none';
            creditDaysWrap.style.display = 'none';
            dueDateWrap.style.display = 'none';

            accountEl.required = false;
            creditDaysEl.required = false;
            dueDateEl.required = false;
        }
    }

    function autoFillDueDate() {
        if (!paymentMethodEl || paymentMethodEl.value !== 'credit') return;
        if (!entryDateEl.value || !creditDaysEl.value) return;

        const days = parseInt(creditDaysEl.value, 10);
        if (!days || days < 1) return;

        const d = new Date(entryDateEl.value);
        if (isNaN(d.getTime())) return;

        d.setDate(d.getDate() + days);

        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');

        dueDateEl.value = `${yyyy}-${mm}-${dd}`;
    }

    function selectedOption(selectEl) {
        if (!selectEl) return null;
        return selectEl.options[selectEl.selectedIndex] || null;
    }

    function getVatFromRow(row) {
        const orderLineSelect = row.querySelector('.order-line-select');
        const itemSelect = row.querySelector('.item-select');

        const opt = selectedOption(orderLineSelect || itemSelect);
        if (!opt) return 14;

        return parseFloat(opt.getAttribute('data-vat')) || 0;
    }

    function applyOrderLineData(row) {
        const orderLineSelect = row.querySelector('.order-line-select');
        if (!orderLineSelect) return;

        const opt = selectedOption(orderLineSelect);
        if (!opt) return;

        const itemIdInput = row.querySelector('.item-id-input');
        const priceInput = row.querySelector('.item-price');
        const taxInput = row.querySelector('.item-tax');

        const itemId = opt.getAttribute('data-item-id') || '';
        const approvedCost = parseFloat(opt.getAttribute('data-approved-cost')) || 0;
        const approvedSellPrice = parseFloat(opt.getAttribute('data-approved-sell-price')) || 0;
        const unitPrice = parseFloat(opt.getAttribute('data-unit-price')) || 0;
        const vat = parseFloat(opt.getAttribute('data-vat')) || 14;

        if (itemIdInput) {
            itemIdInput.value = itemId;
        }

        if (taxInput) {
            taxInput.value = vat;
            taxInput.setAttribute('data-old-value', vat);
        }

        const kindEl = document.querySelector('[name="kind"]');
        const kind = kindEl ? kindEl.value : '';

        if (priceInput && !priceInput.value) {
            if (kind === 'purchase' && approvedCost > 0) {
                priceInput.value = approvedCost;
            } else if ((kind === 'sale' || kind === 'sales_return') && approvedSellPrice > 0) {
                priceInput.value = approvedSellPrice;
            } else if (unitPrice > 0) {
                priceInput.value = unitPrice;
            }
        }

        recalcRow(row);
    }

    function applyItemVat(row) {
        const taxInput = row.querySelector('.item-tax');
        if (!taxInput) return;

        const vat = getVatFromRow(row);
        taxInput.value = vat;
        taxInput.setAttribute('data-old-value', vat);

        recalcRow(row);
    }

    function recalcRow(row) {
        const qtyInput = row.querySelector('.item-qty');
        const priceInput = row.querySelector('.item-price');
        const taxInput = row.querySelector('.item-tax');
        const totalSpan = row.querySelector('.item-line-total');

        const qty = parseFloat(qtyInput?.value) || 0;
        const price = parseFloat(priceInput?.value) || 0;
        const taxPercent = parseFloat(taxInput?.value) || 0;

        const base = qty * price;
        const tax = base * taxPercent / 100;
        const total = base + tax;

        if (totalSpan) {
            totalSpan.textContent = total.toFixed(2);
        }
    }

    function attachRowEvents(row) {
        row.querySelectorAll('.item-qty, .item-price').forEach(input => {
            input.addEventListener('input', () => recalcRow(row));
        });

        const orderLineSelect = row.querySelector('.order-line-select');
        if (orderLineSelect) {
            orderLineSelect.addEventListener('change', () => applyOrderLineData(row));
            applyOrderLineData(row);
        }

        const itemSelect = row.querySelector('.item-select');
        if (itemSelect) {
            itemSelect.addEventListener('change', () => applyItemVat(row));
        }

        const taxInput = row.querySelector('.item-tax');
        if (taxInput) {
            taxInput.addEventListener('input', () => recalcRow(row));

            if (canEditVat) {
                taxInput.addEventListener('change', function() {
                    const oldValue = this.getAttribute('data-old-value') || '0';
                    const newValue = this.value || '0';

                    if (oldValue !== newValue) {
                        const ok = confirm('هل أنت متأكد من تعديل نسبة ضريبة القيمة المضافة؟');
                        if (!ok) {
                            this.value = oldValue;
                        } else {
                            this.setAttribute('data-old-value', newValue);
                        }
                        recalcRow(row);
                    }
                });
            }
        }

        const removeBtn = row.querySelector('.btn-remove-row');
        if (removeBtn) {
            removeBtn.addEventListener('click', () => {
                if (itemsTableBody.rows.length > 1) {
                    row.remove();
                }
            });
        }

        recalcRow(row);
    }

    function orderLineOptionsHtml() {
        return `
            <option value="">اختر صنف من الطلبية...</option>
            @if(!empty($selectedOrder))
                @foreach($selectedOrder->lines as $line)
                    <option value="{{ $line->id }}"
                        data-item-id="{{ $line->item_id }}"
                        data-vat="{{ isset($line->item->vat_percent) ? (float) $line->item->vat_percent : 14 }}"
                        data-approved-cost="{{ $line->approved_cost }}"
                        data-approved-sell-price="{{ $line->approved_sell_price }}"
                        data-unit-price="{{ $line->unit_price }}">
                        {{ $line->item->name ?? '-' }} - المطلوب: {{ $line->qty }}
                    </option>
                @endforeach
            @endif
        `;
    }

    function itemOptionsHtml() {
        return `
            <option value="">اختر الصنف...</option>
            @foreach($items as $item)
                <option value="{{ $item->id }}"
                    data-vat="{{ isset($item->vat_percent) ? (float) $item->vat_percent : 14 }}">
                    {{ $item->name }}
                </option>
            @endforeach
        `;
    }



    function toggleItemsByKind() {
    const kind = kindEl ? kindEl.value : '';

    const itemKinds = [
        'sale',
        'purchase',
        'sales_return',
        'purchase_return'
    ];

    const needsItems = itemKinds.includes(kind);

    if (itemsSection) {
        itemsSection.style.display = needsItems ? '' : 'none';
    }

    if (manualAmountWrapper) {
        manualAmountWrapper.style.display = needsItems ? 'none' : '';
    }
}

kindEl?.addEventListener('change', toggleItemsByKind);
toggleItemsByKind();





    addRowBtn?.addEventListener('click', () => {
        const newRow = document.createElement('tr');

        const firstCell = hasSelectedOrder
            ? `
                <select name="items[${rowIndex}][order_line_id]" class="form-select order-line-select">
                    ${orderLineOptionsHtml()}
                </select>
                <input type="hidden" name="items[${rowIndex}][item_id]" class="item-id-input">
            `
            : `
                <select name="items[${rowIndex}][item_id]" class="form-select item-select">
                    ${itemOptionsHtml()}
                </select>
            `;

        newRow.innerHTML = `
            <td>${firstCell}</td>

            <td>
                <input type="text" name="items[${rowIndex}][description]" class="form-control">
            </td>

            <td>
                <input type="number"
                       step="0.001"
                       min="0"
                       name="items[${rowIndex}][quantity]"
                       class="form-control item-qty">
            </td>

            <td>
                <input type="number"
                       step="0.01"
                       min="0"
                       name="items[${rowIndex}][unit_price]"
                       class="form-control item-price">
            </td>

            <td>
                <input type="number"
                       step="0.01"
                       min="0"
                       name="items[${rowIndex}][tax_percent]"
                       class="form-control item-tax"
                       value="14"
                       data-old-value="14"
                       ${canEditVat ? '' : 'readonly'}>
            </td>

            <td class="text-end">
                <span class="item-line-total">0.00</span>
            </td>

            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row">
                    <i class="bi bi-x"></i>
                </button>
            </td>
        `;

        itemsTableBody.appendChild(newRow);
        attachRowEvents(newRow);
        rowIndex++;
    });

    
    itemsTableBody?.querySelectorAll('tr').forEach(attachRowEvents);

    paymentMethodEl?.addEventListener('change', togglePaymentFields);
    creditDaysEl?.addEventListener('input', autoFillDueDate);
    entryDateEl?.addEventListener('change', autoFillDueDate);

    togglePaymentFields();
})();
</script>
@endsection
