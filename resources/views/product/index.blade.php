@extends('admin.app')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
  /* ── Gradient stat cards (clickable = filter) ── */
  .stat-card {
    border: 0;
    border-radius: 14px;
    color: #fff;
    padding: 1rem 1.1rem;
    display: flex;
    align-items: center;
    gap: .9rem;
    width: 100%;
    height: 100%;
    text-align: left;
    box-shadow: 0 4px 12px rgba(0,0,0,.12);
    transition: transform .15s, box-shadow .15s;
    outline: 3px solid transparent;
    outline-offset: 2px;
  }
  .stat-card.is-filter { cursor: pointer; }
  .stat-card.is-filter:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(0,0,0,.18); }
  .stat-card.is-active { outline-color: #1e293b; }
  .stat-icon {
    width: 42px; height: 42px; flex-shrink: 0;
    border-radius: 12px;
    background: rgba(255,255,255,.22);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
  }
  .stat-num   { font-size: 1.35rem; font-weight: 700; line-height: 1.1; }
  .stat-label { font-size: .68rem; text-transform: uppercase; letter-spacing: .04em; opacity: .92; margin-top: .15rem; }

  .grad-total    { background: linear-gradient(135deg, #2e7d32, #66bb6a); }
  .grad-active   { background: linear-gradient(135deg, #1d4ed8, #60a5fa); }
  .grad-inactive { background: linear-gradient(135deg, #b91c1c, #f87171); }
  .grad-stock    { background: linear-gradient(135deg, #6d28d9, #a78bfa); }
  .grad-orders   { background: linear-gradient(135deg, #0e7490, #22d3ee); }
  .grad-amount   { background: linear-gradient(135deg, #c2410c, #fbbf24); }

  /* ── Product images (ALL shown in table) ── */
  .img-stack { display: flex; flex-wrap: wrap; gap: 4px; max-width: 150px; }
  .img-stack .thumb {
    width: 40px; height: 40px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #d1e7dd;
    cursor: zoom-in;
    transition: transform .15s;
  }
  .img-stack .thumb:hover { transform: scale(1.1); }
  .img-stack .thumb.is-main { border-color: #198754; }
  .img-empty {
    width: 48px; height: 48px; border-radius: 12px;
    background: #d1e7dd; border: 1px solid #a3cfbb;
    display: flex; align-items: center; justify-content: center;
  }

  /* ── Compact inline editors ── */
  .mini-row { display:flex; align-items:center; gap:4px; margin-bottom:4px; }
  .mini-row .lbl { font-size:.62rem; width:30px; color:#6c757d; text-transform:uppercase; flex-shrink:0; }
  .mini-row .form-control, .mini-row .form-select { height:28px; padding:2px 6px; font-size:.78rem; }
  .mini-row .price-input, .mini-row .discount-input { width:82px; }
  .mini-row .discount-type { width:54px; padding-right:4px; }
  .btn-xs { padding:2px 7px; font-size:.78rem; line-height:1.2; }
  .final-price { font-size:.72rem; color:#198754; font-weight:600; }
  .color-cell { display:flex; align-items:flex-end; gap:6px; }
  .color-grid { display:flex; flex-direction:column; gap:2px; }
  .color-chip { display:flex; align-items:center; gap:5px; font-size:.75rem; cursor:pointer; margin:0; white-space:nowrap; }
  .color-chip input { margin:0; }
  .color-dot-sm { width:12px; height:12px; border-radius:50%; border:1px solid rgba(0,0,0,.25); display:inline-block; }
  .color-dot-sm.gold     { background:linear-gradient(135deg,#f6e27a,#c9a84c,#a07830); }
  .color-dot-sm.rosegold { background:linear-gradient(135deg,#f7d3c4,#e0a080,#b76e79); }
  .color-dot-sm.rhodium  { background:linear-gradient(135deg,#fff,#d9dde2,#9aa1a9); }
  .act-btn { padding:3px 7px; font-size:.85rem; }

  /* ── Gallery popup ── */
  .gal-overlay {
    position: fixed; inset: 0;
    background: rgba(15,23,42,.88);
    display: none;
    align-items: center; justify-content: center;
    padding: 1rem;
    z-index: 2000;
  }
  .gal-overlay.open { display: flex; }
  .gal-box { width: 100%; max-width: 860px; text-align: center; }
  .gal-stage { position: relative; display: flex; align-items: center; justify-content: center; }
  .gal-img {
    max-width: 100%; max-height: 68vh;
    object-fit: contain;
    background: #fff;
    border: 3px solid #fff;
    border-radius: 12px;
  }
  .gal-nav {
    position: absolute; top: 50%; transform: translateY(-50%);
    width: 40px; height: 40px;
    border: 0; border-radius: 50%;
    background: rgba(0,0,0,.55); color: #fff;
    font-size: 1.3rem;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
  }
  .gal-nav:hover { background: rgba(0,0,0,.8); }
  .gal-prev { left: 8px; }
  .gal-next { right: 8px; }
  .gal-close {
    position: fixed; top: 14px; right: 14px;
    width: 38px; height: 38px;
    border: 0; border-radius: 50%;
    background: #dc2626; color: #fff;
    font-size: 1.4rem; line-height: 1;
    cursor: pointer; z-index: 2001;
  }
  .gal-close:hover { background: #b91c1c; }
  .gal-caption { color: #fff; font-size: .85rem; font-weight: 600; margin: .7rem 0 .5rem; }
  .gal-thumbs { display: flex; gap: 6px; justify-content: center; overflow-x: auto; padding: 4px; }
  .gal-thumbs img {
    width: 56px; height: 56px; flex-shrink: 0;
    object-fit: cover; border-radius: 8px;
    border: 2px solid transparent;
    opacity: .6; cursor: pointer;
    background: #fff;
  }
  .gal-thumbs img.active { border-color: #4caf50; opacity: 1; }
</style>

<div class="container-fluid py-4">

  {{-- ─── Top Bar ─── --}}
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
      <div class="bg-success text-white rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;font-size:1.4rem;">
        <i class="ti ti-diamond"></i>
      </div>
      <div>
        <div class="fs-5 fw-bold">Products</div>
        <div class="small text-secondary">Manage your product catalogue</div>
      </div>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-success btn-sm">
        <i class="ti ti-ticket"></i> Coupons
      </a>
      <button type="button" class="btn btn-outline-success btn-sm" onclick="openDiscountModal('all')">
        <i class="ti ti-discount-2"></i> Apply Discount (All)
      </button>
      <a href="{{ route('products.create') }}" class="btn btn-success btn-sm">
        <i class="ti ti-plus"></i> Add Product
      </a>
    </div>
  </div>

  {{-- ─── Stats (gradient cards — click karo to filter lage) ─── --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
      <button type="button" class="stat-card grad-total is-filter" data-stat="all" title="Show all products">
        <div class="stat-icon"><i class="ti ti-package"></i></div>
        <div>
          <div class="stat-num" id="statTotal">{{ $totalProducts }}</div>
          <div class="stat-label">Total Products</div>
        </div>
      </button>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
      <button type="button" class="stat-card grad-active is-filter" data-stat="active" title="Show active products">
        <div class="stat-icon"><i class="ti ti-circle-check"></i></div>
        <div>
          <div class="stat-num" id="statActive">{{ $activeCount }}</div>
          <div class="stat-label">Active</div>
        </div>
      </button>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
      <button type="button" class="stat-card grad-inactive is-filter" data-stat="inactive" title="Show inactive products">
        <div class="stat-icon"><i class="ti ti-circle-x"></i></div>
        <div>
          <div class="stat-num" id="statInactive">{{ $inactiveCount }}</div>
          <div class="stat-label">Inactive</div>
        </div>
      </button>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
      <button type="button" class="stat-card grad-stock is-filter" data-stat="stock" title="Show in-stock products">
        <div class="stat-icon"><i class="ti ti-box"></i></div>
        <div>
          <div class="stat-num" id="statStock">{{ $totalStock }}</div>
          <div class="stat-label">Total Stock</div>
        </div>
      </button>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
      <div class="stat-card grad-orders">
        <div class="stat-icon"><i class="ti ti-shopping-cart"></i></div>
        <div>
          <div class="stat-num">{{ $totalOrders }}</div>
          <div class="stat-label">Total Orders</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
      <div class="stat-card grad-amount">
        <div class="stat-icon"><i class="ti ti-currency-rupee"></i></div>
        <div>
          <div class="stat-num">₹{{ number_format($totalOrderAmount ?? 0) }}</div>
          <div class="stat-label">Total Order Amount</div>
        </div>
      </div>
    </div>
  </div>

  {{-- ─── Toolbar ─── --}}
  <div class="d-flex flex-wrap gap-2 mb-2 align-items-center">
    <div class="input-group flex-grow-1" style="min-width:220px;">
      <span class="input-group-text bg-white"><i class="ti ti-search"></i></span>
      <input
        type="text"
        id="searchInput"
        class="form-control"
        value="{{ request('search') }}"
        placeholder="Search products by name, brand or SKU…"
        autocomplete="off"
      />
      <span class="input-group-text bg-white d-none" id="searchSpinner">
        <span class="spinner-border spinner-border-sm text-success" role="status"></span>
      </span>
      <button type="button" class="btn btn-outline-secondary {{ request('search') ? '' : 'd-none' }}" id="clearBtn" title="Clear search">
        <i class="ti ti-x"></i>
      </button>
    </div>

    <select id="filterCategory" class="form-select form-select-sm" style="width:auto;">
      <option value="">All Categories</option>
      @foreach($categories as $cat)
        <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
      @endforeach
    </select>

    <select id="filterStatus" class="form-select form-select-sm" style="width:auto;">
      <option value="">All Status</option>
      <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
      <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
    </select>

    <select id="filterStock" class="form-select form-select-sm" style="width:auto;">
      <option value="">All Stock</option>
      <option value="in" {{ request('stock') === 'in' ? 'selected' : '' }}>In Stock</option>
      <option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Out of Stock</option>
    </select>

    <button type="button" class="btn btn-outline-secondary btn-sm" id="clearFilters">
      <i class="ti ti-filter-off"></i> Clear
    </button>

    <div class="d-flex align-items-center gap-2 border rounded-2 px-3 bg-white">
      <label for="perPageSelect" class="small text-secondary mb-0 text-nowrap"><i class="ti ti-list-numbers"></i> Show</label>
      <select id="perPageSelect" class="form-select form-select-sm border-0 shadow-none" style="width:auto;">
        @foreach([10, 25, 50, 100] as $n)
          <option value="{{ $n }}" {{ request('per_page', 10) == $n ? 'selected' : '' }}>{{ $n }}</option>
        @endforeach
      </select>
      <span class="small text-secondary text-nowrap">entries</span>
    </div>
  </div>

  {{-- ─── Result chip ─── --}}
  <div class="badge text-bg-success-subtle border border-success-subtle rounded-pill px-3 py-2 mb-3 d-inline-flex align-items-center gap-2 {{ request('search') ? '' : 'd-none' }}" id="resultChip">
    <i class="ti ti-filter"></i>
    <span id="resultChipText">
      @if(request('search'))
        Showing results for: <strong>"{{ request('search') }}"</strong>
      @endif
    </span>
  </div>

  {{-- ─── Success Alert ─── --}}
  @if(session('success'))
    <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
      <i class="ti ti-check"></i>
      {{ session('success') }}
    </div>
  @endif

  {{-- ─── Warning Alert (e.g. CSV import partial errors) ─── --}}
  @if(session('warning'))
    <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
      <i class="ti ti-alert-triangle"></i>
      {{ session('warning') }}
    </div>
  @endif

  {{-- ─── Bulk Delete / Discount Bar ─── --}}
  <div class="alert alert-warning d-flex d-none align-items-center gap-3 flex-wrap mb-3" id="bulkBar" role="alert">
    <span class="fw-semibold flex-grow-1" id="bulkCount">0 item(s) selected</span>

    <button type="button" class="btn btn-success btn-sm" onclick="openDiscountModal('selected')">
      <i class="ti ti-discount-2"></i> Apply Discount to Selected
    </button>

    <form id="bulkDeleteForm" action="{{ route('products.bulkDestroy') }}" method="POST" class="d-inline-block m-0"
          onsubmit="return confirmBulkDelete()">
      @csrf
      @method('DELETE')
      <div id="bulkIdsContainer"></div>
      <button type="submit" class="btn btn-danger btn-sm">
        <i class="ti ti-trash"></i> Delete Selected
      </button>
    </form>
    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearSelection()">
      <i class="ti ti-x"></i> Cancel
    </button>
  </div>

  {{-- ─── Table ─── --}}
  <div class="card shadow-sm" id="tableCard">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="text-center" style="width:36px;">
              <input type="checkbox" class="form-check-input" id="selectAll" title="Select All"/>
            </th>
            <th>#</th>
            <th>Images</th>
            <th>Product</th>
            <th>Price / Discount</th>
            <th>Colours</th>
            <th>Stock</th>
            <th>Status</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody id="productTableBody">
          @forelse($products as $product)
            @php
              $imageUrls = collect(is_array($product->images) ? $product->images : [])
                  ->map(fn ($img) => asset('storage/' . ltrim($img, '/')))
                  ->values()
                  ->all();
              $savedColors = is_array($product->colors) ? $product->colors : (json_decode($product->colors ?? '[]', true) ?: []);
              $dotClass = ['Gold' => 'gold', 'Rose Gold' => 'rosegold', 'Rhodium' => 'rhodium'];
            @endphp
            <tr id="row-{{ $product->id }}">
              <td class="text-center">
                <input type="checkbox" class="form-check-input row-check"
                       value="{{ $product->id }}" onchange="updateBulkBar()"/>
              </td>
              <td><span class="badge bg-success-subtle text-success font-monospace">{{ $products->firstItem() + $loop->index }}</span></td>
              <td>
                @if(count($imageUrls))
                  <div class="img-stack" data-images="{{ json_encode($imageUrls) }}" data-name="{{ $product->name }}">
                    @foreach($imageUrls as $i => $url)
                      <img src="{{ $url }}" class="thumb js-zoom {{ $i === 0 ? 'is-main' : '' }}"
                           data-index="{{ $i }}" alt="{{ $product->name }}">
                    @endforeach
                  </div>
                @else
                  <div class="img-empty"><i class="ti ti-diamond text-success fs-5"></i></div>
                @endif
              </td>
              <td>
                <div class="fw-semibold">{{ $product->name }}</div>
                <div class="small text-secondary d-flex align-items-center gap-1">
                  <i class="ti ti-building-store"></i>
                  {{ $product->brand ?? '—' }}
                </div>
              </td>

              {{-- Price + Discount (inline save) --}}
              <td>
                <div class="mini-row price-cell" data-id="{{ $product->id }}">
                  <span class="lbl">Price</span>
                  <input type="number" min="0" step="0.01" class="form-control price-input"
                         value="{{ $product->selling_price }}">
                  <button type="button" class="btn btn-xs btn-outline-success save-price-btn" title="Save price">
                    <i class="ti ti-device-floppy"></i>
                  </button>
                </div>
                <div class="mini-row discount-cell" data-id="{{ $product->id }}">
                  <span class="lbl">Disc</span>
                  <select class="form-select discount-type">
                    <option value="percent" {{ $product->discount_type !== 'flat' ? 'selected' : '' }}>%</option>
                    <option value="flat" {{ $product->discount_type === 'flat' ? 'selected' : '' }}>₹</option>
                  </select>
                  <input type="number" min="0" step="0.01" class="form-control discount-input"
                         placeholder="0" value="{{ $product->discount_value }}">
                  <button type="button" class="btn btn-xs btn-outline-success save-discount-btn" title="Save discount">
                    <i class="ti ti-device-floppy"></i>
                  </button>
                </div>
                <div class="final-price">
                  {{ $product->discount_price ? 'Final: ₹' . number_format($product->discount_price) : '' }}
                </div>
              </td>

              {{-- Colours (inline save) --}}
              <td>
                <div class="color-cell" data-id="{{ $product->id }}">
                  <div class="color-grid">
                    @foreach($colorOptions as $c)
                      <label class="color-chip">
                        <input type="checkbox" class="form-check-input color-check" value="{{ $c }}"
                               {{ in_array($c, $savedColors) ? 'checked' : '' }}>
                        <span class="color-dot-sm {{ $dotClass[$c] ?? '' }}"></span> {{ $c }}
                      </label>
                    @endforeach
                  </div>
                  <button type="button" class="btn btn-xs btn-outline-success save-colors-btn" title="Save colours">
                    <i class="ti ti-device-floppy"></i>
                  </button>
                </div>
              </td>

              <td>
                {{-- ─── Inline editable stock ─── --}}
                <div class="d-flex align-items-center gap-1 stock-cell" data-id="{{ $product->id }}">
                  <input type="number" min="0" class="form-control form-control-sm stock-input"
                         style="width:70px;" value="{{ $product->stock_qty }}">
                  <button type="button" class="btn btn-xs btn-outline-success save-stock-btn" title="Save stock">
                    <i class="ti ti-device-floppy"></i>
                  </button>
                </div>
              </td>
              <td>
                @if($product->status)
                  <span class="badge bg-success-subtle text-success">Active</span>
                @else
                  <span class="badge bg-danger-subtle text-danger">Inactive</span>
                @endif
              </td>
              <td>
                <div class="d-flex align-items-center justify-content-center gap-1">
                  <a href="{{ route('products.show', $product->id) }}" class="btn act-btn btn-outline-primary" title="View"><i class="ti ti-eye"></i></a>
                  <button type="button" class="btn act-btn btn-outline-info edit-desc-btn" title="Description"
                          data-id="{{ $product->id }}"
                          data-description="{{ $product->description }}">
                    <i class="ti ti-file-text"></i>
                  </button>
                  <a href="{{ route('products.quickEdit', $product->id) }}" class="btn act-btn btn-outline-success" title="Quick Edit"><i class="ti ti-bolt"></i></a>
                  <a href="{{ route('products.edit', $product->id) }}" class="btn act-btn btn-outline-warning" title="Edit"><i class="ti ti-edit"></i></a>
                  <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                        class="d-inline-block m-0" onsubmit="return confirm('Delete this product?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn act-btn btn-outline-danger" title="Delete"><i class="ti ti-trash"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9">
                <div class="text-center text-secondary py-5">
                  <i class="ti ti-diamond-off fs-1 d-block mb-2 opacity-50"></i>
                  <p class="mb-0">No products found</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- ─── Pagination ─── --}}
    <div id="paginationWrap">
      @if($products->hasPages())
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 border-top bg-light">
          <span class="small text-secondary" id="pageInfo">
            Showing {{ $products->firstItem() }}–{{ $products->lastItem() }}
            of {{ $products->total() }} products
          </span>
          <nav>
            <ul class="pagination pagination-sm mb-0" id="pagiLinks">
              @if($products->onFirstPage())
                <li class="page-item disabled"><span class="page-link"><i class="ti ti-chevron-left"></i></span></li>
              @else
                <li class="page-item"><a class="page-link" href="{{ $products->appends(request()->query())->previousPageUrl() }}"><i class="ti ti-chevron-left"></i></a></li>
              @endif
              @foreach($products->appends(request()->query())->getUrlRange(1, $products->lastPage()) as $page => $url)
                @if($page == $products->currentPage())
                  <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                  <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
              @endforeach
              @if($products->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $products->appends(request()->query())->nextPageUrl() }}"><i class="ti ti-chevron-right"></i></a></li>
              @else
                <li class="page-item disabled"><span class="page-link"><i class="ti ti-chevron-right"></i></span></li>
              @endif
            </ul>
          </nav>
        </div>
      @endif
    </div>

  </div>{{-- end card --}}

  {{-- ─── Gallery Popup ─── --}}
  <div class="gal-overlay" id="galleryModal" role="dialog" aria-modal="true" aria-label="Product images">
    <button type="button" class="gal-close" id="galClose" aria-label="Close">&times;</button>
    <div class="gal-box">
      <div class="gal-stage">
        <button type="button" class="gal-nav gal-prev" id="galPrev" aria-label="Previous"><i class="ti ti-chevron-left"></i></button>
        <img class="gal-img" id="galImg" src="" alt="">
        <button type="button" class="gal-nav gal-next" id="galNext" aria-label="Next"><i class="ti ti-chevron-right"></i></button>
      </div>
      <div class="gal-caption"><span id="galName"></span> &nbsp;·&nbsp; <span id="galCount"></span></div>
      <div class="gal-thumbs" id="galThumbs"></div>
    </div>
  </div>

  {{-- ─── Discount Modal ─── --}}
  <div class="position-fixed top-0 start-0 w-100 h-100 d-flex d-none align-items-center justify-content-center p-3" id="discountModal" style="background:rgba(0,0,0,.45); z-index:1050;">
    <div class="bg-white rounded-3 p-4 shadow" style="width:100%; max-width:420px;">
      <h5 class="d-flex align-items-center gap-2 mb-3"><i class="ti ti-discount-2"></i> Apply Discount</h5>
      <p class="small bg-success-subtle text-success border border-success-subtle rounded-2 px-3 py-2 mb-3" id="discountScopeNote"></p>

      <div class="mb-3">
        <label class="form-label small fw-semibold">Discount Type</label>
        <select id="discountType" class="form-select">
          <option value="percent">Percentage (%)</option>
          <option value="flat">Flat Amount (₹)</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label small fw-semibold">Value</label>
        <input type="number" id="discountValue" class="form-control" min="0" step="0.01" placeholder="e.g. 20"/>
      </div>

      <div class="d-flex gap-2 mt-3">
        <button type="button" class="btn btn-light flex-fill" onclick="closeDiscountModal()">Cancel</button>
        <button type="button" class="btn btn-success flex-fill" onclick="submitDiscount()">Apply</button>
      </div>
    </div>
  </div>

  {{-- ─── Description Modal ─── --}}
  <div class="position-fixed top-0 start-0 w-100 h-100 d-flex d-none align-items-center justify-content-center p-3" id="descModal" style="background:rgba(0,0,0,.45); z-index:1050;">
    <div class="bg-white rounded-3 p-4 shadow" style="width:100%; max-width:520px;">
      <h5 class="d-flex align-items-center gap-2 mb-3"><i class="ti ti-file-text"></i> Edit Description</h5>
      <textarea id="descTextarea" class="form-control mb-3" rows="6" placeholder="Product description likho…"></textarea>
      <div class="d-flex gap-2">
        <button type="button" class="btn btn-light flex-fill" onclick="closeDescModal()">Cancel</button>
        <button type="button" class="btn btn-success flex-fill" onclick="submitDescription()">Save</button>
      </div>
    </div>
  </div>

</div>{{-- end container --}}

<script>
/* ═══════════════════════════════════════════════════════
   CONFIG
═══════════════════════════════════════════════════════ */
const SEARCH_URL          = "{{ route('products.index') }}";
const APPLY_DISCOUNT_URL  = "{{ route('products.apply.discount') }}";
const INLINE_UPDATE_URL_TEMPLATE = "{{ route('products.inlineUpdate', ':id') }}";
const DEBOUNCE_MS = 350;
const COLOR_OPTIONS = @json($colorOptions ?? ['Gold', 'Rose Gold', 'Rhodium']);
const COLOR_DOT = { 'Gold': 'gold', 'Rose Gold': 'rosegold', 'Rhodium': 'rhodium' };

function buildInlineUpdateUrl(id) {
  return INLINE_UPDATE_URL_TEMPLATE.replace(':id', id);
}

/* ═══════════════════════════════════════════════════════
   ELEMENTS
═══════════════════════════════════════════════════════ */
const searchInput    = document.getElementById('searchInput');
const clearBtn       = document.getElementById('clearBtn');
const searchSpinner  = document.getElementById('searchSpinner');
const tableBody      = document.getElementById('productTableBody');
const paginationWrap = document.getElementById('paginationWrap');
const resultChip     = document.getElementById('resultChip');
const resultChipText = document.getElementById('resultChipText');
const selectAllCb    = document.getElementById('selectAll');
const bulkBar        = document.getElementById('bulkBar');
const bulkCount      = document.getElementById('bulkCount');
const bulkIdsWrap    = document.getElementById('bulkIdsContainer');
const filterStatus   = document.getElementById('filterStatus');
const filterStock    = document.getElementById('filterStock');
const filterCategory = document.getElementById('filterCategory');
const perPageSelect  = document.getElementById('perPageSelect');
const statCards      = document.querySelectorAll('[data-stat]');

const statTotal    = document.getElementById('statTotal');
const statActive   = document.getElementById('statActive');
const statInactive = document.getElementById('statInactive');
const statStock    = document.getElementById('statStock');

/* ═══════════════════════════════════════════════════════
   FILTER PARAMS / URL HELPERS
═══════════════════════════════════════════════════════ */
let currentQuery = searchInput.value.trim();

function currentParams(page = 1) {
  return new URLSearchParams({
    search:      currentQuery,
    per_page:    perPageSelect.value,
    status:      filterStatus.value,
    stock:       filterStock.value,
    category_id: filterCategory.value,
    page:        page
  });
}

function makeUrl(page = 1) {
  const url = new URL(window.location.href);
  const p   = currentParams(page);
  ['search', 'per_page', 'status', 'stock', 'category_id', 'page'].forEach(k => {
    const v = p.get(k);
    if (v) url.searchParams.set(k, v); else url.searchParams.delete(k);
  });
  url.searchParams.delete('ajax');
  return url.toString();
}

/* Stat card ko highlight karo jo current filter se match kare */
function syncStatActive() {
  const s = filterStatus.value, k = filterStock.value;
  let key = null;
  if (!s && !k)            key = 'all';
  else if (s === '1' && !k) key = 'active';
  else if (s === '0' && !k) key = 'inactive';
  else if (!s && k === 'in') key = 'stock';
  statCards.forEach(c => c.classList.toggle('is-active', c.dataset.stat === key));
}

/* ═══════════════════════════════════════════════════════
   FILTER EVENTS (dropdowns + gradient stat cards)
═══════════════════════════════════════════════════════ */
function refresh() { doSearch(searchInput.value.trim()); }

perPageSelect.addEventListener('change', refresh);
filterStatus.addEventListener('change', refresh);
filterStock.addEventListener('change', refresh);
filterCategory.addEventListener('change', refresh);

statCards.forEach(card => {
  card.addEventListener('click', function () {
    const t = this.dataset.stat;
    filterStatus.value = (t === 'active') ? '1' : (t === 'inactive') ? '0' : '';
    filterStock.value  = (t === 'stock') ? 'in' : '';
    refresh();
  });
});

document.getElementById('clearFilters').addEventListener('click', () => {
  searchInput.value = '';
  clearBtn.classList.add('d-none');
  filterStatus.value = '';
  filterStock.value = '';
  filterCategory.value = '';
  refresh();
});

/* ═══════════════════════════════════════════════════════
   SKELETON ROWS
═══════════════════════════════════════════════════════ */
function showSkeleton(count = 5) {
  let html = '';
  for (let i = 0; i < count; i++) {
    html += `
      <tr class="placeholder-glow">
        <td class="text-center"><span class="placeholder col-6"></span></td>
        <td><span class="placeholder col-6"></span></td>
        <td><span class="placeholder d-block rounded-3" style="width:40px;height:40px;"></span></td>
        <td>
          <span class="placeholder col-8 d-block mb-1"></span>
          <span class="placeholder col-5 d-block"></span>
        </td>
        <td><span class="placeholder col-9"></span></td>
        <td><span class="placeholder col-7"></span></td>
        <td><span class="placeholder col-7"></span></td>
        <td><span class="placeholder col-7"></span></td>
        <td><span class="placeholder col-9"></span></td>
      </tr>`;
  }
  tableBody.innerHTML = html;
}

/* ═══════════════════════════════════════════════════════
   LIVE SEARCH — AJAX FETCH
═══════════════════════════════════════════════════════ */
let debounceTimer = null;

searchInput.addEventListener('input', function () {
  const q = this.value.trim();
  clearBtn.classList.toggle('d-none', q.length === 0);
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => doSearch(q), DEBOUNCE_MS);
});

clearBtn.addEventListener('click', () => {
  searchInput.value = '';
  clearBtn.classList.add('d-none');
  doSearch('');
  searchInput.focus();
});

function doSearch(query) {
  currentQuery = query;
  return load(1);
}

async function load(page = 1) {
  searchSpinner.classList.remove('d-none');
  showSkeleton();
  paginationWrap.innerHTML = '';
  clearSelection();
  syncStatActive();

  try {
    const params = currentParams(page);
    params.set('ajax', 1);

    const response = await fetch(`${SEARCH_URL}?${params}`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    });

    if (!response.ok) throw new Error('Network error');

    const data = await response.json();
    renderTable(data);
    renderPagination(data);
    renderStats(data);
    renderChip(currentQuery, data.total);
    window.history.replaceState({}, '', makeUrl(page));

  } catch (err) {
    console.error('Search failed:', err);
    tableBody.innerHTML = `
      <tr><td colspan="9">
        <div class="text-center text-secondary py-5">
          <i class="ti ti-wifi-off fs-1 d-block mb-2 opacity-50"></i>
          <p class="mb-0">Failed to load results. Please try again.</p>
        </div>
      </td></tr>`;
  } finally {
    searchSpinner.classList.add('d-none');
  }
}

/* ═══════════════════════════════════════════════════════
   RENDER — TABLE ROWS
═══════════════════════════════════════════════════════ */
function imagesHtml(p) {
  const urls = p.image_urls || [];
  if (!urls.length) {
    return `<div class="img-empty"><i class="ti ti-diamond text-success fs-5"></i></div>`;
  }
  const thumbs = urls.map((u, i) =>
    `<img src="${escHtml(u)}" class="thumb js-zoom ${i === 0 ? 'is-main' : ''}" data-index="${i}" alt="${escHtml(p.name)}">`
  ).join('');
  return `<div class="img-stack" data-images="${escHtml(JSON.stringify(urls))}" data-name="${escHtml(p.name)}">${thumbs}</div>`;
}

function pricingHtml(p) {
  return `
    <div class="mini-row price-cell" data-id="${p.id}">
      <span class="lbl">Price</span>
      <input type="number" min="0" step="0.01" class="form-control price-input" value="${p.selling_price ?? ''}">
      <button type="button" class="btn btn-xs btn-outline-success save-price-btn" title="Save price"><i class="ti ti-device-floppy"></i></button>
    </div>
    <div class="mini-row discount-cell" data-id="${p.id}">
      <span class="lbl">Disc</span>
      <select class="form-select discount-type">
        <option value="percent" ${p.discount_type !== 'flat' ? 'selected' : ''}>%</option>
        <option value="flat" ${p.discount_type === 'flat' ? 'selected' : ''}>₹</option>
      </select>
      <input type="number" min="0" step="0.01" class="form-control discount-input" placeholder="0" value="${p.discount_value ?? ''}">
      <button type="button" class="btn btn-xs btn-outline-success save-discount-btn" title="Save discount"><i class="ti ti-device-floppy"></i></button>
    </div>
    <div class="final-price">${p.discount_price ? 'Final: ₹' + Number(p.discount_price).toLocaleString('en-IN') : ''}</div>`;
}

function colorsHtml(p) {
  const saved = p.colors || [];
  const chips = COLOR_OPTIONS.map(c => `
    <label class="color-chip">
      <input type="checkbox" class="form-check-input color-check" value="${escHtml(c)}" ${saved.includes(c) ? 'checked' : ''}>
      <span class="color-dot-sm ${COLOR_DOT[c] || ''}"></span> ${escHtml(c)}
    </label>`).join('');
  return `
    <div class="color-cell" data-id="${p.id}">
      <div class="color-grid">${chips}</div>
      <button type="button" class="btn btn-xs btn-outline-success save-colors-btn" title="Save colours"><i class="ti ti-device-floppy"></i></button>
    </div>`;
}

function renderTable(data) {
  if (!data.products || data.products.length === 0) {
    const msg = currentQuery
      ? `No products found for "<strong>${escHtml(currentQuery)}</strong>"`
      : 'No products found';
    tableBody.innerHTML = `
      <tr><td colspan="9">
        <div class="text-center text-secondary py-5">
          <i class="ti ti-diamond-off fs-1 d-block mb-2 opacity-50"></i>
          <p class="mb-0">${msg}</p>
        </div>
      </td></tr>`;
    return;
  }

  let html = '';
  data.products.forEach((p, idx) => {
    const serial = data.from + idx;

    const stockHtml = `
      <div class="d-flex align-items-center gap-1 stock-cell" data-id="${p.id}">
        <input type="number" min="0" class="form-control form-control-sm stock-input"
               style="width:70px;" value="${p.stock_qty}">
        <button type="button" class="btn btn-xs btn-outline-success save-stock-btn" title="Save stock">
          <i class="ti ti-device-floppy"></i>
        </button>
      </div>`;

    const badgeHtml = p.status
      ? `<span class="badge bg-success-subtle text-success">Active</span>`
      : `<span class="badge bg-danger-subtle text-danger">Inactive</span>`;

    html += `
      <tr id="row-${p.id}">
        <td class="text-center">
          <input type="checkbox" class="form-check-input row-check" value="${p.id}" onchange="updateBulkBar()"/>
        </td>
        <td><span class="badge bg-success-subtle text-success font-monospace">${serial}</span></td>
        <td>${imagesHtml(p)}</td>
        <td>
          <div class="fw-semibold">${escHtml(p.name)}</div>
          <div class="small text-secondary d-flex align-items-center gap-1">
            <i class="ti ti-building-store"></i> ${escHtml(p.brand || '—')}
          </div>
        </td>
        <td>${pricingHtml(p)}</td>
        <td>${colorsHtml(p)}</td>
        <td>${stockHtml}</td>
        <td>${badgeHtml}</td>
        <td>
          <div class="d-flex align-items-center justify-content-center gap-1">
            <a href="${p.show_url}" class="btn act-btn btn-outline-primary" title="View"><i class="ti ti-eye"></i></a>
            <button type="button" class="btn act-btn btn-outline-info edit-desc-btn" title="Description"
                    data-id="${p.id}" data-description="${escHtml(p.description || '')}">
              <i class="ti ti-file-text"></i>
            </button>
            <a href="${p.quick_edit_url}" class="btn act-btn btn-outline-success" title="Quick Edit"><i class="ti ti-bolt"></i></a>
            <a href="${p.edit_url}" class="btn act-btn btn-outline-warning" title="Edit"><i class="ti ti-edit"></i></a>
            <form action="${p.delete_url}" method="POST" class="d-inline-block m-0"
                  onsubmit="return confirm('Delete this product?')">
              <input type="hidden" name="_token" value="${csrfToken()}">
              <input type="hidden" name="_method" value="DELETE">
              <button type="submit" class="btn act-btn btn-outline-danger" title="Delete"><i class="ti ti-trash"></i></button>
            </form>
          </div>
        </td>
      </tr>`;
  });

  tableBody.innerHTML = html;
  selectAllCb.checked       = false;
  selectAllCb.indeterminate = false;
}

/* ═══════════════════════════════════════════════════════
   RENDER — PAGINATION
═══════════════════════════════════════════════════════ */
function renderPagination(data) {
  if (!data.has_pages) { paginationWrap.innerHTML = ''; return; }

  let pages = '';
  for (let p = 1; p <= data.last_page; p++) {
    pages += (p === data.current_page)
      ? `<li class="page-item active"><span class="page-link">${p}</span></li>`
      : `<li class="page-item"><a class="page-link" href="${makeUrl(p)}" onclick="goPage(event,${p})">${p}</a></li>`;
  }

  const prevDisabled = data.current_page === 1;
  const nextDisabled = data.current_page === data.last_page;

  paginationWrap.innerHTML = `
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 border-top bg-light">
      <span class="small text-secondary">
        Showing ${data.from}–${data.to} of ${data.total} products
        ${currentQuery ? `for "<strong>${escHtml(currentQuery)}</strong>"` : ''}
      </span>
      <nav>
        <ul class="pagination pagination-sm mb-0">
          ${prevDisabled
            ? `<li class="page-item disabled"><span class="page-link"><i class="ti ti-chevron-left"></i></span></li>`
            : `<li class="page-item"><a class="page-link" href="${makeUrl(data.current_page - 1)}" onclick="goPage(event,${data.current_page - 1})"><i class="ti ti-chevron-left"></i></a></li>`}
          ${pages}
          ${nextDisabled
            ? `<li class="page-item disabled"><span class="page-link"><i class="ti ti-chevron-right"></i></span></li>`
            : `<li class="page-item"><a class="page-link" href="${makeUrl(data.current_page + 1)}" onclick="goPage(event,${data.current_page + 1})"><i class="ti ti-chevron-right"></i></a></li>`}
        </ul>
      </nav>
    </div>`;
}

function goPage(e, page) {
  e.preventDefault();
  load(page);
}

/* ═══════════════════════════════════════════════════════
   RENDER — STATS
═══════════════════════════════════════════════════════ */
function renderStats(data) {
  animateCount(statTotal,    parseInt(statTotal.textContent)    || 0, data.total_products);
  animateCount(statActive,   parseInt(statActive.textContent)   || 0, data.active_count);
  animateCount(statInactive, parseInt(statInactive.textContent) || 0, data.inactive_count);
  animateCount(statStock,    parseInt(statStock.textContent)    || 0, data.total_stock);
}

function animateCount(el, from, to) {
  if (from === to) { el.textContent = to; return; }
  const duration = 300;
  const start    = performance.now();
  function step(now) {
    const progress = Math.min((now - start) / duration, 1);
    el.textContent = Math.round(from + (to - from) * progress);
    if (progress < 1) requestAnimationFrame(step);
  }
  requestAnimationFrame(step);
}

/* ═══════════════════════════════════════════════════════
   RENDER — SEARCH CHIP
═══════════════════════════════════════════════════════ */
function renderChip(query, total) {
  if (query) {
    resultChipText.innerHTML = `Showing <strong>${total}</strong> result(s) for: <strong>"${escHtml(query)}"</strong>`;
    resultChip.classList.remove('d-none');
  } else {
    resultChip.classList.add('d-none');
    resultChipText.innerHTML = '';
  }
}

/* ═══════════════════════════════════════════════════════
   IMAGE GALLERY POPUP
═══════════════════════════════════════════════════════ */
const galModal  = document.getElementById('galleryModal');
const galImg    = document.getElementById('galImg');
const galName   = document.getElementById('galName');
const galCount  = document.getElementById('galCount');
const galThumbs = document.getElementById('galThumbs');
const galPrev   = document.getElementById('galPrev');
const galNext   = document.getElementById('galNext');
let gal = { urls: [], i: 0, name: '' };

function openGallery(urls, index, name) {
  if (!urls || !urls.length) return;
  gal = { urls: urls, i: index || 0, name: name || '' };
  galThumbs.innerHTML = urls.map((u, i) =>
    `<img src="${escHtml(u)}" data-i="${i}" alt="">`
  ).join('');
  galModal.classList.add('open');
  document.body.style.overflow = 'hidden';
  showGallery();
}

function showGallery() {
  galImg.src = gal.urls[gal.i];
  galImg.alt = gal.name;
  galName.textContent  = gal.name;
  galCount.textContent = (gal.i + 1) + ' / ' + gal.urls.length;
  const multi = gal.urls.length > 1;
  galPrev.style.display = multi ? '' : 'none';
  galNext.style.display = multi ? '' : 'none';
  galThumbs.style.display = multi ? '' : 'none';
  galThumbs.querySelectorAll('img').forEach((t, i) => t.classList.toggle('active', i === gal.i));
  const active = galThumbs.querySelector('img.active');
  if (active) active.scrollIntoView({ block: 'nearest', inline: 'center' });
}

function stepGallery(d) {
  gal.i = (gal.i + d + gal.urls.length) % gal.urls.length;
  showGallery();
}

function closeGallery() {
  galModal.classList.remove('open');
  galImg.src = '';
  document.body.style.overflow = '';
}

// Table body re-render hoti hai, isliye delegated click
tableBody.addEventListener('click', function (e) {
  const img = e.target.closest('.js-zoom');
  if (!img) return;
  const stack = img.closest('.img-stack');
  let urls = [];
  try { urls = JSON.parse(stack.dataset.images); } catch (err) {}
  openGallery(urls, Number(img.dataset.index) || 0, stack.dataset.name);
});

galPrev.addEventListener('click', () => stepGallery(-1));
galNext.addEventListener('click', () => stepGallery(1));
document.getElementById('galClose').addEventListener('click', closeGallery);
galModal.addEventListener('click', e => { if (e.target === galModal) closeGallery(); });
galThumbs.addEventListener('click', e => {
  const t = e.target.closest('img[data-i]');
  if (t) { gal.i = Number(t.dataset.i); showGallery(); }
});
document.addEventListener('keydown', e => {
  if (!galModal.classList.contains('open')) return;
  if (e.key === 'Escape')     closeGallery();
  if (e.key === 'ArrowLeft')  stepGallery(-1);
  if (e.key === 'ArrowRight') stepGallery(1);
});

/* ═══════════════════════════════════════════════════════
   BULK SELECT
═══════════════════════════════════════════════════════ */
selectAllCb.addEventListener('change', function () {
  document.querySelectorAll('.row-check').forEach(cb => {
    cb.checked = this.checked;
    cb.closest('tr').classList.toggle('table-active', this.checked);
  });
  updateBulkBar();
});

function updateBulkBar() {
  const checked  = document.querySelectorAll('.row-check:checked');
  const allBoxes = document.querySelectorAll('.row-check');

  if (checked.length === 0) {
    selectAllCb.checked = false; selectAllCb.indeterminate = false;
  } else if (checked.length === allBoxes.length) {
    selectAllCb.checked = true;  selectAllCb.indeterminate = false;
  } else {
    selectAllCb.checked = false; selectAllCb.indeterminate = true;
  }

  allBoxes.forEach(cb => cb.closest('tr').classList.toggle('table-active', cb.checked));

  if (checked.length > 0) {
    bulkBar.classList.remove('d-none');
    bulkCount.textContent = checked.length + ' item(s) selected';
    bulkIdsWrap.innerHTML = '';
    checked.forEach(cb => {
      const inp = document.createElement('input');
      inp.type = 'hidden'; inp.name = 'ids[]'; inp.value = cb.value;
      bulkIdsWrap.appendChild(inp);
    });
  } else {
    bulkBar.classList.add('d-none');
    bulkIdsWrap.innerHTML = '';
  }
}

function clearSelection() {
  document.querySelectorAll('.row-check').forEach(cb => {
    cb.checked = false;
    cb.closest('tr').classList.remove('table-active');
  });
  selectAllCb.checked = false; selectAllCb.indeterminate = false;
  bulkBar.classList.add('d-none'); bulkIdsWrap.innerHTML = '';
}

function confirmBulkDelete() {
  const count = document.querySelectorAll('.row-check:checked').length;
  return confirm(`Are you sure you want to delete ${count} product(s)? This cannot be undone.`);
}

/* ═══════════════════════════════════════════════════════
   DISCOUNT MODAL
═══════════════════════════════════════════════════════ */
let discountApplyTo = 'all';

function openDiscountModal(scope) {
  discountApplyTo = scope;

  if (scope === 'selected') {
    const checked = document.querySelectorAll('.row-check:checked');
    if (checked.length === 0) {
      alert('Pehle kam se kam ek product select karo');
      return;
    }
    document.getElementById('discountScopeNote').textContent =
      checked.length + ' selected product(s) par discount apply hoga';
  } else {
    document.getElementById('discountScopeNote').textContent =
      'Yeh discount SABHI products par apply hoga';
  }

  document.getElementById('discountValue').value = '';
  document.getElementById('discountModal').classList.remove('d-none');
}

function closeDiscountModal() {
  document.getElementById('discountModal').classList.add('d-none');
}

async function submitDiscount() {
  const type  = document.getElementById('discountType').value;
  const value = document.getElementById('discountValue').value;

  if (!value || value <= 0) {
    alert('Discount value daalo');
    return;
  }

  const body = new URLSearchParams();
  body.append('_token', csrfToken());
  body.append('discount_type', type);
  body.append('discount_value', value);
  body.append('apply_to', discountApplyTo);

  if (discountApplyTo === 'selected') {
    document.querySelectorAll('.row-check:checked').forEach(cb => {
      body.append('ids[]', cb.value);
    });
  }

  try {
    const res = await fetch(APPLY_DISCOUNT_URL, {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body
    });

    const data = await res.json();

    if (res.ok && data.success) {
      closeDiscountModal();
      alert(data.message);
      window.location.reload();
    } else if (data.errors) {
      const firstError = Object.values(data.errors)[0][0];
      alert('Validation error: ' + firstError);
    } else {
      alert('Error: ' + (data.message || 'Unknown error, check console (F12)'));
    }
  } catch (err) {
    console.error(err);
    alert('Discount apply nahi ho paya — server ne HTML/error page return kiya. Console (F12) check karo.');
  }
}

/* ═══════════════════════════════════════════════════════
   INLINE SAVE (price / discount / colours / stock)  &  DESCRIPTION MODAL
═══════════════════════════════════════════════════════ */
async function patchProduct(id, payload) {
  const res = await fetch(buildInlineUpdateUrl(id), {
    method: 'PATCH',
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': csrfToken()
    },
    body: JSON.stringify(payload)
  });
  const data = await res.json().catch(() => ({}));
  return { ok: res.ok && data.success, data };
}

async function inlineSave(btn, id, payload, onOk) {
  const original = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
  try {
    const { ok, data } = await patchProduct(id, payload);
    if (ok) {
      btn.innerHTML = '<i class="ti ti-check"></i>';
      if (onOk) onOk(data.data || {});
      setTimeout(() => { btn.innerHTML = original; }, 1200);
    } else {
      alert(data.message || 'Save nahi hua');
      btn.innerHTML = original;
    }
  } catch (err) {
    console.error(err);
    alert('Save nahi ho paya. Console (F12) check karo.');
    btn.innerHTML = original;
  } finally {
    btn.disabled = false;
  }
}

function refreshFinalPrice(td, d) {
  const el = td.querySelector('.final-price');
  if (!el) return;
  el.textContent = d.discount_price ? 'Final: ₹' + Number(d.discount_price).toLocaleString('en-IN') : '';
  const dv = td.querySelector('.discount-input');
  if (dv && !d.discount_price) dv.value = '';
}

function savePrice(btn) {
  const cell = btn.closest('.price-cell');
  const val  = cell.querySelector('.price-input').value;
  if (val === '' || Number(val) < 0) { alert('Valid price daalo'); return; }
  inlineSave(btn, cell.dataset.id, { field: 'selling_price', value: val },
             d => refreshFinalPrice(btn.closest('td'), d));
}

function saveDiscount(btn) {
  const cell = btn.closest('.discount-cell');
  inlineSave(btn, cell.dataset.id, {
    field: 'discount',
    discount_type: cell.querySelector('.discount-type').value,
    value: cell.querySelector('.discount-input').value || 0
  }, d => refreshFinalPrice(btn.closest('td'), d));
}

function saveColors(btn) {
  const cell = btn.closest('.color-cell');
  const selected = [...cell.querySelectorAll('.color-check:checked')].map(c => c.value);
  inlineSave(btn, cell.dataset.id, { field: 'colors', value: selected });
}

tableBody.addEventListener('click', function (e) {
  const stockBtn = e.target.closest('.save-stock-btn');
  if (stockBtn) { saveStock(stockBtn); return; }

  const priceBtn = e.target.closest('.save-price-btn');
  if (priceBtn) { savePrice(priceBtn); return; }

  const discBtn = e.target.closest('.save-discount-btn');
  if (discBtn) { saveDiscount(discBtn); return; }

  const colorBtn = e.target.closest('.save-colors-btn');
  if (colorBtn) { saveColors(colorBtn); return; }

  const descBtn = e.target.closest('.edit-desc-btn');
  if (descBtn) { openDescModal(descBtn.dataset.id, descBtn.dataset.description || ''); return; }
});

tableBody.addEventListener('keydown', function (e) {
  if (e.key !== 'Enter') return;
  const t = e.target;
  let btn = null;
  if (t.classList.contains('stock-input'))    btn = t.closest('.stock-cell')?.querySelector('.save-stock-btn');
  if (t.classList.contains('price-input'))    btn = t.closest('.price-cell')?.querySelector('.save-price-btn');
  if (t.classList.contains('discount-input')) btn = t.closest('.discount-cell')?.querySelector('.save-discount-btn');
  if (btn) { e.preventDefault(); btn.click(); }
});

async function saveStock(btn) {
  const cell  = btn.closest('.stock-cell');
  const id    = cell.dataset.id;
  const input = cell.querySelector('.stock-input');
  const value = input.value;

  if (value === '' || Number(value) < 0) {
    alert('Valid stock quantity daalo');
    return;
  }

  inlineSave(btn, id, { field: 'stock_qty', value });
}

let descProductId = null;

function openDescModal(id, description) {
  descProductId = id;
  document.getElementById('descTextarea').value = description;
  document.getElementById('descModal').classList.remove('d-none');
}

function closeDescModal() {
  document.getElementById('descModal').classList.add('d-none');
  descProductId = null;
}

async function submitDescription() {
  if (!descProductId) return;
  const value = document.getElementById('descTextarea').value;

  try {
    const { ok, data } = await patchProduct(descProductId, { field: 'description', value });

    if (ok) {
      const btn = document.querySelector(`.edit-desc-btn[data-id="${descProductId}"]`);
      if (btn) btn.dataset.description = value;
      closeDescModal();
      alert(data.message);
    } else {
      alert(data.message || 'Description update failed');
    }
  } catch (err) {
    console.error(err);
    alert('Description save nahi hua. Console (F12) check karo.');
  }
}

/* ═══════════════════════════════════════════════════════
   HELPERS
═══════════════════════════════════════════════════════ */
function escHtml(str) {
  return String(str)
    .replace(/&/g,'&amp;').replace(/</g,'&lt;')
    .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function csrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

// Page load par sahi stat card highlight ho
syncStatActive();
</script>

@endsection