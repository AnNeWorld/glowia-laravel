@extends('admin.app')

@section('content')



<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-4 mb-4 rounded-4 text-white" style="background:#111;">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-box-seam me-2"></i>Order Details</h2>
            <div class="small text-white-50">Order ID : {{ $order->order_id }}</div>
        </div>
        <div>
            @php
                $badgeMap = [
                    'pending'    => 'danger',
                    'processing' => 'warning',
                    'confirmed'  => 'success',
                    'packed'     => 'info',
                    'shipped'    => 'info',
                    'delivered'  => 'success',
                    'cancelled'  => 'danger',
                ];
                $badgeColor = $badgeMap[strtolower($order->order_status)] ?? 'secondary';
            @endphp
            <span class="badge rounded-pill text-bg-{{ $badgeColor }} px-3 py-2 text-uppercase">
                {{ $order->order_status }}
            </span>
        </div>
    </div>

    {{-- INFO SECTION --}}
    <div class="row g-3 mb-4 align-items-stretch">

        {{-- CUSTOMER --}}
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 rounded-4 shadow-sm p-4">
                <div class="fw-bold fs-5 border-bottom pb-2 mb-3">
                    <i class="bi bi-person me-2"></i>Customer Information
                </div>

                <div class="mb-3">
                    <span class="d-block text-uppercase text-muted small">Full Name</span>
                    <strong>{{ $order->first_name }} {{ $order->last_name }}</strong>
                </div>

                <div class="mb-3">
                    <span class="d-block text-uppercase text-muted small">Phone Number</span>
                    <strong>{{ $order->phone }}</strong>
                </div>

                <div class="mb-3">
                    <span class="d-block text-uppercase text-muted small">Email Address</span>
                    <strong>{{ $order->email }}</strong>
                </div>

                <div class="mb-3">
                    <span class="d-block text-uppercase text-muted small">Address</span>
                    <strong>{{ $order->address_line_1 }}</strong>
                </div>

                <div class="mb-0">
                    <span class="d-block text-uppercase text-muted small">City / State</span>
                    <strong>{{ $order->city }}, {{ $order->state }}</strong>
                </div>
            </div>
        </div>

        {{-- PAYMENT --}}
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 rounded-4 shadow-sm p-4">
                <div class="fw-bold fs-5 border-bottom pb-2 mb-3">
                    <i class="bi bi-credit-card me-2"></i>Payment Information
                </div>

                <div class="mb-3">
                    <span class="d-block text-uppercase text-muted small">Payment Method</span>
                    <strong>{{ $order->payment_method }}</strong>
                </div>

                <div class="mb-3">
                    <span class="d-block text-uppercase text-muted small">Payment Status</span>
                    <strong>{{ $order->payment_status }}</strong>
                </div>

                <div class="mb-3">
                    <span class="d-block text-uppercase text-muted small">Transaction ID</span>
                    <strong>{{ $order->transaction_id ?? 'N/A' }}</strong>
                </div>

                <div class="mb-0">
                    <span class="d-block text-uppercase text-muted small">Coupon Code</span>
                    <strong>{{ $order->coupon_code ?? 'N/A' }}</strong>
                </div>
            </div>
        </div>

        {{-- TOTAL --}}
        <div class="col-lg-4">
            <div class="card h-100 rounded-4 shadow-sm p-4 text-white text-center d-flex flex-column justify-content-center" style="background:#111;">
                <h4 class="small text-white-50 text-uppercase mb-2"><i class="bi bi-cash-stack me-2"></i>Total Amount</h4>
                <h2 class="fw-bold display-6 mb-0" style="color:#f5c542;">₹{{ number_format($order->total_amount, 2) }}</h2>
            </div>
        </div>

    </div>

    {{-- PRODUCTS --}}
    <div class="card rounded-4 shadow-sm p-4">
        <h4 class="fw-bold mb-3"><i class="bi bi-bag-check me-2"></i>Ordered Products</h4>

        @foreach($order->items as $item)
        <div class="d-flex align-items-center justify-content-between gap-3 p-3 mb-3 border rounded-4 flex-wrap">

            <div class="d-flex align-items-center gap-3 flex-grow-1" style="min-width:0;">

                @if($item->product_image)
                    <img src="{{ asset($item->product_image) }}"
                         class="rounded-3 border flex-shrink-0"
                         style="width:72px;height:72px;object-fit:cover;"
                         alt="{{ $item->product_name }}"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="rounded-3 border bg-light text-secondary d-none align-items-center justify-content-center flex-shrink-0"
                         style="width:72px;height:72px;font-size:1.5rem;">
                        <i class="bi bi-gem"></i>
                    </div>
                @else
                    <div class="rounded-3 border bg-light text-secondary d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:72px;height:72px;font-size:1.5rem;">
                        <i class="bi bi-gem"></i>
                    </div>
                @endif

                <div style="min-width:0;">
                    <h5 class="fw-bold mb-1">{{ $item->product_name }}</h5>
                    <p class="d-flex gap-3 flex-wrap mb-0 small text-muted">
                        <span><i class="bi bi-hash"></i> Qty: {{ $item->qty }}</span>
                        <span><i class="bi bi-currency-rupee"></i> Unit: ₹{{ number_format($item->price,2) }}</span>
                    </p>
                </div>

            </div>

            <div class="text-end" style="min-width:110px;">
                <span class="d-block text-uppercase text-muted small">Item Total</span>
                <h6 class="fw-bold mb-0">₹{{ number_format($item->total_price,2) }}</h6>
            </div>

        </div>
        @endforeach

    </div>

</div>

@endsection