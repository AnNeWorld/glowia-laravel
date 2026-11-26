<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class AdminCategoryController extends Controller
{
    public function index()
    {
        // Admin ko sab dikhengi (active + inactive)
        $categories = Category::latest()->get();

        return view('admincategory', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'slug'   => 'nullable|string|max:255',
            'image'  => 'nullable|image',
            'status' => 'required|in:0,1',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $image   = $request->file('image');
            $newName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/category'), $newName);
            $imageName = 'uploads/category/'.$newName;
        }

        Category::create([
            'name'        => $request->name,
            'slug'        => $request->slug,
            'image'       => $imageName,
            'description' => $request->description,
            'status'      => $request->status,
        ]);

        return redirect('admin/category');
    }

    public function edit($id)
    {
        $category   = Category::findOrFail($id);
        $categories = Category::latest()->get();

        return view('admincategory', compact('category', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'slug'   => 'nullable|string|max:255',
            'image'  => 'nullable|image',
            'status' => 'required|in:0,1',
        ]);

        $category  = Category::findOrFail($id);
        $imageName = $category->image;

        if ($request->hasFile('image')) {
            $image   = $request->file('image');
            $newName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/category'), $newName);
            $imageName = 'uploads/category/'.$newName;
        }

        $category->update([
            'name'        => $request->name,
            'slug'        => $request->slug,
            'image'       => $imageName,
            'description' => $request->description,
            'status'      => $request->status,   // ← fix: pehle missing tha
        ]);

        return redirect('admin/category');
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect('admin/category');
    }
}