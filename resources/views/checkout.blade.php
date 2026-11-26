@extends('layout.app')

@section('content')

@php
$cart = \App\Models\Cart::with('items')
        ->where('session_id', session()->getId())
        ->first();

$items = $cart ? $cart->items : collect();
$totalAmount = (float) $items->sum('total_price');
$itemCount = (int) $items->sum('qty');

$isLoggedIn = session()->has('customer_id');

// Controller se aata hai (Admin > Payment Settings me Razorpay enabled hai ya nahi)
$onlineEnabled   = $onlineEnabled ?? true;
$razorpayEnabled = $razorpayEnabled ?? $onlineEnabled;
$smartEnabled    = $smartEnabled ?? false;
$sgOrder         = $sgOrder ?? null;
$sgError         = $sgError ?? null;

// Gift box price (controller me CheckoutController::GIFT_BOX_PRICE se aata hai)
$giftPrice       = $giftPrice ?? 50;

$freeShipMin = 999;

$cartProducts = $items->count()
    ? \App\Models\Product::whereIn('id', $items->pluck('product_id'))->get()->keyBy('id')
    : collect();

// ── STOCK PROBLEMS (item_id => message) ──
$stockProblems = [];
foreach ($items as $it) {
    $pp   = $cartProducts->get($it->product_id);
    $left = $pp ? (int) $pp->stock_qty : 0;

    if ($left <= 0) {
        $stockProblems[$it->id] = 'Out of stock';
    } elseif ($it->qty > $left) {
        $stockProblems[$it->id] = 'Only ' . $left . ' left';
    }
}
$hasStockIssue = count($stockProblems) > 0;
@endphp

<style>
.ck{
    --ck-gold:#b58a2f;
    --ck-gold-dark:#8f6a1f;
    --ck-gold-pale:#faf5e8;
    --ck-line:#eee5d0;
    --ck-ink:#1f1b14;
    --ck-soft:#6f6757;
    --ck-bg:#fbf8f2;
    background:var(--ck-bg);
    padding:26px 0 70px;
    font-family:'Rubik',sans-serif;
    color:var(--ck-ink);
}

