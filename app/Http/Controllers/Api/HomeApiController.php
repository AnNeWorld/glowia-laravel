<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Slider;
use App\Models\VideoReel;
use App\Models\Banner;
use App\Models\FestivalOffer;

class HomeApiController extends Controller
{
    public function index()
    {
        try {
            $products = Product::latest()->take(12)->get();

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

            $banners = Banner::where('status', 1)
                            ->orderBy('position')
                            ->latest()
                            ->get();

            $festivalOffers = FestivalOffer::live()
                            ->latest()
                            ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'sliders'         => $sliders,
                    'categories'      => $categories,
                    'products'        => $products,
                    'reels'           => $reels,
                    'banners'         => $banners,
                    'festival_offers' => $festivalOffers,
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}