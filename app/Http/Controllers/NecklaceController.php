<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NecklaceController extends Controller
{
    public function show()
    {
        $product = (object) [

            'id' => 1,

            'name' => 'Royal Silver Necklace',

            'price' => 14499,

            'old_price' => 18000,

            'short_description' =>
                'Stylish handmade necklace perfect for wedding & party wear. Crafted with premium  finish.',

            'description' =>
                'Yeh necklace premium craftsmanship ke saath design kiya gaya hai. Wedding, engagement aur festive occasions ke liye perfect choice hai. Har piece ko carefully handcraft kiya gaya hai taaki aapko best quality mile. Lightweight design ensure karta hai ki aap ise poore din comfortably pehen sakein.',

            'image' => 'public/images/n.jpg',

            'gallery' => [
                'public/images/n1.jpg',
                'public/images/n2.jpg',
                'public/images/n3.jpg',
            ]

        ];

        return view('necklace', compact('product'));
    }

    public function addToCart(Request $request)
    {
        $cart = session()->get('cart', []);

        $id = $request->product_id;

        if(isset($cart[$id])){

            $cart[$id]['quantity'] += $request->quantity;

        } else {

            $cart[$id] = [

                "product_id" => $request->product_id,

                "name" => "Royal Silver Necklace",

                "price" => 14499,

                "quantity" => $request->quantity,

                "image" => "public/images/n.jpg"

            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product Added To Cart');
    }

    public function cart()
    {
        $cartItems = session()->get('cart', []);

        return view('cart', compact('cartItems'));
    }
}