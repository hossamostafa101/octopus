@php
    $isEdit = !empty($order);

    $oldLines = old('items');

    if ($oldLines === null) {
        if ($isEdit) {
            $oldLines = $order->lines->map(function ($line) {
    return [
        'id' => $line->id,
        'item_id' => $line->item_id,
        'qty' => $line->qty,
        'unit_price' => $line->unit_price,
        'discount' => $line->discount,
        'vat_percent' => $line->vat_percent ?? 14,
        'expected_cost' => $line->expected_cost,
        'expected_sell_price' => $line->expected_sell_price,
        'approved_cost' => $line->approved_cost,
        'approved_sell_price' => $line->approved_sell_price,
    ];
})->toArray();
        } else {
            $oldLines = [[]];
        }
    }
@endphp

<div class="row g-3">

    <div class="col-md-4">
        <label class="form-label">العميل <span class="text-danger">*</span></label>
        <select name="customer_id" class="form-control" required>
            <option value="">-- اختر العميل --</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}"
                    {{ old('customer_id', $order->customer_id ?? '') == $customer->id ? 'selected' : '' }}>
                    {{ $customer->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">تاريخ الطلبية <span class="text-danger">*</span></label>
        <input type="date"
               name="order_date"
               id="order_date"
               class="form-control"
               value="{{ old('order_date', $isEdit ? optional($order->order_date)->format('Y-m-d') : now()->format('Y-m-d')) }}"
               required>
    </div>

    <div class="col-md-4">
        <label class="form-label">الحالة</label>
        <select name="status" class="form-control">
            @php
                $status = old('status', $order->status ?? 'draft');
            @endphp
            <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>مسودة</option>
            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>قيد التنفيذ</option>
            <option value="delivered" {{ $status === 'delivered' ? 'selected' : '' }}>تم التسليم</option>
            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>مكتملة</option>
            <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>ملغاة</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">رقم PO</label>
        <input type="text"
               name="po_number"
               class="form-control"
               value="{{ old('po_number', $order->po_number ?? '') }}"
               placeholder="رقم أمر الشراء">
    </div>

    <div class="col-md-4">
        <label class="form-label">نوع الدفع</label>
        @php
            $isCredit = old('is_credit', isset($order) ? (int) $order->is_credit : 0);
        @endphp
        <select name="is_credit" id="is_credit" class="form-control">
            <option value="0" {{ (string) $isCredit === '0' ? 'selected' : '' }}>كاش / فوري</option>
            <option value="1" {{ (string) $isCredit === '1' ? 'selected' : '' }}>آجل</option>
        </select>
    </div>

    <div class="col-md-2 credit-fields">
        <label class="form-label">أيام الأجل</label>
        <input type="number"
               min="1"
               step="1"
               name="credit_days"
               id="credit_days"
               class="form-control"
               value="{{ old('credit_days', $order->credit_days ?? '') }}">
    </div>

    <div class="col-md-2 credit-fields">
        <label class="form-label">تاريخ الاستحقاق</label>
        <input type="date"
               name="due_date"
               id="due_date"
               class="form-control"
               value="{{ old('due_date', isset($order) ? optional($order->due_date)->format('Y-m-d') : '') }}">
    </div>

</div>

<hr class="my-4">

<h6 class="mb-3">أصناف الطلبية</h6>

<div class="table-responsive">
    <table class="table table-bordered align-middle" id="order-lines-table">
        <thead class="table-light">
            <tr>
                <th style="width: 18%">الصنف</th>
                <th style="width: 8%">الكمية</th>
                <th style="width: 10%">سعر البيع</th>
                <th style="width: 8%">خصم</th>
                <th style="width: 8%">% ضريبة</th>
                <th style="width: 10%">الصافي</th>
                <th style="width: 10%">الضريبة</th>
                <th style="width: 10%">الإجمالي</th>
                <th style="width: 9%">تكلفة متوقعة</th>
                <th style="width: 9%">تكلفة معتمدة</th>
                <th style="width: 5%"></th>
            </tr>
        </thead>

        <tbody>
            @foreach($oldLines as $index => $line)
                <tr>
                    <td>
                        @if(!empty($line['id']))
    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $line['id'] }}">
@endif
                        <select name="items[{{ $index }}][item_id]" class="form-control line-item" required>
                            <option value="">اختر صنف</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}"
                                    data-vat="{{ isset($item->vat_percent) ? (float) $item->vat_percent : 14 }}"
                                    {{ ($line['item_id'] ?? '') == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>

                    <td>
                        @if(!empty($line['id']))
    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $line['id'] }}">
