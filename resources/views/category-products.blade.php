@extends('layout.app')

@section('content')

<style>

/* ══════════════ PAGE LAYOUT ══════════════ */
.shop-wrap{
    display:flex;
    align-items:flex-start;
    gap:24px;
}

/* ══════════════ LEFT FILTER SIDEBAR ══════════════ */
.filter-sidebar{
    width:260px;
    flex:0 0 260px;
    background:#fff;
    border-radius:16px;
    padding:22px 20px 26px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    position:sticky;
    top:90px;
    max-height:calc(100vh - 110px);
    overflow-y:auto;
}

.filter-sidebar-title{
    font-size:1rem;
    font-weight:700;
    color:#111;
    margin-bottom:18px;
    padding-bottom:10px;
    border-bottom:1px solid #eee;
}

.filter-group{ margin-bottom:22px; }

.filter-group-title{
    display:flex;
    align-items:center;
    justify-content:space-between;
    font-size:0.85rem;
    font-weight:700;
    color:#111;
    margin-bottom:12px;
}

.filter-group-body{ overflow:hidden; }

.filter-checkbox-row{
    display:flex;
    align-items:center;
    gap:8px;
    margin-bottom:10px;
    font-size:0.82rem;
    color:#444;
    cursor:pointer;
}

.filter-checkbox-row input{
    accent-color:#b08d57;
    width:15px;
    height:15px;
    cursor:pointer;
}

.price-range-inputs{
    display:flex;
    align-items:center;
    gap:8px;
    margin-bottom:12px;
}

.price-range-inputs input{
    width:100%;
    border:1px solid #ddd;
    border-radius:8px;
    padding:7px 10px;
    font-size:0.8rem;
    outline:none;
}

