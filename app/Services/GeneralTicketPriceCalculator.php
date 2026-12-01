<?php

namespace App\Services;

use App\Models\Holiday;
use App\Models\Product;
use Carbon\CarbonImmutable;

class GeneralTicketPriceCalculator
{
    public function unitPrice(Product $product, string $visitDate): string
    {
        $date = CarbonImmutable::createFromFormat('!Y-m-d', $visitDate);
        $isHolidayPrice = $date->isWeekend() || Holiday::query()->whereDate('holiday_date', $visitDate)->exists();

        return $isHolidayPrice ? (string) $product->price_holiday : (string) $product->price_weekday;
    }

    public function total(string $unitPrice, int $quantity): string
    {
        $minorUnits = (int) str_replace('.', '', number_format((float) $unitPrice, 2, '.', '')) * $quantity;

        return intdiv($minorUnits, 100).'.'.str_pad((string) ($minorUnits % 100), 2, '0', STR_PAD_LEFT);
    }
}
