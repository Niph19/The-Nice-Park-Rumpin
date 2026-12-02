<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'product_id',
        'daily_quota_id',
        'school_request_id',
        'quantity',
        'unit_price',
        'total_amount',
        'status',
        'expires_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'expires_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function dailyQuota(): BelongsTo
    {
        return $this->belongsTo(DailyQuota::class);
    }

    public function schoolRequest(): BelongsTo
    {
        return $this->belongsTo(SchoolRequest::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(OrderStatusLog::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->payments()->one()->latestOfMany();
    }

    public function eTicket(): HasOne
    {
        return $this->hasOne(ETicket::class);
    }
}
