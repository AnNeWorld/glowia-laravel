
<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CurrencyService
{
    public const CURRENCIES = [
        'INR' => ['symbol' => '₹', 'name' => 'Indian Rupee'],
        'USD' => ['symbol' => '$', 'name' => 'US Dollar'],
        'AED' => ['symbol' => 'د.إ', 'name' => 'UAE Dirham'],
        'GBP' => ['symbol' => '£', 'name' => 'British Pound'],
        'EUR' => ['symbol' => '€', 'name' => 'Euro'],
        'CAD' => ['symbol' => 'C$', 'name' => 'Canadian Dollar'],
        'AUD' => ['symbol' => 'A$', 'name' => 'Australian Dollar'],
        'SGD' => ['symbol' => 'S$', 'name' => 'Singapore Dollar'],
    ];

    public function rates(bool $refresh = false): array
    {
        if ($refresh) {
            Cache::forget('currency_rates_inr');
        }

        return Cache::remember(
            'currency_rates_inr',
            now()->addHours((int) env('CURRENCY_CACHE_HOURS', 6)),
            function () {
                try {
                    $response = Http::timeout(15)->get(
                        config('services.currency.url')
                    );

                    $data = $response->throw()->json();

                    if (
                        ($data['result'] ?? '') !== 'success' ||
                        empty($data['rates']['INR'])
                    ) {
                        throw new \Exception('Invalid currency API response');
                    }

                    return $data['rates'];
                } catch (\Throwable $e) {
                    report($e);

                    return ['INR' => 1];
                }
            }
        );
    }

    public function convert(float $amount, string $to): float
    {
        $to = strtoupper($to);

        if (!isset(self::CURRENCIES[$to])) {
            $to = 'INR';
        }

        $rates = $this->rates();

        return $amount * (float) ($rates[$to] ?? 1);
    }

    public function format(float $amount, ?string $currency = null): string
    {
        $currency = strtoupper(
            $currency ?? session('currency', 'INR')
        );

        if (!isset(self::CURRENCIES[$currency])) {
            $currency = 'INR';
        }

        $converted = $this->convert($amount, $currency);

        return self::CURRENCIES[$currency]['symbol'] . ' ' .
            number_format($converted, 2);
    }
}
