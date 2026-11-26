<?php

namespace App\Http\Controllers;

use App\Services\CurrencyService;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'currency' => 'required|in:INR,USD,AED,GBP,EUR,CAD,AUD,SGD',
        ]);

        session([
            'currency' => $request->currency,
            'currency_manual' => true,
        ]);

        return back()->with('success', 'Currency updated successfully.');
    }
}
