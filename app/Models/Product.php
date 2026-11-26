<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'barcode',
        'brand',
        'hsn_code',
        'short_description',
        'description',
        'images',
        'colors',            // ✅ NEW
        'video_url',
        'selling_price',
        'discount_price',
        'discount_type',
        'discount_value',
        'cost_price',
        'stock_qty',
        'min_stock',
        'weight',
        'gross_weight',
        'net_weight',
        'gold_weight',
        'diamond_weight',
        'stone_weight',
        'gold_rate',
        'purity',
        'hallmark',
        'making_charge',
        'making_charge_type',
        'diamond_clarity',
        'diamond_color',
        'gst_percent',
        'is_featured',
        'is_trending',
        'status',
        'meta_title',
        'meta_keywords',
        'meta_description',
        // AdminProductController inhe use karta hai, fillable me nahi the
        'product_type',
        'extra_data',
        'payment_mode',
        'cod_max_amount',
        'cod_note',
    ];

    protected $casts = [
        'images'      => 'array',
        'colors'      => 'array',   // ✅ NEW
        'extra_data'  => 'array',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'status'      => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function getMainImageUrlAttribute()
    {
        if (!empty($this->images) && is_array($this->images)) {
            return asset('storage/' . $this->images[0]);
        }
        return asset('images/no-image.png');
    }

    // ── Stock helpers ──
    public function getIsInStockAttribute(): bool
    {
        return (int) $this->stock_qty > 0;
    }

    public function scopeInStock($q)
    {
        return $q->where('stock_qty', '>', 0);
    }
}