{{-- ═══════════════════════════════════════════════════════════
     ACCOUNT SIDEBAR — shared by Profile, Addresses, My Orders...
     Save as: resources/views/partials/account-sidebar.blade.php

     Usage on any account page:

        <div class="account-layout">
            @include('partials.account-sidebar')
            <div class="account-main">
                ...page content...
            </div>
        </div>

     The active link is detected automatically from the current route.
     Requires Font Awesome 6 to be loaded on the page.
     ═══════════════════════════════════════════════════════════ --}}

<style>
/* ---------- Page layout: sidebar + content ---------- */
.account-layout{
    display:flex;
    align-items:flex-start;
    gap:28px;
    padding:28px 0 48px;
}
.account-main{ flex:1; min-width:0; }

/* ---------- Sidebar ---------- */
.account-side{
    flex:0 0 240px;
    background:#fff;
    border:1px solid #f0ece4;
    border-radius:18px;
    padding:10px;
    position:sticky;
    top:90px;
}
.account-side-title{
    font-family:'Cormorant Garamond',serif;
    font-size:21px;
    font-weight:700;
    color:#1a1a1a;
    padding:12px 12px 8px;
}
.account-nav{ list-style:none; margin:0; padding:0; }
.account-nav li + li{ margin-top:2px; }
.account-nav a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:9px 12px;
    border-radius:12px;
    color:#4a463b;
    font-size:13.5px;
    font-weight:500;
    text-decoration:none;
    transition:background .2s, color .2s;
}
.account-nav a .ico{
    width:32px; height:32px;
    border-radius:10px;
    background:#faf8f5;
    color:#a07830;
    display:flex; align-items:center; justify-content:center;
    font-size:13px;
    transition:background .2s, color .2s;
    flex-shrink:0;
}
.account-nav a:hover{ background:#faf8f5; color:#a07830; }
.account-nav a.active{ background:#1a1a1a; color:#fff; }
.account-nav a.active .ico{ background:rgba(201,168,76,.18); color:#e8c97a; }
.account-nav a.logout{ color:#b3382c; margin-top:8px; }
.account-nav a.logout .ico{ background:#fdecea; color:#d04a3b; }
.account-nav a.logout:hover{ background:#fdecea; color:#b3382c; }

@media (max-width:860px){
    .account-layout{ flex-direction:column; gap:16px; padding:16px 0 32px; }
    .account-side{ position:static; width:100%; flex:none; padding:8px; }
    .account-side-title{ display:none; }
    .account-nav{ display:flex; gap:6px; overflow-x:auto; scrollbar-width:none; }
    .account-nav::-webkit-scrollbar{ display:none; }
    .account-nav li + li{ margin-top:0; }
    .account-nav a{ white-space:nowrap; padding:8px 14px 8px 10px; }
    .account-nav a.logout{ margin-top:0; }
}
</style>

@php
    $accountLinks = [
        ['route' => 'home',               'match' => 'home',                 'icon' => 'fa-house',         'label' => 'Home'],
        ['route' => 'my.orders',          'match' => 'my.orders*',           'icon' => 'fa-box',           'label' => 'My orders'],
        ['route' => 'returns.index',      'match' => 'returns.*',            'icon' => 'fa-rotate-left',   'label' => 'My returns'],
        ['route' => 'wishlist.index',     'match' => 'wishlist.*',           'icon' => 'fa-heart',         'label' => 'Wishlist'],
        ['route' => 'customer.addresses', 'match' => 'customer.addresses*',  'icon' => 'fa-location-dot',  'label' => 'Addresses'],
        ['route' => 'customer.profile',   'match' => 'customer.profile*',    'icon' => 'fa-user',          'label' => 'Profile settings'],
    ];
@endphp

<aside class="account-side">
    <div class="account-side-title">My account</div>

    <ul class="account-nav">
        @foreach($accountLinks as $link)
            @if(Route::has($link['route']))
            <li>
                <a href="{{ route($link['route']) }}"
                   class="{{ request()->routeIs($link['match']) ? 'active' : '' }}">
                    <span class="ico"><i class="fas {{ $link['icon'] }}"></i></span> {{ $link['label'] }}
                </a>
            </li>
            @endif
        @endforeach

        {{-- Customer logout (clears the customer session) --}}
        <li>
            <a href="{{ route('customer.logout') }}" class="logout">
                <span class="ico"><i class="fas fa-right-from-bracket"></i></span> Logout
            </a>
        </li>
    </ul>
</aside>