<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'redirect_link',
        'position',
        'status',
    ];

    protected $casts = [
        'status'   => 'boolean',
        'position' => 'integer',
    ];

    /**
     * Scope: only active banners, ordered for front-end display.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1)->orderBy('position');
    }
}