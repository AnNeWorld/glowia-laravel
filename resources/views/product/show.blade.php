@extends('admin.app')

@section('content')

@php
    $imageList = [];
    if (!empty($product->images)) {
        $imageList = is_array($product->images) ? $product->images : [$product->images];
    }
    $mainImage = $imageList[0] ?? null;
@endphp

<style>
    .compact-table th, .compact-table td{ padding:3px 4px; font-size:12.5px; }
    .compact-label{ font-size:11px; letter-spacing:.04em; }
    .compact-card-body{ padding:14px 16px !important; }
</style>

<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <span class="text-uppercase compact-label fw-semibold text-warning-emphasis d-block">
                Product Certificate · #{{ $product->id }}
            </span>
            <h1 class="h5 fw-bold mb-0">{{ $product->name }}</h1>
        </div>
        <div>
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-dark">Edit</a>
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-dark">Back</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success py-2 small border-start border-4 border-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="compact-card-body">

            <div class="row g-3">

                {{-- LEFT: MEDIA (small, fixed) --}}
                <div class="col-lg-3">
                    <div class="border rounded position-relative p-1 bg-light">
                        @if($product->purity || $product->hallmark)
                            <div class="position-absolute top-0 end-0 translate-middle bg-dark border border-2 border-warning rounded-circle text-center d-flex flex-column justify-content-center align-items-center"
                                 style="width:56px;height:56px;z-index:2;">
                                <span class="text-white fw-bold" style="font-size:12px;">{{ $product->purity ?? '—' }}</span>
                                <span class="text-warning" style="font-size:6.5px;">
                                    {{ $product->hallmark ? 'HALLMARK' : 'PURITY' }}
                                </span>
                            </div>
                        @endif

                        @if($mainImage)
                            <img src="{{ asset('storage/' . $mainImage) }}"
                                 alt="{{ $product->name }}"
                                 class="img-fluid rounded w-100"
                                 style="aspect-ratio:1/1;object-fit:cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center border border-dashed rounded text-muted small"
                                 style="aspect-ratio:1/1;">
                                No Image
                            </div>
                        @endif
                    </div>

                    <div class="mt-2 d-flex gap-1 flex-wrap">
                        @if($product->status)
                            <span class="badge bg-success-subtle text-success-emphasis">Active</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger-emphasis">Inactive</span>
                        @endif
                        @if($product->is_featured)<span class="badge bg-warning-subtle text-dark">Featured</span>@endif
                        @if($product->is_trending)<span class="badge bg-dark">Trending</span>@endif
                    </div>
                    <span class="text-muted font-monospace d-block mt-1" style="font-size:11px;">/{{ $product->slug }}</span>

                    @if($product->video_url)
                        <a href="{{ $product->video_url }}" target="_blank" class="d-block small mt-2 text-truncate">
                            🎬 {{ $product->video_url }}
                        </a>
                    @endif
                </div>

                {{-- RIGHT: EVERYTHING IN A DENSE MULTI-COLUMN GRID --}}
                <div class="col-lg-9">

                    <div class="d-flex align-items-baseline gap-2 mb-2 pb-2 border-bottom">
                        <span class="fs-4 fw-bold">
                            ₹{{ number_format($product->discount_price ?? $product->selling_price ?? 0, 2) }}
                        </span>
                        @if($product->discount_price)
                            <span class="text-muted text-decoration-line-through small">
                                ₹{{ number_format($product->selling_price ?? 0, 2) }}
                            </span>
                        @endif
                    </div>

                    <div class="row g-2">

                        <div class="col-md-3">
                            <h6 class="text-uppercase text-warning-emphasis fw-bold compact-label mb-1">Identification</h6>
                            <table class="table compact-table table-borderless mb-0">
                                <tr><th class="text-muted fw-normal">Category</th><td class="text-end">{{ $product->category->name ?? '—' }}</td></tr>
                                <tr><th class="text-muted fw-normal">SKU</th><td class="text-end font-monospace">{{ $product->sku ?? '—' }}</td></tr>
                                <tr><th class="text-muted fw-normal">Barcode</th><td class="text-end font-monospace">{{ $product->barcode ?? '—' }}</td></tr>
                                <tr><th class="text-muted fw-normal">Brand</th><td class="text-end">{{ $product->brand ?? '—' }}</td></tr>
                                <tr><th class="text-muted fw-normal">HSN</th><td class="text-end font-monospace">{{ $product->hsn_code ?? '—' }}</td></tr>
                            </table>
                        </div>

                        <div class="col-md-3">
                            <h6 class="text-uppercase text-warning-emphasis fw-bold compact-label mb-1">Pricing</h6>
                            <table class="table compact-table table-borderless mb-0">
                                <tr><th class="text-muted fw-normal">Cost</th><td class="text-end">₹{{ number_format($product->cost_price ?? 0, 2) }}</td></tr>
                                <tr><th class="text-muted fw-normal">GST</th><td class="text-end">{{ $product->gst_percent ?? 0 }}%</td></tr>
                                <tr><th class="text-muted fw-normal">Making</th><td class="text-end">{{ $product->making_charge ?? '—' }} ({{ $product->making_charge_type ?? '—' }})</td></tr>
                            </table>

                            <h6 class="text-uppercase text-warning-emphasis fw-bold compact-label mb-1 mt-2">Stock</h6>
                            <table class="table compact-table table-borderless mb-0">
                                <tr><th class="text-muted fw-normal">Qty</th><td class="text-end">{{ $product->stock_qty ?? '—' }}</td></tr>
                                <tr><th class="text-muted fw-normal">Min Stock</th><td class="text-end">{{ $product->min_stock ?? '—' }}</td></tr>
                            </table>
                        </div>

                        <div class="col-md-3">
                            <h6 class="text-uppercase text-warning-emphasis fw-bold compact-label mb-1">Weight &amp; Metal</h6>
                            <table class="table compact-table table-borderless mb-0">
                                <tr><th class="text-muted fw-normal">Gross</th><td class="text-end">{{ $product->gross_weight ?? '—' }} g</td></tr>
                                <tr><th class="text-muted fw-normal">Net</th><td class="text-end">{{ $product->net_weight ?? '—' }} g</td></tr>
                                <tr><th class="text-muted fw-normal">Gold Wt</th><td class="text-end">{{ $product->gold_weight ?? '—' }} g</td></tr>
                                <tr><th class="text-muted fw-normal">Gold Rate</th><td class="text-end">₹{{ number_format($product->gold_rate ?? 0, 2) }}</td></tr>
                                <tr><th class="text-muted fw-normal">Purity</th><td class="text-end">{{ $product->purity ?? '—' }}</td></tr>
                                <tr><th class="text-muted fw-normal">Hallmark</th><td class="text-end">{{ $product->hallmark ?? '—' }}</td></tr>
                            </table>
                        </div>

                        <div class="col-md-3">
                            <h6 class="text-uppercase text-warning-emphasis fw-bold compact-label mb-1">Diamond &amp; Stone</h6>
                            <table class="table compact-table table-borderless mb-0">
                                <tr><th class="text-muted fw-normal">Diamond Wt</th><td class="text-end">{{ $product->diamond_weight ?? '—' }} ct</td></tr>
                                <tr><th class="text-muted fw-normal">Stone Wt</th><td class="text-end">{{ $product->stone_weight ?? '—' }} ct</td></tr>
                                <tr><th class="text-muted fw-normal">Clarity</th><td class="text-end">{{ $product->diamond_clarity ?? '—' }}</td></tr>
                                <tr><th class="text-muted fw-normal">Color</th><td class="text-end">{{ $product->diamond_color ?? '—' }}</td></tr>
                            </table>

                            <h6 class="text-uppercase text-warning-emphasis fw-bold compact-label mb-1 mt-2">SEO</h6>
                            <table class="table compact-table table-borderless mb-0">
                                <tr><th class="text-muted fw-normal">Title</th><td class="text-end text-truncate" style="max-width:90px;">{{ $product->meta_title ?? '—' }}</td></tr>
                            </table>
                        </div>

                        <div class="col-12">
                            <h6 class="text-uppercase text-warning-emphasis fw-bold compact-label mb-1 mt-1">Description</h6>
                            <p class="mb-1 small"><strong>Short:</strong> {{ $product->short_description ?? '—' }}</p>
                            <div class="small">{!! $product->description ?? '—' !!}</div>
                        </div>

                    </div>
                </div>
            </div>

            @if($related->count())
            <div class="mt-3 pt-2 border-top">
                <h6 class="text-uppercase text-warning-emphasis fw-bold compact-label mb-2">You May Also Like</h6>
                <div class="d-flex gap-2 overflow-auto pb-1">
                    @foreach($related as $rel)
                        @php
                            $relImages = !empty($rel->images) ? (is_array($rel->images) ? $rel->images : [$rel->images]) : [];
                            $relImage = $relImages[0] ?? null;
                        @endphp
                        <div class="card text-center flex-shrink-0" style="width:100px;">
                            @if($relImage)
                                <img src="{{ asset('storage/' . $relImage) }}"
                                     class="card-img-top"
                                     style="height:70px;object-fit:cover;"
                                     alt="{{ $rel->name }}">
                            @endif
                            <div class="card-body p-1">
                                <p class="card-text text-truncate mb-0" style="font-size:11px;">{{ $rel->name }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>

</div>
@endsection