.price-range-inputs input:focus{ border-color:#b08d57; }

.price-preset-btn{
    display:block;
    width:100%;
    text-align:left;
    background:none;
    border:none;
    padding:6px 0;
    font-size:0.8rem;
    color:#444;
    cursor:pointer;
}

.price-preset-btn:hover,
.price-preset-btn.active{
    color:#b08d57;
    font-weight:600;
}

.btn-clear-filters{
    width:100%;
    background:none;
    border:1px solid #ccc;
    color:#666;
    padding:9px 10px;
    border-radius:999px;
    font-size:0.8rem;
    font-weight:600;
    cursor:pointer;
    margin-top:6px;
}

.btn-clear-filters:hover{ border-color:#999; color:#111; }

.mobile-filter-toggle{ display:none; }

@media (max-width: 991.98px){
    .filter-sidebar{
        position:fixed;
        top:0; left:0; bottom:0;
        width:82%;
        max-width:320px;
        max-height:none;
        z-index:2000;
        border-radius:0;
        transform:translateX(-100%);
        transition:transform .3s ease;
        overflow-y:auto;
    }
    .filter-sidebar.show{ transform:translateX(0); }
    .filter-sidebar-overlay{
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,0.5);
        z-index:1999;
    }
    .filter-sidebar-overlay.show{ display:block; }

    .mobile-filter-toggle{ display:flex; }

    .filter-sidebar-close{
        display:flex;
        align-items:center;
        justify-content:center;
        width:32px;
        height:32px;
        border-radius:50%;
        background:#f3f3f3;
        border:none;
        font-size:1rem;
        margin-bottom:14px;
    }
}

/* ══════════════ CATEGORY HEADING ══════════════ */
.category-heading{
    display:flex;
    align-items:baseline;
    flex-wrap:wrap;
    gap:10px;
    margin-bottom:14px;
}

.category-heading h4{
    margin:0;
    font-weight:700;
    color:#111;
}

.category-total-pill{
    background:#faf6ef;
    color:#8a6a35;
    border:1px solid #d4b78f;
    border-radius:999px;
    padding:3px 12px;
    font-size:0.78rem;
    font-weight:700;
}

/* ══════════════ TOP FILTER BAR ══════════════ */
.filter-bar{
    background:#fff;
    border-radius:16px;
    padding:14px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    margin-bottom:24px;
    width:100%;
}

.filter-bar-left{
    display:flex;
    align-items:center;
    gap:14px;
}

.btn-filters{
    background:#111;
    color:#fff;
    border:none;
    border-radius:999px;
    padding:9px 20px;
    font-size:0.85rem;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:8px;
    cursor:pointer;
}

.btn-filters:hover{ background:#000; color:#fff; }

.filter-count-badge{
    background:#e11d48;
    color:#fff;
    font-size:0.65rem;
    font-weight:700;
    border-radius:20px;
    padding:1px 7px;
}

.products-found{
    color:#6c757d;
    font-size:0.9rem;
}

.sort-select{
    border:1px solid #e2e2e2;
    border-radius:10px;
    padding:8px 14px;
    font-size:0.85rem;
    font-weight:500;
    background:#fff;
    cursor:pointer;
}

.products-col-wrap{
    flex:1;
    min-width:0;
}

.no-results-msg{
    text-align:center;
    padding:3rem 1rem;
    color:#999;
    display:none;
    width:100%;
}
.no-results-msg.show{ display:block; }

/* ══════════════ PRODUCT CARD ══════════════ */
.product-card{
    background:#fff;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    transition:transform .2s ease, box-shadow .2s ease;
    height:100%;
    display:flex;
    flex-direction:column;
}

.product-card:hover{
    transform:translateY(-4px);
    box-shadow:0 10px 24px rgba(0,0,0,0.10);
}

.product-img-wrap{
    position:relative;
    display:block;
    background:#fff;
    border-bottom:1px solid #f1ebe0;
    overflow:hidden;
}

/* Fixed 4:5 frame — saari cards ki height barabar */
.product-img-wrap > a.img-frame{
    position:relative;
    display:block;
    aspect-ratio:4 / 5;
    overflow:hidden;
    padding:0;
    background:#fff;
}

/* IMAGE KABHI CUT NAHI HOGI — contain = poori image dikhegi */
.product-img-wrap > a.img-frame > img{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    object-fit:contain;
    object-position:center;
    display:block;
    transition:opacity .2s ease;
}
.product-img-wrap > a.img-frame > img.hoverProductImg{ opacity:0; z-index:1; }

/* Cursor image par aate hi turant dusri image */
.product-card:hover .img-frame > img.hoverProductImg{ opacity:1; }
.product-card.thumb-mode .img-frame > img.hoverProductImg{ opacity:0 !important; }

/* Circular thumbnails (multi image) */
.img-thumbs{
    position:absolute;
    bottom:10px; left:10px;
    display:flex; gap:6px;
    opacity:0; transform:translateY(8px);
    transition:opacity .25s ease, transform .25s ease;
    z-index:3;
    max-width:calc(100% - 20px);
    overflow-x:auto;
    scrollbar-width:none;
}
.img-thumbs::-webkit-scrollbar{ display:none; }
.product-card:hover .img-thumbs{ opacity:1; transform:translateY(0); }
.img-thumb{
    width:30px; height:30px;
    border-radius:50%; overflow:hidden;
    border:2px solid #fff;
    box-shadow:0 2px 8px rgba(0,0,0,.3);
    cursor:pointer; flex-shrink:0; background:#fff;
    transition:transform .15s ease, border-color .15s ease;
}
.img-thumb img{ width:100%; height:100%; object-fit:cover; display:block; }
.img-thumb:hover{ transform:scale(1.15); }
.img-thumb.active{ border-color:#b08d57; }

/* Out of stock image */
.product-card.is-out .img-frame > img{ filter:grayscale(1) brightness(1.08); }
.out-of-stock-tag{
    position:absolute; top:50%; left:50%;
    transform:translate(-50%,-50%);
    background:rgba(29,29,29,.88); color:#fff;
    font-size:.75rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase;
    padding:7px 16px; border-radius:30px; z-index:2;
    white-space:nowrap; pointer-events:none;
}

.off-ribbon{
    position:absolute;
    top:14px;
    left:-6px;
    background:#e11d48;
    color:#fff;
    font-size:0.72rem;
    font-weight:700;
    padding:5px 14px 5px 18px;
    line-height:1.15;
    text-align:center;
    z-index:2;
    clip-path:polygon(0 0, 100% 0, 88% 50%, 100% 100%, 0 100%);
}

.wish-btn{
    position:absolute;
    top:12px;
    right:12px;
    width:34px;
    height:34px;
    border-radius:50%;
    background:#fff;
    border:none;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 2px 6px rgba(0,0,0,0.15);
    color:#e11d48;
    font-size:1rem;
    cursor:pointer;
    z-index:4;
}

.product-body{
    padding:16px 16px 18px;
    display:flex;
    flex-direction:column;
    flex:1;
}

.product-brand{
    font-size:0.72rem;
    font-weight:700;
    letter-spacing:0.06em;
    color:#b08d57;
    text-transform:uppercase;
    margin-bottom:4px;
}

.product-title{
    font-size:0.85rem;
    font-weight:700;
    letter-spacing:0.01em;
    text-transform:uppercase;
    color:#1e3a5f;
    margin-bottom:8px;
    line-height:1.35;
    word-break:break-word;
}

.product-price{ margin-bottom:12px; }

.product-price .price-now{
    font-weight:700;
    font-size:1.05rem;
    color:#111;
    margin-right:8px;
}

.product-price .price-old{
    font-size:0.85rem;
    color:#9ca3af;
    text-decoration:line-through;
}

.product-purity,
.product-weight{
    font-size:0.78rem;
    color:#555;
    margin-bottom:2px;
}

.product-actions{
    margin-top:auto;
    display:flex;
    gap:8px;
    padding-top:10px;
}

.cart-area{
    flex-wrap:wrap;
}

/* ══════════════ ADD TO CART / VIEW BUTTONS ══════════════ */
.btn-add-cart{
    flex:1 1 120px;
    min-width:0;
    background:#111;
    color:#fff;
    border:none;
    border-radius:999px;
    padding:10px 8px;
    font-size:0.78rem;
    font-weight:700;
    letter-spacing:0.02em;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    white-space:nowrap;
}

.btn-add-cart:hover{ background:#000; color:#fff; }

.btn-add-cart .btn-text-full{ display:inline; }
.btn-add-cart .btn-text-short{ display:none; }

.btn-view{
    flex:1 1 90px;
    min-width:0;
    background:#fff;
    color:#111;
    border:1px solid #d4b78f;
    border-radius:999px;
    padding:10px 8px;
    font-size:0.78rem;
    font-weight:700;
    letter-spacing:0.02em;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    text-decoration:none;
    white-space:nowrap;
}

.btn-view:hover{ background:#faf6ef; color:#111; }

/* ══════════════ BUY NOW BUTTON ══════════════ */
.btn-buy-now{
    flex:1 0 100%;
    background:#b08d57;
    color:#fff;
    border:none;
    border-radius:999px;
    padding:10px 8px;
    font-size:0.78rem;
    font-weight:700;
    letter-spacing:0.04em;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    white-space:nowrap;
    cursor:pointer;
    transition:background .2s ease, transform .2s ease;
}

.btn-buy-now:hover{ background:#8a6a35; color:#fff; transform:translateY(-2px); }
.btn-buy-now:disabled{ opacity:.7; cursor:wait; transform:none; }

@media (max-width: 576px){
    .product-body{ padding:12px 12px 14px; }
    .product-title{ font-size:0.76rem; }
    .btn-add-cart,
    .btn-view,
    .btn-buy-now{
        font-size:0.7rem;
        padding:9px 4px;
        gap:4px;
    }
    .btn-add-cart .btn-text-full{ display:none; }
    .btn-add-cart .btn-text-short{ display:inline; }
}

.stock-badge{
    display:inline-block;
    font-size:0.7rem;
    font-weight:700;
    padding:3px 10px;
    border-radius:999px;
    margin-bottom:10px;
}

.stock-badge.in{ background:#dcfce7; color:#166534; }
.stock-badge.out{ background:#fee2e2; color:#991b1b; }

/* ══════════════ QTY BOX ══════════════ */
.qty-box{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:15px;
    background:#111;
    color:#fff;
    border-radius:50px;
    height:38px;
    padding:0 10px;
    width:100%;
}

.qty-btn{
    width:26px;
    height:26px;
    border:none;
    background:#fff;
    color:#111;
    border-radius:50%;
    font-size:16px;
    font-weight:700;
    cursor:pointer;
}

.qty-number{
    min-width:20px;
    text-align:center;
    font-size:14px;
    font-weight:600;
}

/* ══════════════ VIEW ALL / SHOW LESS BUTTON ══════════════ */
.view-all-wrap{
    text-align:center;
    margin:10px 0 30px;
}

.view-all-note{
    font-size:0.85rem;
    color:#6c757d;
    margin-bottom:12px;
}

.btn-view-all{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    background:#111;
    color:#fff;
    border:1.5px solid #111;
    border-radius:999px;
    padding:12px 38px;
    font-size:0.85rem;
    font-weight:700;
    letter-spacing:0.08em;
    text-transform:uppercase;
    text-decoration:none;
    transition:background .2s ease, border-color .2s ease, transform .2s ease;
}

.btn-view-all:hover{
    background:#b08d57;
    border-color:#b08d57;
    color:#fff;
    transform:translateY(-2px);
}

.btn-view-all.outline{
    background:#fff;
    color:#111;
}

.btn-view-all.outline:hover{
    background:#111;
    border-color:#111;
    color:#fff;
}

</style>

<div class="container mt-5 pb-4">

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $shopCategories = $products->map(function($p){
            return [
                'id'   => $p->category_id ?? null,
                'name' => $p->category->name ?? null,
            ];
        })->filter(fn($c) => $c['id'] && $c['name'])
          ->unique('id')
          ->values();

        $maxProductPrice = $products->max(function($p){
            return $p->selling_price;
        }) ?? 0;

        // Paginator hai ya simple collection — dono me chale
        $isPaginator   = $products instanceof \Illuminate\Pagination\AbstractPaginator;
        $totalProducts = $isPaginator ? $products->total() : count($products);
        $viewAllMode   = request('view') === 'all';
    @endphp

    <div class="filter-sidebar-overlay" id="filterOverlay" onclick="closeMobileFilters()"></div>

    <div class="shop-wrap">

        {{-- ═══════════════ LEFT FILTER SIDEBAR ═══════════════ --}}
        <aside class="filter-sidebar" id="filterSidebar">

            <button type="button" class="filter-sidebar-close d-lg-none" onclick="closeMobileFilters()">
                <i class="bi bi-x-lg"></i>
            </button>

            <div class="filter-sidebar-title">Filter</div>

            @if($shopCategories->count() > 0)
            <div class="filter-group">
                <div class="filter-group-title">Category</div>
                <div class="filter-group-body">
                    @foreach($shopCategories as $cat)
                    <label class="filter-checkbox-row">
                        <input type="checkbox" class="categoryFilterCheck" value="{{ $cat['id'] }}" onchange="applyProductFilters()">
                        {{ $cat['name'] }}
                    </label>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="filter-group">
                <div class="filter-group-title">Price Range</div>
                <div class="filter-group-body">
                    <button type="button" class="price-preset-btn active" data-min="" data-max="" onclick="setPricePreset(this)">All Prices</button>
                    <button type="button" class="price-preset-btn" data-min="0" data-max="5000" onclick="setPricePreset(this)">Under ₹5,000</button>
                    <button type="button" class="price-preset-btn" data-min="5000" data-max="15000" onclick="setPricePreset(this)">₹5,000 – ₹15,000</button>
                    <button type="button" class="price-preset-btn" data-min="15000" data-max="50000" onclick="setPricePreset(this)">₹15,000 – ₹50,000</button>
                    <button type="button" class="price-preset-btn" data-min="50000" data-max="" onclick="setPricePreset(this)">Above ₹50,000</button>

                    <div class="price-range-inputs" style="margin-top:12px;">
                        <input type="number" id="minPriceInput" placeholder="Min ₹" onchange="applyProductFilters()">
                        <span>–</span>
                        <input type="number" id="maxPriceInput" placeholder="Max ₹" onchange="applyProductFilters()">
                    </div>
                </div>
            </div>

            <div class="filter-group">
                <div class="filter-group-title">Availability</div>
                <div class="filter-group-body">
                    <label class="filter-checkbox-row">
                        <input type="checkbox" id="onSaleOnly" onchange="applyProductFilters()">
                        On Sale / Discounted
                    </label>
                    <label class="filter-checkbox-row">
                        <input type="checkbox" id="inStockOnly" onchange="applyProductFilters()">
                        In Stock Only
                    </label>
                    <label class="filter-checkbox-row">
                        <input type="checkbox" id="outStockOnly" onchange="applyProductFilters()">
                        Out of Stock
                    </label>
                </div>
            </div>

            <button type="button" class="btn-clear-filters" onclick="clearProductFilters()">Clear All Filters</button>

        </aside>

        {{-- ═══════════════ RIGHT PRODUCTS AREA ═══════════════ --}}
        <div class="products-col-wrap">

            {{-- CATEGORY NAME + TOTAL PRODUCTS --}}
            @isset($category)
            <div class="category-heading">
                <h4>{{ $category->name }}</h4>
                <span class="category-total-pill">{{ $totalProducts }} Total Products</span>
            </div>
            @endisset

            {{-- FILTER BAR --}}
            <div class="filter-bar">
                <div class="filter-bar-left">
                    <button type="button" class="btn-filters mobile-filter-toggle" onclick="openMobileFilters()">
                        <i class="bi bi-sliders"></i> Filters
                        <span class="filter-count-badge" id="filterCountBadge" style="display:none;">0</span>
                    </button>
                    <span class="products-found" id="resultCountText" data-total="{{ $totalProducts }}">
                        {{ $totalProducts }} {{ $totalProducts == 1 ? 'product' : 'products' }} found
                    </span>
                </div>

                <select class="sort-select" id="sortSelect">
                    <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Sort By: Featured</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                </select>
            </div>

            <div class="row" id="productsGrid">

                @forelse($products as $product)

                @php
                    $imgList   = (!empty($product->images) && is_array($product->images)) ? array_values($product->images) : [];
                    $mainImage = count($imgList) > 0
                        ? asset('storage/'.$imgList[0])
                        : asset('images/no-image.png');
                    $hoverImg  = $imgList[1] ?? null;
                    $isOut     = ($product->stock_qty ?? 0) <= 0;

                    // discount_price = sale price, selling_price = original price
                    $hasDiscount = $product->discount_price > 0 && $product->selling_price > 0 && $product->discount_price < $product->selling_price;
                    $currentPrice = $hasDiscount ? $product->discount_price : $product->selling_price;
                    $offPercent = $hasDiscount
                        ? round((($product->selling_price - $product->discount_price) / $product->selling_price) * 100)
                        : 0;

                    // Weight sirf tab dikhega jab 0 se bada ho (0.00 gm nahi dikhega)
                    $weightValue = (float) $product->weight;
                    $showWeight  = $weightValue > 0;
                    $showPurity  = !empty($product->purity) && $showWeight;

                    $isWishlisted = false;
                    if (session('customer_id')) {
                        $isWishlisted = \App\Models\Wishlist::where('customer_id', session('customer_id'))
                            ->where('product_id', $product->id)
                            ->exists();
                    }
                @endphp

                <div class="col-lg-4 col-md-6 col-6 mb-4 productCol"
                     data-category="{{ $product->category_id ?? '' }}"
                     data-price="{{ $currentPrice }}"
                     data-discount="{{ $offPercent > 0 ? 1 : 0 }}"
                     data-stock="{{ $product->stock_qty > 0 ? 1 : 0 }}"
                     data-name="{{ strtolower($product->name) }}">

                    <div class="product-card {{ $isOut ? 'is-out' : '' }}">

                        {{-- IMAGE + RIBBON + WISHLIST --}}
                        <div class="product-img-wrap">

                            @if($offPercent > 0)
                                <div class="off-ribbon">{{ $offPercent }}%<br>OFF</div>
                            @endif

                            <button type="button" class="wish-btn wishlistToggle" data-product="{{ $product->id }}">
                                <i class="bi {{ $isWishlisted ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>
                            </button>

                            <a href="{{ url('/product-view/'.$product->id) }}" class="img-frame">
                                <img src="{{ $mainImage }}" alt="{{ $product->name }}" class="mainProductImg" loading="lazy">

                                @if($hoverImg)
                                    <img src="{{ asset('storage/'.$hoverImg) }}" alt="{{ $product->name }}" class="hoverProductImg">
                                @endif

                                @if($isOut)
                                    <span class="out-of-stock-tag">Out of Stock</span>
                                @endif

                                @if(count($imgList) > 1)
                                    <div class="img-thumbs">
                                        @foreach($imgList as $img)
                                            <div class="img-thumb {{ $loop->first ? 'active' : '' }}"
                                                 data-src="{{ asset('storage/'.$img) }}">
                                                <img src="{{ asset('storage/'.$img) }}" alt="">
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </a>
                        </div>

                        <div class="product-body">

                            <div class="product-brand">Glowia</div>

                            <div class="product-title">
                                {{ $product->name }}
                            </div>

                            <div class="product-price">
                                <span class="price-now">₹{{ number_format($currentPrice, 2) }}</span>
                                @if($hasDiscount)
                                    <span class="price-old">₹{{ number_format($product->selling_price, 2) }}</span>
                                @endif
                            </div>

                            {{-- Purity & Weight: weight 0 ho to dono hide --}}
                            @if($showPurity)
                                <p class="product-purity"><strong>Purity:</strong> {{ $product->purity }}</p>
                            @endif

                            @if($showWeight)
                                <p class="product-weight"><strong>Weight:</strong> {{ rtrim(rtrim(number_format($weightValue, 2), '0'), '.') }} gm</p>
                            @endif

                            <div class="product-actions">

                                @if($product->stock_qty > 0)

                                <div class="cart-area d-flex gap-2 w-100">

                                    <button type="button"
                                            class="btn-add-cart add-cart-btn"
                                            data-product="{{ $product->id }}">
                                        <i class="bi bi-cart-plus"></i>
                                        <span class="btn-text-full">ADD TO CART</span>
                                        <span class="btn-text-short">ADD</span>
                                    </button>

                                    <div class="qty-box d-none">
                                        <button type="button" class="qty-btn qty-minus">-</button>
                                        <span class="qty-number">1</span>
                                        <button type="button" class="qty-btn qty-plus">+</button>
                                    </div>

                                    <a href="{{ url('/product-view/'.$product->id) }}" class="btn-view">
                                        <i class="bi bi-eye"></i> VIEW
                                    </a>

                                    {{-- BUY NOW --}}
                                    <button type="button"
                                            class="btn-buy-now buy-now-btn"
                                            data-product="{{ $product->id }}">
                                        <i class="bi bi-lightning-charge-fill"></i> BUY NOW
                                    </button>

                                </div>

                                @else

                                <div class="d-flex flex-wrap gap-2 w-100">
                                    <button class="btn-add-cart" style="background:#9ca3af;" disabled>
                                        OUT OF STOCK
                                    </button>
                                    <a href="{{ url('/product-view/'.$product->id) }}" class="btn-view">
                                        <i class="bi bi-eye"></i> VIEW
                                    </a>
                                </div>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

                @empty

                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        No Products Found
                    </div>
                </div>

                @endforelse

            </div>

            <div class="no-results-msg" id="noResultsMsg">
                <i class="bi bi-emoji-frown" style="font-size:2.4rem; display:block; margin-bottom:0.5rem;"></i>
                No products found matching the selected filters. Please clear the filters and try again.
            </div>

            {{-- ═══════════════ VIEW ALL (pagination ki jagah) ═══════════════ --}}
            @if(!$viewAllMode && $isPaginator && $products->hasMorePages())
                <div class="view-all-wrap">
                    <p class="view-all-note">
                        Showing {{ $products->count() }} of {{ $totalProducts }} products
                    </p>
                    <a href="{{ request()->fullUrlWithQuery(['view' => 'all', 'page' => null]) }}" class="btn-view-all">
                        View All Products <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @elseif($viewAllMode && $totalProducts > 0)
                <div class="view-all-wrap">
                    <p class="view-all-note">Showing all {{ $totalProducts }} products</p>
                    <a href="{{ request()->fullUrlWithQuery(['view' => null, 'page' => null]) }}" class="btn-view-all outline">
                        <i class="bi bi-arrow-up"></i> Show Less
                    </a>
                </div>
            @endif

        </div>

    </div>

</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

{{-- AJAX SCRIPT --}}
<script>

$(document).ready(function(){

    /* WISHLIST TOGGLE */
    $('.wishlistToggle').click(function(e){
        e.preventDefault();
        let button = $(this);
        let icon = button.find('i');
        let productId = button.data('product');

        $.ajax({
            url: "/wishlist/add/" + productId,
            type: "GET",
            success:function(response){
                if(response.status == 'added'){
                    icon.removeClass('bi-heart');
                    icon.addClass('bi-heart-fill text-danger');
                } else {
                    icon.removeClass('bi-heart-fill text-danger');
                    icon.addClass('bi-heart');
                }
                $('#wishlistCount').html(response.count);
                $('#mobileWishlistCount').html(response.count);
            }
        });
    });

});

document.querySelectorAll('.cart-area').forEach(area => {

    let addBtn = area.querySelector('.add-cart-btn');
    let qtyBox = area.querySelector('.qty-box');
    let qtyNumber = area.querySelector('.qty-number');
    let plusBtn = area.querySelector('.qty-plus');
    let minusBtn = area.querySelector('.qty-minus');
    let viewLink = area.querySelector('.btn-view');
    let buyBtn = area.querySelector('.buy-now-btn');
    let productId = addBtn.dataset.product;
    let qty = 1;

    addBtn.addEventListener('click', function(e){
        e.preventDefault();

        fetch("{{ route('cart.add') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ product_id: productId, qty: qty })
        })
        .then(res => res.json())
        .then(data => {
            addBtn.classList.add('d-none');
            qtyBox.classList.remove('d-none');
            if (viewLink) viewLink.classList.add('d-none');
            document.getElementById('cartCount').innerText = data.count;
        });
    });

    plusBtn.addEventListener('click', function(){
        qty++;
        qtyNumber.innerText = qty;
        updateCart(productId, qty);
    });

    minusBtn.addEventListener('click', function(){
        if(qty > 1){
            qty--;
            qtyNumber.innerText = qty;
            updateCart(productId, qty);
        }
    });

    /* BUY NOW — cart me nahi hai to pehle add karo, phir seedha checkout */
    buyBtn.addEventListener('click', function(e){
        e.preventDefault();

        // Add to Cart pehle hi dabaya ja chuka hai -> seedha checkout
        if (addBtn.classList.contains('d-none')) {
            window.location.href = "{{ route('checkout') }}";
            return;
        }

        let original = buyBtn.innerHTML;
        buyBtn.disabled = true;
        buyBtn.innerHTML = 'Please wait...';

        fetch("{{ route('cart.add') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ product_id: productId, qty: 1 })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = "{{ route('checkout') }}";
            } else {
                throw new Error(data.message || 'Error');
            }
        })
        .catch(() => {
            buyBtn.disabled = false;
            buyBtn.innerHTML = original;
            alert('Kuch gadbad hui, dobara try karo');
        });
    });

});

function updateCart(productId, qty)
{
    fetch("{{ route('cart.add') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ product_id: productId, qty: qty })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('cartCount').innerText = data.count;
    });
}

// SORT DROPDOWN — client side sort of visible cards (no full reload)
document.getElementById('sortSelect').addEventListener('change', function(){
    applyProductFilters();
});

/* CIRCULAR THUMBNAILS — main image swap (thumb par cursor ho to hover image hat jaati hai) */
$(document).on('mouseenter', '.img-thumb', function(){
    let card = $(this).closest('.product-card');
    card.addClass('thumb-mode');
    card.find('img.mainProductImg').attr('src', $(this).data('src'));
    card.find('.img-thumb').removeClass('active');
    $(this).addClass('active');
});
$(document).on('mouseleave', '.product-card', function(){
    let card = $(this), first = card.find('.img-thumb').first();
    card.removeClass('thumb-mode');
    if (first.length){
        card.find('img.mainProductImg').attr('src', first.data('src'));
        card.find('.img-thumb').removeClass('active');
        first.addClass('active');
    }
});

/* MOBILE FILTER DRAWER */
function openMobileFilters(){
    document.getElementById('filterSidebar').classList.add('show');
    document.getElementById('filterOverlay').classList.add('show');
}
function closeMobileFilters(){
    document.getElementById('filterSidebar').classList.remove('show');
    document.getElementById('filterOverlay').classList.remove('show');
}

/* PRICE PRESET BUTTONS */
function setPricePreset(btn){
    document.querySelectorAll('.price-preset-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('minPriceInput').value = btn.dataset.min || '';
    document.getElementById('maxPriceInput').value = btn.dataset.max || '';
    applyProductFilters();
}

/* CLEAR ALL FILTERS */
function clearProductFilters(){
    document.querySelectorAll('.categoryFilterCheck').forEach(cb => cb.checked = false);
    document.getElementById('minPriceInput').value = '';
    document.getElementById('maxPriceInput').value = '';
    document.getElementById('onSaleOnly').checked = false;
    document.getElementById('inStockOnly').checked = false;
    document.getElementById('outStockOnly').checked = false;
    document.getElementById('sortSelect').value = 'featured';
    document.querySelectorAll('.price-preset-btn').forEach(b => b.classList.remove('active'));
    document.querySelector('.price-preset-btn[data-min=""]')?.classList.add('active');
    applyProductFilters();
}

/* CORE FILTER + SORT LOGIC */
function applyProductFilters(){
    const grid = document.getElementById('productsGrid');
    const cols = Array.from(grid.querySelectorAll('.productCol'));

    // Server wala original order yaad rakho (pehli baar chalne par DOM order wahi hota hai)
    cols.forEach((col, i) => {
        if (col.dataset.idx === undefined) col.dataset.idx = i;
    });

    const selectedCategories = Array.from(document.querySelectorAll('.categoryFilterCheck:checked')).map(cb => cb.value);
    const minPrice = parseFloat(document.getElementById('minPriceInput').value) || null;
    const maxPrice = parseFloat(document.getElementById('maxPriceInput').value) || null;
    const onSaleOnly = document.getElementById('onSaleOnly').checked;
    const inStockOnly = document.getElementById('inStockOnly').checked;
    const outStockOnly = document.getElementById('outStockOnly').checked;
    const sortValue = document.getElementById('sortSelect').value;

    let visibleCount = 0;
    let activeFilterCount = selectedCategories.length
        + (minPrice !== null || maxPrice !== null ? 1 : 0)
        + (onSaleOnly ? 1 : 0)
        + (inStockOnly ? 1 : 0)
        + (outStockOnly ? 1 : 0);

    cols.forEach(col => {
        const price = parseFloat(col.dataset.price);
        const category = col.dataset.category;
        const isDiscounted = col.dataset.discount === '1';
        const inStock = col.dataset.stock === '1';

        let visible = true;
        if (selectedCategories.length && !selectedCategories.includes(category)) visible = false;
        if (minPrice !== null && price < minPrice) visible = false;
        if (maxPrice !== null && price > maxPrice) visible = false;
        if (onSaleOnly && !isDiscounted) visible = false;
        if (inStockOnly && !inStock) visible = false;
        if (outStockOnly && inStock) visible = false;

        col.style.display = visible ? '' : 'none';
        if (visible) visibleCount++;
    });

    const sorted = cols.slice().sort((a, b) => {
        // 1) in-stock hamesha upar, out-of-stock hamesha neeche
        const stockA = a.dataset.stock === '1' ? 1 : 0;
        const stockB = b.dataset.stock === '1' ? 1 : 0;
        if (stockA !== stockB) return stockB - stockA;

        // 2) phir user ka chuna hua sort
        if (sortValue === 'price_low')  return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
        if (sortValue === 'price_high') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);

        // 3) Featured / Newest: server wala original order
        return a.dataset.idx - b.dataset.idx;
    });
    sorted.forEach(col => grid.appendChild(col));

    const badge = document.getElementById('filterCountBadge');
    if (activeFilterCount > 0) {
        badge.style.display = 'inline-block';
        badge.textContent = activeFilterCount;
    } else {
        badge.style.display = 'none';
    }

    // Bina filter: category ke kul products (server wala total). Filter lage to "X of Y".
    const countEl  = document.getElementById('resultCountText');
    const totalAll = parseInt(countEl.dataset.total) || cols.length;

    countEl.textContent = activeFilterCount > 0
        ? visibleCount + ' of ' + totalAll + ' products'
        : totalAll + ' product' + (totalAll !== 1 ? 's' : '') + ' found';

    document.getElementById('noResultsMsg').classList.toggle('show', visibleCount === 0);
}

document.addEventListener('DOMContentLoaded', applyProductFilters);

</script>

@endsection