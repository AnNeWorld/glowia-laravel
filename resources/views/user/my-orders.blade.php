@extends('layout.app')

@section('content')

{{-- Font Awesome icons (remove this line if your layout already loads it) --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* =============================================
   MY ORDERS — Glowia Jewels
   Palette: ink #1a1a1a / gold #c9a84c / ivory #faf8f5
============================================= */

/* ---------- Page heading ---------- */
.os-title{
    font-family:'Cormorant Garamond',serif;
    font-size:clamp(28px,4vw,34px);
    font-weight:700;
    color:#1a1a1a;
    line-height:1.1;
    margin:0 0 4px;
}
.os-sub{
    font-size:13.5px;
    color:#8a8576;
    margin:0 0 20px;
}
.os-topbar{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:14px;
    flex-wrap:wrap;
}

/* ---------- Flash messages ---------- */
.os-flash{
    display:flex; align-items:center; gap:10px;
    padding:12px 16px;
    border-radius:12px;
    font-size:13.5px;
    font-weight:500;
    margin-bottom:16px;
}
.os-flash.success{ background:#e8f5ec; color:#17653a; border:1px solid #c9e8d5; }
.os-flash.error{ background:#fdecea; color:#b3382c; border:1px solid #f5c2bc; }

/* ---------- Summary cards (also work as filters) ---------- */
.os-stats{
    display:grid;
    grid-template-columns:repeat(5, 1fr);
    gap:12px;
    margin-bottom:24px;
}
.os-stat{
    background:#fff;
    border:1px solid #f0ece4;
    border-radius:16px;
    padding:14px 14px 12px;
    text-align:left;
    cursor:pointer;
    font-family:inherit;
    transition:border-color .2s, box-shadow .2s, transform .2s;
}
.os-stat:hover{ border-color:#d9cdae; transform:translateY(-2px); }
.os-stat .num{
    display:block;
    font-family:'Cormorant Garamond',serif;
    font-size:32px;
    font-weight:700;
    line-height:1;
    color:#1a1a1a;
}
.os-stat .lbl{
    display:flex; align-items:center; gap:7px;
    margin-top:8px;
    font-size:12.5px;
    font-weight:500;
    color:#6b6656;
}
.os-stat .lbl i{
    width:22px; height:22px;
    border-radius:7px;
    background:#faf8f5;
    color:#a07830;
    display:flex; align-items:center; justify-content:center;
    font-size:10.5px;
}
.os-stat.active{
    background:#1a1a1a;
    border-color:#1a1a1a;
    box-shadow:0 14px 26px -16px rgba(0,0,0,.7);
}
.os-stat.active .num{ color:#fff; }
.os-stat.active .lbl{ color:#d8ccaa; }
.os-stat.active .lbl i{ background:rgba(201,168,76,.2); color:#e8c97a; }

/* ---------- Order card ---------- */
.os-card{
    background:#fff;
    border:1px solid #f0ece4;
    border-radius:20px;
    margin-bottom:18px;
    overflow:hidden;
    transition:box-shadow .25s, border-color .25s;
}
.os-card:hover{
    border-color:#e6dcc0;
    box-shadow:0 18px 36px -24px rgba(60,45,15,.35);
}

.os-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    flex-wrap:wrap;
    padding:18px 22px;
    border-bottom:1px solid #f4f0e7;
    background:linear-gradient(160deg,#fdfbf6,#fff);
}
.os-head-left{ display:flex; align-items:center; gap:13px; min-width:0; }
.os-head-ico{
    width:44px; height:44px;
    border-radius:13px;
    background:#f7f0dd;
    color:#a07830;
    display:flex; align-items:center; justify-content:center;
    font-size:17px;
    flex-shrink:0;
}
.os-order-id{
    font-weight:700;
    font-size:15.5px;
    color:#1a1a1a;
    word-break:break-all;
}
.os-order-date{
    font-size:12.5px;
    color:#8a8576;
    margin-top:2px;
}
.os-order-date i{ margin-right:5px; color:#b3a98c; }

/* Status badge */
.os-badge{
    display:inline-flex; align-items:center; gap:7px;
    padding:6px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
}
.os-badge::before{
    content:"";
    width:7px; height:7px; border-radius:50%;
    background:currentColor;
}
.os-badge.pending{ background:#fef3c7; color:#b45309; }
.os-badge.confirmed{ background:#dbeafe; color:#1e40af; }
.os-badge.processing{ background:#e0e7ff; color:#3730a3; }
.os-badge.shipped{ background:#f0e1ff; color:#6b21a5; }
.os-badge.delivered{ background:#d9f5e5; color:#17653a; }
.os-badge.cancelled{ background:#fdecea; color:#b3382c; }

/* ---------- Progress tracker ---------- */
.os-track{
    display:flex;
    padding:22px 22px 6px;
}
.os-step{
    flex:1;
    text-align:center;
    position:relative;
}
.os-step::before{
    content:"";
    position:absolute;
    top:11px; left:-50%;
    width:100%; height:2px;
    background:#eadfc4;
}
.os-step:first-child::before{ display:none; }
.os-step.done::before,
.os-step.current::before{ background:#c9a84c; }

.os-dot{
    position:relative;
    z-index:1;
    width:24px; height:24px;
    margin:0 auto 7px;
    border-radius:50%;
    background:#fff;
    border:2px solid #eadfc4;
    color:#fff;
    font-size:10px;
    display:flex; align-items:center; justify-content:center;
}
.os-step.done .os-dot{ background:#c9a84c; border-color:#c9a84c; }
.os-step.current .os-dot{
    background:#1a1a1a;
    border-color:#1a1a1a;
    box-shadow:0 0 0 4px rgba(201,168,76,.28);
}
.os-step-label{
    font-size:11.5px;
    color:#a39b86;
    font-weight:500;
}
.os-step.done .os-step-label,
.os-step.current .os-step-label{ color:#1a1a1a; }
.os-step.current .os-step-label{ font-weight:700; }

.os-cancelled-note{
    display:flex; align-items:center; gap:10px;
    margin:18px 22px 0;
    padding:11px 14px;
    border-radius:12px;
    background:#fdecea;
    color:#b3382c;
    font-size:13px;
    font-weight:500;
}

/* Return window info strip (delivered orders) */
.os-return-note{
    display:flex; align-items:center; gap:10px;
    margin:18px 22px 0;
    padding:11px 14px;
    border-radius:12px;
    background:#fdfbf6;
    border:1px dashed #e3d9bd;
    color:#6b6656;
    font-size:13px;
    font-weight:500;
}
.os-return-note i{ color:#a07830; }
.os-return-note strong{ color:#1a1a1a; }
.os-return-note.expired{ background:#f6f4ef; color:#8a8576; }
.os-return-note.expired i{ color:#b3a98c; }

/* ---------- Products ---------- */
.os-items{ padding:10px 22px 6px; }
.os-item{
    display:flex;
    align-items:center;
    gap:16px;
    padding:14px 0;
    border-bottom:1px dashed #ece4d0;
}
.os-item:last-child{ border-bottom:none; }

.os-img{
    width:68px; height:68px;
    border-radius:14px;
    object-fit:cover;
    background:#faf8f5;
    border:1px solid #f0ece4;
    flex-shrink:0;
}
.os-img.placeholder{
    display:flex; align-items:center; justify-content:center;
    color:#b3a98c;
    font-size:18px;
}
.os-item-info{ flex:1; min-width:0; }
.os-item-name{
    font-weight:600;
    font-size:14.5px;
    color:#1a1a1a;
    margin-bottom:6px;
}
.os-chips{ display:flex; flex-wrap:wrap; gap:8px; }
.os-chip{
    display:inline-flex; align-items:center; gap:6px;
    font-size:12px;
    padding:3px 10px;
    border-radius:20px;
    background:#faf8f5;
    border:1px solid #f0ece4;
    color:#5b5648;
}
.os-chip i{ font-size:10.5px; color:#a07830; }
.os-item-total{
    font-weight:700;
    font-size:15px;
    color:#1a1a1a;
    white-space:nowrap;
}

/* ---------- Footer ---------- */
.os-foot{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    flex-wrap:wrap;
    padding:16px 22px;
    background:#fdfbf6;
    border-top:1px solid #f4f0e7;
}
.os-pay{ display:flex; flex-wrap:wrap; gap:8px; }
.os-pill{
    display:inline-flex; align-items:center; gap:7px;
    font-size:12.5px;
    font-weight:500;
    padding:6px 12px;
    border-radius:10px;
    background:#fff;
    border:1px solid #eadfc4;
    color:#4a463b;
}
.os-pill i{ color:#a07830; }
.os-pill.paid{ background:#e8f5ec; border-color:#c9e8d5; color:#17653a; }
.os-pill.paid i{ color:#17653a; }
.os-pill.unpaid{ background:#fff6e0; border-color:#f1dca6; color:#8a5a0b; }
.os-pill.unpaid i{ color:#8a5a0b; }

.os-foot-right{ display:flex; align-items:center; gap:14px; flex-wrap:wrap; }
.os-total{ text-align:right; line-height:1.1; }
.os-total small{ display:block; font-size:11.5px; color:#8a8576; margin-bottom:2px; }
.os-total strong{
    font-family:'Cormorant Garamond',serif;
    font-size:26px;
    font-weight:700;
    color:#1a1a1a;
}
.os-actions{ display:flex; gap:8px; flex-wrap:wrap; }
.os-btn{
    display:inline-flex; align-items:center; gap:7px;
    height:38px;
    padding:0 15px;
    border-radius:11px;
    border:1px solid #e3d9bd;
    background:#fff;
    color:#1a1a1a;
    font-size:12.5px;
    font-weight:600;
    text-decoration:none;
    transition:background .2s, border-color .2s, color .2s;
}
.os-btn:hover{ border-color:#c9a84c; color:#a07830; }
.os-btn.danger{ border-color:#f5c2bc; color:#b3382c; }
.os-btn.danger:hover{ background:#fdecea; border-color:#e8a79e; color:#b3382c; }

/* Return buttons */
.os-btn.return{ border-color:#c9a84c; color:#a07830; background:#fdfbf6; }
.os-btn.return:hover{ background:#c9a84c; color:#fff; border-color:#c9a84c; }
.os-btn.disabled{ opacity:.55; cursor:not-allowed; background:#f6f4ef; }
.os-btn.disabled:hover{ border-color:#e3d9bd; color:#1a1a1a; }

/* ---------- Empty states ---------- */
.os-empty{
    background:#fff;
    border:1px solid #f0ece4;
    border-radius:20px;
    text-align:center;
    padding:56px 24px;
}
.os-empty-ico{
    width:72px; height:72px;
    margin:0 auto 16px;
    border-radius:50%;
    background:#f7f0dd;
    color:#a07830;
    display:flex; align-items:center; justify-content:center;
    font-size:28px;
}
.os-empty h3{
    font-family:'Cormorant Garamond',serif;
    font-size:26px;
    font-weight:700;
    margin:0 0 6px;
}
.os-empty p{ color:#8a8576; font-size:14px; margin:0; }
.os-shop-btn{
    display:inline-flex; align-items:center; gap:9px;
    margin-top:20px;
    height:46px;
    padding:0 24px;
    border-radius:12px;
    background:#1a1a1a;
    color:#fff;
    font-size:12.5px;
    font-weight:600;
    letter-spacing:1.2px;
    text-transform:uppercase;
    text-decoration:none;
    transition:background .2s;
}
.os-shop-btn i{ color:#e8c97a; }
.os-shop-btn:hover{ background:#a07830; color:#fff; }
#osNoMatch{ display:none; }

/* ---------- Responsive ---------- */
@media (max-width:991px){
    .os-stats{ grid-template-columns:repeat(3, 1fr); }
}
@media (max-width:640px){
    .os-stats{ grid-template-columns:repeat(2, 1fr); gap:10px; }
    .os-stat .num{ font-size:28px; }
    .os-head{ padding:14px 16px; }
    .os-track{ padding:18px 8px 4px; }
    .os-step-label{ font-size:10px; }
    .os-items{ padding:6px 16px 4px; }
    .os-item{ flex-wrap:wrap; gap:12px; }
    .os-item-total{ margin-left:80px; }
    .os-foot{ padding:14px 16px; flex-direction:column; align-items:stretch; }
    .os-foot-right{ justify-content:space-between; }
    .os-cancelled-note,
    .os-return-note{ margin:14px 16px 0; }
}
</style>

@php
    $pendingCount   = $orders->where('order_status', 'pending')->count();
    $confirmedCount = $orders->where('order_status', 'confirmed')->count();
    $deliveredCount = $orders->where('order_status', 'delivered')->count();
    $cancelledCount = $orders->where('order_status', 'cancelled')->count();

    // Return window (days) — config/returns.php se, default 7
    $returnDays = (int) config('returns.window_days', 7);

    // Order journey shown in each card
    $trackSteps = [
        'pending'    => ['Placed',     'fa-receipt'],
        'confirmed'  => ['Confirmed',  'fa-check'],
        'processing' => ['Processing', 'fa-gear'],
        'shipped'    => ['Shipped',    'fa-truck-fast'],
        'delivered'  => ['Delivered',  'fa-box-open'],
    ];
    $trackKeys = array_keys($trackSteps);

    // Resolves a stored product image value into a working URL.
    // Handles: JSON arrays, full URLs, and different storage prefixes/locations.
    $orderImageUrl = function ($raw) {
        if (empty($raw)) return null;

        $p = $raw;
        if (is_array($p)) {
            $p = count($p) ? $p[0] : null;
        } elseif (is_string($p) && isset($p[0]) && $p[0] === '[') {
            $decoded = json_decode($p, true);
            $p = (is_array($decoded) && count($decoded)) ? $decoded[0] : null;
        }
        if (empty($p) || !is_string($p)) return null;

        if (preg_match('#^https?://#i', $p)) return $p;

        $p = ltrim($p, '/');
        foreach (['storage/app/public/', 'public/storage/', 'storage/', 'public/'] as $prefix) {
            if (strpos($p, $prefix) === 0) { $p = substr($p, strlen($prefix)); break; }
        }

        // Pick the location where the file really exists on this server
        if (file_exists(storage_path('app/public/' . $p))) return asset('storage/' . $p);
        if (file_exists(public_path('storage/' . $p)))     return asset('storage/' . $p);
        if (file_exists(public_path($p)))                  return asset('' . $p);

        // Not found anywhere: keep the original path (the page shows a placeholder if it fails)
        return asset('storage/' . $p);
    };
@endphp

<div class="account-layout">

    {{-- Sidebar (shared across all account pages) --}}
    @include('partials.account-sidebar')

    <div class="account-main">

        <div class="os-topbar">
            <div>
                <h1 class="os-title">My orders</h1>
                <p class="os-sub">Track, manage and review everything you've ordered.</p>
            </div>
            <a href="{{ route('returns.index') }}" class="os-btn return">
                <i class="fas fa-rotate-left"></i> My returns
            </a>
        </div>

        {{-- Flash messages (return page se redirect aane par error/success dikhane ke liye) --}}
        @if(session('success'))
            <div class="os-flash success"><i class="fas fa-circle-check"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="os-flash error"><i class="fas fa-circle-exclamation"></i> {{ session('error') }}</div>
        @endif

        {{-- SUMMARY CARDS (click one to filter the list) --}}
        <div class="os-stats">
            <button type="button" class="os-stat active" data-filter="all">
                <span class="num">{{ $orders->count() }}</span>
                <span class="lbl"><i class="fas fa-layer-group"></i> All orders</span>
            </button>
            <button type="button" class="os-stat" data-filter="pending">
                <span class="num">{{ $pendingCount }}</span>
                <span class="lbl"><i class="fas fa-clock"></i> Pending</span>
            </button>
            <button type="button" class="os-stat" data-filter="confirmed">
                <span class="num">{{ $confirmedCount }}</span>
                <span class="lbl"><i class="fas fa-check-circle"></i> Confirmed</span>
            </button>
            <button type="button" class="os-stat" data-filter="delivered">
                <span class="num">{{ $deliveredCount }}</span>
                <span class="lbl"><i class="fas fa-truck"></i> Delivered</span>
            </button>
            <button type="button" class="os-stat" data-filter="cancelled">
                <span class="num">{{ $cancelledCount }}</span>
                <span class="lbl"><i class="fas fa-ban"></i> Cancelled</span>
            </button>
        </div>

        {{-- ORDERS LOOP --}}
        @forelse($orders as $order)
            @php
                $status      = strtolower($order->order_status);
                $currentIdx  = array_search($status, $trackKeys);
                $currentIdx  = $currentIdx === false ? 0 : $currentIdx;
                $payStatus   = strtolower($order->payment_status ?? '');
                $isPaid      = in_array($payStatus, ['paid', 'success', 'completed']);

                // Return eligibility (sirf delivered order + window ke andar)
                $deliveredOn   = $order->delivered_at ?? $order->updated_at;
                $returnLastDay = \Carbon\Carbon::parse($deliveredOn)->addDays($returnDays);
                $inWindow      = now()->lte($returnLastDay);
                $canReturn     = $status === 'delivered' && $inWindow;
                $returnExpired = $status === 'delivered' && !$inWindow;
            @endphp

            <div class="os-card" data-status="{{ $status }}">

                {{-- Header --}}
                <div class="os-head">
                    <div class="os-head-left">
                        <div class="os-head-ico"><i class="fas fa-bag-shopping"></i></div>
                        <div>
                            <div class="os-order-id">Order #{{ $order->order_id }}</div>
                            <div class="os-order-date">
                                <i class="far fa-calendar-alt"></i>{{ $order->created_at->format('d M Y, h:i A') }}
                            </div>
                        </div>
                    </div>
                    <span class="os-badge {{ $status }}">{{ ucfirst($order->order_status) }}</span>
                </div>

                {{-- Tracker (or cancelled note) --}}
                @if($status === 'cancelled')
                    <div class="os-cancelled-note">
                        <i class="fas fa-circle-xmark"></i> This order was cancelled.
                    </div>
                @else
                    <div class="os-track">
                        @foreach($trackSteps as $key => $step)
                            @php
                                $i = array_search($key, $trackKeys);
                                $stepClass = $i < $currentIdx ? 'done' : ($i === $currentIdx ? 'current' : '');
                            @endphp
                            <div class="os-step {{ $stepClass }}">
                                <div class="os-dot">
                                    @if($i < $currentIdx)
                                        <i class="fas fa-check"></i>
                                    @elseif($i === $currentIdx)
                                        <i class="fas {{ $step[1] }}"></i>
                                    @endif
                                </div>
                                <div class="os-step-label">{{ $step[0] }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Return window info (delivered orders) --}}
                @if($canReturn)
                    <div class="os-return-note">
                        <i class="fas fa-rotate-left"></i>
                        <span>Easy returns available till <strong>{{ $returnLastDay->format('d M Y') }}</strong></span>
                    </div>
                @elseif($returnExpired)
                    <div class="os-return-note expired">
                        <i class="fas fa-clock"></i>
                        <span>Return window ended on {{ $returnLastDay->format('d M Y') }}</span>
                    </div>
                @endif

                {{-- Products --}}
                <div class="os-items">
                    @foreach($order->items as $item)
                        <div class="os-item">
                            @php $imgUrl = $orderImageUrl($item->product_image); @endphp
                            @if($imgUrl)
                                <img src="{{ $imgUrl }}" class="os-img" alt="{{ $item->product_name }}" loading="lazy"
                                     onerror="this.outerHTML='<div class=\'os-img placeholder\'><i class=\'fas fa-image\'></i></div>';">
                            @else
                                <div class="os-img placeholder"><i class="fas fa-image"></i></div>
                            @endif

                            <div class="os-item-info">
                                <div class="os-item-name">{{ $item->product_name }}</div>
                                <div class="os-chips">
                                    <span class="os-chip"><i class="fas fa-tag"></i> ₹{{ number_format($item->price, 2) }}</span>
                                    <span class="os-chip"><i class="fas fa-cubes"></i> Qty {{ $item->qty }}</span>
                                </div>
                            </div>

                            <div class="os-item-total">₹{{ number_format($item->total_price, 2) }}</div>
                        </div>
                    @endforeach
                </div>

                {{-- Footer --}}
                <div class="os-foot">
                    <div class="os-pay">
                        <span class="os-pill"><i class="fas fa-credit-card"></i> {{ ucfirst($order->payment_method) }}</span>
                        <span class="os-pill {{ $isPaid ? 'paid' : 'unpaid' }}">
                            <i class="fas {{ $isPaid ? 'fa-circle-check' : 'fa-hourglass-half' }}"></i> {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>

                    <div class="os-foot-right">
                        <div class="os-total">
                            <small>Order total</small>
                            <strong>₹{{ number_format($order->items->sum('total_price'), 2) }}</strong>
                        </div>

                        <div class="os-actions">
                            @if($order->order_status == 'pending')
                                <a href="{{ route('order.cancel', $order->id) }}" class="os-btn danger"
                                   onclick="return confirm('Cancel this order?')">
                                    <i class="fas fa-times-circle"></i> Cancel
                                </a>
                            @endif

                            {{-- RETURN: sirf delivered order + window ke andar --}}
                            @if($canReturn)
                                <a href="{{ route('returns.create', $order->id) }}" class="os-btn return">
                                    <i class="fas fa-rotate-left"></i> Return
                                </a>
                            @elseif($returnExpired)
                                <span class="os-btn disabled" title="Return window khatam ho chuki hai">
                                    <i class="fas fa-clock"></i> Return closed
                                </span>
                            @endif

                            <a href="{{ route('order.delete', $order->id) }}" class="os-btn"
                               onclick="return confirm('Permanently delete this order?')">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div class="os-empty">
                <div class="os-empty-ico"><i class="fas fa-box-open"></i></div>
                <h3>No orders yet</h3>
                <p>Start shopping to see your orders here.</p>
                <a href="{{ route('home') }}" class="os-shop-btn">
                    <i class="fas fa-bag-shopping"></i> Continue shopping
                </a>
            </div>
        @endforelse

        {{-- Shown when a filter has no matching orders --}}
        <div class="os-empty" id="osNoMatch">
            <div class="os-empty-ico"><i class="fas fa-filter"></i></div>
            <h3>No orders in this status</h3>
            <p>Choose another summary card above to see your other orders.</p>
        </div>

    </div>
</div>

<script>
    (function () {
        var stats = document.querySelectorAll('.os-stat');
        var cards = document.querySelectorAll('.os-card');
        var noMatch = document.getElementById('osNoMatch');
        if (!stats.length) return;

        stats.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var filter = btn.getAttribute('data-filter');

                stats.forEach(function (s) { s.classList.remove('active'); });
                btn.classList.add('active');

                var visible = 0;
                cards.forEach(function (card) {
                    var show = filter === 'all' || card.getAttribute('data-status') === filter;
                    card.style.display = show ? '' : 'none';
                    if (show) visible++;
                });

                // only show the "no match" message when there are orders but none match
                noMatch.style.display = (cards.length && !visible) ? 'block' : 'none';
            });
        });
    })();
</script>

@endsection