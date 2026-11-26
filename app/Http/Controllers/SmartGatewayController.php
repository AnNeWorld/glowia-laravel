<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Cart;
use App\Models\CustomerAddress;
use App\Models\PaymentGatewaySetting;
use App\Models\PaymentTransaction;

class SmartGatewayController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CONFIG
    | Pehle Admin > Payment Settings (DB) se credentials li jaati hain.
    | DB me kuch save na ho to purana config/services.php (.env) chalta rahega.
    | "Enable Logging" = true ho to checkout par asli error (DEBUG) dikhta hai
    | aur info logs bhi likhe jaate hain. Live par isse false rakho.
    |--------------------------------------------------------------------------
    */

    private ?array $sgCfg = null;

    private function load(): array
    {
        if ($this->sgCfg === null) {

            $db = PaymentGatewaySetting::config('smartgateway');

            if (!empty($db['api_key']) && !empty($db['merchant_id'])) {
                $this->sgCfg = [
                    'api_key'                => (string) $db['api_key'],
                    'merchant_id'            => (string) $db['merchant_id'],
                    'payment_page_client_id' => (string) ($db['payment_page_client_id'] ?? ''),
                    'base_url'               => (string) ($db['base_url'] ?? ''),
                    'response_key'           => (string) ($db['response_key'] ?? ''),
                    'enable_logging'         => filter_var($db['enable_logging'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'enabled'                => (bool) ($db['enabled'] ?? false),
                    'mode'                   => $db['mode'] ?? 'test',
                ];
            } else {
                $this->sgCfg = [
                    'api_key'                => (string) config('services.smartgateway.api_key'),
                    'merchant_id'            => (string) config('services.smartgateway.merchant_id'),
                    'payment_page_client_id' => (string) config('services.smartgateway.payment_page_client_id'),
                    'base_url'               => (string) config('services.smartgateway.base_url'),
                    'response_key'           => (string) config('services.smartgateway.response_key'),
                    'enable_logging'         => (bool) config('services.smartgateway.enable_logging', false),
                    'enabled'                => true,
                    'mode'                   => 'env',
                ];
            }
        }

        return $this->sgCfg;
    }

    private function cfg(string $key)
    {
        return $this->load()[$key] ?? null;
    }

    private function debugOn(): bool
    {
        return (bool) $this->cfg('enable_logging');
    }

    private function baseUrl(): string
    {
        return rtrim((string) $this->cfg('base_url'), '/');
    }

    /** Basic Auth: username = API key, password = empty */
    private function client()
    {
        $http = Http::withBasicAuth((string) $this->cfg('api_key'), '')
            ->withHeaders([
                'x-merchantid' => (string) $this->cfg('merchant_id'),
                'x-customerid' => 'cust_' . (session('customer_id') ?? 'guest'),
                'version'      => '2023-06-30',
            ])
            ->acceptJson()
            ->timeout(30);

        // Local (XAMPP/WAMP) me SSL certificate error se bachne ke liye
        if (app()->environment('local')) {
            $http = $http->withoutVerifying();
        }

        return $http;
    }

    /**
     * Har attempt DB me save (success + failed + pending). DB error aaye to
     * payment flow nahi rukta, bas log me error jaata hai.
     */
    private function recordTxn(
        string $orderId,
        string $status,
        ?float $amount = null,
        $customerId = null,
        $response = null,
        ?string $txnId = null,
        ?string $gatewayStatus = null,
        ?string $message = null
    ): void {
        try {
            $data = ['status' => $status];

            if ($amount !== null)        $data['amount'] = $amount;
            if ($customerId !== null)    $data['customer_id'] = $customerId;
            if ($response !== null)      $data['response'] = $response;
            if ($txnId !== null)         $data['txn_id'] = $txnId;
            if ($gatewayStatus !== null) $data['gateway_status'] = $gatewayStatus;
            if ($message !== null)       $data['message'] = $message;

            PaymentTransaction::updateOrCreate(
                ['gateway' => 'smartgateway', 'gateway_order_id' => $orderId],
                $data
            );
        } catch (\Throwable $e) {
            Log::error('payment_transactions save failed: ' . $e->getMessage());
        }
    }

    /** Customer ko generic message, logging ON ho to asli wajah */
    private function gatewayError(string $debugMessage)
    {
        return response()->json([
            'message' => $this->debugOn()
                ? 'DEBUG: ' . $debugMessage
                : 'Payment gateway se connect nahi ho paya. Thodi der baad try karo.',
        ], 502);
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 1: Session create -> payment page link
    | Route: POST /smartgateway/initiate  (name: smartgateway.initiate)
    |--------------------------------------------------------------------------
    */
    public function initiate(Request $request)
    {
        if (!session()->has('customer_id')) {
            return response()->json(['message' => 'Please login first.'], 401);
        }

        // Admin ne SmartGateway band kiya ho to allow nahi
        if (!$this->cfg('enabled')) {
            return response()->json(['message' => 'Online payment abhi available nahi hai.'], 422);
        }

        $request->validate([
            'email' => 'required|email',
        ]);

        // Config check: khali value ho to seedha bata do
        $missing = [];
        foreach (['base_url', 'api_key', 'merchant_id', 'payment_page_client_id'] as $k) {
            if (!$this->cfg($k)) {
                $missing[] = $k;
            }
        }
        if ($missing) {
            Log::error('SmartGateway config missing: ' . implode(', ', $missing));
            return $this->gatewayError(
                'Config khali hai: ' . implode(', ', $missing)
                . ' (Admin > Payment Settings > SmartGateway me ' . strtoupper((string) $this->cfg('mode')) . ' keys check karo)'
            );
        }

        // Amount hamesha server se (cart table se) - client ka amount trust nahi
        $cart  = Cart::with('items')->where('session_id', session()->getId())->first();
        $items = $cart ? $cart->items : collect();

        if ($items->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty.'], 422);
        }

        $amount = round((float) $items->sum('total_price'), 2);
        if ($amount <= 0) {
            return response()->json(['message' => 'Invalid order amount.'], 422);
        }

        // Phone: new address form se, nahi to saved address se
        $phone = $request->input('phone');
        if (!$phone && $request->filled('address_id')) {
            $phone = CustomerAddress::where('customer_id', session('customer_id'))
                        ->where('id', $request->input('address_id'))
                        ->value('phone');
        }
        $phone = $phone ? substr(preg_replace('/\D/', '', (string) $phone), -10) : null;

        $orderId = 'GLW' . now()->format('ymdHis') . random_int(100, 999);
        $form    = $request->except(['_token', 'razorpay_payment_id', 'sg_order']);

        $payload = array_filter([
            'order_id'               => $orderId,
            'amount'                 => number_format($amount, 2, '.', ''),
            'currency'               => 'INR',
            'customer_id'            => 'cust_' . session('customer_id'),
            'customer_email'         => $request->input('email'),
            'customer_phone'         => $phone,
            'payment_page_client_id' => $this->cfg('payment_page_client_id'),
            'action'                 => 'paymentPage',
            'return_url'             => route('smartgateway.return'),
            'description'            => 'Glowia Jewels Order',
        ], fn ($v) => $v !== null && $v !== '');

        try {
            $res = $this->client()->asJson()->post($this->baseUrl() . '/session', $payload);
        } catch (\Throwable $e) {
            Log::error('SmartGateway session exception: ' . $e->getMessage());
            return $this->gatewayError('exception: ' . $e->getMessage());
        }

        $link = $res->json('payment_links.web');

        if (!$res->successful() || !$link) {
            Log::error('SmartGateway session create failed', [
                'status' => $res->status(),
                'body'   => $res->body(),
            ]);

            $this->recordTxn(
                $orderId, 'failed', $amount, session('customer_id'),
                $res->json() ?? ['body' => $res->body()], null, null,
                'Session create failed (HTTP ' . $res->status() . ')'
            );
            return $this->gatewayError(
                'status ' . $res->status()
                . ' | url: ' . $this->baseUrl() . '/session'
                . ' | body: ' . substr($res->body(), 0, 300)
            );
        }

        Cache::put('sg_pending_' . $orderId, [
            'customer_id' => session('customer_id'),
            'amount'      => $amount,
            'form'        => $form,
        ], now()->addHours(2));

        $this->recordTxn(
            $orderId, 'initiated', $amount, session('customer_id'),
            null, null, null, 'Payment page link created, customer redirected to bank'
        );

        return response()->json(['payment_url' => $link, 'order_id' => $orderId]);
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 2: Customer payment ke baad yahan wapas aata hai (GET ya POST)
    | Route: GET|POST /smartgateway/return  (name: smartgateway.return)
    | NOTE: ye route stateless hai (session/CSRF nahi) - gateway ka cross-site
    | POST aane par user ka session overwrite na ho. State sirf Cache me hai.
    |--------------------------------------------------------------------------
    */
    public function handleReturn(Request $request)
    {
        $params  = $request->all();
        $orderId = $params['order_id'] ?? null;

        if (!$orderId || !preg_match('/^[A-Za-z0-9_\-]+$/', (string) $orderId)) {
            return redirect('/checkout');
        }

        // Refresh / double-hit: payment pehle hi verify ho chuka hai
        if (Cache::has('sg_paid_' . $orderId)) {
            return redirect('/checkout?sg_order=' . $orderId);
        }

        $pending = Cache::get('sg_pending_' . $orderId);
        if (!$pending) {
            return $this->fail($orderId, 'Payment session expire ho gaya. Agar paisa kat gaya ho to support se contact karo. Ref: ' . $orderId);
        }

        // Signature check (response key se)
        if (!$this->signatureValid($params)) {
            Log::warning('SmartGateway signature mismatch', ['order_id' => $orderId, 'params' => $params]);
            if (config('services.smartgateway.verify_signature')) {
                return $this->fail($orderId, 'Payment verification fail hui. Ref: ' . $orderId);
            }
        }

        // Server-to-server order status - yahi final authority hai
        try {
            $res = $this->client()->get($this->baseUrl() . '/orders/' . $orderId);
        } catch (\Throwable $e) {
            Log::error('SmartGateway order status exception: ' . $e->getMessage());
            return $this->fail($orderId, 'Payment status confirm nahi ho paya. Ref: ' . $orderId, 'pending');
        }

        if (!$res->successful()) {
            Log::error('SmartGateway order status failed', ['order_id' => $orderId, 'body' => $res->body()]);
            $this->recordTxn($orderId, 'pending', null, null, $res->json() ?? ['body' => $res->body()]);
            return $this->fail($orderId, 'Payment status confirm nahi ho paya. Ref: ' . $orderId, 'pending');
        }

        // Bank kabhi kabhi 2-6 second der se final status deta hai (AUTHORIZING / PENDING_VBV).
        // Customer wapas aate hi status dobara check karo (max 3 baar, 2 sec gap).
        // STARTED ko retry nahi karte: iska matlab customer ne payment poori hi nahi ki.
        $tries = 0;
        while (in_array($res->json('status'), ['PENDING_VBV', 'AUTHORIZING']) && $tries < 3) {
            sleep(2);
            $tries++;

            try {
                $retry = $this->client()->get($this->baseUrl() . '/orders/' . $orderId);
            } catch (\Throwable $e) {
                break;
            }

            if (!$retry->successful()) {
                break;
            }

            $res = $retry;
        }

        // Bank ko Order Status API response chahiye: laravel.log me hamesha likhte hain
        Log::info('SmartGateway order status response', [
            'order_id' => $orderId,
            'response' => $res->json(),
        ]);

        // Bank ko seedha wahi raw Order Status API response chahiye (log wrapper ke bina):
        // storage/app/sg-status/<order_id>.json me saaf, pretty JSON file banti hai
        try {
            $dir = storage_path('app/sg-status');
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            file_put_contents(
                $dir . '/' . $orderId . '.json',
                json_encode($res->json(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            );
        } catch (\Throwable $e) {
            Log::error('SmartGateway status file save failed: ' . $e->getMessage());
        }

        $status     = $res->json('status');
        $paidAmount = (float) $res->json('amount');
        $respOrder  = $res->json('order_id');

        if (
            $status === 'CHARGED'
            && (!$respOrder || $respOrder === $orderId)
            && abs($paidAmount - (float) $pending['amount']) < 0.01
        ) {

            if ($this->debugOn()) {
                Log::info('SmartGateway payment CHARGED', [
                    'order_id' => $orderId,
                    'txn_id'   => $res->json('txn_id'),
                    'amount'   => $paidAmount,
                ]);
            }

            $this->recordTxn(
                $orderId, 'charged', $paidAmount, $pending['customer_id'],
                $res->json(), (string) ($res->json('txn_id') ?: ''), (string) $status,
                'Payment successful'
            );

            Cache::put('sg_paid_' . $orderId, [
                'customer_id' => $pending['customer_id'],
                'amount'      => $pending['amount'],
                'form'        => $pending['form'],
                'payment_id'  => $res->json('txn_id') ?: $orderId,
            ], now()->addHours(6));

            Cache::forget('sg_pending_' . $orderId);

            // Top-level GET redirect: session cookie wapas mil jaati hai
            return redirect('/checkout?sg_order=' . $orderId);
        }

        if (in_array($status, ['PENDING_VBV', 'AUTHORIZING', 'STARTED'])) {
            $this->recordTxn(
                $orderId, 'pending', $paidAmount, $pending['customer_id'],
                $res->json(), (string) ($res->json('txn_id') ?: ''), (string) $status
            );
            return $this->fail($orderId, 'Payment abhi pending hai. Agar paisa kat gaya ho to support se contact karo. Ref: ' . $orderId, 'pending');
        }

        // Failed / cancelled / authorization failed etc. (ye bhi DB me save hota hai)
        $this->recordTxn(
            $orderId, 'failed', $paidAmount, $pending['customer_id'],
            $res->json(), (string) ($res->json('txn_id') ?: ''), (string) ($status ?: 'UNKNOWN')
        );

        return $this->fail($orderId, 'Payment complete nahi hua (' . ($status ?: 'UNKNOWN') . '). Dobara try karo.');
    }

    private function fail(string $orderId, string $message, string $status = 'failed')
    {
        $this->recordTxn($orderId, $status, null, null, null, null, null, $message);

        Cache::put('sg_msg_' . $orderId, $message, now()->addMinutes(10));

        return redirect('/checkout?sg_fail=' . $orderId);
    }

    /**
     * HMAC-SHA256 signature verify (Juspay/SmartGateway return params)
     * Response Key Payment Settings se aati hai.
     */
    private function signatureValid(array $params): bool
    {
        $given = $params['signature'] ?? null;
        if (!$given) {
            return false;
        }

        unset($params['signature'], $params['signature_algorithm']);
        ksort($params);

        $pairs = [];
        foreach ($params as $k => $v) {
            $pairs[] = rawurlencode((string) $k) . '=' . rawurlencode((string) $v);
        }

        $encoded  = rawurlencode(implode('&', $pairs));
        $computed = base64_encode(hash_hmac('sha256', $encoded, (string) $this->cfg('response_key'), true));

        return hash_equals($computed, urldecode($given)) || hash_equals($computed, $given);
    }
}