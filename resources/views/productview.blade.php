@extends('layout.app')
@section('content')
<style>
    :root {
        --gold: #c9a84c;
        --gold-light: #e8c97a;
        --gold-dark: #a07830;
        --gold-pale: #faf5ea;
        --dark: #1a1a1a;
        --ink: #1d1d1d;
        --cream: #FBF7F0;
        --mid: #666;
        --border: #ece8df;
        --bg: #faf8f5;
    }

    /* ========== BREADCRUMB ========== */
    .breadcrumb-wrap { background: #fff; border-bottom: 1px solid var(--border); padding: 11px 0; }
    .breadcrumb { font-size: 12px; margin: 0; }
    .breadcrumb-item a { color: var(--mid); text-decoration: none; }
    .breadcrumb-item a:hover { color: var(--gold); }
    .breadcrumb-item.active { color: var(--dark); font-weight: 500; }

    .product-section { padding: 24px 0 40px; background: #fff; }

    /* ========== GALLERY ========== */
    .gallery-wrap { position: relative; width: 100%; max-width: 440px; margin: 0 auto; }
    @media (max-width: 767px) { .gallery-wrap { max-width: 360px; } }
    .gallery-main {
        position: relative; border-radius: 16px; overflow: hidden;
        border: 1px solid var(--border); background: #fff;
    }
    .gallery-main > img#mainImgEl {
        width: 100%; height: auto; display: block; background: #fff;
        aspect-ratio: auto 3 / 4;
    }
    .img-badge {
        position: absolute; top: 16px; left: 16px; z-index: 3;
        background: var(--gold-dark); color: #fff; font-size: 10px; font-weight: 600;
        padding: 6px 16px; border-radius: 40px; letter-spacing: 1.5px; text-transform: uppercase;
    }
    .wish-btn, .share-btn {
        position: absolute; right: 14px; z-index: 3;
        width: 38px; height: 38px; border-radius: 50%;
        background: #fff; border: 1px solid var(--border); font-size: 16px;
        cursor: pointer; display: flex; align-items: center; justify-content: center;
        transition: all .2s; color: var(--dark);
    }
    .wish-btn { top: 14px; }
    .share-btn { top: 60px; }
    .wish-btn:hover { color: #e74c3c; border-color: #e74c3c; }
    .wish-btn.active { color: #e74c3c; }
    .share-btn:hover { color: var(--gold-dark); border-color: var(--gold-dark); }

    .gal-arrow {
        position: absolute; top: 50%; transform: translateY(-50%); z-index: 3;
        width: 36px; height: 36px; border-radius: 50%;
        background: #fff; border: 1px solid var(--border); color: var(--dark);
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; box-shadow: 0 3px 10px rgba(0,0,0,.12); transition: all .2s;
    }
    .gal-arrow:hover { background: var(--dark); color: #fff; }
    .gal-arrow.prev { left: 12px; }
    .gal-arrow.next { right: 12px; }

    .view3d-btn, .tryon-btn {
        position: absolute; bottom: 14px; z-index: 3;
        border: none; border-radius: 40px; padding: 8px 15px;
        font-size: 12px; font-weight: 600; letter-spacing: .3px;
        display: flex; align-items: center; gap: 6px; cursor: pointer;
        transition: background .2s; color: #fff;
    }
    .view3d-btn { left: 14px; background: rgba(26,26,26,.88); }
    .tryon-btn  { left: 128px; background: var(--gold-dark); }
    .view3d-btn:hover, .tryon-btn:hover { background: var(--gold); }

    .expand-btn {
        position: absolute; bottom: 14px; right: 14px; z-index: 3;
        width: 36px; height: 36px; border-radius: 10px;
        background: #fff; border: 1px solid var(--border); color: var(--dark);
        display: flex; align-items: center; justify-content: center; cursor: pointer;
    }
    .expand-btn:hover { background: var(--dark); color: #fff; }

    .thumb-row {
        display: flex; gap: 10px; margin: 12px auto 0;
        max-width: 440px;
        overflow-x: auto; scrollbar-width: none; padding-bottom: 2px;
    }
    @media (max-width: 767px) { .thumb-row { max-width: 360px; } }
    .thumb-row::-webkit-scrollbar { display: none; }
    .thumb {
        flex: 0 0 calc((100% - 40px) / 5); aspect-ratio: 1/1;
        border-radius: 10px; overflow: hidden; border: 2px solid transparent;
        cursor: pointer; background: #fff; transition: border-color .2s;
        box-shadow: 0 0 0 1px var(--border);
    }
    .thumb.active, .thumb:hover { border-color: var(--gold-dark); }
    .thumb img { width: 100%; height: 100%; object-fit: contain; display: block; }

    /* hover zoom (desktop) */
    .img-zoom-lens {
        position: absolute; border: 2px solid var(--gold); width: 150px; height: 150px;
        background: rgba(255,255,255,.25); display: none; pointer-events: none; z-index: 2;
        box-sizing: border-box;
    }
    .img-zoom-result {
        display: none; position: absolute; top: 0; left: calc(100% + 24px);
        width: 420px; height: 420px; border: 1px solid var(--border); border-radius: 18px;
        background-repeat: no-repeat; background-color: #fff;
        box-shadow: 0 12px 32px rgba(0,0,0,.15); z-index: 20; pointer-events: none;
    }
    @media (max-width: 991px) { .img-zoom-result, .img-zoom-lens { display: none !important; } }

    /* ========== INFO ========== */
    .prod-badge {
        display: inline-block; background: var(--gold-pale); color: var(--gold-dark);
        font-size: 10px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase;
        padding: 4px 14px; border-radius: 40px; margin-bottom: 10px; border: 1px solid var(--gold-dark);
    }
    .prod-name {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(26px, 3vw, 34px); font-weight: 700; line-height: 1.15;
        margin-bottom: 8px; color: var(--dark);
    }
    .rating-row { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; font-size: 12px; color: var(--mid); flex-wrap: wrap; }
    .stars { color: var(--gold); font-size: 14px; letter-spacing: 1px; }
    .rating-row .sep { width: 1px; height: 14px; background: #d8d2c4; }
    .share-link { background: none; border: none; padding: 0; font-size: 12px; color: var(--gold-dark); cursor: pointer; display: inline-flex; align-items: center; gap: 5px; font-weight: 500; }
    .share-link:hover { text-decoration: underline; }
    .short-desc { font-size: 14px; color: var(--mid); line-height: 1.7; margin-bottom: 16px; }

    .price-line { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .current-price { font-size: 34px; font-weight: 700; color: var(--dark); font-family: 'Cormorant Garamond', serif; line-height: 1; }
    .original-price { font-size: 16px; color: #aaa; text-decoration: line-through; margin-left: 10px; }
    .discount-tag { display: inline-block; background: #e8f5e9; color: #2e7d32; font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 20px; margin-left: 10px; vertical-align: middle; }
    .gst-note { font-size: 12px; color: var(--mid); margin: 6px 0 0; }
    .purity-pill {
        display: inline-flex; align-items: center; gap: 8px;
        border: 1px solid var(--border); border-radius: 40px; padding: 8px 16px;
        font-size: 12px; font-weight: 500; color: var(--dark); background: #fff;
    }
    .purity-pill i { color: var(--gold-dark); }

    .feature-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin: 18px 0; }
    .feature-card {
        display: flex; align-items: center; gap: 8px; padding: 10px 10px;
        border: 1px solid var(--border); border-radius: 12px; background: #fff;
    }
    .feature-card i { font-size: 22px; color: var(--gold-dark); flex-shrink: 0; }
    .feature-card b { display: block; font-size: 11px; font-weight: 600; line-height: 1.2; color: var(--dark); }
    .feature-card small { display: block; font-size: 10px; color: var(--mid); line-height: 1.25; margin-top: 2px; }

    .option-label { font-size: 12px; font-weight: 500; color: var(--mid); margin-bottom: 8px; }
    .option-label b { color: var(--dark); font-weight: 600; }

    /* ===== COLOR / FINISH SWATCHES ===== */
    .color-options { display: flex; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
    .color-opt {
        display: flex; align-items: center; gap: 10px;
        padding: 8px 16px 8px 8px; border: 1.5px solid var(--border); border-radius: 40px;
        background: #fff; cursor: pointer; transition: all .2s;
        font-size: 13px; font-weight: 500; color: var(--dark);
    }
    .color-opt:hover { border-color: var(--gold); }
    .color-opt.active { border: 2px solid var(--gold-dark); background: var(--gold-pale); box-shadow: 0 0 0 3px rgba(160,120,48,.18); }
    .color-dot { width: 26px; height: 26px; border-radius: 50%; border: 1px solid rgba(0,0,0,.15); flex-shrink: 0; }
    .color-dot.gold      { background: linear-gradient(135deg, #f6e27a 0%, #c9a84c 50%, #a07830 100%); }
    .color-dot.rosegold  { background: linear-gradient(135deg, #f7d3c4 0%, #e0a080 50%, #b76e79 100%); }
    .color-dot.rhodium   { background: linear-gradient(135deg, #ffffff 0%, #d9dde2 50%, #9aa1a9 100%); }
    @media (max-width: 480px) { .color-opt { padding: 6px 12px 6px 6px; font-size: 12px; } .color-dot { width: 22px; height: 22px; } }
    .qty-stock-row { display: flex; align-items: center; gap: 20px; margin-bottom: 16px; flex-wrap: wrap; }
    .qty-box { display: inline-flex; align-items: center; border: 1px solid var(--border); border-radius: 40px; overflow: hidden; }
    .qty-btn { width: 40px; height: 40px; background: none; border: none; font-size: 18px; cursor: pointer; color: var(--dark); }
    .qty-btn:hover { background: var(--gold-pale); }
    .qty-input { width: 44px; text-align: center; border: none; font-size: 15px; font-weight: 600; background: transparent; outline: none; }

    .stock-status { display: flex; align-items: center; gap: 10px; }
    .stock-dot { width: 22px; height: 22px; border-radius: 50%; background: #fdeaea; display: flex; align-items: center; justify-content: center; }
    .stock-dot::after { content: ''; width: 10px; height: 10px; border-radius: 50%; background: #e53935; }
    .stock-status.in .stock-dot { background: #e8f5e9; }
    .stock-status.in .stock-dot::after { background: #2e7d32; }
    .stock-status b { display: block; font-size: 13px; color: #c62828; line-height: 1.2; }
    .stock-status.in b { color: #2e7d32; }
    .stock-status small { font-size: 11px; color: var(--mid); }

    .cta-row { display: flex; gap: 12px; margin-bottom: 4px; }
    .cta-row form { flex: 1.4; display: flex; }
    .btn-addcart, .btn-buynow, .btn-disabled, .btn-notify {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        border-radius: 40px; padding: 14px 22px; font-weight: 600; font-size: 13px;
        letter-spacing: .8px; text-transform: uppercase; cursor: pointer;
        transition: all .25s; text-decoration: none; flex: 1; width: 100%;
    }
    .btn-addcart { background: var(--dark); color: #fff; border: 2px solid var(--dark); }
    .btn-addcart:hover { background: var(--gold-dark); border-color: var(--gold-dark); color: #fff; }
    .btn-buynow { background: #fff; color: var(--gold-dark); border: 2px solid var(--gold-dark); }
    .btn-buynow:hover { background: var(--gold-dark); color: #fff; }
    .btn-disabled { background: #8e8e8e; color: #fff; border: 2px solid #8e8e8e; cursor: not-allowed; flex: 1.4; }
    .btn-notify { background: #fff; color: var(--gold-dark); border: 2px solid var(--gold-dark); text-transform: none; letter-spacing: .3px; font-size: 14px; }
    .btn-notify:hover { background: var(--gold-dark); color: #fff; }

    .trust-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; padding: 16px 0; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); margin: 18px 0 6px; }
    .trust-item { display: flex; align-items: center; gap: 8px; }
    .trust-item i { font-size: 22px; color: var(--gold-dark); flex-shrink: 0; }
    .trust-item b { display: block; font-size: 11px; font-weight: 600; line-height: 1.2; }
    .trust-item small { display: block; font-size: 10px; color: var(--mid); }

    /* accordion */
    .acc { border-bottom: 1px solid var(--border); }
    .acc summary {
        list-style: none; cursor: pointer; display: flex; align-items: center; gap: 12px;
        padding: 15px 4px; font-size: 14px; font-weight: 500; color: var(--dark);
    }
    .acc summary::-webkit-details-marker { display: none; }
    .acc summary i.lead { font-size: 18px; color: var(--gold-dark); }
    .acc summary i.chev { margin-left: auto; font-size: 13px; transition: transform .2s; }
    .acc[open] summary i.chev { transform: rotate(180deg); }
    .acc-body { padding: 0 4px 18px 34px; font-size: 14px; color: var(--mid); line-height: 1.8; }
    .acc-body p { margin-bottom: 8px; }
    .desc-content { font-size: 14px; line-height: 1.85; color: var(--mid); margin-bottom: 14px; }
    .desc-content p { margin-bottom: 10px; }
    .desc-content ul, .desc-content ol { padding-left: 20px; margin-bottom: 10px; }
    .desc-content strong { color: var(--dark); }
    .spec-table { width: 100%; font-size: 13px; }
    .spec-table tr { border-bottom: 1px solid var(--border); }
    .spec-table td { padding: 9px 6px; vertical-align: top; }
    .spec-table td:first-child { color: var(--mid); font-weight: 500; width: 42%; }
    .spec-table tr:last-child { border-bottom: none; }

    @media (max-width: 767px) {
        .feature-grid, .trust-row { grid-template-columns: repeat(2, 1fr); }
        .cta-row { flex-direction: column; }
        .current-price { font-size: 28px; }
        .view3d-btn, .tryon-btn { padding: 7px 12px; font-size: 11px; }
        .tryon-btn { left: auto; right: 58px; }
        .thumb { flex-basis: calc((100% - 30px) / 4); }
    }

    /* ========== REVIEWS ========== */
    .reviews-section { background: var(--bg); border: 1px solid var(--border); border-radius: 16px; padding: 22px; margin-top: 34px; }
    .reviews-section h3 { font-family: 'Cormorant Garamond', serif; font-size: 24px; font-weight: 700; margin-bottom: 14px; }
    .review-card { padding: 18px 0; border-bottom: 1px solid var(--border); }
    .review-card:last-child { border-bottom: none; }
    .reviewer-name { font-weight: 600; font-size: 14px; }
    .review-date { font-size: 12px; color: #aaa; margin-left: 8px; }
    .review-stars { color: var(--gold); font-size: 13px; margin: 4px 0; }
    .review-text { font-size: 14px; color: var(--mid); line-height: 1.6; }
    .review-photos { display: flex; gap: 8px; margin-top: 10px; flex-wrap: wrap; }
    .review-photos img { width: 64px; height: 64px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); cursor: pointer; }
    .review-upload-zone { border: 2px dashed var(--border); border-radius: 12px; padding: 16px; text-align: center; cursor: pointer; transition: all .2s; color: var(--mid); font-size: 13px; background: #fff; }
    .review-upload-zone:hover, .review-upload-zone.dragover { border-color: var(--gold); background: var(--gold-pale); }
    .review-upload-zone i { font-size: 22px; color: var(--gold); display: block; margin-bottom: 6px; }
    .review-upload-hint { font-size: 11px; color: #aaa; margin-top: 4px; }
    .review-preview-row { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 12px; }
    .review-preview-item { position: relative; width: 76px; height: 76px; border-radius: 10px; overflow: hidden; border: 1px solid var(--border); }
    .review-preview-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .review-preview-remove { position: absolute; top: 3px; right: 3px; width: 20px; height: 20px; border-radius: 50%; background: rgba(0,0,0,.65); color: #fff; border: none; font-size: 11px; cursor: pointer; display: flex; align-items: center; justify-content: center; }
    .review-preview-remove:hover { background: #c62828; }

    /* ========== YOU MAY ALSO LIKE ========== */
    .related-wrap, .related-wrap .product-card { font-family: 'Rubik', sans-serif; }
    .section-heading { text-align: center; margin-bottom: 1.6rem; width: 100%; }
    .section-heading h2 { font-family: 'Rubik', sans-serif; font-weight: 600; color: var(--ink); font-size: 24px; text-transform: uppercase; letter-spacing: 2px; display: inline-block; margin: 0; padding-bottom: 8px; }
    .section-heading h2::before, .section-heading h2::after { display: none; }
    .section-heading h2 span.line { display: block; width: 50px; height: 2px; background: var(--gold); margin: 8px auto 0; border-radius: 2px; }

    .product-card { position: relative; background: #fff; border-radius: 20px; overflow: hidden; border: 1px solid #eee2cf; box-shadow: 0 4px 20px rgba(0,0,0,.06); transition: transform .3s, box-shadow .3s; }
    .product-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(201,166,107,.28); border-color: var(--gold); }

    .product-card .img-frame { position: relative; display: block; overflow: hidden; background: #fff; cursor: pointer; aspect-ratio: 4 / 5; }

    .product-card .img-frame > img.mainProductImg,
    .product-card .img-frame > img.hoverProductImg {
        position: absolute; inset: 0; width: 100%; height: 100%;
        object-fit: contain; object-position: center; display: block;
        background: #fff; transition: opacity .2s ease;
    }
    .product-card .img-frame > img.hoverProductImg { opacity: 0; z-index: 1; }
    .product-card .img-frame:hover > img.hoverProductImg { opacity: 1; }
    .product-card.thumb-mode .img-frame > img.hoverProductImg { opacity: 0 !important; }

    .discount-ribbon { position: absolute; top: 18px; left: -38px; background: linear-gradient(135deg, #e94057, #c81e3a); color: #fff; font-size: .72rem; font-weight: 700; letter-spacing: .04em; padding: 5px 46px; transform: rotate(-45deg); box-shadow: 0 4px 10px rgba(0,0,0,.3); z-index: 5; }
    .wishlist-icon { position: absolute; top: 14px; right: 14px; z-index: 5; }
    .wishlist-btn { width: 38px; height: 38px; background: rgba(255,255,255,.92); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: none; cursor: pointer; box-shadow: 0 3px 8px rgba(0,0,0,.18); transition: all .25s; color: var(--ink); }
    .wishlist-btn:hover { background: var(--gold); color: #fff; transform: scale(1.08); }
    .product-card .card-body { padding: 18px 18px 20px; }

    .product-card .card-title {
        font-family: 'Rubik', sans-serif; font-weight: 500; font-size: 1.02rem; color: var(--ink);
        margin: 0 0 6px; line-height: 1.3; text-transform: none; letter-spacing: 0;
        white-space: normal; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
        overflow: hidden; min-height: 2.6em;
    }
    .card-subline { font-size: .7rem; color: #a8967a; letter-spacing: .08em; text-transform: uppercase; margin-bottom: 8px; }
    .card-rating-row { display: flex; align-items: center; gap: 6px; margin-bottom: 10px; }
    .card-rating-stars { color: var(--gold-dark); font-size: .8rem; letter-spacing: 1px; }
    .card-rating-count { font-size: .75rem; color: #999; }
    .price-row { display: flex; align-items: baseline; gap: 10px; margin-bottom: 14px; flex-wrap: wrap; }
    .price { font-weight: 600; font-size: 1.15rem; color: var(--ink); }
    .price-new { color: #b5192f; }
    .price-strike { font-size: .82rem; color: #b6b6b6; text-decoration: line-through; }
    .card-btn-group { display: flex; align-items: stretch; gap: 8px; margin-top: 4px; }
    .btn-cart { flex: 1 1 auto; min-width: 0; background: linear-gradient(135deg, #2a2a2a, var(--ink)); color: #fff; font-size: .78rem; font-weight: 500; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; padding: 0 12px; height: 44px; border: none; border-radius: 12px; box-shadow: 0 6px 14px rgba(0,0,0,.16); transition: all .25s; display: inline-flex; align-items: center; justify-content: center; gap: 7px; cursor: pointer; }
    .btn-cart:hover { background: linear-gradient(135deg, var(--gold), var(--gold-dark)); transform: translateY(-2px); }
    .btn-cart.added, .btn-cart.added:hover { background: linear-gradient(135deg, #22a45b, #1d8a4a); }
    .btn-cart:disabled, .btn-cart.out-of-stock { background: #9a9a9a; box-shadow: none; cursor: not-allowed; opacity: .75; transform: none; }
    .btn-view { flex: 0 0 44px; width: 44px; height: 44px; background: #fff; color: var(--ink); border: 1.5px solid var(--gold); border-radius: 12px; text-decoration: none; transition: all .25s; display: inline-flex; align-items: center; justify-content: center; }
    .btn-view:hover { background: var(--gold); color: #fff; transform: translateY(-2px); }

    /* Out of stock (related) */
    .product-card.is-out .img-frame > img { filter: grayscale(1) brightness(1.08); }
    .out-of-stock-tag { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(29,29,29,.88); color: #fff; font-size: .78rem; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; padding: 8px 18px; border-radius: 30px; z-index: 6; white-space: nowrap; pointer-events: none; }

    /* Circular thumbnails (multi image) */
    .img-thumbs { position: absolute; bottom: 10px; left: 10px; display: flex; gap: 6px; opacity: 0; transform: translateY(8px); transition: all .25s; z-index: 6; max-width: calc(100% - 20px); overflow-x: auto; scrollbar-width: none; }
    .img-thumbs::-webkit-scrollbar { display: none; }
    .product-card:hover .img-thumbs { opacity: 1; transform: translateY(0); }
    .img-thumb { width: 30px; height: 30px; border-radius: 50%; overflow: hidden; border: 2px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,.3); cursor: pointer; flex-shrink: 0; transition: transform .15s; background: #fff; }
    .img-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .img-thumb:hover { transform: scale(1.15); }
    .img-thumb.active { border-color: var(--gold); }
    @media (max-width: 576px) {
        .product-card .card-body { padding: 12px 12px 14px; }
        .product-card .card-title { font-size: .92rem; }
        .btn-cart { font-size: .68rem; height: 40px; padding: 0 8px; border-radius: 10px; }
        .btn-view { flex: 0 0 40px; width: 40px; height: 40px; border-radius: 10px; }
        .out-of-stock-tag { font-size: .65rem; padding: 6px 12px; }
    }
    .fly-cart-clone { position: fixed; z-index: 999999; border-radius: 50%; object-fit: cover; pointer-events: none; box-shadow: 0 6px 20px rgba(0,0,0,.35); transition: left .8s cubic-bezier(.5,-.4,.4,1.4), top .8s cubic-bezier(.5,-.4,.4,1.4), width .8s, height .8s, opacity .8s; }
    .cart-bump { animation: cartBump .4s ease; }
    @keyframes cartBump { 0% { transform: scale(1); } 50% { transform: scale(1.5); } 100% { transform: scale(1); } }

    /* ========== MODALS (3D / try-on / lightbox / share) ========== */
    .modal-3d-overlay { display: none; position: fixed; inset: 0; background: rgba(10,10,10,.88); z-index: 2000; align-items: center; justify-content: center; }
    .modal-3d-overlay.open { display: flex; }
    .modal-3d-box { position: relative; width: min(92vw, 720px); height: min(80vh, 620px); background: #111; border-radius: 18px; overflow: hidden; border: 1px solid #333; }
    #product3dCanvas { width: 100%; height: 100%; display: block; cursor: grab; touch-action: none; }
    .modal-3d-close { position: absolute; top: 14px; right: 14px; width: 38px; height: 38px; border-radius: 50%; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.25); color: #fff; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 3; }
    .modal-3d-close:hover { background: rgba(255,255,255,.2); }
    .modal-3d-hint { position: absolute; bottom: 16px; left: 50%; transform: translateX(-50%); color: #ccc; font-size: 12px; background: rgba(255,255,255,.08); padding: 6px 16px; border-radius: 30px; pointer-events: none; z-index: 3; }
    .modal-3d-loading { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; color: #aaa; font-size: 13px; z-index: 2; }
    .brand-watermark { position: absolute; z-index: 3; pointer-events: none; font-family: 'Cormorant Garamond', serif; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: rgba(255,255,255,.35); user-select: none; }
    .modal-3d-box .brand-watermark { bottom: 16px; right: 20px; font-size: 15px; color: rgba(201,168,76,.55); }

    .lightbox-img { max-width: 92vw; max-height: 88vh; border-radius: 12px; background: #fff; object-fit: contain; }

    .tryon-box { position: relative; width: min(94vw, 560px); max-height: 88vh; background: #17171a; border-radius: 18px; border: 1px solid #333; padding: 22px; display: flex; flex-direction: column; align-items: center; overflow-y: auto; }
    .tryon-upload-zone { width: 100%; border: 2px dashed rgba(201,168,76,.5); border-radius: 14px; padding: 46px 20px; text-align: center; color: #ccc; font-size: 13px; margin-top: 20px; }
    .tryon-upload-zone i { color: var(--gold); }
    .tryon-upload-zone p { margin: 12px 0 18px; line-height: 1.6; }
    .tryon-upload-zone .btn-addcart { width: auto; display: inline-flex; flex: none; }
    .tryon-canvas-wrap { width: 100%; margin-top: 16px; display: flex; flex-direction: column; align-items: center; }
    .tryon-stage { position: relative; max-width: 100%; display: inline-block; border-radius: 14px; overflow: hidden; background: #000; touch-action: none; }
    .tryon-bg-img { display: block; max-width: 100%; max-height: 60vh; width: auto; height: auto; }
    .tryon-product-img { position: absolute; top: 0; left: 0; width: 120px; cursor: grab; filter: drop-shadow(0 3px 8px rgba(0,0,0,.5)); touch-action: none; user-select: none; -webkit-user-drag: none; }
    .tryon-stage .brand-watermark { bottom: 10px; right: 14px; font-size: 12px; color: rgba(255,255,255,.5); }
    .tryon-controls { width: 100%; margin-top: 18px; display: flex; flex-wrap: wrap; gap: 14px; align-items: center; justify-content: center; font-size: 12px; color: #ccc; }
    .tryon-controls label { display: flex; flex-direction: column; gap: 4px; align-items: center; }
    .tryon-controls input[type="range"] { width: 130px; accent-color: var(--gold); }
    .tryon-controls .btn-addcart, .tryon-controls .btn-buynow { padding: 9px 18px; font-size: 12px; width: auto; flex: none; }
    .tryon-hint { font-size: 11px; color: #999; margin-top: 10px; text-align: center; }

    /* ========== SHARE MODAL ========== */
    .share-box { position: relative; width: min(92vw, 420px); background: #fff; border-radius: 18px; padding: 24px 22px 22px; box-shadow: 0 20px 50px rgba(0,0,0,.35); }
    .share-box h5 { font-family: 'Cormorant Garamond', serif; font-size: 24px; font-weight: 700; margin: 0 0 4px; color: var(--dark); }
    .share-box .share-sub { font-size: 13px; color: var(--mid); margin: 0 0 18px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-right: 30px; }
    .share-close { position: absolute; top: 14px; right: 14px; width: 34px; height: 34px; border-radius: 50%; background: var(--bg); border: 1px solid var(--border); color: var(--dark); cursor: pointer; display: flex; align-items: center; justify-content: center; }
    .share-close:hover { background: var(--dark); color: #fff; }
    .share-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 18px; }
    .share-item { display: flex; flex-direction: column; align-items: center; gap: 6px; text-decoration: none; color: var(--dark); font-size: 11px; font-weight: 500; background: none; border: none; cursor: pointer; padding: 0; }
    .share-item .ic { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 22px; color: #fff; transition: transform .2s; }
    .share-item:hover .ic { transform: translateY(-3px); }
    .share-item.wa .ic { background: #25d366; }
    .share-item.fb .ic { background: #1877f2; }
    .share-item.tw .ic { background: #111; }
    .share-item.tg .ic { background: #229ed9; }
    .share-item.ml .ic { background: #ea4335; }
    .share-item.sm .ic { background: var(--gold-dark); }
    .share-copy { display: flex; align-items: center; gap: 8px; border: 1px solid var(--border); border-radius: 40px; padding: 6px 6px 6px 16px; background: var(--bg); }
    .share-copy input { flex: 1; min-width: 0; border: none; background: transparent; font-size: 12px; color: var(--mid); outline: none; }
    .share-copy button { background: var(--dark); color: #fff; border: none; border-radius: 40px; padding: 8px 16px; font-size: 12px; font-weight: 600; cursor: pointer; transition: background .2s; white-space: nowrap; }
    .share-copy button:hover { background: var(--gold-dark); }

    /* ========== TOAST ========== */
    .toast-container { position: fixed; top: 22px; right: 22px; z-index: 5000; display: flex; flex-direction: column; gap: 12px; pointer-events: none; }
    .toast-msg {
        position: relative; display: flex; align-items: center; gap: 12px;
        background: #fff; color: var(--dark);
        padding: 14px 14px 16px 14px; border-radius: 14px;
        border: 1px solid var(--border);
        box-shadow: 0 14px 34px rgba(160,120,48,.22), 0 2px 6px rgba(0,0,0,.06);
        min-width: 280px; max-width: 380px; overflow: hidden;
        font-size: 14px; font-weight: 500;
        opacity: 0; transform: translateY(-14px) scale(.98);
        transition: opacity .3s ease, transform .3s ease; pointer-events: auto;
    }
    .toast-msg.show { opacity: 1; transform: translateY(0) scale(1); }
    .toast-msg .toast-icon {
        width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 17px;
    }
    .toast-msg.success .toast-icon { background: var(--gold-pale); color: var(--gold-dark); }
    .toast-msg.error .toast-icon   { background: #fdeaea; color: #c62828; }
    .toast-msg .toast-text { flex: 1; line-height: 1.4; }
    .toast-msg .toast-close { background: none; border: none; color: #b5ab97; cursor: pointer; padding: 2px; font-size: 16px; line-height: 1; }
    .toast-msg .toast-close:hover { color: var(--dark); }
    .toast-msg::after {
        content: ''; position: absolute; left: 0; bottom: 0; height: 3px; width: 100%;
        background: linear-gradient(90deg, var(--gold-light), var(--gold-dark));
        transform-origin: left; animation: toastBar 3s linear forwards;
    }
    .toast-msg.error::after { background: linear-gradient(90deg, #ef9a9a, #c62828); }
    @keyframes toastBar { from { transform: scaleX(1); } to { transform: scaleX(0); } }
    @media (max-width: 576px) { .toast-container { left: 14px; right: 14px; top: 14px; } .toast-msg { min-width: 0; max-width: 100%; } }

    /* ========== DESCRIPTION SECTION ========== */
    .desc-section { margin-top: 34px; padding: 26px 28px; background: var(--gold-pale); border: 1px solid var(--border); border-radius: 16px; }
    .desc-section h3 { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 700; margin: 0 0 16px; color: var(--dark); display: flex; align-items: center; gap: 12px; }
    .desc-section h3::after { content: ''; flex: 1; height: 1px; background: linear-gradient(90deg, var(--gold), transparent); }
    .desc-section .desc-content { font-size: 15px; line-height: 1.9; color: #555; margin: 0; }
    .desc-section .desc-content p { margin-bottom: 12px; }
    .desc-section .desc-content ul, .desc-section .desc-content ol { padding-left: 22px; margin-bottom: 12px; }
    .desc-section .desc-content li { margin-bottom: 5px; }
    .desc-section .desc-content img { max-width: 100%; height: auto; border-radius: 10px; }
    .desc-clamp { position: relative; overflow: hidden; }
    .desc-clamp.collapsed { max-height: 190px; }
    .desc-clamp.collapsed::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 70px; background: linear-gradient(to bottom, rgba(250,245,234,0), var(--gold-pale)); pointer-events: none; }
    .desc-toggle { margin-top: 10px; background: none; border: none; color: var(--gold-dark); font-weight: 600; font-size: 13px; letter-spacing: .5px; cursor: pointer; padding: 4px 0; }
    .desc-toggle:hover { text-decoration: underline; }
    @media (max-width: 767px) { .desc-section { padding: 18px 16px; } .desc-section h3 { font-size: 22px; } .desc-clamp.collapsed { max-height: 150px; } }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css"/>

@php
    // ── Gallery images (pehli image = main) ──
    $galleryImages = [];
    if (!empty($product->images) && is_array($product->images)) {
        foreach ($product->images as $img) {
            $galleryImages[] = asset('storage/' . $img);
        }
    }
    if (empty($galleryImages)) {
        $galleryImages[] = $product->main_image_url;
    }

    // Valid discount: discount_price > 0 aur selling_price se kam
    $mainHasDiscount = $product->discount_price > 0 && $product->selling_price > 0 && $product->discount_price < $product->selling_price;
    $mainCurrentPrice = $mainHasDiscount ? $product->discount_price : $product->selling_price;
    $mainPercentOff = $mainHasDiscount
        ? round((($product->selling_price - $product->discount_price) / $product->selling_price) * 100)
        : 0;

    $avgRating = round($product->reviews_avg_rating ?? 0);
    $inStock = $product->stock_qty > 0;

    $mainWishlisted = false;
    if (session('customer_id')) {
        $mainWishlisted = \App\Models\Wishlist::where('customer_id', session('customer_id'))
            ->where('product_id', $product->id)->exists();
    }

    // ✅ Related cards ke liye wishlist IDs (controller se aate hain; na aayein to khaali array)
    $wishlistedIds = $wishlistedIds ?? [];

    // ── Share data ──
    $shareUrl  = url()->current();
    $shareText = 'Check out ' . $product->name . ' for ₹' . number_format($mainCurrentPrice, 2) . ' on Glowia Jewels';

    // ── Colours: sirf wahi jo admin ne is product ke liye select kiye ──
    $allowedColors = ['Gold', 'Rose Gold', 'Rhodium'];
    $rawColors = $product->colors ?? [];
    if (is_string($rawColors)) { $rawColors = json_decode($rawColors, true) ?: []; }
    $productColors = array_values(array_intersect($allowedColors, is_array($rawColors) ? $rawColors : []));
    $colorClassMap = ['Gold' => 'gold', 'Rose Gold' => 'rosegold', 'Rhodium' => 'rhodium'];
    $defaultColor  = $productColors[0] ?? null;
@endphp

<!-- BREADCRUMB -->
<div class="breadcrumb-wrap">
    <div class="container-fluid px-3 px-md-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('collection') }}">Collections</a></li>
                @if($product->category)
                    <li class="breadcrumb-item"><a href="{{ url('/category/'.$product->category->id) }}">{{ $product->category->name }}</a></li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- PRODUCT SECTION -->
<div class="product-section">
    <div class="container-fluid px-3 px-md-4">
        <div class="row g-4 g-lg-5">

            <!-- LEFT: GALLERY -->
            <div class="col-12 col-md-6">
                <div class="gallery-wrap">
                    <div class="gallery-main" id="galleryMain">
                        <img src="{{ $galleryImages[0] }}" alt="{{ $product->name }}" id="mainImgEl">

                        @if($product->is_trending)
                            <span class="img-badge">Trending</span>
                        @elseif($product->is_featured)
                            <span class="img-badge">Featured</span>
                        @else
                            <span class="img-badge">New Arrival</span>
                        @endif

                        <button class="wish-btn {{ $mainWishlisted ? 'active' : '' }}" id="wishBtn" data-product="{{ $product->id }}" aria-label="Add to wishlist">
                            <i class="bi {{ $mainWishlisted ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                        </button>

                        <button type="button" class="share-btn" data-share-open aria-label="Share this product" title="Share">
                            <i class="bi bi-share"></i>
                        </button>

                        @if(count($galleryImages) > 1)
                            <button type="button" class="gal-arrow prev" id="galPrev" aria-label="Previous image"><i class="bi bi-chevron-left"></i></button>
                            <button type="button" class="gal-arrow next" id="galNext" aria-label="Next image"><i class="bi bi-chevron-right"></i></button>
                        @endif

                        <!--<button type="button" class="view3d-btn" id="view3dBtn"><i class="bi bi-arrow-repeat"></i> View in 3D</button>-->
                        <!--<button type="button" class="tryon-btn" id="tryOnBtn"><i class="bi bi-camera"></i> Try It On</button>-->
                        <button type="button" class="expand-btn" id="expandBtn" aria-label="Full screen"><i class="bi bi-arrows-fullscreen"></i></button>

                        <div class="img-zoom-lens" id="zoomLens"></div>
                    </div>
                    <div class="img-zoom-result" id="zoomResult"></div>
                </div>

                @if(count($galleryImages) > 1)
                <div class="thumb-row" id="thumbRow">
                    @foreach($galleryImages as $index => $imgUrl)
                    <div class="thumb {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}">
                        <img src="{{ $imgUrl }}" alt="{{ $product->name }} view {{ $index + 1 }}">
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- RIGHT: INFO -->
            <div class="col-12 col-md-6">

                <span class="prod-badge">{{ $product->category->name ?? 'Jewellery' }}</span>
                <h1 class="prod-name">{{ $product->name }}</h1>

                <div class="rating-row">
                    <span class="stars">@for($i = 1; $i <= 5; $i++){{ $i <= $avgRating ? '★' : '☆' }}@endfor</span>
                    <span>({{ $product->reviews_count ?? 0 }} reviews)</span>
                    <span class="sep"></span>
                    @if(($product->reviews_count ?? 0) == 0)
                        <a href="#reviewsSection" style="color:var(--mid); text-decoration:none;">Be the first to review</a>
                    @else
                        <a href="#reviewsSection" style="color:var(--gold-dark); text-decoration:none;">Read reviews</a>
                    @endif
                    <span class="sep"></span>
                    <button type="button" class="share-link" data-share-open><i class="bi bi-share"></i> Share</button>
                </div>

                @if($product->short_description)
                    <p class="short-desc">{{ $product->short_description }}</p>
                @endif

                <div class="price-line">
                    <div>
                        <span class="current-price">₹{{ number_format($mainCurrentPrice, 2) }}</span>
                        @if($mainHasDiscount)
                            <span class="original-price">₹{{ number_format($product->selling_price, 2) }}</span>
                            <span class="discount-tag">{{ $mainPercentOff }}% OFF</span>
                        @endif
                        <p class="gst-note">
                            Inclusive of {{ $product->gst_percent ?? 3 }}.00% GST
                            @if($product->hallmark) &nbsp;·&nbsp; <i class="bi bi-patch-check-fill" style="color:var(--gold);"></i> {{ $product->hallmark }} @endif
                        </p>
                    </div>
                    @if($product->purity)
                        <span class="purity-pill"><i class="bi bi-gem"></i> {{ $product->purity }} <i class="bi bi-chevron-right" style="font-size:11px;color:#999;"></i></span>
                    @endif
                </div>

                <div class="feature-grid">
                    <div class="feature-card"><i class="bi bi-flower1"></i><div><b>Skin Friendly</b><small>Hypoallergenic</small></div></div>
                    <div class="feature-card"><i class="bi bi-award"></i><div><b>Premium Quality</b><small>{{ $product->purity ?? 'Finest Materials' }}</small></div></div>
                    <div class="feature-card"><i class="bi bi-gem"></i><div><b>Tarnish Resistant</b><small>Long Lasting Shine</small></div></div>
                    <div class="feature-card"><i class="bi bi-gift"></i><div><b>Perfect Gift</b><small>For Your Loved Ones</small></div></div>
                </div>

                {{-- ✅ Colour / Finish: sirf tab dikhega jab admin ne is product ke liye colour select kiye ho --}}
                @if(count($productColors))
                    <div class="option-label">Colour / Finish: <b id="colorLabel">{{ $defaultColor }}</b></div>
                    <div class="color-options" id="colorOptions">
                        @foreach($productColors as $i => $color)
                            <button type="button" class="color-opt {{ $i === 0 ? 'active' : '' }}" data-color="{{ $color }}">
                                <span class="color-dot {{ $colorClassMap[$color] }}"></span> {{ $color }}
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="option-label">Quantity</div>
                <div class="qty-stock-row">
                    <div class="qty-box">
                        <button type="button" class="qty-btn" id="minusQty">&#8722;</button>
                        <input type="number" class="qty-input" id="qtyInput" value="1" min="1" max="{{ $inStock ? min($product->stock_qty, 10) : 1 }}" readonly>
                        <button type="button" class="qty-btn" id="plusQty">&#43;</button>
                    </div>

                    @if($inStock)
                        <div class="stock-status in">
                            <span class="stock-dot"></span>
                            <div>
                                <b>In Stock</b>
                                <small>
                                    @if($product->stock_qty <= $product->min_stock && $product->min_stock > 0)
                                        Only {{ $product->stock_qty }} left!
                                    @else
                                        Ready to ship
                                    @endif
                                </small>
                            </div>
                        </div>
                    @else
                        <div class="stock-status">
                            <span class="stock-dot"></span>
                            <div><b>Out of Stock</b><small>Notify me when available</small></div>
                        </div>
                    @endif
                </div>

                <div class="cta-row">
                    @if($inStock)
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" id="cartQty" value="1">
                            @if($defaultColor)
                                <input type="hidden" name="color" id="cartColor" value="{{ $defaultColor }}">
                            @endif
                            <button type="submit" class="btn-addcart" id="addCartBtn"><i class="bi bi-bag-plus"></i> Add to Cart</button>
                        </form>
                        <a href="{{ route('checkout') }}?product_id={{ $product->id }}{{ $defaultColor ? '&color=' . urlencode($defaultColor) : '' }}"
                           id="buyNowBtn"
                           data-base="{{ route('checkout') }}?product_id={{ $product->id }}"
                           class="btn-buynow"><i class="bi bi-lightning-fill"></i> Buy Now</a>
                    @else
                        <button type="button" class="btn-disabled" disabled><i class="bi bi-lock-fill"></i> OUT OF STOCK</button>
                        <a href="{{ route('contact') }}" class="btn-notify"><i class="bi bi-bell"></i> Notify Me</a>
                    @endif
                </div>

                <div class="trust-row">
                    <div class="trust-item"><i class="bi bi-shield-check"></i><div><b>100% Authentic</b><small>Certified Jewellery</small></div></div>
                    <div class="trust-item"><i class="bi bi-arrow-repeat"></i><div><b>Easy Returns</b><small>3 Days Return</small></div></div>
                    <div class="trust-item"><i class="bi bi-truck"></i><div><b>Free Delivery</b><small>On Orders ₹999+</small></div></div>
                    <div class="trust-item"><i class="bi bi-gift"></i><div><b>Gift Wrapping</b><small> Gift Box</small></div></div>
                </div>

                <!-- ACCORDION -->
                <details class="acc" open>
                    <summary><i class="bi bi-file-earmark-text lead"></i> Product Details <i class="bi bi-chevron-down chev"></i></summary>
                    <div class="acc-body">
                        <table class="spec-table">
                            @if($product->brand)<tr><td>Brand</td><td>{{ $product->brand }}</td></tr>@endif
                            @if($product->purity)<tr><td>Purity / Karat</td><td>{{ $product->purity }}</td></tr>@endif
                            @if($product->hallmark)<tr><td>Hallmark</td><td>{{ $product->hallmark }}</td></tr>@endif
                            @if($product->gross_weight && $product->gross_weight > 0)<tr><td>Gross Weight</td><td>{{ $product->gross_weight }} g</td></tr>@endif
                            @if($product->net_weight && $product->net_weight > 0)<tr><td>Net Weight</td><td>{{ $product->net_weight }} g</td></tr>@endif
                            @if($product->gold_weight && $product->gold_weight > 0)<tr><td>Gold Weight</td><td>{{ $product->gold_weight }} g</td></tr>@endif
                            @if($product->diamond_weight && $product->diamond_weight > 0)<tr><td>Diamond Weight</td><td>{{ $product->diamond_weight }} ct</td></tr>@endif
                            @if($product->diamond_clarity)<tr><td>Diamond Clarity</td><td>{{ $product->diamond_clarity }}</td></tr>@endif
                            @if($product->diamond_color)<tr><td>Diamond Colour</td><td>{{ $product->diamond_color }}</td></tr>@endif
                            @if($product->stone_weight && $product->stone_weight > 0)<tr><td>Stone Weight</td><td>{{ $product->stone_weight }} g</td></tr>@endif
                            @if($product->making_charge && $product->making_charge > 0)
                            <tr><td>Making Charges</td><td>{{ $product->making_charge_type === 'percent' ? $product->making_charge . '%' : '₹' . number_format($product->making_charge, 2) }}</td></tr>
                            @endif
                            <tr><td>GST</td><td>{{ $product->gst_percent ?? 3 }}%</td></tr>
                            @if($product->hsn_code)<tr><td>HSN Code</td><td>{{ $product->hsn_code }}</td></tr>@endif
                            <tr><td>SKU</td><td>{{ $product->sku ?? 'GJ-' . $product->id }}</td></tr>
                            <tr><td>Country of Origin</td><td>India</td></tr>
                        </table>
                    </div>
                </details>

                <details class="acc">
                    <summary><i class="bi bi-truck lead"></i> Shipping &amp; Delivery <i class="bi bi-chevron-down chev"></i></summary>
                    <div class="acc-body">
                        <p><strong>Standard Delivery:</strong> 5-8 business days. FREE on orders above ₹999.</p>
                        <!--<p><strong>Express Delivery:</strong> 1–2 business days (₹99).</p>-->
                    </div>
                </details>

                <details class="acc">
                    <summary><i class="bi bi-arrow-repeat lead"></i> Returns &amp; Exchange <i class="bi bi-chevron-down chev"></i></summary>
                    <div class="acc-body">
                        <p>Easy 3-day returns. Product must be unused and in original packaging T&C.</p>
                    </div>
                </details>

                <details class="acc">
                    <summary><i class="bi bi-droplet lead"></i> Care Instructions <i class="bi bi-chevron-down chev"></i></summary>
                    <div class="acc-body">
                        <p>Keep away from water, perfume and chemicals. Store in the box provided, away from moisture. Wipe gently with a soft dry cloth after wearing.</p>
                    </div>
                </details>

            </div>
        </div>

        <!-- ====== DESCRIPTION (alag section) ====== -->
        @if(!empty(trim(strip_tags($product->description ?? ''))))
        <div class="desc-section" id="descSection">
            <h3>About This Product</h3>
            <div class="desc-clamp" id="descClamp">
                <div class="desc-content">{!! $product->description !!}</div>
            </div>
            <button type="button" class="desc-toggle" id="descToggle" style="display:none;">Read More <i class="bi bi-chevron-down"></i></button>
        </div>
        @endif

        <!-- ====== REVIEWS ====== -->
        <!--<div class="reviews-section" id="reviewsSection">-->
        <!--    <h3>Customer Reviews ({{ $product->reviews_count ?? 0 }})</h3>-->

        <!--    @forelse($product->reviews ?? [] as $review)-->
        <!--    <div class="review-card">-->
        <!--        <div>-->
        <!--            <span class="reviewer-name">{{ $review->user->name }}</span>-->
        <!--            <span class="review-date">{{ $review->created_at->format('d M Y') }}</span>-->
        <!--        </div>-->
        <!--        <div class="review-stars">@for($i = 1; $i <= 5; $i++){{ $i <= $review->rating ? '★' : '☆' }}@endfor</div>-->
        <!--        <p class="review-text">{{ $review->comment }}</p>-->
        <!--        @if(!empty($review->images) && is_array($review->images))-->
        <!--        <div class="review-photos">-->
        <!--            @foreach($review->images as $photo)-->
        <!--            <img src="{{ asset('storage/' . $photo) }}" alt="Review photo" onclick="window.open(this.src, '_blank')">-->
        <!--            @endforeach-->
        <!--        </div>-->
        <!--        @endif-->
        <!--    </div>-->
        <!--    @empty-->
        <!--    <p style="color: var(--mid); font-size: 14px;">No reviews yet. Be the first to review this product!</p>-->
        <!--    @endforelse-->

        <!--    @auth-->
        <!--    <div style="margin-top: 24px; padding-top: 22px; border-top: 1px solid var(--border);">-->
        <!--        <h6 style="font-weight: 600; margin-bottom: 16px;">Write a Review</h6>-->
        <!--        <form action="{{ route('reviews.store', $product->id) }}" method="POST" enctype="multipart/form-data" id="reviewForm">-->
        <!--            @csrf-->
        <!--            <input type="hidden" name="product_id" value="{{ $product->id }}">-->
        <!--            <div class="mb-3">-->
        <!--                <label style="font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block;">Rating</label>-->
        <!--                <select name="rating" class="form-select form-select-sm" style="width: 120px;">-->
        <!--                    <option value="5">★★★★★</option>-->
        <!--                    <option value="4">★★★★</option>-->
        <!--                    <option value="3">★★★</option>-->
        <!--                    <option value="2">★★</option>-->
        <!--                    <option value="1">★</option>-->
        <!--                </select>-->
        <!--            </div>-->
        <!--            <div class="mb-3">-->
        <!--                <label style="font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block;">Your Review</label>-->
        <!--                <textarea name="comment" rows="4" class="form-control" placeholder="Share your experience..." required></textarea>-->
        <!--            </div>-->
        <!--            <div class="mb-3">-->
        <!--                <label style="font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block;">Add Photos <span style="font-weight:400; color:var(--mid);">(optional)</span></label>-->
        <!--                <div class="review-upload-zone" id="reviewUploadZone">-->
        <!--                    <i class="bi bi-camera"></i>-->
        <!--                    <span>Click to upload or drag photos here</span>-->
        <!--                    <div class="review-upload-hint">JPG / PNG, up to 5 photos, max 5MB each</div>-->
        <!--                </div>-->
        <!--                <input type="file" name="review_images[]" id="reviewImagesInput" accept="image/*" multiple hidden>-->
        <!--                <div class="review-preview-row" id="reviewPreviewRow"></div>-->
        <!--            </div>-->
        <!--            <button type="submit" class="btn-addcart" style="width:auto; padding: 10px 26px; font-size: 13px;">Submit Review</button>-->
        <!--        </form>-->
        <!--    </div>-->
        <!--    @else-->
        <!--    <p style="margin-top: 20px; font-size: 14px; color: var(--mid);">-->
        <!--        <a href="{{ route('login') }}" style="color: var(--gold-dark); font-weight: 600;">Login</a> to write a review.-->
        <!--    </p>-->
        <!--    @endauth-->
        <!--</div>-->

        <!-- ====== RELATED PRODUCTS (isi category ke saare products) ====== -->
        <div class="related-wrap" id="related" style="margin-top: 40px;">
            <div class="section-heading">
                <h2>You May Also Like<span class="line"></span></h2>
            </div>

            @if(isset($relatedProducts) && count($relatedProducts) > 0)
            <div class="row g-3 pb-4">
                @foreach($relatedProducts as $related)
                @php
                    $relIsOut = ($related->stock_qty ?? 0) <= 0;

                    // ✅ Ab har card ke liye alag DB query nahi — controller wali list se check
                    $relWishlisted = in_array($related->id, $wishlistedIds);

                    $relRating = $related->reviews_avg_rating ?? $related->rating ?? 4.5;
                    $relReviewCount = $related->reviews_count ?? 0;

                    $relHasDiscount = $related->discount_price > 0 && $related->selling_price > 0 && $related->discount_price < $related->selling_price;
                    $relPercentOff = $relHasDiscount
                        ? round((($related->selling_price - $related->discount_price) / $related->selling_price) * 100)
                        : 0;

                    // Dusri image (hover par dikhegi)
                    $relImgList = (!empty($related->images) && is_array($related->images)) ? array_values($related->images) : [];
                    $relHoverImg = $relImgList[1] ?? null;
                @endphp
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card {{ $relIsOut ? 'is-out' : '' }}">

                        @if($relHasDiscount && $relPercentOff > 0)
                            <div class="discount-ribbon">{{ $relPercentOff }}% OFF</div>
                        @endif

                        <div class="wishlist-icon">
                            <button type="button" class="wishlist-btn wishlistToggle" data-product="{{ $related->id }}" aria-label="Wishlist">
                                <i class="ti {{ $relWishlisted ? 'ti-heart-filled text-danger' : 'ti-heart' }}"></i>
                            </button>
                        </div>

                        <a href="{{ route('product-view', $related->id) }}" class="img-frame text-decoration-none">
                            <img src="{{ $related->main_image_url }}" alt="{{ $related->name }}" class="mainProductImg" loading="lazy">

                            @if($relHoverImg)
                                <img src="{{ asset('storage/'.$relHoverImg) }}" alt="{{ $related->name }}" class="hoverProductImg" loading="lazy">
                            @endif

                            @if($relIsOut)
                                <span class="out-of-stock-tag">Out of Stock</span>
                            @endif

                            @if(count($relImgList) > 1)
                                <div class="img-thumbs">
                                    @foreach($relImgList as $img)
                                        <div class="img-thumb {{ $loop->first ? 'active' : '' }}" data-src="{{ asset('storage/'.$img) }}">
                                            <img src="{{ asset('storage/'.$img) }}" alt="" loading="lazy">
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </a>

                        <div class="card-body">
                            <div class="card-subline">{{ $related->brand ?? 'Glowia Jewels' }}</div>
                            <a href="{{ route('product-view', $related->id) }}" class="text-decoration-none">
                                <h5 class="card-title text-dark">{{ $related->name }}</h5>
                            </a>
                            <div class="card-rating-row">
                                <span class="card-rating-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="ti {{ $i <= round($relRating) ? 'ti-star-filled' : 'ti-star' }}"></i>
                                    @endfor
                                </span>
                                <span class="card-rating-count">{{ number_format($relRating, 1) }} ({{ $relReviewCount }})</span>
                            </div>
                            <div class="price-row">
                                @if($relHasDiscount)
                                    <span class="price price-new">₹{{ number_format($related->discount_price, 2) }}</span>
                                    <span class="price-strike">₹{{ number_format($related->selling_price, 2) }}</span>
                                @else
                                    <span class="price">₹{{ number_format($related->selling_price, 2) }}</span>
                                @endif
                            </div>
                            <div class="card-btn-group">
                                @if(!$relIsOut)
                                    <button type="button" class="btn-cart addToCartBtn" data-product="{{ $related->id }}">
                                        <i class="ti ti-shopping-cart-plus"></i> Add To Cart
                                    </button>
                                @else
                                    <button type="button" class="btn-cart out-of-stock" disabled>Out of Stock</button>
                                @endif
                                <a href="{{ route('product-view', $related->id) }}" class="btn-view" title="View Product" aria-label="View Product">
                                    <i class="ti ti-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- ✅ Pagination links: sirf tab dikhenge jab controller me ->paginate() use ho --}}
            @if(method_exists($relatedProducts, 'links') && method_exists($relatedProducts, 'hasPages') && $relatedProducts->hasPages())
                <div class="d-flex justify-content-center pb-4">
                    {{ $relatedProducts->links() }}
                </div>
            @endif
            @else
            <p style="font-size: 14px; color: var(--mid); text-align:center;">No related products found right now.</p>
            @endif
        </div>
    </div>
</div>

<!-- ====== LIGHTBOX (full screen image) ====== -->
<div class="modal-3d-overlay" id="lightboxOverlay">
    <button class="modal-3d-close" id="lightboxClose" aria-label="Close"><i class="bi bi-x-lg"></i></button>
    <img src="" alt="" class="lightbox-img" id="lightboxImg">
</div>

<!-- ====== SHARE MODAL ====== -->
<div class="modal-3d-overlay" id="shareOverlay">
    <div class="share-box" role="dialog" aria-modal="true" aria-label="Share this product">
        <button type="button" class="share-close" id="shareClose" aria-label="Close share"><i class="bi bi-x-lg"></i></button>
        <h5>Share this piece</h5>
        <p class="share-sub">{{ $product->name }}</p>

        <div class="share-grid">
            <a class="share-item wa" id="shareWa" href="#" target="_blank" rel="noopener"><span class="ic"><i class="bi bi-whatsapp"></i></span>WhatsApp</a>
            <a class="share-item fb" id="shareFb" href="#" target="_blank" rel="noopener"><span class="ic"><i class="bi bi-facebook"></i></span>Facebook</a>
            <a class="share-item tw" id="shareTw" href="#" target="_blank" rel="noopener"><span class="ic"><i class="bi bi-twitter-x"></i></span>X</a>
            <a class="share-item tg" id="shareTg" href="#" target="_blank" rel="noopener"><span class="ic"><i class="bi bi-telegram"></i></span>Telegram</a>
            <a class="share-item ml" id="shareMl" href="#"><span class="ic"><i class="bi bi-envelope"></i></span>Email</a>
            <a class="share-item sm" id="shareSms" href="#"><span class="ic"><i class="bi bi-chat-dots"></i></span>SMS</a>
        </div>

        <div class="share-copy">
            <input type="text" id="shareLinkInput" value="{{ $shareUrl }}" readonly>
            <button type="button" id="shareCopyBtn"><i class="bi bi-link-45deg"></i> Copy link</button>
        </div>
    </div>
</div>

<!-- ====== 3D VIEW MODAL ====== -->
<div class="modal-3d-overlay" id="modal3dOverlay">
    <div class="modal-3d-box">
        <button class="modal-3d-close" id="modal3dClose" aria-label="Close 3D view"><i class="bi bi-x-lg"></i></button>
        <div class="modal-3d-loading" id="modal3dLoading">Loading 3D view…</div>
        <canvas id="product3dCanvas"></canvas>
        <span class="brand-watermark">Glowia</span>
        <div class="modal-3d-hint">Drag to rotate • Scroll to zoom</div>
    </div>
</div>

<!-- ====== TRY IT ON MODAL ====== -->
<div class="modal-3d-overlay" id="tryOnOverlay">
    <div class="tryon-box">
        <button class="modal-3d-close" id="tryOnClose" aria-label="Close try-on"><i class="bi bi-x-lg"></i></button>
        <h5 style="color:#fff; font-family:'Cormorant Garamond', serif; margin:0; text-align:center;">Try It On</h5>

        <div class="tryon-upload-zone" id="tryOnUploadZone">
            <i class="bi bi-cloud-upload" style="font-size:38px;"></i>
            <p>Upload a photo of your hand, ear or neck to see how<br>"{{ $product->name }}" looks on you.</p>
            <input type="file" id="tryOnFileInput" accept="image/*" hidden>
            <button type="button" class="btn-addcart" id="tryOnChooseBtn">Choose Photo</button>
        </div>

        <div class="tryon-canvas-wrap" id="tryOnCanvasWrap" style="display:none;">
            <div class="tryon-stage" id="tryOnStage">
                <img id="tryOnBgImg" class="tryon-bg-img" alt="Your photo">
                <img id="tryOnProductImg" class="tryon-product-img" src="{{ $galleryImages[0] }}" alt="{{ $product->name }}">
                <span class="brand-watermark">Glowia</span>
            </div>
            <div class="tryon-controls">
                <label>Size <input type="range" id="tryOnSize" min="30" max="320" value="120"></label>
                <label>Rotate <input type="range" id="tryOnRotate" min="-180" max="180" value="0"></label>
                <button type="button" class="btn-buynow" id="tryOnReset">New Photo</button>
                <button type="button" class="btn-addcart" id="tryOnDownload"><i class="bi bi-download"></i> Save</button>
            </div>
            <p class="tryon-hint">Drag the jewellery piece to position it, then use the sliders to resize / rotate.</p>
        </div>
    </div>
</div>

<!-- ====== TOAST ====== -->
<div class="toast-container" id="toastContainer"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
<script>
(function () {
    const mainImg = document.getElementById('mainImgEl');

    // ===== GALLERY: thumbs + arrows =====
    const galleryImgs = @json($galleryImages);
    const thumbRow = document.getElementById('thumbRow');
    const thumbs = document.querySelectorAll('.thumb');
    let cur = 0;

    function setImg(i) {
        if (!galleryImgs.length) return;
        cur = (i + galleryImgs.length) % galleryImgs.length;
        mainImg.src = galleryImgs[cur];
        thumbs.forEach((t, k) => t.classList.toggle('active', k === cur));
        const t = thumbs[cur];
        if (t && thumbRow) {
            thumbRow.scrollTo({ left: t.offsetLeft - (thumbRow.clientWidth - t.clientWidth) / 2, behavior: 'smooth' });
        }
    }
    thumbs.forEach((t, k) => t.addEventListener('click', () => setImg(k)));
    document.getElementById('galPrev')?.addEventListener('click', (e) => { e.stopPropagation(); setImg(cur - 1); });
    document.getElementById('galNext')?.addEventListener('click', (e) => { e.stopPropagation(); setImg(cur + 1); });

    // ===== LIGHTBOX =====
    const lbOverlay = document.getElementById('lightboxOverlay');
    const lbImg = document.getElementById('lightboxImg');
    document.getElementById('expandBtn')?.addEventListener('click', () => {
        lbImg.src = mainImg.src;
        lbOverlay.classList.add('open');
    });
    document.getElementById('lightboxClose')?.addEventListener('click', () => lbOverlay.classList.remove('open'));
    lbOverlay?.addEventListener('click', (e) => { if (e.target === lbOverlay) lbOverlay.classList.remove('open'); });

    // ===== QUANTITY =====
    const qtyInput = document.getElementById('qtyInput');
    const cartQty  = document.getElementById('cartQty');
    const maxQty   = parseInt(qtyInput?.max) || 10;
    const updateCartQty = () => { if (cartQty) cartQty.value = qtyInput.value; };
    document.getElementById('minusQty')?.addEventListener('click', () => {
        let v = parseInt(qtyInput.value);
        if (v > 1) { qtyInput.value = v - 1; updateCartQty(); }
    });
    document.getElementById('plusQty')?.addEventListener('click', () => {
        let v = parseInt(qtyInput.value);
        if (v < maxQty) { qtyInput.value = v + 1; updateCartQty(); }
    });

    // ===== COLOR / FINISH SELECT (sirf tab chalega jab colour buttons page par hon) =====
    const colorOpts   = document.querySelectorAll('.color-opt');
    const colorLabel  = document.getElementById('colorLabel');
    const cartColor   = document.getElementById('cartColor');
    const buyNowBtn   = document.getElementById('buyNowBtn');
    colorOpts.forEach(btn => btn.addEventListener('click', function () {
        const color = this.dataset.color;
        colorOpts.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        if (colorLabel) colorLabel.textContent = color;
        if (cartColor) cartColor.value = color;
        if (buyNowBtn) buyNowBtn.href = buyNowBtn.dataset.base + '&color=' + encodeURIComponent(color);
    }));

    // ===== HOVER ZOOM (cursor position == zoomed area) =====
    const zoomWrapEl = document.getElementById('galleryMain');
    const zoomLens   = document.getElementById('zoomLens');
    const zoomResult = document.getElementById('zoomResult');
    const RESULT_SIZE = 420;
    const ZOOM = 2.8;
    const LENS_SIZE = RESULT_SIZE / ZOOM;

    zoomLens.style.width = LENS_SIZE + 'px';
    zoomLens.style.height = LENS_SIZE + 'px';

    function getImgMetrics() {
        const boxW = mainImg.offsetWidth, boxH = mainImg.offsetHeight;
        const natW = mainImg.naturalWidth || boxW, natH = mainImg.naturalHeight || boxH;
        const scale = Math.min(boxW / natW, boxH / natH);
        const dispW = natW * scale, dispH = natH * scale;
        return { boxW, boxH, dispW, dispH, offX: (boxW - dispW) / 2, offY: (boxH - dispH) / 2 };
    }
    function setZoomBackground() {
        if (!mainImg.complete || !mainImg.naturalWidth) return;
        const m = getImgMetrics();
        zoomResult.style.backgroundImage = `url('${mainImg.src}')`;
        zoomResult.style.backgroundSize = (m.dispW * ZOOM) + 'px ' + (m.dispH * ZOOM) + 'px';
    }
    function moveLens(e) {
        if (window.innerWidth < 992) return;
        const m = getImgMetrics();
        const rect = mainImg.getBoundingClientRect();
        let x = e.clientX - rect.left - LENS_SIZE / 2;
        let y = e.clientY - rect.top - LENS_SIZE / 2;
        x = Math.max(0, Math.min(x, m.boxW - LENS_SIZE));
        y = Math.max(0, Math.min(y, m.boxH - LENS_SIZE));
        zoomLens.style.left = x + 'px';
        zoomLens.style.top = y + 'px';
        const bx = (x - m.offX) * ZOOM;
        const by = (y - m.offY) * ZOOM;
        zoomResult.style.backgroundPosition = (-bx) + 'px ' + (-by) + 'px';
    }
    function showZoom() {
        if (window.innerWidth < 992) return;
        zoomLens.style.display = 'block';
        zoomResult.style.display = 'block';
        setZoomBackground();
    }
    function hideZoom() { zoomLens.style.display = 'none'; zoomResult.style.display = 'none'; }
    zoomWrapEl?.addEventListener('mouseenter', showZoom);
    zoomWrapEl?.addEventListener('mousemove', function (e) {
        if (window.innerWidth < 992) return;
        if (e.target.closest('button')) { hideZoom(); return; }
        if (zoomResult.style.display !== 'block') showZoom();
        moveLens(e);
    });
    zoomWrapEl?.addEventListener('mouseleave', hideZoom);
    mainImg.addEventListener('load', () => { if (zoomResult.style.display === 'block') setZoomBackground(); });
    window.addEventListener('resize', () => { if (zoomResult.style.display === 'block') setZoomBackground(); });

    // ===== SHARE =====
    const shareOverlay = document.getElementById('shareOverlay');
    const SHARE_URL   = @json($shareUrl);
    const SHARE_TITLE = @json($product->name);
    const SHARE_TEXT  = @json($shareText);
    const isMobileDevice = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

    (function buildShareLinks() {
        const u = encodeURIComponent(SHARE_URL);
        const t = encodeURIComponent(SHARE_TEXT);
        const both = encodeURIComponent(SHARE_TEXT + ' ' + SHARE_URL);
        document.getElementById('shareWa').href  = 'https://wa.me/?text=' + both;
        document.getElementById('shareFb').href  = 'https://www.facebook.com/sharer/sharer.php?u=' + u;
        document.getElementById('shareTw').href  = 'https://twitter.com/intent/tweet?text=' + t + '&url=' + u;
        document.getElementById('shareTg').href  = 'https://t.me/share/url?url=' + u + '&text=' + t;
        document.getElementById('shareMl').href  = 'mailto:?subject=' + encodeURIComponent(SHARE_TITLE) + '&body=' + both;
        document.getElementById('shareSms').href = 'sms:?&body=' + both;
    })();

    function openShareModal() { shareOverlay.classList.add('open'); }
    function closeShareModal() { shareOverlay.classList.remove('open'); }

    async function handleShare() {
        if (navigator.share && isMobileDevice) {
            try {
                await navigator.share({ title: SHARE_TITLE, text: SHARE_TEXT, url: SHARE_URL });
                return;
            } catch (err) {
                if (err && err.name === 'AbortError') return;
            }
        }
        openShareModal();
    }
    document.querySelectorAll('[data-share-open]').forEach(el => el.addEventListener('click', function (e) {
        e.stopPropagation();
        handleShare();
    }));
    document.getElementById('shareClose')?.addEventListener('click', closeShareModal);
    shareOverlay?.addEventListener('click', (e) => { if (e.target === shareOverlay) closeShareModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeShareModal(); });

    document.getElementById('shareCopyBtn')?.addEventListener('click', async function () {
        const input = document.getElementById('shareLinkInput');
        let ok = false;
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(SHARE_URL);
                ok = true;
            }
        } catch (err) {}
        if (!ok) {
            try { input.select(); input.setSelectionRange(0, 99999); ok = document.execCommand('copy'); } catch (err) {}
        }
        showToast(ok ? 'Link copied to clipboard' : 'Could not copy the link.', ok ? 'success' : 'error');
    });

    // ===== 3D VIEWER =====
    const overlay   = document.getElementById('modal3dOverlay');
    const closeBtn  = document.getElementById('modal3dClose');
    const view3dBtn = document.getElementById('view3dBtn');
    const canvas    = document.getElementById('product3dCanvas');
    const loadingEl = document.getElementById('modal3dLoading');
    let renderer, scene, camera, controls, cube, animId, initialized = false;

    function init3D() {
        if (initialized) return;
        initialized = true;
        scene = new THREE.Scene();
        scene.background = new THREE.Color(0x111111);
        const box = canvas.getBoundingClientRect();
        camera = new THREE.PerspectiveCamera(45, box.width / box.height, 0.1, 100);
        camera.position.set(0, 0, 4.5);
        renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setSize(box.width, box.height);
        scene.add(new THREE.AmbientLight(0xffffff, 0.7));
        const dir1 = new THREE.DirectionalLight(0xffffff, 0.9); dir1.position.set(3, 4, 5); scene.add(dir1);
        const dir2 = new THREE.DirectionalLight(0xc9a84c, 0.4); dir2.position.set(-4, -2, -3); scene.add(dir2);
        const loader = new THREE.TextureLoader();
        loader.crossOrigin = 'anonymous';
        loader.load(mainImg.src, function (texture) {
            texture.colorSpace = THREE.SRGBColorSpace || texture.colorSpace;
            const sideMat = new THREE.MeshStandardMaterial({ color: 0xd8c99a, metalness: 0.6, roughness: 0.35 });
            const faceMat = new THREE.MeshStandardMaterial({ map: texture, metalness: 0.15, roughness: 0.55 });
            cube = new THREE.Mesh(new THREE.BoxGeometry(2.6, 2.6, 0.35), [sideMat, sideMat, sideMat, sideMat, faceMat, faceMat]);
            scene.add(cube);
            loadingEl.style.display = 'none';
            animate();
        }, undefined, function () { loadingEl.textContent = 'Could not load image for 3D preview.'; });
        controls = new THREE.OrbitControls(camera, renderer.domElement);
        controls.enableDamping = true; controls.dampingFactor = 0.08; controls.enablePan = false;
        controls.minDistance = 2.5; controls.maxDistance = 7;
        controls.autoRotate = true; controls.autoRotateSpeed = 1.6;
        window.addEventListener('resize', onResize3D);
    }
    function onResize3D() {
        if (!renderer || !overlay.classList.contains('open')) return;
        const box = canvas.getBoundingClientRect();
        camera.aspect = box.width / box.height;
        camera.updateProjectionMatrix();
        renderer.setSize(box.width, box.height);
    }
    function animate() { animId = requestAnimationFrame(animate); controls.update(); renderer.render(scene, camera); }
    function open3DModal() {
        overlay.classList.add('open');
        loadingEl.style.display = cube ? 'none' : 'flex';
        if (!initialized) { init3D(); } else { onResize3D(); if (!animId) animate(); }
    }
    function close3DModal() {
        overlay.classList.remove('open');
        if (controls) controls.autoRotate = true;
        if (animId) { cancelAnimationFrame(animId); animId = null; }
    }
    view3dBtn?.addEventListener('click', open3DModal);
    closeBtn?.addEventListener('click', close3DModal);
    overlay?.addEventListener('click', (e) => { if (e.target === overlay) close3DModal(); });
    canvas.addEventListener('pointerdown', () => { if (controls) controls.autoRotate = false; });

    // ===== TRY IT ON =====
    const tryOnBtn = document.getElementById('tryOnBtn');
    const tryOnOverlay = document.getElementById('tryOnOverlay');
    const tryOnUploadZone = document.getElementById('tryOnUploadZone');
    const tryOnFileInput = document.getElementById('tryOnFileInput');
    const tryOnCanvasWrap = document.getElementById('tryOnCanvasWrap');
    const tryOnStage = document.getElementById('tryOnStage');
    const tryOnBgImg = document.getElementById('tryOnBgImg');
    const tryOnProductImg = document.getElementById('tryOnProductImg');
    const tryOnSize = document.getElementById('tryOnSize');
    const tryOnRotate = document.getElementById('tryOnRotate');

    let tryPosX = 0, tryPosY = 0, trySize = 120, tryRotate = 0;
    let dragging = false, dragOffsetX = 0, dragOffsetY = 0;

    tryOnBtn?.addEventListener('click', () => {
        tryOnProductImg.src = mainImg.src;
        tryOnOverlay.classList.add('open');
    });
    document.getElementById('tryOnClose')?.addEventListener('click', () => tryOnOverlay.classList.remove('open'));
    tryOnOverlay?.addEventListener('click', (e) => { if (e.target === tryOnOverlay) tryOnOverlay.classList.remove('open'); });
    document.getElementById('tryOnChooseBtn')?.addEventListener('click', () => tryOnFileInput.click());

    tryOnFileInput?.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => { tryOnBgImg.src = e.target.result; };
        reader.readAsDataURL(file);
    });
    tryOnBgImg?.addEventListener('load', function () {
        if (!tryOnBgImg.getAttribute('src')) return;
        tryOnUploadZone.style.display = 'none';
        tryOnCanvasWrap.style.display = 'flex';
        requestAnimationFrame(() => {
            const rect = tryOnStage.getBoundingClientRect();
            trySize = Math.min(120, rect.width * 0.3);
            tryOnSize.value = trySize;
            tryRotate = 0; tryOnRotate.value = 0;
            tryPosX = rect.width / 2; tryPosY = rect.height / 2;
            updateProductStyle();
        });
    });
    function updateProductStyle() {
        tryOnProductImg.style.width = trySize + 'px';
        tryOnProductImg.style.left = tryPosX + 'px';
        tryOnProductImg.style.top = tryPosY + 'px';
        tryOnProductImg.style.transform = `translate(-50%, -50%) rotate(${tryRotate}deg)`;
    }
    tryOnSize?.addEventListener('input', function () { trySize = parseFloat(this.value); updateProductStyle(); });
    tryOnRotate?.addEventListener('input', function () { tryRotate = parseFloat(this.value); updateProductStyle(); });

    tryOnProductImg?.addEventListener('pointerdown', function (e) {
        e.preventDefault();
        dragging = true;
        const rect = tryOnStage.getBoundingClientRect();
        dragOffsetX = (e.clientX - rect.left) - tryPosX;
        dragOffsetY = (e.clientY - rect.top) - tryPosY;
    });
    document.addEventListener('pointermove', function (e) {
        if (!dragging) return;
        const rect = tryOnStage.getBoundingClientRect();
        tryPosX = Math.max(0, Math.min(rect.width, (e.clientX - rect.left) - dragOffsetX));
        tryPosY = Math.max(0, Math.min(rect.height, (e.clientY - rect.top) - dragOffsetY));
        updateProductStyle();
    });
    document.addEventListener('pointerup', () => { dragging = false; });

    document.getElementById('tryOnReset')?.addEventListener('click', function () {
        tryOnCanvasWrap.style.display = 'none';
        tryOnUploadZone.style.display = 'block';
        tryOnBgImg.removeAttribute('src');
        tryOnFileInput.value = '';
    });
    document.getElementById('tryOnDownload')?.addEventListener('click', function () {
        if (!tryOnBgImg.naturalWidth) return;
        const stageRect = tryOnStage.getBoundingClientRect();
        const scale = tryOnBgImg.naturalWidth / stageRect.width;
        const c = document.createElement('canvas');
        c.width = tryOnBgImg.naturalWidth; c.height = tryOnBgImg.naturalHeight;
        const ctx = c.getContext('2d');
        ctx.drawImage(tryOnBgImg, 0, 0, c.width, c.height);
        const w = trySize * scale;
        const h = (tryOnProductImg.naturalHeight / tryOnProductImg.naturalWidth) * w;
        ctx.save();
        ctx.translate(tryPosX * scale, tryPosY * scale);
        ctx.rotate(tryRotate * Math.PI / 180);
        try { ctx.drawImage(tryOnProductImg, -w / 2, -h / 2, w, h); } catch (err) {}
        ctx.restore();
        ctx.font = `${Math.max(16, c.width * 0.025)}px Georgia, serif`;
        ctx.fillStyle = 'rgba(255,255,255,0.55)';
        ctx.textAlign = 'right';
        ctx.fillText('GLOWIA', c.width - 16, c.height - 16);
        const link = document.createElement('a');
        link.download = 'glowia-try-on.png';
        try { link.href = c.toDataURL('image/png'); link.click(); }
        catch (err) { showToast('Could not save this image.', 'error'); }
    });

    // ===== REVIEW PHOTO UPLOAD =====
    const reviewUploadZone = document.getElementById('reviewUploadZone');
    const reviewImagesInput = document.getElementById('reviewImagesInput');
    const reviewPreviewRow = document.getElementById('reviewPreviewRow');
    const MAX_PHOTOS = 5, MAX_MB = 5;
    let reviewFiles = [];

    function renderReviewPreviews() {
        if (!reviewPreviewRow) return;
        reviewPreviewRow.innerHTML = '';
        reviewFiles.forEach((file, idx) => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const item = document.createElement('div');
                item.className = 'review-preview-item';
                item.innerHTML = `<img src="${e.target.result}" alt="Preview">
                    <button type="button" class="review-preview-remove" aria-label="Remove photo"><i class="bi bi-x"></i></button>`;
                reviewPreviewRow.appendChild(item);
                item.querySelector('.review-preview-remove').addEventListener('click', function () {
                    reviewFiles.splice(idx, 1);
                    syncReviewInput();
                    renderReviewPreviews();
                });
            };
            reader.readAsDataURL(file);
        });
    }
    function syncReviewInput() {
        const dt = new DataTransfer();
        reviewFiles.forEach(f => dt.items.add(f));
        reviewImagesInput.files = dt.files;
    }
    function addReviewFiles(list) {
        for (const file of list) {
            if (!file.type.startsWith('image/')) continue;
            if (file.size > MAX_MB * 1024 * 1024) { showToast(`"${file.name}" is over ${MAX_MB}MB, skipped.`, 'error'); continue; }
            if (reviewFiles.length >= MAX_PHOTOS) { showToast(`You can upload up to ${MAX_PHOTOS} photos.`, 'error'); break; }
            reviewFiles.push(file);
        }
        syncReviewInput();
        renderReviewPreviews();
    }
    reviewUploadZone?.addEventListener('click', () => reviewImagesInput.click());
    reviewImagesInput?.addEventListener('change', function () { addReviewFiles(this.files); });
    ['dragover', 'dragenter'].forEach(evt => reviewUploadZone?.addEventListener(evt, function (e) { e.preventDefault(); this.classList.add('dragover'); }));
    ['dragleave', 'drop'].forEach(evt => reviewUploadZone?.addEventListener(evt, function (e) { e.preventDefault(); this.classList.remove('dragover'); }));
    reviewUploadZone?.addEventListener('drop', function (e) { if (e.dataTransfer?.files?.length) addReviewFiles(e.dataTransfer.files); });
})();
</script>
<script>
// Description: lamba ho to "Read More" dikhao
(function () {
    const clamp = document.getElementById('descClamp');
    const btn = document.getElementById('descToggle');
    if (!clamp || !btn) return;
    const limit = window.innerWidth < 768 ? 150 : 190;
    function setup() {
        if (clamp.scrollHeight > limit + 40) {
            clamp.classList.add('collapsed');
            btn.style.display = 'inline-block';
        }
    }
    window.addEventListener('load', setup);
    btn.addEventListener('click', function () {
        const collapsed = clamp.classList.toggle('collapsed');
        btn.innerHTML = collapsed ? 'Read More <i class="bi bi-chevron-down"></i>' : 'Read Less <i class="bi bi-chevron-up"></i>';
    });
})();
</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
// ===== TOAST =====
function showToast(message, type = 'success', iconClass = null) {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = 'toast-msg ' + type;
    const icon = iconClass || (type === 'success' ? 'bi-check-lg' : 'bi-exclamation-lg');
    toast.innerHTML = `<span class="toast-icon"><i class="bi ${icon}"></i></span><span class="toast-text">${message}</span>
        <button type="button" class="toast-close" aria-label="Close"><i class="bi bi-x"></i></button>`;
    container.appendChild(toast);
    requestAnimationFrame(() => toast.classList.add('show'));
    toast.querySelector('.toast-close').addEventListener('click', () => removeToast(toast));
    setTimeout(() => removeToast(toast), 3000);
}
function removeToast(toast) { toast.classList.remove('show'); setTimeout(() => toast.remove(), 300); }

function updateCartCounts(count) {
    if (typeof count === 'undefined') return;
    $('.cart-badge, #cartCount, #mobileCartCount').text(count);
    $('.mbn-badge:not(.mbn-badge-red)').text(count);
}

// Main product: Add to Cart (ajax)
$(document).on('submit', 'form[action="{{ route("cart.add") }}"]', function (e) {
    e.preventDefault();
    let form = $(this), btn = form.find('button[type="submit"]');
    btn.prop('disabled', true);
    $.ajax({
        url: form.attr('action'), type: 'POST', data: form.serialize(), dataType: 'json',
        success: function (r) { updateCartCounts(r.count); showToast(r.message || 'Product added to cart successfully', 'success'); },
        error: function (xhr) {
            let msg = 'Something went wrong while adding to cart.';
            try { const d = JSON.parse(xhr.responseText); if (d.message) msg = d.message; } catch (err) {}
            showToast(msg, 'error');
        },
        complete: function () { btn.prop('disabled', false); }
    });
});

// Main product: wishlist heart
$('#wishBtn').on('click', function (e) {
    e.stopPropagation();
    const btn = $(this), icon = btn.find('i');
    $.ajax({
        url: "/wishlist/add/" + btn.data('product'), type: "GET",
        success: function (r) {
            if (r.status == 'added') {
                icon.removeClass('bi-heart').addClass('bi-heart-fill');
                btn.addClass('active');
                showToast('Added to your wishlist', 'success', 'bi-heart-fill');
            } else {
                icon.removeClass('bi-heart-fill').addClass('bi-heart');
                btn.removeClass('active');
                showToast('Removed from your wishlist', 'success', 'bi-heart');
            }
            if (typeof r.count !== 'undefined') { $('#wishlistCount').html(r.count); $('#mobileWishlistCount').html(r.count); }
        },
        error: function () { showToast('Please login to use wishlist.', 'error'); }
    });
});

/* ── Related cards ── */
$(document).on('click', '.wishlistToggle', function (e) {
    e.preventDefault();
    let button = $(this), icon = button.find('i');
    $.ajax({
        url: "/wishlist/add/" + button.data('product'), type: "GET",
        success: function (r) {
            if (r.status == 'added') {
                icon.removeClass('ti-heart').addClass('ti-heart-filled text-danger');
                showToast('Added to your wishlist', 'success', 'bi-heart-fill');
            } else {
                icon.removeClass('ti-heart-filled text-danger').addClass('ti-heart');
                showToast('Removed from your wishlist', 'success', 'bi-heart');
            }
            $('#wishlistCount').html(r.count);
            $('#mobileWishlistCount').html(r.count);
        },
        error: function () { showToast('Please login to use wishlist.', 'error'); }
    });
});

$(document).on('click', '.addToCartBtn', function () {
    let btn = $(this);
    if (btn.hasClass('added')) return;
    let imgEl = btn.closest('.product-card').find('.img-frame img.mainProductImg').get(0);
    let originalHtml = btn.html();
    flyToCart(imgEl);
    btn.addClass('added').html('<i class="ti ti-check"></i> Added');
    $.ajax({
        url: "{{ route('cart.add') }}", type: "POST", dataType: 'json',
        data: { _token: "{{ csrf_token() }}", product_id: btn.data('product'), quantity: 1 },
        success: function (r) { updateCartCounts(r.count); showToast(r.message || 'Product added to cart successfully', 'success'); },
        error: function (xhr) {
            btn.removeClass('added').html(originalHtml);
            let msg = 'Something went wrong while adding to cart.';
            try { const d = JSON.parse(xhr.responseText); if (d.message) msg = d.message; } catch (err) {}
            showToast(msg, 'error');
        }
    });
    setTimeout(function () { btn.removeClass('added').html(originalHtml); }, 1800);
});

/* Circular thumbs: main image swap (thumb par cursor ho to hover image hat jaati hai) */
$(document).on('mouseenter', '.img-thumb', function () {
    let card = $(this).closest('.product-card');
    card.addClass('thumb-mode');
    card.find('img.mainProductImg').attr('src', $(this).data('src'));
    card.find('.img-thumb').removeClass('active');
    $(this).addClass('active');
});
$(document).on('mouseleave', '.product-card', function () {
    let card = $(this), first = card.find('.img-thumb').first();
    card.removeClass('thumb-mode');
    if (first.length) {
        card.find('img.mainProductImg').attr('src', first.data('src'));
        card.find('.img-thumb').removeClass('active');
        first.addClass('active');
    }
});

function getCartTargetEl() {
    for (const sel of ['#cartCount', '#mobileCartCount']) {
        const el = document.querySelector(sel);
        if (el && el.offsetParent !== null) return el;
    }
    return null;
}
function flyToCart(imgEl) {
    if (!imgEl) return;
    const s = imgEl.getBoundingClientRect();
    const t = getCartTargetEl();
    const e = t ? t.getBoundingClientRect() : { left: window.innerWidth - 40, top: 18, width: 12, height: 12 };
    const clone = imgEl.cloneNode(true);
    clone.classList.add('fly-cart-clone');
    clone.style.cssText = `left:${s.left}px;top:${s.top}px;width:${s.width}px;height:${s.height}px;opacity:1;`;
    document.body.appendChild(clone);
    requestAnimationFrame(() => requestAnimationFrame(() => {
        clone.style.left = (e.left + e.width / 2 - 10) + 'px';
        clone.style.top = (e.top + e.height / 2 - 10) + 'px';
        clone.style.width = '20px'; clone.style.height = '20px'; clone.style.opacity = '0.25';
    }));
    setTimeout(() => {
        clone.remove();
        if (t) { t.classList.add('cart-bump'); setTimeout(() => t.classList.remove('cart-bump'), 400); }
    }, 820);
}
</script>
@endsection