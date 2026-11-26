<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DetectCurrency
{
    public function handle(Request $request, Closure $next)
    {
        if (session()->has('currency_manual')) {
            return $next($request);
        }

        if (session()->has('currency')) {
            return $next($request);
        }

        $countryCurrency = [
            'IN' => 'INR',
            'US' => 'USD',
            'AE' => 'AED',
            'GB' => 'GBP',
            'UK' => 'GBP',
            'DE' => 'EUR',
            'FR' => 'EUR',
            'IT' => 'EUR',
            'ES' => 'EUR',
            'NL' => 'EUR',
            'CA' => 'CAD',
            'AU' => 'AUD',
            'SG' => 'SGD',
        ];

        $currency = 'INR';

        try {
            $ip = $request->ip();

            if (
                $ip &&
                !in_array($ip, ['127.0.0.1', '::1']) &&
                filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)
            ) {
                $response = Http::timeout(5)
                    ->get("https://ipapi.co/{$ip}/json/");

                if ($response->successful()) {
                    $country = $response->json('country_code');

                    $currency = $countryCurrency[$country] ?? 'INR';
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        session(['currency' => $currency]);

        return $next($request);
    }
}
