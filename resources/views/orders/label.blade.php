@php
    $store = [
        'name'    => config('app.name', 'GlowiaJewels'),
        'address' => 'Apna shop ka address yahan likho',
        'city'    => 'Lucknow, Uttar Pradesh - 226001',
        'phone'   => '+91 00000 00000',
    ];

    $fullName = trim(($order->first_name ?? '') . ' ' . ($order->last_name ?? ''));
    $line1 = implode(', ', array_filter([$order->address_line_1, $order->address_line_2]));
    $line2 = implode(', ', array_filter([$order->city, $order->state]));

    $items    = $order->items ?? collect();
    $totalQty = $items->sum(function ($i) { return (int) ($i->quantity ?? $i->qty ?? 0); });
    $isCod    = strtoupper((string) $order->payment_method) === 'COD' && $order->payment_status !== 'paid';
    $barcode  = $order->tracking_number ?: $order->order_id;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Label #{{ $order->order_id }}</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.11.6/JsBarcode.all.min.js"></script>
<style>
*{ box-sizing:border-box; }
body{ margin:0; background:#eceff3; font-family:Arial, Helvetica, sans-serif; color:#000; }
.bar{ width:100mm; margin:14px auto 0; display:flex; justify-content:flex-end; gap:8px; }
.bar button, .bar a{ background:#b58a2f; color:#fff; border:0; border-radius:7px; padding:8px 16px; font-size:13px; font-weight:600; cursor:pointer; text-decoration:none; }
.bar a{ background:#fff; color:#1f2430; border:1px solid #d9dce3; }
.label{ width:100mm; height:150mm; margin:12px auto 24px; background:#fff; border:2px solid #000; display:flex; flex-direction:column; }
.sec{ padding:3mm 4mm; border-bottom:2px solid #000; }
.sec:last-child{ border-bottom:0; }
.top{ display:flex; justify-content:space-between; align-items:center; }
.brand{ font-size:15px; font-weight:800; }
.pay{ border:2px solid #000; padding:2px 8px; font-weight:800; font-size:14px; }
.pay.cod{ background:#000; color:#fff; }
.small{ font-size:9.5px; line-height:1.35; }
.cap{ font-size:9px; font-weight:700; letter-spacing:.8px; text-transform:uppercase; margin-bottom:2px; }
.to{ flex:1; }
.to .nm{ font-size:17px; font-weight:800; margin-bottom:2px; }
.to .ad{ font-size:13px; line-height:1.4; }
.to .pin{ font-size:22px; font-weight:800; letter-spacing:2px; margin-top:4px; }
.to .ph{ font-size:13px; margin-top:3px; font-weight:700; }
.meta{ display:flex; justify-content:space-between; gap:6px; font-size:11px; }
.meta b{ font-size:12px; }
.bc{ text-align:center; padding:2mm 4mm; }
.bc svg{ max-width:100%; height:46px; }
.cod-amt{ text-align:center; font-size:15px; font-weight:800; padding:2mm; border-bottom:2px solid #000; }
@media print{
    body{ background:#fff; }
    .bar{ display:none; }
    .label{ margin:0; }
    @page{ size:100mm 150mm; margin:0; }
}
</style>
</head>
<body>

<div class="bar">
    <a href="javascript:history.length>1?history.back():window.close()">Back</a>
    <button onclick="window.print()">Print / Save PDF</button>
</div>

<div class="label">
    <div class="sec top">
        <div class="brand">{{ $store['name'] }}</div>
        <div class="pay {{ $isCod ? 'cod' : '' }}">{{ $isCod ? 'COD' : 'PREPAID' }}</div>
    </div>

    @if($isCod)
        <div class="cod-amt">Collect: ₹{{ number_format((float) $order->total_amount, 2) }}</div>
    @endif

    <div class="sec to">
        <div class="cap">Ship To</div>
        <div class="nm">{{ $fullName ?: 'N/A' }}</div>
        <div class="ad">{{ $line1 }}<br>{{ $line2 }}</div>
        <div class="pin">{{ $order->pincode }}</div>
        <div class="ph">Ph: {{ $order->phone ?? 'N/A' }}</div>
    </div>

    <div class="sec meta">
        <div>Order<br><b>#{{ $order->order_id }}</b></div>
        <div>Items<br><b>{{ $items->count() }} ({{ $totalQty }} qty)</b></div>
        <div>Date<br><b>{{ $order->created_at ? $order->created_at->format('d/m/Y') : '' }}</b></div>
        @if($order->courier_partner)
            <div>Courier<br><b>{{ $order->courier_partner }}</b></div>
        @endif
    </div>

    <div class="sec bc">
        <svg id="barcode"></svg>
        <div class="small" style="margin-top:2px">{{ $barcode }}</div>
    </div>

    <div class="sec small">
        <div class="cap">Return / From</div>
        <b>{{ $store['name'] }}</b>, {{ $store['address'] }}, {{ $store['city'] }} · {{ $store['phone'] }}
    </div>
</div>

<script>
(function(){
    function draw(){
        try {
            JsBarcode('#barcode', @json((string) $barcode), { format:'CODE128', displayValue:false, height:46, margin:0, width:1.6 });
        } catch(e){ console.error(e); }
    }
    window.addEventListener('load', function(){
        draw();
        @if(request('print'))
        setTimeout(function(){ window.print(); }, 500);
        @endif
    });
})();
</script>
</body>
</html>