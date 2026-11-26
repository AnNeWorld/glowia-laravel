<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $table = 'orders';

    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    // NEW: timeline ke liye saari status history
    public function statusUpdates()
    {
        return $this->hasMany(OrderStatusUpdate::class, 'order_id', 'id')
                    ->orderBy('created_at')
                    ->orderBy('id');
    }

    public function latestRemark()
    {
        return $this->hasOne(
            \App\Models\OrderStatusUpdate::class,
            'order_id',
            'id'
        )->latestOfMany();
    }

    /**
     * Order ke items ke hisaab se stock kam karo.
     * Stock kam pada to RuntimeException phenkta hai (transaction rollback ho jayegi).
     */
    public function reduceStock(): void
    {
        if ($this->stock_reduced) {
            return;
        }

        DB::transaction(function () {
            $items = $this->items()->get()->sortBy('product_id'); // fixed order = deadlock se bachav

            foreach ($items as $item) {
                $qty = (int) ($item->quantity ?? $item->qty ?? 1);

                $product = Product::whereKey($item->product_id)->lockForUpdate()->first();

                if (!$product || $product->stock_qty < $qty) {
                    $name = $product->name ?? 'Product';
                    $left = $product ? (int) $product->stock_qty : 0;

                    throw new \RuntimeException(
                        $left > 0
                            ? "{$name}: sirf {$left} piece bacha hai"
                            : "{$name} out of stock ho gaya hai"
                    );
                }

                $product->decrement('stock_qty', $qty);
            }

            $this->stock_reduced = true;
            $this->saveQuietly();
        });
    }

    /**
     * Cancel / delete par stock wapas jodo (sirf agar pehle kam hua tha).
     */
    public function restoreStock(): void
    {
        if (!$this->stock_reduced) {
            return;
        }

        DB::transaction(function () {
            foreach ($this->items()->get() as $item) {
                $qty = (int) ($item->quantity ?? $item->qty ?? 1);
                Product::whereKey($item->product_id)->increment('stock_qty', $qty);
            }

            $this->stock_reduced = false;
            $this->saveQuietly();
        });
    }
}