@endif
                        <input type="number"
                               step="0.001"
                               min="0.001"
                               name="items[{{ $index }}][qty]"
                               class="form-control line-qty"
                               value="{{ $line['qty'] ?? '' }}"
                               required>
                    </td>

                    <td>
                        @if(!empty($line['id']))
    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $line['id'] }}">
@endif
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="items[{{ $index }}][unit_price]"
                               class="form-control line-price"
                               value="{{ $line['unit_price'] ?? '' }}">
                    </td>

                    <td>
                        @if(!empty($line['id']))
    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $line['id'] }}">
@endif
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="items[{{ $index }}][discount]"
                               class="form-control line-discount"
                               value="{{ $line['discount'] ?? 0 }}">
                    </td>

                    <td>
                        @if(!empty($line['id']))
    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $line['id'] }}">
@endif
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="items[{{ $index }}][vat_percent]"
                               class="form-control line-vat"
                               value="{{ $line['vat_percent'] ?? 14 }}">
                    </td>

                    <td class="text-end">
                        @if(!empty($line['id']))
    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $line['id'] }}">
@endif
                        <span class="line-subtotal">0.00</span>
                    </td>

                    <td class="text-end">
                        @if(!empty($line['id']))
    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $line['id'] }}">
@endif
                        <span class="line-vat-amount">0.00</span>
                    </td>

                    <td class="text-end">
                        @if(!empty($line['id']))
    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $line['id'] }}">
@endif
                        <span class="line-total">0.00</span>
                    </td>

                    <td>
      @if(!empty($line['id']))
    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $line['id'] }}">
@endif
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="items[{{ $index }}][expected_cost]"
                               class="form-control"
                               value="{{ $line['expected_cost'] ?? '' }}">
                    </td>

                    <td>
      @if(!empty($line['id']))
    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $line['id'] }}">
@endif
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="items[{{ $index }}][approved_cost]"
                               class="form-control"
                               value="{{ $line['approved_cost'] ?? '' }}">
                    </td>

                    <td class="text-center">
      @if(!empty($line['id']))
    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $line['id'] }}">
@endif
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-line">
                            <i class="bi bi-x"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <th colspan="5" class="text-end">الإجمالي</th>
                <th class="text-end" id="order-subtotal">0.00</th>
                <th class="text-end" id="order-vat-total">0.00</th>
                <th class="text-end" id="order-grand-total">0.00</th>
                <th colspan="3"></th>
            </tr>
        </tfoot>
    </table>
</div>

<button type="button" class="btn btn-success mb-3" id="btn-add-order-line">
    + إضافة صنف
</button>

<div class="mt-3">
    <label class="form-label">ملاحظات</label>
    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $order->notes ?? '') }}</textarea>
</div>

