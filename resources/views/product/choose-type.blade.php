@extends('admin.app')

@section('content')
<style>
    .type-card {
        display: block; text-decoration: none; text-align: center; padding: 34px 10px;
        border-radius: 14px; background: #fff; border: 2px solid #e9ecef;
        transition: all .2s; color: #212529;
    }
    .type-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,.1); }
    .type-card i { font-size: 46px; display: block; margin-bottom: 10px; }
    .type-card h5 { margin: 0; font-weight: 700; }
    .type-card small { color: #6c757d; }
</style>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Kaunsa Product Add Karna Hai?</h5>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Back to Products</a>
    </div>

    <div class="row g-3">
        @foreach ($types as $key => $t)
            <div class="col-6 col-md-3">
                <a href="{{ route('products.typedCreate', $key) }}"
                   class="type-card" style="border-color: {{ $t['color'] }}55;">
                    <i class="bi {{ $t['icon'] }}" style="color: {{ $t['color'] }}"></i>
                    <h5>{{ $t['label'] }}</h5>
                    <small>Add {{ $t['label'] }} product</small>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
