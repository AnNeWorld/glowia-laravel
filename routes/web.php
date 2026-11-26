<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Artisan;

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\JewelleryBillingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RingController;
use App\Http\Controllers\NecklaceController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\EarringController;
use App\Http\Controllers\AdminAnalyticsController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\GoldRateController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\Admin\VideoReelController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\FestivalOfferController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SmartGatewayController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\RazorpayCallbackController;
use App\Http\Controllers\GoogleAuthController; 
use App\Http\Controllers\PaymentSettingController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\Admin\AdminReturnController;
use App\Http\Controllers\CurrencyController;




/*
|--------------------------------------------------------------------------
| Front Website
|--------------------------------------------------------------------------
*/

Route::get('/clear-cache-now', function () {
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    return 'Cache Cleared!';
});

Route::get('/', [HomeController::class, 'index'])->name('home');
// Route::get('/', [HomeController::class, 'welcomes'])->name('welcomes');
Route::get('/test-mail', function () {
    Mail::raw('Mail Working Fine', function ($message) {
        $message->to('glowiajewels@gmail.com')->subject('Test Mail');
    });
    return 'Mail Sent Successfully';
});
Route::post('/razorpay/create-order', [RazorpayController::class, 'create'])->name('razorpay.create');
Route::get('/razorpay-test', [RazorpayController::class, 'test']);
Route::post('/razorpay/callback', [\App\Http\Controllers\RazorpayCallbackController::class, 'callback'])->name('razorpay.callback');
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{blog}/comment', [BlogController::class, 'storeComment'])->name('blog.comment.store');
foreach (['men', 'women', 'kids', 'gift'] as $type) {
    Route::get("/$type", [ProductController::class, 'byType'])
        ->defaults('type', $type)
        ->name("shop.$type");
}
Route::post('/currency/update', [
    CurrencyController::class,
    'update'
])->name('currency.update');
Route::get('/admin/payment-settings', [PaymentSettingController::class, 'index'])->name('admin.payment.settings');
Route::post('/admin/payment-settings/{gateway}', [PaymentSettingController::class, 'update'])->name('admin.payment.settings.update');

   Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
   Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');
   
Route::post('/smartgateway/initiate', [SmartGatewayController::class, 'initiate'])
    ->name('smartgateway.initiate');

Route::post('/checkout/stock-check', [CheckoutController::class, 'stockCheck'])
    ->name('checkout.stockCheck');

Route::match(['get', 'post'], '/smartgateway/return', [SmartGatewayController::class, 'handleReturn'])
    ->withoutMiddleware([
        StartSession::class,
        ShareErrorsFromSession::class,
        ValidateCsrfToken::class,
        AddQueuedCookiesToResponse::class,
        EncryptCookies::class,
    ])
    ->name('smartgateway.return');
// Blog management (admin, public read no-auth group — kept exactly as original)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/blogs', [AdminBlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/create', [AdminBlogController::class, 'create'])->name('blogs.create');
    Route::post('/blogs', [AdminBlogController::class, 'store'])->name('blogs.store');
    Route::get('/blogs/{blog}/edit', [AdminBlogController::class, 'edit'])->name('blogs.edit');
    Route::put('/blogs/{blog}', [AdminBlogController::class, 'update'])->name('blogs.update');
    Route::delete('/blogs/{blog}', [AdminBlogController::class, 'destroy'])->name('blogs.destroy');
    Route::get('/blogs/{blog}/toggle', [AdminBlogController::class, 'toggleStatus'])->name('blogs.toggle');

    // Comment moderation
    Route::get('/blog-comments', [AdminBlogController::class, 'comments'])->name('blogs.comments');
    Route::get('/blog-comments/{comment}/approve', [AdminBlogController::class, 'approveComment'])->name('blogs.comments.approve');
    Route::get('/blog-comments/{comment}/reject', [AdminBlogController::class, 'rejectComment'])->name('blogs.comments.reject');
    Route::delete('/blog-comments/{comment}', [AdminBlogController::class, 'destroyComment'])->name('blogs.comments.destroy');
});
Route::get('/track-order', [TrackingController::class, 'index'])->name('track.order');
Route::post('/track-order', [TrackingController::class, 'search'])
    ->middleware('throttle:10,1')
    ->name('track.order.search');
