@extends('layout.app')

@section('content')
@php
    $items     = $cart ? $cart->items : collect();
    $itemCount = (int) $items->sum('qty');
    $subtotal  = (float) $items->sum('total_price');

    // Shipping charge yahan se badlo (abhi free). Free shipping message ke liye min amount:
    $shippingCharge = 0;
    $freeShipMin    = 999;

    $total = $subtotal + $shippingCharge;

    // Cart ke products (purity / short description ke liye)
    $cartProducts = $items->count()
        ? \App\Models\Product::whereIn('id', $items->pluck('product_id'))->get()->keyBy('id')
        : collect();

    // "You May Also Like"
    $relatedProducts = $relatedProducts ?? collect();
    if ($relatedProducts->count() === 0) {
        try {
            $relQ = \App\Models\Product::withAvg('reviews', 'rating')->withCount('reviews');
        } catch (\Throwable $e) {
            $relQ = \App\Models\Product::query();
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'status')) {
            $relQ->where('status', 1);
        }
        $relatedProducts = $relQ->whereNotIn('id', $items->pluck('product_id')->all())
            ->latest()->take(4)->get();
    }
@endphp

<style>
    .cart-page { background: var(--bg-soft, #faf8f5); padding-bottom: 50px; }
    .cart-page .crumb { font-size: 12px; color: #777; padding: 14px 0 6px; }
    .cart-page .crumb a { color: #777; text-decoration: none; }
    .cart-page .crumb a:hover { color: var(--gold-dark); }
    .cart-page .crumb i { font-size: 10px; margin: 0 6px; }

    .cart-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; margin: 6px 0 18px; flex-wrap: wrap; }
    .cart-head h1 { font-family: 'Cormorant Garamond', serif; font-size: clamp(28px, 4vw, 38px); font-weight: 700; margin: 0; color: var(--dark); }
    .cart-head h1 small { font-family: 'Rubik', sans-serif; font-size: 14px; font-weight: 500; color: var(--gold-dark); margin-left: 4px; }
    .cart-head p { font-size: 13px; color: #777; margin: 4px 0 0; }
    .cont-link { font-size: 13px; font-weight: 500; color: var(--gold-dark); text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .cont-link:hover { color: var(--dark); }

    .cart-card { background: #fff; border: 1px solid #efe7d6; border-radius: 16px; box-shadow: 0 4px 18px rgba(0,0,0,.04); }

    /* items table */
    .ci-head, .cart-item { display: grid; grid-template-columns: minmax(0,1fr) 100px 130px 100px; gap: 14px; align-items: center; }
    .ci-head { padding: 14px 22px; font-size: 12px; color: #777; border-bottom: 1px solid #f1ebdd; letter-spacing: .3px; }
    .ci-head span:not(:first-child) { text-align: center; }
    .cart-item { padding: 20px 22px; border-bottom: 1px solid #f1ebdd; }
    .cart-item:last-child { border-bottom: none; }
    .ci-product { display: flex; gap: 16px; min-width: 0; }
    .ci-img { width: 96px; height: 112px; flex-shrink: 0; border-radius: 12px; overflow: hidden; background: var(--cream, #FBF7F0); border: 1px solid #f1ebdd; }
    .ci-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .ci-info { min-width: 0; }
    .ci-name { font-family: 'Cormorant Garamond', serif; font-size: 19px; font-weight: 700; line-height: 1.2; color: var(--dark); text-decoration: none; display: block; margin-bottom: 6px; }
    .ci-name:hover { color: var(--gold-dark); }
    .ci-pill { display: inline-flex; align-items: center; gap: 5px; background: var(--gold-pale, #faf5ea); border: 1px solid #ecdcb4; color: var(--gold-dark); font-size: 11px; font-weight: 500; padding: 3px 10px; border-radius: 30px; margin-bottom: 6px; }
    .ci-desc { font-size: 12.5px; color: #777; line-height: 1.5; margin: 0 0 8px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .ci-actions { display: flex; gap: 18px; font-size: 12.5px; flex-wrap: wrap; }
    .ci-actions a, .ci-actions button { background: none; border: none; padding: 0; color: #555; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; font-size: 12.5px; }
    .ci-actions a:hover, .ci-actions button:hover { color: var(--gold-dark); }
    .ci-actions .rm { color: #d23c3c; }
    .ci-actions .rm:hover { color: #a82020; }
    .ci-price, .ci-total { text-align: center; font-size: 14px; font-weight: 500; color: var(--dark); }
    .ci-total { font-weight: 600; }
    .ci-qty { display: flex; justify-content: center; }
    .qty-pill { display: inline-flex; align-items: center; border: 1px solid #e5dcc6; border-radius: 40px; overflow: hidden; background: #fff; }
    .qty-pill button { width: 34px; height: 36px; border: none; background: none; font-size: 17px; cursor: pointer; color: var(--dark); }
    .qty-pill button:hover { background: var(--gold-pale, #faf5ea); }
    .qty-pill button:disabled { opacity: .4; cursor: not-allowed; }
    .qty-pill span { min-width: 30px; text-align: center; font-size: 14px; font-weight: 600; }
    .cart-item.is-busy { opacity: .6; pointer-events: none; }

    /* related */
    .rel-wrap { margin-top: 26px; }
    .rel-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
    .rel-head h2 { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 700; margin: 0; }
    .rel-head a { font-size: 13px; color: var(--gold-dark); text-decoration: none; font-weight: 500; }
    .rel-card { background: #fff; border: 1px solid #efe7d6; border-radius: 14px; overflow: hidden; height: 100%; display: flex; flex-direction: column; }
    .rel-img { position: relative; display: block; aspect-ratio: 1/1; background: var(--cream, #FBF7F0); }
    .rel-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .rel-body { padding: 10px 12px 12px; display: flex; flex-direction: column; gap: 4px; flex: 1; }
    .rel-name { font-size: 13px; font-weight: 500; color: var(--dark); text-decoration: none; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rel-price { font-size: 14px; font-weight: 600; color: var(--dark); }
    .rel-price s { font-size: 11px; color: #aaa; font-weight: 400; margin-left: 4px; }
    .rel-stars { color: var(--gold); font-size: 11px; letter-spacing: 1px; }
    .rel-stars small { color: #888; letter-spacing: 0; margin-left: 3px; }
    .rel-add { margin-top: auto; border: 1px solid var(--gold-dark); background: #fff; color: var(--gold-dark); border-radius: 8px; padding: 7px 8px; font-size: 12px; font-weight: 500; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; transition: .2s; }
    .rel-add:hover { background: var(--gold-dark); color: #fff; }
    .rel-add.done { background: #2e7d32; border-color: #2e7d32; color: #fff; }

    /* summary */
    .sum-card { padding: 22px; position: sticky; top: 80px; }
    .sum-title { display: flex; align-items: center; gap: 10px; font-family: 'Cormorant Garamond', serif; font-size: 24px; font-weight: 700; margin-bottom: 16px; }
    .sum-title i { color: var(--gold-dark); font-size: 22px; }
    .sum-row { display: flex; justify-content: space-between; align-items: center; font-size: 13.5px; padding: 7px 0; color: #444; }
    .sum-row b { font-weight: 600; color: var(--dark); }
    .sum-row .free { color: #2e7d32; font-weight: 600; }
    .sum-note { font-size: 12px; color: #2e7d32; margin: 0 0 6px; }
    .sum-total { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1ebdd; margin-top: 10px; padding-top: 14px; }
    .sum-total span { font-weight: 600; font-size: 15px; }
    .sum-total b { font-size: 24px; font-weight: 700; color: var(--gold-dark); font-family: 'Rubik', sans-serif; }
    .sum-incl { text-align: right; font-size: 11px; color: #888; margin-top: 2px; }

    .coupon-box { border: 1px solid #efe7d6; border-radius: 12px; margin: 16px 0; background: var(--gold-pale, #faf5ea); }
    .coupon-toggle { width: 100%; background: none; border: none; display: flex; align-items: center; gap: 8px; padding: 12px 14px; font-size: 13px; color: var(--dark); cursor: pointer; }
    .coupon-toggle i.lead { color: var(--gold-dark); }
    .coupon-toggle i.chev { margin-left: auto; font-size: 12px; transition: transform .2s; }
    .coupon-box.open .coupon-toggle i.chev { transform: rotate(180deg); }
    .coupon-body { display: none; padding: 0 12px 12px; }
    .coupon-box.open .coupon-body { display: block; }
    .coupon-row { display: flex; }
    .coupon-row input { flex: 1; min-width: 0; height: 40px; border: 1px solid #e5dcc6; border-right: none; border-radius: 8px 0 0 8px; padding: 0 12px; font-size: 13px; outline: none; background: #fff; text-transform: uppercase; }
    .coupon-row input:focus { border-color: var(--gold); }
    .coupon-row button { height: 40px; padding: 0 18px; border: none; background: var(--gold-dark); color: #fff; font-size: 13px; font-weight: 600; border-radius: 0 8px 8px 0; cursor: pointer; }
    .coupon-row button:hover { background: var(--dark); }
    #couponMsg { font-size: 12px; margin-top: 8px; display: none; }
    #couponMsg.ok { display: block; color: #2e7d32; }
    #couponMsg.err { display: block; color: #c62828; }

    .btn-checkout { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; background: var(--gold-dark); color: #fff; border-radius: 40px; padding: 14px 20px; font-size: 14px; font-weight: 600; letter-spacing: .3px; text-decoration: none; transition: .25s; box-shadow: 0 8px 18px rgba(160,120,48,.3); }
    .btn-checkout:hover { background: var(--dark); color: #fff; transform: translateY(-1px); }

    .sum-trust { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; margin-top: 18px; padding-top: 16px; border-top: 1px solid #f1ebdd; text-align: center; }
    .sum-trust i { font-size: 22px; color: var(--gold-dark); display: block; margin-bottom: 4px; }
    .sum-trust b { display: block; font-size: 10px; font-weight: 600; line-height: 1.2; }
    .sum-trust small { display: block; font-size: 9px; color: #888; line-height: 1.2; margin-top: 2px; }

    /* empty */
    .cart-empty { text-align: center; padding: 60px 20px; }
    .cart-empty i { font-size: 54px; color: var(--gold); }
    .cart-empty h3 { font-family: 'Cormorant Garamond', serif; font-size: 28px; margin: 14px 0 6px; }
    .cart-empty p { color: #777; font-size: 14px; margin-bottom: 20px; }
    .cart-empty a { display: inline-block; background: var(--dark); color: #fff; text-decoration: none; padding: 12px 30px; border-radius: 40px; font-size: 13px; font-weight: 600; letter-spacing: .5px; }
    .cart-empty a:hover { background: var(--gold-dark); }

    .cart-flash { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; border-radius: 10px; padding: 10px 14px; font-size: 13px; margin-bottom: 14px; }

    /* mobile */
    @media (max-width: 767px) {
        .ci-head { display: none; }
        .cart-item { grid-template-columns: 1fr auto; gap: 10px 12px; padding: 16px; }
        .ci-product { grid-column: 1 / -1; }
        .ci-img { width: 82px; height: 96px; }
        .ci-price { display: none; }
        .ci-qty { justify-content: flex-start; }
        .ci-total { text-align: right; font-size: 15px; }
        .sum-card { position: static; }
    }
</style>

<div class="cart-page">
    <div class="container">

        <div class="crumb">
            <a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a>
            <i class="bi bi-chevron-right"></i> Cart
        </div>

        @if(session('success'))
            <div class="cart-flash"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif

        @if($items->count() > 0)

        <div class="cart-head">
            <div>
                <h1>Shopping Cart <small>(<span id="titleCount">{{ $itemCount }}</span>)</small></h1>
                <p>Review your items before proceeding to checkout.</p>
            </div>
            <a href="{{ route('home') }}" class="cont-link"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
        </div>

        <div class="row g-4">

            <!-- LEFT -->
            <div class="col-12 col-lg-8">

                <div class="cart-card" id="cartItems">
                    <div class="ci-head">
                        <span>Product</span>
                        <span>Price</span>
                        <span>Quantity</span>
                        <span>Total</span>
                    </div>

                    @foreach($items as $item)
                        @php
                            $p = $cartProducts->get($item->product_id);
                            $maxQty = $p && $p->stock_qty > 0 ? min($p->stock_qty, 10) : 10;
                            $img = $item->product_image ? asset('storage/' . $item->product_image) : 'https://via.placeholder.com/200x240?text=No+Image';
                        @endphp
                        <div class="cart-item" data-id="{{ $item->id }}" data-product="{{ $item->product_id }}"
                             data-price="{{ $item->price }}" data-qty="{{ $item->qty }}"
                             data-total="{{ $item->total_price }}" data-max="{{ $maxQty }}">

                            <div class="ci-product">
                                <a href="{{ route('product-view', $item->product_id) }}" class="ci-img">
                                    <img src="{{ $img }}" alt="{{ $item->product_name }}">
                                </a>
                                <div class="ci-info">
                                    <a href="{{ route('product-view', $item->product_id) }}" class="ci-name">{{ $item->product_name }}</a>
                                    @if($p && $p->purity)
                                        <span class="ci-pill"><i class="bi bi-gem"></i> {{ $p->purity }}</span>
                                    @endif
                                    @if($p && $p->short_description)
                                        <p class="ci-desc">{{ $p->short_description }}</p>
                                    @endif
                                    <div class="ci-actions">
                                        <button type="button" class="js-move-wish"><i class="bi bi-heart"></i> Move to Wishlist</button>
                                        <a href="{{ route('cart.remove', $item->id) }}" class="rm" onclick="return confirm('Remove this item from cart?')"><i class="bi bi-trash3"></i> Remove</a>
                                    </div>
                                </div>
                            </div>

                            <div class="ci-price">₹{{ number_format($item->price, 2) }}</div>

                            <div class="ci-qty">
                                <div class="qty-pill">
                                    <button type="button" class="js-minus" aria-label="Decrease">&minus;</button>
                                    <span class="js-qty">{{ $item->qty }}</span>
                                    <button type="button" class="js-plus" aria-label="Increase">+</button>
                                </div>
                            </div>

                            <div class="ci-total js-row-total">₹{{ number_format($item->total_price, 2) }}</div>
                        </div>
                    @endforeach
                </div>

                <!-- YOU MAY ALSO LIKE -->
                @if($relatedProducts->count())
                <div class="rel-wrap">
                    <div class="rel-head">
                        <h2>You May Also Like</h2>
                        <a href="{{ route('home') }}">View All <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="row g-3">
                        @foreach($relatedProducts as $rp)
                            @php
                                $rHas = $rp->discount_price && $rp->selling_price > 0 && $rp->discount_price < $rp->selling_price;
                                $rPrice = $rHas ? $rp->discount_price : $rp->selling_price;
                                $rAvg = round($rp->reviews_avg_rating ?? 0);
                                $rCnt = $rp->reviews_count ?? 0;
                            @endphp
                            <div class="col-6 col-md-3">
                                <div class="rel-card">
                                    <a href="{{ route('product-view', $rp->id) }}" class="rel-img">
                                        <img src="{{ $rp->main_image_url }}" alt="{{ $rp->name }}" loading="lazy">
                                    </a>
                                    <div class="rel-body">
                                        <a href="{{ route('product-view', $rp->id) }}" class="rel-name">{{ $rp->name }}</a>
                                        <div class="rel-price">₹{{ number_format($rPrice) }}@if($rHas)<s>₹{{ number_format($rp->selling_price) }}</s>@endif</div>
                                        @if($rCnt > 0)
                                            <div class="rel-stars">@for($i=1;$i<=5;$i++){{ $i <= $rAvg ? '★' : '☆' }}@endfor<small>({{ $rCnt }})</small></div>
                                        @endif
                                        @if($rp->stock_qty > 0)
                                            <button type="button" class="rel-add js-rel-add" data-product="{{ $rp->id }}"><i class="bi bi-bag-plus"></i> Add to Cart</button>
                                        @else
                                            <button type="button" class="rel-add" disabled style="opacity:.5;cursor:not-allowed;">Out of Stock</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- RIGHT: SUMMARY -->
            <div class="col-12 col-lg-4">
                <div class="cart-card sum-card">
                    <div class="sum-title"><i class="bi bi-bag-check"></i> Order Summary</div>

                    <div class="sum-row">
                        <span>Subtotal (<span id="sumCount">{{ $itemCount }}</span> {{ $itemCount == 1 ? 'item' : 'items' }})</span>
                        <b id="subTotal">₹{{ number_format($subtotal, 2) }}</b>
                    </div>
                    <div class="sum-row">
                        <span>Shipping Charge</span>
                        @if($shippingCharge > 0)
                            <b>₹{{ number_format($shippingCharge, 2) }}</b>
                        @else
                            <span class="free">Free</span>
                        @endif
                    </div>
                    <p class="sum-note">Free shipping on orders above ₹{{ number_format($freeShipMin) }}</p>
                    <div class="sum-row">
                        <span>Tax (GST 3%)</span>
                        <b>Included</b>
                    </div>

                    <div class="sum-total">
                        <span>Total Amount</span>
                        <b id="grandTotal">₹{{ number_format($total, 2) }}</b>
                    </div>
                    <div class="sum-incl">Inclusive of all taxes</div>

                    <div class="coupon-box" id="couponBox">
                        <button type="button" class="coupon-toggle" id="couponToggle">
                            <i class="bi bi-tag lead"></i> Have a coupon code?
                            <i class="bi bi-chevron-up chev"></i>
                        </button>
                        <div class="coupon-body">
                            <div class="coupon-row">
                                <input type="text" id="couponCode" placeholder="Enter coupon code" autocomplete="off">
                                <button type="button" id="couponApply">Apply</button>
                            </div>
                            <div id="couponMsg"></div>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" class="btn-checkout"><i class="bi bi-lock"></i> Proceed to Checkout <i class="bi bi-arrow-right"></i></a>

                    <div class="sum-trust">
                        <div><i class="bi bi-shield-check"></i><b>100% Authentic</b><small>Certified Jewellery</small></div>
                        <div><i class="bi bi-truck"></i><b>Free Delivery</b><small>On Orders ₹{{ number_format($freeShipMin) }}+</small></div>
                        <div><i class="bi bi-arrow-repeat"></i><b>Easy Returns</b><small>7 Days Return</small></div>
                        <div><i class="bi bi-gift"></i><b>Gift Wrapping</b><small>Make It Special</small></div>
                    </div>
                </div>
            </div>
        </div>

        @else

        <div class="cart-card cart-empty" style="margin-top:20px;">
            <i class="bi bi-bag-x"></i>
            <h3>Your cart is empty</h3>
            <p>Looks like you haven't added anything yet.</p>
            <a href="{{ route('home') }}">Continue Shopping</a>
        </div>

        @endif
    </div>
</div>

<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const fmt = n => '₹' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const shipping = {{ (float) $shippingCharge }};

    function recalc() {
        let sub = 0, count = 0;
        document.querySelectorAll('.cart-item').forEach(r => { sub += parseFloat(r.dataset.total); count += parseInt(r.dataset.qty); });
        const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
        set('subTotal', fmt(sub));
        set('grandTotal', fmt(sub + shipping));
        set('sumCount', count);
        set('titleCount', count);
        document.querySelectorAll('#cartCount, #mobileCartCount').forEach(el => el.textContent = count);
        document.querySelectorAll('.mbn-badge:not(.mbn-badge-red)').forEach(el => el.textContent = count);
    }

    async function setQty(row, qty) {
        const max = parseInt(row.dataset.max) || 10;
        if (qty < 1 || qty > max) return;
        row.classList.add('is-busy');
        try {
            const res = await fetch("{{ route('cart.update') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ item_id: row.dataset.id, qty: qty })
            });
            if (!res.ok) throw new Error('fail');
            const total = parseFloat(row.dataset.price) * qty;
            row.dataset.qty = qty;
            row.dataset.total = total;
            row.querySelector('.js-qty').textContent = qty;
            row.querySelector('.js-row-total').textContent = fmt(total);
            recalc();
        } catch (e) {
            alert('Quantity update nahi ho paayi. Page refresh karke dubara try karo.');
        } finally {
            row.classList.remove('is-busy');
        }
    }

    document.querySelectorAll('.cart-item').forEach(row => {
        row.querySelector('.js-minus')?.addEventListener('click', () => setQty(row, parseInt(row.dataset.qty) - 1));
        row.querySelector('.js-plus')?.addEventListener('click', () => setQty(row, parseInt(row.dataset.qty) + 1));

        // Move to wishlist: wishlist me add (toggle ho to dubara add) -> phir cart se hatao
        row.querySelector('.js-move-wish')?.addEventListener('click', async function () {
            const pid = row.dataset.product;
            try {
                let r = await fetch('/wishlist/add/' + pid, { headers: { 'Accept': 'application/json' } });
                let j = await r.json();
                if (j.status === 'removed') {
                    r = await fetch('/wishlist/add/' + pid, { headers: { 'Accept': 'application/json' } });
                }
                window.location.href = "{{ url('/cart/remove') }}/" + row.dataset.id;
            } catch (e) {
                alert('Wishlist me daalne ke liye pehle login karo.');
            }
        });
    });

    // Coupon
    const couponBox = document.getElementById('couponBox');
    document.getElementById('couponToggle')?.addEventListener('click', () => couponBox.classList.toggle('open'));
    document.getElementById('couponApply')?.addEventListener('click', async function () {
        const code = document.getElementById('couponCode').value.trim();
        const msg = document.getElementById('couponMsg');
        if (!code) { msg.className = 'err'; msg.textContent = 'Coupon code daalo.'; return; }
        this.disabled = true;
        try {
            const res = await fetch("{{ route('coupon.apply') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ code: code, coupon_code: code })
            });
            const j = await res.json().catch(() => ({}));
            const ok = res.ok && (j.success === true || j.status === true || j.status === 'success' || (j.success === undefined && j.status === undefined));
            msg.className = ok ? 'ok' : 'err';
            msg.textContent = j.message || (ok ? 'Coupon applied.' : 'Invalid coupon code.');
            if (ok) setTimeout(() => location.reload(), 900);
        } catch (e) {
            msg.className = 'err'; msg.textContent = 'Kuch gadbad hui, dubara try karo.';
        } finally { this.disabled = false; }
    });

    // Related: add to cart
    document.querySelectorAll('.js-rel-add').forEach(btn => {
        btn.addEventListener('click', async function () {
            if (this.classList.contains('done')) return;
            this.disabled = true;
            try {
                const res = await fetch("{{ route('cart.add') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ product_id: this.dataset.product, quantity: 1 })
                });
                if (!res.ok) throw new Error('fail');
                this.classList.add('done');
                this.innerHTML = '<i class="bi bi-check2"></i> Added';
                setTimeout(() => location.reload(), 600);
            } catch (e) {
                this.disabled = false;
                alert('Cart me add nahi ho paaya.');
            }
        });
    });
})();
</script>
@endsection