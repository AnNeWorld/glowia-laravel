<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CustomerAccount;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentGatewaySetting;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Services\ShiprocketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CheckoutApiController extends Controller
{
    /* ---------------- helpers ---------------- */

    private function rzp(): array
    {
        $db = PaymentGatewaySetting::config('razorpay');

        if (!empty($db['key']) && !empty($db['secret'])) {
            return [
                'key'     => trim((string) $db['key']),
                'secret'  => trim((string) $db['secret']),
                'enabled' => (bool) ($db['enabled'] ?? false),
            ];
        }

        $key    = trim((string) config('services.razorpay.key'));
        $secret = trim((string) config('services.razorpay.secret'));

        return [
            'key'     => $key,
            'secret'  => $secret,
            'enabled' => $key !== '' && $secret !== '',
        ];
    }

    private function rzpHttp()
    {
        $c    = $this->rzp();
        $http = Http::withBasicAuth($c['key'], $c['secret'])->timeout(30);
        return app()->environment('local') ? $http->withoutVerifying() : $http;
    }

    private function unitPrice(Product $p): float
    {
        $sell = (float) $p->selling_price;
        $disc = (float) $p->discount_price;
        return ($disc > 0 && $disc < $sell) ? $disc : $sell;
    }

    private function rules(string $methods): array
    {
        return [
            'buy_now_product_id' => 'nullable|integer',
            'qty'                => 'nullable|integer|min:1|max:10',
            'address_id'         => 'nullable|integer',
            'full_name'          => 'required_without:address_id',
            'phone'              => 'required_without:address_id',
            'email'              => 'required|email',
            'pincode'            => 'required_without:address_id',
            'state'              => 'required_without:address_id',
            'city'               => 'required_without:address_id',
            'address'            => 'required_without:address_id',
            'payment_method'     => 'required|in:' . $methods,
        ];
    }

    private function fail(string $msg, int $code = 422)
    {
        return response()->json(['status' => false, 'success' => false, 'message' => $msg], $code);
    }

    /** Lines: buy-now ho to sirf ek product, warna app ka cart. Error ho to string return. */
    private function lines(Request $r)
    {
        $out = [];

        if ($r->filled('buy_now_product_id')) {
            $p = Product::find($r->buy_now_product_id);
            if (!$p) return 'Product not found';
            $out[] = ['product' => $p, 'qty' => max(1, min((int) $r->input('qty', 1), 10)), 'price' => $this->unitPrice($p)];
        } else {
            $cart = $r->user()
                ? Cart::with('items')->where('session_id', 'app-' . $r->user()->id)->first()
                : null;
            if (!$cart || $cart->items->isEmpty()) return 'Cart is empty';

            foreach ($cart->items as $it) {
                $p = Product::find($it->product_id);
                if ($p) $out[] = ['product' => $p, 'qty' => (int) $it->qty, 'price' => $this->unitPrice($p)];
            }
        }

        if (!$out) return 'Cart is empty';

        foreach ($out as $l) {
            $left = (int) $l['product']->stock_qty;
            $name = $l['product']->name;
            if ($left <= 0)          return "{$name} out of stock hai";
            if ($l['qty'] > $left)   return "{$name}: sirf {$left} piece available hai";
        }

        return $out;
    }

    private function subtotal(array $lines): float
    {
        return (float) collect($lines)->sum(fn ($l) => $l['price'] * $l['qty']);
    }

    private function address(Request $r): ?array
    {
        if ($r->filled('address_id') && $r->user()) {
            $a = CustomerAddress::where('customer_id', $r->user()->id)->find($r->address_id);
            return $a ? [
                'full_name' => $a->full_name, 'phone' => $a->phone, 'pincode' => $a->pincode,
                'state' => $a->state, 'city' => $a->city, 'address' => $a->address,
            ] : null;
        }

        if (!$r->filled('full_name') || !$r->filled('phone')) {
            return null;
        }

        return $r->only(['full_name', 'phone', 'pincode', 'state', 'city', 'address']);
    }

    private function resolveCustomer(Request $r, string $email, array $addr = []): CustomerAccount
    {
        if ($r->user() instanceof CustomerAccount) {
            return $r->user();
        }

        return CustomerAccount::firstOrCreate(
            ['email' => strtolower(trim($email))],
            [
                'full_name' => $addr['full_name'] ?? 'Glowia Customer',
                'name'      => $addr['full_name'] ?? 'Glowia Customer',
                'phone'     => $addr['phone'] ?? '',
                'pincode'   => $addr['pincode'] ?? '',
                'city'      => $addr['city'] ?? '',
                'state'     => $addr['state'] ?? '',
            ]
        );
    }

    private function showcaseLinesFromRequest(Request $r): array
    {
        $rawItems = $r->input('items');
        if (is_array($rawItems) && !empty($rawItems)) {
            $out = [];
            foreach ($rawItems as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $qty   = max(1, (int) ($item['quantity'] ?? $item['qty'] ?? 1));
                $price = max(0.0, (float) ($item['price'] ?? 0));
                $name  = trim((string) ($item['name'] ?? 'Glowia Jewellery')) ?: 'Glowia Jewellery';
                if ($price > 0) {
                    $out[] = [
                        'product'    => null,
                        'product_id' => 0,
                        'name'       => $name,
                        'image'      => $item['image'] ?? null,
                        'qty'        => $qty,
                        'price'      => $price,
                    ];
                }
            }
            if (!empty($out)) {
                return $out;
            }
        }

        $amount = round(max(0.0, (float) $r->input('amount', 0)), 2);
        if ($amount >= 1) {
            return [[
                'product'    => null,
                'product_id' => 0,
                'name'       => 'Glowia Jewels Order',
                'image'      => null,
                'qty'        => max(1, (int) $r->input('qty', 1)),
                'price'      => round($amount / max(1, (int) $r->input('qty', 1)), 2),
            ]];
        }

        return [];
    }

    /** Order + items + stock reduce, ek transaction me. Stock kam pada to RuntimeException. */
    private function shippingQuote(array $lines, string $pincode, string $method = 'ONLINE', ?int $courierId = null): array
    {
        $units = max(1, collect($lines)->sum(fn ($l) => (int) ($l['qty'] ?? 1)));
        $weight = max(ShiprocketService::DEFAULT_WEIGHT_KG, round($units * 0.25, 2));
        $subtotal = $this->subtotal($lines);

        return app(ShiprocketService::class)->calculateShippingCharge(
            $pincode,
            $weight,
            strtoupper($method) === 'COD',
            $subtotal,
            $courierId
        );
    }

    private function createOrder($customer, array $lines, array $addr, string $email, string $method, ?string $paidRef, float $shippingCharge = 0.0, ?int $courierId = null): Order
    {
        $subtotal   = $this->subtotal($lines);
        $grandTotal = round($subtotal + max(0.0, $shippingCharge), 2);

        return DB::transaction(function () use ($customer, $lines, $addr, $email, $method, $paidRef, $subtotal, $shippingCharge, $grandTotal, $courierId) {
            $order = Order::create([
                'customer_id'     => $customer->id,
                'first_name'      => $addr['full_name'],
                'last_name'       => '',
                'email'           => $email,
                'phone'           => $addr['phone'],
                'address_line_1'  => $addr['address'],
                'address_line_2'  => '',
                'city'            => $addr['city'],
                'state'           => $addr['state'],
                'country'         => 'India',
                'pincode'         => $addr['pincode'],
                'delivery_note'   => '',
                'payment_method'  => $method,
                'transaction_id'  => $paidRef ?? '',
                'subtotal'        => $subtotal,
                'shipping_charge' => round(max(0.0, $shippingCharge), 2),
                'discount'        => 0,
                'gst'             => 0,
                'total_amount'    => $grandTotal,
                'coupon_code'     => '',
                'order_status'    => 'pending',
                'payment_status'  => $method === 'ONLINE' ? 'paid' : 'pending',
                'shiprocket_courier_id' => $courierId,
            ]);

            $order->order_id = 'GJ-' . str_pad($order->id, 4, '0', STR_PAD_LEFT);
            $order->save();

            $hasDbProducts = false;
            foreach ($lines as $l) {
                $p = $l['product'] ?? null;
                if ($p) {
                    $hasDbProducts = true;
                }
                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $p ? $p->id : (int) ($l['product_id'] ?? 0),
                    'product_name'  => $p ? $p->name : (string) ($l['name'] ?? 'Glowia Jewellery'),
                    'product_image' => $p
                        ? (!empty($p->images) ? $p->images[0] : null)
                        : ($l['image'] ?? null),
                    'price'         => $l['price'],
                    'qty'           => $l['qty'],
                    'total_price'   => $l['price'] * $l['qty'],
                ]);
            }

            if ($hasDbProducts) {
                $order->reduceStock();
            }

            return $order;
        });
    }

    /** Order ke baad: mails + cart clear (buy-now me cart nahi chhuate) */
    private function finalize(Request $r, Order $order, string $email)
    {
        if ($order->order_status === 'confirmed' || ($order->payment_method === 'ONLINE' && $order->payment_status === 'paid')) {
            $courierId = $order->shiprocket_courier_id ? (int) $order->shiprocket_courier_id : null;
            app(ShiprocketService::class)->shipSafely($order, $courierId);
            $order->refresh();
        }

        // Mail blades me $cart->items use hota hai; OrderItem ke columns CartItem jaise hi hain
        $cart = (object) ['items' => OrderItem::where('order_id', $order->id)->get()];

        try {
            Mail::send('emails.customer-order', ['order' => $order, 'cart' => $cart],
                fn ($m) => $m->to($email)->subject('Your Order Has Been Placed'));
        } catch (\Throwable $e) {
            Log::error('Customer order mail failed: ' . $e->getMessage());
        }

        try {
            Mail::send('emails.admin-order', ['order' => $order, 'cart' => $cart],
                fn ($m) => $m->to('glowiajewels@gmail.com')->subject('New Order Received'));
        } catch (\Throwable $e) {
            Log::error('Admin order mail failed: ' . $e->getMessage());
        }

        if (!$r->filled('buy_now_product_id') && $r->user()) {
            $c = Cart::where('session_id', 'app-' . $r->user()->id)->first();
            if ($c) { $c->items()->delete(); $c->delete(); }
        }

        return response()->json([
            'status'          => true,
            'success'         => true,
            'message'         => 'Order placed successfully',
            'order_id'        => $order->order_id,
            'amount'          => number_format((float) $order->total_amount, 2),
            'shipping_charge' => (float) $order->shipping_charge,
            'payment'         => $order->payment_method,
            'tracking_number' => $order->tracking_number,
            'courier_partner' => $order->courier_partner,
        ]);
    }

    private function refund(string $paymentId, float $amount): bool
    {
        try {
            $res = $this->rzpHttp()->post("https://api.razorpay.com/v1/payments/{$paymentId}/refund", [
                'amount' => (int) round($amount * 100),
            ]);
            return $res->successful();
        } catch (\Throwable $e) {
            Log::error('Razorpay refund exception: ' . $e->getMessage());
            return false;
        }
    }

    /* ---------------- ENDPOINTS ---------------- */

    // GET /checkout/summary?buy_now_product_id=&qty=
    public function summary(Request $r)
    {
        $lines = $this->lines($r);
        if (is_string($lines)) return $this->fail($lines);

        $addresses = CustomerAddress::where('customer_id', $r->user()->id)
            ->orderByDesc('is_default')->latest()->get();

        $subtotal = round($this->subtotal($lines), 2);
        $pincode  = trim((string) ($r->query('pincode', '') ?: ($addresses->first()?->pincode ?? '')));
        $method   = strtoupper((string) $r->query('payment_method', 'ONLINE'));
        $shipping = $pincode !== ''
            ? $this->shippingQuote($lines, $pincode, $method, $r->filled('courier_id') ? (int) $r->query('courier_id') : null)
            : [
                'success'         => true,
                'enabled'         => app(ShiprocketService::class)->isEnabled(),
                'demo'            => app(ShiprocketService::class)->isDemoMode(),
                'serviceable'     => true,
                'shipping_charge' => 0.0,
                'estimated_days'  => null,
                'courier_id'      => null,
                'courier_name'    => null,
                'couriers'        => [],
            ];
        $shippingCharge = (float) ($shipping['shipping_charge'] ?? 0.0);

        return response()->json([
            'success'         => true,
            'items'           => collect($lines)->map(fn ($l) => [
                'product_id' => $l['product']->id,
                'name'       => $l['product']->name,
                'image'      => data_get($l['product'], 'image_urls.0'),
                'price'      => $l['price'],
                'quantity'   => $l['qty'],
                'line_total' => round($l['price'] * $l['qty'], 2),
            ])->values(),
            'subtotal'        => $subtotal,
            'shipping_charge' => $shippingCharge,
            'total'           => round($subtotal + $shippingCharge, 2),
            'shipping'        => $shipping,
            'addresses'       => $addresses,
            'email'           => $r->user()->email,
            'online_enabled'  => $this->rzp()['enabled'] && $this->rzp()['key'] !== '',
        ]);
    }

    // POST /checkout/place  (COD)
    public function place(Request $r)
    {
        $r->validate($this->rules('COD'));

        $lines = $this->lines($r);
        if (is_string($lines)) return $this->fail($lines);

        $addr = $this->address($r);
        if (!$addr) return $this->fail('Selected address not found');

        $courierId      = $r->filled('courier_id') ? (int) $r->input('courier_id') : null;
        $shipping       = $this->shippingQuote($lines, (string) ($addr['pincode'] ?? ''), 'COD', $courierId);
        $shippingCharge = (float) ($shipping['shipping_charge'] ?? 0.0);
        $selectedCourier = $shipping['courier_id'] ?? $courierId;

        try {
            $order = $this->createOrder($r->user(), $lines, $addr, $r->email, 'COD', null, $shippingCharge, $selectedCourier);
        } catch (\RuntimeException $e) {
            return $this->fail($e->getMessage());
        } catch (\Throwable $e) {
            Log::error('App order failed: ' . $e->getMessage());
            return $this->fail('Order place nahi ho paya, dobara try karo', 500);
        }

        return $this->finalize($r, $order, $r->email);
    }

    // POST /checkout/razorpay-order
    public function razorpayOrder(Request $r)
    {
        $r->validate($this->rules('ONLINE'));

        $cfg = $this->rzp();
        if (!$cfg['enabled'] || $cfg['key'] === '' || $cfg['secret'] === '') {
            return $this->fail('Online payment abhi available nahi hai, COD choose karo');
        }

        $addr = $this->address($r);
        if (!$addr) return $this->fail('Selected address not found');

        $customer   = $this->resolveCustomer($r, (string) $r->email, $addr);
        $isShowcase = false;
        $lines      = $this->lines($r);

        if (is_string($lines)) {
            $showcaseLines = $this->showcaseLinesFromRequest($r);
            if (empty($showcaseLines)) {
                return $this->fail($lines);
            }
            $lines      = $showcaseLines;
            $isShowcase = true;
        }

        $courierId       = $r->filled('courier_id') ? (int) $r->input('courier_id') : null;
        $shipping        = $this->shippingQuote($lines, (string) ($addr['pincode'] ?? ''), 'ONLINE', $courierId);
        $shippingCharge  = (float) ($shipping['shipping_charge'] ?? 0.0);
        $selectedCourier = $shipping['courier_id'] ?? $courierId;

        $subtotal   = $this->subtotal($lines);
        $grandTotal = round($subtotal + $shippingCharge, 2);
        $paise      = (int) round($grandTotal * 100);
        if ($paise < 100) return $this->fail('Invalid order amount');

        try {
            $res = $this->rzpHttp()->post('https://api.razorpay.com/v1/orders', [
                'amount'   => $paise,
                'currency' => 'INR',
                'receipt'  => 'GJ-' . substr(md5(uniqid('', true)), 0, 12),
                'notes'    => ['customer_id' => (string) $customer->id],
            ]);
        } catch (\Throwable $e) {
            return $this->fail('Razorpay connect error', 500);
        }

        if (!$res->successful()) {
            Log::error('Razorpay order failed', ['body' => $res->body()]);
            return $this->fail('Razorpay error: ' . ($res->json('error.description') ?? 'unknown'), 500);
        }

        $rzpOrderId = $res->json('id');

        Cache::put('rzp_app_' . $rzpOrderId, [
            'customer_id'     => $customer->id,
            'amount'          => $grandTotal,
            'shipping_charge' => $shippingCharge,
            'courier_id'      => $selectedCourier,
            'is_showcase'     => $isShowcase,
            'showcase_lines'  => $isShowcase ? $lines : [],
            'form'            => $r->only([
                'buy_now_product_id', 'qty', 'address_id', 'full_name', 'phone',
                'email', 'pincode', 'state', 'city', 'address', 'amount', 'items',
            ]),
        ], now()->addHours(3));

        return response()->json([
            'status'   => true,
            'key'      => $cfg['key'],
            'order_id' => $rzpOrderId,
            'amount'   => $paise,
            'email'    => $r->email,
            'contact'  => $addr['phone'] ?? $r->phone,
        ]);
    }

    // POST /checkout/razorpay-verify
    public function razorpayVerify(Request $r)
    {
        $r->validate([
            'rzp_order_id'   => 'required|string',
            'rzp_payment_id' => 'required|string',
            'rzp_signature'  => 'required|string',
        ]);

        $orderId = $r->rzp_order_id;
        $payId   = $r->rzp_payment_id;
        $pending = Cache::get('rzp_app_' . $orderId);

        if (!$pending || ($r->user() && (string) $pending['customer_id'] !== (string) $r->user()->id)) {
            return $this->fail('Payment verify nahi ho paya. Support se contact karo. Ref: ' . $orderId);
        }

        $expected = hash_hmac('sha256', $orderId . '|' . $payId, $this->rzp()['secret']);
        if (!hash_equals($expected, (string) $r->rzp_signature)) {
            Log::warning('Razorpay app signature mismatch', ['rzp_order' => $orderId]);
            return $this->fail('Payment verify nahi ho paya. Support se contact karo. Ref: ' . $orderId);
        }

        // Dobara verify (retry) par duplicate order nahi
        if ($existing = Order::where('transaction_id', $payId)->first()) {
            Cache::forget('rzp_app_' . $orderId);
            return response()->json(['status' => true, 'success' => true, 'message' => 'Order already placed', 'order_id' => $existing->order_id]);
        }

        // Form server me saved hai, client ka data trust nahi
        $r->merge($pending['form']);
        $email = (string) $pending['form']['email'];
        $addr  = $this->address($r);

        $customer = $r->user() instanceof CustomerAccount
            ? $r->user()
            : CustomerAccount::find($pending['customer_id']);
        if (!$customer) {
            $customer = $this->resolveCustomer($r, $email, $addr ?? []);
        }

        $lines = !empty($pending['is_showcase'])
            ? ($pending['showcase_lines'] ?? [])
            : $this->lines($r);

        $problem = is_string($lines)
            ? $lines
            : (empty($lines) ? 'Cart is empty' : (!$addr ? 'Selected address not found' : null));

        $shippingCharge  = (float) ($pending['shipping_charge'] ?? 0.0);
        $selectedCourier = isset($pending['courier_id']) ? (int) $pending['courier_id'] : null;

        if (!$problem && abs(round($this->subtotal($lines) + $shippingCharge, 2) - (float) $pending['amount']) >= 0.01) {
            $problem = 'Cart ka amount payment se match nahi hua.';
        }

        if (!$problem) {
            try {
                $order = $this->createOrder($customer, $lines, $addr, $email, 'ONLINE', $payId, $shippingCharge, $selectedCourier);
            } catch (\RuntimeException $e) {
                $problem = $e->getMessage();
            } catch (\Throwable $e) {
                Log::error('App paid order failed: ' . $e->getMessage());
                $problem = 'Order place nahi ho paya.';
            }
        }

        // Paisa kat gaya par order nahi bana -> auto refund
        if ($problem) {
            $problem .= $this->refund($payId, (float) $pending['amount'])
                ? ' Aapka payment refund kar diya gaya hai (5-7 working days).'
                : ' Aapka payment ho chuka hai (Ref: ' . $payId . '), refund ke liye support se contact karo.';
            Cache::forget('rzp_app_' . $orderId);
            return $this->fail($problem);
        }

        try {
            PaymentTransaction::updateOrCreate(
                ['gateway' => 'razorpay', 'gateway_order_id' => $orderId],
                [
                    'order_id' => $order->id, 'customer_id' => $customer->id,
                    'amount' => $order->total_amount, 'status' => 'charged',
                    'txn_id' => $payId, 'message' => 'Payment successful',
                ]
            );
        } catch (\Throwable $e) {
            Log::error('payment_transactions link failed: ' . $e->getMessage());
        }

        Cache::forget('rzp_app_' . $orderId);

        return $this->finalize($r, $order, $email);
    }
}