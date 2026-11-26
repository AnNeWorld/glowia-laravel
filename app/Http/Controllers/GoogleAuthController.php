<?php

namespace App\Http\Controllers;

use App\Models\CustomerAccount;   // jo model OTP login me use hota hai
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        $state = Str::random(40);
        session(['google_state' => $state]);

        $query = http_build_query([
            'client_id'     => config('services.google.client_id'),
            'redirect_uri'  => config('services.google.redirect'),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
        ]);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function callback(Request $request)
    {
        // state check (CSRF se bachne ke liye)
        if (!$request->has('code') || $request->state !== session()->pull('google_state')) {
            return redirect('/checkout')->with('error', 'Google login failed, try again.');
        }

        // code -> access token
        $tokenRes = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code'          => $request->code,
            'client_id'     => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri'  => config('services.google.redirect'),
            'grant_type'    => 'authorization_code',
        ]);

        if (!$tokenRes->successful()) {
            return redirect('/checkout')->with('error', 'Google login failed, try again.');
        }

        // access token -> user info
        $userRes = Http::withToken($tokenRes->json('access_token'))
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (!$userRes->successful() || !$userRes->json('email')) {
            return redirect('/checkout')->with('error', 'Could not read Google account.');
        }

        $g = $userRes->json();

        $customerAccount = CustomerAccount::firstOrCreate(
            ['email' => $g['email']],
            ['full_name' => $g['name'] ?? '']   // Google "name" deta hai, "full_name" nahi
        );

        // CheckoutController aur OTP login yehi key use karte hain
        // NOTE: session()->regenerate() mat lagana, warna cart khali ho jayega
        session(['customer_id' => $customerAccount->id]);

        return redirect('/checkout');
    }
}