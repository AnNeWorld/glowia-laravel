<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\IndiaPostService;
use App\Services\ShiprocketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TrackingController extends Controller
{
    public function index()
    {
        return view('track-order');
    }

    public function search(
        Request $request,
        IndiaPostService $indiaPost,
        ShiprocketService $shiprocket
    ) {
        $data = $request->validate([
            'tracking_number' => ['required', 'string', 'max:30'],
        ]);

        $number = strtoupper(trim($data['tracking_number']));

        // Only numbers saved in our own orders table are allowed
        $order = Order::where('tracking_number', $number)->first();

        if (!$order) {
            return back()->withInput()->withErrors([
                'tracking_number' => 'Ye tracking number humare records mein nahi mila.',
            ]);
        }

        $tracking = null;
        $apiError = false;

        try {
            // 10 minute cache so the API is not called again and again
            $tracking = Cache::remember("track_$number", 600, function () use ($indiaPost, $shiprocket, $number, $order) {

                $isIndiaPost = stripos((string) $order->courier_partner, 'india post') !== false;

                $t = $isIndiaPost
                    ? $indiaPost->track($number)
                    : $shiprocket->track($number);

                $order->tracking_status = $t['currentStatus'] ?? null;
                $order->tracking_last_updated = now();
                $order->save();

                return $t;
            });
        } catch (\Throwable $e) {
            Log::warning('Customer tracking failed', ['error' => $e->getMessage()]);
            $apiError = true;
        }

        return view('track-order', [
            'order'    => $order,
            'tracking' => $tracking,
            'apiError' => $apiError,
            'number'   => $number,
        ]);
    }
}