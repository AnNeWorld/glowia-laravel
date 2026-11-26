<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class ReportController extends Controller
{
    /* key => [title, group, icon] */
    const DEFS = [
        'sales_daily'   => ['Daily sales',          'Sales',     'fa-calendar-day'],
        'sales_monthly' => ['Monthly sales',        'Sales',     'fa-calendar-alt'],
        'orders'        => ['Order list',           'Sales',     'fa-shopping-cart'],
        'status'        => ['Orders by status',     'Sales',     'fa-tasks'],
        'cancelled'     => ['Cancelled / failed',   'Sales',     'fa-times-circle'],
        'products'      => ['Product sales',        'Products',  'fa-gem'],
        'categories'    => ['Category sales',       'Products',  'fa-layer-group'],
        'unsold'        => ['Unsold products',      'Products',  'fa-box-open'],
        'low_stock'     => ['Low stock',            'Products',  'fa-exclamation-triangle'],
        'customers'     => ['Top customers',        'Customers', 'fa-users'],
        'repeat'        => ['Repeat customers',     'Customers', 'fa-redo'],
        'new_customers' => ['New registrations',    'Customers', 'fa-user-plus'],
        'payments'      => ['Payment report',       'Finance',   'fa-credit-card'],
        'coupons'       => ['Coupon usage',         'Finance',   'fa-ticket-alt'],
        'tax'           => ['Tax & shipping',       'Finance',   'fa-file-invoice'],
        'location'      => ['Sales by city / state','Operations','fa-map-marker-alt'],
    ];

    private $ocols;

    private function oc(array $c)
    {
        $this->ocols = $this->ocols ?? Schema::getColumnListing('orders');
        foreach ($c as $x) if (in_array($x, $this->ocols)) return $x;
        return null;
    }

    private function range(Request $r): array
    {
        $now = Carbon::now();
        switch ($r->get('range', '30d')) {
            case 'today':      return [$now->copy()->startOfDay(), $now->copy()->endOfDay()];
            case 'yesterday':  return [$now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay()];
            case '7d':         return [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay()];
            case 'this_month': return [$now->copy()->startOfMonth(), $now->copy()->endOfDay()];
            case 'last_month': return [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()];
            case 'this_year':  return [$now->copy()->startOfYear(), $now->copy()->endOfDay()];
            case 'all':        return [Carbon::create(2000, 1, 1), $now->copy()->endOfDay()];
            case 'custom':
                return [$r->filled('from_date') ? Carbon::parse($r->from_date)->startOfDay() : $now->copy()->subDays(29)->startOfDay(),
                        $r->filled('to_date') ? Carbon::parse($r->to_date)->endOfDay() : $now->copy()->endOfDay()];
            default:           return [$now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay()];
        }
    }

    /* Orders in range + filters. $valid = cancelled hata do (jab tak status filter na ho) */
    private function orders(Request $r, $from, $to, $valid = true)
    {
        $q = DB::table('orders')->whereBetween('orders.created_at', [$from, $to]);
        if ($r->filled('status'))         $q->where('orders.order_status', $r->status);
        elseif ($valid)                   $q->whereNotIn('orders.order_status', ['cancelled', 'failed']);
        if ($r->filled('payment_status')) $q->where('orders.payment_status', $r->payment_status);
        if ($m = $this->oc(['payment_method'])) if ($r->filled('payment_method')) $q->where("orders.$m", $r->payment_method);
        return $q;
    }

    private function items(Request $r, $from, $to)
    {
        $cols = Schema::getColumnListing('order_items');
        $pick = fn($c) => collect($c)->first(fn($x) => in_array($x, $cols));
        $qty = $pick(['quantity', 'qty', 'product_qty', 'product_quantity', 'qty_ordered', 'item_qty']);
        $pr  = $pick(['price', 'unit_price', 'product_price', 'selling_price', 'sale_price', 'offer_price']);
        $tot = $pick(['total', 'subtotal', 'sub_total', 'line_total', 'total_price']);

        $qe = $qty ? "oi.$qty" : '1';
        $re = ($pr && $qty) ? "(oi.$qty * oi.$pr)" : ($tot ? "oi.$tot" : ($pr ? "oi.$pr" : '0'));

        $q = DB::table('order_items as oi')->join('orders', 'orders.id', '=', 'oi.order_id')
            ->whereBetween('orders.created_at', [$from, $to]);
        if ($r->filled('status')) $q->where('orders.order_status', $r->status);
        else $q->whereNotIn('orders.order_status', ['cancelled', 'failed']);
        if ($r->filled('payment_status')) $q->where('orders.payment_status', $r->payment_status);
        return [$q, $qe, $re];
    }

    private function name($o) { return trim(($o->first_name ?? '') . ' ' . ($o->last_name ?? '')) ?: 'Guest'; }

    /* ================= REPORTS =================
       cols: t=text n=number(sum) m=money(sum) a=money(no total) p=percent d=date */

    private function r_sales_daily($r, $f, $t)
    {
        $rows = $this->orders($r, $f, $t)->selectRaw('DATE(created_at) d, COUNT(*) c, SUM(total_amount) s')->groupBy('d')->orderBy('d')->get();
        return ['cols' => [['Date', 'd'], ['Orders', 'n'], ['Revenue', 'm'], ['Avg. order value', 'a']],
                'rows' => $rows->map(fn($x) => [$x->d, $x->c, $x->s, $x->c ? $x->s / $x->c : 0])->all()];
    }

    private function r_sales_monthly($r, $f, $t)
    {
        $rows = $this->orders($r, $f, $t)->selectRaw("DATE_FORMAT(created_at,'%b %Y') m, MIN(created_at) k, COUNT(*) c, SUM(total_amount) s")->groupBy('m')->orderBy('k')->get();
        return ['cols' => [['Month', 't'], ['Orders', 'n'], ['Revenue', 'm'], ['Avg. order value', 'a']],
                'rows' => $rows->map(fn($x) => [$x->m, $x->c, $x->s, $x->c ? $x->s / $x->c : 0])->all()];
    }

    private function r_orders($r, $f, $t)
    {
        $rows = $this->orders($r, $f, $t, false)->orderByDesc('created_at')->limit(2000)->get();
        $m = $this->oc(['payment_method']);
        return ['cols' => [['Order', 't'], ['Customer', 't'], ['Email', 't'], ['Phone', 't'], ['Status', 't'], ['Payment', 't'], ['Method', 't'], ['Amount', 'm'], ['Date', 'd']],
                'rows' => $rows->map(fn($o) => [$o->order_id ?? $o->id, $this->name($o), $o->email ?? '', $o->phone ?? '', $o->order_status, $o->payment_status ?? '', $m ? ($o->$m ?? '') : '-', $o->total_amount, $o->created_at])->all(),
                'note' => 'Maximum 2000 rows.'];
    }

    private function r_status($r, $f, $t)
    {
        $rows = DB::table('orders')->whereBetween('created_at', [$f, $t])->selectRaw('order_status s, COUNT(*) c, SUM(total_amount) a')->groupBy('s')->get();
        $all = max(1, $rows->sum('c'));
        return ['cols' => [['Status', 't'], ['Orders', 'n'], ['Amount', 'm'], ['Share', 'p']],
                'rows' => $rows->map(fn($x) => [ucfirst($x->s), $x->c, $x->a, round($x->c / $all * 100, 1)])->all()];
    }

    private function r_cancelled($r, $f, $t)
    {
        $rows = DB::table('orders')->whereBetween('created_at', [$f, $t])->whereIn('order_status', ['cancelled', 'failed'])->orderByDesc('created_at')->limit(2000)->get();
        return ['cols' => [['Order', 't'], ['Customer', 't'], ['Payment', 't'], ['Amount', 'm'], ['Date', 'd']],
                'rows' => $rows->map(fn($o) => [$o->order_id ?? $o->id, $this->name($o), $o->payment_status ?? '', $o->total_amount, $o->created_at])->all()];
    }

    private function r_products($r, $f, $t)
    {
        [$q, $qe, $re] = $this->items($r, $f, $t);
        $rows = $q->join('products as p', 'p.id', '=', 'oi.product_id')
            ->selectRaw("p.name, COUNT(DISTINCT orders.id) o, SUM($qe) q, SUM($re) rev")->groupBy('p.id', 'p.name')->orderByDesc('rev')->get();
        return ['cols' => [['Product', 't'], ['Orders', 'n'], ['Units sold', 'n'], ['Revenue', 'm']],
                'rows' => $rows->map(fn($x) => [$x->name, $x->o, $x->q, $x->rev])->all()];
    }

    private function r_categories($r, $f, $t)
    {
        [$q, $qe, $re] = $this->items($r, $f, $t);
        $rows = $q->join('products as p', 'p.id', '=', 'oi.product_id')->join('categories as c', 'c.id', '=', 'p.category_id')
            ->selectRaw("c.name, SUM($qe) q, SUM($re) rev")->groupBy('c.id', 'c.name')->orderByDesc('rev')->get();
        $all = max(1, $rows->sum('rev'));
        return ['cols' => [['Category', 't'], ['Units sold', 'n'], ['Revenue', 'm'], ['Share', 'p']],
                'rows' => $rows->map(fn($x) => [$x->name, $x->q, $x->rev, round($x->rev / $all * 100, 1)])->all()];
    }

    private function r_unsold($r, $f, $t)
    {
        $sold = DB::table('order_items as oi')->join('orders', 'orders.id', '=', 'oi.order_id')
            ->whereBetween('orders.created_at', [$f, $t])->whereNotIn('orders.order_status', ['cancelled', 'failed'])->select('oi.product_id');
        $rows = DB::table('products')->whereNotIn('id', $sold)->orderBy('name')->get();
        return ['cols' => [['Product', 't'], ['Added on', 'd']],
                'rows' => $rows->map(fn($p) => [$p->name, $p->created_at ?? ''])->all(),
                'note' => 'Selected date range mein ek bhi sale nahi hui.'];
    }

    private function r_low_stock($r, $f, $t)
    {
        $cols = Schema::getColumnListing('products');
        $sc = collect(['stock', 'stock_quantity', 'quantity', 'qty'])->first(fn($x) => in_array($x, $cols));
        if (!$sc) return ['cols' => [['Product', 't']], 'rows' => [], 'note' => "Products table mein stock column nahi mila."];
        $limit = (int) $r->get('threshold', 5);
        $rows = DB::table('products')->where($sc, '<=', $limit)->orderBy($sc)->get();
        return ['cols' => [['Product', 't'], ['Stock left', 'n']],
                'rows' => $rows->map(fn($p) => [$p->name, $p->$sc])->all(),
                'note' => "Stock {$limit} ya usse kam waale products. (?threshold=10 se badal sakte ho)"];
    }

    private function r_customers($r, $f, $t)
    {
        $rows = $this->orders($r, $f, $t)->selectRaw('email, MAX(first_name) fn, MAX(last_name) ln, MAX(phone) ph, COUNT(*) c, SUM(total_amount) s, MAX(created_at) last')
            ->groupBy('email')->orderByDesc('s')->limit(500)->get();
        return ['cols' => [['Customer', 't'], ['Email', 't'], ['Phone', 't'], ['Orders', 'n'], ['Total spent', 'm'], ['Last order', 'd']],
                'rows' => $rows->map(fn($x) => [trim("$x->fn $x->ln") ?: 'Guest', $x->email, $x->ph, $x->c, $x->s, $x->last])->all()];
    }

    private function r_repeat($r, $f, $t)
    {
        $rows = $this->orders($r, $f, $t)->selectRaw('email, MAX(first_name) fn, MAX(last_name) ln, COUNT(*) c, SUM(total_amount) s')
            ->groupBy('email')->having('c', '>', 1)->orderByDesc('c')->limit(500)->get();
        return ['cols' => [['Customer', 't'], ['Email', 't'], ['Orders', 'n'], ['Total spent', 'm']],
                'rows' => $rows->map(fn($x) => [trim("$x->fn $x->ln") ?: 'Guest', $x->email, $x->c, $x->s])->all()];
    }

    private function r_new_customers($r, $f, $t)
    {
        $rows = DB::table('users')->whereBetween('created_at', [$f, $t])->orderByDesc('created_at')->limit(2000)->get();
        return ['cols' => [['Name', 't'], ['Email', 't'], ['Joined', 'd']],
                'rows' => $rows->map(fn($u) => [$u->name ?? '', $u->email ?? '', $u->created_at])->all()];
    }

    private function r_payments($r, $f, $t)
    {
        $m = $this->oc(['payment_method']);
        $sel = ($m ? "orders.$m" : "'-'") . ' method, orders.payment_status ps, COUNT(*) c, SUM(total_amount) s';
        $rows = $this->orders($r, $f, $t, false)->selectRaw($sel)->groupBy('method', 'ps')->orderByDesc('s')->get();
        return ['cols' => [['Method', 't'], ['Payment status', 't'], ['Orders', 'n'], ['Amount', 'm']],
                'rows' => $rows->map(fn($x) => [strtoupper($x->method ?? '-'), ucfirst($x->ps ?? ''), $x->c, $x->s])->all()];
    }

    private function r_coupons($r, $f, $t)
    {
        $cc = $this->oc(['coupon_code', 'coupon', 'promo_code']);
        $dc = $this->oc(['discount_amount', 'discount', 'coupon_discount']);
        if (!$cc) return ['cols' => [['Coupon', 't']], 'rows' => [], 'note' => 'Orders table mein coupon column nahi mila.'];
        $rows = $this->orders($r, $f, $t)->whereNotNull("orders.$cc")->where("orders.$cc", '!=', '')
            ->selectRaw("orders.$cc code, COUNT(*) c, SUM(total_amount) s" . ($dc ? ", SUM(orders.$dc) d" : ', 0 d'))->groupBy('code')->orderByDesc('c')->get();
        return ['cols' => [['Coupon', 't'], ['Times used', 'n'], ['Discount given', 'm'], ['Order value', 'm']],
                'rows' => $rows->map(fn($x) => [$x->code, $x->c, $x->d, $x->s])->all()];
    }

    private function r_tax($r, $f, $t)
    {
        $tx = $this->oc(['tax', 'tax_amount', 'gst', 'gst_amount']);
        $sh = $this->oc(['shipping_charge', 'shipping_charges', 'shipping', 'shipping_amount', 'delivery_charge']);
        if (!$tx && !$sh) return ['cols' => [['Date', 'd']], 'rows' => [], 'note' => 'Orders table mein tax / shipping column nahi mila.'];
        $rows = $this->orders($r, $f, $t)->selectRaw('DATE(created_at) d, COUNT(*) c, SUM(total_amount) s, ' . ($tx ? "SUM($tx)" : '0') . ' tx, ' . ($sh ? "SUM($sh)" : '0') . ' sh')
            ->groupBy('d')->orderBy('d')->get();
        return ['cols' => [['Date', 'd'], ['Orders', 'n'], ['Order value', 'm'], ['Tax', 'm'], ['Shipping', 'm']],
                'rows' => $rows->map(fn($x) => [$x->d, $x->c, $x->s, $x->tx, $x->sh])->all()];
    }

    private function r_location($r, $f, $t)
    {
        $st = $this->oc(['state', 'shipping_state', 'billing_state']);
        $ct = $this->oc(['city', 'shipping_city', 'billing_city']);
        if (!$st && !$ct) return ['cols' => [['City', 't']], 'rows' => [], 'note' => 'Orders table mein city / state column nahi mila.'];
        $sel = ($st ? "orders.$st" : "'-'") . ' st, ' . ($ct ? "orders.$ct" : "'-'") . ' ct, COUNT(*) c, SUM(total_amount) s';
        $rows = $this->orders($r, $f, $t)->selectRaw($sel)->groupBy('st', 'ct')->orderByDesc('s')->get();
        return ['cols' => [['State', 't'], ['City', 't'], ['Orders', 'n'], ['Revenue', 'm']],
                'rows' => $rows->map(fn($x) => [$x->st, $x->ct, $x->c, $x->s])->all()];
    }

    public function index(Request $request, $type = 'sales_daily')
    {
        abort_unless(isset(self::DEFS[$type]), 404);
        [$from, $to] = $this->range($request);
        $data = $this->{'r_' . $type}($request, $from, $to);
        $data += ['note' => null];

        if ($request->get('export') === 'csv') {
            return response()->streamDownload(function () use ($data) {
                $o = fopen('php://output', 'w');
                fwrite($o, "\xEF\xBB\xBF");
                fputcsv($o, array_map(fn($c) => $c[0], $data['cols']));
                foreach ($data['rows'] as $row) fputcsv($o, $row);
                fclose($o);
            }, $type . '-report-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
        }

        return view('admin.reports.index', [
            'defs' => self::DEFS, 'type' => $type, 'data' => $data, 'from' => $from, 'to' => $to,
            'preset' => $request->get('range', '30d'),
        ]);
    }
}