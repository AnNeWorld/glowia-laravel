<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JewelleryBilling;

class JewelleryBillingController extends Controller
{
    
    public function billing(){
        return view('admin.billing');
    }
    
    
    public function store(Request $request)
    {
        JewelleryBilling::create($request->all());

        return back()->with('success', 'Bill Saved Successfully');
    }
}