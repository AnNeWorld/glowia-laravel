<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Product;
use App\Models\CustomerAddress;
use App\Models\PaymentGatewaySetting;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | GIFT BOX
    | Price sirf server decide karta hai (client ka amount trust nahi).
    | Checkbox name="gift_box" value="1" aaye to hi charge lagta hai.
    |--------------------------------------------------------------------------
    */

    const GIFT_BOX_PRICE = 50;

    private function giftCharge(Request $request): float
    {
        return $request->boolean('gift_box') ? (float) self::GIFT_BOX_PRICE : 0.0;
    }

    /*
    |--------------------------------------------------------------------------
    | RAZORPAY HELPERS
    | Pehle Admin > Payment Settings (DB) se key/secret li jaati hai.
    | DB me kuch save na ho to purana .env / config/services.php chalta rahega.
    |--------------------------------------------------------------------------
    */

    private ?array $rzpCfg = null;

    private function rzpConfig(): array
    {
        if ($this->rzpCfg === null) {

            $db = PaymentGatewaySetting::config('razorpay');

            if (!empty($db['key']) && !empty($db['secret'])) {
                $this->rzpCfg = [
                    'key'     => (string) $db['key'],
                    'secret'  => (string) $db['secret'],
                    'enabled' => (bool) ($db['enabled'] ?? false),
                    'mode'    => $db['mode'] ?? 'test',
                ];
            } else {
                $key    = trim((string) (config('services.razorpay.key') ?: env('RAZORPAY_KEY')));
                $secret = trim((string) (config('services.razorpay.secret') ?: env('RAZORPAY_SECRET')));

                $this->rzpCfg = [
                    'key'     => $key,
                    'secret'  => $secret,
                    'enabled' => $key !== '' && $secret !== '',
                    'mode'    => 'env',
                ];
            }
        }

        return $this->rzpCfg;
    }

    private function rzpKey(): string
    {
        return $this->rzpConfig()['key'];
    }

    private function rzpSecret(): string
    {
        return $this->rzpConfig()['secret'];
    }

    private function rzpEnabled(): bool
    {
        return $this->rzpConfig()['enabled'];
    }

    /** HDFC SmartGateway: Payment Settings me enabled + keys saved ho tabhi dikhega */
    private function sgEnabled(): bool
    {
        $c = PaymentGatewaySetting::config('smartgateway');

        return !empty($c['enabled'])
            && !empty($c['api_key'])
            && !empty($c['merchant_id'])
            && !empty($c['payment_page_client_id'])
            && !empty($c['base_url']);
    }

    private function rzpHttp()
    {
        $http = Http::withBasicAuth($this->rzpKey(), $this->rzpSecret())->timeout(30);

        // Local (XAMPP/WAMP) me SSL certificate error se bachne ke liye
        if (app()->environment('local')) {
            $http = $http->withoutVerifying();
        }

        return $http;
    }

    /*
    |--------------------------------------------------------------------------
    | UNIQUE ORDER NUMBER
    | Format : GJ + YYMMDD + - + 6 random chars   ->  GJ261114-7KQ3MX
    | - Date wala hissa order dhundhne me help karta hai
    | - Random hissa guess nahi hota (0/O, 1/I/L jaise confusing chars nahi)
    | - DB me check karke hi return hota hai, to duplicate nahi banega
    |--------------------------------------------------------------------------
    */

    private function generateOrderNumber(): string
    {
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $max      = strlen($alphabet) - 1;

        for ($try = 0; $try < 10; $try++) {

            $rand = '';
            for ($i = 0; $i < 6; $i++) {
                $rand .= $alphabet[random_int(0, $max)];
            }

            $number = 'GJ' . now()->format('ymd') . '-' . $rand;

            if (!Order::where('order_id', $number)->exists()) {
                return $number;
            }
        }

        // Bahut hi rare: 10 baar takraya, to lamba random token
        return 'GJ' . now()->format('ymd') . '-' . strtoupper(Str::random(10));
    }

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT PAGE
    |--------------------------------------------------------------------------
    */
    
    
    public function cartQty(Request $request)
{
    $request->validate([
        'item_id' => 'required|integer',
        'action'  => 'required|in:plus,minus',
    ]);

    $cart = Cart::where('session_id', session()->getId())->first();
    if (!$cart) {
        return response()->json(['status' => false, 'message' => 'Cart not found'], 404);
    }

    $item = $cart->items()->where('id', $request->item_id)->first();
    if (!$item) {
        return response()->json(['status' => false, 'message' => 'Item not found'], 404);
    }

    $removed   = false;
    $lineTotal = 0;
    $qty       = (int) $item->qty;

    if ($request->action === 'plus') {
        $product = Product::find($item->product_id);
        $stock   = $product ? (int) $product->stock_qty : 0;
        $max     = min($stock, 10);

        if ($qty + 1 > $max) {
            $msg = $stock <= 0 ? 'Ye product out of stock hai'
                 : ($stock < 10 ? "Sirf {$stock} piece available hai"
                                : 'Ek baar me maximum 10 piece le sakte ho');
            return response()->json(['status' => false, 'message' => $msg]);
        }

        $qty++;
    } else {
        $qty--;
    }

    if ($qty <= 0) {
        $item->delete();
        $removed = true;
        $qty = 0;
    } else {
        $item->qty         = $qty;
        $item->total_price = $item->price * $qty;
        $item->save();
        $lineTotal = (float) $item->total_price;
    }

    $items    = $cart->items()->get();
    $subtotal = (float) $items->sum('total_price');
    $count    = (int) $items->sum('qty');

    return response()->json([
        'status'     => true,
        'removed'    => $removed,
        'qty'        => $qty,
        'line_total' => $lineTotal,
        'subtotal'   => $subtotal,
        'count'      => $count,
    ]);
}
    
    

    public function index(Request $request)
    {
        $addresses = collect();

        if (session()->has('customer_id') && is_numeric(session('customer_id'))) {
            $addresses = CustomerAddress::where('customer_id', session('customer_id'))
                            ->orderByDesc('is_default')
                            ->latest()
                            ->get();
        }

        $stockIssues     = $this->getCartStockIssues();
        $razorpayEnabled = $this->rzpEnabled();
        $smartEnabled    = $this->sgEnabled();
        $onlineEnabled   = $razorpayEnabled || $smartEnabled;
        $giftPrice       = self::GIFT_BOX_PRICE;

        // SmartGateway se wapas aane par (payment success / fail)
        $sgOrder = $request->query('sg_order');
        if (!$sgOrder || !preg_match('/^[A-Za-z0-9_\-]+$/', (string) $sgOrder)) {
            $sgOrder = null;
        }

        $sgError = null;
        if ($request->filled('sg_fail')) {
            $sgError = Cache::pull('sg_msg_' . $request->query('sg_fail'));
        }

        return view('checkout', compact(
            'addresses', 'stockIssues', 'onlineEnabled',
            'razorpayEnabled', 'smartEnabled', 'sgOrder', 'sgError', 'giftPrice'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | STOCK CHECK (AJAX) - payment kholne se pehle call hota hai
    | Route: POST /checkout/stock-check -> checkout.stockCheck
    |--------------------------------------------------------------------------
    */

    public function stockCheck()
    {
        $issues = $this->getCartStockIssues();

        if (!empty($issues)) {
            return response()->json([
                'status'  => false,
                'message' => implode(', ', $issues),
                'issues'  => $issues,
            ], 422);
        }

        return response()->json(['status' => true]);
    }

    /*
    |--------------------------------------------------------------------------
    | RAZORPAY TEST (browser me kholo: /razorpay-test)
    | Route: GET /razorpay-test
    |--------------------------------------------------------------------------
    */

    public function razorpayTest()
    {
        try {
            $res = $this->rzpHttp()->post('https://api.razorpay.com/v1/orders', [
                'amount'   => 10000,
                'currency' => 'INR',
                'receipt'  => 'TEST-' . time(),
            ]);

            return response()->json([
                'mode'          => $this->rzpConfig()['mode'],
                'enabled'       => $this->rzpEnabled(),
                'key_loaded'    => $this->rzpKey() !== '',
                'key_prefix'    => substr($this->rzpKey(), 0, 12),
                'secret_loaded' => $this->rzpSecret() !== '',
                'status'        => $res->status(),
                'body'          => $res->json() ?? $res->body(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'key_loaded'    => $this->rzpKey() !== '',
                'secret_loaded' => $this->rzpSecret() !== '',
                'exception'     => $e->getMessage(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | RAZORPAY: ORDER CREATE (AJAX)
    | Route: POST /razorpay/create-order -> razorpay.create
    |--------------------------------------------------------------------------
    */

    public function razorpayCreate(Request $request)
    {
        $customerId = session('customer_id');

        if (!$customerId) {
            return $this->deny($request, 'Please login first', 401);
        }

        // Admin ne Razorpay band kiya ho to online payment allow nahi
        if (!$this->rzpEnabled()) {
            return $this->deny($request, 'Online payment abhi available nahi hai, COD choose karo');
        }

        try {
            $request->validate($this->orderRules());
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->validator->errors()->first(),
                'errors'  => $e->errors(),
            ], 422);
        }

        $issues = $this->getCartStockIssues();
        if (!empty($issues)) {
            return $this->deny($request, implode(', ', $issues));
        }

        $cart = Cart::with('items')->where('session_id', session()->getId())->first();

        if (!$cart || $cart->items->count() == 0) {
            return $this->deny($request, 'Cart is empty');
        }

        // Amount hamesha server se, client ka amount trust nahi
        // payable = cart items + gift box (agar select kiya ho)
        $cartTotal = (float) $cart->items->sum('total_price');
        $giftFee   = $this->giftCharge($request);
        $subtotal  = $cartTotal + $giftFee;
        $paise     = (int) round($subtotal * 100);

        if ($paise < 100) {
            return $this->deny($request, 'Invalid order amount');
        }

        if ($this->rzpKey() === '' || $this->rzpSecret() === '') {
            Log::error('Razorpay key/secret load nahi hui');
            return $this->deny($request, 'Razorpay key/secret set nahi hai (Admin > Payment Settings check karo)', 500);
        }

        try {
            $res = $this->rzpHttp()->post('https://api.razorpay.com/v1/orders', [
                'amount'   => $paise,
                'currency' => 'INR',
                'receipt'  => 'GJ-' . substr(md5(uniqid('', true)), 0, 12),
                'notes'    => ['customer_id' => (string) $customerId],
            ]);
        } catch (\Throwable $e) {
            Log::error('Razorpay order create exception: ' . $e->getMessage());
            return $this->deny($request, 'Razorpay connect error: ' . $e->getMessage(), 500);
        }

        if (!$res->successful()) {
            Log::error('Razorpay order create failed', ['status' => $res->status(), 'body' => $res->body()]);
            return $this->deny(
                $request,
                'Razorpay error: ' . ($res->json('error.description') ?? $res->body()),
                500
            );
        }

        $rzpOrderId = $res->json('id');

        // Checkout form server me save (payment ke baad isi se order banega)
        // gift_box bhi isi form me save ho jata hai
        $form = $request->except(['_token', 'rzp_order_id', 'rzp_payment_id', 'rzp_signature']);

        Cache::put('rzp_order_' . $rzpOrderId, [
            'customer_id' => $customerId,
            'amount'      => $subtotal,   // gift ke saath ka total
            'form'        => $form,
        ], now()->addHours(3));

        // Razorpay popup me prefill ke liye phone
        $contact = $request->phone;
        if (!$contact && $request->filled('address_id')) {
            $contact = optional(
                CustomerAddress::where('customer_id', $customerId)->find($request->address_id)
            )->phone;
        }

        return response()->json([
            'status'   => true,
            'key'      => $this->rzpKey(),
            'order_id' => $rzpOrderId,
            'amount'   => $paise,
            'email'    => $request->email,
            'contact'  => $contact,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | PLACE ORDER
    | COD   : seedha order
    | ONLINE: sirf verified Razorpay payment (signature) ke baad
    |--------------------------------------------------------------------------
    */

    public function placeOrder(Request $request)
    {
        $customerId = session('customer_id');

        /* ---------------- ONLINE PAYMENT VERIFICATION ---------------- */

        $paid       = null;
        $paidRef    = null;
        $rzpOrderId = null;
        $sgOrderId  = null;

        if ($request->filled('rzp_order_id')) {

            $rzpOrderId   = (string) $request->input('rzp_order_id');
            $rzpPaymentId = (string) $request->input('rzp_payment_id');
            $rzpSignature = (string) $request->input('rzp_signature');

            $pending = Cache::get('rzp_order_' . $rzpOrderId);

            if (!$pending || (string) $pending['customer_id'] !== (string) $customerId) {
                Log::warning('Razorpay pending cache missing', ['rzp_order' => $rzpOrderId, 'cache_driver' => config('cache.default')]);
                return $this->deny($request, 'Payment verify nahi ho paya. Support se contact karo. Ref: ' . $rzpOrderId);
            }

            // Signature settings wali secret se verify hota hai
            $expected = hash_hmac(
                'sha256',
                $rzpOrderId . '|' . $rzpPaymentId,
                $this->rzpSecret()
            );

            if (!hash_equals($expected, $rzpSignature)) {
                Log::warning('Razorpay signature mismatch', ['rzp_order' => $rzpOrderId]);
                return $this->deny($request, 'Payment verify nahi ho paya. Support se contact karo. Ref: ' . $rzpOrderId);
            }

            $paid    = $pending;
            $paidRef = $rzpPaymentId;

            // Same payment se dobara order nahi banana
            $existing = Order::where('transaction_id', $paidRef)->first();

            if ($existing) {
                Cache::forget('rzp_order_' . $rzpOrderId);

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'status'       => true,
                        'message'      => 'Order already placed',
                        'order_id'     => $existing->order_id,
                        'amount'       => number_format((float) $existing->total_amount, 2),
                        'payment'      => $existing->payment_method,
                        'redirect_url' => route('my.orders'),
                    ]);
                }
                return redirect()->route('my.orders');
            }

            // Checkout form server me saved hai (gift_box bhi), client ka data trust nahi
            $request->merge($paid['form']);
            $request->merge(['payment_method' => 'ONLINE']);

        } elseif ($request->filled('sg_order')) {

            // HDFC SmartGateway: payment SmartGatewayController::handleReturn me
            // server-to-server verify ho chuka hai (cache 'sg_paid_*')
            $sgOrderId = (string) $request->input('sg_order');

            if (!preg_match('/^[A-Za-z0-9_\-]+$/', $sgOrderId)) {
                return $this->deny($request, 'Invalid payment reference');
            }

            $pending = Cache::get('sg_paid_' . $sgOrderId);

            if (!$pending || (string) $pending['customer_id'] !== (string) $customerId) {
                Log::warning('SmartGateway paid cache missing', ['sg_order' => $sgOrderId]);
                return $this->deny($request, 'Payment verify nahi ho paya. Support se contact karo. Ref: ' . $sgOrderId);
            }

            $paid    = $pending;
            $paidRef = (string) ($pending['payment_id'] ?? $sgOrderId);

            // Same payment se dobara order nahi banana (page refresh)
            $existing = Order::where('transaction_id', $paidRef)->first();

            if ($existing) {
                Cache::forget('sg_paid_' . $sgOrderId);

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'status'       => true,
                        'message'      => 'Order already placed',
                        'order_id'     => $existing->order_id,
                        'amount'       => number_format((float) $existing->total_amount, 2),
                        'payment'      => $existing->payment_method,
                        'redirect_url' => route('my.orders'),
                    ]);
                }
                return redirect()->route('my.orders');
            }

            // Checkout form server me saved hai (gift_box bhi), client ka data trust nahi
            $request->merge($paid['form']);
            $request->merge(['payment_method' => 'ONLINE']);

        } elseif ($request->input('payment_method') === 'ONLINE') {

            // Bina verified payment ke ONLINE order allow nahi
            return $this->deny($request, 'Online payment complete nahi hua. Dobara try karo.');
        }

        /* ---------------- VALIDATION ---------------- */

        try {

            $request->validate($this->orderRules());

        } catch (ValidationException $e) {

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status'  => false,
                    'message' => $e->validator->errors()->first(),
                    'errors'  => $e->errors(),
                ], 422);
            }

            throw $e;
        }

        /* ---------------- RESOLVE DELIVERY ADDRESS ---------------- */

        $deliveryAddress = [
            'full_name' => $request->full_name,
            'phone'     => $request->phone,
            'pincode'   => $request->pincode,
            'state'     => $request->state,
            'city'      => $request->city,
            'address'   => $request->address,
        ];

        $saveNewAddress = false;

        if ($request->filled('address_id')) {

            $savedAddress = CustomerAddress::where('customer_id', $customerId)
                                ->find($request->address_id);

            if (!$savedAddress) {
                return $this->deny($request, 'Selected address not found');
            }

            $deliveryAddress = [
                'full_name' => $savedAddress->full_name,
                'phone'     => $savedAddress->phone,
                'pincode'   => $savedAddress->pincode,
                'state'     => $savedAddress->state,
                'city'      => $savedAddress->city,
                'address'   => $savedAddress->address,
            ];

        } elseif ($customerId && $request->boolean('save_address')) {
            // Address order SUCCESS hone ke baad save hoga (neeche)
            $saveNewAddress = true;
        }

        /* ---------------- GET CART ---------------- */

        $cart = Cart::with('items')
                    ->where('session_id', session()->getId())
                    ->first();

        if (!$cart || $cart->items->count() == 0) {
            return $this->deny($request, 'Cart is empty');
        }

        // subtotal   = sirf items ka total
        // giftFee    = gift box (0 ya 50)
        // grandTotal = final payable
        $subtotal   = (float) $cart->items->sum('total_price');
        $giftFee    = $this->giftCharge($request);
        $grandTotal = $subtotal + $giftFee;

        // Paid amount aur (cart + gift) amount match hona chahiye
        if ($paid && abs($grandTotal - (float) $paid['amount']) >= 0.01) {
            Log::warning('Paid amount mismatch', [
                'rzp_order' => $rzpOrderId,
                'sg_order'  => $sgOrderId,
                'paid'      => $paid['amount'],
                'cart'      => $grandTotal,
            ]);
            return $this->deny($request, 'Cart ka amount payment se match nahi hua. Support se contact karo. Ref: ' . ($rzpOrderId ?? $sgOrderId));
        }

        /* ---------------- CREATE ORDER + REDUCE STOCK (ek transaction me) ---------------- */

        try {

            $order = DB::transaction(function () use ($request, $customerId, $deliveryAddress, $cart, $subtotal, $paidRef, $giftFee, $grandTotal) {

                $order = Order::create([
                    'customer_id'     => $customerId,
                    'first_name'      => $deliveryAddress['full_name'],
                    'last_name'       => '',
                    'email'           => $request->email,
                    'phone'           => $deliveryAddress['phone'],
                    'address_line_1'  => $deliveryAddress['address'],
                    'address_line_2'  => '',
                    'city'            => $deliveryAddress['city'],
                    'state'           => $deliveryAddress['state'],
                    'country'         => 'India',
                    'pincode'         => $deliveryAddress['pincode'],
                    'delivery_note'   => $giftFee > 0 ? 'Gift Box requested' : '',
                    'payment_method'  => $request->payment_method,
                    'transaction_id'  => $paidRef ?? '',
                    'subtotal'        => $subtotal,
                    'shipping_charge' => 0,
                    'gift_charge'     => $giftFee,
                    'discount'        => 0,
                    'gst'             => 0,
                    'total_amount'    => $grandTotal,
                    'coupon_code'     => '',
                    'order_status'    => 'pending',
                    'payment_status'  => $request->payment_method == 'ONLINE' ? 'paid' : 'pending',
                ]);

                // Unique order number (GJ261114-7KQ3MX)
                $order->order_id = $this->generateOrderNumber();
                $order->save();

                foreach ($cart->items as $item) {
                    OrderItem::create([
                        'order_id'      => $order->id,
                        'product_id'    => $item->product_id,
                        'product_name'  => $item->product_name,
                        'product_image' => $item->product_image,
                        'price'         => $item->price,
                        'qty'           => $item->qty,
                        'total_price'   => $item->total_price,
                    ]);
                }

                // Stock check + kam karna. Stock kam hua to exception -> poora order rollback
                $order->reduceStock();

                return $order;
            });

        } catch (\RuntimeException $e) {

            $message = $e->getMessage();

            // Paisa kat chuka hai par stock nahi mila -> auto refund (gift ke saath poora amount)
            if ($paidRef && $rzpOrderId) {
                if ($this->refundPayment($paidRef, (float) $paid['amount'])) {
                    Cache::forget('rzp_order_' . $rzpOrderId);
                    $message .= ' Aapka payment refund kar diya gaya hai (5-7 working days me account me aayega).';
                } else {
                    $message .= ' Aapka payment ho chuka hai (Ref: ' . $paidRef . '), refund ke liye support se contact karo.';
                }
            } elseif ($paidRef && $sgOrderId) {
                // SmartGateway ka auto-refund abhi nahi, admin HDFC dashboard se refund karega
                Cache::forget('sg_paid_' . $sgOrderId);
                $message .= ' Aapka payment ho chuka hai (Ref: ' . $paidRef . '), refund ke liye support se contact karo.';
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status'       => false,
                    'message'      => $message,
                    'out_of_stock' => true,
                ], 422);
            }

            return back()->with('error', $message);

        } catch (\Throwable $e) {

            Log::error('Order placement failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

            return $this->deny($request, 'Order place nahi ho paya, dobara try karo', 500);
        }

        // Payment record ko order se jodo (DB me transaction history)
        try {
            if ($sgOrderId) {
                PaymentTransaction::where('gateway', 'smartgateway')
                    ->where('gateway_order_id', $sgOrderId)
                    ->update(['order_id' => $order->id]);
            } elseif ($rzpOrderId) {
                PaymentTransaction::updateOrCreate(
                    ['gateway' => 'razorpay', 'gateway_order_id' => $rzpOrderId],
                    [
                        'order_id'    => $order->id,
                        'customer_id' => $customerId,
                        'amount'      => $grandTotal,
                        'status'      => 'charged',
                        'txn_id'      => $paidRef,
                        'message'     => 'Payment successful',
                    ]
                );
            }
        } catch (\Throwable $e) {
            Log::error('payment_transactions link failed: ' . $e->getMessage());
        }

        // Order ban gaya -> paid token use ho chuka
        if ($rzpOrderId) {
            Cache::forget('rzp_order_' . $rzpOrderId);
        }
        if ($sgOrderId) {
            Cache::forget('sg_paid_' . $sgOrderId);
        }

        /* ---------------- SAVE NEW ADDRESS (order success ke baad) ---------------- */

        if ($saveNewAddress) {
            $isFirstAddress = CustomerAddress::where('customer_id', $customerId)->count() === 0;

            CustomerAddress::create([
                'customer_id' => $customerId,
                'label'       => 'Home',
                'full_name'   => $deliveryAddress['full_name'],
                'phone'       => $deliveryAddress['phone'],
                'address'     => $deliveryAddress['address'],
                'city'        => $deliveryAddress['city'],
                'state'       => $deliveryAddress['state'],
                'pincode'     => $deliveryAddress['pincode'],
                'is_default'  => $isFirstAddress,
            ]);
        }

        /* ---------------- CUSTOMER MAIL ---------------- */

        try {

            Mail::send('emails.customer-order', [
                'order' => $order,
                'cart'  => $cart
            ], function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Your Order Has Been Placed');
            });

        } catch (\Throwable $e) {
            Log::error('Customer order mail failed: ' . $e->getMessage());
        }

        /* ---------------- ADMIN MAIL ---------------- */

        try {

            Mail::send('emails.admin-order', [
                'order' => $order,
                'cart'  => $cart
            ], function ($message) {
                $message->to('glowiajewels@gmail.com')
                        ->subject('New Order Received');
            });

        } catch (\Throwable $e) {
            Log::error('Admin order mail failed: ' . $e->getMessage());
        }

        /* ---------------- CLEAR CART ---------------- */

        $cart->items()->delete();
        $cart->delete();

        /* ---------------- RESPONSE ---------------- */

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'       => true,
                'message'      => 'Order placed successfully',
                'order_id'     => $order->order_id,
                'amount'       => number_format((float) $order->total_amount, 2),
                'payment'      => $order->payment_method,
                'redirect_url' => route('my.orders'),
            ]);
        }

        return redirect()->route('my.orders')
                        ->with('success', 'Order placed successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    private function orderRules(): array
    {
        return [
            'address_id'     => 'nullable|integer',
            'full_name'      => 'required_without:address_id',
            'phone'          => 'required_without:address_id',
            'email'          => 'required|email',
            'pincode'        => 'required_without:address_id',
            'state'          => 'required_without:address_id',
            'city'           => 'required_without:address_id',
            'address'        => 'required_without:address_id',
            'payment_method' => 'required|in:COD,ONLINE',
            'gift_box'       => 'nullable|boolean',
        ];
    }

    /** Razorpay refund (full amount) */
    private function refundPayment(string $paymentId, float $amount): bool
    {
        try {
            $res = $this->rzpHttp()
                ->post("https://api.razorpay.com/v1/payments/{$paymentId}/refund", [
                    'amount' => (int) round($amount * 100),
                ]);

            if (!$res->successful()) {
                Log::error('Razorpay refund failed', ['payment' => $paymentId, 'body' => $res->body()]);
            }

            return $res->successful();

        } catch (\Throwable $e) {
            Log::error('Razorpay refund exception: ' . $e->getMessage());
            return false;
        }
    }

    private function deny(Request $request, string $message, int $code = 422)
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => false,
                'message' => $message,
            ], $code);
        }

        return back()->with('error', $message);
    }

    /** cart me kaunse items out of stock / kam stock hain */
    private function getCartStockIssues(): array
    {
        $cart = Cart::with('items')
                    ->where('session_id', session()->getId())
                    ->first();

        if (!$cart) {
            return [];
        }

        $issues = [];

        foreach ($cart->items as $item) {
            $product = Product::find($item->product_id);
            $name    = $product->name ?? $item->product_name;
            $left    = $product ? (int) $product->stock_qty : 0;

            if ($left <= 0) {
                $issues[] = "{$name} out of stock hai";
            } elseif ($item->qty > $left) {
                $issues[] = "{$name}: sirf {$left} piece available hai";
            }
        }

        return $issues;
    }
}