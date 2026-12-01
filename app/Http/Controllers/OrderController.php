<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderStatusUpdate;
use App\Services\ShiprocketService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /* ORDER LIST */
    public function index(Request $request)
    {
        $base = Order::query();

        if ($request->filled('search')) {
            $s = $request->search;

            $base->where(function ($q) use ($s) {
                $q->where('order_id', 'like', "%{$s}%")
                    ->orWhere('first_name', 'like', "%{$s}%")
                    ->orWhere('last_name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $base->where('order_status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $base->where('payment_status', $request->payment_status);
        }

        if ($request->date === 'today') {
            $base->whereDate('created_at', today());
        }

        if ($request->filled('from_date')) {
            $base->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $base->whereDate('created_at', '<=', $request->to_date);
        }

        if ($request->filled('min_amount')) {
            $base->where('total_amount', '>=', $request->min_amount);
        }

        if ($request->filled('max_amount')) {
            $base->where('total_amount', '<=', $request->max_amount);
        }

        $stats = [
            'filtered_orders' => (clone $base)->count(),
            'filtered_amount' => (clone $base)->sum('total_amount'),
            'filtered_revenue' => (clone $base)
                ->where('order_status', '!=', 'cancelled')
                ->sum('total_amount'),
        ];

        $statusCounts = Order::selectRaw(
            'order_status, COUNT(*) as c'
        )->groupBy('order_status')->pluck('c', 'order_status');

        $overall = [
            'all_orders' => Order::count(),
            'all_amount' => Order::sum('total_amount'),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'today_amount' => Order::whereDate('created_at', today())->sum('total_amount'),
            'pending' => $statusCounts['pending'] ?? 0,
            'confirmed' => $statusCounts['confirmed'] ?? 0,
            'processing' => $statusCounts['processing'] ?? 0,
            'shipped' => $statusCounts['shipped'] ?? 0,
            'delivered' => $statusCounts['delivered'] ?? 0,
            'cancelled' => $statusCounts['cancelled'] ?? 0,
        ];

        $orders = $base->with(['items.product', 'statusUpdates'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact(
            'orders', 'stats', 'overall'
        ));
    }

    /* PACKING SLIP */
    public function packingSlip($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        return view('orders.packing-slip', compact('order'));
    }

    /* SHIPPING LABEL */
    public function label($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        return view('orders.label', compact('order'));
    }

    /* INVOICE */
    public function invoice($id)
    {
        $order = Order::with('items.product', 'latestRemark')
            ->findOrFail($id);

        if (!$order->invoice_number) {
            $order->invoice_number = 'INV-' . date('Ymd') . '-'
                . strtoupper(Str::random(5));

            $order->save();
        }

        return view('orders.invoice', compact('order'));
    }

    /* ORDER DETAILS */
    public function show($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    /* UPDATE ORDER STATUS */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
            'remark' => 'required',
        ]);

        $order = Order::with('items.product')->findOrFail($id);

        try {
            DB::transaction(function () use ($order, $request) {
                $old = $order->order_status;
                $new = $request->order_status;

                if (!$order->invoice_number) {
                    $order->invoice_number = 'INV-' . date('Ymd') . '-'
                        . strtoupper(Str::random(5));
                }

                if ($new === 'cancelled' && $old !== 'cancelled') {
                    $order->restoreStock();
                } elseif ($old === 'cancelled' && $new !== 'cancelled') {
                    $order->reduceStock();
                }

                $order->order_status = $new;
                $order->save();

                OrderStatusUpdate::create([
                    'order_id' => $order->id,
                    'status' => $new,
                    'remark' => $request->remark,
                ]);
            });
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        /* CONFIRM hote hi Shiprocket shipment + tracking number */
        $shipWarning = null;

        if ($request->order_status === 'confirmed' && empty($order->tracking_number)) {
            $shipRes = app(ShiprocketService::class)->shipSafely($order);
            if (empty($shipRes['success']) && empty($shipRes['skipped']) && !empty($shipRes['error'])) {
                $shipWarning = $shipRes['error'];
            }
            $order->refresh();
        }

        if ($request->order_status === 'cancelled' && (!empty($order->shiprocket_order_id) || !empty($order->tracking_number))) {
            try {
                app(ShiprocketService::class)->cancelShipment($order, $request->remark);
                $order->refresh();
            } catch (\Throwable $e) {
                Log::warning('Shiprocket cancel failed for order ' . $order->id . ': ' . $e->getMessage());
                $shipWarning = $e->getMessage();
            }
        }

        try {
            if ($order->email) {
                $trackingInfo = '';

                if ($order->tracking_number) {
                    $trackingInfo = "Tracking Number: {$order->tracking_number}\n"
                        . "Track your order: " . route('track.order') . "\n";
                }

                Mail::raw(
                    "Hello {$order->first_name},\n\n"
                    . "Your Order #{$order->order_id} status has been updated.\n\n"
                    . "Current Status: {$request->order_status}\n"
                    . $trackingInfo
                    . "Remark: {$request->remark}\n\n"
                    . "Thank you for shopping with GlowiaJewels.",
                    function ($message) use ($order) {
                        $message->to($order->email)
                            ->subject('Order Status Updated - GlowiaJewels');
                    }
                );
            }
        } catch (\Throwable $e) {
            Log::error('Order status mail failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => $shipWarning
                ? 'Status update ho gaya, par Shiprocket error: ' . $shipWarning . ' (dobara Confirmed dabao to retry hoga)'
                : 'Order status updated successfully',
        ]);
    }

    /* DELETE ORDER */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        DB::transaction(function () use ($order) {
            if (in_array($order->order_status, [
                'pending', 'confirmed', 'processing'
            ])) {
                $order->restoreStock();
            }

            $order->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Order deleted successfully',
        ]);
    }

    /* REAL-TIME NEW ORDER CHECK */
    public function checkNew(Request $request)
    {
        $sinceId = (int) $request->query('since_id', 0);

        $newOrders = Order::where('id', '>', $sinceId)
            ->latest('id')
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_id
                        ? '#' . $order->order_id
                        : '#' . $order->id,
                    'total_amount' => $order->total_amount ?? 0,
                    'status' => $order->order_status,
                    'created_at' => $order->created_at->diffForHumans(),
                    'show_url' => route('orders.show', $order->id),
                ];
            });

        return response()->json([
            'latest_id' => Order::max('id') ?? 0,
            'new_orders' => $newOrders,
            'pending_count' => Order::where(
                'order_status', 'pending'
            )->count(),
        ]);
    }

    /* SAVE SHIPPING DETAILS */
    public function updateTracking(Request $request, $id)
    {
        $data = $request->validate([
            'shipping_method' => 'nullable|string|max:100',
            'tracking_number' => 'nullable|string|max:100',
            'courier_partner' => 'nullable|string|max:100',
        ]);

        // Keep tracking numbers in one format so customer lookup always matches
        if (!empty($data['tracking_number'])) {
            $data['tracking_number'] = strtoupper(trim($data['tracking_number']));
        }

        $order = Order::findOrFail($id);
        $order->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Tracking updated successfully',
        ]);
    }

    /* INDIA POST: LOGIN AND GET TOKEN */
    private function getIndiaPostToken()
    {
        $baseUrl = rtrim(
            (string) config('services.indiapost.base_url'),
            '/'
        );

        $username = config('services.indiapost.username');
        $password = config('services.indiapost.password');

        if (!$baseUrl || !$username || !$password) {
            throw new \RuntimeException(
                'India Post API settings are missing from configuration.'
            );
        }

        $response = Http::acceptJson()
            ->timeout(20)
            ->post($baseUrl . '/access/login', [
                'username' => $username,
                'password' => $password,
            ]);

        if ($response->failed()) {
            Log::warning('India Post login failed', [
                'http_status' => $response->status(),
            ]);

            throw new \RuntimeException(
                'India Post login failed. Check credentials and API access.'
            );
        }

        $body = $response->json();

        $token = data_get($body, 'data.access_token');

        if (
            !is_array($body) ||
            empty($body['success']) ||
            !is_string($token) ||
            $token === ''
        ) {
            Log::warning('Unexpected India Post login response', [
                'response_keys' => is_array($body)
                    ? array_keys($body)
                    : [],
                'data_keys' => is_array(data_get($body, 'data'))
                    ? array_keys(data_get($body, 'data'))
                    : [],
            ]);

            throw new \RuntimeException(
                'Login response did not contain data.access_token.'
            );
        }

        return [
            'access_token' => $token,
            'expires_in' => data_get($body, 'data.expires_in'),
            'token_type' => data_get($body, 'data.token_type'),
        ];
    }

    /* INDIA POST: TEST LOGIN RESPONSE SAFELY */
    public function testIndiaPostLogin()
    {
        try {
            $auth = $this->getIndiaPostToken();

            // Never return the actual token or credentials.
            return response()->json([
                'success' => true,
                'message' => 'India Post API login successful.',
                'token_received' => true,
                'token_type' => $auth['token_type'],
                'expires_in' => $auth['expires_in'],
            ]);
        } catch (\Throwable $e) {
            Log::error('India Post login test failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }

    /* INDIA POST: TRACK AN EXISTING ORDER */
    public function trackIndiaPost($id)
    {
        $order = Order::findOrFail($id);

        if (!$order->tracking_number) {
            return response()->json([
                'success' => false,
                'message' => 'Tracking number is missing for this order.',
            ], 422);
        }

        if (
            $order->courier_partner &&
            stripos($order->courier_partner, 'india post') === false
        ) {
            return response()->json([
                'success' => false,
                'message' => 'This order is not assigned to India Post.',
            ], 422);
        }

        try {
            $auth = $this->getIndiaPostToken();

            $baseUrl = rtrim(
                config('services.indiapost.base_url'),
                '/'
            );

            $response = Http::acceptJson()
                ->withToken($auth['access_token'])
                ->timeout(30)
                ->get(
                    $baseUrl . '/tracking/'
                    . rawurlencode($order->tracking_number)
                );

            if ($response->failed()) {
                Log::warning('India Post tracking request failed', [
                    'order_id' => $order->id,
                    'http_status' => $response->status(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Tracking request failed.',
                    'api_status' => $response->status(),
                ], 502);
            }

            $body = $response->json();
            $tracking = data_get($body, 'data');

            if (
                !is_array($body) ||
                empty($body['success']) ||
                !is_array($tracking)
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unexpected tracking response format.',
                ], 502);
            }

            $order->tracking_status =
                $tracking['currentStatus'] ?? null;

            $order->tracking_last_updated = now();
            $order->save();

            return response()->json([
                'success' => true,
                'message' => 'Tracking information retrieved.',
                'tracking' => $tracking,
            ]);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('India Post connection failed', [
                'order_id' => $order->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Cannot connect to India Post API.',
            ], 502);
        } catch (\Throwable $e) {
            Log::error('India Post tracking failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }

    /* INDIA POST: TEST ANY TRACKING NUMBER */
    public function testIndiaPostTracking(Request $request)
    {
        $validated = $request->validate([
            'tracking_number' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Z]{2}[0-9]{9}[A-Z]{2}$/',
            ],
        ]);

        try {
            $auth = $this->getIndiaPostToken();

            $baseUrl = rtrim(
                config('services.indiapost.base_url'),
                '/'
            );

            $response = Http::acceptJson()
                ->withToken($auth['access_token'])
                ->timeout(30)
                ->get(
                    $baseUrl . '/tracking/'
                    . rawurlencode($validated['tracking_number'])
                );

            $body = $response->json();

            // Do not return authorization tokens or request credentials.
            return response()->json([
                'success' => $response->successful()
                    && data_get($body, 'success') === true,
                'http_status' => $response->status(),
                'message' => $response->successful()
                    ? 'Tracking API response received.'
                    : 'Tracking API returned an error.',
                'response' => $body,
            ], $response->successful() ? 200 : 502);
        } catch (\Throwable $e) {
            Log::error('India Post tracking test failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }
}