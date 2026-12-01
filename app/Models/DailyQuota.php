<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyQuota extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'visit_date',
        'quota',
        'is_closed',
        'close_reason',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date:Y-m-d',
            'is_closed' => 'boolean',
        ];
    }
}
