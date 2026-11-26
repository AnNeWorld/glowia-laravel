<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\CustomerAccount;
use App\Models\OrderReturn;
use App\Models\OrderReturnItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/**
 * Customer side — Flipkart jaisa flow:
 * My Orders -> Return -> item + reason + photos -> refund/replacement -> refund method -> pickup address -> submit
 */
class ReturnController extends Controller
{
    public function index()
    {
        if (!$this->cid()) {
            return redirect()->route('home')->with('error', 'Please login first');
        }

        $returns = OrderReturn::with(['items', 'order'])
            ->where('customer_id', $this->cid())->latest()->paginate(10);

        return view('returns.index', compact('returns'));
    }

    public function create($orderId)
    {
        if (!$this->cid()) {
            return redirect()->route('home')->with('error', 'Please login first');
        }

        $order = Order::where('customer_id', $this->cid())->findOrFail($orderId);

        if ($err = $this->windowError($order)) {
            return redirect()->route('my.orders')->with('error', $err);
        }

        $items = $this->eligibleItems($order);
        if ($items->isEmpty()) {
            return redirect()->route('my.orders')->with('error', 'Is order ke saare items ke liye return request pehle hi ho chuki hai.');
        }

        $isCod = $this->isCod($order);
        $lastDay = Carbon::parse($order->delivered_at ?? $order->updated_at)->addDays(config('returns.window_days'));

        // Pickup address prefill: pehle order ki delivery details, na ho to customer profile se
        $c = CustomerAccount::find($this->cid());
        $profileAddress = collect([$c->address_line_1 ?? null, $c->address_line_2 ?? null, $c->landmark ?? null, $c->city ?? null, $c->state ?? null])
            ->filter()->implode(', ');

        $prefill = [
            'name'    => $order->name ?? $order->customer_name ?? $c->full_name ?? '',
            'phone'   => preg_replace('/\D/', '', (string) ($order->phone ?? $c->phone ?? '')),
            'address' => $order->address ?? $order->shipping_address ?? $profileAddress,
            'pincode' => $order->pincode ?? $c->pincode ?? '',
        ];
        $prefill['phone'] = substr($prefill['phone'], -10);

        return view('returns.create', compact('order', 'items', 'isCod', 'lastDay', 'prefill'));
    }

    public function store(Request $request, $orderId)
    {
        if (!$this->cid()) {
            return redirect()->route('home')->with('error', 'Please login first');
        }

        $order = Order::where('customer_id', $this->cid())->findOrFail($orderId);

        if ($err = $this->windowError($order)) {
            return back()->with('error', $err);
        }

        $eligible = $this->eligibleItems($order)->keyBy('id');
        $isCod    = $this->isCod($order);
        $photoReq = in_array($request->reason, config('returns.photo_required'));

        $data = $request->validate([
            'items'               => 'required|array|min:1',
            'items.*'             => 'nullable|integer|min:0',
            'reason'              => ['required', Rule::in(array_keys(config('returns.reasons')))],
            'comments'            => 'nullable|string|max:1000',
            'type'                => 'required|in:refund,replacement',
            'photos'              => [Rule::requiredIf($photoReq), 'array', 'max:' . config('returns.max_photos')],
            'photos.*'            => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'refund_method'       => ['required_if:type,refund', Rule::in(['original', 'upi', 'bank'])],
            'refund_upi'          => 'required_if:refund_method,upi|nullable|string|max:100',
            'refund_account_name' => 'required_if:refund_method,bank|nullable|string|max:100',
            'refund_account_number' => 'required_if:refund_method,bank|nullable|string|max:30',
            'refund_ifsc'         => 'required_if:refund_method,bank|nullable|string|max:15',
            'pickup_name'         => 'required|string|max:100',
            'pickup_phone'        => 'required|digits:10',
            'pickup_address'      => 'required|string|max:500',
            'pickup_pincode'      => 'required|digits:6',
            'agree'               => 'accepted',
        ]);

        // COD order pe "original payment method" nahi hota — UPI / bank hi chahiye (Flipkart bhi yahi karta hai)
        if ($data['type'] === 'refund' && $isCod && ($data['refund_method'] ?? '') === 'original') {
            return back()->withInput()->withErrors(['refund_method' => 'COD order ke liye UPI ya Bank account select karein.']);
        }

        // Selected items + qty validate
        $selected = [];
        foreach ($data['items'] as $orderItemId => $qty) {
            $qty = (int) $qty;
            if ($qty < 1) continue;
            $item = $eligible[$orderItemId] ?? null;
            if (!$item || $qty > $item->returnable_qty) {
                return back()->withInput()->with('error', 'Invalid item ya quantity select hui hai.');
            }
            $selected[] = [$item, $qty];
        }
        if (!$selected) {
            return back()->withInput()->with('error', 'Kam se kam ek item select karein.');
        }

        $return = DB::transaction(function () use ($request, $data, $order, $selected) {
            $amount = collect($selected)->sum(fn ($s) => $s[0]->price * $s[1]);

            $return = OrderReturn::create([
                'return_number'         => OrderReturn::generateNumber(),
                'order_id'              => $order->id,
                'customer_id'           => $this->cid(),
                'type'                  => $data['type'],
                'status'                => 'requested',
                'reason'                => $data['reason'],
                'comments'              => $data['comments'] ?? null,
                'refund_method'         => $data['type'] === 'refund' ? $data['refund_method'] : 'original',
                'refund_upi'            => $data['refund_upi'] ?? null,
                'refund_account_name'   => $data['refund_account_name'] ?? null,
                'refund_account_number' => $data['refund_account_number'] ?? null,
                'refund_ifsc'           => $data['refund_ifsc'] ?? null,
                'refund_amount'         => $data['type'] === 'refund' ? $amount : 0,
                'pickup_name'           => $data['pickup_name'],
                'pickup_phone'          => $data['pickup_phone'],
                'pickup_address'        => $data['pickup_address'],
                'pickup_pincode'        => $data['pickup_pincode'],
            ]);

            foreach ($selected as [$item, $qty]) {
                $return->items()->create([
                    'order_item_id' => $item->id,
                    'product_id'    => $item->product_id ?? null,
                    'product_name'  => $item->product_name,
                    'product_image' => $item->product_image,
                    'quantity'      => $qty,
                    'price'         => $item->price,
                ]);
            }

            foreach ($request->file('photos', []) as $photo) {
                $return->images()->create(['path' => $photo->store('returns', 'public')]);
            }

            $return->addLog('requested', 'Return request submit hui.', 'customer');
            return $return;
        });

        $this->notify($return, "Aapki return request {$return->return_number} receive ho gayi hai. Hum 24-48 ghante mein review karenge.");

        return redirect()->route('returns.show', $return->id)
            ->with('success', 'Return request submit ho gayi! ID: ' . $return->return_number);
    }

