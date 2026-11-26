<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomerAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CustomerAuthApiController extends Controller
{
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $otp = rand(1111, 9999);

        CustomerAccount::updateOrCreate(
            ['email' => $request->email],
            ['otp' => $otp, 'otp_expire_at' => now()->addMinutes(10)]
        );

        Mail::raw(
            "Dear Customer,\n\nYour OTP for login is: {$otp}\n\nThis OTP is valid for 10 minutes.\n\nThank you.",
            fn ($m) => $m->to($request->email)->subject('Your Login OTP')
        );

        return response()->json(['status' => true, 'message' => 'OTP sent successfully to your email.']);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['email' => 'required|email', 'otp' => 'required']);

        $customer = CustomerAccount::where('email', $request->email)
            ->where('otp', $request->otp)->first();

        if (!$customer) {
            return response()->json(['status' => false, 'message' => 'Invalid OTP'], 422);
        }

        if (now()->greaterThan($customer->otp_expire_at)) {
            return response()->json(['status' => false, 'message' => 'OTP has expired'], 422);
        }

        $customer->update(['is_verified' => 1, 'otp' => null]);

        return response()->json([
            'status'  => true,
            'message' => 'Login Successful',
            'token'   => $customer->createToken('mobile')->plainTextToken,
            'customer' => ['id' => $customer->id, 'email' => $customer->email],
        ]);
    }

    public function me(Request $request)
    {
        return response()->json(['status' => true, 'customer' => $request->user()]);
    }

    // PUT /auth/profile
    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
        ]);

        $customer = $request->user();
        $customer->name  = $data['name'];
        $customer->phone = $data['phone'] ?? null;
        $customer->save();

        return response()->json([
            'status'   => true,
            'message'  => 'Profile updated',
            'customer' => $customer,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['status' => true]);
    }
}