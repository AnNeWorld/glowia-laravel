@extends('admin.app')
@section('content')

<style>
    .st-wrap{max-width:1000px;margin:2rem auto;padding:0 1rem}
    .st-head{display:flex;align-items:center;gap:.85rem;margin-bottom:1.5rem}
    .st-head .ic{width:46px;height:46px;border-radius:14px;background:linear-gradient(135deg,#198754,#20c997);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.15rem;box-shadow:0 4px 12px rgba(25,135,84,.3)}
    .st-head h1{font-size:1.4rem;font-weight:800;color:#212529;margin:0 0 .1rem}
    .st-head p{font-size:.82rem;color:#6c757d;margin:0}

    .st-grid{display:grid;grid-template-columns:1.6fr 1fr;gap:1.25rem;align-items:start}

    .st-card{background:#fff;border:1px solid #e5e7eb;border-radius:16px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.05)}
    .st-card-h{background:linear-gradient(135deg,#198754,#20c997);padding:1rem 1.5rem;display:flex;align-items:center;gap:.75rem;color:#fff}
    .st-card-h h2{font-size:1rem;font-weight:700;margin:0;color:#fff}
    .st-card-b{padding:1.75rem 1.5rem}

    .st-alert{display:flex;align-items:center;gap:.6rem;background:#d1fae5;border:1px solid #a7f3d0;border-radius:10px;padding:.75rem 1rem;font-size:.85rem;font-weight:600;color:#047857;margin-bottom:1.5rem}

    .st-form{display:flex;flex-direction:column;gap:1.2rem}
    .st-row{display:grid;grid-template-columns:1fr 1fr;gap:1.2rem}
    .st-group{display:flex;flex-direction:column;gap:.4rem}
    .st-group label{font-size:.72rem;font-weight:700;letter-spacing:.5px;color:#6c757d;margin:0;text-transform:uppercase}
    .st-in{position:relative}
    .st-in>i{position:absolute;left:.95rem;top:.85rem;color:#198754;font-size:.85rem;pointer-events:none}
    .st-in input,.st-in textarea{width:100%;padding:.7rem .9rem .7rem 2.5rem;border:1px solid #e5e7eb;border-radius:12px;background:#f8f9fa;color:#212529;font-size:.88rem;font-family:inherit;outline:none;transition:border-color .2s,box-shadow .2s,background .2s}
    .st-in input:focus,.st-in textarea:focus{border-color:#198754;box-shadow:0 0 0 3px rgba(25,135,84,.15);background:#fff}
    .st-in input::placeholder,.st-in textarea::placeholder{color:#9ca3af;font-size:.85rem}
    .st-in textarea{resize:vertical;min-height:100px}

    .st-sec{font-size:.7rem;font-weight:800;letter-spacing:.8px;color:#198754;display:flex;align-items:center;gap:.5rem;text-transform:uppercase}
    .st-sec::after{content:'';flex:1;height:1px;background:#e5e7eb}

    .st-foot{display:flex;justify-content:flex-end;gap:.75rem;padding-top:.5rem}
    .st-reset{display:inline-flex;align-items:center;gap:.4rem;padding:.6rem 1.2rem;border-radius:50px;border:1px solid #e5e7eb;background:#f8f9fa;color:#495057;font-size:.82rem;font-weight:600;cursor:pointer;font-family:inherit}
    .st-reset:hover{background:#e9ecef}
    .st-save{display:inline-flex;align-items:center;gap:.5rem;padding:.65rem 1.7rem;border-radius:50px;border:0;background:linear-gradient(135deg,#198754,#20c997);color:#fff;font-size:.85rem;font-weight:700;cursor:pointer;box-shadow:0 3px 10px rgba(25,135,84,.3);font-family:inherit}
    .st-save:hover{opacity:.92}.st-save:active{transform:scale(.97)}

    /* Live preview */
    .st-pv{border-radius:16px;background:linear-gradient(135deg,#146c43,#198754 55%,#20c997);color:#fff;padding:1.6rem 1.4rem;box-shadow:0 6px 18px rgba(25,135,84,.25);position:sticky;top:1rem;overflow:hidden}
    .st-pv::after{content:'\f3a5';font-family:'Font Awesome 5 Free','Font Awesome 6 Free';font-weight:900;position:absolute;right:-10px;bottom:-20px;font-size:7rem;opacity:.1}
    .st-pv-tag{font-size:.65rem;text-transform:uppercase;letter-spacing:1px;opacity:.8;margin-bottom:1rem}
    .st-pv-logo{width:54px;height:54px;border-radius:16px;background:rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:1rem}
    .st-pv-name{font-size:1.15rem;font-weight:800;margin-bottom:1rem;word-break:break-word}
    .st-pv-line{display:flex;gap:.7rem;font-size:.8rem;margin-bottom:.7rem;opacity:.95;word-break:break-word;position:relative;z-index:1}
    .st-pv-line i{width:14px;margin-top:3px}

    @media(max-width:860px){.st-grid{grid-template-columns:1fr}.st-pv{position:static}}
    @media(max-width:600px){.st-row{grid-template-columns:1fr}.st-card-b{padding:1.25rem 1rem}.st-foot{flex-direction:column-reverse}.st-reset,.st-save{width:100%;justify-content:center}}
</style>

<div class="st-wrap">

    <div class="st-head">
        <div class="ic"><i class="fas fa-sliders-h"></i></div>
        <div>
            <h1>Settings</h1>
            <p>Manage your shop information and preferences</p>
        </div>
    </div>

    <div class="st-grid">

        <div class="st-card">
            <div class="st-card-h"><i class="fas fa-cog"></i><h2>Shop Settings</h2></div>

            <div class="st-card-b">
                @if(session('success'))
                    <div class="st-alert"><i class="fas fa-check-circle"></i>{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('admin.settings.update') }}" class="st-form" id="settingsForm">
                    @csrf

                    <div class="st-sec">Shop Information</div>

                    <div class="st-row">
                        <div class="st-group">
                            <label>Shop Name</label>
                            <div class="st-in"><i class="fas fa-store"></i>
                                <input type="text" name="shop_name" value="{{ $settings['shop_name'] ?? '' }}" placeholder="e.g. My Jewellery Store"></div>
                        </div>
                        <div class="st-group">
                            <label>Contact Number</label>
                            <div class="st-in"><i class="fas fa-phone"></i>
                                <input type="text" name="contact" value="{{ $settings['contact'] ?? '' }}" placeholder="e.g. +91 98765 43210"></div>
                        </div>
                    </div>

                    <div class="st-group">
                        <label>Email Address</label>
                        <div class="st-in"><i class="fas fa-envelope"></i>
                            <input type="email" name="email" value="{{ $settings['email'] ?? '' }}" placeholder="e.g. admin@yourshop.com"></div>
                    </div>

                    <div class="st-group">
                        <label>Address</label>
                        <div class="st-in"><i class="fas fa-location-dot"></i>
                            <textarea name="address" placeholder="Shop address...">{{ $settings['address'] ?? '' }}</textarea></div>
                    </div>

                    <div class="st-foot">
                        <button type="reset" class="st-reset"><i class="fas fa-undo"></i> Reset</button>
                        <button type="submit" class="st-save"><i class="fas fa-save"></i> Save Settings</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="st-pv">
            <div class="st-pv-tag">Live Preview</div>
            <div class="st-pv-logo"><i class="fas fa-gem"></i></div>
            <div class="st-pv-name" id="pvName">{{ $settings['shop_name'] ?? 'Your Shop Name' }}</div>
            <div class="st-pv-line"><i class="fas fa-phone"></i><span id="pvContact">{{ $settings['contact'] ?? 'Contact number' }}</span></div>
            <div class="st-pv-line"><i class="fas fa-envelope"></i><span id="pvEmail">{{ $settings['email'] ?? 'Email address' }}</span></div>
            <div class="st-pv-line"><i class="fas fa-location-dot"></i><span id="pvAddress">{{ $settings['address'] ?? 'Shop address' }}</span></div>
        </div>

    </div>
</div>

<script>
(function () {
    var form = document.getElementById('settingsForm');
    var map = {
        shop_name: ['pvName', 'Your Shop Name'],
        contact:   ['pvContact', 'Contact number'],
        email:     ['pvEmail', 'Email address'],
        address:   ['pvAddress', 'Shop address']
    };
    function update() {
        Object.keys(map).forEach(function (n) {
            var f = form.elements[n];
            document.getElementById(map[n][0]).textContent = (f && f.value.trim()) ? f.value : map[n][1];
        });
    }
    form.addEventListener('input', update);
    form.addEventListener('reset', function () { setTimeout(update, 0); });
})();
</script>

@endsection