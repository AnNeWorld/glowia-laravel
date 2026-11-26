<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;

class AdminAnalyticsController extends Controller
{
    /* Date range resolve (preset ya custom) */
    private function range(Request $r): array
    {
        $p = $r->get('range', '30d');
        $now = Carbon::now();

        switch ($p) {
            case 'today':      return [$now->copy()->startOfDay(), $now->copy()->endOfDay(), $p];
            case 'yesterday':  return [$now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay(), $p];
            case '7d':         return [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay(), $p];
            case 'this_month': return [$now->copy()->startOfMonth(), $now->copy()->endOfDay(), $p];
            case 'last_month': return [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth(), $p];
            case 'this_year':  return [$now->copy()->startOfYear(), $now->copy()->endOfDay(), $p];
            case 'custom':
                $f = $r->filled('from_date') ? Carbon::parse($r->from_date)->startOfDay() : $now->copy()->subDays(29)->startOfDay();
                $t = $r->filled('to_date') ? Carbon::parse($r->to_date)->endOfDay() : $now->copy()->endOfDay();
                return [$f, $t, $p];
            default:           return [$now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay(), '30d'];
        }
    }

    /* Filtered orders query */
    private function base(Request $r, Carbon $from, Carbon $to)
    {
        $q = Order::query()->whereBetween('orders.created_at', [$from, $to]);

        if ($r->filled('status'))         $q->where('orders.order_status', $r->status);
        if ($r->filled('payment_status')) $q->where('orders.payment_status', $r->payment_status);
        if ($r->filled('payment_method') && Schema::hasColumn('orders', 'payment_method')) {
            $q->where('orders.payment_method', $r->payment_method);
        }
        if ($r->filled('min_amount')) $q->where('orders.total_amount', '>=', $r->min_amount);
        if ($r->filled('max_amount')) $q->where('orders.total_amount', '<=', $r->max_amount);

        if ($r->filled('category_id')) {
            $cat = $r->category_id;
            $q->whereIn('orders.id', function ($s) use ($cat) {
                $s->select('oi.order_id')->from('order_items as oi')
                  ->join('products as p', 'p.id', '=', 'oi.product_id')
                  ->where('p.category_id', $cat);
            });
        }
        return $q;
    }

    /* order_items ke column names auto-detect (quantity / price alag naam se ho sakte hain) */
    private function itemCols(): array
    {
        $cols = Schema::getColumnListing('order_items');
        $pick = function (array $cands) use ($cols) {
            foreach ($cands as $c) if (in_array($c, $cols)) return $c;
            return null;
        };
        $qty   = $pick(['quantity', 'qty', 'product_qty', 'product_quantity', 'qty_ordered', 'item_qty', 'count']);
        $price = $pick(['price', 'unit_price', 'product_price', 'selling_price', 'sale_price', 'offer_price', 'amount']);
        $total = $pick(['total', 'subtotal', 'sub_total', 'line_total', 'total_price', 'total_amount']);

        $qtyExpr = $qty ? "oi.$qty" : '1';
        if ($total && !$price)      $revExpr = "oi.$total";
        elseif ($price && $qty)     $revExpr = "(oi.$qty * oi.$price)";
        elseif ($price)             $revExpr = "oi.$price";
        else                        $revExpr = '0';

        return [$qtyExpr, $revExpr];
    }

    private function summary($q): array
    {
        $orders    = (clone $q)->count();
        $revenue   = (clone $q)->where('orders.order_status', '!=', 'cancelled')->sum('orders.total_amount');
        $valid     = (clone $q)->where('orders.order_status', '!=', 'cancelled')->count();
        $cancelled = (clone $q)->whereIn('orders.order_status', ['cancelled', 'failed'])->count();
        $delivered = (clone $q)->where('orders.order_status', 'delivered')->count();
        $pending   = (clone $q)->where('orders.order_status', 'pending')->count();

        return [
            'orders'    => $orders,
            'revenue'   => (float) $revenue,
            'aov'       => $valid ? round($revenue / $valid, 2) : 0,
            'cancelled' => $cancelled,
            'delivered' => $delivered,
            'pending'   => $pending,
            'cancel_rate' => $orders ? round($cancelled / $orders * 100, 1) : 0,
        ];
    }

    private function growth($cur, $prev)
    {
        if ($prev == 0) return $cur > 0 ? 100 : 0;
        return round((($cur - $prev) / $prev) * 100, 1);
    }

