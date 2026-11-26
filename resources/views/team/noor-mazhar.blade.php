@extends('layout.app')

@section('content')
<title>Noor Mazhar — Co-Founder | Glowia Jewels</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,450;0,9..144,600;1,9..144,450&family=Work+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  :root{
    --cream:#FBF6EC;
    --cream-deep:#F3EBDB;
    --ink:#1C2130;
    --gold:#B4863C;
    --gold-soft:#D9BD8A;
    --gold-line:rgba(180,134,60,0.35);
    --wine:#7B2431;
    --text:#2B271F;
    --text-muted:#6B6456;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  html{scroll-behavior:smooth;}
  body{font-family:'Work Sans', sans-serif; background:var(--cream); color:var(--text); -webkit-font-smoothing:antialiased; overflow-x:hidden;}
  h1,h2,h3{font-family:'Fraunces', serif; font-weight:450; letter-spacing:-0.01em;}
  .eyebrow{font-family:'Work Sans', sans-serif; text-transform:uppercase; letter-spacing:0.22em; font-size:0.72rem; color:var(--gold); font-weight:600; display:flex; align-items:center; gap:12px;}
  .eyebrow::before{content:'';width:28px;height:1px;background:var(--gold);display:inline-block;}
  .wrap{max-width:920px;margin:0 auto;padding:0 32px;}
  .reveal{opacity:0; transform:translateY(22px); transition:opacity .8s ease, transform .8s ease;}
  .reveal.in{opacity:1; transform:translateY(0);}

  .crumb{background:var(--ink); color:#cfc6b0; font-size:0.78rem; padding:14px 0; letter-spacing:0.02em;}
  .crumb .wrap{max-width:1180px; display:flex; gap:8px; align-items:center;}
  .crumb span{opacity:0.55;}
  .crumb b{color:var(--gold-soft); font-weight:500;}

  /* ===== PROFILE HERO ===== */
  .profile-hero{
    background:linear-gradient(160deg,#20263a 0%, #14182a 65%, #0f1424 100%);
    padding:80px 0 70px;
    position:relative;
    overflow:hidden;
  }
  .profile-hero::before{
    content:'';
    position:absolute; inset:0;
    background-image:radial-gradient(circle at 82% 12%, rgba(212,178,110,0.22), transparent 55%);
    pointer-events:none;
  }
  .profile-hero .wrap{
    max-width:1180px;
    display:grid;
    grid-template-columns:220px 1fr;
    gap:48px;
    align-items:center;
  }
  .profile-photo{
    width:220px; height:220px;
    border-radius:50%;
    position:relative;
    overflow:hidden;
  }
  .profile-photo::before{
    content:'';
    position:absolute; inset:-8px;
    border-radius:50%;
    border:1.5px solid var(--gold);
    opacity:0.6;
  }
  .profile-photo img{width:100%; height:100%; object-fit:cover; display:block; border-radius:50%;}
  .profile-text .eyebrow{color:var(--gold-soft);}
  .profile-text .eyebrow::before{background:var(--gold-soft);}
  .profile-text h1{color:#f2ead9; font-size:clamp(1.9rem,2.8vw,2.6rem); margin:14px 0 6px;}
  .profile-text .role{color:var(--gold-soft); font-size:0.85rem; text-transform:uppercase; letter-spacing:0.14em; font-weight:600;}
  .profile-text p.lede{color:#cfc6b0; margin-top:18px; max-width:560px; line-height:1.75; font-size:0.98rem;}

  /* ===== STORY ===== */
  .story{padding:90px 0;}
  .story-intro{text-align:center; margin-bottom:64px;}
  .story-intro .eyebrow{justify-content:center; gap:14px;}
  .story-intro .eyebrow::before,.story-intro .eyebrow::after{content:'';width:28px;height:1px;background:var(--gold);}
  .story-intro h2{font-size:clamp(1.6rem,2.4vw,2.1rem); color:var(--ink); margin-top:16px;}
  .story-intro p{color:var(--text-muted); max-width:620px; margin:16px auto 0; line-height:1.8; font-size:0.98rem;}

  .chapters{position:relative;}
  .chapters::before{
    content:'';
    position:absolute; left:37px; top:8px; bottom:8px; width:1px;
    background:repeating-linear-gradient(180deg, var(--gold) 0 8px, transparent 8px 16px);
  }
  .chapter{
    display:grid;
    grid-template-columns:76px 1fr;
    gap:28px;
    margin-bottom:56px;
    position:relative;
  }
  .chapter:last-child{margin-bottom:0;}
  .chapter-num{
    width:76px; height:76px;
    border-radius:50%;
    background:#fff;
    border:1.5px solid var(--gold);
    display:flex; align-items:center; justify-content:center;
    font-family:'Fraunces',serif; font-size:1.6rem; color:var(--gold);
    position:relative; z-index:2;
    flex-shrink:0;
  }
  .chapter-body{background:#fff; border:1px solid var(--gold-line); padding:30px 34px;}
  .chapter-tag{font-size:0.7rem; text-transform:uppercase; letter-spacing:0.14em; color:var(--wine); font-weight:600; margin-bottom:8px;}
  .chapter-body h3{font-size:1.28rem; color:var(--ink); margin-bottom:14px; line-height:1.35;}
  .chapter-body p{color:var(--text-muted); line-height:1.8; font-size:0.96rem;}

  /* ===== PROMISE ===== */
  .promise{
    background:var(--ink);
    color:#fff;
    padding:80px 0;
    text-align:center;
  }
  .promise .eyebrow{justify-content:center; color:var(--gold-soft); gap:14px;}
  .promise .eyebrow::before,.promise .eyebrow::after{content:'';width:28px;height:1px;background:var(--gold-soft);}
  .promise blockquote{
    font-family:'Fraunces',serif;
    font-style:italic;
    font-size:clamp(1.25rem,2vw,1.65rem);
    line-height:1.6;
    color:#f2ead9;
    max-width:780px;
    margin:26px auto 0;
  }
  .promise blockquote b{color:var(--gold-soft); font-style:normal;}
  .promise .sign{margin-top:34px; font-size:0.85rem; color:#b9b3a2; letter-spacing:0.04em;}
  .promise .sign b{display:block; font-family:'Fraunces',serif; font-size:1.15rem; color:var(--gold-soft); font-style:normal; margin-bottom:2px;}

  /* ===== CTA ===== */
  .cta{padding:80px 0 100px; text-align:center;}
  .cta p{color:var(--text-muted); max-width:480px; margin:0 auto 26px; line-height:1.7;}
  .btn{display:inline-flex; align-items:center; gap:10px; background:var(--ink); color:#f2ead9; padding:15px 34px; font-size:0.82rem; letter-spacing:0.1em; text-transform:uppercase; font-weight:600; text-decoration:none; border:1px solid var(--ink); transition:background .3s ease, color .3s ease;}
  .btn:hover{background:transparent; color:var(--ink);}
  .btn.ghost{background:transparent; color:var(--ink); margin-left:12px;}
  .btn.ghost:hover{background:var(--ink); color:#f2ead9;}

  footer.page-footer{text-align:center; padding:26px 0; font-size:0.75rem; color:var(--text-muted); border-top:1px solid var(--gold-line);}

  @media(max-width:760px){
    .profile-hero .wrap{grid-template-columns:1fr; text-align:center; justify-items:center;}
    .profile-photo{width:160px; height:160px;}
    .profile-text p.lede{margin-left:auto; margin-right:auto;}
    .chapter{grid-template-columns:56px 1fr; gap:18px;}
    .chapter-num{width:56px; height:56px; font-size:1.2rem;}
    .chapter-body{padding:22px 20px;}
    .chapters::before{left:27px;}
    .wrap{padding:0 22px;}
  }
</style>

  <div class="crumb">
    <div class="wrap">
      <span>Home</span><span>›</span><span>Our Professionals</span><span>›</span><b>Noor Mazhar</b>
    </div>
  </div>

  <!-- PROFILE HERO -->
  <section class="profile-hero">
    <div class="wrap">
      <div class="profile-photo">
        {{-- Dummy image: public/images/team/noor-mazhar.jpg --}}
        <img src="{{ asset('images/team/noor.jpeg') }}" alt="Noor Mazhar">
      </div>
      <div class="profile-text reveal">
        <div class="eyebrow">Our Story</div>
        <h1>Noor Mazhar</h1>
        <span class="role">Co-Founder, Glowia Jewels</span>
        <p class="lede">Turning ideas into reality and building the systems that power strong relationships — the quiet engine that keeps Glowia Jewels running smoothly behind every beautiful piece.</p>
      </div>
    </div>
  </section>

  <!-- STORY -->
  <section class="story">
    <div class="wrap">
      <div class="story-intro reveal">
        <div class="eyebrow">In His Own Words</div>
        <h2>The Work Behind the Beauty</h2>
        <p><em>[Placeholder narrative — replace with Noor bhai's own words, the way Mobeen bhai's story was written, for the most authentic page.]</em> My name is Noor Mazhar, and I am the Co-Founder of Glowia Jewels. While others see the finished jewellery, my journey has been about building what happens before that — the systems, the team, and the ideas that make it all possible.</p>
      </div>

      <div class="chapters">

        <div class="chapter reveal">
          <div class="chapter-num">1</div>
          <div class="chapter-body">
            <div class="chapter-tag">Innovative Thinker</div>
            <h3>An Idea Is Only the Beginning</h3>
            <p>Every great brand needs someone who asks "how do we actually make this work?" That question became my role early on. Ideas are exciting, but turning them into something real — a process, a system, a habit — takes a different kind of patience. That has always been where I find my energy: in the space between imagination and execution.</p>
          </div>
        </div>

        <div class="chapter reveal">
          <div class="chapter-num">2</div>
          <div class="chapter-body">
            <div class="chapter-tag">Operations Expert</div>
            <h3>Building What Customers Never See</h3>
            <p>Behind every piece of jewellery that reaches a customer's hands, there is a system that made sure it was crafted right, packed with care, and delivered on time. My work has been about building that invisible backbone — the operations that let Glowia Jewels grow without losing the personal touch that made people trust us in the first place.</p>
          </div>
        </div>

        <div class="chapter reveal">
          <div class="chapter-num">3</div>
          <div class="chapter-body">
            <div class="chapter-tag">Team Builder</div>
            <h3>People Power Everything</h3>
            <p>No system runs itself — it runs because of people who believe in it. A big part of my journey has been building a team that treats every customer relationship as something worth protecting. Glowia Jewels isn't just jewellery; it's a family of people working together, and building that family has been the most meaningful part of this journey.</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- PROMISE -->
  <section class="promise">
    <div class="wrap">
      <div class="eyebrow">A Promise</div>
      <blockquote>
        “Great jewellery is not an accident — it is the result of good systems and good people working together. My promise is to keep building both, so that every customer feels the <b>care that goes into everything we make.</b>”
      </blockquote>
      <div class="sign"><b>Noor Mazhar</b>Co-Founder, Glowia Jewels</div>
    </div>
  </section>

  <!-- CTA -->
  <div class="cta">
    <div class="wrap reveal">
      <p>Meet the rest of the family behind Glowia Jewels, or explore the collection they built with love.</p>
      <a href="{{ route('our.professionals') }}" class="btn">Back to Our Professionals</a>
      <a href="{{ route('collections') }}" class="btn ghost">Explore Our Collection</a>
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