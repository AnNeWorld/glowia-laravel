<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusUpdate extends Model
{
    protected $fillable = ['order_id', 'status', 'remark'];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}