<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\CustomerAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class UserController extends Controller
{
    public function myOrders()
    {
        /*
        |--------------------------------------------------------------------------
        | LOGIN CHECK
        |--------------------------------------------------------------------------
        */
        if (
            !session()->has('customer_id') ||
            !is_numeric(session('customer_id'))
        ) {
            return redirect()->back()
                            ->with(
                                'error',
                                'Please login first'
                            );
        }

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER ID
        |--------------------------------------------------------------------------
        */

        $customerId = session('customer_id');

        /*
        |--------------------------------------------------------------------------
        | GET ORDERS WITH ITEMS
        |--------------------------------------------------------------------------
        */

        $orders = Order::with('items')
                        ->where(
                            'customer_id',
                            $customerId
                        )
                        // HIDE DELETED ORDERS
                        ->where('user_deleted', 0)
                        ->latest()
                        ->get();

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'user.my-orders',
            compact('orders')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CANCEL ORDER
    |--------------------------------------------------------------------------
    */

    public function cancelOrder($id)
    {
        $order = Order::where(
                        'customer_id',
                        session('customer_id')
                    )
                    ->findOrFail($id);

        if($order->order_status == 'pending'){
            $order->order_status = 'cancelled';
            $order->save();
        }

        return redirect()->back()
                        ->with(
                            'success',
                            'Order cancelled successfully'
                        );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE ORDER FROM USER SIDE
    |--------------------------------------------------------------------------
    */

    public function deleteOrder($id)
    {
        $order = Order::where(
                        'customer_id',
                        session('customer_id')
                    )
                    ->findOrFail($id);

        // HIDE ONLY FROM USER
        $order->user_deleted = 1;
        $order->save();

        return redirect()->back()
                        ->with(
                            'success',
                            'Order removed successfully'
                        );
    }

    /*
    |--------------------------------------------------------------------------
    | PROFILE SETTINGS - SHOW
    |--------------------------------------------------------------------------
    */

    public function profile()
    {
        /*
        |--------------------------------------------------------------------------
        | LOGIN CHECK
        |--------------------------------------------------------------------------
        */

        if (
            !session()->has('customer_id') ||
            !is_numeric(session('customer_id'))
        ) {
            return redirect()->back()
                            ->with(
                                'error',
                                'Please login first'
                            );
        }

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER
        |--------------------------------------------------------------------------
        */

        $customer = CustomerAccount::findOrFail(session('customer_id'));

        /*
        |--------------------------------------------------------------------------
        | WHICH OPTIONAL FIELDS ACTUALLY EXIST ON THE CUSTOMER_ACCOUNTS TABLE
        |--------------------------------------------------------------------------
        | Keeps the form/view safe even if the table doesn't have
        | address/city/state/pincode columns.
        */

        $profileFields = [
            'address' => Schema::hasColumn('customer_accounts', 'address'),
            'city'    => Schema::hasColumn('customer_accounts', 'city'),
            'state'   => Schema::hasColumn('customer_accounts', 'state'),
            'pincode' => Schema::hasColumn('customer_accounts', 'pincode'),
        ];

        return view(
            'user.profile',
            compact('customer', 'profileFields')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PROFILE SETTINGS - UPDATE
    |--------------------------------------------------------------------------
    */

    public function updateProfile(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | LOGIN CHECK
        |--------------------------------------------------------------------------
        */

        if (
            !session()->has('customer_id') ||
            !is_numeric(session('customer_id'))
        ) {
            return redirect()->back()
                            ->with(
                                'error',
                                'Please login first'
                            );
        }

        $customer = CustomerAccount::findOrFail(session('customer_id'));

        /*
        |--------------------------------------------------------------------------
        | VALIDATION (only validate optional fields if the column actually exists)
        |--------------------------------------------------------------------------
        */

        $rules = [
            'name'  => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:20',
        ];

        $optionalFields = ['address', 'city', 'state', 'pincode'];

        foreach ($optionalFields as $field) {
            if (Schema::hasColumn('customer_accounts', $field)) {
                $rules[$field] = 'nullable|string|max:255';
            }
        }

        $validated = $request->validate($rules);

        /*
        |--------------------------------------------------------------------------
        | UPDATE ONLY COLUMNS THAT EXIST
        |--------------------------------------------------------------------------
        */

        foreach ($validated as $key => $value) {
            if (Schema::hasColumn('customer_accounts', $key)) {
                $customer->{$key} = $value;
            }
        }

        $customer->save();

        return redirect()->route('customer.profile')
                        ->with(
                            'success',
                            'Profile updated successfully'
                        );
    }
}