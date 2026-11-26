<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GoldRateController extends Controller
{
    public function rateHistory()
    {
        return view('gold-rate.history');
    }
}