@extends('admin.app')

@section('content')

<style>
    .fo-page{--g:#1a8a55;--g-dark:#146c43;--red:#e8230c;--ink:#1f2937;--mute:#6b7280;--line:#e5e7eb}
    .fo-page *{box-sizing:border-box}

    /* header */
    .fo-head{display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:20px}
    .fo-head h2{margin:0;font-size:26px;font-weight:700;color:var(--ink)}
    .fo-head p{margin:2px 0 0;color:var(--mute);font-size:13px}
    .fo-head-actions{display:flex;gap:8px;flex-wrap:wrap}

    /* buttons */
    .fo-btn{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:8px;border:1px solid var(--line);
            background:#fff;color:var(--ink);font-size:14px;font-weight:500;cursor:pointer;text-decoration:none;transition:.2s}
    .fo-btn:hover{box-shadow:0 2px 8px rgba(0,0,0,.1)}
    .fo-btn-red{background:var(--red);border-color:var(--red);color:#fff}
    .fo-btn-green{background:var(--g);border-color:var(--g);color:#fff}
    .fo-btn-sm{padding:6px 11px;font-size:12px;border-radius:7px}
    .fo-btn-blue{background:#0d6efd;border-color:#0d6efd;color:#fff}
    .fo-btn-grey{background:#6b7280;border-color:#6b7280;color:#fff}
    .fo-btn-del{background:#fff;border-color:#fecaca;color:#dc2626}

    /* alerts */
    .fo-alert{padding:11px 15px;border-radius:8px;margin-bottom:16px;font-size:14px}
    .fo-alert.ok{background:#d1fae5;color:#065f46}
    .fo-alert.err{background:#fee2e2;color:#991b1b}

    /* stat cards */
    .fo-stats{display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:20px}
    .fo-stat{position:relative;overflow:hidden;border-radius:14px;padding:16px 18px;color:#fff;text-decoration:none;
             transition:.25s;min-height:96px}
    .fo-stat:hover{transform:translateY(-4px);box-shadow:0 10px 22px rgba(0,0,0,.18)}
    .fo-stat small{display:block;font-size:13px;opacity:.95}
    .fo-stat b{display:block;font-size:28px;margin:4px 0 2px}
    .fo-stat i{position:absolute;right:14px;top:14px;font-size:20px;background:rgba(255,255,255,.22);
               width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-style:normal}
    .fo-stat::after{content:"";position:absolute;right:-20px;bottom:-30px;width:90px;height:90px;border-radius:50%;background:rgba(255,255,255,.12)}
    .fo-stat.on{outline:3px solid rgba(0,0,0,.25)}
    .st-total{background:linear-gradient(135deg,#6d5de8,#8f7bf0)}
    .st-live{background:linear-gradient(135deg,#0fb58a,#2fd4a6)}
    .st-up{background:linear-gradient(135deg,#f59e0b,#fbbf24)}
    .st-exp{background:linear-gradient(135deg,#e0453a,#f2776b)}
    .st-off{background:linear-gradient(135deg,#6b7280,#9ca3af)}

    /* filter bar */
    .fo-box{background:#fff;border-radius:14px;padding:18px;margin-bottom:20px;box-shadow:0 1px 8px rgba(0,0,0,.06)}
    .fo-filter{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;align-items:end}
    .fo-page label{display:block;font-size:12px;font-weight:600;color:var(--mute);margin-bottom:4px}
    .fo-page input[type=text],.fo-page input[type=date],.fo-page input[type=file],.fo-page select{
        width:100%;padding:9px 11px;border:1px solid var(--line);border-radius:8px;font-size:14px;background:#fff;color:var(--ink)}
    .fo-page input:focus,.fo-page select:focus{outline:none;border-color:var(--g);box-shadow:0 0 0 3px rgba(26,138,85,.15)}
    .fo-filter-btns{display:flex;gap:8px}

    /* section title */
    .fo-sec{display:flex;align-items:center;gap:8px;margin:0 0 14px;font-size:17px;font-weight:700;color:var(--ink)}
    .fo-sec::before{content:"";width:4px;height:20px;background:#f97316;border-radius:3px}

    /* offer cards */
    .fo-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(285px,1fr));gap:18px}
    .fo-card{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 1px 8px rgba(0,0,0,.07);transition:.25s;display:flex;flex-direction:column}
    .fo-card:hover{transform:translateY(-4px);box-shadow:0 10px 24px rgba(0,0,0,.13)}
    .fo-img{position:relative}
    .fo-img img{width:100%;aspect-ratio:3/2;object-fit:cover;display:block;background:#f3f4f6}
    .fo-badge{position:absolute;top:10px;left:10px;padding:4px 11px;border-radius:20px;font-size:12px;font-weight:600;color:#fff}
    .b-live{background:#16a34a}.b-up{background:#f59e0b}.b-exp{background:#dc2626}.b-off{background:#6b7280}
    .fo-days{position:absolute;bottom:10px;right:10px;background:rgba(0,0,0,.65);color:#fff;font-size:12px;padding:3px 10px;border-radius:20px}
    .fo-body{padding:14px 16px;flex:1}
    .fo-fest{display:inline-block;background:#e8f5ee;color:var(--g-dark);font-size:12px;font-weight:600;padding:3px 10px;border-radius:20px}
    .fo-title{margin:8px 0 6px;font-size:15px;font-weight:600;color:var(--ink);line-height:1.35}
    .fo-meta{font-size:12.5px;color:var(--mute);display:flex;flex-direction:column;gap:4px}
    .fo-coupon{display:inline-flex;align-items:center;gap:8px;margin-top:10px;border:1.5px dashed var(--g);
               padding:4px 6px 4px 10px;border-radius:8px;font-size:13px;font-weight:700;color:var(--g-dark);background:#f3fbf7}
    .fo-coupon button{border:0;background:var(--g);color:#fff;border-radius:5px;font-size:11px;padding:3px 8px;cursor:pointer}
    .fo-foot{display:flex;gap:6px;padding:12px 16px;border-top:1px solid var(--line);flex-wrap:wrap}
    .fo-foot form{margin:0}

    .fo-empty{text-align:center;padding:50px 20px;color:var(--mute)}
    .fo-empty div{font-size:46px}

    /* pager */
    .fo-pager{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-top:20px;font-size:13px;color:var(--mute)}
    .fo-pager .dis{opacity:.45;pointer-events:none}

    /* modal */
    .fo-modal{display:none;position:fixed;inset:0;background:rgba(17,24,39,.6);z-index:9999;align-items:center;justify-content:center;padding:15px}
    .fo-modal.show{display:flex}
    .fo-mbox{background:#fff;border-radius:16px;width:100%;max-width:660px;max-height:92vh;overflow:auto}
    .fo-mhead{display:flex;justify-content:space-between;align-items:center;padding:16px 22px;border-bottom:1px solid var(--line);
              background:var(--g);color:#fff;border-radius:16px 16px 0 0}
    .fo-mhead h3{margin:0;font-size:18px}
    .fo-x{background:rgba(255,255,255,.2);border:0;color:#fff;width:30px;height:30px;border-radius:50%;font-size:18px;cursor:pointer}
    .fo-mbody{padding:22px}
    .fo-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    .fo-form-grid .full{grid-column:1/-1}
    .fo-preview{margin-top:8px;max-height:150px;border-radius:10px;display:none}
    .fo-mfoot{display:flex;gap:8px;justify-content:flex-end;margin-top:20px}

    @media(max-width:1100px){.fo-stats{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:640px){.fo-stats{grid-template-columns:repeat(2,1fr)}.fo-form-grid{grid-template-columns:1fr}}
</style>

<div class="fo-page">

    {{-- HEADER --}}
    <div class="fo-head">
        <div>
            <h2>Festival Offers</h2>
            <p>Festival ke cards upload karo — date khatam hote hi home page se apne aap hat jayenge.</p>
        </div>
        <div class="fo-head-actions">
            <button type="button" class="fo-btn fo-btn-red" onclick="openAdd()">＋ Add Offer</button>
            <a href="{{ route('festival.index') }}" class="fo-btn" title="Refresh / Reset">⟳</a>
        </div>
    </div>

    @if(session('success'))
        <div class="fo-alert ok">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="fo-alert err">
            @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
        </div>
    @endif

    {{-- STAT CARDS --}}
    @php $cur = request('status'); @endphp
    <div class="fo-stats">
        <a href="{{ route('festival.index') }}" class="fo-stat st-total {{ !$cur ? 'on' : '' }}">
            <small>Total Offers</small><b>{{ $stats['total'] }}</b><small>Saare cards</small><i>🎁</i>
        </a>
        <a href="{{ route('festival.index', ['status'=>'live']) }}" class="fo-stat st-live {{ $cur=='live' ? 'on' : '' }}">
            <small>Live Now</small><b>{{ $stats['live'] }}</b><small>Home par dikh rahe</small><i>✔</i>
        </a>
        <a href="{{ route('festival.index', ['status'=>'upcoming']) }}" class="fo-stat st-up {{ $cur=='upcoming' ? 'on' : '' }}">
            <small>Upcoming</small><b>{{ $stats['upcoming'] }}</b><small>Jaldi shuru honge</small><i>⏳</i>
        </a>
        <a href="{{ route('festival.index', ['status'=>'expired']) }}" class="fo-stat st-exp {{ $cur=='expired' ? 'on' : '' }}">
            <small>Expired</small><b>{{ $stats['expired'] }}</b><small>Date nikal gayi</small><i>⌛</i>
        </a>
        <a href="{{ route('festival.index', ['status'=>'disabled']) }}" class="fo-stat st-off {{ $cur=='disabled' ? 'on' : '' }}">
            <small>Disabled</small><b>{{ $stats['disabled'] }}</b><small>Band kiye hue</small><i>⛔</i>
        </a>
    </div>

    {{-- FILTERS --}}
    <div class="fo-box">
        <form method="GET" action="{{ route('festival.index') }}">
            <div class="fo-filter">
                <div>
                    <label>Search</label>
                    <input type="text" name="q" placeholder="Festival / title / coupon" value="{{ request('q') }}">
                </div>
                <div>
                    <label>Festival</label>
                    <select name="festival">
                        <option value="">Saare Festival</option>
                        @foreach($festivals as $f)
                            <option value="{{ $f }}" {{ request('festival') == $f ? 'selected' : '' }}>{{ $f }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Status</label>
                    <select name="status">
                        <option value="">Sab</option>
                        <option value="live"     {{ request('status')=='live' ? 'selected' : '' }}>Live</option>
                        <option value="upcoming" {{ request('status')=='upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="expired"  {{ request('status')=='expired' ? 'selected' : '' }}>Expired</option>
                        <option value="disabled" {{ request('status')=='disabled' ? 'selected' : '' }}>Disabled</option>
                    </select>
                </div>
                <div>
                    <label>Coupon</label>
                    <select name="coupon">
                        <option value="">Sab</option>
                        <option value="yes" {{ request('coupon')=='yes' ? 'selected' : '' }}>Coupon wale</option>
                        <option value="no"  {{ request('coupon')=='no' ? 'selected' : '' }}>Bina coupon</option>
                    </select>
                </div>
                <div>
                    <label>Date se</label>
                    <input type="date" name="from" value="{{ request('from') }}">
                </div>
                <div>
                    <label>Date tak</label>
                    <input type="date" name="to" value="{{ request('to') }}">
                </div>
                <div>
                    <label>Sort</label>
                    <select name="sort">
                        <option value="latest" {{ request('sort','latest')=='latest' ? 'selected' : '' }}>Newest pehle</option>
                        <option value="oldest" {{ request('sort')=='oldest' ? 'selected' : '' }}>Oldest pehle</option>
                        <option value="ending" {{ request('sort')=='ending' ? 'selected' : '' }}>Jaldi khatam hone wale</option>
                        <option value="name"   {{ request('sort')=='name' ? 'selected' : '' }}>Festival A-Z</option>
                    </select>
                </div>
                <div class="fo-filter-btns">
                    <button type="submit" class="fo-btn fo-btn-green">🔍 Filter</button>
                    <a href="{{ route('festival.index') }}" class="fo-btn">Reset</a>
                </div>
            </div>
        </form>
    </div>

    {{-- OFFER CARDS --}}
    <h3 class="fo-sec">Offers ({{ $offers->total() }})</h3>

    @if($offers->count())
        <div class="fo-grid">
            @foreach($offers as $o)
                @php
                    $today = now()->startOfDay();
                    $daysText = null;
                    if (!$o->is_active)                                  { $st = ['Disabled','b-off']; }
                    elseif ($o->end_date && $o->end_date->lt($today))    { $st = ['Expired','b-exp']; }
                    elseif ($o->start_date && $o->start_date->gt($today)){ $st = ['Upcoming','b-up'];
                        $daysText = 'Shuru: '.$o->start_date->format('d M'); }
                    else {
                        $st = ['Live','b-live'];
                        if ($o->end_date) {
                            $left = $today->diffInDays($o->end_date, false);
                            $daysText = $left == 0 ? 'Aaj aakhri din' : $left.' din bache';
                        }
                    }
                @endphp
                <div class="fo-card">
                    <div class="fo-img">
                        <img src="{{ asset('storage/'.$o->image) }}" alt="{{ $o->festival_name }}" loading="lazy">
                        <span class="fo-badge {{ $st[1] }}">{{ $st[0] }}</span>
                        @if($daysText)<span class="fo-days">{{ $daysText }}</span>@endif
                    </div>

                    <div class="fo-body">
                        <span class="fo-fest">{{ $o->festival_name }}</span>
                        <div class="fo-title">{{ $o->title ?: 'Koi title nahi' }}</div>

                        <div class="fo-meta">
                            <span>📅 {{ $o->start_date ? $o->start_date->format('d M Y') : '—' }}
                                → {{ $o->end_date ? $o->end_date->format('d M Y') : '—' }}</span>
                            @if($o->link)<span>🔗 {{ \Illuminate\Support\Str::limit($o->link, 32) }}</span>@endif
                        </div>

                        @if($o->coupon_code)
                            <div class="fo-coupon">
                                {{ $o->coupon_code }}
                                <button type="button" onclick="copyCode(this,'{{ $o->coupon_code }}')">Copy</button>
                            </div>
                        @endif
                    </div>

                    <div class="fo-foot">
                        <button type="button" class="fo-btn fo-btn-sm fo-btn-blue"
                            onclick="openEdit(this)"
                            data-id="{{ $o->id }}"
                            data-festival="{{ $o->festival_name }}"
                            data-title="{{ $o->title }}"
                            data-coupon="{{ $o->coupon_code }}"
                            data-link="{{ $o->link }}"
                            data-start="{{ $o->start_date ? $o->start_date->format('Y-m-d') : '' }}"
                            data-end="{{ $o->end_date ? $o->end_date->format('Y-m-d') : '' }}">
                            ✎ Edit
                        </button>

                        <a href="{{ route('festival.toggle', $o->id) }}"
                           class="fo-btn fo-btn-sm {{ $o->is_active ? 'fo-btn-grey' : 'fo-btn-green' }}">
                            {{ $o->is_active ? 'Disable' : 'Enable' }}
                        </a>

                        <form action="{{ route('festival.destroy', $o->id) }}" method="POST"
                              onsubmit="return confirm('Pakka delete karna hai?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="fo-btn fo-btn-sm fo-btn-del">🗑 Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        @if($offers->hasPages())
            <div class="fo-pager">
                <span>Showing {{ $offers->firstItem() }} - {{ $offers->lastItem() }} of {{ $offers->total() }}</span>
                <div style="display:flex;align-items:center;gap:8px">
                    <a href="{{ $offers->previousPageUrl() ?: '#' }}" class="fo-btn fo-btn-sm {{ $offers->onFirstPage() ? 'dis' : '' }}">← Pichla</a>
                    <span>Page {{ $offers->currentPage() }} / {{ $offers->lastPage() }}</span>
                    <a href="{{ $offers->nextPageUrl() ?: '#' }}" class="fo-btn fo-btn-sm {{ !$offers->hasMorePages() ? 'dis' : '' }}">Agla →</a>
                </div>
            </div>
        @endif
    @else
        <div class="fo-box fo-empty">
            <div>🎁</div>
            <p>Koi offer nahi mila. Upar <b>+ Add Offer</b> se pehla festival card upload karo.</p>
        </div>
    @endif

</div>

{{-- ADD MODAL --}}
<div class="fo-modal fo-page {{ $errors->any() && !old('_edit') ? 'show' : '' }}" id="addModal">
    <div class="fo-mbox">
        <div class="fo-mhead">
            <h3>🎉 Naya Festival Offer</h3>
            <button type="button" class="fo-x" onclick="closeModal('addModal')">×</button>
        </div>
        <div class="fo-mbody">
            <form action="{{ route('festival.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="fo-form-grid">
                    <div>
                        <label>Festival Name *</label>
                        <input type="text" name="festival_name" placeholder="Diwali, Eid, Rakhi..." value="{{ old('festival_name') }}" required>
                    </div>
                    <div>
                        <label>Offer Title</label>
                        <input type="text" name="title" placeholder="Flat 20% off on Making Charges" value="{{ old('title') }}">
                    </div>
                    <div class="full">
                        <label>Card Image * (jpg / png / webp, max 3MB)</label>
                        <input type="file" name="image" accept="image/*" required onchange="previewImg(this,'addPreview')">
                        <img id="addPreview" class="fo-preview" alt="preview">
                    </div>
                    <div>
                        <label>Coupon Code</label>
                        <input type="text" name="coupon_code" placeholder="DIWALI20" value="{{ old('coupon_code') }}">
                    </div>
                    <div>
                        <label>Click Link</label>
                        <input type="text" name="link" placeholder="/collection" value="{{ old('link') }}">
                    </div>
                    <div>
                        <label>Start Date</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}">
                    </div>
                    <div>
                        <label>End Date</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}">
                    </div>
                </div>
                <div class="fo-mfoot">
                    <button type="button" class="fo-btn" onclick="closeModal('addModal')">Cancel</button>
                    <button type="submit" class="fo-btn fo-btn-red">Upload Offer</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="fo-modal fo-page" id="editModal">
    <div class="fo-mbox">
        <div class="fo-mhead">
            <h3>✎ Offer Edit Karo</h3>
            <button type="button" class="fo-x" onclick="closeModal('editModal')">×</button>
        </div>
        <div class="fo-mbody">
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="fo-form-grid">
                    <div>
                        <label>Festival Name *</label>
                        <input type="text" name="festival_name" id="e_festival" required>
                    </div>
                    <div>
                        <label>Offer Title</label>
                        <input type="text" name="title" id="e_title">
                    </div>
                    <div class="full">
                        <label>Nayi Image (optional)</label>
                        <input type="file" name="image" accept="image/*" onchange="previewImg(this,'editPreview')">
                        <img id="editPreview" class="fo-preview" alt="preview">
                    </div>
                    <div>
                        <label>Coupon Code</label>
                        <input type="text" name="coupon_code" id="e_coupon">
                    </div>
                    <div>
                        <label>Click Link</label>
                        <input type="text" name="link" id="e_link">
                    </div>
                    <div>
                        <label>Start Date</label>
                        <input type="date" name="start_date" id="e_start">
                    </div>
                    <div>
                        <label>End Date</label>
                        <input type="date" name="end_date" id="e_end">
                    </div>
                </div>
                <div class="fo-mfoot">
                    <button type="button" class="fo-btn" onclick="closeModal('editModal')">Cancel</button>
                    <button type="submit" class="fo-btn fo-btn-green">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const foBaseUrl = "{{ url('/admin/festival-offers') }}";

    function openAdd(){ document.getElementById('addModal').classList.add('show'); }
    function closeModal(id){ document.getElementById(id).classList.remove('show'); }

    function openEdit(btn){
        const d = btn.dataset;
        document.getElementById('editForm').action = foBaseUrl + '/' + d.id + '/update';
        document.getElementById('e_festival').value = d.festival || '';
        document.getElementById('e_title').value    = d.title || '';
        document.getElementById('e_coupon').value   = d.coupon || '';
        document.getElementById('e_link').value     = d.link || '';
        document.getElementById('e_start').value    = d.start || '';
        document.getElementById('e_end').value      = d.end || '';
        document.getElementById('editModal').classList.add('show');
    }

    function previewImg(input, id){
        const img = document.getElementById(id);
        if (input.files && input.files[0]) {
            img.src = URL.createObjectURL(input.files[0]);
            img.style.display = 'block';
        }
    }

    function copyCode(btn, code){
        navigator.clipboard.writeText(code).then(() => {
            btn.textContent = 'Copied!';
            setTimeout(() => btn.textContent = 'Copy', 1500);
        });
    }

    // bahar click karne par modal band
    document.querySelectorAll('.fo-modal').forEach(m => {
        m.addEventListener('click', e => { if (e.target === m) m.classList.remove('show'); });
    });
</script>

@endsection