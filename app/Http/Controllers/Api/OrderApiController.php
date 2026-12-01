<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderApiController extends Controller
{
    // GET /orders  -> logged-in customer ke saare orders
    public function index(Request $r)
    {
        $orders = Order::with('statusUpdates')
            ->where('customer_id', $r->user()->id)
            ->latest()
            ->get();

        $items = OrderItem::whereIn('order_id', $orders->pluck('id'))
            ->get()
            ->groupBy('order_id');

        $products = Product::whereIn('id', $items->flatten()->pluck('product_id')->unique())
            ->get()
            ->keyBy('id');

        $data = $orders->map(function ($o) use ($items, $products) {
            return $this->serializeOrder($o, $items[$o->id] ?? collect(), $products);
        })->values();

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }

    // GET /orders/{id}
    public function show(Request $r, string $id)
    {
        $query = Order::with('statusUpdates')
            ->where('customer_id', $r->user()->id);

        $order = ctype_digit($id)
            ? $query->where('id', (int) $id)->first()
            : $query->where('order_id', $id)->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        $orderItems = OrderItem::where('order_id', $order->id)->get();
        $products   = Product::whereIn('id', $orderItems->pluck('product_id')->unique())
            ->get()
            ->keyBy('id');

        return response()->json([
            'success' => true,
            'data'    => $this->serializeOrder($order, $orderItems, $products),
        ]);
    }

    protected function serializeOrder(Order $o, $orderItems, $products): array
    {
        $addressParts = array_filter([
            $o->address_line_1,
            $o->address_line_2,
            $o->city,
            $o->state,
            $o->pincode,
        ], fn ($part) => trim((string) $part) !== '');

        return [
            'id'                    => $o->id,
            'order_id'              => $o->order_id,            // GJ-0001
            'status'                => $o->order_status,
            'payment_method'        => $o->payment_method,
            'payment_status'        => $o->payment_status,
            'subtotal'              => (float) $o->subtotal,
            'shipping_charge'       => (float) $o->shipping_charge,
            'total'                 => (float) $o->total_amount,
            'tracking_number'       => $o->tracking_number,
            'courier_partner'       => $o->courier_partner,
            'tracking_status'       => $o->tracking_status,
            'shiprocket_order_id'   => $o->shiprocket_order_id,
            'shiprocket_shipment_id'=> $o->shiprocket_shipment_id,
            'shiprocket_status'     => $o->shiprocket_status,
            'pickup_scheduled_date' => $o->pickup_scheduled_date,
            'tracking_url'          => $o->shiprocket_tracking_url,
            'delivery_address'      => implode(', ', $addressParts),
            'created_at'            => $o->created_at,
            'tracking_steps'        => $this->buildTrackingSteps($o),
            'items'                 => $orderItems->map(function ($i) use ($products) {
                $p = $products->get($i->product_id);

                return [
                    'product_id' => $i->product_id,
                    'name'       => $i->product_name,
                    'image'      => $p
                        ? data_get($p, 'image_urls.0')
                        : ($i->product_image ? url('public/storage/' . $i->product_image) : null),
                    'price'      => (float) $i->price,
                    'quantity'   => (int) $i->qty,
                ];
            })->values(),
        ];
    }

    protected function buildTrackingSteps(Order $order): array
    {
        $status = strtolower((string) $order->order_status);

        return [
            [
                'title'       => 'Order Placed',
                'subtitle'    => 'Order #' . $order->order_id . ' received',
                'isCompleted' => true,
            ],
            [
                'title'       => 'Confirmed',
                'subtitle'    => $order->courier_partner
                    ? 'Assigned: ' . $order->courier_partner
                    : 'Confirmed & ready for processing',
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
                'subtitle'    => $order->tracking_status ?: 'Courier in transit',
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
    }
}
