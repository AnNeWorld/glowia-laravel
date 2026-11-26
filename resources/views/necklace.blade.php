@extends('layout.app')

@section('content')

<div class="necklace-page">

    <div class="container py-5">

        <div class="product-card">

            <div class="row g-0">

                <!-- IMAGE SECTION -->
                <div class="col-lg-5">

                    <div class="image-section">

                        <span class="tag new">NEW</span>
                        <span class="tag bridal">BRIDAL</span>

                        <!-- MAIN IMAGE -->
                        <div class="main-image-box">

                            <img src="{{ asset('images/n.jpg') }}"
                                 id="mainImg"
                                 alt="Necklace">

                        </div>

                        <!-- THUMBNAILS -->
                        <div class="thumb-wrapper">

                            <div class="thumb-box active"
                                 onclick="changeImg(this, '{{ asset('images/n1.jpg') }}')">
                                <img src="{{ asset('images/n1.jpg') }}" alt="">
                            </div>

                            <div class="thumb-box"
                                 onclick="changeImg(this, '{{ asset('images/n2.jpg') }}')">
                                <img src="{{ asset('images/n2.jpg') }}" alt="">
                            </div>

                            <div class="thumb-box"
                                 onclick="changeImg(this, '{{ asset('images/n4.jpg') }}')">
                                <img src="{{ asset('images/n4.jpg') }}" alt="">
                            </div>

                        </div>

                    </div>

                </div>

                <!-- DETAILS SECTION -->
                <div class="col-lg-7">

                    <div class="detail-section">

                        <div class="brand">
                            Glowia Jewels
                        </div>

                        <h1 class="title">
                            {{ $product->name ?? 'Royal Silver Necklace' }}
                        </h1>

                        <p class="short-desc">
                            {{ $product->short_description ?? 'Luxury handcrafted bridal necklace with elegant finishing and premium shine.' }}
                        </p>

                        <!-- RATING -->
                        <div class="rating-row">

                            <div class="stars">
                                ★★★★★
                            </div>

                            <span class="review">
                                98 Reviews
                            </span>

                            <span class="stock">
                                In Stock
                            </span>

                        </div>

                        <!-- PRICE -->
                        <div class="price-box">

                            <div class="main-price">
                                ₹{{ number_format($product->price ?? 14499) }}
                            </div>

                            <div class="old-price">
                                ₹{{ number_format($product->old_price ?? 18000) }}
                            </div>

                            <div class="off">
                                19% OFF
                            </div>

                        </div>

                        <!-- FEATURES -->
                        <ul class="feature-list">

                            <li>Premium Silver Finish</li>
                            <li>Wedding Collection</li>
                            <li>1 Year Warranty</li>
                            <li>Skin Friendly Material</li>

                        </ul>

                        <!-- QUANTITY -->
                        <form method="POST" action="{{ route('cart.add') }}">

                            @csrf

                            <input type="hidden"
                                   name="product_id"
                                   value="{{ $product->id ?? 1 }}">

                            <div class="qty-title">
                                Quantity
                            </div>

                            <div class="qty-box">

                                <button type="button"
                                        class="qty-btn"
                                        onclick="changeQty(-1)">
                                    -
                                </button>

                                <input type="number"
                                       id="qty"
                                       name="quantity"
                                       value="1"
                                       min="1"
                                       readonly>

                                <button type="button"
                                        class="qty-btn"
                                        onclick="changeQty(1)">
                                    +
                                </button>

                            </div>

                            <!-- BUTTONS -->
                            <button type="submit" class="cart-btn">
                                🛒 Add To Cart
                            </button>

                        </form>

                        <button class="wish-btn">
                            ♡ Add To Wishlist
                        </button>

                        <!-- TRUST -->
                        <div class="trust-row">

                            <div class="trust-item">
                                🚚 Free Delivery
                            </div>

                            <div class="trust-item">
                                🔒 Secure Payment
                            </div>

                            <div class="trust-item">
                                ↩️ Easy Return
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- DESCRIPTION -->
            <div class="description-area">

                <h3>Product Description</h3>

                <p>
                    {{ $product->description ?? 'Premium handcrafted necklace designed for weddings, parties and festive occasions. Elegant detailing with luxury finishing gives a royal bridal appearance.' }}
                </p>

            </div>

        </div>

    </div>

</div>

<style>

body{
    background:#f8f5ef;
    font-family:'Poppins',sans-serif;
}

.product-card{
    background:#fff;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 10px 40px rgba(0,0,0,0.08);
}

.image-section{
    background:#fcfaf5;
    padding:30px 25px;
    position:relative;
    border-right:1px solid #eee3c8;
    display:flex;
    flex-direction:column;
    align-items:center;
}

.tag{
    position:absolute;
    top:18px;
    padding:6px 14px;
    border-radius:30px;
    font-size:11px;
    font-weight:600;
    letter-spacing:1px;
    z-index:2;
}

.new{
    left:18px;
    background:#c79b45;
    color:#fff;
}

.bridal{
    right:18px;
    background:#fff4dc;
    color:#a36d00;
    border:1px solid #e7c97b;
}

