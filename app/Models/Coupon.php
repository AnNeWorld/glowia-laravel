<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_cart_amount',
        'max_discount_amount',
        'usage_limit',
        'used_count',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'status' => 'boolean',
    ];

    /**
     * Check karta hai ki coupon abhi valid hai ya nahi.
     * Returns: ['valid' => bool, 'message' => string]
     */
    public function isValid($cartTotal = 0): array
    {
        if (!$this->status) {
            return ['valid' => false, 'message' => 'Yeh coupon abhi active nahi hai'];
        }

        if ($this->expires_at && now()->gt($this->expires_at)) {
            return ['valid' => false, 'message' => 'Yeh coupon expire ho chuka hai'];
        }

        if ($this->usage_limit && $this->used_count >= $this->usage_limit) {
            return ['valid' => false, 'message' => 'Coupon ki usage limit khatam ho gayi hai'];
        }

        if ($this->min_cart_amount && $cartTotal < $this->min_cart_amount) {
            return ['valid' => false, 'message' => "Minimum cart amount ₹{$this->min_cart_amount} hona chahiye"];
        }

        return ['valid' => true, 'message' => ''];
    }

    /**
     * Discount amount calculate karta hai cart total pe.
     */
    public function calculateDiscount($cartTotal): float
    {
        $discount = $this->type === 'percent'
            ? ($cartTotal * $this->value / 100)
            : (float) $this->value;

        if ($this->max_discount_amount && $discount > $this->max_discount_amount) {
            $discount = $this->max_discount_amount;
        }

        // Discount cart total se zyada nahi ho sakta
        return round(min($discount, $cartTotal), 2);
    }
}