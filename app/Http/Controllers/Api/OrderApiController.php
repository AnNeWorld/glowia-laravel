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
        $orders = Order::where('customer_id', $r->user()->id)
            ->latest()
            ->get();

        $items = OrderItem::whereIn('order_id', $orders->pluck('id'))
            ->get()
            ->groupBy('order_id');

        $products = Product::whereIn('id', $items->flatten()->pluck('product_id')->unique())
            ->get()
            ->keyBy('id');

        $data = $orders->map(function ($o) use ($items, $products) {
            return [
                'id'             => $o->id,
                'order_id'       => $o->order_id,            // GJ-0001
                'status'         => $o->order_status,
                'payment_method' => $o->payment_method,
                'payment_status' => $o->payment_status,
                'total'          => (float) $o->total_amount,
                'created_at'     => $o->created_at,
                'items'          => ($items[$o->id] ?? collect())->map(function ($i) use ($products) {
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
        })->values();

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }
}