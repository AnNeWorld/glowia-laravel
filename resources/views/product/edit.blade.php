@extends('admin.app')
@section('content')

<style>
    .sx-page .card { border: 1px solid #dee2e6; border-radius: 10px; box-shadow: none; }
    .sx-page .card-header { background: #f8f9fa; font-weight: 600; font-size: 13px; padding: 8px 14px; }
    .sx-page .card-body { padding: 12px 14px; }
    .sx-page label.sx-label { font-size: 12px; font-weight: 600; color: #495057; margin-bottom: 2px; }
    .sx-page .form-control,
    .sx-page .form-select { font-size: 13px; padding: 5px 10px; box-shadow: none; }
    .sx-page .form-control:focus,
    .sx-page .form-select:focus { border-color: #6c757d; box-shadow: none; }
    .sx-page textarea.form-control { resize: none; }
    .sx-images-box { max-height: calc(100vh - 230px); overflow-y: auto; }
    .sx-page .form-check-input:checked { background-color: #212529; border-color: #212529; }
</style>

@php
    $existingImages = [];
    if (!empty($product->images) && is_array($product->images)) {
        $existingImages = array_values($product->images);
    } elseif (!empty($product->images) && is_string($product->images)) {
        $existingImages = [$product->images];
    }
@endphp

<div class="container-fluid sx-page py-2 px-3">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h5 class="mb-0 fw-bold">Edit Product</h5>
            <span class="text-muted small">
                {{ $product->name }} &middot; SKU: {{ $product->sku ?? 'N/A' }} &middot; #{{ $product->id }}
            </span>
            <span class="badge {{ $product->status == 1 ? 'bg-success' : 'bg-secondary' }}">
                {{ $product->status == 1 ? 'Active' : 'Inactive' }}
            </span>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 mb-2 small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data"
          id="editProductForm">
        @csrf
        @method('PUT')

        <div class="row g-2">

            {{-- Column 1: Basic Info --}}
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">Basic Information</div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="sx-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $product->name) }}"
                                   placeholder="e.g. 22K Gold Necklace Set" required>
                            @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="mb-2">
                            <label class="sx-label">Brand</label>
                            <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror"
                                   value="{{ old('brand', $product->brand) }}"
                                   placeholder="e.g. Tanishq, Mia, CaratLane">
                            @error('brand')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="mb-2">
                            <label class="sx-label">Short Description</label>
                            <textarea name="short_description" rows="2"
                                      class="form-control @error('short_description') is-invalid @enderror"
                                      placeholder="Brief product summary...">{{ old('short_description', $product->short_description) }}</textarea>
                            @error('short_description')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div>
                            <label class="sx-label">Description</label>
                            <textarea name="description" rows="5"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Full product description">{{ old('description', $product->description) }}</textarea>
                            @error('description')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Column 2: Pricing, Status, Toggles --}}
            <div class="col-lg-3">
                <div class="card h-100">
                    <div class="card-header">Pricing, Stock & Status</div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="sx-label">Selling Price (₹)</label>
                            <input type="number" step="0.01" name="selling_price"
                                   class="form-control @error('selling_price') is-invalid @enderror"
                                   value="{{ old('selling_price', $product->selling_price) }}" placeholder="0.00">
                            @error('selling_price')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="mb-2">
                            <label class="sx-label">Discount Price (₹)</label>
                            <input type="number" step="0.01" name="discount_price"
                                   class="form-control @error('discount_price') is-invalid @enderror"
                                   value="{{ old('discount_price', $product->discount_price) }}" placeholder="0.00">
                            @error('discount_price')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="mb-2">
                            <label class="sx-label">Stock Quantity</label>
                            <input type="number" name="stock_qty"
                                   class="form-control @error('stock_qty') is-invalid @enderror"
                                   value="{{ old('stock_qty', $product->stock_qty) }}" placeholder="0">
                            @error('stock_qty')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="sx-label">Status</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="1" {{ old('status', $product->status) == 1 ? 'selected' : '' }}>Active (Visible)</option>
                                <option value="0" {{ old('status', $product->status) == 0 ? 'selected' : '' }}>Inactive (Hidden)</option>
                            </select>
                            @error('status')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured"
                                   {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="is_featured">Featured Product</label>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_trending" name="is_trending"
                                   {{ old('is_trending', $product->is_trending) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="is_trending">Trending Product</label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Column 3: Images --}}
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header">Product Images</div>
                    <div class="card-body">
                        <div class="sx-images-box">
                            @include('product._image_sorter', [
                                'existing' => $existingImages,
                                'imgBase'  => asset('storage') . '/',
                            ])
                        </div>

                        @error('images')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                        @error('images.*')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                    </div>
                </div>
            </div>

        </div>

        {{-- Action Bar --}}
        <div class="d-flex align-items-center flex-wrap gap-2 mt-2">
            <button type="submit" class="btn btn-dark btn-sm px-4">
                <i class="bi bi-check-circle"></i> Update Product
            </button>
            <button type="reset" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </button>
            <button type="submit" form="deleteProductForm" class="btn btn-outline-danger btn-sm ms-auto"
                    onclick="return confirm('Are you sure you want to permanently delete this product?')">
                <i class="bi bi-trash3"></i> Delete Product
            </button>
        </div>

    </form>

    <form id="deleteProductForm" action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

</div>

@endsection