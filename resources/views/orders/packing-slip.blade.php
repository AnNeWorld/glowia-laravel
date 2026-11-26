@php
    $store = [
        'name'    => config('app.name', 'GlowiaJewels'),
        'address' => 'Apna shop ka address yahan likho',
        'city'    => 'Lucknow, Uttar Pradesh - 226001',
        'phone'   => '+91 00000 00000',
        'email'   => 'support@glowiajewels.com',
    ];

    $fullName = trim(($order->first_name ?? '') . ' ' . ($order->last_name ?? ''));
    $addr = implode(', ', array_filter([$order->address_line_1, $order->address_line_2, $order->city, $order->state]));
    if (!empty($order->pincode)) { $addr .= ($addr ? ' - ' : '') . $order->pincode; }

    $items    = $order->items ?? collect();
    $totalQty = $items->sum(function ($i) { return (int) ($i->quantity ?? $i->qty ?? 0); });
    $isCod    = strtoupper((string) $order->payment_method) === 'COD' && $order->payment_status !== 'paid';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Packing Slip #{{ $order->order_id }}</title>
<style>
*{ box-sizing:border-box; }
body{ margin:0; background:#eceff3; font-family:Arial, Helvetica, sans-serif; color:#1f2430; font-size:12px; }
.bar{ max-width:800px; margin:14px auto 0; display:flex; justify-content:flex-end; gap:8px; padding:0 10px; }
.bar button, .bar a{ background:#b58a2f; color:#fff; border:0; border-radius:7px; padding:8px 16px; font-size:13px; font-weight:600; cursor:pointer; text-decoration:none; }
.bar a{ background:#fff; color:#1f2430; border:1px solid #d9dce3; }
.sheet{ max-width:800px; margin:12px auto 24px; background:#fff; padding:28px; border:1px solid #dcdfe5; }
.head{ display:flex; justify-content:space-between; gap:16px; border-bottom:2px solid #1f2430; padding-bottom:12px; }
.head h1{ margin:0 0 4px; font-size:22px; }
.head .r{ text-align:right; }
.tag{ display:inline-block; background:#1f2430; color:#fff; padding:4px 12px; border-radius:4px; font-weight:700; letter-spacing:1px; font-size:13px; }
.muted{ color:#6b7280; }
.cols{ display:flex; gap:20px; margin:16px 0; }
.cols > div{ flex:1; border:1px solid #e3e6ec; border-radius:6px; padding:10px 12px; line-height:1.5; }
.cols h3{ margin:0 0 6px; font-size:11px; letter-spacing:.8px; text-transform:uppercase; color:#6b7280; }
table{ width:100%; border-collapse:collapse; margin-top:6px; }
th{ background:#f3f4f6; text-align:left; padding:8px 10px; font-size:11px; border:1px solid #e3e6ec; }
td{ padding:9px 10px; border:1px solid #e3e6ec; vertical-align:middle; }
.c{ text-align:center; } .r{ text-align:right; }
.box{ width:16px; height:16px; border:1.5px solid #1f2430; display:inline-block; border-radius:3px; }
.total{ display:flex; justify-content:flex-end; margin-top:10px; font-weight:700; font-size:13px; }
.cod{ margin-top:14px; border:2px dashed #cc2f25; color:#cc2f25; padding:10px; text-align:center; font-weight:700; font-size:14px; border-radius:6px; }
.note{ margin-top:14px; background:#faf8f2; border:1px solid #ece7dc; border-radius:6px; padding:10px 12px; }
.foot{ margin-top:22px; text-align:center; color:#6b7280; border-top:1px solid #e3e6ec; padding-top:10px; }
.sign{ display:flex; justify-content:space-between; margin-top:30px; }
.sign div{ width:200px; border-top:1px solid #1f2430; padding-top:5px; text-align:center; color:#6b7280; }
@media print{
    body{ background:#fff; }
    .bar{ display:none; }
    .sheet{ margin:0; border:0; max-width:none; padding:0; }
    @page{ size:A4; margin:12mm; }
}
@media (max-width:600px){ .cols{ flex-direction:column; } .sheet{ padding:14px; } }
</style>
</head>
<body>

<div class="bar">
    <a href="javascript:history.length>1?history.back():window.close()">Back</a>
    <button onclick="window.print()">Print / Save PDF</button>
</div>

<div class="sheet">
    <div class="head">
        <div>
            <h1>{{ $store['name'] }}</h1>
            <div class="muted">{{ $store['address'] }}<br>{{ $store['city'] }}<br>{{ $store['phone'] }} · {{ $store['email'] }}</div>
        </div>
        <div class="r">
            <span class="tag">PACKING SLIP</span>
            <div style="margin-top:8px"><b>Order #{{ $order->order_id }}</b></div>
            <div class="muted">{{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : '' }}</div>
        </div>
    </div>

    <div class="cols">
        <div>
            <h3>Ship To</h3>
            <b>{{ $fullName ?: 'N/A' }}</b><br>
            {{ $addr ?: 'N/A' }}<br>
            Phone: {{ $order->phone ?? 'N/A' }}
        </div>
        <div>
            <h3>Order Details</h3>
            Payment: <b>{{ $order->payment_method ?: '—' }}</b> ({{ ucfirst($order->payment_status ?? 'pending') }})<br>
            Status: <b>{{ ucfirst($order->order_status ?? '') }}</b><br>
            @if($order->tracking_number)
                Tracking: <b>{{ $order->tracking_number }}</b>@if($order->courier_partner) ({{ $order->courier_partner }})@endif
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr><th style="width:36px">#</th><th>Product</th><th>SKU</th><th class="c" style="width:60px">Qty</th><th class="c" style="width:60px">Packed</th></tr>
        </thead>
        <tbody>
        @foreach($items as $it)
            @php
                $p   = $it->product;
                $qty = (int) ($it->quantity ?? $it->qty ?? 1);
                $nm  = $it->product_name ?: ($p->name ?? 'Product');
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><b>{{ $nm }}</b></td>
                <td>{{ $p->sku ?? '—' }}</td>
                <td class="c"><b>{{ $qty }}</b></td>
                <td class="c"><span class="box"></span></td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="total">Total Items: {{ $items->count() }} &nbsp;|&nbsp; Total Qty: {{ $totalQty }}</div>

    @if($isCod)
        <div class="cod">COD: Delivery par ₹{{ number_format((float) $order->total_amount, 2) }} collect karna hai</div>
    @endif

    @if($order->delivery_note)
        <div class="note"><b>Customer note:</b> {{ $order->delivery_note }}</div>
    @endif

    <div class="sign">
        <div>Packed by</div>
        <div>Checked by</div>
    </div>

    <div class="foot">Thank you for shopping with {{ $store['name'] }}</div>
</div>

@if(request('print'))
<script>window.addEventListener('load', function(){ setTimeout(function(){ window.print(); }, 400); });</script>
@endif
</body>
</html>