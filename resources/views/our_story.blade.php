@extends('layout.app')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

{{-- ============================================================
     OUR STORY PAGE — content section only
     (Header & footer already come from layout.app, so no
     <!DOCTYPE>, <html>, <head> or <body> tags here.)
     ============================================================ --}}

<style>
    /* ---------- Shared brand tokens (same palette as Shipping & Returns page) ---------- */
    :root{
        --gj-gold: #c5a267;
        --gj-gold-dark: #b28b4c;
        --gj-cream: #f8f6f2;
        --gj-cream-soft: #fefaf5;
        --gj-line: #e9dbc3;
        --gj-ink: #1e1e2a;
        --gj-ink-soft: #2c2c38;
        --gj-text: #3a3a44;
    }

    .story-page{
        background: var(--gj-cream);
        font-family: 'Segoe UI', system-ui, -apple-system, Roboto, sans-serif;
        color: var(--gj-ink);
    }

    .story-eyebrow{
        display:inline-block;
        letter-spacing:.12em;
        text-transform:uppercase;
        font-size:.8rem;
        font-weight:700;
        color: var(--gj-gold-dark);
        margin-bottom:.6rem;
    }

    /* ---------- Hero ---------- */
    .story-hero{
        position:relative;
        border-radius:28px;
        overflow:hidden;
        min-height:420px;
        background:
            linear-gradient(100deg, rgba(30,30,42,.72) 0%, rgba(30,30,42,.35) 45%, rgba(30,30,42,.05) 70%),
            url('https://images.unsplash.com/photo-1620656798579-1984d9e87df7?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
        display:flex;
        align-items:center;
    }
    .story-hero .hero-inner{
        padding: 3rem 2.5rem;
        max-width: 640px;
        color:#fff;
    }
    .story-hero h1{
        font-size: clamp(1.9rem, 4vw, 2.9rem);
        font-weight:700;
        line-height:1.2;
        margin-bottom:1rem;
    }
    .story-hero h1 span{ color: var(--gj-gold); }
    .story-hero p{
        color:#e7e3da;
        font-size:1.02rem;
        line-height:1.65;
        margin-bottom:0;
    }
    .hero-badges{
        display:flex;
        flex-wrap:wrap;
        gap:1.5rem;
        margin-top:1.6rem;
    }
    .hero-badge{
        display:flex;
        align-items:center;
        gap:.6rem;
        font-size:.9rem;
        font-weight:500;
    }
    .hero-badge .badge-icon{
        width:38px;height:38px;
        border:1.5px solid var(--gj-gold);
        border-radius:50%;
        display:flex;align-items:center;justify-content:center;
        color: var(--gj-gold);
        flex-shrink:0;
    }

    /* ---------- Section heading ---------- */
    .story-section{ padding: 3.2rem 0; }
    .section-heading{ text-align:center; margin-bottom:2.4rem; }
    .section-heading h2{
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight:700;
        color: var(--gj-ink-soft);
    }

    /* ---------- Team cards ---------- */
    .team-card{
        background:#fff;
        border-radius:24px;
        box-shadow:0 12px 30px rgba(0,0,0,.05);
        overflow:hidden;
        height:100%;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .team-card:hover{
        transform: translateY(-6px);
        box-shadow:0 18px 40px rgba(0,0,0,.09);
    }
    .team-card img{
        width:100%;
        aspect-ratio: 1/1;
        object-fit:cover;
        display:block;
    }
    .team-card .team-body{ padding:1.4rem 1.4rem 1.6rem; text-align:center; }
    .team-card h3{ font-size:1.15rem; font-weight:700; margin-bottom:.15rem; }
    .team-card .role{ color: var(--gj-gold-dark); font-weight:600; font-size:.9rem; margin-bottom:.7rem; }
    .team-card p.bio{ font-size:.92rem; color: var(--gj-text); line-height:1.55; margin-bottom:1.1rem; }
    .team-tags{
        display:flex; justify-content:center; gap:.9rem; flex-wrap:wrap;
        border-top:1px solid var(--gj-line);
        padding-top:1rem;
    }
    .team-tags .tag{
        display:flex; flex-direction:column; align-items:center; gap:.3rem;
        font-size:.72rem; color: var(--gj-text); width:72px;
    }
    .team-tags .tag i{ color: var(--gj-gold); font-size:1.1rem; }

    /* ---------- Journey timeline ---------- */
    .journey-track{
        display:flex;
        justify-content:space-between;
        gap:1rem;
        flex-wrap:wrap;
        position:relative;
    }
    .journey-item{
        flex:1 1 160px;
        text-align:center;
        min-width:150px;
    }
    .journey-item .dot{
        width:64px;height:64px;
        border-radius:50%;
        border:2px dashed var(--gj-gold);
        display:flex;align-items:center;justify-content:center;
        margin:0 auto .9rem;
        color: var(--gj-gold);
        font-size:1.3rem;
        background:#fff;
    }
    .journey-item .year{ color: var(--gj-gold-dark); font-weight:700; font-size:.9rem; margin-bottom:.3rem; }
    .journey-item h4{ font-size:1rem; font-weight:700; margin-bottom:.4rem; }
    .journey-item p{ font-size:.85rem; color: var(--gj-text); line-height:1.5; }

    /* ---------- Stats strip ---------- */
    .stats-strip{
        background: var(--gj-ink);
        border-radius:24px;
        padding: 2rem 1.5rem;
        color:#fff;
    }
    .stats-strip .stat{ text-align:center; }
    .stats-strip .stat i{ color: var(--gj-gold); font-size:1.5rem; margin-bottom:.5rem; }
    .stats-strip .stat .num{ font-size:1.5rem; font-weight:700; display:block; }
    .stats-strip .stat .label{ font-size:.82rem; color:#c9c9d2; }

    /* ---------- Why choose us ---------- */
    .why-item{ text-align:center; padding: 0 .5rem; }
    .why-item i{
        width:64px;height:64px;
        border:1.5px solid var(--gj-gold);
        border-radius:50%;
        display:flex;align-items:center;justify-content:center;
        margin:0 auto .9rem;
        color: var(--gj-gold);
        font-size:1.3rem;
    }
    .why-item h4{ font-size:1rem; font-weight:700; margin-bottom:.3rem; }
    .why-item p{ font-size:.85rem; color: var(--gj-text); line-height:1.5; }

    /* ---------- CTA banner ---------- */
    .story-cta{
        border-radius:24px;
        overflow:hidden;
        background: var(--gj-cream-soft);
        border:1px solid var(--gj-line);
        display:flex;
        flex-wrap:wrap;
        align-items:center;
    }
    .story-cta img{
        width:100%; height:100%;
        min-height:220px;
        object-fit:cover;
        display:block;
    }
    .story-cta .cta-text{ padding: 2rem 2.2rem; }
    .story-cta h3{ font-size:1.5rem; font-weight:700; margin-bottom:.6rem; color: var(--gj-ink-soft); }
    .story-cta p{ color: var(--gj-text); margin-bottom:1.2rem; }
    .btn-gold{
        background: var(--gj-gold);
        color:#fff;
        border:none;
        padding:.7rem 1.6rem;
        border-radius:8px;
        font-weight:600;
        letter-spacing:.03em;
        text-decoration:none;
        display:inline-block;
        transition: background .2s ease;
    }
    .btn-gold:hover{ background: var(--gj-gold-dark); color:#fff; }

    @media (max-width: 768px){
        .story-hero{ min-height:340px; text-align:left; }
        .story-hero .hero-inner{ padding:2rem 1.4rem; }
        .journey-track{ justify-content:center; }
        .stats-strip .row > div{ margin-bottom:1.2rem; }
        .stats-strip .row > div:last-child{ margin-bottom:0; }
        .story-cta .cta-text{ padding:1.6rem 1.4rem; }
    }
</style>

<div class="story-page">
<div class="container py-5">

    {{-- Breadcrumb --}}
    <nav class="mb-4 small text-secondary">
        <a href="{{ url('/') }}" class="text-decoration-none text-secondary">Home</a>
        <span class="mx-1">›</span> <span class="text-dark">Our Story</span>
    </nav>

    {{-- ===================== HERO ===================== --}}
    <section class="story-hero mb-5">
        <div class="hero-inner">
            <span class="story-eyebrow" style="color:#e2c48a;">Our Story</span>
            <h1>A Legacy of Trust, <span>Crafted with Love</span></h1>
            <p>Every jewel has a story. Ours began with a vision to create more than just beautiful jewelry — we wanted to craft emotions, celebrate relationships, and make every moment unforgettable. From a small start to a trusted name, our journey is built on passion, purity, and the promise of excellence.</p>
            <div class="hero-badges">
                <div class="hero-badge"><span class="badge-icon"><i class="fas fa-gem"></i></span> Timeless Designs</div>
                <div class="hero-badge"><span class="badge-icon"><i class="fas fa-shield-alt"></i></span> Trusted Quality</div>
                <div class="hero-badge"><span class="badge-icon"><i class="fas fa-heart"></i></span> Crafted with Love</div>
                <div class="hero-badge"><span class="badge-icon"><i class="fas fa-users"></i></span> Happy Customers</div>
            </div>
        </div>
    </section>

    {{-- ===================== TEAM ===================== --}}
    <section class="story-section">
        <div class="section-heading">
            <span class="story-eyebrow">Meet the Minds Behind Glowia</span>
            <h2>The Minds Behind Glowia Jewels</h2>
        </div>
        <div class="row g-4">
                 <div class="col-md-4">
                <div class="team-card">
                    <img src="https://images.unsplash.com/photo-1607346256330-dee7af15f7c5?auto=format&fit=crop&w=500&q=80" alt="Founder">
                    <div class="team-body">
                        <h3>Mohammad Irfan Ansari</h3>
                        <div class="role">Founder</div>
                        <p class="bio">Started the journey with ₹4,000 and a big dream to create something extraordinary.</p>
                        <div class="team-tags">
                            <div class="tag"><i class="fas fa-bullseye"></i>Entrepreneur at Heart</div>
                            <div class="tag"><i class="fas fa-heart"></i>Passion for Jewelry</div>
                            <div class="tag"><i class="fas fa-chart-line"></i>Strong Foundation</div>
                        </div>
                    </div>
                </div>
            </div>
                        <div class="col-md-4">
                <div class="team-card">
                    <img src="https://images.unsplash.com/photo-1615109398623-88346a601842?auto=format&fit=crop&w=500&q=80" alt="Co-Founder">
                    <div class="team-body">
                        <h3>Noor Mazhar</h3>
                        <div class="role">Co-Founder</div>
                        <p class="bio">Turning ideas into reality and building systems that power strong relationships.</p>
                        <div class="team-tags">
                            <div class="tag"><i class="fas fa-cubes"></i>Operations Expert</div>
                            <div class="tag"><i class="fas fa-users"></i>Team Builder</div>
                            <div class="tag"><i class="fas fa-lightbulb"></i>Innovative Thinker</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="team-card">
                    <img src="https://images.unsplash.com/photo-1633332755192-727a05c4013d?auto=format&fit=crop&w=500&q=80" alt="CEO & Director">
                    <div class="team-body">
                        <h3>Mohammad Mobeen Ansari</h3>
                        <div class="role">CEO &amp; Director</div>
                        <p class="bio">Leading Glowia Jewels with a vision for innovation, quality, and timeless craftsmanship.</p>
                        <div class="team-tags">
                            <div class="tag"><i class="fas fa-award"></i>15+ Years Experience</div>
                            <div class="tag"><i class="fas fa-heart"></i>Visionary Leader</div>
                            <div class="tag"><i class="fas fa-chart-line"></i>Strategy &amp; Growth</div>
                        </div>
                    </div>
                </div>
            </div>
       
        </div>
    </section>

    {{-- ===================== JOURNEY TIMELINE ===================== --}}
    <section class="story-section">
        <div class="section-heading">
            <span class="story-eyebrow">Our Journey So Far</span>
            <h2>From a Small Beginning to a Trusted Name</h2>
        </div>
        <div class="journey-track">
            <div class="journey-item">
                <div class="dot"><i class="fas fa-lightbulb"></i></div>
                <div class="year">2018</div>
                <h4>The Beginning</h4>
                <p>Started the journey with just ₹4,000 and a passion for jewelry.</p>
            </div>
            <div class="journey-item">
                <div class="dot"><i class="fas fa-gem"></i></div>
                <div class="year">2019</div>
                <h4>First Creations</h4>
                <p>Designed our first collection with love and dedication.</p>
            </div>
            <div class="journey-item">
                <div class="dot"><i class="fas fa-store"></i></div>
                <div class="year">2021</div>
                <h4>Growing Together</h4>
                <p>Expanded our range and earned the trust of thousands.</p>
            </div>
            <div class="journey-item">
                <div class="dot"><i class="fas fa-user-friends"></i></div>
                <div class="year">2023</div>
                <h4>Stronger Family</h4>
                <p>Glowia family grew larger with loyal customers.</p>
            </div>
            <div class="journey-item">
                <div class="dot"><i class="fas fa-trophy"></i></div>
                <div class="year">Today</div>
                <h4>A Brand You Love</h4>
                <p>Continuing to create timeless jewelry that celebrates moments.</p>
            </div>
        </div>
    </section>

    {{-- ===================== STATS STRIP ===================== --}}
    <section class="story-section pt-0">
        <div class="stats-strip">
            <div class="row g-3">
                <div class="col-6 col-lg">
                    <div class="stat"><i class="fas fa-users"></i><span class="num">50K+</span><span class="label">Happy Customers</span></div>
                </div>
                <div class="col-6 col-lg">
                    <div class="stat"><i class="fas fa-gem"></i><span class="num">10K+</span><span class="label">Unique Designs</span></div>
                </div>
                <div class="col-6 col-lg">
                    <div class="stat"><i class="fas fa-certificate"></i><span class="num">100%</span><span class="label">Certified Jewelry</span></div>
                </div>
                <div class="col-6 col-lg">
                    <div class="stat"><i class="fas fa-star"></i><span class="num">4.9/5</span><span class="label">Customer Rating</span></div>
                </div>
                <div class="col-12 col-lg">
                    <div class="stat"><i class="fas fa-truck"></i><span class="num">Pan India</span><span class="label">Delivery</span></div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== WHY CHOOSE US ===================== --}}
    <section class="story-section">
        <div class="section-heading">
            <span class="story-eyebrow">Our Promise</span>
            <h2>Why Choose Glowia Jewels?</h2>
        </div>
        <div class="row g-4">
            <div class="col-6 col-md-4 col-lg-2">
                <div class="why-item"><i class="fas fa-gem"></i><h4>Pure &amp; Authentic</h4><p>100% certified and hallmarked jewelry you can trust.</p></div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="why-item"><i class="fas fa-leaf"></i><h4>Premium Materials</h4><p>We use only the finest gold, silver and precious stones.</p></div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="why-item"><i class="fas fa-shield-check"></i><h4>Trusted Quality</h4><p>Every piece goes through strict quality checks.</p></div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="why-item"><i class="fas fa-heart"></i><h4>Made with Love</h4><p>Crafted to celebrate your unique moments and emotions.</p></div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="why-item"><i class="fas fa-box-open"></i><h4>Secure Delivery</h4><p>Safe, insured and hassle-free delivery to your doorstep.</p></div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="why-item"><i class="fas fa-headset"></i><h4>Customer First</h4><p>We are always here to help and make you smile.</p></div>
            </div>
        </div>
    </section>

    {{-- ===================== CTA BANNER ===================== --}}
    <section class="story-section pb-0">
        <div class="story-cta">
            <div class="col-md-5">
                <img src="https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=800&q=80" alt="Glowia Jewels rings">
            </div>
            <div class="col-md-7">
                <div class="cta-text">
                    <h3>Be a Part of Our Story</h3>
                    <p>Thank you for trusting Glowia Jewels. We promise to keep creating memories with you.</p>
                    <a href="{{ url('/collection') }}" class="btn-gold">Explore Our Collection</a>
                </div>
            </div>
        </div>
    </section>

</div>
</div>

@endsection