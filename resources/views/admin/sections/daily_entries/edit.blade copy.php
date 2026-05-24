@extends('admin.layout.admin_app')

@section('content')

@php
    $canEditVat = auth()->user()?->can('edit_vat_percentage');

    $oldItems = old('items', $dailyEntry->items->map(function ($line) {
        return [
            'item_id'      => $line->item_id,
            'description'  => $line->description,
            'qty'          => $line->qty,
            'unit_price'   => $line->unit_price,
            'tax_percent'  => $line->tax_percent,
        ];
    })->toArray());

    if (empty($oldItems)) {
        $oldItems = [ [] ];
    }
@endphp

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">تعديل حركة رقم #{{ $dailyEntry->id }}</h4>

        <a href="{{ route('admin.daily_entries.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right"></i> رجوع لليومية
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>تنبيه!</strong> من فضلك راجع الأخطاء التالية:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.daily_entries.update', $dailyEntry) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">تاريخ الحركة <span class="text-danger">*</span></label>
                        <input type="date"
                               name="entry_date"
                               class="form-control"
                               value="{{ old('entry_date', optional($dailyEntry->entry_date)->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">نوع الحركة <span class="text-danger">*</span></label>
                        <select name="kind" class="form-select" required>
                            <option value="">اختر النوع...</option>
                            <option value="sale" {{ old('kind', $dailyEntry->kind) === 'sale' ? 'selected' : '' }}>بيع</option>
                            <option value="sale_return" {{ old('kind', $dailyEntry->kind) === 'sale_return' ? 'selected' : '' }}>مرتجع بيع</option>
                            <option value="purchase" {{ old('kind', $dailyEntry->kind) === 'purchase' ? 'selected' : '' }}>شراء</option>
                            <option value="expense" {{ old('kind', $dailyEntry->kind) === 'expense' ? 'selected' : '' }}>مصروف</option>
                            <option value="customer_payment" {{ old('kind', $dailyEntry->kind) === 'customer_payment' ? 'selected' : '' }}>تحصيل من عميل</option>
                            <option value="supplier_payment" {{ old('kind', $dailyEntry->kind) === 'supplier_payment' ? 'selected' : '' }}>سداد لمورد</option>
                            <option value="other" {{ old('kind', $dailyEntry->kind) === 'other' ? 'selected' : '' }}>أخرى</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">المورد (إن وجد)</label>
                        <select name="supplier_id" class="form-select">
                            <option value="">لا يوجد</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ old('supplier_id', $dailyEntry->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">العميل (إن وجد)</label>
                        <select name="customer_id" class="form-select">
                            <option value="">لا يوجد</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ old('customer_id', $dailyEntry->customer_id) == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الحساب (بنك / خزنة) <span class="text-danger">*</span></label>
                        <select name="account_id" class="form-select" required>
                            <option value="">اختر الحساب...</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}"
                                    {{ old('account_id', $dailyEntry->account_id) == $account->id ? 'selected' : '' }}>
                                    {{ $account->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">مرجع / رقم مستند</label>
                        <input type="text"
                               name="reference"
                               class="form-control"
                               value="{{ old('reference', $dailyEntry->reference) }}"
                               placeholder="فاتورة / إيصال / رقم مرجع">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">وصف مختصر</label>
                        <input type="text"
                               name="description"
                               class="form-control"
                               value="{{ old('description', $dailyEntry->description) }}"
                               placeholder="مثال: بيع كراسي لشركة عمر">
                    </div>

                </div>

                <hr class="my-4">

                <h5 class="mb-3">تفاصيل الأصناف</h5>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle" id="items-table">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 25%">الصنف</th>
                                <th style="width: 20%">وصف / ملاحظة</th>
                                <th style="width: 10%">الكمية</th>
                                <th style="width: 15%">سعر الوحدة</th>
                                <th style="width: 10%">% ضريبة</th>
                                <th style="width: 15%">الإجمالي سطر</th>
                                <th style="width: 5%"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($oldItems as $index => $oldItem)
                                <tr>
                                    <td>
                                        <select name="items[{{ $index }}][item_id]" class="form-select item-select">
                                            <option value="">اختر الصنف...</option>
                                            @foreach($items as $item)
                                                <option value="{{ $item->id }}"
                                                        data-vat="{{ isset($item->vat_percent) ? (float) $item->vat_percent : 14 }}"
                                                    {{ ($oldItem['item_id'] ?? null) == $item->id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text"
                                               name="items[{{ $index }}][description]"
                                               class="form-control"
                                               value="{{ $oldItem['description'] ?? '' }}">
                                    </td>
                                    <td>
                                        <input type="number"
                                               step="0.01"
                                               name="items[{{ $index }}][qty]"
                                               class="form-control item-qty"
                                               value="{{ $oldItem['qty'] ?? '' }}">
                                    </td>
                                    <td>
                                        <input type="number"
                                               step="0.01"
                                               name="items[{{ $index }}][unit_price]"
                                               class="form-control item-price"
                                               value="{{ $oldItem['unit_price'] ?? '' }}">
                                    </td>
                                    <td>
                                        <input type="number"
                                               step="0.01"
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
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row">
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

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2-circle"></i> حفظ التعديلات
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

    const itemsTableBody = document.querySelector('#items-table tbody');
    const addRowBtn = document.getElementById('btn-add-row');

    function getSelectedVat(selectEl) {
        const opt = selectEl.options[selectEl.selectedIndex];
        if (!opt) return 14;
        return parseFloat(opt.getAttribute('data-vat')) || 0;
    }

    function applyItemVat(row) {
        const itemSelect = row.querySelector('.item-select');
        const taxInput   = row.querySelector('.item-tax');
        if (!itemSelect || !taxInput) return;

        const vat = getSelectedVat(itemSelect);
        taxInput.value = vat;
        taxInput.setAttribute('data-old-value', vat);
        recalcRow(row);
    }

    function recalcRow(row) {
        const qtyInput   = row.querySelector('.item-qty');
        const priceInput = row.querySelector('.item-price');
        const taxInput   = row.querySelector('.item-tax');
        const totalSpan  = row.querySelector('.item-line-total');

        const qty        = parseFloat(qtyInput.value) || 0;
        const price      = parseFloat(priceInput.value) || 0;
        const taxPercent = parseFloat(taxInput.value) || 0;

        const base  = qty * price;
        const tax   = base * taxPercent / 100;
        const total = base + tax;

        totalSpan.textContent = total.toFixed(2);
    }

    function attachRowEvents(row) {
        row.querySelectorAll('.item-qty, .item-price').forEach(input => {
            input.addEventListener('input', () => recalcRow(row));
        });

        const itemSelect = row.querySelector('.item-select');
        if (itemSelect) {
            itemSelect.addEventListener('change', () => applyItemVat(row));
        }

        const taxInput = row.querySelector('.item-tax');
        if (taxInput) {
            taxInput.addEventListener('input', () => recalcRow(row));

            if (canEditVat) {
                taxInput.addEventListener('change', function () {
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

    itemsTableBody.querySelectorAll('tr').forEach(attachRowEvents);

    addRowBtn.addEventListener('click', () => {
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>
                <select name="items[${rowIndex}][item_id]" class="form-select item-select">
                    <option value="">اختر الصنف...</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}" data-vat="{{ isset($item->vat_percent) ? (float) $item->vat_percent : 14 }}">
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="text" name="items[${rowIndex}][description]" class="form-control">
            </td>
            <td>
                <input type="number" step="0.01" name="items[${rowIndex}][qty]" class="form-control item-qty">
            </td>
            <td>
                <input type="number" step="0.01" name="items[${rowIndex}][unit_price]" class="form-control item-price">
            </td>
            <td>
                <input type="number"
                       step="0.01"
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
})();
</script>
@endsection