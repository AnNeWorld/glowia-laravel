<?php

namespace Tests\Feature;

use App\Models\CustomerAccount;
use App\Models\CustomerAddress;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RazorpayIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        Mail::fake();
    }

    public function test_razorpay_env_key_is_configured_and_order_verify_flow_works_with_mock(): void
    {
        config([
            'services.razorpay.key'    => 'rzp_test_mock_key_123',
            'services.razorpay.secret' => 'mock_razorpay_secret_123',
        ]);

        $this->assertSame('rzp_test_mock_key_123', trim((string) config('services.razorpay.key')));
        $this->assertSame('mock_razorpay_secret_123', trim((string) config('services.razorpay.secret')));

        $customer = CustomerAccount::create([
            'full_name'   => 'Meera Sharma',
            'name'        => 'Meera Sharma',
            'email'       => 'meera@example.com',
            'phone'       => '9876543210',
            'is_verified' => true,
        ]);

        $address = CustomerAddress::create([
            'customer_id' => $customer->id,
            'label'       => 'Home',
            'full_name'   => 'Meera Sharma',
            'phone'       => '9876543210',
            'address'     => '101 Ring Road',
            'city'        => 'Mumbai',
            'state'       => 'Maharashtra',
            'pincode'     => '400001',
            'is_default'  => true,
        ]);

        $product = Product::create([
            'name'          => 'Diamond Stud Earrings',
            'selling_price' => 3000,
            'stock_qty'     => 5,
            'status'        => true,
        ]);

        $this->withoutMiddleware(\Illuminate\Auth\Middleware\Authenticate::class);
        $this->app['events']->listen(
            RouteMatched::class,
            static fn (RouteMatched $e) => $e->request->setUserResolver(static fn () => $customer)
        );

        Http::fake([
            'api.razorpay.com/v1/orders' => Http::response([
                'id'       => 'order_mock_rzp_100',
                'amount'   => 300000,
                'currency' => 'INR',
            ], 200),
        ]);

        $orderRes = $this->postJson('/api/checkout/razorpay-order', [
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
            'payment_method'     => 'ONLINE',
        ]);

        $orderRes->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('key', 'rzp_test_mock_key_123')
            ->assertJsonPath('order_id', 'order_mock_rzp_100')
            ->assertJsonPath('amount', 300000);

        $this->assertStringNotContainsString(
            'mock_razorpay_secret_123',
            (string) $orderRes->getContent()
        );

        $rzpOrderId   = 'order_mock_rzp_100';
        $rzpPaymentId = 'pay_mock_100';
        $signature    = hash_hmac(
            'sha256',
            $rzpOrderId . '|' . $rzpPaymentId,
            'mock_razorpay_secret_123'
        );

        $verifyRes = $this->postJson('/api/checkout/razorpay-verify', [
            'rzp_order_id'   => $rzpOrderId,
            'rzp_payment_id' => $rzpPaymentId,
            'rzp_signature'  => $signature,
        ]);

        $verifyRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('payment', 'ONLINE');

        $this->assertDatabaseHas('orders', [
            'customer_id'    => $customer->id,
            'transaction_id' => $rzpPaymentId,
            'payment_status' => 'paid',
        ]);
    }

    public function test_guest_showcase_web_razorpay_order_and_verify_succeeds_without_sanctum_token(): void
    {
        config([
            'services.razorpay.key'    => 'rzp_test_mock_key_123',
            'services.razorpay.secret' => 'mock_razorpay_secret_123',
        ]);

        Http::fake([
            'api.razorpay.com/v1/orders' => Http::response([
                'id'       => 'order_web_guest_1',
                'amount'   => 249900,
                'currency' => 'INR',
            ], 200),
        ]);

        $orderRes = $this->postJson('/api/checkout/razorpay-order', [
            'full_name'      => 'Kavya Joshi',
            'phone'          => '9876543210',
            'email'          => 'kavya@example.com',
            'pincode'        => '400001',
            'state'          => 'Maharashtra',
            'city'           => 'Mumbai',
            'address'        => '15 Marine Drive, Mumbai',
            'payment_method' => 'ONLINE',
            'amount'         => 2499,
            'items'          => [
                ['name' => 'Aurora Ring', 'price' => 2499, 'quantity' => 1],
            ],
        ]);

        $orderRes->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('key', 'rzp_test_mock_key_123')
            ->assertJsonPath('order_id', 'order_web_guest_1')
            ->assertJsonPath('amount', 249900);

        $sig = hash_hmac(
            'sha256',
            'order_web_guest_1|pay_web_guest_1',
            'mock_razorpay_secret_123'
        );

        $verifyRes = $this->postJson('/api/checkout/razorpay-verify', [
            'rzp_order_id'   => 'order_web_guest_1',
            'rzp_payment_id' => 'pay_web_guest_1',
            'rzp_signature'  => $sig,
        ]);

        $verifyRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('payment', 'ONLINE');

        $this->assertDatabaseHas('orders', [
            'email'          => 'kavya@example.com',
            'transaction_id' => 'pay_web_guest_1',
            'payment_status' => 'paid',
        ]);
    }
}
