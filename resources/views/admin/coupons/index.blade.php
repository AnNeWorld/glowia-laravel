@extends('admin.app')
@section('content')

@php
  use Carbon\Carbon;

  $curStatus = request('status', '');
  $curType   = request('type', '');
  $curSort   = request('sort', '');
  $curSearch = request('search', '');
  $perPage   = (int) request('per_page', 10);
  $hasFilter = $curStatus !== '' || $curType !== '' || $curSort !== '' || $curSearch !== '';

  // Keep other filters when a stat card is clicked
  $statUrl = fn ($status) => route('admin.coupons.index', array_filter([
      'status'   => $status,
      'type'     => $curType,
      'search'   => $curSearch,
      'sort'     => $curSort,
      'per_page' => $perPage !== 10 ? $perPage : null,
  ]));
@endphp

<style>
  /* ── Stat cards ── */
  .cp-stat {
    display: flex; align-items: center; gap: .85rem;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: .95rem 1.05rem;
    height: 100%;
    text-decoration: none;
    color: inherit;
    transition: border-color .15s, box-shadow .15s;
  }
  a.cp-stat:hover { border-color: var(--c); box-shadow: 0 6px 16px rgba(0,0,0,.07); color: inherit; }
  .cp-stat.is-on  { border-color: var(--c); box-shadow: 0 0 0 3px color-mix(in srgb, var(--c) 18%, transparent); }
  .cp-stat-ic {
    width: 46px; height: 46px; flex-shrink: 0;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
    color: #fff;
    background: var(--c);
  }
  .cp-stat-num   { font-size: 1.5rem; font-weight: 700; line-height: 1.1; color: #111827; }
  .cp-stat-label { font-size: .78rem; color: #6b7280; margin-top: 2px; }

  /* ── Filter bar ── */
  .cp-filters {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: .8rem;
  }
  .cp-filters .form-control,
  .cp-filters .form-select { font-size: .875rem; }

  /* ── Table ── */
  .cp-table thead th {
    font-size: .75rem; font-weight: 600; color: #6b7280;
    background: #f9fafb; border-bottom: 1px solid #e5e7eb;
    white-space: nowrap;
  }
  .cp-code {
    display: inline-flex; align-items: center; gap: .45rem;
    border: 1.5px dashed #198754;
    background: #f0faf4;
    color: #146c43;
    border-radius: 8px;
    padding: .25rem .35rem .25rem .65rem;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-weight: 700; font-size: .85rem; letter-spacing: .03em;
  }
  .cp-copy {
    border: 0; background: transparent; color: #198754;
    width: 24px; height: 24px; border-radius: 6px; padding: 0;
    display: inline-flex; align-items: center; justify-content: center;
  }
  .cp-copy:hover { background: #d1e7dd; }
  .cp-off { font-weight: 700; font-size: 1rem; color: #111827; }
  .cp-sub { font-size: .75rem; color: #6b7280; }
  .cp-bar { height: 6px; border-radius: 99px; background: #e5e7eb; overflow: hidden; min-width: 90px; }
  .cp-bar > span { display: block; height: 100%; background: #198754; border-radius: 99px; }
  .cp-bar.warn > span { background: #f59e0b; }
  .cp-bar.full > span { background: #dc2626; }
  .cp-act {
    width: 32px; height: 32px; padding: 0;
    display: inline-flex; align-items: center; justify-content: center;
    border-radius: 8px;
  }

  /* ── Modal ── */
  #couponModal .modal-content { border: 0; border-radius: 16px; overflow: hidden; }
  #couponModal .modal-header  { background: #198754; color: #fff; border: 0; }
  #couponModal .btn-close     { filter: invert(1) grayscale(1) brightness(2); }
  #couponModal .form-label    { font-weight: 500; }
  .cp-seg { display: flex; gap: .5rem; }
  .cp-seg input { display: none; }
  .cp-seg label {
    flex: 1; text-align: center; cursor: pointer;
    border: 1.5px solid #d1d5db; border-radius: 10px;
    padding: .45rem .5rem; font-size: .85rem; font-weight: 500;
    transition: all .12s;
  }
  .cp-seg input:checked + label { border-color: #198754; background: #f0faf4; color: #146c43; }
</style>

<div class="container-fluid py-3">

  {{-- ─── Top bar ─── --}}
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
      <div class="bg-success text-white rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;font-size:1.4rem;">
        <i class="ti ti-ticket"></i>
      </div>
      <div>
        <div class="fw-bold fs-5">Coupons</div>
        <div class="text-secondary small">Promo codes banao aur manage karo</div>
      </div>
    </div>
    <button type="button" class="btn btn-success" onclick="openCouponModal()">
      <i class="ti ti-plus"></i> Add Coupon
    </button>
  </div>

  {{-- ─── Alerts ─── --}}
  @if(session('success'))
    <div class="alert alert-success py-2 small d-flex align-items-center gap-2">
      <i class="ti ti-check"></i> {{ session('success') }}
    </div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger py-2 small">
      <div class="fw-semibold mb-1"><i class="ti ti-alert-circle"></i> Coupon save nahi hua:</div>
      <ul class="mb-0 ps-3">
        @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
      </ul>
    </div>
  @endif

  {{-- ─── Stat cards (click = filter) ─── --}}
  <div class="row g-3 mb-3">
    <div class="col-6 col-lg">
      <a href="{{ $statUrl(null) }}" class="cp-stat {{ $curStatus === '' ? 'is-on' : '' }}" style="--c:#198754;">
        <div class="cp-stat-ic"><i class="ti ti-ticket"></i></div>
        <div>
          <div class="cp-stat-num">{{ $stats['total'] }}</div>
          <div class="cp-stat-label">Total coupons</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-lg">
      <a href="{{ $statUrl('active') }}" class="cp-stat {{ $curStatus === 'active' ? 'is-on' : '' }}" style="--c:#2563eb;">
        <div class="cp-stat-ic"><i class="ti ti-circle-check"></i></div>
        <div>
          <div class="cp-stat-num">{{ $stats['active'] }}</div>
          <div class="cp-stat-label">Active</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-lg">
      <a href="{{ $statUrl('inactive') }}" class="cp-stat {{ $curStatus === 'inactive' ? 'is-on' : '' }}" style="--c:#dc2626;">
        <div class="cp-stat-ic"><i class="ti ti-circle-x"></i></div>
        <div>
          <div class="cp-stat-num">{{ $stats['inactive'] }}</div>
          <div class="cp-stat-label">Inactive</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-lg">
      <a href="{{ $statUrl('expired') }}" class="cp-stat {{ $curStatus === 'expired' ? 'is-on' : '' }}" style="--c:#6b7280;">
        <div class="cp-stat-ic"><i class="ti ti-calendar-off"></i></div>
        <div>
          <div class="cp-stat-num">{{ $stats['expired'] }}</div>
          <div class="cp-stat-label">Expired</div>
        </div>
      </a>
    </div>
    <div class="col-12 col-lg">
      <div class="cp-stat" style="--c:#d97706;">
        <div class="cp-stat-ic"><i class="ti ti-shopping-bag-check"></i></div>
        <div>
          <div class="cp-stat-num">{{ number_format($stats['used']) }}</div>
          <div class="cp-stat-label">Times used</div>
        </div>
      </div>
    </div>
  </div>

  {{-- ─── Filters ─── --}}
  <form method="GET" action="{{ route('admin.coupons.index') }}" id="filterForm" class="cp-filters mb-3">
    <div class="row g-2 align-items-center">
      <div class="col-12 col-md-4 col-xl-4">
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="ti ti-search"></i></span>
          <input type="text" name="search" id="searchInput" class="form-control"
                 value="{{ $curSearch }}" placeholder="Coupon code search karo…" autocomplete="off">
        </div>
      </div>
      <div class="col-6 col-md-2">
        <select name="status" class="form-select js-auto">
          <option value="">All status</option>
          <option value="active"   {{ $curStatus === 'active'   ? 'selected' : '' }}>Active</option>
          <option value="inactive" {{ $curStatus === 'inactive' ? 'selected' : '' }}>Inactive</option>
          <option value="expired"  {{ $curStatus === 'expired'  ? 'selected' : '' }}>Expired</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <select name="type" class="form-select js-auto">
          <option value="">All types</option>
          <option value="percent" {{ $curType === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
          <option value="flat"    {{ $curType === 'flat'    ? 'selected' : '' }}>Flat (₹)</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <select name="sort" class="form-select js-auto">
          <option value="">Newest first</option>
          <option value="oldest"      {{ $curSort === 'oldest'      ? 'selected' : '' }}>Oldest first</option>
          <option value="most_used"   {{ $curSort === 'most_used'   ? 'selected' : '' }}>Most used</option>
          <option value="ending_soon" {{ $curSort === 'ending_soon' ? 'selected' : '' }}>Ending soon</option>
        </select>
      </div>
      <div class="col-6 col-md-2 col-xl d-flex gap-2">
        <select name="per_page" class="form-select js-auto" title="Rows per page">
          @foreach([10, 25, 50, 100] as $n)
            <option value="{{ $n }}" {{ $perPage === $n ? 'selected' : '' }}>{{ $n }} / page</option>
          @endforeach
        </select>
        @if($hasFilter)
          <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary" title="Clear filters">
            <i class="ti ti-filter-off"></i>
          </a>
        @endif
      </div>
    </div>
  </form>

  {{-- ─── Table ─── --}}
  <div class="card border shadow-none" style="border-radius:14px; overflow:hidden;">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 cp-table">
        <thead>
          <tr>
            <th>Code</th>
            <th>Discount</th>
            <th>Conditions</th>
            <th>Usage</th>
            <th>Expires</th>
            <th>Status</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($coupons as $coupon)
            @php
              $expires   = $coupon->expires_at ? Carbon::parse($coupon->expires_at)->endOfDay() : null;
              $isExpired = $expires && $expires->isPast();
              $limit     = (int) $coupon->usage_limit;
              $used      = (int) $coupon->used_count;
              $pct       = $limit > 0 ? min(100, round($used / $limit * 100)) : 0;
              $barClass  = $limit > 0 ? ($pct >= 100 ? 'full' : ($pct >= 80 ? 'warn' : '')) : '';
              $payload   = [
                  'id'                  => $coupon->id,
                  'code'                => $coupon->code,
                  'type'                => $coupon->type,
                  'value'               => $coupon->value,
                  'min_cart_amount'     => $coupon->min_cart_amount,
                  'max_discount_amount' => $coupon->max_discount_amount,
                  'usage_limit'         => $coupon->usage_limit,
                  'expires_at'          => $coupon->expires_at ? Carbon::parse($coupon->expires_at)->format('Y-m-d') : null,
                  'status'              => (bool) $coupon->status,
              ];
            @endphp
            <tr>
              <td>
                <span class="cp-code">
                  {{ $coupon->code }}
                  <button type="button" class="cp-copy js-copy" data-code="{{ $coupon->code }}" title="Copy code">
                    <i class="ti ti-copy"></i>
                  </button>
                </span>
              </td>
              <td>
                <div class="cp-off">
                  {{ $coupon->type === 'percent' ? rtrim(rtrim(number_format($coupon->value, 2), '0'), '.').'%' : '₹'.number_format($coupon->value) }} off
                </div>
                <div class="cp-sub">{{ $coupon->type === 'percent' ? 'Percentage' : 'Flat amount' }}</div>
              </td>
              <td>
                <div class="cp-sub">Min cart: <span class="text-dark fw-medium">{{ $coupon->min_cart_amount ? '₹'.number_format($coupon->min_cart_amount) : 'None' }}</span></div>
                <div class="cp-sub">Max discount: <span class="text-dark fw-medium">{{ $coupon->max_discount_amount ? '₹'.number_format($coupon->max_discount_amount) : 'None' }}</span></div>
              </td>
              <td style="min-width:130px;">
                <div class="small fw-medium">
                  {{ $used }}{{ $limit ? ' / '.$limit : '' }}
                  <span class="cp-sub fw-normal">{{ $limit ? 'used' : 'times used · no limit' }}</span>
                </div>
                @if($limit)
                  <div class="cp-bar {{ $barClass }} mt-1"><span style="width:{{ $pct }}%"></span></div>
                @endif
              </td>
              <td>
                @if($expires)
                  <div class="small fw-medium">{{ $expires->format('d M Y') }}</div>
                  <div class="cp-sub {{ $isExpired ? 'text-danger' : '' }}">
                    {{ $isExpired ? 'Expired '.$expires->diffForHumans() : 'Ends '.$expires->diffForHumans() }}
                  </div>
                @else
                  <span class="cp-sub">No expiry</span>
                @endif
              </td>
              <td>
                @if($isExpired)
                  <span class="badge bg-secondary-subtle text-secondary-emphasis">Expired</span>
                @elseif($coupon->status)
                  <span class="badge bg-success-subtle text-success-emphasis">Active</span>
                @else
                  <span class="badge bg-danger-subtle text-danger-emphasis">Inactive</span>
                @endif
              </td>
              <td>
                <div class="d-flex gap-1 justify-content-center">
                  <button type="button" class="btn btn-outline-warning cp-act js-edit" title="Edit"
                          data-coupon="{{ json_encode($payload) }}">
                    <i class="ti ti-edit"></i>
                  </button>
                  <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST"
                        class="d-inline m-0" onsubmit="return confirm('Delete coupon {{ $coupon->code }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger cp-act" title="Delete"><i class="ti ti-trash"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7">
                <div class="text-center text-secondary py-5">
                  <i class="ti ti-ticket-off fs-1 d-block mb-2 opacity-50"></i>
                  @if($hasFilter)
                    <p class="mb-2">Is filter se koi coupon nahi mila</p>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm btn-outline-success">Filters clear karo</a>
                  @else
                    <p class="mb-2">Abhi tak koi coupon nahi bana</p>
                    <button type="button" class="btn btn-sm btn-success" onclick="openCouponModal()">
                      <i class="ti ti-plus"></i> Pehla coupon banao
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($coupons->total() > 0)
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 border-top bg-light">
        <span class="small text-secondary">
          Showing {{ $coupons->firstItem() }}–{{ $coupons->lastItem() }} of {{ $coupons->total() }} coupons
        </span>
        <div>{{ $coupons->links() }}</div>
      </div>
    @endif
  </div>
</div>

{{-- ── Modal: Add / Edit Coupon ── --}}
<div class="modal fade" id="couponModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header py-3">
        <h6 class="modal-title mb-0" id="couponModalTitle"><i class="ti ti-ticket"></i> Add Coupon</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form id="couponForm" method="POST" action="{{ route('admin.coupons.store') }}">
        @csrf
        <div id="methodField"></div>
        <input type="hidden" name="_edit_id" id="f_edit_id" value="{{ old('_edit_id') }}">

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label small mb-1">Coupon code</label>
            <div class="input-group">
              <input type="text" name="code" id="f_code" class="form-control text-uppercase fw-semibold"
                     placeholder="e.g. FLAT20" maxlength="50" required value="{{ old('code') }}"/>
              <button type="button" class="btn btn-outline-success" id="genCode" title="Random code banao">
                <i class="ti ti-wand"></i> Generate
              </button>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small mb-1">Discount type</label>
            <div class="cp-seg">
              <input type="radio" name="type" id="t_percent" value="percent" checked>
              <label for="t_percent">Percentage (%)</label>
              <input type="radio" name="type" id="t_flat" value="flat">
              <label for="t_flat">Flat amount (₹)</label>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-6">
              <label class="form-label small mb-1" id="valueLabel">Value (%)</label>
              <input type="number" name="value" id="f_value" class="form-control" min="0" step="0.01" required value="{{ old('value') }}"/>
            </div>
            <div class="col-6">
              <label class="form-label small mb-1">Max discount (₹)</label>
              <input type="number" name="max_discount_amount" id="f_max" class="form-control" min="0" step="0.01" placeholder="No cap" value="{{ old('max_discount_amount') }}"/>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-6">
              <label class="form-label small mb-1">Min cart amount (₹)</label>
              <input type="number" name="min_cart_amount" id="f_min" class="form-control" min="0" step="0.01" placeholder="No minimum" value="{{ old('min_cart_amount') }}"/>
            </div>
            <div class="col-6">
              <label class="form-label small mb-1">Usage limit</label>
              <input type="number" name="usage_limit" id="f_limit" class="form-control" min="1" placeholder="Unlimited" value="{{ old('usage_limit') }}"/>
            </div>
          </div>

          <div class="row g-3 align-items-end">
            <div class="col-7">
              <label class="form-label small mb-1">Expiry date</label>
              <input type="date" name="expires_at" id="f_expires" class="form-control" value="{{ old('expires_at') }}"/>
            </div>
            <div class="col-5">
              <div class="form-check form-switch mb-2">
                <input type="checkbox" name="status" id="f_status" value="1" class="form-check-input" role="switch" checked/>
                <label for="f_status" class="form-check-label small">Active</label>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer py-2">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Save coupon</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const COUPON_STORE_URL  = "{{ route('admin.coupons.store') }}";
const COUPON_UPDATE_URL = "{{ route('admin.coupons.update', ':id') }}";

let couponModalInstance = null;
const $ = id => document.getElementById(id);

function syncValueLabel() {
  $('valueLabel').textContent = $('t_flat').checked ? 'Value (₹)' : 'Value (%)';
}
document.querySelectorAll('input[name="type"]').forEach(r => r.addEventListener('change', syncValueLabel));

function openCouponModal(coupon = null) {
  const form = $('couponForm');
  $('methodField').innerHTML = '';
  form.reset();
  $('f_edit_id').value = '';

  if (coupon) {
    $('couponModalTitle').innerHTML = '<i class="ti ti-edit"></i> Edit Coupon';
    form.action = COUPON_UPDATE_URL.replace(':id', coupon.id);
    $('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    $('f_edit_id').value = coupon.id;
    $('f_code').value    = coupon.code;
    $(coupon.type === 'flat' ? 't_flat' : 't_percent').checked = true;
    $('f_value').value   = coupon.value;
    $('f_min').value     = coupon.min_cart_amount ?? '';
    $('f_max').value     = coupon.max_discount_amount ?? '';
    $('f_limit').value   = coupon.usage_limit ?? '';
    $('f_expires').value = coupon.expires_at ?? '';
    $('f_status').checked = !!coupon.status;
  } else {
    $('couponModalTitle').innerHTML = '<i class="ti ti-ticket"></i> Add Coupon';
    form.action = COUPON_STORE_URL;
    $('t_percent').checked = true;
    $('f_status').checked = true;
  }

  syncValueLabel();
  if (!couponModalInstance) couponModalInstance = new bootstrap.Modal($('couponModal'));
  couponModalInstance.show();
}

/* Edit buttons (coupon data in data-attribute) */
document.querySelectorAll('.js-edit').forEach(btn => {
  btn.addEventListener('click', () => {
    try { openCouponModal(JSON.parse(btn.dataset.coupon)); } catch (e) { console.error(e); }
  });
});

/* Random code generator */
$('genCode').addEventListener('click', () => {
  const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
  let s = '';
  for (let i = 0; i < 8; i++) s += chars[Math.floor(Math.random() * chars.length)];
  $('f_code').value = s;
});

/* Copy code */
document.querySelectorAll('.js-copy').forEach(btn => {
  btn.addEventListener('click', async () => {
    const code = btn.dataset.code;
    try { await navigator.clipboard.writeText(code); }
    catch (e) {
      const t = document.createElement('textarea');
      t.value = code; document.body.appendChild(t); t.select();
      document.execCommand('copy'); t.remove();
    }
    const old = btn.innerHTML;
    btn.innerHTML = '<i class="ti ti-check"></i>';
    setTimeout(() => btn.innerHTML = old, 1200);
  });
});

/* Filters: dropdowns submit instantly, search waits for typing to stop */
const filterForm = $('filterForm');
document.querySelectorAll('.js-auto').forEach(el => el.addEventListener('change', () => filterForm.submit()));

let searchTimer = null;
$('searchInput').addEventListener('input', () => {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => filterForm.submit(), 500);
});
// keep cursor at end after reload when a search is active
(function () {
  const s = $('searchInput');
  if (s.value) { s.focus(); s.setSelectionRange(s.value.length, s.value.length); }
})();

/* Validation failed? Re-open the modal with the old values */
@if($errors->any() && old('code') !== null)
  document.addEventListener('DOMContentLoaded', () => {
    const editId = @json(old('_edit_id'));
    openCouponModal(editId ? { id: editId } : null);
    $('f_code').value    = @json(old('code'));
    $(@json(old('type')) === 'flat' ? 't_flat' : 't_percent').checked = true;
    $('f_value').value   = @json(old('value'));
    $('f_min').value     = @json(old('min_cart_amount'));
    $('f_max').value     = @json(old('max_discount_amount'));
    $('f_limit').value   = @json(old('usage_limit'));
    $('f_expires').value = @json(old('expires_at'));
    $('f_status').checked = @json(old('status') ? true : false);
    syncValueLabel();
  });
@endif
</script>

@endsection