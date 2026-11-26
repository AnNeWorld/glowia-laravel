<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartApiController extends Controller
{
    private const MAX_QTY = 10;

    private function cart(Request $r): Cart
    {
        return Cart::firstOrCreate(
            ['session_id' => 'app-' . $r->user()->id],
            ['total_amount' => 0]
        );
    }

    private function unitPrice(Product $p): float
    {
        $sell = (float) $p->selling_price;
        $disc = (float) $p->discount_price;
        return ($disc > 0 && $disc < $sell) ? $disc : $sell;
    }

    private function syncTotal(Cart $cart): void
    {
        $cart->update(['total_amount' => CartItem::where('cart_id', $cart->id)->sum('total_price')]);
    }

    private function payload(Request $r)
    {
        $cart  = $this->cart($r);
        $items = CartItem::where('cart_id', $cart->id)->latest()->get();
        $prods = Product::whereIn('id', $items->pluck('product_id'))->get()->keyBy('id');

        $lines = $items->map(function ($i) use ($prods) {
            $p    = $prods->get($i->product_id);
            $sell = $p ? (float) $p->selling_price : (float) $i->price;
            return [
                'product_id' => $i->product_id,
                'name'       => $i->product_name,
                'image'      => $p ? data_get($p, 'image_urls.0') : null,
                'price'      => (float) $i->price,
                'mrp'        => (float) $i->price < $sell ? $sell : null,
                'quantity'   => (int) $i->qty,
                'line_total' => (float) $i->total_price,
                'in_stock'   => $p && (int) $p->stock_qty > 0,
            ];
        })->values();

        return response()->json([
            'success'  => true,
            'items'    => $lines,
            'count'    => $lines->sum('quantity'),
            'subtotal' => round($lines->sum('line_total'), 2),
        ]);
    }

    public function index(Request $r)
    {
        return $this->payload($r);
    }

    public function add(Request $r)
    {
        $data = $r->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1|max:' . self::MAX_QTY,
        ]);

        $product = Product::findOrFail($data['product_id']);
        $stock   = (int) $product->stock_qty;

        if ($stock < 1) {
            return response()->json(['success' => false, 'message' => 'Product is out of stock'], 422);
        }

        $cart  = $this->cart($r);
        $price = $this->unitPrice($product);
        $item  = CartItem::where('cart_id', $cart->id)->where('product_id', $product->id)->first();

        $qty = min(($item->qty ?? 0) + ($data['quantity'] ?? 1), self::MAX_QTY, $stock);

        if ($item) {
            $item->update(['qty' => $qty, 'price' => $price, 'total_price' => $qty * $price]);
        } else {
            CartItem::create([
                'cart_id'       => $cart->id,
                'product_id'    => $product->id,
                'product_name'  => $product->name,
                'product_image' => !empty($product->images) ? $product->images[0] : null,
                'qty'           => $qty,
                'price'         => $price,
                'total_price'   => $qty * $price,
            ]);
        }

        $this->syncTotal($cart);
        return $this->payload($r);
    }

    public function update(Request $r, $productId)
    {
        $data = $r->validate(['quantity' => 'required|integer|min:1|max:' . self::MAX_QTY]);

        $cart    = $this->cart($r);
        $item    = CartItem::where('cart_id', $cart->id)->where('product_id', $productId)->firstOrFail();
        $product = Product::find($productId);

        $qty = min($data['quantity'], max(1, (int) optional($product)->stock_qty));
        $item->update(['qty' => $qty, 'total_price' => $qty * $item->price]);

        $this->syncTotal($cart);
        return $this->payload($r);
    }

    public function remove(Request $r, $productId)
    {
        $cart = $this->cart($r);
        CartItem::where('cart_id', $cart->id)->where('product_id', $productId)->delete();

        $this->syncTotal($cart);
        return $this->payload($r);
    }

    public function clear(Request $r)
    {
        $cart = $this->cart($r);
        CartItem::where('cart_id', $cart->id)->delete();

        $this->syncTotal($cart);
        return $this->payload($r);
    }
}