@extends('layout.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Cinzel:wght@400;600&family=Jost:wght@300;400;500&display=swap');

    :root {
        --gold: #C9A84C;
        --gold-light: #E8D5A3;
        --gold-dark: #8B6914;
        --cream: #FAF6EE;
        --cream-mid: #F5EFE2;
        --text-dark: #2C1810;
        --text-mid: #5C4A30;
        --text-muted: #9A8060;
        --border-gold: rgba(201, 168, 76, 0.25);
        --border-gold-strong: rgba(201, 168, 76, 0.55);
        --shadow-warm: rgba(139, 105, 20, 0.12);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    .wishlist-page {
        font-family: 'Jost', sans-serif;
        background: var(--cream);
        min-height: 85vh;
        padding: 0 0 100px;
    }

    /* ══ HERO ══ */
    .wishlist-hero {
        background: var(--text-dark);
        padding: 64px 24px 56px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .wishlist-hero::before {
        content: '';
        position: absolute; inset: 0;
        background:
            radial-gradient(ellipse 60% 80% at 50% 120%, rgba(201,168,76,0.18) 0%, transparent 70%),
            radial-gradient(ellipse 40% 40% at 80% -20%, rgba(201,168,76,0.08) 0%, transparent 60%);
        pointer-events: none;
    }
    .wishlist-hero::after {
        content: '';
        position: absolute;
        top: 18px; left: 18px;
        width: 48px; height: 48px;
        border-top: 1px solid rgba(201,168,76,0.4);
        border-left: 1px solid rgba(201,168,76,0.4);
        pointer-events: none;
    }
    .hero-corner-br {
        position: absolute;
        bottom: 18px; right: 18px;
        width: 48px; height: 48px;
        border-bottom: 1px solid rgba(201,168,76,0.4);
        border-right: 1px solid rgba(201,168,76,0.4);
    }
    .hero-content { position: relative; z-index: 2; }
    .hero-eyebrow {
        font-family: 'Jost', sans-serif;
        font-size: 10px; font-weight: 500;
        letter-spacing: 0.35em; text-transform: uppercase;
        color: var(--gold); margin-bottom: 20px;
        display: flex; align-items: center; justify-content: center; gap: 14px;
    }
    .hero-eyebrow::before, .hero-eyebrow::after {
        content: ''; display: block; width: 40px; height: 1px;
        background: linear-gradient(90deg, transparent, var(--gold));
    }
    .hero-eyebrow::after { background: linear-gradient(90deg, var(--gold), transparent); }
    .wishlist-title {
        font-family: 'Cinzel', serif;
        font-size: clamp(32px, 6vw, 58px); font-weight: 600;
        color: var(--cream); letter-spacing: 0.16em;
        text-transform: uppercase; line-height: 1.1; margin-bottom: 16px;
    }
    .wishlist-title span { color: var(--gold); }
    .wishlist-subtitle {
        font-family: 'Cormorant Garamond', serif;
        font-size: 19px; font-style: italic;
        color: var(--gold-light); opacity: 0.85;
    }

    /* ══ BODY ══ */
    .wishlist-body { max-width: 1240px; margin: 0 auto; padding: 0 24px; }

    /* ══ STATS BAR ══ */
    .wishlist-statsbar {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 10px;
        padding: 22px 0; border-bottom: 1px solid var(--border-gold); margin-bottom: 44px;
    }
    .wishlist-count {
        font-family: 'Jost', sans-serif; font-size: 11px; font-weight: 500;
        letter-spacing: 0.22em; text-transform: uppercase; color: var(--gold-dark);
        display: flex; align-items: center; gap: 10px;
    }
    .count-pip {
        width: 6px; height: 6px; background: var(--gold);
        transform: rotate(45deg); display: inline-block; flex-shrink: 0;
    }
    .sort-hint {
        font-family: 'Cormorant Garamond', serif;
        font-size: 15px; font-style: italic; color: var(--text-muted);
    }

    /* ══ GRID ══ */
    .wishlist-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 32px;
    }

    /* ══ 3D TILT ══ */
    .wishlist-grid { perspective: 1400px; }
    .wishlist-card {
        transform-style: preserve-3d;
        will-change: transform;
    }
    .wishlist-card.tilt-active {
        transition: transform 0.08s linear, box-shadow 0.3s ease;
    }
    .wishlist-card:not(.tilt-active) {
        transition: transform 0.5s cubic-bezier(0.25,0.8,0.25,1),
                    box-shadow 0.45s cubic-bezier(0.25,0.8,0.25,1);
    }
    .wishlist-image-wrap { transform: translateZ(0); transform-style: preserve-3d; }
    .wishlist-image {
        transform: translateZ(0);
        will-change: transform;
    }
    .tilt-shine {
        position: absolute; inset: 0;
        background: radial-gradient(circle at var(--mx,50%) var(--my,50%), rgba(255,255,255,0.35) 0%, rgba(255,255,255,0) 55%);
        opacity: 0; transition: opacity 0.3s ease;
        pointer-events: none; z-index: 3; mix-blend-mode: overlay;
    }
    .wishlist-card.tilt-active .tilt-shine { opacity: 1; }

    /* ══ CARD ══ */
    .wishlist-card {
        background: #fff;
        border: 1px solid var(--border-gold);
        position: relative; overflow: hidden;
        display: flex; flex-direction: column;
        transition: transform 0.45s cubic-bezier(0.25,0.8,0.25,1),
                    box-shadow 0.45s cubic-bezier(0.25,0.8,0.25,1);
        animation: fadeSlideUp 0.55s both;
    }
    .wishlist-card:nth-child(1) { animation-delay:.05s }
    .wishlist-card:nth-child(2) { animation-delay:.13s }
    .wishlist-card:nth-child(3) { animation-delay:.21s }
    .wishlist-card:nth-child(4) { animation-delay:.29s }
    .wishlist-card:nth-child(5) { animation-delay:.37s }
    .wishlist-card:nth-child(6) { animation-delay:.45s }
    .wishlist-card:nth-child(7) { animation-delay:.53s }
    .wishlist-card:nth-child(8) { animation-delay:.61s }

    .wishlist-card::after {
        content: ''; position: absolute; inset: 0;
        border: 1px solid var(--gold); opacity: 0;
        transition: opacity 0.4s; pointer-events: none; z-index: 4;
    }
    .wishlist-card:hover::after { opacity: 1; }
    .wishlist-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 24px 64px var(--shadow-warm), 0 8px 24px rgba(0,0,0,0.06);
    }

    /* ── Image ── */
    .wishlist-image-wrap {
        position: relative; overflow: hidden;
        aspect-ratio: 1/1.1; background: var(--cream-mid); flex-shrink: 0;
    }
    .wishlist-image {
        width:100%; height:100%; object-fit:cover; display:block;
        transition: transform 0.7s cubic-bezier(0.25,0.8,0.25,1);
    }
    .wishlist-card:hover .wishlist-image { transform: scale(1.08); }
    .wishlist-image-wrap::before {
        content: ''; position: absolute; inset: 0;
        background: linear-gradient(135deg, transparent 40%, rgba(201,168,76,0.08) 60%, transparent 80%);
        opacity: 0; transition: opacity 0.5s; z-index: 2; pointer-events: none;
    }
    .wishlist-card:hover .wishlist-image-wrap::before { opacity: 1; }

    .wishlist-badge {
        position: absolute; top: 0; left: 0;
        background: var(--text-dark); color: var(--gold-light);
        font-family: 'Jost', sans-serif; font-size: 9px; font-weight: 500;
        letter-spacing: 0.22em; text-transform: uppercase; padding: 6px 14px; z-index: 3;
    }

    /* ── Card Content ── */
    .wishlist-content {
        padding: 18px 18px 18px;
        border-top: 1px solid var(--border-gold);
        background: #fff; position: relative;
        flex: 1; display: flex; flex-direction: column;
    }
    .wishlist-content::before {
        content: ''; position: absolute;
        top: 0; left: 18px; right: 18px; height: 2px;
        background: linear-gradient(90deg, transparent, var(--gold), transparent);
        opacity: 0; transition: opacity 0.4s;
    }
    .wishlist-card:hover .wishlist-content::before { opacity: 1; }

    .wishlist-meta { margin-bottom: 14px; }
    .wishlist-name {
        font-family: 'Cormorant Garamond', serif;
        font-size: 17px; font-weight: 400; color: var(--text-dark);
        line-height: 1.3; letter-spacing: 0.02em; margin-bottom: 7px;
    }
    .wishlist-price-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .wishlist-price {
        font-family: 'Jost', sans-serif; font-size: 14px; font-weight: 500;
        color: var(--gold-dark); letter-spacing: 0.06em;
    }
    .wishlist-price-divider { width:1px; height:11px; background: var(--border-gold-strong); }
    .wishlist-availability {
        font-family: 'Jost', sans-serif; font-size: 9px;
        letter-spacing: 0.15em; text-transform: uppercase; color: #7a9a6a; font-weight: 500;
    }

    /* ══ CARD ACTIONS — PRIMARY PILL BUTTON STYLE ══ */
    .card-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: auto;
        padding-top: 14px;
    }

    /* VIEW PRODUCT — Dark pill primary button (image style #1) */
    .wishlist-btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 18px;
        height: 42px;
        background: var(--text-dark);
        color: #fff;
        font-family: 'Jost', sans-serif;
        font-size: 10px;
        font-weight: 500;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        text-decoration: none;
        border-radius: 50px;
        border: 2px solid var(--text-dark);
        transition: background 0.28s ease, color 0.28s ease, border-color 0.28s ease;
        white-space: nowrap;
        cursor: pointer;
    }
    .wishlist-btn:hover {
        background: var(--gold-dark);
        border-color: var(--gold-dark);
        color: #fff;
    }

    /* REMOVE — Circle icon button (image style #6) */
    .remove-btn {
        flex-shrink: 0;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        color: var(--text-muted);
        border: 1.5px solid var(--border-gold-strong);
        font-size: 16px;
        font-weight: 400;
        cursor: pointer;
        transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease;
        text-decoration: none;
        line-height: 1;
    }
    .remove-btn:hover {
        background: #fff0f0;
        color: #e74c3c;
        border-color: #e74c3c;
    }

    /* ══ EMPTY STATE ══ */
    .empty-section { padding: 80px 24px 40px; max-width: 1240px; margin: 0 auto; }
    .empty-wrap {
        display: grid; grid-template-columns: 1fr 1fr;
        min-height: 440px; border: 1px solid var(--border-gold);
        overflow: hidden; animation: fadeSlideUp 0.6s both 0.1s;
    }
    .empty-panel-left {
        background: var(--text-dark); position: relative;
        display: flex; align-items: center; justify-content: center;
        overflow: hidden; min-height: 280px;
    }
    .empty-panel-left::before {
        content: ''; position: absolute; inset: 0;
        background: radial-gradient(ellipse 80% 80% at 50% 50%, rgba(201,168,76,0.15) 0%, transparent 70%);
        pointer-events: none;
    }
    .empty-diamond-outer {
        width: 200px; height: 200px;
        border: 1px solid rgba(201,168,76,0.35);
        transform: rotate(45deg); position: relative;
        display: flex; align-items: center; justify-content: center; z-index: 1;
    }
    .empty-diamond-inner {
        width: 140px; height: 140px;
        border: 1px solid rgba(201,168,76,0.2);
        display: flex; align-items: center; justify-content: center;
    }
    .empty-diamond-outer svg {
        transform: rotate(-45deg); width: 52px; height: 52px;
        stroke: var(--gold); fill: none; stroke-width: 1.2;
        animation: heartPulse 3s ease-in-out infinite;
    }
    .panel-corner { position: absolute; width: 30px; height: 30px; }
    .panel-corner.tl { top:16px; left:16px; border-top:1px solid rgba(201,168,76,0.4); border-left:1px solid rgba(201,168,76,0.4); }
    .panel-corner.tr { top:16px; right:16px; border-top:1px solid rgba(201,168,76,0.4); border-right:1px solid rgba(201,168,76,0.4); }
    .panel-corner.bl { bottom:16px; left:16px; border-bottom:1px solid rgba(201,168,76,0.4); border-left:1px solid rgba(201,168,76,0.4); }
    .panel-corner.br { bottom:16px; right:16px; border-bottom:1px solid rgba(201,168,76,0.4); border-right:1px solid rgba(201,168,76,0.4); }

    .empty-panel-right {
        background: #fff; display: flex; flex-direction: column;
        justify-content: center; padding: 56px 52px;
        border-left: 1px solid var(--border-gold);
    }
    .empty-eyebrow {
        font-family: 'Jost', sans-serif; font-size: 10px; font-weight: 500;
        letter-spacing: 0.32em; text-transform: uppercase; color: var(--gold);
        margin-bottom: 20px; display: flex; align-items: center; gap: 12px;
    }
    .empty-eyebrow::after {
        content: ''; display: block; flex: 1; height: 1px;
        background: var(--border-gold-strong); max-width: 60px;
    }
    .empty-title {
        font-family: 'Cinzel', serif; font-size: clamp(22px,3vw,30px);
        font-weight: 400; color: var(--text-dark); letter-spacing: 0.06em;
        line-height: 1.25; margin-bottom: 18px;
    }
    .empty-desc {
        font-family: 'Cormorant Garamond', serif; font-size: 18px;
        font-style: italic; color: var(--text-muted); line-height: 1.65; margin-bottom: 36px;
    }
    .empty-divider { display: flex; align-items: center; gap: 14px; margin-bottom: 36px; }
    .empty-divider-line { flex: 1; height: 1px; background: var(--border-gold); }
    .empty-divider-gem { width:7px; height:7px; background: var(--gold); transform: rotate(45deg); flex-shrink:0; }

    .shop-now-btn {
        display: inline-flex; align-items: center; gap: 14px;
        padding: 15px 36px; background: var(--text-dark); color: var(--gold-light);
        font-family: 'Jost', sans-serif; font-size: 10px; font-weight: 500;
        letter-spacing: 0.26em; text-transform: uppercase; text-decoration: none;
        align-self: flex-start; position: relative; overflow: hidden; transition: color 0.35s;
    }
    .shop-now-btn::before {
        content: ''; position: absolute; left: -100%; top: 0;
        width:100%; height:100%; background: var(--gold-dark);
        transition: left 0.35s cubic-bezier(0.25,0.8,0.25,1); z-index: 0;
    }
    .shop-now-btn:hover::before { left: 0; }
    .shop-now-btn:hover { color: #fff; }
    .shop-now-btn span, .shop-now-btn svg { position: relative; z-index: 1; }
    .shop-now-btn svg {
        width:14px; height:14px; stroke: currentColor; fill:none;
        stroke-width:1.8; transition: transform 0.3s;
    }
    .shop-now-btn:hover svg { transform: translateX(4px); }

    .empty-features { margin-top:40px; padding-top:28px; border-top:1px solid var(--border-gold); display:flex; flex-direction:column; gap:14px; }
    .empty-feature { display:flex; align-items:flex-start; gap:14px; }
    .feature-icon {
        width:28px; height:28px; border:1px solid var(--border-gold-strong);
        display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:1px;
    }
    .feature-icon svg { width:13px; height:13px; stroke:var(--gold); fill:none; stroke-width:1.8; }
    .feature-text { font-family:'Jost',sans-serif; font-size:12px; letter-spacing:0.05em; color:var(--text-mid); line-height:1.55; }
    .feature-text strong { display:block; font-weight:500; color:var(--text-dark); font-size:11px; letter-spacing:0.1em; text-transform:uppercase; margin-bottom:2px; }

    /* ══ ANIMATIONS ══ */
    @keyframes fadeSlideUp {
        from { opacity:0; transform:translateY(28px); }
        to   { opacity:1; transform:translateY(0); }
    }
    @keyframes heartPulse {
        0%,100% { transform:rotate(-45deg) scale(1); }
        50%      { transform:rotate(-45deg) scale(1.12); }
    }

    /* ══ RESPONSIVE ══ */
    @media (max-width: 1024px) {
        .wishlist-grid { grid-template-columns: repeat(3,1fr); gap:24px; }
    }
    @media (max-width: 900px) {
        .wishlist-grid { grid-template-columns: repeat(2,1fr); gap:20px; }
        .empty-wrap { grid-template-columns: 1fr; }
        .empty-panel-left { min-height: 240px; }
        .empty-panel-right { padding:40px 36px; border-left:none; border-top:1px solid var(--border-gold); }
    }
    @media (max-width: 640px) {
        .wishlist-hero { padding:48px 20px 44px; }
        .wishlist-body { padding:0 16px; }
        .wishlist-grid { grid-template-columns: repeat(2,1fr); gap:12px; }
        .wishlist-statsbar { padding:16px 0; margin-bottom:24px; }
        .sort-hint { display:none; }
        .wishlist-content { padding:12px 12px 14px; }
        .wishlist-name { font-size:13px; }
        .wishlist-price { font-size:12px; }
        .wishlist-meta { margin-bottom:10px; }
        .card-actions { gap: 8px; padding-top: 10px; }
        .wishlist-btn { height: 36px; font-size: 8px; letter-spacing: 0.15em; padding: 0 12px; }
        .remove-btn { width: 36px; height: 36px; font-size: 14px; }
        .empty-section { padding:40px 16px; }
        .empty-panel-right { padding:32px 24px; }
        .empty-features { display:none; }
    }
    @media (max-width: 400px) {
        .wishlist-grid { grid-template-columns: 1fr; }
        .wishlist-name { font-size:16px; }
        .wishlist-btn { height: 40px; font-size: 9px; }
        .remove-btn { width: 40px; height: 40px; }
    }
</style>

<div class="wishlist-page">

    {{-- HERO --}}
    <div class="wishlist-hero">
        <div class="hero-corner-br"></div>
        <div class="hero-content">
            <div class="hero-eyebrow">My Collection</div>
            <h1 class="wishlist-title">My <span>Wishlist</span></h1>
            <p class="wishlist-subtitle">Your curated treasury of timeless beauty</p>
        </div>
    </div>

    <div class="wishlist-body">

        @if($wishlists->count())

            <div class="wishlist-statsbar">
                <div class="wishlist-count">
                    <span class="count-pip"></span>
                    {{ $wishlists->count() }} {{ Str::plural('Piece', $wishlists->count()) }} Saved
                </div>
                <div class="sort-hint">Each piece, chosen with intention</div>
            </div>

            <div class="wishlist-grid">
                @foreach($wishlists as $wishlist)
                <div class="wishlist-card">

                    <div class="wishlist-image-wrap">
                        <span class="wishlist-badge">Saved</span>
                        <img
                            src="{{ $wishlist->product->main_image_url }}"
                            alt="{{ $wishlist->product->name }}"
                            class="wishlist-image"
                            loading="lazy"
                        >
                        <div class="tilt-shine"></div>
                    </div>

                    <div class="wishlist-content">
                        <div class="wishlist-meta">
                            <div class="wishlist-name">{{ $wishlist->product->name }}</div>
                            <div class="wishlist-price-row">
                                <div class="wishlist-price">₹{{ number_format($wishlist->product->selling_price, 2) }}</div>
                                <div class="wishlist-price-divider"></div>
                                <div class="wishlist-availability">In Stock</div>
                            </div>
                        </div>

                        {{-- BUTTONS --}}
                        <div class="card-actions">
                            <a href="/product-view/{{ $wishlist->product->id }}" class="wishlist-btn">
                                View Product
                            </a>
                            <a href="{{ route('wishlist.remove', $wishlist->id) }}" class="remove-btn" title="Remove">
                                ✕
                            </a>
                        </div>
                    </div>

                </div>
                @endforeach
            </div>

        @else

            <div class="empty-section">
                <div class="empty-wrap">

                    <div class="empty-panel-left">
                        <div class="panel-corner tl"></div>
                        <div class="panel-corner tr"></div>
                        <div class="panel-corner bl"></div>
                        <div class="panel-corner br"></div>
                        <div class="empty-diamond-outer">
                            <div class="empty-diamond-inner">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="empty-panel-right">
                        <div class="empty-eyebrow">Wishlist</div>
                        <h2 class="empty-title">Your Wishlist<br>Is Empty</h2>
                        <p class="empty-desc">Discover our exclusive collection and save the pieces that speak to your soul.</p>
                        <div class="empty-divider">
                            <div class="empty-divider-line"></div>
                            <div class="empty-divider-gem"></div>
                            <div class="empty-divider-line"></div>
                        </div>
                        <a href="{{ route('home') }}" class="shop-now-btn">
                            <span>Explore Collection</span>
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                        <div class="empty-features">
                            <div class="empty-feature">
                                <div class="feature-icon">
                                    <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                                </div>
                                <div class="feature-text"><strong>Save Favourites</strong>Keep track of pieces you love, revisit anytime.</div>
                            </div>
                            <div class="empty-feature">
                                <div class="feature-icon">
                                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                </div>
                                <div class="feature-text"><strong>Never Miss a Piece</strong>Saved items stay until you decide to act.</div>
                            </div>
                            <div class="empty-feature">
                                <div class="feature-icon">
                                    <svg viewBox="0 0 24 24"><path d="M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"></path><line x1="12" y1="12" x2="12" y2="12"></line></svg>
                                </div>
                                <div class="feature-text"><strong>Easy Checkout</strong>Move wishlist items to cart in one click.</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        @endif

    </div>
</div>

<script>
(function () {
    const MAX_TILT = 12;      // degrees
    const SCALE_ON_HOVER = 1.03;

    document.querySelectorAll('.wishlist-card').forEach(function (card) {
        const imgWrap = card.querySelector('.wishlist-image-wrap');
        const shine   = card.querySelector('.tilt-shine');

        function handleMove(e) {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const px = x / rect.width;   // 0 -> 1
            const py = y / rect.height;  // 0 -> 1

            const rotateY = (px - 0.5) * MAX_TILT * 2;   // left/right tilt
            const rotateX = (0.5 - py) * MAX_TILT * 2;   // up/down tilt

            card.classList.add('tilt-active');
            card.style.transform =
                `translateY(-8px) scale(${SCALE_ON_HOVER}) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;

            if (imgWrap) {
                imgWrap.style.transform = `translateZ(28px)`;
            }
            if (shine) {
                shine.style.setProperty('--mx', (px * 100) + '%');
                shine.style.setProperty('--my', (py * 100) + '%');
            }
        }

        function resetTilt() {
            card.classList.remove('tilt-active');
            card.style.transform = '';
            if (imgWrap) imgWrap.style.transform = '';
        }

        card.addEventListener('mousemove', handleMove);
        card.addEventListener('mouseleave', resetTilt);
        // Touch devices: skip tilt, just avoid stuck state
        card.addEventListener('touchstart', resetTilt, { passive: true });
    });
})();
</script>

@endsection