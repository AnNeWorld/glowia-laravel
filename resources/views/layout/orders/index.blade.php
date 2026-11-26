@extends('admin.app')

@section('content')

<style>
:root {
    --ink:       #0a0f1e;
    --ink-mid:   #334155;
    --ink-soft:  #64748b;
    --accent:    #4f46e5;
    --accent-lt: #eef2ff;
    --ff-head: 'Syne', sans-serif;
    --ff-body: 'DM Sans', sans-serif;
}


.page-title {
    font-family: var(--ff-head);
    font-weight: 800;
    letter-spacing: -0.5px;
}
.page-title::after {
    content: '';
    display: block;
    height: 3px;
    width: 60px;
    border-radius: 10px;
    background: linear-gradient(90deg, var(--accent), #a5b4fc);
    margin-top: 6px;
}

/* STAT CARDS */
.stat-card { border: none; border-radius: 1rem; box-shadow: 0 1px 3px rgba(10,15,30,.08); transition: transform .2s, box-shadow .2s; }
.stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(10,15,30,.1); }
.stat-card .stat-val { font-family: var(--ff-head); font-weight: 800; font-size: 1.8rem; line-height: 1; }
.stat-card .stat-lbl { font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .6px; color: var(--ink-soft); }
.stat-card.border-pending   { border-top: 3px solid #d97706 !important; }
.stat-card.border-confirmed { border-top: 3px solid #2563eb !important; }
.stat-card.border-delivered { border-top: 3px solid #059669 !important; }
.stat-card.border-cancelled { border-top: 3px solid #dc2626 !important; }
.stat-card.border-pending   .stat-val { color: #d97706; }
.stat-card.border-confirmed .stat-val { color: #2563eb; }
.stat-card.border-delivered .stat-val { color: #059669; }
.stat-card.border-cancelled .stat-val { color: #dc2626; }

/* TABLE CARD */
.orders-card { border: none; border-radius: 1.25rem; box-shadow: 0 4px 16px rgba(10,15,30,.08); overflow: hidden; }
.otable thead th {
    font-family: var(--ff-head);
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .8px;
    color: var(--ink-mid);
    background: #f8faff;
    white-space: nowrap;
    border-bottom: 1px solid #e8edf5;
}
.otable td { vertical-align: top; padding-top: .9rem; }
.otable td:first-child { padding-top: 1rem; }
.otable tbody tr:hover { background: #fafbff; }

.oid {
    font-family: 'Courier New', monospace;
    font-weight: 700;
    font-size: .75rem;
}

.avatar {
    width: 34px; height: 34px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-family: var(--ff-head);
    font-weight: 700; font-size: .9rem;
    flex-shrink: 0;
}
.cname { font-weight: 600; font-size: .85rem; }
.cinfo { font-size: .68rem; color: var(--ink-soft); line-height: 1.4; }

.product-list-wrap {
    max-height: 210px;
    overflow-y: auto;
    padding-right: 4px;
}
.product-list-wrap::-webkit-scrollbar { width: 5px; }
.product-list-wrap::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
.product-item {
    display: flex; align-items: center; gap: 8px;
    background: #f8fafc; border: 1px solid #e8edf5;
    padding: 4px 8px; border-radius: .5rem; font-size: .75rem;
}
.product-img, .product-img-placeholder {
    width: 36px; height: 36px; object-fit: cover; border-radius: .4rem; flex-shrink: 0;
}
.product-img-placeholder {
    background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
    display: flex; align-items: center; justify-content: center; font-size: 1rem;
}
.product-name { font-weight: 600; font-size: .75rem; line-height: 1.2; }
.product-meta { font-size: .65rem; color: var(--ink-soft); }

.total-pill { font-family: var(--ff-head); font-weight: 700; }

.status-select { font-size: .75rem; }

.view-btn { white-space: nowrap; }

.empty-state { padding: 3rem 1.5rem; }
.empty-state .empty-icon { font-size: 2.5rem; }
.empty-state .empty-title { font-family: var(--ff-head); font-weight: 700; }
</style>

<div class="container-fluid py-4 px-3 px-lg-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
        <div>
            <div class="page-title fs-3">Orders</div>
            <div class="text-secondary small mt-1">Manage and track all customer orders</div>
        </div>
    </div>

    {{-- STATS --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card border-pending h-100">
                <div class="card-body">
                    <div class="mb-1 fs-4 text-warning"><i class="bi bi-hourglass-split"></i></div>
                    <div class="stat-val">{{ $orders->where('order_status','pending')->count() }}</div>
                    <div class="stat-lbl">Pending</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card border-confirmed h-100">
                <div class="card-body">
                    <div class="mb-1 fs-4 text-primary"><i class="bi bi-check-circle"></i></div>
                    <div class="stat-val">{{ $orders->where('order_status','confirmed')->count() }}</div>
                    <div class="stat-lbl">Confirmed</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card border-delivered h-100">
                <div class="card-body">
                    <div class="mb-1 fs-4 text-success"><i class="bi bi-box-seam"></i></div>
                    <div class="stat-val">{{ $orders->where('order_status','delivered')->count() }}</div>
                    <div class="stat-lbl">Delivered</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card border-cancelled h-100">
                <div class="card-body">
                    <div class="mb-1 fs-4 text-danger"><i class="bi bi-x-circle"></i></div>
                    <div class="stat-val">{{ $orders->where('order_status','cancelled')->count() }}</div>
                    <div class="stat-lbl">Cancelled</div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLE CARD --}}
    <div class="card orders-card">

        {{-- FILTER BAR --}}
        <form method="GET" action="{{ route('orders.index') }}" class="card-body border-bottom d-flex flex-wrap align-items-center gap-2">
            <input type="text" name="search" class="form-control form-control-sm rounded-pill" style="max-width:280px;" placeholder="Search by ID, Name, Email, Phone…" value="{{ request('search') }}">

            <select name="status" class="form-select form-select-sm rounded-pill" style="max-width:180px;">
                <option value="">All Status</option>
                @foreach(['pending','confirmed','packed','shipped','delivered','cancelled'] as $status)
                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                @endforeach
            </select>

            <div class="d-flex gap-2 ms-auto">
                <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">Apply Filters</button>
                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-light rounded-pill px-3">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table otable align-top mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($orders as $order)
                @php
                    $initials = strtoupper(substr($order->first_name, 0, 1));
                    $avatarPalettes = [
                        ['#dbeafe','#1d4ed8'],
                        ['#ede9fe','#6d28d9'],
                        ['#d1fae5','#065f46'],
                        ['#fef3c7','#92400e'],
                        ['#fce7f3','#9d174d'],
                        ['#cffafe','#164e63'],
                    ];
                    [$avBg, $avFg] = $avatarPalettes[$order->id % count($avatarPalettes)];
                @endphp
                <tr>
                    <td><span class="fw-bold text-secondary">{{ $loop->iteration }}</span></td>
                    <td><span class="badge bg-primary-subtle text-primary oid">{{ $order->order_id }}</span></td>
                    <td>
                        <div class="d-flex gap-2 align-items-center" style="min-width:200px;">
                            <div class="avatar" style="background:{{ $avBg }};color:{{ $avFg }}">{{ $initials }}</div>
                            <div>
                                <div class="cname">{{ $order->first_name }} {{ $order->last_name }}</div>
                                <div class="cinfo"><i class="bi bi-telephone"></i> {{ $order->phone }}</div>
                                <div class="cinfo"><i class="bi bi-envelope"></i> {{ $order->email }}</div>
                                <div class="cinfo"><i class="bi bi-geo-alt"></i> {{ $order->address }}, {{ $order->city }}, {{ $order->state }}, {{ $order->country }} — {{ $order->pincode }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-success-subtle text-success total-pill mb-2">₹{{ number_format($order->total_amount ?? 0, 2) }}</span>
                        <div class="d-flex flex-column gap-1 product-list-wrap">
                            @foreach($order->items as $item)
                            <div class="product-item">
                                @if($item->product_image)
                                    <img
                                        src="{{ asset('storage/' . ltrim($item->product_image, '/')) }}"
                                        class="product-img"
                                        alt="{{ $item->product_name }}"
                                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                    >
                                    <div class="product-img-placeholder" style="display:none;"><i class="bi bi-gem"></i></div>
                                @else
                                    <div class="product-img-placeholder"><i class="bi bi-gem"></i></div>
                                @endif
                                <div>
                                    <div class="product-name">{{ $item->product_name }}</div>
                                    <div class="product-meta">₹{{ number_format($item->price, 2) }} × {{ $item->quantity }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column align-items-start gap-1">
                            <select
                                class="form-select form-select-sm status-select rounded-pill"
                                style="width:120px;"
                                data-prev="{{ $order->order_status }}"
                                onchange="openModal(this, {{ $order->id }})"
                            >
                                @foreach(['pending','confirmed','packed','shipped','delivered','cancelled'] as $s)
                                    <option value="{{ $s }}" {{ $order->order_status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                            @php
                                $badgeMap = [
                                    'pending'   => 'warning',
                                    'confirmed' => 'primary',
                                    'packed'    => 'info',
                                    'shipped'   => 'secondary',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger',
                                ];
                            @endphp
                            <span class="badge rounded-pill text-bg-{{ $badgeMap[$order->order_status] ?? 'secondary' }}">{{ ucfirst($order->order_status) }}</span>
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-dark rounded-pill view-btn">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state text-center">
                            <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                            <div class="empty-title fs-5">No orders found</div>
                            <div class="text-secondary small mt-1">Orders will appear here once customers start placing them.</div>
                        </div>
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION – Preserving query strings --}}
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2 border-top">
            <div class="text-secondary small">
                Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }} orders
            </div>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    @if($orders->onFirstPage())
                        <li class="page-item disabled"><span class="page-link">&#8592; Prev</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $orders->previousPageUrl() }}">&#8592; Prev</a></li>
                    @endif

                    @php
                        $current  = $orders->currentPage();
                        $last     = $orders->lastPage();
                        $start    = max(1, $current - 2);
                        $end      = min($last, $current + 2);
                    @endphp

                    @if($start > 1)
                        <li class="page-item"><a class="page-link" href="{{ $orders->url(1) }}">1</a></li>
                        @if($start > 2)<li class="page-item disabled"><span class="page-link">…</span></li>@endif
                    @endif

                    @for($p = $start; $p <= $end; $p++)
                        @if($p == $current)
                            <li class="page-item active"><span class="page-link">{{ $p }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $orders->url($p) }}">{{ $p }}</a></li>
                        @endif
                    @endfor

                    @if($end < $last)
                        @if($end < $last - 1)<li class="page-item disabled"><span class="page-link">…</span></li>@endif
                        <li class="page-item"><a class="page-link" href="{{ $orders->url($last) }}">{{ $last }}</a></li>
                    @endif

                    @if($orders->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $orders->nextPageUrl() }}">Next &#8594;</a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link">Next &#8594;</span></li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>

</div>

{{-- STATUS UPDATE MODAL --}}
<div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:1.25rem; overflow:hidden; border:none;">
            <form method="POST" id="statusForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" style="font-family:var(--ff-head);">Update Order Status</h5>
                    <button type="button" class="btn-close" onclick="closeModal()" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="order_status" id="hiddenStatus">
                    <label class="form-label fw-semibold small">Remark / Note</label>
                    <textarea name="remark" class="form-control" rows="3" placeholder="Add a remark for this status update…" required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const modalEl   = document.getElementById('statusModal');
const bsModal   = new bootstrap.Modal(modalEl);
let activeSel   = null;

function openModal(sel, orderId) {
    activeSel = sel;
    document.getElementById('hiddenStatus').value = sel.value;
    document.getElementById('statusForm').action   = '/admin/orders/status/' + orderId;
    document.querySelector('#statusForm textarea[name="remark"]').value = '';
    bsModal.show();
}

function closeModal() {
    bsModal.hide();
    if (activeSel) activeSel.value = activeSel.dataset.prev;
}

modalEl.addEventListener('hidden.bs.modal', () => {
    if (activeSel) activeSel.value = activeSel.dataset.prev;
});
</script>
@endsection