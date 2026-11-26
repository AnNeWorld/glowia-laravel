@extends('admin.app')
@section('content')

<style>
    .an-wrap{max-width:1300px;margin:1.5rem auto;padding:0 1rem}
    .an-head{display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;margin-bottom:1.1rem}
    .an-head h1{font-size:1.4rem;font-weight:800;color:#212529;margin:0}
    .an-head p{font-size:.82rem;color:#6c757d;margin:0}

    /* Filter bar */
    .an-filters{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:1rem 1.2rem;margin-bottom:1.25rem;box-shadow:0 1px 4px rgba(0,0,0,.05)}
    .an-chips{display:flex;flex-wrap:wrap;gap:.4rem;margin-bottom:.9rem}
    .an-chip{padding:.4rem .95rem;border-radius:50px;border:1px solid #e5e7eb;background:#f8f9fa;font-size:.78rem;font-weight:600;color:#495057;cursor:pointer}
    .an-chip.on{background:linear-gradient(135deg,#198754,#20c997);color:#fff;border-color:transparent}
    .an-fgrid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.8rem;align-items:end}
    .an-f label{display:block;font-size:.68rem;font-weight:700;color:#6c757d;margin-bottom:.3rem}
    .an-f select,.an-f input{width:100%;padding:.55rem .7rem;border:1px solid #e5e7eb;border-radius:10px;background:#f8f9fa;font-size:.83rem;font-family:inherit;outline:none}
    .an-f select:focus,.an-f input:focus{border-color:#198754;background:#fff}
    .an-btns{display:flex;gap:.5rem}
    .an-apply{flex:1;padding:.6rem 1rem;border:0;border-radius:50px;background:#212529;color:#fff;font-weight:700;font-size:.82rem;cursor:pointer}
    .an-reset{padding:.6rem 1rem;border-radius:50px;border:1px solid #e5e7eb;background:#f8f9fa;color:#495057;font-weight:600;font-size:.82rem;text-decoration:none}

    /* Gradient KPI tiles */
    .an-kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1rem}
    .an-kpi{position:relative;overflow:hidden;border-radius:14px;padding:1.1rem 1.2rem;color:#fff;min-height:118px;box-shadow:0 4px 14px rgba(0,0,0,.08)}
    .an-kpi small{display:block;font-size:.8rem;font-weight:700;opacity:.95}
    .an-kpi b{display:block;font-size:1.65rem;font-weight:800;margin:.25rem 0 .45rem;line-height:1.1}
    .an-kpi span{font-size:.76rem;opacity:.92}
    .an-kpi i.ic{position:absolute;right:1rem;top:1rem;width:42px;height:42px;border-radius:50%;background:rgba(255,255,255,.25);display:flex;align-items:center;justify-content:center}
    .an-kpi i.bg{position:absolute;right:-8px;bottom:-14px;font-size:4.5rem;opacity:.14}
    .an-pill{display:inline-block;background:rgba(255,255,255,.25);padding:.1rem .55rem;border-radius:50px;font-weight:700}
    .g-purple{background:linear-gradient(135deg,#6a5ae0,#8e82f0)}
    .g-blue{background:linear-gradient(135deg,#1e88e5,#64b5f6)}
    .g-green{background:linear-gradient(135deg,#0fb381,#4fe3c1)}
    .g-coral{background:linear-gradient(135deg,#e0705a,#f4a28f)}
    .g-pink{background:linear-gradient(135deg,#ec4899,#f78fb8)}
    .g-teal{background:linear-gradient(135deg,#17c3c3,#6ee7e7)}
    .g-amber{background:linear-gradient(135deg,#f7b733,#f5a524)}
    .g-red{background:linear-gradient(135deg,#d93636,#f57373)}

    /* Cards */
    .an-row{display:grid;gap:1rem;margin-bottom:1rem}
    .an-r-2-1{grid-template-columns:2fr 1fr}
    .an-r-1-1{grid-template-columns:1fr 1fr}
    .an-r-3{grid-template-columns:repeat(3,1fr)}
    .an-card{background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:1.1rem 1.2rem;box-shadow:0 1px 4px rgba(0,0,0,.05);min-width:0}
    .an-card h3{font-size:.95rem;font-weight:800;color:#212529;margin:0 0 .9rem;padding-left:.6rem;border-left:3px solid #e8590c}
    .an-chart{position:relative;height:270px}
    .an-chart.sm{height:230px}
    .an-empty{color:#9ca3af;font-size:.82rem;text-align:center;padding:2rem 0}

    table.an-t{width:100%;border-collapse:collapse;font-size:.82rem}
    .an-t th{text-align:left;font-size:.7rem;color:#6c757d;font-weight:700;padding:.5rem .4rem;border-bottom:1px solid #e5e7eb}
    .an-t td{padding:.6rem .4rem;border-bottom:1px solid #f1f3f5;color:#212529}
    .an-t td.r,.an-t th.r{text-align:right}
    .an-bar{height:6px;border-radius:6px;background:#eef0f2;margin-top:.3rem;overflow:hidden}
    .an-bar div{height:100%;background:linear-gradient(90deg,#198754,#20c997)}
    .an-badge{padding:.15rem .6rem;border-radius:50px;font-size:.7rem;font-weight:700;background:#f1f3f5;color:#495057;text-transform:capitalize}
    .an-badge.pending{background:#fff3cd;color:#8a6d00}.an-badge.confirmed,.an-badge.processing{background:#dbeafe;color:#1d4ed8}
    .an-badge.shipped{background:#e0e7ff;color:#4338ca}.an-badge.delivered{background:#d1fae5;color:#047857}.an-badge.cancelled{background:#fee2e2;color:#b91c1c}

    @media(max-width:1000px){.an-kpis{grid-template-columns:repeat(2,1fr)}.an-r-2-1,.an-r-1-1,.an-r-3{grid-template-columns:1fr}}
    @media(max-width:520px){.an-kpis{grid-template-columns:1fr}}
</style>

@php
    $presets = ['today'=>'Today','yesterday'=>'Yesterday','7d'=>'Last 7 days','30d'=>'Last 30 days','this_month'=>'This month','last_month'=>'Last month','this_year'=>'This year','custom'=>'Custom'];
    $inr = fn($v) => '₹' . number_format($v, 2);
    $arrow = fn($g) => ($g >= 0 ? '↗ +' : '↘ ') . $g . '%';
@endphp

<div class="an-wrap">

    <div class="an-head">
        <div>
            <h1>Analytics</h1>
            <p>{{ $from->format('d M Y') }} – {{ $to->format('d M Y') }} · compared with the previous period of the same length</p>
        </div>
    </div>

    {{-- FILTERS --}}
    <form method="GET" action="{{ url()->current() }}" class="an-filters" id="anForm">
        <input type="hidden" name="range" id="rangeInput" value="{{ $preset }}">
        <div class="an-chips">
            @foreach($presets as $k => $v)
                <button type="button" class="an-chip {{ $preset === $k ? 'on' : '' }}" data-range="{{ $k }}">{{ $v }}</button>
            @endforeach
        </div>
        <div class="an-fgrid">
            <div class="an-f" id="fromBox" style="{{ $preset==='custom' ? '' : 'display:none' }}"><label>From</label><input type="date" name="from_date" value="{{ request('from_date') }}"></div>
            <div class="an-f" id="toBox" style="{{ $preset==='custom' ? '' : 'display:none' }}"><label>To</label><input type="date" name="to_date" value="{{ request('to_date') }}"></div>
            <div class="an-f"><label>Order status</label>
                <select name="status"><option value="">All</option>
                    @foreach(['pending','confirmed','processing','shipped','delivered','cancelled'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select></div>
            <div class="an-f"><label>Payment status</label>
                <select name="payment_status"><option value="">All</option>
                    @foreach(['paid','pending','failed','refunded'] as $s)
                        <option value="{{ $s }}" @selected(request('payment_status')===$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select></div>
            <div class="an-f"><label>Payment method</label>
                <select name="payment_method"><option value="">All</option>
                    @foreach(['cod'=>'Cash on delivery','online'=>'Online','razorpay'=>'Razorpay','upi'=>'UPI'] as $k=>$v)
                        <option value="{{ $k }}" @selected(request('payment_method')===$k)>{{ $v }}</option>
                    @endforeach
                </select></div>
            <div class="an-f"><label>Category</label>
                <select name="category_id"><option value="">All</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select></div>
            <div class="an-f"><label>Min amount (₹)</label><input type="number" name="min_amount" value="{{ request('min_amount') }}" placeholder="0"></div>
            <div class="an-f"><label>Max amount (₹)</label><input type="number" name="max_amount" value="{{ request('max_amount') }}" placeholder="Any"></div>
            <div class="an-btns">
                <button class="an-apply" type="submit">Apply</button>
                <a class="an-reset" href="{{ url()->current() }}">Reset</a>
            </div>
        </div>
    </form>

    {{-- KPI ROW 1 --}}
    <div class="an-kpis">
        <div class="an-kpi g-purple"><i class="ic fas fa-rupee-sign"></i><i class="bg fas fa-rupee-sign"></i>
            <small>Revenue</small><b>{{ $inr($kpi['revenue']) }}</b>
            <span class="an-pill">{{ $arrow($kpi['revenue_growth']) }}</span> <span>vs previous</span></div>
        <div class="an-kpi g-blue"><i class="ic fas fa-shopping-cart"></i><i class="bg fas fa-shopping-cart"></i>
            <small>Orders</small><b>{{ number_format($kpi['orders']) }}</b>
            <span class="an-pill">{{ $arrow($kpi['orders_growth']) }}</span> <span>vs previous</span></div>
        <div class="an-kpi g-green"><i class="ic fas fa-receipt"></i><i class="bg fas fa-receipt"></i>
            <small>Avg. order value</small><b>{{ $inr($kpi['aov']) }}</b>
            <span class="an-pill">{{ $arrow($kpi['aov_growth']) }}</span> <span>vs previous</span></div>
        <div class="an-kpi g-coral"><i class="ic fas fa-clock"></i><i class="bg fas fa-clock"></i>
            <small>Pending orders</small><b>{{ $kpi['pending'] }}</b><span>Need processing</span></div>
    </div>

    {{-- KPI ROW 2 --}}
    <div class="an-kpis">
        <div class="an-kpi g-pink"><i class="ic fas fa-box-open"></i><i class="bg fas fa-box-open"></i>
            <small>Items sold</small><b>{{ number_format($itemsSold) }}</b><span>{{ $totals['products'] }} products in store</span></div>
        <div class="an-kpi g-teal"><i class="ic fas fa-users"></i><i class="bg fas fa-users"></i>
            <small>Customers</small><b>{{ number_format($totals['users']) }}</b><span>+{{ $totals['new_users'] }} new in range</span></div>
        <div class="an-kpi g-amber"><i class="ic fas fa-truck"></i><i class="bg fas fa-truck"></i>
            <small>Delivered</small><b>{{ $kpi['delivered'] }}</b><span>{{ $kpi['orders'] ? round($kpi['delivered']/$kpi['orders']*100,1) : 0 }}% of orders</span></div>
        <div class="an-kpi g-red"><i class="ic fas fa-times-circle"></i><i class="bg fas fa-times-circle"></i>
            <small>Cancelled / failed</small><b>{{ $kpi['cancelled'] }}</b><span>{{ $kpi['cancel_rate'] }}% cancel rate</span></div>
    </div>

    {{-- TREND + STATUS --}}
    <div class="an-row an-r-2-1">
        <div class="an-card"><h3>Revenue & orders trend</h3><div class="an-chart"><canvas id="cTrend"></canvas></div></div>
        <div class="an-card"><h3>Order status</h3><div class="an-chart"><canvas id="cStatus"></canvas></div></div>
    </div>

    {{-- CATEGORY / PAYMENT / CUSTOMERS --}}
    <div class="an-row an-r-3">
        <div class="an-card"><h3>Sales by category</h3><div class="an-chart sm"><canvas id="cCat"></canvas></div></div>
        <div class="an-card"><h3>Payment status</h3><div class="an-chart sm"><canvas id="cPay"></canvas></div></div>
        <div class="an-card"><h3>New vs returning customers</h3><div class="an-chart sm"><canvas id="cCust"></canvas></div></div>
    </div>

    {{-- WEEKDAY / HOUR --}}
    <div class="an-row an-r-1-1">
        <div class="an-card"><h3>Orders by weekday</h3><div class="an-chart sm"><canvas id="cWeek"></canvas></div></div>
        <div class="an-card"><h3>Orders by hour</h3><div class="an-chart sm"><canvas id="cHour"></canvas></div></div>
    </div>

    {{-- TABLES --}}
    <div class="an-row an-r-1-1">
        <div class="an-card">
            <h3>Top products</h3>
            @php $maxRev = max(1, (float) ($topProducts->max('revenue') ?? 1)); @endphp
            @forelse($topProducts as $p)
                <div style="margin-bottom:.8rem">
                    <div style="display:flex;justify-content:space-between;font-size:.83rem">
                        <span>{{ \Illuminate\Support\Str::limit($p->name, 38) }}</span>
                        <b>{{ $inr($p->revenue) }} <small style="color:#6c757d;font-weight:500">· {{ $p->qty }} sold</small></b>
                    </div>
                    <div class="an-bar"><div style="width:{{ round($p->revenue / $maxRev * 100) }}%"></div></div>
                </div>
            @empty <div class="an-empty">No product sales in this range.</div> @endforelse
        </div>

        <div class="an-card">
            <h3>Top customers</h3>
            @if($topCustomers->count())
            <table class="an-t"><thead><tr><th>Customer</th><th class="r">Orders</th><th class="r">Spent</th></tr></thead><tbody>
                @foreach($topCustomers as $c)
                    <tr><td>{{ trim($c->first_name.' '.$c->last_name) ?: 'Guest' }}<br><small style="color:#6c757d">{{ $c->email }}</small></td>
                        <td class="r">{{ $c->orders_count }}</td><td class="r"><b>{{ $inr($c->spent) }}</b></td></tr>
                @endforeach
            </tbody></table>
            @else <div class="an-empty">No customers in this range.</div> @endif
        </div>
    </div>

    <div class="an-card">
        <h3>Recent orders in range</h3>
        @if($recent->count())
        <div style="overflow-x:auto"><table class="an-t"><thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Status</th><th>Payment</th><th class="r">Amount</th></tr></thead><tbody>
            @foreach($recent as $o)
                <tr><td><a href="{{ route('orders.show', $o->id) }}">#{{ $o->order_id ?? $o->id }}</a></td>
                    <td>{{ $o->first_name }} {{ $o->last_name }}</td>
                    <td>{{ $o->created_at->format('d M, h:i A') }}</td>
                    <td><span class="an-badge {{ $o->order_status }}">{{ $o->order_status }}</span></td>
                    <td><span class="an-badge">{{ $o->payment_status }}</span></td>
                    <td class="r"><b>{{ $inr($o->total_amount) }}</b></td></tr>
            @endforeach
        </tbody></table></div>
        @else <div class="an-empty">No orders match these filters.</div> @endif
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(function () {
    // Filter chips
    var form = document.getElementById('anForm'), ri = document.getElementById('rangeInput');
    document.querySelectorAll('.an-chip').forEach(function (b) {
        b.addEventListener('click', function () {
            ri.value = b.dataset.range;
            var c = b.dataset.range === 'custom';
            document.getElementById('fromBox').style.display = c ? '' : 'none';
            document.getElementById('toBox').style.display = c ? '' : 'none';
            document.querySelectorAll('.an-chip').forEach(function (x) { x.classList.toggle('on', x === b); });
            if (!c) form.submit();
        });
    });

    var D = @json($charts);
    Chart.defaults.font.family = 'inherit';
    Chart.defaults.font.size = 11;

    function grad(ctx, a, b) {
        var g = ctx.createLinearGradient(0, 0, 0, 280);
        g.addColorStop(0, a); g.addColorStop(1, b); return g;
    }
    function el(id) { return document.getElementById(id).getContext('2d'); }
    var vals = function (o) { return Object.keys(o || {}).map(function (k) { return o[k]; }); };
    var keys = function (o) { return Object.keys(o || {}).map(function (k) { return k || 'N/A'; }); };
    var palette = ['#6a5ae0','#1e88e5','#0fb381','#f5a524','#ec4899','#17c3c3','#e0705a','#d93636'];
    var money = function (v) { return '₹' + Number(v).toLocaleString('en-IN'); };

    // Trend
    var t = el('cTrend');
    new Chart(t, {
        data: { labels: D.labels, datasets: [
            { type: 'line', label: 'Revenue', data: D.revSeries, borderColor: '#6a5ae0', backgroundColor: grad(t, 'rgba(106,90,224,.35)', 'rgba(106,90,224,0)'), fill: true, tension: .35, pointRadius: 0, yAxisID: 'y' },
            { type: 'bar', label: 'Orders', data: D.ordSeries, backgroundColor: grad(t, '#4fe3c1', '#0fb381'), borderRadius: 4, yAxisID: 'y1', maxBarThickness: 18 }
        ]},
        options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } },
            scales: { x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } },
                y: { ticks: { callback: money }, grid: { color: '#f1f3f5' } },
                y1: { position: 'right', grid: { display: false }, ticks: { precision: 0 } } } }
    });

    function donut(id, obj, colors) {
        if (!vals(obj).length) { document.getElementById(id).parentNode.innerHTML = '<div class="an-empty">No data</div>'; return; }
        new Chart(el(id), { type: 'doughnut',
            data: { labels: keys(obj), datasets: [{ data: vals(obj), backgroundColor: colors || palette, borderWidth: 0 }] },
            options: { maintainAspectRatio: false, cutout: '64%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } } } });
    }
    donut('cStatus', D.statusSplit);
    donut('cPay', D.paySplit, ['#0fb381','#f5a524','#d93636','#6a5ae0']);
    donut('cCust', D.customerMix, ['#1e88e5','#ec4899']);

    // Category
    if (D.catLabels.length) {
        new Chart(el('cCat'), { type: 'bar',
            data: { labels: D.catLabels, datasets: [{ data: D.catRevenue, backgroundColor: palette, borderRadius: 6 }] },
            options: { indexAxis: 'y', maintainAspectRatio: false, plugins: { legend: { display: false } },
                scales: { x: { ticks: { callback: money }, grid: { color: '#f1f3f5' } }, y: { grid: { display: false } } } } });
    } else { document.getElementById('cCat').parentNode.innerHTML = '<div class="an-empty">No data</div>'; }

    // Weekday / hour
    var w = el('cWeek');
    new Chart(w, { type: 'bar', data: { labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
        datasets: [{ data: D.weekdayData, backgroundColor: grad(w, '#f78fb8', '#ec4899'), borderRadius: 6 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { ticks: { precision: 0 }, grid: { color: '#f1f3f5' } } } } });

    var h = el('cHour');
    new Chart(h, { type: 'line', data: { labels: D.hourData.map(function (_, i) { return i + ':00'; }),
        datasets: [{ data: D.hourData, borderColor: '#17c3c3', backgroundColor: grad(h, 'rgba(23,195,195,.35)', 'rgba(23,195,195,0)'), fill: true, tension: .35, pointRadius: 0 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }, ticks: { maxTicksLimit: 8 } }, y: { ticks: { precision: 0 }, grid: { color: '#f1f3f5' } } } } });
})();
</script>

@endsection