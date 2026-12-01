<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'shiprocket_order_id')) {
                $table->string('shiprocket_order_id', 64)->nullable()->index();
            }
            if (!Schema::hasColumn('orders', 'shiprocket_shipment_id')) {
                $table->string('shiprocket_shipment_id', 64)->nullable()->index();
            }
            if (!Schema::hasColumn('orders', 'shiprocket_courier_id')) {
                $table->unsignedInteger('shiprocket_courier_id')->nullable();
            }
            if (!Schema::hasColumn('orders', 'shiprocket_status')) {
                $table->string('shiprocket_status', 80)->nullable();
            }
            if (!Schema::hasColumn('orders', 'shiprocket_awb_status')) {
                $table->string('shiprocket_awb_status', 80)->nullable();
            }
            if (!Schema::hasColumn('orders', 'pickup_scheduled_date')) {
                $table->string('pickup_scheduled_date', 64)->nullable();
            }
            if (!Schema::hasColumn('orders', 'pickup_token_number')) {
                $table->string('pickup_token_number', 100)->nullable();
            }
            if (!Schema::hasColumn('orders', 'shiprocket_tracking_url')) {
                $table->string('shiprocket_tracking_url', 500)->nullable();
            }
            if (!Schema::hasColumn('orders', 'shiprocket_cancelled_at')) {
                $table->timestamp('shiprocket_cancelled_at')->nullable();
            }
            if (!Schema::hasColumn('orders', 'shiprocket_last_error')) {
                $table->text('shiprocket_last_error')->nullable();
            }
            if (!Schema::hasColumn('orders', 'shiprocket_meta')) {
                $table->json('shiprocket_meta')->nullable();
            }
        });
    }

    public function down(): void
    {
        $columns = [
            'shiprocket_order_id',
            'shiprocket_shipment_id',
            'shiprocket_courier_id',
            'shiprocket_status',
            'shiprocket_awb_status',
            'pickup_scheduled_date',
            'pickup_token_number',
            'shiprocket_tracking_url',
            'shiprocket_cancelled_at',
            'shiprocket_last_error',
            'shiprocket_meta',
        ];

        Schema::table('orders', function (Blueprint $table) use ($columns) {
            foreach ($columns as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