/* ---------- Stepper ---------- */
.ck-step{ display:flex; flex-direction:column; gap:6px; flex-shrink:0; }
.ck-step-row{ display:flex; align-items:center; }
.ck-dot{
    width:32px; height:32px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-size:13px; font-weight:600;
    background:#fff; border:1.5px solid #ddd3bb; color:#9a9078;
    flex-shrink:0;
}
.ck-dot.on{ background:var(--ck-gold); border-color:var(--ck-gold); color:#fff; }
.ck-line{ flex:1; height:2px; background:#e5dcc6; margin:0 10px; min-width:40px; align-self:center; margin-top:15px; }
.ck-line.on{ background:var(--ck-gold); }
.ck-step-label{ font-size:13px; color:var(--ck-soft); }
.ck-step.on .ck-step-label{ color:var(--ck-ink); font-weight:500; }
.ck-stepper-wrap{ display:grid; grid-template-columns:auto 1fr auto 1fr auto; align-items:start; gap:0; max-width:700px; margin-bottom:26px; }
.ck-stepper-wrap .ck-step{ align-items:flex-start; }
.ck-stepper-wrap .ck-step:nth-child(3){ align-items:center; }
.ck-stepper-wrap .ck-step:nth-child(5){ align-items:flex-end; }
.ck-stepper-wrap .ck-line{ margin:15px 12px 0; }

/* ---------- Cards ---------- */
.ck-card{
    background:#fff;
    border:1px solid var(--ck-line);
    border-radius:18px;
    box-shadow:0 6px 24px -14px rgba(60,45,15,.18);
    margin-bottom:20px;
    overflow:hidden;
}
.ck-card-head{ display:flex; align-items:center; gap:14px; padding:22px 26px 6px; }
.ck-num{
    width:44px; height:44px; border-radius:50%;
    background:var(--ck-gold); color:#fff;
    display:flex; align-items:center; justify-content:center;
    font-size:18px; font-weight:600; flex-shrink:0;
}
.ck-card-head h2{ font-size:20px; font-weight:600; margin:0; }
.ck-card-head p{ font-size:13px; color:var(--ck-soft); margin:2px 0 0; }
.ck-card-body{ padding:18px 26px 26px; }

.ck label.ck-label{ font-size:13.5px; font-weight:500; margin-bottom:6px; display:block; color:var(--ck-ink); }
.ck label.ck-label span{ color:#d23c3c; }
.ck .form-control{
    height:48px; border-radius:10px; border:1px solid #e3dac4;
    box-shadow:none !important; font-size:14px; padding:0 16px; background:#fff;
}
.ck .form-control:focus{ border-color:var(--ck-gold); box-shadow:0 0 0 3px rgba(181,138,47,.15) !important; }
.ck textarea.form-control{ height:92px; padding:12px 16px; resize:vertical; }
.ck .form-check-input:checked{ background-color:var(--ck-gold); border-color:var(--ck-gold); }

/* saved addresses */
.addr-card{ position:relative; display:block; margin-bottom:10px; cursor:pointer; }
.addr-card input{ position:absolute; opacity:0; inset:0; margin:0; cursor:pointer; }
.addr-body{ border:1.5px solid var(--ck-line); border-radius:12px; padding:12px 16px; background:#fff; transition:.2s; }
.addr-card input:checked + .addr-body{ border-color:var(--ck-gold); background:var(--ck-gold-pale); }
.addr-top{ display:flex; align-items:center; gap:8px; margin-bottom:3px; }
.addr-tag{ font-size:11px; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--ck-gold-dark); }
.addr-default{ font-size:10px; background:var(--ck-ink); color:#f1e3b8; padding:2px 8px; border-radius:20px; }
.addr-name{ font-size:14px; font-weight:500; }
.addr-line{ font-size:12.5px; color:var(--ck-soft); }
.addr-new{ display:flex; align-items:center; gap:10px; color:var(--ck-soft); font-size:14px; }
.addr-new i{ color:var(--ck-gold-dark); }

/* payment rows */
.pay-list{ border:1px solid var(--ck-line); border-radius:12px; overflow:hidden; }
.pay-row{ position:relative; display:block; margin:0; cursor:pointer; border-bottom:1px solid var(--ck-line); }
.pay-row:last-child{ border-bottom:none; }
.pay-row input{ position:absolute; opacity:0; inset:0; margin:0; cursor:pointer; }
.pay-body{ display:flex; align-items:center; gap:14px; padding:16px 18px; transition:.2s; background:#fff; }
.pay-radio{ width:22px; height:22px; border-radius:50%; border:2px solid #cfc5ab; flex-shrink:0; position:relative; }
.pay-row input:checked + .pay-body{ background:var(--ck-gold-pale); box-shadow:inset 0 0 0 1.5px var(--ck-gold); }
.pay-row input:checked + .pay-body .pay-radio{ border-color:var(--ck-gold); }
.pay-row input:checked + .pay-body .pay-radio::after{ content:''; position:absolute; inset:3px; border-radius:50%; background:var(--ck-gold); }
.pay-text{ flex:1; min-width:0; }
.pay-title{ font-size:14.5px; font-weight:600; }
.pay-desc{ font-size:12.5px; color:var(--ck-soft); }
.pay-badges{ display:flex; gap:6px; flex-wrap:wrap; justify-content:flex-end; }
.pay-badge{ border:1px solid var(--ck-line); background:#fff; border-radius:6px; padding:4px 9px; font-size:11px; font-weight:700; letter-spacing:.4px; color:#444; }
.pay-badge.visa{ color:#1a1f71; font-style:italic; }
.pay-badge.upi{ color:#ef6c00; font-style:italic; }
.pay-badge.rupay{ color:#2e7d32; }

/* online band hone par note */
.pay-off-note{ font-size:12.5px; color:var(--ck-soft); background:var(--ck-gold-pale); border:1px dashed #e3d6b0; border-radius:10px; padding:10px 14px; margin-bottom:12px; }

/* ---------- Gift Box ---------- */
.gift-opt{ position:relative; display:block; margin:0; cursor:pointer; }
.gift-opt input{ position:absolute; opacity:0; inset:0; margin:0; cursor:pointer; }
.gift-body{ display:flex; align-items:center; gap:14px; padding:16px 18px; border:1.5px solid var(--ck-line); border-radius:12px; background:#fff; transition:.2s; }
.gift-opt input:checked + .gift-body{ border-color:var(--ck-gold); background:var(--ck-gold-pale); }
.gift-box-ic{ font-size:26px; color:var(--ck-gold-dark); }
.gift-check{ width:22px; height:22px; border-radius:6px; border:2px solid #cfc5ab; flex-shrink:0; position:relative; background:#fff; }
.gift-opt input:checked + .gift-body .gift-check{ border-color:var(--ck-gold); background:var(--ck-gold); }
.gift-opt input:checked + .gift-body .gift-check::after{ content:'\2713'; position:absolute; inset:0; color:#fff; font-size:14px; line-height:18px; text-align:center; }
.gift-title{ font-size:14.5px; font-weight:600; }
.gift-desc{ font-size:12.5px; color:var(--ck-soft); }
.gift-price{ margin-left:auto; font-weight:700; color:var(--ck-gold-dark); white-space:nowrap; }

/* ---------- OTP ---------- */
.otp-box{ background:var(--ck-gold-pale); border:1px solid var(--ck-line); border-radius:14px; padding:26px; position:relative; overflow:hidden; }
.otp-title{ font-size:22px; font-weight:600; margin-bottom:4px; }
.otp-sub{ font-size:13.5px; color:var(--ck-soft); margin-bottom:18px; }
.btn-gold{ height:48px; border:none; border-radius:10px; background:var(--ck-gold); color:#fff; font-weight:600; transition:.2s; }
.btn-gold:hover:not(:disabled){ background:var(--ck-gold-dark); color:#fff; }
.btn-gold:disabled{ opacity:.65; }
.btn-outline-dark-soft{ height:48px; border-radius:10px; border:1.5px solid var(--ck-ink); background:transparent; color:var(--ck-ink); font-weight:600; transition:.2s; }
.btn-outline-dark-soft:hover:not(:disabled){ background:var(--ck-ink); color:#fff; }
.sparkle-wrap{ position:absolute; inset:0; pointer-events:none; }
.sparkle{ position:absolute; width:6px; height:6px; background:var(--ck-gold);
    clip-path:polygon(50% 0%,61% 39%,100% 50%,61% 61%,50% 100%,39% 61%,0% 50%,39% 39%);
    opacity:0; animation:sparklePop 900ms ease-out forwards; }
@keyframes sparklePop{ 0%{opacity:0;transform:scale(0) translateY(0);} 35%{opacity:1;transform:scale(1) translateY(-6px);} 100%{opacity:0;transform:scale(.4) translateY(-26px);} }
.ck .alert{ border-radius:12px; font-size:13.5px; }

/* ---------- Google Login ---------- */
.btn-google{
    display:flex; align-items:center; justify-content:center; gap:12px;
    width:100%; height:52px;
    background:#fff; color:#3c4043;
    border:1.5px solid #dadce0; border-radius:12px;
    font-size:15px; font-weight:500; text-decoration:none;
    box-shadow:0 1px 2px rgba(60,64,67,.08);
    transition:.2s;
}
.btn-google svg{ flex-shrink:0; }
.btn-google:hover{
    background:#f8f9fa; color:#3c4043;
    border-color:#c6c9cc;
    box-shadow:0 4px 12px -4px rgba(60,64,67,.25);
    transform:translateY(-1px);
}
.btn-google:active{ transform:translateY(0); }

.or-divider{
    display:flex; align-items:center; gap:12px;
    margin:20px 0 18px;
    font-size:12px; color:var(--ck-soft);
    text-transform:uppercase; letter-spacing:.08em;
}
.or-divider::before, .or-divider::after{
    content:''; flex:1; height:1px; background:#e5dcc6;
}

/* ---------- Summary ---------- */
.sum{ position:sticky; top:84px; margin-bottom:0; }
.sum-head{ display:flex; align-items:center; justify-content:space-between; padding:20px 22px; border-bottom:1px solid var(--ck-line); }
.sum-head h3{ font-size:19px; font-weight:600; margin:0; color:var(--ck-gold-dark); display:flex; align-items:center; gap:10px; }
.sum-head small{ font-size:12.5px; color:var(--ck-soft); }
.sum-body{ padding:18px 22px 22px; }

.sum-item{ display:flex; gap:14px; padding-bottom:16px; margin-bottom:16px; border-bottom:1px solid #f3ecd9; }
.sum-item:last-of-type{ border-bottom:none; margin-bottom:6px; }
.sum-img{ width:92px; height:100px; border-radius:10px; overflow:hidden; background:#f6f1e4; flex-shrink:0; }
.sum-img img{ width:100%; height:100%; object-fit:cover; display:block; }
.sum-info{ flex:1; min-width:0; display:flex; flex-direction:column; }
.sum-name{ font-size:14px; font-weight:600; line-height:1.3; }
.sum-meta{ font-size:12px; color:var(--ck-soft); margin-top:2px; }
.sum-row-bottom{ display:flex; align-items:center; justify-content:space-between; margin-top:auto; gap:8px; }
.sum-price{ font-size:16px; font-weight:700; }
.qty-pill{ display:inline-flex; align-items:center; border:1px solid #e3dac4; border-radius:40px; overflow:hidden; }
.qty-pill button{ width:30px; height:32px; border:none; background:none; font-size:16px; cursor:pointer; }
.qty-pill button:hover{ background:var(--ck-gold-pale); }
.qty-pill span{ min-width:24px; text-align:center; font-size:13px; font-weight:600; }
.sum-trash{ color:#444; font-size:17px; text-decoration:none; padding:4px; }
.sum-trash:hover{ color:#d23c3c; }
.sum-item.busy{ opacity:.55; pointer-events:none; }

/* ---------- Toast (qty limit / error) ---------- */
.ck-toast{
    position:fixed; bottom:24px; left:50%; transform:translateX(-50%) translateY(20px);
    background:#1f1b14; color:#fff; padding:12px 22px; border-radius:30px;
    opacity:0; pointer-events:none; transition:all .3s; z-index:9998; font-size:14px; max-width:90%;
    text-align:center;
}
.ck-toast.show{ opacity:1; transform:translateX(-50%) translateY(0); }

/* ---------- Stock issues ---------- */
.ck-stock-alert{ background:#fff3f3; border:1px solid #f3c4c4; color:#a12626; border-radius:12px; padding:14px 18px; margin-bottom:20px; font-size:13.5px; }
.ck-stock-alert b{ display:block; margin-bottom:4px; }
.ck-stock-alert a{ color:#a12626; font-weight:600; text-decoration:underline; }
.sum-item.has-stock-issue .sum-img img{ filter:grayscale(1); opacity:.6; }
.stock-badge{ display:inline-block; width:fit-content; background:#fdeaea; color:#c62828; font-size:11px; font-weight:600; padding:2px 10px; border-radius:20px; margin-top:4px; }

.coupon{ border:1px solid var(--ck-line); background:var(--ck-gold-pale); border-radius:12px; padding:12px; margin:8px 0 16px; }
.coupon-t{ font-size:13.5px; display:flex; align-items:center; gap:8px; margin-bottom:10px; }
.coupon-t i{ color:var(--ck-gold-dark); }
.coupon-row{ display:flex; gap:8px; }
.coupon-row input{ flex:1; min-width:0; height:42px; border:1px solid #e3dac4; border-radius:8px; padding:0 12px; font-size:13.5px; outline:none; text-transform:uppercase; background:#fff; }
.coupon-row input:focus{ border-color:var(--ck-gold); }
.coupon-row button{ height:42px; padding:0 22px; border:none; border-radius:8px; background:var(--ck-gold); color:#fff; font-weight:600; font-size:14px; }
.coupon-row button:hover{ background:var(--ck-gold-dark); }
#couponMsg{ font-size:12px; margin-top:8px; display:none; }
#couponMsg.ok{ display:block; color:#2e7d32; }
#couponMsg.err{ display:block; color:#c62828; }

.t-row{ display:flex; justify-content:space-between; align-items:center; font-size:14px; padding:8px 0; }
.t-row b{ font-weight:600; }
.t-note{ font-size:12.5px; color:#2e7d32; margin:-2px 0 4px; }
.t-total{ display:flex; justify-content:space-between; align-items:center; background:var(--ck-gold-pale); border-radius:12px; padding:14px 16px; margin-top:10px; }
.t-total span{ font-size:17px; font-weight:600; }
.t-total b{ font-size:26px; font-weight:700; color:var(--ck-gold-dark); display:block; text-align:right; line-height:1.1; }
.t-total small{ display:block; text-align:right; font-size:11.5px; color:var(--ck-soft); }

.btn-place{
    width:100%; margin-top:16px; height:54px; border:none; border-radius:40px;
    background:var(--ck-gold); color:#fff; font-size:16px; font-weight:600;
    display:flex; align-items:center; justify-content:center; gap:10px;
    box-shadow:0 10px 22px -10px rgba(143,106,31,.7); transition:.25s;
}
.btn-place:hover:not(:disabled){ background:var(--ck-gold-dark); transform:translateY(-1px); }
.btn-place:disabled{ opacity:.6; cursor:not-allowed; box-shadow:none; }
.secure-note{ text-align:center; font-size:12.5px; color:var(--ck-soft); margin-top:12px; }
.secure-note i{ margin-right:4px; }
.login-hint{ text-align:center; font-size:12.5px; color:#c26a00; margin-top:10px; }

.ck-trust{ display:grid; grid-template-columns:repeat(4,1fr); gap:8px; margin-top:16px; }
.ck-trust div{ background:var(--ck-gold-pale); border-radius:10px; padding:12px 6px; text-align:center; }
.ck-trust i{ font-size:22px; color:var(--ck-gold-dark); display:block; margin-bottom:4px; }
.ck-trust b{ display:block; font-size:10.5px; font-weight:600; line-height:1.2; }
.ck-trust small{ display:block; font-size:9.5px; color:var(--ck-soft); line-height:1.2; margin-top:2px; }

.ck-empty{ text-align:center; padding:60px 20px; }
.ck-empty i{ font-size:52px; color:var(--ck-gold); }
.ck-empty h3{ margin:14px 0 6px; font-weight:600; }
.ck-empty a{ display:inline-block; margin-top:14px; background:var(--ck-ink); color:#fff; text-decoration:none; padding:12px 28px; border-radius:40px; font-size:13px; font-weight:600; }

@media (max-width:991px){
    .sum{ position:static; margin-top:4px; }
}
@media (max-width:575px){
    .ck-card-head{ padding:18px 16px 4px; }
    .ck-card-body{ padding:14px 16px 20px; }
    .ck-step-label{ font-size:11.5px; }
    .pay-badges{ display:none; }
    .ck-trust{ grid-template-columns:repeat(2,1fr); }
    .otp-box{ padding:20px 16px; }
    .gift-body{ padding:14px; gap:10px; }
}

/* ---------- Success overlay ---------- */
.order-success-overlay{ position:fixed; inset:0; background:rgba(23,20,15,.55); backdrop-filter:blur(6px); display:none; align-items:center; justify-content:center; z-index:9999; padding:20px; }
.order-success-overlay.show{ display:flex; }
.success-card{ background:#fff; border-radius:24px; padding:44px 38px; text-align:center; max-width:380px; width:100%; box-shadow:0 30px 70px -20px rgba(0,0,0,.4); animation:cardPop .5s cubic-bezier(.34,1.56,.64,1) both; }
@keyframes cardPop{ from{ transform:scale(.85); opacity:0; } to{ transform:scale(1); opacity:1; } }
.success-tick-wrap{ width:86px; height:86px; margin:0 auto 18px; }
.success-tick{ width:100%; height:100%; }
.tick-circle{ stroke:#5c7a5a; stroke-width:2.5; stroke-dasharray:151; stroke-dashoffset:151; animation:draw .6s ease forwards; }
.tick-check{ stroke:#5c7a5a; stroke-width:4; stroke-linecap:round; stroke-linejoin:round; stroke-dasharray:36; stroke-dashoffset:36; animation:draw .4s ease .5s forwards; }
@keyframes draw{ to{ stroke-dashoffset:0; } }
.success-card h2{ font-size:26px; font-weight:600; margin:6px 0 10px; }
.success-card p{ font-size:14px; color:var(--ck-soft); line-height:1.6; margin-bottom:20px; }
.success-loader{ width:100%; height:3px; background:var(--ck-line); border-radius:3px; overflow:hidden; }
.success-loader::after{ content:""; display:block; height:100%; width:0; background:var(--ck-gold); animation:fillbar 8s linear forwards; }
.success-details{ background:var(--ck-gold-pale); border:1px solid var(--ck-line); border-radius:14px; padding:6px 16px; margin:0 0 18px; text-align:left; }
.success-details div{ display:flex; justify-content:space-between; align-items:center; gap:12px; padding:10px 0; border-bottom:1px dashed #e8dcbc; font-size:14px; }
.success-details div:last-child{ border-bottom:none; }
.success-details span{ color:var(--ck-soft); }
.success-details b{ font-weight:600; text-align:right; }
.success-details b.ok{ color:#2e7d32; }
.success-details b#successOrderNo{ letter-spacing:.04em; color:var(--ck-gold-dark); }
.success-continue{ display:block; width:100%; margin-bottom:14px; padding:12px; border-radius:40px; background:var(--ck-ink); color:#fff; font-size:14px; font-weight:600; text-decoration:none; }
.success-continue:hover{ color:#fff; background:#000; }
@keyframes fillbar{ to{ width:100%; } }

/* ---------- Razorpay popup hamesha upar dikhe ---------- */
.razorpay-container{
    display:block !important;
    visibility:visible !important;
    opacity:1 !important;
    position:fixed !important;
    top:0 !important; left:0 !important;
    width:100% !important; height:100% !important;
    z-index:2147483647 !important;
}
.razorpay-container iframe{
    display:block !important;
    visibility:visible !important;
    width:100% !important; height:100% !important;
}
</style>

<div class="ck">
<div class="container">

    <!-- STEPPER -->
    <div class="ck-stepper-wrap">
        <div class="ck-step on">
            <div class="ck-step-row"><div class="ck-dot on">1</div></div>
            <span class="ck-step-label">Shopping Cart</span>
        </div>
        <div class="ck-line on"></div>
        <div class="ck-step on">
            <div class="ck-step-row"><div class="ck-dot on">2</div></div>
            <span class="ck-step-label">Checkout</span>
        </div>
        <div class="ck-line"></div>
        <div class="ck-step">
            <div class="ck-step-row"><div class="ck-dot">3</div></div>
            <span class="ck-step-label">Order Complete</span>
        </div>
    </div>

    @if($items->count() === 0)

        <div class="ck-card ck-empty">
            <i class="bi bi-bag-x"></i>
            <h3>Your bag is empty</h3>
            <p style="color:var(--ck-soft);">Add some jewellery before checking out.</p>
            <a href="{{ route('home') }}">Continue Shopping</a>
        </div>

    @else

    <div class="row g-4">

        <!-- LEFT -->
        <div class="col-lg-7">

            @if($sgError)
                <div class="alert alert-danger mb-3">{{ $sgError }}</div>
            @endif

            {{-- Controller se aaya hua error (Google login fail etc.) --}}
            @if(session('error'))
                <div class="alert alert-danger mb-3">{{ session('error') }}</div>
            @endif

            {{-- Hamesha render hota hai, JS qty badalne par show/hide karta hai --}}
            <div class="ck-stock-alert" id="stockAlert" style="{{ $hasStockIssue ? '' : 'display:none;' }}">
                <b><i class="bi bi-exclamation-triangle"></i> Kuch items ka stock available nahi hai</b>
                Order place karne ke liye unhe cart se hata do ya quantity kam karo.
                <a href="{{ url('/cart') }}">Cart kholo</a>
            </div>

            @if(!$isLoggedIn)

            <!-- LOGIN (Google + OTP) -->
            <div class="ck-card">
                <div class="ck-card-head">
                    <div class="ck-num"><i class="bi bi-shield-lock" style="font-size:20px;"></i></div>
                    <div>
                        <h2>Login to Continue</h2>
                        <p>Sign in with Google or verify your email with a one-time code</p>
                    </div>
                </div>
                <div class="ck-card-body">
                    <div class="otp-box" id="otpBox">
                        <div class="sparkle-wrap" id="sparkleWrap"></div>

                        {{-- GOOGLE LOGIN --}}
                        <a href="{{ route('google.redirect') }}" class="btn-google">
                            <svg width="22" height="22" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                                <path fill="none" d="M0 0h48v48H0z"/>
                            </svg>
                            <span>Continue with Google</span>
                        </a>

                        <div class="or-divider"><span>or continue with email</span></div>

                        {{-- EMAIL OTP LOGIN --}}
                        <h3 class="otp-title">Verify with Email OTP</h3>
                        <p class="otp-sub">We'll send a one-time code to verify your email address.</p>

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="ck-label">Email Address</label>
                                <input type="email" id="email" class="form-control" placeholder="you@example.com">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-dark-soft w-100" id="sendOtpBtn">Send OTP</button>
                            </div>
                            <div class="col-md-8">
                                <label class="ck-label">Enter OTP</label>
                                <input type="text" id="otp" class="form-control" placeholder="Enter OTP" inputmode="numeric" autocomplete="one-time-code">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="button" class="btn btn-gold w-100" id="verifyOtpBtn">Verify OTP</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @else

            <form action="{{ route('place.order') }}" method="POST" id="checkoutForm" novalidate>
                @csrf

                <!-- 1. DELIVERY -->
                <div class="ck-card">
                    <div class="ck-card-head">
                        <div class="ck-num">1</div>
                        <div>
                            <h2>Delivery Information</h2>
                            <p>Enter the shipping details to receive your order</p>
                        </div>
                    </div>
                    <div class="ck-card-body">

                        @if($addresses->count())
                        <div class="mb-3">
                            @foreach($addresses as $addr)
                            <label class="addr-card">
                                <input type="radio" name="address_choice" value="{{ $addr->id }}" class="address-radio" {{ $loop->first ? 'checked' : '' }}>
                                <div class="addr-body">
                                    <div class="addr-top">
                                        <span class="addr-tag">{{ $addr->label }}</span>
                                        @if($addr->is_default)<span class="addr-default">Default</span>@endif
                                    </div>
                                    <div class="addr-name">{{ $addr->full_name }} &middot; {{ $addr->phone }}</div>
                                    <div class="addr-line">{{ $addr->address }}, {{ $addr->city }}, {{ $addr->state }} - {{ $addr->pincode }}</div>
                                </div>
                            </label>
                            @endforeach

                            <label class="addr-card">
                                <input type="radio" name="address_choice" value="new" class="address-radio" id="newAddressRadio">
                                <div class="addr-body addr-new">
                                    <i class="bi bi-plus-lg"></i>
                                    <span>Deliver to a New Address</span>
                                </div>
                            </label>
                        </div>
                        @endif

                        <div class="row g-3" id="newAddressFields" style="{{ $addresses->count() ? 'display:none;' : '' }}">
                            <div class="col-md-6">
                                <label class="ck-label">Full Name <span>*</span></label>
                                <input type="text" name="full_name" class="form-control new-address-input" placeholder="Enter your full name" {{ $addresses->count() ? '' : 'required' }}>
                            </div>
                            <div class="col-md-6">
                                <label class="ck-label">Phone Number <span>*</span></label>
                                <input type="text" name="phone" class="form-control new-address-input" placeholder="Enter your phone number" inputmode="tel" {{ $addresses->count() ? '' : 'required' }}>
                            </div>
                            <div class="col-md-6">
                                <label class="ck-label">Pincode <span>*</span></label>
                                <input type="text" name="pincode" class="form-control new-address-input" placeholder="Enter pincode" inputmode="numeric" {{ $addresses->count() ? '' : 'required' }}>
                            </div>
                            <div class="col-md-6">
                                <label class="ck-label">State <span>*</span></label>
                                <input type="text" name="state" class="form-control new-address-input" placeholder="Enter state" {{ $addresses->count() ? '' : 'required' }}>
                            </div>
                            <div class="col-md-6">
                                <label class="ck-label">City <span>*</span></label>
                                <input type="text" name="city" class="form-control new-address-input" placeholder="Enter city" {{ $addresses->count() ? '' : 'required' }}>
                            </div>
                            <div class="col-12">
                                <label class="ck-label">Address <span>*</span></label>
                                <textarea name="address" class="form-control new-address-input" placeholder="House no., Building, Street, Area" {{ $addresses->count() ? '' : 'required' }}></textarea>
                            </div>
                            <div class="col-12 d-flex align-items-center gap-2">
                                <input type="checkbox" class="form-check-input mt-0" id="saveAddressCheck" name="save_address" value="1" checked>
                                <label class="form-check-label" for="saveAddressCheck" style="font-size:13.5px;">Save this address for future orders</label>
                            </div>
                        </div>

                        <input type="hidden" name="address_id" id="addressIdInput" value="{{ $addresses->count() ? $addresses->first()->id : '' }}">

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label class="ck-label">Email Address <span>*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. PAYMENT -->
                <div class="ck-card">
                    <div class="ck-card-head">
                        <div class="ck-num">2</div>
                        <div>
                            <h2>Payment Method</h2>
                            <p>Choose your preferred payment method</p>
                        </div>
                    </div>
                    <div class="ck-card-body">

                        @if(!$onlineEnabled)
                            <div class="pay-off-note"><i class="bi bi-info-circle"></i> Online payment abhi available nahi hai. Aap Cash on Delivery se order kar sakte ho.</div>
                        @endif

                        {{-- Server ko ONLINE/COD yahi hidden field bhejta hai, JS isse sync rakhta hai --}}
                        <input type="hidden" name="payment_method" id="paymentMethodInput" value="{{ $onlineEnabled ? 'ONLINE' : 'COD' }}">

                        <div class="pay-list">

                            @if($razorpayEnabled)
                            <label class="pay-row">
                                <input type="radio" name="pay_choice" value="razorpay" checked>
                                <div class="pay-body">
                                    <span class="pay-radio"></span>
                                    <div class="pay-text">
                                        <div class="pay-title">Online Payment</div>
                                        <div class="pay-desc">UPI, Credit / Debit Card, Net Banking &amp; Wallets</div>
                                    </div>
                                    <div class="pay-badges">
                                        <span class="pay-badge upi">UPI</span>
                                        <span class="pay-badge visa">VISA</span>
                                        <span class="pay-badge">Mastercard</span>
                                        <span class="pay-badge rupay">RuPay</span>
                                    </div>
                                </div>
                            </label>
                            @endif

                            @if($smartEnabled)
                            <label class="pay-row">
                                <input type="radio" name="pay_choice" value="smartgateway" {{ $razorpayEnabled ? '' : 'checked' }}>
                                <div class="pay-body">
                                    <span class="pay-radio"></span>
                                    <div class="pay-text">
                                        <div class="pay-title">{{ $razorpayEnabled ? 'Online Payment (HDFC Bank)' : 'Online Payment' }}</div>
                                        <div class="pay-desc">UPI, Credit / Debit Card &amp; Net Banking via HDFC SmartGateway</div>
                                    </div>
                                    <div class="pay-badges">
                                        <span class="pay-badge upi">UPI</span>
                                        <span class="pay-badge visa">VISA</span>
                                        <span class="pay-badge">Mastercard</span>
                                        <span class="pay-badge rupay">RuPay</span>
                                    </div>
                                </div>
                            </label>
                            @endif

                            <label class="pay-row">
                                <input type="radio" name="pay_choice" value="cod" {{ $onlineEnabled ? '' : 'checked' }}>
                                <div class="pay-body">
                                    <span class="pay-radio"></span>
                                    <div class="pay-text">
                                        <div class="pay-title">Cash on Delivery (COD)</div>
                                        <div class="pay-desc">Pay at the time of delivery</div>
                                    </div>
                                    <div class="pay-badges"><i class="bi bi-truck" style="font-size:22px;color:var(--ck-gold-dark);"></i></div>
                                </div>
                            </label>

                        </div>
                    </div>
                </div>

                <!-- 3. GIFT BOX -->
                <div class="ck-card">
                    <div class="ck-card-head">
                        <div class="ck-num">3</div>
                        <div>
                            <h2>Gift Packaging</h2>
                            <p>Make it special for someone you love</p>
                        </div>
                    </div>
                    <div class="ck-card-body">
                        <label class="gift-opt">
                            <input type="checkbox" name="gift_box" id="giftBoxCheck" value="1">
                            <div class="gift-body">
                                <span class="gift-check"></span>
                                <i class="bi bi-gift gift-box-ic"></i>
                                <div>
                                    <div class="gift-title">Add Gift Box</div>
                                    <div class="gift-desc">Premium gift packaging for your jewellery</div>
                                </div>
                                <span class="gift-price">+&#8377;{{ number_format($giftPrice) }}</span>
                            </div>
                        </label>
                    </div>
                </div>

            </form>

            @endif
        </div>

        <!-- RIGHT: SUMMARY -->
        <div class="col-lg-5">
            <div class="ck-card sum">

                <div class="sum-head">
                    <h3><i class="bi bi-bag-check"></i> Order Summary</h3>
                    <small><span id="sumCount">{{ $itemCount }}</span> {{ $itemCount == 1 ? 'Item' : 'Items' }} in Cart</small>
                </div>

                <div class="sum-body">

                    @foreach($items as $item)
                        @php
                            $p = $cartProducts->get($item->product_id);
                            $realStock = $p ? (int) $p->stock_qty : 0;
                            $maxQty  = max(min($realStock, 10), 0);
                            $problem = $stockProblems[$item->id] ?? null;
                            $img = $item->product_image ? asset('storage/' . $item->product_image) : 'https://via.placeholder.com/200x220?text=No+Image';
                        @endphp
                        <div class="sum-item {{ $problem ? 'has-stock-issue' : '' }}" data-id="{{ $item->id }}" data-price="{{ $item->price }}" data-qty="{{ $item->qty }}" data-total="{{ $item->total_price }}" data-max="{{ $maxQty }}" data-stock="{{ $realStock }}">
                            <a href="{{ route('product-view', $item->product_id) }}" class="sum-img"><img src="{{ $img }}" alt="{{ $item->product_name }}"></a>
                            <div class="sum-info">
                                <div class="sum-name">{{ $item->product_name }}</div>
                                @if($p && $p->purity)<div class="sum-meta">{{ $p->purity }}</div>@endif
                                @if($problem)<div class="stock-badge">{{ $problem }}</div>@endif
                                <div class="sum-row-bottom">
                                    <div class="sum-price js-line-total">&#8377;{{ number_format($item->total_price, 2) }}</div>
                                    <div class="qty-pill">
                                        <button type="button" class="js-minus" aria-label="Decrease">&minus;</button>
                                        <span class="js-qty">{{ $item->qty }}</span>
                                        <button type="button" class="js-plus" aria-label="Increase">+</button>
                                    </div>
                                    <a href="{{ route('cart.remove', $item->id) }}" class="sum-trash js-remove" aria-label="Remove"><i class="bi bi-trash3"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!--<div class="coupon">-->
                    <!--    <div class="coupon-t"><i class="bi bi-tag"></i> Have a coupon code?</div>-->
                    <!--    <div class="coupon-row">-->
                    <!--        <input type="text" id="couponCode" placeholder="Enter coupon code" autocomplete="off">-->
                    <!--        <button type="button" id="couponApply">Apply</button>-->
                    <!--    </div>-->
                    <!--    <div id="couponMsg"></div>-->
                    <!--</div>-->

                    <div class="t-row"><span>Subtotal</span><b id="subTotal">&#8377;{{ number_format($totalAmount, 2) }}</b></div>
                    <div class="t-row"><span>Shipping Charge</span><b>&#8377;0.00</b></div>
                    <div class="t-row" id="giftRow" style="display:none;"><span>Gift Box</span><b>&#8377;{{ number_format($giftPrice, 2) }}</b></div>
                    <div class="t-note">Free shipping on orders above &#8377;{{ number_format($freeShipMin) }}</div>
                    <div class="t-row"><span>Tax (GST 3%)</span><b>Included</b></div>

                    <div class="t-total">
                        <span>Total Amount</span>
                        <div>
                            <b id="grandTotal">&#8377;{{ number_format($totalAmount, 2) }}</b>
                            <small>Inclusive of all taxes</small>
                        </div>
                    </div>

                    <button type="button" class="btn-place" id="placeOrderBtn" {{ ($isLoggedIn && !$hasStockIssue) ? '' : 'disabled' }}>
                        <i class="bi bi-lock"></i> <span id="placeOrderLabel">Place Order</span> <i class="bi bi-arrow-right"></i>
                    </button>

                    @if(!$isLoggedIn)
                        <div class="login-hint">Please login above (Google or Email OTP) to place your order.</div>
                    @else
                        <div class="login-hint" id="stockHint" style="{{ $hasStockIssue ? '' : 'display:none;' }}">Out of stock items hata do, phir order place hoga.</div>
                    @endif

                    <div class="secure-note"><i class="bi bi-lock"></i> 100% Secure Payment | Your information is safe with us</div>

                    <div class="ck-trust">
                        <div><i class="bi bi-shield-check"></i><b>100% Authentic</b><small>Certified Jewellery</small></div>
                        <div><i class="bi bi-arrow-repeat"></i><b>Easy Returns</b><small>3 Days Return</small></div>
                        <div><i class="bi bi-truck"></i><b>Free Delivery</b><small>On Orders &#8377;{{ number_format($freeShipMin) }}+</small></div>
                        <div><i class="bi bi-gift"></i><b>Gift Wrapping</b><small>Make It Special</small></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @endif

</div>
</div>

<div class="ck-toast" id="ckToast"></div>

<!-- ORDER SUCCESS OVERLAY -->
<div class="order-success-overlay" id="orderSuccessOverlay">
    <div class="success-card">
        <div class="success-tick-wrap">
            <svg class="success-tick" viewBox="0 0 52 52">
                <circle class="tick-circle" cx="26" cy="26" r="24" fill="none"/>
                <path class="tick-check" fill="none" d="M14 27l8 8 16-16"/>
            </svg>
        </div>
        <h2>Order Placed!</h2>
        <p>Thank you for shopping with Glowia Jewels.<br>Your order has been placed successfully.</p>

        <div class="success-details">
            <div><span>Order Number</span><b id="successOrderNo">-</b></div>
            <div><span id="successAmountLabel">Amount Paid</span><b id="successAmount">-</b></div>
            <div><span>Status</span><b class="ok" id="successStatus">Payment Successful</b></div>
        </div>

        <a href="{{ route('my.orders') }}" id="successContinue" class="success-continue">View My Orders</a>
        <div class="success-loader"></div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
@if($razorpayEnabled)
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
@endif

<script>
$(function(){

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

    /* =====================================================
       ORDER SUMMARY: QTY  +  /  -
       - plus  : qty +1 (stock / max 10 se zyada nahi)
       - minus : qty -1, qty 1 thi to item cart se hat jayega
       (login ho ya na ho, dono me chalta hai)
    ===================================================== */

    var isLoggedIn = {{ $isLoggedIn ? 'true' : 'false' }};
    var qtyUrl     = "{{ route('checkout.cartQty') }}";
    var toastTimer = null;

    function ckToast(msg){
        var $t = $('#ckToast');
        $t.text(msg).addClass('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function(){ $t.removeClass('show'); }, 2600);
    }

    function money(n){
        return '\u20B9' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // Har item ka stock-issue badge + upar ka alert + Place Order button dobara set karo
    function refreshStockUI(){
        var anyIssue = false;

        $('.sum-item').each(function(){
            var $it   = $(this);
            var stock = parseInt($it.attr('data-stock')) || 0;
            var qty   = parseInt($it.attr('data-qty'))   || 0;
            var msg   = '';

            if(stock <= 0){ msg = 'Out of stock'; }
            else if(qty > stock){ msg = 'Only ' + stock + ' left'; }

            $it.find('.stock-badge').remove();
            $it.toggleClass('has-stock-issue', msg !== '');

            if(msg){
                anyIssue = true;
                $it.find('.sum-row-bottom').before('<div class="stock-badge">' + msg + '</div>');
            }
        });

        $('#stockAlert').toggle(anyIssue);
        $('#stockHint').toggle(anyIssue);

        if(isLoggedIn){ $('#placeOrderBtn').prop('disabled', anyIssue); }
    }

    $(document).on('click', '.js-plus, .js-minus', function(){
        var $it    = $(this).closest('.sum-item');
        var action = $(this).hasClass('js-plus') ? 'plus' : 'minus';

        if($it.hasClass('busy')) return;

        // Plus par pehle hi limit check (server bhi check karta hai)
        if(action === 'plus'){
            var qty   = parseInt($it.attr('data-qty')) || 0;
            var max   = parseInt($it.attr('data-max')) || 0;
            var stock = parseInt($it.attr('data-stock')) || 0;

            if(qty >= max){
                if(stock <= 0){ ckToast('Ye product out of stock hai'); }
                else if(stock < 10){ ckToast('Sirf ' + stock + ' piece available hai'); }
                else { ckToast('Ek baar me maximum 10 piece le sakte ho'); }
                return;
            }
        }

        $it.addClass('busy');

        $.ajax({
            url: qtyUrl,
            type: 'POST',
            dataType: 'json',
            data: { item_id: $it.attr('data-id'), action: action },
            success: function(res){
                $it.removeClass('busy');

                if(!res.status){ ckToast(res.message || 'Could not update cart'); return; }

                if(res.removed){
                    $it.remove();                 // qty 0 -> item hat gaya
                } else {
                    $it.attr('data-qty', res.qty);
                    $it.find('.js-qty').text(res.qty);
                    $it.find('.js-line-total').text(money(res.line_total));
                }

                $('#subTotal').text(money(res.subtotal));   // grand total apne aap update hota hai

                $('#sumCount').parent().html(
                    '<span id="sumCount">' + res.count + '</span> ' + (res.count == 1 ? 'Item' : 'Items') + ' in Cart'
                );

                $('.cart-count, #cartCount').text(res.count);

                // Cart khali ho gaya -> page reload (empty bag dikhega)
                if(res.count === 0 || $('.sum-item').length === 0){
                    window.location.reload();
                    return;
                }

                refreshStockUI();
            },
            error: function(xhr){
                $it.removeClass('busy');
                ckToast((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Could not update cart');
            }
        });
    });


    /* =====================================================
       OTP LOGIN (sirf tab chalta hai jab user login nahi hai)
    ===================================================== */

    function showAlert(type, message){
        $('#otpBox .alert').remove();
        $('.otp-title').after('<div class="alert alert-' + type + ' mt-3">' + message + '</div>');
    }

    function burstSparkles(){
        var $wrap = $('#sparkleWrap');
        if(!$wrap.length) return;
        for(var i = 0; i < 14; i++){
            var $s = $('<span class="sparkle"></span>').css({
                left: (Math.random() * 100) + '%',
                top: (Math.random() * 100) + '%',
                animationDelay: (Math.random() * 300) + 'ms'
            });
            $wrap.append($s);
            (function($el){ setTimeout(function(){ $el.remove(); }, 1400); })($s);
        }
    }

    $('#sendOtpBtn').on('click', function(){
        var email = $('#email').val();
        $('#otpBox .alert').remove();

        if(email == ''){ showAlert('danger', 'Please enter email address.'); return; }

        $('#sendOtpBtn').html('Sending...').prop('disabled', true);

        $.ajax({
            url: "{{ route('send.otp') }}",
            type: "POST",
            data: { _token: "{{ csrf_token() }}", email: email },
            success: function(){
                $('#sendOtpBtn').html('OTP Sent').prop('disabled', false);
                showAlert('success', 'OTP has been sent successfully to your email address.');
            },
            error: function(){
                $('#sendOtpBtn').html('Send OTP').prop('disabled', false);
                showAlert('danger', 'Something went wrong. Please try again.');
            }
        });
    });

    $('#verifyOtpBtn').on('click', function(){
        var email = $('#email').val();
        var otp   = $('#otp').val();
        $('#otpBox .alert').remove();

        if(otp == ''){ showAlert('danger', 'Please enter OTP.'); return; }

        $('#verifyOtpBtn').html('Verifying...').prop('disabled', true);

        $.ajax({
            url: "{{ route('verify.otp') }}",
            type: "POST",
            data: { _token: "{{ csrf_token() }}", email: email, otp: otp },
            success: function(res){
                if(res.status){
                    showAlert('success', 'Login successful. Redirecting...');
                    burstSparkles();
                    setTimeout(function(){ location.reload(); }, 1000);
                } else {
                    $('#verifyOtpBtn').html('Verify OTP').prop('disabled', false);
                    showAlert('danger', res.message);
                }
            },
            error: function(){
                $('#verifyOtpBtn').html('Verify OTP').prop('disabled', false);
                showAlert('danger', 'Something went wrong. Please try again.');
            }
        });
    });


    /* =====================================================
       CHECKOUT + RAZORPAY (sirf tab chalta hai jab user login hai)
    ===================================================== */

    var $form = $('#checkoutForm');
    if(!$form.length) return;

    var $btn   = $('#placeOrderBtn');
    var $label = $('#placeOrderLabel');

    /* ---------- Address radio: saved / new ---------- */
    function syncAddress(){
        var v = $('input[name="address_choice"]:checked').val();
        var isNew = (v === 'new' || v === undefined);

        $('#newAddressFields').toggle(isNew);
        $('#addressIdInput').val(isNew ? '' : v);
        $('.new-address-input').prop('required', isNew);
    }
    $(document).on('change', '.address-radio', syncAddress);
    syncAddress();

    /* ---------- Gift Box (+₹{{ $giftPrice }}) ----------
       Sirf display ke liye. Asli amount server (CheckoutController::giftCharge) decide karta hai.
    */
    var GIFT_PRICE = {{ (float) $giftPrice }};

    function inr(n){
        return '\u20B9' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function updateTotals(){
        var sub  = parseFloat($('#subTotal').text().replace(/[^0-9.]/g, '')) || 0;
        var gift = $('#giftBoxCheck').is(':checked') ? GIFT_PRICE : 0;

        $('#giftRow').toggle(gift > 0);
        $('#grandTotal').text(inr(sub + gift));
    }

    $('#giftBoxCheck').on('change', updateTotals);

    // qty +/- ya remove se subtotal badle to grand total dobara sahi ho jaye
    var subEl = document.getElementById('subTotal');
    if(subEl && window.MutationObserver){
        new MutationObserver(updateTotals).observe(subEl, { childList: true, characterData: true, subtree: true });
    }
    updateTotals();

    /* ---------- Button label ---------- */
    function currentChoice(){
        return $('input[name="pay_choice"]:checked').val() || 'cod';
    }

    function syncLabel(){
        var c = currentChoice();
        $('#paymentMethodInput').val(c === 'cod' ? 'COD' : 'ONLINE');
        $label.text(c === 'cod' ? 'Place Order' : 'Pay Now');
    }
    $('input[name="pay_choice"]').on('change', syncLabel);
    syncLabel();

    /* ---------- Helpers ---------- */
    function busy(on){
        $btn.prop('disabled', on);
        if(on){ $label.text('Please wait...'); } else { syncLabel(); refreshStockUI(); }
    }

    function errMsg(xhr){
        if(xhr.responseJSON && xhr.responseJSON.message) return xhr.responseJSON.message;
        return 'Something went wrong. Please try again.';
    }

    /* ---------- Success popup ----------
       res = place-order ka poora JSON response
       { status, order_id, amount, payment, redirect_url }
    */
    function showSuccess(res){
        var d   = res || {};
        var cod = (d.payment || $('#paymentMethodInput').val()) === 'COD';
        var url = d.redirect_url || "{{ route('my.orders') }}";

        $('#successOrderNo').text(d.order_id || '-');
        $('#successAmount').text(d.amount ? '\u20B9' + d.amount : '-');
        $('#successAmountLabel').text(cod ? 'Amount to Pay (COD)' : 'Amount Paid');
        $('#successStatus').text(cod ? 'Order Confirmed' : 'Payment Successful');
        $('#successContinue').attr('href', url);

        $('#orderSuccessOverlay').addClass('show');

        // 8 second ruka rehta hai taaki order number / amount / message dikhe
        setTimeout(function(){ window.location.href = url; }, 8000);
    }

    /* ---------- COD ---------- */
    function placeCod(){
        $.ajax({
            url: "{{ route('place.order') }}",
            type: 'POST',
            data: $form.serialize(),   // gift_box=1 apne aap jata hai (checked ho to)
            dataType: 'json',
            success: function(res){
                if(res.status){ showSuccess(res); }
                else { busy(false); alert(res.message); }
            },
            error: function(xhr){ busy(false); alert(errMsg(xhr)); }
        });
    }

    /* ---------- ONLINE (Razorpay) ---------- */
    function payOnline(){
        $.ajax({
            url: "{{ route('razorpay.create') }}",
            type: 'POST',
            data: $form.serialize(),   // gift_box bhi jata hai
            dataType: 'json',
            success: function(d){
                if(!d.status){ busy(false); alert(d.message); return; }
                openRazorpay(d);
            },
            error: function(xhr){ busy(false); alert(errMsg(xhr)); }
        });
    }

    function forceRazorpayVisible(){
        var c = document.querySelector('.razorpay-container');

        if(!c){
            console.log('razorpay-container DOM me nahi mila');
            busy(false);
            return;
        }

        // kisi parent (transform/overflow) ke andar fasa ho to body me le aao
        if(c.parentNode !== document.body){ document.body.appendChild(c); }

        var cs = getComputedStyle(c);
        console.log('RZP container:', {
            display: cs.display, visibility: cs.visibility, opacity: cs.opacity,
            zIndex: cs.zIndex, position: cs.position,
            rect: c.getBoundingClientRect(),
            hasIframe: !!c.querySelector('iframe')
        });

        c.style.cssText += ';display:block!important;visibility:visible!important;opacity:1!important;position:fixed!important;top:0!important;left:0!important;width:100%!important;height:100%!important;z-index:2147483647!important;';

        var f = c.querySelector('iframe');
        if(f){
            f.style.cssText += ';display:block!important;visibility:visible!important;width:100%!important;height:100%!important;';
        }
    }

    function openRazorpay(d){
        console.log('RZP data:', d);

        if(typeof Razorpay === 'undefined'){
            busy(false);
            alert('Razorpay script load nahi hui. Adblock/internet check karo.');
            return;
        }

        var rzp = new Razorpay({
            key: d.key,
            amount: d.amount,
            currency: 'INR',
            order_id: d.order_id,
            name: 'Glowia Jewels',
            description: 'Order Payment',
            prefill: { email: d.email || '', contact: d.contact || '' },
            theme: { color: '#b58a2f' },

            handler: function(resp){
                console.log('RZP success:', resp);
                $label.text('Confirming order...');

                $.ajax({
                    url: "{{ route('place.order') }}",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: '{{ csrf_token() }}',
                        rzp_order_id:   resp.razorpay_order_id,
                        rzp_payment_id: resp.razorpay_payment_id,
                        rzp_signature:  resp.razorpay_signature
                    },
                    success: function(res){
                        console.log('place-order:', res);
                        if(res.status){ showSuccess(res); }
                        else { busy(false); alert(res.message); }
                    },
                    error: function(xhr){
                        console.log('place-order error:', xhr.status, xhr.responseText);
                        busy(false);
                        alert(errMsg(xhr) + '\n\nPayment Ref: ' + resp.razorpay_payment_id);
                    }
                });
            },

            modal: {
                ondismiss: function(){ console.log('RZP dismissed'); busy(false); }
            }
        });

        rzp.on('payment.failed', function(r){
            console.log('RZP failed:', r);
            busy(false);
            alert((r.error && r.error.description) ? r.error.description : 'Payment failed. Please try again.');
        });

        rzp.open();

        // popup ko zabardasti visible rakho
        setTimeout(forceRazorpayVisible, 1200);
    }

    /* ---------- ONLINE (HDFC SmartGateway) ---------- */
    function paySmart(){
        $.ajax({
            url: "{{ route('smartgateway.initiate') }}",
            type: 'POST',
            data: $form.serialize(),   // gift_box bhi jata hai
            dataType: 'json',
            success: function(d){
                if(d && d.payment_url){
                    $label.text('Redirecting to payment...');
                    window.location.href = d.payment_url;
                } else {
                    busy(false);
                    alert((d && d.message) ? d.message : 'Payment page open nahi ho paya.');
                }
            },
            error: function(xhr){ busy(false); alert(errMsg(xhr)); }
        });
    }

    /* ---------- SmartGateway se wapas aane par order apne aap confirm ---------- */
    var sgOrder = @json($sgOrder);

    if(sgOrder){
        $btn.prop('disabled', true);
        $label.text('Confirming order...');

        $.ajax({
            url: "{{ route('place.order') }}",
            type: 'POST',
            dataType: 'json',
            data: { _token: '{{ csrf_token() }}', sg_order: sgOrder },
            success: function(res){
                if(res.status){ showSuccess(res); }
                else { busy(false); alert(res.message); }
            },
            error: function(xhr){
                busy(false);
                alert(errMsg(xhr) + '\n\nPayment Ref: ' + sgOrder);
            }
        });
    }

    /* ---------- Place Order click ---------- */
    $btn.on('click', function(){
        if($btn.prop('disabled')) return;

        // browser validation (required fields)
        if(!$form[0].reportValidity()) return;

        busy(true);

        var choice = currentChoice();
        if(choice === 'razorpay'){ payOnline(); }
        else if(choice === 'smartgateway'){ paySmart(); }
        else { placeCod(); }
    });

});
</script>

@endsection