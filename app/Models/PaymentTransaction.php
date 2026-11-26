<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    protected $fillable = [
        'gateway', 'gateway_order_id', 'order_id', 'customer_id',
        'amount', 'currency', 'status', 'gateway_status',
        'txn_id', 'message', 'response',
    ];

    protected $casts = [
        'amount'   => 'decimal:2',
        'response' => 'array',
    ];
}