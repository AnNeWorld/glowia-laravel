@extends('admin.app')

@section('content')

@php
    $img = function ($p) {
        return (is_array($p->images) && count($p->images))
            ? asset('storage/' . ltrim($p->images[0], '/'))
            : asset('images/no-image.png');
    };
    $threshold = function ($p) use ($defaultLow) {
        return ($p->min_stock && $p->min_stock > 0) ? (int) $p->min_stock : $defaultLow;
    };
@endphp

<style>
.inv-card{ background:#fff; border:1px solid #eceff3; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,.04); }
.inv-stat{ padding:16px 18px; }
.inv-stat small{ color:#6b7280; font-size:12.5px; display:block; margin-bottom:4px; }
.inv-stat h4{ margin:0; font-weight:700; }
.inv-stat.out{ border-left:4px solid #dc3545; }
.inv-stat.low{ border-left:4px solid #f59e0b; }
.inv-stat.ok{ border-left:4px solid #198754; }
.inv-stat.info{ border-left:4px solid #0d6efd; }
.inv-thumb{ width:42px; height:42px; border-radius:8px; object-fit:cover; background:#f3f4f6; }
.alert-list .row-item{ display:flex; align-items:center; gap:10px; padding:9px 0; border-bottom:1px dashed #eee; }
.alert-list .row-item:last-child{ border-bottom:none; }
.alert-list .nm{ flex:1; min-width:0; font-size:13.5px; font-weight:500; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.alert-list .ct{ font-size:11.5px; color:#8a8f98; }
.stock-input{ max-width:80px; }
.cat-bar{ height:8px; border-radius:6px; background:#e9ecef; overflow:hidden; display:flex; }
.cat-bar span{ display:block; height:100%; }
.table td, .table th{ vertical-align:middle; }
tr.row-out{ background:#fff5f5; }
tr.row-low{ background:#fffbf0; }
</style>

<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="mb-0">Inventory</h4>
            <small class="text-muted">Kaun sa product kitna bacha hai, kis category ka stock kam hai aur kiska khatam ho gaya.</small>
        </div>
        <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i> Refresh</a>
    </div>

    {{-- ═════════ STATS ═════════ --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="inv-card inv-stat info"><small>Total Products</small><h4>{{ number_format($stats->total) }}</h4></div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="inv-card inv-stat info"><small>Total Pieces</small><h4>{{ number_format($stats->units) }}</h4></div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="inv-card inv-stat ok"><small>In Stock</small><h4 class="text-success">{{ number_format($stats->in_stock) }}</h4></div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('inventory.index', ['stock' => 'low']) }}" class="text-decoration-none">
                <div class="inv-card inv-stat low"><small>Low Stock</small><h4 class="text-warning">{{ number_format($stats->low_count) }}</h4></div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('inventory.index', ['stock' => 'out']) }}" class="text-decoration-none">
                <div class="inv-card inv-stat out"><small>Out of Stock</small><h4 class="text-danger">{{ number_format($stats->out_count) }}</h4></div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="inv-card inv-stat info">
                <small>Stock Value (cost)</small>
                <h4>₹{{ number_format($stats->cost_value) }}</h4>
                <small class="mb-0">Sell value: ₹{{ number_format($stats->sell_value) }}</small>
            </div>
        </div>
    </div>

    {{-- ═════════ ALERTS: OUT + LOW ═════════ --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="inv-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0 text-danger"><i class="bi bi-x-octagon-fill"></i> Khatam ho gaya ({{ $stats->out_count }})</h6>
                    @if($stats->out_count > 0)
                        <a href="{{ route('inventory.index', ['stock' => 'out']) }}" class="small">Sab dekho</a>
                    @endif
                </div>
                <div class="alert-list">
                    @forelse($outList as $p)
                        <div class="row-item">
                            <img src="{{ $img($p) }}" class="inv-thumb" alt="">
                            <div class="nm">{{ $p->name }}<div class="ct">{{ $p->category->name ?? 'Uncategorised' }}</div></div>
                            <span class="badge bg-danger">0 left</span>
                        </div>
                    @empty
                        <div class="text-muted small py-3 text-center">Koi product out of stock nahi hai 🎉</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="inv-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0 text-warning"><i class="bi bi-exclamation-triangle-fill"></i> Stock kam hai ({{ $stats->low_count }})</h6>
                    @if($stats->low_count > 0)
                        <a href="{{ route('inventory.index', ['stock' => 'low']) }}" class="small">Sab dekho</a>
                    @endif
                </div>
                <div class="alert-list">
                    @forelse($lowList as $p)
                        <div class="row-item">
                            <img src="{{ $img($p) }}" class="inv-thumb" alt="">
                            <div class="nm">{{ $p->name }}<div class="ct">{{ $p->category->name ?? 'Uncategorised' }} · alert at {{ $threshold($p) }}</div></div>
                            <span class="badge bg-warning text-dark">{{ (int) $p->stock_qty }} left</span>
                        </div>
                    @empty
                        <div class="text-muted small py-3 text-center">Kisi product ka stock kam nahi hai</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ═════════ CATEGORY-WISE ═════════ --}}
    <div class="inv-card mb-4">
        <div class="p-3 pb-0">
            <h6 class="mb-1">Category-wise Stock</h6>
            <small class="text-muted">Jis category me sabse zyada problem hai wo upar dikhti hai.</small>
        </div>
        <div class="table-responsive p-3 pt-2">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Category</th>
                        <th class="text-center">Products</th>
                        <th class="text-center">Total Pieces</th>
                        <th class="text-center">Low Stock</th>
                        <th class="text-center">Out of Stock</th>
                        <th style="min-width:160px">Health</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($categorySummary as $c)
                    @php
                        $okCount = max($c->products - $c->low_count - $c->out_count, 0);
                        $pOk  = $c->products ? ($okCount / $c->products) * 100 : 0;
                        $pLow = $c->products ? ($c->low_count / $c->products) * 100 : 0;
                        $pOut = $c->products ? ($c->out_count / $c->products) * 100 : 0;
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $c->name }}</td>
                        <td class="text-center">{{ $c->products }}</td>
                        <td class="text-center">{{ number_format($c->units) }}</td>
                        <td class="text-center">
                            @if($c->low_count > 0)
                                <a href="{{ route('inventory.index', ['category_id' => $c->category_id, 'stock' => 'low']) }}" class="badge bg-warning text-dark text-decoration-none">{{ $c->low_count }}</a>
                            @else <span class="text-muted">0</span> @endif
                        </td>
                        <td class="text-center">
                            @if($c->out_count > 0)
                                <a href="{{ route('inventory.index', ['category_id' => $c->category_id, 'stock' => 'out']) }}" class="badge bg-danger text-decoration-none">{{ $c->out_count }}</a>
                            @else <span class="text-muted">0</span> @endif
                        </td>
                        <td>
                            <div class="cat-bar" title="OK: {{ $okCount }} · Low: {{ $c->low_count }} · Out: {{ $c->out_count }}">
                                <span style="width:{{ $pOk }}%;background:#198754"></span>
                                <span style="width:{{ $pLow }}%;background:#f59e0b"></span>
                                <span style="width:{{ $pOut }}%;background:#dc3545"></span>
                            </div>
                        </td>
                        <td class="text-end">
                            @if($c->category_id)
                                <a href="{{ route('inventory.index', ['category_id' => $c->category_id]) }}" class="btn btn-sm btn-outline-dark">Products</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ═════════ PRODUCT LIST ═════════ --}}
    <div class="inv-card">
        <form method="GET" class="row g-2 p-3 pb-0">
            <div class="col-md-4">
                <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Name / SKU / Barcode">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="stock" class="form-select">
                    <option value="">All Stock</option>
                    <option value="in"  {{ request('stock') == 'in'  ? 'selected' : '' }}>In Stock</option>
                    <option value="low" {{ request('stock') == 'low' ? 'selected' : '' }}>Low Stock</option>
                    <option value="out" {{ request('stock') == 'out' ? 'selected' : '' }}>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-dark w-100">Filter</button>
                <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary" title="Clear"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>

        <div class="table-responsive p-3">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>SKU</th>
                        <th>Purity</th>
                        <th class="text-center">Alert At</th>
                        <th style="width:170px">Stock (pieces)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($products as $p)
                    @php
                        $qtyNow = (int) $p->stock_qty;
                        $th     = $threshold($p);
                        $state  = $qtyNow <= 0 ? 'out' : ($qtyNow <= $th ? 'low' : 'ok');
                    @endphp
                    <tr class="{{ $state === 'out' ? 'row-out' : ($state === 'low' ? 'row-low' : '') }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $img($p) }}" class="inv-thumb" alt="">
                                <div>
                                    <div class="fw-semibold">{{ $p->name }}</div>
                                    @if($p->barcode)<small class="text-muted">{{ $p->barcode }}</small>@endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $p->category->name ?? '-' }}</td>
                        <td>{{ $p->sku ?? '-' }}</td>
                        <td>{{ $p->purity ?? '-' }}</td>
                        <td class="text-center">{{ $th }}</td>
                        <td>
                            <div class="input-group input-group-sm">
                                <input type="number" min="0" class="form-control stock-input" value="{{ $qtyNow }}" data-id="{{ $p->id }}">
                                <button type="button" class="btn btn-outline-dark save-stock" data-id="{{ $p->id }}">Save</button>
                            </div>
                        </td>
                        <td>
                            @if($state === 'out')
                                <span class="badge bg-danger">Out of Stock</span>
                            @elseif($state === 'low')
                                <span class="badge bg-warning text-dark">Low Stock</span>
                            @else
                                <span class="badge bg-success">In Stock</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Koi product nahi mila.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-3 pb-3">{{ $products->links() }}</div>
    </div>

</div>

<script>
document.querySelectorAll('.save-stock').forEach(function (btn) {
    btn.addEventListener('click', async function () {
        var id  = btn.dataset.id;
        var val = document.querySelector('.stock-input[data-id="' + id + '"]').value;

        if (val === '' || Number(val) < 0) { alert('Sahi stock number daalo'); return; }

        btn.disabled = true;
        btn.textContent = '...';

        try {
            var res = await fetch("{{ url('/products') }}/" + id + "/inline-update", {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ field: 'stock_qty', value: val })
            });

            if (res.ok) {
                location.reload();
            } else {
                alert('Update fail ho gaya');
                btn.disabled = false;
                btn.textContent = 'Save';
            }
        } catch (e) {
            alert('Network error');
            btn.disabled = false;
            btn.textContent = 'Save';
        }
    });
});
</script>

@endsection