<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoReel extends Model
{
    protected $fillable = ['product_id', 'title', 'video', 'views', 'status'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}