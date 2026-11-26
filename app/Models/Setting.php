<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'setting';

    protected $fillable = [
        'shop_name',
        'contact_number',
        'email',
        'location',
        'address'
    ];
}