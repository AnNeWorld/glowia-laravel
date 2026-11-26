@extends('admin.app')
@section('content')

@php
    $money = function ($n) {
        $n = (float) $n;
        return '₹' . (fmod($n, 1) == 0 ? number_format($n, 0) : number_format($n, 2));
    };
    $assetImg = function ($path) {
        return $path ? asset('storage/' . ltrim($path, '/')) : null;
    };

    $ordersData = collect($orders->items())->mapWithKeys(function ($o) use ($assetImg) {

        $items = collect($o->items ?? [])->map(function ($it) use ($assetImg) {
            $p   = $it->product;
            $img = $assetImg($it->product_image ?? null);
            if (!$img && $p) {
                $imgs = $p->images;
                if (is_string($imgs)) { $imgs = json_decode($imgs, true); }
                if (is_array($imgs) && count($imgs)) { $img = $assetImg($imgs[0]); }
            }
            $qty = (int) ($it->quantity ?? $it->qty ?? 1);
            return [
                'name'  => $it->product_name ?: ($p->name ?? 'Product'),
                'sku'   => $p->sku ?? null,
                'qty'   => $qty,
                'price' => (float) $it->price,
                'total' => (float) ($it->total_price ?? ($it->price * $qty)),
                'img'   => $img,
            ];
        })->values();

        $addr = implode(', ', array_filter([$o->address_line_1, $o->address_line_2, $o->city, $o->state]));
        if (!empty($o->pincode)) { $addr .= ($addr ? ' - ' : '') . $o->pincode; }

        $isCod = strtoupper((string) $o->payment_method) === 'COD';
        if ($o->payment_status === 'paid')       { $payLabel = 'Paid';    $payClass = 'paid'; }
        elseif ($o->payment_status === 'failed') { $payLabel = 'Failed';  $payClass = 'failed'; }
        elseif ($isCod)                          { $payLabel = 'COD';     $payClass = 'cod'; }
        else                                     { $payLabel = 'Pending'; $payClass = 'pending'; }

        $name = trim(($o->first_name ?? '') . ' ' . ($o->last_name ?? ''));

        return [$o->id => [
            'id'            => $o->id,
            'order_id'      => $o->order_id,
            'name'          => $name !== '' ? $name : 'N/A',
            'email'         => $o->email,
            'phone'         => $o->phone,
            'address'       => $addr ?: 'N/A',
            'delivery_note' => $o->delivery_note,
            'status'        => $o->order_status,
            'payment_method'=> $o->payment_method,
            'payment_status'=> $o->payment_status,
            'pay_label'     => $payLabel,
            'pay_class'     => $payClass,
            'transaction_id'=> $o->transaction_id,
            'subtotal'      => (float) ($o->subtotal ?? $o->total_amount),
            'shipping'      => (float) ($o->shipping_charge ?? 0),
            'discount'      => (float) ($o->discount ?? 0),
            'total'         => (float) ($o->total_amount ?? 0),
            'date'          => $o->created_at ? $o->created_at->format('d M Y') : 'N/A',
            'time'          => $o->created_at ? $o->created_at->format('h:i A') : '',
            'created_full'  => $o->created_at ? $o->created_at->format('d M Y, h:i A') : 'N/A',
            'items'         => $items,
            'timeline'      => collect($o->statusUpdates ?? [])->map(function ($u) {
                return [
                    'status' => $u->status,
                    'remark' => $u->remark,
                    'at'     => $u->created_at ? $u->created_at->format('d M Y, h:i A') : '',
                ];
            })->values(),
        ]];
    });

    $cards = [
        ['all',        'Total',      $overall['all_orders'],  'bx-cart',         'gold'],
        ['pending',    'Pending',    $overall['pending'],     'bx-time-five',    'orange'],
        ['processing', 'Processing', $overall['processing'],  'bx-package',      'blue'],
        ['shipped',    'Shipped',    $overall['shipped'],     'bx-trip',         'green'],
        ['delivered',  'Delivered',  $overall['delivered'],   'bx-check-circle', 'teal'],
    ];
    $cardUrls = [
        'all'        => route('orders.index'),
        'pending'    => route('orders.index', ['status' => 'pending']),
        'processing' => route('orders.index', ['status' => 'processing']),
        'shipped'    => route('orders.index', ['status' => 'shipped']),
        'delivered'  => route('orders.index', ['status' => 'delivered']),
    ];

    $statusOptions = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
    $hasMore = request()->filled('min_amount') || request()->filled('max_amount') || request('date') === 'today';
@endphp

<link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

<style>
.og-page{
    --og:#b58a2f; --og-dark:#8f6a1f; --og-pale:#faf5e8; --og-line:#ece7dc;
    --og-ink:#1f2430; --og-soft:#6b7280;
    color:var(--og-ink); font-size:12px; padding:14px; box-sizing:border-box;
}
.og-page *, .og-panel *, .og-menu *{ box-sizing:border-box; }
.og-page i.bx{ vertical-align:middle; }