    public function show($id)
    {
        if (!$this->cid()) {
            return redirect()->route('home')->with('error', 'Please login first');
        }

        $return = OrderReturn::with(['items', 'images', 'logs', 'order'])
            ->where('customer_id', $this->cid())->findOrFail($id);

        return view('returns.show', compact('return'));
    }

    public function cancel($id)
    {
        if (!$this->cid()) {
            return redirect()->route('home')->with('error', 'Please login first');
        }

        $return = OrderReturn::where('customer_id', $this->cid())->findOrFail($id);

        if (!$return->isCancellable()) {
            return back()->with('error', 'Ab ye return cancel nahi ho sakta (pickup ho chuka hai).');
        }

        $return->update(['status' => 'cancelled']);
        $return->addLog('cancelled', 'Customer ne return cancel kiya.', 'customer');

        return back()->with('success', 'Return request cancel ho gayi.');
    }

    /* ───────────── helpers ───────────── */

    private function cid(): ?int
    {
        $id = session('customer_id');
        return is_numeric($id) ? (int) $id : null;
    }

    private function isCod(Order $order): bool
    {
        return strtolower((string) ($order->payment_method ?? '')) === 'cod';
    }

    private function windowError(Order $order): ?string
    {
        if (strtolower((string) $order->order_status) !== 'delivered') {
            return 'Return sirf delivered orders par possible hai.';
        }
        $deliveredOn = Carbon::parse($order->delivered_at ?? $order->updated_at);
        if (now()->gt($deliveredOn->copy()->addDays(config('returns.window_days')))) {
            return 'Return window (' . config('returns.window_days') . ' din) khatam ho chuki hai.';
        }
        return null;
    }

    /** Items jinke liye abhi return request ban sakti hai (returnable_qty ke saath). */
    private function eligibleItems(Order $order)
    {
        $order->loadMissing('items');

        $already = OrderReturnItem::whereIn('order_item_id', $order->items->pluck('id'))
            ->whereHas('orderReturn', fn ($q) => $q->whereNotIn('status', ['rejected', 'cancelled']))
            ->selectRaw('order_item_id, SUM(quantity) as qty')
            ->groupBy('order_item_id')->pluck('qty', 'order_item_id');

        return $order->items->each(function ($i) use ($already) {
            $i->returnable_qty = max(0, (int) ($i->qty ?? $i->quantity ?? 1) - (int) ($already[$i->id] ?? 0));
        })->filter(fn ($i) => $i->returnable_qty > 0)->values();
    }

    private function notify(OrderReturn $return, string $message): void
    {
        try {
            $email = $return->customer->email ?? null;
            if ($email) {
                Mail::raw($message, fn ($m) => $m->to($email)->subject('Return ' . $return->return_number));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}