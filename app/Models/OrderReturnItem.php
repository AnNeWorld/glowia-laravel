<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderReturnItem extends Model
{
    protected $guarded = [];

    public function orderReturn() { return $this->belongsTo(OrderReturn::class); }
    public function product()     { return $this->belongsTo(Product::class); }
}