@php
    $hasQuotation = isset($quotation) && $quotation;
    $hasPo = !empty($order->po_number);
    $hasPurchase = $purchases->count() > 0;
    $hasDelivery = $stockMovements->where('type', 'sale_out')->count() > 0;
    $hasSaleInvoice = $sales->count() > 0;
    $hasCollection = $collections->count() > 0;
    $isFullyCollected = $summary['remaining_to_collect'] <= 0 && $summary['daily_sales_total'] > 0;

    $steps = [
        [
            'key' => 'quotation',
            'title' => 'عرض السعر',
            'done' => $hasQuotation,
            'description' => $hasQuotation
                ? 'تم إنشاء عرض سعر مرتبط بهذه الطلبية'
                : 'لم يتم ربط عرض سعر بهذه الطلبية بعد',
            'action' => route('admin.quotations.create', ['order_id' => $order->id]),
            'action_label' => '+ إنشاء عرض سعر',
        ],
        [
            'key' => 'po',
            'title' => 'أمر الشراء PO',
            'done' => $hasPo,
            'description' => $hasPo
                ? 'رقم PO: ' . $order->po_number
                : 'لم يتم تسجيل رقم PO بعد',
            'action' => route('admin.orders.edit', $order->id),
            'action_label' => 'تحديث PO',
        ],
        [
            'key' => 'purchase',
            'title' => 'الشراء من المورد',
            'done' => $hasPurchase,
            'description' => $hasPurchase
                ? 'تم تسجيل مشتريات بقيمة ' . number_format($summary['purchases_total'], 2)
                : 'لم يتم تسجيل شراء بعد',
            'action' => route('admin.daily_entries.create', ['order_id' => $order->id, 'kind' => 'purchase']),
            'action_label' => '+ تسجيل شراء',
        ],
        [
            'key' => 'delivery',
            'title' => 'التسليم والمخزون',
            'done' => $hasDelivery,
            'description' => $hasDelivery
                ? 'تم تسجيل حركة خروج مخزون لهذه الطلبية'
                : 'لم يتم تسليم الطلبية أو خصم المخزون بعد',
            'action' => null,
            'action_label' => null,
        ],
        [
            'key' => 'invoice',
            'title' => 'فاتورة البيع',
            'done' => $hasSaleInvoice,
            'description' => $hasSaleInvoice
                ? 'تم إنشاء فاتورة بيع بقيمة ' . number_format($summary['daily_sales_total'], 2)
                : 'لم يتم إنشاء فاتورة بيع بعد',
            'action' => null,
            'action_label' => null,
        ],
        [
            'key' => 'collection',
            'title' => 'التحصيل',
            'done' => $hasCollection,
            'description' => $hasCollection
                ? 'تم تحصيل ' . number_format($summary['collections_total'], 2) . ' والمتبقي ' . number_format($summary['remaining_to_collect'], 2)
                : 'لم يتم تسجيل تحصيل بعد',
            'action' => route('admin.daily_entries.create', ['order_id' => $order->id, 'kind' => 'sale_collection', 'amount' => $summary['remaining_to_collect']]),
            'action_label' => '+ تسجيل تحصيل',
        ],
        [
            'key' => 'closed',
            'title' => 'إغلاق العملية',
            'done' => $isFullyCollected && $hasDelivery,
            'description' => $isFullyCollected && $hasDelivery
                ? 'العملية مكتملة من حيث التسليم والتحصيل'
                : 'لا يمكن اعتبار العملية مكتملة قبل التسليم والتحصيل الكامل',
            'action' => null,
            'action_label' => null,
        ],
    ];
@endphp

<div class="mb-3">
    <h6 class="mb-1">خط سير الطلبية من البداية للنهاية</h6>
    <p class="text-muted mb-0">
        هذه اللوحة تعرض تقدم العملية حسب البيانات المسجلة فعليًا داخل الطلبية.
    </p>
</div>

<div class="row">
    @foreach($steps as $index => $step)
        <div class="col-md-12 mb-3">
            <div class="border rounded p-3 {{ $step['done'] ? 'border-success' : 'border-secondary' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge {{ $step['done'] ? 'bg-success' : 'bg-secondary' }}">
                                {{ $index + 1 }}
                            </span>

                            <strong>{{ $step['title'] }}</strong>

                            @if($step['done'])
                                <span class="badge bg-success">تم</span>
                            @else
                                <span class="badge bg-warning text-dark">بانتظار</span>
                            @endif
                        </div>

                        <div class="text-muted">
                            {{ $step['description'] }}
                        </div>
                    </div>

                    @if(!$step['done'] && $step['action'])
                        <a href="{{ $step['action'] }}" class="btn btn-sm btn-outline-primary">
                            {{ $step['action_label'] }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>