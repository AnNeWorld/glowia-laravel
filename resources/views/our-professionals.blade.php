@extends('layout.app')

@section('content')
<title>Our Professionals — Glowia Jewels</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,450;0,9..144,600;1,9..144,450&family=Work+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  :root{
    --cream:#FBF6EC;
    --cream-deep:#F3EBDB;
    --ink:#1C2130;
    --ink-soft:#3A3F52;
    --gold:#B4863C;
    --gold-soft:#D9BD8A;
    --gold-line:rgba(180,134,60,0.35);
    --wine:#7B2431;
    --text:#2B271F;
    --text-muted:#6B6456;
    --radius:2px;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  html{scroll-behavior:smooth;}
  body{
    font-family:'Work Sans', sans-serif;
    background:var(--cream);
    color:var(--text);
    -webkit-font-smoothing:antialiased;
    overflow-x:hidden;
  }
  h1,h2,h3{font-family:'Fraunces', serif; font-weight:450; letter-spacing:-0.01em;}
  .eyebrow{
    font-family:'Work Sans', sans-serif;
    text-transform:uppercase;
    letter-spacing:0.22em;
    font-size:0.72rem;
    color:var(--gold);
    font-weight:600;
    display:flex;
    align-items:center;
    gap:12px;
  }
  .eyebrow::before{content:'';width:28px;height:1px;background:var(--gold);display:inline-block;}
  .wrap{max-width:1180px;margin:0 auto;padding:0 32px;}
  .reveal{opacity:0; transform:translateY(22px); transition:opacity .8s ease, transform .8s ease;}
  .reveal.in{opacity:1; transform:translateY(0);}
  .crumb{background:var(--ink); color:#cfc6b0; font-size:0.78rem; padding:14px 0; letter-spacing:0.02em;}
  .crumb .wrap{display:flex; gap:8px; align-items:center;}
  .crumb span{opacity:0.55;}
  .crumb b{color:var(--gold-soft); font-weight:500;}

  /* ===== HERO ===== */
  .hero{display:grid; grid-template-columns:1.02fr 1fr; align-items:stretch; background:var(--cream);}
  .hero-left{padding:76px 56px 60px 32px; display:flex; flex-direction:column; justify-content:center;}
  .hero-left h1{font-size:clamp(2.1rem, 3.4vw, 3.05rem); line-height:1.12; margin:18px 0 22px; color:var(--ink);}
  .hero-left h1 em{font-style:italic; color:var(--gold); position:relative;}
  .hero-left p{max-width:480px; color:var(--text-muted); font-size:1rem; line-height:1.75; margin-bottom:34px;}
  .values{display:grid; grid-template-columns:repeat(4,1fr); gap:20px; border-top:1px solid var(--gold-line); padding-top:28px;}
  .value-item{display:flex; flex-direction:column; gap:10px;}
  .value-item .ic{width:36px; height:36px; color:var(--gold);}
  .value-item b{font-family:'Fraunces',serif; font-weight:500; font-size:0.9rem; color:var(--ink);}
  .value-item span{font-size:0.76rem; color:var(--text-muted); line-height:1.4;}

  .hero-right{position:relative; background:linear-gradient(160deg,#20263a 0%, #14182a 65%, #0f1424 100%); overflow:hidden; min-height:520px;}
  .hero-right::before{
    content:'';
    position:absolute; inset:0;
    background-image:
      repeating-linear-gradient(115deg, transparent 0 78px, rgba(212,178,110,0.06) 78px 79px),
      radial-gradient(circle at 78% 18%, rgba(212,178,110,0.22), transparent 55%);
    pointer-events:none;
  }
  .hero-photo{
    position:absolute; inset:0;
    width:100%; height:100%;
    object-fit:cover;
    object-position:center top;
    opacity:0.92;
  }
  .quote-card{
    position:absolute; left:32px; right:32px; bottom:28px;
    background:rgba(20,24,40,0.72);
    border:1px solid rgba(212,178,110,0.35);
    backdrop-filter:blur(6px);
    padding:22px 26px;
    z-index:3;
  }
  .quote-card p{font-family:'Fraunces',serif; font-style:italic; color:#f2ead9; font-size:1.02rem; line-height:1.5;}
  .quote-card p b{color:var(--gold-soft); font-style:normal;}

  /* ===== LEADERS ===== */
  .section{padding:96px 0;}
  .section-head{text-align:center; margin-bottom:56px;}
  .section-head .eyebrow{justify-content:center; gap:14px;}
  .section-head .eyebrow::before,.section-head .eyebrow::after{content:'';width:28px;height:1px;background:var(--gold);}
  .section-head h2{font-size:clamp(1.8rem,2.6vw,2.5rem); color:var(--ink); margin-top:16px;}
  .leaders{display:grid; grid-template-columns:repeat(3,1fr); gap:36px;}
  .leader-card{text-align:center; background:#fff; border:1px solid var(--gold-line); padding:38px 26px 30px; transition:transform .4s ease, box-shadow .4s ease;}
  .leader-card:hover{transform:translateY(-6px); box-shadow:0 24px 44px -28px rgba(28,33,48,0.35);}
  .avatar{
    width:118px; height:118px; border-radius:50%;
    margin:0 auto 22px;
    position:relative;
    overflow:hidden;
  }
  .avatar img{
    width:100%; height:100%;
    object-fit:cover;
    border-radius:50%;
    display:block;
  }
  .avatar::before{
    content:'';
    position:absolute; inset:-7px;
    border-radius:50%;
    border:1.5px solid var(--gold);
    opacity:0.55;
    pointer-events:none;
  }
  .leader-card h3{font-size:1.18rem; color:var(--ink); margin-bottom:4px;}
  .role{color:var(--gold); font-size:0.75rem; text-transform:uppercase; letter-spacing:0.14em; font-weight:600; margin-bottom:16px; display:block;}
  .leader-card p.bio{color:var(--text-muted); font-size:0.88rem; line-height:1.6; margin-bottom:20px; min-height:62px;}
  .tags{display:flex; justify-content:center; gap:18px; border-top:1px solid var(--gold-line); padding-top:18px;}
  .tags div{display:flex; flex-direction:column; align-items:center; gap:6px;}
  .tags svg{width:20px; height:20px; color:var(--gold);}
  .tags span{font-size:0.66rem; color:var(--text-muted); max-width:70px; line-height:1.3;}

  /* ===== TIMELINE ===== */
  .timeline-wrap{background:var(--cream-deep); padding:96px 0;}
  .timeline{position:relative; display:grid; grid-template-columns:repeat(5,1fr); gap:0; margin-top:60px;}
  .timeline::before{content:''; position:absolute; top:11px; left:5%; right:5%; height:1px; background:repeating-linear-gradient(90deg, var(--gold) 0 8px, transparent 8px 16px);}
  .tl-item{text-align:center; position:relative;}
  .tl-dot{width:22px; height:22px; border-radius:50%; background:var(--cream-deep); border:2px solid var(--gold); margin:0 auto 22px; position:relative; z-index:2; display:flex; align-items:center; justify-content:center;}
  .tl-dot::after{content:''; width:8px; height:8px; border-radius:50%; background:var(--gold);}
  .tl-item.now .tl-dot{background:var(--gold); box-shadow:0 0 0 5px rgba(180,134,60,0.18);}
  .tl-year{font-family:'Fraunces',serif; font-size:1.3rem; color:var(--ink); margin-bottom:6px;}
  .tl-title{font-size:0.85rem; font-weight:600; color:var(--wine); margin-bottom:8px;}
  .tl-desc{font-size:0.78rem; color:var(--text-muted); line-height:1.55; max-width:170px; margin:0 auto;}

  /* ===== STATS ===== */
  .stats{background:var(--ink); color:#fff; padding:56px 0;}
  .stats .wrap{display:grid; grid-template-columns:repeat(5,1fr); text-align:center;}
  .stat b{display:block; font-family:'Fraunces',serif; font-size:2rem; color:var(--gold-soft); margin-bottom:6px;}
  .stat span{font-size:0.74rem; letter-spacing:0.06em; text-transform:uppercase; color:#b9b3a2;}
  .stat + .stat{border-left:1px solid rgba(255,255,255,0.1);}

  /* ===== CTA ===== */
  .cta{padding:90px 0 110px; text-align:center;}
  .cta h2{font-size:clamp(1.7rem,2.4vw,2.3rem); color:var(--ink); margin-bottom:14px;}
  .cta p{color:var(--text-muted); max-width:520px; margin:0 auto 30px; line-height:1.7;}
  .btn{display:inline-flex; align-items:center; gap:10px; background:var(--ink); color:#f2ead9; padding:15px 34px; font-size:0.82rem; letter-spacing:0.1em; text-transform:uppercase; font-weight:600; text-decoration:none; border:1px solid var(--ink); transition:background .3s ease, color .3s ease;}
  .btn:hover{background:transparent; color:var(--ink);}

  footer.page-footer{text-align:center; padding:26px 0; font-size:0.75rem; color:var(--text-muted); border-top:1px solid var(--gold-line);}

  @media(max-width:900px){
    .hero{grid-template-columns:1fr;}
    .hero-right{min-height:380px;}
    .values{grid-template-columns:repeat(2,1fr);}
    .leaders{grid-template-columns:1fr; max-width:420px; margin:0 auto;}
    .timeline{grid-template-columns:repeat(2,1fr); row-gap:40px;}
    .timeline::before{display:none;}
    .stats .wrap{grid-template-columns:repeat(2,1fr); gap:28px;}
    .stat + .stat{border-left:none;}
    .wrap{padding:0 22px;}
    .hero-left{padding:56px 22px 40px;}
  }
</style>

  <div class="crumb">
    <div class="wrap">
      <span>Home</span><span>›</span><span>Our Story</span><span>›</span><b>Our Professionals</b>
    </div>
  </div>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-left reveal">
      <div class="eyebrow">Our Professionals</div>
      <h1>The People Behind <em>Glowia Jewels</em></h1>
      <p>At Glowia Jewels, our strength lies in the people who turn vision into reality. A team driven by passion, guided by values, and committed to delivering timeless elegance in every piece we craft.</p>

      <div class="values">
        <div class="value-item">
          <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M6 2h12l4 6-10 14L2 8Z"/><path d="M2 8h20M9 2l3 6-3 14M15 2l-3 6 3 14"/></svg>
          <b>Expert Leadership</b>
          <span>Experience that drives excellence</span>
        </div>
        <div class="value-item">
          <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M12 2 4 5v6c0 5.2 3.4 9.7 8 11 4.6-1.3 8-5.8 8-11V5l-8-3Z"/></svg>
          <b>Integrity &amp; Trust</b>
          <span>Honesty in every decision we make</span>
        </div>
        <div class="value-item">
          <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><circle cx="8" cy="8" r="3.2"/><circle cx="16" cy="8" r="3.2"/><path d="M2 20c0-3.3 2.7-5.5 6-5.5s6 2.2 6 5.5M10 20c0-3.3 2.7-5.5 6-5.5s6 2.2 6 5.5"/></svg>
          <b>Team Collaboration</b>
          <span>Working together to create the best</span>
        </div>
        <div class="value-item">
          <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M12 21s-7.6-4.6-10-9.3C.4 8.2 2.5 4.5 6.2 4a5 5 0 0 1 5.8 3 5 5 0 0 1 5.8-3c3.7.5 5.8 4.2 4.2 7.7C19.6 16.4 12 21 12 21Z"/></svg>
          <b>Customer Commitment</b>
          <span>Dedicated to your happiness</span>
        </div>
      </div>
    </div>

    <div class="hero-right reveal">
      {{-- Dummy image: put your real team photo at public/images/team/team-hero.jpg --}}
      <img class="hero-photo" src="{{ asset('images/team/team.png') }}" alt="Glowia Jewels team">
      <div class="quote-card">
        <p>“Great jewelry begins with great people. Together, we create more than beauty — <b>we create lasting relationships.</b>”</p>
      </div>
    </div>
  </section>

  <!-- LEADERS -->
  <section class="section">
    <div class="wrap">
      <div class="section-head reveal">
        <div class="eyebrow">Meet Our Leaders</div>
        <h2>Experience. Vision. Commitment.</h2>
      </div>

      <div class="leaders">
        <div class="leader-card reveal">
          <div class="avatar">
            {{-- Dummy image: public/images/team/irfan-ansari.jpg --}}
            <img src="{{ asset('images/team/irfanbhai.png') }}" alt="Mohammad Irfan Ansari">
          </div>
          <a href="{{ route('team.irfan')}}" style="text-decoration:none;color:#000000;">
          <h3>Mohammad Irfan Ansari</h3>
          <span class="role">Founder</span>
          <p class="bio">Started the journey with ₹4,000 and a big dream — to create something extraordinary.</p>
          </a>
          <div class="tags">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v20M6 6h9a3 3 0 0 1 0 6H8a3 3 0 0 0 0 6h10"/></svg><span>Entrepreneur at Heart</span></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 21s-7.6-4.6-10-9.3C.4 8.2 2.5 4.5 6.2 4a5 5 0 0 1 5.8 3 5 5 0 0 1 5.8-3c3.7.5 5.8 4.2 4.2 7.7C19.6 16.4 12 21 12 21Z"/></svg><span>Passion for Jewelry</span></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 21h18M6 21V9l6-5 6 5v12M10 21v-6h4v6"/></svg><span>Strong Foundation</span></div>
          </div>
        </div>

        <div class="leader-card reveal">
          <div class="avatar">
            {{-- Dummy image: public/images/team/noor-mazhar.jpg --}}
            <img src="{{ asset('images/team/noor.png') }}" alt="Noor Mazhar">
          </div>
          <a href="{{ route('team.noor')}}" style="text-decoration:none;color:#000000;">
          <h3>Noor Mazhar</h3>
          <span class="role">Co-Founder</span>
          <p class="bio">Turning ideas into reality and building systems that power strong relationships.</p>
          </a>
          <div class="tags">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.6-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.6V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.6 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.6 1Z"/></svg><span>Operations Expert</span></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="3.2"/><circle cx="16" cy="8" r="3.2"/><path d="M2 20c0-3.3 2.7-5.5 6-5.5s6 2.2 6 5.5M10 20c0-3.3 2.7-5.5 6-5.5s6 2.2 6 5.5"/></svg><span>Team Builder</span></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.5c.6.5 1 1.3 1 2.1V16h6v-.4c0-.8.4-1.6 1-2.1A6 6 0 0 0 12 3Z"/></svg><span>Innovative Thinker</span></div>
          </div>
        </div>
        <div class="leader-card reveal">
          <div class="avatar">
            {{-- Dummy image: public/images/team/mobeen-ansari.jpg --}}
            <img src="{{ asset('images/team/mobeen.png') }}" alt="Mohammad Mobeen Ansari">
          </div>
          <a href="{{ route('team.mobeen')}}" style="text-decoration:none;color:#000000;">
          <h3> Mobeen Ansari</h3>
          <span class="role">CEO &amp; Director</span>
          <p class="bio">Leading Glowia Jewels with a vision for innovation, quality, and timeless craftsmanship.</p>
          </a>
          <div class="tags">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></svg><span>15+ Years Experience</span></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5"/></svg><span>Visionary Leader</span></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 17l6-6 4 4 8-8"/><path d="M15 5h6v6"/></svg><span>Strategy &amp; Growth</span></div>
          </div>
        </div>



      </div>
    </div>
  </section>

  <!-- TIMELINE -->
  <div class="timeline-wrap">
    <div class="wrap">
      <div class="section-head reveal">
        <div class="eyebrow">Our Journey So Far</div>
        <h2>From a Small Beginning to a Trusted Name</h2>
      </div>

      <div class="timeline reveal">
        <div class="tl-item">
          <div class="tl-dot"></div>
          <div class="tl-year">2018</div>
          <div class="tl-title">The Beginning</div>
          <div class="tl-desc">Started the journey with just ₹4,000 and a passion for jewelry.</div>
        </div>
        <div class="tl-item">
          <div class="tl-dot"></div>
          <div class="tl-year">2019</div>
          <div class="tl-title">First Creations</div>
          <div class="tl-desc">Designed our first collection with love and dedication.</div>
        </div>
        <div class="tl-item">
          <div class="tl-dot"></div>
          <div class="tl-year">2021</div>
          <div class="tl-title">Growing Family</div>
          <div class="tl-desc">Expanded the range and earned the trust of thousands.</div>
        </div>
        <div class="tl-item">
          <div class="tl-dot"></div>
          <div class="tl-year">2023</div>
          <div class="tl-title">Stronger Family</div>
          <div class="tl-desc">Glowia family grew larger with more happy customers.</div>
        </div>
        <div class="tl-item now">
          <div class="tl-dot"></div>
          <div class="tl-year">Today</div>
          <div class="tl-title">A Brand You Love</div>
          <div class="tl-desc">Continuing to create timeless jewelry that celebrates moments.</div>
        </div>
      </div>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats">
    <div class="wrap">
      <div class="stat"><b>50K+</b><span>Happy Customers</span></div>
      <div class="stat"><b>10K+</b><span>Unique Designs</span></div>
      <div class="stat"><b>100%</b><span>Certified Jewelry</span></div>
      <div class="stat"><b>4.9/5</b><span>Customer Rating</span></div>
      <div class="stat"><b>Pan India</b><span>Delivery</span></div>
    </div>
  </div>

  <!-- CTA -->
  <div class="cta">
    <div class="wrap reveal">
      <div class="eyebrow" style="justify-content:center; margin-bottom:14px;">A Legacy Built Together</div>
      <h2>Our professionals work every day to ensure that every Glowia piece is truly yours.</h2>
      <p>Explore a collection crafted by hands that care — where tradition meets timeless elegance.</p>
      <a href="{{ route('collections') }}" class="btn">Explore Our Collection</a>
    </div>
  </div>

  <!--<footer class="page-footer">© {{ date('Y') }} Glowia Jewels. All Rights Reserved.</footer>-->

<script>
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } });
  },{threshold:0.15});
  document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
</script>

@endsection