.og-head{ display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:8px; margin-bottom:12px; }
.og-title{ font-size:20px; font-weight:700; margin:0; line-height:1.2; }
.og-crumb{ font-size:11px; color:var(--og-soft); }
.og-crumb a{ color:var(--og-soft); text-decoration:none; }
.og-btn-gold{ background:var(--og); color:#fff; border:0; border-radius:7px; padding:7px 13px; font-weight:600; font-size:12px; display:inline-flex; align-items:center; justify-content:center; gap:5px; text-decoration:none; cursor:pointer; line-height:1.2; }
.og-btn-gold:hover{ background:var(--og-dark); color:#fff; }
.og-btn-gold:disabled{ opacity:.6; cursor:not-allowed; }
.og-btn-line{ background:#fff; color:var(--og-ink); border:1px solid #d9dce3; border-radius:7px; padding:7px 12px; font-size:12px; display:inline-flex; align-items:center; justify-content:center; gap:5px; text-decoration:none; cursor:pointer; line-height:1.2; }
.og-btn-line:hover{ background:#f6f2e6; color:var(--og-ink); }

/* stats */
.og-stats{ display:grid; grid-template-columns:repeat(5,1fr); gap:10px; }
.og-stat{ background:#fff; border:1px solid var(--og-line); border-radius:10px; padding:10px 12px; display:flex; align-items:center; gap:10px; text-decoration:none; color:inherit; transition:.15s; min-width:0; }
.og-stat:hover{ box-shadow:0 4px 12px rgba(0,0,0,.08); color:inherit; }
.og-stat-ico{ width:36px; height:36px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:19px; flex-shrink:0; }
.og-stat-ico.gold{ background:#fbf1dc; color:#b58a2f; }
.og-stat-ico.orange{ background:#fff0e1; color:#e8801a; }
.og-stat-ico.blue{ background:#e8f0fe; color:#3b6fe0; }
.og-stat-ico.green{ background:#e4f6ec; color:#1f9d57; }
.og-stat-ico.teal{ background:#e1f5f3; color:#14a090; }
.og-stat b{ font-size:18px; font-weight:700; display:block; line-height:1.1; }
.og-stat small{ color:var(--og-soft); font-size:11px; }
.og-mini{ font-size:11px; color:var(--og-soft); margin:8px 2px 0; line-height:1.7; }
.og-mini b{ color:var(--og-ink); }

/* filters */
.og-filter{ background:#fff; border:1px solid var(--og-line); border-radius:10px; padding:10px; margin:12px 0; }
.og-fgrid{ display:grid; grid-template-columns:2.2fr 1fr 1fr 1fr 1fr auto; gap:8px; align-items:center; }
.og-in{ width:100%; height:34px; font-size:12px; border:1px solid #e3e6ec; border-radius:7px; padding:0 10px; background:#fff; color:var(--og-ink); outline:none; }
.og-in:focus{ border-color:var(--og); }
.og-search{ position:relative; }
.og-search i{ position:absolute; left:9px; top:50%; transform:translateY(-50%); color:#9aa0ab; font-size:15px; }
.og-search .og-in{ padding-left:30px; }
.og-fbtns{ display:flex; gap:6px; }
.og-fbtns .og-btn-gold, .og-fbtns .og-btn-line{ height:34px; padding:0 12px; }
.og-morelink{ display:inline-block; margin-top:7px; font-size:11px; color:var(--og-dark); cursor:pointer; text-decoration:none; }
#moreFilters{ display:none; margin-top:6px; }
#moreFilters.open{ display:grid; grid-template-columns:repeat(3,1fr); gap:8px; max-width:520px; }

/* table */
.og-card{ background:#fff; border:1px solid var(--og-line); border-radius:10px; overflow:hidden; }
.og-table{ width:100%; margin:0; border-collapse:collapse; }
.og-table th{ font-size:11px; font-weight:600; color:#4b5260; background:#fafaf8; border-bottom:1px solid var(--og-line); padding:8px 10px; white-space:nowrap; text-align:left; }
.og-table td{ padding:8px 10px; vertical-align:middle; border-bottom:1px solid #f1eee6; font-size:12px; }
.og-table tbody tr:hover{ background:#fffdf7; }
.og-table tbody tr.active-row{ background:var(--og-pale); }
.og-chk{ width:15px; height:15px; cursor:pointer; accent-color:var(--og); }
.og-link{ background:none; border:0; padding:0; color:var(--og-dark); font-weight:700; cursor:pointer; font-size:12px; }
.og-link:hover{ text-decoration:underline; }
.og-flex{ display:flex; align-items:center; gap:8px; }
.og-fw6{ font-weight:600; } .og-fw7{ font-weight:700; }
.og-avatar{ width:28px; height:28px; border-radius:50%; background:#f3e7c9; color:var(--og-dark); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:12px; flex-shrink:0; }
.og-avatar.lg{ width:42px; height:42px; font-size:17px; }
.og-thumbs{ display:flex; gap:4px; }
.og-thumb{ width:28px; height:28px; border-radius:6px; border:1px solid var(--og-line); object-fit:cover; background:#f6f3ea; display:flex; align-items:center; justify-content:center; color:#c2b999; font-size:14px; }
.og-muted{ color:var(--og-soft); font-size:11px; }
.og-ell{ max-width:170px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.og-ico-btn{ width:28px; height:28px; border:0; background:transparent; border-radius:7px; color:#4b5260; font-size:17px; display:inline-flex; align-items:center; justify-content:center; cursor:pointer; padding:0; }
.og-ico-btn:hover{ background:#f1eee6; }

.og-badge{ display:inline-block; padding:3px 9px; border-radius:5px; font-size:11px; font-weight:600; white-space:nowrap; }
.st-pending{ background:#fff1dd; color:#c46a0a; }
.st-confirmed{ background:#dff4f7; color:#0e7f93; }
.st-processing{ background:#e4edff; color:#2f5fd0; }
.st-shipped{ background:#efe6ff; color:#6a3fc4; }
.st-delivered, .st-completed{ background:#dff5e8; color:#188a4c; }
.st-cancelled{ background:#fde3e1; color:#cc2f25; }
.pay-paid{ background:#dff5e8; color:#188a4c; }
.pay-cod{ background:#fff1dd; color:#c46a0a; }
.pay-pending{ background:#fff7d6; color:#9a7500; }
.pay-failed{ background:#fde3e1; color:#cc2f25; }

.og-foot{ display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:8px; padding:9px 12px; font-size:11px; color:var(--og-soft); }
.og-foot svg{ width:14px; height:14px; display:inline-block; }
.og-foot nav a, .og-foot nav span{ font-size:11px; }
.og-foot .pagination{ margin:0; font-size:11px; }

/* bulk bar */
.og-bulk{ position:fixed; left:50%; bottom:16px; transform:translateX(-50%); background:#1f2430; color:#fff; border-radius:10px; padding:8px 12px; display:none; align-items:center; gap:10px; z-index:9000; box-shadow:0 10px 30px rgba(0,0,0,.3); font-size:12px; }
.og-bulk.show{ display:flex; }
.og-bulk button{ border:0; border-radius:7px; padding:5px 10px; font-size:12px; font-weight:600; cursor:pointer; }

/* menu */
.og-menu{ display:none; position:fixed; z-index:9500; min-width:150px; background:#fff; border:1px solid var(--og-line); border-radius:9px; box-shadow:0 10px 28px rgba(0,0,0,.15); padding:5px; }
.og-menu.open{ display:block; }
.og-menu a, .og-menu button{ display:flex; align-items:center; gap:7px; width:100%; text-align:left; background:none; border:0; padding:7px 9px; border-radius:6px; font-size:12px; color:var(--og-ink); text-decoration:none; cursor:pointer; }
.og-menu a:hover, .og-menu button:hover{ background:#f6f2e6; }
.og-menu .danger{ color:#cc2f25; }
.og-menu hr{ margin:4px 0; border:0; border-top:1px solid var(--og-line); }

/* panel */
.og-backdrop{ position:fixed; inset:0; background:rgba(0,0,0,.4); z-index:9600; opacity:0; visibility:hidden; transition:.25s; }
.og-backdrop.show{ opacity:1; visibility:visible; }
.og-panel{ position:fixed; top:0; right:0; height:100%; width:400px; max-width:100vw; background:#fff; z-index:9700; transform:translateX(100%); transition:transform .28s ease; display:flex; flex-direction:column; box-shadow:-8px 0 30px rgba(0,0,0,.15); font-size:12px; color:#1f2430; --og:#b58a2f; --og-dark:#8f6a1f; --og-line:#ece7dc; --og-soft:#6b7280; }
.og-panel.open{ transform:translateX(0); }
.og-panel-head{ display:flex; justify-content:space-between; align-items:flex-start; padding:12px 16px; border-bottom:1px solid var(--og-line); }
.og-panel-head h5{ margin:0 0 3px; font-weight:700; font-size:15px; }
.og-close{ background:none; border:0; font-size:24px; line-height:1; cursor:pointer; color:#4b5260; padding:0 4px; }
.og-tabs{ display:flex; gap:18px; padding:0 16px; border-bottom:1px solid var(--og-line); }
.og-tab{ background:none; border:0; padding:9px 2px; font-size:12px; font-weight:600; color:var(--og-soft); border-bottom:2px solid transparent; cursor:pointer; }
.og-tab.active{ color:var(--og-dark); border-bottom-color:var(--og); }
.og-pane{ display:none; padding:12px 16px; overflow-y:auto; flex:1; min-height:0; }
.og-pane.active{ display:block; }
.og-sec{ font-weight:700; font-size:12px; margin:0 0 6px; }
.og-block{ margin-bottom:13px; }
.og-addr{ display:flex; gap:8px; line-height:1.45; }
.og-addr i{ color:var(--og); font-size:17px; margin-top:1px; }
.og-item{ display:flex; gap:9px; align-items:center; padding:5px 0; }
.og-item img, .og-item .ph{ width:36px; height:36px; border-radius:6px; object-fit:cover; border:1px solid var(--og-line); background:#f6f3ea; flex-shrink:0; display:flex; align-items:center; justify-content:center; color:#c2b999; }
.og-item .nm{ font-weight:600; font-size:12px; }
.og-item .sub{ font-size:11px; color:var(--og-soft); }
.og-item .pr{ margin-left:auto; text-align:right; font-weight:700; font-size:12px; }
.og-row{ display:flex; justify-content:space-between; gap:10px; padding:3px 0; }
.og-row .l{ color:var(--og-soft); }
.og-row.total{ border-top:1px dashed var(--og-line); margin-top:4px; padding-top:7px; font-weight:700; font-size:13px; }
.og-row.total .v{ color:var(--og-dark); font-size:14px; }
.og-pfoot{ border-top:1px solid var(--og-line); padding:10px 16px; background:#fff; }
.og-pfoot .og-in{ height:32px; }
.og-pfoot textarea.og-in{ height:auto; padding:6px 10px; resize:none; display:block; margin-top:6px; }
.og-prow{ display:flex; gap:8px; align-items:center; }
.og-prow select{ flex:1; }
.og-hint{ font-size:10.5px; color:var(--og-soft); margin-top:5px; }
.og-tl{ position:relative; padding-left:22px; }
.og-tl:before{ content:''; position:absolute; left:6px; top:5px; bottom:5px; width:2px; background:var(--og-line); }
.og-tl-item{ position:relative; margin-bottom:13px; }
.og-tl-item:before{ content:''; position:absolute; left:-20px; top:2px; width:10px; height:10px; border-radius:50%; background:var(--og); border:2px solid #fff; box-shadow:0 0 0 2px var(--og-line); }
.og-tl-item .t{ font-weight:600; font-size:12px; }
.og-tl-item .d{ font-size:11px; color:var(--og-soft); }
.og-tl-item .r{ margin-top:3px; background:#faf8f2; border-radius:7px; padding:5px 8px; }
.og-note{ background:#faf8f2; border:1px solid var(--og-line); border-radius:8px; padding:8px 10px; margin-bottom:8px; }
.og-note .d{ font-size:10.5px; color:var(--og-soft); margin-bottom:2px; }
.og-btns{ display:flex; gap:6px; margin-top:8px; flex-wrap:wrap; }

.og-toast{ position:fixed; top:16px; right:16px; z-index:9900; background:#1f2430; color:#fff; padding:10px 15px; border-radius:9px; font-size:12px; opacity:0; visibility:hidden; transform:translateY(-10px); transition:.25s; box-shadow:0 8px 24px rgba(0,0,0,.25); max-width:300px; }
.og-toast.show{ opacity:1; visibility:visible; transform:translateY(0); }
.og-toast.ok{ background:#188a4c; }
.og-toast.err{ background:#cc2f25; }

/* ───── tablet ───── */
@media (max-width:1100px){
    .og-fgrid{ grid-template-columns:repeat(3,1fr); }
    .og-fgrid .og-search{ grid-column:1 / -1; }
    .og-fbtns{ grid-column:1 / -1; }
    .og-fbtns .og-btn-gold{ flex:1; }
}
@media (max-width:991px){
    .og-stats{ grid-template-columns:repeat(3,1fr); }
}

/* ───── mobile: table becomes cards ───── */
@media (max-width:767px){
    .og-page{ padding:10px; }
    .og-stats{ grid-template-columns:repeat(2,1fr); gap:8px; }
    .og-fgrid{ grid-template-columns:1fr 1fr; }
    #moreFilters.open{ grid-template-columns:1fr 1fr; }
    .og-table thead{ display:none; }
    .og-table, .og-table tbody{ display:block; }
    .og-table tbody tr{ display:block; margin:8px; border:1px solid var(--og-line); border-radius:10px; padding:6px 10px; position:relative; }
    .og-table td{ display:flex; justify-content:space-between; align-items:center; gap:10px; border:0; padding:5px 0; }
    .og-table td::before{ content:attr(data-label); color:var(--og-soft); font-size:11px; flex-shrink:0; }
    .og-table td.td-chk{ position:absolute; top:6px; right:8px; padding:0; }
    .og-table td.td-chk::before{ display:none; }
    .og-table td.td-empty{ display:block; text-align:center; }
    .og-table td.td-empty::before{ display:none; }
    .og-ell{ max-width:150px; }
    .og-bulk{ width:calc(100% - 20px); justify-content:space-between; }
}
@media (max-width:480px){
    .og-panel{ width:100vw; }
}
</style>

<div class="og-page">

    <div class="og-head">
        <div>
            <h1 class="og-title">Orders</h1>
            <div class="og-crumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a> &rsaquo; Orders</div>
        </div>
        <a href="{{ route('admin.billing') }}" class="og-btn-gold"><i class="bx bx-plus"></i> Add Order</a>
    </div>

    <div class="og-stats">
        @foreach($cards as [$key, $label, $count, $icon, $tone])
            <a href="{{ $cardUrls[$key] }}" class="og-stat">
                <div class="og-stat-ico {{ $tone }}"><i class="bx {{ $icon }}"></i></div>
                <div>
                    <b class="js-stat" data-stat="{{ $key }}">{{ $count }}</b>
                    <small>{{ $label }}</small>
                </div>
            </a>
        @endforeach
    </div>
    <div class="og-mini">
        Aaj ke orders: <b>{{ $overall['today_orders'] }}</b> ({{ $money($overall['today_amount']) }})
        &nbsp;·&nbsp; Confirmed: <b class="js-stat" data-stat="confirmed">{{ $overall['confirmed'] }}</b>
        &nbsp;·&nbsp; Cancelled: <b class="js-stat" data-stat="cancelled">{{ $overall['cancelled'] }}</b>
        &nbsp;·&nbsp; Filtered: <b>{{ $stats['filtered_orders'] }}</b> orders, {{ $money($stats['filtered_amount']) }} (Net {{ $money($stats['filtered_revenue']) }})
    </div>

    {{-- FILTERS --}}
    <form method="GET" action="{{ route('orders.index') }}" class="og-filter">
        <div class="og-fgrid">
            <div class="og-search">
                <i class="bx bx-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" class="og-in" placeholder="Order ID, Customer, Email...">
            </div>
            <select name="status" class="og-in">
                <option value="">All Status</option>
                @foreach($statusOptions as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <select name="payment_status" class="og-in">
                <option value="">All Payment</option>
                <option value="paid"    {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="cod"     {{ request('payment_status') === 'cod' ? 'selected' : '' }}>COD</option>
                <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="failed"  {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
            </select>
            <input type="date" name="from_date" value="{{ request('from_date') }}" class="og-in" title="From date">
            <input type="date" name="to_date" value="{{ request('to_date') }}" class="og-in" title="To date">
            <div class="og-fbtns">
                <button type="submit" class="og-btn-gold" title="Filter"><i class="bx bx-filter-alt"></i> Filter</button>
                <a href="{{ route('orders.index') }}" class="og-btn-line">Reset</a>
            </div>
        </div>

        <a class="og-morelink" href="javascript:void(0)" data-act="more">More filters</a>
        <div id="moreFilters" class="{{ $hasMore ? 'open' : '' }}">
            <input type="number" name="min_amount" value="{{ request('min_amount') }}" class="og-in" placeholder="Min ₹">
            <input type="number" name="max_amount" value="{{ request('max_amount') }}" class="og-in" placeholder="Max ₹">
            <select name="date" class="og-in">
                <option value="">All Dates</option>
                <option value="today" {{ request('date') === 'today' ? 'selected' : '' }}>Today</option>
            </select>
        </div>
    </form>

    {{-- TABLE --}}
    <div class="og-card">
        <table class="og-table" id="ordersTable">
            <thead>
                <tr>
                    <th style="width:34px"><input type="checkbox" class="og-chk" id="checkAll"></th>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th style="width:64px">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($orders as $o)
                @php
                    $d = $ordersData->get($o->id);
                    $thumbs = array_slice($d['items']->all(), 0, 2);
                    $lineCount = $d['items']->count();
                @endphp
                <tr id="order-row-{{ $o->id }}">
                    <td class="td-chk"><input type="checkbox" class="og-chk row-check" value="{{ $o->id }}"></td>
                    <td data-label="Order ID"><button type="button" class="og-link" data-act="open" data-id="{{ $o->id }}">#{{ $o->order_id }}</button></td>
                    <td data-label="Customer">
                        <div class="og-flex">
                            <div class="og-avatar">{{ strtoupper(substr($d['name'] !== 'N/A' ? $d['name'] : 'U', 0, 1)) }}</div>
                            <div>
                                <div class="og-fw6">{{ $d['name'] }}</div>
                                <div class="og-muted og-ell">{{ $o->email ?? 'No email' }}</div>
                            </div>
                        </div>
                    </td>
                    <td data-label="Items">
                        <div class="og-flex">
                            <div class="og-thumbs">
                                @foreach($thumbs as $t)
                                    @if($t['img'])
                                        <img src="{{ $t['img'] }}" class="og-thumb" alt="">
                                    @else
                                        <span class="og-thumb"><i class="bx bx-image"></i></span>
                                    @endif
                                @endforeach
                            </div>
                            <span class="og-muted">{{ $lineCount }} {{ $lineCount == 1 ? 'Item' : 'Items' }}</span>
                        </div>
                    </td>
                    <td data-label="Total" class="og-fw7">{{ $money($o->total_amount ?? 0) }}</td>
                    <td data-label="Payment"><span class="og-badge pay-{{ $d['pay_class'] }}">{{ $d['pay_label'] }}</span></td>
                    <td data-label="Status" class="status-cell"><span class="og-badge st-{{ $o->order_status }}">{{ ucfirst($o->order_status ?? 'N/A') }}</span></td>
                    <td data-label="Date">
                        <div>{{ $d['date'] }} <span class="og-muted">{{ $d['time'] }}</span></div>
                    </td>
                    <td data-label="Action">
                        <div class="og-flex" style="gap:2px">
                            <button type="button" class="og-ico-btn" title="View" data-act="open" data-id="{{ $o->id }}"><i class="bx bx-show"></i></button>
                            <button type="button" class="og-ico-btn" title="More" data-act="menu" data-id="{{ $o->id }}"><i class="bx bx-dots-vertical-rounded"></i></button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="td-empty" style="text-align:center;padding:30px;color:#6b7280">
                        <i class="bx bx-inbox" style="font-size:30px;"></i>
                        <div>No orders found</div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="og-foot">
            <span>Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} orders</span>
            <div>{{ $orders->links() }}</div>
        </div>
    </div>
</div>

{{-- BULK BAR --}}
<div class="og-bulk" id="bulkBar">
    <span><b id="bulkCount">0</b> selected</span>
    <span>
        <button type="button" style="background:#f5b301;color:#1f2430" data-act="export"><i class="bx bx-download"></i> Export CSV</button>
        <button type="button" style="background:#6b7280;color:#fff" data-act="clear">Clear</button>
    </span>
</div>

{{-- MENU (single, shared) --}}
<div class="og-menu" id="ogMenu"></div>

{{-- SIDE PANEL --}}
<div class="og-backdrop" id="ogBackdrop" data-act="close"></div>
<div class="og-panel" id="orderPanel">
    <div class="og-panel-head">
        <div>
            <h5>Order Details</h5>
            <div class="og-flex" style="gap:6px">
                <span class="og-muted" id="panelOrderNo"></span>
                <span id="panelStatusBadge"></span>
            </div>
        </div>
        <button type="button" class="og-close" data-act="close" aria-label="Close">&times;</button>
    </div>

    <div class="og-tabs">
        <button type="button" class="og-tab active" data-tab="overview">Overview</button>
        <button type="button" class="og-tab" data-tab="timeline">Timeline</button>
        <button type="button" class="og-tab" data-tab="notes">Notes</button>
    </div>

    <div class="og-pane active" id="pane-overview"></div>
    <div class="og-pane" id="pane-timeline"></div>
    <div class="og-pane" id="pane-notes"></div>

    <div class="og-pfoot">
        <div class="og-prow">
            <select id="panelStatus" class="og-in">
                @foreach($statusOptions as $st)
                    <option value="{{ $st }}">{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="button" class="og-btn-gold" id="panelUpdateBtn" data-act="submit" style="height:32px">Update</button>
        </div>
        <textarea id="panelRemark" class="og-in" rows="2" placeholder="Remark likho (customer ko email jayega)"></textarea>
        <div class="og-hint">Cancel karne par stock wapas inventory me judega.</div>
    </div>
</div>

<div class="og-toast" id="ogToast"></div>

<script>
(function(){
    var ORDERS      = @json($ordersData->all());
    var CSRF        = @json(csrf_token());
    var STATUS_URL  = @json(url('/admin/orders/status'));
    var ORDERS_URL  = @json(url('/admin/orders'));
    var SHOW_TPL    = @json(route('orders.show', '__ID__'));
    var INVOICE_TPL = @json(route('orders.invoice', '__ID__'));
    var LABELS = { pending:'Pending', confirmed:'Confirmed', processing:'Processing', shipped:'Shipped', delivered:'Delivered', completed:'Completed', cancelled:'Cancelled' };

    var currentId = null;
    function $id(x){ return document.getElementById(x); }

    /* panel, backdrop, menu, toast ko body me le jao (layout ke transform/z-index se bachne ke liye) */
    ['orderPanel','ogBackdrop','ogMenu','ogToast','bulkBar'].forEach(function(id){
        var el = $id(id); if(el) document.body.appendChild(el);
    });

    function esc(s){
        var d = document.createElement('div');
        d.textContent = (s === null || s === undefined) ? '' : String(s);
        return d.innerHTML.replace(/"/g, '&quot;');
    }
    function money(n){
        n = Number(n || 0);
        return '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: (n % 1 === 0 ? 0 : 2), maximumFractionDigits: 2 });
    }
    function statusBadge(st){
        var label = LABELS[st] || (st ? st.charAt(0).toUpperCase() + st.slice(1) : 'N/A');
        return '<span class="og-badge st-' + esc(st) + '">' + esc(label) + '</span>';
    }
    function toast(msg, type){
        var t = $id('ogToast');
        t.className = 'og-toast ' + (type || '');
        t.textContent = msg;
        void t.offsetWidth;
        t.classList.add('show');
        clearTimeout(t._h);
        t._h = setTimeout(function(){ t.classList.remove('show'); }, 3200);
    }

    /* ───── menu ───── */
    function closeMenu(){ $id('ogMenu').classList.remove('open'); }
    function openMenu(btn, id){
        var m = $id('ogMenu');
        var wasOpen = m.classList.contains('open') && m.dataset.id == id;
        closeMenu();
        if(wasOpen) return;
        m.dataset.id = id;
        m.innerHTML =
            '<a href="' + esc(SHOW_TPL.replace('__ID__', id)) + '"><i class="bx bx-link-external"></i>Full page</a>' +
            '<button type="button" data-act="open-edit" data-id="' + id + '"><i class="bx bx-edit"></i>Update status</button>' +
            '<a href="' + esc(INVOICE_TPL.replace('__ID__', id)) + '" target="_blank"><i class="bx bx-receipt"></i>Invoice</a>' +
            '<hr><button type="button" class="danger" data-act="delete" data-id="' + id + '"><i class="bx bx-trash"></i>Delete</button>';
        m.classList.add('open');
        var r = btn.getBoundingClientRect();
        var mw = m.offsetWidth, mh = m.offsetHeight;
        var left = Math.max(8, Math.min(r.right - mw, window.innerWidth - mw - 8));
        var top  = r.bottom + 4;
        if(top + mh > window.innerHeight - 8){ top = Math.max(8, r.top - mh - 4); }
        m.style.left = left + 'px';
        m.style.top  = top + 'px';
    }
    window.addEventListener('scroll', closeMenu, true);
    window.addEventListener('resize', closeMenu);

    /* ───── tabs ───── */
    function showTab(name){
        document.querySelectorAll('.og-tab').forEach(function(b){ b.classList.toggle('active', b.dataset.tab === name); });
        document.querySelectorAll('.og-pane').forEach(function(p){ p.classList.toggle('active', p.id === 'pane-' + name); });
    }

    /* ───── panel ───── */
    function openPanel(){ $id('orderPanel').classList.add('open'); $id('ogBackdrop').classList.add('show'); }
    function closePanel(){
        $id('orderPanel').classList.remove('open');
        $id('ogBackdrop').classList.remove('show');
        document.querySelectorAll('#ordersTable tbody tr').forEach(function(r){ r.classList.remove('active-row'); });
    }

    function renderPanel(id){
        var o = ORDERS[id];
        if(!o) return false;
        currentId = id;

        $id('panelOrderNo').textContent = '#' + o.order_id;
        $id('panelStatusBadge').innerHTML = statusBadge(o.status);
        $id('panelStatus').value = o.status;

        document.querySelectorAll('#ordersTable tbody tr').forEach(function(r){ r.classList.remove('active-row'); });
        var row = $id('order-row-' + id);
        if(row) row.classList.add('active-row');

        var initial = (o.name && o.name !== 'N/A' ? o.name : 'U').charAt(0).toUpperCase();
        var items = '';
        (o.items || []).forEach(function(it){
            var img = it.img ? '<img src="' + esc(it.img) + '" alt="">' : '<span class="ph"><i class="bx bx-image"></i></span>';
            items += '<div class="og-item">' + img +
                '<div><div class="nm">' + esc(it.name) + '</div><div class="sub">' + (it.sku ? 'SKU: ' + esc(it.sku) : '') + '</div></div>' +
                '<div class="pr">' + money(it.total) + '<div class="sub">Qty: ' + esc(it.qty) + '</div></div></div>';
        });
        if(!items) items = '<div class="og-muted">No items found.</div>';

        var showUrl    = SHOW_TPL.replace('__ID__', o.id);
        var invoiceUrl = INVOICE_TPL.replace('__ID__', o.id);

        $id('pane-overview').innerHTML =
            '<div class="og-block"><div class="og-sec">Customer</div>' +
                '<div class="og-flex" style="gap:10px"><div class="og-avatar lg">' + esc(initial) + '</div>' +
                '<div><div class="og-fw7" style="font-size:13px">' + esc(o.name) + '</div>' +
                '<div class="og-muted">' + esc(o.email || '') + '</div>' +
                '<div class="og-muted">' + esc(o.phone || '') + '</div></div></div>' +
                '<div class="og-btns">' +
                    '<a class="og-btn-line" href="' + esc(showUrl) + '"><i class="bx bx-link-external"></i> Full page</a>' +
                    '<a class="og-btn-line" target="_blank" href="' + esc(invoiceUrl) + '"><i class="bx bx-receipt"></i> Invoice</a>' +
                '</div></div>' +

            '<div class="og-block"><div class="og-addr"><i class="bx bx-map"></i><div>' +
                '<div class="og-fw6">Shipping Address</div><div>' + esc(o.address) + '</div></div></div></div>' +

            '<div class="og-block"><div class="og-sec">Order Items</div>' + items +
                '<div style="margin-top:8px">' +
                    '<div class="og-row"><span class="l">Subtotal</span><span>' + money(o.subtotal) + '</span></div>' +
                    '<div class="og-row"><span class="l">Shipping</span><span>' + money(o.shipping) + '</span></div>' +
                    '<div class="og-row"><span class="l">Discount</span><span style="color:#cc2f25">- ' + money(o.discount) + '</span></div>' +
                    '<div class="og-row total"><span>Total</span><span class="v">' + money(o.total) + '</span></div>' +
                '</div></div>' +

            '<div class="og-block" style="margin-bottom:0"><div class="og-sec">Payment</div>' +
                '<div class="og-row"><span class="l">Method</span><span>' + esc(o.payment_method || '—') + '</span></div>' +
                '<div class="og-row"><span class="l">Status</span><span><span class="og-badge pay-' + esc(o.pay_class) + '">' + esc(o.pay_label) + '</span></span></div>' +
                '<div class="og-row"><span class="l">Transaction ID</span><span style="word-break:break-all;text-align:right;max-width:220px">' + esc(o.transaction_id || '—') + '</span></div>' +
            '</div>';

        var tl = '';
        (o.timeline || []).slice().reverse().forEach(function(u){
            tl += '<div class="og-tl-item"><div class="t">' + esc(LABELS[u.status] || u.status) + '</div>' +
                  '<div class="d">' + esc(u.at) + '</div>' +
                  (u.remark ? '<div class="r">' + esc(u.remark) + '</div>' : '') + '</div>';
        });
        tl += '<div class="og-tl-item"><div class="t">Order Placed</div><div class="d">' + esc(o.created_full) + '</div></div>';
        $id('pane-timeline').innerHTML = '<div class="og-tl">' + tl + '</div>';

        var notes = '';
        if(o.delivery_note){
            notes += '<div class="og-note"><div class="d">Customer delivery note</div>' + esc(o.delivery_note) + '</div>';
        }
        (o.timeline || []).slice().reverse().forEach(function(u){
            if(u.remark){
                notes += '<div class="og-note"><div class="d">' + esc(LABELS[u.status] || u.status) + ' · ' + esc(u.at) + '</div>' + esc(u.remark) + '</div>';
            }
        });
        if(!notes) notes = '<div class="og-muted">Abhi koi note ya remark nahi hai.</div>';
        $id('pane-notes').innerHTML = notes;
        return true;
    }

    function openOrder(id, focusStatus){
        try {
            if(!renderPanel(id)){ toast('Order data nahi mila', 'err'); return; }
            showTab('overview');
            $id('panelRemark').value = '';
            openPanel();
            if(focusStatus){ setTimeout(function(){ $id('panelStatus').focus(); }, 350); }
        } catch(err){
            console.error(err);
            toast('Panel open nahi ho paya: ' + err.message, 'err');
        }
    }

    /* ───── update status ───── */
    function adjustCounts(oldSt, newSt){
        if(oldSt === newSt) return;
        [[oldSt, -1], [newSt, 1]].forEach(function(p){
            document.querySelectorAll('.js-stat[data-stat="' + p[0] + '"]').forEach(function(el){
                el.textContent = Math.max(0, (parseInt(el.textContent, 10) || 0) + p[1]);
            });
        });
    }
    function nowText(){
        return new Date().toLocaleString('en-IN', { day:'2-digit', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit', hour12:true });
    }

    function submitStatus(){
        var id = currentId;
        if(!id) return;
        var status = $id('panelStatus').value;
        var remark = $id('panelRemark').value.trim();
        if(!remark){
            $id('panelRemark').focus();
            toast('Remark likhna zaruri hai (customer ko email jayega)', 'err');
            return;
        }

        var btn = $id('panelUpdateBtn');
        btn.disabled = true; btn.textContent = '...';

        var fd = new FormData();
        fd.append('order_status', status);
        fd.append('remark', remark);
        fd.append('_token', CSRF);

        fetch(STATUS_URL + '/' + id, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        })
        .then(function(r){ return r.json().then(function(j){ return { ok: r.ok, j: j }; }); })
        .then(function(res){
            if(!(res.ok && res.j.success)){
                var msg = res.j.message || 'Something went wrong';
                if(res.j.errors){ msg = Object.values(res.j.errors)[0][0]; }
                throw new Error(msg);
            }
            var o = ORDERS[id], old = o.status;
            o.status = status;
            o.timeline.push({ status: status, remark: remark, at: nowText() });
            var row = $id('order-row-' + id);
            if(row) row.querySelector('.status-cell').innerHTML = statusBadge(status);
            adjustCounts(old, status);
            renderPanel(id);
            $id('panelRemark').value = '';
            toast('Status update ho gaya', 'ok');
        })
        .catch(function(err){ toast(err.message || 'Status update nahi ho paya', 'err'); })
        .finally(function(){ btn.disabled = false; btn.textContent = 'Update'; });
    }

    /* ───── delete ───── */
    function deleteOrder(id){
        if(!confirm('Kya aap sach me ye order delete karna chahte ho?')) return;
        fetch(ORDERS_URL + '/' + id, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r){ return r.json(); })
        .then(function(data){
            if(data.success){
                var row = $id('order-row-' + id);
                if(row) row.remove();
                delete ORDERS[id];
                if(currentId == id){ closePanel(); }
                updateBulk();
                toast('Order delete ho gaya', 'ok');
            } else {
                toast(data.message || 'Delete failed', 'err');
            }
        })
        .catch(function(){ toast('Order delete nahi ho paya', 'err'); });
    }

    /* ───── selection + export ───── */
    function selectedIds(){
        return Array.from(document.querySelectorAll('.row-check:checked')).map(function(c){ return c.value; });
    }
    function updateBulk(){
        var n = selectedIds().length;
        $id('bulkCount').textContent = n;
        $id('bulkBar').classList.toggle('show', n > 0);
        var all = document.querySelectorAll('.row-check');
        $id('checkAll').checked = all.length > 0 && n === all.length;
    }
    function clearSelection(){
        document.querySelectorAll('.row-check').forEach(function(c){ c.checked = false; });
        $id('checkAll').checked = false;
        updateBulk();
    }
    function csvCell(v){
        v = (v === null || v === undefined) ? '' : String(v);
        return '"' + v.replace(/"/g, '""') + '"';
    }
    function exportSelected(){
        var ids = selectedIds();
        if(!ids.length) return;
        var rows = [['Order ID','Customer','Email','Phone','Items','Total','Payment','Status','Date']];
        ids.forEach(function(id){
            var o = ORDERS[id]; if(!o) return;
            rows.push([o.order_id, o.name, o.email, o.phone, (o.items || []).length, o.total, o.pay_label, o.status, o.created_full]);
        });
        var csv = '\uFEFF' + rows.map(function(r){ return r.map(csvCell).join(','); }).join('\n');
        var a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
        a.download = 'orders-' + new Date().toISOString().slice(0, 10) + '.csv';
        document.body.appendChild(a); a.click(); a.remove();
    }

    /* ───── ek hi click handler (delegation) ───── */
    document.addEventListener('click', function(e){
        var tabBtn = e.target.closest('.og-tab');
        if(tabBtn){ showTab(tabBtn.dataset.tab); return; }

        var t = e.target.closest('[data-act]');
        if(!t){ if(!e.target.closest('#ogMenu')) closeMenu(); return; }

        var act = t.dataset.act, id = t.dataset.id;
        if(act !== 'menu') closeMenu();

        if(act === 'open')           openOrder(id);
        else if(act === 'open-edit') openOrder(id, true);
        else if(act === 'menu'){ e.stopPropagation(); openMenu(t, id); }
        else if(act === 'delete')    deleteOrder(id);
        else if(act === 'close')     closePanel();
        else if(act === 'submit')    submitStatus();
        else if(act === 'more')      $id('moreFilters').classList.toggle('open');
        else if(act === 'export')    exportSelected();
        else if(act === 'clear')     clearSelection();
    });

    document.addEventListener('change', function(e){
        if(e.target.id === 'checkAll'){
            var on = e.target.checked;
            document.querySelectorAll('.row-check').forEach(function(c){ c.checked = on; });
            updateBulk();
        } else if(e.target.classList && e.target.classList.contains('row-check')){
            updateBulk();
        }
    });

    document.addEventListener('keydown', function(e){ if(e.key === 'Escape'){ closePanel(); closeMenu(); } });
})();
</script>

@endsection