<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;

class WishlistController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADD TO WISHLIST
    |--------------------------------------------------------------------------
    */

public function add($id)
{
    // Guest user ke liye temp customer_id
    if (
        !session()->has('customer_id') ||
        !is_numeric(session('customer_id'))
    ) {

        session()->put(
            'customer_id',
            rand(100000, 999999)
        );
    }

    $customerId = session('customer_id');

    // Already exist check
    $wishlist = Wishlist::where(
                    'customer_id',
                    $customerId
                )
                ->where(
                    'product_id',
                    $id
                )
                ->first();

    // REMOVE
    if($wishlist){

        $wishlist->delete();

        $status = 'removed';

    }

    // ADD
    else{

        Wishlist::create([

            'customer_id' => $customerId,

            'product_id'  => $id

        ]);

        $status = 'added';
    }

    // TOTAL COUNT
    $count = Wishlist::where(
                'customer_id',
                $customerId
            )->count();

    return response()->json([

        'status' => $status,

        'count'  => $count

    ]);
}

    /*
    |--------------------------------------------------------------------------
    | WISHLIST PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $customerId = session('customer_id');

        $wishlists = Wishlist::with('product')
                            ->where('customer_id',$customerId)
                            ->latest()
                            ->get();

        return view('wishlist.index',compact('wishlists'));
    }

    /*
    |--------------------------------------------------------------------------
    | REMOVE
    |--------------------------------------------------------------------------
    */

    public function remove($id)
    {
        Wishlist::find($id)?->delete();

        return redirect()->back()
                         ->with('success','Item removed');
    }
}