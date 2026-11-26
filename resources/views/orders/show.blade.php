@extends('admin.app')
@section('content')

@php
    $status = $order->order_status ?? 'pending';
    $statusLabels = ['pending'=>'Pending','confirmed'=>'Confirmed','processing'=>'Processing','shipped'=>'Shipped','delivered'=>'Delivered','completed'=>'Completed','cancelled'=>'Cancelled'];
    $statusOptions = ['pending','confirmed','processing','shipped','delivered','cancelled'];

    $payStatus = $order->payment_status ?? 'pending';
    $isCod = strtoupper((string) $order->payment_method) === 'COD';
    if ($payStatus === 'paid')        { $payLabel = 'Paid';    $payClass = 'paid'; }
    elseif ($payStatus === 'failed')  { $payLabel = 'Failed';  $payClass = 'failed'; }
    elseif ($isCod)                   { $payLabel = 'COD';     $payClass = 'cod'; }
    else                              { $payLabel = 'Pending'; $payClass = 'pending'; }

    $money = function ($n) {
        $n = (float) $n;
        return '₹' . (fmod($n, 1) == 0 ? number_format($n, 0) : number_format($n, 2));
    };

    $imgUrl = function ($p) {
        if (!$p) return null;
        $imgs = $p->images;
        if (is_string($imgs)) { $imgs = json_decode($imgs, true); }
        if (is_array($imgs) && count($imgs)) {
            return asset('storage/' . ltrim($imgs[0], '/'));
        }
        return null;
    };

    $fullName = trim(($order->first_name ?? '') . ' ' . ($order->last_name ?? ''));
    $shipAddr = implode(', ', array_filter([$order->address_line_1, $order->address_line_2, $order->city, $order->state]));
    if (!empty($order->pincode)) { $shipAddr .= ($shipAddr ? ' - ' : '') . $order->pincode; }
    $shipAddr = $shipAddr ?: 'N/A';

    $placed = $order->created_at ? $order->created_at->format('d M Y, h:i A') : 'N/A';

    $items    = $order->items ?? collect();
    $totalQty = $items->sum(function ($i) { return (int) ($i->quantity ?? $i->qty ?? 0); });
    $subtotal = (float) ($order->subtotal ?? $order->total_amount ?? 0);
    $shipping = (float) ($order->shipping_charge ?? 0);
    $discount = (float) ($order->discount ?? 0);
    $total    = (float) ($order->total_amount ?? 0);

    // stepper
    $flow = ['pending'=>1,'confirmed'=>2,'processing'=>2,'shipped'=>3,'delivered'=>4,'completed'=>4];
    $cur  = $flow[$status] ?? 0;
    $steps = [
        [1,'Pending','Order Placed'],
        [2,'Processing','Confirm & Pack'],
        [3,'Shipped','Courier Assigned'],
        [4,'Delivered','Order Completed'],
    ];

    // next step button
    $nextMap = [
        'pending'    => ['confirmed',  'Confirm Order'],
        'confirmed'  => ['processing', 'Start Processing'],
        'processing' => ['shipped',    'Mark Shipped'],
        'shipped'    => ['delivered',  'Mark Delivered'],
    ];
    $next = $nextMap[$status] ?? null;
    $canCancel = !in_array($status, ['cancelled','delivered','completed']);

    $notes = ($order->statusUpdates ?? collect())->sortByDesc('created_at')->values();

    $phoneDigits = preg_replace('/\D/', '', (string) $order->phone);
    if (strlen($phoneDigits) === 10) { $phoneDigits = '91' . $phoneDigits; }

    $hasTrackRoute = \Illuminate\Support\Facades\Route::has('orders.update.tracking');
    $hasLiveRoute  = \Illuminate\Support\Facades\Route::has('orders.indiapost.track');
    $hasPublicTrackRoute = \Illuminate\Support\Facades\Route::has('track.order');
    $couriers = ['Delhivery','Blue Dart','DTDC','India Post','Xpressbees','Ecom Express','Shiprocket','Other'];
    $methods  = ['Standard Shipping (3-5 Days)','Express Shipping (1-2 Days)','Store Pickup'];
@endphp

<link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

<style>
.od{ --og:#b58a2f; --og-dark:#8f6a1f; --og-pale:#faf5e8; --og-line:#ece7dc; --ink:#1f2430; --soft:#6b7280;
     color:var(--ink); font-size:12px; padding:14px; box-sizing:border-box; }
