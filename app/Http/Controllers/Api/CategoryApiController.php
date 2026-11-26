<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryApiController extends Controller
{
   
    public function index()
    {
        $categories = Category::where('status', 1)
            ->latest()
            ->get();

        $data = $categories->map(function ($category) {

            return [
                'id'          => $category->id,
                'name'        => $category->name,
                'slug'        => $category->slug,
                'description' => $category->description,
                'image'       => $category->image
                    ? url('public/' . $category->image)
                    : null,
                'status'      => $category->status,
            ];

        });

        return response()->json([
            'success' => true,
            'message' => 'Categories fetched successfully',
            'data'    => $data,
        ]);
    }
}