<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Work in Progress</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#eef2f7; --surface:#ffffff; --ink:#14213d; --muted:#5b6780; --line:#d5dce8;
  --accent:#2f5bea; --accent-ink:#ffffff; --stripe1:#ffc233; --stripe2:#14213d;
  box-sizing:border-box;
  padding-top:env(safe-area-inset-top,0px); padding-bottom:env(safe-area-inset-bottom,0px);
}
@media (prefers-color-scheme: dark){
  :root:not([data-theme="light"]){
    --bg:#0e1424; --surface:#172038; --ink:#eef2fb; --muted:#9aa6c2; --line:#2a3555;
    --accent:#6f93ff; --accent-ink:#0e1424; --stripe1:#ffc233; --stripe2:#0e1424;
  }
}
:root[data-theme="dark"]{
  --bg:#0e1424; --surface:#172038; --ink:#eef2fb; --muted:#9aa6c2; --line:#2a3555;
  --accent:#6f93ff; --accent-ink:#0e1424; --stripe1:#ffc233; --stripe2:#0e1424;
}
html{scroll-padding-top:env(safe-area-inset-top,0px);color-scheme:light dark}
*,*::before,*::after{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:"DM Sans",system-ui,sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
.wrap{width:100%;max-width:880px;background:var(--surface);border:1px solid var(--line);border-radius:20px;overflow:hidden;display:grid;grid-template-columns:1.15fr 1fr}
.tape{grid-column:1/-1;height:14px;background:repeating-linear-gradient(-45deg,var(--stripe1) 0 18px,var(--stripe2) 18px 36px)}
.msg{padding:48px 40px}
.msg h1{font-family:"Bricolage Grotesque",system-ui,sans-serif;font-weight:800;font-size:clamp(2rem,5vw,3rem);line-height:1.05;margin:0 0 16px;letter-spacing:-.02em}
.msg p{color:var(--muted);line-height:1.6;margin:0 0 12px;max-width:38ch}
.bar{margin-top:28px;height:8px;border-radius:99px;background:var(--line);overflow:hidden;max-width:280px}
.note{font-size:.85rem;margin-top:10px!important}
.bar i{display:block;height:100%;width:65%;background:var(--accent);border-radius:99px}
.login{padding:48px 40px;border-left:1px solid var(--line);display:flex;flex-direction:column;justify-content:center}
.login h2{font-family:"Bricolage Grotesque",system-ui,sans-serif;font-size:1.4rem;margin:0 0 6px}
@keyframes shake{0%,100%{transform:translateX(0)}20%,60%{transform:translateX(-8px)}40%,80%{transform:translateX(8px)}}
.shake{animation:shake .4s}
@media (prefers-reduced-motion:reduce){.shake{animation:none}}
.login .sub{color:var(--muted);margin:0 0 22px;font-size:.95rem}
label{display:block;font-weight:500;font-size:.9rem;margin-bottom:6px}
input{width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:10px;background:var(--bg);color:var(--ink);font:inherit;margin-bottom:16px}
input:focus-visible,button:focus-visible{outline:3px solid var(--accent);outline-offset:2px}
button{width:100%;padding:13px;border:0;border-radius:10px;background:var(--accent);color:var(--accent-ink);font:inherit;font-weight:700;cursor:pointer}
button:hover{filter:brightness(1.08)}
button{position:relative;z-index:5;transition:transform .25s cubic-bezier(.3,1.4,.5,1)}
@media (prefers-reduced-motion:reduce){button{transition:none}}
.login{position:relative}
#err{color:#d6336c;font-size:.88rem;min-height:1.2em;margin:0 0 10px}
@media (max-width:720px){
  .wrap{grid-template-columns:1fr}
  .login{border-left:0;border-top:1px solid var(--line)}
  .msg,.login{padding:32px 24px}
}
</style>
</head>
<body>
<main class="wrap">
  <div class="tape" aria-hidden="true"></div>
  <section class="msg">
    <h1>Work is currently in progress</h1>
    <p>Our developers are hard at work. Mostly on coffee, but also on the site.</p>
    <p>Got the secret handshake? Log in and we will let you peek inside.</p>
    <div class="bar" role="img" aria-label="Progress about 65 percent"><i></i></div>
    <p class="note">65% done. The other 35% is bugs.</p>
  </section>
  <section class="login">
    <h2>Hello, human 👋</h2>
    <p class="sub">Enter your credentials and we will teleport you to the good stuff. Fair warning: the button is shy.</p>
    <form id="f" novalidate>
      <label for="u">Username</label>
      <input id="u" type="text" autocomplete="username" placeholder="Who goes there?">
      <label for="p">Password</label>
      <input id="p" type="password" autocomplete="current-password" placeholder="Say the magic word">
      <p id="err" role="alert"></p>
      <button type="submit" id="btn">Let me in</button>
    </form>
  </section>
</main>
<script>
var jokes=[
  "Wrong! Now the button is scared of you.",
  "Nope. The button says catch me if you can.",
  "Still wrong. The button is doing cardio.",
  "Incorrect. The button has left the building.",
  "Nice try. The button is faster than you."
];
var tries=0, armed=true, offX=0, offY=0;
var form=document.getElementById('f'), btn=document.getElementById('btn');
var uEl=document.getElementById('u'), pEl=document.getElementById('p'), err=document.getElementById('err');
var wrap=document.querySelector('.wrap');

function isCorrect(){ return uEl.value.trim().toLowerCase()==='glowia' && pEl.value==='welcome'; }

function moveBtn(x,y){ offX=x; offY=y; btn.style.transform='translate('+x+'px,'+y+'px)'; }

function dodge(){
  if(!armed || isCorrect()) return;
  var box=wrap.getBoundingClientRect(), r=btn.getBoundingClientRect(), pad=10;
  var baseL=r.left-offX, baseT=r.top-offY;
  var minX=box.left+pad-baseL, maxX=box.right-pad-r.width-baseL;
  var minY=box.top+18+pad-baseT, maxY=box.bottom-pad-r.height-baseT;
  var x,y,k=0;
  do{
    x=minX+Math.random()*(maxX-minX);
    y=minY+Math.random()*(maxY-minY);
    k++;
  } while(k<12 && Math.hypot(x-offX,y-offY)<110);
  moveBtn(x,y);
}

btn.addEventListener('pointerenter',dodge);
btn.addEventListener('focus',dodge);
btn.addEventListener('touchstart',function(e){
  if(armed && !isCorrect()){ e.preventDefault(); dodge(); }
},{passive:false});

function onType(){
  if(armed && isCorrect()){
    moveBtn(0,0);
    err.style.color='#2b9348';
    err.textContent='Okay okay, that is right. The button has calmed down.';
  }
}
uEl.addEventListener('input',onType);
pEl.addEventListener('input',onType);

form.addEventListener('submit',function(e){
  e.preventDefault();
  var u=uEl.value.trim(), p=pEl.value;
  if(!u||!p){err.style.color='';err.textContent='Both boxes are empty-handed. Fill them in!';return;}
  if(isCorrect()){
    armed=false; moveBtn(0,0);
    err.style.color='#2b9348';
    err.textContent='Access granted. Welcome, Glowia! Teleporting...';
    btn.disabled=true; btn.textContent='Teleporting...';
    setTimeout(function(){ window.location.href="{{ route('home') }}"; },1200);
  } else {
    armed=true;
    err.style.color='';
    err.textContent=jokes[tries++ % jokes.length];
    form.classList.remove('shake'); void form.offsetWidth; form.classList.add('shake');
    setTimeout(dodge,350);
  }
});
</script>
</body>
</html>