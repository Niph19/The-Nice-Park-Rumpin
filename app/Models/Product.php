<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'category',
        'name',
        'description',
        'terms_and_conditions',
        'price_weekday',
        'price_holiday',
        'min_quantity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_weekday' => 'decimal:2',
            'price_holiday' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
