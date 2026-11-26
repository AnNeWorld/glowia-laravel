@extends('admin.app')
@section('content')

@php
    use App\Helpers\NumberHelper;

    $subtotalTaxable = 0;
    $totalCgst       = 0;
    $totalSgst       = 0;
    $totalDiscount   = 0;
    $grandTotal      = 0;

    $computedItems = [];
    foreach ($order->items as $item) {
        $qty        = $item->quantity ?? $item->qty ?? 1;
        $unitPrice  = $item->price ?? 0;
        $discount   = $item->discount ?? 0;
        $gstPercent = $item->product->gst_percent ?? 3;

        $grossAmount  = ($unitPrice * $qty) - $discount;
        $taxableValue = $gstPercent > 0 ? $grossAmount / (1 + ($gstPercent / 100)) : $grossAmount;
        $gstAmount    = $grossAmount - $taxableValue;
        $cgst         = $gstAmount / 2;
        $sgst         = $gstAmount / 2;

        $subtotalTaxable += $taxableValue;
        $totalCgst       += $cgst;
        $totalSgst       += $sgst;
        $totalDiscount   += $discount;
        $grandTotal      += $grossAmount;

        $computedItems[] = compact('item', 'qty', 'unitPrice', 'discount', 'gstPercent', 'taxableValue');
    }

    $finalAmount = $order->total_amount ?? $grandTotal;

    // Amount in words -- helper ka method name project ke hisaab se adjust kar lena
    $amountWords = '';
    foreach (['numberToWords', 'toWords', 'convert', 'inWords'] as $m) {
        if (method_exists(NumberHelper::class, $m)) {
            try { $amountWords = NumberHelper::$m($finalAmount); } catch (\Throwable $e) { $amountWords = ''; }
            break;
        }
    }
@endphp

