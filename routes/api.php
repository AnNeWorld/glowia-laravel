<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\SliderApiController;
use App\Http\Controllers\Api\HomeApiController;
use App\Http\Controllers\Api\AddressApiController;
use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\CheckoutApiController;
use App\Http\Controllers\Api\CustomerAuthApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\ShippingApiController;


// Home page ka saara data ek hi call me
Route::get('/home', [HomeApiController::class, 'index']);

Route::get('/sliders', [SliderApiController::class, 'index']);
Route::get('/categories', [CategoryApiController::class, 'index']);
Route::get('/products', [ProductApiController::class, 'index']);
Route::get('/products/{id}', [ProductApiController::class, 'show']);
Route::post('/auth/send-otp',   [CustomerAuthApiController::class, 'sendOtp'])->middleware('throttle:5,1');
Route::post('/auth/verify-otp', [CustomerAuthApiController::class, 'verifyOtp'])->middleware('throttle:10,1');

Route::post('/checkout/razorpay-order',  [CheckoutApiController::class, 'razorpayOrder']);
Route::post('/checkout/razorpay-verify', [CheckoutApiController::class, 'razorpayVerify']);

Route::get('/addresses',                 [AddressApiController::class, 'index']);
Route::post('/addresses',                [AddressApiController::class, 'store']);
Route::post('/addresses/{id}/default',   [AddressApiController::class, 'setDefault']);
Route::delete('/addresses/{id}',         [AddressApiController::class, 'destroy']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me',      [CustomerAuthApiController::class, 'me']);
    Route::post('/auth/logout', [CustomerAuthApiController::class, 'logout']);

    Route::get('/cart',                  [CartApiController::class, 'index']);
    Route::post('/cart',                 [CartApiController::class, 'add']);
    Route::put('/cart/{productId}',      [CartApiController::class, 'update']);
    Route::delete('/cart/{productId}',   [CartApiController::class, 'remove']);
    Route::delete('/cart',               [CartApiController::class, 'clear']);

    Route::get('/checkout/summary',          [CheckoutApiController::class, 'summary']);
    Route::post('/checkout/place',           [CheckoutApiController::class, 'place']);

    Route::get('/orders',                    [OrderApiController::class, 'index']);
    Route::get('/orders/{id}',               [OrderApiController::class, 'show']);
    Route::get('/orders/{id}/tracking',      [ShippingApiController::class, 'trackOrder']);
    Route::post('/orders/{id}/cancel',       [ShippingApiController::class, 'cancelOrderShipment']);
});

Route::match(['get', 'post'], '/shipping/serviceability', [ShippingApiController::class, 'serviceability']);
Route::match(['get', 'post'], '/shipping/calculate',      [ShippingApiController::class, 'calculate']);
Route::post('/webhooks/shiprocket',                       [ShippingApiController::class, 'webhook']);

Route::get('/test-api', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is working'
    ]);
});