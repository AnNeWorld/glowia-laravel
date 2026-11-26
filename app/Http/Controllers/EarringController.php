<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EarringController extends Controller
{
    public function index()
    {
        $earrings = [

            [
                'title' => 'silver Earrings',
                'image' => 'public/images/e11.jpg',
                'price' => '24,999',
                'icon'  => 'fa-gem',
                'description' => 'Premium handcrafted gold earrings with elegant traditional design.',
            ],

            [
                'title' => 'Diamond Earrings',
                'image' => 'public/images/e12.jpg',
                'price' => '48,999',
                'icon'  => 'fa-ring',
                'description' => 'Elegant diamond earrings crafted with luxury finishing and shine.',
            ],

            [
                'title' => 'Bridal Earrings',
                'image' => 'public/images/e13.jpg',
                'price' => '65,999',
                'icon'  => 'fa-crown',
                'description' => 'Royal bridal earrings specially designed for wedding collections.',
            ],

            [
                'title' => 'Party Wear',
                'image' => 'public/images/e14.jpg',
                'price' => '19,999',
                'icon'  => 'fa-star',
                'description' => 'Stylish party wear earrings with modern fashionable look.',
            ],

            [
                'title' => 'Daily Wear',
                'image' => 'public/images/e15.jpg',
                'price' => '12,999',
                'icon'  => 'fa-heart',
                'description' => 'Lightweight earrings perfect for daily elegant styling.',
            ],

            [
                'title' => 'Designer Earrings',
                'image' => 'public/images/e17.jpg',
                'price' => '29,999',
                'icon'  => 'fa-gift',
                'description' => 'Unique designer earrings crafted for premium fashion lovers.',
            ],

        ];

        return view('earring', compact('earrings'));
    }
}