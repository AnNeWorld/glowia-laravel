<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | BANNER LIST (admin page)
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $banners = Banner::orderBy('position')->latest()->get();

        return view('admin.banner.index', compact('banners'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE NEW BANNER (upload)
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'nullable|string|max:255',
            'redirect_link' => 'nullable|url|max:500',
            'position'      => 'nullable|integer|min:0',
            'image'         => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('image')->store('banners', 'public');

        Banner::create([
            'title'         => $request->title,
            'redirect_link' => $request->redirect_link,
            'position'      => $request->position ?? 0,
            'status'        => $request->has('status') ? 1 : 1, // default active on create
            'image'         => $path,
        ]);

        return redirect()
            ->route('banner.index')
            ->with('success', 'Banner uploaded successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE BANNER (image optional — only replace if a new one is uploaded)
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $request->validate([
            'title'         => 'nullable|string|max:255',
            'redirect_link' => 'nullable|url|max:500',
            'position'      => 'nullable|integer|min:0',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'title'         => $request->title,
            'redirect_link' => $request->redirect_link,
            'position'      => $request->position ?? $banner->position,
        ];

        if ($request->hasFile('image')) {
            // remove old image file before saving new one
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }
            $data['image'] = $request->file('image')->store('banners', 'public');
        }

        $banner->update($data);

        return redirect()
            ->route('banner.index')
            ->with('success', 'Banner updated successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | TOGGLE ACTIVE / INACTIVE
    |--------------------------------------------------------------------------
    */
    public function toggleStatus($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->update(['status' => !$banner->status]);

        return back()->with('success', 'Banner status updated');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE BANNER
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);

        if ($banner->image) {
            Storage::disk('public')->delete($banner->image);
        }

        $banner->delete();

        return redirect()
            ->route('banner.index')
            ->with('success', 'Banner deleted successfully');
    }
}