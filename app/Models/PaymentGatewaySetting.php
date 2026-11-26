<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGatewaySetting extends Model
{
    protected $fillable = ['gateway', 'mode', 'is_enabled', 'credentials'];

    protected $casts = [
        'is_enabled'  => 'boolean',
        'credentials' => 'encrypted:array',
    ];

    public static array $fields = [
        'razorpay' => [
            'key'    => ['label' => 'Razorpay Key ID',  'secret' => false],
            'secret' => ['label' => 'Razorpay Secret',  'secret' => true],
        ],
        'smartgateway' => [
            'api_key'                => ['label' => 'API Key',                'secret' => true],
            'merchant_id'            => ['label' => 'Merchant ID',            'secret' => false],
            'payment_page_client_id' => ['label' => 'Payment Page Client ID', 'secret' => false],
            'base_url'               => ['label' => 'Base URL',               'secret' => false],
            'response_key'           => ['label' => 'Response Key',           'secret' => true],
            'enable_logging'         => ['label' => 'Enable Logging (true/false)', 'secret' => false],
        ],
    ];

    /** Active-mode config, use this everywhere in the code */
    public static function config(string $gateway): array
    {
        $row = static::where('gateway', $gateway)->first();
        if (!$row) return [];
        return ($row->credentials[$row->mode] ?? []) + ['mode' => $row->mode, 'enabled' => $row->is_enabled];
    }

    public static function enabled(string $gateway): bool
    {
        return (bool) static::where('gateway', $gateway)->value('is_enabled');
    }
}