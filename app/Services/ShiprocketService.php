<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusUpdate;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class ShiprocketService
{
    public const DEFAULT_WEIGHT_KG = 0.3;

    public function isEnabled(): bool
    {
        return (bool) config('services.shiprocket.enabled', false);
    }

    public function mode(): string
    {
        return strtolower((string) config('services.shiprocket.mode', 'demo')) === 'live'
            ? 'live'
            : 'demo';
    }

    public function isDemoMode(): bool
    {
        return $this->mode() !== 'live';
    }

    public function isLiveMode(): bool
    {
        return $this->isEnabled() && $this->mode() === 'live';
    }

    public function baseUrl(): string
    {
        return rtrim((string) config('services.shiprocket.base_url', 'https://apiv2.shiprocket.in/v1/external'), '/');
    }

    public function pickupLocation(): string
    {
        return trim((string) config('services.shiprocket.pickup', 'Primary')) ?: 'Primary';
    }

    public function pickupPincode(): string
    {
        $configured = preg_replace('/\D/', '', (string) config('services.shiprocket.pickup_pincode', ''));
        if (strlen($configured) === 6) {
            return $configured;
        }

        return $this->isDemoMode() ? '400001' : '';
    }

    public function hasCredentials(): bool
    {
        return trim((string) config('services.shiprocket.email', '')) !== ''
            && trim((string) config('services.shiprocket.password', '')) !== '';
    }

    /**
     * Authenticate with Shiprocket external API and cache bearer token (9 days).
     */
    public function token(bool $forceRefresh = false): string
    {
        if (!$this->isLiveMode()) {
            return 'demo-shiprocket-token';
        }

        if (!$this->hasCredentials()) {
            throw new \RuntimeException('Shiprocket credentials are not configured.');
        }

        if ($forceRefresh) {
            Cache::forget('shiprocket_token');
        }

        return Cache::remember('shiprocket_token', now()->addDays(9), function () {
            $res = Http::acceptJson()
                ->timeout(15)
                ->post($this->baseUrl() . '/auth/login', [
                    'email'    => config('services.shiprocket.email'),
                    'password' => config('services.shiprocket.password'),
                ]);

            if (!$res->successful() || !$res->json('token')) {
                throw new \RuntimeException('Shiprocket login failed. Please check API credentials.');
            }

            return (string) $res->json('token');
        });
    }

    /**
     * Execute authenticated Shiprocket HTTP request with automatic 401 token refresh.
     */
    protected function request(string $method, string $endpoint, array $data = []): Response
    {
        $url   = $this->baseUrl() . '/' . ltrim($endpoint, '/');
        $token = $this->token();

        $res = Http::acceptJson()
            ->withToken($token)
            ->timeout(20)
            ->$method($url, $data);

        if ($res->status() === 401) {
            $token = $this->token(true);
            $res   = Http::acceptJson()
                ->withToken($token)
                ->timeout(20)
                ->$method($url, $data);
        }

        return $res;
    }

    /**
     * Check PIN code serviceability and retrieve courier rates / ETD.
     */
    public function checkServiceability(
        string $deliveryPincode,
        float $weight = self::DEFAULT_WEIGHT_KG,
        bool $isCod = false,
        float $declaredValue = 0.0,
        ?int $preferredCourierId = null
    ): array {
        $pincode = preg_replace('/\D/', '', $deliveryPincode);
        $weight  = max(0.1, round($weight, 2));

        if (!preg_match('/^[1-9]\d{5}$/', $pincode)) {
            return [
                'success'         => false,
                'serviceable'     => false,
                'demo'            => $this->isDemoMode(),
                'enabled'         => $this->isEnabled(),
                'pincode'         => $pincode,
                'shipping_charge' => 0.0,
                'estimated_days'  => null,
                'courier_id'      => null,
                'courier_name'    => null,
                'couriers'        => [],
                'message'         => 'Please enter a valid 6-digit PIN code.',
            ];
        }

        if ($this->isDemoMode() || !$this->isEnabled()) {
            return $this->demoServiceability($pincode, $weight, $isCod, $preferredCourierId);
        }

        $pickupPincode = $this->pickupPincode();
        if (!preg_match('/^[1-9]\d{5}$/', $pickupPincode)) {
            throw new \RuntimeException('SHIPROCKET_PICKUP_PINCODE is not configured.');
        }

        $res = $this->request('get', 'courier/serviceability/', [
            'pickup_postcode'   => $pickupPincode,
            'delivery_postcode' => $pincode,
            'weight'            => $weight,
            'cod'               => $isCod ? 1 : 0,
            'declared_value'    => max(1, round($declaredValue, 2)),
        ]);

        if (!$res->successful()) {
            $msg = (string) ($res->json('message') ?: 'Serviceability check failed.');
            throw new \RuntimeException($msg);
        }

        $rawCouriers = data_get($res->json(), 'data.available_courier_companies', []);
        if (!is_array($rawCouriers)) {
            $rawCouriers = [];
        }

        $couriers = collect($rawCouriers)
            ->map(function ($c) {
                $rate = (float) ($c['rate'] ?? (($c['freight_charge'] ?? 0) + ($c['cod_charges'] ?? 0)));
                $etd  = (string) ($c['estimated_delivery_days'] ?? '');
                if ($etd !== '' && is_numeric($etd)) {
                    $etd = $etd . ' days';
                } elseif ($etd === '' && !empty($c['etd'])) {
                    $etd = (string) $c['etd'];
                }

                return [
                    'courier_id'      => isset($c['courier_company_id']) ? (int) $c['courier_company_id'] : null,
                    'courier_name'    => (string) ($c['courier_name'] ?? 'Courier'),
                    'rate'            => round($rate, 2),
                    'freight_charge'  => round((float) ($c['freight_charge'] ?? $rate), 2),
                    'cod_charges'     => round((float) ($c['cod_charges'] ?? 0), 2),
                    'estimated_days'  => $etd !== '' ? $etd : '3-6 days',
                    'etd'             => $c['etd'] ?? null,
                    'rating'          => isset($c['rating']) ? (float) $c['rating'] : null,
                ];
            })
            ->sortBy('rate')
            ->values();

        if ($couriers->isEmpty()) {
            return [
                'success'         => true,
                'serviceable'     => false,
                'demo'            => false,
                'enabled'         => $this->isEnabled(),
                'pincode'         => $pincode,
                'shipping_charge' => 0.0,
                'estimated_days'  => null,
                'courier_id'      => null,
                'courier_name'    => null,
                'couriers'        => [],
                'message'         => 'Delivery is currently unavailable for this PIN code.',
            ];
        }

        $selected = $preferredCourierId
            ? ($couriers->firstWhere('courier_id', $preferredCourierId) ?? $couriers->first())
            : $couriers->first();

        return [
            'success'         => true,
            'serviceable'     => true,
            'demo'            => false,
            'enabled'         => $this->isEnabled(),
            'pincode'         => $pincode,
            'shipping_charge' => (float) $selected['rate'],
            'estimated_days'  => $selected['estimated_days'],
            'etd'             => $selected['etd'] ?? null,
            'courier_id'      => $selected['courier_id'],
            'courier_name'    => $selected['courier_name'],
            'couriers'        => $couriers->all(),
            'message'         => "Delivery available via {$selected['courier_name']} ({$selected['estimated_days']}).",
        ];
    }

    /**
     * Safely calculate checkout shipping charge without failing checkout if Shiprocket is unavailable.
     */
    public function calculateShippingCharge(
        string $deliveryPincode,
        float $weight = self::DEFAULT_WEIGHT_KG,
        bool $isCod = false,
        float $declaredValue = 0.0,
        ?int $preferredCourierId = null
    ): array {
        // When Shiprocket is disabled, keep existing zero-shipping-charge checkout flow intact.
        if (!$this->isEnabled()) {
            $preview = $this->demoServiceability(
                preg_replace('/\D/', '', $deliveryPincode),
                $weight,
                $isCod,
                $preferredCourierId
            );

            return [
                'success'         => true,
                'enabled'         => false,
                'demo'            => true,
                'serviceable'     => $preview['serviceable'],
                'shipping_charge' => 0.0,
                'preview_charge'  => $preview['shipping_charge'],
                'estimated_days'  => $preview['estimated_days'],
                'courier_id'      => $preview['courier_id'],
                'courier_name'    => $preview['courier_name'],
                'couriers'        => $preview['couriers'],
                'message'         => $preview['message'],
            ];
        }

        try {
            return $this->checkServiceability($deliveryPincode, $weight, $isCod, $declaredValue, $preferredCourierId);
        } catch (\Throwable $e) {
            Log::warning('Shiprocket rate calculation fallback triggered', [
                'pincode' => $deliveryPincode,
                'error'   => $e->getMessage(),
            ]);

            return [
                'success'         => true,
                'enabled'         => $this->isEnabled(),
                'demo'            => $this->isDemoMode(),
                'serviceable'     => true,
                'shipping_charge' => 0.0,
                'estimated_days'  => '4-7 days',
                'courier_id'      => null,
                'courier_name'    => null,
                'couriers'        => [],
                'fallback'        => true,
                'message'         => 'Standard shipping applied while courier rates are unavailable.',
            ];
        }
    }

    /**
     * Non-throwing wrapper so order confirmation and checkout never fail if Shiprocket is down.
     */
    public function shipSafely(Order $order, ?int $courierId = null): array
    {
        try {
            return $this->ship($order, $courierId);
        } catch (\Throwable $e) {
            Log::error('Shiprocket shipment creation failed', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);

            $this->saveOrderAttributes($order, [
                'shiprocket_last_error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Create Shiprocket shipment, assign courier + AWB, and schedule pickup (idempotent).
     */
    public function ship(Order $order, ?int $courierId = null): array
    {
        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'skipped' => true,
                'reason'  => 'shiprocket_disabled',
                'mode'    => $this->mode(),
            ];
        }

        $lockKey = 'shiprocket_ship_order_' . $order->id;
        $lock    = Cache::lock($lockKey, 30);

        $callback = function () use ($order, $courierId) {
            $order->refresh();

            if ($order->order_status === 'cancelled' || !empty($order->shiprocket_cancelled_at)) {
                return [
                    'success' => false,
                    'skipped' => true,
                    'reason'  => 'order_cancelled',
                ];
            }

            if (!empty($order->shiprocket_shipment_id) && !empty($order->tracking_number)) {
                return [
                    'success'             => true,
                    'duplicate_prevented' => true,
                    'shiprocket_order_id' => $order->shiprocket_order_id,
                    'shipment_id'         => $order->shiprocket_shipment_id,
                    'awb_code'            => $order->tracking_number,
                    'courier_name'        => $order->courier_partner,
                    'pickup_scheduled'    => !empty($order->pickup_scheduled_date),
                ];
            }

            if ($this->isDemoMode()) {
                return $this->createDemoShipment($order, $courierId);
            }

            return $this->createLiveShipment($order, $courierId);
        };

        try {
            if ($lock->get()) {
                try {
                    return $callback();
                } finally {
                    $lock->release();
                }
            }

            return $callback();
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    /**
     * Track an order's shipment and sync status/timeline fields.
     */
    public function trackOrder(Order $order): array
    {
        $order->loadMissing(['items', 'statusUpdates']);

        if (empty($order->tracking_number)) {
            return [
                'success'               => true,
                'demo'                  => $this->isDemoMode() || !$this->isEnabled(),
                'enabled'               => $this->isEnabled(),
                'tracking_number'       => null,
                'courier_partner'       => $order->courier_partner,
                'current_status'        => $order->tracking_status ?: ucfirst((string) $order->order_status),
                'shiprocket_status'     => $order->shiprocket_status,
                'pickup_scheduled_date' => $order->pickup_scheduled_date,
                'pickup_token_number'   => $order->pickup_token_number,
                'track_url'             => $order->shiprocket_tracking_url,
                'events'                => $this->localStatusEvents($order),
            ];
        }

        $tracking = $this->track((string) $order->tracking_number, $order);

        return [
            'success'               => true,
            'demo'                  => $this->isDemoMode() || str_starts_with((string) $order->tracking_number, 'DEMO'),
            'enabled'               => $this->isEnabled(),
            'tracking_number'       => $order->tracking_number,
            'courier_partner'       => $order->courier_partner,
            'current_status'        => $tracking['currentStatus'] ?? $order->tracking_status,
            'shiprocket_status'     => $order->shiprocket_status,
            'pickup_scheduled_date' => $order->pickup_scheduled_date,
            'pickup_token_number'   => $order->pickup_token_number,
            'track_url'             => $tracking['trackUrl'] ?? $order->shiprocket_tracking_url,
            'events'                => $tracking['events'] ?? [],
        ];
    }

    /**
     * Customer tracking by AWB (compatible with TrackingController).
     */
    public function track(string $awb, ?Order $order = null): array
    {
        $awb = strtoupper(trim($awb));

        if ($this->isDemoMode() || !$this->isLiveMode() || str_starts_with($awb, 'DEMO')) {
            $order ??= Order::where('tracking_number', $awb)->first();

            return $this->demoTrackingResponse($awb, $order);
        }

        $res = $this->request('get', 'courier/track/awb/' . rawurlencode($awb));

        if (!$res->successful()) {
            throw new \RuntimeException('Shiprocket tracking fail');
        }

        $data   = $res->json('tracking_data') ?? [];
        $track0 = $data['shipment_track'][0] ?? [];
        $events = $data['shipment_track_activities'] ?? [];

        $result = [
            'currentStatus' => $track0['current_status'] ?? null,
            'trackUrl'      => $data['track_url'] ?? null,
            'courierName'   => $track0['courier_name'] ?? null,
            'events'        => is_array($events) ? $events : [],
        ];

        $order ??= Order::where('tracking_number', $awb)->first();
        if ($order && !empty($result['currentStatus'])) {
            $this->applyStatusUpdate(
                $order,
                (string) $result['currentStatus'],
                $result['courierName'],
                $result['trackUrl'],
                $data
            );
        }

        return $result;
    }

    /**
     * Cancel Shiprocket order/shipment and update local tracking metadata.
     */
    public function cancelShipment(Order $order, ?string $reason = null): array
    {
        $order->refresh();

        if (!empty($order->shiprocket_cancelled_at)) {
            return [
                'success'           => true,
                'already_cancelled' => true,
                'cancelled'         => true,
            ];
        }

        $hasRemoteShipment = !empty($order->shiprocket_order_id) || !empty($order->tracking_number);
        $isDemoShipment    = !$this->isLiveMode()
            || str_starts_with((string) $order->shiprocket_order_id, 'SR-DEMO-')
            || str_starts_with((string) $order->tracking_number, 'DEMO');

        if ($hasRemoteShipment && !$isDemoShipment) {
            if (!empty($order->shiprocket_order_id)) {
                $id = ctype_digit((string) $order->shiprocket_order_id)
                    ? (int) $order->shiprocket_order_id
                    : (string) $order->shiprocket_order_id;

                $res = $this->request('post', 'orders/cancel', [
                    'ids' => [$id],
                ]);
            } else {
                $res = $this->request('post', 'orders/cancel/shipment/awbs', [
                    'awbs' => [(string) $order->tracking_number],
                ]);
            }

            if (!$res->successful()) {
                $msg = (string) ($res->json('message') ?: 'Shiprocket cancellation failed.');
                throw new \RuntimeException($msg);
            }
        }

        $this->saveOrderAttributes($order, [
            'shiprocket_status'       => 'CANCELED',
            'tracking_status'         => 'Cancelled',
            'tracking_last_updated'   => now(),
            'shiprocket_cancelled_at' => now(),
            'shiprocket_last_error'   => null,
        ]);

        return [
            'success'   => true,
            'cancelled' => true,
            'demo'      => $isDemoShipment,
            'remote'    => $hasRemoteShipment && !$isDemoShipment,
            'reason'    => $reason,
        ];
    }

    /**
     * Handle Shiprocket tracking webhook updates automatically.
     */
    public function handleWebhook(array $payload, ?string $providedSecret = null): array
    {
        $expectedSecret = trim((string) config('services.shiprocket.webhook_secret', ''));
        if ($expectedSecret !== '' && !hash_equals($expectedSecret, (string) $providedSecret)) {
            return [
                'success' => false,
                'status'  => 401,
                'message' => 'Invalid Shiprocket webhook signature.',
            ];
        }

        $awb          = trim((string) ($payload['awb'] ?? $payload['awb_code'] ?? ''));
        $shipmentId   = trim((string) ($payload['shipment_id'] ?? ''));
        $srOrderId    = trim((string) ($payload['sr_order_id'] ?? ''));
        $merchantCode = trim((string) ($payload['order_id'] ?? ''));
        $rawStatus    = trim((string) ($payload['current_status'] ?? $payload['shipment_status'] ?? ''));
        $courierName  = trim((string) ($payload['courier_name'] ?? ''));
        $trackUrl     = trim((string) ($payload['track_url'] ?? ''));

        $order = null;
        if ($awb !== '') {
            $order = Order::where('tracking_number', $awb)->first();
        }
        if (!$order && $shipmentId !== '' && Schema::hasColumn('orders', 'shiprocket_shipment_id')) {
            $order = Order::where('shiprocket_shipment_id', $shipmentId)->first();
        }
        if (!$order && $srOrderId !== '' && Schema::hasColumn('orders', 'shiprocket_order_id')) {
            $order = Order::where('shiprocket_order_id', $srOrderId)->first();
        }
        if (!$order && $merchantCode !== '') {
            $order = Order::where('order_id', $merchantCode)->first()
                ?? (Schema::hasColumn('orders', 'shiprocket_order_id')
                    ? Order::where('shiprocket_order_id', $merchantCode)->first()
                    : null);
        }

        if (!$order) {
            return [
                'success' => false,
                'status'  => 404,
                'message' => 'Order not found for Shiprocket webhook.',
            ];
        }

        if ($awb !== '' && empty($order->tracking_number)) {
            $order->tracking_number = $awb;
        }
        if ($shipmentId !== '' && empty($order->shiprocket_shipment_id) && Schema::hasColumn('orders', 'shiprocket_shipment_id')) {
            $order->shiprocket_shipment_id = $shipmentId;
        }

        $mapped = $this->applyStatusUpdate(
            $order,
            $rawStatus !== '' ? $rawStatus : 'IN TRANSIT',
            $courierName !== '' ? $courierName : null,
            $trackUrl !== '' ? $trackUrl : null,
            $payload
        );

        return [
            'success'           => true,
            'status'            => 200,
            'order_id'          => $order->order_id,
            'order_status'      => $order->order_status,
            'shiprocket_status' => $mapped['shiprocket_status'],
            'tracking_status'   => $order->tracking_status,
        ];
    }

    protected function demoServiceability(
        string $pincode,
        float $weight,
        bool $isCod,
        ?int $preferredCourierId = null
    ): array {
        if ($pincode === '' || !preg_match('/^[1-9]\d{5}$/', $pincode) || $pincode === '999999') {
            return [
                'success'         => true,
                'serviceable'     => false,
                'demo'            => true,
                'enabled'         => $this->isEnabled(),
                'pincode'         => $pincode,
                'shipping_charge' => 0.0,
                'estimated_days'  => null,
                'courier_id'      => null,
                'courier_name'    => null,
                'couriers'        => [],
                'message'         => 'Delivery is not available for PIN code ' . ($pincode ?: 'entered') . '.',
            ];
        }

        $weightExtra = max(0, ceil(($weight - 0.5) * 2)) * 20;
        $codFee      = $isCod ? 20.0 : 0.0;

        $couriers = collect([
            [
                'courier_id'     => 101,
                'courier_name'   => 'Shiprocket Surface (Demo)',
                'rate'           => round(50.0 + $weightExtra + $codFee, 2),
                'freight_charge' => round(50.0 + $weightExtra, 2),
                'cod_charges'    => $codFee,
                'estimated_days' => '4-6 days',
                'etd'            => now()->addDays(5)->format('Y-m-d'),
                'rating'         => 4.5,
            ],
            [
                'courier_id'     => 102,
                'courier_name'   => 'Shiprocket Express Air (Demo)',
                'rate'           => round(85.0 + $weightExtra + $codFee, 2),
                'freight_charge' => round(85.0 + $weightExtra, 2),
                'cod_charges'    => $codFee,
                'estimated_days' => '2-3 days',
                'etd'            => now()->addDays(3)->format('Y-m-d'),
                'rating'         => 4.8,
            ],
        ]);

        $selected = $preferredCourierId
            ? ($couriers->firstWhere('courier_id', $preferredCourierId) ?? $couriers->first())
            : $couriers->first();

        return [
            'success'         => true,
            'serviceable'     => true,
            'demo'            => true,
            'enabled'         => $this->isEnabled(),
            'pincode'         => $pincode,
            'shipping_charge' => (float) $selected['rate'],
            'estimated_days'  => $selected['estimated_days'],
            'etd'             => $selected['etd'],
            'courier_id'      => $selected['courier_id'],
            'courier_name'    => $selected['courier_name'],
            'couriers'        => $couriers->all(),
            'message'         => "Demo delivery available via {$selected['courier_name']} ({$selected['estimated_days']}).",
        ];
    }

    protected function createDemoShipment(Order $order, ?int $courierId = null): array
    {
        $selectedCourierId   = $courierId ?: 101;
        $selectedCourierName = $selectedCourierId === 102
            ? 'Shiprocket Express Air (Demo)'
            : 'Shiprocket Surface (Demo)';
        $awb                 = 'DEMOAWB' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT);
        $srOrderId           = 'SR-DEMO-' . $order->id;
        $srShipmentId        = 'SHP-DEMO-' . $order->id;
        $pickupDate          = now()->addDay()->format('Y-m-d');
        $pickupToken         = 'PKP-DEMO-' . $order->id;

        $this->saveOrderAttributes($order, [
            'shiprocket_order_id'    => $srOrderId,
            'shiprocket_shipment_id' => $srShipmentId,
            'shiprocket_courier_id'  => $selectedCourierId,
            'shipping_method'        => 'Shiprocket',
            'courier_partner'        => $selectedCourierName,
            'tracking_number'        => $awb,
            'shiprocket_awb_status'  => 'AWB Assigned (Demo)',
            'shiprocket_status'      => 'PICKUP SCHEDULED',
            'tracking_status'        => 'Pickup Scheduled (Demo)',
            'pickup_scheduled_date'  => $pickupDate,
            'pickup_token_number'    => $pickupToken,
            'shiprocket_tracking_url'=> url('/track-order?awb=' . urlencode($awb)),
            'tracking_last_updated'  => now(),
            'shiprocket_last_error'  => null,
        ]);

        $this->recordStatusRemark($order, (string) ($order->order_status ?: 'confirmed'), "Demo Shiprocket shipment created (AWB: {$awb})");

        return [
            'success'               => true,
            'demo'                  => true,
            'shiprocket_order_id'   => $srOrderId,
            'shipment_id'           => $srShipmentId,
            'courier_id'            => $selectedCourierId,
            'courier_name'          => $selectedCourierName,
            'awb_code'              => $awb,
            'pickup_scheduled_date' => $pickupDate,
            'pickup_token_number'   => $pickupToken,
        ];
    }

    protected function createLiveShipment(Order $order, ?int $courierId = null): array
    {
        $order->loadMissing('items');

        if (empty($order->shiprocket_shipment_id)) {
            $phone = substr(preg_replace('/\D/', '', (string) $order->phone), -10);
            if (strlen($phone) !== 10) {
                throw new \RuntimeException('Customer phone number must be 10 digits.');
            }
            if (!preg_match('/^\d{6}$/', (string) $order->pincode)) {
                throw new \RuntimeException('Customer pincode must be 6 digits.');
            }

            $items = $order->items->map(fn ($i) => [
                'name'          => $i->product_name ?: 'Jewellery',
                'sku'           => 'P' . $i->product_id,
                'units'         => (int) ($i->qty ?: 1),
                'selling_price' => (float) $i->price,
            ])->values()->all();

            $address    = trim((string) $order->address_line_1 . ' ' . (string) $order->address_line_2);
            $totalUnits = max(1, (int) $order->items->sum(fn ($i) => (int) ($i->qty ?: 1)));
            $weight     = max(self::DEFAULT_WEIGHT_KG, round($totalUnits * 0.25, 2));

            $payload = [
                'order_id'              => (string) $order->order_id,
                'order_date'            => ($order->created_at ?? now())->format('Y-m-d H:i'),
                'pickup_location'       => $this->pickupLocation(),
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
                'payment_method'        => strtoupper((string) $order->payment_method) === 'COD' ? 'COD' : 'Prepaid',
                'sub_total'             => (float) $order->total_amount,
                'length'                => 10,
                'breadth'               => 10,
                'height'                => 5,
                'weight'                => $weight,
            ];

            $res = $this->request('post', 'orders/create/adhoc', $payload);

            if (!$res->successful() || !$res->json('shipment_id')) {
                $msg = (string) ($res->json('message') ?: $res->body());
                throw new \RuntimeException('Shiprocket order creation failed: ' . $msg);
            }

            $this->saveOrderAttributes($order, [
                'shiprocket_order_id'    => (string) $res->json('order_id'),
                'shiprocket_shipment_id' => (string) $res->json('shipment_id'),
                'shipping_method'        => 'Shiprocket',
                'shiprocket_status'      => 'NEW',
                'shiprocket_last_error'  => null,
            ]);
        }

        // Resolve best courier if not supplied and pickup pincode is set.
        $courierId ??= $order->shiprocket_courier_id ? (int) $order->shiprocket_courier_id : null;

        if (!$courierId && empty($order->tracking_number) && preg_match('/^[1-9]\d{5}$/', $this->pickupPincode())) {
            try {
                $serviceability = $this->checkServiceability(
                    (string) $order->pincode,
                    self::DEFAULT_WEIGHT_KG,
                    strtoupper((string) $order->payment_method) === 'COD',
                    (float) $order->total_amount
                );
                if (!empty($serviceability['courier_id'])) {
                    $courierId = (int) $serviceability['courier_id'];
                }
            } catch (\Throwable $e) {
                Log::info('Shiprocket courier auto-select skipped', ['error' => $e->getMessage()]);
            }
        }

        if (empty($order->tracking_number)) {
            $awbPayload = [
                'shipment_id' => ctype_digit((string) $order->shiprocket_shipment_id)
                    ? (int) $order->shiprocket_shipment_id
                    : $order->shiprocket_shipment_id,
            ];
            if ($courierId) {
                $awbPayload['courier_id'] = $courierId;
            }

            $awbRes = $this->request('post', 'courier/assign/awb', $awbPayload);
            $awb    = $awbRes->json('response.data.awb_code');

            if (!$awbRes->successful() || empty($awb)) {
                $msg = (string) ($awbRes->json('response.data.awb_assign_error')
                    ?: $awbRes->json('message')
                    ?: 'Failed to assign AWB / courier.');
                throw new \RuntimeException('AWB assign failed: ' . $msg);
            }

            $assignedCourierId   = $awbRes->json('response.data.courier_company_id') ?: $courierId;
            $assignedCourierName = (string) ($awbRes->json('response.data.courier_name') ?: 'Shiprocket');

            $this->saveOrderAttributes($order, [
                'tracking_number'       => (string) $awb,
                'courier_partner'       => $assignedCourierName,
                'shiprocket_courier_id' => $assignedCourierId ? (int) $assignedCourierId : null,
                'shiprocket_awb_status' => 'AWB Assigned',
                'shiprocket_status'     => 'READY TO SHIP',
                'tracking_status'       => 'AWB Assigned',
                'tracking_last_updated' => now(),
                'shiprocket_last_error' => null,
            ]);
        }

        if (empty($order->pickup_scheduled_date)) {
            try {
                $shipmentIdVal = ctype_digit((string) $order->shiprocket_shipment_id)
                    ? (int) $order->shiprocket_shipment_id
                    : $order->shiprocket_shipment_id;

                $pickupRes = $this->request('post', 'courier/generate/pickup', [
                    'shipment_id' => [$shipmentIdVal],
                ]);

                if ($pickupRes->successful()) {
                    $pickupDate  = $pickupRes->json('response.pickup_scheduled_date')
                        ?: $pickupRes->json('pickup_scheduled_date')
                        ?: now()->addDay()->format('Y-m-d');
                    $pickupToken = $pickupRes->json('response.pickup_token_number')
                        ?: $pickupRes->json('pickup_token_number');

                    $this->saveOrderAttributes($order, [
                        'pickup_scheduled_date' => (string) $pickupDate,
                        'pickup_token_number'   => $pickupToken ? (string) $pickupToken : null,
                        'shiprocket_status'     => 'PICKUP SCHEDULED',
                        'tracking_status'       => 'Pickup Scheduled',
                        'tracking_last_updated' => now(),
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('Shiprocket pickup scheduling failed cleanly', [
                    'order_id' => $order->id,
                    'error'    => $e->getMessage(),
                ]);
            }
        }

        return [
            'success'               => true,
            'demo'                  => false,
            'shiprocket_order_id'   => $order->shiprocket_order_id,
            'shipment_id'           => $order->shiprocket_shipment_id,
            'courier_id'            => $order->shiprocket_courier_id,
            'courier_name'          => $order->courier_partner,
            'awb_code'              => $order->tracking_number,
            'pickup_scheduled_date' => $order->pickup_scheduled_date,
            'pickup_token_number'   => $order->pickup_token_number,
        ];
    }

    protected function applyStatusUpdate(
        Order $order,
        string $rawStatus,
        ?string $courierName = null,
        ?string $trackUrl = null,
        array $payload = []
    ): array {
        $normalized      = strtoupper(trim($rawStatus));
        $mappedOrderStat = $this->mapShiprocketToOrderStatus($normalized);

        $attributes = [
            'shiprocket_status'     => $normalized,
            'tracking_status'       => $rawStatus,
            'tracking_last_updated' => now(),
            'shiprocket_last_error' => null,
        ];

        if ($courierName !== null && $courierName !== '') {
            $attributes['courier_partner'] = $courierName;
        }
        if ($trackUrl !== null && $trackUrl !== '') {
            $attributes['shiprocket_tracking_url'] = $trackUrl;
        }
        if (!empty($payload)) {
            $attributes['shiprocket_meta'] = json_encode($payload);
        }

        DB::transaction(function () use ($order, &$attributes, $mappedOrderStat, $rawStatus) {
            $oldStatus = (string) $order->order_status;

            if ($mappedOrderStat !== null && $this->canTransitionOrderStatus($oldStatus, $mappedOrderStat)) {
                if ($mappedOrderStat === 'cancelled' && $oldStatus !== 'cancelled') {
                    $order->restoreStock();
                    $attributes['shiprocket_cancelled_at'] = now();
                }

                $attributes['order_status'] = $mappedOrderStat;
            }

            $this->saveOrderAttributes($order, $attributes);

            $remark = 'Shiprocket: ' . $rawStatus;
            $this->recordStatusRemark($order, (string) ($attributes['order_status'] ?? $oldStatus), $remark);
        });

        return [
            'shiprocket_status' => $normalized,
            'order_status'      => $order->order_status,
        ];
    }

    protected function mapShiprocketToOrderStatus(string $shiprocketStatus): ?string
    {
        return match (true) {
            str_contains($shiprocketStatus, 'DELIVERED') && !str_contains($shiprocketStatus, 'UNDELIVERED') && !str_contains($shiprocketStatus, 'RTO') => 'delivered',
            str_contains($shiprocketStatus, 'OUT FOR DELIVERY') => 'out_for_delivery',
            str_contains($shiprocketStatus, 'CANCEL') || str_contains($shiprocketStatus, 'RTO') => 'cancelled',
            str_contains($shiprocketStatus, 'SHIPPED')
                || str_contains($shiprocketStatus, 'IN TRANSIT')
                || str_contains($shiprocketStatus, 'PICKED UP')
                || str_contains($shiprocketStatus, 'PICKUP SCHEDULED')
                || str_contains($shiprocketStatus, 'DISPATCHED')
                || str_contains($shiprocketStatus, 'REACHED') => 'shipped',
            default => null,
        };
    }

    protected function canTransitionOrderStatus(string $from, string $to): bool
    {
        if ($from === $to || $from === 'cancelled' || $from === 'delivered') {
            return false;
        }

        $rank = [
            'pending'          => 1,
            'confirmed'        => 2,
            'packed'           => 3,
            'shipped'          => 4,
            'out_for_delivery' => 5,
            'delivered'        => 6,
            'cancelled'        => 99,
        ];

        return ($rank[$to] ?? 0) > ($rank[$from] ?? 0);
    }

    protected function demoTrackingResponse(string $awb, ?Order $order = null): array
    {
        $events = $order ? $this->localStatusEvents($order) : [];
        if (empty($events)) {
            $events = [
                [
                    'activity' => 'Shipment Manifested & Pickup Scheduled (Demo)',
                    'location' => 'Mumbai Hub',
                    'date'     => now()->toDateTimeString(),
                ],
            ];
        }

        return [
            'currentStatus' => $order?->tracking_status ?: ($order?->shiprocket_status ?: 'Pickup Scheduled (Demo)'),
            'trackUrl'      => $order?->shiprocket_tracking_url ?: url('/track-order?awb=' . urlencode($awb)),
            'courierName'   => $order?->courier_partner ?: 'Shiprocket Surface (Demo)',
            'events'        => $events,
        ];
    }

    protected function localStatusEvents(Order $order): array
    {
        $order->loadMissing('statusUpdates');

        $events = [];
        foreach ($order->statusUpdates as $update) {
            $events[] = [
                'activity' => $update->remark ?: ('Order ' . ucfirst(str_replace('_', ' ', (string) $update->status))),
                'location' => trim((string) $order->city) ?: 'Fulfillment Center',
                'date'     => optional($update->created_at)->toDateTimeString() ?? now()->toDateTimeString(),
            ];
        }

        if (empty($events)) {
            $events[] = [
                'activity' => 'Order Placed',
                'location' => trim((string) $order->city) ?: 'Glowia Store',
                'date'     => optional($order->created_at)->toDateTimeString() ?? now()->toDateTimeString(),
            ];
        }

        return $events;
    }

    protected function recordStatusRemark(Order $order, string $status, string $remark): void
    {
        $latest = $order->statusUpdates()->latest('id')->first();
        if ($latest && $latest->status === $status && $latest->remark === $remark) {
            return;
        }

        OrderStatusUpdate::create([
            'order_id' => $order->id,
            'status'   => $status,
            'remark'   => $remark,
        ]);
    }

    protected function saveOrderAttributes(Order $order, array $attributes): void
    {
        foreach ($attributes as $column => $value) {
            if (Schema::hasColumn('orders', $column)) {
                $order->{$column} = $value;
            }
        }

        $order->saveQuietly();
    }
}
