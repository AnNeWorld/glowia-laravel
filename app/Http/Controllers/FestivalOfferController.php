<?php

namespace App\Http\Controllers;

use App\Models\FestivalOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FestivalOfferController extends Controller
{
    public function index(Request $request)
{
    $today = now()->toDateString();

    $query = FestivalOffer::query();

    // Search (festival, title, coupon)
    if ($request->filled('q')) {
        $q = $request->q;
        $query->where(function ($x) use ($q) {
            $x->where('festival_name', 'like', "%{$q}%")
              ->orWhere('title', 'like', "%{$q}%")
              ->orWhere('coupon_code', 'like', "%{$q}%");
        });
    }

    // Festival name filter
    if ($request->filled('festival')) {
        $query->where('festival_name', $request->festival);
    }

    // Status filter
    switch ($request->status) {
        case 'live':
            $query->live();
            break;
        case 'upcoming':
            $query->where('is_active', 1)->where('start_date', '>', $today);
            break;
        case 'expired':
            $query->where('is_active', 1)->where('end_date', '<', $today);
            break;
        case 'disabled':
            $query->where('is_active', 0);
            break;
    }

    // Date range (offer ki date is range se overlap kare)
    if ($request->filled('from')) {
        $query->where(function ($x) use ($request) {
            $x->whereNull('end_date')->orWhere('end_date', '>=', $request->from);
        });
    }
    if ($request->filled('to')) {
        $query->where(function ($x) use ($request) {
            $x->whereNull('start_date')->orWhere('start_date', '<=', $request->to);
        });
    }

    // Coupon wale hi
    if ($request->get('coupon') === 'yes') {
        $query->whereNotNull('coupon_code')->where('coupon_code', '!=', '');
    } elseif ($request->get('coupon') === 'no') {
        $query->where(function ($x) {
            $x->whereNull('coupon_code')->orWhere('coupon_code', '');
        });
    }

    // Sorting
    switch ($request->get('sort', 'latest')) {
        case 'oldest':   $query->oldest(); break;
        case 'ending':   $query->orderByRaw('end_date IS NULL, end_date ASC'); break;
        case 'name':     $query->orderBy('festival_name'); break;
        default:         $query->latest();
    }

    $offers = $query->paginate(10)->withQueryString();

    // Stats cards
    $stats = [
        'total'    => FestivalOffer::count(),
        'live'     => FestivalOffer::live()->count(),
        'upcoming' => FestivalOffer::where('is_active', 1)->where('start_date', '>', $today)->count(),
        'expired'  => FestivalOffer::where('is_active', 1)->where('end_date', '<', $today)->count(),
        'disabled' => FestivalOffer::where('is_active', 0)->count(),
    ];

    // Festival dropdown ke liye
    $festivals = FestivalOffer::select('festival_name')->distinct()->orderBy('festival_name')->pluck('festival_name');

    return view('admin.festival-offers.index', compact('offers', 'stats', 'festivals'));
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'festival_name' => 'required|string|max:100',
            'title'         => 'nullable|string|max:150',
            'image'         => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
            'coupon_code'   => 'nullable|string|max:50',
            'link'          => 'nullable|string|max:255',
            'start_date'    => 'nullable|date',
            'end_date'      => 'nullable|date|after_or_equal:start_date',
        ]);

        $data['image'] = $request->file('image')->store('festival-offers', 'public');
        $data['is_active'] = true;

        FestivalOffer::create($data);

        return back()->with('success', 'Festival offer add ho gaya!');
    }

    public function update(Request $request, $id)
    {
        $offer = FestivalOffer::findOrFail($id);

        $data = $request->validate([
            'festival_name' => 'required|string|max:100',
            'title'         => 'nullable|string|max:150',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'coupon_code'   => 'nullable|string|max:50',
            'link'          => 'nullable|string|max:255',
            'start_date'    => 'nullable|date',
            'end_date'      => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($offer->image);
            $data['image'] = $request->file('image')->store('festival-offers', 'public');
        }

        $offer->update($data);

        return back()->with('success', 'Offer update ho gaya!');
    }

    public function toggle($id)
    {
        $offer = FestivalOffer::findOrFail($id);
        $offer->update(['is_active' => !$offer->is_active]);

        return back()->with('success', 'Status change ho gaya!');
    }

    public function destroy($id)
    {
        $offer = FestivalOffer::findOrFail($id);
        Storage::disk('public')->delete($offer->image);
        $offer->delete();

        return back()->with('success', 'Offer delete ho gaya!');
    }
}