@section('scripts')
<script>
(function () {
    let rowIndex = {{ count($oldLines) }};

    const tableBody = document.querySelector('#order-lines-table tbody');
    const addBtn = document.getElementById('btn-add-order-line');

    const isCreditEl = document.getElementById('is_credit');
    const creditFields = document.querySelectorAll('.credit-fields');
    const orderDateEl = document.getElementById('order_date');
    const creditDaysEl = document.getElementById('credit_days');
    const dueDateEl = document.getElementById('due_date');

    function toggleCreditFields() {
        const isCredit = isCreditEl.value === '1';

        creditFields.forEach(el => {
            el.style.display = isCredit ? '' : 'none';
        });

        if (!isCredit) {
            if (creditDaysEl) creditDaysEl.value = '';
            if (dueDateEl) dueDateEl.value = '';
        } else {
            autoDueDate();
        }
    }

    function autoDueDate() {
        if (!orderDateEl.value || !creditDaysEl.value) return;

        const d = new Date(orderDateEl.value);
        const days = parseInt(creditDaysEl.value, 10);

        if (!days || isNaN(d.getTime())) return;

        d.setDate(d.getDate() + days);

        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');

        dueDateEl.value = `${yyyy}-${mm}-${dd}`;
    }

    function recalcRow(row) {
        const qty = parseFloat(row.querySelector('.line-qty')?.value) || 0;
        const price = parseFloat(row.querySelector('.line-price')?.value) || 0;
        const discount = parseFloat(row.querySelector('.line-discount')?.value) || 0;
        const vatPercent = parseFloat(row.querySelector('.line-vat')?.value) || 0;

        const subtotal = Math.max(0, (qty * price) - discount);
        const vatAmount = subtotal * vatPercent / 100;
        const total = subtotal + vatAmount;

        row.querySelector('.line-subtotal').textContent = subtotal.toFixed(2);
        row.querySelector('.line-vat-amount').textContent = vatAmount.toFixed(2);
        row.querySelector('.line-total').textContent = total.toFixed(2);

        recalcTotals();
    }

    function recalcTotals() {
        let subtotal = 0;
        let vat = 0;
        let total = 0;

        tableBody.querySelectorAll('tr').forEach(row => {
            subtotal += parseFloat(row.querySelector('.line-subtotal')?.textContent) || 0;
            vat += parseFloat(row.querySelector('.line-vat-amount')?.textContent) || 0;
            total += parseFloat(row.querySelector('.line-total')?.textContent) || 0;
        });

        document.getElementById('order-subtotal').textContent = subtotal.toFixed(2);
        document.getElementById('order-vat-total').textContent = vat.toFixed(2);
        document.getElementById('order-grand-total').textContent = total.toFixed(2);
    }

    function applyItemVat(row) {
        const select = row.querySelector('.line-item');
        const vatInput = row.querySelector('.line-vat');

        if (!select || !vatInput) return;

        const opt = select.options[select.selectedIndex];
        const vat = parseFloat(opt?.getAttribute('data-vat')) || 14;

        if (!vatInput.value || vatInput.value == 14) {
            vatInput.value = vat;
        }

        recalcRow(row);
    }

    function attachRowEvents(row) {
        row.querySelectorAll('.line-qty, .line-price, .line-discount, .line-vat').forEach(input => {
            input.addEventListener('input', () => recalcRow(row));
        });

        const itemSelect = row.querySelector('.line-item');
        if (itemSelect) {
            itemSelect.addEventListener('change', () => applyItemVat(row));
        }

        const removeBtn = row.querySelector('.btn-remove-line');
        if (removeBtn) {
            removeBtn.addEventListener('click', () => {
                if (tableBody.rows.length > 1) {
                    row.remove();
                    recalcTotals();
                }
            });
        }

        recalcRow(row);
    }

    function itemOptionsHtml() {
        return `
            <option value="">اختر صنف</option>
            @foreach($items as $item)
                <option value="{{ $item->id }}"
                        data-vat="{{ isset($item->vat_percent) ? (float) $item->vat_percent : 14 }}">
                    {{ $item->name }}
                </option>
            @endforeach
        `;
    }

    addBtn.addEventListener('click', function () {
        const row = document.createElement('tr');

        row.innerHTML = `
            <td>
                <select name="items[${rowIndex}][item_id]" class="form-control line-item" required>
                    ${itemOptionsHtml()}
                </select>
            </td>

            <td>
                <input type="number" step="0.001" min="0.001"
                       name="items[${rowIndex}][qty]"
                       class="form-control line-qty" required>
            </td>

            <td>
                <input type="number" step="0.01" min="0"
                       name="items[${rowIndex}][unit_price]"
                       class="form-control line-price">
            </td>

            <td>
                <input type="number" step="0.01" min="0"
                       name="items[${rowIndex}][discount]"
                       class="form-control line-discount" value="0">
            </td>

            <td>
                <input type="number" step="0.01" min="0"
                       name="items[${rowIndex}][vat_percent]"
                       class="form-control line-vat" value="14">
            </td>

            <td class="text-end"><span class="line-subtotal">0.00</span></td>
            <td class="text-end"><span class="line-vat-amount">0.00</span></td>
            <td class="text-end"><span class="line-total">0.00</span></td>

            <td>
                <input type="number" step="0.01" min="0"
                       name="items[${rowIndex}][expected_cost]"
                       class="form-control">
            </td>

            <td>
                <input type="number" step="0.01" min="0"
                       name="items[${rowIndex}][approved_cost]"
                       class="form-control">
            </td>

            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger btn-remove-line">
                    <i class="bi bi-x"></i>
                </button>
            </td>
        `;

        tableBody.appendChild(row);
        attachRowEvents(row);
        rowIndex++;
    });

    tableBody.querySelectorAll('tr').forEach(attachRowEvents);

    isCreditEl.addEventListener('change', toggleCreditFields);
    creditDaysEl?.addEventListener('input', autoDueDate);
    orderDateEl?.addEventListener('change', autoDueDate);

    toggleCreditFields();
})();
</script>
@endsection