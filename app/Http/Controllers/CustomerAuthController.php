<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerAccount;
use Illuminate\Support\Facades\Mail;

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
            'email' => 'required|email'
        ]);

        $otp = rand(1111, 9999);

        $customer = CustomerAccount::where('email', $request->email)->first();

        if (!$customer) {

            $customer = CustomerAccount::create([
                'email'         => $request->email,
                'otp'           => $otp,
                'otp_expire_at' => now()->addMinutes(10)
            ]);

        } else {

            $customer->update([
                'otp'           => $otp,
                'otp_expire_at' => now()->addMinutes(10)
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | SEND OTP MAIL
        |--------------------------------------------------------------------------
        */

        Mail::raw(
            "Dear Customer,

Your OTP for login is: {$otp}

This OTP is valid for 10 minutes.

Thank you.",
            function ($message) use ($request) {

                $message->to($request->email)
                        ->subject('Your Login OTP');
            }
        );

        return response()->json([
            'status'  => true,
            'message' => 'OTP sent successfully to your email.'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY OTP
    |--------------------------------------------------------------------------
    */

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required'
        ]);

        $customer = CustomerAccount::where('email', $request->email)
                    ->where('otp', $request->otp)
                    ->first();

        if (!$customer) {

            return response()->json([
                'status'  => false,
                'message' => 'Invalid OTP'
            ]);
        }

        if ($customer->otp_expire_at < now()) {

            return response()->json([
                'status'  => false,
                'message' => 'OTP has expired'
            ]);
        }

        $customer->update([
            'is_verified' => 1,
            'otp'         => null
        ]);

        session()->put('customer_id', $customer->id);

        return response()->json([
            'status'  => true,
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