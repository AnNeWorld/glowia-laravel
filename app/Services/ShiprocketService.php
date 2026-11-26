<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ShiprocketService
{
    protected string $base = 'https://apiv2.shiprocket.in/v1/external';

    protected function token(bool $fresh = false): string
    {
        if ($fresh) {
            Cache::forget('shiprocket_token');
        }

        return Cache::remember('shiprocket_token', now()->addDays(9), function () {
            $res = Http::acceptJson()->post("{$this->base}/auth/login", [
                'email'    => config('services.shiprocket.email'),
                'password' => config('services.shiprocket.password'),
            ]);

            if (!$res->successful() || !$res->json('token')) {
                throw new \RuntimeException('Shiprocket login failed. Email/password check karo.');
            }

            return $res->json('token');
        });
    }

    protected function request(string $method, string $path, array $data = [])
    {
        $call = fn () => Http::withToken($this->token())
            ->acceptJson()
            ->timeout(30)
            ->{$method}("{$this->base}/{$path}", $data);

        $res = $call();

        if ($res->status() === 401) {
            $this->token(true);
            $res = $call();
        }

        return $res;
    }

    /**
     * Order create + AWB assign. Dobara call karne par (retry)
     * jo step ho chuka hai wo skip hota hai.
     * Fail hone par RuntimeException (message admin ko dikhega).
     */
    public function ship(Order $order): void
    {
        // ---------- STEP 1: Shiprocket me order banao ----------
        if (!$order->shiprocket_shipment_id) {

            $phone = substr(preg_replace('/\D/', '', (string) $order->phone), -10);

            if (strlen($phone) !== 10) {
                throw new \RuntimeException('Customer ka phone number 10 digit ka nahi hai.');
            }
            if (!preg_match('/^\d{6}$/', (string) $order->pincode)) {
                throw new \RuntimeException('Pincode 6 digit ka hona chahiye.');
            }

            $items = $order->items->map(fn ($i) => [
                'name'          => $i->product_name ?: 'Jewellery',
                'sku'           => 'P' . $i->product_id,
                'units'         => (int) ($i->qty ?: 1),
                'selling_price' => (float) $i->price,
            ])->values()->all();

            $address = trim($order->address_line_1 . ' ' . $order->address_line_2);

            $payload = [
                'order_id'              => (string) $order->order_id,
                'order_date'            => $order->created_at->format('Y-m-d H:i'),
                'pickup_location'       => config('services.shiprocket.pickup'),
                'billing_customer_name' => $order->first_name,
                'billing_last_name'     => (string) $order->last_name,
                'billing_address'       => $address,
                'billing_city'          => $order->city,
                'billing_pincode'       => $order->pincode,
                'billing_state'         => $order->state,
                'billing_country'       => 'India',
                'billing_email'         => $order->email,
                'billing_phone'         => $phone,
                'shipping_is_billing'   => true,
                'order_items'           => $items,
                'payment_method'        => strtoupper($order->payment_method) === 'COD' ? 'COD' : 'Prepaid',
                'sub_total'             => (float) $order->total_amount, // COD me yahi amount collect hoga
                'length'                => 10,
                'breadth'               => 10,
                'height'                => 5,
                'weight'                => 0.3,
            ];

            $res = $this->request('post', 'orders/create/adhoc', $payload);

            if (!$res->successful() || !$res->json('shipment_id')) {
                $msg = $res->json('message') ?: $res->body();
                throw new \RuntimeException('Order create nahi hua: ' . $msg);
            }

            // Turant save, taaki retry me duplicate order na bane
            $order->shiprocket_order_id    = (string) $res->json('order_id');
            $order->shiprocket_shipment_id = (string) $res->json('shipment_id');
            $order->shipping_method        = 'Shiprocket';
            $order->saveQuietly();
        }

        // ---------- STEP 2: AWB (tracking number) assign ----------
        $awbRes = $this->request('post', 'courier/assign/awb', [
            'shipment_id' => $order->shiprocket_shipment_id,
        ]);

        $awb = $awbRes->json('response.data.awb_code');

        if (!$awbRes->successful() || empty($awb)) {
            $msg = $awbRes->json('response.data.awb_assign_error')
                ?: $awbRes->json('message')
                ?: 'Wallet balance ya courier availability check karo.';
            throw new \RuntimeException('AWB assign nahi hua: ' . $msg);
        }

        $order->tracking_number = strtoupper(trim($awb));
        $order->courier_partner = $awbRes->json('response.data.courier_name') ?: 'Shiprocket';
        $order->saveQuietly();

        // ---------- STEP 3: Pickup request (fail ho to bhi chalega) ----------
        try {
            $this->request('post', 'courier/generate/pickup', [
                'shipment_id' => [$order->shiprocket_shipment_id],
            ]);
        } catch (\Throwable $e) {
            // ignore, Shiprocket panel se manually bhi ho sakta hai
        }
    }

    /** Customer tracking ke liye (AWB se) */
    public function track(string $awb): array
    {
        $res = $this->request('get', 'courier/track/awb/' . rawurlencode($awb));

        if (!$res->successful()) {
            throw new \RuntimeException('Shiprocket tracking fail');
        }

        $data   = $res->json('tracking_data') ?? [];
        $track0 = $data['shipment_track'][0] ?? [];

        return [
            'currentStatus' => $track0['current_status'] ?? null,
            'trackUrl'      => $data['track_url'] ?? null,
            'events'        => $data['shipment_track_activities'] ?? [],
        ];
    }
}