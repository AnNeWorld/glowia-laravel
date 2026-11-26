@extends('layout.app')

@section('content')
<div class="container py-4">

    <div class="section-heading">
        <h2>All Offers</h2>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('offers') }}" class="row g-2 justify-content-center mb-4">
        <div class="col-12 col-md-4">
            <select name="category" class="form-select" onchange="this.form.submit()">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-4">
            <select name="sort" class="form-select" onchange="this.form.submit()">
                <option value="">Newest First</option>
                <option value="discount"   {{ request('sort') == 'discount' ? 'selected' : '' }}>Highest Discount</option>
                <option value="price_low"  {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
            </select>
        </div>
    </form>

    <div class="row g-3 g-md-4">
        @forelse($products as $product)
            @php
                $imgs = is_array($product->images) ? $product->images : json_decode($product->images, true);
                $img  = is_array($imgs) && count($imgs) ? $imgs[0] : (is_string($product->images) ? $product->images : null);
                $imgUrl = $img ? url('storage/' . $img) : 'https://via.placeholder.com/400x400?text=No+Image';

                $off = $product->selling_price > 0
                    ? round((($product->selling_price - $product->discount_price) / $product->selling_price) * 100)
                    : 0;
            @endphp

            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card h-100">

                    @if($off > 0)
                        <span class="position-absolute top-0 start-0 m-2 px-2 py-1 text-white"
                              style="background:#e24b4a;font-size:11px;font-weight:700;border-radius:20px;z-index:5;">
                            {{ $off }}% OFF
                        </span>
                    @endif

                    <div class="wishlist-icon">
                        <a href="{{ route('wishlist.add', $product->id) }}" class="wishlist-btn">
                            <i class="ti ti-heart"></i>
                        </a>
                    </div>

                    <a href="{{ route('product-view', $product->id) }}">
                        <img src="{{ $imgUrl }}" alt="{{ $product->name }}">
                    </a>

                    <div class="card-body">
                        <h6 class="card-title">{{ $product->name }}</h6>
                        <div class="price mt-1">
                            ₹{{ number_format($product->discount_price) }}
                            <small class="text-muted text-decoration-line-through ms-1">
                                ₹{{ number_format($product->selling_price) }}
                            </small>
                        </div>

                        <div class="card-btn-group">
                            <a href="{{ route('product-view', $product->id) }}" class="btn-view">View</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted mb-3">No offers are live right now. Please check back soon.</p>
                <a href="{{ route('home') }}" class="btn-cart d-inline-block" style="max-width:200px;">Continue Shopping</a>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $products->links() }}
    </div>

</div>
@endsection