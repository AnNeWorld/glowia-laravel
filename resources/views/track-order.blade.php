<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Track Your Order - GlowiaJewels</title>
    <style>
        body { font-family: Arial, sans-serif; background: #faf7f2; margin: 0; }
        .box { max-width: 520px; margin: 40px auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        input { width: 100%; padding: 12px; margin: 10px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 6px; }
        button { width: 100%; padding: 12px; background: #b8860b; color: #fff; border: 0; border-radius: 6px; font-size: 16px; cursor: pointer; }
        .err { color: #c0392b; font-size: 14px; }
        .status { background: #f3f8f1; padding: 12px; border-radius: 6px; margin-top: 16px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Track Your Order</h2>

    <form method="POST" action="{{ route('track.order.search') }}">
        @csrf
        <input type="text" name="tracking_number" placeholder="Tracking number (e.g. EE123456789IN)"
               value="{{ old('tracking_number') }}" required>
        @error('tracking_number')
            <div class="err">{{ $message }}</div>
        @enderror
        <button type="submit">Track</button>
    </form>

    @isset($order)
        <div class="status">
            <p><strong>Order:</strong> #{{ $order->order_id }}</p>
            <p><strong>Tracking No:</strong> {{ $number }}</p>

            @if($tracking)
                <p><strong>Current Status:</strong> {{ $tracking['currentStatus'] ?? 'N/A' }}</p>
            @elseif($apiError)
                <p><strong>Last known status:</strong> {{ $order->tracking_status ?? $order->order_status }}</p>
                <p>Live tracking abhi available nahi hai. Aap India Post ki official site par bhi number daal kar dekh sakte ho.</p>
            @endif
        </div>
    @endisset
</div>
</body>
</html>