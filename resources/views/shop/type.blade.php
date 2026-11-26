@extends('layout.app')

@section('content')
<style>
    .product-card { position: relative; border: 1px solid #f0e5d8; border-radius: 16px; overflow: hidden; transition: box-shadow .2s; }
    .product-card:hover { box-shadow: 0 8px 22px rgba(0,0,0,.08); }
    .product-card .thumb { aspect-ratio: 1 / 1; object-fit: cover; width: 100%; background: #f8f6f2; }
    .product-card .old-price { color: #999; text-decoration: line-through; font-size: .85rem; margin-left: 6px; }
    .product-card .btn { font-size: .85rem; padding: .45rem .5rem; font-weight: 600; }
    .product-card .btn-cart { background: #fff; color: #7a1f2b; border: 1.5px solid #7a1f2b; }
    .product-card .btn-cart:hover { background: #7a1f2b; color: #fff; }
    .product-card .btn-buy { background: #c5a267; color: #fff; border: 1.5px solid #c5a267; }
    .product-card .btn-buy:hover { background: #b28b4c; border-color: #b28b4c; color: #fff; }

    /* ---------- Out of Stock ---------- */
    .product-card.out-of-stock .thumb {
        filter: grayscale(100%);
        opacity: .6;
    }
    .product-card.out-of-stock .card-body {
        opacity: .6;
    }
    .product-card.out-of-stock::after {
        content: 'Out of Stock';
        position: absolute;
        top: 12px;
        left: 12px;
        background: #7a1f2b;
        color: #fff;
        font-size: .75rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 20px;
        pointer-events: none;
    }

    .cart-toast {
        position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%) translateY(20px);
        background: #1e1e2a; color: #fff; padding: 12px 22px; border-radius: 30px;
        opacity: 0; pointer-events: none; transition: all .3s; z-index: 9999; font-size: .95rem;
    }
    .cart-toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }

    /* ---------- Pagination ---------- */
    .custom-pagination { margin-top: 2.5rem; }

    .custom-pagination nav > div.d-sm-flex {
        flex-direction: column;
        justify-content: center !important;
        align-items: center !important;
        gap: 14px;
    }
    .custom-pagination nav p.small {
        margin: 0;
        color: #8a8a96;
        font-size: .9rem;
    }

    .custom-pagination .pagination {
        gap: 8px;
        flex-wrap: wrap;
        justify-content: center;
        margin: 0;
    }
    .custom-pagination .page-link {
        min-width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid #ecdfc8 !important;
        border-radius: 50% !important;
        background: #fff;
        color: #7a1f2b;
        font-weight: 600;
        font-size: .95rem;
        padding: 0 12px;
        box-shadow: none !important;
        transition: all .2s ease;
    }
    .custom-pagination .page-link:hover {
        background: #fbf3e4;
        border-color: #c5a267 !important;
        color: #7a1f2b;
        transform: translateY(-2px);
    }
    .custom-pagination .page-item.active .page-link {
        background: #7a1f2b;
        border-color: #7a1f2b !important;
        color: #fff;
        box-shadow: 0 6px 14px rgba(122, 31, 43, .28) !important;
    }
    .custom-pagination .page-item.disabled .page-link {
        background: #f8f6f2;
        color: #bdb6a8;
        border-color: #f0e9da !important;
    }

    @media (max-width: 576px) {
        .custom-pagination .page-link { min-width: 36px; height: 36px; font-size: .85rem; }
        .custom-pagination .pagination { gap: 5px; }
    }
</style>

<div class="container py-5">
    <h2 class="text-center mb-4 text-capitalize">
        {{ $type === 'gift' ? 'Gift Collection' : $type . "'s Jewellery" }}
    </h2>

    <div class="row">
        @forelse($products as $product)
            @php
                // ---- Image (CartController jaisa: images[0]) ----
                $imgs = $product->images;
                if (is_string($imgs)) { $imgs = json_decode($imgs, true) ?: []; }
                $img = $imgs[0] ?? null;

                if (!$img) {
                    $imgUrl = asset('images/placeholder.png');
                } elseif (\Illuminate\Support\Str::startsWith($img, ['http://', 'https://'])) {
                    $imgUrl = $img;
                } elseif (file_exists(public_path($img))) {
                    $imgUrl = asset($img);
                } else {
                    $imgUrl = asset('storage/' . $img);
                }

                // ---- Price (CartController jaisa) ----
                $hasDiscount = $product->discount_price
                                && $product->discount_price > 0
                                && $product->discount_price < $product->selling_price;
                $finalPrice  = $hasDiscount ? $product->discount_price : $product->selling_price;

                $outOfStock = (int) $product->stock_qty <= 0;
            @endphp

            <div class="col-6 col-md-3 mb-4">
                <div class="card product-card h-100 {{ $outOfStock ? 'out-of-stock' : '' }}">

                    <a href="{{ route('product-view', $product->id) }}" class="text-decoration-none text-dark">
                        <img src="{{ $imgUrl }}" class="card-img-top thumb" alt="{{ $product->name }}" loading="lazy">
                        <div class="card-body text-center pb-2">
                            <h6>{{ $product->name }}</h6>
                            <strong>₹{{ number_format($finalPrice) }}</strong>
                            @if($hasDiscount)
                                <span class="old-price">₹{{ number_format($product->selling_price) }}</span>
                            @endif
                        </div>
                    </a>

                    <div class="card-footer bg-white border-0 pt-0 pb-3 px-3">
                        @if($outOfStock)
                            <button class="btn btn-secondary w-100" disabled>Out of Stock</button>
                        @else
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-cart js-add-cart" data-id="{{ $product->id }}">
                                    <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                                </button>
                                <button type="button" class="btn btn-buy js-buy-now" data-id="{{ $product->id }}">
                                    <i class="fas fa-bolt me-1"></i> Buy Now
                                </button>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        @empty
            <p class="text-center">No products available in this category yet.</p>
        @endforelse
    </div>

    <div class="custom-pagination">
        {{ $products->onEachSide(1)->links() }}
    </div>
</div>

<div class="cart-toast" id="cartToast"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const addUrl      = "{{ route('cart.add') }}";
    const checkoutUrl = "{{ route('checkout') }}";
    const csrf        = "{{ csrf_token() }}";
    const toast       = document.getElementById('cartToast');

    function showToast(msg) {
        toast.textContent = msg;
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 2200);
    }

    async function addToCart(productId, btn) {
        const original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        try {
            const res = await fetch(addUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: JSON.stringify({ product_id: productId, quantity: 1 })
            });

            const data = await res.json();

            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Something went wrong');
            }

            document.querySelectorAll('.cart-count').forEach(el => el.textContent = data.count);

            return true;
        } catch (e) {
            showToast(e.message || 'Could not add to cart');
            return false;
        } finally {
            btn.disabled = false;
            btn.innerHTML = original;
        }
    }

    document.querySelectorAll('.js-add-cart').forEach(btn => {
        btn.addEventListener('click', async function () {
            if (await addToCart(this.dataset.id, this)) {
                showToast('Added to cart ✓');
            }
        });
    });

    document.querySelectorAll('.js-buy-now').forEach(btn => {
        btn.addEventListener('click', async function () {
            if (await addToCart(this.dataset.id, this)) {
                window.location.href = checkoutUrl;
            }
        });
    });
});
</script>
@endsection