<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h6 class="mb-0 text-uppercase">Invoice &mdash; #{{ $order->invoice_number }}</h6>
        <div class="d-flex gap-2">
            <button class="btn btn-dark btn-sm" onclick="window.print()">
                <i class="bx bx-printer"></i> Print
            </button>
            <button class="btn btn-primary btn-sm" onclick="downloadInvoicePdf()">
                <i class="bx bx-download"></i> Download PDF
            </button>
            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-dark btn-sm">
                <i class="bx bx-arrow-back"></i> Back
            </a>
        </div>
    </div>

    <div class="card shadow-sm no-print-card">
        <div class="card-body p-0 d-flex justify-content-center">

            <!-- ================= A5 INVOICE SHEET (148mm x 210mm) ================= -->
            <div id="invoiceSlip">

                <!-- HEADER -->
                <table class="inv-grid head-grid">
                    <tr>
                        <td class="w-55 va-top">
                            <img src="https://glowiajewels.com/public/images/logo.png" crossorigin="anonymous" class="logo">
                            <div class="brand">GLOWIA JEWELS</div>
                            <div class="tagline">Trust &middot; Purity &middot; Elegance</div>
                        </td>
                        <td class="w-45 va-top txt-right">
                            <div class="inv-word">INVOICE</div>
                            <div class="muted-xs">Original for Recipient &middot; GST Tax Invoice</div>
                            <table class="kv kv-right">
                                <tr><td class="k">Invoice&nbsp;#</td><td class="v">{{ $order->invoice_number }}</td></tr>
                                <tr><td class="k">Date</td><td class="v">{{ $order->created_at->format('d M, Y') }}</td></tr>
                                <tr><td class="k">Mode</td><td class="v">{{ $order->payment_mode ?? 'Cash' }}</td></tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- SELLER STRIP -->
                <div class="seller">
                    <table class="inv-grid">
                        <tr>
                            <td class="w-50 va-mid">
                                <div class="seller-addr"><span class="k-inline">GSTIN:</span> <strong>09AAGCF9400N1Z8</strong></div>
                            </td>
                            <td class="w-50 va-mid txt-right">
                                <div class="seller-addr"><span class="k-inline">Mob:</span> <strong>9120670022</strong></div>
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- BILL TO / DETAILS -->
                <table class="inv-grid boxes">
                    <tr>
                        <td class="w-50 va-top pr-6">
                            <div class="sec-label">BILL TO</div>
                            <table class="kv">
                                <tr><td class="k">Name</td><td class="v">{{ $order->first_name }} {{ $order->last_name }}</td></tr>
                                <tr><td class="k">Mobile</td><td class="v">{{ $order->phone ?? 'N/A' }}</td></tr>
                                <tr><td class="k">Address</td><td class="v">{{ $order->address_line_1 ?? 'N/A' }}</td></tr>
                                <tr><td class="k">City</td><td class="v">{{ $order->city ?? 'N/A' }}</td></tr>
                                <tr><td class="k">State</td><td class="v">{{ $order->state ?? 'N/A' }}</td></tr>
                            </table>
                        </td>
                        <td class="w-50 va-top pl-6">
                            <div class="sec-label">INVOICE DETAILS</div>
                            <table class="kv">
                                <tr><td class="k">Bill Type</td><td class="v">{{ ucfirst($order->bill_type ?? 'Invoice') }}</td></tr>
                                <tr><td class="k">Place of Supply</td><td class="v">{{ $order->place_of_supply ?? 'Uttar Pradesh (09)' }}</td></tr>
                                <tr><td class="k">Reverse Charge</td><td class="v">No</td></tr>
                                <tr><td class="k">Items</td><td class="v">{{ count($computedItems) }}</td></tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- ITEMS -->
                <div class="sec-label mt-10">DESCRIPTION OF GOODS</div>
                <table class="items">
                    <thead>
                        <tr>
                            <th class="c w-4">#</th>
                            <th class="l">Item Description</th>
                            <th class="c w-8">Qty</th>
                            <th class="r w-15">Rate</th>
                            <th class="c w-9">GST</th>
                            <th class="r w-12">Disc.</th>
                            <th class="r w-16">Taxable</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($computedItems as $i => $c)
                        <tr>
                            <td class="c">{{ $i + 1 }}</td>
                            <td class="l">
                                <span class="it-name">{{ $c['item']->product->name ?? 'N/A' }}</span>
                                <span class="it-sub">
                                    {{ $c['item']->product->material ?? 'Silver' }} &middot; 925 Silver
                                    &nbsp;|&nbsp; Code: {{ $c['item']->product->product_code ?? 'N/A' }}
                                    &nbsp;|&nbsp; HSN: {{ $c['item']->product->hsn ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="c">{{ $c['qty'] }}</td>
                            <td class="r">{{ number_format($c['unitPrice'], 2) }}</td>
                            <td class="c">{{ rtrim(rtrim(number_format($c['gstPercent'], 2), '0'), '.') }}%</td>
                            <td class="r">{{ number_format($c['discount'], 2) }}</td>
                            <td class="r bold">{{ number_format($c['taxableValue'], 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="c empty">No items</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- WORDS + TOTALS -->
                <table class="inv-grid mt-10">
                    <tr>
                        <td class="w-55 va-top pr-6">
                            <div class="sec-label">AMOUNT IN WORDS</div>
                            <div class="box words">
                                {{ $amountWords ? ucwords($amountWords) : '—' }}
                            </div>

                            
                        </td>
                        <td class="w-45 va-top pl-6">
                            <table class="kv totals">
                                <tr><td class="k">Subtotal (Taxable)</td><td class="v">&#8377;{{ number_format($subtotalTaxable, 2) }}</td></tr>
                                <tr><td class="k">CGST</td><td class="v">&#8377;{{ number_format($totalCgst, 2) }}</td></tr>
                                <tr><td class="k">SGST</td><td class="v">&#8377;{{ number_format($totalSgst, 2) }}</td></tr>
                                @if($totalDiscount > 0)
                                <tr><td class="k">Discount</td><td class="v red">-&#8377;{{ number_format($totalDiscount, 2) }}</td></tr>
                                @endif
                            </table>
                            <table class="final">
                                <tr>
                                    <td class="l">Final Amount</td>
                                    <td class="r">&#8377;{{ number_format($finalAmount, 2) }}</td>
                                </tr>
                            </table>

                            <table class="box qr-box">
                                <tr>
                                    <td class="qr-cell">
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&margin=0&data={{ urlencode(route('orders.invoice', $order->id)) }}"
                                             crossorigin="anonymous" class="qr">
                                    </td>
                                    <td class="va-mid qr-text">
                                        <strong>Scan to verify</strong><br>
                                        {{ $order->invoice_number }}<br>
                                        {{ $order->created_at->format('d-m-Y h:i A') }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- TERMS -->
                <div class="terms">
                    <strong>Terms &amp; Conditions:</strong> Goods once sold cannot be returned without the original invoice.
                    This invoice is computer generated. Subject to Raebareli jurisdiction. E.&amp;O.E.
                    GST applicable as per govt. rules. Warranty &amp; exchange as per jewellery industry standards.
                    Returns &amp; exchanges: <strong>glowiajewels.com</strong>
                </div>

                <!-- SIGNATURES -->
                <table class="inv-grid signs">
                    <tr>
                        <td class="w-50 c va-bot">
                            <div class="sign-line">Customer Signature</div>
                            <div class="sign-sub">Received goods in good condition</div>
                        </td>
                        <td class="w-50 c va-bot">
                            <div class="sign-line">For GLOWIA JEWELS</div>
                            <div class="sign-sub">Authorised Signatory</div>
                        </td>
                    </tr>
                </table>

                <!-- FOOTER -->
                <div class="footer">
                    <div class="thanks">Thank you for shopping with us</div>
                    <div class="foot-line">www.glowiajewels.com &nbsp;|&nbsp; info@glowiajewels.com &nbsp;|&nbsp; 9120670022</div>
                </div>
            </div>
            <!-- ================= /A5 SHEET ================= -->

        </div>
    </div>
</div>

<style>
/* ---------- A5 SHEET ---------- */
#invoiceSlip{
    width:148mm;
    min-height:210mm;
    box-sizing:border-box;
    padding:8mm 8mm 6mm;
    margin:0 auto;
    background:#fff;
    color:#1a1a1a;
    font-family:'Segoe UI', Arial, Helvetica, sans-serif;
    font-size:8.2pt;
    line-height:1.4;
}

/* ---------- LAYOUT HELPERS (table based = PDF safe) ---------- */
#invoiceSlip .inv-grid{ width:100%; border-collapse:collapse; table-layout:fixed; }
#invoiceSlip .inv-grid > tbody > tr > td{ padding:0; }
#invoiceSlip .w-4{width:4%}  #invoiceSlip .w-8{width:8%}   #invoiceSlip .w-9{width:9%}
#invoiceSlip .w-12{width:12%} #invoiceSlip .w-15{width:15%} #invoiceSlip .w-16{width:16%}
#invoiceSlip .w-40{width:40%} #invoiceSlip .w-45{width:45%} #invoiceSlip .w-50{width:50%}
#invoiceSlip .w-55{width:55%} #invoiceSlip .w-60{width:60%}
#invoiceSlip .va-top{vertical-align:top}
#invoiceSlip .va-mid{vertical-align:middle}
#invoiceSlip .va-bot{vertical-align:bottom}
#invoiceSlip .txt-right{text-align:right}
#invoiceSlip .pr-6{padding-right:6mm !important}
#invoiceSlip .pl-6{padding-left:6mm !important}
#invoiceSlip .mt-8{margin-top:8px}
#invoiceSlip .mt-10{margin-top:10px}
#invoiceSlip .bold{font-weight:600}
#invoiceSlip .red{color:#c62828}

/* ---------- HEADER ---------- */
#invoiceSlip .logo{ height:12mm; display:block; margin-bottom:3px; }
#invoiceSlip .brand{ font-size:13pt; font-weight:800; letter-spacing:.4px; line-height:1.1; }
#invoiceSlip .tagline{ font-size:7pt; font-style:italic; color:#8a8a8a; letter-spacing:.3px; }
#invoiceSlip .inv-word{ font-size:17pt; font-weight:800; letter-spacing:2px; line-height:1; }
#invoiceSlip .muted-xs{ font-size:6.6pt; color:#9a9a9a; margin-top:2px; }

/* ---------- KEY / VALUE TABLES (alignment fix) ---------- */
#invoiceSlip .kv{ width:100%; border-collapse:collapse; margin-top:4px; }
#invoiceSlip .kv td{ padding:1.6px 0; vertical-align:top; }
#invoiceSlip .kv .k{ color:#7b7b7b; text-align:left; white-space:nowrap; padding-right:6px; width:42%; }
#invoiceSlip .kv .v{ text-align:right; font-weight:600; word-break:break-word; }
#invoiceSlip .kv-right{ margin-top:5px; }
#invoiceSlip .kv-right .k{ width:45%; }

/* ---------- SELLER ---------- */
#invoiceSlip .seller{
    margin-top:6px; padding:4px 0;
    border-top:1.4pt solid #1a1a1a; border-bottom:.6pt solid #dcdcdc;
}
#invoiceSlip .seller-addr{ font-size:7.6pt; color:#444; line-height:1.4; }
#invoiceSlip .k-inline{ color:#8a8a8a; }

/* ---------- SECTION LABEL ---------- */
#invoiceSlip .sec-label{
    font-size:6.4pt; letter-spacing:1.2px; color:#9a9a9a;
    font-weight:600; margin-bottom:3px; text-transform:uppercase;
}
#invoiceSlip .boxes{ margin-top:8px; }

/* ---------- ITEMS TABLE ---------- */
#invoiceSlip .items{ width:100%; border-collapse:collapse; table-layout:fixed; font-size:7.6pt; }
#invoiceSlip .items thead th{
    background:#1a1a1a; color:#fff; font-weight:600;
    padding:4px 4px; font-size:7pt; letter-spacing:.3px;
}
#invoiceSlip .items tbody td{
    padding:4px 4px; border-bottom:.6pt solid #ececec; vertical-align:top;
}
#invoiceSlip .items tbody tr:nth-child(even) td{ background:#fbfbfb; }
#invoiceSlip .items .l{ text-align:left; }
#invoiceSlip .items .c{ text-align:center; }
#invoiceSlip .items .r{ text-align:right; }
#invoiceSlip .it-name{ display:block; font-weight:600; font-size:7.8pt; }
#invoiceSlip .it-sub{ display:block; font-size:6.5pt; color:#8f8f8f; margin-top:1px; }
#invoiceSlip .items .empty{ padding:14px 0; color:#999; }

/* ---------- BOXES ---------- */
#invoiceSlip .box{
    border:.6pt solid #dcdcdc; border-radius:3px;
    padding:6px 7px; font-size:7.6pt;
}
#invoiceSlip .words{ background:#fafafa; font-weight:600; min-height:9mm; }
#invoiceSlip .remark{ color:#555; min-height:8mm; }

