<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RingController extends Controller
{
    public function index()
    {
        $rings = [
            [
                'id' => 1,
                'name' => 'Royal Silver Ring',
                'price' => 5999,
                'image' => 'images/r.jpg',
                'badge' => 'New'
            ],
            [
                'id' => 2,
                'name' => 'Diamond Shine Ring',
                'price' => 12999,
                'image' => 'images/r1.jpg',
                'badge' => 'Hot'
            ],
            [
                'id' => 3,
                'name' => 'Classic Silver Ring',
                'price' => 2499,
                'image' => 'images/r2.jpg',
                'badge' => null
            ],
        ];

        return view('ring', compact('rings'));
    }
}