    public function index(Request $request)
    {
        [$from, $to, $preset] = $this->range($request);

        $days = max(1, $from->diffInDays($to) + 1);
        $prevTo   = $from->copy()->subSecond();
        $prevFrom = $from->copy()->subDays($days)->startOfDay();

        $base = $this->base($request, $from, $to);
        $cur  = $this->summary($base);
        $prev = $this->summary($this->base($request, $prevFrom, $prevTo));

        $kpi = $cur + [
            'revenue_growth' => $this->growth($cur['revenue'], $prev['revenue']),
            'orders_growth'  => $this->growth($cur['orders'], $prev['orders']),
            'aov_growth'     => $this->growth($cur['aov'], $prev['aov']),
        ];

        // Store-wide (filter se independent)
        $totals = [
            'users'      => User::count(),
            'products'   => Product::count(),
            'categories' => Category::count(),
            'new_users'  => User::whereBetween('created_at', [$from, $to])->count(),
            'lifetime'   => (float) Order::where('order_status', '!=', 'cancelled')->sum('total_amount'),
        ];

        // Trend (day-wise, missing days = 0)
        $rows = (clone $base)->where('orders.order_status', '!=', 'cancelled')
            ->selectRaw('DATE(orders.created_at) d, COUNT(*) c, SUM(orders.total_amount) s')
            ->groupBy('d')->get()->keyBy('d');

        $labels = $revSeries = $ordSeries = [];
        for ($d = $from->copy(); $d <= $to; $d->addDay()) {
            $k = $d->toDateString();
            $labels[]    = $d->format('d M');
            $revSeries[] = (float) ($rows[$k]->s ?? 0);
            $ordSeries[] = (int) ($rows[$k]->c ?? 0);
        }

        // Status & payment split
        $statusSplit = (clone $base)->selectRaw('orders.order_status k, COUNT(*) c')->groupBy('k')->pluck('c', 'k');
        $paySplit    = (clone $base)->selectRaw('orders.payment_status k, COUNT(*) c')->groupBy('k')->pluck('c', 'k');

        $methodSplit = collect();
        if (Schema::hasColumn('orders', 'payment_method')) {
            $methodSplit = (clone $base)->selectRaw('orders.payment_method k, COUNT(*) c')->groupBy('k')->pluck('c', 'k');
        }

        // Weekday + hour pattern
        $weekday = (clone $base)->selectRaw('DAYOFWEEK(orders.created_at) k, COUNT(*) c')->groupBy('k')->pluck('c', 'k');
        $weekdayData = [];
        foreach ([2, 3, 4, 5, 6, 7, 1] as $d) $weekdayData[] = (int) ($weekday[$d] ?? 0);

        $hour = (clone $base)->selectRaw('HOUR(orders.created_at) k, COUNT(*) c')->groupBy('k')->pluck('c', 'k');
        $hourData = [];
        for ($h = 0; $h < 24; $h++) $hourData[] = (int) ($hour[$h] ?? 0);

        // Product-level (order_items)
        $itemBase = DB::table('order_items as oi')
            ->join('orders', 'orders.id', '=', 'oi.order_id')
            ->whereBetween('orders.created_at', [$from, $to])
            ->where('orders.order_status', '!=', 'cancelled');
        if ($request->filled('status'))         $itemBase->where('orders.order_status', $request->status);
        if ($request->filled('payment_status')) $itemBase->where('orders.payment_status', $request->payment_status);

        [$qtyExpr, $revExpr] = $this->itemCols();

        $topProducts = (clone $itemBase)
            ->join('products as p', 'p.id', '=', 'oi.product_id')
            ->when($request->filled('category_id'), fn($q) => $q->where('p.category_id', $request->category_id))
            ->selectRaw("p.id, p.name, SUM($qtyExpr) qty, SUM($revExpr) revenue")
            ->groupBy('p.id', 'p.name')->orderByDesc('revenue')->limit(8)->get();

        $categorySales = (clone $itemBase)
            ->join('products as p', 'p.id', '=', 'oi.product_id')
            ->join('categories as c', 'c.id', '=', 'p.category_id')
            ->selectRaw("c.name, SUM($revExpr) revenue")
            ->groupBy('c.name')->orderByDesc('revenue')->limit(8)->get();

        $itemsSold = (int) (clone $itemBase)->sum(DB::raw($qtyExpr));

        // Top customers
        $topCustomers = (clone $base)->where('orders.order_status', '!=', 'cancelled')
            ->selectRaw('orders.email, MAX(orders.first_name) first_name, MAX(orders.last_name) last_name, COUNT(*) orders_count, SUM(orders.total_amount) spent')
            ->groupBy('orders.email')->orderByDesc('spent')->limit(6)->get();

        // New vs returning (by email)
        $emails = (clone $base)->pluck('orders.email')->unique()->filter();
        $returning = $emails->isEmpty() ? 0 : Order::whereIn('email', $emails)->where('created_at', '<', $from)->distinct()->count('email');
        $customerMix = ['new' => max(0, $emails->count() - $returning), 'returning' => $returning];

        $recent = (clone $base)->latest('orders.created_at')->limit(8)->get();

        $categories = Category::orderBy('name')->get(['id', 'name']);

        $charts = compact(
            'labels', 'revSeries', 'ordSeries', 'statusSplit', 'paySplit', 'methodSplit',
            'weekdayData', 'hourData', 'customerMix'
        );
        $charts['catLabels']  = $categorySales->pluck('name');
        $charts['catRevenue'] = $categorySales->pluck('revenue')->map(fn($v) => (float) $v);

        return view('admin.analytics.index', compact(
            'kpi', 'totals', 'topProducts', 'topCustomers', 'recent', 'categories',
            'charts', 'itemsSold', 'preset', 'from', 'to'
        ));
    }
}