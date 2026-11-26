<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Glowia Jewels | Login</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root{
    --green:#198754;
    --green-hover:#146c43;
    --green-soft:#3b996d;
    --green-tint:#e8f3ed;
    --bg:#f2f6f3;
    --ink:#14201a;
    --ink-soft:#5d6f65;
    --border:#dbe5df;
    --danger:#b3382c;
    --danger-bg:#fdecea;
    --danger-line:#f5c2bc;
  }
  *{margin:0;padding:0;box-sizing:border-box;}
  body{
    font-family:'Plus Jakarta Sans',system-ui,sans-serif;color:var(--ink);
    -webkit-font-smoothing:antialiased;
    min-height:100vh;background:var(--bg);
    display:flex;align-items:center;justify-content:center;
    padding:32px 20px;position:relative;overflow-x:hidden;
  }
  /* green faceted band behind the card */
  body::before{
    content:"";position:absolute;inset:0 0 auto 0;height:46vh;min-height:300px;
    background:
      linear-gradient(135deg,rgba(255,255,255,.07) 25%,transparent 25%) 0 0/56px 56px,
      linear-gradient(225deg,rgba(255,255,255,.07) 25%,transparent 25%) 0 0/56px 56px,
      linear-gradient(160deg,var(--green-soft) 0%,var(--green) 55%,var(--green-hover) 100%);
    clip-path:ellipse(120% 100% at 50% 0%);
  }
  ::selection{background:var(--green);color:#fff;}

  .card{
    position:relative;z-index:1;width:100%;max-width:420px;
    background:#fff;border-radius:22px;padding:36px 34px 32px;
    box-shadow:0 24px 60px -24px rgba(20,60,40,.45), 0 2px 6px rgba(20,60,40,.08);
    animation:rise .5s cubic-bezier(.2,.7,.2,1) both;
  }
  @keyframes rise{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:none;}}

  .logo{display:flex;justify-content:center;margin-bottom:22px;min-height:60px;align-items:center;}
  .logo img{max-height:64px;max-width:210px;width:auto;height:auto;object-fit:contain;}
  .logo .fallback{display:none;font-weight:800;font-size:22px;color:var(--green);}

  h1{text-align:center;font-size:24px;font-weight:800;letter-spacing:-.3px;margin-bottom:6px;}
  .sub{text-align:center;font-size:14px;color:var(--ink-soft);margin-bottom:26px;}

  .error{
    display:none;align-items:flex-start;gap:9px;
    background:var(--danger-bg);border:1px solid var(--danger-line);color:var(--danger);
    border-radius:12px;padding:11px 14px;margin-bottom:20px;
    font-size:13px;font-weight:500;line-height:1.45;
  }
  .error.show{display:flex;}
  .error svg{width:16px;height:16px;flex-shrink:0;margin-top:1px;}

  .field{margin-bottom:18px;}
  .field label{display:block;font-size:13px;font-weight:600;margin-bottom:7px;}
  .input-wrap{position:relative;}
  .input-wrap > svg{
    position:absolute;left:15px;top:50%;transform:translateY(-50%);
    width:18px;height:18px;stroke:var(--ink-soft);pointer-events:none;transition:stroke .15s;
  }
  .input-wrap:focus-within > svg{stroke:var(--green);}
  .field input{
    width:100%;height:50px;padding:0 46px 0 44px;
    border:1.5px solid var(--border);border-radius:12px;
    font-size:14.5px;font-family:inherit;color:var(--ink);background:#fff;outline:none;
    transition:border-color .15s, box-shadow .15s;
  }
  .field input::placeholder{color:#9aaaa1;}
  .field input:hover{border-color:#c2d2c9;}
  .field input:focus{border-color:var(--green);box-shadow:0 0 0 4px rgba(25,135,84,.16);}

  .toggle{
    position:absolute;right:7px;top:50%;transform:translateY(-50%);
    width:36px;height:36px;border:none;background:none;border-radius:9px;cursor:pointer;
    display:flex;align-items:center;justify-content:center;
  }
  .toggle:hover{background:var(--green-tint);}
  .toggle:focus-visible{outline:2px solid var(--green);outline-offset:1px;}
  .toggle svg{width:18px;height:18px;stroke:var(--ink-soft);}
  .toggle .off{display:none;}
  .toggle.on .off{display:block;}
  .toggle.on .eye{display:none;}

  .row{display:flex;align-items:center;justify-content:space-between;margin:2px 0 24px;font-size:13px;}
  .remember{display:flex;align-items:center;gap:8px;color:var(--ink-soft);cursor:pointer;user-select:none;}
  .remember input{width:16px;height:16px;accent-color:var(--green);cursor:pointer;}
  .forgot{color:var(--green);font-weight:600;text-decoration:none;}
  .forgot:hover{color:var(--green-hover);text-decoration:underline;}

  .btn{
    width:100%;height:52px;border:none;border-radius:12px;
    background:var(--green);color:#fff;font-family:inherit;font-weight:700;font-size:15px;cursor:pointer;
    display:flex;align-items:center;justify-content:center;gap:10px;
    box-shadow:0 10px 22px -10px rgba(25,135,84,.9);
    transition:background .15s, transform .1s;
  }
  .btn:hover{background:var(--green-hover);}
  .btn:active{transform:scale(.985);}
  .btn:focus-visible{outline:3px solid rgba(25,135,84,.4);outline-offset:2px;}
  .btn[disabled]{opacity:.85;cursor:progress;}
  .spinner{
    width:16px;height:16px;border-radius:50%;
    border:2px solid rgba(255,255,255,.4);border-top-color:#fff;
    display:none;animation:spin .7s linear infinite;
  }
  .btn.loading .spinner{display:block;}
  @keyframes spin{to{transform:rotate(360deg);}}

  @media (max-width:440px){
    body{padding:20px 14px;}
    .card{padding:30px 22px 26px;border-radius:18px;}
    h1{font-size:22px;}
  }
  @media (prefers-reduced-motion:reduce){
    .card{animation:none;}
  }
</style>
</head>
<body>

<main class="card">
  <div class="logo">
    <img src="https://glowiajewels.com/public/images/logo.png" alt="Glowia Jewels"
         onerror="this.style.display='none';this.nextElementSibling.style.display='block';">
    <span class="fallback">Glowia Jewels</span>
  </div>

  <h1>Welcome back</h1>
  <p class="sub">Sign in to your admin account</p>

  <div class="error {{ $errors->any() ? 'show' : '' }}" id="login-error" role="alert">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5M12 16h.01"/></svg>
    <span>The email or password is incorrect. Check both and try again.</span>
  </div>

  <form method="POST" action="{{ url('/admin/login') }}" id="login-form">
    @csrf

    <div class="field">
      <label for="email">Email address</label>
      <div class="input-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@glowiajewels.com" autocomplete="username" autofocus required>
      </div>
    </div>

    <div class="field">
      <label for="password">Password</label>
      <div class="input-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 018 0v3"/></svg>
        <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
        <button type="button" class="toggle" id="togglePass" aria-label="Show password">
          <svg class="eye" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>
          <svg class="off" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.9 10.9 0 0112 19c-7 0-11-7-11-7a19.8 19.8 0 015.1-5.9M9.9 5.2A10.4 10.4 0 0112 5c7 0 11 7 11 7a19.7 19.7 0 01-2.2 3.2M1 1l22 22"/><path d="M14.1 14.1a3 3 0 11-4.2-4.2"/></svg>
        </button>
      </div>
    </div>

    <div class="row">
      <label class="remember">
        <input type="checkbox" name="remember" checked>
        <span>Remember me</span>
      </label>
      <a href="#" class="forgot">Forgot password?</a>
    </div>

    <button type="submit" class="btn" id="submit-btn">
      <span class="spinner" aria-hidden="true"></span>
      <span>Sign in</span>
    </button>
  </form>
</main>

<script>
  const passInput = document.getElementById('password');
  const toggle = document.getElementById('togglePass');
  toggle.addEventListener('click', () => {
    const show = passInput.type === 'password';
    passInput.type = show ? 'text' : 'password';
    toggle.classList.toggle('on', show);
    toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  });

  document.getElementById('login-form').addEventListener('submit', () => {
    const btn = document.getElementById('submit-btn');
    btn.classList.add('loading');
    btn.setAttribute('disabled', 'disabled');
  });
</script>

</body>
</html>