<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CollectionController extends Controller
{
    // Frontend page - jo user ko dikhega
    public function index()
    {
        $collections = Collection::latest()->get();
        return view('collection', compact('collections'));
    }

    /*
    |--------------------------------------------------------------------------
    | Admin listing — filters: search, icon (has/none), image (has/none),
    |                 from_date, to_date, sort, per_page
    |--------------------------------------------------------------------------
    */
    public function adminIndex(Request $request)
    {
        $query = Collection::query();

        // Search: title / description / icon
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%")
                  ->orWhere('icon', 'like', "%{$s}%");
            });
        }

        // Icon filter
        if ($request->icon === 'has') {
            $query->whereNotNull('icon')->where('icon', '!=', '');
        } elseif ($request->icon === 'none') {
            $query->where(function ($q) {
                $q->whereNull('icon')->orWhere('icon', '');
            });
        }

        // Description filter
        if ($request->description === 'has') {
            $query->whereNotNull('description')->where('description', '!=', '');
        } elseif ($request->description === 'none') {
            $query->where(function ($q) {
                $q->whereNull('description')->orWhere('description', '');
            });
        }

        // Date range (created_at)
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Sorting
        switch ($request->sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            default:
                $query->latest();
        }

        // Stats (filter se independent)
        $stats = [
            'total'    => Collection::count(),
            'filtered' => (clone $query)->count(),
            'with_icon' => Collection::whereNotNull('icon')->where('icon', '!=', '')->count(),
        ];

        $perPage = in_array((int) $request->per_page, [10, 25, 50, 100]) ? (int) $request->per_page : 10;

        $collections = $query->paginate($perPage)->withQueryString();

        return view('admin.collections.index', compact('collections', 'stats'));
    }

    public function create()
    {
        return view('admin.collections.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'icon' => 'nullable|string',
        ]);

        $path = $request->file('image')->store('collections', 'public');

        Collection::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $path,
            'icon' => $request->icon,
        ]);

        return redirect()->route('admin.collections.index')->with('success', 'Collection add ho gaya!');
    }

    public function edit(Collection $collection)
    {
        return view('admin.collections.edit', compact('collection'));
    }

    public function update(Request $request, Collection $collection)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'icon' => 'nullable|string',
        ]);

        $data = $request->only(['title', 'description', 'icon']);

        if ($request->hasFile('image')) {
            if ($collection->image) {
                Storage::disk('public')->delete($collection->image);
            }
            $data['image'] = $request->file('image')->store('collections', 'public');
        }

        $collection->update($data);

        return redirect()->route('admin.collections.index')->with('success', 'Collection update ho gaya!');
    }

    public function destroy(Collection $collection)
    {
        if ($collection->image) {
            Storage::disk('public')->delete($collection->image);
        }
        $collection->delete();

        return back()->with('success', 'Collection delete ho gaya!');
    }
}