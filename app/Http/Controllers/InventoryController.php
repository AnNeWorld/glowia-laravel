<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Agar product me min_stock set nahi hai (ya 0 hai) to itne piece
     * ya isse kam bachne par "Low Stock" maana jayega.
     */
    public const DEFAULT_LOW = 5;

    private function qty(): string
    {
        return 'COALESCE(stock_qty, 0)';
    }

    private function lowThreshold(): string
    {
        return 'COALESCE(NULLIF(min_stock, 0), ' . self::DEFAULT_LOW . ')';
    }

    private function outSql(): string
    {
        return $this->qty() . ' <= 0';
    }

    private function lowSql(): string
    {
        return $this->qty() . ' > 0 AND ' . $this->qty() . ' <= ' . $this->lowThreshold();
    }

    public function index(Request $request)
    {
        $qty = $this->qty();
        $low = $this->lowSql();
        $out = $this->outSql();

        /* ---------- Product list (filters) ---------- */
        $q = Product::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $q->where(function ($w) use ($s) {
                $w->where('name', 'like', "%{$s}%")
                  ->orWhere('sku', 'like', "%{$s}%")
                  ->orWhere('barcode', 'like', "%{$s}%");
            });
        }

        if ($request->filled('category_id')) {
            $q->where('category_id', $request->category_id);
        }

        if ($request->stock === 'out') {
            $q->whereRaw($out);
        } elseif ($request->stock === 'low') {
            $q->whereRaw($low);
        } elseif ($request->stock === 'in') {
            $q->whereRaw("$qty > 0");
        }

        // Pehle khatam, phir kam stock wale
        $products = $q->with('category')
            ->orderByRaw("$qty ASC")
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        /* ---------- Overall stats ---------- */
        $stats = Product::selectRaw("
                COUNT(*)                                        AS total,
                COALESCE(SUM($qty), 0)                          AS units,
                COALESCE(SUM(CASE WHEN $qty > 0 THEN 1 ELSE 0 END), 0)   AS in_stock,
                COALESCE(SUM(CASE WHEN $out THEN 1 ELSE 0 END), 0)       AS out_count,
                COALESCE(SUM(CASE WHEN $low THEN 1 ELSE 0 END), 0)       AS low_count,
                COALESCE(SUM($qty * COALESCE(cost_price, 0)), 0)         AS cost_value,
                COALESCE(SUM($qty * COALESCE(selling_price, 0)), 0)      AS sell_value
            ")->first();

        /* ---------- Category-wise summary ---------- */
        $categoryNames = Category::pluck('name', 'id');

        $categorySummary = Product::selectRaw("
                category_id,
                COUNT(*)                                              AS products,
                COALESCE(SUM($qty), 0)                                AS units,
                COALESCE(SUM(CASE WHEN $out THEN 1 ELSE 0 END), 0)    AS out_count,
                COALESCE(SUM(CASE WHEN $low THEN 1 ELSE 0 END), 0)    AS low_count
            ")
            ->groupBy('category_id')
            ->get()
            ->map(function ($row) use ($categoryNames) {
                $row->name = $row->category_id
                    ? ($categoryNames[$row->category_id] ?? 'Category #' . $row->category_id)
                    : 'Uncategorised';
                return $row;
            })
            // Jis category me sabse zyada problem hai wo upar
            ->sortByDesc(fn ($r) => ($r->out_count * 1000) + $r->low_count)
            ->values();

        /* ---------- Alert lists ---------- */
        $outList = Product::with('category')->whereRaw($out)->orderBy('name')->limit(10)->get();
        $lowList = Product::with('category')->whereRaw($low)->orderByRaw("$qty ASC")->limit(10)->get();

        $categories    = Category::orderBy('name')->get();
        $defaultLow    = self::DEFAULT_LOW;

        return view('inventory.index', compact(
            'products', 'stats', 'categorySummary', 'outList', 'lowList', 'categories', 'defaultLow'
        ));
    }
}