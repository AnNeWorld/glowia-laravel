<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Razorpay\Api\Api;

class RazorpayCallbackController extends Controller
{
    public function callback(Request $request)
    {
        $orderId   = $request->input('razorpay_order_id');
        $paymentId = $request->input('razorpay_payment_id');
        $signature = $request->input('razorpay_signature');

        $pending = $orderId ? Cache::get('rzp_pending:' . $orderId) : null;

        // Refresh / double hit: order pehle hi ban chuka hai
        if ($orderId && ($doneUrl = Cache::get('rzp_done:' . $orderId))) {
            return redirect($doneUrl);
        }

        // Payment fail ya user ne cancel kiya
        if (!$paymentId || !$signature) {
            $desc = data_get($request->input('error'), 'description')
                ?: 'Payment cancel ya fail ho gaya. Dobara try karo.';

            if ($pending) {
                $this->restoreSession($request, $pending['session_id']);
            }

            return redirect('/checkout')
                ->with('rzp_error', $desc)
                ->with('checkout_old', $pending['form'] ?? null);
        }

        // Signature verify
        try {
            // ADJUST 1: apne .env wale key names yaha likho
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature'  => $signature,
            ]);
        } catch (\Throwable $e) {
            Log::error('Razorpay signature failed', ['order' => $orderId, 'err' => $e->getMessage()]);
            return redirect('/checkout')->with('rzp_error', 'Payment verify nahi ho paya. Agar paisa kata hai to support se contact karo (Ref: ' . $paymentId . ').');
        }

        // Pending data nahi mila (cache expire ho gaya)
        if (!$pending) {
            Log::error('Razorpay pending checkout missing', ['order' => $orderId, 'payment' => $paymentId]);
            return redirect('/checkout')->with('rzp_error', 'Payment ho gaya hai par order save nahi hua. Support se contact karo (Ref: ' . $paymentId . ').');
        }

        // User ki purani session wapas lao
        $this->restoreSession($request, $pending['session_id']);

        $paid = [
            'order_id'   => $orderId,
            'payment_id' => $paymentId,
            'signature'  => $signature,
        ];

        $data = $pending['form'] + [
            'rzp_order_id'   => $orderId,
            'rzp_payment_id' => $paymentId,
            'rzp_signature'  => $signature,
        ];

        $fake = Request::create(route('place.order'), 'POST', $data);
        $fake->headers->set('Accept', 'application/json');
        $fake->setLaravelSession($request->session());

        try {
            // ADJUST 2: apna controller aur method naam (route 'place.order' wala)
            $res = app(\App\Http\Controllers\OrderController::class)->placeOrder($fake);
        } catch (ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first() ?: 'Details galat hain.';
            return $this->failedAfterPayment($msg, $paid, $pending['form']);
        } catch (\Throwable $e) {
            Log::error('placeOrder failed after payment', ['payment' => $paymentId, 'err' => $e->getMessage()]);
            return $this->failedAfterPayment('Order banate waqt error aaya.', $paid, $pending['form']);
        }

        $json   = $res instanceof JsonResponse ? $res->getData(true) : [];
        $status = method_exists($res, 'getStatusCode') ? $res->getStatusCode() : 200;

        // Success
        if ($status >= 200 && $status < 300) {
            $url = $json['redirect_url'] ?? url('/');
            Cache::put('rzp_done:' . $orderId, $url, now()->addHours(2));
            Cache::forget('rzp_pending:' . $orderId);
            return redirect($url);
        }

        // Stock khatam
        if (!empty($json['out_of_stock'])) {
            Cache::forget('rzp_pending:' . $orderId);
            return redirect('/checkout')->with('rzp_error', $json['message'] ?? 'Stock khatam ho gaya. Refund process ho raha hai.');
        }

        return $this->failedAfterPayment($json['message'] ?? 'Order banate waqt error aaya.', $paid, $pending['form']);
    }

    private function failedAfterPayment(string $msg, array $paid, array $form)
    {
        return redirect('/checkout')
            ->with('rzp_error', $msg)
            ->with('rzp_paid', $paid)
            ->with('checkout_old', $form);
    }

    private function restoreSession(Request $request, string $sessionId): void
    {
        $request->session()->setId($sessionId);
        $request->session()->start();
    }
}