Route::middleware(['auth'])->prefix('admin')->group(function () {

    // India Post Login Test
    Route::get(
        '/indiapost/test-login',
        [OrderController::class, 'testIndiaPostLogin']
    )->name('indiapost.test-login');

    // India Post Tracking Test
    Route::post(
        '/indiapost/test-tracking',
        [OrderController::class, 'testIndiaPostTracking']
    )->name('indiapost.test-tracking');

    // Track an Existing Order
    Route::get(
        '/orders/{id}/india-post-tracking',
        [OrderController::class, 'trackIndiaPost']
    )->name('orders.indiapost.track');

});



    Route::get('/my-returns',               [ReturnController::class, 'index'])->name('returns.index');
    Route::get('/orders/{order}/return',    [ReturnController::class, 'create'])->name('returns.create');
    Route::post('/orders/{order}/return',   [ReturnController::class, 'store'])->name('returns.store');
    Route::get('/my-returns/{id}',          [ReturnController::class, 'show'])->name('returns.show');
    Route::post('/my-returns/{id}/cancel',  [ReturnController::class, 'cancel'])->name('returns.cancel');


Route::get('/admin/returns',                       [AdminReturnController::class, 'index'])->name('admin.returns.index');
Route::get('/admin/returns/{id}',                  [AdminReturnController::class, 'show'])->name('admin.returns.show');
Route::post('/admin/returns/{id}/approve',         [AdminReturnController::class, 'approve'])->name('admin.returns.approve');
Route::post('/admin/returns/{id}/reject',          [AdminReturnController::class, 'reject'])->name('admin.returns.reject');
Route::post('/admin/returns/{id}/schedule-pickup', [AdminReturnController::class, 'schedulePickup'])->name('admin.returns.pickup');
Route::post('/admin/returns/{id}/picked-up',       [AdminReturnController::class, 'pickedUp'])->name('admin.returns.pickedup');
Route::post('/admin/returns/{id}/received',        [AdminReturnController::class, 'received'])->name('admin.returns.received');
Route::post('/admin/returns/{id}/qc',              [AdminReturnController::class, 'qc'])->name('admin.returns.qc');
Route::post('/admin/returns/{id}/complete',        [AdminReturnController::class, 'complete'])->name('admin.returns.complete');
Route::post('/admin/returns/{id}/note',            [AdminReturnController::class, 'note'])->name('admin.returns.note');
Route::get('/our-professionals', [HomeController::class, 'ourProfessionals'])->name('our.professionals');
Route::get('/our-professionals/mohammad-mobeen-ansari', [HomeController::class, 'mobeenStory'])->name('team.mobeen');
Route::get('/our-professionals/mohammad-irfan-ansari', [HomeController::class, 'irfanStory'])->name('team.irfan');
Route::get('/our-professionals/noor-mazhar', [HomeController::class, 'noorStory'])->name('team.noor');
Route::post('/checkout/cart-qty', [CheckoutController::class, 'cartQty'])->name('checkout.cartQty');


// Customer profile + addresses
Route::get('/customer/profile', [UserController::class, 'profile'])->name('customer.profile');
Route::post('/customer/profile/update', [UserController::class, 'updateProfile'])->name('customer.profile.update');
Route::get('/customer/addresses', [AddressController::class, 'index'])->name('customer.addresses');
Route::post('/customer/addresses', [AddressController::class, 'store'])->name('customer.addresses.store');
Route::post('/customer/addresses/{id}/update', [AddressController::class, 'update'])->name('customer.addresses.update');
Route::get('/customer/addresses/{id}/delete', [AddressController::class, 'destroy'])->name('customer.addresses.delete');
Route::get('/customer/addresses/{id}/default', [AddressController::class, 'setDefault'])->name('customer.addresses.default');

// Coupons (customer-facing)
Route::post('/coupon/apply', [CouponController::class, 'apply'])->name('coupon.apply');
Route::post('/coupon/remove', [CouponController::class, 'remove'])->name('coupon.remove');

// Static pages
Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacy.policy');
Route::get('/term-and-conditions', [HomeController::class, 'termsandconditions'])->name('term.and.conditions');
Route::get('shipping-and-delivery', [HomeController::class, 'shippingdelivery'])->name('shipping.and.delivery');
Route::get('returns-and-exchanges', [HomeController::class, 'returnsexchanges'])->name('returns.and.exchanges');
Route::get('faqs', [HomeController::class, 'faqs'])->name('faqs');
Route::get('our-story', [HomeController::class, 'ourstory'])->name('our.story');
Route::get('/offers', [HomeController::class, 'offers'])->name('offers');
// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout/stock-check', [CheckoutController::class, 'stockCheck'])->name('checkout.stockCheck');

Route::get('/category/{id}', [HomeController::class, 'categoryProducts']);
Route::get('/live-search', [ProductController::class, 'liveSearch'])->name('live.search');

// Product listing / detail (public — customer-facing ProductController)
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/product-view/{id}', [ProductController::class, 'productview'])->name('product-view');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// Category collections
Route::get('/collection', [CollectionController::class, 'index'])->name('collection');
Route::get('/earring', [EarringController::class, 'index'])->name('earring');
Route::get('/necklace', [NecklaceController::class, 'show'])->name('necklace');
Route::get('/ring', [RingController::class, 'index'])->name('ring');

// Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::get('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');
Route::get('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');

// Real-time new order check (admin layout polls this)
Route::get('/admin/orders/check-new', [OrderController::class, 'checkNew'])
    ->name('orders.checkNew');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Orders (customer-facing)
Route::get('/my-orders', [UserController::class, 'myOrders'])->name('my.orders');
Route::get('/order/cancel/{id}', [UserController::class, 'cancelOrder'])->name('order.cancel');
Route::get('/order/delete/{id}', [UserController::class, 'deleteOrder'])->name('order.delete');
Route::post('/place-order', [CheckoutController::class, 'placeOrder'])->name('place.order');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact-store', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Customer Auth (OTP based)
|--------------------------------------------------------------------------
*/
Route::post('/send-otp', [CustomerAuthController::class, 'sendOtp'])->name('send.otp');
Route::post('/verify-otp', [CustomerAuthController::class, 'verifyOtp'])->name('verify.otp');
Route::get('/customer/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');

// Banner
Route::get('/admin/banner', [BannerController::class, 'index'])->name('banner.index');
Route::post('/admin/banner', [BannerController::class, 'store'])->name('banner.store');
Route::put('/admin/banner/{id}', [BannerController::class, 'update'])->name('banner.update');
Route::get('/admin/banner/toggle/{id}', [BannerController::class, 'toggleStatus'])->name('banner.toggle');
Route::delete('/admin/banner/{id}', [BannerController::class, 'destroy'])->name('banner.destroy');

/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Panel (auth protected)
|--------------------------------------------------------------------------
*/
Route::post('/product/{product}/review', [ProductController::class, 'reviewStore'])
    ->name('reviews.store')
    ->middleware('auth');

