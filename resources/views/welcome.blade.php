@extends('layout.app')
@section('content')
@php
use Illuminate\Support\Facades\DB;

// ── Cart me abhi kitne items hain (sticky cart bar ke liye) ──
$cartBarQty = \App\Models\CartItem::whereHas('cart', function ($q) {
    $q->where('session_id', session()->getId());
})->sum('qty');

// ── Sabse zyada discount wala product (sirf valid discount_price > 0 wale) ──
$maxDiscountProduct = $products->filter(fn($p) => $p->discount_price > 0 && $p->selling_price > 0 && $p->discount_price < $p->selling_price)
    ->sortByDesc(function($p){
        return (($p->selling_price - $p->discount_price) / $p->selling_price) * 100;
    })->first();

$maxDiscountLabel = null;
if ($maxDiscountProduct && $maxDiscountProduct->selling_price > 0) {
    $percentOff = round((($maxDiscountProduct->selling_price - $maxDiscountProduct->discount_price) / $maxDiscountProduct->selling_price) * 100);
    $maxDiscountLabel = $percentOff . '%';
}
@endphp

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
@import url('https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600;700;800&display=swap');

:root{
    --gold: #C9A66B;
    --gold-dark: #a8824e;
    --gold-light: #f0e4cd;
    --ink: #1d1d1d;
    --cream: #FBF7F0;
    --wine: #7a1637;
    --wine-light: #b5285a;
}

.swiper, .product-card, .section-heading, .filters-wrap, .filters-panel,
.collections-section, .testimonial-section, .feed-section, .dazzle-section,
.collection-banner, .gender-banner-row, .sale-strip, .offer-popup-box,
.offer-corner-badge, #cartToast, .wishlist-toast, .no-results-msg{
    font-family: 'Rubik', sans-serif;
}

.wishlist-toast{
    position: fixed; top: 20px; right: 20px;
    background: #dff5ec; color: #1d5c47;
    padding: 14px 24px; border-radius: 14px; font-weight: 600;
    z-index: 99999; box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    animation: fadeInOut 2.5s ease forwards;
}
@keyframes fadeInOut{
    0%{ opacity:0; transform:translateY(-20px); }
    15%{ opacity:1; transform:translateY(0); }
    85%{ opacity:1; transform:translateY(0); }
    100%{ opacity:0; transform:translateY(-20px); }
}
#cartToast{
    position:fixed; top:20px; right:20px;
    background:#111; color:#fff; padding:14px 22px; border-radius:12px;
    z-index:9999; opacity:0; visibility:hidden; transform:translateY(-20px);
    transition:0.3s; font-weight:600; box-shadow:0 8px 20px rgba(0,0,0,0.2);
}
#cartToast.show{ opacity:1; visibility:visible; transform:translateY(0); }