/* ---------- TOTALS ---------- */
#invoiceSlip .totals{ margin-top:0; }
#invoiceSlip .totals .k{ width:55%; }
#invoiceSlip .final{
    width:100%; border-collapse:collapse; margin-top:5px;
    background:#1a1a1a; color:#fff; border-radius:3px;
}
#invoiceSlip .final td{ padding:6px 8px; font-weight:700; font-size:9.6pt; }
#invoiceSlip .final .l{ text-align:left; }
#invoiceSlip .final .r{ text-align:right; white-space:nowrap; }

/* ---------- QR ---------- */
#invoiceSlip .qr-box{ width:100%; border-collapse:collapse; margin-top:8px; }
#invoiceSlip .qr-cell{ width:16mm; vertical-align:middle; padding:0 6px 0 0; }
#invoiceSlip .qr{ width:16mm; height:16mm; display:block; }
#invoiceSlip .qr-text{ font-size:6.8pt; line-height:1.5; color:#666; }

/* ---------- TERMS / SIGN / FOOTER ---------- */
#invoiceSlip .terms{
    margin-top:10px; padding-top:6px; border-top:.6pt solid #ececec;
    font-size:6.4pt; color:#7d7d7d; line-height:1.5; text-align:justify;
}
#invoiceSlip .signs{ margin-top:14mm; }
#invoiceSlip .signs td{ padding:0 4mm; }
#invoiceSlip .sign-line{
    border-top:.6pt solid #999; padding-top:4px;
    font-size:7.4pt; font-weight:600;
}
#invoiceSlip .sign-sub{ font-size:6.2pt; color:#a0a0a0; margin-top:1px; }
#invoiceSlip .footer{
    margin-top:8px; padding-top:6px; border-top:.6pt solid #ececec; text-align:center;
}
#invoiceSlip .thanks{ font-size:9.4pt; font-weight:700; letter-spacing:.2px; }
#invoiceSlip .foot-line{ font-size:6.6pt; color:#8a8a8a; margin-top:2px; }

