<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderReturn;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * Admin side — Flipkart seller panel jaisa flow:
 * Requested -> Approve/Reject -> Pickup schedule -> Picked up -> Received -> QC pass/fail -> Refund/Replacement
 */
class AdminReturnController extends Controller
{
    public function index(Request $request)
    {
        $returns = OrderReturn::with(['customer', 'order', 'items'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $s) => $q->where(function ($w) use ($s) {
                $w->where('return_number', 'like', "%$s%")->orWhere('order_id', $s)->orWhereHas('order', fn ($o) => $o->where('order_id', 'like', "%$s%"))->orWhere('pickup_phone', 'like', "%$s%");
            }))
            ->latest()->paginate(20)->withQueryString();

        $counts = OrderReturn::select('status', DB::raw('COUNT(*) c'))->groupBy('status')->pluck('c', 'status');

        return view('admin.returns.index', compact('returns', 'counts'));
    }

    public function show($id)
    {
        $return = OrderReturn::with(['customer', 'order', 'items', 'images', 'logs'])->findOrFail($id);
        return view('admin.returns.show', compact('return'));
    }

    public function approve($id)
    {
        $r = $this->in($id, ['requested']);
        $this->move($r, 'approved', 'Return approve hua.');
        return back()->with('success', 'Return approved.');
    }

    public function reject(Request $request, $id)
    {
        $r = $this->in($id, ['requested', 'approved']);
        $request->validate(['rejected_reason' => 'required|string|max:500']);
        $r->update(['rejected_reason' => $request->rejected_reason]);
        $this->move($r, 'rejected', 'Rejected: ' . $request->rejected_reason);
        return back()->with('success', 'Return rejected.');
    }

    public function schedulePickup(Request $request, $id)
    {
        $r = $this->in($id, ['approved', 'pickup_scheduled']);
        $d = $request->validate([
            'pickup_date'  => 'required|date|after_or_equal:today',
            'courier_name' => 'required|string|max:100',
            'awb_number'   => 'nullable|string|max:100',
        ]);
        $r->update($d);
        $this->move($r, 'pickup_scheduled', "Pickup {$d['pickup_date']} ko {$d['courier_name']} se. AWB: " . ($d['awb_number'] ?? '-'));
        return back()->with('success', 'Pickup scheduled.');
    }

    public function pickedUp($id)
    {
        $r = $this->in($id, ['pickup_scheduled']);
        $this->move($r, 'picked_up', 'Courier ne product pickup kar liya.');
        return back()->with('success', 'Marked as picked up.');
    }

    public function received($id)
    {
        $r = $this->in($id, ['picked_up', 'pickup_scheduled']);
        $this->move($r, 'received', 'Product warehouse/store par receive hua. QC pending.');
        return back()->with('success', 'Marked as received.');
    }

    /** Quality check — pass: stock wapas + refund ready. Fail: customer ko product wapas. */
    public function qc(Request $request, $id)
    {
        $r = $this->in($id, ['received']);
        $d = $request->validate([
            'qc_result'  => 'required|in:pass,fail',
            'qc_notes'   => 'required|string|max:1000',
            'restock'    => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($r, $d, $request) {
            $r->update(['qc_result' => $d['qc_result'], 'qc_notes' => $d['qc_notes']]);

            if ($d['qc_result'] === 'pass') {
                // Sirf tab restock jab product resellable ho (damaged ho to restock mat karo)
                if ($request->boolean('restock') && !$r->restocked) {
                    foreach ($r->items as $it) {
                        if ($it->product_id) {
                            Product::where('id', $it->product_id)->increment('stock_qty', $it->quantity);
                        }
                    }
                    $r->update(['restocked' => true]);
                }
                $this->move($r, 'qc_passed', 'QC pass: ' . $d['qc_notes']);
            } else {
                $this->move($r, 'qc_failed', 'QC fail: ' . $d['qc_notes'] . ' — product customer ko wapas bheja jayega.');
            }
        });

        return back()->with('success', 'QC result save ho gaya.');
    }

    /** Refund complete (ya replacement shipped). */
    public function complete(Request $request, $id)
    {
        $r = $this->in($id, ['qc_passed']);
        $ref = $request->input('refund_reference');

        if ($r->type === 'refund' && $request->boolean('auto_razorpay')) {
            $ref = $this->razorpayRefund($r) ?? $ref;
        }
        if ($r->type === 'refund' && !$ref) {
            return back()->with('error', 'Refund reference / UTR number daalein (ya Razorpay auto-refund use karein).');
        }

        $r->update(['refund_reference' => $ref, 'refunded_at' => now()]);

        $this->move($r, 'completed', $r->type === 'replacement'
            ? 'Replacement ship kiya. Ref: ' . ($ref ?: '-')
            : 'Refund ₹' . number_format($r->refund_amount, 2) . ' process hua. Ref: ' . $ref);

        return back()->with('success', $r->type === 'replacement' ? 'Replacement marked shipped.' : 'Refund completed.');
    }

    public function note(Request $request, $id)
    {
        OrderReturn::findOrFail($id)->update(['admin_notes' => $request->admin_notes]);
        return back()->with('success', 'Note saved.');
    }

    /* ───────────── helpers ───────────── */

    private function in($id, array $allowed): OrderReturn
    {
        $r = OrderReturn::with(['items', 'customer', 'order'])->findOrFail($id);
        abort_unless(in_array($r->status, $allowed), 422, "Ye action status '{$r->status}' par allowed nahi hai.");
        return $r;
    }

    private function move(OrderReturn $r, string $status, string $note): void
    {
        $r->update(['status' => $status]);
        $r->addLog($status, $note, 'admin');

        try {
            if ($email = $r->customer->email ?? null) {
                Mail::raw("Return {$r->return_number}: {$r->status_label}\n\n{$note}", fn ($m) => $m->to($email)->subject('Return update ' . $r->return_number));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Optional: Razorpay se auto refund. `razorpay/razorpay` package + order mein payment id chahiye. */
    private function razorpayRefund(OrderReturn $r): ?string
    {
        $paymentId = $r->order->razorpay_payment_id ?? null;
        if (!$paymentId || !class_exists(\Razorpay\Api\Api::class)) return null;

        try {
            // ⚠️ Keys wahi se lo jahan se aapka RazorpayController leta hai (PaymentSetting / config)
            $api = new \Razorpay\Api\Api(config('services.razorpay.key'), config('services.razorpay.secret'));
            $refund = $api->payment->fetch($paymentId)->refund([
                'amount' => (int) round($r->refund_amount * 100),
                'notes'  => ['return' => $r->return_number],
            ]);
            return $refund['id'] ?? null;
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }
}