/* ══════════════════════════════════════════
   MAIN HERO SLIDER
══════════════════════════════════════════ */
.mySwiper{ width: 100%; }
.mySwiper .swiper-slide{ overflow: hidden; }
.mySwiper .swiper-slide img,
.mySwiper .swiper-slide video{
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    object-position: center center;
}
@media (max-width: 991.98px){
    .mySwiper .swiper-slide{ height: 360px; }
}
@media (max-width: 576px){
    .mySwiper .swiper-slide{ height: 220px; }
}
.mySwiper .swiper-pagination-bullet-active{ opacity: 1; background: var(--gold); }
.mySwiper .swiper-button-prev,
.mySwiper .swiper-button-next{
    width: 40px; height: 40px; border-radius: 50%;
    background: rgba(255,255,255,0.9);
    color: var(--ink);
    box-shadow: 0 4px 14px rgba(0,0,0,0.18);
    transition: background 0.2s, transform 0.2s;
}
.mySwiper .swiper-button-prev:hover,
.mySwiper .swiper-button-next:hover{ background: #fff; transform: scale(1.06); }
.mySwiper .swiper-button-prev::after,
.mySwiper .swiper-button-next::after{ font-size: 16px; font-weight: 700; }
@media (max-width: 576px){
    .mySwiper .swiper-button-prev,
    .mySwiper .swiper-button-next{ width: 30px; height: 30px; }
    .mySwiper .swiper-button-prev::after,
    .mySwiper .swiper-button-next::after{ font-size: 12px; }
}

/* ══════════════════════════════════════════
   PREMIUM PRODUCT CARD
══════════════════════════════════════════ */
.product-card{
    position: relative; background: #fff; border-radius: 20px; overflow: hidden;
    border: 1px solid #eee2cf; box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.product-card:hover{
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(201,166,107,0.28);
    border-color: var(--gold);
}

/* ✅ Fixed 4:5 frame — saari cards ki height barabar */
.product-card .img-frame{
    position: relative;
    display: block;
    overflow: hidden;
    background: #fff;
    cursor: pointer;
    aspect-ratio: 4 / 5;
}

/* ✅ IMAGE KABHI CUT NAHI HOGI — contain = poori image dikhegi */
.product-card .img-frame > img.mainProductImg,
.product-card .img-frame > img.hoverProductImg{
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    display: block;
    background: #fff;
    transition: opacity 0.2s ease;
}
.product-card .img-frame > img.hoverProductImg{
    opacity: 0;
    z-index: 1;
}
/* ✅ Cursor aate hi dusri image (zoom hata diya taaki cut na ho) */
.product-card .img-frame:hover > img.hoverProductImg{ opacity: 1; }

.discount-ribbon{
    position: absolute; top: 18px; left: -38px;
    background: linear-gradient(135deg, #e94057, #c81e3a);
    color: #fff; font-family: 'Rubik', sans-serif;
    font-size: 0.72rem; font-weight: 700; letter-spacing: 0.04em;
    padding: 5px 46px; transform: rotate(-45deg);
    box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 5;
}

.wishlist-icon{ position: absolute; top: 14px; right: 14px; z-index: 5; }
.wishlist-btn{
    width: 38px; height: 38px; background: rgba(255,255,255,0.92);
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    border: none; cursor: pointer; box-shadow: 0 3px 8px rgba(0,0,0,0.18);
    transition: all 0.25s; text-decoration: none; color: var(--ink);
}
.wishlist-btn:hover{ background: var(--gold); color: #fff; transform: scale(1.08); }

.card-body{ padding: 18px 18px 20px; font-family: 'Rubik', sans-serif; }

/* ✅ Title ab 2 line tak dikhega, "NECK..." nahi katega */
.card-title{
    font-family: 'Rubik', sans-serif; font-weight: 500; font-size: 1.02rem;
    color: var(--ink); margin: 0 0 6px; line-height: 1.3;
    white-space: normal;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.6em;
    cursor: pointer;
}
.card-subline{
    font-family: 'Rubik', sans-serif; font-size: 0.7rem; color: #a8967a;
    letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 8px;
}

.card-rating-row{ display: flex; align-items: center; gap: 6px; margin-bottom: 10px; font-family: 'Rubik', sans-serif; }
.card-rating-stars{ color: var(--gold-dark); font-size: 0.8rem; letter-spacing: 1px; }
.card-rating-count{ font-size: 0.75rem; color: #999; }

.price-row{ display: flex; align-items: baseline; gap: 10px; margin-bottom: 14px; flex-wrap: wrap; }
.price{ font-family: 'Rubik', sans-serif; font-weight: 600; font-size: 1.15rem; color: var(--ink); }
.price-new{ color: #b5192f; }
.price-strike{ font-size: 0.82rem; color: #b6b6b6; text-decoration: line-through; font-family: 'Rubik', sans-serif; }

.card-btn-group{ display: flex; align-items: stretch; gap: 8px; margin-top: 4px; }
.btn-cart{
    flex: 1 1 auto; min-width: 0;
    background: linear-gradient(135deg, #2a2a2a, var(--ink));
    color: #fff; font-family: 'Rubik', sans-serif;
    font-size: 0.78rem; font-weight: 500; letter-spacing: 0.06em;
    text-transform: uppercase; white-space: nowrap;
    padding: 0 12px; height: 44px; border: none; border-radius: 12px;
    box-shadow: 0 6px 14px rgba(0,0,0,0.16);
    transition: background 0.25s, transform 0.2s, box-shadow 0.25s;
    display: inline-flex; align-items: center; justify-content: center; gap: 7px; cursor: pointer;
}
.btn-cart:hover{
    background: linear-gradient(135deg, var(--gold), var(--gold-dark));
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(168,130,78,0.38);
}
.btn-cart:active{ transform: translateY(0); }
.btn-cart i{ font-size: 1.05rem; flex-shrink: 0; }
.btn-cart.added,
.btn-cart.added:hover{
    background: linear-gradient(135deg, #22a45b, #1d8a4a);
    box-shadow: 0 6px 14px rgba(29,138,74,0.35);
}

.btn-view{
    flex: 0 0 44px; width: 44px; height: 44px;
    background: #fff; color: var(--ink);
    border: 1.5px solid var(--gold); border-radius: 12px;
    text-decoration: none; transition: all 0.25s;
    display: inline-flex; align-items: center; justify-content: center; padding: 0;
}
.btn-view:hover{ background: var(--gold); color: #fff; transform: translateY(-2px); }
.btn-view i{ font-size: 1.1rem; }

/* ---------- BUY NOW ---------- */
.card-btn-group{ flex-wrap: wrap; }
.btn-buy{
    flex: 1 0 100%;
    background: linear-gradient(135deg, var(--wine), var(--wine-light));
    color: #fff; font-family: 'Rubik', sans-serif;
    font-size: 0.78rem; font-weight: 500; letter-spacing: 0.06em;
    text-transform: uppercase; white-space: nowrap;
    height: 44px; border: none; border-radius: 12px;
    box-shadow: 0 6px 14px rgba(122,22,55,0.25);
    transition: transform 0.2s, box-shadow 0.25s, opacity 0.2s;
    display: inline-flex; align-items: center; justify-content: center; gap: 7px; cursor: pointer;
}
.btn-buy:hover{ transform: translateY(-2px); box-shadow: 0 10px 20px rgba(122,22,55,0.38); }
.btn-buy:disabled{ opacity: .7; cursor: wait; transform: none; }
.btn-buy i{ font-size: 1.05rem; }

@media (max-width: 576px){
    .card-body{ padding: 12px 12px 14px; }
    .card-title{ font-size: 0.92rem; }
    .price{ font-size: 1rem; }
    .btn-cart{ font-size: 0.68rem; letter-spacing: 0.03em; padding: 0 8px; height: 40px; gap: 5px; border-radius: 10px; }
    .btn-cart i{ font-size: 0.95rem; }
    .btn-view{ flex: 0 0 40px; width: 40px; height: 40px; border-radius: 10px; }
    .btn-buy{ height: 40px; font-size: 0.68rem; border-radius: 10px; }
}

/* ══════════════════════════════════════════
   HOVER PE CIRCULAR IMAGE THUMBNAILS (multi image)
══════════════════════════════════════════ */
.img-thumbs{
    position: absolute;
    bottom: 10px; left: 10px;
    display: flex; gap: 6px;
    opacity: 0; transform: translateY(8px);
    transition: opacity 0.25s ease, transform 0.25s ease;
    z-index: 6;
    max-width: calc(100% - 20px);
    overflow-x: auto;
    scrollbar-width: none;
}
.img-thumbs::-webkit-scrollbar{ display: none; }
.product-card:hover .img-thumbs{ opacity: 1; transform: translateY(0); }
.img-thumb{
    width: 30px; height: 30px;
    border-radius: 50%; overflow: hidden;
    border: 2px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    cursor: pointer; flex-shrink: 0;
    background: #fff;
    transition: transform 0.15s ease, border-color 0.15s ease;
}
.img-thumb img{ width: 100%; height: 100%; object-fit: cover; display: block; }
.img-thumb:hover{ transform: scale(1.15); }
.img-thumb.active{ border-color: var(--gold); }

/* Thumb par cursor ho to auto hover-image hat jaye, thumb wali image dikhe */
.product-card.thumb-mode .img-frame > img.hoverProductImg{ opacity: 0 !important; }

/* ══════════════════════════════════════════
   OUT OF STOCK
══════════════════════════════════════════ */
.product-card.is-out .img-frame > img{ filter: grayscale(1) brightness(1.08); }  /* opacity nahi — warna 2 image overlap dikhti hain */
.product-card.is-out .price{ color: #999; }
.out-of-stock-tag{
    position: absolute; top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(29,29,29,.88); color: #fff;
    font-family: 'Rubik', sans-serif; font-size: .78rem; font-weight: 600;
    letter-spacing: .12em; text-transform: uppercase;
    padding: 8px 18px; border-radius: 30px; z-index: 6;
    white-space: nowrap; pointer-events: none;
}
.btn-cart.btn-out{
    flex: 1 1 auto; min-width: 0; height: 44px;
    background: #e9e9e9; color: #888; border: none; border-radius: 12px;
    font-family: 'Rubik', sans-serif; font-size: .78rem; font-weight: 500;
    letter-spacing: .06em; text-transform: uppercase; white-space: nowrap;
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    cursor: not-allowed; box-shadow: none;
}
.btn-cart.btn-out:hover{ background: #e9e9e9; transform: none; box-shadow: none; }
@media (max-width: 576px){
    .btn-cart.btn-out{ height: 40px; font-size: .68rem; border-radius: 10px; }
    .out-of-stock-tag{ font-size: .65rem; padding: 6px 12px; }
}

.section-heading{ text-align: center; margin-bottom: 2rem; position: relative; width: 100%; }
.section-heading h2{
    font-family: 'Rubik', sans-serif; font-weight: 600; color: var(--ink);
    font-size: 26px; text-transform: uppercase; letter-spacing: 2px;
    display: inline-block; margin: 0; position: relative; padding-bottom: 8px;
}
.section-heading h2::after{
    content: ''; display: block; width: 50px; height: 2px;
    background: var(--gold); margin: 8px auto 0 auto; border-radius: 2px;
}
.section-heading h2::before{ content: ''; display: none; width: 40px; height: 1px; background: var(--gold); }

/* ══════════════════════════════════════════
   FESTIVE BLINKING SALE STRIP
══════════════════════════════════════════ */
.sale-strip{
    background: linear-gradient(90deg, #7a1128, #b5192f, #7a1128);
    background-size: 200% 100%; animation: stripShift 6s ease infinite;
    color: #fff; padding: 12px 0; overflow: hidden; white-space: nowrap;
    position: relative; margin: 1.5rem 0; border-radius: 10px;
    box-shadow: 0 4px 16px rgba(181,25,47,0.3);
}
@keyframes stripShift{ 0%,100%{ background-position: 0% 50%; } 50%{ background-position: 100% 50%; } }
.sale-strip-track{ display: inline-block; padding-left: 100%; animation: scrollStrip 16s linear infinite; }
@keyframes scrollStrip{ 0%{ transform: translateX(0); } 100%{ transform: translateX(-100%); } }
.sale-strip span{ font-family: 'Rubik', sans-serif; font-weight: 600; font-size: 0.95rem; letter-spacing: 0.03em; margin-right: 3rem; }
.blink-badge{
    display: inline-block; background: #fff; color: #b5192f; font-weight: 800;
    padding: 2px 10px; border-radius: 20px; margin: 0 6px; animation: blinkBadge 1s ease-in-out infinite;
}
@keyframes blinkBadge{ 0%,100%{ opacity: 1; transform: scale(1); } 50%{ opacity: 0.55; transform: scale(1.06); } }

/* ══════════════════════════════════════════
   FESTIVE OFFER POPUP
══════════════════════════════════════════ */
.offer-popup-overlay{
    display: none; position: fixed; inset: 0; background: rgba(20,10,5,0.65);
    z-index: 100000; align-items: center; justify-content: center; padding: 1rem;
}
.offer-popup-overlay.show{ display: flex; }
.offer-popup-box{
    position: relative; width: 100%; max-width: 380px;
    background: linear-gradient(160deg, #fffaf0, #fbf1dc);
    border: 3px solid var(--gold); border-radius: 20px;
    padding: 2.2rem 1.6rem 1.8rem; text-align: center;
    box-shadow: 0 25px 60px rgba(0,0,0,0.4);
    animation: popupPop 0.45s cubic-bezier(.2,1.3,.4,1); overflow: hidden;
}
@keyframes popupPop{ 0%{ transform: scale(0.7); opacity: 0; } 100%{ transform: scale(1); opacity: 1; } }
.offer-popup-box::before{
    content: ''; position: absolute; inset: 0;
    background:
      radial-gradient(circle at 10% 10%, rgba(201,166,107,0.25), transparent 40%),
      radial-gradient(circle at 90% 90%, rgba(201,166,107,0.25), transparent 40%);
    pointer-events: none;
}
.offer-popup-close{
    position: absolute; top: 12px; right: 14px; background: none; border: none;
    font-size: 1.4rem; color: #999; cursor: pointer; line-height: 1; z-index: 2;
}
.offer-popup-close:hover{ color: var(--ink); }
.offer-popup-tag{
    font-family: 'Rubik', sans-serif; font-size: 0.7rem; font-weight: 700;
    letter-spacing: 0.15em; color: var(--gold-dark); text-transform: uppercase;
    margin-bottom: 0.4rem; position: relative; z-index: 2;
}
.offer-popup-percent{
    font-family: 'Rubik', sans-serif; font-weight: 700; font-size: 3.2rem;
    color: #b5192f; line-height: 1; margin: 0.3rem 0; position: relative; z-index: 2;
    animation: blinkBadge 1.4s ease-in-out infinite;
}
.offer-popup-percent span{ font-size: 1.6rem; }
.offer-popup-title{
    font-family: 'Rubik', sans-serif; font-weight: 600; font-size: 1.2rem;
    color: var(--ink); margin-bottom: 0.3rem; position: relative; z-index: 2;
}
.offer-popup-sub{
    font-family: 'Rubik', sans-serif; font-size: 0.8rem; color: #666;
    margin-bottom: 1.2rem; position: relative; z-index: 2;
}
.offer-popup-btn{
    display: inline-block; background: var(--ink); color: #fff !important;
    font-family: 'Rubik', sans-serif; font-weight: 500; font-size: 0.85rem;
    padding: 11px 28px; border-radius: 30px; text-decoration: none;
    position: relative; z-index: 2; transition: background 0.2s;
}
.offer-popup-btn:hover{ background: var(--gold-dark); }

/* ══════════════════════════════════════════
   MEN'S / WOMEN'S BANNER
══════════════════════════════════════════ */
.gender-banner-row{ display: flex; gap: 1.2rem; margin: 2.2rem 0; }
.gender-banner-tile{
    position: relative; flex: 1; min-height: 240px;
    aspect-ratio: 4 / 3;
    border-radius: 18px; overflow: hidden; display: block;
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    cursor: pointer;
    text-decoration: none;
}
.gender-banner-tile img{
    width: 100%; height: 100%; object-fit: cover; object-position: top center;
    position: absolute; inset: 0; transition: transform 0.5s ease;
}
.gender-banner-tile:hover img{ transform: scale(1.06); }
.gender-banner-tile-overlay{
    position: absolute; inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0) 40%, rgba(0,0,0,0.6) 100%);
    display: flex; flex-direction: column; justify-content: flex-end;
    padding: 1.5rem; z-index: 2;
}
.gender-banner-tile-title{
    font-family: 'Rubik', sans-serif; font-weight: 600;
    font-size: clamp(1.3rem, 3vw, 1.8rem); color: #fff; margin-bottom: 0.7rem;
}
.gender-banner-tile-btn{
    display: inline-block; background: #fff; color: var(--ink) !important;
    font-family: 'Rubik', sans-serif; font-weight: 600; font-size: 0.75rem;
    letter-spacing: 0.08em; text-transform: uppercase;
    padding: 9px 24px; border-radius: 30px; width: fit-content;
    text-decoration: none; transition: all 0.2s;
}
.gender-banner-tile:hover .gender-banner-tile-btn{ background: var(--gold); color: #fff !important; }
@media (max-width: 576px){
    .gender-banner-row{ flex-direction: column; }
    .gender-banner-tile{ min-height: 180px; aspect-ratio: 16 / 10; }
}

/* ══════════════════════════════════════════
   PROMO BANNER
══════════════════════════════════════════ */
.promo-banner{ margin: 2.2rem 0; border-radius: 18px; overflow: hidden; box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
.promo-banner img{ width: 100%; height: auto; display: block; }
.promo-banner .swiper-pagination-bullet-active{ background: var(--gold); }

/* ══════════════════════════════════════════
   COLLECTION SPOTLIGHT BANNER
══════════════════════════════════════════ */
.collection-banner{
    position: relative; display: flex; align-items: center; justify-content: space-between;
    min-height: 260px; border-radius: 18px; overflow: hidden; margin: 2.5rem 0;
    background: linear-gradient(115deg, var(--wine) 0%, var(--wine-light) 55%, var(--wine) 100%);
    box-shadow: 0 18px 40px rgba(122,22,55,0.28); padding: 2.2rem 2.5rem;
}
.collection-banner::after{
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(circle at 15% 20%, rgba(255,255,255,0.10), transparent 45%);
    pointer-events: none;
}
.collection-banner-text{ position: relative; z-index: 2; color: #fff; max-width: 45%; }
.collection-banner-eyebrow{
    font-family: 'Rubik', sans-serif; font-weight: 400;
    font-size: clamp(1.1rem, 2.6vw, 1.6rem); line-height: 1.2; margin-bottom: 0.3rem; opacity: 0.95;
}
.collection-banner-title{
    font-family: 'Rubik', sans-serif; font-weight: 600;
    font-size: clamp(1.6rem, 3.6vw, 2.4rem); line-height: 1.15; margin-bottom: 1.3rem;
}
.collection-banner-btn{
    display: inline-block; background: #fff; color: var(--wine) !important;
    font-family: 'Rubik', sans-serif; font-weight: 600; font-size: 0.78rem;
    letter-spacing: 0.1em; padding: 11px 30px; border-radius: 30px;
    text-decoration: none; transition: all 0.2s;
}
.collection-banner-btn:hover{ background: var(--gold-light); transform: translateY(-2px); }
.collection-banner-img-wrap{
    position: absolute; right: 0; bottom: 0; top: 0; width: 52%; z-index: 1;
    -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 18%);
    mask-image: linear-gradient(to right, transparent 0%, #000 18%);
}
.collection-banner-img-wrap img{ width: 100%; height: 100%; object-fit: cover; }
@media (max-width: 768px){
    .collection-banner{ min-height: 200px; padding: 1.4rem 1.4rem; }
    .collection-banner-text{ max-width: 62%; }
    .collection-banner-img-wrap{ width: 46%; }
}
@media (max-width: 480px){
    .collection-banner{ min-height: 170px; }
    .collection-banner-text{ max-width: 100%; }
    .collection-banner-img-wrap{ width: 38%; opacity: 0.55; }
}

/* ══════════════════════════════════════════
   FESTIVAL OFFER CARDS
══════════════════════════════════════════ */
.fest-section{ margin: 2.4rem 0 1rem; font-family: 'Rubik', sans-serif; }
.fest-card{
    display: flex; flex-direction: column; height: 100%;
    background: #fff; border: 1px solid #eee2cf; border-radius: 14px; overflow: hidden;
    box-shadow: 0 4px 14px rgba(0,0,0,.07);
    transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
}
.fest-card:hover{ transform: translateY(-4px); box-shadow: 0 14px 28px rgba(201,166,107,.3); border-color: var(--gold); }
.fest-img{ position: relative; width: 100%; background: var(--cream); line-height: 0; }
.fest-img img{ position: static; display: block; width: 100%; height: auto; }
.fest-tag{
    position: absolute; top: 8px; left: 8px; z-index: 2;
    background: linear-gradient(135deg, #e94057, #c81e3a); color: #fff;
    font-size: .56rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
    padding: 3px 9px; border-radius: 30px; box-shadow: 0 3px 8px rgba(0,0,0,.25);
    line-height: 1.4; max-width: calc(100% - 16px);
    overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}
.fest-coupon{
    position: absolute; left: 8px; right: 8px; bottom: 8px; z-index: 3;
    display: flex; align-items: center; justify-content: space-between; gap: 6px;
    border: 1.5px dashed var(--gold);
    background: rgba(255,255,255,.93);
    -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px);
    border-radius: 9px; padding: 4px 4px 4px 9px; line-height: 1.3;
    box-shadow: 0 4px 12px rgba(0,0,0,.22);
}
.fest-coupon-code{ font-weight: 700; letter-spacing: .08em; color: var(--gold-dark); font-size: .74rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.fest-copy{
    flex-shrink: 0; background: var(--ink); color: #fff; border: none; cursor: pointer;
    font-family: 'Rubik', sans-serif; font-size: .58rem; font-weight: 500; letter-spacing: .04em; text-transform: uppercase;
    padding: 5px 8px; border-radius: 7px; display: inline-flex; align-items: center; gap: 3px; transition: background .2s;
}
.fest-copy i{ font-size: .75rem; }
.fest-copy:hover{ background: var(--gold-dark); }
.fest-copy.copied{ background: #22a45b; }
.fest-body{ padding: 10px 12px 12px; display: flex; flex-direction: column; gap: 3px; min-width: 0; flex: 1; }
.fest-title{
    font-weight: 600; font-size: .86rem; color: var(--ink); line-height: 1.3; margin: 0;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.fest-valid{ font-size: .65rem; color: #8a7a5e; display: flex; align-items: center; gap: 4px; margin-bottom: 8px; }
.fest-btn{
    margin-top: auto; align-self: flex-start;
    background: var(--ink); color: #fff !important; text-decoration: none;
    font-size: .64rem; font-weight: 500; letter-spacing: .06em; text-transform: uppercase;
    padding: 7px 16px; border-radius: 30px; transition: background .2s, transform .2s;
}
.fest-btn:hover{ background: var(--gold-dark); transform: translateY(-2px); }
@media (max-width: 576px){
    .fest-tag{ font-size: .5rem; padding: 3px 7px; top: 6px; left: 6px; }
    .fest-coupon{ left: 5px; right: 5px; bottom: 5px; padding: 3px 3px 3px 7px; }
    .fest-coupon-code{ font-size: .64rem; letter-spacing: .05em; }
    .fest-copy{ font-size: .5rem; padding: 4px 6px; }
    .fest-copy i{ display: none; }
    .fest-body{ padding: 8px 10px 10px; }
    .fest-title{ font-size: .78rem; }
    .fest-valid{ font-size: .6rem; }
    .fest-btn{ font-size: .58rem; padding: 6px 13px; }
}
.festSwiper{ padding: 4px 2px 38px; position: relative; }
.festSwiper .swiper-slide{ height: auto; }
.festSwiper .swiper-pagination-bullet-active{ background: var(--gold); }
.festSwiper .swiper-button-prev,
.festSwiper .swiper-button-next{
    width: 34px; height: 34px; border-radius: 50%;
    background: rgba(255,255,255,.95); color: var(--ink);
    box-shadow: 0 4px 12px rgba(0,0,0,.2); top: 38%;
}
.festSwiper .swiper-button-prev::after,
.festSwiper .swiper-button-next::after{ font-size: 13px; font-weight: 700; }
.festSwiper .swiper-button-disabled{ opacity: 0; pointer-events: none; }
@media (max-width: 576px){
    .festSwiper .swiper-button-prev,
    .festSwiper .swiper-button-next{ display: none; }
}

/* ══════════════════════════════════════════
   FILTER BAR
══════════════════════════════════════════ */
.filters-wrap{
    display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
    gap: 0.8rem; background: #fff; border: 1px solid #eee2cf; border-radius: 14px;
    padding: 14px 18px; margin-bottom: 1.4rem; box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    font-family: 'Rubik', sans-serif;
}
.filters-left{ display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.filter-toggle-btn{
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--ink); color: #fff; border: none;
    padding: 9px 16px; border-radius: 30px;
    font-family: 'Rubik', sans-serif; font-size: 0.8rem; font-weight: 500; cursor: pointer;
    transition: background 0.2s;
}
.filter-toggle-btn:hover{ background: var(--gold-dark); }
.filter-count-badge{
    background: #b5192f; color: #fff; font-size: 0.65rem; font-weight: 700;
    border-radius: 20px; padding: 1px 7px; margin-left: 2px;
}
.result-count-text{ font-size: 0.8rem; color: #777; }
.sort-select{
    border: 1px solid #ddd; border-radius: 30px; padding: 8px 16px;
    font-family: 'Rubik', sans-serif; font-size: 0.8rem; font-weight: 400;
    color: var(--ink); background: #fff; cursor: pointer; outline: none;
}
.sort-select:focus{ border-color: var(--gold); }
.filters-panel{
    display: none; background: #fff; border: 1px solid #eee2cf; border-radius: 14px;
    padding: 20px; margin-bottom: 1.4rem; box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    font-family: 'Rubik', sans-serif;
}
.filters-panel.show{ display: block; }
.filters-grid{ display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.6rem; }
.filter-group-title{
    font-family: 'Rubik', sans-serif; font-weight: 600; font-size: 0.95rem;
    color: var(--ink); margin-bottom: 10px; padding-bottom: 6px; border-bottom: 2px solid var(--gold-light);
}
.filter-checkbox-row{ display: flex; align-items: center; gap: 8px; margin-bottom: 8px; font-size: 0.82rem; color: #444; cursor: pointer; }
.filter-checkbox-row input{ accent-color: var(--gold-dark); width: 15px; height: 15px; cursor: pointer; }
.price-range-inputs{ display: flex; align-items: center; gap: 8px; }
.price-range-inputs input{
    width: 100%; border: 1px solid #ddd; border-radius: 8px;
    padding: 7px 10px; font-family: 'Rubik', sans-serif; font-size: 0.8rem; outline: none;
}
.price-range-inputs input:focus{ border-color: var(--gold); }
.price-preset-btn{
    display: block; width: 100%; text-align: left; background: none; border: none; padding: 6px 0;
    font-family: 'Rubik', sans-serif; font-size: 0.82rem; color: #444; cursor: pointer; transition: color 0.15s;
}
.price-preset-btn:hover, .price-preset-btn.active{ color: var(--gold-dark); font-weight: 600; }
.filters-actions{
    display: flex; justify-content: flex-end; gap: 10px;
    margin-top: 1.2rem; padding-top: 1rem; border-top: 1px solid #f0e4cd;
}
.btn-clear-filters{
    background: none; border: 1px solid #ccc; color: #666; font-family: 'Rubik', sans-serif;
    padding: 8px 18px; border-radius: 30px; font-size: 0.8rem; font-weight: 500; cursor: pointer;
}
.btn-clear-filters:hover{ border-color: #999; color: var(--ink); }
.btn-apply-filters{
    background: var(--ink); color: #fff; border: none; font-family: 'Rubik', sans-serif;
    padding: 8px 20px; border-radius: 30px; font-size: 0.8rem; font-weight: 500; cursor: pointer;
}
.btn-apply-filters:hover{ background: var(--gold-dark); }
.no-results-msg{ text-align: center; padding: 3rem 1rem; font-family: 'Rubik', sans-serif; color: #999; display: none; }
.no-results-msg.show{ display: block; }

/* ══════════════════════════════════════════
   ADD TO CART "FLY" ANIMATION
══════════════════════════════════════════ */
.fly-cart-clone{
    position: fixed; z-index: 999999; border-radius: 50%; object-fit: cover;
    pointer-events: none; box-shadow: 0 6px 20px rgba(0,0,0,0.35);
    transition: left 0.8s cubic-bezier(.5,-0.4,.4,1.4), top 0.8s cubic-bezier(.5,-0.4,.4,1.4),
                width 0.8s ease, height 0.8s ease, opacity 0.8s ease;
}
#cartCount.cart-bump, .cart-bump{ animation: cartBump 0.4s ease; }
@keyframes cartBump{ 0%{ transform: scale(1); } 50%{ transform: scale(1.5); } 100%{ transform: scale(1); } }

/* ══════════════════════════════════════════
   FLOATING "EXTRA % OFF" CORNER BADGE
══════════════════════════════════════════ */
.offer-corner-badge{
    position: fixed; left: 18px; bottom: 22px; z-index: 9997;
    width: 82px; text-align: center; cursor: pointer;
    background: #1fb8a8; color: #fff; border-radius: 14px; padding: 10px 8px 8px;
    font-family: 'Rubik', sans-serif; box-shadow: 0 12px 28px rgba(0,0,0,0.25);
    transition: transform 0.2s;
}
.offer-corner-badge:hover{ transform: translateY(-3px); }
.offer-corner-badge .oc-label{ font-size: 0.6rem; font-weight: 500; letter-spacing: 0.02em; opacity: 0.9; }
.offer-corner-badge .oc-percent{ font-size: 1.5rem; font-weight: 700; line-height: 1.1; margin: 2px 0; }
.offer-corner-badge .oc-sub{ font-size: 0.6rem; font-weight: 700; margin-bottom: 6px; }
.offer-corner-badge .oc-claim{
    display: inline-block; background: #fff; color: #158577 !important;
    font-size: 0.58rem; font-weight: 600; letter-spacing: 0.02em; border-radius: 20px; padding: 3px 8px;
}
@media (max-width: 991.98px){
    .offer-corner-badge{
        bottom: calc(66px + env(safe-area-inset-bottom, 0px) + 10px);
        left: 10px; width: 62px; padding: 7px 5px 5px;
    }
    .offer-corner-badge .oc-label{ font-size: 0.52rem; }
    .offer-corner-badge .oc-percent{ font-size: 1.05rem; margin: 1px 0; }
    .offer-corner-badge .oc-sub{ font-size: 0.52rem; margin-bottom: 4px; }
    .offer-corner-badge .oc-claim{ font-size: 0.48rem; padding: 2px 6px; }
}
@media (max-width: 380px){
    .offer-corner-badge{ width: 54px; left: 8px; padding: 6px 4px 4px; }
}

/* ══════════════════════════════════════════
   COLLECTIONS YOU'LL LOVE
══════════════════════════════════════════ */
.collections-section{ background: #0b0b10; color: #fff; padding: 4rem 0 4.5rem; text-align: center; overflow: hidden; }
.collections-section h2{
    font-family: 'Rubik', sans-serif; font-weight: 600;
    font-size: clamp(1.5rem, 3vw, 2.1rem); margin-bottom: 0.5rem;
}
.collections-section .collections-sub{ font-family: 'Rubik', sans-serif; color: #b9b9b9; font-size: 0.9rem; margin-bottom: 2.6rem; }
.collections-nav-wrap{ position: relative; padding: 0 6px; }
.collections-track{
    display: flex; gap: 1.2rem; overflow-x: auto; scroll-behavior: smooth;
    padding: 0 8px 10px; scrollbar-width: none;
    scroll-snap-type: x mandatory; scroll-padding-left: 8px;
}
.collections-track::-webkit-scrollbar{ display: none; }
.collection-card{ position: relative; flex: 0 0 210px; height: 400px; border-radius: 16px; overflow: hidden; scroll-snap-align: start; }
.collection-card img{ width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
.collection-card:hover img{ transform: scale(1.05); }
.collection-card-overlay{
    position: absolute; inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0) 45%, rgba(0,0,0,0.78) 100%);
    display: flex; flex-direction: column; justify-content: flex-end; padding: 1.3rem; text-align: left;
}
.collection-card-title{ font-family: 'Rubik', sans-serif; font-weight: 600; font-size: 1.3rem; color: #fff; margin-bottom: 4px; }
.collection-card-sub{ font-family: 'Rubik', sans-serif; font-size: 0.72rem; color: #e7d9c2; letter-spacing: 0.03em; }
.collections-nav-btn{
    position: absolute; top: 45%; transform: translateY(-50%);
    width: 42px; height: 42px; border-radius: 50%;
    background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.35);
    color: #fff; display: flex; align-items: center; justify-content: center;
    cursor: pointer; z-index: 5; transition: background 0.2s;
}
.collections-nav-btn:hover{ background: rgba(255,255,255,0.2); }
.collections-nav-prev{ left: 0; }
.collections-nav-next{ right: 0; }
.collections-shop-btn{
    margin-top: 2.4rem; display: inline-block; background: #fff; color: #111 !important;
    font-family: 'Rubik', sans-serif; font-weight: 600; font-size: 0.85rem;
    letter-spacing: 0.06em; padding: 12px 34px; border-radius: 30px; text-decoration: none; transition: all 0.2s;
}
.collections-shop-btn:hover{ background: var(--gold); color: #fff !important; }

/* ══════════════════════════════════════════
   TESTIMONIALS
══════════════════════════════════════════ */
.testimonial-section{ background: #ffffff; color: #212529; padding: 4rem 0 4.5rem; overflow: hidden; }
.testimonial-head{ text-align: center; margin-bottom: 2.4rem; }
.testimonial-head h2{
    font-family: 'Rubik', sans-serif; font-weight: 700;
    font-size: clamp(1.6rem, 3.4vw, 2.4rem); line-height: 1.2; margin: 0 0 .6rem;
}
.testimonial-summary{ display: inline-flex; align-items: center; gap: 8px; font-family: 'Rubik', sans-serif; font-size: .9rem; color: #c9c9c9; }
.testimonial-summary b{ color: var(--gold); font-size: 1.1rem; }
.testimonial-summary i{ color: var(--gold); }
.testimonialSwiper{ padding: 6px 4px 46px; }
.testimonialSwiper .swiper-slide{ height: auto; }
.testimonial-card{
    height: 100%; background: #fff; color: #222; border-radius: 16px; padding: 1.4rem 1.3rem;
    font-family: 'Rubik', sans-serif; display: flex; flex-direction: column;
    box-shadow: 0 10px 28px rgba(0,0,0,.25);
}
.testimonial-stars{ color: var(--gold-dark); font-size: .95rem; letter-spacing: 2px; margin-bottom: 10px; }
.testimonial-quote{ font-size: .88rem; color: #444; line-height: 1.65; margin-bottom: 16px; flex: 1; }
.testimonial-user{ display: flex; align-items: center; gap: 10px; border-top: 1px solid #f0e4cd; padding-top: 12px; }
.testimonial-avatar{
    width: 38px; height: 38px; border-radius: 50%;
    background: var(--gold-light); color: var(--gold-dark);
    display: flex; align-items: center; justify-content: center;
    font-weight: 600; font-size: .95rem; flex-shrink: 0;
}
.testimonial-name{ font-weight: 600; color: var(--wine); font-size: .95rem; line-height: 1.2; }
.testimonial-verified{ font-size: .7rem; color: #1d5c47; display: flex; align-items: center; gap: 3px; margin-top: 2px; }
.testimonialSwiper .swiper-pagination-bullet{ background: #fff; opacity: .4; }
.testimonialSwiper .swiper-pagination-bullet-active{ background: var(--gold); opacity: 1; }
.testimonialSwiper .swiper-button-prev,
.testimonialSwiper .swiper-button-next{
    width: 38px; height: 38px; border-radius: 50%;
    background: rgba(255,255,255,.12); color: #fff; border: 1px solid rgba(255,255,255,.3);
}
.testimonialSwiper .swiper-button-prev::after,
.testimonialSwiper .swiper-button-next::after{ font-size: 14px; font-weight: 700; }
@media (max-width: 767px){
    .testimonialSwiper .swiper-button-prev,
    .testimonialSwiper .swiper-button-next{ display: none; }
}

/* ══════════════════════════════════════════
   FRESH OFF THE FEED
══════════════════════════════════════════ */
.feed-section{ padding: 4rem 0; text-align: center; }
.feed-section h2{
    font-family: 'Rubik', sans-serif; font-weight: 600;
    font-size: clamp(1.5rem, 3vw, 2.1rem); margin-bottom: 2.2rem;
}
.feed-track{ display: flex; gap: 1.1rem; overflow-x: auto; padding: 4px 8px 12px; }
.feed-card{
    background: #fff; border: 1px solid #eee2cf; border-radius: 12px;
    flex: 0 0 200px; text-align: left; box-shadow: 0 4px 14px rgba(0,0,0,0.05); overflow: hidden;
}
.feed-card-header{
    display: flex; align-items: center; gap: 8px; padding: 9px 12px;
    font-family: 'Rubik', sans-serif; font-size: 0.78rem; font-weight: 500; color: #333;
}
.feed-card-avatar{
    width: 24px; height: 24px; border-radius: 50%; background: var(--gold-light);
    display: flex; align-items: center; justify-content: center; color: var(--gold-dark); font-size: 0.7rem;
}
/* ✅ Feed image bhi poori dikhegi, cut nahi hogi */
.feed-card img.feed-img{
    width: 100%; aspect-ratio: 4 / 5; object-fit: contain; object-position: center;
    background: #fff; display: block;
}
.feed-card-actions{ display: flex; justify-content: space-between; padding: 9px 12px; color: #666; font-size: 0.95rem; }

/* ══════════════════════════════════════════
   WATCH IT DAZZLE
══════════════════════════════════════════ */
.dazzle-section{ padding: 40px 0; width: 100%; font-family: 'Rubik', sans-serif; }
.dazzle-section h2{ text-align: center; margin-bottom: 25px; font-size: 26px; font-weight: 600; }
.dazzle-nav-wrap{ position: relative; display: flex; align-items: center; }
.dazzle-track{
    display: flex; gap: 16px; overflow-x: auto; scroll-behavior: smooth;
    width: 100%; padding: 10px 4px; scrollbar-width: none;
}
.dazzle-track::-webkit-scrollbar{ display: none; }
.dazzle-card{
    flex: 0 0 220px; background: #000; border-radius: 12px; overflow: hidden;
    position: relative; display: flex; flex-direction: column; box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}
.dazzle-video-box{ position: relative; width: 100%; height: 320px; background: #111; }
.dazzleVideo{ width: 100%; height: 100%; object-fit: cover; }
.dazzle-view-badge{
    position: absolute; top: 10px; left: 10px; background: rgba(0,0,0,0.6); color: #fff;
    padding: 3px 8px; font-size: 12px; border-radius: 20px; z-index: 2;
}
.dazzle-mute-btn{
    position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.6); color: #fff; border: none;
    width: 28px; height: 28px; border-radius: 50%; cursor: pointer;
    display: flex; align-items: center; justify-content: center; z-index: 2;
}
.dazzle-content-box{
    padding: 10px 12px; background: #111; color: #fff; flex-grow: 1;
    display: flex; flex-direction: column; justify-content: space-between;
}
.dazzle-card-info{
    font-size: 13px; line-height: 1.4; color: #fff;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 6px;
}
.dazzle-card-price{ font-size: 14px; font-weight: 600; color: #f3f3f3; }
.dazzle-card-price .strike{ font-size: 11px; color: #aaa; text-decoration: line-through; margin-left: 6px; }
.dazzle-nav-btn{
    background: #fff; border: 1px solid #ddd; width: 36px; height: 36px; border-radius: 50%;
    cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 5; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
}
.dazzle-nav-prev{ margin-right: -18px; }
.dazzle-nav-next{ margin-left: -18px; }
@media (max-width: 768px){
    .dazzle-card{ flex: 0 0 170px; }
    .dazzle-video-box{ height: 260px; }
    .dazzle-nav-btn{ display: none; }
}

/* ══════════════════════════════════════════
   STICKY CART BAR (cart me item ho tab tak dikhega)
══════════════════════════════════════════ */
.cart-bar{
    position: fixed; left: 50%; bottom: 14px; z-index: 10000;
    width: calc(100% - 24px); max-width: 640px;
    transform: translate(-50%, 140%);
    opacity: 0; visibility: hidden;
    background: var(--ink); color: #fff;
    border: 1.5px solid var(--gold); border-radius: 16px;
    padding: 10px 12px 10px 16px;
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    box-shadow: 0 14px 34px rgba(0,0,0,.35);
    font-family: 'Rubik', sans-serif;
    transition: transform .4s cubic-bezier(.2,1.2,.4,1), opacity .3s, visibility .3s;
}
.cart-bar.show{ transform: translate(-50%, 0); opacity: 1; visibility: visible; }
.cart-bar.pulse{ animation: cartBarPulse .5s ease; }
@keyframes cartBarPulse{
    0%,100%{ box-shadow: 0 14px 34px rgba(0,0,0,.35); }
    50%{ box-shadow: 0 0 0 6px rgba(201,166,107,.45), 0 14px 34px rgba(0,0,0,.35); }
}
.cart-bar-info{ display: flex; align-items: center; gap: 10px; min-width: 0; }
.cart-bar-icon{
    width: 38px; height: 38px; border-radius: 50%; flex-shrink: 0;
    background: rgba(201,166,107,.18); color: var(--gold);
    display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
}
.cart-bar-text{ display: flex; flex-direction: column; line-height: 1.25; min-width: 0; }
.cart-bar-text b{ font-size: .88rem; font-weight: 600; }
.cart-bar-text small{ font-size: .7rem; color: #cfcfcf; }
.cart-bar-actions{ display: flex; gap: 8px; flex-shrink: 0; }
.cart-bar-btn{
    height: 40px; padding: 0 16px; border-radius: 10px; text-decoration: none;
    font-size: .74rem; font-weight: 600; letter-spacing: .05em; text-transform: uppercase;
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    transition: transform .2s, background .2s;
}
.cart-bar-btn:hover{ transform: translateY(-2px); }
.cart-bar-btn.view{ background: transparent; color: #fff !important; border: 1.5px solid rgba(255,255,255,.5); }
.cart-bar-btn.view:hover{ border-color: var(--gold); }
.cart-bar-btn.checkout{ background: linear-gradient(135deg, var(--gold), var(--gold-dark)); color: #fff !important; }

/* bar dikhe to baaki floating cheezein upar shift ho jayein */
body.has-cart-bar{ padding-bottom: 84px; }
body.has-cart-bar .offer-corner-badge{ bottom: 92px; }
body.has-cart-bar .fc-wrap{ bottom: 92px; }

@media (max-width: 991.98px){
    .cart-bar{ bottom: calc(66px + env(safe-area-inset-bottom, 0px) + 8px); }
    body.has-cart-bar{ padding-bottom: 150px; }
    body.has-cart-bar .offer-corner-badge{ bottom: calc(66px + env(safe-area-inset-bottom, 0px) + 80px); }
    body.has-cart-bar .fc-wrap{ bottom: 150px; }
}
@media (max-width: 480px){
    .cart-bar{ padding: 8px 8px 8px 12px; gap: 8px; }
    .cart-bar-icon{ display: none; }
    .cart-bar-btn{ padding: 0 12px; font-size: .68rem; height: 38px; }
}
</style>

{{-- FESTIVE OFFER POPUP --}}
@if($maxDiscountProduct)
<div class="offer-popup-overlay" id="offerPopup">
    <div class="offer-popup-box">
        <button type="button" class="offer-popup-close" onclick="closeOfferPopup()">
            <i class="ti ti-x"></i>
        </button>
        <div class="offer-popup-tag">✦ Limited Time Offer ✦</div>
        <div class="offer-popup-percent">{{ $maxDiscountLabel }} <span>OFF</span></div>
        <div class="offer-popup-title">Festival Sale Is Live!</div>
        <div class="offer-popup-sub">Chuniinda jewellery pieces par abhi discount — jyada der na ruke!</div>
        <a href="{{ route('offers') }}" class="offer-popup-btn" onclick="closeOfferPopup()">Shop Now</a>
    </div>
</div>
@endif

<div class="row g-0 mt-0">
    <div class="col-12">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                @foreach($sliders as $slider)
                <div class="swiper-slide">
                    @if($slider->type === 'video')
                        <video src="{{ asset('uploads/slider/'.$slider->image) }}"
                               autoplay muted loop playsinline></video>
                    @else
                        <img src="{{ asset('uploads/slider/'.$slider->image) }}"
                             alt="{{ $slider->title }}">
                    @endif
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>
</div>



<div class="container">

    {{-- FESTIVE BLINKING SALE STRIP --}}
    @if($maxDiscountProduct)
    <div class="sale-strip">
        <div class="sale-strip-track">
            <span>🎉 FESTIVAL SALE <span class="blink-badge">UP TO {{ $maxDiscountLabel }} OFF</span> ON SELECT JEWELLERY 🎉</span>
            <span>✨ LIMITED PERIOD OFFER <span class="blink-badge">{{ $maxDiscountLabel }} OFF</span> — SHOP NOW BEFORE IT ENDS ✨</span>
            <span>💎 GRAB THE BEST DEALS <span class="blink-badge">UP TO {{ $maxDiscountLabel }} OFF</span> TODAY ONLY 💎</span>
        </div>
    </div>
    @endif

    <!-- ── CATEGORIES ── -->
    <div class="section-heading">
        <h2>Categories</h2>
    </div>
    <div class="swiper categorySwiper">
        <div class="swiper-wrapper">
            @foreach($categories as $category)
            <div class="swiper-slide text-center">
                <div class="category-box">
                    <a href="{{ url('/category/'.$category->id) }}" class="text-decoration-none">
                    <img src="{{ asset(''.$category->image) }}" alt="{{ $category->name }}">
                    <h5>{{ $category->name }}</h5>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- MEN'S / WOMEN'S BANNER — click karne par Men / Women page khulega --}}
    <div class="gender-banner-row">
        <a href="{{ route('shop.men') }}" class="gender-banner-tile">
            <img src="{{ asset('images/mens.png') }}" alt="Men's Collection">
            <div class="gender-banner-tile-overlay">
                <div class="gender-banner-tile-title">Men's Collection</div>
                <span class="gender-banner-tile-btn">Shop Now</span>
            </div>
        </a>
        <a href="{{ route('shop.women') }}" class="gender-banner-tile">
            <img src="{{ asset('images/womens.png') }}" alt="Women's Collection">
            <div class="gender-banner-tile-overlay">
                <div class="gender-banner-tile-title">Women's Collection</div>
                <span class="gender-banner-tile-btn">Shop Now</span>
            </div>
        </a>
    </div>

    {{-- FESTIVAL OFFERS --}}
    @if(isset($festivalOffers) && $festivalOffers->count())
    <div class="fest-section" id="festivalOffers">
        <div class="section-heading">
            <h2>Festival Offers</h2>
        </div>
        <div class="swiper festSwiper">
          <div class="swiper-wrapper">
            @foreach($festivalOffers as $offer)
            @php
                $offerLink = $offer->link
                    ? (\Illuminate\Support\Str::startsWith($offer->link, ['http://', 'https://']) ? $offer->link : url($offer->link))
                    : route('collection');
            @endphp
            <div class="swiper-slide">
                <div class="fest-card">
                    <div class="fest-img">
                        <span class="fest-tag">{{ $offer->festival_name }}</span>
                        <img src="{{ asset('storage/'.$offer->image) }}" alt="{{ $offer->title ?? $offer->festival_name }}">

                        @if($offer->coupon_code)
                            <div class="fest-coupon">
                                <span class="fest-coupon-code">{{ $offer->coupon_code }}</span>
                                <button type="button" class="fest-copy" data-code="{{ $offer->coupon_code }}" onclick="copyCoupon(this)">
                                    <i class="ti ti-copy"></i> <span>Copy</span>
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="fest-body">
                        <h3 class="fest-title">{{ $offer->title ?: $offer->festival_name.' Special Offer' }}</h3>

                        @if($offer->end_date)
                            <div class="fest-valid">
                                <i class="ti ti-clock"></i>
                                Valid till {{ \Carbon\Carbon::parse($offer->end_date)->format('d M Y') }}
                            </div>
                        @endif

                        <a href="{{ $offerLink }}" class="fest-btn">Shop Now</a>
                    </div>
                </div>
            </div>
            @endforeach
          </div>
          <div class="swiper-pagination"></div>
          <div class="swiper-button-prev"></div>
          <div class="swiper-button-next"></div>
        </div>
    </div>
    @endif

    <!-- ── BESTSELLERS ── -->
    <div class="section-heading" id="bestsellers">
        <h2>Best Sellers</h2>
    </div>

    {{-- FILTER BAR --}}
    <div class="filters-wrap">
        <div class="filters-left">
            <button type="button" class="filter-toggle-btn" onclick="toggleFiltersPanel()">
                <i class="ti ti-adjustments-horizontal"></i> Filters
                <span class="filter-count-badge" id="filterCountBadge" style="display:none;">0</span>
            </button>
            <span class="result-count-text" id="resultCountText"></span>
        </div>
        <select class="sort-select" id="sortSelect" onchange="applyProductFilters()">
            <option value="default">Sort By: Featured</option>
            <option value="price-asc">Price: Low to High</option>
            <option value="price-desc">Price: High to Low</option>
            <option value="name-asc">Name: A to Z</option>
            <option value="discount-first">Discount First</option>
        </select>
    </div>

    <div class="filters-panel" id="filtersPanel">
        <div class="filters-grid">
            <div>
                <div class="filter-group-title">Category</div>
                <div id="categoryFilterList">
                    @foreach($categories as $category)
                    <label class="filter-checkbox-row">
                        <input type="checkbox" class="categoryFilterCheck" value="{{ $category->id }}" onchange="applyProductFilters()">
                        {{ $category->name }}
                    </label>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="filter-group-title">Price Range</div>
                <button type="button" class="price-preset-btn" data-min="" data-max="" onclick="setPricePreset(this)">All Prices</button>
                <button type="button" class="price-preset-btn" data-min="0" data-max="5000" onclick="setPricePreset(this)">Under ₹5,000</button>
                <button type="button" class="price-preset-btn" data-min="5000" data-max="15000" onclick="setPricePreset(this)">₹5,000 – ₹15,000</button>
                <button type="button" class="price-preset-btn" data-min="15000" data-max="30000" onclick="setPricePreset(this)">₹15,000 – ₹30,000</button>
                <button type="button" class="price-preset-btn" data-min="30000" data-max="" onclick="setPricePreset(this)">Above ₹30,000</button>
                <div class="price-range-inputs" style="margin-top:10px;">
                    <input type="number" id="minPriceInput" placeholder="Min ₹" onchange="applyProductFilters()">
                    <span>–</span>
                    <input type="number" id="maxPriceInput" placeholder="Max ₹" onchange="applyProductFilters()">
                </div>
            </div>

            <div>
                <div class="filter-group-title">Availability</div>
                <label class="filter-checkbox-row">
                    <input type="checkbox" id="onSaleOnly" onchange="applyProductFilters()">
                    On Sale / Discounted
                </label>
                <label class="filter-checkbox-row">
                    <input type="checkbox" id="inStockOnly" onchange="applyProductFilters()">
                    In Stock Only
                </label>
                <label class="filter-checkbox-row">
                    <input type="checkbox" id="outOfStockOnly" onchange="applyProductFilters()">
                    Out of Stock Only
                </label>
            </div>
        </div>

        <div class="filters-actions">
            <button type="button" class="btn-clear-filters" onclick="clearProductFilters()">Clear All</button>
            <button type="button" class="btn-apply-filters" onclick="toggleFiltersPanel()">Done</button>
        </div>
    </div>

    {{-- ═════════ BEST SELLERS GRID (sirf In Stock products) ═════════ --}}
    <div class="row g-3 pb-4" id="bestsellerGrid">
        @forelse($bestSellers as $product)
        @php
            $isOut = ($product->stock_qty ?? 0) <= 0;

            $isWishlisted = false;
            if(session('customer_id')){
                $isWishlisted = \App\Models\Wishlist::where('customer_id', session('customer_id'))
                    ->where('product_id', $product->id)->exists();
            }
            $productRating = $product->rating ?? 4.5;
            $productReviewCount = $product->reviews_count ?? 0;

            // Valid discount tabhi jab discount_price > 0 aur selling_price se kam ho
            $hasDiscount = $product->discount_price > 0 && $product->selling_price > 0 && $product->discount_price < $product->selling_price;
            $productPercentOff = $hasDiscount
                ? round((($product->selling_price - $product->discount_price) / $product->selling_price) * 100)
                : 0;

            // Dusri image (hover par dikhegi)
            $imgList = is_array($product->images) ? array_values($product->images) : [];
            $hoverImg = $imgList[1] ?? null;
        @endphp
        <div class="col-6 col-md-4 col-lg-3 productCol"
             data-category="{{ $product->category_id }}"
             data-price="{{ $hasDiscount ? $product->discount_price : $product->selling_price }}"
             data-discount="{{ $hasDiscount ? 1 : 0 }}"
             data-stock="{{ $isOut ? 0 : 1 }}"
             data-name="{{ strtolower($product->name) }}">
            <div class="product-card {{ $isOut ? 'is-out' : '' }}">

                @if($hasDiscount && $productPercentOff > 0)
                    <div class="discount-ribbon">{{ $productPercentOff }}% OFF</div>
                @endif

                <div class="wishlist-icon">
                    <button type="button" class="wishlist-btn wishlistToggle" data-product="{{ $product->id }}">
                        <i class="ti {{ $isWishlisted ? 'ti-heart-filled text-danger' : 'ti-heart' }}"></i>
                    </button>
                </div>

                <a href="{{ route('product-view', $product->id) }}" class="img-frame text-decoration-none">
                    <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" class="mainProductImg">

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

                <div class="card-body">
                    @if($product->brand)
                        <div class="card-subline">{{ $product->brand }}</div>
                    @endif
                    <a href="{{ route('product-view', $product->id) }}" class="text-decoration-none">
                        <h5 class="card-title text-dark">{{ $product->name }}</h5>
                    </a>

                    <div class="card-rating-row">
                        <span class="card-rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="ti {{ $i <= round($productRating) ? 'ti-star-filled' : 'ti-star' }}"></i>
                            @endfor
                        </span>
                        <span class="card-rating-count">{{ number_format($productRating, 1) }} ({{ $productReviewCount }})</span>
                    </div>

                    <div class="price-row">
                        @if($hasDiscount)
                            <span class="price price-new">₹{{ number_format($product->discount_price, 2) }}</span>
                            <span class="price-strike">₹{{ number_format($product->selling_price, 2) }}</span>
                        @else
                            <span class="price">₹{{ number_format($product->selling_price, 2) }}</span>
                        @endif
                    </div>

                    <div class="card-btn-group">
                        @if($isOut)
                            <button type="button" class="btn-cart btn-out" disabled>
                                <i class="ti ti-package-off"></i> Out of Stock
                            </button>
                        @else
                            <button type="button" class="btn-cart addToCartBtn" data-product="{{ $product->id }}">
                                <i class="ti ti-shopping-cart-plus"></i> Add To Cart
                            </button>
                        @endif
                        <a href="{{ route('product-view', $product->id) }}" class="btn-view" title="View Product" aria-label="View Product">
                            <i class="ti ti-eye"></i>
                        </a>

                        {{-- Buy Now (out of stock me nahi dikhega) --}}
                        @unless($isOut)
                            <button type="button" class="btn-buy buyNowBtn" data-product="{{ $product->id }}">
                                <i class="ti ti-bolt"></i> Buy Now
                            </button>
                        @endunless
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-4" style="color:#999; font-family:'Rubik',sans-serif;">
            Abhi koi product stock me nahi hai.
        </div>
        @endforelse
    </div>

    <div class="no-results-msg" id="noResultsMsg">
        <i class="ti ti-mood-empty" style="font-size:2.4rem; display:block; margin-bottom:0.5rem;"></i>
        Is filter ke hisab se koi product nahi mila. Filters clear karke dobara try karo.
    </div>

    {{-- ADMIN BANNERS --}}
    @if(isset($banners) && $banners->count())
    <div class="swiper bannerSwiper promo-banner">
        <div class="swiper-wrapper">
            @foreach($banners as $banner)
            <div class="swiper-slide">
                @if($banner->redirect_link)
                    <a href="{{ $banner->redirect_link }}">
                @endif
                    <img src="{{ asset('storage/'.$banner->image) }}" alt="{{ $banner->title ?? 'Banner' }}">
                @if($banner->redirect_link)
                    </a>
                @endif
            </div>
            @endforeach
        </div>
        @if($banners->count() > 1)
            <div class="swiper-pagination"></div>
        @endif
    </div>
    @endif

    {{-- ═════════ NEW LAUNCH GRID ═════════ --}}
    <div class="section-heading mt-5">
        <h2>New Launch Product</h2>
    </div>
    <div class="row g-3 pb-4">
        @foreach($products->take(8) as $product)
        @php
            $isOut = ($product->stock_qty ?? 0) <= 0;
            $productRating = $product->rating ?? 4.5;
            $productReviewCount = $product->reviews_count ?? 0;

            $hasDiscount = $product->discount_price > 0 && $product->selling_price > 0 && $product->discount_price < $product->selling_price;
            $productPercentOff = $hasDiscount
                ? round((($product->selling_price - $product->discount_price) / $product->selling_price) * 100)
                : 0;

            $imgList = is_array($product->images) ? array_values($product->images) : [];
            $hoverImg = $imgList[1] ?? null;
        @endphp
        <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card {{ $isOut ? 'is-out' : '' }}">

                @if($hasDiscount && $productPercentOff > 0)
                    <div class="discount-ribbon">{{ $productPercentOff }}% OFF</div>
                @endif

                <div class="wishlist-icon">
                    <a href="{{ route('wishlist.add',$product->id) }}" class="wishlist-btn">
                        <i class="ti ti-heart"></i>
                    </a>
                </div>

                <a href="{{ route('product-view', $product->id) }}" class="img-frame text-decoration-none">
                    <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" class="mainProductImg">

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

                <div class="card-body">
                    @if($product->brand)
                        <div class="card-subline">{{ $product->brand }}</div>
                    @endif
                    <a href="{{ route('product-view', $product->id) }}" class="text-decoration-none">
                        <h5 class="card-title text-dark">{{ $product->name }}</h5>
                    </a>

                    <div class="card-rating-row">
                        <span class="card-rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="ti {{ $i <= round($productRating) ? 'ti-star-filled' : 'ti-star' }}"></i>
                            @endfor
                        </span>
                        <span class="card-rating-count">{{ number_format($productRating, 1) }} ({{ $productReviewCount }})</span>
                    </div>

                    <div class="price-row">
                        @if($hasDiscount)
                            <span class="price price-new">₹{{ number_format($product->discount_price, 2) }}</span>
                            <span class="price-strike">₹{{ number_format($product->selling_price, 2) }}</span>
                        @else
                            <span class="price">₹{{ number_format($product->selling_price, 2) }}</span>
                        @endif
                    </div>

                    <div class="card-btn-group">
                        @if($isOut)
                            <button type="button" class="btn-cart btn-out" disabled>
                                <i class="ti ti-package-off"></i> Out of Stock
                            </button>
                        @else
                            <button type="button" class="btn-cart addToCartBtn" data-product="{{ $product->id }}">
                                <i class="ti ti-shopping-cart-plus"></i> Add To Cart
                            </button>
                        @endif
                        <a href="{{ route('product-view', $product->id) }}" class="btn-view" title="View Product" aria-label="View Product">
                            <i class="ti ti-eye"></i>
                        </a>

                        {{-- Buy Now (out of stock me nahi dikhega) --}}
                        @unless($isOut)
                            <button type="button" class="btn-buy buyNowBtn" data-product="{{ $product->id }}">
                                <i class="ti ti-bolt"></i> Buy Now
                            </button>
                        @endunless
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

{{-- 1 LAKH+ REAL STORIES & REAL SMILES --}}
<div class="testimonial-section">
    <div class="container">
        <div class="testimonial-head">
            <h2>1 Lakh+ Real Stories &amp; Real Smiles</h2>
            <div class="testimonial-summary">
                <b>4.9</b> <i class="ti ti-star-filled"></i> · 1 Lakh+ Happy Customers
            </div>
        </div>

        @php
            $testimonials = [
                ['name' => 'Priya Sharma',  'text' => 'Bahut hi khoobsurat jewellery mili, finishing aur packaging dono premium the.'],
                ['name' => 'Rohit Verma',   'text' => 'Staff bahut cooperative the aur design bhi exactly waisa hi mila jaisa dikhaya gaya tha.'],
                ['name' => 'Anjali Mehra',  'text' => 'Design aur staff ka welcoming nature dono hi pasand aaye, dobara zaroor aaunga.'],
                ['name' => 'Sana Khan',     'text' => 'Gift ke liye liya tha, box aur quality dekh kar sabko pasand aaya.'],
                ['name' => 'Neha Gupta',    'text' => 'Shine abhi tak waisi hi hai, daily wear ke liye bhi bahut accha hai.'],
                ['name' => 'Amit Singh',    'text' => 'Delivery time par hui aur product photo se bhi zyada sundar nikla.'],
            ];
        @endphp

        <div class="swiper testimonialSwiper">
            <div class="swiper-wrapper">
                @foreach($testimonials as $t)
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-stars">★★★★★</div>
                        <div class="testimonial-quote">{{ $t['text'] }}</div>
                        <div class="testimonial-user">
                            <span class="testimonial-avatar">{{ strtoupper(substr($t['name'], 0, 1)) }}</span>
                            <div>
                                <div class="testimonial-name">{{ $t['name'] }}</div>
                                <div class="testimonial-verified"><i class="ti ti-circle-check-filled"></i> Verified Buyer</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>
</div>


@if(session('success'))
<div class="wishlist-toast show">
    {{ session('success') }}
</div>
@endif

<div id="cartToast">Product Added To Cart</div>

{{-- STICKY CART BAR — jab tak cart me item hai (purchase na ho) tab tak dikhega --}}
<div class="cart-bar {{ $cartBarQty > 0 ? 'show' : '' }}" id="cartBar">
    <div class="cart-bar-info">
        <span class="cart-bar-icon"><i class="ti ti-shopping-bag"></i></span>
        <div class="cart-bar-text">
            <b><span id="cartBarCount">{{ $cartBarQty }}</span> <span id="cartBarLabel">{{ $cartBarQty == 1 ? 'item' : 'items' }}</span> in your cart</b>
            <small>Order complete karne ke liye checkout karein</small>
        </div>
    </div>
    <div class="cart-bar-actions">
        <a href="{{ route('cart.index') }}" class="cart-bar-btn view">View Cart</a>
        <a href="{{ route('checkout') }}" class="cart-bar-btn checkout"><i class="ti ti-bolt"></i> Checkout</a>
    </div>
</div>
@if($cartBarQty > 0)
<script>document.body.classList.add('has-cart-bar');</script>
@endif

{{-- FLOATING "EXTRA % OFF" CORNER BADGE --}}
@if($maxDiscountLabel)
<div class="offer-corner-badge" onclick="document.getElementById('offerPopup')?.classList.add('show')">
    <div class="oc-label">For Extra</div>
    <div class="oc-percent">{{ $maxDiscountLabel }}</div>
    <div class="oc-sub">OFF</div>
    <span class="oc-claim">TAP TO CLAIM</span>
</div>
@endif

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Festival offer popup — sirf ek baar -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    if (!localStorage.getItem('festivalPopupShown')) {
        localStorage.setItem('festivalPopupShown', 'true');
        setTimeout(function() {
            const popup = document.getElementById('offerPopup');
            if (popup) popup.classList.add('show');
        }, 1000);
    }
});
function closeOfferPopup() {
    const popup = document.getElementById('offerPopup');
    if (popup) popup.classList.remove('show');
}
</script>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
$(document).ready(function(){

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
                    icon.removeClass('ti-heart');
                    icon.addClass('ti-heart-filled text-danger');
                } else {
                    icon.removeClass('ti-heart-filled text-danger');
                    icon.addClass('ti-heart');
                }
                $('#wishlistCount').html(response.count);
                $('#mobileWishlistCount').html(response.count);
            }
        });
    });

    $('.addToCartBtn').click(function(){
        let btn = $(this);
        if (btn.hasClass('added')) return;

        let productId = btn.data('product');
        let imgEl = btn.closest('.product-card').find('.img-frame img.mainProductImg').get(0);
        let originalHtml = btn.html();

        flyToCart(imgEl);

        btn.addClass('added').html('<i class="ti ti-check"></i> Added');

        $.ajax({
            url: "{{ route('cart.add') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                product_id: productId
            },
            success:function(response){
                $('#cartToast').addClass('show');
                $('#cartToast').text(response.message);
                $('#cartCount').html(response.count);
                $('#mobileCartCount').html(response.count);
                $('.mbn-badge:not(.mbn-badge-red)').html(response.count);
                updateCartBar(response.count);   // sticky cart bar dikhao / update karo
                setTimeout(function(){ $('#cartToast').removeClass('show'); }, 2000);
            },
            error:function(){
                btn.removeClass('added').html(originalHtml);
            }
        });

        setTimeout(function(){
            btn.removeClass('added').html(originalHtml);
        }, 1800);
    });
});

/* BUY NOW — cart me add karo, phir seedha checkout */
$(document).on('click', '.buyNowBtn', function(){
    let btn = $(this);
    if (btn.prop('disabled')) return;

    let originalHtml = btn.html();
    btn.prop('disabled', true).html('<i class="ti ti-loader-2"></i> Please wait...');

    $.ajax({
        url: "{{ route('cart.add') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            product_id: btn.data('product')
        },
        success: function(){
            window.location.href = "{{ route('checkout') }}";
        },
        error: function(){
            btn.prop('disabled', false).html(originalHtml);
            $('#cartToast').text('Kuch gadbad hui, dobara try karo').addClass('show');
            setTimeout(function(){ $('#cartToast').removeClass('show'); }, 2000);
        }
    });
});

/* HOVER PE CIRCULAR THUMBNAILS — main image swap */
$(document).on('mouseenter', '.img-thumb', function(){
    let card   = $(this).closest('.product-card');
    let newSrc = $(this).data('src');

    card.addClass('thumb-mode');
    card.find('img.mainProductImg').attr('src', newSrc);
    card.find('.img-thumb').removeClass('active');
    $(this).addClass('active');
});

$(document).on('mouseleave', '.product-card', function(){
    let card = $(this);
    card.removeClass('thumb-mode');
    let firstThumb = card.find('.img-thumb').first();
    if (firstThumb.length){
        card.find('img.mainProductImg').attr('src', firstThumb.data('src'));
        card.find('.img-thumb').removeClass('active');
        firstThumb.addClass('active');
    }
});

/* MAIN HERO SLIDER */
new Swiper(".mySwiper", {
    loop: true,
    autoplay: { delay: 3500, disableOnInteraction: false },
    pagination: { el: ".mySwiper .swiper-pagination", clickable: true },
    navigation: {
        nextEl: ".mySwiper .swiper-button-next",
        prevEl: ".mySwiper .swiper-button-prev",
    },
});

/* CATEGORY SLIDER */
new Swiper(".categorySwiper", {
    slidesPerView: 3,
    spaceBetween: 16,
    loop: false,
    breakpoints: {
        0:   { slidesPerView: 3 },
        576: { slidesPerView: 4 },
        992: { slidesPerView: 6 },
    },
});

/* TESTIMONIAL SLIDER */
new Swiper('.testimonialSwiper', {
    loop: true,
    speed: 700,
    spaceBetween: 18,
    slidesPerView: 1.15,
    autoplay: { delay: 3000, disableOnInteraction: false, pauseOnMouseEnter: true },
    pagination: { el: '.testimonialSwiper .swiper-pagination', clickable: true },
    navigation: {
        nextEl: '.testimonialSwiper .swiper-button-next',
        prevEl: '.testimonialSwiper .swiper-button-prev',
    },
    breakpoints: {
        576:  { slidesPerView: 2 },
        992:  { slidesPerView: 3 },
        1200: { slidesPerView: 3.3 },
    },
});

/* ADMIN BANNER SLIDER */
if (document.querySelector('.bannerSwiper')) {
    const bannerTotal = document.querySelectorAll('.bannerSwiper .swiper-slide').length;
    new Swiper('.bannerSwiper', {
        loop: bannerTotal > 1,
        autoplay: bannerTotal > 1 ? { delay: 4000, disableOnInteraction: false } : false,
        pagination: { el: '.bannerSwiper .swiper-pagination', clickable: true },
    });
}

/* FESTIVAL OFFERS SLIDER */
if (document.querySelector('.festSwiper')) {
    const festTotal = document.querySelectorAll('.festSwiper .swiper-slide').length;
    new Swiper('.festSwiper', {
        slidesPerView: 2,
        spaceBetween: 12,
        rewind: true,
        watchOverflow: true,
        autoplay: festTotal > 4 ? { delay: 3500, disableOnInteraction: false, pauseOnMouseEnter: true } : false,
        pagination: { el: '.festSwiper .swiper-pagination', clickable: true },
        navigation: {
            nextEl: '.festSwiper .swiper-button-next',
            prevEl: '.festSwiper .swiper-button-prev',
        },
        breakpoints: {
            576:  { slidesPerView: 3, spaceBetween: 14 },
            992:  { slidesPerView: 4, spaceBetween: 16 },
        },
    });
}

/* STICKY CART BAR */
function updateCartBar(count){
    count = parseInt(count) || 0;
    var bar = document.getElementById('cartBar');
    if (!bar) return;

    document.getElementById('cartBarCount').textContent = count;
    document.getElementById('cartBarLabel').textContent = (count === 1) ? 'item' : 'items';

    if (count > 0){
        bar.classList.add('show');
        document.body.classList.add('has-cart-bar');
        bar.classList.remove('pulse');
        void bar.offsetWidth;          // animation dobara chalane ke liye
        bar.classList.add('pulse');
    } else {
        bar.classList.remove('show');
        document.body.classList.remove('has-cart-bar');
    }
}

/* ADD TO CART "FLY" ANIMATION */
function getCartTargetEl(){
    const selectors = ['#cartCount', '.cart-icon', '.header-cart', 'a[href*="cart"]'];
    for (const sel of selectors){
        const el = document.querySelector(sel);
        if (el) return el;
    }
    return null;
}

function flyToCart(imgEl){
    if (!imgEl) return;

    const startRect = imgEl.getBoundingClientRect();
    const cartTarget = getCartTargetEl();
    const endRect = cartTarget
        ? cartTarget.getBoundingClientRect()
        : { left: window.innerWidth - 40, top: 18, width: 12, height: 12 };

    const clone = imgEl.cloneNode(true);
    clone.classList.add('fly-cart-clone');
    clone.style.left = startRect.left + 'px';
    clone.style.top = startRect.top + 'px';
    clone.style.width = startRect.width + 'px';
    clone.style.height = startRect.height + 'px';
    clone.style.opacity = '1';
    document.body.appendChild(clone);

    requestAnimationFrame(function(){
        requestAnimationFrame(function(){
            clone.style.left = (endRect.left + endRect.width / 2 - 10) + 'px';
            clone.style.top = (endRect.top + endRect.height / 2 - 10) + 'px';
            clone.style.width = '20px';
            clone.style.height = '20px';
            clone.style.opacity = '0.25';
        });
    });

    setTimeout(function(){
        clone.remove();
        if (cartTarget){
            cartTarget.classList.add('cart-bump');
            setTimeout(function(){ cartTarget.classList.remove('cart-bump'); }, 400);
        }
    }, 820);
}

/* FILTERS + SORT */
function toggleFiltersPanel(){
    document.getElementById('filtersPanel').classList.toggle('show');
}

function setPricePreset(btn){
    document.querySelectorAll('.price-preset-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('minPriceInput').value = btn.dataset.min || '';
    document.getElementById('maxPriceInput').value = btn.dataset.max || '';
    applyProductFilters();
}

function clearProductFilters(){
    document.querySelectorAll('.categoryFilterCheck').forEach(cb => cb.checked = false);
    document.getElementById('minPriceInput').value = '';
    document.getElementById('maxPriceInput').value = '';
    document.getElementById('onSaleOnly').checked = false;
    document.getElementById('inStockOnly').checked = false;
    document.getElementById('outOfStockOnly').checked = false;
    document.getElementById('sortSelect').value = 'default';
    document.querySelectorAll('.price-preset-btn').forEach(b => b.classList.remove('active'));
    applyProductFilters();
}

function applyProductFilters(){
    const grid = document.getElementById('bestsellerGrid');
    const cols = Array.from(grid.querySelectorAll('.productCol'));

    const selectedCategories = Array.from(document.querySelectorAll('.categoryFilterCheck:checked')).map(cb => cb.value);
    const minPrice = parseFloat(document.getElementById('minPriceInput').value) || null;
    const maxPrice = parseFloat(document.getElementById('maxPriceInput').value) || null;
    const onSaleOnly = document.getElementById('onSaleOnly').checked;
    const inStockOnly = document.getElementById('inStockOnly').checked;
    const outOfStockOnly = document.getElementById('outOfStockOnly').checked;
    const sortValue = document.getElementById('sortSelect').value;

    let visibleCount = 0;
    let activeFilterCount = selectedCategories.length
        + (minPrice !== null || maxPrice !== null ? 1 : 0)
        + (onSaleOnly ? 1 : 0)
        + (inStockOnly ? 1 : 0)
        + (outOfStockOnly ? 1 : 0);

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
        if (outOfStockOnly && inStock) visible = false;

        col.style.display = visible ? '' : 'none';
        if (visible) visibleCount++;
    });

    const sorted = cols.slice().sort((a, b) => {
        if (sortValue === 'price-asc') return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
        if (sortValue === 'price-desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
        if (sortValue === 'name-asc') return a.dataset.name.localeCompare(b.dataset.name);
        if (sortValue === 'discount-first') return parseInt(b.dataset.discount) - parseInt(a.dataset.discount);
        return 0;
    });
    sorted.forEach(col => grid.appendChild(col));

    const badge = document.getElementById('filterCountBadge');
    if (activeFilterCount > 0) {
        badge.style.display = 'inline-block';
        badge.textContent = activeFilterCount;
    } else {
        badge.style.display = 'none';
    }

    document.getElementById('resultCountText').textContent = visibleCount + ' product' + (visibleCount !== 1 ? 's' : '') + ' found';
    document.getElementById('noResultsMsg').classList.toggle('show', visibleCount === 0);
}

document.addEventListener('DOMContentLoaded', applyProductFilters);

/* COUPON COPY */
function copyCoupon(btn){
    const code = btn.dataset.code;
    const label = btn.querySelector('span');
    const done = function(){
        btn.classList.add('copied');
        label.textContent = 'Copied!';
        setTimeout(function(){ btn.classList.remove('copied'); label.textContent = 'Copy'; }, 1800);
    };
    if (navigator.clipboard && window.isSecureContext){
        navigator.clipboard.writeText(code).then(done).catch(function(){});
    } else {
        const ta = document.createElement('textarea');
        ta.value = code; document.body.appendChild(ta); ta.select();
        try { document.execCommand('copy'); done(); } catch(e){}
        ta.remove();
    }
}

/* COLLECTIONS / DAZZLE HORIZONTAL SCROLL */
function scrollTrack(trackId, direction){
    const track = document.getElementById(trackId);
    if (!track) return;
    const firstCard = track.firstElementChild;
    const step = firstCard ? (firstCard.getBoundingClientRect().width + 20) : 240;
    track.scrollBy({ left: step * direction, behavior: 'smooth' });
}

/* WATCH IT DAZZLE */
function toggleDazzleMute(btn){
    const video = btn.parentElement.querySelector('video');
    if (!video) return;
    video.muted = !video.muted;
    btn.innerHTML = video.muted
        ? '<i class="ti ti-volume-3"></i>'
        : '<i class="ti ti-volume"></i>';
}

(function(){
    const dazzleVideos = document.querySelectorAll('.dazzleVideo');
    if (!dazzleVideos.length) return;

    if ('IntersectionObserver' in window){
        const observer = new IntersectionObserver(function(entries){
            entries.forEach(function(entry){
                if (entry.isIntersecting){
                    entry.target.play().catch(function(){});
                } else {
                    entry.target.pause();
                }
            });
        }, { threshold: 0.6 });
        dazzleVideos.forEach(function(v){ observer.observe(v); });
    } else {
        dazzleVideos[0].play().catch(function(){});
    }
})();
</script>
@endsection