.od *{ box-sizing:border-box; }
.od i.bx{ vertical-align:middle; }
.od a{ text-decoration:none; }

.od-top{ display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:10px; margin-bottom:12px; }
.od-top-l{ display:flex; align-items:center; gap:10px; }
.od-back{ width:32px; height:32px; border:1px solid #d9dce3; background:#fff; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:var(--ink); font-size:18px; }
.od-title{ font-size:19px; font-weight:700; margin:0; display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
.od-sub{ font-size:11px; color:var(--soft); }
.od-actions{ display:flex; flex-wrap:wrap; gap:7px; }

.btn-g{ background:var(--og); color:#fff; border:1px solid var(--og); border-radius:7px; padding:7px 14px; font-size:12px; font-weight:600; display:inline-flex; align-items:center; justify-content:center; gap:5px; cursor:pointer; line-height:1.2; }
.btn-g:hover{ background:var(--og-dark); color:#fff; }
.btn-g:disabled{ opacity:.6; cursor:not-allowed; }
.btn-w{ background:#fff; color:var(--ink); border:1px solid #d9dce3; border-radius:7px; padding:7px 14px; font-size:12px; font-weight:600; display:inline-flex; align-items:center; justify-content:center; gap:5px; cursor:pointer; line-height:1.2; }
.btn-w:hover{ background:#f6f2e6; color:var(--ink); }
.btn-w:disabled{ opacity:.6; cursor:not-allowed; }
.btn-r{ background:#fdeceb; color:#cc2f25; border:1px solid #f3b9b4; border-radius:7px; padding:7px 14px; font-size:12px; font-weight:600; display:inline-flex; align-items:center; gap:5px; cursor:pointer; line-height:1.2; }
.btn-r:hover{ background:#cc2f25; color:#fff; }
.btn-sm{ padding:4px 10px; font-size:11px; }
.btn-block{ width:100%; justify-content:flex-start; background:#fff; border:1px solid #e3e6ec; border-radius:7px; padding:8px 10px; font-size:12px; color:var(--ink); display:flex; align-items:center; gap:8px; cursor:pointer; margin-bottom:7px; }
.btn-block:hover{ background:#f6f2e6; color:var(--ink); }
.btn-block.mail{ background:#e8f0fe; border-color:#cddcfb; color:#2f5fd0; }
.btn-block.wa{ background:#e4f6ec; border-color:#bfe8d1; color:#188a4c; }

.card{ background:#fff; border:1px solid var(--og-line); border-radius:10px; padding:12px 14px; margin:0; }
.card h4{ margin:0 0 10px; font-size:13px; font-weight:700; display:flex; justify-content:space-between; align-items:center; gap:8px; }

.grid-a{ display:grid; grid-template-columns:minmax(0,1fr) 270px; gap:12px; margin-bottom:12px; }
.col-l{ display:flex; flex-direction:column; gap:12px; min-width:0; }
.col-r{ display:flex; flex-direction:column; gap:12px; }
.grid-3{ display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; }
.grid-b{ display:grid; grid-template-columns:minmax(0,1fr) 300px; gap:12px; margin-bottom:12px; align-items:start; }

/* stepper */
.steps{ display:grid; grid-template-columns:repeat(4,1fr); }
.step{ display:flex; align-items:center; gap:8px; position:relative; padding-right:8px; }
.step:not(:last-child):after{ content:''; position:absolute; left:calc(34px + 8px + 80px); right:6px; top:50%; height:2px; background:var(--og-line); }
.step .dot{ width:30px; height:30px; border-radius:50%; background:#f1eee6; color:var(--soft); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:12px; flex-shrink:0; z-index:1; }
.step .lb b{ display:block; font-size:12px; }
.step .lb small{ color:var(--soft); font-size:10.5px; }
.step.active .dot{ background:var(--og); color:#fff; }
.step.done .dot{ background:#188a4c; color:#fff; }
.step.done:not(:last-child):after{ background:#188a4c; }
.cancel-note{ background:#fdeceb; color:#cc2f25; border-radius:8px; padding:8px 12px; font-weight:600; margin-top:10px; }

.row2{ display:flex; justify-content:space-between; gap:10px; padding:4px 0; }
.row2 .l{ color:var(--soft); flex-shrink:0; }
.row2 .v{ text-align:right; font-weight:600; word-break:break-word; }
.mute{ color:var(--soft); font-size:11px; }
.fw6{ font-weight:600; } .fw7{ font-weight:700; }
.flex{ display:flex; align-items:center; gap:10px; }
.avatar{ width:44px; height:44px; border-radius:50%; background:#f3e7c9; color:var(--og-dark); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:18px; flex-shrink:0; }
.addr{ display:flex; gap:8px; margin-top:10px; line-height:1.45; }
.addr i{ color:var(--og); font-size:17px; }

.badge{ display:inline-block; padding:3px 9px; border-radius:5px; font-size:11px; font-weight:600; white-space:nowrap; }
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

/* notes timeline */
.tl{ position:relative; padding-left:18px; max-height:190px; overflow-y:auto; }
.tl:before{ content:''; position:absolute; left:4px; top:5px; bottom:5px; width:2px; background:var(--og-line); }
.tl-i{ position:relative; margin-bottom:11px; }
.tl-i:before{ content:''; position:absolute; left:-18px; top:3px; width:9px; height:9px; border-radius:50%; background:var(--og); }
.tl-i .d{ font-size:11px; color:var(--soft); }
.tl-i .t{ font-size:12px; }

/* inputs */
.in{ width:100%; height:34px; font-size:12px; border:1px solid #e3e6ec; border-radius:7px; padding:0 10px; background:#fff; color:var(--ink); outline:none; }
.in:focus{ border-color:var(--og); }
textarea.in{ height:auto; padding:7px 10px; resize:none; display:block; }
.lbl{ display:block; font-size:11px; color:var(--soft); margin-bottom:4px; }

/* table */
.tbl-wrap{ overflow-x:auto; }
.tbl{ width:100%; border-collapse:collapse; min-width:520px; }
.tbl th{ font-size:11px; font-weight:600; color:#4b5260; background:#fafaf8; border-bottom:1px solid var(--og-line); padding:8px 10px; text-align:left; white-space:nowrap; }
.tbl td{ padding:8px 10px; border-bottom:1px solid #f1eee6; vertical-align:middle; }
.tbl .r{ text-align:right; }
.pimg{ width:44px; height:44px; border-radius:7px; border:1px solid var(--og-line); object-fit:cover; background:#f6f3ea; display:flex; align-items:center; justify-content:center; color:#c2b999; font-size:18px; }
.sum-row{ display:flex; justify-content:space-between; padding:5px 0; }
.sum-row .l{ color:var(--soft); }
.sum-total{ border-top:1px dashed var(--og-line); margin-top:6px; padding-top:10px; display:flex; justify-content:space-between; align-items:center; font-weight:700; }
.sum-total .v{ color:var(--og-dark); font-size:19px; }

.ship-grid{ display:grid; grid-template-columns:repeat(3,minmax(0,1fr)) auto; gap:10px; align-items:end; }
.live-row{ margin-top:12px; padding-top:10px; border-top:1px dashed var(--og-line); display:flex; flex-wrap:wrap; align-items:center; gap:10px; }
.live-row .info{ flex:1; min-width:220px; }
.dl-bar{ display:flex; flex-wrap:wrap; align-items:center; gap:8px; }
.dl-bar b{ font-size:13px; margin-right:6px; }

.toast{ position:fixed; top:16px; right:16px; z-index:9900; background:#1f2430; color:#fff; padding:10px 15px; border-radius:9px; font-size:12px; opacity:0; visibility:hidden; transform:translateY(-10px); transition:.25s; box-shadow:0 8px 24px rgba(0,0,0,.25); max-width:300px; }
.toast.show{ opacity:1; visibility:visible; transform:translateY(0); }
.toast.ok{ background:#188a4c; } .toast.err{ background:#cc2f25; }

@media (max-width:1100px){
    .grid-a{ grid-template-columns:1fr; }
    .col-r{ display:grid; grid-template-columns:1fr 1fr; }
}
@media (max-width:900px){
    .grid-3{ grid-template-columns:1fr; }
    .grid-b{ grid-template-columns:1fr; }
    .ship-grid{ grid-template-columns:1fr 1fr; }
    .ship-grid .btn-g{ grid-column:1 / -1; }
}
@media (max-width:640px){
    .od{ padding:10px; }
    .col-r{ grid-template-columns:1fr; }
    .steps{ grid-template-columns:1fr 1fr; row-gap:12px; }
    .step:after{ display:none !important; }
    .od-actions{ width:100%; }
    .od-actions > *{ flex:1; }
    .ship-grid{ grid-template-columns:1fr; }
}
@media print{
    .od-actions, .col-r, .dl-bar-card, .ship-card, .od-back{ display:none !important; }
    .grid-a, .grid-b{ grid-template-columns:1fr; }
}
</style>

<div class="od">

    {{-- ───── TOP BAR ───── --}}
    <div class="od-top">
        <div class="od-top-l">
            <a href="{{ route('orders.index') }}" class="od-back" title="Back"><i class="bx bx-arrow-back"></i></a>
            <div>
                <h1 class="od-title">Order #{{ $order->order_id }} <span class="badge st-{{ $status }}">{{ $statusLabels[$status] ?? ucfirst($status) }}</span></h1>
                <div class="od-sub">Placed on {{ $placed }}</div>
            </div>
        </div>
        <div class="od-actions">
            <button type="button" class="btn-w" data-act="print"><i class="bx bx-printer"></i> Print</button>
            <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" class="btn-w"><i class="bx bx-receipt"></i> Invoice</a>
            @if($canCancel)
                <button type="button" class="btn-r" data-act="cancel"><i class="bx bx-x-circle"></i> Cancel Order</button>
            @endif
            @if($next)
                <button type="button" class="btn-g" data-act="next" data-status="{{ $next[0] }}" data-label="{{ $next[1] }}"><i class="bx bx-check-circle"></i> {{ $next[1] }}</button>
            @endif
        </div>
    </div>

    <div class="grid-a">
        {{-- ───── LEFT COLUMN ───── --}}
        <div class="col-l">

            {{-- stepper --}}
            <div class="card">
                <div class="steps">
                    @foreach($steps as [$n, $label, $sub])
                        @php
                            $cls = '';
                            if ($status !== 'cancelled') {
                                if ($cur === 4 || $n < $cur) $cls = 'done';
                                elseif ($n === $cur) $cls = 'active';
                            }
                        @endphp
                        <div class="step {{ $cls }}">
                            <div class="dot">@if($cls === 'done')<i class="bx bx-check"></i>@else{{ $n }}@endif</div>
                            <div class="lb"><b>{{ $label }}</b><small>{{ $sub }}</small></div>
                        </div>
                    @endforeach
                </div>
                @if($status === 'cancelled')
                    <div class="cancel-note"><i class="bx bx-x-circle"></i> Ye order cancel ho chuka hai.</div>
                @endif
            </div>

            {{-- customer / order info / notes --}}
            <div class="grid-3">
                <div class="card">
                    <h4>Customer Information</h4>
                    <div class="flex">
                        <div class="avatar">{{ strtoupper(substr($fullName !== '' ? $fullName : 'U', 0, 1)) }}</div>
                        <div>
                            <div class="fw7" style="font-size:13px">{{ $fullName ?: 'N/A' }}</div>
                            <div class="mute">{{ $order->email ?? 'N/A' }}</div>
                            <div class="mute">{{ $order->phone ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="addr">
                        <i class="bx bx-map"></i>
                        <div>
                            <div class="fw6">Shipping Address</div>
                            <div class="mute" style="font-size:12px">{{ $fullName }}<br>{{ $shipAddr }}</div>
                        </div>
                    </div>
                    <div class="addr">
                        <i class="bx bx-file"></i>
                        <div>
                            <div class="fw6">Billing Address</div>
                            <div class="mute" style="font-size:12px">{{ $order->billing_address ?? 'Same as shipping address' }}</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h4>Order Information</h4>
                    <div class="row2"><span class="l">Order ID</span><span class="v">#{{ $order->order_id }}</span></div>
                    <div class="row2"><span class="l">Order Date</span><span class="v">{{ $placed }}</span></div>
                    <div class="row2"><span class="l">Payment Method</span><span class="v">{{ $order->payment_method ?: '—' }}</span></div>
                    <div class="row2"><span class="l">Payment Status</span><span class="v"><span class="badge pay-{{ $payClass }}">{{ $payLabel }}</span></span></div>
                    <div class="row2"><span class="l">Transaction ID</span><span class="v" style="font-size:11px">{{ $order->transaction_id ?: '—' }}</span></div>
                    <div class="row2"><span class="l">Order Status</span><span class="v"><span class="badge st-{{ $status }}">{{ $statusLabels[$status] ?? ucfirst($status) }}</span></span></div>
                    <div class="row2"><span class="l">Total Amount</span><span class="v">{{ $money($total) }}</span></div>
                    <div class="row2"><span class="l">Items</span><span class="v">{{ $items->count() }} {{ $items->count() == 1 ? 'item' : 'items' }}</span></div>
                    @if($order->invoice_number)
                        <div class="row2"><span class="l">Invoice No.</span><span class="v" style="font-size:11px">{{ $order->invoice_number }}</span></div>
                    @endif
                    @if($order->tracking_number)
                        <div class="row2"><span class="l">Tracking No.</span><span class="v" style="font-size:11px">{{ $order->tracking_number }}</span></div>
                    @endif
                </div>

                <div class="card">
                    <h4>Order Notes <button type="button" class="btn-w btn-sm" data-act="note"><i class="bx bx-plus"></i> Add Note</button></h4>
                    <div class="tl">
                        @foreach($notes as $u)
                            <div class="tl-i">
                                <div class="d">{{ $u->created_at ? $u->created_at->format('d M Y, h:i A') : '' }} · {{ $statusLabels[$u->status] ?? ucfirst($u->status) }}</div>
                                <div class="t">{{ $u->remark ?: 'Status updated.' }}</div>
                            </div>
                        @endforeach
                        @if($order->delivery_note)
                            <div class="tl-i">
                                <div class="d">Customer delivery note</div>
                                <div class="t">{{ $order->delivery_note }}</div>
                            </div>
                        @endif
                        <div class="tl-i">
                            <div class="d">{{ $placed }}</div>
                            <div class="t">Order customer ne place kiya.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ───── RIGHT COLUMN ───── --}}
        <div class="col-r">
            <div class="card">
                <h4>Customer Actions</h4>
                @if($order->email)
                    <a class="btn-block mail" href="mailto:{{ $order->email }}"><i class="bx bx-envelope"></i> Send Email</a>
                @endif
                @if($phoneDigits)
                    <a class="btn-block wa" target="_blank" href="https://wa.me/{{ $phoneDigits }}"><i class="bx bxl-whatsapp"></i> Send WhatsApp</a>
                @endif
                <a class="btn-block" href="{{ route('orders.index', ['search' => $order->email ?: $order->phone]) }}"><i class="bx bx-user"></i> View Customer</a>
                <button type="button" class="btn-block" data-act="note" style="margin-bottom:0"><i class="bx bx-note"></i> Add Note</button>
            </div>

            <div class="card" id="statusCard">
                <h4>Update Order Status</h4>
                <select id="stSelect" class="in" style="margin-bottom:7px">
                    @foreach($statusOptions as $s)
                        <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <textarea id="stRemark" class="in" rows="2" placeholder="Remark likho (customer ko email jayega)"></textarea>
                <div class="mute" style="margin:5px 0 8px">Cancel karne par stock wapas inventory me judega.</div>
                <button type="button" class="btn-g" style="width:100%" id="stBtn" data-act="submit"><i class="bx bx-check-circle"></i> Update Status</button>
            </div>
        </div>
    </div>

    {{-- ───── ITEMS + SUMMARY ───── --}}
    <div class="grid-b">
        <div class="card">
            <h4>Order Items <span class="mute">{{ $items->count() }} item(s) · Qty {{ $totalQty }}</span></h4>
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead>
                        <tr><th>#</th><th>Product</th><th>SKU</th><th class="r">Price</th><th class="r">Quantity</th><th class="r">Total</th></tr>
                    </thead>
                    <tbody>
                    @forelse($items as $it)
                        @php
                            $p   = $it->product;
                            $qty = (int) ($it->quantity ?? $it->qty ?? 1);
                            $img = $imgUrl($p);
                            $nm  = $it->product_name ?: ($p->name ?? 'Product');
                            $ln  = (float) ($it->total_price ?? ($it->price * $qty));
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="flex">
                                    @if($img)
                                        <img src="{{ $img }}" class="pimg" alt="">
                                    @else
                                        <span class="pimg"><i class="bx bx-image"></i></span>
                                    @endif
                                    <div>
                                        <div class="fw6">
                                            @if($p && \Illuminate\Support\Facades\Route::has('products.show'))
                                                <a href="{{ route('products.show', $p->id) }}" style="color:inherit">{{ $nm }}</a>
                                            @else {{ $nm }} @endif
                                        </div>
                                        <div class="mute">SKU: {{ $p->sku ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $p->sku ?? '—' }}</td>
                            <td class="r">{{ $money($it->price) }}</td>
                            <td class="r">{{ $qty }}</td>
                            <td class="r fw7">{{ $money($ln) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="mute" style="text-align:center;padding:20px">No items found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h4>Order Summary</h4>
            <div class="sum-row"><span class="l">Subtotal</span><span class="fw6">{{ $money($subtotal) }}</span></div>
            <div class="sum-row"><span class="l">Shipping Charge</span><span class="fw6">{{ $money($shipping) }}</span></div>
            <div class="sum-row"><span class="l">Discount</span><span class="fw6" style="color:#188a4c">- {{ $money($discount) }}</span></div>
            <div class="sum-total"><span>Total Amount</span><span class="v">{{ $money($total) }}</span></div>
        </div>
    </div>

    {{-- ───── SHIPPING & TRACKING ───── --}}
    <div class="card ship-card" style="margin-bottom:12px">
        <h4><span><i class="bx bx-package"></i> Shipping &amp; Tracking</span></h4>
        <div class="ship-grid">
            <div>
                <label class="lbl">Shipping Method</label>
                <select id="shMethod" class="in">
                    @foreach($methods as $m)
                        <option value="{{ $m }}" {{ ($order->shipping_method ?? $methods[0]) === $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="lbl">Tracking Number</label>
                <input type="text" id="shTrack" class="in" value="{{ $order->tracking_number ?? '' }}" placeholder="e.g. EE123456789IN" style="text-transform:uppercase">
            </div>
            <div>
                <label class="lbl">Courier Partner</label>
                <select id="shCourier" class="in">
                    <option value="">Select Courier Partner</option>
                    @foreach($couriers as $c)
                        <option value="{{ $c }}" {{ ($order->courier_partner ?? '') === $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" class="btn-g" style="height:34px" id="shBtn" data-act="tracking"><i class="bx bx-refresh"></i> Update Tracking</button>
        </div>

        {{-- Live status (India Post) --}}
        <div class="live-row">
            <div class="info">
                <div class="mute">Last tracking status</div>
                <div class="fw7" id="liveStatus">{{ $order->tracking_status ?: 'Abhi tak fetch nahi hua' }}</div>
                <div class="mute" id="liveTime">
                    @if($order->tracking_last_updated)
                        Updated: {{ \Carbon\Carbon::parse($order->tracking_last_updated)->format('d M Y, h:i A') }}
                    @endif
                </div>
            </div>
            <button type="button" class="btn-w" id="liveBtn" data-act="livetrack"><i class="bx bx-map-pin"></i> Live Track (India Post)</button>
            @if($hasPublicTrackRoute)
                <a class="btn-w" target="_blank" href="{{ route('track.order') }}"><i class="bx bx-link-external"></i> Customer Track Page</a>
            @endif
        </div>
        <div class="mute" style="margin-top:6px">Pehle tracking number save karo (Update Tracking), phir Live Track dabao.</div>
    </div>

    {{-- ───── DOWNLOAD & PRINT ───── --}}
    <div class="card dl-bar-card">
        <div class="dl-bar">
            <b>Download &amp; Print</b>
            <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" class="btn-w"><i class="bx bx-printer"></i> Print Invoice</a>
            <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" class="btn-w"><i class="bx bx-download"></i> Download Invoice</a>
            <a href="{{ route('orders.packing', $order->id) }}?print=1" target="_blank" class="btn-w"><i class="bx bx-box"></i> Download Packing Slip</a>
            <a href="{{ route('orders.label', $order->id) }}?print=1" target="_blank" class="btn-w"><i class="bx bx-purchase-tag"></i> Download Label</a>
        </div>
    </div>
</div>

<div class="toast" id="odToast"></div>

<script>
(function(){
    var CSRF       = @json(csrf_token());
    var STATUS_URL = @json(route('orders.update.status', $order->id));
    var TRACK_URL  = @json($hasTrackRoute ? route('orders.update.tracking', $order->id) : null);
    var LIVE_URL   = @json($hasLiveRoute ? route('orders.indiapost.track', $order->id) : null);
    var CURRENT    = @json($status);

    function $id(x){ return document.getElementById(x); }
    function toast(msg, type){
        var t = $id('odToast');
        t.className = 'toast ' + (type || '');
        t.textContent = msg;
        void t.offsetWidth;
        t.classList.add('show');
        clearTimeout(t._h);
        t._h = setTimeout(function(){ t.classList.remove('show'); }, 3200);
    }
    document.body.appendChild($id('odToast'));

    function post(url, data){
        var fd = new FormData();
        Object.keys(data).forEach(function(k){ fd.append(k, data[k]); });
        fd.append('_token', CSRF);
        return fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        }).then(function(r){
            return r.json().then(function(j){ return { ok: r.ok, j: j }; });
        }).then(function(res){
            if(!(res.ok && res.j.success)){
                var msg = res.j.message || 'Something went wrong';
                if(res.j.errors){ msg = Object.values(res.j.errors)[0][0]; }
                throw new Error(msg);
            }
            return res.j;
        });
    }

    function changeStatus(status, remark, btn, label){
        if(btn){ btn.disabled = true; btn.textContent = '...'; }
        post(STATUS_URL, { order_status: status, remark: remark })
            .then(function(){ toast('Status update ho gaya', 'ok'); setTimeout(function(){ location.reload(); }, 700); })
            .catch(function(err){
                toast(err.message || 'Status update nahi ho paya', 'err');
                if(btn){ btn.disabled = false; btn.innerHTML = label; }
            });
    }

    document.addEventListener('click', function(e){
        var t = e.target.closest('[data-act]');
        if(!t) return;
        var act = t.dataset.act;

        if(act === 'print'){ window.print(); }

        else if(act === 'next'){
            var r = prompt('Remark likho (customer ko email jayega):', t.dataset.label);
            if(r === null) return;
            if(!r.trim()){ toast('Remark likhna zaruri hai', 'err'); return; }
            changeStatus(t.dataset.status, r.trim(), t, t.innerHTML);
        }

        else if(act === 'cancel'){
            if(!confirm('Ye order cancel karna hai? Stock wapas inventory me judega.')) return;
            var rc = prompt('Cancel karne ka reason likho:', 'Order cancelled by admin');
            if(rc === null) return;
            if(!rc.trim()){ toast('Remark likhna zaruri hai', 'err'); return; }
            changeStatus('cancelled', rc.trim(), t, t.innerHTML);
        }

        else if(act === 'submit'){
            var remark = $id('stRemark').value.trim();
            if(!remark){ $id('stRemark').focus(); toast('Remark likhna zaruri hai (customer ko email jayega)', 'err'); return; }
            changeStatus($id('stSelect').value, remark, t, t.innerHTML);
        }

        else if(act === 'note'){
            $id('statusCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
            $id('stSelect').value = CURRENT;
            setTimeout(function(){ $id('stRemark').focus(); }, 350);
            toast('Note likho. Isi status par save hoga.', '');
        }

        else if(act === 'tracking'){
            if(!TRACK_URL){ toast('Tracking route abhi nahi bana', 'err'); return; }
            var old = t.innerHTML;
            t.disabled = true; t.textContent = '...';
            post(TRACK_URL, {
                shipping_method: $id('shMethod').value,
                tracking_number: $id('shTrack').value.trim().toUpperCase(),
                courier_partner: $id('shCourier').value
            })
            .then(function(){ toast('Tracking update ho gayi', 'ok'); })
            .catch(function(err){ toast(err.message || 'Tracking update nahi hui', 'err'); })
            .finally(function(){ t.disabled = false; t.innerHTML = old; });
        }

        else if(act === 'livetrack'){
            if(!LIVE_URL){ toast('Live track route nahi mila (routes/web.php check karo)', 'err'); return; }
            var oldL = t.innerHTML;
            t.disabled = true; t.textContent = 'Checking...';
            fetch(LIVE_URL, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(r){ return r.json().then(function(j){ return { ok: r.ok, j: j }; }); })
            .then(function(res){
                if(!(res.ok && res.j.success)){
                    throw new Error(res.j.message || 'Live tracking nahi mili');
                }
                var s = (res.j.tracking && res.j.tracking.currentStatus) ? res.j.tracking.currentStatus : 'Status mil gaya';
                $id('liveStatus').textContent = s;
                $id('liveTime').textContent = 'Updated: just now';
                toast('Live status: ' + s, 'ok');
            })
            .catch(function(err){ toast(err.message || 'Live tracking nahi mili', 'err'); })
            .finally(function(){ t.disabled = false; t.innerHTML = oldL; });
        }

        else if(act === 'soon'){ toast('Ye feature abhi nahi bana', ''); }
    });
})();
</script>

@endsection