Route::get('/collections', [CollectionController::class, 'index'])->name('collections');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/collections', [CollectionController::class, 'adminIndex'])->name('collections.index');
    Route::get('/collections/create', [CollectionController::class, 'create'])->name('collections.create');
    Route::post('/collections', [CollectionController::class, 'store'])->name('collections.store');
    Route::get('/collections/{collection}/edit', [CollectionController::class, 'edit'])->name('collections.edit');
    Route::put('/collections/{collection}', [CollectionController::class, 'update'])->name('collections.update');
    Route::delete('/collections/{collection}', [CollectionController::class, 'destroy'])->name('collections.destroy');
});

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/analytics', [AdminAnalyticsController::class, 'index'])->name('admin.analytics');
Route::get('/admin/orders/packing-slip/{id}', [OrderController::class, 'packingSlip'])->name('orders.packing');
Route::get('/admin/orders/label/{id}', [OrderController::class, 'label'])->name('orders.label');
    // Orders
    Route::get('/admin/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/admin/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/admin/orders/status/{id}', [OrderController::class, 'updateStatus'])->name('orders.update.status');
    Route::delete('/admin/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('admin/orders/invoice/{id}', [OrderController::class, 'invoice'])->name('orders.invoice');
Route::post('/admin/orders/tracking/{id}', [OrderController::class, 'updateTracking'])->name('orders.update.tracking');
    // Inventory (stock overview)
    Route::get('/admin/inventory', [InventoryController::class, 'index'])->name('inventory.index');

    // Billing
    Route::get('/admin/billing', [JewelleryBillingController::class, 'billing'])->name('admin.billing');
    Route::post('/billing/store', [JewelleryBillingController::class, 'store'])->name('billing.store');

    // Gold rate
    Route::get('/admin/rate-history', [GoldRateController::class, 'rateHistory'])->name('admin.gold.rate.history');

    /* ──────────────────────────────────────────────────────────
     |  PRODUCTS — bulk/action/special routes MUST be declared
     |  BEFORE Route::resource('admin/products', ...) below,
     |  otherwise Laravel matches "add", "bulk-delete", "import"
     |  etc. as a {product} id and gives 404 / 405 errors.
     ────────────────────────────────────────────────────────── */
    Route::delete('/admin/products/bulk-delete', [AdminProductController::class, 'bulkDestroy'])
        ->name('products.bulkDestroy');

    Route::post('/admin/products/bulk-store', [AdminProductController::class, 'storeBulk'])
        ->name('products.storeBulk');

    // Quick add / edit
    Route::get('admin/products/quick-create', [AdminProductController::class, 'quickCreate'])
        ->name('products.quickCreate');
    Route::post('admin/products/quick-store', [AdminProductController::class, 'quickStore'])
        ->name('products.quickStore');
    Route::get('admin/products/{product}/quick-edit', [AdminProductController::class, 'quickEdit'])
        ->name('products.quickEdit');
    Route::patch('admin/products/{product}/quick-update', [AdminProductController::class, 'quickUpdate'])
        ->name('products.quickUpdate');
    Route::patch('/products/{product}/inline-update', [AdminProductController::class, 'inlineUpdate'])
        ->name('products.inlineUpdate');

    // Add by type (Men / Women / Kids / Gift)
    Route::get('admin/products/add', [AdminProductController::class, 'chooseType'])
        ->name('products.chooseType');
    Route::get('admin/products/add/{type}', [AdminProductController::class, 'typedCreate'])
        ->whereIn('type', ['men', 'women', 'kids', 'gift'])
        ->name('products.typedCreate');
    Route::post('admin/products/add/{type}', [AdminProductController::class, 'typedStore'])
        ->whereIn('type', ['men', 'women', 'kids', 'gift'])
        ->name('products.typedStore');

    // CSV / Excel import
    Route::get('admin/products/import', [AdminProductController::class, 'importForm'])
        ->name('products.import.form');
    Route::post('admin/products/import', [AdminProductController::class, 'import'])
        ->name('products.import');

    // Discounts + status toggle
    Route::post('/admin/products/apply-discount', [AdminProductController::class, 'applyDiscount'])
        ->name('products.apply.discount');
    Route::post('/admin/products/remove-discount', [AdminProductController::class, 'removeDiscount'])
        ->name('products.remove.discount');
    Route::get('/admin/products/{product}/toggle', [AdminProductController::class, 'toggleStatus'])
        ->name('products.toggle');

    // Coupon management CRUD
    Route::get('/admin/coupons', [CouponController::class, 'index'])->name('admin.coupons.index');
    Route::post('/admin/coupons', [CouponController::class, 'store'])->name('admin.coupons.store');
    Route::put('/admin/coupons/{coupon}', [CouponController::class, 'update'])->name('admin.coupons.update');
    Route::delete('/admin/coupons/{coupon}', [CouponController::class, 'destroy'])->name('admin.coupons.destroy');

    // Reels
    Route::get('/admin/reels', [VideoReelController::class, 'index'])->name('reels.index');
    Route::post('/admin/reels/store', [VideoReelController::class, 'store'])->name('reels.store');
    Route::get('/admin/reels/toggle/{id}', [VideoReelController::class, 'toggleStatus'])->name('reels.toggle');
    Route::delete('/admin/reels/{id}', [VideoReelController::class, 'destroy'])->name('reels.destroy');

    // Products (resource route covers index/create/store/show/edit/update/destroy)
    // ⚠️ MUST stay AFTER all the special product routes above.
    Route::resource('admin/products', AdminProductController::class)->names('products');

    // Category
    Route::get('/admin/category', [AdminCategoryController::class, 'index'])->name('category.index');
    Route::post('/admin/category/store', [AdminCategoryController::class, 'store'])->name('category.store');
    Route::get('/admin/category/edit/{id}', [AdminCategoryController::class, 'edit'])->name('category.edit');
    Route::post('/admin/category/update/{id}', [AdminCategoryController::class, 'update'])->name('category.update');
    Route::get('/admin/category/delete/{id}', [AdminCategoryController::class, 'delete'])->name('category.delete');

    // Slider
    Route::get('/slider', [SliderController::class, 'index'])->name('slider.index');
    Route::post('/slider', [SliderController::class, 'store'])->name('slider.store');
    Route::post('/slider/update/{id}', [SliderController::class, 'update'])->name('slider.update');
    Route::delete('/slider/{id}', [SliderController::class, 'destroy'])->name('slider.destroy');

    // Reports
    Route::get('/admin/reports/{type?}', [ReportController::class, 'index'])->name('admin.reports');

    // Settings
    Route::get('/admin/settings', [AdminSettingController::class, 'index'])->name('admin.settings');
    Route::post('/admin/settings/update', [AdminSettingController::class, 'update'])->name('admin.settings.update');

    // Festival Offers
    Route::get('/admin/festival-offers', [FestivalOfferController::class, 'index'])->name('festival.index');
    Route::post('/admin/festival-offers', [FestivalOfferController::class, 'store'])->name('festival.store');
    Route::post('/admin/festival-offers/{id}/update', [FestivalOfferController::class, 'update'])->name('festival.update');
    Route::get('/admin/festival-offers/toggle/{id}', [FestivalOfferController::class, 'toggle'])->name('festival.toggle');
    Route::delete('/admin/festival-offers/{id}', [FestivalOfferController::class, 'destroy'])->name('festival.destroy');

    // Enquiry
    Route::prefix('admin')->group(function () {
        Route::get('/enquiry', [ContactController::class, 'enquiry'])->name('enquiry');
    });

});