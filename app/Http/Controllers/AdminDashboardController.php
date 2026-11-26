<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    const LOW_STOCK_THRESHOLD = 15;

    // In statuses wale orders revenue me count nahi hote
    private array $cancelledStatuses = ['cancelled', 'canceled', 'failed', 'returned', 'refunded', 'rejected'];
    private array $pendingStatuses   = ['pending', 'placed', 'new', 'unpaid'];

    private ?string $statusCol = null;

    public function index(Request $request)
    {
        $now   = Carbon::now();
        $range = $request->get('range', 'month');

        [$from, $to, $rangeLabel] = $this->resolveRange($range, $now);

        // Previous period (same length, just before $from) — growth % ke liye
        $length   = max($from->diffInSeconds($to), 1);
        $prevTo   = $from->copy()->subSecond();
        $prevFrom = $prevTo->copy()->subSeconds($length);

        // Order status column auto-detect (tumhare app me: order_status)
        $this->statusCol = Schema::hasColumn('orders', 'order_status')
            ? 'order_status'
            : (Schema::hasColumn('orders', 'status') ? 'status' : null);

        $hasAmount = Schema::hasColumn('orders', 'total_amount');

        // ==========================
        // ORDERS + REVENUE
        // ==========================
        $revenue     = $hasAmount ? (float) $this->validOrders()->whereBetween('created_at', [$from, $to])->sum('total_amount') : 0;
        $prevRevenue = $hasAmount ? (float) $this->validOrders()->whereBetween('created_at', [$prevFrom, $prevTo])->sum('total_amount') : 0;

        $orders      = Order::whereBetween('created_at', [$from, $to])->count();
        $prevOrders  = Order::whereBetween('created_at', [$prevFrom, $prevTo])->count();

        $validOrdersCount = $this->validOrders()->whereBetween('created_at', [$from, $to])->count();
        $aov     = $validOrdersCount > 0 ? $revenue / $validOrdersCount : 0;
        $prevValid = $this->validOrders()->whereBetween('created_at', [$prevFrom, $prevTo])->count();
        $prevAov = $prevValid > 0 ? $prevRevenue / $prevValid : 0;

        $todayRevenue = $hasAmount ? (float) $this->validOrders()->whereDate('created_at', today())->sum('total_amount') : 0;
        $todayOrders  = Order::whereDate('created_at', today())->count();

        $allTimeRevenue = $hasAmount ? (float) $this->validOrders()->sum('total_amount') : 0;
        $allTimeOrders  = Order::count();

        $pendingOrders   = $this->countByStatuses($this->pendingStatuses);
        $cancelledOrders = $this->countByStatuses($this->cancelledStatuses, $from, $to);

        // ==========================
        // CUSTOMERS
        // ==========================
        $customerModel = class_exists(\App\Models\CustomerAccount::class) && Schema::hasTable('customer_accounts')
            ? \App\Models\CustomerAccount::class
            : User::class;

        $totalCustomers = $customerModel::count();
        $newCustomers   = $customerModel::whereBetween('created_at', [$from, $to])->count();
        $prevCustomers  = $customerModel::whereBetween('created_at', [$prevFrom, $prevTo])->count();

        // ==========================
        // ENQUIRIES
        // ==========================
        $totalEnquiries = 0; $newEnquiries = 0; $prevEnquiries = 0; $recentEnquiries = collect();
        if (class_exists(\App\Models\Contact::class) && Schema::hasTable('contacts')) {
            $totalEnquiries  = \App\Models\Contact::count();
            $newEnquiries    = \App\Models\Contact::whereBetween('created_at', [$from, $to])->count();
            $prevEnquiries   = \App\Models\Contact::whereBetween('created_at', [$prevFrom, $prevTo])->count();
            $recentEnquiries = \App\Models\Contact::latest()->take(5)->get();
        }

        // ==========================
        // INVENTORY SNAPSHOT
        // ==========================
        $totalProducts    = Product::count();
        $activeProducts   = Schema::hasColumn('products', 'status') ? Product::where('status', 1)->count() : $totalProducts;
        $inactiveProducts = $totalProducts - $activeProducts;
        $totalCategories  = Category::count();

        $lowStockItems = 0; $outOfStock = 0; $inventoryValue = 0; $lowStockList = collect();
        if (Schema::hasColumn('products', 'stock_qty')) {
            $lowStockItems = Product::where('stock_qty', '>', 0)->where('stock_qty', '<=', self::LOW_STOCK_THRESHOLD)->count();
            $outOfStock    = Product::where('stock_qty', '<=', 0)->count();
            $priceCol      = Schema::hasColumn('products', 'cost_price') ? 'cost_price' : 'selling_price';
            $inventoryValue = (float) Product::sum(DB::raw("COALESCE(stock_qty,0) * COALESCE($priceCol,0)"));
            $lowStockList  = Product::where('stock_qty', '<=', self::LOW_STOCK_THRESHOLD)
                                ->orderBy('stock_qty')->take(6)->get();
        }

        // ==========================
        // REVIEWS + CARTS
        // ==========================
        $totalReviews = 0; $avgRating = 0; $recentReviews = collect();
        if (class_exists(\App\Models\Review::class) && Schema::hasTable('reviews')) {
            $totalReviews = \App\Models\Review::count();
            $avgRating    = round((float) \App\Models\Review::avg('rating'), 1);
            $recentReviews = \App\Models\Review::latest()->take(5)->get();
            $rp = Product::whereIn('id', $recentReviews->pluck('product_id')->unique())->get()->keyBy('id');
            foreach ($recentReviews as $r) {
                $r->setRelation('product', $rp->get($r->product_id));
            }
        }

        $openCarts = 0;
        if (Schema::hasTable('carts') && Schema::hasTable('cart_items')) {
            $openCarts = DB::table('carts')
                ->whereExists(function ($q) {
                    $q->select(DB::raw(1))->from('cart_items')->whereColumn('cart_items.cart_id', 'carts.id');
                })->count();
        }

        // ==========================
        // ORDER STATUS BREAKDOWN (real statuses)
        // ==========================
        $statusBreakdown = collect();
        if ($this->statusCol) {
            $statusBreakdown = Order::selectRaw('LOWER(' . $this->statusCol . ') as st, COUNT(*) as total')
                ->groupBy(DB::raw('LOWER(' . $this->statusCol . ')'))
                ->pluck('total', 'st');
        }

        // ==========================
        // PAYMENT METHOD BREAKDOWN (agar column ho)
        // ==========================
        $paymentBreakdown = collect();
        foreach (['payment_method', 'payment_mode'] as $col) {
            if (Schema::hasColumn('orders', $col)) {
                $paymentBreakdown = Order::selectRaw("LOWER(COALESCE($col,'n/a')) as pm, COUNT(*) as total")
                    ->groupBy(DB::raw("LOWER(COALESCE($col,'n/a'))"))->pluck('total', 'pm');
                break;
            }
        }

        // ==========================
        // SALES CHART
        // ==========================
        [$chartLabels, $chartRevenue, $chartOrders] = $this->buildChart($range, $from, $to, $now);

        // ==========================
        // TOP PRODUCTS + CATEGORY SALES
        // ==========================
        $topProducts   = collect();
        $categorySales = collect();

        if (Schema::hasTable('order_items') && Schema::hasColumn('order_items', 'qty')) {
            $hasPrice = Schema::hasColumn('order_items', 'price');
            $amountSql = $hasPrice ? 'SUM(oi.qty * oi.price)' : '0';

            $base = DB::table('order_items as oi')
                ->join('orders as o', 'o.id', '=', 'oi.order_id')
                ->whereBetween('o.created_at', [$from, $to]);

            if ($this->statusCol) {
                $base->whereRaw('COALESCE(LOWER(o.' . $this->statusCol . "),'') NOT IN (" . $this->placeholders() . ')', $this->cancelledStatuses);
            }

            $rows = (clone $base)
                ->selectRaw("oi.product_id, SUM(oi.qty) as sold_qty, $amountSql as sold_amount")
                ->groupBy('oi.product_id')->orderByDesc('sold_qty')->take(5)->get();

            $prods = Product::whereIn('id', $rows->pluck('product_id'))->get()->keyBy('id');
            $topProducts = $rows->map(function ($r) use ($prods) {
                $p = $prods->get($r->product_id);
                return (object) [
                    'name'   => $p->name ?? ('Product #' . $r->product_id),
                    'image'  => (!empty($p->images) && is_array($p->images)) ? $p->images[0] : null,
                    'qty'    => (int) $r->sold_qty,
                    'amount' => (float) $r->sold_amount,
                    'id'     => $r->product_id,
                ];
            });

            if (Schema::hasColumn('products', 'category_id')) {
                $categorySales = (clone $base)
                    ->join('products as p', 'p.id', '=', 'oi.product_id')
                    ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
                    ->selectRaw("COALESCE(c.name,'Uncategorised') as cname, SUM(oi.qty) as qty")
                    ->groupBy('cname')->orderByDesc('qty')->take(6)->get();
            }
        }

        // ==========================
        // TOP CUSTOMERS (by spend)
        // ==========================
        $topCustomers = collect();
        if ($hasAmount && Schema::hasColumn('orders', 'email')) {
            $topCustomers = $this->validOrders()
                ->whereNotNull('email')
                ->selectRaw('email, MAX(first_name) as cname, COUNT(*) as orders_count, SUM(total_amount) as spent')
                ->groupBy('email')->orderByDesc('spent')->take(5)->get();
        }

        // ==========================
        // RECENT ORDERS
        // ==========================
        $recentOrders = Order::latest()->take(8)->get();

        // ==========================
        // KPI CARDS
        // ==========================
        $kpis = [
            ['label' => 'Revenue',          'value' => '₹' . number_format($revenue, 2),         'growth' => $this->percentChange($prevRevenue, $revenue),     'sub' => $rangeLabel, 'icon' => 'ti-currency-rupee', 'color' => 'primary'],
            ['label' => 'Orders',           'value' => number_format($orders),                   'growth' => $this->percentChange($prevOrders, $orders),       'sub' => $rangeLabel, 'icon' => 'ti-shopping-cart',  'color' => 'info'],
            ['label' => 'Avg. Order Value', 'value' => '₹' . number_format($aov, 2),             'growth' => $this->percentChange($prevAov, $aov),             'sub' => $rangeLabel, 'icon' => 'ti-receipt-rupee',  'color' => 'purple'],
            ['label' => 'Pending Orders',   'value' => number_format($pendingOrders),            'growth' => null,                                             'sub' => 'Needs processing', 'icon' => 'ti-clock-hour-4', 'color' => 'pink'],
            ['label' => "Today's Sales",    'value' => '₹' . number_format($todayRevenue, 2),    'growth' => null,                                             'sub' => $todayOrders . ' order(s) today', 'icon' => 'ti-calendar-dollar', 'color' => 'primary'],
            ['label' => 'Customers',        'value' => number_format($totalCustomers),           'growth' => $this->percentChange($prevCustomers, $newCustomers), 'sub' => '+' . $newCustomers . ' new', 'icon' => 'ti-users', 'color' => 'info'],
            ['label' => 'Enquiries',        'value' => number_format($totalEnquiries),           'growth' => $this->percentChange($prevEnquiries, $newEnquiries), 'sub' => '+' . $newEnquiries . ' new', 'icon' => 'ti-message-circle', 'color' => 'purple'],
            ['label' => 'Cancelled / Failed','value' => number_format($cancelledOrders),         'growth' => null,                                             'sub' => $rangeLabel, 'icon' => 'ti-circle-x', 'color' => 'pink'],
        ];

        $snapshot = [
            ['label' => 'Total Products',  'value' => number_format($totalProducts),   'icon' => 'ti-gem',            'link' => 'products.index', 'badge' => null],
            ['label' => 'Active',          'value' => number_format($activeProducts),  'icon' => 'ti-circle-check',   'link' => null, 'badge' => null],
            ['label' => 'Inactive',        'value' => number_format($inactiveProducts),'icon' => 'ti-eye-off',        'link' => null, 'badge' => null],
            ['label' => 'Low Stock',       'value' => number_format($lowStockItems),   'icon' => 'ti-alert-triangle', 'link' => 'products.index', 'badge' => $lowStockItems > 0 ? 'Alert' : null],
            ['label' => 'Out of Stock',    'value' => number_format($outOfStock),      'icon' => 'ti-package-off',    'link' => 'products.index', 'badge' => $outOfStock > 0 ? 'Alert' : null],
            ['label' => 'Inventory Value', 'value' => '₹' . number_format($inventoryValue), 'icon' => 'ti-building-warehouse', 'link' => null, 'badge' => null],
            ['label' => 'Categories',      'value' => number_format($totalCategories), 'icon' => 'ti-category',       'link' => null, 'badge' => null],
            ['label' => 'Avg. Rating',     'value' => $avgRating . ' ★ (' . $totalReviews . ')', 'icon' => 'ti-star', 'link' => null, 'badge' => null],
            ['label' => 'Open Carts',      'value' => number_format($openCarts),       'icon' => 'ti-shopping-cart-off', 'link' => null, 'badge' => null],
            ['label' => 'All-time Revenue','value' => '₹' . number_format($allTimeRevenue), 'icon' => 'ti-chart-line', 'link' => null, 'badge' => null],
            ['label' => 'All-time Orders', 'value' => number_format($allTimeOrders),   'icon' => 'ti-packages',       'link' => null, 'badge' => null],
        ];

        // ==========================
        // SALES SUMMARY (Today / Yesterday / 7 days / Month / Year)
        // ==========================
        $sumFor = function (Carbon $a, Carbon $b) use ($hasAmount) {
            $q = $this->validOrders()->whereBetween('created_at', [$a, $b]);
            return [
                'amount' => $hasAmount ? (float) (clone $q)->sum('total_amount') : 0,
                'orders' => (clone $q)->count(),
            ];
        };

        $salesSummary = [
            ['label' => 'Today',        'icon' => 'ti-sun',            'color' => '#00b894', 'data' => $sumFor($now->copy()->startOfDay(), $now->copy()->endOfDay())],
            ['label' => 'Yesterday',    'icon' => 'ti-moon',           'color' => '#0984e3', 'data' => $sumFor($now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay())],
            ['label' => 'Last 7 Days',  'icon' => 'ti-calendar-week',  'color' => '#6c5ce7', 'data' => $sumFor($now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay())],
            ['label' => 'This Month',   'icon' => 'ti-calendar-month', 'color' => '#e17055', 'data' => $sumFor($now->copy()->startOfMonth(), $now->copy()->endOfDay())],
            ['label' => 'This Year',    'icon' => 'ti-calendar-stats', 'color' => '#e84393', 'data' => $sumFor($now->copy()->startOfYear(), $now->copy()->endOfDay())],
        ];

        return view('admin.dashboard', [
            'salesSummary'     => $salesSummary,
            'range'            => $range,
            'rangeLabel'       => $rangeLabel,
            'kpis'             => $kpis,
            'snapshot'         => $snapshot,
            'chartLabels'      => $chartLabels,
            'chartRevenue'     => $chartRevenue,
            'chartOrders'      => $chartOrders,
            'statusBreakdown'  => $statusBreakdown,
            'paymentBreakdown' => $paymentBreakdown,
            'topProducts'      => $topProducts,
            'categorySales'    => $categorySales,
            'topCustomers'     => $topCustomers,
            'lowStockList'     => $lowStockList,
            'recentEnquiries'  => $recentEnquiries,
            'recentReviews'    => $recentReviews,
            'recentOrders'     => $recentOrders,
            'statusCol'        => $this->statusCol,
            'lowStockLimit'    => self::LOW_STOCK_THRESHOLD,
        ]);
    }

    /* ───────────── helpers ───────────── */

    private function resolveRange(string $range, Carbon $now): array
    {
        switch ($range) {
            case 'today':
                return [$now->copy()->startOfDay(), $now->copy()->endOfDay(), 'Today'];
            case '7days':
                return [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay(), 'Last 7 Days'];
            case '30days':
                return [$now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay(), 'Last 30 Days'];
            case 'lastmonth':
                return [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth(), 'Last Month'];
            case 'year':
                return [$now->copy()->startOfYear(), $now->copy()->endOfDay(), 'This Year'];
            default:
                return [$now->copy()->startOfMonth(), $now->copy()->endOfDay(), 'This Month'];
        }
    }

    private function placeholders(): string
    {
        return implode(',', array_fill(0, count($this->cancelledStatuses), '?'));
    }

    /** Orders jo cancelled/failed nahi hain (revenue ke liye) */
    private function validOrders()
    {
        $q = Order::query();
        if ($this->statusCol) {
            $q->whereRaw('COALESCE(LOWER(' . $this->statusCol . "),'') NOT IN (" . $this->placeholders() . ')', $this->cancelledStatuses);
        }
        return $q;
    }

    private function countByStatuses(array $statuses, $from = null, $to = null): int
    {
        if (!$this->statusCol) {
            return 0;
        }
        $q = Order::whereRaw('LOWER(' . $this->statusCol . ') IN (' . implode(',', array_fill(0, count($statuses), '?')) . ')', $statuses);
        if ($from && $to) {
            $q->whereBetween('created_at', [$from, $to]);
        }
        return $q->count();
    }

    private function buildChart(string $range, Carbon $from, Carbon $to, Carbon $now): array
    {
        // today / 7days => last 7 days daily; year => monthly; baaki => daily in range
        if (in_array($range, ['today', '7days'])) {
            $from = $now->copy()->subDays(6)->startOfDay();
            $to   = $now->copy()->endOfDay();
        }

        $monthly = ($range === 'year');
        $rows = $this->validOrders()->whereBetween('created_at', [$from, $to])->get(['created_at', 'total_amount']);

        $labels = []; $rev = []; $cnt = [];

        if ($monthly) {
            for ($m = $from->copy()->startOfMonth(); $m->lte($to); $m->addMonth()) {
                $key = $m->format('Y-m');
                $labels[] = $m->format('M');
                $set = $rows->filter(fn ($o) => $o->created_at->format('Y-m') === $key);
                $rev[] = round((float) $set->sum('total_amount'), 2);
                $cnt[] = $set->count();
            }
        } else {
            for ($d = $from->copy()->startOfDay(); $d->lte($to); $d->addDay()) {
                $key = $d->format('Y-m-d');
                $labels[] = $d->format('d M');
                $set = $rows->filter(fn ($o) => $o->created_at->format('Y-m-d') === $key);
                $rev[] = round((float) $set->sum('total_amount'), 2);
                $cnt[] = $set->count();
            }
        }

        return [$labels, $rev, $cnt];
    }

    private function percentChange($previous, $current)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : null;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }
}