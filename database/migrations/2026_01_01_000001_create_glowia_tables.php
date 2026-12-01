<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->nullable();
                $table->string('image')->nullable();
                $table->text('description')->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('category_id')->nullable()->index();
                $table->string('name');
                $table->string('slug')->nullable();
                $table->string('sku')->nullable();
                $table->string('barcode')->nullable();
                $table->string('brand')->nullable();
                $table->string('hsn_code')->nullable();
                $table->text('short_description')->nullable();
                $table->longText('description')->nullable();
                $table->json('images')->nullable();
                $table->json('colors')->nullable();
                $table->string('video_url')->nullable();
                $table->decimal('selling_price', 12, 2)->default(0);
                $table->decimal('discount_price', 12, 2)->nullable();
                $table->string('discount_type')->nullable();
                $table->decimal('discount_value', 10, 2)->nullable();
                $table->decimal('cost_price', 12, 2)->nullable();
                $table->integer('stock_qty')->default(0);
                $table->integer('min_stock')->default(0);
                $table->string('weight')->nullable();
                $table->string('gross_weight')->nullable();
                $table->string('net_weight')->nullable();
                $table->string('gold_weight')->nullable();
                $table->string('diamond_weight')->nullable();
                $table->string('stone_weight')->nullable();
                $table->string('gold_rate')->nullable();
                $table->string('purity')->nullable();
                $table->string('hallmark')->nullable();
                $table->string('making_charge')->nullable();
                $table->string('making_charge_type')->nullable();
                $table->string('diamond_clarity')->nullable();
                $table->string('diamond_color')->nullable();
                $table->string('gst_percent')->nullable();
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_trending')->default(false);
                $table->boolean('status')->default(true);
                $table->string('meta_title')->nullable();
                $table->string('meta_keywords')->nullable();
                $table->text('meta_description')->nullable();
                $table->string('product_type')->nullable();
                $table->json('extra_data')->nullable();
                $table->string('payment_mode')->nullable();
                $table->decimal('cod_max_amount', 12, 2)->nullable();
                $table->text('cod_note')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('slider')) {
            Schema::create('slider', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->string('type')->default('image');
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('banners')) {
            Schema::create('banners', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->string('image')->nullable();
                $table->string('redirect_link')->nullable();
                $table->integer('position')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('video_reels')) {
            Schema::create('video_reels', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id')->nullable();
                $table->string('title')->nullable();
                $table->string('video')->nullable();
                $table->integer('views')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('festival_offers')) {
            Schema::create('festival_offers', function (Blueprint $table) {
                $table->id();
                $table->string('festival_name');
                $table->string('title')->nullable();
                $table->string('image')->nullable();
                $table->string('coupon_code')->nullable();
                $table->string('link')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('collections')) {
            Schema::create('collections', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->string('icon')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('image')->nullable();
                $table->string('category')->nullable();
                $table->text('excerpt')->nullable();
                $table->longText('content')->nullable();
                $table->string('read_time')->nullable();
                $table->integer('views')->default(0);
                $table->string('status')->default('published');
                $table->unsignedBigInteger('admin_id')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blog_comments')) {
            Schema::create('blog_comments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('blog_id');
                $table->string('name');
                $table->string('email');
                $table->text('comment');
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('contacts')) {
            Schema::create('contacts', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->string('city')->nullable();
                $table->string('jewellery_type')->nullable();
                $table->string('budget')->nullable();
                $table->text('message')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('coupons')) {
            Schema::create('coupons', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('type')->default('percent');
                $table->decimal('value', 10, 2);
                $table->decimal('min_cart_amount', 10, 2)->nullable();
                $table->decimal('max_discount_amount', 10, 2)->nullable();
                $table->integer('usage_limit')->nullable();
                $table->integer('used_count')->default(0);
                $table->timestamp('expires_at')->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('customer_accounts')) {
            Schema::create('customer_accounts', function (Blueprint $table) {
                $table->id();
                $table->string('full_name')->nullable();
                $table->string('name')->nullable();
                $table->string('email')->nullable()->index();
                $table->string('phone')->nullable();
                $table->string('otp')->nullable();
                $table->timestamp('otp_expire_at')->nullable();
                $table->boolean('is_verified')->default(false);
                $table->string('address')->nullable();
                $table->string('address_line_1')->nullable();
                $table->string('address_line_2')->nullable();
                $table->string('landmark')->nullable();
                $table->string('city')->nullable();
                $table->string('state')->nullable();
                $table->string('pincode')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('customer_addresses')) {
            Schema::create('customer_addresses', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('customer_id')->index();
                $table->string('label')->nullable();
                $table->string('full_name');
                $table->string('phone');
                $table->text('address');
                $table->string('city');
                $table->string('state');
                $table->string('pincode');
                $table->boolean('is_default')->default(false);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('carts')) {
            Schema::create('carts', function (Blueprint $table) {
                $table->id();
                $table->string('session_id')->nullable()->index();
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->decimal('total_amount', 12, 2)->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cart_items')) {
            Schema::create('cart_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('cart_id')->index();
                $table->unsignedBigInteger('product_id')->index();
                $table->string('product_name')->nullable();
                $table->string('product_image')->nullable();
                $table->integer('qty')->default(1);
                $table->decimal('price', 12, 2)->default(0);
                $table->decimal('total_price', 12, 2)->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_id')->nullable()->index();
                $table->unsignedBigInteger('customer_id')->nullable()->index();
                $table->string('first_name')->nullable();
                $table->string('last_name')->nullable();
                $table->string('name')->nullable();
                $table->string('customer_name')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->string('address_line_1')->nullable();
                $table->string('address_line_2')->nullable();
                $table->string('address')->nullable();
                $table->string('shipping_address')->nullable();
                $table->string('city')->nullable();
                $table->string('state')->nullable();
                $table->string('country')->default('India');
                $table->string('pincode')->nullable();
                $table->text('delivery_note')->nullable();
                $table->string('payment_method')->nullable();
                $table->string('transaction_id')->nullable();
                $table->string('razorpay_payment_id')->nullable();
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->decimal('shipping_charge', 12, 2)->default(0);
                $table->decimal('gift_charge', 12, 2)->default(0);
                $table->decimal('discount', 12, 2)->default(0);
                $table->decimal('gst', 12, 2)->default(0);
                $table->decimal('total_amount', 12, 2)->default(0);
                $table->string('coupon_code')->nullable();
                $table->string('order_status')->default('pending');
                $table->string('payment_status')->default('pending');
                $table->boolean('stock_reduced')->default(false);
                $table->boolean('user_deleted')->default(false);
                $table->string('shipping_method')->nullable();
                $table->string('tracking_number')->nullable();
                $table->string('courier_partner')->nullable();
                $table->string('tracking_status')->nullable();
                $table->timestamp('tracking_last_updated')->nullable();
                $table->timestamp('delivered_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id')->index();
                $table->unsignedBigInteger('product_id')->nullable();
                $table->string('product_name')->nullable();
                $table->string('product_image')->nullable();
                $table->decimal('price', 12, 2)->default(0);
                $table->integer('qty')->default(1);
                $table->integer('quantity')->nullable();
                $table->decimal('total_price', 12, 2)->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('order_status_updates')) {
            Schema::create('order_status_updates', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id')->index();
                $table->string('status');
                $table->text('remark')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('order_returns')) {
            Schema::create('order_returns', function (Blueprint $table) {
                $table->id();
                $table->string('return_number')->unique();
                $table->unsignedBigInteger('order_id')->index();
                $table->unsignedBigInteger('customer_id')->index();
                $table->string('type')->default('refund');
                $table->string('status')->default('requested');
                $table->string('reason')->nullable();
                $table->text('comments')->nullable();
                $table->string('refund_method')->nullable();
                $table->string('refund_upi')->nullable();
                $table->string('refund_account_name')->nullable();
                $table->string('refund_account_number')->nullable();
                $table->string('refund_ifsc')->nullable();
                $table->decimal('refund_amount', 12, 2)->default(0);
                $table->string('refund_reference')->nullable();
                $table->timestamp('refunded_at')->nullable();
                $table->string('pickup_name')->nullable();
                $table->string('pickup_phone')->nullable();
                $table->text('pickup_address')->nullable();
                $table->string('pickup_pincode')->nullable();
                $table->date('pickup_date')->nullable();
                $table->string('courier_name')->nullable();
                $table->string('awb_number')->nullable();
                $table->text('rejected_reason')->nullable();
                $table->string('qc_result')->nullable();
                $table->text('qc_notes')->nullable();
                $table->boolean('restocked')->default(false);
                $table->text('admin_notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('order_return_items')) {
            Schema::create('order_return_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_return_id')->index();
                $table->unsignedBigInteger('order_item_id')->nullable();
                $table->unsignedBigInteger('product_id')->nullable();
                $table->string('product_name')->nullable();
                $table->string('product_image')->nullable();
                $table->integer('quantity')->default(1);
                $table->decimal('price', 12, 2)->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('order_return_images')) {
            Schema::create('order_return_images', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_return_id')->index();
                $table->string('path');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('order_return_logs')) {
            Schema::create('order_return_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_return_id')->index();
                $table->string('status');
                $table->text('note')->nullable();
                $table->string('actor')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('return_images')) {
            Schema::create('return_images', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_return_id')->nullable();
                $table->string('path')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payment_gateway_settings')) {
            Schema::create('payment_gateway_settings', function (Blueprint $table) {
                $table->id();
                $table->string('gateway')->unique();
                $table->string('mode')->default('test');
                $table->boolean('is_enabled')->default(false);
                $table->text('credentials')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payment_transactions')) {
            Schema::create('payment_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('gateway')->nullable();
                $table->string('gateway_order_id')->nullable();
                $table->unsignedBigInteger('order_id')->nullable();
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->decimal('amount', 12, 2)->default(0);
                $table->string('currency')->default('INR');
                $table->string('status')->nullable();
                $table->string('gateway_status')->nullable();
                $table->string('txn_id')->nullable();
                $table->text('message')->nullable();
                $table->json('response')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id')->index();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->integer('rating')->default(5);
                $table->text('comment')->nullable();
                $table->json('images')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('setting')) {
            Schema::create('setting', function (Blueprint $table) {
                $table->id();
                $table->string('shop_name')->nullable();
                $table->string('contact_number')->nullable();
                $table->string('email')->nullable();
                $table->string('location')->nullable();
                $table->text('address')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('wishlists')) {
            Schema::create('wishlists', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('customer_id')->index();
                $table->unsignedBigInteger('product_id')->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        $tables = [
            'wishlists', 'setting', 'reviews', 'payment_transactions',
            'payment_gateway_settings', 'return_images', 'order_return_logs',
            'order_return_images', 'order_return_items', 'order_returns',
            'order_status_updates', 'order_items', 'orders', 'cart_items',
            'carts', 'customer_addresses', 'customer_accounts', 'coupons',
            'contacts', 'blog_comments', 'blogs', 'collections',
            'festival_offers', 'video_reels', 'banners', 'slider',
            'products', 'categories',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
    }
};
