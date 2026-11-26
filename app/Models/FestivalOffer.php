<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FestivalOffer extends Model
{
    protected $table = 'festival_offers';

    protected $fillable = [
        'festival_name',
        'title',
        'image',
        'coupon_code',
        'link',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_active'  => 'boolean',
    ];

    // Sirf woh offers jo abhi live hain
    public function scopeLive($query)
    {
        $today = now()->toDateString();

        return $query->where('is_active', 1)
            ->where(function ($q) use ($today) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
            });
    }
}