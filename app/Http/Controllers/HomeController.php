<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Slider;
use App\Models\VideoReel;
use App\Models\Banner;
use App\Models\FestivalOffer;

class HomeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HOME PAGE
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        // New Launch + offer popup ke liye (latest 12, stock ho ya na ho)
        $products = Product::latest()->take(12)->get();

        // BEST SELLERS: sirf wo products jo stock me hain (database se hi filter)
        $bestSellers = Product::where('stock_qty', '>', 0)
                        ->latest()
                        ->take(8)
                        ->get();

        $categories = Category::with(['products' => function ($query) {
                            $query->take(8);
                        }])
                        ->latest()
                        ->get();

        $sliders = Slider::where('status', 1)
                        ->latest()
                        ->get();

        $reels = VideoReel::with('product')
                        ->where('status', 1)
                        ->latest()
                        ->take(10)
                        ->get();

        // Admin ke active banners (position ke order me)
        $banners = Banner::where('status', 1)
                        ->orderBy('position')
                        ->latest()
                        ->get();

        // Admin ke LIVE festival offers (active + date ke andar)
        $festivalOffers = FestivalOffer::live()
                        ->latest()
                        ->get();

        return view('welcome', compact(
            'sliders',
            'categories',
            'products',
            'bestSellers',
            'reels',
            'banners',
            'festivalOffers'
        ));
    }


    public function welcomes()
    {
        return view('welcomes');
    }


    public function privacyPolicy()
    {
        return view('privacy-policy');
    }

    /*
    |--------------------------------------------------------------------------
    | CATEGORY PRODUCTS
    |--------------------------------------------------------------------------
    */
    public function categoryProducts(Request $request, $id)
    {
        $categories = Category::latest()->get();
        $category   = Category::findOrFail($id);

        $query = Product::where('category_id', $id)->latest();

        if ($request->get('view') === 'all') {
            // Saare products ek saath (collection)
            $products = $query->get();
        } else {
            $products = $query->paginate(12)->withQueryString();
        }

        return view('category-products', compact(
            'products',
            'categories',
            'category'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | PRODUCT VIEW
    |--------------------------------------------------------------------------
    */
    public function productView($id)
    {
        // Single Product
        $product = Product::findOrFail($id);

        // Categories
        $categories = Category::latest()->get();

        // Related Products: isi category ke SAARE products (current product chhod kar)
        $relatedProducts = Product::where('category_id', $product->category_id)
                            ->where('id', '!=', $product->id)
                            ->latest()
                            ->get();

        return view('productview', compact(
            'product',
            'relatedProducts',
            'categories'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT PAGE
    |--------------------------------------------------------------------------
    */
    public function checkout()
    {
        // Categories
        $categories = Category::latest()->get();

        return view('checkout', compact('categories'));
    }


    public function liveSearch(Request $request)
    {
        $search = $request->get('search');

        if (!$search) {
            return response()->json([]);
        }

        // selling_price + discount_price bhejna zaroori hai (layout ka live search inhi ko use karta hai)
        $products = Product::where('name', 'like', '%' . $search . '%')
                        ->select('id', 'name', 'selling_price', 'discount_price', 'images')
                        ->latest()
                        ->take(10)
                        ->get();

        return response()->json($products);
    }


    public function offers(Request $request)
    {
        $query = Product::whereNotNull('discount_price')
            ->where('discount_price', '>', 0)
            ->whereColumn('discount_price', '<', 'selling_price');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        switch ($request->get('sort')) {
            case 'price_low':
                $query->orderBy('discount_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('discount_price', 'desc');
                break;
            case 'discount':
                $query->orderByRaw('(selling_price - discount_price) / selling_price DESC');
                break;
            default:
                $query->latest();
        }

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::latest()->get();

        return view('offers', compact('products', 'categories'));
    }

    // terms and conditions
    public function termsandconditions()
    {
        return view('termsconditions');
    }

    // shipping and delivery
    public function shippingdelivery()
    {
        return view('shippingdelivery');
    }

    // returnsexchanges
    public function returnsexchanges()
    {
        return view('returnsexchanges');
    }

    // faqs
    public function faqs()
    {
        return view('faqs');
    }

    // Blog
    public function blog()
    {
        return view('blog');
    }

    public function ourProfessionals()
    {
        return view('our-professionals');
    }

    // The Mobeen story
    public function mobeenStory()
    {
        return view('team.mobeen-ansari');
    }

    // irfan Story
    public function irfanStory()
    {
        return view('team.irfan-ansari');
    }

    // noor Story
    public function noorStory()
    {
        return view('team.noor-mazhar');
    }

    // The Our story
    public function ourstory()
    {
        return view('our_story');
    }
}