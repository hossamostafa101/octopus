@extends('admin.layout.admin_app')

@section('content')
    <div class="container-fluid">
        <h4>إضافة عرض سعر</h4>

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
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.quotations.store') }}">
            @csrf

            @if (!empty($selectedOrder))
                <input type="hidden" name="order_id" value="{{ $selectedOrder->id }}">

                <div class="alert alert-info">
                    عرض السعر مرتبط بالطلبية:
                    <strong>{{ $selectedOrder->order_no }}</strong>
                    -
                    {{ $selectedOrder->customer->name ?? '-' }}
                </div>
            @endif

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>العميل</label>

                    @if (!empty($selectedOrder))
                        <input type="hidden" name="customer_id" value="{{ $selectedOrder->customer_id }}">
                        <input type="text" class="form-control" value="{{ $selectedOrder->customer->name ?? '-' }}"
                            readonly>
                    @else
                        <select name="customer_id" class="form-control" required>
                            <option value="">-- اختر العميل --</option>
                            @foreach ($customers as $c)
                                <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <div class="col-md-4">
                    <label>تاريخ العرض</label>
                    <input type="date" name="quote_date" class="form-control"
                        value="{{ old('quote_date', date('Y-m-d')) }}" required>
                </div>

                <div class="col-md-4">
                    <label>صالح حتى</label>
                    <input type="date" name="valid_until" class="form-control" value="{{ old('valid_until') }}">
                </div>
            </div>

            <div class="mb-3">
                <label>ملاحظات</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">الأصناف</h6>
                <button type="button" class="btn btn-secondary btn-sm" onclick="addRow()">+ إضافة صنف</button>
            </div>


            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="linesTable">
                    <thead class="table-light">
                        <tr>
                            <th style="min-width: 220px;">الصنف</th>
                            <th style="width: 120px;">متاح</th>
                            <th style="width: 140px;">الكمية</th>
                            <th style="width: 160px;">سعر البيع</th>
                            <th style="width: 150px;">خصم</th>
                            <th style="width: 180px;">مصاريف مباشرة</th>
                            <th style="width: 180px;">الإجمالي</th>
                            <th style="width: 60px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- نبدأ بسطر واحد افتراضيا --}}
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="6" class="text-end">إجمالي عرض السعر</th>
                            <th id="grandTotal">0.00</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- <div class="col-md-4">
    <label>من قام بعمل عرض السعر</label>
    <select name="quoted_by_user_id" class="form-control">
        <option value="">-- اختر الموظف --</option>
        @foreach ($users as $user)
            <option value="{{ $user->id }}"
                {{ old('quoted_by_user_id', $defaultQuotedBy) == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select>
</div> --}}

            @if (!empty($task))
                <input type="hidden" name="task_id" value="{{ $task->id }}">
            @endif

            <button class="btn btn-success mt-3">حفظ</button>
        </form>
    </div>

    
    @php
        if (!empty($selectedOrder)) {
            $quotationItems = $selectedOrder->lines->map(function ($line) {
                return [
                    'order_line_id' => $line->id,
                    'id' => $line->item_id,
                    'name' => $line->item->name ?? '-',
                    'qty' => (float) $line->qty,
                    'avg_cost' => (float) ($line->approved_cost ?? $line->expected_cost ?? $line->cost_snapshot ?? 0),
                    'min_sale_price' => 0,
                    'default_sale_price' => (float) ($line->approved_sell_price ?? $line->unit_price ?? 0),
                    'vat_percent' => (float) ($line->vat_percent ?? 14),
                ];
            })->values();
        } else {
            $quotationItems = collect($items)->map(function ($item) {
                return [
                    'order_line_id' => null,
                    'id' => $item['id'] ?? $item->id,
                    'name' => $item['name'] ?? $item->name,
                    'qty' => null,
                    'avg_cost' => (float) ($item['avg_cost'] ?? $item->avg_cost ?? 0),
                    'min_sale_price' => (float) ($item['min_sale_price'] ?? $item->min_sale_price ?? 0),
                    'default_sale_price' => (float) ($item['default_sale_price'] ?? $item->default_sale_price ?? 0),
                    'vat_percent' => (float) ($item['vat_percent'] ?? $item->vat_percent ?? 14),
                ];
            })->values();
        }
    @endphp

    <script>
        const items = @json($quotationItems);
        const stockMap = @json($stockMap ?? []);
        let rowIndex = 0;

        function money(n) {
            n = Number(n || 0);
            return n.toFixed(2);
        }

        function num(n) {
            n = Number(n);
            return isNaN(n) ? 0 : n;
        }

        function getMinAllowedPrice(costSnapshot, qty, directCost, itemMin) {
            const q = num(qty);
            const perUnitDirect = q > 0 ? (num(directCost) / q) : 0;
            const floor = num(costSnapshot) + perUnitDirect;

            return Math.max(floor, num(itemMin));
        }

        function addRow() {
            const index = rowIndex++;
            const row = document.createElement('tr');

            row.innerHTML = `
                <td>
                    <select name="lines[${index}][item_id]" class="form-control itemSelect">
                        <option value="">-- اختر --</option>
                        ${items.map(i => `
                            <option value="${i.id}"
                                data-order-line-id="${i.order_line_id ?? ''}"
                                data-cost="${i.avg_cost ?? 0}"
                                data-min="${i.min_sale_price ?? 0}"
                                data-default="${i.default_sale_price ?? 0}"
                                data-qty="${i.qty ?? ''}"
                                data-vat="${i.vat_percent ?? 14}">
                                ${i.name}
                            </option>
                        `).join('')}
                    </select>

                    <input type="hidden"
                           name="lines[${index}][order_line_id]"
                           class="orderLineInput">

                    <div class="small mt-1 text-muted">
                        <span class="minInfo"></span>
                    </div>
                </td>

                <td class="stockCell">-</td>

                <td>
                    <input type="number"
                           step="0.001"
                           name="lines[${index}][qty]"
                           class="form-control qty"
                           value="1">
                    <div class="small mt-1 warnQty"></div>
                </td>

                <td>
                    <input type="number"
                           step="0.01"
                           name="lines[${index}][unit_price]"
                           class="form-control price"
                           value="0">
                    <div class="small mt-1 warnPrice"></div>
                </td>

                <td>
                    <input type="number"
                           step="0.01"
                           name="lines[${index}][discount]"
                           class="form-control discount"
                           value="0">
                </td>

                <td>
                    <input type="number"
                           step="0.01"
                           name="lines[${index}][direct_cost]"
                           class="form-control directCost"
                           value="0">
                </td>

                <td class="lineTotal">0.00</td>

                <td>
                    <button type="button" class="btn btn-danger btn-sm">X</button>
                </td>
            `;

            row.querySelector('button').addEventListener('click', () => {
                row.remove();
                recalcAll();
            });

            row.querySelector('.itemSelect').addEventListener('change', () => {
                applyItemDefaults(row);
                recalcRow(row);
                recalcAll();
            });

            ['.qty', '.price', '.discount', '.directCost'].forEach(sel => {
                row.querySelector(sel).addEventListener('input', () => {
                    recalcRow(row);
                    recalcAll();
                });
            });

            document.querySelector('#linesTable tbody').appendChild(row);

            applyItemDefaults(row);
            recalcRow(row);
            recalcAll();
        }

        function applyItemDefaults(row) {
            const sel = row.querySelector('.itemSelect');
            const opt = sel.options[sel.selectedIndex];
            const itemId = sel.value;

            const orderLineInput = row.querySelector('.orderLineInput');
            if (orderLineInput) {
                orderLineInput.value = opt?.dataset?.orderLineId ?? '';
            }

            const stock = num(stockMap[itemId] ?? 0);
            row.querySelector('.stockCell').innerText = money(stock);

            const qtyFromOrder = num(opt?.dataset?.qty ?? 0);
            const qtyInput = row.querySelector('.qty');

            if (qtyFromOrder > 0 && (!qtyInput.value || num(qtyInput.value) === 1)) {
                qtyInput.value = qtyFromOrder;
            }

            const def = num(opt?.dataset?.default ?? 0);
            const priceInput = row.querySelector('.price');

            if (priceInput.value === '' || num(priceInput.value) === 0) {
                priceInput.value = def > 0 ? def : 0;
            }
        }

        function recalcRow(row) {
            const sel = row.querySelector('.itemSelect');
            const opt = sel.options[sel.selectedIndex];

            const itemId = sel.value;
            const stock = num(stockMap[itemId] ?? 0);

            const qty = num(row.querySelector('.qty').value);
            const price = num(row.querySelector('.price').value);
            const discount = num(row.querySelector('.discount').value);
            const directCost = num(row.querySelector('.directCost').value);

            const costSnapshot = num(opt?.dataset?.cost ?? 0);
            const itemMin = num(opt?.dataset?.min ?? 0);

            const warnQty = row.querySelector('.warnQty');

            if (itemId && stock > 0 && qty > stock) {
                warnQty.innerHTML = `<span class="text-danger">⚠ الكمية أكبر من المخزون المتاح ${money(stock)}</span>`;
                row.classList.add('table-warning');
            } else {
                warnQty.innerHTML = '';
                row.classList.remove('table-warning');
            }

            const minAllowed = getMinAllowedPrice(costSnapshot, qty, directCost, itemMin);

            row.querySelector('.minInfo').innerText = itemId
                ? `الحد الأدنى: ${money(minAllowed)} - تكلفة: ${money(costSnapshot)}`
                : '';

            const warnPrice = row.querySelector('.warnPrice');
            const priceInput = row.querySelector('.price');

            if (itemId && price > 0 && price < minAllowed) {
                warnPrice.innerHTML = `<span class="text-danger">⚠ السعر أقل من الحد الأدنى</span>`;
                priceInput.classList.add('is-invalid');
            } else {
                warnPrice.innerHTML = '';
                priceInput.classList.remove('is-invalid');
            }

            const lineTotal = Math.max(0, (qty * price) - discount);
            row.querySelector('.lineTotal').innerText = money(lineTotal);
        }

        function recalcAll() {
            let total = 0;

            document.querySelectorAll('#linesTable tbody tr').forEach(tr => {
                total += num(tr.querySelector('.lineTotal')?.innerText);
            });

            document.getElementById('grandTotal').innerText = money(total);
        }

        addRow();
    </script>
@endsection