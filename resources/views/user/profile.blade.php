@extends('layout.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* =============================================
   PROFILE PAGE — Glowia Jewels
   Palette: ink #1a1a1a / gold #c9a84c / ivory #faf8f5
============================================= */
/* ---------- Main ---------- */
.pf-main{ flex:1; min-width:0; }

/* Hero */
.pf-hero{
    position:relative;
    overflow:hidden;
    border-radius:22px;
    padding:30px 32px;
    color:#fff;
    background:
        repeating-linear-gradient(45deg, rgba(201,168,76,.07) 0 1px, transparent 1px 34px),
        repeating-linear-gradient(-45deg, rgba(201,168,76,.07) 0 1px, transparent 1px 34px),
        linear-gradient(135deg,#2b2314 0%,#1a1a1a 58%);
    display:flex;
    align-items:center;
    gap:24px;
    flex-wrap:wrap;
}
.pf-hero::after{
    content:"";
    position:absolute;
    width:300px; height:300px;
    right:-90px; top:-130px;
    border-radius:50%;
    background:radial-gradient(circle, rgba(232,201,122,.35), transparent 68%);
    pointer-events:none;
}
.pf-avatar{
    position:relative;
    width:84px; height:84px;
    border-radius:50%;
    background:linear-gradient(150deg,#e8c97a,#a07830);
    color:#1a1a1a;
    font-family:'Cormorant Garamond',serif;
    font-size:40px;
    font-weight:700;
    display:flex; align-items:center; justify-content:center;
    box-shadow:0 0 0 4px rgba(201,168,76,.28), 0 12px 30px -8px rgba(0,0,0,.6);
    flex-shrink:0;
    z-index:1;
}
.pf-hero-info{ position:relative; z-index:1; flex:1; min-width:210px; }
.pf-hero-name{
    font-family:'Cormorant Garamond',serif;
    font-size:clamp(26px,4vw,34px);
    font-weight:700;
    letter-spacing:.5px;
    line-height:1.1;
    margin:0 0 6px;
}
.pf-hero-email{
    font-size:13px;
    color:#d8ccaa;
    word-break:break-all;
    margin-bottom:12px;
}
.pf-chips{ display:flex; flex-wrap:wrap; gap:8px; }
.pf-chip{
    display:inline-flex; align-items:center; gap:7px;
    font-size:12px;
    padding:5px 12px;
    border-radius:30px;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(232,201,122,.28);
    color:#f1e6c6;
}
.pf-chip i{ color:#e8c97a; font-size:11px; }

.pf-progress{
    position:relative; z-index:1;
    width:210px;
    flex-shrink:0;
}
.pf-progress-top{
    display:flex; justify-content:space-between; align-items:baseline;
    font-size:12.5px; color:#d8ccaa; margin-bottom:8px;
}
.pf-progress-top strong{
    font-family:'Cormorant Garamond',serif;
    font-size:24px; color:#e8c97a; font-weight:700;
}
.pf-bar{
    height:7px; border-radius:10px;
    background:rgba(255,255,255,.14);
    overflow:hidden;
}
.pf-bar span{
    display:block; height:100%;
    border-radius:10px;
    background:linear-gradient(90deg,#c9a84c,#f0d58c);
}
.pf-progress small{ display:block; margin-top:8px; font-size:11.5px; color:#bfb38f; }

/* Alerts */
.pf-alert{
    display:flex; align-items:center; gap:10px;
    border-radius:14px;
    padding:13px 16px;
    font-size:13.5px;
    font-weight:500;
    margin-top:18px;
}
.pf-alert.success{ background:#e8f5ec; color:#17653a; border:1px solid #c9e8d5; }
.pf-alert.error{ background:#fdecea; color:#b3382c; border:1px solid #f5c2bc; }

/* Form card */
.pf-card{
    background:#fff;
    border:1px solid #f0ece4;
    border-radius:22px;
    padding:30px 32px 26px;
    margin-top:20px;
}
.pf-section + .pf-section{
    margin-top:30px;
    padding-top:28px;
    border-top:1px dashed #e8e0d0;
}
.pf-section-head{
    display:flex; align-items:center; gap:14px;
    margin-bottom:20px;
}
.pf-section-icon{
    width:42px; height:42px;
    border-radius:13px;
    background:#f7f0dd;
    color:#a07830;
    display:flex; align-items:center; justify-content:center;
    font-size:16px;
    flex-shrink:0;
}
.pf-section-head h3{
    font-family:'Cormorant Garamond',serif;
    font-size:23px;
    font-weight:700;
    color:#1a1a1a;
    margin:0;
    line-height:1.1;
}
.pf-section-head p{
    font-size:12.5px;
    color:#8a8576;
    margin:3px 0 0;
}

.pf-label{
    display:block;
    font-size:13px;
    font-weight:500;
    color:#4a463b;
    margin-bottom:7px;
}
.pf-field{ position:relative; }
.pf-field > i{
    position:absolute;
    left:16px; top:50%;
    transform:translateY(-50%);
    font-size:14px;
    color:#b3a98c;
    pointer-events:none;
    transition:color .2s;
}
.pf-field.is-area > i{ top:17px; transform:none; }
.pf-field:focus-within > i{ color:#a07830; }

.pf-input{
    width:100%;
    height:50px;
    padding:0 16px 0 44px;
    border:1.5px solid #e8e0d0;
    border-radius:13px;
    background:#fdfcfa;
    font-family:inherit;
    font-size:14.5px;
    color:#1a1a1a;
    outline:none;
    transition:border-color .2s, box-shadow .2s, background .2s;
}
textarea.pf-input{
    height:96px;
    padding-top:14px;
    resize:vertical;
    line-height:1.5;
}
.pf-input:hover{ border-color:#d9cdae; }
.pf-input:focus{
    background:#fff;
    border-color:#c9a84c;
    box-shadow:0 0 0 4px rgba(201,168,76,.17);
}
.pf-input.has-error{ border-color:#e08a80; }
.pf-error{
    color:#b3382c;
    font-size:12.5px;
    margin-top:6px;
}

/* Footer bar */
.pf-actions{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    flex-wrap:wrap;
    margin-top:32px;
    padding-top:22px;
    border-top:1px solid #f0ece4;
}
.pf-note{
    font-size:12.5px;
    color:#8a8576;
    display:flex; align-items:center; gap:8px;
    max-width:360px;
}
.pf-note i{ color:#c9a84c; }
.pf-save{
    display:inline-flex; align-items:center; justify-content:center; gap:10px;
    min-width:190px;
    height:50px;
    padding:0 28px;
    border:none;
    border-radius:13px;
    background:#1a1a1a;
    color:#fff;
    font-family:inherit;
    font-size:13px;
    font-weight:600;
    letter-spacing:1.2px;
    text-transform:uppercase;
    cursor:pointer;
    transition:background .2s, transform .1s, box-shadow .2s;
}
.pf-save i{ color:#e8c97a; }
.pf-save:hover{
    background:#a07830;
    box-shadow:0 12px 26px -12px rgba(160,120,48,.8);
}
.pf-save:hover i{ color:#fff; }
.pf-save:active{ transform:scale(.98); }
.pf-save:focus-visible{ outline:3px solid rgba(201,168,76,.5); outline-offset:2px; }
.pf-save[disabled]{ opacity:.8; cursor:progress; }

/* ---------- Responsive ---------- */
@media (max-width:860px){
    .pf-progress{ width:100%; }
}
@media (max-width:640px){
    .pf-hero{ padding:24px 20px; border-radius:18px; gap:18px; }
    .pf-avatar{ width:70px; height:70px; font-size:34px; }
    .pf-card{ padding:24px 18px 20px; border-radius:18px; }
    .pf-actions{ flex-direction:column-reverse; align-items:stretch; }
    .pf-save{ width:100%; }
    .pf-note{ max-width:none; }
}
</style>

@php
    $profileInitial = $customer->name ? strtoupper(substr($customer->name, 0, 1)) : 'U';

    // Profile completion — based only on the fields actually shown in this form
    $checks = [$customer->name, $customer->phone, $customer->email];
    foreach (['address', 'city', 'state', 'pincode'] as $f) {
        if (!empty($profileFields[$f])) {
            $checks[] = $customer->{$f} ?? null;
        }
    }
    $filled     = collect($checks)->filter(fn($v) => filled($v))->count();
    $completion = (int) round(($filled / max(count($checks), 1)) * 100);
@endphp

<div class="account-layout">

    {{-- Sidebar (shared across all account pages) --}}
    @include('partials.account-sidebar')

    {{-- ═════════ MAIN ═════════ --}}
    <div class="pf-main">

        {{-- Hero --}}
        <div class="pf-hero">
            <div class="pf-avatar">{{ $profileInitial }}</div>

            <div class="pf-hero-info">
                <h1 class="pf-hero-name">{{ $customer->name ?? 'My Account' }}</h1>
                @if($customer->email)
                    <div class="pf-hero-email">{{ $customer->email }}</div>
                @endif
                <div class="pf-chips">
                    <span class="pf-chip"><i class="fas fa-hashtag"></i> Customer ID {{ $customer->id }}</span>
                    @if($customer->created_at)
                        <span class="pf-chip">
                            <i class="fas fa-gem"></i> Member since {{ \Carbon\Carbon::parse($customer->created_at)->format('M Y') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="pf-progress">
                <div class="pf-progress-top">
                    <span>Profile completed</span>
                    <strong>{{ $completion }}%</strong>
                </div>
                <div class="pf-bar"><span style="width: {{ $completion }}%"></span></div>
                <small>
                    @if($completion >= 100)
                        All details are filled in.
                    @else
                        Add the missing details for faster checkout.
                    @endif
                </small>
            </div>
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="pf-alert success" role="status">
                <i class="fas fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="pf-alert error" role="alert">
                <i class="fas fa-triangle-exclamation"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Form --}}
        <div class="pf-card">

            <form action="{{ route('customer.profile.update') }}" method="POST" id="profileForm">
                @csrf

                {{-- Personal details --}}
                <div class="pf-section">
                    <div class="pf-section-head">
                        <div class="pf-section-icon"><i class="fas fa-user"></i></div>
                        <div>
                            <h3>Personal details</h3>
                            <p>We use these to confirm your orders and keep you updated.</p>
                        </div>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="pf-label" for="pf-name">Full name</label>
                            <div class="pf-field">
                                <i class="fas fa-user"></i>
                                <input type="text" id="pf-name" name="name"
                                       class="pf-input @error('name') has-error @enderror"
                                       value="{{ old('name', $customer->name) }}"
                                       autocomplete="name" required>
                            </div>
                            @error('name')
                                <div class="pf-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="pf-label" for="pf-phone">Mobile number</label>
                            <div class="pf-field">
                                <i class="fas fa-phone"></i>
                                <input type="text" id="pf-phone" name="phone"
                                       class="pf-input @error('phone') has-error @enderror"
                                       value="{{ old('phone', $customer->phone) }}"
                                       inputmode="tel" autocomplete="tel" required>
                            </div>
                            @error('phone')
                                <div class="pf-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="pf-label" for="pf-email">Email address</label>
                            <div class="pf-field">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="pf-email" name="email"
                                       class="pf-input @error('email') has-error @enderror"
                                       value="{{ old('email', $customer->email) }}"
                                       autocomplete="email" required>
                            </div>
                            @error('email')
                                <div class="pf-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Default address --}}
                @if($profileFields['address'] || $profileFields['city'] || $profileFields['state'] || $profileFields['pincode'])

                <div class="pf-section">
                    <div class="pf-section-head">
                        <div class="pf-section-icon"><i class="fas fa-location-dot"></i></div>
                        <div>
                            <h3>Default address</h3>
                            <p>Your orders will be delivered here unless you choose another address.</p>
                        </div>
                    </div>

                    <div class="row g-3">

                        @if($profileFields['address'])
                        <div class="col-12">
                            <label class="pf-label" for="pf-address">Address</label>
                            <div class="pf-field is-area">
                                <i class="fas fa-house"></i>
                                <textarea id="pf-address" name="address"
                                          class="pf-input @error('address') has-error @enderror"
                                          autocomplete="street-address">{{ old('address', $customer->address) }}</textarea>
                            </div>
                            @error('address')
                                <div class="pf-error">{{ $message }}</div>
                            @enderror
                        </div>
                        @endif

                        @if($profileFields['city'])
                        <div class="col-md-4">
                            <label class="pf-label" for="pf-city">City</label>
                            <div class="pf-field">
                                <i class="fas fa-city"></i>
                                <input type="text" id="pf-city" name="city"
                                       class="pf-input @error('city') has-error @enderror"
                                       value="{{ old('city', $customer->city) }}"
                                       autocomplete="address-level2">
                            </div>
                            @error('city')
                                <div class="pf-error">{{ $message }}</div>
                            @enderror
                        </div>
                        @endif

                        @if($profileFields['state'])
                        <div class="col-md-4">
                            <label class="pf-label" for="pf-state">State</label>
                            <div class="pf-field">
                                <i class="fas fa-map"></i>
                                <input type="text" id="pf-state" name="state"
                                       class="pf-input @error('state') has-error @enderror"
                                       value="{{ old('state', $customer->state) }}"
                                       autocomplete="address-level1">
                            </div>
                            @error('state')
                                <div class="pf-error">{{ $message }}</div>
                            @enderror
                        </div>
                        @endif

                        @if($profileFields['pincode'])
                        <div class="col-md-4">
                            <label class="pf-label" for="pf-pincode">Pincode</label>
                            <div class="pf-field">
                                <i class="fas fa-map-pin"></i>
                                <input type="text" id="pf-pincode" name="pincode"
                                       class="pf-input @error('pincode') has-error @enderror"
                                       value="{{ old('pincode', $customer->pincode) }}"
                                       inputmode="numeric" autocomplete="postal-code">
                            </div>
                            @error('pincode')
                                <div class="pf-error">{{ $message }}</div>
                            @enderror
                        </div>
                        @endif

                    </div>
                </div>

                @endif

                {{-- Actions --}}
                <div class="pf-actions">
                    <div class="pf-note">
                        <i class="fas fa-lock"></i>
                        Your details are only used for delivery and order updates.
                    </div>
                    <button type="submit" class="pf-save" id="pfSaveBtn">
                        <i class="fas fa-floppy-disk"></i> Save changes
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

<script>
    // Prevent double submits and show progress
    document.getElementById('profileForm').addEventListener('submit', function () {
        var btn = document.getElementById('pfSaveBtn');
        btn.setAttribute('disabled', 'disabled');
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Saving...';
    });
</script>

@endsection