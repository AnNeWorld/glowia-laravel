<?php

// app/Models/Collection.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    protected $fillable = ['title', 'description', 'image', 'icon'];
}