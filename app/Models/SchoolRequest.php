<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SchoolRequest extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'school_name',
        'pic_name',
        'contact_phone',
        'visit_date',
        'participant_count',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'participant_count' => 'integer',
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

    public function logs(): HasMany
    {
        return $this->hasMany(SchoolRequestLog::class);
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }
}
