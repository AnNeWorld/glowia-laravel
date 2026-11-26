@extends('admin.app')
@section('content')

<style>
    .rp-wrap{max-width:1300px;margin:1.5rem auto;padding:0 1rem}
    .rp-head{margin-bottom:1rem}
    .rp-head h1{font-size:1.4rem;font-weight:800;color:#212529;margin:0}
    .rp-head p{font-size:.82rem;color:#6c757d;margin:0}
    .rp-grid{display:grid;grid-template-columns:250px 1fr;gap:1.1rem;align-items:start}

    .rp-side{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:.8rem;box-shadow:0 1px 4px rgba(0,0,0,.05);position:sticky;top:1rem}
    .rp-grp{font-size:.68rem;font-weight:800;letter-spacing:.8px;color:#198754;text-transform:uppercase;padding:.7rem .6rem .3rem}
    .rp-link{display:flex;align-items:center;gap:.65rem;padding:.55rem .7rem;border-radius:10px;color:#495057;font-size:.84rem;font-weight:600;text-decoration:none}
    .rp-link i{width:16px;text-align:center;color:#198754}
    .rp-link:hover{background:#f1f3f5}
    .rp-link.on{background:linear-gradient(135deg,#198754,#20c997);color:#fff}
    .rp-link.on i{color:#fff}

    .rp-bar{background:linear-gradient(135deg,#198754,#20c997);color:#fff;border-radius:16px 16px 0 0;padding:1rem 1.3rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.7rem}
    .rp-bar h2{font-size:1.05rem;font-weight:800;margin:0;color:#fff}
    .rp-bar small{opacity:.9}
    .rp-act{display:flex;gap:.5rem}
    .rp-act a,.rp-act button{padding:.45rem 1rem;border-radius:50px;border:0;background:rgba(255,255,255,.22);color:#fff;font-size:.78rem;font-weight:700;cursor:pointer;text-decoration:none;font-family:inherit}
    .rp-act a:hover,.rp-act button:hover{background:rgba(255,255,255,.35)}

    .rp-card{background:#fff;border:1px solid #e5e7eb;border-top:0;border-radius:0 0 16px 16px;box-shadow:0 1px 4px rgba(0,0,0,.05)}
    .rp-filters{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:.8rem;align-items:end;padding:1rem 1.3rem;border-bottom:1px solid #e5e7eb;background:#f8f9fa}
    .rp-f label{display:block;font-size:.68rem;font-weight:700;color:#6c757d;margin-bottom:.3rem}
    .rp-f select,.rp-f input{width:100%;padding:.5rem .65rem;border:1px solid #e5e7eb;border-radius:10px;background:#fff;font-size:.82rem;font-family:inherit;outline:none}
    .rp-f select:focus,.rp-f input:focus{border-color:#198754}
    .rp-go{padding:.55rem 1rem;border:0;border-radius:50px;background:#212529;color:#fff;font-weight:700;font-size:.8rem;cursor:pointer}

    .rp-sum{display:flex;flex-wrap:wrap;gap:.7rem;padding:1rem 1.3rem 0}
    .rp-pill{padding:.5rem .9rem;border-radius:12px;color:#fff;font-size:.78rem;font-weight:600}
    .rp-pill b{display:block;font-size:1.05rem}
    .p1{background:linear-gradient(135deg,#6a5ae0,#8e82f0)}.p2{background:linear-gradient(135deg,#1e88e5,#64b5f6)}.p3{background:linear-gradient(135deg,#0fb381,#4fe3c1)}

    .rp-tw{overflow-x:auto;padding:1rem 1.3rem 1.3rem}
    table.rp-t{width:100%;border-collapse:collapse;font-size:.82rem}
    .rp-t th{text-align:left;font-size:.7rem;color:#6c757d;font-weight:700;padding:.6rem .5rem;border-bottom:2px solid #e5e7eb;white-space:nowrap;background:#fff;position:sticky;top:0}
    .rp-t td{padding:.6rem .5rem;border-bottom:1px solid #f1f3f5;color:#212529}
    .rp-t .r{text-align:right}
    .rp-t tbody tr:hover{background:#f8fffb}
    .rp-t tfoot td{font-weight:800;background:#f1f8f4;border-top:2px solid #198754}
    .rp-empty{text-align:center;color:#9ca3af;padding:2.5rem 0;font-size:.85rem}
    .rp-note{padding:0 1.3rem 1rem;font-size:.76rem;color:#6c757d}

    @media(max-width:900px){.rp-grid{grid-template-columns:1fr}.rp-side{position:static}}
    @media print{.rp-side,.rp-filters,.rp-act{display:none!important}.rp-grid{display:block}}
</style>

@php
    $presets=['today'=>'Today','yesterday'=>'Yesterday','7d'=>'Last 7 days','30d'=>'Last 30 days','this_month'=>'This month','last_month'=>'Last month','this_year'=>'This year','all'=>'All time','custom'=>'Custom'];
    $groups = collect($defs)->groupBy(fn($d) => $d[1]);
    $cols = $data['cols']; $rows = $data['rows'];
    $fmt = function($v,$t){
        if($t==='m'||$t==='a') return '₹'.number_format((float)$v,2);
        if($t==='n') return number_format((float)$v);
        if($t==='p') return $v.'%';
        if($t==='d') return $v ? \Carbon\Carbon::parse($v)->format('d M Y') : '';
        return $v;
    };
    $tot = [];
    foreach($cols as $i=>$c){ if(in_array($c[1],['m','n'])) $tot[$i] = array_sum(array_map(fn($r)=>(float)$r[$i], $rows)); }
@endphp

<div class="rp-wrap">
    <div class="rp-head">
        <h1>Reports</h1>
        <p>Store ki saari reports ek jagah — filter lagao, CSV export ya print karo</p>
    </div>

    <div class="rp-grid">
        <aside class="rp-side">
            @foreach($groups as $g => $items)
                <div class="rp-grp">{{ $g }}</div>
                @foreach($items as $k => $d)
                    <a class="rp-link {{ $type===$k?'on':'' }}" href="{{ url('/admin/reports/'.$k) }}?{{ http_build_query(request()->except('export')) }}">
                        <i class="fas {{ $d[2] }}"></i>{{ $d[0] }}
                    </a>
                @endforeach
            @endforeach
        </aside>

        <section>
            <div class="rp-bar">
                <div><h2>{{ $defs[$type][0] }}</h2><small>{{ $from->format('d M Y') }} – {{ $to->format('d M Y') }}</small></div>
                <div class="rp-act">
                    <a href="{{ request()->fullUrlWithQuery(['export'=>'csv']) }}"><i class="fas fa-file-csv"></i> Export CSV</a>
                    <button onclick="window.print()"><i class="fas fa-print"></i> Print</button>
                </div>
            </div>

            <div class="rp-card">
                <form method="GET" class="rp-filters" id="rpForm">
                    <div class="rp-f"><label>Period</label>
                        <select name="range" id="rpRange">
                            @foreach($presets as $k=>$v)<option value="{{ $k }}" @selected($preset===$k)>{{ $v }}</option>@endforeach
                        </select></div>
                    <div class="rp-f cu" style="{{ $preset==='custom'?'':'display:none' }}"><label>From</label><input type="date" name="from_date" value="{{ request('from_date') }}"></div>
                    <div class="rp-f cu" style="{{ $preset==='custom'?'':'display:none' }}"><label>To</label><input type="date" name="to_date" value="{{ request('to_date') }}"></div>
                    <div class="rp-f"><label>Order status</label>
                        <select name="status"><option value="">All (excl. cancelled)</option>
                            @foreach(['pending','confirmed','processing','shipped','delivered','cancelled'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach
                        </select></div>
                    <div class="rp-f"><label>Payment status</label>
                        <select name="payment_status"><option value="">All</option>
                            @foreach(['paid','pending','failed','refunded'] as $s)<option value="{{ $s }}" @selected(request('payment_status')===$s)>{{ ucfirst($s) }}</option>@endforeach
                        </select></div>
                    <div class="rp-f"><label>Payment method</label>
                        <select name="payment_method"><option value="">All</option>
                            @foreach(['cod'=>'COD','online'=>'Online','razorpay'=>'Razorpay','upi'=>'UPI'] as $k=>$v)<option value="{{ $k }}" @selected(request('payment_method')===$k)>{{ $v }}</option>@endforeach
                        </select></div>
                    @if($type==='low_stock')
                        <div class="rp-f"><label>Stock up to</label><input type="number" name="threshold" value="{{ request('threshold',5) }}"></div>
                    @endif
                    <button class="rp-go" type="submit">Apply</button>
                </form>

                @if(count($rows))
                <div class="rp-sum">
                    <div class="rp-pill p1">Rows<b>{{ number_format(count($rows)) }}</b></div>
                    @foreach($tot as $i=>$v)
                        @if($loop->index < 2)
                        <div class="rp-pill {{ $loop->index?'p3':'p2' }}">Total {{ strtolower($cols[$i][0]) }}<b>{{ $fmt($v,$cols[$i][1]) }}</b></div>
                        @endif
                    @endforeach
                </div>
                @endif

                <div class="rp-tw">
                    @if(count($rows))
                    <table class="rp-t">
                        <thead><tr>@foreach($cols as $c)<th class="{{ in_array($c[1],['m','a','n','p'])?'r':'' }}">{{ $c[0] }}</th>@endforeach</tr></thead>
                        <tbody>
                            @foreach($rows as $row)
                                <tr>@foreach($row as $i=>$v)<td class="{{ in_array($cols[$i][1],['m','a','n','p'])?'r':'' }}">{{ $fmt($v,$cols[$i][1]) }}</td>@endforeach</tr>
                            @endforeach
                        </tbody>
                        @if(count($tot))
                        <tfoot><tr>
                            @foreach($cols as $i=>$c)
                                <td class="{{ in_array($c[1],['m','a','n','p'])?'r':'' }}">@if($i===0)Total @elseif(isset($tot[$i])){{ $fmt($tot[$i],$c[1]) }}@endif</td>
                            @endforeach
                        </tr></tfoot>
                        @endif
                    </table>
                    @else
                        <div class="rp-empty">Is filter mein koi data nahi mila.</div>
                    @endif
                </div>
                @if($data['note'])<div class="rp-note">{{ $data['note'] }}</div>@endif
            </div>
        </section>
    </div>
</div>

<script>
document.getElementById('rpRange').addEventListener('change', function () {
    var c = this.value === 'custom';
    document.querySelectorAll('.cu').forEach(function (e) { e.style.display = c ? '' : 'none'; });
    if (!c) document.getElementById('rpForm').submit();
});
</script>

@endsection