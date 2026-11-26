<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OrderReturn extends Model
{
    protected $guarded = [];

    protected $casts = [
        'pickup_date' => 'date',
        'refunded_at' => 'datetime',
        'restocked'   => 'boolean',
    ];

    public const STATUSES = [
        'requested'        => 'Return Requested',
        'approved'         => 'Return Approved',
        'pickup_scheduled' => 'Pickup Scheduled',
        'picked_up'        => 'Picked Up',
        'received'         => 'Received at Warehouse',
        'qc_passed'        => 'Quality Check Passed',
        'qc_failed'        => 'Quality Check Failed',
        'completed'        => 'Completed',
        'rejected'         => 'Return Rejected',
        'cancelled'        => 'Cancelled',
    ];

    // Customer ko dikhne wali timeline (Flipkart jaisa step tracker)
    public const STEPS = ['requested', 'approved', 'pickup_scheduled', 'picked_up', 'received', 'qc_passed', 'completed'];

    public static function generateNumber(): string
    {
        do {
            $n = 'RET' . now()->format('ymd') . strtoupper(Str::random(5));
        } while (static::where('return_number', $n)->exists());
        return $n;
    }

    public function order()  { return $this->belongsTo(Order::class); }
    public function customer() { return $this->belongsTo(CustomerAccount::class, 'customer_id'); }
    public function items()  { return $this->hasMany(OrderReturnItem::class); }
    public function images() { return $this->hasMany(OrderReturnImage::class); }
    public function logs()   { return $this->hasMany(OrderReturnLog::class)->latest(); }

    public function getStatusLabelAttribute(): string
    {
        if ($this->status === 'completed') {
            return $this->type === 'replacement' ? 'Replacement Shipped' : 'Refund Completed';
        }
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getReasonLabelAttribute(): string
    {
        return config('returns.reasons')[$this->reason] ?? $this->reason;
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, ['requested', 'approved', 'pickup_scheduled']);
    }

    public function addLog(string $status, ?string $note = null, string $actor = 'system'): void
    {
        $this->logs()->create(compact('status', 'note', 'actor'));
    }
}