.main-image-box{
    width:100%;
    aspect-ratio:1 / 1;
    background:#fff;
    border-radius:20px;
    overflow:hidden;
    display:flex;
    align-items:center;
    justify-content:center;
    border:2px solid #ecdcb0;
    margin-top:10px;
}

.main-image-box img{
    width:100%;
    height:100%;
    object-fit:contain;
    padding:18px;
    transition:transform 0.4s ease;
    display:block;
}

.main-image-box img:hover{
    transform:scale(1.04);
}

.thumb-wrapper{
    display:flex;
    justify-content:center;
    gap:12px;
    margin-top:18px;
    flex-wrap:wrap;
    width:100%;
}

.thumb-box{
    width:75px;
    height:75px;
    border-radius:12px;
    background:#fff;
    border:2px solid #eadfca;
    padding:6px;
    cursor:pointer;
    transition:0.3s;
    flex-shrink:0;
    overflow:hidden;
    display:flex;
    align-items:center;
    justify-content:center;
    box-sizing:border-box;
}

.thumb-box img{
    width:100%;
    height:100%;
    object-fit:contain;
    display:block;
    pointer-events:none;
}

.thumb-box:hover,
.thumb-box.active{
    border-color:#c79b45;
    transform:translateY(-2px);
}

.detail-section{
    padding:35px;
}

.brand{
    color:#c79b45;
    font-size:12px;
    letter-spacing:2px;
    margin-bottom:10px;
    text-transform:uppercase;
}

.title{
    font-size:34px;
    font-weight:700;
    color:#3f2d08;
    margin-bottom:10px;
    line-height:1.3;
}

.short-desc{
    color:#7c6c4b;
    font-size:14px;
    line-height:1.8;
    margin-bottom:20px;
}

.rating-row{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
    margin-bottom:20px;
}

.stars{
    color:#f2b11b;
}

.review,
.stock{
    font-size:12px;
    padding:4px 10px;
    border-radius:30px;
}

.review{
    background:#fff3d8;
    color:#a26a00;
}

.stock{
    background:#e7f8ea;
    color:#1f7a32;
}

.price-box{
    display:flex;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
    background:#fcfaf5;
    border:1px solid #eee0bc;
    border-radius:14px;
    padding:16px;
    margin-bottom:22px;
}

.main-price{
    font-size:32px;
    font-weight:700;
    color:#573d0d;
}

.old-price{
    text-decoration:line-through;
    color:#bca98a;
}

.off{
    background:#e7f8ea;
    color:#187533;
    padding:5px 12px;
    border-radius:20px;
    font-size:12px;
}

.feature-list{
    list-style:none;
    padding:0;
    margin-bottom:25px;
}

.feature-list li{
    padding:9px 0;
    border-bottom:1px dashed #eadfc9;
    color:#5c4721;
    font-size:14px;
}

.feature-list li:last-child{
    border-bottom:none;
}

.qty-title{
    font-size:12px;
    margin-bottom:10px;
    color:#8a6a2f;
    text-transform:uppercase;
    letter-spacing:1px;
}

.qty-box{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:20px;
}

.qty-btn{
    width:40px;
    height:40px;
    border:none;
    border-radius:10px;
    background:#f8f1df;
    cursor:pointer;
    font-size:20px;
}

.qty-box input{
    width:70px;
    height:40px;
    text-align:center;
    border:1px solid #e5d7b8;
    border-radius:10px;
}

.cart-btn{
    width:100%;
    border:none;
    background:linear-gradient(to right,#c79639,#e7c56f);
    color:#fff;
    padding:15px;
    border-radius:12px;
    font-weight:600;
    margin-bottom:12px;
    transition:0.3s;
    cursor:pointer;
}

.cart-btn:hover{
    transform:translateY(-2px);
}

.wish-btn{
    width:100%;
    background:#fff;
    border:1px solid #eadfc9;
    padding:13px;
    border-radius:12px;
    cursor:pointer;
}

.trust-row{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    margin-top:20px;
}

.trust-item{
    background:#fcfaf5;
    border:1px solid #eee0bc;
    padding:8px 12px;
    border-radius:10px;
    font-size:12px;
}

.description-area{
    padding:35px;
    border-top:1px solid #f0e4cb;
    background:#fffdf8;
}

.description-area h3{
    margin-bottom:12px;
    color:#3e2b05;
}

.description-area p{
    color:#6f5d3a;
    line-height:1.9;
}

@media(max-width:768px){

    .image-section{
        border-right:none;
        border-bottom:1px solid #eee3c8;
    }

    .title{
        font-size:28px;
    }

    .detail-section{
        padding:25px 20px;
    }

    .description-area{
        padding:25px 20px;
    }

    .thumb-box{
        width:65px;
        height:65px;
    }

}

</style>

<script>

function changeQty(value){
    let qty = document.getElementById('qty');
    let current = parseInt(qty.value);
    current += value;
    if(current < 1){ current = 1; }
    qty.value = current;
}

function changeImg(el, src){
    document.getElementById('mainImg').src = src;
    document.querySelectorAll('.thumb-box').forEach(box => {
        box.classList.remove('active');
    });
    el.classList.add('active');
}

</script>

@endsection