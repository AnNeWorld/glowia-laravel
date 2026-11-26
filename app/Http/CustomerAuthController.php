<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerAccount;

class CustomerAuthController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | SEND OTP
    |--------------------------------------------------------------------------
    */

    public function sendOtp(Request $request)
    {

        $request->validate([

            'phone' => 'required'

        ]);

        $otp = rand(1111,9999);

        $customer = CustomerAccount::where('phone',$request->phone)
                    ->first();

        if(!$customer){

            $customer = CustomerAccount::create([

                'phone' => $request->phone,

                'otp' => $otp,

                'otp_expire_at' => now()->addMinutes(10)

            ]);

        }else{

            $customer->update([

                'otp' => $otp,

                'otp_expire_at' => now()->addMinutes(10)

            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | SMS API
        |--------------------------------------------------------------------------
        */

        // integrate msg91 here

        return response()->json([

            'status' => true,

            'otp' => $otp,

            'message' => 'OTP Sent Successfully'

        ]);

    }



    /*
    |--------------------------------------------------------------------------
    | VERIFY OTP
    |--------------------------------------------------------------------------
    */

    public function verifyOtp(Request $request)
    {

        $customer = CustomerAccount::where('phone',$request->phone)
                    ->where('otp',$request->otp)
                    ->first();

        if(!$customer){

            return response()->json([

                'status' => false,

                'message' => 'Invalid OTP'

            ]);

        }

        $customer->update([

            'is_verified' => 1,

            'otp' => null

        ]);

        session()->put('customer_id',$customer->id);

        return response()->json([

            'status' => true,

            'message' => 'Login Successful'

        ]);

    }



    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout()
    {

        session()->forget('customer_id');

        return redirect('/');

    }

}