@extends('admin.layout.admin_app')

@section('title', 'لوحة التحكم')

@section('content')
<div class="container-fluid">

  @if(isset($lowStockItems) && $lowStockItems->count() > 0)
<div class="alert alert-danger">
    <h6>⚠ تنبيه مخزون منخفض</h6>
    <ul class="mb-0">
        @foreach($lowStockItems as $item)
            <li>
                {{ $item->name }} — المتاح: {{ $item->current_stock }}
                (الحد الأدنى: {{ $item->minimum_qty }})
            </li>
        @endforeach
    </ul>
</div>
@endif

  {{-- ===== Row 1: كروت التمويل / المستثمرين ===== --}}
  <div class="row g-3">
    @php
      $m = $money ?? [];

      $cards = [
        [
          'label'    => 'عدد المستثمرين',
          'value'    => $totals['investors'] ?? 0,
          'icon'     => 'bi-people',
          'decimals' => 0,
        ],
        [
          'label'    => 'عدد الاستثمارات',
          'value'    => $totals['investments'] ?? 0,
          'icon'     => 'bi-cash-stack',
          'decimals' => 0,
        ],
        [
          'label'    => 'إجمالي رأس المال المستثمر',
          'value'    => $m['totalInvested'] ?? 0,
          'icon'     => 'bi-graph-up-arrow',
          'decimals' => 2,
        ],
        [
          'label'    => 'رأس المال المسترد',
          'value'    => $m['totalCapitalReturned'] ?? 0,
          'icon'     => 'bi-arrow-down-circle',
          'decimals' => 2,
        ],
        [
          'label'    => 'الأرباح المصروفة للمستثمرين',
          'value'    => $m['totalProfitPaid'] ?? 0,
          'icon'     => 'bi-coin',
          'decimals' => 2,
        ],
        [
          'label'    => 'رأس مال المستثمرين الحالي (قيد التشغيل)',
          'value'    => $m['currentInvestorsCapital'] ?? 0,
          'icon'     => 'bi-lightning-charge',
          'decimals' => 2,
        ],
      ];
    @endphp

    @foreach($cards as $c)
      <div class="col-6 col-md-4 col-lg-2">
        <div class="card shadow-sm h-100">
          <div class="card-body d-flex align-items-center gap-2">
            <i class="bi {{ $c['icon'] }} fs-3 text-primary"></i>
            <div>
              <div class="fw-bold fs-5">{{ number_format($c['value'], $c['decimals']) }}</div>
              <div class="text-muted small">{{ $c['label'] }}</div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  {{-- ===== Row 2: كروت شغل التوريدات (المبيعات / المشتريات / الضريبة / المخزون / الحسابات) ===== --}}
  <div class="row g-3 mt-2">
    @php
      $t = $tradeStats ?? [];

      $opsCards = [
        [
          'label'    => 'إجمالي المبيعات',
          'value'    => $t['totalSales'] ?? 0,
          'icon'     => 'bi-bag-check',
          'decimals' => 2,
        ],
        [
          'label'    => 'إجمالي المشتريات',
          'value'    => $t['totalPurchases'] ?? 0,
          'icon'     => 'bi-basket',
          'decimals' => 2,
        ],
        [
          'label'    => 'صافي المبيعات (بعد المرتجعات)',
          'value'    => $t['netSales'] ?? 0,
          'icon'     => 'bi-diagram-2',
          'decimals' => 2,
        ],
        [
          'label'    => 'إجمالي ضريبة المبيعات',
          'value'    => $t['totalSalesTax'] ?? 0,
          'icon'     => 'bi-receipt-cutoff',
          'decimals' => 2,
        ],
        [
          'label'    => 'إجمالي ضريبة المشتريات',
          'value'    => $t['totalPurchaseTax'] ?? 0,
          'icon'     => 'bi-receipt',
          'decimals' => 2,
        ],
        [
          'label'    => 'قيمة تقديرية للمخزون',
          'value'    => $t['inventoryValue'] ?? 0,
          'icon'     => 'bi-box-seam',
          'decimals' => 2,
        ],
      ];
    @endphp

    @foreach($opsCards as $c)
      <div class="col-6 col-md-4 col-lg-2">
        <div class="card shadow-sm h-100">
          <div class="card-body d-flex align-items-center gap-2">
            <i class="bi {{ $c['icon'] }} fs-3 text-success"></i>
            <div>
              <div class="fw-bold fs-5">{{ number_format($c['value'], $c['decimals']) }}</div>
              <div class="text-muted small">{{ $c['label'] }}</div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  {{-- ممكن لو حابب تضيف كروت عددية للموردين/العملاء/الأصناف/h اليومية --}}
  <div class="row g-3 mt-2">
    @php
      $countCards = [
        [
          'label' => 'عدد الموردين',
          'value' => $totals['suppliers'] ?? 0,
          'icon'  => 'bi-truck',
        ],
        [
          'label' => 'عدد العملاء',
          'value' => $totals['customers'] ?? 0,
          'icon'  => 'bi-building',
        ],
        [
          'label' => 'عدد الأصناف',
          'value' => $totals['items'] ?? 0,
          'icon'  => 'bi-grid',
        ],
        [
          'label' => 'عدد الحسابات (بنك/خزنة)',
          'value' => $totals['accounts'] ?? 0,
          'icon'  => 'bi-wallet2',
        ],
        [
          'label' => 'عدد قيود اليومية',
          'value' => $totals['daily_entries'] ?? 0,
          'icon'  => 'bi-journal-text',
        ],
      ];
    @endphp

    @foreach($countCards as $c)
      <div class="col-6 col-md-4 col-lg-2">
        <div class="card shadow-sm h-100">
          <div class="card-body d-flex align-items-center gap-2">
            <i class="bi {{ $c['icon'] }} fs-4 text-secondary"></i>
            <div>
              <div class="fw-bold fs-5">{{ number_format($c['value']) }}</div>
              <div class="text-muted small">{{ $c['label'] }}</div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  {{-- ===== Charts: تمويل + مبيعات/مشتريات ===== --}}
  <div class="row g-3 mt-3">
    <div class="col-lg-6">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0">التدفق المالي (تمويل) خلال آخر 30 يومًا</h6>
            <small class="text-muted">مبالغ داخلة (استثمارات) مقابل مبالغ خارجة (استردادات)</small>
          </div>
          <canvas id="chartMoneyFlow" height="120"></canvas>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0">المبيعات / المشتريات / المصروفات (توريدات) آخر 30 يومًا</h6>
            <small class="text-muted">يعتمد على بيانات اليومية</small>
          </div>
          <canvas id="chartTradeFlow" height="120"></canvas>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== أعلى المستثمرين ===== --}}
  <div class="row g-3 mt-3">
    <div class="col-lg-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0">أعلى المستثمرين (آخر 30 يومًا)</h6>
          </div>

          @forelse($topInvestors as $inv)
            <div class="d-flex align-items-center gap-2 py-2 border-top">
              <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                <i class="bi bi-person"></i>
              </div>
              <div class="flex-grow-1">
                <div class="small fw-semibold">{{ $inv->name }}</div>
                <div class="text-muted xsmall">
                  عدد الاستثمارات: {{ number_format($inv->investments_count) }}<br>
                  إجمالي رأس المال: {{ number_format($inv->total_invested, 2) }} ج.م
                </div>
              </div>
            </div>
          @empty
            <div class="text-muted small">لا توجد بيانات كافية بعد.</div>
          @endforelse
        </div>
      </div>
    </div>

    {{-- أحدث الاستثمارات --}}
    <div class="col-lg-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h6 class="mb-2">
            <i class="bi bi-cash-stack text-primary me-1"></i>
            أحدث الاستثمارات
          </h6>
          @php $latestInvestments = $latest['investments'] ?? collect(); @endphp

          @forelse($latestInvestments as $i)
            <div class="py-2 border-top small">
              <div class="d-flex justify-content-between">
                <span class="fw-semibold">
                  استثمار #{{ $i->id }} — {{ $i->investor_name ?? 'مستثمر' }}
                </span>
                <span class="text-muted">
                  {{ \Carbon\Carbon::parse($i->created_at)->format('H:i d-m') }}
                </span>
              </div>
              <div class="text-muted">
                المبلغ: {{ number_format($i->amount_paid, 2) }} ج.م
              </div>
              <div class="text-muted xsmall">
                الحالة: {{ $i->status }}
              </div>
              <div class="mt-1 text-end">
                <a href="{{ route('admin.investments.show', $i->id) }}" class="btn btn-xs btn-outline-primary btn-sm">
                  تفاصيل
                </a>
              </div>
            </div>
          @empty
            <div class="text-muted small">لا توجد استثمارات مسجلة حديثًا.</div>
          @endforelse
        </div>
      </div>
    </div>

    {{-- أحدث الاستردادات (معلقة + معتمدة) --}}
    <div class="col-lg-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h6 class="mb-2">
            <i class="bi bi-hourglass-split text-warning me-1"></i>
            أحدث الاستردادات قيد الاعتماد
          </h6>
          @php $pendingReturns = $latest['returns_pending'] ?? collect(); @endphp

          @forelse($pendingReturns as $r)
            <div class="py-2 border-top small">
              <div class="d-flex justify-content-between">
                <span class="fw-semibold">
                  استرداد #{{ $r->id }} — {{ $r->investor_name ?? 'مستثمر' }}
                </span>
                <span class="text-muted">
                  {{ \Carbon\Carbon::parse($r->created_at)->format('H:i d-m') }}
                </span>
              </div>
              <div class="text-muted">
                رأس مال: {{ number_format($r->capital_amount, 2) }} ج.م —
                أرباح: {{ number_format($r->profit_amount, 2) }} ج.م
              </div>
              <div class="text-muted xsmall">
                الاستثمار #{{ $r->investment_id ?? '-' }}
              </div>
              <div class="mt-1 text-end">
                <a href="{{ route('admin.returns.show', $r->id) }}" class="btn btn-xs btn-outline-primary btn-sm">
                  تفاصيل
                </a>
              </div>
            </div>
          @empty
            <div class="text-muted small mb-3">لا توجد استردادات قيد الاعتماد حاليًا.</div>
          @endforelse

          <h6 class="mt-3 mb-2">
            <i class="bi bi-check2-circle text-success me-1"></i>
            أحدث الاستردادات المعتمدة
          </h6>
          @php $approvedReturns = $latest['returns_approved'] ?? collect(); @endphp

          @forelse($approvedReturns as $r)
            <div class="py-2 border-top small">
              <div class="d-flex justify-content-between">
                <span class="fw-semibold">
                  استرداد #{{ $r->id }} — {{ $r->investor_name ?? 'مستثمر' }}
                </span>
                <span class="text-muted">
                  {{ $r->return_date ? \Carbon\Carbon::parse($r->return_date)->format('d-m') : '-' }}
                </span>
              </div>
              <div class="text-muted">
                رأس مال: {{ number_format($r->capital_amount, 2) }} ج.م —
                أرباح: {{ number_format($r->profit_amount, 2) }} ج.م
              </div>
              <div class="text-muted xsmall">
                الاستثمار #{{ $r->investment_id ?? '-' }}
              </div>
              <div class="mt-1 text-end">
                <a href="{{ route('admin.returns.show', $r->id) }}" class="btn btn-xs btn-outline-primary btn-sm">
                  تفاصيل
                </a>
              </div>
            </div>
          @empty
            <div class="text-muted small">لا توجد استردادات معتمدة حديثًا.</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    // ========== Chart 1: تمويل ==========
    const labels = @json($labels);
    const series = @json($series);

    const el1 = document.getElementById('chartMoneyFlow');
    if (el1) {
      const ctx = el1.getContext('2d');
      new Chart(ctx, {
        type: 'line',
        data: {
          labels,
          datasets: [
            {
              label: 'مبالغ مستثمرة (داخل النظام)',
              data: series.invested,
              borderWidth: 2,
              tension: .25,
            },
            {
              label: 'مبالغ مدفوعة للمستثمرين',
              data: series.paid_out,
              borderWidth: 2,
              tension: .25,
            },
          ],
        },
        options: {
          responsive: true,
          interaction: { mode: 'index', intersect: false },
          scales: {
            y: { beginAtZero: true, ticks: { precision: 0 } }
          }
        }
      });
    }

    // ========== Chart 2: مبيعات / مشتريات / مصروفات ==========
    const tradeLabels = @json($tradeLabels);
    const tradeSeries = @json($tradeSeries);

    const el2 = document.getElementById('chartTradeFlow');
    if (el2) {
      const ctx2 = el2.getContext('2d');
      new Chart(ctx2, {
        type: 'line',
        data: {
          labels: tradeLabels,
          datasets: [
            {
              label: 'المبيعات',
              data: tradeSeries.sales,
              borderWidth: 2,
              tension: .25,
            },
            {
              label: 'المشتريات',
              data: tradeSeries.purchases,
              borderWidth: 2,
              tension: .25,
            },
            {
              label: 'المصروفات',
              data: tradeSeries.expenses,
              borderWidth: 2,
              tension: .25,
            },
          ],
        },
        options: {
          responsive: true,
          interaction: { mode: 'index', intersect: false },
          scales: {
            y: { beginAtZero: true, ticks: { precision: 0 } }
          }
        }
      });
    }
  });
</script>
@endsection
