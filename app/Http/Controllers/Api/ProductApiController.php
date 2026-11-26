<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductApiController extends Controller
{
    /**
     * Get all active products
     */
    public function index()
    {
        $products = Product::with('category')
            ->where('status', 1)
            ->latest()
            ->get();

        $data = $products->map(function ($product) {

            return [
                'id' => $product->id,

                'name' => $product->name,
                'slug' => $product->slug,

                'category_id' => $product->category_id,
                'category' => $product->category ? [
                    'id' => $product->category->id,
                    'name' => $product->category->name,
                    'slug' => $product->category->slug,
                ] : null,

                'sku' => $product->sku,
                'barcode' => $product->barcode,
                'brand' => $product->brand,
                'hsn_code' => $product->hsn_code,

                'short_description' => $product->short_description,
                'description' => $product->description,

                'selling_price' => $product->selling_price,
                'discount_price' => $product->discount_price,
                'cost_price' => $product->cost_price,

                'stock_qty' => $product->stock_qty,
                'min_stock' => $product->min_stock,

                'weight' => $product->weight,
                'gross_weight' => $product->gross_weight,
                'net_weight' => $product->net_weight,

                'gold_weight' => $product->gold_weight,
                'diamond_weight' => $product->diamond_weight,
                'stone_weight' => $product->stone_weight,
                'gold_rate' => $product->gold_rate,

                'purity' => $product->purity,
                'hallmark' => $product->hallmark,

                'making_charge' => $product->making_charge,
                'making_charge_type' => $product->making_charge_type,

                'diamond_clarity' => $product->diamond_clarity,
                'diamond_color' => $product->diamond_color,

                'gst_percent' => $product->gst_percent,

                'is_featured' => (bool) $product->is_featured,
                'is_trending' => (bool) $product->is_trending,

                'payment_mode' => $product->payment_mode,
                'cod_max_amount' => $product->cod_max_amount,
                'cod_note' => $product->cod_note,

                'video_url' => $product->video_url,

                'images' => collect($product->images ?? [])
                    ->map(function ($image) {
                        return url('public/storage/' . $image);
                    })
                    ->values()
                    ->toArray(),

                'status' => $product->status,

                'created_at' => $product->created_at,
                'updated_at' => $product->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Products fetched successfully',
            'data' => $data,
        ]);
    }


    /**
     * Get single product
     */
    public function show($id)
    {
        $product = Product::with('category')
            ->where('status', 1)
            ->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product fetched successfully',
            'data' => [
                'id' => $product->id,

                'name' => $product->name,
                'slug' => $product->slug,

                'category_id' => $product->category_id,

                'category' => $product->category ? [
                    'id' => $product->category->id,
                    'name' => $product->category->name,
                    'slug' => $product->category->slug,
                ] : null,

                'sku' => $product->sku,
                'brand' => $product->brand,

                'short_description' => $product->short_description,
                'description' => $product->description,

                'selling_price' => $product->selling_price,
                'discount_price' => $product->discount_price,

                'stock_qty' => $product->stock_qty,

                'weight' => $product->weight,
                'gross_weight' => $product->gross_weight,
                'net_weight' => $product->net_weight,

                'gold_weight' => $product->gold_weight,
                'diamond_weight' => $product->diamond_weight,
                'stone_weight' => $product->stone_weight,
                'gold_rate' => $product->gold_rate,

                'purity' => $product->purity,
                'hallmark' => $product->hallmark,

                'making_charge' => $product->making_charge,
                'making_charge_type' => $product->making_charge_type,

                'diamond_clarity' => $product->diamond_clarity,
                'diamond_color' => $product->diamond_color,

                'gst_percent' => $product->gst_percent,

                'is_featured' => (bool) $product->is_featured,
                'is_trending' => (bool) $product->is_trending,

                'payment_mode' => $product->payment_mode,
                'cod_max_amount' => $product->cod_max_amount,
                'cod_note' => $product->cod_note,

                'video_url' => $product->video_url,

                'images' => collect($product->images ?? [])
                    ->map(function ($image) {
                        return url('public/storage/' . $image);
                    })
                    ->values()
                    ->toArray(),

                'status' => $product->status,
            ],
        ]);
    }
}