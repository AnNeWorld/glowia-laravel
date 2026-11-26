<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;

class CartController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | VIEW CART
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $sessionId = session()->getId();

        $cart = Cart::with('items')
                    ->where('session_id', $sessionId)
                    ->first();

        return view('cart.index', compact('cart'));
    }



public function decrease(Request $request)
{
    $item = CartItem::findOrFail($request->item_id);   // remove() jaisa hi, item id se
    $cart = Cart::find($item->cart_id);

    if ($item->qty > 1) {
        $item->qty -= 1;
        $item->total_price = $item->qty * $item->price;
        $item->save();
    } else {
        $item->delete();   // qty 1 thi aur - dabaya -> item cart se hat gaya
    }

    $this->updateCartTotal($cart);

    return response()->json([
        'success' => true,
        'message' => 'Cart updated',
        'count'   => CartItem::where('cart_id', $cart->id)->sum('qty'),
    ]);
}




    /*
    |--------------------------------------------------------------------------
    | ADD TO CART
    |--------------------------------------------------------------------------
    */
    // public function add(Request $request)
    // {
    //     $product = Product::findOrFail($request->product_id);

    //     $sessionId = session()->getId();

    //     $cart = Cart::firstOrCreate(
    //         ['session_id' => $sessionId],
    //         ['total_amount' => 0]
    //     );

    //     $item = CartItem::where('cart_id', $cart->id)
    //                     ->where('product_id', $product->id)
    //                     ->first();

    //     if ($item) {
    //         $item->qty += 1;
    //         $item->total_price = $item->qty * $item->price;
    //         $item->save();
    //     } else {
    //         CartItem::create([
    //             'cart_id'       => $cart->id,
    //             'product_id'    => $product->id,
    //             'product_name'  => $product->name,
    //             'product_image' => !empty($product->images) ? $product->images[0] : null,
    //             'qty'           => 1,
    //             'price'         => $product->selling_price,
    //             'total_price'   => $product->selling_price
    //         ]);
    //     }

    //     $this->updateCartTotal($cart);

    //     $cartCount = CartItem::where('cart_id', $cart->id)
    //                          ->sum('qty');

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Product Added',
    //         'count'   => $cartCount
    //     ]);
    // }
    
    
    public function add(Request $request)
{
    $product = Product::findOrFail($request->product_id);
    $qty = max(1, (int) $request->input('quantity', 1));

    $price = ($product->discount_price && $product->discount_price > 0 && $product->discount_price < $product->selling_price)
        ? $product->discount_price
        : $product->selling_price;

    $cart = Cart::firstOrCreate(['session_id' => session()->getId()], ['total_amount' => 0]);

    $item = CartItem::where('cart_id', $cart->id)->where('product_id', $product->id)->first();

    if ($item) {
        $item->qty += $qty;
        $item->price = $price;
        $item->total_price = $item->qty * $price;
        $item->save();
    } else {
        CartItem::create([
            'cart_id'       => $cart->id,
            'product_id'    => $product->id,
            'product_name'  => $product->name,
            'product_image' => !empty($product->images) ? $product->images[0] : null,
            'qty'           => $qty,
            'price'         => $price,
            'total_price'   => $price * $qty,
        ]);
    }

    $this->updateCartTotal($cart);

    return response()->json([
        'success' => true,
        'message' => 'Product added to cart successfully',
        'count'   => CartItem::where('cart_id', $cart->id)->sum('qty'),
    ]);
}
    
    
    
    
    

    /*
    |--------------------------------------------------------------------------
    | UPDATE QTY
    |--------------------------------------------------------------------------
    */
    public function update(Request $request)
    {
        $item = CartItem::findOrFail($request->item_id);

        $item->qty = $request->qty;
        $item->total_price = $item->qty * $item->price;
        $item->save();

        $cart = Cart::find($item->cart_id);
        $this->updateCartTotal($cart);

        return back();
    }

    /*
    |--------------------------------------------------------------------------
    | REMOVE ITEM
    |--------------------------------------------------------------------------
    */
    public function remove($id)
    {
        $item = CartItem::findOrFail($id);
        $cart = Cart::find($item->cart_id);

        $item->delete();

        $this->updateCartTotal($cart);

        return back()->with('success', 'Item removed');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE TOTAL
    |--------------------------------------------------------------------------
    */
    private function updateCartTotal($cart)
    {
        $total = CartItem::where('cart_id', $cart->id)
                         ->sum('total_price');

        $cart->update([
            'total_amount' => $total
        ]);
    }
}