<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderStatusUpdate;
use App\Models\Product;
use App\Services\ShiprocketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShippingApiController extends Controller
{
    public function __construct(private readonly ShiprocketService $shiprocket)
    {
    }

    // GET|POST /api/shipping/serviceability
    public function serviceability(Request $r)
    {
        $pincode = (string) ($r->input('pincode') ?? $r->query('pincode', ''));
        $weight  = (float) ($r->input('weight') ?? $r->query('weight', ShiprocketService::DEFAULT_WEIGHT_KG));
        $cod     = filter_var($r->input('cod', $r->query('cod', false)), FILTER_VALIDATE_BOOL);
        $value   = (float) ($r->input('declared_value', $r->query('declared_value', 0)));
        $courier = $r->filled('courier_id') ? (int) $r->input('courier_id') : null;

        try {
            $result = $this->shiprocket->checkServiceability($pincode, $weight, $cod, $value, $courier);

            return response()->json($result, $result['success'] ? 200 : 422);
        } catch (\Throwable $e) {
            Log::warning('Shipping serviceability check error', ['error' => $e->getMessage()]);

            return response()->json([
                'success'         => false,
                'serviceable'     => false,
                'shipping_charge' => 0.0,
                'message'         => $e->getMessage(),
            ], 502);
        }
    }

    // GET|POST /api/shipping/calculate
    public function calculate(Request $r)
    {
        $pincode = trim((string) ($r->input('pincode') ?? $r->query('pincode', '')));
        $user    = $r->user();

        if ($pincode === '' && $user && $r->filled('address_id')) {
            $addr    = CustomerAddress::where('customer_id', $user->id)->find($r->input('address_id'));
            $pincode = (string) ($addr?->pincode ?? '');
        }

        if ($pincode === '' && $user) {
            $addr    = CustomerAddress::where('customer_id', $user->id)->orderByDesc('is_default')->first();
            $pincode = (string) ($addr?->pincode ?? '');
        }

        $weight = (float) ($r->input('weight') ?? $r->query('weight', 0));
        $value  = (float) ($r->input('declared_value') ?? $r->query('declared_value', 0));

        if ($user && ($weight <= 0 || $value <= 0)) {
            [$calcWeight, $calcValue] = $this->resolveUserCartWeightAndValue($r, $user->id);
            if ($weight <= 0) {
                $weight = $calcWeight;
            }
            if ($value <= 0) {
                $value = $calcValue;
            }
        }

        $weight        = $weight > 0 ? $weight : ShiprocketService::DEFAULT_WEIGHT_KG;
        $paymentMethod = strtoupper((string) ($r->input('payment_method') ?? $r->query('payment_method', 'ONLINE')));
        $isCod         = $paymentMethod === 'COD' || filter_var($r->input('cod', false), FILTER_VALIDATE_BOOL);
        $courierId     = $r->filled('courier_id') ? (int) $r->input('courier_id') : null;

        $result = $this->shiprocket->calculateShippingCharge($pincode, $weight, $isCod, $value, $courierId);

        return response()->json($result);
    }

    // GET /api/orders/{id}/tracking
    public function trackOrder(Request $r, string $id)
    {
        $order = $this->findCustomerOrder($r->user()->id, $id);
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
        }

        try {
            $tracking = $this->shiprocket->trackOrder($order);
            $order->refresh()->loadMissing('statusUpdates');

            return response()->json([
                'success'  => true,
                'order_id' => $order->order_id,
                'status'   => $order->order_status,
                'tracking' => $tracking,
                'steps'    => $this->buildTimelineSteps($order, $tracking['events'] ?? []),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Order tracking failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);

            return response()->json([
                'success'  => true,
                'order_id' => $order->order_id,
                'status'   => $order->order_status,
                'tracking' => [
                    'tracking_number'   => $order->tracking_number,
                    'courier_partner'   => $order->courier_partner,
                    'current_status'    => $order->tracking_status ?: ucfirst((string) $order->order_status),
                    'shiprocket_status' => $order->shiprocket_status,
                    'events'            => [],
                    'fallback'          => true,
                ],
                'steps' => $this->buildTimelineSteps($order, []),
            ]);
        }
    }

    // POST /api/orders/{id}/cancel
    public function cancelOrderShipment(Request $r, string $id)
    {
        $order = $this->findCustomerOrder($r->user()->id, $id);
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
        }

        if ($order->order_status === 'delivered') {
            return response()->json(['success' => false, 'message' => 'Delivered orders cannot be cancelled.'], 422);
        }

        if ($order->order_status === 'cancelled') {
            return response()->json([
                'success'  => true,
                'message'  => 'Order is already cancelled.',
                'order_id' => $order->order_id,
                'status'   => $order->order_status,
            ]);
        }

        $reason = trim((string) $r->input('reason', 'Cancelled by customer'));

        try {
            $shipmentResult = $this->shiprocket->cancelShipment($order, $reason);

            DB::transaction(function () use ($order, $reason) {
                $order->restoreStock();
                $order->order_status = 'cancelled';
                $order->save();

                OrderStatusUpdate::create([
                    'order_id' => $order->id,
                    'status'   => 'cancelled',
                    'remark'   => $reason !== '' ? $reason : 'Cancelled by customer',
                ]);
            });

            return response()->json([
                'success'  => true,
                'message'  => 'Order and shipment cancelled successfully.',
                'order_id' => $order->order_id,
                'status'   => 'cancelled',
                'shipment' => $shipmentResult,
            ]);
        } catch (\Throwable $e) {
            Log::error('Order/shipment cancellation failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }

    // POST /api/webhooks/shiprocket
    public function webhook(Request $r)
    {
        $secret = $r->header('x-api-key') ?? $r->header('X-Shiprocket-Secret');
        $result = $this->shiprocket->handleWebhook($r->all(), $secret);

        return response()->json($result, $result['status'] ?? 200);
    }

    protected function findCustomerOrder(int $customerId, string $identifier): ?Order
    {
        $query = Order::where('customer_id', $customerId);

        if (ctype_digit($identifier)) {
            return $query->where('id', (int) $identifier)->first();
        }

        return $query->where('order_id', $identifier)->first();
    }

    protected function resolveUserCartWeightAndValue(Request $r, int $customerId): array
    {
        if ($r->filled('buy_now_product_id')) {
            $product = Product::find($r->input('buy_now_product_id'));
            if ($product) {
                $qty   = max(1, (int) $r->input('qty', 1));
                $price = (float) ($product->discount_price ?? $product->selling_price ?? $product->price ?? 0);

                return [max(ShiprocketService::DEFAULT_WEIGHT_KG, $qty * 0.25), $price * $qty];
            }
        }

        $cart = Cart::with('items.product')->where('customer_id', $customerId)->first();
        if (!$cart || $cart->items->isEmpty()) {
            return [ShiprocketService::DEFAULT_WEIGHT_KG, 0.0];
        }

        $units = max(1, (int) $cart->items->sum('qty'));
        $value = (float) $cart->items->sum('total_price');

        return [max(ShiprocketService::DEFAULT_WEIGHT_KG, $units * 0.25), $value];
    }

    protected function buildTimelineSteps(Order $order, array $events): array
    {
        $status = strtolower((string) $order->order_status);
        $steps  = [
            [
                'title'       => 'Order Placed',
                'subtitle'    => 'Order #' . $order->order_id . ' received',
                'isCompleted' => true,
            ],
            [
                'title'       => 'Confirmed',
                'subtitle'    => $order->tracking_number
                    ? 'Courier: ' . ($order->courier_partner ?: 'Shiprocket')
                    : 'Order confirmation',
                'isCompleted' => in_array($status, ['confirmed', 'packed', 'shipped', 'out_for_delivery', 'delivered'], true),
            ],
            [
                'title'       => 'Shipped',
                'subtitle'    => $order->tracking_number
                    ? 'AWB: ' . $order->tracking_number
                    : 'Awaiting dispatch',
                'isCompleted' => in_array($status, ['shipped', 'out_for_delivery', 'delivered'], true),
            ],
            [
                'title'       => 'Out for Delivery',
                'subtitle'    => $order->tracking_status ?: 'Courier on the way',
                'isCompleted' => in_array($status, ['out_for_delivery', 'delivered'], true),
            ],
            [
                'title'       => $status === 'cancelled' ? 'Cancelled' : 'Delivered',
                'subtitle'    => $status === 'cancelled'
                    ? 'Order cancelled'
                    : ($status === 'delivered' ? 'Package delivered' : 'Scheduled delivery'),
                'isCompleted' => in_array($status, ['delivered', 'cancelled'], true),
            ],
        ];

        return $steps;
    }
}
