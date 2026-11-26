<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AdminProductController extends Controller
{
    // Purity/karat options used by the quick-add form (jewellery specific)
    public const PURITY_OPTIONS = [
        '24K Gold',
        '22K Gold',
        '18K Gold',
        '14K Gold',
        'Rose Gold',
        'White Gold',
        'Silver 925',
        'Platinum',
    ];

    // ✅ Product page par jo colour/finish options dikhte hain (admin yahin se choose karta hai)
    public const COLOR_OPTIONS = ['Gold', 'Rose Gold', 'Rhodium'];

    // Add Product chooser page ke 4 cards
    public const PRODUCT_TYPES = [
        'men'   => ['label' => 'Men',   'icon' => 'bi-person',       'color' => '#0d6efd'],
        'women' => ['label' => 'Women', 'icon' => 'bi-person-heart', 'color' => '#d63384'],
        'kids'  => ['label' => 'Kids',  'icon' => 'bi-balloon',      'color' => '#fd7e14'],
        'gift'  => ['label' => 'Gift',  'icon' => 'bi-gift',         'color' => '#198754'],
    ];

    // Har type ke extra fields  =>  name => [label, input type, options]
    public const TYPE_FIELDS = [
        'men' => [
            'ring_size'    => ['Ring Size', 'text'],
            'chain_length' => ['Chain Length (inch)', 'text'],
            'style'        => ['Style', 'select', ['Chain', 'Bracelet', 'Ring', 'Kada', 'Pendant']],
        ],
        'women' => [
            'ring_size' => ['Ring Size', 'text'],
            'style'     => ['Style', 'select', ['Necklace', 'Earrings', 'Ring', 'Bangles', 'Mangalsutra', 'Anklet']],
            'occasion'  => ['Occasion', 'select', ['Daily Wear', 'Bridal', 'Party', 'Festive']],
        ],
        'kids' => [
            'age_group' => ['Age Group', 'select', ['0-2 Years', '2-5 Years', '5-10 Years', '10+ Years']],
            'style'     => ['Style', 'select', ['Bracelet', 'Chain', 'Earrings', 'Anklet', 'Ring']],
        ],
        'gift' => [
            'gift_for'  => ['Gift For', 'select', ['Husband', 'Wife', 'Mother', 'Father', 'Kids', 'Friend']],
            'occasion'  => ['Occasion', 'select', ['Birthday', 'Anniversary', 'Wedding', 'Rakhi', 'Diwali']],
            'gift_wrap' => ['Gift Wrap Available', 'select', ['Yes', 'No']],
        ],
    ];

    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Category filter (view me filterCategory dropdown hai)
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Product type filter (men / women / kids / gift) - optional
        if ($request->filled('product_type')) {
            $query->where('product_type', $request->product_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->stock === 'in') {
            $query->where('stock_qty', '>', 0);
        } elseif ($request->stock === 'out') {
            $query->where('stock_qty', '<=', 0);
        }

        $query->latest();

        $perPage  = (int) $request->input('per_page', 10);
        $products = $query->paginate($perPage)->withQueryString();

        // Stats (view + AJAX dono me chahiye)
        $totalProducts    = Product::count();
        $activeCount      = Product::where('status', 1)->count();
        $inactiveCount    = Product::where('status', 0)->count();
        $totalStock       = (int) Product::sum('stock_qty');
        $totalOrders      = Order::count();
        $totalOrderAmount = Order::sum('total_amount');

        $imageUrl = fn ($img) => asset('storage/' . ltrim($img, '/'));

        if ($request->ajax() || $request->boolean('ajax') || $request->wantsJson()) {
            return response()->json([
                'products' => $products->getCollection()->map(function ($p) use ($imageUrl) {
                    return [
                        'id'             => $p->id,
                        'name'           => $p->name,
                        'brand'          => $p->brand,
                        'description'    => $p->description,
                        'selling_price'  => $p->selling_price ?? 0,
                        'discount_price' => $p->discount_price,
                        'discount_type'  => $p->discount_type,
                        'discount_value' => $p->discount_value,
                        'colors'         => $this->colorList($p),
                        'stock_qty'      => $p->stock_qty,
                        'status'         => (bool) $p->status,
                        'image_urls'     => collect(is_array($p->images) ? $p->images : [])
                                                ->map($imageUrl)->values()->all(),
                        'show_url'       => route('products.show', $p->id),
                        'quick_edit_url' => route('products.quickEdit', $p->id),
                        'edit_url'       => route('products.edit', $p->id),
                        'delete_url'     => route('products.destroy', $p->id),
                    ];
                }),
                'total'          => $products->total(),
                'from'           => $products->firstItem() ?? 0,
                'to'             => $products->lastItem() ?? 0,
                'current_page'   => $products->currentPage(),
                'last_page'      => $products->lastPage(),
                'has_pages'      => $products->hasPages(),
                'total_products' => $totalProducts,
                'active_count'   => $activeCount,
                'inactive_count' => $inactiveCount,
                'total_stock'    => $totalStock,
            ]);
        }

        $categories   = Category::all();
        $colorOptions = self::COLOR_OPTIONS;

        return view('product.index', compact(
            'products', 'categories', 'colorOptions',
            'totalProducts', 'activeCount', 'inactiveCount', 'totalStock',
            'totalOrders', 'totalOrderAmount'
        ));
    }

    public function create()
    {
        $categories = Category::all();
        return view('product.create', compact('categories'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $related = Product::where('id', '!=', $product->id)->inRandomOrder()->limit(6)->get();
        return view('product.show', compact('product', 'related'));
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        // UNIQUE SLUG GENERATE
        $data['slug'] = $this->generateUniqueSlug($request->name);

        $data['is_featured'] = $request->has('is_featured');
        $data['is_trending'] = $request->has('is_trending');
        $data['status']      = $request->status ?? 1;

        // MULTIPLE IMAGE UPLOAD -> JSON array (chosen "featured" image moved to index 0)
        $data['images'] = $this->handleImages($request, (int) $request->input('featured_index', 0));

        Product::create($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Created Successfully');
    }

    public function storeBulk(Request $request)
    {
        $validated = $request->validate([
            'products'                       => 'required|array|min:1',
            'products.*.name'                => 'required|max:255',
            'products.*.category_id'         => 'nullable|exists:categories,id',
            'products.*.sku'                 => 'nullable|max:255',
            'products.*.barcode'             => 'nullable|max:255',
            'products.*.brand'               => 'nullable|max:255',
            'products.*.hsn_code'            => 'nullable|max:255',
            'products.*.short_description'   => 'nullable|string|max:500',
            'products.*.description'         => 'nullable|string',
            'products.*.images'              => 'nullable|array',
            'products.*.images.*'            => 'image|mimes:jpg,jpeg,png,webp',
            'products.*.video_url'           => 'nullable|url',
            'products.*.selling_price'       => 'nullable|numeric|min:0',
            'products.*.discount_price'      => 'nullable|numeric|min:0',
            'products.*.cost_price'          => 'nullable|numeric|min:0',
            'products.*.stock_qty'           => 'nullable|numeric|min:0',
            'products.*.min_stock'           => 'nullable|numeric|min:0',
            'products.*.weight'              => 'nullable|numeric|min:0',
            'products.*.gross_weight'        => 'nullable|numeric|min:0',
            'products.*.net_weight'          => 'nullable|numeric|min:0',
            'products.*.gold_weight'         => 'nullable|numeric|min:0',
            'products.*.diamond_weight'      => 'nullable|numeric|min:0',
            'products.*.stone_weight'        => 'nullable|numeric|min:0',
            'products.*.gold_rate'           => 'nullable|numeric|min:0',
            'products.*.purity'              => 'nullable|string|max:50',
            'products.*.hallmark'            => 'nullable|string|max:100',
            'products.*.making_charge'       => 'nullable|numeric|min:0',
            'products.*.making_charge_type'  => 'nullable|in:fixed,percent,per_gram',
            'products.*.diamond_clarity'     => 'nullable|string|max:50',
            'products.*.diamond_color'       => 'nullable|string|max:50',
            'products.*.gst_percent'         => 'nullable|numeric|min:0|max:100',
            'products.*.meta_title'          => 'nullable|string|max:255',
            'products.*.meta_keywords'       => 'nullable|string|max:500',
            'products.*.meta_description'    => 'nullable|string|max:500',
            'products.*.status'              => 'nullable|in:0,1',
            'products.*.payment_mode'        => 'nullable|in:online,cod_online',
            'products.*.cod_max_amount'      => 'nullable|numeric|min:0',
            'products.*.cod_note'            => 'nullable|string|max:500',
        ]);

        $created = 0;
        $errors = [];

        foreach ($validated['products'] as $index => $productData) {
            $data = $this->pickProductFields($productData);

            $data['slug']        = $this->generateUniqueSlug($productData['name']);
            $data['is_featured'] = !empty($productData['is_featured']);
            $data['is_trending'] = !empty($productData['is_trending']);
            $data['status']      = $productData['status'] ?? 1;

            // Handle images with validation
            $imageErrors = $this->validateBulkImages($request->file("products.$index.images"));
            if (!empty($imageErrors)) {
                $errors[] = "Product #" . ($index + 1) . ": " . implode(", ", $imageErrors);
                continue;
            }

            $data['images'] = $this->handleImagesArray($request->file("products.$index.images"));

            Product::create($data);
            $created++;
        }

        if (!empty($errors)) {
            return redirect()
                ->route('products.index')
                ->with('warning', $created . ' products created, but ' . count($errors) . ' had issues: ' . implode(" | ", $errors));
        }

        return redirect()
            ->route('products.index')
            ->with('success', $created . ' Products Created Successfully');
    }

    public function edit(Product $product)
    {
        $categories   = Category::all();
        $colorOptions = self::COLOR_OPTIONS;
        return view('product.edit', compact('product', 'categories', 'colorOptions'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);

        // UNIQUE SLUG
        $data['slug'] = $this->generateUniqueSlug($request->name, $product->id);

        // FEATURED / TRENDING
        $data['is_featured'] = $request->has('is_featured');
        $data['is_trending'] = $request->has('is_trending');
        $data['status']      = $request->status ?? 1;

        // UPDATE IMAGES (only if new ones were uploaded), chosen "featured" image moved to index 0
        $newImages = $this->handleImages($request, (int) $request->input('featured_index', 0));

        if (!empty($newImages)) {
            // DELETE OLD IMAGES
            if (!empty($product->images)) {
                foreach ($product->images as $img) {
                    Storage::disk('public')->delete($img);
                }
            }
            $data['images'] = $newImages;
        }

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Updated Successfully');
    }

    public function destroy(Product $product)
    {
        // DELETE IMAGES
        if (!empty($product->images)) {
            foreach ($product->images as $img) {
                Storage::disk('public')->delete($img);
            }
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Deleted Successfully');
    }

    /* ─────────────────────────────────────────
     |  BULK DESTROY – "Delete Selected" button
     |  Route: DELETE /admin/products/bulk-delete
     |  Route name: products.bulkDestroy
     ───────────────────────────────────────── */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'integer|exists:products,id',
        ]);

        $products = Product::whereIn('id', $request->ids)->get();

        foreach ($products as $product) {
            if (!empty($product->images) && is_array($product->images)) {
                foreach ($product->images as $img) {
                    Storage::disk('public')->delete($img);
                }
            }
            $product->delete();
        }

        return redirect()
            ->route('products.index')
            ->with('success', count($request->ids) . ' product(s) deleted successfully.');
    }

    /* ─────────────────────────────────────────
     |  TOGGLE Active/Inactive
     |  Route: GET /admin/products/{product}/toggle
     |  Route name: products.toggle
     ───────────────────────────────────────── */
    public function toggleStatus(Product $product)
    {
        $product->update(['status' => !$product->status]);

        return back()->with('success', 'Status updated.');
    }

    public function deleteImage(Request $request, Product $product)
    {
        $request->validate([
            'image' => 'required|string',
        ]);

        $images = $product->images ?? [];

        if (($key = array_search($request->image, $images)) !== false) {
            Storage::disk('public')->delete($images[$key]);
            unset($images[$key]);
            $product->update(['images' => array_values($images)]);
        }

        return back()->with('success', 'Image removed.');
    }

    public function applyDiscount(Request $request)
    {
        $request->validate([
            'discount_type'  => 'required|in:percent,flat',
            'discount_value' => 'required|numeric|min:0',
            'apply_to'       => 'required|in:all,selected',
            'ids'            => 'required_if:apply_to,selected|array',
        ]);

        $query = $request->apply_to === 'all'
            ? Product::query()
            : Product::whereIn('id', $request->ids);

        $products = $query->get();

        foreach ($products as $product) {
            $base = $product->selling_price ?? 0;

            $product->update([
                'discount_type'  => $request->discount_type,
                'discount_value' => $request->discount_value,
                'discount_price' => $this->calcDiscountPrice($base, $request->discount_type, $request->discount_value),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => count($products) . ' product(s) par discount apply ho gaya',
            'count'   => count($products),
        ]);
    }

    public function removeDiscount(Request $request)
    {
        $request->validate([
            'apply_to' => 'required|in:all,selected',
            'ids'      => 'required_if:apply_to,selected|array',
        ]);

        $query = $request->apply_to === 'all'
            ? Product::query()
            : Product::whereIn('id', $request->ids);

        $count = $query->count();

        $query->update([
            'discount_type'  => null,
            'discount_value' => null,
            'discount_price' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => $count . ' product(s) se discount hata diya gaya',
        ]);
    }

    /* ─────────────────────────────────────────
     |  INLINE UPDATE – table me hi direct save
     |  Route: PATCH /admin/products/{product}/inline-update
     |  Route name: products.inlineUpdate
     |
     |  field = stock_qty | description | selling_price | discount | colors
     ───────────────────────────────────────── */
    public function inlineUpdate(Request $request, Product $product)
    {
        $request->validate([
            'field' => 'required|in:stock_qty,description,selling_price,discount,colors',
        ]);

        $field   = $request->field;
        $message = 'Updated successfully';

        switch ($field) {

            case 'stock_qty':
                $request->validate(['value' => 'required|numeric|min:0']);
                $product->update(['stock_qty' => $request->value]);
                $message = 'Stock updated';
                break;

            case 'description':
                $request->validate(['value' => 'nullable|string']);
                $product->update(['description' => $request->value]);
                $message = 'Description updated';
                break;

            case 'selling_price':
                $request->validate(['value' => 'required|numeric|min:0']);

                $update = ['selling_price' => $request->value];

                // Agar discount laga hua hai to naye price ke hisaab se dobara calculate karo
                if ($product->discount_type && (float) $product->discount_value > 0) {
                    $update['discount_price'] = $this->calcDiscountPrice(
                        (float) $request->value,
                        $product->discount_type,
                        (float) $product->discount_value
                    );
                }

                $product->update($update);
                $message = 'Price updated';
                break;

            case 'discount':
                $request->validate([
                    'discount_type' => 'nullable|in:percent,flat',
                    'value'         => 'nullable|numeric|min:0',
                ]);

                $value = (float) $request->input('value', 0);
                $type  = $request->input('discount_type') ?: 'percent';

                if ($value <= 0) {
                    // Khali / 0 = discount hata do
                    $product->update([
                        'discount_type'  => null,
                        'discount_value' => null,
                        'discount_price' => null,
                    ]);
                    $message = 'Discount removed';
                    break;
                }

                $base = (float) ($product->selling_price ?? 0);

                if ($base <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Pehle product ka price set karo, phir discount lagao.',
                    ], 422);
                }

                if ($type === 'percent' && $value > 100) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Percentage 100 se zyada nahi ho sakta.',
                    ], 422);
                }

                if ($type === 'flat' && $value >= $base) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Flat discount price se kam hona chahiye.',
                    ], 422);
                }

                $product->update([
                    'discount_type'  => $type,
                    'discount_value' => $value,
                    'discount_price' => $this->calcDiscountPrice($base, $type, $value),
                ]);
                $message = 'Discount applied';
                break;

            case 'colors':
                $request->validate([
                    'value'   => 'nullable|array',
                    'value.*' => ['string', Rule::in(self::COLOR_OPTIONS)],
                ]);

                // Sirf allowed colours, original order me
                $selected = array_values(array_intersect(self::COLOR_OPTIONS, (array) $request->input('value', [])));

                $product->update(['colors' => $selected]);
                $message = count($selected) ? 'Colours saved' : 'Colours cleared (product page par koi colour nahi dikhega)';
                break;
        }

        $product->refresh();

        return response()->json([
            'success' => true,
            'message' => $message,
            'field'   => $field,
            'data'    => [
                'selling_price'  => $product->selling_price,
                'discount_price' => $product->discount_price,
                'discount_type'  => $product->discount_type,
                'discount_value' => $product->discount_value,
                'stock_qty'      => $product->stock_qty,
                'colors'         => $this->colorList($product),
            ],
        ]);
    }

    /* ─────────────────────────────────────────
     |  ADD PRODUCT BY TYPE  (Men / Women / Kids / Gift)
     |  Routes:
     |    GET  /admin/products/add          -> products.chooseType
     |    GET  /admin/products/add/{type}   -> products.typedCreate
     |    POST /admin/products/add/{type}   -> products.typedStore
     |  Type-specific fields `extra_data` JSON column me save hote hain.
     ───────────────────────────────────────── */
    public function chooseType()
    {
        return view('product.choose-type', ['types' => self::PRODUCT_TYPES]);
    }

    public function typedCreate(string $type)
    {
        abort_unless(isset(self::PRODUCT_TYPES[$type]), 404);

        $categories    = Category::all();
        $purityOptions = self::PURITY_OPTIONS;
        $typeInfo      = self::PRODUCT_TYPES[$type];
        $extraFields   = self::TYPE_FIELDS[$type] ?? [];

        return view('product.typed-create', compact(
            'type', 'typeInfo', 'extraFields', 'categories', 'purityOptions'
        ));
    }

    public function typedStore(Request $request, string $type)
    {
        abort_unless(isset(self::PRODUCT_TYPES[$type]), 404);

        $rules = [
            'category_id'      => 'nullable|exists:categories,id',
            'name'             => 'required|max:255',
            'sku'              => 'nullable|max:255',
            'barcode'          => 'nullable|max:255',
            'purity'           => 'nullable|string|max:50',
            'selling_price'    => 'nullable|numeric|min:0',
            'stock_qty'        => 'nullable|numeric|min:0',
            'description'      => 'nullable|string',
            'images'           => 'nullable|array',
            'images.*'         => 'image|mimes:jpg,jpeg,png,webp',
            'meta_title'       => 'nullable|string|max:255',
            'meta_keywords'    => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:500',
        ];

        // Type ke extra fields ke rules
        $extraKeys = array_keys(self::TYPE_FIELDS[$type] ?? []);
        foreach ($extraKeys as $key) {
            $rules[$key] = 'nullable|string|max:100';
        }

        $validated = $request->validate($rules);

        // Extra fields alag nikaal ke JSON me (naye columns nahi banane padte)
        $extra = [];
        foreach ($extraKeys as $key) {
            if (!empty($validated[$key])) {
                $extra[$key] = $validated[$key];
            }
            unset($validated[$key]);
        }

        unset($validated['images']);

        $validated['slug']         = $this->generateUniqueSlug($request->name);
        $validated['status']       = 1;
        $validated['product_type'] = $type;
        $validated['extra_data']   = $extra;
        $validated['stock_qty']    = $validated['stock_qty'] ?? 0;
        $validated['images']       = $this->handleImages($request, (int) $request->input('featured_index', 0));

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', ucfirst($type) . ' product added successfully');
    }

    /* ─────────────────────────────────────────
     |  QUICK ADD – lightweight form
     |  Routes:
     |    GET  /admin/products/quick-create  -> products.quickCreate
     |    POST /admin/products/quick-store   -> products.quickStore
     ───────────────────────────────────────── */
    public function quickCreate()
    {
        $categories    = Category::all();
        $purityOptions = self::PURITY_OPTIONS;

        return view('product.quick-create', compact('categories', 'purityOptions'));
    }

    public function quickStore(Request $request)
    {
        $data = $request->validate([
            'category_id'      => 'nullable|exists:categories,id',
            'name'             => 'required|max:255',
            'sku'              => 'nullable|max:255',
            'barcode'          => 'nullable|max:255',
            'purity'           => 'nullable|string|max:50',
            'selling_price'    => 'nullable|numeric|min:0',
            'description'      => 'nullable|string',
            'images'           => 'nullable|array',
            'images.*'         => 'image|mimes:jpg,jpeg,png,webp',
            'meta_title'       => 'nullable|string|max:255',
            'meta_keywords'    => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $data['slug']   = $this->generateUniqueSlug($request->name);
        $data['status'] = 1;

        // Chosen "featured" image moved to index 0
        $data['images'] = $this->handleImages($request, (int) $request->input('featured_index', 0));

        Product::create($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Quickly Added Successfully');
    }

    /* ─────────────────────────────────────────
     |  QUICK EDIT
     |  Routes:
     |    GET   /admin/products/{product}/quick-edit   -> products.quickEdit
     |    PATCH /admin/products/{product}/quick-update -> products.quickUpdate
     ───────────────────────────────────────── */
    public function quickEdit(Product $product)
    {
        $categories    = Category::all();
        $purityOptions = self::PURITY_OPTIONS;

        return view('product.quick-edit', compact('product', 'categories', 'purityOptions'));
    }

    public function quickUpdate(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id'           => 'nullable|exists:categories,id',
            'name'                  => 'required|max:255',
            'sku'                   => 'nullable|max:255',
            'barcode'               => 'nullable|max:255',
            'purity'                => 'nullable|string|max:50',
            'selling_price'         => 'nullable|numeric|min:0',
            'description'           => 'nullable|string',
            'images'                => 'nullable|array',
            'images.*'              => 'image|mimes:jpg,jpeg,png,webp',
            'existing_images_order' => 'nullable|string',
            'meta_title'            => 'nullable|string|max:255',
            'meta_keywords'         => 'nullable|string|max:500',
            'meta_description'      => 'nullable|string|max:500',
        ]);

        // existing_images_order / images / featured_index ko products table me save nahi karna
        unset($data['existing_images_order'], $data['images']);

        // Only regenerate slug if the name actually changed
        if ($request->name !== $product->name) {
            $data['slug'] = $this->generateUniqueSlug($request->name, $product->id);
        }

        // ── IMAGES: reorder / remove existing + append new uploads ──
        $currentImages   = is_array($product->images) ? $product->images : [];
        $orderedExisting = $currentImages; // default: kuch na badle to sab rakho

        if ($request->has('existing_images_order')) {
            $submitted = json_decode($request->input('existing_images_order'), true);

            if (is_array($submitted)) {
                // sirf wahi paths lo jo is product ke hain (security) + duplicates hatao
                $orderedExisting = array_values(
                    array_unique(array_intersect($submitted, $currentImages))
                );
            }
        }

        // Jo images hataayi gayi, unko storage se delete karo
        foreach (array_diff($currentImages, $orderedExisting) as $img) {
            Storage::disk('public')->delete($img);
        }

        // Naye uploads (featured_index sirf naye uploads ke beech kaam karega)
        $newImages = $this->handleImages($request, (int) $request->input('featured_index', 0));

        // Final: purani (nayi order me) + nayi uploads peeche
        $data['images'] = array_values(array_merge($orderedExisting, $newImages));

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Updated Successfully');
    }

    /* ─────────────────────────────────────────
     |  CSV IMPORT – bulk upload via .csv
     |  Routes:
     |    GET  /admin/products/import  -> products.import.form
     |    POST /admin/products/import  -> products.import
     ───────────────────────────────────────── */
    public function importForm()
    {
        return view('product.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:csv,txt',
        ]);

        $path   = $request->file('excel_file')->getRealPath();
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return redirect()
                ->route('products.import.form')
                ->with('error', 'Could not read the uploaded file.');
        }

        // Strip UTF-8 BOM if Excel added one
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $headerRow = fgetcsv($handle);
        if ($headerRow === false) {
            fclose($handle);
            return redirect()
                ->route('products.import.form')
                ->with('error', 'The file appears to be empty.');
        }

        $headers = array_map(function ($h) {
            return strtolower(trim(str_replace(' ', '_', (string) $h)));
        }, $headerRow);

        $imported = 0;
        $skipped  = [];
        $rowNum   = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;

            $isEmptyRow = count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0;
            if ($isEmptyRow) {
                continue;
            }

            $data = [];
            foreach ($headers as $i => $key) {
                $data[$key] = $row[$i] ?? null;
            }

            $name = trim((string) ($data['name'] ?? ''));
            if ($name === '') {
                $skipped[] = "Row {$rowNum}: name was empty";
                continue;
            }

            try {
                $categoryId = $data['category_id'] ?? null;
                if (empty($categoryId) && !empty($data['category'])) {
                    $categoryId = Category::where('name', trim($data['category']))->value('id');
                }

                Product::create([
                    'category_id'        => $categoryId,
                    'name'               => $name,
                    'slug'               => $this->generateUniqueSlug($name),
                    'sku'                => $this->nullIfBlank($data['sku'] ?? null),
                    'barcode'            => $this->nullIfBlank($data['barcode'] ?? null),
                    'brand'              => $this->nullIfBlank($data['brand'] ?? null),
                    'hsn_code'           => $this->nullIfBlank($data['hsn_code'] ?? null),
                    'short_description'  => $this->nullIfBlank($data['short_description'] ?? null),
                    'description'        => $this->nullIfBlank($data['description'] ?? null),
                    'selling_price'      => $this->nullIfBlank($data['selling_price'] ?? null),
                    'cost_price'         => $this->nullIfBlank($data['cost_price'] ?? null),
                    'stock_qty'          => $this->nullIfBlank($data['stock_qty'] ?? null) ?? 0,
                    'min_stock'          => $this->nullIfBlank($data['min_stock'] ?? null),
                    'weight'             => $this->nullIfBlank($data['weight'] ?? null),
                    'gross_weight'       => $this->nullIfBlank($data['gross_weight'] ?? null),
                    'net_weight'         => $this->nullIfBlank($data['net_weight'] ?? null),
                    'gold_weight'        => $this->nullIfBlank($data['gold_weight'] ?? null),
                    'diamond_weight'     => $this->nullIfBlank($data['diamond_weight'] ?? null),
                    'stone_weight'       => $this->nullIfBlank($data['stone_weight'] ?? null),
                    'gold_rate'          => $this->nullIfBlank($data['gold_rate'] ?? null),
                    'purity'             => $this->nullIfBlank($data['purity'] ?? null),
                    'hallmark'           => $this->nullIfBlank($data['hallmark'] ?? null),
                    'making_charge'      => $this->nullIfBlank($data['making_charge'] ?? null),
                    'making_charge_type' => $this->nullIfBlank($data['making_charge_type'] ?? null),
                    'diamond_clarity'    => $this->nullIfBlank($data['diamond_clarity'] ?? null),
                    'diamond_color'      => $this->nullIfBlank($data['diamond_color'] ?? null),
                    'gst_percent'        => $this->nullIfBlank($data['gst_percent'] ?? null),
                    'meta_title'         => $this->nullIfBlank($data['meta_title'] ?? null),
                    'meta_keywords'      => $this->nullIfBlank($data['meta_keywords'] ?? null),
                    'meta_description'   => $this->nullIfBlank($data['meta_description'] ?? null),
                    'status'             => 1,
                ]);

                $imported++;
            } catch (\Throwable $e) {
                $skipped[] = "Row {$rowNum} ({$name}): " . $e->getMessage();
            }
        }

        fclose($handle);

        $message = $imported . ' product(s) imported successfully.';
        if (!empty($skipped)) {
            $message .= ' ' . count($skipped) . ' row(s) skipped: ' . implode(' | ', $skipped);
        }

        return redirect()
            ->route('products.index')
            ->with($skipped ? 'warning' : 'success', $message);
    }

    /* ─────────────────────────────────────────
     |  PRIVATE HELPERS
     ───────────────────────────────────────── */

    /**
     * Product ke saved colours ko hamesha clean array me return karta hai
     * (cast ho ya JSON string — dono chalega) aur sirf allowed colours rakhta hai.
     */
    private function colorList($product): array
    {
        $raw = $product->colors ?? [];

        if (is_string($raw)) {
            $raw = json_decode($raw, true) ?: [];
        }

        if (!is_array($raw)) {
            return [];
        }

        return array_values(array_intersect(self::COLOR_OPTIONS, $raw));
    }

    private function calcDiscountPrice($base, $type, $value): float
    {
        $base  = (float) $base;
        $value = (float) $value;

        $price = $type === 'percent'
            ? $base - ($base * $value / 100)
            : $base - $value;

        return max(round($price, 2), 0);
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name'        => 'required|max:255',
            'sku'         => 'nullable|max:255',
            'barcode'     => 'nullable|max:255',
            'brand'       => 'nullable|max:255',
            'hsn_code'    => 'nullable|max:255',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'images'   => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp',
            'video_url' => 'nullable|url',
            'selling_price'  => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'cost_price'     => 'nullable|numeric|min:0',
            'stock_qty' => 'nullable|numeric|min:0',
            'min_stock' => 'nullable|numeric|min:0',
            'weight'       => 'nullable|numeric|min:0',
            'gross_weight' => 'nullable|numeric|min:0',
            'net_weight'   => 'nullable|numeric|min:0',
            'gold_weight'    => 'nullable|numeric|min:0',
            'diamond_weight' => 'nullable|numeric|min:0',
            'stone_weight'   => 'nullable|numeric|min:0',
            'gold_rate' => 'nullable|numeric|min:0',
            'purity'   => 'nullable|string|max:50',
            'hallmark' => 'nullable|string|max:100',
            'making_charge'      => 'nullable|numeric|min:0',
            'making_charge_type' => 'nullable|in:fixed,percent,per_gram',
            'diamond_clarity' => 'nullable|string|max:50',
            'diamond_color'   => 'nullable|string|max:50',
            'gst_percent' => 'nullable|numeric|min:0|max:100',
            'meta_title'       => 'nullable|string|max:255',
            'meta_keywords'    => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:500',
            'payment_mode'     => 'nullable|in:online,cod_online',
            'cod_max_amount'   => 'nullable|numeric|min:0',
            'cod_note'         => 'nullable|string|max:500',
            // ✅ Colour checkboxes (name="colors[]") — edit/create form me lagao to yahin save ho jayenge
            'colors'           => 'nullable|array',
            'colors.*'         => ['string', Rule::in(self::COLOR_OPTIONS)],
        ]);
    }

    private function validateBulkImages($files): array
    {
        $errors = [];
        if (empty($files)) {
            return $errors;
        }

        foreach ($files as $file) {
            if (!$file->isValid()) {
                $errors[] = 'Invalid file';
                continue;
            }

            // Check file type
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($file->getMimeType(), $allowed)) {
                $errors[] = 'Only JPG, PNG, WEBP images are allowed';
            }
        }

        return $errors;
    }

    /**
     * Stores every uploaded "images[]" file and returns the array of
     * stored paths. If $featuredIndex points to a valid uploaded file
     * (and isn't already first), that file is moved to index 0.
     */
    private function handleImages(Request $request, int $featuredIndex = 0): array
    {
        $paths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if ($file->isValid()) {
                    $paths[] = $file->store('products', 'public');
                }
            }
        }

        if ($featuredIndex > 0 && isset($paths[$featuredIndex])) {
            $featured = $paths[$featuredIndex];
            unset($paths[$featuredIndex]);
            array_unshift($paths, $featured);
            $paths = array_values($paths);
        }

        return $paths;
    }

    private function handleImagesArray($files): array
    {
        $paths = [];

        if ($files) {
            foreach ($files as $file) {
                if ($file && $file->isValid()) {
                    $paths[] = $file->store('products', 'public');
                }
            }
        }

        return $paths;
    }

    private function pickProductFields(array $productData): array
    {
        $allowed = [
            'category_id', 'name', 'sku', 'barcode', 'brand', 'hsn_code',
            'short_description', 'description', 'video_url',
            'selling_price', 'discount_price', 'cost_price',
            'stock_qty', 'min_stock',
            'weight', 'gross_weight', 'net_weight',
            'gold_weight', 'diamond_weight', 'stone_weight',
            'gold_rate', 'purity', 'hallmark',
            'making_charge', 'making_charge_type',
            'diamond_clarity', 'diamond_color',
            'gst_percent',
            'meta_title', 'meta_keywords', 'meta_description',
            'payment_mode', 'cod_max_amount', 'cod_note',
        ];

        return array_intersect_key($productData, array_flip($allowed));
    }

    private function nullIfBlank($value)
    {
        if ($value === null) {
            return null;
        }
        $trimmed = trim((string) $value);
        return $trimmed === '' ? null : $trimmed;
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $i = 1;

        $query = Product::where('slug', $slug);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        while ($query->exists()) {
            $slug = $baseSlug . '-' . $i;
            $i++;

            $query = Product::where('slug', $slug);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
        }

        return $slug;
    }
}