/* ---------- SCREEN PREVIEW ---------- */
@media screen{
    .card-body{ background:#f3f4f6; padding:18px 0 !important; }
    #invoiceSlip{ box-shadow:0 2px 14px rgba(0,0,0,.12); }
}

/* ---------- PRINT (A5) ---------- */
@page{ size:A5 portrait; margin:0; }
@media print{
    .no-print, .page-breadcrumb, .sidebar, .topbar, .navbar, footer{ display:none !important; }
    html, body{ margin:0 !important; padding:0 !important; background:#fff !important; }
    .container-fluid{ padding:0 !important; }
    .card, .card-body{ border:none !important; box-shadow:none !important; padding:0 !important; background:#fff !important; }
    #invoiceSlip{
        width:148mm !important; min-height:auto !important;
        box-shadow:none !important; margin:0 !important;
    }
    #invoiceSlip .items thead th{
        -webkit-print-color-adjust:exact; print-color-adjust:exact;
        background:#1a1a1a !important; color:#fff !important;
    }
    #invoiceSlip .final{
        -webkit-print-color-adjust:exact; print-color-adjust:exact;
        background:#1a1a1a !important; color:#fff !important;
    }
    #invoiceSlip .items tbody tr{ page-break-inside:avoid; }
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadInvoicePdf() {
    const element = document.getElementById('invoiceSlip');
    const opt = {
        margin:     0,
        filename:   'Invoice_{{ $order->invoice_number }}.pdf',
        image:      { type: 'jpeg', quality: 0.98 },
        html2canvas:{ scale: 3, useCORS: true, allowTaint: true, backgroundColor: '#ffffff', scrollY: 0 },
        jsPDF:      { unit: 'mm', format: 'a5', orientation: 'portrait' },
        pagebreak:  { mode: ['css', 'legacy'] }
    };
    html2pdf().set(opt).from(element).save();
}
</script>
@endsection