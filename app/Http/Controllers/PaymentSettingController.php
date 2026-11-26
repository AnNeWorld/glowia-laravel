<?php

namespace App\Http\Controllers;

use App\Models\PaymentGatewaySetting;
use Illuminate\Http\Request;

class PaymentSettingController extends Controller
{
    public function index()
    {
        $settings = [];
        foreach (array_keys(PaymentGatewaySetting::$fields) as $g) {
            $settings[$g] = PaymentGatewaySetting::firstOrCreate(['gateway' => $g]);
        }
        return view('admin.payment-settings', [
            'settings' => $settings,
            'fields'   => PaymentGatewaySetting::$fields,
        ]);
    }

    public function update(Request $request, string $gateway)
    {
        abort_unless(isset(PaymentGatewaySetting::$fields[$gateway]), 404);

        $request->validate([
            'mode'       => 'required|in:test,live',
            'is_enabled' => 'nullable|boolean',
        ]);

        $row = PaymentGatewaySetting::firstOrCreate(['gateway' => $gateway]);
        $creds = $row->credentials ?? ['test' => [], 'live' => []];

        foreach (['test', 'live'] as $env) {
            foreach (PaymentGatewaySetting::$fields[$gateway] as $name => $meta) {
                $val = $request->input("{$env}.{$name}");
                // secret field khali chhoda to purani value same rahegi
                if ($meta['secret'] && ($val === null || $val === '')) continue;
                $creds[$env][$name] = trim((string) $val);
            }
        }

        // Live mode ON karne se pehle check
        if ($request->mode === 'live') {
            foreach (PaymentGatewaySetting::$fields[$gateway] as $name => $meta) {
                if ($name === 'enable_logging') continue;
                if (empty($creds['live'][$name])) {
                    return back()->withErrors(['mode' => "Live mode ke liye pehle Live '{$meta['label']}' bharo."])->withInput();
                }
            }
        }

        $row->update([
            'mode'        => $request->mode,
            'is_enabled'  => $request->boolean('is_enabled'),
            'credentials' => $creds,
        ]);

        return back()->with('success', ucfirst($gateway) . ' settings save ho gayi (' . strtoupper($request->mode) . ' mode).');
    }
}