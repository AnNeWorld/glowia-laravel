<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Cart;
use App\Models\Product;
use App\Models\CustomerAddress;

class RazorpayController extends Controller
{
    private function key()    { return env('RAZORPAY_KEY')    ?: config('services.razorpay.key'); }
    private function secret() { return env('RAZORPAY_SECRET') ?: config('services.razorpay.secret'); }

    private function http()
    {
        $h = Http::withBasicAuth((string) $this->key(), (string) $this->secret())->timeout(30);
        // Local (XAMPP/Windows) me SSL certificate error se bachne ke liye
        if (app()->environment('local')) {
            $h = $h->withoutVerifying();
        }
        return $h;
    }

    /* Browser me kholo: /razorpay-test  -> exact error dikhayega */
    public function test()
    {
        try {
            $res = $this->http()->post('https://api.razorpay.com/v1/orders', [
                'amount' => 10000, 'currency' => 'INR', 'receipt' => 'TEST-' . time(),
            ]);

            return response()->json([
                'key_loaded'    => (bool) $this->key(),
                'key_prefix'    => substr((string) $this->key(), 0, 12),
                'secret_loaded' => (bool) $this->secret(),
                'status'        => $res->status(),
                'body'          => $res->json() ?? $res->body(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'key_loaded'    => (bool) $this->key(),
                'secret_loaded' => (bool) $this->secret(),
                'exception'     => $e->getMessage(),
            ]);
        }
    }

    /* Route: POST /razorpay/create-order  (name: razorpay.create) */
    public function create(Request $request)
    {
        $customerId = session('customer_id');
        if (!$customerId) {
            return $this->fail('Please login first', 401);
        }

        $request->validate([
            'address_id'     => 'nullable|integer',
            'full_name'      => 'required_without:address_id',
            'phone'          => 'required_without:address_id',
            'email'          => 'required|email',
            'pincode'        => 'required_without:address_id',
            'state'          => 'required_without:address_id',
            'city'           => 'required_without:address_id',
            'address'        => 'required_without:address_id',
            'payment_method' => 'required|in:COD,ONLINE',
        ]);

        $cart = Cart::with('items')->where('session_id', session()->getId())->first();
        if (!$cart || $cart->items->count() == 0) {
            return $this->fail('Cart is empty');
        }

        foreach ($cart->items as $item) {
            $p = Product::find($item->product_id);
            if (!$p || (int) $p->stock_qty < $item->qty) {
                return $this->fail(($item->product_name) . ' ka stock available nahi hai');
            }
        }

        $subtotal = (float) $cart->items->sum('total_price');
        $paise    = (int) round($subtotal * 100);
        if ($paise < 100) {
            return $this->fail('Invalid order amount');
        }

        if (!$this->key() || !$this->secret()) {
            return $this->fail('Razorpay key/secret server par load nahi hui (.env check karo)', 500);
        }

        try {
            $res = $this->http()->post('https://api.razorpay.com/v1/orders', [
                'amount'   => $paise,
                'currency' => 'INR',
                'receipt'  => 'GJ-' . substr(md5(uniqid('', true)), 0, 12),
                'notes'    => ['customer_id' => (string) $customerId],
            ]);
        } catch (\Throwable $e) {
            Log::error('Razorpay exception: ' . $e->getMessage());
            return $this->fail('Razorpay connect error: ' . $e->getMessage(), 500);
        }

        if (!$res->successful()) {
            Log::error('Razorpay order failed', ['body' => $res->body()]);
            return $this->fail('Razorpay error: ' . ($res->json('error.description') ?? $res->body()), 500);
        }

        $rzpOrderId = $res->json('id');

        Cache::put('rzp_order_' . $rzpOrderId, [
            'customer_id' => $customerId,
            'amount'      => $subtotal,
            'form'        => $request->except(['_token', 'rzp_order_id', 'rzp_payment_id', 'rzp_signature']),
        ], now()->addHours(3));

        $contact = $request->phone;
        if (!$contact && $request->filled('address_id')) {
            $contact = optional(CustomerAddress::where('customer_id', $customerId)->find($request->address_id))->phone;
        }

        return response()->json([
            'status'   => true,
            'key'      => $this->key(),
            'order_id' => $rzpOrderId,
            'amount'   => $paise,
            'email'    => $request->email,
            'contact'  => $contact,
        ]);
    }

    private function fail($msg, $code = 422)
    {
        return response()->json(['status' => false, 'message' => $msg], $code);
    }
}