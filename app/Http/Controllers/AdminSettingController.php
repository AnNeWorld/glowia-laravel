<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class AdminSettingController extends Controller
{
    // SHOW SETTINGS PAGE
    public function index()
    {
        $settings = Setting::first();

        return view('admin.settings.index', compact('settings'));
    }

    // UPDATE SETTINGS
    public function update(Request $request)
    {
        // Validation
        $request->validate([
            'shop_name' => 'nullable|string|max:255',
            'contact'   => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:255',
            'address'   => 'nullable|string',
        ]);

        // First row get karo
        $setting = Setting::first();

        // Agar record nahi hai to create karo
        if (!$setting) {
            $setting = new Setting();
        }

        // Save data
        $setting->shop_name      = $request->shop_name;
        $setting->contact_number = $request->contact;
        $setting->email          = $request->email;
        $setting->location       = $request->location;
        $setting->address        = $request->address;

        // Database save
        $setting->save();

        return back()->with('success', 'Settings Saved Successfully');
    }
}