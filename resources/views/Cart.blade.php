@extends('layout.app')

@section('content')
<style>
    .qty-box { display: inline-flex; align-items: center; gap: 10px; }
    .qty-btn {
        width: 32px; height: 32px; border-radius: 50%;
        border: 1.5px solid #7a1f2b; background: #fff; color: #7a1f2b;
        font-weight: 700; line-height: 1; display: flex; align-items: center; justify-content: center;
        transition: all .2s;
    }
    .qty-btn:hover { background: #7a1f2b; color: #fff; }
    .qty-btn:disabled { opacity: .5; pointer-events: none; }
    .qty-num { min-width: 24px; text-align: center; font-weight: 600; }
</style>

@php
    $items = $cart ? $cart->items : collect();
@endphp

<div class="container py-5">

    <h2 class="mb-4">🛒 Shopping Cart</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($items->count() > 0)

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($items as $item)

                        @php
                            $img = $item->product_image;

                            if (!$img) {
                                $imgUrl = asset('images/placeholder.png');
                            } elseif (\Illuminate\Support\Str::startsWith($img, ['http://', 'https://'])) {
                                $imgUrl = $img;
                            } elseif (file_exists(public_path($img))) {
                                $imgUrl = asset($img);
                            } else {
                                $imgUrl = asset('storage/' . $img);
                            }
                        @endphp

                        <tr>

                            <td width="120">
                                <img src="{{ $imgUrl }}" width="80" class="rounded" alt="{{ $item->product_name }}">
                            </td>

                            <td>{{ $item->product_name }}</td>

                            <td>₹{{ number_format($item->price) }}</td>

                            <td>
                                <div class="qty-box">
                                    <button type="button" class="qty-btn js-minus" data-item="{{ $item->id }}">−</button>
                                    <span class="qty-num">{{ $item->qty }}</span>
                                    <button type="button" class="qty-btn js-plus" data-id="{{ $item->product_id }}">+</button>
                                </div>
                            </td>

                            <td>₹{{ number_format($item->total_price) }}</td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="text-end mt-3">
            <h4>Total: ₹{{ number_format($cart->total_amount) }}</h4>
        </div>

    @else

        <div class="alert alert-warning">
            Cart is Empty
        </div>

    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const addUrl      = "{{ route('cart.add') }}";
    const decreaseUrl = "{{ route('cart.decrease') }}";
    const csrf        = "{{ csrf_token() }}";

    async function updateCart(url, payload, btn) {
        btn.disabled = true;

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: JSON.stringify(payload)
            });

            const data = await res.json();

            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Something went wrong');
            }

            document.querySelectorAll('.cart-count').forEach(el => el.textContent = data.count);

            // Qty 0 hone par item hat jayega, totals bhi sahi ho jayenge
            window.location.reload();
        } catch (e) {
            alert(e.message || 'Could not update cart');
            btn.disabled = false;
        }
    }

    document.querySelectorAll('.js-minus').forEach(btn => {
        btn.addEventListener('click', function () {
            updateCart(decreaseUrl, { item_id: this.dataset.item }, this);
        });
    });

    document.querySelectorAll('.js-plus').forEach(btn => {
        btn.addEventListener('click', function () {
            updateCart(addUrl, { product_id: this.dataset.id, quantity: 1 }, this);
        });
    });
});
</script>
@endsection