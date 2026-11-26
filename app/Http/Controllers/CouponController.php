<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /* ───────────────────── ADMIN CRUD ───────────────────── */

    public function index(Request $request)
    {
        $today = now()->toDateString();

        // "Not expired" = no expiry date, or expiry date is today / in the future
        $notExpired = function ($q) use ($today) {
            $q->whereNull('expires_at')->orWhereDate('expires_at', '>=', $today);
        };

        $query = Coupon::query();

        // Search by code
        if ($request->filled('search')) {
            $query->where('code', 'like', '%' . trim($request->search) . '%');
        }

        // Type filter
        if (in_array($request->type, ['percent', 'flat'], true)) {
            $query->where('type', $request->type);
        }

        // Status filter (expired wins over active/inactive, same as the badge)
        switch ($request->status) {
            case 'active':
                $query->where('status', 1)->where($notExpired);
                break;
            case 'inactive':
                $query->where('status', 0)->where($notExpired);
                break;
            case 'expired':
                $query->whereNotNull('expires_at')->whereDate('expires_at', '<', $today);
                break;
        }

        // Sorting
        switch ($request->sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'most_used':
                $query->orderByDesc('used_count');
                break;
            case 'ending_soon':
                $query->whereNotNull('expires_at')
                      ->whereDate('expires_at', '>=', $today)
                      ->orderBy('expires_at');
                break;
            default:
                $query->latest();
        }

        $perPage = in_array((int) $request->input('per_page', 10), [10, 25, 50, 100], true)
            ? (int) $request->input('per_page', 10)
            : 10;

        $coupons = $query->paginate($perPage)->withQueryString();

        // Stat cards (always overall numbers, not affected by filters)
        $stats = [
            'total'    => Coupon::count(),
            'active'   => Coupon::where('status', 1)->where($notExpired)->count(),
            'inactive' => Coupon::where('status', 0)->where($notExpired)->count(),
            'expired'  => Coupon::whereNotNull('expires_at')->whereDate('expires_at', '<', $today)->count(),
            'used'     => (int) Coupon::sum('used_count'),
        ];

        return view('admin.coupons.index', compact('coupons', 'stats'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code'                 => 'required|string|max:50|unique:coupons,code',
            'type'                 => 'required|in:percent,flat',
            'value'                => 'required|numeric|min:0',
            'min_cart_amount'      => 'nullable|numeric|min:0',
            'max_discount_amount'  => 'nullable|numeric|min:0',
            'usage_limit'          => 'nullable|integer|min:1',
            'expires_at'           => 'nullable|date',
        ]);

        $data['code']   = strtoupper($data['code']);
        $data['status'] = $request->has('status') ? 1 : 0;

        Coupon::create($data);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon Create Ho Gaya');
    }

    public function update(Request $request, Coupon $coupon)
    {
        $data = $request->validate([
            'code'                 => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'type'                 => 'required|in:percent,flat',
            'value'                => 'required|numeric|min:0',
            'min_cart_amount'      => 'nullable|numeric|min:0',
            'max_discount_amount'  => 'nullable|numeric|min:0',
            'usage_limit'          => 'nullable|integer|min:1',
            'expires_at'           => 'nullable|date',
        ]);

        $data['code']   = strtoupper($data['code']);
        $data['status'] = $request->has('status') ? 1 : 0;

        $coupon->update($data);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon Update Ho Gaya');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('admin.coupons.index')->with('success', 'Coupon Delete Ho Gaya');
    }

    /* ───────────────────── FRONTEND (CART) ───────────────────── */

    /**
     * Cart page se coupon apply karne ke liye. Aapke CartController mein
     * jahan cart total nikalta hai, wahi logic yahan reuse karein.
     */
    public function apply(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $cart = session('cart', []);
        $cartTotal = collect($cart)->sum(fn($item) => ($item['price'] ?? 0) * ($item['qty'] ?? 1));

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Invalid coupon code']);
        }

        $check = $coupon->isValid($cartTotal);
        if (!$check['valid']) {
            return response()->json(['success' => false, 'message' => $check['message']]);
        }

        $discount = $coupon->calculateDiscount($cartTotal);

        session(['applied_coupon' => [
            'coupon_id' => $coupon->id,
            'code'      => $coupon->code,
            'discount'  => $discount,
        ]]);

        return response()->json([
            'success'   => true,
            'message'   => 'Coupon apply ho gaya',
            'discount'  => $discount,
            'new_total' => round($cartTotal - $discount, 2),
        ]);
    }

    public function remove()
    {
        session()->forget('applied_coupon');
        return response()->json(['success' => true, 'message' => 'Coupon remove ho gaya']);
    }
}