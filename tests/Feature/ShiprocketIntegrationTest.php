<?php

namespace Tests\Feature;

use App\Models\CustomerAccount;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\ShiprocketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ShiprocketIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        Mail::fake();
    }

    private function actAsCustomer(CustomerAccount $customer): void
    {
        $this->withoutMiddleware(\Illuminate\Auth\Middleware\Authenticate::class);
        $this->app['events']->listen(
            \Illuminate\Routing\Events\RouteMatched::class,
            static function (\Illuminate\Routing\Events\RouteMatched $event) use ($customer) {
                $event->request->setUserResolver(static fn () => $customer);
            }
        );
    }

    private function createCustomerWithProduct(): array
    {
        $customer = CustomerAccount::create([
            'full_name'   => 'Aanya Verma',
            'name'        => 'Aanya Verma',
            'email'       => 'aanya@example.com',
            'phone'       => '9876543210',
            'is_verified' => true,
        ]);

        $address = CustomerAddress::create([
            'customer_id' => $customer->id,
            'label'       => 'Home',
            'full_name'   => 'Aanya Verma',
            'phone'       => '9876543210',
            'address'     => '221B Marine Drive',
            'city'        => 'Mumbai',
            'state'       => 'Maharashtra',
            'pincode'     => '400001',
            'is_default'  => true,
        ]);

        $product = Product::create([
            'name'          => 'Solitaire Sterling Ring',
            'selling_price' => 2500,
            'stock_qty'     => 10,
            'status'        => true,
        ]);

        return [$customer, $address, $product];
    }

    public function test_demo_mode_defaults_work_without_external_http_calls(): void
    {
        Http::fake();

        config([
            'services.shiprocket.enabled'        => false,
            'services.shiprocket.mode'           => 'demo',
            'services.shiprocket.email'          => null,
            'services.shiprocket.password'       => null,
            'services.shiprocket.pickup_pincode' => null,
        ]);

        $res = $this->getJson('/api/shipping/serviceability?pincode=400001');
        $res->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('serviceable', true)
            ->assertJsonPath('demo', true);

        $bad = $this->getJson('/api/shipping/serviceability?pincode=999999');
        $bad->assertOk()
            ->assertJsonPath('serviceable', false);

        $calc = $this->postJson('/api/shipping/calculate', [
            'pincode'        => '400001',
            'weight'         => 0.3,
            'declared_value' => 2500,
        ]);
        $calc->assertOk()
            ->assertJsonPath('enabled', false)
            ->assertJsonPath('shipping_charge', 0);

        Http::assertNothingSent();
    }

    public function test_existing_checkout_succeeds_even_when_shiprocket_disabled_or_failing(): void
    {
        [$customer, $address, $product] = $this->createCustomerWithProduct();
        $this->actAsCustomer($customer);

        // 1. Disabled demo config
        config([
            'services.shiprocket.enabled' => false,
            'services.shiprocket.mode'    => 'demo',
        ]);

        $codRes = $this->postJson('/api/checkout/place', [
            'buy_now_product_id' => $product->id,
            'qty'                => 1,
            'address_id'         => $address->id,
            'full_name'          => $address->full_name,
            'phone'              => $address->phone,
            'email'              => $customer->email,
            'pincode'            => $address->pincode,
            'state'              => $address->state,
            'city'               => $address->city,
            'address'            => $address->address,
            'payment_method'     => 'COD',
        ]);

        $codRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('shipping_charge', 0);

        $this->assertDatabaseHas('orders', [
            'customer_id'     => $customer->id,
            'shipping_charge' => 0,
            'tracking_number' => null,
        ]);

        // 2. Live mode enabled, but Shiprocket external API fails with 500
        config([
            'services.shiprocket.enabled'        => true,
            'services.shiprocket.mode'           => 'live',
            'services.shiprocket.email'          => 'ops@glowia.test',
            'services.shiprocket.password'       => 'secret',
            'services.shiprocket.pickup_pincode' => '400001',
        ]);

        Http::fake([
            'apiv2.shiprocket.in/*' => Http::response(['message' => 'Service unavailable'], 500),
        ]);

        $resilientCod = $this->postJson('/api/checkout/place', [
            'buy_now_product_id' => $product->id,
            'qty'                => 1,
            'address_id'         => $address->id,
            'full_name'          => $address->full_name,
            'phone'              => $address->phone,
            'email'              => $customer->email,
            'pincode'            => $address->pincode,
            'state'              => $address->state,
            'city'               => $address->city,
            'address'            => $address->address,
            'payment_method'     => 'COD',
        ]);

        $resilientCod->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('shipping_charge', 0);
    }

    public function test_live_mode_auth_serviceability_shipment_duplicate_prevention_tracking_and_cancel(): void
    {
        [$customer, $address, $product] = $this->createCustomerWithProduct();
        $this->actAsCustomer($customer);

        config([
            'services.shiprocket.enabled'        => true,
            'services.shiprocket.mode'           => 'live',
            'services.shiprocket.email'          => 'ops@glowia.test',
            'services.shiprocket.password'       => 'secret',
            'services.shiprocket.pickup'         => 'Primary',
            'services.shiprocket.pickup_pincode' => '400001',
            'services.shiprocket.base_url'       => 'https://apiv2.shiprocket.in/v1/external',
            'services.shiprocket.webhook_secret' => 'wh-secret-123',
        ]);

        Http::fake([
            'apiv2.shiprocket.in/v1/external/auth/login' => Http::response([
                'token' => 'sr-jwt-token-123',
            ], 200),
            'apiv2.shiprocket.in/v1/external/courier/serviceability/*' => Http::response([
                'status' => 200,
                'data'   => [
                    'available_courier_companies' => [
                        [
                            'courier_company_id'      => 44,
                            'courier_name'            => 'Delhivery Air',
                            'rate'                    => 75.0,
                            'freight_charge'          => 75.0,
                            'cod_charges'             => 0,
                            'estimated_delivery_days' => '3',
                            'etd'                     => '2026-12-05',
                        ],
                    ],
                ],
            ], 200),
            'apiv2.shiprocket.in/v1/external/orders/create/adhoc' => Http::response([
                'order_id'    => 998877,
                'shipment_id' => 554433,
            ], 200),
            'apiv2.shiprocket.in/v1/external/courier/assign/awb' => Http::response([
                'awb_assign_status' => 1,
                'response'          => [
                    'data' => [
                        'awb_code'           => 'AWBSR009988',
                        'courier_company_id' => 44,
                        'courier_name'       => 'Delhivery Air',
                    ],
                ],
            ], 200),
            'apiv2.shiprocket.in/v1/external/courier/generate/pickup' => Http::response([
                'pickup_status' => 1,
                'response'      => [
                    'pickup_scheduled_date' => '2026-12-02 10:00:00',
                    'pickup_token_number'   => 'PKP-9988',
                ],
            ], 200),
            'apiv2.shiprocket.in/v1/external/courier/track/awb/*' => Http::response([
                'tracking_data' => [
                    'track_url'                 => 'https://shiprocket.co/tracking/AWBSR009988',
                    'shipment_track'            => [
                        [
                            'current_status' => 'IN TRANSIT',
                            'courier_name'   => 'Delhivery Air',
                        ],
                    ],
                    'shipment_track_activities' => [
                        [
                            'date'     => '2026-12-02 14:30:00',
                            'activity' => 'In Transit to Destination Hub',
                            'location' => 'Mumbai Hub',
                        ],
                    ],
                ],
            ], 200),
            'apiv2.shiprocket.in/v1/external/orders/cancel' => Http::response([
                'status'  => 200,
                'message' => 'Order cancelled successfully',
            ], 200),
        ]);

        // 1. Serviceability + charge calculation during checkout
        $calcRes = $this->postJson('/api/shipping/calculate', [
            'pincode'        => '400001',
            'weight'         => 0.3,
            'declared_value' => 2500,
            'payment_method' => 'ONLINE',
        ]);
        $calcRes->assertOk()
            ->assertJsonPath('serviceable', true)
            ->assertJsonPath('shipping_charge', 75)
            ->assertJsonPath('courier_id', 44)
            ->assertJsonPath('courier_name', 'Delhivery Air');

        // 2. Place COD order using live rate
        $placeRes = $this->postJson('/api/checkout/place', [
            'buy_now_product_id' => $product->id,
            'qty'                => 1,
            'address_id'         => $address->id,
            'full_name'          => $address->full_name,
            'phone'              => $address->phone,
            'email'              => $customer->email,
            'pincode'            => $address->pincode,
            'state'              => $address->state,
            'city'               => $address->city,
            'address'            => $address->address,
            'payment_method'     => 'COD',
        ]);
        $placeRes->assertOk()
            ->assertJsonPath('shipping_charge', 75);

        $order = Order::firstOrFail();
        $this->assertEquals(2575.0, (float) $order->total_amount);

        // 3. Ship order + verify duplicate prevention
        $service = app(ShiprocketService::class);
        $firstShip = $service->ship($order);
        $this->assertTrue($firstShip['success']);
        $this->assertEquals('AWBSR009988', $firstShip['awb_code']);
        $this->assertEquals('Delhivery Air', $firstShip['courier_name']);
        $this->assertEquals('PKP-9988', $firstShip['pickup_token_number']);

        $secondShip = $service->ship($order);
        $this->assertTrue($secondShip['duplicate_prevented'] ?? false);

        // 1 login (cached) + 2 serviceability (calc + place) + 1 adhoc + 1 awb + 1 pickup = 6; duplicate ship sends 0 extra calls
        Http::assertSentCount(6);
    }

    public function test_tracking_webhook_and_shipment_cancellation_end_to_end(): void
    {
        [$customer, $address, $product] = $this->createCustomerWithProduct();
        $this->actAsCustomer($customer);

        config([
            'services.shiprocket.enabled'        => true,
            'services.shiprocket.mode'           => 'live',
            'services.shiprocket.email'          => 'ops@glowia.test',
            'services.shiprocket.password'       => 'secret',
            'services.shiprocket.pickup_pincode' => '400001',
            'services.shiprocket.webhook_secret' => 'wh-secret-123',
        ]);

        Http::fake([
            'apiv2.shiprocket.in/v1/external/auth/login' => Http::response(['token' => 'tok'], 200),
            'apiv2.shiprocket.in/v1/external/courier/track/awb/*' => Http::response([
                'tracking_data' => [
                    'track_url'      => 'https://shiprocket.co/tracking/AWBSR777',
                    'shipment_track' => [
                        ['current_status' => 'OUT FOR DELIVERY', 'courier_name' => 'Delhivery Air'],
                    ],
                    'shipment_track_activities' => [
                        ['date' => '2026-12-03 09:00:00', 'activity' => 'Out for delivery', 'location' => 'Mumbai'],
                    ],
                ],
            ], 200),
            'apiv2.shiprocket.in/v1/external/orders/cancel' => Http::response(['message' => 'Cancelled'], 200),
        ]);

        $order = Order::create([
            'customer_id'            => $customer->id,
            'order_id'               => 'GJ-0077',
            'first_name'             => 'Aanya',
            'last_name'              => 'Verma',
            'email'                  => $customer->email,
            'phone'                  => $customer->phone,
            'address_line_1'         => $address->address,
            'city'                   => $address->city,
            'state'                  => $address->state,
            'country'                => 'India',
            'pincode'                => $address->pincode,
            'payment_method'         => 'COD',
            'subtotal'               => 2500,
            'shipping_charge'        => 75,
            'total_amount'           => 2575,
            'order_status'           => 'confirmed',
            'payment_status'         => 'pending',
            'tracking_number'        => 'AWBSR777',
            'courier_partner'        => 'Delhivery Air',
            'shiprocket_order_id'    => '991100',
            'shiprocket_shipment_id' => '881100',
            'stock_reduced'          => true,
        ]);

        OrderItem::create([
            'order_id'     => $order->id,
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'price'        => 2500,
            'qty'          => 1,
            'total_price'  => 2500,
        ]);

        $product->decrement('stock_qty', 1);

        // Tracking endpoint updates order status to out_for_delivery
        $trackRes = $this->getJson('/api/orders/GJ-0077/tracking');
        $trackRes->assertOk()
            ->assertJsonPath('status', 'out_for_delivery')
            ->assertJsonPath('tracking.current_status', 'OUT FOR DELIVERY');

        // Webhook with invalid secret returns 401
        $badHook = $this->postJson('/api/webhooks/shiprocket', [
            'awb'            => 'AWBSR777',
            'current_status' => 'DELIVERED',
        ], ['x-api-key' => 'wrong']);
        $badHook->assertStatus(401);

        // Webhook with valid secret transitions status
        $okHook = $this->postJson('/api/webhooks/shiprocket', [
            'awb'            => 'AWBSR777',
            'current_status' => 'IN TRANSIT',
        ], ['x-api-key' => 'wh-secret-123']);
        $okHook->assertOk();

        // Cancel order + shipment via API and verify stock restored
        $cancelRes = $this->postJson('/api/orders/GJ-0077/cancel', [
            'reason' => 'Changed delivery plan',
        ]);
        $cancelRes->assertOk()
            ->assertJsonPath('status', 'cancelled')
            ->assertJsonPath('shipment.remote', true);

        $product->refresh();
        $this->assertEquals(10, $product->stock_qty);
        $this->assertDatabaseHas('orders', [
            'id'                => $order->id,
            'order_status'      => 'cancelled',
            'shiprocket_status' => 'CANCELED',
        ]);

        Http::assertSent(fn (HttpClientRequest $req) => str_contains($req->url(), 'orders/cancel'));
    }
}
