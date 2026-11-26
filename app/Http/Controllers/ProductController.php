<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{

    public function productview($id)
    {
        $product = Product::withCount('reviews')
                    ->withAvg('reviews', 'rating')
                    ->findOrFail($id);

        $relatedProducts = Product::where('id', '!=', $product->id)
                            ->inRandomOrder()
                            ->limit(6)
                            ->get();

        return view('productview', compact('product', 'relatedProducts'));
    }



public function byType($type)
{
    abort_unless(in_array($type, ['men', 'women', 'kids', 'gift']), 404);

    $products = \App\Models\Product::where('type', $type)
        ->where('status', 1)
        ->orderByRaw('COALESCE(stock_qty, 0) > 0 DESC')   // in-stock upar, out-of-stock neeche
        ->latest()
        ->paginate(12);

    return view('shop.type', compact('products', 'type'));
}


    /* ─────────────────────────────────────────
     |  INDEX – List all products
     ───────────────────────────────────────── */
    public function index(Request $request)
    {
        $query = Product::latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $products = $query->paginate(12)->withQueryString();

        return view('product.index', compact('products'));
    }

    /* ─────────────────────────────────────────
     |  SHOW – Single product detail
     ───────────────────────────────────────── */
    // public function show(Product $product)
    // {
    //     $product->loadCount('reviews')->loadAvg('reviews', 'rating');

    //     $relatedProducts = Product::where('id', '!=', $product->id)
    //                         ->inRandomOrder()
    //                         ->limit(6)
    //                         ->get();

    //     // 'related' is passed as an alias too, in case the live blade
    //     // file references $related instead of $relatedProducts.
    //     $related = $relatedProducts;

    //     return view('product.show', compact('product', 'relatedProducts', 'related'));
    // }
    
    public function show(Product $product)
{
    // ⬇️ counts/avg ko shuru se hi ek hi query mein le lo, 
    //    baad mein loadCount()/loadAvg() se dobara mat query karo
    $product = Product::withCount('reviews')
                ->withAvg('reviews', 'rating')
                ->findOrFail($product->id);

    $relatedProducts = Product::where('id', '!=', $product->id)
                        ->inRandomOrder()
                        ->limit(6)
                        ->get();

    // 'related' alias, agar blade file $related use karti hai
    $related = $relatedProducts;

    return view('product.show', compact('product', 'relatedProducts', 'related'));
}

    /* ─────────────────────────────────────────
     |  CREATE – Show add form
     ───────────────────────────────────────── */
    public function create()
    {
        $products = Product::paginate(1);
        return view('product.edit', ['product' => null]);
    }

    /* ─────────────────────────────────────────
     |  STORE – Save new product
     ───────────────────────────────────────── */
    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $data = array_merge($data, $this->handleImages($request));

        Product::create($data);

        return redirect()->route('products.index')
                         ->with('success', '✨ Product added successfully!');
    }

    /* ─────────────────────────────────────────
     |  EDIT – Show edit form
     ───────────────────────────────────────── */
    public function edit(Product $product)
    {
        return view('product.form', compact('product'));
    }

    /* ─────────────────────────────────────────
     |  UPDATE – Save edited product
     ───────────────────────────────────────── */
    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product->id);
        $data = array_merge($data, $this->handleImages($request, $product));

        $product->update($data);

        return redirect()->route('product.index')
                         ->with('success', '✅ Product updated successfully!');
    }

    /* ─────────────────────────────────────────
     |  DESTROY – Delete product
     ───────────────────────────────────────── */
    public function destroy(Product $product)
    {
        // Delete images
        foreach (['image_main', 'image_2', 'image_3', 'image_4'] as $img) {
            if ($product->$img) {
                Storage::disk('public')->delete($product->$img);
            }
        }

        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', '🗑️ Product deleted.');
    }

    /* ─────────────────────────────────────────
     |  TOGGLE Active/Inactive
     ───────────────────────────────────────── */
    public function toggleStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        return back()->with('success', 'Status updated.');
    }

    /* ─────────────────────────────────────────
     |  REVIEW STORE – Save a product review
     |  (with optional photo uploads)
     ───────────────────────────────────────── */
    public function reviewStore(Request $request, Product $product)
    {
        $data = $request->validate([
            'rating'            => 'required|integer|min:1|max:5',
            'comment'           => 'required|string|max:2000',
            'review_images'     => 'nullable|array|max:5',
            'review_images.*'   => 'image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB each
        ]);

        $imagePaths = [];
        if ($request->hasFile('review_images')) {
            foreach ($request->file('review_images') as $image) {
                $imagePaths[] = $image->store('reviews', 'public');
            }
        }

        Review::create([
            'product_id' => $product->id,
            'user_id'    => auth()->id(),
            'rating'     => $data['rating'],
            'comment'    => $data['comment'],
            'images'     => $imagePaths,
        ]);

        return back()->with('success', '⭐ Thanks! Your review has been submitted.');
    }

    /* ─────────────────────────────────────────
     |  PRIVATE HELPERS
     ───────────────────────────────────────── */
    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'           => 'required|string|max:255',
            'tag'            => 'nullable|string|max:100',
            'subtitle'       => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'metal_type'     => 'nullable|string|max:100',
            'stone'          => 'nullable|string|max:100',
            'weight'         => 'nullable|numeric',
            'length'         => 'nullable|string|max:100',
            'certificate'    => 'nullable|string|max:100',
            'color_options'  => 'nullable|string',
            'size_options'   => 'nullable|string',
            'badge'          => 'nullable|string|max:50',
            'stock'          => 'required|integer|min:0',
            'is_active'      => 'boolean',
            'image_main'     => 'nullable|image|max:2048',
            'image_2'        => 'nullable|image|max:2048',
            'image_3'        => 'nullable|image|max:2048',
            'image_4'        => 'nullable|image|max:2048',
        ]);
    }

    private function handleImages(Request $request, ?Product $product = null): array
    {
        $images = [];
        $fields = ['image_main', 'image_2', 'image_3', 'image_4'];

        foreach ($fields as $field) {
            if ($request->hasFile($field)) {
                // Delete old image if updating
                if ($product && $product->$field) {
                    Storage::disk('public')->delete($product->$field);
                }
                $images[$field] = $request->file($field)->store('product', 'public');
            }
        }

        return $images;
    }

    public function liveSearch(Request $request)
    {
        $search = $request->search;

        $products = \App\Models\Product::where('name', 'LIKE', "%{$search}%")
                        ->latest()
                        ->take(8)
                        ->get();

        return response()->json($products);
    }
}